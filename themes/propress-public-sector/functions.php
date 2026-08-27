<?php
/**
 * ProPress Public Sector child theme functions.
 *
 * @package PropressPublicSector
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue child presentation styles after the parent foundation.
 *
 * @return void
 */
function propress_public_sector_enqueue_assets() {
	wp_enqueue_style(
		'propress-public-sector',
		get_stylesheet_directory_uri() . '/assets/css/child.css',
		array( 'propress-foundation' ),
		'0.1.0'
	);
}
add_action( 'wp_enqueue_scripts', 'propress_public_sector_enqueue_assets' );

/**
 * Add the child editor stylesheet.
 *
 * @return void
 */
function propress_public_sector_editor_assets() {
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'propress_public_sector_editor_assets', 20 );
