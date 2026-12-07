# Parametry posta

Odpowiedniki pól formularza. Pytasz tylko o to, czego nie ma w plikach. Przy każdym pytaniu podajesz propozycję domyślną.

## Podstawowe

### 1. Temat

Wymagany, co najmniej 10 znaków. Przykład: „Moja klientka zamknęła współpracę za 3500 zł - z 47 obserwującymi”.

### 2. Hook albo pierwsze zdanie (opcjonalnie)

- W `## Hooki` pliku tematu jest linia „Wybrany hook: [nr]” albo twórca wpisał hook: używasz go bez zmian.
- W `## Hooki` jest kilka hooków, a linii wyboru brak: zapytaj, który, i zaproponuj top hook.
- Brak hooka: piszesz go sam według formuły ELEMENT + OBIETNICA + NAPIĘCIE. Przykład krótkiego hooka: „47 obserwujących. 3500 zł. Zero reklam.”

### 3. Filar contentu

Z pola „Filar” w `## Temat` albo z `filary.md`. Bez filarów: „Ogólny” (i jedno zdanie na końcu, że `filary` poprawią wynik).

### 4. Format

| Format | Co powstaje | Sekcja w pliku |
|---|---|---|
| Opis pod rolkę albo post tekstowy (Instagram, LinkedIn) | Pełny tekst w 5 częściach, gotowy do wklejenia | `## Opis posta` |
| Karuzela (Instagram) | Tekst slajd po slajdzie | `## Karuzela` |
| Story (1-3 slajdy) | Krótkie slajdy, maks. 50 słów razem | `## Story` |

Domyślnie według pola „Format” w `## Temat`: Karuzela - karuzela, Stories - story, Reel/TikTok, Post tekstowy, LinkedIn - opis pod rolkę albo post tekstowy. Gdy w pliku jest `## Scenariusz rolki`, domyślnie piszesz opis pod tę rolkę.

Pełny skrypt rolki pisze `scenariusz-rolki`, nie ta umiejętność.

## Zaawansowane

### 5. Dominanta E-E-I

Najskuteczniejszy post zawiera wszystkie 3 elementy E-E-I. Ten wybór decyduje tylko, co DOMINUJE (60/20/20).

- Zbalansowana (domyślnie): balansujesz Edukację, Emocję i Inspirację w równych proporcjach (33/33/33). Wszystkie 3 elementy MUSZĄ być obecne.
- Edukacja (60%): framework albo how-to jako rdzeń, ALE wpleć historię (emocja) i dowód transformacji (inspiracja). Wszystkie 3 elementy MUSZĄ być obecne.
- Emocja (60%): historia albo wrażliwość jako rdzeń, ALE z konkretnym tipem (edukacja) i motywacją do zmiany (inspiracja). Wszystkie 3 elementy MUSZĄ być obecne.
- Inspiracja (60%): case study albo transformacja jako rdzeń, ALE z tipem do wdrożenia (edukacja) i emocjonalnym wciągnięciem (emocja). Wszystkie 3 elementy MUSZĄ być obecne.

### 6. Styl

- Auto (domyślnie): dobierasz według tematu i tonu (podpowiedzią jest „Styl nagrywania” z Biblii).
- Podcast: ekspercki, uporządkowany, pewny siebie, dane i frameworki.
- Home: ciepły, bliski, jak rozmowa z kimś bliskim.
- Raw: surowy, bezkompromisowy, zero filtrów, brutalna prawda.

### 7. Perspective Shift

- Brak (domyślnie): sam dodajesz subtelny Perspective Shift do co najmniej 1 punktu wartości.
- Odwrotność: „Chcesz X? Przestań robić X.”
- Ukryta Prawda: to, co branża ukrywa.
- Analogia z innego świata.
- Timeline Shift: przyszłość albo przeszłość.
- Perspektywa Klienta.
- Brutal Truth: bezkompromisowa prawda.

Wybrany typ wplatasz w punkt wartości 2 albo 3, nie jako osobną część.

### 8. Typ CTA

Auto (domyślnie), komentarz, DM, link w bio, zapisz, udostępnij, bez CTA. Brzmienie każdego typu jest w `metoda-post.md`.

Auto, gdy jest kontekst tematu (plik tematu, plan, sesja): utrzymaj spójność. Jeśli w idei tematu, wskazówkach albo komentarzu do tematu jest już sugestia CTA (np. „napisz w DM”, „zapisz”, „komentarz”), użyj DOKŁADNIE tej. Nie wymyślaj innej. Bez sugestii dobierz najlepszy typ do tematu i formatu.

Każde CTA podlega zasadzie „CTA tylko z faktów” z `zasady-haka-historii-cta.md`.

### 9. Długość

| Długość | Słowa | Punkty wartości |
|---|---|---|
| Krótki | 50-100 | 2-3 |
| Standardowy (domyślnie) | 100-200 | 3-5 |
| Rozbudowany | 200-400 | 5-7 |
| Epic | 400+ (mini-artykuł) | 7+ |

### 10. Dodatkowy kontekst

Np. „Klientka jest fizjoterapeutką, miała 47 obserwujących, zamknęła współpracę w 3 tygodnie”. Bierzesz go dosłownie jako materiał.

## Co już wiemy o tym temacie

Zanim zaczniesz pisać, zbierz z pliku tematu (i z `plan/`, `sesje/`) to, co już istnieje, w tej kolejności ważności:

1. Wskazówki twórcy (pole „Wskazówki twórcy” w `## Temat`, notatki przy temacie w planie): mają pierwszeństwo przed wszystkim innym.
2. `## Scenariusz rolki`: skrypt rolki jest już napisany. Piszesz DO niego, nie obok: opis mówi to samo co nagranie (ta sama myśl, ten sam hook, to samo CTA), ale go nie przepisuje, tylko rozwija.
3. Szkielet historii z odpowiedzi twórcy: plik `teksty/*-historia-*.md` o tym temacie (zapisuje go `storytelling`), razem z jego dosłownymi odpowiedziami.
4. Wybrany hook, napis na wideo i tekst okładki z `## Hooki`.
5. Temat, filar, format, typ posta, CTA, opis roboczy.
6. Idea tematu i ocena albo komentarz do tematu z sesji.

To już istnieje. Piszesz DO tego, nie obok. Nie powtarzasz dosłownie, rozwijasz.

## Zasada iteracji (poprawki)

Gdy twórca poprawia istniejący tekst, bierzesz wersję z pliku (z jego ręcznymi zmianami) i jego uwagi.

To NIE jest nowy post. Poprawki twórcy w tej wersji są obowiązujące: zachowaj je co do słowa, chyba że uwagi każą inaczej. Zmień tylko to, czego wymagają uwagi. Resztę zostaw jak jest. Nie zmieniaj tematu, hooka ani struktury bez wyraźnego powodu w uwagach.
