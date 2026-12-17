<?php
/**
 * Pagina non trovata.
 *
 * @package fioridiluce
 */

get_header();
?>
<section class="page-hero">
    <div class="container">
        <p class="eyebrow"><?php esc_html_e('Errore 404', 'fioridiluce'); ?></p>
        <h1><?php esc_html_e('Questa pagina non esiste', 'fioridiluce'); ?></h1>
        <p><?php esc_html_e('Il collegamento potrebbe essere cambiato o la pagina non è più disponibile. Ecco dove puoi andare:', 'fioridiluce'); ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="sedi">
            <article class="sede-card">
                <h2 class="h2-inline"><?php esc_html_e('Calendario eventi', 'fioridiluce'); ?></h2>
                <p><?php esc_html_e('Tutti gli appuntamenti in programma, con prenotazione online.', 'fioridiluce'); ?></p>
                <a class="btn btn--ghost btn--sm" href="<?php echo esc_url(fdl_page_url('eventi')); ?>"><?php esc_html_e('Vai al calendario', 'fioridiluce'); ?></a>
            </article>
            <article class="sede-card">
                <h2 class="h2-inline"><?php esc_html_e('Contatti', 'fioridiluce'); ?></h2>
                <p><?php esc_html_e('Telefono, email e sede legale: siamo a disposizione.', 'fioridiluce'); ?></p>
                <a class="btn btn--ghost btn--sm" href="<?php echo esc_url(fdl_page_url('contatti')); ?>"><?php esc_html_e('Scrivici', 'fioridiluce'); ?></a>
            </article>
        </div>
        <p class="mt-2"><a class="link-arrow" href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Torna alla home', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
    </div>
</section>
<?php
get_footer();
