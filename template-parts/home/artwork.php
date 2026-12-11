<?php
/**
 * Hero artwork: the spinning, floating TS coin + the glass ribbon.
 *
 * The coin is an animated WebP (96 frames, 3.84 s Y-axis spin, from the live
 * site's Scene-1-3.gif) wrapped in a CSS float loop (16px, 1.6 s each way —
 * Figma "Hero Coin" Float=Up/Down variants). Visitors with reduced motion get
 * the static coin with no float, and the ribbon appears without its wipe.
 * A coin uploaded in the Customizer (Artwork › Coin) replaces both files.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_coin_id = (int) ts_mod( 'ts_sticker_image' );
$ts_img     = TS_THEME_URI . '/assets/images/';
?>
<div class="ts-artwork" aria-hidden="true">
	<div class="ts-artwork__sticker ts-coin">
		<?php if ( $ts_coin_id && wp_get_attachment_image_url( $ts_coin_id, 'full' ) ) : ?>
			<img class="ts-coin__img" src="<?php echo esc_url( (string) wp_get_attachment_image_url( $ts_coin_id, 'full' ) ); ?>" alt="" width="240" height="243" decoding="async">
		<?php else : ?>
			<picture>
				<source media="(prefers-reduced-motion: reduce)" srcset="<?php echo esc_url( $ts_img . 'ts-coin-static.webp' ); ?>" type="image/webp">
				<source srcset="<?php echo esc_url( $ts_img . 'ts-coin.webp' ); ?>" type="image/webp">
				<img class="ts-coin__img" src="<?php echo esc_url( $ts_img . 'ts-coin-static.png' ); ?>" alt="" width="240" height="243" decoding="async">
			</picture>
		<?php endif; ?>
	</div>
	<img class="ts-artwork__ribbon" src="<?php echo esc_url( ts_theme_image_url( 'ts_ribbon_image', 'hero-ribbon.webp' ) ); ?>" alt="" width="1440" height="473" fetchpriority="high" decoding="async">
</div>
