import { SITE, NUMBERS, SEDI, STAFF, FAQ } from './content.mjs';
import { icon, eventRow, ctaBand, pageHero, dotSphere, MONTHS_LONG, parseDate } from './partials.mjs';

const PILLARS = [
  {
    title: 'Prevenzione',
    img: 'mela-cuore-612.webp',
    alt: 'Mela con stetoscopio: simbolo della prevenzione e della cura',
    w: 612,
    h: 408,
    text: 'Percorsi dedicati a chi vuole prendersi cura di sé, con un approccio integrato tra medicina e benessere.',
  },
  {
    title: 'Formazione',
    img: 'mosaico-medico-612.webp',
    alt: 'Mosaico di immagini mediche e scientifiche',
    w: 612,
    h: 203,
    text: 'Seminari informativi e incontri divulgativi per diffondere una cultura della salute accessibile a tutti.',
  },
  {
    title: 'Sostegno',
    img: 'mano-gruppo-612.webp',
    alt: 'Mani unite in cerchio: il sostegno della comunità',
    w: 612,
    h: 408,
    text: 'Ascolto e accompagnamento personalizzato per mente, corpo e spirito, nel rispetto della storia di ogni persona.',
  },
];

function numbersBlock(compact = false) {
  return `<div class="numbers${compact ? ' numbers--compact' : ''}">
    ${NUMBERS.map(
      (n) => `<div class="number-card reveal">
      <span class="number-card__value"><span data-count="${n.value}">${n.value.toLocaleString('it-IT')}</span>${n.suffix}</span>
      <span class="number-card__label">${n.label}</span>
      <p class="number-card__text">${n.text}</p>
    </div>`,
    ).join('')}
  </div>`;
}

function staffCards() {
  return `<div class="staff">
    ${STAFF.map(
      (p) => `<article class="staff-card reveal">
      <div class="staff-card__photo">
        <picture>
          <source type="image/webp" srcset="/img/${p.img}-480.webp 480w, img/${p.img}-760.webp 760w" sizes="(max-width: 560px) 200px, 168px">
          <img src="/img/${p.img}-480.webp" width="480" height="${p.img === 'annamaria' ? 640 : 594}" alt="${p.alt}" loading="lazy" decoding="async">
        </picture>
      </div>
      <div>
        <p class="staff-card__role">${p.role}</p>
        <h3>${p.name}</h3>
        <p>${p.text}</p>
        <a class="link-arrow" href="${p.cv}" target="_blank" rel="noopener noreferrer">${icon.download} ${p.cvLabel}</a>
      </div>
    </article>`,
    ).join('')}
  </div>`;
}

export function home({ events }) {
  const next = events[0];
  const nd = next ? parseDate(next.start) : null;

  return {
    slug: '',
    title: 'Fiori di Luce ODV — Benessere integrato a Roma e Lecce',
    description:
      'Associazione Fiori di Luce ODV: prevenzione, formazione e sostegno per il benessere di mente, corpo e anima. Consulenze, seminari ed eventi a Roma e Lecce.',
    schema: [
      {
        '@context': 'https://schema.org',
        '@type': 'NGO',
        name: 'Associazione Fiori di Luce ODV',
        alternateName: 'Fiori di Luce',
        url: `${SITE.url}/`,
        logo: `${SITE.url}/img/logo.png`,
        email: SITE.email,
        telephone: SITE.phone,
        vatID: SITE.vat,
        description:
          'Associazione di volontariato che offre prevenzione, formazione e sostegno per il benessere integrale della persona, con sedi a Roma e Lecce.',
        address: {
          '@type': 'PostalAddress',
          streetAddress: SITE.address.street,
          addressLocality: SITE.address.city,
          addressRegion: 'Puglia',
          postalCode: SITE.address.cap,
          addressCountry: 'IT',
        },
        areaServed: ['Roma', 'Lecce'],
        sameAs: [SITE.youtube],
      },
      {
        '@context': 'https://schema.org',
        '@type': 'WebSite',
        name: 'Fiori di Luce',
        url: `${SITE.url}/`,
        inLanguage: 'it-IT',
      },
      {
        '@context': 'https://schema.org',
        '@type': 'FAQPage',
        mainEntity: FAQ.map((f) => ({
          '@type': 'Question',
          name: f.q,
          acceptedAnswer: { '@type': 'Answer', text: f.a },
        })),
      },
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [{ '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` }],
      },
    ],
    body: `<section class="hero">
  <div class="container hero__grid">
    <div class="hero__content">
      <p class="eyebrow">Associazione ODV · Roma e Lecce</p>
      <h1 class="hero__title">Fiori di Luce: il cammino verso il tuo completo <em>benessere</em> e armonia interiore.</h1>
      <p class="hero__text">Fiori di Luce è il luogo dove troverai il supporto ideale per il tuo equilibrio interiore. Con i nostri esperti medici, offriamo servizi basati sulla prevenzione e il benessere. Siamo qui per ascoltarti, guidarti e garantirti un percorso di salute integrato.</p>
      <div class="hero__actions">
        <a class="btn btn--primary btn--lg" href="/prenota/">Prenota una consulenza</a>
        <a class="btn btn--ghost btn--lg" href="/eventi/">${icon.calendar} Scopri gli eventi</a>
      </div>
      <ul class="hero__trust">
        <li>${icon.check} Team medico qualificato</li>
        <li>${icon.check} Sedi a Roma e Lecce</li>
        <li>${icon.check} 8.000+ sessioni di consulenza</li>
      </ul>
    </div>
    <div class="hero__visual">
      ${dotSphere}
      <div class="hero__media">
        <img src="/img/mano-gruppo-612.webp" width="612" height="408" alt="Mani unite in cerchio: la comunità e il sostegno di Fiori di Luce" fetchpriority="high" decoding="async">
      </div>
      <span class="hero__badge"><span aria-hidden="true"></span> Associazione ODV</span>
      ${
        next
          ? `<a class="hero__next" href="prenota/?evento=${encodeURIComponent(next.slug)}">
        <span class="hero__next-label">Prossimo evento</span>
        <p class="hero__next-title">${next.title}</p>
        <p class="hero__next-meta">${nd.getDate()} ${MONTHS_LONG[nd.getMonth()]} ${nd.getFullYear()}${next.venue ? ` · ${next.venue}` : ''}</p>
      </a>`
          : `<div class="hero__next"><span class="hero__next-label">Sempre al tuo fianco</span><p class="hero__next-title">Prenota una consulenza</p><p class="hero__next-meta">Roma e Lecce</p></div>`
      }
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">I nostri risultati</p>
      <h2>Numeri che raccontano la nostra comunità</h2>
      <p class="lead">L’Associazione Fiori di Luce è lieta di condividere i nostri risultati chiave, che riflettono il nostro impegno e la qualità del nostro supporto.</p>
    </div>
    ${numbersBlock()}
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Come lavoriamo</p>
      <h2>Fiori di Luce: i nostri specialisti al tuo fianco.</h2>
      <p class="lead">L’Associazione Fiori di Luce, nel cuore della comunità, offre supporto di alta qualità. Con un team di professionisti dedicati, garantiamo un approccio completo e soddisfacente per ogni individuo.</p>
    </div>
    <div class="pillars">
      ${PILLARS.map(
        (p) => `<article class="pillar reveal">
        <div class="pillar__media"><img src="/img/${p.img}" width="${p.w}" height="${p.h}" alt="${p.alt}" loading="lazy" decoding="async"></div>
        <h3>${p.title}</h3>
        <p>${p.text}</p>
      </article>`,
      ).join('')}
    </div>
  </div>
</section>

<section class="section" id="sedi">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Dove siamo</p>
      <h2>Sedi operative dell’Associazione</h2>
      <p class="lead">Fiori di Luce offre supporto e servizi nelle seguenti aree:</p>
    </div>
    <div class="sedi">
      ${SEDI.map(
        (s) => `<article class="sede-card reveal">
        <span class="sede-card__region">${s.region}</span>
        <h3>${s.city}</h3>
        <p>${s.text}</p>
        <ul class="tags">${s.tags.map((t) => `<li>${t}</li>`).join('')}</ul>
        <a class="link-arrow" href="/prenota/">Prenota nella sede di ${s.city} ${icon.arrow}</a>
      </article>`,
      ).join('')}
    </div>
    <div class="mt-3 reveal">
      <a class="map-link" href="${SITE.maps}" target="_blank" rel="noopener noreferrer">
        <span>${icon.pin}&nbsp; Sede legale: ${SITE.address.street}, ${SITE.address.cap} ${SITE.address.city} (${SITE.address.province})</span>
        <span class="link-arrow">Indicazioni ${icon.arrow}</span>
      </a>
    </div>
  </div>
</section>

<section class="section section--plum050" id="staff">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Le persone</p>
      <h2>Il nostro staff</h2>
      <p class="lead">I nostri specialisti vantano un’ampia esperienza, offrendo cura innovativa e su misura.</p>
    </div>
    ${staffCards()}
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Eventi in programma</p>
      <h2>Incontri, seminari e presentazioni</h2>
      <p class="lead">Un calendario sempre aggiornato di appuntamenti dedicati alla salute e al benessere, a Roma, in Puglia e online.</p>
    </div>
    <div class="events-list">
      ${events.length ? events.slice(0, 3).map(eventRow).join('') : '<div class="event-placeholder"><strong>Nessun evento in programma</strong><p>Presto pubblicheremo le prossime date. Nel frattempo puoi prenotare una consulenza.</p></div>'}
    </div>
    <p class="mt-2"><a class="link-arrow" href="/eventi/">Vedi il calendario completo ${icon.arrow}</a></p>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="section-head section-head--center reveal">
      <p class="eyebrow">Domande frequenti</p>
      <h2>Le risposte alle domande più comuni</h2>
    </div>
    <div class="faq">
      ${FAQ.map(
        (f, i) => `<details class="reveal"${i === 0 ? ' open' : ''}>
        <summary>${f.q}</summary>
        <p>${f.a}</p>
      </details>`,
      ).join('')}
    </div>
  </div>
</section>

${ctaBand()}`,
  };
}

export function chiSiamo() {
  return {
    slug: 'chi-siamo',
    title: 'Chi siamo — Associazione Fiori di Luce ODV',
    description:
      'Fiori di Luce è un’associazione ODV che offre supporto di alta qualità per mente, corpo e spirito, con un team di professionisti dedicati a Roma e Lecce.',
    schema: [
      {
        '@context': 'https://schema.org',
        '@type': 'AboutPage',
        name: 'Chi siamo — Fiori di Luce ODV',
        url: `${SITE.url}/chi-siamo/`,
        about: { '@type': 'NGO', name: 'Associazione Fiori di Luce ODV', url: `${SITE.url}/` },
      },
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` },
          { '@type': 'ListItem', position: 2, name: 'Chi siamo', item: `${SITE.url}/chi-siamo/` },
        ],
      },
    ],
    body: `${pageHero({
      title: 'Chi siamo',
      text: 'Un’associazione di volontariato che mette la persona al centro, con un approccio integrato tra medicina, prevenzione e benessere.',
      breadcrumb: [{ label: 'Home', href: '/' }, { label: 'Chi siamo' }],
    })}

<section class="section">
  <div class="container split">
    <div class="reveal">
      <p class="eyebrow">La nostra missione</p>
      <h2>Nel cuore della comunità, al fianco di ogni persona</h2>
      <p>L’Associazione Fiori di Luce, nel cuore della comunità, offre supporto di alta qualità. Con un team di professionisti dedicati, garantiamo un approccio completo e soddisfacente per ogni individuo.</p>
      <p>Fiori di Luce è il luogo dove troverai il supporto ideale per il tuo equilibrio interiore. Con i nostri esperti medici, offriamo servizi basati sulla prevenzione e il benessere. Siamo qui per ascoltarti, guidarti e garantirti un percorso di salute integrato.</p>
      <p>Fiori di Luce offre percorsi di prevenzione, formazione e sostegno per il benessere integrale della persona. Ci impegniamo a fornire supporto per mente, corpo e spirito, assicurando un approccio personalizzato per ogni individuo.</p>
      <a class="btn btn--primary mt-1" href="/prenota/">Prenota una consulenza</a>
    </div>
    <div class="split__media reveal">
      <img src="/img/equip-medici.webp" width="612" height="322" alt="Illustrazione del team medico di Fiori di Luce" loading="lazy" decoding="async">
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Il nostro approccio</p>
      <h2>Prevenzione, formazione e sostegno</h2>
      <p class="lead">I professionisti di Fiori di Luce sono esperti in vari ambiti, con specializzazioni che coprono la salute mentale, fisica e spirituale. Offrono consulenze mirate e percorsi di crescita personale per affrontare varie criticità.</p>
    </div>
    <div class="pillars">
      ${PILLARS.map(
        (p) => `<article class="pillar reveal">
        <div class="pillar__media"><img src="/img/${p.img}" width="${p.w}" height="${p.h}" alt="${p.alt}" loading="lazy" decoding="async"></div>
        <h3>${p.title}</h3>
        <p>${p.text}</p>
      </article>`,
      ).join('')}
    </div>
  </div>
</section>

<section class="section section--tight">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">I nostri risultati</p>
      <h2>La nostra comunità in numeri</h2>
    </div>
    ${numbersBlock()}
  </div>
</section>

<section class="section section--plum050">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Le persone</p>
      <h2>Il nostro staff</h2>
      <p class="lead">I nostri specialisti vantano un’ampia esperienza, offrendo cura innovativa e su misura.</p>
    </div>
    ${staffCards()}
    <p class="mt-2"><a class="link-arrow" href="/staff/">Conosci tutto lo staff ${icon.arrow}</a></p>
  </div>
</section>

${ctaBand()}`,
  };
}

export function sedi() {
  return {
    slug: 'sedi',
    title: 'Sedi operative a Roma e Lecce — Fiori di Luce ODV',
    description:
      'Le sedi operative di Fiori di Luce ODV: Roma e Lecce. Supporto allopatico e olistico qualificato, consulenze, seminari ed eventi sul territorio.',
    schema: [
      {
        '@context': 'https://schema.org',
        '@type': 'Organization',
        name: 'Associazione Fiori di Luce ODV',
        url: `${SITE.url}/`,
        email: SITE.email,
        telephone: SITE.phone,
        address: {
          '@type': 'PostalAddress',
          streetAddress: SITE.address.street,
          addressLocality: SITE.address.city,
          addressRegion: 'Puglia',
          postalCode: SITE.address.cap,
          addressCountry: 'IT',
        },
        department: SEDI.map((s) => ({
          '@type': 'MedicalOrganization',
          name: `Fiori di Luce — ${s.city}`,
          address: { '@type': 'PostalAddress', addressLocality: s.city, addressCountry: 'IT' },
        })),
      },
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` },
          { '@type': 'ListItem', position: 2, name: 'Sedi', item: `${SITE.url}/sedi/` },
        ],
      },
    ],
    body: `${pageHero({
      title: 'Le nostre sedi',
      text: 'Fiori di Luce offre supporto e servizi a Roma e a Lecce, con un’attenzione costante al territorio e alle persone che lo abitano.',
      breadcrumb: [{ label: 'Home', href: '/' }, { label: 'Sedi' }],
    })}

<section class="section">
  <div class="container">
    <div class="sedi">
      ${SEDI.map(
        (s) => `<article class="sede-card reveal">
        <span class="sede-card__region">${s.region}</span>
        <h2 class="h2-inline">${s.city}</h2>
        <p>${s.text}</p>
        <ul class="tags">${s.tags.map((t) => `<li>${t}</li>`).join('')}</ul>
        <a class="btn btn--ghost btn--sm" href="/prenota/">Prenota a ${s.city}</a>
      </article>`,
      ).join('')}
    </div>

    <div class="info-split reveal mt-5">
      <div class="info-card">
        <h2>Sede legale e amministrativa</h2>
        <address class="address">
          ${SITE.legalName}<br>
          ${SITE.address.street}<br>
          ${SITE.address.cap} ${SITE.address.city} (${SITE.address.province})<br>
          P. IVA ${SITE.vat}
        </address>
        <ul class="info-list">
          <li>
            <span class="info-list__icon">${icon.phone}</span>
            <span><span class="info-list__label">Telefono</span><br><a href="tel:${SITE.phoneHref}">${SITE.phone}</a></span>
          </li>
          <li>
            <span class="info-list__icon">${icon.mail}</span>
            <span><span class="info-list__label">Email</span><br><a href="mailto:${SITE.email}">${SITE.email}</a></span>
          </li>
        </ul>
        <a class="map-link" href="${SITE.maps}" target="_blank" rel="noopener noreferrer">
          <span>${icon.pin}&nbsp; Apri la mappa</span>
          <span class="link-arrow">Google Maps ${icon.arrow}</span>
        </a>
      </div>
      <div class="info-card">
        <h2>Come raggiungerci e come prenotare</h2>
        <p>Le consulenze si svolgono su appuntamento. Puoi richiedere un incontro online oppure in una delle sedi operative: ti risponderemo indicando giorno, orario e modalità.</p>
        <ul class="tags mt-1">
          <li>Consulenza in sede</li>
          <li>Consulenza online</li>
          <li>Seminari e incontri</li>
        </ul>
        <p class="mt-1"><a class="btn btn--primary btn--sm" href="/prenota/">Richiedi un appuntamento</a></p>
        <p class="field__hint">Per gli eventi in programma consulta il <a href="/eventi/">calendario aggiornato</a>.</p>
      </div>
    </div>
  </div>
</section>

${ctaBand({ title: 'Ti aspettiamo a Roma e a Lecce', text: 'Scrivici o chiamaci: troveremo insieme il percorso più adatto alle tue esigenze.' })}`,
  };
}

export function staff() {
  return {
    slug: 'staff',
    title: 'Il nostro staff — Fiori di Luce ODV',
    description:
      'Conosci i professionisti di Fiori di Luce ODV: AnnaMaria Calzavara, presidente e medico broncopneumologo, e Agostino Ciucci, vicepresidente e dirigente medico.',
    schema: [
      {
        '@context': 'https://schema.org',
        '@type': 'WebPage',
        name: 'Il nostro staff — Fiori di Luce ODV',
        url: `${SITE.url}/staff/`,
        mainEntity: STAFF.map((p) => ({
          '@type': 'Person',
          name: p.name,
          jobTitle: p.role,
          description: p.text,
          image: `${SITE.url}/img/${p.img}-760.webp`,
          worksFor: { '@type': 'NGO', name: 'Associazione Fiori di Luce ODV' },
        })),
      },
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` },
          { '@type': 'ListItem', position: 2, name: 'Staff', item: `${SITE.url}/staff/` },
        ],
      },
    ],
    body: `${pageHero({
      title: 'Il nostro staff',
      text: 'I nostri specialisti vantano un’ampia esperienza, offrendo cura innovativa e su misura.',
      breadcrumb: [{ label: 'Home', href: '/' }, { label: 'Staff' }],
    })}

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">I professionisti</p>
      <h2>Chi incontrerai</h2>
      <p class="lead">Presidente e vicepresidente dell’Associazione: due professionisti al servizio della comunità.</p>
    </div>
    ${staffCards()}
    <div class="note-panel reveal mt-4">
      <h2>Un team multidisciplinare</h2>
      <p>I professionisti di Fiori di Luce sono esperti in vari ambiti, con specializzazioni che coprono la salute mentale, fisica e spirituale. Offrono consulenze mirate e percorsi di crescita personale per affrontare varie criticità.</p>
      <p>Ogni percorso nasce dall’ascolto: valutiamo insieme le tue esigenze e ti indirizziamo verso lo specialista più adatto.</p>
      <a class="btn btn--primary btn--sm" href="/prenota/">Parla con noi</a>
    </div>
  </div>
</section>

${ctaBand({ title: 'Hai bisogno di un confronto?', text: 'Prenota una consulenza: il primo passo è capire di cosa hai bisogno, insieme.' })}`,
  };
}

export function sostienici() {
  return {
    slug: 'sostienici',
    title: 'Sostienici — Fiori di Luce ODV',
    description:
      'Sostieni Fiori di Luce ODV: iscriviti all’associazione, destina il 5×1000, fai una donazione o iscriviti alla newsletter per ricevere gli aggiornamenti.',
    schema: [
      {
        '@context': 'https://schema.org',
        '@type': 'WebPage',
        name: 'Sostienici — Fiori di Luce ODV',
        url: `${SITE.url}/sostienici/`,
      },
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` },
          { '@type': 'ListItem', position: 2, name: 'Sostienici', item: `${SITE.url}/sostienici/` },
        ],
      },
    ],
    body: `${pageHero({
      title: 'Sostienici',
      text: 'Fiori di Luce ODV vive grazie alle persone che scelgono di sostenerla. Ecco i modi per dare una mano, piccoli o grandi che siano.',
      breadcrumb: [{ label: 'Home', href: '/' }, { label: 'Sostienici' }],
    })}

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Come sostenere l’associazione</p>
      <h2>Tre modi per stare al nostro fianco</h2>
      <p class="lead">Fiori di Luce promuove prevenzione, formazione e sostegno anche grazie a chi crede nel progetto: ogni gesto aiuta a organizzare incontri e a offrire ascolto a chi ne ha bisogno.</p>
    </div>
    <div class="pillars pillars--text">
      <article class="pillar pillar--text reveal">
        <h3>Diventa socio</h3>
        <p>L’iscrizione all’associazione dà diritto a partecipare alla vita dell’ODV e alle sue attività. La quota associativa e il modulo si richiedono al direttivo: scrivici e ti inviamo tutto quello che serve.</p>
        <p class="mt-auto"><a class="btn btn--primary btn--sm" href="/contatti/">Chiedi come iscriverti</a></p>
      </article>
      <article class="pillar pillar--text reveal">
        <h3>Destina il 5×1000</h3>
        <p>Nella dichiarazione dei redditi puoi destinare il tuo 5×1000 a Fiori di Luce ODV. È un gesto gratuito: non ti costa nulla e per noi fa la differenza. Scrivici per ricevere il codice fiscale da indicare e le istruzioni.</p>
        <p class="mt-auto"><a class="btn btn--ghost btn--sm" href="mailto:${SITE.email}?subject=${encodeURIComponent('5×1000 a Fiori di Luce ODV: codice fiscale')}">Richiedi le indicazioni</a></p>
      </article>
      <article class="pillar pillar--text reveal">
        <h3>Fai una donazione</h3>
        <p>Puoi sostenere i nostri progetti con una donazione libera: ogni contributo aiuta a organizzare incontri di prevenzione e a offrire ascolto a chi ne ha bisogno. Scrivici per ricevere le coordinate per il bonifico.</p>
        <p class="mt-auto"><a class="btn btn--ghost btn--sm" href="mailto:${SITE.email}?subject=${encodeURIComponent('Donazione a Fiori di Luce ODV')}">Scrivici per donare</a></p>
      </article>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container split">
    <div class="reveal">
      <p class="eyebrow">Newsletter</p>
      <h2>Resta aggiornato sugli eventi</h2>
      <p>Una email ogni tanto, solo per annunciare i prossimi incontri e le iniziative dell’associazione. L’iscrizione richiede una conferma: senza il tuo consenso non riceverai nulla.</p>
      <p class="field__hint">I dati sono trattati secondo l’<a href="/privacy-policy/">informativa privacy</a>. Puoi cancellarti in qualsiasi momento dal link presente in ogni email.</p>
    </div>
    <div class="info-card reveal">
      <h2>Iscriviti alla newsletter</h2>
      <form class="newsletter-form" data-newsletter-form novalidate>
        <div class="form-grid">
          <div class="field field--full">
            <label for="nl-email">La tua email <span class="req">*</span></label>
            <input id="nl-email" name="email" type="email" autocomplete="email" inputmode="email" required>
            <span class="field__error" data-nl-error="email" aria-live="polite"></span>
          </div>
          <div class="field field--full">
            <label class="check">
              <input type="checkbox" name="privacy" required>
              <span>Ho letto e accetto l’<a href="/privacy-policy/">informativa privacy</a>. <span class="req">*</span></span>
            </label>
            <span class="field__error" data-nl-error="privacy" aria-live="polite"></span>
          </div>
          <div class="visually-hidden" aria-hidden="true">
            <label for="nl-website">Non compilare</label>
            <input id="nl-website" name="website" type="text" tabindex="-1" autocomplete="off">
          </div>
        </div>
        <div class="form-actions">
          <button class="btn btn--primary" type="submit">Iscrivimi</button>
          <span class="field__hint">Riceverai un’email con un link da aprire per confermare. Nessuna comunicazione senza il tuo consenso.</span>
        </div>
        <div class="form-status" data-nl-status role="status" aria-live="polite"></div>
      </form>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="info-card reveal">
      <h2>Altre domande?</h2>
      <p>Chiamaci al <a href="tel:${SITE.phoneHref}">${SITE.phone}</a> oppure scrivi a <a href="mailto:${SITE.email}">${SITE.email}</a>: rispondiamo volentieri.</p>
    </div>
  </div>
</section>
<script src="/js/newsletter.js" defer></script>`,
  };
}

export function scarica() {
  const zip = '/scarica/fioridiluce-theme-1.0.5.zip';
  return {
    slug: 'scarica',
    title: 'Scarica il tema WordPress — Fiori di Luce ODV',
    description:
      'Download del tema WordPress «Fiori di Luce» 1.0.5 (GPL v2+): il pacchetto da caricare in WordPress, Aspetto → Temi → Aggiungi nuovo → Carica tema.',
    body: `${pageHero({
      title: 'Scarica il tema',
      text: 'Il restyling del sito è un tema WordPress: si installa nel pannello di WordPress e i contenuti restano i tuoi.',
      breadcrumb: [{ label: 'Home', href: '/' }, { label: 'Scarica il tema' }],
    })}

<section class="section">
  <div class="container">
    <div class="center-col">
      <p class="lead">Il pacchetto contiene il tema completo: pagine, stili, immagini, modulo prenotazioni e musica di sottofondo. Pesa 1,7 MB e si carica in <strong>Aspetto → Temi → Aggiungi nuovo → Carica tema</strong>.</p>
      <p><a class="btn btn--primary btn--lg" href="${zip}" download>Scarica fioridiluce-theme-1.0.5.zip</a></p>
      <p class="field__hint">Versione 1.0.5 · WordPress 6.4+ · PHP 8.0+ · licenza GNU GPL v2 o successiva.</p>
      <p class="lead">Le istruzioni passo passo sono nella guida <strong>INSTALLAZIONE-WORDPRESS.md</strong> del progetto. Le novità della 1.0.5 sono nel <strong>readme.txt</strong> del tema (conferma email, promemoria eventi, calendario, posti e lista d’attesa, export CSV, newsletter, pagina Sostienici, Analytics con consenso, WebP).</p>
    </div>
  </div>
</section>`,
  };
}
