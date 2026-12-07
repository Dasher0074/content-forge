/**
 * Dzwonek powiadomien - wspolny dla Content Forge i Biblii Personal Brandu.
 *
 * Osobny plik, bo topbar jest wspolny dla obu narzedzi, a kursant potrafi siedziec
 * w Biblii godzine (wypelnianie) - powiadomienie o zmianie ma go tam zastac.
 * Alternatywa byla kopia stu linii w dwoch plikach, ktore predzej czy pozniej
 * by sie rozjechaly. Ten sam wzorzec co assets-js/profile-switcher.js.
 *
 * Dane z api/powiadomienia.php - ta sama tabela, ktora zasila dzwonek na platformie,
 * wiec stan jest wspolny: przeczytane tutaj = przeczytane tam.
 */
function pwEsc(t) {
  return String(t == null ? '' : t).replace(/[&<>"']/g, function (z) {
    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[z];
  });
}
/* ═══ POWIADOMIENIA (dzwonek w topbarze) ═════════════════════════════════════
   Czyta tę samą tabelę co dzwonek na platformie, więc stan jest wspólny:
   przeczytane tutaj = przeczytane tam. Endpoint: api/powiadomienia.php.
   Zachowanie odtworzone z platformy (licznik, lista, "oznacz wszystkie",
   dwustopniowe czyszczenie), ale własnym kodem - Content Forge nie ma Alpine.js
   i nie dokładamy bibliotek. */
var PW = { wpisy: [], nowe: 0, otwarte: false, laduje: false, potwierdzCzyszczenie: false, _timerCzysc: null };

async function pwLicznik() {
  try {
    var r = await fetch('/content-forge/api/powiadomienia.php?action=count', { credentials: 'same-origin' });
    var j = await r.json();
    if (j && j.ok) { PW.nowe = j.nowe || 0; pwRysujPlakietke(); }
  } catch (e) {}
}
function pwRysujPlakietke() {
  var el = document.getElementById('cfDzwonekLicznik');
  if (!el) return;
  el.textContent = PW.nowe > 9 ? '9+' : String(PW.nowe);
  el.style.display = PW.nowe > 0 ? '' : 'none';
  // Strefa systemowa paska jest przygaszona - dzwonek z nowymi ma byc widoczny
  // bez najezdzania, wiec dostaje klase zamiast reguly opartej na stylu inline.
  var btn = document.getElementById('cfDzwonek');
  if (btn) btn.classList.toggle('ma-nowe', PW.nowe > 0);
  /* Na telefonie dzwonek siedzi w karcie ustawien, wiec bez tego nic nie
     mowiloby o nowych powiadomieniach - liczba idzie na przycisk menu. */
  if (typeof chromeMenuPlakietka === 'function') chromeMenuPlakietka(PW.nowe);
}
async function pwWczytajListe() {
  PW.laduje = true; pwRysujPop();
  try {
    var r = await fetch('/content-forge/api/powiadomienia.php?action=list&limit=15', { credentials: 'same-origin' });
    var j = await r.json();
    if (j && j.ok) { PW.wpisy = j.wpisy || []; PW.nowe = j.nowe || 0; pwRysujPlakietke(); }
  } catch (e) {}
  PW.laduje = false; pwRysujPop();
}
function pwPrzelacz() {
  var pop = document.getElementById('cfPowiadomieniaPop');
  if (!pop) return;
  PW.otwarte = !PW.otwarte;
  pop.classList.toggle('show', PW.otwarte);
  if (PW.otwarte) pwWczytajListe();
}
function pwRysujPop() {
  var pop = document.getElementById('cfPowiadomieniaPop');
  if (!pop) return;
  var h = '<div class="pw-head"><div class="pw-tytul">Powiadomienia</div><div class="pw-akcje">';
  if (PW.nowe > 0) h += '<button type="button" class="pw-akcja" onclick="pwOznaczWszystkie()">Oznacz wszystkie</button>';
  if (PW.wpisy.length) {
    h += '<button type="button" class="pw-akcja' + (PW.potwierdzCzyszczenie ? ' pw-pyta' : '') + '" onclick="pwWyczysc()" title="Wyczyść powiadomienia">'
       + (PW.potwierdzCzyszczenie ? 'Na pewno?' : 'Wyczyść') + '</button>';
  }
  h += '</div></div><div class="pw-lista">';
  if (PW.laduje) {
    h += '<div class="pw-pusto">Ładowanie…</div>';
  } else if (!PW.wpisy.length) {
    h += '<div class="pw-pusto"><div class="pw-pusto-ikona">🔔</div>Brak powiadomień</div>';
  } else {
    PW.wpisy.forEach(function (w) {
      // Do onclick idzie sam numer wpisu. Wstawianie tam linku rozsypywaloby atrybut
      // przy pierwszym adresie z cudzyslowem - a adres wpisuje czlowiek w panelu ogloszen.
      h += '<div class="pw-wpis' + (w.przeczytane ? '' : ' pw-nowy') + '" onclick="pwKlik(' + w.id + ')">'
         + '<span class="pw-kropka"></span>'
         + '<span class="pw-ikona">' + pwEsc(w.ikona) + '</span>'
         + '<span class="pw-tresc"><span class="pw-wpis-tytul">' + pwEsc(w.tytul) + '</span>'
         + (w.tresc ? '<span class="pw-wpis-body">' + pwEsc(w.tresc) + '</span>' : '')
         + '<span class="pw-kiedy">' + pwEsc(w.kiedy) + '</span></span></div>';
    });
  }
  h += '</div>';
  pop.innerHTML = h;
}
/** Klikniecie we wpis: oznacz jako przeczytany i otworz link, jesli jakis ma. */
function pwKlik(id) {
  var w = PW.wpisy.find(function (x) { return x.id === id; });
  pwOznacz(id);
  if (w && w.link) window.open(w.link, '_blank', 'noopener');
}
async function pwOznacz(id) {
  var w = PW.wpisy.find(function (x) { return x.id === id; });
  if (w && w.przeczytane) return;
  var fd = new FormData(); fd.append('id', String(id));
  try {
    var r = await fetch('/content-forge/api/powiadomienia.php?action=mark_read', { method: 'POST', credentials: 'same-origin', body: fd });
    var j = await r.json();
    if (j && j.ok) { if (w) w.przeczytane = 1; PW.nowe = j.nowe || 0; pwRysujPlakietke(); pwRysujPop(); }
  } catch (e) {}
}
async function pwOznaczWszystkie() {
  try {
    await fetch('/content-forge/api/powiadomienia.php?action=mark_all_read', { method: 'POST', credentials: 'same-origin' });
    PW.wpisy.forEach(function (w) { w.przeczytane = 1; });
    PW.nowe = 0; pwRysujPlakietke(); pwRysujPop();
  } catch (e) {}
}
async function pwWyczysc() {
  // Pierwsze kliknięcie pyta, drugie w ciągu 4 s realnie czyści - tak samo jak na platformie.
  if (!PW.potwierdzCzyszczenie) {
    PW.potwierdzCzyszczenie = true; pwRysujPop();
    clearTimeout(PW._timerCzysc);
    PW._timerCzysc = setTimeout(function () { PW.potwierdzCzyszczenie = false; pwRysujPop(); }, 4000);
    return;
  }
  clearTimeout(PW._timerCzysc); PW.potwierdzCzyszczenie = false;
  try {
    await fetch('/content-forge/api/powiadomienia.php?action=clear', { method: 'POST', credentials: 'same-origin' });
    PW.wpisy = []; PW.nowe = 0; pwRysujPlakietke(); pwRysujPop();
    if (typeof showToast === 'function') showToast('🔔', 'Wyczyszczone', 'Lista powiadomień jest pusta.', 'purple', 2500);
  } catch (e) {}
}
document.addEventListener('click', function (e) {
  if (!PW.otwarte) return;
  if (e.target.closest('#cfPowiadomieniaPop') || e.target.closest('#cfDzwonek')) return;
  PW.otwarte = false;
  var pop = document.getElementById('cfPowiadomieniaPop');
  if (pop) pop.classList.remove('show');
});
// Licznik na starcie i co minutę - ten sam rytm co na platformie.
try { pwLicznik(); setInterval(pwLicznik, 60000); } catch (e) {}

