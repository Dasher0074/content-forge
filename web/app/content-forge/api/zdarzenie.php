<?php
declare(strict_types=1);

/**
 * Zdarzenia produktowe z frontu Content Forge -> tabela cf_events.
 * POST JSON: { e: event, t: narzedzie, w: wartosc, m: meta } -> { ok }
 *
 * Po co: dashboard /stan/ liczy z tego los wyniku (skopiowany, do kalendarza, do banku),
 * ocene "nadaje sie / nie" po generacji, bledy widziane po stronie przegladarki i czas do wyniku
 * z perspektywy kursanta (z odpytywaniem zadania w tle wlacznie). Front wysyla przez cfZdarzenie() w index.php.
 * Bez tego wiemy tylko, ile tokenow poszlo - nie, czy ktos z wyniku skorzystal.
 */

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only']); exit; }

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

$DOZWOLONE = ['wynik', 'kopiuj', 'kalendarz', 'bank', 'ocena', 'blad_front', 'walidacja', 'przepisz', 'odrzuc'];

try {
    $p = json_decode((string) file_get_contents('php://input'), true) ?: [];
    $e = (string) ($p['e'] ?? '');
    if (!in_array($e, $DOZWOLONE, true)) { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Nieznane zdarzenie.']); exit; }
    $t = preg_replace('/[^a-z0-9_]/', '', strtolower((string) ($p['t'] ?? '')));
    $w = trim((string) ($p['w'] ?? ''));
    $m = trim((string) ($p['m'] ?? ''));

    // Bezpiecznik: max 200 zdarzen na godzine na konto (petla w JS nie zaleje tabeli).
    $uid = (int) get_current_user_id();
    $pdo = _getToolsDb();
    $cnt = $pdo->prepare('SELECT COUNT(*) FROM cf_events WHERE wp_user_id = ? AND created_at > NOW() - INTERVAL 1 HOUR');
    try { $cnt->execute([$uid]); if ((int) $cnt->fetchColumn() > 200) { echo json_encode(['ok' => true, 'limit' => true]); exit; } } catch (\Throwable $x) { /* tabela powstanie przy pierwszym zapisie */ }

    cf_zdarzenie($e, $t, $w, $m, $uid);
    echo json_encode(['ok' => true]);
} catch (\Throwable $ex) {
    echo json_encode(['ok' => false]);
}
