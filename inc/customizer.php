<?php
/**
 * Customizer: every piece of homepage and site-wide copy from the Figma
 * design ("TS — Homepage"). Appearance › Customize › Typespace Studios.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Homepage sections in Figma order.
 *
 * @return array<string,string>
 */
function ts_home_section_labels() {
	return array(
		'intro'    => __( 'Studio name + hero heading', 'typespace' ),
		'artwork'  => __( 'Coin + ribbon artwork', 'typespace' ),
		'stats'    => __( 'Stats', 'typespace' ),
		'clients'  => __( 'Our Clients', 'typespace' ),
		'services' => __( 'Services accordion', 'typespace' ),
		'contact'  => __( 'Contact form', 'typespace' ),
	);
}

/**
 * Default values for every theme mod (the Figma copy, verbatim).
 *
 * @return array<string,mixed>
 */
function ts_mod_defaults() {
	return array(
		// Left card.
		'ts_card_badge'       => __( 'Available for Work', 'typespace' ),
		'ts_card_greeting'    => "Typespace\nStudios",
		'ts_card_image'       => 0,
		'ts_card_labels'      => "Strategic Impact\nBuilt With Intent\nIdeas in Form",
		'ts_card_cta_label'   => __( "Let's talk", 'typespace' ),
		'ts_card_cta_url'     => '#contact',
		'ts_show_clock'       => false,
		// Intro.
		'ts_brand_tagline'    => __( 'Integrated Creative Agency', 'typespace' ),
		'ts_hero_heading'     => "We build {websites}\n& {brands} that people remember",
		// Artwork.
		'ts_sticker_image'    => 0,
		'ts_ribbon_image'     => 0,
		// Stats.
		'ts_stats'            => "5+ | Years of Experience\n50x | Projects Delivered",
		// Clients.
		'ts_clients_heading'  => __( 'Our Clients', 'typespace' ),
		// Services.
		'ts_services_label'   => __( 'Services', 'typespace' ),
		'ts_services_first_open' => true,
		// Contact.
		'ts_contact_label'    => __( 'Contact', 'typespace' ),
		'ts_contact_heading'  => __( 'If you have a general or project enquiry, please drop us an email or fill out the form - available now', 'typespace' ),
		'ts_contact_email'    => 'info@typespacestudios.com',
		'ts_contact_button'   => __( 'Send Message', 'typespace' ),
		'ts_contact_success'  => __( 'Thank you — your message has been sent. We will get back to you shortly.', 'typespace' ),
		'ts_contact_to'       => '',
		// Footer.
		'ts_footer_word1'     => __( 'design', 'typespace' ),
		'ts_footer_word2'     => __( 'with a', 'typespace' ),
		'ts_footer_word3'     => __( 'pulse', 'typespace' ),
		'ts_footer_copyright' => __( '©Typespace Studios, all rights reserved', 'typespace' ),
		'ts_footer_image'     => 0,
		// Social.
		'ts_social_instagram' => '',
		'ts_social_linkedin'  => '',
		'ts_social_behance'   => '',
		'ts_social_dribbble'  => '',
		'ts_social_x'         => '',
		// Layout.
		'ts_home_order'       => implode( ', ', array_keys( ts_home_section_labels() ) ),
		'ts_projects_per_page' => 12,
	);
}

/**
 * Read a theme mod with the theme default.
 *
 * @param string $key Key.
 * @return mixed
 */
function ts_mod( $key ) {
	$defaults = ts_mod_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	if ( 0 === strpos( $key, 'ts_home_show_' ) ) {
		$default = true;
	}
	return get_theme_mod( $key, $default );
}

/**
 * Enabled homepage sections, in the chosen order.
 *
 * @return string[]
 */
function ts_home_sections() {
	$labels = ts_home_section_labels();
	$order  = array_filter( array_map( 'trim', explode( ',', strtolower( (string) ts_mod( 'ts_home_order' ) ) ) ) );
	$order  = array_values( array_unique( array_intersect( $order, array_keys( $labels ) ) ) );
	foreach ( array_keys( $labels ) as $key ) {
		if ( ! in_array( $key, $order, true ) ) {
			$order[] = $key;
		}
	}
	return array_values(
		array_filter(
			$order,
			static function ( $key ) {
				return (bool) ts_mod( 'ts_home_show_' . $key );
			}
		)
	);
}

/**
 * Resolve "#anchor" links to the homepage when not on it, so links never break.
 *
 * @param string $url URL or #anchor.
 * @return string
 */
function ts_resolve_link( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( 0 === strpos( $url, '#' ) ) {
		return is_front_page() ? $url : home_url( '/' . $url );
	}
	return $url;
}

/**
 * Sanitize a checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function ts_sanitize_checkbox( $value ) {
	return (bool) $value;
}

/**
 * Sanitize a link that may be a URL, mailto:, tel: or #anchor.
 *
 * @param string $value Value.
 * @return string
 */
function ts_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( 0 === strpos( $value, '#' ) ) {
		return '#' . sanitize_title( substr( $value, 1 ) );
	}
	return esc_url_raw( $value, array( 'http', 'https', 'mailto', 'tel' ) );
}

/**
 * Social networks supported by the theme.
 *
 * @return array<string,string> key => label. Keys match icon names (x → x-social).
 */
function ts_social_networks() {
	return array(
		'instagram' => 'Instagram',
		'linkedin'  => 'LinkedIn',
		'behance'   => 'Behance',
		'dribbble'  => 'Dribbble',
		'x'         => 'X',
	);
}

/**
 * Register Customizer panel, sections and settings.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 */
function ts_customize_register( $wp_customize ) {
	$wp_customize->add_panel(
		'ts_panel',
		array(
			'title'       => __( 'Typespace Studios', 'typespace' ),
			'description' => __( 'All homepage copy and artwork. Services accordion content comes from Projects › Categories; project pages from Projects.', 'typespace' ),
			'priority'    => 30,
		)
	);

	$sections = array(
		'ts_card'     => __( 'Left card', 'typespace' ),
		'ts_intro'    => __( 'Hero', 'typespace' ),
		'ts_artwork'  => __( 'Artwork', 'typespace' ),
		'ts_stats'    => __( 'Stats & clients', 'typespace' ),
		'ts_services' => __( 'Services accordion', 'typespace' ),
		'ts_contact'  => __( 'Contact form', 'typespace' ),
		'ts_footer'   => __( 'Footer', 'typespace' ),
		'ts_social'   => __( 'Social links', 'typespace' ),
		'ts_home'     => __( 'Homepage layout', 'typespace' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section( $id, array( 'title' => $title, 'panel' => 'ts_panel' ) );
	}

	$defaults = ts_mod_defaults();
	$add      = static function ( $id, $section, $label, $type = 'text', $extra = array() ) use ( $wp_customize, $defaults ) {
		$map      = array(
			'textarea' => 'sanitize_textarea_field',
			'checkbox' => 'ts_sanitize_checkbox',
			'link'     => 'ts_sanitize_link',
			'url'      => 'esc_url_raw',
			'email'    => 'sanitize_email',
			'number'   => 'absint',
		);
		$sanitize = isset( $map[ $type ] ) ? $map[ $type ] : 'sanitize_text_field';
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => isset( $defaults[ $id ] ) ? $defaults[ $id ] : ( 'checkbox' === $type ? true : '' ),
				'sanitize_callback' => $sanitize,
			)
		);
		$wp_customize->add_control( $id, array_merge( array( 'section' => $section, 'label' => $label, 'type' => 'link' === $type ? 'text' : $type ), $extra ) );
	};
	$media = static function ( $id, $section, $label, $desc ) use ( $wp_customize ) {
		$wp_customize->add_setting( $id, array( 'default' => 0, 'sanitize_callback' => 'absint' ) );
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				$id,
				array(
					'section'     => $section,
					'label'       => $label,
					'description' => $desc,
					'mime_type'   => 'image',
				)
			)
		);
	};

	// Left card.
	$add( 'ts_card_badge', 'ts_card', __( 'Badge', 'typespace' ) );
	$media( 'ts_card_image', 'ts_card', __( 'Card artwork', 'typespace' ), __( 'Fills the card (468 × 856). Defaults to the phone with stars and floating labels from the Figma file.', 'typespace' ) );
	$add( 'ts_card_greeting', 'ts_card', __( 'Typed words (one per line)', 'typespace' ), 'textarea', array( 'description' => __( 'Typed one after another above the line, with a blinking cursor.', 'typespace' ) ) );
	$add( 'ts_card_cta_label', 'ts_card', __( 'Button label', 'typespace' ) );
	$add( 'ts_card_cta_url', 'ts_card', __( 'Button link (URL, mailto: or #contact)', 'typespace' ), 'link' );
	$add( 'ts_show_clock', 'ts_card', __( 'Show date and time (top right)', 'typespace' ), 'checkbox', array( 'description' => __( 'Uses Settings › General › Timezone.', 'typespace' ) ) );

	// Hero.
	$add( 'ts_brand_tagline', 'ts_intro', __( 'Line under the studio name', 'typespace' ), 'text', array( 'description' => __( 'The studio name is the Site Title (Site Identity). The round logo is the Site Icon.', 'typespace' ) ) );
	$add( 'ts_hero_heading', 'ts_intro', __( 'Heading', 'typespace' ), 'textarea', array( 'description' => __( 'Wrap words in {curly braces} to set them in italic after the TS arrow (blue, then pink). Start a new line to break the heading there.', 'typespace' ) ) );

	// Artwork.
	$media( 'ts_sticker_image', 'ts_artwork', __( 'Coin', 'typespace' ), __( 'Defaults to the spinning Typespace Studios coin (animated WebP, static for reduced motion). An upload replaces it.', 'typespace' ) );
	$media( 'ts_ribbon_image', 'ts_artwork', __( 'Ribbon', 'typespace' ), __( 'Defaults to the glass ribbon.', 'typespace' ) );

	// Stats & clients.
	$add( 'ts_stats', 'ts_stats', __( 'Stats (one per line: value | label)', 'typespace' ), 'textarea' );
	$add( 'ts_clients_heading', 'ts_stats', __( 'Clients heading', 'typespace' ), 'text', array( 'description' => __( 'Client logos are added under Appearance › Typespace Setup. The block is hidden until at least one logo is added.', 'typespace' ) ) );

	// Services.
	$add( 'ts_services_label', 'ts_services', __( 'Label', 'typespace' ), 'text', array( 'description' => __( 'Rows come from Projects › Categories with "Show in the homepage Services accordion" ticked.', 'typespace' ) ) );
	$add( 'ts_services_first_open', 'ts_services', __( 'Open the first row', 'typespace' ), 'checkbox' );

	// Contact.
	$add( 'ts_contact_label', 'ts_contact', __( 'Pill label', 'typespace' ) );
	$add( 'ts_contact_heading', 'ts_contact', __( 'Heading', 'typespace' ), 'textarea' );
	$add( 'ts_contact_email', 'ts_contact', __( 'Email shown next to the button', 'typespace' ), 'email' );
	$add( 'ts_contact_to', 'ts_contact', __( 'Send form messages to (empty = email above)', 'typespace' ), 'email' );
	$add( 'ts_contact_button', 'ts_contact', __( 'Button label', 'typespace' ) );
	$add( 'ts_contact_success', 'ts_contact', __( 'Thank-you message', 'typespace' ), 'textarea' );

	// Footer.
	$media( 'ts_footer_image', 'ts_footer', __( '"design with a pulse" artwork', 'typespace' ), __( 'Defaults to the artwork from the Figma file. The three words below are its alt text.', 'typespace' ) );
	$add( 'ts_footer_word1', 'ts_footer', __( 'Large word', 'typespace' ) );
	$add( 'ts_footer_word2', 'ts_footer', __( 'Small words', 'typespace' ) );
	$add( 'ts_footer_word3', 'ts_footer', __( 'Italic word', 'typespace' ) );
	$add( 'ts_footer_copyright', 'ts_footer', __( 'Copyright ({year} is replaced)', 'typespace' ) );

	// Social.
	foreach ( ts_social_networks() as $key => $label ) {
		$add( 'ts_social_' . $key, 'ts_social', $label, 'url' );
	}

	// Homepage layout.
	foreach ( ts_home_section_labels() as $key => $label ) {
		/* translators: %s: section name. */
		$add( 'ts_home_show_' . $key, 'ts_home', sprintf( __( 'Show: %s', 'typespace' ), $label ), 'checkbox' );
	}
	$add( 'ts_home_order', 'ts_home', __( 'Section order', 'typespace' ), 'text', array( 'description' => __( 'Comma-separated: intro, artwork, stats, clients, services, contact', 'typespace' ) ) );
	$add( 'ts_projects_per_page', 'ts_home', __( 'Projects per category page', 'typespace' ), 'number' );
}
add_action( 'customize_register', 'ts_customize_register' );
