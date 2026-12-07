<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

/**
 * Voice DNA Analyzer - analyzes posts to extract writing style DNA
 * POST /content-forge/api/voice-analyze.php
 * Body: { "posts": ["post1 text", "post2 text", ...], "type": "own"|"inspiration" }
 * Returns: { "ok": true, "dna": { ... structured voice DNA ... } }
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
$rateKey = 'voice_analyze_' . $userId;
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
    if (!$body || !is_array($body['posts'] ?? null) || count($body['posts']) < 1) {
        throw new Exception('Wklej minimum 1 post do analizy.', 400);
    }

    $posts = array_slice($body['posts'], 0, 20); // max 20 posts
    $posts = array_map(fn($p) => mb_substr(trim($p), 0, 3000), $posts); // max 3000 chars each
    $posts = array_filter($posts, fn($p) => mb_strlen($p) >= 20); // min 20 chars

    if (count($posts) < 1) {
        throw new Exception('Posty są za krótkie. Minimum 20 znaków.', 400);
    }

    $type = ($body['type'] ?? 'own') === 'inspiration' ? 'inspiration' : 'own';

    // Load Gemini config
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    $config = require $configPath;

    // Build analysis prompt
    $postsText = '';
    foreach ($posts as $i => $p) {
        $postsText .= "--- POST " . ($i + 1) . " ---\n" . $p . "\n\n";
    }

    $typeContext = $type === 'own'
        ? "To są WŁASNE posty tej osoby. Wyciągnij z nich jej unikalny styl pisania."
        : "To są posty WZORCOWE - osoba chce pisać w podobnym stylu. Wyciągnij techniki i wzorce stylistyczne do naśladowania.";

    /* Profil z obcym jezykiem tresci potrzebuje DNA opisanego W TYM jezyku - inaczej analiza
       opisuje polski rytm, ktory potem model przekłada na niemiecki i slychac przeklad.
       Decyzja autorki 03.09: analiza ma byc pelna, nie skrocona do opisu cech. */
    require_once __DIR__ . '/biblia-context.php';
    $jezykKod = 'pl';
    try { $jezykKod = cf_jezyk_kod(cf_biblia_surowa()); } catch (Throwable $e) {}
    $jezykNota = '';
    if ($jezykKod !== 'pl') {
        $j = cf_jezyki()[$jezykKod];
        $jezykNota = "\n\nJĘZYK PROFILU: {$j['wlasna']} ({$j['nazwa']}). Ten twórca publikuje {$j['po']}.\n"
          . "- Pola opisujące styl (vocabulary, hooks_style, cta_style, unique_patterns) podawaj z PRZYKŁADAMI {$j['po']} - "
          . "cytuj zwroty tak, jak realnie padają w tym języku, nie tłumacz ich na polski.\n"
          . "- Jeśli próbki są po polsku, a profil publikuje {$j['po']}, napisz to wprost w polu summary: "
          . "styl da się odczytać, ale próbki w docelowym języku dadzą dokładniejsze DNA.\n"
          . "- Wychwyć rzeczy nieprzekładalne: partykuły, skróty, formy grzecznościowe i slang typowe dla tego języka.";
    }

    $systemPrompt = <<<PROMPT
Jesteś ekspertem od analizy stylu pisania w social media. Analizujesz posty i wyciągasz z nich "DNA głosu" - unikalny wzorzec stylistyczny.

$typeContext$jezykNota

Przeanalizuj posty i zwróć JSON z następującą strukturą:
{
  "tone": "3-5 słów opisujących ton (np. 'bezpośredni, szczery, z przymrużeniem oka')",
  "sentence_style": "opis stylu zdań (np. 'Krótkie, urywane. Dużo kropek. Zdania jak strzały.')",
  "hooks_style": "jak zaczyna posty (np. 'Pytania retoryczne, kontrowersyjne tezy, liczby')",
  "cta_style": "jak kończy posty / wezwania do działania (np. 'Soft CTA w komentarzach, pytanie do czytelnika')",
  "vocabulary": "charakterystyczne słowa/zwroty (np. 'używa: kurde, no bo, serio. Unika: korporacyjnego żargonu')",
  "formatting": "formatowanie tekstu (np. 'Dużo enterów. Emoji rzadko. Pogrubienia w kluczowych zdaniach.')",
  "storytelling": "jak opowiada historie (np. 'Zaczyna od środka akcji. Osobiste anegdoty. Lekcja na końcu.')",
  "unique_patterns": "cokolwiek unikalnego w stylu (np. 'Numeruje myśli. Pisze jak mówi. Metafory z gotowania.')",
  "avoid": "czego ta osoba NIE robi (np. 'Brak emoji spam. Brak clickbaitu. Nie pisze w 3 osobie.')",
  "summary": "1-2 zdania podsumowujące cały styl - to będzie doklejane do promptów AI"
}

WAŻNE:
- Odpowiedź MUSI być TYLKO poprawnym JSON (bez markdown, bez komentarzy)
- Opis analizy pisz po polsku (czyta go twórca), ale CYTOWANE zwroty zostaw w języku oryginału
- Bądź konkretna i specyficzna - nie ogólnikowa
- Opieraj się TYLKO na tym co widzisz w postach
PROMPT;

    $userPrompt = "Oto posty do analizy (" . count($posts) . " postów):\n\n" . $postsText;

    // Call Gemini
    $response = callGemini($config['api_key'], $config['model'], $systemPrompt, $userPrompt);

    // Parse JSON from response
    $dna = parseJsonFromResponse($response);

    if (!$dna || !isset($dna['tone'])) {
        throw new Exception('AI nie zwróciło poprawnej analizy. Spróbuj ponownie.', 500);
    }

    // Add metadata
    $dna['_meta'] = [
        'analyzed_at' => date('c'),
        'post_count' => count($posts),
        'type' => $type,
    ];

    // Save to server via tool-api logic
    $cfg = require dirname(__DIR__) . '/../db-config.php';
    $pdo = new PDO(
        'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
        $cfg['user'], $cfg['password'],
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );

    // Get active profile_id from request
    $pid = (int)($body['pid'] ?? 0);

    // Load existing voice data to merge (keep both own + inspiration)
    $existing = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
    $existing->execute([$userId, $pid, 'voice_dna']);
    $existingData = $existing->fetchColumn();
    $voiceData = $existingData ? json_decode($existingData, true) : [];

    if ($type === 'own') {
        $voiceData['own'] = $dna;
    } else {
        $voiceData['inspiration'] = $dna;
    }

    // Merge into combined summary for prompts
    $voiceData['combined_prompt'] = buildCombinedPrompt($voiceData);
    $voiceData['posts_' . $type] = $posts; // store posts for reference

    // Save
    $stmt = $pdo->prepare('INSERT INTO user_tool_data (wp_user_id, profile_id, tool_key, data, version) VALUES (?, ?, ?, ?, 1) ON DUPLICATE KEY UPDATE data = VALUES(data), version = version + 1, updated_at = NOW()');
    $stmt->execute([$userId, $pid, 'voice_dna', json_encode($voiceData, JSON_UNESCAPED_UNICODE)]);

    // Log rate limit
    $attempts[] = $now;
    $_SESSION[$rateKey] = $attempts;

    echo json_encode([
        'ok' => true,
        'dna' => $dna,
        'type' => $type,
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
    logToolUsage('voice_analyze', 'generate', $inputTokens, $outputTokens, $finishReason, $model, ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);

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
    @file_put_contents($logDir . '/voice-analyze.log', $msg, FILE_APPEND);
}
