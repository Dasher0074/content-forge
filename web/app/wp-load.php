<?php
/**
 * wp-load.php - rdzeń samodzielnej wersji Content Forge: baza, konta i sesje.
 *
 * Nazwa została po WordPressie. Kod narzędzia dołącza ten plik i woła kilka
 * funkcji w stylu WordPressa (is_user_logged_in, get_current_user_id, get_option ...).
 * Tutaj są one zbudowane na własnej bazie (tabele cf_*) i własnym ciasteczku sesji,
 * bez WordPressa i bez zewnętrznej platformy.
 *
 * Każde konto ma pełny dostęp do narzędzia. Kto może założyć konto, ustala
 * config.php (allow_registration). Pierwsze konto jest kontem administratora.
 */

if (defined('CF_CORE')) {
    return;
}
define('CF_CORE', true);

const CF_SESSION_COOKIE = 'CF_SESSION';
const CF_SESSION_DAYS   = 30;
const CF_LOGIN_LIMIT    = 10;   // nieudanych prób logowania z jednego IP ...
const CF_LOGIN_WINDOW   = 15;   // ... w ciągu tylu minut

// ── Konfiguracja ────────────────────────────────────────────────────────────

function cf_config(): array
{
    static $cfg = null;
    if ($cfg === null) {
        $path = __DIR__ . '/config.php';
        if (!is_file($path)) {
            cf_fatal('Brak pliku config.php. Skopiuj config.example.php jako config.php i uzupełnij dane bazy oraz klucz Gemini.');
        }
        $cfg = require $path;
    }
    return $cfg;
}

/** Komunikat błędu konfiguracji: JSON dla zapytań API, prosta strona dla przeglądarki. */
function cf_fatal(string $message, int $code = 500): void
{
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, $message . PHP_EOL);
        exit(1);
    }
    http_response_code($code);
    $uri = $_SERVER['REQUEST_URI'] ?? '';
    if (str_contains($uri, '/api/') || str_contains($uri, 'tool-api.php')) {
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['ok' => false, 'error' => $message], JSON_UNESCAPED_UNICODE);
    } else {
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><meta charset="utf-8"><title>Content Forge</title>'
            . '<div style="font:16px/1.5 system-ui;max-width:560px;margin:15vh auto;padding:0 20px">'
            . '<h1 style="font-size:20px">Content Forge nie jest jeszcze gotowy</h1><p>'
            . htmlspecialchars($message) . '</p></div>';
    }
    exit;
}

// ── Baza ────────────────────────────────────────────────────────────────────

function platform_db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $c = cf_config();
        try {
            $pdo = new PDO(
                "mysql:host={$c['db_host']};dbname={$c['db_name']};charset=utf8mb4",
                $c['db_user'],
                $c['db_password'],
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            cf_fatal('Nie mogę połączyć się z bazą danych. Sprawdź db_host, db_name, db_user i db_password w config.php.');
        }
    }
    return $pdo;
}

/** Czy tabele są założone. */
function cf_schema_ready(): bool
{
    try {
        platform_db()->query('SELECT 1 FROM cf_users LIMIT 1');
        return true;
    } catch (PDOException $e) {
        return false;
    }
}

/** Zakłada tabele z schema.sql (każda ma IF NOT EXISTS, więc można wołać wielokrotnie). */
function cf_install_schema(): void
{
    $sql = (string) file_get_contents(__DIR__ . '/schema.sql');
    $sql = preg_replace('/^--.*$/m', '', $sql);
    foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
        platform_db()->exec($stmt);
    }
}

// ── Konta ───────────────────────────────────────────────────────────────────

function platform_get_user(int $id): array
{
    $st = platform_db()->prepare('SELECT ID, user_login, user_email, display_name, is_admin FROM cf_users WHERE ID = ? LIMIT 1');
    $st->execute([$id]);
    return $st->fetch() ?: [];
}

function cf_find_user_by_email(string $email): array
{
    $st = platform_db()->prepare('SELECT * FROM cf_users WHERE LOWER(user_email) = LOWER(?) LIMIT 1');
    $st->execute([trim($email)]);
    return $st->fetch() ?: [];
}

function cf_count_users(): int
{
    return (int) platform_db()->query('SELECT COUNT(*) FROM cf_users')->fetchColumn();
}

/** Zakłada konto. Zwraca ID albo rzuca InvalidArgumentException z komunikatem dla człowieka. */
function cf_create_user(string $email, string $password, string $name, bool $isAdmin = false): int
{
    $email = strtolower(trim($email));
    $name  = trim($name);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('Podaj poprawny adres e-mail.');
    }
    if (mb_strlen($password) < 10) {
        throw new InvalidArgumentException('Hasło musi mieć co najmniej 10 znaków.');
    }
    if (cf_find_user_by_email($email)) {
        throw new InvalidArgumentException('Konto z tym adresem już istnieje.');
    }
    platform_db()->prepare(
        'INSERT INTO cf_users (user_login, user_email, user_pass, display_name, is_admin) VALUES (?, ?, ?, ?, ?)'
    )->execute([$email, $email, password_hash($password, PASSWORD_DEFAULT), $name !== '' ? $name : $email, $isAdmin ? 1 : 0]);
    return (int) platform_db()->lastInsertId();
}

function cf_set_password(int $userId, string $password): void
{
    if (mb_strlen($password) < 10) {
        throw new InvalidArgumentException('Hasło musi mieć co najmniej 10 znaków.');
    }
    platform_db()->prepare('UPDATE cf_users SET user_pass = ? WHERE ID = ?')
        ->execute([password_hash($password, PASSWORD_DEFAULT), $userId]);
    // Po zmianie hasła wylogowujemy wszystkie urządzenia.
    platform_db()->prepare('DELETE FROM cf_sessions WHERE user_id = ?')->execute([$userId]);
}

/** Sprawdza e-mail i hasło. Zwraca ID konta albo 0. */
function cf_check_login(string $email, string $password): int
{
    $u = cf_find_user_by_email($email);
    if (!$u || !password_verify($password, $u['user_pass'])) {
        return 0;
    }
    if (password_needs_rehash($u['user_pass'], PASSWORD_DEFAULT)) {
        platform_db()->prepare('UPDATE cf_users SET user_pass = ? WHERE ID = ?')
            ->execute([password_hash($password, PASSWORD_DEFAULT), $u['ID']]);
    }
    return (int) $u['ID'];
}

function cf_client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 64);
}

/** Czy z tego IP było ostatnio za dużo nieudanych logowań. */
function cf_login_blocked(): bool
{
    $st = platform_db()->prepare('SELECT COUNT(*) FROM cf_login_attempts WHERE ip = ? AND created_at > NOW() - INTERVAL ' . CF_LOGIN_WINDOW . ' MINUTE');
    $st->execute([cf_client_ip()]);
    return (int) $st->fetchColumn() >= CF_LOGIN_LIMIT;
}

function cf_login_failed(): void
{
    platform_db()->prepare('INSERT INTO cf_login_attempts (ip) VALUES (?)')->execute([cf_client_ip()]);
    platform_db()->exec('DELETE FROM cf_login_attempts WHERE created_at < NOW() - INTERVAL 1 DAY');
}

// ── Sesje ───────────────────────────────────────────────────────────────────
// W ciasteczku leży losowy token, w bazie tylko jego skrót SHA-256.

function cf_is_https(): bool
{
    return (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
}

function cf_set_session_cookie(string $value, int $expires): void
{
    setcookie(CF_SESSION_COOKIE, $value, [
        'expires'  => $expires,
        'path'     => '/',
        'secure'   => (bool) (cf_config()['secure_cookie'] ?? true) || cf_is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

/** Zwraca ID zalogowanego konta albo false. */
function platform_session_start(): int|false
{
    $token = (string) ($_COOKIE[CF_SESSION_COOKIE] ?? '');
    if ($token === '' || !ctype_xdigit($token)) {
        return false;
    }
    $st = platform_db()->prepare('SELECT user_id FROM cf_sessions WHERE token_hash = ? AND expires_at > NOW() LIMIT 1');
    $st->execute([hash('sha256', $token)]);
    $uid = $st->fetchColumn();
    return $uid ? (int) $uid : false;
}

/** Loguje konto: zapisuje sesję i ustawia ciasteczko. */
function platform_session_create(int $userId, bool $remember = true): string
{
    $token   = bin2hex(random_bytes(32));
    $expires = time() + CF_SESSION_DAYS * 86400;
    platform_db()->prepare('INSERT INTO cf_sessions (token_hash, user_id, user_agent, expires_at) VALUES (?, ?, ?, ?)')
        ->execute([hash('sha256', $token), $userId, substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255), date('Y-m-d H:i:s', $expires)]);
    platform_db()->exec('DELETE FROM cf_sessions WHERE expires_at < NOW()');
    cf_set_session_cookie($token, $remember ? $expires : 0);
    $GLOBALS['cf_user_id'] = $userId;
    return $token;
}

function platform_session_destroy(): void
{
    $token = (string) ($_COOKIE[CF_SESSION_COOKIE] ?? '');
    if ($token !== '') {
        platform_db()->prepare('DELETE FROM cf_sessions WHERE token_hash = ?')->execute([hash('sha256', $token)]);
    }
    cf_set_session_cookie('', time() - 3600);
    $GLOBALS['cf_user_id'] = 0;
}

// ── Ochrona formularzy (CSRF) ───────────────────────────────────────────────

function cf_csrf_token(): string
{
    if (empty($_COOKIE['CF_CSRF']) || !ctype_xdigit((string) $_COOKIE['CF_CSRF'])) {
        $t = bin2hex(random_bytes(16));
        setcookie('CF_CSRF', $t, ['path' => '/', 'httponly' => true, 'samesite' => 'Strict', 'secure' => cf_is_https()]);
        $_COOKIE['CF_CSRF'] = $t;
    }
    return (string) $_COOKIE['CF_CSRF'];
}

function cf_csrf_ok(): bool
{
    $c = (string) ($_COOKIE['CF_CSRF'] ?? '');
    $p = (string) ($_POST['csrf'] ?? '');
    return $c !== '' && hash_equals($c, $p);
}

// ── Funkcje, których używa kod narzędzia ────────────────────────────────────

if (!isset($GLOBALS['cf_user_id'])) {
    $GLOBALS['cf_user_id'] = 0;
    if (PHP_SAPI !== 'cli' && is_file(__DIR__ . '/config.php')) {
        try {
            $GLOBALS['cf_user_id'] = platform_session_start() ?: 0;
        } catch (Throwable $e) {
            $GLOBALS['cf_user_id'] = 0;
        }
    }
}

function is_user_logged_in(): bool
{
    return !empty($GLOBALS['cf_user_id']);
}

function get_current_user_id(): int
{
    return (int) ($GLOBALS['cf_user_id'] ?? 0);
}

function wp_get_current_user(): object
{
    $row = get_current_user_id() ? platform_get_user(get_current_user_id()) : [];
    return (object) [
        'ID'           => (int) ($row['ID'] ?? 0),
        'user_email'   => (string) ($row['user_email'] ?? ''),
        'display_name' => (string) ($row['display_name'] ?? ''),
        'user_login'   => (string) ($row['user_login'] ?? ''),
    ];
}

function cf_current_user_is_admin(): bool
{
    return get_current_user_id() > 0 && !empty(platform_get_user(get_current_user_id())['is_admin']);
}

/** W tej wersji każde konto ma Content Forge. */
function get_user_products(int $userId): array
{
    return $userId > 0 && platform_get_user($userId)
        ? [['slug' => 'content_forge', 'name' => 'Content Forge']]
        : [];
}

/**
 * Adres kodu źródłowego tej instalacji. Licencja AGPL-3.0 (sekcja 13) wymaga, żeby każdy,
 * kto korzysta z narzędzia przez internet, mógł pobrać jego kod. Jeśli zmieniasz kod,
 * wpisz w config.php (source_url) adres SWOJEJ wersji.
 */
function cf_source_url(): string
{
    $u = trim((string) (cf_config()['source_url'] ?? ''));
    return $u !== '' ? $u : 'https://github.com/Inkubator-Agencji/content-forge';
}

function home_url(string $path = ''): string
{
    $scheme = cf_is_https() ? 'https' : 'http';
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host . ($path !== '' ? '/' . ltrim($path, '/') : '');
}

function wp_redirect(string $url, int $status = 302): bool
{
    header('Location: ' . $url, true, $status);
    return true;
}

function get_option(string $name, $default = false)
{
    try {
        $st = platform_db()->prepare('SELECT option_value FROM cf_options WHERE option_name = ? LIMIT 1');
        $st->execute([$name]);
        $v = $st->fetchColumn();
        if ($v === false || $v === null) {
            return $default;
        }
        $decoded = json_decode((string) $v, true);
        return json_last_error() === JSON_ERROR_NONE ? $decoded : $v;
    } catch (Throwable $e) {
        return $default;
    }
}

function update_option(string $name, $value): bool
{
    try {
        platform_db()->prepare(
            'INSERT INTO cf_options (option_name, option_value) VALUES (?, ?)
             ON DUPLICATE KEY UPDATE option_value = VALUES(option_value)'
        )->execute([$name, json_encode($value, JSON_UNESCAPED_UNICODE)]);
        return true;
    } catch (Throwable $e) {
        return false;
    }
}

function current_user_can(string $capability): bool
{
    return cf_current_user_is_admin();
}

function sanitize_text_field(string $str): string
{
    return trim((string) preg_replace('/[\r\n\t ]+/', ' ', strip_tags($str)));
}
