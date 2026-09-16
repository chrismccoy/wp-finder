<?php
/**
 * Schema.org structured data.
 */

/**
 * Print the JSON-LD graph.
 */
function wp_finder_print_schema() {
	if ( is_feed() || is_embed() || is_404() ) {
		return;
	}

	$graph = array_values( array_filter( wp_finder_schema_graph() ) );

	if ( empty( $graph ) ) {
		return;
	}

	$payload = wp_json_encode(
		[
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		],
		JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
	);

	if ( false === $payload ) {
		return;
	}

	echo "\n<script type=\"application/ld+json\">" . $payload . "</script>\n";
}

/**
 * Assemble the nodes that describe the current request.
 */
function wp_finder_schema_graph() {
	$graph = [
		wp_finder_schema_website(),
		wp_finder_schema_publisher(),
	];

	if ( is_singular() ) {
		$graph[] = wp_finder_schema_primary_entity();
		$graph[] = wp_finder_schema_breadcrumbs();

		return $graph;
	}

	if ( is_home() || is_archive() || is_search() ) {
		$graph[] = wp_finder_schema_collection();
	}

	return $graph;
}

/**
 * The WebSite node.
 */
function wp_finder_schema_website() {
	$node = [
		'@type'     => 'WebSite',
		'@id'       => home_url( '/#website' ),
		'url'       => home_url( '/' ),
		'name'      => get_bloginfo( 'name' ),
		'publisher' => [ '@id' => home_url( '/#publisher' ) ],
		'inLanguage' => get_bloginfo( 'language' ),
	];

	$description = get_bloginfo( 'description' );

	if ( '' !== $description ) {
		$node['description'] = $description;
	}

	$node['potentialAction'] = [
		'@type'       => 'SearchAction',
		'target'      => [
			'@type'       => 'EntryPoint',
			'urlTemplate' => home_url( '/?s={search_term_string}' ),
		],
		'query-input' => 'required name=search_term_string',
	];

	return $node;
}

/**
 * The publisher node.
 */
function wp_finder_schema_publisher() {
	$node = [
		'@type' => 'Organization',
		'@id'   => home_url( '/#publisher' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	];

	$logo_id = (int) get_theme_mod( 'custom_logo' );

	if ( $logo_id ) {
		$logo = wp_get_attachment_image_src( $logo_id, 'full' );

		if ( $logo ) {
			$node['logo'] = [
				'@type'  => 'ImageObject',
				'url'    => $logo[0],
				'width'  => (int) $logo[1],
				'height' => (int) $logo[2],
			];
		}
	}

	return $node;
}

/**
 * The node describing a single post or page.
 */
function wp_finder_schema_primary_entity() {
	$post = get_queried_object();

	if ( ! $post instanceof WP_Post ) {
		return [];
	}

	$is_post = ( 'post' === $post->post_type );

	$node = [
		'@type'            => $is_post ? 'Article' : 'WebPage',
		'@id'              => get_permalink( $post ) . '#primary',
		'url'              => get_permalink( $post ),
		'headline'         => get_the_title( $post ),
		'datePublished'    => get_the_date( 'c', $post ),
		'dateModified'     => get_the_modified_date( 'c', $post ),
		'inLanguage'       => get_bloginfo( 'language' ),
		'isPartOf'         => [ '@id' => home_url( '/#website' ) ],
		'publisher'        => [ '@id' => home_url( '/#publisher' ) ],
		'mainEntityOfPage' => [
			'@type' => 'WebPage',
			'@id'   => get_permalink( $post ),
		],
	];

	$excerpt = wp_strip_all_tags( get_the_excerpt( $post ) );

	if ( '' !== trim( $excerpt ) ) {
		$node['description'] = $excerpt;
	}

	if ( has_post_thumbnail( $post ) ) {
		$image = wp_get_attachment_image_src( (int) get_post_thumbnail_id( $post ), 'full' );

		if ( $image ) {
			$node['image'] = [
				'@type'  => 'ImageObject',
				'url'    => $image[0],
				'width'  => (int) $image[1],
				'height' => (int) $image[2],
			];
		}
	}

	if ( ! $is_post ) {
		return $node;
	}

	$node['author'] = [
		'@type' => 'Person',
		'@id'   => get_author_posts_url( (int) $post->post_author ) . '#author',
		'name'  => get_the_author_meta( 'display_name', (int) $post->post_author ),
		'url'   => get_author_posts_url( (int) $post->post_author ),
	];

	$node['wordCount'] = wp_finder_schema_word_count( $post );

	$categories = get_the_category( $post->ID );

	if ( ! empty( $categories ) ) {
		$node['articleSection'] = wp_list_pluck( $categories, 'name' );
	}

	$tags = get_the_tags( $post->ID );

	if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) {
		$node['keywords'] = wp_list_pluck( $tags, 'name' );
	}

	$comments = (int) get_comments_number( $post );

	if ( $comments > 0 ) {
		$node['commentCount'] = $comments;
	}

	return $node;
}

/**
 * Count the words in a post.
 */
function wp_finder_schema_word_count( $post ) {
	$content = wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ), true );
	$words   = preg_split( '/[\n\r\t ]+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );

	return count( (array) $words );
}

/**
 * The BreadcrumbList node for a single post or page.
 */
function wp_finder_schema_breadcrumbs() {
	$post = get_queried_object();

	if ( ! $post instanceof WP_Post ) {
		return [];
	}

	$crumbs = [
		[
			'name' => __( 'Home', 'wp-finder' ),
			'url'  => home_url( '/' ),
		],
	];

	if ( 'post' === $post->post_type ) {
		$categories = get_the_category( $post->ID );

		if ( ! empty( $categories ) ) {
			$crumbs[] = [
				'name' => $categories[0]->name,
				'url'  => get_category_link( $categories[0]->term_id ),
			];
		}
	} else {
		foreach ( array_reverse( (array) get_post_ancestors( $post ) ) as $ancestor_id ) {
			$crumbs[] = [
				'name' => get_the_title( $ancestor_id ),
				'url'  => get_permalink( $ancestor_id ),
			];
		}
	}

	$crumbs[] = [
		'name' => get_the_title( $post ),
		'url'  => get_permalink( $post ),
	];

	$items = [];

	foreach ( $crumbs as $position => $crumb ) {
		$items[] = [
			'@type'    => 'ListItem',
			'position' => $position + 1,
			'name'     => $crumb['name'],
			'item'     => $crumb['url'],
		];
	}

	return [
		'@type'           => 'BreadcrumbList',
		'@id'             => get_permalink( $post ) . '#breadcrumb',
		'itemListElement' => $items,
	];
}

/**
 * The CollectionPage node for the post list, archives, and search results.
 */
function wp_finder_schema_collection() {
	global $wp_query;

	$node = [
		'@type'      => is_search() ? 'SearchResultsPage' : 'CollectionPage',
		'@id'        => home_url( add_query_arg( [], $GLOBALS['wp']->request ) ) . '#collection',
		'isPartOf'   => [ '@id' => home_url( '/#website' ) ],
		'inLanguage' => get_bloginfo( 'language' ),
	];

	if ( is_search() ) {
		$node['name'] = sprintf(
			__( 'Search results for “%s”', 'wp-finder' ),
			get_search_query()
		);
	} elseif ( is_archive() ) {
		$node['name'] = wp_strip_all_tags( get_the_archive_title() );

		$description = wp_strip_all_tags( get_the_archive_description() );

		if ( '' !== trim( $description ) ) {
			$node['description'] = $description;
		}
	} else {
		$node['name'] = get_bloginfo( 'name' );
	}

	$items = [];

	foreach ( (array) $wp_query->posts as $position => $post ) {
		$items[] = [
			'@type'    => 'ListItem',
			'position' => $position + 1,
			'url'      => get_permalink( $post ),
			'name'     => get_the_title( $post ),
		];
	}

	if ( ! empty( $items ) ) {
		$node['mainEntity'] = [
			'@type'           => 'ItemList',
			'itemListElement' => $items,
		];
	}

	return $node;
}
