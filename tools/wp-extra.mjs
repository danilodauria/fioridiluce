import { chromium } from 'playwright';
const b = await chromium.launch({ args: ['--no-sandbox', '--disable-dev-shm-usage'] });
const ctx = await b.newContext({ viewport: { width: 1280, height: 900 }, reducedMotion: 'reduce' });
const p = await ctx.newPage();
const errs = [];
p.on('pageerror', e => errs.push(e.message));
for (const [url, name] of [['/privacy-policy/', 'privacy'], ['/evento/seminario-buone-notizie-fegato-2026/', 'evento-single'], ['/calendario/', 'calendario-archivio'], ['/chi-siamo/', 'chi-siamo']]) {
  const r = await p.goto('http://127.0.0.1:8080' + url, { waitUntil: 'domcontentloaded' });
  await p.waitForTimeout(900);
  const acc = p.locator('[data-accept]');
  if (await acc.isVisible().catch(() => false)) await acc.click({ force: true }).catch(() => {});
  await p.waitForTimeout(200);
  await p.screenshot({ path: `artifacts/wp/extra-${name}.png` });
  console.log(url, r.status(), await p.title());
}
console.log('errori', JSON.stringify(errs));
await b.close();
