<?php
/**
 * Plugin Name: Pulse – Yoast SEO REST Updater
 * Description: Set Yoast SEO meta (including Facebook/X titles & descriptions) during core WP REST post create/update. Also includes a helper endpoint.
 * Version: 2.0.0
 * Author: Pulse Daily Fantasy
 * Plugin URI: https://github.com/yourusername/yoast-seo-rest-api-bridge
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: yoast-seo-rest-api-bridge
 * Domain Path: /languages
 * Requires at least: 5.0
 * Tested up to: 6.4
 * Requires PHP: 7.4
 * Network: false
 *
 * @package Yoast_SEO_REST_API_Bridge
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('YOAST_REST_API_BRIDGE_VERSION', '2.0.0');
define('YOAST_REST_API_BRIDGE_PLUGIN_FILE', __FILE__);
define('YOAST_REST_API_BRIDGE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('YOAST_REST_API_BRIDGE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('YOAST_REST_API_BRIDGE_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Autoloader
require_once YOAST_REST_API_BRIDGE_PLUGIN_DIR . 'includes/class-autoloader.php';

// Initialize the plugin
function yoast_rest_api_bridge_init() {
    // Check if Yoast SEO is active
    if (!class_exists('WPSEO_Admin')) {
        add_action('admin_notices', 'yoast_rest_api_bridge_yoast_missing_notice');
        return;
    }
    
    // Initialize the main plugin class
    new Yoast_SEO_REST_API_Bridge_Plugin();
}
add_action('plugins_loaded', 'yoast_rest_api_bridge_init');

// Admin notice for missing Yoast SEO
function yoast_rest_api_bridge_yoast_missing_notice() {
    $message = sprintf(
        __('Yoast SEO REST API Bridge requires Yoast SEO plugin to be installed and activated. Please %1$sinstall Yoast SEO%2$s or %3$sactivate it%4$s.', 'yoast-seo-rest-api-bridge'),
        '<a href="' . admin_url('plugin-install.php?tab=search&s=yoast+seo') . '">',
        '</a>',
        '<a href="' . admin_url('plugins.php') . '">',
        '</a>'
    );
    
    printf('<div class="notice notice-error"><p>%s</p></div>', $message);
}

// Activation hook
register_activation_hook(__FILE__, 'yoast_rest_api_bridge_activate');
function yoast_rest_api_bridge_activate() {
    // Create necessary database tables or options
    add_option('yoast_rest_api_bridge_version', YOAST_REST_API_BRIDGE_VERSION);
    
    // Flush rewrite rules for custom endpoints
    flush_rewrite_rules();
}

// Deactivation hook
register_deactivation_hook(__FILE__, 'yoast_rest_api_bridge_deactivate');
function yoast_rest_api_bridge_deactivate() {
    // Clean up if necessary
    flush_rewrite_rules();
}

// Uninstall hook
register_uninstall_hook(__FILE__, 'yoast_rest_api_bridge_uninstall');
function yoast_rest_api_bridge_uninstall() {
    // Remove plugin options
    delete_option('yoast_rest_api_bridge_version');
}
