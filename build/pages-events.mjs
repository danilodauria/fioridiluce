import { SITE, SEDI } from './content.mjs';
import { icon, eventRow, ctaBand, pageHero, MONTHS_SHORT, MONTHS_LONG, parseDate } from './partials.mjs';

function jsonLdEvents(events) {
  return events.slice(0, 6).map((ev) => {
    const d = parseDate(ev.start);
    const end = parseDate(ev.end || ev.start);
    return {
      '@context': 'https://schema.org',
      '@type': 'Event',
      name: ev.title,
      startDate: d.toISOString(),
      endDate: end.toISOString(),
      eventAttendanceMode: ev.venue && /online|zoom/i.test(ev.venue)
        ? 'https://schema.org/OnlineEventAttendanceMode'
        : 'https://schema.org/OfflineEventAttendanceMode',
      eventStatus: 'https://schema.org/EventScheduled',
      description: (ev.description || ev.excerpt || '').slice(0, 300),
      url: `${SITE.url}/eventi/#${ev.slug}`,
      organizer: {
        '@type': 'NGO',
        name: 'Associazione Fiori di Luce ODV',
        url: `${SITE.url}/`,
      },
      ...(ev.venue
        ? {
            location: {
              '@type': 'Place',
              name: ev.venue,
              address: {
                '@type': 'PostalAddress',
                streetAddress: ev.address || '',
                addressLocality: ev.city || ev.venue,
                addressCountry: 'IT',
              },
            },
          }
        : {}),
      ...(ev.cost && /\d/.test(ev.cost) ? { offers: { '@type': 'Offer', price: '0', priceCurrency: 'EUR', availability: 'https://schema.org/InStock' } } : {}),
    };
  });
}

export function eventi({ events, past }) {
  const list = events.slice(0, 8);
  const ld = jsonLdEvents(events);

  return {
    slug: 'eventi',
    title: 'Eventi e calendario — Fiori di Luce ODV',
    description:
      'Calendario degli eventi di Fiori di Luce ODV: seminari, corsi di yoga, presentazioni e incontri sul benessere a Roma, in Puglia e online. Prenota il tuo posto.',
    bodyClass: '',
    schema: [
      ...ld,
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` },
          { '@type': 'ListItem', position: 2, name: 'Eventi', item: `${SITE.url}/eventi/` },
        ],
      },
      {
        '@context': 'https://schema.org',
        '@type': 'CollectionPage',
        name: 'Eventi e calendario — Fiori di Luce ODV',
        url: `${SITE.url}/eventi/`,
      },
    ],
    body: `${pageHero({
      title: 'Eventi in programma',
      text: 'Seminari, corsi e incontri dedicati al benessere di mente, corpo e anima. Scegli una data sul calendario e prenota il tuo posto in pochi passaggi.',
      breadcrumb: [{ label: 'Home', href: '/' }, { label: 'Eventi' }],
    })}

<section class="section section--tight">
  <div class="container events-layout">
    <aside class="calendar-widget reveal" data-calendar aria-label="Calendario degli eventi">
      <div class="calendar__head">
        <h2 class="calendar__month" data-cal-title aria-live="polite">Caricamento…</h2>
        <div class="calendar__nav">
          <button type="button" data-cal-prev aria-label="Mese precedente">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
          <button type="button" data-cal-next aria-label="Mese successivo">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
          </button>
        </div>
      </div>
      <div class="calendar__weekdays" data-cal-weekdays></div>
      <div class="calendar__grid" data-cal-grid role="group" aria-label="Giorni del mese"></div>
      <div class="calendar__legend">
        <span><i></i> Giorno con eventi</span>
        <span><i class="today"></i> Oggi</span>
      </div>
    </aside>

    <div class="events-main">
      <div class="events-toolbar">
        <div class="filters" data-filters role="group" aria-label="Filtra per sede">
          <button class="chip" type="button" data-filter="tutte" aria-pressed="true">Tutte le sedi</button>
          <button class="chip" type="button" data-filter="roma" aria-pressed="false">Roma</button>
          <button class="chip" type="button" data-filter="lecce" aria-pressed="false">Lecce e provincia</button>
          <button class="chip" type="button" data-filter="online" aria-pressed="false">Online</button>
        </div>
      </div>
      <h2 class="events-main__title" data-list-label>Prossimi eventi</h2>
      <div class="events-list" data-events-list>
        ${list.map(eventRow).join('')}
      </div>
      <div class="event-placeholder" data-events-empty${events.length ? ' hidden' : ''}>
        <strong>Nessun evento in programma</strong>
        <p>Al momento non ci sono date pubblicate. Iscriviti al <a href="${SITE.youtube}" target="_blank" rel="noopener noreferrer">canale YouTube</a> o <a href="/contatti/">scrivici</a> per essere avvisato dei prossimi incontri.</p>
      </div>
    </div>
  </div>
</section>

<section class="section section--sand">
  <div class="container">
    <div class="section-head reveal">
      <p class="eyebrow">Come funziona</p>
      <h2>Prenotare è semplice</h2>
      <p class="lead">Scegli l’evento dal calendario, compila il modulo e ricevi la conferma. Nessun account, nessuna complicazione.</p>
    </div>
    <ol class="steps">
      <li class="step reveal">
        <span class="step__num">1</span>
        <h3>Trova la data</h3>
        <p>Consulta il calendario: i giorni con eventi sono evidenziati. Clicca sul giorno per vedere i dettagli.</p>
      </li>
      <li class="step reveal">
        <span class="step__num">2</span>
        <h3>Compila la richiesta</h3>
        <p>Indica nome, email e quante persone partecipano. L’evento viene selezionato automaticamente.</p>
      </li>
      <li class="step reveal">
        <span class="step__num">3</span>
        <h3>Ricevi la conferma</h3>
        <p>Ti risponderemo via email con tutte le indicazioni per partecipare, oppure ti contatteremo per telefono.</p>
      </li>
    </ol>
    <p class="mt-2"><a class="btn btn--primary" href="/prenota/">Vai alla prenotazione</a></p>
  </div>
</section>

${
  past.length
    ? `<section class="section section--tight">
  <div class="container">
    <details class="archive reveal">
      <summary>Archivio eventi (${past.length})</summary>
      <ul class="archive__list">
        ${past
          .slice(0, 40)
          .map((ev) => {
            const d = parseDate(ev.start);
            return `<li><time datetime="${ev.start.slice(0, 10)}">${d.getDate()} ${MONTHS_SHORT[d.getMonth()]} ${d.getFullYear()}</time><span>${ev.title}</span>${ev.venue ? `<em>${ev.venue}</em>` : ''}</li>`;
          })
          .join('')}
      </ul>
    </details>
  </div>
</section>`
    : ''
}

<dialog class="dialog" id="evento-dialog" aria-labelledby="evento-titolo">
  <div class="dialog__body" data-dialog-body></div>
</dialog>

${ctaBand({
  title: 'Non trovi la data che cerchi?',
  text: 'Scrivici: possiamo organizzare un incontro o una consulenza nella sede più comoda per te, oppure online.',
  primary: { label: 'Contattaci', href: '/contatti/' },
})}
<script src="/js/eventi.js" defer></script>`,
  };
}

export function prenota({ events }) {
  const next = events.slice(0, 3);
  return {
    slug: 'prenota',
    title: 'Prenota una consulenza o un evento — Fiori di Luce ODV',
    description:
      'Prenota online una consulenza con i professionisti di Fiori di Luce ODV oppure iscriviti a un evento in calendario: ti confermiamo noi data e modalità.',
    schema: [
      {
        '@context': 'https://schema.org',
        '@type': 'WebPage',
        name: 'Prenota una consulenza o un evento — Fiori di Luce ODV',
        url: `${SITE.url}/prenota/`,
        potentialAction: {
          '@type': 'ReserveAction',
          target: `${SITE.url}/prenota/`,
          result: { '@type': 'Reservation', name: 'Richiesta di prenotazione' },
        },
      },
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` },
          { '@type': 'ListItem', position: 2, name: 'Prenota', item: `${SITE.url}/prenota/` },
        ],
      },
    ],
    body: `${pageHero({
      title: 'Prenota una consulenza o un evento',
      text: 'Compila il modulo: ti risponderemo con la disponibilità e tutte le indicazioni. La richiesta non è vincolante.',
      breadcrumb: [{ label: 'Home', href: '/' }, { label: 'Prenota' }],
    })}

<section class="section">
  <div class="container booking-layout">
    <div data-form-wrap class="reveal">
      <div class="form-card" data-form-card>
        <h2>Richiedi un appuntamento</h2>
        <p class="field__hint mb-2">I campi contrassegnati con <span class="req">*</span> sono obbligatori.</p>
        <form data-lead-form novalidate>
          <div class="form-grid">
            <div class="field field--full">
              <label for="tipo">Tipo di richiesta <span class="req">*</span></label>
              <select id="tipo" name="tipo">
                <option value="consulenza">Consulenza</option>
                <option value="evento">Partecipazione a un evento</option>
                <option value="contatto">Informazioni generali</option>
              </select>
            </div>

            <div class="field field--full" data-field-evento hidden>
              <label for="evento">Evento <span class="req">*</span></label>
              <select id="evento" name="evento">
                <option value="">Scegli un evento…</option>
              </select>
              <span class="field__hint">L’elenco è allineato al <a href="/eventi/">calendario</a>.</span>
              <span class="field__error" data-error="evento" aria-live="polite"></span>
            </div>

            <div class="summary" data-event-summary hidden></div>

            <div class="field" data-field="nome">
              <label for="nome">Nome e cognome <span class="req">*</span></label>
              <input id="nome" name="nome" type="text" autocomplete="name" required>
              <span class="field__error" data-error="nome" aria-live="polite"></span>
            </div>

            <div class="field" data-field="email">
              <label for="email">Email <span class="req">*</span></label>
              <input id="email" name="email" type="email" autocomplete="email" inputmode="email" required>
              <span class="field__error" data-error="email" aria-live="polite"></span>
            </div>

            <div class="field">
              <label for="telefono">Telefono</label>
              <input id="telefono" name="telefono" type="tel" autocomplete="tel" inputmode="tel">
              <span class="field__hint">Facoltativo, utile per urgenze.</span>
            </div>

            <div class="field">
              <label for="sede">Sede preferita</label>
              <select id="sede" name="sede">
                <option value="">Indifferente</option>
                ${SEDI.map((s) => `<option value="${s.id}">${s.city}</option>`).join('')}
                <option value="online">Online</option>
              </select>
            </div>

            <div class="field">
              <label for="data_preferita">Data preferita</label>
              <input id="data_preferita" name="data_preferita" type="date">
              <span class="field__hint">Ti proponiamo la prima disponibilità.</span>
            </div>

            <div class="field">
              <label for="partecipanti">Numero di partecipanti</label>
              <input id="partecipanti" name="partecipanti" type="number" min="1" max="20" value="1" inputmode="numeric">
            </div>

            <div class="field field--full" data-field="messaggio">
              <label for="messaggio">Messaggio <span class="req">*</span></label>
              <textarea id="messaggio" name="messaggio" required placeholder="Raccontaci brevemente di cosa hai bisogno…"></textarea>
              <span class="field__error" data-error="messaggio" aria-live="polite"></span>
            </div>

            <div class="field field--full" data-field="privacy">
              <label class="check">
                <input type="checkbox" name="privacy" required>
                <span>Ho letto e accetto l’<a href="/privacy-policy/">informativa privacy</a>. <span class="req">*</span></span>
              </label>
              <span class="field__error" data-error="privacy" aria-live="polite"></span>
            </div>

            <div class="field field--full">
              <label class="check">
                <input type="checkbox" name="marketing">
                <span>Desidero ricevere aggiornamenti su eventi e iniziative (facoltativo).</span>
              </label>
            </div>

            <div class="visually-hidden" aria-hidden="true">
              <label for="website">Non compilare</label>
              <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
          </div>

          <div class="form-actions">
            <button class="btn btn--primary btn--lg" type="submit">Invia la richiesta</button>
            <span class="field__hint">Rispondiamo entro 2 giorni lavorativi.</span>
          </div>
          <div class="form-status" data-form-status role="status" aria-live="polite"></div>
        </form>
      </div>

      <section class="success-card" id="prenotazione-success" hidden aria-live="polite">
        <div class="success-card__icon">${icon.check}</div>
        <h2>Richiesta inviata</h2>
        <p data-success-text>La tua richiesta è stata registrata.</p>
        <p>Riferimento: <span class="rif" data-rif>—</span></p>
        <p class="field__hint">Se non ricevi nostre notizie entro 2 giorni lavorativi, scrivici a <a href="mailto:${SITE.email}">${SITE.email}</a>.</p>
        <p class="mt-1"><a class="btn btn--ghost" href="/eventi/">Torna al calendario</a></p>
      </section>
    </div>

    <div class="booking-aside">
      <div class="aside-card">
        <h2>Prossimi eventi</h2>
        ${
          next.length
            ? `<div class="stack-sm">${next
                .map((ev) => {
                  const d = parseDate(ev.start);
                  return `<a class="booking-event" href="prenota/?evento=${encodeURIComponent(ev.slug)}">
                  <span class="booking-event__date"><strong>${d.getDate()}</strong><span>${MONTHS_SHORT[d.getMonth()]}</span></span>
                  <span class="booking-event__title">${ev.title}</span>
                </a>`;
                })
                .join('')}</div>`
            : `<p class="field__hint">Nessun evento in programma. Torna presto o <a href="/contatti/">scrivici</a>.</p>`
        }
        <p class="mt-1"><a class="link-arrow" href="/eventi/">Tutto il calendario ${icon.arrow}</a></p>
      </div>

      <div class="aside-card">
        <h2>Perché prenotare online</h2>
        <ul>
          <li>${icon.check} <span>Scegli sede e data preferita in un minuto.</span></li>
          <li>${icon.check} <span>Nessun pagamento richiesto in questa fase.</span></li>
          <li>${icon.check} <span>Ricevi conferma e indicazioni via email.</span></li>
        </ul>
      </div>

      <div class="aside-card aside-card--accent">
        <h2>Preferisci parlare con noi?</h2>
        <p>Chiamaci al <a href="tel:${SITE.phoneHref}">${SITE.phone}</a> oppure scrivi a <a href="mailto:${SITE.email}">${SITE.email}</a>. Siamo a disposizione per ogni chiarimento.</p>
        <p class="field__hint mt-1">I tuoi dati sono trattati secondo l’<a href="/privacy-policy/">informativa privacy</a>.</p>
      </div>
    </div>
  </div>
</section>

<script src="/js/forms.js" defer></script>`,
  };
}

export function contatti() {
  return {
    slug: 'contatti',
    title: 'Contatti — Fiori di Luce ODV',
    description:
      'Contatta l’Associazione Fiori di Luce ODV: telefono, email e modulo online. Sede legale a Diso (LE), sedi operative a Roma e Lecce.',
    schema: [
      {
        '@context': 'https://schema.org',
        '@type': 'ContactPage',
        name: 'Contatti — Fiori di Luce ODV',
        url: `${SITE.url}/contatti/`,
        mainEntity: { '@type': 'NGO', name: 'Associazione Fiori di Luce ODV', telephone: SITE.phone, email: SITE.email },
      },
      {
        '@context': 'https://schema.org',
        '@type': 'BreadcrumbList',
        itemListElement: [
          { '@type': 'ListItem', position: 1, name: 'Home', item: `${SITE.url}/` },
          { '@type': 'ListItem', position: 2, name: 'Contatti', item: `${SITE.url}/contatti/` },
        ],
      },
    ],
    body: `${pageHero({
      title: 'Contattaci',
      text: 'Contattaci per fissare un appuntamento o per ulteriori dettagli: risponderemo il prima possibile.',
      breadcrumb: [{ label: 'Home', href: '/' }, { label: 'Contatti' }],
    })}

<section class="section">
  <div class="container contact-grid">
    <div class="reveal">
      <div class="info-card">
        <h2>I nostri recapiti</h2>
        <ul class="info-list">
          <li>
            <span class="info-list__icon">${icon.phone}</span>
            <span><span class="info-list__label">Telefono</span><br><a href="tel:${SITE.phoneHref}">${SITE.phone}</a></span>
          </li>
          <li>
            <span class="info-list__icon">${icon.mail}</span>
            <span><span class="info-list__label">Email</span><br><a href="mailto:${SITE.email}">${SITE.email}</a></span>
          </li>
          <li>
            <span class="info-list__icon">${icon.pin}</span>
            <span><span class="info-list__label">Sede legale</span><br>${SITE.address.street}<br>${SITE.address.cap} ${SITE.address.city} (${SITE.address.province})</span>
          </li>
          <li>
            <span class="info-list__icon">${icon.calendar}</span>
            <span><span class="info-list__label">Sedi operative</span><br>Roma · Lecce</span>
          </li>
        </ul>
        <a class="map-link" href="${SITE.maps}" target="_blank" rel="noopener noreferrer">
          <span>${icon.pin}&nbsp; Indicazioni stradali</span>
          <span class="link-arrow">Apri la mappa ${icon.arrow}</span>
        </a>
        <p class="field__hint mt-1">La mappa si apre in una nuova scheda: nessun cookie di terze parti viene caricato su questo sito.</p>
      </div>

      <div class="info-card mt-1">
        <h2>Seguici</h2>
        <p>Gli incontri e i seminari vengono annunciati sul nostro canale YouTube.</p>
        <a class="link-arrow" href="${SITE.youtube}" target="_blank" rel="noopener noreferrer">Canale YouTube @FioridiLuce ${icon.arrow}</a>
      </div>
    </div>

    <div data-form-wrap class="reveal">
      <div class="form-card" data-form-card>
        <h2>Scrivici un messaggio</h2>
        <p class="field__hint mb-2">I campi contrassegnati con <span class="req">*</span> sono obbligatori.</p>
        <form data-lead-form novalidate>
          <input type="hidden" name="tipo" value="contatto">
          <div class="form-grid">
            <div class="field" data-field="nome">
              <label for="nome">Nome e cognome <span class="req">*</span></label>
              <input id="nome" name="nome" type="text" autocomplete="name" required>
              <span class="field__error" data-error="nome" aria-live="polite"></span>
            </div>
            <div class="field" data-field="email">
              <label for="email">Email <span class="req">*</span></label>
              <input id="email" name="email" type="email" autocomplete="email" inputmode="email" required>
              <span class="field__error" data-error="email" aria-live="polite"></span>
            </div>
            <div class="field">
              <label for="telefono">Telefono</label>
              <input id="telefono" name="telefono" type="tel" autocomplete="tel" inputmode="tel">
            </div>
            <div class="field">
              <label for="sede">Sede di riferimento</label>
              <select id="sede" name="sede">
                <option value="">Indifferente</option>
                ${SEDI.map((s) => `<option value="${s.id}">${s.city}</option>`).join('')}
                <option value="online">Online</option>
              </select>
            </div>
            <div class="field field--full" data-field="messaggio">
              <label for="messaggio">Messaggio <span class="req">*</span></label>
              <textarea id="messaggio" name="messaggio" required placeholder="Come possiamo aiutarti?"></textarea>
              <span class="field__error" data-error="messaggio" aria-live="polite"></span>
            </div>
            <div class="field field--full" data-field="privacy">
              <label class="check">
                <input type="checkbox" name="privacy" required>
                <span>Ho letto e accetto l’<a href="/privacy-policy/">informativa privacy</a>. <span class="req">*</span></span>
              </label>
              <span class="field__error" data-error="privacy" aria-live="polite"></span>
            </div>
            <div class="field field--full">
              <label class="check">
                <input type="checkbox" name="marketing">
                <span>Desidero ricevere aggiornamenti su eventi e iniziative (facoltativo).</span>
              </label>
            </div>
            <div class="visually-hidden" aria-hidden="true">
              <label for="website-2">Non compilare</label>
              <input id="website-2" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
          </div>
          <div class="form-actions">
            <button class="btn btn--primary btn--lg" type="submit">Invia il messaggio</button>
          </div>
          <div class="form-status" data-form-status role="status" aria-live="polite"></div>
        </form>
      </div>

      <section class="success-card" id="prenotazione-success" hidden aria-live="polite">
        <div class="success-card__icon">${icon.check}</div>
        <h2>Messaggio inviato</h2>
        <p data-success-text>La tua richiesta è stata registrata.</p>
        <p>Riferimento: <span class="rif" data-rif>—</span></p>
        <p class="mt-1"><a class="btn btn--ghost" href="/">Torna alla home</a></p>
      </section>
    </div>
  </div>
</section>

<script src="/js/forms.js" defer></script>`,
  };
}

export function notFound() {
  return {
    slug: '404',
    title: 'Pagina non trovata — Fiori di Luce ODV',
    description: 'La pagina cercata non esiste o è stata spostata. Torna alla home o consulta gli eventi in programma.',
    schema: [],
    body: `<section class="section section--center">
  <div class="container text-center center-col">
    <p class="eyebrow eyebrow--center">Errore 404</p>
    <h1>Questa pagina non c’è</h1>
    <p class="lead lead--center">Il link potrebbe essere vecchio o la pagina è stata spostata. Ecco dove puoi andare:</p>
    <p class="mt-3">
      <a class="btn btn--primary" href="/">Torna alla home</a>
      <a class="btn btn--ghost" href="/eventi/">Vedi gli eventi</a>
    </p>
  </div>
</section>`,
  };
}
