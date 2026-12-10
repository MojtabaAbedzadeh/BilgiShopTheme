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
			<div class="header-search" data-product-search><?php get_product_search_form(); ?><div class="live-search-results" hidden></div></div>
			<button class="product-list-trigger" type="button" data-open-product-list="wishlist"><span aria-hidden="true">♡</span><span class="screen-reader-text"><?php esc_html_e( 'علاقه‌مندی‌ها', 'bilgishoptheme' ); ?></span><span class="product-list-count" data-count-wishlist>0</span></button>
			<button class="product-list-trigger" type="button" data-open-product-list="compare"><span aria-hidden="true">⇄</span><span class="screen-reader-text"><?php esc_html_e( 'مقایسه محصولات', 'bilgishoptheme' ); ?></span><span class="product-list-count" data-count-compare>0</span></button>
			<a class="header-cart" href="<?php echo esc_url( wc_get_cart_url() ); ?>" aria-label="<?php esc_attr_e( 'مشاهده سبد خرید', 'bilgishoptheme' ); ?>">
				<span aria-hidden="true">🛒</span>
				<span><?php esc_html_e( 'سبد خرید', 'bilgishoptheme' ); ?></span>
				<span class="cart-count"><?php echo esc_html( WC()->cart ? WC()->cart->get_cart_contents_count() : 0 ); ?></span>
			</a>
		<?php endif; ?>
	</div>
	<?php
}

function bilgishoptheme_product_list_dialog() {
	if ( ! function_exists( 'get_product_search_form' ) ) { return; }
	?>
	<div class="product-list-dialog" id="product-list-dialog" role="dialog" aria-modal="true" aria-labelledby="product-list-title" hidden>
		<div class="product-list-dialog__panel">
			<button class="product-list-close" type="button" data-close-product-list aria-label="<?php esc_attr_e( 'بستن', 'bilgishoptheme' ); ?>">×</button>
			<h2 id="product-list-title"></h2>
			<div data-product-list-content aria-live="polite"></div>
		</div>
	</div>
	<?php
}
add_action( 'wp_footer', 'bilgishoptheme_product_list_dialog' );
