<?php
/**
 * Project category fields: icon, service list, "show in Services", order.
 * Category name and description use the native term fields.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Term meta schema.
 *
 * @return array[]
 */
function ts_term_fields() {
	$icons = array( '' => __( '— None —', 'typespace' ) );
	foreach ( array( 'brand', 'campaign', 'digital', 'social', 'film', 'spaces', 'performance', 'web', 'product', 'sparkle', 'play', 'mail' ) as $icon ) {
		$icons[ $icon ] = ucfirst( $icon );
	}
	return array(
		'ts_page_title'       => array(
			'label'       => __( 'Category page heading', 'typespace' ),
			'type'        => 'text',
			'description' => __( 'Big heading on the category page, e.g. "Social Media". Empty = category name.', 'typespace' ),
		),
		'ts_images'           => array(
			'label'       => __( 'Accordion images', 'typespace' ),
			'type'        => 'images',
			'description' => __( 'Two images shown side by side when this category is opened in the homepage Services accordion.', 'typespace' ),
		),
		'ts_tags'             => array(
			'label'       => __( 'Tags (one per line)', 'typespace' ),
			'type'        => 'lines',
			'description' => __( 'Pill tags under the images, e.g. "Visual Design".', 'typespace' ),
		),
		'ts_services'         => array(
			'label'       => __( 'Services (one per line)', 'typespace' ),
			'type'        => 'lines',
			'description' => __( 'Pink-dot list under the tags.', 'typespace' ),
		),
		'ts_show_in_services' => array(
			'label' => __( 'Show in the homepage Services accordion', 'typespace' ),
			'type'  => 'checkbox',
		),
		'ts_icon'             => array(
			'label'   => __( 'Icon', 'typespace' ),
			'type'    => 'select',
			'options' => $icons,
		),
		'ts_order'            => array(
			'label'       => __( 'Order', 'typespace' ),
			'type'        => 'text',
			'description' => __( 'Lower numbers appear first in the accordion.', 'typespace' ),
		),
	);
}

/**
 * Fields on the "Add category" form.
 */
function ts_term_add_fields() {
	wp_nonce_field( 'ts_save_term', 'ts_term_nonce' );
	foreach ( ts_term_fields() as $key => $field ) {
		echo '<div class="form-field term-' . esc_attr( $key ) . '-wrap">';
		ts_render_admin_field( $key, $key, $field, 'ts_show_in_services' === $key ? '1' : '' );
		echo '</div>';
	}
}
add_action( 'project_category_add_form_fields', 'ts_term_add_fields' );

/**
 * Fields on the "Edit category" form.
 *
 * @param WP_Term $term Term.
 */
function ts_term_edit_fields( $term ) {
	wp_nonce_field( 'ts_save_term', 'ts_term_nonce' );
	foreach ( ts_term_fields() as $key => $field ) {
		echo '<tr class="form-field term-' . esc_attr( $key ) . '-wrap"><th scope="row"></th><td>';
		ts_render_admin_field( $key, $key, $field, (string) get_term_meta( $term->term_id, $key, true ) );
		echo '</td></tr>';
	}
}
add_action( 'project_category_edit_form_fields', 'ts_term_edit_fields' );

/**
 * Save term meta.
 *
 * @param int $term_id Term ID.
 */
function ts_save_term_fields( $term_id ) {
	if ( ! isset( $_POST['ts_term_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ts_term_nonce'] ) ), 'ts_save_term' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	foreach ( ts_term_fields() as $key => $field ) {
		$raw   = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
		$value = ts_sanitize_field( $raw, $field );
		if ( 'ts_order' === $key ) {
			$value = (string) intval( $value );
		}
		if ( 'ts_show_in_services' === $key ) {
			$value = $value ? '1' : '0';
		}
		update_term_meta( $term_id, $key, $value );
	}
}
add_action( 'created_project_category', 'ts_save_term_fields' );
add_action( 'edited_project_category', 'ts_save_term_fields' );

/**
 * Ordered project categories.
 *
 * @param array $args Extra get_terms args.
 * @return WP_Term[]
 */
function ts_get_categories( $args = array() ) {
	$terms = get_terms(
		array_merge(
			array(
				'taxonomy'   => 'project_category',
				'hide_empty' => false,
			),
			$args
		)
	);
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		static function ( $a, $b ) {
			$oa = (int) get_term_meta( $a->term_id, 'ts_order', true );
			$ob = (int) get_term_meta( $b->term_id, 'ts_order', true );
			return $oa === $ob ? strcasecmp( $a->name, $b->name ) : $oa - $ob;
		}
	);
	return $terms;
}

/**
 * Categories flagged for the Services section.
 *
 * @return WP_Term[]
 */
function ts_get_service_categories() {
	return array_values(
		array_filter(
			ts_get_categories(),
			static function ( $term ) {
				return '1' === (string) get_term_meta( $term->term_id, 'ts_show_in_services', true );
			}
		)
	);
}

/**
 * Admin list column: icon + order.
 *
 * @param array $columns Columns.
 * @return array
 */
function ts_term_columns( $columns ) {
	$columns['ts_order'] = __( 'Order', 'typespace' );
	return $columns;
}
add_filter( 'manage_edit-project_category_columns', 'ts_term_columns' );

/**
 * Column content.
 *
 * @param string $content Content.
 * @param string $column  Column.
 * @param int    $term_id Term ID.
 * @return string
 */
function ts_term_column_content( $content, $column, $term_id ) {
	if ( 'ts_order' === $column ) {
		return esc_html( (string) (int) get_term_meta( $term_id, 'ts_order', true ) );
	}
	return $content;
}
add_filter( 'manage_project_category_custom_column', 'ts_term_column_content', 10, 3 );
