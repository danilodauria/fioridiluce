# Pubblicare «Fiori di Luce» sul WordPress di Aruba

Il nuovo aspetto è un **tema WordPress**: si installa dentro il WordPress che hai
già su `fioridiluce.org` e da lì continui a gestire eventi, pagine, testi e
prenotazioni. Non è un sito separato.

Pacchetto pronto: **`dist/fioridiluce-theme-1.0.5.zip`**.

Tutti i contenuti del sito attuale (testi, foto, logo, staff, numeri, contatti,
P. IVA, CV, canale YouTube, termini d’uso, documenti iubenda) sono conservati.
**Nessuna pagina esistente viene sovrascritta.**

---

## 1. Backup (5 minuti)

Dal pannello Aruba:

1. scarica tutti i file (`public_html` / `www`) via FTP o file manager;
2. esporta il database da phpMyAdmin (**Esporta → SQL**).

Con il backup si torna indietro in qualsiasi momento.

## 2. Caricare il tema

1. WordPress → **Aspetto → Temi → Aggiungi nuovo → Carica tema**.
2. Scegli `fioridiluce-theme-1.0.5.zip` → **Installa ora** → **Attiva**.

Il file pesa circa 1,7 MB (contiene anche la musica): rientra nei limiti di caricamento di Aruba.

In alternativa via FTP: carica la cartella `wp-theme/fioridiluce/` dentro
`wp-content/themes/` e attiva il tema dal pannello.

Appena attivato compare un avviso con il pulsante per creare le pagine.

## 2-bis. Se il tema è già installato (aggiornamento 1.0.4 → 1.0.5)

La versione **1.0.5** aggiunge:

- **conferma via email** a chi prenota o scrive, con riepilogo e codice di riferimento;
- **promemoria 24 ore prima** dell'evento prenotato;
- **SMTP Aruba** in *Impostazioni → Fiori di Luce* (server, porta, utente, password, mittente);
- **Aggiungi al calendario** nella scheda evento (Google Calendar e file `.ics`);
- **posti disponibili** per evento (casella laterale nell'editor dell'evento) e **lista d'attesa** automatica a esaurimento;
- **Esporta CSV** delle prenotazioni (per evento e per stato) da *Prenotazioni → Esporta CSV*;
- **pagina Sostienici** con iscrizione, 5×1000, donazioni e **newsletter con doppio consenso** (voce *Newsletter* nel pannello, con esportazione CSV degli iscritti confermati);
- **Google Analytics 4** solo dopo il consenso (campo in *Impostazioni → Fiori di Luce*; se vuoto nessuno script);
- **immagini caricate in WebP** e ridimensionate a 2048 px massimi;
- **limite ai tentativi di login** (5 tentativi, poi 15 minuti di pausa);
- migliorie di **accessibilità** (focus visibile, dialog degli eventi, messaggi di errore).

1. **Aspetto → Temi → Aggiungi nuovo → Carica tema** → carica
   `fioridiluce-theme-1.0.5.zip`.
2. WordPress dice che il tema è già installato: premi **«Sostituisci con la
   versione caricata»**. Non si perde niente, i contenuti non sono nel tema.
3. Apri una pagina qualsiasi del pannello (per esempio la **Bacheca**). Al primo
   caricamento il tema crea da solo la pagina **Sostienici**, la aggiunge al menu
   e mostra un avviso verde.
4. Vai in **Impostazioni → Fiori di Luce**:
   - compila **Email (SMTP Aruba)**: server `smtps.aruba.it`, porta `465`, SSL,
     utente e password della casella (per esempio `info@fioridiluce.org`);
   - lascia vuoto **ID Google Analytics 4** finché non decidi di attivarlo.
5. Fai una prenotazione di prova: deve arrivare l'email all'associazione e una
   **conferma** alla casella indicata.

Per i dettagli su backup, aggiornamenti e accessi vedi [MANUTENZIONE-WORDPRESS.md](MANUTENZIONE-WORDPRESS.md).

## 3. Creare pagine, menu e home (automatico)

Le pagine vengono create da sole alla prima apertura del pannello dopo
l'attivazione del tema; in alternativa vai in **Impostazioni → Fiori di Luce** e
premi **«Installa i contenuti»**.

Crea solo ciò che manca:

- Home (impostata come pagina iniziale, al posto della home attuale);
- Chi siamo · Sedi · Staff · Eventi · Prenota · Contatti;
- Termini e condizioni · Accessibilità;
- il menu principale con le cinque voci;
- le due persone dello staff e le due sedi, come voci modificabili.

**Le pagine che esistono già non vengono toccate**: la tua Privacy policy e la
tua home restano identiche nel database. Se un giorno rilanci il pulsante, non
duplica nulla.

Privacy e Cookie policy continuano a puntare ai documenti **iubenda** già usati
dal sito (li trovi in Impostazioni → Fiori di Luce, campi «Documento Privacy» e
«Documento Cookie»). Se preferisci i documenti interni al tema, svuota quei due
campi: i link useranno le pagine del sito.

## 4. Quattro controlli

- **Impostazioni → Permalink**: «Nome articolo» (`/chi-siamo/`, `/eventi/`).
- **Aspetto → Menu**: «Menu principale» assegnato alla posizione «Menu principale».
- **Impostazioni → Lettura**: homepage statica → **Home**.
- **Impostazioni → Fiori di Luce**: telefono, email, indirizzo, P. IVA, YouTube,
  mappa e **l’email che deve ricevere le prenotazioni**.

## 5. Prova completa (5 minuti)

1. Home: testi, numeri, staff, sedi, prossimo evento.
2. **Eventi**: calendario con gli eventi attuali e filtri per sede. Finché non
   pubblichi una data futura, la sezione mostra gli **ultimi eventi conclusi**
   (etichetta «Ultimi eventi»): il calendario non resta mai vuoto.
3. Una scheda evento: deve aprirsi su `/evento/nome-evento/` (stesso URL di oggi).
4. **Prenota**: invia una richiesta di prova → compare in **Prenotazioni** con un
   codice di riferimento e arriva l’email.
5. Menu da telefono: si apre e si chiude.
6. Footer: link a Privacy e Cookie (iubenda), Termini, Accessibilità.

## 6. Dove si modifica ogni cosa (tutto dal pannello)

| Cosa | Dove |
| --- | --- |
| Eventi: titolo, data, ora, luogo, descrizione, immagine | **Eventi → Aggiungi nuovo** |
| Eventi: luoghi e organizzatori | **Eventi → Sedi / Organizzatori** |
| Testi delle pagine | **Pagine → modifica** (editor a blocchi) |
| Staff: nome, ruolo, biografia, foto, CV | **Staff → modifica** (foto = Immagine in evidenza) |
| Sedi: città, regione, servizi | **Sedi → modifica** |
| Telefono, email, indirizzo, P. IVA, YouTube, mappa | **Impostazioni → Fiori di Luce** |
| Titolo e testo della home, i tre numeri | **Impostazioni → Fiori di Luce** |
| Documenti Privacy e Cookie | **Impostazioni → Fiori di Luce** (link) |
| Prenotazioni ricevute | **Prenotazioni** |
| Menu | **Aspetto → Menu** |
| Immagini | **Media** |
| Locandina di un evento | **Immagine in evidenza** nell’evento, oppure la prima immagine inserita nel testo |
| Musica di sottofondo | file del tema (vedi 6-bis); per i visitatori c’è il pulsante in alto |

Un evento pubblicato in **Eventi → Aggiungi nuovo** compare da solo nella home,
nel calendario della pagina Eventi, nel modulo Prenota (già selezionato) e nella
sua scheda `/evento/…`, senza toccare file.

Per la **locandina** ci sono due strade, entrambe valide: nel pannello
dell’evento compila **Immagine in evidenza** (colonna a destra), oppure inserisci
l’immagine come prima cosa nel testo dell’evento. Nella scheda viene mostrata in
grande, negli elenchi come miniatura; se il JPEG è molto pesante, WordPress ne
crea da solo le versioni ridotte.

L’archivio del plugin (`/calendario/`) rimanda alla pagina Eventi: un solo
calendario, nessun doppione. Gli URL degli eventi restano `/evento/…`.

## 6-bis. Musica di sottofondo

In alto, accanto al menu, c’è il pulsante **«Attiva musica»**. Diventa **«Musica
attiva»** quando la traccia suona: un clic la spegne, un altro la riaccende. La
scelta resta memorizzata **solo sul dispositivo del visitatore** (nessun cookie,
nessun dato inviato): chi l’ha spenta non la risente tornando sul sito.

La traccia è `assets/audio/musica-zen.mp3` dentro il tema: 72 secondi in loop,
703 KB, volume basso, dissolvenza in entrata e in uscita. È **sintetizzata
appositamente** per il sito (nessun campione di terzi) ed è rilasciata nel
**pubblico dominio (CC0)**: puoi usarla, modificarla e ridistribuirla
liberamente. Lo script che la genera è `tools/genera-musica.py`.

Cose utili da sapere:

- i browser moderni **bloccano l’audio automatico**: se non parte da sola, parte
  al primo clic o scorrimento della pagina (sempre rispettando la scelta di chi
  l’ha spenta); con il «risparmio dati» attivo non viene scaricata senza un clic;
- il pulsante è sempre visibile e raggiungibile da tastiera, con lo stato letto
  dai lettori di schermo (`aria-pressed`);
- per **sostituire la traccia**: carica via FTP un altro MP3 con lo stesso nome
  in `wp-content/themes/fioridiluce/assets/audio/musica-zen.mp3` (o cambia il
  percorso in `header.php`, attributo `data-src`);
- per **togliere la musica del tutto**: cancella il file `assets/js/musica.js`
  (o il pulsante in `header.php`): il sito funziona identicamente senza.

## 7. Prenotazioni ed email

Il modulo **Prenota** e il modulo **Contatti** funzionano senza plugin:

- convalida, antispam, limite di invii;
- richiesta salvata in **Prenotazioni** (non si perde nemmeno se l’email non parte);
- notifica a **info@fioridiluce.org** (campo «Email che riceve le prenotazioni»
  in Impostazioni → Fiori di Luce: se lo svuoti, le richieste vanno all’email
  pubblica del sito, che è la stessa);
- mittente delle email: `Fiori di Luce <info@fioridiluce.org>`, con «Rispondi a»
  impostato sull’indirizzo di chi ha scritto — così rispondendo dal client di
  posta si scrive direttamente al visitatore;
- accanto ai pulsanti **«Invia la richiesta»** e **«Invia il messaggio»** è
  scritto a quale indirizzo arriva la richiesta;
- codice di riferimento per chi prenota.

Se le email non arrivano, Aruba richiede l’invio autenticato: installa un plugin
SMTP gratuito e usa le credenziali della casella `info@fioridiluce.org`.

## 8. Plugin consigliati

Tenere:

- **The Events Calendar** (eventi e calendario) — indispensabile;
- **iubenda** se vuoi continuare a usare i suoi documenti (consigliato: sono già
  i tuoi documenti ufficiali);
- un plugin di backup (es. UpdraftPlus).

Si possono disattivare, dopo aver verificato il sito:

- WPForms (i moduli sono nel tema);
- Simply Schedule Appointments (le prenotazioni sono nel tema);
- Event Tickets, se non vendete biglietti.

## 9. Tornare indietro

- **Aspetto → Temi** → attiva il tema precedente: i contenuti restano tutti.
- Se hai cambiato lo slug degli eventi e vuoi ripristinarlo: **Eventi →
  Impostazioni → «Slug eventi»** → `eventi`.
- Il menu precedente è ancora in **Aspetto → Menu**: basta riassegnarlo.

## 10. Licenza e crediti

- Ideazione, design e sviluppo: **Danilo D’Auria** — `danilodauria.site@gmail.com`,
  indicato nell’intestazione del tema, nei metadati delle pagine e nel footer.
- Il sito è stato **realizzato gratuitamente e senza scopo di lucro** per
  l’Associazione Fiori di Luce ODV: la frase compare nel footer, sotto il
  copyright, insieme al riferimento alla licenza.
- Licenza del tema: **GNU General Public License v2 o successiva** (testo in
  `wp-theme/fioridiluce/LICENSE.txt`). È la licenza giusta per un tema
  WordPress: software libero, modificabile e redistribuibile, anche dall’ODV.
- La musica di sottofondo è originale ed è rilasciata nel **pubblico dominio
  (CC0 1.0)**: nessun diritto di terzi, nessun costo, nessuna attribuzione
  obbligatoria.
- I contenuti del sito (testi, fotografie, marchi, logo) restano di proprietà
  dell’Associazione Fiori di Luce ODV e **non** sono coperti dalla GPL.
- I font (Fraunces, Instrument Sans) sono distribuiti con licenza SIL Open Font.

Per comparire come amministratore del sito: **Utenti → Aggiungi nuovo**, email
`danilodauria.site@gmail.com`, ruolo **Amministratore**.

## 11. Se qualcosa non va

- **Pagine doppie**: non succede, l’installazione salta ciò che esiste.
- **Menu vuoto**: Aspetto → Menu → assegna «Menu principale».
- **Eventi non visibili**: The Events Calendar attivo e data impostata. Se non
  ci sono date future, la pagina Eventi mostra gli incontri conclusi; per
  tornare ai «Prossimi eventi» basta pubblicare un evento con data futura.
- **Email non ricevute**: vedi il punto 7 (SMTP).
- **Anteprima bianca o errore**: riattiva il tema precedente e segnala il messaggio.

---

### File del progetto

- `wp-theme/fioridiluce/` — sorgenti del tema (PHP, CSS, immagini, font).
- `dist/fioridiluce-theme-1.0.5.zip` — pacchetto da caricare su Aruba.
- `site/`, `build/`, `deploy-aruba/` — prima versione statica, non serve più.
