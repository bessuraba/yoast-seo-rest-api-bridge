<?php
/**
 * REST API Controller Class
 *
 * @package Yoast_SEO_REST_API_Bridge
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * REST API Controller for Yoast SEO data
 */
class Yoast_SEO_REST_API_Bridge_API_Controller extends WP_REST_Controller {

    /**
     * Constructor
     */
    public function __construct() {
        $this->namespace = 'pulse/v1';
        $this->rest_base = 'yoast-meta';
    }

    /**
     * Register the routes
     */
    public function register_routes() {
        // Helper endpoint for Yoast meta management
        register_rest_route(
            $this->namespace,
            '/' . $this->rest_base . '/(?P<id>\d+)',
            [
                [
                    'methods'             => WP_REST_Server::READABLE,
                    'callback'            => array($this, 'get_yoast_meta'),
                    'permission_callback' => '__return_true',
                    'args'                => [
                        'id' => [
                            'validate_callback' => 'is_numeric'
                        ]
                    ],
                ],
                [
                    'methods'             => WP_REST_Server::CREATABLE,
                    'callback'            => array($this, 'update_yoast_meta'),
                    'permission_callback' => '__return_true',
                    'args'                => [
                        'id' => [
                            'validate_callback' => 'is_numeric'
                        ]
                    ],
                ],
            ]
        );
    }

    /**
     * Get Yoast meta for a specific post
     *
     * @param WP_REST_Request $request Full details about the request.
     * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
     */
    public function get_yoast_meta($request) {
        $post_id = intval($request['id']);
        
        if (!get_post($post_id)) {
            return new WP_Error('not_found', 'Post not found', ['status' => 404]);
        }
        
        if (!$this->can_edit_post($post_id)) {
            return new WP_Error('forbidden', 'Insufficient permissions', ['status' => 403]);
        }
        
        $meta_data = $this->read_yoast_meta($post_id);
        return new WP_REST_Response($meta_data, 200);
    }

    /**
     * Update Yoast meta for a specific post
     *
     * @param WP_REST_Request $request Full details about the request.
     * @return WP_REST_Response|WP_Error Response object on success, or WP_Error object on failure.
     */
    public function update_yoast_meta($request) {
        $post_id = intval($request['id']);
        
        if (!get_post($post_id)) {
            return new WP_Error('not_found', 'Post not found', ['status' => 404]);
        }
        
        if (!$this->can_edit_post($post_id)) {
            return new WP_Error('forbidden', 'Insufficient permissions', ['status' => 403]);
        }
        
        $params = $request->get_json_params();
        if (!is_array($params)) {
            return new WP_Error('invalid_body', 'Send a JSON body with fields to update.', ['status' => 400]);
        }
        
        $updated = $this->write_yoast_meta($post_id, $params);
        return new WP_REST_Response(['post_id' => $post_id, 'updated' => $updated], 200);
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
