# Manutenzione del sito WordPress — Fiori di Luce ODV

Checklist pratica per tenere il sito al sicuro, aggiornato e sempre recuperabile.
Nessuna password va condivisa in chat o in file: si lavora dal pannello Aruba e da WordPress.

## 1. Backup (ogni settimana, automatico)

1. **Backup Aruba**: dal pannello del hosting attiva il backup automatico (file + database) e verifica che sia schedulato almeno una volta a settimana.
2. **Copia fuori sede**: una volta al mese scarica dal pannello Aruba (o con un plugin di backup come UpdraftPlus) una copia di `public_html` e del database, e conservala su un disco o cloud personale dell’associazione.
3. **Prova di ripristino una volta all’anno**: scarica un backup e verifica di riuscire ad aprirlo. Un backup mai provato non è un backup.
4. Prima di ogni aggiornamento importante (WordPress, plugin, tema) fai un backup manuale e annota la data in un foglio condiviso.

## 2. Aggiornamenti (una volta al mese)

1. Accedi a WordPress → **Aggiornamenti**.
2. Aggiorna prima i plugin, poi WordPress, infine il tema (il pacchetto si carica da **Aspetto → Temi → Aggiungi nuovo → Carica tema**; se il tema è già presente premi «Sostituisci con la versione caricata»).
3. Dopo ogni aggiornamento apri home, Eventi, una scheda evento, Prenota e una pagina legale.
4. Controlla che **The Events Calendar** sia aggiornato e che gli eventi futuri siano visibili.
5. Se qualcosa non funziona: riattiva il tema precedente o ripristina il backup, poi indaga con calma.

## 3. Accessi e sicurezza

- **Password forte e unica** per l’amministratore di WordPress e per il pannello Aruba (almeno 16 caratteri, salvata in un gestore di password dell’associazione).
- **2FA (verifica in due passaggi)** per tutti gli account amministratore: installa un plugin di sicurezza con 2FA (per esempio *Solid Security Basic* o *Wordfence*) e attivala da **Utenti → Profilo**. Il tema blocca già l’accesso dopo 5 tentativi falliti per 15 minuti.
- **Utenti**: ognuno usa il proprio account; niente account condivisi. Chi non collabora più va rimosso subito da **Utenti**.
- **Riduci i plugin al minimo**: tieni solo The Events Calendar, un plugin di backup e uno di sicurezza/2FA. Ogni plugin in più è un rischio e un aggiornamento in più.
- **SMTP Aruba** in *Impostazioni → Fiori di Luce*: usa la casella del dominio, non lasciare l’invio predefinito dell’hosting. Prova una prenotazione dopo ogni modifica.
- Controlla di tanto in tanto che il sito sia in **HTTPS** e che il certificato sia valido.

## 4. Contenuti e dati

- **Prenotazioni** (voci private in *Prenotazioni*): esporta il CSV ogni mese (per evento o per stato) e cancellalo quando non serve più. I dati personali vanno conservati solo per il tempo indicato nell’informativa privacy.
- **Newsletter**: in *Newsletter* vedi gli iscritti confermati (doppio consenso). Esporta il CSV degli iscritti confermati quando invii una comunicazione; chi si disiscrive resta come «Disiscritto» e non va reimportato.
- **Posti evento**: il limite si imposta nella casella «Posti disponibili» dell’editor dell’evento (0 = nessun limite). Le richieste oltre il limite vanno in lista d’attesa e ricevono l’email dedicata.
- **Immagini**: le nuove immagini caricate vengono salvate in WebP (se il server lo supporta) e ridimensionate a 2048 px. Per le immagini già presenti caricate come JPG/PNG pesanti, ricarica la versione ridotta e sostituiscila nella libreria.
- **Google Analytics 4**: attivo solo se inserisci l’ID `G-…` in *Impostazioni → Fiori di Luce → Statistiche*. Lo script parte solo dopo il consenso del visitatore. Se svuoti il campo, nessuno script viene caricato.

## 5. Fuori dall’ordinario

- **Cambio hosting / dominio**: prima esporta database e file; dopo il trasferimento controlla SMTP, permalink (Impostazioni → Permalink → Salva) e invio email.
- **Email non ricevute**: verifica le credenziali SMTP in *Impostazioni → Fiori di Luce*, la casella di spam dell’associazione e che il mittente sia `@fioridiluce.org`.
- **Incidente (accesso strano, sito lento, contenuti cambiati)**: metti il sito in manutenzione, cambia le password, ripristina il backup più recente e controlla i log del pannello Aruba.
- **Nuovi amministratori**: aggiungi la 2FA subito dopo la creazione dell’account.

## 6. Controllo rapido mensile (5 minuti)

- [ ] Backup automatico attivo e ultima data disponibile.
- [ ] Aggiornamenti WordPress, The Events Calendar e tema fatti.
- [ ] Home, Eventi, una scheda evento, Prenota, Sostienici e pagine legali si aprono.
- [ ] Prenotazione di prova: email all’associazione e conferma al visitatore.
- [ ] Accesso amministratore protetto da 2FA.
- [ ] CSV prenotazioni e newsletter esportati e archiviati.
