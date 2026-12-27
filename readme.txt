=== NPC Low Stock Notice for WooCommerce – Show Only X Left in Stock ===
Contributors: noamnpc
Tags: low stock, stock message, stock urgency, scarcity, inventory
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.2
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Low stock message for WooCommerce: show "Only 3 left in stock" on the product page, from the real stock, with your own wording and level.

== Description ==

Show a low stock message on the WooCommerce product page. Customers decide faster when they can see that stock is running out, so this notice prints one short line, such as "Only 3 left in stock", only while the real stock is at or below the level you set.

* **One level**: set the stock count at or below which the message shows.
* **Your words**: edit the message; {qty} becomes the number left.
* Shows only for products that manage stock and are in stock; the number is the real one.
* Variable products: a variation that keeps its own stock gets its own number once it is chosen.
* Works with high-performance order storage.
* No external requests, no tracking, no account.

**When the message shows**

All of these must be true:

1. The notice is switched on in WooCommerce > Low Stock Notice.
2. The product, or the chosen variation, tracks its stock and has a quantity.
3. The product is in stock, and the quantity is at or below your level.

With the level at 5, a product with 5 left shows the message, a product with 6 left does not, and a product with 0 left shows only WooCommerce's own "Out of stock".

**Messages you can copy**

* `Only {qty} left in stock!` (the one you start with)
* `Last {qty} in our shop`
* `{qty} left. The next delivery takes about three weeks.`
* `Nearly gone: {qty} left at this price`

Write only what is true for the product. A delivery time or a price that ends should be real.

**A different level for some products**

One level suits most shops. If one category needs another, add this to your child theme's functions.php or a snippets plugin. Here everything in the category "shoes" uses 10:

    add_filter( 'npc_lsn_threshold', function ( $level, $product ) {
        return has_term( 'shoes', 'product_cat', $product->get_id() ) ? 10 : $level;
    }, 10, 2 );

Return 0 to keep the message off a product.

**Change how it looks**

The text colour is in the settings. For anything else, the message is one paragraph with the class `npc-lsn`. This goes in Appearance > Customize > Additional CSS, or your theme's stylesheet:

    .npc-lsn { font-size: 1.1em; text-transform: uppercase; }

**More free plugins from NPCoding**

Each one does one job and works without the others.

* [NPC Sold Count Badge](https://wordpress.org/plugins/npc-sold-count-badge-for-woocommerce/): shows "12 sold" on the product page once a product has really sold that many.
* [NPC Checkout Trust Notice](https://wordpress.org/plugins/npc-checkout-trust-notice-for-woocommerce/): up to four true lines by the place-order button, and a weekly check of your checkout.
* [NPC Conversion Advisor](https://wordpress.org/plugins/npc-conversion-advisor-for-woocommerce/): a daily audit of your store: where shoppers leave and what to fix first.

== Installation ==

1. Install and activate the plugin. WooCommerce must be active.
2. Open WooCommerce > Low Stock Notice, set the level, and switch the notice on.

== Frequently Asked Questions ==

= Does it change stock or orders? =
No. It only reads the stock quantity and prints a message.

= Where does the message appear? =
On the single product page, below the price. A site can change the level per product with the `npc_lsn_threshold` filter.

= Why do I not see the message? =
Check three things: the notice is on, the product tracks its stock (Product data > Inventory), and the quantity is at or below the level. If it still does not show and you use page caching, clear the cache.

= Does it work with variable products? =
Yes. If you track stock for the whole product, the message shows that number. If a size or colour keeps its own stock, the message appears under the options once that size or colour is chosen, with its own number.

= Is the number ever made up? =
No. It is the stock quantity WooCommerce has for the product at the moment the page is built. There is no timer and no random number.

= What if two people buy at the same time? =
The number goes down when WooCommerce lowers the stock. A page that is already open keeps the number it was loaded with until it is refreshed.

= Does it show on shop and category pages? =
No, only on the single product page.

= Can I write the message in another language? =
Yes. Type it in the settings in any language and put {qty} where the number should be.

= What is left behind if I delete it? =
Nothing. The plugin saves one setting, and deleting the plugin removes it.

== Changelog ==

= 0.1.2 =
* Variable products: the notice now works for variations that keep their own stock.
* The shared number is no longer shown for a variation that has its own stock count.
* Right-to-left stores: a message written in a left-to-right language now keeps its number and punctuation in order.
* Tested with WordPress 7.2 and WooCommerce 11.4.

= 0.1.1 =
* The colour field on the settings page now shows the whole colour code.

= 0.1.0 =
* First release.

== Screenshots ==

1. The notice on the product page, shown while stock is at or below the level.
2. The settings page: level, message and colour.
3. Products with enough stock stay as they are: no message.
4. Your own words and colour, on another product.
5. The same message on a phone.

== Trademarks ==

WooCommerce is a trademark of Automattic Inc.; WordPress is a trademark of the WordPress Foundation. This plugin is an add-on for WooCommerce, made independently: it is not affiliated with or endorsed by either.
