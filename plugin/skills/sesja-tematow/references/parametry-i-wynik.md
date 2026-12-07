# Parametry sesji, statystyki i plik wyniku

## 1. Strategia publikacji

| Strategia | Tematów | W tygodniu | Opis dla metody | Tryb |
|---|---|---|---|---|
| Starter | 8 | 2 | Twórca buduje obecność, ma mało czasu. Priorytet: jakość > ilość. | Maintenance |
| Standard (domyślna) | 12 | 3 | Stabilny wzrost, balans jakość/ilość. | Maintenance |
| Growth | 16 | 4 | Aktywny wzrost, budowanie autorytetu. | Maintenance |
| Sprint 30-dniowy | 20 | 5 | Intensywny push, launch lub szybki wzrost. | Sprint |
| Sprint 90-dniowy | 28 | 7 | Maksymalna dominacja niszy. | Sprint |
| Własna liczba | 4-31 | 3 | Twórca sam wybrał liczbę tematów. | Maintenance |

Podpowiedź przy wyborze (pokaż, gdy pasuje): przy N filarach rozsądne minimum to `max(8, N × 3)` tematów. Gdy liczba tematów jest o więcej niż 4 niższa, powiedz, że niektóre filary mogą być niedoreprezentowane. Gdy tematów jest więcej niż `N × 6`, powiedz, ile wypada na filar, i zapytaj, czy jest na nie materiał. W pozostałych przypadkach: „Dobry balans: ok. X postów na filar”.

## 2. Jak złożyć zadanie dla metody

Przed generowaniem złóż sobie te parametry (to one sterują `metoda-sesji.md`):

1. **Nie powtarzaj** tytułów z trzech ostatnich plików w `content-forge/sesje/` (najwyżej 30). Każdy nowy temat MUSI być inny. Nie parafrazuj, szukaj świeżych kątów.
2. **Miesiąc**, **strategia** (opis z tabeli), **tryb** (Sprint albo Maintenance), **liczba tematów**.
3. **Cel twórcy** (nadrzędny kontekst: KAŻDY temat musi służyć temu celowi). Dobierz typy postów (edukacyjny, case study, storytelling, hot take, oferta) tak, aby optymalnie służyły celowi:
   - wzrost followersów: więcej storytellingu, viralowych hooków, emocjonalnych tematów;
   - sprzedaż / monetyzacja: więcej case studies, dowodów społecznych, postów z CTA do oferty;
   - budowanie autorytetu: więcej edukacji, frameworków, kontrowersyjnych hot takes;
   - launch produktu: więcej cross/oferta, backstage z przygotowań, countdown content.
   Cel bierzesz z `cel.md` w postaci „Cel - sukces wg twórcy” (np. „Rozgrzanie - 20 rozmów w DM”). Zasady celu cyklu z `zasady-pisania.md` obowiązują razem z tym blokiem.
4. **Priorytetowe filary** (najwyżej 7).
5. **Rozkład tematów wg filarów**: gdy wybrane filary mają procenty w `filary.md`, przelicz je tak, żeby wybrane razem dawały 100% (procent filaru × 100 / suma procentów wybranych, zaokrąglone). Liczba tematów na filar = `max(1, zaokrąglenie(liczba tematów × procent / 100))`. Te proporcje odzwierciedlają strategię marki: filar z 40% jest WAŻNIEJSZY niż filar z 10%. NIE rozdzielaj równo. Bez procentów: równo, ok. `liczba tematów / liczba filarów` na filar.
6. **Temat przewodni miesiąca** (jeśli podany): 30-40% tematów powiązanych z nim, reszta standardowy miks.
7. **Preferowane źródła tematów** (jeśli twórca wybrał inne niż wszystkie): priorytetyzuj je w generacji.
8. **Minimalna odwaga**: 1 = „odważniejsze, tematy, które dzielą opinię”; 2 = „maksymalnie odważne”: każdy temat MUSI komuś się nie spodobać (Brutal Truth mode).
9. **Dodatkowy kontekst od twórcy**: uwzględnij w generacji (case studies, aktualne wydarzenia, nowe oferty).
10. **Cele miksu typów** (Strategic Content Mix Targets, proporcja bazowa 5 edukacyjnych : 3 case study : 2 backstage : 1 hot take : 1 cross):

| Tematów | Edukacyjny | Case Study | Backstage | Hot Take | Cross |
|---|---|---|---|---|---|
| 8 | 3 | 2 | 1 | 1 | 1 |
| 12 | 5 | 3 | 2 | 1 | 1 |
| 13 | 6 | 3 | 2 | 1 | 1 |
| 14 | 6 | 4 | 2 | 1 | 1 |
| 15 | 6 | 4 | 3 | 1 | 1 |
| 16 | 7 | 4 | 3 | 1 | 1 |
| 20 | 8 | 5 | 3 | 2 | 2 |
| 28 | 12 | 7 | 5 | 2 | 2 |

Dla innej liczby: liczba × 5/12, 3/12, 2/12, 1/12, 1/12; zaokrąglij w dół, resztę rozdaj typom z największą częścią ułamkową (przy remisie w kolejności z tabeli); przy 5 i więcej tematach każdy typ ma co najmniej 1 (zabierz z największego).

Zadanie: wygeneruj dokładnie tyle tematów, ile wynika ze strategii, każdy z pełną oceną (6 kryteriów, razem 0-12). Tematy poniżej 6 oznacz jako odrzucone i dodaj zamiennik. Tematy 6-7 oznacz jako do poprawy.

## 3. Zamiana jednego tematu („zamień temat 4”, „zaproponuj lepszy”)

Wygeneruj 1 temat LEPSZY od zastępowanego, z tym samym typem posta i filarem. Ocena minimum 9/12. Temat musi być specyficzny, z historią, liczbami albo Brutalną Prawdą. Ta sama struktura co w sesji, bez zamiennika. Nowy temat zajmuje numer starego. Zapisz zmianę w pliku sesji.

„Przyjmij zamiennik 4”: zamiennik wchodzi na miejsce odrzuconego tematu (z jego numerem), odrzucony znika z listy.

## 4. Statystyki sesji

Policz po wygenerowaniu (nie zgaduj):
- **Rozkład filarów**: liczba tematów i procent na filar.
- **Typy postów**: cel z tabeli miksu i ile jest. Zaliczanie: „eduk…” = edukacyjny; „case study”, „dowód”, „social proof” = case study; „backstage”, „kulisy”, „personal”, „osobist…” = backstage; „hot take”, „kontrowers…”, „polaryz…” = hot take; „cross”, „oferta”, „sprzeda…”, „promo” = cross.
- **Formaty**: rolki (Reel, TikTok), karuzele, posty, stories, live.
- **Ocena**: średnia (jedno miejsce po przecinku), liczba świetnych (11-12), akceptowanych, do poprawy, odrzuconych.
- **Podsumowanie**: 1-2 zdania o całej sesji.

Gdy średnia jest co najmniej 10, a świetne i akceptowane to co najmniej 80% tematów, powiedz jednym zdaniem, że sesja jest na najwyższym poziomie i gotowa do planu.

Na ekranie (raz, nad listą) jedno zdanie o ocenie: „Ocena tematu to suma sześciu kryteriów po 0-2 punkty: konkret, siła hooka, podanie dalej, zgodność z Biblią, most do oferty i odwaga. Dziewięć w górę to temat gotowy do publikacji, poniżej sześciu raczej do wyrzucenia.”

## 5. Plik `content-forge/sesje/RRRR-MM.md`

Miesiąc w nazwie pliku to miesiąc sesji. Rok: bieżący, a gdy ten miesiąc w tym roku już minął, następny. Gdy plik istnieje, zapytaj, czy zastąpić sesję, czy dopisać tematy (kolejne numery), i pokaż, co się zmieni.

```markdown
# Sesja tematów: [miesiąc RRRR]
- Data sesji: DD.MM.RRRR
- Strategia: [nazwa] - [liczba] tematów, [N] w tygodniu
- Cel: [cel - sukces wg twórcy] | brak
- Filary: [filar (procent%)], ...
- Temat przewodni: [...] | -
- Źródła: wszystkie | [wybrane]
- Odwaga tematów: naturalny miks | odważniejsze | maksymalnie odważne
- Dodatkowy kontekst: [...] | -

## Tematy

### 1. [Tytuł roboczy]
- Idea: [o czym jest post i co udowadnia albo uczy, 1 zdanie]
- Typ posta: [Edukacyjny | Case Study | Backstage | Hot Take | Cross | Storytelling]
- Format: [Reel | Karuzela | Post tekstowy]
- Filar: [nazwa z filary.md]
- Źródło: [Filary contentu | Pytania odbiorcy | Certainty Statements | Bóle odbiorcy | Content Forge AI | Słabość konkurencji]
- Ocena: [suma]/12, [świetny | akceptowany | do poprawy | odrzucony] (konkret X, hook X, podanie dalej X, Biblia X, do oferty X, odwaga X)
- Komentarz: [1-2 zdania]
- Zamiennik: [tylko przy odrzuconym: tytuł; idea; typ · format · filar · źródło; ocena z rozbiciem; komentarz]

### 2. ...

## Podsumowanie
- Rozkład filarów: [filar: liczba (procent%)], ...
- Typy postów (cel / jest): Edukacyjny 5/5, Case Study 3/3, Backstage 2/2, Hot Take 1/1, Cross 1/1
- Formaty: rolki X, karuzele X, posty X, stories X, live X
- Średnia ocena: X,X/12 (świetne X, akceptowane X, do poprawy X, odrzucone X)
- Podsumowanie: [1-2 zdania]
```

Nagłówki `### N. Tytuł` i pola z myślnikiem trzymaj dokładnie tak: `plan-publikacji` i `hooki` czytają po nich tytuł, format, filar, typ posta, ideę, ocenę i komentarz.
