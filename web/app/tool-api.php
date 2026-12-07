<?php
require_once __DIR__ . '/cf-origin.php';
/**
 * tool-api.php — Unified API for saving/loading user tool data.
 * Wersja samodzielna: logowanie przez sesje z wp-load.php (tabela cf_sessions).
 *
 * Endpoints:
 *   GET  ?tool=biblia&action=load   — load user's data for a tool
 *   POST ?tool=biblia&action=save   — save user's data for a tool
 *
 * Auth: ciasteczko CF_SESSION
 * Storage: tabela user_tool_data
 */

// ── CORS ──
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
$allowedOrigins = [
    cf_origin_wlasny(),
];
if (in_array($origin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type');
}

// ── Handle preflight ──
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ── No caching ──
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');
header('Content-Type: application/json; charset=utf-8');

// ── Load config ──
$config = require __DIR__ . '/config.php';

// ── Logowanie (sesje Content Forge) ──
require_once __DIR__ . '/wp-load.php';

// Feedback admin endpoints skip user login requirement (use Support Panel auth instead)
$_feedbackAdminActions = ['feedback_list', 'feedback_update', 'feedback_screenshot'];
$action = $_GET['action'] ?? '';

// Get logged-in user from platform session
$_sessionUserId = platform_session_start();  // returns int|false
$wp_user_id = ($_sessionUserId !== false) ? (int)$_sessionUserId : 0;

if (!$wp_user_id && !in_array($action, $_feedbackAdminActions, true)) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Zaloguj się, żeby kontynuować.']);
    exit;
}

// ── Profile ID (0 = own brand, 1+ = client profiles) ──
$profile_id = isset($_GET['pid']) ? max(0, (int) $_GET['pid']) : 0;
$MAX_CLIENT_PROFILES = max(0, (int) ($config['max_client_profiles'] ?? 5));

// ── Allowed tools (whitelist) ──
$allowed_tools = [
    'biblia',
    'filar_finder',
    'audytor',
    'profile_makeover',
    'planer_feedu',
    'content_twin',
    'jjc',
    'onboarding',
    'voice_dna',
    'cel_cyklu',
    'profil',
];

// ── Parse tool parameter ──
$tool = $_GET['tool'] ?? '';

// ── Helper: get PDO connection (reuses platform_db singleton) ──
function getDbConnection(): PDO {
    return platform_db();
}

// ── Helper: check if request comes from Support Panel admin ──
function isSupportAdmin(): bool {
    // Zgloszenia z narzedzia (feedback_*) czyta tylko zalogowane konto administratora.
    return function_exists('cf_current_user_is_admin') && cf_current_user_is_admin();
}

// ── Profile management endpoints ──
if ($action === 'profiles_list') {
    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT profile_id, name, color FROM user_client_profiles WHERE wp_user_id = ? ORDER BY profile_id');
    $stmt->execute([$wp_user_id]);
    $profiles = $stmt->fetchAll();
    $ownNameStmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = 0 AND tool_key = ?');
    $ownNameStmt->execute([$wp_user_id, 'own_profile_meta']);
    $ownMeta = $ownNameStmt->fetchColumn();
    $ownMeta = $ownMeta ? (json_decode($ownMeta, true) ?: []) : [];
    $ownName  = !empty($ownMeta['name'])  ? $ownMeta['name']  : 'Moja Marka';
    $ownColor = !empty($ownMeta['color']) ? $ownMeta['color'] : '#C9A84C';
    array_unshift($profiles, ['profile_id' => 0, 'name' => $ownName, 'color' => $ownColor, 'is_own' => true]);
    // Tryb profilu (marka / agencja) z rekordu `biblia` - etykieta w przelaczniku profili (Content Forge, Biblia)
    $trybStmt = $pdo->prepare("SELECT profile_id, JSON_UNQUOTE(JSON_EXTRACT(data, '$.tryb')) AS tryb FROM user_tool_data WHERE wp_user_id = ? AND tool_key = 'biblia'");
    $trybStmt->execute([$wp_user_id]);
    $tryby = [];
    foreach ($trybStmt->fetchAll() as $row) { $tryby[(int) $row['profile_id']] = in_array($row['tryb'], ['marka', 'agencja'], true) ? $row['tryb'] : ''; }
    foreach ($profiles as &$p) { $p['profile_id'] = (int) $p['profile_id']; $p['tryb'] = $tryby[$p['profile_id']] ?? ''; }
    unset($p);
    echo json_encode(['ok' => true, 'profiles' => $profiles], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'profile_own_rename') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only.']); exit; }
    $body = json_decode(file_get_contents('php://input'), true);
    $name  = trim(mb_substr($body['name'] ?? '', 0, 100));
    $color = preg_match('/^#[0-9a-fA-F]{6}$/', $body['color'] ?? '') ? $body['color'] : '#C9A84C';
    if ($name === '') { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Podaj nazwę.']); exit; }
    $pdo = getDbConnection();
    $meta = json_encode(['name' => $name, 'color' => $color], JSON_UNESCAPED_UNICODE);
    $pdo->prepare('INSERT INTO user_tool_data (wp_user_id, profile_id, tool_key, data, version) VALUES (?, 0, ?, ?, 1) ON DUPLICATE KEY UPDATE data = VALUES(data), version = version + 1, updated_at = NOW()')
        ->execute([$wp_user_id, 'own_profile_meta', $meta]);
    echo json_encode(['ok' => true, 'name' => $name, 'color' => $color], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'profile_create') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only.']); exit; }
    $body = json_decode(file_get_contents('php://input'), true);
    $name = trim(mb_substr($body['name'] ?? '', 0, 100));
    $color = preg_match('/^#[0-9a-fA-F]{6}$/', $body['color'] ?? '') ? $body['color'] : '#977DFF';
    $tryb = in_array($body['tryb'] ?? '', ['marka', 'agencja'], true) ? $body['tryb'] : '';
    if ($name === '') { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Podaj nazwę profilu.']); exit; }

    $pdo = getDbConnection();
    // Limit profili klientow: max_client_profiles w config.php.
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM user_client_profiles WHERE wp_user_id = ?');
    $stmt->execute([$wp_user_id]);
    $count = (int) $stmt->fetchColumn();
    if ($count >= $MAX_CLIENT_PROFILES) { http_response_code(400); echo json_encode(['ok' => false, 'error' => "Maksymalnie $MAX_CLIENT_PROFILES profili klientów."]); exit; }

    $stmt = $pdo->prepare('SELECT COALESCE(MAX(profile_id), 0) + 1 FROM user_client_profiles WHERE wp_user_id = ?');
    $stmt->execute([$wp_user_id]);
    $newPid = (int) $stmt->fetchColumn();

    $stmt = $pdo->prepare('INSERT INTO user_client_profiles (wp_user_id, profile_id, name, color) VALUES (?, ?, ?, ?)');
    $stmt->execute([$wp_user_id, $newPid, $name, $color]);
    // Nowy profil dziedziczy tryb (marka / agencja) - zapis do jego rekordu `biblia`, zeby przelacznik i Biblia od razu go znaly
    if ($tryb !== '') {
        $ins = $pdo->prepare("INSERT INTO user_tool_data (wp_user_id, profile_id, tool_key, data, states, version) VALUES (?, ?, 'biblia', ?, '{}', 1)");
        $ins->execute([$wp_user_id, $newPid, json_encode(['tryb' => $tryb])]);
    }
    echo json_encode(['ok' => true, 'profile_id' => $newPid, 'name' => $name, 'color' => $color, 'tryb' => $tryb], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'profile_update') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only.']); exit; }
    $body = json_decode(file_get_contents('php://input'), true);
    $pid = (int) ($body['pid'] ?? $body['profile_id'] ?? 0);
    if ($pid <= 0) { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Nie można edytować profilu własnej marki.']); exit; }
    $name = trim(mb_substr($body['name'] ?? '', 0, 100));
    $color = preg_match('/^#[0-9a-fA-F]{6}$/', $body['color'] ?? '') ? $body['color'] : null;
    $pdo = getDbConnection();
    $sets = []; $params = [];
    if ($name !== '') { $sets[] = 'name = ?'; $params[] = $name; }
    if ($color) { $sets[] = 'color = ?'; $params[] = $color; }
    if (empty($sets)) { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Brak danych do aktualizacji.']); exit; }
    $params[] = $wp_user_id; $params[] = $pid;
    $pdo->prepare('UPDATE user_client_profiles SET ' . implode(', ', $sets) . ' WHERE wp_user_id = ? AND profile_id = ?')->execute($params);
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'profile_delete') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only.']); exit; }
    $body = json_decode(file_get_contents('php://input'), true);
    $pid = (int) ($body['pid'] ?? $body['profile_id'] ?? 0);
    if ($pid <= 0) { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Nie można usunąć profilu własnej marki.']); exit; }
    $pdo = getDbConnection();
    $pdo->prepare('DELETE FROM user_client_profiles WHERE wp_user_id = ? AND profile_id = ?')->execute([$wp_user_id, $pid]);
    $pdo->prepare('DELETE FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ?')->execute([$wp_user_id, $pid]);
    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Wyczysc dane profilu (sam profil zostaje) ──
// Profilu wlasnej marki (0) nie da sie usunac - to dom konta - wiec bez tej akcji
// tresc, ktora sie w nim uzbierala, zostawala tam na zawsze. Zglosila to Karolina
// 06.09: chciala zaczac od czystego pola, a przy marce nie bylo czym.
//
// Dwie rzeczy zostaja nietkniete:
//   onboarding       - kursant nie ma byc drugi raz prowadzony za reke przez
//                      wprowadzenie, ktore juz zna,
//   own_profile_meta - tu siedzi nazwa i kolor wlasnej marki. Bez tego wyjatku
//                      czyszczenie zabieraloby profilowi nazwe, a okno
//                      potwierdzenia obiecuje, ze zostaje.
//
// Dla kursanta operacja jest nieodwracalna i tak jest napisane w oknie potwierdzenia.
// My przed skasowaniem odkladamy zrzut do folderu _kosz obok katalogu strony, czyli POZA nim,
// - zeby po pomylkowym kliknieciu bylo z czego odtworzyc.
if ($action === 'profile_reset') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only.']); exit; }
    $body = json_decode(file_get_contents('php://input'), true);
    $pid  = (int) ($body['pid'] ?? $body['profile_id'] ?? 0);
    if ($pid < 0) { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Zly profil.'], JSON_UNESCAPED_UNICODE); exit; }

    $pdo = getDbConnection();
    // Profil inny niz wlasny musi nalezec do tego konta - inaczej da sie wyczyscic cudzy.
    if ($pid > 0) {
        $czyj = $pdo->prepare('SELECT COUNT(*) FROM user_client_profiles WHERE wp_user_id = ? AND profile_id = ?');
        $czyj->execute([$wp_user_id, $pid]);
        if ((int) $czyj->fetchColumn() === 0) { http_response_code(404); echo json_encode(['ok' => false, 'error' => 'Nie ma takiego profilu.'], JSON_UNESCAPED_UNICODE); exit; }
    }

    $st = $pdo->prepare("SELECT * FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key NOT IN ('onboarding', 'own_profile_meta')");
    $st->execute([$wp_user_id, $pid]);
    $wiersze = $st->fetchAll(PDO::FETCH_ASSOC);

    if ($wiersze) {
        $kosz = dirname(__DIR__) . '/_kosz';
        if (!is_dir($kosz)) { @mkdir($kosz, 0750, true); }
        @file_put_contents(
            $kosz . '/reset-u' . $wp_user_id . '-p' . $pid . '-' . date('Ymd-His') . '.json',
            json_encode($wiersze, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT)
        );
    }

    $pdo->prepare("DELETE FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key NOT IN ('onboarding', 'own_profile_meta')")
        ->execute([$wp_user_id, $pid]);

    echo json_encode(['ok' => true, 'wyczyszczono' => count($wiersze)], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Streak: log daily activity ──
if ($action === 'streak_log') {
    $pdo = getDbConnection();
    $today = date('Y-m-d');
    $streakTool = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $body = json_decode(file_get_contents('php://input'), true);
        $streakTool = preg_replace('/[^a-z0-9_]/', '', $body['tool'] ?? '');
    }

    $stmt = $pdo->prepare('SELECT tools_used FROM user_streaks WHERE wp_user_id = ? AND activity_date = ?');
    $stmt->execute([$wp_user_id, $today]);
    $row = $stmt->fetch();

    if ($row) {
        $tools = array_filter(explode(',', $row['tools_used']));
        if ($streakTool && !in_array($streakTool, $tools)) {
            $tools[] = $streakTool;
            $pdo->prepare('UPDATE user_streaks SET tools_used = ? WHERE wp_user_id = ? AND activity_date = ?')
                ->execute([implode(',', $tools), $wp_user_id, $today]);
        }
    } else {
        $pdo->prepare('INSERT INTO user_streaks (wp_user_id, activity_date, tools_used) VALUES (?, ?, ?)')
            ->execute([$wp_user_id, $today, $streakTool]);
    }

    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Streak: get current streak data ──
if ($action === 'streak_get') {
    $pdo = getDbConnection();
    $today = date('Y-m-d');

    $stmt = $pdo->prepare('SELECT activity_date, tools_used FROM user_streaks WHERE wp_user_id = ? AND activity_date >= DATE_SUB(?, INTERVAL 90 DAY) ORDER BY activity_date DESC');
    $stmt->execute([$wp_user_id, $today]);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $streak = 0;
    $checkDate = new DateTime($today);
    $activeDates = array_column($rows, 'activity_date');

    if (!in_array($today, $activeDates)) {
        $checkDate->modify('-1 day');
    }

    while (in_array($checkDate->format('Y-m-d'), $activeDates)) {
        $streak++;
        $checkDate->modify('-1 day');
    }

    $bestStreak = 0;
    $tempStreak = 0;
    $sortedDates = $activeDates;
    sort($sortedDates);
    $prev = null;
    foreach ($sortedDates as $d) {
        if ($prev && (new DateTime($d))->diff(new DateTime($prev))->days === 1) {
            $tempStreak++;
        } else {
            $tempStreak = 1;
        }
        if ($tempStreak > $bestStreak) $bestStreak = $tempStreak;
        $prev = $d;
    }

    $totalDays = count($activeDates);

    $grid = [];
    $d = new DateTime($today);
    for ($i = 13; $i >= 0; $i--) {
        $dateStr = (clone $d)->modify("-{$i} day")->format('Y-m-d');
        $dayRow = null;
        foreach ($rows as $r) {
            if ($r['activity_date'] === $dateStr) { $dayRow = $r; break; }
        }
        $grid[] = [
            'date' => $dateStr,
            'active' => $dayRow !== null,
            'tools' => $dayRow ? array_filter(explode(',', $dayRow['tools_used'])) : [],
            'day' => (new DateTime($dateStr))->format('D'),
        ];
    }

    echo json_encode([
        'ok' => true,
        'streak' => $streak,
        'best_streak' => $bestStreak,
        'total_days' => $totalDays,
        'today_active' => in_array($today, $activeDates),
        'grid' => $grid,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Feedback: submit ──
if ($action === 'feedback_submit') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'POST only.']);
        exit;
    }

    $pdo = getDbConnection();

    $pdo->exec("CREATE TABLE IF NOT EXISTS tool_feedback (
        id INT AUTO_INCREMENT PRIMARY KEY,
        wp_user_id BIGINT NOT NULL,
        category VARCHAR(20) NOT NULL,
        message TEXT NOT NULL,
        tool_name VARCHAR(50) DEFAULT '',
        url TEXT,
        user_agent TEXT,
        theme VARCHAR(10) DEFAULT '',
        profile_id INT DEFAULT 0,
        screenshot MEDIUMTEXT,
        status VARCHAR(20) DEFAULT 'new',
        priority VARCHAR(20) DEFAULT 'medium',
        admin_notes TEXT,
        ai_analysis TEXT,
        ai_auto_resolved TINYINT(1) DEFAULT 0,
        resolved_at DATETIME NULL,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        INDEX idx_user (wp_user_id),
        INDEX idx_status (status),
        INDEX idx_tool (tool_name),
        INDEX idx_created (created_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

    $body = json_decode(file_get_contents('php://input'), true) ?: [];

    $category  = mb_substr(trim((string)($body['category'] ?? '')), 0, 20);
    $message   = mb_substr(trim((string)($body['message'] ?? '')), 0, 5000);
    $tool_name = mb_substr(trim((string)($body['tool_name'] ?? '')), 0, 50);
    $url       = mb_substr(trim((string)($body['url'] ?? '')), 0, 2000);
    $ua        = mb_substr(trim((string)($body['user_agent'] ?? '')), 0, 500);
    $theme     = mb_substr(trim((string)($body['theme'] ?? '')), 0, 10);
    $pid       = (int)($body['profile_id'] ?? 0);
    $screenshot = $body['screenshot'] ?? null;

    if (!in_array($category, ['bug', 'idea', 'question'])) {
        echo json_encode(['ok' => false, 'error' => 'Nieprawidłowa kategoria.']);
        exit;
    }
    if (mb_strlen($message) < 5) {
        echo json_encode(['ok' => false, 'error' => 'Opis za krótki.']);
        exit;
    }

    if ($screenshot && strlen($screenshot) > 4 * 1024 * 1024) {
        $screenshot = null;
    }

    $priority = $category === 'bug' ? 'high' : 'medium';

    $stmt = $pdo->prepare('INSERT INTO tool_feedback (wp_user_id, category, message, tool_name, url, user_agent, theme, profile_id, screenshot, priority) VALUES (?,?,?,?,?,?,?,?,?,?)');
    $stmt->execute([$wp_user_id, $category, $message, $tool_name, $url, $ua, $theme, $pid, $screenshot, $priority]);

    echo json_encode(['ok' => true, 'id' => (int)$pdo->lastInsertId()], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Feedback: list (admin only) ──
if ($action === 'feedback_list') {
    if (!isSupportAdmin()) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Brak uprawnień.']);
        exit;
    }

    $pdo = getDbConnection();
    $where = [];
    $params = [];

    $filterStatus = trim((string)($_GET['status'] ?? ''));
    $filterTool   = trim((string)($_GET['tool'] ?? ''));

    if ($filterStatus && $filterStatus !== 'all') { $where[] = 'f.status = ?'; $params[] = $filterStatus; }
    if ($filterTool)   { $where[] = 'f.tool_name = ?'; $params[] = $filterTool; }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $stmt = $pdo->prepare("SELECT f.*, u.user_email, u.display_name FROM tool_feedback f LEFT JOIN cf_users u ON f.wp_user_id = u.ID {$whereSQL} ORDER BY f.created_at DESC LIMIT 200");
    $stmt->execute($params);
    $rows = $stmt->fetchAll();

    foreach ($rows as &$r) {
        $r['has_screenshot'] = !empty($r['screenshot']);
        unset($r['screenshot']);
    }

    echo json_encode(['ok' => true, 'feedback' => $rows], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Feedback: update (admin only) ──
if ($action === 'feedback_update') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'POST only.']);
        exit;
    }
    if (!isSupportAdmin()) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Brak uprawnień.']);
        exit;
    }

    $pdo = getDbConnection();
    $body = json_decode(file_get_contents('php://input'), true) ?: [];
    $id       = (int)($body['id'] ?? 0);
    $status   = mb_substr(trim((string)($body['status'] ?? '')), 0, 20);
    $notes    = mb_substr(trim((string)($body['admin_notes'] ?? '')), 0, 5000);
    $priority = mb_substr(trim((string)($body['priority'] ?? '')), 0, 20);

    if (!$id) {
        echo json_encode(['ok' => false, 'error' => 'Brak ID.']);
        exit;
    }

    $sets = [];
    $params = [];
    if ($status && in_array($status, ['new','in_progress','resolved','wont_fix','duplicate','closed'])) {
        $sets[] = 'status = ?';
        $params[] = $status;
        if (in_array($status, ['resolved','closed','wont_fix'])) {
            $sets[] = 'resolved_at = NOW()';
        }
    }
    if ($notes !== '') { $sets[] = 'admin_notes = ?'; $params[] = $notes; }
    if ($priority && in_array($priority, ['low','medium','high','critical'])) { $sets[] = 'priority = ?'; $params[] = $priority; }

    if (empty($sets)) {
        echo json_encode(['ok' => false, 'error' => 'Nic do zmiany.']);
        exit;
    }

    $params[] = $id;
    $stmt = $pdo->prepare('UPDATE tool_feedback SET ' . implode(', ', $sets) . ' WHERE id = ?');
    $stmt->execute($params);

    echo json_encode(['ok' => true], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Feedback: get screenshot (admin only) ──
if ($action === 'feedback_screenshot') {
    if (!isSupportAdmin()) {
        http_response_code(403);
        echo json_encode(['ok' => false, 'error' => 'Brak uprawnień.']);
        exit;
    }
    $pdo = getDbConnection();
    $id = (int)($_GET['id'] ?? 0);
    $stmt = $pdo->prepare('SELECT screenshot FROM tool_feedback WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    echo json_encode(['ok' => true, 'screenshot' => $row['screenshot'] ?? null], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Special action: load_all (dashboard — all tools at once) ──
if ($action === 'load_all') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Użyj GET dla load_all.']);
        exit;
    }

    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT tool_key, data, states, version, updated_at FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ?');
    $stmt->execute([$wp_user_id, $profile_id]);
    $rows = $stmt->fetchAll();

    $tools = [];
    foreach ($rows as $row) {
        $tools[$row['tool_key']] = [
            'data'       => json_decode($row['data'], true),
            'states'     => $row['states'] ? json_decode($row['states'], true) : null,
            'version'    => (int) $row['version'],
            'updated_at' => $row['updated_at'],
        ];
    }

    echo json_encode(['ok' => true, 'tools' => $tools], JSON_UNESCAPED_UNICODE);
    exit;
}

// ── Special action: profile (no tool needed) ──
if ($action === 'profile') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Użyj GET dla profile.']);
        exit;
    }

    $pdo = getDbConnection();
    $stmt = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
    $stmt->execute([$wp_user_id, $profile_id, 'biblia']);
    $row = $stmt->fetch();

    if (!$row) {
        echo json_encode(['ok' => true, 'exists' => false, 'profile' => null]);
        exit;
    }

    $raw = json_decode($row['data'], true) ?: [];

    $filary = [];
    for ($i = 1; $i <= 7; $i++) {
        $nazwa = $raw["s3_f{$i}_nazwa"] ?? '';
        if ($nazwa === '') continue;
        $filary[] = [
            'nazwa'  => $nazwa,
            'pct'    => $raw["s3_f{$i}_pct"] ?? '',
            'tematy' => $raw["s3_f{$i}_tematy"] ?? '',
        ];
    }

    $profile = [
        'name'       => $raw['name'] ?? '',
        'nisza' => [
            'kto' => $raw['s1_kto'] ?? '',
            'co'  => $raw['s1_co'] ?? '',
            'bez' => $raw['s1_bez'] ?? '',
            'odbiorcy' => $raw['s1_odbiorcy'] ?? '',
        ],
        'dna' => [
            'przed'   => $raw['s2_przed'] ?? '',
            'bol'     => $raw['s2_bol'] ?? '',
            'przelom' => $raw['s2_przelom'] ?? '',
            'wyniki'  => $raw['s2_wyniki'] ?? '',
            'misja'   => $raw['s2_misja'] ?? '',
        ],
        'filary' => $filary,
        'styl_nagrywania' => $raw['s3_styl_nagrywania'] ?? '',
        'signature_look' => [
            'styl' => $raw['s4_styl_nagrywania'] ?? '',
        ],
        'avatars' => (function() use ($raw) {
            $avatars = [];
            $fields = ['imie','wiek','bol','marzenie','blokada','online','media','pain_l1','pain_l2','pain_l3'];
            $labels = ['f' => 'Kobieta', 'm' => 'Mężczyzna', 'u' => 'Ogólny'];
            foreach (['f','m','u'] as $typ) {
                $avatar = ['typ' => $typ, 'label' => $labels[$typ]];
                $hasData = false;
                foreach ($fields as $f) {
                    $prefixed = "s5_{$typ}_{$f}";
                    $plain    = "s5_{$f}";
                    $val = $raw[$prefixed] ?? '';
                    if ($val === '' && ($raw['s5_avatar_typ'] ?? '') === $typ) {
                        $val = $raw[$plain] ?? '';
                    }
                    $avatar[$f] = $val;
                    if ($val !== '') $hasData = true;
                }
                if ($hasData) $avatars[] = $avatar;
            }
            if (empty($avatars) && !empty($raw['s5_imie'] ?? '')) {
                $avatar = ['typ' => $raw['s5_avatar_typ'] ?? 'u', 'label' => $labels[$raw['s5_avatar_typ'] ?? 'u'] ?? 'Ogólny'];
                foreach ($fields as $f) {
                    $avatar[$f] = $raw["s5_{$f}"] ?? '';
                }
                $avatars[] = $avatar;
            }
            return $avatars;
        })(),
        'avatar' => [
            'pain_l1' => $raw['s5_pain_l1'] ?? '',
            'pain_l2' => $raw['s5_pain_l2'] ?? '',
            'pain_l3' => $raw['s5_pain_l3'] ?? '',
        ],
        'certainty' => [
            'kim'   => $raw['s7_kim'] ?? '',
            'komu'  => $raw['s7_komu'] ?? '',
            'co'    => $raw['s7_co'] ?? '',
            'dowod' => $raw['s7_dowod'] ?? '',
        ],
    ];

    echo json_encode(['ok' => true, 'exists' => true, 'profile' => $profile, 'raw' => $raw], JSON_UNESCAPED_UNICODE);
    exit;
}

if (!in_array($tool, $allowed_tools, true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Nieznane narzędzie: ' . $tool]);
    exit;
}

if (!in_array($action, ['load', 'save'], true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Nieznana akcja: ' . $action]);
    exit;
}

// ── Database connection ──
try {
    $pdo = getDbConnection();
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Błąd połączenia z bazą danych.']);
    exit;
}

// ════════════════════════════════════════
// LOAD
// ════════════════════════════════════════
if ($action === 'load') {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Użyj GET dla load.']);
        exit;
    }

    $stmt = $pdo->prepare('SELECT data, states, version, updated_at FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ?');
    $stmt->execute([$wp_user_id, $profile_id, $tool]);
    $row = $stmt->fetch();

    if (!$row) {
        echo json_encode(['ok' => true, 'exists' => false, 'data' => null, 'states' => null]);
        exit;
    }

    echo json_encode([
        'ok'         => true,
        'exists'     => true,
        'data'       => json_decode($row['data'], true),
        'states'     => $row['states'] ? json_decode($row['states'], true) : null,
        'version'    => (int) $row['version'],
        'updated_at' => $row['updated_at'],
    ]);
    exit;
}

// ════════════════════════════════════════
// SAVE
// ════════════════════════════════════════
if ($action === 'save') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode(['ok' => false, 'error' => 'Użyj POST dla save.']);
        exit;
    }

    $rawBody = file_get_contents('php://input');

    if (strlen($rawBody) > 512000) {
        http_response_code(413);
        echo json_encode(['ok' => false, 'error' => 'Dane zbyt duże (max 500KB).']);
        exit;
    }

    $body = json_decode($rawBody, true);

    if (json_last_error() !== JSON_ERROR_NONE || !is_array($body)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Nieprawidłowy JSON.']);
        exit;
    }

    $data   = $body['data']   ?? null;
    $states = $body['states'] ?? null;

    if ($data === null || !is_array($data)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Brak pola "data" w JSON.']);
        exit;
    }

    $data_json   = json_encode($data,   JSON_UNESCAPED_UNICODE);
    $states_json = $states !== null ? json_encode($states, JSON_UNESCAPED_UNICODE) : null;

    $stmt = $pdo->prepare('
        INSERT INTO user_tool_data (wp_user_id, profile_id, tool_key, data, states, version)
        VALUES (?, ?, ?, ?, ?, 1)
        ON DUPLICATE KEY UPDATE
            data       = VALUES(data),
            states     = VALUES(states),
            version    = version + 1,
            updated_at = NOW()
    ');

    $stmt->execute([$wp_user_id, $profile_id, $tool, $data_json, $states_json]);

    echo json_encode(['ok' => true, 'saved' => true]);
    exit;
}
