---
name: plan-publikacji
description: Rozkłada tematy z sesji na konkretne dni miesiąca według rytmu publikacji i lejka (z powodem przy każdym dniu) i prowadzi status każdego tematu od pomysłu do publikacji. Użyj, gdy ktoś pisze „ułóż plan publikacji”, „rozłóż tematy na dni”, „kalendarz na marzec”, „co dziś publikuję”, „nagrane”, „opublikowane” albo „przesuń temat na czwartek”.
---

# Plan publikacji

Plan zamienia listę tematów w kalendarz: przez najbliższe tygodnie twórca nie musi myśleć, co wrzucić. Daty wynikają z rytmu strategii, kolejność z lejka miesiąca, a przy każdym temacie widać status produkcji. Wynik: `content-forge/plan/RRRR-MM.md` (tabela: data, dzień, temat, format, filar, status).

Umiejętność ma trzy tryby: **ułóż plan** (z sesji), **zmień status** („nagrane”, „opublikowane”) i **zmień plan** (przesuń, dodaj, usuń, bank treści, inny miesiąc, pokaż plan).

## Krok 1. Przeczytaj

- `../start/references/format-plikow.md` i `../start/references/zasady-pisania.md`.
- `content-forge/sesje/RRRR-MM.md` dla miesiąca planu (tematy i pole „Strategia”), `content-forge/plan/RRRR-MM.md`, jeśli istnieje, i `content-forge/cel.md`.
- Metoda rozkładu: `references/rozklad-na-dni.md`. Statusy i format pliku: `references/statusy-i-plik.md`.

Bez pliku sesji zaproponuj `sesja-tematow`. Gdy twórca ma własne tematy, przyjmij je z rozmowy (tytuł, format, filar; reszta opcjonalnie) i ułóż plan tak samo.

## Krok 2. Zbierz dane (tryb: ułóż plan)

Jeden blok z propozycjami domyślnymi:
1. **Miesiąc**: ten z sesji (domyślnie bieżący).
2. **Rytm**: ze strategii sesji, np. „Standard: 3 w tygodniu, poniedziałki, środy i piątki”. Bez strategii zapytaj o liczbę postów w tygodniu (domyślnie 3).
3. **Które tematy**: domyślnie wszystkie poza odrzuconymi. Odrzucony temat wchodzi tylko wtedy, gdy twórca przyjął jego zamiennik.
4. **Kolejność**: domyślnie według lejka miesiąca (z powodami); druga opcja: kolejność z sesji.

Godzinę publikacji dopisujesz tylko, gdy twórca ją poda.

## Krok 3. Ułóż

Według `references/rozklad-na-dni.md`:
1. Wolne terminy rytmu w miesiącu, bez dni, które minęły, i bez dni zajętych; brakujące uzupełnij innymi wolnymi dniami.
2. Tematy na te daty; gdy co najmniej 2, kolejność według zasad lejka z powodem przy każdym dniu.
3. Tematy bez miejsca: powiedz ile i zaproponuj Bank treści albo następny miesiąc.
4. Status startowy według `statusy-i-plik.md` (temat z sesji: „do przygotowania”).

## Krok 4. Sprawdź przed pokazaniem

- Tyle tematów, ile wybrano (albo jasno policzone te, które nie weszły). Żadna data dwa razy, żadna data w przeszłości.
- Nie ma dwóch takich samych formatów pod rząd i jednego filaru w bloku, chyba że inaczej się nie da (wtedy powiedz dlaczego).
- Pierwsza 1/3 miesiąca to wartość i problem, ostatnia 1/3 prowadzi do oferty; najmocniejsze tematy (ocena 9+) w poniedziałki albo piątki.
- Każdy powód: konkretny mechanizm, najwyżej 18 słów, bez żargonu i pustych fraz.
- Tytuły dokładnie jak w sesji. Tylko krótki dywiz „-”.

## Krok 5. Pokaż wynik

1. Zdanie o rytmie („Tematy trafiają w poniedziałki, środy i piątki, od najbliższego wolnego dnia.”).
2. Tabela: Data | Dzień | Temat | Format | Filar | Status.
3. „Dlaczego taka kolejność”: powód przy każdej dacie; przy zmianie kolejności stara i nowa data.
4. Linia stanu etapów i „Opublikowane X z Y zaplanowanych” (punkt 5 w `statusy-i-plik.md`).

## Krok 6. Zapisz

Zapisz do `content-forge/plan/RRRR-MM.md` w formacie z `statusy-i-plik.md`. Gdy plik istnieje, dopisz i zmień tylko to, czego dotyczy prośba; statusy zostają; przed zapisem pokaż, co się zmieni. Podaj ścieżkę.

## Tryb: zmień status

Twórca pisze np. „nagrane”, „zmontowane”, „przygotowane”, „gotowe”, „opublikowane”, „cofnij publikację”, „ustaw na do nagrania”. Znajdź temat (numer, data, „dzisiejszy”, fragment tytułu; gdy niejasne, zapytaj), ustaw status według tabeli w `statusy-i-plik.md`, zapisz plik i pokaż zmieniony wiersz oraz linię stanu. Zmiana statusu nie wymaga potwierdzenia, bo twórca sam ją podał.

## Tryb: zmień plan

- „przesuń temat 3 na czwartek / na 12.03”: nowa data musi być wolna; gdy jest zajęta, zaproponuj zamianę miejscami.
- „dodaj temat …”: pierwszy wolny dzień rytmu albo wskazany dzień; status „pomysł”, chyba że temat ma ideę.
- „usuń temat”, „przenieś do banku treści”, „wrzuć na kwiecień”: według `rozklad-na-dni.md` (punkt 2).
- „ułóż kolejność jeszcze raz”: zasady lejka na tych samych datach, z powodami, do zatwierdzenia.
- „co dziś publikuję”, „pokaż plan”: tabela, linia stanu, dzisiejszy temat; podpowiedzi statusów z plików tekstów (punkt 3 w `statusy-i-plik.md`).

## Krok 7. Następny krok

Jedno zdanie: dla najbliższego tematu bez tekstu poleć `hooki` (5 pierwszych zdań), a gdy hooki są, `scenariusz-rolki` dla rolki albo `post` dla karuzeli i posta.
