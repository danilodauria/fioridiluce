<?php
/**
 * Sostienici: iscrizione all'associazione, 5×1000, donazioni e newsletter.
 *
 * @package fioridiluce
 */

get_header();

while (have_posts()) :
    the_post();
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
            <p><?php esc_html_e('Fiori di Luce ODV vive grazie alle persone che scelgono di sostenerla. Ecco i modi per dare una mano, piccoli o grandi che siano.', 'fioridiluce'); ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow"><?php esc_html_e('Come sostenere l’associazione', 'fioridiluce'); ?></p>
                <h2><?php esc_html_e('Tre modi per stare al nostro fianco', 'fioridiluce'); ?></h2>
                <p class="lead"><?php the_content(); ?></p>
            </div>

            <div class="pillars pillars--text">
                <article class="pillar pillar--text reveal">
                    <h3><?php esc_html_e('Diventa socio', 'fioridiluce'); ?></h3>
                    <p><?php esc_html_e('L’iscrizione all’associazione dà diritto a partecipare alla vita dell’ODV e alle sue attività. La quota associativa e il modulo si richiedono al direttivo: scrivici e ti inviamo tutto quello che serve.', 'fioridiluce'); ?></p>
                    <p class="mt-auto"><a class="btn btn--primary btn--sm" href="<?php echo esc_url(fdl_page_url('contatti')); ?>"><?php esc_html_e('Chiedi come iscriverti', 'fioridiluce'); ?></a></p>
                </article>

                <article class="pillar pillar--text reveal">
                    <h3><?php esc_html_e('Destina il 5×1000', 'fioridiluce'); ?></h3>
                    <p><?php esc_html_e('Nella dichiarazione dei redditi puoi destinare il tuo 5×1000 a Fiori di Luce ODV. È un gesto gratuito: non ti costa nulla e per noi fa la differenza. Scrivici per ricevere il codice fiscale da indicare e le istruzioni.', 'fioridiluce'); ?></p>
                    <p class="mt-auto"><a class="btn btn--ghost btn--sm" href="mailto:<?php echo esc_attr(fdl_opt('email')); ?>?subject=<?php echo esc_attr(rawurlencode('5×1000 a Fiori di Luce ODV: codice fiscale')); ?>"><?php esc_html_e('Richiedi le indicazioni', 'fioridiluce'); ?></a></p>
                </article>

                <article class="pillar pillar--text reveal">
                    <h3><?php esc_html_e('Fai una donazione', 'fioridiluce'); ?></h3>
                    <p><?php esc_html_e('Puoi sostenere i nostri progetti con una donazione libera: ogni contributo aiuta a organizzare incontri di prevenzione e a offrire ascolto a chi ne ha bisogno. Scrivici per ricevere le coordinate per il bonifico.', 'fioridiluce'); ?></p>
                    <p class="mt-auto"><a class="btn btn--ghost btn--sm" href="mailto:<?php echo esc_attr(fdl_opt('email')); ?>?subject=<?php echo esc_attr(rawurlencode('Donazione a Fiori di Luce ODV')); ?>"><?php esc_html_e('Scrivici per donare', 'fioridiluce'); ?></a></p>
                </article>
            </div>
        </div>
    </section>

    <section class="section section--sand">
        <div class="container split">
            <div class="reveal">
                <p class="eyebrow"><?php esc_html_e('Newsletter', 'fioridiluce'); ?></p>
                <h2><?php esc_html_e('Resta aggiornato sugli eventi', 'fioridiluce'); ?></h2>
                <p><?php esc_html_e('Una email ogni tanto, solo per annunciare i prossimi incontri e le iniziative dell’associazione. L’iscrizione richiede una conferma: senza il tuo consenso non riceverai nulla.', 'fioridiluce'); ?></p>
                <p class="field__hint"><?php printf(
                    /* translators: %s: link privacy */
                    esc_html__('I dati sono trattati secondo l’%s. Puoi cancellarti in qualsiasi momento dal link presente in ogni email.', 'fioridiluce'),
                    '<a href="' . esc_url(fdl_legal_url('privacy')) . '">' . esc_html__('informativa privacy', 'fioridiluce') . '</a>'
                ); ?></p>
            </div>
            <div class="info-card reveal">
                <h2><?php esc_html_e('Iscriviti alla newsletter', 'fioridiluce'); ?></h2>
                <?php echo do_shortcode('[fdl_newsletter]'); ?>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="info-card reveal">
                <h2><?php esc_html_e('Altre domande?', 'fioridiluce'); ?></h2>
                <p><?php printf(
                    /* translators: 1: telefono, 2: email */
                    esc_html__('Chiamaci al %1$s oppure scrivi a %2$s: rispondiamo volentieri.', 'fioridiluce'),
                    '<a href="tel:' . esc_attr(fdl_opt('telefono_link')) . '">' . esc_html(fdl_opt('telefono')) . '</a>',
                    '<a href="mailto:' . esc_attr(fdl_opt('email')) . '">' . esc_html(fdl_opt('email')) . '</a>'
                ); ?></p>
            </div>
        </div>
    </section>
    <?php
endwhile;

get_footer();
