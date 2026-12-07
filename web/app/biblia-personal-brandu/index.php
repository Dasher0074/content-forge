<?php
// Biblia Personal Brandu. Bramka i shim jak Content Forge - produkt content_forge.
require_once dirname(__FILE__) . '/../wp-load.php';
require_once dirname(__FILE__) . '/../auth-check.php';

// Import kart pracy pokazujemy WYLACZNIE kursantom Inkubatora Agencji.
// Ta sama funkcja otwiera zakladki programu na platformie. Dla konta, ktore
// kupilo sam Content Forge, guzik nie istnieje w HTML-u, a endpoint zwraca 403.
$bpbKartyIA = false;
try {
    $bpbUid = function_exists('get_current_user_id') ? (int) get_current_user_id() : 0;
    $bpbKartyIA = $bpbUid > 0 && function_exists('user_has_if_access') && user_has_if_access($bpbUid);
} catch (Throwable $e) { $bpbKartyIA = false; }
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
<script>try{document.documentElement.setAttribute('data-theme',localStorage.getItem('cf_theme')||'dark');}catch(e){}</script>
<script src="/assets/js/biblia-rdzen.js?v=1"></script>
<style>html{background:#0F0A1E}html[data-theme="light"]{background:#F3F1FA;--bg:#F3F1FA;--bg-base:#F3F1FA}html[data-theme="light"] body{background:#F3F1FA;color:#241A3F}body{background:transparent;-webkit-font-smoothing:antialiased;-moz-osx-font-smoothing:grayscale}</style>
<style>
/* ── TRYB JASNY (tokeny) ── */
html[data-theme="light"] {
  --bg:#F3F1FA;
  --bg-base:#F3F1FA;
  --bg-card:#FFFFFF;
  --bg-card-hover:#FAF7FB;
  --bg-card-solid:#FFFFFF;
  --bg-input:#FFFFFF;
  --bg-elevated:#FFFFFF;
  --surface:#FFFFFF;
  --surface2:#FAF7FB;
  --surface3:rgba(45,35,64,0.06);
  --surface4:rgba(45,35,64,0.10);
  --border:#EEEAF5;
  --border2:#D8CDE8;
  --border-strong:#D8CDE8;
  --text:#2D2340;
  --text-primary:#2D2340;
  --text-secondary:#4F4163;
  --text-muted:#4F4163;
  --text-dim:#6B5E80;
  --text-faint:#94889F;
  --purple:#7C3DFF;
  --purple-soft:rgba(124,61,255,0.10);
  --purple-border:rgba(124,61,255,0.25);
  --pink:#FF6BAE;
  --pink-soft:rgba(255,107,174,0.10);
  --gold:#A8850A;
  --gold-soft:rgba(168,133,10,0.1);
  --gold-border:rgba(168,133,10,0.3);
  --green:#10b981;
  --green-soft:rgba(16,185,129,0.10);
  --orange:#F59E0B;
  --cyan:#0891B2;
  --shadow-card:0 1px 16px rgba(68,102,255,.06),0 0 0 1px rgba(123,94,167,.04);
  --shadow-sm:var(--shadow-card);
  --shadow-md:0 8px 24px rgba(0,0,0,0.08);
  --shadow-lg:0 20px 60px rgba(0,0,0,0.12);
  --glow-purple:0 0 24px rgba(124,61,255,0.12);
  --glow-gold:0 0 24px rgba(168,133,10,0.15);
  --shadow:0 8px 24px rgba(0,0,0,0.08);
  --purple-bg:rgba(124,61,255,0.06);
  --green-bg:rgba(16,185,129,0.06);
  --green-border:rgba(16,185,129,0.25);
  --gold-bg:rgba(168,133,10,0.06);
  --pink-bg:rgba(255,107,174,0.06);
  --pink-border:rgba(255,107,174,0.25);
  --pd-pink:#FF6BAE;
  --pd-violet-vivid:#7C3DFF;
  --pd-success:#10b981;
  --pd-amber:#F59E0B;
  --pd-magenta:#C92AE0;
  --spinner-border:rgba(0,0,0,0.15);
  --spinner-top:#7C3DFF;
  --error-text:#DC2626;
  --card-bg:#FFFFFF;
  --card-border:var(--border);
  --bg-main:var(--bg);
  --text-main:var(--text);
  --accent:#7C3DFF;
  --accent2:#FF6BAE;
  --card:#FFFFFF;
  --bg2:#E9E5F4;
  --gold-l:#C9A84C;
  --gold-bright:#C9A84C;
  --gold-glow:rgba(168,133,10,0.20);
  --gold-bg2:rgba(168,133,10,0.13);
  --purple-g:rgba(124,61,255,0.14);
  --pink-g:rgba(255,107,174,0.14);
  --lav:#6D28D9;
  --white:#2D2340;
  --dim:rgba(45,35,64,0.60);
  --dim2:rgba(45,35,64,0.22);
  --dim3:rgba(45,35,64,0.09);
  --dim4:rgba(45,35,64,0.045);
}
html[data-theme="light"] body{background:var(--bg);color:var(--white);}
.bpb-theme-toggle{
  position:fixed;top:14px;right:16px;z-index:9999;
  width:38px;height:38px;border-radius:50%;
  display:flex;align-items:center;justify-content:center;
  background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.14);
  -webkit-backdrop-filter:blur(20px) saturate(180%);backdrop-filter:blur(20px) saturate(180%);
  color:inherit;cursor:pointer;font-size:15px;
  box-shadow:0 6px 20px rgba(0,0,0,.25);
  transition:transform .16s cubic-bezier(.23,1,.32,1), border-color .2s;
}
.bpb-theme-toggle:hover{border-color:rgba(255,107,174,.5);}
.bpb-theme-toggle:active{transform:scale(.94);}
html[data-theme="light"] .bpb-theme-toggle{background:rgba(26,16,48,.05);border-color:rgba(26,16,48,.15);box-shadow:0 6px 20px rgba(26,16,48,.12);}
</style>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Biblia Personal Brandu - AI Personal Brand System</title>
  <!-- fonty lokalnie, zero CDN-u (2026-08-28) -->
  <link rel="stylesheet" href="/assets/fonts/geist.css">
  <link rel="stylesheet" href="/assets/fonts/syne.css">
  <link rel="stylesheet" href="/assets/fonts/jetbrains.css">
<link rel="stylesheet" href="/assets/js/chrome.css?v=13">
  <style>
    /* Wordmark - klasy z apbs-brand.css, wlined, bo tamten plik nie stoi na contentforge. */
    .apbs-nav__logo { display:flex; align-items:center; gap:12px; text-decoration:none; color:var(--white); }
    .apbs-nav__badge {
      width:36px; height:36px; border-radius:24%;
      background:var(--brand-gradient);
      padding:2.5px; display:flex; align-items:center; justify-content:center; flex-shrink:0;
    }
    .apbs-nav__badge-inner {
      width:100%; height:100%; border-radius:20%; background:var(--bg);
      display:flex; align-items:center; justify-content:center;
      font-family:'Syne', sans-serif; font-weight:800; font-size:12px;
      letter-spacing:-0.04em; color:var(--white);
    }
    .apbs-nav__name {
      font-family:'Syne', sans-serif; font-weight:800; font-size:13px;
      letter-spacing:-0.02em; color:var(--white);
    }

    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root{
  --font-display:'Geist',-apple-system,BlinkMacSystemFont,'SF Pro Display','Segoe UI',Roboto,sans-serif; /* kanon - nagłówki */
  --font-body:'Geist',-apple-system,BlinkMacSystemFont,'SF Pro Text','Segoe UI',Roboto,sans-serif; /* kanon - treść */
  --font-mono:'JetBrains Mono',ui-monospace,SFMono-Regular,Menlo,monospace; /* kanon - dane */
  --bg-base:#0F0A1E; /* kanon - tło dark */
  --bg-card:rgba(255,255,255,0.05); /* kanon - karta szkła */
  --bg-card-hover:rgba(255,255,255,0.08); /* kanon - hover karty */
  --bg-card-solid:#1a1035; /* kanon platformy - nieprzezroczysty panel */
  --bg-input:rgba(0,0,0,0.3); /* kanon - pole dark */
  --bg-elevated:rgba(255,255,255,0.05); /* kanon - warstwa wyniesiona */
  --text-primary:#f1f5f9; /* kanon - tekst główny */
  --text-secondary:#cbd5e1; /* kanon - tekst pomocniczy */
  --text-muted:#94a3b8; /* kanon - tekst drugorzędny */
  --text-faint:#64748b; /* kanon - najsłabszy opis */
  --border:rgba(255,255,255,0.10); /* kanon - krawędź szkła */
  --border-strong:rgba(255,255,255,0.20); /* kanon - krawędź aktywna */
  --shadow-card:0 4px 12px rgba(0,0,0,0.15); /* kanon - cień karty */
  --pd-pink-bubble:#FB8FC7; /* kanon - początek gradientu */
  --pd-pink:#FF6BAE; /* kanon - róż marki */
  --pd-magenta:#C92AE0; /* kanon - magenta marki */
  --pd-violet-vivid:#7C3DFF; /* kanon - fiolet marki */
  --pd-success:#10b981; /* kanon - sukces */
  --pd-amber:#F59E0B; /* kanon - ostrzeżenie */
  --brand-gradient:linear-gradient(135deg,#FB8FC7 0%,#FF6BAE 33%,#C92AE0 66%,#7C3DFF 100%);
      /* Geometria kontrolek topbara - jedno zrodlo, te same wartosci
         co w Content Forge. Wczesniej pasek mial trzy rozne wysokosci
         i dwa rozne promienie. */
      --chip-h:32px;
      --chip-r:999px;
      --ring-focus:rgba(124,61,255,0.55);
      --eo-quart:cubic-bezier(0.25,1,0.5,1);
      --eo-quint:cubic-bezier(0.22,1,0.36,1); /* kanon - jedyny gradient marki */
  --bg:var(--bg-base); /* alias - tło */
  --surface:var(--bg-card); /* alias - podstawowa karta */
  --surface2:var(--bg-card-hover); /* alias - hover i pola */
  --surface3:rgba(255,255,255,0.10); /* warstwa pomocnicza nad kartą */
  --surface4:rgba(255,255,255,0.14); /* warstwa pomocnicza aktywna */
  --border2:var(--border-strong); /* alias - mocniejsza krawędź */
  --text:var(--text-primary); /* alias */
  --text-dim:var(--text-muted); /* alias - tekst drugorzędny */
  --purple:var(--pd-violet-vivid); /* alias - 23 użycia */
  --purple-soft:rgba(124,61,255,0.15); /* warstwa fioletu */
  --purple-border:rgba(124,61,255,0.30); /* krawędź fioletu */
  --pink:var(--pd-pink); /* alias - róż marki */
  --pink-soft:rgba(255,107,174,0.12); /* warstwa różu */
  --gold:#C9A84C; /* decyzja autorki - zostaje; VPS mial tu roz */
  --gold-bright:#E8B84C; /* jasny stop zlota */
  --gold-ink:#0A0600; /* kontrast tekstu na zlocie */
  --gold-soft:rgba(201,168,76,0.15); /* warstwa zlota */
  --gold-border:rgba(201,168,76,0.35); /* krawedz zlota */
  --green:var(--pd-success); /* alias - status sukcesu */
  --green-soft:rgba(16,185,129,0.10); /* warstwa sukcesu */
  --green-border:rgba(16,185,129,0.30); /* krawedz sukcesu */
  --orange:var(--pd-amber); /* alias - ostrzezenie */
  --cyan:#22D3EE; /* alias zgodnosci */
  --sidebar-w:246px; /* istniejaca geometria Biblii */
  --nav-h:56px; /* geometria 1:1 z CF */
  --tab-h:48px;
  --radius-sm:12px; /* kanon - pola */
  --radius-md:16px; /* kanon - karty */
  --radius-lg:16px; /* kanon - karty */
  --radius-xl:20px; /* panele - 99px zginalby ksztalt */
  --shadow-sm:var(--shadow-card);
  --shadow-md:0 8px 24px rgba(0,0,0,0.30);
  --shadow-lg:0 20px 60px rgba(0,0,0,0.55);
  --shadow:0 8px 24px rgba(0,0,0,0.40);
  --glow-purple:0 0 24px rgba(124,61,255,0.35);
  --glow-gold:0 0 24px rgba(201,168,76,0.40);
  --purple-bg:rgba(124,61,255,0.08);
  --green-bg:rgba(16,185,129,0.08);
  --gold-bg:rgba(201,168,76,0.08); /* alias - 61 uzyc --gold w Biblii */
  --pink-bg:rgba(255,107,174,0.08);
  --pink-border:rgba(255,107,174,0.30);
  --grad-bp:var(--brand-gradient);
  --grad-full:var(--brand-gradient);
  --z-base:1; --z-dropdown:100; --z-sticky:190; --z-nav:200; --z-drawer:400;
  --z-modal:500; --z-pdd:600; --z-toast:700; --z-noise:800;
  --ease-out:cubic-bezier(0.23,1,0.32,1);
  --ease-quart:cubic-bezier(0.25,1,0.5,1);
  --ease-quint:cubic-bezier(0.22,1,0.36,1);
  /* Brand bible: rodzina ease-out exponential, w zrodle "NO bounce".
     Nazwy zostaja, bo maja uzycia - zmieniamy krzywa. */
  --ease-spring:cubic-bezier(0.22,1,0.36,1);
  --ease-smooth:var(--ease-quart);
  --ease-bounce:cubic-bezier(0.22,1,0.36,1);
  --t-instant:80ms; --t-fast:180ms; --t-base:280ms; --t-slow:480ms; --t-deliberate:700ms;
  --text-on-gradient:#fff;
  --text-on-gradient-sub:rgba(255,255,255,.7);
  --spinner-border:rgba(255,255,255,0.30);
  --spinner-top:#fff;
  --error-text:#FF5C5C;
  --card-bg:var(--bg-card);
  --card-border:var(--border);
  --bg-main:var(--bg); --text-main:var(--text);
  --accent:var(--purple); --accent2:var(--pink); --card:var(--bg-card);
  /* aliasy Biblii - stare nazwy zostaja, zmieniamy wartosci */
  --bg2:#07070F;
  --gold-l:var(--gold-bright);
  --gold-glow:rgba(201,168,76,0.20);
  --gold-bg2:rgba(201,168,76,0.12);
  --purple-g:rgba(124,61,255,0.18);
  --pink-g:rgba(255,107,174,0.18);
  --lav:#C4B5FD;
  --white:var(--text-primary);
  --dim:rgba(255,255,255,0.52);
  --dim2:rgba(255,255,255,0.18);
  --dim3:rgba(255,255,255,0.07);
  --dim4:rgba(255,255,255,0.03);
}

    html, body {
      width: 100%; height: 100%;
      /* Ambient marki - te same dwie poswiaty co w Content Forge.
         Bez nich tlo jest plaska plama i cala reszta wyglada na szara,
         nawet gdy kolory sa poprawne. */
      background:
        radial-gradient(ellipse 90% 70% at 15% 0%, rgba(124,61,255,0.16) 0%, transparent 55%),
        radial-gradient(ellipse 80% 60% at 85% 100%, rgba(255,107,174,0.13) 0%, transparent 55%),
        var(--bg);
      background-attachment: fixed;
      color: var(--white);
      font-family: var(--font-body);
      font-weight: 300;
      overflow: hidden;
    }

    /* ── TOP BAR ── */
    /* ═══ Kontrolki topbara - jedna geometria (jak w Content Forge) ═══ */
    .nav-chip{
      display:inline-flex;align-items:center;justify-content:center;gap:7px;
      height:var(--chip-h);padding:0 13px;
      border-radius:var(--chip-r);
      border:1px solid rgba(255,255,255,.12);
      background:rgba(255,255,255,.045);
      -webkit-backdrop-filter:blur(10px) saturate(180%);
      backdrop-filter:blur(10px) saturate(180%);
      color:var(--dim,rgba(240,238,255,.7));
      font-family:var(--font-body);font-size:12px;font-weight:600;
      letter-spacing:-0.01em;line-height:1;white-space:nowrap;
      text-decoration:none;cursor:pointer;flex-shrink:0;
      transition:background var(--t-fast,.18s) var(--ease-out,ease),
                 border-color var(--t-fast,.18s) var(--ease-out,ease),
                 color var(--t-fast,.18s) var(--ease-out,ease);
    }
    .nav-chip:hover{background:rgba(255,255,255,.08);border-color:rgba(255,255,255,.2);color:#fff;}
    .nav-chip:active{background:rgba(255,255,255,.11);}
    .nav-chip:focus-visible{outline:2px solid var(--ring-focus);outline-offset:2px;}
    .nav-chip.is-icon{width:var(--chip-h);padding:0;}
    .nav-chip svg{display:block;flex-shrink:0;}
    .nav-chip.is-exit:hover{border-color:rgba(255,107,174,.45);background:rgba(255,107,174,.12);color:#FF6BAE;}

    /* Animacja ikon - ten sam mechanizm co na platformie i w Content Forge */
    .pi-a{transition:transform .4s cubic-bezier(.22,1,.36,1), filter .4s ease;}
    .pi-a [pathLength]{stroke-dasharray:1;stroke-dashoffset:0;}
    .sec-nav-item:hover .pi-a,a:hover .pi-a,button:hover .pi-a,.pi-a:hover{
      transform:scale(1.12);filter:drop-shadow(0 0 7px currentColor);
    }
    .sec-nav-item:hover .pi-a [pathLength],a:hover .pi-a [pathLength],button:hover .pi-a [pathLength],.pi-a:hover [pathLength]{
      animation:ic-draw .62s cubic-bezier(.22,1,.36,1);
    }
    @keyframes ic-draw{from{stroke-dashoffset:1}to{stroke-dashoffset:0}}
    @media(prefers-reduced-motion:reduce){
      .pi-a{transition:none;}
      a:hover .pi-a,button:hover .pi-a{transform:none;filter:none;}
      .pi-a [pathLength]{animation:none!important;}
    }
    #bibliaProfileSwitcher .ps-trigger{
      height:var(--chip-h)!important;padding:0 13px!important;
      border-radius:var(--chip-r)!important;
      border:1px solid rgba(255,255,255,.12)!important;
      background:rgba(255,255,255,.045)!important;
      font-size:12px!important;font-weight:600!important;
      display:inline-flex!important;align-items:center!important;gap:7px!important;
    }
    #bibliaProfileSwitcher .ps-trigger:hover{background:rgba(255,255,255,.08)!important;}

    .topbar {
      position: fixed; top: 0; left: 0; right: 0;
      height: 58px; z-index: 200;
      background: rgba(15,10,30,0.90);
      -webkit-backdrop-filter: blur(20px) saturate(180%);
      backdrop-filter: blur(20px) saturate(180%);
      border-bottom: 1px solid var(--border);
      box-shadow: inset 0 1px 0 rgba(255,255,255,0.12);
      display: flex; align-items: center;
      padding: 0 24px; gap: 0;
    }
    .topbar-identity {
      display: flex; flex-direction: column;
      min-width: 220px; gap: 1px;
    }
    .topbar-name-wrap {
      display: flex; align-items: center; gap: 7px;
    }
    .topbar-name {
      font-family: var(--font-display);
      font-size: 11px; font-weight: 600;
      letter-spacing: 0.16em; text-transform: uppercase;
      color: var(--gold);
      background: none; border: none;
      width: 160px; padding: 2px 0;
      border-bottom: 1px solid transparent;
      transition: border-color 0.2s ease;
    }
    .topbar-name:focus { border-bottom-color: var(--dim2); }
    .topbar-name::placeholder { color: rgba(255,107,174,0.35); }
    .topbar-niche {
      font-size: 11px; color: var(--dim);
      font-style: italic; line-height: 1.3;
      max-width: 400px;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .topbar-niche.has-value { color: rgba(255,107,174,0.65); font-style: normal; }

    .topbar-center {
      flex: 1; text-align: center;
    }
    .topbar-title {
      font-family: var(--font-display);
      font-size: 13px; font-weight: 800;
      letter-spacing: 0.2em; text-transform: uppercase;
      background: linear-gradient(135deg, var(--gold) 0%, var(--gold-l) 50%, var(--gold) 100%);
      -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;
    }
    .topbar-subtitle {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 500;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--dim2); margin-top: 2px;
    }

    .topbar-actions {
      display: flex; align-items: center; gap: 12px;
      min-width: 220px; justify-content: flex-end;
    }
    .progress-pill {
      /* geometrie niesie .nav-chip - tutaj zostaje tylko barwa stanu */
      font-family: var(--font-display);
      font-size: 11px; font-weight: 600;
      letter-spacing: 0.12em;
      color: var(--gold);
      background: var(--gold-bg);
      border: 1px solid rgba(255,107,174,0.2);
      border-radius: 999px; padding: 4px 12px;
    }
    .btn-export-all {
      display:inline-flex;align-items:center;justify-content:center;gap:8px;
      height:var(--chip-h);padding:0 16px;
      background:var(--brand-gradient);
      border:none;border-radius:var(--chip-r);
      color:#fff;font-family:var(--font-body);font-size:12px;font-weight:600;
      letter-spacing:-.01em;cursor:pointer;flex-shrink:0;white-space:nowrap;
      box-shadow:0 4px 14px rgba(201,42,224,.26), inset 0 1px 0 rgba(255,255,255,.22);
      transition:transform .16s var(--eo-quart), box-shadow .28s var(--eo-quint);
    }
    .btn-export-all:hover{transform:translateY(-1px);box-shadow:0 8px 22px rgba(201,42,224,.36), inset 0 1px 0 rgba(255,255,255,.3);}
    .btn-export-all:active{transform:translateY(0) scale(.985);}
    .btn-export-all:focus-visible{outline:2px solid var(--ring-focus);outline-offset:3px;}
    .btn-export-all.copied { background: linear-gradient(135deg, #00A86B 0%, #00C875 100%); color: white; }

    /* ── APP LAYOUT ── */
    .app {
      position: fixed;
      top: 58px; left: 0; right: 0; bottom: 0;
      display: flex;
    }

    /* ── SIDEBAR ── */
    .sidebar {
      width: 246px; flex-shrink: 0;
      background:
        radial-gradient(ellipse 120% 40% at 0% 0%, rgba(124,61,255,0.10) 0%, transparent 60%), rgba(255,107,174,0.025);
      border-right: 1px solid rgba(255,107,174,0.1);
      display: flex; flex-direction: column;
      overflow-y: auto;
      overflow-x: hidden;
      -webkit-backdrop-filter:blur(20px) saturate(180%);
      backdrop-filter:blur(20px) saturate(180%);
    }
    .sidebar::-webkit-scrollbar { width: 4px; }
    .sidebar::-webkit-scrollbar-track { background: transparent; }
    .sidebar::-webkit-scrollbar-thumb { background: rgba(255,107,174,0.2); border-radius: 6px; }

    .sidebar-head {
      padding: 18px 18px 12px;
      border-bottom: 1px solid var(--dim3);
    }
    .sidebar-head-label {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--dim2); margin-bottom: 6px;
    }
    .overall-progress-bar {
      height: 3px; background: var(--dim3); border-radius: 6px; overflow: hidden;
    }
    .overall-progress-fill {
      height: 100%;
      background: linear-gradient(90deg, var(--gold), var(--gold-l), var(--pink));
      border-radius: 6px; transition: width 0.5s ease;
      width: 0%;
    }
    .sidebar-progress-text {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.12em; color: var(--gold);
      margin-top: 5px;
    }

    .sidebar-nav { flex: 1; padding: 10px 0; }

    /* ═══ Nawigacja boczna - ten sam jezyk co Content Forge ═══
       Gruby pasek z boku zastapiony wypelnieniem: zaznaczenie jest plama,
       nie obrysem. Stan "zamkniete" niesie kolor numeru, nie kolejna kreska. */
    .sec-nav-item {
      display: flex; align-items: flex-start; gap: 11px;
      margin: 1px 8px; padding: 10px 11px;
      border-radius: 10px; border: 0;
      cursor: pointer; position: relative;
      transition: background .18s cubic-bezier(0.23,1,0.32,1),
                  transform .16s var(--eo-quart, cubic-bezier(0.25,1,0.5,1));
    }
    .sec-nav-item:hover { background: rgba(255,255,255,0.045); }
    .sec-nav-item:active { transform: scale(.985); }
    .sec-nav-item:focus-visible { outline:2px solid var(--ring-focus); outline-offset:-2px; }
    .sec-nav-item.is-active-view {
      background: linear-gradient(135deg, rgba(255,107,174,0.10) 0%, rgba(201,42,224,0.12) 45%, rgba(124,61,255,0.18) 100%);
      box-shadow: inset 0 1px 0 rgba(255,255,255,0.14);
      -webkit-backdrop-filter: blur(12px) saturate(180%);
      backdrop-filter: blur(12px) saturate(180%);
    }
    .sec-nav-item.is-active-view::after{
      content:'';position:absolute;left:0;right:0;top:0;height:2px;
      background:var(--brand-gradient);
      -webkit-mask-image:linear-gradient(90deg,transparent 0%,#000 22%,#000 78%,transparent 100%);
      mask-image:linear-gradient(90deg,transparent 0%,#000 22%,#000 78%,transparent 100%);
      filter:blur(.6px);opacity:.85;border-radius:6px;
    }
    .sec-nav-item.state-locked { opacity: 0.4; cursor: pointer; }
    .sec-nav-item.state-locked:hover { opacity: 0.6; }
    .sec-nav-item.state-closed .sec-nav-num {
      width: 24px; height: 24px;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-family: var(--font-display);
      font-size: 11px; font-weight: 700;
      flex-shrink: 0;
      border: 1px solid rgba(255,255,255,0.10);
      transition: border-color .18s ease, color .18s ease, background .18s ease;
    }
    [data-theme="light"] .sec-nav-item:hover { background: rgba(0,0,0,0.04); }

    .sec-nav-num {
      width: 26px; height: 26px;
      border-radius: 8px;
      display: flex; align-items: center; justify-content: center;
      font-family: var(--font-display);
      font-size: 11px; font-weight: 800;
      flex-shrink: 0;
      border: 1px solid var(--dim3);
      background: var(--dim4);
      color: var(--dim);
      transition: background-color,border-color,color,box-shadow,transform,opacity 0.2s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
    }
    .state-active .sec-nav-num,
    .is-active-view .sec-nav-num {
      background: var(--gold-bg2);
      border-color: rgba(255,107,174,0.35);
      color: var(--gold-l);
    }
    .state-closed .sec-nav-num {
      background: linear-gradient(135deg, rgba(255,107,174,0.2), rgba(251,143,199,0.1));
      border-color: var(--dim2);
      color: var(--gold);
    }

    .sec-nav-body { flex: 1; min-width: 0; }
    .sec-nav-name {
      font-family: var(--font-display);
      font-size: 12px; font-weight: 700;
      line-height: 1.2; margin-bottom: 3px;
      color: var(--dim);
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .is-active-view .sec-nav-name { color: var(--white); }
    .state-closed .sec-nav-name { color: rgba(255,107,174,0.75); }
    .sec-nav-tag {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.12em; text-transform: uppercase;
      color: var(--dim2);
    }
    .state-active .sec-nav-tag { color: rgba(255,107,174,0.5); }
    .state-closed .sec-nav-tag { color: rgba(0,200,117,0.6); }

    .sec-nav-icon {
      font-size: 13px; flex-shrink: 0; margin-top: 6px;
    }

    /* Sidebar divider */
    .sidebar-divider {
      height: 1px; background: var(--dim3);
      margin: 6px 14px;
    }

    /* Branding */
    .sidebar-brand {
      padding: 14px 16px 16px;
      border-top: 1px solid var(--dim3);
      display: flex; flex-direction: column; gap: 6px;
    }
    .brand-row {
      display: flex; align-items: center; gap: 8px;
    }
    .if-logo svg { display: block; }
    .brand-text-block { display: flex; flex-direction: column; gap: 1px; }
    .brand-program {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.16em; text-transform: uppercase;
      color: rgba(151,125,255,0.65);
    }
    .brand-author {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 500;
      letter-spacing: 0.12em; text-transform: uppercase;
      color: var(--dim2);
    }

    /* ── MAIN CONTENT ── */
    .main-content {
      flex: 1; overflow-y: auto;
      padding: 36px 48px 60px;
      background: var(--bg);
    }
    .main-content::-webkit-scrollbar { width: 6px; }
    .main-content::-webkit-scrollbar-track { background: transparent; }
    .main-content::-webkit-scrollbar-thumb { background: rgba(255,107,174,0.15); border-radius: 6px; }

    /* ── SECTION PANELS ── */
    .section-panel { display: none; animation: fadeUp 0.35s ease both; }
    .section-panel.visible { display: block; }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(14px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .section-header {
      display: flex; align-items: flex-start;
      justify-content: space-between; gap: 16px;
      margin-bottom: 28px;
    }
    .section-header-left { flex: 1; }
    .section-num-badge {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--gold); margin-bottom: 7px;
      display: flex; align-items: center; gap: 8px;
    }
    .section-lesson-tag {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.14em; text-transform: uppercase;
      padding: 3px 8px; border-radius: 6px;
      color: var(--dim2);
      border: 1px solid var(--dim3);
      background: var(--dim4);
    }
    .state-active .section-lesson-tag  { color: rgba(255,107,174,0.55); border-color: rgba(255,107,174,0.18); background: rgba(255,107,174,0.05); }
    .state-closed .section-lesson-tag  { color: rgba(0,200,117,0.65); border-color: rgba(0,200,117,0.2); background: rgba(0,200,117,0.05); }

    .section-title {
      font-family: var(--font-display);
      font-size: clamp(22px, 2.5vw, 32px);
      font-weight: 800; line-height: 1.1;
      letter-spacing: -0.02em;
    }
    .section-desc {
      font-size: 13px; color: var(--dim);
      line-height: 1.65; margin-top: 8px;
      max-width: 600px;
    }

    /* ── LOCKED OVERLAY ── */
    .locked-overlay {
      position: relative;
      border: 1px solid rgba(255,255,255,0.06);
      border-radius: 16px;
      padding: 48px 40px;
      text-align: center;
      background: var(--dim4);
      overflow: hidden;
    }
    .locked-overlay::before {
      content: '';
      position: absolute; inset: 0;
      background: radial-gradient(ellipse at 50% 30%, rgba(255,107,174,0.04) 0%, transparent 70%);
      pointer-events: none;
    }
    .locked-icon { font-size: 36px; margin-bottom: 16px; opacity: 0.5; }
    .locked-title {
      font-family: var(--font-display);
      font-size: 18px; font-weight: 700;
      color: var(--dim2); margin-bottom: 8px;
    }
    .locked-lesson {
      font-family: var(--font-display);
      font-size: 12px; font-weight: 600;
      letter-spacing: 0.14em; text-transform: uppercase;
      color: var(--dim2);
      margin-bottom: 20px;
    }
    .locked-desc { font-size: 13px; color: var(--dim2); max-width: 400px; margin: 0 auto 24px; line-height: 1.6; }
    .btn-unlock {
      padding: 11px 28px; border-radius: 8px;
      border: 1px solid rgba(255,107,174,0.3);
      background: var(--gold-bg);
      color: var(--gold-l);
      font-family: var(--font-display);
      font-size: 13px; font-weight: 700;
      cursor: pointer; transition: transform var(--t-fast) var(--ease-out), box-shadow var(--t-fast) var(--ease-out), background var(--t-fast) var(--ease-out), border-color var(--t-fast) var(--ease-out);
      letter-spacing: 0.015em;
    }
    .btn-unlock:hover { background: var(--gold-bg2); border-color: var(--gold); box-shadow: 0 0 20px var(--gold-glow); }

    /* Inline unlock confirm */
    .unlock-confirm {
      display: none; margin-top: 16px;
      background: var(--gold-bg);
      border: 1px solid rgba(255,107,174,0.2);
      border-radius: 10px; padding: 14px 20px;
      font-size: 13px; color: var(--dim);
    }
    .unlock-confirm.show { display: block; }
    .unlock-confirm-btns { display: flex; gap: 8px; justify-content: center; margin-top: 10px; }
    .btn-confirm-yes {
      padding: 8px 20px; border-radius: 8px; border: none;
      background: linear-gradient(135deg, var(--gold) 0%, var(--gold-l) 100%);
      color: #fff; font-family: var(--font-display);
      font-size: 12px; font-weight: 800;
      cursor: pointer; transition: background-color,border-color,color,box-shadow,transform,opacity 0.2s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
    }
    .btn-confirm-yes:hover { transform: translateY(-1px); box-shadow: 0 4px 16px var(--gold-glow); }
    .btn-confirm-no {
      padding: 8px 16px; border-radius: 8px;
      border: 1px solid var(--dim2); background: transparent;
      color: var(--dim); font-family: var(--font-body);
      font-size: 12px; cursor: pointer;
    }

    /* ── SECTION CONTENT ── */
    .section-content { position: relative; }

    /* Closed seal */
    .section-panel.state-closed .section-fields {
      border: 1px solid rgba(255,107,174,0.25);
      border-radius: 12px; padding: 24px;
      background: rgba(255,107,174,0.03);
      position: relative;
    }
    .section-panel.state-closed .section-fields::before {
      content: '';
      position: absolute; inset: 0;
      border-radius: 12px;
      background: radial-gradient(ellipse at 10% 0%, rgba(255,107,174,0.06) 0%, transparent 50%);
      pointer-events: none;
    }
    .closed-stamp {
      display: none;
      align-items: center; gap: 8px;
      margin-bottom: 16px;
      padding: 8px 14px; border-radius: 8px;
      background: rgba(0,200,117,0.06);
      border: 1px solid rgba(0,200,117,0.15);
    }
    .state-closed .closed-stamp { display: flex; }
    /* Zgloszenie uzytkownika (08.09): "czy zamknietej sekcji nie da sie edytowac?" - przycisk "Edytuj ponownie"
       siedzial tylko na samym dole sekcji, malym drukiem; pola wygladaly na zablokowane na stale.
       Teraz stoi tez w pieczatce u gory, a klikniecie w zablokowane pole podswietla pieczatke. */
    .closed-stamp-text { flex: 1; }
    .stamp-edytuj { margin-left: auto; padding: 6px 12px; border-radius: 999px; border: 1px solid rgba(0,200,117,0.4); background: transparent; color: var(--green, #00c875); font-family: var(--font-body, inherit); font-size: 11px; font-weight: 700; letter-spacing: 0.04em; cursor: pointer; white-space: nowrap; transition: background 0.2s, box-shadow 0.2s; }
    .stamp-edytuj:hover { background: rgba(0,200,117,0.12); }
    .closed-stamp.pulsuj { animation: stampPuls 0.9s ease-out 2; }
    @keyframes stampPuls { 0% { box-shadow: 0 0 0 0 rgba(0,200,117,0.45); } 100% { box-shadow: 0 0 0 14px rgba(0,200,117,0); } }
    .closed-stamp-text {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.14em; text-transform: uppercase;
      color: rgba(0,200,117,0.75);
    }

    /* ── FIELD GROUPS ── */
    .field-group {
      margin-bottom: 20px;
    }
    .field-label {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--gold);
      margin-bottom: 6px;
      display: flex; align-items: center; gap: 8px;
    }
    .field-hint {
      font-size: 12px; color: var(--dim2);
      font-style: italic; margin-bottom: 6px;
      line-height: 1.5;
    }
    .field-input, .field-textarea, .field-select {
      width: 100%;
      background: rgba(255,255,255,0.04);
      border: 1px solid rgba(255,255,255,0.09);
      border-radius: 8px; color: var(--white);
      font-family: var(--font-body); font-size: 13.5px;
      font-weight: 300; padding: 10px 13px;
      transition: border-color 0.2s ease, background 0.2s ease;
      line-height: 1.6;
    }
    .field-textarea { resize: vertical; min-height: 80px; }
    .field-input:focus, .field-textarea:focus {
      border-color: rgba(255,107,174,0.45);
      background: rgba(255,107,174,0.04);
    }
    .field-input::placeholder, .field-textarea::placeholder { color: rgba(255,255,255,0.18); font-style: italic; }
    .state-closed .field-input, .state-closed .field-textarea { pointer-events: none; opacity: 0.8; }

    .field-row { display: flex; gap: 12px; }
    .field-row .field-group { flex: 1; }

    .fields-divider {
      display: flex; align-items: center; gap: 12px;
      margin: 22px 0 18px;
    }
    .fields-divider-line { flex: 1; height: 1px; background: var(--dim3); }
    .fields-divider-label {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--dim2); white-space: nowrap;
    }

    /* ── LIVE TEMPLATE PREVIEW ── */
    .template-preview-wrap {
      margin-top: 18px;
      padding: 20px 22px;
      border-radius: 12px;
      border: 1px solid rgba(255,107,174,0.2);
      background: linear-gradient(135deg, rgba(255,107,174,0.06) 0%, rgba(251,143,199,0.03) 100%);
    }
    .template-preview-label {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: rgba(255,107,174,0.55);
      margin-bottom: 10px;
    }
    .template-preview-text {
      font-family: var(--font-display);
      font-size: clamp(16px, 2vw, 22px);
      font-weight: 700; line-height: 1.35;
      color: var(--dim);
    }
    .tpl-slot {
      display: inline;
      color: rgba(255,107,174,0.45);
      font-style: italic;
      transition: color 0.2s ease;
    }
    .tpl-slot.filled {
      color: var(--gold-l);
      font-style: normal;
    }
    .tpl-inputs { display: flex; gap: 10px; margin-top: 14px; }
    .tpl-inputs .field-group { flex: 1; }
    .tpl-inputs .field-label { color: rgba(255,107,174,0.65); font-size: 10px; }

    /* Certainty template */
    .certainty-template-preview {
      font-family: var(--font-body);
      font-size: 14.5px; font-weight: 400;
      line-height: 1.7; color: var(--dim);
    }

    /* ── ITERATION BLOCKS ── */
    .iteration-blocks { display: flex; flex-direction: column; gap: 12px; }
    .iteration-block {
      border: 1px solid var(--dim3);
      border-radius: 10px; padding: 16px;
      background: var(--dim4); position: relative;
    }
    .iteration-block.final-version {
      border-color: rgba(255,107,174,0.25);
      background: rgba(255,107,174,0.04);
    }
    .iteration-label {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600;
      letter-spacing: 0.16em; text-transform: uppercase;
      margin-bottom: 8px;
    }
    .iteration-block:nth-child(1) .iteration-label { color: rgba(255,59,154,0.6); }
    .iteration-block:nth-child(2) .iteration-label { color: rgba(151,125,255,0.7); }
    .iteration-block.final-version .iteration-label { color: var(--gold); }

    /* ── FILAR BLOCKS ── */
    .filar-blocks { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
    .filar-block {
      border: 1px solid var(--dim3);
      border-radius: 10px; padding: 16px;
      background: var(--dim4);
      position: relative;
    }
    .filar-block::before {
      content: ''; position: absolute;
      top: 0; left: 0; right: 0; height: 2px;
      border-radius: 10px 10px 0 0;
    }
    .filar-block:nth-child(1)::before { background: linear-gradient(90deg, var(--gold), transparent); }
    .filar-block:nth-child(2)::before { background: linear-gradient(90deg, var(--pink), transparent); }
    .filar-block:nth-child(3)::before { background: linear-gradient(90deg, var(--purple), transparent); }
    .filar-block:nth-child(4)::before { background: linear-gradient(90deg, rgba(0,200,117,1), transparent); }
    .filar-block:nth-child(5)::before { background: linear-gradient(90deg, #7aa0ff, transparent); }
    .filar-block:nth-child(5) { grid-column: 1 / -1; width: calc(50% - 7px); }
    .filar-blocks.has-f6 .filar-block:nth-child(5) { grid-column: auto; width: auto; }
    .filar-num {
      font-family: var(--font-display);
      font-size: 11px; font-weight: 800;
      margin-bottom: 8px;
      display: flex; align-items: center; gap: 6px;
    }
    .filar-pct-wrap {
      display: flex; align-items: center; gap: 4px;
      font-family: var(--font-display);
      font-size: 10px; font-weight: 600; opacity: 0.6;
    }
    .filar-pct-input {
      width: 42px; background: rgba(255,255,255,0.06);
      border: 1px solid rgba(255,255,255,0.12); border-radius: 6px;
      color: inherit; font-family: var(--font-display);
      font-size: 11px; font-weight: 700; text-align: center;
      padding: 1px 4px;
    }
    .filar-pct-input:focus { border-color: rgba(255,255,255,0.3); }
    .filar-block:nth-child(1) .filar-num { color: var(--gold); }
    .filar-block:nth-child(2) .filar-num { color: var(--pink); }
    .filar-block:nth-child(3) .filar-num { color: var(--purple); }
    .filar-block:nth-child(4) .filar-num { color: var(--green); }
    .filar-block:nth-child(5) .filar-num { color: #7aa0ff; }
    .filar-block:nth-child(6) .filar-num { color: var(--pink); }
    .filar-block:nth-child(7) .filar-num { color: var(--purple); }
    .filar-block:nth-child(6)::before { background: linear-gradient(90deg, var(--pink), transparent); }
    .filar-block:nth-child(7)::before { background: linear-gradient(90deg, var(--purple), transparent); }
    .filar-block.filar-optional { display: none; }
    .filar-block.filar-optional.visible { display: block; }
    .filar-add-btn {
      display: flex; align-items: center; gap: 8px;
      background: rgba(255,255,255,0.04); border: 1px dashed rgba(255,255,255,0.15);
      border-radius: 8px; padding: 10px 14px; cursor: pointer;
      font-size: 12px; font-weight: 600; color: var(--text-muted);
      transition: border-color 0.2s, color 0.2s; width: 100%;
    }
    .filar-add-btn:hover { border-color: rgba(255,255,255,0.3); color: var(--text); }
    .styl-nagrywania-opts {
      display: flex; gap: 8px; flex-wrap: wrap; margin-top: 4px;
    }
    .styl-opt {
      padding: 6px 14px; border-radius: 20px;
      border: 1px solid rgba(255,255,255,0.12);
      background: rgba(255,255,255,0.04);
      color: rgba(255,255,255,0.45);
      font-family: var(--font-display);
      font-size: 12px; font-weight: 600; letter-spacing: 0.04em;
      cursor: pointer; transition: background-color,border-color,color,box-shadow,transform,opacity 0.18s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
    }
    .styl-opt:hover { border-color: rgba(255,107,174,0.35); color: var(--gold-l); }
    .styl-opt.selected {
      border-color: var(--gold);
      background: var(--gold-bg);
      color: var(--gold-l);
    }
    .styl-opt.dominant {
      border-color: var(--gold);
      background: linear-gradient(135deg, rgba(255,107,174,0.22) 0%, rgba(255,107,174,0.08) 100%);
      color: var(--gold);
      box-shadow: 0 0 10px rgba(255,107,174,0.25);
    }
    .styl-opt.dominant::after {
      content: ' ★'; font-size: 10px;
    }
    .styl-hint {
      font-size: 10px; color: var(--text-muted); margin-top: 6px; opacity: 0.6;
    }

    /* ── AVATAR TYPE SELECTOR ── */
    .avatar-type-grid {
      display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;
      margin-bottom: 14px;
    }
    .avatar-type-card {
      border: 1px solid var(--dim3); border-radius: 12px;
      padding: 14px 10px; text-align: center; cursor: pointer;
      background: var(--dim4); transition: background-color,border-color,color,box-shadow,transform,opacity 0.18s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
      display: flex; flex-direction: column; align-items: center; gap: 6px;
    }
    .avatar-type-card:hover { border-color: rgba(255,255,255,0.2); background: rgba(255,255,255,0.04); }
    .avatar-type-card .atc-emoji { font-size: 28px; line-height: 1; }
    .avatar-type-card .atc-name {
      font-family: var(--font-display); font-size: 11px; font-weight: 800;
      letter-spacing: 0.06em; text-transform: uppercase;
    }
    .avatar-type-card .atc-desc {
      font-size: 10px; color: var(--text-muted); line-height: 1.3; opacity: 0.7;
    }
    .avatar-type-card.selected-f {
      border-color: #ff7eb3; background: rgba(255,126,179,0.08);
    }
    .avatar-type-card.selected-f .atc-name { color: #ff7eb3; }
    .avatar-type-card.selected-m {
      border-color: #7ab4ff; background: rgba(122,180,255,0.08);
    }
    .avatar-type-card.selected-m .atc-name { color: #7ab4ff; }
    .avatar-type-card.selected-u {
      border-color: var(--gold); background: var(--gold-bg);
    }
    .avatar-type-card.selected-u .atc-name { color: var(--gold); }

    /* ── AVATAR CARD ── */
    .avatar-card {
      border: 1px solid rgba(151,125,255,0.2);
      border-radius: 12px; padding: 20px;
      background: rgba(151,125,255,0.04);
    }
    .avatar-card.typ-f { border-color: rgba(255,126,179,0.25); background: rgba(255,126,179,0.04); }
    .avatar-card.typ-m { border-color: rgba(122,180,255,0.25); background: rgba(122,180,255,0.04); }
    .avatar-card.typ-u { border-color: rgba(255,107,174,0.2); background: rgba(255,107,174,0.03); }

    /* ── SECTION ACTIONS BAR ── */
    .section-actions {
      display: flex; align-items: center; gap: 10px;
      margin-top: 24px; padding-top: 20px;
      border-top: 1px solid var(--dim3);
    }
    .btn-copy-section {
      padding: 9px 18px; border-radius: 8px;
      border: 1px solid rgba(255,107,174,0.25);
      background: var(--gold-bg);
      color: var(--gold-l);
      font-family: var(--font-display);
      font-size: 11px; font-weight: 600;
      letter-spacing: 0.12em; text-transform: uppercase;
      cursor: pointer; transition: background-color,border-color,color,box-shadow,transform,opacity 0.2s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
    }
    .btn-copy-section:hover { background: var(--gold-bg2); box-shadow: 0 0 14px var(--gold-glow); }
    .btn-copy-section.copied { background: rgba(0,200,117,0.1); border-color: rgba(0,200,117,0.25); color: var(--green); }

    .btn-close-section {
      padding: 9px 20px; border-radius: 8px; border: none;
      background: linear-gradient(135deg, var(--gold) 0%, var(--gold-l) 100%);
      color: #fff; font-family: var(--font-display);
      font-size: 12px; font-weight: 800;
      cursor: pointer; letter-spacing: 0.01em;
      transition: transform var(--t-fast) var(--ease-out), box-shadow var(--t-fast) var(--ease-out), background var(--t-fast) var(--ease-out), border-color var(--t-fast) var(--ease-out);
    }
    .btn-close-section:hover { transform: translateY(-1px); box-shadow: 0 5px 18px var(--gold-glow); }
    .state-closed .btn-close-section { display: none; }

    .btn-reopen-section {
      display: none;
      padding: 9px 16px; border-radius: 8px;
      border: 1px solid rgba(255,255,255,0.1);
      background: transparent; color: var(--dim);
      font-family: var(--font-display);
      font-size: 11px; font-weight: 600;
      letter-spacing: 0.12em; text-transform: uppercase;
      cursor: pointer; transition: background-color,border-color,color,box-shadow,transform,opacity 0.2s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
    }
    .btn-reopen-section:hover { border-color: var(--dim2); color: var(--white); }
    .state-closed .btn-reopen-section { display: block; }

    .save-indicator {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 500;
      letter-spacing: 0.12em; color: var(--dim2);
      margin-left: auto;
      opacity: 0; transition: opacity 0.3s ease;
    }
    .save-indicator.show { opacity: 1; }

    /* ── INFO BOX ── */
    .info-box {
      border-radius: 8px; padding: 13px 16px;
      font-size: 12.5px; line-height: 1.65;
      margin-top: 14px;
    }
    .info-box.gold   { background: var(--gold-bg); border-left: 1px solid var(--gold); color: rgba(251,143,199,0.85); }
    .info-box.purple { background: rgba(151,125,255,0.07); border-left: 1px solid var(--purple); color: var(--lav); }
    .info-box.pink   { background: rgba(255,59,154,0.07); border-left: 1px solid var(--pink); color: #FFB3D9; }
    .info-box.green  { background: rgba(0,200,117,0.07); border-left: 1px solid var(--green); color: #7FFFD4; }

    /* ── S8 CHIPS ── */
    .s8-chip-group-label {
      font-family: var(--font-display); font-size: 10px; font-weight: 600;
      letter-spacing: .06em; text-transform: uppercase; color: var(--dim2);
      margin: 12px 0 5px;
    }
    .s8-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 4px; }
    .s8-chip {
      background: var(--dim4); border: 1px solid var(--dim2);
      color: var(--dim); border-radius: 20px;
      padding: 5px 14px; font-size: 12px; font-family: var(--font-display);
      font-weight: 500; cursor: pointer; transition: background-color,border-color,color,box-shadow,transform,opacity .18s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
    }
    .s8-chip:hover { border-color: var(--purple); color: var(--lav); }
    .s8-chip.active {
      background: rgba(151,125,255,0.15); border-color: var(--purple);
      color: var(--purple); font-weight: 600;
    }
    .s8-chip-inne { border-style: dashed; }
    .s8-inne-wrap { margin-top: 10px; }
    /* ── S8 FILE UPLOAD ── */
    .s8-file-section { margin-top: 24px; border: 1px solid var(--dim2); border-radius: 12px; padding: 18px 20px; }
    .s8-file-label { font-family: var(--font-display); font-size: 13px; font-weight: 600; margin-bottom: 5px; }
    .s8-file-hint { font-size: 12px; color: var(--dim); margin-bottom: 14px; }
    .s8-file-drop {
      border: 1px dashed var(--dim2); border-radius: 8px;
      padding: 16px; text-align: center; cursor: pointer;
      font-size: 12px; color: var(--dim); transition: background-color,border-color,color,box-shadow,transform,opacity .18s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
    }
    .s8-file-drop:hover, .s8-file-drop.drag { border-color: var(--purple); color: var(--lav); background: rgba(151,125,255,0.05); }
    .s8-file-preview-wrap { margin-top: 12px; }
    .s8-file-preview-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 6px; font-size: 12px; color: var(--dim); }
    .s8-file-clear { background: none; border: 1px solid var(--dim2); color: var(--dim); border-radius: 6px; padding: 2px 10px; font-size: 11px; cursor: pointer; transition: background-color,border-color,color,box-shadow,transform,opacity .15s var(--ease-out, cubic-bezier(0.23,1,0.32,1)); }
    .s8-file-clear:hover { border-color: var(--pink); color: var(--pink); }
    .s8-file-preview { width: 100%; background: var(--dim4); border: 1px solid var(--dim2); border-radius: 8px; padding: 12px; color: rgba(255,255,255,0.55); font-size: 12px; font-family: var(--font-body); font-weight: 300; resize: vertical; line-height: 1.6; }

    /* ── PAIN DRILL ── */
    .pain-drill-box {
      border: 1px solid rgba(255,59,154,0.2);
      border-radius: 12px; padding: 18px 20px;
      background: rgba(255,59,154,0.03);
      margin-top: 16px;
    }
    .pain-drill-header {
      display: flex; align-items: center; justify-content: space-between;
      margin-bottom: 14px;
    }
    .pain-drill-title {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 700;
      letter-spacing: 0.18em; text-transform: uppercase;
      color: var(--pink);
    }
    .pain-drill-grid {
      display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 10px;
    }
    .pain-drill-level { display: flex; flex-direction: column; gap: 5px; }
    .pain-drill-label {
      font-family: var(--font-display);
      font-size: 10px; font-weight: 700;
      letter-spacing: 0.14em; text-transform: uppercase;
      color: rgba(255,59,154,0.6);
    }
    .btn-copy-drill {
      padding: 5px 14px; border-radius: 6px;
      border: 1px solid rgba(255,59,154,0.3);
      background: rgba(255,59,154,0.08);
      color: #FFB3D9; cursor: pointer;
      font-family: var(--font-display);
      font-size: 11px; font-weight: 600; letter-spacing: 0.04em;
      transition: background-color,border-color,color,box-shadow,transform,opacity 0.18s var(--ease-out, cubic-bezier(0.23,1,0.32,1));
    }
    .btn-copy-drill:hover { background: rgba(255,59,154,0.14); border-color: rgba(255,59,154,0.5); }
    .copy-fb-drill {
      font-size: 11px; color: var(--green);
      opacity: 0; transition: opacity 0.2s ease;
    }
    .copy-fb-drill.show { opacity: 1; }

    /* ── GOLD SWEEP ANIMATION (on unlock) ── */
    @keyframes goldSweep {
      0%   { box-shadow: inset 0 0 0 0 rgba(255,107,174,0); }
      40%  { box-shadow: inset 0 0 60px 0 rgba(255,107,174,0.18); }
      100% { box-shadow: inset 0 0 0 0 rgba(255,107,174,0); }
    }
    .gold-sweep { animation: goldSweep var(--t-deliberate) var(--ease-out) both; }

    @keyframes closeSeal {
      0%   { transform: scale(1); }
      30%  { transform: scale(1.006); }
      100% { transform: scale(1); }
    }
    .close-seal { animation: closeSeal var(--t-slow) var(--ease-out) both; }

    /* ── RESPONSIVE ── */
    /* Uklad na telefon stoi na koncu arkusza `bpb-cf-skin` - tutaj by przegral,
       bo tamten plik idzie pozniej i ustawia .sidebar na kolumne. */
    @media (max-width: 860px) {
      .sidebar-skrot span, .sidebar-stan { display: none; }
      .main-content { padding: 24px 20px 40px; }
    }
  

/* ── Generator filarów (sekcja 03) ── */
.fg-box{position:relative;isolation:isolate;margin-bottom:22px;padding:22px 24px 20px;border-radius:20px;border:1px solid rgba(151,125,255,0.30);background:linear-gradient(150deg,rgba(151,125,255,0.14),rgba(255,107,174,0.05) 45%,rgba(124,61,255,0.10));-webkit-backdrop-filter:blur(14px) saturate(180%);backdrop-filter:blur(14px) saturate(180%);box-shadow:0 20px 50px -30px rgba(124,61,255,.55),inset 0 1px 0 rgba(255,255,255,.10);overflow:hidden;overflow:clip;}
/* Uwaga na `overflow` wyzej: poswiata ponizej ma inset:-40%, wiec wystaje poza boks
   i robi z niego przewijalny kontener. Przy `hidden` scrollIntoView z fgRysuj potrafil
   przewinac go o ~200 px i schowac gore wyniku - nazwe mechanizmu i pierwsze kroki -
   bez zadnego sposobu, zeby je odzyskac (brak paska, kolko nie dziala). `clip` tnie
   tak samo, ale nie tworzy kontenera przewijania. `hidden` zostaje jako zapas dla
   starszych przegladarek, ktore `clip` zignoruja. */
.fg-box::before{content:"";position:absolute;inset:-40%;z-index:-2;background:conic-gradient(from 0deg,transparent 0 52%,#FF6BAE 68%,#C92AE0 80%,#7C3DFF 92%,transparent 100%);opacity:0;transition:opacity .5s ease;animation:fgObrot 5.5s linear infinite;animation-play-state:paused;}
.fg-box::after{content:"";position:absolute;inset:1px;z-index:-1;border-radius:19px;background:#150f2b;}
html[data-theme="light"] .fg-box::after{background:#F6F3FC;}
.fg-box.is-live::before{opacity:1;animation-play-state:running;}
.fg-box.is-live{border-color:transparent;}
@keyframes fgObrot{to{transform:rotate(360deg);}}
.fg-box>*{position:relative;z-index:1;}
html[data-theme="light"] .fg-box{border-color:rgba(124,61,255,0.22);background:linear-gradient(135deg,rgba(124,61,255,0.07),rgba(255,59,154,0.04));}
.fg-head{display:flex;align-items:flex-start;justify-content:space-between;gap:18px;flex-wrap:wrap;}
.fg-tekst{flex:1 1 320px;min-width:0;}
.fg-eyebrow{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--purple);margin-bottom:6px;}
.fg-title{font-size:19px;font-weight:700;color:var(--text);letter-spacing:-0.02em;margin-bottom:6px;line-height:1.2;}
.fg-desc{font-size:13px;line-height:1.55;color:var(--text-muted);}
.fg-mech{margin:16px 0 12px;padding:16px 18px;border-radius:14px;border:1px solid rgba(151,125,255,0.4);background:linear-gradient(135deg,rgba(151,125,255,0.14),rgba(255,107,174,0.06));box-shadow:inset 0 1px 0 rgba(255,255,255,.08);}
.fg-mech.propozycja{border-style:dashed;}
.fg-mech-eyebrow{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:10px;letter-spacing:0.12em;text-transform:uppercase;color:var(--purple,#977DFF);margin-bottom:4px;}
.fg-mech-nazwa{font-size:18px;font-weight:700;color:var(--text);letter-spacing:-.01em;}
.fg-mech-kroki{margin:8px 0 0;padding-left:20px;font-size:13px;color:var(--text-muted);line-height:1.5;}
.fg-mech-akcja{margin-top:10px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;font-size:12px;color:var(--text-muted);}
.fg-filar.kregoslup{border-color:rgba(151,125,255,0.5);}
.fg-zmiana.kreg{color:var(--purple,#977DFF);border-color:rgba(151,125,255,0.5);}
.fg-most{font-size:12.5px;color:var(--purple,#977DFF);margin:4px 0 6px;}
.filar-typ-mini{display:flex;gap:6px;align-items:center;flex-wrap:wrap;margin:-2px 0 10px;}
.filar-typ-mini .fg-typ{margin-left:0;}
.fg-typ{display:inline-block;padding:3px 10px;border-radius:999px;font-size:11px;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#fff;background:linear-gradient(135deg,#FF6BAE,#C92AE0 60%,#7C3DFF);margin-left:8px;white-space:nowrap;}
.fg-meta{display:flex;gap:14px;flex-wrap:wrap;font-size:12px;color:var(--text-muted);margin:6px 0 4px;}
.fg-meta b{color:var(--text);font-weight:600;}
.fg-meta .nowy b{color:var(--purple,#977DFF);}
.fg-chip{display:inline-block;padding:2px 8px;border-radius:999px;font-size:10.5px;font-weight:600;letter-spacing:.04em;color:var(--text-muted);border:1px solid rgba(255,255,255,0.14);margin-left:4px;}
.fg-chip.fmt{color:var(--purple,#977DFF);border-color:rgba(151,125,255,0.4);}
.fg-life{display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin:10px 0 12px;font-size:12.5px;color:var(--text-muted);}
.fg-life i{font-style:normal;padding:2px 9px;border-radius:999px;border:1px solid rgba(255,255,255,0.12);opacity:.45;}
.fg-life i.on{opacity:1;color:var(--text);border-color:rgba(151,125,255,0.5);background:rgba(151,125,255,0.12);}
.fg-life em{font-style:normal;color:var(--pink,#FF6BAE);flex-basis:100%;}
.fg-btn{flex-shrink:0;white-space:nowrap;}
.fg-box .fg-btn{background:linear-gradient(135deg,#FF6BAE,#C92AE0 60%,#7C3DFF) !important;color:#fff !important;border:0 !important;border-radius:14px !important;padding:13px 20px;font-size:14px;font-weight:700;box-shadow:0 10px 28px -8px rgba(124,61,255,.6),inset 0 1px 0 rgba(255,255,255,.25);transition:transform .18s ease,box-shadow .18s ease,filter .18s ease;}
.fg-box .fg-btn:hover{transform:translateY(-1px);box-shadow:0 14px 32px -8px rgba(124,61,255,.7);filter:saturate(1.1);}
.fg-box .fg-btn:disabled{opacity:.55;transform:none;box-shadow:none;cursor:wait;}
html[data-theme="light"] .fg-box .fg-btn{background:linear-gradient(135deg,#FF6BAE,#C92AE0 60%,#7C3DFF) !important;color:#fff !important;border:0 !important;}
.fg-ladowanie{margin-top:18px;padding:18px 18px 16px;border-radius:14px;background:rgba(0,0,0,0.22);border:1px solid rgba(151,125,255,.18);}
html[data-theme="light"] .fg-ladowanie{background:rgba(26,16,48,0.05);border-color:rgba(124,61,255,.14);}
.fg-etapy{display:flex;align-items:flex-start;gap:0;margin-bottom:14px;}
.fg-etap{flex:1;position:relative;display:flex;flex-direction:column;align-items:center;gap:8px;font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:10.5px;letter-spacing:.08em;text-transform:uppercase;color:var(--text-muted);opacity:.55;transition:opacity .3s ease,color .3s ease;}
.fg-etap::before{content:"";position:absolute;top:9px;left:50%;width:100%;height:2px;background:rgba(151,125,255,.18);z-index:0;}
.fg-etap:last-child::before{display:none;}
.fg-etap i{position:relative;z-index:1;width:20px;height:20px;border-radius:50%;border:2px solid rgba(151,125,255,.35);background:#150f2b;display:flex;align-items:center;justify-content:center;font-size:11px;font-style:normal;color:#fff;transition:all .3s ease;}
html[data-theme="light"] .fg-etap i{background:#F6F3FC;}
.fg-etap.bylo{opacity:1;color:var(--text);}
.fg-etap.bylo i{border-color:transparent;background:linear-gradient(135deg,#FF6BAE,#7C3DFF);}
.fg-etap.bylo i::after{content:"\2713";}
.fg-etap.bylo::before{background:linear-gradient(90deg,#FF6BAE,#7C3DFF);}
.fg-etap.jest{opacity:1;color:var(--text);}
.fg-etap.jest i{border-color:#C92AE0;box-shadow:0 0 0 6px rgba(201,42,224,.18),0 0 18px rgba(124,61,255,.6);animation:fgPuls 1.4s ease-in-out infinite;}
.fg-etap.jest i::after{content:"";width:8px;height:8px;border-radius:50%;background:linear-gradient(135deg,#FF6BAE,#7C3DFF);}
@keyframes fgPuls{0%,100%{box-shadow:0 0 0 4px rgba(201,42,224,.14),0 0 12px rgba(124,61,255,.4);}50%{box-shadow:0 0 0 8px rgba(201,42,224,.22),0 0 24px rgba(124,61,255,.75);}}
.fg-lad-dol{display:flex;align-items:baseline;justify-content:space-between;gap:12px;flex-wrap:wrap;}
.fg-lad-czas{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:12px;color:var(--text);font-variant-numeric:tabular-nums;}
.fg-lad-czas em{font-style:normal;color:var(--text-muted);}
.fg-lad-pasek{margin-top:12px;height:4px;border-radius:4px;background:rgba(151,125,255,.14);overflow:hidden;position:relative;}
.fg-lad-pasek i{display:block;height:100%;width:0%;border-radius:4px;background:linear-gradient(90deg,#FF6BAE,#C92AE0,#7C3DFF);transition:width 1s linear;position:relative;overflow:hidden;}
.fg-lad-pasek i::after{content:"";position:absolute;inset:0;background:linear-gradient(90deg,transparent,rgba(255,255,255,.45),transparent);animation:fgSkan 1.4s ease-in-out infinite;}
@keyframes fgSkan{0%{transform:translateX(-100%);}100%{transform:translateX(100%);}}
@media(prefers-reduced-motion:reduce){.fg-box::before,.fg-etap.jest i,.fg-lad-pasek i{animation:none;}.fg-box.is-live::before{opacity:.5;}}
html[data-theme="light"] .fg-ladowanie{background:rgba(26,16,48,0.05);}
.fg-lad-spin{flex:0 0 22px;width:22px;height:22px;border-radius:50%;border:2px solid rgba(151,125,255,0.25);border-top-color:var(--purple);animation:fgSpin .9s linear infinite;}
@keyframes fgSpin{to{transform:rotate(360deg);}}
.fg-lad-srodek{flex:1;min-width:0;display:flex;flex-direction:column;gap:8px;}
.fg-lad-tekst{font-size:14px;line-height:1.45;color:var(--text);min-height:20px;opacity:1;transition:opacity .22s ease;}
.fg-lad-tekst.znika{opacity:0;}
.fg-lad-kroki{display:flex;gap:6px;align-items:center;}
.fg-reveal>*{animation:fgWjazd .5s cubic-bezier(.22,1,.36,1) both;}
.fg-reveal>*:nth-child(2){animation-delay:.07s}.fg-reveal>*:nth-child(3){animation-delay:.14s}.fg-reveal>*:nth-child(4){animation-delay:.21s}
.fg-reveal .fg-lista>*{animation:fgWjazd .5s cubic-bezier(.22,1,.36,1) both;}
.fg-reveal .fg-lista>*:nth-child(1){animation-delay:.2s}.fg-reveal .fg-lista>*:nth-child(2){animation-delay:.3s}.fg-reveal .fg-lista>*:nth-child(3){animation-delay:.4s}.fg-reveal .fg-lista>*:nth-child(4){animation-delay:.5s}.fg-reveal .fg-lista>*:nth-child(5){animation-delay:.6s}
@keyframes fgWjazd{from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:none;}}
@media(prefers-reduced-motion:reduce){.fg-reveal>*,.fg-reveal .fg-lista>*{animation:none;}}
.fg-flash-nota{margin-top:12px;font-size:12.5px;color:var(--text-muted);padding:8px 12px;border-radius:10px;border:1px dashed rgba(151,125,255,.35);}
.fg-zasada{margin-top:16px;font-size:13px;line-height:1.55;color:var(--text);padding:12px 14px;border-left:2px solid var(--purple);background:rgba(151,125,255,0.06);border-radius:0 10px 10px 0;}
.fg-lista{display:flex;flex-direction:column;gap:10px;margin-top:14px;}
.fg-filar{padding:16px 18px;border-radius:14px;border:1px solid var(--border2,rgba(255,255,255,0.08));background:var(--surface2,rgba(255,255,255,0.03));transition:border-color .2s ease,transform .2s ease;}
.fg-filar:hover{border-color:rgba(151,125,255,.35);}
.fg-filar-gora{display:flex;align-items:baseline;gap:10px;flex-wrap:wrap;}
.fg-pct{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:22px;font-weight:700;color:var(--purple);min-width:56px;letter-spacing:-.02em;font-variant-numeric:tabular-nums;}
.fg-nazwa{font-size:14px;font-weight:700;color:var(--text);flex:1;}
.fg-zmiana{font-size:11px;padding:3px 9px;border-radius:999px;border:1px solid var(--border2,rgba(255,255,255,0.1));color:var(--text-muted);}
.fg-zmiana.nowy{border-color:rgba(80,229,160,0.4);color:var(--green,#50E5A0);}
.fg-pasek{height:4px;border-radius:2px;background:rgba(151,125,255,0.15);margin:9px 0;overflow:hidden;}
.fg-pasek i{display:block;height:100%;border-radius:2px;background:linear-gradient(90deg,var(--purple),var(--pink,#FF3B9A));}
.fg-rola{font-size:13px;line-height:1.5;color:var(--text);margin-bottom:6px;}
.fg-tematy{font-size:12.5px;line-height:1.55;color:var(--text-muted);}
.fg-akcje{display:flex;gap:10px;flex-wrap:wrap;margin-top:16px;align-items:center;}
.fg-blad{margin-top:14px;font-size:13px;color:var(--pink,#FF3B9A);}
.fg-ok{margin-top:14px;font-size:13px;color:var(--green,#50E5A0);}
/* Import kart pracy z Inkubatora Agencji */
.ki-box{background:var(--surface2,rgba(255,255,255,0.03));border:1px solid var(--border2,rgba(255,255,255,0.1));border-left:2px solid var(--purple);border-radius:12px;padding:16px 18px;margin-bottom:20px;}
.ki-top{display:flex;gap:14px;align-items:flex-start;flex-wrap:wrap;justify-content:space-between;}
.ki-tekst{flex:1;min-width:240px;}
.ki-tytul{font-weight:600;color:var(--text,#fff);font-size:14px;margin-bottom:4px;}
.ki-opis{font-size:12.5px;color:var(--text-muted);line-height:1.55;}
.ki-msg{margin-top:12px;font-size:13px;line-height:1.55;}
.ki-msg.ok{color:var(--green,#50E5A0);}
.ki-msg.blad{color:#FF8B8B;}
.ki-lista{margin-top:14px;display:flex;flex-direction:column;gap:10px;}
.ki-row{border:1px solid var(--border2,rgba(255,255,255,0.1));border-radius:10px;padding:10px 12px;background:var(--surface,rgba(255,255,255,0.02));}
.ki-row-top{display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap;}
.ki-pole{font-size:12px;font-weight:600;color:var(--text,#fff);}
.ki-zrodlo{font-size:11px;color:var(--text-muted);}
.ki-tresc{margin-top:6px;font-size:12.5px;color:var(--text-muted);line-height:1.5;white-space:pre-wrap;}
.ki-mini{border:1px solid rgba(151,125,255,0.45);background:rgba(151,125,255,0.10);color:var(--purple);border-radius:999px;padding:4px 12px;font-size:11.5px;font-weight:600;cursor:pointer;font-family:var(--font-body);}
.ki-mini:hover{background:rgba(151,125,255,0.22);}
.ki-mini:disabled{opacity:.45;cursor:default;}
.s9-link{color:var(--purple);text-decoration:underline;text-underline-offset:3px;}

/* ── Import awatara ── */
.imp-box{margin-bottom:18px;padding:16px 18px;border-radius:16px;border:1px solid rgba(151,125,255,0.28);background:linear-gradient(135deg,rgba(151,125,255,0.10),rgba(255,59,154,0.05));}
html[data-theme="light"] .imp-box{border-color:rgba(124,61,255,0.22);background:linear-gradient(135deg,rgba(124,61,255,0.07),rgba(255,59,154,0.04));}
.imp-akcje{display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;}
.imp-akcje .btn-unlock{display:inline-flex;align-items:center;gap:8px;}
.imp-akcje{align-items:center;}
.imp-lub{font-size:12.5px;color:var(--text-muted);}
.imp-box.drag{border-color:var(--purple);border-style:dashed;background:rgba(151,125,255,0.16);}
/* ── Pokrycie generatora ── */
.fg-pokrycie{margin-top:14px;display:flex;flex-wrap:wrap;gap:6px;align-items:center;}
.fg-pok-label{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-right:4px;}
.fg-pok{font-size:12px;padding:4px 10px;border-radius:999px;border:1px solid var(--border2,rgba(255,255,255,0.1));color:var(--text-muted);text-decoration:none;}
.fg-pok.jest{border-color:rgba(80,229,160,0.4);color:var(--green,#50E5A0);}
.fg-pok:hover{border-color:var(--purple);color:var(--text);}
.fg-pok-uwaga{flex-basis:100%;font-size:12.5px;line-height:1.5;color:var(--text-muted);margin-top:4px;}
.fg-pok-uwaga.blad{color:var(--pink,#FF3B9A);}
.fg-btn:disabled{opacity:0.45;cursor:not-allowed;}

.avatar-type-card{position:relative;}
.atc-stan{position:absolute;top:10px;right:10px;font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:10px;letter-spacing:0.06em;text-transform:uppercase;padding:3px 8px;border-radius:999px;border:1px solid var(--border2,rgba(255,255,255,0.12));color:var(--text-muted);}
.atc-stan.pusty{opacity:0.55;}
.atc-stan.czesciowy{border-color:rgba(201,168,76,0.5);color:var(--gold,#C9A84C);}
.atc-stan.pelny{border-color:rgba(80,229,160,0.5);color:var(--green,#50E5A0);background:rgba(80,229,160,0.08);}
.avatar-type-card.selected-f .atc-stan.pelny,.avatar-type-card.selected-m .atc-stan.pelny,.avatar-type-card.selected-u .atc-stan.pelny{background:rgba(80,229,160,0.14);}

/* ── Paleta kolorów ── */
/* ── Nisza jako karty, nie dokument ── */
#fields-s1{display:grid;grid-template-columns:1fr 1fr;gap:12px;align-items:start;}
#fields-s1 > .field-group{background:var(--surface2,rgba(255,255,255,.03));border:1px solid var(--border2,rgba(255,255,255,.08));border-radius:14px;padding:13px 14px;margin:0;}
#fields-s1 > .dna-intro,#fields-s1 > .fields-divider,#fields-s1 > .tpl-box,#fields-s1 > .iteracje,#fields-s1 > .test-glos,#fields-s1 > .cztery-elementy{grid-column:1 / -1;}
#fields-s1 .field-label{font-size:12.5px;}
#fields-s1 .field-textarea{min-height:64px;}
@media(max-width:860px){#fields-s1{grid-template-columns:1fr;}}
.tour-spot{position:fixed;z-index:960;border-radius:14px;box-shadow:0 0 0 9999px rgba(10,8,22,.62);pointer-events:none;transition:all .25s ease;}
html[data-theme="light"] .tour-spot{box-shadow:0 0 0 9999px rgba(31,21,58,.35);}
.tour-dymek{position:fixed;z-index:961;max-width:300px;background:rgba(26,22,48,.92);-webkit-backdrop-filter:blur(20px) saturate(180%);backdrop-filter:blur(20px) saturate(180%);border:1px solid rgba(255,255,255,.14);border-radius:14px;padding:14px 16px;box-shadow:0 18px 50px rgba(0,0,0,.45);font-family:var(--font-body);}
html[data-theme="light"] .tour-dymek{background:rgba(255,255,255,.95);border-color:rgba(31,21,58,.12);box-shadow:0 18px 50px rgba(31,21,58,.25);}
.tour-t{font-family:var(--font-display);font-weight:800;font-size:13.5px;color:var(--text);margin-bottom:5px;}
.tour-d{font-size:12.5px;color:var(--text-muted);line-height:1.55;}
.tour-akcje{display:flex;justify-content:space-between;align-items:center;margin-top:11px;gap:10px;}
.tour-krok{font-size:10.5px;color:var(--text-dim);font-family:var(--font-mono);}
.tour-btn{padding:6px 12px;border-radius:9px;font-size:11.5px;font-weight:700;font-family:var(--font-body);cursor:pointer;border:1px solid var(--border2,rgba(255,255,255,.14));background:transparent;color:var(--text-muted);}
.tour-btn.glowny{border-color:var(--purple-border,rgba(124,61,255,.3));background:var(--purple-soft,rgba(124,61,255,.1));color:var(--purple);}
.pal-box{padding:14px;border-radius:14px;border:1px solid var(--border2,rgba(255,255,255,0.1));background:var(--surface2,rgba(255,255,255,0.03));margin-bottom:10px;}
.pal-swatches{display:flex;flex-wrap:wrap;gap:10px;}
.pal-sw{display:flex;align-items:center;gap:6px;padding:6px 8px 6px 6px;border-radius:12px;border:1px solid var(--border2,rgba(255,255,255,0.1));background:var(--surface,rgba(0,0,0,0.15));}
.pal-sw-probka{width:34px;height:34px;border-radius:10px;border:1px solid rgba(255,255,255,0.25);cursor:pointer;position:relative;overflow:hidden;box-shadow:inset 0 0 0 1px rgba(0,0,0,0.15);}
.pal-sw-probka input{position:absolute;inset:0;width:100%;height:100%;opacity:0;cursor:pointer;}
.pal-hex{width:84px;font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:12.5px;letter-spacing:0.04em;background:transparent;border:none;color:var(--text);outline:none;text-transform:uppercase;}
.pal-hex:focus{color:var(--purple);}
.pal-usun{background:transparent;border:none;color:var(--text-muted);font-size:18px;line-height:1;cursor:pointer;padding:0 4px;border-radius:6px;}
.pal-usun:hover{color:var(--pink,#FF3B9A);}
.pal-narzedzia{display:flex;align-items:center;gap:16px;flex-wrap:wrap;margin-top:12px;}
.pal-dodaj{background:transparent;border:1px dashed var(--border2,rgba(255,255,255,0.2));color:var(--text-muted);border-radius:999px;padding:7px 14px;font-size:12.5px;cursor:pointer;font-family:inherit;}
.pal-dodaj:hover{border-color:var(--purple);color:var(--text);}
.pal-grad{display:inline-flex;align-items:center;gap:8px;font-size:12.5px;color:var(--text-muted);cursor:pointer;}
.pal-grad input{accent-color:var(--purple);width:15px;height:15px;}
.pal-podglad{margin-top:12px;}
.pal-pod-pasek{height:26px;border-radius:8px;overflow:hidden;display:flex;}
.pal-pod-solid span{flex:1;}
.pal-pod-opis{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:11px;color:var(--text-muted);margin-top:6px;}
.pal-presety{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin-top:14px;}
.pal-pre-label{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-right:2px;}
.pal-pre{display:inline-flex;align-items:center;gap:6px;padding:5px 10px 5px 6px;border-radius:999px;border:1px solid var(--border2,rgba(255,255,255,0.1));background:transparent;color:var(--text-muted);font-size:11.5px;cursor:pointer;font-family:inherit;}
.pal-pre i{width:12px;height:12px;border-radius:50%;display:inline-block;border:1px solid rgba(0,0,0,0.2);margin-right:-4px;}
.pal-pre:hover{border-color:var(--purple);color:var(--text);}
.pal-zapis{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:12px;}

/* ── Znak firmowy: pola po kategoriach ── */
.sig-lista{display:flex;flex-direction:column;gap:8px;}
.sig-pole{display:grid;grid-template-columns:150px 1fr;gap:10px;align-items:center;}
@media(max-width:640px){.sig-pole{grid-template-columns:1fr;gap:3px;}}
.sig-label{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:10.5px;letter-spacing:0.08em;text-transform:uppercase;color:var(--text-muted);}
.sig-pole .field-input{font-size:13px;}
.sig-pomysly{margin-top:10px;padding:10px 12px;border-radius:10px;border-left:2px solid var(--purple);background:rgba(151,125,255,0.06);font-size:12px;line-height:1.55;color:var(--text-muted);}

/* ── DNA i backstory: pytania + przyklady ── */
.dna-intro{font-size:13.5px;line-height:1.6;color:var(--text-muted);padding:12px 14px;border-radius:12px;border-left:2px solid var(--purple);background:rgba(151,125,255,0.06);margin-bottom:18px;}
.field-hint b{color:var(--text);font-weight:600;}
.dna-pk summary{cursor:pointer;list-style:none;display:inline-flex;align-items:center;gap:6px;user-select:none;}
.dna-pk summary::-webkit-details-marker{display:none;}
.dna-pk summary::before{content:'';width:0;height:0;border-left:5px solid currentColor;border-top:4px solid transparent;border-bottom:4px solid transparent;transition:transform .2s;}
.dna-pk[open] summary::before{transform:rotate(90deg);}
.dna-pk-w{margin-top:8px;padding:10px 12px;border-radius:10px;background:var(--surface2,rgba(255,255,255,0.03));border:1px solid var(--border2,rgba(255,255,255,0.08));font-size:12.5px;line-height:1.55;color:var(--text);}
.dna-pk-t{display:block;font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:10px;letter-spacing:0.1em;text-transform:uppercase;color:var(--text-muted);margin-bottom:4px;}
.dna-mech{margin-top:12px;padding:12px 14px;border-radius:12px;border:1px dashed rgba(151,125,255,0.4);background:rgba(151,125,255,0.05);}

/* ── Tryb profilu ── */
.tryb-wrap{position:relative;}
.tryb-pill{border-color:rgba(151,125,255,0.45) !important;background:rgba(151,125,255,0.10) !important;color:var(--text,var(--white)) !important;gap:8px;}
/* Chip jezyka tresci - w Biblii stoi zawsze, bo to tutaj sie go ustawia. */
.jezyk-pill{border-color:rgba(201,168,76,0.45) !important;background:rgba(201,168,76,0.10) !important;color:var(--text,var(--white)) !important;gap:7px;font-weight:700;letter-spacing:.04em;}
.jezyk-pill.is-obcy{border-color:rgba(201,168,76,0.75) !important;background:rgba(201,168,76,0.18) !important;}
.jezyk-region-w{margin-top:4px;}
.jezyk-region-t{width:100%;font-size:12.5px;line-height:1.5;padding:8px 10px;border-radius:10px;resize:vertical;}
.jezyk-nota{margin:0 0 14px;padding:11px 14px;border-radius:12px;border:1px solid rgba(201,168,76,0.35);background:rgba(201,168,76,0.08);font-size:12.5px;line-height:1.55;}
.jezyk-nota b{color:var(--gold,#C9A84C);}
.tryb-pill b{font-family:var(--font-mono);font-size:10px;font-weight:600;letter-spacing:.08em;color:var(--purple);}
.tryb-pill.is-empty{border-style:dashed !important;background:transparent !important;color:var(--text-muted) !important;}
.tryb-pill.is-empty b{color:var(--gold,#C9A84C);}
.tryb-pop{display:none;position:absolute;right:0;top:calc(100% + 8px);width:320px;padding:12px;border-radius:14px;border:1px solid var(--border2,rgba(255,255,255,0.12));background:var(--surface,#17112B);box-shadow:0 20px 40px -20px rgba(0,0,0,.6);z-index:50;}
.tryb-pop.show{display:block;}
/* Popover jezyka: pelne tlo. Domyslne --surface jest polprzezroczyste i tresc strony
   przebijala spod listy - przy czterech opcjach wygladalo to jak nachodzace na siebie napisy. */
.tryb-pop.jezyk-pop{right:14px;top:calc(var(--nav-h) - 4px);width:340px;background:#17112B;}
/* Mikrofon w polu tekstowym - dyktowanie zamiast pisania. */
/* Opakowanie musi byc blokowe: domyslny inline span rozjechalby szerokosc pola. */
.gl-pole{position:relative;display:block;}
.gl-mic{position:absolute;right:26px;bottom:8px;z-index:3;display:inline-flex;align-items:center;gap:6px;padding:5px 9px;border-radius:999px;border:1px solid var(--border2,rgba(255,255,255,0.14));background:var(--surface,rgba(255,255,255,0.04));color:var(--text-muted);cursor:pointer;font-family:var(--font-body);font-size:11px;line-height:1;transition:color .2s,border-color .2s,background .2s;}
.gl-mic:hover{color:var(--text);border-color:var(--purple,#977DFF);background:rgba(151,125,255,0.12);}
.gl-mic.gl-nagrywa{color:#fff;background:#EF4444;border-color:#EF4444;animation:glPuls 1.6s ease-in-out infinite;}
.gl-mic.gl-czeka{color:var(--purple,#977DFF);border-color:var(--purple,#977DFF);cursor:wait;}
.gl-czas{font-variant-numeric:tabular-nums;font-weight:700;font-size:11px;}
@keyframes glPuls{0%,100%{box-shadow:0 0 0 0 rgba(239,68,68,.5);}50%{box-shadow:0 0 0 6px rgba(239,68,68,0);}}
.gl-kropki{display:inline-flex;gap:3px;}
.gl-kropki i{width:4px;height:4px;border-radius:50%;background:currentColor;animation:glSkok 1s ease-in-out infinite;}
.gl-kropki i:nth-child(2){animation-delay:.15s}.gl-kropki i:nth-child(3){animation-delay:.3s}
@keyframes glSkok{0%,60%,100%{opacity:.3;transform:translateY(0)}30%{opacity:1;transform:translateY(-3px)}}
@media(prefers-reduced-motion:reduce){.gl-mic.gl-nagrywa{animation:none}.gl-kropki i{animation:none}}
/* Dzwonek powiadomien - ten sam uklad co w Content Forge i na platformie. */
.pw-dzwonek{position:relative;}
.pw-plakietka{position:absolute;top:-3px;right:-3px;min-width:17px;height:17px;padding:0 4px;border-radius:999px;background:#EF4444;color:#fff;font-size:10px;font-weight:800;line-height:17px;text-align:center;box-shadow:0 0 0 2px var(--bg,#0F0A1E);}
/* Karta powiadomien 1:1 z .nav-dropdown platformy: Liquid Glass, nie plaskie tlo.
   Prawie nieprzezroczyste tlo jest celowe - zagnieżdżony backdrop-filter potrafi
   w Chromium nie zadzialac i wtedy karta zostaje czytelna mimo wszystko. */
/* Karta wisi pod calym paskiem - stoi poza .nav-right, ktory na waskim
   ekranie przewija sie i ucinalby wszystko, co z niego wystaje. */
.tryb-pop.pw-pop{
  right:14px;top:calc(var(--nav-h) - 4px);
  width:344px;padding:6px;overflow:hidden;isolation:isolate;
  background:rgba(8,4,24,0.96);
  border:1px solid rgba(255,255,255,0.10);
  border-radius:14px;
  backdrop-filter:blur(40px) saturate(200%);
  -webkit-backdrop-filter:blur(40px) saturate(200%);
  box-shadow:0 1px 0 rgba(255,255,255,0.08) inset, 0 16px 48px rgba(0,0,0,0.5), 0 0 0 1px rgba(124,61,255,0.10);
}
@supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))){
  .tryb-pop.pw-pop{background:rgba(8,4,24,0.99);}
}
html[data-theme="light"] .tryb-pop.pw-pop{
  background:rgba(255,255,255,0.96);
  border-color:rgba(26,16,48,0.10);
  box-shadow:0 1px 0 rgba(255,255,255,0.8) inset, 0 12px 40px rgba(45,35,64,0.12), 0 0 0 1px rgba(123,94,167,0.08);
}
.pw-head{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:8px 8px 9px;margin-bottom:2px;border-bottom:1px solid rgba(255,255,255,0.10);}
html[data-theme="light"] .pw-head{border-bottom-color:rgba(26,16,48,0.10);}
.pw-tytul{font-size:13px;font-weight:700;color:var(--text,var(--white));}
.pw-akcje{display:flex;align-items:center;gap:8px;}
.pw-akcja{border:0;background:transparent;color:var(--text-muted);font-family:var(--font-body);font-size:11.5px;cursor:pointer;padding:3px 6px;border-radius:8px;transition:color .2s, background .2s;}
.pw-akcja:hover{color:var(--text,var(--white));background:rgba(124,61,255,0.12);}
.pw-akcja.pw-pyta{color:var(--pink,#FF6BAE);font-weight:700;}
.pw-lista{max-height:380px;overflow-y:auto;}
.pw-pusto{padding:26px 16px;text-align:center;font-size:12px;color:var(--text-muted);}
.pw-pusto-ikona{font-size:24px;margin-bottom:6px;opacity:.5;}
/* Wpisy jak pozycje .nav-dropdown: wlasne zaokraglenie i przesuniecie przy najechaniu,
   zamiast pelnoszerokiego paska - stad wrazenie "kanciastosci" w pierwszej wersji. */
.pw-wpis{display:flex;align-items:flex-start;gap:9px;padding:10px;border-radius:10px;cursor:pointer;transition:background .2s, transform .2s;}
.pw-wpis:hover{background:rgba(124,61,255,0.12);transform:translateX(2px);}
.pw-wpis.pw-nowy{background:rgba(124,61,255,0.07);}
.pw-wpis.pw-nowy:hover{background:rgba(124,61,255,0.16);}
.pw-kropka{width:6px;height:6px;border-radius:50%;margin-top:6px;flex-shrink:0;background:transparent;}
.pw-wpis.pw-nowy .pw-kropka{background:var(--purple,#977DFF);}
.pw-ikona{font-size:15px;line-height:1.3;flex-shrink:0;}
.pw-tresc{display:flex;flex-direction:column;gap:2px;min-width:0;}
.pw-wpis-tytul{font-size:12.5px;font-weight:600;color:var(--text,var(--white));line-height:1.4;}
.pw-wpis-body{font-size:11.5px;color:var(--text-muted);line-height:1.5;}
.pw-kiedy{font-size:10.5px;color:var(--text-dim);margin-top:2px;}
html[data-theme="light"] .tryb-pop.jezyk-pop{background:#fff;}
html[data-theme="light"] .tryb-pop{background:#fff;border-color:rgba(26,16,48,.12);box-shadow:0 20px 40px -24px rgba(26,16,48,.35);}
.tryb-pop-t{font-size:13px;font-weight:700;margin-bottom:8px;color:var(--text,var(--white));}
.tryb-opt{display:block;width:100%;text-align:left;padding:10px 12px;border-radius:10px;border:1px solid var(--border2,rgba(255,255,255,0.1));background:transparent;cursor:pointer;margin-bottom:6px;font-family:inherit;color:var(--text,var(--white));}
.tryb-opt:hover{border-color:var(--purple);}
.tryb-opt.on{border-color:var(--purple);background:rgba(151,125,255,0.12);}
.tryb-opt-n{display:block;font-size:13px;font-weight:600;}
.tryb-opt-d{display:block;font-size:11.5px;color:var(--text-muted);margin-top:2px;line-height:1.45;}
.tryb-pop-h{font-size:11px;color:var(--text-muted);line-height:1.5;margin-top:6px;}
.tryb-brama{position:fixed;inset:0;z-index:9000;display:flex;align-items:center;justify-content:center;padding:24px;background:rgba(15,10,30,0.72);-webkit-backdrop-filter:blur(14px) saturate(180%);backdrop-filter:blur(14px) saturate(180%);}
.tryb-brama-box{max-width:720px;width:100%;padding:28px;border-radius:20px;border:1px solid var(--border2,rgba(255,255,255,0.12));background:var(--surface,#17112B);text-align:center;}
html[data-theme="light"] .tryb-brama{background:rgba(246,244,251,0.8);}
html[data-theme="light"] .tryb-brama-box{background:#fff;}
.tryb-brama-t{font-size:24px;font-weight:800;letter-spacing:-.02em;margin:4px 0 6px;color:var(--text,var(--white));}
.tryb-brama-p{font-size:13.5px;color:var(--text-muted);margin:0 auto 18px;max-width:52ch;}
.tryb-karty{display:grid;grid-template-columns:1fr 1fr;gap:12px;text-align:left;}
@media(max-width:640px){.tryb-karty{grid-template-columns:1fr;}}
.tryb-karta{display:block;padding:16px;border-radius:14px;border:1px solid var(--border2,rgba(255,255,255,0.12));background:transparent;cursor:pointer;font-family:inherit;color:var(--text,var(--white));text-align:left;transition:border-color .2s,background .2s;}
.tryb-karta:hover{border-color:var(--purple);background:rgba(151,125,255,0.10);}
.tryb-karta-t{display:block;font-size:15px;font-weight:700;margin-bottom:4px;}
.tryb-karta-d{display:block;font-size:12.5px;color:var(--text-muted);line-height:1.5;}
.tryb-karta-w{display:block;margin-top:10px;font-family:var(--font-mono);font-size:10.5px;letter-spacing:.06em;color:var(--purple);}
/* przyklady historii wg trybu */
body[data-tryb="marka"] .dna-pk-w.agencja{display:none;}
body[data-tryb="agencja"] .dna-pk-w.marka{display:none;}

.ofz-test{margin-top:14px;padding:12px 14px;border-radius:12px;border:1px solid var(--border2,rgba(255,255,255,0.1));background:var(--surface2,rgba(255,255,255,0.03));}
.ofz-test-t{font-size:12px;font-weight:700;margin-bottom:6px;color:var(--text,var(--white));}
.ofz-chk{display:flex;align-items:flex-start;gap:9px;font-size:12.5px;color:var(--text-muted);margin:5px 0;cursor:pointer;line-height:1.4;}
.ofz-chk input{accent-color:var(--purple);margin-top:2px;width:15px;height:15px;flex-shrink:0;}

.ps-tryb{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:9.5px;font-weight:600;letter-spacing:.08em;padding:2px 7px;border-radius:999px;border:1px solid rgba(151,125,255,0.4);color:var(--purple,#977DFF);margin-left:6px;line-height:1.4;flex-shrink:0;}
.ps-tryb-agencja{border-color:rgba(255,107,174,0.45);color:var(--pink,#FF6BAE);}
.ps-trigger .ps-tryb{display:none;}
@media(min-width:900px){.ps-trigger .ps-tryb{display:inline-block;}}

.tryb-seg{display:inline-flex;padding:3px;border-radius:999px;border:1px solid var(--border2,rgba(255,255,255,0.14));background:var(--surface2,rgba(255,255,255,0.04));gap:2px;}
.tryb-seg-btn{border:0;background:transparent;color:var(--text-muted);font-family:var(--font-body);font-size:12px;font-weight:600;padding:6px 13px;border-radius:999px;cursor:pointer;white-space:nowrap;transition:background .18s,color .18s;}
.tryb-seg-btn:hover{color:var(--text,var(--white));}
.tryb-seg-btn.on{background:var(--purple);color:#fff;}
html[data-theme="light"] .tryb-seg{background:rgba(26,16,48,0.04);border-color:rgba(26,16,48,0.12);}
html[data-theme="light"] .tryb-seg-btn.on{background:#7C3DFF;color:#fff;}
.tryb-anuluj{margin-top:14px;background:transparent;border:0;color:var(--text-muted);font-family:inherit;font-size:12.5px;cursor:pointer;text-decoration:underline;text-underline-offset:3px;}
@media(max-width:720px){.tryb-seg-btn{padding:6px 9px;font-size:11px;}}

#s8Grupy{display:flex;flex-direction:column;}
.s8-grupa{display:block;}
body[data-tryb="agencja"] #s8GrupaUslugi{order:-1;}
body[data-tryb="agencja"] #s8GrupaUslugi .s8-chip-group-label{margin-top:0 !important;}
body[data-tryb="agencja"] #s8GrupaWiedza .s8-chip-group-label{margin-top:10px !important;}
body[data-tryb="marka"] .chip-agencja{display:none;}

/* Jeden znak marki dla calego produktu: bryla i gradient z logowania (bolt). */
.cf-znak{display:inline-flex;align-items:center;justify-content:center;width:28px;height:28px;border-radius:9px;background:var(--brand-gradient,linear-gradient(135deg,#FF6BAE,#7C3DFF));color:#fff;box-shadow:0 4px 12px -4px rgba(201,42,224,.5), inset 0 1px 0 rgba(255,255,255,.3);flex-shrink:0;}
.cf-znak svg{width:15px;height:15px;display:block;}
.cf-brand{font-family:'Syne',sans-serif;font-weight:800;font-size:15px;letter-spacing:-0.02em;color:var(--text,var(--white));white-space:nowrap;}
.rdzen-badge{display:inline-block;margin-left:6px;padding:1px 7px;border-radius:999px;font-size:10px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--purple,#977DFF);background:rgba(151,125,255,.14);border:1px solid rgba(151,125,255,.35);vertical-align:middle;}
.sec-warstwa{margin:8px 0 0;font-size:12.5px;color:var(--text-muted,#9a94b3);}
.sec-warstwa b{color:var(--text,#ece8fa);font-weight:600;}




/* ── Waga stref: oko idzie tam, gdzie praca ────────────────────────────────
   Wszystkie elementy paska byly `nav-chip` o tej samej sile wizualnej, wiec
   przycisk motywu krzyczal tak samo jak stan Biblii. Strefa systemowa
   (powiadomienia, przewodnik, motyw, wylogowanie) to rzeczy uzywane raz na
   jakis czas - dostaje mniej kontrastu, ale pelna czytelnosc po najechaniu
   i przy fokusie z klawiatury. */
.nav-strefa ~ .nav-chip.is-icon{
  border-color:transparent;
  background:transparent;
  color:var(--text-dim,var(--text-muted));
}
.nav-strefa ~ .nav-chip.is-icon:hover,
.nav-strefa ~ .nav-chip.is-icon:focus-visible{
  border-color:var(--border2);
  background:var(--surface2);
  color:var(--text);
}
/* Dzwonek z nieprzeczytanymi to wyjatek - ma byc widoczny bez najezdzania.
   Klase ustawia pwRysujPlakietke(), zeby regula nie zalezala od stylu inline. */
.nav-strefa ~ .pw-dzwonek.ma-nowe{color:var(--text);}

/* ── Strefy gornego paska ──────────────────────────────────────────────────
   Trzynascie rownorzednych elementow w rzedzie czytalo sie jak jedna dluga lista,
   w ktorej nic nie bylo wazniejsze od reszty. Kreska dzieli je na trzy grupy,
   w kolejnosci od "gdzie jestem" do "ustawienia":
     KONTEKST  - profil klienta, tryb marka/agencja, jezyk tresci
     STAN      - cel cyklu, wypelnienie Biblii, DNA glosu
     SYSTEM    - powiadomienia, przewodnik, motyw, wylogowanie
   To sama kreska, zero nowych funkcji - chodzi o to, zeby oko wiedzialo,
   gdzie szukac. */
.nav-strefa{
  width:1px;height:22px;flex-shrink:0;margin:0 3px;
  /* Kolor wprost, nie przez --border2: ta zmienna nie jest zdefiniowana we
     wszystkich motywach obu aplikacji, wiec kreska raz gasla, a raz bila po oczach. */
  background:rgba(255,255,255,0.16);
}
html[data-theme="light"] .nav-strefa{background:rgba(26,16,48,0.14);}
/* Na telefonie pasek i tak sie przewija - kreski tylko zabieralyby miejsce. */
@media(max-width:560px){ .nav-strefa{display:none;} }

/* ═══════════════════════════════════════════════════════════════════════════
   TELEFON - poprawki ukladu (05.09)
   Pasek gorny jest wspolny z Content Forge (app-chrome/topbar.php), ale style ma
   kazde narzedzie swoje - dlatego te same poprawki musza byc w obu plikach.
   ═══════════════════════════════════════════════════════════════════════════ */

/* Trzynascie elementow w rzedzie bez zawijania: na ekranie 390 px pasek potrzebowal
   ponad 900 px, a nadmiar byl UCIETY - nie dalo sie dosiegnac celu, DNA glosu,
   dzwonka ani wylogowania. Pasek przesuwa sie teraz palcem: nic nie znika. */
@media(max-width:1080px){
  .nav-right{
    overflow-x:auto;overflow-y:hidden;
    -webkit-overflow-scrolling:touch;
    scrollbar-width:none;
    padding:2px 2px 4px;
    scroll-snap-type:x proximity;
    -webkit-mask-image:linear-gradient(90deg,#000 calc(100% - 22px),transparent);
            mask-image:linear-gradient(90deg,#000 calc(100% - 22px),transparent);
  }
  .nav-right::-webkit-scrollbar{display:none;}
  /* `end` przyciagalo pasek do prawej krawedzi i po wejsciu widac bylo srodek
     zamiast poczatku - przelacznik profili byl poza kadrem. */
  .nav-right > *{scroll-snap-align:start;}
  .platform-nav,.app-topbar{overflow:visible;}
}
@media(max-width:560px){
  .nav-chip{padding:0 10px;font-size:11px;}
  /* "Marka osobista / Agencja niszowa" zjadalo 260 z 342 px paska. Na telefonie
     wystarcza jedno slowo - kontekst daje sam przelacznik. */
  .tryb-seg-btn{font-size:11px;padding:6px 10px;}
  .tryb-seg-btn[data-tryb="marka"]{font-size:0;}
  .tryb-seg-btn[data-tryb="marka"]::after{content:"Marka";font-size:11px;}
  .tryb-seg-btn[data-tryb="agencja"]{font-size:0;}
  .tryb-seg-btn[data-tryb="agencja"]::after{content:"Agencja";font-size:11px;}

  .bible-pill .bible-text{max-width:96px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
  /* "Eksportuj do AI" oddaje napis - ikona wystarczy, zeby pasek sie nie rozjechal. */
  .btn-export-all{padding:0 10px;font-size:11px;}
  /* Karty rozwijane trzymaja sie marginesow ekranu zamiast stalej szerokosci. */
  .tryb-pop,.tryb-pop.pw-pop,.tryb-pop.jezyk-pop{width:calc(100vw - 24px);max-width:340px;right:12px;}
  /* Mikrofon mniejszy, zeby nie zajmowal polowy waskiego pola. */
  .gl-mic{right:22px;bottom:6px;padding:4px 7px;}
}

</style>
<style>
</style>
<style id="bpb-nav-fix">
/* ── NAV: neutralne napisy, aktywny = fiolet, ukończone = zieleń ── */
.topbar-name{color:var(--white);}
.topbar-name:focus{border-bottom-color:rgba(151,125,255,.5);}
.topbar-name::placeholder{color:var(--dim2);}
.topbar-title{background:none;-webkit-background-clip:unset;background-clip:unset;-webkit-text-fill-color:var(--white);color:var(--white);}
.sec-nav-item.is-active-view{background:var(--purple-g);border-left-color:var(--purple);}
.sec-nav-item.state-closed{border-left-color:rgba(0,200,117,.35);}
.sec-nav-item.state-closed.is-active-view{border-left-color:var(--purple);}
.state-active .sec-nav-num,.is-active-view .sec-nav-num{background:var(--purple-g);border-color:var(--purple);color:var(--purple);}
.state-closed .sec-nav-num{background:rgba(0,200,117,.12);border-color:rgba(0,200,117,.35);color:var(--green);}
.state-closed .sec-nav-name{color:var(--dim);}
.is-active-view .sec-nav-name{color:var(--white);}
/* ── Profile switcher (Moja Marka) czytelny na light ── */
html[data-theme="light"] .ps-trigger{color:#1A1035;border-color:rgba(26,16,48,.16);background:rgba(26,16,48,.05);}
html[data-theme="light"] .ps-trigger:hover{border-color:rgba(124,61,255,.45);}
html[data-theme="light"] .ps-dropdown{background:#fff;border:1px solid rgba(26,16,48,.12);color:#1A1035;box-shadow:0 16px 48px rgba(26,16,48,.18);}
html[data-theme="light"] .ps-option,html[data-theme="light"] .ps-option-name,html[data-theme="light"] .ps-add{color:#1A1035;}
html[data-theme="light"] .ps-option:hover,html[data-theme="light"] .ps-add:hover{background:rgba(26,16,48,.05);}
html[data-theme="light"] .ps-divider{background:rgba(26,16,48,.1);}
html[data-theme="light"] .ps-arrow{color:rgba(26,16,48,.5);}
</style>
<style id="bpb-cf-skin">
/* ═══ SKIN: Content Forge look dla Biblii ═══ */
.topbar{
  background:rgba(15,10,30,.90);
  -webkit-backdrop-filter:blur(20px) saturate(180%);backdrop-filter:blur(20px) saturate(180%);
  border-bottom:1px solid var(--border);
  box-shadow:inset 0 1px 0 rgba(255,255,255,0.12);
  gap:16px;justify-content:space-between;
}
html[data-theme="light"] body{
      background:
        radial-gradient(ellipse 90% 70% at 15% 0%, rgba(124,61,255,0.09) 0%, transparent 55%),
        radial-gradient(ellipse 80% 60% at 85% 100%, rgba(255,107,174,0.08) 0%, transparent 55%),
        var(--bg);
    }
html[data-theme="light"] .topbar{background:rgba(243,241,250,.90);border-bottom-color:var(--border);}
.topbar-left{display:flex;align-items:center;gap:14px;min-width:0;}
.topbar-wordmark{font-family:'Syne',sans-serif;font-weight:800;font-size:14.5px;letter-spacing:-0.02em;color:var(--white);text-decoration:none;white-space:nowrap;}
.topbar-wordmark .wm-ai{background:linear-gradient(135deg,#b08cdb,#FF6BAE);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;}
.topbar-sep{width:1px;height:22px;background:rgba(255,255,255,.12);flex-shrink:0;}
html[data-theme="light"] .topbar-sep{background:rgba(26,16,48,.14);}
.topbar-tool{font-family:'Syne',sans-serif;font-size:13px;font-weight:700;letter-spacing:-0.01em;color:var(--dim);white-space:nowrap;}
.topbar-identity{min-width:0;}
.topbar-name{width:130px;font-size:11px;letter-spacing:0.14em;}
.topbar-niche{max-width:230px;font-size:11px;}
@media(max-width:1180px){.topbar-niche{display:none;}}
@media(max-width:1020px){.topbar-identity{display:none;}.topbar-sep:nth-of-type(2){display:none;}}
.topbar-actions{display:flex;align-items:center;gap:8px;flex-shrink:0;}
.progress-pill{
  color:var(--dim) !important;background:rgba(255,255,255,.045) !important;
  border:1px solid rgba(255,255,255,.12) !important;border-radius:999px;
  font-family:var(--font-mono);font-size:10px;letter-spacing:.08em;
}
html[data-theme="light"] .progress-pill{background:rgba(26,16,48,.05) !important;border-color:rgba(26,16,48,.14) !important;}
.topbar-nav-btn{
  display:inline-flex;align-items:center;gap:6px;
  padding:7px 14px;border-radius:999px;text-decoration:none;white-space:nowrap;
  font-family:var(--font-display);font-size:12px;font-weight:600;color:var(--dim);
  background:rgba(255,255,255,.045);border:1px solid rgba(255,255,255,.12);
  transition:border-color .2s,color .2s,transform .16s cubic-bezier(.23,1,.32,1);
}
.topbar-nav-btn:hover{border-color:rgba(151,125,255,.5);color:var(--white);}
.topbar-nav-btn:active{transform:scale(.97);}
html[data-theme="light"] .topbar-nav-btn{background:rgba(26,16,48,.05);border-color:rgba(26,16,48,.14);}
/* Jeden zestaw regul dla przycisku eksportu - wczesniej byly dwa,
   a ten pozniejszy dokladal zloty cien z czasow sprzed przemalowania. */
.btn-export-all{font-family:var(--font-body);font-weight:600;}
.bpb-theme-toggle{position:static;width:34px;height:34px;box-shadow:none;font-size:14px;}
/* ── Sidebar: glass jak CF ── */
.sidebar{background:rgba(255,255,255,.02);border-right:1px solid rgba(255,255,255,.07);}
html[data-theme="light"] .sidebar{background:rgba(26,16,48,.025);border-right-color:rgba(26,16,48,.08);}
.sec-nav-item{margin:3px 8px;border-radius:12px;border:1px solid transparent;padding:10px 12px 10px 11px;}
.sec-nav-item:hover{background:rgba(255,255,255,.04);}
html[data-theme="light"] .sec-nav-item:hover{background:rgba(26,16,48,.04);}
.sec-nav-item.is-active-view{
  background:var(--purple-g);border-color:rgba(151,125,255,.32);border-left-color:var(--purple);
  box-shadow:inset 0 1px 0 rgba(255,255,255,.05);
}
/* ── Tresc: neutralne tytuly i labelki, roz tylko akcent ── */
.section-title{color:var(--white);letter-spacing:-0.03em;}
.field-label{font-family:var(--font-mono);font-size:10px;letter-spacing:.14em;color:var(--dim);}
.tpl-inputs .field-label{color:var(--dim2);}
.field-input,.field-textarea,.field-select{border-radius:10px;}
.field-input:focus,.field-textarea:focus{border-color:rgba(151,125,255,.55) !important;background:rgba(151,125,255,.05) !important;box-shadow:0 0 0 3px rgba(151,125,255,.14);}
.section-panel.state-closed .section-fields{border-color:rgba(255,255,255,.08);background:rgba(255,255,255,.025);}
html[data-theme="light"] .section-panel.state-closed .section-fields{border-color:rgba(26,16,48,.1);background:rgba(26,16,48,.025);}
.btn-unlock{border-color:rgba(151,125,255,.4) !important;background:var(--purple-g) !important;color:var(--purple) !important;border-radius:999px !important;}
.unlock-confirm{background:rgba(255,255,255,.03);border-color:rgba(255,255,255,.1);}
html[data-theme="light"] .unlock-confirm{background:rgba(26,16,48,.03);border-color:rgba(26,16,48,.1);}

/* ── szlify v2 ── */
.sidebar-progress-text{color:var(--dim) !important;}
.topbar-identity{min-width:210px;}
.topbar-niche{width:210px;max-width:none;}
html[data-theme="light"] .sidebar-brand .apbs-nav__name{color:#1A1035 !important;}
html[data-theme="light"] .section-panel .section-fields{background:rgba(26,16,48,.02);}

/* ── szlify v3: topbar bez nakladania + premium sidebar ── */
.topbar{display:flex;align-items:center;gap:14px;}
.topbar-left{flex:1 1 auto;min-width:0;overflow:hidden;display:flex;align-items:center;gap:14px;}
.topbar-wordmark,.topbar-tool,.topbar-sep{flex-shrink:0;}
.topbar-identity{flex:1 1 auto;min-width:0;max-width:320px;overflow:hidden;}
.topbar-name{width:100%;max-width:150px;}
.topbar-niche{width:auto;max-width:100%;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.topbar-actions{flex:0 0 auto;}
@media(max-width:1320px){.topbar-identity{display:none;}.topbar-left .topbar-sep:nth-of-type(2){display:none;}}
@media(max-width:1120px){.topbar-tool{display:none;}.topbar-left .topbar-sep{display:none;}}
@media(max-width:980px){.topbar-nav-btn{display:none;}}

.sidebar{width:262px;}
.sidebar-head{padding:18px 18px 14px;border-bottom:none;}
.sidebar-head-label{font-family:var(--font-mono);letter-spacing:.18em;font-size:10px;color:var(--dim2);}
.overall-progress-bar{height:5px;border-radius:999px;background:rgba(255,255,255,.07);}
html[data-theme="light"] .overall-progress-bar{background:rgba(26,16,48,.08);}
.overall-progress-fill{background:linear-gradient(90deg,#FB8FC7,#FF6BAE,#C92AE0,#7C3DFF);border-radius:999px;box-shadow:0 0 8px rgba(255,107,174,.45);}
.sidebar-progress-text{font-family:var(--font-mono);letter-spacing:.08em;font-size:10px;margin-top:7px;}
.sidebar-divider{display:none;}
.sec-nav-item{
  margin:4px 10px;padding:11px 12px;gap:12px;border-radius:12px;
  border:1px solid transparent;border-left:1px solid transparent;align-items:center;
  transition:background .22s cubic-bezier(.23,1,.32,1), transform .22s cubic-bezier(.23,1,.32,1), border-color .22s;
}
.sec-nav-item:hover{transform:translateX(2px);}
.sec-nav-num{
  width:34px;height:34px;border-radius:10px;font-size:12.5px;
  background:rgba(255,255,255,.05);border:1px solid rgba(255,255,255,.1);color:var(--dim);
  box-shadow:inset 0 1px 0 rgba(255,255,255,.05);
}
html[data-theme="light"] .sec-nav-num{background:rgba(26,16,48,.045);border-color:rgba(26,16,48,.12);}
.state-active .sec-nav-num,.is-active-view .sec-nav-num{
  background:linear-gradient(135deg,#FF6BAE,#7C3DFF) !important;
  border:none !important;color:#fff !important;
  box-shadow:0 3px 12px rgba(151,125,255,.45);
}
.state-closed .sec-nav-num{background:rgba(0,200,117,.1) !important;border-color:rgba(0,200,117,.3) !important;color:var(--green) !important;}
.sec-nav-name{font-size:12.5px;letter-spacing:-0.01em;}
.sec-nav-tag{font-family:var(--font-mono);font-size:10px;letter-spacing:.1em;}
.sidebar-brand{
  margin:10px 12px 14px;padding:12px 14px;border-top:none;border-radius:12px;
  background:rgba(255,255,255,.035);border:1px solid rgba(255,255,255,.08);
  box-shadow:inset 0 1px 0 rgba(255,255,255,.05);
}
html[data-theme="light"] .sidebar-brand{background:rgba(26,16,48,.035);border-color:rgba(26,16,48,.09);}
@media(prefers-reduced-motion:reduce){.sec-nav-item,.sec-nav-item:hover{transition:none;transform:none;}}

/* ── szlify v4: identity w sidebarze, nie w topbarze ── */
.topbar-identity{display:none !important;}
.topbar-left .topbar-sep:nth-of-type(2){display:none;}
.sidebar-head .topbar-identity{
  display:block !important;min-width:0;max-width:none;overflow:visible;
  margin-top:12px;padding-top:12px;border-top:1px solid rgba(255,255,255,.07);
}
html[data-theme="light"] .sidebar-head .topbar-identity{border-top-color:rgba(26,16,48,.08);}
.sidebar-head .topbar-name{width:100%;max-width:none;font-size:11px;letter-spacing:0.14em;color:var(--white);}
.sidebar-head .topbar-niche{width:auto;max-width:none;white-space:normal;font-size:11px;line-height:1.45;margin-top:3px;
  display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}

/* ── szlify v5: light dopracowany ── */
.topbar-wordmark{display:inline-flex;align-items:center;gap:9px;}
.topbar-niche.has-value{color:var(--dim) !important;font-style:normal;}
.s8-file-preview{color:var(--dim) !important;}
.btn-confirm-yes,.btn-close-section{
  background:linear-gradient(135deg,#FB8FC7 0%,#FF6BAE 33%,#C92AE0 66%,#7C3DFF 100%) !important;
  color:#fff !important;border-radius:999px !important;
  box-shadow:0 4px 14px rgba(255,107,174,.25);
}
/* pola z trescia kursantki wyraznie odciete od tla */
html[data-theme="light"] .field-input,
html[data-theme="light"] .field-textarea,
html[data-theme="light"] .field-select{
  background:#fff !important;
  border-color:rgba(26,16,48,.16) !important;
  box-shadow:0 1px 3px rgba(26,16,48,.07), inset 0 1px 0 rgba(255,255,255,.9);
}
html[data-theme="light"] .field-input::placeholder,
html[data-theme="light"] .field-textarea::placeholder{color:rgba(26,16,48,.3) !important;}
html[data-theme="light"] .field-input:focus,
html[data-theme="light"] .field-textarea:focus{
  border-color:rgba(124,61,255,.55) !important;
  box-shadow:0 0 0 3px rgba(124,61,255,.13);
}
.field-input,.field-textarea,.field-select{background:rgba(0,0,0,.28);border-color:rgba(255,255,255,.11);}
html[data-theme="light"] .sec-nav-tag{color:rgba(26,16,48,.45);}

/* ── ruch, focus-visible, stany ── */
:where(a,button,input,select,textarea,summary,[role="button"],[tabindex]):focus-visible{
  outline:2px solid var(--pink) !important;outline-offset:3px;border-radius:var(--radius-sm);
}
:where(input,textarea,select):focus-visible{box-shadow:0 0 0 3px rgba(255,107,174,.18);}
:where(a,button,input,select,textarea,summary,[role="button"],[tabindex]):focus:not(:focus-visible){outline:none;}
button:disabled{opacity:0.5;cursor:not-allowed;}
button:active,[role="button"]:active{transform:scale(0.98);}
html[data-theme="light"] .locked-overlay{background:rgba(243,241,250,.72);}
@media(prefers-reduced-motion:reduce){
  .gold-sweep,.close-seal{animation:none;}
  button:active,[role="button"]:active{transform:none;}
}

/* ══════════════════════════════════════════════════════════════════════
   PRZYCISKI - ten sam system co w Content Forge.
   Wczesniej kazdy przycisk w Biblii mial wlasny promien (8, 9, 20 px),
   wlasny rozmiar pisma i wlasne, czesto wersalikowe liternictwo z
   rozstrzeleniem 1.5px. Efekt: kazda sekcja wygladala jak inny produkt.
   Teraz obowiazuje jedna skala: 32px na dzialania pomocnicze, 44px na
   glowne, promien 10 i 12, Geist w naturalnej wielkosci zamiast wersalikow.
   ══════════════════════════════════════════════════════════════════════ */
.btn-copy-section, .btn-reopen-section, .btn-copy-drill{
  display:inline-flex; align-items:center; justify-content:center; gap:7px;
  height:32px; padding:0 14px; border-radius:10px;
  border:1px solid var(--border2, rgba(255,255,255,0.1));
  background:transparent; color:var(--text-dim, rgba(255,255,255,0.5));
  font-family:var(--font-body); font-size:12px; font-weight:600;
  letter-spacing:0; text-transform:none; cursor:pointer;
  transition:background .2s var(--eo-quart), border-color .2s var(--eo-quart),
             color .2s var(--eo-quart), transform .16s var(--eo-quart);
}
.btn-copy-section svg, .btn-reopen-section svg, .btn-copy-drill svg,
.btn-unlock svg, .btn-close-section svg{width:14px;height:14px;flex-shrink:0;}
.btn-copy-section svg path, .btn-reopen-section svg path, .btn-copy-drill svg path{stroke-width:1.8;}
.btn-copy-section:hover, .btn-reopen-section:hover, .btn-copy-drill:hover{
  background:var(--surface2, rgba(255,255,255,0.05));
  color:var(--white); border-color:var(--border, rgba(255,255,255,0.16));
  transform:translateY(-1px); box-shadow:none;
}
.btn-copy-section:active, .btn-reopen-section:active, .btn-copy-drill:active{transform:translateY(0);}
.btn-copy-section:focus-visible, .btn-reopen-section:focus-visible,
.btn-copy-drill:focus-visible, .btn-unlock:focus-visible, .btn-close-section:focus-visible{
  outline:2px solid var(--ring-focus, var(--purple)); outline-offset:2px;
}
/* Potwierdzenie skopiowania to jedyny moment, w ktorym ten przycisk zmienia barwe. */
.btn-copy-section.copied{
  background:rgba(0,200,117,0.1); border-color:rgba(0,200,117,0.3); color:var(--green);
}
.btn-reopen-section{display:none;}
.state-closed .btn-reopen-section{display:inline-flex;}

/* Zamkniecie sekcji to glowne dzialanie na ekranie - wypelnienie gradientem marki. */
.btn-close-section{
  display:inline-flex; align-items:center; justify-content:center; gap:8px;
  height:44px; padding:0 22px; border-radius:12px; border:none;
  background:var(--brand-gradient); color:#fff;
  font-family:var(--font-body); font-size:13.5px; font-weight:600;
  letter-spacing:-0.01em; cursor:pointer;
  box-shadow:0 5px 16px -6px rgba(201,42,224,0.6), inset 0 1px 0 rgba(255,255,255,0.2);
  transition:transform .16s var(--eo-quart), box-shadow .26s var(--eo-quint);
}
.btn-close-section:hover{
  transform:translateY(-1px);
  box-shadow:0 8px 22px -8px rgba(201,42,224,0.72), inset 0 1px 0 rgba(255,255,255,0.24);
}
.btn-close-section:active{transform:translateY(0);}

/* Odblokowanie cofa decyzje, wiec zostaje obrysowane, nie wypelnione. */
.btn-unlock{
  display:inline-flex; align-items:center; justify-content:center; gap:8px;
  height:40px; padding:0 22px; border-radius:12px;
  border:1px solid var(--purple-border, rgba(151,125,255,0.4));
  background:var(--purple-soft, rgba(151,125,255,0.1));
  color:var(--purple); font-family:var(--font-body);
  font-size:13px; font-weight:600; letter-spacing:0; cursor:pointer;
  transition:background .2s var(--eo-quart), border-color .2s var(--eo-quart),
             transform .16s var(--eo-quart);
}
.btn-unlock:hover{
  background:rgba(151,125,255,0.18); border-color:var(--purple);
  transform:translateY(-1px); box-shadow:none;
}
.btn-unlock:active{transform:translateY(0);}

/* Wybor stylu nagrywania - te same pigulki co w Content Forge. */
.styl-opt{
  display:inline-flex; align-items:center; gap:6px;
  height:32px; padding:0 14px; border-radius:999px;
  border:1px solid var(--border2, rgba(255,255,255,0.12));
  background:transparent; color:var(--text-dim, rgba(255,255,255,0.5));
  font-family:var(--font-body); font-size:12.5px; font-weight:600; letter-spacing:0;
  cursor:pointer;
  transition:background .2s var(--eo-quart), border-color .2s var(--eo-quart),
             color .2s var(--eo-quart), transform .16s var(--eo-quart);
}
.styl-opt svg{width:14px;height:14px;flex-shrink:0;}
.styl-opt:hover{color:var(--white); border-color:var(--border, rgba(255,255,255,0.2));
  background:var(--surface2, rgba(255,255,255,0.05)); transform:translateY(-1px);}
.styl-opt.selected{
  border-color:var(--purple-border, rgba(151,125,255,0.45));
  background:var(--purple-soft, rgba(151,125,255,0.12));
  color:var(--purple);
}
/* Styl dominujacy - jedyny, ktory dostaje kolory marki w wypelnieniu. */
.styl-opt.dominant{
  border-color:transparent; color:#fff;
  background:var(--brand-gradient);
  box-shadow:0 4px 14px -6px rgba(201,42,224,0.6);
}
.styl-opt.dominant::after{content:'';}

/* Ikona w ekranie zablokowanej sekcji - rozmiar zadaje CSS, nie font-size. */
.locked-icon{line-height:0; margin-bottom:16px; opacity:0.45; color:var(--text-dim);}
.locked-icon svg{width:38px;height:38px;}
.locked-icon svg path{stroke-width:1.4;}

/* Ikony w naglowkach i etykietach nie moga siedziec na linii bazowej. */
.iteration-label svg, .pain-drill-title svg, .atc-emoji svg{vertical-align:-3px;}
.atc-emoji{line-height:0;}
.atc-emoji svg{width:20px;height:20px;}


/* Ikona stanu w lewym menu byla znakiem, wiec rozmiar zadawal jej font-size.
   Teraz to element - rozmiar i kolor idą z CSS, jak wszedzie indziej. */
.sec-nav-icon{line-height:0;display:flex;align-items:center;}
.sec-nav-icon svg{width:14px;height:14px;}
.sec-nav-icon svg path{stroke-width:1.8;}
.sec-nav-item.state-locked .sec-nav-icon{opacity:0.45;}
.sec-nav-item.state-closed .sec-nav-icon{color:var(--green);}

/* ══════════════════════════════════════════════════════════════════════
   LEWE MENU - przeniesione 1:1 z Content Forge.
   Roznice, ktore trzeba bylo zniesc:
   - zaznaczenie bylo RAMKA, a w Content Forge jest PLAMA ze szkla. iOS
     nigdy nie obrysowuje pozycji aktywnej, tylko ja wypelnia.
   - numer sekcji siedzial w pudelku z obwodka i zlotym tlem, przez co
     ciazyl bardziej niz nazwa obok. Content Forge nie stawia ikony
     w pudelku - stoi wprost przy tekscie.
   - nazwa byla pisana krojem naglowkowym w wersji grubej 700, a podpis
     WERSALIKAMI z rozstrzeleniem. Oba czytalo sie na tym samym poziomie
     i pozycja wygladala na krzykliwa.
   ══════════════════════════════════════════════════════════════════════ */
.sec-nav-item{
  display:flex;align-items:center;gap:10px;
  margin:3px 8px;padding:11px 11px;border-radius:11px;
  border:0 !important;background:transparent;
  cursor:pointer;position:relative;width:auto;text-align:left;
  transition:background .18s var(--eo-quart), transform .16s var(--eo-quart);
}
.sec-nav-item:hover{background:rgba(255,255,255,0.045);}
.sec-nav-item:active{background:rgba(255,255,255,0.07);transform:scale(.985);}
.sec-nav-item:focus-visible{outline:2px solid var(--ring-focus);outline-offset:-2px;}
html[data-theme="light"] .sec-nav-item:hover{background:rgba(0,0,0,0.04);}

/* Zaznaczenie: wypelnienie ze szklem, przesuwa sie zamiast przeskakiwac. */
.sec-nav-item::before{
  content:'';position:absolute;inset:0;border-radius:inherit;
  background:linear-gradient(135deg, rgba(255,107,174,0.10) 0%, rgba(201,42,224,0.12) 45%, rgba(124,61,255,0.20) 100%);
  box-shadow:inset 0 1px 0 rgba(255,255,255,0.16);
  -webkit-backdrop-filter:blur(12px) saturate(180%);
  backdrop-filter:blur(12px) saturate(180%);
  opacity:0;transform:scale(.96);
  transition:opacity .22s var(--eo-quint), transform .28s var(--eo-quint);
  pointer-events:none;
}
.sec-nav-item.is-active-view{background:transparent !important;box-shadow:none !important;}
.sec-nav-item.is-active-view::before{opacity:1;transform:scale(1);}
/* Wlosowa kreska w gradiencie marki po gornej krawedzi - gasnaca na koncach,
   zeby czytala sie jak swiatlo, a nie jak dywiz. */
.sec-nav-item.is-active-view::after{
  content:'';position:absolute;left:0;right:0;top:0;height:2px;
  background:var(--brand-gradient);
  -webkit-mask-image:linear-gradient(90deg,transparent 0%,#000 22%,#000 78%,transparent 100%);
  mask-image:linear-gradient(90deg,transparent 0%,#000 22%,#000 78%,transparent 100%);
  filter:blur(0.6px);opacity:.85;pointer-events:none;border-radius:2px;
}
/* Miekkie swiatlo pod kreska - to ono robi wrazenie podswietlenia. */
.sec-nav-item.is-active-view .sec-nav-body::before{
  content:'';position:absolute;left:0;right:0;top:-6px;height:14px;
  background:radial-gradient(ellipse 60% 100% at 50% 0%, rgba(201,42,224,0.30) 0%, transparent 70%);
  filter:blur(5px);pointer-events:none;
}
.sec-nav-item > *{position:relative;z-index:1;}
html[data-theme="light"] .sec-nav-item::before{
  background:linear-gradient(135deg, rgba(255,107,174,0.10) 0%, rgba(201,42,224,0.10) 45%, rgba(124,61,255,0.14) 100%);
  box-shadow:inset 0 1px 0 rgba(255,255,255,0.7);
}
html[data-theme="light"] .sec-nav-item.is-active-view::after{opacity:.8;}

/* Numer sekcji bez pudelka - jak ikona w Content Forge. */
.sec-nav-num{
  width:20px;height:20px;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;
  background:none !important;border:0 !important;border-radius:0;
  font-family:var(--font-mono);font-size:11.5px;font-weight:500;
  letter-spacing:-0.02em;
  color:var(--text-faint,var(--text-dim)) !important;
  transition:color .18s var(--eo-quart);
}
.sec-nav-item.is-active-view .sec-nav-num{color:var(--purple) !important;}
.sec-nav-item.state-closed .sec-nav-num{color:var(--green) !important;}
.sec-nav-item.state-locked .sec-nav-num{opacity:0.45;}

.sec-nav-body{flex:1;min-width:0;position:relative;}
/* Rozstrzal wagi miedzy nazwa a podpisem - w spoczynku podpis ma byc
   wyraznie cichszy, inaczej wszystko czyta sie na jednym poziomie. */
.sec-nav-name{
  font-family:var(--font-body);font-weight:500;font-size:13.5px;
  letter-spacing:-0.012em;line-height:1.25;margin-bottom:0;
  color:var(--text-muted);
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
  transition:color .18s var(--eo-quart);
}
.sec-nav-tag{
  font-family:var(--font-body);font-size:10.5px;font-weight:400;
  letter-spacing:0;text-transform:none;
  color:var(--text-faint,var(--text-dim));
  margin-top:1px;line-height:1.35;opacity:.85;
  display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;
  overflow:hidden;white-space:normal;
}
.sec-nav-item:hover .sec-nav-name{color:var(--text,var(--white));}
.sec-nav-item.is-active-view .sec-nav-name{color:var(--text,var(--white));font-weight:600;}
.sec-nav-item.is-active-view .sec-nav-tag{color:var(--text-muted);opacity:1;}
.sec-nav-item.state-closed .sec-nav-name{color:var(--text-muted);}
.sec-nav-item.state-closed .sec-nav-tag{color:rgba(0,200,117,.6);}
.sec-nav-item.state-locked{opacity:0.72;}
.sec-nav-item.state-locked:hover{opacity:0.92;}

/* Rozdzielenie grup: oddech zamiast kreski - linia przyklejala sie do
   pozycji nad soba i wygladala jak jej podkreslenie. */
.sidebar-divider{background:transparent !important;height:14px !important;margin:0 !important;}

@media(prefers-reduced-motion:reduce){
  .sec-nav-item::before{transition:none;transform:none;}
  .sec-nav-item:active{transform:none;}
}


/* Naglowek i pasek postepu - ta sama typografia co naglowki sekcji
   w lewym menu Content Forge: Geist zamiast kroju naglowkowego,
   rozstrzelenie 0.09em zamiast 0.18em, ktore rozrywalo dziesieciopunktowy napis. */
.sidebar-head-label{
  font-family:var(--font-body);font-size:10px;font-weight:600;
  letter-spacing:0.09em;text-transform:uppercase;
  color:var(--text-faint,var(--text-dim));opacity:.75;margin-bottom:8px;
}
.overall-progress-bar{
  height:4px;border-radius:999px;overflow:hidden;
  background:rgba(255,255,255,0.07);
}
html[data-theme="light"] .overall-progress-bar{background:rgba(26,16,48,0.08);}
/* Pasek postepu w gradiencie marki - to jest moment nagrody, wiec
   nalezy mu sie pelny gradient, a nie mieszanka zlota z rozem. */
.overall-progress-fill{
  height:100%;border-radius:999px;
  background:var(--brand-gradient);
  box-shadow:0 0 12px -4px rgba(201,42,224,0.8);
  transition:width .5s var(--eo-quint);
}
.sidebar-progress-text{
  font-family:var(--font-mono);font-size:10.5px;font-weight:500;
  letter-spacing:0.02em;color:var(--text-dim) !important;margin-top:6px;
}
.sidebar-head{padding:16px 16px 14px;}
.sidebar-nav{flex:1;padding:6px 0 10px;}


/* ══════════════════════════════════════════════════════════════════════
   SZLIFY - to, co jeszcze odstawalo od Content Forge.
   ══════════════════════════════════════════════════════════════════════ */

/* Numer sekcji byl zwyklym "01" w kolorze tekstu i wygladal jak numer
   strony. Teraz jest znakiem: mniejszy, na stalej szerokosci, z zerem
   wiodacym w polowie krycia - dzieki temu oko czyta cyfre, nie para cyfr.
   Aktywna pozycja dostaje kolory marki w samej cyfrze. */
/* Numer sekcji zastepuje ikone, wiec musi wazyc tyle co ikona: stala
   szerokosc kolumny, cyfry tabelaryczne i wyrownanie do prawej, zeby
   jednostki ustawily sie w pion niezaleznie od dziesiatek. */
.sec-nav-num{
  width:20px;height:20px;flex-shrink:0;
  display:flex;align-items:center;justify-content:flex-end;
  font-family:var(--font-mono);font-size:12px;font-weight:500;
  letter-spacing:0;font-variant-numeric:tabular-nums;
  color:var(--text-dim) !important;opacity:.55;
  background:none !important;border:0 !important;
  -webkit-text-fill-color:currentColor;
  transition:color .2s var(--eo-quart), opacity .2s var(--eo-quart);
}
.sec-nav-item:hover .sec-nav-num{opacity:.85;}
.sec-nav-item.is-active-view .sec-nav-num{
  color:var(--purple) !important;opacity:1;font-weight:600;
}
.sec-nav-item.state-closed .sec-nav-num{color:var(--green) !important;opacity:.9;}
.sec-nav-item.state-locked .sec-nav-num{opacity:.32;}

/* Ikona stanu po prawej ma potwierdzac, a nie przyciagac wzrok -
   w wersji aktywnej byla jasniejsza od samej nazwy sekcji. */
.sec-nav-icon{margin-top:0 !important;opacity:.5;color:var(--text-dim);}
.sec-nav-item.is-active-view .sec-nav-icon{opacity:.75;color:var(--purple);}
.sec-nav-item.state-closed .sec-nav-icon{opacity:.8;color:var(--green);}

/* Tryb jasny: samo szklo na prawie bialym tle rozmywalo sie w plame bez
   ksztaltu. Doklada mu krawedzi i cienia, zeby zaznaczenie bylo pigulka. */
html[data-theme="light"] .sec-nav-item.is-active-view::before{
  background:linear-gradient(135deg, rgba(255,107,174,0.13) 0%, rgba(201,42,224,0.12) 45%, rgba(124,61,255,0.16) 100%);
  box-shadow:inset 0 0 0 1px rgba(124,61,255,0.16), 0 2px 8px -4px rgba(124,61,255,0.4);
}

/* Podpis sekcji - nie dane, wiec Geist, nie mono, i bez rozstrzelenia. */
.sec-nav-tag{
  font-family:var(--font-body) !important;font-size:10.5px !important;
  letter-spacing:0 !important;text-transform:none !important;
}
.sec-nav-name{font-size:13.5px !important;letter-spacing:-0.012em !important;}

/* Stopka lewego menu: logo powtarzalo to, co stoi na gorze. Zamiast niego
   przejscie do Content Forge - jedyna rzecz, ktorej sie stad szuka. */
.sidebar-brand{
  margin:8px 8px 12px;padding:0;border:0 !important;background:none !important;
  box-shadow:none !important;border-top:1px solid var(--border2);
  padding-top:10px;display:flex;flex-direction:column;gap:6px;
}
.sidebar-skrot{
  display:flex;align-items:center;gap:9px;
  padding:9px 11px;border-radius:10px;
  color:var(--text-dim);text-decoration:none;
  font-family:var(--font-body);font-size:12.5px;font-weight:500;
  transition:background .2s var(--eo-quart), color .2s var(--eo-quart);
}
.sidebar-skrot:hover{background:rgba(255,255,255,0.045);color:var(--text,var(--white));}
html[data-theme="light"] .sidebar-skrot:hover{background:rgba(0,0,0,0.04);}
.sidebar-skrot svg{flex-shrink:0;}
.sidebar-stan{
  padding:0 11px;font-family:var(--font-mono);font-size:10px;
  letter-spacing:.02em;color:var(--text-faint,var(--text-dim));opacity:.7;
}

/* Tryb jasny: najechanie na przycisk w gornym pasku ustawialo biel na
   bialym tle, wiec napis znikal. Kolor idzie teraz za tokenem tekstu. */
html[data-theme="light"] .nav-chip:hover,
html[data-theme="light"] .topbar-nav-btn:hover,
html[data-theme="light"] a.nav-chip:hover{
  color:var(--text-primary,#2D2340) !important;
  background:rgba(26,16,48,.06) !important;
  border-color:rgba(26,16,48,.2) !important;
}
html[data-theme="light"] .nav-chip:hover svg,
html[data-theme="light"] .topbar-nav-btn:hover svg{color:inherit;}

/* Pasek dzialan pod sekcja - Content Forge trzyma glowne dzialanie po
   prawej, a pomocnicze po lewej. Tutaj wszystko lezalo w jednym rzedzie
   bez hierarchii, wiec "Zamknij sekcje" gubilo sie miedzy reszta. */
.section-actions{
  display:flex;align-items:center;gap:8px;flex-wrap:wrap;
  padding-top:16px;margin-top:18px;border-top:1px solid var(--border2);
}
.section-actions .btn-close-section{margin-left:auto;order:3;}
.section-actions .save-indicator{
  order:4;margin-left:0;font-family:var(--font-mono);font-size:10px;
  letter-spacing:.02em;color:var(--text-faint,var(--text-dim));opacity:.75;
}


/* ══════════════════════════════════════════════════════════════════════
   POLA - te same co w Content Forge.
   Roznice: promien 8 zamiast 16, waga pisma 300 (za cienka na 13,5 px),
   obwodka i poswiata w rozu zamiast w fiolecie marki, kursywa w podpowiedzi.
   ══════════════════════════════════════════════════════════════════════ */
.field-input, .field-textarea, .field-select{
  background-color:var(--surface2) !important;
  border:1px solid var(--border2) !important;
  border-radius:var(--radius-md) !important;
  color:var(--text,var(--white));
  font-family:var(--font-body);font-size:14px;font-weight:400;
  padding:10px 14px;line-height:1.6;
  transition:border-color .2s var(--eo-quart), background .2s var(--eo-quart),
             box-shadow .2s var(--eo-quart);
}
.field-input:focus, .field-textarea:focus, .field-select:focus{
  border-color:var(--purple-border) !important;
  background-color:var(--surface3,var(--surface2)) !important;
  box-shadow:0 0 0 3px rgba(151,125,255,0.12);
  outline:none;
}
.field-input::placeholder, .field-textarea::placeholder{
  color:var(--text-dim);font-style:normal;opacity:.75;
}
/* Pole rosnie razem z tekstem, ale nie w nieskonczonosc - po okolo dwunastu
   linijkach zaczyna sie przewijac. Wczesniej dluzsza odpowiedz byla po prostu
   ucieta u dolu i nie bylo tego widac. */
.field-textarea{
  resize:vertical;min-height:88px;max-height:340px;overflow-y:auto;
}
.field-textarea::-webkit-scrollbar{width:8px;}
.field-textarea::-webkit-scrollbar-thumb{
  background:var(--border2);border-radius:999px;border:2px solid transparent;
  background-clip:content-box;
}
.field-textarea::-webkit-scrollbar-thumb:hover{background:var(--border);background-clip:content-box;}

/* Etykiety pol pisane byly wersalikami z rozstrzeleniem, przez co pytanie
   krzyczalo glosniej niz odpowiedz pod nim. */
.field-label{
  font-family:var(--font-body);font-size:12px;font-weight:600;
  letter-spacing:0;text-transform:none;color:var(--text-muted);
}
.field-hint{font-style:normal;color:var(--text-dim);font-size:11.5px;}


/* ══ Ekran ladowania - jeden do jednego z Content Forge ══════════════ */
.bpb-ladowanie{
  position:fixed;inset:0;z-index:900;
  display:flex;align-items:center;justify-content:center;
  background:var(--bg);
  transition:opacity .35s var(--eo-quart), visibility .35s var(--eo-quart);
}
.bpb-ladowanie.zniknij{opacity:0;visibility:hidden;pointer-events:none;}
.loading-overlay{
  display:flex;flex-direction:column;align-items:center;justify-content:center;
  padding:48px 24px;gap:14px;
}
.loading-text{
  font-family:var(--font-body);font-size:14.5px;font-weight:500;
  color:var(--text-muted);line-height:1.55;text-align:center;
  width:100%;max-width:420px;min-height:2.9em;
  display:flex;align-items:center;justify-content:center;
  transition:opacity .3s var(--eo-quart);
}
.loading-kroki{display:flex;align-items:center;gap:6px;margin-top:2px;}
.loading-krok{
  width:6px;height:6px;border-radius:999px;background:var(--border2);
  transition:background .35s var(--eo-quart), width .35s var(--eo-quart), opacity .35s var(--eo-quart);
}
.loading-krok.bylo{background:var(--purple);opacity:.45;}
.loading-krok.jest{width:20px;background:var(--brand-gradient);opacity:1;}
.mochi-loader{position:relative;width:80px;height:80px;}
.mochi-img{
  width:80px;height:80px;object-fit:contain;
  animation:mochiBounce 1.8s ease-in-out infinite;
  filter:drop-shadow(0 0 20px rgba(151,125,255,0.4));
}
.mochi-glow{
  position:absolute;inset:-12px;border-radius:50%;
  background:radial-gradient(circle,rgba(151,125,255,0.25) 0%,transparent 70%);
  animation:mochiGlow 2s ease-in-out infinite;
}
@keyframes mochiBounce{
  0%,100%{transform:translateY(0) scale(1);}
  30%{transform:translateY(-12px) scale(1.05);}
  50%{transform:translateY(0) scale(0.95);}
  70%{transform:translateY(-6px) scale(1.02);}
}
@keyframes mochiGlow{
  0%,100%{opacity:0.4;transform:scale(1);}
  50%{opacity:0.8;transform:scale(1.15);}
}
@media(prefers-reduced-motion:reduce){
  .mochi-img,.mochi-glow{animation:none;}
}


/* ═══ Lewy pasek - ostateczna warstwa: numer zawsze czytelny, bez pudelek,
   aktywna sekcja czytelna w obu motywach, przejscie do Content Forge jako przycisk. ═══ */
.sec-nav-num{
  width:22px;height:20px;flex-shrink:0;display:flex;align-items:center;justify-content:flex-end;
  font-family:var(--font-mono);font-size:11.5px;font-weight:500;font-variant-numeric:tabular-nums;
  color:var(--text-muted) !important;opacity:.8 !important;background:none !important;border:0 !important;
}
html[data-theme="light"] .sec-nav-num{color:#5B5470 !important;opacity:1 !important;}
.sec-nav-item.is-active-view .sec-nav-num{color:var(--purple) !important;opacity:1 !important;font-weight:700;}
html[data-theme="light"] .sec-nav-item.is-active-view .sec-nav-num{color:#6B2FE0 !important;}
.sec-nav-item.state-closed .sec-nav-num{color:var(--green) !important;opacity:1 !important;}
.sec-nav-item.state-locked .sec-nav-num{opacity:.45 !important;}
/* aktywna: jedno wypelnienie i lewa kreska - bez wlosowej linii i poswiaty u gory */
.sec-nav-item.is-active-view::after{display:none !important;}
.sec-nav-item.is-active-view .sec-nav-body::before{display:none !important;}
.sec-nav-item.is-active-view::before{
  background:rgba(151,125,255,0.14) !important;box-shadow:inset 3px 0 0 var(--purple) !important;
  -webkit-backdrop-filter:none !important;backdrop-filter:none !important;
}
html[data-theme="light"] .sec-nav-item.is-active-view::before{
  background:rgba(124,61,255,0.09) !important;box-shadow:inset 3px 0 0 #7C3DFF, inset 0 0 0 1px rgba(124,61,255,0.12) !important;
}
.sec-nav-item.is-active-view .sec-nav-name{color:var(--text,var(--white)) !important;}
html[data-theme="light"] .sec-nav-item.is-active-view .sec-nav-name{color:#1A1035 !important;}
html[data-theme="light"] .sec-nav-item.is-active-view .sec-nav-tag{color:#5B5470 !important;}
/* ikony stanu: tylko zamknieta (zielony check) i zablokowana (klodka); aktywna bez ozdobnika */
.sec-nav-item.state-active .sec-nav-icon{display:none;}
.sec-nav-item.state-closed .sec-nav-icon{opacity:1;color:var(--green);}
.sec-nav-item.state-locked .sec-nav-icon{opacity:.35;}
/* przejscie do Content Forge - przycisk marki, nie link */
.sidebar-cf{
  justify-content:space-between;padding:10px 12px;border-radius:12px;
  border:1px solid rgba(151,125,255,0.4);background:rgba(151,125,255,0.10);
  color:var(--text,var(--white));font-weight:600;
}
.sidebar-cf:hover{background:rgba(151,125,255,0.2);border-color:var(--purple);color:var(--text,var(--white));}
.sidebar-cf .sidebar-cf-strzalka{margin-left:auto;transition:transform .2s var(--eo-quart);}
.sidebar-cf:hover .sidebar-cf-strzalka{transform:translateX(3px);}
html[data-theme="light"] .sidebar-cf{background:rgba(124,61,255,0.08);border-color:rgba(124,61,255,0.3);color:#1A1035;}
html[data-theme="light"] .sidebar-cf:hover{background:rgba(124,61,255,0.14);color:#1A1035;}
@media(max-width:900px){.sidebar-cf .sidebar-cf-strzalka{display:none;}}

/* Numery sekcji - warstwa nadrzedna nad wszystkimi wczesniejszymi (w tym gradientowym pudelkiem). */
.sidebar-nav .sec-nav-item .sec-nav-num,
.sidebar-nav .sec-nav-item.state-active .sec-nav-num,
.sidebar-nav .sec-nav-item.state-closed .sec-nav-num,
.sidebar-nav .sec-nav-item.state-locked .sec-nav-num,
.sidebar-nav .sec-nav-item.is-active-view .sec-nav-num{
  width:22px !important;height:20px !important;border-radius:0 !important;
  background:none !important;border:0 !important;box-shadow:none !important;
  font-family:var(--font-mono) !important;font-size:11.5px !important;font-weight:500 !important;
  font-variant-numeric:tabular-nums;justify-content:flex-end !important;
  color:var(--text-muted) !important;opacity:.85 !important;-webkit-text-fill-color:currentColor;
}
html[data-theme="light"] .sidebar-nav .sec-nav-item .sec-nav-num{color:#5B5470 !important;opacity:1 !important;}
.sidebar-nav .sec-nav-item.is-active-view .sec-nav-num{color:var(--purple) !important;opacity:1 !important;font-weight:700 !important;}
html[data-theme="light"] .sidebar-nav .sec-nav-item.is-active-view .sec-nav-num{color:#6B2FE0 !important;}
.sidebar-nav .sec-nav-item.state-closed .sec-nav-num{color:var(--green) !important;opacity:1 !important;}
.sidebar-nav .sec-nav-item.state-locked .sec-nav-num{opacity:.45 !important;}

/* ═══ NAWIGACJA I NAGLOWKI 1:1 Z CONTENT FORGE (CSS wyciety z kod/index.php) ═══ */
.sidebar{
  width:262px;flex-shrink:0;
  overflow-y:auto;overflow-x:hidden;
  background:
    radial-gradient(ellipse 120% 40% at 0% 0%, rgba(124,61,255,0.10) 0%, transparent 60%),
    rgba(15,10,30,0.82);
  -webkit-backdrop-filter:blur(20px) saturate(180%);
  backdrop-filter:blur(20px) saturate(180%);
  border-right:1px solid var(--border);
  padding:14px 10px 40px;
  display:flex;flex-direction:column;gap:6px;
}
.sidebar::-webkit-scrollbar{width:3px;}
.sidebar::-webkit-scrollbar-track{background:transparent;}
.sidebar::-webkit-scrollbar-thumb{background:var(--border2);border-radius:6px;}
.sidebar-section{
  font-family:var(--font-body);font-size:10px;font-weight:600;
  letter-spacing:0.09em;text-transform:uppercase;color:var(--text-faint,var(--text-dim));
  padding:10px 10px 8px;opacity:.75;
}
/* Naglowek sekcji wewnatrz listy trybow - oddziela sesje miesieczna
   od narzedzi uzywanych przy okazji. */
#modeCards{display:flex;flex-direction:column;gap:3px;}

.mode-card{
  display:flex;align-items:center;gap:12px;
  padding:11px 11px;border-radius:12px;
  border:0;background:transparent;
  cursor:pointer;position:relative;width:100%;text-align:left;
  transition:background var(--t-fast) var(--ease-out),
             transform .16s var(--eo-quart);
}
.mode-card:hover{background:rgba(255,255,255,0.045);}
.mode-card:active{background:rgba(255,255,255,0.07);transform:scale(.985);}
.mode-card:focus-visible{outline:2px solid var(--ring-focus);outline-offset:-2px;}

/* Zaznaczenie: wypelnienie ze szklem, bez obrysu. Tak robi to iOS -
   element aktywny jest plamą, nie ramką. */
.mode-card.active{background:transparent;}
[data-theme="light"] .mode-card:hover{background:rgba(0,0,0,0.04);}

/* ── Animacja ikon: mechanizm 1:1 z platformy (klasa .pi-a).
   Ikona rysuje sie na nowo, skaluje o 12% i dostaje poswiate w swoim
   wlasnym kolorze. Wymaga pathLength="1" na <path>. ── */
.pi-a{transition:transform .4s cubic-bezier(.22,1,.36,1), filter .4s ease;}
.pi-a [pathLength]{stroke-dasharray:1;stroke-dashoffset:0;}
.mode-card:hover .pi-a,.pi-a:hover,button:hover .pi-a,a:hover .pi-a{
  transform:scale(1.12);
  filter:drop-shadow(0 0 7px currentColor);
}
[data-theme="light"] .mode-card:hover .pi-a,[data-theme="light"] .pi-a:hover,[data-theme="light"] button:hover .pi-a,[data-theme="light"] a:hover .pi-a{
  filter:none;transform:scale(1.12);
}
[data-theme="light"] .mode-card:hover .mode-icon{color:var(--purple);}
.mode-card:hover .pi-a [pathLength],.pi-a:hover [pathLength],
button:hover .pi-a [pathLength],a:hover .pi-a [pathLength]{
  animation:ic-draw .62s cubic-bezier(.22,1,.36,1);
}
@keyframes ic-draw{from{stroke-dashoffset:1}to{stroke-dashoffset:0}}
@media(prefers-reduced-motion:reduce){
  .pi-a{transition:none;}
  .mode-card:hover .pi-a,.pi-a:hover{transform:none;filter:none;}
  .pi-a [pathLength]{animation:none!important;}
}

/* ═══ Warstwa iOS ══════════════════════════════════════════════════
   Trzy rzeczy, ktorych nie daje samo uproszczenie:

   1. ZAZNACZENIE PRZESUWA SIE, nie przeskakuje. W iOS podswietlenie to
      jeden obiekt, ktory plynie miedzy pozycjami. Tutaj: warstwa ::before
      pod trescia, ktora skaluje sie z lekkim wyprzedzeniem.
   2. NACISK. Dotkniecie pozycji lekko ja wciska - to jedyny moment,
      w ktorym interfejs odpowiada cialem, a nie kolorem.
   3. KRAWEDZ SWIATLA. Aktywna pozycja ma u gory wlosowa linie jasniejsza
      od wypelnienia. To ona sprawia, ze plama wyglada jak szklo,
      a nie jak prostokat w kolorze.
   ═══════════════════════════════════════════════════════════════════ */
.mode-card::before{
  content:'';position:absolute;inset:0;
  border-radius:inherit;
  background:
    linear-gradient(135deg, rgba(255,107,174,0.10) 0%, rgba(201,42,224,0.12) 45%, rgba(124,61,255,0.20) 100%);
  box-shadow:inset 0 1px 0 rgba(255,255,255,0.16);
  -webkit-backdrop-filter:blur(12px) saturate(180%);
  backdrop-filter:blur(12px) saturate(180%);
  opacity:0;transform:scale(.96);
  transition:opacity .22s var(--eo-quint), transform .28s var(--eo-quint);
  pointer-events:none;
}
.mode-card.active::before{opacity:1;transform:scale(1);}
/* Wlosowa linia w gradiencie marki po gornej krawedzi - to ona sprawia,
   ze zaznaczenie ma kierunek i kolor, a nie jest rownomierna plama. */
.mode-card.active::after{
  content:'';position:absolute;left:0;right:0;top:0;height:2px;
  /* Kreska ma gasnac na koncach, inaczej czyta sie jak dywiz.
     Maska wycina jej krance, a rozmycie zamienia linie w swiatlo. */
  background:var(--brand-gradient);
  -webkit-mask-image:linear-gradient(90deg,transparent 0%,#000 22%,#000 78%,transparent 100%);
  mask-image:linear-gradient(90deg,transparent 0%,#000 22%,#000 78%,transparent 100%);
  filter:blur(0.6px);
  opacity:.85;pointer-events:none;border-radius:6px;
}
/* Miekkie swiatlo pod kreska - to ono robi wrazenie podswietlenia,
   a nie sama linia. */
.mode-card.active .mode-info::before{
  content:'';position:absolute;left:0;right:0;top:-6px;height:14px;
  background:radial-gradient(ellipse 60% 100% at 50% 0%, rgba(201,42,224,0.30) 0%, transparent 70%);
  filter:blur(5px);pointer-events:none;
}
.mode-card > *{position:relative;z-index:1;}
[data-theme="light"] .mode-card::before{
  background:
    linear-gradient(135deg, rgba(255,107,174,0.10) 0%, rgba(201,42,224,0.10) 45%, rgba(124,61,255,0.14) 100%);
  box-shadow:inset 0 1px 0 rgba(255,255,255,0.7);
}
[data-theme="light"] .mode-card.active::after{opacity:.8;}
[data-theme="light"] body{
  background:
    radial-gradient(ellipse 100% 60% at 12% -5%, rgba(124,61,255,0.055) 0%, transparent 60%),
    radial-gradient(ellipse 90% 55% at 88% 105%, rgba(255,107,174,0.05) 0%, transparent 60%),
    var(--bg);
}
[data-theme="light"] .sidebar{
  background:
    radial-gradient(ellipse 120% 40% at 0% 0%, rgba(124,61,255,0.07) 0%, transparent 60%),
    rgba(255,255,255,0.72);
}

@media(prefers-reduced-motion:reduce){
  .mode-card::before{transition:none;transform:none;}
  .mode-card:active{transform:none;}
}

/* Ikona bez pudelka - stoi wprost przy tekscie. */
.mode-icon{
  width:20px;height:20px;flex-shrink:0;
  display:flex;align-items:center;justify-content:center;
  background:none;border:0;border-radius:0;
  color:var(--text-faint,var(--text-dim));
  transition:color var(--t-fast) var(--ease-out);
}
.mode-card:hover .mode-icon{color:var(--text-muted);}
.mode-card.active .mode-icon{color:var(--purple);}

.mode-info{flex:1;min-width:0;position:relative;}

/* Mocniejszy rozstrzal wagi miedzy nazwa a opisem - w spoczynku opis
   ma byc wyraznie cichszy, inaczej wszystko czyta sie na jednym poziomie. */
.mode-name{
  font-family:var(--font-body);font-weight:500;font-size:13.5px;
  letter-spacing:-0.012em;color:var(--text-muted);line-height:1.25;
  white-space:nowrap;overflow:hidden;text-overflow:ellipsis;
  transition:color var(--t-fast) var(--ease-out);
}
.mode-tag{
  font-size:11px;color:var(--text-faint,var(--text-dim));
  margin-top:1px;line-height:1.35;opacity:.85;
  display:-webkit-box;-webkit-line-clamp:1;-webkit-box-orient:vertical;
  overflow:hidden;white-space:normal;
}
.mode-card:hover .mode-name{color:var(--text);}
.mode-card.active .mode-name{color:var(--text);font-weight:600;}
.mode-card.active .mode-tag{color:var(--text-muted);opacity:1;}

/* Biblia to fundament - odroznia ja kolor ikony, nie kolejne pudelko. */
.mode-card.is-foundation .mode-icon{color:var(--gold);}
.mode-card.is-foundation:hover{background:rgba(201,168,76,0.09);}

.sidebar-section.is-inline{
  display:flex;align-items:center;gap:7px;
  padding:6px 10px 8px;margin:20px 0 2px;
  /* Bez kreski - oddech robi robote lepiej niz linia, ktora
     przykleja sie do pozycji nad soba. */
  border-top:0;
}

.sidebar-section.is-inline{
  display:flex;align-items:center;gap:7px;
  padding:6px 10px 8px;margin:20px 0 2px;
  /* Bez kreski - oddech robi robote lepiej niz linia, ktora
     przykleja sie do pozycji nad soba. */
  border-top:0;
}
.sidebar-section.is-inline::before{
  content:'';width:5px;height:5px;border-radius:50%;
  background:var(--brand-gradient);flex-shrink:0;
}
#modeCards .sidebar-section.is-inline:first-child{margin-top:10px;}
.mode-header{
  display:flex;align-items:flex-start;gap:16px;
  margin-bottom:28px;
  padding-bottom:22px;border-bottom:1px solid var(--border);
}
.mode-header-icon{
  width:52px;height:52px;border-radius:var(--radius-md);flex-shrink:0;
  display:flex;align-items:center;justify-content:center;font-size:24px;
  background:var(--purple-soft);border:1px solid var(--purple-border);
  box-shadow:var(--glow-purple);
}
.mode-header-title{font-family:var(--font-display);font-size:26px;font-weight:800;letter-spacing:-0.02em;margin-bottom:4px;}
.mode-header-title span{color:var(--pink);}
.mode-header-desc{color:var(--text-muted);font-size:14px;line-height:1.55;max-width:560px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;}

/* dopasowania Biblii */
.sidebar{padding:14px 10px 40px !important;gap:6px;display:flex;flex-direction:column;background:radial-gradient(ellipse 120% 40% at 0% 0%, rgba(124,61,255,0.10) 0%, transparent 60%), rgba(15,10,30,0.82) !important;border-right:1px solid var(--border,rgba(255,255,255,0.09)) !important;}
html[data-theme="light"] .sidebar{background:radial-gradient(ellipse 120% 40% at 0% 0%, rgba(124,61,255,0.07) 0%, transparent 60%), rgba(255,255,255,0.72) !important;border-right-color:rgba(0,0,0,0.08) !important;}
.sidebar-head{padding:0 0 4px;margin:0;border:0;background:none;}
.sidebar-head .sidebar-section{padding:10px 10px 6px;}
.sidebar-head .overall-progress-bar{margin:4px 10px 6px;height:3px;border-radius:2px;background:var(--border2,rgba(255,255,255,0.1));overflow:hidden;}
.sidebar-head .overall-progress-fill{height:100%;background:var(--brand-gradient,linear-gradient(90deg,#FF6BAE,#7C3DFF));border-radius:2px;}
.sidebar-head .sidebar-progress-text{padding:0 10px;font-family:var(--font-mono);font-size:10.5px;color:var(--text-muted);}
.sidebar-nav{display:flex;flex-direction:column;gap:3px;}
.sidebar-nav .mode-card{border:0 !important;margin:0 !important;background:transparent !important;}
.sidebar-nav .mode-card.active{background:transparent !important;box-shadow:none !important;}
.sidebar-nav .mode-card .mode-icon{width:20px !important;height:20px !important;background:none !important;border:0 !important;border-radius:0 !important;color:var(--text-faint,var(--text-dim)) !important;}
.sidebar-nav .mode-card.active .mode-icon{color:var(--purple) !important;}
.sidebar-nav .mode-card.state-closed .mode-icon{color:var(--green) !important;}
.sidebar-nav .mode-card.state-locked{opacity:.55;}
.sidebar-nav .mode-card.state-locked:hover{opacity:.85;}
.sidebar-nav .mode-num{font-family:var(--font-mono);font-size:10.5px;color:var(--text-faint,var(--text-dim));opacity:.6;margin-left:4px;}
.sidebar-nav .mode-card.active .mode-num{color:var(--purple);opacity:1;}
.mode-stan{display:inline-flex;margin-left:2px;opacity:.7;}
.stan-zamknieta{color:var(--green);}
.stan-zablokowana{color:var(--text-faint,var(--text-dim));}
.sidebar-nav .mode-name{font-family:var(--font-body) !important;font-weight:500 !important;font-size:13.5px !important;letter-spacing:-0.012em !important;color:var(--text-muted) !important;text-transform:none !important;}
.sidebar-nav .mode-card.active .mode-name,.sidebar-nav .mode-card:hover .mode-name{color:var(--text,var(--white)) !important;}
.sidebar-nav .mode-card.active .mode-name{font-weight:600 !important;}
.sidebar-nav .mode-tag{font-family:var(--font-body) !important;font-size:11px !important;letter-spacing:0 !important;text-transform:none !important;color:var(--text-faint,var(--text-dim)) !important;opacity:.85;}
.sidebar-nav .mode-card.active .mode-tag{color:var(--text-muted) !important;opacity:1;}
html[data-theme="light"] .sidebar-nav .mode-name{color:#5B5470 !important;}
html[data-theme="light"] .sidebar-nav .mode-card.active .mode-name,html[data-theme="light"] .sidebar-nav .mode-card:hover .mode-name{color:#1A1035 !important;}
/* naglowek sekcji = naglowek narzedzia CF */
.section-header.mode-header{align-items:flex-start;gap:16px;margin-bottom:28px;padding-bottom:22px;border-bottom:1px solid var(--border,rgba(255,255,255,0.09));}
.section-header.mode-header .mode-header-icon{width:52px;height:52px;border-radius:14px;background:rgba(151,125,255,0.12);border:1px solid rgba(151,125,255,0.3);box-shadow:0 0 24px -6px rgba(124,61,255,0.5);color:var(--purple);}
.section-header.mode-header .section-num-badge{margin-bottom:6px;}
.section-header.mode-header .section-title{font-family:var(--font-display);font-size:26px;font-weight:800;letter-spacing:-0.02em;margin:0 0 4px;}
.section-header.mode-header .section-desc{color:var(--text-muted);font-size:14px;line-height:1.55;max-width:560px;margin:0;}
/* pytania jako lista */
.hint-q{margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:5px;}
.hint-q li{position:relative;padding-left:16px;line-height:1.5;font-size:12px;color:var(--text);}
.hint-q li::before{content:'?';position:absolute;left:0;top:0;font-family:var(--font-mono);font-weight:600;color:var(--purple);}
/* Podpowiedzi jako pigulki - jedna linia zamiast sciany; tresc rozwija sie w karcie. */
.hint-pyt{display:inline-block;vertical-align:middle;margin:2px 0;}
.hint-pyt[open]{display:block;margin:6px 0 2px;}
.hint-pyt summary,.dna-pk summary{list-style:none;cursor:pointer;user-select:none;display:inline-flex;align-items:center;gap:6px;padding:3px 11px;border:1px solid var(--purple-border,rgba(151,125,255,0.3));border-radius:999px;background:var(--purple-soft,rgba(151,125,255,0.08));font-size:11px;font-weight:600;color:var(--purple);transition:background .2s,border-color .2s;}
.hint-pyt summary:hover,.dna-pk summary:hover{background:rgba(151,125,255,0.16);}
.hint-pyt summary::-webkit-details-marker{display:none;}
.hint-pyt summary::before{content:'';width:0;height:0;border-left:5px solid currentColor;border-top:4px solid transparent;border-bottom:4px solid transparent;transition:transform .2s;}
.hint-pyt[open] summary::before{transform:rotate(90deg);}
.hint-pyt[open] ul.hint-q{margin-top:8px;padding:10px 12px;border-radius:10px;background:var(--surface2,rgba(255,255,255,0.03));border:1px solid var(--border2,rgba(255,255,255,0.08));}
.dna-pk{display:inline-block;vertical-align:middle;margin:2px 0;}
.dna-pk[open]{display:block;margin:6px 0 8px;}
.dna-intro{font-size:13px;padding:10px 14px;}
@media(max-width:900px){.sidebar-nav .mode-num,.sidebar-nav .mode-tag,.mode-stan{display:none;}}

/* ═══ RUNDA 2: komponenty Biblii w jezyku Content Forge (fiolet zamiast rozu/zlota, pigulki, karty) ═══ */
.field-textarea{overflow-x:hidden !important;overflow-wrap:anywhere;white-space:pre-wrap;}
.field-textarea::-webkit-scrollbar:horizontal{height:0;display:none;}
.field-input,.field-textarea,.field-select{border-radius:12px !important;font-weight:400 !important;}
.field-input:focus,.field-textarea:focus,.field-select:focus{border-color:var(--purple) !important;background:rgba(151,125,255,0.05) !important;box-shadow:0 0 0 3px rgba(151,125,255,0.15) !important;}
html[data-theme="light"] .field-input:focus,html[data-theme="light"] .field-textarea:focus{background:#fff !important;}
.field-input::placeholder,.field-textarea::placeholder{font-style:normal !important;color:var(--text-faint,var(--text-dim)) !important;opacity:.8;}
.template-preview-wrap{border:1px solid rgba(151,125,255,0.28) !important;background:rgba(151,125,255,0.06) !important;border-radius:16px !important;}
html[data-theme="light"] .template-preview-wrap{background:rgba(124,61,255,0.05) !important;border-color:rgba(124,61,255,0.2) !important;}
.template-preview-label{color:var(--purple) !important;font-family:var(--font-mono) !important;font-weight:500 !important;letter-spacing:.12em !important;}
.tpl-slot{color:var(--purple) !important;font-style:normal !important;}
.tpl-slot.filled{color:var(--text,var(--white)) !important;}
.info-box,.info-box.gold,.info-box.pink,.info-box.green,.info-box.purple{background:var(--surface2,rgba(255,255,255,0.03)) !important;border:1px solid var(--border2,rgba(255,255,255,0.1)) !important;border-left:2px solid var(--purple) !important;color:var(--text-muted) !important;border-radius:12px !important;}
.locked-overlay{background:var(--surface2,rgba(255,255,255,0.03)) !important;border:1px dashed var(--border2,rgba(255,255,255,0.12)) !important;border-radius:16px !important;}
.locked-overlay::before{display:none !important;}
.locked-icon{color:var(--text-muted);opacity:.7 !important;}
.locked-title{color:var(--text,var(--white)) !important;}
.locked-desc{color:var(--text-muted) !important;}
.btn-unlock{border:1px solid rgba(151,125,255,0.45) !important;background:rgba(151,125,255,0.10) !important;color:var(--purple) !important;border-radius:999px !important;font-family:var(--font-body) !important;font-weight:600 !important;box-shadow:none !important;}
.btn-unlock:hover{background:rgba(151,125,255,0.2) !important;border-color:var(--purple) !important;box-shadow:none !important;}
.unlock-confirm{background:var(--surface,#17112B) !important;border:1px solid var(--border2,rgba(255,255,255,0.12)) !important;border-radius:14px !important;color:var(--text,var(--white)) !important;max-width:520px;margin:16px auto 0 !important;}
html[data-theme="light"] .unlock-confirm{background:#fff !important;}
.btn-confirm-yes,.btn-close-section,.btn-export-all{background:var(--purple) !important;color:#fff !important;border:0 !important;border-radius:999px !important;box-shadow:0 4px 14px -6px rgba(124,61,255,0.6) !important;font-family:var(--font-body) !important;font-weight:600 !important;letter-spacing:0 !important;}
.btn-confirm-yes:hover,.btn-close-section:hover,.btn-export-all:hover{background:#8B5CFF !important;transform:none !important;box-shadow:0 6px 18px -6px rgba(124,61,255,0.7) !important;}
html[data-theme="light"] .btn-confirm-yes,html[data-theme="light"] .btn-close-section,html[data-theme="light"] .btn-export-all{background:#7C3DFF !important;}
.btn-export-all.copied{background:var(--green,#50E5A0) !important;color:#0F0A1E !important;}
.btn-confirm-no,.btn-reopen-section{border:1px solid var(--border2,rgba(255,255,255,0.14)) !important;background:transparent !important;color:var(--text-muted) !important;border-radius:999px !important;font-family:var(--font-body) !important;}
.btn-confirm-no:hover,.btn-reopen-section:hover{color:var(--text,var(--white)) !important;border-color:var(--purple) !important;}
.bpb-theme-toggle{width:32px !important;height:32px !important;border-radius:999px !important;border:1px solid var(--border2,rgba(255,255,255,0.14)) !important;background:var(--surface2,rgba(255,255,255,0.04)) !important;color:var(--text-muted) !important;box-shadow:none !important;position:static !important;}
html[data-theme="light"] .bpb-theme-toggle{background:rgba(255,255,255,0.5) !important;border-color:rgba(0,0,0,0.1) !important;color:#5B5470 !important;box-shadow:none !important;}
.bpb-theme-toggle:hover{border-color:var(--purple) !important;color:var(--text,var(--white)) !important;}
.filar-block{background:var(--surface2,rgba(255,255,255,0.03)) !important;border:1px solid var(--border2,rgba(255,255,255,0.1)) !important;border-radius:16px !important;}
html[data-theme="light"] .filar-block{background:#fff !important;border-color:rgba(26,16,48,.1) !important;}
.filar-block::before{display:none !important;}
.filar-num{color:var(--purple) !important;font-family:var(--font-mono) !important;font-size:11px !important;letter-spacing:.1em !important;}
.s8-chip-group-label,.fields-divider-label,.pain-drill-label,.iteration-label{color:var(--text-muted) !important;font-family:var(--font-mono) !important;font-weight:500 !important;letter-spacing:.1em !important;text-transform:uppercase;font-size:10.5px !important;}
.section-num-badge span{color:var(--purple) !important;font-family:var(--font-mono) !important;font-weight:500 !important;letter-spacing:.12em !important;}
.s8-chip.active,.styl-opt.selected{background:rgba(151,125,255,0.14) !important;border-color:var(--purple) !important;color:var(--text,var(--white)) !important;}
.styl-opt.dominant,.s8-chip.dominant{background:var(--purple) !important;border-color:var(--purple) !important;color:#fff !important;}
.sidebar-head .topbar-identity{padding:10px 10px 6px !important;border-top:1px solid var(--border2,rgba(255,255,255,0.08)) !important;margin-top:6px;}
.sidebar-head .topbar-name{color:var(--text,var(--white)) !important;font-family:var(--font-mono) !important;font-size:10.5px !important;letter-spacing:.12em !important;}
.sidebar-head .topbar-niche{color:var(--text-muted) !important;font-size:11px !important;}
html[data-theme="light"] .sidebar-head .topbar-name{color:#1A1035 !important;}
.closed-stamp{color:var(--green) !important;}
.section-actions{border-top:1px solid var(--border2,rgba(255,255,255,0.08));padding-top:16px;}
.save-indicator{font-family:var(--font-mono) !important;font-size:10.5px !important;color:var(--text-muted) !important;}
.fg-box,.imp-box{background:rgba(151,125,255,0.08) !important;border-color:rgba(151,125,255,0.28) !important;}
html[data-theme="light"] .fg-box,html[data-theme="light"] .imp-box{background:rgba(124,61,255,0.06) !important;border-color:rgba(124,61,255,0.2) !important;}

/* ═══ RUNDA 3: awatar i filary ═══ */
.avatar-type-card{background:var(--surface2,rgba(255,255,255,0.03)) !important;border:1px solid var(--border2,rgba(255,255,255,0.1)) !important;border-radius:14px !important;padding:16px 12px !important;gap:6px !important;}
html[data-theme="light"] .avatar-type-card{background:#fff !important;border-color:rgba(26,16,48,.1) !important;}
.avatar-type-card:hover{border-color:var(--purple) !important;background:rgba(151,125,255,0.06) !important;}
.avatar-type-card .atc-emoji{color:var(--text-muted);}
.avatar-type-card .atc-name{font-family:var(--font-body) !important;font-size:13.5px !important;font-weight:600 !important;letter-spacing:-0.01em !important;text-transform:none !important;color:var(--text,var(--white)) !important;}
.avatar-type-card .atc-desc{font-size:11.5px !important;opacity:1 !important;color:var(--text-muted) !important;}
.avatar-type-card.selected-f,.avatar-type-card.selected-m,.avatar-type-card.selected-u{border-color:var(--purple) !important;background:rgba(151,125,255,0.12) !important;box-shadow:inset 0 0 0 1px var(--purple);}
html[data-theme="light"] .avatar-type-card.selected-f,html[data-theme="light"] .avatar-type-card.selected-m,html[data-theme="light"] .avatar-type-card.selected-u{background:rgba(124,61,255,0.07) !important;}
.avatar-type-card.selected-f .atc-name,.avatar-type-card.selected-m .atc-name,.avatar-type-card.selected-u .atc-name{color:var(--text,var(--white)) !important;}
.avatar-type-card.selected-f .atc-emoji,.avatar-type-card.selected-m .atc-emoji,.avatar-type-card.selected-u .atc-emoji{color:var(--purple);}
.avatar-card,.pain-drill-box{background:var(--surface2,rgba(255,255,255,0.03)) !important;border:1px solid var(--border2,rgba(255,255,255,0.1)) !important;border-radius:16px !important;}
html[data-theme="light"] .avatar-card,html[data-theme="light"] .pain-drill-box{background:#fff !important;border-color:rgba(26,16,48,.1) !important;}
/* procent filaru: czytelne pole, bez spinnera */
.filar-pct-wrap{display:inline-flex;align-items:center;gap:4px;}
.filar-pct-input{width:58px !important;height:30px;padding:2px 8px !important;border-radius:8px !important;font-family:var(--font-mono) !important;font-size:12.5px !important;font-weight:600 !important;text-align:center;background:var(--surface,rgba(255,255,255,0.05)) !important;border:1px solid var(--border2,rgba(255,255,255,0.14)) !important;color:var(--text,var(--white)) !important;-moz-appearance:textfield;appearance:textfield;}
.filar-pct-input::-webkit-outer-spin-button,.filar-pct-input::-webkit-inner-spin-button{-webkit-appearance:none;margin:0;}
html[data-theme="light"] .filar-pct-input{background:#fff !important;border-color:rgba(26,16,48,.16) !important;color:#1A1035 !important;}
/* stempel zamknietej sekcji bez pustej kropki */
.stamp-data:not(:empty)::before{content:' · ';}
.filar-poscig{margin-top:12px;font-size:12.5px;line-height:1.5;color:var(--purple,#977DFF);padding:9px 12px;border-radius:10px;background:rgba(151,125,255,.07);border:1px dashed rgba(151,125,255,.3);}
.filar-poscig b{font-weight:600;}
html[data-theme="light"] .filar-poscig{background:rgba(124,61,255,.05);border-color:rgba(124,61,255,.25);color:#6b2fe0;}
.filar-block{transition:border-color .2s ease;}
.filar-block:hover{border-color:rgba(151,125,255,.4) !important;}
.filar-block .field-group .field-input:not(.filar-pct-input){font-weight:600;font-size:14.5px;}
.filar-typ-mini{margin:0 0 12px;}

.ps-grupa{font-family:var(--font-mono,'JetBrains Mono',monospace);font-size:9.5px;letter-spacing:.1em;text-transform:uppercase;color:var(--text-faint,var(--text-dim,#8A84A0));padding:8px 12px 4px;opacity:.8;}

.tryb-karty-lista{grid-template-columns:1fr;max-width:520px;margin:0 auto;text-align:left;}

#slotImie .field-input{font-family:var(--font-body) !important;font-size:13.5px !important;letter-spacing:0 !important;text-transform:none !important;color:var(--text,var(--white)) !important;width:100% !important;border-bottom:1px solid var(--border2,rgba(255,255,255,0.09)) !important;}
.sidebar-pola{opacity:.75;margin-top:2px;font-size:10px !important;}

.sidebar-cf-gora{text-decoration:none;margin:0 0 6px;}
.sidebar-cf-gora .mode-name{color:var(--text,var(--white)) !important;font-weight:600 !important;}


/* ── TELEFON: panel boczny jako poziomy pasek ──────────────────────────────
   Stoi na samym koncu arkusza celowo. Regula wyzej w pliku ustawia .sidebar na
   kolumne z `padding` i `border-right` na !important, wiec cokolwiek napisane
   wczesniej i tak by przegralo - niezaleznie od media query, bo te nie dodaja
   wagi selektorowi.

   Co bylo nie tak: panel zwezal sie do 52 px szynki z numerami sekcji. Powstal,
   zanim doszly karty przejscia miedzy narzedziami (Content Forge, Biblia, Profil),
   wiec ich nie obejmowal - lamaly sie po jednym slowie na linie. Z Biblii na
   telefonie nie bylo czym wrocic do narzedzi. Zgloszone 06.09.
   Karta "Content Forge" stoi teraz pierwsza w pasku, czyli tam, gdzie sie jej szuka. */
@media (max-width: 860px) {
  .app{flex-direction:column;}
  .sidebar{
    width:100%;flex-direction:row;align-items:center;
    gap:8px;padding:8px 10px !important;
    border-right:0 !important;
    border-bottom:1px solid var(--border,rgba(255,255,255,0.09));
    overflow-x:auto;overflow-y:hidden;
    -webkit-overflow-scrolling:touch;
    scroll-snap-type:x proximity;
    scrollbar-width:none;
  }
  .sidebar::-webkit-scrollbar{display:none;}
  .sidebar-head,.sidebar > .sidebar-section{display:none;}
  /* max-width jest tu konieczne dla KAZDEGO kafelka, nie tylko dla kart przejscia.
     .mode-card jest pisany pod kolumne i w rzedzie rozpycha sie do szerokosci
     swojej tresci - siedem sekcji bez tego ograniczenia dawalo pasek na 6873 px,
     czyli przewijanie w pustke, dokladnie tak jak w Content Forge. */
  .sidebar > .mode-card,.sidebar-nav .sec-nav-item{
    flex:0 0 auto;scroll-snap-align:start;
    max-width:190px;margin:0;padding:8px 12px;
  }
  .sidebar-nav{display:flex;flex-direction:row;gap:6px;flex:0 0 auto;}
  /* Nazwa w jednej linii - przy przewijaniu palcem liczy sie etykieta, nie opis. */
  .mode-card .mode-tag{display:none;}
  .mode-card .mode-name{white-space:nowrap;font-size:12.5px;}
}

/* Siatki, ktore nie mialy reguly na telefon. Przy 360 px - najczestszej
   szerokosci Androida - dwie kolumny daja po 157 px na kolumne, a trzy po 100:
   etykiety i pola lamia sie wtedy po jednym slowie i wygladaja jak krzywe.
   Na telefonie ustawiaja sie w jednej kolumnie. */
@media (max-width: 700px) {
  .filar-blocks,.avatar-type-grid,.pain-drill-grid{grid-template-columns:1fr !important;}
}

/* Ponizej 700 px panel przestaje byc paskiem, a staje sie karta wysuwana od
   dolu - otwiera ja przycisk "Sekcje" w dolnym pasku. Powod ten sam, co
   w Content Forge: z 2209 px listy widac bylo 390, czyli 82% siedzialo za
   slepym przewijaniem w bok. W pionie miesci sie pelna nazwa sekcji. */
@media (max-width: 700px) {
  .sidebar{
    position:fixed;left:0;right:0;bottom:0;top:auto;
    width:100%;max-height:72vh;
    flex-direction:column;align-items:stretch;gap:4px;
    padding:14px 12px calc(96px + env(safe-area-inset-bottom,0px)) !important;
    overflow-x:hidden;overflow-y:auto;
    /* Kolor kryjacy, nie var(--surface) - ta zmienna w ciemnym motywie to
       rgba(255,255,255,0.05), wiec karta byla przezroczysta i nieczytelna. */
    background:var(--bg-card-solid,#1a1035) !important;
    -webkit-backdrop-filter:blur(24px) saturate(180%);backdrop-filter:blur(24px) saturate(180%);
    border:0 !important;border-top:1px solid var(--border) !important;
    border-radius:18px 18px 0 0;
    box-shadow:0 -24px 48px -20px rgba(0,0,0,0.65);
    transform:translateY(102%);transition:transform .28s var(--ease-out);
    z-index:59;
  }
  html[data-theme="light"] .sidebar,
  [data-theme="light"] .sidebar{background:#fff !important;}
  body.chrome-narzedzia .sidebar{transform:translateY(0);}
  .sidebar > .mode-card,.sidebar-nav .sec-nav-item{max-width:none;width:100%;}
  .sidebar-nav{flex-direction:column;gap:4px;width:100%;}
  .sidebar > .sidebar-section{display:block;}
  .mode-card .mode-name{white-space:normal;}
  .mode-card .mode-tag{display:block;}
}

</style>
</head>
<body>
<!-- Ekran ladowania - ten sam mechanizm i ta sama maskotka co w Content Forge.
     Wczesniej Biblia przez pierwsza sekunde pokazywala puste pola, wiec przy
     wolniejszym laczu wygladalo to, jakby dane zniknely. -->

<div class="tryb-brama" id="trybBrama" style="display:none;">
  <div class="tryb-brama-box">
    <div class="fg-eyebrow">Zanim zaczniesz</div>
    <h2 class="tryb-brama-t">Co budujesz na tym profilu?</h2>
    <p class="tryb-brama-p">Od tego zależą podpowiedzi w każdej sekcji i to, jak AI będzie pisać. Zmienisz to potem jednym kliknięciem w górnym pasku.</p>
    <div class="tryb-karty">
      <button type="button" class="tryb-karta" onclick="trybUstaw('marka', true); trybBramaZamknij();">
        <span class="tryb-karta-t">Markę osobistą eksperta</span>
        <span class="tryb-karta-d">Sprzedajesz własną wiedzę, program, konsultacje. Twój odbiorca to konkretna osoba z własnym problemem.</span>
        <span class="tryb-karta-w">dietetyk · mentor · trener · konsultant</span>
      </button>
      <button type="button" class="tryb-karta" onclick="trybUstaw('agencja', true); trybBramaZamknij();">
        <span class="tryb-karta-t">Profil niszowej agencji</span>
        <span class="tryb-karta-d">Robisz coś za firmy z jednej branży. Twój odbiorca to właściciel takiej firmy - też człowiek, ze swoim dniem i swoim bólem.</span>
        <span class="tryb-karta-w">kliniki · warsztaty · instalatorzy · salony</span>
      </button>
    </div>
  </div>
</div>
<div class="bpb-ladowanie" id="bpbLadowanie">
  <div class="loading-overlay">
    <div class="mochi-loader">
      <div class="mochi-glow"></div>
      <img src="/assets/logo.png" alt="" class="mochi-img">
    </div>
    <div class="loading-text" id="bpbLadowanieTekst">Otwieram Twoją Biblię...</div>
    <div class="loading-kroki" id="bpbLadowanieKroki"></div>
  </div>
</div>
<!-- Ta sama definicja co w Content Forge - gradient marki jako wypelnienie
     kreski w ikonach-wizytowkach. Ikony funkcyjne zostaja jednokolorowe. -->
<svg width="0" height="0" style="position:absolute;pointer-events:none" aria-hidden="true" focusable="false">
  <defs>
    <linearGradient id="cfKreska" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#FB8FC7"/>
      <stop offset="33%" stop-color="#FF6BAE"/>
      <stop offset="66%" stop-color="#C92AE0"/>
      <stop offset="100%" stop-color="#7C3DFF"/>
    </linearGradient>
  </defs>
</svg>

<!-- TOP BAR -->
<?php
$chromeObszar = 'biblia';
$chromeLewy = '<span class="topbar-sep"></span>
    <div class="topbar-tool">Biblia Personal Brandu</div>
    <span class="topbar-sep"></span>
    <div class="topbar-identity">
      <div class="topbar-name-wrap">
        <input class="topbar-name" id="topbarName" type="text" placeholder="TWOJE IMIĘ" maxlength="28" oninput="onNameChange(this.value)" autocomplete="off">
      </div>
      <div class="topbar-niche" id="topbarNiche">Uzupełnij Niszę - Twoja oferta w jednym zdaniu pojawi się tutaj</div>
    </div>';
$chromeUkryte = '<input type="hidden" id="tryb" class="field-input" value="">'
              . '<input type="hidden" id="jezyk" class="field-input" value="">'
              . '<input type="hidden" id="jezyk_region" class="field-input" value="">';
$chromeExtra = '<button class="btn-export-all" id="btnExportAll" onclick="exportAll()">
      <svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg> Eksportuj do AI
    </button>';
include dirname(__FILE__) . '/../app-chrome/topbar.php';
?>

<!-- APP -->
<div class="app">

  <!-- SIDEBAR -->
  <nav class="sidebar">
    <div class="sidebar-head">
      <div class="sidebar-section">Biblia Personal Brandu</div>
      <div class="overall-progress-bar">
        <div class="overall-progress-fill" id="overallBar"></div>
      </div>
      <div class="sidebar-progress-text" id="overallText">0 z 7 sekcji domkniętych</div>
      <div class="sidebar-progress-text sidebar-pola" id="overallPola"></div>
    </div>

    <div class="sidebar-section is-inline">Tryby pracy</div>
    <a class="mode-card sidebar-cf-gora" href="/content-forge/">
      <div class="mode-icon" aria-hidden="true"><svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg></div>
      <div class="mode-info">
        <div class="mode-name">Content Forge</div>
        <div class="mode-tag">Dashboard, hooki, posty i plan</div>
      </div>
    </a>
    <div class="mode-card active sidebar-cf-gora" role="button" tabindex="0">
      <div class="mode-icon" aria-hidden="true"><svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div>
      <div class="mode-info">
        <div class="mode-name">Biblia Personal Brandu</div>
        <div class="mode-tag">Kim jesteś i do kogo mówisz</div>
      </div>
    </div>
    <a class="mode-card sidebar-cf-gora" href="/content-forge/?start=profil">
      <div class="mode-icon" aria-hidden="true"><svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg></div>
      <div class="mode-info">
        <div class="mode-name">Profil</div>
        <div class="mode-tag">Audyt konta pod ofertę</div>
      </div>
    </a>
    <div class="sidebar-nav" id="sidebarNav">
      <!-- JS renders nav items -->
    </div>

    <div class="sidebar-brand">
      <div class="sidebar-stan" id="bpbStanZapisu">Zmiany zapisują się same</div>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <main class="main-content" id="mainContent">

    <!-- ═══════════════════════════════════════════
         SEKCJA 01 - NISZA
    ═══════════════════════════════════════════ -->
    <div class="section-panel state-active visible" id="panel-s1" data-id="s1">
<?php if ($bpbKartyIA): ?>
    <!-- Import kart pracy IA: renderowany tylko dla kursantow Inkubatora -->
    <div class="ki-box" id="kiBox">
      <div class="ki-top">
        <div class="ki-tekst">
          <div class="ki-tytul">Masz karty pracy w Inkubatorze Agencji</div>
          <div class="ki-opis">Zaciągnę z nich to, co masz rozpisane w niszy, ofercie, awatarze i mechanizmie - żeby nie przepisywać tego drugi raz. Pola już wypełnione zostają nietknięte: pokażę je osobno, a decyzja o podmianie należy do Ciebie.</div>
        </div>
        <button type="button" class="btn-confirm-yes ki-mini" id="kiBtn" onclick="kiZaciagnij()" style="padding:8px 18px;font-size:12.5px;">Zaciągnij z kart pracy</button>
      </div>
      <div class="ki-msg" id="kiMsg" style="display:none;"></div>
      <div class="ki-lista" id="kiLista"></div>
    </div>
<?php endif; ?>

      <div class="section-header">
        <div class="section-header-left">
          <div class="section-num-badge">
            <span>01 / NISZA</span>
          </div>
          <h2 class="section-title" data-m="Kto, z jakim bólem, i co za to dostaje" data-a="Jedna branża, jeden palący ból, jedna usługa"></h2>
          <p class="section-desc">Jedna nisza, jedna usługa, zero rozpraszania. To fundament wszystkiego, co tworzysz.</p>
        </div>
      </div>

      <div class="section-content">
        <div class="closed-stamp">
          <span>✓</span>
          <span class="closed-stamp-text">Sekcja zamknięta<span class="stamp-data" id="stamp-s1"></span></span>
          <button type="button" class="stamp-edytuj" onclick="reopenSection('s1')" title="Odblokuj pola tej sekcji do edycji">Edytuj ponownie</button>
        </div>
        <div class="section-fields" id="fields-s1">
          <div class="field-group">
            <div class="field-label">Imię albo nazwa, pod którą tworzysz</div>
            <div class="field-hint">Tak AI będzie o Tobie mówić w treściach i w eksporcie Biblii.</div>
            <div id="slotImie"></div>
          </div>
          <div class="field-group" style="margin-top:12px;">
            <div class="field-label">Piszę o sobie w formie</div>
            <div class="field-hint">Tak AI odmienia Twoje „zrobiłam / zrobiłem" w każdej treści. Podpowiadamy po imieniu - zmienisz jednym kliknięciem.</div>
            <div class="s8-chips" id="formaChips">
              <button type="button" class="s8-chip" data-val="zenska" onclick="formaUstaw('zenska', true)">żeńskiej - „zrobiłam"</button>
              <button type="button" class="s8-chip" data-val="meska" onclick="formaUstaw('meska', true)">męskiej - „zrobiłem"</button>
              <button type="button" class="s8-chip" data-val="neutralna" onclick="formaUstaw('neutralna', true)">uniwersalnej - marka, „zrobiliśmy"</button>
            </div>
            <input class="field-input" type="hidden" id="forma">
          </div>
          <div class="dna-intro" data-m="Jedna nisza, jedna usługa. Nie „kobiety 35+”, tylko konkretna osoba z problemem, który boli na tyle, że szuka pomocy i za nią płaci. Z tej sekcji AI wie, DO KOGO pisze i CO obiecuje." data-a="Jedna branża, jeden palący ból, jedna usługa. Nie „małe firmy”, tylko właściciel konkretnego typu firmy z problemem, który kosztuje go pieniądze albo czas. Z tej sekcji AI wie, DO KOGO pisze i CO obiecuje."></div>

          <div class="field-group">
            <div class="field-label" data-m="Mikronisza: kto + palący ból" data-a="Mikronisza: branża + palący ból"></div>
            <div class="field-hint" data-m="<b>Pytania:</b> Kto dokładnie - nie grupa, tylko osoba w konkretnej sytuacji? Jaki problem nie daje spać? Czy to „morfina” (musi rozwiązać), czy „witamina” (miło mieć)? Kto podpisuje przelew? Zawężaj, aż zacznie przerażać - bezpieczna nisza jest wciąż za szeroka." data-a="<b>Pytania:</b> Jaka branża? Jaki segment w niej (wielkość, miasto, sprzęt, sezon)? Co go boli tak, że traci pieniądze albo czas - morfina, nie witamina? Kto podpisuje przelew? Zawężaj, aż zacznie przerażać - bezpieczna nisza jest wciąż za szeroka."></div>
            <textarea class="field-textarea" id="s1_odbiorcy" rows="3" data-phm="np. Kobiety 40+ z insulinoopornością, które trzeci raz wracają do wagi sprzed diety i mają dość „jedz mniej, ruszaj się więcej”" data-pha="np. Warsztaty samochodowe 2-5 osób, w których właściciel sam odbiera telefon spod auta i traci klientów, bo nie odebrał"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">Dowód, że w tej niszy są pieniądze</div>
            <div class="field-hint" data-m="<b>Pytania:</b> Kto reklamuje się do tych osób od ponad 90 dni (Biblioteka Reklam)? Jakie słowa bólu padają w grupach i opiniach? Za co już płacą (programy, badania, aplikacje)? Czy tych osób przybywa?" data-a="<b>Pytania:</b> Ile firm z tej branży reklamuje się od ponad 90 dni (Biblioteka Reklam)? Jakie słowa bólu padają w grupach branżowych i opiniach klientów? Czy mają płatne narzędzia (CRM, program, reklamę)? Czy branża rośnie i da się ją namierzyć reklamą?"></div>
            <textarea class="field-textarea" id="s1_dowod" rows="2" data-phm="np. 12 programów o IO w reklamach od pół roku, w grupach „znowu przytyłam po diecie”, kupują suplementy, badania, aplikacje" data-pha="np. 30+ warsztatów w Bibliotece Reklam od 3 miesięcy, w grupach „telefon mnie dobija”, płacą za program warsztatowy i reklamę w Google"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label" data-m="Jedna usługa i wynik - w liczbie i czasie" data-a="Jedna usługa i wynik dla jego firmy - w liczbie i czasie"></div>
            <div class="field-hint" data-m="Sprzedajesz wynik, nie czynność. <b>Pytania:</b> Co konkretnie dostaje (program, opieka, konsultacje)? Po czym pozna, że zadziałało? Kiedy? Filtr: daje kasę albo czas?" data-a="Sprzedajesz wynik dla firmy, nie technologię ani „prowadzenie”. <b>Pytania:</b> Co robisz ZA niego? Co zmieni się w jego dniu i w kasie? Kiedy to zobaczy? Filtr: daje kasę albo czas?"></div>
            <textarea class="field-textarea" id="s1_transformacja" rows="2" data-phm="np. 12-tygodniowa opieka - glukoza na czczo w normie i minus 6 kg bez głodówek" data-pha="np. Asystent AI, który odbiera, odpowiada i umawia - 60 umówionych terminów w pierwszym miesiącu bez udziału właściciela"></textarea>
          </div>

          <div class="fields-divider">
            <div class="fields-divider-line"></div>
            <div class="fields-divider-label">Oferta w jednym zdaniu</div>
            <div class="fields-divider-line"></div>
          </div>

          <div class="template-preview-wrap">
            <div class="template-preview-label">Podgląd na żywo · wpisuj poniżej</div>
            <div class="template-preview-text">
              Pomagam <span class="tpl-slot" id="tpl_kto">[KOMU]</span>
              <span class="tpl-slot" id="tpl_co">[OSIĄGNĄĆ WYNIK]</span>
              dzięki <span class="tpl-slot" id="tpl_dzieki">[USŁUGA]</span>
            </div>
            <div class="tpl-inputs">
              <div class="field-group">
                <div class="field-label">KOMU</div>
                <input class="field-input" id="s1_kto" type="text" data-phm="kobietom 40+ z insulinoopornością, które trzeci raz wracają do wagi sprzed diety" data-pha="firmom fotowoltaicznym, które kupują zimne leady od pośredników" oninput="updateNiszaTemplate()">
              </div>
              <div class="field-group">
                <div class="field-label">OSIĄGNĄĆ WYNIK / ROZWIĄZAĆ PROBLEM</div>
                <input class="field-input" id="s1_co" type="text" data-phm="wrócić do normy glukozy i schudnąć 6 kg bez głodówek w 12 tygodni" data-pha="mieć własny, stały dopływ klientów - 20 wycen miesięcznie" oninput="updateNiszaTemplate()">
              </div>
              <div class="field-group">
                <div class="field-label">DZIĘKI (USŁUGA)</div>
                <input class="field-input" id="s1_dzieki" type="text" data-phm="12-tygodniowej opiece 1:1" data-pha="kampaniom na Facebooku i Instagramie" oninput="updateNiszaTemplate()">
              </div>
            </div>
            <div class="field-hint" style="margin-top:12px;"><b>Trzy wersje, jedna wybrana.</b> Każda inaczej rozkłada akcent - raz na bólu, raz na wyniku, raz na unikatowości. Pisz szybko, nie szlifuj. Potem test na głos i wybór - wybrana wersja trafia do AI, do bio i otwiera każdą rozmowę.</div>
            <div class="iteration-blocks" style="margin-top:8px;">
              <div class="iteration-block"><div class="iteration-label">Wersja 1 · akcent na ból</div><textarea class="field-textarea" id="s1_iter1" rows="2" data-phm='np. „Pomagam kobietom 40+, które trzeci raz wracają do wagi sprzed diety, wyjść z insulinooporności dzięki 12-tygodniowej opiece”' data-pha='np. „Pomagam firmom fotowoltaicznym przestać kupować zimne leady od pośredników dzięki własnym kampaniom na Facebooku i Instagramie”'></textarea></div>
              <div class="iteration-block"><div class="iteration-label">Wersja 2 · akcent na wynik</div><textarea class="field-textarea" id="s1_iter2" rows="2" data-phm='np. „Pomagam kobietom 40+ z IO wrócić do normy glukozy i schudnąć 6 kg bez głodówek w 12 tygodni”' data-pha='np. „Pomagam klinikom medycyny estetycznej zapełnić grafik w martwym sezonie dzięki kampaniom Meta Ads”'></textarea></div>
              <div class="iteration-block final-version"><div class="iteration-label">Wersja wybrana · to czyta AI i to idzie do bio</div><textarea class="field-textarea" id="s1_iter3" rows="2" oninput="updateNiszaTemplate()" data-phm='np. „Pomagam kobietom 40+ z insulinoopornością wrócić do normy glukozy i schudnąć bez głodówek dzięki 12-tygodniowej opiece”' data-pha='np. „Pomagam biurom rachunkowym pozyskiwać firmy na stałą obsługę bez polecania się dzięki reklamom na FB i IG”'></textarea></div>
            </div>
            <div class="ofz-test">
              <div class="ofz-test-t">Test na głos - wybrana wersja przechodzi, gdy:</div>
              <label class="ofz-chk"><input type="checkbox" id="s1_test1" class="field-input" onchange="saveFields(true,'s1')"> ktoś z niszy mówi „to o mnie", nie „jak każdy"</label>
              <label class="ofz-chk"><input type="checkbox" id="s1_test2" class="field-input" onchange="saveFields(true,'s1')"> jest konkretny wynik (nie „pomagam się rozwijać")</label>
              <label class="ofz-chk"><input type="checkbox" id="s1_test3" class="field-input" onchange="saveFields(true,'s1')"> da się powiedzieć w 5 sekund, bez listy usług i żargonu</label>
            </div>
          </div>

          <div class="fields-divider">
            <div class="fields-divider-line"></div>
            <div class="fields-divider-label">Cztery elementy wsparcia - amunicja za zdaniem</div>
            <div class="fields-divider-line"></div>
          </div>
          <div class="field-hint" style="margin-bottom:12px;">Zdanie mówi komu i co. Te cztery rzeczy sprawiają, że ktoś w to uwierzy. Nie zdanie z PDF-a - amunicja do rozmowy i do treści.</div>
          <div class="field-group">
            <div class="field-label">1 · Obietnica - konkretny wynik z liczbą i czasem</div>
            <textarea class="field-textarea" id="s1_obietnica" rows="2" data-phm="np. Glukoza na czczo w normie i minus 6 kg w 12 tygodni - bez głodówek i bez liczenia kalorii" data-pha="np. 20 zapytań od właścicieli domów miesięcznie w 60 dni - własnych, nie kupionych od pośrednika"></textarea>
          </div>
          <div class="field-group">
            <div class="field-label">2 · Gwarancja / odwrócenie ryzyka</div>
            <div class="field-hint" data-m="Co bierzesz na siebie, żeby ta osoba nie ryzykowała? Warunki gwarancji to punkty aktywacji - to, co klient ma zrobić." data-a="Co bierzesz na siebie, żeby właściciel nie ryzykował? Na start np. zwrot wynagrodzenia, jeśli nie dowieziesz. Warunki = punkty aktywacji."></div>
            <textarea class="field-textarea" id="s1_gwarancja" rows="2" data-phm="np. Jeśli po 12 tygodniach badania się nie poprawią, pracujemy dalej bez dopłaty - pod warunkiem, że wysyłasz dziennik jedzenia co tydzień" data-pha="np. Jeśli w 60 dni nie będzie 20 zapytań, zwracam wynagrodzenie za obsługę - pod warunkiem, że oddzwaniacie w ciągu godziny"></textarea>
          </div>
          <div class="field-group">
            <div class="field-label">3 · Dowód - albo wstępna oferta, gdy dowodu jeszcze nie ma</div>
            <div class="field-hint">Historia klienta z liczbą. Nie masz jeszcze? Wstępna oferta: niższa cena albo pierwszy efekt w zamian za szczerą rekomendację - to też jest dowód, tylko w budowie.</div>
            <textarea class="field-textarea" id="s1_dowod_wynik" rows="2" data-phm="np. Kasia, 44 lata: po 12 tygodniach glukoza 92, minus 7 kg, pierwszy raz od lat bez wieczornego podjadania" data-pha="np. Pierwsza firma: 27 zapytań w drugim miesiącu, 6 podpisanych umów. Albo: pierwszym trzem firmom za pół ceny w zamian za liczby i rekomendację"></textarea>
          </div>
          <div class="field-group">
            <div class="field-label">4 · Unikatowość - dlaczego Ty, a nie ktokolwiek inny</div>
            <div class="field-hint">Nisza, podejście, doświadczenie. Podpowiedź: to, co wpiszesz niżej w „Skąd przychodzę", często jest tą odpowiedzią.</div>
            <textarea class="field-textarea" id="s1_unikat" rows="2" data-phm="np. Własne IO plus badania - jedzenie, które da się utrzymać z rodziną, nie z pudełkami" data-pha="np. Robię tylko fotowoltaikę - znam sezon, ceny i obiekcje właścicieli domów lepiej niż agencja „od wszystkiego”"></textarea>
          </div>

          <div class="field-group" style="margin-top:18px;">
            <div class="field-label">Skąd przychodzę</div>
            <div class="field-hint" data-m="Jedyny element, którego nikt nie skopiuje. <b>Pytania:</b> Sama przez to przeszłam? Poprzednia praca, własna wtopa, druga strona lady? Co wiem, czego nie wie ktoś, kto tylko przeczytał książki?" data-a="Jedyny element, którego nikt nie skopiuje. <b>Pytania:</b> Poprzednia praca w tej branży? Rodzina, znajomy, własna firma? Widziałam ten dzień od środka - skąd? Co wiem o tej branży, czego nie wie zwykły marketer?"></div>
            <textarea class="field-textarea" id="s1_skad" rows="2" data-phm="np. Własne IO - dwa lata błądzenia po dietach, zanim ktoś kazał zbadać insulinę" data-pha="np. 6 lat w warsztacie taty - nieodebrany telefon to nie teoria, to własne soboty"></textarea>
          </div>
          <input type="hidden" id="s1_problem" class="field-input">
          <input type="hidden" id="s1_bez" class="field-input">
        </div>

        <div class="section-actions">
          <button class="btn-close-section" onclick="closeSection('s1')"><svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Zamknij sekcję</button>
          <button class="btn-reopen-section" onclick="reopenSection('s1')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 10h10a5 5 0 010 10h-1M3 10l4-4M3 10l4 4"/></svg> Edytuj ponownie</button>
          <span class="save-indicator" id="saved-s1">Zapisano</span>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════
         SEKCJA 02 - DNA I BACKSTORY
    ═══════════════════════════════════════════ -->
    <div class="section-panel state-locked" id="panel-s2" data-id="s2">
      <div class="section-header">
        <div class="section-header-left">
          <div class="section-num-badge">
            <span>02 / DNA I BACKSTORY</span>
          </div>
          <h2 class="section-title">Twoja historia</h2>
          <p class="section-desc">Wersja „sprzed" jest tak samo ważna jak „teraz" - Twój klient jest dziś dokładnie tam, gdzie Ty na starcie. Z tej sekcji AI buduje posty i rolki z historią, dlatego liczy się konkret: moment, koszt, kroki, wynik.</p>
        </div>
      </div>
      <div class="section-content" id="content-s2">
        <div class="locked-overlay" id="locked-s2">
          <div class="locked-icon"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
          <div class="locked-title">Sekcja zablokowana</div>
          <div class="locked-desc">Tu opisujesz swoją historię i to, co Cię tu przywiodło. Otwórz, kiedy masz gotową niszę - bez niej backstory nie ma do czego prowadzić.</div>
          <button class="btn-unlock" onclick="showUnlockConfirm('s2')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 6h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg> Odblokuj sekcję</button>
          <div class="unlock-confirm" id="uc-s2">
            <div>Otworzyć sekcję <strong>DNA i Backstory Authority</strong>?</div>
            <div class="unlock-confirm-btns">
              <button class="btn-confirm-yes" onclick="activateSection('s2')">Tak, zaczynam ✓</button>
              <button class="btn-confirm-no" onclick="hideUnlockConfirm('s2')">Jeszcze nie</button>
            </div>
          </div>
        </div>
        <div class="section-fields" id="fields-s2" style="display:none;">
          <div class="closed-stamp">
            <span>✓</span>
            <span class="closed-stamp-text">Sekcja zamknięta<span class="stamp-data" id="stamp-s2"></span></span>
          <button type="button" class="stamp-edytuj" onclick="reopenSection('s2')" title="Odblokuj pola tej sekcji do edycji">Edytuj ponownie</button>
          </div>
          <div class="dna-intro">Osiem klocków, jeden prawdziwy moment. Każde pole ma pytania i przykład pod Twój tryb. Pisz prosto, jak do znajomej osoby.</div>

          <div class="field-group">
            <div class="field-label">01 · Scena startowa + kotwica czasu</div>
            <div class="field-hint">Nie okres, tylko JEDEN moment, który da się zobaczyć: rok albo wiek, pora dnia, miejsce, co masz w rękach. <b>Pytania:</b> Który dzień pamiętasz do dziś? Gdzie siedzisz, co robisz, kto jest obok? Co widać na ekranie albo na stole?</div>
            <details class="dna-pk"><summary>Pokaż przykład</summary>
              <div class="dna-pk-w marka"><span class="dna-pk-t">Marka osobista</span>2023, wtorek, 23:40. Siedzę nad projektem dla klientki, która zapłaciła 800 zł, a to jest czwarta poprawka, o którą nie prosiła. Kubek z zimną kawą, telefon na cicho, żeby nie widzieć wiadomości „a kiedy będzie?".</div>
              <div class="dna-pk-w agencja"><span class="dna-pk-t">Profil agencji - odbiorca: klient z niszy</span>Sobota, 9:15, warsztat taty. Telefon dzwoni ósmy raz od otwarcia, tata leży pod autem i krzyczy „odbierz!". Pytanie w słuchawce to samo co siedem poprzednich: „czy dziś dacie radę wymienić klocki?". Odkładam kawę i odbieram za niego.</div>
            </details>
            <textarea class="field-textarea" id="s2_przed" data-phm="np. 2023, wtorek, 23:40. Siedzę nad czwartą poprawką dla klientki za 800 zł. Kubek z zimną kawą, telefon na cicho..." data-pha="np. Sobota, 9:15, warsztat taty. Ósmy telefon od otwarcia, tata pod autem krzyczy „odbierz!”..." rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">02 · Ból i jego koszt</div>
            <div class="field-hint">Co było nie tak i ile Cię to kosztowało - w pieniądzach, godzinach, relacjach, zdrowiu. Najniższy punkt, nie jedna wpadka. <b>Pytania:</b> Co robisz w kółko, choć nie działa? Ile wychodzi na godzinę, gdy policzyć uczciwie? Co odkładasz „na potem" od roku? Kto to widzi i co mówi?</div>
            <details class="dna-pk"><summary>Pokaż przykład</summary>
              <div class="dna-pk-w marka"><span class="dna-pk-t">Marka osobista</span>Biorę każde zlecenie, bo boję się, że następnego nie będzie. Po policzeniu na najgorszym kliencie wychodzi 19 zł za godzinę - mniej niż na etacie, z którego uciekałam. Trzy wieczory w tygodniu bez dziecka, dwa lata bez urlopu.</div>
              <div class="dna-pk-w agencja"><span class="dna-pk-t">Profil agencji - odbiorca: klient z niszy</span>Właściciel warsztatu traci dziennie 2-3 godziny na telefony z tym samym pytaniem, a co trzeci klient, który nie dodzwoni się za pierwszym razem, jedzie do konkurencji. Policzone z tatą na kartce: około 4 000 zł miesięcznie, które wyjeżdżają z podjazdu, bo nikt nie odebrał.</div>
            </details>
            <textarea class="field-textarea" id="s2_bol" data-phm="np. Biorę każde zlecenie ze strachu. Na najgorszym kliencie wychodzi 19 zł za godzinę. Dwa lata bez urlopu..." data-pha="np. Właściciel traci 2-3 godziny dziennie na telefony, co trzeci klient jedzie do konkurencji - ok. 4 000 zł miesięcznie..." rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">03 · Co czujesz - i czego nie mówisz na głos</div>
            <div class="field-hint">Fakty ma każdy, uczucia łączą. Konkretna emocja zamiast ogólnika (nie „źle", tylko „wstyd", „zazdrość", „samotność") i sprzeczność: na zewnątrz X, w środku Y. <b>Pytania:</b> Co pokazujesz ludziom, a co jest naprawdę? Czego się boisz, że ktoś zauważy? Które zdanie od bliskiej osoby zabolało najbardziej?</div>
            <details class="dna-pk"><summary>Pokaż przykład</summary>
              <div class="dna-pk-w marka"><span class="dna-pk-t">Marka osobista</span>Na zewnątrz „ogarnięta freelancerka, która pracuje z kawiarni". W środku wstyd, że po trzech latach zarabiam mniej niż koleżanka na etacie, i strach, że sama dobra robota nigdy nie wystarczy.</div>
              <div class="dna-pk-w agencja"><span class="dna-pk-t">Profil agencji - odbiorca: klient z niszy</span>Na zewnątrz „pomagam tacie w weekendy". W środku złość, że facet, który zna każdy silnik na pamięć, jest zakładnikiem telefonu - i wstyd, że znam narzędzia, które to załatwiają, a przez pół roku nie ruszyłam palcem, bo „to tylko warsztat".</div>
            </details>
            <textarea class="field-textarea" id="s2_emocje" data-phm="np. Na zewnątrz ogarnięta, w środku wstyd, że po trzech latach zarabiam mniej niż na etacie..." data-pha="np. Na zewnątrz „pomagam tacie”, w środku złość, że facet, który zna każdy silnik, jest zakładnikiem telefonu..." rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">04 · Prawdziwy temat - o czym ta historia jest naprawdę</div>
            <div class="field-hint">Zadaj sobie trzy razy „dlaczego?" do bólu z pola 02. Pierwsza odpowiedź jest bezpieczna, druga prawdziwa, trzecia surowa - i o niej jest historia. Jedno zdanie, wzór: „To nie historia o X - to historia o Y". <b>Pytania:</b> Dlaczego tak było? A dlaczego to? A pod spodem - dlaczego?</div>
            <details class="dna-pk"><summary>Pokaż przykład</summary>
              <div class="dna-pk-w marka"><span class="dna-pk-t">Marka osobista</span>Dlaczego biorę każde zlecenie? Bo boję się, że nie będzie następnego. Dlaczego? Bo nie wierzę, że ktoś zapłaci więcej. Dlaczego? Bo w głębi nie wierzę, że moja praca jest tyle warta. → To nie historia o cenniku - to historia o wierze we własną wartość.</div>
              <div class="dna-pk-w agencja"><span class="dna-pk-t">Profil agencji - odbiorca: klient z niszy</span>Dlaczego warsztat traci klientów? Bo nikt nie odbiera. Dlaczego? Bo właściciel jest jedyną osobą, która wie, co odpowiedzieć. Dlaczego? Bo cała wiedza o firmie siedzi w jednej głowie i firma staje, gdy ta głowa jest pod autem. → To nie historia o telefonach - to historia o firmie, która nie może istnieć bez właściciela.</div>
            </details>
            <textarea class="field-textarea" id="s2_temat" data-phm="np. To nie historia o cenniku - to historia o wierze we własną wartość." data-pha="np. To nie historia o telefonach - to historia o firmie, która nie może istnieć bez właściciela." rows="2"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">05 · Punkt zwrotny</div>
            <div class="field-hint">Dokładny moment, decyzja albo jedno zdanie, po którym historia się obraca. Najlepiej z datą albo dniem tygodnia - to otwiera w historii nową ciekawość („aż w końcu..."). <b>Pytania:</b> Kiedy powiedziało się „dość"? Co się wydarzyło dzień wcześniej? Kto powiedział zdanie, które zostało w głowie?</div>
            <details class="dna-pk"><summary>Pokaż przykład</summary>
              <div class="dna-pk-w marka"><span class="dna-pk-t">Marka osobista</span>Wtorek. Zamiast wysłać piątą poprawkę, otwieram kalkulator i liczę stawkę godzinową przy najgorszym kliencie. Wychodzi 19 zł. Zamykam laptop i piszę do klientki, że kończymy współpracę.</div>
              <div class="dna-pk-w agencja"><span class="dna-pk-t">Profil agencji - odbiorca: klient z niszy</span>Niedziela wieczór. Spisuję z tatą 12 pytań, które słyszy codziennie. Do środy buduję na AI asystenta, który odpowiada na nie na WhatsAppie i umawia termin. W czwartek tata pierwszy raz od lat zjada obiad bez telefonu w ręce. W piątek dzwoni kolega z warsztatu obok: „a mi byś to zrobiła?".</div>
            </details>
            <textarea class="field-textarea" id="s2_przelom" data-phm="np. Wtorek. Zamiast piątej poprawki liczę stawkę godzinową: 19 zł. Zamykam laptop i kończę współpracę." data-pha="np. Niedziela. Spisuję z tatą 12 pytań, które słyszy codziennie. Do środy buduję asystenta na AI..." rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">06 · Proces - co konkretnie się wydarzyło po zwrocie (3-5 kroków)</div>
            <div class="field-hint">To jedyna część historii, którą masz tylko Ty - problem i wynik ma każdy. Kroki tak konkretne, że obca osoba mogłaby je skopiować. Zakaz: „pracowałam ciężej", „wszystko się zmieniło". <b>Pytania:</b> Co zmieniło się w pierwszym tygodniu? Jaka zasada, której trzymasz się do dziś? Co odrzucasz od tamtej pory? Ile to trwało?</div>
            <details class="dna-pk"><summary>Pokaż przykład</summary>
              <div class="dna-pk-w marka"><span class="dna-pk-t">Marka osobista</span>1) Spisuję trzy warunki brzegowe współpracy i wysyłam je przed wyceną. 2) Godziny kontaktu wpisuję do umowy. 3) Zamiast stawki wysyłam trzy zdania o problemie klienta i co się zmieni, gdy go rozwiążemy. 4) Przez 90 dni każdą wycenę mnożę razy dwa i patrzę, kto zostaje. Zostaje 6 z 10.</div>
              <div class="dna-pk-w agencja"><span class="dna-pk-t">Profil agencji - odbiorca: klient z niszy</span>1) Przez 30 dni rozmawiam z 15 właścicielami warsztatów i spisuję ich pytania od klientów - wychodzi ta sama dwunastka. 2) Buduję jedno rozwiązanie z AI: asystent odbiera, odpowiada, umawia i pisze do właściciela tylko wtedy, gdy nie wie. 3) Pierwsze trzy warsztaty dostają je za liczby: ile telefonów odebrał, ile terminów umówił. 4) Z liczb powstaje oferta miesięczna. 5) Każdy nowy warsztat ma to samo wdrożenie w 5 dni, bo pytania się nie zmieniają.</div>
            </details>
            <textarea class="field-textarea" id="s2_proces" data-phm="np. 1) Trzy warunki brzegowe przed wyceną. 2) Godziny kontaktu w umowie. 3) Zamiast stawki - trzy zdania o problemie klienta. 4) 90 dni każdej wyceny razy dwa." data-pha="np. 1) 30 dni rozmów z 15 właścicielami. 2) Jedno rozwiązanie, nie dziesięć. 3) Pierwsze trzy warsztaty za liczby. 4) Oferta miesięczna. 5) Wdrożenie w 5 dni." rows="4"></textarea>
            <div class="dna-mech">
              <div class="field-label">Jak to dziś nazywasz - Twój mechanizm</div>
              <div class="field-hint">Kroki z procesu, nazwane, to Twoja metoda i Twój produkt. Ta sama nazwa pojawia się w Ofercie (sekcja 06) - wpisujesz raz, widać w obu miejscach. Jeśli jeszcze nie ma nazwy, zostaw puste - AI będzie mówić o „metodzie", dopóki jej nie nazwiesz.</div>
              <input class="field-input" id="s2_mechanizm" type="text" data-phm="np. Metoda Trzech Talerzy · System Wolnego Wtorku · Plan Bez Liczenia" data-pha="np. Recepcja bez recepcjonisty · System Jednej Niszy · Pełny Grafik w 5 Dni" oninput="dnaSyncMechanizm('s2')">
            </div>
          </div>

          <div class="field-group">
            <div class="field-label">07 · Wynik + lekcja</div>
            <div class="field-hint">Wynik ma domknąć ból z pola 02 - ta sama miara, po drugiej stronie. Nie musi być milion: pierwsza odmowa, pierwsza podniesiona stawka, pierwszy klient bez negocjacji to pełnoprawne transformacje. Może być wgląd zamiast liczby. Potem lekcja - jedno zdanie, co to nauczyło, powiązane z krokami z procesu. <b>Pytania:</b> Co jest dziś inaczej niż w scenie z pola 01? Jaka liczba się zmieniła? Co wiesz teraz, czego nie wiedziało się wtedy?</div>
            <details class="dna-pk"><summary>Pokaż przykład</summary>
              <div class="dna-pk-w marka"><span class="dna-pk-t">Marka osobista</span>Pierwszy klient po zmianie nie negocjował ani złotówki. Rok później te same 3 wieczory w tygodniu to 4 klientów zamiast 11 i trzy razy wyższy przychód. Lekcja: cena idzie za problemem, który rozwiązujesz, nie za stażem.</div>
              <div class="dna-pk-w agencja"><span class="dna-pk-t">Profil agencji - odbiorca: klient z niszy</span>U taty asystent odebrał w pierwszym miesiącu 340 telefonów i umówił 61 terminów - bez niego. Dziś 6 warsztatów ma to samo, a żaden właściciel nie odbiera telefonu spod auta. Lekcja: warsztat nie traci klientów przez brak roboty, tylko przez brak odpowiedzi - i to da się naprawić raz.</div>
            </details>
            <textarea class="field-textarea" id="s2_wyniki" data-phm="np. Pierwszy klient nie negocjował. Rok później 4 klientów zamiast 11 i trzy razy wyższy przychód. Lekcja: cena idzie za problemem, nie za stażem." data-pha="np. 340 telefonów i 61 terminów w miesiąc bez taty. Dziś 6 warsztatów. Lekcja: warsztat nie traci klientów przez brak roboty, tylko przez brak odpowiedzi." rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">08 · Misja i przekonanie „kiedyś / teraz"</div>
            <div class="field-hint">Dwie linie: „Kiedyś myślałam, że… Teraz wiem, że…" - stare przekonanie to dokładnie to, w co dziś wierzy Twój odbiorca, dlatego z tą historią nie da się kłócić. I misja w jednym zdaniu: po co to robisz, poza pieniędzmi. <b>Pytania:</b> W co wierzyło się na starcie, a dziś śmieszy? Komu chcesz oszczędzić swojej drogi?</div>
            <details class="dna-pk"><summary>Pokaż przykład</summary>
              <div class="dna-pk-w marka"><span class="dna-pk-t">Marka osobista</span>Kiedyś: wystarczy być dobrą w tym, co robię. Teraz: umiejętność bez sprzedaży to hobby. Misja: pomagam specjalistkom przestać być hobbystkami i zarabiać na tym, co już umieją.</div>
              <div class="dna-pk-w agencja"><span class="dna-pk-t">Profil agencji - odbiorca: klient z niszy</span>Kiedyś: dobry warsztat obroni się sam, klienci przyjdą. Teraz: klient przychodzi do tego, kto odpowie pierwszy. Misja: żaden właściciel warsztatu nie powinien wybierać między naprawą a telefonem.</div>
            </details>
            <textarea class="field-textarea" id="s2_perspektywa" data-phm="np. Kiedyś: wystarczy być dobrą. Teraz: umiejętność bez sprzedaży to hobby." data-pha="np. Kiedyś: dobry warsztat obroni się sam. Teraz: klient idzie do tego, kto odpowie pierwszy." rows="2"></textarea>
            <input class="field-input" id="s2_misja" type="text" data-phm="Misja: np. Pomagam specjalistom przestać robić hobby z tego, co już umieją." data-pha="Misja: np. Żaden właściciel warsztatu nie powinien wybierać między naprawą a telefonem." style="margin-top:8px;">
          </div>
        </div>
        <div class="section-actions" id="actions-s2" style="display:none;">
          <button class="btn-close-section" onclick="closeSection('s2')"><svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Zamknij sekcję</button>
          <button class="btn-reopen-section" onclick="reopenSection('s2')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 10h10a5 5 0 010 10h-1M3 10l4-4M3 10l4 4"/></svg> Edytuj ponownie</button>
          <span class="save-indicator" id="saved-s2">Zapisano</span>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════
         SEKCJA 03 - FILARY CONTENTU
    ═══════════════════════════════════════════ -->
    <div class="section-panel state-locked" id="panel-s3" data-id="s3">
      <div class="section-header">
        <div class="section-header-left">
          <div class="section-num-badge">
            <span>07 / FILARY CONTENTU</span>
          </div>
          <h2 class="section-title">O czym mówisz</h2>
          <p class="section-desc">Ostatnia sekcja - synteza. Filary wynikają z niszy, bólów awatara, Twojej wiarygodności i oferty, do której content ma prowadzić. Generator poniżej składa je pod Twój cel z całej Biblii.</p>
        </div>
      </div>
      <div class="section-content" id="content-s3">
        <div class="locked-overlay" id="locked-s3">
          <div class="locked-icon"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
          <div class="locked-title">Sekcja zablokowana</div>
          <div class="locked-desc">Filary to synteza całej Biblii: od czterech do sześciu obszarów, wokół których krąży cały Twój content. Otwórz na końcu - kiedy masz awatara i ofertę, bo z nich filary wynikają.</div>
          <button class="btn-unlock" onclick="showUnlockConfirm('s3')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 6h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg> Odblokuj sekcję</button>
          <div class="unlock-confirm" id="uc-s3">
            <div>Otworzyć sekcję <strong>Filarach Contentu</strong>?</div>
            <div class="unlock-confirm-btns">
              <button class="btn-confirm-yes" onclick="activateSection('s3')">Tak, zaczynam ✓</button>
              <button class="btn-confirm-no" onclick="hideUnlockConfirm('s3')">Jeszcze nie</button>
            </div>
          </div>
        </div>
        <div class="section-fields" id="fields-s3" style="display:none;">
          <div class="fg-box" id="fgBox">
            <div class="fg-head">
              <div class="fg-tekst">
                <div class="fg-eyebrow">Generator filarów pod cel</div>
                <div class="fg-title" id="fgTytul">Zaproponuję filary z wagami pod Twój cel</div>
                <div class="fg-desc" id="fgOpis">Czytam Twój mechanizm, całą Biblię i cel na ten cykl z Content Forge. Filary stają na Twoim mechanizmie - jeden go rozpisuje, w każdym innym mechanizm jest pościgiem historii. Tematy to momenty z życia, nie hasła, a konto ma czerpać historie z co najmniej trzech obszarów życia: relacje, tożsamość, energia, zarobki. Nic nie zapisuje się samo, dopóki nie klikniesz „Wstaw".</div>
              </div>
              <button type="button" class="btn-unlock fg-btn" id="fgBtn" onclick="fgZaproponuj()"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg> <span id="fgBtnTekst">Zaproponuj filary</span></button>
            </div>
            <div class="fg-ladowanie" id="fgLadowanie" style="display:none;" aria-live="polite">
              <div class="fg-etapy" id="fgEtapy"></div>
              <div class="fg-lad-dol"><div class="fg-lad-tekst" id="fgLadTekst"></div><div class="fg-lad-czas" id="fgLadCzas"></div></div>
              <div class="fg-lad-pasek"><i></i></div>
            </div>
            <div class="fg-pokrycie" id="fgPokrycie"></div>
            <div id="fgWynik"></div>
          </div>
          <div class="closed-stamp">
            <span>✓</span>
            <span class="closed-stamp-text">Sekcja zamknięta<span class="stamp-data" id="stamp-s3"></span></span>
          <button type="button" class="stamp-edytuj" onclick="reopenSection('s3')" title="Odblokuj pola tej sekcji do edycji">Edytuj ponownie</button>
          </div>
          <div class="filar-blocks" id="filar-blocks-s3">
            <div class="filar-block">
              <div class="filar-num">FILAR 1 <span class="filar-pct-wrap">· <input class="filar-pct-input field-input" id="s3_f1_pct" type="number" min="1" max="100" placeholder="60" oninput="saveFields(true,'s3')"> %</span></div>
              <div class="field-group">
                <div class="field-label">Nazwa filaru</div>
                <input class="field-input" id="s3_f1_nazwa" type="text" data-phm="np. Prawda o insulinooporności" data-pha="np. Prawda o telefonach w warsztacie" oninput="saveFields(true,'s3')">
              </div>
              <div class="field-group" style="margin-top:10px;">
                <div class="field-label">Tematy i obszary</div>
                <textarea class="field-textarea" id="s3_f1_tematy" data-phm="np. jak działa insulina, mity o „jedz mniej”, co czytać z badań, błędy pierwszych tygodni" data-pha="np. dlaczego klienci nie oddzwaniają, ile kosztuje nieodebrany telefon, co mówi klient zanim odjedzie do konkurencji" rows="3" oninput="saveFields(true,'s3')"></textarea>
                <input class="field-input" type="hidden" id="s3_f1_meta">
              </div>
            </div>
            <div class="filar-block">
              <div class="filar-num">FILAR 2 <span class="filar-pct-wrap">· <input class="filar-pct-input field-input" id="s3_f2_pct" type="number" min="1" max="100" placeholder="20" oninput="saveFields(true,'s3')"> %</span></div>
              <div class="field-group">
                <div class="field-label">Nazwa filaru</div>
                <input class="field-input" id="s3_f2_nazwa" type="text" data-phm="np. Historie podopiecznych" data-pha="np. Warsztaty po wdrożeniu - liczby" oninput="saveFields(true,'s3')">
              </div>
              <div class="field-group" style="margin-top:10px;">
                <div class="field-label">Tematy i obszary</div>
                <textarea class="field-textarea" id="s3_f2_tematy" data-phm="np. historie podopiecznych z liczbami, przed i po w badaniach, cytaty z wiadomości" data-pha="np. liczby po wdrożeniu, dzień właściciela przed i po, cytaty właścicieli" rows="3" oninput="saveFields(true,'s3')"></textarea>
                <input class="field-input" type="hidden" id="s3_f2_meta">
              </div>
            </div>
            <div class="filar-block">
              <div class="filar-num">FILAR 3 <span class="filar-pct-wrap">· <input class="filar-pct-input field-input" id="s3_f3_pct" type="number" min="1" max="100" placeholder="10" oninput="saveFields(true,'s3')"> %</span></div>
              <div class="field-group">
                <div class="field-label">Nazwa filaru</div>
                <input class="field-input" id="s3_f3_nazwa" type="text" data-phm="np. Moja droga z IO" data-pha="np. Skąd znam ten warsztat" oninput="saveFields(true,'s3')">
              </div>
              <div class="field-group" style="margin-top:10px;">
                <div class="field-label">Tematy i obszary</div>
                <textarea class="field-textarea" id="s3_f3_tematy" data-phm="np. moja droga z IO, dlaczego robię to inaczej, w co nie wierzę" data-pha="np. skąd znam ten warsztat, co widziałam od środka, w co nie wierzę w tej branży" rows="3" oninput="saveFields(true,'s3')"></textarea>
                <input class="field-input" type="hidden" id="s3_f3_meta">
              </div>
            </div>
            <div class="filar-block">
              <div class="filar-num">FILAR 4 <span class="filar-pct-wrap">· <input class="filar-pct-input field-input" id="s3_f4_pct" type="number" min="1" max="100" placeholder="6" oninput="saveFields(true,'s3')"> %</span></div>
              <div class="field-group">
                <div class="field-label">Nazwa filaru</div>
                <input class="field-input" id="s3_f4_nazwa" type="text" data-phm="np. Kuchnia i talerz - dzień z życia" data-pha="np. Kulisy wdrożeń" oninput="saveFields(true,'s3')">
              </div>
              <div class="field-group" style="margin-top:10px;">
                <div class="field-label">Tematy i obszary</div>
                <textarea class="field-textarea" id="s3_f4_tematy" data-phm="np. mój talerz, zakupy, tydzień bez liczenia, dzień z życia" data-pha="np. kulisy wdrożenia, ekran asystenta w akcji, wizyty w warsztatach" rows="3" oninput="saveFields(true,'s3')"></textarea>
                <input class="field-input" type="hidden" id="s3_f4_meta">
              </div>
            </div>
            <div class="filar-block">
              <div class="filar-num">FILAR 5 <span class="filar-pct-wrap">· <input class="filar-pct-input field-input" id="s3_f5_pct" type="number" min="1" max="100" placeholder="4" oninput="saveFields(true,'s3')"> %</span></div>
              <div class="field-group">
                <div class="field-label">Nazwa filaru</div>
                <input class="field-input" id="s3_f5_nazwa" type="text" data-phm="np. Jak wygląda 12 tygodni ze mną" data-pha="np. Jak wygląda wdrożenie w 5 dni" oninput="saveFields(true,'s3')">
              </div>
              <div class="field-group" style="margin-top:10px;">
                <div class="field-label">Tematy i obszary</div>
                <textarea class="field-textarea" id="s3_f5_tematy" data-phm="np. jak wygląda 12 tygodni, dla kogo to nie jest, pytania przed zapisem" data-pha="np. jak wygląda wdrożenie w 5 dni, dla kogo to nie jest, co dostaje właściciel" rows="3" oninput="saveFields(true,'s3')"></textarea>
                <input class="field-input" type="hidden" id="s3_f5_meta">
              </div>
            </div>
            <div class="filar-block filar-optional" id="filar-block-6">
              <div class="filar-num">FILAR 6 <span class="filar-pct-wrap">· <input class="filar-pct-input field-input" id="s3_f6_pct" type="number" min="1" max="100" placeholder="%" oninput="saveFields(true,'s3')"> %</span></div>
              <div class="field-group">
                <div class="field-label">Nazwa filaru</div>
                <input class="field-input" id="s3_f6_nazwa" type="text" data-phm="np. Pytania od Was" data-pha="np. Pytania właścicieli" oninput="saveFields(true,'s3')">
              </div>
              <div class="field-group" style="margin-top:10px;">
                <div class="field-label">Tematy i obszary</div>
                <textarea class="field-textarea" id="s3_f6_tematy" data-phm="np. odpowiedzi na pytania z DM, tematy od podopiecznych, wspólne wyzwania" data-pha="np. pytania właścicieli z rozmów, tematy z grup branżowych, gość z niszy" rows="3" oninput="saveFields(true,'s3')"></textarea>
                <input class="field-input" type="hidden" id="s3_f6_meta">
              </div>
            </div>
            <div class="filar-block filar-optional" id="filar-block-7">
              <div class="filar-num">FILAR 7 <span class="filar-pct-wrap">· <input class="filar-pct-input field-input" id="s3_f7_pct" type="number" min="1" max="100" placeholder="%" oninput="saveFields(true,'s3')"> %</span></div>
              <div class="field-group">
                <div class="field-label">Nazwa filaru</div>
                <input class="field-input" id="s3_f7_nazwa" type="text" data-phm="np. Mity, które krążą w sieci" data-pha="np. Nowe narzędzia, które warsztat może użyć jutro" oninput="saveFields(true,'s3')">
              </div>
              <div class="field-group" style="margin-top:10px;">
                <div class="field-label">Tematy i obszary</div>
                <textarea class="field-textarea" id="s3_f7_tematy" data-phm="np. nowe badania, mity z sieci, komentarz do trendów dietetycznych" data-pha="np. zmiany w branży, nowe narzędzia, komentarz do tego, co się dzieje u klientów" rows="3" oninput="saveFields(true,'s3')"></textarea>
                <input class="field-input" type="hidden" id="s3_f7_meta">
              </div>
            </div>
          </div>
          <div style="margin-top:10px; display:flex; gap:8px; flex-wrap:wrap;">
            <button class="filar-add-btn" id="btn-add-f6" onclick="addFilar(6)">＋ Dodaj filar 6</button>
            <button class="filar-add-btn" id="btn-add-f7" onclick="addFilar(7)" style="display:none;">＋ Dodaj filar 7</button>
          </div>

          <input type="hidden" id="s3_styl_nagrywania" class="field-input" style="display:none;">

          <div class="info-box purple bpb-nastepny" style="margin-top:18px;">
            <div><strong>Biblia domknięta? Następny krok to cel na najbliższy cykl.</strong> Wzrost, rozgrzanie, lista albo launch - ustawiasz go w Content Forge i zmieniasz co 30-90 dni, a każde narzędzie pisze pod niego.</div>
            <a class="btn-unlock" href="/content-forge/?cel=1" style="margin-top:10px;display:inline-flex;align-items:center;gap:8px;text-decoration:none;">Ustaw cel i cykl w Content Forge <span aria-hidden="true">&rarr;</span></a>
          </div>
        </div>
        <div class="section-actions" id="actions-s3" style="display:none;">
          <button class="btn-close-section" onclick="closeSection('s3')"><svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Zamknij sekcję</button>
          <button class="btn-reopen-section" onclick="reopenSection('s3')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 10h10a5 5 0 010 10h-1M3 10l4-4M3 10l4 4"/></svg> Edytuj ponownie</button>
          <span class="save-indicator" id="saved-s3">Zapisano</span>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════
         SEKCJA 04 - ZNAK ROZPOZNAWCZY
    ═══════════════════════════════════════════ -->
    <div class="section-panel state-locked" id="panel-s4" data-id="s4">
      <div class="section-header">
        <div class="section-header-left">
          <div class="section-num-badge">
            <span>03 / ZNAK ROZPOZNAWCZY</span>
          </div>
          <h2 class="section-title">Po czym Cię poznają</h2>
          <p class="section-desc">Ktoś, kto widzi Twój post bez czytania podpisu, ma wiedzieć, że to Ty. Kolory, estetyka, kadr i format - rzeczy, które powtarzasz, aż staną się Twoje.</p>
        </div>
      </div>
      <div class="section-content" id="content-s4">
        <div class="locked-overlay" id="locked-s4">
          <div class="locked-icon"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
          <div class="locked-title">Sekcja zablokowana</div>
          <div class="locked-desc">Znak rozpoznawczy to jedna rzecz, po której poznają Cię bez podpisu. Otwórz, kiedy wiesz już, o czym mówisz.</div>
          <button class="btn-unlock" onclick="showUnlockConfirm('s4')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 6h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg> Odblokuj sekcję</button>
          <div class="unlock-confirm" id="uc-s4">
            <div>Otworzyć sekcję <strong>Znak rozpoznawczy</strong>?</div>
            <div class="unlock-confirm-btns">
              <button class="btn-confirm-yes" onclick="activateSection('s4')">Tak, zaczynam ✓</button>
              <button class="btn-confirm-no" onclick="hideUnlockConfirm('s4')">Jeszcze nie</button>
            </div>
          </div>
        </div>
        <div class="section-fields" id="fields-s4" style="display:none;">
          <div class="closed-stamp">
            <span>✓</span>
            <span class="closed-stamp-text">Sekcja zamknięta<span class="stamp-data" id="stamp-s4"></span></span>
          <button type="button" class="stamp-edytuj" onclick="reopenSection('s4')" title="Odblokuj pola tej sekcji do edycji">Edytuj ponownie</button>
          </div>
          <div class="field-row">
            <div class="field-group">
              <div class="field-label">Paleta kolorów (2-4 kolory)</div>
              <div class="field-hint">Kliknij próbkę, żeby otworzyć koło kolorów, albo wpisz dokładny odcień hex. Możesz też wziąć gotową paletę i ją podmienić.</div>
              <div class="pal-box">
                <div class="pal-swatches" id="palSwatches"></div>
                <div class="pal-narzedzia">
                  <button type="button" class="pal-dodaj" id="palDodaj" onclick="palDodaj()">+ Dodaj kolor</button>
                  <label class="pal-grad"><input type="checkbox" id="s4_gradient_chk" onchange="palZmiana()"> Używam gradientu z tych kolorów</label>
                </div>
                <div class="pal-podglad" id="palPodglad"></div>
                <div class="pal-presety" id="palPresety"></div>
              </div>
              <input class="field-input pal-zapis" id="s4_kolory" type="text" placeholder="np. #1B2A4A, #C9A84C, #F5F0E8" oninput="palZTekstu()">
              <input type="hidden" id="s4_gradient" class="field-input">
            </div>
            <div class="field-group">
              <div class="field-label">Twój znak firmowy</div>
              <div class="field-hint">Rzeczy, po których poznają Cię bez czytania podpisu. Nie musisz mieć wszystkich - wystarczą dwie, ale powtarzane w każdym nagraniu.</div>
              <div class="sig-lista">
                <div class="sig-pole"><div class="sig-label">Ubiór</div><input class="field-input" id="s4_sig_ubior" type="text" placeholder="np. zawsze czarny golf · koszula w kolorze marki · biały t-shirt i marynarka · ta sama bluza z kapturem" oninput="saveFields(true,'s4')"></div>
                <div class="sig-pole"><div class="sig-label">Dodatki i biżuteria</div><input class="field-input" id="s4_sig_dodatki" type="text" placeholder="np. okulary w grubej oprawie · kolczyki-koła · czapka z daszkiem · zegarek na prawej ręce · apaszka" oninput="saveFields(true,'s4')"></div>
                <div class="sig-pole"><div class="sig-label">Makijaż i fryzura</div><input class="field-input" id="s4_sig_wyglad" type="text" placeholder="np. czerwona szminka · warkocz na bok · ogolona głowa · broda · zawsze bez makijażu" oninput="saveFields(true,'s4')"></div>
                <div class="sig-pole"><div class="sig-label">Gest, mimika, ruch</div><input class="field-input" id="s4_sig_gest" type="text" placeholder="np. pstryknięcie palcami na start · uniesiona brew przy puencie · wchodzisz w kadr z boku · pijesz łyk kawy przed odpowiedzią" oninput="saveFields(true,'s4')"></div>
                <div class="sig-pole"><div class="sig-label">Dźwięk</div><input class="field-input" id="s4_sig_dzwiek" type="text" placeholder="np. ten sam utwór pod każdym reelsem · charakterystyczne „no dobra” na start · dzwonek roweru · cisza zamiast muzyki" oninput="saveFields(true,'s4')"></div>
                <div class="sig-pole"><div class="sig-label">Detal w grafikach i napisach</div><input class="field-input" id="s4_sig_grafika" type="text" placeholder="np. żółty marker pod kluczowym słowem · napisy zawsze u góry · pasek w kolorze marki · Twój symbol albo podpis w rogu" oninput="saveFields(true,'s4')"></div>
              </div>
              <input type="hidden" id="s4_signature" class="field-input">
            </div>
          </div>
          <div class="field-group">
            <div class="field-label">Styl wizualny</div>
            <div class="field-hint">Tylko estetyka - nastrój i klimat kadru, nie elementy (te masz wyżej). Światło i tło, minimalizm czy gęsto, zdjęcia czy grafiki, ile tekstu na ekranie, stocki czy własne materiały.</div>
            <textarea class="field-textarea" id="s4_styl" placeholder="np. Ciepłe, naturalne światło, jasne tła, minimalizm - dużo powietrza w kadrze, mało tekstu na ekranie, zero stocków, zdjęcia własne z telefonu bez filtrów." rows="3"></textarea>
          </div>
          <div class="field-group" style="margin-top:18px;">
            <div class="field-label">Powtarzalny element kadru</div>
            <div class="field-hint">To, co jest w każdym Twoim nagraniu i po czym poznają Cię bez podpisu. Może to być: stałe miejsce (ta sama ściana, biurko, kuchnia, samochód) · rekwizyt (kubek, notes, okulary, konkretna bluza) · sposób otwarcia (zawsze zaczynasz od pokazania ekranu, od spaceru, z kawą w ręku) · kadr (zawsze zbliżenie na twarz, zawsze szeroki plan z góry) · charakterystyczny gest albo ruch kamery. Wybierz jedną-dwie rzeczy i trzymaj się ich.</div>
            <textarea class="field-textarea" id="s4_kadr" placeholder="np. Nagrywam zawsze przy tym samym białym biurku z monsterą po lewej, w czarnej bluzie, z kubkiem w dłoni na start. Reelsy mówione - zbliżenie na twarz; b-roll - ujęcie zza ramienia na laptop." rows="3" oninput="saveFields(true,'s4')"></textarea>
          </div>
          <div class="field-group" style="margin-top:14px;">
            <div class="field-label">Styl nagrywania</div>
            <div class="field-hint">Twój dominujący format video - spójność stylu nagrań buduje rozpoznawalność.</div>
            <div class="styl-nagrywania-opts" id="s4_styl_opts">
              <button class="styl-opt" data-val="podcast" onclick="selectStyl('s4',this)"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M19 11a7 7 0 01-14 0m7 7v4m-4 0h8M12 3a3 3 0 013 3v5a3 3 0 11-6 0V6a3 3 0 013-3z"/></svg> Podcast</button>
              <button class="styl-opt" data-val="homeshots" onclick="selectStyl('s4',this)"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg> Ujęcia z domu</button>
              <button class="styl-opt" data-val="minivlog" onclick="selectStyl('s4',this)"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg> Mini-vlog</button>
              <button class="styl-opt" data-val="raw" onclick="selectStyl('s4',this)"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z"/></svg> Surowo, bez wygładzania</button>
            </div>
            <div class="styl-hint">Kliknij raz - zaznacz styl. Kliknij ponownie - oznacz jako dominujący ★. Kliknij trzeci raz - odznacz.</div>
            <input type="hidden" id="s4_styl_nagrywania" class="field-input" style="display:none;">
          </div>
          <div class="field-group">
            <div class="field-label">Czym NIE jesteś - 3 rzeczy których nie robisz</div>
            <div class="field-hint">To równie ważne. Co odróżnia Twój styl od innych w niszy?</div>
            <div style="display:flex;flex-direction:column;gap:8px;">
              <input class="field-input" id="s4_nie1" type="text" data-phm="np. Nie używam stockowych zdjęć uśmiechniętych osób przy laptopie" data-pha="np. Nie pokazuję ekranów z narzędziami AI - pokazuję warsztat i ludzi">
              <input class="field-input" id="s4_nie2" type="text" data-phm="np. Nie robię „motywacyjnych cytatów” bez treści" data-pha="np. Nie robię postów „5 sposobów na marketing” - mówię o rzemiośle klienta, nie o marketingu">
              <input class="field-input" id="s4_nie3" type="text" data-phm="np. Nie mieszam estetyk - jeden spójny styl na całym profilu" data-pha="np. Nie pokazuję ekranów narzędzi AI - pokazuję warsztat, ludzi i wynik">
            </div>
          </div>
        </div>
        <div class="section-actions" id="actions-s4" style="display:none;">
          <button class="btn-close-section" onclick="closeSection('s4')"><svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Zamknij sekcję</button>
          <button class="btn-reopen-section" onclick="reopenSection('s4')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 10h10a5 5 0 010 10h-1M3 10l4-4M3 10l4 4"/></svg> Edytuj ponownie</button>
          <span class="save-indicator" id="saved-s4">Zapisano</span>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════
         SEKCJA 05 - AVATAR KLIENTA
    ═══════════════════════════════════════════ -->
    <div class="section-panel state-locked" id="panel-s5" data-id="s5">
      <div class="section-header">
        <div class="section-header-left">
          <div class="section-num-badge">
            <span>04 / AVATAR KLIENTA</span>
          </div>
          <h2 class="section-title">Do kogo mówisz</h2>
          <p class="section-desc">Im bardziej szczegółowy avatar - tym trafniej AI pisze content i odpowiada na pytania w kontekście Twojego idealnego klienta.</p>
        </div>
      </div>
      <div class="section-content" id="content-s5">
        <div class="locked-overlay" id="locked-s5">
          <div class="locked-icon"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
          <div class="locked-title">Sekcja zablokowana</div>
          <div class="locked-desc">Jedna konkretna osoba, do której piszesz każdy post. Otwórz, kiedy masz filary - awatar decyduje, jakim językiem o nich mówisz.</div>
          <button class="btn-unlock" onclick="showUnlockConfirm('s5')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 6h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg> Odblokuj sekcję</button>
          <div class="unlock-confirm" id="uc-s5">
            <div>Otworzyć sekcję <strong>Avatarze Klienta</strong>?</div>
            <div class="unlock-confirm-btns">
              <button class="btn-confirm-yes" onclick="activateSection('s5')">Tak, zaczynam ✓</button>
              <button class="btn-confirm-no" onclick="hideUnlockConfirm('s5')">Jeszcze nie</button>
            </div>
          </div>
        </div>
        <div class="section-fields" id="fields-s5" style="display:none;">
          <div class="closed-stamp">
            <span>✓</span>
            <span class="closed-stamp-text">Sekcja zamknięta<span class="stamp-data" id="stamp-s5"></span></span>
          <button type="button" class="stamp-edytuj" onclick="reopenSection('s5')" title="Odblokuj pola tej sekcji do edycji">Edytuj ponownie</button>
          </div>
          <input type="hidden" id="s5_avatar_typ" class="field-input" value="">
          <div class="avatar-type-grid">
            <div class="avatar-type-card" id="atc-u" onclick="selectAvatarTyp('u')"><span class="atc-stan" id="atc-stan-u"></span>
              <span class="atc-emoji"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg></span>
              <span class="atc-name">Ogólny</span>
              <span class="atc-desc">Komunikujesz do wszystkich lub wolisz neutralne podejście</span>
            </div>
            <div class="avatar-type-card" id="atc-f" onclick="selectAvatarTyp('f')"><span class="atc-stan" id="atc-stan-f"></span>
              <span class="atc-emoji"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="8.5" r="5" stroke-width="2"/><path stroke-linecap="round" stroke-width="2" d="M12 13.5V22M8.5 18.5h7"/></svg></span>
              <span class="atc-name">Kobieta</span>
              <span class="atc-desc">Avatar kobiecy - imię żeńskie, komunikacja w rodzaju żeńskim</span>
            </div>
            <div class="avatar-type-card" id="atc-m" onclick="selectAvatarTyp('m')"><span class="atc-stan" id="atc-stan-m"></span>
              <span class="atc-emoji"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="10" cy="14" r="5.5" stroke-width="2"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l6.5-6.5M15 3.5h5.5V9"/></svg></span>
              <span class="atc-name">Mężczyzna</span>
              <span class="atc-desc">Avatar męski - imię męskie, komunikacja w rodzaju męskim</span>
            </div>
          </div>
          <div class="styl-hint" style="margin-bottom:12px; opacity:0.75;"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Możesz wypełnić do 3 avatarów - kliknij typ, wypełnij dane, przełącz na kolejny. Każdy avatar jest zapisywany osobno i trafia do Content Forge.
          </div>
          <div class="imp-box" id="impBox" ondragover="event.preventDefault();this.classList.add('drag')" ondragleave="this.classList.remove('drag')" ondrop="impUpusc(event)">
            <div class="imp-tekst">
              <div class="fg-eyebrow">Wczytaj awatara zamiast przepisywać</div>
              <div class="fg-title">Masz już opis awatara klienta w pliku? Wczytaj go do wybranego typu</div>
              <div class="fg-desc">Najpierw zaznacz typ awatara powyżej (Ogólny, Kobieta albo Mężczyzna) - plik trafi do niego. Potem kliknij poniżej albo przeciągnij plik .txt, .docx lub .pdf na ten kafelek. AI przepisze go na pola, a Ty poprawisz, co chcesz.</div>
            </div>
            <div class="imp-akcje">
              <button type="button" class="btn-unlock" onclick="document.getElementById('impPlik').click()"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0-12l-4 4m4-4l4 4"/></svg> Wybierz plik .txt / .docx / .pdf</button>
              <span class="imp-lub">albo przeciągnij go tutaj</span>
              <input type="file" id="impPlik" accept=".txt,.docx,.pdf" style="display:none" onchange="impZPliku(this)">
            </div>
            <div class="fg-ladowanie" id="impLad" style="display:none;"><span class="fg-lad-spin" aria-hidden="true"></span><div class="fg-lad-srodek"><div class="fg-lad-tekst" id="impLadTekst"></div><div class="fg-lad-kroki loading-kroki" id="impLadKroki"></div></div></div>
            <div id="impKomunikat"></div>
          </div>
          <div class="avatar-card" id="avatar-card-s5">
            <div class="field-row">
              <div class="field-group">
                <div class="field-label">Imię (fikcyjne)</div>
                <input class="field-input" id="s5_imie" type="text" placeholder="np. ...">
              </div>
              <div class="field-group">
                <div class="field-label">Wiek i sytuacja zawodowa</div>
                <input class="field-input" id="s5_wiek" type="text" placeholder="np. ...">
              </div>
            </div>
            <div class="field-group" style="margin-top:12px;">
              <div class="field-label">Główny ból / frustracja</div>
              <textarea class="field-textarea" id="s5_bol" placeholder="np. ..." rows="3"></textarea>
            </div>
            <div class="field-group">
              <div class="field-label">Marzenie / cel</div>
              <textarea class="field-textarea" id="s5_marzenie" placeholder="np. ..." rows="3"></textarea>
            </div>
            <div class="field-group">
              <div class="field-label">Co przeszkadza (blokada)</div>
              <textarea class="field-textarea" id="s5_blokada" placeholder="np. ..." rows="2"></textarea>
            </div>
            <div class="field-row">
              <div class="field-group">
                <div class="field-label">Gdzie spędza czas online</div>
                <input class="field-input" id="s5_online" type="text" placeholder="np. ...">
              </div>
              <div class="field-group">
                <div class="field-label">Co czyta / słucha / ogląda</div>
                <input class="field-input" id="s5_media" type="text" placeholder="np. ...">
              </div>
            </div>
          </div>
          <div class="pain-drill-box">
            <div class="pain-drill-header">
              <div class="pain-drill-title"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M21 21l-4.35-4.35M19 11a8 8 0 11-16 0 8 8 0 0116 0z"/></svg> Trzy poziomy bólu</div>
              <div style="display:flex;align-items:center;gap:10px;">
                <button class="btn-copy-drill" onclick="copyPainDrillBiblia()"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg> Kopiuj do AI</button>
                <span class="copy-fb-drill" id="painDrillFb">Skopiowano ✓</span>
              </div>
            </div>
            <div class="pain-drill-grid">
              <div class="pain-drill-level">
                <div class="pain-drill-label">Poziom 1 - Co mówi</div>
                <div class="field-hint" style="margin-bottom:4px;">Jak opisuje swój problem?</div>
                <textarea class="field-textarea" id="s5_pain_l1" placeholder="np. ..." rows="3" oninput="saveFields(true,'s5')"></textarea>
              </div>
              <div class="pain-drill-level">
                <div class="pain-drill-label">Poziom 2 - Co czuje</div>
                <div class="field-hint" style="margin-bottom:4px;">Emocje za słowami.</div>
                <textarea class="field-textarea" id="s5_pain_l2" placeholder="np. ..." rows="3" oninput="saveFields(true,'s5')"></textarea>
              </div>
              <div class="pain-drill-level">
                <div class="pain-drill-label">Poziom 3 - Czego nie powie</div>
                <div class="field-hint" style="margin-bottom:4px;">Głęboki lęk lub przekonanie.</div>
                <textarea class="field-textarea" id="s5_pain_l3" placeholder="np. ..." rows="3" oninput="saveFields(true,'s5')"></textarea>
              </div>
            </div>
          </div>
          <div class="field-group" style="margin-top:14px;">
            <div class="field-label">Język klienta - jego własne słowa</div>
            <div class="field-hint">Dosłowne zwroty i cytaty, jak mówi o problemie. To z nich powstają hooki, które brzmią jak jego myśli.</div>
            <textarea class="field-textarea" id="s5_jezyk" placeholder='np. „Znowu miesiąc bez nowego klienta, a robię wszystko jak trzeba”' rows="4" oninput="saveFields(true,'s5')"></textarea>
          </div>
          <div class="field-group">
            <div class="field-label">Złota zasada - co naprawdę kupuje</div>
            <div class="field-hint">Jedno-dwa zdania: co domyka jego decyzję, niezależnie od tego, co mówi na głos.</div>
            <textarea class="field-textarea" id="s5_zlota" placeholder="np. Kupuje spokój, że kalendarz zapełni się bez niego - nie „marketing”." rows="2" oninput="saveFields(true,'s5')"></textarea>
          </div>

        </div>
        <div class="section-actions" id="actions-s5" style="display:none;">
          <button class="btn-close-section" onclick="closeSection('s5')"><svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Zamknij sekcję</button>
          <button class="btn-reopen-section" onclick="reopenSection('s5')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 10h10a5 5 0 010 10h-1M3 10l4-4M3 10l4 4"/></svg> Edytuj ponownie</button>
          <span class="save-indicator" id="saved-s5">Zapisano</span>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════
         SEKCJA 07 - CERTAINTY STATEMENT
    ═══════════════════════════════════════════ -->
    <div class="section-panel state-locked" id="panel-s7" data-id="s7">
      <div class="section-header">
        <div class="section-header-left">
          <div class="section-num-badge">
            <span>05 / TWOJA WIARYGODNOŚĆ</span>
          </div>
          <h2 class="section-title">Twoja wiarygodność</h2>
          <p class="section-desc">Pozycjonujesz się jak ekspert od pierwszego dnia. Szkic zapisz od razu, wersję finalną dopisz po Niszy i Historii.</p>
        </div>
      </div>
      <div class="section-content" id="content-s7">
        <div class="locked-overlay" id="locked-s7">
          <div class="locked-icon"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
          <div class="locked-title">Sekcja zablokowana</div>
          <div class="locked-desc">Dwa albo trzy zdania, których masz absolutną pewność. Szkic zapisz od razu, doprecyzuj, gdy nisza będzie ostra.</div>
          <button class="btn-unlock" onclick="showUnlockConfirm('s7')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 6h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg> Odblokuj sekcję</button>
          <div class="unlock-confirm" id="uc-s7">
            <div>Otworzyć sekcję <strong>Twoja wiarygodność</strong>?</div>
            <div class="unlock-confirm-btns">
              <button class="btn-confirm-yes" onclick="activateSection('s7')">Tak, zaczynam ✓</button>
              <button class="btn-confirm-no" onclick="hideUnlockConfirm('s7')">Jeszcze nie</button>
            </div>
          </div>
        </div>
        <div class="section-fields" id="fields-s7" style="display:none;">
          <div class="closed-stamp">
            <span>✓</span>
            <span class="closed-stamp-text">Sekcja zamknięta<span class="stamp-data" id="stamp-s7"></span></span>
          <button type="button" class="stamp-edytuj" onclick="reopenSection('s7')" title="Odblokuj pola tej sekcji do edycji">Edytuj ponownie</button>
          </div>

          <div class="template-preview-wrap">
            <div class="template-preview-label">Twoje zdanie wiarygodności - podgląd na żywo</div>
            <div class="certainty-template-preview">
              Jestem <span class="tpl-slot" id="cs_kim">[KIM]</span> i pomagam
              <span class="tpl-slot" id="cs_komu">[KOMU]</span> osiągnąć
              <span class="tpl-slot" id="cs_co">[CO]</span>.
              Wiem to bo <span class="tpl-slot" id="cs_dowod">[DOWÓD]</span>.
            </div>
            <div class="tpl-inputs" style="flex-wrap:wrap;">
              <div class="field-group" style="min-width:150px;">
                <div class="field-label">KIM jestem</div>
                <input class="field-input" id="s7_kim" type="text" data-phm="np. osobą, która prowadzi ludzi z insulinoopornością" data-pha="np. osobą, która prowadzi agencję dla warsztatów samochodowych" oninput="updateCertaintyTemplate()">
              </div>
              <div class="field-group" style="min-width:150px;">
                <div class="field-label">KOMU pomagam</div>
                <input class="field-input" id="s7_komu" type="text" data-phm="np. kobietom 40+ z IO" data-pha="np. właścicielom warsztatów" oninput="updateCertaintyTemplate()">
              </div>
              <div class="field-group" style="min-width:150px;">
                <div class="field-label">CO osiągnąć</div>
                <input class="field-input" id="s7_co" type="text" data-phm="np. normę glukozy bez głodówek" data-pha="np. pełny grafik bez odbierania telefonu spod auta" oninput="updateCertaintyTemplate()">
              </div>
              <div class="field-group" style="min-width:200px;">
                <div class="field-label">DOWÓD (moja historia/wyniki)</div>
                <input class="field-input" id="s7_dowod" type="text" data-phm="np. to przeszło się na własnej skórze, ze wszystkimi ślepymi uliczkami" data-pha="np. ten dzień widać od środka - 6 lat w warsztacie taty" oninput="updateCertaintyTemplate()">
              </div>
            </div>
          </div>

          <div class="field-group" style="margin-top:18px;">
            <div class="field-label">Twoja najodważniejsza opinia o branży</div>
            <div class="field-hint">Jedna teza, której bronisz, nawet jeśli połowa internetu się nie zgodzi. Z niej powstają hooki, które dzielą - i zatrzymują.</div>
            <textarea class="field-textarea" id="s7_opinia" data-phm="np. Nie chudnie się od jedzenia mniej - chudnie się od wyrównanej insuliny. Dieta 1 200 kcal to najkrótsza droga do efektu jojo." data-pha="np. Warsztat nie traci klientów przez brak roboty, tylko przez nieodebrany telefon. Reklama bez odbierania to wyrzucanie pieniędzy." rows="3"></textarea>
          </div>
          <div class="field-group">
            <div class="field-label">Zdanie które opisuje Twój głos</div>
            <div class="field-hint">Jak opisać Twój styl komunikacji w 1-2 zdaniach? Czego słuchacz może się spodziewać?</div>
            <textarea class="field-textarea" id="s7_glos" data-phm="np. Mówię prosto i konkretnie, bez straszenia. Nie obiecuję cudów - pokazuję badania i to, co da się utrzymać." data-pha="np. Mówię jak ktoś z branży, nie jak marketer. Bez żargonu, bez obietnic „x10” - konkret z warsztatu i liczby właściciela." rows="3"></textarea>
          </div>
          <div class="info-box pink">
            <svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg> <strong>Certainty wszędzie:</strong> To zdanie obowiązuje w postach, bio, i komunikacji z klientami. Kiedy piszesz DM do potencjalnego klienta - to jest Twój głos.
          </div>
        </div>
        <div class="section-actions" id="actions-s7" style="display:none;">
          <button class="btn-close-section" onclick="closeSection('s7')"><svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Zamknij sekcję</button>
          <button class="btn-reopen-section" onclick="reopenSection('s7')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 10h10a5 5 0 010 10h-1M3 10l4-4M3 10l4 4"/></svg> Edytuj ponownie</button>
          <span class="save-indicator" id="saved-s7">Zapisano</span>
        </div>
      </div>
    </div>

    <!-- ═══════════════════════════════════════════
         SEKCJA 08 - OFERTA
    ═══════════════════════════════════════════ -->
    <div class="section-panel state-locked" id="panel-s8" data-id="s8">
      <div class="section-header">
        <div class="section-header-left">
          <div class="section-num-badge">
            <span>06 / OFERTA</span>
          </div>
          <h2 class="section-title">Twoja oferta</h2>
          <p class="section-desc">Co sprzedajesz, komu, i dlaczego właśnie to. Fundament skutecznej komunikacji sprzedażowej i treści nakierowanych na konwersję.</p>
        </div>
      </div>
      <div class="section-content" id="content-s8">
        <div class="locked-overlay" id="locked-s8">
          <div class="locked-icon"><svg class="pi-a" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg></div>
          <div class="locked-title">Sekcja zablokowana</div>
          <div class="locked-desc">Sekcję Oferty wypełniasz, gdy masz już niszę i wiesz, komu pomagasz. To most między Biblią a Twoją sprzedażą.</div>
          <button class="btn-unlock" onclick="showUnlockConfirm('s8')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 11V7a4 4 0 118 0m-4 8v2m-6 6h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z"/></svg> Odblokuj sekcję</button>
          <div class="unlock-confirm" id="uc-s8">
            <div>Czy masz już zdefiniowaną niszę i gotową (choćby wstępnie) ofertę?</div>
            <div class="unlock-confirm-btns">
              <button class="btn-confirm-yes" onclick="activateSection('s8')">Tak, zaczynam ✓</button>
              <button class="btn-confirm-no" onclick="hideUnlockConfirm('s8')">Jeszcze nie</button>
            </div>
          </div>
        </div>
        <div class="section-fields" id="fields-s8" style="display:none;">
          <div class="closed-stamp">
            <span>✓</span>
            <span class="closed-stamp-text">Sekcja zamknięta<span class="stamp-data" id="stamp-s8"></span></span>
          <button type="button" class="stamp-edytuj" onclick="reopenSection('s8')" title="Odblokuj pola tej sekcji do edycji">Edytuj ponownie</button>
          </div>

          <!-- Blok A: Fundament oferty -->
          <div class="info-box" style="margin-bottom:18px;"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 22a10 10 0 100-20 10 10 0 000 20z M12 18a6 6 0 100-12 6 6 0 000 12z M12 14a2 2 0 100-4 2 2 0 000 4z"/></svg> <strong>Blok A - Fundament oferty</strong>
          </div>

          <div class="field-group">
            <div class="field-label">Nazwa oferty</div>
            <div class="field-hint">Jak nazywa się Twój program, kurs, usługa, produkt?</div>
            <input class="field-input" id="s8_nazwa" type="text" data-phm="np. Program IO w 12 tygodni, Konsultacje 1:1, Kurs online..." data-pha="np. Recepcja bez recepcjonisty, Pakiet Pełny Grafik, Asystent AI dla warsztatu...">
          </div>

          <div class="field-group">
            <div class="field-label">Typ oferty</div>
            <div class="field-hint">Wybierz jeden lub więcej</div>
            <div id="s8Grupy">
            <div class="s8-grupa" id="s8GrupaWiedza">
            <div class="s8-chip-group-label"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg> <span data-m="Monetyzacja wiedzy" data-a="Monetyzacja wiedzy - zwykle drugi krok, gdy agencja ma już wyniki"></span></div>
            <div class="s8-chips" id="s8_typ_chips">
              <button type="button" class="s8-chip" data-val="Kurs online" onclick="toggleS8Chip(this)">Kurs online</button>
              <button type="button" class="s8-chip" data-val="Mentoring 1:1" onclick="toggleS8Chip(this)">Mentoring 1:1</button>
              <button type="button" class="s8-chip" data-val="Grupowy program / masterclass" onclick="toggleS8Chip(this)">Grupowy program / masterclass</button>
              <button type="button" class="s8-chip" data-val="Warsztaty / szkolenie live" onclick="toggleS8Chip(this)">Warsztaty / szkolenie live</button>
              <button type="button" class="s8-chip" data-val="Subskrypcja / membership" onclick="toggleS8Chip(this)">Subskrypcja / membership</button>
              <button type="button" class="s8-chip" data-val="Produkt cyfrowy (e-book, szablony, narzędzia)" onclick="toggleS8Chip(this)">Produkt cyfrowy (e-book, szablony)</button>
            </div>
            </div>
            <div class="s8-grupa" id="s8GrupaUslugi">
            <div class="s8-chip-group-label" style="margin-top:10px;"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> <span data-m="Usługi B2B / eksperckie" data-a="Usługa dla firm z niszy - to sprzedaje agencja"></span></div>
            <div class="s8-chips">
              <button type="button" class="s8-chip" data-val="Consulting / doradztwo strategiczne" onclick="toggleS8Chip(this)">Consulting / doradztwo strategiczne</button>
              <button type="button" class="s8-chip" data-val="Agencja / done-for-you B2B" onclick="toggleS8Chip(this)">Agencja / done-for-you B2B</button>
              <button type="button" class="s8-chip chip-agencja" data-val="Obsługa miesięczna (abonament)" onclick="toggleS8Chip(this)">Obsługa miesięczna (abonament)</button>
              <button type="button" class="s8-chip chip-agencja" data-val="Wdrożenie + abonament" onclick="toggleS8Chip(this)">Wdrożenie + abonament</button>
              <button type="button" class="s8-chip chip-agencja" data-val="Kampanie Meta Ads dla niszy" onclick="toggleS8Chip(this)">Kampanie Meta Ads dla niszy</button>
              <button type="button" class="s8-chip chip-agencja" data-val="System / narzędzie AI dla niszy" onclick="toggleS8Chip(this)">System / narzędzie AI dla niszy</button>
              <button type="button" class="s8-chip" data-val="Coaching biznesowy" onclick="toggleS8Chip(this)">Coaching biznesowy</button>
              <button type="button" class="s8-chip" data-val="Audyt / analiza / strategia" onclick="toggleS8Chip(this)">Audyt / analiza / strategia</button>
              <button type="button" class="s8-chip" data-val="Copywriting / content creation" onclick="toggleS8Chip(this)">Copywriting / content creation</button>
            </div>
            </div>
            <div class="s8-grupa" id="s8GrupaLokalne">
            <div class="s8-chip-group-label" style="margin-top:10px;"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg> Usługi lokalne / stacjonarne</div>
            <div class="s8-chips">
              <button type="button" class="s8-chip" data-val="Usługa lokalna / stacjonarna" onclick="toggleS8Chip(this)">Usługa lokalna / stacjonarna</button>
            </div>
            </div>
            </div>
            <div class="s8-chips" style="margin-top:10px;">
              <button type="button" class="s8-chip s8-chip-inne" data-val="Inne" onclick="toggleS8Chip(this)"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg> Inne</button>
            </div>
            <div class="s8-inne-wrap" id="s8_inne_wrap" style="display:none;">
              <input class="field-input" id="s8_inne_text" type="text" placeholder="Opisz typ swojej oferty..." oninput="updateS8InneVal()">
            </div>
            <input type="hidden" id="s8_typ" class="field-input">
          </div>

          <div class="field-group">
            <div class="field-label">Dla kogo - segment docelowy</div>
            <div class="field-hint">Kto konkretnie kupuje tę ofertę? Bądź precyzyjna - nie "przedsiębiorcy" ale "freelancerki 28-40 lat które chcą pozyskać klientów przez Instagram".</div>
            <textarea class="field-textarea" id="s8_dla_kogo" data-phm="np. Kobiety 40+ z insulinoopornością, które próbowały już trzech diet i chcą efektu, który zostanie" data-pha="np. Warsztaty 2-5 osób, w których właściciel sam odbiera telefon i wie, ile klientów traci, gdy nie odbierze" rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label" data-m="Czas trwania / format" data-a="Model współpracy i czas (wdrożenie, abonament, umowa)"></div>
            <div class="field-hint">Jak długo trwa współpraca / nauka / dostęp?</div>
            <input class="field-input" id="s8_czas" type="text" data-phm="np. 12 tygodni opieki 1:1, 6 konsultacji, dostęp do materiałów na zawsze" data-pha="np. wdrożenie w 5 dni, obsługa miesięczna, umowa na 3 miesiące">
          </div>

          <!-- Blok B: Transformacja -->
          <div class="info-box purple" style="margin:22px 0 18px;"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg> <strong>Blok B - Transformacja</strong>
          </div>

          <div class="field-group">
            <div class="field-label">Stan PRZED - punkt wyjścia klienta</div>
            <div class="field-hint">Jak wygląda życie klienta zanim trafi do Ciebie? Jakie ma problemy, frustracje, blokady?</div>
            <textarea class="field-textarea" id="s8_przed" data-phm="np. Trzecia dieta, waga wraca, badania bez zmian, wstyd przy stole i poczucie, że „ze mną jest coś nie tak”" data-pha="np. Telefon dzwoni 30 razy dziennie z tym samym pytaniem, właściciel odbiera spod auta, część klientów jedzie do konkurencji" rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">Stan PO - wynik transformacji</div>
            <div class="field-hint">Jak wygląda życie klienta po zakończeniu współpracy? Konkretne, mierzalne, emocjonalne zmiany.</div>
            <textarea class="field-textarea" id="s8_po" data-phm="np. Glukoza w normie, minus 6 kg bez głodówek, jedzenie bez liczenia i bez lęku" data-pha="np. Asystent odbiera, odpowiada i umawia; właściciel dowiaduje się o terminach z jednej wiadomości; grafik pełny bez jego udziału" rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label" data-m="Co dostaje klient - z czego składa się oferta" data-a="Zakres obsługi - co firma dostaje co miesiąc"></div>
            <div class="field-hint">Lista konkretnych elementów oferty (co jest w środku, ile sesji, jakie materiały, bonusy).</div>
            <textarea class="field-textarea" id="s8_deliverables" data-phm="np. plan żywieniowy, 6 rozmów 1:1, cotygodniowy przegląd dziennika, dostęp do grupy, wsparcie na czacie" data-pha="np. asystent AI na WhatsAppie, panel z terminami, raport miesięczny, wsparcie na czacie, przegląd co 2 tygodnie" rows="3"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">Unikalny mechanizm</div>
            <div class="field-hint">Co sprawia że Twoja metoda działa? Jak ją nazywasz? Czym różni się od innych ofert na rynku?</div>
            <textarea class="field-textarea" id="s8_mechanizm" oninput="dnaSyncMechanizm('s8')" data-phm="np. Metoda Trzech Talerzy - trzy kroki, które wyrównują insulinę bez liczenia kalorii" data-pha="np. Recepcja bez recepcjonisty - trzy kroki: Odbiór · Umówienie · Powrót" rows="3"></textarea>
          </div>

          <!-- Blok C: Sprzedaż -->
          <div class="info-box pink" style="margin:22px 0 18px;">
            <svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg> <strong>Blok C - Sprzedaż</strong>
          </div>

          <div class="field-group">
            <div class="field-label">Główna obiekcja klienta</div>
            <div class="field-hint">Co najczęściej powstrzymuje potencjalnego klienta przed zakupem? Co mówi sobie żeby tego nie kupić?</div>
            <textarea class="field-textarea" id="s8_obiekcja" data-phm="np. Próbowałam już wszystkiego. Nie mam czasu gotować. Za drogie. A co, jeśli znowu nie zadziała?" data-pha="np. Moi klienci nie będą gadać z botem. Nie mam czasu tego wdrażać. Za drogie jak na warsztat. A jak coś się posypie?" rows="2"></textarea>
          </div>

          <div class="field-group">
            <div class="field-label">Call to Action - jak kupić / dołączyć</div>
            <div class="field-hint">Jeden jasny krok który wykonuje zainteresowany klient.</div>
            <input class="field-input" id="s8_cta" type="text" data-phm="np. Napisz „IO” w wiadomości, Umów bezpłatną rozmowę, Zapisz się na listę" data-pha="np. Napisz „WARSZTAT” w wiadomości, Umów 15-minutową rozmowę, Zobacz, jak to działa u innych">
          </div>

          <div class="field-group">
            <div class="field-label">Cena <span style="opacity:0.45;font-weight:300;">(opcjonalnie)</span></div>
            <div class="field-hint">Podaj jeśli chcesz żeby AI znało widełki cenowe przy tworzeniu treści.</div>
            <input class="field-input" id="s8_cena" type="text" data-phm="np. 2 400 zł za 12 tygodni, 990 zł/mies., od 1 500 zł" data-pha="np. 1 900 zł/mies., wdrożenie 2 500 zł + 900 zł/mies., od 1 200 zł/mies.">
          </div>

          <!-- Plik oferty -->
          <div class="s8-file-section">
            <div class="s8-file-label"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> Wgraj plik oferty <span style="opacity:0.4;font-weight:300;">(opcjonalnie - tylko podgląd)</span></div>
            <div class="s8-file-hint">Masz ofertę w pliku .txt lub .docx? Wgraj ją jako punkt odniesienia. Pola powyżej nadal uzupełniasz ręcznie.</div>
            <div class="s8-file-drop" id="s8FileDrop" onclick="document.getElementById('s8FileInput').click()" ondragover="event.preventDefault();this.classList.add('drag')" ondragleave="this.classList.remove('drag')" ondrop="s8HandleFileDrop(event)">
              <span id="s8FileDropLabel">Kliknij lub przeciągnij plik (.txt, .docx)</span>
              <input type="file" id="s8FileInput" accept=".txt,.docx" style="display:none" onchange="s8HandleFileSelect(this)">
            </div>
            <div class="s8-file-preview-wrap" id="s8FilePreviewWrap" style="display:none;">
              <div class="s8-file-preview-bar">
                <span id="s8FileName"></span>
                <button type="button" class="s8-file-clear" onclick="s8ClearFile()">✕ Usuń</button>
              </div>
              <textarea class="s8-file-preview" id="s8FilePreview" readonly rows="8" placeholder="Treść pliku..."></textarea>
            </div>
          </div>

          <div class="info-box" style="margin-top:18px;"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.1-1.1m-.828-4.728a4 4 0 005.656 0l4-4a4 4 0 10-5.656-5.656l-1.1 1.1"/></svg> <strong>Oferta w Biblii = spójna komunikacja:</strong> AI użyje tych danych w postach sprzedażowych, w sekwencji sprzedażowej i przy pisaniu bio, które ma prowadzić do rozmowy.
          </div>
        </div>
        <div class="section-actions" id="actions-s8" style="display:none;">
          <button class="btn-close-section" onclick="closeSection('s8')"><svg class="pi-a" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg> Zamknij sekcję</button>
          <button class="btn-reopen-section" onclick="reopenSection('s8')"><svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M3 10h10a5 5 0 010 10h-1M3 10l4-4M3 10l4 4"/></svg> Edytuj ponownie</button>
          <span class="save-indicator" id="saved-s8">Zapisano</span>
        </div>
      </div>
    </div>

  </main>
</div>

<script>
/* ══════════════════════════════════════════════════════════════════════
   REJESTR IKON - jedno zrodlo ksztaltow dla calego narzedzia.
   Wczesniej kazda ikona byla recznie wklejonym SVG. Przy kilkuset ikonach
   oznacza to kilkaset kopii tego samego szkieletu i pewny rozjazd grubosci
   kreski oraz rozmiarow. Tutaj ksztalt zapisany jest raz, a `ikona()` sklada
   z niego gotowy element.

   Kolor: domyslnie `currentColor`, czyli ikona idzie za stanem swojego
   otoczenia. Gradient marki (`ikona-marki`) rezerwujemy dla wizytowek
   i momentow nagrody - patrz zadania/Z-19-ikony-plan.md.
   ══════════════════════════════════════════════════════════════════════ */
const CF_IKONY = {
  ok:        'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
  info:      'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
  uwaga:     'M12 9v2m0 4h.01M5.07 19h13.86a2 2 0 001.74-3L13.74 4a2 2 0 00-3.48 0L3.33 16a2 2 0 001.74 3z',
  zamknij:   'M6 18L18 6M6 6l12 12',
  zapis:     'M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1-4l-4-4m0 0L8 3m4-4v12',
  kalendarz: 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z',
  chmura:    'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z',
  iskry:     'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z',
  ksiazka:   'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
  zegar:     'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
  zamek:     'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
  gwiazda:   'M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z',
  plomien:   'M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z',
  olowek:    'M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z',
  kopiuj:    'M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3',
  kosz:      'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16',
  odswiez:   'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15',
  folder:    'M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z',
  dymek:     'M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z',
  mikrofon:  'M19 11a7 7 0 01-14 0m7 7v4m-4 0h8M12 3a3 3 0 013 3v5a3 3 0 11-6 0V6a3 3 0 013-3z',
  klapka:    'M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z',
  telefon:   'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z',
  wykres:    'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
  koperta:   'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z',
  link:      'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.1-1.1m-.828-4.728a4 4 0 005.656 0l4-4a4 4 0 10-5.656-5.656l-1.1 1.1',
  dokument:  'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
  aparat:    'M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z M15 13a3 3 0 11-6 0 3 3 0 016 0z',
  cel:       'M12 22a10 10 0 100-20 10 10 0 000 20z M12 18a6 6 0 100-12 6 6 0 000 12z M12 14a2 2 0 100-4 2 2 0 000 4z',
  haczyk:    'M12 3v11a4 4 0 01-8 0M12 3h4a4 4 0 014 4v2',
  robot:     'M9 3v2m6-2v2M5 21h14a2 2 0 002-2v-8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2zM9 14h.01M15 14h.01',
  strzalka:  'M17 8l4 4m0 0l-4 4m4-4H3',
  kompas:    'M12 22a10 10 0 100-20 10 10 0 000 20z M14.5 9.5l-1.6 4.4-4.4 1.6 1.6-4.4 4.4-1.6z',
  wtyczka:   'M13 10V3L4 14h7v7l9-11h-7z',
  kciuk_gora:'M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5',
  kciuk_dol: 'M10 14H5.236a2 2 0 01-1.789-2.894l3.5-7A2 2 0 018.736 3h4.018a2 2 0 01.485.06l3.76.94m-7 10v5a2 2 0 002 2h.096c.5 0 .905-.405.905-.905 0-.714.211-1.412.608-2.006L17 13V4m-7 10h2m5-10h2a2 2 0 012 2v6a2 2 0 01-2 2h-2.5',
  kropka:    'M12 21a9 9 0 100-18 9 9 0 000 18z',
  drukarka:  'M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z',
  ptak:      'M8 19c8 0 12.4-6.6 12.4-12.4v-.6A8.9 8.9 0 0022 3.8a8.7 8.7 0 01-2.5.7 4.4 4.4 0 001.9-2.4c-.8.5-1.8.9-2.8 1.1a4.4 4.4 0 00-7.5 4A12.4 12.4 0 013 3.1a4.4 4.4 0 001.4 5.8c-.7 0-1.4-.2-2-.5a4.4 4.4 0 003.5 4.3c-.7.2-1.4.2-2 .1a4.4 4.4 0 004.1 3A8.8 8.8 0 012 17.5 12.4 12.4 0 008 19z',
  osoby:     'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
  suwaki:    'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z M15 12a3 3 0 11-6 0 3 3 0 016 0z',
  przenies:  'M8 7h12m0 0l-4-4m4 4l-4 4M16 17H4m0 0l4 4m-4-4l4-4',
  rolka:     'M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z',
  karuzela:  'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z',
  nadaje:    'M12 18h.01M8.464 15.536a5 5 0 010-7.072m7.072 0a5 5 0 010 7.072M5.636 18.364a9 9 0 010-12.728m12.728 0a9 9 0 010 12.728',
  klodka_otw: 'M8 11V7a4 4 0 118 0m-4 8v2m-6 6h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2z',
  wroc:       'M3 10h10a5 5 0 010 10h-1M3 10l4-4M3 10l4 4',
  lupa:       'M21 21l-4.35-4.35M19 11a8 8 0 11-16 0 8 8 0 0116 0z',
  medal:      'M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z',
  pinezka:   'M17.657 16.657L13.414 20.9a2 2 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'
};

/* Sklada element ikony. `wariant` przyjmuje 'marki' dla kreski w gradiencie. */
function ikona(nazwa, rozmiar, wariant) {
  var d = CF_IKONY[nazwa];
  if (!d) return '';
  var r = rozmiar || 17;
  var kl = 'pi-a' + (wariant === 'marki' ? ' ikona-marki' : '');
  return '<svg class="' + kl + '" width="' + r + '" height="' + r + '" viewBox="0 0 24 24" '
       + 'fill="none" stroke="currentColor" aria-hidden="true">'
       + '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="' + d + '"/></svg>';
}


// Profile cache guard - clear stale localStorage if profile changed
(function(){var p=sessionStorage.getItem('ybb_active_profile_id')||'0',c=localStorage.getItem('ybb_cache_profile_id')||'0';if(p!==c){['biblia_pb_v1','biblia_states_v1','ai-filar-sessions','ai-filar-finder-v2','ai-filar-finder-v3','profileAuditScorecard','profileAuditScorecard_live','profileMakeoverData','feedGridPlanner_v2','feedGridPlanner_slots','aipbs_bible','ct_bible','content-forge-planner-v1','ct_day_hooks','ct_forge_count','ct_forge_topics','ct_history','ct_hook_tests','ct_post_scripts','ct_post_status','ct_posts_count','jjc-sequence-generator-data-v1','ct_profil_wynik','ct_hist_stan'].forEach(function(k){try{localStorage.removeItem(k)}catch(e){}});localStorage.setItem('ybb_cache_profile_id',p)}})();
// ═══════════════════════════════════════════════════════════
// STATE & STORAGE
// ═══════════════════════════════════════════════════════════
const STORAGE_KEY  = 'biblia_pb_v1';
const STATES_KEY   = 'biblia_states_v1';
const TOOL_API     = '/tool-api.php?tool=biblia&pid=' + (sessionStorage.getItem('ybb_active_profile_id') || '0');

/* Podpis mowi, co jest w sekcji - wczesniej stalo tam "Faza 1 · L1",
   czyli numer lekcji kursu. Poza kursem to nie znaczylo nic, a narzedzie
   ma dzialac samo. */
const SECTIONS = [
  { id:'s1', name:'Nisza',                 tag:'Komu i z czym'              },
  { id:'s2', name:'Historia',              tag:'Skąd przychodzisz'          },
  { id:'s4', name:'Znak rozpoznawczy',     tag:'Jak Cię poznają'            },
  { id:'s5', name:'Avatar Klienta',        tag:'Do kogo piszesz'            },
  { id:'s7', name:'Twoja wiarygodność',         tag:'Czego masz prawo uczyć'         },
  { id:'s8', name:'Oferta',                tag:'Do czego prowadzisz'        },
  { id:'s3', name:'Filary Contentu',       tag:'Synteza: o czym mówisz'              },
];


const SEC_IKONY = {
  s1: '<svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke-width="2"/><circle cx="12" cy="12" r="5" stroke-width="2"/><circle cx="12" cy="12" r="1.2" fill="currentColor" stroke="none"/></svg>',
  s2: '<svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
  s4: '<svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>',
  s5: '<svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>',
  s7: '<svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>',
  s8: '<svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>',
  s3: '<svg class="pi-a" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M4 6h16M4 12h16M4 18h7"/></svg>'
};
const SEC_GRUPY = { s1: 'Kim jesteś', s5: 'Dla kogo i z czym', s3: 'Synteza' };
const SEC_STAN_ZAMKNIETA = '<svg class="pi-a" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>';
const SEC_STAN_ZABLOKOWANA = '<svg class="pi-a" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>';
const SEC_NUM = { s1:'01', s2:'02', s4:'03', s5:'04', s7:'05', s8:'06', s3:'07' };
const SEC_ICON_LOCKED = "<svg class='pi-a' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='currentColor' aria-hidden='true'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' pathLength='1' d='M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'/></svg>";
const SEC_ICON_ACTIVE = "<svg class='pi-a' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='currentColor' aria-hidden='true'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' pathLength='1' d='M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z'/></svg>";
const SEC_ICON_CLOSED = "<svg class='pi-a' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='currentColor' aria-hidden='true'><path stroke-linecap='round' stroke-linejoin='round' stroke-width='2' pathLength='1' d='M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'/></svg>";

let states = {}; // { s1: 'active', s2: 'locked', ... }
let currentView = 's1';
let saveTimer = null;
let serverSaveTimer = null;
let serverLoaded = false;

// ── Server sync helpers ──
async function serverLoad() {
  try {
    const res = await fetch(TOOL_API + '&action=load', { credentials: 'same-origin' });
    if (!res.ok) return null;
    const json = await res.json();
    if (json.ok && json.exists) return json;
    return null;
  } catch(e) { return null; }
}

function serverSave() {
  // Debounce: save to server max every 2 seconds
  clearTimeout(serverSaveTimer);
  serverSaveTimer = setTimeout(() => {
    const data = collectFieldData();
    fetch(TOOL_API + '&action=save', {
      method: 'POST',
      credentials: 'same-origin',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ data: data, states: states })
    }).then(r => { if (!r.ok) console.warn('[Biblia] Save failed:', r.status); else console.log('[Biblia] Saved to server'); })
      .catch(e => console.warn('[Biblia] Save error:', e));
  }, 2000);
}

function collectFieldData() {
  // #138: kazdy zapis (takze z "Zamknij sekcje" przez saveStates) niesie aktualny awatar w jego slocie typu.
  if (typeof currentAvatarTyp !== 'undefined' && currentAvatarTyp && typeof saveAvatarSlot === 'function') saveAvatarSlot();
  const data = { name: document.getElementById('topbarName').value };
  document.querySelectorAll('.field-input, .field-textarea').forEach(el => {
    if (el.id) data[el.id] = el.type === 'checkbox' ? (el.checked ? '1' : '') : el.value;
  });
  return data;
}

// ── Apply data to form fields ──
function applyFieldData(data) {
  if (!data) return;
  // #138: sloty awatarow (s5_u_*, s5_f_*, s5_m_*) musza istniec przed wpisaniem danych,
  // inaczej petla nizej je pomija, a pierwszy zapis po odswiezeniu kasuje je z serwera.
  if (typeof zapewnijSlotyAwatara === 'function') zapewnijSlotyAwatara();
  setTimeout(() => { try { bpbFilarPiguly(); } catch(e) {} try { const f = document.getElementById('forma'); if (f) { if (!f.value) f.value = formaZgadnij(document.getElementById('topbarName') ? document.getElementById('topbarName').value : ''); formaUstaw(f.value, false); } } catch(e) {} }, 0);
  setTimeout(() => { if (typeof trybPoWczytaniu === 'function') trybPoWczytaniu(); if (typeof jezykZastosuj === 'function') jezykZastosuj(); if (typeof glPodepnijWszystkie === 'function') glPodepnijWszystkie(); const m2 = document.getElementById('s2_mechanizm'), m8 = document.getElementById('s8_mechanizm'); if (m2 && m8) { if (!m2.value && m8.value) m2.value = m8.value; else if (m2.value && !m8.value) m8.value = m2.value; } if (typeof fgPokrycie === 'function') fgPokrycie(); if (typeof odznakiTypowAwatara === 'function') odznakiTypowAwatara(); if (typeof palZTekstu === 'function') palZTekstu(); }, 0);
  if (data.name) { document.getElementById('topbarName').value = data.name; onNameChange(data.name, false); }
  Object.keys(data).forEach(id => {
    if (id === 'name') return;
    const el = document.getElementById(id);
    if (el && el.type === 'checkbox') { el.checked = !!data[id]; return; }
    if (el) { el.value = data[id]; }
  });
  restoreStylOpts('s3');
  restoreStylOpts('s4');
  restoreOptionalFilars(data);
  restoreAvatarTyp(data);
  restoreS8Chips();
  // Po wypelnieniu pol trzeba przeliczyc ich wysokosci, inaczej dluga
  // odpowiedz wroci z serwera ucieta przy dolnej krawedzi.
  if (typeof window.bpbPrzeliczWysokosci === 'function') window.bpbPrzeliczWysokosci();
}

function applyStates(serverStates) {
  if (!serverStates) return;
  states = serverStates;
  if (!states.s1) states.s1 = 'active';
  SECTIONS.forEach(s => { if (!states[s.id] || states[s.id] === 'locked') states[s.id] = 'active'; });
}

function loadStates() {
  try {
    const raw = localStorage.getItem(STATES_KEY);
    states = raw ? JSON.parse(raw) : {};
  } catch(e) { states = {}; }
  // Defaults
  if (!states.s1) states.s1 = 'active';
  SECTIONS.forEach(s => { if (!states[s.id] || states[s.id] === 'locked') states[s.id] = 'active'; });
}

function saveStates() {
  try { localStorage.setItem(STATES_KEY, JSON.stringify(states)); } catch(e) {}
  serverSave();
}

function loadFields() {
  try {
    const raw = localStorage.getItem(STORAGE_KEY);
    if (!raw) return;
    const data = JSON.parse(raw);
    applyFieldData(data);
  } catch(e) {}
}

function restoreOptionalFilars(data) {
  [6, 7].forEach(n => {
    const hasData = data['s3_f' + n + '_nazwa'] || data['s3_f' + n + '_tematy'] || data['s3_f' + n + '_pct'];
    if (hasData) addFilar(n, true);
  });
}

function addFilar(n, silent) {
  const block = document.getElementById('filar-block-' + n);
  const addBtn = document.getElementById('btn-add-f' + n);
  if (!block || !addBtn) return;
  block.classList.add('visible');
  addBtn.style.display = 'none';
  if (n === 6) {
    const btn7 = document.getElementById('btn-add-f7');
    if (btn7) btn7.style.display = '';
    const grid = document.getElementById('filar-blocks-s3');
    if (grid) grid.classList.add('has-f6');
  }
  if (!silent) saveFields(true, 's3');
}


// ═══════════════════════════════════════════════════════════
// PALETA KOLORÓW (sekcja Znak rozpoznawczy) - koło kolorów + hex + gradient
// Zapis: s4_kolory = "#hex, #hex, ..." (tekst, jak dawniej), s4_gradient = "tak" | ""
// ═══════════════════════════════════════════════════════════
const PAL_PRESETY = [
  // klasyczne
  { nazwa:'Fiolet i róż',        kolory:['#7C3DFF','#FF6BAE','#0F0A1E'] },
  { nazwa:'Granat i złoto',      kolory:['#1B2A4A','#C9A84C','#F5F0E8'] },
  { nazwa:'Czerń i krem',        kolory:['#111111','#F4EFE6','#B8B0A0'] },
  { nazwa:'Terakota i kość',     kolory:['#C4622D','#F3ECE2','#3A2A22'] },
  // funky, kontrastowe
  { nazwa:'Róż i zieleń',        kolory:['#FF4FA3','#1F7A4D','#FFF3E6'] },
  { nazwa:'Baby blue i burgund', kolory:['#A7D3F5','#6B0F2B','#FBF7F2'] },
  { nazwa:'Limonka i fiolet',    kolory:['#C6FF3D','#5B2A86','#F5F5F5'] },
  { nazwa:'Koral i mięta',       kolory:['#FF6F59','#9EE7C3','#2B2B2B'] },
  { nazwa:'Cytryna i granat',    kolory:['#FFD23F','#14213D','#FFFFFF'] },
  { nazwa:'Lawenda i pomarańcz', kolory:['#B8A1FF','#FF7A1A','#1A1A2E'] },
  { nazwa:'Kobalt i brzoskwinia',kolory:['#1F3DFF','#FFC9A9','#FFF8F3'] },
  { nazwa:'Czerwień i błękit',   kolory:['#E63946','#7CC6FE','#F1FAEE'] },
  { nazwa:'Pistacja i śliwka',   kolory:['#B6E388','#4A1942','#FFF9F0'] },
  { nazwa:'Fuksja i oliwka',     kolory:['#E5007D','#6B6B2B','#F7F3E8'] },
  { nazwa:'Turkus i ochra',      kolory:['#1FB7A6','#D98E04','#0B0B0B'] },
  { nazwa:'Malina i masło',      kolory:['#D6336C','#FFF1A8','#2E2E2E'] }
];
let _palKolory = [];
function palHex(v) { v = String(v || '').trim(); if (/^#?[0-9a-fA-F]{6}$/.test(v)) return '#' + v.replace('#','').toUpperCase(); if (/^#?[0-9a-fA-F]{3}$/.test(v)) { const h = v.replace('#',''); return ('#' + h[0]+h[0]+h[1]+h[1]+h[2]+h[2]).toUpperCase(); } return null; }
function palZTekstu() {
  const t = getFieldVal('s4_kolory');
  const hexy = (t.match(/#?[0-9a-fA-F]{6}\b/g) || []).map(palHex).filter(Boolean);
  _palKolory = hexy.slice(0, 5);
  palRysuj(false);
}
function palRysuj(zapisz) {
  const sw = document.getElementById('palSwatches'); if (!sw) return;
  sw.innerHTML = _palKolory.map((c, i) =>
    '<div class="pal-sw"><label class="pal-sw-probka" style="background:' + c + '" title="Otwórz koło kolorów"><input type="color" value="' + c + '" oninput="palUstaw(' + i + ', this.value)"></label>'
    + '<input class="pal-hex" value="' + c + '" maxlength="7" spellcheck="false" onchange="palUstaw(' + i + ', this.value)" oninput="if(palHex(this.value)) palUstaw(' + i + ', this.value, true)">'
    + '<button type="button" class="pal-usun" onclick="palUsun(' + i + ')" title="Usuń kolor" aria-label="Usuń kolor">&times;</button></div>').join('');
  const dod = document.getElementById('palDodaj'); if (dod) dod.style.display = _palKolory.length >= 5 ? 'none' : '';
  const grad = document.getElementById('s4_gradient_chk'), gradH = document.getElementById('s4_gradient');
  if (grad && gradH && !zapisz) grad.checked = gradH.value === 'tak';
  const pod = document.getElementById('palPodglad');
  if (pod) {
    if (!_palKolory.length) pod.innerHTML = '';
    else if (grad && grad.checked && _palKolory.length >= 2) pod.innerHTML = '<div class="pal-pod-pasek" style="background:linear-gradient(90deg,' + _palKolory.join(',') + ')"></div><div class="pal-pod-opis">Gradient: ' + _palKolory.join(' → ') + '</div>';
    else pod.innerHTML = '<div class="pal-pod-pasek pal-pod-solid">' + _palKolory.map(c => '<span style="background:' + c + '"></span>').join('') + '</div>';
  }
  const pre = document.getElementById('palPresety');
  if (pre && !pre.innerHTML) pre.innerHTML = '<span class="pal-pre-label">Gotowe palety:</span>' + PAL_PRESETY.map((p, i) => '<button type="button" class="pal-pre" onclick="palPreset(' + i + ')" title="' + p.nazwa + '">' + p.kolory.map(c => '<i style="background:' + c + '"></i>').join('') + '<span>' + p.nazwa + '</span></button>').join('');
  if (zapisz) {
    const tekst = document.getElementById('s4_kolory'); if (tekst) tekst.value = _palKolory.join(', ') + (grad && grad.checked && _palKolory.length >= 2 ? ' (gradient)' : '');
    if (gradH) gradH.value = grad && grad.checked ? 'tak' : '';
    saveFields(true, 's4');
  }
}
function palUstaw(i, v, cicho) { const h = palHex(v); if (!h) return; _palKolory[i] = h; if (cicho) { const p = document.querySelectorAll('.pal-sw-probka')[i]; if (p) { p.style.background = h; p.querySelector('input').value = h; } palRysujPodglad(); return; } palRysuj(true); }
function palRysujPodglad() { const grad = document.getElementById('s4_gradient_chk'); const pod = document.getElementById('palPodglad'); if (!pod) return; pod.innerHTML = (grad && grad.checked && _palKolory.length >= 2) ? '<div class="pal-pod-pasek" style="background:linear-gradient(90deg,' + _palKolory.join(',') + ')"></div>' : '<div class="pal-pod-pasek pal-pod-solid">' + _palKolory.map(c => '<span style="background:' + c + '"></span>').join('') + '</div>'; }
function palUsun(i) { _palKolory.splice(i, 1); palRysuj(true); }
function palDodaj() { if (_palKolory.length >= 5) return; _palKolory.push(_palKolory.length ? '#FFFFFF' : '#7C3DFF'); palRysuj(true); const inp = document.querySelectorAll('.pal-sw-probka input'); if (inp.length) inp[inp.length - 1].click(); }
function palPreset(i) { _palKolory = PAL_PRESETY[i].kolory.slice(); palRysuj(true); }
function palZmiana() { palRysuj(true); }

// ═══════════════════════════════════════════════════════════
// IMPORT AWATARA - z Generatora Awatara albo z pliku (przez serwer)
// ═══════════════════════════════════════════════════════════
const IMP_ZDANIA = ['Czytam dokument...', 'Szukam bólu, marzenia i blokady...', 'Przepisuję każdy punkt - niczego nie streszczam...', 'Rozkładam ból na trzy poziomy...', 'Wyławiam dosłowne słowa klienta...', 'Składam pola Biblii. Duży dokument to minuta lub dwie - to normalne.'];

/* Wspolny loader inline (generator filarow, import awatara): kropki tworzone raz,
   zdania przechodza crossfade, wysokosc stala - nic nie skacze. */
function bpbLoaderInline(boxId, tekstId, krokiId, zdania, wl, coIle) {
  const box = document.getElementById(boxId), el = document.getElementById(tekstId), kroki = document.getElementById(krokiId);
  if (!box || !el || !kroki) return;
  if (box._licznik) { clearInterval(box._licznik); box._licznik = null; }
  if (!wl) { box.style.display = 'none'; return; }
  box.style.display = 'flex';
  kroki.innerHTML = zdania.map(() => '<span class="loading-krok"></span>').join('');
  const kropki = kroki.querySelectorAll('.loading-krok');
  let i = 0;
  const pokaz = a => {
    kropki.forEach((k, idx) => { k.className = 'loading-krok' + (idx === a ? ' jest' : idx < a ? ' bylo' : ''); });
    el.classList.add('znika');
    setTimeout(() => { el.textContent = zdania[a]; el.classList.remove('znika'); }, 220);
  };
  el.textContent = zdania[0]; el.classList.remove('znika'); kropki[0].className = 'loading-krok jest';
  box._licznik = setInterval(() => { i = Math.min(i + 1, zdania.length - 1); pokaz(i); if (i === zdania.length - 1) { clearInterval(box._licznik); box._licznik = null; } }, coIle || 2600);
}

function impLadowanie(wl) { bpbLoaderInline('impLad', 'impLadTekst', 'impLadKroki', IMP_ZDANIA, wl, 9000); }

function impKomunikat(html, klasa) { document.getElementById('impKomunikat').innerHTML = html ? '<div class="' + (klasa || 'fg-ok') + '">' + html + '</div>' : ''; }
function impWypelnij(pola, zrodloOpis) {
  let ile = 0;
  Object.keys(pola).forEach(k => {
    const el = document.getElementById('s5_' + k);
    if (el && pola[k]) { el.value = pola[k]; ile++; if (typeof bpbDopasujWysokosc === 'function') bpbDopasujWysokosc(el); }
  });
  saveFields(true, 's5');
  impKomunikat('Wczytane ' + zrodloOpis + ' - wypełnione pola: ' + ile + '. Przejrzyj je poniżej i popraw, co chcesz. Zapisane.', 'fg-ok');
  const karta = document.getElementById('avatar-card-s5'); if (karta) karta.scrollIntoView({ behavior: 'smooth', block: 'start' });
}
function impSprawdzTyp() {
  if (currentAvatarTyp) return true;
  impKomunikat('Najpierw zaznacz typ awatara powyżej (Ogólny, Kobieta albo Mężczyzna) - do niego wczytam plik.', 'fg-blad');
  const g = document.querySelector('.avatar-type-grid'); if (g) g.scrollIntoView({ behavior: 'smooth', block: 'center' });
  return false;
}
function impUpusc(e) {
  e.preventDefault(); document.getElementById('impBox').classList.remove('drag');
  const f = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
  if (f) impZPliku({ files: [f] });
}
async function impZPliku(input) {
  const file = input.files && input.files[0]; if (input.value !== undefined) input.value = '';
  if (!file) return;
  if (!impSprawdzTyp()) return;
  const typImportu = currentAvatarTyp; // #138: wynik wraca po 1-2 min - trafia do typu wybranego przy starcie
  impKomunikat(''); impLadowanie(true);
  try {
    const pid = sessionStorage.getItem('ybb_active_profile_id') || '0';
    const fd = new FormData(); fd.append('action', 'z_pliku'); fd.append('typ', currentAvatarTyp); fd.append('tryb', trybAktualny() || 'marka'); fd.append('plik', file);
    const r = await fetch('/content-forge/api/awatar-import.php?pid=' + encodeURIComponent(pid), { method: 'POST', credentials: 'same-origin', body: fd });
    const j = await r.json().catch(() => ({}));
    if (!r.ok || !j.ok) throw new Error(j.error || ('Błąd ' + r.status));
    // Przepisywanie idzie w tle - pytamy o wynik co 4 s (duzy dokument to 1-2 minuty)
    const start = Date.now();
    while (true) {
      await new Promise(res => setTimeout(res, 4000));
      if (Date.now() - start > 5 * 60 * 1000) throw new Error('Przepisywanie trwało za długo. Spróbuj ponownie albo podziel dokument.');
      const rs = await fetch('/content-forge/api/awatar-import.php?pid=' + encodeURIComponent(pid), { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'status', job: j.job }) });
      const js = await rs.json().catch(() => ({}));
      if (js.status === 'w_toku') continue;
      if (!js.ok) throw new Error(js.error || 'Nie udało się przepisać dokumentu.');
      if (currentAvatarTyp !== typImportu) selectAvatarTyp(typImportu);
      impWypelnij(js.pola, 'z pliku ' + fgEsc(file.name)); break;
    }
  } catch (e) { impKomunikat(fgEsc(e.message || 'Coś poszło nie tak.'), 'fg-blad'); }
  finally { impLadowanie(false); }
}

// ═══════════════════════════════════════════════════════════
// GENERATOR FILARÓW POD CEL (sekcja 03) - czyta Biblię z serwera,
// zapis dopiero po kliknięciu "Wstaw"
// ═══════════════════════════════════════════════════════════
const FG_ZDANIA = ['Czytam całą Twoją Biblię...', 'Sprawdzam cel na ten cykl...', 'Ważę, co ma pracować na zasięg, a co na zaufanie...', 'Układam filary i tematy w Twoim języku...', 'Domykam wagi do stu procent...'];
let _fgPropozycja = null, _fgPotwierdz = false;

const FG_ZRODLA = [
  { id:'s1', nazwa:'Nisza',             pola:['s1_odbiorcy','s1_iter3','s1_iter1','s1_problem'] },
  { id:'s2', nazwa:'Twoja historia',   pola:['s2_przed','s2_przelom','s2_misja','s2_bol'] },
  { id:'s4', nazwa:'Znak rozpoznawczy', pola:['s4_sig_ubior','s4_sig_dodatki','s4_sig_gest','s4_kadr','s4_signature','s4_styl','s4_nie1'] },
  { id:'s5', nazwa:'Awatar',            pola:['s5_bol','s5_pain_l1','s5_f_pain_l1','s5_m_pain_l1','s5_u_pain_l1','s5_f_bol','s5_m_bol','s5_u_bol'] },
  { id:'s7', nazwa:'Twoja wiarygodność',     pola:['s7_opinia','s7_kim','s7_dowod'] },
  { id:'s8', nazwa:'Oferta',            pola:['s8_nazwa','s8_mechanizm','s8_po'] }
];
function fgPokrycie() {
  const box = document.getElementById('fgPokrycie'), btn = document.getElementById('fgBtn'); if (!box) return;
  let h = '<span class="fg-pok-label">Generator czyta z:</span>'; const brak = [];
  FG_ZRODLA.forEach(z => {
    const jest = z.pola.some(id => getFieldVal(id));
    if (!jest) brak.push(z);
    h += '<a href="#" class="fg-pok' + (jest ? ' jest' : '') + '" onclick="navigateTo(\'' + z.id + '\');return false;">' + (jest ? '&#10003; ' : '&#8211; ') + z.nazwa + '</a>';
  });
  const bezAwatara = brak.some(z => z.id === 's5'), bezOferty = brak.some(z => z.id === 's8');
  if (bezAwatara) h += '<div class="fg-pok-uwaga blad">Bez awatara filary byłyby zgadywane - wypełnij sekcję 04, wtedy odblokuję generator.</div>';
  else if (bezOferty) h += '<div class="fg-pok-uwaga">Bez oferty generator nie wie, dokąd content ma prowadzić. Zadziała, ale mocniejszy będzie po sekcji 06.</div>';
  else if (brak.length) h += '<div class="fg-pok-uwaga">Puste sekcje pomija. Im więcej wypełnisz, tym filary są bardziej Twoje.</div>';
  box.innerHTML = h;
  if (btn) btn.disabled = bezAwatara;
}

const FG_ETAPY = [
  ['Biblia',    'Czytam całą Twoją Biblię - niszę, awatar, historię, ofertę...'],
  ['Mechanizm', 'Wyciągam Twój mechanizm i rozkładam go na kroki...'],
  ['Cel',       'Sprawdzam cel na ten cykl i ważę, co ma pracować na zasięg, a co na zaufanie...'],
  ['Filary',    'Układam filary i momenty z życia w Twoim języku...'],
  ['Wagi',      'Domykam wagi do stu procent i sprawdzam, czy każdy filar prowadzi do mechanizmu...']
];
function fgLadowanie(wl) {
  const box = document.getElementById('fgLadowanie'), fg = document.getElementById('fgBox'), et = document.getElementById('fgEtapy'), tx = document.getElementById('fgLadTekst'), cz = document.getElementById('fgLadCzas');
  if (!box || !et) return;
  if (box._t) { clearInterval(box._t); box._t = null; }
  if (!wl) { box.style.display = 'none'; if (fg) fg.classList.remove('is-live'); return; }
  if (fg) fg.classList.add('is-live');
  box.style.display = 'block';
  et.innerHTML = FG_ETAPY.map(e => '<div class="fg-etap"><i></i><span>' + e[0] + '</span></div>').join('');
  const els = et.querySelectorAll('.fg-etap'); const start = Date.now(); let akt = -1;
  const ustaw = i => { if (i === akt) return; akt = i; els.forEach((el, k) => { el.className = 'fg-etap' + (k < i ? ' bylo' : k === i ? ' jest' : ''); }); tx.classList.add('znika'); setTimeout(() => { tx.textContent = FG_ETAPY[i][1]; tx.classList.remove('znika'); }, 220); };
  const pas = box.querySelector('.fg-lad-pasek i');
  const tik = () => { const sek = Math.floor((Date.now() - start) / 1000); ustaw(Math.min(FG_ETAPY.length - 1, Math.floor(sek / 9))); if (cz) cz.innerHTML = sek + ' s <em>· zwykle 40-70 s</em>'; if (pas) pas.style.width = Math.min(93, Math.round(100 * (1 - Math.exp(-sek / 45)))) + '%'; };
  tik(); box._t = setInterval(tik, 1000);
}

function fgEsc(t) { return String(t || '').replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c])); }
/* Czeka na zadanie w tle. Pojedynczy czkniety poll nie przerywa (do 5 z rzedu), a id zadania
   lezy w sessionStorage - po odswiezeniu strony wynik i tak dojedzie (fgWznow). */
async function fgCzekaj(url, job) {
  try { sessionStorage.setItem('fg_job', job); } catch(e) {}
  const start = Date.now(); let bledyPolla = 0;
  while (Date.now() - start < 300000) {
    await new Promise(res => setTimeout(res, 2500));
    let rs, js;
    try {
      rs = await fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'status', job: job }) });
      js = await rs.json();
    } catch (e) { if (++bledyPolla >= 5) throw new Error('Straciłam połączenie z serwerem. Sprawdź internet i spróbuj jeszcze raz.'); continue; }
    bledyPolla = 0;
    if (js.status === 'w_toku') continue;
    if (!rs.ok || !js.ok) throw new Error(js.error || 'Nie udało się ułożyć filarów. Spróbuj jeszcze raz.');
    return js;
  }
  throw new Error('Układanie filarów trwało za długo. Spróbuj jeszcze raz.');
}
/* Po odswiezeniu strony w trakcie generowania: podejmij zadanie z sessionStorage. */
async function fgWznow() {
  let job = null; try { job = sessionStorage.getItem('fg_job'); } catch(e) {}
  if (!job) return;
  const wynik = document.getElementById('fgWynik'), btn = document.getElementById('fgBtn');
  if (!wynik || !btn) return;
  btn.disabled = true; fgLadowanie(true);
  try {
    const pid = sessionStorage.getItem('ybb_active_profile_id') || '0';
    const j = await fgCzekaj('/content-forge/api/filary.php?pid=' + encodeURIComponent(pid), job);
    _fgPropozycja = j; fgRysuj(j);
  } catch (e) {
    wynik.innerHTML = '<div class="fg-blad">' + fgEsc(e.message || 'Coś poszło nie tak. Spróbuj jeszcze raz.') + '</div>';
  } finally { fgLadowanie(false); btn.disabled = false; try { sessionStorage.removeItem('fg_job'); } catch(e) {} }
}
async function fgZaproponuj() {
  const wynik = document.getElementById('fgWynik'), btn = document.getElementById('fgBtn');
  fgPokrycie(); if (btn.disabled) return;
  _fgPropozycja = null; _fgPotwierdz = false; wynik.innerHTML = '';
  btn.disabled = true; fgLadowanie(true);
  try {
    const pid = sessionStorage.getItem('ybb_active_profile_id') || '0';
    const url = '/content-forge/api/filary.php?pid=' + encodeURIComponent(pid);
    const r = await fetch(url, { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ action: 'zaproponuj' }) });
    let j = await r.json().catch(() => ({}));
    if (r.status === 422 && j.brakCelu) { wynik.innerHTML = '<div class="fg-blad">' + fgEsc(j.error) + ' <a class="s9-link" href="/content-forge/?cel=1">Ustaw cel w Content Forge</a>.</div>'; return; }
    if (!r.ok || !j.ok) throw new Error(j.error || 'Nie udało się uruchomić generatora (' + r.status + '). Spróbuj jeszcze raz.');
    // Generowanie idzie w tle (30-110 s) - odpytujemy, zeby zadne pojedyncze zadanie nie trwalo dluzej niz limit Cloudflare.
    if (j.status === 'w_toku' && j.job) j = await fgCzekaj(url, j.job);
    _fgPropozycja = j; fgRysuj(j);
    try { sessionStorage.removeItem('fg_job'); } catch(e) {}
  } catch (e) {
    wynik.innerHTML = '<div class="fg-blad">' + fgEsc(e.message || 'Coś poszło nie tak. Spróbuj jeszcze raz.') + '</div>';
  } finally { fgLadowanie(false); btn.disabled = false; }
}
function fgRysuj(j) {
  let h = '';
  const m = j.mechanizm || {};
  if (m.nazwa) {
    const propozycja = m.zrodlo === 'propozycja';
    h += '<div class="fg-mech' + (propozycja ? ' propozycja' : '') + '"><div class="fg-mech-eyebrow">' + (propozycja ? 'Propozycja mechanizmu - w Biblii nie ma jeszcze nazwy' : 'Twój mechanizm - kręgosłup filarów') + '</div>'
       + '<div class="fg-mech-nazwa">' + fgEsc(m.nazwa) + '</div>'
       + ((m.kroki || []).length ? '<ol class="fg-mech-kroki">' + m.kroki.map(k => '<li>' + fgEsc(k) + '</li>').join('') + '</ol>' : '')
       + (propozycja ? '<div class="fg-mech-akcja"><button type="button" class="btn-confirm-no" onclick="fgWpiszMechanizm()">Wpisz jako mój mechanizm (sekcja 02)</button><span>Możesz nazwać go inaczej - liczy się to, że każdy filar do niego prowadzi.</span></div>' : '')
       + '</div>';
  }
  const pok = j.pokrycie || [], LIFE = ['Relacje', 'Tożsamość', 'Energia', 'Zarobki'];
  h += '<div class="fg-zasada"><b>Pod cel ' + fgEsc(j.cel || '') + ':</b> ' + fgEsc(j.zasada) + '</div>';
  h += '<div class="fg-life' + (pok.length < 3 ? ' plasko' : '') + '"><span title="To nie są filary, tylko sprawdzian: z ilu obszarów Twojego życia filary biorą historie. Konto tylko o pracy jest płaskie - kurs każe czerpać z co najmniej trzech.">Historie z ' + pok.length + ' z 4 obszarów życia:</span>' + LIFE.map(o => '<i class="' + (pok.indexOf(o) >= 0 ? 'on' : '') + '">' + o + '</i>').join('') + (pok.length < 3 ? '<em>Płasko - konto z jednego obszaru trudno polubić. Kliknij „Zaproponuj inaczej".</em>' : '') + '</div><div class="fg-lista">';
  j.filary.forEach(f => {
    const zm = (f.zmiana || '').toLowerCase();
    h += '<div class="fg-filar' + (f.kregoslup ? ' kregoslup' : '') + '"><div class="fg-filar-gora"><span class="fg-pct">' + f.pct + '%</span><span class="fg-nazwa">' + fgEsc(f.nazwa) + '</span>'
       + (f.typ ? '<span class="fg-typ">' + fgEsc(f.typ) + '</span>' : '')
       + (f.kregoslup ? '<span class="fg-zmiana kreg">kręgosłup mechanizmu</span>' : '') + '</div>'
       + '<div class="fg-pasek"><i style="width:' + f.pct + '%"></i></div>'
       + '<div class="fg-meta">'
       + ((f.obszar || []).length ? '<span><b>Obszar życia:</b> ' + fgEsc(f.obszar.join(', ')) + '</span>' : '')
       + (f.format ? '<span><b>Format:</b> ' + fgEsc(f.format) + '</span>' : '')
       + (f.zmiana ? '<span' + (zm.indexOf('nowy') === 0 ? ' class="nowy"' : '') + '><b>Zmiana:</b> ' + fgEsc(f.zmiana) + '</span>' : '')
       + '</div>'
       + '<div class="fg-rola">' + fgEsc(f.rola) + '</div>'
       + (f.most ? '<div class="fg-most">&rarr; pościg (mechanizm w środku): ' + fgEsc(f.most) + '</div>' : '')
       + '<div class="fg-tematy">' + fgEsc((f.tematy || []).join(' · ')) + '</div></div>';
  });
  h += '</div><div class="fg-akcje"><button type="button" class="btn-confirm-yes" id="fgWstawBtn" onclick="fgWstaw()">Wstaw do sekcji 03</button><button type="button" class="btn-confirm-no" onclick="fgZaproponuj()">Zaproponuj inaczej</button><button type="button" class="btn-confirm-no" onclick="document.getElementById(\'fgWynik\').innerHTML=\'\'">Odrzuć</button></div>';
  if (j.model === 'flash') h += '<div class="fg-flash-nota">Główny model nie odpowiadał, więc filary ułożył szybszy - jeśli coś zgrzyta, kliknij „Zaproponuj inaczej".</div>';
  const w = document.getElementById('fgWynik');
  w.innerHTML = h;
  w.classList.remove('fg-reveal'); void w.offsetWidth; w.classList.add('fg-reveal');
  try { w.scrollIntoView({ behavior: 'smooth', block: 'start' }); } catch(e) {}
}
function fgWstaw() {
  if (!_fgPropozycja) return;
  const btn = document.getElementById('fgWstawBtn');
  let maObecne = false;
  for (let i = 1; i <= 7; i++) if (getFieldVal('s3_f' + i + '_nazwa')) maObecne = true;
  if (maObecne && !_fgPotwierdz) { _fgPotwierdz = true; btn.textContent = 'Nadpisać obecne filary? Kliknij jeszcze raz'; return; }
  const f = _fgPropozycja.filary;
  for (let i = 1; i <= 7; i++) {
    const p = f[i - 1];
    const n = document.getElementById('s3_f' + i + '_nazwa'), pc = document.getElementById('s3_f' + i + '_pct'), t = document.getElementById('s3_f' + i + '_tematy');
    if (n) n.value = p ? p.nazwa : '';
    if (pc) pc.value = p ? String(p.pct) : '';
    // Most do mechanizmu trafia do tematow - Sesja i Planner czytaja to pole z kontekstu AI.
    if (t) t.value = p ? (p.tematy || []).join(', ') : '';
    const mt = document.getElementById('s3_f' + i + '_meta');
    if (mt) mt.value = p ? JSON.stringify({ typ: p.typ || '', obszar: p.obszar || [], format: p.format || '', poscig: p.most || '' }) : '';
  }
  saveFields(true, 's3');
  bpbFilarPiguly();
  if (typeof updatePctSum === 'function') updatePctSum();
  document.getElementById('fgWynik').innerHTML = '<div class="fg-ok">Filary wstawione i zapisane. Przejrzyj je poniżej - możesz poprawić nazwy, wagi i tematy ręcznie. Content Forge użyje wag przy planowaniu tematów.</div>';
  const cel = document.getElementById('filar-blocks-s3'); if (cel) cel.scrollIntoView({ behavior: 'smooth', block: 'start' });
}

/* Piguly typu / obszaru / formatu + linia poscigu nad/pod kazdym filarem w sekcji 03.
   Zrodlem jest ukryte pole s3_fN_meta (JSON). Stary zapis "[typ · obszar · format] ... | Pościg: ..."
   w tematach jest jednorazowo przenoszony do meta, a tematy zostaja czyste. */
function bpbFilarPiguly() {
  let migrowane = false;
  for (let i = 1; i <= 7; i++) {
    const t = document.getElementById('s3_f' + i + '_tematy'), m = document.getElementById('s3_f' + i + '_meta');
    if (!t || !m) continue;
    if (!m.value && t.value) {
      let v = String(t.value); let meta = null;
      const pref = v.match(/^\s*\[([^\]]+)\]\s*/);
      if (pref) { const cz = pref[1].split('·').map(x => x.trim()); meta = { typ: cz[0] || '', obszar: (cz[1] || '').split('/').map(x => x.trim()).filter(Boolean), format: cz[2] || '', poscig: '' }; v = v.slice(pref[0].length); }
      const pos = v.match(/\s*\|\s*(?:Pościg|Most do mechanizmu|Most)\s*:\s*(.+)$/);
      if (pos) { meta = meta || { typ: '', obszar: [], format: '', poscig: '' }; meta.poscig = pos[1].trim(); v = v.slice(0, pos.index); }
      if (meta) { m.value = JSON.stringify(meta); t.value = v.trim(); migrowane = true; }
    }
    const blok = t.closest('.filar-block'); if (!blok) continue;
    let meta = null; try { meta = JSON.parse(m.value || 'null'); } catch(e) {}
    let box = blok.querySelector('.filar-typ-mini'), pos2 = blok.querySelector('.filar-poscig');
    if (!meta || (!meta.typ && !meta.poscig && !(meta.obszar || []).length)) { if (box) box.remove(); if (pos2) pos2.remove(); continue; }
    const num = blok.querySelector('.filar-num');
    const chipy = [
      meta.typ ? '<span class="fg-typ">' + fgEsc(meta.typ) + '</span>' : '',
      (meta.obszar || []).length ? '<span class="fg-chip">' + fgEsc(meta.obszar.join(', ')) + '</span>' : '',
      meta.format ? '<span class="fg-chip fmt">' + fgEsc(meta.format) + '</span>' : ''
    ].filter(Boolean).join('');
    if (!box && num) { box = document.createElement('div'); box.className = 'filar-typ-mini'; num.insertAdjacentElement('afterend', box); }
    if (box) box.innerHTML = chipy;
    if (meta.poscig) {
      if (!pos2) { pos2 = document.createElement('div'); pos2.className = 'filar-poscig'; blok.appendChild(pos2); }
      pos2.innerHTML = '<b>Pościg (mechanizm w środku):</b> ' + fgEsc(meta.poscig);
    } else if (pos2) pos2.remove();
  }
  if (migrowane) { try { saveFields(false); } catch(e) {} }
}
function fgWpiszMechanizm() {
  const m = _fgPropozycja && _fgPropozycja.mechanizm; if (!m || !m.nazwa) return;
  const el = document.getElementById('s2_mechanizm'); if (!el) return;
  if ((el.value || '').trim() && !confirm('W sekcji 02 jest już wpisany mechanizm. Nadpisać propozycją?')) return;
  el.value = m.nazwa + ((m.kroki || []).length ? ' - ' + m.kroki.join(' -> ') : '');
  el.dispatchEvent(new Event('input', { bubbles: true }));
  saveFields(true, 's2');
  const box = document.querySelector('.fg-mech'); if (box) { box.classList.remove('propozycja'); const e = box.querySelector('.fg-mech-eyebrow'); if (e) e.textContent = 'Twój mechanizm - zapisany w sekcji 02'; const a = box.querySelector('.fg-mech-akcja'); if (a) a.remove(); }
}

/* Mechanizm wpisany raz - w historii (02) i w ofercie (06) to to samo pole. */
function dnaSyncMechanizm(zrodlo) {
  const a = document.getElementById('s2_mechanizm'), b = document.getElementById('s8_mechanizm');
  if (!a || !b) return;
  if (zrodlo === 's2') b.value = a.value; else a.value = b.value;
  saveFields(true, zrodlo);
}


// ═══════════════════════════════════════════════════════════
// TRYB PROFILU: marka osobista / agencja niszowa
// Jedno pole `tryb` w rekordzie biblia (per profil). Pola te same,
// zmieniaja sie etykiety, podpowiedzi, placeholdery, przyklady i zasady AI.
// ═══════════════════════════════════════════════════════════
const TRYB_NAZWY = { marka: 'Marka osobista', agencja: 'Agencja niszowa' };
function trybAktualny() { const el = document.getElementById('tryb'); const v = el ? el.value : ''; return v === 'agencja' ? 'agencja' : (v === 'marka' ? 'marka' : ''); }

/* Naglowek sekcji w tym samym ksztalcie co naglowek narzedzia w Content Forge:
   kafel z ikona + tytul + opis, eyebrow z numerem nad tytulem. */
function bpbNaglowkiJakCF() {
  document.querySelectorAll('.section-panel').forEach(panel => {
    const id = panel.dataset.id, hdr = panel.querySelector('.section-header');
    if (!hdr || hdr.querySelector('.mode-header-icon')) return;
    const tile = document.createElement('div'); tile.className = 'mode-header-icon'; tile.setAttribute('aria-hidden', 'true');
    tile.innerHTML = (SEC_IKONY[id] || '').replace('width="18" height="18"', 'width="24" height="24"');
    hdr.classList.add('mode-header'); hdr.insertBefore(tile, hdr.firstChild);
  });
}
/* Pytania w podpowiedziach jako lista - koniec scian tekstu. */
function bpbPytaniaNaListe() {
  document.querySelectorAll('.field-hint').forEach(el => {
    if (el.dataset.lista === '1') return;
    const html = el.innerHTML; const k = html.indexOf('<b>Pytania:</b>');
    if (k < 0) return;
    const przed = html.slice(0, k).trim(), po = html.slice(k + '<b>Pytania:</b>'.length).trim();
    const pyt = po.split(/\?\s+/).map(q => q.trim().replace(/\?$/, '')).filter(Boolean);
    if (pyt.length < 2) return;
    el.innerHTML = (przed ? '<span>' + przed + '</span> ' : '')
      + '<details class="hint-pyt"><summary>Pytania pomocnicze · ' + pyt.length + '</summary><ul class="hint-q">' + pyt.map(q => '<li>' + q + '?</li>').join('') + '</ul></details>';
    el.dataset.lista = '1';
  });
}

function trybZastosuj() {
  const t = trybAktualny() || 'marka', k = t === 'agencja' ? 'a' : 'm';
  document.body.setAttribute('data-tryb', t);
  document.querySelectorAll('[data-m]').forEach(el => { const v = el.getAttribute('data-' + k); if (v !== null) { el.innerHTML = v; delete el.dataset.lista; } });
  if (typeof bpbPytaniaNaListe === 'function') bpbPytaniaNaListe();
  document.querySelectorAll('[data-phm]').forEach(el => { const v = el.getAttribute('data-ph' + k); if (v !== null) el.placeholder = v; });
  const ma = !!trybAktualny();
  document.querySelectorAll('.tryb-seg-btn').forEach(el => el.classList.toggle('on', ma && el.dataset.tryb === t));
  if (window.ProfileSwitcher && typeof ProfileSwitcher.renderSwitcher === 'function' && document.getElementById('cfProfileSwitcher')) ProfileSwitcher.renderSwitcher('cfProfileSwitcher');
  if (typeof zastosujPlaceholderyAwatara === 'function') zastosujPlaceholderyAwatara();
}
function trybUstaw(t, zapisz) {
  const el = document.getElementById('tryb'); if (!el) return;
  el.value = t; trybZastosuj();
  if (zapisz) {
    saveFields(true, currentView);
    // Tryb zapisujemy od razu, nie po debounce - klik w dialogu musi byc trwaly.
    clearTimeout(serverSaveTimer);
    fetch(TOOL_API + '&action=save', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ data: collectFieldData(), states: states }) })
      .then(r => { if (!r.ok) console.warn('[Biblia] Zapis trybu nieudany:', r.status); })
      .catch(e => console.warn('[Biblia] Zapis trybu:', e));
  }
}
/* Przelacznik swiata: Marka / Agencja. Tryb zyje w profilu, wiec przelaczenie = przejscie
   na profil z tego trybu; gdy takiego nie ma - nowy profil w tym trybie. */
function trybPrzelacz(t) {
  const obecny = trybAktualny();
  if (obecny === t) return;
  const inne = (window.ProfileSwitcher && ProfileSwitcher.profilesByTryb) ? ProfileSwitcher.profilesByTryb(t) : [];
  const pusty = !getFieldVal('s1_odbiorcy') && !getFieldVal('s1_iter3') && !getFieldVal('s1_kto') && !getFieldVal('s2_przed') && !getFieldVal('s8_nazwa');
  if (pusty && !obecny) { trybUstaw(t, true); trybBramaZamknij(); return; }
  trybDialog(t, pusty);
}
function trybDialog(t, pusty) {
  let d = document.getElementById('trybDialog');
  if (!d) { d = document.createElement('div'); d.id = 'trybDialog'; d.className = 'tryb-brama'; document.body.appendChild(d); }
  const nazwa = TRYB_NAZWY[t];
  const inne = (window.ProfileSwitcher && ProfileSwitcher.profilesByTryb) ? ProfileSwitcher.profilesByTryb(t) : [];
  let karty = '';
  inne.slice(0, 3).forEach(p => {
    karty += '<button type="button" class="tryb-karta" onclick="document.getElementById(\'trybDialog\').style.display=\'none\'; ProfileSwitcher.switchTo(' + p.profile_id + ')">'
      + '<span class="tryb-karta-t">Przejdź na profil: ' + fgEsc(p.name) + '</span>'
      + '<span class="tryb-karta-d">Istniejący profil w trybie ' + nazwa.toLowerCase() + ' - ten profil zostaje bez zmian.</span></button>';
  });
  karty += '<button type="button" class="tryb-karta" onclick="document.getElementById(\'trybDialog\').style.display=\'none\'; ProfileSwitcher.showCreateModal(\'' + t + '\')">'
    + '<span class="tryb-karta-t">Załóż nowy profil: ' + nazwa + '</span>'
    + '<span class="tryb-karta-d">Ten profil zostaje bez zmian. Nowy dostaje pustą Biblię w trybie ' + nazwa.toLowerCase() + '.</span></button>';
  karty += '<button type="button" class="tryb-karta" onclick="document.getElementById(\'trybDialog\').style.display=\'none\'; trybUstaw(\'' + t + '\', true)">'
    + '<span class="tryb-karta-t">Zmień tryb TEGO profilu na: ' + nazwa + '</span>'
    + '<span class="tryb-karta-d">' + (pusty ? 'Profil jest pusty, więc nic nie tracisz.' : 'Treści zostają, ale podpowiedzi i sposób pisania AI zmienią się dla całego profilu.') + '</span></button>';
  d.innerHTML = '<div class="tryb-brama-box"><div class="fg-eyebrow">Przełączasz na: ' + nazwa + '</div>'
    + '<h2 class="tryb-brama-t">Co robimy?</h2>'
    + '<p class="tryb-brama-p">Tryb należy do profilu. Możesz przejść na profil z tego świata, założyć nowy albo zmienić tryb obecnego.</p>'
    + '<div class="tryb-karty tryb-karty-lista">' + karty + '</div>'
    + '<button type="button" class="tryb-anuluj" onclick="document.getElementById(\'trybDialog\').style.display=\'none\'">Anuluj</button></div>';
  d.style.display = 'flex';
}

function trybBramaPokaz() { const b = document.getElementById('trybBrama'); if (b) b.style.display = 'flex'; }
function trybBramaZamknij() { const b = document.getElementById('trybBrama'); if (b) b.style.display = 'none'; navigateTo('s1'); const p = document.getElementById('mainContent'); if (p) p.scrollTop = 0; }
/* Po wczytaniu danych: brak trybu + pusta Nisza = brama; brak trybu + dane = cicho marka. */
function trybPoWczytaniu() {
  if (typeof serverLoaded !== 'undefined' && !serverLoaded) { trybZastosuj(); return; }
  if (trybAktualny()) { trybZastosuj(); const b = document.getElementById('trybBrama'); if (b) b.style.display = 'none'; return; }
  const pusto = !getFieldVal('s1_odbiorcy') && !getFieldVal('s1_iter3') && !getFieldVal('s1_kto') && !getFieldVal('s2_przed') && !getFieldVal('s8_nazwa');
  if (pusto) { trybZastosuj(); trybBramaPokaz(); }
  else { const el = document.getElementById('tryb'); if (el) el.value = 'marka'; trybZastosuj(); const b = document.getElementById('trybBrama'); if (b) b.style.display = 'none'; }
}

/* ═══ JĘZYK TREŚCI ═══════════════════════════════════════════════════════════
   Przypisany do profilu, nie do pojedynczej generacji (decyzja autorki 03.09).
   Biblię kursant wypełnia po polsku - to tylko kontekst. Ustawienie mówi, w jakim
   języku ma WYCHODZIĆ treść: tematy, hooki, scenariusze, opisy.
   Zapis idzie tym samym torem co tryb: ukryte pole .field-input -> rekord `biblia`. */
/* `po` to gotowa forma odmieniona - sklejanie koncowki dawalo "po polskiu". */
const BPB_JEZYKI = {
  pl: { etykieta: 'PL', nazwa: 'polski',     wlasna: 'polski',  po: 'po polsku'     },
  en: { etykieta: 'EN', nazwa: 'angielski',  wlasna: 'English', po: 'po angielsku'  },
  de: { etykieta: 'DE', nazwa: 'niemiecki',  wlasna: 'Deutsch', po: 'po niemiecku'  },
  es: { etykieta: 'ES', nazwa: 'hiszpański', wlasna: 'Español', po: 'po hiszpańsku' }
};
function jezykAktualny() {
  const el = document.getElementById('jezyk');
  const v = el ? String(el.value || '').toLowerCase() : '';
  return BPB_JEZYKI[v] ? v : 'pl';
}
function jezykZastosuj() {
  const k = jezykAktualny();
  const txt = document.getElementById('cfJezykText');
  // W Biblii chip stoi zawsze - to tutaj język się ustawia, więc musi być gdzie kliknąć.
  if (txt) txt.textContent = BPB_JEZYKI[k].etykieta;
  const pill = document.getElementById('cfJezykPill');
  if (pill) pill.classList.toggle('is-obcy', k !== 'pl');
  document.body.setAttribute('data-jezyk', k);
  const nota = document.getElementById('jezykNotaDna');
  if (nota) nota.innerHTML = jezykNotaDnaHtml(k);
}
/* Podpowiedź przy DNA głosu. Decyzja autorki: przy obcym języku NIE skracamy analizy
   do opisu cech - prosimy o próbki w tym języku, bo każdy język ma zwroty, których nie
   da się przełożyć wprost, a chodzi o to, żeby brzmiało naturalnie. */
function jezykNotaDnaHtml(k) {
  if (k === 'pl') return '';
  const j = BPB_JEZYKI[k];
  return '<div class="jezyk-nota"><b>Ten profil generuje ' + j.po + '.</b> '
    + 'Wklej próbki tekstów <b>' + j.po + '</b> - własne albo twórców, którzy z Tobą rezonują. '
    + 'Polskie próbki dadzą polski rytm przełożony na obcy język, a to słychać od pierwszego zdania. '
    + 'Jeśli piszesz do konkretnego regionu, dopisz to niżej - inaczej mówi się do Niemca z Bawarii, inaczej do Austriaka.</div>';
}
function jezykUstaw(k, zapisz) {
  const el = document.getElementById('jezyk'); if (!el) return;
  el.value = BPB_JEZYKI[k] ? k : 'pl';
  jezykZastosuj();
  jezykPopRysuj();
  if (zapisz) { saveFields(true, currentView); }
}
function jezykRegionZapisz(v) {
  const el = document.getElementById('jezyk_region'); if (!el) return;
  el.value = String(v || '').slice(0, 400);
  saveFields(false, currentView);
}
function jezykPopRysuj() {
  const pop = document.getElementById('jezykPop'); if (!pop) return;
  const k = jezykAktualny();
  const reg = (document.getElementById('jezyk_region') || {}).value || '';
  let h = '<div class="tryb-pop-t">Język generowanych treści</div>';
  Object.keys(BPB_JEZYKI).forEach(kod => {
    const j = BPB_JEZYKI[kod];
    h += '<button type="button" class="tryb-opt' + (kod === k ? ' on' : '') + '" onclick="jezykUstaw(\'' + kod + '\', true)">'
       + '<span class="tryb-opt-n">' + j.wlasna + (kod === 'pl' ? ' (domyślnie)' : '') + '</span>'
       + '<span class="tryb-opt-d">Tematy, hooki, scenariusze i opisy wychodzą ' + j.po + '</span></button>';
  });
  if (k !== 'pl') {
    h += '<div class="jezyk-region-w"><label class="tryb-pop-t" style="margin-top:10px;font-size:11.5px;">Odmiana regionalna i slang <span style="font-weight:400;color:var(--text-muted)">(opcjonalnie)</span></label>'
       + '<textarea class="field-textarea jezyk-region-t" rows="2" placeholder="np. niemiecki austriacki, luźno, bez Sie - piszę do właścicieli studiów w Wiedniu" '
       + 'onchange="jezykRegionZapisz(this.value)">' + (reg.replace(/</g, '&lt;')) + '</textarea></div>';
  }
  h += '<div class="tryb-pop-h">Biblię wypełniasz po polsku - to kontekst dla AI. Zmieniamy tylko język tego, co wychodzi.</div>';
  pop.innerHTML = h;
}
function jezykPopPrzelacz() {
  const pop = document.getElementById('jezykPop'); if (!pop) return;
  const otwarty = pop.classList.contains('show');
  if (!otwarty) jezykPopRysuj();
  pop.classList.toggle('show', !otwarty);
}
document.addEventListener('click', function(e) {
  const pop = document.getElementById('jezykPop');
  if (!pop || !pop.classList.contains('show')) return;
  if (e.target.closest('#jezykPop') || e.target.closest('#cfJezykPill') || e.target.closest('#jezykOtworz')) return;
  pop.classList.remove('show');
});

function saveFields(showIndicator, sectionId) {
  // Always sync current avatar slot to prefixed hidden inputs
  if (currentAvatarTyp) saveAvatarSlot();
  if (sectionId === 's5' || !sectionId) odznakiTypowAwatara();
  const data = collectFieldData();
  // Save to localStorage (instant cache)
  try { localStorage.setItem(STORAGE_KEY, JSON.stringify(data)); } catch(e) {}
  // Save to server (debounced)
  serverSave();
  // Show indicator
  if (showIndicator && sectionId) {
    const ind = document.getElementById('saved-' + sectionId);
    if (ind) {
      ind.classList.add('show');
      clearTimeout(saveTimer);
      saveTimer = setTimeout(() => ind.classList.remove('show'), 1800);
    }
  }
}

// ═══════════════════════════════════════════════════════════
// STYL NAGRYWANIA SELECTOR
// ═══════════════════════════════════════════════════════════
function selectStyl(secId, btn) {
  // 3-state cycle: none → selected → dominant → none
  const container = document.getElementById(secId + '_styl_opts');
  if (!container) return;
  if (btn.classList.contains('dominant')) {
    // dominant → deselect
    btn.classList.remove('dominant', 'selected');
  } else if (btn.classList.contains('selected')) {
    // selected → dominant (remove dominant from others first)
    container.querySelectorAll('.styl-opt.dominant').forEach(b => {
      b.classList.remove('dominant');
      b.classList.add('selected');
    });
    btn.classList.add('dominant');
  } else {
    // none → selected
    btn.classList.add('selected');
  }
  // Serialize to hidden input as JSON
  const hiddenInput = document.getElementById(secId + '_styl_nagrywania');
  if (hiddenInput) {
    const selected = [], dominant = [];
    container.querySelectorAll('.styl-opt').forEach(b => {
      if (b.classList.contains('dominant')) dominant.push(b.dataset.val);
      else if (b.classList.contains('selected')) selected.push(b.dataset.val);
    });
    hiddenInput.value = JSON.stringify({ selected, dominant });
  }
  saveFields(true, secId);
}

function restoreStylOpts(secId) {
  const hiddenInput = document.getElementById(secId + '_styl_nagrywania');
  const container = document.getElementById(secId + '_styl_opts');
  if (!hiddenInput || !container) return;
  const raw = hiddenInput.value;
  if (!raw) return;
  let state;
  try { state = JSON.parse(raw); } catch(e) {
    // legacy single-value fallback
    state = { selected: [], dominant: [raw] };
  }
  container.querySelectorAll('.styl-opt').forEach(btn => {
    const v = btn.dataset.val;
    btn.classList.remove('selected', 'dominant');
    if ((state.dominant || []).includes(v)) btn.classList.add('dominant');
    else if ((state.selected || []).includes(v)) btn.classList.add('selected');
  });
}

// ═══════════════════════════════════════════════════════════
// S8 CHIPS - TYP OFERTY
// ═══════════════════════════════════════════════════════════
function toggleS8Chip(btn) {
  btn.classList.toggle('active');
  // Show/hide "Inne" text field
  const inneActive = !!document.querySelector('#s8_typ_chips .s8-chip[data-val="Inne"].active, .s8-chip-inne.active');
  const inneWrap = document.getElementById('s8_inne_wrap');
  if (inneWrap) inneWrap.style.display = inneActive ? 'block' : 'none';
  s8BuildTypValue();
  saveFields(true, 's8');
}

function updateS8InneVal() {
  s8BuildTypValue();
  saveFields(false, 's8');
}

function s8BuildTypValue() {
  const selected = Array.from(document.querySelectorAll('.s8-chip.active'))
    .map(b => {
      if (b.dataset.val === 'Inne') {
        const txt = (document.getElementById('s8_inne_text')?.value || '').trim();
        return txt ? 'Inne: ' + txt : 'Inne';
      }
      return b.dataset.val;
    });
  document.getElementById('s8_typ').value = selected.join(', ');
}

function restoreS8Chips() {
  const hidden = document.getElementById('s8_typ');
  if (!hidden || !hidden.value) return;
  const rawVal = hidden.value;
  // Extract "Inne: ..." if present
  const inneMatch = rawVal.match(/Inne:\s*([^,]+)/);
  if (inneMatch) {
    const inneInput = document.getElementById('s8_inne_text');
    if (inneInput) inneInput.value = inneMatch[1].trim();
    const inneWrap = document.getElementById('s8_inne_wrap');
    if (inneWrap) inneWrap.style.display = 'block';
  }
  const vals = rawVal.split(',').map(v => v.trim()).filter(Boolean);
  document.querySelectorAll('.s8-chip').forEach(btn => {
    const v = btn.dataset.val;
    const match = v === 'Inne' ? vals.some(x => x === 'Inne' || x.startsWith('Inne:')) : vals.includes(v);
    btn.classList.toggle('active', match);
  });
}

// ── S8 File upload ──
function s8HandleFileSelect(input) {
  const file = input.files[0];
  if (file) s8ReadFile(file);
}

function s8HandleFileDrop(e) {
  e.preventDefault();
  document.getElementById('s8FileDrop').classList.remove('drag');
  const file = e.dataTransfer.files[0];
  if (file) s8ReadFile(file);
}

function s8ReadFile(file) {
  const ext = (file.name.split('.').pop() || '').toLowerCase();
  if (ext !== 'txt' && ext !== 'docx') { s8SetLabel('Obsługiwane formaty: .txt, .docx'); return; }
  s8SetLabel('Czytam plik...');
  const fd = new FormData(); fd.append('action', 'tekst'); fd.append('plik', file);
  fetch('/content-forge/api/awatar-import.php?pid=' + (sessionStorage.getItem('ybb_active_profile_id') || '0'), { method: 'POST', credentials: 'same-origin', body: fd })
    .then(r => r.json()).then(j => { if (!j.ok) throw new Error(j.error || 'Nie udało się odczytać pliku.'); s8ShowPreview(file.name, j.tekst); })
    .catch(e => s8SetLabel(e.message || 'Nie udało się odczytać pliku.'));
}
function s8SetLabel(t) { const l = document.getElementById('s8FileDropLabel'); if (l) l.textContent = t; }

function s8ShowPreview(name, text) {
  document.getElementById('s8FileName').innerHTML = '<svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg> ' + name;
  document.getElementById('s8FilePreview').value = text;
  document.getElementById('s8FilePreviewWrap').style.display = 'block';
  document.getElementById('s8FileDropLabel').textContent = 'Kliknij lub przeciągnij plik (.txt, .docx)';
}

function s8ClearFile() {
  document.getElementById('s8FilePreviewWrap').style.display = 'none';
  document.getElementById('s8FilePreview').value = '';
  document.getElementById('s8FileName').textContent = '';
  document.getElementById('s8FileInput').value = '';
  document.getElementById('s8FileDropLabel').textContent = 'Kliknij lub przeciągnij plik (.txt, .docx)';
}

// ═══════════════════════════════════════════════════════════
// AVATAR TYP SELECTOR (S05)
// ═══════════════════════════════════════════════════════════
const AVATAR_PLACEHOLDERY_TRYB = {
  marka: {
    f: { s5_imie:'np. Kasia, Marta, Anna, Ewa...', s5_wiek:'np. 43 lata, księgowa, dwoje dzieci, trzecia dieta w tym roku', s5_bol:'np. Waga wraca po każdej diecie, badania bez zmian, lekarz mówi „jedz mniej"...', s5_marzenie:'np. Jeść normalnie z rodziną bez liczenia i lęku, zobaczyć w badaniach, że działa', s5_blokada:'np. Brak czasu na gotowanie, „próbowałam wszystkiego", wstyd, że znowu nie wyszło', s5_online:'np. Instagram, grupy o IO, YouTube wieczorem', s5_media:'np. Podcasty o zdrowiu kobiet, profile dietetyczek, poradniki o insulinooporności', s5_pain_l1:'np. „Znowu przytyłam po diecie” · „Lekarz mówi jedz mniej” · „Nie mam siły po obiedzie”', s5_pain_l2:'np. wstyd przy stole, złość na własne ciało, zazdrość o koleżanki, którym „jakoś wychodzi”', s5_pain_l3:'np. „Może ze mną jest coś nie tak” · lęk, że już zawsze tak będzie · potrzeba bycia w kontroli', s5_jezyk:'np. „Robię wszystko jak trzeba i nic” · „Trzecia dieta w tym roku” · „Znowu jojo”', s5_zlota:'np. Kupuje spokój, że ten efekt zostanie - nie kolejną dietę' },
    m: { s5_imie:'np. Piotr, Michał, Tomek, Marek...', s5_wiek:'np. 47 lat, przedstawiciel handlowy, dużo jazdy, jedzenie na stacjach', s5_bol:'np. Brzuch rośnie, energia siada po obiedzie, lekarz straszy cukrzycą...', s5_marzenie:'np. Wrócić do formy sprzed dziesięciu lat bez siłowni pięć razy w tygodniu', s5_blokada:'np. „Diety są dla kobiet", brak czasu, nie umie gotować, wstydzi się zapytać', s5_online:'np. YouTube, Facebook, fora o bieganiu', s5_media:'np. Podcasty o zdrowiu mężczyzn, kanały o treningu po 40', s5_pain_l1:'np. „Po obiedzie zasypiam za biurkiem” · „Brzuch rośnie, choć jem to samo”', s5_pain_l2:'np. wstyd, że nie daje rady z tym sam, strach przed słowem cukrzyca', s5_pain_l3:'np. lęk, że nie zobaczy dzieci dorosłych · potrzeba bycia sprawnym, nie „chorym”', s5_jezyk:'np. „Ja nie mam czasu na diety” · „Kiedyś to zrzucałem w tydzień”', s5_zlota:'np. Kupuje sprawność i spokój w badaniach - nie „odchudzanie”' },
    u: { s5_imie:'np. Alex, K., inicjały...', s5_wiek:'np. 35-50 lat, konkretny problem zdrowotny albo zawodowy, po kilku nieudanych próbach', s5_bol:'np. Zna problem, próbowało się już kilku rzeczy, nic nie zostało na dłużej...', s5_marzenie:'np. Efekt, który zostanie - bez ciągłej walki', s5_blokada:'np. Brak zaufania po nieudanych próbach, cena, brak czasu', s5_online:'np. Google, YouTube, grupy tematyczne', s5_media:'np. Podcasty, profile ekspertów, poradniki', s5_pain_l1:'np. jak opisuje problem swoimi słowami, co próbowało się już zrobić', s5_pain_l2:'np. frustracja, wstyd, samotność z problemem', s5_pain_l3:'np. najgłębszy lęk i to, czego chce naprawdę', s5_jezyk:'np. dosłowne zwroty, jakich używa', s5_zlota:'np. co naprawdę kupuje, niezależnie od tego, co mówi' }
  },
  agencja: {
    f: { s5_imie:'np. Agnieszka, Kasia, Beata...', s5_wiek:'np. 41 lat, właścicielka salonu kosmetycznego z 3 pracownicami, sama robi zabiegi i odpisuje na wiadomości', s5_bol:'np. Wiadomości na IG i telefon między zabiegami, klientki nie doczekują odpowiedzi, wolne terminy w środku tygodnia...', s5_marzenie:'np. Pełny grafik bez ciągłego patrzenia w telefon, wieczór bez odpisywania', s5_blokada:'np. „Moje klientki chcą rozmawiać ze mną", brak czasu na wdrożenie, złe doświadczenie z agencją, która obiecała i zniknęła', s5_online:'np. Instagram, grupy branżowe dla salonów, YouTube', s5_media:'np. Profile innych salonów, szkolenia zabiegowe, grupy o prowadzeniu salonu', s5_pain_l1:'np. „Odpisuję na IG między zabiegami” · „Wtorki i środy stoją puste” · „Klientka nie doczekała odpowiedzi”', s5_pain_l2:'np. zmęczenie, poczucie, że nigdy nie kończy pracy, złość na siebie za nieodpisane wiadomości', s5_pain_l3:'np. lęk, że salon istnieje tylko dzięki niej · pragnienie wieczoru bez telefonu · status właścicielki, nie pracownicy', s5_jezyk:'np. „Nie mam kiedy odpisywać” · „One chcą rozmawiać ze mną” · „Środek tygodnia to dramat”', s5_zlota:'np. Kupuje pełny grafik bez patrzenia w telefon - nie „bota”' },
    m: { s5_imie:'np. Marek, Tomek, Krzysiek...', s5_wiek:'np. 48 lat, właściciel warsztatu z 4 mechanikami, sam odbiera telefon spod auta', s5_bol:'np. Telefon dzwoni 30 razy dziennie z tym samym pytaniem, klienci jadą do konkurencji, gdy nie odbierze...', s5_marzenie:'np. Warsztat, który działa, gdy on leży pod autem - i obiad bez telefonu w ręce', s5_blokada:'np. „Nie znam się na tym", „bot odstraszy klientów", zły zakup programu 5 lat temu, brak czasu', s5_online:'np. Facebook, YouTube, grupy branżowe mechaników', s5_media:'np. Kanały o diagnostyce, grupy o prowadzeniu warsztatu, targi branżowe', s5_pain_l1:'np. „Telefon dzwoni 30 razy dziennie z tym samym” · „Odbieram spod auta” · „Klient pojechał obok, bo nie odebrałem”', s5_pain_l2:'np. złość, że jest zakładnikiem telefonu, wstyd przed rodziną za obiady z telefonem, zmęczenie', s5_pain_l3:'np. lęk, że warsztat stanie bez niego · pragnienie dwóch tygodni urlopu · status szefa, nie chłopaka od wszystkiego', s5_jezyk:'np. „Nie mam rąk do odbierania” · „Ludzie dzwonią o to samo” · „Bot to nie dla moich klientów”', s5_zlota:'np. Kupuje warsztat, który działa, gdy on leży pod autem - nie „system AI”' },
    u: { s5_imie:'np. właściciel, szef, inicjały...', s5_wiek:'np. 35-55 lat, właściciel firmy usługowej 2-10 osób, sam robi robotę i sam ogarnia klientów', s5_bol:'np. Traci klientów albo godziny przez coś powtarzalnego, co dałoby się zrobić raz...', s5_marzenie:'np. Firma, która nie stoi, gdy on jest zajęty', s5_blokada:'np. Brak zaufania do „marketingu", zły zakup w przeszłości, brak czasu na wdrożenie', s5_online:'np. Facebook, Google, grupy branżowe', s5_media:'np. Branżowe kanały, targi, polecenia od kolegów z branży', s5_pain_l1:'np. jak opisuje problem firmy swoimi słowami, co już próbował', s5_pain_l2:'np. złość, zmęczenie, wstyd przed rodziną, poczucie bycia zakładnikiem firmy', s5_pain_l3:'np. lęk, że firma nie istnieje bez niego · pragnienie kontroli i wolności · status', s5_jezyk:'np. dosłowne zwroty z jego branży', s5_zlota:'np. co naprawdę kupuje - spokój, czas, firmę, która działa bez niego' }
  }
};
const AVATAR_PLACEHOLDERS = AVATAR_PLACEHOLDERY_TRYB.marka;
function zastosujPlaceholderyAwatara() {
  const t = (typeof trybAktualny === 'function' && trybAktualny() === 'agencja') ? 'agencja' : 'marka';
  const typ = (typeof currentAvatarTyp !== 'undefined' && currentAvatarTyp) ? currentAvatarTyp : 'u';
  const ph = AVATAR_PLACEHOLDERY_TRYB[t][typ] || {};
  Object.keys(ph).forEach(id => { const el = document.getElementById(id); if (el) el.placeholder = ph[id]; });
}


const AVATAR_FIELDS = ['s5_imie','s5_wiek','s5_bol','s5_marzenie','s5_blokada','s5_online','s5_media','s5_pain_l1','s5_pain_l2','s5_pain_l3','s5_jezyk','s5_zlota'];
let currentAvatarTyp = '';

/* #138 (Kinga, 15.10): sloty awatarow per typ to ukryte inputy tworzone w locie. Po odswiezeniu
   strony nie bylo ich w DOM, wiec applyFieldData ich nie wypelnialo, kafelki pokazywaly "pusty",
   a pierwszy zapis (collectFieldData zbiera tylko to, co jest w DOM) kasowal je z serwera.
   Tworzymy komplet 3 x 12 od razu - przed wczytaniem danych. */
function zapewnijSlotyAwatara() {
  const box = document.getElementById('fields-s5'); if (!box) return;
  ['u','f','m'].forEach(t => AVATAR_FIELDS.forEach(id => {
    const pid = id.replace('s5_', 's5_' + t + '_');
    if (document.getElementById(pid)) return;
    const h = document.createElement('input');
    h.type = 'hidden'; h.id = pid; h.className = 'field-input';
    box.appendChild(h);
  }));
}

// Save current avatar fields into prefixed keys (e.g. s5_f_imie, s5_m_bol)

/* Odznaka na kafelku typu: ile pol ma dany awatar (dane z pol z prefiksem typu). */
function odznakiTypowAwatara() {
  ['u','f','m'].forEach(t => {
    const el = document.getElementById('atc-stan-' + t); if (!el) return;
    let n = 0;
    AVATAR_FIELDS.forEach(id => {
      const pref = document.getElementById(id.replace('s5_', 's5_' + t + '_'));
      let v = pref ? pref.value : '';
      if (!v && currentAvatarTyp === t) { const live = document.getElementById(id); v = live ? live.value : ''; }
      if (v && v.trim()) n++;
    });
    const total = AVATAR_FIELDS.length;
    el.className = 'atc-stan' + (n === 0 ? ' pusty' : (n >= 8 ? ' pelny' : ' czesciowy'));
    el.textContent = n === 0 ? 'pusty' : (n >= 8 ? 'wypełniony' : n + ' z ' + total + ' pól');
  });
}

function saveAvatarSlot() {
  if (!currentAvatarTyp) return;
  zapewnijSlotyAwatara();
  AVATAR_FIELDS.forEach(id => {
    const el = document.getElementById(id);
    // Also set a hidden-style prefixed field for persistence
    const prefixedId = id.replace('s5_', 's5_' + currentAvatarTyp + '_');
    let hidden = document.getElementById(prefixedId);
    if (!hidden) {
      hidden = document.createElement('input');
      hidden.type = 'hidden';
      hidden.id = prefixedId;
      hidden.className = 'field-input';
      document.getElementById('fields-s5').appendChild(hidden);
    }
    hidden.value = el ? el.value : '';
  });
}

// Load avatar fields from prefixed keys
function loadAvatarSlot(typ) {
  AVATAR_FIELDS.forEach(id => {
    const el = document.getElementById(id);
    const prefixedId = id.replace('s5_', 's5_' + typ + '_');
    const hidden = document.getElementById(prefixedId);
    if (el) el.value = hidden ? hidden.value : '';
  });
}

function selectAvatarTyp(typ, silent) {
  // Save current avatar slot before switching
  if (currentAvatarTyp && currentAvatarTyp !== typ) {
    saveAvatarSlot();
  }

  ['f','m','u'].forEach(t => {
    document.getElementById('atc-' + t)?.classList.remove('selected-f','selected-m','selected-u');
  });
  const card = document.getElementById('atc-' + typ);
  if (card) card.classList.add('selected-' + typ);

  const avatarCard = document.getElementById('avatar-card-s5');
  if (avatarCard) {
    avatarCard.classList.remove('typ-f','typ-m','typ-u');
    avatarCard.classList.add('typ-' + typ);
  }

  const ph = (AVATAR_PLACEHOLDERY_TRYB[(typeof trybAktualny === 'function' && trybAktualny() === 'agencja') ? 'agencja' : 'marka'] || AVATAR_PLACEHOLDERS)[typ];
  if (ph) {
    Object.entries(ph).forEach(([id, text]) => {
      const el = document.getElementById(id);
      if (el) el.placeholder = text;
    });
  }

  // Load this avatar slot's data
  // #138: pierwszy wybor typu (stary awatar bez typu) nie czysci wpisanych pol, jesli slot typu jest pusty -
  // pola przechodza do tego typu.
  const slotMaDane = AVATAR_FIELDS.some(id => { const h = document.getElementById(id.replace('s5_', 's5_' + typ + '_')); return h && h.value.trim(); });
  if (currentAvatarTyp !== typ && (currentAvatarTyp || slotMaDane)) {
    loadAvatarSlot(typ);
  }

  currentAvatarTyp = typ;
  const hidden = document.getElementById('s5_avatar_typ');
  if (hidden) hidden.value = typ;
  if (!silent) saveFields(true, 's5');
  odznakiTypowAwatara();
}

function restoreAvatarTyp(data) {
  // Restore all avatar slots from saved data (prefixed hidden inputs are restored by loadFields)
  const typ = data['s5_avatar_typ'];
  if (typ && ['f','m','u'].includes(typ)) {
    currentAvatarTyp = typ;
    selectAvatarTyp(typ, true);
  }
}

// ═══════════════════════════════════════════════════════════
// PAIN DRILL COPY (S05)
// ═══════════════════════════════════════════════════════════
function copyPainDrillBiblia() {
  const l1 = document.getElementById('s5_pain_l1')?.value || '';
  const l2 = document.getElementById('s5_pain_l2')?.value || '';
  const l3 = document.getElementById('s5_pain_l3')?.value || '';
  const text = `PAIN DRILL - S05 Biblia Personal Brandu\n\nPoziom 1 - Co mówi klient:\n${l1 || '-'}\n\nPoziom 2 - Co czuje:\n${l2 || '-'}\n\nPoziom 3 - Czego nie powie wprost:\n${l3 || '-'}`;
  try {
    navigator.clipboard.writeText(text).then(() => showDrillFb());
  } catch(e) {
    const ta = document.createElement('textarea');
    ta.value = text; ta.style.position = 'fixed'; ta.style.opacity = '0';
    document.body.appendChild(ta); ta.select();
    document.execCommand('copy'); document.body.removeChild(ta);
    showDrillFb();
  }
}

function showDrillFb() {
  const fb = document.getElementById('painDrillFb');
  if (!fb) return;
  fb.classList.add('show');
  setTimeout(() => fb.classList.remove('show'), 2000);
}

// ═══════════════════════════════════════════════════════════
// SIDEBAR RENDER
// ═══════════════════════════════════════════════════════════
function renderSidebar() {
  const nav = document.getElementById('sidebarNav');
  if (!nav) return;
  let h = '';
  SECTIONS.forEach(sec => {
    const state = states[sec.id] === 'closed' ? 'closed' : 'active';
    const isView = sec.id === currentView;
    if (SEC_GRUPY[sec.id]) h += '<div class="sidebar-section is-inline">' + SEC_GRUPY[sec.id] + '</div>';
    const stan = state === 'closed' ? '<span class="mode-stan stan-zamknieta" title="Sekcja zamknięta">' + SEC_STAN_ZAMKNIETA + '</span>'
               : state === 'locked' ? '<span class="mode-stan stan-zablokowana" title="Sekcja zablokowana">' + SEC_STAN_ZABLOKOWANA + '</span>' : '';
    h += '<div class="mode-card sec-nav-item state-' + state + (isView ? ' active is-active-view' : '') + '" tabindex="0" role="button" onclick="navigateTo(\'' + sec.id + '\')" onkeydown="if(event.key===\'Enter\'||event.key===\' \'){event.preventDefault();navigateTo(\'' + sec.id + '\')}">'
       + '<div class="mode-icon" aria-hidden="true">' + (SEC_IKONY[sec.id] || '') + '</div>'
       + '<div class="mode-info"><div class="mode-name">' + sec.name + '</div><div class="mode-tag">' + sec.tag + '</div></div>'
       + '<span class="mode-num">' + SEC_NUM[sec.id] + '</span>' + stan + '</div>';
  });
  nav.innerHTML = h;
  updateProgress();
}

function navigateTo(secId) {
  // Hide all panels
  document.querySelectorAll('.section-panel').forEach(p => p.classList.remove('visible'));
  // Show target
  const panel = document.getElementById('panel-' + secId);
  if (panel) {
    panel.classList.add('visible');
    document.getElementById('mainContent').scrollTop = 0;
  }
  currentView = secId;
  try { localStorage.setItem('bpb_view', secId); } catch(e) {}
  renderSidebar();
  if (secId === 's3' && typeof fgPokrycie === 'function') fgPokrycie();
}

// ═══════════════════════════════════════════════════════════
// SECTION STATE MANAGEMENT
// ═══════════════════════════════════════════════════════════
function showUnlockConfirm(secId) {
  document.getElementById('uc-' + secId).classList.add('show');
}
function hideUnlockConfirm(secId) {
  document.getElementById('uc-' + secId).classList.remove('show');
}

function activateSection(secId) {
  states[secId] = 'active';
  saveStates();
  // Hide lock overlay
  const locked = document.getElementById('locked-' + secId);
  if (locked) locked.style.display = 'none';
  // Show fields & actions
  const fields = document.getElementById('fields-' + secId);
  const actions = document.getElementById('actions-' + secId);
  if (fields)  { fields.style.display = 'block'; fields.classList.add('gold-sweep'); }
  if (actions) actions.style.display = 'flex';
  // Update panel class
  const panel = document.getElementById('panel-' + secId);
  if (panel) {
    panel.classList.remove('state-locked', 'state-closed');
    panel.classList.add('state-active');
  }
  renderSidebar();
  updateSectionTag(secId);
}

function closeSection(secId) {
  states[secId] = 'closed';
  saveStates();
  const now = new Date().toLocaleDateString('pl-PL', { day:'numeric', month:'long', year:'numeric' });
  const stamp = document.getElementById('stamp-' + secId);
  if (stamp) stamp.textContent = now;
  const panel = document.getElementById('panel-' + secId);
  if (panel) {
    panel.classList.remove('state-active', 'state-locked');
    panel.classList.add('state-closed', 'close-seal');
    setTimeout(() => panel.classList.remove('close-seal'), 700);
  }
  updateSectionTag(secId);
  renderSidebar();
}

function reopenSection(secId) {
  states[secId] = 'active';
  saveStates();
  const panel = document.getElementById('panel-' + secId);
  if (panel) {
    panel.classList.remove('state-closed', 'state-locked');
    panel.classList.add('state-active');
  }
  updateSectionTag(secId);
  renderSidebar();
}

/* Klik w pole zamknietej sekcji (pola maja pointer-events:none, wiec klik laduje na kontenerze):
   pokazujemy, GDZIE jest odblokowanie, zamiast milczec. */
document.addEventListener('click', function (e) {
  const f = e.target && e.target.closest ? e.target.closest('.section-panel.state-closed .section-fields') : null;
  if (!f) return;
  const panel = f.closest('.section-panel');
  const stamp = panel ? panel.querySelector('.closed-stamp') : null;
  if (!stamp) return;
  stamp.classList.remove('pulsuj'); void stamp.offsetWidth; stamp.classList.add('pulsuj');
  stamp.scrollIntoView({ behavior: 'smooth', block: 'center' });
});

function updateSectionTag(secId) {
  const tag = document.getElementById('tag-' + secId);
  if (!tag) return;
  const state = states[secId];
  if (state === 'closed') {
    tag.textContent = '✓ Zamknięta';
  } else {
    const sec = SECTIONS.find(s => s.id === secId);
    if (sec) tag.textContent = sec.lesson;
  }
}

// Restore closed stamps on load
function restoreStamps() {
  SECTIONS.forEach(sec => {
    if (states[sec.id] === 'closed') {
      const panel = document.getElementById('panel-' + sec.id);
      if (panel) {
        panel.classList.remove('state-active', 'state-locked');
        panel.classList.add('state-closed');
      }
      const locked = document.getElementById('locked-' + sec.id);
      if (locked) locked.style.display = 'none';
      const fields = document.getElementById('fields-' + sec.id);
      const actions = document.getElementById('actions-' + sec.id);
      if (fields)  fields.style.display = 'block';
      if (actions) actions.style.display = 'flex';
      updateSectionTag(sec.id);
    } else if (states[sec.id] === 'active') {
      const panel = document.getElementById('panel-' + sec.id);
      if (panel) {
        panel.classList.remove('state-locked', 'state-closed');
        panel.classList.add('state-active');
      }
      const locked = document.getElementById('locked-' + sec.id);
      if (locked && sec.id !== 's1') locked.style.display = 'none';
      const fields = document.getElementById('fields-' + sec.id);
      const actions = document.getElementById('actions-' + sec.id);
      if (fields && sec.id !== 's1')  fields.style.display = 'block';
      if (actions && sec.id !== 's1') actions.style.display = 'flex';
      updateSectionTag(sec.id);
    }
  });
}

// ═══════════════════════════════════════════════════════════
// PROGRESS
// ═══════════════════════════════════════════════════════════
function bpbRawZFormularza() {
  const raw = {};
  document.querySelectorAll('.section-fields textarea, .section-fields input, .section-fields select').forEach(el => { if (el.id && el.type !== 'checkbox') raw[el.id] = el.value; });
  try { raw.tryb = trybAktualny() || ''; } catch(e) {}
  return raw;
}
function updateProgress() {
  // Jedna miara w calym systemie: rdzen 16 pol (biblia-rdzen.js) + Historia jako warstwa 2.
  const t1 = document.getElementById('overallText'), t2 = document.getElementById('overallPola'), bar = document.getElementById('overallBar');
  if (window.bibliaRdzenStan) {
    const st = bibliaRdzenStan(bpbRawZFormularza());
    if (bar) bar.style.width = st.procent + '%';
    if (t1) t1.textContent = st.rdzen.gotowa ? 'Rdzeń: ' + st.rdzen.max + ' z ' + st.rdzen.max + ' - gotowa do pracy' : 'Rdzeń: ' + st.rdzen.pelne + ' z ' + st.rdzen.max + ' pól';
    if (t2) t2.textContent = 'Historia: ' + st.historia.pelne + ' z ' + st.historia.max + ' - im dokładniej, tym lepsze treści';
    bpbRdzenOznacz();
    return;
  }
  const closed = SECTIONS.filter(s => states[s.id] === 'closed').length;
  const pct = Math.round((closed / 7) * 100);
  if (bar) bar.style.width = pct + '%';
  if (t1) t1.textContent = closed + ' z 7 sekcji domkniętych';
}
/* Odznaki "rdzen" przy polach i podpis warstwy pod naglowkiem sekcji - raz, po zbudowaniu DOM. */
function bpbRdzenOznacz() {
  if (window._bpbOznaczono || !window.BIBLIA_RDZEN) return;
  window._bpbOznaczono = true;
  const M = window.BIBLIA_RDZEN;
  M.rdzen.forEach(p => {
    if (p.s === 's3') return; // trzy nazwy filarow: jedna nota pod naglowkiem sekcji zamiast trzech odznak obok "kregoslupa"
    [p.k].concat(p.alt || []).forEach(k => {
      const el = document.getElementById(k); if (!el) return;
      const grp = el.closest('.field-group'); const lab = grp ? grp.querySelector('.field-label') : null;
      if (lab && !lab.querySelector('.rdzen-badge')) lab.insertAdjacentHTML('beforeend', ' <span class="rdzen-badge" title="Jedno z 16 pól, z których pisze każde narzędzie">rdzeń</span>');
    });
  });
  const podpis = (sid, html) => { const d = document.querySelector('#panel-' + sid + ' .section-desc'); if (d && !(d.nextElementSibling && d.nextElementSibling.classList.contains('sec-warstwa'))) d.insertAdjacentHTML('afterend', '<div class="sec-warstwa">' + html + '</div>'); };
  podpis('s2', '<b>Warstwa 2.</b> ' + M.historia.opis);
  try { bpbFilarPiguly(); } catch(e) {}
  try { fgWznow(); } catch(e) {}
  Object.keys(M.poglebienia).forEach(sid => {
    const d = M.poglebienia[sid];
    const maRdzen = M.rdzen.some(p => p.s === sid);
    podpis(sid, sid === 's3'
      ? '<b>Rdzeń Biblii:</b> nazwy pierwszych trzech filarów. <b>Pogłębienie</b> (tematy i proporcje) - odblokowuje: ' + d.odblokowuje + '.'
      : (maRdzen ? '<b>Rdzeń</b> (pola z odznaką) + <b>pogłębienie</b>' : '<b>Pogłębienie</b>') + ' - odblokowuje: ' + d.odblokowuje + '.');
  });
}

// ═══════════════════════════════════════════════════════════
// LIVE TEMPLATES
// ═══════════════════════════════════════════════════════════
function updateNiszaTemplate() {
  const kto = (document.getElementById('s1_kto') || {}).value || '', co = (document.getElementById('s1_co') || {}).value || '', dz = (document.getElementById('s1_dzieki') || {}).value || '';
  setSlot('tpl_kto', kto.trim(), '[KOMU]');
  setSlot('tpl_co', co.trim(), '[OSIĄGNĄĆ WYNIK]');
  setSlot('tpl_dzieki', dz.trim(), '[USŁUGA]');
  const full = 'Pomagam ' + (kto.trim() || '[komu]') + ' ' + (co.trim() || '[wynik]') + ' dzięki ' + (dz.trim() || '[usługa]');
  const niche = document.getElementById('topbarNiche');
  const wybrana = (document.getElementById('s1_iter3') || {}).value || '';
  if (niche) {
    if (wybrana.trim()) { niche.textContent = wybrana.trim().replace(/^[„"]|["”]$/g, ''); niche.className = 'topbar-niche has-value'; }
    else if (kto || co || dz) { niche.textContent = full; niche.className = 'topbar-niche has-value'; }
    else { niche.textContent = 'Uzupełnij Niszę - Twoja oferta w jednym zdaniu pojawi się tutaj'; niche.className = 'topbar-niche'; }
  }
  triggerSave('s1');
}

function updateCertaintyTemplate() {
  setSlot('cs_kim',   document.getElementById('s7_kim').value.trim(),   '[KIM]');
  setSlot('cs_komu',  document.getElementById('s7_komu').value.trim(),  '[KOMU]');
  setSlot('cs_co',    document.getElementById('s7_co').value.trim(),    '[CO]');
  setSlot('cs_dowod', document.getElementById('s7_dowod').value.trim(), '[DOWÓD]');
  triggerSave('s7');
}

function setSlot(id, val, placeholder) {
  const el = document.getElementById(id);
  if (!el) return;
  el.textContent = val || placeholder;
  el.className = 'tpl-slot' + (val ? ' filled' : '');
}

// ═══════════════════════════════════════════════════════════
// NAME CHANGE
// ═══════════════════════════════════════════════════════════
/* Forma gramatyczna tworcy - jedna nadrzedna regula dla WSZYSTKICH generatorow (idzie linia w kontekscie AI).
   Imie tylko PODPOWIADA (koncowka -a = zenska, poza znanymi wyjatkami; nazwa marki = uniwersalna) - decyzja
   zawsze widoczna w trzech chipach i do zmiany jednym klikiem. */
function formaZgadnij(imie) {
  const calosc = String(imie || '').trim();
  if (!calosc) return '';
  if (/studio|agencja|brand|team|lab|media|group|company|sp\.|s\.c\./i.test(calosc)) return 'neutralna';
  const slowo = calosc.split(/\s+/)[0].toLowerCase();
  const meskieNaA = ['kuba', 'barnaba', 'kosma', 'bonawentura', 'sasza', 'ilja', 'nikita'];
  return (slowo.endsWith('a') && meskieNaA.indexOf(slowo) === -1) ? 'zenska' : 'meska';
}
function formaUstaw(v, zapisz) {
  const f = document.getElementById('forma'); if (!f) return;
  f.value = v || '';
  document.querySelectorAll('#formaChips .s8-chip').forEach(ch => ch.classList.toggle('active', ch.dataset.val === f.value));
  if (zapisz) saveFields(true, 's1');
}
function onNameChange(val, doSave = true) {
  const f = document.getElementById('forma');
  if (f && !f.value) formaUstaw(formaZgadnij(val), false);
  if (doSave) triggerSave(currentView);
}

// ═══════════════════════════════════════════════════════════
// AUTOSAVE TRIGGER
// ═══════════════════════════════════════════════════════════
function triggerSave(secId) {
  saveFields(true, secId);
}

// Bind all field inputs to autosave
function bindFieldSave() {
  document.querySelectorAll('.field-input, .field-textarea').forEach(el => {
    el.addEventListener('input', function() {
      // Find which section this belongs to
      const panel = this.closest('.section-panel');
      const secId = panel ? panel.dataset.id : null;
      triggerSave(secId);
    });
  });
}

// ═══════════════════════════════════════════════════════════
// EXPORT PER SECTION
// ═══════════════════════════════════════════════════════════
function getFieldVal(id) {
  const el = document.getElementById(id);
  return el ? el.value.trim() : '';
}

function getStylText(secId) {
  const raw = getFieldVal(secId + '_styl_nagrywania');
  if (!raw) return '';
  let state;
  try { state = JSON.parse(raw); } catch(e) { return raw; }
  const labels = { podcast: 'Podcast', homeshots: 'Ujęcia z domu', minivlog: 'Mini-vlog', raw: 'Surowo, bez wygładzania' };
  const parts = [];
  (state.dominant || []).forEach(v => parts.push((labels[v] || v) + ' (dominujący ★)'));
  (state.selected || []).forEach(v => parts.push(labels[v] || v));
  return parts.join(', ');
}

function getSectionText(secId) {
  const name = document.getElementById('topbarName').value.trim() || '[TWOJE IMIĘ]';
  let txt = '';
  switch(secId) {
    case 's1':
      txt = `# SEKCJA 01 / NISZA
# ${name} · AI Personal Brand System

## Mikronisza (kto + palący ból):
${getFieldVal('s1_odbiorcy')}

## Dowód, że są pieniądze:
${getFieldVal('s1_dowod')}

## Jedna usługa i wynik:
${getFieldVal('s1_transformacja')}

## Oferta w jednym zdaniu (wersje):
Akcent ból: ${getFieldVal('s1_iter1')}
Akcent wynik: ${getFieldVal('s1_iter2')}
WYBRANA: ${getFieldVal('s1_iter3') || ('Pomagam ' + getFieldVal('s1_kto') + ' ' + getFieldVal('s1_co') + ' dzięki ' + getFieldVal('s1_dzieki'))}

## Cztery elementy wsparcia:
Obietnica: ${getFieldVal('s1_obietnica')}
Gwarancja: ${getFieldVal('s1_gwarancja')}
Dowód / wstępna oferta: ${getFieldVal('s1_dowod_wynik')}
Unikatowość: ${getFieldVal('s1_unikat')}

## Skąd przychodzę:
${getFieldVal('s1_skad')}`;
      break;
    case 's2':
      txt = `# SEKCJA 02 / DNA I BACKSTORY
# ${name} · AI Personal Brand System

## 01 · Scena startowa + kotwica czasu:
${getFieldVal('s2_przed')}

## 02 · Ból i jego koszt:
${getFieldVal('s2_bol')}

## 03 · Co czuję - i czego nie mówię na głos:
${getFieldVal('s2_emocje')}

## 04 · Prawdziwy temat:
${getFieldVal('s2_temat')}

## 05 · Punkt zwrotny:
${getFieldVal('s2_przelom')}

## 06 · Proces (kroki):
${getFieldVal('s2_proces')}
Mechanizm: ${getFieldVal('s2_mechanizm')}

## 07 · Wynik + lekcja:
${getFieldVal('s2_wyniki')}

## 08 · Kiedyś / teraz + misja:
${getFieldVal('s2_perspektywa')}
${getFieldVal('s2_misja')}`;
      break;
    case 's3': {
      const fLines = [];
      for (let fi = 1; fi <= 7; fi++) {
        const nazwa = getFieldVal('s3_f' + fi + '_nazwa');
        if (!nazwa) continue;
        const pct = getFieldVal('s3_f' + fi + '_pct');
        const tematy = getFieldVal('s3_f' + fi + '_tematy');
        fLines.push(`## Filar ${fi}${pct ? ' (' + pct + '%)' : ''}: ${nazwa}\n${tematy}`);
      }
      const styl3 = getStylText('s3');
      txt = `# SEKCJA 07 / FILARY CONTENTU\n# ${name} · AI Personal Brand System\n\n` + fLines.join('\n\n') + (styl3 ? `\n\n## Styl nagrywania:\n${styl3}` : '');
      break;
    }
    case 's4':
      txt = `# SEKCJA 03 / ZNAK ROZPOZNAWCZY
# ${name} · AI Personal Brand System

## Znak firmowy:
Ubiór: ${getFieldVal('s4_sig_ubior')}
Dodatki: ${getFieldVal('s4_sig_dodatki')}
Makijaż i fryzura: ${getFieldVal('s4_sig_wyglad')}
Gest: ${getFieldVal('s4_sig_gest')}
Dźwięk: ${getFieldVal('s4_sig_dzwiek')}
Detal w grafikach: ${getFieldVal('s4_sig_grafika')}

## Paleta kolorów:
${getFieldVal('s4_kolory')}

## Styl wizualny:
${getFieldVal('s4_styl')}

## Mój Signature Element:
${getFieldVal('s4_signature')}

## Powtarzalny element kadru:
${getFieldVal('s4_kadr')}

## Styl nagrywania:
${getStylText('s4')}

## Czym NIE jestem:
1. ${getFieldVal('s4_nie1')}
2. ${getFieldVal('s4_nie2')}
3. ${getFieldVal('s4_nie3')}`;
      break;
    case 's5':
      const avatarTypLabels = { f: 'Kobieta', m: 'Mężczyzna', u: 'Ogólny / uniwersalny' };
      const avatarTyp = getFieldVal('s5_avatar_typ');
      txt = `# SEKCJA 04 / AVATAR KLIENTA
# ${name} · AI Personal Brand System
${avatarTyp ? `\n## Typ avatara: ${avatarTypLabels[avatarTyp] || avatarTyp}` : ''}

## Imię avatara: ${getFieldVal('s5_imie')}
## Wiek i sytuacja: ${getFieldVal('s5_wiek')}

## Główny ból / frustracja:
${getFieldVal('s5_bol')}

## Marzenie / cel:
${getFieldVal('s5_marzenie')}

## Co jej przeszkadza:
${getFieldVal('s5_blokada')}

## Gdzie spędza czas online: ${getFieldVal('s5_online')}
## Co czyta / słucha / ogląda: ${getFieldVal('s5_media')}

## Język klienta (cytaty):
${getFieldVal('s5_jezyk')}

## Złota zasada (co naprawdę kupuje):
${getFieldVal('s5_zlota')}`;
      break;
    case 's7':
      txt = `# SEKCJA 05 / TWOJA WIARYGODNOŚĆ
# ${name} · AI Personal Brand System

## Moje zdanie pewności:
Jestem ${getFieldVal('s7_kim')} i pomagam ${getFieldVal('s7_komu')} osiągnąć ${getFieldVal('s7_co')}. Wiem to, bo ${getFieldVal('s7_dowod')}.

## Moja najodważniejsza opinia:
${getFieldVal('s7_opinia')}

## Mój głos - jak komunikuję:
${getFieldVal('s7_glos')}`;
      break;
    case 's8':
      txt = `# SEKCJA 06 / OFERTA
# ${name} · AI Personal Brand System

## Fundament oferty
Nazwa: ${getFieldVal('s8_nazwa')}
Typ: ${getFieldVal('s8_typ')}
Dla kogo: ${getFieldVal('s8_dla_kogo')}
Czas trwania / format: ${getFieldVal('s8_czas')}

## Transformacja
Stan PRZED (punkt wyjścia klienta):
${getFieldVal('s8_przed')}

Stan PO (wynik):
${getFieldVal('s8_po')}

Deliverables (co dostajesz):
${getFieldVal('s8_deliverables')}

Unikalny mechanizm:
${getFieldVal('s8_mechanizm')}

## Sprzedaż
Główna obiekcja klienta: ${getFieldVal('s8_obiekcja')}
CTA: ${getFieldVal('s8_cta')}
Cena: ${getFieldVal('s8_cena')}`;
      break;
  }
  return txt;
}

function copySection(secId) {
  const txt = getSectionText(secId);
  const btn = document.getElementById('copy-' + secId);
  navigator.clipboard.writeText(txt).then(() => {
    btn.textContent = '✓ Skopiowano!';
    btn.classList.add('copied');
    setTimeout(() => {
      btn.textContent = '<svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg> Kopiuj sekcję do AI';
      btn.classList.remove('copied');
    }, 2200);
  }).catch(() => {
    // Fallback
    const ta = document.createElement('textarea');
    ta.value = txt;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    btn.textContent = '✓ Skopiowano!';
    btn.classList.add('copied');
    setTimeout(() => {
      btn.textContent = '<svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/></svg> Kopiuj sekcję do AI';
      btn.classList.remove('copied');
    }, 2200);
  });
}

// ═══════════════════════════════════════════════════════════
// EXPORT ALL
// ═══════════════════════════════════════════════════════════
function exportAll() {
  const name = document.getElementById('topbarName').value.trim() || '[TWOJE IMIĘ]';
  const date = new Date().toLocaleDateString('pl-PL', { day:'numeric', month:'long', year:'numeric' });
  let full = `# ════════════════════════════════════════════
# BIBLIA PERSONAL BRANDU
# ${name}
# Content Forge · Biblia marki
# Wygenerowano: ${date}
# ════════════════════════════════════════════

`;
  SECTIONS.forEach(sec => {
    full += getSectionText(sec.id) + '\n\n';
    full += '─────────────────────────────────────────\n\n';
  });
  full += `# INSTRUKCJA DLA AI
# Powyższy dokument to moja Biblia Personal Brandu.
# Używaj go jako kontekstu dla wszystkich zadań content marketingowych.
# Pisz posty, bio, opisy i komunikaty zgodne z moją niszą, avatarem i głosem.
# Content Forge · Biblia marki`;

  const btn = document.getElementById('btnExportAll');
  navigator.clipboard.writeText(full).then(() => {
    btn.textContent = '✓ Skopiowano całą Biblię!';
    btn.classList.add('copied');
    setTimeout(() => {
      btn.textContent = '<svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1-4l-4-4m0 0L8 3m4-4v12"/></svg> Eksportuj do AI';
      btn.classList.remove('copied');
    }, 3000);
  }).catch(() => {
    const ta = document.createElement('textarea');
    ta.value = full;
    document.body.appendChild(ta);
    ta.select();
    document.execCommand('copy');
    document.body.removeChild(ta);
    btn.textContent = '✓ Skopiowano!';
    btn.classList.add('copied');
    setTimeout(() => {
      btn.textContent = '<svg class="pi-a" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" pathLength="1" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1-4l-4-4m0 0L8 3m4-4v12"/></svg> Eksportuj do AI';
      btn.classList.remove('copied');
    }, 3000);
  });
}

// ═══════════════════════════════════════════════════════════
// INIT
// ═══════════════════════════════════════════════════════════
async function init() {
  if (typeof trybZastosuj === 'function') trybZastosuj();
  bpbNaglowkiJakCF();
  bpbPytaniaNaListe();
  // Step 1: Load from localStorage first (instant, no flicker)
  loadStates();
  loadFields();
  restoreStamps();
  renderSidebar();
  bindFieldSave();

  // Restore live templates
  updateNiszaTemplate();
  updateCertaintyTemplate();

  // Bind template inputs
  ['s1_kto','s1_co','s1_dzieki'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', updateNiszaTemplate);
  });
  ['s7_kim','s7_komu','s7_co','s7_dowod'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('input', updateCertaintyTemplate);
  });

  // Sekcja startowa: z adresu (?sekcja=), inaczej ostatnio ogladana, inaczej Nisza
  let sekcjaStart = (new URLSearchParams(location.search).get('sekcja') || location.hash.slice(1));
  if (!/^s[1-9]$/.test(sekcjaStart)) { try { sekcjaStart = localStorage.getItem('bpb_view') || ''; } catch(e) {} }
  if (!/^s[1-9]$/.test(sekcjaStart) || !document.getElementById('panel-' + sekcjaStart)) sekcjaStart = 's1';
  navigateTo(sekcjaStart);

  // Step 2: Try loading from server (async, non-blocking)
  const serverResult = await serverLoad();

  if (serverResult && serverResult.exists) {
    // Server has data - use it (it's the source of truth)
    serverLoaded = true;
    applyStates(serverResult.states);
    applyFieldData(serverResult.data);
    // Update localStorage cache
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(serverResult.data));
      localStorage.setItem(STATES_KEY, JSON.stringify(serverResult.states));
    } catch(e) {}
    // Re-render with server data
    restoreStamps();
    renderSidebar();
    updateNiszaTemplate();
    updateCertaintyTemplate();
    navigateTo(currentView);
    serverLoaded = true;
    if (typeof bpbKoniecLadowania === 'function') bpbKoniecLadowania();
  } else {
    // Server is empty - check if localStorage has data to migrate
    const localData = localStorage.getItem(STORAGE_KEY);
    const localStates = localStorage.getItem(STATES_KEY);
    if (localData) {
      // Migrate localStorage → server (one-time)
      try {
        const data = JSON.parse(localData);
        const st = localStates ? JSON.parse(localStates) : states;
        fetch(TOOL_API + '&action=save', {
          method: 'POST',
          credentials: 'same-origin',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ data: data, states: st })
        }).catch(() => {});
      } catch(e) {}
    }
    serverLoaded = true;
    if (typeof trybPoWczytaniu === 'function') trybPoWczytaniu();
    // Pusty serwer to tez koniec wczytywania - ekran musi zejsc tak samo.
    if (typeof bpbKoniecLadowania === 'function') bpbKoniecLadowania();
  }
}

init();
</script>
<!-- styl przeniesiony do head (anty-FOUC) -->
<script src="/assets/js/profile-switcher.js?v=11"></script>
<script src="/assets/js/powiadomienia.js?v=1"></script>
<script src="/assets/js/glosowka.js?v=1"></script>
<script>ProfileSwitcher.init({
  containerId: 'cfProfileSwitcher',
  getTryb: function(){ return (typeof trybAktualny === 'function') ? (trybAktualny() || 'marka') : ''; },
  onSwitch: function() {
    window.location.reload();
  }
}).then(function(){ if (typeof trybZastosuj === 'function') trybZastosuj(); });</script>
<script src="/assets/js/streak-ping.js" data-tool="biblia"></script>
<script src="/assets/js/feedback-widget.js" data-tool="biblia"></script>

<!-- tokeny jasnego motywu przeniesione do head - definicja w body malowala pierwsza klatke ciemnymi wartosciami -->
<!-- motyw przeniesiony do wspolnego topbara (app-chrome) -->
<script>
const BPB_IKONA_SLONCE  = '<svg class=\'pi-a\' width=\'16\' height=\'16\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' aria-hidden=\'true\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' pathLength=\'1\' d=\'M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z\'/></svg>';
const BPB_IKONA_KSIEZYC = '<svg class=\'pi-a\' width=\'16\' height=\'16\' viewBox=\'0 0 24 24\' fill=\'none\' stroke=\'currentColor\' aria-hidden=\'true\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' pathLength=\'1\' d=\'M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z\'/></svg>';
(function(){
  window.CHROME = {
    tryb: function(t){ trybPrzelacz(t); },
    jezyk: function(){ jezykPopPrzelacz(); },
    powiadomienia: function(){ if (typeof pwPrzelacz === 'function') pwPrzelacz(); },
    dna: function(){ window.location.assign('/content-forge/?start=dna'); },
    profil: function(){ window.location.assign('/content-forge/?start=profil'); },
    tour: function(){ bTourStart(); },
    theme: function(){ if (window.bpbThemePrzelacz) bpbThemePrzelacz(); }
  };
  var KEY='cf_theme';
  function apply(mode){
    document.documentElement.setAttribute('data-theme', mode);
    var ic=document.getElementById('themeIcon');
    // Te same ikony co w Content Forge - innerHTML, bo to znacznik, nie znak.
    if(ic) ic.innerHTML = mode==='dark' ? BPB_IKONA_SLONCE : BPB_IKONA_KSIEZYC;
  }
  var saved=null;
  try{saved=localStorage.getItem(KEY);}catch(e){}
  apply(saved==='light'?'light':'dark');
  window.bpbThemePrzelacz = function(){ var cur=document.documentElement.getAttribute('data-theme')==='light'?'dark':'light'; try{localStorage.setItem(KEY,cur);}catch(e){} apply(cur); };
  // Klik obsluguje onclick z topbara (CHROME.theme) - drugi listener przelaczal motyw 2x i wygladalo, ze przycisk nie dziala.
})();
</script>


<!-- styl przeniesiony do head (anty-FOUC) -->


<!-- styl przeniesiony do head (anty-FOUC) -->
<script>
(function(){
  // Imie tworcy mieszka w sekcji 01 (pole jak kazde inne), nie w pasku bocznym.
  var imie=document.getElementById('topbarName');
  var slot=document.getElementById('slotImie');
  if(imie&&slot){ slot.appendChild(imie); imie.className='field-input'; imie.placeholder='np. Ola Nowak / Studio Lumen'; }
  var btn=document.getElementById('themeToggle');
  var actions=document.querySelector('.topbar-actions');
  if(btn&&actions) actions.appendChild(btn);
})();

/* Pola tekstowe dorastaja do zawartosci. Bez tego dluzsza odpowiedz
   konczyla sie ucieta linijka przy dolnej krawedzi - tekst tam byl,
   tylko nie bylo go widac ani po czym poznac, ze trzeba przewinac. */
function bpbDopasujWysokosc(pole){
  if(!pole) return;
  pole.style.height = 'auto';
  var docelowa = Math.min(pole.scrollHeight + 2, 340);
  pole.style.height = docelowa + 'px';
}
document.addEventListener('input', function(e){
  if(e.target && e.target.classList && e.target.classList.contains('field-textarea')){
    bpbDopasujWysokosc(e.target);
  }
});
window.addEventListener('load', function(){
  document.querySelectorAll('.field-textarea').forEach(bpbDopasujWysokosc);
});
/* Po wczytaniu danych z serwera wysokosci trzeba przeliczyc jeszcze raz. */
window.bpbPrzeliczWysokosci = function(){
  document.querySelectorAll('.field-textarea').forEach(bpbDopasujWysokosc);
};


/* Zdania opisuja to, co realnie sie dzieje przy otwieraniu Biblii.
   Ta sama mechanika co w Content Forge: jedno zdanie na raz, kropki
   pokazuja, ile jest etapow i na ktorym jestesmy. */
const BPB_ZDANIA = [
  'Otwieram Twoją Biblię...',
  'Sprawdzam, które sekcje masz już zamknięte...',
  'Wczytuję niszę, filary i avatara...',
  'Układam wszystko na swoim miejscu...'
];
let _bpbLicznik = null;

function bpbStartLadowania(){
  const el = document.getElementById('bpbLadowanieTekst');
  const kroki = document.getElementById('bpbLadowanieKroki');
  if(!el || !kroki) return;
  function rysuj(akt){
    let h = '';
    for(let k = 0; k < BPB_ZDANIA.length; k++){
      h += '<span class="loading-krok' + (k === akt ? ' jest' : (k < akt ? ' bylo' : '')) + '"></span>';
    }
    kroki.innerHTML = h;
  }
  let i = 0;
  rysuj(0);
  clearInterval(_bpbLicznik);
  _bpbLicznik = setInterval(function(){
    i = (i + 1) % BPB_ZDANIA.length;
    el.style.opacity = '0';
    setTimeout(function(){ el.textContent = BPB_ZDANIA[i]; el.style.opacity = '1'; rysuj(i); }, 300);
  }, 1600);
}

function bpbKoniecLadowania(){
  clearInterval(_bpbLicznik);
  const w = document.getElementById('bpbLadowanie');
  if(w) w.classList.add('zniknij');
}
bpbStartLadowania();
/* Bezpiecznik: gdyby wczytywanie utknelo, ekran i tak schodzi po pieciu
   sekundach. Lepiej pokazac puste pola niz zablokowac narzedzie. */
setTimeout(bpbKoniecLadowania, 5000);

</script>

<script>
(function(){
  try {
    var pid = sessionStorage.getItem('ybb_active_profile_id') || '0';
    fetch('/tool-api.php?action=load&tool=voice_dna&pid=' + pid, { credentials: 'same-origin' })
      .then(function(r){ return r.json(); })
      .then(function(j){
        var d = j && j.ok && j.data ? j.data : null;
        var aktywne = false, nazwa = '';
        if (d && d.styles && d.styles.length && d.activeStyleIdx >= 0 && d.styles[d.activeStyleIdx] && d.styles[d.activeStyleIdx].combined_prompt) { aktywne = true; nazwa = d.styles[d.activeStyleIdx].name || ''; }
        else if (d && d.combined_prompt) { aktywne = true; }
        var kropka = document.getElementById('voiceDot'), tekst = document.getElementById('voiceText');
        if (!kropka || !tekst) return;
        kropka.className = 'bible-dot' + (aktywne ? '' : ' off'); tekst.className = 'bible-text' + (aktywne ? '' : ' off'); tekst.textContent = aktywne ? ('DNA głosu: ' + (nazwa || 'aktywne')) : 'Dodaj DNA głosu';
      }).catch(function(){});
  } catch(e) {}
})();
</script>
<script>
// Przewodnik po Biblii - ten sam mechanizm co w Content Forge.
var _bTour = null;
function bTourKroki() {
  return [
    { sel: '#sidebarNav', t: 'Siedem sekcji Biblii', d: 'Wypełniasz od Niszy w dół - a Filary składasz na końcu, jako syntezę całości. Z tych pól czyta każde narzędzie Content Forge.' },
    { sel: '.tryb-seg', t: 'Marka czy agencja', d: 'Przełącznik zmienia podpowiedzi i przykłady w całej Biblii - piszesz do klienta detalicznego albo do właściciela firmy z niszy.' },
    { sel: '.sidebar-cf-gora', t: 'Trzy pomieszczenia', d: 'Content Forge to produkcja treści, Profil to Twoja witryna. Wracasz tu jednym kliknięciem.' },
    { sel: '.btn-export-all', t: 'Eksport do AI', d: 'Kopiujesz całą Biblię jednym kliknięciem - np. do rozmowy z czatem. Generatory w środku czytają ją same, bez eksportu.' }
  ].filter(function(k){ return document.querySelector(k.sel); });
}
function bTourStart() {
  bTourStop(false);
  var kroki = bTourKroki();
  if (!kroki.length) return;
  _bTour = { kroki: kroki, i: 0 };
  document.body.insertAdjacentHTML('beforeend', '<div class="tour-spot" id="tourSpot"></div><div class="tour-dymek" id="tourDymek"></div>');
  bTourPokaz();
}
function bTourPokaz() {
  if (!_bTour) return;
  var k = _bTour.kroki[_bTour.i];
  var el = document.querySelector(k.sel);
  if (!el) { bTourDalej(); return; }
  try { el.scrollIntoView({ block: 'center', behavior: 'smooth' }); } catch(e) {}
  setTimeout(function(){
    if (!_bTour) return;
    var r = el.getBoundingClientRect();
    var spot = document.getElementById('tourSpot'), dym = document.getElementById('tourDymek');
    if (!spot || !dym) return;
    spot.style.left = (r.left - 6) + 'px'; spot.style.top = (r.top - 6) + 'px';
    spot.style.width = (r.width + 12) + 'px'; spot.style.height = (r.height + 12) + 'px';
    spot.style.borderRadius = (r.height <= 46 ? 999 : 14) + 'px';
    dym.innerHTML = '<div class="tour-t">' + k.t + '</div><div class="tour-d">' + k.d + '</div>'
      + '<div class="tour-akcje"><span class="tour-krok">' + (_bTour.i + 1) + ' / ' + _bTour.kroki.length + '</span>'
      + '<span style="display:flex;gap:8px;"><button class="tour-btn" onclick="bTourStop(true)">Pomiń</button>'
      + '<button class="tour-btn glowny" onclick="bTourDalej()">' + (_bTour.i + 1 === _bTour.kroki.length ? 'Zaczynam' : 'Dalej') + '</button></span></div>';
    var dt = r.bottom + 12, dl = Math.min(Math.max(12, r.left), window.innerWidth - 320);
    if (r.height > window.innerHeight * 0.55) { dl = Math.min(r.right + 14, window.innerWidth - 320); dt = Math.max(12, Math.min(r.top + 60, window.innerHeight - 200)); }
    else if (dt + 170 > window.innerHeight) { dt = Math.max(12, r.top - 180); }
    dym.style.top = dt + 'px'; dym.style.left = dl + 'px';
  }, 330);
}
function bTourDalej() {
  if (!_bTour) return;
  _bTour.i++;
  if (_bTour.i >= _bTour.kroki.length) { bTourStop(true); return; }
  bTourPokaz();
}
function bTourStop(zapis) {
  var a = document.getElementById('tourSpot'); if (a) a.remove();
  var b = document.getElementById('tourDymek'); if (b) b.remove();
  _bTour = null;
  if (zapis) {
    try {
      fetch('/tool-api.php?action=load&tool=onboarding&pid=0', { credentials: 'same-origin' }).then(function(r){ return r.json(); }).then(function(j){
        var d = (j.ok && j.exists && j.data) ? j.data : {};
        d.tourBibliaWidziany = true;
        return fetch('/tool-api.php?action=save&tool=onboarding&pid=0', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ data: d }) });
      }).catch(function(){});
    } catch(e) {}
  }
}
// Autostart raz - tylko dla osoby, ktora jeszcze przewodnika nie widziala.
setTimeout(function(){
  try {
    fetch('/tool-api.php?action=load&tool=onboarding&pid=0', { credentials: 'same-origin' }).then(function(r){ return r.json(); }).then(function(j){
      var d = (j.ok && j.exists && j.data) ? j.data : {};
      if (!d.tourBibliaWidziany) bTourStart();
    }).catch(function(){});
  } catch(e) {}
}, 1600);
<?php if ($bpbKartyIA): ?>
// ═══════════════════════════════════════════════════════════
// IMPORT KART PRACY Z INKUBATORA AGENCJI (sekcja 01, tylko kursanci)
// Zasada: NIGDY nie nadpisuje pola, w ktorym cos juz jest. Kolizje ladują
// na liscie z podgladem i osobnym guzikiem "Wstaw" - decyduje czlowiek.
// ═══════════════════════════════════════════════════════════
const KI_AWATAR = ['s5_imie','s5_wiek','s5_bol','s5_marzenie','s5_blokada','s5_online','s5_media','s5_pain_l1','s5_pain_l2','s5_pain_l3','s5_jezyk','s5_zlota'];
const KI_SEKCJE = { s1:'Nisza', s2:'Historia', s4:'Znak rozpoznawczy', s5:'Avatar Klienta', s7:'Twoja wiarygodność', s8:'Oferta' };
let _kiKolizje = null;

function kiMsg(html, klasa) {
  const el = document.getElementById('kiMsg'); if (!el) return;
  if (!html) { el.style.display = 'none'; el.innerHTML = ''; return; }
  el.style.display = 'block';
  el.className = 'ki-msg' + (klasa ? ' ' + klasa : '');
  el.innerHTML = html;
}

function kiEsc(s) {
  return String(s == null ? '' : s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
}

/** Slot awatara musi byc aktywny ZANIM cokolwiek wpiszemy w sekcje 04.
 *  selectAvatarTyp() przy zmianie typu wola loadAvatarSlot(), ktory czysci widoczne
 *  pola - gdyby padlo to w srodku petli, skasowaloby juz wstawione odpowiedzi.
 *  Domyslnie slot uniwersalny: karta 3.05 nie rozstrzyga plci awatara. */
function kiSlotAwatara(idki) {
  if (currentAvatarTyp) return;
  if (!idki.some(id => KI_AWATAR.indexOf(id) !== -1)) return;
  selectAvatarTyp('u', true);
}

/** Wstawia jedno pole. Zaklada, ze slot awatara jest juz ustawiony. */
function kiWstawPole(id, wartosc) {
  const el = document.getElementById(id);
  if (!el) return false;
  el.value = wartosc;
  if (typeof bpbDopasujWysokosc === 'function') bpbDopasujWysokosc(el);
  return true;
}

function kiDomknij(sekcje) {
  if (currentAvatarTyp) saveAvatarSlot();
  if (typeof updateNiszaTemplate === 'function') updateNiszaTemplate();
  if (typeof updateCertaintyTemplate === 'function') updateCertaintyTemplate();
  if (typeof fgPokrycie === 'function') fgPokrycie();
  saveFields(true, sekcje && sekcje.length === 1 ? sekcje[0] : 's1');
}

function kiWstawJedno(idx, btn) {
  const k = (_kiKolizje || [])[idx];
  if (!k) return;
  kiSlotAwatara([k.id]);
  if (!kiWstawPole(k.id, k.wartosc)) return;
  kiDomknij([k.id.slice(0, 2)]);
  if (btn) { btn.disabled = true; btn.textContent = 'Wstawione'; }
}

function kiRysujKolizje() {
  const box = document.getElementById('kiLista'); if (!box) return;
  if (!_kiKolizje || !_kiKolizje.length) { box.innerHTML = ''; return; }
  let h = '<div class="ki-opis" style="margin-top:4px;">Te pola są już wypełnione, więc zostają nietknięte. Podgląd tego, co siedzi w kartach - do wstawienia, jeśli chcesz:</div>';
  _kiKolizje.forEach((k, i) => {
    h += '<div class="ki-row"><div class="ki-row-top">'
       + '<span class="ki-pole">' + kiEsc(k.etykieta) + '</span>'
       + '<span class="ki-zrodlo">' + kiEsc(k.zrodlo) + '</span>'
       + '<button type="button" class="ki-mini" onclick="kiWstawJedno(' + i + ', this)">Wstaw</button>'
       + '</div><div class="ki-tresc">' + kiEsc(k.wartosc) + '</div></div>';
  });
  box.innerHTML = h;
}

/** Etykieta pola dla czlowieka - bierzemy ja z formularza, zeby nie dublowac slownika. */
function kiEtykieta(id) {
  const el = document.getElementById(id);
  const grupa = el && el.closest ? el.closest('.field-group') : null;
  const lab = grupa ? grupa.querySelector('.field-label') : null;
  const t = lab ? lab.textContent.trim() : '';
  return t || id;
}

async function kiZaciagnij() {
  const btn = document.getElementById('kiBtn');
  const pid = sessionStorage.getItem('ybb_active_profile_id') || '0';
  if (pid !== '0') {
    kiMsg('Karty pracy zaciągam tylko na Twoim własnym profilu. Ten profil opisuje cudzą markę - przełącz się na swój i kliknij ponownie.', 'blad');
    return;
  }
  if (btn) { btn.disabled = true; btn.textContent = 'Czytam karty...'; }
  kiMsg(''); _kiKolizje = null; kiRysujKolizje();
  try {
    const r = await fetch('/content-forge/api/karty-import.php?pid=0', { credentials: 'same-origin' });
    const j = await r.json().catch(() => ({}));
    if (!r.ok || !j.ok) throw new Error(j.error || ('Błąd ' + r.status));

    const pola = j.pola || {}, zrodla = j.zrodla || {};
    const klucze = Object.keys(pola);
    if (!klucze.length) {
      // To nie jest blad, tylko normalny stan na starcie programu - nie strasz czerwonym.
      kiMsg((j.kart
          ? 'Karty przeczytane: ' + j.kart + '. Nie ma w nich jeszcze nic, co pasuje do Biblii.'
          : 'Nie masz jeszcze zapisanych kart pracy.')
        + ' Te pola zaczynają się w Etapie 3 - przy niszy, awatarze klienta i ofercie. Wróć tu wtedy i kliknij ponownie.');
      return;
    }

    kiSlotAwatara(klucze);

    const wstawione = [], kolizje = [];
    klucze.forEach(id => {
      const el = document.getElementById(id);
      if (!el) return;
      const teraz = (el.value || '').trim();
      if (teraz === '') {
        if (kiWstawPole(id, pola[id])) wstawione.push(id);
      } else if (teraz !== String(pola[id]).trim()) {
        kolizje.push({ id: id, wartosc: pola[id], zrodlo: zrodla[id] || '', etykieta: kiEtykieta(id) });
      }
    });

    if (wstawione.length) kiDomknij(wstawione.map(x => x.slice(0, 2)));

    _kiKolizje = kolizje;
    kiRysujKolizje();

    const czesci = [];
    czesci.push('Karty przeczytane: ' + (j.kart || 0) + '.');
    if (wstawione.length) {
      // Rozbicie na sekcje: kursant od razu wie, gdzie zajrzec.
      const licz = {};
      wstawione.forEach(id => { const s = id.slice(0, 2); licz[s] = (licz[s] || 0) + 1; });
      const opis = Object.keys(licz).sort().map(s => (KI_SEKCJE[s] || s) + ' ' + licz[s]).join(', ');
      czesci.push('<strong>Wypełnione pola: ' + wstawione.length + '</strong> - zapisane (' + kiEsc(opis) + ').');
      // Sekcja zamknieta przyjmuje wpis, ale nie da sie w niej klikac - trzeba ja otworzyc.
      const zamkniete = [...new Set(wstawione.map(id => id.slice(0, 2)))]
        .filter(s => (typeof states === 'object' && states && states[s] === 'closed'))
        .map(s => KI_SEKCJE[s] || s);
      if (zamkniete.length) {
        czesci.push('Uwaga: ' + kiEsc(zamkniete.join(', ')) + ' - te sekcje masz zamknięte, więc treść tam wpadła, ale do edycji trzeba je otworzyć.');
      }
    } else {
      czesci.push('Wszystkie pasujące pola są już wypełnione.');
    }
    if (kolizje.length) czesci.push('Pominięte, bo już coś w nich jest: ' + kolizje.length + ' (lista niżej).');
    czesci.push('Przejrzyj i popraw - karty bywają skrótowe, a Biblia karmi każdy generator.');
    kiMsg(czesci.join(' '), wstawione.length ? 'ok' : null);
  } catch (e) {
    kiMsg(kiEsc(e.message || 'Nie udało się odczytać kart pracy.'), 'blad');
  } finally {
    if (btn) { btn.disabled = false; btn.textContent = 'Zaciągnij z kart pracy'; }
  }
}

// Na profilu klienckim import nie ma sensu - chowamy pudelko.
(function kiUkryjNaProfiluKlienta() {
  try {
    const box = document.getElementById('kiBox');
    if (box && (sessionStorage.getItem('ybb_active_profile_id') || '0') !== '0') box.style.display = 'none';
  } catch (e) {}
})();

<?php endif; ?>
</script>
</body>
</html>
