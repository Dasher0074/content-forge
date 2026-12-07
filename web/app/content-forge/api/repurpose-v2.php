<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

/**
 * Repurposing Mode V2 API - generates 8 native adaptations with RQS scoring
 * POST /content-forge/api/repurpose-v2.php?pid=0
 * Body: { action: "generate", sourceContent, selectedFormats[], priority, platform, tone, level, ctaFocus, context }
 */

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

require_once __DIR__ . '/cf-jobs.php';
if (PHP_SAPI === 'cli') {
    $k = array_search('--job', $GLOBALS['argv'] ?? [], true);
    if ($k !== false && isset($GLOBALS['argv'][$k + 1])) cf_job_wykonaj_wspolne('rp', (string) $GLOBALS['argv'][$k + 1], 'cf_rp_generacja');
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
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

try {
    $payload = json_decode(file_get_contents('php://input'), true) ?: [];
    $action  = $payload['action'] ?? '';
    if ($action === 'status') { cf_job_status('rp', $payload, 'repurpose'); }

    // ── GENERATE ADAPTATIONS ──
    if ($action === 'generate') {
        $bibliaContext   = loadBibliaProfile(); $bibliaContext = cfDoklejKontekstPosta($bibliaContext, $payload);
        $voiceDnaContext = loadVoiceDna();
        $config          = loadGeminiConfig();
        $systemPrompt    = loadSystemPrompt();

        // Extract payload AFTER wp-load
        $sourceContent  = mb_substr(trim((string) ($payload['sourceContent'] ?? '')), 0, 8000);
        $selectedFormats = is_array($payload['selectedFormats'] ?? null) ? $payload['selectedFormats'] : [];
        $priority       = mb_substr(trim((string) ($payload['priority']  ?? 'all')), 0, 30);
        $platform       = mb_substr(trim((string) ($payload['platform']  ?? 'Instagram')), 0, 50);
        $tone           = mb_substr(trim((string) ($payload['tone']      ?? 'original')), 0, 50);
        $level          = mb_substr(trim((string) ($payload['level']     ?? 'deep')), 0, 10);
        $ctaFocus       = mb_substr(trim((string) ($payload['ctaFocus']  ?? 'original')), 0, 30);
        $extraContext    = mb_substr(trim((string) ($payload['context']   ?? '')), 0, 500);

        // Pipeline data (from Post Builder / Reel Script)
        $pipelineHook   = mb_substr(trim((string) ($payload['pipelineHook']  ?? '')), 0, 500);
        $pipelinePqs    = (int) ($payload['pipelinePqs'] ?? 0);
        $pipelineEei    = mb_substr(trim((string) ($payload['pipelineEei']   ?? '')), 0, 30);

        if (mb_strlen($sourceContent) < 50) {
            throw new InvalidArgumentException('Source Content musi mieć co najmniej 50 znaków.', 400);
        }
        if (empty($selectedFormats)) {
            throw new InvalidArgumentException('Wybierz przynajmniej jeden format docelowy.', 400);
        }

        $userPrompt = buildUserPrompt(
            $sourceContent, $selectedFormats, $priority, $platform, $tone, $level, $ctaFocus,
            $extraContext, $pipelineHook, $pipelinePqs, $pipelineEei,
            $bibliaContext, $voiceDnaContext
        );

        $job = ['system' => $systemPrompt, 'user' => $userPrompt,
            'context' => ['biblia' => !empty($bibliaContext), 'voiceDna' => !empty($voiceDnaContext)]];
        if (cf_job_mozliwy()) cf_job_start('rp', $job, __FILE__);
        echo json_encode(cf_rp_generacja($job), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    // ── SAVE SESSION (server-side history) ──
    if ($action === 'save_session') {
        require_once dirname(__DIR__) . '/../wp-load.php';
        $uid = get_current_user_id();
        if ($uid <= 0) throw new RuntimeException('Zaloguj się, żeby kontynuować.', 401);
        $pid = (int) ($_GET['pid'] ?? 0);

        $sessionData = $payload['session'] ?? null;
        if (!is_array($sessionData)) throw new InvalidArgumentException('Brak danych sesji.', 400);

        $cfg = require dirname(__DIR__) . '/../db-config.php';
        $pdo = new PDO(
            'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
            $cfg['user'], $cfg['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $toolKey = 'repurpose_history';
        $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
        $stmt->execute([$uid, $pid, $toolKey]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $history = [];
        if ($row) {
            $history = json_decode($row['data'], true) ?: [];
        }

        // Prepend new session, keep max 20
        array_unshift($history, [
            'date'       => date('c'),
            'sourcePreview' => mb_substr($sessionData['sourcePreview'] ?? '', 0, 120),
            'formatsCount'  => (int) ($sessionData['formatsCount'] ?? 0),
            'avgRqs'        => (float) ($sessionData['avgRqs'] ?? 0),
            'top3'          => array_slice($sessionData['top3'] ?? [], 0, 3),
            'adaptations'   => $sessionData['adaptations'] ?? [],
        ]);
        $history = array_slice($history, 0, 20);

        $jsonData = json_encode($history, JSON_UNESCAPED_UNICODE);

        if ($row) {
            $stmt = $pdo->prepare('UPDATE user_tool_data SET data = ?, updated_at = NOW() WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
            $stmt->execute([$jsonData, $uid, $pid, $toolKey]);
        } else {
            $stmt = $pdo->prepare('INSERT INTO user_tool_data (wp_user_id, profile_id, tool_key, data, created_at, updated_at) VALUES (?, ?, ?, ?, NOW(), NOW())');
            $stmt->execute([$uid, $pid, $toolKey, $jsonData]);
        }

        echo json_encode(['ok' => true]);
        exit;
    }

    // ── LOAD HISTORY ──
    if ($action === 'load_history') {
        require_once dirname(__DIR__) . '/../wp-load.php';
        $uid = get_current_user_id();
        if ($uid <= 0) throw new RuntimeException('Zaloguj się, żeby kontynuować.', 401);
        $pid = (int) ($_GET['pid'] ?? 0);

        $cfg = require dirname(__DIR__) . '/../db-config.php';
        $pdo = new PDO(
            'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
            $cfg['user'], $cfg['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
        $stmt->execute([$uid, $pid, 'repurpose_history']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $history = $row ? (json_decode($row['data'], true) ?: []) : [];
        echo json_encode(['ok' => true, 'history' => $history], JSON_UNESCAPED_UNICODE);
        exit;
    }

    throw new InvalidArgumentException('Nieznana akcja: ' . ($action ?: 'brak'), 400);

} catch (Throwable $e) {
    $code = (int) $e->getCode();
    if ($code < 400 || $code > 599) $code = 500;
    logError($e);
    http_response_code($code);
    $msg = $code >= 500 ? 'Nie udało się wygenerować. Spróbuj ponownie.' : $e->getMessage();
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
}

// ─── Helper Functions ───────────────────────────────────────────────────────

function buildUserPrompt(
    string $source, array $formats, string $priority, string $platform, string $tone, string $level,
    string $ctaFocus, string $extraContext, string $pipelineHook, int $pipelinePqs, string $pipelineEei,
    string $biblia, string $dna
): string {
    $parts = [];

    if ($biblia !== '') $parts[] = $biblia;
    if ($dna !== '')    $parts[] = $dna;

    $formatList = implode(', ', $formats);

    $pipelineInfo = '';
    if ($pipelineHook) $pipelineInfo .= "\nHOOK Z PIPELINE: {$pipelineHook}";
    if ($pipelinePqs > 0) $pipelineInfo .= "\nPQS Z POST BUILDERA: {$pipelinePqs}/16";
    if ($pipelineEei) $pipelineInfo .= "\nE-E-I TYP: {$pipelineEei}";

    $priorityMap = [
        'all'        => 'Wszystkie formaty równo',
        'reach'      => 'Reach Focus - priorytet: Reel, Karuzela, Cytat (wyższa jakość)',
        'trust'      => 'Trust Focus - priorytet: Stories, LinkedIn, Email (wyższa jakość)',
        'conversion' => 'Conversion Focus - priorytet: DM, Komentarz (wyższa jakość)',
    ];
    $priorityDesc = $priorityMap[$priority] ?? $priorityMap['all'];

    $toneMap = [
        'original'     => 'Zachowaj ton oryginału',
        'bold'         => 'Bardziej Bold - odważniej, kontrowersyjniej',
        'expert'       => 'Bardziej ekspercki - więcej danych, autorytet',
        'relational'   => 'Bardziej relacyjny - bliżej, cieplej',
        'provocative'  => 'Bardziej prowokacyjny - zaczepny, polaryzujący',
    ];
    $toneDesc = $toneMap[$tone] ?? $toneMap['original'];

    $ctaMap = [
        'original' => 'Zachowaj CTA z oryginału',
        'comment'  => 'CTA na komentarz',
        'dm'       => 'CTA na DM',
        'link'     => 'CTA na link',
        'save'     => 'CTA na zapisanie',
        'share'    => 'CTA na udostępnienie',
    ];
    $ctaDesc = $ctaMap[$ctaFocus] ?? $ctaMap['original'];

    $parts[] = implode("\n", array_filter([
        "═══ ZADANIE: REPURPOSING 1→8 ═══",
        "",
        "WYBRANE FORMATY: {$formatList}",
        "PRIORYTET: {$priorityDesc}",
        "PLATFORMA: {$platform}",
        "TON: {$toneDesc}",
        "POZIOM ADAPTACJI: {$level}",
        "CTA FOCUS: {$ctaDesc}",
        $extraContext ? "DODATKOWY KONTEKST: {$extraContext}" : '',
        $pipelineInfo ?: '',
        "",
        "═══ SOURCE CONTENT ═══",
        $source,
        "═══ KONIEC SOURCE CONTENT ═══",
        "",
        "Wygeneruj adaptacje TYLKO dla wybranych formatów. Każda adaptacja musi być natywna dla swojego formatu.",
        "Zwróć WYŁĄCZNIE poprawny JSON zgodny ze specyfikacją.",
    ]));

    return implode("\n\n", $parts);
}

function parseRepurposeJson(string $raw): array
{
    $data = json_decode($raw, true);

    // Try extracting from markdown code block
    if (!$data) {
        if (preg_match('/```(?:json)?\s*(\{[\s\S]*?\})\s*```/', $raw, $m)) {
            $data = json_decode($m[1], true);
        }
    }
    // Try extracting outermost JSON object
    if (!$data) {
        if (preg_match('/\{[\s\S]*\}/', $raw, $m)) {
            $data = json_decode($m[0], true);
        }
    }

    if (!$data || !isset($data['adaptations']) || !is_array($data['adaptations'])) {
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
        @file_put_contents(
            $logDir . '/repurpose-parse-fail.log',
            date('c') . " | " . mb_substr($raw, 0, 5000) . "\n\n",
            FILE_APPEND
        );
        throw new RuntimeException('AI zwróciło nieprawidłowy format odpowiedzi. Spróbuj ponownie.', 502);
    }

    // Validate and sanitize each adaptation
    foreach ($data['adaptations'] as &$adapt) {
        if (!isset($adapt['rqs']) || !is_array($adapt['rqs'])) {
            $adapt['rqs'] = ['natywnosc' => 0, 'rdzen' => 0, 'spojnosc' => 0, 'boldness' => 0, 'cta' => 0, 'total' => 0];
        }
        // Recalculate total to ensure consistency
        $adapt['rqs']['total'] = (int)(
            ($adapt['rqs']['natywnosc'] ?? 0) + ($adapt['rqs']['rdzen'] ?? 0) +
            ($adapt['rqs']['spojnosc'] ?? 0) + ($adapt['rqs']['boldness'] ?? 0) + ($adapt['rqs']['cta'] ?? 0)
        );
        $adapt['comment']     = $adapt['comment'] ?? '';
        $adapt['suggestions'] = $adapt['suggestions'] ?? [];
    }
    unset($adapt);

    // Recalculate avgRqs
    $totals = array_column(array_column($data['adaptations'], 'rqs'), 'total');
    $data['avgRqs'] = count($totals) > 0 ? round(array_sum($totals) / count($totals), 1) : 0;

    return $data;
}

function callGemini(string $apiKey, string $model, string $system, string $user, string $stage, int $maxTokensOverride = 0): string
{
    $url = sprintf(
        'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
        rawurlencode($model), rawurlencode($apiKey)
    );

    // Model klasy Pro pisze dluzej i myslowo - osiem form nie miesci sie w 16k.
    $maxTokens = $maxTokensOverride > 0 ? $maxTokensOverride : 32768;

    $body = [
        'systemInstruction' => ['role' => 'system', 'parts' => [['text' => $system]]],
        'contents' => [['role' => 'user', 'parts' => [['text' => $user]]]],
        'generationConfig' => [
            /* Osiem adaptacji, kazda w innym rejestrze - potrzeba swobody,
               ale nie na tyle, zeby model odplynal od oryginalnego postu. */
            'temperature'      => 0.8,
            'topP'             => 0.95,
            'topK'             => 50,
            'maxOutputTokens'  => $maxTokens,
            'responseMimeType' => 'application/json',
        ],
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS     => json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT        => 120,
        CURLOPT_CONNECTTIMEOUT => 10,
    ]);

    $resp     = curl_exec($ch);
    $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErr  = curl_error($ch);
    curl_close($ch);

    if ($resp === false || $curlErr !== '') {
        throw new RuntimeException("Błąd połączenia z AI: {$curlErr}", 502);
    }
    if ($httpCode < 200 || $httpCode >= 300) {
        $userMsg = match (true) {
            $httpCode === 429 => 'Za dużo zapytań - odczekaj chwilę i spróbuj ponownie.',
            $httpCode === 403 => 'Brak dostępu do AI. Skontaktuj się z supportem.',
            $httpCode >= 500  => 'Serwer AI chwilowo niedostępny. Spróbuj za minutę.',
            default           => "AI zwróciło błąd (HTTP {$httpCode}). Spróbuj ponownie.",
        };
        throw new RuntimeException($userMsg, 502);
    }

    $decoded = json_decode((string) $resp, true);
    if (!is_array($decoded) || empty($decoded['candidates'][0])) {
        logRawResponse("Invalid structure:\n" . mb_substr((string) $resp, 0, 5000));
        throw new RuntimeException('AI zwróciło nieprawidłową odpowiedź. Spróbuj ponownie.', 502);
    }

    $finishReason = $decoded['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    $usageTokens  = $decoded['usageMetadata']['candidatesTokenCount'] ?? 0;
    $inputTokens  = $decoded['usageMetadata']['promptTokenCount'] ?? 0;

    cf_zapisz_uzycie('repurpose', (string) $stage, (int) $inputTokens, (int) $usageTokens, (string) $finishReason, (string) $model, ['th' => (int) ($decoded['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($decoded['modelVersion'] ?? '')]);

    // Log for debugging
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
    @file_put_contents(
        $logDir . '/repurpose-v2.log',
        sprintf("[%s] stage=%s | finish=%s | tokens=%d\n", date('c'), $stage, $finishReason, $usageTokens),
        FILE_APPEND
    );

    if ($finishReason === 'MAX_TOKENS') {
        if ($maxTokensOverride === 0) {
            logError(new RuntimeException("Repurpose MAX_TOKENS retry: tokens={$usageTokens}"));
            return callGemini($apiKey, $model, $system, $user, $stage, 32768);
        }
        throw new RuntimeException('AI wygenerowało zbyt długą odpowiedź. Zmniejsz liczbę formatów i spróbuj ponownie.', 502);
    }

    if ($finishReason === 'SAFETY') {
        throw new RuntimeException('AI zablokowało odpowiedź z powodu filtrów bezpieczeństwa. Zmień treść i spróbuj ponownie.', 502);
    }

    $text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (!is_string($text) || trim($text) === '') {
        logRawResponse("Empty content: finish={$finishReason} tokens={$usageTokens}\n" . mb_substr((string) $resp, 0, 5000));
        throw new RuntimeException('AI nie zwróciło treści. Spróbuj ponownie.', 502);
    }

    return trim($text);
}

function loadSystemPrompt(): string
{
    $path = __DIR__ . '/repurpose-v2-system-prompt.txt';
    if (!is_file($path)) throw new RuntimeException('Brak pliku system prompt.', 500);
    return (string) file_get_contents($path);
}

function loadGeminiConfig(): array
{
    $defaultPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    $configPath  = getenv('GEMINI_CONFIG_PATH') ?: $defaultPath;
    $config      = [];
    if (is_file($configPath)) {
        $loaded = require $configPath;
        if (is_array($loaded)) $config = $loaded;
    }
    $apiKey = trim((string) ($config['api_key'] ?? getenv('GEMINI_API_KEY') ?? ''));
    /* Recykling pisze osiem adaptacji, kazda ma brzmiec natywnie dla swojego
       formatu - to najtrudniejsze zadanie pisarskie w calym narzedziu, a
       chodzilo na modelu slabszej klasy. Przeniesione na Pro. */
    $model  = trim((string) ($config['model'] ?? getenv('GEMINI_MODEL') ?? 'gemini-pro-latest'));
    if ($apiKey === '') throw new RuntimeException('Brakuje konfiguracji Gemini API.', 500);
    return ['api_key' => $apiKey, 'model' => $model];
}

function loadBibliaProfile(): string
{
    // Jedno zrodlo dla wszystkich generatorow - patrz api/biblia-context.php.
    require_once __DIR__ . '/biblia-context.php';
    return cf_biblia_context();
}

function loadVoiceDna(): string
{
    try {
        if (!function_exists('is_user_logged_in') || !is_user_logged_in()) return '';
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
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return '';

        $data = json_decode($row['data'], true) ?: [];
        $combinedPrompt = '';

        // New multi-style format
        if (!empty($data['styles']) && is_array($data['styles'])) {
            $idx = (int) ($data['activeStyleIdx'] ?? 0);
            if (isset($data['styles'][$idx]['combined_prompt'])) {
                $combinedPrompt = $data['styles'][$idx]['combined_prompt'];
            } elseif (isset($data['styles'][0]['combined_prompt'])) {
                $combinedPrompt = $data['styles'][0]['combined_prompt'];
            }
        }
        // Fallback: old format
        if (!$combinedPrompt && !empty($data['combined_prompt'])) {
            $combinedPrompt = $data['combined_prompt'];
        }

        if (!$combinedPrompt) return '';
        return "═══ VOICE DNA KURSANTA ═══\n{$combinedPrompt}\n═══ KONIEC VOICE DNA ═══\n→ Adaptacje muszą brzmieć jak ten twórca - ton, rytm, słownictwo.";
    } catch (Throwable $e) {
        return '';
    }
}

function logError(Throwable $e): void
{
    $dir = __DIR__ . '/logs';
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    @file_put_contents(
        $dir . '/repurpose-v2-error.log',
        sprintf("[%s] %s (%s:%d)\n", date('c'), $e->getMessage(), $e->getFile(), $e->getLine()),
        FILE_APPEND
    );
}

function logRawResponse(string $text): void
{
    $dir = __DIR__ . '/logs';
    if (!is_dir($dir)) @mkdir($dir, 0700, true);
    @file_put_contents($dir . '/repurpose-v2-raw.log', sprintf("[%s] %s\n", date('c'), mb_substr($text, 0, 10000)), FILE_APPEND);
}

/* Blok "Co juz wiemy o tym poscie" przychodzi z frontu jako postContext.
   Doklejamy go do kontekstu Biblii, bo ten trafia do kazdego promptu -
   dzieki temu jedno pole obsluguje wszystkie narzedzia bez ruszania
   sygnatur. Wskazowki tworcy maja pierwszenstwo i sa oznaczone. */
function cfDoklejKontekstPosta(string $biblia, array $payload): string {
    $ctx = mb_substr(trim((string) ($payload['postContext'] ?? '')), 0, 5000);
    if ($ctx === '') return $biblia;
    return $biblia . "\n\n" . $ctx;
}


/** Jedno zrodlo generacji adaptacji (recykling) dla web i workera. */
function cf_rp_generacja(array $job): array
{
    $config  = loadGeminiConfig();
    $rawText = callGemini($config['api_key'], $config['model'], (string) $job['system'], (string) $job['user'], 'generate');
    return ['ok' => true, 'data' => parseRepurposeJson($rawText), 'context' => $job['context']];
}
