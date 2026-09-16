<?php
/**
 * Theme functions and definitions.
 */

define( 'WP_FINDER_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'WP_FINDER_DIR', get_template_directory() );
define( 'WP_FINDER_URI', get_template_directory_uri() );

if ( ! isset( $content_width ) ) {
	$content_width = 640;
}

require WP_FINDER_DIR . '/inc/cache.php';
require WP_FINDER_DIR . '/inc/template-functions.php';
require WP_FINDER_DIR . '/inc/template-tags.php';
require WP_FINDER_DIR . '/inc/pagination.php';
require WP_FINDER_DIR . '/inc/class-wp-finder-walker-favorites.php';
require WP_FINDER_DIR . '/inc/class-wp-finder-walker-dock.php';
require WP_FINDER_DIR . '/inc/class-wp-finder-walker-comment.php';
require WP_FINDER_DIR . '/inc/sidebar-widgets.php';
require WP_FINDER_DIR . '/inc/setup.php';
require WP_FINDER_DIR . '/inc/enqueue.php';
require WP_FINDER_DIR . '/inc/customizer.php';
require WP_FINDER_DIR . '/inc/schema.php';
require WP_FINDER_DIR . '/inc/rest-contact.php';

add_action( 'after_setup_theme', 'wp_finder_setup' );
add_action( 'wp_enqueue_scripts', 'wp_finder_scripts' );
add_filter( 'style_loader_tag', 'wp_finder_style_loader_tag', 10, 3 );
add_filter( 'wp_resource_hints', 'wp_finder_resource_hints', 10, 2 );

add_filter( 'the_content', 'wp_finder_inject_heading_ids', 12 );

add_filter( 'query_vars', 'wp_finder_query_vars' );
add_action( 'pre_get_posts', 'wp_finder_filter_featured_query' );

add_action( 'customize_register', 'wp_finder_customize_register' );
add_action( 'wp_head', 'wp_finder_print_schema', 20 );

add_action( 'rest_api_init', 'wp_finder_register_rest_routes' );
add_action( 'admin_post_nopriv_wp_finder_contact', 'wp_finder_handle_contact_post' );
add_action( 'admin_post_wp_finder_contact', 'wp_finder_handle_contact_post' );

add_action( 'save_post', 'wp_finder_flush_post_caches' );
add_action( 'deleted_post', 'wp_finder_flush_post_caches' );
add_action( 'created_term', 'wp_finder_flush_term_caches' );
add_action( 'edited_term', 'wp_finder_flush_term_caches' );
add_action( 'delete_term', 'wp_finder_flush_term_caches' );
add_action( 'comment_post', 'wp_finder_flush_comment_caches' );
add_action( 'edit_comment', 'wp_finder_flush_comment_caches' );
add_action( 'deleted_comment', 'wp_finder_flush_comment_caches' );
add_action( 'wp_set_comment_status', 'wp_finder_flush_comment_caches' );
add_action( 'switch_theme', 'wp_finder_flush_all_caches' );
add_action( 'customize_save_after', 'wp_finder_flush_all_caches' );
