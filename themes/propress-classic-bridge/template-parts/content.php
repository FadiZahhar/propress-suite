<?php
/**
 * Default content template part.
 *
 * @package ProPressClassicBridge
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<header class="entry-header">
		<?php if ( is_singular() ) { the_title( '<h1 class="entry-title">', '</h1>' ); } else { the_title( '<h2 class="entry-title"><a href="' . esc_url( get_permalink() ) . '" rel="bookmark">', '</a></h2>' ); } ?>
		<?php if ( 'post' === get_post_type() ) : ?><div class="entry-meta"><?php propress_classic_posted_on(); propress_classic_posted_by(); ?></div><?php endif; ?>
	</header>
	<?php if ( has_post_thumbnail() ) : ?><div class="post-thumbnail"><?php the_post_thumbnail( 'large' ); ?></div><?php endif; ?>
	<div class="entry-content">
		<?php if ( is_singular() ) { the_content(); wp_link_pages(); } else { the_excerpt(); } ?>
	</div>
</article>
