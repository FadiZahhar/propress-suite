<?php
/**
 * Title: Query cards and pagination
 * Slug: propress-foundation/query-cards
 * Categories: propress-query
 * Keywords: posts, archive, query
 * Block Types: core/query
 */
?>
<!-- wp:query {"queryId":1,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"","inherit":true},"align":"wide","className":"is-style-cards"} -->
<div class="wp-block-query alignwide is-style-cards"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} --><!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9","style":{"border":{"radius":"var:custom|radius|medium"}}} /--><!-- wp:post-terms {"term":"category","textColor":"primary","fontSize":"small"} /--><!-- wp:post-title {"isLink":true,"fontSize":"x-large"} /--><!-- wp:post-excerpt {"moreText":"Read article"} /--><!-- wp:post-date {"textColor":"muted","fontSize":"small"} /--><!-- /wp:post-template --><!-- wp:query-pagination {"layout":{"type":"flex","justifyContent":"space-between"}} --><!-- wp:query-pagination-previous /--><!-- wp:query-pagination-numbers /--><!-- wp:query-pagination-next /--><!-- /wp:query-pagination --><!-- wp:query-no-results --><!-- wp:paragraph --><p><?php esc_html_e( 'No posts were found.', 'propress-foundation' ); ?></p><!-- /wp:paragraph --><!-- /wp:query-no-results --></div><!-- /wp:query -->
