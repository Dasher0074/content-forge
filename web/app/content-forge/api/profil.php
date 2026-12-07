<?php
declare(strict_types=1);

/**
 * Tryb "Profil" - audyt profilu na Instagramie pod oferte, z Biblii i zrzutu profilu.
 * POST multipart: zrzut (opcjonalny, png/jpg/webp do 2 MB) + pola: bio, nazwa, link
 * Zwraca JSON: pierwszeWrazenie, sekcje[] (obszar, ocena 1-5, komentarz, poprawka),
 * bioWersje[3], nazwaProfilu, przypiete[3], podsumowanie.
 */

error_reporting(E_ERROR | E_PARSE);
ini_set('display_errors', '0');

require_once __DIR__ . '/cf-jobs.php';
if (PHP_SAPI === 'cli') {
    $k = array_search('--job', $GLOBALS['argv'] ?? [], true);
    if ($k !== false && isset($GLOBALS['argv'][$k + 1])) cf_job_wykonaj_wspolne('pf', (string) $GLOBALS['argv'][$k + 1], 'cf_pf_generacja');
    return;
}

require_once __DIR__ . '/biblia-context.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { http_response_code(405); echo json_encode(['ok' => false, 'error' => 'POST only']); exit; }

require_once dirname(__FILE__) . '/../../wp-load.php';
require_once __DIR__ . '/usage-logger.php';
cf_require_tool_access();

try {
    // Status jest wysylany jako JSON (cfCzekajNaJob), reszta akcji jako multipart.
    $cfJson = json_decode((string) file_get_contents('php://input'), true) ?: [];
    if (($cfJson['action'] ?? '') === 'status') { cf_job_status('pf', $cfJson, 'profil'); }
    $akcja = (string) ($_POST['akcja'] ?? 'audyt');

    if ($akcja === 'wyroznienia' || $akcja === 'storyboard' || $akcja === 'plan_przypiete') {
        $biblia = cf_biblia_context();
        $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
        if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji AI.', 500);
        $config = require $configPath;

        if ($akcja === 'wyroznienia') {
            $audytSkrot = mb_substr(trim((string) ($_POST['audyt'] ?? '')), 0, 1500);
            $systemW = <<<TXT
Projektujesz zestaw WYROZNIONYCH RELACJI (highlights) na profilu Instagram - dla tworcy,
ktorego Biblie dostajesz. Wyroznione to polki nad siatka: obca osoba po bio wchodzi wlasnie tu.
ZASADY:
- 4 do 5 wyroznien, ani mniej, ani wiecej. Kazde ma JEDNA robote w drodze od poznania do oferty.
- Obowiazkowy szkielet zestawu: (1) START / zacznij tu - dokad kierowac nowa osobe,
  (2) cos, co pokazuje KIM jestes (kulisy, historia), (3) cos, co pokazuje, ze WIESZ, co robisz
  (proces, wiedza - nazwy bierz z filarow tworcy, jesli sa w Biblii), (4) DOWOD (opinie, wyniki,
  ekonomika klienta - bez zmyslonych liczb), (5) OFERTA / wspolpraca - jak zaczac.
  Jesli tworca ma mocny znak rozpoznawczy albo specyfike niszy - wolno zamienic jedno z 2-4.
- Nazwa wyroznienia: MAX 10 znakow (Instagram ucina dluzsze), jezyk klienta z Biblii, zero ogolnikow
  typu "Rozne". Wielkosc liter jak w zdaniu.
- okladkaTekst: 1-2 slowa albo symbol slowem opisany - to, co ma byc na kolku okladki,
  spojne z paleta i znakiem z Biblii (opisz tekstem, zadnych obrazkow).
- obietnica: jedno zdanie - co obca osoba dostaje, gdy kliknie. Konkret, nie hasla.
- kolejnosc: tak, jak maja stac na profilu, od lewej.
- Tryb MARKA: mowisz do osoby z problemem. Tryb AGENCJA: do wlasciciela firmy z niszy.
- Formy uniwersalne, tylko dywiz "-", zero nazwisk i zrodel zewnetrznych.
Zwroc WYLACZNIE JSON: {"wyroznienia":[{"nazwa":"...","okladkaTekst":"...","obietnica":"...","rola":"START|KIM JESTEM|WIEDZA|DOWÓD|OFERTA"}]}
TXT;
            $userW = "BIBLIA I KONTEKST:\n" . $biblia . ($audytSkrot !== '' ? "\n\nCO AUDYT POWIEDZIAL O OBECNYCH WYROZNIENIACH:\n" . $audytSkrot : '') . "\n\nZaprojektuj zestaw wyroznien. Odpowiedz wylacznie JSON.";
            $maxTok = 8192; $temp = 0.6;
        } elseif ($akcja === 'plan_przypiete') {
            // Plan trzech przypietych powstawal wylacznie w audycie, wiec po zmianie Biblii
            // nie dalo sie go odswiezyc bez wgrywania zrzutu od nowa (zgloszenie #109 i #117).
            // Ta galaz robi to samo, co audyt robil przy okazji - tyle ze na zadanie.
            $audytSkrot = mb_substr(trim((string) ($_POST['audyt'] ?? '')), 0, 1500);
            $systemW = <<<TXT
Projektujesz PLAN TRZECH PRZYPIETYCH POSTOW na profilu Instagram - dla tworcy, ktorego Biblie
dostajesz. Oddajesz szkielety (rola, temat, hook, cta), nie pelne teksty.
Po co w ogole przypiete: osoba, ktora trafia na profil, sprawdza go w 15 sekund - przypiete to
jedyne posty, o ktorych kolejnosci decyduje wlasciciel profilu.
- Post 1 - KTO: historia problem -> proces -> przelom. Odpowiada na pytanie "czy to jest w ogole
  do mnie?". Hak robi dwie rzeczy naraz: emocja + otwarte pytanie, ktore domyka sie w srodku
  (scena, cudze zdanie w cudzyslowie albo wynik wbrew oczekiwaniu - nigdy teza). Caly ciezar
  w PROCESIE, przelom = jedno zdanie wniosku. Wezwanie RELACYJNE ("Obserwuj, jesli...",
  "Napisz, jesli u Ciebie podobnie") - nie prosi o rozmowe. Historia z blizny, nie z otwartej rany.
- Post 2 - DOWOD: karuzela, jeden krok = jeden slajd. Ten sam proces co srodek posta 1, rozlozony
  na kroki: nazwa mechanizmu + co robi, dlaczego zwykla droga nie dziala (opis sytuacji, nie atak
  na konkurencje), kroki z uzasadnieniem PO CO, co z tego ma klient w JEGO walucie (pieniadze albo
  czas). Wezwanie UTRWALAJACE ("Zapisz sobie", "Wyslij komus, kto sie z tym mierzy").
- Post 3 - WEJSCIE: jedyny post, ktory prosi o ruch. Zdanie oferty jako naglowek, dla kogo to jest
  (kwalifikacja przez AMBICJE, nie przez wielkosc firmy), dla kogo NIE jest (JEDEN punkt), co sie
  dzieje po napisaniu (trzy kroki, zero tajemnicy), odwrocenie ryzyka jednym zdaniem. Wezwanie
  SPRZEDAZOWE Z OBIETNICA WARTOSCI - nazywa, co ta osoba dostanie za to, ze napisze. Bez ceny
  i bez linku do dokumentu oferty. Darmowka tylko z nazwa, zakresem i uzasadnieniem w kadrze
  klienta - nigdy "bo buduje portfolio".
CZERWONE LINIE (nadrzedne):
- Zero zmyslonych i nieweryfikowalnych liczb. Liczby bierze sie z ekonomiki KLIENTA (koszt pustego
  okienka, prowizja, rata) albo z wlasnej pracy (ile firm sprawdzonych, ile reklam przeanalizowanych).
- Jeden post = jedno wezwanie, zawsze po domknietej mysli. Hak mowi o KLIENCIE, nie o nadawcy.
- Temat i hook maja byc osadzone w TEJ Biblii - nisza, oferta, mechanizm, historia. Zero ogolnikow,
  ktore pasuja do kazdego konta.
- Tryb AGENCJA: adresatem wlasciciel firmy z niszy. Tryb MARKA: osoba z problemem.
- Formy uniwersalne, tylko dywiz "-", zero nazwisk i zrodel zewnetrznych.
Zwroc WYLACZNIE JSON:
{"przypiete":[
  {"rola":"KTO","temat":"konkretny temat posta (historia problem -> proces -> przelom)","hook":"pierwsze zdanie wg zasad haka","cta":"wezwanie relacyjne"},
  {"rola":"DOWÓD","temat":"karuzela: mechanizm w krokach","hook":"...","cta":"wezwanie utrwalajace"},
  {"rola":"WEJŚCIE","temat":"zdanie oferty + kwalifikacja","hook":"...","cta":"wezwanie sprzedazowe z obietnica wartosci"}
]}
TXT;
            $userW = "BIBLIA I KONTEKST:\n" . $biblia . ($audytSkrot !== '' ? "\n\nCO AUDYT POWIEDZIAL O OBECNYCH PRZYPIETYCH:\n" . $audytSkrot : '') . "\n\nUloz plan trzech przypietych. Odpowiedz wylacznie JSON.";
            $maxTok = 8192; $temp = 0.6;
        } else {
            $wyr = json_decode((string) ($_POST['wyroznienie'] ?? '{}'), true);
            if (!is_array($wyr) || empty($wyr['nazwa'])) throw new InvalidArgumentException('Brak wyróżnienia do rozpisania - najpierw wygeneruj zestaw.', 422);
            $wyrJson = json_encode($wyr, JSON_UNESCAPED_UNICODE);
            $systemW = <<<TXT
Jestes rezyserem storyboardow wyroznionych relacji (highlights) na Instagramie. Piszesz W IMIENIU
tworcy, ktorego Biblie dostajesz - relacje maja brzmiec jak jego zycie, nie jak marketing.
Dostajesz jedno wyroznienie (nazwa, rola, obietnica) i rozpisujesz je kadr po kadrze.

LUK WEDLUG ROLI WYROZNIENIA:
- START albo KIM JESTEM: historia z lukiem: Problem (moment ze stawka, zaczynasz W SRODKU zwrotu -
  nigdy od kontekstu ani przedstawiania sie) -> Poglebienie (koszt, jak bolalo naprawde) ->
  Zwrot i metoda (mechanizm tworcy w 1. osobie, ton "zrobione, nie zalecane") -> Payoff ->
  Most do widza ("jesli jestes w punkcie, w ktorym bylam...") -> CTA. 6-8 kadrow.
- WIEDZA: proces krokami - kazdy kadr to jeden krok mechanizmu z jednym zdaniem PO CO;
  otwarcie = obietnica efektu, zamkniecie = jeden nastepny krok. 5-7 kadrow.
- DOWOD: ekonomika klienta i wlasna praca - liczby z biznesu ODBIORCY (koszt pustego okienka,
  prowizja, stracone zapytania), nigdy wlasne wyniki bez pokrycia. 5-6 kadrow.
- OFERTA: zdanie oferty -> dla kogo (kwalifikacja przez ambicje) -> dla kogo NIE (jeden punkt) ->
  co sie dzieje po napisaniu (3 kroki) -> odwrocenie ryzyka -> jedno wezwanie z obietnica wartosci.
  5-6 kadrow. Bez ceny i linku do dokumentu oferty.

KAZDY KADR MA TRZY WARSTWY (osobne pola):
- naEkranie: napis na kadrze, MAX 15 slow (celuj w 5-10). To NIE streszczenie mowionego - osobna,
  pelnoprawna warstwa: emocja i stawka sceny jezykiem mowionym, 1. osoba, zero tonu "oto/poznaj/sprawdz".
- mowisz: maks. 2 krotkie zdania mowione do kamery, jezyk mowiony, 1. osoba. Kadr bez mowienia = pusty string.
- naNagraniu: co widac - ujecie, emocja, gest albo dowod-screenshot. Opis slowem, zadnych grafik.

TEST SERII (twarde): przeczytane po kolei SAME napisy naEkranie musza opowiadac cala relacje z lukiem.
Kazdy napis poza ostatnim konczy sie otwarta petla - niedokonczona mysl, kontrast - zeby palec sam
szedl dalej. Ostatni kadr domyka i niesie JEDYNE wezwanie.

FAKTY (twarde): budujesz wylacznie z Biblii tworcy. Zero zmyslonych liczb, nazw, miejsc, wynikow.
Brakuje danych do konkretu -> [nawias kwadratowy z instrukcja, co wstawic], nie wymyslaj.
WRAZLIWOSC (twarde): blizna, nie rana - opowiadasz z miejsca, gdzie sens juz jest wyciagniety;
obiektyw zostaje na tworcy - zero nazwisk i zali o osobach trzecich.
CTA (twarde): jeden, wynika z tresci. Zakaz jezyka ofertowo-rabatowego: rabat, promocja, znizka,
ostatnie miejsca, kup teraz, tylko dzis, oferta specjalna.
Tryb MARKA: mowisz do osoby z problemem. Tryb AGENCJA: do wlasciciela firmy z niszy.
Formy uniwersalne, tylko dywiz "-", zero nazwisk i zrodel zewnetrznych.

Zwroc WYLACZNIE JSON: {"kadry":[{"akt":"etykieta aktu (np. Problem, Zwrot, Krok 2, Most)","naEkranie":"...","mowisz":"...","naNagraniu":"..."}]}
TXT;
            $userW = "BIBLIA I KONTEKST:\n" . $biblia . "\n\nWYROZNIENIE DO ROZPISANIA:\n" . $wyrJson . "\n\nRozpisz storyboard. Odpowiedz wylacznie JSON.";
            $maxTok = 8192; $temp = 0.7;
        }

        $job = ['akcja' => $akcja, 'system' => $systemW, 'parts' => [['text' => $userW]], 'temp' => $temp, 'maxTok' => $maxTok];
        if (cf_job_mozliwy()) cf_job_start('pf', $job, __FILE__);
        echo json_encode(cf_pf_generacja($job), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (false) { // (przeniesione do cf_pf_generacja)
        $json = [];
        $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if (function_exists('logToolUsage')) logToolUsage('profil', $akcja, (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), $json['candidates'][0]['finishReason'] ?? 'UNKNOWN', 'gemini-pro-latest', ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
        $clean = trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim((string) $text)));
        $d = json_decode($clean, true);
        if (!is_array($d) && preg_match('/\{[\s\S]*\}/u', $clean, $m)) $d = json_decode($m[0], true);
        $czw = static fn($t, $n = 400) => mb_substr(trim(str_replace(['—', '–'], '-', (string) $t)), 0, $n);

        if ($akcja === 'wyroznienia') {
            $out = [];
            foreach (array_slice(is_array($d['wyroznienia'] ?? null) ? $d['wyroznienia'] : [], 0, 6) as $x) {
                if (empty($x['nazwa'])) continue;
                $out[] = ['nazwa' => $czw($x['nazwa'], 24), 'okladkaTekst' => $czw($x['okladkaTekst'] ?? '', 40),
                          'obietnica' => $czw($x['obietnica'] ?? '', 200), 'rola' => $czw($x['rola'] ?? '', 20)];
            }
            if (!$out) throw new RuntimeException('AI nie zwróciło wyróżnień w oczekiwanym kształcie. Spróbuj ponownie.', 502);
            echo json_encode(['ok' => true, 'wyroznienia' => $out], JSON_UNESCAPED_UNICODE);
        } else {
            $kadry = [];
            foreach (array_slice(is_array($d['kadry'] ?? null) ? $d['kadry'] : [], 0, 8) as $x) {
                $kadry[] = ['akt' => $czw($x['akt'] ?? '', 30), 'naEkranie' => $czw($x['naEkranie'] ?? '', 140),
                            'mowisz' => $czw($x['mowisz'] ?? '', 340), 'naNagraniu' => $czw($x['naNagraniu'] ?? '', 320)];
            }
            if (!$kadry) throw new RuntimeException('AI nie zwróciło kadrów w oczekiwanym kształcie. Spróbuj ponownie.', 502);
            echo json_encode(['ok' => true, 'kadry' => $kadry], JSON_UNESCAPED_UNICODE);
        }
        exit;
    }

    if ($akcja === 'przypiete') {
        // Drugi krok: z planu audytu piszemy PELNE teksty trzech przypietych wg kanonu narzedzia.
        $plan = json_decode((string) ($_POST['plan'] ?? '[]'), true);
        if (!is_array($plan) || !$plan) throw new InvalidArgumentException('Najpierw zrób audyt - pełne posty powstają z jego planu.', 422);
        $biblia = cf_biblia_context();
        $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
        if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji AI.', 500);
        $config = require $configPath;

        $systemP = <<<TXT
Piszesz PELNE teksty trzech przypietych postow na Instagram - po polsku, glosem tworcy z Biblii,
formy uniwersalne (zero form podwojnych typu "zrobilas/zrobiles"), tylko dywiz "-", zero nazwisk
i zrodel zewnetrznych. Dostajesz Biblie tworcy i plan trzech postow z audytu (rola, temat, hook, cta) -
trzymaj sie planu, ale kazdy tekst budujesz co do joty wg szkieletow:

POST 1 - KTO (historia problem -> proces -> przelom):
- Hak robi dwie rzeczy naraz: emocja + otwarte pytanie, ktore domyka sie dopiero w srodku. Scena,
  cudze zdanie w cudzyslowie albo wynik wbrew oczekiwaniu - nigdy teza.
- Problem: konkretna scena, konkretna godzina, konkretne miejsce.
- PROCES: najdluzsza czesc posta - kroki, decyzje, slepe uliczki. To mechanizm z Biblii opowiedziany
  jako przezycie, nie wykład.
- Przelom: jedno zdanie wniosku, nie akapit.
- Podpis: zdanie oferty z Biblii jako podpis pod historia, nie ogloszenie.
- Wezwanie RELACYJNE z planu.
Wariant pierwszego aktu dobierz z Biblii: A historia z zycia (jest doswiadczenie z ta nisza),
B historia przekonania ("kiedys wydawalo mi sie... dzis wiem..."), C z pozycji klienta (scena,
w ktorej to autor placi). Z blizny, nie z otwartej rany; kamera na wlasnej przemianie, nie na cudzej winie.

POST 2 - DOWOD (karuzela, jeden krok = jeden slajd) - zwroc SLAJDY osobno i OPIS osobno:
- Slajd 1: nazwa mechanizmu + co robi, jedno zdanie.
- Slajd 2: dlaczego zwykla droga nie dziala - opis sytuacji, nie atak na konkurencje.
- Slajdy 3-5: kroki mechanizmu; pod kazdym jedno zdanie PO CO / jaki bol gasi. Krok bez uzasadnienia to instrukcja, nie dowod.
- Przedostatni slajd: co z tego ma klient w JEGO walucie - pieniadze albo czas.
- Ostatni slajd: wezwanie UTRWALAJACE z planu.
- OPIS pod karuzela: tam ida liczby z ekonomiki klienta, nie na slajdy.

POST 3 - WEJSCIE (jedyny post, ktory prosi o ruch):
- Naglowek = zdanie oferty z Biblii, na gorze.
- Dla kogo to jest: 2-3 zdania, kwalifikacja przez AMBICJE - obejmij i osobe z pustym grafikiem, i te z kompletem.
- Dla kogo to NIE jest: JEDEN punkt.
- Co sie dzieje po napisaniu: trzy kroki, zero tajemnicy. Darmowka tylko z nazwa, zakresem
  i uzasadnieniem w kadrze klienta - nigdy "bo buduje portfolio".
- Odwrocenie ryzyka: jedno zdanie, z gwarancji w Biblii, jesli jest.
- JEDNO wezwanie z obietnica wartosci - nazwij, co ta osoba dostanie za to, ze napisze.
- Bez ceny i bez linku do dokumentu oferty.

CZERWONE LINIE (nadrzedne):
- Zero zmyslonych liczb i zero wlasnych wynikow autora. Liczby tylko z ekonomiki klienta (cenniki,
  prowizje, koszt pustego okienka) albo z wlasnej pracy (ile firm sprawdzonych, ile reklam przeanalizowanych).
- Jesli w Biblii nie ma danych do konkretnej liczby - wstaw [nawias kwadratowy z instrukcja, co wpisac], nie wymyslaj.
- Jeden post = jedno wezwanie, zawsze po domknietej mysli. Hak mowi o kliencie, nie o nadawcy.
- Tryb MARKA: adresatem osoba z problemem. Tryb AGENCJA: wlasciciel firmy z niszy - mow o jego biznesie i jego kliencie.

Zwroc WYLACZNIE JSON:
{"posty":[
  {"rola":"KTO","tresc":"pelny tekst posta, akapity oddzielone pustymi liniami"},
  {"rola":"DOWÓD","slajdy":["tekst slajdu 1","..."],"opis":"opis pod karuzele z liczbami ekonomiki klienta"},
  {"rola":"WEJŚCIE","tresc":"pelny tekst posta"}
]}
TXT;
        $userP = "BIBLIA I KONTEKST:\n" . $biblia . "\n\nPLAN TRZECH PRZYPIETYCH Z AUDYTU:\n" . json_encode($plan, JSON_UNESCAPED_UNICODE) . "\n\nNapisz pelne teksty. Odpowiedz wylacznie JSON.";

        $job = ['akcja' => 'przypiete', 'system' => $systemP, 'parts' => [['text' => $userP]], 'temp' => 0.7, 'maxTok' => 16384];
        if (cf_job_mozliwy()) cf_job_start('pf', $job, __FILE__);
        echo json_encode(cf_pf_generacja($job), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if (false) { // (przeniesione do cf_pf_generacja)
        $json = [];
        $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
        if (function_exists('logToolUsage')) logToolUsage('profil', 'przypiete', (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), $json['candidates'][0]['finishReason'] ?? 'UNKNOWN', 'gemini-pro-latest', ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
        $clean = trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim((string) $text)));
        $d = json_decode($clean, true);
        if (!is_array($d) && preg_match('/\{[\s\S]*\}/u', $clean, $m)) $d = json_decode($m[0], true);
        $czp = static fn($t, $n = 600) => mb_substr(trim(str_replace(['—', '–'], '-', (string) $t)), 0, $n);
        $posty = [];
        foreach (array_slice(is_array($d['posty'] ?? null) ? $d['posty'] : [], 0, 3) as $x) {
            $row = ['rola' => $czp($x['rola'] ?? '', 40)];
            if (!empty($x['slajdy']) && is_array($x['slajdy'])) {
                $row['slajdy'] = array_values(array_filter(array_slice(array_map(static fn($sl) => $czp($sl, 500), $x['slajdy']), 0, 8)));
                $row['opis'] = $czp($x['opis'] ?? '', 2200);
            } else {
                $row['tresc'] = $czp($x['tresc'] ?? '', 3800);
            }
            $posty[] = $row;
        }
        if (!$posty) throw new RuntimeException('AI nie zwróciło postów w oczekiwanym kształcie. Spróbuj ponownie.', 502);
        echo json_encode(['ok' => true, 'posty' => $posty], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $bio   = mb_substr(trim((string) ($_POST['bio'] ?? '')), 0, 1200);
    $nazwa = mb_substr(trim((string) ($_POST['nazwa'] ?? '')), 0, 120);
    $plik  = $_FILES['zrzut'] ?? null;
    $obraz = null; $mime = '';
    if ($plik && ($plik['error'] ?? 1) === UPLOAD_ERR_OK) {
        if (($plik['size'] ?? 0) > 2 * 1024 * 1024) throw new InvalidArgumentException('Zrzut jest za duży (limit 2 MB).', 413);
        $mime = mime_content_type((string) $plik['tmp_name']);
        if (!in_array($mime, ['image/png', 'image/jpeg', 'image/webp'], true)) throw new InvalidArgumentException('Obsługiwane formaty zrzutu: PNG, JPG, WEBP.', 400);
        $obraz = base64_encode((string) file_get_contents((string) $plik['tmp_name']));
    }
    if (!$obraz && $bio === '') throw new InvalidArgumentException('Wgraj zrzut profilu albo wklej bio - bez tego nie ma czego audytować.', 422);

    $biblia = cf_biblia_context();
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji AI.', 500);
    $config = require $configPath;

    $system = <<<TXT
Jestes audytorem profili na Instagramie dla tworcow marek osobistych i wlascicieli niszowych agencji.
Zasada nadrzedna: profil to nie wizytowka, tylko ZWIASTUN - obca osoba w 5 sekund ma wiedziec,
czyj to profil, jaki problem rozwiazuje i co ma zrobic dalej. Nisza mowi KOMU, oferta CO, mechanizm JAK.

Dostajesz BIBLIE tworcy (nisza, oferta w jednym zdaniu, mechanizm, awatar, cel cyklu, tryb profilu)
oraz zrzut profilu i/lub wklejone bio. Audytujesz POD TE dane - nie ogolnie.

ZASADY:
- Tryb AGENCJA: profil ma mowic do wlasciciela firmy z niszy jego jezykiem. Tryb MARKA: do osoby z problemem.
FRAMEWORK BIO - 4 LINIE (obowiazkowy szkielet kazdej wersji bio):
Bio ma jedno zadanie: wlasciwa osoba po przeczytaniu ma pomyslec "to konto jest dla mnie". Nic wiecej.
Bio odpowiada na 4 pytania: kim jestes, komu pomagasz, w czym i co zrobic dalej.
- Linia 1: KOMU + W CZYM pomagasz. Bolesnie jasno, z oferty w jednym zdaniu Biblii.
- Linia 2: WYNIK. Czego mozna sie spodziewac po obserwowaniu - powod, zeby zostac.
- Linia 3: DOWOD. Jeden powod do zaufania: wynik, doswiadczenie, wiarygodnosc - jedna linia. Jesli Biblia ma dowod pieniedzy albo wynikow, uzyj go.
- Linia 4: JEDEN NASTEPNY KROK. Nie piec opcji - jedna, ze strzalka (np. "↓ Zacznij od...").
Jasne bije sprytne. Zero pustych hasel ("dreamer", "coffee lover", "buduje fajne rzeczy"), zero wielu kierunkow naraz - to jest anty-wzorzec, ktory masz wylapywac i nazywac w komentarzu do bio.
- Nazwa profilu (pole name, nie handle) to pole wyszukiwania: imie + fraza, ktora wpisuje klient.
- Zdjecie profilowe ma byc rozpoznawalne - twarz, nie logo z daleka, nie krajobraz.
- Link w bio: jedno oczywiste miejsce docelowe, nie lista wszystkiego.
FRAMEWORK TRZECH PRZYPIETYCH (kanon narzedzia - uzywaj go i do oceny zastanych przypietych, i do propozycji):
Po co w ogole przypiete: osoba, ktora trafia na profil, sprawdza go w 15 sekund - przypiete to jedyne posty, o ktorych kolejnosci decyduje wlasciciel profilu.
- Post 1 - KTO: historia problem -> proces -> przelom. Odpowiada na pytanie "czy to jest w ogole do mnie?". Hak robi dwie rzeczy naraz: emocja + otwarte pytanie, ktore domyka sie w srodku (scena, cudze zdanie w cudzyslowie albo wynik wbrew oczekiwaniu - nigdy teza). Caly ciezar w PROCESIE (najdluzsza czesc), przelom = jedno zdanie wniosku, zdanie oferty jako podpis pod historia, nie ogloszenie. Wezwanie RELACYJNE ("Obserwuj, jesli...", "Napisz, jesli u Ciebie podobnie") - nie prosi o rozmowe. Historia z blizny, nie z otwartej rany; kamera na wlasnej przemianie, nie na cudzej winie.
- Post 2 - DOWOD: karuzela, jeden krok = jeden slajd. Ten sam proces co srodek posta 1, rozlozony na kroki: nazwa mechanizmu + co robi, dlaczego zwykla droga nie dziala (opis sytuacji, nie atak na konkurencje), kroki z uzasadnieniem PO CO (krok bez uzasadnienia to instrukcja, nie dowod), co z tego ma klient w JEGO walucie (pieniadze albo czas). Wezwanie UTRWALAJACE ("Zapisz sobie", "Wyslij komus, kto sie z tym mierzy") - ma zostac u tej osoby, nie prosi o rozmowe.
- Post 3 - WEJSCIE: jedyny post, ktory prosi o ruch. Zdanie oferty jako naglowek (na gorze), dla kogo to jest (kwalifikacja przez AMBICJE, nie przez wielkosc firmy), dla kogo NIE jest (JEDEN punkt - trzy brzmia jak lista zazalen), co sie dzieje po napisaniu (trzy kroki, zero tajemnicy), odwrocenie ryzyka jednym zdaniem. Wezwanie SPRZEDAZOWE Z OBIETNICA WARTOSCI - nazywa, co ta osoba dostanie za to, ze napisze; nie "napisz, chetnie porozmawiam". Bez ceny i bez linku do dokumentu oferty. Darmowka tylko z nazwa, zakresem i uzasadnieniem w kadrze klienta - nigdy "bo buduje portfolio".
CZERWONE LINIE (lamanie = niska ocena przypietych i wprost nazwane w komentarzu):
- Zero zmyslonych i nieweryfikowalnych liczb. Odbiorca porownuje skale deklaracji ze skala profilu - jedna nieweryfikowalna liczba kasuje zaufanie do calej reszty. Jesli na zrzucie widzisz wielka liczbe przy malym koncie - to jest problem numer jeden audytu.
- Liczby bierze sie z ekonomiki KLIENTA (koszt pustego okienka, prowizja, rata) albo z wlasnej pracy (ile firm sprawdzonych, ile reklam przeanalizowanych) - te mniejsze brzmia prawdziwie.
- Jeden post = jedno wezwanie, zawsze po domknietej mysli. Trzy wezwania w jednym poscie to zero wezwan.
- Hak mowi o KLIENCIE, nie o nadawcy.
W trybie MARKA te same trzy role i te same czerwone linie - zmienia sie tylko adresat (osoba z problemem zamiast wlasciciela firmy z niszy).
- Oceny 1-5 uczciwe: 5 = wzorowe, 3 = poprawne ale generyczne, 1 = szkodzi. Nie zaokraglaj w gore.
- Kazda poprawka ma byc GOTOWA do wklejenia, w jezyku tworcy z Biblii, formy uniwersalne, tylko dywiz "-",
  zero nazwisk i zrodel zewnetrznych, zero zargonu marketera.
- Jesli nie masz zrzutu - sekcje wizualne (zdjecie, wyroznienia, siatka) ocen jako null i napisz w komentarzu,
  ze potrzebny zrzut. NIE zgaduj, czego nie widzisz.

Zwroc WYLACZNIE JSON:
{
  "pierwszeWrazenie": "2-3 zdania: co obca osoba rozumie z tego profilu w 5 sekund - i czego nie rozumie",
  "sekcje": [
    {"obszar": "Zdjęcie profilowe", "ocena": 1-5 albo null, "dziala": "co w tym elemencie broni profil (jedno zdanie; pusty string, gdy nic)", "oslabia": "co go oslabia (jedno zdanie)", "poprawka": "konkretny ruch do wykonania", "propozycja": "gotowa wersja do wklejenia - TYLKO dla obszarow tekstowych (Nazwa, Bio); inaczej pusty string"},
    {"obszar": "Nazwa profilu", ...},
    {"obszar": "Bio", ...},
    {"obszar": "Wyróżnienia", ...},
    {"obszar": "Przypięte posty", ...},
    {"obszar": "Siatka - pierwsze 9", ...},
    {"obszar": "Link w bio", ...}
  ],
  "bioWersje": ["wersja 1 - akcent na wynik", "wersja 2 - akcent na bol niszy", "wersja 3 - z mechanizmem"; KAZDA wersja = dokladnie 4 KROTKIE linie frameworku oddzielone \n, CALA wersja max 150 znakow lacznie],
  "nazwaProfilu": "propozycja pola nazwy: Imie | fraza wyszukiwania",
  "przypiete": [
    {"rola": "KTO", "temat": "konkretny temat posta (historia problem -> proces -> przelom)", "hook": "pierwsze zdanie wg zasad haka", "cta": "wezwanie relacyjne"},
    {"rola": "DOWÓD", "temat": "karuzela: mechanizm w krokach", "hook": "...", "cta": "wezwanie utrwalajace"},
    {"rola": "WEJŚCIE", "temat": "zdanie oferty + kwalifikacja", "hook": "...", "cta": "wezwanie sprzedazowe z obietnica wartosci"}
  ],
  "podsumowanie": "jedno zdanie: najwazniejsza JEDNA zmiana na dzis"
}
Kazde bio: dokladnie 4 linie frameworku (komu+w czym / wynik / dowod / jeden krok), oddzielone \n.
TWARDY LIMIT INSTAGRAMA: cale bio (wszystkie 4 linie razem, ze spacjami i znakami nowej linii) ma MAX 150 ZNAKOW. Kazda linia to 20-40 znakow, telegraficznie.
Policz znaki przed oddaniem - bio powyzej 150 znakow nie da sie wkleic i jest bezuzyteczne. To samo dotyczy pola "propozycja" w sekcji Bio.
TXT;
    $parts = [['text' => $biblia]];
    if ($obraz) $parts[] = ['inlineData' => ['mimeType' => $mime, 'data' => $obraz]];
    $user = "AUDYT PROFILU.\n" . ($nazwa !== '' ? "Nazwa profilu: {$nazwa}\n" : '') . ($bio !== '' ? "BIO (wklejone przez twórcę):\n{$bio}\n" : '') . ($obraz ? "Zrzut profilu w załączniku - przeczytaj z niego zdjęcie, nazwę, bio, wyróżnienia, przypięte i siatkę.\n" : "Brak zrzutu - audytuj tylko tekst bio, sekcje wizualne oceń jako null.\n") . "Odpowiedz wyłącznie JSON.";
    $parts[] = ['text' => $user];

    $job = ['akcja' => 'audyt', 'system' => $system, 'parts' => $parts, 'temp' => 0.5, 'maxTok' => 16384];
    if (cf_job_mozliwy()) cf_job_start('pf', $job, __FILE__);
    echo json_encode(cf_pf_generacja($job), JSON_UNESCAPED_UNICODE);
    exit;

    if (false) { // (przeniesione do cf_pf_generacja)
    $json = [];
    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
    if (function_exists('logToolUsage')) logToolUsage('profil', 'audyt', (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), $json['candidates'][0]['finishReason'] ?? 'UNKNOWN', 'gemini-pro-latest', ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
    $clean = trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim((string) $text)));
    $d = json_decode($clean, true);
    if (!is_array($d) && preg_match('/\{[\s\S]*\}/u', $clean, $m)) $d = json_decode($m[0], true);
    if (!is_array($d) || empty($d['sekcje'])) throw new RuntimeException('AI nie zwróciło audytu w oczekiwanym kształcie. Spróbuj ponownie.', 502);
    $cz = static fn($t, $n = 600) => mb_substr(trim(str_replace(['—', '–'], '-', (string) $t)), 0, $n);
    $out = [
        'pierwszeWrazenie' => $cz($d['pierwszeWrazenie'] ?? ''),
        'sekcje' => array_slice(array_map(static function ($x) use ($cz) {
            return ['obszar' => $cz($x['obszar'] ?? '', 60), 'ocena' => is_numeric($x['ocena'] ?? null) ? max(1, min(5, (int) $x['ocena'])) : null,
                    'dziala' => $cz($x['dziala'] ?? '', 300), 'oslabia' => $cz($x['oslabia'] ?? $x['komentarz'] ?? '', 400),
                    'poprawka' => $cz($x['poprawka'] ?? '', 500), 'propozycja' => $cz($x['propozycja'] ?? '', 600)];
        }, is_array($d['sekcje']) ? $d['sekcje'] : []), 0, 8),
        'bioWersje' => array_slice(array_map(static fn($x) => $cz($x, 700), is_array($d['bioWersje'] ?? null) ? $d['bioWersje'] : []), 0, 3),
        'nazwaProfilu' => $cz($d['nazwaProfilu'] ?? '', 140),
        'przypiete' => array_slice(array_map(static function ($x) use ($cz) {
            return ['rola' => $cz($x['rola'] ?? '', 40), 'temat' => $cz($x['temat'] ?? '', 200), 'hook' => $cz($x['hook'] ?? '', 250), 'cta' => $cz($x['cta'] ?? '', 160)];
        }, is_array($d['przypiete'] ?? null) ? $d['przypiete'] : []), 0, 3),
        'podsumowanie' => $cz($d['podsumowanie'] ?? '', 300),
    ];
    echo json_encode(['ok' => true, 'audyt' => $out], JSON_UNESCAPED_UNICODE);
    }
} catch (Throwable $e) {
    $code = (int) $e->getCode();
    http_response_code($code >= 400 && $code < 600 ? $code : 500);
    echo json_encode(['ok' => false, 'error' => $e->getMessage()], JSON_UNESCAPED_UNICODE);
}


/** Jedno zrodlo wywolania Gemini dla wszystkich akcji Profilu (web fallback + worker). */
function cf_pf_generacja(array $job): array
{
    $configPath = dirname(__DIR__) . '/../_private/gemini-config.php';
    if (!file_exists($configPath)) throw new RuntimeException('Brak konfiguracji AI.', 500);
    $config = require $configPath;
    $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/gemini-pro-latest:generateContent?key=' . $config['api_key']);
    curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode([
        'system_instruction' => ['parts' => [['text' => (string) $job['system']]]],
        'contents' => [['role' => 'user', 'parts' => (array) $job['parts']]],
        'generationConfig' => ['temperature' => (float) $job['temp'], 'maxOutputTokens' => (int) $job['maxTok'], 'responseMimeType' => 'application/json'],
    ]), CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => (PHP_SAPI === 'cli' ? 200 : 90)]);
    $raw = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); $err = curl_error($ch); curl_close($ch);
    if ($err) throw new RuntimeException("Błąd połączenia z AI: {$err}", 502);
    if ($code !== 200) throw new RuntimeException("AI zwróciło błąd (HTTP {$code}). Spróbuj ponownie.", 502);
    $json = json_decode((string) $raw, true);
    $text = $json['candidates'][0]['content']['parts'][0]['text'] ?? '';
    $akcja = (string) $job['akcja'];
    $in = (int) ($json['usageMetadata']['promptTokenCount'] ?? 0); $out = (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0);
    $fin = (string) ($json['candidates'][0]['finishReason'] ?? 'STOP');
    cf_zapisz_uzycie('profil', $akcja, $in, $out, $fin, 'gemini-pro-latest', ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
    $clean = trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim((string) $text)));
    $d = json_decode($clean, true);
    if (!is_array($d) && preg_match('/\{[\s\S]*\}/u', $clean, $m)) $d = json_decode($m[0], true);
    $cz = static fn($t, $n = 600) => mb_substr(trim(str_replace(['—', '–'], '-', (string) $t)), 0, $n);

    if ($akcja === 'wyroznienia') {
        $outW = [];
        foreach (array_slice(is_array($d['wyroznienia'] ?? null) ? $d['wyroznienia'] : [], 0, 6) as $x) {
            if (empty($x['nazwa'])) continue;
            $outW[] = ['nazwa' => $cz($x['nazwa'], 24), 'okladkaTekst' => $cz($x['okladkaTekst'] ?? '', 40), 'obietnica' => $cz($x['obietnica'] ?? '', 200), 'rola' => $cz($x['rola'] ?? '', 20)];
        }
        if (!$outW) throw new RuntimeException('AI nie zwróciło wyróżnień w oczekiwanym kształcie. Spróbuj ponownie.', 502);
        return ['ok' => true, 'wyroznienia' => $outW];
    }
    if ($akcja === 'storyboard') {
        $kadry = [];
        foreach (array_slice(is_array($d['kadry'] ?? null) ? $d['kadry'] : [], 0, 8) as $x) {
            $kadry[] = ['akt' => $cz($x['akt'] ?? '', 30), 'naEkranie' => $cz($x['naEkranie'] ?? '', 140), 'mowisz' => $cz($x['mowisz'] ?? '', 340), 'naNagraniu' => $cz($x['naNagraniu'] ?? '', 320)];
        }
        if (!$kadry) throw new RuntimeException('AI nie zwróciło kadrów w oczekiwanym kształcie. Spróbuj ponownie.', 502);
        return ['ok' => true, 'kadry' => $kadry];
    }
    if ($akcja === 'plan_przypiete') {
        $planOut = [];
        foreach (array_slice(is_array($d['przypiete'] ?? null) ? $d['przypiete'] : [], 0, 3) as $x) {
            if (empty($x['temat'])) continue;
            $planOut[] = ['rola' => $cz($x['rola'] ?? '', 40), 'temat' => $cz($x['temat'] ?? '', 200),
                          'hook' => $cz($x['hook'] ?? '', 250), 'cta' => $cz($x['cta'] ?? '', 160)];
        }
        if (!$planOut) throw new RuntimeException('AI nie zwróciło planu przypiętych w oczekiwanym kształcie. Spróbuj ponownie.', 502);
        return ['ok' => true, 'przypiete' => $planOut];
    }
    if ($akcja === 'przypiete') {
        $posty = [];
        foreach (array_slice(is_array($d['posty'] ?? null) ? $d['posty'] : [], 0, 3) as $x) {
            $row = ['rola' => $cz($x['rola'] ?? '', 40)];
            if (!empty($x['slajdy']) && is_array($x['slajdy'])) {
                $row['slajdy'] = array_values(array_filter(array_slice(array_map(static fn($sl) => $cz($sl, 500), $x['slajdy']), 0, 8)));
                $row['opis'] = $cz($x['opis'] ?? '', 2200);
            } else { $row['tresc'] = $cz($x['tresc'] ?? '', 3800); }
            $posty[] = $row;
        }
        if (!$posty) throw new RuntimeException('AI nie zwróciło postów w oczekiwanym kształcie. Spróbuj ponownie.', 502);
        return ['ok' => true, 'posty' => $posty];
    }
    // audyt
    if (!is_array($d) || empty($d['sekcje'])) throw new RuntimeException('AI nie zwróciło audytu w oczekiwanym kształcie. Spróbuj ponownie.', 502);
    $outA = [
        'pierwszeWrazenie' => $cz($d['pierwszeWrazenie'] ?? ''),
        'sekcje' => array_slice(array_map(static function ($x) use ($cz) {
            return ['obszar' => $cz($x['obszar'] ?? '', 60), 'ocena' => is_numeric($x['ocena'] ?? null) ? max(1, min(5, (int) $x['ocena'])) : null,
                    'dziala' => $cz($x['dziala'] ?? '', 300), 'oslabia' => $cz($x['oslabia'] ?? $x['komentarz'] ?? '', 400),
                    'poprawka' => $cz($x['poprawka'] ?? '', 500), 'propozycja' => $cz($x['propozycja'] ?? '', 600)];
        }, is_array($d['sekcje']) ? $d['sekcje'] : []), 0, 8),
        'bioWersje' => array_slice(array_map(static fn($x) => $cz($x, 700), is_array($d['bioWersje'] ?? null) ? $d['bioWersje'] : []), 0, 3),
        'nazwaProfilu' => $cz($d['nazwaProfilu'] ?? '', 140),
        'przypiete' => array_slice(array_map(static function ($x) use ($cz) {
            return ['rola' => $cz($x['rola'] ?? '', 40), 'temat' => $cz($x['temat'] ?? '', 200), 'hook' => $cz($x['hook'] ?? '', 250), 'cta' => $cz($x['cta'] ?? '', 160)];
        }, is_array($d['przypiete'] ?? null) ? $d['przypiete'] : []), 0, 3),
        'podsumowanie' => $cz($d['podsumowanie'] ?? '', 300),
    ];
    $outA['bioWersje'] = profil_bio_limit($config, $outA['bioWersje']);
    return ['ok' => true, 'audyt' => $outA];
}

/**
 * Instagram tnie bio na 150 znakach. Do 07.09.2026 prompt mowil "150 znakow NA LINIE", wiec zadna z trzech
 * wersji sie nie miescila (zgloszenie #107). Prompt jest juz poprawiony, ale model liczy znaki niepewnie -
 * jesli ktoras wersja przekracza limit, jedno krotkie wywolanie skraca tylko te za dlugie. Cicho: gdy sie nie uda,
 * wracaja oryginaly, a front pokazuje licznik i ostrzezenie.
 */
function profil_bio_limit(array $config, array $wersje): array
{
    $zaDlugie = array_filter($wersje, static fn($w) => mb_strlen((string) $w) > 150);
    if (!$zaDlugie) return $wersje;
    try {
        $system = "Skracasz bio na Instagram. Kazde bio musi miec MAX 150 znakow lacznie (ze spacjami i znakami nowej linii) i zachowac 4 linie frameworku: komu+w czym / wynik / dowod / jeden krok. Tnij slowa, nie sens. Formy uniwersalne, tylko dywiz \"-\", zero nowych faktow. Zwroc WYLACZNIE JSON: {\"bio\":[\"...\",\"...\"]} w tej samej kolejnosci.";
        $user = "Skroc kazde z tych bio do max 150 znakow:\n" . json_encode(array_values($zaDlugie), JSON_UNESCAPED_UNICODE);
        $ch = curl_init('https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent?key=' . $config['api_key']);
        curl_setopt_array($ch, [CURLOPT_POST => true, CURLOPT_POSTFIELDS => json_encode([
            'system_instruction' => ['parts' => [['text' => $system]]],
            'contents' => [['role' => 'user', 'parts' => [['text' => $user]]]],
            'generationConfig' => ['temperature' => 0.3, 'maxOutputTokens' => 2048, 'responseMimeType' => 'application/json', 'thinkingConfig' => ['thinkingBudget' => 0]],
        ]), CURLOPT_HTTPHEADER => ['Content-Type: application/json'], CURLOPT_RETURNTRANSFER => true, CURLOPT_TIMEOUT => 40]);
        $raw = curl_exec($ch); $code = curl_getinfo($ch, CURLINFO_HTTP_CODE); curl_close($ch);
        if ($code !== 200) return $wersje;
        $json = json_decode((string) $raw, true);
        cf_zapisz_uzycie('profil', 'bio_skrot', (int) ($json['usageMetadata']['promptTokenCount'] ?? 0), (int) ($json['usageMetadata']['candidatesTokenCount'] ?? 0), (string) ($json['candidates'][0]['finishReason'] ?? 'STOP'), 'gemini-flash-latest', ['th' => (int) ($json['usageMetadata']['thoughtsTokenCount'] ?? 0), 'mv' => (string) ($json['modelVersion'] ?? '')]);
        $d = json_decode(trim((string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', trim((string) ($json['candidates'][0]['content']['parts'][0]['text'] ?? '')))), true);
        $nowe = is_array($d['bio'] ?? null) ? array_values($d['bio']) : [];
        $i = 0;
        foreach ($zaDlugie as $k => $stare) {
            $n = trim(str_replace(['—', '–'], '-', (string) ($nowe[$i++] ?? '')));
            if ($n !== '' && mb_strlen($n) <= 150) $wersje[$k] = $n;
        }
    } catch (Throwable $e) { /* zostaja oryginaly */ }
    return $wersje;
}
