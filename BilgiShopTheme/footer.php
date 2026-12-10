<?php /** Footer template. */ ?>
<footer class="site-footer"><div class="site-container footer-inner">
<?php if ( has_nav_menu( 'footer' ) ) : ?><nav aria-label="<?php esc_attr_e( 'منوی پابرگ', 'bilgishoptheme' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'depth' => 1 ) ); ?></nav><?php endif; ?>
<p><?php printf( esc_html__( '© %1$s %2$s', 'bilgishoptheme' ), esc_html( gmdate( 'Y' ) ), esc_html( get_bloginfo( 'name' ) ) ); ?></p></div></footer><?php wp_footer(); ?></body></html>
