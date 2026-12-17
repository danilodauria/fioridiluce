<?php
/**
 * Installazione guidata dei contenuti: pagine, menu, home, permalink.
 *
 * Si esegue da Impostazioni → Fiori di Luce oppure dal link mostrato
 * dopo l'attivazione del tema. È ripetibile: non duplica le pagine esistenti.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Contenuto delle pagine.
 */
function fdl_pagine_default()
{
    $dir = FDL_DIR . '/assets/import/';

    $legale = function ($file) use ($dir) {
        if (!file_exists($dir . $file)) {
            return '';
        }
        return (string) file_get_contents($dir . $file);
    };

    return [
        'home' => [
            'titolo' => 'Home',
            'template' => '',
            'contenuto' => '',
        ],
        'chi-siamo' => [
            'titolo' => 'Chi siamo',
            'template' => 'page-chi-siamo.php',
            'contenuto' => '<p>L’Associazione Fiori di Luce, nel cuore della comunità, offre supporto di alta qualità. Con un team di professionisti dedicati, garantiamo un approccio completo e soddisfacente per ogni individuo.</p>
<p>Fiori di Luce è il luogo dove troverai il supporto ideale per il tuo equilibrio interiore. Con i nostri esperti medici, offriamo servizi basati sulla prevenzione e il benessere. Siamo qui per ascoltarti, guidarti e garantirti un percorso di salute integrato.</p>
<p>Fiori di Luce offre percorsi di prevenzione, formazione e sostegno per il benessere integrale della persona. Ci impegniamo a fornire supporto per mente, corpo e spirito, assicurando un approccio personalizzato per ogni individuo.</p>',
        ],
        'sedi' => [
            'titolo' => 'Sedi',
            'template' => 'page-sedi.php',
            'contenuto' => '<p>Fiori di Luce offre supporto e servizi a Roma e a Lecce, con un’attenzione costante al territorio e alle persone che lo abitano.</p>',
        ],
        'staff' => [
            'titolo' => 'Staff',
            'template' => 'page-staff.php',
            'contenuto' => '<p>I nostri specialisti vantano un’ampia esperienza, offrendo cura innovativa e su misura.</p>',
        ],
        'eventi' => [
            'titolo' => 'Eventi',
            'template' => 'page-eventi.php',
            'contenuto' => '<p>Seminari, corsi e incontri dedicati al benessere di mente, corpo e anima. Scegli una data sul calendario e prenota il tuo posto in pochi passaggi.</p>',
        ],
        'prenota' => [
            'titolo' => 'Prenota',
            'template' => 'page-prenota.php',
            'contenuto' => '<p>Compila il modulo: ti risponderemo con la disponibilità e tutte le indicazioni. La richiesta non è vincolante.</p>',
        ],
        'contatti' => [
            'titolo' => 'Contatti',
            'template' => 'page-contatti.php',
            'contenuto' => '<p>Contattaci per fissare un appuntamento o per ulteriori dettagli: risponderemo il prima possibile.</p>',
        ],
        'sostienici' => [
            'titolo' => 'Sostienici',
            'template' => 'page-sostienici.php',
            'contenuto' => '<p>Fiori di Luce ODV vive grazie alle persone che scelgono di sostenerla: iscrivendosi, destinando il 5×1000 o facendo una donazione.</p>',
        ],
        'privacy-policy' => [
            'titolo' => 'Privacy policy',
            'template' => '',
            'contenuto' => $legale('privacy-policy.html'),
        ],
        'cookie-policy' => [
            'titolo' => 'Cookie policy',
            'template' => '',
            'contenuto' => $legale('cookie-policy.html'),
        ],
        'termini-e-condizioni' => [
            'titolo' => 'Termini e condizioni',
            'template' => '',
            'contenuto' => $legale('termini-e-condizioni.html'),
        ],
        'accessibilita' => [
            'titolo' => 'Accessibilità',
            'template' => '',
            'contenuto' => $legale('accessibilita.html'),
        ],
    ];
}

/**
 * Crea (o aggiorna) una pagina.
 */
function fdl_crea_pagina($slug, $dati)
{
    $esistente = get_page_by_path($slug);

    // Le pagine che esistono già non vengono toccate: i testi del sito
    // restano esattamente come sono.
    if ($esistente) {
        return $esistente->ID;
    }

    $id = wp_insert_post([
        'post_title' => $dati['titolo'],
        'post_name' => $slug,
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_content' => $dati['contenuto'],
    ]);

    if (!is_wp_error($id) && !empty($dati['template'])) {
        update_post_meta($id, '_wp_page_template', $dati['template']);
    }

    return $id;
}

/**
 * Crea le persone dello staff e le sedi una sola volta, partendo dai dati
 * storici: da quel momento si modificano dalle voci «Staff» e «Sedi».
 */
function fdl_importa_staff_sedi()
{
    $persone = get_posts(['post_type' => 'fdl_persona', 'posts_per_page' => 1, 'post_status' => 'any', 'fields' => 'ids']);
    if (!$persone) {
        foreach (fdl_staff_default() as $i => $p) {
            $id = wp_insert_post([
                'post_type' => 'fdl_persona',
                'post_title' => $p['nome'],
                'post_content' => $p['testo'],
                'post_status' => 'publish',
                'menu_order' => $i,
            ]);
            if (!is_wp_error($id)) {
                update_post_meta($id, 'fdl_ruolo', $p['ruolo']);
                update_post_meta($id, 'fdl_cv', $p['cv']);
                update_post_meta($id, 'fdl_cv_label', $p['cv_label']);
            }
        }
    }

    $sedi = get_posts(['post_type' => 'fdl_sede', 'posts_per_page' => 1, 'post_status' => 'any', 'fields' => 'ids']);
    if (!$sedi) {
        foreach (fdl_sedi_default() as $i => $s) {
            $id = wp_insert_post([
                'post_type' => 'fdl_sede',
                'post_title' => $s['citta'],
                'post_content' => $s['testo'],
                'post_status' => 'publish',
                'menu_order' => $i,
            ]);
            if (!is_wp_error($id)) {
                update_post_meta($id, 'fdl_regione', $s['regione']);
                update_post_meta($id, 'fdl_servizi', implode(', ', $s['tag']));
                update_post_meta($id, 'fdl_chiave', $s['sede']);
            }
        }
    }
}

/**
 * Crea pagine, home, menu e permalink. Restituisce gli ID delle pagine.
 *
 * @return array
 */
function fdl_importa_contenuti()
{
    $ids = [];
    foreach (fdl_pagine_default() as $slug => $dati) {
        // Privacy e cookie policy: se il sito usa già i documenti esterni
        // (iubenda) non si crea una seconda pagina con lo stesso contenuto.
        $esterno = 'privacy-policy' === $slug ? fdl_opt('privacy_url') : ('cookie-policy' === $slug ? fdl_opt('cookie_url') : '');
        if ($esterno) {
            $esistente = get_page_by_path($slug);
            if ($esistente) {
                $ids[$slug] = $esistente->ID;
            }
            continue;
        }

        $id = fdl_crea_pagina($slug, $dati);
        if (!is_wp_error($id)) {
            $ids[$slug] = $id;
        }
    }

    fdl_importa_staff_sedi();

    // Home statica.
    if (isset($ids['home'])) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $ids['home']);
    }

    // Permalink leggibili.
    if (!get_option('permalink_structure')) {
        update_option('permalink_structure', '/%postname%/');
    }

    // Menu principale.
    $menu_nome = 'Menu principale';
    $menu = wp_get_nav_menu_object($menu_nome);
    if (!$menu) {
        $menu_id = wp_create_nav_menu($menu_nome);
    } else {
        $menu_id = $menu->term_id;
    }
    if (!is_wp_error($menu_id)) {
        $voci = ['chi-siamo', 'sedi', 'staff', 'eventi', 'contatti', 'sostienici'];
        $esistenti = wp_get_nav_menu_items($menu_id) ?: [];
        $gia = array_map(function ($item) {
            return (int) $item->object_id;
        }, $esistenti);
        foreach ($voci as $slug) {
            if (isset($ids[$slug]) && !in_array((int) $ids[$slug], $gia, true)) {
                wp_update_nav_menu_item($menu_id, 0, [
                    'menu-item-title' => get_the_title($ids[$slug]),
                    'menu-item-object' => 'page',
                    'menu-item-object-id' => $ids[$slug],
                    'menu-item-type' => 'post_type',
                    'menu-item-status' => 'publish',
                ]);
            }
        }
        $locations = get_theme_mod('nav_menu_locations', []);
        $locations['primary'] = $menu_id;
        set_theme_mod('nav_menu_locations', $locations);
    }

    // The Events Calendar: archivio su /calendario/, così /eventi/ è la nostra pagina;
    // i singoli eventi restano su /evento/… come nel sito attuale.
    if (post_type_exists('tribe_events')) {
        if (function_exists('tribe_update_option')) {
            tribe_update_option('eventsSlug', 'calendario');
            tribe_update_option('singleEventSlug', 'evento');
        }
        update_option('tribe_events_slug', 'calendario');
        update_option('tribe_events_single_event_slug', 'evento');
    }

    update_option('fdl_contenuti_installati', 1);
    flush_rewrite_rules();

    return $ids;
}

/**
 * Handler del pulsante «Installa i contenuti».
 */
function fdl_run_importer()
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('Permessi insufficienti.', 'fioridiluce'));
    }
    check_admin_referer('fdl_installa');

    fdl_importa_contenuti();

    wp_safe_redirect(add_query_arg('fdl-fatto', '1', admin_url('options-general.php?page=fdl-settings')));
    exit;
}
add_action('admin_post_fdl_installa', 'fdl_run_importer');

/**
 * Alla prima apertura del pannello dopo l'aggiornamento del tema crea da solo
 * le pagine, il menu e la home che mancano: così non serve cercare il pulsante
 * e le sezioni del sito non restano vuote. Non tocca nulla di già esistente.
 */
function fdl_installa_automatico()
{
    if (!is_admin() || wp_doing_ajax() || !current_user_can('manage_options')) {
        return;
    }

    if (get_option('fdl_installazione_versione') === FDL_VERSION) {
        return;
    }

    fdl_importa_contenuti();
    update_option('fdl_installazione_versione', FDL_VERSION);
    set_transient('fdl_installazione_avviso', 1, 120);
}
add_action('admin_init', 'fdl_installa_automatico', 30);

/**
 * Messaggio di conferma.
 */
function fdl_importer_notice()
{
    $automatico = get_transient('fdl_installazione_avviso');
    if ($automatico) {
        delete_transient('fdl_installazione_avviso');
        printf(
            '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
            esc_html__('Tema aggiornato: le pagine e il menu che mancavano sono stati creati automaticamente. I contenuti già presenti non sono stati modificati.', 'fioridiluce')
        );
    }

    if (isset($_GET['fdl-fatto'])) {
        printf(
            '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
            esc_html__('Contenuti installati: pagine, menu e home sono pronti. Controlla «Impostazioni → Permalink» e la voce «Aspetto → Menu».', 'fioridiluce')
        );
    }
}
add_action('admin_notices', 'fdl_importer_notice');
