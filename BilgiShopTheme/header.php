<?php /** Header template. */ ?>
<!doctype html><html <?php language_attributes(); ?>><head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?><a class="skip-link" href="#primary"><?php esc_html_e( 'رفتن به محتوای اصلی', 'bilgishoptheme' ); ?></a>
<header class="site-header"><div class="site-container header-inner"><div class="site-branding"><?php ravand_shop_site_branding(); ?></div><?php ravand_shop_primary_navigation(); ?></div></header>
