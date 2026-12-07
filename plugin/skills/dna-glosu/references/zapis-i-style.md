# Instrukcja stylu, plik i style

## Instrukcja stylu (blok doklejany do każdego tekstu)

Składasz ją z pól analizy, dokładnie w tej kolejności. Pomijasz linię, gdy pole jest puste albo ma „Brak danych w dokumencie”.

```
MÓJ STYL PISANIA: [Podsumowanie, własne]
Ton: [Ton głosu, własne]
Styl zdań: [Styl zdań, własne]
Hooki: [Hooki, własne]
Słownictwo: [Słownictwo, własne]
Formatowanie: [Formatowanie, własne]
UNIKAJ: [Czego unikać, własne]

INSPIRACJA STYLEM: [Podsumowanie, inspiracja]
Hooki wzorcowe: [Hooki, inspiracja]
Storytelling wzorcowy: [Storytelling, inspiracja]
```

Gdy jest tylko analiza własna, blok kończy się na „UNIKAJ”. Gdy jest tylko inspiracja, blok zaczyna się od „INSPIRACJA STYLEM”.

Inne umiejętności czytają ten blok jako „DNA GŁOSU TWÓRCY: pisz dokładnie TYM stylem - rytm, słownictwo, temperatura”.

## Plik `content-forge/dna-glosu.md`

Górna część to aktywny styl, w sekcjach z `../../start/references/format-plikow.md`. Nagłówków nie zmieniaj, bo po nich inne umiejętności znajdują dane.

```markdown
# DNA głosu: [nazwa marki z Biblii]
Źródło: [np. 8 własnych postów + 4 posty wzorcowe, analiza z DD.MM.RRRR]
Aktywny styl: [nazwa stylu]

## Instrukcja stylu
[blok z sekcji wyżej]

## Charakterystyczne zwroty
[Słownictwo z analizy własnej: zwroty jako lista, dosłownie, w języku oryginału]

## Czego unikać
[Czego unikać z analizy własnej, jako lista]

## Przykład akapitu w tym głosie
> [dosłowny fragment jednego z WŁASNYCH tekstów twórcy, 3-6 zdań, najbardziej typowy dla tego stylu; nie piszesz go od nowa]

## Pełna analiza

### Mój głos
- Ton głosu:
- Styl zdań:
- Hooki:
- CTA i zakończenia:
- Słownictwo:
- Formatowanie:
- Storytelling:
- Unikalne wzorce:
- Czego unikać:
- Podsumowanie:

### Inspiracja
[te same pola, gdy była analiza tekstów wzorcowych]

## Zapisane style

### [nazwa stylu] (własny + inspiracja, DD.MM.RRRR)
[jego Instrukcja stylu i Pełna analiza]
```

Zasady:
- „Przykład akapitu” bierzesz z własnych tekstów twórcy. Gdy styl powstał tylko z dokumentu albo tylko z inspiracji, a dokument nie zawiera przykładu, zostaw `-`.
- Teksty, z których powstała analiza, nie trafiają do pliku. W „Źródło” podajesz ich liczbę i rodzaj.
- Gdy sekcja nie ma danych, zostaw `-`.

## Style

Twórca może mieć kilka stylów (np. „Mój styl”, „Styl mentora”, „Styl z niszy”). Jeden jest aktywny i to z niego piszą wszystkie umiejętności.

- **Nowa analiza.** Łączy się z aktywnym stylem: analiza własna (albo z dokumentu) zastępuje „Mój głos”, analiza wzorcowa zastępuje „Inspirację”, druga połowa zostaje. Wynik zapisujesz jako styl z nazwą od twórcy.
- **Zapis.** Nowy styl staje się aktywny i trafia na górę pliku. Poprzedni aktywny przenosisz w całości do „Zapisane style”.
- **Przełączenie.** Wybrany styl z „Zapisane style” idzie na górę, dotychczasowy aktywny schodzi do „Zapisane style”.
- **Zmiana nazwy.** Zmieniasz nazwę w nagłówku stylu (i w linii „Aktywny styl”, jeśli to aktywny).
- **Usunięcie.** Przed usunięciem zapytaj: „Usunąć styl [nazwa]?”. Gdy usuwasz aktywny, aktywny staje się pierwszy z zapisanych; gdy nie ma żadnego, plik zostaje bez stylu.

Zanim nadpiszesz plik, pokaż w 2-3 punktach, co się zmieni.
