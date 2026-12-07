<?php
/**
 * Lightweight SEO: meta description, Open Graph / Twitter cards and JSON-LD.
 *
 * When an SEO plugin is active (Yoast, Rank Math, SEOPress, AIOSEO, The SEO
 * Framework, Slim SEO) the theme steps back and only adds the project
 * CreativeWork schema, which those plugins do not generate.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Is a known SEO plugin active?
 *
 * @return bool
 */
function ts_seo_plugin_active() {
	$active = defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'SEOPRESS_VERSION' )
		|| defined( 'AIOSEO_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' ) || class_exists( 'SlimSEO\\Plugin' );
	return (bool) apply_filters( 'ts_seo_plugin_active', $active );
}

/**
 * Description for the current view.
 *
 * @return string
 */
function ts_seo_description() {
	$desc = '';
	if ( is_front_page() ) {
		$desc = get_bloginfo( 'description' );
		if ( ! $desc ) {
			// Hero heading without the {chip} markers: "We building websites & brands that people remember".
			$desc = str_replace( array( '{', '}' ), '', (string) ts_mod( 'ts_hero_heading' ) );
		}
	} elseif ( is_singular( 'project' ) ) {
		$desc = (string) ts_project_meta( get_the_ID(), 'short_description' );
	} elseif ( is_singular() ) {
		$post = get_post();
		$desc = $post->post_excerpt ? $post->post_excerpt : wp_trim_words( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ), 30, '…' );
	} elseif ( is_tax() || is_category() || is_tag() ) {
		$desc = term_description();
	} elseif ( is_post_type_archive( 'project' ) ) {
		$desc = get_bloginfo( 'description' );
	}
	$desc = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( (string) $desc ) ) );
	return (string) apply_filters( 'ts_seo_description', $desc );
}

/**
 * Share image URL for the current view.
 *
 * @return string
 */
function ts_seo_image() {
	$id = 0;
	if ( is_singular( 'project' ) ) {
		$id = get_post_thumbnail_id() ? (int) get_post_thumbnail_id() : ts_project_thumbnail_id( get_the_ID() );
	} elseif ( is_singular() && has_post_thumbnail() ) {
		$id = (int) get_post_thumbnail_id();
	} elseif ( is_front_page() ) {
		$id = (int) get_theme_mod( 'custom_logo' );
	}
	$url = $id ? wp_get_attachment_image_url( $id, 'large' ) : '';
	if ( ! $url && file_exists( TS_THEME_DIR . '/screenshot.png' ) ) {
		$url = TS_THEME_URI . '/screenshot.png';
	}
	return (string) apply_filters( 'ts_seo_image', $url );
}

/**
 * Output meta description + Open Graph + Twitter card.
 */
function ts_seo_meta() {
	if ( ts_seo_plugin_active() || is_404() ) {
		return;
	}
	$desc  = ts_seo_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? home_url( '/' ) : '' );
	if ( ! $url && ( is_tax() || is_category() ) ) {
		$url = get_term_link( get_queried_object() );
	} elseif ( ! $url && is_post_type_archive( 'project' ) ) {
		$url = get_post_type_archive_link( 'project' );
	}
	$image = ts_seo_image();
	$type  = is_singular( array( 'project', 'post' ) ) ? 'article' : 'website';

	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	printf( '<meta property="og:type" content="%s">' . "\n", esc_attr( $type ) );
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( get_locale() ) );
	if ( $url && ! is_wp_error( $url ) ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	}
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
	}
	printf( '<meta name="twitter:card" content="%s">' . "\n", $image ? 'summary_large_image' : 'summary' );
}
add_action( 'wp_head', 'ts_seo_meta', 2 );

/**
 * JSON-LD: Organization on the homepage, CreativeWork + breadcrumbs on projects.
 */
function ts_schema() {
	$graph = array();
	$org   = array(
		'@type' => 'Organization',
		'@id'   => home_url( '/#organization' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
	$logo  = get_theme_mod( 'custom_logo' );
	if ( $logo ) {
		$org['logo'] = wp_get_attachment_image_url( $logo, 'full' );
	} elseif ( file_exists( TS_THEME_DIR . '/assets/images/logo.png' ) ) {
		$org['logo'] = TS_THEME_URI . '/assets/images/logo.png';
	}
	$email = sanitize_email( (string) ts_mod( 'ts_contact_email' ) );
	if ( $email ) {
		$org['email'] = $email;
	}
	$same = array();
	foreach ( array_keys( ts_social_networks() ) as $key ) {
		$link = (string) ts_mod( 'ts_social_' . $key );
		if ( $link ) {
			$same[] = $link;
		}
	}
	if ( $same ) {
		$org['sameAs'] = $same;
	}

	if ( is_front_page() && ! ts_seo_plugin_active() ) {
		$graph[] = $org;
	}

	if ( is_singular( 'project' ) ) {
		$id      = get_the_ID();
		$work    = array(
			'@type'       => 'CreativeWork',
			'@id'         => get_permalink( $id ) . '#creativework',
			'name'        => get_the_title( $id ),
			'url'         => get_permalink( $id ),
			'description' => ts_project_meta( $id, 'short_description' ),
			'creator'     => array( '@id' => home_url( '/#organization' ) ),
			'datePublished' => get_the_date( 'c', $id ),
		);
		$image   = ts_seo_image();
		$year    = ts_project_meta( $id, 'year' );
		$client  = ts_project_meta( $id, 'client' );
		$terms   = ts_project_terms( $id );
		if ( $image ) {
			$work['image'] = $image;
		}
		if ( preg_match( '/^\d{4}$/', (string) $year ) ) {
			$work['dateCreated'] = $year;
		}
		if ( $client ) {
			$work['sourceOrganization'] = array( '@type' => 'Organization', 'name' => $client );
		}
		if ( $terms ) {
			$work['genre'] = wp_list_pluck( $terms, 'name' );
		}
		$graph[] = $work;
		if ( ! ts_seo_plugin_active() ) {
			$graph[] = $org;
			$archive = get_post_type_archive_link( 'project' );
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => array(
					array( '@type' => 'ListItem', 'position' => 1, 'name' => get_bloginfo( 'name' ), 'item' => home_url( '/' ) ),
					array( '@type' => 'ListItem', 'position' => 2, 'name' => __( 'Work', 'typespace' ), 'item' => $archive ),
					array( '@type' => 'ListItem', 'position' => 3, 'name' => get_the_title( $id ) ),
				),
			);
		}
	}

	$graph = apply_filters( 'ts_schema_graph', $graph );
	if ( ! $graph ) {
		return;
	}
	echo '<script type="application/ld+json">' . wp_json_encode( array( '@context' => 'https://schema.org', '@graph' => $graph ), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . "</script>\n";
}
add_action( 'wp_head', 'ts_schema', 20 );
