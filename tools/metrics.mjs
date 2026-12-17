import { chromium } from 'playwright';

const targets = [
  ['attuale', 'https://www.fioridiluce.org/'],
  ['nuovo', 'http://127.0.0.1:3001/'],
  ['attuale-eventi', 'https://www.fioridiluce.org/eventi/'],
  ['nuovo-eventi', 'http://127.0.0.1:3001/eventi'],
];

const browser = await chromium.launch({ args: ['--no-sandbox', '--disable-dev-shm-usage'] });

for (const [label, url] of targets) {
  const ctx = await browser.newContext({ viewport: { width: 1440, height: 900 }, locale: 'it-IT' });
  const page = await ctx.newPage();
  try {
    const t0 = Date.now();
    await page.goto(url, { waitUntil: 'networkidle', timeout: 60000 });
    const ready = Date.now() - t0;
    const m = await page.evaluate(async () => {
      const nav = performance.getEntriesByType('navigation')[0];
      const res = performance.getEntriesByType('resource');
      const sum = res.reduce((a, r) => a + (r.transferSize || 0), 0);
      const byType = {};
      res.forEach((r) => { byType[r.initiatorType] = (byType[r.initiatorType] || 0) + (r.transferSize || 0); });
      const lcp = await new Promise((resolve) => {
        let val = 0;
        try {
          new PerformanceObserver((list) => {
            const e = list.getEntries();
            val = e[e.length - 1].startTime;
          }).observe({ type: 'largest-contentful-paint', buffered: true });
        } catch (e) {}
        setTimeout(() => resolve(Math.round(val)), 600);
      });
      return {
        html: nav?.transferSize || 0,
        total: sum + (nav?.transferSize || 0),
        requests: res.length + 1,
        byType,
        dom: document.querySelectorAll('*').length,
        lcp,
        dcl: Math.round(nav?.domContentLoadedEventEnd || 0),
        load: Math.round(nav?.loadEventEnd || 0),
      };
    });
    console.log(
      `${label.padEnd(16)} peso ${(m.total / 1024).toFixed(0)} KB · richieste ${String(m.requests).padStart(3)} · nodi ${m.dom} · LCP ${m.lcp} ms · load ${m.load} ms · rete ${ready} ms`,
    );
    console.log('   ', Object.entries(m.byType).map(([k, v]) => `${k} ${(v / 1024).toFixed(0)}KB`).join(' · '));
  } catch (e) {
    console.log(label.padEnd(16), 'ERRORE', e.message.split('\n')[0]);
  }
  await ctx.close();
}
await browser.close();
