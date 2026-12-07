<?php
/**
 * Archive pagination.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_links = paginate_links(
	array(
		'type'      => 'list',
		'prev_text' => __( 'Previous', 'typespace' ),
		'next_text' => __( 'Next', 'typespace' ),
	)
);
if ( $ts_links ) {
	echo '<nav class="ts-pagination" aria-label="' . esc_attr__( 'Pagination', 'typespace' ) . '">' . wp_kses_post( $ts_links ) . '</nav>';
}
