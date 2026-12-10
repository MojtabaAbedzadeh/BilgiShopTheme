<?php
/** Theme setup. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_setup() {
	load_theme_textdomain( 'bilgishoptheme', BILGISHOPTHEME_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor-style.css' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce', array( 'thumbnail_image_width' => 480, 'single_image_width' => 900 ) );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	register_nav_menus( array( 'primary' => esc_html__( 'منوی اصلی', 'bilgishoptheme' ), 'footer' => esc_html__( 'منوی پابرگ', 'bilgishoptheme' ) ) );
}
add_action( 'after_setup_theme', 'bilgishoptheme_setup' );
function bilgishoptheme_content_width() { $GLOBALS['content_width'] = apply_filters( 'bilgishoptheme_content_width', 1200 ); }
add_action( 'after_setup_theme', 'bilgishoptheme_content_width', 0 );

function bilgishoptheme_register_sidebars() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'فیلترهای فروشگاه', 'bilgishoptheme' ),
			'id'            => 'shop-filters',
			'description'   => esc_html__( 'ابزارک‌های فیلتر و دسته‌بندی در فروشگاه.', 'bilgishoptheme' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'bilgishoptheme_register_sidebars' );
