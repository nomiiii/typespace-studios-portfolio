<?php
/**
 * Contact form section (same as the homepage).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s = $args['section'];
echo '<section class="ts-cs ts-cs-contact">' . ts_contact_block( $ts_s['heading'] ) . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
