<?php
/**
 * Homepage (Figma: "TS — Homepage").
 *
 * - Static front page built with Elementor (or using the Full width template):
 *   that page's content fills the content column, next to the phone card.
 * - Otherwise: the theme homepage from template-parts/home/*, in the order and
 *   visibility set in Customizer › Typespace Studios › Homepage layout.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

$ts_front_id = 'page' === get_option( 'show_on_front' ) ? (int) get_option( 'page_on_front' ) : 0;

get_header();

if ( $ts_front_id && ( ts_is_elementor_page( $ts_front_id ) || 'page-templates/full-width.php' === get_page_template_slug( $ts_front_id ) ) ) {
	while ( have_posts() ) {
		the_post();
		echo '<div class="ts-page-builder">';
		the_content();
		echo '</div>';
	}
} else {
	foreach ( ts_home_sections() as $ts_section ) {
		get_template_part( 'template-parts/home/' . $ts_section, null, array( 'context' => 'home' ) );
	}
}

get_footer();
