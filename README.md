# Make Paths Relative

![Make Paths Relative](https://raw.githubusercontent.com/yasglobal/make-paths-relative/master/.github/assets/banner.png)

Turn your site's absolute URLs into relative paths, so links and assets keep working on any domain.

[![WordPress.org version](https://img.shields.io/wordpress/plugin/v/make-paths-relative)](https://wordpress.org/plugins/make-paths-relative/)
[![CI](https://github.com/yasglobal/make-paths-relative/actions/workflows/ci.yml/badge.svg)](https://github.com/yasglobal/make-paths-relative/actions/workflows/ci.yml)
[![License](https://img.shields.io/github/license/yasglobal/make-paths-relative)](license.txt)
[![Downloads](https://img.shields.io/wordpress/plugin/dt/make-paths-relative)](https://wordpress.org/plugins/make-paths-relative/advanced/)

[WordPress.org](https://wordpress.org/plugins/make-paths-relative/) · [Support forum](https://wordpress.org/support/plugin/make-paths-relative/) · [Packagist](https://packagist.org/packages/yasglobal/make-paths-relative)

## How it works

Make Paths Relative removes your site's domain from URLs on the front end. A link to `https://example.com/about/` becomes `/about/`, so the page works the same on `example.com`, `staging.example.com` or a local copy.

| Option | What it changes |
|---|---|
| **Body Content** | Links, images, inline styles and scripts inside `<body>` |
| **Script(s) under head tag** | The `src` of scripts WordPress loads |
| **Stylesheet(s) under head tag** | The `href` of stylesheets WordPress loads, and the theme's stylesheet directory URL |

A domain is removed only when it starts a complete URL (`http://`, `https://` or `//` followed by the domain and `/`, `?`, `#` or a quote). Links to other sites, admin pages and feeds keep full URLs.

## Quick start

1. Go to **Make Paths Relative > Settings**.
2. Leave **Define Site Addresses** blank to use the site's address, or list your domains without `http(s)://`, one per line.
3. Tick the options you want and save.

## Features

- Front end only; admin pages and feeds are never changed.
- Several internal domains, including a subdirectory such as `example.com/blog`.
- Plain and JSON-escaped URLs (`https:\/\/example.com\/`).
- Never removes a domain from inside a longer hostname or path.
- One filter turns everything on at activation.

## Requirements

WordPress 4.7+ and PHP 5.6+.

## Installation

- **WordPress:** Plugins > Add New, search for "Make Paths Relative".
- **Composer (Packagist):** `composer require yasglobal/make-paths-relative`
- **Composer (WPackagist):** `composer require wpackagist-plugin/make-paths-relative`

## Configuration in code

| Filter | Purpose |
|---|---|
| `make_paths_relative_activate_all` | Return `true` to turn on body content, scripts and stylesheets when the plugin is activated |

Add it before activating, for example in your theme's `functions.php` or a must-use plugin:

```php
add_filter( 'make_paths_relative_activate_all', '__return_true' );
```

It only runs at activation; after that, change the options in the settings.

## Troubleshooting

- **Something looks broken:** untick every option in the settings and save, or deactivate the plugin. Settings are kept.
- **Changes don't show:** clear your page, host and CDN caches.
- **A URL is not changed:** check that its domain is listed exactly in **Define Site Addresses**, without `http(s)://`.

More answers in the [FAQ](https://wordpress.org/plugins/make-paths-relative/#faq).

## Development

Requirements: PHP 7.4+ and Composer for the tooling (the plugin runs on PHP 5.6+), Node 22.13+, and Docker for the PHPUnit tests.

```bash
composer install
npm ci
```

| Command | What it does |
|---|---|
| `composer lint` | PHP coding standards (WPCS, PHPCompatibility) |
| `composer format` | Fix coding standards automatically |
| `composer analyse` | PHPStan |
| `npm run lint` | Stylelint and ESLint |
| `npm run build` | Minify `assets/css/*.css` |
| `npm run env:start` | Start WordPress in Docker with `@wordpress/env` |
| `npm run test:php` | PHPUnit integration tests (needs `env:start`) |
| `node ../brand-kit/bin/images.mjs .` | Render the WordPress.org icons and banners, the README banner and the GitHub social preview from `design/symbol.svg` and `.brand-kit.json` (see [brand-kit](https://github.com/trunkcode/brand-kit/blob/main/docs/images.md)). |

CI runs through the shared workflows in [wp-plugin-tools](https://github.com/samiahmedsiddiqui/wp-plugin-tools), configured in `.wp-plugin-tools.json`: coding standards, PHPStan, stylelint, ESLint, a check that the minified CSS is up to date, PHPUnit and Plugin Check. Every pull request gets a WordPress Playground preview button. Publishing a GitHub release deploys to WordPress.org.

## Bug reports

Bug reports are welcome in [GitHub issues](https://github.com/yasglobal/make-paths-relative/issues). For questions and help, please use the [support forum](https://wordpress.org/support/plugin/make-paths-relative/).

## Author

[Sami Ahmed Siddiqui](https://www.linkedin.com/in/sami-ahmed-siddiqui/)

## License

GPLv3 or later.
