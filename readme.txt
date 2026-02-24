=== Exterwoo - Marketplace Checkout Buttons ===
Contributors: antigravity
Donate link: #
Tags: woocommerce, checkout, marketplace, shopee, tokopedia, tiktok shop
Requires at least: 5.6
Tested up to: 6.4
WC tested up to: 8.5
Stable tag: 1.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Adds modern marketplace checkout buttons to WooCommerce products with advanced license management and dynamic field generation.

== Description ==

Exterwoo is a powerful WooCommerce extension that allows you to add external marketplace checkout buttons (like Shopee, Tokopedia, TikTok Shop, etc.) alongside or instead of the default WooCommerce "Add to Cart" button.

**Key Features:**
*   **Dynamic Marketplace Management**: Add/remove marketplaces globally via the settings page.
*   **Logo Support**: Use the native WordPress Media Uploader to select logos for your marketplace buttons.
*   **Conditional Hiding**: Automatically hides the default WooCommerce "Add to Cart" button if a marketplace URL is provided for the product.
*   **Advanced Licensing**: Robust license activation system with Dev Mode support.
*   **Modern Admin UI**: Clean, responsive settings page using modern CSS standards.

== Installation ==

1. Upload the `exterwoo` folder to the `/wp-content/plugins/` directory.
2. Activate the plugin through the 'Plugins' menu in WordPress.
3. Navigate to the **Exterwoo** menu in your admin dashboard.
4. Activate your license and configure your preferred marketplaces.
5. In the product editor, fill in the marketplace URLs for each product.

== Frequently Asked Questions ==

= Does it work with all themes? =
Yes, Exterwoo uses standard WooCommerce hooks (`woocommerce_after_add_to_cart_button` and `woocommerce_after_shop_loop_item`) to ensure maximum compatibility.

= Can I hide the default checkout button? =
Yes! If you provide at least one marketplace URL for a product, the default "Add to Cart" button will be automatically hidden.

== Screenshots ==

1. Settings page with marketplace repeater.
2. Product editor with dynamic marketplace fields.
3. Frontend display of marketplace buttons on a single product page.

== Changelog ==

= 1.1.0 =
*   Added Media Uploader for marketplace logos.
*   Added conditional hiding of the default WooCommerce checkout button.
*   Improved admin UI with a modern tabbed layout.
*   Enhanced licensing system.

= 1.0.0 =
*   Initial release.
