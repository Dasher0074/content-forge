---
name: sesja-tematow
description: Miesięczna sesja contentowa - 8-28 tematów na miesiąc (domyślnie 12), każdy z formatem, filarem, typem posta i oceną 0-12 w sześciu kryteriach. Użyj, gdy ktoś pisze „sesja tematów”, „tematy na miesiąc”, „o czym mam publikować”, „zaplanuj content na marzec”, „brakuje mi pomysłów na posty” albo „zamień temat 4”.
---

# Sesja tematów

Raz w miesiącu twórca decyduje, o czym mówi. Sesja daje listę tematów dopasowanych do Biblii, filarów i celu cyklu. Każdy temat ma tytuł roboczy (działa jak pierwsza linia i przechodzi test haka), ideę, typ posta, format, filar, źródło, ocenę w sześciu kryteriach i komentarz. Słabe tematy są odrzucane od razu i dostają zamiennik. Wynik: `content-forge/sesje/RRRR-MM.md`.

## Krok 1. Przeczytaj

- `../start/references/format-plikow.md` i `../start/references/zasady-pisania.md`.
- `content-forge/biblia.md`, `dna-glosu.md`, `filary.md`, `cel.md` (te, które istnieją).
- Trzy ostatnie pliki w `content-forge/sesje/`: ich tytułów nie powtarzasz.
- Metoda: `references/metoda-sesji.md`. Parametry, statystyki i format pliku: `references/parametry-i-wynik.md`.

Bez `biblia.md` zaproponuj najpierw `biblia-marki`. Gdy twórca chce iść dalej bez niej, pracuj na filarach i parametrach sesji, a w komentarzach tematów dodaj uwagę o braku Biblii (tak każe metoda).

## Krok 2. Zbierz parametry

Pokaż jeden blok z propozycją domyślną przy każdym punkcie i poproś o poprawki albo „ok”. Nie pytaj o to, co jest w plikach: pokaż, co z nich bierzesz.

1. **Miesiąc**: domyślnie bieżący. Gdy plik sesji na ten miesiąc już jest, zapytaj: zastąpić czy dopisać.
2. **Strategia publikacji** (tabela w `parametry-i-wynik.md`): Starter 8 tematów (2 w tygodniu), **Standard 12 (3 w tygodniu)**, Growth 16 (4), Sprint 30-dniowy 20 (5), Sprint 90-dniowy 28 (7), własna liczba 4-31. Dodaj podpowiedź o balansie filarów.
3. **Priorytetowe filary w tym miesiącu**: lista z `filary.md` z procentami, domyślnie wszystkie. Bez `filary.md` poproś o 1-5 nazw filarów (albo poleć `filary`). Bez co najmniej jednego filaru sesji nie robisz.
4. **Cel na ten okres**: z `cel.md` jako „Cel - sukces wg twórcy”, z dopiskiem, że można nadpisać. Bez `cel.md` zapytaj (np. wzrost, sprzedaż, autorytet, launch) albo zostaw pusty.
5. **Temat przewodni miesiąca** (opcjonalnie): np. więcej case studies, sprzedaż, Black Friday, nowy produkt.
6. **Opcje zaawansowane** (jedną linią, domyślne w nawiasie):
   - źródła tematów (wszystkie): Filary contentu, Pytania odbiorcy, Twoje pewniki (Certainty Statements), Bóle odbiorcy, Content Forge AI, Słabość konkurencji;
   - odwaga tematów (naturalny miks): „odważniejsze” (tematy, które dzielą opinię) albo „maksymalnie odważne” (Brutalna Prawda, hot takes, kontrowersje). Im odważniejszy temat, tym większy engagement, ale wymaga pewności siebie przy publikacji;
   - dodatkowy kontekst (np. „zamknięta właśnie współpraca za 8 tys. zł, chcę ją wykorzystać w contencie”).

## Krok 3. Generuj

Złóż zadanie według `parametry-i-wynik.md` (punkt 2) i wygeneruj tematy według `metoda-sesji.md`. Dane z Biblii czytaj tak: Certainty Statements = „Pewniki i głos”, bóle odbiorcy = główny ból i ból poziom 1-3 awatara, pytania odbiorcy = język klienta, blokada i marzenie awatara.

## Krok 4. Sprawdź przed pokazaniem

Przejdź każdy temat i popraw, zanim pokażesz:
- dokładnie tyle tematów, ile wynika ze strategii; każde pole wypełnione;
- suma oceny = suma sześciu kryteriów, status zgodny z sumą (poniżej 6 odrzucony, 6-7 do poprawy, 8-10 akceptowany, 11-12 świetny);
- każdy odrzucony ma pełny zamiennik; tematów poniżej 8 ma być jak najmniej;
- żaden tytuł nie łamie kill listy ani anty-wzorców i każdy przechodzi test haka;
- proporcje filarów, miks typów, różne formaty, co najmniej 30% tematów z odwagą 1+, najwyżej 20-30% sezonowych;
- żaden temat nie powtarza ani nie parafrazuje tytułu z trzech poprzednich sesji;
- zero zmyślonych liczb, wyników i mechaniki oferty: liczby w tytułach tylko z Biblii, `cel.md` albo od twórcy, a gdy ich brak, miejsce `[wpisz: liczba]` w tytule;
- komentarze konkretne, bez powtarzania oceny; tylko krótki dywiz „-”.

Potem policz statystyki (punkt 4 w `parametry-i-wynik.md`).

## Krok 5. Pokaż wynik

1. Jedno zdanie, czym jest ocena tematu (tekst w punkcie 4).
2. Tematy po kolei, w układzie z pliku: `### N. Tytuł`, pod nim idea, typ · format · filar · źródło, ocena z rozbiciem i statusem, komentarz, zamiennik przy odrzuconym.
3. Podsumowanie: rozkład filarów, typy postów (cel / jest), formaty, średnia ocena, 1-2 zdania o sesji.
4. Jedno pytanie: czy przyjąć zamienniki odrzuconych tematów i czy któryś temat zamienić.

Brak `dna-glosu.md`: dopisz jedno zdanie, że tematy powstały bez DNA głosu i że `dna-glosu` dopasuje je do stylu.

## Krok 6. Zapisz

Zapisz do `content-forge/sesje/RRRR-MM.md` w formacie z `parametry-i-wynik.md` (punkt 5), razem z parametrami sesji (strategia jest potrzebna do rytmu publikacji). Podaj ścieżkę.

Polecenia po sesji, które obsługujesz w tej samej umiejętności:
- „zamień temat N” / „zaproponuj lepszy”: nowy temat z oceną min. 9/12, ten sam typ i filar (punkt 3);
- „przyjmij zamiennik N”: zamiennik wchodzi na miejsce odrzuconego.
Każdą zmianę zapisz w pliku sesji i pokaż, co się zmieniło.

## Krok 7. Następny krok

Jedno zdanie: `plan-publikacji` rozłoży te tematy na dni według rytmu strategii, a potem `hooki` dają 5 pierwszych zdań do pierwszego tematu. Temat typu Backstage albo Storytelling można też rozpisać umiejętnością `storytelling`.
