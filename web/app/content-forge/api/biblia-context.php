<?php
declare(strict_types=1);

/**
 * JEDNO zrodlo kontekstu marki dla wszystkich generatorow.
 *
 * Do tej pory kazdy z osmiu endpointow mial wlasna kopie loadBibliaProfile()
 * i kazda czytala inny podzbior pol - dwie czytaly pola, ktorych w Biblii
 * nie ma (Z-20). Ten plik czyta rekord `biblia` z user_tool_data i buduje
 * z niego pelny blok. Endpointy wolaja cf_biblia_context() i nic wiecej.
 *
 * Nazwy pol odpowiadaja identyfikatorom w kod/biblia-personal-brandu/index.php.
 */

function cf_biblia_surowa(): array
{
    return cf_rekord_narzedzia('biblia');
}

/**
 * Jezyk generowanych tresci - przypisany do PROFILU, nie do pojedynczej generacji.
 * Decyzja autorki z 03.09: profil (marka, agencja albo klient) ma jeden jezyk i wszystko,
 * co z niego wychodzi, jest w tym jezyku. Kto obsluguje dwa rynki, ma dwa profile.
 *
 * Biblia zostaje po polsku - kursant opisuje siebie tak, jak mysli. Tlumaczymy WYJSCIE,
 * nie wejscie. Pole `jezyk` siedzi w rekordzie `biblia`, obok `tryb`.
 */
function cf_jezyki(): array
{
    // `po` i `rynek` to gotowe formy odmienione - sklejanie koncowek dawalo "po niemieckiu".
    return [
        'pl' => ['nazwa' => 'polski',     'wlasna' => 'polski',  'etykieta' => 'PL', 'po' => 'po polsku',     'rynek' => 'polskiego'],
        'en' => ['nazwa' => 'angielski',  'wlasna' => 'English', 'etykieta' => 'EN', 'po' => 'po angielsku',  'rynek' => 'angielskojęzycznego'],
        'de' => ['nazwa' => 'niemiecki',  'wlasna' => 'Deutsch', 'etykieta' => 'DE', 'po' => 'po niemiecku',  'rynek' => 'niemieckojęzycznego'],
        'es' => ['nazwa' => 'hiszpański', 'wlasna' => 'Español', 'etykieta' => 'ES', 'po' => 'po hiszpańsku', 'rynek' => 'hiszpańskojęzycznego'],
    ];
}

/** Kod jezyka profilu. Brak pola (starsze Biblie) albo nieznana wartosc -> polski. */
function cf_jezyk_kod(array $r): string
{
    $k = isset($r['jezyk']) && is_string($r['jezyk']) ? strtolower(trim($r['jezyk'])) : '';
    return isset(cf_jezyki()[$k]) ? $k : 'pl';
}

/**
 * Instrukcja jezykowa do promptu. Dla polskiego pusta - nic nie dokladamy do kontekstu,
 * ktory i tak jest polski.
 *
 * Kluczowe: model ma PISAC w danym jezyku, nigdy TLUMACZYC z polskiego. Hook przelozony
 * doslownie brzmi jak tlumaczenie i nie zatrzymuje - a o zatrzymanie tu chodzi.
 */
function cf_instrukcja_jezyka(array $r): string
{
    $kod = cf_jezyk_kod($r);
    if ($kod === 'pl') return '';
    $j = cf_jezyki()[$kod];
    $regionalne = trim((string) ($r['jezyk_region'] ?? ''));

    $t = "JĘZYK TREŚCI: {$j['wlasna']} ({$j['nazwa']}). To reguła NADRZĘDNA - ważniejsza niż język, w którym dostajesz kontekst.\n"
       . "- Cały wynik pisz {$j['po']}: tematy, hooki, teksty na ekran, opisy, CTA, komentarze i oceny.\n"
       . "- PISZ w tym języku od zera, NIE tłumacz z polskiego. Tekst ma brzmieć jak napisany przez osobę, dla której to język ojczysty, a nie jak przekład.\n"
       . "- Idiomy, gry słów i chwyty językowe bierz z rynku {$j['rynek']}. Polski idiom przełożony dosłownie zabija hook.\n"
       . "- Biblia twórcy jest po polsku - to tylko kontekst. Rozumiesz go i piszesz {$j['po']}.\n"
       . "- Nazwy własne, marki i nazwy usług twórcy zostaw tak, jak je zapisał.";
    if ($regionalne !== '') {
        $t .= "\n- Odmiana regionalna i slang: " . mb_substr(str_replace(['—', '–'], '-', $regionalne), 0, 400)
            . ". Trzymaj się tego - do każdego regionu mówi się inaczej, nawet w tym samym języku.";
    }
    return $t;
}

/** Cel i cykl - osobny klucz `cel_cyklu`, edytowany w Content Forge (hub). */
function cf_cel_surowy(): array
{
    return cf_rekord_narzedzia('cel_cyklu');
}

function cf_rekord_narzedzia(string $tool): array
{
    require_once dirname(__DIR__) . '/../wp-load.php';
    if (!function_exists('is_user_logged_in') || !is_user_logged_in()) return [];
    $uid = (int) get_current_user_id();
    $pid = isset($_GET['pid']) ? max(0, (int) $_GET['pid']) : 0;
    $cfg = require dirname(__DIR__) . '/../db-config.php';
    $pdo = new PDO(
        'mysql:host=' . $cfg['host'] . ';dbname=' . $cfg['dbname'] . ';charset=' . $cfg['charset'],
        $cfg['user'], $cfg['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    $st = $pdo->prepare('SELECT data FROM user_tool_data WHERE wp_user_id = ? AND profile_id = ? AND tool_key = ? LIMIT 1');
    $st->execute([$uid, $pid, $tool]);
    $row = $st->fetchColumn();
    if (!$row) return [];
    $raw = json_decode((string) $row, true);
    return is_array($raw) ? $raw : [];
}


/** Cel konta i cykl (rekord `cel_cyklu` doklejony jako $r['_cel']). Zwraca [] gdy nie ustawiony. */
function cf_biblia_cel(array $r): array
{
    $c = isset($r['_cel']) && is_array($r['_cel']) ? $r['_cel'] : [];
    $cel = isset($c['cel']) && is_string($c['cel']) ? trim($c['cel']) : '';
    $opisy = [
        'wzrost'     => ['Wzrost',     'nowi obserwujący i zasięg z kont, które nie obserwują', 'Treści dla ludzi, którzy twórcy nie znają: szeroki kąt, historie zapraszające do środka, hooki ODWRÓCENIE i OD ŚRODKA, niewiele o ofercie.'],
        'rozgrzanie' => ['Rozgrzanie', 'odpowiedzi na story, wiadomości, zapisy',                'Treści dla obecnych odbiorców: proces, wyznania, punkty zwrotne, dowody. Zaufanie przed sprzedażą, CTA do rozmowy zamiast do zakupu.'],
        'lista'      => ['Lista',      'liczba zapisów i wiadomości',                              'Każda treść prowadzi do jednego kroku: zapis albo wiadomość. Jasna obietnica wyniku, jedno konkretne CTA.'],
        'launch'     => ['Launch',     'rozmowy sprzedażowe i sprzedaże',                          'Treści prowadzą do oferty z Biblii: obiekcje, transformacje klientów, dowody, CTA zakupowe po domkniętej historii.'],
    ];
    if (!isset($opisy[$cel])) return [];
    $cykl  = isset($c['cykl']) ? (int) $c['cykl'] : 0;
    $start = isset($c['start']) && is_string($c['start']) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $c['start']) ? $c['start'] : '';
    $dzien = $start ? (int) floor((strtotime('today') - strtotime($start)) / 86400) + 1 : 0;
    return [
        'cel' => $cel, 'nazwa' => $opisy[$cel][0], 'miernik' => $opisy[$cel][1], 'wskazowka' => $opisy[$cel][2],
        'cykl' => $cykl, 'start' => $start, 'dzien' => $dzien,
        'sukces' => isset($c['sukces']) && is_string($c['sukces']) ? trim($c['sukces']) : '',
    ];
}

function cf_biblia_zbuduj(array $r): string
{
    $g = static function (string $k, int $max = 0) use ($r): string {
        $v = isset($r[$k]) && is_string($r[$k]) ? trim($r[$k]) : '';
        $v = str_replace(['—', '–'], '-', $v);
        return $max > 0 ? mb_substr($v, 0, $max) : $v;
    };
    $p = [];

    // Jezyk idzie PIERWSZY - to reguła nadrzędna dla całego wyniku, a nie jedna z wielu.
    $jezykInstrukcja = cf_instrukcja_jezyka($r);
    if ($jezykInstrukcja !== '') $p[] = $jezykInstrukcja;

    if ($g('name')) $p[] = "TWÓRCA: " . $g('name');
    // Forma gramatyczna tworcy - nadrzedna regula dla wszystkich generatorow.
    // Brak pola (stare Biblie) -> podpowiedz po imieniu, ta sama logika co w UI Biblii.
    $forma = $g('forma');
    if ($forma === '' && $g('name') !== '') {
        if (preg_match('/studio|agencja|brand|team|lab|media|group|company/i', $g('name'))) $forma = 'neutralna';
        else {
            $im = mb_strtolower((string) explode(' ', trim($g('name')))[0]);
            $forma = (mb_substr($im, -1) === 'a' && !in_array($im, ['kuba', 'barnaba', 'kosma', 'bonawentura', 'sasza', 'ilja', 'nikita'], true)) ? 'zenska' : 'meska';
        }
    }
    $FORMY = [
        'zenska'    => "FORMA GRAMATYCZNA TWÓRCY: ŻEŃSKA. Każde zdanie w pierwszej osobie twórcy pisz formą żeńską (zrobiłam, nauczyłam się, przekonana). Do ODBIORCY zawsze formy uniwersalne - czas teraźniejszy albo bezosobowo, nigdy nie zgaduj płci odbiorcy.",
        'meska'     => "FORMA GRAMATYCZNA TWÓRCY: MĘSKA. Każde zdanie w pierwszej osobie twórcy pisz formą męską (zrobiłem, nauczyłem się, przekonany). Do ODBIORCY zawsze formy uniwersalne - czas teraźniejszy albo bezosobowo, nigdy nie zgaduj płci odbiorcy.",
        'neutralna' => "FORMA GRAMATYCZNA TWÓRCY: UNIWERSALNA (marka). Pierwsza osoba bez form rodzajowych: liczba mnoga (zrobiliśmy), czas teraźniejszy albo konstrukcje bezosobowe. Do ODBIORCY też formy uniwersalne.",
    ];
    /* Powyzsze formy sa pisane pod polska gramatyke ("zrobilam", "przekonany"). Przy obcym
       jezyku profilu ta instrukcja myli - angielski nie odmienia czasownika przez rodzaj,
       a hiszpanski i niemiecki robia to inaczej niz polski (cansada/cansado, Beraterin/Berater).
       Dlatego przy nie-polskim mowimy modelowi, KIM jest tworca, a nie jak ma odmieniac. */
    if (isset($FORMY[$forma])) {
        if (cf_jezyk_kod($r) === 'pl') {
            $p[] = $FORMY[$forma];
        } else {
            $kto = ['zenska' => 'kobietą', 'meska' => 'mężczyzną', 'neutralna' => 'marką (mówi w liczbie mnogiej)'][$forma] ?? '';
            if ($kto !== '') {
                $p[] = "TWÓRCA JEST {$kto}. Jeśli język treści rozróżnia rodzaj (końcówki przymiotników, nazwy zawodów), "
                     . "używaj form naturalnych dla tego rodzaju. Do ODBIORCY nigdy nie zgaduj płci - formy uniwersalne.";
            }
        }
    }
    $tryb = $g('tryb') === 'agencja' ? 'agencja' : 'marka';
    $p[] = $tryb === 'agencja'
        ? "TRYB PROFILU: AGENCJA NISZOWA. Odbiorcą jest WŁAŚCICIEL konkretnej firmy z niszy - człowiek ze swoim dniem, nie „segment B2B”. Twórca robi coś ZA jego firmę."
        : "TRYB PROFILU: MARKA OSOBISTA EKSPERTA. Odbiorcą jest konkretna osoba z własnym problemem (zdrowie, praca, pieniądze, życie). Twórca sprzedaje własną wiedzę, program albo opiekę.";

    $c = cf_biblia_cel($r);
    if ($c) {
        $faza = '';
        if ($c['cykl'] && $c['start']) {
            $faza = $c['dzien'] < 1 ? ", cykl startuje {$c['start']}" : ($c['dzien'] > $c['cykl'] ? ", cykl {$c['cykl']} dni minął - twórca podsumowuje" : ", dzień {$c['dzien']} z {$c['cykl']}");
        }
        $linia = "CEL KONTA NA TEN CYKL: " . mb_strtoupper($c['nazwa']) . " (miernik: {$c['miernik']}{$faza}). " . $c['wskazowka'];
        if ($c['sukces']) $linia .= " Sukces wg twórcy: " . mb_substr(str_replace(['—', '–'], '-', $c['sukces']), 0, 200);
        $p[] = $linia;
        $odb = isset($r['_cel']['odbiorcy']) && is_array($r['_cel']['odbiorcy']) ? $r['_cel']['odbiorcy'] : null;
        if ($odb) {
            $od = [];
            if (!empty($odb['wiek_dominujacy'])) $od[] = "dominujący wiek {$odb['wiek_dominujacy']}";
            if (isset($odb['plec']['kobiety']) && $odb['plec']['kobiety'] !== null) $od[] = "kobiety {$odb['plec']['kobiety']}%" . (isset($odb['plec']['mezczyzni']) && $odb['plec']['mezczyzni'] !== null ? ", mężczyźni {$odb['plec']['mezczyzni']}%" : '');
            if (!empty($odb['miasta'])) $od[] = "top miejsca: " . implode(', ', array_slice($odb['miasta'], 0, 3));
            if ($od) $p[] = "REALNI ODBIORCY NA INSTAGRAMIE (odczyt ze statystyk konta - pisz do tej grupy, dopasuj język i odniesienia do jej wieku i świata): " . implode('; ', $od) . ".";
        }
    }

    // KOLEJNOSC = WAGA. Rdzen (nisza, awatar, filary, oferta) najpierw, potem zasady trybu,
    // Historia (warstwa 2), na koncu poglebienia. Mapa w assets/js/biblia-rdzen.js.
    $nisza = $g('s1_iter3') ?: $g('s1_iter2') ?: $g('s1_iter1');
    if (!$nisza && ($g('s1_kto') || $g('s1_co'))) {
        $nisza = 'Pomagam ' . $g('s1_kto') . ' ' . $g('s1_co') . ($g('s1_dzieki') ? ' dzięki ' . $g('s1_dzieki') : ($g('s1_bez') ? ' bez ' . $g('s1_bez') : ''));
    }
    if ($nisza) $p[] = "OFERTA W JEDNYM ZDANIU: " . trim(str_replace(['„', '”', '"'], '', $nisza));
    $mech = $g('s2_mechanizm') ?: $g('s8_mechanizm');
    if ($mech) $p[] = "UNIKALNY MECHANIZM TWÓRCY (kręgosłup treści - każda treść prowadzi do niego, nazywaj go po imieniu): " . mb_substr($mech, 0, 600);
    if ($g('s1_odbiorcy'))      $p[] = "MIKRONISZA (kto + palący ból): " . $g('s1_odbiorcy', 500);
    if ($g('s1_problem'))       $p[] = "PROBLEM, KTÓRY ROZWIĄZUJE: " . $g('s1_problem', 400);
    if ($g('s1_dowod'))         $p[] = "DOWÓD, ŻE W NISZY SĄ PIENIĄDZE: " . $g('s1_dowod', 400);
    if ($g('s1_transformacja')) $p[] = "JEDNA USŁUGA I WYNIK: " . $g('s1_transformacja', 400);
    if ($g('s1_skad'))          $p[] = "SKĄD PRZYCHODZI TWÓRCA (nie do skopiowania): " . $g('s1_skad', 400);
    // Avatar: aktywny typ + wszystkie wypelnione, z trzema poziomami bolu
    $pola = ['imie' => 'Imię', 'wiek' => 'Wiek i sytuacja', 'bol' => 'Główny ból', 'marzenie' => 'Marzenie', 'blokada' => 'Blokada', 'jezyk' => 'Język klienta (cytaty)', 'zlota' => 'Złota zasada (co naprawdę kupuje)'];
    $typy = ['f' => 'kobieta', 'm' => 'mężczyzna', 'u' => 'ogólny'];
    $aktywny = $g('s5_avatar_typ');
    $awatary = [];
    foreach ($typy as $typ => $et) {
        $lin = [];
        foreach ($pola as $k => $lbl) {
            $v = $g("s5_{$typ}_{$k}", 2000);
            if ($v === '' && $aktywny === $typ) $v = $g("s5_{$k}", 2000);
            if ($v !== '') $lin[] = "{$lbl}: {$v}";
        }
        for ($l = 1; $l <= 3; $l++) {
            $v = $g("s5_{$typ}_pain_l{$l}", 5000);
            if ($v === '' && $aktywny === $typ) $v = $g("s5_pain_l{$l}", 5000);
            if ($v !== '') $lin[] = "Ból poziom {$l}: {$v}";
        }
        if ($lin) $awatary[] = "Avatar ({$et}" . ($aktywny === $typ ? ', aktywny' : '') . "): " . implode("\n  ", $lin);
    }
    if (!$awatary) {
        $lin = [];
        foreach ($pola as $k => $lbl) { $v = $g("s5_{$k}", 2000); if ($v !== '') $lin[] = "{$lbl}: {$v}"; }
        for ($l = 1; $l <= 3; $l++) { $v = $g("s5_pain_l{$l}", 5000); if ($v !== '') $lin[] = "Ból poziom {$l}: {$v}"; }
        if (!$lin && $g('s5_bol')) $lin[] = "Ból: " . $g('s5_bol', 200);
        if ($lin) $awatary[] = "Avatar: " . implode("\n  ", $lin);
    }
    if ($awatary) $p[] = "AVATAR KLIENTA:\n" . implode("\n", $awatary);
    if ($g('s5_media'))  $p[] = "GDZIE BYWA AVATAR: " . $g('s5_media', 200);
    if ($g('s5_online')) $p[] = "JAK SZUKA ONLINE: " . $g('s5_online', 200);


    $filary = [];
    for ($i = 1; $i <= 7; $i++) {
        $n = $g("s3_f{$i}_nazwa");
        if ($n === '') continue;
        $pct = $g("s3_f{$i}_pct"); $t = $g("s3_f{$i}_tematy");
        $l = "Filar {$i}: {$n}" . ($pct ? " ({$pct}%)" : '');
        $meta = json_decode($g("s3_f{$i}_meta") ?: 'null', true);
        if (is_array($meta)) {
            $ml = array_filter([($meta['typ'] ?? '') !== '' ? 'typ: ' . $meta['typ'] : '', !empty($meta['obszar']) ? 'obszar życia: ' . implode(', ', (array) $meta['obszar']) : '', ($meta['format'] ?? '') !== '' ? 'format dominujący: ' . $meta['format'] : '']);
            if ($ml) $l .= "\n  " . implode(' · ', $ml);
        }
        if ($t) $l .= "\n  Tematy: " . mb_substr(str_replace("\n", ', ', $t), 0, 900);
        if (is_array($meta) && ($meta['poscig'] ?? '') !== '') $l .= "\n  Pościg (mechanizm w środku każdej treści z tego filaru): " . mb_substr((string) $meta['poscig'], 0, 300);
        $filary[] = $l;
    }
    if ($filary) $p[] = "FILARY CONTENTU:\n" . implode("\n", $filary);

    $of = [];
    foreach (['s8_nazwa' => 'Nazwa', 's8_typ' => 'Typ', 's8_dla_kogo' => 'Dla kogo', 's8_mechanizm' => 'Mechanizm',
              's8_przed' => 'Stan PRZED', 's8_po' => 'Stan PO', 's8_deliverables' => 'Co zawiera', 's8_cena' => 'Cena',
              's8_czas' => 'Czas trwania', 's8_obiekcja' => 'Główna obiekcja', 's8_cta' => 'CTA'] as $k => $lbl) {
        $v = $g($k, 250); if ($v !== '') $of[] = "{$lbl}: {$v}";
    }
    if ($of) $p[] = "OFERTA:\n- " . implode("\n- ", $of);

    $p[] = $tryb === 'agencja'
        ? "ZASADY TRYBU AGENCJA: (1) adresatem jest właściciel konkretnej firmy z niszy - człowiek, nie „SMB” ani „decydent”; (2) zaczynaj od sceny z JEGO dnia (telefon spod auta, pusty fotel, rata za sprzęt, obiad bez słuchawki) - tylko z danych Biblii; "
          . "(3) ból operacyjny łącz z tym, co zabiera mu jako człowiekowi: spokój, czas, obecność w domu, poczucie kontroli; (4) liczby tylko jego i tylko z Biblii (nie KPI, nie pipeline, nie ROI); "
          . "(5) nisza = branża + palący ból + jedna usługa, nigdy „usługi B2B”; (6) język jego branży (fotel, grafik, martwy sezon), nie marketera (ROAS, retargeting, lejek); test poczekalni; "
          . "(7) historia twórcy = moment, w którym zobaczył problem właściciela od środka, i WYNIK WŁAŚCICIELA - nie „jak zbudowałam agencję”; (8) treść prowadzi do rozmowy o jego firmie, nie do edukacji o AI; zakaz słów: decydent, enterprise, ROI, „Wasza firma”."
        : "ZASADY TRYBU MARKA OSOBISTA: (1) adresatem jest jedna osoba z osobistym problemem (badania, wstyd przy stole, trzecia dieta, pusty kalendarz) - nie „segment B2C”; (2) scena z jej dnia, nie z rynku; "
          . "(3) koszt pokazuj w życiu: relacje, energia, czas, pieniądze - bez udawania, że problem jest tylko emocją; (4) liczba, jeśli jest jej (kg, sen, przelew) - nie obowiązkowa; "
          . "(5) historia twórcy = „byłam tam, gdzie ty” - kamera na własnej przemianie; (6) hooki i posty cytują słowa klienta z Biblii, nie żargon eksperta; "
          . "(7) pewność = własna droga, nie „obsłużyliśmy 40 firm”; (8) CTA zaprasza do następnego realnego kroku; zakaz słów: konsument, lejek, świadomość marki.";

    if ($g('s2_misja'))   $p[] = "MISJA: " . $g('s2_misja', 400);
    $bs = [];
    foreach (['s2_przed' => 'Scena startowa (kotwica czasu)', 's2_bol' => 'Ból i jego koszt', 's2_emocje' => 'Co czuje, czego nie mówi na głos',
              's2_temat' => 'PRAWDZIWY TEMAT historii', 's2_przelom' => 'Punkt zwrotny', 's2_proces' => 'PROCES - kroki po zwrocie',
              's2_mechanizm' => 'Nazwa mechanizmu (metody)', 's2_wyniki' => 'Wynik + lekcja', 's2_perspektywa' => 'Kiedyś myślał(a) / teraz wie'] as $k => $lbl) {
        if ($g($k)) $bs[] = "- {$lbl}: " . $g($k, 900);
    }
    if ($bs) {
        $p[] = "BACKSTORY TWÓRCY (ośmioelementowa historia):\n" . implode("\n", $bs);
        $p[] = "ZASADY PISANIA Z BACKSTORY: (1) zaczynaj od sceny albo kotwicy czasu, nigdy od tła; (2) pisz z PRAWDZIWEGO TEMATU, nie z okoliczności - "
             . "jeśli zdanie mogłoby być czyjekolwiek, dodaj konkret i sprzeczność; (3) najwięcej miejsca dla PROCESU - kroki jak plan, zakaz „pracowałam ciężej”, „wszystko się zmieniło”, nie przeskakuj z bólu do wyniku; "
             . "(4) po fakcie jedno zdanie emocji, konkretnej, nie ogólnej; (5) problemy razem na starcie, wyraźne „aż w końcu…”, potem wyniki, ostatni wynik domyka ból z pierwszej linii; "
             . "(6) kolejność zamknięcia: wynik -> refleksja -> lekcja -> CTA, nigdy CTA w środku; (7) mechanizm nazywaj RAZ, po krokach („dziś nazywam to X”), nigdy przed nimi; "
             . "(8) kamera na przemianie twórcy, bez obwiniania klientów i szefów; (9) jeden kąt na post - format „kiedyś myślałam / teraz wiem” to osobny, gotowy post.";
    }
    $ws = [];
    foreach (['s1_obietnica' => 'Obietnica (wynik z liczbą i czasem)', 's1_gwarancja' => 'Gwarancja / odwrócenie ryzyka', 's1_dowod_wynik' => 'Dowód lub wstępna oferta', 's1_unikat' => 'Unikatowość (dlaczego ten twórca)'] as $k => $lbl) {
        if ($g($k)) $ws[] = "- {$lbl}: " . $g($k, 300);
    }
    if ($ws) $p[] = "CZTERY ELEMENTY WSPARCIA OFERTY (używaj w treściach sprzedażowych i CTA):\n" . implode("\n", $ws);

    $stylN = $g('s4_styl_nagrywania') ?: $g('s3_styl_nagrywania');
    if ($stylN) {
        // Biblia zapisuje to pole jako JSON {selected:[...], dominant:[...]}.
        $nazwy = ['podcast' => 'podcast', 'homeshots' => 'ujęcia z domu', 'minivlog' => 'mini-vlog', 'raw' => 'surowo, bez wygładzania'];
        $j = json_decode($stylN, true);
        if (is_array($j)) {
            $dom = array_map(fn($x) => $nazwy[$x] ?? $x, (array) ($j['dominant'] ?? []));
            $sel = array_map(fn($x) => $nazwy[$x] ?? $x, (array) ($j['selected'] ?? []));
            $opis = $dom ? 'dominuje ' . implode(', ', $dom) : '';
            if ($sel) $opis .= ($opis ? '; ' : '') . 'używa: ' . implode(', ', $sel);
            if ($opis) $p[] = "STYL NAGRYWANIA: {$opis}";
        } else {
            $p[] = "STYL NAGRYWANIA: {$stylN}";
        }
    }
    if ($g('s4_styl'))      $p[] = "STYL: " . $g('s4_styl', 300);
    $sig = [];
    foreach (['s4_sig_ubior' => 'ubiór', 's4_sig_dodatki' => 'dodatki', 's4_sig_wyglad' => 'makijaż i fryzura', 's4_sig_gest' => 'gest', 's4_sig_dzwiek' => 'dźwięk', 's4_sig_grafika' => 'detal w grafikach'] as $k => $lbl) {
        if ($g($k)) $sig[] = "{$lbl}: " . $g($k, 200);
    }
    if (!$sig && $g('s4_signature')) $sig[] = $g('s4_signature', 300);
    if ($sig) $p[] = "ZNAK FIRMOWY (powtarzalne elementy, po których twórcę poznają): " . implode('; ', $sig);
    if ($g('s4_kadr'))      $p[] = "POWTARZALNY ELEMENT KADRU (jest w każdym nagraniu - uwzględniaj go w scenariuszach): " . $g('s4_kadr', 400);
    if ($g('s4_kolory'))    $p[] = "KOLORY / ESTETYKA: " . $g('s4_kolory', 200);
    $nie = array_filter([$g('s4_nie1', 150), $g('s4_nie2', 150), $g('s4_nie3', 150)]);
    if ($nie) $p[] = "CZEGO NIE ROBIĘ: " . implode('; ', $nie);

    if ($g('s7_kim'))    $p[] = "CERTAINTY STATEMENTS (czego jestem pewna): " . $g('s7_kim', 400);
    if ($g('s7_komu'))   $p[] = "KOMU POMAGAM: " . $g('s7_komu', 200);
    if ($g('s7_co'))     $p[] = "CO DAJĘ: " . $g('s7_co', 200);
    if ($g('s7_dowod'))  $p[] = "DOWÓD: " . $g('s7_dowod', 300);
    if ($g('s7_glos'))   $p[] = "GŁOS MARKI: " . $g('s7_glos', 300);
    if ($g('s7_opinia')) $p[] = "OPINIE KLIENTÓW: " . $g('s7_opinia', 400);

    if (!$p) return '';
    return "═══ BIBLIA PERSONAL BRANDU TWÓRCY ═══\n" . implode("\n", $p) . "\n" . cf_voice_dna_blok() . "═══ KONIEC BIBLII ═══";
}

/* DNA glosu tworcy - styl pisania z analizy postow. Dostaja go WSZYSTKIE generatory,
   zeby kazda tresc (biblia, profil, filary, posty) brzmiala jak czlowiek, nie szablon. */
function cf_voice_dna_blok(): string
{
    $d = cf_rekord_narzedzia('voice_dna');
    if (!$d) return '';
    $prompt = '';
    if (!empty($d['styles']) && is_array($d['styles'])) {
        $idx = isset($d['activeStyleIdx']) ? (int) $d['activeStyleIdx'] : -1;
        if ($idx >= 0 && isset($d['styles'][$idx]['combined_prompt'])) $prompt = (string) $d['styles'][$idx]['combined_prompt'];
    }
    if ($prompt === '' && !empty($d['combined_prompt'])) $prompt = (string) $d['combined_prompt'];
    if (trim($prompt) === '') return '';
    return "DNA GŁOSU TWÓRCY (pisz dokładnie TYM stylem - rytm, słownictwo, temperatura):\n" . mb_substr(trim($prompt), 0, 2500) . "\n";
}

function cf_biblia_context(): string
{
    try {
        $r = cf_biblia_surowa();
        $c = cf_cel_surowy();
        if ($c) $r['_cel'] = $c;
        return cf_biblia_zbuduj($r);
    }
    catch (Throwable $e) { return ''; }
}
