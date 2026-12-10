<?php
/** Reusable template helpers. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
function bilgishoptheme_site_branding() {
	if ( has_custom_logo() ) { the_custom_logo(); return; }
	echo '<p class="site-title"><a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . esc_html( get_bloginfo( 'name' ) ) . '</a></p>';
}
function bilgishoptheme_primary_navigation() {
	wp_nav_menu( array( 'theme_location' => 'primary', 'container' => 'nav', 'container_class' => 'primary-navigation', 'container_aria_label' => esc_attr__( 'منوی اصلی', 'bilgishoptheme' ), 'menu_id' => 'primary-menu', 'fallback_cb' => false ) );
}

function bilgishoptheme_header_tools() {
	?>
	<div class="header-tools">
		<?php if ( function_exists( 'get_product_search_form' ) ) : ?>
			<div class="header-search"><?php get_product_search_form(); ?></div>
			<a class="header-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'مشاهده سبد خرید', 'bilgishoptheme' ); ?>">
				<span aria-hidden="true">🛒</span>
				<span><?php esc_html_e( 'سبد خرید', 'bilgishoptheme' ); ?></span>
				<span class="cart-count"><?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></span>
			</a>
		<?php endif; ?>
	</div>
	<?php
}
