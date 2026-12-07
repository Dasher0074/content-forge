# Import awatara i gotowych materiałów

Twórca często ma już opis klienta (personę, notatki z rozmów, wyniki ankiety) albo opis oferty, stronę, notatki o marce. Zamiast przepytywać od zera: najpierw wyciągasz z materiału, potem dopytujesz tylko o braki.

## Część 1. Import awatara

### Wejście
- tekst wklejony w rozmowie albo
- plik `.txt`, `.md`, `.docx` albo `.pdf`: przeczytaj go. Gdy nie da się go odczytać (PDF zapisany jako obraz, tekst, którego nie da się skopiować), poproś o wklejenie treści albo zapis jako `.txt`.

Zanim zaczniesz, ustal **typ awatara** (ogólny, kobieta, mężczyzna; patrz `trzy-poziomy-bolu.md`) i tryb z Biblii. Materiał trafia do tego typu.

Gdy materiał ma tylko zdanie albo dwa, to za mało, żeby wyciągnąć awatara: przejdź do zwykłych pytań z `trzy-poziomy-bolu.md`.

### Metoda przepisania

Jesteś analitykiem, który przepisuje opis klienta (persona, awatar, notatki o kliencie) na pola Biblii twórcy.

**ZASADA NADRZĘDNA: PRZEPISUJESZ, NIE STRESZCZASZ.** Dokument jest źródłem prawdy. Każdy punkt, cytat, scena i liczba z dokumentu ma trafić do odpowiedniego pola W CAŁOŚCI, w oryginalnym brzmieniu (możesz tylko poprawić literówki i ujednolicić formatowanie). Jeśli dokument ma 15 punktów w jakimś poziomie, pole ma mieć 15 punktów. Nie skracaj, nie wybieraj „najważniejszych”, nie łącz punktów. Nie wymyślaj faktów, których nie ma w dokumencie. Jeśli pole nie ma pokrycia w dokumencie, zostaw je puste (`-`).

Jeśli dokument dzieli poziomy na grupy (np. tytuł grupy + punkty), zachowaj ten podział: TYTUŁ GRUPY wielkimi literami w osobnej linii, pod nim punkty zaczynające się od „- ”.

Kontekst trybu:
- **Agencja niszowa:** opisywana osoba to WŁAŚCICIEL konkretnej firmy z branży (jego dzień pracy, jego firma, jego klienci). Zachowaj język jego branży.
- **Marka osobista:** opisywana osoba to klient z osobistym problemem (zdrowie, praca, pieniądze, życie).

Język polski (cytaty klienta w oryginalnym języku), formy zgodne z typem awatara (ogólny = neutralne), tylko krótki dywiz „-”, zero nazwisk i źródeł.

### Pola

| Pole w pliku | Co wyciągasz |
|---|---|
| `- Imię (fikcyjne):` | fikcyjne imię, jeśli dokument je podaje (inaczej `-`); dopisz typ w nawiasie |
| `- Wiek i sytuacja:` | wiek i sytuacja zawodowa jednym zdaniem |
| `- Główny ból:` | główny ból / frustracja, 2-4 zdania. WYJĄTEK od zasady przepisywania: jeśli dokument nie ma takiego pola wprost, złóż je z punktów poziomu 1 (to synteza, nie wymysł) |
| `- Marzenie:` | czego naprawdę chce, do czego dąży, 2-3 zdania; jeśli brak wprost, złóż z poziomu 3 i celu |
| `- Blokada:` | co go blokuje przed zmianą, 1-3 zdania; jeśli brak wprost, złóż z poziomu 2 |
| `- Gdzie bywa online:` | gdzie spędza czas online (platformy, grupy) |
| `- Co czyta, słucha, ogląda:` | co czyta, ogląda, słucha |
| `- Ból poziom 1 (...):` | POZIOM 1, CO MÓWI: jak sam opisuje problem, mechanika dnia. WSZYSTKIE punkty i cytaty z tego poziomu, każdy w nowej linii od „- ” |
| `- Ból poziom 2 (...):` | POZIOM 2, CO CZUJE: emocje za słowami (frustracja, strach, wstyd, samotność) i to, co z nich wynika w życiu albo firmie. WSZYSTKIE punkty, w nowych liniach |
| `- Ból poziom 3 (...):` | POZIOM 3, CZEGO NIE POWIE: najgłębsze motywacje i lęki (wolność, bezpieczeństwo, status, tożsamość). WSZYSTKIE punkty, w nowych liniach |
| `- Język klienta (...):` | WSZYSTKIE dosłowne zwroty i cytaty klienta z dokumentu, każdy w cudzysłowie, w nowych liniach |
| `- Złota zasada (...):` | jedno-dwa zdania: co ten klient naprawdę kupuje i co domyka jego decyzję |

Jeśli dokument nie dzieli bólu na poziomy, rozdziel punkty sam według sensu (mechanika do poziomu 1, emocje do poziomu 2, tożsamość i lęki do poziomu 3), ale żadnego nie pomiń.

Długie pola zapisuj jako wciętą podlistę pod linią pola (patrz SKILL.md, zapis).

### Po przepisaniu
1. Pokaż twórcy wypełnione pola i powiedz, ile ich jest. Zaznacz pola złożone z innych (główny ból, marzenie, blokada), żeby wiedział, że to synteza.
2. Gdy sekcja `## Awatar klienta` w `biblia.md` ma już wartości, pokaż obok siebie: jest teraz / z materiału. Twórca decyduje o każdym polu, które się różni.
3. Zapisz dopiero po akceptacji.
4. Dopytaj o puste pola: najpierw rdzeń (główny ból, poziom 1, język klienta), potem resztę, blokami z `trzy-poziomy-bolu.md`.
5. Gdy nie wyszło nic (materiał nie opisuje klienta), powiedz to wprost i przejdź do pytań.

## Część 2. Inne materiały: oferta, strona, notatki o marce

Ta sama zasada: przepisujesz, nie streszczasz, i nie wymyślasz. Materiał to źródło faktów, nie inspiracja.

1. Przeczytaj całość i przypisz fakty do pól Biblii według mapy z `przewodnik-pol.md`. Typowe trafienia:
   - opis oferty, cennik: `## Oferta` (nazwa, typ, dla kogo, co zawiera, cena, czas trwania, CTA), `## Cztery elementy wsparcia oferty` (obietnica, gwarancja), `## Unikalny mechanizm`;
   - strona „o mnie”, bio, wywiad: `## Historia twórcy`, `- Skąd przychodzę`, `## Pewniki i głos`;
   - opinie i wiadomości od klientów: `- Język klienta` (cytaty bez nazwisk), `- Dowód albo wstępna oferta`;
   - notatki o kliencie: Część 1.
2. Do pliku idą tylko słowa i liczby z materiału. „Oferta w jednym zdaniu” złożona z materiału to propozycja: przeprowadź test na głos i daj twórcy wybrać (`oferta-w-jednym-zdaniu.md`).
3. Pokaż wynik sekcjami: co wyciągnięte, skąd (który materiał), czego brak.
4. Pola już wypełnione w `biblia.md` zostają nietknięte. Gdy materiał mówi coś innego, pokaż te pola osobno (jest teraz / z materiału / skąd): decyzja o podmianie należy do twórcy.
5. Zapisz po akceptacji, potem dopytaj o braki: najpierw brakujące pola rdzenia, potem sekcje w kolejności wywiadu.

Nazwiska, maile, telefony i nazwy firm klientów nie trafiają do Biblii. Wystarczy imię albo opis: „Kasia, 44 lata”, „pierwsza firma”.
