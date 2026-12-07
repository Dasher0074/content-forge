<?php
/** Wylogowanie: usuwa sesję z bazy i ciasteczko, wraca na stronę logowania. */
require_once __DIR__ . '/wp-load.php';
platform_session_destroy();
header('Location: /');
exit;
