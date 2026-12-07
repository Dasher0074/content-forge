/* biblia-rdzen.js - JEDNO zrodlo mapy Biblii: rdzen (16 pol, z ktorych pisze kazde narzedzie),
   Historia (warstwa 2 - im dokladniej rozpisana, tym lepsze tresci) i poglebienia
   (kazde odblokowuje konkretne narzedzie). Czytaja to: Content Forge (hub, pigulka,
   Nastepny krok, notki w narzedziach), Biblia (pasek postepu, odznaki) i panel stanu
   (stan/index.php parsuje blok JSON ponizej). Zmieniasz mape - zmieniasz tu i tylko tu.
   Blok JSON musi zostac czystym JSON-em (bez komentarzy i funkcji) - PHP go wycina regexem. */
window.BIBLIA_RDZEN = {
  "rdzen": [
    { "k": "tryb",             "n": "Tryb: marka czy agencja",          "s": "s1" },
    { "k": "s1_kto",           "n": "Komu pomagasz",                    "s": "s1" },
    { "k": "s1_co",            "n": "Jaki wynik",                       "s": "s1" },
    { "k": "s1_dzieki",        "n": "Dzięki czemu (usługa)",            "s": "s1", "alt": ["s1_bez"] },
    { "k": "s1_odbiorcy",      "n": "Mikronisza: kto + palący ból",     "s": "s1" },
    { "k": "s1_transformacja", "n": "Jedna usługa i wynik",             "s": "s1" },
    { "k": "s5_bol",           "n": "Główny ból klienta",               "s": "s5" },
    { "k": "s5_pain_l1",       "n": "Ból w jego dniu (poziom 1)",       "s": "s5" },
    { "k": "s5_jezyk",         "n": "Język klienta: cytaty",            "s": "s5" },
    { "k": "s3_f1_nazwa",      "n": "Filar 1",                          "s": "s3" },
    { "k": "s3_f2_nazwa",      "n": "Filar 2",                          "s": "s3" },
    { "k": "s3_f3_nazwa",      "n": "Filar 3",                          "s": "s3" },
    { "k": "s8_nazwa",         "n": "Nazwa oferty",                     "s": "s8" },
    { "k": "s8_po",            "n": "Stan PO ofercie",                  "s": "s8" },
    { "k": "s8_cta",           "n": "CTA: następny krok klienta",       "s": "s8" },
    { "k": "s2_przelom",       "n": "Punkt zwrotny Twojej historii",    "s": "s2" }
  ],
  "historia": {
    "n": "Historia", "s": "s2",
    "opis": "Im dokładniej ją rozpiszesz, tym lepsze będą treści - Storytelling, hooki i rolki piszą z niej.",
    "pola": ["s2_przed", "s2_bol", "s2_emocje", "s2_temat", "s2_proces", "s2_mechanizm", "s2_wyniki", "s2_perspektywa", "s2_misja"]
  },
  "poglebienia": {
    "s5": { "n": "Awatar: głębiej",           "odblokowuje": "Hook Builder",       "pola": ["s5_imie", "s5_wiek", "s5_marzenie", "s5_blokada", "s5_pain_l2", "s5_pain_l3", "s5_zlota", "s5_media", "s5_online"] },
    "s4": { "n": "Znak rozpoznawczy",         "odblokowuje": "Reel Script",        "pola": ["s4_kolory", "s4_styl", "s4_styl_nagrywania", "s4_kadr", "s4_sig_ubior", "s4_sig_dodatki", "s4_sig_wyglad", "s4_sig_gest", "s4_sig_dzwiek", "s4_sig_grafika", "s4_nie1", "s4_nie2", "s4_nie3"] },
    "s7": { "n": "Wiarygodność",              "odblokowuje": "Sekwencja JJC",      "pola": ["s7_kim", "s7_komu", "s7_co", "s7_dowod", "s7_opinia", "s7_glos"] },
    "s8": { "n": "Pełna oferta",              "odblokowuje": "Sekwencja JJC",      "pola": ["s8_typ", "s8_dla_kogo", "s8_mechanizm", "s8_przed", "s8_deliverables", "s8_cena", "s8_czas", "s8_obiekcja"] },
    "s1": { "n": "Wsparcie oferty",           "odblokowuje": "Sekwencja JJC",      "pola": ["s1_problem", "s1_dowod", "s1_skad", "s1_obietnica", "s1_gwarancja", "s1_dowod_wynik", "s1_unikat"] },
    "s3": { "n": "Filary: tematy i proporcje","odblokowuje": "Sesja contentowa",   "pola": ["s3_f1_tematy", "s3_f2_tematy", "s3_f3_tematy", "s3_f1_pct", "s3_f2_pct", "s3_f3_pct"] }
  },
  "narzedzia": {
    "historia": { "warstwa": "historia", "sekcja": "s2", "tekst": "Storytelling pisze z Twojej historii w Biblii - im dokładniej rozpisana, tym mniej zmyśla." },
    "reel":     { "warstwa": "pogl",     "sekcja": "s4", "tekst": "Reel Script wplata Twój kadr, styl nagrywania i znak rozpoznawczy - z sekcji Znak w Biblii." },
    "jjc":      { "warstwa": "pogl",     "sekcja": "s7", "tekst": "Sekwencja sprzedażowa opiera się na Twojej wiarygodności: dowodach, opiniach i tym, czego masz prawo uczyć." },
    "hooklab":  { "warstwa": "pogl",     "sekcja": "s5", "tekst": "Hooki uderzają celniej, gdy Awatar ma marzenie, blokadę i głębsze poziomy bólu." },
    "forge":    { "warstwa": "pogl",     "sekcja": "s3", "tekst": "Sesja waży tematy proporcjami filarów - dopisz tematy i procenty przy filarach." }
  }
};
/*FN*/
(function () {
  function pelne(raw, k, alt) {
    var typ = String(raw.s5_avatar_typ || '').trim();
    var kandydaci = [k].concat(alt || []);
    for (var i = 0; i < kandydaci.length; i++) {
      var key = kandydaci[i], v = raw[key];
      if (key.indexOf('s5_') === 0 && key !== 's5_avatar_typ' && typ) {
        var pref = raw['s5_' + typ + '_' + key.slice(3)];
        if (pref !== undefined && pref !== null && String(pref).trim() !== '') return true;
      }
      if (v === undefined || v === null) continue;
      if (typeof v === 'object') { if (Object.keys(v).length) return true; continue; }
      if (String(v).trim() !== '' && String(v).trim() !== '[]' && String(v).trim() !== '{}') return true;
    }
    return false;
  }
  function licz(raw, pola) {
    var n = 0; pola.forEach(function (k) { if (pelne(raw, k)) n++; });
    return { pelne: n, max: pola.length };
  }
  /* Stan Biblii wedlug mapy. raw = pelny obiekt pol (s1_..., tryb). */
  window.bibliaRdzenStan = function (raw) {
    raw = raw || {};
    var M = window.BIBLIA_RDZEN, brak = [], ok = 0;
    M.rdzen.forEach(function (p) { if (pelne(raw, p.k, p.alt)) ok++; else brak.push(p); });
    var h = licz(raw, M.historia.pola);
    var pogl = {};
    Object.keys(M.poglebienia).forEach(function (s) {
      var d = M.poglebienia[s], l = licz(raw, d.pola);
      pogl[s] = { n: d.n, odblokowuje: d.odblokowuje, pelne: l.pelne, max: l.max, proc: l.max ? Math.round(l.pelne / l.max * 100) : 0 };
    });
    return {
      rdzen: { pelne: ok, max: M.rdzen.length, brak: brak, gotowa: ok === M.rdzen.length },
      historia: { pelne: h.pelne, max: h.max, proc: h.max ? Math.round(h.pelne / h.max * 100) : 0 },
      pogl: pogl,
      procent: Math.round(ok / M.rdzen.length * 100)
    };
  };
})();
