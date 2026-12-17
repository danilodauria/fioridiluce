import { chromium } from 'playwright';
const b = await chromium.launch({ args: ['--no-sandbox', '--disable-dev-shm-usage'] });
const ctx = await b.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, reducedMotion: 'reduce' });
const p = await ctx.newPage();
await p.goto('http://127.0.0.1:8080/', { waitUntil: 'domcontentloaded' });
await p.waitForTimeout(1200);
const btn = p.locator('[data-accept]');
if (await btn.isVisible().catch(() => false)) await btn.click({ force: true }).catch(() => {});
await p.evaluate(() => window.scrollTo(0, 0));
await p.waitForTimeout(400);
console.log('innerHeight', await p.evaluate(() => window.innerHeight));
await p.screenshot({ path: 'artifacts/wp/mobile-home-top.png' });
await p.evaluate(async () => {
  const step = window.innerHeight * 0.8;
  for (let y = 0; y < document.body.scrollHeight; y += step) { window.scrollTo(0, y); await new Promise(r => setTimeout(r, 60)); }
  window.scrollTo(0, 0);
});
await p.waitForTimeout(500);
await p.screenshot({ path: 'artifacts/wp/mobile-home-full.png', fullPage: true });

await p.locator('.nav-toggle').click();
await p.waitForTimeout(400);
await p.screenshot({ path: 'artifacts/wp/mobile-menu.png' });
await p.keyboard.press('Escape');

await p.goto('http://127.0.0.1:8080/eventi/', { waitUntil: 'domcontentloaded' });
await p.waitForTimeout(1200);
await p.evaluate(() => window.scrollTo(0, 0));
await p.waitForTimeout(300);
await p.screenshot({ path: 'artifacts/wp/mobile-eventi.png' });
console.log('day buttons', await p.locator('[data-day]').count());
await b.close();
