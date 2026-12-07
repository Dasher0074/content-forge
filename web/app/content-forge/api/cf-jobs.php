<?php
declare(strict_types=1);

/**
 * Wspolne zadania w tle dla generatorow Content Forge.
 * Powod: Cloudflare ucina odpowiedz po ok. 100 s, a Gemini Pro potrafi nie zmiescic sie w tym czasie -
 * kursant widzial wtedy strone bledu HTML zamiast wyniku. Kazdy dlugi generator startuje wiec zadanie
 * (odpowiedz w ulamku sekundy), a przegladarka odpytuje o status krotkimi zadaniami (cfCzekajNaJob w index.php).
 * Wzorzec sprawdzony w: awatar-import, filary, reel-script.
 *
 * Uzycie w endpoincie:
 *   1. na gorze pliku (przed naglowkami web):  CLI guard -> cf_job_wykonaj_wspolne('pb', $id, 'cf_pb_generacja')
 *   2. akcja status (PRZED enforceRateLimit!): cf_job_status('pb', $payload, 'post_builder')
 *   3. w generate, po zbudowaniu promptow:     if (cf_job_mozliwy()) cf_job_start('pb', $job, __FILE__);
 *                                             echo json_encode(cf_pb_generacja($job)); // fallback synchroniczny
 *   4. logToolUsage w callGemini owinac: function_exists() ? log : $GLOBALS['cf_job_usage'][] = [...]
 */

/**
 * Zapis uzycia AI - jedno miejsce decyzji dla wszystkich generatorow.
 *
 * Wczesniej kazdy endpoint mial u siebie `require_once usage-logger.php` a zaraz pod nim
 * `function_exists('logToolUsage') ? loguj : zbierz do cf_job_usage`. Ten require ladowal
 * logger takze w workerze CLI, wiec warunek byl tam zawsze prawdziwy: galaz zbierajaca nie
 * wykonala sie ani razu, a wpis szedl od razu - w CLI nie ma sesji, wiec z `wp_user_id = 0`.
 * Skutek: po migracji na zadania w tle CALE uzycie ladowalo na koncie nr 0 i nie dalo sie
 * powiedziec, ile zuzyl ktorykolwiek kursant ani czyj limit dobowy jest bliski konca.
 *
 * Rozstrzyga teraz kontekst, nie obecnosc funkcji: w workerze zbieramy, w HTTP zapisujemy.
 * Zebrane wpisy dopisuje cf_job_status(), juz w zadaniu HTTP, gdzie sesja kursanta istnieje.
 */
function cf_zapisz_uzycie(string $tool, string $stage, int $in, int $out, string $fin, string $model, array $extra = []): void
{
    if (PHP_SAPI === 'cli') {
        $extra['ms'] = cf_ms_etapu();
        $GLOBALS['cf_job_usage'][] = ['stage' => $stage, 'in' => $in, 'out' => $out, 'fin' => $fin, 'model' => $model, 'ex' => $extra];
        return;
    }
    require_once __DIR__ . '/usage-logger.php';
    if (function_exists('logToolUsage')) logToolUsage($tool, $stage, $in, $out, $fin, $model, $extra);
}

/** Czas etapu w workerze CLI: przyrost od poprzedniego etapu (pierwszy etap liczy od startu procesu). */
function cf_ms_etapu(): int
{
    $teraz = (int) round((microtime(true) - (float) ($_SERVER['REQUEST_TIME_FLOAT'] ?? microtime(true))) * 1000);
    $ms = $teraz - (int) ($GLOBALS['cf_ms_poprzedni'] ?? 0);
    $GLOBALS['cf_ms_poprzedni'] = $teraz;
    return max(0, $ms);
}

/**
 * Dopisuje wynik oceny (PQS/RSQ 0-16) do ostatniego zalogowanego wywolania.
 * Worker CLI: do ostatniego zebranego wpisu ($klucz = cf_job_usage albo cf_rs_usage).
 * HTTP: UPDATE po id z logToolUsage. Cicho, nigdy nie przerywa generacji.
 */
function cf_dopisz_ocene(int $score, string $klucz = 'cf_job_usage'): void
{
    try {
        if (PHP_SAPI === 'cli') {
            $n = count($GLOBALS[$klucz] ?? []);
            if ($n > 0) $GLOBALS[$klucz][$n - 1]['ex']['sc'] = $score;
            return;
        }
        $id = (int) ($GLOBALS['cf_last_usage_id'] ?? 0);
        if ($id > 0 && function_exists('_getToolsDb')) {
            $s = _getToolsDb()->prepare('UPDATE tool_usage_log SET score = ? WHERE id = ?');
            $s->execute([$score, $id]);
        }
    } catch (\Throwable $e) { @error_log('cf_dopisz_ocene: ' . $e->getMessage()); }
}

function cf_jobs_dir(): string
{
    $d = __DIR__ . '/logs/jobs';
    if (!is_dir($d)) @mkdir($d, 0700, true);
    return $d;
}

function cf_job_sciezka(string $prefix, string $id): string
{
    if (!preg_match('/^[a-z]{2,12}$/', $prefix) || !preg_match('/^[a-f0-9]{32}$/', $id)) {
        throw new InvalidArgumentException('Nieprawidłowe zadanie.', 400);
    }
    return cf_jobs_dir() . "/{$prefix}-{$id}.json";
}

function cf_job_mozliwy(): bool
{
    return function_exists('exec') && is_writable(cf_jobs_dir());
}

/** Zapisuje zadanie, odpala worker (php <plik> --job <id>) i konczy zadanie HTTP odpowiedzia w_toku. */
function cf_job_start(string $prefix, array $job, string $plikWorkera): void
{
    foreach ((array) glob(cf_jobs_dir() . "/{$prefix}-*.json") as $f) {
        if (filemtime($f) < time() - 3600) @unlink($f);
    }
    $id = bin2hex(random_bytes(16));
    $job['uid'] = (int) get_current_user_id();
    $job['status'] = 'w_toku';
    $job['ts'] = time();
    file_put_contents(cf_job_sciezka($prefix, $id), json_encode($job, JSON_UNESCAPED_UNICODE), LOCK_EX);
    exec('nohup ' . escapeshellarg(PHP_BINARY ?: '/usr/local/bin/php') . ' ' . escapeshellarg($plikWorkera) . ' --job ' . escapeshellarg($id) . ' > /dev/null 2>&1 &');
    echo json_encode(['ok' => true, 'status' => 'w_toku', 'job' => $id]);
    exit;
}

/** Obsluga akcji status. Przy gotowe: dopisuje zebrane tokeny do tool_usage_log i oddaje wynik 1:1. */
function cf_job_status(string $prefix, array $payload, string $toolName): void
{
    $p = cf_job_sciezka($prefix, (string) ($payload['job'] ?? ''));
    $job = json_decode((string) @file_get_contents($p), true);
    if (!is_array($job) || (int) ($job['uid'] ?? -1) !== (int) get_current_user_id()) {
        throw new InvalidArgumentException('Nie znam takiego zadania.', 404);
    }
    if (($job['status'] ?? '') === 'gotowe') {
        @unlink($p);
        if (function_exists('logToolUsage')) {
            foreach ((array) ($job['usage'] ?? []) as $u) {
                logToolUsage($toolName, (string) ($u['stage'] ?? 'generate'), (int) ($u['in'] ?? 0), (int) ($u['out'] ?? 0), (string) ($u['fin'] ?? 'STOP'), (string) ($u['model'] ?? ''), (array) ($u['ex'] ?? []));
            }
        }
        echo json_encode((array) $job['wynik'] + ['status' => 'gotowe'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
    if (($job['status'] ?? '') === 'blad') {
        @unlink($p);
        echo json_encode(['ok' => false, 'status' => 'blad', 'error' => $job['error'] ?? 'Nie udało się wygenerować. Spróbuj jeszcze raz.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    if (($job['ts'] ?? 0) < time() - 420) {
        @unlink($p);
        if (function_exists('cf_zdarzenie')) cf_zdarzenie('job_timeout', $toolName, (string) (time() - (int) $job['ts']));
        echo json_encode(['ok' => false, 'status' => 'blad', 'error' => 'Generowanie trwało za długo. Spróbuj jeszcze raz.'], JSON_UNESCAPED_UNICODE);
        exit;
    }
    echo json_encode(['ok' => true, 'status' => 'w_toku']);
    exit;
}

/** Worker CLI: wykonuje generacje nazwana funkcja i zapisuje wynik/blad do pliku zadania. */
function cf_job_wykonaj_wspolne(string $prefix, string $id, string $fnGeneracji): void
{
    $p = cf_job_sciezka($prefix, $id);
    $job = json_decode((string) @file_get_contents($p), true);
    if (!is_array($job)) return;
    try {
        $wynik = $fnGeneracji($job);
        $job = ['uid' => $job['uid'], 'status' => 'gotowe', 'wynik' => $wynik, 'usage' => $GLOBALS['cf_job_usage'] ?? [], 'ts' => time()];
    } catch (Throwable $e) {
        if (function_exists('logError')) { try { logError($e); } catch (Throwable $x) {} }
        $job = ['uid' => $job['uid'], 'status' => 'blad', 'error' => 'Nie udało się wygenerować. Spróbuj jeszcze raz.', 'ts' => time()];
    }
    file_put_contents($p, json_encode($job, JSON_UNESCAPED_UNICODE), LOCK_EX);
}
