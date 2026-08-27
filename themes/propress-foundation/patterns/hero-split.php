<?php
/**
 * Title: Split hero
 * Slug: propress-foundation/hero-split
 * Categories: propress-hero, featured
 * Keywords: hero, introduction, image
 * Viewport Width: 1440
 */
?>
<!-- wp:group {"align":"full","className":"propress-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|90","bottom":"var:preset|spacing|90"}}},"backgroundColor":"surface","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull propress-section has-surface-background-color has-background" style="padding-top:var(--wp--preset--spacing--90);padding-bottom:var(--wp--preset--spacing--90)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide","style":{"spacing":{"blockGap":{"left":"var:preset|spacing|70"}}}} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">
		<!-- wp:column {"verticalAlignment":"center","width":"55%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:55%">
			<!-- wp:paragraph {"className":"propress-eyebrow"} --><p class="propress-eyebrow"><?php esc_html_e( 'Modern WordPress foundation', 'propress-foundation' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:heading {"level":1,"fontSize":"display"} --><h1 class="wp-block-heading has-display-font-size"><?php esc_html_e( 'Build faster without compromising the foundation.', 'propress-foundation' ); ?></h1><!-- /wp:heading -->
			<!-- wp:paragraph {"textColor":"muted","fontSize":"large"} --><p class="has-muted-color has-text-color has-large-font-size"><?php esc_html_e( 'Use native blocks, governed design tokens, accessible patterns, and update-safe child themes.', 'propress-foundation' ); ?></p><!-- /wp:paragraph -->
			<!-- wp:buttons --><div class="wp-block-buttons"><!-- wp:button {"className":"is-style-arrow"} --><div class="wp-block-button is-style-arrow"><a class="wp-block-button__link wp-element-button"><?php esc_html_e( 'Explore the framework', 'propress-foundation' ); ?></a></div><!-- /wp:button --><!-- wp:button {"backgroundColor":"base","textColor":"contrast","className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-contrast-color has-base-background-color has-text-color has-background wp-element-button"><?php esc_html_e( 'View documentation', 'propress-foundation' ); ?></a></div><!-- /wp:button --></div><!-- /wp:buttons -->
		</div><!-- /wp:column -->
		<!-- wp:column {"verticalAlignment":"center","width":"45%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:45%"><!-- wp:group {"className":"is-style-surface","style":{"shadow":"var:preset|shadow|large"},"backgroundColor":"base","layout":{"type":"constrained"}} --><div class="wp-block-group is-style-surface has-base-background-color has-background" style="box-shadow:var(--wp--preset--shadow--large)"><!-- wp:heading {"level":3} --><h3 class="wp-block-heading"><?php esc_html_e( 'Designed for extension', 'propress-foundation' ); ?></h3><!-- /wp:heading --><!-- wp:list {"className":"is-style-checkmarks"} --><ul class="is-style-checkmarks"><li><?php esc_html_e( 'Full Site Editing parent', 'propress-foundation' ); ?></li><li><?php esc_html_e( 'Semantic design tokens', 'propress-foundation' ); ?></li><li><?php esc_html_e( 'Core-block patterns', 'propress-foundation' ); ?></li><li><?php esc_html_e( 'Child-theme contract', 'propress-foundation' ); ?></li></ul><!-- /wp:list --></div><!-- /wp:group --></div><!-- /wp:column -->
	</div><!-- /wp:columns -->
</div><!-- /wp:group -->
