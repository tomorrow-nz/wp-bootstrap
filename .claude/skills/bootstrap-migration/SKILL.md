---
name: bootstrap-migration
description: Migrate a WordPress/Timber theme to use the tomorrow/wordpress-bootstrap package with PSR-4 autoloading. Use when refactoring legacy Timber themes to the modern bootstrap pattern.
user-invocable: true
allowed-tools: Read, Write, Edit, Bash, Glob, Grep
---

# WordPress Bootstrap Migration

You are migrating a WordPress/Timber theme to use the `tomorrow/wordpress-bootstrap` package with PSR-4 autoloading.

## Steps

### 1. Assess the current theme structure

Read `functions.php` and list files in the `includes/` directory (or similar) to understand what needs migrating.

### 2. Update composer.json

Create or update `composer.json` in the theme directory:

```json
{
    "name": "tomorrow/theme-name",
    "type": "project",
    "autoload": {
        "psr-4": {
            "Tomorrow\\": "inc/"
        }
    },
    "require": {
        "tomorrow/wordpress-bootstrap": "^1.1"
    },
    "config": {
        "allow-plugins": {
            "composer/installers": true
        }
    }
}
```

Note: The bootstrap already includes `vlucas/phpdotenv` and `timber/timber` - do not add them separately.

### 3. Rename includes directory

```bash
mv includes inc
```

### 4. Rename files to PSR-4 conventions

Rename all PHP files in `inc/` to PascalCase:
- `api.php` → `Api.php`
- `cms.php` → `Cms.php`
- `scripts.php` → `Scripts.php`

### 5. Refactor files to classes

**Important:** Do NOT create a `Scripts.php` class in the theme - it will shadow the bootstrap's Scripts class and break manifest loading. Add any custom script loading to Site.php instead.

Convert each procedural file to a namespaced class with a static `init()` method:

```php
<?php

namespace Tomorrow;

if ( ! defined( 'ABSPATH' ) ) exit;

class ClassName
{
    public static function init()
    {
        add_action( 'hook_name', [ self::class, 'methodName' ] );
    }

    public static function methodName()
    {
        // Implementation
    }
}
```

### 6. Create Site.php

Create `inc/Site.php` extending `Bootstrap`:

```php
<?php

namespace Tomorrow;

use Timber\Timber;

if ( ! defined( 'ABSPATH' ) ) exit;

class Site extends Bootstrap
{
    public function __construct()
    {
        parent::__construct();

        // Initialize theme classes
        Api::init();
        Cms::init();

        add_filter( 'timber/context', [ $this, 'add_to_context' ] );
    }

    public function add_to_context( $context )
    {
        $context = parent::add_to_context( $context );

        $context['primary_navigation'] = Timber::get_menu( 'Primary Navigation' );
        $context['footer_navigation'] = Timber::get_menu( 'Footer Navigation' );

        return $context;
    }
}
```

### 7. Simplify functions.php

Replace with minimal bootstrap:

```php
<?php

namespace Tomorrow;

require_once __DIR__ . '/vendor/autoload.php';

(new Site);
```

The bootstrap handles:
- Timber initialization
- Dotenv loading from `ABSPATH . '../.env'`
- Theme supports
- Common Twig filters
- ACF options context

### 8. Update Timber syntax for v2.x

Update all template files:

| Timber 1.x | Timber 2.x |
|------------|------------|
| `Timber::get_context()` | `Timber::context()` |
| `new TimberPost()` | `Timber::get_post()` |
| `new TimberMenu('name')` | `Timber::get_menu('name')` |
| `Timber::get_pagination()` | `$posts->pagination()` |

Search for files needing updates:
```bash
grep -rl "TimberPost\|TimberMenu\|get_context" *.php
```

### 9. Remove old Timber plugin

Deactivate and remove/rename `timber-library` plugin:
```bash
mv wp-content/plugins/timber-library wp-content/plugins/timber-library-disabled
```

### 10. Run Composer

```bash
composer update
```

### 11. Environment Variables

Create `.env` file one level above the WordPress public directory:
```
/project-root/
├── .env          ← Environment variables here
└── public/       ← WordPress installation
    └── wp-content/
        └── themes/
            └── your-theme/
```

### 12. Test

Verify the site loads and all functionality works.

## What the Bootstrap Provides

- Timber 2.x with Twig
- Dotenv loading from `ABSPATH . '../.env'`
- Script/style enqueuing with Vite manifest support
- Common Twig filters (`random`, `separate_slash`, `theme`)
- Theme supports (title-tag, post-thumbnails, menus, custom-logo)
- ACF options loaded to context
- SVG upload support
- XML-RPC disabled
- User API endpoints disabled
