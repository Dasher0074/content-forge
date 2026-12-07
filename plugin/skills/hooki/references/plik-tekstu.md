# Plik tekstu do tematu

Jeden temat = jeden plik `content-forge/teksty/RRRR-MM-DD-krotki-tytul.md`. Kolejne umiejętności dopisują do niego swoje sekcje, więc hook, scenariusz i opis posta leżą razem i każda umiejętność pisze DO tego, co już jest.

## Nazwa i miejsce

- Data w nazwie: dzisiejsza (dzień założenia pliku), zgodnie z `../start/references/format-plikow.md`. Data publikacji z planu jest w sekcji `## Temat`.
- Krótki tytuł z tematu: małe litery, myślniki, bez polskich znaków, 3-6 słów (np. `2026-03-02-8400-zl-z-listy-47-osob.md`).

## Jak znaleźć plik tematu

Szukaj w `content-forge/teksty/` po temacie: nazwa pliku, nagłówek `#`, pole „Temat” w sekcji `## Temat`. Gdy pasuje kilka plików albo żaden wyraźnie, pokaż krótką listę i zapytaj który. Gdy żaden, załóż nowy.

## Sekcje i ich właściciele

Sekcje zawsze w tej kolejności:

| Sekcja | Kto zapisuje |
|---|---|
| `# [temat w kilku słowach]` | ten, kto zakłada plik |
| `## Temat` | ten, kto zakłada plik (zwykle `hooki`) |
| `## Hooki` | `hooki` |
| `## Scenariusz rolki` | `scenariusz-rolki` |
| `## Opis posta` | `post` (opis pod rolkę albo post tekstowy) |
| `## Karuzela` | `post` (slajdy karuzeli) |
| `## Story` | `post` (sekwencja story) |

Zasady:
- Każda umiejętność zmienia tylko swoją sekcję. Resztę pliku zostawia co do znaku.
- Nowa sekcja trafia na swoje miejsce w kolejności (np. `## Hooki` po `## Temat`, przed `## Scenariusz rolki`), nawet gdy dalsze sekcje już są.
- Sekcja już istnieje: pokaż, co się zmieni, i zastąp ją dopiero po zgodzie twórcy.
- Wewnątrz sekcji używaj nagłówków `###` i niżej, nigdy `##`, żeby granice sekcji były jednoznaczne.
- Gdy plik zakłada inna umiejętność niż `hooki`, `## Temat` może mieć mniej pól. Brakujące pola dopisuje ten, kto je zna.

## Sekcja `## Temat`

```markdown
## Temat
- Temat: [tytuł roboczy, dokładnie jak w sesji albo w planie]
- Filar: [nazwa] | -
- Format: [Reel/TikTok | Karuzela | Post tekstowy | Stories | LinkedIn | Live]
- Typ posta: [Edukacyjny | Case Study | Backstage | Hot Take | Cross | Storytelling] | -
- Data publikacji: DD.MM.RRRR | -
- Skąd: sesje/RRRR-MM.md, temat N | plan/RRRR-MM.md | rozmowa
- Idea: [1 zdanie] | -
- Ocena z sesji: [X]/12 - [komentarz z sesji] | -
- Wskazówki twórcy: [kontekst, liczby, historia, czego nie pisać] | -
```

Wskazówki twórcy mają pierwszeństwo przed wszystkim innym w każdej umiejętności, która czyta plik.

## Sekcja `## Hooki`

```markdown
## Hooki
Ustawienia: format [..] · ton [..] · cel [..] · odwaga [..] · typ [..] · perspective shift [..]

### Hook 1 (top hook)
> [tekst hooka]
- Typ: [..] · Kategoria historii: [..] · Perspective shift: [..]
- Ocena: [X]/10 · Odwaga: [Bold | Medium | Soft] · Podanie dalej: [Wysoka | Średnia | Niska]
- Formuła: [element] · [obietnica] · [napięcie: TYP]
- Napis na wideo: [4-8 słów, tylko Reel/TikTok]
- Tekst okładki: [2-5 słów, tylko Reel/TikTok]
- Komentarz: [konkretna słabość albo sugestia]

### Hook 2
...

### Podsumowanie hooków
- Top hook: [nr]
- Odwaga: Bold [X], Medium [X], Soft [X] (siła [X]%)
- Sugestia: [...] | -

### Strategia testowania
1. TEST 1 - Zasięg: hook [nr] - [powód]
2. TEST 2 - Sharing: hook [nr] - [powód]
3. TEST 3 - Baseline: hook [nr] - [powód]
- Metryka: [...]
- Czas testu: [...]
- Sygnał wygranej: [...]
- Pro tip: [...]

### Wybór
- Wybrany hook: [nr]
- Wynik testu: [CTR, wyświetlenia, notatka] | -
- Zadziałał: tak | nie | -
```

- „Wybrany hook” na start = top hook. Gdy twórca wybierze inny, zmień tylko tę linię. Z tej linii `scenariusz-rolki` i `post` biorą hook (z napisem na wideo i tekstem okładki).
- „Wynik testu” i „Zadziałał” uzupełnia twórca po publikacji (albo mówi to w rozmowie). Hooki z „Zadziałał: tak” są wzorem energii przy kolejnych hookach.
