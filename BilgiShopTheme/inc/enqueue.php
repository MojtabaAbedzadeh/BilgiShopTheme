<?php
/** Front-end assets. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function ravand_shop_enqueue_assets() { wp_enqueue_style( 'bilgishoptheme-style', get_stylesheet_uri(), array(), BILGISHOPTHEME_VERSION ); }
add_action( 'wp_enqueue_scripts', 'ravand_shop_enqueue_assets' );
