<?php
/**
 * Transient caching helpers and invalidation.
 */

/**
 * Cache groups this theme uses.
 */
function wp_finder_cache_groups() {
	return [ 'posts', 'terms', 'comments' ];
}

/**
 * Get the current version number for a cache group.
 */
function wp_finder_cache_version( $group ) {
	return (int) get_option( 'wp_finder_cache_v_' . $group, 1 );
}

/**
 * Invalidate every cached value in a group by advancing its version.
 */
function wp_finder_bump_cache_version( $group ) {
	update_option( 'wp_finder_cache_v_' . $group, wp_finder_cache_version( $group ) + 1, true );
}

/**
 * Build a namespaced transient key.
 */
function wp_finder_cache_key( $group, $slug, $parts = [] ) {
	return sprintf(
		'wp_finder_%s%d_%s_%s',
		$group,
		wp_finder_cache_version( $group ),
		$slug,
		substr( md5( (string) wp_json_encode( $parts ) ), 0, 12 )
	);
}

/**
 * Return a cached value, computing and storing it on a miss.
 */
function wp_finder_cached( $group, $slug, $parts, callable $callback, $ttl = HOUR_IN_SECONDS ) {
	static $memo = [];

	$key = wp_finder_cache_key( $group, $slug, $parts );

	if ( isset( $memo[ $key ] ) ) {
		return $memo[ $key ]['value'];
	}

	$persistent = wp_using_ext_object_cache();
	$cached     = $persistent ? wp_cache_get( $key, 'wp_finder' ) : get_transient( $key );

	if ( is_array( $cached ) && array_key_exists( 'value', $cached ) ) {
		$memo[ $key ] = $cached;

		return $cached['value'];
	}

	$entry = [ 'value' => call_user_func( $callback ) ];

	if ( $persistent ) {
		wp_cache_set( $key, $entry, 'wp_finder', $ttl );
	} else {
		set_transient( $key, $entry, $ttl );
	}

	$memo[ $key ] = $entry;

	return $entry['value'];
}

/**
 * Invalidate post-derived caches.
 */
function wp_finder_flush_post_caches( $post_id = 0 ) {
	if ( $post_id && ( wp_is_post_autosave( $post_id ) || wp_is_post_revision( $post_id ) ) ) {
		return;
	}

	wp_finder_bump_cache_version( 'posts' );
	wp_finder_bump_cache_version( 'terms' );
}

/**
 * Invalidate term-derived caches.
 */
function wp_finder_flush_term_caches() {
	wp_finder_bump_cache_version( 'terms' );
}

/**
 * Invalidate comment-derived caches.
 */
function wp_finder_flush_comment_caches() {
	wp_finder_bump_cache_version( 'comments' );
}

/**
 * Invalidate every cache group.
 */
function wp_finder_flush_all_caches() {
	foreach ( wp_finder_cache_groups() as $group ) {
		wp_finder_bump_cache_version( $group );
	}
}
