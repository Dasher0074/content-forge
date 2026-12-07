<?php
declare(strict_types=1);

/**
 * Generator filarow pod cel konta - proponuje filary contentu z wagami na podstawie
 * pelnej Biblii i celu z sekcji 09. Nic nie zapisuje: zapis robi Biblia po kliknieciu.
 * POST /content-forge/api/filary.php  Body: { action: "zaproponuj" }
 */

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

require_once __DIR__ . '/biblia-context.php';
require_once __DIR__ . '/cf-jobs.php'; // cf_ms_etapu() - filary maja wlasna obsluge zadania, ale pomiar czasu jest wspolny

function cf_filary_gemini(string $apiKey, string $model, string $system, string $user, int $timeout = 120): string
{
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key={$apiKey}";
    $payload = [
        'system_instruction' => ['parts' => [['text' => $system]]],
        'contents'           => [['role' => 'user', 'parts' => [['text' => $user]]]],
        'generationConfig'   => [
            'temperature' => 0.7, 'topP' => 0.95, 'topK' => 64,
            // Wynik to 3-5 filarow (ok. 1,5k tokenow) - dlugi budzet myslenia tylko wydluzal czekanie (103 s przy 12k).
            'maxOutputTokens' => 6144, 'responseMimeType' => 'application/json',
            'thinkingConfig'  => ['thinkingBudget' => 2048],
        ],
    ];
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => $timeout,
    ]);
    $raw = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    if ($err) throw new RuntimeException("Błąd połączenia z AI: {$err}", 502);
    if ($code !== 200) throw new RuntimeException("AI zwróciło błąd (HTTP {$code}). Spróbuj ponownie.", 502);
    $json = json_decode((string) $raw, true);
    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if ($text === '') throw new RuntimeException('AI zwróciło pustą odpowiedź. Spróbuj ponownie.', 502);
    $GLOBALS['cf_filary_usage'] = ['in' => (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), 'out' => (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), 'fin' => (string) ($json['candidates'][0]['finishReason'] ?? 'UNKNOWN'), 'model' => $model, 'ex' => ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? ''), 'ms' => function_exists('cf_ms_etapu') ? cf_ms_etapu() : 0]];
    // 'ms' jest tu obowiazkowe: uzycie zapisuje sie dopiero przy odpytaniu o status, wiec bez wlasnego
    // pomiaru do logu trafial czas TEGO zadania (7 ms), a nie generacji (dziesiatki sekund).
    if (function_exists('logToolUsage')) {
        logToolUsage('filary', 'zaproponuj', $GLOBALS['cf_filary_usage']['in'], $GLOBALS['cf_filary_usage']['out'], $GLOBALS['cf_filary_usage']['fin'], $model, $GLOBALS['cf_filary_usage']['ex']);
    }
    return $text;
}

/* Pola z modelu maja twarde limity znakow. Do 03.09 przycinal je goly mb_substr,
   ktory potrafil urwac zdanie w polowie slowa - na ekranie wygladalo to jak blad
   generatora. Tniemy na granicy slowa i tylko wtedy dajemy wielokropek, gdy naprawde
   cos zostalo odciete. */
function cf_filary_przytnij(string $tekst, int $limit): string
{
    $t = trim(str_replace(['—', '–'], '-', $tekst));
    if (mb_strlen($t) <= $limit) return $t;
    $ciete = mb_substr($t, 0, $limit - 1);
    $spacja = mb_strrpos($ciete, ' ');
    if ($spacja !== false && $spacja > $limit * 0.6) $ciete = mb_substr($ciete, 0, $spacja);
    return rtrim($ciete, " ,;:-") . '…';
}

function cf_filary_parsuj(string $raw): array
{
    $clean = trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim($raw)));
    $d = json_decode($clean, true);
    if (!is_array($d) && preg_match('/\{[\s\S]*\}/u', $clean, $m)) $d = json_decode($m[0], true);
    if (!is_array($d) || empty($d['filary']) || !is_array($d['filary'])) {
        throw new RuntimeException('AI nie zwróciło filarów w oczekiwanym kształcie. Spróbuj ponownie.', 502);
    }
    $out = [];
    foreach (array_slice($d['filary'], 0, 7) as $f) {
        if (!is_array($f)) continue;
        $nazwa = trim(str_replace(['—', '–'], '-', (string) ($f['nazwa'] ?? '')));
        if ($nazwa === '') continue;
        $tematy = is_array($f['tematy'] ?? null) ? array_values(array_filter(array_map(
            static fn($t) => trim(str_replace(['—', '–'], '-', (string) $t)), $f['tematy']), 'strlen')) : [];
        $OBSZARY = ['relacje' => 'Relacje', 'milosc' => 'Relacje', 'miłość' => 'Relacje', 'tozsamosc' => 'Tożsamość', 'tożsamość' => 'Tożsamość', 'energia' => 'Energia', 'forma' => 'Energia', 'zarobki' => 'Zarobki'];
        $obszar = [];
        foreach ((array) ($f['obszar'] ?? []) as $o) { $k = mb_strtolower(trim((string) $o)); if (isset($OBSZARY[$k]) && !in_array($OBSZARY[$k], $obszar, true)) $obszar[] = $OBSZARY[$k]; }
        $fmt = mb_strtolower(trim(str_replace(['ó', 'Ó'], 'o', (string) ($f['format'] ?? ''))));
        $format = (str_contains($fmt, 'voice') || str_contains($fmt, 'bez') || str_contains($fmt, 'silent')) ? 'voice over' : (str_contains($fmt, 'karuz') ? 'karuzela' : (str_contains($fmt, 'mow') ? 'mówione' : ''));
        $TYPY = ['zasi' => 'zasięg', 'szeroki' => 'zasięg', 'edukac' => 'edukacja', 'histori' => 'Twoja historia', 'backst' => 'Twoja historia', 'droga' => 'Twoja historia', 'dowod' => 'dowody', 'case' => 'dowody', 'proces' => 'proces', 'kulis' => 'proces', 'ofert' => 'oferta', 'zapis' => 'do zapisu'];
        $typRaw = mb_strtolower(trim((string) ($f['typ'] ?? ''))); $typ = '';
        foreach ($TYPY as $klucz => $nazwaTypu) { if (str_contains($typRaw, $klucz)) { $typ = $nazwaTypu; break; } }
        if ($typ === '' && !empty($f['kregoslup'])) $typ = 'edukacja';
        $out[] = [
            'nazwa'     => cf_filary_przytnij($nazwa, 90),
            'typ'       => $typ,
            'obszar'    => array_slice($obszar, 0, 2),
            'format'    => $format,
            'pct'       => max(1, min(100, (int) ($f['pct'] ?? 0))),
            'kregoslup' => !empty($f['kregoslup']),
            'rola'      => cf_filary_przytnij((string) ($f['rola'] ?? ''), 240),
            'most'      => cf_filary_przytnij((string) ($f['most'] ?? ''), 240),
            'tematy'    => array_slice($tematy, 0, 10),
            'zmiana'    => cf_filary_przytnij((string) ($f['zmiana'] ?? ''), 160),
        ];
    }
    if (count($out) < 3) throw new RuntimeException('AI zwróciło za mało filarów. Spróbuj ponownie.', 502);
    // Suma wag ma byc 100 - domykamy roznice na najwiekszym filarze.
    $suma = array_sum(array_column($out, 'pct'));
    if ($suma !== 100 && $suma > 0) {
        $idx = array_search(max(array_column($out, 'pct')), array_column($out, 'pct'), true);
        $out[$idx]['pct'] = max(1, $out[$idx]['pct'] + (100 - $suma));
    }
    // Mechanizm tworcy - kregoslup filarow (zasada nadrzedna promptu).
    $m = is_array($d['mechanizm'] ?? null) ? $d['mechanizm'] : [];
    $kroki = is_array($m['kroki'] ?? null) ? array_values(array_filter(array_map(
        static fn($t) => cf_filary_przytnij((string) $t, 160), $m['kroki']), 'strlen')) : [];
    $mechanizm = [
        'nazwa'  => cf_filary_przytnij((string) ($m['nazwa'] ?? ''), 120),
        'zrodlo' => (($m['zrodlo'] ?? '') === 'propozycja') ? 'propozycja' : 'biblia',
        'kroki'  => array_slice($kroki, 0, 6),
    ];
    if (!array_filter(array_column($out, 'kregoslup')) && $mechanizm['nazwa'] !== '') {
        // Model nie oznaczyl kregoslupa - wskazujemy filar o nazwie najblizszej mechanizmowi, w ostatecznosci najciezszy.
        $best = null; $bestScore = -1;
        foreach ($out as $i => $f) { $sc = similar_text(mb_strtolower($f['nazwa']), mb_strtolower($mechanizm['nazwa'])); if ($sc > $bestScore) { $bestScore = $sc; $best = $i; } }
        if ($best !== null) $out[$best]['kregoslup'] = true;
    }
    // Pokrycie LIFE liczone z filarow (nie ufamy polu modelu) - konto z jednego obszaru jest plaskie.
    $pokrycie = [];
    foreach ($out as $f) foreach ($f['obszar'] as $o) if (!in_array($o, $pokrycie, true)) $pokrycie[] = $o;
    return ['mechanizm' => $mechanizm, 'pokrycie' => $pokrycie, 'zasada' => cf_filary_przytnij((string) ($d['zasada'] ?? ''), 420), 'filary' => $out];
}

/** Buduje prompt uzytkownika z pelnej Biblii (surowy rekord) i celu. */
function cf_filary_prompt(array $biblia): string
{
    $cel = cf_biblia_cel($biblia);
    if (!$cel) throw new RuntimeException('Najpierw ustaw cel na ten cykl - filary zależą od tego, czy rośniesz, rozgrzewasz, zbierasz listę czy sprzedajesz.', 422);
    $p = [];
    $p[] = "CEL NA TEN CYKL: " . mb_strtoupper($cel['nazwa']) . " - miernik: {$cel['miernik']}." . ($cel['sukces'] ? " Sukces wg twórcy: {$cel['sukces']}." : '');
    // Mechanizm tworcy na samej gorze - to kregoslup filarow. Jedno pole w dwoch miejscach Biblii (02 i 06).
    $mech = trim(str_replace(['—', '–'], '-', (string) (($biblia['s2_mechanizm'] ?? '') ?: ($biblia['s8_mechanizm'] ?? ''))));
    $proces = trim(str_replace(['—', '–'], '-', (string) ($biblia['s2_proces'] ?? '')));
    if ($mech !== '') {
        $p[] = "MECHANIZM TWÓRCY (nazwany w Biblii - kręgosłup filarów, nie zmieniaj nazwy):\n" . mb_substr($mech, 0, 900)
             . ($proces !== '' ? "\nKROKI PROCESU Z BACKSTORY:\n" . mb_substr($proces, 0, 900) : '');
    } else {
        $p[] = "MECHANIZM TWÓRCY: NIENAZWANY. Wyprowadź go z backstory (PROCES, Wynik) i oferty (Mechanizm, PRZED -> PO), zaproponuj nazwę i kroki, oznacz zrodlo: propozycja."
             . ($proces !== '' ? "\nKROKI PROCESU Z BACKSTORY:\n" . mb_substr($proces, 0, 900) : '');
    }
    $obecne = [];
    for ($i = 1; $i <= 7; $i++) {
        $n = trim((string) ($biblia["s3_f{$i}_nazwa"] ?? ''));
        if ($n === '') continue;
        $obecne[] = "- {$n} (" . (int) ($biblia["s3_f{$i}_pct"] ?? 0) . "%): " . mb_substr(trim((string) ($biblia["s3_f{$i}_tematy"] ?? '')), 0, 200);
    }
    $p[] = $obecne ? "OBECNE FILARY TWÓRCY:\n" . implode("\n", $obecne) : "OBECNE FILARY: brak - zaprojektuj od zera.";
    // Do filarow nie trzeba trzech poziomow bolu po 5k znakow ani 6k cytatow - skracamy, prompt spada z ~25k do ~12k znakow.
    $lekka = $biblia;
    foreach ($lekka as $k => $v) {
        if (is_string($v) && preg_match('/^s5_(?:[fmu]_)?(?:pain_l\d|jezyk)$/', (string) $k)) $lekka[$k] = mb_substr($v, 0, 900);
    }
    $p[] = "PEŁNA BIBLIA TWÓRCY:\n" . cf_biblia_zbuduj($lekka);
    $p[] = "Zaproponuj filary pod ten cel. Odpowiedz wyłącznie JSON.";
    return implode("\n\n", $p);
}

function cf_filary_zaproponuj(array $biblia, array $config): array
{
    $system = file_get_contents(__DIR__ . '/filary-system-prompt.txt');
    if (!$system) throw new RuntimeException('Brak promptu generatora filarów.', 500);
    $prompt = cf_filary_prompt($biblia);
    // W tle (CLI) mamy czas - Cloudflare nie ogranicza; w trybie synchronicznym zostaje 120 s.
    $timeout = PHP_SAPI === 'cli' ? 200 : 120;
    try {
        $raw = cf_filary_gemini((string) $config['api_key'], 'gemini-pro-latest', $system, $prompt, $timeout);
        return cf_filary_parsuj($raw);
    } catch (RuntimeException $e) {
        // Pro nie odpowiedzialo albo oddalo smieci - drugi strzal na Flash (szybszy, ten sam prompt). Lepsze filary za 25 s niz blad po 200.
        if ((int) $e->getCode() !== 502 && (int) $e->getCode() !== 0) throw $e;
        $raw = cf_filary_gemini((string) $config['api_key'], 'gemini-flash-latest', $system, $prompt, 120);
        $wynik = cf_filary_parsuj($raw);
        $wynik['model'] = 'flash';
        return $wynik;
    }
}

/* Zadanie w tle: generowanie trwa 30-110 s, a Cloudflare ucina odpowiedz po ok. 100 s (ta sama lekcja co import awatara).
   Web: action=zaproponuj -> zapisuje zadanie i odpala worker; action=status -> {w_toku|gotowe|blad}. */
function cf_fl_jobs_dir(): string { $d = __DIR__ . '/logs/jobs'; if (!is_dir($d)) @mkdir($d, 0700, true); return $d; }
function cf_fl_job_sciezka(string $id): string
{
    if (!preg_match('/^[a-f0-9]{32}$/', $id)) throw new InvalidArgumentException('Nieprawidłowe zadanie.', 400);
    return cf_fl_jobs_dir() . '/filary-' . $id . '.json';
}
function cf_fl_job_wykonaj(string $id): void
{
    $p = cf_fl_job_sciezka($id);
    $job = json_decode((string) @file_get_contents($p), true);
    if (!is_array($job) || !is_array($job['biblia'] ?? null)) return;
    try {
        $config = require dirname(__DIR__) . '/../_private/gemini-config.php';
        $wynik = cf_filary_zaproponuj($job['biblia'], $config);
        $job = ['uid' => $job['uid'], 'status' => 'gotowe', 'wynik' => $wynik, 'cel' => cf_biblia_cel($job['biblia'])['nazwa'] ?? '', 'usage' => $GLOBALS['cf_filary_usage'] ?? null, 'ts' => time()];
    } catch (Throwable $e) {
        $job = ['uid' => $job['uid'], 'status' => 'blad', 'error' => $e->getMessage(), 'ts' => time()];
    }
    file_put_contents($p, json_encode($job, JSON_UNESCAPED_UNICODE), LOCK_EX);
}

if (PHP_SAPI === 'cli') {
    $argv = $GLOBALS['argv'] ?? [];
    $k = array_search('--job', $argv, true);
    if ($k !== false && isset($argv[$k + 1])) cf_fl_job_wykonaj((string) $argv[$k + 1]);
    return;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only']); exit; }

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

try {
    $payload = json_decode((string) file_get_contents('php://input'), true) ?: [];
    $action = (string) ($payload['action'] ?? '');
    $uid = (int) get_current_user_id();
    if ($action === 'status') {
        $p = cf_fl_job_sciezka((string) ($payload['job'] ?? ''));
        $job = json_decode((string) @file_get_contents($p), true);
        if (!is_array($job) || (int) ($job['uid'] ?? -1) !== $uid) throw new InvalidArgumentException('Nie znam takiego zadania.', 404);
        if (($job['status'] ?? '') === 'gotowe') {
            @unlink($p);
            $u = is_array($job['usage'] ?? null) ? $job['usage'] : null;
            if ($u && function_exists('logToolUsage')) logToolUsage('filary', 'zaproponuj', (int) $u['in'], (int) $u['out'], (string) $u['fin'], (string) $u['model'], (array) ($u['ex'] ?? []));
            echo json_encode(['ok' => true, 'status' => 'gotowe', 'cel' => $job['cel'] ?? ''] + $job['wynik'], JSON_UNESCAPED_UNICODE); exit;
        }
        if (($job['status'] ?? '') === 'blad') { @unlink($p); echo json_encode(['ok' => false, 'status' => 'blad', 'error' => $job['error'] ?? 'Nie udało się ułożyć filarów. Spróbuj jeszcze raz.'], JSON_UNESCAPED_UNICODE); exit; }
        if (($job['ts'] ?? 0) < time() - 360) { @unlink($p); echo json_encode(['ok' => false, 'status' => 'blad', 'error' => 'Układanie filarów trwało za długo. Spróbuj jeszcze raz.'], JSON_UNESCAPED_UNICODE); exit; }
        echo json_encode(['ok' => true, 'status' => 'w_toku'], JSON_UNESCAPED_UNICODE); exit;
    }
    if ($action !== 'zaproponuj') throw new InvalidArgumentException('Nieznana akcja.', 400);
    $biblia = cf_biblia_surowa();
    if (!$biblia) throw new RuntimeException('Biblia jest pusta - uzupełnij najpierw sekcje 01 i 02.', 422);
    $cel = cf_cel_surowy();
    if (!$cel || empty($cel['cel'])) { http_response_code(422); echo json_encode(['ok' => false, 'brakCelu' => true, 'error' => 'Najpierw ustaw cel na ten cykl - filary zależą od tego, czy rośniesz, rozgrzewasz, zbierasz listę czy sprzedajesz.'], JSON_UNESCAPED_UNICODE); exit; }
    $biblia['_cel'] = $cel;
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji AI.', 500);
    if (function_exists('exec') && is_writable(cf_fl_jobs_dir())) {
        foreach ((array) glob(cf_fl_jobs_dir() . '/filary-*.json') as $f) if (filemtime($f) < time() - 3600) @unlink($f);
        $id = bin2hex(random_bytes(16));
        file_put_contents(cf_fl_job_sciezka($id), json_encode(['uid' => $uid, 'biblia' => $biblia, 'status' => 'w_toku', 'ts' => time()], JSON_UNESCAPED_UNICODE), LOCK_EX);
        exec('nohup ' . escapeshellarg(PHP_BINARY ?: '/usr/local/bin/php') . ' ' . escapeshellarg(__FILE__) . ' --job ' . escapeshellarg($id) . ' > /dev/null 2>&1 &');
        echo json_encode(['ok' => true, 'status' => 'w_toku', 'job' => $id]); exit;
    }
    $config = require $configPath;
    $wynik = cf_filary_zaproponuj($biblia, $config);
    echo json_encode(['ok' => true, 'cel' => cf_biblia_cel($biblia)['nazwa'] ?? ''] + $wynik, JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    $code = (int) $e->getCode();
    http_response_code($code >= 400 && $code < 600 ? $code : 500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
