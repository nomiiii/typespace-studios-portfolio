<?php
/**
 * Gallery: images in the same 2 + 1 groups as the category pages, with lightbox.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s   = $args['section'];
$ts_ids = ts_parse_ids( $ts_s['images'] );
if ( ! $ts_ids ) {
	return;
}
?>
<section class="ts-cs ts-cs-gallery" aria-label="<?php echo esc_attr( $ts_s['heading'] ? $ts_s['heading'] : __( 'Gallery', 'typespace' ) ); ?>">
	<div class="ts-container ts-grid">
		<div class="ts-cs-text__heading">
			<?php if ( $ts_s['heading'] ) : ?>
				<h2 class="ts-cs__title"><?php echo esc_html( $ts_s['heading'] ); ?></h2>
			<?php endif; ?>
		</div>
		<div class="ts-cs-text__body">
			<?php
			foreach ( array_chunk( $ts_ids, 3 ) as $ts_group ) {
				echo ts_image_group( $ts_group ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
	</div>
</section>
