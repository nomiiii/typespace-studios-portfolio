<?php
/**
 * Category page (Figma: "TS — Campaigns", "TS — Brand", …): centred title and
 * breadcrumb, then one block per project — details left, images and story right.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

get_header();
global $wp_query;
$ts_term  = get_queried_object();
$ts_title = (string) get_term_meta( $ts_term->term_id, 'ts_page_title', true );
$ts_title = $ts_title ? $ts_title : $ts_term->name;

ts_page_heading(
	$ts_title,
	array(
		array( __( 'Home', 'typespace' ), home_url( '/' ) ),
		array( __( 'All Portfolio items', 'typespace' ), get_post_type_archive_link( 'project' ) ),
		array( $ts_term->name, null ),
	)
);
?>
<p class="ts-backlink"><a class="ts-backlink__btn" href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><span aria-hidden="true">&larr;</span> <?php esc_html_e( 'Back to categories', 'typespace' ); ?></a></p>
<div class="ts-showcases">
	<?php if ( $ts_term->description ) : ?>
		<div class="ts-showcases__intro"><?php echo wp_kses_post( wpautop( $ts_term->description ) ); ?></div>
	<?php endif; ?>
	<?php
	if ( have_posts() ) {
		foreach ( $wp_query->posts as $ts_i => $ts_project ) {
			if ( in_array( $ts_term->slug, ts_wide_layout_categories(), true ) ) {
				echo ts_project_showcase_wide( $ts_project, array( 'eager' => 0 === $ts_i ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			} else {
				echo ts_project_showcase( $ts_project, array( 'eager' => 0 === $ts_i ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
		}
		get_template_part( 'template-parts/pagination' );
	} else {
		echo '<p class="ts-empty">' . esc_html__( 'No projects in this category yet.', 'typespace' ) . '</p>';
	}
	?>
</div>
<?php
get_footer();
