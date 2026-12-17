import { chromium } from 'playwright';
const b = await chromium.launch({ args: ['--no-sandbox', '--disable-dev-shm-usage'] });
const p = await b.newPage({ viewport: { width: 1280, height: 900 } });
await p.emulateMedia({ reducedMotion: 'reduce' });
await p.goto('http://127.0.0.1:8080/evento/seminario-buone-notizie-fegato-2026/', { waitUntil: 'domcontentloaded' });
await p.waitForTimeout(1200);
const acc = p.locator('[data-accept]');
if (await acc.isVisible().catch(() => false)) await acc.click({ force: true }).catch(() => {});
await p.waitForTimeout(300);
await p.screenshot({ path: 'artifacts/wp/evento-single.png' });
const w = await p.evaluate(() => {
  const res = performance.getEntriesByType('resource');
  const nav = performance.getEntriesByType('navigation')[0];
  let total = nav?.transferSize || 0; res.forEach(r => total += r.transferSize || 0);
  return { kb: Math.round(total / 1024), requests: res.length + 1, css: res.filter(r => r.name.includes('tribe') || r.name.includes('tec')).length };
});
console.log(JSON.stringify(w));
await b.close();
