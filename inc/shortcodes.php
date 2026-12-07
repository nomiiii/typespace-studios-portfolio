<?php
/**
 * Shortcodes — the bridge for Elementor Free (Shortcode widget), the block
 * editor (Shortcode block) and classic content. Each renders exactly what the
 * theme renders, so Elementor pages match the Figma design.
 *
 * [ts_brand]                Round logo + studio name + tagline.
 * [ts_hero]                 Hero heading with glass chips.
 * [ts_artwork]              Sticker + ribbon.
 * [ts_stats]                Stat boxes.
 * [ts_clients]              Our Clients logos.
 * [ts_services]             Services accordion (categories).
 * [ts_contact]              Contact heading + working form.
 * [ts_statement]            "design with a pulse".
 * [ts_projects]             Project blocks (category page layout), or cards.
 * [ts_home_section name=""] Any homepage section.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Interpret yes/no/true/false/1/0.
 *
 * @param mixed $value Value.
 * @return bool
 */
function ts_bool( $value ) {
	return in_array( strtolower( (string) $value ), array( '1', 'yes', 'true', 'on' ), true );
}

/**
 * Wrap shortcode output.
 *
 * @param string $html HTML.
 * @param string $name Modifier.
 * @return string
 */
function ts_sc_wrap( $html, $name ) {
	return $html ? '<div class="ts-shortcode ts-shortcode--' . esc_attr( $name ) . '">' . $html . '</div>' : '';
}

add_shortcode(
	'ts_brand',
	static function () {
		ob_start();
		ts_brand_block();
		return ts_sc_wrap( (string) ob_get_clean(), 'brand' );
	}
);

add_shortcode(
	'ts_hero',
	static function ( $atts ) {
		$atts = shortcode_atts( array( 'text' => '', 'tag' => 'h1' ), $atts, 'ts_hero' );
		$tag  = in_array( $atts['tag'], array( 'h1', 'h2', 'p' ), true ) ? $atts['tag'] : 'h1';
		$text = $atts['text'] ? $atts['text'] : (string) ts_mod( 'ts_hero_heading' );
		return ts_sc_wrap( '<' . $tag . ' class="ts-hero">' . ts_hero_heading_html( $text ) . '</' . $tag . '>', 'hero' );
	}
);

add_shortcode(
	'ts_artwork',
	static function () {
		ob_start();
		get_template_part( 'template-parts/home/artwork' );
		return ts_sc_wrap( (string) ob_get_clean(), 'artwork' );
	}
);

add_shortcode(
	'ts_stats',
	static function ( $atts ) {
		$atts  = shortcode_atts( array( 'items' => '' ), $atts, 'ts_stats' );
		$lines = $atts['items'] ? str_replace( ';', "\n", $atts['items'] ) : (string) ts_mod( 'ts_stats' );
		return ts_sc_wrap( ts_stats_html( $lines ), 'stats' );
	}
);

add_shortcode(
	'ts_clients',
	static function () {
		return ts_sc_wrap( ts_clients_html(), 'clients' );
	}
);

add_shortcode(
	'ts_services',
	static function ( $atts ) {
		$atts = shortcode_atts( array( 'open_first' => 'yes', 'label' => null ), $atts, 'ts_services' );
		$args = array( 'first_open' => ts_bool( $atts['open_first'] ) );
		if ( null !== $atts['label'] ) {
			$args['label'] = $atts['label'];
		}
		return ts_sc_wrap( ts_services_accordion( $args ), 'services' );
	}
);

add_shortcode(
	'ts_contact',
	static function ( $atts ) {
		$atts = shortcode_atts( array( 'heading' => '' ), $atts, 'ts_contact' );
		return ts_sc_wrap( ts_contact_block( $atts['heading'] ), 'contact' );
	}
);

add_shortcode(
	'ts_statement',
	static function ( $atts ) {
		$atts = shortcode_atts( array( 'align' => 'left' ), $atts, 'ts_statement' );
		return ts_sc_wrap( ts_footer_statement( 'center' === $atts['align'] ? 'center' : 'left' ), 'statement' );
	}
);

/**
 * [ts_projects category="campaigns" limit="0" featured="no" layout="blocks|cards"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function ts_shortcode_projects( $atts ) {
	$atts     = shortcode_atts(
		array(
			'category' => '',
			'limit'    => 0,
			'featured' => 'no',
			'layout'   => 'blocks',
		),
		$atts,
		'ts_projects'
	);
	$projects = ts_get_projects(
		array(
			'category' => $atts['category'],
			'limit'    => absint( $atts['limit'] ),
			'featured' => ts_bool( $atts['featured'] ),
		)
	);
	if ( ! $projects ) {
		return '';
	}
	if ( 'cards' === $atts['layout'] ) {
		return ts_sc_wrap( ts_project_grid( $projects ), 'cards' );
	}
	$html = '';
	foreach ( $projects as $project ) {
		$html .= ts_project_showcase( $project );
	}
	return ts_sc_wrap( '<div class="ts-showcases">' . $html . '</div>', 'projects' );
}
add_shortcode( 'ts_projects', 'ts_shortcode_projects' );

/**
 * [ts_home_section name="intro|artwork|stats|clients|services|contact"]
 *
 * @param array $atts Attributes.
 * @return string
 */
function ts_shortcode_home_section( $atts ) {
	$atts = shortcode_atts( array( 'name' => '' ), $atts, 'ts_home_section' );
	$name = sanitize_key( $atts['name'] );
	if ( ! array_key_exists( $name, ts_home_section_labels() ) ) {
		return '';
	}
	ob_start();
	get_template_part( 'template-parts/home/' . $name, null, array( 'context' => 'shortcode' ) );
	return (string) ob_get_clean();
}
add_shortcode( 'ts_home_section', 'ts_shortcode_home_section' );
