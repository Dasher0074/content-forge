<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

require_once __DIR__ . '/cf-jobs.php';
if (PHP_SAPI === 'cli') {
    $k = array_search('--job', $GLOBALS['argv'] ?? [], true);
    if ($k !== false && isset($GLOBALS['argv'][$k + 1])) cf_job_wykonaj_wspolne('hb', (string) $GLOBALS['argv'][$k + 1], 'cf_hb_generacja');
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
    $payload = readJsonInput(20000);
    $action  = trim((string) ($payload['action'] ?? 'generate'));
    // Status odpytywany co 2,5 s - MUSI byc przed limiterem (15/min by go ubilo).
    if ($action === 'status') { cf_job_status('hb', $payload, 'hook_builder'); }
    enforceRateLimit(15, 60);

    // ── REWRITE MODE: przepisz pojedynczy hook ──────────────
    if ($action === 'rewrite') {
        $hookText     = mb_substr(trim((string) ($payload['hookText']     ?? '')), 0, 500);
        $hookComment  = mb_substr(trim((string) ($payload['hookComment']  ?? '')), 0, 300);
        $hookScore    = max(1, min(10, (int) ($payload['hookScore']    ?? 5)));
        $hookBoldness = trim((string) ($payload['hookBoldness'] ?? 'Medium'));
        $hookType     = trim((string) ($payload['hookType']     ?? ''));
        $rwTopic      = mb_substr(trim((string) ($payload['topic']  ?? '')), 0, 300);
        $rwPillar     = mb_substr(trim((string) ($payload['pillar'] ?? '')), 0, 100);
        $rwFormat     = mb_substr(trim((string) ($payload['format'] ?? 'Post tekstowy')), 0, 50);
        $rwTone       = mb_substr(trim((string) ($payload['tone']   ?? 'Bezpośredni')), 0, 50);

        if ($hookText === '') {
            http_response_code(400);
            echo json_encode(['ok' => false, 'error' => 'Brak tekstu hooka do przepisania.'], JSON_UNESCAPED_UNICODE);
            exit;
        }

        $bibliaContext   = loadBibliaProfile(); $bibliaContext = cfDoklejKontekstPosta($bibliaContext, $payload);
        $voiceDnaContext = loadVoiceDna();
        $config          = loadGeminiConfig();
        $systemPrompt    = loadSystemPrompt();
        $userPrompt      = buildRewritePrompt(
            $hookText, $hookComment, $hookScore, $hookBoldness, $hookType,
            $rwTopic, $rwPillar, $rwFormat, $rwTone,
            $bibliaContext, $voiceDnaContext
        );

        $job = ['system' => $systemPrompt, 'user' => $userPrompt, 'tryb' => 'rewrite'];
        if (cf_job_mozliwy()) cf_job_start('hb', $job, __FILE__);
        echo json_encode(cf_hb_generacja($job), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }

    // ── GENERATE MODE: generuj 5 nowych hooków ─────────────
    $topic           = trim((string) ($payload['topic']           ?? ''));
    $pillar          = trim((string) ($payload['pillar']          ?? ''));
    $format          = trim((string) ($payload['format']          ?? 'post'));
    $tone            = trim((string) ($payload['tone']            ?? 'Bezpośredni'));
    $boldness        = trim((string) ($payload['boldness']        ?? 'Bold'));
    $hookType        = trim((string) ($payload['hookType']        ?? 'Wszystkie'));
    $perspectiveShift = trim((string) ($payload['perspectiveShift'] ?? 'Brak'));
    $context         = mb_substr(trim((string) ($payload['context']      ?? '')), 0, 500);
    $inspireHook     = mb_substr(trim((string) ($payload['inspireHook']  ?? '')), 0, 300);
    $likedHooks      = is_array($payload['likedHooks'] ?? null) ? $payload['likedHooks'] : [];
    // Cel, pod ktory dobierane sa kategorie historii. Docelowo bedzie czytany
    // z celu konta w Biblii - dzis jest wyborem w formularzu.
    $goal            = in_array($payload['goal'] ?? '', ['wzrost','rozgrzanie','lista','launch']) ? $payload['goal'] : 'auto';

    if ($topic === '' || mb_strlen($topic) < 3) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Temat posta jest wymagany (min. 3 znaki).'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $bibliaContext  = loadBibliaProfile(); $bibliaContext = cfDoklejKontekstPosta($bibliaContext, $payload);
    $voiceDnaContext = loadVoiceDna();
    $config         = loadGeminiConfig();
    $systemPrompt   = loadSystemPrompt();
    $userPrompt     = buildUserPrompt(
        $topic, $pillar, $format, $tone, $boldness,
        $hookType, $perspectiveShift, $context,
        $bibliaContext, $voiceDnaContext,
        $inspireHook, $likedHooks, $goal
    );

    $job = ['system' => $systemPrompt, 'user' => $userPrompt, 'tryb' => 'generate'];
    if (cf_job_mozliwy()) cf_job_start('hb', $job, __FILE__);
    echo json_encode(cf_hb_generacja($job), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    $status = (int) $e->getCode();
    if ($status < 400 || $status > 599) $status = 500;
    if ($status >= 500) {
        error_log('hook-builder: ' . $e->getMessage());
    }
    http_response_code($status);
    $msg = $status >= 500 ? 'Nie udało się wygenerować. Spróbuj ponownie.' : $e->getMessage();
    echo json_encode(['ok' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
}

// ─────────────────────────────────────────────────────────
// Prompt builder
// ─────────────────────────────────────────────────────────

function buildUserPrompt(
    string $topic, string $pillar, string $format, string $tone,
    string $boldness, string $hookType, string $perspectiveShift,
    string $context, string $bibliaContext, string $voiceDnaContext,
    string $inspireHook = '', array $likedHooks = [], string $goal = 'auto'
): string {
    $parts = [];

    if ($bibliaContext) $parts[] = $bibliaContext;
    if ($voiceDnaContext) $parts[] = $voiceDnaContext;

    // Ulubione hooki z biblioteki - AI uczy się preferencji użytkownika
    if (!empty($likedHooks)) {
        $parts[] = "═══ TWOJE SKUTECZNE HOOKI (ocenione jako dobre - wzoruj się na tej energii) ═══";
        foreach (array_slice($likedHooks, 0, 5) as $lh) {
            $lText   = mb_substr(trim((string) ($lh['text']   ?? '')), 0, 150);
            $lType   = mb_substr(trim((string) ($lh['type']   ?? '')), 0, 50);
            $lFormat = mb_substr(trim((string) ($lh['format'] ?? '')), 0, 30);
            if ($lText) $parts[] = "- \"{$lText}\"" . ($lType ? " (Typ: {$lType}" . ($lFormat ? ", Format: {$lFormat}" : '') . ")" : "");
        }
        $parts[] = "→ Przeanalizuj rytm, strukturę i typ napięcia w tych hookach. Zastosuj podobny mechanizm - NIE kopiuj tematu.";
        $parts[] = "═══════════════════════════════════════════════════════";
    }

    // Normalize format for consistent AI matching
    $fmtNorm = $format;
    if (stripos($format, 'reel') !== false || stripos($format, 'tiktok') !== false) {
        $fmtNorm = 'Reel/TikTok';
    }

    $parts[] = "═══ PARAMETRY GENERACJI ═══";
    $parts[] = "TEMAT POSTA: {$topic}";
    if ($pillar) $parts[] = "FILAR CONTENTU: {$pillar}";
    $parts[] = "FORMAT: {$fmtNorm}";
    $parts[] = "TON: {$tone}";
    $parts[] = "WYMAGANY POZIOM BOLDNESS: {$boldness} (generuj minimum 60% hooków na tym poziomie lub wyżej)";
    $celOpis = [
        'wzrost'     => 'WZROST - nowi odbiorcy i zasięg. Kategorie: ODWRÓCENIE, OD ŚRODKA. Szeroki kąt OBOWIĄZKOWY - nisza po haku.',
        'rozgrzanie' => 'ROZGRZANIE - zaufanie obecnych odbiorców. Kategorie: WYZNANIE, PORAŻKA, PUNKT ZWROTNY.',
        'lista'      => 'LISTA - zapisy i wiadomości. Kategorie: REFLEKSJA, OD ŚRODKA, PUNKT ZWROTNY, z jasną obietnicą.',
        'launch'     => 'LAUNCH - sprzedaż. Kategorie: PUNKT ZWROTNY, OD ŚRODKA, REFLEKSJA, prowadzące do oferty z Biblii.',
    ];
    $parts[] = "CEL HOOKÓW: " . ($celOpis[$goal] ?? 'AUTO - mix sześciu kategorii historii, każda najwyżej dwa razy.');

    if ($hookType && $hookType !== 'Wszystkie') {
        $parts[] = "PREFEROWANY TYP HOOKA: {$hookType} - generuj głównie ten typ (5-8 wariantów)";
    } else {
        $parts[] = "TYP HOOKÓW: Mix - jeden z każdego głównego typu, różnorodność obowiązkowa";
    }

    if ($perspectiveShift === 'Mix wszystkich') {
        $parts[] = "PERSPECTIVE SHIFT: Mix - użyj KAŻDEGO z 6 typów dokładnie po jednym razie w 5 hookach (możesz połączyć 2 w jednym hooku): Odwrotność, Ukryta Prawda, Analogia, Timeline Shift, Perspektywa Klienta, Brutal Truth. Każdy hook musi mieć inny perspectiveShift w polu JSON.";
    } elseif ($perspectiveShift && $perspectiveShift !== 'Brak') {
        $parts[] = "PERSPECTIVE SHIFT: {$perspectiveShift} - każdy hook musi zawierać ten kąt";
    } else {
        $parts[] = "PERSPECTIVE SHIFT: Auto - dodaj do minimum 2 hooków (preferuj Brutal Truth i Odwrotność)";
    }

    if ($context) {
        $parts[] = "KONTEKST OD TWÓRCY: {$context}";
        $parts[] = "WAŻNE - jeśli kontekst zawiera liczby (wyświetlenia, zasięg, przychód, czas, wyniki klientów) → obowiązkowo wbuduj te liczby jako konkretny szczegół w minimum 1 hooku. Konkretna liczba = Bold hook. Jeśli kontekst opisuje virala lub sukces → w min. 1 hooku zastosuj strategię 'wersja 2.0 virala' (podaj konkretne dane jako dowód).";
    }

    if ($inspireHook) {
        $parts[] = "═══ WIRALOWY HOOK DO INSPIRACJI ═══";
        $parts[] = "Twórca podał hook który zrobił świetny wynik:";
        $parts[] = "\"" . $inspireHook . "\"";
        $parts[] = "ANALIZA I ZASTOSOWANIE:";
        $parts[] = "1. Zidentyfikuj mechanizm tego hooka: typ napięcia emocjonalnego, strukturę, rytm, kąt ataku";
        $parts[] = "2. Zastosuj PODOBNY MECHANIZM w min. 2 z 5 generowanych hooków";
        $parts[] = "3. NIE kopiuj tematu ani brzmienia - przenieś mechanizm na temat i niszę tej marki";
        $parts[] = "4. Pozostałe hooki generuj różnorodnymi podejściami jak zwykle";
        $parts[] = "═══════════════════════════════════════════════════════";
    }

    $parts[] = "═══ ZADANIE ═══";
    $parts[] = "Wygeneruj 5 hooków dla powyższego tematu.";
    $parts[] = "Zwróć TYLKO poprawny JSON zgodny ze specyfikacją. Żadnego tekstu poza JSON.";

    return implode("\n", $parts);
}

// ─────────────────────────────────────────────────────────
// Rewrite prompt builder
// ─────────────────────────────────────────────────────────

function buildRewritePrompt(
    string $hookText, string $hookComment, int $hookScore, string $hookBoldness,
    string $hookType, string $topic, string $pillar, string $format, string $tone,
    string $bibliaContext, string $voiceDnaContext
): string {
    $parts = [];

    if ($bibliaContext)   $parts[] = $bibliaContext;
    if ($voiceDnaContext) $parts[] = $voiceDnaContext;

    $parts[] = "═══ ZADANIE: PODKRĘĆ TEN HOOK ═══";
    $parts[] = "Masz hook który wymaga poprawy. Napisz 3 mocniejsze wersje - każda musi być INNA podejściem.";
    $parts[] = "";
    $parts[] = "ORYGINALNY HOOK:";
    $parts[] = "\"" . $hookText . "\"";
    $parts[] = "";
    $parts[] = "DIAGNOZA: Score {$hookScore}/10 | Boldness: {$hookBoldness}" . ($hookComment ? " | AI komentarz: {$hookComment}" : "");
    if ($hookType) $parts[] = "TYP ORYGINALNEGO HOOKA: {$hookType}";
    if ($topic)    $parts[] = "TEMAT POSTA: {$topic}";
    if ($pillar)   $parts[] = "FILAR: {$pillar}";
    $parts[] = "FORMAT: {$format}";
    $parts[] = "TON: {$tone}";
    $parts[] = "";
    $parts[] = "ZASADY PRZEPISANIA:";
    $parts[] = "1. Każda wersja musi być MOCNIEJSZA - score min. " . min(10, $hookScore + 1) . "/10";
    $parts[] = "2. Każda wersja = INNE podejście (np. Kontrast vs Historia vs Pytanie)";
    $parts[] = "3. Cel: Bold - REJECT POLITE, żadnych grzecznych poradnikowych zdań";
    $parts[] = "4. Napraw konkretną słabość wskazaną w diagnozie powyżej";
    $parts[] = "5. Zachowaj spójność z marką i DNA głosu";
    $parts[] = "6. Żadnego powtarzania oryginalnego hooka słowo w słowo";
    $parts[] = "";

    $isReel = in_array($format, ['Reel', 'TikTok', 'Reel/TikTok', 'Reel / TikTok']);
    $reelFields = $isReel
        ? '"hookWideo": "napis na wideo 4-8 słów", "hookOkladka": "tekst okładki 2-5 słów"'
        : '"hookWideo": "", "hookOkladka": ""';

    $parts[] = 'Zwróć TYLKO JSON (bez tekstu przed ani po):';
    $parts[] = '{"variants":[{"text":"...","score":9,"boldness":"Bold","comment":"co sprawia że mocniejsza (max 12 słów)",' . $reelFields . '},{"text":"...","score":8,"boldness":"Bold","comment":"...",' . $reelFields . '},{"text":"...","score":8,"boldness":"Bold","comment":"...",' . $reelFields . '}]}';
    $parts[] = "Dokładnie 3 warianty. Każdy różnym podejściem. Minimum score " . min(10, $hookScore + 1) . ".";

    return implode("\n", $parts);
}

// ─────────────────────────────────────────────────────────
// Variants JSON parser (dla trybu rewrite)
// ─────────────────────────────────────────────────────────

function parseVariantsJson(string $raw): array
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

    if (!is_array($decoded) || !isset($decoded['variants']) || !is_array($decoded['variants'])) {
        logRawResponse($raw . "\n[VARIANTS_ERROR: " . json_last_error_msg() . "]");
        throw new RuntimeException('AI zwróciło nieprawidłowy format wariantów. Spróbuj ponownie.', 502);
    }

    $variants = [];
    foreach ($decoded['variants'] as $v) {
        if (!is_array($v)) continue;
        $variants[] = [
            'text'        => (string) ($v['text']        ?? ''),
            'score'       => max(1, min(10, (int) ($v['score'] ?? 7))),
            'boldness'    => in_array($v['boldness'] ?? '', ['Bold','Medium','Soft']) ? $v['boldness'] : 'Bold',
            'comment'     => (string) ($v['comment']     ?? ''),
            'hookWideo'   => (string) ($v['hookWideo']   ?? ''),
            'hookOkladka' => (string) ($v['hookOkladka'] ?? ''),
        ];
    }

    if (empty($variants)) {
        throw new RuntimeException('AI nie zwróciło żadnych wariantów. Spróbuj ponownie.', 502);
    }

    return $variants;
}

// ─────────────────────────────────────────────────────────
// JSON parser
// ─────────────────────────────────────────────────────────

function parseHooksJson(string $raw): array
{
    // Strip markdown code blocks if present
    $clean = preg_replace('/^```(?:json)?\s*/i', '', trim($raw));
    $clean = preg_replace('/\s*```$/', '', (string) $clean);
    $clean = trim((string) $clean);

    // Try direct decode
    $decoded = json_decode($clean, true);

    // Fallback: extract first {...} JSON block via regex
    if (!is_array($decoded)) {
        if (preg_match('/\{[\s\S]*\}/u', $clean, $m)) {
            $decoded = json_decode($m[0], true);
        }
    }

    if (!is_array($decoded) || !isset($decoded['hooks']) || !is_array($decoded['hooks'])) {
        logRawResponse($raw . "\n[JSON_ERROR: " . json_last_error_msg() . "]");
        throw new RuntimeException('AI zwróciło nieprawidłowy format hooków. Spróbuj ponownie.', 502);
    }

    // Sanitize each hook
    $hooks = [];
    foreach ($decoded['hooks'] as $h) {
        if (!is_array($h)) continue;
        $hooks[] = [
            'type'             => (string) ($h['type']             ?? 'Nieznany'),
            'storyCategory'    => mb_substr((string) ($h['storyCategory'] ?? ''), 0, 30),
            'text'             => (string) ($h['text']             ?? ''),
            'score'            => max(1, min(10, (int) ($h['score'] ?? 5))),
            'boldness'         => in_array($h['boldness'] ?? '', ['Bold','Medium','Soft']) ? $h['boldness'] : 'Medium',
            'sharability'      => in_array($h['sharability'] ?? '', ['Wysoka','Średnia','Niska']) ? $h['sharability'] : 'Średnia',
            'perspectiveShift' => (string) ($h['perspectiveShift'] ?? ''),
            'formula' => [
                'element'   => (string) ($h['formula']['element']   ?? ''),
                'obietnica' => (string) ($h['formula']['obietnica'] ?? ''),
                'napiecie'  => (string) ($h['formula']['napiecie']  ?? ''),
            ],
            'comment'     => (string) ($h['comment']     ?? ''),
            'hookWideo'   => (string) ($h['hookWideo']   ?? ''),
            'hookOkladka' => (string) ($h['hookOkladka'] ?? ''),
        ];
    }

    if (empty($hooks)) {
        throw new RuntimeException('AI nie zwróciło żadnych hooków. Spróbuj ponownie.', 502);
    }

    // Recalculate boldness stats
    $bold = $medium = $soft = 0;
    foreach ($hooks as $h) {
        if ($h['boldness'] === 'Bold')   $bold++;
        elseif ($h['boldness'] === 'Medium') $medium++;
        else $soft++;
    }

    // Find top hook: highest score, prefer Bold > Medium > Soft
    $topIdx = 0;
    $topScore = -1;
    foreach ($hooks as $i => $h) {
        $bonus = $h['boldness'] === 'Bold' ? 0.3 : ($h['boldness'] === 'Medium' ? 0.1 : 0);
        $eff   = $h['score'] + $bonus;
        if ($eff > $topScore) { $topScore = $eff; $topIdx = $i; }
    }

    return [
        'hooks'          => $hooks,
        'topHookIndex'   => $topIdx,
        'boldnessStats'  => ['bold' => $bold, 'medium' => $medium, 'soft' => $soft],
        'suggestion'     => (string) ($decoded['suggestion'] ?? ''),
    ];
}

// ─────────────────────────────────────────────────────────
// Gemini call - JSON mode
// ─────────────────────────────────────────────────────────

function callGeminiJson(string $apiKey, string $model, string $systemPrompt, string $userPrompt): string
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
            /* 1.0 to sufit skali - model zaczyna wtedy gubic zwiazek z
               kontekstem i produkowac hooki, ktore brzmia efektownie, ale
               nie o tym. 0.95 zostawia szalenstwo, dokladajac trzymanie tematu. */
            'temperature'     => 0.95,
            'topP'            => 0.97,
            'topK'            => 64,
            'maxOutputTokens' => 16384,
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
        throw new RuntimeException('Błąd połączenia z Gemini API.', 502);
    }
    if ($status < 200 || $status >= 300) {
        throw new RuntimeException("Gemini API zwróciło błąd ({$status}). Spróbuj ponownie.", 502);
    }

    $decoded = json_decode((string) $resp, true);
    $text    = $decoded['candidates'][0]['content']['parts'][0]['text'] ?? '';

    $finishReason = $decoded['candidates'][0]['finishReason'] ?? 'UNKNOWN';
    $outputTokens = $decoded['usageMetadata']['candidatesTokenCount'] ?? 0;
    $inputTokens  = $decoded['usageMetadata']['promptTokenCount'] ?? 0;

    // Etap bierzemy z trybu wywolania - do 03.09 kazde przepisanie hooka zapisywalo sie
    // jako 'generate' i w logu nie dalo sie odroznic podkrecania od generowania od zera.
    cf_zapisz_uzycie('hook_builder', (string) ($GLOBALS['cf_hb_etap'] ?? 'generate'), (int) $inputTokens, (int) $outputTokens, (string) $finishReason, (string) $model, ['th' => (int) ($decoded['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($decoded['modelVersion'] ?? '')]);

    if (!is_string($text) || trim($text) === '') {
        logRawResponse((string) $resp);
        throw new RuntimeException('Gemini nie zwróciło treści. Spróbuj ponownie.', 502);
    }

    return trim($text);
}

// ─────────────────────────────────────────────────────────
// Helpers (copied from content-twin.php pattern)
// ─────────────────────────────────────────────────────────

function loadSystemPrompt(): string
{
    $path = __DIR__ . '/hook-builder-system-prompt.txt';
    if (!is_file($path)) {
        throw new RuntimeException('Brak pliku system prompt dla Hook Buildera.', 500);
    }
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

    /* Hook Builder zawsze na modelu klasy Pro - jakosc pierwszego zdania
       decyduje o calym poscie. Alias 'pro-latest' zamiast twardej wersji,
       zeby narzedzie samo przechodzilo na nowsza generacje. */
    $model = trim((string) ($config['model'] ?? getenv('GEMINI_MODEL') ?? 'gemini-pro-latest'));

    if ($apiKey === '') {
        throw new RuntimeException('Brakuje konfiguracji Gemini API.', 500);
    }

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

        $raw       = json_decode($row['data'], true) ?: [];
        $activeIdx = $raw['activeStyleIdx'] ?? -1;
        $styles    = $raw['styles'] ?? [];

        if ($activeIdx >= 0 && isset($styles[$activeIdx])) {
            $style  = $styles[$activeIdx];
            $prompt = $style['combined_prompt'] ?? '';
            if ($prompt) {
                return "═══ DNA GŁOSU: {$style['name']} ═══\n{$prompt}\n═══ KONIEC DNA GŁOSU ═══";
            }
        }

        $combined = $raw['combined_prompt'] ?? '';
        if ($combined) {
            return "═══ DNA GŁOSU ═══\n{$combined}\n═══ KONIEC DNA GŁOSU ═══";
        }

        return '';
    } catch (Throwable $e) {
        return '';
    }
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
    $key = sys_get_temp_dir() . '/hb_rl_' . md5($ip);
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

function logRawResponse(string $raw): void
{
    $logPath = __DIR__ . '/logs/hook-builder.log';
    @file_put_contents($logPath, date('Y-m-d H:i:s') . "\n" . mb_substr($raw, 0, 2000) . "\n---\n", FILE_APPEND | LOCK_EX);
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


/** Jedno zrodlo generacji hookow (generate/rewrite) dla web i workera. */
function cf_hb_generacja(array $job): array
{
    // Jedno wejscie dla web i workera, wiec tutaj ustalamy etap do logu uzycia.
    $GLOBALS['cf_hb_etap'] = (($job['tryb'] ?? 'generate') === 'rewrite') ? 'rewrite' : 'generate';
    $config  = loadGeminiConfig();
    $rawText = callGeminiJson($config['api_key'], $config['model'], (string) $job['system'], (string) $job['user']);
    if (($job['tryb'] ?? 'generate') === 'rewrite') {
        return ['ok' => true, 'variants' => parseVariantsJson($rawText)];
    }
    return ['ok' => true] + parseHooksJson($rawText);
}
