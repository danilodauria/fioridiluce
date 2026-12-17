<?php
/**
 * Scheda di un singolo evento, nello stile del tema.
 *
 * Sovrascrive il template di The Events Calendar: se il plugin non è attivo
 * questo file non viene mai caricato.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

get_header();

while (have_posts()) :
    the_post();

    $id = get_the_ID();
    $inizio = function_exists('tribe_get_start_date') ? tribe_get_start_date($id, false, 'Y-m-d H:i:s') : '';
    $fine = function_exists('tribe_get_end_date') ? tribe_get_end_date($id, false, 'Y-m-d H:i:s') : '';
    $tutto_il_giorno = function_exists('tribe_event_is_all_day') && tribe_event_is_all_day($id);
    $luogo = function_exists('tribe_get_venue') ? (string) tribe_get_venue($id) : '';
    $indirizzo = function_exists('tribe_get_address') ? (string) tribe_get_address($id) : '';
    $citta = function_exists('tribe_get_city') ? (string) tribe_get_city($id) : '';
    $costo = function_exists('tribe_get_cost') ? wp_strip_all_tags(tribe_get_cost($id, true)) : '';
    $concluso = $inizio && substr($inizio, 0, 10) < current_time('Y-m-d');
    $poster = fdl_event_immagine($id);
    $slug_ev = (string) get_post_field('post_name', $id);
    $prenota = add_query_arg('evento', $slug_ev, fdl_page_url('prenota'));
    $ev_cal = fdl_evento_da_slug($slug_ev);
    if (!$ev_cal) {
        $ev_cal = [
            'slug' => $slug_ev,
            'titolo' => get_the_title($id),
            'inizio' => $inizio,
            'fine' => $fine,
            'tutto_il_giorno' => $tutto_il_giorno,
            'luogo' => $luogo,
            'indirizzo' => $indirizzo,
            'citta' => $citta,
            'descrizione' => '',
            'estratto' => '',
            'url' => get_permalink($id),
        ];
    }
    $cal_links = ($inizio && function_exists('fdl_calendario_links')) ? fdl_calendario_links($ev_cal) : [];
    $posti = fdl_posti_evento($slug_ev);
    $mese = fdl_mesi();
    $ts = $inizio ? strtotime($inizio) : 0;
    $data_estesa = $ts ? gmdate('j', $ts) . ' ' . $mese[(int) gmdate('n', $ts)] . ' ' . gmdate('Y', $ts) : '';
    $orario = '';
    if ($ts && !$tutto_il_giorno) {
        $orario = gmdate('H:i', $ts);
        if ($fine) {
            $orario .= ' – ' . gmdate('H:i', strtotime($fine));
        }
    } elseif ($tutto_il_giorno) {
        $orario = __('Tutto il giorno', 'fioridiluce');
    }
    ?>
    <section class="page-hero">
        <div class="container">
            <nav class="breadcrumb" aria-label="<?php esc_attr_e('Percorso di navigazione', 'fioridiluce'); ?>">
                <ol>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Home', 'fioridiluce'); ?></a></li>
                    <li><a href="<?php echo esc_url(fdl_page_url('eventi')); ?>"><?php esc_html_e('Eventi', 'fioridiluce'); ?></a></li>
                    <li aria-current="page"><?php the_title(); ?></li>
                </ol>
            </nav>
            <?php if ($concluso) : ?>
                <p class="eyebrow"><?php esc_html_e('Evento concluso', 'fioridiluce'); ?></p>
            <?php else : ?>
                <p class="eyebrow"><?php esc_html_e('Prossimo appuntamento', 'fioridiluce'); ?></p>
            <?php endif; ?>
            <h1><?php the_title(); ?></h1>
            <p class="event-single__meta">
                <?php if ($data_estesa) : ?>
                    <span><?php echo fdl_icon('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html($data_estesa); ?><?php echo $orario ? ' · ' . esc_html($orario) : ''; ?></span>
                <?php endif; ?>
                <?php if ($luogo) : ?>
                    <span><?php echo fdl_icon('pin'); // phpcs:ignore WordPress.Security.EscapeOutput ?> <?php echo esc_html($luogo); ?></span>
                <?php endif; ?>
                <?php if ($costo) : ?>
                    <span><?php echo esc_html($costo); ?></span>
                <?php endif; ?>
            </p>
        </div>
    </section>

    <section class="section">
        <div class="container split">
            <div class="entry-content">
                <?php if (!empty($poster['thumb'])) : ?>
                    <figure class="event-poster">
                        <?php
                        $poster_alt = $poster['alt'] ?: get_the_title($id);
                        $poster_tag = $poster['allegato']
                            ? wp_get_attachment_image($poster['allegato'], 'large', false, [
                                'class' => 'event-poster__img',
                                'alt' => $poster_alt,
                                'loading' => 'eager',
                                'decoding' => 'async',
                            ])
                            : '';
                        if (!$poster_tag) {
                            // Immagine esterna o allegato cancellato: si mostra
                            // l'indirizzo così com'è nel testo dell'evento.
                            $poster_tag = sprintf(
                                '<img class="event-poster__img" src="%s" alt="%s" loading="eager" decoding="async">',
                                esc_url($poster['src'] ?: $poster['thumb']),
                                esc_attr($poster_alt)
                            );
                        }
                        echo $poster_tag; // phpcs:ignore WordPress.Security.EscapeOutput
                        ?>
                    </figure>
                <?php endif; ?>
                <div class="prose">
                    <?php echo apply_filters('the_content', fdl_evento_testo($id, $poster)); // phpcs:ignore WordPress.Security.EscapeOutput ?>
                </div>

                <div class="info-card mt-2">
                    <h2><?php esc_html_e('Dove e quando', 'fioridiluce'); ?></h2>
                    <ul class="info-list">
                        <?php if ($data_estesa) : ?>
                            <li>
                                <span class="info-list__icon"><?php echo fdl_icon('calendar'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                                <span><span class="info-list__label"><?php esc_html_e('Data e orario', 'fioridiluce'); ?></span><br><?php echo esc_html($data_estesa . ($orario ? ' · ' . $orario : '')); ?></span>
                            </li>
                        <?php endif; ?>
                        <?php if ($luogo) : ?>
                            <li>
                                <span class="info-list__icon"><?php echo fdl_icon('pin'); // phpcs:ignore WordPress.Security.EscapeOutput ?></span>
                                <span>
                                    <span class="info-list__label"><?php esc_html_e('Luogo', 'fioridiluce'); ?></span><br>
                                    <?php echo esc_html($luogo); ?>
                                    <?php if ($indirizzo || $citta) : ?>
                                        <br><?php echo esc_html(trim($indirizzo . ' ' . $citta)); ?>
                                    <?php endif; ?>
                                </span>
                            </li>
                        <?php endif; ?>
                    </ul>
                    <?php if (function_exists('tribe_get_map_link') && tribe_get_map_link($id)) : ?>
                        <p class="mt-1"><a class="link-arrow" href="<?php echo esc_url(tribe_get_map_link($id)); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Apri la mappa', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
                    <?php endif; ?>
                    <?php if (!$concluso && $cal_links) : ?>
                        <div class="event-cal">
                            <a class="btn btn--ghost btn--sm" href="<?php echo esc_url($cal_links['google']); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e('Aggiungi a Google Calendar', 'fioridiluce'); ?></a>
                            <a class="btn btn--ghost btn--sm" href="<?php echo esc_url($cal_links['ics']); ?>" download><?php esc_html_e('Scarica .ics', 'fioridiluce'); ?></a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <aside class="booking-aside">
                <div class="aside-card aside-card--accent">
                    <?php if ($concluso) : ?>
                        <h2><?php esc_html_e('Evento concluso', 'fioridiluce'); ?></h2>
                        <p><?php esc_html_e('Questo incontro si è già svolto. Consulta il calendario per le prossime date.', 'fioridiluce'); ?></p>
                        <p class="mt-1"><a class="btn btn--primary btn--sm" href="<?php echo esc_url(fdl_page_url('eventi')); ?>"><?php esc_html_e('Vai al calendario', 'fioridiluce'); ?></a></p>
                    <?php else : ?>
                        <h2><?php esc_html_e('Partecipa all’evento', 'fioridiluce'); ?></h2>
                        <p><?php esc_html_e('La prenotazione è gratuita e non vincolante: ti confermiamo il posto via email con tutte le indicazioni.', 'fioridiluce'); ?></p>
                        <?php if ($posti['capienza'] > 0) : ?>
                            <p class="event-posti<?php echo $posti['liberi'] <= 0 ? ' is-full' : ''; ?>">
                                <?php
                                if ($posti['liberi'] > 0) {
                                    printf(
                                        /* translators: 1: posti rimasti, 2: posti totali */
                                        esc_html(_n('%1$d posto rimasto su %2$d', '%1$d posti rimasti su %2$d', (int) $posti['liberi'], 'fioridiluce')),
                                        (int) $posti['liberi'],
                                        (int) $posti['capienza']
                                    );
                                } else {
                                    esc_html_e('Posti esauriti: la richiesta entra in lista d’attesa.', 'fioridiluce');
                                }
                                ?>
                            </p>
                        <?php endif; ?>
                        <p class="mt-1"><a class="btn btn--primary" href="<?php echo esc_url($prenota); ?>"><?php echo ($posti['capienza'] > 0 && $posti['liberi'] <= 0) ? esc_html__('Entra in lista d’attesa', 'fioridiluce') : esc_html__('Prenota questo evento', 'fioridiluce'); ?></a></p>
                    <?php endif; ?>
                </div>

                <div class="aside-card">
                    <h2><?php esc_html_e('Serve aiuto?', 'fioridiluce'); ?></h2>
                    <p><?php printf(
                        /* translators: 1: telefono, 2: email */
                        esc_html__('Chiamaci al %1$s oppure scrivi a %2$s.', 'fioridiluce'),
                        '<a href="tel:' . esc_attr(fdl_opt('telefono_link')) . '">' . esc_html(fdl_opt('telefono')) . '</a>',
                        '<a href="mailto:' . esc_attr(fdl_opt('email')) . '">' . esc_html(fdl_opt('email')) . '</a>'
                    ); ?></p>
                    <p class="field__hint mt-1"><a class="link-arrow" href="<?php echo esc_url(fdl_page_url('eventi')); ?>"><?php esc_html_e('Tutti gli eventi', 'fioridiluce'); ?> <?php echo fdl_icon('arrow'); // phpcs:ignore WordPress.Security.EscapeOutput ?></a></p>
                </div>
            </aside>
        </div>
    </section>
    <?php
endwhile;

get_footer();
