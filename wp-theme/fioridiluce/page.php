<?php
/**
 * Pagina generica (documenti legali e contenuti editoriali).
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
            <?php if (has_excerpt()) : ?>
                <p><?php echo esc_html(get_the_excerpt()); ?></p>
            <?php endif; ?>
        </div>
    </section>

    <section class="section section--tight">
        <div class="container">
            <div class="prose entry-content">
                <?php the_content(); ?>
            </div>
        </div>
    </section>
    <?php
endwhile;

get_footer();
