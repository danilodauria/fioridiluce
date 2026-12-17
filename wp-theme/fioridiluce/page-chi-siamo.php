<?php
/**
 * Chi siamo.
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
            <p><?php esc_html_e('Un’associazione di volontariato che mette la persona al centro, con un approccio integrato tra medicina, prevenzione e benessere.', 'fioridiluce'); ?></p>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div class="reveal entry-content">
                <p class="eyebrow"><?php esc_html_e('La nostra missione', 'fioridiluce'); ?></p>
                <h2><?php esc_html_e('Nel cuore della comunità, al fianco di ogni persona', 'fioridiluce'); ?></h2>
                <?php the_content(); ?>
                <a class="btn btn--primary mt-1" href="<?php echo esc_url(fdl_page_url('prenota')); ?>"><?php esc_html_e('Prenota una consulenza', 'fioridiluce'); ?></a>
            </div>
            <div class="split__media reveal">
                <img src="<?php echo esc_url(FDL_URI . '/assets/img/equip-medici.webp'); ?>" width="612" height="322" alt="<?php esc_attr_e('Illustrazione del team medico di Fiori di Luce', 'fioridiluce'); ?>" loading="lazy" decoding="async">
            </div>
        </div>
    </section>

    <section class="section section--sand">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow"><?php esc_html_e('Il nostro approccio', 'fioridiluce'); ?></p>
                <h2><?php esc_html_e('Prevenzione, formazione e sostegno', 'fioridiluce'); ?></h2>
                <p class="lead"><?php esc_html_e('I professionisti di Fiori di Luce sono esperti in vari ambiti, con specializzazioni che coprono la salute mentale, fisica e spirituale. Offrono consulenze mirate e percorsi di crescita personale per affrontare varie criticità.', 'fioridiluce'); ?></p>
            </div>
            <div class="pillars">
                <?php foreach (fdl_pilastri() as $p) : ?>
                    <article class="pillar reveal">
                        <div class="pillar__media">
                            <img src="<?php echo esc_url(FDL_URI . '/assets/img/' . $p['foto']); ?>" width="612" height="408" alt="<?php echo esc_attr($p['alt']); ?>" loading="lazy" decoding="async">
                        </div>
                        <h3><?php echo esc_html($p['titolo']); ?></h3>
                        <p><?php echo esc_html($p['testo']); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow"><?php esc_html_e('I nostri risultati', 'fioridiluce'); ?></p>
                <h2><?php esc_html_e('La nostra comunità in numeri', 'fioridiluce'); ?></h2>
            </div>
            <div class="numbers">
                <?php foreach (fdl_numeri() as $n) : ?>
                    <div class="number-card reveal">
                        <span class="number-card__value"><?php echo esc_html($n['valore']); ?><?php echo (is_numeric($n['valore']) && (int) $n['valore'] >= 100) ? '+' : ''; ?></span>
                        <span class="number-card__label"><?php echo esc_html($n['etichetta']); ?></span>
                        <p class="number-card__text"><?php echo esc_html($n['testo']); ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="section section--plum050">
        <div class="container">
            <div class="section-head reveal">
                <p class="eyebrow"><?php esc_html_e('Le persone', 'fioridiluce'); ?></p>
                <h2><?php esc_html_e('Il nostro staff', 'fioridiluce'); ?></h2>
                <p class="lead"><?php esc_html_e('I nostri specialisti vantano un’ampia esperienza, offrendo cura innovativa e su misura.', 'fioridiluce'); ?></p>
            </div>
            <div class="staff">
                <?php foreach (fdl_staff() as $persona) : ?>
                    <article class="staff-card reveal">
                        <div class="staff-card__photo">
                            <picture>
                                <source type="image/webp" srcset="<?php echo esc_url(FDL_URI . '/assets/img/' . $persona['foto']); ?>">
                                <img src="<?php echo esc_url(FDL_URI . '/assets/img/' . $persona['foto']); ?>" width="760" height="900" alt="<?php echo esc_attr($persona['alt']); ?>" loading="lazy" decoding="async">
                            </picture>
                        </div>
                        <div>
                            <p class="staff-card__role"><?php echo esc_html($persona['ruolo']); ?></p>
                            <h3><?php echo esc_html($persona['nome']); ?></h3>
                            <p><?php echo esc_html($persona['testo']); ?></p>
                            <a class="link-arrow" href="<?php echo esc_url($persona['cv']); ?>" target="_blank" rel="noopener noreferrer">
                                <?php echo fdl_icon('download'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                                <?php echo esc_html($persona['cv_label']); ?>
                            </a>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            <p class="mt-2"><a class="link-arrow" href="<?php echo esc_url(fdl_page_url('staff')); ?>"><?php esc_html_e('Conosci tutto lo staff', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
        </div>
    </section>
    <?php
endwhile;

get_footer();
