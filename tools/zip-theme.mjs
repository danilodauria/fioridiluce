// Controlla la sintassi PHP di tutti i file del tema e crea il pacchetto zip.
// Uso: node tools/zip-theme.mjs [--check]
//   --check   esegue solo il controllo `php -l`, senza creare lo zip
// Variabile utile: PHP_BIN=/percorso/di/php (se `php` non è nel PATH)

import fs from 'node:fs';
import path from 'node:path';
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import PhpParser from 'php-parser';

const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const THEME_DIR = path.join(ROOT, 'wp-theme', 'fioridiluce');
const checkOnly = process.argv.includes('--check');

function findPhp() {
  const candidates = [process.env.PHP_BIN, 'php'].filter(Boolean);
  for (const bin of candidates) {
    const r = spawnSync(bin, ['-v'], { encoding: 'utf8' });
    if (!r.error && r.status === 0) return bin;
  }
  console.error('ERRORE: PHP non trovato. Installa PHP 8 oppure imposta PHP_BIN con il percorso di php.');
  process.exit(1);
}

function listPhpFiles(dir) {
  const files = [];
  for (const entry of fs.readdirSync(dir, { withFileTypes: true })) {
    const full = path.join(dir, entry.name);
    if (entry.isDirectory()) files.push(...listPhpFiles(full));
    else if (entry.name.endsWith('.php')) files.push(full);
  }
  return files.sort();
}

const php = findPhp();
const files = listPhpFiles(THEME_DIR);
if (files.length === 0) {
  console.error(`ERRORE: nessun file PHP trovato in ${path.relative(ROOT, THEME_DIR)}`);
  process.exit(1);
}

const errors = [];
let i = 0;
for (const file of files) {
  i += 1;
  const rel = path.relative(ROOT, file);
  const r = spawnSync(php, ['-l', file], { encoding: 'utf8' });
  if (r.error || r.status !== 0) {
    const msg = (r.stderr || r.stdout || r.error?.message || 'errore sconosciuto').trim().replace(/\s*\n\s*/g, ' ');
    errors.push(`${rel}: ${msg}`);
    console.error(`  [${i}/${files.length}] ERRORE  ${rel}`);
  } else {
    console.log(`  [${i}/${files.length}] ok      ${rel}`);
  }
}

// `php -l` controlla solo la sintassi: un callback senza virgolette (es.
// add_filter('hook', mia_funzione)) passa il lint ma va in errore fatale a runtime.
// Con php-parser cerchiamo i nomi di funzione usati come costanti nei callback.
const HOOK_FUNCTIONS = new Set(['add_action', 'add_filter', 'add_shortcode']);
const parser = new PhpParser.Engine({ parser: { suppressErrors: true }, ast: { withPositions: true } });
for (const file of files) {
  const rel = path.relative(ROOT, file);
  let ast;
  try {
    ast = parser.parseCode(fs.readFileSync(file, 'utf8'), rel);
  } catch {
    console.warn(`  avviso: controllo callback saltato per ${rel} (parser non supporta la sintassi)`);
    continue;
  }
  const walk = (node) => {
    if (!node || typeof node !== 'object') return;
    if (Array.isArray(node)) return node.forEach(walk);
    if (node.kind === 'call' && node.what?.kind === 'name' && HOOK_FUNCTIONS.has(String(node.what.name).toLowerCase())) {
      const cb = node.arguments?.[1];
      if (cb && (cb.kind === 'name' || cb.kind === 'constref')) {
        errors.push(`${rel}:${cb.loc?.start?.line ?? '?'}: callback '${cb.name}' senza virgolette (costante non definita, errore fatale a runtime)`);
      }
    }
    for (const [k, v] of Object.entries(node)) {
      if (k === 'loc' || k === 'leadingComments' || k === 'trailingComments') continue;
      if (v && typeof v === 'object') walk(v);
    }
  };
  walk(ast);
}

if (errors.length > 0) {
  console.error(`\nControllo PHP FALLITO: ${errors.length} errori. Zip NON creato.`);
  for (const e of errors) console.error(`- ${e}`);
  process.exit(1);
}
console.log(`\nControllo PHP superato: ${files.length} file, nessun errore di sintassi o callback senza virgolette.`);
if (checkOnly) process.exit(0);

const style = fs.readFileSync(path.join(THEME_DIR, 'style.css'), 'utf8');
const version = (style.match(/^\s*Version:\s*(\S+)/m) || [])[1];
if (!version) {
  console.error('ERRORE: versione non trovata in style.css');
  process.exit(1);
}
const name = `fioridiluce-theme-${version}.zip`;
const out = path.join(ROOT, 'dist', name);
fs.mkdirSync(path.dirname(out), { recursive: true });
fs.rmSync(out, { force: true });

const z = spawnSync('zip', ['-r', '-X', '-q', out, 'fioridiluce'], {
  cwd: path.join(ROOT, 'wp-theme'),
  stdio: 'inherit',
});
if (z.error || z.status !== 0) {
  console.error(`ERRORE: creazione di ${name} fallita.`);
  process.exit(1);
}
console.log(`Pacchetto creato: dist/${name} (${fs.statSync(out).size} byte)`);

for (const sub of ['public', 'site']) {
  const dir = path.join(ROOT, sub, 'scarica');
  if (fs.existsSync(dir)) {
    fs.copyFileSync(out, path.join(dir, name));
    console.log(`Copiato in ${sub}/scarica/${name}`);
  }
}
