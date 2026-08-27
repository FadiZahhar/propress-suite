<?php
/**
 * ProPress Child Starter child theme functions.
 *
 * @package PropressChildStarter
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue child presentation styles after the parent foundation.
 *
 * @return void
 */
function propress_child_starter_enqueue_assets() {
	wp_enqueue_style(
		'propress-child-starter',
		get_stylesheet_directory_uri() . '/assets/css/child.css',
		array( 'propress-foundation' ),
		'0.1.0'
	);
}
add_action( 'wp_enqueue_scripts', 'propress_child_starter_enqueue_assets' );

/**
 * Add the child editor stylesheet.
 *
 * @return void
 */
function propress_child_starter_editor_assets() {
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'propress_child_starter_editor_assets', 20 );
