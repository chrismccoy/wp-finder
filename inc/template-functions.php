<?php
/**
 * Utility helpers.
 */

/**
 * The file-icon accent palette.
 */
function wp_finder_accent_palette() {
	return [
		[
			'gradient' => 'from-violet-500 to-fuchsia-500',
			'pill'     => 'bg-violet-500/10 text-violet-600',
			'solid'    => 'bg-violet-500',
		],
		[
			'gradient' => 'from-blue-500 to-cyan-400',
			'pill'     => 'bg-blue-500/10 text-blue-600',
			'solid'    => 'bg-blue-500',
		],
		[
			'gradient' => 'from-zinc-700 to-zinc-900',
			'pill'     => 'bg-zinc-500/10 text-zinc-600',
			'solid'    => 'bg-zinc-800',
		],
		[
			'gradient' => 'from-emerald-400 to-teal-600',
			'pill'     => 'bg-emerald-500/10 text-emerald-700',
			'solid'    => 'bg-emerald-500',
		],
		[
			'gradient' => 'from-amber-400 to-orange-500',
			'pill'     => 'bg-amber-500/10 text-amber-700',
			'solid'    => 'bg-amber-500',
		],
		[
			'gradient' => 'from-pink-400 to-rose-500',
			'pill'     => 'bg-pink-500/10 text-pink-600',
			'solid'    => 'bg-pink-500',
		],
		[
			'gradient' => 'from-indigo-500 to-purple-500',
			'pill'     => 'bg-indigo-500/10 text-indigo-600',
			'solid'    => 'bg-indigo-500',
		],
		[
			'gradient' => 'from-red-400 to-orange-500',
			'pill'     => 'bg-orange-500/10 text-orange-700',
			'solid'    => 'bg-red-500',
		],
		[
			'gradient' => 'from-stone-600 to-stone-900',
			'pill'     => 'bg-stone-500/10 text-stone-700',
			'solid'    => 'bg-stone-700',
		],
		[
			'gradient' => 'from-slate-700 to-slate-900',
			'pill'     => 'bg-slate-500/10 text-slate-700',
			'solid'    => 'bg-slate-700',
		],
		[
			'gradient' => 'from-cyan-400 to-blue-500',
			'pill'     => 'bg-cyan-500/10 text-cyan-700',
			'solid'    => 'bg-cyan-500',
		],
		[
			'gradient' => 'from-green-400 to-emerald-600',
			'pill'     => 'bg-green-500/10 text-green-700',
			'solid'    => 'bg-green-500',
		],
		[
			'gradient' => 'from-neutral-500 to-neutral-800',
			'pill'     => 'bg-neutral-500/10 text-neutral-700',
			'solid'    => 'bg-neutral-700',
		],
		[
			'gradient' => 'from-yellow-400 to-amber-600',
			'pill'     => 'bg-yellow-500/10 text-yellow-700',
			'solid'    => 'bg-yellow-500',
		],
		[
			'gradient' => 'from-violet-400 to-indigo-600',
			'pill'     => 'bg-violet-500/10 text-violet-700',
			'solid'    => 'bg-violet-500',
		],
		[
			'gradient' => 'from-lime-400 to-green-600',
			'pill'     => 'bg-lime-500/10 text-lime-700',
			'solid'    => 'bg-lime-500',
		],
		[
			'gradient' => 'from-fuchsia-400 to-pink-600',
			'pill'     => 'bg-fuchsia-500/10 text-fuchsia-700',
			'solid'    => 'bg-fuchsia-500',
		],
		[
			'gradient' => 'from-blue-600 to-violet-600',
			'pill'     => 'bg-blue-500/10 text-blue-700',
			'solid'    => 'bg-blue-600',
		],
		[
			'gradient' => 'from-orange-400 to-red-500',
			'pill'     => 'bg-orange-500/10 text-orange-700',
			'solid'    => 'bg-orange-500',
		],
		[
			'gradient' => 'from-teal-400 to-cyan-600',
			'pill'     => 'bg-teal-500/10 text-teal-700',
			'solid'    => 'bg-teal-500',
		],
		[
			'gradient' => 'from-amber-300 to-yellow-600',
			'pill'     => 'bg-amber-500/10 text-yellow-700',
			'solid'    => 'bg-amber-400',
		],
		[
			'gradient' => 'from-zinc-500 to-black',
			'pill'     => 'bg-zinc-500/10 text-zinc-700',
			'solid'    => 'bg-zinc-600',
		],
		[
			'gradient' => 'from-sky-400 to-blue-600',
			'pill'     => 'bg-sky-500/10 text-sky-700',
			'solid'    => 'bg-sky-500',
		],
		[
			'gradient' => 'from-rose-400 to-orange-400',
			'pill'     => 'bg-rose-500/10 text-rose-700',
			'solid'    => 'bg-rose-400',
		],
		[
			'gradient' => 'from-gray-600 to-gray-900',
			'pill'     => 'bg-gray-500/10 text-gray-700',
			'solid'    => 'bg-gray-700',
		],
		[
			'gradient' => 'from-green-500 to-lime-500',
			'pill'     => 'bg-green-500/10 text-green-700',
			'solid'    => 'bg-green-500',
		],
	];
}

/**
 * Get the accent class strings for a post.
 */
function wp_finder_get_post_accent( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$palette = wp_finder_accent_palette();
	$accent  = $palette[ $post_id % count( $palette ) ];

	/**
	 * Filter the accent classes chosen for a post.
	 */
	return apply_filters( 'wp_finder_post_accent', $accent, $post_id );
}

/**
 * Get the estimated reading time for a post, in whole minutes.
 */
function wp_finder_get_reading_time( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return 1;
	}

	return (int) wp_finder_cached(
		'posts',
		'reading_time',
		[ $post_id, get_post_modified_time( 'U', true, $post_id ) ],
		static function () use ( $post_id ) {
			$content = wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', $post_id ) ), true );
			$words   = preg_split( '/[\n\r\t ]+/u', trim( $content ), -1, PREG_SPLIT_NO_EMPTY );

			/**
			 * Filter the words-per-minute rate used for reading time.
			 */
			$wpm = (int) apply_filters( 'wp_finder_words_per_minute', 225 );

			return max( 1, (int) ceil( count( (array) $words ) / max( 1, $wpm ) ) );
		},
		DAY_IN_SECONDS
	);
}

/**
 * Get posts related to the given post.
 */
function wp_finder_get_related_posts( $post_id = null, $count = 2 ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();
	$count   = max( 1, (int) $count );

	if ( ! $post_id ) {
		return [];
	}

	$ids = wp_finder_cached(
		'posts',
		'related',
		[ $post_id, $count, get_post_modified_time( 'U', true, $post_id ) ],
		static function () use ( $post_id, $count ) {
			$found    = [];
			$excluded = [ $post_id ];

			$passes = [
				[ 'tag__in' => wp_get_post_tags( $post_id, [ 'fields' => 'ids' ] ) ],
				[ 'category__in' => wp_get_post_categories( $post_id ) ],
			];

			foreach ( $passes as $taxonomy_args ) {
				if ( count( $found ) >= $count ) {
					break;
				}

				$terms = reset( $taxonomy_args );

				if ( empty( $terms ) ) {
					continue;
				}

				$query = new WP_Query(
					array_merge(
						$taxonomy_args,
						[
							'post_type'              => 'post',
							'post_status'            => 'publish',
							'post__not_in'           => $excluded,
							'posts_per_page'         => $count - count( $found ),
							'orderby'                => 'date',
							'order'                  => 'DESC',
							'ignore_sticky_posts'    => true,
							'no_found_rows'          => true,
							'update_post_meta_cache' => false,
							'update_post_term_cache' => false,
						]
					)
				);

				foreach ( $query->posts as $related ) {
					$found[]    = (int) $related->ID;
					$excluded[] = (int) $related->ID;
				}
			}

			return $found;
		},
		6 * HOUR_IN_SECONDS
	);

	return array_filter( array_map( 'get_post', (array) $ids ) );
}

/**
 * Extract a table of contents from a post's headings.
 */
function wp_finder_get_toc( $post_id = null ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id || ! class_exists( 'DOMDocument' ) ) {
		return [];
	}

	return (array) wp_finder_cached(
		'posts',
		'toc',
		[ $post_id, get_post_modified_time( 'U', true, $post_id ) ],
		static function () use ( $post_id ) {
			$content = (string) get_post_field( 'post_content', $post_id );

			if ( '' === trim( $content ) ) {
				return [];
			}

			$dom = wp_finder_load_html_fragment( $content );

			if ( ! $dom instanceof DOMDocument ) {
				return [];
			}

			$xpath    = new DOMXPath( $dom );
			$headings = $xpath->query( '//h2 | //h3' );
			$entries  = [];
			$used     = [];

			foreach ( $headings as $heading ) {
				$text = trim( (string) $heading->textContent );

				if ( '' === $text ) {
					continue;
				}

				$entries[] = [
					'id'    => wp_finder_heading_anchor( $heading, $text, $used ),
					'text'  => $text,
					'level' => ( 'h3' === $heading->nodeName ) ? 3 : 2,
				];
			}

			return $entries;
		},
		DAY_IN_SECONDS
	);
}

/**
 * Add id attributes to headings in post content so the table of contents can
 * link to them.
 */
function wp_finder_inject_heading_ids( $content ) {
	if ( ! is_singular() || ! in_the_loop() || ! is_main_query() || ! class_exists( 'DOMDocument' ) ) {
		return $content;
	}

	if ( '' === trim( $content ) || ! str_contains( $content, '<h' ) ) {
		return $content;
	}

	$dom = wp_finder_load_html_fragment( $content );

	if ( ! $dom instanceof DOMDocument ) {
		return $content;
	}

	$xpath    = new DOMXPath( $dom );
	$headings = $xpath->query( '//h2 | //h3' );
	$used     = [];
	$changed  = false;

	foreach ( $headings as $heading ) {
		$text = trim( (string) $heading->textContent );

		if ( '' === $text ) {
			continue;
		}

		$anchor = wp_finder_heading_anchor( $heading, $text, $used );

		if ( ! $heading->hasAttribute( 'id' ) ) {
			$heading->setAttribute( 'id', $anchor );
			$changed = true;
		}
	}

	if ( ! $changed ) {
		return $content;
	}

	return wp_finder_save_html_fragment( $dom );
}

/**
 * Parse an HTML fragment into a DOMDocument.
 */
function wp_finder_load_html_fragment( $html ) {
	$dom      = new DOMDocument( '1.0', 'UTF-8' );
	$previous = libxml_use_internal_errors( true );

	$loaded = $dom->loadHTML(
		'<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body>' . $html . '</body></html>',
		LIBXML_NONET
	);

	libxml_clear_errors();
	libxml_use_internal_errors( $previous );

	return $loaded ? $dom : null;
}

/**
 * Serialise the body of a parsed fragment back to a string.
 */
function wp_finder_save_html_fragment( DOMDocument $dom ) {
	$body = $dom->getElementsByTagName( 'body' )->item( 0 );

	if ( ! $body instanceof DOMNode ) {
		return '';
	}

	$html = '';

	foreach ( $body->childNodes as $node ) {
		$html .= (string) $dom->saveHTML( $node );
	}

	return $html;
}

/**
 * Resolve a unique anchor for a heading node.
 */
function wp_finder_heading_anchor( DOMNode $heading, $text, &$used ) {
	if ( $heading instanceof DOMElement && $heading->hasAttribute( 'id' ) ) {
		$anchor = $heading->getAttribute( 'id' );
	} else {
		$anchor = sanitize_title( $text );
	}

	if ( '' === $anchor ) {
		$anchor = 'section';
	}

	$base = $anchor;
	$i    = 2;

	while ( isset( $used[ $anchor ] ) ) {
		$anchor = $base . '-' . $i;
		++$i;
	}

	$used[ $anchor ] = true;

	return $anchor;
}

/**
 * Wrap occurrences of a search query in <mark> elements.
 */
function wp_finder_highlight_terms( $text, $query ) {
	$text  = (string) $text;
	$query = trim( (string) $query );

	if ( '' === $text || '' === $query ) {
		return esc_html( $text );
	}

	$needles = array_filter( array_unique( explode( ' ', $query ) ), static fn( $n ) => '' !== trim( $n ) );

	if ( empty( $needles ) ) {
		return esc_html( $text );
	}

	usort( $needles, static fn( $a, $b ) => mb_strlen( $b ) <=> mb_strlen( $a ) );

	$output = '';
	$cursor = 0;
	$length = mb_strlen( $text );

	while ( $cursor < $length ) {
		$best_pos = false;
		$best_len = 0;

		foreach ( $needles as $needle ) {
			$pos = mb_stripos( $text, $needle, $cursor );

			if ( false === $pos ) {
				continue;
			}

			if ( false === $best_pos || $pos < $best_pos || ( $pos === $best_pos && mb_strlen( $needle ) > $best_len ) ) {
				$best_pos = $pos;
				$best_len = mb_strlen( $needle );
			}
		}

		if ( false === $best_pos ) {
			$output .= esc_html( mb_substr( $text, $cursor ) );
			break;
		}

		$output .= esc_html( mb_substr( $text, $cursor, $best_pos - $cursor ) );
		$output .= '<mark>' . esc_html( mb_substr( $text, $best_pos, $best_len ) ) . '</mark>';
		$cursor  = $best_pos + $best_len;
	}

	return $output;
}

/**
 * Get published posts grouped by year and month.
 */
function wp_finder_get_date_archive_tree() {
	return (array) wp_finder_cached(
		'posts',
		'date_tree',
		[],
		static function () {
			global $wpdb;

			$rows = $wpdb->get_results(
				$wpdb->prepare(
					"SELECT YEAR(post_date) AS post_year, MONTH(post_date) AS post_month, COUNT(ID) AS total
					FROM {$wpdb->posts}
					WHERE post_type = %s AND post_status = %s
					GROUP BY YEAR(post_date), MONTH(post_date)
					ORDER BY post_year DESC, post_month DESC",
					'post',
					'publish'
				)
			);

			$tree = [];

			foreach ( (array) $rows as $row ) {
				$year  = (int) $row->post_year;
				$month = (int) $row->post_month;
				$total = (int) $row->total;

				if ( ! isset( $tree[ $year ] ) ) {
					$tree[ $year ] = [
						'year'   => $year,
						'total'  => 0,
						'link'   => get_year_link( $year ),
						'months' => [],
					];
				}

				$tree[ $year ]['total']   += $total;
				$tree[ $year ]['months'][] = [
					'month' => $month,
					'count' => $total,
					'name'  => wp_date( 'F', mktime( 0, 0, 0, $month, 1, $year ) ),
					'link'  => get_month_link( $year, $month ),
				];
			}

			return array_values( $tree );
		},
		12 * HOUR_IN_SECONDS
	);
}

/**
 * Summarise the span of the post archive.
 */
function wp_finder_get_archive_span() {
	$tree = wp_finder_get_date_archive_tree();

	if ( empty( $tree ) ) {
		return [
			'years'            => 0,
			'oldest'           => 0,
			'months_with_posts' => 0,
			'months_total'     => 0,
		];
	}

	$newest_year  = (int) $tree[0]['year'];
	$oldest_group = end( $tree );
	$oldest_year  = (int) $oldest_group['year'];
	$oldest_month = (int) end( $oldest_group['months'] )['month'];

	$months_with_posts = 0;

	foreach ( $tree as $year_group ) {
		$months_with_posts += count( $year_group['months'] );
	}

	return [
		'years'             => ( $newest_year - $oldest_year ) + 1,
		'oldest'            => (int) mktime( 0, 0, 0, $oldest_month, 1, $oldest_year ),
		'months_with_posts' => $months_with_posts,
		'months_total'      => max( 1, ( ( $newest_year - $oldest_year ) + 1 ) * 12 ),
	];
}

/**
 * Count categories represented in a set of posts.
 */
function wp_finder_get_search_facets( $posts ) {
	$facets = [];

	foreach ( (array) $posts as $post ) {
		foreach ( (array) get_the_category( $post->ID ) as $term ) {
			if ( ! isset( $facets[ $term->term_id ] ) ) {
				$facets[ $term->term_id ] = [
					'term'  => $term,
					'count' => 0,
				];
			}

			++$facets[ $term->term_id ]['count'];
		}
	}

	uasort( $facets, static fn( $a, $b ) => $b['count'] <=> $a['count'] );

	return array_values( $facets );
}

/**
 * Get the number of published posts.
 */
function wp_finder_get_published_count() {
	return (int) wp_finder_cached(
		'posts',
		'published_count',
		[],
		static fn() => (int) wp_count_posts( 'post' )->publish
	);
}

/**
 * Get the number of published posts by one author.
 */
function wp_finder_get_author_post_count( $user_id ) {
	$user_id = (int) $user_id;

	if ( ! $user_id ) {
		return 0;
	}

	return (int) wp_finder_cached(
		'posts',
		'author_count',
		[ $user_id ],
		static fn() => (int) count_user_posts( $user_id, 'post', true )
	);
}

/**
 * Get the number of sticky posts.
 */
function wp_finder_get_featured_count() {
	return count( (array) get_option( 'sticky_posts', [] ) );
}

/**
 * Format a post's date the way the file list does.
 */
function wp_finder_get_relative_date( $post_id = null, $format = 'M d' ) {
	$post_id = $post_id ? (int) $post_id : (int) get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$published = (int) get_post_time( 'U', true, $post_id );
	$today     = (int) strtotime( 'today', (int) current_time( 'timestamp' ) );
	$post_day  = (int) strtotime( 'today', (int) get_post_time( 'U', false, $post_id ) );
	$delta     = (int) round( ( $today - $post_day ) / DAY_IN_SECONDS );

	if ( 0 === $delta ) {
		return __( 'Today', 'wp-finder' );
	}

	if ( 1 === $delta ) {
		return __( 'Yesterday', 'wp-finder' );
	}

	return wp_date( $format, $published );
}

/**
 * Describe a post as though it were a file on disk.
 */
function wp_finder_get_file_meta( $post_id = null ) {
	$post = get_post( $post_id ? (int) $post_id : (int) get_the_ID() );

	if ( ! $post instanceof WP_Post ) {
		return [
			'filename' => '',
			'lines'    => 0,
			'size'     => '',
		];
	}

	$content = (string) $post->post_content;

	return [
		'filename' => ( $post->post_name ? $post->post_name : sanitize_title( $post->post_title ) ) . '.md',
		'lines'    => '' === trim( $content ) ? 0 : substr_count( $content, "\n" ) + 1,
		'size'     => size_format( max( 1, strlen( $content ) ), 1 ),
	];
}

/**
 * Get the category list for the sidebar.
 */
function wp_finder_get_category_list() {
	return (array) wp_finder_cached(
		'terms',
		'categories',
		[],
		static function () {
			$terms = get_categories(
				[
					'hide_empty' => true,
					'orderby'    => 'count',
					'order'      => 'DESC',
				]
			);

			return array_map(
				static fn( $term ) => [
					'id'    => (int) $term->term_id,
					'name'  => $term->name,
					'link'  => get_category_link( $term->term_id ),
					'count' => (int) $term->count,
				],
				(array) $terms
			);
		}
	);
}

/**
 * Get the tag list for the sidebar cloud.
 */
function wp_finder_get_tag_list( $limit = 12 ) {
	$limit = max( 1, (int) $limit );

	return (array) wp_finder_cached(
		'terms',
		'tags',
		[ $limit ],
		static function () use ( $limit ) {
			$terms = get_tags(
				[
					'hide_empty' => true,
					'orderby'    => 'count',
					'order'      => 'DESC',
					'number'     => $limit,
				]
			);

			return array_map(
				static fn( $term ) => [
					'id'    => (int) $term->term_id,
					'name'  => $term->name,
					'link'  => get_tag_link( $term->term_id ),
					'count' => (int) $term->count,
				],
				(array) $terms
			);
		}
	);
}

/**
 * Get the page list for the sidebar.
 */
function wp_finder_get_page_list( $limit = 10 ) {
	$limit = max( 1, (int) $limit );

	return (array) wp_finder_cached(
		'posts',
		'pages',
		[ $limit ],
		static function () use ( $limit ) {
			$pages = get_pages(
				[
					'sort_column' => 'menu_order,post_title',
					'number'      => $limit,
					'post_status' => 'publish',
				]
			);

			return array_map(
				static fn( $page ) => [
					'id'    => (int) $page->ID,
					'title' => get_the_title( $page ),
					'link'  => get_permalink( $page ),
				],
				(array) $pages
			);
		}
	);
}

/**
 * Get the URL of the post list.
 */
function wp_finder_blog_url() {
	$posts_page = (int) get_option( 'page_for_posts' );

	if ( $posts_page && 'page' === get_option( 'show_on_front' ) ) {
		return (string) get_permalink( $posts_page );
	}

	return home_url( '/' );
}

/**
 * Register the theme's public query variables.
 */
function wp_finder_query_vars( $vars ) {
	$vars[] = 'featured';

	return $vars;
}

/**
 * Restrict the post list to featured posts when `?featured=1` is requested.
 */
function wp_finder_filter_featured_query( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( ! $query->is_home() && ! $query->is_archive() ) {
		return;
	}

	if ( '1' !== (string) $query->get( 'featured' ) ) {
		return;
	}

	$sticky = array_map( 'intval', (array) get_option( 'sticky_posts', [] ) );

	$query->set( 'post__in', empty( $sticky ) ? [ 0 ] : $sticky );
	$query->set( 'ignore_sticky_posts', true );
}

/**
 * Whether clicking a file row should open the preview pane.
 */
function wp_finder_is_click_preview_enabled() {
	return (bool) get_theme_mod( 'wp_finder_enable_click_preview', true );
}

/**
 * Which preview layout the current template calls for.
 */
function wp_finder_preview_variant() {
	if ( is_search() ) {
		return 'search';
	}

	if ( is_tag() ) {
		return 'tag';
	}

	if ( is_category() || is_tax() ) {
		return 'category';
	}

	if ( is_archive() ) {
		return 'archive';
	}

	return 'list';
}

/**
 * Build the data attributes the preview pane reads from a file row.
 */
function wp_finder_get_row_data( $post_id = null ) {
	static $primed = false;

	if ( ! $primed ) {
		update_post_thumbnail_cache( $GLOBALS['wp_query'] );
		$primed = true;
	}

	$post_id    = $post_id ? (int) $post_id : (int) get_the_ID();
	$accent     = wp_finder_get_post_accent( $post_id );
	$categories = get_the_category( $post_id );
	$tags       = get_the_tags( $post_id );
	$minutes    = wp_finder_get_reading_time( $post_id );

	return [
		'title'    => get_the_title( $post_id ),
		'desc'     => wp_strip_all_tags( get_the_excerpt( $post_id ) ),
		'cat'      => $categories ? $categories[0]->name : '',
		'cat-link' => $categories ? get_category_link( $categories[0]->term_id ) : '',
		'tag'      => $tags ? $tags[0]->name : '',
		'tag-link' => $tags ? get_tag_link( $tags[0]->term_id ) : '',
		'date'     => wp_finder_get_relative_date( $post_id ),
		'read'     => sprintf(
			_n( '%s min', '%s min', $minutes, 'wp-finder' ),
			number_format_i18n( $minutes )
		),
		'color'    => $accent['gradient'],
		'thumb'    => (string) get_the_post_thumbnail_url( $post_id, 'wp-finder-preview' ),
	];
}
