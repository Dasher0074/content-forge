/**
 * Dyktowanie do pól tekstowych - wspólne dla Biblii i Content Forge.
 *
 * Mówisz, puszczasz, tekst dopisuje się do pola. Nic nie nadpisuje tego, co już
 * napisano - dokleja na końcu, żeby dało się dyktować na raty.
 *
 * Nagrywamy przez MediaRecorder (audio/webm z opusem) i wysyłamy jak jest -
 * Gemini przyjmuje ten kontener wprost, więc nie ma konwersji. Zero bibliotek.
 */
var GL = { rec: null, kawalki: [], pole: null, przycisk: null, start: 0, timer: null };

/** Mikrofon dopięty do pola. Wywołuje się raz, po zbudowaniu formularza. */
function glPodepnij(pole) {
  if (!pole || pole.dataset.glosowka === '1') return;
  if (!navigator.mediaDevices || typeof MediaRecorder === 'undefined') return; // stara przegladarka - po cichu pomijamy
  pole.dataset.glosowka = '1';

  var btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'gl-mic';
  btn.title = 'Podyktuj zamiast pisać';
  btn.setAttribute('aria-label', 'Podyktuj zamiast pisać');
  btn.innerHTML = glIkonaMikrofon();
  btn.onclick = function (e) { e.preventDefault(); glPrzelacz(pole, btn); };

  /* Wlasne opakowanie tylko wokol pola. Kotwiczenie przycisku do cudzego kontenera
     (.field-group, .form-group) wymagaloby zmiany jego position, a tam obok siedza
     etykieta i podpowiedz - mikrofon ladowalby w rogu calej grupy, nie pola. */
  var wrap = document.createElement('span');
  wrap.className = 'gl-pole';
  pole.parentNode.insertBefore(wrap, pole);
  wrap.appendChild(pole);
  wrap.appendChild(btn);
}

function glIkonaMikrofon() {
  return '<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 0 0-3 3v8a3 3 0 0 0 6 0V4a3 3 0 0 0-3-3z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><line x1="12" y1="19" x2="12" y2="23"/></svg>';
}
function glIkonaStop() {
  return '<svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor"><rect x="5" y="5" width="14" height="14" rx="2"/></svg>';
}

async function glPrzelacz(pole, btn) {
  if (GL.rec && GL.rec.state === 'recording') { glZatrzymaj(); return; }
  if (GL.rec) return; // trwa przetwarzanie poprzedniego

  try {
    var strumien = await navigator.mediaDevices.getUserMedia({ audio: { echoCancellation: true, noiseSuppression: true } });
    GL.kawalki = []; GL.pole = pole; GL.przycisk = btn; GL.start = Date.now();
    var typ = MediaRecorder.isTypeSupported('audio/webm;codecs=opus') ? 'audio/webm;codecs=opus'
            : (MediaRecorder.isTypeSupported('audio/mp4') ? 'audio/mp4' : '');
    GL.rec = typ ? new MediaRecorder(strumien, { mimeType: typ, audioBitsPerSecond: 32000 }) : new MediaRecorder(strumien);
    GL.rec.ondataavailable = function (e) { if (e.data && e.data.size) GL.kawalki.push(e.data); };
    GL.rec.onstop = function () {
      strumien.getTracks().forEach(function (t) { t.stop(); });
      glWyslij();
    };
    GL.rec.start();
    btn.classList.add('gl-nagrywa');
    btn.innerHTML = glIkonaStop() + '<span class="gl-czas">0:00</span>';
    GL.timer = setInterval(glTykaj, 500);
  } catch (e) {
    glKomunikat(btn, 'Brak dostępu do mikrofonu - zezwól na niego w przeglądarce.');
  }
}

function glTykaj() {
  if (!GL.przycisk) return;
  var s = Math.floor((Date.now() - GL.start) / 1000);
  var el = GL.przycisk.querySelector('.gl-czas');
  if (el) el.textContent = Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0');
  // Dłuższe nagranie nie zmieści się w limicie wysyłki - kończymy same i tłumaczymy dlaczego.
  if (s >= 600) { glZatrzymaj(); glKomunikat(GL.przycisk, 'Dziesięć minut to maksimum na jedno nagranie - resztę podyktuj osobno.'); }
}

function glZatrzymaj() {
  clearInterval(GL.timer);
  if (GL.rec && GL.rec.state === 'recording') GL.rec.stop();
}

async function glWyslij() {
  var pole = GL.pole, btn = GL.przycisk;
  var blob = new Blob(GL.kawalki, { type: (GL.rec && GL.rec.mimeType) || 'audio/webm' });
  GL.rec = null; GL.kawalki = [];
  if (btn) { btn.classList.remove('gl-nagrywa'); btn.classList.add('gl-czeka'); btn.innerHTML = '<span class="gl-kropki"><i></i><i></i><i></i></span>'; }
  if (!blob.size) { glKoniec(btn); return; }

  try {
    var b64 = await new Promise(function (ok, zle) {
      var fr = new FileReader();
      fr.onload = function () { ok(String(fr.result).split(',')[1] || ''); };
      fr.onerror = zle;
      fr.readAsDataURL(blob);
    });
    var pid = sessionStorage.getItem('ybb_active_profile_id') || '0';
    var r = await fetch('/content-forge/api/glosowka.php?pid=' + encodeURIComponent(pid), {
      method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ audio: b64, mime: (blob.type || 'audio/webm').split(';')[0] })
    });
    var j = await r.json();
    if (j && j.ok && j.tekst) {
      glWstaw(pole, j.tekst);
    } else {
      glKomunikat(btn, (j && j.error) ? j.error : 'Nie udało się przepisać nagrania.');
    }
  } catch (e) {
    glKomunikat(btn, 'Nie udało się wysłać nagrania. Sprawdź połączenie.');
  }
  glKoniec(btn);
}

/** Dopisuje na końcu, nigdy nie kasuje tego, co już jest w polu. */
function glWstaw(pole, tekst) {
  if (!pole) return;
  var byl = String(pole.value || '').trim();
  pole.value = byl ? (byl + (/[.!?]$/.test(byl) ? ' ' : '. ') + tekst) : tekst;
  pole.dispatchEvent(new Event('input', { bubbles: true }));
  pole.dispatchEvent(new Event('change', { bubbles: true }));
  try { pole.focus(); pole.setSelectionRange(pole.value.length, pole.value.length); } catch (e) {}
}

function glKoniec(btn) {
  if (!btn) return;
  btn.classList.remove('gl-czeka');
  btn.innerHTML = glIkonaMikrofon();
  GL.pole = null; GL.przycisk = null;
}

function glKomunikat(btn, tekst) {
  if (typeof showToast === 'function') { showToast('🎙️', 'Dyktowanie', tekst, 'purple', 4000); return; }
  if (typeof showFormToast === 'function') { showFormToast(tekst); return; }
  if (btn) { btn.title = tekst; }
}

/** Dopina mikrofon do wszystkich dużych pól tekstowych na ekranie. Można wołać wielokrotnie. */
function glPodepnijWszystkie(selektor) {
  var dom = selektor || 'textarea.field-textarea, textarea.form-textarea, textarea.drawer-textarea';
  document.querySelectorAll(dom).forEach(function (pole) {
    /* Dwa miejsca swiadomie pomijamy:
       - pole odmiany regionalnej w popoverze jezyka (male, w rozwijanej karcie),
       - pola DNA glosu, do ktorych WKLEJA sie cudze teksty - tam nie ma czego dyktowac. */
    if (pole.classList.contains('jezyk-region-t') || pole.classList.contains('voice-post-input')) return;
    if (pole.closest && pole.closest('#voicePanel')) return;
    glPodepnij(pole);
  });
}
