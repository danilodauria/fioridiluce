import { chromium } from 'playwright';
import fs from 'node:fs';

const BASE = process.env.BASE || 'http://127.0.0.1:8080';
const OUT = 'artifacts/wp';
fs.mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch({
  args: ['--no-sandbox', '--disable-dev-shm-usage', '--disable-gpu'],
});
const errors = [];
const failed = [];

async function open(viewport, mobile = false) {
  const ctx = await browser.newContext({ viewport, deviceScaleFactor: 1, isMobile: mobile, hasTouch: mobile, reducedMotion: 'reduce' });
  const page = await ctx.newPage();
  page.on('console', (m) => { if (m.type() === 'error') errors.push(m.text()); });
  page.on('pageerror', (e) => errors.push('pageerror: ' + e.message));
  page.on('requestfailed', (r) => failed.push(r.url() + ' ' + r.failure()?.errorText));
  return { ctx, page };
}

async function accept(page) {
  await page.waitForTimeout(900);
  const btn = page.locator('[data-accept]');
  if (await btn.isVisible().catch(() => false)) {
    await btn.click({ force: true, timeout: 4000 }).catch(() => {});
    await page.waitForTimeout(300);
  }
}

const jobs = [
  ['', 'home'],
  ['chi-siamo/', 'chi-siamo'],
  ['sedi/', 'sedi'],
  ['staff/', 'staff'],
  ['eventi/', 'eventi'],
  ['prenota/', 'prenota'],
  ['contatti/', 'contatti'],
  ['privacy-policy/', 'privacy-policy'],
];

for (const [path, name] of jobs) {
  const { ctx, page } = await open({ width: 1280, height: 820 });
  await page.goto(BASE + '/' + path, { waitUntil: 'domcontentloaded' });
  await page.waitForLoadState('networkidle').catch(() => {});
  await accept(page);
  await page.waitForTimeout(350);
  await page.screenshot({ path: `${OUT}/${name}.png` });
  await ctx.close();
}

// Home a pagina intera (solo desktop, una sola cattura lunga)
{
  const { ctx, page } = await open({ width: 1280, height: 820 });
  await page.goto(BASE + '/', { waitUntil: 'domcontentloaded' });
  await page.waitForLoadState('networkidle').catch(() => {});
  await accept(page);
  await page.evaluate(async () => {
    const step = window.innerHeight * 0.8;
    for (let y = 0; y < document.body.scrollHeight; y += step) {
      window.scrollTo(0, y);
      await new Promise((r) => setTimeout(r, 70));
    }
    window.scrollTo(0, 0);
  });
  await page.waitForTimeout(600);
  await page.screenshot({ path: `${OUT}/home-full.png`, fullPage: true });

  // calendario: conteggi e scheda evento
  await page.goto(BASE + '/eventi/', { waitUntil: 'domcontentloaded' });
  await page.waitForLoadState('networkidle').catch(() => {});
  await page.waitForTimeout(500);
  console.log('giorni con eventi:', await page.locator('[data-day]').count());
  console.log('righe evento:', await page.locator('.event-row').count());
  console.log('titolo calendario:', await page.locator('[data-cal-title]').textContent());
  const openBtn = page.locator('[data-open]').first();
  if (await openBtn.isVisible().catch(() => false)) {
    await openBtn.click();
    await page.waitForTimeout(400);
    await page.screenshot({ path: `${OUT}/eventi-dialog.png` });
    await page.keyboard.press('Escape');
  }

  // pesi
  for (const p of ['', 'eventi/', 'prenota/']) {
    await page.goto(BASE + '/' + p, { waitUntil: 'domcontentloaded' });
    await page.waitForLoadState('networkidle').catch(() => {});
    const entry = await page.evaluate(() => {
      const res = performance.getEntriesByType('resource');
      const nav = performance.getEntriesByType('navigation')[0];
      let total = nav?.transferSize || 0;
      res.forEach((x) => { total += x.transferSize || 0; });
      return { kb: Math.round(total / 1024), requests: res.length + 1 };
    });
    console.log('peso', p || 'home', JSON.stringify(entry));
  }
  await ctx.close();
}

// mobile
{
  const { ctx, page } = await open({ width: 390, height: 844 }, true);
  await page.goto(BASE + '/', { waitUntil: 'domcontentloaded' });
  await page.waitForLoadState('networkidle').catch(() => {});
  await accept(page);
  await page.waitForTimeout(400);
  await page.screenshot({ path: `${OUT}/home-mobile.png` });
  await page.goto(BASE + '/eventi/', { waitUntil: 'domcontentloaded' });
  await page.waitForLoadState('networkidle').catch(() => {});
  await page.waitForTimeout(400);
  await page.screenshot({ path: `${OUT}/eventi-mobile.png` });
  await ctx.close();
}

console.log('errori console:', JSON.stringify(errors));
console.log('richieste fallite:', JSON.stringify(failed));
await browser.close();
