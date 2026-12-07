---
name: dna-glosu
description: Analizuje teksty twórcy (posty, opisy, transkrypcje rolek) albo dokument o jego stylu i zapisuje DNA głosu, z którego piszą wszystkie umiejętności Content Forge. Użyj, gdy ktoś pisze „DNA głosu”, „naucz się, jak piszę”, „przeanalizuj mój styl”, „chcę pisać jak ta osoba”, wkleja swoje posty albo podaje plik z opisem swojego stylu.
---

# DNA głosu

DNA głosu to instrukcja stylu: rytm zdań, słownictwo, temperatura, sposób zaczynania i kończenia. Każda inna umiejętność dokleja ją do tekstu, więc treść brzmi jak twórca, a nie jak szablon. Wynik: `content-forge/dna-glosu.md`.

## Krok 1. Przeczytaj

- `../start/references/format-plikow.md` i `../start/references/zasady-pisania.md`.
- `content-forge/biblia.md`: nazwa marki i pole „Język treści” (reszta Biblii nie jest tu potrzebna).
- `content-forge/dna-glosu.md`, jeśli istnieje: aktywny styl i zapisane style.
- Metoda: `references/analiza.md`. Zapis i style: `references/zapis-i-style.md`.

## Krok 2. Zbierz materiał

Zapytaj jednym pytaniem, z czego robimy analizę. Domyślnie droga 1.

1. **Moje teksty.** Twórca wkleja swoje najlepsze posty, opisy albo transkrypcje rolek. Minimum 3, im więcej (do 20), tym dokładniejsza analiza.
2. **Inspiracje.** Posty osób, których stylem twórca chce się inspirować, z jego niszy albo spoza niej.
3. **Z dokumentu.** Tekst opisujący styl komunikacji: analiza głosu przygotowana przez asystenta AI, opis stylu, notatki o tonie, słownictwie, sposobie pisania.

Pliki (.txt, .md, .docx, .pdf) czytasz sam. Plik z tekstami twórcy to droga 1, plik z opisem stylu to droga 3. Gdy nie wiadomo, zapytaj.

Zasady materiału:
- Tekst krótszy niż ok. 20 znaków pomijasz. Bierzesz najwyżej 20 tekstów.
- Dokument poniżej ok. 100 znaków treści to za mało: poproś o więcej.
- Gdy „Język treści” w Biblii nie jest polski, powiedz wprost: wklej próbki w tym języku, własne albo twórców, którzy z Tobą rezonują. Polskie próbki dadzą polski rytm przełożony na obcy język, a to słychać od pierwszego zdania. Język zmienia się w Biblii.
- Gdy twórca ma i swoje teksty, i inspiracje: robisz dwie osobne analizy, które składają się w jeden styl.

## Krok 3. Analiza

Według `references/analiza.md`:
- droga 1 i 2: analiza tekstów (wariant „własne” albo „wzorcowe”), dziesięć pól;
- droga 3: analiza dokumentu, te same pola, zwięźlej.

Potem złóż **Instrukcję stylu** według `references/zapis-i-style.md`. Gdy aktywny styl ma już drugą połowę (np. są własne teksty, a teraz dochodzą inspiracje), nowa analiza zastępuje tylko swoją połowę, druga zostaje.

## Krok 4. Sprawdź przed pokazaniem

- Każde pole opisuje TEN styl konkretnie. Zdanie, które pasowałoby do każdego konta („angażujący ton”, „ciekawe hooki”), poprawiasz.
- Wszystko oparte wyłącznie na materiale. Niczego nie dopisujesz z domysłu.
- Cytowane zwroty są dosłowne i w języku oryginału.
- Podsumowanie ma 1-2 zdania.
- Analiza dokumentu: pole bez danych ma wpis „Brak danych w dokumencie”.
- Tylko krótki dywiz „-”.

## Krok 5. Pokaż wynik

W Markdownie, w tej kolejności:
1. **Mój głos** (albo **Inspiracja**): Ton głosu, Styl zdań, Hooki, CTA i zakończenia, Słownictwo, Formatowanie, Storytelling, Unikalne wzorce, Czego unikać, Podsumowanie.
2. **Instrukcja stylu**: blok, który inne umiejętności doklejają do każdego tekstu.
3. Jedno zdanie, czy materiału było dość (np. „3 posty, pełniejsze DNA da 8-10”).

## Krok 6. Zapisz

Zapytaj o nazwę stylu, z propozycją domyślną (np. „Mój styl”, „Styl mentora”, „Styl z niszy”). Zapisany styl staje się aktywny. Zapis według `references/zapis-i-style.md`:
- aktywny styl stoi na górze pliku, w sekcjach z `format-plikow.md`;
- poprzedni aktywny styl trafia do sekcji „Zapisane style” i można do niego wrócić;
- zanim nadpiszesz istniejący plik, pokaż, co się zmieni.

Twórca może też poprosić o przełączenie, zmianę nazwy albo usunięcie zapisanego stylu: zrób to w pliku i pokaż wynik.

Podaj ścieżkę: `content-forge/dna-glosu.md`.

## Krok 7. Następny krok

Jedno zdanie: gdy nie ma `filary.md`, poleć `filary`; gdy są, a brakuje profilu, poleć `profil-instagram`.
