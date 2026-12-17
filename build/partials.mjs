import { SITE } from './content.mjs';

export const icon = {
  check: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6 9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>`,
  pin: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.7"/></svg>`,
  phone: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .8-.2 1l-2.3 2.2z" fill="currentColor"/></svg>`,
  mail: `<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>`,
  clock: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>`,
  calendar: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>`,
  arrow: `<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>`,
  download: `<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>`,
};

export const MONTHS_SHORT = ['Gen', 'Feb', 'Mar', 'Apr', 'Mag', 'Giu', 'Lug', 'Ago', 'Set', 'Ott', 'Nov', 'Dic'];
export const MONTHS_LONG = ['gennaio', 'febbraio', 'marzo', 'aprile', 'maggio', 'giugno', 'luglio', 'agosto', 'settembre', 'ottobre', 'novembre', 'dicembre'];

export function parseDate(s) {
  const m = String(s).match(/(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2}))?/);
  if (!m) return new Date(NaN);
  return new Date(+m[1], +m[2] - 1, +m[3], +(m[4] || 0), +(m[5] || 0));
}

export function eventRow(ev) {
  const d = parseDate(ev.start);
  const time = ev.allDay ? 'Tutto il giorno' : `ore ${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`;
  return `<article class="event-row reveal">
  <div class="event-date">
    <span class="event-date__day">${d.getDate()}</span>
    <span class="event-date__month">${MONTHS_SHORT[d.getMonth()]} ${d.getFullYear()}</span>
  </div>
  <div>
    <h3 class="event-row__title">${ev.title}</h3>
    <p class="event-row__meta">
      <span>${time}</span>
      ${ev.venue ? `<span>${ev.venue}</span>` : ''}
    </p>
  </div>
  <div class="event-row__cta">
    <a class="btn btn--ghost btn--sm" href="prenota/?evento=${encodeURIComponent(ev.slug)}">Prenota</a>
  </div>
</article>`;
}

export function ctaBand({
  title = 'Prenota una consulenza',
  text = 'L’Associazione Fiori di Luce, nel cuore della comunità, offre supporto d’eccellenza. La nostra missione è garantire che ogni persona si senta accolta, sostenuta e compresa. Contattaci oggi stesso!',
  primary = { label: 'Prenota online', href: '/prenota/' },
} = {}) {
  return `<section class="section">
  <div class="container">
    <div class="cta-band reveal">
      <div class="cta-band__inner">
        <div>
          <h2>${title}</h2>
          <p>${text}</p>
        </div>
        <div class="cta-band__actions">
          <a class="btn btn--light btn--lg" href="${primary.href}">${primary.label}</a>
          <a class="btn btn--outline-light" href="tel:${SITE.phoneHref}">${SITE.phone}</a>
        </div>
      </div>
    </div>
  </div>
</section>`;
}

export function pageHero({ title, text, breadcrumb, extra = '' }) {
  const crumbs = (breadcrumb || []).map((c, i, arr) =>
    i === arr.length - 1
      ? `<li aria-current="page">${c.label}</li>`
      : `<li><a href="${c.href}">${c.label}</a></li>`,
  ).join('');
  return `<section class="page-hero">
  <div class="container">
    <nav class="breadcrumb" aria-label="Percorso di navigazione"><ol>${crumbs}</ol></nav>
    <h1>${title}</h1>
    <p>${text}</p>
    ${extra}
  </div>
</section>`;
}

export const dotSphere = `<svg class="hero__dots" viewBox="0 0 120 120" aria-hidden="true" focusable="false">
  <defs><radialGradient id="dg" cx="50%" cy="50%" r="50%"><stop offset="0%" stop-color="#681050"/><stop offset="100%" stop-color="#681050" stop-opacity="0"/></radialGradient></defs>
  <g fill="#681050">
    ${Array.from({ length: 90 }, (_, i) => {
      const a = i * 2.399963;
      const r = 6 + Math.sqrt(i / 90) * 46;
      const x = 60 + Math.cos(a) * r;
      const y = 60 + Math.sin(a) * r;
      const rad = i % 7 === 0 ? 1.6 : 0.9;
      return `<circle cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="${rad}" opacity="${(0.25 + (1 - r / 52) * 0.6).toFixed(2)}"/>`;
    }).join('')}
  </g>
</svg>`;
