<?php
/**
 * Native meta boxes: Project details and the Case-study section builder.
 * No ACF or other plugins required.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register meta boxes on the project editor.
 */
function ts_add_meta_boxes() {
	add_meta_box( 'ts-project-details', __( 'Project details', 'typespace' ), 'ts_render_details_box', 'project', 'normal', 'high' );
	add_meta_box( 'ts-case-study', __( 'Case-study sections', 'typespace' ), 'ts_render_sections_box', 'project', 'normal', 'default' );
}
add_action( 'add_meta_boxes', 'ts_add_meta_boxes' );

/**
 * Render one admin field.
 *
 * @param string $name  Input name.
 * @param string $id    Input id.
 * @param array  $field Field schema.
 * @param string $value Current value.
 */
function ts_render_admin_field( $name, $id, $field, $value ) {
	$placeholder = isset( $field['placeholder'] ) ? $field['placeholder'] : '';
	echo '<div class="ts-field ts-field--' . esc_attr( $field['type'] ) . '">';
	if ( 'checkbox' === $field['type'] ) {
		printf(
			'<label for="%1$s"><input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s> %4$s</label>',
			esc_attr( $id ),
			esc_attr( $name ),
			checked( '1', $value, false ),
			esc_html( $field['label'] )
		);
	} else {
		printf( '<label class="ts-field__label" for="%1$s">%2$s</label>', esc_attr( $id ), esc_html( $field['label'] ) );
		switch ( $field['type'] ) {
			case 'textarea':
			case 'lines':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="%3$d" class="widefat" placeholder="%4$s">%5$s</textarea>',
					esc_attr( $id ),
					esc_attr( $name ),
					'lines' === $field['type'] ? 5 : 3,
					esc_attr( $placeholder ),
					esc_textarea( $value )
				);
				break;
			case 'richtext':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="6" class="widefat ts-richtext" placeholder="%3$s">%4$s</textarea><p class="description">%5$s</p>',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( $placeholder ),
					esc_textarea( $value ),
					esc_html__( 'Blank lines start new paragraphs. Basic HTML (links, bold, italic) is allowed.', 'typespace' )
				);
				break;
			case 'select':
				printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $name ) );
				foreach ( $field['options'] as $opt => $label ) {
					printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $opt ), selected( (string) $opt, (string) $value, false ), esc_html( $label ) );
				}
				echo '</select>';
				break;
			case 'image':
			case 'images':
				$multiple = 'images' === $field['type'];
				$ids      = ts_parse_ids( $value );
				printf( '<div class="ts-media" data-multiple="%s">', $multiple ? '1' : '0' );
				echo '<ul class="ts-media__preview">';
				foreach ( $ids as $attachment_id ) {
					$thumb = wp_get_attachment_image( $attachment_id, 'thumbnail' );
					if ( $thumb ) {
						printf( '<li data-id="%1$d">%2$s</li>', (int) $attachment_id, $thumb ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
				}
				echo '</ul>';
				printf(
					'<input type="text" class="ts-media__ids regular-text" id="%1$s" name="%2$s" value="%3$s" placeholder="%4$s">',
					esc_attr( $id ),
					esc_attr( $name ),
					esc_attr( implode( ',', $ids ) ),
					esc_attr__( 'Attachment IDs, comma separated', 'typespace' )
				);
				printf(
					' <button type="button" class="button ts-media__choose">%1$s</button> <button type="button" class="button-link ts-media__clear">%2$s</button>',
					$multiple ? esc_html__( 'Choose images', 'typespace' ) : esc_html__( 'Choose image', 'typespace' ),
					esc_html__( 'Clear', 'typespace' )
				);
				echo '</div>';
				break;
			case 'url':
				printf( '<input type="url" id="%1$s" name="%2$s" value="%3$s" class="widefat" placeholder="https://">', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ) );
				break;
			default:
				printf( '<input type="text" id="%1$s" name="%2$s" value="%3$s" class="widefat" placeholder="%4$s">', esc_attr( $id ), esc_attr( $name ), esc_attr( $value ), esc_attr( $placeholder ) );
		}
	}
	if ( ! empty( $field['description'] ) ) {
		echo '<p class="description">' . esc_html( $field['description'] ) . '</p>';
	}
	echo '</div>';
}

/**
 * Project details box.
 *
 * @param WP_Post $post Post.
 */
function ts_render_details_box( $post ) {
	wp_nonce_field( 'ts_save_project', 'ts_project_nonce' );
	echo '<div class="ts-meta ts-meta--details">';
	foreach ( ts_project_fields() as $key => $field ) {
		$value = get_post_meta( $post->ID, '_ts_' . $key, true );
		ts_render_admin_field( 'ts_project[' . $key . ']', 'ts-project-' . $key, $field, (string) $value );
	}
	echo '</div>';
	echo '<p class="ts-meta__note">' . wp_kses_post(
		__( '<strong>Also used:</strong> Title, the main editor (full description), Excerpt, Featured image (case-study hero), <em>Project Categories</em> and <em>Page Attributes › Order</em> (lower numbers appear first).', 'typespace' )
	) . '</p>';
}

/**
 * Render a single section editor.
 *
 * @param array  $section Section data (sanitised) — may be a blank template.
 * @param string $uid     Unique key used in input names.
 */
function ts_render_section_editor( $section, $uid ) {
	$types = ts_section_types();
	$type  = $section['type'];
	$def   = $types[ $type ];
	$base  = 'ts_sections[' . $uid . ']';
	?>
	<li class="ts-section<?php echo '1' === $section['enabled'] ? '' : ' is-disabled'; ?>" data-type="<?php echo esc_attr( $type ); ?>">
		<div class="ts-section__bar">
			<span class="ts-section__handle dashicons dashicons-move" aria-hidden="true"></span>
			<button type="button" class="ts-section__toggle" aria-expanded="false">
				<strong><?php echo esc_html( $def['label'] ); ?></strong>
				<span class="ts-section__summary"><?php echo esc_html( isset( $section['heading'] ) ? $section['heading'] : '' ); ?></span>
			</button>
			<label class="ts-section__enabled">
				<input type="checkbox" name="<?php echo esc_attr( $base ); ?>[enabled]" value="1" <?php checked( '1', $section['enabled'] ); ?>>
				<?php esc_html_e( 'Show', 'typespace' ); ?>
			</label>
			<button type="button" class="button-link ts-section__up" aria-label="<?php esc_attr_e( 'Move section up', 'typespace' ); ?>"><span class="dashicons dashicons-arrow-up-alt2"></span></button>
			<button type="button" class="button-link ts-section__down" aria-label="<?php esc_attr_e( 'Move section down', 'typespace' ); ?>"><span class="dashicons dashicons-arrow-down-alt2"></span></button>
			<button type="button" class="button-link ts-section__remove" aria-label="<?php esc_attr_e( 'Remove section', 'typespace' ); ?>"><span class="dashicons dashicons-trash"></span></button>
		</div>
		<div class="ts-section__body">
			<input type="hidden" name="<?php echo esc_attr( $base ); ?>[type]" value="<?php echo esc_attr( $type ); ?>">
			<input type="hidden" name="<?php echo esc_attr( $base ); ?>[id]" value="<?php echo esc_attr( $section['id'] ); ?>">
			<?php if ( ! empty( $def['hint'] ) ) : ?>
				<p class="description ts-section__hint"><?php echo esc_html( $def['hint'] ); ?></p>
			<?php endif; ?>
			<?php
			foreach ( $def['fields'] as $key => $field ) {
				ts_render_admin_field( $base . '[' . $key . ']', 'ts-' . $uid . '-' . $key, $field, isset( $section[ $key ] ) ? (string) $section[ $key ] : '' );
			}
			?>
		</div>
	</li>
	<?php
}

/**
 * Case-study builder box.
 *
 * @param WP_Post $post Post.
 */
function ts_render_sections_box( $post ) {
	$sections = ts_project_sections( $post->ID, true );
	$types    = ts_section_types();
	?>
	<div class="ts-builder">
		<p class="description">
			<?php esc_html_e( 'The project hero (title, short description, details and featured image) always opens the case study. Below it, add, reorder, show or hide sections. Use the arrows or drag the handle to reorder.', 'typespace' ); ?>
		</p>
		<input type="hidden" name="ts_sections_present" value="1">
		<ol class="ts-builder__list">
			<?php
			foreach ( $sections as $section ) {
				ts_render_section_editor( $section, $section['id'] );
			}
			?>
		</ol>
		<div class="ts-builder__add">
			<label for="ts-add-section-type" class="screen-reader-text"><?php esc_html_e( 'Section type', 'typespace' ); ?></label>
			<select id="ts-add-section-type">
				<?php foreach ( $types as $type => $def ) : ?>
					<option value="<?php echo esc_attr( $type ); ?>"><?php echo esc_html( $def['label'] ); ?></option>
				<?php endforeach; ?>
			</select>
			<button type="button" class="button button-secondary ts-builder__add-btn"><?php esc_html_e( 'Add section', 'typespace' ); ?></button>
		</div>
		<?php foreach ( $types as $type => $def ) : ?>
			<template id="ts-section-tpl-<?php echo esc_attr( $type ); ?>">
				<?php
				$blank = ts_sanitize_section(
					array(
						'type'    => $type,
						'enabled' => '1',
						'id'      => '__uid__',
					)
				);
				ts_render_section_editor( $blank, '__uid__' );
				?>
			</template>
		<?php endforeach; ?>
		<noscript><p><?php esc_html_e( 'Adding and reordering sections needs JavaScript. Existing sections can still be edited and shown or hidden.', 'typespace' ); ?></p></noscript>
	</div>
	<?php
}

/**
 * Save project meta.
 *
 * @param int $post_id Post ID.
 */
function ts_save_project( $post_id ) {
	if ( ! isset( $_POST['ts_project_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ts_project_nonce'] ) ), 'ts_save_project' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Details.
	$input = isset( $_POST['ts_project'] ) && is_array( $_POST['ts_project'] ) ? wp_unslash( $_POST['ts_project'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised per field below.
	foreach ( ts_project_fields() as $key => $field ) {
		$value = ts_sanitize_field( isset( $input[ $key ] ) ? $input[ $key ] : '', $field );
		if ( '' === $value || ( 'image' === $field['type'] && '0' === $value ) ) {
			delete_post_meta( $post_id, '_ts_' . $key );
		} else {
			update_post_meta( $post_id, '_ts_' . $key, $value );
		}
	}

	// Sections — kept in the order the browser submitted them (DOM order).
	if ( isset( $_POST['ts_sections_present'] ) ) {
		$raw      = isset( $_POST['ts_sections'] ) && is_array( $_POST['ts_sections'] ) ? wp_unslash( $_POST['ts_sections'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- sanitised by ts_sanitize_section().
		$sections = array();
		$seen     = array();
		foreach ( $raw as $uid => $section ) {
			if ( ! is_array( $section ) || '__uid__' === $uid ) {
				continue;
			}
			if ( empty( $section['id'] ) || '__uid__' === $section['id'] ) {
				$section['id'] = (string) $uid;
			}
			$clean = ts_sanitize_section( $section );
			if ( ! $clean || isset( $seen[ $clean['id'] ] ) ) {
				continue;
			}
			$seen[ $clean['id'] ] = true;
			$sections[]           = $clean;
		}
		update_post_meta( $post_id, '_ts_sections', wp_slash( wp_json_encode( $sections ) ) );
	}
}
add_action( 'save_post_project', 'ts_save_project' );

/**
 * Register meta so REST / revisions / exporters know about it (kept private: `_ts_` prefix).
 */
function ts_register_project_meta() {
	foreach ( array_keys( ts_project_fields() ) as $key ) {
		register_post_meta(
			'project',
			'_ts_' . $key,
			array(
				'single'        => true,
				'type'          => 'string',
				'show_in_rest'  => false,
				'auth_callback' => static function ( $allowed, $meta_key, $post_id ) {
					return current_user_can( 'edit_post', $post_id );
				},
			)
		);
	}
	register_post_meta(
		'project',
		'_ts_sections',
		array(
			'single'        => true,
			'type'          => 'string',
			'show_in_rest'  => false,
			'auth_callback' => static function ( $allowed, $meta_key, $post_id ) {
				return current_user_can( 'edit_post', $post_id );
			},
		)
	);
}
add_action( 'init', 'ts_register_project_meta' );
