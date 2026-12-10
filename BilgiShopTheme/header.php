<?php /** Header template. */ ?>
<!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?><a class="skip-link" href="#primary"><?php esc_html_e( 'رفتن به محتوای اصلی', 'bilgishoptheme' ); ?></a>
<header class="site-header"><div class="site-container header-inner">
	<div class="site-branding"><?php bilgishoptheme_site_branding(); ?></div>
	<button class="menu-toggle" type="button" aria-controls="primary-menu" aria-expanded="false"><span class="screen-reader-text"><?php esc_html_e( 'باز و بسته کردن منو', 'bilgishoptheme' ); ?></span><span aria-hidden="true">☰</span></button>
	<?php bilgishoptheme_primary_navigation(); ?>
	<?php bilgishoptheme_header_tools(); ?>
</div></header>
