/**
 * Importa gli eventi pubblicati su WordPress (The Events Calendar) e aggiorna
 * public/data/eventi.json usato dal calendario del nuovo sito.
 *
 * Uso:  node tools/import-eventi.mjs
 *
 * Sorgente: REST API pubblica di The Events Calendar
 *   /wp-json/tribe/events/v1/events
 *
 * Dopo l'import esegui `npm run build`.
 */
import fs from 'node:fs/promises';

const SORGENTE = process.env.EVENTI_API || 'https://www.fioridiluce.org/wp-json/tribe/events/v1/events';
const DESTINAZIONE = 'public/data/eventi.json';
const MESI_INDIETRO = 24;
const MESI_AVANTI = 18;

const oggi = new Date();
const iso = (d) => d.toISOString().slice(0, 10);
const dal = new Date(oggi);
dal.setMonth(dal.getMonth() - MESI_INDIETRO);
const al = new Date(oggi);
al.setMonth(al.getMonth() + MESI_AVANTI);

function pulisciHtml(s = '') {
  return String(s)
    .replace(/<[^>]+>/g, ' ')
    .replace(/&#8217;|&#039;|&rsquo;/g, '’')
    .replace(/&#8220;|&#8221;|&ldquo;|&rdquo;/g, '“')
    .replace(/&#8211;|&ndash;/g, '–')
    .replace(/&amp;/g, '&')
    .replace(/&nbsp;/g, ' ')
    .replace(/&quot;/g, '"')
    .replace(/\s+/g, ' ')
    .trim();
}

async function scaricaTutto() {
  const eventi = [];
  let pagina = 1;
  let pagineTotali = 1;
  do {
    const url = `${SORGENTE}?per_page=50&page=${pagina}&start_date=${iso(dal)}&end_date=${iso(al)}&status=publish`;
    const res = await fetch(url, { headers: { Accept: 'application/json', 'User-Agent': 'fioridiluce-static-build/1.0' } });
    if (!res.ok) throw new Error(`API eventi: HTTP ${res.status} su ${url}`);
    const dati = await res.json();
    pagineTotali = dati.total_pages || 1;
    for (const e of dati.events || []) {
      const v = e.venue || {};
      const img = typeof e.image === 'object' && e.image ? e.image.url : '';
      const descrizione = pulisciHtml(e.description || e.excerpt || '');
      eventi.push({
        slug: e.slug,
        title: pulisciHtml(e.title),
        start: e.start_date,
        end: e.end_date,
        allDay: Boolean(e.all_day),
        venue: pulisciHtml(v.venue || ''),
        address: pulisciHtml(v.address || ''),
        city: pulisciHtml(v.city || ''),
        url: e.url || '',
        cost: pulisciHtml(e.cost || ''),
        excerpt: descrizione.slice(0, 220),
        description: descrizione.slice(0, 900),
        image: img,
        demo: false,
      });
    }
    pagina += 1;
  } while (pagina <= pagineTotali);
  return eventi;
}

const eventi = await scaricaTutto();
const visti = new Set();
const unici = eventi.filter((e) => {
  if (visti.has(e.slug)) return false;
  visti.add(e.slug);
  return true;
});

await fs.writeFile(
  DESTINAZIONE,
  JSON.stringify({ updated: iso(oggi), events: unici }, null, 1) + '\n',
  'utf8',
);

const futuri = unici.filter((e) => new Date(e.start.replace(' ', 'T')) >= new Date(oggi.toDateString())).length;
console.log(`Importati ${unici.length} eventi (${futuri} in programma) da ${SORGENTE}`);
console.log(`Scritto ${DESTINAZIONE} — ora esegui: npm run build`);
