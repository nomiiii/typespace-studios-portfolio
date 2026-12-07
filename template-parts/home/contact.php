<?php
/**
 * Contact heading + form.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

echo '<section class="ts-home-contact" aria-label="' . esc_attr__( 'Contact', 'typespace' ) . '">' . ts_contact_block() . '</section>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
