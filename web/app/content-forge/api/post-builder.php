<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

/**
 * Post Builder V2 API - generates full posts with PQS scoring
 * POST /content-forge/api/post-builder.php?pid=0
 * Body: { action: "generate"|"regenerate"|"save_post"|"load_posts",  ... }
 */

// Suppress notices that break JSON output
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

require_once __DIR__ . '/cf-jobs.php';
if (PHP_SAPI === 'cli') {
    $k = array_search('--job', $GLOBALS['argv'] ?? [], true);
    if ($k !== false && isset($GLOBALS['argv'][$k + 1])) cf_job_wykonaj_wspolne('pb', (string) $GLOBALS['argv'][$k + 1], 'cf_pb_generacja');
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

    if ($action === 'status') { cf_job_status('pb', $payload, 'post_builder'); }

    // ── GENERATE POST ──
    if ($action === 'generate') {
        // Load WordPress/Bible FIRST to avoid global variable overwrites
        $bibliaContext  = loadBibliaProfile();
        $voiceDnaContext = loadVoiceDna();
        $config         = loadGeminiConfig();
        $systemPrompt   = loadSystemPrompt();

        // Extract payload AFTER wp-load
        $topic      = mb_substr(trim((string) ($payload['topic']    ?? '')), 0, 500);
        $hook       = mb_substr(trim((string) ($payload['hook']     ?? '')), 0, 500);
        $pillar     = mb_substr(trim((string) ($payload['pillar']   ?? '')), 0, 100);
        $format     = mb_substr(trim((string) ($payload['format']   ?? 'Post tekstowy')), 0, 50);
        $eeiType    = mb_substr(trim((string) ($payload['eeiType']  ?? 'Auto')), 0, 30);
        $style      = mb_substr(trim((string) ($payload['style']    ?? 'Auto')), 0, 20);
        $shift      = mb_substr(trim((string) ($payload['shift']    ?? 'Brak')), 0, 30);
        $ctaType    = mb_substr(trim((string) ($payload['ctaType']  ?? 'Auto')), 0, 20);
        $length     = mb_substr(trim((string) ($payload['length']   ?? 'Standardowy')), 0, 20);
        $context    = mb_substr(trim((string) ($payload['context']  ?? '')), 0, 2500);
        $pipelineContext = mb_substr(trim((string) ($payload['pipelineContext'] ?? '')), 0, 1000);
        // Iteracja (zgloszenie #106): poprzednia wersja z recznymi poprawkami tworcy + uwagi do poprawy.
        $poprzedni = mb_substr(trim((string) ($payload['poprzedni'] ?? '')), 0, 6000);
        $uwagi     = mb_substr(trim((string) ($payload['uwagi'] ?? '')), 0, 1500);

        if (mb_strlen($topic) < 10) {
            throw new InvalidArgumentException('Temat musi mieć co najmniej 10 znaków.', 400);
        }

        $userPrompt = buildUserPrompt(
            $topic, $hook, $pillar, $format, $eeiType, $style, $shift, $ctaType, $length, $context,
            $bibliaContext, $voiceDnaContext, $pipelineContext, $poprzedni, $uwagi
        );

        $job = [
            'system' => $systemPrompt, 'user' => $userPrompt,
            'topic' => $topic, 'format' => $format, 'pillar' => $pillar, 'biblia' => $bibliaContext,
            'context' => ['biblia' => !empty($bibliaContext), 'voiceDna' => !empty($voiceDnaContext)],
        ];
        if (cf_job_mozliwy()) cf_job_start('pb', $job, __FILE__);
        echo json_encode(cf_pb_generacja($job), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    // ── SAVE POST ──
    if ($action === 'save_post') {
        $postData = $payload['post'] ?? null;
        if (!is_array($postData)) {
            throw new InvalidArgumentException('Brak danych posta.', 400);
        }
        savePost($postData);
        echo json_encode(['ok' => true]);
        exit;
    }

    // ── LOAD POSTS HISTORY ──
    if ($action === 'load_posts') {
        require_once dirname(__DIR__) . '/../wp-load.php';
        $posts = loadPosts();
        echo json_encode(['ok' => true, 'posts' => $posts], JSON_UNESCAPED_UNICODE);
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

    return "═══ VOICE DNA KURSANTA ═══\n{$combinedPrompt}\n→ Dopasuj styl, ton i słownictwo posta do tego DNA.\n═══════════════════════════════════════════════════════";
}

function loadGeminiConfig(): array {
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji Gemini.', 500);
    $config = require $configPath;
    if (empty($config['api_key'])) throw new RuntimeException('Brak klucza API Gemini.', 500);
    return $config;
}

function loadSystemPrompt(): string {
    $path = __DIR__ . '/post-builder-system-prompt.txt';
    if (!file_exists($path)) throw new RuntimeException('Brak pliku system prompt.', 500);
    return file_get_contents($path);
}

function loadPqsEvaluatorPrompt(): string {
    $path = __DIR__ . '/pqs-evaluator-system-prompt.txt';
    if (!file_exists($path)) throw new RuntimeException('Brak pliku PQS evaluator prompt.', 500);
    return file_get_contents($path);
}

function buildPqsUserPrompt(array $postData, string $topic, string $format, string $pillar, string $bibliaContext): string {
    $parts = [];

    $parts[] = "═══ KONTEKST ═══";
    $parts[] = "TEMAT POSTA: {$topic}";
    $parts[] = "FORMAT: {$format}";
    if ($pillar) $parts[] = "FILAR: {$pillar}";
    if ($bibliaContext) $parts[] = "\n{$bibliaContext}";

    $parts[] = "\n═══ POST DO OCENY ═══";

    // Reconstruct full post text for evaluation
    $post = $postData['post'] ?? [];
    if (!empty($post['hook']))   $parts[] = "HOOK: {$post['hook']}";
    if (!empty($post['bridge'])) $parts[] = "BRIDGE: {$post['bridge']}";
    if (!empty($post['value']) && is_array($post['value'])) {
        $parts[] = "WARTOŚĆ:";
        foreach ($post['value'] as $i => $v) {
            $parts[] = ($i + 1) . ". {$v}";
        }
    }
    if (!empty($post['closer'])) $parts[] = "CLOSER: {$post['closer']}";
    if (!empty($post['cta']))    $parts[] = "CTA: {$post['cta']}";

    $parts[] = "\n═══ METADANE ═══";
    if (!empty($postData['eeiType']))       $parts[] = "Typ E-E-I: {$postData['eeiType']}";
    if (!empty($postData['boldnessLevel'])) $parts[] = "Boldness: {$postData['boldnessLevel']}";
    if (!empty($postData['wordCount']))     $parts[] = "Długość: {$postData['wordCount']} słów";

    $parts[] = "\n→ Oceń ten post PQS 8 kryteriów × 0-2 pkt. Bądź surowy i uczciwy.";

    return implode("\n", $parts);
}

function parsePqsJson(string $raw): array {
    $data = json_decode($raw, true);

    if (!$data) {
        if (preg_match('/```(?:json)?\s*(\{[\s\S]*?\})\s*```/', $raw, $m)) {
            $data = json_decode($m[1], true);
        }
        if (!$data && preg_match('/\{[\s\S]*\}/', $raw, $m)) {
            $data = json_decode($m[0], true);
        }
    }

    if (!$data || !isset($data['pqs'])) {
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
        @file_put_contents($logDir . '/pqs-parse-fail.log',
            date('c') . " | " . mb_substr($raw, 0, 3000) . "\n\n",
            FILE_APPEND
        );
        throw new RuntimeException('PQS evaluator nie zwrócił poprawnego JSON.', 502);
    }

    // Sanitize PQS scores
    $pqs = $data['pqs'];
    $criteria = ['hookPower', 'eeiClarity', 'valuePoints', 'perspectiveShift', 'bibleAlignment', 'ctaStrength', 'sharability', 'boldness', 'process'];
    $total = 0;
    foreach ($criteria as $c) {
        $pqs[$c] = max(0, min(2, (int) ($pqs[$c] ?? 0)));
        $total += $pqs[$c];
    }
    $pqs['total'] = $total;
    $data['pqs'] = $pqs;

    return $data;
}

function buildUserPrompt(
    string $topic, string $hook, string $pillar, string $format,
    string $eeiType, string $style, string $shift, string $ctaType,
    string $length, string $context,
    string $bibliaContext, string $voiceDnaContext,
    string $pipelineContext = '', string $poprzedni = '', string $uwagi = ''
): string {
    $parts = [];

    if ($bibliaContext)  $parts[] = $bibliaContext;
    if ($voiceDnaContext) $parts[] = $voiceDnaContext;

    $parts[] = "═══ PARAMETRY POST BUILDERA ═══";
    $parts[] = "TEMAT: {$topic}";

    if ($hook) {
        $parts[] = "HOOK (z Hook Buildera - użyj bez zmian): {$hook}";
    } else {
        $parts[] = "HOOK: brak - wygeneruj hook na podstawie tematu wg Formuły ELEMENT+OBIETNICA+NAPIĘCIE.";
    }

    $parts[] = "FILAR: " . ($pillar ?: 'Ogólny');
    $parts[] = "FORMAT: {$format}";

    $eeiDesc = [
        'Edukacja'   => 'DOMINANTA E-E-I: Edukacja (60%) - framework/how-to jako rdzeń, ALE wpleć historię (emocja) i dowód transformacji (inspiracja). Wszystkie 3 elementy MUSZĄ być obecne.',
        'Emocja'     => 'DOMINANTA E-E-I: Emocja (60%) - historia/wrażliwość jako rdzeń, ALE z konkretnym tipem (edukacja) i motywacją do zmiany (inspiracja). Wszystkie 3 elementy MUSZĄ być obecne.',
        'Inspiracja' => 'DOMINANTA E-E-I: Inspiracja (60%) - case study/transformacja jako rdzeń, ALE z actionable tipem (edukacja) i emocjonalnym wciągnięciem (emocja). Wszystkie 3 elementy MUSZĄ być obecne.',
    ];
    if ($eeiType && isset($eeiDesc[$eeiType])) {
        $parts[] = $eeiDesc[$eeiType];
    } else {
        $parts[] = "DOMINANTA E-E-I: Zbalansowany - AI balansuje Edukację, Emocję i Inspirację w równych proporcjach (33/33/33). Wszystkie 3 elementy MUSZĄ być obecne.";
    }

    if ($style && $style !== 'Auto') {
        $styleDesc = [
            'Podcast' => 'Podcast - ekspercki, structured, pewny siebie, dane i frameworki.',
            'Home'    => 'Home - ciepły, bliski, conversational, jak do koleżanki.',
            'Raw'     => 'Raw - surowy, bezkompromisowy, zero filtrów, Brutal Truth.',
        ];
        $parts[] = "CONTENT STYLE: " . ($styleDesc[$style] ?? $style);
    }

    if ($shift && $shift !== 'Brak') {
        $parts[] = "PERSPECTIVE SHIFT: {$shift} - wpleć w punkt wartości 2 lub 3.";
    }

    if ($ctaType && $ctaType !== 'Auto') {
        $parts[] = "TYP CTA: {$ctaType}";
    } elseif ($pipelineContext) {
        $parts[] = "TYP CTA: Auto - ale UTRZYMAJ SPÓJNOŚĆ z kontekstem pipeline'u. Jeśli w idei tematu lub komentarzu AI jest już sugestia CTA (np. 'napisz w DM', 'zapisz', 'komentarz'), UŻYJ DOKŁADNIE TEGO CTA. Nie wymyślaj innego.";
        $parts[] = "\n═══ KONTEKST Z PIPELINE (wcześniejsze etapy) ═══";
        $parts[] = $pipelineContext;
    }

    $lengthDesc = [
        'Krótki'       => 'Krótki (50-100 słów, 2-3 punkty wartości)',
        'Standardowy'  => 'Standardowy (100-200 słów, 3-5 punktów wartości)',
        'Rozbudowany'  => 'Rozbudowany (200-400 słów, 5-7 punktów wartości)',
        'Epic'         => 'Epic (400+ słów, 7+ punktów wartości, mini-artykuł)',
    ];
    $parts[] = "DŁUGOŚĆ: " . ($lengthDesc[$length] ?? $lengthDesc['Standardowy']);

    if ($context) {
        $parts[] = "\nDODATKOWY KONTEKST: {$context}";
    }

    if ($poprzedni !== '') {
        $parts[] = "\n═══ POPRZEDNIA WERSJA POSTA (z poprawkami wpisanymi ręcznie przez twórcę) ═══";
        $parts[] = $poprzedni;
        $parts[] = "ZASADA ITERACJI: to NIE jest nowy post. Poprawki twórcy w tej wersji są obowiązujące - zachowaj je co do słowa, chyba że uwagi każą inaczej. Zmień tylko to, czego wymagają UWAGI poniżej; resztę zostaw jak jest. Nie zmieniaj tematu, hooka ani struktury bez wyraźnego powodu w uwagach.";
    }
    if ($uwagi !== '') {
        $parts[] = "\nUWAGI TWÓRCY DO POPRAWY: {$uwagi}";
    }

    $parts[] = $poprzedni !== ''
        ? "\n→ Zwróć poprawioną wersję posta w formacie JSON zgodnym ze specyfikacją. Skup się na JAKOŚCI posta - nie oceniaj go."
        : "\n→ Wygeneruj post w formacie JSON zgodnym ze specyfikacją. Skup się na JAKOŚCI posta - nie oceniaj go.";

    return implode("\n", $parts);
}

function callGemini(string $apiKey, string $model, string $system, string $user, string $stage = 'generate', int $maxTokensOverride = 0): string {
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

    // PQS evaluator needs lower temperature (more consistent scoring)
    $isPqs = ($stage === 'pqs');
    // PQS is pure JSON scoring - disable thinking tokens so they don't eat the output budget (Flash 2.5 is a thinking model)
    /* Ocena to czysty JSON - 8k z zapasem. Sam post pisze model klasy Pro,
       ktory zuzywa tez tokeny na myslenie, wiec zapas ma sens. */
    $maxTokens = $maxTokensOverride > 0 ? $maxTokensOverride : ($isPqs ? 8192 : 24576);
    $generationConfig = [
        'temperature'      => $isPqs ? 0.3 : 0.85,
        'topP'             => $isPqs ? 0.8 : 0.95,
        'topK'             => $isPqs ? 20 : 64,
        'maxOutputTokens'  => $maxTokens,
        'responseMimeType' => 'application/json',
    ];
    if ($isPqs) {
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
        CURLOPT_TIMEOUT        => $isPqs ? 45 : 120,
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
        throw new RuntimeException("AI zwróciło błąd (HTTP {$httpCode}). Spróbuj ponownie.", 502);
    }

    $json = json_decode($raw, true);

    $finishReason = $json['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    if ($finishReason === 'SAFETY') {
        throw new RuntimeException('AI zablokowało treść z powodów bezpieczeństwa. Zmień temat lub hook.', 422);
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
    @file_put_contents($logDir . '/post-builder.log',
        date('c') . " | stage={$stage} | finish={$finishReason} | tokens={$outputTokens} | len=" . strlen($text) . " | maxTokens={$maxTokens}\n",
        FILE_APPEND
    );
    // Log to database for admin dashboard
    cf_zapisz_uzycie('post_builder', (string) $stage, (int) $inputTokens, (int) $outputTokens, (string) $finishReason, (string) $model, ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);

    if ($finishReason === 'MAX_TOKENS') {
        // For PQS: retry once with higher token limit
        if ($isPqs && $maxTokensOverride === 0) {
            logError(new RuntimeException("Post Builder PQS MAX_TOKENS retry: outputTokens={$outputTokens} textLen=" . strlen($text) . " partial=" . mb_substr($text, 0, 200)));
            return callGemini($apiKey, $model, $system, $user, $stage, 8192);
        }
        logError(new RuntimeException("Post Builder MAX_TOKENS [{$stage}]: outputTokens={$outputTokens} textLen=" . strlen($text)));
        throw new RuntimeException('AI nie zmieściło odpowiedzi w limicie tokenów. Spróbuj krótszy format.', 502);
    }

    return $text;
}

function parsePostJson(string $raw): array {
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

    if (!$data || !isset($data['post'])) {
        // Log raw for debugging
        $logDir = __DIR__ . '/logs';
        if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
        @file_put_contents($logDir . '/post-builder-parse-fail.log',
            date('c') . " | " . mb_substr($raw, 0, 3000) . "\n\n",
            FILE_APPEND
        );
        throw new RuntimeException('AI nie zwróciło poprawnego posta. Spróbuj ponownie.', 502);
    }

    // Ensure structure
    $post = $data['post'];
    if (!is_array($post)) {
        throw new RuntimeException('Nieprawidłowa struktura posta.', 502);
    }

    // Remove any self-scoring PQS from generator (Stage 2 handles scoring separately)
    unset($data['pqs'], $data['comment'], $data['suggestions']);

    // Ensure value is array
    if (isset($data['post']['value']) && !is_array($data['post']['value'])) {
        $data['post']['value'] = [$data['post']['value']];
    }

    // Strip markdown formatting (**, __, etc.) from post text
    $stripMd = function($text) {
        if (!is_string($text)) return $text;
        $text = preg_replace('/\*\*(.+?)\*\*/', '$1', $text);
        $text = preg_replace('/__(.+?)__/', '$1', $text);
        $text = preg_replace('/\*(.+?)\*/', '$1', $text);
        return $text;
    };

    foreach (['hook', 'bridge', 'closer', 'cta'] as $field) {
        if (isset($data['post'][$field])) {
            $data['post'][$field] = $stripMd($data['post'][$field]);
        }
    }
    if (isset($data['post']['value']) && is_array($data['post']['value'])) {
        $data['post']['value'] = array_map($stripMd, $data['post']['value']);
    }

    return $data;
}

function savePost(array $postData): void {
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

    // Load existing
    $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
    $stmt->execute([$uid, $pid, 'post_builder_history']);
    $existing = $stmt->fetchColumn();
    $history = $existing ? json_decode($existing, true) : [];
    if (!is_array($history)) $history = [];

    // Add new post
    $postData['savedAt'] = date('c');
    array_unshift($history, $postData);
    $history = array_slice($history, 0, 30); // Max 30 posts

    $jsonData = json_encode($history, JSON_UNESCAPED_UNICODE);

    // Upsert
    if ($existing !== false) {
        $stmt = $pdo->prepare('UPDATE user_tool_data SET data = ?, version = version + 1, updated_at = NOW() WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
        $stmt->execute([$jsonData, $uid, $pid, 'post_builder_history']);
    } else {
        $stmt = $pdo->prepare('INSERT INTO user_tool_data (wp_user_id, profile_id, tool_key, data, version) VALUES (?, ?, ?, ?, 1)');
        $stmt->execute([$uid, $pid, 'post_builder_history', $jsonData]);
    }
}

function loadPosts(): array {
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
    $stmt->execute([$uid, $pid, 'post_builder_history']);
    $raw = $stmt->fetchColumn();
    if (!$raw) return [];

    return json_decode($raw, true) ?: [];
}

function getForgeDb(): PDO {
    $cfg = require dirname(__DIR__) . '/../db-config.php';
    return new PDO(
        'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
        $cfg['user'], $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

function logError(Throwable $e): void {
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
    $msg = date('c') . " | " . $e->getMessage() . " | " . $e->getFile() . ":" . $e->getLine() . "\n";
    @file_put_contents($logDir . '/post-builder.log', $msg, FILE_APPEND);
}


/** Jedno zrodlo generacji posta (web fallback + worker w tle): post + niezalezna ocena PQS. */
function cf_pb_generacja(array $job): array
{
    $config = loadGeminiConfig();
    $rawText = callGemini($config['api_key'], $config['model'], (string) $job['system'], (string) $job['user'], 'generate');
    $data    = parsePostJson($rawText);
    $pqsPrompt = loadPqsEvaluatorPrompt();
    $pqsUserPrompt = buildPqsUserPrompt($data, (string) $job['topic'], (string) $job['format'], (string) $job['pillar'], (string) $job['biblia']);
    try {
        $pqsRaw  = callGemini($config['api_key'], $config['model'], $pqsPrompt, $pqsUserPrompt, 'pqs');
        $pqsData = parsePqsJson($pqsRaw);
        if (function_exists('cf_dopisz_ocene')) cf_dopisz_ocene((int) ($pqsData['pqs']['total'] ?? 0));
        $data['pqs']         = $pqsData['pqs'];
        $data['comment']     = $pqsData['comment'] ?? '';
        $data['suggestions'] = $pqsData['suggestions'] ?? [];
    } catch (Throwable $e) {
        logError($e);
        $data['pqs'] = ['hookPower' => 0, 'eeiClarity' => 0, 'valuePoints' => 0, 'perspectiveShift' => 0, 'bibleAlignment' => 0, 'ctaStrength' => 0, 'sharability' => 0, 'boldness' => 0, 'process' => 0, 'total' => 0];
        $data['comment']     = 'Ocena PQS chwilowo niedostępna - post wygenerowany prawidłowo.';
        $data['suggestions'] = [];
    }
    return ['ok' => true, 'data' => $data, 'context' => $job['context']];
}
