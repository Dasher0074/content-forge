# Content Forge: wersja ze stroną (własny serwer)

Narzędzie do planowania i pisania contentu z AI (Google Gemini). Raz poznaje markę (Biblia marki, DNA głosu, filary contentu, profil na Instagramie), a potem każdy tekst pisze jej głosem: miesięczna sesja tematów, planner, hooki, skrypty rolek, posty i karuzele, sekwencja JJC, storytelling, recykling treści, do 5 profili klientów na jednym koncie.

Druga wersja Content Forge, dla osób, które wolą klikać w przeglądarce. Wymaga własnego serwera i klucza Google Gemini. Wersja bez klucza (wtyczka do Claude Code i Codexa) jest opisana w głównym README repozytorium.

## Czego potrzebujesz

- PHP 8.1+ z rozszerzeniami `pdo_mysql`, `curl`, `mbstring`
- MySQL 8 albo MariaDB 10.5+
- Apache z obsługą `.htaccess` (albo nginx, zasady niżej)
- Klucz Google Gemini: https://aistudio.google.com/apikey. Za każde wywołanie AI płaci właściciel klucza.

## Szybki start (Docker)

```bash
cd web
cp .env.example .env      # wpisz CF_GEMINI_API_KEY i hasło bazy
docker compose up -d
```

Otwórz http://localhost:8080. Przy pierwszym wejściu zakładasz konto administratora, tabele w bazie zakładają się same.

## Instalacja na hostingu

1. Wgraj zawartość folderu `web/app/` do katalogu domeny (np. `public_html/`).
2. Skopiuj `config.example.php` jako `config.php` i uzupełnij dane bazy, `gemini_api_key` i `secret_key`.
3. Otwórz adres domeny. Przy pierwszym wejściu załóż konto administratora.
4. Folder `content-forge/api/logs/` musi być zapisywalny przez serwer (zadania w tle długich generatorów).

Na nginx odtwórz zasady z plików `.htaccess`: zablokuj `config.php`, `db-config.php`, `wp-load.php`, `auth-check.php`, `schema.sql`, cały `_private/` oraz pliki `.json`, `.txt`, `.log` w `content-forge/api/`.

## Konta

Kto może założyć konto, ustala `allow_registration` w `config.php` (domyślnie tylko administrator przy pierwszym uruchomieniu). Konta dodajesz i zmieniasz hasła z wiersza poleceń:

```bash
php narzedzia/konto.php lista
php narzedzia/konto.php dodaj ola@firma.pl "Ola Nowak"
php narzedzia/konto.php haslo ola@firma.pl
# w Dockerze:
docker compose exec app php /var/www/narzedzia/konto.php lista
```

## Koszty AI

- Model domyślny ustawiasz w `config.php` (`gemini_model`). Krótkie zadania (bio, notatki głosowe, filary) idą na `gemini-flash-latest`, strategia hooków na `gemini-2.5-pro`.
- Dzienny limit tokenów wyjścia na konto: `CF_DAILY_OUTPUT_TOKEN_LIMIT` w `app/content-forge/api/usage-logger.php` (300 000, ok. 3 USD dziennie na modelu Pro).
- Każde wywołanie zapisuje się w tabeli `tool_usage_log`.

## Jak to jest zbudowane

- `app/index.php` - logowanie, pierwsze uruchomienie, zakładanie konta
- `app/wp-load.php` - baza, konta, sesje (nazwa została po WordPressie, na którym narzędzie powstało)
- `app/content-forge/` - narzędzie (`index.php`) i generatory (`api/*.php` + instrukcje dla AI w `api/*.txt`)
- `app/biblia-personal-brandu/` - Biblia marki
- `app/tool-api.php` - zapis i odczyt danych narzędzia, profile klientów
- `app/schema.sql` - struktura bazy

## Czym różni się od wersji prowadzonej przez autorkę

Wycięte: logowanie przez platformę szkoleniową (SSO), subskrypcje Stripe i limity planów, import kart pracy z kursu, panel statystyk `/stan/`, panel zgłoszeń supportu. Zgłoszenia z narzędzia trafiają do tabeli `tool_feedback`, a czyta je konto administratora.

## Licencja i kod źródłowy

AGPL-3.0 (plik `LICENSE` w głównym folderze repozytorium). Strona logowania i pasek narzędzia pokazują link do kodu źródłowego. Jeśli zmieniasz kod i udostępniasz narzędzie innym przez internet, wpisz w `config.php` (`source_url`) adres repozytorium ze swoją wersją. Czcionki Geist, Syne i JetBrains Mono są na licencji SIL Open Font License 1.1 (pliki `app/assets/fonts/OFL-*.txt`).
