<?php
/**
 * Autoloader Class
 *
 * @package Yoast_SEO_REST_API_Bridge
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Autoloader for plugin classes
 */
class Yoast_SEO_REST_API_Bridge_Autoloader {

    /**
     * Register the autoloader
     */
    public static function register() {
        spl_autoload_register(array(__CLASS__, 'autoload'));
    }

    /**
     * Autoload classes
     *
     * @param string $class_name Class name to load.
     */
    public static function autoload($class_name) {
        // Only handle our plugin classes
        if (strpos($class_name, 'Yoast_SEO_REST_API_Bridge_') !== 0) {
            return;
        }

        // Convert class name to file path
        $file_path = self::get_file_path_from_class_name($class_name);
        
        if (file_exists($file_path)) {
            require_once $file_path;
        }
    }

    /**
     * Get file path from class name
     *
     * @param string $class_name Class name.
     * @return string File path.
     */
    private static function get_file_path_from_class_name($class_name) {
        // Remove the namespace prefix
        $class_name = str_replace('Yoast_SEO_REST_API_Bridge_', '', $class_name);
        
        // Convert underscores to hyphens and make lowercase
        $file_name = str_replace('_', '-', strtolower($class_name));
        
        // Convert to kebab-case
        $file_name = str_replace('_', '-', $file_name);
        
        // Build the file path
        $file_path = YOAST_REST_API_BRIDGE_PLUGIN_DIR . 'includes/class-' . $file_name . '.php';
        
        return $file_path;
    }
}

// Register the autoloader
Yoast_SEO_REST_API_Bridge_Autoloader::register();
