<?php
/**
 * Template Name: Full width (no title, no container)
 * Template Post Type: page, project
 *
 * For pages laid out with Elementor or full-width blocks. Theme header and
 * footer stay; the content area spans the full window.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	echo '<div class="ts-page-builder">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
