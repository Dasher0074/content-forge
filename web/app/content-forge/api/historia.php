<?php
declare(strict_types=1);
require_once dirname(__DIR__, 2) . '/cf-origin.php';

/**
 * Historia - coach trzech 'dlaczego'. AI pyta, nie pisze.
 * POST /content-forge/api/historia.php?pid=0
 * Body: { action: "pytaj"|"zloz", moment, odpowiedzi[] }
 */

// Suppress notices that break JSON output
error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

require_once __DIR__ . '/cf-jobs.php';
if (PHP_SAPI === 'cli') {
    $k = array_search('--job', $GLOBALS['argv'] ?? [], true);
    if ($k !== false && isset($GLOBALS['argv'][$k + 1])) cf_job_wykonaj_wspolne('hi', (string) $GLOBALS['argv'][$k + 1], 'cf_hi_generacja');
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
    if (($payload['action'] ?? '') === 'status') { cf_job_status('hi', $payload, 'historia'); }
    $action  = in_array($payload['action'] ?? '', ['pytaj', 'zloz']) ? $payload['action'] : 'pytaj';

    $bibliaContext   = loadBibliaProfile(); $bibliaContext = cfDoklejKontekstPosta($bibliaContext, $payload);
    $voiceDnaContext = loadVoiceDna();
    $config          = loadGeminiConfig();
    $systemPrompt    = (string) file_get_contents(__DIR__ . '/historia-system-prompt.txt');

    $moment = mb_substr(trim((string) ($payload['moment'] ?? '')), 0, 1200);
    $odp    = is_array($payload['odpowiedzi'] ?? null) ? array_values(array_map(
        fn($o) => mb_substr(trim((string) $o), 0, 1200), array_slice($payload['odpowiedzi'], 0, 3))) : [];
    if (mb_strlen($moment) < 8) throw new InvalidArgumentException('Opisz moment - choć jednym zdaniem.', 400);

    $parts = [];
    if ($bibliaContext)   $parts[] = $bibliaContext;
    if ($voiceDnaContext) $parts[] = $voiceDnaContext;
    $parts[] = "═══ MOMENT ═══\n" . $moment;
    $etykiety = ['warstwa bezpieczna (oczywisty powód)', 'warstwa prawdziwa (uczucie pod spodem)', 'warstwa surowa (to, czego nie mówi się na głos)'];
    foreach ($odp as $i => $o) {
        if ($o !== '') $parts[] = "═══ ODPOWIEDŹ " . ($i + 1) . " - " . $etykiety[$i] . " ═══\n" . $o;
    }
    if ($action === 'pytaj') {
        $krok = count(array_filter($odp, fn($o) => $o !== '')) + 1;
        $parts[] = "\n→ Zadaj pytanie numer {$krok} z trzech. Cel tego pytania: dojść do " . $etykiety[min($krok, 3) - 1] . ".";
    } else {
        $parts[] = "\n→ Złóż szkielet historii z powyższego. Zero wymyślania.";
    }
    $userPrompt = implode("\n\n", $parts);

    $job = ['system' => $systemPrompt, 'user' => $userPrompt, 'akcja' => $action,
        'context' => ['biblia' => $bibliaContext !== '', 'voiceDna' => $voiceDnaContext !== '']];
    if (cf_job_mozliwy()) cf_job_start('hi', $job, __FILE__);
    echo json_encode(cf_hi_generacja($job), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

} catch (Throwable $e) {
    $status = (int) $e->getCode();
    if ($status < 400 || $status > 599) $status = 500;
    if ($status >= 500) logError($e);
    http_response_code($status);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}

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
    cf_zapisz_uzycie('historia', (string) $stage, (int) $inputTokens, (int) $outputTokens, (string) $finishReason, (string) $model, ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);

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

function logError(Throwable $e): void {
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
    $msg = date('c') . " | " . $e->getMessage() . " | " . $e->getFile() . ":" . $e->getLine() . "\n";
    @file_put_contents($logDir . '/post-builder.log', $msg, FILE_APPEND);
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


/** Jedno zrodlo generacji coacha historii (pytaj/zloz) dla web i workera. */
function cf_hi_generacja(array $job): array
{
    $config = loadGeminiConfig();
    $raw  = callGemini($config['api_key'], $config['model'], (string) $job['system'], (string) $job['user'], 'generate', 6144);
    $data = json_decode($raw, true);
    if (!$data && preg_match('/\{[\s\S]*\}/', $raw, $m)) $data = json_decode($m[0], true);
    if (!is_array($data)) throw new RuntimeException('Nie udało się odczytać odpowiedzi. Spróbuj ponownie.', 502);
    $czysc = function ($t) { return is_string($t) ? str_replace(['—', '–'], '-', trim($t)) : $t; };
    array_walk_recursive($data, function (&$v) use ($czysc) { $v = $czysc($v); });
    return ['ok' => true, 'action' => (string) $job['akcja'], 'data' => $data, 'context' => $job['context']];
}
