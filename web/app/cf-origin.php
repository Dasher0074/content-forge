<?php
/**
 * Adres tej instalacji (np. https://content.twojadomena.pl), wyliczony z zapytania.
 * Endpointy AI wpuszczają tylko zapytania z własnej strony (nagłówek Origin albo Referer).
 * Zastępuje listę domen, która była wpisana w kod na stałe.
 */
if (!function_exists('cf_origin_wlasny')) {
    function cf_origin_wlasny(): string
    {
        $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
            || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
        return ($https ? 'https://' : 'http://') . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    }
}
