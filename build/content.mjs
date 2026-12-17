// Dati condivisi del sito — Fiori di Luce ODV
// I testi provengono dal sito attuale e sono mantenuti fedelmente.

export const SITE = {
  name: 'Fiori di Luce',
  legalName: 'FIORI DI LUCE – ODV',
  tagline: 'mente · corpo · anima',
  url: 'https://www.fioridiluce.org',
  email: 'info@fioridiluce.org',
  phone: '+39 388 172 0384',
  phoneHref: '+393881720384',
  vat: '93169090755',
  address: {
    street: 'Piazza Rimembranza, 1',
    city: 'Diso',
    province: 'Lecce',
    cap: '73030',
    country: 'IT',
  },
  youtube: 'https://youtube.com/@fioridiluce',
  maps: 'https://maps.app.goo.gl/6TrmZU5477KGhM4V9',
  // Google Analytics 4: vuoto = nessuno script caricato. Esempio: 'G-ABCD123456'.
  ga4: '',
  // Aggiornare qui la data ogni volta che si modificano i documenti legali
  legalUpdated: '24 ottobre 2026',
};

export const NAV = [
  { label: 'Home', href: '/' },
  { label: 'Chi siamo', href: '/chi-siamo/' },
  { label: 'Sedi', href: '/sedi/' },
  { label: 'Staff', href: '/staff/' },
  { label: 'Eventi', href: '/eventi/' },
  { label: 'Sostienici', href: '/sostienici/' },
  { label: 'Contatti', href: '/contatti/' },
];

export const NUMBERS = [
  {
    value: 8000,
    suffix: '+',
    label: 'Sessioni di consulenza',
    text: 'Abbiamo offerto oltre 8.000 sessioni di consulenza, assicurando un supporto personalizzato ai nostri associati.',
  },
  {
    value: 1500,
    suffix: '+',
    label: 'Seminari informativi',
    text: 'Abbiamo organizzato oltre 1.500 seminari informativi per promuovere salute e benessere.',
  },
  {
    value: 98,
    suffix: '%',
    label: 'Iscritti soddisfatti',
    text: 'Il 98% dei nostri iscritti è soddisfatto del nostro approccio e del nostro sostegno.',
  },
];

export const SEDI = [
  {
    id: 'roma',
    city: 'Roma',
    region: 'Lazio',
    text: 'Fiori di Luce, situata a Roma, garantisce supporto allopatico e olistico qualificato.',
    tags: ['Consulenze', 'Seminari', 'Percorsi di benessere'],
  },
  {
    id: 'lecce',
    city: 'Lecce',
    region: 'Puglia',
    text: 'Fiori di Luce a Lecce: sostegno allopatico e olistico per la comunità.',
    tags: ['Consulenze', 'Incontri sul territorio', 'Eventi'],
  },
];

export const STAFF = [
  {
    name: 'AnnaMaria Calzavara',
    role: 'Presidente Associazione',
    text: 'Medico, broncopneumologo ed esperta in approcci olistici per il benessere integrale.',
    img: 'annamaria',
    alt: 'Ritratto di AnnaMaria Calzavara, presidente dell’Associazione Fiori di Luce',
    cv: 'https://www.comune.lecce.it/docs/default-source/1-cv-candidati-elezioni-trasparenti/diritti-e-civilt%C3%A0-per-lecce/calzavara-cv.pdf?sfvrsn=90fb8ef_2',
    cvLabel: 'Scarica il C.V. di A. Calzavara',
  },
  {
    name: 'Agostino Ciucci',
    role: 'Vicepresidente Associazione',
    text: 'Dirigente Medico esperto in pronto soccorso e interventi urgenti.',
    img: 'agostino',
    alt: 'Ritratto di Agostino Ciucci, vicepresidente dell’Associazione Fiori di Luce',
    cv: 'https://www.comune.lecce.it/docs/default-source/1-cv-candidati-elezioni-trasparenti/candidati-sindaco/ciucci-cv.pdf?sfvrsn=c6f14f51_2',
    cvLabel: 'Scarica il C.V. di A. Ciucci',
  },
];

export const FAQ = [
  {
    q: 'Quali servizi offrite presso Fiori di Luce?',
    a: 'Fiori di Luce offre percorsi di prevenzione, formazione e sostegno per il benessere integrale della persona. Ci impegniamo a fornire supporto per mente, corpo e spirito, assicurando un approccio personalizzato per ogni individuo.',
  },
  {
    q: 'Quali sono le esperienze dei professionisti di Fiori di Luce?',
    a: 'I professionisti di Fiori di Luce sono esperti in vari ambiti, con specializzazioni che coprono la salute mentale, fisica e spirituale. Offrono consulenze mirate e percorsi di crescita personale per affrontare varie criticità.',
  },
  {
    q: 'Come posso fissare un appuntamento?',
    a: 'Fissare un appuntamento con Fiori di Luce è semplice. Puoi contattarci telefonicamente o utilizzare il nostro modulo di prenotazione online. Siamo qui per aiutarti a trovare il momento migliore per te.',
  },
];

export const LEGAL_LINKS = [
  { label: 'Privacy policy', href: '/privacy-policy/' },
  { label: 'Cookie policy', href: '/cookie-policy/' },
  { label: 'Termini e condizioni', href: '/termini-e-condizioni/' },
  { label: 'Accessibilità', href: '/accessibilita/' },
];
