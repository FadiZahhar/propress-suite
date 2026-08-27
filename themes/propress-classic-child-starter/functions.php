<?php
/**
 * Classic child starter functions.
 *
 * @package ProPressClassicChildStarter
 */

defined( 'ABSPATH' ) || exit;

function propress_classic_child_assets() {
	wp_enqueue_style( 'propress-classic-child', get_stylesheet_directory_uri() . '/assets/css/child.css', array( 'propress-classic' ), '0.1.0' );
}
add_action( 'wp_enqueue_scripts', 'propress_classic_child_assets' );
