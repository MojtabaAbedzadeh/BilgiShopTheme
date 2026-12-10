<?php
/** Theme bootstrap. @package BilgiShopTheme */
if ( ! defined( 'ABSPATH' ) ) { exit; }
define( 'BILGISHOPTHEME_VERSION', '1.0.0' );
define( 'BILGISHOPTHEME_DIR', get_template_directory() );
define( 'BILGISHOPTHEME_URI', get_template_directory_uri() );
require_once BILGISHOPTHEME_DIR . '/inc/setup.php';
require_once BILGISHOPTHEME_DIR . '/inc/enqueue.php';
require_once BILGISHOPTHEME_DIR . '/inc/template-tags.php';
require_once BILGISHOPTHEME_DIR . '/inc/elementor.php';
require_once BILGISHOPTHEME_DIR . '/inc/woocommerce.php';
require_once BILGISHOPTHEME_DIR . '/inc/customizer.php';
require_once BILGISHOPTHEME_DIR . '/inc/product-tools.php';
require_once BILGISHOPTHEME_DIR . '/inc/rest.php';
