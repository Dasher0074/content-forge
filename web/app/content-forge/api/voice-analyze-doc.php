<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

/**
 * Voice DNA Analyzer (Document) - analyzes a style description document to extract writing style DNA
 * POST /content-forge/api/voice-analyze-doc.php
 * Body: { "text": "...", "name": "optional style name", "pid": 0 }
 * Returns: { "ok": true, "dna": { ... structured voice DNA ... }, "combined_prompt": "..." }
 */

// Suppress notices/warnings from output - they break JSON responses
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

// CORS for www/non-www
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
    echo json_encode(['ok' => false, 'error' => 'POST only'], JSON_UNESCAPED_UNICODE);
    exit;
}

// WordPress auth + membership 6/7 albo whitelist
require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();
$userId = get_current_user_id();

// Rate limit: max 5 analyses per hour
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$rateKey = 'voice_analyze_doc_' . $userId;
$now = time();
$attempts = $_SESSION[$rateKey] ?? [];
$attempts = array_filter($attempts, fn($t) => $t > $now - 3600);
if (count($attempts) >= 5) {
    http_response_code(429);
    echo json_encode(['ok' => false, 'error' => 'Max 5 analiz na godzinę. Spróbuj później.'], JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $body = json_decode(file_get_contents('php://input'), true);
    if (!$body || !isset($body['text']) || !is_string($body['text'])) {
        throw new Exception('Pole "text" jest wymagane.', 400);
    }

    $text = trim($body['text']);
    $textLen = mb_strlen($text);

    if ($textLen < 100) {
        throw new Exception('Dokument jest za krótki. Minimum 100 znaków.', 400);
    }
    if ($textLen > 15000) {
        throw new Exception('Dokument jest za długi. Maksimum 15000 znaków.', 400);
    }

    $pid = (int)($body['pid'] ?? 0);

    // Load Gemini config
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    $config = require $configPath;

    $systemPrompt = <<<PROMPT
Jesteś ekspertem od analizy stylu pisania w social media. Otrzymujesz dokument opisujący styl komunikacji danej osoby - może to być analiza przygotowana przez asystenta AI, opis stylu, notatki o głosie marki lub podobny materiał.

Twoim zadaniem jest wyciągnąć z tego dokumentu ustrukturyzowane "DNA głosu" w formacie JSON.

Jeśli dokument zawiera już gotowe odpowiedzi na dane pola - przepisz je. Jeśli nie - wydedukuj z kontekstu. Jeśli brak informacji - napisz "Brak danych w dokumencie".

Zwróć JSON z następującą strukturą:
{
  "tone": "3-5 słów opisujących ton",
  "sentence_style": "opis stylu zdań",
  "hooks_style": "jak zaczyna posty",
  "cta_style": "jak kończy posty / CTA",
  "vocabulary": "charakterystyczne słowa i zwroty",
  "formatting": "formatowanie tekstu",
  "storytelling": "jak opowiada historie",
  "unique_patterns": "unikalne wzorce stylistyczne",
  "avoid": "czego unikać w komunikacji",
  "summary": "1-2 zdania podsumowujące cały styl - to będzie doklejane do promptów AI"
}

WAŻNE:
- Odpowiedź MUSI być TYLKO poprawnym JSON (bez markdown, bez komentarzy)
- Pisz po polsku
- Bądź konkretna i specyficzna
- ZWIĘZŁOŚĆ: każde pole max 1-2 zdania. Nie pisz elaboracji - same konkrety
- "vocabulary": wypisz max 10 najważniejszych słów/fraz, oddzielone przecinkami
- "summary": dokładnie 1-2 zdania
- Opieraj się TYLKO na tym co jest w dokumencie
PROMPT;

    $userPrompt = "Oto dokument ze stylem komunikacji:\n\n" . $text;

    // Call Gemini
    $response = callGemini($config['api_key'], $config['model'], $systemPrompt, $userPrompt);

    // Debug log - what did Gemini return?
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
    @file_put_contents($logDir . '/voice-analyze-doc-debug.log',
        date('c') . " | response length: " . strlen($response) . " | first 500 chars: " . mb_substr($response, 0, 500) . "\n",
        FILE_APPEND
    );

    // Parse JSON from response
    $dna = parseJsonFromResponse($response);

    if (!$dna || !isset($dna['tone'])) {
        // Log raw response for debugging
        @file_put_contents($logDir . '/voice-analyze-doc-debug.log',
            date('c') . " | PARSE FAILED | raw: " . mb_substr($response, 0, 2000) . "\n",
            FILE_APPEND
        );
        throw new Exception('AI nie zwróciło poprawnej analizy. Spróbuj ponownie.', 500);
    }

    // Add metadata
    $dna['_meta'] = [
        'analyzed_at' => date('c'),
        'type' => 'doc',
        'char_count' => $textLen,
    ];

    // Save to DB
    $cfg = require dirname(__DIR__) . '/../db-config.php';
    $pdo = new PDO(
        'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
        $cfg['user'], $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Load existing voice data to merge (keep both own + inspiration)
    $existing = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
    $existing->execute([$userId, $pid, 'voice_dna']);
    $existingData = $existing->fetchColumn();
    $voiceData = $existingData ? json_decode($existingData, true) : [];

    // Treat doc as "own" style - it describes the person's own communication
    $voiceData['own'] = $dna;

    // Merge into combined summary for prompts
    $voiceData['combined_prompt'] = buildCombinedPrompt($voiceData);

    // Save
    $stmt = $pdo->prepare('INSERT INTO user_tool_data (wp_user_id, profile_id, tool_key, data, version) VALUES (?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE data = VALUES(data), version = version + 1, updated_at = NOW()');
    $stmt->execute([$userId, $pid, 'voice_dna', json_encode($voiceData, JSON_UNESCAPED_UNICODE)]);

    // Log rate limit
    $attempts[] = $now;
    $_SESSION[$rateKey] = $attempts;

    echo json_encode([
        'ok' => true,
        'dna' => $dna,
        'combined_prompt' => $voiceData['combined_prompt'],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    $code = (int)$e->getCode();
    if ($code < 400 || $code > 599) $code = 500;
    logError($e);
    http_response_code($code);
    $msg = $code >= 500 ? 'Nie udało się wygenerować. Spróbuj ponownie.' : $e->getMessage();
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
}

// ─── Helper functions ───

function callGemini(string $apiKey, string $model, string $system, string $user): string
{
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";

    $payload = [
        'system_instruction' => ['parts' => [['text' => $system]]],
        'contents' => [['role' => 'user', 'parts' => [['text' => $user]]]],
        'generationConfig' => [
            'temperature' => 0.3,
            'maxOutputTokens' => 16384,
            'responseMimeType' => 'application/json',
            'thinkingConfig' => ['thinkingBudget' => 8192],
        ],
    ];

    $strzal = static function (array $body) use ($url) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($body),
            CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 90,
        ]);
        $r = curl_exec($ch);
        $c = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return [$r, $c];
    };
    [$raw, $httpCode] = $strzal($payload);
    // Model bez thinkingConfig odpowiada 400 - powtarzamy raz bez tego pola.
    if ($httpCode === 400) {
        unset($payload['generationConfig']['thinkingConfig']);
        [$raw, $httpCode] = $strzal($payload);
    }

    if ($httpCode !== 200) {
        throw new Exception("Gemini API error (HTTP $httpCode)", 502);
    }

    $json = json_decode($raw, true);

    $finishReason = $json['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    $outputTokens = $json['usageMetadata']['candidatesTokenCount'] ?? 0;
    $inputTokens  = $json['usageMetadata']['promptTokenCount'] ?? 0;

    require_once __DIR__ . '/usage-logger.php';
    logToolUsage('voice_analyze_doc', 'generate', $inputTokens, $outputTokens, $finishReason, $model, ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);

    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';

    if (!$text) {
        throw new Exception('Gemini zwróciło pustą odpowiedź.', 502);
    }

    return $text;
}

function parseJsonFromResponse(string $text): ?array
{
    // Try direct parse
    $data = json_decode($text, true);
    if ($data) return $data;

    // Try extracting from markdown code block
    if (preg_match('/```(?:json)?\s*(\{[\s\S]*?\})\s*```/', $text, $m)) {
        $data = json_decode($m[1], true);
        if ($data) return $data;
    }

    // Try finding first { ... }
    if (preg_match('/\{[\s\S]*\}/', $text, $m)) {
        $data = json_decode($m[0], true);
        if ($data) return $data;
    }

    return null;
}

function buildCombinedPrompt(array $voiceData): string
{
    $parts = [];

    if (!empty($voiceData['own']['summary'])) {
        $parts[] = "MÓJ STYL PISANIA: " . $voiceData['own']['summary'];
        if (!empty($voiceData['own']['tone'])) $parts[] = "Ton: " . $voiceData['own']['tone'];
        if (!empty($voiceData['own']['sentence_style'])) $parts[] = "Styl zdań: " . $voiceData['own']['sentence_style'];
        if (!empty($voiceData['own']['hooks_style'])) $parts[] = "Hooki: " . $voiceData['own']['hooks_style'];
        if (!empty($voiceData['own']['vocabulary'])) $parts[] = "Słownictwo: " . $voiceData['own']['vocabulary'];
        if (!empty($voiceData['own']['avoid'])) $parts[] = "UNIKAJ: " . $voiceData['own']['avoid'];
    }

    if (!empty($voiceData['inspiration']['summary'])) {
        $parts[] = "\nINSPIRACJA STYLEM: " . $voiceData['inspiration']['summary'];
        if (!empty($voiceData['inspiration']['hooks_style'])) $parts[] = "Hooki wzorcowe: " . $voiceData['inspiration']['hooks_style'];
        if (!empty($voiceData['inspiration']['storytelling'])) $parts[] = "Storytelling wzorcowy: " . $voiceData['inspiration']['storytelling'];
    }

    return implode("\n", $parts);
}

function logError(Throwable $e): void
{
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
    $msg = date('c') . " | " . $e->getMessage() . " | " . $e->getFile() . ":" . $e->getLine() . "\n";
    @file_put_contents($logDir . '/voice-analyze-doc.log', $msg, FILE_APPEND);
}
