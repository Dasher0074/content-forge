<?php
/**
 * Zarządzanie kontami z wiersza poleceń (na serwerze, w folderze repo):
 *
 *   php narzedzia/konto.php lista
 *   php narzedzia/konto.php dodaj  email@domena.pl "Imię Nazwisko" [--admin]
 *   php narzedzia/konto.php haslo  email@domena.pl
 *
 * Hasło podajesz po uruchomieniu (nie trafia do historii poleceń).
 * W Dockerze: docker compose exec app php /var/www/narzedzia/konto.php lista
 */

if (PHP_SAPI !== 'cli') { http_response_code(403); exit; }
// Repo: ../app/wp-load.php; obraz Dockera: /var/www/html/wp-load.php
require_once is_file(__DIR__ . '/../app/wp-load.php') ? __DIR__ . '/../app/wp-load.php' : '/var/www/html/wp-load.php';
if (!cf_schema_ready()) cf_install_schema();

function cf_cli_haslo(): string
{
    echo 'Hasło (min. 10 znaków): ';
    if (DIRECTORY_SEPARATOR === '/') system('stty -echo');
    $p = trim((string) fgets(STDIN));
    if (DIRECTORY_SEPARATOR === '/') system('stty echo');
    echo PHP_EOL;
    return $p;
}

$cmd = $argv[1] ?? '';
try {
    if ($cmd === 'lista') {
        foreach (platform_db()->query('SELECT ID, user_email, display_name, is_admin, created_at FROM cf_users ORDER BY ID') as $u) {
            printf("%4d  %-40s %-30s %s %s\n", $u['ID'], $u['user_email'], $u['display_name'], $u['is_admin'] ? '[admin]' : '       ', $u['created_at']);
        }
    } elseif ($cmd === 'dodaj' && !empty($argv[2])) {
        $id = cf_create_user($argv[2], cf_cli_haslo(), $argv[3] ?? '', in_array('--admin', $argv, true));
        echo "Konto założone, ID $id\n";
    } elseif ($cmd === 'haslo' && !empty($argv[2])) {
        $u = cf_find_user_by_email($argv[2]);
        if (!$u) { fwrite(STDERR, "Nie ma konta z tym adresem.\n"); exit(1); }
        cf_set_password((int) $u['ID'], cf_cli_haslo());
        echo "Hasło zmienione, wszystkie sesje tego konta wylogowane.\n";
    } else {
        echo "Użycie: php narzedzia/konto.php lista | dodaj EMAIL \"IMIĘ\" [--admin] | haslo EMAIL\n";
        exit(1);
    }
} catch (InvalidArgumentException $e) {
    fwrite(STDERR, $e->getMessage() . PHP_EOL);
    exit(1);
}
