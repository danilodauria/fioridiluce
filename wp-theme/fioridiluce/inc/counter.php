<?php
/**
 * Contatore visite anonimo.
 *
 * Registra solo due numeri aggregati (totale e visite di oggi).
 * Non salva indirizzi IP, non usa cookie e non profila nessuno.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Nome della tabella.
 */
function fdl_counter_table()
{
    global $wpdb;
    return $wpdb->prefix . 'fdl_visite';
}

/**
 * Crea la tabella all'attivazione del tema.
 */
function fdl_counter_install()
{
    global $wpdb;
    $table = fdl_counter_table();
    $charset = $wpdb->get_charset_collate();

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta("CREATE TABLE {$table} (
        giorno date NOT NULL,
        n bigint unsigned NOT NULL DEFAULT 0,
        PRIMARY KEY  (giorno)
    ) {$charset};");
}
add_action('after_switch_theme', 'fdl_counter_install');

/**
 * Registra una visita (solo visitatori del sito, non amministratori).
 */
function fdl_counter_track()
{
    if (is_admin() || wp_doing_ajax() || wp_doing_cron() || (defined('REST_REQUEST') && REST_REQUEST)) {
        return;
    }
    if (is_user_logged_in() && current_user_can('manage_options')) {
        return;
    }
    if (isset($_SERVER['HTTP_DNT']) && '1' === $_SERVER['HTTP_DNT']) {
        return;
    }

    global $wpdb;
    $table = fdl_counter_table();
    $oggi = current_time('Y-m-d');

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    $wpdb->query($wpdb->prepare("INSERT INTO {$table} (giorno, n) VALUES (%s, 1) ON DUPLICATE KEY UPDATE n = n + 1", $oggi));
}
add_action('template_redirect', 'fdl_counter_track');

/**
 * Numeri del contatore.
 */
function fdl_counter_numbers()
{
    global $wpdb;
    $table = fdl_counter_table();
    $oggi = current_time('Y-m-d');

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    $totale = (int) $wpdb->get_var("SELECT COALESCE(SUM(n), 0) FROM {$table}");
    // phpcs:ignore WordPress.DB.DirectDatabaseQuery
    $giorno = (int) $wpdb->get_var($wpdb->prepare("SELECT n FROM {$table} WHERE giorno = %s", $oggi));

    return ['totale' => $totale, 'oggi' => $giorno];
}

/**
 * Markup del contatore (footer).
 */
function fdl_counter_markup()
{
    $n = fdl_counter_numbers();
    ob_start();
    ?>
    <div class="counter">
        <span class="counter__label"><?php esc_html_e('Visite al sito', 'fioridiluce'); ?></span>
        <span class="counter__numbers">
            <strong><?php echo esc_html(number_format_i18n($n['totale'])); ?></strong> <?php esc_html_e('totali', 'fioridiluce'); ?> ·
            <strong><?php echo esc_html(number_format_i18n($n['oggi'])); ?></strong> <?php esc_html_e('oggi', 'fioridiluce'); ?>
        </span>
        <a class="counter__note" href="<?php echo esc_url(fdl_legal_url('cookie')); ?>"><?php esc_html_e('Contatore anonimo, senza cookie', 'fioridiluce'); ?></a>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('fdl_contatore', 'fdl_counter_markup');
