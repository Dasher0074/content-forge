/**
 * ProfileSwitcher — shared module for switching between brand profiles.
 * Include this script on any page that needs profile awareness.
 *
 * Usage:
 *   <script src="/assets/js/profile-switcher.js"></script>
 *   ProfileSwitcher.init({ onSwitch: () => reloadMyData() });
 *   const pid = ProfileSwitcher.getActiveId();
 */
const ProfileSwitcher = (function() {
  const STORAGE_KEY = 'ybb_active_profile_id';
  const API = '/tool-api.php';
  let profiles = [];
  let activeId = 0;
  let onSwitchCallback = null;
  let dropdownRendered = false;
  let _containerId = null;

  /**
   * Wybrany profil trzymamy w DWOCH miejscach: sessionStorage (bo stad czyta go
   * reszta narzedzi) i localStorage (bo to jedyne, co przezywa zamkniecie karty).
   *
   * Wczesniej byl tylko sessionStorage, a ten na telefonie znika, gdy przegladarka
   * uspi albo ubije karte. Konto wracalo wtedy po cichu na profil 0 - czyli na dane
   * sprzed wprowadzenia profili - i wygladalo to jak "zniknely mi dane klienta".
   * Zglosila to Karolina 06.09.
   */
  function czytajZapamietany() {
    let v = null;
    try { v = sessionStorage.getItem(STORAGE_KEY); } catch (e) {}
    if (v === null || v === '') {
      try { v = localStorage.getItem(STORAGE_KEY); } catch (e) {}
      // Odtwarzamy sesje, bo inne narzedzia siegaja wprost do sessionStorage.
      if (v) { try { sessionStorage.setItem(STORAGE_KEY, v); } catch (e) {} }
    }
    return v;
  }
  czytajZapamietany(); // odtworz od razu, zanim cokolwiek zapyta o profil

  function getActiveId() {
    if (activeId) return activeId;
    const stored = czytajZapamietany();
    return stored ? parseInt(stored) || 0 : 0;
  }

  function setActiveId(pid) {
    activeId = pid;
    try { sessionStorage.setItem(STORAGE_KEY, String(pid)); } catch (e) {}
    try { localStorage.setItem(STORAGE_KEY, String(pid)); } catch (e) {}
  }

  function clearToolCache() {
    const toolKeys = [
      'biblia_pb_v1', 'biblia_states_v1',
      'ai-filar-sessions', 'ai-filar-finder-v2', 'ai-filar-finder-v3',
      'profileAuditScorecard', 'profileAuditScorecard_live',
      'profileMakeoverData',
      'feedGridPlanner_v2', 'feedGridPlanner_slots',
      'aipbs_bible', 'ct_bible', 'content-forge-planner-v1',
      'ct_day_hooks', 'ct_forge_count', 'ct_forge_topics',
      'ct_history', 'ct_hook_tests', 'ct_post_scripts',
      'ct_post_status', 'ct_posts_count',
      'jjc-sequence-generator-data-v1',
      'ct_profil_wynik', 'ct_hist_stan'
    ];
    toolKeys.forEach(key => {
      try { localStorage.removeItem(key); } catch(e) {}
    });
  }

  async function loadProfiles() {
    try {
      const res = await fetch(API + '?action=profiles_list', { credentials: 'same-origin' });
      const json = await res.json();
      if (json.ok && json.profiles) {
        profiles = json.profiles;
        const ids = profiles.map(p => p.profile_id);
        if (!ids.includes(getActiveId())) {
          setActiveId(0);
        }
      }
    } catch(e) {
      profiles = [{ profile_id: 0, name: 'Moja Marka', color: '#C9A84C', is_own: true }];
    }
    return profiles;
  }

  function getActiveProfile() {
    return profiles.find(p => p.profile_id === getActiveId()) || profiles[0] || { profile_id: 0, name: 'Moja Marka', color: '#C9A84C' };
  }

  let getTrybCb = null;   // opcjonalnie: () => 'marka' | 'agencja' | '' - filtruje liste profili do biezacego trybu
  function trybProfilu(p) { return (p && p.tryb) ? p.tryb : 'marka'; }
  function biezacyTryb() { try { return getTrybCb ? (getTrybCb() || '') : ''; } catch(e) { return ''; } }
  function profilesByTryb(t) { return profiles.filter(p => trybProfilu(p) === t); }
  /* Profil wlasny (0) jest ZAWSZE na liscie - nie da sie go 'zgubic' przez filtr swiata. Reszta filtrowana po trybie. */
  function widoczneProfile() { return profiles; }

  function trybEtykieta(p) {
    if (!p || !p.tryb) return '';
    const t = p.tryb === 'agencja' ? 'AGENCJA' : 'MARKA';
    return `<span class="ps-tryb ps-tryb-${p.tryb}" title="${p.tryb === 'agencja' ? 'Profil niszowej agencji' : 'Marka osobista'}">${t}</span>`;
  }

  function renderOpcja(p) {
    return `
            <div class="ps-option ${p.profile_id === getActiveId() ? 'active' : ''}" data-pid="${p.profile_id}">
              <span class="ps-opt-main" onclick="ProfileSwitcher.switchTo(${p.profile_id})">
                <span class="ps-dot" style="background:${p.color}"></span>
                <span class="ps-option-name">${escHtml(p.name)}</span>
                ${trybEtykieta(p)}
                ${p.profile_id === getActiveId() ? '<span class="ps-check">✓</span>' : ''}
              </span>
              <span class="ps-opt-actions">
                <button class="ps-opt-btn" onclick="event.stopPropagation();ProfileSwitcher.showEditModal(${p.profile_id})" title="Edytuj nazwę i kolor">✏️</button>
                <button class="ps-opt-btn" onclick="event.stopPropagation();ProfileSwitcher.showResetConfirm(${p.profile_id})" title="Wyczyść dane tego profilu">🧹</button>
                ${p.profile_id > 0 ? `<button class="ps-opt-btn ps-opt-btn-del" onclick="event.stopPropagation();ProfileSwitcher.showDeleteConfirm(${p.profile_id})" title="Usuń">🗑️</button>` : ''}
              </span>
            </div>`;
  }

  /* Lista pokazuje ZAWSZE wszystkie profile - oba swiaty. Gdy sa profile z obu,
     dziela je naglowki grup; przelacznik swiata u gory to tylko skrot. */
  function renderGrupy() {
    const marka = profiles.filter(p => trybProfilu(p) !== 'agencja');
    const agencja = profiles.filter(p => trybProfilu(p) === 'agencja');
    const oba = marka.length && agencja.length;
    const grupa = (naglowek, lista) => (oba && lista.length ? '<div class="ps-grupa">' + naglowek + '</div>' : '') + lista.map(renderOpcja).join('');
    return grupa('Marka osobista', marka) + grupa('Agencja niszowa', agencja);
  }

  function renderSwitcher(containerId) {
    const container = document.getElementById(containerId);
    if (!container) return;
    _containerId = containerId;
    /* Karta z listy profili zyje w <body>, nie w pasku - patrz przypnijDoBody().
       Przy ponownym rysowaniu trzeba wiec posprzatac po poprzedniej, inaczej
       zostalaby sierota i na ekranie bylyby dwie. */
    const sierota = document.getElementById('psDropdown');
    if (sierota && sierota.parentElement === document.body) sierota.remove();

    const active = getActiveProfile();
    container.innerHTML = `
      <div class="ps-switcher" id="psSwitcher">
        <button class="ps-trigger" id="psTrigger" onclick="ProfileSwitcher.toggle()">
          <span class="ps-dot" style="background:${active.color}"></span>
          <span class="ps-name">${escHtml(active.name)}</span>
          ${trybEtykieta(active)}
          <span class="ps-arrow">▾</span>
        </button>
        <div class="ps-dropdown" id="psDropdown">
          ${renderGrupy()}
          <div class="ps-divider"></div>
          <div class="ps-option ps-add" onclick="ProfileSwitcher.showCreateModal()">
            <span class="ps-opt-main">
              <span class="ps-dot" style="background:var(--surface3,#333);font-size:10px;display:flex;align-items:center;justify-content:center;">+</span>
              <span class="ps-option-name">${biezacyTryb() === 'agencja' ? 'Dodaj profil agencji' : 'Dodaj profil klienta'}</span>
            </span>
          </div>
        </div>
      </div>
    `;
    dropdownRendered = true;
    przypnijDoBody();
  }

  /**
   * Lista profili musi wisiec POZA gornym paskiem.
   *
   * Na waskim ekranie pasek chipow jest kontenerem przewijania (overflow-x),
   * a taki kontener ucina wszystko, co z niego wystaje - lacznie z ta karta.
   * Efekt: przycisk "Moja Marka" dawal sie kliknac, ale nic sie nie pokazywalo,
   * wiec nie dalo sie przelaczyc na profil klienta. Zglosila to Karolina 06.09.
   * `position:fixed` tego nie ratuje (pasek ma backdrop-filter, ktory staje sie
   * ukladem odniesienia), dlatego karta idzie do <body> i jest ustawiana pod
   * przyciskiem przy kazdym otwarciu.
   */
  function przypnijDoBody() {
    const dd = document.getElementById('psDropdown');
    if (dd && dd.parentElement !== document.body) document.body.appendChild(dd);
  }

  function ustawPozycje() {
    const dd = document.getElementById('psDropdown');
    const tr = document.getElementById('psTrigger');
    if (!dd || !tr) return;
    const r = tr.getBoundingClientRect();
    const szer = Math.min(dd.offsetWidth || 260, window.innerWidth - 16);
    // Wyrownanie do prawej krawedzi przycisku, ale nigdy poza ekran.
    let lewo = Math.min(Math.max(r.right - szer, 8), window.innerWidth - szer - 8);
    dd.style.position = 'fixed';
    dd.style.top = Math.round(r.bottom + 6) + 'px';
    dd.style.left = Math.round(lewo) + 'px';
    dd.style.right = 'auto';
    dd.style.maxWidth = (window.innerWidth - 16) + 'px';
    dd.style.maxHeight = Math.max(180, window.innerHeight - r.bottom - 24) + 'px';
    dd.style.overflowY = 'auto';
  }

  function toggle() {
    const dd = document.getElementById('psDropdown');
    if (!dd) return;
    if (dd.classList.contains('open')) { dd.classList.remove('open'); return; }
    przypnijDoBody();
    dd.classList.add('open');
    ustawPozycje(); // dopiero po .open karta ma wymiary
  }

  function closeDropdown() {
    const dd = document.getElementById('psDropdown');
    if (dd) dd.classList.remove('open');
  }

  function switchTo(pid) {
    if (pid === getActiveId()) { closeDropdown(); return; }
    clearToolCache();
    setActiveId(pid);
    localStorage.setItem('ybb_cache_profile_id', String(pid));
    closeDropdown();

    const active = getActiveProfile();
    const trigger = document.getElementById('psTrigger');
    if (trigger) {
      trigger.querySelector('.ps-name').textContent = active.name;
      trigger.querySelector('.ps-dot').style.background = active.color;
      const et = trigger.querySelector('.ps-tryb'); if (et) et.remove();
    }

    updateNavAccent(active);
    updateProfileBanner(active);

    if (_containerId) renderSwitcher(_containerId);
    if (onSwitchCallback) onSwitchCallback(pid, active);
  }

  function updateNavAccent(profile) {
    const nav = document.querySelector('.bf-nav, .cf-nav, nav');
    if (!nav) return;
    const before = nav.querySelector('.ps-nav-accent') || document.createElement('div');
    before.className = 'ps-nav-accent';
    before.style.cssText = `position:absolute;top:0;left:0;right:0;height:2px;background:${profile.profile_id === 0 ? 'var(--grad-bp,linear-gradient(135deg,#977DFF,#FF3B9A))' : profile.color};transition:background 0.3s;`;
    if (!before.parentElement) nav.appendChild(before);
  }

  function updateProfileBanner(profile) {
    let banner = document.getElementById('psProfileBanner');
    if (profile.profile_id === 0) {
      if (banner) banner.remove();
      // Remove extra padding from main
      document.querySelectorAll('.bf-main, main').forEach(el => el.style.removeProperty('padding-top'));
      return;
    }
    if (!banner) {
      banner = document.createElement('div');
      banner.id = 'psProfileBanner';
      banner.className = 'ps-profile-banner';
      document.body.appendChild(banner);
    }
    const ownProfile = profiles.find(p => p.profile_id === 0);
    const ownLabel = ownProfile ? ownProfile.name : 'Moja Marka';
    banner.innerHTML = `<span class="ps-dot" style="background:${profile.color};width:8px;height:8px;flex-shrink:0;"></span> Pracujesz na profilu: <strong>${escHtml(profile.name)}</strong> <button class="ps-banner-back" onclick="ProfileSwitcher.switchTo(0)">← ${escHtml(ownLabel)}</button>`;
    banner.style.display = 'flex';
    // Add padding to push content below banner
    const app = document.querySelector('.bf-app, .forge-app, body');
    if (app) app.style.paddingTop = (parseInt(getComputedStyle(app).paddingTop) || 0) > 40 ? '' : '36px';
  }

  // ═══ CREATE MODAL ═══
  const COLORS = ['#977DFF','#FF3B9A','#50E5A0','#FF8C42','#22D3EE','#C9A84C'];

  function _getOrCreateModal() {
    let modal = document.getElementById('psModal');
    if (!modal) {
      modal = document.createElement('div');
      modal.id = 'psModal';
      modal.className = 'ps-modal-overlay';
      document.body.appendChild(modal);
    }
    return modal;
  }

  let _trybNowego = '';
  async function showCreateModal(tryb) {
    _trybNowego = (tryb === 'agencja' || tryb === 'marka') ? tryb : '';
    closeDropdown();
    const modal = _getOrCreateModal();
    modal.innerHTML = `
      <div class="ps-modal">
        <div class="ps-modal-title">${(_trybNowego || biezacyTryb()) === 'agencja' ? 'Nowy profil agencji' : 'Nowy profil klienta'}</div>
        <div class="ps-modal-field">
          <label>Nazwa profilu</label>
          <input type="text" id="psInputName" placeholder="${(_trybNowego || biezacyTryb()) === 'agencja' ? 'np. Warsztat Kowalski' : 'np. Kawiarnia Mały Młyn'}" maxlength="100" autofocus>
        </div>
        <div class="ps-modal-field">
          <label>Kolor</label>
          <div class="ps-color-grid">
            ${COLORS.map((c, i) => `<div class="ps-color-opt ${i === 0 ? 'active' : ''}" data-color="${c}" style="background:${c}" onclick="ProfileSwitcher._selectColor(this)"></div>`).join('')}
          </div>
        </div>
        <div class="ps-modal-actions">
          <button class="ps-btn-cancel" onclick="ProfileSwitcher._closeModal()">Anuluj</button>
          <button class="ps-btn-create" id="psActionBtn" onclick="ProfileSwitcher._createProfile()">Utwórz profil</button>
        </div>
        <div class="ps-modal-error" id="psModalError"></div>
      </div>
    `;
    modal.classList.add('open');
    setTimeout(() => document.getElementById('psInputName')?.focus(), 100);
  }

  // ═══ EDIT MODAL ═══
  function showEditModal(pid) {
    closeDropdown();
    const profile = profiles.find(p => p.profile_id === pid);
    if (!profile) return;

    const isOwn = pid === 0;
    const modal = _getOrCreateModal();
    modal.innerHTML = `
      <div class="ps-modal">
        <div class="ps-modal-title">${isOwn ? 'Zmień nazwę swojej marki' : 'Edytuj profil'}</div>
        <div class="ps-modal-field">
          <label>Nazwa profilu</label>
          <input type="text" id="psInputName" value="${escHtml(profile.name)}" maxlength="100" autofocus>
        </div>
        <div class="ps-modal-field">
          <label>Kolor</label>
          <div class="ps-color-grid">
            ${COLORS.map(c => `<div class="ps-color-opt ${c === profile.color ? 'active' : ''}" data-color="${c}" style="background:${c}" onclick="ProfileSwitcher._selectColor(this)"></div>`).join('')}
          </div>
        </div>
        <div class="ps-modal-actions">
          <button class="ps-btn-cancel" onclick="ProfileSwitcher._closeModal()">Anuluj</button>
          <button class="ps-btn-create" id="psActionBtn" onclick="ProfileSwitcher._updateProfile(${pid})">Zapisz zmiany</button>
        </div>
        <div class="ps-modal-error" id="psModalError"></div>
      </div>
    `;
    modal.classList.add('open');
    setTimeout(() => document.getElementById('psInputName')?.focus(), 100);
  }

  // ═══ DELETE CONFIRM ═══
  function showDeleteConfirm(pid) {
    closeDropdown();
    const profile = profiles.find(p => p.profile_id === pid);
    if (!profile || pid === 0) return;

    const modal = _getOrCreateModal();
    modal.innerHTML = `
      <div class="ps-modal">
        <div class="ps-modal-title" style="color:#FF3B9A;">Usuń profil klienta</div>
        <p class="ps-delete-text">
          Czy na pewno chcesz usunąć profil <strong class="ps-delete-name">${escHtml(profile.name)}</strong>?
        </p>
        <p class="ps-delete-warn">
          ⚠️ To usunie wszystkie dane narzędzi dla tego profilu (Biblia, Filary, Audyt, itd.). Tej operacji nie można cofnąć.
        </p>
        <div class="ps-modal-actions">
          <button class="ps-btn-cancel" onclick="ProfileSwitcher._closeModal()">Anuluj</button>
          <button class="ps-btn-create" id="psActionBtn" style="background:#FF3B9A;" onclick="ProfileSwitcher._deleteProfile(${pid})">Usuń profil</button>
        </div>
        <div class="ps-modal-error" id="psModalError"></div>
      </div>
    `;
    modal.classList.add('open');
  }

  // ═══ API ACTIONS ═══
  function _selectColor(el) {
    el.parentElement.querySelectorAll('.ps-color-opt').forEach(c => c.classList.remove('active'));
    el.classList.add('active');
  }

  async function _createProfile() {
    const name = document.getElementById('psInputName')?.value.trim();
    const colorEl = document.querySelector('.ps-color-opt.active');
    const color = colorEl ? colorEl.dataset.color : '#977DFF';
    const errEl = document.getElementById('psModalError');
    if (!name) { errEl.textContent = 'Podaj nazwę profilu.'; return; }

    const btn = document.getElementById('psActionBtn');
    btn.textContent = 'Tworzenie...'; btn.disabled = true;

    try {
      const res = await fetch(API + '?action=profile_create', {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ name, color, tryb: _trybNowego || biezacyTryb() || '' })
      });
      const json = await res.json();
      if (!json.ok) { errEl.textContent = json.error || 'Błąd.'; btn.textContent = 'Utwórz profil'; btn.disabled = false; return; }

      profiles.push({ profile_id: json.profile_id, name: json.name, color: json.color, tryb: json.tryb || _trybNowego || biezacyTryb() || '' });
      _trybNowego = '';
      _closeModal();
      switchTo(json.profile_id);
      if (_containerId) renderSwitcher(_containerId);
    } catch(e) {
      errEl.textContent = 'Błąd połączenia.';
      btn.textContent = 'Utwórz profil'; btn.disabled = false;
    }
  }

  async function _updateProfile(pid) {
    const name = document.getElementById('psInputName')?.value.trim();
    const colorEl = document.querySelector('.ps-color-opt.active');
    const color = colorEl ? colorEl.dataset.color : (pid === 0 ? '#C9A84C' : '#977DFF');
    const errEl = document.getElementById('psModalError');
    if (!name) { errEl.textContent = 'Podaj nazwę.'; return; }

    const btn = document.getElementById('psActionBtn');
    btn.textContent = 'Zapisywanie...'; btn.disabled = true;

    try {
      const apiAction = pid === 0 ? 'profile_own_rename' : 'profile_update';
      const res = await fetch(API + '?action=' + apiAction, {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ profile_id: pid, name, color })
      });
      const json = await res.json();
      if (!json.ok) { errEl.textContent = json.error || 'Błąd.'; btn.textContent = 'Zapisz zmiany'; btn.disabled = false; return; }

      // Update local data
      const p = profiles.find(pr => pr.profile_id === pid);
      if (p) { p.name = name; p.color = color; }

      _closeModal();
      if (_containerId) renderSwitcher(_containerId);

      // Update trigger if this is the active profile
      if (pid === getActiveId()) {
        const trigger = document.getElementById('psTrigger');
        if (trigger) {
          trigger.querySelector('.ps-name').textContent = name;
          trigger.querySelector('.ps-dot').style.background = color;
        }
        updateNavAccent({ profile_id: pid, color });
        updateProfileBanner({ profile_id: pid, name, color });
      }
    } catch(e) {
      errEl.textContent = 'Błąd połączenia.';
      btn.textContent = 'Zapisz zmiany'; btn.disabled = false;
    }
  }

  /**
   * Wyczyszczenie tresci profilu. Osobna rzecz od usuwania: profil zostaje,
   * znika to, co sie w nim uzbieralo. Dla wlasnej marki (profil 0) to jedyna
   * droga do czystego pola, bo tego profilu nie da sie usunac.
   */
  function showResetConfirm(pid) {
    closeDropdown();
    const profile = profiles.find(p => p.profile_id === pid);
    if (!profile) return;

    // Wlasnej marki nie da sie usunac, wiec podpowiedz o nowym profilu konczy sie inaczej.
    const wyjscie = pid === 0
      ? 'Wolisz nie ryzykować? Załóż nowy profil i pracuj na czystym - ten zostanie nietknięty.'
      : 'Wolisz nie ryzykować? Załóż nowy profil i pracuj na czystym, a ten usuń, kiedy przestanie być potrzebny.';

    const modal = _getOrCreateModal();
    modal.innerHTML = `
      <div class="ps-modal">
        <div class="ps-modal-title">Wyczyść dane profilu</div>
        <p class="ps-delete-text">
          Z profilu <strong class="ps-delete-name">${escHtml(profile.name)}</strong> zniknie cała treść:
          Biblia, awatar, filary, audyt profilu, sesje i plan. Sam profil zostaje - z nazwą i kolorem.
        </p>
        <p class="ps-delete-warn">
          ⚠️ Tego nie da się cofnąć.<br>${wyjscie}
        </p>
        <div class="ps-modal-actions">
          <button class="ps-btn-cancel" onclick="ProfileSwitcher._closeModal()">Anuluj</button>
          <button class="ps-btn-create" id="psActionBtn" style="background:#FF3B9A;" onclick="ProfileSwitcher._resetProfile(${pid})">Wyczyść dane</button>
        </div>
        <div class="ps-modal-error" id="psModalError"></div>
      </div>
    `;
    modal.classList.add('open');
  }

  async function _resetProfile(pid) {
    const errEl = document.getElementById('psModalError');
    const btn = document.getElementById('psActionBtn');
    btn.textContent = 'Czyszczenie...'; btn.disabled = true;

    try {
      const res = await fetch(API + '?action=profile_reset', {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ profile_id: pid })
      });
      const json = await res.json();
      if (!json || !json.ok) {
        errEl.textContent = (json && json.error) || 'Nie udało się wyczyścić.';
        btn.textContent = 'Wyczyść dane'; btn.disabled = false; return;
      }
      /* Kolejnosc jest tu istotna: baza jest juz pusta, ale narzedzia trzymaja
         kopie w localStorage. Bez wyczyszczenia jej pierwszy autozapis wpisalby
         stara tresc z powrotem. Dlatego kasze, a potem twarde przeladowanie. */
      clearToolCache();
      try { localStorage.setItem('ybb_cache_profile_id', String(getActiveId())); } catch (e) {}
      window.location.reload();
    } catch (e) {
      errEl.textContent = 'Nie udało się połączyć. Spróbuj jeszcze raz.';
      btn.textContent = 'Wyczyść dane'; btn.disabled = false;
    }
  }

  async function _deleteProfile(pid) {
    const errEl = document.getElementById('psModalError');
    const btn = document.getElementById('psActionBtn');
    btn.textContent = 'Usuwanie...'; btn.disabled = true;

    try {
      const res = await fetch(API + '?action=profile_delete', {
        method: 'POST', credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ profile_id: pid })
      });
      const json = await res.json();
      if (!json.ok) { errEl.textContent = json.error || 'Błąd.'; btn.textContent = 'Usuń profil'; btn.disabled = false; return; }

      // Remove from local list
      profiles = profiles.filter(p => p.profile_id !== pid);

      _closeModal();

      // If deleted profile was active, switch to Moja Marka
      if (pid === getActiveId()) {
        switchTo(0);
      }

      if (_containerId) renderSwitcher(_containerId);
    } catch(e) {
      errEl.textContent = 'Błąd połączenia.';
      btn.textContent = 'Usuń profil'; btn.disabled = false;
    }
  }

  function _closeModal() {
    const modal = document.getElementById('psModal');
    if (modal) modal.classList.remove('open');
  }

  function escHtml(s) {
    const d = document.createElement('div');
    d.textContent = s || '';
    return d.innerHTML;
  }

  function validateCache() {
    const currentPid = String(getActiveId());
    const cachedPid = localStorage.getItem('ybb_cache_profile_id') || '0';
    if (cachedPid !== currentPid) {
      clearToolCache();
      localStorage.setItem('ybb_cache_profile_id', currentPid);
    }
  }

  document.addEventListener('click', function(e) {
    // Karta stoi poza .ps-switcher (jest w <body>), wiec musi byc wymieniona osobno.
    if (!e.target.closest('.ps-switcher') && !e.target.closest('#psDropdown')) closeDropdown();
  });

  async function init(opts = {}) {
    onSwitchCallback = opts.onSwitch || null;
    getTrybCb = typeof opts.getTryb === 'function' ? opts.getTryb : null;
    activeId = getActiveId();
    validateCache();
    await loadProfiles();
    /* Zapamietany profil moze nie nalezec do tego konta - np. gdy ktos inny
       logowal sie w tej samej przegladarce. Wtedy wracamy na wlasny profil,
       zeby nie wysylac cudzego pid do API. */
    if (profiles.length && !profiles.some(p => p.profile_id === getActiveId())) setActiveId(0);
    if (opts.containerId) {
      _containerId = opts.containerId;
      renderSwitcher(opts.containerId);
    }
    const active = getActiveProfile();
    if (active.profile_id > 0) {
      updateProfileBanner(active);
      updateNavAccent(active);
    }
    return { activeId: getActiveId(), profiles };
  }

  // Inject CSS
  const style = document.createElement('style');
  style.textContent = `
    .ps-switcher{position:relative;display:inline-flex;}
    .ps-trigger{display:flex;align-items:center;gap:8px;padding:6px 14px;border-radius:10px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.03);color:#f0eef6;font-family:inherit;font-size:12px;font-weight:600;cursor:pointer;transition:all 0.2s;white-space:nowrap;}
    .ps-trigger:hover{border-color:rgba(255,255,255,0.2);background:rgba(255,255,255,0.06);}
    .ps-dot{width:10px;height:10px;border-radius:50%;flex-shrink:0;}
    .ps-arrow{font-size:10px;opacity:0.5;margin-left:2px;}
    .ps-dropdown{position:absolute;top:calc(100% + 6px);right:0;min-width:260px;background:rgba(10,10,20,0.96);backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.1);border-radius:12px;padding:6px;box-shadow:0 16px 48px rgba(0,0,0,0.6);display:none;z-index:500;}
    .ps-dropdown.open{display:block;animation:psSlideIn 0.15s ease;}
    @keyframes psSlideIn{from{opacity:0;transform:translateY(-6px);}to{opacity:1;transform:translateY(0);}}
    .ps-option{display:flex;align-items:center;gap:0;padding:4px;border-radius:8px;cursor:pointer;font-size:13px;color:rgba(240,238,246,0.75);transition:all 0.15s;}
    .ps-option:hover{background:rgba(255,255,255,0.06);}
    .ps-option.active{background:rgba(151,125,255,0.12);color:#f0eef6;}
    .ps-opt-main{display:flex;align-items:center;gap:10px;flex:1;padding:6px 8px;cursor:pointer;}
    .ps-option-name{flex:1;}
    .ps-check{color:#50E5A0;font-size:12px;}
    .ps-opt-actions{display:flex;gap:2px;opacity:0;transition:opacity 0.15s;padding-right:4px;}
    .ps-option:hover .ps-opt-actions{opacity:1;}
    /* Na telefonie nie ma najezdzania, wiec ikony byly praktycznie niewidoczne -
       pokazywaly sie dopiero po przypadkowym dotknieciu wiersza. Stad wrazenie,
       ze przy wlasnej marce ich w ogole nie ma. */
    @media (hover: none){ .ps-opt-actions{opacity:1;} }
    .ps-opt-btn{background:none;border:none;cursor:pointer;font-size:12px;padding:4px 6px;border-radius:6px;transition:background 0.15s;line-height:1;}
    .ps-opt-btn:hover{background:rgba(255,255,255,0.1);}
    .ps-opt-btn-del:hover{background:rgba(255,59,154,0.15);}
    .ps-divider{height:1px;background:rgba(255,255,255,0.07);margin:4px 8px;}
    .ps-add .ps-dot{border:1px dashed rgba(255,255,255,0.25);background:transparent !important;color:rgba(255,255,255,0.4);}
    .ps-profile-banner{position:fixed;top:var(--nav-h,56px);left:0;right:0;z-index:90;display:flex;align-items:center;gap:10px;padding:8px 24px;background:rgba(10,10,20,0.95);backdrop-filter:blur(12px);border-bottom:1px solid rgba(255,255,255,0.08);font-size:13px;color:rgba(240,238,246,0.7);animation:psSlideIn 0.3s ease;}
    .ps-banner-back{margin-left:auto;font-size:11px;color:rgba(151,125,255,0.8);background:none;border:1px solid rgba(151,125,255,0.2);padding:4px 10px;border-radius:6px;cursor:pointer;font-family:inherit;transition:all 0.2s;}
    .ps-banner-back:hover{background:rgba(151,125,255,0.1);color:#977DFF;}
    .ps-modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.7);display:none;align-items:center;justify-content:center;z-index:600;}
    .ps-modal-overlay.open{display:flex;}
    .ps-modal{background:rgba(10,10,20,0.98);border:1px solid rgba(255,255,255,0.1);border-radius:16px;padding:28px;width:90%;max-width:380px;box-shadow:0 24px 64px rgba(0,0,0,0.6);}
    .ps-modal-title{font-family:'Syne',sans-serif;font-weight:800;font-size:18px;margin-bottom:20px;}
    .ps-modal-field{margin-bottom:16px;}
    .ps-modal-field label{display:block;font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(240,238,246,0.4);margin-bottom:6px;font-family:'Barlow Condensed',sans-serif;}
    .ps-modal-field input{width:100%;padding:10px 14px;background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.12);border-radius:10px;color:#f0eef6;font-size:14px;font-family:inherit;box-sizing:border-box;}
    .ps-modal-field input:focus{outline:none;border-color:#977DFF;}
    .ps-color-grid{display:flex;gap:8px;}
    .ps-color-opt{width:28px;height:28px;border-radius:50%;cursor:pointer;border:2px solid transparent;transition:all 0.2s;}
    .ps-color-opt:hover{transform:scale(1.15);}
    .ps-color-opt.active{border-color:#fff;box-shadow:0 0 12px rgba(255,255,255,0.2);}
    .ps-modal-actions{display:flex;gap:8px;margin-top:20px;}
    .ps-btn-cancel{flex:1;padding:10px;border-radius:10px;border:1px solid rgba(255,255,255,0.1);background:transparent;color:rgba(240,238,246,0.6);font-size:13px;font-weight:600;cursor:pointer;font-family:inherit;}
    .ps-btn-create{flex:1;padding:10px;border-radius:10px;border:none;background:linear-gradient(135deg,#977DFF,#FF3B9A);color:#fff;font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;}
    .ps-btn-create:hover{opacity:0.9;}
    .ps-btn-create:disabled{opacity:0.5;}
    .ps-delete-text{font-size:14px;color:rgba(240,238,246,0.7);line-height:1.6;margin:0 0 8px;}
    .ps-delete-name{color:#f0eef6;}
    .ps-delete-warn{font-size:12px;color:rgba(255,59,154,0.8);line-height:1.5;margin:0 0 20px;}
    .ps-modal-error{font-size:12px;color:#FF3B9A;margin-top:8px;min-height:16px;}

    /* ── Light theme overrides ── */
    [data-theme="light"] .ps-trigger{border-color:rgba(0,0,0,0.12);background:rgba(0,0,0,0.04);color:#1a1625;}
    [data-theme="light"] .ps-trigger:hover{border-color:rgba(0,0,0,0.2);background:rgba(0,0,0,0.07);}
    [data-theme="light"] .ps-name{color:#1a1625;}
    [data-theme="light"] .ps-arrow{color:#1a1625;}
    [data-theme="light"] .ps-dropdown{background:rgba(255,255,255,0.97);border-color:rgba(0,0,0,0.1);box-shadow:0 16px 48px rgba(0,0,0,0.15);}
    [data-theme="light"] .ps-option{color:rgba(26,22,37,0.75);}
    [data-theme="light"] .ps-option:hover{background:rgba(0,0,0,0.05);}
    [data-theme="light"] .ps-option.active{background:rgba(124,58,237,0.1);color:#1a1625;}
    [data-theme="light"] .ps-divider{background:rgba(0,0,0,0.08);}
    [data-theme="light"] .ps-add .ps-dot{border-color:rgba(0,0,0,0.2);color:rgba(0,0,0,0.4);}
    [data-theme="light"] .ps-opt-btn:hover{background:rgba(0,0,0,0.08);}
    [data-theme="light"] .ps-opt-btn-del:hover{background:rgba(255,59,154,0.1);}
    [data-theme="light"] .ps-profile-banner{background:rgba(255,255,255,0.95);border-bottom-color:rgba(0,0,0,0.08);color:rgba(26,22,37,0.7);}
    [data-theme="light"] .ps-profile-banner strong{color:#1a1625;}
    [data-theme="light"] .ps-banner-back{color:rgba(124,58,237,0.8);border-color:rgba(124,58,237,0.2);}
    [data-theme="light"] .ps-banner-back:hover{background:rgba(124,58,237,0.08);color:#7C3AED;}
    [data-theme="light"] .ps-modal-overlay{background:rgba(0,0,0,0.35);}
    [data-theme="light"] .ps-modal{background:rgba(255,255,255,0.98);border-color:rgba(0,0,0,0.1);box-shadow:0 24px 64px rgba(0,0,0,0.15);}
    [data-theme="light"] .ps-modal-title{color:#1a1625;}
    [data-theme="light"] .ps-modal-field label{color:rgba(26,22,37,0.5);}
    [data-theme="light"] .ps-modal-field input{background:rgba(0,0,0,0.04);border-color:rgba(0,0,0,0.12);color:#1a1625;}
    [data-theme="light"] .ps-modal-field input:focus{border-color:#7C3AED;}
    [data-theme="light"] .ps-btn-cancel{border-color:rgba(0,0,0,0.1);color:rgba(26,22,37,0.6);}
    [data-theme="light"] .ps-btn-cancel:hover{background:rgba(0,0,0,0.04);}
    [data-theme="light"] .ps-check{color:#059669;}
    [data-theme="light"] .ps-delete-text{color:rgba(26,22,37,0.7);}
    [data-theme="light"] .ps-delete-name{color:#1a1625;}
    [data-theme="light"] .ps-delete-warn{color:rgba(220,38,38,0.8);}
  `;
  document.head.appendChild(style);

  return {
    init,
    getActiveId,
    getActiveProfile,
    getProfiles: () => profiles,
    profilesByTryb,
    trybProfilu,
    switchTo,
    toggle,
    showCreateModal,
    showEditModal,
    showDeleteConfirm,
    showResetConfirm,
    _resetProfile,
    renderSwitcher,
    _selectColor,
    _createProfile,
    _updateProfile,
    _deleteProfile,
    _closeModal,
  };
})();
