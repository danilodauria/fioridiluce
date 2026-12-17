<?php
/**
 * Prenota: modulo di prenotazione e prossimi eventi.
 *
 * @package fioridiluce
 */

get_header();

$prossimi = fdl_get_events(['quando' => 'futuri', 'limite' => 3]);
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="<?php esc_attr_e('Percorso di navigazione', 'fioridiluce'); ?>">
            <ol>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'fioridiluce'); ?></a></li>
                <li aria-current="page"><?php the_title(); ?></li>
            </ol>
        </nav>
        <h1><?php esc_html_e('Prenota una consulenza o un evento', 'fioridiluce'); ?></h1>
        <p><?php esc_html_e('Compila il modulo: ti risponderemo con la disponibilità e tutte le indicazioni. La richiesta non è vincolante.', 'fioridiluce'); ?></p>
    </div>
</section>

<section class="section">
    <div class="container booking-layout">
        <div class="reveal">
            <div class="form-card">
                <?php echo do_shortcode('[fdl_prenota_form]'); ?>
            </div>
        </div>

        <aside class="booking-aside">
            <div class="aside-card">
                <h2><?php esc_html_e('Prossimi eventi', 'fioridiluce'); ?></h2>
                <?php if ($prossimi) : ?>
                    <div class="stack-sm">
                        <?php foreach ($prossimi as $ev) : ?>
                            <a class="booking-event" href="<?php echo esc_url($ev['prenota']); ?>">
                                <span class="booking-event__date">
                                    <strong><?php echo esc_html(gmdate('j', strtotime($ev['inizio']))); ?></strong>
                                    <span><?php echo esc_html(mb_substr(fdl_mesi()[(int) gmdate('n', strtotime($ev['inizio']))], 0, 3)); ?></span>
                                </span>
                                <span class="booking-event__title"><?php echo esc_html($ev['titolo']); ?></span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                    <p class="mt-1"><a class="link-arrow" href="<?php echo esc_url(fdl_page_url('eventi')); ?>"><?php esc_html_e('Tutto il calendario', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
                <?php else : ?>
                    <p><?php esc_html_e('Stiamo preparando le prossime date. Nel frattempo puoi richiedere una consulenza dal modulo.', 'fioridiluce'); ?></p>
                    <p class="mt-1"><a class="link-arrow" href="<?php echo esc_url(fdl_page_url('eventi')); ?>"><?php esc_html_e('Vai al calendario', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
                <?php endif; ?>
            </div>

            <div class="aside-card">
                <h2><?php esc_html_e('Perché prenotare online', 'fioridiluce'); ?></h2>
                <ul>
                    <li><?php echo fdl_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php esc_html_e('Scegli sede e data preferita in un minuto.', 'fioridiluce'); ?></span></li>
                    <li><?php echo fdl_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php esc_html_e('Nessun pagamento richiesto in questa fase.', 'fioridiluce'); ?></span></li>
                    <li><?php echo fdl_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <span><?php esc_html_e('Ricevi conferma e indicazioni via email.', 'fioridiluce'); ?></span></li>
                </ul>
            </div>

            <div class="aside-card aside-card--accent">
                <h2><?php esc_html_e('Preferisci parlare con noi?', 'fioridiluce'); ?></h2>
                <p><?php printf(
                    /* translators: 1: telefono, 2: email */
                    esc_html__('Chiamaci al %1$s oppure scrivi a %2$s. Siamo a disposizione per ogni chiarimento.', 'fioridiluce'),
                    '<a href="tel:' . esc_attr(fdl_opt('telefono_link')) . '">' . esc_html(fdl_opt('telefono')) . '</a>',
                    '<a href="mailto:' . esc_attr(fdl_opt('email')) . '">' . esc_html(fdl_opt('email')) . '</a>'
                ); ?></p>
                <p class="field__hint mt-1"><?php printf(
                    /* translators: %s: link privacy */
                    esc_html__('I tuoi dati sono trattati secondo l’%s.', 'fioridiluce'),
                    '<a href="' . esc_url(fdl_legal_url('privacy')) . '">' . esc_html__('informativa privacy', 'fioridiluce') . '</a>'
                ); ?></p>
            </div>
        </aside>
    </div>
</section>
<?php
get_footer();
