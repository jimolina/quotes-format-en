=== Quotes Format EN ===
Contributors: jimolina
Tags: quotes, wptexturize, typography, content, formatting
Requires at least: 5.0
Tested up to: 6.6
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Prevents WordPress from converting straight quotes into curly or angled quotes, while keeping all other typographic improvements.

== Description ==

By default, WordPress uses the `wptexturize` function to transform straight quotes (" ") into curly quotes (“ ” or « » depending on the site language).  
This plugin automatically keeps straight quotes untouched while preserving all other typographic enhancements, such as:

* `...` → … (ellipsis)
* `--` → – (en dash), `---` → — (em dash)
* `(c)` → ©, `(r)` → ®, `(tm)` → ™
* Smart apostrophes in contractions and possessives

Ideal for websites that require consistent straight quotes in Spanish (or any other language), while still benefiting from WordPress’s text formatting improvements.

No configuration required — just activate the plugin and it works immediately.

== Installation ==

1. Upload the plugin folder to the `/wp-content/plugins/` directory, or install it directly from the WordPress admin panel.
2. Activate the plugin through the **Plugins** menu in WordPress.
3. Done! Your content will now display straight quotes without curly/angled transformations.

== Frequently Asked Questions ==

= Does this plugin remove all of wptexturize? =  
No. Only the conversion of straight quotes into curly/angled quotes is disabled. All other enhancements (ellipsis, dashes, symbols) remain active.

= Will it affect the WordPress admin/editor? =  
No. The plugin only affects frontend output (`the_content`), so the editing experience remains the same.

= Can I use this plugin on non-English sites? =  
Yes. It is especially useful for Spanish sites where WordPress normally uses « » as quotes. The plugin ensures straight quotes are preserved.

== Screenshots ==
1. Example of a post before activating the plugin (quotes are converted to « »).
2. Example of the same post after activating the plugin (quotes remain " ").

== Changelog ==

= 1.0.0 =
* Initial release
* Keeps straight quotes in frontend output
* Preserves all other wptexturize improvements

== Upgrade Notice ==

= 1.0.0 =
First stable release. No configuration required.
