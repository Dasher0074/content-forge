# Cele, cykl, liczby i plik `cel.md`

## Cztery cele

| Cel | Długość cyklu | Miernik | Opis dla twórcy |
|---|---|---|---|
| Wzrost | 90 dni | nowi obserwujący i zasięg z kont, które Cię nie obserwują | Treści dla ludzi, którzy Cię jeszcze nie znają: szeroki kąt, historie zapraszające do środka, mało o ofercie. Efekt widać po tygodniach, dlatego cykl jest długi. |
| Rozgrzanie | 30 albo 60 dni (domyślnie 30) | odpowiedzi na story, wiadomości, zapisy na listę | Treści dla tych, którzy już są: proces, wyznania, punkty zwrotne, dowody. Budujesz zaufanie przed sprzedażą, bez sprzedawania wprost. |
| Lista | 30 dni | liczba zapisów i wiadomości | Każda treść prowadzi do jednego kroku: zapis albo wiadomość. Jasna obietnica wyniku i jedno konkretne wezwanie do działania. |
| Launch | 30 dni | rozmowy sprzedażowe i sprzedaże | Treści prowadzą do Twojej oferty z Biblii: obiekcje, transformacje klientów, dowody, wezwanie do zakupu po domkniętej historii. |

Zasada: jedno konto, jeden cel na raz. Biblia to fundament wypełniany raz; cel zmienia się co 30-90 dni.

## Mierniki celu (start i teraz)

Każdy cel ma dwa mierniki. Pierwszy jest wiodący: z niego liczysz tempo i prognozę.

| Cel | Miernik 1 (wiodący) | Miernik 2 |
|---|---|---|
| Wzrost | Obserwujący | Zasięg (30 dni) |
| Rozgrzanie | Odpowiedzi na story / DM | Zapisy na listę |
| Lista | Zapisy na listę | Wiadomości od odbiorców |
| Launch | Rozmowy sprzedażowe | Sprzedaże |

- Ze zrzutu statystyk wpisujesz do mierników tylko to, co tam jest (obserwujący, zasięg). Pozostałe mierniki twórca podaje sam.
- Liczba trafia do „Start”, gdy start jest pusty; w przeciwnym razie do „Teraz”.
- Twórca może ręcznie poprawić każdą liczbę (start albo teraz).

## Odczyty (tabela)

Każdy odczyt ze zrzutu albo od twórcy to jeden wiersz: data, okres widoczny na zrzucie, obserwujący, zasięg, odwiedziny profilu, interakcje. Jeden wiersz na dzień: nowy odczyt tego samego dnia zastępuje wiersz. Trzymasz ostatnie 24 odczyty. Pierwszy odczyt w cyklu wypełnia też linię „Liczby z konta na start”.

## Rytm odczytów

- Cykl 60 albo 90 dni: odczyt co 7 dni. Cykl 30 dni: co 3 dni.
- Następny odczyt = data ostatniego odczytu (albo startu, gdy odczytów nie ma) + rytm. Gdy wypada po końcu cyklu, nie ma następnego.
- Bez odczytu, gdy termin minął: „Pierwszy odczyt: wgraj zrzut dziś - to będzie Twój punkt startu.”
- Termin minął: „Odczyt zaległy od N dni (rytm: co X dni przy cyklu Y) - wgraj zrzut.”
- Termin dziś: „Dziś dzień odczytu - wgraj świeży zrzut.”

## Stan cyklu

Dzień cyklu = (dziś - start) w dniach + 1.
- dzień < 1: „start za N dni”;
- dzień > długość cyklu: „cykl minął - podsumuj i ustaw kolejny”;
- inaczej: „dzień X z Y”.

## Tempo, prognoza i liczba docelowa

- **Zmiana** = teraz - start, dla każdego miernika z obiema liczbami.
- **Tempo** wiodącego miernika = (teraz - start) / dzień cyklu (dzień co najmniej 1).
- **Prognoza na koniec cyklu** = start + tempo × długość cyklu, zaokrąglona.
- **Liczba docelowa** z pola „Sukces wg twórcy”: rozumiesz zapisy 100k, 100 tys., 1,2 mln, 100000; liczby poniżej 10 pomijasz; gdy liczb jest kilka, bierzesz tę, która dotyczy wiodącego miernika. Gdy sukces to przyrost („+1 500 obserwujących”), cel = start + przyrost.
- Pokazujesz „Na koniec cyklu: ~[prognoza] / cel [liczba docelowa] ([+tempo]/dzień)” i czy przy tym tempie się zdąży, tylko gdy liczba docelowa jest większa od startu. Inaczej pokazujesz sam „Sukces wg twórcy”.
- Tempo i prognozę liczysz tylko wtedy, gdy wiodący miernik ma start i teraz, i się różnią.

## Zmiana celu

Gdy nowy cel ma inny cel albo inną datę startu niż obecny, obecny przechodzi do „Poprzednie cykle” z datą zamknięcia (dziś), a mierniki nowego cyklu są puste. Tabela odczytów i odbiorcy zostają (to dane konta, nie celu). W historii trzymasz 12 ostatnich cykli.

## Plik `content-forge/cel.md`

Pierwsze linie są z `../../start/references/format-plikow.md`: inne umiejętności czytają je w tej postaci, nie zmieniaj ich.

```markdown
# Cel na cykl: [miesiąc albo miesiące cyklu, np. grudzień 2026 - luty 2027]
- Cel: wzrost | rozgrzanie | lista | launch
- Miernik: [miernik celu]
- Start cyklu: DD.MM.RRRR, długość: [30 | 60 | 90] dni
- Sukces wg twórcy: [jedna liczba ze statystyk, słowami twórcy]
- Liczby z konta na start: obserwujący [N], zasięg [N], odwiedziny profilu [N], interakcje [N] ([okres])
- Odbiorcy (ze statystyk): [dominujący wiek], kobiety [N]%, mężczyźni [N]%, [top miasta, do 3]

## Mierniki celu
| Miernik | Start | Teraz | Zmiana |
|---|---|---|---|
| [miernik 1] | | | |
| [miernik 2] | | | |

## Tempo i prognoza
- Stan: [dzień X z Y | start za N dni | cykl minął]
- Tempo: [+N / dzień] ([miernik 1])
- Na koniec cyklu: ~[N] / cel [N]

## Wniosek na ten tydzień (DD.MM.RRRR)
[jedno zdanie]

## Odczyty
- Rytm: co [3 | 7] dni. Następny odczyt: DD.MM.RRRR
| Data | Okres | Obserwujący | Zasięg | Odwiedziny | Interakcje |
|---|---|---|---|---|---|

## Odbiorcy, pełny odczyt
- Rozkład wieku:
- Kraje:
- Najaktywniejsze godziny:
- Najaktywniejsze dni:

## Poprzednie cykle
- [Cel], [długość] dni od DD.MM.RRRR, sukces: [...], mierniki: [miernik start -> teraz], zamknięty DD.MM.RRRR
```

Brak danych w polu: `-`. Liczby zapisujesz z separatorem tysięcy spacją (4 210), daty jako DD.MM.RRRR.
