<?php
/**
 * Our Clients (logos from Appearance › Typespace Setup).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_html = ts_clients_html();
if ( $ts_html ) {
	echo '<section class="ts-home-clients" id="clients">' . $ts_html . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
