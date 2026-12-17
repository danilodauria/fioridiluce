<?php
/**
 * Piè di pagina del sito.
 *
 * @package fioridiluce
 */
?>
</main>

<footer class="site-footer">
    <div class="container footer__grid">
        <div class="footer__brand">
            <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Fiori di Luce — home', 'fioridiluce'); ?>">
                <picture>
                    <source srcset="<?php echo esc_url(FDL_URI . '/assets/img/logo.webp'); ?>" type="image/webp">
                    <img class="footer__logo" src="<?php echo esc_url(FDL_URI . '/assets/img/logo.png'); ?>" width="200" height="96" alt="<?php esc_attr_e('Fiori di Luce — mente, corpo, anima', 'fioridiluce'); ?>" loading="lazy" decoding="async">
                </picture>
            </a>
            <p class="footer__claim"><?php esc_html_e('Il cammino verso il tuo completo benessere e armonia interiore.', 'fioridiluce'); ?></p>
            <a class="footer__social" href="<?php echo esc_url(fdl_opt('youtube')); ?>" target="_blank" rel="noopener noreferrer">
                <?php echo fdl_icon('youtube'); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                <?php esc_html_e('Canale YouTube', 'fioridiluce'); ?>
            </a>
        </div>

        <nav class="footer__col" aria-label="<?php esc_attr_e('Pagine del sito', 'fioridiluce'); ?>">
            <h2 class="footer__title"><?php esc_html_e('Pagine', 'fioridiluce'); ?></h2>
            <?php
            wp_nav_menu([
                'theme_location' => 'footer',
                'container' => false,
                'menu_class' => 'footer__links',
                'fallback_cb' => 'fdl_menu_fallback',
                'depth' => 1,
            ]);
            ?>
        </nav>

        <div class="footer__col">
            <h2 class="footer__title"><?php esc_html_e('Contatti', 'fioridiluce'); ?></h2>
            <address class="footer__address">
                <?php echo esc_html(get_bloginfo('name') ?: 'FIORI DI LUCE – ODV'); ?><br>
                <?php echo esc_html(fdl_opt('indirizzo')); ?><br>
                <?php echo esc_html(fdl_opt('cap') . ' ' . fdl_opt('citta') . ' (' . fdl_opt('provincia') . ')'); ?><br>
                <a href="tel:<?php echo esc_attr(fdl_opt('telefono_link')); ?>"><?php echo esc_html(fdl_opt('telefono')); ?></a><br>
                <a href="mailto:<?php echo esc_attr(fdl_opt('email')); ?>"><?php echo esc_html(fdl_opt('email')); ?></a>
            </address>
            <p class="footer__vat"><?php printf(esc_html__('P. IVA %s', 'fioridiluce'), esc_html(fdl_opt('piva'))); ?></p>
        </div>

        <div class="footer__col">
            <h2 class="footer__title"><?php esc_html_e('Documenti', 'fioridiluce'); ?></h2>
            <ul class="footer__links">
                <?php
                $documenti = [
                    __('Privacy policy', 'fioridiluce') => fdl_legal_url('privacy'),
                    __('Cookie policy', 'fioridiluce') => fdl_legal_url('cookie'),
                    __('Termini e condizioni', 'fioridiluce') => fdl_page_url('termini-e-condizioni'),
                    __('Accessibilità', 'fioridiluce') => fdl_page_url('accessibilita'),
                    __('Sostienici', 'fioridiluce') => fdl_page_url('sostienici'),
                ];
                foreach ($documenti as $label => $url) :
                    ?>
                    <li><a href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a></li>
                <?php endforeach; ?>
            </ul>
            <button class="footer__cookiebtn" type="button" data-cookie-settings><?php esc_html_e('Preferenze cookie', 'fioridiluce'); ?></button>
            <?php echo fdl_counter_markup(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </div>
    </div>

    <div class="container footer__bottom">
        <p>© <?php echo esc_html(gmdate('Y')); ?> <?php echo esc_html(wp_parse_url(home_url(), PHP_URL_HOST)); ?> — <?php esc_html_e('Tutti i diritti riservati.', 'fioridiluce'); ?></p>
        <p class="footer__disclaimer"><?php esc_html_e('Le informazioni pubblicate hanno finalità informativa e non sostituiscono il parere di un medico.', 'fioridiluce'); ?></p>
        <div class="footer__credit">
            <p><?php echo esc_html(fdl_credito()); ?></p>
            <p><?php printf(
                /* translators: %s: licenza del tema */
                esc_html__('Tema distribuito con licenza %s. Testi, fotografie e marchi restano dei rispettivi titolari.', 'fioridiluce'),
                '<a href="https://www.gnu.org/licenses/gpl-2.0.html" target="_blank" rel="noopener noreferrer license">GNU GPL v2 o successiva</a>'
            ); ?></p>
        </div>
    </div>
</footer>

<div class="cookie-banner" id="cookie-banner" role="dialog" aria-labelledby="cookie-title" aria-describedby="cookie-desc">
    <button class="cookie-banner__close" type="button" data-close-banner aria-label="<?php esc_attr_e('Chiudi e accetta solo i cookie necessari', 'fioridiluce'); ?>">×</button>
    <div class="cookie-banner__inner">
        <div>
            <h2 id="cookie-title"><?php esc_html_e('Cookie e privacy', 'fioridiluce'); ?></h2>
            <p id="cookie-desc">
                <?php if (fdl_opt('ga4_id')) : ?>
                    <?php printf(
                        /* translators: 1: cookie policy, 2: privacy policy */
                        esc_html__('Questo sito usa cookie tecnici necessari, un contatore di visite anonimo e, solo con il tuo consenso, statistiche di visita con Google Analytics. Nessuna profilazione pubblicitaria. Puoi accettare, rifiutare o scegliere le preferenze. %1$s · %2$s.', 'fioridiluce'),
                        '<a href="' . esc_url(fdl_legal_url('cookie')) . '">' . esc_html__('Cookie policy', 'fioridiluce') . '</a>',
                        '<a href="' . esc_url(fdl_legal_url('privacy')) . '">' . esc_html__('Privacy policy', 'fioridiluce') . '</a>'
                    ); ?>
                <?php else : ?>
                    <?php printf(
                        /* translators: 1: cookie policy, 2: privacy policy */
                        esc_html__('Questo sito usa solo cookie tecnici necessari e un contatore di visite anonimo. Nessun cookie di profilazione. Puoi accettare, rifiutare o scegliere le preferenze. %1$s · %2$s.', 'fioridiluce'),
                        '<a href="' . esc_url(fdl_legal_url('cookie')) . '">' . esc_html__('Cookie policy', 'fioridiluce') . '</a>',
                        '<a href="' . esc_url(fdl_legal_url('privacy')) . '">' . esc_html__('Privacy policy', 'fioridiluce') . '</a>'
                    ); ?>
                <?php endif; ?>
            </p>
        </div>
        <div class="cookie-banner__actions">
            <button class="btn btn--ghost btn--sm" type="button" data-prefs><?php esc_html_e('Preferenze', 'fioridiluce'); ?></button>
            <button class="btn btn--ghost btn--sm" type="button" data-reject><?php esc_html_e('Rifiuta', 'fioridiluce'); ?></button>
            <button class="btn btn--primary btn--sm" type="button" data-accept><?php esc_html_e('Accetta tutti', 'fioridiluce'); ?></button>
        </div>
        <div class="cookie-banner__prefs cookie-banner__panel" tabindex="-1">
            <div class="pref-row">
                <div class="pref-row__text">
                    <strong><?php esc_html_e('Cookie tecnici', 'fioridiluce'); ?></strong>
                    <span><?php esc_html_e('Sempre attivi: indispensabili al funzionamento del sito e alla memorizzazione delle tue scelte.', 'fioridiluce'); ?></span>
                </div>
                <label class="switch"><input type="checkbox" checked disabled aria-label="<?php esc_attr_e('Cookie tecnici, sempre attivi', 'fioridiluce'); ?>"><span></span></label>
            </div>
            <div class="pref-row">
                <div class="pref-row__text">
                    <?php if (fdl_opt('ga4_id')) : ?>
                        <strong><?php esc_html_e('Statistiche di visita', 'fioridiluce'); ?></strong>
                        <span><?php esc_html_e('Google Analytics, solo se acconsenti. Nessun uso pubblicitario.', 'fioridiluce'); ?></span>
                    <?php else : ?>
                        <strong><?php esc_html_e('Statistiche anonime', 'fioridiluce'); ?></strong>
                        <span><?php esc_html_e('Solo conteggi aggregati di visita, senza identificativi e senza cookie.', 'fioridiluce'); ?></span>
                    <?php endif; ?>
                </div>
                <label class="switch"><input type="checkbox" name="analytics" aria-label="<?php esc_attr_e('Statistiche di visita', 'fioridiluce'); ?>"><span></span></label>
            </div>
            <p class="field__hint prefs-note"><?php esc_html_e('Le tue preferenze restano salvate solo sul tuo dispositivo.', 'fioridiluce'); ?></p>
            <button class="btn btn--primary btn--sm prefs-save" type="button" data-save><?php esc_html_e('Salva preferenze', 'fioridiluce'); ?></button>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
