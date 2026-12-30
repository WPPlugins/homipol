=== Homipol – Search Deals from Polish Store Flyers ===
Contributors: homipol
Tags: gazetki, promocje, flyers, promotions, deals
Requires at least: 6.1
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

For websites in Poland: no more leafing through store flyers. Type a product and see current promotions ("gazetki promocyjne").

== Description ==

**No more leafing through store flyers.** Your visitors type one word, a product or a brand, and see at once the current promotions from the flyers of popular stores in Poland. No time wasted on paging through dozens of flyers.

**This plugin is for websites in Poland.** The search box is in Polish and shows only promotions of stores in Poland. In Polish it is a "wyszukiwarka promocji z gazetek sklepów": visitors check "ceny", "rabaty" and "promocje w sklepach" without opening every "gazetka promocyjna" ("aktualne gazetki", "gazetki sklepowe").

Homipol collects the promotional flyers of stores in Poland. With this plugin your visitors can search them without leaving your site: they type a product or a brand, for example "mleko", "kawa" or "masło", and see the current promotions with the price, the store, the dates and a picture from the flyer. The heading of the box reads "Sprawdź ceny w aktualnych promocjach z gazetek" (check prices in current flyer promotions).

The search box is free and your visitors do not need an account.

= What your visitors can do with it =

* **Plan the shopping** ("planowanie zakupów"): check the current offers before going to the store.
* **See where a product is cheaper** ("gdzie taniej", "gdzie najtaniej", "porównanie cen"): promotional prices from different stores in one place, the lowest first.
* **Know the conditions before going to the store**: besides the price and the discount, each result shows how many items you must buy to get the price, the purchase limit per customer, whether a store card or app is needed, and the dates when the promotion is valid.
* **Catch every price cut** ("obniżki", "zniżki", "rabat"): each "promocja" or "oferta" shows the price before and after the discount and the percentage, so the box works like a "porównywarka cen" for "aktualne promocje" and "oferty sklepów".
* **Find bargains** ("okazje", "super promocje", "przeceny") in supermarkets, grocery stores and drugstores ("supermarkety", "sklepy spożywcze", "drogerie").
* **Save on everyday groceries** ("tanie zakupy spożywcze", "oszczędzanie").

= Which websites is it for =

Local news portals ("portal lokalny"), city and community websites, and blogs about saving money, cooking and family life.

= How to add the box =

There are three ways:

* **Block** – "Homipol flyer deals search" in the block editor (also in the site editor and in block widget areas). You also find it by typing "gazetki" or "promocje".
* **Shortcode** – `[homipol]` in the classic editor, page builders and text widgets.
* **Widget** ("widżet") – "Homipol flyer deals search" in classic sidebars (Appearance → Widgets).

The box matches the colours of your page by itself: light on light pages, dark on dark pages. You can also make it always light (`[homipol theme="light"]`, in Polish `[homipol motyw="jasny"]`) or always dark (`[homipol theme="dark"]`, in Polish `[homipol motyw="ciemny"]`).

The box is light on your server: the plugin only prints an empty box and the Homipol script, which loads asynchronously and creates the search box only when the visitor scrolls near it.

== External services ==

This plugin shows a search box of the Homipol service (https://homipol.com/), which collects promotions from the flyers of stores in Poland. The box is the whole purpose of the plugin and it cannot work without the service. No account is needed.

What is loaded and when:

* On a page with the box, the visitor's browser loads the script `https://homipol.com/okienko.js`.
* When the box comes near the visible part of the screen, the script places the search box from `https://homipol.com/pl/okienko/` in a frame (iframe). Searches go from that frame to `https://homipol.com/api/`, and pictures from the flyers are loaded from `https://homipol.com`.

What is sent to Homipol:

* As with any web page: the visitor's IP address and the browser identification (user agent).
* To count how often the box is seen and used: the address (domain) of the page with the box, the type of device (computer, phone or tablet) and the text typed into the search field.
* To protect the service against automated use, the number of searches from one IP address is limited.

Neither the plugin nor the box sets cookies or stores anything in the visitor's browser. The plugin stores nothing in your database except the settings of its widget.

* Terms of use: https://homipol.com/en/terms/
* Privacy policy: https://homipol.com/en/privacy/

The script `okienko.js` is served by the service and is not minified; you can read it at https://homipol.com/okienko.js.

== Installation ==

1. In the WordPress admin go to Plugins → Add New Plugin (in Polish: Wtyczki → Dodaj wtyczkę), search for "Homipol", install and activate the plugin.
2. Add the "Homipol flyer deals search" block to a page or post, put the `[homipol]` shortcode where the box should appear, or add the widget in Appearance → Widgets.

== Frequently Asked Questions ==

= Who is this plugin for? =

For websites in Poland. The search box is in Polish and shows promotions of stores in Poland only.

= Is it free? =

Yes. The plugin and the search box are free and your visitors do not need an account.

= Which stores does it show? =

Stores in Poland whose promotional flyers Homipol collects.

= Can I change the look? =

By default the box matches your page. In the block and the widget you can choose "always light" or "always dark"; in the shortcode use `theme="light"` or `theme="dark"` (in Polish `motyw="jasny"` or `motyw="ciemny"`).

= Does the plugin use cookies? =

No. Neither the plugin nor the search box sets cookies or stores anything in the visitor's browser.

= The box does not appear. What can I check? =

* Plugins that delay or combine JavaScript must leave `https://homipol.com/okienko.js` alone.
* If your site sends a Content Security Policy, it must allow `https://homipol.com` in `script-src` and `frame-src`.

= Can I add the box without the plugin? =

Yes. The code to paste into any page is at https://homipol.com/widget/.

== Screenshots ==

1. The search box on a page.
2. The block in the editor with the look setting.
3. The widget in a classic sidebar.

== Changelog ==

= 1.0.0 =
* First version: block, shortcode and widget.
