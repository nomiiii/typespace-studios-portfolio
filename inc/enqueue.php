<?php
/**
 * Front-end and admin assets.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Asset version: file modification time in development, theme version otherwise.
 *
 * @param string $relative Path relative to theme root.
 * @return string
 */
function ts_asset_version( $relative ) {
	$path = TS_THEME_DIR . '/' . $relative;
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $path ) ) {
		return (string) filemtime( $path );
	}
	return TS_THEME_VERSION;
}

/**
 * Front-end styles and scripts. No jQuery, no third-party libraries.
 */
function ts_enqueue_assets() {
	wp_enqueue_style( 'ts-tokens', TS_THEME_URI . '/assets/css/tokens.css', array(), ts_asset_version( 'assets/css/tokens.css' ) );
	wp_enqueue_style( 'ts-main', TS_THEME_URI . '/assets/css/main.css', array( 'ts-tokens' ), ts_asset_version( 'assets/css/main.css' ) );
	wp_enqueue_style( 'ts-figma', TS_THEME_URI . '/assets/css/figma.css', array( 'ts-main' ), ts_asset_version( 'assets/css/figma.css' ) );

	wp_enqueue_script(
		'ts-main',
		TS_THEME_URI . '/assets/js/main.js',
		array(),
		ts_asset_version( 'assets/js/main.js' ),
		array(
			'strategy'  => 'defer',
			'in_footer' => true,
		)
	);
	wp_localize_script(
		'ts-main',
		'tsPortfolio',
		array(
			'i18n' => array(
				'expand'      => __( 'Show project details', 'typespace' ),
				'collapse'    => __( 'Hide project details', 'typespace' ),
				'menuOpen'    => __( 'Open menu', 'typespace' ),
				'menuClose'   => __( 'Close menu', 'typespace' ),
				'lightbox'    => __( 'Image viewer', 'typespace' ),
				'close'       => __( 'Close', 'typespace' ),
				'previous'    => __( 'Previous image', 'typespace' ),
				'next'        => __( 'Next image', 'typespace' ),
				/* translators: %s: number of projects. */
				'resultCount' => __( '%s projects shown', 'typespace' ),
				'copied'      => __( 'Link copied', 'typespace' ),
			),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'ts_enqueue_assets' );

/**
 * Self-hosted fonts (no external requests). Preload the two files used above the fold.
 */
function ts_font_face() {
	$base = esc_url( TS_THEME_URI . '/assets/fonts/' );
	?>
<link rel="preload" href="<?php echo $base; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>inter-latin-var.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?php echo $base; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>familjen-grotesk-latin-var.woff2" as="font" type="font/woff2" crossorigin>
<style id="ts-fonts">
@font-face{font-family:'Inter';font-style:normal;font-weight:100 900;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>inter-latin-var.woff2') format('woff2');}
@font-face{font-family:'Familjen Grotesk';font-style:normal;font-weight:400 700;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>familjen-grotesk-latin-var.woff2') format('woff2');}
@font-face{font-family:'Arimo';font-style:normal;font-weight:400;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>arimo-latin-400.woff2') format('woff2');}
@font-face{font-family:'Arimo';font-style:normal;font-weight:500;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>arimo-latin-500.woff2') format('woff2');}
@font-face{font-family:'Gelasio';font-style:italic;font-weight:400;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>gelasio-latin-400-italic.woff2') format('woff2');}
@font-face{font-family:'Gelasio';font-style:italic;font-weight:500;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>gelasio-latin-500-italic.woff2') format('woff2');}
@font-face{font-family:'Bai Jamjuree';font-style:normal;font-weight:400;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>bai-jamjuree-latin-400-normal.woff2') format('woff2');}
@font-face{font-family:'Bai Jamjuree';font-style:normal;font-weight:600;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>bai-jamjuree-latin-600-normal.woff2') format('woff2');}
@font-face{font-family:'DM Sans';font-style:normal;font-weight:100 1000;font-display:swap;src:url('<?php echo $base; // phpcs:ignore ?>dm-sans-latin-var.woff2') format('woff2');}
</style>
	<?php
}
add_action( 'wp_head', 'ts_font_face', 1 );
add_action( 'admin_head', 'ts_font_face', 1 );

/**
 * Admin assets for the project editor (case-study builder) and term screens.
 *
 * @param string $hook Current admin page.
 */
function ts_admin_assets( $hook ) {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}
	$is_project = in_array( $hook, array( 'post.php', 'post-new.php' ), true ) && 'project' === $screen->post_type;
	$is_term    = in_array( $hook, array( 'edit-tags.php', 'term.php' ), true ) && 'project_category' === $screen->taxonomy;
	$is_setup   = 'appearance_page_ts-setup' === $hook;
	if ( ! $is_project && ! $is_term && ! $is_setup ) {
		return;
	}
	wp_enqueue_media();
	wp_enqueue_style( 'ts-admin', TS_THEME_URI . '/assets/css/admin.css', array(), ts_asset_version( 'assets/css/admin.css' ) );
	wp_enqueue_script( 'ts-admin', TS_THEME_URI . '/assets/js/admin.js', array( 'jquery', 'jquery-ui-sortable' ), ts_asset_version( 'assets/js/admin.js' ), true );
	wp_localize_script(
		'ts-admin',
		'tsAdmin',
		array(
			'i18n' => array(
				'chooseImages' => __( 'Choose images', 'typespace' ),
				'chooseImage'  => __( 'Choose image', 'typespace' ),
				'useImages'    => __( 'Use these images', 'typespace' ),
				'useImage'     => __( 'Use this image', 'typespace' ),
				'confirmRemove' => __( 'Remove this section? Its content will be deleted when you update the project.', 'typespace' ),
			),
		)
	);
}
add_action( 'admin_enqueue_scripts', 'ts_admin_assets' );

/**
 * Block editor styles for the project content area.
 */
function ts_block_editor_assets() {
	wp_enqueue_style( 'ts-editor-fonts', TS_THEME_URI . '/assets/css/editor.css', array(), ts_asset_version( 'assets/css/editor.css' ) );
}
add_action( 'enqueue_block_editor_assets', 'ts_block_editor_assets' );
