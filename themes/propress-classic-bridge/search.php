<?php
/**
 * Search results template.
 *
 * @package ProPressClassicBridge
 */
get_header();
?>
<header class="archive-header"><h1 class="page-title"><?php printf( esc_html__( 'Search results for: %s', 'propress-classic-bridge' ), '<span>' . esc_html( get_search_query() ) . '</span>' ); ?></h1><?php get_search_form(); ?></header>
<main id="primary" class="site-main">
	<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'search' ); endwhile; the_posts_navigation(); else : get_template_part( 'template-parts/content', 'none' ); endif; ?>
</main>
<?php get_footer(); ?>
