<?php
/**
 * Eventi: lettura da The Events Calendar, calendario, shortcode e dati strutturati.
 *
 * Se The Events Calendar non è attivo, il tema continua a funzionare e mostra
 * un messaggio con i contatti (nessun errore fatale).
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Restituisce gli eventi normalizzati.
 *
 * @param array $args {
 *     @type string $quando  'tutti' | 'futuri' | 'passati'
 *     @type int    $limite  Numero massimo di eventi (0 = tutti).
 * }
 * @return array
 */
function fdl_get_events($args = [])
{
    $args = wp_parse_args($args, ['quando' => 'tutti', 'limite' => 0]);

    // La stessa richiesta viene fatta più volte nella stessa pagina (home,
    // elenco, dati strutturati): si legge una volta sola.
    static $cache = [];
    $chiave = $args['quando'] . ':' . (int) $args['limite'];
    if (isset($cache[$chiave])) {
        return $cache[$chiave];
    }

    if (post_type_exists('tribe_events')) {
        $query = [
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'start_date' => '2016-01-01 00:00:00',
            'end_date' => gmdate('Y-m-d', strtotime('+5 years')) . ' 23:59:59',
            'eventDisplay' => 'custom',
        ];
        $posts = function_exists('tribe_get_events') ? tribe_get_events($query) : get_posts([
            'post_type' => 'tribe_events',
            'posts_per_page' => -1,
            'post_status' => 'publish',
        ]);
    } else {
        $posts = [];
    }

    $oggi = current_time('Y-m-d');
    $out = [];

    foreach ($posts as $post) {
        $id = $post->ID;

        // The Events Calendar 6.x può usare le tabelle dedicate: si leggono
        // le date con le sue API, che funzionano in entrambe le configurazioni.
        $start = function_exists('tribe_get_start_date')
            ? (string) tribe_get_start_date($id, false, 'Y-m-d H:i:s')
            : (string) get_post_meta($id, '_EventStartDate', true);
        if (!$start) {
            continue;
        }
        $end = (function_exists('tribe_get_end_date')
            ? (string) tribe_get_end_date($id, false, 'Y-m-d H:i:s')
            : (string) get_post_meta($id, '_EventEndDate', true)) ?: $start;
        $data = substr($start, 0, 10);

        $quando = 'futuri';
        if ($data < $oggi) {
            $quando = 'passati';
        }

        if ('futuri' === $args['quando'] && 'futuri' !== $quando) {
            continue;
        }
        if ('passati' === $args['quando'] && 'passati' !== $quando) {
            continue;
        }

        $venue = function_exists('tribe_get_venue') ? (string) tribe_get_venue($id) : '';
        $address = function_exists('tribe_get_address') ? (string) tribe_get_address($id) : '';
        $city = function_exists('tribe_get_city') ? (string) tribe_get_city($id) : '';
        $descrizione = trim(wp_strip_all_tags(get_the_excerpt($id)));
        if (!$descrizione) {
            $descrizione = wp_strip_all_tags(get_post_field('post_content', $id));
        }

        $out[] = [
            'id' => $id,
            'slug' => $post->post_name,
            'titolo' => get_the_title($id),
            'url' => get_permalink($id),
            'inizio' => $start,
            'fine' => $end,
            'data' => $data,
            'ora' => gmdate('H:i', strtotime($start)),
            'tutto_il_giorno' => function_exists('tribe_event_is_all_day')
                ? (bool) tribe_event_is_all_day($id)
                : (bool) get_post_meta($id, '_EventAllDay', true),
            'luogo' => $venue,
            'indirizzo' => $address,
            'citta' => $city,
            'estratto' => wp_trim_words($descrizione, 40, '…'),
            'descrizione' => wp_trim_words($descrizione, 110, '…'),
            'costo' => function_exists('tribe_get_cost') ? wp_strip_all_tags(tribe_get_cost($id, true)) : '',
            'quando' => $quando,
            'immagine' => '',
            'capienza' => 0,
            'posti_occupati' => 0,
            'posti_liberi' => -1,
            'prenota' => add_query_arg('evento', $post->post_name, fdl_page_url('prenota')),
        ];
    }

    usort($out, function ($a, $b) {
        return strcmp($a['inizio'], $b['inizio']);
    });

    if ($args['limite'] > 0) {
        $out = array_slice($out, 0, (int) $args['limite']);
    }

    // La locandina e i posti servono solo agli eventi restituiti: si leggono
    // dopo il taglio. I posti si contano solo per gli eventi che hanno un limite.
    foreach ($out as $i => $ev) {
        $out[$i]['immagine'] = fdl_event_immagine($ev['id'])['thumb'];
        $capienza = max(0, (int) get_post_meta($ev['id'], '_fdl_capienza', true));
        $out[$i]['capienza'] = $capienza;
        if ($capienza > 0) {
            $occupati = fdl_posti_occupati($ev['slug']);
            $out[$i]['posti_occupati'] = $occupati;
            $out[$i]['posti_liberi'] = max(0, $capienza - $occupati);
        }
    }

    return $cache[$chiave] = $out;
}

/**
 * Locandina di un evento, calcolata una volta sola per evento e richiesta.
 *
 * Vale l'immagine in evidenza e, in mancanza, la prima immagine del testo:
 * chi pubblica dal pannello non deve sapere quale dei due modi usa WordPress.
 *
 * @param int $id ID dell'evento.
 * @return array{allegato:int,thumb:string,src:string,alt:string,testo:bool}
 */
function fdl_event_immagine($id)
{
    static $cache = [];

    $id = (int) $id;
    if (!isset($cache[$id])) {
        $cache[$id] = fdl_trova_locandina($id);
    }

    return $cache[$id];
}

/**
 * Individua la locandina: immagine in evidenza, poi prima immagine del testo.
 *
 * @param int $id ID dell'evento.
 * @return array{allegato:int,thumb:string,src:string,alt:string,testo:bool}
 */
function fdl_trova_locandina($id)
{
    $vuota = ['allegato' => 0, 'thumb' => '', 'src' => '', 'alt' => '', 'testo' => false];

    $allegato = (int) get_post_thumbnail_id($id);
    if ($allegato) {
        $thumb = (string) wp_get_attachment_image_url($allegato, 'medium');
        if ('' === $thumb) {
            $thumb = (string) wp_get_attachment_image_url($allegato, 'full');
        }
        if ('' !== $thumb) {
            return ['allegato' => $allegato, 'thumb' => $thumb, 'src' => '', 'alt' => '', 'testo' => false];
        }
        // Immagine in evidenza dichiarata ma file assente: si guarda il testo.
    }

    $img = fdl_immagine_testo($id);
    if (!$img) {
        return $vuota;
    }

    // Senza la miniatura «medium» si mostra l'indirizzo del testo così com'è:
    // vale per le immagini esterne e per gli allegati cancellati.
    $allegato = $img['allegato'];
    $thumb = $allegato ? (string) wp_get_attachment_image_url($allegato, 'medium') : '';
    if ('' === $thumb) {
        $allegato = 0;
        $thumb = $img['src'];
    }

    return [
        'allegato' => $allegato,
        'thumb' => $thumb,
        'src' => $img['src'],
        'alt' => $img['alt'],
        'testo' => true,
    ];
}

/**
 * Prima immagine del testo dell'evento, letta una volta per richiesta.
 *
 * @param int $id ID dell'evento.
 * @return array{tag:string,pos:int,len:int,src:string,alt:string,allegato:int}|null
 */
function fdl_immagine_testo($id)
{
    static $cache = [];

    $id = (int) $id;
    if (!array_key_exists($id, $cache)) {
        $cache[$id] = fdl_prima_immagine((string) get_post_field('post_content', $id));
    }

    return $cache[$id];
}

/**
 * Prima immagine di un testo, con i dati per mostrarla e per toglierla.
 *
 * @param string $html Contenuto dell'evento.
 * @return array{tag:string,pos:int,len:int,src:string,alt:string,allegato:int}|null
 */
function fdl_prima_immagine($html)
{
    if (!preg_match('/<img\b[^>]*>/i', $html, $trovato, PREG_OFFSET_CAPTURE)) {
        return null;
    }

    $tag = $trovato[0][0];
    if (!preg_match('/\ssrc\s*=\s*([\'"])(.+?)\1/i', $tag, $src)) {
        return null;
    }

    // L'ID dell'allegato è nella classe «wp-image-123»: si evita una query.
    $allegato = preg_match('/wp-image-(\d+)/i', $tag, $classe) ? (int) $classe[1] : 0;

    // La ricerca dell'allegato ha senso solo per le immagini del sito:
    // quelle esterne non hanno un ID nei media. Il confronto ignora «www.»
    // perché il sito e i suoi contenuti possono usare l'uno o l'altro.
    if (!$allegato) {
        $host_immagine = (string) preg_replace('/^www\./i', '', (string) wp_parse_url($src[2], PHP_URL_HOST));
        $host_sito = (string) preg_replace('/^www\./i', '', (string) wp_parse_url(home_url('/'), PHP_URL_HOST));
        if ('' !== $host_immagine && 0 === strcasecmp($host_immagine, $host_sito)) {
            $allegato = (int) attachment_url_to_postid($src[2]);
        }
    }

    $alt = preg_match('/\salt\s*=\s*([\'"])(.*?)\1/is', $tag, $testo_alt)
        ? wp_strip_all_tags($testo_alt[2])
        : '';

    return [
        'tag' => $tag,
        'pos' => (int) $trovato[0][1],
        'len' => strlen($tag),
        'src' => $src[2],
        'alt' => $alt,
        'allegato' => $allegato,
    ];
}

/**
 * Testo dell'evento senza la locandina, che è già mostrata in grande.
 *
 * Toglie la prima immagine con il suo contorno: il collegamento al file, la
 * figura con la didascalia, la voce di una galleria a blocchi e i contenitori
 * che restano vuoti.
 *
 * @param int   $id     ID dell'evento.
 * @param array $poster Risultato di fdl_event_immagine().
 * @return string
 */
function fdl_evento_testo($id, $poster)
{
    $html = (string) get_post_field('post_content', $id);
    if (empty($poster['testo'])) {
        return $html;
    }

    $img = fdl_immagine_testo($id);
    $pos = $img ? strpos($html, $img['tag']) : false;
    if (!$img || false === $pos) {
        return $html;
    }

    $inizio = $pos;
    $fine = $pos + $img['len'];

    // Immagine collegata al file o alla scheda: via anche il collegamento.
    $apre = [];
    $chiude = [];
    if (preg_match('/<a\b[^>]*>\s*$/i', substr($html, 0, $inizio), $apre)
        && preg_match('/^\s*<\/a>/i', substr($html, $fine), $chiude)) {
        $inizio -= strlen($apre[0]);
        $fine += strlen($chiude[0]);
    }

    $html = substr($html, 0, $inizio) . substr($html, $fine);

    // Contenitori rimasti vuoti: collegamenti, figure (con l'eventuale
    // didascalia), voci di galleria e paragrafi. Due passaggi servono alla
    // galleria che, rimasta senza immagini, resta a sua volta vuota.
    $html = preg_replace('/<a\b[^>]*>\s*<\/a>/i', '', $html);
    for ($i = 0; $i < 2; $i++) {
        $prima = $html;
        $html = preg_replace('/<figure\b[^>]*>\s*(<figcaption\b[^>]*>.*?<\/figcaption>)?\s*<\/figure>/is', '', $html, 1);
        if ($prima === $html) {
            break;
        }
    }
    $html = preg_replace('/<li\b[^>]*>\s*<\/li>/is', '', $html);
    $html = preg_replace('/<p\b[^>]*>(\s|&nbsp;|&#160;|<br\s*\/?>)*<\/p>/i', '', $html);
    $html = preg_replace('/<!--\s*wp:image\b.*?-->\s*<!--\s*\/wp:image\s*-->/s', '', $html);

    return (string) $html;
}

/**
 * Evento dalla sua slug (con locandina e posti già calcolati).
 *
 * @param string $slug Slug dell'evento.
 * @return array|null
 */
function fdl_evento_da_slug($slug)
{
    $slug = sanitize_title((string) $slug);
    if ('' === $slug) {
        return null;
    }
    foreach (fdl_get_events(['quando' => 'tutti']) as $ev) {
        if ($ev['slug'] === $slug) {
            return $ev;
        }
    }
    return null;
}

/**
 * Posti già occupati per un evento (le prenotazioni in lista d'attesa o
 * annullate non contano). Il risultato resta in memoria per la richiesta.
 *
 * @param string $slug Slug dell'evento.
 * @return int
 */
function fdl_posti_occupati($slug)
{
    static $cache = [];
    $slug = (string) $slug;
    if (isset($cache[$slug])) {
        return $cache[$slug];
    }

    $ids = get_posts([
        'post_type' => 'fdl_prenotazione',
        'post_status' => ['private', 'publish', 'draft', 'pending'],
        'posts_per_page' => -1,
        'fields' => 'ids',
        'meta_key' => '_fdl_evento',
        'meta_value' => $slug,
    ]);

    $totale = 0;
    foreach ($ids as $id) {
        $stato = (string) get_post_meta($id, '_fdl_stato', true);
        if (in_array($stato, ['lista-attesa', 'annullata'], true)) {
            continue;
        }
        $totale += max(1, (int) get_post_meta($id, '_fdl_partecipanti', true));
    }

    return $cache[$slug] = $totale;
}

/**
 * Capienza, occupati e posti liberi di un evento.
 *
 * @param string $slug Slug dell'evento.
 * @return array{capienza:int,occupati:int,liberi:int}
 */
function fdl_posti_evento($slug)
{
    $ev = fdl_evento_da_slug($slug);
    $capienza = $ev ? (int) $ev['capienza'] : 0;
    $occupati = fdl_posti_occupati($slug);
    return [
        'capienza' => $capienza,
        'occupati' => $occupati,
        'liberi' => $capienza > 0 ? max(0, $capienza - $occupati) : -1,
    ];
}

/**
 * Limite posti nel pannello dell'evento (0 = nessun limite).
 */
function fdl_capienza_box($post)
{
    wp_nonce_field('fdl_capienza', 'fdl_capienza_nonce');
    $capienza = (int) get_post_meta($post->ID, '_fdl_capienza', true);
    printf(
        '<p><label for="fdl_capienza"><strong>%s</strong></label><br><input type="number" id="fdl_capienza" name="fdl_capienza" min="0" step="1" class="small-text" value="%d"></p>',
        esc_html__('Posti disponibili', 'fioridiluce'),
        $capienza
    );
    printf('<p class="description">%s</p>', esc_html__('Lasci 0 per nessun limite. A esaurimento, le nuove richieste vanno in lista d’attesa.', 'fioridiluce'));
}

function fdl_capienza_meta_box()
{
    add_meta_box('fdl_capienza', __('Posti disponibili', 'fioridiluce'), 'fdl_capienza_box', 'tribe_events', 'side', 'default');
}
add_action('add_meta_boxes', 'fdl_capienza_meta_box');

function fdl_salva_capienza($post_id)
{
    if (!isset($_POST['fdl_capienza_nonce']) || !wp_verify_nonce(sanitize_key(wp_unslash($_POST['fdl_capienza_nonce'])), 'fdl_capienza')) {
        return;
    }
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    $capienza = isset($_POST['fdl_capienza']) ? absint(wp_unslash($_POST['fdl_capienza'])) : 0;
    if ($capienza > 0) {
        update_post_meta($post_id, '_fdl_capienza', $capienza);
    } else {
        delete_post_meta($post_id, '_fdl_capienza');
    }
}
add_action('save_post_tribe_events', 'fdl_salva_capienza');

/**
 * Testo per un file ICS (virgole, punti e virgola, righe nuove).
 */
function fdl_ics_escape($testo)
{
    $testo = str_replace(["\r\n", "\r", "\n"], "\n", (string) $testo);
    return str_replace(['\\', ',', ';', "\n"], ['\\\\', '\\,', '\\;', '\\n'], $testo);
}

/**
 * Date per Google Calendar e per il file ICS.
 *
 * @param array $ev Evento.
 * @return array{giorno:string,orario:string,con_ora:bool}|null
 */
function fdl_date_calendario($ev)
{
    $ts = !empty($ev['inizio']) ? strtotime($ev['inizio']) : 0;
    if (!$ts) {
        return null;
    }
    $tutto_il_giorno = !empty($ev['tutto_il_giorno']);
    $ts_end = !empty($ev['fine']) ? strtotime($ev['fine']) : 0;
    if (!$ts_end || $ts_end <= $ts) {
        $ts_end = $ts + ($tutto_il_giorno ? DAY_IN_SECONDS : HOUR_IN_SECONDS);
    }

    if ($tutto_il_giorno) {
        $giorno_inizio = gmdate('Ymd', $ts);
        $giorno_fine = gmdate('Ymd', $ts_end + DAY_IN_SECONDS);
        return ['giorno' => $giorno_inizio . '/' . $giorno_fine, 'orario' => '', 'con_ora' => false];
    }

    $gmt_inizio = get_gmt_from_date($ev['inizio']);
    $gmt_fine = get_gmt_from_date(gmdate('Y-m-d H:i:s', $ts_end));
    $t_inizio = strtotime($gmt_inizio . ' UTC');
    $t_fine = strtotime($gmt_fine . ' UTC');
    if (!$t_inizio) {
        return null;
    }
    if (!$t_fine || $t_fine <= $t_inizio) {
        $t_fine = $t_inizio + HOUR_IN_SECONDS;
    }
    return [
        'giorno' => gmdate('Ymd\THis\Z', $t_inizio) . '/' . gmdate('Ymd\THis\Z', $t_fine),
        'inizio' => gmdate('Ymd\THis\Z', $t_inizio),
        'fine' => gmdate('Ymd\THis\Z', $t_fine),
        'con_ora' => true,
    ];
}

/**
 * Link «Aggiungi a Google Calendar» ed «Scarica .ics» per un evento.
 *
 * @param array $ev Evento.
 * @return array{google:string,ics:string}
 */
function fdl_calendario_links($ev)
{
    $date = fdl_date_calendario($ev);
    if (!$date) {
        return [];
    }
    $luogo = trim(implode(', ', array_filter([$ev['luogo'] ?? '', $ev['indirizzo'] ?? '', $ev['citta'] ?? ''])));
    $dettagli = trim(wp_strip_all_tags((string) ($ev['descrizione'] ?? $ev['estratto'] ?? '')) . "\n\n" . (string) ($ev['url'] ?? ''));

    $google = 'https://calendar.google.com/calendar/render?action=TEMPLATE'
        . '&text=' . rawurlencode((string) $ev['titolo'])
        . '&dates=' . rawurlencode($date['giorno'])
        . '&details=' . rawurlencode($dettagli)
        . ($luogo ? '&location=' . rawurlencode($luogo) : '');

    return [
        'google' => $google,
        'ics' => add_query_arg('fdl_ics', sanitize_title((string) $ev['slug']), $ev['url'] ?: home_url('/')),
    ];
}

/**
 * Contenuto del file ICS di un evento.
 *
 * @param array $ev Evento.
 * @return string
 */
function fdl_ics_contenuto($ev)
{
    $date = fdl_date_calendario($ev);
    if (!$date) {
        return '';
    }
    $luogo = trim(implode(', ', array_filter([$ev['luogo'] ?? '', $ev['indirizzo'] ?? '', $ev['citta'] ?? ''])));
    $descrizione = trim(wp_strip_all_tags((string) ($ev['descrizione'] ?? $ev['estratto'] ?? '')));
    $host = (string) wp_parse_url(home_url('/'), PHP_URL_HOST);

    $righe = [
        'BEGIN:VCALENDAR',
        'VERSION:2.0',
        'PRODID:-//Fiori di Luce ODV//Eventi//IT',
        'CALSCALE:GREGORIAN',
        'METHOD:PUBLISH',
        'BEGIN:VEVENT',
        'UID:fdl-' . sanitize_title((string) $ev['slug']) . '@' . $host,
        'DTSTAMP:' . gmdate('Ymd\THis\Z'),
    ];
    if ($date['con_ora']) {
        $righe[] = 'DTSTART:' . $date['inizio'];
        $righe[] = 'DTEND:' . $date['fine'];
    } else {
        [$inizio, $fine] = explode('/', $date['giorno']);
        $righe[] = 'DTSTART;VALUE=DATE:' . $inizio;
        $righe[] = 'DTEND;VALUE=DATE:' . $fine;
    }
    $righe[] = 'SUMMARY:' . fdl_ics_escape((string) $ev['titolo']);
    if ($luogo) {
        $righe[] = 'LOCATION:' . fdl_ics_escape($luogo);
    }
    if ($descrizione) {
        $righe[] = 'DESCRIPTION:' . fdl_ics_escape($descrizione);
    }
    if (!empty($ev['url'])) {
        $righe[] = 'URL:' . $ev['url'];
    }
    $righe[] = 'END:VEVENT';
    $righe[] = 'END:VCALENDAR';

    return implode("\r\n", $righe) . "\r\n";
}

/**
 * Download del file .ics tramite ?fdl_ics=<slug> sulla scheda evento.
 */
function fdl_scarica_ics()
{
    if (!isset($_GET['fdl_ics'])) {
        return;
    }
    $ev = fdl_evento_da_slug(sanitize_title(wp_unslash($_GET['fdl_ics'])));
    $ics = $ev ? fdl_ics_contenuto($ev) : '';
    if (!$ics) {
        status_header(404);
        nocache_headers();
        header('Content-Type: text/plain; charset=utf-8');
        echo 'Evento non trovato.';
        exit;
    }
    nocache_headers();
    header('Content-Type: text/calendar; charset=utf-8');
    header('Content-Disposition: attachment; filename="evento-' . sanitize_file_name($ev['slug']) . '.ics"');
    header('Content-Length: ' . strlen($ics));
    header('X-Content-Type-Options: nosniff');
    echo $ics;
    exit;
}
add_action('template_redirect', 'fdl_scarica_ics', 1);

/**
 * Giorno/mese in italiano, senza dipendenze esterne.
 */
function fdl_mesi()
{
    return [
        1 => 'gennaio', 2 => 'febbraio', 3 => 'marzo', 4 => 'aprile',
        5 => 'maggio', 6 => 'giugno', 7 => 'luglio', 8 => 'agosto',
        9 => 'settembre', 10 => 'ottobre', 11 => 'novembre', 12 => 'dicembre',
    ];
}

/**
 * Riga evento (usata in home, calendario e archivi).
 */
function fdl_event_row($ev, $mostra_prenota = true)
{
    $ts = strtotime($ev['inizio']);
    $mese = fdl_mesi();
    $mese_breve = mb_substr($mese[(int) gmdate('n', $ts)], 0, 3);
    $ora = $ev['tutto_il_giorno'] ? __('Tutto il giorno', 'fioridiluce') : sprintf(__('ore %s', 'fioridiluce'), $ev['ora']);
    $concluso = 'passati' === $ev['quando'];

    ob_start();
    ?>
    <article class="event-row reveal<?php echo $ev['immagine'] ? ' event-row--media' : ''; ?>">
        <?php if (!empty($ev['immagine'])) : ?>
            <span class="event-row__thumb" aria-hidden="true">
                <img src="<?php echo esc_url($ev['immagine']); ?>" alt="" width="64" height="84" loading="lazy" decoding="async">
            </span>
        <?php endif; ?>
        <div class="event-date">
            <span class="event-date__day"><?php echo esc_html(gmdate('j', $ts)); ?></span>
            <span class="event-date__month"><?php echo esc_html(ucfirst($mese_breve) . ' ' . gmdate('Y', $ts)); ?></span>
        </div>
        <div>
            <h3 class="event-row__title">
                <a class="event-row__link" href="<?php echo esc_url($ev['url']); ?>"><?php echo esc_html($ev['titolo']); ?></a>
            </h3>
            <p class="event-row__meta">
                <span><?php echo esc_html($ora); ?></span>
                <?php if ($ev['luogo']) : ?>
                    <span><?php echo esc_html($ev['luogo']); ?></span>
                <?php endif; ?>
                <?php if ($concluso) : ?>
                    <span class="event-row__past"><?php esc_html_e('Evento concluso', 'fioridiluce'); ?></span>
                <?php elseif (!empty($ev['capienza'])) : ?>
                    <span class="event-row__posti<?php echo ($ev['posti_liberi'] ?? 0) <= 0 ? ' is-full' : ''; ?>">
                        <?php
                        if (($ev['posti_liberi'] ?? 0) > 0) {
                            printf(
                                /* translators: %d: posti rimasti */
                                esc_html(_n('%d posto rimasto', '%d posti rimasti', (int) $ev['posti_liberi'], 'fioridiluce')),
                                (int) $ev['posti_liberi']
                            );
                        } else {
                            esc_html_e('Posti esauriti — lista d’attesa', 'fioridiluce');
                        }
                        ?>
                    </span>
                <?php endif; ?>
            </p>
        </div>
        <div class="event-row__cta">
            <?php if ($concluso) : ?>
                <a class="btn btn--ghost btn--sm" href="<?php echo esc_url($ev['url']); ?>"><?php esc_html_e('Rivedi', 'fioridiluce'); ?></a>
            <?php elseif ($mostra_prenota) : ?>
                <a class="btn btn--ghost btn--sm" href="<?php echo esc_url($ev['prenota']); ?>"><?php esc_html_e('Prenota', 'fioridiluce'); ?></a>
            <?php endif; ?>
        </div>
    </article>
    <?php
    return ob_get_clean();
}

/**
 * Endpoint REST usato dal calendario (JavaScript).
 */
function fdl_register_rest()
{
    register_rest_route('fdl/v1', '/eventi', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            $events = fdl_get_events(['quando' => 'tutti']);
            return new WP_REST_Response(['events' => $events], 200);
        },
    ]);
}
add_action('rest_api_init', 'fdl_register_rest');

/**
 * Ultimi eventi conclusi (dal più recente).
 *
 * Serve quando in calendario non ci sono date future: invece di una sezione
 * vuota si mostrano gli incontri già realizzati, così il sito non sembra
 * «spento» e i contenuti storici restano raggiungibili.
 *
 * @param int $limite Numero massimo di eventi (0 = tutti).
 * @return array
 */
function fdl_eventi_conclusi($limite = 0)
{
    $passati = fdl_get_events(['quando' => 'passati']);
    $passati = array_reverse($passati);

    if ($limite > 0) {
        $passati = array_slice($passati, 0, (int) $limite);
    }

    return $passati;
}

/**
 * [fdl_eventi numero="3"] — elenco dei prossimi eventi.
 */
function fdl_shortcode_eventi($atts)
{
    $atts = shortcode_atts(['numero' => 3, 'titolo' => ''], $atts, 'fdl_eventi');
    $events = fdl_get_events(['quando' => 'futuri', 'limite' => (int) $atts['numero']]);
    $archivio = false;

    if (!$events) {
        $events = fdl_eventi_conclusi((int) $atts['numero']);
        $archivio = (bool) $events;
    }

    ob_start();
    if ($atts['titolo']) {
        printf('<h2 class="events-main__title">%s</h2>', esc_html($atts['titolo']));
    }
    if (!$events) {
        echo '<div class="event-placeholder"><strong>' . esc_html__('Nessun evento in programma', 'fioridiluce') . '</strong><p>' . esc_html__('Presto pubblicheremo le prossime date. Nel frattempo puoi prenotare una consulenza.', 'fioridiluce') . '</p></div>';
    } else {
        if ($archivio) {
            echo '<p class="events-main__note">' . esc_html__('Le prossime date saranno pubblicate qui. Intanto puoi rivedere gli incontri già realizzati.', 'fioridiluce') . '</p>';
        }
        echo '<div class="events-list">';
        foreach ($events as $ev) {
            echo fdl_event_row($ev); // phpcs:ignore WordPress.Security.EscapeOutput
        }
        echo '</div>';
        printf(
            '<p class="mt-2"><a class="link-arrow" href="%s">%s %s</a></p>',
            esc_url(fdl_page_url('eventi')),
            esc_html__('Vedi il calendario completo', 'fioridiluce'),
            fdl_icon('arrow') // phpcs:ignore WordPress.Security.EscapeOutput
        );
    }
    return ob_get_clean();
}
add_shortcode('fdl_eventi', 'fdl_shortcode_eventi');

/**
 * [fdl_prossimo_evento] — scheda del prossimo evento (hero).
 */
function fdl_shortcode_prossimo_evento()
{
    $events = fdl_get_events(['quando' => 'futuri', 'limite' => 1]);
    if (!$events) {
        return '';
    }
    $ev = $events[0];
    $ts = strtotime($ev['inizio']);
    $mese = fdl_mesi();
    ob_start();
    ?>
    <a class="hero__next" href="<?php echo esc_url($ev['prenota']); ?>">
        <span class="hero__next-label"><?php esc_html_e('Prossimo evento', 'fioridiluce'); ?></span>
        <p class="hero__next-title"><?php echo esc_html($ev['titolo']); ?></p>
        <p class="hero__next-meta"><?php echo esc_html(gmdate('j', $ts) . ' ' . $mese[(int) gmdate('n', $ts)] . ' ' . gmdate('Y', $ts)); ?><?php echo $ev['luogo'] ? ' · ' . esc_html($ev['luogo']) : ''; ?></p>
    </a>
    <?php
    return ob_get_clean();
}
add_shortcode('fdl_prossimo_evento', 'fdl_shortcode_prossimo_evento');

/**
 * [fdl_calendario] — calendario interattivo + elenco.
 */
function fdl_shortcode_calendario()
{
    $events = fdl_get_events(['quando' => 'futuri', 'limite' => 8]);
    $archivio = false;

    if (!$events) {
        $events = fdl_eventi_conclusi(8);
        $archivio = (bool) $events;
    }

    $js = FDL_DIR . '/assets/js/eventi.js';
    wp_enqueue_script('fdl-eventi', FDL_URI . '/assets/js/eventi.js', ['fdl-app'], file_exists($js) ? filemtime($js) : FDL_VERSION, true);

    ob_start();
    ?>
    <div class="events-layout">
        <aside class="calendar-widget reveal" data-calendar aria-label="<?php esc_attr_e('Calendario degli eventi', 'fioridiluce'); ?>">
            <div class="calendar__head">
                <h2 class="calendar__month" data-cal-title aria-live="polite"><?php esc_html_e('Caricamento…', 'fioridiluce'); ?></h2>
                <div class="calendar__nav">
                    <button type="button" data-cal-prev aria-label="<?php esc_attr_e('Mese precedente', 'fioridiluce'); ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button type="button" data-cal-next aria-label="<?php esc_attr_e('Mese successivo', 'fioridiluce'); ?>">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                </div>
            </div>
            <div class="calendar__weekdays" data-cal-weekdays></div>
            <div class="calendar__grid" data-cal-grid role="group" aria-label="<?php esc_attr_e('Giorni del mese', 'fioridiluce'); ?>"></div>
            <div class="calendar__legend">
                <span><i></i> <?php esc_html_e('Giorno con eventi', 'fioridiluce'); ?></span>
                <span><i class="today"></i> <?php esc_html_e('Oggi', 'fioridiluce'); ?></span>
            </div>
        </aside>

        <div class="events-main">
            <div class="events-toolbar">
                <div class="filters" data-filters role="group" aria-label="<?php esc_attr_e('Filtra per sede', 'fioridiluce'); ?>">
                    <button class="chip" type="button" data-filter="tutte" aria-pressed="true"><?php esc_html_e('Tutte le sedi', 'fioridiluce'); ?></button>
                    <button class="chip" type="button" data-filter="roma" aria-pressed="false">Roma</button>
                    <button class="chip" type="button" data-filter="lecce" aria-pressed="false">Lecce</button>
                    <button class="chip" type="button" data-filter="online" aria-pressed="false">Online</button>
                </div>
            </div>
            <h2 class="events-main__title" data-list-label><?php echo esc_html($archivio ? __('Ultimi eventi', 'fioridiluce') : __('Prossimi eventi', 'fioridiluce')); ?></h2>
            <p class="events-main__note" data-events-note <?php echo $archivio ? '' : 'hidden'; ?>><?php esc_html_e('Nel calendario non ci sono ancora date future: qui trovi gli incontri già realizzati.', 'fioridiluce'); ?></p>
            <div class="events-list" data-events-list>
                <?php
                foreach ($events as $ev) {
                    echo fdl_event_row($ev); // phpcs:ignore WordPress.Security.EscapeOutput
                }
                ?>
            </div>
            <div class="event-placeholder" data-events-empty <?php echo $events ? 'hidden' : ''; ?>>
                <strong><?php esc_html_e('Nessun evento in programma', 'fioridiluce'); ?></strong>
                <p><?php printf(
                    /* translators: %s: link al canale YouTube */
                    esc_html__('Al momento non ci sono date pubblicate. Segui il %s o scrivici per essere avvisato dei prossimi incontri.', 'fioridiluce'),
                    '<a href="' . esc_url(fdl_opt('youtube')) . '" target="_blank" rel="noopener noreferrer">canale YouTube</a>'
                ); ?></p>
            </div>
        </div>
    </div>

    <dialog class="dialog" id="evento-dialog" aria-labelledby="evento-titolo">
        <div class="dialog__body" data-dialog-body></div>
    </dialog>
    <?php
    return ob_get_clean();
}
add_shortcode('fdl_calendario', 'fdl_shortcode_calendario');

/**
 * Dati strutturati: Organization + Event, solo se non c'è un plugin SEO attivo.
 */
function fdl_jsonld()
{
    if (defined('AIOSEO_VERSION') || class_exists('WPSEO_Frontend') || defined('RANK_MATH_VERSION')) {
        return;
    }

    $org = [
        '@context' => 'https://schema.org',
        '@type' => 'NGO',
        'name' => 'Associazione Fiori di Luce ODV',
        'url' => home_url('/'),
        'logo' => FDL_URI . '/assets/img/logo.png',
        'email' => fdl_opt('email'),
        'telephone' => fdl_opt('telefono'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => fdl_opt('indirizzo'),
            'addressLocality' => fdl_opt('citta'),
            'addressRegion' => fdl_opt('provincia'),
            'postalCode' => fdl_opt('cap'),
            'addressCountry' => 'IT',
        ],
    ];
    echo '<script type="application/ld+json">' . wp_json_encode($org) . '</script>' . "\n";

    if (is_front_page() || is_page('eventi')) {
        $events = fdl_get_events(['quando' => 'futuri', 'limite' => 6]);
        $list = [];
        foreach ($events as $ev) {
            $list[] = [
                '@context' => 'https://schema.org',
                '@type' => 'Event',
                'name' => $ev['titolo'],
                'startDate' => gmdate('c', strtotime($ev['inizio'])),
                'endDate' => gmdate('c', strtotime($ev['fine'])),
                'eventStatus' => 'https://schema.org/EventScheduled',
                'url' => $ev['url'],
                'description' => $ev['descrizione'],
                'organizer' => ['@type' => 'NGO', 'name' => 'Associazione Fiori di Luce ODV', 'url' => home_url('/')],
                'location' => [
                    '@type' => 'Place',
                    'name' => $ev['luogo'] ?: 'Fiori di Luce',
                    'address' => [
                        '@type' => 'PostalAddress',
                        'streetAddress' => $ev['indirizzo'],
                        'addressLocality' => $ev['citta'] ?: $ev['luogo'],
                        'addressCountry' => 'IT',
                    ],
                ],
            ];
        }
        if ($list) {
            echo '<script type="application/ld+json">' . wp_json_encode($list) . '</script>' . "\n";
        }
    }

    if (is_front_page()) {
        $faq = [];
        foreach (fdl_faq() as $item) {
            $faq[] = [
                '@type' => 'Question',
                'name' => $item['domanda'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['risposta']],
            ];
        }
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $faq,
        ];
        echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
    }
}
add_action('wp_head', 'fdl_jsonld', 20);

/**
 * L'archivio del plugin rimanda alla nostra pagina Eventi: un solo calendario.
 *
 * Si usa l'header diretto perché The Events Calendar gestisce le sue viste
 * prima dei redirect di WordPress, che in questo punto non vengono applicati.
 */
function fdl_redirect_archivio()
{
    if (is_admin() || is_feed() || is_robots() || is_singular()) {
        return;
    }

    if (!is_post_type_archive('tribe_events')) {
        return;
    }

    // Se la pagina «Eventi» non esiste ancora non si reindirizza nulla:
    // meglio l'archivio del plugin che una pagina 404.
    $pagina = get_page_by_path('eventi');
    if (!$pagina) {
        return;
    }

    $destinazione = get_permalink($pagina);
    if (!$destinazione) {
        return;
    }

    // Quando archivio e pagina hanno lo stesso indirizzo (slug del plugin
    // «eventi») il redirect diventerebbe un loop infinito: in quel caso si
    // lascia che sia il plugin a mostrare l'archivio.
    $percorso_destinazione = untrailingslashit((string) wp_parse_url($destinazione, PHP_URL_PATH));
    $percorso_richiesta = untrailingslashit((string) wp_parse_url(add_query_arg([]), PHP_URL_PATH));
    if ($percorso_destinazione && $percorso_destinazione === $percorso_richiesta) {
        return;
    }

    status_header(301);
    header('Location: ' . esc_url_raw($destinazione), true, 301);
    exit;
}
add_action('wp', 'fdl_redirect_archivio', 20);

