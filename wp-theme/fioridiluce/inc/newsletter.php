<?php
/**
 * Newsletter: iscrizione con doppio consenso (double opt-in), conferma via
 * email, disiscrizione con un clic ed esportazione degli iscritti.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Indirizzo della pagina con il modulo newsletter.
 */
function fdl_newsletter_url()
{
    foreach (['newsletter', 'sostienici'] as $slug) {
        $pagina = get_page_by_path($slug);
        if ($pagina) {
            return get_permalink($pagina);
        }
    }
    return home_url('/');
}

/**
 * Ruolo e voce di menu per gli iscritti.
 */
function fdl_register_newsletter_cpt()
{
    register_post_type('fdl_iscritto', [
        'labels' => [
            'name' => __('Newsletter', 'fioridiluce'),
            'singular_name' => __('Iscritto', 'fioridiluce'),
            'menu_name' => __('Newsletter', 'fioridiluce'),
            'all_items' => __('Iscritti alla newsletter', 'fioridiluce'),
            'edit_item' => __('Dettaglio iscritto', 'fioridiluce'),
            'search_items' => __('Cerca iscritti', 'fioridiluce'),
            'not_found' => __('Nessun iscritto', 'fioridiluce'),
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-email-alt',
        'menu_position' => 24,
        'supports' => ['title'],
        'capability_type' => 'post',
        'capabilities' => ['create_posts' => 'do_not_allow'],
        'map_meta_cap' => true,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'show_in_rest' => false,
    ]);
}
add_action('init', 'fdl_register_newsletter_cpt');

/**
 * Trova un iscritto dall'email (qualunque stato).
 *
 * @param string $email Email.
 * @return int ID oppure 0.
 */
function fdl_newsletter_trova($email)
{
    $trovati = get_posts([
        'post_type' => 'fdl_iscritto',
        'post_status' => ['private', 'publish', 'draft'],
        'posts_per_page' => 1,
        'fields' => 'ids',
        'meta_key' => '_fdl_email',
        'meta_value' => $email,
    ]);
    return $trovati ? (int) $trovati[0] : 0;
}

/**
 * Trova un iscritto dal token.
 *
 * @param string $token Token.
 * @return int ID oppure 0.
 */
function fdl_newsletter_per_token($token)
{
    if (!preg_match('/^[a-f0-9]{32}$/i', (string) $token)) {
        return 0;
    }
    $trovati = get_posts([
        'post_type' => 'fdl_iscritto',
        'post_status' => ['private', 'publish', 'draft'],
        'posts_per_page' => 1,
        'fields' => 'ids',
        'meta_key' => '_fdl_token',
        'meta_value' => (string) $token,
    ]);
    return $trovati ? (int) $trovati[0] : 0;
}

/**
 * Invia l'email con il link di conferma dell'iscrizione.
 *
 * @param string $email Email.
 * @param string $token Token.
 * @return bool
 */
function fdl_newsletter_invia_conferma($email, $token)
{
    $link = add_query_arg(
        ['fdl_newsletter' => 'conferma', 'token' => $token],
        fdl_newsletter_url()
    );
    $righe = [
        'Ciao,',
        '',
        'hai chiesto di iscriverti alla newsletter di ' . get_bloginfo('name') . '.',
        'Per confermare l’iscrizione apri questo link:',
        $link,
        '',
        'Se non hai fatto tu la richiesta, ignora questo messaggio: senza conferma non riceverai nessuna email.',
        '',
        'Puoi cancellarti in qualsiasi momento dal link presente in ogni comunicazione.',
        '',
        get_bloginfo('name') . ' — ' . home_url('/'),
    ];
    return wp_mail(
        $email,
        '[' . get_bloginfo('name') . '] Conferma la tua iscrizione alla newsletter',
        implode("\n", $righe),
        fdl_mail_intestazioni(fdl_email_associazione())
    );
}

/**
 * Gestisce iscrizione, conferma e disiscrizione.
 */
function fdl_newsletter_handle()
{
    // Conferma o disiscrizione dal link email.
    if (isset($_GET['fdl_newsletter'], $_GET['token'])) {
        $azione = sanitize_key(wp_unslash($_GET['fdl_newsletter']));
        $token = sanitize_text_field(wp_unslash($_GET['token']));
        $id = fdl_newsletter_per_token($token);
        if (!$id) {
            wp_safe_redirect(add_query_arg('newsletter', 'link-non-valido', fdl_newsletter_url()));
            exit;
        }
        if ('conferma' === $azione) {
            update_post_meta($id, '_fdl_stato', 'confermato');
            update_post_meta($id, '_fdl_conferma', current_time('mysql'));
            wp_safe_redirect(add_query_arg('newsletter', 'confermato', fdl_newsletter_url()));
            exit;
        }
        if ('disiscrivi' === $azione) {
            update_post_meta($id, '_fdl_stato', 'cancellato');
            update_post_meta($id, '_fdl_cancellazione', current_time('mysql'));
            wp_safe_redirect(add_query_arg('newsletter', 'disiscritto', fdl_newsletter_url()));
            exit;
        }
        wp_safe_redirect(add_query_arg('newsletter', 'link-non-valido', fdl_newsletter_url()));
        exit;
    }

    if (!isset($_POST['fdl_newsletter_form'])) {
        return;
    }

    $referer = wp_get_referer() ?: fdl_newsletter_url();

    if (!isset($_POST['fdl_nl_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fdl_nl_nonce'])), 'fdl_newsletter')) {
        wp_safe_redirect(add_query_arg('newsletter', 'errore', $referer));
        exit;
    }

    // Honeypot: se compilato, fingiamo successo.
    if (!empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('newsletter', 'conferma-inviata', $referer));
        exit;
    }

    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    if (!is_email($email) || empty($_POST['privacy'])) {
        wp_safe_redirect(add_query_arg('newsletter', 'campi', $referer));
        exit;
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'x';
    $rate_key = 'fdl_nl_rate_' . md5($ip);
    $richieste = (int) get_transient($rate_key);
    if ($richieste >= 5) {
        wp_safe_redirect(add_query_arg('newsletter', 'limite', $referer));
        exit;
    }
    set_transient($rate_key, $richieste + 1, HOUR_IN_SECONDS);

    $id = fdl_newsletter_trova($email);
    $stato = $id ? (string) get_post_meta($id, '_fdl_stato', true) : '';

    if ($id && 'confermato' === $stato) {
        wp_safe_redirect(add_query_arg('newsletter', 'gia-iscritto', $referer));
        exit;
    }

    $token = bin2hex(random_bytes(16));
    if ($id) {
        update_post_meta($id, '_fdl_token', $token);
        update_post_meta($id, '_fdl_stato', 'in-attesa');
        update_post_meta($id, '_fdl_data', current_time('mysql'));
    } else {
        $id = wp_insert_post([
            'post_type' => 'fdl_iscritto',
            'post_status' => 'private',
            'post_title' => $email,
            'meta_input' => [
                '_fdl_email' => $email,
                '_fdl_stato' => 'in-attesa',
                '_fdl_token' => $token,
                '_fdl_data' => current_time('mysql'),
                '_fdl_pagina' => esc_url_raw($referer),
            ],
        ], true);
        if (is_wp_error($id)) {
            wp_safe_redirect(add_query_arg('newsletter', 'errore', $referer));
            exit;
        }
    }

    fdl_newsletter_invia_conferma($email, $token);
    wp_safe_redirect(add_query_arg('newsletter', 'conferma-inviata', $referer));
    exit;
}
add_action('template_redirect', 'fdl_newsletter_handle', 6);

/**
 * Modulo di iscrizione: [fdl_newsletter].
 */
function fdl_shortcode_newsletter()
{
    $esito = isset($_GET['newsletter']) ? sanitize_key(wp_unslash($_GET['newsletter'])) : '';
    $messaggi = [
        'conferma-inviata' => ['ok', __('Ti abbiamo inviato un’email: apri il link per confermare l’iscrizione. Controlla anche nella posta indesiderata.', 'fioridiluce')],
        'confermato' => ['ok', __('Iscrizione confermata. Grazie, riceverai i nostri aggiornamenti.', 'fioridiluce')],
        'disiscritto' => ['ok', __('Ti sei disiscritto dalla newsletter. Non riceverai altre email.', 'fioridiluce')],
        'gia-iscritto' => ['ok', __('Questo indirizzo è già iscritto alla newsletter.', 'fioridiluce')],
        'campi' => ['errore', __('Controlla l’indirizzo email e accetta l’informativa privacy.', 'fioridiluce')],
        'limite' => ['errore', __('Troppi tentativi. Riprova tra qualche minuto.', 'fioridiluce')],
        'link-non-valido' => ['errore', __('Il link non è valido o è scaduto. Iscriviti di nuovo dal modulo.', 'fioridiluce')],
        'errore' => ['errore', __('Non siamo riusciti a registrare l’iscrizione. Riprova più tardi.', 'fioridiluce')],
    ];

    ob_start();
    if ($esito && isset($messaggi[$esito])) {
        printf(
            '<p class="form-status" data-state="%s" role="%s">%s</p>',
            esc_attr($messaggi[$esito][0]),
            'errore' === $messaggi[$esito][0] ? 'alert' : 'status',
            esc_html($messaggi[$esito][1])
        );
    }
    ?>
    <form class="newsletter-form" method="post" action="">
        <?php wp_nonce_field('fdl_newsletter', 'fdl_nl_nonce'); ?>
        <input type="hidden" name="fdl_newsletter_form" value="1">
        <div class="form-grid">
            <div class="field field--full">
                <label for="nl-email"><?php esc_html_e('La tua email', 'fioridiluce'); ?> <span class="req">*</span></label>
                <input id="nl-email" name="email" type="email" autocomplete="email" inputmode="email" required>
            </div>
            <div class="field field--full">
                <label class="check">
                    <input type="checkbox" name="privacy" required>
                    <span><?php printf(
                        /* translators: %s: link all'informativa privacy */
                        esc_html__('Ho letto e accetto l’%s.', 'fioridiluce'),
                        '<a href="' . esc_url(fdl_legal_url('privacy')) . '">' . esc_html__('informativa privacy', 'fioridiluce') . '</a>'
                    ); ?> <span class="req">*</span></span>
                </label>
            </div>
            <div class="visually-hidden" aria-hidden="true">
                <label for="nl-website"><?php esc_html_e('Non compilare', 'fioridiluce'); ?></label>
                <input id="nl-website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn--primary" type="submit"><?php esc_html_e('Iscrivimi', 'fioridiluce'); ?></button>
            <span class="field__hint"><?php esc_html_e('Riceverai un’email con un link da aprire per confermare. Nessuna comunicazione senza il tuo consenso.', 'fioridiluce'); ?></span>
        </div>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('fdl_newsletter', 'fdl_shortcode_newsletter');

/**
 * Colonne dell'elenco iscritti.
 */
function fdl_newsletter_columns($columns)
{
    return [
        'cb' => $columns['cb'],
        'title' => __('Email', 'fioridiluce'),
        'fdl_stato' => __('Stato', 'fioridiluce'),
        'fdl_data' => __('Iscrizione', 'fioridiluce'),
        'fdl_conferma' => __('Conferma', 'fioridiluce'),
    ];
}
add_filter('manage_fdl_iscritto_posts_columns', 'fdl_newsletter_columns');

function fdl_newsletter_column_content($column, $post_id)
{
    $mappa = [
        'fdl_stato' => '_fdl_stato',
        'fdl_data' => '_fdl_data',
        'fdl_conferma' => '_fdl_conferma',
    ];
    if (!isset($mappa[$column])) {
        return;
    }
    $valore = (string) get_post_meta($post_id, $mappa[$column], true);
    if ('in-attesa' === $valore) {
        $valore = __('In attesa di conferma', 'fioridiluce');
    } elseif ('confermato' === $valore) {
        $valore = __('Confermato', 'fioridiluce');
    } elseif ('cancellato' === $valore) {
        $valore = __('Disiscritto', 'fioridiluce');
    }
    echo $valore ? esc_html($valore) : '—';
}
add_action('manage_fdl_iscritto_posts_custom_column', 'fdl_newsletter_column_content', 10, 2);

/**
 * Scheda newsletter: collegamento all'esportazione.
 */
function fdl_newsletter_views($views)
{
    $views['fdl_newsletter_csv'] = '<a href="' . esc_url(admin_url('edit.php?post_type=fdl_iscritto&page=fdl-newsletter-csv')) . '">' . esc_html__('Esporta CSV', 'fioridiluce') . '</a>';
    return $views;
}
add_filter('views_edit_fdl_iscritto', 'fdl_newsletter_views');

/**
 * Pagina di esportazione degli iscritti confermati.
 */
function fdl_newsletter_csv_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Esporta iscritti alla newsletter', 'fioridiluce'); ?></h1>
        <p><?php esc_html_e('Il file CSV contiene solo gli indirizzi con iscrizione confermata (doppio consenso).', 'fioridiluce'); ?></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="fdl_newsletter_csv">
            <?php wp_nonce_field('fdl_newsletter_csv'); ?>
            <?php submit_button(__('Scarica il CSV', 'fioridiluce')); ?>
        </form>
    </div>
    <?php
}
add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=fdl_iscritto',
        __('Esporta CSV', 'fioridiluce'),
        __('Esporta CSV', 'fioridiluce'),
        'manage_options',
        'fdl-newsletter-csv',
        'fdl_newsletter_csv_page'
    );
});

/**
 * Download del CSV degli iscritti confermati.
 */
function fdl_newsletter_export_csv()
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('Permessi insufficienti.', 'fioridiluce'));
    }
    check_admin_referer('fdl_newsletter_csv');

    $ids = get_posts([
        'post_type' => 'fdl_iscritto',
        'post_status' => ['private', 'publish', 'draft'],
        'posts_per_page' => -1,
        'fields' => 'ids',
        'orderby' => 'date',
        'order' => 'DESC',
        'meta_key' => '_fdl_stato',
        'meta_value' => 'confermato',
    ]);

    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="newsletter-' . gmdate('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, ['Email', 'Data iscrizione', 'Data conferma']);
    foreach ($ids as $id) {
        fputcsv($out, [
            (string) get_post_meta($id, '_fdl_email', true),
            (string) get_post_meta($id, '_fdl_data', true),
            (string) get_post_meta($id, '_fdl_conferma', true),
        ]);
    }
    fclose($out);
    exit;
}
add_action('admin_post_fdl_newsletter_csv', 'fdl_newsletter_export_csv');
