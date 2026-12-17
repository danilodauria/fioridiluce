import { chromium } from 'playwright';
const b = await chromium.launch({ args: ['--no-sandbox', '--disable-dev-shm-usage'] });
const p = await b.newPage({ viewport: { width: 1280, height: 900 } });
await p.goto(process.argv[2] || 'http://127.0.0.1:8080/evento/seminario-buone-notizie-fegato-2026/', { waitUntil: 'networkidle' });
const rows = await p.evaluate(() => performance.getEntriesByType('resource').map(r => [Math.round(r.transferSize/1024), r.name.replace(location.origin,'').slice(0,100)]).sort((a,b)=>b[0]-a[0]).slice(0,15));
rows.forEach(r => console.log(r[0] + 'KB', r[1]));
const total = await p.evaluate(() => { const nav = performance.getEntriesByType('navigation')[0]; let t = nav?.transferSize||0; performance.getEntriesByType('resource').forEach(r=>t+=r.transferSize||0); return Math.round(t/1024); });
console.log('TOTALE', total, 'KB');
await b.close();
