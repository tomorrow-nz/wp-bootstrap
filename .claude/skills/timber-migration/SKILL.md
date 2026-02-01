---
name: timber-migration
description: Migrate a WordPress/Timber theme from Timber 1.x to Timber 2.x. Use when upgrading legacy Timber themes to the modern Timber 2.0 API.
user-invocable: true
allowed-tools: Read, Write, Edit, Bash, Glob, Grep
---

# Timber 2.0 Migration

You are migrating a WordPress/Timber theme from Timber 1.x to Timber 2.x.

## Overview

Timber 2.x introduces significant API changes including:
- New static factory methods replacing constructors
- Property access replacing getter methods
- Namespace changes
- Deprecated helper functions

## Steps

### 1. Assess current Timber usage

Search for Timber 1.x patterns in PHP files:

```bash
grep -rn "TimberPost\|TimberImage\|TimberMenu\|TimberTerm\|TimberUser\|Timber::get_context\|Timber::get_pagination\|new Timber\\Post\|new Timber\\Image" --include="*.php" .
```

Search for deprecated patterns in Twig files:

```bash
grep -rn "\.get_link\|\.get_items\|\.get_children\|\.get_field\|\.get_thumbnail\|\.get_terms\|\.get_title" --include="*.twig" .
```

### 2. PHP File Changes

#### Post Objects

| Timber 1.x | Timber 2.x |
|------------|------------|
| `new TimberPost()` | `Timber::get_post()` |
| `new TimberPost($pid)` | `Timber::get_post($pid)` |
| `new Timber\Post()` | `Timber::get_post()` |
| `new Timber\PostQuery($args)` | `Timber::get_posts($args)` |

#### Context

| Timber 1.x | Timber 2.x |
|------------|------------|
| `Timber::get_context()` | `Timber::context()` |

#### Images

| Timber 1.x | Timber 2.x |
|------------|------------|
| `new TimberImage($id)` | `Timber::get_image($id)` |
| `new Timber\Image($id)` | `Timber::get_image($id)` |

#### Terms

| Timber 1.x | Timber 2.x |
|------------|------------|
| `new TimberTerm($id)` | `Timber::get_term($id)` |
| `new Timber\Term($id)` | `Timber::get_term($id)` |

#### Users

| Timber 1.x | Timber 2.x |
|------------|------------|
| `new TimberUser($id)` | `Timber::get_user($id)` |
| `new Timber\User($id)` | `Timber::get_user($id)` |

#### Menus

| Timber 1.x | Timber 2.x |
|------------|------------|
| `new TimberMenu('name')` | `Timber::get_menu('name')` |
| `new Timber\Menu('name')` | `Timber::get_menu('name')` |

#### Pagination

| Timber 1.x | Timber 2.x |
|------------|------------|
| `Timber::get_pagination()` | `$posts->pagination()` |

**Example migration:**

```php
// Before (Timber 1.x)
$context = Timber::get_context();
$context['posts'] = new Timber\PostQuery($args);
$context['pagination'] = Timber::get_pagination();

// After (Timber 2.x)
$context = Timber::context();
$context['posts'] = Timber::get_posts($args);
$context['pagination'] = $context['posts']->pagination();
```

### 3. Twig File Changes

#### Menu Items

| Timber 1.x | Timber 2.x |
|------------|------------|
| `menu.get_items` | `menu.items` |
| `item.get_link` | `item.url` |
| `item.get_children` | `item.children` |

**Example migration:**

```twig
{# Before (Timber 1.x) #}
{% for item in primary_navigation.get_items %}
    <a href="{{ item.get_link }}">{{ item.title }}</a>
    {% if item.get_children %}
        {% for child in item.get_children %}
            <a href="{{ child.get_link }}">{{ child.title }}</a>
        {% endfor %}
    {% endif %}
{% endfor %}

{# After (Timber 2.x) #}
{% for item in primary_navigation.items %}
    <a href="{{ item.url }}">{{ item.title }}</a>
    {% if item.children %}
        {% for child in item.children %}
            <a href="{{ child.url }}">{{ child.title }}</a>
        {% endfor %}
    {% endif %}
{% endfor %}
```

#### Post Properties

Most getter methods are replaced by direct property access:

| Timber 1.x | Timber 2.x |
|------------|------------|
| `post.get_field('name')` | `post.meta('name')` or `post.name` |
| `post.get_thumbnail()` | `post.thumbnail` |
| `post.get_terms()` | `post.terms()` |
| `post.get_title()` | `post.title` |
| `post.get_content()` | `post.content` |
| `post.get_preview()` | `post.excerpt()` |

**Note:** Direct property access like `post.link`, `post.title`, `post.content` works in both versions.

#### Image Properties

| Timber 1.x | Timber 2.x |
|------------|------------|
| `image.src` | `image.src` (unchanged) |
| `image.get_src()` | `image.src` |

### 4. Namespace Updates

If using fully qualified class names, update them:

```php
// Before
use Timber\Timber;

// The Timber class is typically used statically
Timber::context();
Timber::render();
Timber::get_post();
```

### 5. Run Search and Replace

Use these commands to find and fix common patterns:

```bash
# Find deprecated menu patterns in twig files
grep -rn "\.get_items\|\.get_link\|\.get_children" --include="*.twig" .

# Find deprecated post constructors in PHP files
grep -rn "new Timber\\Post\|new TimberPost\|new Timber\\PostQuery" --include="*.php" .

# Find deprecated context method
grep -rn "Timber::get_context\(\)" --include="*.php" .

# Find deprecated pagination
grep -rn "Timber::get_pagination" --include="*.php" .
```

### 6. Update composer.json

Ensure Timber 2.x is required:

```json
{
    "require": {
        "timber/timber": "^2.0"
    }
}
```

If using the `tomorrow/wordpress-bootstrap` package, Timber 2.x is included automatically.

### 7. Remove old Timber plugin

If Timber was previously installed as a WordPress plugin:

```bash
# Disable the old plugin
mv wp-content/plugins/timber-library wp-content/plugins/timber-library-disabled
```

### 8. Test

After migration:

1. Clear any caches (object cache, page cache)
2. Test all page templates
3. Verify navigation menus render correctly
4. Check pagination on archive pages
5. Verify custom fields display properly
6. Test any custom Twig filters or functions

## Common Issues

### Menu items showing empty hrefs

**Cause:** Using `item.get_link` instead of `item.url`

**Fix:** Replace all `item.get_link` with `item.url` in Twig files

### Navigation not rendering

**Cause:** Using `menu.get_items` instead of `menu.items`

**Fix:** Replace `primary_navigation.get_items` with `primary_navigation.items`

### Posts not loading

**Cause:** Using deprecated `new Timber\PostQuery()`

**Fix:** Replace with `Timber::get_posts($args)`

### Pagination not working

**Cause:** Using deprecated `Timber::get_pagination()`

**Fix:** Use `$posts->pagination()` on the PostCollection object

### "Class TimberPost not found"

**Cause:** Using legacy class aliases that are removed in Timber 2.x

**Fix:** Replace `TimberPost` with `Timber::get_post()`

## Reference

- [Official Timber 2.0 Upgrade Guide](https://timber.github.io/docs/v2/upgrade-guides/2.0/)
- [Timber 2.x Documentation](https://timber.github.io/docs/v2/)
