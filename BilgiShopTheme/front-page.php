<?php
/** Storefront homepage. Elementor page content remains editable below the theme sections. */
get_header();
$hero_title  = get_theme_mod( 'bilgishoptheme_hero_title', __( 'خریدی ساده، انتخابی مطمئن', 'bilgishoptheme' ) );
$hero_text   = get_theme_mod( 'bilgishoptheme_hero_text', __( 'محصولات منتخب را با تجربه‌ای روان و امن تهیه کنید.', 'bilgishoptheme' ) );
$hero_button = get_theme_mod( 'bilgishoptheme_hero_button', __( 'مشاهده محصولات', 'bilgishoptheme' ) );
$default_shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
$hero_url    = get_theme_mod( 'bilgishoptheme_hero_url', $default_shop_url ? $default_shop_url : home_url( '/' ) );
?>
<main id="primary" class="site-main site-container storefront-home">
	<section class="storefront-hero" aria-labelledby="storefront-title">
		<div class="storefront-hero__content">
			<p class="storefront-eyebrow"><?php esc_html_e( 'به فروشگاه ما خوش آمدید', 'bilgishoptheme' ); ?></p>
			<h1 id="storefront-title"><?php echo esc_html( $hero_title ); ?></h1>
			<p><?php echo esc_html( $hero_text ); ?></p>
			<?php if ( $hero_button && $hero_url ) : ?><a class="storefront-hero__button" href="<?php echo esc_url( $hero_url ); ?>"><?php echo esc_html( $hero_button ); ?></a><?php endif; ?>
		</div>
	</section>

	<?php if ( class_exists( 'WooCommerce' ) ) : ?>
		<section class="storefront-section" aria-labelledby="storefront-categories"><h2 id="storefront-categories"><?php esc_html_e( 'خرید بر اساس دسته‌بندی', 'bilgishoptheme' ); ?></h2><?php echo do_shortcode( '[product_categories number="6" columns="3" hide_empty="1"]' ); ?></section>
		<section class="storefront-section" aria-labelledby="storefront-featured"><h2 id="storefront-featured"><?php esc_html_e( 'محصولات منتخب', 'bilgishoptheme' ); ?></h2><?php echo do_shortcode( '[products limit="8" columns="4" visibility="featured"]' ); ?></section>
		<section class="storefront-section" aria-labelledby="storefront-new"><h2 id="storefront-new"><?php esc_html_e( 'تازه‌رسیده‌ها', 'bilgishoptheme' ); ?></h2><?php echo do_shortcode( '[products limit="8" columns="4" orderby="date" order="DESC"]' ); ?></section>
	<?php endif; ?>

	<?php while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) : ?>
		<section class="storefront-editor-content content-card" aria-label="<?php esc_attr_e( 'محتوای سفارشی صفحه اصلی', 'bilgishoptheme' ); ?>"><div class="entry-content"><?php the_content(); ?></div></section>
	<?php endif; endwhile; ?>
</main>
<?php get_footer();
