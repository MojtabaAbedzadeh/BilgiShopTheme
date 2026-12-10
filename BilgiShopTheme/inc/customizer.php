<?php
/** Appearance settings exposed through the native Customizer. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_customize_register( $wp_customize ) {
	$wp_customize->add_section( 'bilgishoptheme_storefront', array( 'title' => esc_html__( 'BilgiShopTheme؛ ظاهر فروشگاه', 'bilgishoptheme' ), 'priority' => 35 ) );
	$wp_customize->add_setting( 'bilgishoptheme_primary_color', array( 'default' => '#176b57', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'bilgishoptheme_primary_color', array( 'label' => esc_html__( 'رنگ اصلی قالب', 'bilgishoptheme' ), 'section' => 'bilgishoptheme_storefront' ) ) );
	$wp_customize->add_setting( 'bilgishoptheme_shop_columns', array( 'default' => 4, 'sanitize_callback' => 'absint' ) );
	$wp_customize->add_control( 'bilgishoptheme_shop_columns', array( 'label' => esc_html__( 'تعداد ستون محصولات', 'bilgishoptheme' ), 'section' => 'bilgishoptheme_storefront', 'type' => 'select', 'choices' => array( 2 => '2', 3 => '3', 4 => '4', 5 => '5' ) ) );
}
add_action( 'customize_register', 'bilgishoptheme_customize_register' );
function bilgishoptheme_customizer_css() {
	$color = get_theme_mod( 'bilgishoptheme_primary_color', '#176b57' );
	if ( ! $color ) { return; }
	echo '<style id="bilgishoptheme-customizer">:root{--bilgi-primary:' . esc_attr( $color ) . ';}</style>';
}
add_action( 'wp_head', 'bilgishoptheme_customizer_css', 20 );
