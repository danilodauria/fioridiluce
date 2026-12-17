<?php
/**
 * Staff e Sedi gestiti dal pannello.
 *
 * Due voci di menu in wp-admin («Staff» e «Sedi») con i campi che servono:
 * niente da toccare nei file per aggiornare le persone o le città.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registra i due contenuti.
 */
function fdl_register_post_types()
{
    register_post_type('fdl_persona', [
        'labels' => [
            'name' => __('Staff', 'fioridiluce'),
            'singular_name' => __('Persona', 'fioridiluce'),
            'menu_name' => __('Staff', 'fioridiluce'),
            'add_new' => __('Aggiungi persona', 'fioridiluce'),
            'add_new_item' => __('Aggiungi una persona', 'fioridiluce'),
            'edit_item' => __('Modifica persona', 'fioridiluce'),
            'new_item' => __('Nuova persona', 'fioridiluce'),
            'view_item' => __('Vedi persona', 'fioridiluce'),
            'search_items' => __('Cerca nello staff', 'fioridiluce'),
            'not_found' => __('Nessuna persona', 'fioridiluce'),
            'not_found_in_trash' => __('Nessuna persona nel cestino', 'fioridiluce'),
        ],
        'public' => false,
        'publicly_queryable' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 21,
        'menu_icon' => 'dashicons-groups',
        'supports' => ['title', 'editor', 'thumbnail', 'page-attributes'],
        'has_archive' => false,
        'rewrite' => false,
        'show_in_rest' => false,
    ]);

    register_post_type('fdl_sede', [
        'labels' => [
            'name' => __('Sedi', 'fioridiluce'),
            'singular_name' => __('Sede', 'fioridiluce'),
            'menu_name' => __('Sedi', 'fioridiluce'),
            'add_new' => __('Aggiungi sede', 'fioridiluce'),
            'add_new_item' => __('Aggiungi una sede', 'fioridiluce'),
            'edit_item' => __('Modifica sede', 'fioridiluce'),
            'new_item' => __('Nuova sede', 'fioridiluce'),
            'view_item' => __('Vedi sede', 'fioridiluce'),
            'search_items' => __('Cerca tra le sedi', 'fioridiluce'),
            'not_found' => __('Nessuna sede', 'fioridiluce'),
            'not_found_in_trash' => __('Nessuna sede nel cestino', 'fioridiluce'),
        ],
        'public' => false,
        'publicly_queryable' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_position' => 22,
        'menu_icon' => 'dashicons-location',
        'supports' => ['title', 'editor', 'page-attributes'],
        'has_archive' => false,
        'rewrite' => false,
        'show_in_rest' => false,
    ]);
}
add_action('init', 'fdl_register_post_types');

/**
 * Campi aggiuntivi.
 */
function fdl_meta_boxes()
{
    add_meta_box('fdl_persona', __('Dettagli mostrati nel sito', 'fioridiluce'), 'fdl_persona_box', 'fdl_persona', 'normal', 'high');
    add_meta_box('fdl_sede', __('Dettagli mostrati nel sito', 'fioridiluce'), 'fdl_sede_box', 'fdl_sede', 'normal', 'high');
}
add_action('add_meta_boxes', 'fdl_meta_boxes');

/**
 * Casella Staff.
 */
function fdl_persona_box($post)
{
    wp_nonce_field('fdl_meta', 'fdl_meta_nonce');
    $ruolo = (string) get_post_meta($post->ID, 'fdl_ruolo', true);
    $cv = (string) get_post_meta($post->ID, 'fdl_cv', true);
    $cv_label = (string) get_post_meta($post->ID, 'fdl_cv_label', true);
    ?>
    <p>
        <label for="fdl_ruolo"><strong><?php esc_html_e('Ruolo', 'fioridiluce'); ?></strong></label><br>
        <input type="text" id="fdl_ruolo" name="fdl_ruolo" class="regular-text" value="<?php echo esc_attr($ruolo); ?>" placeholder="<?php esc_attr_e('Es. Presidente Associazione', 'fioridiluce'); ?>">
    </p>
    <p>
        <label for="fdl_cv"><strong><?php esc_html_e('Link al curriculum (facoltativo)', 'fioridiluce'); ?></strong></label><br>
        <input type="url" id="fdl_cv" name="fdl_cv" class="large-text" value="<?php echo esc_attr($cv); ?>" placeholder="https://…">
    </p>
    <p>
        <label for="fdl_cv_label"><strong><?php esc_html_e('Testo del link al curriculum', 'fioridiluce'); ?></strong></label><br>
        <input type="text" id="fdl_cv_label" name="fdl_cv_label" class="regular-text" value="<?php echo esc_attr($cv_label); ?>" placeholder="<?php esc_attr_e('Scarica il C.V.', 'fioridiluce'); ?>">
    </p>
    <p class="description"><?php esc_html_e('Il nome è il titolo, la biografia è il testo qui sopra, la foto è l’«Immagine in evidenza». L’ordine si cambia con «Attributi → Ordine».', 'fioridiluce'); ?></p>
    <?php
}

/**
 * Casella Sedi.
 */
function fdl_sede_box($post)
{
    wp_nonce_field('fdl_meta', 'fdl_meta_nonce');
    $regione = (string) get_post_meta($post->ID, 'fdl_regione', true);
    $servizi = (string) get_post_meta($post->ID, 'fdl_servizi', true);
    $chiave = (string) get_post_meta($post->ID, 'fdl_chiave', true);
    ?>
    <p>
        <label for="fdl_regione"><strong><?php esc_html_e('Regione', 'fioridiluce'); ?></strong></label><br>
        <input type="text" id="fdl_regione" name="fdl_regione" class="regular-text" value="<?php echo esc_attr($regione); ?>" placeholder="<?php esc_attr_e('Es. Puglia', 'fioridiluce'); ?>">
    </p>
    <p>
        <label for="fdl_servizi"><strong><?php esc_html_e('Servizi (separati da virgola)', 'fioridiluce'); ?></strong></label><br>
        <input type="text" id="fdl_servizi" name="fdl_servizi" class="large-text" value="<?php echo esc_attr($servizi); ?>" placeholder="<?php esc_attr_e('Consulenze, Seminari, Eventi', 'fioridiluce'); ?>">
    </p>
    <p>
        <label for="fdl_chiave"><strong><?php esc_html_e('Codice della sede (facoltativo)', 'fioridiluce'); ?></strong></label><br>
        <input type="text" id="fdl_chiave" name="fdl_chiave" class="regular-text" value="<?php echo esc_attr($chiave); ?>" placeholder="roma">
    </p>
    <p class="description"><?php esc_html_e('Il nome della sede è il titolo, la descrizione è il testo qui sopra. Il codice viene usato per precompilare il modulo di prenotazione.', 'fioridiluce'); ?></p>
    <?php
}

/**
 * Salvataggio dei campi.
 */
function fdl_salva_meta($post_id)
{
    if (!isset($_POST['fdl_meta_nonce']) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST['fdl_meta_nonce'])), 'fdl_meta')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $campi = [
        'fdl_ruolo' => 'sanitize_text_field',
        'fdl_cv' => 'esc_url_raw',
        'fdl_cv_label' => 'sanitize_text_field',
        'fdl_regione' => 'sanitize_text_field',
        'fdl_servizi' => 'sanitize_text_field',
        'fdl_chiave' => 'sanitize_title',
    ];

    foreach ($campi as $campo => $filtro) {
        if (isset($_POST[$campo])) {
            update_post_meta($post_id, $campo, call_user_func($filtro, wp_unslash($_POST[$campo])));
        }
    }
}
add_action('save_post_fdl_persona', 'fdl_salva_meta');
add_action('save_post_fdl_sede', 'fdl_salva_meta');

/**
 * Colonne utili negli elenchi.
 */
function fdl_colonne($columns)
{
    $columns['fdl_extra'] = __('Dettaglio', 'fioridiluce');
    return $columns;
}
add_filter('manage_fdl_persona_posts_columns', 'fdl_colonne');
add_filter('manage_fdl_sede_posts_columns', 'fdl_colonne');

function fdl_colonna_contenuto($column, $post_id)
{
    if ('fdl_extra' !== $column) {
        return;
    }
    $tipo = get_post_type($post_id);
    $valore = 'fdl_persona' === $tipo
        ? get_post_meta($post_id, 'fdl_ruolo', true)
        : get_post_meta($post_id, 'fdl_regione', true);
    echo esc_html((string) $valore);
}
add_action('manage_fdl_persona_posts_custom_column', 'fdl_colonna_contenuto', 10, 2);
add_action('manage_fdl_sede_posts_custom_column', 'fdl_colonna_contenuto', 10, 2);

/**
 * Persone per il sito: dal pannello, con i dati storici come riserva.
 *
 * @return array
 */
function fdl_staff()
{
    $default = fdl_staff_default();
    $out = [];

    $posts = get_posts([
        'post_type' => 'fdl_persona',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
    ]);

    if (!$posts) {
        return $default;
    }

    foreach ($posts as $i => $post) {
        // Foto storica solo per le persone già presenti nel sito originale.
        $storica = null;
        foreach ($default as $d) {
            if (sanitize_title($d['nome']) === $post->post_name) {
                $storica = $d;
                break;
            }
        }

        $thumb = (int) get_post_thumbnail_id($post);
        $alt = $storica['alt'] ?? sprintf(__('Ritratto di %s', 'fioridiluce'), get_the_title($post));
        $foto = $storica['foto'] ?? '';

        if ($thumb) {
            $img = wp_get_attachment_image($thumb, 'fdl-ritratto', false, [
                'alt' => $alt,
                'loading' => 'lazy',
                'decoding' => 'async',
            ]);
        } elseif ($foto) {
            $img = '<picture>'
                . '<source type="image/webp" srcset="' . esc_url(FDL_URI . '/assets/img/' . $foto) . '">'
                . '<img src="' . esc_url(FDL_URI . '/assets/img/' . $foto) . '" width="760" height="900" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async">'
                . '</picture>';
        } else {
            $img = '<img src="' . esc_url(FDL_URI . '/assets/img/persona.svg') . '" width="760" height="900" alt="' . esc_attr($alt) . '" loading="lazy" decoding="async">';
        }

        $testo = trim(wp_strip_all_tags(get_post_field('post_content', $post)));
        $cv = (string) get_post_meta($post->ID, 'fdl_cv', true);
        $cv_label = (string) get_post_meta($post->ID, 'fdl_cv_label', true);

        $out[] = [
            'nome' => get_the_title($post),
            'ruolo' => (string) get_post_meta($post->ID, 'fdl_ruolo', true),
            'testo' => $testo,
            'foto' => $foto,
            'alt' => $alt,
            'img' => $img,
            'cv' => $cv,
            'cv_label' => $cv_label ?: __('Scarica il C.V.', 'fioridiluce'),
        ];
    }

    return $out;
}

/**
 * Sedi per il sito: dal pannello, con i dati storici come riserva.
 *
 * @return array
 */
function fdl_sedi()
{
    $default = fdl_sedi_default();
    $out = [];

    $posts = get_posts([
        'post_type' => 'fdl_sede',
        'posts_per_page' => -1,
        'post_status' => 'publish',
        'orderby' => ['menu_order' => 'ASC', 'title' => 'ASC'],
    ]);

    if (!$posts) {
        return $default;
    }

    foreach ($posts as $post) {
        $citta = get_the_title($post);
        $servizi = (string) get_post_meta($post->ID, 'fdl_servizi', true);
        $tag = array_filter(array_map('trim', explode(',', $servizi)));

        $out[] = [
            'citta' => $citta,
            'regione' => (string) get_post_meta($post->ID, 'fdl_regione', true),
            'testo' => trim(wp_strip_all_tags(get_post_field('post_content', $post))),
            'tag' => $tag ?: [],
            'sede' => (string) get_post_meta($post->ID, 'fdl_chiave', true) ?: sanitize_title($citta),
        ];
    }

    return $out;
}
