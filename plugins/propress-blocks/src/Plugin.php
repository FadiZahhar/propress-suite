<?php
/**
 * Plugin composition root.
 *
 * @package ProPressBlocks
 */

namespace ProSolutions\ProPress\Blocks;

use ProSolutions\ProPress\Blocks\Block\BreadcrumbsBlock;
use ProSolutions\ProPress\Blocks\Block\CurrentYearBlock;
use ProSolutions\ProPress\Blocks\Block\ReadingTimeBlock;

defined( 'ABSPATH' ) || exit;

final class Plugin {
	/** @var Plugin|null */
	private static $instance = null;

	/** @var Shortcodes */
	private $shortcodes;

	/**
	 * Get singleton instance.
	 *
	 * @return Plugin
	 */
	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	/**
	 * Attach hooks.
	 *
	 * @return void
	 */
	public function boot() {
		load_plugin_textdomain( 'propress-blocks', false, dirname( plugin_basename( PROPRESS_BLOCKS_FILE ) ) . '/languages' );
		add_action( 'init', array( $this, 'register_blocks' ) );
		$this->shortcodes = new Shortcodes();
		$this->shortcodes->register();
	}

	/**
	 * Register server-rendered blocks from metadata.
	 *
	 * @return void
	 */
	public function register_blocks() {
		register_block_type(
			PROPRESS_BLOCKS_DIR . 'blocks/breadcrumbs',
			array( 'render_callback' => array( new BreadcrumbsBlock(), 'render' ) )
		);
		register_block_type(
			PROPRESS_BLOCKS_DIR . 'blocks/current-year',
			array( 'render_callback' => array( new CurrentYearBlock(), 'render' ) )
		);
		register_block_type(
			PROPRESS_BLOCKS_DIR . 'blocks/reading-time',
			array( 'render_callback' => array( new ReadingTimeBlock(), 'render' ) )
		);
	}
}
