<?php
/**
 * Theme setup: supports, menus, image sizes.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register theme features.
 */
function ts_setup() {
	load_theme_textdomain( 'typespace', TS_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	// Keep the block editor on the same palette as the design system.
	add_theme_support( 'disable-custom-colors' );
	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'Brand pink', 'typespace' ), 'slug' => 'brand-primary', 'color' => '#AB066F' ),
			array( 'name' => __( 'Brand blue', 'typespace' ), 'slug' => 'brand-secondary', 'color' => '#1C9AD6' ),
			array( 'name' => __( 'Background', 'typespace' ), 'slug' => 'background', 'color' => '#0F0F0F' ),
			array( 'name' => __( 'Surface', 'typespace' ), 'slug' => 'surface', 'color' => '#1C1C1C' ),
			array( 'name' => __( 'Text', 'typespace' ), 'slug' => 'text', 'color' => '#FFFFFF' ),
			array( 'name' => __( 'Text secondary', 'typespace' ), 'slug' => 'text-secondary', 'color' => '#C8C8C8' ),
		)
	);
	add_editor_style( array( 'assets/css/tokens.css', 'assets/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu (header)', 'typespace' ),
			'footer'  => __( 'Footer menu', 'typespace' ),
		)
	);

	// Image sizes match the Figma Image Container ratios.
	add_image_size( 'ts-16x9', 1600, 900, true );
	add_image_size( 'ts-4x3', 1200, 900, true );
	add_image_size( 'ts-4x5', 960, 1200, true );
	add_image_size( 'ts-square', 1000, 1000, true );
	add_image_size( 'ts-wide', 2400, 1350, true );
}
add_action( 'after_setup_theme', 'ts_setup' );

/**
 * Content width for embeds (12-col container).
 */
function ts_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'ts_content_width', 1280 );
}
add_action( 'after_setup_theme', 'ts_content_width', 0 );

/**
 * Human-readable names for the custom sizes in the media modal.
 *
 * @param array $sizes Sizes.
 * @return array
 */
function ts_image_size_names( $sizes ) {
	return array_merge(
		$sizes,
		array(
			'ts-16x9'   => __( 'Wide 16:9', 'typespace' ),
			'ts-4x3'    => __( 'Landscape 4:3', 'typespace' ),
			'ts-4x5'    => __( 'Portrait 4:5', 'typespace' ),
			'ts-square' => __( 'Square 1:1', 'typespace' ),
		)
	);
}
add_filter( 'image_size_names_choose', 'ts_image_size_names' );

/**
 * Add a no-js class that main.js swaps for js — enables progressive enhancement
 * (accordion panels stay open and readable if JavaScript fails).
 *
 * @param array $classes Body classes.
 * @return array
 */
function ts_body_classes( $classes ) {
	$classes[] = 'ts-theme';
	if ( is_singular( 'project' ) ) {
		$classes[] = 'ts-case-study';
	}
	return $classes;
}
add_filter( 'body_class', 'ts_body_classes' );

/**
 * Swap no-js → js before paint.
 */
function ts_js_class() {
	echo "<script>document.documentElement.classList.replace('no-js','js');</script>\n";
}
add_action( 'wp_head', 'ts_js_class', 0 );

/**
 * Excerpt length / more.
 *
 * @return int
 */
function ts_excerpt_length() {
	return 28;
}
add_filter( 'excerpt_length', 'ts_excerpt_length' );

/**
 * Plain ellipsis for excerpts.
 *
 * @return string
 */
function ts_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'ts_excerpt_more' );

/**
 * On theme activation: flush rewrites for /work/ URLs and keep Elementor from
 * imposing its default colours / fonts over the design tokens.
 */
function ts_after_switch_theme() {
	ts_register_post_types();
	ts_ensure_default_terms();
	flush_rewrite_rules();

	if ( false === get_option( 'elementor_disable_color_schemes', false ) ) {
		update_option( 'elementor_disable_color_schemes', 'yes' );
	}
	if ( false === get_option( 'elementor_disable_typography_schemes', false ) ) {
		update_option( 'elementor_disable_typography_schemes', 'yes' );
	}
}
add_action( 'after_switch_theme', 'ts_after_switch_theme' );
