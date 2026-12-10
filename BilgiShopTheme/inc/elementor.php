<?php
/** Optional Elementor location support. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_register_elementor_locations( $manager ) {
	if ( method_exists( $manager, 'register_all_core_location' ) ) { $manager->register_all_core_location(); }
}
add_action( 'elementor/theme/register_locations', 'bilgishoptheme_register_elementor_locations' );
