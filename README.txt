=== Stripe Subscription Management Plugin (Demo) ===
Contributors: Sanjay bhardwaj
Tags: stripe, subscription, payments, wordpress, demo
Requires at least: 5.0
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A demo plugin to manage Stripe subscriptions in WordPress, including viewing subscriptions, scheduling new ones, and updating subscription dates without proration.

== Description ==

This plugin is developed for testing and learning purposes to demonstrate Stripe subscription integration within a WordPress environment.

Features include:

- Display a list of Stripe subscriptions in the WordPress admin panel with their current status.
- Allow admin users to create scheduled subscriptions.
- Enable updating of scheduled subscription dates without applying proration or extra charges.

This plugin is intended for development and educational use only and is not recommended for production environments without proper security, validation, and enhancements.

== Installation ==

1. Upload the plugin folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the ‘Plugins’ menu in WordPress.
3. Configure Stripe API keys (use test mode for safety).
4. Start managing subscriptions from the admin panel.

== Frequently Asked Questions ==

= Is this plugin production-ready? =

No. This plugin is built for testing and learning purposes only.

= Does it support live Stripe payments? =

It can connect to Stripe, but it is recommended to use test mode only.

= Does it handle proration when updating subscription dates? =

No, the plugin updates scheduled dates without triggering proration charges.

== Changelog ==

= 1.0.0 =
* Initial release
* Display subscriptions list
* Create scheduled subscriptions
* Update subscription dates without proration

== Upgrade Notice ==

= 1.0.0 =
Initial release of the plugin.