<?php
/**
 * Theme setup.
 *
 * @package ProPressClassicBridge
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'PROPRESS_CLASSIC_VERSION' ) ) {
	define( 'PROPRESS_CLASSIC_VERSION', '0.1.0' );
}

/**
 * Register supports and menus.
 *
 * @return void
 */
function propress_classic_setup() {
	load_theme_textdomain( 'propress-classic-bridge', get_template_directory() . '/languages' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'block-template-parts' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
	add_editor_style( array( 'assets/css/classic.css', 'assets/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary navigation', 'propress-classic-bridge' ),
			'footer'  => __( 'Footer navigation', 'propress-classic-bridge' ),
		)
	);
}
add_action( 'after_setup_theme', 'propress_classic_setup' );

/**
 * Register the optional sidebar.
 *
 * @return void
 */
function propress_classic_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'propress-classic-bridge' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Optional sidebar for project templates.', 'propress-classic-bridge' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'propress_classic_widgets_init' );

/**
 * Register the shared pattern category.
 *
 * @return void
 */
function propress_classic_patterns() {
	register_block_pattern_category(
		'propress-classic',
		array( 'label' => __( 'ProPress Classic', 'propress-classic-bridge' ) )
	);
}
add_action( 'init', 'propress_classic_patterns' );
