<?php
/** WooCommerce support and wrappers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function ravand_shop_woocommerce_setup() {
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'ravand_shop_woocommerce_setup' );
function ravand_shop_woocommerce_wrapper_before() { echo '<div class="site-container woocommerce-content">'; }
add_action( 'woocommerce_before_main_content', 'ravand_shop_woocommerce_wrapper_before', 5 );
function ravand_shop_woocommerce_wrapper_after() { echo '</div>'; }
add_action( 'woocommerce_after_main_content', 'ravand_shop_woocommerce_wrapper_after', 50 );
