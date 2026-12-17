# Pubblicazione su Aruba

> **Nota importante:** in questa fase non è stato pubblicato nulla. Questa guida
> descrive i passaggi da fare quando si decide di andare online. Nessuna password
> di Aruba o di WordPress deve essere condivisa in chat: si lavora caricando file
> dal pannello di controllo o via FTP.

## 0. Prima di tutto: backup

Dal pannello Aruba (o con un plugin di backup) scarica:

1. tutti i file del sito (cartella `public_html` / `www`);
2. un export del database WordPress.

Senza backup non si tocca la produzione.

---

## Fase 1 — Anteprima sul dominio reale (consigliata, zero rischi)

Serve a vedere il nuovo sito su `fioridiluce.org` senza toccare quello attuale.

1. Nella cartella pubblica crea una sottocartella, ad esempio `anteprima/`.
2. Carica **il contenuto** di `site/` (non la cartella `site` stessa) dentro `anteprima/`.
3. Copia `deploy-aruba/.htaccess` in `anteprima/` e correggi il redirect canonico
   (per una sottocartella va disattivato: commenta le righe del blocco «URL canonico»).
4. Apri `https://www.fioridiluce.org/anteprima/`.

Il contatore e il modulo di prenotazione in questa fase non funzionano (mancano le API PHP):
è normale, servono nella configurazione di produzione descritta sotto.

---

## Fase 2 — Messa online

### Opzione A — Sito statico veloce, WordPress resta per l'area riservata

È la strada che corrisponde all'anteprima: massime prestazioni e SEO, manutenzione minima.

**Prima di iniziare:** salva una copia della home attuale e dei contenuti WordPress.

1. **Carica il sito**
   - copia il contenuto di `site/` nella cartella pubblica del dominio;
   - carica `deploy-aruba/.htaccess` nella stessa cartella;
   - carica `deploy-aruba/api/` (i due file `.php`);
   - crea `data/` con dentro `.htaccess` e permessi di scrittura (755/775).

2. **Verifica le API**
   - `https://www.fioridiluce.org/api/visite` deve restituire `{"total":...}`
   - `https://www.fioridiluce.org/data/visite.json` deve restituire **403**
   - il contatore in fondo alla home deve mostrare i numeri.

3. **Prenotazioni**
   - apri `api/prenotazioni.php` e controlla `DESTINATARIO` (già `info@fioridiluce.org`);
   - l'indirizzo in `MITTENTE` deve appartenere al dominio, altrimenti Aruba scarta la mail;
   - fai una prenotazione di prova: deve arrivare l'email e comparire una riga in
     `data/prenotazioni.jsonl`.

4. **Se WordPress resta attivo** (per `/wp-admin`), aggiungi in fondo al `.htaccess`
   le regole REST di WordPress, altrimenti l'editor a blocchi non funziona:

   ```apache
   RewriteRule ^wp-json/?(.*)$ /index.php?rest_route=/$1 [L,QSA]
   ```

   Tieni presente che le pagine WordPress con lo stesso indirizzo delle nuove pagine
   statiche non saranno più raggiungibili: i file hanno la precedenza.

5. **Aggiornare gli eventi**
   - con WordPress attivo: `npm run import:eventi` scarica gli eventi pubblicati
     (The Events Calendar) e aggiorna `public/data/eventi.json`;
   - poi `npm run build` e ricarica `site/` sul server.
   - Se preferisci non usare Node in locale, si può modificare a mano
     `data/eventi.json` (una voce per evento) e ricaricarlo.

6. **Dopo la pubblicazione**
   - Google Search Console: invia `https://www.fioridiluce.org/sitemap.xml`;
   - richiedi l'indicizzazione di home, `/eventi/`, `/prenota/`;
   - controlla che i vecchi link `/evento/...` finiscano su `/eventi/` (301);
   - attiva HSTS solo quando tutto il sito risponde in HTTPS.

### Opzione B — Restyling dentro WordPress (tema)

Se preferisci continuare a gestire tutto da WordPress (pagine, eventi, biglietti),
il design va trasferito in un tema:

- `theme.json` con palette, tipografia e spaziature del nuovo design;
- `style.css` con i componenti (header, hero, card, eventi, moduli);
- template per home, pagine, archivio eventi e singolo evento;
- integrazione con The Events Calendar / Event Tickets / Simply Schedule Appointments
  già installati, così le prenotazioni restano in WordPress.

Questa strada richiede accesso al pannello e una fase di test su un tema child,
ma permette di non cambiare il flusso di lavoro attuale.

---

## Checklist di collaudo (da fare dopo il caricamento)

- [ ] Home, chi siamo, sedi, staff, eventi, prenota, contatti: tutte raggiungibili
- [ ] Calendario: mesi, filtri e scheda evento funzionanti
- [ ] Prenotazione: email ricevuta + codice di riferimento mostrato
- [ ] Contatore visite visibile e non replicato nella stessa sessione
- [ ] Banner cookie: accetta, rifiuta, preferenze, riapertura dal footer
- [ ] Privacy, cookie, termini, accessibilità raggiungibili dal footer
- [ ] Prova da telefono: menu, calendario, modulo
- [ ] `sitemap.xml` e `robots.txt` corretti
- [ ] Test PageSpeed/GTmetrix dopo la pubblicazione (con CDN Aruba se disponibile)

## Se qualcosa non funziona

| Sintomo | Causa probabile |
| --- | --- |
| Contatore non appare | `/api/visite` non raggiungibile o `data/` non scrivibile |
| Prenotazione: errore generico | permessi su `data/`, `mail()` disabilitata, mittente non del dominio |
| Email non arriva | casella piena, filtro antispam, `MITTENTE` non valido |
| 500 su tutto il sito | errore nel `.htaccess`: ripristina la versione precedente |
| Pagina vecchia ancora visibile | cache browser o cache del server: svuota e riprova |
