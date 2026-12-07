<?php
/**
 * Sticker + glass ribbon artwork.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="ts-artwork" aria-hidden="true">
	<img class="ts-artwork__sticker" src="<?php echo esc_url( ts_theme_image_url( 'ts_sticker_image', 'sticker.png' ) ); ?>" alt="" width="279" height="247" decoding="async">
	<img class="ts-artwork__ribbon" src="<?php echo esc_url( ts_theme_image_url( 'ts_ribbon_image', 'hero-ribbon.webp' ) ); ?>" alt="" width="1440" height="473" fetchpriority="high" decoding="async">
</div>
