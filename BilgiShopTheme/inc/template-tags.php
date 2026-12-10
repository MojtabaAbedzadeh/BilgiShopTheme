<?php
/** Reusable template helpers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function ravand_shop_site_branding() {
	if ( has_custom_logo() ) { the_custom_logo(); return; }
	echo '<p class="site-title"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . esc_html( get_bloginfo( 'name' ) ) . '</a></p>';
}
function ravand_shop_primary_navigation() {
	wp_nav_menu( array( 'theme_location' => 'primary', 'container' => 'nav', 'container_class' => 'primary-navigation', 'container_aria_label' => esc_attr__( 'منوی اصلی', 'bilgishoptheme' ), 'fallback_cb' => false ) );
}
