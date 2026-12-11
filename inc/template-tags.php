<?php
/**
 * Rendering helpers shared by templates, shortcodes and Elementor sections.
 * Markup mirrors the Figma frames on the "TS — …" pages one-to-one.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Generic helpers
 * ---------------------------------------------------------------------- */

/**
 * URL of a Customizer image, or a bundled default from assets/images.
 *
 * @param string $mod      Theme mod holding an attachment ID.
 * @param string $fallback File in assets/images.
 * @return string
 */
function ts_theme_image_url( $mod, $fallback ) {
	$id = (int) ts_mod( $mod );
	if ( $id ) {
		$url = wp_get_attachment_image_url( $id, 'full' );
		if ( $url ) {
			return $url;
		}
	}
	return TS_THEME_URI . '/assets/images/' . $fallback;
}

/**
 * Responsive, lazy-loaded attachment image.
 *
 * @param int    $attachment_id Attachment ID.
 * @param string $size          Image size.
 * @param array  $attrs         Attributes.
 * @return string
 */
function ts_image( $attachment_id, $size = 'large', $attrs = array() ) {
	if ( ! $attachment_id ) {
		return '';
	}
	$attrs = wp_parse_args(
		$attrs,
		array(
			'loading'  => 'lazy',
			'decoding' => 'async',
			'sizes'    => '(max-width: 900px) 100vw, 813px',
		)
	);
	if ( 'eager' === $attrs['loading'] ) {
		$attrs['fetchpriority'] = 'high';
	}
	return wp_get_attachment_image( $attachment_id, $size, false, $attrs );
}

/**
 * Paragraphs from plain/limited-HTML text.
 *
 * @param string $text Text.
 * @return string
 */
function ts_richtext( $text ) {
	return wpautop( wp_kses_post( (string) $text ) );
}

/**
 * Footer copyright line.
 *
 * @return string
 */
function ts_copyright() {
	return str_replace( '{year}', wp_date( 'Y' ), (string) ts_mod( 'ts_footer_copyright' ) );
}

/**
 * Whether the current singular post is built with Elementor.
 *
 * @param int|null $post_id Post ID.
 * @return bool
 */
function ts_is_elementor_page( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	if ( ! $post_id || ! defined( 'ELEMENTOR_VERSION' ) ) {
		return false;
	}
	return 'builder' === get_post_meta( $post_id, '_elementor_edit_mode', true );
}

/**
 * The TS arrow mark used inside the hero chips (exact Figma path).
 *
 * @param string $color Hex colour.
 * @return string
 */
function ts_logo_mark( $color ) {
	return '<svg class="ts-mark" viewBox="0 0 42 41" width="42" height="41" aria-hidden="true" focusable="false"><path d="M0 0V11.24H21.87L0.07 33.04L7.89 40.86L41.08 7.67L33.48 0.08L0 0Z" fill="' . esc_attr( $color ) . '"/><path d="M30.52 20.43L41.23 31.14V40.86H30.52V20.43Z" fill="' . esc_attr( $color ) . '"/></svg>';
}

/* -------------------------------------------------------------------------
 * Shell: left card, icon rail, date/time
 * ---------------------------------------------------------------------- */

/**
 * Left sticky card (Figma: phone card with "Available For Work").
 */
function ts_side_card() {
	$badge  = (string) ts_mod( 'ts_card_badge' );
	$words  = ts_lines( ts_mod( 'ts_card_greeting' ) );
	$label  = (string) ts_mod( 'ts_card_cta_label' );
	$url    = ts_resolve_link( (string) ts_mod( 'ts_card_cta_url' ) );
	$art    = ts_theme_image_url( 'ts_card_image', 'card-art.webp' );
	$img    = TS_THEME_URI . '/assets/images/';
	?>
	<aside class="ts-card" aria-label="<?php esc_attr_e( 'Studio card', 'typespace' ); ?>">
		<div class="ts-card__frame">
			<img class="ts-card__art" src="<?php echo esc_url( $art ); ?>" alt="" width="468" height="856" decoding="async" fetchpriority="high">
			<img class="ts-card__coin" src="<?php echo esc_url( $img . 'coin-small.png' ); ?>" alt="" width="40" height="40" decoding="async">
			<?php if ( $badge ) : ?>
				<p class="ts-card__status"><span class="ts-card__status-text"><?php echo esc_html( $badge ); ?></span><span class="ts-card__dot" aria-hidden="true"></span></p>
			<?php endif; ?>
			<div class="ts-card__bottom">
				<?php if ( $words ) : ?>
					<p class="ts-card__greeting" data-ts-words="<?php echo esc_attr( wp_json_encode( array_values( $words ) ) ); ?>"><span class="ts-card__word"><?php echo esc_html( $words[0] ); ?></span><span class="ts-card__caret" aria-hidden="true"></span></p>
				<?php endif; ?>
				<span class="ts-card__line" aria-hidden="true"></span>
				<?php if ( $label && $url ) : ?>
					<a class="ts-card__cta" href="<?php echo esc_url( $url ); ?>">
						<span class="ts-card__cta-icon" aria-hidden="true"><?php echo ts_get_icon( 'arrow-up-right', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="ts-card__cta-label"><?php echo esc_html( $label ); ?></span>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</aside>
	<?php
}

/**
 * Tablet / phone header (Figma "Homepage Tablet — 768" / "Mobile — 390"):
 * studio avatar + name on the left, glass menu button on the right.
 */
function ts_mobile_header() {
	?>
	<header class="ts-mhead">
		<?php ts_brand_block(); ?>
	</header>
	<?php
}

/**
 * Fixed hamburger button (top right, every page) and the full-screen menu it
 * opens: the homepage categories, then Home / Work / Contact.
 */
function ts_site_menu() {
	$terms = function_exists( 'ts_get_service_categories' ) ? ts_get_service_categories() : array();
	$cur   = is_tax( 'project_category' ) ? get_queried_object_id() : 0;
	?>
	<button class="ts-burger" type="button" aria-expanded="false" aria-controls="ts-catmenu" data-ts-menu-toggle>
		<span class="ts-burger__bars" aria-hidden="true"><i></i><i></i><i></i></span>
		<span class="screen-reader-text"><?php esc_html_e( 'Menu', 'typespace' ); ?></span>
	</button>
	<nav class="ts-catmenu" id="ts-catmenu" aria-label="<?php esc_attr_e( 'Categories', 'typespace' ); ?>" hidden>
		<div class="ts-catmenu__inner">
			<p class="ts-catmenu__label"><?php esc_html_e( 'Categories', 'typespace' ); ?></p>
			<ul class="ts-catmenu__list" role="list">
				<?php foreach ( $terms as $i => $term ) : ?>
					<li>
						<a href="<?php echo esc_url( get_term_link( $term ) ); ?>"<?php echo $cur === $term->term_id ? ' aria-current="page"' : ''; ?>>
							<span class="ts-catmenu__num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
							<span class="ts-catmenu__name"><?php echo esc_html( $term->name ); ?></span>
							<span class="ts-catmenu__arrow" aria-hidden="true">&#8599;</span>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
			<ul class="ts-catmenu__links" role="list">
				<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'typespace' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#services' ) ); ?>"><?php esc_html_e( 'Services', 'typespace' ); ?></a></li>
				<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'typespace' ); ?></a></li>
			</ul>
		</div>
	</nav>
	<?php
}

/**
 * Pick an icon for a rail item: a CSS class "icon-<name>" on the menu item wins,
 * otherwise guess from the link title.
 *
 * @param string   $title   Title.
 * @param string[] $classes Menu item classes.
 * @return string
 */
function ts_rail_icon( $title, $classes = array() ) {
	foreach ( (array) $classes as $class ) {
		if ( 0 === strpos( $class, 'icon-' ) ) {
			return substr( $class, 5 );
		}
	}
	$title = strtolower( $title );
	$map   = array(
		'home'     => 'home',
		'about'    => 'user',
		'work'     => 'briefcase',
		'project'  => 'briefcase',
		'portfol'  => 'briefcase',
		'service'  => 'sparkle',
		'client'   => 'eye',
		'categor'  => 'layers',
		'journal'  => 'pen',
		'blog'     => 'pen',
		'contact'  => 'send',
	);
	foreach ( $map as $needle => $icon ) {
		if ( false !== strpos( $title, $needle ) ) {
			return $icon;
		}
	}
	return 'sparkle';
}

/**
 * Items for the icon rail: the "Primary" menu, or sensible defaults.
 *
 * @return array[] Each: title, url, icon, current.
 */
function ts_rail_items() {
	$items     = array();
	$locations = get_nav_menu_locations();
	if ( ! empty( $locations['primary'] ) ) {
		$menu_items = wp_get_nav_menu_items( $locations['primary'] );
		if ( $menu_items ) {
			_wp_menu_item_classes_by_context( $menu_items );
			foreach ( $menu_items as $item ) {
				if ( (int) $item->menu_item_parent ) {
					continue;
				}
				$items[] = array(
					'title'   => $item->title,
					'url'     => $item->url,
					'icon'    => ts_rail_icon( $item->title, $item->classes ),
					'current' => in_array( 'current-menu-item', (array) $item->classes, true ),
				);
			}
		}
	}
	if ( ! $items ) {
		$items = array(
			array( 'title' => __( 'Home', 'typespace' ), 'url' => home_url( '/' ), 'icon' => 'home', 'current' => is_front_page() ),
			array( 'title' => __( 'Services', 'typespace' ), 'url' => home_url( '/#services' ), 'icon' => 'sparkle', 'current' => false ),
			array( 'title' => __( 'Work', 'typespace' ), 'url' => get_post_type_archive_link( 'project' ), 'icon' => 'briefcase', 'current' => is_post_type_archive( 'project' ) || is_tax( 'project_category' ) ),
			array( 'title' => __( 'Contact', 'typespace' ), 'url' => home_url( '/#contact' ), 'icon' => 'send', 'current' => false ),
		);
	}
	return apply_filters( 'ts_rail_items', $items );
}

/**
 * Right-hand glass icon rail + back-to-top (Figma: vertical nav at x 1816).
 */
function ts_rail() {
	?>
	<nav class="ts-rail" aria-label="<?php esc_attr_e( 'Primary', 'typespace' ); ?>">
		<ul class="ts-rail__list" role="list">
			<?php foreach ( ts_rail_items() as $item ) : ?>
				<li>
					<a class="ts-rail__link<?php echo $item['current'] ? ' is-current' : ''; ?>" href="<?php echo esc_url( $item['url'] ); ?>"<?php echo $item['current'] ? ' aria-current="page"' : ''; ?>>
						<?php echo ts_get_icon( $item['icon'] ? $item['icon'] : 'sparkle', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span class="ts-rail__tip"><?php echo esc_html( $item['title'] ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<a class="ts-rail__top" href="#top" data-ts-back-top>
			<?php echo ts_get_icon( 'arrow-up', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'typespace' ); ?></span>
		</a>
	</nav>
	<?php
}

/**
 * Date and time, top right (server-rendered; main.js keeps it ticking).
 *
 * @return string
 */
function ts_clock() {
	if ( ! ts_mod( 'ts_show_clock' ) ) {
		return '';
	}
	$tz  = wp_timezone();
	$now = new DateTime( 'now', $tz );
	return sprintf(
		'<p class="ts-clock" data-ts-clock data-offset="%1$d"><span data-ts-clock-date>%2$s</span><time data-ts-clock-time datetime="%3$s">%4$s</time></p>',
		(int) ( $tz->getOffset( $now ) / 60 ),
		esc_html( wp_date( 'D, M j', $now->getTimestamp() ) ),
		esc_attr( $now->format( 'c' ) ),
		esc_html( $now->format( 'H:i' ) )
	);
}

/* -------------------------------------------------------------------------
 * Homepage pieces
 * ---------------------------------------------------------------------- */

/**
 * Studio name block (round logo + name + tagline).
 */
function ts_brand_block() {
	$icon = get_site_icon_url( 96 );
	?>
	<a class="ts-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
		<span class="ts-brand__logo">
			<?php if ( has_custom_logo() ) : ?>
				<?php echo wp_get_attachment_image( (int) get_theme_mod( 'custom_logo' ), 'thumbnail', false, array( 'alt' => '' ) ); ?>
			<?php elseif ( $icon ) : ?>
				<img src="<?php echo esc_url( $icon ); ?>" alt="" width="48" height="48">
			<?php else : ?>
				<img src="<?php echo esc_url( TS_THEME_URI . '/assets/images/studio-avatar.jpg' ); ?>" alt="" width="48" height="48">
			<?php endif; ?>
		</span>
		<span class="ts-brand__text">
			<span class="ts-brand__name"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></span>
			<?php if ( ts_mod( 'ts_brand_tagline' ) ) : ?>
				<span class="ts-brand__tagline"><?php echo esc_html( ts_mod( 'ts_brand_tagline' ) ); ?></span>
			<?php endif; ?>
		</span>
	</a>
	<?php
}

/**
 * Hero heading with glass chips: "{word}" → chip with the TS arrow.
 *
 * @param string $text Heading text.
 * @return string HTML.
 */
function ts_hero_heading_html( $text ) {
	$text  = esc_html( trim( (string) $text ) );
	$index = 0;
	$base  = TS_THEME_URI . '/assets/images/';
	$text  = preg_replace( '/\s*\R\s*/', '<br>', $text ); // A new line in the Customizer = a line break (Figma breaks after "websites").
	return preg_replace_callback(
		'/\{([^{}]+)\}/',
		static function ( $m ) use ( &$index, $base ) {
			++$index;
			$arrow = 0 === $index % 2 ? 'arrow-pink.png' : 'arrow-blue.png';
			return '<span class="ts-hw"><img class="ts-hw__arrow" src="' . esc_url( $base . $arrow ) . '" alt="" width="48" height="48"><em>' . $m[1] . '</em></span>';
		},
		$text
	);
}

/**
 * Split "10+" into number + superscript suffix (Figma: Bai Jamjuree 50 / 41).
 *
 * @param string $value Value.
 * @return string HTML.
 */
function ts_stat_value_html( $value ) {
	return esc_html( trim( (string) $value ) );
}

/**
 * Stat boxes.
 *
 * @param string $lines "value | label" lines.
 * @return string
 */
function ts_stats_html( $lines ) {
	$pairs = ts_parse_pairs( $lines );
	if ( ! $pairs ) {
		return '';
	}
	$html = '<dl class="ts-stats">';
	foreach ( $pairs as $pair ) {
		$html .= '<div class="ts-stat"><dt class="ts-stat__label">' . esc_html( $pair['label'] ) . '</dt><dd class="ts-stat__value">' . ts_stat_value_html( $pair['value'] ) . '</dd></div>';
	}
	return $html . '</dl>';
}

/**
 * Client logo IDs (Appearance › Typespace Setup).
 *
 * @return int[]
 */
function ts_client_logo_ids() {
	return ts_parse_ids( get_option( 'ts_client_logos', '' ) );
}

/**
 * "Our Clients" block. Hidden when there are no logos.
 *
 * @return string
 */
function ts_clients_html() {
	$ids  = ts_client_logo_ids();
	$imgs = array();
	foreach ( $ids as $id ) {
		$imgs[] = wp_get_attachment_image( $id, 'medium', false, array( 'loading' => 'lazy', 'class' => 'ts-clients__logo', 'alt' => '' ) );
	}
	if ( ! $imgs ) {
		// Bundled logos from the Figma file until your own are added in Appearance › Typespace Setup.
		for ( $i = 1; $i <= 7; $i++ ) {
			$imgs[] = '<img class="ts-clients__logo" src="' . esc_url( TS_THEME_URI . '/assets/images/clients/client-' . $i . '.png' ) . '" alt="" width="221" height="73" loading="lazy" decoding="async">';
		}
	}
	$imgs = array_filter( $imgs );
	if ( ! $imgs ) {
		return '';
	}
	$row = '';
	foreach ( $imgs as $img ) {
		$row .= '<li>' . $img . '</li>';
	}
	$html  = '<div class="ts-clients"><h2 class="ts-clients__title">' . ts_get_icon( 'eye', array( 'size' => 16 ) ) . esc_html( ts_mod( 'ts_clients_heading' ) ) . '</h2>';
	$html .= '<div class="ts-clients__viewport"><div class="ts-clients__track"><ul class="ts-clients__list" role="list">' . $row . '</ul><ul class="ts-clients__list" role="list" aria-hidden="true">' . $row . '</ul></div></div></div>';
	return $html;
}

/**
 * Services accordion: one row per category (Figma: BRAND, CAMPAIGNS, …).
 *
 * Without JavaScript every row is open, so nothing is hidden.
 *
 * @param array $args first_open (bool), label (string), level (h2|h3).
 * @return string
 */
function ts_services_accordion( $args = array() ) {
	static $instance = 0;
	++$instance;
	$args  = wp_parse_args(
		$args,
		array(
			'first_open' => (bool) ts_mod( 'ts_services_first_open' ),
			'label'      => (string) ts_mod( 'ts_services_label' ),
			'level'      => 'h3',
		)
	);
	$terms = ts_get_service_categories();
	if ( ! $terms ) {
		return '';
	}
	$level = in_array( $args['level'], array( 'h2', 'h3', 'h4' ), true ) ? $args['level'] : 'h3';
	ob_start();
	?>
	<div class="ts-services" data-ts-accordion>
		<?php if ( $args['label'] ) : ?>
			<p class="ts-pill-label"><?php echo ts_get_icon( 'layers', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( $args['label'] ); ?></p>
		<?php endif; ?>
		<ul class="ts-acc" role="list">
			<?php
			foreach ( $terms as $i => $term ) :
				$uid      = 'ts-acc-' . $instance . '-' . $term->term_id;
				$open     = $args['first_open'] && 0 === $i;
				$images   = array_slice( ts_parse_ids( get_term_meta( $term->term_id, 'ts_images', true ) ), 0, 2 );
				$tags     = ts_lines( get_term_meta( $term->term_id, 'ts_tags', true ) );
				$services = ts_lines( get_term_meta( $term->term_id, 'ts_services', true ) );
				$link     = get_term_link( $term );
				?>
				<li class="ts-acc__item<?php echo $open ? ' is-open' : ''; ?>">
					<div class="ts-acc__head">
						<<?php echo esc_html( $level ); ?> class="ts-acc__title">
							<a href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $term->name ); ?> <span class="ts-acc__arrow" aria-hidden="true">&#8599;</span></a>
						</<?php echo esc_html( $level ); ?>>
						<button class="ts-acc__toggle" type="button" aria-expanded="<?php echo $open ? 'true' : 'false'; ?>" aria-controls="<?php echo esc_attr( $uid ); ?>">
							<span class="screen-reader-text">
								<?php
								/* translators: %s: category name. */
								printf( esc_html__( 'Details: %s', 'typespace' ), esc_html( $term->name ) );
								?>
							</span>
							<span class="ts-acc__icon" aria-hidden="true"></span>
						</button>
					</div>
					<div class="ts-acc__panel" id="<?php echo esc_attr( $uid ); ?>">
						<div class="ts-acc__inner">
							<?php if ( $images ) : ?>
								<a class="ts-acc__media<?php echo count( $images ) > 1 ? ' ts-acc__media--pair' : ''; ?>" href="<?php echo esc_url( $link ); ?>" tabindex="-1" aria-hidden="true">
									<?php foreach ( $images as $image ) : ?>
										<span class="ts-acc__frame"><?php echo ts_image( $image, 'ts-16x9', array( 'sizes' => '(max-width: 767px) 92vw, 468px', 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php endforeach; ?>
								</a>
							<?php endif; ?>
							<?php if ( $tags && ! $services ) : ?>
								<ul class="ts-tags" role="list">
									<?php foreach ( $tags as $tag ) : ?>
										<li class="ts-tag"><?php echo esc_html( $tag ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<?php if ( $services ) : ?>
								<ul class="ts-dots" role="list">
									<?php foreach ( $services as $service ) : ?>
										<li><?php echo esc_html( $service ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Footer statement: "design with a pulse" with the 3D objects.
 *
 * @param string $align left (homepage column) | center (category pages).
 * @return string
 */
function ts_footer_statement( $align = 'left' ) {
	$alt = trim( implode( ' ', array( (string) ts_mod( 'ts_footer_word1' ), (string) ts_mod( 'ts_footer_word2' ), (string) ts_mod( 'ts_footer_word3' ) ) ) );
	$src = ts_theme_image_url( 'ts_footer_image', 'footer-statement.webp' );
	return sprintf(
		'<p class="ts-statement ts-statement--%1$s"><img class="ts-statement__img" src="%2$s" alt="%3$s" width="1600" height="555" loading="lazy" decoding="async"></p>',
		esc_attr( $align ),
		esc_url( $src ),
		esc_attr( $alt )
	);
}

/**
 * Social icon links.
 *
 * @return string
 */
function ts_social_links() {
	$items = '';
	foreach ( ts_social_networks() as $key => $label ) {
		$url = (string) ts_mod( 'ts_social_' . $key );
		if ( ! $url ) {
			continue;
		}
		$items .= sprintf(
			'<li><a href="%1$s" target="_blank" rel="noopener me">%2$s<span class="screen-reader-text">%3$s</span></a></li>',
			esc_url( $url ),
			ts_get_icon( 'x' === $key ? 'x-social' : $key, array( 'size' => 16 ) ),
			esc_html( $label )
		);
	}
	return $items ? '<ul class="ts-social" role="list">' . $items . '</ul>' : '';
}

/* -------------------------------------------------------------------------
 * Projects (category pages, Figma "TS — Campaigns" etc.)
 * ---------------------------------------------------------------------- */

/**
 * Project-list query.
 *
 * @param array $args category (slug list), limit, featured, exclude.
 * @return WP_Post[]
 */
function ts_get_projects( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'category' => '',
			'limit'    => 0,
			'featured' => false,
			'exclude'  => array(),
		)
	);
	$query = array(
		'post_type'      => 'project',
		'post_status'    => 'publish',
		'posts_per_page' => $args['limit'] > 0 ? (int) $args['limit'] : 100,
		'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		'no_found_rows'  => true,
		'post__not_in'   => array_map( 'absint', (array) $args['exclude'] ),
	);
	if ( $args['category'] ) {
		$query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'project_category',
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_title', explode( ',', $args['category'] ) ),
			),
		);
	}
	if ( $args['featured'] ) {
		$query['meta_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'   => '_ts_featured',
				'value' => '1',
			),
		);
	}
	return get_posts( apply_filters( 'ts_projects_query_args', $query, $args ) );
}

/**
 * Share links for a project (Figma: four icons under the details).
 *
 * @param int $post_id Post ID.
 * @return string
 */
function ts_share_links( $post_id ) {
	$url   = rawurlencode( get_permalink( $post_id ) );
	$title = rawurlencode( get_the_title( $post_id ) );
	$links = array(
		array( 'facebook', __( 'Share on Facebook', 'typespace' ), 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		array( 'x-social', __( 'Share on X', 'typespace' ), 'https://x.com/intent/post?url=' . $url . '&text=' . $title ),
		array( 'linkedin', __( 'Share on LinkedIn', 'typespace' ), 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
	);
	$html = '<ul class="ts-share" role="list">';
	foreach ( $links as $link ) {
		$html .= sprintf( '<li><a href="%1$s" target="_blank" rel="noopener">%2$s<span class="screen-reader-text">%3$s</span></a></li>', esc_url( $link[2] ), ts_get_icon( $link[0], array( 'size' => 16 ) ), esc_html( $link[1] ) );
	}
	$html .= sprintf(
		'<li><a href="%1$s" data-ts-copy>%2$s<span class="screen-reader-text">%3$s</span></a></li>',
		esc_url( get_permalink( $post_id ) ),
		ts_get_icon( 'link', array( 'size' => 16 ) ),
		esc_html__( 'Copy link', 'typespace' )
	);
	return $html . '</ul>';
}

/**
 * Image grid for a project, in the order the images were added. Large or landscape
 * images (600px+ wide or wider than 1.4:1) take the full row, the rest sit two per row,
 * which reproduces the Figma blocks (one wide image, then pairs).
 *
 * @param int[] $ids   Attachment IDs.
 * @param bool  $eager Load the first image eagerly.
 * @return string
 */
function ts_image_group( $ids, $eager = false ) {
	$ids = array_values( array_filter( array_map( 'intval', (array) $ids ) ) );
	if ( ! $ids ) {
		return '';
	}
	$html = '<div class="ts-imgs ts-imgs--flow" data-ts-lightbox-group>';
	foreach ( $ids as $i => $id ) {
		$meta  = wp_get_attachment_metadata( $id );
		$w     = ! empty( $meta['width'] ) ? (int) $meta['width'] : 0;
		$h     = ! empty( $meta['height'] ) ? (int) $meta['height'] : 0;
		$wide  = $w && $h && ( $w >= 600 || ( $w / $h ) >= 1.4 );
		$style = $w && $h ? sprintf( ' style="aspect-ratio:%d/%d"', $w, $h ) : '';
		$html .= sprintf(
			'<a class="ts-imgs__item%1$s" href="%2$s" data-ts-lightbox%4$s>%3$s</a>',
			$wide ? ' ts-imgs__item--wide' : '',
			esc_url( wp_get_attachment_image_url( $id, 'full' ) ),
			ts_image(
				$id,
				'large',
				array(
					'sizes'   => $wide ? '(max-width: 900px) 100vw, 813px' : '(max-width: 600px) 100vw, 402px',
					'loading' => $eager && 0 === $i ? 'eager' : 'lazy',
				)
			),
			$style
		);
	}
	return $html . '</div>';
}

/**
 * Project showcase block: details on the left, image groups and story on the right.
 * Used on category pages, the work archive and the top of each project page.
 *
 * @param WP_Post $project Project.
 * @param array   $args    level (h1|h2), eager (bool), link_title (bool).
 * @return string
 */
function ts_project_showcase( $project, $args = array() ) {
	$args    = wp_parse_args(
		$args,
		array(
			'level'      => 'h2',
			'eager'      => false,
			'link_title' => true,
		)
	);
	$id      = $project->ID;
	$level   = in_array( $args['level'], array( 'h1', 'h2', 'h3' ), true ) ? $args['level'] : 'h2';
	$images  = ts_project_gallery_ids( $id );
	$thumb   = ts_project_thumbnail_id( $id );
	if ( ! $images && $thumb ) {
		$images = array( $thumb );
	}
	$details = array(
		__( 'Client', 'typespace' ) => ts_project_meta( $id, 'client' ),
		__( 'Year', 'typespace' )   => ts_project_meta( $id, 'year' ),
		__( 'Author', 'typespace' ) => ts_project_meta( $id, 'author' ),
	);
	$heading = ts_project_meta( $id, 'story_heading' );
	$story   = ts_project_meta( $id, 'story_text' );
	$ext     = ts_project_meta( $id, 'external_url' );
	ob_start();
	?>
	<article class="ts-showcase" id="project-<?php echo (int) $id; ?>">
		<div class="ts-showcase__info">
			<div class="ts-showcase__sticky">
				<<?php echo esc_html( $level ); ?> class="ts-showcase__title">
					<?php if ( $args['link_title'] ) : ?>
						<a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a>
					<?php else : ?>
						<?php echo esc_html( get_the_title( $id ) ); ?>
					<?php endif; ?>
				</<?php echo esc_html( $level ); ?>>
				<?php $desc = ts_project_meta( $id, 'short_description' ); ?>
				<?php if ( $desc ) : ?>
					<p class="ts-showcase__desc"><?php echo esc_html( $desc ); ?></p>
				<?php endif; ?>
				<?php $services = ts_project_services( $id ); ?>
				<?php if ( $services ) : ?>
					<div class="ts-showcase__services">
						<<?php echo 'h1' === $level ? 'h2' : 'h3'; ?> class="ts-showcase__services-title"><?php esc_html_e( 'Services', 'typespace' ); ?></<?php echo 'h1' === $level ? 'h2' : 'h3'; ?>>
						<p><?php echo esc_html( implode( ' | ', $services ) ); ?></p>
					</div>
				<?php endif; ?>
				<?php if ( array_filter( $details ) ) : ?>
					<dl class="ts-showcase__meta">
						<?php foreach ( $details as $label => $value ) : ?>
							<?php if ( $value ) : ?>
								<div><dt><?php echo esc_html( $label ); ?></dt><dd><?php echo esc_html( $value ); ?></dd></div>
							<?php endif; ?>
						<?php endforeach; ?>
					</dl>
				<?php endif; ?>
				<?php if ( $ext ) : ?>
					<a class="ts-text-link" href="<?php echo esc_url( $ext ); ?>" target="_blank" rel="noopener"><?php echo esc_html( ts_project_meta( $id, 'external_label' ) ? ts_project_meta( $id, 'external_label' ) : __( 'Visit live site', 'typespace' ) ); ?><?php echo ts_get_icon( 'arrow-up-right', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
				<?php endif; ?>
				<?php echo ts_share_links( $id ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
		<div class="ts-showcase__media">
			<?php
			echo ts_image_group( $images, $args['eager'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			if ( $heading || $story ) :
				?>
				<div class="ts-showcase__story">
					<?php if ( $heading ) : ?>
						<h3 class="ts-showcase__story-title"><?php echo esc_html( $heading ); ?></h3>
					<?php endif; ?>
					<?php if ( $story ) : ?>
						<div class="ts-showcase__story-text"><?php echo ts_richtext( $story ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php endif; ?>
				</div>
				<?php
			endif;
			?>
		</div>
	</article>
	<?php
	return (string) ob_get_clean();
}

/**
 * Page header used on category / archive pages (Figma: centred title + breadcrumb).
 *
 * @param string  $title  Title.
 * @param array[] $crumbs Each [label, url|null].
 * @param string  $tag    Heading tag.
 */
function ts_page_heading( $title, $crumbs = array(), $tag = 'h1' ) {
	?>
	<header class="ts-page-head">
		<<?php echo esc_html( $tag ); ?> class="ts-page-head__title"><?php echo esc_html( $title ); ?></<?php echo esc_html( $tag ); ?>>
		<?php if ( $crumbs ) : ?>
			<nav class="ts-crumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'typespace' ); ?>">
				<ol role="list">
					<?php foreach ( $crumbs as $i => $crumb ) : ?>
						<li>
							<?php if ( ! empty( $crumb[1] ) ) : ?>
								<a href="<?php echo esc_url( $crumb[1] ); ?>"><?php echo esc_html( $crumb[0] ); ?></a>
							<?php else : ?>
								<span aria-current="page"><?php echo esc_html( $crumb[0] ); ?></span>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ol>
			</nav>
		<?php endif; ?>
	</header>
	<?php
}

/**
 * Project card (related projects).
 *
 * @param WP_Post $project Project.
 * @return string
 */
function ts_project_card( $project ) {
	$id    = $project->ID;
	$thumb = ts_project_thumbnail_id( $id );
	$meta  = array_filter( array( ts_project_category_label( $id ), ts_project_meta( $id, 'year' ) ) );
	ob_start();
	?>
	<article class="ts-card">
		<a class="ts-card__link" href="<?php echo esc_url( get_permalink( $id ) ); ?>">
			<span class="ts-card__media"><?php echo $thumb ? ts_image( $thumb, 'ts-4x3', array( 'sizes' => '(max-width: 767px) 100vw, 270px', 'alt' => '' ) ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<?php if ( $meta ) : ?>
				<span class="ts-card__meta"><?php echo esc_html( implode( ' · ', $meta ) ); ?></span>
			<?php endif; ?>
			<span class="ts-card__title"><?php echo esc_html( get_the_title( $id ) ); ?><?php echo ts_get_icon( 'arrow-up-right', array( 'size' => 14 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
		</a>
	</article>
	<?php
	return (string) ob_get_clean();
}

/**
 * Grid of project cards.
 *
 * @param WP_Post[] $projects Projects.
 * @return string
 */
function ts_project_grid( $projects ) {
	if ( ! $projects ) {
		return '';
	}
	$html = '<ul class="ts-card-grid" role="list">';
	foreach ( $projects as $project ) {
		$html .= '<li>' . ts_project_card( $project ) . '</li>';
	}
	return $html . '</ul>';
}

/**
 * Which Figma layout the current view uses: "shell" (phone card + column) or "wide".
 *
 * @return string
 */
function ts_layout() {
	$layout = 'shell';
	if ( is_post_type_archive( 'project' ) || is_tax( 'project_category' ) || is_singular( 'project' ) || is_404() ) {
		$layout = 'wide';
	}
	if ( is_page_template( 'page-templates/full-width.php' ) ) {
		$layout = 'wide';
	}
	return apply_filters( 'ts_layout', $layout );
}

/**
 * Categories shown with the full-width "results" layout from the Figma
 * Performances and Film & Motion pages.
 *
 * @return string[] Category slugs.
 */
function ts_wide_layout_categories() {
	return (array) apply_filters( 'ts_wide_layout_categories', array( 'performance', 'film-motion' ) );
}

/**
 * Parse "Label: Value" lines into stat groups (blank line = new group).
 *
 * @param string $text Story text.
 * @return array[] Groups of [label, value].
 */
function ts_parse_stat_groups( $text ) {
	$groups = array();
	foreach ( preg_split( '/\R\s*\R/', trim( (string) $text ) ) as $block ) {
		$group = array();
		foreach ( preg_split( '/\R/', $block ) as $line ) {
			$parts = array_map( 'trim', explode( ':', $line, 2 ) );
			if ( 2 === count( $parts ) && '' !== $parts[0] ) {
				$group[] = $parts;
			}
		}
		if ( $group ) {
			$groups[] = $group;
		}
	}
	return $groups;
}

/**
 * Stat cards (label above value).
 *
 * @param array[] $group [label, value] pairs.
 * @return string
 */
function ts_stat_cards( $group ) {
	if ( ! $group ) {
		return '';
	}
	$html = '<dl class="ts-statcards" style="--ts-cols:' . count( $group ) . '">';
	foreach ( $group as $stat ) {
		$html .= '<div class="ts-statcard"><dt>' . esc_html( $stat[0] ) . '</dt><dd>' . esc_html( $stat[1] ) . '</dd></div>';
	}
	return $html . '</dl>';
}

/**
 * Full-width project block (Figma Performances / Film & Motion): title and
 * summary across the page, channel pills, then a portrait + landscape row with
 * results under the landscape image, and wide images with their own results.
 *
 * @param WP_Post $project Project.
 * @param array   $args    eager (bool).
 * @return string
 */
function ts_project_showcase_wide( $project, $args = array() ) {
	$id     = $project->ID;
	$images = ts_project_gallery_ids( $id );
	$pills  = ts_project_services( $id );
	$stats  = ts_parse_stat_groups( ts_project_meta( $id, 'story_text' ) );
	$desc   = ts_project_meta( $id, 'short_description' );
	$eager  = ! empty( $args['eager'] );

	$shape = static function ( $img ) {
		$meta = wp_get_attachment_metadata( $img );
		if ( empty( $meta['width'] ) || empty( $meta['height'] ) ) {
			return 'landscape';
		}
		$r = $meta['width'] / $meta['height'];
		return $r < 1 ? 'portrait' : ( $r > 2.2 || $meta['width'] > 1100 ? 'full' : 'landscape' );
	};
	$img_html = static function ( $img, $class, $first ) use ( $eager ) {
		return sprintf(
			'<a class="ts-wide__img %1$s" href="%2$s" data-ts-lightbox>%3$s</a>',
			esc_attr( $class ),
			esc_url( wp_get_attachment_image_url( $img, 'full' ) ),
			ts_image(
				$img,
				'large',
				array(
					'sizes'   => '(max-width: 900px) 100vw, 916px',
					'loading' => $eager && $first ? 'eager' : 'lazy',
				)
			)
		);
	};

	ob_start();
	?>
	<article class="ts-showcase ts-showcase--wide" id="project-<?php echo (int) $id; ?>">
		<h2 class="ts-showcase__title"><a href="<?php echo esc_url( get_permalink( $id ) ); ?>"><?php echo esc_html( get_the_title( $id ) ); ?></a></h2>
		<?php if ( $desc ) : ?>
			<p class="ts-showcase__desc"><?php echo esc_html( $desc ); ?></p>
		<?php endif; ?>
		<?php if ( $pills ) : ?>
			<ul class="ts-wide__pills" role="list" style="--ts-cols:<?php echo (int) count( $pills ); ?>">
				<?php foreach ( $pills as $pill ) : ?>
					<li><?php echo esc_html( $pill ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
		<div class="ts-wide" data-ts-lightbox-group>
			<?php
			$i     = 0;
			$count = count( $images );
			$group = 0;
			while ( $i < $count ) {
				$s = $shape( $images[ $i ] );
				if ( 'portrait' === $s && isset( $images[ $i + 1 ] ) && 'landscape' === $shape( $images[ $i + 1 ] ) ) {
					echo '<div class="ts-wide__row ts-wide__row--split">';
					echo $img_html( $images[ $i ], 'ts-wide__img--portrait', 0 === $i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo '<div class="ts-wide__side">';
					echo $img_html( $images[ $i + 1 ], 'ts-wide__img--landscape', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo ts_stat_cards( isset( $stats[ $group ] ) ? $stats[ $group ] : array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					echo '</div></div>';
					++$group;
					$i += 2;
					continue;
				}
				if ( 'portrait' === $s ) {
					echo '<div class="ts-wide__row ts-wide__row--portraits">';
					while ( $i < $count && 'portrait' === $shape( $images[ $i ] ) ) {
						echo $img_html( $images[ $i ], 'ts-wide__img--portrait', 0 === $i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						++$i;
					}
					echo '</div>';
					continue;
				}
				echo '<div class="ts-wide__row">';
				echo $img_html( $images[ $i ], 'ts-wide__img--full', 0 === $i ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo ts_stat_cards( isset( $stats[ $group ] ) ? $stats[ $group ] : array() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</div>';
				++$group;
				++$i;
			}
			?>
		</div>
	</article>
	<?php
	return (string) ob_get_clean();
}
