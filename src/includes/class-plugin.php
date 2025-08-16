<?php
/**
 * Main Plugin Class
 *
 * @package Yoast_SEO_REST_API_Bridge
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main Plugin Class
 */
class Yoast_SEO_REST_API_Bridge_Plugin {

    /**
     * Plugin version
     *
     * @var string
     */
    private $version;

    /**
     * Plugin instance
     *
     * @var Yoast_SEO_REST_API_Bridge_Plugin
     */
    private static $instance = null;

    /**
     * Constructor
     */
    public function __construct() {
        $this->version = YOAST_REST_API_BRIDGE_VERSION;
        $this->init_hooks();
    }

    /**
     * Get plugin instance
     *
     * @return Yoast_SEO_REST_API_Bridge_Plugin
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Initialize hooks
     */
    private function init_hooks() {
        // Initialize REST API functionality
        add_action('init', array($this, 'init_rest_fields'));
        add_action('rest_insert_post', array($this, 'handle_rest_insert_post'), 10, 3);
        add_action('rest_api_init', array($this, 'init_rest_api'));
        
        // Load text domain
        add_action('init', array($this, 'load_textdomain'));
        
        // Add plugin action links
        add_filter('plugin_action_links_' . YOAST_REST_API_BRIDGE_PLUGIN_BASENAME, array($this, 'add_plugin_action_links'));
    }

    /**
     * Initialize REST fields for all post types
     */
    public function init_rest_fields() {
        $types = get_post_types(['show_in_rest' => true], 'names');
        foreach ($types as $type) {
            register_rest_field($type, 'yoast', [
                'get_callback'    => function ($object) {
                    $post_id = isset($object['id']) ? intval($object['id']) : 0;
                    if (!$post_id) return null;
                    return $this->read_yoast_meta($post_id);
                },
                'update_callback' => function ($value, $object) {
                    $post_id = isset($object->ID) ? intval($object->ID) : 0;
                    if (!$post_id) return;
                    if (!$this->can_edit_post($post_id)) return;
                    if (is_array($value)) {
                        $this->write_yoast_meta($post_id, $value);
                    }
                },
                'schema'          => [
                    'description' => 'Yoast SEO meta fields (settable during create/update).',
                    'type'        => 'object',
                    'properties'  => [
                        'title'           => ['type' => 'string'],
                        'description'     => ['type' => 'string'],
                        'focus_keyphrase' => ['type' => 'string'],
                        'canonical'       => ['type' => 'string', 'format' => 'uri'],
                        'robots_noindex'  => ['type' => 'boolean'],
                        'robots_nofollow' => ['type' => 'boolean'],
                        'og_title'        => ['type' => 'string'],
                        'og_description'  => ['type' => 'string'],
                        'twitter_title'   => ['type' => 'string'],
                        'twitter_desc'    => ['type' => 'string'],
                    ],
                    'context'     => ['view','edit'],
                ],
            ]);
        }
    }

    /**
     * Handle REST post insert/update
     */
    public function handle_rest_insert_post($post, $request, $creating) {
        if (!$creating && $request->get_method() !== 'POST' && $request->get_method() !== 'PUT' && $request->get_method() !== 'PATCH') {
            return;
        }
        
        $post_id = $post->ID;
        if (!$this->can_edit_post($post_id)) return;

        // Prefer nested "yoast" if present:
        $yoast_payload = $request->get_param('yoast');

        // Otherwise collect flat fields into the same structure:
        if (!is_array($yoast_payload)) {
            $yoast_payload = [];
            $flat_map = [
                'yoast_title'           => 'title',
                'yoast_description'     => 'description',
                'yoast_focus_keyphrase' => 'focus_keyphrase',
                'yoast_canonical'       => 'canonical',
                'yoast_robots_noindex'  => 'robots_noindex',
                'yoast_robots_nofollow' => 'robots_nofollow',
                'yoast_og_title'        => 'og_title',
                'yoast_og_description'  => 'og_description',
                'yoast_twitter_title'   => 'twitter_title',
                'yoast_twitter_desc'    => 'twitter_desc',
            ];
            
            foreach ($flat_map as $flat => $friendly) {
                if ($request->offsetExists($flat)) {
                    $yoast_payload[$friendly] = $request->get_param($flat);
                }
            }
        }

        if (is_array($yoast_payload) && !empty($yoast_payload)) {
            $this->write_yoast_meta($post_id, $yoast_payload);
        }
    }

    /**
     * Initialize REST API endpoints
     */
    public function init_rest_api() {
        // Initialize REST API controller
        $api_controller = new Yoast_SEO_REST_API_Bridge_API_Controller();
        $api_controller->register_routes();
    }

    /**
     * Load text domain
     */
    public function load_textdomain() {
        load_plugin_textdomain(
            'yoast-seo-rest-api-bridge',
            false,
            dirname(YOAST_REST_API_BRIDGE_PLUGIN_BASENAME) . '/languages'
        );
    }

    /**
     * Add plugin action links
     *
     * @param array $links Plugin action links.
     * @return array Modified plugin action links.
     */
    public function add_plugin_action_links($links) {
        $settings_link = sprintf(
            '<a href="%s">%s</a>',
            admin_url('options-general.php?page=yoast-seo-rest-api-bridge'),
            __('Settings', 'yoast-seo-rest-api-bridge')
        );
        array_unshift($links, $settings_link);
        
        return $links;
    }

    /**
     * Get plugin version
     *
     * @return string
     */
    public function get_version() {
        return $this->version;
    }

    /**
     * Yoast meta key map
     */
    private function get_yoast_meta_map() {
        return [
            'title'            => '_yoast_wpseo_title',
            'description'      => '_yoast_wpseo_metadesc',
            'focus_keyphrase'  => '_yoast_wpseo_focuskw',
            'canonical'        => '_yoast_wpseo_canonical',
            'robots_noindex'   => '_yoast_wpseo_meta-robots-noindex',
            'robots_nofollow'  => '_yoast_wpseo_meta-robots-nofollow',
            'og_title'         => '_yoast_wpseo_opengraph-title',
            'og_description'   => '_yoast_wpseo_opengraph-description',
            'twitter_title'    => '_yoast_wpseo_twitter-title',
            'twitter_desc'     => '_yoast_wpseo_twitter-description',
        ];
    }

    /**
     * Normalize incoming value for a specific friendly key
     */
    private function normalize_yoast_value($key, $value) {
        if (in_array($key, ['robots_noindex','robots_nofollow'], true)) {
            return $value ? '1' : '';
        }
        if (is_array($value) || is_object($value)) {
            return '';
        }
        return wp_kses_post((string) $value);
    }

    /**
     * Write Yoast meta for a given post ID from an associative array of friendly keys
     */
    private function write_yoast_meta($post_id, array $data) {
        $map = $this->get_yoast_meta_map();
        $updated = [];
        
        foreach ($map as $friendly => $meta_key) {
            if (array_key_exists($friendly, $data)) {
                $norm = $this->normalize_yoast_value($friendly, $data[$friendly]);
                update_post_meta($post_id, $meta_key, $norm);
                $updated[$friendly] = in_array($friendly, ['robots_noindex','robots_nofollow'], true)
                    ? (bool) $data[$friendly]
                    : (string) $data[$friendly];
            }
        }
        
        return $updated;
    }

    /**
     * Read Yoast meta for a post
     */
    private function read_yoast_meta($post_id) {
        $map = $this->get_yoast_meta_map();
        $out = [];
        
        foreach ($map as $friendly => $meta_key) {
            $val = get_post_meta($post_id, $meta_key, true);
            $out[$friendly] = in_array($friendly, ['robots_noindex','robots_nofollow'], true) ? !empty($val) : $val;
        }
        
        return $out;
    }

    /**
     * Check if current user can edit a post
     */
    private function can_edit_post($post_id) {
        return current_user_can('edit_post', $post_id);
    }
}
