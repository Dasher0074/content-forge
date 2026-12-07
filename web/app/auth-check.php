<?php
/**
 * auth-check.php - bramka Content Forge.
 *
 * Dołączana na górze content-forge/index.php i biblia-personal-brandu/index.php.
 * Kto ma konto i jest zalogowany, wchodzi. Kto nie jest, trafia na stronę logowania
 * i po zalogowaniu wraca tam, skąd przyszedł.
 */

require_once __DIR__ . '/wp-load.php';

if (!cf_schema_ready()) {
    header('Location: /');
    exit;
}

if (!is_user_logged_in()) {
    header('Location: /?next=' . rawurlencode($_SERVER['REQUEST_URI'] ?? '/content-forge/'));
    exit;
}
