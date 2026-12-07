<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

require_once __DIR__ . '/cf-jobs.php';
if (PHP_SAPI === 'cli') {
    $k = array_search('--job', $GLOBALS['argv'] ?? [], true);
    if ($k !== false && isset($GLOBALS['argv'][$k + 1])) cf_job_wykonaj_wspolne('hs', (string) $GLOBALS['argv'][$k + 1], 'cf_hs_generacja');
    return;
}

header('Content-Type: application/json; charset=utf-8');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Dozwolona jest tylko metoda POST.'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

try {
    enforceOrigin();
    $payload = readJsonInput(15000);
    // Status odpytywany co 2,5 s - MUSI byc przed limiterem (5/min by go ubilo).
    if (($payload['action'] ?? '') === 'status') { cf_job_status('hs', $payload, 'hook_strategy'); }
    enforceRateLimit(5, 60);
    $hooks   = $payload['hooks']  ?? [];
    $format  = mb_substr(trim((string) ($payload['format'] ?? 'Post tekstowy')), 0, 50);
    $topic   = mb_substr(trim((string) ($payload['topic']  ?? '')), 0, 200);

    if (empty($hooks) || !is_array($hooks)) {
        echo json_encode(['ok' => false, 'error' => 'Brak hooków do analizy.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $config       = loadGeminiConfig();
    $systemPrompt = buildSystemPrompt();
    $userPrompt   = buildStrategyUserPrompt($hooks, $format, $topic);

    $job = ['system' => $systemPrompt, 'user' => $userPrompt];
    if (cf_job_mozliwy()) cf_job_start('hs', $job, __FILE__);
    echo json_encode(cf_hs_generacja($job), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    $status = (int) $e->getCode();
    if ($status < 400 || $status > 599) $status = 500;
    if ($status >= 500) {
        error_log('hook-strategy: ' . $e->getMessage());
    }
    http_response_code($status);
    $msg = $status >= 500 ? 'Nie udało się wygenerować. Spróbuj ponownie.' : $e->getMessage();
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
}

// ─────────────────────────────────────────────────────────
// System prompt
// ─────────────────────────────────────────────────────────

function buildSystemPrompt(): string
{
    return <<<'PROMPT'
Jesteś doświadczonym analitykiem contentu i ekspertem od testowania hooków na social media dla polskich twórców.
Twoje zadanie: przeanalizuj zestaw wygenerowanych hooków i stwórz konkretną, użyteczną strategię testowania.

ZASADY ANALIZY:
- Bądź bezlitośnie konkretny - żadnych ogólnych rad w stylu "testuj regularnie"
- Wybieraj hooki na podstawie MECHANIZMU (typ napięcia + struktura), nie tylko score
- Uzasadnij każdy wybór jednym zdaniem: co konkretnie sprawia, że ten hook ma szansę wygrać
- Czas testu dostosuj do formatu: Reel/TikTok = 24-48h, Post = 48-72h, LinkedIn = 5-7 dni
- Sygnał wygranej = konkretna liczba lub proporcja (np. "CTR > 4%", "komentarze > 15 w pierwszej godzinie")
- Pro Tip musi być zaskakujący i nieoczywisty - coś czego twórca nie zrobi sam z siebie

ZASADA WYBORU KOLEJNOŚCI:
1. TEST 1 = hook z najwyższym prawdopodobieństwem zatrzymania scrollu (Bold + konkretna liczba lub silne napięcie emocjonalne)
2. TEST 2 = hook który maksymalizuje sharing (Relacyjna Prawda lub Kontrowersja)
3. TEST 3 = hook bezpieczny jako "baseline" (najwyższy score ogólny)
Jeśli żaden nie spełnia kryterium - wybierz po prostu najlepszy dostępny i wyjaśnij kompromis.

Zwróć WYŁĄCZNIE poprawny JSON (bez markdown, bez tekstu przed ani po):
{
  "kolejnosc": [
    {"hookIdx": 0, "etykieta": "TEST 1 - Zasięg", "powod": "konkretny mechanizm max 15 słów"},
    {"hookIdx": 2, "etykieta": "TEST 2 - Sharing", "powod": "..."},
    {"hookIdx": 4, "etykieta": "TEST 3 - Baseline", "powod": "..."}
  ],
  "metryka": "główna metryka do obserwacji (max 12 słów)",
  "czasTestu": "jak długo testować każdy hook (max 12 słów)",
  "sygnalWygranej": "konkretny próg który oznacza wygraną (max 15 słów)",
  "proTip": "nieoczywista wskazówka która realnie zwiększy skuteczność testu (max 25 słów)"
}
PROMPT;
}

// ─────────────────────────────────────────────────────────
// User prompt builder
// ─────────────────────────────────────────────────────────

function buildStrategyUserPrompt(array $hooks, string $format, string $topic): string
{
    $parts = [];
    $parts[] = "FORMAT PUBLIKACJI: {$format}";
    if ($topic) $parts[] = "TEMAT: {$topic}";
    $parts[] = "";
    $parts[] = "HOOKI DO ANALIZY (indeksy od 0):";

    foreach ($hooks as $i => $h) {
        if (!is_array($h)) continue;
        $num      = $i + 1;
        $score    = (int) ($h['score']    ?? 5);
        $boldness = (string) ($h['boldness'] ?? '?');
        $type     = (string) ($h['type']     ?? '?');
        $napiecie = (string) ($h['formula']['napiecie'] ?? $h['napiecie'] ?? '?');
        $sharability = (string) ($h['sharability'] ?? '?');
        $text     = mb_substr((string) ($h['text'] ?? ''), 0, 150);

        $parts[] = "Hook #{$num} (idx:{$i}) | Typ: {$type} | {$boldness} | Score:{$score}/10 | Sharability:{$sharability} | Napięcie: {$napiecie}";
        $parts[] = "  \"" . str_replace('"', "'", $text) . "\"";
    }

    $parts[] = "";
    $parts[] = "Wskaż dokładnie 3 hooki do testowania w kolejności (użyj ich idx 0-" . (count($hooks) - 1) . ").";
    $parts[] = "Podaj konkretny powód dla każdego - co w jego mechanizmie uzasadnia wybór.";

    return implode("\n", $parts);
}

// ─────────────────────────────────────────────────────────
// JSON parser
// ─────────────────────────────────────────────────────────

function parseStrategyJson(string $raw): array
{
    $clean = preg_replace('/^```(?:json)?\s*/i', '', trim($raw));
    $clean = preg_replace('/\s*```$/', '', (string) $clean);
    $clean = trim((string) $clean);

    $decoded = json_decode($clean, true);
    if (!is_array($decoded)) {
        if (preg_match('/\{[\s\S]*\}/u', $clean, $m)) {
            $decoded = json_decode($m[0], true);
        }
    }

    if (!is_array($decoded)) {
        throw new RuntimeException('AI zwróciło nieprawidłowy format strategii. Spróbuj ponownie.', 502);
    }

    $kolejnosc = [];
    foreach (($decoded['kolejnosc'] ?? []) as $item) {
        if (!is_array($item)) continue;
        $kolejnosc[] = [
            'hookIdx'  => max(0, (int) ($item['hookIdx']  ?? 0)),
            'etykieta' => (string) ($item['etykieta'] ?? 'TEST'),
            'powod'    => (string) ($item['powod']    ?? ''),
        ];
    }

    return [
        'kolejnosc'      => $kolejnosc,
        'metryka'        => (string) ($decoded['metryka']        ?? ''),
        'czasTestu'      => (string) ($decoded['czasTestu']      ?? ''),
        'sygnalWygranej' => (string) ($decoded['sygnalWygranej'] ?? ''),
        'proTip'         => (string) ($decoded['proTip']         ?? ''),
    ];
}

// ─────────────────────────────────────────────────────────
// Gemini call - temperatura 0.4 (analityczna)
// ─────────────────────────────────────────────────────────

function callGemini(string $apiKey, string $model, string $systemPrompt, string $userPrompt): string
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('Brak rozszerzenia cURL.', 500);
    }

    $url = sprintf(
        'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
        rawurlencode($model),
        rawurlencode($apiKey)
    );

    $payload = [
        'systemInstruction' => [
            'role'  => 'system',
            'parts' => [['text' => $systemPrompt]],
        ],
        'contents' => [
            ['role' => 'user', 'parts' => [['text' => $userPrompt]]],
        ],
        'generationConfig' => [
            'temperature'     => 0.4,   // Analityczny - niższa temperatura = precyzyjniejsze decyzje
            'maxOutputTokens' => 8192,  // Zwiększony limit - thinking model zużywa tokeny na reasoning przed outputem
            'thinkingConfig'  => ['thinkingBudget' => 1024], // Ogranicz reasoning do 1024 tok - tu wystarczy prosty JSON
        ],
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT        => 45,
    ]);

    $resp   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err    = curl_error($ch);
    curl_close($ch);

    if ($resp === false || $err !== '') {
        throw new RuntimeException('Błąd połączenia z Gemini API.', 502);
    }
    if ($status < 200 || $status >= 300) {
        throw new RuntimeException("Gemini API zwróciło błąd ({$status}).", 502);
    }

    $decoded = json_decode((string) $resp, true);

    // gemini-2.5-pro (thinking model): parts[0] may be internal reasoning (thought:true),
    // actual output is in the first part WITHOUT the "thought" flag.
    $text = '';
    $parts = $decoded['candidates'][0]['content']['parts'] ?? [];
    foreach ($parts as $part) {
        if (!empty($part['thought'])) continue;   // skip thinking tokens
        if (isset($part['text']) && trim((string) $part['text']) !== '') {
            $text = trim((string) $part['text']);
            break;
        }
    }

    $finishReason = $decoded['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    $outputTokens = $decoded['usageMetadata']['candidatesTokenCount'] ?? 0;
    $inputTokens  = $decoded['usageMetadata']['promptTokenCount'] ?? 0;

    cf_zapisz_uzycie('hook_strategy', 'generate', (int) $inputTokens, (int) $outputTokens, (string) $finishReason, (string) $model, ['th' => (int) ($decoded['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($decoded['modelVersion'] ?? '')]);

    if ($text === '') {
        // Detailed debug info to surface in error message
        $blocked      = isset($decoded['promptFeedback']['blockReason'])
            ? ' Blokada: ' . $decoded['promptFeedback']['blockReason']
            : '';
        throw new RuntimeException(
            "Gemini nie zwróciło treści strategii (finishReason: {$finishReason}){$blocked}. Spróbuj ponownie.",
            502
        );
    }

    return $text;
}

// ─────────────────────────────────────────────────────────
// Helpers
// ─────────────────────────────────────────────────────────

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
    if ($apiKey === '') {
        throw new RuntimeException('Brakuje konfiguracji Gemini API.', 500);
    }

    return ['api_key' => $apiKey, 'model' => 'gemini-2.5-pro'];
}

function readJsonInput(int $maxBytes): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        throw new InvalidArgumentException('Brak danych wejściowych.', 400);
    }
    if (strlen($raw) > $maxBytes) {
        throw new InvalidArgumentException('Payload jest zbyt duży.', 413);
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        throw new InvalidArgumentException('Nieprawidłowy format danych JSON.', 400);
    }
    return $decoded;
}

function enforceOrigin(): void
{
    $allowed = [
        cf_origin_wlasny(),
    ];
    $origin  = $_SERVER['HTTP_ORIGIN']  ?? '';
    $referer = $_SERVER['HTTP_REFERER'] ?? '';

    $ok = false;
    foreach ($allowed as $a) {
        if ($origin === $a || str_starts_with($referer, $a)) { $ok = true; break; }
    }

    if (!$ok) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Niedozwolone źródło.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

function enforceRateLimit(int $limit, int $window): void
{
    $ip  = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = sys_get_temp_dir() . '/hs_rl_' . md5($ip);
    $now = time();

    $data = ['count' => 0, 'start' => $now];
    if (is_file($key)) {
        $loaded = json_decode((string) file_get_contents($key), true);
        if (is_array($loaded)) $data = $loaded;
    }

    if ($now - $data['start'] > $window) {
        $data = ['count' => 0, 'start' => $now];
    }

    $data['count']++;
    file_put_contents($key, json_encode($data), LOCK_EX);

    if ($data['count'] > $limit) {
        http_response_code(429);
        echo json_encode(['ok' => false, 'error' => 'Zbyt wiele zapytań. Poczekaj chwilę.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}


/** Jedno zrodlo analizy strategii hookow dla web i workera. */
function cf_hs_generacja(array $job): array
{
    $config  = loadGeminiConfig();
    $rawText = callGemini($config['api_key'], $config['model'], (string) $job['system'], (string) $job['user']);
    return ['ok' => true] + parseStrategyJson($rawText);
}
