<?php
/**
 * Current year block renderer.
 *
 * @package ProPressBlocks
 */

namespace ProSolutions\ProPress\Blocks\Block;

defined( 'ABSPATH' ) || exit;

final class CurrentYearBlock {
	/**
	 * Render the block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render( $attributes ) {
		$prefix  = isset( $attributes['prefix'] ) ? sanitize_text_field( $attributes['prefix'] ) : '';
		$suffix  = isset( $attributes['suffix'] ) ? sanitize_text_field( $attributes['suffix'] ) : '';
		$wrapper = get_block_wrapper_attributes( array( 'class' => 'propress-current-year' ) );
		return sprintf(
			'<span %1$s>%2$s%3$s%4$s</span>',
			$wrapper,
			esc_html( $prefix ),
			esc_html( wp_date( 'Y' ) ),
			esc_html( $suffix )
		);
	}
}
