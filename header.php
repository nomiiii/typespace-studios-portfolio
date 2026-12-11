<?php
/**
 * Site header + layout shell.
 *
 * Two layouts, both from the Figma file:
 * - "shell" (homepage and pages): sticky phone card on the left, 708px content column.
 * - "wide"  (category pages, work archive, projects): centred title + project blocks.
 * The glass icon rail (right) and date/time (top right) appear on every page.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_layout = ts_layout();
?>
<!doctype html>
<html <?php language_attributes(); ?> class="no-js ts-html-<?php echo esc_attr( $ts_layout ); ?>">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0F0F0F">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'ts-layout-' . $ts_layout ); ?>>
<?php wp_body_open(); ?>
<a class="ts-skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Skip to content', 'typespace' ); ?></a>
<span id="top" class="ts-anchor" aria-hidden="true"></span>

<?php
if ( ts_mod( 'ts_show_clock' ) ) {
	echo ts_clock(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
ts_rail();
ts_mobile_header();
ts_site_menu();
?>

<div class="ts-layout ts-layout--<?php echo esc_attr( $ts_layout ); ?>">
	<?php if ( 'shell' === $ts_layout ) : ?>
		<div class="ts-layout__side"><?php ts_side_card(); ?></div>
	<?php endif; ?>
	<div class="ts-layout__main">
		<main id="main" class="ts-main" tabindex="-1">
