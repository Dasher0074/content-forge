---
name: hooki
description: Pisze 5 różnych hooków (pierwszych zdań) do jednego tematu, z oceną 1-10, poziomem odwagi, formułą i komentarzem, a do rolki także napis na wideo i tekst okładki, plus plan testowania trzech najlepszych. Użyj, gdy ktoś pisze „hooki do tematu”, „pierwsze zdanie rolki”, „jak zacząć ten post”, „tekst na ekran”, „podkręć ten hook” albo ma temat, a nie ma początku.
---

# Hooki

Pierwsze trzy sekundy decydują, czy ktoś zostanie. Do jednego tematu powstaje 5 hooków różnych typów, każdy z oceną, odwagą (Bold, Medium, Soft), szansą na podanie dalej, formułą (element, obietnica, napięcie) i konkretnym komentarzem. Przy rolce każdy hook ma też napis na wideo i tekst okładki. Na koniec plan, które trzy hooki testować i po czym poznać wygraną. Twórca nie zgaduje, tylko wybiera.

Wynik trafia do pliku tematu `content-forge/teksty/RRRR-MM-DD-krotki-tytul.md`, sekcja `## Hooki`.

## Jeden temat = jeden plik

Każdy temat ma jeden plik w `content-forge/teksty/` z sekcjami w stałej kolejności: `## Temat`, `## Hooki`, `## Scenariusz rolki`, `## Opis posta`. `hooki` zwykle zakłada plik i pisze `## Temat` oraz `## Hooki`. `scenariusz-rolki` i `post` dopisują potem swoje sekcje do tego samego pliku i biorą z niego wybrany hook. Każda umiejętność zmienia tylko swoją sekcję. Pełna konwencja: `references/plik-tekstu.md`.

## Krok 1. Przeczytaj

- `../start/references/format-plikow.md` i `../start/references/zasady-pisania.md`.
- `content-forge/biblia.md`, `dna-glosu.md`, `filary.md`, `cel.md` (te, które istnieją).
- Plik tematu w `content-forge/teksty/`, jeśli już jest (szukanie: `references/plik-tekstu.md`). Jego sekcje to kontekst: piszesz DO nich, nie obok.
- Do 5 hooków z „Zadziałał: tak” z innych plików w `teksty/`: wzór energii, nie tematu.
- Metoda: `references/metoda-hookow.md`. Strategia testowania: `references/strategia-testowania.md`. Wzorce do inspiracji: `references/baza-hookow.md` (580 szkieletów).

Bez `biblia.md` zaproponuj najpierw `biblia-marki`. Hooki bez Biblii powstaną, ale bez konkretu twórcy będą słabsze (metoda daje im wtedy niższe oceny).

## Krok 2. Ustal temat i parametry

Temat bierzesz z rozmowy, z planu (`plan/` bieżącego miesiąca: dzisiejszy albo najbliższy temat bez pliku tekstu) albo z sesji (numer tematu z `sesje/`). Z sesji przejmij filar, format, typ posta, ideę, ocenę i komentarz.

Potem jeden blok z propozycją domyślną przy każdym punkcie:
1. **Temat posta** (wymagany, min. 3 znaki).
2. **Filar**: z `filary.md`.
3. **Format**: Reel / TikTok, Karuzela, **Post tekstowy** (domyślnie), Stories, LinkedIn, Live. Z sesji: Reel → Reel / TikTok.
4. **Twoje dane i kontekst** (klucz do konkretnych hooków): wynik viralowego posta (liczby!), historia klienta, konkretny rezultat. Liczba w hooku = hook Bold. Z sesji wstaw: idea, ocena tematu, odwaga i siła hooka z oceny, komentarz.
5. **Opcje zaawansowane** (jedną linią, domyślne w nawiasie):
   - ton (Bezpośredni): Edukacyjny, Storytellingowy, Punchy, Empatyczny, Prowokacyjny. Z sesji: Hot Take → Prowokacyjny, Case Study i Backstage → Storytellingowy, Cross → Punchy;
   - cel hooków (z `cel.md`, inaczej mix): wzrost, rozgrzanie, lista, launch;
   - poziom odwagi (Bold): Medium, Soft. Z sesji: odwaga tematu 2 → Bold, 1 → Medium, 0 → Soft;
   - typ hooka (wszystkie): Liczba/Statystyka, Pytanie, Kontrast/Paradoks, Kontrowersja, Historia/Narracja, Obietnica Wyniku, Wyzwanie Przekonań, Relacyjna Prawda;
   - perspective shift (auto): mix wszystkich, Odwrotność, Ukryta Prawda, Analogia z innego świata, Timeline Shift, Perspektywa Klienta, Brutal Truth;
   - wiralowy hook do inspiracji (opcjonalnie): metoda przeniesie jego mechanizm, nie temat.

Nie pytaj o to, co jest w plikach. Odpowiedź „ok” = propozycje przyjęte.

## Krok 3. Generuj

Złóż parametry według drugiej części `metoda-hookow.md` i napisz 5 hooków według metody. Po wzorce z `baza-hookow.md` sięgaj, gdy twórca o nie prosi albo podał wiralowy hook do inspiracji; wypełniasz je konkretem twórcy.

## Krok 4. Sprawdź przed pokazaniem

Popraw, zanim pokażesz:
- 5 hooków, każdy innego typu (chyba że twórca wybrał typ); żaden nie przepisuje tematu;
- każdy ma konkret z Biblii, historii albo kontekstu i przechodzi test podmiany oraz test haka;
- fraza z czerwonej listy = ocena najwyżej 5 i Soft; brak konkretu = najwyżej 6 i Soft; nudny = najwyżej 6;
- rozkład ocen realistyczny (zwykle 1-2 poniżej 7, najwyżej jedna 10); Bold nie z automatu;
- min. 60% hooków na wybranym poziomie odwagi lub wyżej; kategorie historii zgodne z celem;
- długość według formatu; przy rolce napis na wideo (4-8 słów, uzupełnia hook) i tekst okładki (2-5 słów);
- komentarz konkretny, inny przy każdym hooku; formuła z typem napięcia;
- zero zmyślonych liczb i mechaniki oferty spoza Biblii; liczby tylko od twórcy, z Biblii albo `cel.md`, inaczej `[wpisz: ...]`;
- tylko krótki dywiz „-”.

Policz top hook i odwagę sesji (koniec pierwszej części metody). Gdy Bold to mniej niż 80%, przygotuj panel poprawy z `metoda-hookow.md`.

Potem drugie, chłodne spojrzenie: strategia testowania według `references/strategia-testowania.md`.

## Krok 5. Pokaż wynik

1. Pięć hooków w układzie z `plik-tekstu.md` (top hook oznaczony).
2. Podsumowanie: top hook, Bold / Medium / Soft i siła w %, legenda odwagi, sugestia; przy sile poniżej 80% panel poprawy z propozycją „popraw i generuj ponownie”.
3. Strategia testowania.
4. 2-3 zdania, dlaczego top hook prowadzi, i pytanie, który hook twórca wybiera (domyślnie top hook).

Brak `dna-glosu.md`: jedno zdanie, że `dna-glosu` dopasuje hooki do stylu twórcy.

## Krok 6. Zapisz

Zapisz według `references/plik-tekstu.md`: znajdź plik tematu albo załóż nowy (z sekcją `## Temat`), wstaw `## Hooki` po `## Temat`. Istniejące hooki zastępujesz dopiero po pokazaniu zmian i zgodzie. „Wybrany hook” = top hook, dopóki twórca nie wybierze inaczej. Podaj ścieżkę.

Polecenia po wyniku, obsługiwane tutaj:
- „wybieram hook N”: zmień linię „Wybrany hook”;
- „podkręć hook N”: 3 mocniejsze warianty (część „Podkręć hook” w metodzie); wybrany zastępuje tekst hooka w pliku;
- „popraw i generuj ponownie”: odwaga Bold, Brutal Truth, typ: wszystkie;
- „hook N zadziałał”, „wynik testu: …”: uzupełnij sekcję „Wybór”.

## Krok 7. Następny krok

Jedno zdanie: przy rolce `scenariusz-rolki` zrobi scenariusz z wybranym hookiem, przy karuzeli i poście `post` napisze opis; gdy temat jest w planie, `plan-publikacji` pokaże jego status.
