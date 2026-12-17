=== Fiori di Luce ===
Contributors: danilodauria
Tags: custom-menu, custom-logo, featured-images, translation-ready, accessibility-ready
Requires at least: 6.4
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.0.5
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Tema su misura per l’Associazione Fiori di Luce ODV: design accessibile e leggero, calendario eventi con The Events Calendar, prenotazioni con conferma email, newsletter con doppio consenso, pagina Sostienici e pagine legali.

== Descrizione ==

* Home, Chi siamo, Sedi, Staff, Eventi, Prenota, Sostienici, Contatti e documenti legali.
* Eventi da The Events Calendar, con locandina, posti disponibili, lista d’attesa, «Aggiungi al calendario» (Google Calendar e .ics), anteprima social con la locandina.
* Prenotazioni salvate nel pannello, esportabili in CSV, con conferma via email al visitatore e promemoria 24 ore prima dell’evento.
* Impostazioni in «Impostazioni → Fiori di Luce»: recapiti, testi della home, SMTP Aruba, conferma al visitatore, Google Analytics 4.
* Newsletter con doppio consenso (conferma via email) ed esportazione degli iscritti confermati.
* Immagini caricate in WebP (se il server lo supporta) e limite ai tentativi di login.

== Changelog ==

= 1.0.5 =
* Conferma via email a chi prenota o scrive, con riepilogo e codice di riferimento.
* Promemoria automatico 24 ore prima dell’evento (WP-Cron).
* Invio email autenticato via SMTP (impostazioni Aruba dedicate).
* «Aggiungi a Google Calendar» e download del file .ics nella scheda evento.
* Posti disponibili per evento e lista d’attesa automatica a esaurimento.
* Esportazione CSV delle prenotazioni, filtrabile per evento e stato.
* Nuova pagina «Sostienici» (iscrizione, 5×1000, donazioni) con newsletter a doppio consenso.
* Google Analytics 4 solo dopo il consenso del visitatore (campo ID in impostazioni; se vuoto nessuno script).
* Immagini caricate convertite in WebP e ridimensionate a 2048 px massimi.
* Limite ai tentativi di login (5 tentativi, poi 15 minuti di pausa).
* Accessibilità: focus visibile su sfondi chiari e scuri, gestione del focus nel dialog degli eventi e nel menu, messaggi di errore collegati ai campi.

= 1.0.4 =
* Locandina dell’evento nella scheda (immagine in evidenza o prima immagine del testo) e in miniatura negli elenchi.
* Anteprima social (Open Graph e X) con la locandina dell’evento.

= 1.0.3 =
* Musica d’ambiente con pulsante in alto.
* Credito esteso nel piè di pagina e indirizzo info@fioridiluce.org accanto ai pulsanti di invio.
