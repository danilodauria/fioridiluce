import { chromium } from 'playwright';
import fs from 'node:fs';

const axe = fs.readFileSync('node_modules/axe-core/axe.min.js', 'utf8');
const pages = ['/', '/chi-siamo/', '/sedi/', '/staff/', '/eventi/', '/prenota/', '/contatti/', '/sostienici/', '/scarica/', '/privacy-policy/', '/cookie-policy/', '/termini-e-condizioni/', '/accessibilita/'];
const browser = await chromium.launch({ args: ['--no-sandbox', '--disable-dev-shm-usage'] });
let total = 0;

for (const p of pages) {
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, locale: 'it-IT', bypassCSP: true });
  const page = await ctx.newPage();
  await page.goto('http://127.0.0.1:3001' + p, { waitUntil: 'networkidle' });
  const accept = page.locator('[data-accept]');
  if (await accept.isVisible().catch(() => false)) { await accept.click(); await page.waitForTimeout(300); }
  await page.addScriptTag({ content: axe });
  const res = await page.evaluate(async () => {
    const r = await window.axe.run(document, {
      runOnly: { type: 'tag', values: ['wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'best-practice'] },
    });
    return r.violations.map((v) => ({ id: v.id, impact: v.impact, help: v.help, nodes: v.nodes.map((n) => n.target.join(' ') + ' :: ' + (n.failureSummary || '').split('\n')[1]) }));
  });
  total += res.length;
  console.log(`\n${p} — ${res.length} violazioni`);
  res.forEach((v) => console.log(`  [${v.impact}] ${v.id}: ${v.help}\n    ${v.nodes.slice(0, 4).join('\n    ')}`));
  await ctx.close();
}
console.log('\nTOTALE violazioni:', total);
await browser.close();
