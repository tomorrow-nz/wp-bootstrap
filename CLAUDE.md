# Tomorrow WordPress Bootstrap

A Composer package that extends Timber/Twig for WordPress theme development with PSR-4 autoloading, environment variable support, and common utilities.

## Available Skills

- `/bootstrap-migration` - Migrate WordPress/Timber themes to the bootstrap pattern
- `/timber-migration` - Migrate from Timber 1.x to Timber 2.x
- `/section-from-figma` - End-to-end workflow for Figma → ACF flexible-content layout → twig section scaffold

### Installing Skills

To make these skills available in your project, copy the skills directory:

```bash
cp -r vendor/tomorrow/wordpress-bootstrap/.claude .claude
```

Or add to your project's CLAUDE.md:

```markdown
## Available Skills

- `/bootstrap-migration` - Migrate WordPress/Timber themes to the bootstrap pattern
- `/timber-migration` - Migrate from Timber 1.x to Timber 2.x
- `/section-from-figma` - End-to-end workflow for Figma → ACF flexible-content layout → twig section scaffold
```

## Package Structure

- **Namespace:** `Tomorrow\`
- **Source directory:** `src/`

## Key Classes

- `Tomorrow\Bootstrap` - Main bootstrap class, extend this in your theme's `Site.php`
- `Tomorrow\Scripts` - Handles Vite manifest and asset enqueuing
- `Tomorrow\Search` - Search functionality helpers
- `Tomorrow\AdvancedForms` - Advanced Custom Fields form helpers

## Bootstrap Features

The `Bootstrap` class provides:
- Timber 2.x initialization
- Dotenv loading from `ABSPATH . '../.env'`
- Theme supports (title-tag, post-thumbnails, menus, custom-logo)
- Common Twig filters (`random`, `separate_slash`, `theme`)
- ACF options loaded to context
- SVG upload support
- XML-RPC disabled
- User API endpoints disabled

## Usage in Themes

```php
<?php

namespace Tomorrow;

require_once __DIR__ . '/vendor/autoload.php';

(new Site);
```

Where `Site` extends `Bootstrap`:

```php
<?php

namespace Tomorrow;

class Site extends Bootstrap
{
    public function __construct()
    {
        parent::__construct();
        // Theme-specific initialization
    }
}
```
