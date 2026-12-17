/* Verifica il comportamento di assets/js/eventi.js senza browser.
 * Uso: node tools/test-eventi-js.js wp-theme/fioridiluce/assets/js/eventi.js
 */
const fs = require('fs');
const path = process.argv[2] || 'wp-theme/fioridiluce/assets/js/eventi.js';
const src = fs.readFileSync(path, 'utf8');

function makeEl() {
  const e = {
    innerHTML: '',
    textContent: '',
    hidden: false,
    disabled: false,
    style: {},
    addEventListener() {},
    setAttribute() {},
    removeAttribute() {},
    scrollIntoView() {},
    showModal() {},
    close() {},
    closest() { return null; },
    querySelector() { return makeEl(); },
    querySelectorAll() { return []; },
    classList: { add() {}, remove() {}, contains() { return false; } },
  };
  return e;
}

function ev(o) {
  return Object.assign({
    slug: 'x', titolo: 'Evento', inizio: '2026-01-10 17:30:00', fine: '2026-01-10 20:00:00',
    tutto_il_giorno: false, luogo: 'Roma', citta: 'Roma', indirizzo: '', costo: '',
    descrizione: 'desc', estratto: 'estr', prenota: '/prenota/', url: '/evento/x/',
  }, o);
}

function run(nome, eventi, attesi) {
  const nodes = {};
  const figli = {};
  const radice = makeEl();
  radice.querySelector = (sel) => {
    if (!figli[sel]) figli[sel] = makeEl();
    return figli[sel];
  };
  global.document = {
    querySelector(sel) {
      if (sel === '[data-calendar]') return radice;
      if (!nodes[sel]) nodes[sel] = makeEl();
      return nodes[sel];
    },
    querySelectorAll() { return []; },
    getElementById() { return makeEl(); },
  };
  global.window = { FDL: { rest: 'http://test/wp-json/fdl/v1/' } };
  global.fetch = () => Promise.resolve({ json: () => Promise.resolve({ events: eventi }) });

  // eslint-disable-next-line no-eval
  eval(src);

  return new Promise((resolve) => setTimeout(() => {
    const list = nodes['[data-events-list]'];
    const label = nodes['[data-list-label]'];
    const note = nodes['[data-events-note]'];
    const grid = figli['[data-cal-grid]'] || makeEl();
    const out = {
      etichetta: label.textContent,
      righe: (list.innerHTML.match(/class="event-row(?: |")/g) || []).length,
      miniature: (list.innerHTML.match(/class="event-row__thumb"/g) || []).length,
      concluse: (list.innerHTML.match(/Evento concluso/g) || []).length,
      rivedi: (list.innerHTML.match(/Rivedi la scheda/g) || []).length,
      notaVisibile: note ? !note.hidden : null,
      calendario: grid.innerHTML.length > 0,
    };
    let ok = true;
    const problemi = [];
    for (const [k, v] of Object.entries(attesi)) {
      if (JSON.stringify(out[k]) !== JSON.stringify(v)) {
        ok = false;
        problemi.push(`${k}: atteso ${JSON.stringify(v)}, ottenuto ${JSON.stringify(out[k])}`);
      }
    }
    console.log(`${ok ? 'PASS' : 'FAIL'}  ${nome}  ${JSON.stringify(out)}`);
    problemi.forEach((p) => console.log('      ' + p));
    resolve(ok);
  }, 200));
}

(async () => {
  const risultati = [];
  risultati.push(await run('solo eventi conclusi', [
    ev({ inizio: '2026-01-10 17:30:00', url: '/evento/a/', titolo: 'A' }),
    ev({ inizio: '2026-01-05 10:00:00', url: '/evento/b/', titolo: 'B' }),
  ], { etichetta: 'Ultimi eventi', righe: 2, concluse: 2, rivedi: 2, notaVisibile: true, calendario: true }));

  risultati.push(await run('eventi futuri presenti', [
    ev({ inizio: '2027-03-10 17:30:00', url: '/evento/c/', titolo: 'C' }),
    ev({ inizio: '2027-04-02 10:00:00', url: '/evento/d/', titolo: 'D' }),
    ev({ inizio: '2026-01-05 10:00:00', url: '/evento/b/', titolo: 'B' }),
  ], { etichetta: 'Prossimi eventi', righe: 2, concluse: 0, rivedi: 0, notaVisibile: false, calendario: true }));

  risultati.push(await run('locandina nell\'elenco', [
    ev({ inizio: '2027-05-02 18:00:00', url: '/evento/e/', titolo: 'E', immagine: 'https://www.fioridiluce.org/wp-content/uploads/locandina-300x420.jpg' }),
    ev({ inizio: '2027-05-03 18:00:00', url: '/evento/f/', titolo: 'F' }),
  ], { etichetta: 'Prossimi eventi', righe: 2, miniature: 1, concluse: 0, rivedi: 0, notaVisibile: false, calendario: true }));

  risultati.push(await run('nessun evento', [], {
    etichetta: 'Prossimi eventi', righe: 0, concluse: 0, rivedi: 0, notaVisibile: false, calendario: true,
  }));

  process.exit(risultati.every(Boolean) ? 0 : 1);
})();
