# Statusy tematów i plik planu

## 1. Łańcuch produkcji

Każdy temat w planie ma jeden status. Kolejność:

pomysł → do przygotowania → do nagrania → do montażu → gotowe → opublikowane

| Status | Kiedy |
|---|---|
| pomysł | sam temat, bez idei, hooka, scenariusza ani opisu (np. dopisany ręcznie jednym zdaniem) |
| do przygotowania | temat ma ideę, hook albo opis, ale nie jest gotowy; dla karuzeli i stories: treść slajdów i grafiki do zrobienia; dla posta tekstowego: opis do napisania albo dopięcia |
| do nagrania | rolka, która ma już hook albo scenariusz |
| do montażu | rolka nagrana, jeszcze niezmontowana |
| gotowe | rolka nagrana i zmontowana; karuzela albo stories przygotowane; post oznaczony jako gotowy do publikacji |
| opublikowane | twórca potwierdził publikację |

Etapy „do nagrania” i „do montażu” dotyczą tylko rolek (Reel, TikTok). Karuzela i stories mają jeden krok produkcji: „przygotowana”. Post tekstowy nie ma produkcji: z „do przygotowania” przechodzi do „gotowe”, gdy twórca powie, że jest gotowy.

Temat wzięty z sesji ma ideę, więc startuje jako „do przygotowania”.

## 2. Zmiana statusu słowami twórcy

| Twórca pisze | Nowy status |
|---|---|
| „nagrane”, „nagrałam”, „nagrałem” (rolka) | do montażu |
| „zmontowane” (rolka) | gotowe (montaż oznacza też nagranie) |
| „przygotowane”, „grafiki gotowe” (karuzela, stories) | gotowe |
| „gotowe”, „gotowy do publikacji” | gotowe |
| „opublikowane”, „wrzucone”, „poszło” | opublikowane |
| „cofnij publikację” | status sprzed publikacji (wylicz go z tabeli w punkcie 1) |
| „ustaw na [status]” | dokładnie ten status (ręczny wybór ma pierwszeństwo) |

Temat wskazuje się numerem wiersza, datą („ten z 12.03”), dniem („dzisiejszy”) albo fragmentem tytułu. Gdy pasuje więcej niż jeden, zapytaj który.

Statusu nie cofaj sam z siebie. Wyjątek: „cofnij publikację”.

## 3. Podpowiedzi z plików tekstów

Przy pokazywaniu planu zajrzyj do `content-forge/teksty/`. Plik tekstu do tematu poznasz po sekcji `## Temat` (tytuł tematu i data publikacji). Gdy status jest niższy niż wynika z pliku, zaproponuj podniesienie (nie zmieniaj bez potwierdzenia):
- rolka z sekcją `## Hooki` albo `## Scenariusz rolki`, a status „pomysł” albo „do przygotowania”: proponuj „do nagrania”;
- inny format z `## Hooki` albo `## Opis posta`, a status „pomysł”: proponuj „do przygotowania”.

## 4. Plik `content-forge/plan/RRRR-MM.md`

```markdown
# Plan publikacji: [miesiąc RRRR]
- Rytm: [N] w tygodniu ([dni])
- Tematy z: sesje/RRRR-MM.md
- Ostatnia zmiana: DD.MM.RRRR

| Data | Dzień | Temat | Format | Filar | Status |
|---|---|---|---|---|---|
| 02.03.2026 | poniedziałek | [tytuł roboczy] | Karuzela | [filar] | do przygotowania |
| 04.03.2026 | środa | [tytuł roboczy] | Reel | [filar] | do nagrania |

## Dlaczego taka kolejność
- 02.03: [powód, najwyżej 18 słów]
- 04.03: [powód]

## Bank treści
- [tytuł] · [format] · [filar] · [typ posta] · ocena [X]/12
```

Zasady pliku:
- Daty jako DD.MM.RRRR, dzień tygodnia małą literą po polsku. Godzinę publikacji, gdy twórca ją poda, dopisz w kolumnie Data po przecinku (np. `02.03.2026, 18:00`); typowe godziny: 9:00, 12:00, 18:00, 21:00.
- Wiersze ułożone według daty. Jeden dzień = jeden wiersz.
- Tytuł tematu przepisz dokładnie z sesji (po nim `hooki`, `scenariusz-rolki` i `post` znajdą temat i jego plik tekstu).
- Typ posta i ocenę z sesji trzymasz w pliku sesji; przy kolejności według lejka czytasz je stamtąd.
- Gdy plik istnieje: dopisujesz nowe wiersze i zmieniasz tylko to, o co chodzi. Statusy istniejących tematów zostają. Przed zapisem pokaż, co się zmieni.
- Usunięcie tematu: wiersz znika (temat zostaje w pliku sesji). „Przenieś do banku”: wiersz trafia do sekcji Bank treści.

## 5. Stan planu na ekranie

Przy każdym pokazaniu planu dodaj jedną linię stanu, np.:

`pomysł 0 → do przygotowania 5 → do nagrania 3 → do montażu 1 → gotowe 2 → opublikowane 1`

oraz zdanie: „Opublikowane X z Y zaplanowanych.” Gdy w najbliższych 7 dniach nie ma żadnego tematu, powiedz, że tydzień jest pusty, i zaproponuj temat z Banku treści. Gdy dziś jest temat w planie, nazwij go i jego status.
