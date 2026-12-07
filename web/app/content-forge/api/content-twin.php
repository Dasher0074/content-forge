<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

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
    enforceRateLimit(10, 60);

    $payload = readJsonInput(50000);
    $mode     = isset($payload['mode']) ? trim((string) $payload['mode']) : '';
    $formData = is_array($payload['formData'] ?? null) ? $payload['formData'] : [];

    if (!in_array($mode, ['repurpose', 'testimonial', 'va'], true)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Nieznany tryb: ' . htmlspecialchars($mode)], JSON_UNESCAPED_UNICODE);
        exit;
    }

    validateFormData($mode, $formData);

    $bibliaContext  = loadBibliaProfile();
    $voiceDnaContext = loadVoiceDna();
    $config         = loadGeminiConfig();
    $systemPrompt   = loadSystemPrompt($mode);
    $userPrompt     = buildUserPrompt($mode, $formData, $bibliaContext, $voiceDnaContext);

    $prompt = shouldUseMock()
        ? buildMockPrompt($mode, $formData)
        : callGeminiText($config['api_key'], $config['model'], $systemPrompt, $userPrompt);

    echo json_encode([
        'ok'     => true,
        'prompt' => $prompt,
        'mode'   => $mode,
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    $status = (int) $e->getCode();
    if ($status < 400 || $status > 599) {
        $status = 500;
    }
    logError($e);
    http_response_code($status);
    $msg = $status >= 500 ? 'Nie udało się wygenerować. Spróbuj ponownie.' : $e->getMessage();
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
}

// ─────────────────────────────────────────────────────────
// Validation
// ─────────────────────────────────────────────────────────

function validateFormData(string $mode, array $data): void
{
    if ($mode === 'repurpose') {
        $post = trim($data['r_post'] ?? '');
        if (mb_strlen($post) < 20) {
            throw new InvalidArgumentException('Wklej post do repurposingu (min. 20 znaków).', 422);
        }
        $checked = $data['_checked'] ?? [];
        if (empty($checked)) {
            throw new InvalidArgumentException('Wybierz przynajmniej jeden format docelowy.', 422);
        }
    }

    if ($mode === 'testimonial') {
        $raw = trim($data['t_raw'] ?? '');
        if (mb_strlen($raw) < 10) {
            throw new InvalidArgumentException('Wklej testimonial klienta (min. 10 znaków).', 422);
        }
        $checked = $data['_checked'] ?? [];
        if (empty($checked)) {
            throw new InvalidArgumentException('Wybierz przynajmniej jeden format docelowy.', 422);
        }
    }

    if ($mode === 'va') {
        $task = trim($data['va_task'] ?? '');
        if (mb_strlen($task) < 10) {
            throw new InvalidArgumentException('Opisz zadanie VA (min. 10 znaków).', 422);
        }
    }
}

// ─────────────────────────────────────────────────────────
// User Prompt Builders
// ─────────────────────────────────────────────────────────

function buildUserPrompt(string $mode, array $data, string $biblia, string $dna): string
{
    $parts = [];
    if ($biblia !== '') {
        $parts[] = $biblia;
    }
    if ($dna !== '') {
        $parts[] = $dna;
    }

    switch ($mode) {
        case 'repurpose':
            $post     = mb_substr(trim($data['r_post'] ?? ''), 0, 5000);
            $checked  = $data['_checked'] ?? [];
            $formats  = is_array($checked) ? implode(', ', $checked) : (string) $checked;
            $parts[]  = implode("\n", [
                "NARZĘDZIE: Repurposing Tool",
                "",
                "FORMATY DO WYGENEROWANIA PROMPTA: {$formats}",
                "",
                "ORYGINALNY POST:",
                "═══════════════════════════════",
                $post,
                "═══════════════════════════════",
            ]);
            break;

        case 'testimonial':
            $raw      = mb_substr(trim($data['t_raw'] ?? ''), 0, 3000);
            $context  = mb_substr(trim($data['t_context'] ?? ''), 0, 500);
            $checked  = $data['_checked'] ?? [];
            $formats  = is_array($checked) ? implode(', ', $checked) : (string) $checked;
            $ctxLine  = $context !== '' ? $context : 'nie podano';
            $parts[]  = implode("\n", [
                "NARZĘDZIE: Testimonial Tool",
                "",
                "FORMATY DO WYGENEROWANIA PROMPTA: {$formats}",
                "KONTEKST WSPÓŁPRACY: {$ctxLine}",
                "",
                "SUROWY TESTIMONIAL KLIENTA:",
                "═══════════════════════════════",
                $raw,
                "═══════════════════════════════",
            ]);
            break;

        case 'va':
            $task   = mb_substr(trim($data['va_task'] ?? ''), 0, 1000);
            $type   = mb_substr(trim($data['va_type'] ?? ''), 0, 100);
            $style  = mb_substr(trim($data['va_style'] ?? ''), 0, 100);
            $req    = mb_substr(trim($data['va_req'] ?? ''), 0, 500);
            $reqLine = $req !== '' ? $req : 'brak dodatkowych wymagań';
            $parts[] = implode("\n", [
                "NARZĘDZIE: VA Brief Tool",
                "",
                "CO VA MA PRZEJĄĆ:",
                $task,
                "",
                "TYP VA: {$type}",
                "STYL BRIEFU: {$style}",
                "DODATKOWE WYMAGANIA: {$reqLine}",
            ]);
            break;
    }

    return implode("\n\n", $parts);
}

// ─────────────────────────────────────────────────────────
// Mock (for testing without Gemini)
// ─────────────────────────────────────────────────────────

function buildMockPrompt(string $mode, array $data): string
{
    $labels = [
        'repurpose'  => 'Repurposing Tool',
        'testimonial' => 'Testimonial Tool',
        'va'          => 'VA Brief Tool',
    ];
    return "[MOCK - {$labels[$mode]}]\n\nTo jest testowy output bez połączenia z Gemini API. Prompt zostałby tu wygenerowany na podstawie danych formularza i kontekstu marki.";
}

// ─────────────────────────────────────────────────────────
// Gemini - plain text response (no JSON mode)
// ─────────────────────────────────────────────────────────

function callGeminiText(string $apiKey, string $model, string $systemPrompt, string $userPrompt): string
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('Na serwerze nie jest dostępne rozszerzenie cURL dla PHP.', 500);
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
            [
                'role'  => 'user',
                'parts' => [['text' => $userPrompt]],
            ],
        ],
        'generationConfig' => [
            'temperature'     => 0.6,
            'maxOutputTokens' => 8192,
            // Gemini 3 odrzuca budzet myslenia rowny zero - minimum, ktore przechodzi.
            'thinkingConfig'  => ['thinkingBudget' => 256],
        ],
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT        => 60,
    ]);

    $resp   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err    = curl_error($ch);
    curl_close($ch);

    if ($resp === false || $err !== '') {
        throw new RuntimeException('Błąd połączenia z usługą AI.', 502);
    }
    if ($status < 200 || $status >= 300) {
        throw new RuntimeException('Usługa AI zwróciła błąd (' . $status . '). Spróbuj ponownie.', 502);
    }

    $decoded = json_decode((string) $resp, true);

    $finishReason = $decoded['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    $outputTokens = $decoded['usageMetadata']['candidatesTokenCount'] ?? 0;
    $inputTokens  = $decoded['usageMetadata']['promptTokenCount'] ?? 0;

    require_once __DIR__ . '/usage-logger.php';
    logToolUsage('content_twin', 'generate', $inputTokens, $outputTokens, $finishReason, $model, ['th' => (int) ($decoded['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($decoded['modelVersion'] ?? '')]);

    $text    = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';

    if (!is_string($text) || trim($text) === '') {
        logRawResponse((string) $resp);
        throw new RuntimeException('Usługa AI nie zwróciła treści.', 502);
    }

    return trim($text);
}

// ─────────────────────────────────────────────────────────
// Helpers - copied from jjc-sequence.php pattern
// ─────────────────────────────────────────────────────────

function loadGeminiConfig(): array
{
    $defaultPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    $configPath  = getenv('GEMINI_CONFIG_PATH') ?: $defaultPath;
    $config      = [];

    if (is_file($configPath)) {
        $loaded = require $configPath;
        if (is_array($loaded)) {
            $config = $loaded;
        }
    }

    $apiKey = trim((string) ($config['api_key'] ?? getenv('GEMINI_API_KEY') ?? ''));
    $model  = trim((string) ($config['model']   ?? getenv('GEMINI_MODEL')   ?? 'gemini-pro-latest'));

    if ($apiKey === '') {
        throw new RuntimeException('Brakuje konfiguracji Gemini API.', 500);
    }

    return ['api_key' => $apiKey, 'model' => $model];
}

function loadSystemPrompt(string $mode): string
{
    $map = [
        'repurpose'  => 'repurpose-system-prompt.txt',
        'testimonial' => 'testimonial-system-prompt.txt',
        'va'          => 'va-system-prompt.txt',
    ];
    $path = __DIR__ . '/' . ($map[$mode] ?? '');
    if (!is_file($path)) {
        throw new RuntimeException("Brak pliku system prompt dla trybu: {$mode}", 500);
    }
    return (string) file_get_contents($path);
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
        throw new InvalidArgumentException('Nieprawidłowy format danych.', 400);
    }
    return $decoded;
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
        $pid = isset($_GET['pid']) ? max(0, (int) $_GET['pid']) : 0;

        $dbCfg = require dirname(__DIR__) . '/../db-config.php';
        $pdo   = new PDO(
            'mysql:host=' . $dbCfg['host'] . ';dbname=' . $dbCfg['dbname'] . ';charset=' . $dbCfg['charset'],
            $dbCfg['user'], $dbCfg['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );

        $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
        $stmt->execute([$uid, $pid, 'voice_dna']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return '';

        $raw        = json_decode($row['data'], true) ?: [];
        $activeIdx  = $raw['activeStyleIdx'] ?? -1;
        $styles     = $raw['styles'] ?? [];

        if ($activeIdx >= 0 && isset($styles[$activeIdx])) {
            $style  = $styles[$activeIdx];
            $prompt = $style['combined_prompt'] ?? '';
            if ($prompt) {
                return "═══ DNA GŁOSU / STYL PISANIA: {$style['name']} ═══\n{$prompt}\n═══ KONIEC DNA GŁOSU ═══\nWAŻNE: Uwzględnij ten styl pisania - ton, hooki, storytelling i formatowanie muszą pasować do DNA głosu twórcy.";
            }
        }

        $combined = $raw['combined_prompt'] ?? '';
        if ($combined) {
            return "═══ DNA GŁOSU / STYL PISANIA ═══\n{$combined}\n═══ KONIEC DNA GŁOSU ═══\nWAŻNE: Uwzględnij ten styl pisania.";
        }

        return '';
    } catch (Throwable $e) {
        return '';
    }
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
    $key = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $ip);
    $dir = sys_get_temp_dir() . '/ct-rate-limit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    $file = $dir . '/' . $key . '.json';
    $now  = time();
    $data = ['start' => $now, 'count' => 0];

    if (is_file($file)) {
        $raw = json_decode((string) file_get_contents($file), true);
        if (is_array($raw)) {
            $data = $raw;
        }
    }

    if (($now - (int) $data['start']) > $window) {
        $data = ['start' => $now, 'count' => 0];
    }

    $data['count'] = (int) $data['count'] + 1;
    file_put_contents($file, json_encode($data));

    if ($data['count'] > $limit) {
        throw new RuntimeException('Zbyt wiele zapytań. Odczekaj chwilę i spróbuj ponownie.', 429);
    }
}

function shouldUseMock(): bool
{
    if (isset($_GET['mock']) && $_GET['mock'] === '1') return true;
    $env = getenv('CT_MOCK');
    return $env === '1' || $env === 'true';
}

function logRawResponse(string $text): void
{
    $dir  = __DIR__ . '/logs';
    if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
    $file = $dir . '/ct-raw.log';
    @file_put_contents($file, sprintf("[%s] RAW: %s\n", date('c'), mb_substr($text, 0, 2000)), FILE_APPEND);
}

function logError(Throwable $e): void
{
    $dir  = __DIR__ . '/logs';
    if (!is_dir($dir)) { @mkdir($dir, 0700, true); }
    $file = $dir . '/error.log';
    @file_put_contents(
        $file,
        sprintf("[%s] content-twin: %s (%s:%d)\n", date('c'), $e->getMessage(), $e->getFile(), $e->getLine()),
        FILE_APPEND
    );
}
