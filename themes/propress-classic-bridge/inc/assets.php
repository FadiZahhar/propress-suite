<?php
/**
 * Frontend assets.
 *
 * @package ProPressClassicBridge
 */

defined( 'ABSPATH' ) || exit;

/**
 * Enqueue styles and scripts.
 *
 * @return void
 */
function propress_classic_assets() {
	wp_enqueue_style( 'propress-classic-style', get_stylesheet_uri(), array(), PROPRESS_CLASSIC_VERSION );
	wp_enqueue_style( 'propress-classic', get_template_directory_uri() . '/assets/css/classic.css', array( 'propress-classic-style' ), PROPRESS_CLASSIC_VERSION );
	wp_enqueue_script( 'propress-classic-navigation', get_template_directory_uri() . '/assets/js/navigation.js', array(), PROPRESS_CLASSIC_VERSION, true );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'propress_classic_assets' );
