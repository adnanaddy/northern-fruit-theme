<?php
/**
 * The contact form: validates, stops spam, emails the office and keeps a copy under Messages,
 * so nothing is lost if email delivery fails.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

/** Topics a visitor can pick. */
function nf_contact_topics(): array {
	return array(
		'Buying fruit'          => 'Buying fruit',
		'Growing with Northern' => 'Growing with us',
		'Jobs'                  => 'Jobs',
		'Something else'        => 'Something else',
	);
}

add_action(
	'init',
	function (): void {
		register_post_type(
			'nf_message',
			array(
				'labels'          => array(
					'name'          => 'Messages',
					'singular_name' => 'Message',
					'edit_item'     => 'Message',
					'search_items'  => 'Search messages',
					'not_found'     => 'No messages yet.',
				),
				'public'          => false,
				'show_ui'         => true,
				'show_in_menu'    => true,
				'show_in_rest'    => false,
				'menu_icon'       => 'dashicons-email-alt',
				'menu_position'   => 22,
				'supports'        => array( 'title' ),
				'capability_type' => 'post',
				'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
				'map_meta_cap'    => true,
				'rewrite'         => false,
			)
		);
	}
);

/** Only editors and admins see Messages. */
add_action(
	'admin_menu',
	function (): void {
		if ( ! current_user_can( 'edit_others_posts' ) ) {
			remove_menu_page( 'edit.php?post_type=nf_message' );
		}
	}
);

add_action(
	'add_meta_boxes_nf_message',
	function (): void {
		add_meta_box( 'nf_message_body', 'Message', 'nf_message_meta_box', 'nf_message', 'normal', 'high' );
	}
);

/** Read-only view of a message. */
function nf_message_meta_box( WP_Post $post ): void {
	if ( ! current_user_can( 'edit_others_posts' ) ) {
		return;
	}
	$rows = array(
		'Topic'   => get_post_meta( $post->ID, '_nf_topic', true ),
		'Name'    => get_post_meta( $post->ID, '_nf_name', true ),
		'Company' => get_post_meta( $post->ID, '_nf_company', true ),
		'Email'   => get_post_meta( $post->ID, '_nf_email', true ),
		'Phone'   => get_post_meta( $post->ID, '_nf_phone', true ),
		'Page'    => get_post_meta( $post->ID, '_nf_page', true ),
		'Emailed' => get_post_meta( $post->ID, '_nf_mailed', true ) ? 'Yes' : 'No, email delivery failed. Reply from here.',
	);
	echo '<table class="widefat striped"><tbody>';
	foreach ( $rows as $label => $value ) {
		if ( '' === (string) $value ) {
			continue;
		}
		if ( 'Email' === $label ) {
			$value = '<a href="mailto:' . esc_attr( (string) $value ) . '">' . esc_html( (string) $value ) . '</a>';
		} else {
			$value = esc_html( (string) $value );
		}
		echo '<tr><th style="width:120px">' . esc_html( $label ) . '</th><td>' . $value . '</td></tr>'; // phpcs:ignore -- escaped above.
	}
	echo '</tbody></table>';
	echo '<div style="margin-top:16px;white-space:pre-wrap;font-size:14px;line-height:1.6">' . esc_html( $post->post_content ) . '</div>';
}

add_filter(
	'manage_nf_message_posts_columns',
	function ( array $columns ): array {
		return array(
			'cb'       => $columns['cb'] ?? '',
			'title'    => 'From',
			'nf_topic' => 'Topic',
			'nf_email' => 'Email',
			'date'     => 'Received',
		);
	}
);

add_action(
	'manage_nf_message_posts_custom_column',
	function ( string $column, int $post_id ): void {
		if ( 'nf_topic' === $column ) {
			echo esc_html( (string) get_post_meta( $post_id, '_nf_topic', true ) );
		} elseif ( 'nf_email' === $column ) {
			echo esc_html( (string) get_post_meta( $post_id, '_nf_email', true ) );
		}
	},
	10,
	2
);

/**
 * Visitor IP, used only to rate-limit the form (hashed into a transient key, never saved).
 * Behind a proxy or CDN every visitor can share one REMOTE_ADDR, so the per-IP limit is generous
 * and hosts can supply the real client IP through the 'nf_contact_client_ip' filter.
 */
function nf_contact_ip(): string {
	$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	return (string) apply_filters( 'nf_contact_client_ip', $ip );
}

/** A posted field as a trimmed string; arrays and other types count as empty. */
function nf_post_str( string $key ): string {
	$value = $_POST[ $key ] ?? ''; // phpcs:ignore WordPress.Security.NonceVerification -- checked in the handler.
	return is_string( $value ) ? trim( wp_unslash( $value ) ) : '';
}

/**
 * Count a send against a rate-limit bucket. Returns false when the bucket is full.
 */
function nf_contact_rate_ok( string $bucket, int $max ): bool {
	$key = 'nf_cf_' . md5( $bucket . wp_salt( 'nonce' ) );
	return (int) get_transient( $key ) < $max;
}

/** Record a send in a rate-limit bucket. */
function nf_contact_rate_hit( string $bucket ): void {
	$key = 'nf_cf_' . md5( $bucket . wp_salt( 'nonce' ) );
	set_transient( $key, (int) get_transient( $key ) + 1, HOUR_IN_SECONDS );
}

/**
 * Validate a submission.
 *
 * @param array<string, string> $data
 * @return array<string, string> Field => error message.
 */
function nf_contact_validate( array $data ): array {
	$errors = array();
	if ( '' === $data['name'] ) {
		$errors['name'] = 'Enter your name so we know who to reply to.';
	}
	if ( '' === $data['email'] ) {
		$errors['email'] = 'Enter your email address.';
	} elseif ( ! is_email( $data['email'] ) || sanitize_email( $data['email'] ) !== $data['email'] ) {
		$errors['email'] = 'Check the email address. It should look like name@company.com.';
	}
	if ( '' === $data['message'] ) {
		$errors['message'] = 'Write a short message.';
	} elseif ( mb_strlen( $data['message'] ) < 10 ) {
		$errors['message'] = 'Add a little more detail so we can help.';
	}
	if ( ! array_key_exists( $data['topic'], nf_contact_topics() ) ) {
		$errors['topic'] = 'Pick what your message is about.';
	}
	return $errors;
}

/** Handle a form post (logged in or not). */
function nf_contact_handle(): void {
	$return = wp_validate_redirect( esc_url_raw( nf_post_str( 'nf_return' ) ), home_url( '/' ) );
	$return = remove_query_arg( array( 'nf_sent', 'nf_ct' ), $return );

	$go = function ( array $args ) use ( $return ): void {
		wp_safe_redirect( add_query_arg( $args, $return ) . '#contact-form' );
		exit;
	};

	// Bots fill the hidden field or post instantly; act as if it worked and keep nothing.
	$honeypot = nf_post_str( 'nf_website' );
	$started  = (int) nf_post_str( 'nf_ts' );
	if ( '' !== $honeypot || ( $started && time() - $started < 3 ) ) {
		$go( array( 'nf_sent' => 1 ) );
	}

	// The email stays as typed (minus tags) so a mistake can be shown back to the visitor.
	$data = array(
		'topic'   => sanitize_text_field( nf_post_str( 'nf_topic' ) ),
		'name'    => mb_substr( sanitize_text_field( nf_post_str( 'nf_name' ) ), 0, 100 ),
		'company' => mb_substr( sanitize_text_field( nf_post_str( 'nf_company' ) ), 0, 120 ),
		'email'   => mb_substr( sanitize_text_field( nf_post_str( 'nf_email' ) ), 0, 190 ),
		'phone'   => mb_substr( sanitize_text_field( nf_post_str( 'nf_phone' ) ), 0, 40 ),
		'message' => mb_substr( sanitize_textarea_field( nf_post_str( 'nf_message' ) ), 0, 5000 ),
	);

	$errors = nf_contact_validate( $data );

	if ( ! wp_verify_nonce( sanitize_key( nf_post_str( 'nf_contact_nonce' ) ), 'nf_contact' ) ) {
		$errors['form'] = 'This page was open too long and the form expired. Please send it again.';
	}

	$ip_bucket    = 'ip|' . nf_contact_ip();
	$email_bucket = 'email|' . strtolower( $data['email'] );
	$ip_max       = (int) apply_filters( 'nf_contact_ip_limit', 30 );
	if ( ! nf_contact_rate_ok( $email_bucket, 5 ) || ! nf_contact_rate_ok( $ip_bucket, $ip_max ) ) {
		$errors['form'] = 'You have sent several messages in the last hour. Please call the office instead.';
	}

	if ( $errors ) {
		$token = strtolower( wp_generate_password( 20, false ) );
		set_transient( 'nf_ct_' . $token, array( 'errors' => $errors, 'data' => $data ), 10 * MINUTE_IN_SECONDS );
		$go( array( 'nf_ct' => $token ) );
	}

	nf_contact_rate_hit( $ip_bucket );
	nf_contact_rate_hit( $email_bucket );
	$data['email'] = sanitize_email( $data['email'] );

	$page = sanitize_text_field( nf_post_str( 'nf_page' ) );

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'nf_message',
			'post_status'  => 'private',
			'post_title'   => $data['name'] . ( $data['company'] ? ', ' . $data['company'] : '' ),
			'post_content' => $data['message'],
		)
	);
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		foreach ( array( 'topic', 'name', 'company', 'email', 'phone' ) as $field ) {
			update_post_meta( $post_id, '_nf_' . $field, $data[ $field ] );
		}
		update_post_meta( $post_id, '_nf_page', $page );
	}

	$to = nf_get( 'contact_email' );
	$to = $to ? $to : (string) get_option( 'admin_email' );

	$lines   = array( 'Topic: ' . $data['topic'], 'Name: ' . $data['name'] );
	$lines[] = $data['company'] ? 'Company: ' . $data['company'] : null;
	$lines[] = 'Email: ' . $data['email'];
	$lines[] = $data['phone'] ? 'Phone: ' . $data['phone'] : null;
	$lines[] = $page ? 'Sent from: ' . $page : null;
	array_push( $lines, '', $data['message'], '', 'Reply to this email to answer ' . $data['name'] . ' directly.' );
	$body    = implode( "\n", array_filter( $lines, fn( $line ) => null !== $line ) );
	$subject = sprintf( 'Website message: %s from %s', $data['topic'], $data['name'] );
	$reply   = str_replace( array( "\r", "\n", '"', '<', '>' ), '', $data['name'] );
	$headers = array( 'Reply-To: "' . $reply . '" <' . $data['email'] . '>' );

	$mailed = wp_mail( $to, $subject, $body, $headers );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_nf_mailed', $mailed ? 1 : 0 );
	}

	$go( array( 'nf_sent' => 1 ) );
}
add_action( 'admin_post_nopriv_nf_contact', 'nf_contact_handle' );
add_action( 'admin_post_nf_contact', 'nf_contact_handle' );

/**
 * The state to show after a redirect: errors and the visitor's text, or the sent message.
 *
 * @return array{sent: bool, errors: array<string, string>, data: array<string, string>}
 */
function nf_contact_state(): array {
	$state = array(
		'sent'   => isset( $_GET['nf_sent'] ), // phpcs:ignore WordPress.Security.NonceVerification
		'errors' => array(),
		'data'   => array(),
	);
	$raw   = $_GET['nf_ct'] ?? ''; // phpcs:ignore WordPress.Security.NonceVerification
	$token = is_string( $raw ) ? sanitize_key( wp_unslash( $raw ) ) : '';
	if ( $token ) {
		$saved = get_transient( 'nf_ct_' . $token );
		if ( is_array( $saved ) ) {
			$state['errors'] = (array) ( $saved['errors'] ?? array() );
			$state['data']   = (array) ( $saved['data'] ?? array() );
		}
	}
	return $state;
}
