<?php
/**
 * Stylesheet and script registration.
 */

/**
 * Resolve a cache-busting version string for a theme asset.
 */
function wp_finder_asset_version( $relative_path ) {
	$path = WP_FINDER_DIR . $relative_path;

	return file_exists( $path ) ? (string) filemtime( $path ) : WP_FINDER_VERSION;
}

/**
 * The Google Fonts request for Inter and Newsreader.
 */
function wp_finder_fonts_url() {
	$url = 'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Newsreader:opsz,wght@6..72,400;6..72,600&display=swap';

	/**
	 * Filter the webfont stylesheet URL.
	 */
	return (string) apply_filters( 'wp_finder_fonts_url', $url );
}

/**
 * The Font Awesome stylesheet URL.
 */
function wp_finder_icons_url() {
	$url = 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css';

	/**
	 * Filter the icon font stylesheet URL.
	 */
	return (string) apply_filters( 'wp_finder_icons_url', $url );
}

/**
 * Register and enqueue front-end assets.
 */
function wp_finder_scripts() {
	$style_deps = [];
	$fonts_url  = wp_finder_fonts_url();
	$icons_url  = wp_finder_icons_url();

	if ( '' !== $fonts_url ) {
		wp_enqueue_style( 'wp-finder-fonts', $fonts_url, [], null );
		$style_deps[] = 'wp-finder-fonts';
	}

	if ( '' !== $icons_url ) {
		wp_enqueue_style( 'wp-finder-icons', $icons_url, [], null );
		$style_deps[] = 'wp-finder-icons';
	}

	wp_enqueue_style(
		'wp-finder-style',
		WP_FINDER_URI . '/assets/css/theme.css',
		$style_deps,
		wp_finder_asset_version( '/assets/css/theme.css' )
	);

	$script_args = [
		'in_footer' => true,
		'strategy'  => 'defer',
	];

	wp_enqueue_script(
		'wp-finder-navigation',
		WP_FINDER_URI . '/assets/js/navigation.js',
		[],
		wp_finder_asset_version( '/assets/js/navigation.js' ),
		$script_args
	);

	wp_localize_script(
		'wp-finder-navigation',
		'wpFinderNav',
		[
			'showSidebar' => __( 'Show sidebar', 'wp-finder' ),
			'hideSidebar' => __( 'Hide sidebar', 'wp-finder' ),
		]
	);

	if ( ( is_home() || is_archive() || is_search() ) && wp_finder_is_click_preview_enabled() ) {
		wp_enqueue_script(
			'wp-finder-preview-pane',
			WP_FINDER_URI . '/assets/js/preview-pane.js',
			[],
			wp_finder_asset_version( '/assets/js/preview-pane.js' ),
			$script_args
		);

		wp_localize_script(
			'wp-finder-preview-pane',
			'wpFinderPreview',
			[
				'aboutHeading'    => __( 'About this file', 'wp-finder' ),
				'archivedHeading' => __( 'Archived', 'wp-finder' ),
				'resultHeading'   => __( 'Search result', 'wp-finder' ),
				'openArticle'     => __( 'Open article', 'wp-finder' ),
				'openInNewTab'    => __( 'Open in a new tab', 'wp-finder' ),
				'categoryLabel'   => __( 'Category:', 'wp-finder' ),
				'tagLabel'        => __( 'Tag:', 'wp-finder' ),
				'readLabel'       => __( 'Read:', 'wp-finder' ),
				'dateLabel'       => __( 'Date:', 'wp-finder' ),
				'yearLabel'       => __( 'Year:', 'wp-finder' ),
				'archiveNote'     => __( 'Archive view groups by date. Choose a year or month in the sidebar to filter.', 'wp-finder' ),
				'selected'        => __( 'Selected file:', 'wp-finder' ),
			]
		);
	}

	if ( is_single() ) {
		wp_enqueue_script(
			'wp-finder-reading-progress',
			WP_FINDER_URI . '/assets/js/reading-progress.js',
			[],
			wp_finder_asset_version( '/assets/js/reading-progress.js' ),
			$script_args
		);

		wp_enqueue_script(
			'wp-finder-share',
			WP_FINDER_URI . '/assets/js/share.js',
			[],
			wp_finder_asset_version( '/assets/js/share.js' ),
			$script_args
		);

		wp_localize_script(
			'wp-finder-share',
			'wpFinderShare',
			[
				'copied' => __( 'Link copied', 'wp-finder' ),
				'failed' => __( 'Could not copy link', 'wp-finder' ),
			]
		);
	}

	if ( is_singular() && comments_open() ) {
		wp_enqueue_script(
			'wp-finder-comment-form',
			WP_FINDER_URI . '/assets/js/comment-form.js',
			[],
			wp_finder_asset_version( '/assets/js/comment-form.js' ),
			$script_args
		);
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	if ( is_page_template( 'template-pages/template-contact.php' ) ) {
		wp_enqueue_script(
			'wp-finder-contact-form',
			WP_FINDER_URI . '/assets/js/contact-form.js',
			[],
			wp_finder_asset_version( '/assets/js/contact-form.js' ),
			$script_args
		);

		wp_localize_script(
			'wp-finder-contact-form',
			'wpFinderContact',
			[
				'endpoint'     => esc_url_raw( rest_url( 'wp-finder/v1/contact' ) ),
				'nonce'        => wp_create_nonce( 'wp_rest' ),
				'sending'      => __( 'Sending…', 'wp-finder' ),
				'submitLabel'  => __( 'Send message →', 'wp-finder' ),
				'successTitle' => __( 'Message sent', 'wp-finder' ),
				'successBody'  => __( 'Thanks — your message is on its way. Expect a reply soon.', 'wp-finder' ),
				'genericError' => __( 'Something went wrong. Please try again, or email directly.', 'wp-finder' ),
				'networkError' => __( 'Could not reach the server. Check your connection and try again.', 'wp-finder' ),
			]
		);
	}
}

/**
 * Add crossorigin and referrer attributes to the CDN stylesheets.
 */
function wp_finder_style_loader_tag( $tag, $handle, $href ) {
	if ( ! in_array( $handle, [ 'wp-finder-fonts', 'wp-finder-icons' ], true ) ) {
		return $tag;
	}

	if ( ! str_starts_with( (string) $href, 'https://' ) ) {
		return $tag;
	}

	return str_replace(
		' href=',
		' crossorigin="anonymous" referrerpolicy="no-referrer" href=',
		$tag
	);
}

/**
 * Preconnect to the font and icon CDNs.
 */
function wp_finder_resource_hints( $hints, $relation_type ) {
	if ( 'preconnect' !== $relation_type ) {
		return $hints;
	}

	if ( '' !== wp_finder_fonts_url() ) {
		$hints[] = [
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		];
	}

	if ( '' !== wp_finder_icons_url() ) {
		$hints[] = [
			'href'        => 'https://cdnjs.cloudflare.com',
			'crossorigin' => 'anonymous',
		];
	}

	return $hints;
}
