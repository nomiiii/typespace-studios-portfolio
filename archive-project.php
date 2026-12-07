<?php
/**
 * All projects (/work/): same project blocks as the category pages.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

get_header();
global $wp_query;

ts_page_heading(
	__( 'All Portfolio items', 'typespace' ),
	array(
		array( __( 'Home', 'typespace' ), home_url( '/' ) ),
		array( __( 'All Portfolio items', 'typespace' ), null ),
	)
);

$ts_terms = ts_get_categories( array( 'hide_empty' => true ) );
if ( $ts_terms ) :
	?>
	<nav class="ts-term-nav" aria-label="<?php esc_attr_e( 'Categories', 'typespace' ); ?>">
		<ul role="list">
			<?php foreach ( $ts_terms as $ts_t ) : ?>
				<li><a href="<?php echo esc_url( get_term_link( $ts_t ) ); ?>"><?php echo esc_html( $ts_t->name ); ?></a></li>
			<?php endforeach; ?>
		</ul>
	</nav>
<?php endif; ?>
<div class="ts-showcases">
	<?php
	if ( have_posts() ) {
		foreach ( $wp_query->posts as $ts_i => $ts_project ) {
			echo ts_project_showcase( $ts_project, array( 'eager' => 0 === $ts_i ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		get_template_part( 'template-parts/pagination' );
	} else {
		echo '<p class="ts-empty">' . esc_html__( 'No projects yet.', 'typespace' ) . '</p>';
	}
	?>
</div>
<?php
get_footer();
