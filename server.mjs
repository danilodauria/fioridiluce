/* Fiori di Luce — server di anteprima (zero dipendenze)
   Serve /site con compressione e cache, più due API:
   GET  /api/visite        contatore anonimo
   POST /api/prenotazioni  richieste di prenotazione/contatto
*/
import http from 'node:http';
import fs from 'node:fs';
import fsp from 'node:fs/promises';
import path from 'node:path';
import zlib from 'node:zlib';
import crypto from 'node:crypto';

const ROOT = path.resolve('.');
const SITE = path.join(ROOT, 'site');
const DATA = path.join(ROOT, 'data');
const PORT = Number(process.env.PORT || 3001);
const HOST = process.env.HOST || '0.0.0.0';

fs.mkdirSync(DATA, { recursive: true });
const VISITS_FILE = path.join(DATA, 'visite.json');
const LEADS_FILE = path.join(DATA, 'prenotazioni.jsonl');
const NEWSLETTER_FILE = path.join(DATA, 'newsletter.jsonl');

const MIME = {
  '.html': 'text/html; charset=utf-8',
  '.css': 'text/css; charset=utf-8',
  '.js': 'text/javascript; charset=utf-8',
  '.json': 'application/json; charset=utf-8',
  '.webmanifest': 'application/manifest+json; charset=utf-8',
  '.xml': 'application/xml; charset=utf-8',
  '.txt': 'text/plain; charset=utf-8',
  '.svg': 'image/svg+xml',
  '.png': 'image/png',
  '.jpg': 'image/jpeg',
  '.jpeg': 'image/jpeg',
  '.webp': 'image/webp',
  '.woff2': 'font/woff2',
  '.mp3': 'audio/mpeg',
  '.ico': 'image/x-icon',
};

/* ---------------- Contatore anonimo ---------------- */
let visits = { total: 0, giorni: {} };
try {
  visits = JSON.parse(fs.readFileSync(VISITS_FILE, 'utf8'));
} catch {}
if (typeof visits.total !== 'number') visits = { total: 0, giorni: {} };
if (!visits.giorni) visits.giorni = {};

let writeQueue = Promise.resolve();
function persistVisits() {
  const snapshot = JSON.stringify(visits);
  writeQueue = writeQueue.then(async () => {
    const tmp = VISITS_FILE + '.tmp';
    await fsp.writeFile(tmp, snapshot);
    await fsp.rename(tmp, VISITS_FILE);
  });
  return writeQueue;
}

const todayKey = () => new Date().toISOString().slice(0, 10);

function visitSnapshot(count) {
  const key = todayKey();
  if (count) {
    visits.total += 1;
    visits.giorni[key] = (visits.giorni[key] || 0) + 1;
    const keep = Object.keys(visits.giorni).sort().slice(-400);
    for (const k of Object.keys(visits.giorni)) if (!keep.includes(k)) delete visits.giorni[k];
    persistVisits().catch(() => {});
  }
  return { total: visits.total, oggi: visits.giorni[key] || 0 };
}

/* ---------------- Anti-abuso in memoria ---------------- */
const hits = new Map();
function rateLimited(ip) {
  const now = Date.now();
  const windowMs = 10 * 60 * 1000;
  const list = (hits.get(ip) || []).filter((t) => now - t < windowMs);
  list.push(now);
  hits.set(ip, list);
  if (hits.size > 5000) hits.clear();
  return list.length > 10;
}

function sendJson(res, status, data) {
  const body = JSON.stringify(data);
  res.writeHead(status, {
    'Content-Type': 'application/json; charset=utf-8',
    'Content-Length': Buffer.byteLength(body),
    'Cache-Control': 'no-store',
    'X-Content-Type-Options': 'nosniff',
  });
  res.end(body);
}

async function readBody(req, limit = 32 * 1024) {
  const chunks = [];
  let size = 0;
  for await (const chunk of req) {
    size += chunk.length;
    if (size > limit) throw new Error('PAYLOAD_TOO_LARGE');
    chunks.push(chunk);
  }
  return Buffer.concat(chunks).toString('utf8');
}

const clean = (v, max = 400) => String(v ?? '').replace(/[\u0000-\u001f\u007f]/g, ' ').trim().slice(0, max);
const isEmail = (v) => /^[^\s@]+@[^\s@]+\.[a-z]{2,}$/i.test(v);

async function handleLead(req, res) {
  const ip = (req.socket.remoteAddress || 'x').replace(/^::ffff:/, '');
  if (rateLimited(ip)) return sendJson(res, 429, { ok: false, errore: 'Troppe richieste. Riprova più tardi.' });

  let payload;
  try {
    payload = JSON.parse(await readBody(req));
  } catch (e) {
    return sendJson(res, e.message === 'PAYLOAD_TOO_LARGE' ? 413 : 400, { ok: false, errore: 'Richiesta non valida.' });
  }

  // honeypot: i bot compilano il campo nascosto
  if (clean(payload.website)) return sendJson(res, 200, { ok: true, rif: 'FDL-OK' });

  const nome = clean(payload.nome, 120);
  const email = clean(payload.email, 180);
  const messaggio = clean(payload.messaggio, 4000);
  const tipo = ['consulenza', 'evento', 'contatto'].includes(payload.tipo) ? payload.tipo : 'contatto';
  const evento = clean(payload.evento, 200);
  const errors = [];

  if (nome.length < 2) errors.push('nome');
  if (!isEmail(email)) errors.push('email');
  if (messaggio.length < 3) errors.push('messaggio');
  if (payload.privacy !== true) errors.push('privacy');
  if (tipo === 'evento' && !evento) errors.push('evento');

  if (errors.length) {
    return sendJson(res, 400, { ok: false, errore: 'Controlla i campi: ' + errors.join(', '), campi: errors });
  }

  const rif = 'FDL-' + Date.now().toString(36).toUpperCase().slice(-6) + '-' + crypto.randomBytes(2).toString('hex').toUpperCase();
  const record = {
    rif,
    ts: new Date().toISOString(),
    tipo,
    evento,
    nome,
    email,
    telefono: clean(payload.telefono, 40),
    sede: clean(payload.sede, 40),
    data_preferita: clean(payload.data_preferita, 12),
    partecipanti: clean(payload.partecipanti, 3),
    messaggio,
    marketing: payload.marketing === true,
    privacy: true,
    pagina: clean(payload.pagina, 200),
  };

  await fsp.appendFile(LEADS_FILE, JSON.stringify(record) + '\n', 'utf8');
  sendJson(res, 201, { ok: true, rif });
}

async function handleNewsletter(req, res) {
  const ip = (req.socket.remoteAddress || 'x').replace(/^::ffff:/, '');
  if (rateLimited(ip)) return sendJson(res, 429, { ok: false, errore: 'Troppe richieste. Riprova più tardi.' });

  let payload;
  try {
    payload = JSON.parse(await readBody(req, 8 * 1024));
  } catch (e) {
    return sendJson(res, e.message === 'PAYLOAD_TOO_LARGE' ? 413 : 400, { ok: false, errore: 'Richiesta non valida.' });
  }

  if (clean(payload.website)) return sendJson(res, 201, { ok: true });

  const email = clean(payload.email, 180);
  if (!isEmail(email) || payload.privacy !== true) {
    return sendJson(res, 400, { ok: false, errore: 'Controlla l’indirizzo email e accetta l’informativa privacy.' });
  }

  const record = {
    ts: new Date().toISOString(),
    email,
    stato: 'in-attesa',
    privacy: true,
    pagina: clean(payload.pagina, 200),
  };
  await fsp.appendFile(NEWSLETTER_FILE, JSON.stringify(record) + '\n', 'utf8');
  sendJson(res, 201, { ok: true });
}

/* ---------------- File statici ---------------- */
const cache = new Map(); // path -> { mtime, type, raw, gz, br, hash }

function cspFor(html) {
  const hashes = [];
  const re = /<script(?![^>]*\ssrc=)[^>]*>([\s\S]*?)<\/script>/g;
  let m;
  while ((m = re.exec(html))) {
    const hash = crypto.createHash('sha256').update(m[1], 'utf8').digest('base64');
    hashes.push(`'sha256-${hash}'`);
  }
  const ga4 = /<meta name="fdl-ga4" content="G-[A-Z0-9]{4,20}">/.test(html);
  return [
    "default-src 'self'",
    `script-src 'self' ${hashes.join(' ')}${ga4 ? ' https://www.googletagmanager.com' : ''}`.trim(),
    "style-src 'self'",
    `img-src 'self' data:${ga4 ? ' https://*.google-analytics.com https://www.googletagmanager.com' : ''}`,
    "font-src 'self'",
    `connect-src 'self'${ga4 ? ' https://*.google-analytics.com https://*.analytics.google.com https://www.googletagmanager.com' : ''}`,
    "form-action 'self'",
    "frame-ancestors 'none'",
    "base-uri 'self'",
    "object-src 'none'",
    "upgrade-insecure-requests",
  ].join('; ');
}

async function serveStatic(req, res) {
  const url = new URL(req.url, 'http://localhost');
  let pathname = decodeURIComponent(url.pathname);
  if (pathname.endsWith('/')) pathname += 'index.html';
  if (!path.extname(pathname)) {
    // URL puliti: /eventi/ -> eventi/index.html ; /eventi -> redirect 301
    if (fs.existsSync(path.join(SITE, pathname, 'index.html'))) {
      res.writeHead(301, { Location: pathname + '/' + url.search, 'Cache-Control': 'public, max-age=3600' });
      return res.end();
    }
    if (fs.existsSync(path.join(SITE, pathname + '.html'))) pathname += '.html';
  }

  const filePath = path.join(SITE, path.normalize(pathname).replace(/^(\.\.[/\\])+/, ''));
  if (!filePath.startsWith(SITE)) return sendJson(res, 403, { ok: false });

  let stat;
  try {
    stat = await fsp.stat(filePath);
    if (stat.isDirectory()) throw new Error('dir');
  } catch {
    const nf = path.join(SITE, '404.html');
    const html = await fsp.readFile(nf, 'utf8');
    const body = Buffer.from(html);
    res.writeHead(404, {
      'Content-Type': 'text/html; charset=utf-8',
      'Content-Length': body.length,
      'Content-Security-Policy': cspFor(html),
      'X-Content-Type-Options': 'nosniff',
      'Referrer-Policy': 'strict-origin-when-cross-origin',
    });
    return res.end(req.method === 'HEAD' ? undefined : body);
  }

  const ext = path.extname(filePath).toLowerCase();
  const type = MIME[ext] || 'application/octet-stream';
  const isHtml = ext === '.html';

  let meta = cache.get(filePath);
  if (!meta || meta.mtime !== stat.mtimeMs) {
    const raw = await fsp.readFile(filePath);
    meta = { mtime: stat.mtimeMs, type, raw, hash: crypto.createHash('sha1').update(raw).digest('hex') };
    if (['.html', '.css', '.js', '.json', '.xml', '.txt', '.webmanifest', '.svg'].includes(ext)) {
      meta.gz = zlib.gzipSync(raw, { level: 9 });
      meta.br = zlib.brotliCompressSync(raw, {
        params: { [zlib.constants.BROTLI_PARAM_QUALITY]: 11, [zlib.constants.BROTLI_PARAM_SIZE_HINT]: raw.length },
      });
    }
    if (cache.size > 200) cache.clear();
    cache.set(filePath, meta);
  }

  const accepts = req.headers['accept-encoding'] || '';
  let body = meta.raw;
  let encoding = null;
  if (meta.br && /\bbr\b/.test(accepts)) {
    body = meta.br;
    encoding = 'br';
  } else if (meta.gz && /\bgzip\b/.test(accepts)) {
    body = meta.gz;
    encoding = 'gzip';
  }

  const etag = `W/"${meta.hash}"`;
  const headers = {
    'Content-Type': type,
    'Content-Length': body.length,
    ETag: etag,
    'Last-Modified': new Date(stat.mtimeMs).toUTCString(),
    'Cache-Control': isHtml ? 'no-cache' : 'public, max-age=604800',
    'X-Content-Type-Options': 'nosniff',
    'Referrer-Policy': 'strict-origin-when-cross-origin',
    'X-Frame-Options': 'DENY',
    'Permissions-Policy': 'camera=(), microphone=(), geolocation=()',
  };
  if (encoding) {
    headers['Content-Encoding'] = encoding;
    headers.Vary = 'Accept-Encoding';
  }
  if (isHtml) {
    headers['Content-Security-Policy'] = cspFor(meta.raw.toString('utf8'));
  }

  if (req.headers['if-none-match'] === etag) {
    res.writeHead(304, { ETag: etag, 'Cache-Control': headers['Cache-Control'] });
    return res.end();
  }

  res.writeHead(200, headers);
  res.end(req.method === 'HEAD' ? undefined : body);
}

/* ---------------- Router ---------------- */
const server = http.createServer(async (req, res) => {
  const url = new URL(req.url, 'http://localhost');
  try {
    if (url.pathname === '/api/visite' && (req.method === 'GET' || req.method === 'HEAD')) {
      const count = url.searchParams.get('conta') !== '0';
      return sendJson(res, 200, visitSnapshot(count && req.method === 'GET'));
    }
    if (url.pathname === '/api/prenotazioni' && req.method === 'POST') {
      return await handleLead(req, res);
    }
    if (url.pathname === '/api/prenotazioni') return sendJson(res, 405, { ok: false });
    if (url.pathname === '/api/newsletter' && req.method === 'POST') {
      return await handleNewsletter(req, res);
    }
    if (url.pathname === '/api/newsletter') return sendJson(res, 405, { ok: false });
    if (req.method !== 'GET' && req.method !== 'HEAD') return sendJson(res, 405, { ok: false });
    await serveStatic(req, res);
  } catch (err) {
    console.error('Errore server:', err.message);
    if (!res.headersSent) sendJson(res, 500, { ok: false, errore: 'Errore interno' });
    else res.end();
  }
});

server.listen(PORT, HOST, () => {
  console.log(`Fiori di Luce — anteprima su http://${HOST}:${PORT}`);
  console.log(`Document root: ${SITE}`);
});
