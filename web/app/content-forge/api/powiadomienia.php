<?php
declare(strict_types=1);

/**
 * Powiadomienia w Content Forge - dzwoneczek w topbarze.
 *
 * PO CO: żeby kursanci wiedzieli o poprawkach i nowych funkcjach bez ogłaszania
 * każdej zmiany na Discordzie.
 *
 * SKĄD DANE: tabela `cf_notifications` w bazie Content Forge. Powiadomienie dodajesz
 * wpisem do tej tabeli (user_id, title, body, link); dzwonek pokazuje je zalogowanemu kontu.
 *
 * CO POKAZUJE: WYŁĄCZNIE powiadomienia dotyczące Content Forge (decyzja autorki
 * z 04.09). Nie wzmianki z komentarzy, nie Skarbnicę, nie ogłoszenia o programie -
 * te mają swoje miejsce na platformie. W narzędziu do pisania treści byłyby szumem.
 * Rozpoznajemy je po kolumnie `type`, patrz CF_PW_TYPY.
 *
 * Wysyła się je z panelu „Ogłoszenia" w adminie, wybierając „Gdzie pokazać:
 * Content Forge".
 *
 * Actions: count | list | mark_read | mark_all_read | clear
 */

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

/**
 * Typy powiadomień, które należą do tego narzędzia. Wszystko inne w tabeli
 * (skarbnica, lekcje, ogłoszenia o programie, mastermindy) zostaje na platformie.
 * Dokładając nowy typ, dopisz go tutaj i w panelu „Ogłoszenia" w adminie.
 */
const CF_PW_TYPY = ['contentforge', 'contentforge_zmiana', 'contentforge_funkcja'];

/** Fragment WHERE ograniczający do powiadomień narzędzia. */
function cf_pw_filtr_typu(): string
{
    return " AND type IN ('" . implode("','", CF_PW_TYPY) . "')";
}

/**
 * Znacznik „wyczyszczone" jest tu WŁASNY (cf_notif_cleared_at), nie ten z platformy.
 * Powód: dzwonek narzędzia pokazuje węższy zakres, więc wyczyszczenie go nie może
 * chować powiadomień platformy - i odwrotnie. Dwa dzwonki, dwa zakresy, dwa znaczniki.
 */
const CF_PW_KLUCZ_ODCIECIA = 'cf_notif_cleared_at';

/** Połączenie do bazy narzędzia - ta sama baza, w której siedzi platforma. */
function cf_pw_db(): PDO
{
    static $h = null;
    if ($h instanceof PDO) return $h;
    $cfg = require dirname(__DIR__) . '/../db-config.php';
    return $h = new PDO(
        'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
        $cfg['user'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
}

/** Data odcięcia: czyszczenie niczego nie kasuje, tylko przesuwa tę datę. */
function cf_pw_odciecie(int $uid): ?string
{
    $st = cf_pw_db()->prepare("SELECT meta_value FROM cf_usermeta WHERE user_id = ? AND meta_key = '" . CF_PW_KLUCZ_ODCIECIA . "' LIMIT 1");
    $st->execute([$uid]);
    $v = $st->fetchColumn();
    return $v ? (string) $v : null;
}

/** Ile nieprzeczytanych - liczba na plakietce przy dzwonku. */
function cf_pw_ile_nowych(int $uid): int
{
    $cut = cf_pw_odciecie($uid);
    $sql = "SELECT COUNT(*) FROM cf_notifications WHERE user_id = ? AND is_read = 0" . cf_pw_filtr_typu() . ($cut ? " AND created_at > ?" : "");
    $st = cf_pw_db()->prepare($sql);
    $st->execute($cut ? [$uid, $cut] : [$uid]);
    return (int) $st->fetchColumn();
}

/** Ile minęło - po ludzku, bez sekund i dat w formacie bazy. */
function cf_pw_kiedy(string $ts): string
{
    $t = strtotime($ts);
    if (!$t) return '';
    $d = time() - $t;
    if ($d < 60)     return 'przed chwilą';
    if ($d < 3600)   return 'przed ' . (int) floor($d / 60) . ' min';
    if ($d < 86400)  { $h = (int) floor($d / 3600); return 'przed ' . $h . ' ' . ($h === 1 ? 'godziną' : 'godzinami'); }
    if ($d < 172800) return 'wczoraj';
    if ($d < 604800) return 'przed ' . (int) floor($d / 86400) . ' dniami';
    return date('j.m.Y', $t);
}

try {
    $uid = (int) get_current_user_id();
    if ($uid <= 0) { http_response_code(401); echo json_encode(['ok' => false, 'error' => 'Wymagane logowanie.']); exit; }
    $akcja = (string) ($_REQUEST['action'] ?? 'list');
    $post  = $_SERVER['REQUEST_METHOD'] === 'POST';

    if ($akcja === 'count') {
        echo json_encode(['ok' => true, 'nowe' => cf_pw_ile_nowych($uid)]);
        exit;
    }

    if ($akcja === 'list') {
        $limit = max(1, min(30, (int) ($_REQUEST['limit'] ?? 15)));
        $cut = cf_pw_odciecie($uid);
        $sql = "SELECT id, type, title, body, link, icon, is_read, created_at
                FROM cf_notifications
                WHERE user_id = ?" . cf_pw_filtr_typu() . ($cut ? " AND created_at > ?" : "") . "
                ORDER BY created_at DESC, id DESC LIMIT " . $limit;
        $st = cf_pw_db()->prepare($sql);
        $st->execute($cut ? [$uid, $cut] : [$uid]);
        $wpisy = [];
        foreach (($st->fetchAll(PDO::FETCH_ASSOC) ?: []) as $r) {
            $wpisy[] = [
                'id'          => (int) $r['id'],
                'typ'         => (string) $r['type'],
                'ikona'       => $r['icon'] ?: '🔔',
                'tytul'       => (string) $r['title'],
                'tresc'       => (string) $r['body'],
                'link'        => (string) ($r['link'] ?: ''),
                'przeczytane' => (int) $r['is_read'],
                'kiedy'       => cf_pw_kiedy((string) $r['created_at']),
            ];
        }
        echo json_encode(['ok' => true, 'wpisy' => $wpisy, 'nowe' => cf_pw_ile_nowych($uid)], JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (!$post) { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only']); exit; }

    if ($akcja === 'mark_read') {
        $nid = (int) ($_POST['id'] ?? 0);
        if ($nid <= 0) { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Brak id.']); exit; }
        cf_pw_db()->prepare("UPDATE cf_notifications SET is_read = 1 WHERE id = ? AND user_id = ?" . cf_pw_filtr_typu())->execute([$nid, $uid]);
        echo json_encode(['ok' => true, 'nowe' => cf_pw_ile_nowych($uid)]);
        exit;
    }

    if ($akcja === 'mark_all_read') {
        cf_pw_db()->prepare("UPDATE cf_notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0" . cf_pw_filtr_typu())->execute([$uid]);
        echo json_encode(['ok' => true, 'nowe' => 0]);
        exit;
    }

    if ($akcja === 'clear') {
        // Nic nie kasujemy - przesuwamy znacznik odcięcia, dokładnie jak platforma.
        $pdo = cf_pw_db();
        $pdo->prepare("UPDATE cf_notifications SET is_read = 1 WHERE user_id = ? AND is_read = 0" . cf_pw_filtr_typu())->execute([$uid]);
        $teraz = date('Y-m-d H:i:s');
        $st = $pdo->prepare("SELECT umeta_id FROM cf_usermeta WHERE user_id = ? AND meta_key = ? LIMIT 1");
        $st->execute([$uid, CF_PW_KLUCZ_ODCIECIA]);
        if ($st->fetchColumn()) {
            $pdo->prepare("UPDATE cf_usermeta SET meta_value = ? WHERE user_id = ? AND meta_key = ?")->execute([$teraz, $uid, CF_PW_KLUCZ_ODCIECIA]);
        } else {
            $pdo->prepare("INSERT INTO cf_usermeta (user_id, meta_key, meta_value) VALUES (?, ?, ?)")->execute([$uid, CF_PW_KLUCZ_ODCIECIA, $teraz]);
        }
        echo json_encode(['ok' => true, 'nowe' => 0]);
        exit;
    }

    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Nieznana akcja.']);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Nie udało się wczytać powiadomień.']);
}
