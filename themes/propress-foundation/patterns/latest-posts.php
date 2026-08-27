<?php
/**
 * Title: Latest posts section
 * Slug: propress-foundation/latest-posts
 * Categories: propress-query
 * Keywords: latest posts, news
 */
?>
<!-- wp:group {"align":"full","className":"propress-section","backgroundColor":"surface","layout":{"type":"constrained"}} --><div class="wp-block-group alignfull propress-section has-surface-background-color has-background"><!-- wp:group {"align":"wide","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} --><div class="wp-block-group alignwide"><!-- wp:heading {"fontSize":"xx-large"} --><h2 class="wp-block-heading has-xx-large-font-size"><?php esc_html_e( 'Latest insights', 'propress-foundation' ); ?></h2><!-- /wp:heading --><!-- wp:paragraph --><p><a href="/insights/"><?php esc_html_e( 'View all insights', 'propress-foundation' ); ?></a></p><!-- /wp:paragraph --></div><!-- /wp:group --><!-- wp:query {"query":{"perPage":3,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","inherit":false},"align":"wide","className":"is-style-cards"} --><div class="wp-block-query alignwide is-style-cards"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} --><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /--><!-- wp:post-title {"isLink":true,"fontSize":"x-large"} /--><!-- wp:post-excerpt {"moreText":"Read article"} /--><!-- /wp:post-template --></div><!-- /wp:query --></div><!-- /wp:group -->
