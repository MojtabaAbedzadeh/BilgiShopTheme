<?php
/** Front-end assets. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_enqueue_assets() {
	wp_enqueue_style( 'bilgishoptheme-style', get_stylesheet_uri(), array(), BILGISHOPTHEME_VERSION );
	wp_enqueue_script( 'bilgishoptheme-navigation', BILGISHOPTHEME_URI . '/assets/js/navigation.js', array(), BILGISHOPTHEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'bilgishoptheme_enqueue_assets' );
