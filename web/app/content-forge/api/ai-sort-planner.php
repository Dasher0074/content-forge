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
    enforceRateLimit(5, 60);

    $payload  = readJsonInput(50000);
    $posts    = $payload['posts']    ?? [];
    $strategy = trim((string)($payload['strategy'] ?? 'standard'));
    $month    = trim((string)($payload['month']    ?? ''));

    if (!is_array($posts) || count($posts) < 2) {
        throw new InvalidArgumentException('Potrzebuję co najmniej 2 posty do ułożenia.', 400);
    }
    if (count($posts) > 31) {
        throw new InvalidArgumentException('Zbyt dużo postów (max 31).', 400);
    }

    // Sanitize posts
    $cleanPosts = [];
    foreach ($posts as $p) {
        if (!isset($p['date'], $p['topic'])) continue;
        $cleanPosts[] = [
            'date'     => preg_replace('/[^0-9\-]/', '', (string)($p['date'])),
            'topic'    => mb_substr(trim((string)($p['topic'])),    0, 200),
            'format'   => mb_substr(trim((string)($p['format']  ?? '')), 0, 50),
            'pillar'   => mb_substr(trim((string)($p['pillar']  ?? '')), 0, 100),
            'category' => mb_substr(trim((string)($p['category'] ?? '')), 0, 50),
            'tqs'      => min(12, max(0, (int)($p['tqs'] ?? 0))),
        ];
    }

    if (count($cleanPosts) < 2) {
        throw new InvalidArgumentException('Zbyt mało prawidłowych postów.', 400);
    }

    $config = loadGeminiConfig();
    $prompt = buildSortPrompt($cleanPosts, $strategy, $month);

    $rawText = callGemini($config['api_key'], $config['model'], buildSystemPrompt(), $prompt);
    $result  = parseSortJson($rawText, $cleanPosts);

    echo json_encode(['ok' => true, 'sorted' => $result], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    $status = (int)$e->getCode();
    if ($status < 400 || $status > 599) $status = 500;
    logError($e);
    http_response_code($status);
    $msg = $status >= 500 ? 'Nie udało się wygenerować. Spróbuj ponownie.' : $e->getMessage();
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
}

// ─────────────────────────────────────────────────────────

function buildSystemPrompt(): string
{
    return <<<'SYS'
Jesteś ekspertem od strategii contentowej na social media. Układasz posty w optymalnej kolejności według marketingowego lejka i zasad angażującego contentu. Zawsze odpowiadasz wyłącznie poprawnym JSON bez dodatkowego tekstu.
SYS;
}

function buildSortPrompt(array $posts, string $strategy, string $month): string
{
    $strategyMap = [
        'starter'   => 'Starter (2 posty/tydz) - zbuduj zaufanie, focus awareness',
        'standard'  => 'Standard (3 posty/tydz) - balans edu/emo/ins',
        'growth'    => 'Growth (4 posty/tydz) - więcej konwersji i engagement',
        'sprint30'  => 'Sprint 30 dni (5 posty/tydz) - agresywny wzrost, dużo hooks',
        'sprint90'  => 'Sprint 90 dni (codziennie) - maksymalny zasięg',
        'custom'    => 'Custom',
    ];
    $stratLabel = $strategyMap[$strategy] ?? $strategy;

    $postsJson = json_encode($posts, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    $dates     = array_column($posts, 'date');
    sort($dates);
    $datesJson = json_encode($dates, JSON_UNESCAPED_UNICODE);

    return <<<PROMPT
Mam zaplanowane posty na {$month} ze strategią: {$stratLabel}.

POSTY DO UŁOŻENIA:
{$postsJson}

DOSTĘPNE DATY (zachowaj dokładnie te daty, tylko zmień kolejność tematów):
{$datesJson}

ZASADY UKŁADANIA:
1. LEJEK MIESIĄCA: pierwsze 1/3 miesiąca = posty świadomościowe (edu, storytelling, wartość), środek = zaangażowanie + relacja (emo, inspiracja, behind-the-scenes), ostatnie 1/3 = konwersja + oferta
2. RÓŻNORODNOŚĆ FORMATÓW: nie stawiaj 2 takich samych formatów z rzędu (np. dwie karuzele pod rząd = źle)
3. BALANS FILARÓW: przeplataj filary, nie skupiaj jednego filaru w bloku
4. TQS = priorytet: posty z najwyższym TQS (≥9) umieść w poniedziałek lub piątek (największy zasięg organiczny)
5. ROLKI/REELS: umieść w środku tygodnia lub w dni z największym potencjałem zasięgu
6. STORYTELLING ARC: zacznij od wartości/problemu, zbuduj relację, zakończ CTA/ofertą
7. UZASADNIENIA (pole "reason") - pisz tak, żeby zrozumiała je osoba, która pierwszy raz planuje content:
   - po polsku, do twórcy per Ty, max 18 słów, tylko dywiz "-" (nigdy dłuższe myślniki)
   - zawsze nazwij KONKRETNY mechanizm: co ten post robi w lejku miesiąca, jak gra z postem dzień wcześniej lub później, albo dlaczego właśnie ten dzień tygodnia
   - zero żargonu: zamiast "TQS (11)" pisz "Twój najmocniejszy post", zamiast "storytelling arc" - "domyka historię z..."
   - zero pustych fraz typu "idealny start", "świetnie pasuje", "buduje świadomość" bez powiedzenia CZYM
   - wzór: [co ten post robi] + [dlaczego właśnie tu], np. "Po poniedziałkowej historii o odejściu z etatu ta karuzela odpowiada na pytanie, które tamten post otwiera"

WAŻNE: Zwróć dokładnie tę samą liczbę postów co dostałeś. Przypisz każdy temat do jednej z dostępnych dat - bez pomijania i bez duplikatów dat.

Zwróć JSON w formacie:
{
  "sorted": [
    {
      "date": "YYYY-MM-DD",
      "topic": "tytuł tematu",
      "format": "format",
      "pillar": "filar",
      "category": "kategoria",
      "tqs": 0,
      "reason": "uzasadnienie wg zasady 7 - konkretny mechanizm, max 18 słów, zrozumiałe dla początkującej osoby"
    }
  ]
}
PROMPT;
}

function parseSortJson(string $raw, array $originalPosts): array
{
    // Strip markdown code blocks if present
    $text = preg_replace('/^```json\s*/i', '', trim($raw));
    $text = preg_replace('/\s*```$/', '', $text);

    $decoded = json_decode($text, true);

    if (!is_array($decoded)) {
        throw new RuntimeException('AI zwróciło nieprawidłowy JSON. Spróbuj ponownie.', 502);
    }

    // Accept both { "sorted": [...] } and plain array
    $sorted = $decoded['sorted'] ?? $decoded;

    if (!is_array($sorted) || count($sorted) === 0) {
        throw new RuntimeException('AI nie zwróciło listy postów. Spróbuj ponownie.', 502);
    }

    // Validate each entry has a date
    $result = [];
    foreach ($sorted as $item) {
        if (!isset($item['date'])) continue;
        $result[] = [
            'date'     => preg_replace('/[^0-9\-]/', '', (string)$item['date']),
            'topic'    => mb_substr(trim((string)($item['topic']    ?? '')), 0, 200),
            'format'   => mb_substr(trim((string)($item['format']   ?? '')), 0, 50),
            'pillar'   => mb_substr(trim((string)($item['pillar']   ?? '')), 0, 100),
            'category' => mb_substr(trim((string)($item['category'] ?? '')), 0, 50),
            'tqs'      => min(12, max(0, (int)($item['tqs'] ?? 0))),
            'reason'   => mb_substr(trim((string)($item['reason']   ?? '')), 0, 200),
        ];
    }

    if (count($result) < 2) {
        throw new RuntimeException('AI zwróciło za mało postów. Spróbuj ponownie.', 502);
    }

    return $result;
}

// ─── Shared helpers (copied from content-forge-session.php) ───────────────────

function loadGeminiConfig(): array
{
    $defaultPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    $configPath  = getenv('GEMINI_CONFIG_PATH') ?: $defaultPath;
    $config      = [];

    if (is_file($configPath)) {
        $loaded = require $configPath;
        if (is_array($loaded)) $config = $loaded;
    }

    $apiKey = trim((string)($config['api_key'] ?? getenv('GEMINI_API_KEY') ?? ''));
    /* Model bierzemy z konfiguracji, a nie z twardego wpisu. 'gemini-pro-latest'
       to alias, ktory zawsze wskazuje najnowszy model klasy Pro - dzieki temu
       narzedzie przechodzi na nowsza wersje bez ruszania kodu. Twardy wpis
       'gemini-2.5-pro' zamrazal je na jednej generacji. */
    $model  = trim((string) ($config['model'] ?? getenv('GEMINI_MODEL') ?? 'gemini-pro-latest'));

    if ($apiKey === '') {
        throw new RuntimeException('Brakuje konfiguracji Gemini API.', 500);
    }

    return ['api_key' => $apiKey, 'model' => $model];
}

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
            'temperature'      => 0.4,
            'topP'             => 0.9,
            'topK'             => 40,
            'maxOutputTokens'  => 8192,
            'responseMimeType' => 'application/json',
        ],
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS     => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        CURLOPT_TIMEOUT        => 90,
    ]);

    $resp   = curl_exec($ch);
    $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err    = curl_error($ch);
    curl_close($ch);

    if ($resp === false || $err !== '') {
        throw new RuntimeException('Błąd połączenia z AI. Spróbuj ponownie.', 502);
    }
    if ($status < 200 || $status >= 300) {
        $decoded = json_decode((string)$resp, true);
        $msg = $decoded['error']['message'] ?? "HTTP {$status}";
        logError(new RuntimeException("Gemini [{$status}]: {$msg}"));
        $userMessages = [
            429 => 'AI jest przeciążone - poczekaj chwilę i spróbuj ponownie.',
            503 => 'AI jest tymczasowo niedostępne. Spróbuj za 2-3 minuty.',
        ];
        throw new RuntimeException($userMessages[$status] ?? 'Błąd AI (kod ' . $status . '). Spróbuj ponownie.', 502);
    }

    $decoded = json_decode((string)$resp, true);
    if (!is_array($decoded) || empty($decoded['candidates'][0])) {
        throw new RuntimeException('AI zwróciło nieprawidłową odpowiedź. Spróbuj ponownie.', 502);
    }

    $finishReason = $decoded['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    $inputTokens  = $decoded['usageMetadata']['promptTokenCount']     ?? 0;
    $outputTokens = $decoded['usageMetadata']['candidatesTokenCount'] ?? 0;

    require_once __DIR__ . '/usage-logger.php';
    logToolUsage('ai_sort_planner', 'sort', $inputTokens, $outputTokens, $finishReason, $model, ['th' => (int) ($decoded['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($decoded['modelVersion'] ?? '')]);

    $text = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (!is_string($text) || trim($text) === '') {
        throw new RuntimeException('AI nie zwróciło treści. Spróbuj ponownie.', 502);
    }

    return trim($text);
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
        throw new InvalidArgumentException('Nieprawidłowy format JSON.', 400);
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
    $key = sys_get_temp_dir() . '/aisort_rl_' . md5($ip);
    $now = time();

    $data = ['count' => 0, 'start' => $now];
    if (is_file($key)) {
        $loaded = json_decode((string)file_get_contents($key), true);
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

function logError(Throwable $e): void
{
    $logPath = __DIR__ . '/logs/content-forge-session.log';
    @file_put_contents($logPath, date('Y-m-d H:i:s') . ' [ai-sort] ' . $e->getMessage() . "\n", FILE_APPEND | LOCK_EX);
}
