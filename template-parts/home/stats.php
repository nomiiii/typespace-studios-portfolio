<?php
/**
 * Stat boxes.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_html = ts_stats_html( (string) ts_mod( 'ts_stats' ) );
if ( $ts_html ) {
	echo '<section class="ts-home-stats" aria-label="' . esc_attr__( 'Studio in numbers', 'typespace' ) . '">' . $ts_html . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
