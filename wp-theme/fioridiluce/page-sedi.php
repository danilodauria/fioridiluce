<?php
/**
 * Sedi.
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
                <li aria-current="page"><?php esc_html_e('Sedi', 'fioridiluce'); ?></li>
            </ol>
        </nav>
        <h1><?php the_title(); ?></h1>
        <p><?php esc_html_e('Fiori di Luce offre supporto e servizi a Roma e a Lecce, con un’attenzione costante al territorio e alle persone che lo abitano.', 'fioridiluce'); ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="sedi">
            <?php foreach (fdl_sedi() as $sede) : ?>
                <article class="sede-card reveal">
                    <span class="sede-card__region"><?php echo esc_html($sede['regione']); ?></span>
                    <h2 class="h2-inline"><?php echo esc_html($sede['citta']); ?></h2>
                    <p><?php echo esc_html($sede['testo']); ?></p>
                    <ul class="tags">
                        <?php foreach ($sede['tag'] as $tag) : ?>
                            <li><?php echo esc_html($tag); ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <a class="btn btn--ghost btn--sm" href="<?php echo esc_url(add_query_arg('sede', $sede['sede'], fdl_page_url('prenota'))); ?>">
                        <?php printf(esc_html__('Prenota a %s', 'fioridiluce'), esc_html($sede['citta'])); ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <div class="info-split reveal mt-5">
            <div class="info-card">
                <h2><?php esc_html_e('Sede legale e amministrativa', 'fioridiluce'); ?></h2>
                <address class="address">
                    <?php echo esc_html(get_bloginfo('name') ?: 'FIORI DI LUCE – ODV'); ?><br>
                    <?php echo esc_html(fdl_opt('indirizzo')); ?><br>
                    <?php echo esc_html(fdl_opt('cap') . ' ' . fdl_opt('citta') . ' (' . fdl_opt('provincia') . ')'); ?><br>
                    <?php printf(esc_html__('P. IVA %s', 'fioridiluce'), esc_html(fdl_opt('piva'))); ?>
                </address>
                <ul class="info-list">
                    <li>
                        <span class="info-list__icon"><?php echo fdl_icon('phone'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                        <span><span class="info-list__label"><?php esc_html_e('Telefono', 'fioridiluce'); ?></span><br><a href="tel:<?php echo esc_attr(fdl_opt('telefono_link')); ?>"><?php echo esc_html(fdl_opt('telefono')); ?></a></span>
                    </li>
                    <li>
                        <span class="info-list__icon"><?php echo fdl_icon('mail'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                        <span><span class="info-list__label"><?php esc_html_e('Email', 'fioridiluce'); ?></span><br><a href="mailto:<?php echo esc_attr(fdl_opt('email')); ?>"><?php echo esc_html(fdl_opt('email')); ?></a></span>
                    </li>
                </ul>
                <a class="map-link" href="<?php echo esc_url(fdl_opt('mappe')); ?>" target="_blank" rel="noopener noreferrer">
                    <span><?php echo fdl_icon('pin'); // phpcs:ignore WordPress.Security.EscapeOutput ?>&nbsp; <?php esc_html_e('Apri la mappa', 'fioridiluce'); ?></span>
                    <span class="link-arrow">Google Maps <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                </a>
            </div>
            <div class="info-card">
                <h2><?php esc_html_e('Come raggiungerci e come prenotare', 'fioridiluce'); ?></h2>
                <p><?php esc_html_e('Le consulenze si svolgono su appuntamento. Puoi richiedere un incontro online oppure in una delle sedi operative: ti risponderemo indicando giorno, orario e modalità.', 'fioridiluce'); ?></p>
                <ul class="tags mt-1">
                    <li><?php esc_html_e('Consulenza in sede', 'fioridiluce'); ?></li>
                    <li><?php esc_html_e('Consulenza online', 'fioridiluce'); ?></li>
                    <li><?php esc_html_e('Seminari e incontri', 'fioridiluce'); ?></li>
                </ul>
                <p class="mt-1"><a class="btn btn--primary btn--sm" href="<?php echo esc_url(fdl_page_url('prenota')); ?>"><?php esc_html_e('Richiedi un appuntamento', 'fioridiluce'); ?></a></p>
                <p class="field__hint"><?php printf(
                    /* translators: %s: link al calendario */
                    esc_html__('Per gli eventi in programma consulta il %s.', 'fioridiluce'),
                    '<a href="' . esc_url(fdl_page_url('eventi')) . '">' . esc_html__('calendario aggiornato', 'fioridiluce') . '</a>'
                ); ?></p>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="cta-band reveal">
            <div class="cta-band__inner">
                <div>
                    <h2><?php esc_html_e('Ti aspettiamo a Roma e a Lecce', 'fioridiluce'); ?></h2>
                    <p><?php esc_html_e('Scrivici o chiamaci: troveremo insieme il percorso più adatto alle tue esigenze.', 'fioridiluce'); ?></p>
                </div>
                <div class="cta-band__actions">
                    <a class="btn btn--light btn--lg" href="<?php echo esc_url(fdl_page_url('prenota')); ?>"><?php esc_html_e('Prenota online', 'fioridiluce'); ?></a>
                    <a class="btn btn--outline-light" href="tel:<?php echo esc_attr(fdl_opt('telefono_link')); ?>"><?php echo esc_html(fdl_opt('telefono')); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
get_footer();
