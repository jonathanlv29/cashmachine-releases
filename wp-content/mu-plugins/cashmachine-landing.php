<?php
/**
 * Plugin Name: Cash Machine, page d'accueil
 * Description: Affiche la page de vente de Cash Machine sur la page d'accueil du site. Le reste de WordPress fonctionne normalement.
 * Version: 1.0
 */
if (!defined('ABSPATH')) exit;

// Lien de paiement Polar. Laisser vide tant que Polar n'a pas validé le compte.
// Lien prêt : https://buy.polar.sh/polar_cl_cBJwGB5KUduRVdypaPUoZcQGzXwKY6qKFPwfP2dTVKW
if (!defined('CM_CHECKOUT_URL')) define('CM_CHECKOUT_URL', '');

add_action('template_redirect', function () {
    if (is_admin() || !is_front_page() || is_paged()) return;
    if (isset($_GET['s']) || isset($_GET['p']) || isset($_GET['page_id'])) return;
    $file = __DIR__ . '/cashmachine/landing.html';
    if (!is_readable($file)) return;
    $html = file_get_contents($file);
    $assets = content_url('mu-plugins/cashmachine/assets');
    $html = str_replace(array('{A}', '{CHECKOUT}'), array(esc_url($assets), esc_url(CM_CHECKOUT_URL)), $html);
    status_header(200);
    nocache_headers();
    header('Content-Type: text/html; charset=utf-8');
    echo $html;
    exit;
}, 0);
