<?php
/**
 * Full description: the project's editor content (block editor or Elementor).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_s  = $args['section'];
$ts_id = (int) $args['post_id'];

// Elementor-built projects: let Elementor render its own full-width layout.
if ( ts_is_elementor_page( $ts_id ) ) {
	echo '<section class="ts-cs ts-cs-content ts-page-builder" id="' . esc_attr( $ts_s['id'] ) . '">';
	the_content();
	echo '</section>';
	return;
}

if ( '' === trim( get_post_field( 'post_content', $ts_id ) ) ) {
	return;
}
?>
<section class="ts-cs ts-cs-content" id="<?php echo esc_attr( $ts_s['id'] ); ?>">
	<div class="ts-container ts-grid">
		<?php if ( $ts_s['eyebrow'] || $ts_s['heading'] ) : ?>
			<div class="ts-cs-text__heading">
				<?php if ( $ts_s['eyebrow'] ) : ?>
					<p class="ts-eyebrow"><?php echo esc_html( $ts_s['eyebrow'] ); ?></p>
				<?php endif; ?>
				<?php if ( $ts_s['heading'] ) : ?>
					<h2 class="ts-cs__title"><?php echo esc_html( $ts_s['heading'] ); ?></h2>
				<?php endif; ?>
			</div>
		<?php endif; ?>
		<div class="ts-cs-content__body ts-prose<?php echo ( $ts_s['eyebrow'] || $ts_s['heading'] ) ? '' : ' ts-cs-content__body--solo'; ?>">
			<?php the_content(); ?>
		</div>
	</div>
</section>
