<?php
/**
 * The "Become a grower" form: same safeguards as the contact form (nonce, honeypot, timing,
 * rate limits), emails the office and keeps a copy under Messages.
 *
 * @package Northern
 */

defined( 'ABSPATH' ) || exit;

/** Fruit a grower can pick. */
function nf_grower_crops(): array {
	return array( 'Apples', 'Cherries', 'Pears', 'Other fruit' );
}

/**
 * Validate a grower submission.
 *
 * @param array<string, mixed> $data
 * @return array<string, string>
 */
function nf_grower_validate( array $data ): array {
	$errors = array();
	if ( '' === $data['name'] ) {
		$errors['name'] = 'Enter your name.';
	}
	$digits = preg_replace( '/\D+/', '', (string) $data['phone'] );
	if ( '' === $data['phone'] ) {
		$errors['phone'] = 'Enter a phone number so we can call you.';
	} elseif ( strlen( (string) $digits ) < 10 ) {
		$errors['phone'] = 'Check the phone number. It needs at least 10 digits.';
	}
	if ( '' !== $data['email'] && ( ! is_email( $data['email'] ) || sanitize_email( $data['email'] ) !== $data['email'] ) ) {
		$errors['email'] = 'Check the email address. It should look like name@company.com.';
	}
	if ( '' === $data['where'] ) {
		$errors['where'] = 'Tell us roughly where your orchard is.';
	}
	if ( ! $data['crops'] ) {
		$errors['crops'] = 'Pick at least one fruit.';
	}
	return $errors;
}

/** Handle a grower form post. */
function nf_grower_handle(): void {
	$return = wp_validate_redirect( esc_url_raw( nf_post_str( 'nf_return' ) ), home_url( '/' ) );
	$return = remove_query_arg( array( 'nf_gsent', 'nf_gct' ), $return );
	$go     = function ( array $args ) use ( $return ): void {
		wp_safe_redirect( add_query_arg( $args, $return ) . '#grower-form' );
		exit;
	};

	$started = (int) nf_post_str( 'nf_ts' );
	if ( '' !== nf_post_str( 'nf_website' ) || ( $started && time() - $started < 3 ) ) {
		$go( array( 'nf_gsent' => 1 ) );
	}

	$raw_crops = $_POST['nf_g_crops'] ?? array(); // phpcs:ignore WordPress.Security.NonceVerification -- checked below.
	$crops     = is_array( $raw_crops ) ? array_filter( $raw_crops, 'is_string' ) : array();
	$crops     = array_values( array_intersect( nf_grower_crops(), array_map( 'sanitize_text_field', array_map( 'wp_unslash', $crops ) ) ) );

	$data = array(
		'name'    => mb_substr( sanitize_text_field( nf_post_str( 'nf_g_name' ) ), 0, 100 ),
		'phone'   => mb_substr( sanitize_text_field( nf_post_str( 'nf_g_phone' ) ), 0, 40 ),
		'email'   => mb_substr( sanitize_text_field( nf_post_str( 'nf_g_email' ) ), 0, 190 ),
		'where'   => mb_substr( sanitize_text_field( nf_post_str( 'nf_g_where' ) ), 0, 160 ),
		'crops'   => $crops,
		'acres'   => mb_substr( sanitize_text_field( nf_post_str( 'nf_g_acres' ) ), 0, 40 ),
		'now'     => mb_substr( sanitize_text_field( nf_post_str( 'nf_g_now' ) ), 0, 120 ),
		'message' => mb_substr( sanitize_textarea_field( nf_post_str( 'nf_g_message' ) ), 0, 3000 ),
	);

	$errors = nf_grower_validate( $data );
	if ( ! wp_verify_nonce( sanitize_key( nf_post_str( 'nf_grower_nonce' ) ), 'nf_grower' ) ) {
		$errors['form'] = 'This page was open too long and the form expired. Please send it again.';
	}
	$ip_bucket    = 'ip|' . nf_contact_ip();
	$phone_bucket = 'gphone|' . preg_replace( '/\D+/', '', $data['phone'] );
	if ( ! nf_contact_rate_ok( $phone_bucket, 3 ) || ! nf_contact_rate_ok( $ip_bucket, (int) apply_filters( 'nf_contact_ip_limit', 30 ) ) ) {
		$errors['form'] = 'You have sent this several times in the last hour. Please call the office instead.';
	}

	if ( $errors ) {
		$token = strtolower( wp_generate_password( 20, false ) );
		set_transient( 'nf_gct_' . $token, array( 'errors' => $errors, 'data' => $data ), 10 * MINUTE_IN_SECONDS );
		$go( array( 'nf_gct' => $token ) );
	}

	nf_contact_rate_hit( $ip_bucket );
	nf_contact_rate_hit( $phone_bucket );
	$data['email'] = sanitize_email( $data['email'] );

	$lines   = array( 'New grower interest', '', 'Name: ' . $data['name'], 'Phone: ' . $data['phone'] );
	$lines[] = $data['email'] ? 'Email: ' . $data['email'] : null;
	$lines[] = 'Orchard: ' . $data['where'];
	$lines[] = 'Grows: ' . implode( ', ', $data['crops'] );
	$lines[] = $data['acres'] ? 'Acres: ' . $data['acres'] : null;
	$lines[] = $data['now'] ? 'Packs with now: ' . $data['now'] : null;
	if ( $data['message'] ) {
		array_push( $lines, '', $data['message'] );
	}
	$body = implode( "\n", array_filter( $lines, fn( $line ) => null !== $line ) );

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'nf_message',
			'post_status'  => 'private',
			'post_title'   => 'Grower: ' . $data['name'],
			'post_content' => $body,
		)
	);
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_nf_topic', 'Grower interest' );
		update_post_meta( $post_id, '_nf_name', $data['name'] );
		update_post_meta( $post_id, '_nf_email', $data['email'] );
		update_post_meta( $post_id, '_nf_phone', $data['phone'] );
		update_post_meta( $post_id, '_nf_page', 'Become a grower' );
	}

	$to      = nf_get( 'contact_email' );
	$to      = $to ? $to : (string) get_option( 'admin_email' );
	$headers = array();
	if ( $data['email'] ) {
		$headers[] = 'Reply-To: "' . str_replace( array( "\r", "\n", '"', '<', '>' ), '', $data['name'] ) . '" <' . $data['email'] . '>';
	}
	$mailed = wp_mail( $to, 'Website: new grower interest from ' . $data['name'], $body . "\n\nCall them back at " . $data['phone'] . '.', $headers );
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_nf_mailed', $mailed ? 1 : 0 );
	}

	$go( array( 'nf_gsent' => 1 ) );
}
add_action( 'admin_post_nopriv_nf_grower', 'nf_grower_handle' );
add_action( 'admin_post_nf_grower', 'nf_grower_handle' );

/**
 * State after a redirect: sent, or errors with the grower's own text.
 *
 * @return array{sent: bool, errors: array<string, string>, data: array<string, mixed>}
 */
function nf_grower_state(): array {
	$state = array(
		'sent'   => isset( $_GET['nf_gsent'] ), // phpcs:ignore WordPress.Security.NonceVerification
		'errors' => array(),
		'data'   => array(),
	);
	$raw   = $_GET['nf_gct'] ?? ''; // phpcs:ignore WordPress.Security.NonceVerification
	$token = is_string( $raw ) ? sanitize_key( wp_unslash( $raw ) ) : '';
	if ( $token ) {
		$saved = get_transient( 'nf_gct_' . $token );
		if ( is_array( $saved ) ) {
			$state['errors'] = (array) ( $saved['errors'] ?? array() );
			$state['data']   = (array) ( $saved['data'] ?? array() );
		}
	}
	return $state;
}
