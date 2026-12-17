<?php
/**
 * Contatti.
 *
 * @package fioridiluce
 */

get_header();
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="<?php esc_attr_e('Percorso di navigazione', 'fioridiluce'); ?>">
            <ol>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'fioridiluce'); ?></a></li>
                <li aria-current="page"><?php the_title(); ?></li>
            </ol>
        </nav>
        <h1><?php the_title(); ?></h1>
        <p><?php esc_html_e('Contattaci per fissare un appuntamento o per ulteriori dettagli: risponderemo il prima possibile.', 'fioridiluce'); ?></p>
    </div>
</section>

<section class="section">
    <div class="container contact-grid">
        <div class="reveal">
            <div class="info-card">
                <h2><?php esc_html_e('I nostri recapiti', 'fioridiluce'); ?></h2>
                <ul class="info-list">
                    <li>
                        <span class="info-list__icon"><?php echo fdl_icon('phone'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                        <span><span class="info-list__label"><?php esc_html_e('Telefono', 'fioridiluce'); ?></span><br><a href="tel:<?php echo esc_attr(fdl_opt('telefono_link')); ?>"><?php echo esc_html(fdl_opt('telefono')); ?></a></span>
                    </li>
                    <li>
                        <span class="info-list__icon"><?php echo fdl_icon('mail'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                        <span><span class="info-list__label"><?php esc_html_e('Email', 'fioridiluce'); ?></span><br><a href="mailto:<?php echo esc_attr(fdl_opt('email')); ?>"><?php echo esc_html(fdl_opt('email')); ?></a></span>
                    </li>
                    <li>
                        <span class="info-list__icon"><?php echo fdl_icon('pin'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                        <span><span class="info-list__label"><?php esc_html_e('Sede legale', 'fioridiluce'); ?></span><br><?php echo esc_html(fdl_opt('indirizzo')); ?><br><?php echo esc_html(fdl_opt('cap') . ' ' . fdl_opt('citta') . ' (' . fdl_opt('provincia') . ')'); ?></span>
                    </li>
                    <li>
                        <span class="info-list__icon"><?php echo fdl_icon('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                        <span><span class="info-list__label"><?php esc_html_e('Sedi operative', 'fioridiluce'); ?></span><br>Roma · Lecce</span>
                    </li>
                </ul>
                <a class="map-link" href="<?php echo esc_url(fdl_opt('mappe')); ?>" target="_blank" rel="noopener noreferrer">
                    <span><?php echo fdl_icon('pin'); // phpcs:ignore WordPress.Security.EscapeOutput ?>&nbsp; <?php esc_html_e('Indicazioni stradali', 'fioridiluce'); ?></span>
                    <span class="link-arrow"><?php esc_html_e('Apri la mappa', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                </a>
                <p class="field__hint mt-1"><?php esc_html_e('La mappa si apre in una nuova scheda: nessun cookie di terze parti viene caricato su questo sito.', 'fioridiluce'); ?></p>
            </div>

            <div class="info-card mt-1">
                <h2><?php esc_html_e('Seguici', 'fioridiluce'); ?></h2>
                <p><?php esc_html_e('Gli incontri e i seminari vengono annunciati sul nostro canale YouTube.', 'fioridiluce'); ?></p>
                <a class="link-arrow" href="<?php echo esc_url(fdl_opt('youtube')); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Canale YouTube @FioridiLuce', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
            </div>
        </div>

        <div class="reveal">
            <div class="form-card">
                <h2><?php esc_html_e('Scrivici un messaggio', 'fioridiluce'); ?></h2>
                <p class="field__hint mb-2"><?php printf(
                    /* translators: %s: asterisco */
                    esc_html__('I campi contrassegnati con %s sono obbligatori.', 'fioridiluce'),
                    '<span class="req">*</span>'
                ); ?></p>
                <?php echo do_shortcode('[fdl_contatti_form]'); ?>
            </div>
        </div>
    </div>
</section>
<?php
get_footer();
