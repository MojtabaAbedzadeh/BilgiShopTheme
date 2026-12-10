<?php
/** Lightweight browser-based wishlist and product comparison. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

function bilgishoptheme_product_action_buttons() {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_visible() ) { return; }
	$product_id = $product->get_id();
	?>
	<div class="product-actions" data-product-id="<?php echo esc_attr( $product_id ); ?>">
		<button type="button" class="product-action" data-product-action="wishlist" aria-pressed="false" aria-label="<?php esc_attr_e( 'افزودن به علاقه‌مندی‌ها', 'bilgishoptheme' ); ?>">♡</button>
		<button type="button" class="product-action" data-product-action="compare" aria-pressed="false" aria-label="<?php esc_attr_e( 'افزودن برای مقایسه', 'bilgishoptheme' ); ?>">⇄</button>
	</div>
	<?php
}
add_action( 'woocommerce_after_shop_loop_item', 'bilgishoptheme_product_action_buttons', 15 );
add_action( 'woocommerce_single_product_summary', 'bilgishoptheme_product_action_buttons', 45 );

function bilgishoptheme_product_list_shortcode( $attributes ) {
	if ( ! class_exists( 'WooCommerce' ) ) { return ''; }
	$attributes = shortcode_atts( array( 'type' => 'wishlist' ), $attributes, 'bilgishoptheme_product_list' );
	$type = in_array( $attributes['type'], array( 'wishlist', 'compare' ), true ) ? $attributes['type'] : 'wishlist';
	return '<div class="saved-products" data-saved-products="' . esc_attr( $type ) . '" aria-live="polite"></div>';
}
add_shortcode( 'bilgishoptheme_product_list', 'bilgishoptheme_product_list_shortcode' );
