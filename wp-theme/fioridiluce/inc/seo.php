<?php
/**
 * Metadati SEO essenziali.
 *
 * Se è attivo un plugin SEO (Yoast, Rank Math, AIOSEO) il tema non duplica
 * nulla: descrizioni, canonical e Open Graph restano gestiti dal plugin.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * C'è un plugin SEO attivo?
 */
function fdl_seo_plugin_attivo()
{
    return defined('WPSEO_VERSION')
        || defined('RANK_MATH_VERSION')
        || defined('AIOSEO_VERSION')
        || class_exists('All_in_One_SEO_Pack');
}

/**
 * Descrizione delle pagine principali.
 */
function fdl_descrizioni()
{
    return [
        'chi-siamo' => 'Fiori di Luce è un’associazione ODV che offre supporto di alta qualità per mente, corpo e spirito, con un team di professionisti dedicati a Roma e Lecce.',
        'staff' => 'Conosci i professionisti di Fiori di Luce ODV: AnnaMaria Calzavara, presidente e medico broncopneumologo, e Agostino Ciucci, vicepresidente e dirigente medico.',
        'prenota' => 'Prenota online una consulenza con i professionisti di Fiori di Luce ODV oppure iscriviti a un evento in calendario: ti confermiamo noi data e modalità.',
        'contatti' => 'Contatta l’Associazione Fiori di Luce ODV: telefono, email e modulo online. Sede legale a Diso (LE), sedi operative a Roma e Lecce.',
        'sedi' => 'Le sedi operative di Fiori di Luce ODV: Roma e Lecce. Supporto allopatico e olistico qualificato, consulenze, seminari ed eventi sul territorio.',
        'eventi' => 'Calendario degli eventi di Fiori di Luce ODV: seminari, corsi di yoga, presentazioni e incontri sul benessere a Roma, in Puglia e online. Prenota il tuo posto.',
        'privacy-policy' => 'Informativa sul trattamento dei dati personali ai sensi degli artt. 13 e 14 del Regolamento UE 2016/679 (GDPR) per il sito fioridiluce.org.',
        'cookie-policy' => 'Cookie policy del sito fioridiluce.org: cookie tecnici utilizzati, contatore visite anonimo, assenza di cookie di profilazione e modalità per gestire il consenso.',
        'termini-e-condizioni' => 'Termini e condizioni d’uso del sito fioridiluce.org: proprietà intellettuale, contenuti informativi, prenotazioni ed eventi, responsabilità e legge applicabile.',
        'accessibilita' => 'Dichiarazione di accessibilità del sito fioridiluce.org: obiettivi WCAG 2.2 AA, misure adottate, limiti noti e come segnalare un problema.',
        'sostienici' => 'Sostieni Fiori di Luce ODV: iscriviti all’associazione, destina il 5×1000, fai una donazione o iscriviti alla newsletter per ricevere gli aggiornamenti.',
    ];
}

/**
 * Descrizione della pagina corrente.
 */
function fdl_meta_description()
{
    if (is_front_page()) {
        return 'Associazione Fiori di Luce ODV: prevenzione, formazione e sostegno per il benessere di mente, corpo e anima. Consulenze, seminari ed eventi a Roma e Lecce.';
    }

    if (is_singular()) {
        $slug = get_post_field('post_name', get_queried_object_id());
        $descrizioni = fdl_descrizioni();
        if (isset($descrizioni[$slug])) {
            return $descrizioni[$slug];
        }
        $estratto = wp_strip_all_tags(get_the_excerpt(get_queried_object_id()));
        if ($estratto) {
            return wp_trim_words($estratto, 32, '…');
        }
        return wp_trim_words(wp_strip_all_tags(get_post_field('post_content', get_queried_object_id())), 32, '…');
    }

    return get_bloginfo('description');
}

/**
 * URL canonico: WordPress lo gestisce per i contenuti singoli, qui copriamo
 * archivi e pagine.
 */
function fdl_canonical_url()
{
    if (is_front_page()) {
        return home_url('/');
    }
    if (is_singular()) {
        return get_permalink();
    }
    if (is_post_type_archive('tribe_events')) {
        return get_post_type_archive_link('tribe_events');
    }
    if (is_home()) {
        return get_permalink(get_option('page_for_posts')) ?: home_url('/');
    }
    return home_url(add_query_arg([], $GLOBALS['wp']->request ?? ''));
}

/**
 * Immagine di anteprima social.
 *
 * Per un evento è la sua locandina: l'immagine in evidenza oppure, se manca,
 * la prima immagine del testo (la stessa che il tema mostra nella scheda) —
 * altrimenti WhatsApp e Facebook userebbero il logo del sito.
 *
 * @return array{url:string,width:int,height:int,alt:string}
 */
function fdl_og_immagine()
{
    $predefinita = [
        'url' => FDL_URI . '/assets/img/og-fioridiluce.jpg',
        'width' => 1200,
        'height' => 630,
        'alt' => '',
    ];

    if (!is_singular('tribe_events') || !function_exists('fdl_event_immagine')) {
        return $predefinita;
    }

    $id = (int) get_queried_object_id();
    $poster = fdl_event_immagine($id);
    if (empty($poster['thumb'])) {
        return $predefinita;
    }

    $alt = $poster['alt'] ?: get_the_title($id);

    if (!empty($poster['allegato'])) {
        // Le anteprime social rendono meglio da 600 px in su: se la versione
        // «large» è più piccola si prende l'originale.
        $src = wp_get_attachment_image_src($poster['allegato'], 'large');
        if (!$src) {
            $src = wp_get_attachment_image_src($poster['allegato'], 'full');
        }
        if ($src && $src[1] < 600) {
            $originale = wp_get_attachment_image_src($poster['allegato'], 'full');
            if ($originale && $originale[1] > $src[1]) {
                $src = $originale;
            }
        }
        if ($src) {
            return ['url' => (string) $src[0], 'width' => (int) $src[1], 'height' => (int) $src[2], 'alt' => $alt];
        }
    }

    // Immagine esterna o allegato cancellato: dimensioni sconosciute.
    $url = (string) ($poster['src'] ?: $poster['thumb']);
    if (0 === strpos($url, '/')) {
        $url = home_url($url);
    }

    return ['url' => $url, 'width' => 0, 'height' => 0, 'alt' => $alt];
}

/**
 * Stampa i metadati.
 */
function fdl_seo_head()
{
    if (fdl_seo_plugin_attivo()) {
        return;
    }

    $descrizione = trim((string) fdl_meta_description());
    $titolo = wp_get_document_title();
    $immagine = fdl_og_immagine();
    $tipo = is_singular() && !is_front_page() ? 'article' : 'website';

    if ($descrizione) {
        printf('<meta name="description" content="%s">' . "\n", esc_attr($descrizione));
    }

    if (!is_singular()) {
        printf('<link rel="canonical" href="%s">' . "\n", esc_url(fdl_canonical_url()));
    }

    if (is_search() || is_404()) {
        echo '<meta name="robots" content="noindex, follow">' . "\n";
    }

    printf('<meta property="og:locale" content="it_IT">' . "\n");
    printf('<meta property="og:type" content="%s">' . "\n", esc_attr($tipo));
    printf('<meta property="og:site_name" content="%s">' . "\n", esc_attr(get_bloginfo('name')));
    printf('<meta property="og:title" content="%s">' . "\n", esc_attr($titolo));
    if ($descrizione) {
        printf('<meta property="og:description" content="%s">' . "\n", esc_attr($descrizione));
    }
    printf('<meta property="og:url" content="%s">' . "\n", esc_url(fdl_canonical_url()));
    printf('<meta property="og:image" content="%s">' . "\n", esc_url($immagine['url']));
    if ($immagine['width'] > 0 && $immagine['height'] > 0) {
        printf('<meta property="og:image:width" content="%d">' . "\n", $immagine['width']);
        printf('<meta property="og:image:height" content="%d">' . "\n", $immagine['height']);
    }
    if ($immagine['alt']) {
        printf('<meta property="og:image:alt" content="%s">' . "\n", esc_attr($immagine['alt']));
    }

    printf('<meta name="twitter:card" content="summary_large_image">' . "\n");
    printf('<meta name="twitter:title" content="%s">' . "\n", esc_attr($titolo));
    if ($descrizione) {
        printf('<meta name="twitter:description" content="%s">' . "\n", esc_attr($descrizione));
    }
    printf('<meta name="twitter:image" content="%s">' . "\n", esc_url($immagine['url']));
}
add_action('wp_head', 'fdl_seo_head', 2);

/**
 * Evita il canonical duplicato di WordPress quando lo stampiamo noi.
 */
function fdl_remove_core_canonical()
{
    if (!fdl_seo_plugin_attivo() && !is_singular()) {
        remove_action('wp_head', 'rel_canonical');
    }
}
add_action('template_redirect', 'fdl_remove_core_canonical');
