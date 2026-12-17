<?php
/**
 * Protezione degli accessi: limite ai tentativi di login.
 *
 * @package fioridiluce
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Dopo 5 tentativi falliti dallo stesso indirizzo, l'accesso resta bloccato
 * per 15 minuti. I tentativi riusciti azzerano il conteggio.
 *
 * @param WP_User|WP_Error|null $user     Utente autenticato o errore.
 * @param string                $username Nome utente inserito.
 * @param string                $password Password inserita.
 * @return WP_User|WP_Error|null
 */
function fdl_limite_login($user, $username, $password)
{
    if ('' === $username) {
        return $user;
    }

    $ip = isset($_SERVER['REMOTE_ADDR']) ? sanitize_text_field(wp_unslash($_SERVER['REMOTE_ADDR'])) : 'x';
    $key = 'fdl_login_' . md5($ip);

    if (is_wp_error($user)) {
        $tentativi = (int) get_transient($key) + 1;
        set_transient($key, $tentativi, 15 * MINUTE_IN_SECONDS);
        if ($tentativi >= 5) {
            return new WP_Error(
                'fdl_login_bloccato',
                __('Troppi tentativi di accesso. Riprova tra 15 minuti.', 'fioridiluce')
            );
        }
        return $user;
    }

    if ($user instanceof WP_User) {
        delete_transient($key);
    }

    return $user;
}
add_filter('authenticate', 'fdl_limite_login', 30, 3);

/**
 * Non rivela se un nome utente esiste quando le credenziali sono errate.
 */
function fdl_login_errore_generico()
{
    return __('Nome utente, email o password non corretti.', 'fioridiluce');
}
add_filter('login_errors', 'fdl_login_errore_generico');
