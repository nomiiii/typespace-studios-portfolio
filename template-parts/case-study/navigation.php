<?php
/**
 * Previous / next project (Figma: Project Navigation).
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_adj = ts_adjacent_projects( (int) $args['post_id'] );
if ( ! $ts_adj['prev'] && ! $ts_adj['next'] ) {
	return;
}
?>
<nav class="ts-cs ts-project-nav" aria-label="<?php esc_attr_e( 'More projects', 'typespace' ); ?>">
	<div class="ts-container ts-project-nav__inner">
		<?php if ( $ts_adj['prev'] ) : ?>
			<a class="ts-project-nav__link ts-project-nav__link--prev" href="<?php echo esc_url( get_permalink( $ts_adj['prev'] ) ); ?>" rel="prev">
				<span class="ts-project-nav__label"><?php echo ts_get_icon( 'arrow-left', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Previous project', 'typespace' ); ?></span>
				<span class="ts-project-nav__title"><?php echo esc_html( get_the_title( $ts_adj['prev'] ) ); ?></span>
			</a>
		<?php endif; ?>
		<?php if ( $ts_adj['next'] && ( ! $ts_adj['prev'] || $ts_adj['next']->ID !== $ts_adj['prev']->ID ) ) : ?>
			<a class="ts-project-nav__link ts-project-nav__link--next" href="<?php echo esc_url( get_permalink( $ts_adj['next'] ) ); ?>" rel="next">
				<span class="ts-project-nav__label"><?php esc_html_e( 'Next project', 'typespace' ); ?><?php echo ts_get_icon( 'arrow-right', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="ts-project-nav__title"><?php echo esc_html( get_the_title( $ts_adj['next'] ) ); ?></span>
			</a>
		<?php endif; ?>
	</div>
</nav>
