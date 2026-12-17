<?php
/**
 * Prenotazioni e richieste di contatto.
 *
 * Ogni richiesta diventa una voce privata nel pannello (Prenotazioni) e viene
 * inviata per email. Non vengono salvati indirizzi IP.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Tipo di contenuto delle prenotazioni.
 */
function fdl_register_booking_cpt()
{
    register_post_type('fdl_prenotazione', [
        'labels' => [
            'name' => __('Prenotazioni', 'fioridiluce'),
            'singular_name' => __('Prenotazione', 'fioridiluce'),
            'menu_name' => __('Prenotazioni', 'fioridiluce'),
            'all_items' => __('Tutte le prenotazioni', 'fioridiluce'),
            'edit_item' => __('Dettaglio prenotazione', 'fioridiluce'),
            'search_items' => __('Cerca prenotazioni', 'fioridiluce'),
            'not_found' => __('Nessuna prenotazione', 'fioridiluce'),
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => ['title'],
        'capability_type' => 'post',
        'capabilities' => ['create_posts' => 'do_not_allow'],
        'map_meta_cap' => true,
        'exclude_from_search' => true,
        'publicly_queryable' => false,
        'show_in_rest' => false,
    ]);
}
add_action('init', 'fdl_register_booking_cpt');

/**
 * Codice di riferimento leggibile.
 */
function fdl_rif()
{
    return 'FDL-' . strtoupper(substr(base_convert((string) time(), 10, 36), -6)) . '-' . strtoupper(bin2hex(random_bytes(2)));
}

/**
 * Gestione dell'invio (funziona anche per i visitatori non registrati).
 */
function fdl_handle_booking()
{
    if (!isset($_POST['fdl_form'])) {
        return;
    }

    $referer = wp_get_referer() ?: fdl_page_url('prenota');

    if (!isset($_POST['fdl_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['fdl_nonce'])), 'fdl_prenota')) {
        wp_safe_redirect(add_query_arg('errore', 'sicurezza', $referer));
        exit;
    }

    // Honeypot: se compilato, fingiamo successo e non salviamo nulla.
    if (!empty($_POST['website'])) {
        wp_safe_redirect(add_query_arg('prenotato', 'ok', $referer));
        exit;
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'x';
    $rate_key = 'fdl_rate_' . md5($ip . gmdate('Ymd'));
    $richieste = (int) get_transient($rate_key);
    if ($richieste >= 10) {
        wp_safe_redirect(add_query_arg('errore', 'limite', $referer));
        exit;
    }
    set_transient($rate_key, $richieste + 1, 10 * MINUTE_IN_SECONDS);

    $nome = isset($_POST['nome']) ? sanitize_text_field(wp_unslash($_POST['nome'])) : '';
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $telefono = isset($_POST['telefono']) ? sanitize_text_field(wp_unslash($_POST['telefono'])) : '';
    $tipo = isset($_POST['tipo']) ? sanitize_key(wp_unslash($_POST['tipo'])) : 'consulenza';
    $evento = isset($_POST['evento']) ? sanitize_text_field(wp_unslash($_POST['evento'])) : '';
    $sede = isset($_POST['sede']) ? sanitize_key(wp_unslash($_POST['sede'])) : '';
    $data = isset($_POST['data_preferita']) ? sanitize_text_field(wp_unslash($_POST['data_preferita'])) : '';
    $partecipanti = isset($_POST['partecipanti']) ? absint($_POST['partecipanti']) : 1;
    $partecipanti = max(1, min(20, $partecipanti));
    $messaggio = isset($_POST['messaggio']) ? sanitize_textarea_field(wp_unslash($_POST['messaggio'])) : '';
    $privacy = !empty($_POST['privacy']);
    $marketing = !empty($_POST['marketing']);

    if (!in_array($tipo, ['consulenza', 'evento', 'contatto'], true)) {
        $tipo = 'contatto';
    }

    $errori = [];
    if (mb_strlen($nome) < 2) {
        $errori[] = 'nome';
    }
    if (!is_email($email)) {
        $errori[] = 'email';
    }
    if (mb_strlen($messaggio) < 3) {
        $errori[] = 'messaggio';
    }
    if (!$privacy) {
        $errori[] = 'privacy';
    }
    if ('evento' === $tipo && '' === $evento) {
        $errori[] = 'evento';
    }

    if ($errori) {
        wp_safe_redirect(add_query_arg(['errore' => 'campi', 'campi' => implode(',', $errori)], $referer));
        exit;
    }

    // Posti disponibili: se l'evento ha un limite e i posti non bastano,
    // la richiesta finisce in lista d'attesa senza bloccare il modulo.
    $evento_info = ('evento' === $tipo) ? fdl_evento_da_slug($evento) : [];
    $lista_attesa = false;
    if ('evento' === $tipo && $evento_info) {
        $posti = fdl_posti_evento($evento);
        if ($posti['capienza'] > 0 && $posti['occupati'] + $partecipanti > $posti['capienza']) {
            $lista_attesa = true;
        }
    }
    $stato = $lista_attesa ? 'lista-attesa' : 'confermata';

    $rif = fdl_rif();
    $titolo = sprintf('%s — %s', $nome, ucfirst($tipo));

    $post_id = wp_insert_post([
        'post_type' => 'fdl_prenotazione',
        'post_status' => 'private',
        'post_title' => $titolo,
        'post_content' => $messaggio,
        'meta_input' => [
            '_fdl_rif' => $rif,
            '_fdl_stato' => $stato,
            '_fdl_nome' => $nome,
            '_fdl_email' => $email,
            '_fdl_telefono' => $telefono,
            '_fdl_tipo' => $tipo,
            '_fdl_evento' => $evento,
            '_fdl_sede' => $sede,
            '_fdl_data' => $data,
            '_fdl_partecipanti' => $partecipanti,
            '_fdl_marketing' => $marketing ? 1 : 0,
            '_fdl_pagina' => esc_url_raw($referer),
        ],
    ], true);

    if (is_wp_error($post_id)) {
        wp_safe_redirect(add_query_arg('errore', 'salvataggio', $referer));
        exit;
    }

    // Le richieste vanno sempre alla casella dell'associazione: se il campo
    // «Email che riceve le prenotazioni» è vuoto si usa l'email pubblica.
    $destinatario = fdl_email_associazione();
    $evento_label = $evento ?: '—';
    if ($evento_info) {
        $evento_label = $evento_info['titolo'] . ' — ' . fdl_formatta_data($evento_info['inizio'], empty($evento_info['tutto_il_giorno']));
    }
    $oggetto = sprintf(
        '[%s] Nuova richiesta — %s%s',
        get_bloginfo('name') ?: 'Fiori di Luce',
        strtoupper($tipo),
        $lista_attesa ? ' (lista d’attesa)' : ''
    );
    $corpo = sprintf(
        "Nuova richiesta dal sito\n\nRiferimento: %s\nStato: %s\nTipo: %s\nEvento: %s\nNome: %s\nEmail: %s\nTelefono: %s\nSede: %s\nData preferita: %s\nPartecipanti: %s\nMarketing: %s\n\nMessaggio:\n%s\n",
        $rif,
        $lista_attesa ? 'LISTA D\'ATTESA' : 'confermata',
        $tipo,
        $evento_label,
        $nome,
        $email,
        $telefono ?: '—',
        $sede ?: '—',
        $data ?: '—',
        $partecipanti,
        $marketing ? 'sì' : 'no',
        $messaggio
    );
    wp_mail($destinatario, $oggetto, $corpo, fdl_mail_intestazioni($email, $nome));

    // Conferma a chi ha prenotato e promemoria 24 ore prima dell'evento.
    fdl_invia_conferma_visitatore([
        'nome' => $nome,
        'email' => $email,
        'tipo' => $tipo,
        'sede' => $sede,
        'data' => $data,
        'partecipanti' => $partecipanti,
        'messaggio' => $messaggio,
    ], $rif, $evento_info ?: [], $lista_attesa);
    if (!$lista_attesa && $evento_info && 'evento' === $tipo) {
        fdl_programma_promemoria($post_id, (int) strtotime($evento_info['inizio']));
    }

    $args = ['prenotato' => $rif];
    if ($lista_attesa) {
        $args['lista'] = '1';
    }
    wp_safe_redirect(add_query_arg($args, $referer));
    exit;
}
add_action('template_redirect', 'fdl_handle_booking');

/**
 * Messaggi di errore leggibili.
 */
function fdl_booking_error_message()
{
    if (empty($_GET['errore'])) {
        return '';
    }
    switch (sanitize_key(wp_unslash($_GET['errore']))) {
        case 'campi':
            return __('Controlla i campi obbligatori e riprova.', 'fioridiluce');
        case 'limite':
            return __('Hai inviato troppe richieste. Riprova tra qualche minuto o chiamaci.', 'fioridiluce');
        case 'sicurezza':
            return __('La sessione è scaduta: ricarica la pagina e riprova.', 'fioridiluce');
        default:
            return __('Non siamo riusciti a registrare la richiesta. Scrivici per email.', 'fioridiluce');
    }
}

/**
 * Modulo di prenotazione.
 *
 * @param array $atts Attributi dello shortcode.
 */
function fdl_shortcode_prenota_form($atts)
{
    $atts = shortcode_atts(['tipo' => 'prenota'], $atts, 'fdl_prenota_form');
    $events = fdl_get_events(['quando' => 'futuri']);
    $preselezionato = isset($_GET['evento']) ? sanitize_title(wp_unslash($_GET['evento'])) : '';
    $successo = isset($_GET['prenotato']) ? sanitize_text_field(wp_unslash($_GET['prenotato'])) : '';
    $in_lista = isset($_GET['lista']) && '1' === sanitize_text_field(wp_unslash($_GET['lista']));
    $errore = fdl_booking_error_message();

    ob_start();

    if ($successo) :
        ?>
        <section class="success-card" aria-live="polite">
            <div class="success-card__icon"><?php echo fdl_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
            <h2><?php echo $in_lista ? esc_html__('Sei in lista d’attesa', 'fioridiluce') : esc_html__('Richiesta inviata', 'fioridiluce'); ?></h2>
            <p><?php
                echo $in_lista
                    ? esc_html__('I posti per questo evento sono esauriti: ti abbiamo inserito in lista d’attesa. Ti scriveremo appena si libera un posto.', 'fioridiluce')
                    : esc_html__('La tua richiesta è stata registrata. Ti risponderemo il prima possibile all’indirizzo indicato.', 'fioridiluce');
            ?></p>
            <?php if (fdl_opt('conferma_visitatore')) : ?>
                <p class="field__hint"><?php esc_html_e('Ti abbiamo inviato un’email di riepilogo: controlla anche nella posta indesiderata.', 'fioridiluce'); ?></p>
            <?php endif; ?>
            <p><?php esc_html_e('Riferimento:', 'fioridiluce'); ?> <span class="rif"><?php echo esc_html($successo); ?></span></p>
            <p><a class="btn btn--ghost" href="<?php echo esc_url(fdl_page_url('eventi')); ?>"><?php esc_html_e('Torna al calendario', 'fioridiluce'); ?></a></p>
        </section>
        <?php
        return ob_get_clean();
    endif;

    if ($errore) :
        ?>
        <p class="form-status" data-state="error" role="alert"><?php echo esc_html($errore); ?></p>
        <?php
    endif;
    ?>
    <form method="post" action="" data-lead-form>
        <?php wp_nonce_field('fdl_prenota', 'fdl_nonce'); ?>
        <input type="hidden" name="fdl_form" value="1">

        <div class="form-grid">
            <div class="field field--full">
                <label for="tipo"><?php esc_html_e('Tipo di richiesta', 'fioridiluce'); ?> <span class="req">*</span></label>
                <select id="tipo" name="tipo">
                    <option value="consulenza"><?php esc_html_e('Consulenza', 'fioridiluce'); ?></option>
                    <option value="evento" <?php selected($preselezionato !== ''); ?>><?php esc_html_e('Partecipazione a un evento', 'fioridiluce'); ?></option>
                    <option value="contatto"><?php esc_html_e('Informazioni generali', 'fioridiluce'); ?></option>
                </select>
            </div>

            <div class="field field--full" data-field-evento <?php echo $preselezionato === '' ? 'hidden' : ''; ?>>
                <label for="evento"><?php esc_html_e('Evento', 'fioridiluce'); ?> <span class="req">*</span></label>
                <select id="evento" name="evento">
                    <option value=""><?php esc_html_e('Scegli un evento…', 'fioridiluce'); ?></option>
                    <?php foreach ($events as $ev) : ?>
                        <?php
                        $posti_testo = '';
                        if (!empty($ev['capienza'])) {
                            $posti_testo = ($ev['posti_liberi'] > 0)
                                ? ' — ' . sprintf(_n('%d posto', '%d posti', (int) $ev['posti_liberi'], 'fioridiluce'), (int) $ev['posti_liberi'])
                                : ' — ' . __('posti esauriti (lista d’attesa)', 'fioridiluce');
                        }
                        ?>
                        <option value="<?php echo esc_attr($ev['slug']); ?>" <?php selected($preselezionato, $ev['slug']); ?>>
                            <?php echo esc_html($ev['titolo'] . ' — ' . gmdate('j', strtotime($ev['inizio'])) . ' ' . fdl_mesi()[(int) gmdate('n', strtotime($ev['inizio']))] . $posti_testo); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <span class="field__hint"><?php esc_html_e('L’elenco è allineato al calendario degli eventi. Se i posti sono esauriti la richiesta entra in lista d’attesa.', 'fioridiluce'); ?></span>
                <span class="field__error" data-error="evento" aria-live="polite"></span>
            </div>

            <div class="summary" data-event-summary <?php echo $preselezionato === '' ? 'hidden' : ''; ?>></div>

            <div class="field" data-field="nome">
                <label for="nome"><?php esc_html_e('Nome e cognome', 'fioridiluce'); ?> <span class="req">*</span></label>
                <input id="nome" name="nome" type="text" autocomplete="name" required>
                <span class="field__error" data-error="nome" aria-live="polite"></span>
            </div>

            <div class="field" data-field="email">
                <label for="email"><?php esc_html_e('Email', 'fioridiluce'); ?> <span class="req">*</span></label>
                <input id="email" name="email" type="email" autocomplete="email" inputmode="email" required>
                <span class="field__error" data-error="email" aria-live="polite"></span>
            </div>

            <div class="field">
                <label for="telefono"><?php esc_html_e('Telefono', 'fioridiluce'); ?></label>
                <input id="telefono" name="telefono" type="tel" autocomplete="tel" inputmode="tel">
                <span class="field__hint"><?php esc_html_e('Facoltativo, utile per urgenze.', 'fioridiluce'); ?></span>
            </div>

            <div class="field">
                <label for="sede"><?php esc_html_e('Sede preferita', 'fioridiluce'); ?></label>
                <select id="sede" name="sede">
                    <option value=""><?php esc_html_e('Indifferente', 'fioridiluce'); ?></option>
                    <?php foreach (fdl_sedi() as $sede_item) : ?>
                        <option value="<?php echo esc_attr($sede_item['sede']); ?>"><?php echo esc_html($sede_item['citta']); ?></option>
                    <?php endforeach; ?>
                    <option value="online">Online</option>
                </select>
            </div>

            <div class="field">
                <label for="data_preferita"><?php esc_html_e('Data preferita', 'fioridiluce'); ?></label>
                <input id="data_preferita" name="data_preferita" type="date" min="<?php echo esc_attr(current_time('Y-m-d')); ?>">
                <span class="field__hint"><?php esc_html_e('Ti proponiamo la prima disponibilità.', 'fioridiluce'); ?></span>
            </div>

            <div class="field">
                <label for="partecipanti"><?php esc_html_e('Numero di partecipanti', 'fioridiluce'); ?></label>
                <input id="partecipanti" name="partecipanti" type="number" min="1" max="20" value="1" inputmode="numeric">
            </div>

            <div class="field field--full" data-field="messaggio">
                <label for="messaggio"><?php esc_html_e('Messaggio', 'fioridiluce'); ?> <span class="req">*</span></label>
                <textarea id="messaggio" name="messaggio" required placeholder="<?php esc_attr_e('Raccontaci brevemente di cosa hai bisogno…', 'fioridiluce'); ?>"></textarea>
                <span class="field__error" data-error="messaggio" aria-live="polite"></span>
            </div>

            <div class="field field--full" data-field="privacy">
                <label class="check">
                    <input type="checkbox" name="privacy" required>
                    <span><?php printf(
                        /* translators: %s: link all'informativa privacy */
                        esc_html__('Ho letto e accetto l’%s.', 'fioridiluce'),
                        '<a href="' . esc_url(fdl_legal_url('privacy')) . '">' . esc_html__('informativa privacy', 'fioridiluce') . '</a>'
                    ); ?> <span class="req">*</span></span>
                </label>
                <span class="field__error" data-error="privacy" aria-live="polite"></span>
            </div>

            <div class="field field--full">
                <label class="check">
                    <input type="checkbox" name="marketing">
                    <span><?php esc_html_e('Desidero ricevere aggiornamenti su eventi e iniziative (facoltativo).', 'fioridiluce'); ?></span>
                </label>
            </div>

            <div class="visually-hidden" aria-hidden="true">
                <label for="website"><?php esc_html_e('Non compilare', 'fioridiluce'); ?></label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
        </div>

        <div class="form-actions">
            <button class="btn btn--primary btn--lg" type="submit"><?php esc_html_e('Invia la richiesta', 'fioridiluce'); ?></button>
            <span class="field__hint"><?php printf(
                /* translators: %s: indirizzo email dell'associazione */
                esc_html__('Rispondiamo entro 2 giorni lavorativi. La richiesta arriva a %s.', 'fioridiluce'),
                '<a href="mailto:' . esc_attr(fdl_opt('email_prenotazioni')) . '">' . esc_html(fdl_opt('email_prenotazioni')) . '</a>'
            ); ?></span>
        </div>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('fdl_prenota_form', 'fdl_shortcode_prenota_form');

/**
 * Modulo di contatto.
 */
function fdl_shortcode_contatti_form()
{
    ob_start();
    $successo = isset($_GET['prenotato']) ? sanitize_text_field(wp_unslash($_GET['prenotato'])) : '';
    $errore = fdl_booking_error_message();

    if ($successo) :
        ?>
        <section class="success-card" aria-live="polite">
            <div class="success-card__icon"><?php echo fdl_icon('check'); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
            <h2><?php esc_html_e('Messaggio inviato', 'fioridiluce'); ?></h2>
            <p><?php esc_html_e('La tua richiesta è stata registrata. Ti risponderemo il prima possibile.', 'fioridiluce'); ?></p>
            <p><?php esc_html_e('Riferimento:', 'fioridiluce'); ?> <span class="rif"><?php echo esc_html($successo); ?></span></p>
        </section>
        <?php
        return ob_get_clean();
    endif;

    if ($errore) {
        printf('<p class="form-status" data-state="error" role="alert">%s</p>', esc_html($errore));
    }
    ?>
    <form method="post" action="" data-lead-form>
        <?php wp_nonce_field('fdl_prenota', 'fdl_nonce'); ?>
        <input type="hidden" name="fdl_form" value="1">
        <input type="hidden" name="tipo" value="contatto">
        <div class="form-grid">
            <div class="field" data-field="nome">
                <label for="nome"><?php esc_html_e('Nome e cognome', 'fioridiluce'); ?> <span class="req">*</span></label>
                <input id="nome" name="nome" type="text" autocomplete="name" required>
                <span class="field__error" data-error="nome" aria-live="polite"></span>
            </div>
            <div class="field" data-field="email">
                <label for="email"><?php esc_html_e('Email', 'fioridiluce'); ?> <span class="req">*</span></label>
                <input id="email" name="email" type="email" autocomplete="email" inputmode="email" required>
                <span class="field__error" data-error="email" aria-live="polite"></span>
            </div>
            <div class="field">
                <label for="telefono"><?php esc_html_e('Telefono', 'fioridiluce'); ?></label>
                <input id="telefono" name="telefono" type="tel" autocomplete="tel" inputmode="tel">
            </div>
            <div class="field">
                <label for="sede"><?php esc_html_e('Sede di riferimento', 'fioridiluce'); ?></label>
                <select id="sede" name="sede">
                    <option value=""><?php esc_html_e('Indifferente', 'fioridiluce'); ?></option>
                    <?php foreach (fdl_sedi() as $sede_item) : ?>
                        <option value="<?php echo esc_attr($sede_item['sede']); ?>"><?php echo esc_html($sede_item['citta']); ?></option>
                    <?php endforeach; ?>
                    <option value="online">Online</option>
                </select>
            </div>
            <div class="field field--full" data-field="messaggio">
                <label for="messaggio"><?php esc_html_e('Messaggio', 'fioridiluce'); ?> <span class="req">*</span></label>
                <textarea id="messaggio" name="messaggio" required placeholder="<?php esc_attr_e('Come possiamo aiutarti?', 'fioridiluce'); ?>"></textarea>
                <span class="field__error" data-error="messaggio" aria-live="polite"></span>
            </div>
            <div class="field field--full" data-field="privacy">
                <label class="check">
                    <input type="checkbox" name="privacy" required>
                    <span><?php printf(
                        esc_html__('Ho letto e accetto l’%s.', 'fioridiluce'),
                        '<a href="' . esc_url(fdl_legal_url('privacy')) . '">' . esc_html__('informativa privacy', 'fioridiluce') . '</a>'
                    ); ?> <span class="req">*</span></span>
                </label>
                <span class="field__error" data-error="privacy" aria-live="polite"></span>
            </div>
            <div class="field field--full">
                <label class="check">
                    <input type="checkbox" name="marketing">
                    <span><?php esc_html_e('Desidero ricevere aggiornamenti su eventi e iniziative (facoltativo).', 'fioridiluce'); ?></span>
                </label>
            </div>
            <div class="visually-hidden" aria-hidden="true">
                <label for="website"><?php esc_html_e('Non compilare', 'fioridiluce'); ?></label>
                <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
            </div>
        </div>
        <div class="form-actions">
            <button class="btn btn--primary btn--lg" type="submit"><?php esc_html_e('Invia il messaggio', 'fioridiluce'); ?></button>
            <span class="field__hint"><?php printf(
                /* translators: %s: indirizzo email dell'associazione */
                esc_html__('Il messaggio arriva a %s.', 'fioridiluce'),
                '<a href="mailto:' . esc_attr(fdl_opt('email_prenotazioni')) . '">' . esc_html(fdl_opt('email_prenotazioni')) . '</a>'
            ); ?></span>
        </div>
    </form>
    <?php
    return ob_get_clean();
}
add_shortcode('fdl_contatti_form', 'fdl_shortcode_contatti_form');

/**
 * Colonne del pannello prenotazioni.
 */
function fdl_booking_columns($columns)
{
    return [
        'cb' => $columns['cb'],
        'title' => __('Richiedente', 'fioridiluce'),
        'fdl_tipo' => __('Tipo', 'fioridiluce'),
        'fdl_stato' => __('Stato', 'fioridiluce'),
        'fdl_email' => __('Email', 'fioridiluce'),
        'fdl_telefono' => __('Telefono', 'fioridiluce'),
        'fdl_evento' => __('Evento', 'fioridiluce'),
        'date' => __('Ricevuta il', 'fioridiluce'),
    ];
}
add_filter('manage_fdl_prenotazione_posts_columns', 'fdl_booking_columns');

/**
 * Contenuto delle colonne.
 */
function fdl_booking_column_content($column, $post_id)
{
    $map = [
        'fdl_tipo' => '_fdl_tipo',
        'fdl_stato' => '_fdl_stato',
        'fdl_email' => '_fdl_email',
        'fdl_telefono' => '_fdl_telefono',
        'fdl_evento' => '_fdl_evento',
    ];
    if (isset($map[$column])) {
        $value = (string) get_post_meta($post_id, $map[$column], true);
        if ('fdl_stato' === $column) {
            $etichette = [
                'confermata' => __('Confermata', 'fioridiluce'),
                'lista-attesa' => __('Lista d’attesa', 'fioridiluce'),
                'annullata' => __('Annullata', 'fioridiluce'),
            ];
            $value = $etichette[$value] ?? ($value ?: 'confermata');
        }
        echo $value ? esc_html($value) : '—';
    }
}
add_action('manage_fdl_prenotazione_posts_custom_column', 'fdl_booking_column_content', 10, 2);

/**
 * Dettaglio in sola lettura.
 */
function fdl_booking_metabox()
{
    add_meta_box('fdl_dettaglio', __('Dettaglio richiesta', 'fioridiluce'), function ($post) {
        $campi = [
            'Riferimento' => '_fdl_rif',
            'Stato' => '_fdl_stato',
            'Nome' => '_fdl_nome',
            'Email' => '_fdl_email',
            'Telefono' => '_fdl_telefono',
            'Tipo' => '_fdl_tipo',
            'Evento' => '_fdl_evento',
            'Sede' => '_fdl_sede',
            'Data preferita' => '_fdl_data',
            'Partecipanti' => '_fdl_partecipanti',
            'Consenso marketing' => '_fdl_marketing',
            'Pagina di origine' => '_fdl_pagina',
        ];
        echo '<table class="widefat striped"><tbody>';
        foreach ($campi as $label => $key) {
            $value = get_post_meta($post->ID, $key, true);
            if ('' === $value || null === $value) {
                $value = '—';
            }
            printf('<tr><th style="width:180px">%s</th><td>%s</td></tr>', esc_html($label), esc_html((string) $value));
        }
        echo '</tbody></table>';
        printf('<h3>%s</h3><p>%s</p>', esc_html__('Messaggio', 'fioridiluce'), nl2br(esc_html($post->post_content)));
        printf(
            '<p><a class="button" href="mailto:%1$s?subject=%2$s">%3$s</a></p>',
            esc_attr(get_post_meta($post->ID, '_fdl_email', true)),
            esc_attr(rawurlencode('Re: la tua richiesta a Fiori di Luce')),
            esc_html__('Rispondi per email', 'fioridiluce')
        );
    }, 'fdl_prenotazione', 'normal', 'high');
}
add_action('add_meta_boxes', 'fdl_booking_metabox');

/**
 * Collegamento all'esportazione nell'elenco prenotazioni.
 */
function fdl_booking_views($views)
{
    $views['fdl_export_csv'] = '<a href="' . esc_url(admin_url('edit.php?post_type=fdl_prenotazione&page=fdl-prenotazioni-csv')) . '">' . esc_html__('Esporta CSV', 'fioridiluce') . '</a>';
    return $views;
}
add_filter('views_edit_fdl_prenotazione', 'fdl_booking_views');

/**
 * Pagina di esportazione: filtro per evento e download del CSV.
 */
function fdl_booking_csv_page()
{
    if (!current_user_can('manage_options')) {
        return;
    }

    $eventi = [];
    $ids = get_posts([
        'post_type' => 'fdl_prenotazione',
        'post_status' => ['private', 'publish', 'draft', 'pending'],
        'posts_per_page' => -1,
        'fields' => 'ids',
    ]);
    foreach ($ids as $id) {
        $slug = (string) get_post_meta($id, '_fdl_evento', true);
        if ('' !== $slug) {
            $eventi[$slug] = $slug;
        }
    }
    ksort($eventi);
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Esporta le prenotazioni', 'fioridiluce'); ?></h1>
        <p><?php esc_html_e('Il file CSV (apribile con Excel, LibreOffice o Fogli Google) contiene tutte le richieste, oppure solo quelle di un evento.', 'fioridiluce'); ?></p>
        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="fdl_prenotazioni_csv">
            <?php wp_nonce_field('fdl_prenotazioni_csv'); ?>
            <table class="form-table" role="presentation">
                <tr>
                    <th scope="row"><label for="fdl_csv_evento"><?php esc_html_e('Evento', 'fioridiluce'); ?></label></th>
                    <td>
                        <select id="fdl_csv_evento" name="evento">
                            <option value=""><?php esc_html_e('Tutte le richieste', 'fioridiluce'); ?></option>
                            <?php foreach ($eventi as $slug) : ?>
                                <option value="<?php echo esc_attr($slug); ?>"><?php echo esc_html($slug); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th scope="row"><label for="fdl_csv_stato"><?php esc_html_e('Stato', 'fioridiluce'); ?></label></th>
                    <td>
                        <select id="fdl_csv_stato" name="stato">
                            <option value=""><?php esc_html_e('Tutti gli stati', 'fioridiluce'); ?></option>
                            <option value="confermata"><?php esc_html_e('Confermate', 'fioridiluce'); ?></option>
                            <option value="lista-attesa"><?php esc_html_e('Lista d’attesa', 'fioridiluce'); ?></option>
                            <option value="annullata"><?php esc_html_e('Annullate', 'fioridiluce'); ?></option>
                        </select>
                    </td>
                </tr>
            </table>
            <?php submit_button(__('Scarica il CSV', 'fioridiluce')); ?>
        </form>
    </div>
    <?php
}
add_action('admin_menu', function () {
    add_submenu_page(
        'edit.php?post_type=fdl_prenotazione',
        __('Esporta CSV', 'fioridiluce'),
        __('Esporta CSV', 'fioridiluce'),
        'manage_options',
        'fdl-prenotazioni-csv',
        'fdl_booking_csv_page'
    );
});

/**
 * Download del CSV delle prenotazioni (con filtro evento e stato).
 */
function fdl_booking_export_csv()
{
    if (!current_user_can('manage_options')) {
        wp_die(esc_html__('Permessi insufficienti.', 'fioridiluce'));
    }
    check_admin_referer('fdl_prenotazioni_csv');

    $evento = isset($_POST['evento']) ? sanitize_title(wp_unslash($_POST['evento'])) : '';
    $stato_filtro = isset($_POST['stato']) ? sanitize_key(wp_unslash($_POST['stato'])) : '';

    $args = [
        'post_type' => 'fdl_prenotazione',
        'post_status' => ['private', 'publish', 'draft', 'pending'],
        'posts_per_page' => -1,
        'orderby' => 'date',
        'order' => 'DESC',
    ];
    if ('' !== $evento) {
        $args['meta_query'] = [['key' => '_fdl_evento', 'value' => $evento]];
    }
    $posts = get_posts($args);

    $etichette_stato = [
        'confermata' => __('Confermata', 'fioridiluce'),
        'lista-attesa' => __('Lista d’attesa', 'fioridiluce'),
        'annullata' => __('Annullata', 'fioridiluce'),
    ];

    nocache_headers();
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="prenotazioni-' . ($evento ?: 'tutte') . '-' . gmdate('Ymd') . '.csv"');
    $out = fopen('php://output', 'w');
    fwrite($out, "\xEF\xBB\xBF");
    fputcsv($out, [
        'Riferimento', 'Data richiesta', 'Stato', 'Tipo', 'Evento', 'Nome', 'Email', 'Telefono',
        'Sede', 'Data preferita', 'Partecipanti', 'Consenso marketing', 'Messaggio', 'Pagina di origine',
    ]);

    foreach ($posts as $post) {
        $stato = (string) get_post_meta($post->ID, '_fdl_stato', true);
        $stato = $stato ?: 'confermata';
        if ('' !== $stato_filtro && $stato !== $stato_filtro) {
            continue;
        }
        fputcsv($out, [
            (string) get_post_meta($post->ID, '_fdl_rif', true),
            get_the_date('Y-m-d H:i', $post),
            $etichette_stato[$stato] ?? $stato,
            (string) get_post_meta($post->ID, '_fdl_tipo', true),
            (string) get_post_meta($post->ID, '_fdl_evento', true),
            (string) get_post_meta($post->ID, '_fdl_nome', true),
            (string) get_post_meta($post->ID, '_fdl_email', true),
            (string) get_post_meta($post->ID, '_fdl_telefono', true),
            (string) get_post_meta($post->ID, '_fdl_sede', true),
            (string) get_post_meta($post->ID, '_fdl_data', true),
            (string) get_post_meta($post->ID, '_fdl_partecipanti', true),
            get_post_meta($post->ID, '_fdl_marketing', true) ? __('Sì', 'fioridiluce') : __('No', 'fioridiluce'),
            wp_strip_all_tags($post->post_content),
            (string) get_post_meta($post->ID, '_fdl_pagina', true),
        ]);
    }
    fclose($out);
    exit;
}
add_action('admin_post_fdl_prenotazioni_csv', 'fdl_booking_export_csv');
