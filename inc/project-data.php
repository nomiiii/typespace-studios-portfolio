<?php
/**
 * Project data model: field schema, case-study section schema and read helpers.
 *
 * All project content lives in post fields, post meta and taxonomy terms —
 * nothing is hardcoded in templates.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Project detail fields (stored as post meta with the `_ts_` prefix).
 *
 * Title, full description (editor), featured image, category (taxonomy) and
 * order (Page Attributes › Order) use native WordPress fields.
 *
 * @return array[]
 */
function ts_project_fields() {
	return array(
		'short_description' => array(
			'label'       => __( 'Short description', 'typespace' ),
			'type'        => 'textarea',
			'description' => __( 'One or two sentences shown in the homepage accordion, cards and the case-study intro. Falls back to the excerpt.', 'typespace' ),
		),
		'client'            => array(
			'label' => __( 'Client', 'typespace' ),
			'type'  => 'text',
		),
		'year'              => array(
			'label' => __( 'Year', 'typespace' ),
			'type'  => 'text',
		),
		'author'            => array(
			'label'       => __( 'Author / credit', 'typespace' ),
			'type'        => 'text',
			'description' => __( 'Shown as "Author" in the project details (e.g. art director or lead designer).', 'typespace' ),
		),
		'story_heading'     => array(
			'label'       => __( 'Story heading', 'typespace' ),
			'type'        => 'text',
			'description' => __( 'Heading between the first and second image group on category pages and the project page.', 'typespace' ),
		),
		'story_text'        => array(
			'label' => __( 'Story text', 'typespace' ),
			'type'  => 'textarea',
		),
		'services'          => array(
			'label'       => __( 'Services', 'typespace' ),
			'type'        => 'lines',
			'description' => __( 'One per line, e.g. "Campaign concept". Shown as tags.', 'typespace' ),
		),
		'thumbnail_id'      => array(
			'label'       => __( 'Thumbnail', 'typespace' ),
			'type'        => 'image',
			'description' => __( 'Used in the accordion, cards and related projects. Falls back to the featured image.', 'typespace' ),
		),
		'gallery'           => array(
			'label'       => __( 'Gallery', 'typespace' ),
			'type'        => 'images',
			'description' => __( 'Project images, in order. They are laid out in groups of three (two side by side, one wide) exactly like the Figma category pages. Images 1–3 come before the story, the rest after it.', 'typespace' ),
		),
		'external_url'      => array(
			'label'       => __( 'External URL', 'typespace' ),
			'type'        => 'url',
			'description' => __( 'Live site, campaign page or video. Optional.', 'typespace' ),
		),
		'external_label'    => array(
			'label'       => __( 'External link label', 'typespace' ),
			'type'        => 'text',
			'placeholder' => __( 'Visit live site', 'typespace' ),
		),
		'featured'          => array(
			'label'       => __( 'Featured project', 'typespace' ),
			'type'        => 'checkbox',
			'description' => __( 'Featured projects can be listed on their own with [ts_projects featured="yes"] and open first in the homepage accordion.', 'typespace' ),
		),
	);
}

/**
 * Read a project field.
 *
 * @param int    $post_id Post ID.
 * @param string $key     Field key from ts_project_fields().
 * @return mixed
 */
function ts_project_meta( $post_id, $key ) {
	$value = get_post_meta( $post_id, '_ts_' . $key, true );
	if ( 'short_description' === $key && '' === trim( (string) $value ) ) {
		$post  = get_post( $post_id );
		$value = $post && $post->post_excerpt ? $post->post_excerpt : '';
	}
	return $value;
}

/**
 * Card / accordion image: thumbnail field, else featured image.
 *
 * @param int $post_id Post ID.
 * @return int Attachment ID or 0.
 */
function ts_project_thumbnail_id( $post_id ) {
	$id = (int) get_post_meta( $post_id, '_ts_thumbnail_id', true );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return $id;
	}
	return (int) get_post_thumbnail_id( $post_id );
}

/**
 * Parse a comma-separated list of attachment IDs.
 *
 * @param string|array $value Raw value.
 * @return int[]
 */
function ts_parse_ids( $value ) {
	if ( is_array( $value ) ) {
		$value = implode( ',', $value );
	}
	$ids = array_filter( array_map( 'absint', explode( ',', (string) $value ) ) );
	return array_values( array_unique( $ids ) );
}

/**
 * Project gallery attachment IDs.
 *
 * @param int $post_id Post ID.
 * @return int[]
 */
function ts_project_gallery_ids( $post_id ) {
	return ts_parse_ids( get_post_meta( $post_id, '_ts_gallery', true ) );
}

/**
 * Split a textarea into trimmed, non-empty lines.
 *
 * @param string $value Raw value.
 * @return string[]
 */
function ts_lines( $value ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $value );
	return array_values( array_filter( array_map( 'trim', $lines ), 'strlen' ) );
}

/**
 * Services list for a project.
 *
 * @param int $post_id Post ID.
 * @return string[]
 */
function ts_project_services( $post_id ) {
	return ts_lines( get_post_meta( $post_id, '_ts_services', true ) );
}

/**
 * Project categories (ordered).
 *
 * @param int $post_id Post ID.
 * @return WP_Term[]
 */
function ts_project_terms( $post_id ) {
	$terms = get_the_terms( $post_id, 'project_category' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return array();
	}
	return $terms;
}

/**
 * First category name, or ''.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function ts_project_category_label( $post_id ) {
	$terms = ts_project_terms( $post_id );
	return $terms ? $terms[0]->name : '';
}

/**
 * Case-study section types. Each defines its admin fields; the same schema
 * drives the builder UI, sanitising on save, and the front-end renderer
 * (template-parts/case-study/<type>.php).
 *
 * Field types: text, textarea, richtext, lines, url, image, images, select.
 *
 * @return array[]
 */
function ts_section_types() {
	$types = array(
		'text'        => array(
			'label'  => __( 'Text block', 'typespace' ),
			'hint'   => __( 'Overview, background, challenge, objectives, strategy, results…', 'typespace' ),
			'fields' => array(
				'eyebrow' => array( 'label' => __( 'Eyebrow', 'typespace' ), 'type' => 'text', 'placeholder' => __( '01 — Overview', 'typespace' ) ),
				'heading' => array( 'label' => __( 'Heading', 'typespace' ), 'type' => 'text' ),
				'body'    => array( 'label' => __( 'Body', 'typespace' ), 'type' => 'richtext' ),
				'bullets' => array( 'label' => __( 'Bullet points (one per line)', 'typespace' ), 'type' => 'lines' ),
			),
		),
		'content'     => array(
			'label'  => __( 'Full description (editor content)', 'typespace' ),
			'hint'   => __( 'Shows the main editor content of this project. Use the block editor or Elementor for free-form layouts.', 'typespace' ),
			'fields' => array(
				'eyebrow' => array( 'label' => __( 'Eyebrow', 'typespace' ), 'type' => 'text' ),
				'heading' => array( 'label' => __( 'Heading (optional)', 'typespace' ), 'type' => 'text' ),
			),
		),
		'media'       => array(
			'label'  => __( 'Image', 'typespace' ),
			'hint'   => __( 'One full-width image, or two side by side.', 'typespace' ),
			'fields' => array(
				'images'  => array( 'label' => __( 'Images', 'typespace' ), 'type' => 'images' ),
				'layout'  => array(
					'label'   => __( 'Layout', 'typespace' ),
					'type'    => 'select',
					'options' => array(
						'full'   => __( 'Full width (16:9)', 'typespace' ),
						'two-up' => __( 'Two up (4:5)', 'typespace' ),
						'wide'   => __( 'Edge to edge', 'typespace' ),
					),
					'default' => 'full',
				),
				'caption' => array( 'label' => __( 'Caption', 'typespace' ), 'type' => 'text' ),
			),
		),
		'video'       => array(
			'label'  => __( 'Video', 'typespace' ),
			'hint'   => __( 'YouTube or Vimeo link, or an .mp4 from the media library.', 'typespace' ),
			'fields' => array(
				'url'     => array( 'label' => __( 'Video URL', 'typespace' ), 'type' => 'url' ),
				'poster'  => array( 'label' => __( 'Poster image (mp4 only)', 'typespace' ), 'type' => 'image' ),
				'caption' => array( 'label' => __( 'Caption', 'typespace' ), 'type' => 'text' ),
			),
		),
		'stats'       => array(
			'label'  => __( 'Results / stats', 'typespace' ),
			'hint'   => __( 'Big numbers with labels.', 'typespace' ),
			'fields' => array(
				'eyebrow' => array( 'label' => __( 'Eyebrow', 'typespace' ), 'type' => 'text' ),
				'heading' => array( 'label' => __( 'Heading', 'typespace' ), 'type' => 'text' ),
				'body'    => array( 'label' => __( 'Body', 'typespace' ), 'type' => 'richtext' ),
				'items'   => array(
					'label'       => __( 'Stats (one per line: value | label)', 'typespace' ),
					'type'        => 'lines',
					'placeholder' => "40+ | Assets produced\n3 | Awareness days delivered",
				),
			),
		),
		'testimonial' => array(
			'label'  => __( 'Testimonial', 'typespace' ),
			'fields' => array(
				'quote' => array( 'label' => __( 'Quote', 'typespace' ), 'type' => 'textarea' ),
				'name'  => array( 'label' => __( 'Name', 'typespace' ), 'type' => 'text' ),
				'role'  => array( 'label' => __( 'Role, company', 'typespace' ), 'type' => 'text' ),
			),
		),
		'gallery'     => array(
			'label'  => __( 'Gallery', 'typespace' ),
			'hint'   => __( 'Extra images below the project block, in groups of three. Images open in a lightbox.', 'typespace' ),
			'fields' => array(
				'heading' => array( 'label' => __( 'Heading', 'typespace' ), 'type' => 'text', 'placeholder' => __( 'Gallery', 'typespace' ) ),
				'images'  => array( 'label' => __( 'Images', 'typespace' ), 'type' => 'images' ),
			),
		),
		'related'     => array(
			'label'  => __( 'Related projects', 'typespace' ),
			'hint'   => __( 'Automatic: other projects in the same category, then the latest.', 'typespace' ),
			'fields' => array(
				'heading' => array( 'label' => __( 'Heading', 'typespace' ), 'type' => 'text', 'placeholder' => __( 'Related projects', 'typespace' ) ),
				'count'   => array(
					'label'   => __( 'Number of projects', 'typespace' ),
					'type'    => 'select',
					'options' => array( '3' => '3', '6' => '6' ),
					'default' => '3',
				),
			),
		),
		'navigation'  => array(
			'label'  => __( 'Previous / next project', 'typespace' ),
			'hint'   => __( 'Automatic, follows the project order.', 'typespace' ),
			'fields' => array(),
		),
		'cta'         => array(
			'label'  => __( 'Contact form', 'typespace' ),
			'hint'   => __( 'The contact heading and form from the homepage. Empty heading uses Customizer › Contact.', 'typespace' ),
			'fields' => array(
				'heading' => array( 'label' => __( 'Heading', 'typespace' ), 'type' => 'textarea' ),
			),
		),
	);
	return apply_filters( 'ts_section_types', $types );
}

/**
 * Layout used when a project has no saved sections.
 *
 * @return array[]
 */
function ts_default_sections() {
	$defaults = array(
		array( 'type' => 'content' ),
		array( 'type' => 'related' ),
		array( 'type' => 'navigation' ),
		array( 'type' => 'cta' ),
	);
	foreach ( $defaults as $i => $section ) {
		$defaults[ $i ] = ts_sanitize_section( array_merge( $section, array( 'enabled' => '1', 'id' => 'default-' . $i ) ) );
	}
	return apply_filters( 'ts_default_sections', $defaults );
}

/**
 * Sanitise a single field value by type.
 *
 * @param mixed $value Raw value.
 * @param array $field Field schema.
 * @return string
 */
function ts_sanitize_field( $value, $field ) {
	$value = is_scalar( $value ) ? (string) $value : '';
	switch ( $field['type'] ) {
		case 'url':
			return esc_url_raw( trim( $value ) );
		case 'image':
			return (string) absint( $value );
		case 'images':
			return implode( ',', ts_parse_ids( $value ) );
		case 'textarea':
		case 'lines':
			return sanitize_textarea_field( $value );
		case 'richtext':
			return wp_kses_post( $value );
		case 'checkbox':
			return $value ? '1' : '';
		case 'select':
			$options = isset( $field['options'] ) ? array_map( 'strval', array_keys( $field['options'] ) ) : array();
			if ( in_array( $value, $options, true ) ) {
				return $value;
			}
			return isset( $field['default'] ) ? (string) $field['default'] : (string) reset( $options );
		default:
			return sanitize_text_field( $value );
	}
}

/**
 * Sanitise a section array against its schema. Unknown types return null.
 *
 * @param array $section Raw section.
 * @return array|null
 */
function ts_sanitize_section( $section ) {
	$types = ts_section_types();
	$type  = isset( $section['type'] ) ? sanitize_key( $section['type'] ) : '';
	if ( ! isset( $types[ $type ] ) ) {
		return null;
	}
	$clean = array(
		'id'      => isset( $section['id'] ) ? sanitize_key( $section['id'] ) : '',
		'type'    => $type,
		'enabled' => ! empty( $section['enabled'] ) ? '1' : '',
	);
	if ( '' === $clean['id'] ) {
		$clean['id'] = 's' . substr( md5( uniqid( '', true ) ), 0, 8 );
	}
	foreach ( $types[ $type ]['fields'] as $key => $field ) {
		$clean[ $key ] = ts_sanitize_field( isset( $section[ $key ] ) ? $section[ $key ] : ( isset( $field['default'] ) ? $field['default'] : '' ), $field );
	}
	return $clean;
}

/**
 * Saved case-study sections, or the default layout.
 *
 * @param int  $post_id          Post ID.
 * @param bool $include_disabled Include disabled sections (admin).
 * @return array[]
 */
function ts_project_sections( $post_id, $include_disabled = false ) {
	$raw      = get_post_meta( $post_id, '_ts_sections', true );
	$sections = is_string( $raw ) && '' !== $raw ? json_decode( $raw, true ) : null;
	if ( ! is_array( $sections ) ) {
		$sections = ts_default_sections();
	} else {
		$sections = array_values( array_filter( array_map( 'ts_sanitize_section', $sections ) ) );
	}
	if ( ! $include_disabled ) {
		$sections = array_values(
			array_filter(
				$sections,
				static function ( $s ) {
					return '1' === $s['enabled'];
				}
			)
		);
	}
	return $sections;
}

/**
 * Related projects: same category first, then most recent, excluding the current one.
 *
 * @param int $post_id Post ID.
 * @param int $count   Number of projects.
 * @return WP_Post[]
 */
function ts_related_projects( $post_id, $count = 3 ) {
	$term_ids = wp_list_pluck( ts_project_terms( $post_id ), 'term_id' );
	$found    = array();
	if ( $term_ids ) {
		$found = get_posts(
			array(
				'post_type'      => 'project',
				'posts_per_page' => $count,
				'post__not_in'   => array( $post_id ),
				'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
					array(
						'taxonomy' => 'project_category',
						'field'    => 'term_id',
						'terms'    => $term_ids,
					),
				),
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			)
		);
	}
	if ( count( $found ) < $count ) {
		$more  = get_posts(
			array(
				'post_type'      => 'project',
				'posts_per_page' => $count - count( $found ),
				'post__not_in'   => array_merge( array( $post_id ), wp_list_pluck( $found, 'ID' ) ),
				'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			)
		);
		$found = array_merge( $found, $more );
	}
	return $found;
}

/**
 * Previous / next project following the manual order (menu_order, then date).
 *
 * @param int $post_id Post ID.
 * @return array{prev:?WP_Post,next:?WP_Post}
 */
function ts_adjacent_projects( $post_id ) {
	$ids   = get_posts(
		array(
			'post_type'      => 'project',
			'posts_per_page' => 500,
			'fields'         => 'ids',
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
			'no_found_rows'  => true,
		)
	);
	$index = array_search( (int) $post_id, array_map( 'intval', $ids ), true );
	if ( false === $index || count( $ids ) < 2 ) {
		return array( 'prev' => null, 'next' => null );
	}
	$total = count( $ids );
	return array(
		'prev' => get_post( $ids[ ( $index - 1 + $total ) % $total ] ),
		'next' => get_post( $ids[ ( $index + 1 ) % $total ] ),
	);
}

/**
 * Parse "value | label" lines into pairs.
 *
 * @param string $value Raw lines.
 * @return array[] Each [ 'value' => '', 'label' => '' ].
 */
function ts_parse_pairs( $value ) {
	$out = array();
	foreach ( ts_lines( $value ) as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		$out[] = array(
			'value' => $parts[0],
			'label' => isset( $parts[1] ) ? $parts[1] : '',
		);
	}
	return $out;
}
