<?php
/**
 * Testimonial (Figma: CS / Testimonial).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s = $args['section'];
if ( '' === trim( $ts_s['quote'] ) ) {
	return;
}
$ts_cite = trim( $ts_s['name'] . ( $ts_s['role'] ? ', ' . $ts_s['role'] : '' ), ', ' );
?>
<section class="ts-cs ts-cs-testimonial" id="<?php echo esc_attr( $ts_s['id'] ); ?>">
	<figure class="ts-container ts-testimonial">
		<blockquote class="ts-testimonial__quote"><p><?php echo esc_html( $ts_s['quote'] ); ?></p></blockquote>
		<?php if ( $ts_cite ) : ?>
			<figcaption class="ts-testimonial__cite"><?php echo esc_html( $ts_cite ); ?></figcaption>
		<?php endif; ?>
	</figure>
</section>
