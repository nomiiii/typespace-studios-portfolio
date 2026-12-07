<?php
/**
 * Fallback template: blog posts, search results, generic archives.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="ts-section ts-archive">
	<div class="ts-container">
		<header class="ts-page__header">
			<h1 class="ts-page__title">
				<?php
				if ( is_search() ) {
					/* translators: %s: search query. */
					printf( esc_html__( 'Results for “%s”', 'typespace' ), esc_html( get_search_query() ) );
				} elseif ( is_archive() ) {
					echo wp_kses_post( get_the_archive_title() );
				} elseif ( is_home() && ! is_front_page() ) {
					single_post_title();
				} else {
					esc_html_e( 'Journal', 'typespace' );
				}
				?>
			</h1>
		</header>

		<?php if ( have_posts() ) : ?>
			<ul class="ts-post-list" role="list">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li>
						<article <?php post_class( 'ts-post-row' ); ?>>
							<a class="ts-post-row__link" href="<?php the_permalink(); ?>">
								<span class="ts-post-row__meta"><?php echo esc_html( get_the_date() ); ?></span>
								<h2 class="ts-post-row__title"><?php the_title(); ?></h2>
								<?php echo ts_get_icon( 'arrow-up-right', array( 'size' => 20 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
							<?php if ( has_excerpt() || get_the_content() ) : ?>
								<p class="ts-post-row__excerpt"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
							<?php endif; ?>
						</article>
					</li>
				<?php endwhile; ?>
			</ul>
			<?php get_template_part( 'template-parts/pagination' ); ?>
		<?php else : ?>
			<p class="ts-empty"><?php esc_html_e( 'Nothing found.', 'typespace' ); ?></p>
			<?php get_search_form(); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
