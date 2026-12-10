<?php get_header(); ?>
<main id="primary" class="site-main site-container">
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'content-card' ); ?>><header><h1><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h1></header><div><?php the_excerpt(); ?></div></article>
<?php endwhile; the_posts_navigation(); else : ?><section class="content-card"><h1><?php esc_html_e( 'محتوایی پیدا نشد', 'bilgishoptheme' ); ?></h1></section><?php endif; ?></main>
<?php get_footer();
