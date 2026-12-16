# Tomorrow WordPress Bootstrap

This Composer package extends the functionality of `timber/timber` by bootstrapping essential functions and configurations commonly used within a WordPress theme. It streamlines theme development by automating key tasks, such as loading environment variables, setting up Timber contexts, and applying custom Twig filters.

## Installation

To install this package, run the following command using Composer:

```bash
composer require tomorrow/wp-bootstrap
```

## Usage

Once installed, include this package in your theme's `functions.php` file to automatically initialize the main functionality:

```php
<?php

use Tomoorrow\Bootstrap;

// Load Composer's autoloader
require_once get_template_directory() . '/vendor/autoload.php';

// Load the main site class instance
new Bootstrap();
```

## Configuration

While the `Tomorrow\Bootstrap` package works out-of-the-box, you can customize its behavior by extending the class and methods.

### Environment Variables

The package looks for a `.env` file located outside the WordPress directory (one level above `ABSPATH`). If found, it loads the environment variables automatically. Use $_ENV to access these variables in your theme.

### Retailer Portal

Shopping centre sites call `Retailer::init()` in their `Site` class for the retailer role, the portal redirect, and linking offers and jobs to a store. It does nothing unless the site's `.env` has:

```
ENABLE_MERCHANT=true
```

It is off by default, so set this on a site that uses the portal before updating the package there.

### Twig Filters

Custom Twig filters can be added or modified by extending the `add_to_twig()` method.

## Claude Code Skills

This package includes Claude Code skills for automated migration:

- `/bootstrap-migration` - Migrate WordPress/Timber themes to the bootstrap pattern
- `/timber-migration` - Migrate from Timber 1.x to Timber 2.x

To install the skills in your project:

```bash
cp -r vendor/tomorrow/wordpress-bootstrap/.claude .claude
```

Then use `/bootstrap-migration` or `/timber-migration` in Claude Code to run the migrations.

## Contributing

Contributions are welcome! If you have an idea for improving this package or find a bug, feel free to submit a pull request or open an issue on GitHub.

### Steps to Contribute

1. Fork the repository.
2. Create a new branch for your feature or bugfix.
3. Write your code, along with tests if applicable.
4. Submit a pull request with a clear description of your changes.

## License

This package is licensed under the [MIT license](LICENSE)