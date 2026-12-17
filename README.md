# Fiori di Luce ODV — sito e tema WordPress

Tema WordPress su misura e sito dell’Associazione Fiori di Luce ODV (Roma e Lecce), ideato e realizzato da Danilo D’Auria e donato gratuitamente e senza scopo di lucro all’associazione. Tema distribuito con licenza GPL (vedi `wp-theme/fioridiluce/LICENSE.txt`).

## Versione 1.0.5

Novità principali:

- Conferma via email a chi prenota o scrive, con codice di riferimento; promemoria 24 ore prima dell’evento.
- Invio autenticato via SMTP (Aruba) configurabile da WordPress.
- «Aggiungi a Google Calendar» e download `.ics` dalla scheda evento.
- Posti disponibili per evento, lista d’attesa automatica quando l’evento è pieno.
- Esportazione CSV delle prenotazioni (per evento e stato).
- Pagina «Sostienici» con iscrizione, 5×1000, donazioni e newsletter a doppio consenso (con esportazione iscritti confermati).
- Google Analytics 4 attivato solo dopo il consenso dell’utente; se l’ID non è configurato non carica nulla.
- Immagini caricate in WebP (max 2048 px), protezione dell’accesso con limite ai tentativi di login.
- Accessibilità WCAG 2.2 AA: focus visibile, gestione di dialog e menu, errori collegati ai campi.
- Guida a manutenzione, backup e 2FA in `MANUTENZIONE-WORDPRESS.md`.

## Download

Nella pagina [Releases](https://github.com/danilodauria/fioridiluce/releases/tag/v1.0.5):

- `fioridiluce-theme-1.0.5.zip` — tema WordPress da caricare in Aspetto → Temi → Aggiungi nuovo → Carica tema.
- `fioridiluce-progetto-1.0.5.zip` — progetto completo (tema, sito statico, sorgenti, guide, strumenti).

## Contenuto del progetto

- `wp-theme/fioridiluce/` — tema WordPress (PHP, JS, CSS, immagini, audio).
- `build/`, `build.mjs`, `server.mjs` — generatore del sito statico e server di anteprima.
- `public/`, `site/` — sorgenti e output del sito statico (14 pagine).
- `tools/` — test JS e controllo accessibilità (axe).
- `deploy-aruba/` — file per la pubblicazione su Aruba.
- `README.md`, `INSTALLAZIONE-WORDPRESS.md`, `PUBBLICAZIONE.md`, `MANUTENZIONE-WORDPRESS.md` — guide operative.

## Verifiche fatte

- Build del sito: 14 pagine generate senza errori.
- `html-validate`: 0 errori; `node --check` su tutti i JS: OK; sintassi PHP (php-parser): 0 errori.
- Test JS: eventi 4/4, musica 21/21.
- Accessibilità: axe (WCAG 2.0/2.1/2.2 A-AA e best practice) 0 violazioni su 13 pagine del sito statico; controlli in browser del form newsletter, menu mobile, assenza di script GA senza consenso.

## Da verificare su WordPress reale (Aruba)

- Invio SMTP delle email, conferma e promemoria via WP-Cron.
- Esportazione CSV prenotazioni e iscritti newsletter.
- Conversione automatica delle immagini in WebP.
- Accessibilità del tema PHP con axe e verifica visiva delle pagine WordPress.

## Dati non inclusi nel repository

Non sono pubblicati dati personali o locali: `backup/`, `data/prenotazioni.jsonl`, `data/visite.json`, `data/newsletter.jsonl`, `artifacts/`, `node_modules/`, `server.log`.
