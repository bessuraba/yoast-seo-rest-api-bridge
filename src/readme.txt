=== Pulse – Yoast SEO REST Updater ===
Contributors: yourusername
Tags: yoast, seo, rest-api, api, wordpress, headless, meta
Requires at least: 5.0
Tested up to: 6.4
Requires PHP: 7.4
Stable tag: 2.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Extend the WordPress REST API with Yoast SEO metadata for easy programmatic access and updates during post creation and modification.

== Description ==

Pulse – Yoast SEO REST Updater extends the WordPress REST API to include comprehensive Yoast SEO metadata, making it easier to access and update SEO information programmatically through API endpoints.

This plugin is perfect for developers who need to:
* Build headless WordPress applications
* Integrate WordPress content with external systems
* Access and update Yoast SEO data via API calls
* Create custom applications that need to manage SEO metadata
* Set SEO meta during post creation and updates

= Features =

* **Core REST API Integration**: Automatically adds a `yoast` field to all post types that support REST API
* **Comprehensive SEO Data**: Access and update titles, descriptions, focus keywords, robots directives, and social media overrides
* **Dual Input Methods**: Support for both nested `yoast` object and flat `yoast_*` fields
* **Helper Endpoint**: Dedicated endpoint for Yoast meta management
* **Permission Handling**: Proper WordPress permission checks for editing posts
* **Social Media Support**: Facebook/OpenGraph and Twitter/X title and description overrides

= How It Works =

The plugin integrates directly with WordPress core REST API by:

1. **Adding a `yoast` field** to all post types that support REST API
2. **Handling both input methods**: nested `yoast` object or flat `yoast_*` fields
3. **Automatically saving Yoast meta** when posts are created or updated via REST API
4. **Providing a helper endpoint** for dedicated Yoast meta management

= API Endpoints =

* **Core REST API**: `POST/PUT /wp-json/wp/v2/posts` with `yoast` field
* **Helper Endpoint**: `GET/POST /wp-json/pulse/v1/yoast-meta/{post_id}`

= Example Usage =

**Create a post with Yoast meta:**
```json
POST /wp-json/wp/v2/posts
{
  "title": "My Post Title",
  "content": "Post content here...",
  "yoast": {
    "title": "SEO Optimized Title",
    "description": "This is the meta description",
    "focus_keyphrase": "seo keyword",
    "og_title": "Social Media Title",
    "og_description": "Social media description"
  }
}
```

**Alternative flat field syntax:**
```json
POST /wp-json/wp/v2/posts
{
  "title": "My Post Title",
  "content": "Post content here...",
  "yoast_title": "SEO Title",
  "yoast_description": "SEO Description"
}
```

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/yoast-seo-rest-api-bridge` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Ensure Yoast SEO plugin is installed and activated
4. Start using the API endpoints

== Frequently Asked Questions ==

= Does this plugin require Yoast SEO? =

Yes, this plugin requires Yoast SEO (free or premium) to be installed and activated. It extends Yoast SEO's functionality by making the data available and updatable via REST API.

= How does this differ from other Yoast REST API plugins? =

This plugin integrates directly with WordPress core REST API by adding a `yoast` field to posts, rather than creating separate endpoints. This means you can set Yoast meta during post creation/updates using the standard WordPress REST API.

= Is the API public? =

The API endpoints follow WordPress permission rules. Users need appropriate permissions to edit posts to update Yoast meta.

= Can I use both nested and flat field syntax? =

Yes! The plugin supports both methods. You can use either the nested `yoast` object or individual `yoast_*` fields.

= Does it support custom post types? =

Yes, the plugin automatically adds the `yoast` field to all post types that have `show_in_rest` set to true.

= What social media fields are supported? =

The plugin supports OpenGraph (Facebook) and Twitter title and description overrides, allowing you to set different social media titles and descriptions from the main SEO meta.

== Screenshots ==

1. API response showing Yoast meta field in WordPress REST API
2. Example of creating a post with Yoast meta via REST API

== Changelog ==

= 1.2.0 =
* Complete rewrite to implement Pulse Yoast SEO REST Updater functionality
* Core REST API integration with `yoast` field
* Support for both nested and flat field syntax
* Social media override support (OpenGraph, Twitter)
* Helper endpoint for dedicated Yoast meta management
* JavaScript API utilities

= 1.0.0 =
* Initial release with basic REST API endpoints

== Upgrade Notice ==

= 1.2.0 =
This is a major update that completely rewrites the plugin to integrate with WordPress core REST API. The plugin now adds a `yoast` field to posts and supports both nested and flat field syntax.

== Developer Notes ==

The plugin provides several hooks for customization:

```php
// Modify Yoast meta before saving
add_filter('yoast_rest_api_meta_before_save', 'custom_meta_modifier', 10, 2);

// Add custom meta fields
add_action('rest_api_init', 'add_custom_meta_fields');
```

### Supported Meta Fields

| Field | Meta Key | Type |
|-------|----------|------|
| `title` | `_yoast_wpseo_title` | string |
| `description` | `_yoast_wpseo_metadesc` | string |
| `focus_keyphrase` | `_yoast_wpseo_focuskw` | string |
| `canonical` | `_yoast_wpseo_canonical` | string (URI) |
| `robots_noindex` | `_yoast_wpseo_meta-robots-noindex` | boolean |
| `robots_nofollow` | `_yoast_wpseo_meta-robots-nofollow` | boolean |
| `og_title` | `_yoast_wpseo_opengraph-title` | string |
| `og_description` | `_yoast_wpseo_opengraph-description` | string |
| `twitter_title` | `_yoast_wpseo_twitter-title` | string |
| `twitter_desc` | `_yoast_wpseo_twitter-description` | string |

For more information, visit the [plugin documentation](https://github.com/yourusername/yoast-seo-rest-api-bridge).
