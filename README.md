# Content Forge

Metoda planowania i pisania contentu z AI. Content Forge raz poznaje Twoją markę: Biblię marki, DNA głosu i filary. Potem każdy tekst pisze Twoim głosem, pod Twojego odbiorcę i Twoją ofertę: miesięczna sesja tematów, plan publikacji, hooki, scenariusze rolek, posty, sekwencja JJC, storytelling i recykling treści.

Działa jako wtyczka do **Claude Code** i **Codexa**, czyli na Twojej subskrypcji Claude (Pro, Max) albo ChatGPT. Nie potrzebujesz klucza API ani konta Google Cloud.

## Instalacja w Claude Code

W Claude Code wpisz:

```
/plugin marketplace add https://github.com/Inkubator-Agencji/content-forge.git
/plugin install content-forge@content-forge
```

Na Claude Code 2.1.275 i nowszym wystarczy jedno polecenie:

```
/plugin install content-forge --marketplace Inkubator-Agencji/content-forge
```

**Włącz automatyczne aktualizacje (raz):** wpisz `/plugin`, przejdź do zakładki **Marketplaces**, wybierz `content-forge` i włącz **auto-update**. Od tej chwili każda nowa wersja Content Forge dociera do Ciebie sama. Bez tego aktualizujesz ręcznie: `/plugin marketplace update content-forge`.

## Instalacja w Codexie

```
codex plugin marketplace add Inkubator-Agencji/content-forge
```

Potem w Codexie wpisz `/plugins` i zainstaluj **Content Forge**. Nową wersję pobierasz poleceniem `codex plugin marketplace upgrade content-forge`.

## Jak zacząć

Otwórz Claude Code albo Codex w folderze, w którym ma żyć Twoja marka (jeden folder na markę; agencja: folder na klienta), i napisz:

> Content Forge: od czego zacząć?

Content Forge sprawdzi, co już masz, i poprowadzi Cię krok po kroku. W Claude Code każdą umiejętność wywołasz też poleceniem z ukośnikiem, np. `/content-forge:biblia-marki`.

| Kiedy | Umiejętność | Co robi |
|---|---|---|
| Raz | `biblia-marki` | nisza, odbiorca, oferta, historia i styl marki |
| | `dna-glosu` | z Twoich tekstów powstaje instrukcja Twojego stylu |
| Raz, potem co miesiąc | `cel-miesiaca` | cel cyklu (wzrost, rozgrzanie, lista, launch) i liczby z konta |
| Raz | `filary` | 3-5 stałych obszarów komunikacji z proporcjami pod cel |
| | `profil-instagram` | audyt profilu, biogram, wyróżnione relacje, przypięte posty |
| Co miesiąc | `sesja-tematow` | 12-15 tematów na miesiąc, każdy z formatem i filarem |
| | `plan-publikacji` | tematy rozłożone na dni, statusy |
| Do tematu | `hooki` | 5 pierwszych zdań i tekst na ekran |
| | `scenariusz-rolki` | co mówisz, w jakiej kolejności i co widać na ekranie |
| | `post` | opis pod rolkę, karuzela albo post |
| Kiedy potrzebujesz | `sekwencja-jjc` | trzy posty pod rząd, trzeci zaprasza do oferty |
| | `storytelling` | moment z życia zamieniony w historię |
| | `recykling` | tekst, który zadziałał, w nowych formach |

Wszystko zapisuje się w folderze `content-forge/` w Twoim folderze marki (pliki Markdown), więc nic nie ginie między rozmowami i możesz trzymać to w swoim repozytorium.

## Wersja ze stroną

Dla osób, które wolą klikać w przeglądarce, w folderze `web/` jest pełna aplikacja Content Forge do postawienia na własnym serwerze (PHP + MySQL, z własnym kluczem Google Gemini). Instrukcja: [`web/README.md`](web/README.md).

## Licencja

Content Forge jest na licencji **GNU Affero General Public License v3.0** (plik [`LICENSE`](LICENSE)).

Po ludzku:
- możesz używać Content Forge do własnej marki i do pracy dla klientów, także komercyjnie;
- możesz go zmieniać i udostępniać dalej;
- jeśli udostępniasz zmienioną wersję innym, także jako usługę w internecie (np. stronę, na której inni z niej korzystają), musisz udostępnić im jej pełny kod na tej samej licencji;
- teksty, które Content Forge napisze dla Ciebie, są Twoje: licencja dotyczy narzędzia, nie wyników.

Nazwa „Content Forge” i znak błyskawicy nie są objęte licencją. Zmienioną wersję udostępniaj pod własną nazwą.

Copyright (C) 2026 Patrycja Dryja

Czcionki w wersji ze stroną (Geist, Syne, JetBrains Mono) są na licencji SIL Open Font License 1.1.
