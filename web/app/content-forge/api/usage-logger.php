<?php
/**
 * Shared usage logger for Content Forge API calls.
 * Logs each Gemini API call to the tool_usage_log table.
 *
 * Usage: require_once __DIR__ . '/usage-logger.php';
 *        logToolUsage('post_builder', 'generate', $inputTokens, $outputTokens);
 */

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit('Forbidden');
}

/**
 * Dzienny limit tokenow wyjscia na konto WP.
 * 300 000 out ≈ 3 USD/doba na Gemini 2.5 Pro (cennik Z-01: 10 USD / 1 mln out).
 * Jedna liczba do podniesienia albo obnizenia.
 */
if (!defined('CF_DAILY_OUTPUT_TOKEN_LIMIT')) {
    define('CF_DAILY_OUTPUT_TOKEN_LIMIT', 300000);
}

/**
 * Whitelist albo produkt `content_forge`. JSON 401/403, bez redirectu HTML.
 *
 * O dostep pyta ta sama funkcja get_user_products(), ktorej uzywa bramka
 * narzedzia (auth-check.php), kafelek na pulpicie i strona logowania.
 * Jedno zrodlo prawdy zamiast trzeciej listy ID membershipow: membership 6/7/9,
 * plan Stripe i reczne nadanie dostepu wchodza same, bo tak opisuje je tabela
 * platform_access_rules. Endpoint nie moze byc lagodniejszy ani surowszy
 * od drzwi, przez ktore kursant wszedl.
 */
function cf_require_tool_access(): void {
    if (!function_exists('is_user_logged_in') || !is_user_logged_in()) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'Wymagane logowanie.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $whitelist = get_option('ybb_tools_whitelist', []);
    if (!is_array($whitelist)) {
        $whitelist = [];
    }
    $email = strtolower(wp_get_current_user()->user_email ?? '');
    if ($email !== '' && in_array($email, array_map('strtolower', $whitelist), true)) {
        return;
    }

    $hasProduct = false;
    foreach (get_user_products(get_current_user_id()) as $product) {
        if (($product['slug'] ?? '') === 'content_forge') {
            $hasProduct = true;
            break;
        }
    }
    if (!$hasProduct) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Brak dostępu do tego narzędzia.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
}

/**
 * Ensure the tool_usage_log table exists (runs once, then cached).
 */
function _ensureUsageTable(PDO $pdo): void {
    static $checked = false;
    if ($checked) return;
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tool_usage_log (
            id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
            wp_user_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
            tool_name VARCHAR(50) NOT NULL,
            stage VARCHAR(30) NOT NULL DEFAULT 'generate',
            input_tokens INT UNSIGNED NOT NULL DEFAULT 0,
            output_tokens INT UNSIGNED NOT NULL DEFAULT 0,
            finish_reason VARCHAR(20) NOT NULL DEFAULT 'STOP',
            model VARCHAR(60) NOT NULL DEFAULT '',
            created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_tool (tool_name),
            INDEX idx_user (wp_user_id),
            INDEX idx_created (created_at),
            INDEX idx_tool_created (tool_name, created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $checked = true;
}

/**
 * Get a PDO connection to the tools database.
 */
function _getToolsDb(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $cfg = require dirname(__DIR__) . '/../db-config.php';
    $dsn = "mysql:host={$cfg['host']};dbname={$cfg['dbname']};charset={$cfg['charset']}";
    $pdo = new PDO($dsn, $cfg['user'], $cfg['password'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    return $pdo;
}

/**
 * Log a single API call to the database.
 *
 * @param string $toolName     e.g. 'post_builder', 'reel_script', 'hook_builder'
 * @param string $stage        e.g. 'generate', 'pqs', 'rsq'
 * @param int    $inputTokens  From usageMetadata.promptTokenCount
 * @param int    $outputTokens From usageMetadata.candidatesTokenCount
 * @param string $finishReason e.g. 'STOP', 'MAX_TOKENS'
 * @param string $model        Model name
 * @param array  $extra        ['th' => thoughtsTokenCount, 'mv' => modelVersion]
 */
function logToolUsage(
    string $toolName,
    string $stage = 'generate',
    int $inputTokens = 0,
    int $outputTokens = 0,
    string $finishReason = 'STOP',
    string $model = '',
    array $extra = []
): void {
    $uid = 0;
    $sumOut = 0;
    try {
        $uid = function_exists('get_current_user_id') ? (int) get_current_user_id() : 0;
        $pdo = _getToolsDb();
        _ensureUsageTable($pdo);
        $stmt = $pdo->prepare("
            INSERT INTO tool_usage_log (wp_user_id, tool_name, stage, input_tokens, output_tokens, thinking_tokens, finish_reason, model, model_version, score, duration_ms)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        // thinking_tokens = usageMetadata.thoughtsTokenCount (Google liczy je po cenie wyjscia),
        // model_version = modelVersion z odpowiedzi (alias gemini-pro-latest to dzis gemini-3.1-pro-preview),
        // score = wynik PQS/RSQ (0-16) dopisywany przez cf_dopisz_ocene() po sparsowaniu oceny,
        // duration_ms = czas od startu zadania (HTTP: od poczatku requestu; worker: przyrost miedzy etapami).
        $ms = isset($extra['ms']) ? (int) $extra['ms'] : (int) round((microtime(true) - (float) ($_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true))) * 1000);
        $stmt->execute([$uid, $toolName, $stage, $inputTokens, $outputTokens, (int) ($extra['th'] ?? 0), $finishReason, $model, (string) ($extra['mv'] ?? ''), isset($extra['sc']) ? (int) $extra['sc'] : null, $ms]);
        $GLOBALS['cf_last_usage_id'] = (int) $pdo->lastInsertId();

        if ($uid > 0) {
            $sumStmt = $pdo->prepare("
                SELECT COALESCE(SUM(output_tokens), 0)
                FROM tool_usage_log
                WHERE wp_user_id = ?
                  AND created_at > (NOW() - INTERVAL 1 DAY)
            ");
            $sumStmt->execute([$uid]);
            $sumOut = (int) $sumStmt->fetchColumn();
        }
    } catch (\Throwable $e) {
        // Silently fail - logging should never break the main flow
        @error_log('logToolUsage error: ' . $e->getMessage());
        return;
    }

    if ($uid > 0 && $sumOut > CF_DAILY_OUTPUT_TOKEN_LIMIT) {
        http_response_code(429);
        echo json_encode([
            'ok' => false,
            'error' => 'Dzienny limit użycia AI został wyczerpany. Spróbuj jutro.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }
}


/**
 * Zdarzenie produktowe (co sie dzieje z wynikiem, bledy, oceny). Tabela cf_events.
 * Wola je api/zdarzenie.php (front) i backend (job_timeout). Cicho - nigdy nie przerywa glownego przeplywu.
 */
function cf_zdarzenie(string $event, string $tool = '', string $wartosc = '', string $meta = '', ?int $uid = null): void
{
    try {
        $pdo = _getToolsDb();
        static $ok = false;
        if (!$ok) {
            $pdo->exec("CREATE TABLE IF NOT EXISTS cf_events (
                id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                wp_user_id BIGINT UNSIGNED NOT NULL DEFAULT 0,
                tool_name VARCHAR(50) NOT NULL DEFAULT '',
                event VARCHAR(30) NOT NULL,
                wartosc VARCHAR(80) NOT NULL DEFAULT '',
                meta VARCHAR(255) NOT NULL DEFAULT '',
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                INDEX idx_ev_created (event, created_at),
                INDEX idx_ev_user (wp_user_id),
                INDEX idx_ev_tool (tool_name, created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $ok = true;
        }
        if ($uid === null) $uid = function_exists('get_current_user_id') ? (int) get_current_user_id() : 0;
        $s = $pdo->prepare('INSERT INTO cf_events (wp_user_id, tool_name, event, wartosc, meta) VALUES (?, ?, ?, ?, ?)');
        $s->execute([$uid, mb_substr($tool, 0, 50), mb_substr($event, 0, 30), mb_substr($wartosc, 0, 80), mb_substr($meta, 0, 255)]);
    } catch (\Throwable $e) { @error_log('cf_zdarzenie: ' . $e->getMessage()); }
}
