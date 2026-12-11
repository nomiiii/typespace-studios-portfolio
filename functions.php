<?php
/**
 * Typespace Studios Portfolio — theme bootstrap.
 *
 * Each concern lives in its own file in /inc so it is easy to find and extend.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

define( 'TS_THEME_VERSION', '1.4.0' );
define( 'TS_THEME_DIR', get_template_directory() );
define( 'TS_THEME_URI', get_template_directory_uri() );

$ts_includes = array(
	'inc/icons.php',          // SVG icon set shared with the Figma library.
	'inc/setup.php',          // Theme supports, menus, image sizes.
	'inc/enqueue.php',        // Styles, scripts, fonts.
	'inc/post-types.php',     // Projects post type + Project Categories taxonomy.
	'inc/project-data.php',   // Read helpers for project meta.
	'inc/meta-boxes.php',     // Native project details + case-study builder.
	'inc/term-meta.php',      // Icon / sub-services fields on project categories.
	'inc/template-tags.php',  // Rendering helpers used by templates.
	'inc/customizer.php',     // Homepage, contact, social and footer settings.
	'inc/contact.php',        // Contact form (email + stored messages), no plugin.
	'inc/shortcodes.php',     // [ts_projects] and friends for Elementor / block editor.
	'inc/seo.php',            // Meta description, Open Graph, schema (defers to SEO plugins).
	'inc/elementor.php',      // Elementor Free compatibility.
	'inc/demo-content.php',   // Optional sample content importer (Appearance › Typespace Setup).
	'inc/figma-content.php',  // One-time update: title, rail menu, categories and images as in Figma.
);

foreach ( $ts_includes as $ts_file ) {
	require_once TS_THEME_DIR . '/' . $ts_file;
}
unset( $ts_includes, $ts_file );
