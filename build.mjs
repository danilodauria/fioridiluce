import fs from 'node:fs';
import path from 'node:path';
import { doc } from './build/layout.mjs';
import { SITE } from './build/content.mjs';
import { home, chiSiamo, sedi, staff, sostienici, scarica } from './build/pages-core.mjs';
import { eventi, prenota, contatti, notFound } from './build/pages-events.mjs';
import { privacy, cookie, termini, accessibilita } from './build/pages-legal.mjs';

const ROOT = path.resolve('.');
const PUBLIC = path.join(ROOT, 'public');
const OUT = path.join(ROOT, 'site');

const raw = JSON.parse(fs.readFileSync(path.join(PUBLIC, 'data', 'eventi.json'), 'utf8'));
const parse = (s) => {
  const m = String(s).match(/(\d{4})-(\d{2})-(\d{2})(?:[ T](\d{2}):(\d{2}))?/);
  return m ? new Date(+m[1], +m[2] - 1, +m[3], +(m[4] || 0), +(m[5] || 0)) : new Date(NaN);
};
const startOfToday = new Date();
startOfToday.setHours(0, 0, 0, 0);

const all = raw.events.filter((e) => !isNaN(parse(e.start)));
const upcoming = all.filter((e) => parse(e.start) >= startOfToday).sort((a, b) => parse(a.start) - parse(b.start));
const past = all.filter((e) => parse(e.start) < startOfToday).sort((a, b) => parse(b.start) - parse(a.start));

const pages = [
  home({ events: upcoming }),
  chiSiamo(),
  sedi(),
  staff(),
  eventi({ events: upcoming, past }),
  prenota({ events: upcoming }),
  contatti(),
  privacy(),
  cookie(),
  termini(),
  accessibilita(),
  sostienici(),
  scarica(),
  notFound(),
];

function copyDir(src, dest) {
  fs.mkdirSync(dest, { recursive: true });
  for (const entry of fs.readdirSync(src, { withFileTypes: true })) {
    const s = path.join(src, entry.name);
    const d = path.join(dest, entry.name);
    if (entry.isDirectory()) copyDir(s, d);
    else fs.copyFileSync(s, d);
  }
}

fs.rmSync(OUT, { recursive: true, force: true });
fs.mkdirSync(OUT, { recursive: true });
copyDir(PUBLIC, OUT);

let bytes = 0;
for (const page of pages) {
  const html = doc({ ...page, slug: page.slug });
  const rel = page.slug === '404' ? '404.html' : page.slug ? path.join(page.slug, 'index.html') : 'index.html';
  const dest = path.join(OUT, rel);
  fs.mkdirSync(path.dirname(dest), { recursive: true });
  fs.writeFileSync(dest, html);
  bytes += Buffer.byteLength(html);
  console.log(`  ${(rel === 'index.html' ? '/' : '/' + page.slug + '/').padEnd(32)} ${(Buffer.byteLength(html) / 1024).toFixed(1)} KB`);
}

// sitemap
const today = new Date().toISOString().slice(0, 10);
const urls = pages
  .filter((p) => p.slug !== '404')
  .map((p) => {
    const loc = p.slug ? `${SITE.url}/${p.slug}/` : `${SITE.url}/`;
    const priority = p.slug === '' ? '1.0' : ['eventi', 'prenota'].includes(p.slug) ? '0.9' : '0.7';
    return `  <url>\n    <loc>${loc}</loc>\n    <lastmod>${today}</lastmod>\n    <changefreq>${p.slug === 'eventi' ? 'weekly' : 'monthly'}</changefreq>\n    <priority>${priority}</priority>\n  </url>`;
  })
  .join('\n');

fs.writeFileSync(
  path.join(OUT, 'sitemap.xml'),
  `<?xml version="1.0" encoding="UTF-8"?>\n<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">\n${urls}\n</urlset>\n`,
);

fs.writeFileSync(
  path.join(OUT, 'robots.txt'),
  `# robots.txt — fioridiluce.org\nUser-agent: *\nAllow: /\nDisallow: /api/\nDisallow: /wp-admin/\n\nSitemap: ${SITE.url}/sitemap.xml\n`,
);

fs.writeFileSync(
  path.join(OUT, 'manifest.webmanifest'),
  JSON.stringify(
    {
      name: 'Fiori di Luce ODV',
      short_name: 'Fiori di Luce',
      description: 'Associazione Fiori di Luce ODV — prevenzione, formazione e sostegno per il benessere integrale.',
      start_url: '/',
      display: 'standalone',
      background_color: '#fbf8f5',
      theme_color: '#681050',
      lang: 'it',
      icons: [
        { src: '/img/icon-192.png', sizes: '192x192', type: 'image/png' },
        { src: '/img/icon-512.png', sizes: '512x512', type: 'image/png' },
      ],
    },
    null,
    1,
  ),
);

console.log(`\nBuild completata: ${pages.length} pagine, HTML totale ${(bytes / 1024).toFixed(1)} KB`);
console.log(`Eventi: ${upcoming.length} in programma, ${past.length} archiviati`);
