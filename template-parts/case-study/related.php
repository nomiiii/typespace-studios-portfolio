<?php
/**
 * Related projects (Figma: CS / Related).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s       = $args['section'];
$ts_related = ts_related_projects( (int) $args['post_id'], max( 1, (int) $ts_s['count'] ) );
if ( ! $ts_related ) {
	return;
}
?>
<section class="ts-cs ts-cs-related" id="<?php echo esc_attr( $ts_s['id'] ); ?>" aria-labelledby="<?php echo esc_attr( $ts_s['id'] ); ?>-title">
	<div class="ts-container">
		<h2 class="ts-cs-gallery__title" id="<?php echo esc_attr( $ts_s['id'] ); ?>-title"><?php echo esc_html( $ts_s['heading'] ? $ts_s['heading'] : __( 'Related projects', 'typespace' ) ); ?></h2>
		<?php echo ts_project_grid( $ts_related ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
