<?php
/**
 * Contact form from the Figma homepage ("Your Name *", "Email Address *",
 * "Project Description", "Send Message"). No plugin needed:
 * - messages are emailed with wp_mail() and also saved under Projects › Messages,
 *   so nothing is lost if the server cannot send mail;
 * - nonce, honeypot, minimum fill time and a per-visitor rate limit stop spam.
 *
 * @package Typespace
 */

defined( 'ABSPATH' ) || exit;

/**
 * Private "Messages" post type for received enquiries.
 */
function ts_register_message_type() {
	register_post_type(
		'ts_message',
		array(
			'labels'          => array(
				'name'          => __( 'Messages', 'typespace' ),
				'singular_name' => __( 'Message', 'typespace' ),
				'all_items'     => __( 'Messages', 'typespace' ),
				'edit_item'     => __( 'Message', 'typespace' ),
				'not_found'     => __( 'No messages yet.', 'typespace' ),
			),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'edit.php?post_type=project',
			'supports'        => array( 'title', 'editor' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'ts_register_message_type' );

/**
 * The form.
 *
 * @param string $heading Heading above the form (empty = Customizer).
 * @return string
 */
function ts_contact_block( $heading = '' ) {
	$heading = '' !== trim( (string) $heading ) ? $heading : (string) ts_mod( 'ts_contact_heading' );
	$email   = sanitize_email( (string) ts_mod( 'ts_contact_email' ) );
	$status  = isset( $_GET['ts_contact'] ) ? sanitize_key( wp_unslash( $_GET['ts_contact'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$uid     = wp_unique_id( 'ts-cf-' );
	global $wp;
	if ( is_front_page() ) {
		$return = home_url( '/' );
	} elseif ( is_singular() ) {
		$return = get_permalink();
	} else {
		$return = home_url( user_trailingslashit( $wp->request ) );
	}
	ob_start();
	?>
	<div class="ts-contact" id="contact">
		<?php if ( ts_mod( 'ts_contact_label' ) ) : ?>
			<p class="ts-pill-label"><?php echo ts_get_icon( 'send', array( 'size' => 16 ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php echo esc_html( ts_mod( 'ts_contact_label' ) ); ?></p>
		<?php endif; ?>
		<?php if ( $heading ) : ?>
			<h2 class="ts-contact__title"><?php echo esc_html( $heading ); ?></h2>
		<?php endif; ?>

		<?php if ( 'sent' === $status ) : ?>
			<p class="ts-contact__notice ts-contact__notice--ok" role="status"><?php echo esc_html( ts_mod( 'ts_contact_success' ) ); ?></p>
		<?php elseif ( in_array( $status, array( 'invalid', 'error', 'limit' ), true ) ) : ?>
			<p class="ts-contact__notice ts-contact__notice--error" role="alert">
				<?php
				if ( 'invalid' === $status ) {
					esc_html_e( 'Please add your name and a valid email address.', 'typespace' );
				} elseif ( 'limit' === $status ) {
					esc_html_e( 'Too many messages from this connection. Please try again later or email us directly.', 'typespace' );
				} else {
					esc_html_e( 'Sorry, the message could not be sent. Please email us directly.', 'typespace' );
				}
				?>
			</p>
		<?php endif; ?>

		<form class="ts-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="ts_contact">
			<input type="hidden" name="ts_return" value="<?php echo esc_url( $return ); ?>">
			<input type="hidden" name="ts_time" value="<?php echo esc_attr( (string) time() ); ?>">
			<?php wp_nonce_field( 'ts_contact', 'ts_contact_nonce' ); ?>
			<div class="ts-form__hp" aria-hidden="true">
				<label for="<?php echo esc_attr( $uid ); ?>-web">Website</label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-web" name="ts_website" tabindex="-1" autocomplete="off">
			</div>
			<p class="ts-field">
				<label for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Your Name *', 'typespace' ); ?></label>
				<input type="text" id="<?php echo esc_attr( $uid ); ?>-name" name="ts_name" required autocomplete="name" maxlength="120">
			</p>
			<p class="ts-field">
				<label for="<?php echo esc_attr( $uid ); ?>-email"><?php esc_html_e( 'Email Address *', 'typespace' ); ?></label>
				<input type="email" id="<?php echo esc_attr( $uid ); ?>-email" name="ts_email" required autocomplete="email" maxlength="190">
			</p>
			<p class="ts-field">
				<label for="<?php echo esc_attr( $uid ); ?>-msg"><?php esc_html_e( 'Project Description', 'typespace' ); ?></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-msg" name="ts_message" rows="1" maxlength="5000" data-ts-autogrow></textarea>
			</p>
			<div class="ts-form__footer">
				<button type="submit" class="ts-form__submit"><?php echo esc_html( ts_mod( 'ts_contact_button' ) ); ?></button>
				<?php if ( $email ) : ?>
					<a class="ts-form__email" href="<?php echo esc_url( 'mailto:' . $email ); ?>"><?php echo esc_html( $email ); ?></a>
				<?php endif; ?>
			</div>
		</form>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Handle a submission.
 */
function ts_handle_contact() {
	$return = isset( $_POST['ts_return'] ) ? esc_url_raw( wp_unslash( $_POST['ts_return'] ) ) : home_url( '/' );
	$return = wp_validate_redirect( $return, home_url( '/' ) );
	$go     = static function ( $status ) use ( $return ) {
		wp_safe_redirect( add_query_arg( 'ts_contact', $status, remove_query_arg( 'ts_contact', $return ) ) . '#contact' );
		exit;
	};

	if ( ! isset( $_POST['ts_contact_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ts_contact_nonce'] ) ), 'ts_contact' ) ) {
		$go( 'error' );
	}
	// Bots: honeypot filled or submitted faster than a human could type.
	$started = isset( $_POST['ts_time'] ) ? absint( $_POST['ts_time'] ) : 0;
	if ( ! empty( $_POST['ts_website'] ) || ( $started && time() - $started < 3 ) ) {
		$go( 'sent' );
	}

	$name    = isset( $_POST['ts_name'] ) ? sanitize_text_field( wp_unslash( $_POST['ts_name'] ) ) : '';
	$email   = isset( $_POST['ts_email'] ) ? sanitize_email( wp_unslash( $_POST['ts_email'] ) ) : '';
	$message = isset( $_POST['ts_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['ts_message'] ) ) : '';
	if ( '' === $name || ! is_email( $email ) ) {
		$go( 'invalid' );
	}

	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'ts_cf_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= (int) apply_filters( 'ts_contact_rate_limit', 5 ) ) {
		$go( 'limit' );
	}
	set_transient( $key, $hit + 1, HOUR_IN_SECONDS );

	$body = sprintf( "%s: %s\n%s: %s\n\n%s", __( 'Name', 'typespace' ), $name, __( 'Email', 'typespace' ), $email, $message );

	wp_insert_post(
		array(
			'post_type'    => 'ts_message',
			'post_status'  => 'private',
			/* translators: 1: name, 2: email. */
			'post_title'   => sprintf( __( '%1$s <%2$s>', 'typespace' ), $name, $email ),
			'post_content' => $body,
		)
	);

	$to = sanitize_email( (string) ts_mod( 'ts_contact_to' ) );
	if ( ! $to ) {
		$to = sanitize_email( (string) ts_mod( 'ts_contact_email' ) );
	}
	if ( ! $to ) {
		$to = get_option( 'admin_email' );
	}
	/* translators: %s: site name. */
	$subject = sprintf( __( 'New enquiry from %s', 'typespace' ), get_bloginfo( 'name' ) );
	$sent    = wp_mail( $to, $subject, $body, array( 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	// The message is stored either way; tell the visitor it arrived.
	do_action( 'ts_contact_received', $name, $email, $message, $sent );
	$go( 'sent' );
}
add_action( 'admin_post_nopriv_ts_contact', 'ts_handle_contact' );
add_action( 'admin_post_ts_contact', 'ts_handle_contact' );
