<?php
/** WooCommerce support and wrappers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_woocommerce_wrapper_before() { echo '<div class="site-container woocommerce-content">'; }
add_action( 'woocommerce_before_main_content', 'bilgishoptheme_woocommerce_wrapper_before', 5 );
function bilgishoptheme_woocommerce_wrapper_after() { echo '</div>'; }
add_action( 'woocommerce_after_main_content', 'bilgishoptheme_woocommerce_wrapper_after', 50 );
