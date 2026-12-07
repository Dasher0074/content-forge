# Pliki Content Forge

Content Forge zapisuje wszystko jako zwykłe pliki Markdown w folderze `content-forge/`, w folderze, w którym pracujesz (bieżący katalog). Pliki czyta każda umiejętność, więc kolejne teksty powstają z tej samej wiedzy o marce.

Jedna marka = jeden folder. Agencja prowadząca kilka marek otwiera Claude Code (albo Codex) w folderze danego klienta, a każdy klient ma tam własny `content-forge/`.

## Układ

```
content-forge/
  biblia.md                 # Biblia marki: fundament, czyta ją każda umiejętność
  dna-glosu.md              # DNA głosu: jak twórca pisze i mówi
  filary.md                 # 3-5 filarów contentu z proporcjami
  cel.md                    # cel na bieżący cykl (miesiąc) i liczby z konta
  instagram.md              # audyt profilu, biogram, wyróżnione, przypięte posty
  sesje/RRRR-MM.md          # tematy z miesięcznej sesji
  plan/RRRR-MM.md           # kalendarz publikacji na miesiąc
  teksty/RRRR-MM-DD-krotki-tytul.md   # hooki, scenariusze, posty, sekwencje, historie
```

Zasady:
- Przed każdą pracą przeczytaj `biblia.md`, `dna-glosu.md`, `filary.md` i `cel.md`, jeśli istnieją. Brak pliku to nie błąd: pracuj na tym, co jest, a na końcu powiedz w jednym zdaniu, który plik poprawi wynik i jaką umiejętnością go zrobić.
- Gdy nie ma `biblia.md`, a umiejętność jej potrzebuje, zaproponuj najpierw `biblia-marki` (albo skróconą wersję: 5 pytań o niszę, odbiorcę, ofertę, historię i głos) zamiast zgadywać.
- Nowy plik w `teksty/` dostaje datę dzisiejszą i krótki tytuł z tematu (małe litery, myślniki, bez polskich znaków w nazwie pliku).
- Nigdy nie nadpisuj istniejącego pliku bez pokazania, co się zmieni. Biblię i filary aktualizuj sekcjami.
- Daty w treści zapisuj jako DD.MM.RRRR.

## biblia.md

Nagłówki trzymaj dokładnie takie jak niżej, bo po nich umiejętności znajdują dane. Puste pola zostaw z myślnikiem `-`.

```markdown
# Biblia marki: [imię albo nazwa marki]

## Podstawy
- Twórca: [imię albo nazwa, pod którą tworzy]
- Forma gramatyczna: żeńska | męska | marka (liczba mnoga)
- Tryb: marka osobista | agencja niszowa
- Język treści: polski | angielski | niemiecki | hiszpański

## Oferta w jednym zdaniu
Pomagam [KOMU] [OSIĄGNĄĆ WYNIK / ROZWIĄZAĆ PROBLEM] dzięki [USŁUGA].

## Nisza
- Mikronisza (kto + palący ból):
- Problem, który rozwiązuję:
- Dowód, że w niszy są pieniądze:
- Jedna usługa i jej wynik:
- Skąd przychodzę (czego nie da się skopiować):

## Unikalny mechanizm
[nazwa metody i jedno zdanie, jak działa]

## Awatar klienta
- Imię (fikcyjne):
- Wiek i sytuacja:
- Główny ból:
- Marzenie:
- Blokada:
- Język klienta (jego własne słowa, cytaty):
- Złota zasada (co naprawdę kupuje):
- Ból poziom 1 (powierzchnia, co mówi głośno):
- Ból poziom 2 (co z tego wynika w życiu albo firmie):
- Ból poziom 3 (czego się boi, o czym nie mówi):
- Gdzie bywa online:
- Co czyta, słucha, ogląda:

## Oferta
- Nazwa:
- Typ:
- Dla kogo:
- Mechanizm:
- Stan PRZED:
- Stan PO:
- Co zawiera:
- Cena:
- Czas trwania:
- Główna obiekcja:
- CTA:

## Cztery elementy wsparcia oferty
- Obietnica (wynik z liczbą i czasem):
- Gwarancja / odwrócenie ryzyka:
- Dowód albo wstępna oferta:
- Unikatowość (dlaczego ja):

## Historia twórcy
- 01 Scena startowa + kotwica czasu:
- 02 Ból i jego koszt:
- 03 Co czułam/czułem, czego nie mówiłam/mówiłem na głos:
- 04 Prawdziwy temat historii:
- 05 Punkt zwrotny:
- 06 Proces po zwrocie (3-5 kroków):
- 07 Wynik + lekcja:
- 08 Kiedyś myślałam/myślałem, teraz wiem:
- Misja:

## Styl i znak firmowy
- Styl nagrywania (podcast, ujęcia z domu, mini-vlog, surowo):
- Styl wizualny:
- Znak firmowy (ubiór, dodatki, wygląd, gest, dźwięk, detal w grafikach):
- Powtarzalny element kadru:
- Kolory:
- Czego nie robię (3 rzeczy):

## Pewniki i głos
- Kim jestem (czego jestem pewna/pewny):
- Komu pomagam:
- Co daję:
- Dowód:
- Głos marki w jednym zdaniu:
- Najodważniejsza opinia o branży:
```

Formę „-łam/-łem” w nagłówkach zostaw jak wyżej; w treści pól pisz formą twórcy.

Konwencje zapisu w `biblia.md`:
- Wartość wielowierszowa (poziomy bólu, cytaty klienta, kroki procesu) to wcięta podlista pod linią pola.
- Typ awatara (kobieta, mężczyzna, ogólny) w nawiasie w linii imienia, np. `- Imię (fikcyjne): Kasia (kobieta)`. Jeden główny awatar; kolejny dopisz jako drugą sekcję `## Awatar klienta 2`.
- Odmiana regionalna języka w nawiasie w linii „Język treści”, np. `- Język treści: hiszpański (Meksyk, swobodny)`.
- „Problem, który rozwiązuję” może być złożony z mikroniszy; wtedy twórca go potwierdza.

## dna-glosu.md

```markdown
# DNA głosu: [nazwa marki]
Źródło: [ile tekstów, jakie formaty, data analizy]

## Instrukcja stylu
[jeden blok, który wklejasz do każdego tekstu: rytm zdań, długość akapitów, słownictwo, temperatura, interpunkcja, emoji, zwroty do odbiorcy]

## Charakterystyczne zwroty
## Czego unikać
## Przykład akapitu w tym głosie
```

## filary.md

```markdown
# Filary contentu: [nazwa marki]

## Filar 1: [nazwa] ([procent]%)
- Typ: zasięg | edukacja | Twoja historia | dowody | proces | oferta | do zapisu
- Format dominujący:
- Tematy: [lista]
- Pościg (mechanizm w środku każdej treści z tego filaru):
```

## instagram.md

Sekcje `## 01 Audyt profilu`, `## 02 Biogram`, `## 03 Wyróżnione relacje`, `## 04 Przypięte posty`. Pełny szablon: `../../profil-instagram/references/plik-instagram.md`.

## cel.md

```markdown
# Cel na cykl: [miesiąc]
- Cel: wzrost | rozgrzanie | lista | launch
- Miernik:
- Start cyklu: DD.MM.RRRR, długość: [dni]
- Sukces wg twórcy:
- Liczby z konta na start: obserwujący, zasięg, odwiedziny profilu, interakcje (okres)
- Odbiorcy (ze statystyk): dominujący wiek, płeć, top miasta
```
