<?php
/**
 * Articolo singolo.
 *
 * @package fioridiluce
 */

get_header();

while (have_posts()) :
    the_post();
    ?>
    <article <?php post_class('section'); ?>>
        <div class="container container--narrow">
            <nav class="breadcrumb" aria-label="<?php esc_attr_e('Percorso di navigazione', 'fioridiluce'); ?>">
                <ol>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'fioridiluce'); ?></a></li>
                    <li aria-current="page"><?php the_title(); ?></li>
                </ol>
            </nav>
            <header class="entry-header">
                <p class="post-card__meta"><?php echo esc_html(get_the_date()); ?></p>
                <h1><?php the_title(); ?></h1>
            </header>
            <?php if (has_post_thumbnail()) : ?>
                <figure class="entry-media">
                    <?php the_post_thumbnail('large', ['loading' => 'eager', 'decoding' => 'async']); ?>
                </figure>
            <?php endif; ?>
            <div class="prose entry-content">
                <?php the_content(); ?>
            </div>
            <?php
            the_post_navigation([
                'prev_text' => esc_html__('Precedente: %title', 'fioridiluce'),
                'next_text' => esc_html__('Successivo: %title', 'fioridiluce'),
                'class' => 'post-nav',
            ]);
            ?>
        </div>
    </article>
    <?php
endwhile;

get_footer();
