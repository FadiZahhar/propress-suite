<?php
/**
 * Legacy shortcodes for migrations and PHP templates.
 *
 * @package ProPressBlocks
 */

namespace ProSolutions\ProPress\Blocks;

use ProSolutions\ProPress\Blocks\Block\BreadcrumbsBlock;
use ProSolutions\ProPress\Blocks\Block\CurrentYearBlock;
use ProSolutions\ProPress\Blocks\Block\ReadingTimeBlock;

defined( 'ABSPATH' ) || exit;

final class Shortcodes {
	/**
	 * Register prefixed shortcodes.
	 *
	 * @return void
	 */
	public function register() {
		add_shortcode( 'propress_breadcrumbs', array( $this, 'breadcrumbs' ) );
		add_shortcode( 'propress_current_year', array( $this, 'current_year' ) );
		add_shortcode( 'propress_reading_time', array( $this, 'reading_time' ) );
	}

	/** @param array $attributes Shortcode attributes. @return string */
	public function breadcrumbs( $attributes ) {
		$attributes = shortcode_atts(
			array( 'home_label' => __( 'Home', 'propress-blocks' ), 'separator' => '/', 'show_current' => 'yes' ),
			(array) $attributes,
			'propress_breadcrumbs'
		);
		return ( new BreadcrumbsBlock() )->render(
			array(
				'homeLabel'   => $attributes['home_label'],
				'separator'   => $attributes['separator'],
				'showCurrent' => 'no' !== strtolower( (string) $attributes['show_current'] ),
			)
		);
	}

	/** @param array $attributes Shortcode attributes. @return string */
	public function current_year( $attributes ) {
		$attributes = shortcode_atts( array( 'prefix' => '', 'suffix' => '' ), (array) $attributes, 'propress_current_year' );
		return ( new CurrentYearBlock() )->render( $attributes );
	}

	/** @param array $attributes Shortcode attributes. @return string */
	public function reading_time( $attributes ) {
		$attributes = shortcode_atts(
			array( 'prefix' => '', 'suffix' => __( ' min read', 'propress-blocks' ), 'words_per_minute' => 200 ),
			(array) $attributes,
			'propress_reading_time'
		);
		return ( new ReadingTimeBlock() )->render(
			array(
				'prefix'         => $attributes['prefix'],
				'suffix'         => $attributes['suffix'],
				'wordsPerMinute' => (int) $attributes['words_per_minute'],
			)
		);
	}
}
