=== Make Paths Relative ===
Contributors: sasiddiqui
Tags: relative links, relative paths, relative urls, migration, remove domain
Requires at least: 4.7
Tested up to: 7.2
Requires PHP: 5.6
Stable tag: 2.1.1
License: GPLv3
License URI: https://www.gnu.org/licenses/gpl-3.0.html

Turn your site's absolute URLs into relative paths, so links and assets keep working on any domain.

== Description ==

Make Paths Relative removes your site's domain from URLs on the front end. A link to `https://example.com/about/` becomes `/about/`, so the page works the same on `example.com`, `staging.example.com` or a local copy.

Choose what to change:

* **Body content**: links, images, inline styles and scripts inside the `<body>` tag.
* **Scripts**: the `src` of scripts WordPress loads.
* **Stylesheets**: the `href` of stylesheets WordPress loads, and the theme's stylesheet directory URL.

By default only the site's own address is removed. You can list other domains, one per line, to treat them as internal too. Links to any other site are never changed.

= Features =

* Works on the front end only. Admin pages and feeds keep full URLs.
* Removes a domain only when it is the start of a complete URL, never from inside a longer hostname or path.
* Handles plain and JSON-escaped URLs (`https:\/\/example.com\/`).
* Lists several internal domains, including a subdirectory such as `example.com/blog`.
* Turns everything on at activation with one filter.

== Installation ==

= From within WordPress =

1. Go to **Plugins > Add New**.
2. Search for "Make Paths Relative".
3. Install and activate it.

= Manually =

1. Upload the `make-paths-relative` folder to `/wp-content/plugins/`.
2. Activate the plugin in **Plugins**.

= After activation =

1. Go to **Make Paths Relative > Settings**.
2. Leave **Define Site Addresses** blank to use the site's address, or list your domains without `http://` or `https://`, one per line.
3. Tick **Body Content**, **Script(s) under head tag** and **Stylesheet(s) under head tag** as needed, then save.

== Frequently Asked Questions ==

= Where are the settings? =

In the admin menu under **Make Paths Relative > Settings**. Only users who can activate plugins see it.

= Which URLs are changed? =

Only URLs that start with one of your internal domains, with `http://`, `https://` or `//` in front. All other URLs stay as they are.

= Something looks broken. How do I turn it off? =

Untick every option in **Make Paths Relative > Settings** and save, or deactivate the plugin. Clear your page cache afterwards.

= Can I turn everything on without visiting the settings? =

Yes. Add this filter before you activate the plugin, for example in your theme's `functions.php` or a must-use plugin:

`add_filter( 'make_paths_relative_activate_all', '__return_true' );`

On activation it turns on body content, scripts and stylesheets for the site's own address. It only runs at activation; after that, change the options in the settings.

== Changelog ==

= 2.1.1 - December 7, 2026 =

* Security:
  * Fixed a stored Cross-Site Scripting (XSS) issue (CVE-2026-135635) where removing the domain from body content could turn a crafted URL into a `javascript:` URL. Domains are now only removed when they form a complete URL prefix.
  * Added a capability check and stricter sanitization when saving the settings.
  * Escaped all output on the admin pages.
* Bugs:
  * Domains are no longer removed from inside longer hostnames (e.g. `example.com.other.com`) or paths.
  * Body content no longer gets a literal `\n` before a digit that starts a line ([#16](https://github.com/yasglobal/make-paths-relative/issues/16)).
* Enhancements:
  * Translations now load from WordPress.org language packs, so the plugin no longer calls `load_plugin_textdomain()`.
  * Raised the minimum WordPress version to 4.7, which the plugin already needed.

= 2.1.0 - July 11, 2024 =

* Bugs:
  * Fixed an issue where replacements using \n or $n weren't working correctly.
* Feature Additions:
  * You can now include slashes in hostnames, giving you more flexibility.
  * For improved security, plugin can no longer be used on the admin dashboard.
  * We've enhanced how relative escaped URLs are handled within the body content.
  * Add functionality to relative WordPress stylesheet directory URIs.

= 2.0.0 - June 28, 2024 =

* Security Enhancement:
	* Implemented a nonce mechanism to safeguard page updates, preventing unauthorized modifications.
* Feature Additions:
	* Define multiple domains to be act as relative.
	* Enhanced content control by allowing removal of specific domains from the entire HTML body tag.

= Earlier versions =

  * For the changelog of earlier versions, please refer to the separate changelog.txt file.
