=== Shapely Companion ===
Contributors: colorlibplugins, silkalns
Tags: woocommerce, widgets, demo, companion, one page
Requires at least: 6.4
Requires PHP: 7.4
Tested up to: 7.2
Stable tag: 1.2.16
License: GPLv3 or later
License URI: http://www.gnu.org/licenses/gpl-3.0.html

Shapely Companion is a companion plugin for Shapely WordPress theme by Colorlib.com.
== Description ==

Shapely Companion is a companion for Shapely One Page WordPress theme by Colorlib.com. This plugin won't do anything for other free or premium WordPress themes and you need to download and install <a href="https://colorlib.com/wp/themes/shapely/" target="_blank">Shapely</a>. If you are having problems with Shapely theme or its companion plugin the fastest way to receive help is via our theme <a href="https://colorlib.com/wp/forums" target="_blank">support forum</a>.

This plugin will add necessary WordPress widgets and allow to import demo content which will help you to with website setup.

While Shapely is a great one page WordPress theme it might not be for everyone therefore you might want to check other free <a href="https://colorlib.com/wp/themes/" target="_blank">WordPress themes</a> that are created by Colorlib.

= Plugin Options =

* Creates required WordPress widgets to be used in theme
* Creates demo(dummy) content for widgets to make them easier to use and understand how they work
* Provides an option to import demo(dummy) content.

= About Colorlib =

Colorlib is the best and by far the most popular source for free and premium WordPress themes. Our themes has been downloaded over 1,5 million times and are used by developers, webmasters and regular users all over the world. We believe in open source and that's why we have made our themes free to use for private and commercial use.

= Further Reading =

If you are new to WordPress but are dedicated to <a href="https://colorlib.com/wp/how-to-make-a-website/" target="_blank" >make a website</a> on your own Colorlib is the right place to start. Usually the trickiest part is to choose the right hosting because all hosting providers are not equal. We have outlined the best <a href="https://colorlib.com/wp/wordpress-hosting/" target="_blank"> WordPress hosting</a> providers and we hope you'll find them useful.


== Installation ==

This section describes how to install the plugin and get it working.

1. Upload the whole contents of the folder `shapely-companion` to the `/wp-content/plugins/` directory
2. Activate the plugin through the 'Plugins' menu in WordPress dashboard
3. Enjoy using it :)


== Frequently Asked Questions ==

= What themes this plugin supports? =

Currently it works only with Shapely theme.

= Am I obligated to use it? =

You can still use Shapely theme without this plugin but you won't be able to import demo content and use theme specific widgets that you see on front page of theme demo.

== Changelog ==

= 1.2.16 =
* Security: the Video widget's background script now treats video and placeholder addresses as plain text. Before, someone who could write posts but not use raw HTML could run a script on a page that also showed an uploaded video.
* Security: Import Demo Content no longer publishes an existing draft, pending or private post whose address matches a demo page or post. It creates its own instead.
* The Parallax widget keeps an iframe only when the person saving it may use unfiltered HTML, the same rule WordPress applies to posts. Iframes you already saved still show until someone without that permission saves the widget.
* The Portfolio and Testimonial widgets leave out password-protected items. Their images and links were visible without the password.

= 1.2.15 =
* Cleared the remaining errors reported by the WordPress Plugin Check tool. Your widgets output the same markup as before.
* The plugin header now declares GPL-3.0-or-later, matching readme.txt and the bundled license file; it previously said GPL-2.0+.
* The Video widget saves its options with WordPress's own tag stripper, and the Vimeo placeholder ID and the dashboard news dates use WordPress-safe functions.

= 1.2.14 =
* Icon previews in the Features widget's settings are back. The plugin looked for Font Awesome in a folder the Shapely theme removed in 1.3.3; it now uses the theme's current copy.
* Icons picked in the Features and Video widgets now show on the front end with Shapely 1.3.4 to 1.3.6, which otherwise load only a reduced icon set.
* The Video widget's play and pause buttons use valid markup and are announced as "Play video" and "Pause video" by screen readers.
* The Page Title widget no longer crashes the page when the Shapely theme is not active, and the Contact widget leaves out its social icons instead of crashing.
* Running Import Demo Content more than once no longer creates duplicate Front Page, Blog and Sample Post entries. It reuses what an earlier import created, including imports done with older versions of the plugin.
* The demo import now reports a failure instead of claiming success when it receives an option it does not recognise or cannot create the front page.
* The imported Contact section uses a form that exists on your site (Kali Forms first, then Contact Form 7) instead of form #32 from the demo site, which showed a "form does not exist" warning.
* Importing the demo widgets on a new site no longer fills the debug log with PHP deprecation notices.
* Fixed a fatal error in the Recent Posts widget on a site with no published posts.
* Text in the Features, Parallax, Portfolio, Contact and Call for Action widgets no longer gains extra line breaks and spaces every time the widget is saved.
* The Contact widget's settings no longer start with "There are no options for this widget."
* The Social widget now saves its Left / Center / Right alignment (it always stayed centred), and its icon links are announced by name to screen readers.
* The Portfolio widget now keeps the portfolio type you picked; saving the widget again used to reset it to All Types.
* The Clients widget no longer logs a warning for every logo without a link, and skips empty logo slots.
* New Parallax widgets on sites in a language other than English get a working default image position.
* The "From our blog" Dashboard widget no longer logs two deprecation notices on every Dashboard visit.
* The Custom Portfolio Link box is back on project edit screens with Jetpack 13 and newer.
* The Contact widget no longer writes debugging lines to debug.log on every page view.
* The Menus screen no longer logs warnings for menu items whose linked page or post has been deleted.
* The plugin's scripts and styles now carry the plugin version, so browsers load the new files after an update instead of cached old ones.
* Tested with WordPress 7.2 and PHP 8.6.

= 1.2.13 =
* Stopped loading two stylesheets out of the Shapely theme's own directory. The plugin was pulling `assets/css/font-awesome.min.css` and the bundled Epsilon framework's stylesheet from wherever the theme happened to be installed -- both of which the theme has since removed, so both 404'd on the widgets and customizer screens. Font Awesome now points at the theme's current copy and only when it is actually present; the Epsilon stylesheet is gone along with the dead hooks that loaded it
* Font Awesome is no longer registered under the generic `font-awesome` handle, which could suppress another copy already on the page

= 1.2.12 =
* Fixed a fatal error that blanked the lower half of the front page when the Portfolio section was in use and the portfolio post type was not registered -- for example with Jetpack deactivated while portfolio posts remained in the database. wp_get_post_terms() returns a WP_Error in that situation, and because ! empty() is true for an object, implode() received it and raised a TypeError on PHP 8, truncating the page from that point down.
* The Portfolio and Testimonials widgets now render nothing when their post type is unregistered, instead of querying rows directly out of the database and producing items with broken taxonomy and permalinks.
* This surfaced in 1.2.11: the widget registration fix in that release meant the Portfolio widget renders on setups where the previous, broken Jetpack check had silently suppressed it -- which had been masking this fault.

= 1.2.11 =
* Security: the shapely_get_attachment_image and shapely_get_attachment_media AJAX actions were also registered for logged-out visitors (wp_ajax_nopriv_) with no nonce and no capability check, letting anyone resolve an arbitrary attachment ID to its URL and enumerate media attached to drafts and private posts. Both now require an authenticated user with the upload_files capability and a valid nonce.
* Fixed the Portfolio and Testimonials widgets silently disappearing on Jetpack 13 and newer. Registration was gated on Jetpack::is_module_active( 'custom-content-types' ), which now returns false even when the post types are registered and enabled, so both sections vanished from the demo homepage.
* Import Demo Content is now idempotent: it reuses the existing Front Page and Blog pages instead of creating duplicate front-page-2 / blog-2 pages each time it is run.
* Replaced the deprecated get_page_by_title() (deprecated in WordPress 6.2) in the demo importer.
* Fixed the Clients widget logo re-ordering breaking under jQuery 4, which removes jQuery.fn.bind().
* Fixed the Call for Action widget rendering an empty <a href=""></a> when no button was configured, and using esc_url_raw() for HTML output, which left ampersands unencoded in links with query strings.
* Committed the admin.js AJAX response handling that shipped in 1.2.10 but was never pushed to the repository.
* Tested against WordPress 7.0 and PHP 8.5.

= 1.2.10 =
* Fixed demo content import functionality
* Added proper error handling for failed imports
* Fixed contact form widget PHP warnings
* Added null checks for non-existent contact forms
* Improved AJAX response handling in admin.js
* Enhanced demo content with better sample posts
* Fixed frontpage template assignment during import
* Added detailed error logging for debugging

= 1.2.9 =
* Fixed compatibility with PHP 8.4
* Fixed broken demo content
* Improved widget alignment options
* Added better social menu integration
* Enhanced category widget functionality
* Updated Font Awesome to version 6

= 1.2.7 =
* Fixed: Sanitizations & Security

= 1.2.6 =
* Fixed demo images
* compatibility with jQuery 3.0

= 1.2.5 =

* Improved compatibility with Kali Forms plugin.

= 1.2.4 =

* Implemented milestone https://github.com/puikinsh/shapely/milestone/8?closed=1

= 1.2.2 =

* Implemented milestone https://github.com/puikinsh/shapely/milestone/6?closed=1
* Updated player.js Vimeo library
* Improved checks for JetPack exists

= 1.2.1 =

* Implemented milestone https://github.com/puikinsh/shapely/milestone/5

= 1.2.0 =

* Implemented milestone https://github.com/puikinsh/shapely/milestone/4

= 1.0.6 =
* Added Vimeo for Video Widget
* Changed images' path from demo importer.
* Fixed PHP error that occurs with lower PHP Versions.
* Integrated with Travis

= 1.0.5 =
* Updated demo content importer
* Allow html on title,description,buttons of Shapely Parallax Widget

= 1.0.3 =
* Updated escape functions to allow users to enter minimal HTML in textareas

= 1.0.2 =
* Various bug fixes.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 1.2.16 =
Security release. Closes a way for people who can write posts to run a script on pages with an uploaded background video, and stops Import Demo Content publishing drafts. Updating is recommended for all sites.

= 1.2.14 =
Fixes a fatal error in the Recent Posts widget on sites without posts, stops Import Demo Content creating duplicate pages and posts, and restores widget icons with current Shapely versions.

= 1.2.12 =
Fixes a fatal error that could blank the lower half of the front page when the Portfolio section is used without the portfolio post type registered. Recommended for anyone running 1.2.11.

= 1.2.11 =
Security release. Two AJAX endpoints were reachable by logged-out visitors and could be used to enumerate media URLs, including attachments on drafts and private posts. Updating is recommended for all sites.
