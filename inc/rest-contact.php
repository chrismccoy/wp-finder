<?php
/**
 * Contact form endpoint.
 */

const WP_FINDER_CONTACT_MIN_SECONDS = 3;

const WP_FINDER_CONTACT_THROTTLE = 60;

/**
 * The subject categories offered by the form.
 */
function wp_finder_contact_subject_types() {
	return [
		'project' => __( 'Project inquiry', 'wp-finder' ),
		'writing' => __( 'Writing', 'wp-finder' ),
		'bug'     => __( 'Bug report', 'wp-finder' ),
		'other'   => __( 'Other', 'wp-finder' ),
	];
}

/**
 * Register the contact route.
 */
function wp_finder_register_rest_routes() {
	register_rest_route(
		'wp-finder/v1',
		'/contact',
		[
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'wp_finder_rest_contact',
			'permission_callback' => '__return_true',
			'args'                => [
				'from'    => [
					'required' => true,
					'type'     => 'string',
				],
				'name'    => [
					'required' => true,
					'type'     => 'string',
				],
				'message' => [
					'required' => true,
					'type'     => 'string',
				],
			],
		]
	);
}

/**
 * Handle a REST contact submission.
 */
function wp_finder_rest_contact( WP_REST_Request $request ) {
	$result = wp_finder_process_contact_submission( $request->get_params() );

	if ( is_wp_error( $result ) ) {
		return $result;
	}

	return rest_ensure_response(
		[
			'sent'    => true,
			'message' => __( 'Thanks — your message is on its way.', 'wp-finder' ),
		]
	);
}

/**
 * Handle a no-JavaScript contact submission.
 */
function wp_finder_handle_contact_post() {
	$redirect = wp_get_referer();
	$redirect = $redirect ? $redirect : home_url( '/' );

	$nonce = isset( $_POST['wp_finder_contact_nonce'] )
		? sanitize_text_field( wp_unslash( $_POST['wp_finder_contact_nonce'] ) )
		: '';

	if ( ! wp_verify_nonce( $nonce, 'wp_finder_contact' ) ) {
		wp_safe_redirect( add_query_arg( 'wp_finder_contact', 'expired', $redirect ) );
		exit;
	}

	$result = wp_finder_process_contact_submission( wp_unslash( $_POST ) );

	wp_safe_redirect(
		add_query_arg(
			'wp_finder_contact',
			is_wp_error( $result ) ? 'error' : 'sent',
			$redirect
		) . '#wp-finder-contact'
	);

	exit;
}

/**
 * Validate, sanitize, and deliver a contact submission.
 */
function wp_finder_process_contact_submission( $raw ) {
	$raw = (array) $raw;

	if ( '' !== trim( (string) ( $raw['website'] ?? '' ) ) ) {
		return new WP_Error(
			'wp_finder_contact_rejected',
			__( 'This submission could not be accepted.', 'wp-finder' ),
			[ 'status' => 400 ]
		);
	}

	$rendered_at = absint( $raw['rendered_at'] ?? 0 );

	if ( $rendered_at && ( time() - $rendered_at ) < WP_FINDER_CONTACT_MIN_SECONDS ) {
		return new WP_Error(
			'wp_finder_contact_too_fast',
			__( 'That was quick — please take another look and send again.', 'wp-finder' ),
			[ 'status' => 400 ]
		);
	}

	$throttle_key = 'wp_finder_contact_' . md5( wp_finder_contact_client_key() );

	if ( get_transient( $throttle_key ) ) {
		return new WP_Error(
			'wp_finder_contact_throttled',
			__( 'You just sent a message. Please wait a moment before sending another.', 'wp-finder' ),
			[ 'status' => 429 ]
		);
	}

	$from    = sanitize_email( (string) ( $raw['from'] ?? '' ) );
	$name    = sanitize_text_field( (string) ( $raw['name'] ?? '' ) );
	$message = sanitize_textarea_field( (string) ( $raw['message'] ?? '' ) );
	$subject = sanitize_text_field( (string) ( $raw['subject'] ?? '' ) );
	$budget  = sanitize_text_field( (string) ( $raw['budget'] ?? '' ) );
	$attach  = ! empty( $raw['attach_preferences'] );

	$types = wp_finder_contact_subject_types();
	$type  = sanitize_key( (string) ( $raw['subject_type'] ?? '' ) );
	$type  = isset( $types[ $type ] ) ? $type : 'other';

	$invalid = [];

	if ( ! is_email( $from ) ) {
		$invalid['from'] = __( 'Please enter a valid email address.', 'wp-finder' );
	}

	if ( '' === $name ) {
		$invalid['name'] = __( 'Please enter your name.', 'wp-finder' );
	}

	if ( '' === trim( $message ) ) {
		$invalid['message'] = __( 'Please enter a message.', 'wp-finder' );
	}

	if ( ! empty( $invalid ) ) {
		return new WP_Error(
			'wp_finder_contact_invalid',
			__( 'Some fields need attention.', 'wp-finder' ),
			[
				'status' => 400,
				'fields' => $invalid,
			]
		);
	}

	$to = get_theme_mod( 'wp_finder_contact_email', get_option( 'admin_email' ) );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );

	$mail_subject = sprintf(
		__( '[%1$s] %2$s: %3$s', 'wp-finder' ),
		get_bloginfo( 'name' ),
		$types[ $type ],
		'' !== $subject ? $subject : __( 'No subject', 'wp-finder' )
	);

	$lines = [
		sprintf(
			__( 'Name: %s', 'wp-finder' ),
			$name
		),
		sprintf(
			__( 'Email: %s', 'wp-finder' ),
			$from
		),
		sprintf(
			__( 'Category: %s', 'wp-finder' ),
			$types[ $type ]
		),
	];

	if ( '' !== $budget ) {
		$lines[] = sprintf(
			__( 'Budget: %s', 'wp-finder' ),
			$budget
		);
	}

	$lines[] = sprintf(
		__( 'Attach writing preferences: %s', 'wp-finder' ),
		$attach ? __( 'Yes', 'wp-finder' ) : __( 'No', 'wp-finder' )
	);

	$lines[] = '';
	$lines[] = $message;

	$headers = [
		'Content-Type: text/plain; charset=UTF-8',
		sprintf( 'Reply-To: %s <%s>', $name, $from ),
	];

	$sent = wp_mail( $to, $mail_subject, implode( "\n", $lines ), $headers );

	if ( ! $sent ) {
		return new WP_Error(
			'wp_finder_contact_undelivered',
			__( 'The message could not be sent. Please email directly instead.', 'wp-finder' ),
			[ 'status' => 500 ]
		);
	}

	set_transient( $throttle_key, 1, WP_FINDER_CONTACT_THROTTLE );

	return true;
}

/**
 * Identify the submitting client for rate limiting.
 */
function wp_finder_contact_client_key() {
	$ip = isset( $_SERVER['REMOTE_ADDR'] )
		? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) )
		: '';

	return '' !== $ip ? $ip : 'unknown';
}
