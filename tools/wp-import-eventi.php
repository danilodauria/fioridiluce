<?php
/**
 * Importa gli eventi estratti dal sito attuale dentro The Events Calendar.
 *
 * Uso (solo ambiente di prova):
 *   wp eval-file tools/wp-import-eventi.php /percorso/eventi.json
 *
 * Non viene caricato dal tema: serve unicamente a popolare l'installazione
 * di prova con gli eventi reali già presenti su fioridiluce.org.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

$file = $args[0] ?? '';
if (!$file || !file_exists($file)) {
    WP_CLI::error('File eventi non trovato: ' . $file);
}

if (!function_exists('tribe_events') || !function_exists('tribe_venues')) {
    WP_CLI::error('The Events Calendar non è attivo.');
}

$data = json_decode((string) file_get_contents($file), true);
$eventi = $data['events'] ?? [];
$creati = 0;
$saltati = 0;
$sedi = [];

foreach ($eventi as $ev) {
    $slug = sanitize_title($ev['slug'] ?? $ev['title']);

    if (get_page_by_path($slug, OBJECT, 'tribe_events')) {
        $saltati++;
        continue;
    }

    $venue = null;
    $venue_nome = trim($ev['venue'] ?? '');
    if ($venue_nome) {
        if (!isset($sedi[$venue_nome])) {
            $esistente = get_page_by_title($venue_nome, OBJECT, 'tribe_venue');
            $sedi[$venue_nome] = $esistente
                ? $esistente->ID
                : tribe_venues()->set_args([
                    'title' => $venue_nome,
                    'address' => $ev['address'] ?? '',
                    'city' => $ev['city'] ?? '',
                    'country' => 'Italy',
                    'status' => 'publish',
                ])->create();
        }
        $venue = $sedi[$venue_nome];
    }

    $inizio = strtotime($ev['start']);
    $fine = strtotime($ev['end'] ?: $ev['start']);

    $creato = tribe_events()->set_args([
        'title' => $ev['title'] ?? '',
        'slug' => $slug,
        'description' => $ev['description'] ?? '',
        'excerpt' => $ev['excerpt'] ?? '',
        'start_date' => $ev['start'],
        'duration' => max(1800, $fine - $inizio),
        'all_day' => !empty($ev['allDay']),
        'status' => 'publish',
        'venue' => $venue,
        'cost' => $ev['cost'] ?? '',
        'url' => $ev['url'] ?? '',
    ])->create();

    if (is_wp_error($creato)) {
        WP_CLI::warning($slug . ': ' . $creato->get_error_message());
        continue;
    }

    $creati++;
}

WP_CLI::success(sprintf('Eventi creati: %d, già presenti: %d', $creati, $saltati));
