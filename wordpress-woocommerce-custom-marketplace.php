<?php
/**
 * Plugin Name: WordPress WooCommerce Custom Marketplace
 * Plugin URI: https://github.com/shahbax/wordpress-woocommerce-custom-plugin
 * Description: A custom, extensible lead/opportunity marketplace built for WordPress and WooCommerce.
 * Version: 0.1.0
 * Requires at least: 6.5
 * Requires PHP: 8.3
 * Author: Custom Marketplace Engineering
 * License: GPL-2.0-or-later
 * Text Domain: wordpress-woocommerce-custom-plugin
 */

declare(strict_types=1);

if (! defined('ABSPATH')) {
    exit;
}

define('WWCM_VERSION', '0.1.0');
define('WWCM_FILE', __FILE__);
define('WWCM_PATH', plugin_dir_path(__FILE__));
define('WWCM_URL', plugin_dir_url(__FILE__));

spl_autoload_register(static function (string $class): void {
    $prefix = 'WWCM\\';
    if (strncmp($class, $prefix, strlen($prefix)) !== 0) {
        return;
    }

    $relative = str_replace('\\', DIRECTORY_SEPARATOR, substr($class, strlen($prefix)));
    $file = WWCM_PATH . 'src/' . $relative . '.php';

    if (is_readable($file)) {
        require_once $file;
    }
});

register_activation_hook(__FILE__, ['WWCM\\Plugin', 'activate']);
register_deactivation_hook(__FILE__, ['WWCM\\Plugin', 'deactivate']);

add_action('plugins_loaded', static function (): void {
    WWCM\Plugin::boot();
});
