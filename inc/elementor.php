<?php
/**
 * Elementor (free) compatibility.
 *
 * What this does:
 * - Pages built with Elementor render full-width inside the theme header/footer.
 * - A static front page built with Elementor replaces the theme homepage.
 * - Inter, Familjen Grotesk, Arimo, Gelasio and DM Sans are offered in Elementor's font list as self-hosted
 *   fonts, so Elementor does not load them from Google.
 * - "Sync design tokens" (Appearance › Typespace Setup) writes the brand
 *   colours, fonts and 708px content width into Elementor's Site Settings.
 *
 * What it does not do: Elementor Free has no Theme Builder, so header, footer,
 * project archive and case-study templates are always rendered by the theme.
 * If Elementor Pro is installed its header/footer locations are honoured.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is Elementor active?
 *
 * @return bool
 */
function ts_elementor_active() {
	return defined( 'ELEMENTOR_VERSION' );
}

/**
 * Let Elementor edit projects too (for free-form content inside the case study).
 */
function ts_elementor_cpt_support() {
	if ( ! ts_elementor_active() ) {
		return;
	}
	add_post_type_support( 'project', 'elementor' );
}
add_action( 'init', 'ts_elementor_cpt_support', 20 );

/**
 * Self-hosted theme fonts in Elementor's font picker (group "system" = no Google request).
 *
 * @param array $fonts Fonts.
 * @return array
 */
function ts_elementor_fonts( $fonts ) {
	$fonts['Inter']        = 'system';
	$fonts['Familjen Grotesk'] = 'system';
	$fonts['Arimo']            = 'system';
	$fonts['Gelasio']          = 'system';
	$fonts['Bai Jamjuree'] = 'system';
	$fonts['DM Sans']      = 'system';
	return $fonts;
}
add_filter( 'elementor/fonts/additional_fonts', 'ts_elementor_fonts' );

/**
 * Elementor Pro only: register theme locations so Pro's header/footer templates can replace ours.
 *
 * @param object $manager Locations manager.
 */
function ts_elementor_locations( $manager ) {
	$manager->register_all_core_location();
}
add_action( 'elementor/theme/register_locations', 'ts_elementor_locations' );

/**
 * Write the design tokens into Elementor's active kit (Site Settings).
 *
 * @return bool|WP_Error
 */
function ts_elementor_sync_kit() {
	if ( ! ts_elementor_active() ) {
		return new WP_Error( 'ts_no_elementor', __( 'Elementor is not active.', 'typespace' ) );
	}
	$kit_id = (int) get_option( 'elementor_active_kit' );
	if ( ! $kit_id || ! get_post( $kit_id ) ) {
		return new WP_Error( 'ts_no_kit', __( 'Elementor has no active kit yet. Open Elementor once, then try again.', 'typespace' ) );
	}
	$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
	$settings = is_array( $settings ) ? $settings : array();

	$settings['system_colors'] = array(
		array( '_id' => 'primary', 'title' => __( 'Brand pink', 'typespace' ), 'color' => '#AB066F' ),
		array( '_id' => 'secondary', 'title' => __( 'Brand blue', 'typespace' ), 'color' => '#1C9AD6' ),
		array( '_id' => 'text', 'title' => __( 'Text', 'typespace' ), 'color' => '#FFFFFF' ),
		array( '_id' => 'accent', 'title' => __( 'Accent (pink light)', 'typespace' ), 'color' => '#E82AA1' ),
	);
	$custom = array(
		'ts_bg'        => array( __( 'Background', 'typespace' ), '#0F0F0F' ),
		'ts_raised'    => array( __( 'Raised (pills, stat boxes)', 'typespace' ), '#231F20' ),
		'ts_stroke'    => array( __( 'Stroke', 'typespace' ), '#848081' ),
		'ts_pinkdeep'  => array( __( 'Pink deep (toggles, CTA)', 'typespace' ), '#AB066F' ),
		'ts_meta'      => array( __( 'Meta text', 'typespace' ), '#797C7F' ),
		'ts_white56'   => array( __( 'White 56%', 'typespace' ), 'rgba(255,255,255,0.56)' ),
	);
	$existing = isset( $settings['custom_colors'] ) && is_array( $settings['custom_colors'] ) ? $settings['custom_colors'] : array();
	$existing = array_values(
		array_filter(
			$existing,
			static function ( $c ) use ( $custom ) {
				return ! isset( $c['_id'] ) || ! isset( $custom[ $c['_id'] ] );
			}
		)
	);
	foreach ( $custom as $id => $c ) {
		$existing[] = array( '_id' => $id, 'title' => $c[0], 'color' => $c[1] );
	}
	$settings['custom_colors'] = $existing;

	$settings['system_typography'] = array(
		array( '_id' => 'primary', 'title' => __( 'Heading (Inter 57)', 'typespace' ), 'typography_typography' => 'custom', 'typography_font_family' => 'Inter', 'typography_font_weight' => '400', 'typography_font_size' => array( 'unit' => 'px', 'size' => 57, 'sizes' => array() ), 'typography_line_height' => array( 'unit' => 'em', 'size' => 1.12, 'sizes' => array() ) ),
		array( '_id' => 'secondary', 'title' => __( 'Display accent (Georgia italic / Gelasio)', 'typespace' ), 'typography_typography' => 'custom', 'typography_font_family' => 'Gelasio', 'typography_font_weight' => '400' ),
		array( '_id' => 'text', 'title' => __( 'Body (Inter)', 'typespace' ), 'typography_typography' => 'custom', 'typography_font_family' => 'Inter', 'typography_font_weight' => '400' ),
		array( '_id' => 'accent', 'title' => __( 'Project meta (DM Sans 17)', 'typespace' ), 'typography_typography' => 'custom', 'typography_font_family' => 'DM Sans', 'typography_font_weight' => '400', 'typography_font_size' => array( 'unit' => 'px', 'size' => 17, 'sizes' => array() ) ),
	);
	// The homepage content column in the Figma file is 708px wide.
	$settings['container_width'] = array( 'unit' => 'px', 'size' => 708, 'sizes' => array() );
	$settings['space_between_widgets'] = array( 'column' => '24', 'row' => '24', 'isLinked' => true, 'unit' => 'px', 'size' => 24, 'sizes' => array() );
	$settings['body_background_background'] = 'classic';
	$settings['body_background_color']      = '#0F0F0F';

	update_post_meta( $kit_id, '_elementor_page_settings', $settings );

	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	update_option( 'ts_elementor_synced', time() );
	return true;
}

/**
 * Elementor JSON templates shipped with the theme.
 *
 * @return array<string,string> filename => label.
 */
function ts_elementor_templates() {
	return array(
		'homepage.json'          => __( 'Homepage (exact Figma layout: intro, artwork, stats, clients, services, contact)', 'typespace' ),
		'sections/intro.json'    => __( 'Section: Logo + hero heading', 'typespace' ),
		'sections/artwork.json'  => __( 'Section: Sticker + 3D ribbon', 'typespace' ),
		'sections/stats.json'    => __( 'Section: Stat boxes', 'typespace' ),
		'sections/services.json' => __( 'Section: Services accordion', 'typespace' ),
		'sections/contact.json'  => __( 'Section: Contact form', 'typespace' ),
		'sections/projects.json' => __( 'Section: Project blocks (category page layout)', 'typespace' ),
	);
}
