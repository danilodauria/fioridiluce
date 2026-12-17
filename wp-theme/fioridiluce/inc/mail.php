<?php
/**
 * Posta del sito: invio autenticato (SMTP), conferma al visitatore e
 * promemoria prima degli eventi.
 *
 * Le credenziali SMTP si inseriscono in Impostazioni → Fiori di Luce.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Data e ora leggibili in italiano (le date degli eventi sono già locali).
 *
 * @param string $dt     Data e ora, es. 2026-05-18 17:30:00.
 * @param bool   $con_ora Mostra anche l'ora.
 * @return string
 */
function fdl_formatta_data($dt, $con_ora = true)
{
    $ts = strtotime((string) $dt);
    if (!$ts) {
        return '';
    }
    $mese = fdl_mesi();
    $out = gmdate('j', $ts) . ' ' . $mese[(int) gmdate('n', $ts)] . ' ' . gmdate('Y', $ts);
    if ($con_ora) {
        $out .= ' ore ' . gmdate('H:i', $ts);
    }
    return $out;
}

/**
 * Casella che riceve prenotazioni e messaggi.
 */
function fdl_email_associazione()
{
    return (string) (fdl_opt('email_prenotazioni') ?: fdl_opt('email'));
}

/**
 * Indirizzo mittente del sito (quello autorizzato su Aruba).
 */
function fdl_email_mittente()
{
    $from = (string) fdl_opt('smtp_from');
    return ($from && is_email($from)) ? $from : (string) fdl_opt('email');
}

/**
 * Configura PHPMailer con i dati SMTP delle impostazioni (per esempio Aruba).
 * Se il server SMTP non è compilato resta l'invio normale di WordPress.
 */
function fdl_smtp_configura($phpmailer)
{
    $host = trim((string) fdl_opt('smtp_host'));
    if ('' === $host) {
        return;
    }

    $phpmailer->isSMTP();
    $phpmailer->Host = $host;
    $phpmailer->Port = (int) fdl_opt('smtp_port') ?: 465;

    $secure = (string) fdl_opt('smtp_secure');
    if (in_array($secure, ['ssl', 'tls'], true)) {
        $phpmailer->SMTPSecure = $secure;
    }
    $phpmailer->SMTPAutoTLS = ('ssl' !== $secure);

    $user = trim((string) fdl_opt('smtp_user'));
    if ('' !== $user) {
        $phpmailer->SMTPAuth = true;
        $phpmailer->Username = $user;
        $phpmailer->Password = (string) fdl_opt('smtp_pass');
    }

    $from = (string) fdl_opt('smtp_from');
    if ($from && is_email($from)) {
        $nome = (string) fdl_opt('smtp_from_name') ?: get_bloginfo('name');
        $phpmailer->setFrom($from, $nome, false);
    }
}
add_action('phpmailer_init', 'fdl_smtp_configura');

/**
 * Mittente predefinito di wp_mail: deve essere un indirizzo del dominio.
 */
function fdl_mail_from($email)
{
    $from = fdl_email_mittente();
    return $from ? $from : $email;
}
add_filter('wp_mail_from', 'fdl_mail_from');

function fdl_mail_from_name($name)
{
    $nome = (string) fdl_opt('smtp_from_name');
    return $nome ? $nome : $name;
}
add_filter('wp_mail_from_name', 'fdl_mail_from_name');

/**
 * Intestazioni comuni (testo semplice, UTF-8, Reply-To opzionale).
 *
 * @param string $reply_email Email per le risposte.
 * @param string $reply_name  Nome per le risposte.
 * @return array
 */
function fdl_mail_intestazioni($reply_email = '', $reply_name = '')
{
    $headers = [
        'From: ' . get_bloginfo('name') . ' <' . fdl_email_mittente() . '>',
        'Content-Type: text/plain; charset=UTF-8',
    ];
    if ($reply_email && is_email($reply_email)) {
        $headers[] = 'Reply-To: ' . ($reply_name ?: $reply_email) . ' <' . $reply_email . '>';
    }
    return $headers;
}

/**
 * Conferma via email a chi ha inviato una richiesta dal sito.
 *
 * @param array  $dati          Dati della richiesta (nome, email, tipo, ...).
 * @param array  $rif           Codice di riferimento.
 * @param array  $evento        Evento trovato (da fdl_evento_da_slug) o [].
 * @param bool   $lista_attesa  La richiesta è in lista d'attesa.
 * @return bool
 */
function fdl_invia_conferma_visitatore($dati, $rif, $evento = [], $lista_attesa = false)
{
    if (!fdl_opt('conferma_visitatore')) {
        return false;
    }
    $email = (string) ($dati['email'] ?? '');
    if (!is_email($email)) {
        return false;
    }

    $nome = (string) ($dati['nome'] ?? '');
    $tipo = (string) ($dati['tipo'] ?? 'contatto');
    $tipi = [
        'consulenza' => 'Richiesta di consulenza',
        'evento' => 'Richiesta di partecipazione a un evento',
        'contatto' => 'Richiesta di informazioni',
    ];
    $righe = [
        'Gentile ' . $nome . ',',
        '',
        $lista_attesa
            ? 'i posti per questo evento sono esauriti: ti abbiamo inserito in lista d’attesa. Ti scriveremo appena si libera un posto.'
            : 'abbiamo ricevuto la tua richiesta e l’abbiamo registrata.',
        '',
        'Riepilogo:',
        'Riferimento: ' . $rif,
        'Tipo: ' . ($tipi[$tipo] ?? $tipi['contatto']),
    ];

    if ('evento' === $tipo && $evento) {
        $righe[] = 'Evento: ' . $evento['titolo'];
        $righe[] = 'Data e ora: ' . fdl_formatta_data($evento['inizio'], empty($evento['tutto_il_giorno']));
        $luogo = trim(implode(' ', array_filter([$evento['luogo'] ?? '', $evento['indirizzo'] ?? '', $evento['citta'] ?? ''])));
        if ($luogo) {
            $righe[] = 'Luogo: ' . $luogo;
        }
    }
    if (!empty($dati['sede'])) {
        $righe[] = 'Sede preferita: ' . $dati['sede'];
    }
    if (!empty($dati['data'])) {
        $righe[] = 'Data preferita: ' . $dati['data'];
    }
    if (!empty($dati['partecipanti'])) {
        $righe[] = 'Partecipanti: ' . $dati['partecipanti'];
    }
    $righe[] = '';
    $righe[] = 'Messaggio:';
    $righe[] = (string) ($dati['messaggio'] ?? '');
    $righe[] = '';
    $righe[] = $lista_attesa
        ? 'Ti contatteremo appena si libera un posto. Per qualsiasi chiarimento rispondi a questa email o chiamaci al ' . fdl_opt('telefono') . '.'
        : 'Ti risponderemo il prima possibile. Per qualsiasi chiarimento rispondi a questa email o chiamaci al ' . fdl_opt('telefono') . '.';
    $righe[] = '';
    $righe[] = get_bloginfo('name') . ' — ' . home_url('/');

    $oggetto = '[' . get_bloginfo('name') . '] ' . ($lista_attesa ? 'Lista d’attesa' : 'Conferma richiesta') . ' — ' . $rif;

    return wp_mail($email, $oggetto, implode("\n", $righe), fdl_mail_intestazioni(fdl_email_associazione()));
}

/**
 * Programma il promemoria 24 ore prima dell'evento prenotato.
 *
 * @param int $post_id ID della prenotazione.
 * @param int $inizio  Timestamp di inizio evento.
 */
function fdl_programma_promemoria($post_id, $inizio)
{
    $inizio = (int) $inizio;
    if ($inizio <= 0) {
        return;
    }
    $quando = $inizio - DAY_IN_SECONDS;
    // Se mancano meno di 24 ore il promemoria non serve.
    if ($quando <= time()) {
        return;
    }
    if (!wp_next_scheduled('fdl_promemoria_evento', [(int) $post_id])) {
        wp_schedule_single_event($quando, 'fdl_promemoria_evento', [(int) $post_id]);
    }
}

/**
 * Invia il promemoria al visitatore (una sola volta).
 *
 * @param int $post_id ID della prenotazione.
 */
function fdl_invia_promemoria($post_id)
{
    $post_id = (int) $post_id;
    $post = get_post($post_id);
    if (!$post || 'fdl_prenotazione' !== $post->post_type) {
        return;
    }
    if (get_post_meta($post_id, '_fdl_promemoria', true)) {
        return;
    }
    if (in_array((string) get_post_meta($post_id, '_fdl_stato', true), ['lista-attesa', 'annullata'], true)) {
        return;
    }

    $email = (string) get_post_meta($post_id, '_fdl_email', true);
    $evento = fdl_evento_da_slug((string) get_post_meta($post_id, '_fdl_evento', true));
    if (!is_email($email) || !$evento) {
        return;
    }
    if (strtotime($evento['inizio']) <= time()) {
        return;
    }

    $nome = (string) get_post_meta($post_id, '_fdl_nome', true);
    $luogo = trim(implode(' ', array_filter([$evento['luogo'], $evento['indirizzo'], $evento['citta']])));
    $righe = [
        'Gentile ' . $nome . ',',
        '',
        'ti ricordiamo l’appuntamento a cui ti sei iscritto:',
        '',
        'Evento: ' . $evento['titolo'],
        'Data e ora: ' . fdl_formatta_data($evento['inizio'], empty($evento['tutto_il_giorno'])),
    ];
    if ($luogo) {
        $righe[] = 'Luogo: ' . $luogo;
    }
    $righe[] = 'Riferimento prenotazione: ' . get_post_meta($post_id, '_fdl_rif', true);
    $righe[] = '';
    if (!empty($evento['url'])) {
        $righe[] = 'Scheda dell’evento: ' . $evento['url'];
    }
    $righe[] = 'Per qualsiasi necessità rispondi a questa email o chiamaci al ' . fdl_opt('telefono') . '.';
    $righe[] = '';
    $righe[] = 'A presto,';
    $righe[] = get_bloginfo('name') . ' — ' . home_url('/');

    wp_mail(
        $email,
        '[' . get_bloginfo('name') . '] Promemoria: ' . $evento['titolo'],
        implode("\n", $righe),
        fdl_mail_intestazioni(fdl_email_associazione())
    );
    update_post_meta($post_id, '_fdl_promemoria', current_time('mysql'));
}
add_action('fdl_promemoria_evento', 'fdl_invia_promemoria');
