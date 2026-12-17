/* Verifica il comportamento di assets/js/musica.js senza browser.
 * Uso: node tools/test-musica-js.cjs [percorso]
 */
const fs = require('fs');
const path = require('path');

const file = process.argv[2] || 'wp-theme/fioridiluce/assets/js/musica.js';
const src = fs.readFileSync(file, 'utf8');

let esiti = 0;
let falliti = 0;

function verifica(nome, condizione, dettaglio) {
  esiti++;
  if (condizione) {
    console.log('  ok   ' + nome);
  } else {
    falliti++;
    console.log('  FAIL ' + nome + (dettaglio ? ' → ' + dettaglio : ''));
  }
}

function creaAmbiente(opzioni) {
  opzioni = opzioni || {};
  const stato = {
    playChiamate: 0,
    pauseChiamate: 0,
    volume: 0,
    audio: null,
    listeners: {},
    storage: Object.assign({}, opzioni.storage || {}),
    clock: 0,
  };

  const bottone = {
    attributi: { 'aria-pressed': 'false', 'data-src': '/musica.mp3' },
    classi: new Set(),
    contains(target) {
      return target === bottone || target === etichetta;
    },
    getAttribute(n) {
      return this.attributi[n];
    },
    setAttribute(n, v) {
      this.attributi[n] = String(v);
    },
    addEventListener(tipo, fn) {
      this.handlers = this.handlers || {};
      this.handlers[tipo] = fn;
    },
    classList: {
      toggle(classe, attivo) {
        if (attivo) bottone.classi.add(classe);
        else bottone.classi.delete(classe);
      },
      contains(c) {
        return bottone.classi.has(c);
      },
    },
  };

  const etichetta = { textContent: '' };

  class AudioFinto {
    constructor() {
      this.volume = 0;
      this.loop = false;
      this.preload = 'none';
      this.currentTime = 0;
      this.inRiproduzione = false;
      stato.audio = this;
    }
    play() {
      stato.playChiamate++;
      if (opzioni.rifiutaAutoplay > 0) {
        opzioni.rifiutaAutoplay--;
        return Promise.reject(new Error('NotAllowedError'));
      }
      this.inRiproduzione = true;
      return Promise.resolve();
    }
    pause() {
      stato.pauseChiamate++;
      this.inRiproduzione = false;
    }
  }

  const globali = {
    document: {
      querySelector(sel) {
        return sel === '[data-music-toggle]' ? bottone : null;
      },
    },
    window: {
      addEventListener(tipo, fn) {
        stato.listeners[tipo] = fn;
      },
      removeEventListener(tipo) {
        delete stato.listeners[tipo];
      },
    },
    Audio: AudioFinto,
    localStorage: {
      getItem(k) {
        return Object.prototype.hasOwnProperty.call(stato.storage, k) ? stato.storage[k] : null;
      },
      setItem(k, v) {
        stato.storage[k] = String(v);
      },
    },
    performance: {
      now() {
        return stato.clock;
      },
    },
    requestAnimationFrame(cb) {
      setTimeout(() => {
        stato.clock += 250;
        cb(stato.clock);
      }, 0);
      stato.clock += 0;
    },
    setTimeout,
    navigator: opzioni.navigator || {},
  };

  bottone.querySelector = (sel) => (sel === '[data-music-label]' ? etichetta : null);

  return { bottone, etichetta, stato, globali, AudioFinto };
}

function carica(ambiente) {
  /* I globali restano attivi: lo script li usa anche dopo, in modo asincrono. */
  Object.keys(ambiente.globali).forEach((n) => {
    try {
      Object.defineProperty(global, n, {
        value: ambiente.globali[n],
        configurable: true,
        writable: true,
      });
    } catch (e) {
      global[n] = ambiente.globali[n];
    }
  });
  eval(src);
}

const attesa = (ms) => new Promise((r) => setTimeout(r, ms));

(async () => {
  console.log('musica.js — 1) autoplay consentito');
  let a = creaAmbiente();
  carica(a);
  await attesa(1400);
  verifica('parte da sola', a.stato.playChiamate === 1, 'play=' + a.stato.playChiamate);
  await attesa(60);
  verifica('pulsante in stato attivo', a.bottone.getAttribute('aria-pressed') === 'true');
  verifica('etichetta aggiornata', a.etichetta.textContent === 'Musica attiva', a.etichetta.textContent);
  verifica('classe is-on', a.bottone.classi.has('is-on'));
  verifica('volume in dissolvenza', a.stato.audio.volume > 0 && a.stato.audio.volume <= 0.6, String(a.stato.audio.volume));
  verifica('src corretto', a.stato.audio.src === '/musica.mp3', a.stato.audio.src);
  verifica('loop attivo', a.stato.audio.loop === true);

  console.log('musica.js — 2) clic del visitatore spegne');
  a.bottone.handlers.click({ preventDefault() {} });
  await attesa(200);
  verifica('messa in pausa', a.stato.pauseChiamate === 1, 'pause=' + a.stato.pauseChiamate);
  verifica('stato disattivo', a.bottone.getAttribute('aria-pressed') === 'false');
  verifica('preferenza salvata', a.stato.storage['fdl-musica-v1'] === 'off', a.stato.storage['fdl-musica-v1']);
  verifica('etichetta «Attiva musica»', a.etichetta.textContent === 'Attiva musica', a.etichetta.textContent);

  console.log('musica.js — 3) clic successivo riaccende');
  a.bottone.handlers.click({ preventDefault() {} });
  await attesa(200);
  verifica('riproduce', a.stato.playChiamate === 2 && a.bottone.getAttribute('aria-pressed') === 'true');
  verifica('preferenza «on»', a.stato.storage['fdl-musica-v1'] === 'on');

  console.log('musica.js — 4) preferenza «off» salvata: non parte');
  a = creaAmbiente({ storage: { 'fdl-musica-v1': 'off' } });
  carica(a);
  await attesa(1400);
  verifica('nessun autoplay', a.stato.playChiamate === 0, 'play=' + a.stato.playChiamate);
  verifica('pulsante spento', a.bottone.getAttribute('aria-pressed') === 'false');

  console.log('musica.js — 5) autoplay bloccato: parte al primo gesto');
  a = creaAmbiente({ rifiutaAutoplay: 1 });
  carica(a);
  await attesa(1500);
  verifica('primo tentativo rifiutato', a.stato.playChiamate === 1 && a.bottone.getAttribute('aria-pressed') === 'false');
  verifica('in ascolto del gesto', typeof a.stato.listeners.pointerdown === 'function');
  if (a.stato.listeners.pointerdown) {
    a.stato.listeners.pointerdown({ target: { tag: 'body' } });
    await attesa(80);
    verifica('riparte dopo il gesto', a.stato.playChiamate === 2, 'play=' + a.stato.playChiamate);
    verifica('pulsante attivo', a.bottone.getAttribute('aria-pressed') === 'true');
  }

  console.log('musica.js — 6) risparmio dati: nessun download automatico');
  a = creaAmbiente({ navigator: { connection: { saveData: true } } });
  carica(a);
  await attesa(1400);
  verifica('nessun autoplay con saveData', a.stato.playChiamate === 0, 'play=' + a.stato.playChiamate);
  a.bottone.handlers.click({ preventDefault() {} });
  await attesa(80);
  verifica('parte su richiesta esplicita', a.stato.playChiamate === 1);

  console.log('\n' + esiti + ' verifiche, ' + falliti + ' fallite');
  process.exit(falliti ? 1 : 0);
})();
