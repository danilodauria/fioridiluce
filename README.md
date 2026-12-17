# Fiori di Luce — nuovo sito WordPress

Il restyling è confezionato come **tema WordPress** da installare sul WordPress
già presente su Aruba: si continua a gestire tutto dal pannello (eventi,
pagine, testi, prenotazioni) con la nuova veste grafica.

- Repository GitHub: <https://github.com/danilodauria/fioridiluce>
- Release 1.0.5 (tema e progetto completo): <https://github.com/danilodauria/fioridiluce/releases/tag/v1.0.5>
- Pacchetto pronto: `dist/fioridiluce-theme-1.0.5.zip`
- Guida passo passo: [INSTALLAZIONE-WORDPRESS.md](INSTALLAZIONE-WORDPRESS.md)
- Manutenzione (backup, aggiornamenti, accessi, 2FA): [MANUTENZIONE-WORDPRESS.md](MANUTENZIONE-WORDPRESS.md)
- Novità del tema: `wp-theme/fioridiluce/readme.txt`
- Sorgenti del tema: `wp-theme/fioridiluce/`

Requisiti: WordPress 6.4+ e PHP 8.0+. Gli eventi usano **The Events Calendar**
(gli eventi esistenti restano invariati). Nessun altro plugin è necessario.

Tutto si aggiorna dal pannello: **Eventi** (calendario), **Pagine**, **Staff**,
**Sedi**, **Prenotazioni**, **Impostazioni → Fiori di Luce**.

Novità della 1.0.5: **conferma email** e promemoria eventi, **SMTP Aruba**, **aggiungi al calendario** (Google e .ics), **posti e lista d’attesa**, **export CSV** prenotazioni, pagina **Sostienici** con **newsletter** (doppio consenso), **Google Analytics 4** solo dopo il consenso, immagini caricate in **WebP**, limite ai tentativi di login e migliorie di accessibilità. Dettagli in `wp-theme/fioridiluce/readme.txt`.

Novità della 1.0.4: la **locandina dell’evento** compare in grande nella scheda
e in miniatura negli elenchi (immagine in evidenza oppure prima immagine del testo).

Novità della 1.0.3: **musica d’ambiente** con pulsante di attivazione in alto
(traccia originale, pubblico dominio), **credito esteso** nel footer (sito
donato gratuitamente e senza scopo di lucro, licenza GPL v2+) e invio delle
richieste a **info@fioridiluce.org**, scritto anche accanto ai pulsanti.

## Crediti e licenza

Ideazione e sviluppo: **Danilo D’Auria** — `danilodauria.site@gmail.com`.

Il sito è stato realizzato **gratuitamente e senza scopo di lucro** per
l’Associazione Fiori di Luce ODV.

Tema distribuito con **GNU General Public License v2 o successiva**
(`wp-theme/fioridiluce/LICENSE.txt`): licenza libera, adatta a un’associazione
senza scopo di lucro, compatibile con WordPress. I contenuti del sito (testi,
foto, marchi) restano dell’Associazione Fiori di Luce ODV.

La musica (`wp-theme/fioridiluce/assets/audio/musica-zen.mp3`) è sintetizzata
per questo sito con `tools/genera-musica.py` ed è rilasciata nel **pubblico
dominio (CC0 1.0)**.

---

# Versione precedente: sito statico (archivio)

Le sezioni che seguono descrivono la prima versione, un sito statico autonomo
(`site/`, `build/`, `deploy-aruba/`). Restano nel progetto come riferimento, ma
per la pubblicazione su Aruba si usa il tema WordPress indicato sopra.


Anteprima completa del nuovo sito di **Associazione Fiori di Luce ODV** (`fioridiluce.org`):
restyling grafico, nuove pagine istituzionali, calendario eventi con prenotazione,
contatore visite anonimo e documenti privacy/cookie.

I contenuti originali (testi, fotografie, logo, dati dell'associazione) sono stati mantenuti.
Non è stato sostituito nulla: sono state aggiunte struttura, pagine e funzioni.

## Anteprima locale

```bash
npm install        # solo per gli strumenti di verifica (Playwright, axe)
npm start          # build + server su http://localhost:3001
```

Il server (`server.mjs`, zero dipendenze) serve `site/`, comprime in Brotli/gzip,
imposta le intestazioni di sicurezza e fornisce le due API di anteprima.

La barra in alto «Anteprima di restyling» è generata solo in build di prova:
per rimuoverla usare `PREVIEW=0 npm run build`.

## Comandi

| Comando | Cosa fa |
| --- | --- |
| `npm run build` | rigenera `site/` dalle sorgenti in `build/` + `public/` |
| `npm start` | build + server di anteprima (porta 3001) |
| `npm run serve` | solo server, senza ricostruire |
| `npm run import:eventi` | importa gli eventi da WordPress/The Events Calendar in `public/data/eventi.json` |
| `npm run check:html` | validazione HTML di tutte le pagine |
| `npm run check:a11y` | test accessibilità WCAG 2.1 AA con axe (0 violazioni) |
| `npm run shots` | screenshot desktop/mobile in `artifacts/` |
| `npm run check:php` | controllo sintassi PHP (`php -l`) di tutti i file del tema |
| `npm run zip:tema` | controllo PHP + creazione di `dist/fioridiluce-theme-VERSIONE.zip` (copia anche in `public/scarica/` e `site/scarica/`); se un file ha errori lo zip non viene creato. Serve PHP nel PATH oppure `PHP_BIN=/percorso/php` |

## Struttura

```
build/               sorgenti delle pagine (contenuti, layout, componenti)
  content.mjs        dati dell'associazione, staff, sedi, FAQ
  layout.mjs         <head> SEO, header, footer, banner cookie
  pages-*.mjs        home, pagine istituzionali, eventi, prenota, contatti, documenti legali
public/              asset statici (CSS, JS, immagini ottimizzate, font, dati eventi)
site/                sito compilato, pronto per la pubblicazione
deploy-aruba/        .htaccess e API PHP per l'hosting Aruba
tools/               script di verifica e import eventi
artifacts/           screenshot e report di verifica
```

## Cosa è stato mantenuto

- Testi, fotografie, logo e dati di contatto originali.
- Struttura dei contenuti: chi siamo, sedi, staff, eventi, contatti, FAQ.
- URL esistenti delle pagine principali (`/`, `/eventi/`, `/privacy-policy/`) e
  compatibilità con le vecchie pagine evento (`/evento/...` → `/eventi/`).

## Cosa è stato aggiunto

- Nuovo design system (colori del marchio, tipografia self-hosted, componenti accessibili).
- Pagine `chi-siamo`, `sedi`, `staff`, `prenota`, `contatti`.
- Calendario eventi interattivo con filtri per sede, scheda evento e archivio storico.
- Pagina di prenotazione collegata al calendario, con conferma e codice di riferimento.
- Privacy policy, cookie policy, termini e condizioni, dichiarazione di accessibilità.
- Banner consenso cookie con categorie, senza servizi di terze parti.
- Contatore visite anonimo (senza cookie, senza IP).
- SEO: dati strutturati (NGO, Event, FAQ, Breadcrumb), sitemap, robots, Open Graph,
  URL puliti e canonical coerenti.
- Performance: da ~1,28 MB e 45 richieste a ~230 KB e 13 richieste sulla home.

## Note

- I tre eventi in programma nell'anteprima sono **segnaposto dimostrativi**
  (`"demo": true` in `public/data/eventi.json`); si sostituiscono con
  `npm run import:eventi` o pubblicando i veri eventi in WordPress.
- I documenti legali sono redatti in modo completo e coerente con il sito, ma vanno
  fatti verificare dal consulente privacy dell'associazione prima della pubblicazione.
- I font (Fraunces, Instrument Sans) sono distribuiti con licenza SIL Open Font;
  le immagini provengono dal sito attuale.
- Le foto originali hanno risoluzione limitata (612–1200 px): per un uso a piena
  larghezza conviene ricaricare gli originali in alta risoluzione.

## Pubblicazione

Vedi [PUBBLICAZIONE.md](PUBBLICAZIONE.md) per i passaggi su Aruba e per le due
strade possibili (sito statico oppure restyling dentro WordPress).
