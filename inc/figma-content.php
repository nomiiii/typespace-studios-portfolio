<?php
/**
 * One-time content update so a site matches the Figma homepage frames:
 * site title + tagline, the four-item icon rail menu, the eight accordion
 * categories in Figma order, and accordion images.
 *
 * Runs once per site (option `ts_figma_content`), on the first request after
 * the theme is updated. Everything it sets stays editable in WP admin.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/** Bump to run the routine again on sites that already ran it. */
const TS_FIGMA_CONTENT_VERSION = 1;

/**
 * Categories shown in the homepage accordion, in Figma order.
 *
 * @return string[] Slugs.
 */
function ts_figma_category_order() {
	return array( 'brand', 'campaigns', 'digital', 'social', 'film-motion', 'spaces', 'performance', 'the-type-lab' );
}

/**
 * Accordion images per category (files from the live portfolio site, 680×412).
 *
 * @return array<string,string[]>
 */
function ts_figma_category_images() {
	return array(
		'brand'       => array( 'service-1.webp', 'service-2.webp' ),
		'campaigns'   => array( 'service-5.webp', 'service-6.webp' ),
		'digital'     => array( 'service-3.webp', 'service-4.webp' ),
		'social'      => array( 'service-6.webp', 'service-5.webp' ),
		'film-motion' => array( 'service-4.webp', 'service-3.webp' ),
		'spaces'      => array( 'service-2.webp', 'service-1.webp' ),
		'performance' => array( 'service-5.webp', 'service-3.webp' ),
		'the-type-lab' => array( 'service-1.webp', 'service-4.webp' ),
	);
}

/**
 * Download one image into the media library (once per file).
 *
 * @param string $file File name under the source folder.
 * @return int Attachment ID, or 0 on failure.
 */
function ts_figma_sideload( $file ) {
	$map = get_option( 'ts_figma_images', array() );
	if ( isset( $map[ $file ] ) && 'attachment' === get_post_type( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}
	$base = apply_filters( 'ts_figma_image_base', 'https://isak.autodealwordpress.com/wp-content/uploads/2026/03/' );
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$tmp = download_url( $base . $file, 30 );
	if ( is_wp_error( $tmp ) ) {
		return 0;
	}
	$id = media_handle_sideload(
		array(
			'name'     => $file,
			'tmp_name' => $tmp,
		),
		0,
		ucwords( str_replace( array( '-', '.webp' ), array( ' ', '' ), $file ) )
	);
	if ( is_wp_error( $id ) ) {
		wp_delete_file( $tmp );
		return 0;
	}
	$map[ $file ] = (int) $id;
	update_option( 'ts_figma_images', $map, false );
	return (int) $id;
}

/**
 * Create (or refill) the "Primary" menu with the Figma rail: Home, Work, Services, Contact.
 */
function ts_figma_menu() {
	$name = 'Primary';
	$menu = wp_get_nav_menu_object( $name );
	$id   = $menu ? (int) $menu->term_id : wp_create_nav_menu( $name );
	if ( is_wp_error( $id ) ) {
		return;
	}
	foreach ( (array) wp_get_nav_menu_items( $id, array( 'post_status' => 'any' ) ) as $item ) {
		wp_delete_post( $item->ID, true );
	}
	$work  = get_post_type_archive_link( 'project' );
	$items = array(
		array( 'Home', home_url( '/' ), 'home' ),
		array( 'Work', $work ? $work : home_url( '/' . ts_projects_base() . '/' ), 'briefcase' ),
		array( 'Services', home_url( '/#services' ), 'sparkle' ),
		array( 'Contact', home_url( '/#contact' ), 'send' ),
	);
	$pos = 0;
	foreach ( $items as $item ) {
		wp_update_nav_menu_item(
			$id,
			0,
			array(
				'menu-item-title'     => $item[0],
				'menu-item-url'       => $item[1],
				'menu-item-type'      => 'custom',
				'menu-item-status'    => 'publish',
				'menu-item-position'  => ++$pos,
				'menu-item-classes'   => 'icon-' . $item[2],
			)
		);
	}
	$locations            = get_theme_mod( 'nav_menu_locations', array() );
	$locations['primary'] = $id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Put the categories in Figma order and give them accordion images.
 *
 * @return bool True when every image was set.
 */
function ts_figma_categories() {
	ts_ensure_default_terms();
	$order    = ts_figma_category_order();
	$images   = ts_figma_category_images();
	$complete = true;
	$terms    = get_terms(
		array(
			'taxonomy'   => 'project_category',
			'hide_empty' => false,
		)
	);
	if ( is_wp_error( $terms ) ) {
		return false;
	}
	foreach ( $terms as $term ) {
		$pos = array_search( $term->slug, $order, true );
		if ( false === $pos ) {
			update_term_meta( $term->term_id, 'ts_show_in_services', '0' );
			update_term_meta( $term->term_id, 'ts_order', 100 + (int) get_term_meta( $term->term_id, 'ts_order', true ) );
			continue;
		}
		update_term_meta( $term->term_id, 'ts_show_in_services', '1' );
		update_term_meta( $term->term_id, 'ts_order', $pos + 1 );
		if ( 'brand' === $term->slug ) {
			update_term_meta( $term->term_id, 'ts_services', "Brand Strategy\nIdentity\nRebranding\nGuidelines\nPackaging" );
		}
		$ids = array();
		foreach ( $images[ $term->slug ] ?? array() as $file ) {
			$id = ts_figma_sideload( $file );
			if ( $id ) {
				$ids[] = $id;
			} else {
				$complete = false;
			}
		}
		if ( $ids ) {
			update_term_meta( $term->term_id, 'ts_images', implode( ',', $ids ) );
		}
	}
	return $complete;
}

/**
 * Run the update once. Image downloads are retried on up to three requests.
 */
function ts_maybe_apply_figma_content() {
	if ( (int) get_option( 'ts_figma_content' ) >= TS_FIGMA_CONTENT_VERSION || ! taxonomy_exists( 'project_category' ) ) {
		return;
	}
	if ( get_transient( 'ts_figma_content_lock' ) ) {
		return;
	}
	set_transient( 'ts_figma_content_lock', 1, 5 * MINUTE_IN_SECONDS );

	update_option( 'blogname', 'Typespace Studios' );
	update_option( 'blogdescription', 'Integrated Creative Agency' );
	ts_figma_menu();
	$complete = ts_figma_categories();

	$tries = (int) get_option( 'ts_figma_content_tries' ) + 1;
	update_option( 'ts_figma_content_tries', $tries, false );
	if ( $complete || $tries >= 3 ) {
		update_option( 'ts_figma_content', TS_FIGMA_CONTENT_VERSION );
		delete_option( 'ts_figma_content_tries' );
	}
	delete_transient( 'ts_figma_content_lock' );
	flush_rewrite_rules( false );
}
add_action( 'init', 'ts_maybe_apply_figma_content', 99 );

/**
 * Import one image shipped in sample-content/figma into the media library (once).
 *
 * @param string $file  Path relative to sample-content/figma.
 * @param string $title Attachment title / alt text.
 * @return int Attachment ID or 0.
 */
function ts_figma_import_file( $file, $title ) {
	$map = get_option( 'ts_figma_files', array() );
	if ( isset( $map[ $file ] ) && 'attachment' === get_post_type( $map[ $file ] ) ) {
		return (int) $map[ $file ];
	}
	$path = TS_THEME_DIR . '/sample-content/figma/' . $file;
	if ( ! file_exists( $path ) ) {
		return 0;
	}
	$upload = wp_upload_bits( basename( $file ), null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! empty( $upload['error'] ) ) {
		return 0;
	}
	$type = wp_check_filetype( $upload['file'] );
	$id   = wp_insert_attachment(
		array(
			'post_mime_type' => $type['type'],
			'post_title'     => $title,
			'post_status'    => 'inherit',
		),
		$upload['file']
	);
	if ( is_wp_error( $id ) || ! $id ) {
		return 0;
	}
	require_once ABSPATH . 'wp-admin/includes/image.php';
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $upload['file'] ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $title );
	update_post_meta( $id, '_ts_figma', 1 );
	$map[ $file ] = (int) $id;
	update_option( 'ts_figma_files', $map, false );
	return (int) $id;
}

/**
 * Import the projects shown on the Figma category pages, a few per request.
 * Projects already present (same slug) are left alone, so edits are kept.
 */
function ts_maybe_import_figma_projects() {
	$done = get_option( 'ts_figma_projects_done' );
	if ( $done || ! post_type_exists( 'project' ) || get_transient( 'ts_figma_projects_lock' ) ) {
		return;
	}
	$file = TS_THEME_DIR . '/sample-content/figma/projects.json';
	if ( ! file_exists( $file ) ) {
		return;
	}
	set_transient( 'ts_figma_projects_lock', 1, 3 * MINUTE_IN_SECONDS );
	if ( function_exists( 'set_time_limit' ) ) {
		@set_time_limit( 120 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors.Discouraged
	}
	ts_ensure_default_terms();

	// Hide the bundled demo projects so only the real work shows.
	if ( ! get_option( 'ts_figma_demo_hidden' ) ) {
		$demo = get_posts(
			array(
				'post_type'      => 'project',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
				'meta_key'       => '_ts_demo', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			)
		);
		foreach ( $demo as $id ) {
			wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ) );
		}
		update_option( 'ts_figma_demo_hidden', 1, false );
	}

	$projects = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	$budget   = 4; // Projects per request; images are the slow part.
	$start    = time();
	$total    = 0;
	foreach ( (array) $projects as $order => $p ) {
		if ( get_page_by_path( $p['slug'], OBJECT, 'project' ) ) {
			continue;
		}
		if ( $budget <= 0 || time() - $start > 60 ) {
			$total = -1;
			break;
		}
		--$budget;
		$ids = array();
		foreach ( $p['images'] as $n => $img ) {
			$id = ts_figma_import_file( $img[0], $p['title'] . ' ' . ( $n + 1 ) );
			if ( $id ) {
				$ids[] = $id;
			}
		}
		$post_id = wp_insert_post(
			array(
				'post_type'   => 'project',
				'post_status' => 'publish',
				'post_title'  => $p['title'],
				'post_name'   => $p['slug'],
				'menu_order'  => (int) $order,
			),
			true
		);
		if ( is_wp_error( $post_id ) ) {
			continue;
		}
		update_post_meta( $post_id, '_ts_figma', 1 );
		if ( $p['description'] ) {
			update_post_meta( $post_id, '_ts_short_description', wp_slash( $p['description'] ) );
		}
		if ( $p['services'] ) {
			update_post_meta( $post_id, '_ts_services', wp_slash( implode( "\n", $p['services'] ) ) );
		}
		if ( $p['stats'] ) {
			$groups = array_map(
				static function ( $g ) {
					return implode( "\n", $g );
				},
				$p['stats']
			);
			update_post_meta( $post_id, '_ts_story_heading', 'Results' );
			update_post_meta( $post_id, '_ts_story_text', wp_slash( implode( "\n\n", $groups ) ) );
		}
		if ( $ids ) {
			update_post_meta( $post_id, '_ts_gallery', implode( ',', $ids ) );
			set_post_thumbnail( $post_id, $ids[0] );
		}
		wp_set_object_terms( $post_id, array( $p['category'] ), 'project_category' );
	}
	delete_transient( 'ts_figma_projects_lock' );
	if ( -1 === $total ) {
		// More to do: continue in the background on another request.
		wp_remote_get(
			add_query_arg( 'ts_figma_import', time(), home_url( '/' ) ),
			array(
				'blocking'  => false,
				'timeout'   => 1,
				'sslverify' => false,
			)
		);
		return;
	}
	update_option( 'ts_figma_projects_done', TS_THEME_VERSION );
}
add_action( 'init', 'ts_maybe_import_figma_projects', 100 );
