<?php
/** WooCommerce support and wrappers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_woocommerce_wrapper_before() {
	echo '<div class="site-container woocommerce-content">';
	if ( ( is_shop() || is_product_taxonomy() ) && is_active_sidebar( 'shop-filters' ) ) {
		echo '<div class="woocommerce-layout has-shop-sidebar">';
	} else {
		echo '<div class="woocommerce-layout">';
	}
	echo '<main class="woocommerce-main">';
}
add_action( 'woocommerce_before_main_content', 'bilgishoptheme_woocommerce_wrapper_before', 5 );
function bilgishoptheme_woocommerce_wrapper_after() {
	echo '</main>';
	if ( ( is_shop() || is_product_taxonomy() ) && is_active_sidebar( 'shop-filters' ) ) {
		remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
		echo '<aside class="shop-sidebar" aria-label="' . esc_attr__( 'فیلترهای فروشگاه', 'bilgishoptheme' ) . '">';
		dynamic_sidebar( 'shop-filters' );
		echo '</aside>';
	}
	echo '</div></div>';
}
add_action( 'woocommerce_after_main_content', 'bilgishoptheme_woocommerce_wrapper_after', 50 );

function bilgishoptheme_shop_columns( $columns ) {
	$selected = absint( get_theme_mod( 'bilgishoptheme_shop_columns', 4 ) );
	return in_array( $selected, array( 2, 3, 4, 5 ), true ) ? $selected : $columns;
}
add_filter( 'loop_shop_columns', 'bilgishoptheme_shop_columns' );

function bilgishoptheme_mobile_product_bar() {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_purchasable() ) { return; }
	?>
	<div class="mobile-product-bar">
		<span class="mobile-product-bar__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></span>
		<button type="button" class="mobile-product-bar__button" data-scroll-to-cart><?php esc_html_e( 'انتخاب و خرید', 'bilgishoptheme' ); ?></button>
	</div>
	<?php
}
add_action( 'woocommerce_after_single_product', 'bilgishoptheme_mobile_product_bar', 30 );

function bilgishoptheme_recently_viewed_products() {
	if ( ! is_product() || empty( $_COOKIE['woocommerce_recently_viewed'] ) ) { return; }
	$viewed = array_slice( array_reverse( array_filter( array_map( 'absint', explode( '|', sanitize_text_field( wp_unslash( $_COOKIE['woocommerce_recently_viewed'] ) ) ) ) ) ), 0, 4 );
	$current_id = get_queried_object_id();
	$viewed    = array_values( array_diff( $viewed, array( $current_id ) ) );
	if ( empty( $viewed ) ) { return; }
	echo '<section class="recently-viewed-products" aria-labelledby="recently-viewed-title"><h2 id="recently-viewed-title">' . esc_html__( 'محصولات اخیراً مشاهده‌شده', 'bilgishoptheme' ) . '</h2>';
	echo do_shortcode( '[products ids="' . esc_attr( implode( ',', $viewed ) ) . '" columns="4"]' );
	echo '</section>';
}
add_action( 'woocommerce_after_single_product_summary', 'bilgishoptheme_recently_viewed_products', 30 );
