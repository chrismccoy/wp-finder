<?php
/**
 * Theme setup: supports, image sizes, menu locations, and editor styles.
 */

/**
 * Register theme supports, image sizes, and navigation menu locations.
 */
function wp_finder_setup() {
	load_theme_textdomain( 'wp-finder', WP_FINDER_DIR . '/languages' );

	add_theme_support( 'title-tag' );

	add_theme_support( 'automatic-feed-links' );

	add_theme_support(
		'html5',
		[
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		]
	);

	add_theme_support( 'post-thumbnails' );

	add_image_size( 'wp-finder-preview', 620, 465, true );

	add_theme_support(
		'custom-logo',
		[
			'height'      => 40,
			'width'       => 40,
			'flex-height' => true,
			'flex-width'  => true,
		]
	);

	add_theme_support( 'responsive-embeds' );

	if ( file_exists( WP_FINDER_DIR . '/assets/css/theme.css' ) ) {
		add_theme_support( 'editor-styles' );
		add_editor_style( 'assets/css/theme.css' );
	}

	register_nav_menus(
		[
			'favorites' => esc_html__( 'Sidebar Favorites', 'wp-finder' ),

			'dock'      => esc_html__( 'Dock', 'wp-finder' ),
		]
	);
}
