# Filary: wejście, kontrola i zapis

## Wejście (co bierzesz z plików, w tej kolejności)

1. **Cel na ten cykl** z `cel.md`: nazwa celu, miernik i „Sukces wg twórcy”, jeśli jest.

   | Cel | Miernik |
   |---|---|
   | Wzrost | nowi obserwujący i zasięg z kont, które nie obserwują |
   | Rozgrzanie | odpowiedzi na story, wiadomości, zapisy |
   | Lista | liczba zapisów i wiadomości |
   | Launch | rozmowy sprzedażowe i sprzedaże |

2. **Mechanizm twórcy** na samej górze, bo to kręgosłup filarów:
   - gdy `biblia.md` ma „Unikalny mechanizm” (albo „Mechanizm” w sekcji Oferta): „MECHANIZM TWÓRCY (nazwany w Biblii - kręgosłup filarów, nie zmieniaj nazwy)” + kroki procesu z „06 Proces po zwrocie” w Historii twórcy;
   - gdy nie ma: „MECHANIZM TWÓRCY: NIENAZWANY. Wyprowadź go z historii twórcy (proces, wynik) i oferty (mechanizm, PRZED -> PO), zaproponuj nazwę i kroki, źródło: propozycja” + kroki procesu, jeśli są.
3. **Obecne filary** z `filary.md`: nazwa, waga, tematy. Gdy pliku nie ma: „brak - zaprojektuj od zera”.
4. **Pełna Biblia**, z DNA głosu i celem, według wagi z `../../start/references/zasady-pisania.md`. Długie pola bólu i cytaty awatara wystarczą w skrócie: do filarów nie trzeba wszystkich poziomów bólu słowo w słowo.

Język: rozmowa i pola opisowe (zasada, rola, zmiana) po polsku; nazwy filarów i tematy w „Języku treści” z Biblii (zasada 1 wspólnych zasad).

## Kontrola przed pokazaniem

Poprawiasz sam, zanim cokolwiek pokażesz:

- **Liczba filarów:** 3-5. Mniej niż 3 to za mało, ułóż jeszcze raz.
- **Suma wag:** dokładnie 100. Różnicę domykasz na filarze o największej wadze. Każda waga co najmniej 1.
- **Kręgosłup:** dokładnie jeden filar oznaczony jako kręgosłup. Gdy żaden, oznacz ten o nazwie najbliższej mechanizmowi, w ostateczności najcięższy.
- **Pokrycie LIFE:** licz je z pól „Obszar życia” filarów, nie z deklaracji. Mniej niż 3 z 4 = konto płaskie: popraw rozstawienie albo powiedz o tym twórcy przy wyniku.
- **Obszary** tylko z listy: Relacje, Tożsamość, Energia, Zarobki (najwyżej dwa na filar).
- **Typ** tylko z listy w `metoda.md`. Format tylko: voice over, mówione, karuzela.
- **Długość:** nazwa filaru krótka (do ok. 90 znaków), rola i pościg po jednym zdaniu, zasada jednym zdaniem, 5-8 tematów (nie więcej niż 10), 3-5 kroków mechanizmu (nie więcej niż 6).
- **Tematy:** każdy „moment - prawdziwy temat”. Hasło bez momentu przerabiasz albo wyrzucasz.
- **Styl:** tylko krótki dywiz, formy uniwersalne do twórcy, zero nazwisk i źródeł zewnętrznych.

## Plik `content-forge/filary.md`

Nagłówki „## Filar N: [nazwa] ([procent]%)” i linie „Typ”, „Format dominujący”, „Tematy”, „Pościg” są z `../../start/references/format-plikow.md`: nie zmieniaj ich, bo po nich inne umiejętności znajdują dane. Filary numerujesz od największej wagi.

```markdown
# Filary contentu: [nazwa marki]
Cel cyklu: [Wzrost | Rozgrzanie | Lista | Launch], ułożone DD.MM.RRRR

## Mechanizm
- Nazwa: [nazwa mechanizmu]
- Źródło: Biblia | propozycja
- Kroki:
  1. ...
  2. ...
  3. ...

## Zasada podziału
[jedno zdanie zasady]
- Historie z [N] z 4 obszarów życia: [pokryte obszary]

## Filar 1: [nazwa] ([procent]%)
- Typ: [zasięg | edukacja | Twoja historia | dowody | proces | oferta | do zapisu]
- Kręgosłup mechanizmu: tak
- Obszar życia: [np. Zarobki]
- Format dominujący: [voice over | mówione | karuzela]
- Rola: [jedno zdanie]
- Tematy:
  - [moment - prawdziwy temat]
  - ...
- Pościg (mechanizm w środku każdej treści z tego filaru): [jedno zdanie]
- Zmiana: [nowy | zachowany | waga z 20 na 45 | ...]

## Filar 2: [nazwa] ([procent]%)
...
```

Zasady zapisu:
- Linię „Kręgosłup mechanizmu: tak” ma tylko jeden filar. U pozostałych jej nie ma.
- W filarze-kręgosłupie „Pościg” opisuje, który krok mechanizmu pokazuje każdy temat; gdy nie ma czego dopisać, zostaw `-`.
- Gdy plik istniał: przed nadpisaniem pokaż, które filary znikają, które są nowe i jak zmieniły się wagi. Zapisujesz po zgodzie.
- Ręczne zmiany twórcy (nazwa, waga, tematy) wpisujesz w odpowiedni filar. Po zmianie wag pilnuj sumy 100. Najwięcej filarów w pliku: 7.
