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
