import { SITE, LEGAL_LINKS } from './content.mjs';
import { pageHero } from './partials.mjs';

function legalPage({ slug, title, description, h1, intro, sections, schemaType = 'WebPage' }) {
  const toc = sections
    .filter((s) => s.toc !== false)
    .map((s, i) => `<li><a href="#${s.id}">${i + 1}. ${s.title}</a></li>`)
    .join('');

  return {
    slug,
    title,
    description,
    schema: [
      {
        '@context': 'https://schema.org',
        '@type': schemaType,
        name: title,
        url: `${SITE.url}/${slug}/`,
        dateModified: '2026-10-24',
        inLanguage: 'it-IT',
        publisher: { '@type': 'NGO', name: 'Associazione Fiori di Luce ODV' },
      },
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` },
          { '@type': 'ListItem', position: 2, name: h1, item: `${SITE.url}/${slug}/` },
        ],
      },
    ],
    body: `${pageHero({
      title: h1,
      text: intro,
      breadcrumb: [{ label: 'Home', href: '/' }, { label: h1 }],
    })}

<section class="section section--tight">
  <div class="container legal-layout">
    <nav class="toc" aria-label="Indice del documento">
      <h2>Indice</h2>
      <ol>${toc}</ol>
      <p class="field__hint mt-1">Ultimo aggiornamento: ${SITE.legalUpdated}</p>
    </nav>
    <div class="prose">
      <p class="legal-meta">Documento aggiornato il ${SITE.legalUpdated} · ${SITE.legalName} · P. IVA ${SITE.vat}</p>
      ${sections.map((s, i) => `<section id="${s.id}"><h2>${i + 1}. ${s.title}</h2>${s.body}</section>`).join('\n')}
      <p class="note mt-5">Per qualsiasi richiesta relativa ai tuoi dati personali puoi scrivere a <a href="mailto:${SITE.email}">${SITE.email}</a> oppure a mezzo posta a ${SITE.legalName}, ${SITE.address.street}, ${SITE.address.cap} ${SITE.address.city} (${SITE.address.province}).</p>
    </div>
  </div>
</section>`,
  };
}

const OWNER = `<p><strong>${SITE.legalName}</strong> (di seguito anche «Associazione» o «Titolare»)<br>
${SITE.address.street} — ${SITE.address.cap} ${SITE.address.city} (${SITE.address.province}), Italia<br>
P. IVA ${SITE.vat}<br>
Email: <a href="mailto:${SITE.email}">${SITE.email}</a> · Telefono: <a href="tel:${SITE.phoneHref}">${SITE.phone}</a></p>
<p>Il Titolare non ha nominato un Responsabile della protezione dei dati (DPO): non ricorrono i presupposti previsti dall’art. 37 del Regolamento UE 2016/679. Le richieste relative alla protezione dei dati sono gestite direttamente dal Titolare all’indirizzo indicato.</p>`;

export const privacy = () =>
  legalPage({
    slug: 'privacy-policy',
    title: 'Privacy policy — Fiori di Luce ODV',
    description:
      'Informativa sul trattamento dei dati personali ai sensi degli artt. 13 e 14 del Regolamento UE 2016/679 (GDPR) per il sito fioridiluce.org.',
    h1: 'Privacy policy',
    intro:
      'Informativa sul trattamento dei dati personali ai sensi degli articoli 13 e 14 del Regolamento UE 2016/679 (GDPR) per i visitatori e gli utenti del sito fioridiluce.org.',
    sections: [
      {
        id: 'titolare',
        title: 'Titolare del trattamento',
        body: OWNER,
      },
      {
        id: 'dati',
        title: 'Quali dati trattiamo',
        body: `<p>Trattiamo soltanto i dati necessari alle finalità descritte nella sezione successiva.</p>
<ul>
  <li><strong>Dati di navigazione.</strong> I sistemi informatici che gestiscono il sito acquisiscono, nel corso del loro normale esercizio, alcuni dati la cui trasmissione è implicita nell’uso dei protocolli di comunicazione internet (ad esempio indirizzo IP, tipo di browser, data e ora della richiesta, pagina richiesta). Questi dati sono utilizzati esclusivamente per garantire il funzionamento e la sicurezza del sito e non sono associati a utenti identificati.</li>
  <li><strong>Dati forniti volontariamente.</strong> Nome e cognome, indirizzo email, numero di telefono (facoltativo), sede o data preferita, numero di partecipanti e il contenuto del messaggio che ci invii tramite i moduli di contatto e di prenotazione.</li>
  <li><strong>Dati relativi agli eventi.</strong> Evento selezionato, eventuali richieste specifiche di partecipazione e comunicazioni successive necessarie all’organizzazione dell’iniziativa.</li>
  <li><strong>Dati particolari (art. 9 GDPR).</strong> Nei messaggi liberi potresti indicarci informazioni relative alla tua salute. Ti chiediamo di condividere solo ciò che è strettamente necessario: questi dati sono trattati solo con il tuo <strong>consenso esplicito</strong> e per rispondere alla tua richiesta di consulenza o di partecipazione.</li>
  <li><strong>Dati aggregati sul traffico.</strong> Il sito utilizza un contatore di visite interno che registra esclusivamente il numero complessivo di visualizzazioni e il numero giornaliero, senza cookie, senza indirizzo IP e senza profilazione. Non è quindi possibile risalire alle persone che hanno visitato il sito.</li>
</ul>`,
      },
      {
        id: 'finalita',
        title: 'Finalità e basi giuridiche',
        body: `<table>
<thead><tr><th scope="col">Finalità</th><th scope="col">Base giuridica</th></tr></thead>
<tbody>
<tr><td>Rispondere alle richieste inviate tramite il modulo di contatto o via email/telefono</td><td>Esecuzione di un contratto o di misure precontrattuali (art. 6.1.b GDPR) e legittimo interesse a dare riscontro (art. 6.1.f)</td></tr>
<tr><td>Gestire la richiesta di prenotazione di una consulenza e organizzare l’appuntamento</td><td>Esecuzione di misure precontrattuali e del contratto (art. 6.1.b GDPR)</td></tr>
<tr><td>Gestire l’iscrizione e la partecipazione agli eventi in calendario</td><td>Esecuzione di misure precontrattuali e del contratto (art. 6.1.b GDPR)</td></tr>
<tr><td>Trattare eventuali dati relativi alla salute che scegli di comunicarci</td><td>Consenso esplicito dell’interessato (art. 9.2.a GDPR)</td></tr>
<tr><td>Inviare aggiornamenti su eventi e iniziative (solo se hai spuntato la casella facoltativa)</td><td>Consenso (art. 6.1.a GDPR), revocabile in ogni momento</td></tr>
<tr><td>Garantire la sicurezza del sito e prevenire abusi (ad esempio richieste automatizzate)</td><td>Legittimo interesse del Titolare (art. 6.1.f GDPR)</td></tr>
<tr><td>Adempiere a obblighi di legge, contabili e fiscali</td><td>Obbligo legale (art. 6.1.c GDPR)</td></tr>
</tbody>
</table>
<p>Non utilizziamo i tuoi dati per processi decisionali automatizzati né per attività di profilazione pubblicitaria.</p>`,
      },
      {
        id: 'conferimento',
        title: 'Conferimento dei dati',
        body: `<p>Il conferimento dei dati contrassegnati come obbligatori nei moduli è necessario per poterti rispondere e gestire la richiesta: senza di essi non siamo in grado di darvi seguito. Il conferimento del numero di telefono e delle informazioni facoltative è libero e non pregiudica l’evasione della richiesta. Il consenso all’invio di comunicazioni informative è sempre facoltativo e separato rispetto alle finalità di risposta.</p>`,
      },
      {
        id: 'modalita',
        title: 'Modalità del trattamento e sicurezza',
        body: `<p>Il trattamento avviene con strumenti informatici e cartacei, secondo principi di correttezza, liceità e trasparenza, adottando misure tecniche e organizzative adeguate a proteggere i dati da accessi non autorizzati, perdita, distruzione o divulgazione (art. 32 GDPR). Tra le misure adottate: connessione cifrata HTTPS, accesso riservato al pannello di gestione, aggiornamento periodico del software, backup e credenziali individuali.</p>
<p>Il sito è ospitato presso <strong>Aruba S.p.A.</strong>, con data center situati nell’Unione Europea. Il software di gestione dei contenuti è WordPress, installato sul medesimo hosting.</p>`,
      },
      {
        id: 'destinatari',
        title: 'Destinatari e comunicazione dei dati',
        body: `<p>I dati non sono diffusi né venduti a terzi. Possono essere trattati, per conto del Titolare e per le finalità indicate, dalle seguenti categorie di destinatari:</p>
<ul>
  <li>fornitore di servizi di hosting e connettività (Aruba S.p.A.);</li>
  <li>fornitori di servizi informatici, di manutenzione del sito e di posta elettronica;</li>
  <li>collaboratori e professionisti dell’Associazione autorizzati al trattamento (art. 29 GDPR), nei limiti delle rispettive mansioni;</li>
  <li>consulenti fiscali e contabili, per gli adempimenti di legge;</li>
  <li>autorità pubbliche, quando previsto da un obbligo di legge.</li>
</ul>
<p>I fornitori che trattano dati per conto del Titolare sono nominati responsabili del trattamento ai sensi dell’art. 28 GDPR.</p>`,
      },
      {
        id: 'trasferimenti',
        title: 'Trasferimenti verso Paesi extra UE',
        body: `<p>I dati sono trattati all’interno dell’Unione Europea. Qualora in futuro fosse necessario avvalersi di fornitori stabiliti in Paesi terzi, il trasferimento avverrà solo in presenza di una decisione di adeguatezza della Commissione europea o di garanzie adeguate (clausole contrattuali standard), ai sensi degli artt. 45 e 46 GDPR, dandone informazione in questa pagina.</p>`,
      },
      {
        id: 'conservazione',
        title: 'Tempi di conservazione',
        body: `<table>
<thead><tr><th scope="col">Dati</th><th scope="col">Conservazione</th></tr></thead>
<tbody>
<tr><td>Richieste di contatto e relative risposte</td><td>24 mesi dall’ultima interazione, salvo necessità di tutela in giudizio</td></tr>
<tr><td>Prenotazioni di consulenza e iscrizioni agli eventi</td><td>24 mesi dalla data dell’evento o dell’appuntamento</td></tr>
<tr><td>Dati contabili e fiscali eventualmente connessi</td><td>10 anni, come previsto dalla normativa fiscale</td></tr>
<tr><td>Log tecnici del server</td><td>massimo 12 mesi, secondo le policy del fornitore di hosting</td></tr>
<tr><td>Consenso a comunicazioni informative</td><td>fino alla revoca del consenso</td></tr>
<tr><td>Statistiche aggregate delle visite</td><td>dati numerici aggregati, non riconducibili a persone</td></tr>
</tbody>
</table>`,
      },
      {
        id: 'diritti',
        title: 'I tuoi diritti',
        body: `<p>In ogni momento puoi esercitare, nei confronti del Titolare, i diritti previsti dagli artt. 15-22 GDPR:</p>
<ul>
  <li>accedere ai tuoi dati e ottenere una copia;</li>
  <li>chiedere la rettifica dei dati inesatti o l’integrazione di quelli incompleti;</li>
  <li>chiedere la cancellazione dei dati («diritto all’oblio»);</li>
  <li>chiedere la limitazione del trattamento;</li>
  <li>opporti al trattamento basato sul legittimo interesse;</li>
  <li>ottenere la portabilità dei dati forniti, in formato strutturato e leggibile;</li>
  <li>revocare in qualsiasi momento il consenso prestato, senza che ciò pregiudichi la liceità del trattamento svolto prima della revoca.</li>
</ul>
<p>Per esercitarli scrivi a <a href="mailto:${SITE.email}">${SITE.email}</a>: risponderemo entro un mese, prorogabile di due mesi in casi complessi. Se ritieni che il trattamento violi la normativa, puoi proporre reclamo al <a href="https://www.garanteprivacy.it" target="_blank" rel="noopener noreferrer">Garante per la protezione dei dati personali</a> o ricorrere all’autorità giudiziaria.</p>`,
      },
      {
        id: 'minori',
        title: 'Minori',
        body: `<p>Il sito non è destinato a minori di 14 anni e non raccogliamo consapevolmente dati di minori senza il consenso di chi esercita la responsabilità genitoriale. Se ritieni che un minore ci abbia fornito dati personali, scrivici: provvederemo alla cancellazione.</p>`,
      },
      {
        id: 'cookie',
        title: 'Cookie e tecnologie simili',
        body: `<p>Il sito utilizza esclusivamente cookie e memorizzazioni tecniche necessarie al funzionamento, oltre a un contatore di visite anonimo. Nessun cookie di profilazione o di marketing è attivo. Per il dettaglio completo consulta la <a href="/cookie-policy/">cookie policy</a>.</p>`,
      },
      {
        id: 'modifiche',
        title: 'Modifiche all’informativa',
        body: `<p>Questa informativa può essere aggiornata per riflettere modifiche normative o cambiamenti nei servizi offerti. La versione vigente è sempre pubblicata su questa pagina, con indicazione della data di ultimo aggiornamento. In caso di modifiche sostanziali lo segnaleremo con un avviso sul sito.</p>`,
      },
    ],
  });

export const cookie = () =>
  legalPage({
    slug: 'cookie-policy',
    title: 'Cookie policy — Fiori di Luce ODV',
    description:
      'Cookie policy del sito fioridiluce.org: cookie tecnici utilizzati, contatore visite anonimo, assenza di cookie di profilazione e modalità per gestire il consenso.',
    h1: 'Cookie policy',
    intro:
      'Cosa sono i cookie, quali utilizza questo sito e come puoi gestire le tue preferenze. In sintesi: solo cookie tecnici e nessuna profilazione.',
    sections: [
      {
        id: 'cosa-sono',
        title: 'Cosa sono i cookie',
        body: `<p>I cookie sono piccoli file di testo che i siti visitati inviano al browser dell’utente, dove vengono memorizzati per essere poi ritrasmessi agli stessi siti alla visita successiva. Tecnologie analoghe (localStorage, sessionStorage) permettono di memorizzare informazioni sul dispositivo senza inviarle al server a ogni richiesta.</p>
<p>Ai sensi dell’art. 122 del Codice in materia di protezione dei dati personali (D.lgs. 196/2003) e delle Linee guida del Garante, i cookie tecnici necessari al funzionamento del sito non richiedono consenso, mentre quelli facoltativi sì.</p>`,
      },
      {
        id: 'tecnici',
        title: 'Cookie tecnici necessari',
        body: `<p>Sono indispensabili per il funzionamento del sito e per ricordare la tua scelta sui cookie. Non richiedono consenso e non profilano l’utente.</p>
<table>
<thead><tr><th scope="col">Nome</th><th scope="col">Fornitore</th><th scope="col">Finalità</th><th scope="col">Durata</th></tr></thead>
<tbody>
<tr><td>wordpress_test_cookie</td><td>fioridiluce.org</td><td>Verifica che il browser accetti i cookie (solo pannello di amministrazione)</td><td>Sessione</td></tr>
<tr><td>wordpress_logged_in_[hash]</td><td>fioridiluce.org</td><td>Mantiene la sessione degli amministratori che accedono al pannello</td><td>14 giorni</td></tr>
<tr><td>wp-settings-[id] / wp-settings-time-[id]</td><td>fioridiluce.org</td><td>Preferenze dell’interfaccia di amministrazione</td><td>1 anno</td></tr>
<tr><td>fdl-consenso-v1 (localStorage, non cookie)</td><td>fioridiluce.org</td><td>Memorizza le tue scelte sui cookie, per non ripresentare il banner</td><td>Fino alla cancellazione</td></tr>
<tr><td>fdl_visita (sessionStorage, non cookie)</td><td>fioridiluce.org</td><td>Evita di contare più volte la stessa visita nella stessa sessione</td><td>Fine sessione</td></tr>
</tbody>
</table>
<p>I cookie di amministrazione non riguardano i visitatori: vengono impostati solo se un amministratore effettua l’accesso al pannello di gestione.</p>`,
      },
      {
        id: 'contatore',
        title: 'Contatore visite anonimo',
        body: `<p>Il numero di visite mostrato nel piè di pagina è prodotto da un contatore interno al sito. Il contatore registra soltanto:</p>
<ul>
  <li>il numero complessivo di visualizzazioni di pagina;</li>
  <li>il numero di visualizzazioni del giorno corrente.</li>
</ul>
<p>Non registra indirizzi IP, non usa cookie, non crea identificativi e non permette di ricostruire il comportamento di singoli utenti. Il valore che vedi è quindi un dato aggregato e anonimo, che non costituisce trattamento di dati personali. Nella sessione del browser viene usata una sola informazione tecnica (<code>sessionStorage</code>) per non contare più volte la stessa visita: si cancella alla chiusura della scheda.</p>`,
      },
      {
        id: 'terze-parti',
        title: 'Cookie di terze parti e contenuti esterni',
        body: `<p><strong>Non sono presenti cookie di profilazione o di marketing.</strong> Il sito non utilizza Google Analytics, Meta Pixel o altri strumenti pubblicitari.</p>
<p>Per non appesantire le pagine e per rispettare la tua privacy:</p>
<ul>
  <li>le mappe non sono incorporate: il pulsante «Apri la mappa» apre Google Maps in una nuova scheda, dove si applicano le informative di Google;</li>
  <li>i video non sono incorporati: i collegamenti portano al canale YouTube ufficiale, che applica le proprie informative solo dopo il tuo accesso;</li>
  <li>i caratteri tipografici sono ospitati sul nostro server: nessuna chiamata a Google Fonts.</li>
</ul>
<p>Se in futuro introdurremo contenuti incorporati o strumenti di analisi, aggiorneremo questa pagina e chiederemo il consenso prima di attivarli. Gli strumenti facoltativi restano bloccati finché non presti il consenso.</p>`,
      },
      {
        id: 'consenso',
        title: 'Come gestire il consenso',
        body: `<p>Alla prima visita compare un banner con tre possibilità: <strong>Accetta tutti</strong>, <strong>Rifiuta</strong> o <strong>Preferenze</strong>. Puoi modificare la scelta in qualsiasi momento dal collegamento «Preferenze cookie» presente nel piè di pagina di ogni pagina.</p>
<p>Il consenso è registrato sul tuo dispositivo e non viene inviato a terzi. Puoi anche gestire o eliminare i cookie direttamente dalle impostazioni del browser:</p>
<ul>
  <li><a href="https://support.google.com/chrome/answer/95647" target="_blank" rel="noopener noreferrer">Google Chrome</a></li>
  <li><a href="https://support.mozilla.org/it/kb/Gestione%20dei%20cookie" target="_blank" rel="noopener noreferrer">Mozilla Firefox</a></li>
  <li><a href="https://support.apple.com/it-it/guide/safari/sfri11471/mac" target="_blank" rel="noopener noreferrer">Safari</a></li>
  <li><a href="https://support.microsoft.com/it-it/microsoft-edge" target="_blank" rel="noopener noreferrer">Microsoft Edge</a></li>
</ul>
<p>La disattivazione dei cookie tecnici può compromettere alcune funzionalità del sito.</p>`,
      },
      {
        id: 'riferimenti',
        title: 'Riferimenti normativi e aggiornamenti',
        body: `<p>Questa cookie policy è redatta in coerenza con il Regolamento UE 2016/679 (GDPR), il D.lgs. 196/2003 come modificato dal D.lgs. 101/2018 e le Linee guida del Garante per la protezione dei dati personali in materia di cookie e altri strumenti di tracciamento (2021).</p>
<p>Per il trattamento dei dati personali si rimanda alla <a href="/privacy-policy/">privacy policy</a>. Per domande: <a href="mailto:${SITE.email}">${SITE.email}</a>.</p>`,
      },
    ],
  });

export const termini = () =>
  legalPage({
    slug: 'termini-e-condizioni',
    title: 'Termini e condizioni d’uso — Fiori di Luce ODV',
    description:
      'Termini e condizioni d’uso del sito fioridiluce.org: proprietà intellettuale, contenuti informativi, prenotazioni ed eventi, responsabilità e legge applicabile.',
    h1: 'Termini e condizioni d’uso',
    intro: 'Le regole di utilizzo del sito fioridiluce.org e le informazioni sui contenuti, sulle prenotazioni e sugli eventi.',
    schemaType: 'WebPage',
    sections: [
      {
        id: 'oggetto',
        title: 'Oggetto e accettazione',
        body: `<p>I presenti termini disciplinano l’accesso e l’utilizzo del sito <a href="${SITE.url}">${SITE.url}</a>, gestito da ${SITE.legalName}, con sede in ${SITE.address.street}, ${SITE.address.cap} ${SITE.address.city} (${SITE.address.province}), P. IVA ${SITE.vat}.</p>
<p>Navigando nel sito e utilizzando i suoi servizi (consultazione del calendario, invio di richieste, prenotazioni) l’utente accetta i presenti termini. Chi non li condivide è invitato a non utilizzare il sito.</p>`,
      },
      {
        id: 'contenuti',
        title: 'Contenuti informativi e ambito sanitario',
        body: `<p>I contenuti pubblicati hanno finalità informativa, divulgativa e associativa. <strong>Non costituiscono diagnosi, prescrizione o consulto medico</strong> e non sostituiscono in alcun modo il rapporto con un professionista sanitario. In caso di necessità sanitarie urgenti rivolgersi ai servizi di emergenza (112/118).</p>
<p>Le informazioni sugli eventi (date, luoghi, programmi) possono essere aggiornate o modificate: fa fede quanto comunicato in fase di conferma della prenotazione.</p>`,
      },
      {
        id: 'proprieta',
        title: 'Proprietà intellettuale e marchi',
        body: `<p>Tutti i marchi e i loghi appartenenti a © fioridiluce.org visualizzati sulle pagine web del Sito sono proprietà esclusiva di © fioridiluce.org. Qualsiasi uso e/o riproduzione degli stessi per qualunque scopo o mezzo, anche parziale, è espressamente e severamente vietato e verrà perseguito dalle leggi competenti in materia.</p>
<p>I marchi, i loghi, i nomi di prodotti e le altre denominazioni di Società appartenenti a terzi visualizzati sul Sito sono proprietà esclusiva dei loro titolari: qualsiasi uso e/o riproduzione è severamente vietata.</p>
<p>Testi, fotografie, grafica e materiali del sito non possono essere riprodotti, distribuiti o utilizzati commercialmente senza autorizzazione scritta del Titolare, salvo i casi consentiti dalla legge (citazione, cronaca, didattica).</p>`,
      },
      {
        id: 'prenotazioni',
        title: 'Prenotazioni, consulenze ed eventi',
        body: `<p>Le richieste inviate tramite i moduli online costituiscono una <strong>richiesta di prenotazione</strong>, non un contratto concluso: la prenotazione si intende confermata solo con la risposta dell’Associazione, che indica data, orario, sede o modalità di partecipazione.</p>
<p>Alcuni eventi possono prevedere posti limitati, quote di partecipazione o iscrizione all’Associazione: in tal caso le condizioni vengono comunicate prima della conferma. Le richieste sono gestite in ordine di arrivo; l’Associazione può proporre date alternative o l’inserimento in lista d’attesa.</p>
<p>In caso di impossibilità a partecipare, è gradita una comunicazione tempestiva a <a href="mailto:${SITE.email}">${SITE.email}</a> o al ${SITE.phone}.</p>`,
      },
      {
        id: 'link',
        title: 'Collegamenti esterni',
        body: `<p>Il sito può contenere collegamenti a siti di terzi (ad esempio YouTube, Google Maps, siti istituzionali). Tali siti sono gestiti da soggetti indipendenti: non rispondiamo dei loro contenuti, delle loro politiche sulla privacy né del trattamento dei dati che effettuano. L’accesso avviene sotto la responsabilità dell’utente.</p>`,
      },
      {
        id: 'responsabilita',
        title: 'Limitazione di responsabilità',
        body: `<p>Il Titolare si impegna a mantenere il sito funzionante e i contenuti aggiornati, ma non garantisce l’assenza di interruzioni, errori o imprecisioni. Nei limiti consentiti dalla legge, non è responsabile dei danni derivanti dall’uso o dall’impossibilità di usare il sito o i contenuti pubblicati, salvo dolo o colpa grave.</p>
<p>L’utente si impegna a non utilizzare il sito in modo illecito, a non tentare di accedere a aree riservate, a non diffondere contenuti offensivi o illeciti tramite i moduli di contatto.</p>`,
      },
      {
        id: 'privacy',
        title: 'Privacy e cookie',
        body: `<p>Il trattamento dei dati personali è descritto nella <a href="/privacy-policy/">privacy policy</a>; l’uso di cookie e tecnologie simili è descritto nella <a href="/cookie-policy/">cookie policy</a>. Entrambi i documenti costituiscono parte integrante dei presenti termini.</p>`,
      },
      {
        id: 'legge',
        title: 'Legge applicabile e foro competente',
        body: `<p>I presenti termini sono regolati dalla legge italiana. Per le controversie derivanti dall’utilizzo del sito è competente il Foro di Lecce, salvo il foro inderogabile del consumatore ove applicabile.</p>
<p>Per i minori si applicano le tutele previste dalla legge. Eventuali clausole nulle o inefficaci non comportano la nullità delle restanti disposizioni.</p>`,
      },
      {
        id: 'modifiche',
        title: 'Modifiche',
        body: `<p>Il Titolare può modificare i presenti termini in qualsiasi momento. La versione applicabile è quella pubblicata su questa pagina al momento dell’utilizzo del sito. Le modifiche non hanno effetto retroattivo sulle prenotazioni già confermate.</p>`,
      },
    ],
  });

export const accessibilita = () =>
  legalPage({
    slug: 'accessibilita',
    title: 'Dichiarazione di accessibilità — Fiori di Luce ODV',
    description:
      'Dichiarazione di accessibilità del sito fioridiluce.org: obiettivi WCAG 2.2 AA, misure adottate, limiti noti e come segnalare un problema.',
    h1: 'Dichiarazione di accessibilità',
    intro:
      'Vogliamo che il sito sia utilizzabile da tutte le persone, indipendentemente dalle capacità o dagli strumenti utilizzati.',
    sections: [
      {
        id: 'impegno',
        title: 'Il nostro impegno',
        body: `<p>Il sito è stato progettato e realizzato ponendo attenzione all’accessibilità, con l’obiettivo di rispettare le linee guida <strong>WCAG 2.2, livello AA</strong> del W3C, in coerenza con la Direttiva UE 2016/2102 e la normativa italiana in materia.</p>`,
      },
      {
        id: 'misure',
        title: 'Misure adottate',
        body: `<ul>
  <li>struttura semantica con intestazioni gerarchiche, regioni e punti di riferimento;</li>
  <li>collegamento «Vai al contenuto» per saltare la navigazione;</li>
  <li>navigazione completa da tastiera e indicatore di focus visibile;</li>
  <li>testi alternativi descrittivi per le immagini;</li>
  <li>contrasto dei colori verificato per il testo e i comandi;</li>
  <li>moduli con etichette collegate, messaggi di errore testuali e stato annunciato;</li>
  <li>rispetto della preferenza di sistema per la riduzione delle animazioni;</li>
  <li>testi ridimensionabili e layout responsivo fino a 320 px di larghezza;</li>
  <li>nessun contenuto che lampeggia o si muove automaticamente.</li>
</ul>`,
      },
      {
        id: 'limiti',
        title: 'Limiti noti',
        body: `<p>Alcuni documenti PDF esterni (ad esempio i curriculum pubblicati sul sito del Comune di Lecce) potrebbero non essere completamente accessibili, perché non dipendono da noi. Stiamo lavorando per offrire, dove possibile, una versione alternativa dei contenuti essenziali.</p>
<p>Alcuni eventi ospitati su piattaforme esterne (ad esempio videoconferenze) possono avere caratteristiche di accessibilità non controllabili dall’Associazione.</p>`,
      },
      {
        id: 'segnalazioni',
        title: 'Segnalazioni e contatti',
        body: `<p>Se incontri una barriera o hai difficoltà a usare il sito, scrivi a <a href="mailto:${SITE.email}">${SITE.email}</a> indicando la pagina e il problema: risponderemo entro 30 giorni e, se necessario, ti forniremo il contenuto in un formato alternativo.</p>
<p>Puoi anche telefonare al <a href="tel:${SITE.phoneHref}">${SITE.phone}</a>. La presente dichiarazione è stata redatta il ${SITE.legalUpdated} e viene riesaminata periodicamente.</p>`,
      },
    ],
  });

export const legalIndex = LEGAL_LINKS;
