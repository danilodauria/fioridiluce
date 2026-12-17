<?php
/**
 * Impostazioni del tema (Impostazioni → Fiori di Luce).
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Registra la pagina e i campi.
 */
function fdl_register_settings()
{
    register_setting('fdl_settings', 'fdl_telefono', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['telefono']]);
    register_setting('fdl_settings', 'fdl_telefono_link', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['telefono_link']]);
    register_setting('fdl_settings', 'fdl_email', ['sanitize_callback' => 'sanitize_email', 'default' => fdl_defaults()['email']]);
    register_setting('fdl_settings', 'fdl_indirizzo', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['indirizzo']]);
    register_setting('fdl_settings', 'fdl_citta', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['citta']]);
    register_setting('fdl_settings', 'fdl_provincia', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['provincia']]);
    register_setting('fdl_settings', 'fdl_cap', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['cap']]);
    register_setting('fdl_settings', 'fdl_piva', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['piva']]);
    register_setting('fdl_settings', 'fdl_youtube', ['sanitize_callback' => 'esc_url_raw', 'default' => fdl_defaults()['youtube']]);
    register_setting('fdl_settings', 'fdl_mappe', ['sanitize_callback' => 'esc_url_raw', 'default' => fdl_defaults()['mappe']]);
    register_setting('fdl_settings', 'fdl_hero_titolo', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['hero_titolo']]);
    register_setting('fdl_settings', 'fdl_hero_testo', ['sanitize_callback' => 'wp_kses_post', 'default' => fdl_defaults()['hero_testo']]);
    register_setting('fdl_settings', 'fdl_email_prenotazioni', ['sanitize_callback' => 'sanitize_email', 'default' => fdl_defaults()['email_prenotazioni']]);
    register_setting('fdl_settings', 'fdl_privacy_url', ['sanitize_callback' => 'esc_url_raw', 'default' => fdl_defaults()['privacy_url']]);
    register_setting('fdl_settings', 'fdl_cookie_url', ['sanitize_callback' => 'esc_url_raw', 'default' => fdl_defaults()['cookie_url']]);

    // Posta e conferme.
    register_setting('fdl_settings', 'fdl_smtp_host', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['smtp_host']]);
    register_setting('fdl_settings', 'fdl_smtp_port', ['sanitize_callback' => 'absint', 'default' => fdl_defaults()['smtp_port']]);
    register_setting('fdl_settings', 'fdl_smtp_secure', ['sanitize_callback' => 'fdl_sanitizza_secure', 'default' => fdl_defaults()['smtp_secure']]);
    register_setting('fdl_settings', 'fdl_smtp_user', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['smtp_user']]);
    register_setting('fdl_settings', 'fdl_smtp_pass', ['sanitize_callback' => 'fdl_sanitizza_password']);
    register_setting('fdl_settings', 'fdl_smtp_from', ['sanitize_callback' => 'sanitize_email', 'default' => fdl_defaults()['smtp_from']]);
    register_setting('fdl_settings', 'fdl_smtp_from_name', ['sanitize_callback' => 'sanitize_text_field', 'default' => fdl_defaults()['smtp_from_name']]);
    register_setting('fdl_settings', 'fdl_conferma_visitatore', ['sanitize_callback' => 'fdl_sanitizza_0_1', 'default' => fdl_defaults()['conferma_visitatore']]);
    register_setting('fdl_settings', 'fdl_ga4_id', ['sanitize_callback' => 'fdl_sanitizza_ga4', 'default' => fdl_defaults()['ga4_id']]);

    for ($i = 1; $i <= 3; $i++) {
        register_setting('fdl_settings', 'fdl_numero_' . $i . '_valore', ['sanitize_callback' => 'sanitize_text_field']);
        register_setting('fdl_settings', 'fdl_numero_' . $i . '_etichetta', ['sanitize_callback' => 'sanitize_text_field']);
        register_setting('fdl_settings', 'fdl_numero_' . $i . '_testo', ['sanitize_callback' => 'sanitize_text_field']);
    }
}
add_action('admin_init', 'fdl_register_settings');

/**
 * Validazione dei campi aggiuntivi.
 */
function fdl_sanitizza_secure($valore)
{
    return in_array($valore, ['ssl', 'tls', ''], true) ? $valore : 'ssl';
}

function fdl_sanitizza_password($valore)
{
    $nuovo = trim((string) $valore);
    // Campo vuoto: resta la password già salvata.
    if ('' === $nuovo) {
        return (string) get_option('fdl_smtp_pass', '');
    }
    return $nuovo;
}

function fdl_sanitizza_0_1($valore)
{
    return empty($valore) ? '0' : '1';
}

function fdl_sanitizza_ga4($valore)
{
    $valore = strtoupper(trim((string) $valore));
    return preg_match('/^G-[A-Z0-9]{4,20}$/', $valore) ? $valore : '';
}

/**
 * Voce di menu.
 */
function fdl_settings_menu()
{
    add_options_page(
        __('Fiori di Luce', 'fioridiluce'),
        __('Fiori di Luce', 'fioridiluce'),
        'manage_options',
        'fdl-settings',
        'fdl_settings_page'
    );
}
add_action('admin_menu', 'fdl_settings_menu');

/**
 * Campi di testo riutilizzabili.
 */
function fdl_field($key, $label, $type = 'text', $help = '', $options = [])
{
    $value = fdl_opt($key);
    printf('<tr><th scope="row"><label for="fdl_%1$s">%2$s</label></th><td>', esc_attr($key), esc_html($label));
    if ('textarea' === $type) {
        printf('<textarea id="fdl_%1$s" name="fdl_%1$s" rows="4" class="large-text">%2$s</textarea>', esc_attr($key), esc_textarea($value));
    } elseif ('checkbox' === $type) {
        printf(
            '<input type="hidden" name="fdl_%1$s" value="0"><label for="fdl_%1$s"><input type="checkbox" id="fdl_%1$s" name="fdl_%1$s" value="1" %2$s> %3$s</label>',
            esc_attr($key),
            checked(!empty($value) && '0' !== (string) $value, true, false),
            esc_html($help ?: $label)
        );
        $help = '';
    } elseif ('select' === $type) {
        printf('<select id="fdl_%1$s" name="fdl_%1$s">', esc_attr($key));
        foreach ($options as $opt_value => $opt_label) {
            printf('<option value="%s" %s>%s</option>', esc_attr($opt_value), selected((string) $value, (string) $opt_value, false), esc_html($opt_label));
        }
        echo '</select>';
    } elseif ('password' === $type) {
        printf('<input type="password" id="fdl_%1$s" name="fdl_%1$s" value="" class="regular-text" autocomplete="new-password" placeholder="%2$s">', esc_attr($key), '••••••');
    } else {
        printf('<input type="%3$s" id="fdl_%1$s" name="fdl_%1$s" value="%2$s" class="regular-text">', esc_attr($key), esc_attr($value), esc_attr($type));
    }
    if ($help) {
        printf('<p class="description">%s</p>', esc_html($help));
    }
    echo '</td></tr>';
}

/**
 * Contenuto della pagina impostazioni.
 */
function fdl_settings_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Fiori di Luce — impostazioni del sito', 'fioridiluce'); ?></h1>
        <p><?php esc_html_e('Qui si modificano i recapiti, i testi principali della home e i numeri mostrati nel sito. I contenuti delle pagine si modificano da «Pagine».', 'fioridiluce'); ?></p>
        <form method="post" action="options.php">
            <?php settings_fields('fdl_settings'); ?>
            <h2 class="title"><?php esc_html_e('Recapiti', 'fioridiluce'); ?></h2>
            <table class="form-table" role="presentation">
                <?php
                fdl_field('telefono', 'Telefono (come appare)');
                fdl_field('telefono_link', 'Telefono per il link (solo numeri e +)', 'text', 'Esempio: +393881720384');
                fdl_field('email', 'Email pubblica', 'email');
                fdl_field('indirizzo', 'Indirizzo della sede legale');
                fdl_field('citta', 'Città');
                fdl_field('provincia', 'Provincia');
                fdl_field('cap', 'CAP');
                fdl_field('piva', 'Partita IVA');
                fdl_field('youtube', 'Canale YouTube', 'url');
                fdl_field('mappe', 'Link Google Maps', 'url');
                fdl_field('email_prenotazioni', 'Email che riceve le prenotazioni', 'email', 'Predefinita: info@fioridiluce.org. Se la svuoti, le richieste vanno all’email pubblica qui sopra.');
                fdl_field('privacy_url', 'Documento Privacy (link)', 'url', 'Iubenda: https://www.iubenda.com/privacy-policy/38851555 — se vuoto si usa la pagina interna.');
                fdl_field('cookie_url', 'Documento Cookie (link)', 'url', 'Iubenda: https://www.iubenda.com/privacy-policy/38851555/cookie-policy — se vuoto si usa la pagina interna.');
                ?>
            </table>

            <h2 class="title"><?php esc_html_e('Home', 'fioridiluce'); ?></h2>
            <table class="form-table" role="presentation">
                <?php
                fdl_field('hero_titolo', 'Titolo principale');
                fdl_field('hero_testo', 'Testo introduttivo', 'textarea');
                ?>
            </table>

            <h2 class="title"><?php esc_html_e('Numeri', 'fioridiluce'); ?></h2>
            <table class="form-table" role="presentation">
                <?php
                for ($i = 1; $i <= 3; $i++) {
                    fdl_field('numero_' . $i . '_valore', 'Numero ' . $i . ' — valore');
                    fdl_field('numero_' . $i . '_etichetta', 'Numero ' . $i . ' — etichetta');
                    fdl_field('numero_' . $i . '_testo', 'Numero ' . $i . ' — descrizione', 'textarea');
                }
                ?>
            </table>

            <h2 class="title"><?php esc_html_e('Email (SMTP Aruba) e conferme', 'fioridiluce'); ?></h2>
            <p><?php esc_html_e('Con i dati SMTP le email partono dal tuo account Aruba e non finiscono in spam. Se i campi restano vuoti WordPress usa l’invio predefinito dell’hosting.', 'fioridiluce'); ?></p>
            <table class="form-table" role="presentation">
                <?php
                fdl_field('smtp_host', 'Server SMTP', 'text', 'Aruba: smtps.aruba.it');
                fdl_field('smtp_port', 'Porta SMTP', 'number', '465 con SSL, 587 con TLS.');
                fdl_field('smtp_secure', 'Sicurezza', 'select', '', ['ssl' => 'SSL (porta 465)', 'tls' => 'TLS (porta 587)', '' => 'Nessuna']);
                fdl_field('smtp_user', 'Utente SMTP', 'text', 'Di solito è l’indirizzo email completo.');
                fdl_field('smtp_pass', 'Password SMTP', 'password', 'La password non viene mostrata. Lascia vuoto per non cambiarla.');
                fdl_field('smtp_from', 'Mittente (email)', 'email', 'Deve appartenere al dominio del sito, per esempio info@fioridiluce.org.');
                fdl_field('smtp_from_name', 'Mittente (nome)');
                fdl_field('conferma_visitatore', 'Invia una conferma a chi prenota', 'checkbox', 'Chi invia una richiesta riceve un’email con il riepilogo e il codice di riferimento. Per gli eventi parte anche un promemoria 24 ore prima.');
                ?>
            </table>

            <h2 class="title"><?php esc_html_e('Statistiche', 'fioridiluce'); ?></h2>
            <table class="form-table" role="presentation">
                <?php
                fdl_field('ga4_id', 'ID Google Analytics 4', 'text', 'Formato G-XXXXXXXXXX. Se vuoto non viene caricato nessuno script. Google Analytics parte solo dopo il consenso “Statistiche” del visitatore.');
                ?>
            </table>
            <?php submit_button(); ?>
        </form>

        <hr>
        <h2 class="title"><?php esc_html_e('Contenuti del sito', 'fioridiluce'); ?></h2>
        <p><?php esc_html_e('Crea le pagine (Chi siamo, Sedi, Staff, Eventi, Prenota, Contatti e i documenti legali), imposta la home e il menu. È ripetibile: non duplica ciò che esiste già.', 'fioridiluce'); ?></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="fdl_installa">
            <?php wp_nonce_field('fdl_installa'); ?>
            <?php submit_button(__('Installa i contenuti', 'fioridiluce'), 'secondary', 'submit', false); ?>
        </form>
    </div>
    <?php
}

/**
 * Avviso dopo l'attivazione: invita a installare i contenuti.
 */
function fdl_activation_notice()
{
    if (!current_user_can('manage_options') || get_option('fdl_contenuti_installati')) {
        return;
    }
    if (!isset($_GET['fdl-installa'])) {
        printf(
            '<div class="notice notice-info"><p><strong>Fiori di Luce.</strong> %s</p><p><a class="button button-primary" href="%s">%s</a></p></div>',
            esc_html__('Il tema è attivo. Vuoi creare le pagine del sito (home, eventi, prenota, contatti…)? I testi già presenti non vengono modificati.', 'fioridiluce'),
            esc_url(wp_nonce_url(admin_url('admin-post.php?action=fdl_installa'), 'fdl_installa')),
            esc_html__('Installa i contenuti del sito', 'fioridiluce')
        );
    }
}
add_action('admin_notices', 'fdl_activation_notice');
