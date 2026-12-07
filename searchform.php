<?php
/**
 * Search form.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;
$ts_uid = wp_unique_id( 'ts-search-' );
?>
<form role="search" method="get" class="ts-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $ts_uid ); ?>" class="screen-reader-text"><?php esc_html_e( 'Search for:', 'typespace' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $ts_uid ); ?>" class="ts-search__input" placeholder="<?php esc_attr_e( 'Search…', 'typespace' ); ?>" value="<?php echo get_search_query(); ?>" name="s">
	<button type="submit" class="ts-button ts-button--secondary"><span><?php esc_html_e( 'Search', 'typespace' ); ?></span></button>
</form>
