<?php
/**
 * Video module: YouTube / Vimeo (oEmbed) or a self-hosted file.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s   = $args['section'];
$ts_url = $ts_s['url'];
if ( ! $ts_url ) {
	return;
}
$ts_is_file = (bool) preg_match( '/\.(mp4|webm|mov)(\?.*)?$/i', $ts_url );
$ts_embed   = $ts_is_file ? '' : wp_oembed_get( $ts_url );
if ( ! $ts_is_file && ! $ts_embed ) {
	return;
}
?>
<section class="ts-cs ts-cs-video" id="<?php echo esc_attr( $ts_s['id'] ); ?>">
	<figure class="ts-container">
		<div class="ts-video ts-media-frame">
			<?php
			if ( $ts_is_file ) {
				$ts_poster = $ts_s['poster'] ? wp_get_attachment_image_url( (int) $ts_s['poster'], 'ts-16x9' ) : '';
				printf(
					'<video controls playsinline preload="none"%1$s><source src="%2$s"></video>',
					$ts_poster ? ' poster="' . esc_url( $ts_poster ) . '"' : '',
					esc_url( $ts_url )
				);
			} else {
				echo $ts_embed; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- oEmbed HTML from a WordPress-whitelisted provider.
			}
			?>
		</div>
		<?php if ( $ts_s['caption'] ) : ?>
			<figcaption class="ts-caption"><?php echo esc_html( $ts_s['caption'] ); ?></figcaption>
		<?php endif; ?>
	</figure>
</section>
