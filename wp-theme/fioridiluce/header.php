<?php
/**
 * Intestazione del sito.
 *
 * @package fioridiluce
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#contenuto"><?php esc_html_e('Vai al contenuto', 'fioridiluce'); ?></a>

<header class="site-header" id="site-header">
    <div class="container header__inner">
        <a class="brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Fiori di Luce — home', 'fioridiluce'); ?>">
            <span class="brand__mark-wrap">
                <picture>
                    <source srcset="<?php echo esc_url(FDL_URI . '/assets/img/logo-mark.webp'); ?>" type="image/webp">
                    <img class="brand__mark" src="<?php echo esc_url(FDL_URI . '/assets/img/logo-mark.png'); ?>" width="46" height="46" alt="" fetchpriority="high" decoding="async">
                </picture>
            </span>
            <span class="brand__text">
                <span class="brand__name"><?php echo esc_html(get_bloginfo('name') ?: 'Fiori di Luce'); ?></span>
                <span class="brand__tag"><?php esc_html_e('mente · corpo · anima', 'fioridiluce'); ?></span>
            </span>
        </a>

        <button class="music-toggle" type="button" data-music-toggle data-src="<?php echo esc_url(FDL_URI . '/assets/audio/musica-zen.mp3'); ?>" aria-pressed="false" aria-label="<?php esc_attr_e('Attiva la musica di sottofondo', 'fioridiluce'); ?>" title="<?php esc_attr_e('Attiva la musica', 'fioridiluce'); ?>">
            <span class="music-toggle__icon" aria-hidden="true">
                <svg class="music-toggle__ico music-toggle__ico--off" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 18V6l10-2v12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="6.5" cy="18" r="2.5" stroke="currentColor" stroke-width="1.7"/><circle cx="16.5" cy="16" r="2.5" stroke="currentColor" stroke-width="1.7"/><path d="m3.5 3.5 17 17" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                <svg class="music-toggle__ico music-toggle__ico--on" width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 18V6l10-2v12" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="6.5" cy="18" r="2.5" fill="currentColor"/><circle cx="16.5" cy="16" r="2.5" fill="currentColor"/></svg>
            </span>
            <span class="music-toggle__label" data-music-label><?php esc_html_e('Attiva musica', 'fioridiluce'); ?></span>
        </button>

        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu-principale" aria-label="<?php esc_attr_e('Apri il menu', 'fioridiluce'); ?>">
            <span class="nav-toggle__bars" aria-hidden="true"><span></span><span></span><span></span></span>
        </button>

        <nav class="nav" id="menu-principale" aria-label="<?php esc_attr_e('Menu principale', 'fioridiluce'); ?>">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'nav__list',
                'fallback_cb' => 'fdl_menu_fallback',
                'depth' => 1,
            ]);
            ?>
            <div class="nav__actions">
                <a class="btn btn--ghost btn--sm" href="tel:<?php echo esc_attr(fdl_opt('telefono_link')); ?>">
                    <?php echo fdl_icon('phone'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                    <?php echo esc_html(fdl_opt('telefono')); ?>
                </a>
                <a class="btn btn--primary btn--sm" href="<?php echo esc_url(fdl_page_url('prenota')); ?>"><?php esc_html_e('Prenota', 'fioridiluce'); ?></a>
            </div>
        </nav>
    </div>
</header>

<main id="contenuto">
