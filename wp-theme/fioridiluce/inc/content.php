<?php
/**
 * Contenuti e dati condivisi.
 *
 * Le parti che cambiano più spesso (recapiti, testi della home, numeri)
 * sono nella pagina «Impostazioni → Fiori di Luce» del pannello.
 * Staff e sedi sono qui sotto: si modificano in questo file.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Valori predefiniti delle impostazioni.
 */
function fdl_defaults()
{
    return [
        'telefono' => '+39 388 172 0384',
        'telefono_link' => '+393881720384',
        'email' => 'info@fioridiluce.org',
        // Le richieste del sito arrivano sempre a questa casella.
        'email_prenotazioni' => 'info@fioridiluce.org',
        'indirizzo' => 'Piazza Rimembranza, 1',
        'citta' => 'Diso',
        'provincia' => 'Lecce',
        'cap' => '73030',
        'piva' => '93169090755',
        'youtube' => 'https://youtube.com/@fioridiluce',
        'mappe' => 'https://maps.app.goo.gl/6TrmZU5477KGhM4V9',
        'privacy_url' => 'https://www.iubenda.com/privacy-policy/38851555',
        'cookie_url' => 'https://www.iubenda.com/privacy-policy/38851555/cookie-policy',
        // Posta: SMTP (per esempio Aruba) e conferma al visitatore.
        'smtp_host' => '',
        'smtp_port' => '465',
        'smtp_secure' => 'ssl',
        'smtp_user' => '',
        'smtp_pass' => '',
        'smtp_from' => 'info@fioridiluce.org',
        'smtp_from_name' => 'Fiori di Luce ODV',
        'conferma_visitatore' => '1',
        // Statistiche: se vuoto non viene caricato nessuno script.
        'ga4_id' => '',
        'hero_titolo' => 'Fiori di Luce: il cammino verso il tuo completo benessere e armonia interiore.',
        'hero_testo' => 'Fiori di Luce è il luogo dove troverai il supporto ideale per il tuo equilibrio interiore. Con i nostri esperti medici, offriamo servizi basati sulla prevenzione e il benessere. Siamo qui per ascoltarti, guidarti e garantirti un percorso di salute integrato.',
        'numero_1_valore' => '8000',
        'numero_1_etichetta' => 'Sessioni di consulenza',
        'numero_1_testo' => 'Abbiamo offerto oltre 8.000 sessioni di consulenza, assicurando un supporto personalizzato ai nostri associati.',
        'numero_2_valore' => '1500',
        'numero_2_etichetta' => 'Seminari informativi',
        'numero_2_testo' => 'Abbiamo organizzato oltre 1.500 seminari informativi per promuovere salute e benessere.',
        'numero_3_valore' => '98',
        'numero_3_etichetta' => 'Iscritti soddisfatti',
        'numero_3_testo' => 'Il 98% dei nostri iscritti è soddisfatto del nostro approccio e del nostro sostegno.',
    ];
}

/**
 * Legge un'impostazione con fallback al valore predefinito.
 */
function fdl_opt($key, $default = null)
{
    $defaults = fdl_defaults();
    $value = get_option('fdl_' . $key, null);
    if ($value === null || $value === '') {
        return $default ?? ($defaults[$key] ?? '');
    }
    return $value;
}

/**
 * Link ai documenti legali: se è impostato un indirizzo esterno (per esempio
 * la pagina iubenda già usata dal sito) vince quello, altrimenti la pagina
 * interna creata dal tema.
 */
function fdl_legal_url($tipo)
{
    $mappa = [
        'privacy' => ['privacy_url', 'privacy-policy'],
        'cookie' => ['cookie_url', 'cookie-policy'],
    ];

    if (!isset($mappa[$tipo])) {
        return home_url('/');
    }

    list($opzione, $slug) = $mappa[$tipo];
    $esterno = trim((string) fdl_opt($opzione));

    return $esterno ?: fdl_page_url($slug);
}

/**
 * URL di una pagina dal suo slug, con fallback.
 */
function fdl_page_url($slug)
{
    $page = get_page_by_path($slug);
    if ($page) {
        return get_permalink($page);
    }

    // Se la pagina «Eventi» non è ancora stata creata, meglio mandare
    // all'archivio del calendario che a un indirizzo inesistente.
    if ('eventi' === $slug && post_type_exists('tribe_events')) {
        $archivio = get_post_type_archive_link('tribe_events');
        if ($archivio) {
            return $archivio;
        }
    }

    return home_url('/' . trim($slug, '/') . '/');
}

/**
 * Staff storico dell'associazione: serve solo se la voce «Staff» del
 * pannello è vuota. Per modificare le persone si usa il pannello.
 */
function fdl_staff_default()
{
    return [
        [
            'nome' => 'AnnaMaria Calzavara',
            'ruolo' => 'Presidente Associazione',
            'testo' => 'Medico, broncopneumologo ed esperta in approcci olistici per il benessere integrale.',
            'foto' => 'annamaria-760.webp',
            'alt' => 'Ritratto di AnnaMaria Calzavara, presidente dell’Associazione Fiori di Luce',
            'cv' => 'https://www.comune.lecce.it/docs/default-source/1-cv-candidati-elezioni-trasparenti/diritti-e-civilt%C3%A0-per-lecce/calzavara-cv.pdf?sfvrsn=90fb8ef_2',
            'cv_label' => 'Scarica il C.V. di A. Calzavara',
        ],
        [
            'nome' => 'Agostino Ciucci',
            'ruolo' => 'Vicepresidente Associazione',
            'testo' => 'Dirigente Medico esperto in pronto soccorso e interventi urgenti.',
            'foto' => 'agostino-760.webp',
            'alt' => 'Ritratto di Agostino Ciucci, vicepresidente dell’Associazione Fiori di Luce',
            'cv' => 'https://www.comune.lecce.it/docs/default-source/1-cv-candidati-elezioni-trasparenti/candidati-sindaco/ciucci-cv.pdf?sfvrsn=c6f14f51_2',
            'cv_label' => 'Scarica il C.V. di A. Ciucci',
        ],
    ];
}

/**
 * Sedi storiche: servono solo se la voce «Sedi» del pannello è vuota.
 */
function fdl_sedi_default()
{
    return [
        [
            'citta' => 'Roma',
            'regione' => 'Lazio',
            'testo' => 'Fiori di Luce, situata a Roma, garantisce supporto allopatico e olistico qualificato.',
            'tag' => ['Consulenze', 'Seminari', 'Percorsi di benessere'],
            'sede' => 'roma',
        ],
        [
            'citta' => 'Lecce',
            'regione' => 'Puglia',
            'testo' => 'Fiori di Luce a Lecce: sostegno allopatico e olistico per la comunità.',
            'tag' => ['Consulenze', 'Incontri sul territorio', 'Eventi'],
            'sede' => 'lecce',
        ],
    ];
}

/**
 * Domande frequenti (usate in home e nei dati strutturati).
 */
function fdl_faq()
{
    return [
        [
            'domanda' => 'Quali servizi offrite presso Fiori di Luce?',
            'risposta' => 'Fiori di Luce offre percorsi di prevenzione, formazione e sostegno per il benessere integrale della persona. Ci impegniamo a fornire supporto per mente, corpo e spirito, assicurando un approccio personalizzato per ogni individuo.',
        ],
        [
            'domanda' => 'Quali sono le esperienze dei professionisti di Fiori di Luce?',
            'risposta' => 'I professionisti di Fiori di Luce sono esperti in vari ambiti, con specializzazioni che coprono la salute mentale, fisica e spirituale. Offrono consulenze mirate e percorsi di crescita personale per affrontare varie criticità.',
        ],
        [
            'domanda' => 'Come posso fissare un appuntamento?',
            'risposta' => 'Fissare un appuntamento con Fiori di Luce è semplice. Puoi contattarci telefonicamente o utilizzare il nostro modulo di prenotazione online. Siamo qui per aiutarti a trovare il momento migliore per te.',
        ],
    ];
}

/**
 * I tre pilastri dell'approccio.
 */
function fdl_pilastri()
{
    return [
        [
            'titolo' => 'Prevenzione',
            'testo' => 'Percorsi dedicati a chi vuole prendersi cura di sé, con un approccio integrato tra medicina e benessere.',
            'foto' => 'mela-cuore-612.webp',
            'alt' => 'Mela con stetoscopio: simbolo della prevenzione e della cura',
        ],
        [
            'titolo' => 'Formazione',
            'testo' => 'Seminari informativi e incontri divulgativi per diffondere una cultura della salute accessibile a tutti.',
            'foto' => 'mosaico-medico-612.webp',
            'alt' => 'Mosaico di immagini mediche e scientifiche',
        ],
        [
            'titolo' => 'Sostegno',
            'testo' => 'Ascolto e accompagnamento personalizzato per mente, corpo e spirito, nel rispetto della storia di ogni persona.',
            'foto' => 'mano-gruppo-612.webp',
            'alt' => 'Mani unite in cerchio: il sostegno della comunità',
        ],
    ];
}

/**
 * Numeri dalla pagina impostazioni.
 */
function fdl_numeri()
{
    $out = [];
    for ($i = 1; $i <= 3; $i++) {
        $valore = fdl_opt('numero_' . $i . '_valore');
        if ($valore === '') {
            continue;
        }
        $out[] = [
            'valore' => $valore,
            'etichetta' => fdl_opt('numero_' . $i . '_etichetta'),
            'testo' => fdl_opt('numero_' . $i . '_testo'),
        ];
    }
    return $out;
}
