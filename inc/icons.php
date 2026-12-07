<?php
/**
 * Icon set — 24px grid, 1.5px stroke, round caps/joins.
 * GENERATED from design-tokens/icons.json by tools/build-icons.py.
 * The same paths are the Icon/* components in Figma (00 — Design System › Iconography).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Raw SVG inner markup for every icon.
 *
 * @return array<string,string>
 */
function ts_icon_paths() {
	$icons = array(
		'arrow-up-right' => "<path d='M7 17L17 7M9 7h8v8'/>",
		'arrow-right' => "<path d='M4 12h16M14 6l6 6-6 6'/>",
		'arrow-left' => "<path d='M20 12H4M10 6l-6 6 6 6'/>",
		'arrow-up' => "<path d='M12 20V4M6 10l6-6 6 6'/>",
		'arrow-down' => "<path d='M12 4v16M6 14l6 6 6-6'/>",
		'plus' => "<path d='M12 5v14M5 12h14'/>",
		'minus' => "<path d='M5 12h14'/>",
		'close' => "<path d='M6 6l12 12M18 6L6 18'/>",
		'menu' => "<path d='M4 8h16M4 16h16'/>",
		'external' => "<path d='M14 4h6v6M20 4l-9 9M18 14v5a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V7a1 1 0 0 1 1-1h5'/>",
		'mail' => "<rect x='3' y='5' width='18' height='14' rx='2'/><path d='M3 7l9 6 9-6'/>",
		'play' => "<path d='M8 5v14l11-7z'/>",
		'filter' => "<path d='M4 6h16M7 12h10M10 18h4'/>",
		'instagram' => "<rect x='3' y='3' width='18' height='18' rx='5'/><circle cx='12' cy='12' r='4'/><path d='M17.5 6.5h.01'/>",
		'linkedin' => "<rect x='3' y='3' width='18' height='18' rx='3'/><path d='M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7'/>",
		'behance' => "<path d='M3 7h5a2.5 2.5 0 0 1 0 5H3zM3 12h5.5a2.5 2.5 0 0 1 0 5H3zM14 14h7a3.5 3.5 0 1 0-1 2.5M15 7h5'/>",
		'dribbble' => "<circle cx='12' cy='12' r='9'/><path d='M4 9.5c5 .5 10-.5 14-4M3.5 14c6-3 12-2 15.5 3.5M9 3.5c3 4 5 10 5.5 17'/>",
		'x-social' => "<path d='M4 4l16 16M20 4L4 20'/>",
		'brand' => "<path d='M12 3l8 5v8l-8 5-8-5V8z'/><path d='M12 8l4 2.5v3L12 16l-4-2.5v-3z'/>",
		'campaign' => "<path d='M4 10v4h3l7 4V6l-7 4zM18 9a4 4 0 0 1 0 6'/>",
		'digital' => "<rect x='3' y='4' width='18' height='12' rx='2'/><path d='M8 20h8M12 16v4'/>",
		'social' => "<path d='M4 5h16v11H9l-5 4z'/><path d='M8 10h8'/>",
		'film' => "<rect x='3' y='5' width='18' height='14' rx='2'/><path d='M10 9.5v5l4-2.5z'/>",
		'spaces' => "<path d='M12 3l9 5-9 5-9-5z'/><path d='M3 8v8l9 5 9-5V8M12 13v8'/>",
		'performance' => "<path d='M4 20V10M10 20V4M16 20v-7M22 20H2'/>",
		'web' => "<circle cx='12' cy='12' r='9'/><path d='M3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18'/>",
		'product' => "<rect x='6' y='2.5' width='12' height='19' rx='3'/><path d='M10 18.5h4'/>",
		'sparkle' => "<path d='M12 3v4M12 17v4M3 12h4M17 12h4M6 6l2.5 2.5M15.5 15.5L18 18M6 18l2.5-2.5M15.5 8.5L18 6'/>",
		'home' => "<path d='M3 10.5L12 3l9 7.5'/><path d='M5 9.5V20h14V9.5'/>",
		'user' => "<circle cx='12' cy='8' r='4'/><path d='M4 20c1.5-3.5 4.5-5 8-5s6.5 1.5 8 5'/>",
		'briefcase' => "<rect x='3' y='7' width='18' height='13' rx='2'/><path d='M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2M3 13h18'/>",
		'eye' => "<path d='M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z'/><circle cx='12' cy='12' r='3'/>",
		'send' => "<path d='M21 3L10 14'/><path d='M21 3l-7 18-4-7-7-4 18-7z'/>",
		'pen' => "<path d='M16.5 3.5l4 4L8 20H4v-4L16.5 3.5z'/>",
		'layers' => "<path d='M12 3l9 5-9 5-9-5 9-5z'/><path d='M3 13l9 5 9-5'/>",
		'star' => "<path d='M12 3l2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1L3.2 9.5l6.1-.9L12 3z'/>",
		'quote' => "<path d='M7 7h4v5c0 3-2 5-4 5M14 7h4v5c0 3-2 5-4 5'/>",
		'facebook' => "<path d='M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4V8z'/>",
		'link' => "<path d='M10 14a4 4 0 0 0 5.7 0l3-3a4 4 0 0 0-5.7-5.7L11.5 6.8'/><path d='M14 10a4 4 0 0 0-5.7 0l-3 3a4 4 0 0 0 5.7 5.7l1.5-1.5'/>",
	);
	/**
	 * Filter the icon set to add or replace icons.
	 *
	 * @param array $icons Icon name => SVG inner markup.
	 */
	return apply_filters( 'ts_icon_paths', $icons );
}

/**
 * Return an inline SVG icon.
 *
 * @param string $name  Icon name, e.g. 'arrow-up-right'.
 * @param array  $args  { size:int, class:string, label:string (adds role=img + aria-label; otherwise aria-hidden) }.
 * @return string
 */
function ts_get_icon( $name, $args = array() ) {
	$icons = ts_icon_paths();
	if ( ! isset( $icons[ $name ] ) ) {
		return '';
	}
	$args  = wp_parse_args( $args, array( 'size' => 24, 'class' => '', 'label' => '' ) );
	$size  = absint( $args['size'] );
	$class = trim( 'ts-icon ts-icon--' . sanitize_html_class( $name ) . ' ' . $args['class'] );
	$a11y  = $args['label'] ? 'role="img" aria-label="' . esc_attr( $args['label'] ) . '"' : 'aria-hidden="true" focusable="false"';
	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" %3$s>%4$s</svg>',
		esc_attr( $class ),
		$size,
		$a11y,
		$icons[ $name ] // Trusted, theme-defined markup.
	);
}

/**
 * Echo an icon.
 *
 * @param string $name Icon name.
 * @param array  $args Arguments, see ts_get_icon().
 */
function ts_icon( $name, $args = array() ) {
	echo ts_get_icon( $name, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in ts_get_icon().
}
