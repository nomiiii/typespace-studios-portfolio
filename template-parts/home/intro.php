<?php
/**
 * Studio name + hero heading.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="ts-intro" aria-label="<?php esc_attr_e( 'Introduction', 'typespace' ); ?>">
	<?php ts_brand_block(); ?>
	<h1 class="ts-hero"><?php echo ts_hero_heading_html( (string) ts_mod( 'ts_hero_heading' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
</section>
