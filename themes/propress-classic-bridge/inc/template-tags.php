<?php
/**
 * Small template helpers.
 *
 * @package ProPressClassicBridge
 */

defined( 'ABSPATH' ) || exit;

/**
 * Print an accessible publication date.
 *
 * @return void
 */
function propress_classic_posted_on() {
	$time = sprintf(
		'<time class="entry-date published updated" datetime="%1$s">%2$s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	printf( '<span class="posted-on">%s</span>', wp_kses_post( $time ) );
}

/**
 * Print the author link.
 *
 * @return void
 */
function propress_classic_posted_by() {
	printf(
		'<span class="byline">%1$s <a class="url fn n" href="%2$s">%3$s</a></span>',
		esc_html__( 'By', 'propress-classic-bridge' ),
		esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}
