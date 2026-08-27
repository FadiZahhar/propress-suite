<?php
/**
 * Breadcrumbs block renderer.
 *
 * @package ProPressBlocks
 */

namespace ProSolutions\ProPress\Blocks\Block;

use ProSolutions\ProPress\Blocks\Support\BreadcrumbTrail;

defined( 'ABSPATH' ) || exit;

final class BreadcrumbsBlock {
	/**
	 * Render the block.
	 *
	 * @param array $attributes Block attributes.
	 * @return string
	 */
	public function render( $attributes ) {
		$home_label  = isset( $attributes['homeLabel'] ) ? sanitize_text_field( $attributes['homeLabel'] ) : __( 'Home', 'propress-blocks' );
		$separator   = isset( $attributes['separator'] ) ? sanitize_text_field( $attributes['separator'] ) : '/';
		$show_current = ! isset( $attributes['showCurrent'] ) || (bool) $attributes['showCurrent'];
		$items       = ( new BreadcrumbTrail() )->items( $home_label );

		if ( count( $items ) < 2 ) {
			return '';
		}
		if ( ! $show_current ) {
			array_pop( $items );
		}

		$wrapper = get_block_wrapper_attributes( array( 'class' => 'propress-breadcrumbs' ) );
		$output  = '<nav ' . $wrapper . ' aria-label="' . esc_attr__( 'Breadcrumb', 'propress-blocks' ) . '"><ol>';
		$total   = count( $items );
		foreach ( $items as $index => $item ) {
			$is_last = ( $index === $total - 1 );
			$output .= '<li>';
			if ( ! empty( $item['url'] ) && ! $is_last ) {
				$output .= '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
			} else {
				$output .= '<span' . ( $is_last ? ' aria-current="page"' : '' ) . '>' . esc_html( $item['label'] ) . '</span>';
			}
			if ( ! $is_last ) {
				$output .= '<span class="propress-breadcrumbs__separator" aria-hidden="true">' . esc_html( $separator ) . '</span>';
			}
			$output .= '</li>';
		}
		$output .= '</ol></nav>';
		return $output;
	}
}
