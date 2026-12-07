<?php
/**
 * Content Forge - strona startowa: pierwsze uruchomienie, logowanie i (opcjonalnie) zakładanie konta.
 *
 * Trzy stany:
 *   1. Brak tabel w bazie  -> zakładamy je z schema.sql i przechodzimy dalej.
 *   2. Brak kont           -> formularz „Załóż konto administratora”.
 *   3. Są konta            -> logowanie, a gdy config.php pozwala, także „Załóż konto”.
 */

require_once __DIR__ . '/wp-load.php';

$cfg = cf_config();

if (!cf_schema_ready()) {
    try {
        cf_install_schema();
    } catch (Throwable $e) {
        cf_fatal('Nie udało się założyć tabel w bazie. Sprawdź, czy użytkownik bazy ma prawo CREATE, albo wgraj schema.sql ręcznie.');
    }
}

/** Dokąd wrócić po zalogowaniu. Tylko ścieżki z tej strony, nigdy inny adres. */
function cf_next_url(): string
{
    $next = (string) ($_GET['next'] ?? $_POST['next'] ?? '');
    if ($next === '' || $next[0] !== '/' || str_starts_with($next, '//') || str_contains($next, '\\')) {
        return '/content-forge/';
    }
    return $next;
}

if (is_user_logged_in()) {
    header('Location: ' . cf_next_url());
    exit;
}

$firstRun   = cf_count_users() === 0;
$canSignup  = $firstRun || !empty($cfg['allow_registration']);
$mode       = $firstRun ? 'setup' : (($canSignup && isset($_GET['rejestracja'])) ? 'signup' : 'login');
$error      = '';
$formEmail  = '';
$formName   = '';
$missingKey = trim((string) ($cfg['gemini_api_key'] ?? '')) === '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formEmail = trim((string) ($_POST['email'] ?? ''));
    $formName  = trim((string) ($_POST['name'] ?? ''));
    $password  = (string) ($_POST['password'] ?? '');
    $action    = (string) ($_POST['action'] ?? 'login');

    if (!cf_csrf_ok()) {
        $error = 'Formularz wygasł. Odśwież stronę i spróbuj jeszcze raz.';
    } elseif ($action === 'login') {
        $mode = 'login';
        if (cf_login_blocked()) {
            $error = 'Za dużo nieudanych prób. Spróbuj ponownie za ' . CF_LOGIN_WINDOW . ' minut.';
        } elseif ($uid = cf_check_login($formEmail, $password)) {
            platform_session_create($uid, true);
            header('Location: ' . cf_next_url());
            exit;
        } else {
            cf_login_failed();
            $error = 'Nieprawidłowy e-mail lub hasło.';
        }
    } elseif ($action === 'signup' && $canSignup) {
        $mode = $firstRun ? 'setup' : 'signup';
        if ($password !== (string) ($_POST['password2'] ?? '')) {
            $error = 'Hasła różnią się. Wpisz to samo hasło w obu polach.';
        } else {
            try {
                $uid = cf_create_user($formEmail, $password, $formName, $firstRun);
                platform_session_create($uid, true);
                header('Location: ' . cf_next_url());
                exit;
            } catch (InvalidArgumentException $e) {
                $error = $e->getMessage();
            }
        }
    }
}

$csrf = cf_csrf_token();
$next = cf_next_url();
$h = static fn(string $s): string => htmlspecialchars($s, ENT_QUOTES, 'UTF-8');

$titles = [
    'setup'  => ['Pierwsze uruchomienie', 'Załóż konto administratora. Potem zalogujesz się nim do narzędzia.'],
    'signup' => ['Nowe konto', 'Hooki, posty, skrypty rolek i plan publikacji w jednym miejscu.'],
    'login'  => ['Witamy z powrotem', 'Hooki, posty, skrypty rolek i plan publikacji w jednym miejscu.'],
];
?>
<!DOCTYPE html>
<html lang="pl" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= $mode === 'login' ? 'Logowanie' : 'Nowe konto' ?> - Content Forge</title>
<meta name="robots" content="noindex, nofollow">
<meta name="theme-color" content="#060311">
<meta name="color-scheme" content="dark">
<link rel="stylesheet" href="/assets/fonts/geist.css">
<link rel="stylesheet" href="/assets/fonts/syne.css">
<link rel="stylesheet" href="/assets/fonts/jetbrains.css">
<link rel="stylesheet" href="/assets/logowanie.css">
<link rel="icon" type="image/svg+xml" href="/favicon.svg">
</head>
<body>

<div class="cf-blobs" aria-hidden="true">
  <div class="cf-blob cf-blob-1"></div>
  <div class="cf-blob cf-blob-2"></div>
  <div class="cf-blob cf-blob-3"></div>
</div>

<main class="cf-shell">
  <div class="cf-col">

    <div class="cf-hero">
      <div class="cf-mark" aria-hidden="true">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
          <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
        </svg>
      </div>
      <div class="cf-context">
        <span class="cf-context-tool">Content Forge</span><span class="cf-dot">·</span><span class="cf-context-rest">AI Personal Brand System</span>
      </div>
      <div class="cf-eyebrow"><?= $h($titles[$mode][0]) ?></div>
      <p class="cf-subtitle"><?= $h($titles[$mode][1]) ?></p>
    </div>

    <div class="cf-card">

      <?php if ($missingKey): ?>
        <div class="cf-alert cf-alert-info" role="status">Brakuje klucza Gemini w config.php (gemini_api_key). Bez niego generatory nie zadziałają.</div>
      <?php endif; ?>

      <?php if ($error !== ''): ?>
        <div class="cf-alert cf-alert-error" role="alert"><?= $h($error) ?></div>
      <?php endif; ?>

      <form id="cfLoginForm" method="POST" action="<?= $mode === 'signup' ? '?rejestracja' : '' ?>" novalidate>
        <input type="hidden" name="csrf" value="<?= $h($csrf) ?>">
        <input type="hidden" name="next" value="<?= $h($next) ?>">
        <input type="hidden" name="action" value="<?= $mode === 'login' ? 'login' : 'signup' ?>">

        <?php if ($mode !== 'login'): ?>
        <div class="cf-field">
          <label class="cf-label" for="name">Imię i nazwisko albo nazwa marki</label>
          <input class="cf-input" type="text" id="name" name="name" value="<?= $h($formName) ?>" autocomplete="name" maxlength="190">
        </div>
        <?php endif; ?>

        <div class="cf-field">
          <label class="cf-label" for="email">Adres e-mail</label>
          <input class="cf-input" type="email" id="email" name="email" placeholder="twoj@mail.pl" value="<?= $h($formEmail) ?>" required autocomplete="email" autofocus>
        </div>

        <div class="cf-field">
          <label class="cf-label" for="password">Hasło<?= $mode !== 'login' ? ' (min. 10 znaków)' : '' ?></label>
          <input class="cf-input" type="password" id="password" name="password" placeholder="••••••••" required autocomplete="<?= $mode === 'login' ? 'current-password' : 'new-password' ?>">
        </div>

        <?php if ($mode !== 'login'): ?>
        <div class="cf-field">
          <label class="cf-label" for="password2">Powtórz hasło</label>
          <input class="cf-input" type="password" id="password2" name="password2" placeholder="••••••••" required autocomplete="new-password">
        </div>
        <?php endif; ?>

        <button class="cf-btn" id="cfSubmit" type="submit">
          <span class="cf-spinner" aria-hidden="true"></span>
          <span class="cf-btn-label"><?= $mode === 'login' ? 'Wejdź do Content Forge' : 'Załóż konto' ?></span>
          <span class="cf-btn-arrow" aria-hidden="true">&rarr;</span>
        </button>
      </form>

      <?php if ($mode === 'login' && $canSignup): ?>
        <a class="cf-back" href="/?rejestracja">Nie masz konta? Załóż je <span aria-hidden="true">&rarr;</span></a>
      <?php elseif ($mode === 'signup'): ?>
        <a class="cf-back" href="/">Masz już konto? Zaloguj się <span aria-hidden="true">&rarr;</span></a>
      <?php elseif ($mode === 'login'): ?>
        <p class="cf-state-hint">Nie pamiętasz hasła? Poproś administratora tej instalacji o ustawienie nowego.</p>
      <?php endif; ?>

    </div>
  </div>
</main>

<footer class="cf-footer">
  <div class="cf-footer-inner">
    <div class="cf-footer-bottom">Content Forge &middot; <a href="<?= $h(cf_source_url()) ?>" target="_blank" rel="noopener" style="color:inherit">kod źródłowy (AGPL-3.0)</a></div>
  </div>
</footer>

<script>
(function () {
  var form = document.getElementById('cfLoginForm');
  var btn  = document.getElementById('cfSubmit');
  if (!form || !btn) return;
  var busy = false;
  form.addEventListener('submit', function (e) {
    if (busy) { e.preventDefault(); return; }
    busy = true;
    btn.classList.add('is-loading');
    btn.setAttribute('aria-busy', 'true');
    btn.querySelector('.cf-btn-label').textContent = 'Sprawdzamy dane...';
    setTimeout(function () { btn.disabled = true; }, 0);
  });
})();
</script>

</body>
</html>
