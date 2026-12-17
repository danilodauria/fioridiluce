<?php
/**
 * Fiori di Luce — funzioni del tema
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

define('FDL_VERSION', '1.0.5');
define('FDL_DIR', get_template_directory());
define('FDL_URI', get_template_directory_uri());

require FDL_DIR . '/inc/content.php';
require FDL_DIR . '/inc/post-types.php';
require FDL_DIR . '/inc/options.php';
require FDL_DIR . '/inc/events.php';
require FDL_DIR . '/inc/mail.php';
require FDL_DIR . '/inc/booking.php';
require FDL_DIR . '/inc/newsletter.php';
require FDL_DIR . '/inc/counter.php';
require FDL_DIR . '/inc/importer.php';
require FDL_DIR . '/inc/media.php';
require FDL_DIR . '/inc/sicurezza.php';
require FDL_DIR . '/inc/seo.php';

/**
 * Supporti del tema.
 */
function fdl_setup()
{
    load_theme_textdomain('fioridiluce', FDL_DIR . '/languages');

    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('automatic-feed-links');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    add_theme_support('editor-styles');
    add_editor_style('assets/css/main.css');

    add_theme_support('custom-logo', [
        'height' => 96,
        'width' => 200,
        'flex-height' => true,
        'flex-width' => true,
    ]);

    register_nav_menus([
        'primary' => __('Menu principale', 'fioridiluce'),
        'footer' => __('Menu del piè di pagina', 'fioridiluce'),
    ]);

    add_image_size('fdl-ritratto', 760, 900, true);
    add_image_size('fdl-card', 720, 480, true);
}
add_action('after_setup_theme', 'fdl_setup');

/**
 * Asset del sito.
 */
function fdl_assets()
{
    $css = FDL_DIR . '/assets/css/main.css';
    wp_enqueue_style('fdl-main', FDL_URI . '/assets/css/main.css', [], file_exists($css) ? filemtime($css) : FDL_VERSION);

    $js = FDL_DIR . '/assets/js/app.js';
    wp_enqueue_script('fdl-app', FDL_URI . '/assets/js/app.js', [], file_exists($js) ? filemtime($js) : FDL_VERSION, true);

    $musica = FDL_DIR . '/assets/js/musica.js';
    if (file_exists($musica)) {
        wp_enqueue_script('fdl-musica', FDL_URI . '/assets/js/musica.js', [], filemtime($musica), true);
    }

    wp_localize_script('fdl-app', 'FDL', [
        'rest' => esc_url_raw(rest_url('fdl/v1/')),
        'prenota' => esc_url_raw(fdl_page_url('prenota')),
        'cookiePolicy' => esc_url_raw(fdl_legal_url('cookie')),
        'ga4' => esc_attr((string) fdl_opt('ga4_id')),
    ]);
}
add_action('wp_enqueue_scripts', 'fdl_assets');


/**
 * Sulla scheda evento usiamo il nostro template: gli stili e gli script del
 * plugin (oltre 8 file, più jQuery) non servono e non vengono caricati.
 */
function fdl_asset_evento_singolo($should_enqueue)
{
    if (is_singular('tribe_events')) {
        return false;
    }
    return $should_enqueue;
}
add_filter('tribe_events_views_v2_assets_should_enqueue_frontend', 'fdl_asset_evento_singolo');

/**
 * Rimuove dal sorgente gli ultimi asset del plugin sulla scheda evento
 * (stili del calendario e jQuery), che il nostro template non usa.
 */
function fdl_filtra_tag_evento($tag, $handle)
{
    if (!is_singular('tribe_events')) {
        return $tag;
    }

    $esclusi = ['jquery', 'jquery-core', 'jquery-migrate', 'underscore'];
    if (0 === strpos($handle, 'tribe') || 0 === strpos($handle, 'tec-') || in_array($handle, $esclusi, true)) {
        return '';
    }

    return $tag;
}
add_filter('style_loader_tag', 'fdl_filtra_tag_evento', 10, 2);
add_filter('script_loader_tag', 'fdl_filtra_tag_evento', 10, 2);




/**
 * Firma del sito: ideazione e sviluppo.
 */
function fdl_credito()
{
    return __('Sito ideato e realizzato da Danilo D’Auria (danilodauria.site@gmail.com), donato gratuitamente e senza scopo di lucro all’Associazione Fiori di Luce ODV.', 'fioridiluce');
}

/**
 * Autore nei metadati della pagina.
 */
function fdl_meta_autore()
{
    printf('<meta name="author" content="%s">' . "\n", esc_attr('Danilo D’Auria'));
}
add_action('wp_head', 'fdl_meta_autore', 1);

/**
 * Preload dei font (riduce il flash di testo non formattato).
 */
function fdl_preload_fonts()
{
    foreach (['fraunces-latin.woff2', 'instrument-sans-latin.woff2'] as $font) {
        printf(
            '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
            esc_url(FDL_URI . '/assets/fonts/' . $font)
        );
    }
}
add_action('wp_head', 'fdl_preload_fonts', 1);

/**
 * Rimuove il markup inutile e alleggerisce le pagine.
 */
function fdl_cleanup()
{
    remove_action('wp_head', 'wp_generator');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
    remove_action('wp_head', 'wp_shortlink_wp_head');
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
}
add_action('init', 'fdl_cleanup');

/**
 * Corpo del sito: classi utili.
 */
function fdl_body_classes($classes)
{
    $classes[] = 'fdl';
    if (is_front_page()) {
        $classes[] = 'is-home';
    }
    return $classes;
}
add_filter('body_class', 'fdl_body_classes');

/**
 * Titolo dell'archivio eventi e dei titoli SEO di base.
 * Se è attivo un plugin SEO (AIOSEO, Yoast…) non interveniamo.
 */
function fdl_document_title_parts($parts)
{
    $parts['site'] = 'Fiori di Luce ODV';

    if (is_front_page()) {
        $parts['title'] = 'Fiori di Luce ODV — Benessere integrato a Roma e Lecce';
        unset($parts['site'], $parts['tagline']);
    }

    if (is_post_type_archive('tribe_events') || is_page('eventi')) {
        $parts['title'] = 'Eventi in programma';
    }

    return $parts;
}
add_filter('document_title_parts', 'fdl_document_title_parts');

/**
 * Fallback del menu principale: elenco delle pagine principali.
 */
function fdl_menu_fallback()
{
    $slugs = ['chi-siamo', 'sedi', 'staff', 'eventi', 'contatti', 'sostienici'];
    echo '<ul class="nav__list">';
    foreach ($slugs as $slug) {
        $page = get_page_by_path($slug);
        if (!$page) {
            continue;
        }
        printf(
            '<li class="menu-item"><a href="%s"%s>%s</a></li>',
            esc_url(get_permalink($page)),
            (is_page($slug) ? ' aria-current="page"' : ''),
            esc_html(get_the_title($page))
        );
    }
    echo '</ul>';
}

/**
 * Etichette del menu: aggiunge la classe del link attivo usata dal tema.
 */
function fdl_nav_link_classes($atts, $item, $args)
{
    if (isset($args->theme_location) && 'primary' === $args->theme_location) {
        $atts['class'] = trim(($atts['class'] ?? '') . ' nav__link');
    }
    return $atts;
}
add_filter('nav_menu_link_attributes', 'fdl_nav_link_classes', 10, 3);

/**
 * Immagine in evidenza con dimensioni corrette (evita layout shift).
 */
function fdl_thumbnail($post_id = null, $size = 'fdl-ritratto', $class = '', $alt = '')
{
    if (!has_post_thumbnail($post_id)) {
        return;
    }
    echo get_the_post_thumbnail($post_id, $size, [
        'class' => $class,
        'loading' => 'lazy',
        'decoding' => 'async',
        'alt' => $alt ?: get_the_title($post_id),
    ]);
}

/**
 * Estratto pulito e breve.
 */
function fdl_excerpt($length = 24, $post_id = null)
{
    $text = get_the_excerpt($post_id);
    if (!$text) {
        $text = wp_strip_all_tags(get_the_content(null, false, $post_id));
    }
    return wp_trim_words($text, $length, '…');
}

/**
 * Icone SVG usate dai template (inline, nessuna richiesta extra).
 */
function fdl_icon($name)
{
    $icons = [
        'check' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M20 6 9 17l-5-5" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'pin' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21s7-6.1 7-11a7 7 0 1 0-14 0c0 4.9 7 11 7 11Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.5" stroke="currentColor" stroke-width="1.7"/></svg>',
        'phone' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6.6 10.8c1.4 2.8 3.8 5.2 6.6 6.6l2.2-2.2c.3-.3.7-.4 1-.2 1.1.4 2.3.6 3.6.6.6 0 1 .4 1 1V20c0 .6-.4 1-1 1C10.6 21 3 13.4 3 4c0-.6.4-1 1-1h3.5c.6 0 1 .4 1 1 0 1.2.2 2.4.6 3.6.1.4 0 .8-.2 1l-2.3 2.2z" fill="currentColor"/></svg>',
        'mail' => '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="m4 7 8 6 8-6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'calendar' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><rect x="3" y="5" width="18" height="16" rx="2.5" stroke="currentColor" stroke-width="1.7"/><path d="M3 10h18M8 3v4M16 3v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>',
        'arrow' => '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'download' => '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 19h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
        'youtube' => '<svg width="20" height="20" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M21.6 7.2a2.7 2.7 0 0 0-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5A2.7 2.7 0 0 0 2.4 7.2C2 8.9 2 12 2 12s0 3.1.4 4.8a2.7 2.7 0 0 0 1.9 1.9c1.7.5 7.7.5 7.7.5s6 0 7.7-.5a2.7 2.7 0 0 0 1.9-1.9c.4-1.7.4-4.8.4-4.8s0-3.1-.4-4.8ZM10 15.5v-7l6 3.5-6 3.5Z"/></svg>',
    ];
    return $icons[$name] ?? '';
}

/**
 * Paginazione coerente con il design.
 */
function fdl_pagination()
{
    the_posts_pagination([
        'mid_size' => 1,
        'prev_text' => __('Precedenti', 'fioridiluce'),
        'next_text' => __('Successivi', 'fioridiluce'),
        'class' => 'pagination',
    ]);
}
