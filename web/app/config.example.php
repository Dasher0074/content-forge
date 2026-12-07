<?php
/**
 * Content Forge - konfiguracja.
 *
 * Skopiuj ten plik jako config.php (w tym samym folderze) i uzupełnij wartości.
 * Każdą wartość możesz też podać zmienną środowiskową, np. w Dockerze
 * (CF_DB_HOST, CF_GEMINI_API_KEY ...). Zmienna środowiskowa wygrywa z wartością w pliku.
 */

// Funkcja zamiast zmiennej: ten plik jest dołączany wewnątrz innych funkcji
// i zmienna o popularnej nazwie nadpisałaby tam ich własne dane.
if (!function_exists('cf_env')) {
    function cf_env(string $name, $default = '')
    {
        $v = getenv($name);
        return ($v === false || $v === '') ? $default : $v;
    }
}

return [
    // Baza MySQL 8 / MariaDB 10.5+
    'db_host'     => cf_env('CF_DB_HOST', '127.0.0.1'),
    'db_name'     => cf_env('CF_DB_NAME', 'content_forge'),
    'db_user'     => cf_env('CF_DB_USER', 'content_forge'),
    'db_password' => cf_env('CF_DB_PASSWORD', ''),

    // Klucz Google Gemini: https://aistudio.google.com/apikey
    // Za każde wywołanie AI płaci właściciel klucza.
    'gemini_api_key' => cf_env('CF_GEMINI_API_KEY', ''),
    // Model domyślny. Część generatorów ma na stałe szybszy model (flash) do krótkich zadań.
    'gemini_model'   => cf_env('CF_GEMINI_MODEL', 'gemini-pro-latest'),

    // Losowy ciąg min. 32 znaki (np. wynik: php -r "echo bin2hex(random_bytes(32));").
    'secret_key' => cf_env('CF_SECRET_KEY', ''),

    // Czy na stronie logowania pokazać „Załóż konto”. Pierwsze konto (administratora)
    // zakładasz zawsze przy pierwszym uruchomieniu, niezależnie od tego ustawienia.
    'allow_registration' => filter_var(cf_env('CF_ALLOW_REGISTRATION', '0'), FILTER_VALIDATE_BOOLEAN),

    // Ile profili klientów (poza własną marką) może założyć jedno konto.
    'max_client_profiles' => (int) cf_env('CF_MAX_CLIENT_PROFILES', 5),

    // Adres kodu źródłowego, który widzą użytkownicy (wymóg licencji AGPL-3.0).
    // Jeśli zmieniasz kod, wpisz tu adres swojego repozytorium.
    'source_url' => cf_env('CF_SOURCE_URL', 'https://github.com/Inkubator-Agencji/content-forge'),

    // Ciasteczko sesji tylko po HTTPS. Wyłącz wyłącznie do testów na http://localhost.
    'secure_cookie' => filter_var(cf_env('CF_SECURE_COOKIE', '1'), FILTER_VALIDATE_BOOLEAN),
];
