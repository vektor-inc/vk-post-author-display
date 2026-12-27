=== VK Post Author Display ===
Contributors: kurudrive,dswebstudio,mypacecreator,gatespace,hnle,catherine8007,rickaddison7634
Donate link:
Tags: post,author
Requires at least: 5.3
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.28.4
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Display to Post Author Information Box on bottom of the contents.

== Description ==

Display to Post Author Information Box on bottom of the contents.

== Installation ==

1. Upload `plugin-name.php` to the `/wp-content/plugins/` directory
1. Activate the plugin through the 'Plugins' menu in WordPress

== Frequently asked questions ==


== Screenshots ==

1. Display to post author information with latest entries box on bottom of the contents.
2. user information edit page.
3. You can edit "Post author box title","Post list box title","Display post thumbnail image" and more...

== Changelog ==

[ New Feature ] Add a setting to use the profile picture as the WordPress avatar (Avatar block, comments and admin screen) instead of Gravatar.

= 1.28.4 =
[ Other ] Updated "Tested up to" to WordPress 7.2.

= 1.28.3 =
[ Spec Change ] Show the post type slug after each post type name in the "Display post types" setting on the settings screen.
[ Security Fix ] Strengthen validation of category/tag color codes. Invalid 3/6-digit hex values now fall back to the default color instead of being saved as-is, and the validation is now actually applied on save. The color value is also properly escaped wherever it is displayed.
[ Security Fix ] Add a permission check and input sanitization when saving the category/tag color, so that only users who can edit the term can change it.
[ Security Fix ] Add permission checks and input sanitization when saving the profile picture and the "Don't display post author" setting. Add input sanitization when detecting the post type on admin screens.
[ Security Fix ] Improve handling of password-protected content, output escaping, and admin screen detection in the bundled shared library.
[ Security Fix ] Update vektor-inc/vk-admin from 0.8.1 to 0.8.3 to improve output escaping on the settings page and the dashboard widget, and update the Vektor,Inc. logo image shown below the banners.

= 1.28.2 =
[ Bug Fix ] Update vektor-inc/font-awesome-versions from 0.7.5 to 0.7.6, fixing Font Awesome icons not displaying in some server environments (e.g. AWS Bitnami)

= 1.28.1 =
[ Bug Fix ] Fix "Array to string conversion" and undefined REQUEST_URI warnings from the shared template tag functions when running under WP-CLI/cron or together with VK All in One Expansion Unit.
[ Bug Fix ] Fix a fatal error that could occur when this plugin and VK All in One Expansion Unit bundle different versions of the shared template tag package.
[ Design Bug Fix ] Fix excessive spacing between social icons caused by the Lightning theme's global icon margin being added on top of the plugin's own margin.

= 1.28.0 =
[ New Feature ] Add GitHub, Bluesky and Threads social icons.
[ Spec Change ] Update vektor-inc/font-awesome-versions from 0.7.2 to 0.7.5
[ Spec Change ] Migrate meta box to block editor native sidebar panel for WordPress 7.0 RTC (Real-Time Collaboration) compatibility.
[ Bug Fix ] Add aria-label and rel="noopener noreferrer" to social icon links so screen readers can identify each link (WCAG 2.1 AA 2.4.4).
[ Bug Fix ] Fix an issue where the pad-editor-panel script was loaded on the widget editing screen, causing a PHP notice about wp-editor.
[ Bug Fix ] Fix an issue on the settings screen where admin styles and scripts were sometimes not applied after an update due to caching.
[ Bug Fix ] Fix the left side navigation being cut off on the settings screen while a notice was displayed.

= 1.27.1 =
[ Specification Change ] Add Requires PHP: 7.4

= 1.27.0 =
[ Add function ] Add option to load CSS when using shortcode on pages outside selected post types.

= 1.26.2 =
[ Other ] compatible for Font Awesome 7.1.0

= 1.26.1 =
[ Bug fix ] Fix website icon display in social icons.
[ Bug fix ] Fix profile image when reset.
[ Bug fix ] Fix link to FontAwesome icon list to correctly point to the free icons page.

= 1.26.0 =
[ Specification Change ] Add short cord pad_social_icons
[ Specification Change ] CSS Refactoring
[ Bug fix ] Fix a link error that occurs when an X URL is entered.

= 1.25.1 =
[ Bug fix ] Fix profile image warning.

= 1.25.0 =
[ Add function ] Add a feature that allows specifying the tag.

= 1.24.1 =
[ Specification Change ] Fix Twitter icon to X icon

= 1.24.0 =

[ Specification Change ] Update Font Awesome 6.4.2 ( Supports the icon font of X )

= 1.23.0 =

[ Specification Change ] Change the date format to match the specified format in WordPress.

= 1.22.2 =

[ Specification Change ] CSS Update and Cope with theme X-T9 BG Dark
[ Other ] Update VK Admin 0.4.0

= 1.21.2 =

[ Bug fix ] Fix admin setting page layout bug ( VK Admin 2.6.0 )

= 1.21.1 =

[ Bug fix ] Fix admin setting page layout bug ( VK Admin 2.5.0 )

= 1.21.0 =

[ Other ] Update admin setting page library 2.4.0

= 1.20.4 =

[ Bug Fix ] cope with WordPress 6.0 

= 1.20.3 =

[ Bug Fix ] Fix load Font Awesome Files on WordPress.com

= 1.20.2 =

[ Other ] Update Vektor Font Awesome lib 0.3.3 -> 0.4.0

= 1.20.1 =

[ Other ] Update Vektor Font Awesome lib 0.2.0 -> 0.3.3

= 1.20.0 =

[ Other ] cope with Font Awesome 6.1

= 1.19.0 =

[ Other ] cope with Font Awesome 6

= 1.18.9 =

[ Bug fix ] cope with 5.9

= 1.18.8 =

version only

= 1.18.7 =

[ Specification Change ] Update VK Admin Library

= 1.18.6 =

[ Specification Change ] Update VK Admin Library

= 1.18.5 =

[ Specification Change ] Update VK Admin Library

= 1.18.4 =

[ Specification Change ] Update VK Admin Library

= 1.18.3 =

[ Specification Change ] Load Term Color on init

= 1.18.2 =

[ Specification Change ] equeue css on author archive.

= 1.18.1 =

[ Specification Change ] equeue css on author archive.

= 1.18.0 =

[ Specification Change ] Dashboard information adjustment.

= 1.17.1 =

[ Specification Change ] Change margine of Post Author Display Area 

= 1.17.0 =

[ Specification Change ] Change Logic of displaing Banner.

= 1.16.0 =

[ Specification Change ] Change thumbnail html and design tuning

= 1.15.0 =

[ Specification Change ] Auto thumbnail crops

= 1.14.4 =

[ bug fix ] Text post list font awesome icon bug on other themes

= 1.14.3 =

[ bug fix ] add term texonomy exclude filter 

= 1.14.2 =

[ other ] add term texonomy exclude filter

= 1.14.1 =

[ bug fix ] Cope with vk content widget

= 1.14.0 =

[ Add filter ] CSS export post type filter

= 1.13.0 =

* Add short code [pad]

= 1.12.1 =

* term color library update

= 1.12.0 =

* add VK Job Posting Manager Banner to Admin dashboard

= 1.11.0 =

* add amazon icon

= 1.10.0 =

* add Contact and WordPress icon

= 1.9.1 =

* Bug fix

= 1.9.0 =

* Support to custom post types

= 1.8.4 =

* term color class update

= 1.8.3 =

* [bug fix] Fatal error: Uncaught Error: Call to undefined function vkExUnit_get_common_options()

= 1.7.0 =

* Font Awesome Version 5 compatible

= 1.6.0 =

* Remove languages files

= 1.3.6 =

* [ Bug fix ] Save php notice

= 1.3.5 =

* [ Bug fix ] thumbnail image

= 1.3.4 =

* [ Bug fix ] thumbnail image

= 1.3.0 =

* [ Add function ] Select Hide.

= 1.2.3 =

* [ Design tuning ] Edit Term Color padding.

= 1.2.1 =

* [ Bug fix ] Term Color edit page text-domain error
* [ Bug fix ] Author url don'n displayed

= 1.2.0 =

* Add Original Picture upload
* Add Profile Picture style
* Add filter display post types

= 1.1.0 =

* Change Setting Page UI

= 1.0.0 =

* Add SNS icons
* Category color support
* Design tuning

= 0.3.3.0 =

* Add author link

= 0.3.2.3 =

* Change author url

= 0.3.2.0 =

* Add Original thumbnail size

= 0.3.1.4 =

* Layout tuning & add screenshots

= 0.3.1.0 =

* Add filter at css file path

= 0.3.0.3 =

* Layout Bug fix

= 0.3.0.0 =

* Show Thumbnail and select show-hide thumbnail

= 0.2.0.0 =

* Show Latest entries & twitter link

= 0.1.1 =

* display only single.php

= 0.1.0 =

* beta version first release.

== Upgrade notice ==

Nothing.

== Arbitrary section 1 ==
