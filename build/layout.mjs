import crypto from 'node:crypto';
import { SITE, NAV, LEGAL_LINKS } from './content.mjs';

export const esc = (s) =>
  String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

const PREVIEW = process.env.PREVIEW !== '0';

export function logo({ cls = 'brand__logo' } = {}) {
  return `<picture>
  <source srcset="/img/logo.webp" type="image/webp">
  <img class="${cls}" src="/img/logo.png" width="200" height="96" alt="Fiori di Luce — mente, corpo, anima" fetchpriority="high" decoding="async">
</picture>`;
}

export function brand() {
  return `<span class="brand__mark-wrap">
    <picture>
      <source srcset="/img/logo-mark.webp" type="image/webp">
      <img class="brand__mark" src="/img/logo-mark.png" width="46" height="46" alt="" fetchpriority="high" decoding="async">
    </picture>
  </span>
  <span class="brand__text">
    <span class="brand__name">Fiori di Luce</span>
    <span class="brand__tag">mente · corpo · anima</span>
  </span>`;
}

export function header(slug = '') {
  const items = NAV.map((n) => {
    const active = n.href === '/' ? slug === '' : n.href === `/${slug}/`;
    return `<li><a href="${n.href}"${active ? ' aria-current="page"' : ''}>${n.label}</a></li>`;
  }).join('\n        ');

  return `<a class="skip-link" href="#contenuto">Vai al contenuto</a>
${
  PREVIEW
    ? `<div class="preview-bar" role="status">
  <span><strong>Anteprima di restyling</strong> — non pubblicata. I 3 eventi in programma sono segnaposto dimostrativi.</span>
</div>`
    : ''
}
<header class="site-header" id="site-header">
  <div class="container header__inner">
    <a class="brand" href="/" aria-label="Fiori di Luce — home">${brand()}</a>
    <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principale" aria-label="Apri il menu">
      <span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
    </button>
    <nav class="nav" id="menu-principale" aria-label="Menu principale">
      <ul class="nav__list">
        ${items}
      </ul>
      <div class="nav__actions">
        <a class="btn btn--ghost btn--sm" href="tel:${SITE.phoneHref}">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .8-.2 1l-2.3 2.2z" fill="currentColor"/></svg>
          ${SITE.phone}
        </a>
        <a class="btn btn--primary btn--sm" href="/prenota/">Prenota</a>
      </div>
    </nav>
  </div>
</header>`;
}

export function footer() {
  const year = new Date().getFullYear();
  const nav = NAV.filter((n) => n.href !== '/')
    .map((n) => `<li><a href="${n.href}">${n.label}</a></li>`)
    .join('');
  const legal = LEGAL_LINKS.map((l) => `<li><a href="${l.href}">${l.label}</a></li>`).join('');

  return `<footer class="site-footer">
  <div class="container footer__grid">
    <div class="footer__brand">
      <a href="/" aria-label="Fiori di Luce — home">${logo({ cls: 'footer__logo' })}</a>
      <p class="footer__claim">Il cammino verso il tuo completo benessere e armonia interiore.</p>
      <a class="footer__social" href="${SITE.youtube}" target="_blank" rel="noopener noreferrer">
        <svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5A2.7 2.7 0 0 0 2.4 7.2C2 8.9 2 12 2 12s0 3.1.4 4.8a2.7 2.7 0 0 0 1.9 1.9c1.7.5 7.7.5 7.7.5s6 0 7.7-.5a2.7 2.7 0 0 0 1.9-1.9c.4-1.7.4-4.8.4-4.8s0-3.1-.4-4.8ZM10 15.5v-7l6 3.5-6 3.5Z"/></svg>
        Canale YouTube
      </a>
    </div>

    <nav class="footer__col" aria-label="Pagine del sito">
      <h2 class="footer__title">Pagine</h2>
      <ul class="footer__links">${nav}</ul>
    </nav>

    <div class="footer__col">
      <h2 class="footer__title">Contatti</h2>
      <address class="footer__address">
        ${SITE.legalName}<br>
        ${SITE.address.street}<br>
        ${SITE.address.cap} ${SITE.address.city} (${SITE.address.province})<br>
        <a href="tel:${SITE.phoneHref}">${SITE.phone}</a><br>
        <a href="mailto:${SITE.email}">${SITE.email}</a>
      </address>
      <p class="footer__vat">P. IVA ${SITE.vat}</p>
    </div>

    <div class="footer__col">
      <h2 class="footer__title">Documenti</h2>
      <ul class="footer__links">${legal}</ul>
      <button class="footer__cookiebtn" type="button" data-cookie-settings>Preferenze cookie</button>
      <div class="counter" data-counter hidden>
        <span class="counter__label">Visite al sito</span>
        <span class="counter__numbers"><strong data-counter-total>—</strong> totali · <strong data-counter-today>—</strong> oggi</span>
        <a class="counter__note" href="/cookie-policy/#contatore">Contatore anonimo, senza cookie</a>
      </div>
    </div>
  </div>

  <div class="container footer__bottom">
    <p>© ${year} fioridiluce.org — Tutti i diritti riservati.</p>
    <p class="footer__disclaimer">Le informazioni pubblicate hanno finalità informativa e non sostituiscono il parere di un medico.</p>
  </div>
</footer>`;
}

export function doc({ title, description, body, slug = '', schema = [], ogType = 'website', bodyClass = '' }) {
  const canonical = slug ? `${SITE.url}/${slug}/` : `${SITE.url}/`;
  const inline = schema.map((s) => JSON.stringify(s, null, 1).replace(/<\//g, '<\\/'));
  const schemas = inline
    .map((code) => `<script type="application/ld+json">${code}</script>`)
    .join('\n');
  const hashes = inline
    .map((code) => `'sha256-${crypto.createHash('sha256').update(code, 'utf8').digest('base64')}'`)
    .join(' ');
  const ga4 = /^G-[A-Z0-9]{4,20}$/.test(String(SITE.ga4 || '').trim());
  const csp = [
    "default-src 'self'",
    `script-src 'self' ${hashes}${ga4 ? ' https://www.googletagmanager.com' : ''}`.trim(),
    "style-src 'self'",
    `img-src 'self' data:${ga4 ? ' https://*.google-analytics.com https://www.googletagmanager.com' : ''}`,
    "font-src 'self'",
    `connect-src 'self'${ga4 ? ' https://*.google-analytics.com https://*.analytics.google.com https://www.googletagmanager.com' : ''}`,
    "form-action 'self'",
    "base-uri 'self'",
    "object-src 'none'",
  ].join('; ');

  return `<!DOCTYPE html>
<html lang="it">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>${esc(title)}</title>
<meta name="description" content="${esc(description)}">
<link rel="canonical" href="${canonical}">
<meta name="robots" content="index,follow,max-image-preview:large">
<meta name="theme-color" content="#681050">
<meta http-equiv="Content-Security-Policy" content="${csp}">
<meta name="author" content="Associazione Fiori di Luce ODV">
<meta property="og:type" content="${ogType}">
<meta property="og:site_name" content="Fiori di Luce">
<meta property="og:locale" content="it_IT">
<meta property="og:title" content="${esc(title)}">
<meta property="og:description" content="${esc(description)}">
<meta property="og:url" content="${canonical}">
<meta name="fdl-ga4" content="${esc(SITE.ga4 || '')}">
<meta property="og:image" content="${SITE.url}/img/og-fioridiluce.jpg">
<meta property="og:image:width" content="1200">
<meta property="og:image:height" content="630">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="${esc(title)}">
<meta name="twitter:description" content="${esc(description)}">
<meta name="twitter:image" content="${SITE.url}/img/og-fioridiluce.jpg">
<link rel="icon" href="/img/icon-32.png" sizes="32x32" type="image/png">
<link rel="apple-touch-icon" href="/img/icon-180.png">
<link rel="manifest" href="/manifest.webmanifest">
<link rel="preload" href="/fonts/fraunces-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="/fonts/instrument-sans-latin.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="/css/style.css">
${schemas}
</head>
<body${bodyClass ? ` class="${bodyClass}"` : ''}>
${header(slug)}
<noscript><p class="noscript-note">Per prenotare online è necessario JavaScript. Puoi comunque chiamarci al +39 388 172 0384 o scrivere a info@fioridiluce.org.</p></noscript>
<main id="contenuto">
${body}
</main>
${footer()}

<div class="cookie-banner" id="cookie-banner" role="dialog" aria-labelledby="cookie-title" aria-describedby="cookie-desc">
  <button class="cookie-banner__close" type="button" data-close-banner aria-label="Chiudi e accetta solo i cookie necessari">×</button>
  <div class="cookie-banner__inner">
    <div>
      <h2 id="cookie-title">Cookie e privacy</h2>
      ${/^G-[A-Z0-9]{4,20}$/.test(String(SITE.ga4 || '').trim())
        ? `<p id="cookie-desc">Questo sito usa cookie tecnici necessari, un contatore di visite anonimo e, solo con il tuo consenso, statistiche di visita con Google Analytics. Nessuna profilazione pubblicitaria. Puoi accettare, rifiutare o scegliere le preferenze. <a href="/cookie-policy/">Cookie policy</a> · <a href="/privacy-policy/">Privacy policy</a>.</p>`
        : `<p id="cookie-desc">Questo sito usa solo cookie tecnici necessari e un contatore di visite anonimo. Nessun cookie di profilazione. Puoi accettare, rifiutare o scegliere le preferenze. <a href="/cookie-policy/">Cookie policy</a> · <a href="/privacy-policy/">Privacy policy</a>.</p>`}
    </div>
    <div class="cookie-banner__actions">
      <button class="btn btn--ghost btn--sm" type="button" data-prefs>Preferenze</button>
      <button class="btn btn--ghost btn--sm" type="button" data-reject>Rifiuta</button>
      <button class="btn btn--primary btn--sm" type="button" data-accept>Accetta tutti</button>
    </div>
    <div class="cookie-banner__prefs cookie-banner__panel" tabindex="-1">
      <div class="pref-row">
        <div class="pref-row__text"><strong>Cookie tecnici</strong><span>Sempre attivi: indispensabili al funzionamento del sito e alla memorizzazione delle tue scelte.</span></div>
        <label class="switch"><input type="checkbox" checked disabled aria-label="Cookie tecnici, sempre attivi"><span></span></label>
      </div>
      <div class="pref-row">
        ${/^G-[A-Z0-9]{4,20}$/.test(String(SITE.ga4 || '').trim())
          ? `<div class="pref-row__text"><strong>Statistiche di visita</strong><span>Google Analytics, solo se acconsenti. Nessun uso pubblicitario.</span></div>
        <label class="switch"><input type="checkbox" name="analytics" aria-label="Statistiche di visita"><span></span></label>`
          : `<div class="pref-row__text"><strong>Statistiche anonime</strong><span>Solo conteggi aggregati di visita, senza identificativi e senza cookie.</span></div>
        <label class="switch"><input type="checkbox" name="analytics" aria-label="Statistiche anonime"><span></span></label>`}
      </div>
      <p class="field__hint prefs-note">Le tue preferenze restano salvate solo sul tuo dispositivo.</p>
      <button class="btn btn--primary btn--sm prefs-save" type="button" data-save>Salva preferenze</button>
    </div>
  </div>
</div>

<script src="/js/app.js" defer></script>
</body>
</html>`;
}
