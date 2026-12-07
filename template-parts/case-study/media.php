<?php
/**
 * Image module: full, two-up or edge-to-edge (Figma: CS / Media).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s   = $args['section'];
$ts_ids = ts_parse_ids( $ts_s['images'] );
if ( ! $ts_ids ) {
	return;
}
$ts_layout = $ts_s['layout'];
if ( 'two-up' === $ts_layout ) {
	$ts_ids  = array_slice( $ts_ids, 0, 2 );
	$ts_size = 'ts-4x5';
	$ts_szs  = '(max-width: 767px) 100vw, 630px';
} else {
	$ts_ids  = array_slice( $ts_ids, 0, 1 );
	$ts_size = 'wide' === $ts_layout ? 'ts-wide' : 'ts-16x9';
	$ts_szs  = 'wide' === $ts_layout ? '100vw' : '(max-width: 1439px) 92vw, 1280px';
}
?>
<section class="ts-cs ts-cs-media ts-cs-media--<?php echo esc_attr( $ts_layout ); ?>" id="<?php echo esc_attr( $ts_s['id'] ); ?>">
	<figure class="<?php echo 'wide' === $ts_layout ? '' : 'ts-container'; ?>">
		<div class="ts-cs-media__grid" data-ts-lightbox-group>
			<?php foreach ( $ts_ids as $ts_img ) : ?>
				<a class="ts-media-frame" href="<?php echo esc_url( wp_get_attachment_image_url( $ts_img, 'full' ) ); ?>" data-ts-lightbox>
					<?php echo ts_image( $ts_img, $ts_size, array( 'sizes' => $ts_szs ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endforeach; ?>
		</div>
		<?php if ( $ts_s['caption'] ) : ?>
			<figcaption class="ts-caption<?php echo 'wide' === $ts_layout ? ' ts-container' : ''; ?>"><?php echo esc_html( $ts_s['caption'] ); ?></figcaption>
		<?php endif; ?>
	</figure>
</section>
