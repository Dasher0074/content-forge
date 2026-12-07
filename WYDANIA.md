# Jak wydać nową wersję Content Forge

1. Zmień umiejętności w `plugin/skills/` (albo aplikację w `web/`).
2. Uruchom `scripts/nowa-wersja.sh` (patch), `scripts/nowa-wersja.sh minor` (nowa umiejętność) albo `major` (zmiana formatu plików marki).
3. Commit i push na `main`.

Kto ma Claude Code z włączonym auto-update, dostaje zmiany sam przy następnym uruchomieniu. Użytkownicy Codexa pobierają je poleceniem `codex plugin marketplace upgrade content-forge`.

Zmiana formatu plików w `content-forge/` (nagłówki `biblia.md` itd.) to wersja `major`: opisz w notatce wydania, co użytkownik ma zrobić ze starymi plikami.
