---
name: scenariusz-rolki
description: Pisze scenariusz rolki do tematu - co mówisz, w jakiej kolejności, ile to trwa i co widać na ekranie bez dźwięku. Trzy tryby - pełny scenariusz z oceną jakości, skrypt punktowy do mówienia własnymi słowami i voice over (24 linie tekstu na ekranie, bez mówienia). Użyj, gdy ktoś pisze „scenariusz rolki”, „skrypt do reela”, „co mam powiedzieć w rolce”, „rozpisz rolkę”, „rolka bez mówienia” albo „rolka z tekstem na ekranie”.
---

# Scenariusz rolki

Zamienia temat i hook w scenariusz, z którego nagrywasz: co mówisz, w jakiej kolejności, ile to trwa i co widać na ekranie bez dźwięku. Ze scenariuszem nagrywasz kilka razy szybciej niż z samego tematu. Najlepiej robić go w dniu nagrywania, nie wcześniej.

## Krok 1. Przeczytaj pliki

- Wspólne zasady: `../start/references/zasady-pisania.md` i `../start/references/format-plikow.md`. Obowiązują w każdym zdaniu scenariusza: język treści, forma gramatyczna twórcy, tryb marka/agencja, cel cyklu, historia twórcy, styl, zakaz zmyślania liczb.
- Pliki marki w `content-forge/`: `biblia.md`, `dna-glosu.md`, `filary.md`, `cel.md`. DNA głosu decyduje, JAK twórca mówi, bo to scenariusz mówiony. Z Biblii weź też „Styl nagrywania”, „Znak firmowy” i „Powtarzalny element kadru”: ten element jest w każdym nagraniu, więc uwzględnij go w opisach kadrów.
- Plik tematu w `content-forge/teksty/` (patrz krok 6). Jego sekcje (`## Temat` z wskazówkami twórcy, `## Hooki`, `## Opis posta`) to kontekst: piszesz DO nich, nie obok. Szkielet historii do tego tematu leży w osobnym pliku `teksty/*-historia-*.md` (zapisuje go `storytelling`). Gdy pliku tematu nie ma, poszukaj tematu w `plan/` i `sesje/` bieżącego miesiąca (idea, filar, format, typ posta, sugestia CTA).

Brak `biblia.md`: zaproponuj najpierw `biblia-marki` (albo skróconą wersję z `format-plikow.md`) zamiast zgadywać.

## Krok 2. Zbierz brakujące dane

Opcje i ich opisy są w `references/parametry.md`. Zadaj pytania jednym blokiem, z propozycją domyślną przy każdym. Pomiń to, co już jest w plikach. Odpowiedź „ok” oznacza przyjęcie propozycji.

1. Tryb: pełny scenariusz (domyślnie), skrypt punktowy albo voice over.
2. Temat (min. 10 znaków), jeśli nie ma go w pliku.
3. Hook: ten z linii „Wybrany hook” w `## Hooki` (z napisem na wideo i tekstem okładki) albo wpisany. Brak = napiszesz go sam.
4. Format rolki: jeden z 10. Zaproponuj najlepszy według tematu, filaru i dominanty (reguły w `parametry.md`) i dodaj jedno zdanie „dlaczego”.
5. Długość: 30, 45 (domyślnie), 60, 90, 120 albo 180 sekund.
6. Styl nagrania: do kamery (domyślnie), voiceover + B-roll albo talking head + tekst na ekranie.
7. Dominanta E-E-I: zbalansowana (domyślnie), Edukacja, Emocja albo Inspiracja.
8. CTA: auto (domyślnie), komentarz, DM, link w bio, zapisz, obserwuj, udostępnij albo bez CTA.
9. Dodatkowy kontekst: case, konkretna sytuacja, wskazówki.

Voice over używa tylko tematu (momentu z życia), hooka, CTA i kontekstu. Kontekst jest tu prawdą historii: gdy w temacie i w historii twórcy z Biblii brakuje konkretów (co się stało, co zostało zrobione, co z tego wyszło), dopytaj o nie przed pisaniem. Ten format działa, bo jest szczery.

## Krok 3. Napisz

Metoda według trybu:
- pełny scenariusz: `references/metoda-pelny-scenariusz.md`,
- skrypt punktowy: `references/metoda-skrypt-punktowy.md`,
- voice over: `references/metoda-voice-over.md`.

W każdym trybie stosuj też `references/zasady-haka-historii-cta.md` (test haka, pętla w środku historii, CTA tylko z faktów, wulgaryzmy tylko z DNA głosu). Na etapie pisania nie oceniasz, tylko piszesz najlepszy możliwy scenariusz.

## Krok 4. Sprawdź przed pokazaniem

- Pełny scenariusz: oceń go kryteriami z `references/ocena-rsq.md`, surowo, jak cudzy tekst. Wynik poniżej 12/18 albo którekolwiek kryterium na 0: popraw najsłabsze wymiary według wskazówek z oceny i oceń jeszcze raz (najwyżej dwie rundy). Hooka podanego przez twórcę nie zmieniasz: jeśli jest słaby, napisz to w sugestiach.
- Voice over: kontrola z `metoda-voice-over.md` (7 testów, lista frazesów, punkt zwrotny z widoczną czynnością, liczby linii 7/7/5/2/2/1). Każdą linię, która nie przechodzi, przepisz przed pokazaniem.
- Skrypt punktowy: ten tryb nie ma oceny jakości. Sprawdź tylko zasady z metody (punkty hasłowe do 15 słów, zamknięcie bez pytajnika, co najmniej jedna notatka reżyserska pod wybrany format).
- Każdy tryb: tylko krótki dywiz „-”, zero frazesów z listy, zero liczb spoza Biblii, `cel.md` i słów twórcy.

## Krok 5. Pokaż wynik

Pokaż scenariusz w kształcie z sekcji „Wynik” danej metody. Pod spodem 2-3 zdania: dlaczego ten format i ten hook. Przy pełnym scenariuszu dodaj ocenę końcową z komentarzem i 1-3 sugestiami, co jeszcze da się podnieść.

## Krok 6. Zapisz do pliku tematu

Jeden temat = jeden plik `content-forge/teksty/RRRR-MM-DD-krotki-tytul.md`. Sekcje w kolejności: `## Temat`, `## Hooki`, `## Scenariusz rolki`, `## Opis posta`. Pełny układ pliku: `../hooki/references/plik-tekstu.md`.

- Szukasz pliku po temacie (nazwa pliku, nagłówek `#`, pole „Temat” w `## Temat`). Pasuje kilka albo żaden wyraźnie: pokaż krótką listę i zapytaj, który.
- Plik jest: wstaw `## Scenariusz rolki` po `## Hooki` (albo po `## Temat`, gdy hooków nie ma), przed dalszymi sekcjami. Resztę pliku zostaw co do znaku. W środku sekcji tylko nagłówki `###`.
- W pliku jest już scenariusz: pokaż, co się zmieni, i zastąp go dopiero po zgodzie.
- Pliku nie ma: załóż go z dzisiejszą datą i krótkim tytułem (małe litery, myślniki, bez polskich znaków). Zawartość: `# [temat w kilku słowach]`, `## Temat` z polami z `plik-tekstu.md` (to, czego nie wiesz, zostaw jako `-`; „Format: Reel/TikTok”) i Twoja sekcja.

Podaj ścieżkę pliku.

## Poprawki

Gdy twórca chce poprawić scenariusz (uwagi w rozmowie albo zmiany wpisane ręcznie w pliku), weź wersję z pliku i zastosuj zasadę iteracji z `references/parametry.md`: poprawki twórcy zostają co do słowa, zmieniasz tylko to, czego dotyczą uwagi. Pełny scenariusz po poprawce oceń jeszcze raz.

## Krok 7. Następny krok

Jedno zdanie: `post` napisze opis pod tę rolkę ze scenariusza, więc nagranie i podpis powiedzą to samo.
