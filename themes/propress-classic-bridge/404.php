<?php
/**
 * 404 template.
 *
 * @package ProPressClassicBridge
 */
get_header();
?>
<main id="primary" class="site-main">
	<section class="error-404 not-found">
		<header class="page-header"><h1 class="page-title"><?php esc_html_e( 'Page not found', 'propress-classic-bridge' ); ?></h1></header>
		<div class="page-content"><p><?php esc_html_e( 'The address may be outdated, or the page may have moved. Try searching the site.', 'propress-classic-bridge' ); ?></p><?php get_search_form(); ?></div>
	</section>
</main>
<?php get_footer(); ?>
