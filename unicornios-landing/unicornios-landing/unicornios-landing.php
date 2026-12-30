<?php
/**
 * Plugin Name: Landing Mundo Mágico de Unicornios
 * Description: Landing de ventas para Hotmart. Usa el shortcode [unicornios_landing].
 * Version: 1.0.1
 * Author: Johny García
 */
if (!defined('ABSPATH')) exit;

define('UM_HOTMART_DEFAULT', 'https://pay.hotmart.com/D109261886M?sck=HOTMART_PRODUCT_PAGE&off=fr2osos6&hotfeature=32&_gl=1*zsc4b6*_gcl_au*ODcyMjY3NDg0LjE3OTg1ODM3NTk.*FPAU*ODcyMjY3NDg0LjE3OTg1ODM3NTk.*_ga*MTYzNzM5OTMyMi4xNzk4NTgzNzU3*_ga_GQH2V1F11Q*czE3OTg2NDA4NjUkbzMkZzAkdDE3OTg2NDA4NjUkajYwJGwwJGgzNjU5NjM0MTk.&bid=1798640879904');

add_action('admin_init', function () {
    foreach (['um_hotmart' => 'esc_url_raw', 'um_video' => 'esc_url_raw', 'um_garantia' => 'absint'] as $k => $f)
        register_setting('um_ajustes', $k, ['sanitize_callback' => $f]);
});
add_action('admin_menu', function () {
    add_options_page('Landing Unicornios', 'Landing Unicornios', 'manage_options', 'um-landing', function () { ?>
        <div class="wrap"><h1>Landing Unicornios</h1><form method="post" action="options.php">
        <?php settings_fields('um_ajustes'); ?>
        <table class="form-table">
        <tr><th>Enlace de compra de Hotmart</th><td><input class="regular-text" type="url" name="um_hotmart" value="<?php echo esc_attr(get_option('um_hotmart') ?: UM_HOTMART_DEFAULT); ?>" placeholder="https://pay.hotmart.com/..."></td></tr>
        <tr><th>URL del video (MP4 de la biblioteca de medios)</th><td><input class="regular-text" type="url" name="um_video" value="<?php echo esc_attr(get_option('um_video')); ?>"></td></tr>
        <tr><th>Días de garantía configurados en Hotmart</th><td><input type="number" min="0" name="um_garantia" value="<?php echo esc_attr(get_option('um_garantia')); ?>"> <p class="description">Déjalo vacío si no estás seguro.</p></td></tr>
        </table><?php submit_button(); ?></form></div>
    <?php });
});

function um_is_landing() {
    if (!is_singular()) return false;
    $p = get_post();
    return $p && (has_shortcode($p->post_content, 'unicornios_landing') || strpos((string) get_post_meta($p->ID, '_elementor_data', true), 'unicornios_landing') !== false);
}
function um_has_seo_plugin() { return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('AIOSEO_VERSION'); }
add_filter('pre_get_document_title', function ($t) {
    return (um_is_landing() && !um_has_seo_plugin()) ? 'Cartilla de unicornios para colorear (5 a 8 años) | Mundo Mágico' : $t;
});
add_action('wp_head', function () {
    if (!um_is_landing() || um_has_seo_plugin()) return;
    $d = 'Cartilla digital para colorear con 30 unicornios y su modelo a color, para niños y niñas de 5 a 8 años. Compra a través de Hotmart.';
    echo '<meta name="description" content="' . esc_attr($d) . '">';
    echo '<meta property="og:title" content="Mundo Mágico de Unicornios: Colorea y Aprende">';
    echo '<meta property="og:description" content="' . esc_attr($d) . '">';
    echo '<meta property="og:image" content="' . esc_url(plugins_url('assets/img/social-og.jpg', __FILE__)) . '">';
});

add_shortcode('unicornios_landing', function () {
    wp_enqueue_style('um-landing', plugins_url('assets/landing.css', __FILE__), [], '1.0.1');
    ob_start(); include __DIR__ . '/template.php'; return ob_get_clean();
});
