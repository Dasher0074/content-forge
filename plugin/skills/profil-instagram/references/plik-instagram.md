# Plik `content-forge/instagram.md`

Jedna sekcja na krok. Każdy krok nadpisuje tylko swoją sekcję; pozostałe zostają. Nagłówków „## 01 …”, „## 02 …”, „## 03 …”, „## 04 …” nie zmieniaj, bo po nich `start` i inne umiejętności widzą, które kroki są zrobione. Pustą sekcję zostaw z `-`.

````markdown
# Instagram: [nazwa marki]
Ostatnia zmiana: DD.MM.RRRR

## 01 Audyt profilu
Audyt z DD.MM.RRRR, źródło: zrzut profilu | samo bio

### Pierwsze wrażenie - test 5 sekund
[2-3 zdania]

### Element po elemencie

#### Zdjęcie profilowe - [N]/5 | potrzebny zrzut
- Działa:
- Osłabia:
- Poprawka:

#### Nazwa profilu - [N]/5
- Działa:
- Osłabia:
- Poprawka:
- Proponowana wersja:

#### Bio - [N]/5
- Działa:
- Osłabia:
- Poprawka:
- Proponowana wersja:
  ```
  [4 linie]
  ```

#### Wyróżnienia - [N]/5 | potrzebny zrzut
#### Przypięte posty - [N]/5
#### Siatka - pierwsze 9 - [N]/5 | potrzebny zrzut
#### Link w bio - [N]/5
[te same linie co wyżej, bez „Proponowanej wersji”]

### Jedna zmiana na dziś
[jedno zdanie]

## 02 Biogram
- Wybrana wersja: [numer wersji | -]

### Wersja 1 - akcent na wynik ([N] / 150 znaków)
```
[4 linie]
```

### Wersja 2 - akcent na ból niszy ([N] / 150 znaków)
```
[4 linie]
```

### Wersja 3 - z mechanizmem ([N] / 150 znaków)
```
[4 linie]
```

### Nazwa profilu (pole wyszukiwania)
[Imię | fraza wyszukiwania]

## 03 Wyróżnione relacje

### 1. [nazwa] - START
- Okładka: [1-2 słowa] [, kolor: #......]
- Obietnica: [jedno zdanie]

#### Storyboard
KADR 1 - [akt]:
Na ekranie: …
Mówisz: …
Na nagraniu: …

### 2. [nazwa] - KIM JESTEM
...

## 04 Trzy przypięte posty

### Plan
#### KTO
- Temat:
- Hook:
- Wezwanie:
#### DOWÓD
- Temat:
- Hook:
- Wezwanie:
#### WEJŚCIE
- Temat:
- Hook:
- Wezwanie:

### Teksty
#### Post 1 - KTO
[pełny tekst]

#### Post 2 - DOWÓD (karuzela)
SLAJD 1: …
SLAJD 2: …

OPIS POD KARUZELĄ:
[opis]

#### Post 3 - WEJŚCIE
[pełny tekst]
````

Nagłówek wersji bio: „### Wersja [N] - [akcent na wynik | akcent na ból niszy | z mechanizmem | propozycja z audytu] ([N] / 150 znaków)”. Wersje są w blokach kodu, żeby enter między liniami przetrwał kopiowanie.

## Co nadpisuje który krok

| Akcja | Sekcja 01 | Sekcja 02 | Sekcja 03 | Sekcja 04 |
|---|---|---|---|---|
| Nowy audyt | nowa | nowe trzy wersje i nazwa, „Wybrana wersja: -” | bez zmian | nowy plan, „Teksty” kasowane |
| Wybór albo poprawka bio | bez zmian | zmiana wersji i wyboru | bez zmian | bez zmian |
| „Proponowana wersja” bio z audytu | bez zmian | wstawiona jako Wersja 1 („propozycja z audytu”) i wybrana, pozostałe wersje przesuwają się w dół | bez zmian | bez zmian |
| Nowy zestaw wyróżnień | bez zmian | bez zmian | nowy zestaw, stare storyboardy kasowane | bez zmian |
| Storyboard jednego wyróżnienia | bez zmian | bez zmian | tylko jego „Storyboard” | bez zmian |
| Nowy plan przypiętych | bez zmian | bez zmian | bez zmian | nowy plan, „Teksty” kasowane |
| Pełne teksty | bez zmian | bez zmian | bez zmian | nowe „Teksty” |

Gdy akcja kasuje coś, co już było (teksty przypiętych, storyboardy), uprzedź przed zapisem i zaproponuj, żeby twórca najpierw je skopiował.
