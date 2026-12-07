<?php
/**
 * Services accordion (one row per project category).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_html = ts_services_accordion();
if ( $ts_html ) {
	echo '<section class="ts-home-services" id="services" aria-label="' . esc_attr( ts_mod( 'ts_services_label' ) ? ts_mod( 'ts_services_label' ) : __( 'Services', 'typespace' ) ) . '">' . $ts_html . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
