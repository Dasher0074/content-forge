<?php
/**
 * db-config.php - dane bazy w formacie, którego oczekują pliki content-forge/api/*.
 * Wszystko bierze z config.php, więc dane wpisujesz w jednym miejscu.
 */

if (basename($_SERVER['SCRIPT_FILENAME'] ?? '') === basename(__FILE__)) {
    http_response_code(403);
    exit;
}

$_cfCfg = require __DIR__ . '/config.php';

return [
    'host'     => $_cfCfg['db_host'],
    'dbname'   => $_cfCfg['db_name'],
    'user'     => $_cfCfg['db_user'],
    'password' => $_cfCfg['db_password'],
    'charset'  => 'utf8mb4',
];
