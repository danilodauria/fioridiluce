<?php
/**
 * Staff.
 *
 * @package fioridiluce
 */

get_header();

$staff = fdl_staff();
?>
<section class="page-hero">
    <div class="container">
        <nav class="breadcrumb" aria-label="<?php esc_attr_e('Percorso di navigazione', 'fioridiluce'); ?>">
            <ol>
                <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'fioridiluce'); ?></a></li>
                <li aria-current="page"><?php the_title(); ?></li>
            </ol>
        </nav>
        <h1><?php echo esc_html(get_the_title()); ?></h1>
        <p><?php esc_html_e('I nostri specialisti vantano un’ampia esperienza, offrendo cura innovativa e su misura.', 'fioridiluce'); ?></p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="staff">
            <?php foreach ($staff as $persona) : ?>
                <article class="staff-card reveal">
                    <div class="staff-card__photo">
                        <?php if (!empty($persona['img'])) : ?>
                            <?php echo $persona['img']; // phpcs:ignore WordPress.Security.EscapeOutput ?>
                        <?php else : ?>
                        <picture>
                            <source type="image/webp" srcset="<?php echo esc_url(FDL_URI . '/assets/img/' . $persona['foto']); ?>">
                            <img src="<?php echo esc_url(FDL_URI . '/assets/img/' . $persona['foto']); ?>" width="760" height="900" alt="<?php echo esc_attr($persona['alt']); ?>" loading="lazy" decoding="async">
                        </picture>
                        <?php endif; ?>
                    </div>
                    <div>
                        <p class="staff-card__role"><?php echo esc_html($persona['ruolo']); ?></p>
                        <h2 class="staff-card__name"><?php echo esc_html($persona['nome']); ?></h2>
                        <p><?php echo esc_html($persona['testo']); ?></p>
                        <?php if ($persona['cv']) : ?>
                        <a class="link-arrow" href="<?php echo esc_url($persona['cv']); ?>" target="_blank" rel="noopener noreferrer">
                            <?php echo fdl_icon('download'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                            <?php echo esc_html($persona['cv_label']); ?>
                        </a>
                        <?php endif; ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="field__hint mt-3"><?php esc_html_e('Per collaborare con l’associazione o proporre una specializzazione, scrivici dalla pagina contatti.', 'fioridiluce'); ?>
            <a class="link-arrow" href="<?php echo esc_url(fdl_page_url('contatti')); ?>"><?php esc_html_e('Contattaci', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
        </p>
    </div>
</section>

<section class="section section--sand">
    <div class="container">
        <div class="cta-band reveal">
            <div class="cta-band__inner">
                <div>
                    <h2><?php esc_html_e('Vuoi parlare con un nostro specialista?', 'fioridiluce'); ?></h2>
                    <p><?php esc_html_e('Prenota una consulenza: valutiamo insieme il percorso più adatto a te.', 'fioridiluce'); ?></p>
                </div>
                <div class="cta-band__actions">
                    <a class="btn btn--light btn--lg" href="<?php echo esc_url(fdl_page_url('prenota')); ?>"><?php esc_html_e('Prenota una consulenza', 'fioridiluce'); ?></a>
                </div>
            </div>
        </div>
    </div>
</section>
<?php
get_footer();
