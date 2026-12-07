/**
 * Feedback Widget — universal floating button for all platform tools.
 *
 * Usage:
 *   <script src="/assets/js/feedback-widget.js" data-tool="content_forge"></script>
 *
 * Auto-captures: tool, URL, user_agent, theme, profile_id.
 * Sends to /tool-api.php?action=feedback_submit
 */
(function() {
  const TOOL = (document.currentScript && document.currentScript.getAttribute('data-tool')) || 'unknown';
  const API  = '/tool-api.php?action=feedback_submit';

  // ── Inject CSS ──
  const style = document.createElement('style');
  style.textContent = `
    /* Floating button */
    .fb-float{
      position:fixed;bottom:24px;right:24px;z-index:99990;
      width:48px;height:48px;border-radius:50%;border:none;
      background:linear-gradient(135deg,#977DFF,#FF3B9A);
      color:#fff;font-size:20px;cursor:pointer;
      display:flex;align-items:center;justify-content:center;
      box-shadow:0 4px 20px rgba(151,125,255,0.4);
      transition:all 0.3s;
    }
    .fb-float:hover{transform:scale(1.1);box-shadow:0 6px 28px rgba(151,125,255,0.5);}
    .fb-float.fb-hidden{display:none;}

    /* Overlay */
    .fb-overlay{
      position:fixed;inset:0;z-index:99991;
      background:rgba(0,0,0,0.5);display:none;
      align-items:flex-end;justify-content:flex-end;
      padding:24px;
    }
    .fb-overlay.fb-open{display:flex;}

    /* Modal */
    .fb-modal{
      width:380px;max-width:calc(100vw - 48px);max-height:calc(100vh - 80px);
      background:rgba(10,10,20,0.98);border:1px solid rgba(255,255,255,0.1);
      border-radius:20px;padding:24px;
      box-shadow:0 24px 64px rgba(0,0,0,0.6);
      animation:fbSlideUp 0.25s ease;overflow-y:auto;
    }
    @keyframes fbSlideUp{from{opacity:0;transform:translateY(20px);}to{opacity:1;transform:translateY(0);}}

    .fb-title{font-family:'Syne',sans-serif;font-weight:800;font-size:18px;margin-bottom:4px;color:#f0eef6;}
    .fb-sub{font-size:12px;color:rgba(240,238,246,0.5);margin-bottom:20px;}

    /* Category pills */
    .fb-cats{display:flex;gap:8px;margin-bottom:16px;}
    .fb-cat{
      flex:1;padding:10px 8px;border-radius:10px;border:1px solid rgba(255,255,255,0.1);
      background:rgba(255,255,255,0.03);color:rgba(240,238,246,0.7);
      font-size:12px;font-weight:600;text-align:center;cursor:pointer;
      transition:all 0.2s;font-family:inherit;
    }
    .fb-cat:hover{border-color:rgba(255,255,255,0.2);background:rgba(255,255,255,0.06);}
    .fb-cat.fb-active{border-color:rgba(151,125,255,0.5);background:rgba(151,125,255,0.12);color:#fff;}
    .fb-cat-icon{font-size:18px;display:block;margin-bottom:4px;}

    /* Textarea */
    .fb-label{font-family:'Barlow Condensed',sans-serif;font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:rgba(240,238,246,0.4);margin-bottom:6px;display:block;}
    .fb-textarea{
      width:100%;min-height:100px;padding:12px;border-radius:10px;
      background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.1);
      color:#f0eef6;font-size:14px;font-family:inherit;resize:vertical;
      box-sizing:border-box;
    }
    .fb-textarea:focus{outline:none;border-color:#977DFF;}
    .fb-textarea::placeholder{color:rgba(240,238,246,0.3);}

    /* Screenshot */
    .fb-screenshot-row{display:flex;align-items:center;gap:8px;margin-top:12px;}
    .fb-screenshot-btn{
      font-size:12px;color:rgba(240,238,246,0.5);background:none;border:1px dashed rgba(255,255,255,0.12);
      padding:6px 12px;border-radius:8px;cursor:pointer;font-family:inherit;transition:all 0.2s;
    }
    .fb-screenshot-btn:hover{border-color:rgba(255,255,255,0.25);color:rgba(240,238,246,0.7);}
    .fb-screenshot-name{font-size:11px;color:rgba(240,238,246,0.4);flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;}
    .fb-screenshot-remove{background:none;border:none;color:rgba(255,59,154,0.7);cursor:pointer;font-size:14px;padding:0 4px;}

    /* Context info */
    .fb-context{
      display:flex;flex-wrap:wrap;gap:6px;margin-top:14px;
      font-size:10px;color:rgba(240,238,246,0.3);
    }
    .fb-context-tag{padding:2px 8px;border-radius:4px;background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.06);}

    /* Actions */
    .fb-actions{display:flex;gap:8px;margin-top:16px;}
    .fb-cancel{
      flex:1;padding:10px;border-radius:10px;border:1px solid rgba(255,255,255,0.1);
      background:transparent;color:rgba(240,238,246,0.6);font-size:13px;font-weight:600;
      cursor:pointer;font-family:inherit;
    }
    .fb-submit{
      flex:1;padding:10px;border-radius:10px;border:none;
      background:linear-gradient(135deg,#977DFF,#FF3B9A);color:#fff;
      font-size:13px;font-weight:700;cursor:pointer;font-family:inherit;
      transition:opacity 0.2s;
    }
    .fb-submit:hover{opacity:0.9;}
    .fb-submit:disabled{opacity:0.5;cursor:not-allowed;}

    /* Success state */
    .fb-success{text-align:center;padding:24px 0;}
    .fb-success-icon{font-size:48px;margin-bottom:12px;}
    .fb-success-title{font-family:'Syne',sans-serif;font-weight:800;font-size:18px;margin-bottom:6px;color:#f0eef6;}
    .fb-success-desc{font-size:13px;color:rgba(240,238,246,0.6);line-height:1.5;}

    /* Error */
    .fb-error{font-size:12px;color:#FF3B9A;margin-top:8px;min-height:16px;}

    /* ── Light theme ── */
    [data-theme="light"] .fb-modal{background:rgba(255,255,255,0.98);border-color:rgba(0,0,0,0.1);box-shadow:0 24px 64px rgba(0,0,0,0.15);}
    [data-theme="light"] .fb-title{color:#1a1625;}
    [data-theme="light"] .fb-sub{color:rgba(26,22,37,0.45);}
    [data-theme="light"] .fb-cat{border-color:rgba(0,0,0,0.1);background:rgba(0,0,0,0.02);color:rgba(26,22,37,0.6);}
    [data-theme="light"] .fb-cat:hover{border-color:rgba(0,0,0,0.2);background:rgba(0,0,0,0.04);}
    [data-theme="light"] .fb-cat.fb-active{border-color:rgba(124,58,237,0.4);background:rgba(124,58,237,0.08);color:#1a1625;}
    [data-theme="light"] .fb-label{color:rgba(26,22,37,0.4);}
    [data-theme="light"] .fb-textarea{background:rgba(0,0,0,0.03);border-color:rgba(0,0,0,0.1);color:#1a1625;}
    [data-theme="light"] .fb-textarea:focus{border-color:#7C3AED;}
    [data-theme="light"] .fb-textarea::placeholder{color:rgba(26,22,37,0.3);}
    [data-theme="light"] .fb-screenshot-btn{border-color:rgba(0,0,0,0.12);color:rgba(26,22,37,0.5);}
    [data-theme="light"] .fb-screenshot-name{color:rgba(26,22,37,0.4);}
    [data-theme="light"] .fb-context{color:rgba(26,22,37,0.3);}
    [data-theme="light"] .fb-context-tag{background:rgba(0,0,0,0.03);border-color:rgba(0,0,0,0.06);}
    [data-theme="light"] .fb-cancel{border-color:rgba(0,0,0,0.1);color:rgba(26,22,37,0.5);}
    [data-theme="light"] .fb-success-title{color:#1a1625;}
    [data-theme="light"] .fb-success-desc{color:rgba(26,22,37,0.6);}
    [data-theme="light"] .fb-overlay{background:rgba(0,0,0,0.25);}
  `;
  document.head.appendChild(style);

  // ── State ──
  let selectedCat = '';
  let screenshotData = null;
  let screenshotName = '';

  // ── Create DOM ──
  function createWidget() {
    // Floating button
    const btn = document.createElement('button');
    btn.className = 'fb-float';
    btn.id = 'fbFloatBtn';
    btn.innerHTML = '💬';
    btn.title = 'Zgłoś feedback';
    btn.onclick = openModal;
    document.body.appendChild(btn);

    // Overlay + Modal
    const overlay = document.createElement('div');
    overlay.className = 'fb-overlay';
    overlay.id = 'fbOverlay';
    overlay.onclick = function(e) { if (e.target === overlay) closeModal(); };
    document.body.appendChild(overlay);
  }

  function getContext() {
    const theme = document.documentElement.getAttribute('data-theme') || 'dark';
    let profileId = 0;
    try { if (typeof ProfileSwitcher !== 'undefined') profileId = ProfileSwitcher.getActiveId(); }
    catch(e) { try { profileId = parseInt(sessionStorage.getItem('ybb_active_profile_id')) || 0; } catch(e2) {} }
    return { tool: TOOL, url: window.location.href, userAgent: navigator.userAgent, theme: theme, profileId: profileId };
  }

  function renderModal() {
    const ctx = getContext();
    const toolLabel = TOOL.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
    const overlay = document.getElementById('fbOverlay');
    overlay.innerHTML = `
      <div class="fb-modal" id="fbModal">
        <div class="fb-title">Zgłoś feedback</div>
        <div class="fb-sub">Twoje zgłoszenie pomoże nam ulepszyć narzędzia</div>

        <div class="fb-cats">
          <button class="fb-cat" data-cat="bug" onclick="window._fbSelectCat(this)">
            <span class="fb-cat-icon">🐛</span> Błąd
          </button>
          <button class="fb-cat" data-cat="idea" onclick="window._fbSelectCat(this)">
            <span class="fb-cat-icon">💡</span> Pomysł
          </button>
          <button class="fb-cat" data-cat="question" onclick="window._fbSelectCat(this)">
            <span class="fb-cat-icon">❓</span> Pytanie
          </button>
        </div>

        <label class="fb-label">Opisz szczegóły</label>
        <textarea class="fb-textarea" id="fbMessage" placeholder="Co się stało? Co można poprawić? Czego nie rozumiesz?"></textarea>

        <div class="fb-screenshot-row">
          <button class="fb-screenshot-btn" onclick="document.getElementById('fbFileInput').click()">📎 Dodaj screenshot</button>
          <span class="fb-screenshot-name" id="fbFileName"></span>
          <button class="fb-screenshot-remove" id="fbFileRemove" style="display:none" onclick="window._fbRemoveFile()">✕</button>
          <input type="file" id="fbFileInput" accept="image/*" style="display:none" onchange="window._fbFileSelected(this)">
        </div>

        <div class="fb-context">
          <span class="fb-context-tag">🛠️ ${toolLabel}</span>
          <span class="fb-context-tag">${ctx.theme === 'light' ? '☀️ Light' : '🌙 Dark'}</span>
        </div>

        <div class="fb-error" id="fbError"></div>

        <div class="fb-actions">
          <button class="fb-cancel" onclick="window._fbClose()">Anuluj</button>
          <button class="fb-submit" id="fbSubmitBtn" onclick="window._fbSubmit()">Wyślij feedback</button>
        </div>
      </div>
    `;
  }

  function renderSuccess() {
    const overlay = document.getElementById('fbOverlay');
    const modal = document.getElementById('fbModal');
    if (modal) {
      modal.innerHTML = `
        <div class="fb-success">
          <div class="fb-success-icon">✅</div>
          <div class="fb-success-title">Dziękujemy!</div>
          <div class="fb-success-desc">Twój feedback został wysłany.<br>Zajmiemy się tym jak najszybciej.</div>
        </div>
        <div class="fb-actions" style="margin-top:16px;">
          <button class="fb-submit" onclick="window._fbClose()" style="flex:1;">Zamknij</button>
        </div>
      `;
    }
    setTimeout(closeModal, 3000);
  }

  function openModal() {
    selectedCat = '';
    screenshotData = null;
    screenshotName = '';
    renderModal();
    const overlay = document.getElementById('fbOverlay');
    if (overlay) overlay.classList.add('fb-open');
    const btn = document.getElementById('fbFloatBtn');
    if (btn) btn.classList.add('fb-hidden');
  }

  function closeModal() {
    const overlay = document.getElementById('fbOverlay');
    if (overlay) overlay.classList.remove('fb-open');
    const btn = document.getElementById('fbFloatBtn');
    if (btn) btn.classList.remove('fb-hidden');
  }

  // ── Global handlers (called from onclick) ──
  window._fbSelectCat = function(el) {
    document.querySelectorAll('.fb-cat').forEach(c => c.classList.remove('fb-active'));
    el.classList.add('fb-active');
    selectedCat = el.getAttribute('data-cat');
  };

  window._fbClose = closeModal;

  window._fbFileSelected = function(input) {
    const file = input.files[0];
    if (!file) return;
    if (file.size > 3 * 1024 * 1024) {
      document.getElementById('fbError').textContent = 'Screenshot max 3MB.';
      return;
    }
    screenshotName = file.name;
    document.getElementById('fbFileName').textContent = file.name;
    document.getElementById('fbFileRemove').style.display = '';

    const reader = new FileReader();
    reader.onload = function(e) { screenshotData = e.target.result; };
    reader.readAsDataURL(file);
  };

  window._fbRemoveFile = function() {
    screenshotData = null;
    screenshotName = '';
    document.getElementById('fbFileName').textContent = '';
    document.getElementById('fbFileRemove').style.display = 'none';
    document.getElementById('fbFileInput').value = '';
  };

  window._fbSubmit = async function() {
    const errEl = document.getElementById('fbError');
    const msg = (document.getElementById('fbMessage') || {}).value || '';

    if (!selectedCat) { errEl.textContent = 'Wybierz kategorię (Błąd / Pomysł / Pytanie).'; return; }
    if (msg.trim().length < 5) { errEl.textContent = 'Opis musi mieć co najmniej 5 znaków.'; return; }
    errEl.textContent = '';

    const btn = document.getElementById('fbSubmitBtn');
    btn.disabled = true;
    btn.textContent = 'Wysyłanie...';

    const ctx = getContext();
    const payload = {
      category: selectedCat,
      message: msg.trim(),
      tool_name: ctx.tool,
      url: ctx.url,
      user_agent: ctx.userAgent,
      theme: ctx.theme,
      profile_id: ctx.profileId,
      screenshot: screenshotData || null
    };

    try {
      const res = await fetch(API, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const json = await res.json();
      if (!json.ok) {
        errEl.textContent = json.error || 'Błąd wysyłania.';
        btn.disabled = false;
        btn.textContent = 'Wyślij feedback';
        return;
      }
      renderSuccess();
    } catch(e) {
      errEl.textContent = 'Błąd połączenia — spróbuj ponownie.';
      btn.disabled = false;
      btn.textContent = 'Wyślij feedback';
    }
  };

  // ── Init ──
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', createWidget);
  } else {
    createWidget();
  }
})();
