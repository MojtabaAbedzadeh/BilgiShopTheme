# BilgiShopTheme

Lightweight, RTL-ready WordPress theme foundation for WooCommerce and Elementor.

## Structure
- `inc/`: setup, assets, helpers, plugin integrations
- `assets/`: front-end assets
- `languages/`: translation files
- Root templates: WordPress template hierarchy fallbacks

## Store tools

- Add WooCommerce filter widgets under **Appearance → Widgets → فیلترهای فروشگاه**.
- Choose the catalog grid size and primary color in **Appearance → Customize → BilgiShopTheme؛ ظاهر فروشگاه**.
- Product search suggestions, browser-based wishlist, and comparison are enabled when WooCommerce is active. Wishlist and comparison are stored in the visitor's browser.
- Add `[bilgishoptheme_product_list type="wishlist"]` or `[bilgishoptheme_product_list type="compare"]` to a page to show a saved list.
- The front page includes editable hero text, product categories, featured products, and recent products. Configure its hero under the same Customizer section; page content built with Elementor appears below the storefront sections.
- Product pages show recently viewed items when WooCommerce has stored its browsing cookie. On small screens, a sticky purchase bar scrolls shoppers back to the full variation and quantity controls.

Copy this directory into `wp-content/themes/` and activate it in **Appearance → Themes**. WooCommerce and Elementor are optional integrations.
