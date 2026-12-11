<?php
/**
 * Projects post type and Project Categories taxonomy.
 *
 * URLs: /work/ (archive), /work/<project>/ (case study), /work/category/<term>/.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the `project` post type and `project_category` taxonomy.
 */
function ts_register_post_types() {
	$base = ts_projects_base();

	// Taxonomy first so /work/category/<term>/ wins over the project rules under /work/.
	register_taxonomy(
		'project_category',
		array( 'project' ),
		array(
			'labels'            => array(
				'name'          => _x( 'Project Categories', 'taxonomy general name', 'typespace' ),
				'singular_name' => _x( 'Project Category', 'taxonomy singular name', 'typespace' ),
				'menu_name'     => __( 'Categories', 'typespace' ),
				'all_items'     => __( 'All Categories', 'typespace' ),
				'edit_item'     => __( 'Edit Category', 'typespace' ),
				'view_item'     => __( 'View Category', 'typespace' ),
				'update_item'   => __( 'Update Category', 'typespace' ),
				'add_new_item'  => __( 'Add New Category', 'typespace' ),
				'new_item_name' => __( 'New Category Name', 'typespace' ),
				'search_items'  => __( 'Search Categories', 'typespace' ),
				'not_found'     => __( 'No categories found.', 'typespace' ),
				'back_to_items' => __( '← Back to categories', 'typespace' ),
			),
			'public'            => true,
			'hierarchical'      => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'rewrite'           => array(
				'slug'       => $base . '/category',
				'with_front' => false,
			),
		)
	);

	register_post_type(
		'project',
		array(
			'labels'             => array(
				'name'                  => _x( 'Projects', 'post type general name', 'typespace' ),
				'singular_name'         => _x( 'Project', 'post type singular name', 'typespace' ),
				'menu_name'             => _x( 'Projects', 'admin menu', 'typespace' ),
				'add_new'               => __( 'Add New', 'typespace' ),
				'add_new_item'          => __( 'Add New Project', 'typespace' ),
				'edit_item'             => __( 'Edit Project', 'typespace' ),
				'new_item'              => __( 'New Project', 'typespace' ),
				'view_item'             => __( 'View Project', 'typespace' ),
				'view_items'            => __( 'View Projects', 'typespace' ),
				'search_items'          => __( 'Search Projects', 'typespace' ),
				'not_found'             => __( 'No projects found.', 'typespace' ),
				'not_found_in_trash'    => __( 'No projects found in Trash.', 'typespace' ),
				'all_items'             => __( 'All Projects', 'typespace' ),
				'archives'              => __( 'Project Archive', 'typespace' ),
				'featured_image'        => __( 'Featured image (case-study hero)', 'typespace' ),
				'set_featured_image'    => __( 'Set featured image', 'typespace' ),
				'remove_featured_image' => __( 'Remove featured image', 'typespace' ),
				'use_featured_image'    => __( 'Use as featured image', 'typespace' ),
				'item_published'        => __( 'Project published.', 'typespace' ),
				'item_updated'          => __( 'Project updated.', 'typespace' ),
			),
			'description'        => __( 'Portfolio projects and case studies.', 'typespace' ),
			'public'             => true,
			'show_in_rest'       => true,
			'menu_icon'          => 'dashicons-portfolio',
			'menu_position'      => 5,
			'has_archive'        => $base,
			'rewrite'            => array(
				'slug'       => $base,
				'with_front' => false,
			),
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions', 'custom-fields' ),
			'taxonomies'         => array( 'project_category' ),
		)
	);

}
add_action( 'init', 'ts_register_post_types' );

/**
 * URL base for projects. Filterable so an agency can use /projects/ or /portfolio/.
 *
 * @return string
 */
function ts_projects_base() {
	return sanitize_title( apply_filters( 'ts_projects_base', 'work' ) );
}

/**
 * Default categories, as they appear in the Figma homepage accordion and
 * category pages. Only used to seed terms the first time; all editable later.
 *
 * Keys: name, title (category page heading), icon, desc, tags (pills),
 * services (pink-dot list), accordion (1 = listed in the homepage accordion).
 *
 * @return array[]
 */
function ts_default_terms() {
	return array(
		'brand'          => array(
			'name'      => __( 'Brand', 'typespace' ),
			'title'     => __( 'Brand', 'typespace' ),
			'icon'      => 'brand',
			'desc'      => __( 'Strategy, identity and guidelines that hold together at every touchpoint.', 'typespace' ),
			'tags'      => "Visual Design\nInteraction Design\nResponsive Layouts",
			'services'  => "Brand Strategy\nIdentity\nRebranding\nGuidelines\nPackaging",
			'accordion' => 1,
		),
		'campaigns'      => array(
			'name'      => __( 'Campaigns', 'typespace' ),
			'title'     => __( 'Campaigns', 'typespace' ),
			'icon'      => 'campaign',
			'desc'      => __( 'Integrated campaigns from big idea to activation day.', 'typespace' ),
			'tags'      => "Concept\nActivation\nEvent Design",
			'services'  => "Campaign Concept\nActivations\nEvents\nPrint\nOOH",
			'accordion' => 1,
		),
		'digital'        => array(
			'name'      => __( 'Digital', 'typespace' ),
			'title'     => __( 'Digital', 'typespace' ),
			'icon'      => 'digital',
			'desc'      => __( 'Launch assets and digital experiences that convert.', 'typespace' ),
			'tags'      => "Websites\nLanding Pages\nDigital Launches",
			'services'  => "Digital Launches\nEmail\nDisplay\nLanding Pages\nMotion Assets",
			'accordion' => 1,
		),
		'social'         => array(
			'name'      => __( 'Social', 'typespace' ),
			'title'     => __( 'Social Media', 'typespace' ),
			'icon'      => 'social',
			'desc'      => __( 'Always-on content systems with a recognisable voice.', 'typespace' ),
			'tags'      => "Content Systems\nTemplates\nReels",
			'services'  => "Content Strategy\nTemplates\nCampaign Posts\nReels\nCommunity",
			'accordion' => 1,
		),
		'film-motion'    => array(
			'name'      => __( 'Film & Motion', 'typespace' ),
			'title'     => __( 'Film & Motion', 'typespace' ),
			'icon'      => 'film',
			'desc'      => __( 'Brand films, product video and motion design.', 'typespace' ),
			'tags'      => "Brand Films\nMotion Design\nProduct Video",
			'services'  => "Direction\nProduction\nEditing\nMotion Graphics\nStills",
			'accordion' => 1,
		),
		'spaces'         => array(
			'name'      => __( 'Spaces', 'typespace' ),
			'title'     => __( 'Spaces', 'typespace' ),
			'icon'      => 'spaces',
			'desc'      => __( 'Environments people walk into — retail, events, offices.', 'typespace' ),
			'tags'      => "Retail\nExhibitions\nWayfinding",
			'services'  => "Signage\nExhibition\nRetail\nWayfinding\nFit-out Visuals",
			'accordion' => 1,
		),
		'performance'    => array(
			'name'      => __( 'Performance', 'typespace' ),
			'title'     => __( 'Performances', 'typespace' ),
			'icon'      => 'performance',
			'desc'      => __( 'Paid media creative built to test, learn and scale.', 'typespace' ),
			'tags'      => "Paid Social\nAd Creative\nTesting",
			'services'  => "Campaign Strategy\nAd Creative\nA/B Testing\nAnalytics\nReporting",
			'accordion' => 1,
		),
		'the-type-lab'   => array(
			'name'      => __( 'The Type Lab', 'typespace' ),
			'title'     => __( 'The Type Lab', 'typespace' ),
			'icon'      => 'sparkle',
			'desc'      => __( 'Type experiments, custom lettering and studio side projects.', 'typespace' ),
			'tags'      => '',
			'services'  => '',
			'accordion' => 1,
		),
		'web-design'     => array(
			'name'      => __( 'Web Design', 'typespace' ),
			'title'     => __( 'Web Design', 'typespace' ),
			'icon'      => 'web',
			'desc'      => '',
			'tags'      => '',
			'services'  => "UX\nUI\nWordPress\nResponsive",
			'accordion' => 0,
		),
		'product-design' => array(
			'name'      => __( 'Product Design', 'typespace' ),
			'title'     => __( 'Product Design', 'typespace' ),
			'icon'      => 'product',
			'desc'      => '',
			'tags'      => '',
			'services'  => "Research\nPrototyping\nInterface Design",
			'accordion' => 0,
		),
		'other'          => array(
			'name'      => __( 'Other', 'typespace' ),
			'title'     => __( 'Other', 'typespace' ),
			'icon'      => 'sparkle',
			'desc'      => '',
			'tags'      => '',
			'services'  => '',
			'accordion' => 0,
		),
	);
}

/**
 * Create the default categories if they are missing. Never overwrites existing terms.
 */
function ts_ensure_default_terms() {
	if ( ! taxonomy_exists( 'project_category' ) ) {
		return;
	}
	$order = 0;
	foreach ( ts_default_terms() as $slug => $term ) {
		++$order;
		if ( term_exists( $slug, 'project_category' ) ) {
			continue;
		}
		$result = wp_insert_term(
			$term['name'],
			'project_category',
			array(
				'slug'        => $slug,
				'description' => $term['desc'],
			)
		);
		if ( is_wp_error( $result ) ) {
			continue;
		}
		$term_id = (int) $result['term_id'];
		update_term_meta( $term_id, 'ts_page_title', $term['title'] );
		update_term_meta( $term_id, 'ts_icon', $term['icon'] );
		update_term_meta( $term_id, 'ts_tags', $term['tags'] );
		update_term_meta( $term_id, 'ts_services', $term['services'] );
		update_term_meta( $term_id, 'ts_show_in_services', $term['accordion'] ? '1' : '0' );
		update_term_meta( $term_id, 'ts_order', $order );
	}
}

/**
 * Seed terms once on the first admin load after install (covers installs that
 * activate the theme before WordPress has run `after_switch_theme` with the CPT registered).
 */
function ts_maybe_seed_terms() {
	if ( get_option( 'ts_terms_seeded' ) ) {
		return;
	}
	ts_ensure_default_terms();
	update_option( 'ts_terms_seeded', TS_THEME_VERSION );
	flush_rewrite_rules( false );
}
add_action( 'admin_init', 'ts_maybe_seed_terms' );

/**
 * Archive & taxonomy queries: honour the manual order field, then newest first.
 *
 * @param WP_Query $query Query.
 */
function ts_project_query_order( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( 'project' ) || $query->is_tax( 'project_category' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
		$query->set( 'posts_per_page', (int) get_theme_mod( 'ts_projects_per_page', 24 ) );
	}
}
add_action( 'pre_get_posts', 'ts_project_query_order' );

/**
 * Admin list: order, featured and thumbnail columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function ts_project_columns( $columns ) {
	$new = array();
	foreach ( $columns as $key => $label ) {
		if ( 'title' === $key ) {
			$new['ts_thumb'] = '<span class="screen-reader-text">' . esc_html__( 'Image', 'typespace' ) . '</span>';
		}
		$new[ $key ] = $label;
		if ( 'title' === $key ) {
			$new['ts_client']   = __( 'Client', 'typespace' );
			$new['ts_year']     = __( 'Year', 'typespace' );
			$new['ts_featured'] = __( 'Featured', 'typespace' );
			$new['menu_order']  = __( 'Order', 'typespace' );
		}
	}
	return $new;
}
add_filter( 'manage_project_posts_columns', 'ts_project_columns' );

/**
 * Admin list column output.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function ts_project_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'ts_thumb':
			$thumb = ts_project_thumbnail_id( $post_id );
			if ( $thumb ) {
				echo wp_get_attachment_image( $thumb, array( 60, 45 ), false, array( 'style' => 'width:60px;height:45px;object-fit:cover;border-radius:4px' ) );
			}
			break;
		case 'ts_client':
			echo esc_html( ts_project_meta( $post_id, 'client' ) );
			break;
		case 'ts_year':
			echo esc_html( ts_project_meta( $post_id, 'year' ) );
			break;
		case 'ts_featured':
			echo ts_project_meta( $post_id, 'featured' ) ? '<span class="dashicons dashicons-star-filled" aria-label="' . esc_attr__( 'Featured', 'typespace' ) . '"></span>' : '—';
			break;
		case 'menu_order':
			echo (int) get_post_field( 'menu_order', $post_id );
			break;
	}
}
add_action( 'manage_project_posts_custom_column', 'ts_project_column_content', 10, 2 );

/**
 * Sortable order column.
 *
 * @param array $columns Sortable columns.
 * @return array
 */
function ts_project_sortable_columns( $columns ) {
	$columns['menu_order'] = 'menu_order';
	return $columns;
}
add_filter( 'manage_edit-project_sortable_columns', 'ts_project_sortable_columns' );

/**
 * Default admin ordering for the project list: manual order, then date.
 *
 * @param WP_Query $query Query.
 */
function ts_admin_project_order( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() || 'project' !== $query->get( 'post_type' ) ) {
		return;
	}
	if ( ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', array( 'menu_order' => 'ASC', 'date' => 'DESC' ) );
	}
}
add_action( 'pre_get_posts', 'ts_admin_project_order' );
