<?php
declare(strict_types=1);

/**
 * Import awatara do Biblii (sekcja Avatar Klienta).
 *  - action=z_pliku      : multipart (plik .txt/.docx/.pdf + typ u|f|m) -> zadanie w tle, zwraca {job}
 *  - action=status       : {job} -> {status: w_toku|gotowe|blad, pola?}
 *  Import idzie w tle (osobny proces PHP), bo wierne przepisanie dużego dokumentu trwa 60-120 s,
 *  a Cloudflare ucina odpowiedź po ok. 100 s (lekcja z Generatora Awatara).
 *  - action=tekst        : multipart, tylko wyciągnięcie tekstu z pliku (używa go sekcja Oferta)
 * Nic nie zapisuje - zapis robi Biblia po stronie przeglądarki.
 */

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

require_once __DIR__ . '/biblia-context.php';

const CF_AWATAR_POLA = ['imie', 'wiek', 'bol', 'marzenie', 'blokada', 'online', 'media', 'pain_l1', 'pain_l2', 'pain_l3', 'jezyk', 'zlota'];

function cf_ai_czysc(string $t): string
{
    $t = str_replace(['—', '–'], '-', $t);
    return trim((string) preg_replace("/[ \t]+\n/", "\n", $t));
}

/** Tekst z pliku. PDF wraca jako base64 - czyta go bezpośrednio model. */
function cf_ai_plik(array $plik): array
{
    if (($plik['error'] ?? 1) !== UPLOAD_ERR_OK) throw new InvalidArgumentException('Nie udało się odebrać pliku.', 400);
    if (($plik['size'] ?? 0) > 2 * 1024 * 1024) throw new InvalidArgumentException('Plik jest za duży (limit 2 MB). Wyeksportuj dokument bez grafik albo jako .txt.', 413);
    $ext = strtolower(pathinfo((string) ($plik['name'] ?? ''), PATHINFO_EXTENSION));
    $tmp = (string) $plik['tmp_name'];
    if ($ext === 'txt' || $ext === 'md') {
        $t = (string) file_get_contents($tmp);
        if (!mb_check_encoding($t, 'UTF-8')) $t = (string) mb_convert_encoding($t, 'UTF-8', 'Windows-1250');
        return ['tekst' => cf_ai_czysc($t), 'pdf' => null];
    }
    if ($ext === 'docx') {
        $zip = new ZipArchive();
        if ($zip->open($tmp) !== true) throw new InvalidArgumentException('Nie udało się otworzyć pliku .docx.', 400);
        $xml = (string) $zip->getFromName('word/document.xml');
        $zip->close();
        if ($xml === '') throw new InvalidArgumentException('Plik .docx jest pusty albo uszkodzony.', 400);
        $xml = preg_replace('/<\/w:p>/', "\n", $xml);
        $xml = preg_replace('/<w:tab\/>/', "\t", (string) $xml);
        $t = html_entity_decode(strip_tags((string) $xml), ENT_QUOTES | ENT_XML1, 'UTF-8');
        return ['tekst' => cf_ai_czysc($t), 'pdf' => null];
    }
    if ($ext === 'pdf') {
        return ['tekst' => '', 'pdf' => base64_encode((string) file_get_contents($tmp))];
    }
    throw new InvalidArgumentException('Obsługiwane formaty: .txt, .docx, .pdf.', 400);
}

function cf_ai_gemini_awatar(array $config, array $zrodlo, string $typ, string $tryb = 'marka'): array
{
    $rodzaj = ['f' => 'kobieta', 'm' => 'mężczyzna', 'u' => 'ogólny (bez wskazywania płci)'][$typ] ?? 'ogólny';
    $kontekstTrybu = $tryb === 'agencja'
        ? 'Tryb: AGENCJA NISZOWA - opisywana osoba to WLASCICIEL konkretnej firmy z branzy (jego dzien pracy, jego firma, jego klienci). Zachowaj jezyk jego branzy.'
        : 'Tryb: MARKA OSOBISTA - opisywana osoba to klient z osobistym problemem (zdrowie, praca, pieniadze, zycie).';
    $system = <<<TXT
Jestes analitykiem, ktory przepisuje opis klienta (persona, awatar, notatki o kliencie) na pola Biblii Personal Brandu tworcy.
ZASADA NADRZEDNA: PRZEPISUJESZ, NIE STRESZCZASZ. Dokument jest zrodlem prawdy - kazdy punkt, cytat, scena i liczba z dokumentu ma trafic do odpowiedniego pola W CALOSCI, w oryginalnym brzmieniu (mozesz tylko poprawic literowki i ujednolicic formatowanie). Jesli dokument ma 15 punktow w jakims poziomie, pole ma miec 15 punktow. Nie skracaj, nie wybieraj "najwazniejszych", nie laczysz punktow. Nie wymyslaj faktow, ktorych nie ma w dokumencie. Jesli pole nie ma pokrycia w dokumencie, zostaw pusty string.
Jesli dokument dzieli poziomy na grupy (np. tytul grupy + punkty), zachowaj ten podzial: TYTUL GRUPY wielkimi literami w osobnej linii, pod nim punkty zaczynajace sie od "- ".
Typ awatara: {$rodzaj}. {$kontekstTrybu} Jezyk polski, formy zgodne z typem awatara (ogolny = neutralne), tylko dywiz "-", zero nazwisk i zrodel.

Pola (kazde to string, bez markdown):
- imie: fikcyjne imie, jesli dokument je podaje (inaczej pusty)
- wiek: wiek i sytuacja zawodowa jednym zdaniem
- bol: glowny bol / frustracja - 2-4 zdania. WYJATEK od zasady przepisywania: jesli dokument nie ma takiego pola wprost, zloz je z punktow poziomu 1 (to synteza, nie wymysl)
- marzenie: czego naprawde chce, do czego dazy - 2-3 zdania; jesli brak wprost, zloz z poziomu 3 i celu
- blokada: co go blokuje przed zmiana - 1-3 zdania; jesli brak wprost, zloz z poziomu 2
- online: gdzie spedza czas online (platformy, grupy)
- media: co czyta, oglada, slucha
- pain_l1: POZIOM 1 - CO MOWI: jak sam opisuje problem, mechanika dnia - WSZYSTKIE punkty i cytaty z tego poziomu, kazdy w nowej linii od "- "
- pain_l2: POZIOM 2 - CO CZUJE: emocje za slowami (frustracja, strach, wstyd, samotnosc) - WSZYSTKIE punkty, w nowych liniach
- pain_l3: POZIOM 3 - CZEGO NIE POWIE: najglebsze motywacje i leki (wolnosc, bezpieczenstwo, status, tozsamosc) - WSZYSTKIE punkty, w nowych liniach
- jezyk: WSZYSTKIE doslowne zwroty i cytaty klienta z dokumentu, kazdy w cudzyslowie, w nowych liniach
Jesli dokument nie dzieli bolu na poziomy, rozdziel punkty sam wedlug sensu (mechanika -> pain_l1, emocje -> pain_l2, tozsamosc i leki -> pain_l3), ale zadnego nie pomin.
- zlota: zlota zasada - jedno-dwa zdania: co ten klient naprawde kupuje i co domyka jego decyzje

Odpowiadasz WYLACZNIE JSON: {"imie":"","wiek":"","bol":"","marzenie":"","blokada":"","online":"","media":"","pain_l1":"","pain_l2":"","pain_l3":"","jezyk":"","zlota":""}
TXT;
    $parts = [];
    if ($zrodlo['pdf']) {
        $parts[] = ['inlineData' => ['mimeType' => 'application/pdf', 'data' => $zrodlo['pdf']]];
        $parts[] = ['text' => 'Dokument z opisem klienta jest w załączonym PDF. Przepisz go na pola Biblii. Odpowiedz wyłącznie JSON.'];
    } else {
        if (mb_strlen($zrodlo['tekst']) < 80) throw new InvalidArgumentException('Plik ma za mało tekstu, żeby wyciągnąć z niego awatara.', 422);
        $parts[] = ['text' => "DOKUMENT Z OPISEM KLIENTA:\n\n" . mb_substr($zrodlo['tekst'], 0, 120000) . "\n\nPrzepisz na pola Biblii. Odpowiedz wyłącznie JSON."];
    }
    $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro-latest:generateContent?key=' . $config['api_key'];
    $payload = [
        'system_instruction' => ['parts' => [['text' => $system]]],
        'contents' => [['role' => 'user', 'parts' => $parts]],
        'generationConfig' => ['temperature' => 0.2, 'maxOutputTokens' => 32768, 'responseMimeType' => 'application/json',
            // To przepisywanie, nie rozumowanie: bez limitu model potrafil myslec 23k tokenow i trwac 3 minuty (test 08.09). Zero jest niedozwolone dla tego modelu.
            'thinkingConfig' => ['thinkingBudget' => 2048],
            // Schemat wymuszony (zgloszenie Discord #113, 08.09.2026): bez niego model potrafil oddac JSON w innym ksztalcie
            // (lista, zagniezdzenie, inne klucze) i import konczyl sie "gotowe, 0 pol" zamiast bledem.
            'responseSchema' => ['type' => 'OBJECT', 'properties' => array_fill_keys(CF_AWATAR_POLA, ['type' => 'STRING']), 'required' => CF_AWATAR_POLA]],
    ];
    $ch = curl_init($url);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode($payload), CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 240]);
    $raw = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    if ($err) throw new RuntimeException("Błąd połączenia z AI: {$err}", 502);
    if ($code !== 200) throw new RuntimeException("AI zwróciło błąd (HTTP {$code}). Spróbuj ponownie.", 502);
    $json = json_decode((string) $raw, true);
    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (function_exists('logToolUsage')) logToolUsage('awatar_import', 'z_pliku', (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), $json['candidates'][0]['finishReason'] ?? 'UNKNOWN', 'gemini-pro-latest', ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
    $clean = trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim((string) $text)));
    $d = json_decode($clean, true);
    if (!is_array($d) && preg_match('/\{[\s\S]*\}/u', $clean, $m)) $d = json_decode($m[0], true);
    // Odpornosc na inny ksztalt: lista -> pierwszy element; zagniezdzenie w "pola"/"fields"/"awatar" -> w glab; klucze bez wzgledu na wielkosc liter.
    if (is_array($d) && array_is_list($d)) $d = is_array($d[0] ?? null) ? $d[0] : [];
    foreach (['pola', 'fields', 'awatar', 'avatar', 'data'] as $w) if (is_array($d) && is_array($d[$w] ?? null) && !isset($d['bol'])) $d = $d[$w];
    $fin = (string) ($json['candidates'][0]['finishReason'] ?? 'UNKNOWN');
    $GLOBALS['cf_ai_usage'] = ['in' => (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), 'out' => (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), 'fin' => $fin, 'th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')];
    $out = []; $ile = 0;
    if (is_array($d)) {
        $mapa = [];
        foreach ($d as $k => $v) $mapa[strtolower((string) $k)] = $v;
        foreach (CF_AWATAR_POLA as $k) { $v = $mapa[$k] ?? ''; if (is_array($v)) $v = implode("\n", array_map('strval', $v)); $out[$k] = mb_substr(cf_ai_czysc((string) $v), 0, 12000); if ($out[$k] !== '') $ile++; }
    }
    // Slad diagnostyczny - do 08.09 import konczacy sie zerem pol nie zostawial NICZEGO (zgloszenie #113 nie do odtworzenia).
    $logDir = __DIR__ . '/logs'; if (!is_dir($logDir)) @mkdir($logDir, 0700, true);
    @file_put_contents($logDir . '/awatar-import.log', date('c') . " | typ={$typ} tryb={$tryb} | zrodlo=" . ($zrodlo['pdf'] ? 'pdf ' . strlen((string) $zrodlo['pdf']) . 'B' : 'tekst ' . mb_strlen((string) $zrodlo['tekst']) . 'zn') . " | finish={$fin} | out_tok=" . $GLOBALS['cf_ai_usage']['out'] . " | pola={$ile}" . ($ile === 0 ? " | RAW: " . mb_substr(str_replace("\n", ' ', (string) $text), 0, 1500) : '') . "\n", FILE_APPEND);
    if (!is_array($d)) throw new RuntimeException('AI nie zwróciło pól w oczekiwanym kształcie. Spróbuj ponownie.', 502);
    if ($ile === 0) throw new RuntimeException('AI nie odczytało z tego pliku żadnych danych o kliencie' . ($zrodlo['pdf'] ? ' - PDF mógł być zapisany jako obraz albo z tekstem, którego nie da się skopiować. Zapisz dokument jako .txt lub .docx i wczytaj ponownie.' : '. Sprawdź, czy plik zawiera opis klienta, i spróbuj ponownie.'), 422);
    return $out;
}


function cf_ai_jobs_dir(): string
{
    $d = __DIR__ . '/logs/jobs';
    if (!is_dir($d)) @mkdir($d, 0700, true);
    return $d;
}

function cf_ai_job_sciezka(string $id): string
{
    if (!preg_match('/^[a-f0-9]{32}$/', $id)) throw new InvalidArgumentException('Nieprawidłowe zadanie.', 400);
    return cf_ai_jobs_dir() . '/' . $id . '.json';
}

/** Worker (CLI): php awatar-import.php --job <id> */
function cf_ai_job_wykonaj(string $id): void
{
    $p = cf_ai_job_sciezka($id);
    $job = json_decode((string) @file_get_contents($p), true);
    if (!is_array($job)) return;
    try {
        $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
        $pola = cf_ai_gemini_awatar(require $configPath, ['tekst' => (string) ($job['tekst'] ?? ''), 'pdf' => $job['pdf'] ?? null], (string) ($job['typ'] ?? 'u'), (string) ($job['tryb'] ?? 'marka'));
        $job = ['uid' => $job['uid'], 'status' => 'gotowe', 'pola' => $pola, 'usage' => $GLOBALS['cf_ai_usage'] ?? null, 'ts' => time()];
    } catch (Throwable $e) {
        $job = ['uid' => $job['uid'], 'status' => 'blad', 'error' => $e->getMessage(), 'usage' => $GLOBALS['cf_ai_usage'] ?? null, 'ts' => time()];
    }
    file_put_contents($p, json_encode($job, JSON_UNESCAPED_UNICODE), LOCK_EX);
}

if (PHP_SAPI === 'cli') {
    $argv = $GLOBALS['argv'] ?? [];
    $k = array_search('--job', $argv, true);
    if ($k !== false && isset($argv[$k + 1])) cf_ai_job_wykonaj((string) $argv[$k + 1]);
    return;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only']); exit; }

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

try {
    $isJson = stripos((string) ($_SERVER['CONTENT_TYPE'] ?? ''), 'application/json') !== false;
    $payload = $isJson ? (json_decode((string) file_get_contents('php://input'), true) ?: []) : $_POST;
    $action = (string) ($payload['action'] ?? '');
    $typ = in_array($payload['typ'] ?? '', ['u', 'f', 'm'], true) ? $payload['typ'] : 'u';
    $tryb = ($payload['tryb'] ?? '') === 'agencja' ? 'agencja' : 'marka';

    if ($action === 'tekst') {
        $z = cf_ai_plik($_FILES['plik'] ?? []);
        if ($z['pdf']) throw new InvalidArgumentException('Do tego pola wgraj .txt albo .docx.', 400);
        echo json_encode(['ok' => true, 'tekst' => mb_substr($z['tekst'], 0, 60000)], JSON_UNESCAPED_UNICODE); exit;
    }
    $uid = (int) get_current_user_id();
    if ($action === 'z_pliku') {
        $z = cf_ai_plik($_FILES['plik'] ?? []);
        if (!$z['pdf'] && mb_strlen($z['tekst']) < 80) throw new InvalidArgumentException('Plik ma za mało tekstu, żeby wyciągnąć z niego awatara.', 422);
        if (!file_exists(dirname(__DIR__) . '/../_private/gemini-config.php')) throw new RuntimeException('Brak konfiguracji AI.', 500);
        // sprzatanie starych zadan (starsze niz godzina)
        foreach ((array) glob(cf_ai_jobs_dir() . '/*.json') as $f) if (filemtime($f) < time() - 3600) @unlink($f);
        $id = bin2hex(random_bytes(16));
        file_put_contents(cf_ai_job_sciezka($id), json_encode(['uid' => $uid, 'typ' => $typ, 'tryb' => $tryb, 'tekst' => $z['tekst'], 'pdf' => $z['pdf'], 'status' => 'w_toku', 'ts' => time()], JSON_UNESCAPED_UNICODE), LOCK_EX);
        $cmd = 'nohup ' . escapeshellarg(PHP_BINARY ?: '/usr/local/bin/php') . ' ' . escapeshellarg(__FILE__) . ' --job ' . escapeshellarg($id) . ' > /dev/null 2>&1 &';
        exec($cmd);
        echo json_encode(['ok' => true, 'job' => $id], JSON_UNESCAPED_UNICODE); exit;
    }
    if ($action === 'status') {
        $p = cf_ai_job_sciezka((string) ($payload['job'] ?? ''));
        $job = json_decode((string) @file_get_contents($p), true);
        if (!is_array($job) || (int) ($job['uid'] ?? -1) !== $uid) throw new InvalidArgumentException('Nie znam takiego zadania.', 404);
        if (in_array($job['status'] ?? '', ['gotowe', 'blad'], true) && is_array($job['usage'] ?? null) && function_exists('logToolUsage')) {
            $u = $job['usage']; // worker CLI nie ma sesji - uzycie loguje sie tu, na koncie kursanta (jak w cf-jobs.php)
            logToolUsage('awatar_import', 'z_pliku', (int) $u['in'], (int) $u['out'], (string) $u['fin'], 'gemini-pro-latest', ['th' => (int) ($u['th'] ?? 0), 'mv' => (string) ($u['mv'] ?? '')]);
        }
        if (($job['status'] ?? '') === 'gotowe') { @unlink($p); echo json_encode(['ok' => true, 'status' => 'gotowe', 'zrodlo' => 'plik', 'pola' => $job['pola']], JSON_UNESCAPED_UNICODE); exit; }
        if (($job['status'] ?? '') === 'blad') { @unlink($p); echo json_encode(['ok' => false, 'status' => 'blad', 'error' => $job['error'] ?? 'Nie udało się przepisać dokumentu.'], JSON_UNESCAPED_UNICODE); exit; }
        if (($job['ts'] ?? 0) < time() - 300) { @unlink($p); echo json_encode(['ok' => false, 'status' => 'blad', 'error' => 'Przepisywanie trwało za długo. Spróbuj ponownie albo podziel dokument.'], JSON_UNESCAPED_UNICODE); exit; }
        echo json_encode(['ok' => true, 'status' => 'w_toku'], JSON_UNESCAPED_UNICODE); exit;
    }
    throw new InvalidArgumentException('Nieznana akcja.', 400);
} catch (Throwable $e) {
    $code = (int) $e->getCode();
    http_response_code($code >= 400 && $code < 600 ? $code : 500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}
