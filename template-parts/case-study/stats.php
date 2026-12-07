<?php
/**
 * Results / stats (Figma: CS / Stats).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s     = $args['section'];
$ts_stats = ts_stats_html( $ts_s['items'] );
if ( ! $ts_stats && '' === trim( $ts_s['heading'] . $ts_s['body'] ) ) {
	return;
}
?>
<section class="ts-cs ts-cs-stats" id="<?php echo esc_attr( $ts_s['id'] ); ?>">
	<div class="ts-container">
		<?php if ( $ts_s['heading'] || $ts_s['body'] || $ts_s['eyebrow'] ) : ?>
			<div class="ts-grid">
				<div class="ts-cs-text__heading">
					<?php if ( $ts_s['eyebrow'] ) : ?>
						<p class="ts-eyebrow"><?php echo esc_html( $ts_s['eyebrow'] ); ?></p>
					<?php endif; ?>
					<?php if ( $ts_s['heading'] ) : ?>
						<h2 class="ts-cs__title"><?php echo esc_html( $ts_s['heading'] ); ?></h2>
					<?php endif; ?>
				</div>
				<div class="ts-cs-text__body ts-prose"><?php echo ts_richtext( $ts_s['body'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</div>
		<?php endif; ?>
		<?php echo $ts_stats; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
