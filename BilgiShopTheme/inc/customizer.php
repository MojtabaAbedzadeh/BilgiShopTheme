<?php
/** Appearance settings exposed through the native Customizer. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'bilgishoptheme_storefront', array( 'title' => esc_html__( 'BilgiShopTheme؛ ظاهر فروشگاه', 'bilgishoptheme' ), 'priority' => 35 ) );
	$wp_customize->add_setting( 'bilgishoptheme_primary_color', array( 'default' => '#176b57', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'bilgishoptheme_primary_color', array( 'label' => esc_html__( 'رنگ اصلی قالب', 'bilgishoptheme' ), 'section' => 'bilgishoptheme_storefront' ) ) );
	$wp_customize->add_setting( 'bilgishoptheme_shop_columns', array( 'default' => 4, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'bilgishoptheme_shop_columns', array( 'label' => esc_html__( 'تعداد ستون محصولات', 'bilgishoptheme' ), 'section' => 'bilgishoptheme_storefront', 'type' => 'select', 'choices' => array( 2 => '2', 3 => '3', 4 => '4', 5 => '5' ) ) );
	$wp_customize->add_setting( 'bilgishoptheme_hero_title', array( 'default' => esc_html__( 'خریدی ساده، انتخابی مطمئن', 'bilgishoptheme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bilgishoptheme_hero_title', array( 'label' => esc_html__( 'عنوان بخش معرفی صفحه اصلی', 'bilgishoptheme' ), 'section' => 'bilgishoptheme_storefront', 'type' => 'text' ) );
	$wp_customize->add_setting( 'bilgishoptheme_hero_text', array( 'default' => esc_html__( 'محصولات منتخب را با تجربه‌ای روان و امن تهیه کنید.', 'bilgishoptheme' ), 'sanitize_callback' => 'sanitize_textarea_field' ) );
	$wp_customize->add_control( 'bilgishoptheme_hero_text', array( 'label' => esc_html__( 'متن معرفی', 'bilgishoptheme' ), 'section' => 'bilgishoptheme_storefront', 'type' => 'textarea' ) );
	$wp_customize->add_setting( 'bilgishoptheme_hero_button', array( 'default' => esc_html__( 'مشاهده محصولات', 'bilgishoptheme' ), 'sanitize_callback' => 'sanitize_text_field' ) );
	$wp_customize->add_control( 'bilgishoptheme_hero_button', array( 'label' => esc_html__( 'متن دکمه', 'bilgishoptheme' ), 'section' => 'bilgishoptheme_storefront', 'type' => 'text' ) );
	$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
	$wp_customize->add_setting( 'bilgishoptheme_hero_url', array( 'default' => $shop_url ? $shop_url : home_url( '/' ), 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( 'bilgishoptheme_hero_url', array( 'label' => esc_html__( 'پیوند دکمه', 'bilgishoptheme' ), 'section' => 'bilgishoptheme_storefront', 'type' => 'url' ) );
}
add_action( 'customize_register', 'bilgishoptheme_customize_register' );
function bilgishoptheme_customizer_css() {
	$color = get_theme_mod( 'bilgishoptheme_primary_color', '#176b57' );
	if ( ! $color ) { return; }
	echo '<style id="bilgishoptheme-customizer">:root{--bilgi-primary:' . esc_attr( $color ) . ';}</style>';
}
add_action( 'wp_head', 'bilgishoptheme_customizer_css', 20 );
