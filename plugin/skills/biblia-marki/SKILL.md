---
name: biblia-marki
description: Biblia marki w Content Forge, czyli wywiad sekcja po sekcji, który zapisuje do content-forge/biblia.md niszę, ofertę w jednym zdaniu, awatara klienta z trzema poziomami bólu, historię twórcy, ofertę, znak rozpoznawczy i głos. Użyj na „zróbmy Biblię”, „Biblia marki”, „oferta w jednym zdaniu”, „uzupełnij awatara”, „wczytaj opis klienta z pliku”, gdy brakuje biblia.md albo twórca wkleja opis oferty, stronę lub notatki o marce.
---

# Biblia marki

Biblia to fundament: z niej każda umiejętność Content Forge wie, do kogo pisze, co obiecuje, jakimi słowami mówi klient i jaką historię ma twórca. Bez niej teksty zgadują i wychodzą ogólniki.

## Krok 1. Przeczytaj pliki i wybierz ścieżkę

Przeczytaj:
- `../start/references/format-plikow.md`: szablon `biblia.md`; nagłówki i linie pól zostają dokładnie takie,
- `../start/references/zasady-pisania.md`: zasady wspólne,
- `references/przewodnik-pol.md`: pytania, podpowiedzi i przykłady do każdego pola, kolejność wywiadu, rdzeń i pogłębienia,
- `content-forge/biblia.md`, jeśli istnieje.

Metody: `references/oferta-w-jednym-zdaniu.md`, `references/trzy-poziomy-bolu.md`, `references/metoda-historii.md`, `references/import-awatara.md`.

| Sytuacja | Ścieżka |
|---|---|
| Brak `biblia.md` | Zapytaj: wersja szybka (rdzeń teraz, reszta później), pełna (cała Biblia, ok. 30-45 minut) czy są gotowe materiały do wklejenia. Domyślnie: szybka. |
| Biblia częściowa | Pokaż stan (Krok 7) i zaproponuj jeden następny blok: najpierw brakujące pola rdzenia, potem Historia, potem pogłębienia. |
| Prośba o jedną sekcję („uzupełnij awatara”, „poprawmy ofertę”) | Pokaż obecne wartości tej sekcji i pytaj tylko o nią. |
| Wklejony tekst albo plik | Krok 3, potem dopytaj o braki. |

**Wersja szybka (rdzeń)**, pięć bloków:
1. Podstawy: tryb, twórca, forma gramatyczna, język treści.
2. Nisza: mikronisza (kto + palący ból), jedna usługa i jej wynik, oferta w jednym zdaniu.
3. Awatar: główny ból, ból poziom 1, język klienta.
4. Oferta: nazwa, stan PO, CTA.
5. Historia i głos: punkt zwrotny, głos marki w jednym zdaniu.

**Wersja pełna:** 0 Podstawy, 01 Nisza, 02 Historia, 03 Znak rozpoznawczy, 04 Awatar klienta, 05 Wiarygodność, 06 Oferta. Filary to osobna umiejętność `filary`.

## Krok 2. Podstawy

Zawsze pierwsze, gdy ich brak. Jeden blok: tryb (marka osobista eksperta albo profil niszowej agencji, z krótkim opisem obu), imię lub nazwa, forma gramatyczna, język treści. Formy nie zgadujesz z imienia, tylko pytasz. Tryb ustala, które podpowiedzi i przykłady pokazujesz w każdej sekcji (M albo A w przewodniku).

## Krok 3. Gotowe materiały

Gdy twórca wkleja opis klienta, ofertę, stronę albo notatki, albo podaje plik: postępuj według `references/import-awatara.md`.
- Najpierw wyciągnij. Przepisujesz, nie streszczasz: słowa, cytaty i liczby z materiału trafiają do pól w całości. Niczego nie dopisujesz.
- Pokaż, co wyciągnięte i skąd. Pola już wypełnione w Biblii zostają; różnice pokaż osobno, decyduje twórca.
- Potem dopytuj tylko o braki, zaczynając od rdzenia.

## Krok 4. Wywiad sekcja po sekcji

Prowadzisz blokami z `references/przewodnik-pol.md` (1A, 1B, 1C…). Jeden blok = jedna wiadomość.

W każdym bloku:
- przy każdym polu jedno zdanie podpowiedzi, 2-4 pytania pomocnicze i jeden przykład z trybu twórcy;
- pole, które już jest w pliku albo padło wcześniej w rozmowie, pokazujesz do potwierdzenia, zamiast pytać od nowa;
- twórca odpowiada własnymi słowami. Ty porządkujesz (skracasz powtórzenia, poprawiasz literówki), ale nie upiększasz i nic nie dopisujesz;
- odpowiedź ogólna: dopytaj raz o konkret (scena, liczba, cytat, krok), według „Pilnuj” w przewodniku;
- „nie wiem” albo „jeszcze nie mam”: pole zostaje `-`, idziesz dalej. Przy dowodzie zaproponuj wstępną ofertę.

Metody w sekcjach:
- **01 Nisza:** oferta w jednym zdaniu z trzech części, trzy wersje, wybór i test na głos (`oferta-w-jednym-zdaniu.md`).
- **02 Historia:** osiem klocków, przy polu 04 trzy razy „dlaczego?”, przy polu 06 nazwa mechanizmu (`metoda-historii.md`).
- **04 Awatar:** typ awatara, potem trzy poziomy bólu: co mówi, co czuje, czego nie powie (`trzy-poziomy-bolu.md`). Na start zaproponuj import, jeśli twórca ma opis klienta.
- **Mechanizm:** jeden. Wpisujesz go w `## Unikalny mechanizm` (nazwa i jedno zdanie, jak działa) i w `- Mechanizm:` w Ofercie (nazwa i kroki). Nie wymyślasz nazwy za twórcę.

## Krok 5. Sprawdź przed zapisem

Przejdź po polach sekcji. Popraw albo dopytaj przed zapisem, gdy:
- mikronisza to grupa („kobiety 35+”, „małe firmy”, „usługi B2B”), a nie osoba albo typ firmy z palącym bólem;
- wynik nie ma liczby albo miary i czasu;
- oferta w jednym zdaniu nie przechodzi testu na głos;
- scena to okres zamiast jednego momentu z kotwicą czasu; proces to ogólnik zamiast 3-5 kroków do powtórzenia; wynik nie domyka bólu z pola 02;
- poziomy bólu się powtarzają (poziom 2 to emocje i koszt w życiu albo firmie, poziom 3 to lęk albo przekonanie);
- w polu jest liczba, wynik, cytat albo fakt, którego twórca nie podał. Usuń go;
- w trybie agencja pojawia się język marketera (ROI, lejek, decydent) zamiast języka branży klienta.

## Krok 6. Zapisz

- Zapisuj po każdej skończonej sekcji, nie na końcu rozmowy: nic nie ginie, gdy rozmowa się urwie.
- Nowy plik: cały szablon z `format-plikow.md`, puste pola z `-`.
- Istniejący plik: pokaż zmienione linie (było, będzie) i zmieniaj tylko sekcje z tej rozmowy.
- Gdzie trafia która sekcja wywiadu: tabela na początku `przewodnik-pol.md`.
- Wartość wielowierszową (poziomy bólu, cytaty, kroki procesu) zapisuj jako wciętą podlistę pod linią pola. Linia pola zostaje bez zmian.
- Nagłówki z formą „-łam/-łem” zostają; w treści pól piszesz formą twórcy.
- Biblię piszesz w języku, w którym odpowiada twórca (zwykle polski), nawet gdy język treści jest inny. Cytaty klienta zostają w oryginale.
- Podaj ścieżkę: `content-forge/biblia.md`.

## Krok 7. Pokaż stan i następny krok

Krótka tabela, według listy rdzenia i pogłębień z `przewodnik-pol.md`:

| Część | Stan |
|---|---|
| Rdzeń | X z 11 pól (+ podstawy) |
| Historia | X z 9 pól |
| Pogłębienia | które gotowe, które puste i co poprawią |

Potem jedno zdanie o następnym kroku:
- rdzeń niepełny: brakujący blok rdzenia;
- Historia pusta albo częściowa: Historia (storytelling, hooki i rolki piszą z niej);
- Biblia gotowa: `dna-glosu`, a po nim `filary`.
