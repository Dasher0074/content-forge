<?php
declare(strict_types=1);

/**
 * Głosówka -> tekst. Nagrywasz w polu, dostajesz gotowy tekst do edycji.
 *
 * PO CO: Biblia to najdłuższy formularz w narzędziu - jedna kursantka siedziała nad
 * nim dwie godziny. Mówienie jest kilka razy szybsze od pisania, a przy historii
 * wychodzi naturalniej niż wypracowanie. Wiele osób i tak dyktuje głosówkami i przekleja
 * je z innej aplikacji - to ma zdjąć ten krok.
 *
 * SILNIK: Gemini Flash, ten sam klucz co reszta narzędzia. Zero nowych dostawców.
 * Wybrany po teście na 95 s nagrania testowego (03.09): przepisał całość w 3 s, z pełną
 * interpunkcją i poprawnymi nazwami własnymi. Pro w tym samym teście wypadł GORZEJ -
 * dorabiał własne wstępy i dzielił tekst na mówców, a przy dyktowaniu liczy się
 * wierność, nie interpretacja.
 *
 * FORMAT: przeglądarka nagrywa audio/webm z kodekiem opus i tak to leci dalej -
 * Gemini przyjmuje ten kontener wprost (sprawdzone), więc nie ma konwersji ani ffmpeg
 * (którego w kontenerze i tak nie ma). Audio idzie base64 w JSON, nie multipart, bo
 * `upload_max_filesize` to 2 MB, a `post_max_size` 8 MB.
 *
 * JAKOŚĆ: dwie rzeczy robią różnicę i obie są tutaj.
 *   1. Twardy prompt - bez niego model dopisał do transkrypcji słowo "Pozdrawiamy",
 *      którego w nagraniu nie było.
 *   2. Słownik nazw własnych z Biblii profilu - inaczej "Mailchimp" wychodzi jako
 *      "Cyber folks", a nazwa oferty kursanta jako przypadkowe słowa.
 */

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Frame-Options: DENY');

require_once __DIR__ . '/cf-jobs.php';
require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
require_once __DIR__ . '/biblia-context.php';
cf_require_tool_access();

/**
 * Ile audio przyjmujemy. 4 MB opusa to ok. 20 minut mówienia - dwa razy więcej, niż
 * pozwala nagrać interfejs, więc z zapasem.
 *
 * Dlaczego nie więcej: audio jedzie base64, a to puchnie o jedną trzecią. Przy
 * `post_max_size` 8 MB nagranie ważące 6 MB dałoby 8 MB ładunku i PHP odrzuciłby
 * całe żądanie ZANIM ten plik w ogóle się uruchomi - kursant zobaczyłby wtedy nie
 * nasz komunikat, tylko pustkę.
 */
const CF_GL_MAX_BAJTOW = 4 * 1024 * 1024;

/** Kontenery, które Gemini rozumie. webm jest pierwszy, bo to daje przeglądarka. */
const CF_GL_MIME = ['audio/webm', 'audio/ogg', 'audio/mp4', 'audio/mpeg', 'audio/mp3', 'audio/wav'];

/**
 * Nazwy własne, na których model się potyka. Stałe pojęcia narzędzia plus to, co
 * kursant wpisał u siebie: nisza, oferta, marka, filary. Im lepiej wypełniona Biblia,
 * tym lepiej rozpoznane branżowe słowa.
 */
function cf_gl_slownik(array $b): string
{
    $stale = ['Content Forge', 'Biblia Personal Brandu', 'Inkubator Agencji', 'Reel', 'hook',
              'awatar klienta', 'nisza', 'mikronisza', 'Meta Ads', 'lejek', 'mastermind', 'storytelling'];
    $wlasne = [];
    foreach (['name', 's8_nazwa', 's1_kto', 's1_co', 's2_mechanizm', 's8_mechanizm'] as $pole) {
        $v = trim((string) ($b[$pole] ?? ''));
        if ($v !== '' && mb_strlen($v) <= 120) $wlasne[] = $v;
    }
    for ($i = 1; $i <= 7; $i++) {
        $n = trim((string) ($b["s3_f{$i}_nazwa"] ?? ''));
        if ($n !== '') $wlasne[] = $n;
    }
    $lista = array_slice(array_unique(array_merge($stale, $wlasne)), 0, 40);
    return implode(', ', array_map(static fn($s) => str_replace(['—', '–'], '-', $s), $lista));
}

function cf_gl_prompt(string $slownik): string
{
    return "Jesteś maszyną do transkrypcji polskiej mowy. Twoje jedyne zadanie: zapisać słowo w słowo to, co słychać.\n\n"
         . "ZASADY BEZWZGLĘDNE:\n"
         . "- Zwracasz WYŁĄCZNIE transkrypcję. Żadnego wstępu, komentarza, nagłówka ani podsumowania.\n"
         . "- NIE dodajesz ani jednego słowa, którego nie ma w nagraniu. Fragment niewyraźny zapisz jako [niewyraźne].\n"
         . "- NIE rozpoznajesz mówców i NIE dzielisz tekstu na role.\n"
         . "- Przepisujesz nagranie DO SAMEGO KOŃCA.\n"
         . "- Dodajesz interpunkcję i wielkie litery, żeby tekst dało się czytać.\n"
         . "- Usuwasz tylko zająknięcia i przypadkowe powtórzenia jednego słowa.\n"
         . "- Zostawiasz język potoczny i wulgaryzmy dosłownie - to czyjaś wypowiedź, nie wygładzasz jej.\n"
         . "- Jeśli w nagraniu nie ma mowy, zwróć pusty tekst.\n\n"
         . "NAZWY WŁASNE, które mogą paść - pisz je dokładnie tak:\n" . $slownik;
}

try {
    $wejscie = (string) file_get_contents('php://input');
    /* Gdy ladunek przekroczy post_max_size, PHP oddaje pusty strumien mimo niezerowego
       Content-Length. Bez tego warunku kursant dostalby mylace "Brak nagrania". */
    if ($wejscie === '' && (int) ($_SERVER['CONTENT_LENGTH'] ?? 0) > 0) {
        http_response_code(413);
        echo json_encode(['ok' => false, 'error' => 'Nagranie za długie - podziel je na krótsze kawałki.'], JSON_UNESCAPED_UNICODE); exit;
    }
    $payload = json_decode($wejscie, true) ?: [];
    $b64  = (string) ($payload['audio'] ?? '');
    $mime = strtolower(trim((string) ($payload['mime'] ?? 'audio/webm')));
    $mime = explode(';', $mime)[0];

    if ($b64 === '') { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Brak nagrania.']); exit; }
    if (!in_array($mime, CF_GL_MIME, true)) {
        http_response_code(400);
        echo json_encode(['ok' => false, 'error' => 'Nieobsługiwany format nagrania.'], JSON_UNESCAPED_UNICODE); exit;
    }
    if (strlen($b64) > (int) (CF_GL_MAX_BAJTOW * 1.4)) {
        http_response_code(413);
        echo json_encode(['ok' => false, 'error' => 'Nagranie za długie - podziel je na krótsze kawałki.'], JSON_UNESCAPED_UNICODE); exit;
    }
    $audio = base64_decode($b64, true);
    if ($audio === false || $audio === '') { http_response_code(400); echo json_encode(['ok' => false, 'error' => 'Nagranie jest uszkodzone.'], JSON_UNESCAPED_UNICODE); exit; }
    if (strlen($audio) > CF_GL_MAX_BAJTOW) {
        http_response_code(413);
        echo json_encode(['ok' => false, 'error' => 'Nagranie za długie - podziel je na krótsze kawałki.'], JSON_UNESCAPED_UNICODE); exit;
    }

    $config = require dirname(__DIR__) . '/../_private/gemini-config.php';
    $biblia = [];
    try { $biblia = cf_biblia_surowa(); } catch (Throwable $e) {}

    $body = [
        'system_instruction' => ['parts' => [['text' => cf_gl_prompt(cf_gl_slownik($biblia))]]],
        'contents' => [[
            'role'  => 'user',
            'parts' => [
                // $b64 juz jest tym, czego chce API - ponowne kodowanie tylko dublowaloby 4 MB w pamieci.
                ['inline_data' => ['mime_type' => $mime, 'data' => $b64]],
                ['text' => 'Przepisz całe nagranie, od pierwszego do ostatniego słowa.'],
            ],
        ]],
        // temperatura 0 - transkrypcja ma byc powtarzalna, nie tworcza.
        // thinkingBudget 0 - myslenie tylko wydluza czekanie, tu nie ma czego rozwazac.
        'generationConfig' => ['temperature' => 0.0, 'maxOutputTokens' => 8192, 'thinkingConfig' => ['thinkingBudget' => 0]],
    ];

    $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=' . $config['api_key']);
    curl_setopt_array($ch, [
        CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode($body),
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 180,
    ]);
    $raw = curl_exec($ch); $kod = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);

    if ($err) { http_response_code(502); echo json_encode(['ok' => false, 'error' => 'Nie udało się połączyć z AI. Spróbuj jeszcze raz.'], JSON_UNESCAPED_UNICODE); exit; }
    if ($kod !== 200) { http_response_code(502); echo json_encode(['ok' => false, 'error' => 'AI nie odpowiedziało (HTTP ' . $kod . '). Spróbuj jeszcze raz.'], JSON_UNESCAPED_UNICODE); exit; }

    $j = json_decode((string) $raw, true);
    $tekst = trim((string) ($j['candidates'][0]['content']['parts'][0]['text'] ?? ''));
    cf_zapisz_uzycie(
        'glosowka', 'transkrypcja',
        (int) ($j['usageMetadata']['promptTokenCount'] ?? 0),
        (int) ($j['usageMetadata']['candidatesTokenCount'] ?? 0),
        (string) ($j['candidates'][0]['finishReason'] ?? 'STOP'),
        'gemini-flash-latest',
        ['th' => (int) ($j['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($j['modelVersion'] ?? '')]
    );

    if ($tekst === '') { echo json_encode(['ok' => false, 'error' => 'Nie usłyszałem mowy w tym nagraniu.'], JSON_UNESCAPED_UNICODE); exit; }
    echo json_encode(['ok' => true, 'tekst' => $tekst], JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Nie udało się przepisać nagrania.'], JSON_UNESCAPED_UNICODE);
}
