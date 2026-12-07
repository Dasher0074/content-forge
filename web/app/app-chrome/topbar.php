<?php
/**
 * app-chrome/topbar.php - JEDEN wspolny topbar dla Content Forge i Biblii (Z-22b / AppShell v1).
 * Sloty:
 *   $chromeObszar - 'cf' | 'biblia' (co jest aktywne / ktore elementy pokazac)
 *   $chromeLewy   - dodatkowy HTML po logo (np. identity Biblii)
 *   $chromeUkryte - ukryte inputy aplikacji (np. #tryb Biblii)
 *   $chromeExtra  - dodatkowy element na koncu (np. Eksportuj do AI)
 * Akcje ida przez window.CHROME = { tryb, dna, profil, tour, theme } - kazda aplikacja
 * podpina wlasne funkcje pod te same przyciski. ID elementow sa wspolne.
 */
$chromeObszar = $chromeObszar ?? 'cf';
$chromeLewy   = $chromeLewy   ?? '';
$chromeUkryte = $chromeUkryte ?? '';
$chromeExtra  = $chromeExtra  ?? '';
?>
<nav class="app-topbar" data-obszar="<?= htmlspecialchars($chromeObszar, ENT_QUOTES) ?>">
  <div class="nav-left">
    <a class="nav-brand cf-logo" href="/content-forge/"><span class="cf-brand">Content Forge</span></a>
    <!-- Na telefonie caly prawy pasek chowa sie w menu, a nazwa profilu musi
         zostac na wierzchu: bez niej nie wiadomo, na czyich danych sie pracuje.
         To tylko etykieta - przelacznik siedzi w menu i to on jest zrodlem prawdy. -->
    <button type="button" class="nav-profil-mini" id="chromeProfilMini" onclick="chromeMenu()" aria-haspopup="true">
      <span class="pm-kropka" id="chromeProfilKropka"></span>
      <span class="pm-nazwa" id="chromeProfilNazwa">Profil</span>
    </button>
    <?= $chromeLewy ?>
  </div>
  <div class="nav-right" role="toolbar" aria-label="Kontekst pracy, stan konta i ustawienia">
    <?= $chromeUkryte ?>
<?php if ($chromeObszar === 'cf'): ?>
    <div id="cfSyncBadge" class="nav-chip cf-sync-badge cf-sync-fade" title="Status synchronizacji z serwerem">
      <svg class="pi-a cf-sync-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/></svg>
      <span class="cf-sync-text">Zapisano</span>
    </div>
<?php endif; ?>
    <div id="cfProfileSwitcher"></div>
    <div class="tryb-seg" id="cfTrybSeg" role="group" aria-label="Tryb pracy"<?= $chromeObszar === 'cf' ? ' style="display:none;"' : '' ?>>
      <button type="button" class="tryb-seg-btn" data-tryb="marka" title="Tryb marki osobistej - piszesz jako ekspert" onclick="window.CHROME&&CHROME.tryb&&CHROME.tryb('marka')">Marka osobista</button>
      <button type="button" class="tryb-seg-btn" data-tryb="agencja" title="Tryb agencji niszowej - piszesz do właściciela firmy z niszy" onclick="window.CHROME&&CHROME.tryb&&CHROME.tryb('agencja')">Agencja niszowa</button>
    </div>
    <!-- Jezyk tresci. Ustawia sie go w Biblii (jedno zrodlo prawdy: pole `jezyk` w rekordzie
         `biblia` profilu), dlatego tam chip stoi zawsze - obok wyboru marka/agencja, bo to
         ta sama polka: ustawienia profilu. W Content Forge tylko informuje, w jakim jezyku
         wychodzi tresc, wiec przy polskim sie nie pokazuje - nie ma o czym mowic. -->
    <div class="tryb-wrap">
      <button type="button" class="nav-chip jezyk-pill" id="cfJezykPill" onclick="window.CHROME&&CHROME.jezyk&&CHROME.jezyk()"<?= $chromeObszar === 'cf' ? ' style="display:none;"' : '' ?> title="Język generowanych treści">
        <svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 5h12M9 3v2m1.048 9.5A18.022 18.022 0 016.412 9m6.088 9h7M11 21l5-10 5 10M12.751 5C11.783 10.77 8.07 15.61 3 18.129"/></svg>
        <span id="cfJezykText">PL</span>
      </button>
    </div>
<?php if ($chromeObszar === 'cf'): ?>
    <span class="nav-strefa" data-etykieta="Stan pracy" aria-hidden="true"></span>
    <button type="button" class="nav-chip cel-pill is-empty" id="cfCelPill" onclick="cfOtworzCel()" title="Cel konta na ten cykl">
      <svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke-width="2"/><circle cx="12" cy="12" r="5" stroke-width="2"/><circle cx="12" cy="12" r="1.2" fill="currentColor" stroke="none"/></svg>
      <span id="cfCelText">Ustaw cel</span>
    </button>
    <button type="button" class="nav-chip bible-pill is-empty" id="biblePill" title="Biblia Personal Brandu - z niej pisze każdy generator" onclick="openBibleModal()">
      <span class="bible-dot off" id="bibleDot"></span>
      <span class="bible-text off" id="bibleText">Uzupełnij Biblię</span>
    </button>
<?php endif; ?>
    <button type="button" class="nav-chip bible-pill is-empty" id="voicePill" onclick="window.CHROME&&CHROME.dna&&CHROME.dna()" title="DNA Twojego Głosu - AI pisze Twoim stylem">
      <span class="bible-dot off" id="voiceDot"></span>
      <span class="bible-text off" id="voiceText">DNA głosu</span>
    </button>
    <span class="nav-strefa" data-etykieta="Ustawienia" aria-hidden="true"></span>
    <!-- Dzwonek powiadomien - ten sam uklad co na platformie szkoleniowej:
         plakietka z liczba nowych, lista, "oznacz wszystkie" i dwustopniowe czyszczenie. -->
    <div class="tryb-wrap pw-wrap">
      <button type="button" class="nav-chip is-icon pw-dzwonek" id="cfDzwonek" onclick="window.CHROME&&CHROME.powiadomienia&&CHROME.powiadomienia()" title="Powiadomienia" aria-label="Powiadomienia">
        <svg class="pi-a" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1h6z"/></svg>
        <span class="pw-plakietka" id="cfDzwonekLicznik" style="display:none;">0</span>
      </button>
    </div>
<?php if ($chromeObszar !== 'cf'): /* W Content Forge Profil jest karta w lewym pasku - tutaj bylby duplikatem.
                                       Biblia nie ma lewego paska, wiec tam ta ikona zostaje jedynym wejsciem. */ ?>
    <button type="button" class="nav-chip is-icon" onclick="window.CHROME&&CHROME.profil&&CHROME.profil()" title="Profil - ustaw konto pod ofertę" aria-label="Profil - ustaw konto pod ofertę">
      <svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
    </button>
<?php endif; ?>
    <button type="button" class="nav-chip is-icon hub-pomoc" onclick="window.CHROME&&CHROME.tour&&CHROME.tour()" title="Pokaż przewodnik po tym ekranie" aria-label="Pokaż przewodnik po tym ekranie">?</button>
    <button type="button" class="nav-chip is-icon" id="themeToggle" onclick="window.CHROME&&CHROME.theme&&CHROME.theme()" title="Przełącz jasny i ciemny motyw" aria-label="Przełącz jasny i ciemny motyw">
      <span id="themeIcon"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg></span>
    </button>
    <?= $chromeExtra ?>
    <a class="nav-chip is-icon" href="<?= htmlspecialchars(function_exists('cf_source_url') ? cf_source_url() : 'https://github.com/Inkubator-Agencji/content-forge', ENT_QUOTES) ?>" target="_blank" rel="noopener" title="Kod źródłowy (AGPL-3.0)" aria-label="Kod źródłowy">
      <svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M16 18l6-6-6-6M8 6l-6 6 6 6"/></svg>
    </a>
    <a class="nav-chip is-icon is-exit" href="/wyloguj.php" title="Wyloguj się" aria-label="Wyloguj się">
      <svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
    </a>
  </div>
  <!-- Menu telefonu. Stoi poza .nav-right, bo na waskim ekranie to wlasnie
       .nav-right zamienia sie w karte, ktora ten przycisk otwiera. -->
  <button type="button" class="nav-menu-btn" id="chromeMenuBtn" onclick="chromeMenu()" aria-expanded="false" aria-label="Menu i ustawienia">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
    <span class="nav-menu-plakietka" id="chromeMenuPlakietka" hidden></span>
  </button>
  <!-- Karta powiadomien stoi POZA .nav-right celowo. Na wezszym ekranie pasek
       chipow staje sie kontenerem przewijania, a ten UCINA wszystko, co z niego
       wystaje - karta otwierala sie w pasek o wysokosci 56 px i po prostu znikala.
       `position:fixed` tego nie ratuje. Kotwiczymy wiec karte do calego paska. -->
  <div class="tryb-pop pw-pop" id="cfPowiadomieniaPop"></div>
<?php if ($chromeObszar !== 'cf'): /* Ta sama zasada, co przy dzwonku: karta wisi
     pod calym paskiem, nie w przewijanym rzedzie chipow. */ ?>
  <div class="tryb-pop jezyk-pop" id="jezykPop"></div>
<?php endif; ?>
</nav>

<!-- ── DOLNY PASEK (tylko telefon) ────────────────────────────────────────────
     Trzy pomieszczenia plus wejscie do narzedzi, zawsze widoczne, w zasiegu
     kciuka. Powod: na 390 px z gornego paska bylo widac 362 z 805 px, a z listy
     narzedzi 370 z 1619 - reszta siedziala za przewijaniem w bok, o ktorym nic
     nie informowalo. Tu nic sie nie przewija. -->
<nav class="pasek-dol" aria-label="Główne sekcje">
<?php if ($chromeObszar === 'cf'): ?>
  <button type="button" class="pd-poz jest" data-pd="forge" onclick="chromePrzejdz('forge')">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
    <span>Forge</span>
  </button>
  <button type="button" class="pd-poz" data-pd="narzedzia" onclick="chromeNarzedzia()">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
    <span>Narzędzia</span>
  </button>
<?php else: ?>
  <a class="pd-poz" data-pd="forge" href="/content-forge/">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
    <span>Forge</span>
  </a>
  <button type="button" class="pd-poz" data-pd="narzedzia" onclick="chromeNarzedzia()">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10"/></svg>
    <span>Sekcje</span>
  </button>
<?php endif; ?>
  <a class="pd-poz<?= $chromeObszar !== 'cf' ? ' jest' : '' ?>" data-pd="biblia" href="/biblia-personal-brandu/">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
    <span>Biblia</span>
  </a>
<?php if ($chromeObszar === 'cf'): ?>
  <button type="button" class="pd-poz" data-pd="profil" onclick="chromePrzejdz('profil')">
<?php else: ?>
  <a class="pd-poz" data-pd="profil" href="/content-forge/?start=profil">
<?php endif; ?>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
    <span>Profil</span>
<?php if ($chromeObszar === 'cf'): ?>
  </button>
<?php else: ?>
  </a>
<?php endif; ?>
</nav>

<script>
/* ── Nawigacja telefonu (wspolna dla Content Forge i Biblii) ──────────────────
   Dwie karty i jeden dolny pasek. Zadna z nich nie dubluje markupu: karta
   ustawien to po prostu `.nav-right` przelaczony w tryb karty, a karta narzedzi
   to `.sidebar`. Dzieki temu wszystkie istniejace przyciski, stany i obslugi
   dzialaja dalej - nie ma drugiego zestawu do utrzymania. */
(function () {
  var C = document.documentElement.classList ? document.body : null;

  function zamknijWszystko() {
    document.body.classList.remove('chrome-menu', 'chrome-narzedzia');
    var b = document.getElementById('chromeMenuBtn');
    if (b) b.setAttribute('aria-expanded', 'false');
  }

  window.chromeMenu = function () {
    var otwarte = document.body.classList.contains('chrome-menu');
    zamknijWszystko();
    if (!otwarte) {
      document.body.classList.add('chrome-menu');
      var b = document.getElementById('chromeMenuBtn');
      if (b) b.setAttribute('aria-expanded', 'true');
    }
  };

  window.chromeNarzedzia = function () {
    var otwarte = document.body.classList.contains('chrome-narzedzia');
    zamknijWszystko();
    if (!otwarte) document.body.classList.add('chrome-narzedzia');
    chromePdAktywny(otwarte ? null : 'narzedzia');
  };

  /* Podswietlenie w dolnym pasku. Wolane takze z aplikacji, bo w Content Forge
     miedzy Forge a Profilem przechodzi sie bez przeladowania strony. */
  window.chromePdAktywny = function (id) {
    document.querySelectorAll('.pasek-dol .pd-poz').forEach(function (e) {
      e.classList.toggle('jest', !!id && e.dataset.pd === id);
      if (!!id && e.dataset.pd === id) e.setAttribute('aria-current', 'page');
      else e.removeAttribute('aria-current');
    });
  };

  window.chromePrzejdz = function (co) {
    zamknijWszystko();
    if (co === 'forge') {
      if (typeof switchTab === 'function') switchTab('hub');
      else window.location.assign('/content-forge/');
    } else if (co === 'profil') {
      if (typeof renderMode === 'function') renderMode('profil');
      else window.location.assign('/content-forge/?start=profil');
    }
    chromePdAktywny(co);
  };

  /* Nazwa profilu na wierzchu paska. Przelacznik zyje w karcie ustawien, wiec
     bez tej etykiety na telefonie nie bylo widac, na czyich danych sie pracuje -
     a wlasnie o to potykali sie kursanci. */
  window.chromeProfilMiniOdswiez = function () {
    var zrodlo = document.querySelector('#cfProfileSwitcher .ps-name');
    var kropka = document.querySelector('#cfProfileSwitcher .ps-dot');
    var nazwa = document.getElementById('chromeProfilNazwa');
    var k = document.getElementById('chromeProfilKropka');
    if (nazwa && zrodlo) nazwa.textContent = zrodlo.textContent;
    if (k && kropka) k.style.background = getComputedStyle(kropka).backgroundColor;
  };

  /* Plakietka z liczba nieprzeczytanych przenosi sie na przycisk menu - dzwonek
     jest teraz w karcie, wiec bez tego nic by o powiadomieniach nie mowilo. */
  window.chromeMenuPlakietka = function (ile) {
    var p = document.getElementById('chromeMenuPlakietka');
    if (!p) return;
    if (ile > 0) { p.textContent = ile > 9 ? '9+' : String(ile); p.hidden = false; }
    else p.hidden = true;
  };

  document.addEventListener('click', function (e) {
    if (!document.body.classList.contains('chrome-menu') && !document.body.classList.contains('chrome-narzedzia')) return;
    if (e.target.closest('.nav-right') || e.target.closest('.sidebar')
        || e.target.closest('#chromeMenuBtn') || e.target.closest('#chromeProfilMini')
        || e.target.closest('.pasek-dol') || e.target.closest('.tryb-pop') || e.target.closest('#psDropdown')) return;
    zamknijWszystko();
  });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') zamknijWszystko(); });

  /* Wybor w karcie konczy sprawe - karta ma sie zamknac, zeby nie zaslaniac tego,
     co wlasnie otwarto (modal celu, panel DNA, narzedzie). */
  document.addEventListener('click', function (e) {
    var w = e.target.closest('.nav-right .nav-chip, .nav-right .tryb-seg-btn, .sidebar .mode-card');
    if (w && !e.target.closest('.pw-pop')) setTimeout(zamknijWszystko, 0);
  });

  document.addEventListener('DOMContentLoaded', function () { setTimeout(chromeProfilMiniOdswiez, 400); });
})();
</script>
