<?php
/**
 * Appearance › Typespace Setup: setup checklist, sample-content importer,
 * Elementor token sync and Elementor template downloads.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the admin page.
 */
function ts_setup_menu() {
	add_theme_page(
		__( 'Typespace Setup', 'typespace' ),
		__( 'Typespace Setup', 'typespace' ),
		'edit_theme_options',
		'ts-setup',
		'ts_render_setup_page'
	);
}
add_action( 'admin_menu', 'ts_setup_menu' );

/**
 * One-time notice after activation pointing to the setup page.
 */
function ts_setup_notice() {
	$screen = get_current_screen();
	if ( ! current_user_can( 'edit_theme_options' ) || get_option( 'ts_setup_notice_dismissed' ) || ( $screen && 'appearance_page_ts-setup' === $screen->id ) ) {
		return;
	}
	printf(
		'<div class="notice notice-info"><p>%1$s <a href="%2$s">%3$s</a></p></div>',
		esc_html__( 'Typespace Studios Portfolio is active.', 'typespace' ),
		esc_url( admin_url( 'themes.php?page=ts-setup' ) ),
		esc_html__( 'Open the setup page to import sample projects and set up the menu.', 'typespace' )
	);
}
add_action( 'admin_notices', 'ts_setup_notice' );

/**
 * Handle setup actions (POST + nonce).
 */
function ts_handle_setup_actions() {
	if ( ! isset( $_POST['ts_setup_action'] ) || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	check_admin_referer( 'ts_setup', 'ts_setup_nonce' );
	$action = sanitize_key( wp_unslash( $_POST['ts_setup_action'] ) );
	update_option( 'ts_setup_notice_dismissed', 1 );
	$result = '';
	switch ( $action ) {
		case 'import':
			$count  = ts_import_sample_content();
			$result = is_wp_error( $count ) ? 'error:' . $count->get_error_message() : 'imported:' . $count;
			break;
		case 'remove':
			$result = 'removed:' . ts_remove_sample_content();
			break;
		case 'menu':
			$result = ts_create_primary_menu() ? 'menu' : 'error:' . __( 'The menu could not be created.', 'typespace' );
			break;
		case 'clients':
			$ids = isset( $_POST['ts_client_logos'] ) ? ts_parse_ids( sanitize_text_field( wp_unslash( $_POST['ts_client_logos'] ) ) ) : array();
			update_option( 'ts_client_logos', implode( ',', $ids ), false );
			$result = 'clients';
			break;
		case 'elementor':
			$sync   = ts_elementor_sync_kit();
			$result = is_wp_error( $sync ) ? 'error:' . $sync->get_error_message() : 'elementor';
			break;
	}
	set_transient( 'ts_setup_result_' . get_current_user_id(), $result, 60 );
	wp_safe_redirect( admin_url( 'themes.php?page=ts-setup' ) );
	exit;
}
add_action( 'admin_init', 'ts_handle_setup_actions' );

/**
 * Import one bundled image into the media library (once).
 *
 * @param string $filename File in sample-content/images.
 * @return int Attachment ID or 0.
 */
function ts_import_sample_image( $filename ) {
	$filename = sanitize_file_name( $filename );
	$map      = get_option( 'ts_sample_images', array() );
	if ( isset( $map[ $filename ] ) && get_post( $map[ $filename ] ) ) {
		return (int) $map[ $filename ];
	}
	$path = TS_THEME_DIR . '/sample-content/images/' . $filename;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( $filename, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type          = wp_check_filetype( $upload['file'] );
	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => ucwords( str_replace( array( '-', '.jpg', '.png', '.webp' ), array( ' ', '', '', '' ), $filename ) ),
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( is_wp_error( $attachment_id ) || ! $attachment_id ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
	update_post_meta( $attachment_id, '_ts_demo', 1 );
	update_post_meta( $attachment_id, '_wp_attachment_image_alt', get_the_title( $attachment_id ) );
	$map[ $filename ] = $attachment_id;
	update_option( 'ts_sample_images', $map, false );
	return (int) $attachment_id;
}

/**
 * Import sample projects. Skips projects whose slug already exists.
 *
 * @return int|WP_Error Number of projects created.
 */
function ts_import_sample_content() {
	$file = TS_THEME_DIR . '/sample-content/projects.json';
	if ( ! file_exists( $file ) ) {
		return new WP_Error( 'ts_missing', __( 'sample-content/projects.json is missing.', 'typespace' ) );
	}
	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( empty( $data['projects'] ) ) {
		return new WP_Error( 'ts_invalid', __( 'Sample content file is invalid.', 'typespace' ) );
	}
	ts_ensure_default_terms();
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}

	$created = 0;
	foreach ( $data['projects'] as $project ) {
		if ( get_page_by_path( $project['slug'], OBJECT, 'project' ) ) {
			continue;
		}
		$post_id = wp_insert_post(
			array(
				'post_type'    => 'project',
				'post_status'  => 'publish',
				'post_title'   => $project['title'],
				'post_name'    => $project['slug'],
				'post_content' => isset( $project['content'] ) ? $project['content'] : '',
				'menu_order'   => isset( $project['order'] ) ? (int) $project['order'] : 0,
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			continue;
		}
		++$created;
		update_post_meta( $post_id, '_ts_demo', 1 );

		foreach ( array( 'client', 'year', 'author', 'services', 'short_description', 'story_heading', 'story_text' ) as $key ) {
			if ( ! empty( $project[ $key ] ) ) {
				update_post_meta( $post_id, '_ts_' . $key, wp_slash( $project[ $key ] ) );
			}
		}
		if ( ! empty( $project['featured'] ) ) {
			update_post_meta( $post_id, '_ts_featured', '1' );
		}
		if ( ! empty( $project['categories'] ) ) {
			wp_set_object_terms( $post_id, $project['categories'], 'project_category' );
		}
		if ( ! empty( $project['images'] ) ) {
			$ids = array_values( array_filter( array_map( 'ts_import_sample_image', $project['images'] ) ) );
			update_post_meta( $post_id, '_ts_gallery', implode( ',', $ids ) );
			if ( $ids ) {
				set_post_thumbnail( $post_id, $ids[ min( 2, count( $ids ) - 1 ) ] );
			}
		}
	}

	// Accordion images for categories (only where none are set yet).
	if ( ! empty( $data['categories'] ) ) {
		foreach ( $data['categories'] as $slug => $cat ) {
			$term = get_term_by( 'slug', $slug, 'project_category' );
			$current = $term ? array_filter( ts_parse_ids( get_term_meta( $term->term_id, 'ts_images', true ) ), 'wp_attachment_is_image' ) : array();
			if ( ! $term || $current || empty( $cat['images'] ) ) {
				continue;
			}
			$ids = array_filter( array_map( 'ts_import_sample_image', $cat['images'] ) );
			update_term_meta( $term->term_id, 'ts_images', implode( ',', $ids ) );
		}
	}

	if ( ! has_nav_menu( 'primary' ) ) {
		ts_create_primary_menu();
	}
	flush_rewrite_rules( false );
	return $created;
}

/**
 * Delete sample projects and their images.
 *
 * @return int Number of items removed.
 */
function ts_remove_sample_content() {
	$items = get_posts(
		array(
			'post_type'      => array( 'project', 'attachment' ),
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'meta_key'       => '_ts_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'fields'         => 'ids',
		)
	);
	foreach ( $items as $id ) {
		if ( 'attachment' === get_post_type( $id ) ) {
			wp_delete_attachment( $id, true );
		} else {
			wp_delete_post( $id, true );
		}
	}
	delete_option( 'ts_sample_images' );

	// Drop deleted sample images from the category accordion images.
	$terms = get_terms(
		array(
			'taxonomy'   => 'project_category',
			'hide_empty' => false,
		)
	);
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$ids  = ts_parse_ids( get_term_meta( $term->term_id, 'ts_images', true ) );
			$keep = array_filter(
				$ids,
				static function ( $id ) {
					return 'attachment' === get_post_type( $id );
				}
			);
			if ( count( $keep ) !== count( $ids ) ) {
				update_term_meta( $term->term_id, 'ts_images', implode( ',', $keep ) );
			}
		}
	}
	return count( $items );
}

/**
 * Create a "Primary" menu with Home / Services / Work / five categories / Contact (the nine rail icons) and assign it.
 *
 * @return bool
 */
function ts_create_primary_menu() {
	$name = __( 'Primary', 'typespace' );
	$menu = wp_get_nav_menu_object( $name );
	$id   = $menu ? $menu->term_id : wp_create_nav_menu( $name );
	if ( is_wp_error( $id ) ) {
		return false;
	}
	if ( ! $menu ) {
		// Nine entries, like the icon rail in the Figma file: Home, Services, Work, five categories, Contact.
		$items = array(
			array( __( 'Home', 'typespace' ), home_url( '/' ), 'home' ),
			array( __( 'Services', 'typespace' ), home_url( '/#services' ), 'sparkle' ),
			array( __( 'Work', 'typespace' ), get_post_type_archive_link( 'project' ), 'briefcase' ),
		);
		$icons = array(
			'brand'       => 'pen',
			'campaigns'   => 'star',
			'digital'     => 'layers',
			'social'      => 'quote',
			'film-motion' => 'play',
		);
		foreach ( $icons as $slug => $icon ) {
			$term = get_term_by( 'slug', $slug, 'project_category' );
			if ( $term ) {
				$items[] = array( $term->name, get_term_link( $term ), $icon );
			}
		}
		$items[] = array( __( 'Contact', 'typespace' ), home_url( '/#contact' ), 'send' );
		foreach ( $items as $item ) {
			wp_update_nav_menu_item(
				$id,
				0,
				array(
					'menu-item-title'  => $item[0],
					'menu-item-url'    => $item[1],
					'menu-item-type'   => 'custom',
					'menu-item-status' => 'publish',
					'menu-item-classes' => 'icon-' . $item[2],
				)
			);
		}
	}
	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $id;
	set_theme_mod( 'nav_menu_locations', $locations );
	return true;
}

/**
 * Does any category have accordion images?
 *
 * @return bool
 */
function ts_any_category_has_images() {
	$terms = get_terms(
		array(
			'taxonomy'   => 'project_category',
			'hide_empty' => false,
			'meta_key'   => 'ts_images', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'fields'     => 'ids',
		)
	);
	if ( is_wp_error( $terms ) ) {
		return false;
	}
	foreach ( $terms as $id ) {
		if ( get_term_meta( $id, 'ts_images', true ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Render the setup page.
 */
function ts_render_setup_page() {
	$result = get_transient( 'ts_setup_result_' . get_current_user_id() );
	delete_transient( 'ts_setup_result_' . get_current_user_id() );
	$demo_count = count(
		get_posts(
			array(
				'post_type'      => 'project',
				'meta_key'       => '_ts_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		)
	);
	$checks = array(
		array( (bool) get_option( 'permalink_structure' ), __( 'Pretty permalinks are on', 'typespace' ), admin_url( 'options-permalink.php' ), __( 'Settings › Permalinks: choose "Post name"', 'typespace' ) ),
		array( has_nav_menu( 'primary' ), __( 'A menu is assigned to the icon rail', 'typespace' ), admin_url( 'nav-menus.php?action=locations' ), __( 'Use "Create menu" below, or Appearance › Menus › Primary', 'typespace' ) ),
		array( (bool) wp_count_posts( 'project' )->publish, __( 'At least one project is published', 'typespace' ), admin_url( 'post-new.php?post_type=project' ), __( 'Add a project or import the samples', 'typespace' ) ),
		array( ts_any_category_has_images(), __( 'Accordion images are set for a category', 'typespace' ), admin_url( 'edit-tags.php?taxonomy=project_category&post_type=project' ), __( 'Projects › Categories › edit a category › Accordion images', 'typespace' ) ),
		array( 'page' === get_option( 'show_on_front' ) || 'posts' === get_option( 'show_on_front' ), __( 'Homepage is chosen', 'typespace' ), admin_url( 'options-reading.php' ), __( 'Settings › Reading: latest posts uses the theme homepage; a static page built with Elementor uses that page', 'typespace' ) ),
		array( has_custom_logo() || get_site_icon_url(), __( 'Logo for the round badge (optional: the TS arrow is shown otherwise)', 'typespace' ), admin_url( 'customize.php?autofocus[control]=custom_logo' ), __( 'Customizer › Site Identity', 'typespace' ) ),
	);
	?>
	<div class="wrap ts-setup">
		<h1><?php esc_html_e( 'Typespace Setup', 'typespace' ); ?></h1>
		<?php
		if ( $result ) {
			list( $type, $value ) = array_pad( explode( ':', $result, 2 ), 2, '' );
			$messages             = array(
				/* translators: %s: number of projects. */
				'imported'  => sprintf( __( 'Sample content imported: %s new projects.', 'typespace' ), $value ),
				/* translators: %s: number of items. */
				'removed'   => sprintf( __( 'Sample content removed (%s items).', 'typespace' ), $value ),
				'menu'      => __( 'Primary menu created and assigned.', 'typespace' ),
				'elementor' => __( 'Design tokens written to Elementor Site Settings.', 'typespace' ),
				'clients'   => __( 'Client logos saved.', 'typespace' ),
				'error'     => $value,
			);
			$class                = 'error' === $type ? 'notice-error' : 'notice-success';
			printf( '<div class="notice %1$s"><p>%2$s</p></div>', esc_attr( $class ), esc_html( isset( $messages[ $type ] ) ? $messages[ $type ] : $result ) );
		}
		?>

		<div class="ts-setup__grid">
			<section class="ts-setup__card">
				<h2><?php esc_html_e( 'Checklist', 'typespace' ); ?></h2>
				<ul class="ts-setup__checks">
					<?php foreach ( $checks as $check ) : ?>
						<li class="<?php echo $check[0] ? 'is-done' : 'is-todo'; ?>">
							<span class="dashicons <?php echo $check[0] ? 'dashicons-yes-alt' : 'dashicons-marker'; ?>" aria-hidden="true"></span>
							<?php echo esc_html( $check[1] ); ?>
							<?php if ( ! $check[0] ) : ?>
								— <a href="<?php echo esc_url( $check[2] ); ?>"><?php echo esc_html( $check[3] ); ?></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<p><a class="button" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=ts_panel' ) ); ?>"><?php esc_html_e( 'Edit homepage copy in the Customizer', 'typespace' ); ?></a></p>
			</section>

			<section class="ts-setup__card">
				<h2><?php esc_html_e( 'Sample content', 'typespace' ); ?></h2>
				<p><?php esc_html_e( 'Three projects with their images from the Figma file (two Campaigns, one Brand), plus the Brand and Campaigns accordion images. Existing projects with the same slug are skipped.', 'typespace' ); ?></p>
				<form method="post">
					<?php wp_nonce_field( 'ts_setup', 'ts_setup_nonce' ); ?>
					<button class="button button-primary" name="ts_setup_action" value="import"><?php esc_html_e( 'Import sample content', 'typespace' ); ?></button>
					<?php if ( $demo_count ) : ?>
						<button class="button" name="ts_setup_action" value="remove">
							<?php
							/* translators: %d: number of sample projects. */
							printf( esc_html__( 'Remove sample content (%d projects)', 'typespace' ), (int) $demo_count );
							?>
						</button>
					<?php endif; ?>
					<button class="button" name="ts_setup_action" value="menu"><?php esc_html_e( 'Create menu', 'typespace' ); ?></button>
				</form>
			</section>

			<section class="ts-setup__card">
				<h2><?php esc_html_e( 'Elementor (free)', 'typespace' ); ?></h2>
				<?php if ( ts_elementor_active() ) : ?>
					<p><?php esc_html_e( 'Copy the brand colours, fonts (Inter, Familjen Grotesk, Arimo, Gelasio, DM Sans) and the 708px content width into Elementor › Site Settings so widgets match the theme.', 'typespace' ); ?></p>
					<form method="post">
						<?php wp_nonce_field( 'ts_setup', 'ts_setup_nonce' ); ?>
						<button class="button button-primary" name="ts_setup_action" value="elementor"><?php esc_html_e( 'Sync design tokens to Elementor', 'typespace' ); ?></button>
					</form>
				<?php else : ?>
					<p><?php esc_html_e( 'Elementor is optional. The theme renders every page without it. Install Elementor (free) from Plugins › Add New if you want to edit the homepage visually.', 'typespace' ); ?></p>
				<?php endif; ?>
				<h3><?php esc_html_e( 'Templates to import', 'typespace' ); ?></h3>
				<p class="description"><?php esc_html_e( 'Download, then import in Elementor › Templates › Saved Templates › Import Templates.', 'typespace' ); ?></p>
				<ul>
					<?php foreach ( ts_elementor_templates() as $file => $label ) : ?>
						<?php if ( file_exists( TS_THEME_DIR . '/elementor/' . $file ) ) : ?>
							<li><a href="<?php echo esc_url( TS_THEME_URI . '/elementor/' . $file ); ?>" download><?php echo esc_html( $label ); ?></a></li>
						<?php endif; ?>
					<?php endforeach; ?>
				</ul>
			</section>

			<section class="ts-setup__card">
				<h2><?php esc_html_e( 'Our Clients logos', 'typespace' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Shown under the stats on the homepage. The "Our Clients" block stays hidden until you add at least one logo. White or transparent logos work best on the dark background.', 'typespace' ); ?></p>
				<form method="post">
					<?php wp_nonce_field( 'ts_setup', 'ts_setup_nonce' ); ?>
					<?php
					ts_render_admin_field(
						'ts_client_logos',
						'ts-client-logos',
						array(
							'label' => __( 'Logos', 'typespace' ),
							'type'  => 'images',
						),
						(string) get_option( 'ts_client_logos', '' )
					);
					?>
					<p><button class="button button-primary" name="ts_setup_action" value="clients"><?php esc_html_e( 'Save logos', 'typespace' ); ?></button></p>
				</form>
			</section>

			<section class="ts-setup__card">
				<h2><?php esc_html_e( 'Shortcodes', 'typespace' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Use in Elementor\'s Shortcode widget, the Shortcode block or any page. Each renders exactly what the theme renders.', 'typespace' ); ?></p>
				<ul class="ts-setup__codes">
					<li><code>[ts_brand]</code> <code>[ts_hero]</code> <code>[ts_artwork]</code> <code>[ts_stats]</code> <code>[ts_clients]</code></li>
					<li><code>[ts_services]</code> <?php esc_html_e( 'services accordion', 'typespace' ); ?></li>
					<li><code>[ts_contact]</code> <?php esc_html_e( 'contact heading + working form', 'typespace' ); ?></li>
					<li><code>[ts_statement]</code> <?php esc_html_e( '"design with a pulse"', 'typespace' ); ?></li>
					<li><code>[ts_projects category="campaigns"]</code> <?php esc_html_e( 'project blocks', 'typespace' ); ?></li>
					<li><code>[ts_projects layout="cards" limit="3"]</code></li>
				</ul>
			</section>
		</div>
	</div>
	<?php
}
