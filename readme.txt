=== NPC Low Stock Notice for WooCommerce ===
Contributors: noamnpc
Tags: woocommerce, low stock, stock, urgency, product page
Requires at least: 6.5
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Show "Only 3 left in stock" on the product page when stock runs low, with your own wording and threshold.

== Description ==

Customers decide faster when they can see that stock is running out. NPC shows one short message on the product page, only while the real stock is at or below the level you set.

* **One level**: set the stock count at or below which the message shows.
* **Your words**: edit the message; {qty} becomes the number left.
* Shows only for products that manage stock and are in stock; the number is the real one.
* Works with high-performance order storage.
* No external requests, no tracking, no account.

== Installation ==

1. Install and activate the plugin. WooCommerce must be active.
2. Open WooCommerce > Low Stock Notice, set the level, and switch the notice on.

== Frequently Asked Questions ==

= Does it change stock or orders? =
No. It only reads the stock quantity and prints a message.

= Where does the message appear? =
On the single product page, below the price. A site can change the level per product with the `npc_lsn_threshold` filter.

== Changelog ==

= 0.1.0 =
* First release.

== Screenshots ==

1. The notice on the product page, shown while stock is at or below the level.
2. The settings page: level, message and colour.

== Trademarks ==

WooCommerce is a trademark of Automattic Inc.; WordPress is a trademark of the WordPress Foundation. This plugin is an add-on for WooCommerce, made independently: it is not affiliated with or endorsed by either.
