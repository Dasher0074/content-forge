<?php
/**
 * gemini-config.php - klucz i model Gemini w formacie, którego oczekują generatory.
 * Wartości wpisujesz w config.php (gemini_api_key, gemini_model), nie tutaj.
 */

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit;
}

$_cfCfg = require dirname(__DIR__) . '/config.php';

return [
    'api_key' => (string) ($_cfCfg['gemini_api_key'] ?? ''),
    'model'   => (string) ($_cfCfg['gemini_model'] ?? 'gemini-pro-latest'),
];
