# Pulse – Yoast SEO REST Updater

A WordPress plugin that extends the WordPress REST API to include Yoast SEO metadata, making it easier to access and update SEO information programmatically during post creation and updates.

## Description

Pulse – Yoast SEO REST Updater extends the WordPress REST API to include comprehensive Yoast SEO metadata, making it easier to access and update SEO information programmatically through API endpoints. This plugin is perfect for headless WordPress applications, external integrations, and custom applications that need to manage Yoast SEO data via API calls.

## Features

- **Core REST API Integration**: Adds a `yoast` field to all post types that support REST API
- **Comprehensive SEO Data**: Access and update titles, descriptions, focus keywords, robots directives, and social media overrides
- **Dual Input Methods**: Support for both nested `yoast` object and flat `yoast_*` fields
- **Helper Endpoint**: Dedicated endpoint for Yoast meta management
- **Permission Handling**: Proper WordPress permission checks for editing posts
- **Social Media Support**: Facebook/OpenGraph and Twitter/X title and description overrides

## Requirements

- WordPress 5.0 or higher
- PHP 7.4 or higher
- Yoast SEO plugin (free or premium)

## Installation

1. Upload the plugin files to the `/wp-content/plugins/yoast-seo-rest-api-bridge` directory
2. Activate the plugin through the 'Plugins' menu in WordPress
3. Ensure Yoast SEO plugin is installed and activated
4. Start using the API endpoints

## Usage

### Core REST API Integration

The plugin automatically adds a `yoast` field to all post types that support the REST API. You can now:

#### Create a post with Yoast meta:

```bash
POST /wp-json/wp/v2/posts
{
  "title": "My Post Title",
  "content": "Post content here...",
  "status": "publish",
  "yoast": {
    "title": "SEO Optimized Title",
    "description": "This is the meta description",
    "focus_keyphrase": "seo keyword",
    "canonical": "https://example.com/canonical-url",
    "robots_noindex": false,
    "robots_nofollow": false,
    "og_title": "Social Media Title",
    "og_description": "Social media description",
    "twitter_title": "Twitter Title",
    "twitter_desc": "Twitter description"
  }
}
```

#### Update a post with Yoast meta:

```bash
PUT /wp-json/wp/v2/posts/123
{
  "yoast": {
    "title": "Updated SEO Title",
    "description": "Updated description"
  }
}
```

#### Alternative flat field syntax:

```bash
POST /wp-json/wp/v2/posts
{
  "title": "My Post Title",
  "content": "Post content here...",
  "yoast_title": "SEO Title",
  "yoast_description": "SEO Description",
  "yoast_focus_keyphrase": "keyword",
  "yoast_og_title": "Social Title"
}
```

### Helper Endpoint

#### Get Yoast meta for a post:

```bash
GET /wp-json/pulse/v1/yoast-meta/123
```

#### Update Yoast meta for a post:

```bash
POST /wp-json/pulse/v1/yoast-meta/123
{
  "title": "New SEO Title",
  "description": "New description",
  "focus_keyphrase": "new keyword"
}
```

## Development

### Project Structure

```
├── builds/          # Build output and packaged files
├── src/             # Source code
│   ├── includes/    # PHP classes
│   ├── languages/   # Internationalization files
│   ├── plugin.php   # Main plugin file
│   └── readme.txt   # WordPress plugin readme
├── scripts/         # Build and utility scripts
├── .gitignore       # Git ignore rules
├── package.json     # Node.js dependencies and scripts
└── README.md        # This file
```

### Setup Development Environment

1. Clone the repository
2. Install dependencies: `npm install`
3. Run build: `npm run build`
4. Run tests: `npm test`

### Available Scripts

- `npm run build` - Build the plugin for production
- `npm run dev` - Build the plugin in development mode with watch
- `npm run package` - Create a distributable zip file
- `npm run clean` - Clean builds directory

### Version Management

The plugin includes automated version management commands that update all version numbers across all files:

- `npm run version:patch` - Increment patch version (1.2.0 → 1.2.1)
- `npm run version:minor` - Increment minor version (1.2.0 → 1.3.0)
- `npm run version:major` - Increment major version (1.2.0 → 2.0.0)
- `npm run version:set 2.1.0` - Set specific version
- `npm run release` - Increment patch version and package plugin

**Examples:**
```bash
# Bump patch version and package
npm run release

# Bump minor version
npm run version:minor

# Set specific version
npm run version:set 2.1.0
```

The version management automatically updates:
- `package.json` version
- `src/plugin.php` plugin header and constant
- `src/readme.txt` stable tag
- `README.md` changelog

## Configuration

### Plugin Settings

The plugin integrates seamlessly with WordPress core REST API and requires no additional configuration.

### Filters and Actions

The plugin provides several WordPress hooks for customization:

```php
// Modify Yoast meta before saving
add_filter('yoast_rest_api_meta_before_save', 'custom_meta_modifier', 10, 2);

// Add custom meta fields
add_action('rest_api_init', 'add_custom_meta_fields');
```

## Changelog

### 2.0.0
- Complete rewrite to implement Pulse Yoast SEO REST Updater functionality
- Core REST API integration with `yoast` field
- Support for both nested and flat field syntax
- Social media override support (OpenGraph, Twitter)
- Helper endpoint for dedicated Yoast meta management
- Automated version management system

### 1.0.0
- Initial release with basic REST API endpoints

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## Support

For support and questions:

- Create an issue on GitHub
- Check the documentation
- Contact the development team

## License

This plugin is licensed under the GPL v2 or later.

## Credits

Developed by Pulse Daily Fantasy

## Security

To report security issues, please contact the development team instead of using the GitHub issue tracker.
