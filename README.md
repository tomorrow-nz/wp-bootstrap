# Tomorrow WordPress Bootstrap

This Composer package extends the functionality of `timber/timber` by bootstrapping essential functions and configurations commonly used within a WordPress theme. It streamlines theme development by automating key tasks, such as loading environment variables, setting up Timber contexts, and applying custom Twig filters.

## Table of Contents

- [Installation](#installation)
- [Usage](#usage)
- [Features](#features)
- [Configuration](#configuration)
- [Contributing](#contributing)
- [License](#license)

## Installation

To install this package, run the following command using Composer:

```bash
composer require tomorrow/wordpress-bootstrap
```

Ensure that `timber/timber` is also installed as a dependency:

```bash
composer require timber/timber
```

## Usage

Once installed, include this package in your theme's `functions.php` file to automatically initialize the main functionality:

```php
<?php

// Load Composer's autoloader
require_once get_template_directory() . '/vendor/autoload.php';

// Bootstrap the theme with Timber and other configurations
Tomorrow\Bootstrap::init();
```

### How It Works

This package automatically loads and configures various functionalities that are typically used in WordPress themes, such as theme support options, environment variables, Timber context setup, and more.

## Features

The `Tomorrow\Bootstrap` class provides the following features:

1. **Environment Variables Loading**: Automatically loads environment variables from a `.env` file located outside the WordPress directory if it exists.

2. **Theme Supports**: Adds support for common WordPress features, including:
    - `title-tag` for managing document titles.
    - `post-thumbnails` for featured images.
    - `menus` for enabling navigation menus.
    - `custom-logo` for allowing customization of the site logo.
    - Excerpt support for pages.

3. **Advanced Custom Fields (ACF) Integration**:
    - Automatically registers a Google Maps API key for ACF Maps.

4. **Timber Context**:
    - Adds essential data to the global Timber context, including menus and site options.

5. **Custom Twig Filters**:
    - Adds custom Twig filters like `random`, `separate_slash`, and `theme`.

6. **API Restrictions**:
    - Disables access to the Users endpoint in the REST API for security.

7. **File Upload Enhancements**:
    - Allows SVG uploads by adding MIME type support.

## Configuration

While the `Tomorrow\Bootstrap` package works out-of-the-box, you can customize its behavior by overriding specific methods or modifying the source code as needed. 

### Environment Variables

The package looks for a `.env` file located outside the WordPress directory (one level above `ABSPATH`). If found, it loads the environment variables automatically.

### Timber Context

You can modify the global context provided to Timber by extending the `add_to_context()` method in the `Tomorrow\Bootstrap` class.

### Twig Filters

Custom Twig filters can be added or modified by extending the `add_to_twig()` method.

## Contributing

Contributions are welcome! If you have an idea for improving this package or find a bug, feel free to submit a pull request or open an issue on GitHub.

### Steps to Contribute

1. Fork the repository.
2. Create a new branch for your feature or bugfix.
3. Write your code, along with tests if applicable.
4. Submit a pull request with a clear description of your changes.

## License

This package is licensed under the [MIT license](LICENSE).

---

This package is designed to simplify the setup and configuration of Timber within WordPress themes, allowing developers to focus on building beautiful and functional websites more efficiently.