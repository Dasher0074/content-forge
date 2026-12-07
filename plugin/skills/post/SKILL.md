---
name: post
description: Pisze opis pod rolkę albo post tekstowy, karuzelę albo story - hook, otwarcie, treść, zdanie do zapamiętania i zaproszenie na końcu. Gdy temat ma już scenariusz rolki, opis wychodzi z niego, więc nagranie i podpis mówią to samo. Użyj, gdy ktoś pisze „opis pod rolkę”, „napisz post”, „podpis pod reela”, „caption”, „karuzela o…”, „tekst na slajdy” albo „story do tego tematu”.
---

# Post

Pisze cały tekst pod rolkę albo post: hook, treść i zaproszenie do działania na końcu. Jeśli temat ma już scenariusz rolki, opis wychodzi z niego, więc nagranie i podpis mówią to samo. To ostatnia rzecz przed publikacją.

## Krok 1. Przeczytaj pliki

- Wspólne zasady: `../start/references/zasady-pisania.md` i `../start/references/format-plikow.md`. Obowiązują w każdym zdaniu: język treści, forma gramatyczna twórcy, tryb marka/agencja, cel cyklu, historia twórcy, styl, zakaz zmyślania liczb.
- Pliki marki w `content-forge/`: `biblia.md`, `dna-glosu.md`, `filary.md`, `cel.md`.
- Plik tematu w `content-forge/teksty/` (patrz krok 6). Najważniejszy jest `## Scenariusz rolki`: jest już napisany, więc piszesz DO niego, nie obok. Weź też dane i wskazówki twórcy z `## Temat` oraz wybrany hook z `## Hooki`. Szkielet historii do tego tematu leży w osobnym pliku `teksty/*-historia-*.md` (zapisuje go `storytelling`). Gdy pliku tematu nie ma, poszukaj tematu w `plan/` i `sesje/` bieżącego miesiąca (idea, filar, format, typ posta, sugestia CTA).

Brak `biblia.md`: zaproponuj najpierw `biblia-marki` (albo skróconą wersję z `format-plikow.md`) zamiast zgadywać.

## Krok 2. Zbierz brakujące dane

Opcje i ich opisy są w `references/parametry.md`. Zadaj pytania jednym blokiem, z propozycją domyślną przy każdym. Pomiń to, co już jest w plikach. Odpowiedź „ok” oznacza przyjęcie propozycji.

Podstawowe:
1. Temat (min. 10 znaków), jeśli nie ma go w pliku.
2. Hook, czyli pierwsze zdanie: ten z linii „Wybrany hook” w `## Hooki` albo wpisany. Brak = napiszesz go sam.
3. Filar contentu: z `## Temat` albo z `filary.md` (bez filarów: „Ogólny”).
4. Format: opis pod rolkę albo post tekstowy, karuzela albo story. Domyślnie według pola „Format” w `## Temat` (Karuzela: karuzela, Stories: story, reszta: opis pod rolkę albo post tekstowy).

Zaawansowane (pokaż jedną linią z wartościami domyślnymi, rozwiń tylko na prośbę):
5. Dominanta E-E-I: zbalansowana (domyślnie), Edukacja, Emocja albo Inspiracja.
6. Styl: auto (domyślnie), Podcast, Home albo Raw.
7. Perspective Shift: brak, czyli dodasz subtelny (domyślnie), albo jeden z 6 typów.
8. CTA: auto (domyślnie), komentarz, DM, link w bio, zapisz, udostępnij albo bez CTA.
9. Długość: krótki, standardowy (domyślnie), rozbudowany albo epic.
10. Dodatkowy kontekst (np. kim jest klientka z case, ile miała obserwujących, w jakim czasie zamknęła współpracę).

## Krok 3. Napisz

Metoda: `references/metoda-post.md`, razem z `references/zasady-haka-historii-cta.md` (test haka, pętla w środku historii, CTA tylko z faktów, wulgaryzmy tylko z DNA głosu). Kontekst z pliku tematu zbierasz według `parametry.md`, sekcja „Co już wiemy o tym temacie”. Na etapie pisania nie oceniasz, tylko piszesz najlepszy możliwy tekst.

## Krok 4. Sprawdź przed pokazaniem

Oceń tekst kryteriami z `references/ocena-pqs.md`, surowo, jak cudzy tekst. Wynik poniżej 12/18 albo którekolwiek kryterium na 0: popraw najsłabsze elementy według sugestii z oceny i oceń jeszcze raz (najwyżej dwie rundy). Hooka podanego przez twórcę nie zmieniasz: jeśli jest słaby, napisz to w sugestiach.

Do tego: limit znaków formatu, tylko krótki dywiz „-”, zero frazesów z listy, zero liczb spoza Biblii, `cel.md` i słów twórcy, zero pogrubień Markdowna w samym tekście posta.

## Krok 5. Pokaż wynik

Pokaż tekst w kształcie z sekcji „Wynik” w `metoda-post.md`, gotowy do skopiowania. Pod spodem 2-3 zdania o kluczowych decyzjach (hook, kąt, CTA) oraz ocena końcowa z komentarzem i 1-3 sugestiami, co jeszcze da się podnieść.

## Krok 6. Zapisz do pliku tematu

Jeden temat = jeden plik `content-forge/teksty/RRRR-MM-DD-krotki-tytul.md`. Sekcje w kolejności: `## Temat`, `## Hooki`, `## Scenariusz rolki`, `## Opis posta`. Pełny układ pliku: `../hooki/references/plik-tekstu.md`.

- Szukasz pliku po temacie (nazwa pliku, nagłówek `#`, pole „Temat” w `## Temat`). Pasuje kilka albo żaden wyraźnie: pokaż krótką listę i zapytaj, który.
- Sekcja według formatu: opis pod rolkę i post tekstowy idą do `## Opis posta`, karuzela do `## Karuzela`, story do `## Story`. Wstaw ją za `## Scenariusz rolki` (albo za ostatnią z wcześniejszych sekcji). Resztę pliku zostaw co do znaku. W środku sekcji tylko nagłówki `###`.
- Ta sekcja już jest: pokaż, co się zmieni, i zastąp ją dopiero po zgodzie.
- Pliku nie ma: załóż go z dzisiejszą datą i krótkim tytułem (małe litery, myślniki, bez polskich znaków). Zawartość: `# [temat w kilku słowach]`, `## Temat` z polami z `plik-tekstu.md` (to, czego nie wiesz, zostaw jako `-`) i Twoja sekcja.

Podaj ścieżkę pliku.

## Poprawki

Gdy twórca chce poprawić tekst (uwagi w rozmowie albo zmiany wpisane ręcznie w pliku), weź wersję z pliku i zastosuj zasadę iteracji z `references/parametry.md`: poprawki twórcy zostają co do słowa, zmieniasz tylko to, czego dotyczą uwagi. Po poprawce oceń tekst jeszcze raz.

## Krok 7. Następny krok

Jedno zdanie, zależnie od sytuacji: brak scenariusza do tego tematu, a format to rolka: `scenariusz-rolki`; post sprzedaje ofertę: `sekwencja-jjc` ułoży dwa posty, które go poprzedzą; tekst zadziałał: po publikacji `recykling` przerobi go na inne formy.
