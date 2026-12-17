<?php
/**
 * Immagini caricate: formato WebP e dimensioni ragionevoli.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Le immagini caricate (JPG, PNG) vengono salvate in WebP, se il server
 * supporta il formato. I file originali già presenti non vengono toccati.
 */
function fdl_formati_immagini($formats)
{
    if (function_exists('wp_image_editor_supports') && wp_image_editor_supports(['mime_type' => 'image/webp'])) {
        $formats['image/jpeg'] = 'image/webp';
        $formats['image/png'] = 'image/webp';
    }
    return $formats;
}
add_filter('image_editor_output_format', 'fdl_formati_immagini');

/**
 * Le foto da telefono molto grandi vengono ridimensionate a 2048 px di lato
 * massimo (WordPress usa come riserva 2560 px).
 */
function fdl_soglia_immagini_grandi()
{
    return 2048;
}
add_filter('big_image_size_threshold', 'fdl_soglia_immagini_grandi');

/**
 * Compressione WebP più leggera.
 */
function fdl_qualita_webp($quality, $mime_type)
{
    return 'image/webp' === $mime_type ? 82 : $quality;
}
add_filter('wp_editor_set_quality', 'fdl_qualita_webp', 10, 2);
