<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

require_once __DIR__ . '/cf-jobs.php';
if (PHP_SAPI === 'cli') {
    $k = array_search('--job', $GLOBALS['argv'] ?? [], true);
    if ($k !== false && isset($GLOBALS['argv'][$k + 1])) cf_job_wykonaj_wspolne('jj', (string) $GLOBALS['argv'][$k + 1], 'cf_jjc_generacja');
    return;
}

header('Content-Type: application/json; charset=utf-8');
header('X-Frame-Options: DENY');
header('Referrer-Policy: no-referrer');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Dozwolona jest tylko metoda POST.', 'code' => 'method_not_allowed'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

try {
    enforceOrigin();
    $payload = readJsonInput(20000);
    // Status odpytywany co 2,5 s - MUSI byc przed limiterem (6/min by go ubilo).
    if (($payload['action'] ?? '') === 'status') { cf_job_status('jj', $payload, 'jjc_sequence'); }
    enforceRateLimit(6, 60);
    $input = validateInput($payload);

    // Load Biblia profile + Voice DNA if user is logged in
    $bibliaContext = loadBibliaProfile(); $bibliaContext = cfDoklejKontekstPosta($bibliaContext, $payload);
    $voiceDnaContext = loadVoiceDna();

    $config = loadGeminiConfig();
    $systemPrompt = loadSystemPrompt();
    $hooks = loadHooks();
    $hookSets = pickHooksForPosts($hooks, $input);
    $schedule = buildSchedule($input['jabCount']);

    $userPrompt = buildUserPrompt($input, $hookSets, $schedule, $bibliaContext, $voiceDnaContext);
    if (shouldUseMock()) {
        $result = normalizeResult(buildMockResponse($input, $hookSets, $schedule), $input, $schedule);
        echo json_encode(['ok' => true, 'data' => $result, 'model' => $config['model'], 'schedule' => $schedule, 'hooks' => $hookSets], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    } else {
        $job = ['system' => $systemPrompt, 'user' => $userPrompt, 'input' => $input, 'schedule' => $schedule, 'hookSets' => $hookSets];
        if (cf_job_mozliwy()) cf_job_start('jj', $job, __FILE__);
        echo json_encode(cf_jjc_generacja($job), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
} catch (Throwable $e) {
    $status = (int) $e->getCode();
    if ($status < 400 || $status > 599) {
        $status = 500;
    }
    logError($e);
    http_response_code($status);
    $msg = $status >= 500 ? 'Nie udało się wygenerować. Spróbuj ponownie.' : $e->getMessage();
    echo json_encode([
        'ok' => false,
        'error' => $msg,
        'code' => 'server_error'
    ], JSON_UNESCAPED_UNICODE);
}

function loadGeminiConfig(): array
{
    $defaultPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    $configPath = getenv('GEMINI_CONFIG_PATH') ?: $defaultPath;
    $config = [];

    if (is_file($configPath)) {
        $loaded = require $configPath;
        if (is_array($loaded)) {
            $config = $loaded;
        }
    }

    $apiKey = trim((string) ($config['api_key'] ?? getenv('GEMINI_API_KEY') ?? ''));

    /* Sekwencja trzech postow wymaga najwyzszej jakosci jezyka i trzymania
       spojnosci miedzy postami - zawsze model klasy Pro. */
    $model = trim((string) ($config['model'] ?? getenv('GEMINI_MODEL') ?? 'gemini-pro-latest'));

    if ($apiKey === '') {
        throw new RuntimeException(
            'Brakuje konfiguracji Gemini API. Dodaj klucz po stronie serwera.',
            500
        );
    }

    return [
        'api_key' => $apiKey,
        'model' => $model,
    ];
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

function validateInput(array $payload): array
{
    $input = [
        'nisza' => cleanText($payload['nisza'] ?? '', 200),
        'filar' => cleanText($payload['filar'] ?? '', 200),
        'odbiorca' => cleanText($payload['odbiorca'] ?? '', 280),
        'problem' => cleanText($payload['problem'] ?? '', 500),
        'rezultat' => cleanText($payload['rezultat'] ?? '', 260),
        'temat' => cleanText($payload['temat'] ?? '', 260),
        'oferta' => cleanText($payload['oferta'] ?? '', 260),
        'cel' => cleanText($payload['cel'] ?? 'dm', 40),
        'ton' => cleanText($payload['ton'] ?? 'edukacyjny', 40),
        'odwaga' => cleanText($payload['odwaga'] ?? 'balanced', 40),
        'caseStudy' => cleanText($payload['caseStudy'] ?? '', 700),
        'dna' => cleanText($payload['dna'] ?? '', 2000),
        'jabCount' => (int) ($payload['jabCount'] ?? 2),
    ];

    if ($input['nisza'] === '' || $input['odbiorca'] === '' || $input['problem'] === '' || $input['oferta'] === '') {
        throw new InvalidArgumentException('Pola nisza, odbiorca, problem i oferta są wymagane.', 422);
    }

    if (!in_array($input['jabCount'], [2, 3, 4], true)) {
        $input['jabCount'] = 2;
    }

    $input['regeneratePost'] = isset($payload['regeneratePost']) ? (int)$payload['regeneratePost'] : -1;
    $existingPostsRaw = isset($payload['existingPosts']) && is_array($payload['existingPosts']) ? $payload['existingPosts'] : [];
    $input['existingPostsContext'] = '';
    if ($existingPostsRaw) {
        $parts = [];
        foreach ($existingPostsRaw as $ep) {
            if ($ep === null) continue;
            $parts[] = ($ep['type'] ?? 'jab') . ': ' . ($ep['topic'] ?? '');
        }
        $input['existingPostsContext'] = implode(' | ', $parts);
    }

    return $input;
}

function cleanText(string $value, int $maxLength): string
{
    $value = trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    if (mb_strlen($value) > $maxLength) {
        $value = mb_substr($value, 0, $maxLength);
    }
    return $value;
}

function loadSystemPrompt(): string
{
    $path = __DIR__ . '/jjc-system-prompt.txt';
    if (!is_file($path)) {
        throw new RuntimeException('Brak pliku promptu systemowego.', 500);
    }
    return (string) file_get_contents($path);
}

function loadHooks(): array
{
    $path = __DIR__ . '/hooks.json';
    if (!is_file($path)) {
        throw new RuntimeException('Brak pliku z bazą hooków.', 500);
    }
    $raw = file_get_contents($path);
    $decoded = json_decode((string) $raw, true);
    if (!is_array($decoded) || count($decoded) < 50) {
        throw new RuntimeException('Baza hooków jest pusta lub uszkodzona.', 500);
    }
    return array_values(array_filter(array_map('trim', $decoded)));
}

function pickHooksForPosts(array $hooks, array $input): array
{
    $baseKeywords = implode(' ', [
        $input['nisza'], $input['filar'], $input['odbiorca'], $input['problem'], $input['rezultat'], $input['temat'], $input['oferta'],
    ]);

    $contexts = [
        'jab1' => $baseKeywords . ' edukacja problem świadomość błąd mit prawda dlaczego jak nauka',
        'jab2' => $baseKeywords . ' dowód case study rezultat zaufanie historia wynik zmiana transformacja',
        'cross' => $baseKeywords . ' oferta zaproszenie DM link sprzedaż program kurs zapisz',
    ];

    $result = [];
    $result['jab1'] = scoreHooks($hooks, $contexts['jab1']);
    $result['jab2'] = scoreHooks($hooks, $contexts['jab2']);
    if ($input['jabCount'] >= 3) {
        $result['jab3'] = scoreHooks($hooks, $contexts['jab1']);
    }
    if ($input['jabCount'] >= 4) {
        $result['jab4'] = scoreHooks($hooks, $contexts['jab2']);
    }
    $result['cross'] = scoreHooks($hooks, $contexts['cross']);

    foreach ($result as $k => $v) {
        $result[$k] = array_slice($v, 0, 3);
    }

    return $result;
}

function scoreHooks(array $hooks, string $context): array
{
    $tokens = tokenize($context);
    $scored = [];
    foreach ($hooks as $hook) {
        $score = 0;
        $hookTokens = tokenize($hook);
        foreach ($hookTokens as $t) {
            if (isset($tokens[$t])) $score += 1;
        }
        $score += mt_rand(0, 1) / 10; // tiny randomness for variety
        $scored[] = ['hook' => $hook, 'score' => $score];
    }
    usort($scored, fn($a,$b) => $b['score'] <=> $a['score']);
    $top = array_slice($scored, 0, 15);
    shuffle($top);
    return array_slice(array_column($top, 'hook'), 0, 3);
}

function tokenize(string $text): array
{
    $text = mb_strtolower($text);
    $text = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $text) ?? '';
    $parts = preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY);
    $set = [];
    foreach ($parts as $p) {
        if (mb_strlen($p) >= 3) $set[$p] = true;
    }
    return $set;
}

function buildSchedule(int $jabCount): array
{
    $maps = [
        2 => [0, 2, 4],
        3 => [0, 2, 4, 6],
        4 => [0, 1, 3, 5, 6],
    ];
    $offsets = $maps[$jabCount] ?? $maps[2];
    $schedule = [];
    $total = count($offsets);
    for ($i = 0; $i < $total; $i++) {
        $isCross = ($i === $total - 1);
        $schedule[] = [
            'type' => $isCross ? 'cross' : 'jab',
            'index' => $isCross ? 1 : $i + 1,
            'dayOffset' => $offsets[$i],
            'label' => $isCross ? 'CROSS' : 'JAB ' . ($i + 1),
        ];
    }
    return $schedule;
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
        $pid = isset($_GET['pid']) ? max(0, (int)$_GET['pid']) : 0;
        $dbCfg = require dirname(__DIR__) . '/../db-config.php';
        $pdo = new PDO(
            'mysql:host=' . $dbCfg['host'] . ';dbname=' . $dbCfg['dbname'] . ';charset=' . $dbCfg['charset'],
            $dbCfg['user'], $dbCfg['password'],
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
        $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
        $stmt->execute([$uid, $pid, 'voice_dna']);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) return '';

        $raw = json_decode($row['data'], true) ?: [];

        // Multi-style format: use active style
        $activeIdx = $raw['activeStyleIdx'] ?? -1;
        $styles = $raw['styles'] ?? [];

        if ($activeIdx >= 0 && isset($styles[$activeIdx])) {
            $style = $styles[$activeIdx];
            $prompt = $style['combined_prompt'] ?? '';
            if ($prompt) {
                return "═══ DNA GŁOSU / STYL PISANIA: {$style['name']} ═══\n{$prompt}\n═══ KONIEC DNA GŁOSU ═══\nWAŻNE: Projektując strukturę i tematy postów, uwzględnij ten styl pisania. Dopasuj ton, hooki, storytelling i formatowanie do DNA głosu twórcy.";
            }
        }

        // Legacy single-style format
        $combined = $raw['combined_prompt'] ?? '';
        if ($combined) {
            return "═══ DNA GŁOSU / STYL PISANIA ═══\n{$combined}\n═══ KONIEC DNA GŁOSU ═══\nWAŻNE: Projektując strukturę i tematy postów, uwzględnij ten styl pisania.";
        }

        return '';
    } catch (Throwable $e) {
        return '';
    }
}

function buildUserPrompt(array $input, array $hooks, array $schedule, string $bibliaContext = '', string $voiceDnaContext = ''): string
{
    // Single post regeneration mode
    if ($input['regeneratePost'] >= 0) {
        $postIdx = $input['regeneratePost'];
        $postNum = $postIdx + 1;
        $isCross = ($postIdx >= $input['jabCount']);
        $postType = $isCross ? 'CROSS' : 'JAB ' . $postNum;
        $jabLabel = str_repeat('J', $input['jabCount']) . 'C';

        $bibliaBlock = $bibliaContext !== '' ? ($bibliaContext . "\n\n") : '';
        $voiceBlock = $voiceDnaContext !== '' ? ($voiceDnaContext . "\n\n") : '';

        $caseNote = $input['caseStudy'] !== '' && !$isCross
            ? "Case study do wykorzystania: {$input['caseStudy']}"
            : '';

        return <<<PROMPT
{$bibliaBlock}{$voiceBlock}Regenerujesz TYLKO post {$postNum} ({$postType}) z sekwencji {$jabLabel}.

Kontekst sekwencji (pozostałe posty - NIE zmieniaj ich):
{$input['existingPostsContext']}

Brief:
- Nisza: {$input['nisza']}
- Temat sekwencji: {$input['temat']}
- Problem odbiorcy: {$input['problem']}
- Rezultat: {$input['rezultat']}
- Oferta: {$input['oferta']}
- Cel Crossa: {$input['cel']}
- Temperatura sprzedaży: {$input['ton']}
- DNA marki: {$input['dna']}
{$caseNote}

Zwróć JSON z JEDNYM postem (post numer {$postNum}) w tym samym formacie co pełna sekwencja:
{
  "posts": [
    {
      "type": "{$postType}",
      "order": {$postNum},
      "topic": "nowy, świeży kąt tematyczny",
      "topicAngle": "jedno zdanie dlaczego ten temat jest ważny teraz",
      "eei": "E/E/I dominacja",
      "structure": ["Otwórz od: ...", "Pokaż: ...", "Zakończ: ..."]
    }
  ]
}
PROMPT;
    }

    $jabLabel = str_repeat('J', $input['jabCount']) . 'C';
    $postCount = $input['jabCount'] + 1;
    $scheduleLines = array_map(function ($item) {
        return sprintf('%s: dzień %d', $item['label'], $item['dayOffset'] + 1);
    }, $schedule);
    $scheduleText = implode("\n", $scheduleLines);

    $caseNote = $input['caseStudy'] !== ''
        ? "WAŻNE: Jab 2 MUSI bazować na poniższym case study:\n{$input['caseStudy']}"
        : "Brak case study - Jab 2 opiera się na hipotetycznej historii przejścia od problemu do rezultatu.";

    $bibliaBlock = $bibliaContext !== '' ? ($bibliaContext . "\n\n") : '';
    $voiceBlock = $voiceDnaContext !== '' ? ($voiceDnaContext . "\n\n") : '';

    return <<<PROMPT
{$bibliaBlock}{$voiceBlock}BRIEF WEJŚCIOWY:
- Nisza: {$input['nisza']}
- Filar: {$input['filar']}
- Odbiorca: {$input['odbiorca']}
- Główny problem: {$input['problem']}
- Pożądany rezultat: {$input['rezultat']}
- Temat przewodni sekwencji: {$input['temat']}
- Oferta / co promujesz: {$input['oferta']}
- Cel Crossa: {$input['cel']}
- Temperatura sprzedaży: {$input['ton']}
- DNA marki: {$input['dna']}
- Wariant: {$jabLabel} (liczba Jabów: {$input['jabCount']})

{$caseNote}

REKOMENDOWANY RYTM PUBLIKACJI:
{$scheduleText}

Zwróć WYŁĄCZNIE JSON w tym formacie (bez pełnej treści posta, bez hooków). Pole "notes" jest najważniejsze - to podsumowanie dla kursanta, pisane pod jego konkretną niszę, odbiorcę i ofertę.
{
  "sequenceTitle": "tytuł sekwencji - kreatywny, polaryzujący",
  "posts": [
    {
      "type": "jab",
      "order": 1,
      "topic": "konkretny, polaryzujący tytuł/kąt tematyczny posta",
      "topicAngle": "jedno zdanie: dlaczego ten temat jest ważny dla odbiorcy TERAZ",
      "eei": "które elementy Entertain/Educate/Inspire dominują i dlaczego",
      "structure": [
        "Otwórz od: ...",
        "Pokaż: ...",
        "Daj insight o: ...",
        "Zakończ: ..."
      ]
    },
    {
      "type": "jab",
      "order": 2,
      "topic": "konkretny tytuł nawiązujący do case study lub historii",
      "topicAngle": "jedno zdanie: dlaczego ten dowód przekonuje odbiorcę",
      "eei": "które elementy E/E/I dominują",
      "structure": [
        "Otwórz od: punkt wyjścia osoby z case study",
        "Opisz: zmianę myślenia lub kluczową decyzję",
        "Pokaż: konkretny mikrowynik lub efekt",
        "Zakończ: zdaniem prowadzącym naturalnie pod Cross"
      ]
    },
    {
      "type": "cross",
      "order": {$postCount},
      "topic": "konkretny, polaryzujący kąt tematyczny Crossa",
      "topicAngle": "jedno zdanie: dlaczego to naturalne zaproszenie po Jabach",
      "eei": "które elementy E/E/I dominują",
      "structure": [
        "Otwórz od: przypomnienie problemu z Jab 1",
        "Połącz: problem z rezultatem z Jab 2",
        "Zaproponuj: ofertę jako logiczny kolejny krok",
        "Zamknij: jednym miękkim CTA"
      ],
      "cta": "miękkie zaproszenie zgodne z celem Crossa"
    }
  ],
  "meta": {
    "jabCount": {$input['jabCount']},
    "postCount": {$postCount}
  },
  "schedule": [
    {"label":"JAB 1","dayOffset":0},
    {"label":"JAB 2","dayOffset":2},
    {"label":"CROSS","dayOffset":4}
  ],
  "notes": "4-6 zdań do kursanta: dlaczego akurat te trzy posty w tej niszy, jaką obiekcję rozbraja każdy z nich, dlaczego ta kolejność i gdzie to może nie zadziałać"
}
PROMPT;
}

function callGemini(string $apiKey, string $model, string $systemPrompt, string $userPrompt): array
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
            'role' => 'system',
            'parts' => [['text' => $systemPrompt]],
        ],
        'contents' => [
            [
                'role' => 'user',
                'parts' => [['text' => $userPrompt]],
            ],
        ],
        'generationConfig' => [
            'temperature' => 0.85,
            'topP'             => 0.95,
            'topK'             => 64,
            'maxOutputTokens' => 32768,
            'responseMimeType' => 'application/json',
        ],
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT => 60,
    ]);

    $resp = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);

    if ($resp === false) {
        throw new RuntimeException('Błąd połączenia z usługą AI.', 502);
    }
    if ($status < 200 || $status >= 300) {
        throw new RuntimeException('Usługa AI zwróciła błąd. Spróbuj ponownie.', 502);
    }

    $decoded = json_decode($resp, true);

    $finishReason = $decoded['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    $outputTokens = $decoded['usageMetadata']['candidatesTokenCount'] ?? 0;
    $inputTokens  = $decoded['usageMetadata']['promptTokenCount'] ?? 0;

    cf_zapisz_uzycie('jjc_sequence', 'generate', (int) $inputTokens, (int) $outputTokens, (string) $finishReason, (string) $model, ['th' => (int) ($decoded['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($decoded['modelVersion'] ?? '')]);

    $text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (!is_string($text) || $text === '') {
        throw new RuntimeException('Usługa AI nie zwróciła treści.', 502);
    }

    // Strip markdown code fences (anywhere in text, not just at start)
    $cleaned = trim($text);
    $cleaned = preg_replace('/^```[a-z]*\s*/im', '', $cleaned) ?? $cleaned;
    $cleaned = preg_replace('/\s*```\s*$/im', '', $cleaned) ?? $cleaned;
    $cleaned = trim($cleaned);

    // Attempt 1: direct decode
    $json = json_decode($cleaned, true);

    // Attempt 2: extract first {...} block (handles text before/after JSON)
    if (!is_array($json)) {
        if (preg_match('/\{[\s\S]*\}/u', $cleaned, $m)) {
            $json = json_decode($m[0], true);
        }
    }

    // Attempt 3: extract from inside ```json ... ``` anywhere in original text
    if (!is_array($json)) {
        if (preg_match('/```(?:json)?\s*(\{[\s\S]*?\})\s*```/u', $text, $m)) {
            $json = json_decode($m[1], true);
        }
    }

    if (!is_array($json)) {
        logRawResponse($text . "\n[JJC_JSON_ERROR: " . json_last_error_msg() . "]");
        throw new RuntimeException('Nie udało się odczytać wyniku AI w formacie JSON.', 502);
    }

    return $json;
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
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $key = preg_replace('/[^a-zA-Z0-9_\-]/', '_', $ip);
    $dir = sys_get_temp_dir() . '/jjc-rate-limit';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    $file = $dir . '/' . $key . '.json';
    $now = time();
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
        throw new RuntimeException('Zbyt wiele zapytań. Odczekaj chwilę.', 429);
    }
}

function shouldUseMock(): bool
{
    if (isset($_GET['mock']) && $_GET['mock'] === '1') {
        return true;
    }
    $env = getenv('JJC_MOCK');
    return $env === '1' || $env === 'true';
}

function buildMockResponse(array $input, array $hooks, array $schedule): array
{
    $postCount = $input['jabCount'] + 1;
    $posts = [];
    for ($i = 1; $i <= $postCount; $i++) {
        $isCross = ($i === $postCount);
        $post = [
            'type' => $isCross ? 'cross' : 'jab',
            'order' => $i,
            'topic' => $isCross
                ? 'Cross: jak ' . ($input['oferta'] ?: 'oferta') . ' rozwiązuje ' . ($input['problem'] ?: 'problem')
                : ($i === 2
                    ? 'Case study: jak wyglądała zmiana z "' . ($input['problem'] ?: 'problem') . '" do "' . ($input['rezultat'] ?: 'rezultat') . '"'
                    : 'Dlaczego ' . ($input['odbiorca'] ?: 'odbiorca') . ' zmaga się z: ' . ($input['problem'] ?: 'problem')),
            'topicAngle' => $isCross
                ? 'Po dwóch Jabach odbiorca jest gotowy na naturalny kolejny krok.'
                : ($i === 2
                    ? 'Konkretna historia buduje zaufanie i pokazuje, że zmiana jest możliwa.'
                    : 'Uświadomienie problemu sprawia, że odbiorca zaczyna szukać rozwiązania.'),
            'structure' => $isCross ? [
                'Otwórz od: przypomnienie problemu z Jab 1 - ' . ($input['problem'] ?: '...'),
                'Połącz: problem z pożądanym rezultatem - ' . ($input['rezultat'] ?: '...'),
                'Zaproponuj: ' . ($input['oferta'] ?: 'oferta') . ' jako logiczny kolejny krok',
                'Zamknij: jednym miękkim CTA zgodnym z celem: ' . ($input['cel'] ?: 'dm'),
            ] : ($i === 2 ? [
                'Otwórz od: punkt wyjścia osoby - z jakim problemem przyszła',
                'Opisz: kluczową decyzję lub zmianę myślenia, która odwróciła sytuację',
                'Pokaż: konkretny mikrowynik lub efekt związany z: ' . ($input['rezultat'] ?: '...'),
                'Zakończ: zdaniem prowadzącym naturalnie pod Cross z ofertą: ' . ($input['oferta'] ?: '...'),
            ] : [
                'Otwórz od: nazwij problem wprost - ' . ($input['problem'] ?: '...'),
                'Pokaż: jeden konkretny koszt tego problemu dla: ' . ($input['odbiorca'] ?: '...'),
                'Daj insight o: ' . ($input['temat'] ?: 'temat') . ' - nowa perspektywa, nie rada',
                'Zakończ: zdaniem, które wywołuje chęć dowiedzenia się więcej',
            ]),
        ];
        if ($isCross) {
            $post['cta'] = 'Jeśli chcesz, napisz DM lub odezwij się pod postem.';
        }
        $posts[] = $post;
    }
    return [
        'sequenceTitle' => 'Mock: sekwencja dla ' . ($input['nisza'] ?: 'nisza'),
        'posts' => $posts,
        'meta' => ['jabCount' => $input['jabCount'], 'postCount' => $postCount],
        'schedule' => $schedule,
        'notes' => 'Tryb mock - dane testowe bez użycia Gemini.',
    ];
}

function normalizeResult(array $result, array $input, array $schedule): array
{
    if (!isset($result['posts']) || !is_array($result['posts']) || count($result['posts']) === 0) {
        throw new RuntimeException('Odpowiedź AI jest niepełna (brak postów).', 502);
    }
    // Ensure each post has required fields; strip legacy content/hookOptions if present
    foreach ($result['posts'] as &$post) {
        if (!isset($post['structure']) || !is_array($post['structure'])) {
            $post['structure'] = [];
        }
        if (!isset($post['topicAngle'])) {
            $post['topicAngle'] = '';
        }
        unset($post['content'], $post['hookOptions']);
    }
    unset($post);
    if (!isset($result['schedule']) || !is_array($result['schedule'])) {
        $result['schedule'] = $schedule;
    }
    if (!isset($result['meta']) || !is_array($result['meta'])) {
        $result['meta'] = [
            'jabCount' => $input['jabCount'],
            'postCount' => $input['jabCount'] + 1,
        ];
    }
    return $result;
}

function logRawResponse(string $text): void
{
    $dir = __DIR__ . '/logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    $file = $dir . '/raw-response.log';
    $line = sprintf("[%s] RAW: %s\n", date('c'), mb_substr($text, 0, 2000));
    @file_put_contents($file, $line, FILE_APPEND);
}

function logError(Throwable $e): void
{
    $dir = __DIR__ . '/logs';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    $file = $dir . '/error.log';
    $line = sprintf(
        "[%s] %s (%s:%d)\n",
        date('c'),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine()
    );
    @file_put_contents($file, $line, FILE_APPEND);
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


/** Jedno zrodlo generacji sekwencji JJC dla web i workera. */
function cf_jjc_generacja(array $job): array
{
    $config = loadGeminiConfig();
    $result = callGemini($config['api_key'], $config['model'], (string) $job['system'], (string) $job['user']);
    $result = normalizeResult($result, (array) $job['input'], (array) $job['schedule']);
    return ['ok' => true, 'data' => $result, 'model' => $config['model'], 'schedule' => $job['schedule'], 'hooks' => $job['hookSets']];
}
