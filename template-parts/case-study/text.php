<?php
/**
 * Text block (Figma: CS / Text Block).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s = $args['section'];
if ( '' === trim( $ts_s['heading'] . $ts_s['body'] . $ts_s['bullets'] ) ) {
	return;
}
$ts_bullets = ts_lines( $ts_s['bullets'] );
?>
<section class="ts-cs ts-cs-text" id="<?php echo esc_attr( $ts_s['id'] ); ?>">
	<div class="ts-container ts-grid">
		<div class="ts-cs-text__heading">
			<?php if ( $ts_s['eyebrow'] ) : ?>
				<p class="ts-eyebrow"><?php echo esc_html( $ts_s['eyebrow'] ); ?></p>
			<?php endif; ?>
			<?php if ( $ts_s['heading'] ) : ?>
				<h2 class="ts-cs__title"><?php echo esc_html( $ts_s['heading'] ); ?></h2>
			<?php endif; ?>
		</div>
		<div class="ts-cs-text__body ts-prose">
			<?php echo ts_richtext( $ts_s['body'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php if ( $ts_bullets ) : ?>
				<ul class="ts-bullets">
					<?php foreach ( $ts_bullets as $ts_bullet ) : ?>
						<li><?php echo esc_html( $ts_bullet ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>
</section>
