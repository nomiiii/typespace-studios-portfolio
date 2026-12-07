<?php
/**
 * Default page. Elementor-built pages render full-width without the theme container.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	if ( ts_is_elementor_page() ) :
		echo '<div class="ts-page-builder">';
		the_content();
		echo '</div>';
		continue;
	endif;
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'ts-page' ); ?>>
		<header class="ts-page__header ts-container">
			<?php the_title( '<h1 class="ts-page__title">', '</h1>' ); ?>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="ts-container ts-page__media ts-media-frame"><?php echo ts_image( get_post_thumbnail_id(), 'ts-wide', array( 'loading' => 'eager' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></figure>
		<?php endif; ?>
		<div class="ts-container">
			<div class="ts-prose ts-entry">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			echo '<div class="ts-container"><div class="ts-entry">';
			comments_template();
			echo '</div></div>';
		}
		?>
	</article>
	<?php
endwhile;

get_footer();
