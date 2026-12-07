<?php
/**
 * 404.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

get_header();
ts_page_heading(
	__( 'Page not found', 'typespace' ),
	array(
		array( __( 'Home', 'typespace' ), home_url( '/' ) ),
		array( '404', null ),
	)
);
?>
<div class="ts-404">
	<p><?php esc_html_e( 'The link may be old or mistyped. The work is still here.', 'typespace' ); ?></p>
	<p class="ts-404__links">
		<a class="ts-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'typespace' ); ?></a>
		<a class="ts-button ts-button--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'project' ) ); ?>"><?php esc_html_e( 'All Portfolio items', 'typespace' ); ?></a>
	</p>
</div>
<?php
get_footer();
