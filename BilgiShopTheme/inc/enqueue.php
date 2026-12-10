<?php
/** Front-end assets. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_enqueue_assets() {
	wp_enqueue_style( 'bilgishoptheme-style', get_stylesheet_uri(), array(), BILGISHOPTHEME_VERSION );
	wp_enqueue_script( 'bilgishoptheme-navigation', BILGISHOPTHEME_URI . '/assets/js/navigation.js', array(), BILGISHOPTHEME_VERSION, true );
	if ( class_exists( 'WooCommerce' ) ) {
		wp_enqueue_script( 'bilgishoptheme-shop-tools', BILGISHOPTHEME_URI . '/assets/js/shop-tools.js', array(), BILGISHOPTHEME_VERSION, true );
		wp_localize_script( 'bilgishoptheme-shop-tools', 'bilgiShop', array( 'api' => esc_url_raw( rest_url( 'bilgishoptheme/v1/' ) ), 'labels' => array( 'wishlist' => esc_html__( 'علاقه‌مندی‌ها', 'bilgishoptheme' ), 'compare' => esc_html__( 'مقایسه محصولات', 'bilgishoptheme' ), 'empty' => esc_html__( 'هنوز محصولی اضافه نشده است.', 'bilgishoptheme' ), 'remove' => esc_html__( 'حذف', 'bilgishoptheme' ), 'addWishlist' => esc_html__( 'افزودن به علاقه‌مندی‌ها', 'bilgishoptheme' ), 'removeWishlist' => esc_html__( 'حذف از علاقه‌مندی‌ها', 'bilgishoptheme' ), 'addCompare' => esc_html__( 'افزودن برای مقایسه', 'bilgishoptheme' ), 'removeCompare' => esc_html__( 'حذف از مقایسه', 'bilgishoptheme' ), 'noResults' => esc_html__( 'محصولی پیدا نشد.', 'bilgishoptheme' ) ) ) );
	}
}
add_action( 'wp_enqueue_scripts', 'bilgishoptheme_enqueue_assets' );
