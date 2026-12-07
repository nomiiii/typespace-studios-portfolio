<?php
/**
 * Project page (Figma "Project Detail Page" breadcrumb: Home / All Portfolio items / … / Project name).
 *
 * Top: the project block exactly as on the category pages.
 * Below: the modular sections from the "Case-study sections" box
 * (add / remove / reorder / show / hide), each rendered by
 * template-parts/case-study/<type>.php.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$ts_id    = get_the_ID();
	$ts_terms = ts_project_terms( $ts_id );
	$ts_crumb = array(
		array( __( 'Home', 'typespace' ), home_url( '/' ) ),
		array( __( 'All Portfolio items', 'typespace' ), get_post_type_archive_link( 'project' ) ),
	);
	$ts_head  = __( 'Project', 'typespace' );
	if ( $ts_terms ) {
		$ts_crumb[] = array( $ts_terms[0]->name, get_term_link( $ts_terms[0] ) );
		$ts_page    = (string) get_term_meta( $ts_terms[0]->term_id, 'ts_page_title', true );
		$ts_head    = $ts_page ? $ts_page : $ts_terms[0]->name;
	}
	$ts_crumb[] = array( get_the_title(), null );

	ts_page_heading( $ts_head, $ts_crumb, 'p' );
	?>
	<div class="ts-showcases ts-showcases--single">
		<?php echo ts_project_showcase( get_post(), array( 'level' => 'h1', 'eager' => true, 'link_title' => false ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
	<div class="ts-sections">
		<?php
		foreach ( ts_project_sections( $ts_id ) as $ts_index => $ts_section ) {
			get_template_part(
				'template-parts/case-study/' . $ts_section['type'],
				null,
				array(
					'post_id' => $ts_id,
					'section' => $ts_section,
					'index'   => $ts_index,
				)
			);
		}
		?>
	</div>
	<?php
endwhile;

get_footer();
