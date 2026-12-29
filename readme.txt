===  CodeBard's Patron Button and Widgets for Patreon ===
Author URI: https://codebard.com/?utm_content=cb_p6_readme_author_uri&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin
Plugin URI: https://codebard.com/patreon-button-and-plugin-for-wordpress?utm_content=cb_p6_readme_plugin_uri&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin
Contributors: CodeBard
Donate link: https://codebard.com/donate?utm_content=cb_p6_readme_donate_link&utm_medium=patron_button_and_widgets_plugin&utm_campaign=patron_button_widgets_plugin&utm_term=&utm_source=wp_admin
Tags: patreon, ko-fi, buy me a coffee, donate button, crowdfunding
License: GPLv2 or later
Requires at least: 4.0
Tested up to: 7.2
Stable Tag: 2.3.7

Add Patreon, Ko-fi, Buy Me a Coffee buttons, blocks and widgets to your content, pages, sidebars and block themes. Upgrade to Member Plugin Pro for 7 new monetization methods, Patreon sync, on-site memberships and private podcasts.

== Description ==

This free plugin allows you to add a Patreon Button under the content to have your users to become your patrons on Patreon easily. It also provides two customizable widgets and blocks that you can use in your sidebar, in your pages and anywhere in block themes. It also allows you to add Ko-fi and Buy Me a Coffee buttons, widgets and blocks in the same way.

The buttons, widgets and blocks blend in with your theme seamlessly. You can use the new Patreon button, either of the original Patreon buttons, or upload your own button image. The new Patreon button uses the official Patreon logo lockup from Patreon's Brand Kit, used unaltered in accordance with Patreon's Brand Guidelines (https://www.patreon.com/brand). You can also choose different styles for Ko-fi, Buy Me a Coffee buttons. Or also add a custom support URL from the Providers tab in plugin settings. A 'Show Patreon Button' setting lets you hide the Patreon buttons while keeping buttons for other support platforms visible. The background color of the new Patreon button can also be selected (white by default).

You can customize the call to action text over the buttons or turn them on/off, as well as use your own call to action text. You can disable the Buttons under content if you wish to use only the Widgets as well.

You can enter the default account to be used in buttons in plugin options page.

In addition, all authors will be able to add their own Patreon username in their profile to be used for the Buttons, so the Buttons showing under their posts as well as the Author Widget in sidebar will go to their Patreon profile. This feature can be disabled if you wish, from plugin settings, with “Force Site Button instead of Author” option.

Upgrade to the premium version, Member Plugin Pro, to use 7 monetization methods that are not available on patreon.com, add on-site memberships & payments and private podcasting to your WordPress site, along with new button and widget options that help you increase your patrons and pledges. Check it out below:

https://codebard.com/member-plugin-pro?utm_content=cb_p6_readme_pro_link_in_description&utm_medium=patron_button_and_widgets_plugin&utm_campaign=member_plugin_pro&utm_term=&utm_source=wp_admin

== External services ==

This plugin generates hyperlinks to Patreon, Ko-fi, Buy Me a Coffee and your custom URLs to allow your visitors to become your patrons or supporters. This is the core purpose of the plugin.

When you configure your Patreon username in the plugin settings, the plugin constructs standard HTML links pointing to your Patreon profile page (https://www.patreon.com/yourusername). These links are displayed under your post content and in sidebar widgets. No data is sent to Patreon by the plugin itself — the links are simply rendered as clickable URLs that your visitors can follow to visit your Patreon page.

The plugin's admin dashboard also contains static links to the developer's website (codebard.com) for support documentation, addon information, and premium features. Clicking these links will take you to the developer's website. No data is transmitted to the developer's website by the plugin.

---------------------------

After install, activate the plugin, and that’s it.

You should fill in the Site Patreon Account in plugin settings page. This is the Patreon account which will be used for buttons for any user who did not put their Patreon account in their profile on your site.

You will find the two widgets you can use in your Appearance -> Widgets section. Widgets are customizable

== Installation ==

1. Activate the plugin
2. A "Patron Button & Widgets" menu item will be added to your WordPress Admin Menu
3. At least visit this menu -> quickstart and fill in the "Site/Admin Patreon Account" field with the username/slug you entered to "Personal Patreon url" field in your Patreon Profile. This will be the default Patreon user for all buttons.
4. Done.
5. You can find two widgets in Appearance -> Widgets. 
6. You can find other providers in the 'Providers' tab. 
7. All authors will receive a profile field for Patreon. If they fill in this field in the same manner for themselves like in step #3, then their own personal Patreon account will be used in their buttons instead of Site's.

== Frequently Asked Questions ==

= How can I report security bugs? =

You can report security bugs through the Patchstack Vulnerability Disclosure Program. The Patchstack team help validate, triage and handle any security vulnerabilities. [Report a security vulnerability.](https://patchstack.com/database/vdp/patron-button-and-widgets-by-codebard)

== Screenshots ==

1. Patron Button for Posts
2. New Patreon button, Ko-fi and Buy Me a Cofee Buttons
3. Patron Button Widget for Site
4. Patron Button Widget for Author
5. Quick Start easy settings page


== Upgrade Notice ==

= 2.3.7 =

* Incremented version and stable tag to force mistakenly updated 2.3.6 installations to upgrade to the fixed version

= 2.3.6 =

* Fixed: Fatal error caused by the missing `providers.php` file in the WordPress.org distribution.

= 2.3.5 =

* Added Ko-fi and Buy Me a Coffee provider buttons, a Custom URL provider, and provider settings; support buttons now work with or without Patreon.
* Added the Support Buttons block for the block editor and block themes.
* Added new Patreon button styling, background color setting, and alignment/padding improvements.
* Fixed the language selector on the Languages tab and admin stylesheet cache busting.

= 2.3.4 =

* Fix: Fatal error when uninstalling the plugin caused by mismatched uninstall object class name (`cb_dud_object` vs `cb_p6_dud_object`)
* Fix: Uninstall option checks no longer raise PHP warnings when plugin options are not set

= 2.3.3 =

* Security: Some security fixes
* A CSS fix

= 2.3.2 =

* Security: Escaped plugin URL in upsell notice image source with `esc_url()`
* Security: Escaped `get_admin_url()` output in reset settings form action with `esc_url()`
* Fix: Upsell notice `utm_source` tracking parameter now outputs correctly (was missing `echo`)

= 2.3.1 =

* Security: Sanitized `$_REQUEST` data with `map_deep()` before dispatching to action handlers
* Security: Escaped all remaining unescaped variable and option outputs across admin pages
* Security: Escaped nonce, internal ID, and admin URL outputs in setup and settings templates
* Security: Added `wp_kses_post()` escaping to language selector, addon display, and notice outputs
* Security: Used targeted `wp_kses()` allowlist for form/page template output to preserve form structure
* Fix: Setup modal no longer renders raw PHP code from `$site_account` assignment outside PHP tags
* Fix: Settings save restored after `wp_kses_post()` mangled form HTML in page templates

= 2.3.0 =

* Security: Added capability check to setup wizard endpoint
* Security: Added sanitization to settings saved during setup wizard
* Security: Added escaping to `$_REQUEST` parameter in setup modal JavaScript output
* Security: Escaped all customizable language string outputs across admin pages
* Security: Replaced raw SQL string concatenation with `$wpdb->prepare()` in `insert_single_c()`
* Security: Added `wp_kses_post()` escaping to action dispatcher output

= 2.2.9 =

* License declaration corrected to GPLv2 or later
* Nonce verification added for settings tab form submissions
* SQL whitelist validation added to delete functions to prevent arbitrary table access
* Outputs in language settings escaped
* Outputs in setup modal escaped
* Outputs in pro pitch modal escaped

= 2.2.8 =

* Removed deprecated Patreon goals API code
* Added external services section
* Code that wrote files to the filesystem removed
* Variables in the HTML code that is outputted were escaped
* Nonces added for dynamic dispatches

= 2.2.7 =

* Added early exit to prevent direct file access to boost security
* All outputs escaped to boost security
* All input sanitized to boost security
* Nonces and capability checks added
* Various security fixes
* Some template system fixes

= 2.2.6 =

* Made admin menu label more informative

= 2.2.5 =

* Addressed some PHP warnings

= 2.2.4 =

* Removed unused updater code
* Addressed some PHP warnings

= 2.2.3 =

* Fixed a PHP deprecation warning

= 2.2.2 =

* Fixed a PHP warning

= 2.2.1 =

* Sanitized various inputs against xss attacks

= 2.2.0 =

* Settings tab resetting & going to dashboard when saving a setting was fixed
* An issue with settings tabs not working correctly was fixed
* An issue with cross site scripting vulnerability was fixed
* Various forms and actions had security nonces added

= 2.1.9 =

* Added extra sanitization for security

= 2.1.8 =

* Fixed a bug that could prevent WP cli used in managed hosting services from failing in certain tasks
* Addressed a PHP warning
* Sanitized setup modal's site_account input

= 2.1.7 =

* Added alt tags and aria labels for screen readers to call to action button under posts and sitebar widgets and forms for accessibility.
* Fixed a PHP warning

= 2.1.6 =

* Fixed a PHP warning

= 2.1.5 =

* Added conditional that hides PCM notice if PP is installed

= 2.1.4 =

* Changed plugin name to "CodeBard's Patron Button and Widgets for Patreon" per WP org rules

= 2.1.3 =

* Changed plugin name per WP org repo rules

= 2.1.2 =

* Added checks to prevent the same notice being shown twice at the same page load

= 2.1.1 =

* Added a notice system. Adjusted notices to show 30 days after last notice is shown. Made notices appear in sequential order. Separated system notices and non system notices. Notices are permanently dismissable.
* Made plugin save time of activation when activated
* Added notice for new Patreon plugin

= 2.1.0 =

* Updated update_usermeta to update_user_meta to address warnings

= 2.0.9 =

* Fixed widget and post button urls giving 404 if a non vanity Patreon url when user id was used.
* Better decision logic in constructing urls

= 2.0.8 =

* Added Goals widget. Shows financial goals from Patreon.
* Added one click auto installer for the needed Patreon WordPress free plugin to use goals widget
* Added admin pointers
* Added admin pointer for goal widget

= 2.0.7 =

* Changed post button appearing logic to show for all content except pages. It should show for all posts and custom posts as long as they are singular.

= 2.0.6 =

* Removed PHP 7 compatible widget notice
* Updated tested up to

= 2.0.5 =

* Minor fix for unused plugins_api injectinfo function - removed

= 2.0.4 =

* Widget language loading causing some WP-CLI command line functions to fail fixed
* Important issue that prevented languages from being saved and custom languages from being used fixed

= 2.0.3 =

* Widgets now PHP 7.x+ compatible with proper constructors
* Notice to update the widgets added

= 2.0.2 =

* Major bugfix non-English (en-US) language sites and Out of Memory errors
* New Modal based wizards

= 2.0.1 =

* Major bugfix with the patron urls containing utm_source not working - a must

= 2.0.0 =

* Totally new plugin engine 

= 1.0.6 =

* New Patreon Button 
* Option for using new or old Patreon button
* Custom button uploader
* Custom button width option
* Minor Css fixes
* Admin side jquery and media uploader queueing

= 1.0.5 =

* Unnecessary info update code removed to prevent foreach errors

= 1.0.4 =

* Fix to prevent output buffering from capturing whitespace

= 1.0.3 =

* Option to hide Site Widget in Single Posts
* Reinforced checking for singular post type for appending the button
* Changes to settings page tab code to prevent PHP Warnings regarding strings

= 1.0.2 =

* Installation Wizard to help users fill in their Patreon URLS during first install or if they didnt save it before
* Patreon URL verifications in Install Wizard
* Allow both URL and account name (Personal Url slug to be used from the database for constructing button urls
* Routine to check versions and update variables in db if necessary during updates
* Option to open Patreon Profiles in new window when users click on buttons
* Minor fixes to settings tabs

= 1.0.1 =

* Unnecessary update and api codes removed

= 1.0.0 =

* Initial release!

== Changelog ==

= 2.3.7 =

* Incremented version and stable tag to force mistakenly updated 2.3.6 installations to upgrade to the fixed version

= 2.3.6 =

* Fixed: Missing `providers.php` file in the WordPress.org distribution which caused a fatal error when the plugin loaded.

= 2.3.5 =

* New: Added Ko-fi and Buy Me a Coffee provider buttons with official button image style options, plus a Custom URL provider button.
* New: Provider buttons can now be displayed even when the Patreon button is disabled, and Patreon, Ko-fi, Buy Me a Coffee, and custom support buttons can be used together.
* New: Added a Support Buttons block for the block editor and block themes, with alignment, account source, and message controls.
* New: Added Patreon button background color setting, refreshed new-style Patreon button padding/spacing, and centered Patreon image buttons in themes that force block images.
* New: Setup modal now uses a native HTML dialog with vanilla JavaScript; added multi-platform guidance and updated the final setup success screen with a Member Plugin Pro callout and visible list bullets.
* Improved: Extras tab streamlined; removed obsolete addon sections and added NimblePress Performance Theme.
* Improved: Provider button layout spacing/alignment and neutral support messages when non-Patreon providers are enabled.
* Fixed: Language selector on the Languages tab is no longer stripped by `wp_kses_post()`.
* Fixed: Admin stylesheet versioning/cache busting so updated admin CSS loads reliably.

= 2.3.4 =

* Fix: Fatal error when uninstalling the plugin caused by mismatched uninstall object class name (`cb_dud_object` vs `cb_p6_dud_object`)
* Fix: Uninstall option checks no longer raise PHP warnings when plugin options are not set

= 2.3.3 =

* Security: Some security fixes
* A CSS fix

= 2.3.2 =

* Security: Escaped plugin URL in upsell notice image source with `esc_url()`
* Security: Escaped `get_admin_url()` output in reset settings form action with `esc_url()`
* Fix: Upsell notice `utm_source` tracking parameter now outputs correctly (was missing `echo`)

= 2.3.1 =

* Security: Sanitized `$_REQUEST` data with `map_deep()` before dispatching to action handlers
* Security: Escaped all remaining unescaped variable and option outputs across admin pages
* Security: Escaped nonce, internal ID, and admin URL outputs in setup and settings templates
* Security: Added `wp_kses_post()` escaping to language selector, addon display, and notice outputs
* Security: Used targeted `wp_kses()` allowlist for form/page template output to preserve form structure
* Fix: Setup modal no longer renders raw PHP code from `$site_account` assignment outside PHP tags
* Fix: Settings save restored after `wp_kses_post()` mangled form HTML in page templates

= 2.3.0 =

* Security: Added capability check to setup wizard endpoint
* Security: Added sanitization to settings saved during setup wizard
* Security: Added escaping to `$_REQUEST` parameter in setup modal JavaScript output
* Security: Escaped all customizable language string outputs across admin pages
* Security: Replaced raw SQL string concatenation with `$wpdb->prepare()` in `insert_single_c()`
* Security: Added `wp_kses_post()` escaping to action dispatcher output

= 2.2.9 =

* License declaration corrected to GPLv2 or later
* Nonce verification added for settings tab form submissions
* SQL whitelist validation added to delete functions to prevent arbitrary table access
* Outputs in language settings escaped
* Outputs in setup modal escaped
* Outputs in pro pitch modal escaped

= 2.2.8 =

* Removed deprecated Patreon goals API code
* Added external services section
* Code that wrote files to the filesystem removed
* Variables in the HTML code that is outputted were escaped
* Nonces added for dynamic dispatches

= 2.2.7 =

* Added early exit to prevent direct file access to boost security
* All outputs escaped to boost security
* All input sanitized to boost security
* Nonces and capability checks added
* Various security fixes
* Some template system fixes

= 2.2.6 =

* Made admin menu label more informative

= 2.2.5 =

* Addressed some PHP warnings

= 2.2.4 =

* Removed unused updater code
* Addressed some PHP warnings

= 2.2.3 =

* Fixed a PHP deprecation warning

= 2.2.2 =

* Fixed a PHP warning

= 2.2.1 =

* Sanitized various inputs against xss attacks

= 2.2.0 =

* Settings tab resetting & going to dashboard when saving a setting was fixed
* An issue with settings tabs not working correctly was fixed
* An issue with cross site scripting vulnerability was fixed
* Various forms and actions had security nonces added

= 2.1.9 =

* Added extra sanitization for security

= 2.1.8 =

* Fixed a bug that could prevent WP cli used in managed hosting services from failing in certain tasks
* Addressed a PHP warning
* Sanitized setup modal's site_account input

= 2.1.7 =

* Added alt tags and aria labels for screen readers to call to action button under posts and sitebar widgets and forms for accessibility
* Fixed a PHP warning

= 2.1.6 =

* Fixed a PHP warning

= 2.1.5 =

* Added conditional that hides PCM notice if PP is installed

= 2.1.4 =

* Changed plugin name to "CodeBard's Patron Button and Widgets for Patreon" per WP org rules

= 2.1.3 =

* Changed plugin name per WP org repo rules

= 2.1.2 =

* Added checks to prevent the same notice being shown twice at the same page load

= 2.1.1 =

* Added a notice system. Adjusted notices to show 30 days after last notice is shown. Made notices appear in sequential order. Separated system notices and non system notices. Notices are permanently dismissable.
* Made plugin save time of activation when activated
* Added notice for new Patreon plugin

= 2.1.0 =

* Updated update_usermeta to update_user_meta to address warnings

= 2.0.9 =

* Fixed widget and post button urls giving 404 if a non vanity Patreon url when user id was used.
* Better decision logic in constructing urls

= 2.0.8 =

* Added Goals widget. Shows financial goals from Patreon.
* Added one click auto installer for the needed Patreon WordPress free plugin to use goals widget
* Added admin pointers
* Added admin pointer for goal widget

= 2.0.7 =

* Changed post button appearing logic to show for all content except pages. It should show for all posts and custom posts as long as they are singular.

= 2.0.6 =

* Removed PHP 7 compatible widget notice
* Updated tested up to

= 2.0.5 =

* Minor fix for unused plugins_api injectinfo function - removed

= 2.0.4 =

* Widget language loading causing some WP-CLI command line functions to fail fixed
* Important issue that prevented languages from being saved and custom languages from being used fixed

= 2.0.3 =

* Widgets now PHP 7.x+ compatible with proper constructors
* Notice to update the widgets added

= 2.0.2 =

* Major bugfix non-English (en-US) language sites and Out of Memory errors
* New Modal based wizards

= 2.0.1 =

* Major bugfix with the patron urls containing utm_source not working - a must

= 2.0.0 =

* Totally new plugin engine 

= 1.0.6 =

* New Patreon Button 
* Option for using new or old Patreon button
* Custom button uploader
* Custom button width option
* Minor Css fixes
* Admin side jquery and media uploader queueing

= 1.0.5 =

* Unnecessary info update code removed to prevent foreach errors

= 1.0.4 =

* Fix to prevent output buffering from capturing whitespace

= 1.0.3 =

* Option to hide Site Widget in Single Posts
* Reinforced checking for singular post type for appending the button
* Changes to settings page tab code to prevent PHP Warnings regarding strings

= 1.0.2 =

* Installation Wizard to help users fill in their Patreon URLS during first install or if they didnt save it before
* Patreon URL verifications in Install Wizard
* Allow both URL and account name (Personal Url slug to be used from the database for constructing button urls
* Routine to check versions and update variables in db if necessary during updates
* Option to open Patreon Profiles in new window when users click on buttons
* Minor fixes to settings tabs

= 1.0.1 =

* Unnecessary update and api codes removed

= 1.0.0 =

* Initial release!
