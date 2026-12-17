<?php
/**
 * Template di fallback: elenco di articoli o pagine.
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
                <li aria-current="page"><?php echo esc_html(wp_get_document_title()); ?></li>
            </ol>
        </nav>
        <h1><?php echo esc_html(wp_get_document_title()); ?></h1>
    </div>
</section>

<section class="section">
    <div class="container">
        <?php if (have_posts()) : ?>
            <div class="post-list">
                <?php
                while (have_posts()) :
                    the_post();
                    ?>
                    <article class="post-card reveal">
                        <?php if (has_post_thumbnail()) : ?>
                            <a class="post-card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                                <?php the_post_thumbnail('fdl-card', ['loading' => 'lazy']); ?>
                            </a>
                        <?php endif; ?>
                        <div>
                            <p class="post-card__meta"><?php echo esc_html(get_the_date()); ?></p>
                            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                            <p><?php echo esc_html(fdl_excerpt(26)); ?></p>
                            <a class="link-arrow" href="<?php the_permalink(); ?>"><?php esc_html_e('Leggi', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            <?php fdl_pagination(); ?>
        <?php else : ?>
            <p><?php esc_html_e('Nessun contenuto pubblicato al momento.', 'fioridiluce'); ?></p>
        <?php endif; ?>
    </div>
</section>
<?php
get_footer();
