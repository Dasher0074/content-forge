<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

/**
 * Reel Script Builder V2 API - generates reel scripts with RSQ scoring (two-stage)
 * POST /content-forge/api/reel-script.php?pid=0
 * Body: { action: "generate"|"save_script"|"load_scripts", ... }
 */

// Suppress notices that break JSON output
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

// Worker zadan w tle: php reel-script.php --job <id> (bez sesji web - prompty sa juz w pliku zadania)
if (PHP_SAPI === 'cli') {
    $k = array_search('--job', $GLOBALS['argv'] ?? [], true);
    if ($k !== false && isset($GLOBALS['argv'][$k + 1])) cf_rs_job_wykonaj((string) $GLOBALS['argv'][$k + 1]);
    return;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, [cf_origin_wlasny()])) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
}
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'POST only']);
    exit;
}

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/cf-jobs.php'; // cf_dopisz_ocene() i cf_ms_etapu() - ocena RSQ i czas etapu do logu
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

try {
    $payload = json_decode(file_get_contents('php://input'), true) ?: [];
    $action  = $payload['action'] ?? 'generate';

    // ── STATUS ZADANIA W TLE ──
    if ($action === 'status') {
        $pj = cf_rs_job_sciezka((string) ($payload['job'] ?? ''));
        $job = json_decode((string) @file_get_contents($pj), true);
        if (!is_array($job) || (int) ($job['uid'] ?? -1) !== (int) get_current_user_id()) throw new InvalidArgumentException('Nie znam takiego zadania.', 404);
        if (($job['status'] ?? '') === 'gotowe') {
            @unlink($pj);
            foreach ((array) ($job['usage'] ?? []) as $u) logToolUsage('reel_script', (string) $u['stage'], (int) $u['in'], (int) $u['out'], (string) $u['fin'], (string) $u['model'], (array) ($u['ex'] ?? []));
            echo json_encode(['ok' => true, 'status' => 'gotowe', 'data' => $job['data'], 'context' => $job['context'] ?? []], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); exit;
        }
        if (($job['status'] ?? '') === 'blad') { @unlink($pj); echo json_encode(['ok' => false, 'status' => 'blad', 'error' => $job['error'] ?? 'Nie udało się wygenerować. Spróbuj jeszcze raz.'], JSON_UNESCAPED_UNICODE); exit; }
        if (($job['ts'] ?? 0) < time() - 420) { @unlink($pj); if (function_exists('cf_zdarzenie')) cf_zdarzenie('job_timeout', 'reel_script', (string) (time() - (int) $job['ts'])); echo json_encode(['ok' => false, 'status' => 'blad', 'error' => 'Generowanie trwało za długo. Spróbuj jeszcze raz.'], JSON_UNESCAPED_UNICODE); exit; }
        echo json_encode(['ok' => true, 'status' => 'w_toku'], JSON_UNESCAPED_UNICODE); exit;
    }

    // ── GENERATE REEL SCRIPT ──
    if ($action === 'generate') {
        // Load WordPress/Bible FIRST to avoid global variable overwrites
        $bibliaContext   = loadBibliaProfile();
        $voiceDnaContext = loadVoiceDna();
        $config          = loadGeminiConfig();
        $systemPrompt    = loadSystemPrompt();

        // Extract payload AFTER wp-load
        $topic    = mb_substr(trim((string) ($payload['topic']    ?? '')), 0, 500);
        $format   = mb_substr(trim((string) ($payload['format']   ?? 'Gorąca Teza')), 0, 50);
        $duration = max(15, min(180, (int) ($payload['duration']  ?? 60)));
        $style    = mb_substr(trim((string) ($payload['style']    ?? 'direct')), 0, 30);
        $eei      = mb_substr(trim((string) ($payload['eei']      ?? 'Auto')), 0, 30);
        $hook     = mb_substr(trim((string) ($payload['hook']     ?? '')), 0, 300);
        $context  = mb_substr(trim((string) ($payload['context']  ?? '')), 0, 2500);
        $cta      = mb_substr(trim((string) ($payload['cta']      ?? 'Auto')), 0, 30);
        $pipelineContext = mb_substr(trim((string) ($payload['pipelineContext'] ?? '')), 0, 1000);
        // Iteracja (zgloszenie #121 z #zglos-blad): Reel Script dostaje to samo, co Post Builder -
        // poprzednia wersja scenariusza i uwagi tworcy, zeby dalo sie poprawic konkret zamiast losowac od nowa.
        $poprzedni = mb_substr(trim((string) ($payload['poprzedni'] ?? '')), 0, 6000);
        $uwagi     = mb_substr(trim((string) ($payload['uwagi'] ?? '')), 0, 1500);
        $scriptMode = in_array($payload['scriptMode'] ?? '', ['freestyle', 'full', 'silent']) ? $payload['scriptMode'] : 'full';

        if (mb_strlen($topic) < 10) {
            throw new InvalidArgumentException('Temat musi mieć co najmniej 10 znaków.', 400);
        }

        $j = [
            'tryb' => $scriptMode, 'topic' => $topic, 'format' => $format, 'duration' => $duration,
            'biblia' => $bibliaContext,
            'context' => ['biblia' => !empty($bibliaContext), 'voiceDna' => !empty($voiceDnaContext)],
        ];
        if ($scriptMode === 'silent') {
            $j['system'] = loadSilentPrompt();
            $j['user']   = buildSilentUserPrompt($topic, $hook, $context, $bibliaContext, $voiceDnaContext, $cta, $pipelineContext, $poprzedni, $uwagi);
        } elseif ($scriptMode === 'freestyle') {
            $j['system'] = loadFreestylePrompt();
            $j['user']   = buildFreestyleUserPrompt($topic, $format, $duration, $style, $eei, $hook, $context, $bibliaContext, $voiceDnaContext, $cta, $pipelineContext, $poprzedni, $uwagi);
        } else {
            $j['system'] = $systemPrompt;
            $j['user']   = buildUserPrompt($topic, $format, $duration, $style, $eei, $hook, $context, $bibliaContext, $voiceDnaContext, $cta, $pipelineContext, $poprzedni, $uwagi);
        }
        // Generacja w tle: Cloudflare ucina odpowiedz po ok. 100 s, a pelny scenariusz (2 wywolania: skrypt + RSQ)
        // albo wolny moment Gemini latwo ten prog przekracza - kursant widzial wtedy strone bledu Cloudflare zamiast JSON.
        if (function_exists('exec') && is_writable(cf_rs_jobs_dir())) {
            foreach ((array) glob(cf_rs_jobs_dir() . '/reel-*.json') as $f) if (filemtime($f) < time() - 3600) @unlink($f);
            $id = bin2hex(random_bytes(16));
            $j['uid'] = (int) get_current_user_id(); $j['status'] = 'w_toku'; $j['ts'] = time();
            file_put_contents(cf_rs_job_sciezka($id), json_encode($j, JSON_UNESCAPED_UNICODE), LOCK_EX);
            exec('nohup ' . escapeshellarg(PHP_BINARY ?: '/usr/local/bin/php') . ' ' . escapeshellarg(__FILE__) . ' --job ' . escapeshellarg($id) . ' > /dev/null 2>&1 &');
            echo json_encode(['ok' => true, 'status' => 'w_toku', 'job' => $id]); exit;
        }
        $data = cf_rs_generacja($scriptMode, $j);
        echo json_encode(['ok' => true, 'data' => $data, 'context' => $j['context']], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    // ── AUTO FORMAT SUGGESTION ──
    if ($action === 'auto_format') {
        require_once dirname(__DIR__) . '/../wp-load.php';
        if (get_current_user_id() <= 0) throw new RuntimeException('Zaloguj się, żeby kontynuować.', 401);
        $config = loadGeminiConfig();
        $topic  = mb_substr(trim((string) ($payload['topic'] ?? '')), 0, 500);
        $hook   = mb_substr(trim((string) ($payload['hook']  ?? '')), 0, 300);

        $systemMsg = 'Jesteś ekspertem od Instagram Reels. Na podstawie tematu i hooka wybierz NAJLEPSZY format rolki. Odpowiedz JSON: {"format":"nazwa formatu"}. Dozwolone formaty: Gorąca Teza, Przed i Po, Lista Błędów, Kulisy, Obalenie Mitu, Krok po Kroku, Dzień z Życia, Historia, POV, Perspective Shift.';
        $userMsg   = "Temat: {$topic}\n" . ($hook ? "Hook: {$hook}\n" : '') . "\nKtóry format rolki najlepiej pasuje?";

        $raw     = callGemini($config['api_key'], $config['model'], $systemMsg, $userMsg, 'rsq'); // reuse rsq settings (low temp)
        $decoded = json_decode($raw, true);
        $format  = $decoded['format'] ?? '';

        echo json_encode(['ok' => true, 'format' => $format], JSON_UNESCAPED_UNICODE);
        exit;
    }

    // ── SAVE SCRIPT ──
    if ($action === 'save_script') {
        $scriptData = $payload['script'] ?? null;
        if (!is_array($scriptData)) {
            throw new InvalidArgumentException('Brak danych scenariusza.', 400);
        }
        saveScript($scriptData);
        echo json_encode(['ok' => true]);
        exit;
    }

    // ── LOAD SCRIPTS HISTORY ──
    if ($action === 'load_scripts') {
        require_once dirname(__DIR__) . '/../wp-load.php';
        $scripts = loadScripts();
        echo json_encode(['ok' => true, 'scripts' => $scripts], JSON_UNESCAPED_UNICODE);
        exit;
    }

    throw new InvalidArgumentException('Nieznana akcja: ' . $action, 400);

} catch (Throwable $e) {
    $code = (int) $e->getCode();
    if ($code < 400 || $code > 599) $code = 500;
    logError($e);
    http_response_code($code);
    $msg = $code >= 500 ? 'Nie udało się wygenerować. Spróbuj ponownie.' : $e->getMessage();
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
}

// ─── Helper Functions ───

function loadBibliaProfile(): string
{
    // Jedno zrodlo dla wszystkich generatorow - patrz api/biblia-context.php.
    require_once __DIR__ . '/biblia-context.php';
    return cf_biblia_context();
}


function loadVoiceDna(): string {
    $uid = get_current_user_id();
    $pid = (int) ($_GET['pid'] ?? 0);

    $cfg = require dirname(__DIR__) . '/../db-config.php';
    $pdo = new PDO(
        'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
        $cfg['user'], $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
    $stmt->execute([$uid, $pid, 'voice_dna']);
    $raw = $stmt->fetchColumn();
    if (!$raw) return '';

    $data = json_decode($raw, true);
    if (!$data) return '';

    // Nowy format multi-style: {styles: [{combined_prompt, ...}], activeStyleIdx}
    $combinedPrompt = '';
    if (!empty($data['styles']) && is_array($data['styles'])) {
        $idx = (int) ($data['activeStyleIdx'] ?? 0);
        if (isset($data['styles'][$idx]['combined_prompt'])) {
            $combinedPrompt = $data['styles'][$idx]['combined_prompt'];
        } elseif (isset($data['styles'][0]['combined_prompt'])) {
            $combinedPrompt = $data['styles'][0]['combined_prompt'];
        }
    }
    // Fallback: stary format (backward compat)
    if (!$combinedPrompt && !empty($data['combined_prompt'])) {
        $combinedPrompt = $data['combined_prompt'];
    }

    if (!$combinedPrompt) return '';

    return "═══ VOICE DNA KURSANTA ═══\n{$combinedPrompt}\n→ Dopasuj styl mówienia, ton i słownictwo scenariusza do tego DNA. Pamiętaj: to scenariusz MÓWIONY - DNA wpływa na to JAK twórca mówi.\n═══════════════════════════════════════════════════════";
}

function loadGeminiConfig(): array {
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji Gemini.', 500);
    $config = require $configPath;
    if (empty($config['api_key'])) throw new RuntimeException('Brak klucza API Gemini.', 500);
    return $config;
}

function loadSystemPrompt(): string {
    $path = __DIR__ . '/reel-script-system-prompt.txt';
    if (!file_exists($path)) throw new RuntimeException('Brak pliku system prompt.', 500);
    return file_get_contents($path);
}

function loadRsqEvaluatorPrompt(): string {
    $path = __DIR__ . '/rsq-evaluator-system-prompt.txt';
    if (!file_exists($path)) throw new RuntimeException('Brak pliku RSQ evaluator prompt.', 500);
    return file_get_contents($path);
}

function buildUserPrompt(
    string $topic, string $format, int $duration, string $style,
    string $eei, string $hook, string $context,
    string $bibliaContext, string $voiceDnaContext, string $cta = 'Auto',
    string $pipelineContext = '', string $poprzedni = '', string $uwagi = ''
): string {
    $parts = [];

    if ($bibliaContext)   $parts[] = $bibliaContext;
    if ($voiceDnaContext) $parts[] = $voiceDnaContext;

    $parts[] = "═══ PARAMETRY REEL SCRIPT BUILDERA ═══";
    $parts[] = "TEMAT: {$topic}";
    $parts[] = "FORMAT ROLKI: {$format}";
    $parts[] = "DŁUGOŚĆ: {$duration} sekund";

    // Style description
    $styleDesc = [
        'direct'     => 'Bezpośrednio do kamery - patrzysz w obiektyw, mówisz jak do jednej osoby. Energia wysoka.',
        'voiceover'  => 'Voiceover + B-roll - głos z offu + kadry ilustrujące. Ton spokojniejszy.',
        'talkinghead'=> 'Talking head + tekst na ekranie - mówisz do kamery, kluczowe słowa jako tekst.',
    ];
    $parts[] = "STYL: " . ($styleDesc[$style] ?? $styleDesc['direct']);

    // Hook
    if ($hook) {
        $parts[] = "HOOK (z Hook Buildera - użyj bez zmian jako hookScene.spoken): {$hook}";
    } else {
        $parts[] = "HOOK: brak - wygeneruj hook wg formuły LICZBA/KONTROWERSJA + OBIETNICA + NAPIĘCIE.";
    }

    // E-E-I dominant
    $eeiDesc = [
        'Edukacja'   => 'DOMINANTA E-E-I: Edukacja (60%) - framework/how-to jako rdzeń, ALE wpleć historię (emocja) i dowód transformacji (inspiracja). Wszystkie 3 elementy MUSZĄ być obecne.',
        'Emocja'     => 'DOMINANTA E-E-I: Emocja (60%) - historia/wrażliwość jako rdzeń, ALE z konkretnym tipem (edukacja) i motywacją do zmiany (inspiracja). Wszystkie 3 elementy MUSZĄ być obecne.',
        'Inspiracja' => 'DOMINANTA E-E-I: Inspiracja (60%) - case study/transformacja jako rdzeń, ALE z actionable tipem (edukacja) i emocjonalnym wciągnięciem (emocja). Wszystkie 3 elementy MUSZĄ być obecne.',
    ];
    if ($eei && isset($eeiDesc[$eei])) {
        $parts[] = $eeiDesc[$eei];
    } else {
        $parts[] = "DOMINANTA E-E-I: Zbalansowany - AI balansuje Edukację, Emocję i Inspirację (33/33/33). Wszystkie 3 elementy MUSZĄ być obecne.";
    }

    // Scene count guidance
    $sceneCounts = [30 => '2-3', 45 => '3-4', 60 => '4-5', 90 => '5-7', 120 => '7-9', 180 => '9-12'];
    $sceneGuide = '4-5';
    foreach ($sceneCounts as $dur => $cnt) {
        if ($duration <= $dur) { $sceneGuide = $cnt; break; }
    }
    $parts[] = "ILOŚĆ SCEN (bez hook i CTA): {$sceneGuide}";

    // Word count guidance (~2.5 words/second)
    $maxWords = (int) round($duration * 2.5);
    $parts[] = "MAX SŁÓW MÓWIONYCH (total spoken): ~{$maxWords} słów (tempo: 150 słów/min)";

    // CTA preference
    $ctaMap = [
        'Komentarz' => 'CTA: KOMENTARZ - zakończ scenariusz wezwaniem do komentarza, np. "Napisz [KEYWORD] w komentarzu".',
        'DM'        => 'CTA: DM - zakończ scenariusz wezwaniem do napisania w DM, np. "Napisz [KEYWORD] w DM - wyślę Ci [wartość]".',
        'Link'      => 'CTA: LINK W BIO - zakończ scenariusz kierując do linku w bio.',
        'Save'      => 'CTA: ZAPISZ - zakończ scenariusz wezwaniem do zapisania rolki ("Zapisz tę rolkę - wrócisz do niej").',
        'Follow'    => 'CTA: FOLLOW - zakończ scenariusz wezwaniem do obserwowania ("Obserwuj po więcej takich [temat]").',
        'Share'     => 'CTA: UDOSTĘPNIJ - zakończ scenariusz wezwaniem do udostępnienia ("Wyślij to osobie która [sytuacja]").',
        'Bez CTA'   => 'CTA: BRAK - NIE dodawaj żadnego CTA. Zakończ mocnym stwierdzeniem lub puentą, bez wezwania do akcji.',
    ];
    if ($cta && $cta !== 'Auto' && isset($ctaMap[$cta])) {
        $parts[] = $ctaMap[$cta];
    } elseif ($pipelineContext) {
        $parts[] = "CTA: Auto - ale UTRZYMAJ SPÓJNOŚĆ z kontekstem pipeline'u poniżej. Jeśli w idei tematu lub komentarzu AI jest już sugestia CTA (np. 'napisz w DM', 'zapisz', 'link w bio'), UŻYJ DOKŁADNIE TEGO CTA. Nie wymyślaj innego. Jeśli brak sugestii CTA w kontekście pipeline - dobierz najlepszy typ CTA do formatu i tematu.";
        $parts[] = "\n═══ KONTEKST Z PIPELINE (wcześniejsze etapy) ═══";
        $parts[] = $pipelineContext;
    } else {
        $parts[] = "CTA: Auto - AI dobierze najlepszy typ CTA do formatu i tematu.";
    }

    if ($context) {
        $parts[] = "\nDODATKOWY KONTEKST: {$context}";
    }

    // Iteracja (#121): poprawiamy TEN scenariusz, nie piszemy nowego.
    if ($poprzedni !== '') {
        $parts[] = "\n═══ POPRZEDNIA WERSJA SCENARIUSZA (z poprawkami twórcy) ═══";
        $parts[] = $poprzedni;
        $parts[] = "ZASADA ITERACJI: to NIE jest nowy scenariusz. Poprawki twórcy w tej wersji są obowiązujące - zachowaj je co do słowa, chyba że uwagi każą inaczej. Zmień tylko to, czego wymagają UWAGI poniżej; resztę zostaw jak jest. Nie zmieniaj tematu, hooka ani struktury bez wyraźnego powodu w uwagach.";
    }
    if ($uwagi !== '') {
        $parts[] = "\nUWAGI TWÓRCY DO POPRAWY: {$uwagi}";
    }

    $parts[] = $poprzedni !== ''
        ? "\n→ Zwróć POPRAWIONY scenariusz rolki w formacie JSON zgodnym ze specyfikacją. Skup się na JAKOŚCI scenariusza - nie oceniaj go."
        : "\n→ Wygeneruj scenariusz rolki w formacie JSON zgodnym ze specyfikacją. Skup się na JAKOŚCI scenariusza - nie oceniaj go.";

    return implode("\n", $parts);
}

function buildRsqUserPrompt(array $scriptData, string $topic, string $format, int $duration, string $bibliaContext): string {
    $parts = [];

    $parts[] = "═══ KONTEKST ═══";
    $parts[] = "TEMAT: {$topic}";
    $parts[] = "FORMAT: {$format}";
    $parts[] = "DŁUGOŚĆ: {$duration}s";
    if ($bibliaContext) $parts[] = "\n{$bibliaContext}";

    $parts[] = "\n═══ SCENARIUSZ DO OCENY ═══";

    // Reconstruct script text for evaluation
    $script = $scriptData['script'] ?? [];

    if (!empty($script['cover'])) {
        $parts[] = "OKŁADKA: {$script['cover']}";
    }

    if (!empty($script['hookScene'])) {
        $h = $script['hookScene'];
        $parts[] = "\nHOOK SCENE [{$h['time']}]:";
        $parts[] = "  Mówiony: {$h['spoken']}";
        $parts[] = "  Na ekranie: {$h['screenText']}";
        $parts[] = "  Wizualnie: {$h['visual']}";
    }

    if (!empty($script['scenes']) && is_array($script['scenes'])) {
        foreach ($script['scenes'] as $i => $scene) {
            $parts[] = "\nSCENA " . ($i + 1) . " [{$scene['time']}]:";
            $parts[] = "  Mówiony: {$scene['spoken']}";
            $parts[] = "  Na ekranie: {$scene['screenText']}";
            $parts[] = "  Wizualnie: {$scene['visual']}";
        }
    }

    if (!empty($script['ctaScene'])) {
        $c = $script['ctaScene'];
        $parts[] = "\nCTA SCENE [{$c['time']}]:";
        $parts[] = "  Mówiony: {$c['spoken']}";
        $parts[] = "  Na ekranie: {$c['screenText']}";
        $parts[] = "  Wizualnie: {$c['visual']}";
    }

    $parts[] = "\n═══ METADANE ═══";
    $meta = $scriptData['metadata'] ?? [];
    if (!empty($meta['sceneCount']))     $parts[] = "Liczba scen: {$meta['sceneCount']}";
    if (!empty($meta['wordCount']))      $parts[] = "Słowa mówione: {$meta['wordCount']}";
    if (!empty($meta['wordsPerMinute'])) $parts[] = "Tempo: {$meta['wordsPerMinute']} słów/min";
    if (!empty($meta['eeiType']))        $parts[] = "Typ E-E-I: {$meta['eeiType']}";

    $parts[] = "\n→ Oceń ten scenariusz RSQ 8 kryteriów × 0-2 pkt. Bądź surowy i uczciwy.";

    return implode("\n", $parts);
}

function callGemini(string $apiKey, string $model, string $system, string $user, string $stage = 'generate', int $maxTokensOverride = 0): string {
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

    // RSQ evaluator needs lower temperature
    $isRsq = ($stage === 'rsq');
    // RSQ is pure JSON scoring - disable thinking tokens so they don't eat the output budget (Flash 2.5 is a thinking model)
    /* Model klasy Pro liczy tez tokeny myslenia, wiec 8k na pelny scenariusz
       potrafilo sie skonczyc w polowie sceny. Ocena to czysty JSON, tam 4k wystarcza. */
    $maxTokens = $maxTokensOverride > 0 ? $maxTokensOverride : ($isRsq ? 8192 : 24576);
    $generationConfig = [
        'temperature'      => $isRsq ? 0.3 : 0.85,
        'topP'             => $isRsq ? 0.8 : 0.95,
        'topK'             => $isRsq ? 20 : 64,
        'maxOutputTokens'  => $maxTokens,
        'responseMimeType' => 'application/json',
    ];
    if ($isRsq) {
        /* Gemini 3 nie przyjmuje budzetu myslenia rownego zero - odrzuca
           takie zapytanie bledem 400. Ocena nie potrzebuje dlugiego myslenia,
           ale potrzebuje jakiegokolwiek: 512 tokenow wystarcza i nie zjada
           budzetu odpowiedzi. */
        $generationConfig['thinkingConfig'] = ['thinkingBudget' => 512];
    }
    $payload = [
        'system_instruction' => ['parts' => [['text' => $system]]],
        'contents'           => [['role' => 'user', 'parts' => [['text' => $user]]]],
        'generationConfig'   => $generationConfig,
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => $isRsq ? 45 : 120,
    ]);

    $raw      = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($curlErr) {
        throw new RuntimeException("Błąd połączenia z AI ({$stage}): {$curlErr}", 502);
    }
    if ($httpCode !== 200) {
        $errBody = mb_substr($raw, 0, 300);
        logError(new RuntimeException("Gemini HTTP {$httpCode} [{$stage}]: {$errBody}"));

        // User-friendly error messages
        $userMsg = match (true) {
            $httpCode === 429 => 'Za dużo zapytań - odczekaj chwilę i spróbuj ponownie.',
            $httpCode === 403 => 'Brak dostępu do AI. Skontaktuj się z supportem.',
            $httpCode >= 500  => 'Serwer AI chwilowo niedostępny. Spróbuj za minutę.',
            default           => "AI zwróciło błąd (HTTP {$httpCode}). Spróbuj ponownie.",
        };
        throw new RuntimeException($userMsg, 502);
    }

    $json = json_decode($raw, true);

    $finishReason = $json['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    if ($finishReason === 'SAFETY') {
        throw new RuntimeException('AI zablokowało treść z powodów bezpieczeństwa. Zmień temat.', 422);
    }

    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (!$text) {
        throw new RuntimeException("AI zwróciło pustą odpowiedź ({$stage}). Spróbuj ponownie.", 502);
    }

    // Log for diagnostics
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
    $outputTokens = $json['usageMetadata']['candidatesTokenCount'] ?? 0;
    $inputTokens  = $json['usageMetadata']['promptTokenCount'] ?? 0;
    @file_put_contents($logDir . '/reel-script.log',
        date('c') . " | stage={$stage} | finish={$finishReason} | tokens={$outputTokens} | len=" . strlen($text) . " | maxTokens={$maxTokens}\n",
        FILE_APPEND
    );
    // Ten generator zbiera uzycie do wlasnego klucza (cf_rs_usage), bo ma wlasna obsluge
    // zadania - decyzja "worker czy HTTP" jest jednak ta sama co wszedzie, patrz cf-jobs.php.
    if (PHP_SAPI === 'cli') {
        $GLOBALS['cf_rs_usage'][] = ['stage' => (string) $stage, 'in' => (int) $inputTokens, 'out' => (int) $outputTokens, 'fin' => (string) $finishReason, 'model' => (string) $model, 'ex' => ['ms' => function_exists('cf_ms_etapu') ? cf_ms_etapu() : 0] + ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]];
    } else {
        require_once __DIR__ . '/usage-logger.php';
        if (function_exists('logToolUsage')) logToolUsage('reel_script', (string) $stage, (int) $inputTokens, (int) $outputTokens, (string) $finishReason, (string) $model, ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
    }

    if ($finishReason === 'MAX_TOKENS') {
        // For RSQ: retry once with higher token limit
        if ($isRsq && $maxTokensOverride === 0) {
            logError(new RuntimeException("Reel Script RSQ MAX_TOKENS retry: outputTokens={$outputTokens} textLen=" . strlen($text) . " partial=" . mb_substr($text, 0, 200)));
            return callGemini($apiKey, $model, $system, $user, $stage, 8192);
        }
        logError(new RuntimeException("Reel Script MAX_TOKENS [{$stage}]: outputTokens={$outputTokens} textLen=" . strlen($text)));
        throw new RuntimeException('AI nie zmieściło odpowiedzi w limicie tokenów. Spróbuj krótszą rolkę.', 502);
    }

    return $text;
}

function parseReelJson(string $raw): array {
    $data = json_decode($raw, true);

    if (!$data) {
        // Try extracting JSON from markdown
        if (preg_match('/```(?:json)?\s*(\{[\s\S]*?\})\s*```/', $raw, $m)) {
            $data = json_decode($m[1], true);
        }
        if (!$data && preg_match('/\{[\s\S]*\}/', $raw, $m)) {
            $data = json_decode($m[0], true);
        }
    }

    if (!$data || !isset($data['script'])) {
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
        @file_put_contents($logDir . '/reel-script-parse-fail.log',
            date('c') . " | " . mb_substr($raw, 0, 3000) . "\n\n",
            FILE_APPEND
        );
        throw new RuntimeException('AI nie zwróciło poprawnego scenariusza. Spróbuj ponownie.', 502);
    }

    // Remove any self-scoring (Stage 2 handles scoring separately)
    unset($data['rsq'], $data['comment'], $data['suggestions']);

    // Ensure scenes is array
    if (isset($data['script']['scenes']) && !is_array($data['script']['scenes'])) {
        $data['script']['scenes'] = [$data['script']['scenes']];
    }

    // Strip markdown formatting from all text fields
    $stripMd = function($text) {
        if (!is_string($text)) return $text;
        $text = preg_replace('/\*\*(.+?)\*\*/', '$1', $text);
        $text = preg_replace('/__(.+?)__/', '$1', $text);
        $text = preg_replace('/\*(.+?)\*/', '$1', $text);
        return $text;
    };

    // Clean hookScene
    if (isset($data['script']['hookScene']) && is_array($data['script']['hookScene'])) {
        foreach (['spoken', 'screenText', 'visual'] as $f) {
            if (isset($data['script']['hookScene'][$f])) {
                $data['script']['hookScene'][$f] = $stripMd($data['script']['hookScene'][$f]);
            }
        }
    }

    // Clean scenes
    if (isset($data['script']['scenes']) && is_array($data['script']['scenes'])) {
        foreach ($data['script']['scenes'] as &$scene) {
            foreach (['spoken', 'screenText', 'visual'] as $f) {
                if (isset($scene[$f])) {
                    $scene[$f] = $stripMd($scene[$f]);
                }
            }
        }
        unset($scene);
    }

    // Clean ctaScene
    if (isset($data['script']['ctaScene']) && is_array($data['script']['ctaScene'])) {
        foreach (['spoken', 'screenText', 'visual'] as $f) {
            if (isset($data['script']['ctaScene'][$f])) {
                $data['script']['ctaScene'][$f] = $stripMd($data['script']['ctaScene'][$f]);
            }
        }
    }

    // Clean cover and hookWideo/hookOkladka
    if (isset($data['script']['cover'])) $data['script']['cover'] = $stripMd($data['script']['cover']);
    if (isset($data['hookWideo']))       $data['hookWideo']       = $stripMd($data['hookWideo']);
    if (isset($data['hookOkladka']))     $data['hookOkladka']     = $stripMd($data['hookOkladka']);

    return $data;
}

function parseRsqJson(string $raw): array {
    $data = json_decode($raw, true);

    if (!$data) {
        if (preg_match('/```(?:json)?\s*(\{[\s\S]*?\})\s*```/', $raw, $m)) {
            $data = json_decode($m[1], true);
        }
        if (!$data && preg_match('/\{[\s\S]*\}/', $raw, $m)) {
            $data = json_decode($m[0], true);
        }
    }

    if (!$data || !isset($data['rsq'])) {
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
        @file_put_contents($logDir . '/rsq-parse-fail.log',
            date('c') . " | " . mb_substr($raw, 0, 3000) . "\n\n",
            FILE_APPEND
        );
        throw new RuntimeException('RSQ evaluator nie zwrócił poprawnego JSON.', 502);
    }

    // Sanitize RSQ scores
    $rsq = $data['rsq'];
    $criteria = ['hookPower', 'scriptFlow', 'muteReadability', 'emotionalArc', 'bibleAlignment', 'ctaStrength', 'replayValue', 'boldness', 'process'];
    $total = 0;
    foreach ($criteria as $c) {
        $rsq[$c] = max(0, min(2, (int) ($rsq[$c] ?? 0)));
        $total += $rsq[$c];
    }
    $rsq['total'] = $total;
    $data['rsq'] = $rsq;

    return $data;
}

function saveScript(array $scriptData): void {
    require_once dirname(__DIR__) . '/../wp-load.php';
    $uid = get_current_user_id();
    $pid = (int) ($_GET['pid'] ?? 0);
    if ($uid <= 0) throw new RuntimeException('Zaloguj się, żeby kontynuować.', 401);

    $cfg = require dirname(__DIR__) . '/../db-config.php';
    $pdo = new PDO(
        'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
        $cfg['user'], $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
    $stmt->execute([$uid, $pid, 'reel_script_history']);
    $existing = $stmt->fetchColumn();
    $history = $existing ? json_decode($existing, true) : [];
    if (!is_array($history)) $history = [];

    $scriptData['savedAt'] = date('c');
    array_unshift($history, $scriptData);
    $history = array_slice($history, 0, 30); // Max 30 scripts

    $jsonData = json_encode($history, JSON_UNESCAPED_UNICODE);

    if ($existing !== false) {
        $stmt = $pdo->prepare('UPDATE user_tool_data SET data = ?, version = version + 1, updated_at = NOW() WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
        $stmt->execute([$jsonData, $uid, $pid, 'reel_script_history']);
    } else {
        $stmt = $pdo->prepare('INSERT INTO user_tool_data (wp_user_id, profile_id, tool_key, data, version) VALUES (?, ?, ?, ?, 1)');
        $stmt->execute([$uid, $pid, 'reel_script_history', $jsonData]);
    }
}

function loadScripts(): array {
    $uid = get_current_user_id();
    $pid = (int) ($_GET['pid'] ?? 0);
    if ($uid <= 0) return [];

    $cfg = require dirname(__DIR__) . '/../db-config.php';
    $pdo = new PDO(
        'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
        $cfg['user'], $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
    $stmt->execute([$uid, $pid, 'reel_script_history']);
    $raw = $stmt->fetchColumn();
    if (!$raw) return [];

    return json_decode($raw, true) ?: [];
}

// ─── Freestyle Mode Functions ───

function loadFreestylePrompt(): string {
    $path = __DIR__ . '/reel-script-freestyle-prompt.txt';
    if (!file_exists($path)) throw new RuntimeException('Brak pliku freestyle prompt.', 500);
    return file_get_contents($path);
}

function buildFreestyleUserPrompt(
    string $topic, string $format, int $duration, string $style,
    string $eei, string $hook, string $context,
    string $bibliaContext, string $voiceDnaContext, string $cta = 'Auto',
    string $pipelineContext = '', string $poprzedni = '', string $uwagi = ''
): string {
    $parts = [];

    if ($bibliaContext)   $parts[] = $bibliaContext;
    if ($voiceDnaContext) $parts[] = $voiceDnaContext;

    $parts[] = "═══ PARAMETRY SKRYPTU FREESTYLE ═══";
    $parts[] = "TEMAT: {$topic}";
    $parts[] = "FORMAT ROLKI: {$format}";
    $parts[] = "SZACOWANA DŁUGOŚĆ: {$duration} sekund";

    $styleDesc = [
        'direct'     => 'Bezpośrednio do kamery - patrzysz w obiektyw, mówisz jak do jednej osoby.',
        'voiceover'  => 'Voiceover + B-roll - głos z offu, ton spokojniejszy.',
        'talkinghead'=> 'Talking head + tekst na ekranie - mówisz do kamery z kluczowymi słowami.',
    ];
    $parts[] = "STYL: " . ($styleDesc[$style] ?? $styleDesc['direct']);

    if ($hook) {
        $parts[] = "HOOK (z Hook Buildera - użyj jako hook): {$hook}";
    }

    $eeiDesc = [
        'Edukacja'   => 'DOMINANTA: Edukacja - bullety powinny być tipami/frameworkiem.',
        'Emocja'     => 'DOMINANTA: Emocja - bullety powinny opowiadać historię/budować napięcie.',
        'Inspiracja' => 'DOMINANTA: Inspiracja - bullety powinny pokazywać transformację.',
    ];
    if ($eei && isset($eeiDesc[$eei])) {
        $parts[] = $eeiDesc[$eei];
    }

    // Bullet count guidance based on duration
    $bulletCounts = [30 => '2-3', 45 => '3-4', 60 => '3-5', 90 => '4-5', 120 => '4-6', 180 => '5-7'];
    $bulletGuide = '3-5';
    foreach ($bulletCounts as $dur => $cnt) {
        if ($duration <= $dur) { $bulletGuide = $cnt; break; }
    }
    $parts[] = "LICZBA BULLETÓW: {$bulletGuide}";

    // CTA
    $ctaMap = [
        'Komentarz' => 'CTA: Napisz [keyword] w komentarzu.',
        'DM'        => 'CTA: Napisz [keyword] w DM.',
        'Link'      => 'CTA: Link w bio.',
        'Save'      => 'CTA: Zapisz tę rolkę.',
        'Follow'    => 'CTA: Obserwuj po więcej.',
        'Share'     => 'CTA: Udostępnij to.',
        'Bez CTA'   => 'CTA: BRAK - zakończ mocną puentą bez wezwania do akcji.',
    ];
    if ($cta && $cta !== 'Auto' && isset($ctaMap[$cta])) {
        $parts[] = $ctaMap[$cta];
    } elseif ($pipelineContext) {
        $parts[] = "CTA: Auto - utrzymaj spójność z kontekstem pipeline.";
        $parts[] = "\nKONTEKST PIPELINE:\n{$pipelineContext}";
    } else {
        $parts[] = "CTA: Auto - AI dobierze.";
    }

    if ($context) {
        $parts[] = "\nDODATKOWY KONTEKST: {$context}";
    }

    // Iteracja (#121): poprawiamy TEN scenariusz, nie piszemy nowego.
    if ($poprzedni !== '') {
        $parts[] = "\n═══ POPRZEDNIA WERSJA SKRYPTU (z poprawkami twórcy) ═══";
        $parts[] = $poprzedni;
        $parts[] = "ZASADA ITERACJI: to NIE jest nowy scenariusz. Poprawki twórcy w tej wersji są obowiązujące - zachowaj je co do słowa, chyba że uwagi każą inaczej. Zmień tylko to, czego wymagają UWAGI poniżej; resztę zostaw jak jest. Nie zmieniaj tematu, hooka ani struktury bez wyraźnego powodu w uwagach.";
    }
    if ($uwagi !== '') {
        $parts[] = "\nUWAGI TWÓRCY DO POPRAWY: {$uwagi}";
    }

    $parts[] = $poprzedni !== ''
        ? "\n→ Zwróć POPRAWIONY skrypt punktowy freestyle w formacie JSON."
        : "\n→ Wygeneruj skrypt punktowy freestyle w formacie JSON.";

    return implode("\n", $parts);
}

function loadSilentPrompt(): string {
    $path = __DIR__ . '/reel-script-silent-prompt.txt';
    if (!file_exists($path)) throw new RuntimeException('Brak pliku prompt trybu voice over.', 500);
    return (string) file_get_contents($path);
}

function buildSilentUserPrompt(
    string $topic, string $hook, string $context,
    string $bibliaContext, string $voiceDnaContext, string $cta = 'Auto',
    string $pipelineContext = '', string $poprzedni = '', string $uwagi = ''
): string {
    $parts = [];
    if ($bibliaContext)   $parts[] = $bibliaContext;
    if ($voiceDnaContext) $parts[] = $voiceDnaContext;

    $parts[] = "═══ MATERIAŁ NA HISTORIĘ ═══";
    $parts[] = "TEMAT / MOMENT Z ŻYCIA: {$topic}";
    if ($hook)    $parts[] = "HOOK DO WYKORZYSTANIA W LINII 1: {$hook}";
    if ($context) $parts[] = "KONTEKST I SZCZEGÓŁY OD TWÓRCY (to jest prawda historii - z tego buduj problem i proces):\n{$context}";
    if ($pipelineContext) $parts[] = "KONTEKST Z POPRZEDNICH NARZĘDZI:\n{$pipelineContext}";

    $ctaMap = [
        'Komentarz' => 'CTA (linia 24): zaproszenie do komentarza.',
        'DM'        => 'CTA (linia 24): zaproszenie do wiadomości.',
        'Link'      => 'CTA (linia 24): link w bio.',
        'Save'      => 'CTA (linia 24): zapisz tę rolkę.',
        'Follow'    => 'CTA (linia 24): obserwuj po więcej.',
        'Share'     => 'CTA (linia 24): udostępnij komuś, kto tego potrzebuje.',
        'Bez CTA'   => 'CTA (linia 24): zamknij zdaniem do widza bez wezwania.',
    ];
    $parts[] = ($cta && $cta !== 'Auto' && isset($ctaMap[$cta])) ? $ctaMap[$cta] : 'CTA (linia 24): dobierz pod cel z Biblii.';
    // Iteracja (#121): poprawiamy TEN scenariusz, nie piszemy nowego.
    if ($poprzedni !== '') {
        $parts[] = "\n═══ POPRZEDNIA WERSJA 24 LINII (z poprawkami twórcy) ═══";
        $parts[] = $poprzedni;
        $parts[] = "ZASADA ITERACJI: to NIE jest nowy scenariusz. Poprawki twórcy w tej wersji są obowiązujące - zachowaj je co do słowa, chyba że uwagi każą inaczej. Zmień tylko to, czego wymagają UWAGI poniżej; resztę zostaw jak jest. Nie zmieniaj tematu, hooka ani struktury bez wyraźnego powodu w uwagach.";
    }
    if ($uwagi !== '') {
        $parts[] = "\nUWAGI TWÓRCY DO POPRAWY: {$uwagi}";
    }

    $parts[] = $poprzedni !== ''
        ? "\n→ Zwróć POPRAWIONE 24 linie w formacie JSON. Sprawdź liczby linii przed odpowiedzią."
        : "\n→ Wygeneruj 24 linie w formacie JSON. Sprawdź liczby linii przed odpowiedzią.";
    return implode("\n", $parts);
}


/** Skan skryptu bez mowienia pod wydmuszki i frazesy. Zwraca liste naruszen (pusta = OK). */
function silentKontrola(string $raw): array
{
    $d = json_decode($raw, true);
    if (!$d && preg_match('/\{[\s\S]*\}/', $raw, $m)) $d = json_decode($m[0], true);
    if (!is_array($d) || !isset($d['silent'])) return [];
    $s = $d['silent'];
    $linie = [];
    foreach (['problem', 'process', 'payoff', 'reflection', 'lesson'] as $k) {
        foreach ((array) ($s[$k] ?? []) as $i => $l) $linie["{$k} " . ($i + 1)] = mb_strtolower((string) $l);
    }
    $frazesy = ['każdy z nas', 'prawda jest taka', 'w dzisiejszych czasach', 'na własnej skórze', 'podnieść się z kolan',
                'sprawdzonych ram', 'sprawdzone ramy', 'krok po kroku działa', 'zaczęłam działać inaczej', 'zacząłem działać inaczej',
                'pracowałam ciężej', 'pracowałem ciężej', 'udowodniłam, że', 'udowodniłem, że', 'wszystko się zmieniło'];
    $out = [];
    foreach ($linie as $gdzie => $l) {
        foreach ($frazesy as $f) {
            if ($l !== '' && mb_strpos($l, $f) !== false) { $out[] = "linia {$gdzie}: zawiera „{$f}” - zamień na konkret (scena, czynność, liczba)"; break; }
        }
    }
    $pz = mb_strtolower((string) (($s['process'][0] ?? '')));
    if ($pz !== '' && !preg_match('/(łam|łem|arł|adł|usiad|odłoż|otworz|napisa|nagra|zadzwon|wysła|skasowa|policzy|spisa|wybra|wykreśl|zamknę|zamkną|kupi|sprzeda|poszł|wsta)/u', $pz)) {
        $out[] = 'punkt zwrotny (process 1): brak konkretnej czynności - ma być decyzja, którą widać (co dokładnie zrobiono)';
    }
    return array_slice($out, 0, 6);
}

function parseSilentJson(string $raw): array {
    $data = json_decode($raw, true);
    if (!$data) {
        if (preg_match('/```(?:json)?\s*(\{[\s\S]*?\})\s*```/', $raw, $m)) $data = json_decode($m[1], true);
        if (!$data && preg_match('/\{[\s\S]*\}/', $raw, $m)) $data = json_decode($m[0], true);
    }
    if (!$data || !isset($data['silent']) || !is_array($data['silent'])) {
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
        @file_put_contents($logDir . '/silent-parse-fail.log', date('c') . " | " . mb_substr($raw, 0, 3000) . "\n\n", FILE_APPEND);
        throw new RuntimeException('AI nie zwróciło poprawnego skryptu voice over. Spróbuj ponownie.', 502);
    }

    // Struktura jest sztywna: 7 / 7 / 5 / 2 / 2. Za duzo - obcinamy,
    // za malo - doklejamy pusta linie do recznego uzupelnienia.
    // Dzieki temu front zawsze dostaje 24 pola i moze je numerowac.
    $limity = ['problem' => 7, 'process' => 7, 'payoff' => 5, 'reflection' => 2, 'lesson' => 2];
    $strip = function ($t) {
        if (!is_string($t)) return '';
        $t = preg_replace('/\*\*(.+?)\*\*/', '$1', $t);
        $t = preg_replace('/__(.+?)__/', '$1', $t);
        $t = str_replace(['—', '–'], '-', $t);
        return trim($t);
    };
    $s = &$data['silent'];
    foreach ($limity as $k => $n) {
        $lista = isset($s[$k]) && is_array($s[$k]) ? array_values(array_map($strip, $s[$k])) : [];
        $lista = array_slice($lista, 0, $n);
        while (count($lista) < $n) $lista[] = '';
        $s[$k] = $lista;
    }
    $s['cta']    = $strip($s['cta'] ?? '');
    $s['anchor'] = $strip($s['anchor'] ?? '');
    $s['editNotes'] = isset($s['editNotes']) && is_array($s['editNotes']) ? array_map($strip, $s['editNotes']) : [];
    foreach (['hookOkladka', 'hookWideo', 'cover'] as $k) {
        if (isset($data[$k])) $data[$k] = $strip($data[$k]);
    }
    if (empty($data['cover']) && !empty($data['hookOkladka'])) $data['cover'] = $data['hookOkladka'];
    $data['metadata'] = array_merge(['format' => 'Voice over', 'estimatedDuration' => '~1:08', 'lineCount' => 24],
        is_array($data['metadata'] ?? null) ? $data['metadata'] : []);
    return $data;
}

function parseFreestyleJson(string $raw): array {
    $data = json_decode($raw, true);

    if (!$data) {
        if (preg_match('/```(?:json)?\s*(\{[\s\S]*?\})\s*```/', $raw, $m)) {
            $data = json_decode($m[1], true);
        }
        if (!$data && preg_match('/\{[\s\S]*\}/', $raw, $m)) {
            $data = json_decode($m[0], true);
        }
    }

    if (!$data || !isset($data['freestyle'])) {
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
        @file_put_contents($logDir . '/freestyle-parse-fail.log',
            date('c') . " | " . mb_substr($raw, 0, 3000) . "\n\n",
            FILE_APPEND
        );
        throw new RuntimeException('AI nie zwróciło poprawnego skryptu freestyle. Spróbuj ponownie.', 502);
    }

    // Strip markdown from all text fields
    $stripMd = function($text) {
        if (!is_string($text)) return $text;
        $text = preg_replace('/\*\*(.+?)\*\*/', '$1', $text);
        $text = preg_replace('/__(.+?)__/', '$1', $text);
        $text = preg_replace('/\*(.+?)\*/', '$1', $text);
        return $text;
    };

    $fs = &$data['freestyle'];
    if (isset($fs['hook']))   $fs['hook']   = $stripMd($fs['hook']);
    if (isset($fs['thesis'])) $fs['thesis'] = $stripMd($fs['thesis']);
    if (isset($fs['close']))  $fs['close']  = $stripMd($fs['close']);
    if (isset($fs['bullets']) && is_array($fs['bullets'])) {
        $fs['bullets'] = array_map($stripMd, $fs['bullets']);
    }
    if (isset($fs['directorNotes']) && is_array($fs['directorNotes'])) {
        $fs['directorNotes'] = array_map($stripMd, $fs['directorNotes']);
    }

    if (isset($data['hookWideo']))   $data['hookWideo']   = $stripMd($data['hookWideo']);
    if (isset($data['hookOkladka'])) $data['hookOkladka'] = $stripMd($data['hookOkladka']);
    if (isset($data['cover']))       $data['cover']       = $stripMd($data['cover']);

    return $data;
}

function logError(Throwable $e): void {
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
    $msg = date('c') . " | " . $e->getMessage() . " | " . $e->getFile() . ":" . $e->getLine() . "\n";
    @file_put_contents($logDir . '/reel-script.log', $msg, FILE_APPEND);
}


// ─────────────────────────────────────────────────────────────
// GENERACJA (jedno zrodlo dla web i workera) + ZADANIA W TLE
// ─────────────────────────────────────────────────────────────
function cf_rs_generacja(string $tryb, array $j): array
{
    $config = loadGeminiConfig();
    if ($tryb === 'silent') {
        $rawText = callGemini($config['api_key'], $config['model'], (string) $j['system'], (string) $j['user'], 'generate');
        $naruszenia = silentKontrola($rawText);
        if ($naruszenia) {
            $rawText2 = callGemini($config['api_key'], $config['model'], (string) $j['system'],
                $j['user'] . "\n\n═══ POPRAWKA (kontrola wykryła naruszenia - przepisz TYLKO wskazane linie, resztę zostaw) ═══\n- " . implode("\n- ", $naruszenia) . "\n═══ KONIEC POPRAWKI - zwróć PEŁNY poprawiony JSON ═══", 'generate');
            if (!silentKontrola($rawText2)) { $rawText = $rawText2; }
            else { logError(new RuntimeException('Silent kontrola: naruszenia po poprawce: ' . implode(' | ', $naruszenia))); $rawText = $rawText2; }
        }
        $data = parseSilentJson($rawText); $data['scriptMode'] = 'silent'; return $data;
    }
    if ($tryb === 'freestyle') {
        $rawText = callGemini($config['api_key'], $config['model'], (string) $j['system'], (string) $j['user'], 'generate');
        $data = parseFreestyleJson($rawText); $data['scriptMode'] = 'freestyle'; return $data;
    }
    $rawText = callGemini($config['api_key'], $config['model'], (string) $j['system'], (string) $j['user'], 'generate');
    $data = parseReelJson($rawText); $data['scriptMode'] = 'full';
    try {
        $rsqRaw  = callGemini($config['api_key'], $config['model'], loadRsqEvaluatorPrompt(),
            buildRsqUserPrompt($data, (string) $j['topic'], (string) $j['format'], (int) $j['duration'], (string) $j['biblia']), 'rsq');
        $rsqData = parseRsqJson($rsqRaw);
        if (function_exists('cf_dopisz_ocene')) cf_dopisz_ocene((int) ($rsqData['rsq']['total'] ?? 0), 'cf_rs_usage');
        $data['rsq'] = $rsqData['rsq'];
        $data['comment'] = $rsqData['comment'] ?? '';
        $data['suggestions'] = $rsqData['suggestions'] ?? [];
        $data['weakDimensions'] = $rsqData['weakDimensions'] ?? [];
    } catch (Throwable $e) {
        logError($e);
        $data['rsq'] = ['hookPower' => 0, 'scriptFlow' => 0, 'muteReadability' => 0, 'emotionalArc' => 0, 'bibleAlignment' => 0, 'ctaStrength' => 0, 'replayValue' => 0, 'boldness' => 0, 'process' => 0, 'total' => 0];
        $data['comment'] = 'Ocena RSQ chwilowo niedostępna - scenariusz wygenerowany prawidłowo.';
        $data['suggestions'] = []; $data['weakDimensions'] = [];
    }
    return $data;
}

function cf_rs_jobs_dir(): string { $d = __DIR__ . '/logs/jobs'; if (!is_dir($d)) @mkdir($d, 0700, true); return $d; }
function cf_rs_job_sciezka(string $id): string
{
    if (!preg_match('/^[a-f0-9]{32}$/', $id)) throw new InvalidArgumentException('Nieprawidłowe zadanie.', 400);
    return cf_rs_jobs_dir() . '/reel-' . $id . '.json';
}
function cf_rs_job_wykonaj(string $id): void
{
    $p = cf_rs_job_sciezka($id);
    $job = json_decode((string) @file_get_contents($p), true);
    if (!is_array($job)) return;
    try {
        $data = cf_rs_generacja((string) ($job['tryb'] ?? 'full'), $job);
        $job = ['uid' => $job['uid'], 'status' => 'gotowe', 'data' => $data, 'context' => $job['context'] ?? [], 'usage' => $GLOBALS['cf_rs_usage'] ?? [], 'ts' => time()];
    } catch (Throwable $e) {
        logError($e);
        $job = ['uid' => $job['uid'], 'status' => 'blad', 'error' => 'Nie udało się wygenerować. Spróbuj jeszcze raz.', 'ts' => time()];
    }
    file_put_contents($p, json_encode($job, JSON_UNESCAPED_UNICODE), LOCK_EX);
}
