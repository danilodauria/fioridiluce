import { chromium } from 'playwright';
import fs from 'node:fs';

const BASE = 'http://127.0.0.1:3001';
const OUT = 'artifacts';
fs.mkdirSync(OUT, { recursive: true });

const browser = await chromium.launch({ args: ['--no-sandbox', '--disable-dev-shm-usage'] });
const errors = [];
const failed = [];

async function newPage(opts) {
  const ctx = await browser.newContext(opts);
  const page = await ctx.newPage();
  page.on('console', (m) => { if (m.type() === 'error') errors.push(m.text()); });
  page.on('pageerror', (e) => errors.push('pageerror: ' + e.message));
  page.on('requestfailed', (r) => failed.push(r.url() + ' ' + r.failure()?.errorText));
  return { ctx, page };
}

async function accept(page) {
  const btn = page.locator('[data-accept]');
  if (await btn.isVisible().catch(() => false)) {
    await btn.click();
    await page.waitForTimeout(350);
  }
}

async function shot(page, name, { full = false } = {}) {
  if (full) {
    await page.evaluate(async () => {
      const step = window.innerHeight * 0.8;
      for (let y = 0; y < document.body.scrollHeight; y += step) {
        window.scrollTo(0, y);
        await new Promise((r) => setTimeout(r, 90));
      }
      window.scrollTo(0, 0);
    });
    await page.waitForTimeout(900);
  }
  await page.screenshot({ path: `${OUT}/${name}.png`, fullPage: full });
  console.log('  shot', name);
}

/* -------- desktop -------- */
const d = await newPage({ viewport: { width: 1440, height: 900 }, locale: 'it-IT' });
const page = d.page;

await page.goto(BASE + '/', { waitUntil: 'networkidle' });
await page.waitForTimeout(900);
await shot(page, '00-home-cookie'); // banner visibile
await accept(page);
await page.waitForTimeout(400);
await shot(page, '01-home-hero');
await shot(page, 'home-full', { full: true });

const perf = await page.evaluate(() => {
  const byType = {};
  let total = 0;
  performance.getEntriesByType('resource').forEach((r) => {
    byType[r.initiatorType] = (byType[r.initiatorType] || 0) + (r.transferSize || 0);
    total += r.transferSize || 0;
  });
  return { total, byType, nodes: document.querySelectorAll('*').length };
});
console.log('  peso trasferito:', (perf.total / 1024).toFixed(0), 'KB', JSON.stringify(perf.byType), 'nodi:', perf.nodes);

await page.locator('#staff').scrollIntoViewIfNeeded();
await page.waitForTimeout(700);
await shot(page, '02-home-staff');

await page.goto(BASE + '/eventi/', { waitUntil: 'networkidle' });
await page.waitForTimeout(900);
await shot(page, '03-eventi-top');
const day = page.locator('.calendar__day.has-event').first();
if (await day.count()) {
  await day.click();
  await page.waitForTimeout(500);
  await shot(page, '04-eventi-giorno');
  await page.locator('[data-events-list] [data-open]').first().click();
  await page.waitForTimeout(500);
  await shot(page, '05-evento-dialog');
  await page.keyboard.press('Escape');
  await page.waitForTimeout(300);
}
await shot(page, 'eventi-full', { full: true });

await page.goto(BASE + '/prenota/?evento=yoga-respiro-consapevole-2026', { waitUntil: 'networkidle' });
await page.waitForTimeout(800);
await shot(page, '06-prenota');
await page.fill('#nome', 'Giulia Bianchi');
await page.fill('#email', 'giulia.bianchi@example.com');
await page.fill('#telefono', '3339876543');
await page.fill('#messaggio', 'Vorrei partecipare al corso di yoga del 28 novembre.');
await page.check('input[name="privacy"]');
await page.click('button[type="submit"]');
await page.waitForSelector('#prenotazione-success:not([hidden])', { timeout: 10000, state: 'visible' });
await page.waitForTimeout(600);
await shot(page, '07-prenota-successo');
console.log('  prenotazione: ok');

await page.goto(BASE + '/contatti/', { waitUntil: 'networkidle' });
await page.waitForTimeout(700);
await shot(page, '08-contatti');

await page.goto(BASE + '/privacy-policy/', { waitUntil: 'networkidle' });
await shot(page, '10-privacy');
await page.goto(BASE + '/cookie-policy/', { waitUntil: 'networkidle' });
await shot(page, '11-cookie-policy');
await page.goto(BASE + '/chi-siamo/', { waitUntil: 'networkidle' });
await page.waitForTimeout(700);
await shot(page, '12-chi-siamo');
await page.goto(BASE + '/sedi/', { waitUntil: 'networkidle' });
await page.waitForTimeout(500);
await shot(page, '13-sedi');
await page.goto(BASE + '/staff/', { waitUntil: 'networkidle' });
await page.waitForTimeout(500);
await shot(page, '14-staff');

// preferenze cookie (nuovo contesto, nessun consenso salvato)
const c = await newPage({ viewport: { width: 1440, height: 900 }, locale: 'it-IT' });
await c.page.goto(BASE + '/eventi/', { waitUntil: 'networkidle' });
await c.page.waitForTimeout(1300);
await c.page.click('[data-prefs]');
await c.page.waitForTimeout(400);
await shot(c.page, '09-cookie-preferenze');
await c.page.click('[data-save]');
await c.page.waitForTimeout(300);
console.log('  banner chiuso dopo salvataggio:', (await c.page.locator('#cookie-banner.is-open').count()) === 0);
await c.ctx.close();

await d.ctx.close();

/* -------- mobile -------- */
const mob = await newPage({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, hasTouch: true, locale: 'it-IT' });
const m = mob.page;
await m.goto(BASE + '/', { waitUntil: 'networkidle' });
await m.waitForTimeout(900);
await accept(m);
await m.evaluate(() => window.scrollTo(0, 0));
await m.waitForTimeout(400);
await shot(m, '20-mobile-home');
await m.click('.nav-toggle');
await m.waitForTimeout(500);
await shot(m, '21-mobile-menu');
await m.keyboard.press('Escape');
await m.goto(BASE + '/eventi/', { waitUntil: 'networkidle' });
await m.waitForTimeout(900);
await shot(m, '22-mobile-eventi');
await m.evaluate(() => window.scrollTo(0, 420));
await m.waitForTimeout(400);
await shot(m, '22b-mobile-eventi-lista');
await m.goto(BASE + '/prenota/', { waitUntil: 'networkidle' });
await m.waitForTimeout(700);
await shot(m, '23-mobile-prenota');
await mob.ctx.close();

console.log('\nErrori console:', errors.length ? errors : 'nessuno');
console.log('Richieste fallite:', failed.length ? failed : 'nessuna');
await browser.close();
