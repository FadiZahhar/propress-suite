<?php
/**
 * Reading time block renderer.
 *
 * @package ProPressBlocks
 */

namespace ProSolutions\ProPress\Blocks\Block;

use ProSolutions\ProPress\Blocks\Support\ReadingTimeCalculator;

defined( 'ABSPATH' ) || exit;

final class ReadingTimeBlock {
	/**
	 * Render the block.
	 *
	 * @param array    $attributes Block attributes.
	 * @param string   $content    Saved content, unused for dynamic block.
	 * @param \WP_Block $block      Block instance.
	 * @return string
	 */
	public function render( $attributes, $content = '', $block = null ) {
		$post_id = 0;
		if ( $block instanceof \WP_Block && ! empty( $block->context['postId'] ) ) {
			$post_id = (int) $block->context['postId'];
		}
		if ( ! $post_id ) {
			$post_id = (int) get_the_ID();
		}

		$post_content = $post_id ? (string) get_post_field( 'post_content', $post_id ) : '';
		$wpm          = isset( $attributes['wordsPerMinute'] ) ? (int) $attributes['wordsPerMinute'] : 200;
		$minutes      = ( new ReadingTimeCalculator() )->minutes( $post_content, $wpm );
		$prefix       = isset( $attributes['prefix'] ) ? sanitize_text_field( $attributes['prefix'] ) : '';
		$suffix       = isset( $attributes['suffix'] ) ? sanitize_text_field( $attributes['suffix'] ) : __( ' min read', 'propress-blocks' );
		$wrapper      = get_block_wrapper_attributes( array( 'class' => 'propress-reading-time' ) );

		return sprintf(
			'<span %1$s>%2$s%3$d%4$s</span>',
			$wrapper,
			esc_html( $prefix ),
			$minutes,
			esc_html( $suffix )
		);
	}
}
