<?php
/**
 * Template tags.
 */

if ( ! function_exists( 'wp_finder_skip_link' ) ) :
	/**
	 * Draw the skip-to-content link.
	 */
	function wp_finder_skip_link() {
		printf(
			'<a class="wp-finder-skip-link" href="#primary">%s</a>',
			esc_html__( 'Skip to content', 'wp-finder' )
		);
	}
endif;

if ( ! function_exists( 'wp_finder_site_badge' ) ) :
	/**
	 * Draw the square site badge in the title bar.
	 */
	function wp_finder_site_badge() {
		if ( has_custom_logo() ) {
			echo '<span class="w-5 h-5 rounded overflow-hidden grid place-items-center [&_img]:w-full [&_img]:h-full [&_img]:object-cover">';
			the_custom_logo();
			echo '</span>';

			return;
		}

		?>
		<span
			class="w-5 h-5 rounded bg-blue-600 grid place-items-center text-white font-bold text-[10px] shrink-0"
			aria-hidden="true"
		>&#8984;</span>
		<?php
	}
endif;

if ( ! function_exists( 'wp_finder_titlebar_path' ) ) :
	/**
	 * Draw the Finder-style path text in the title bar.
	 */
	function wp_finder_titlebar_path() {
		$root = sprintf(
			'%s &mdash; %s',
			esc_html( get_bloginfo( 'name' ) ),
			esc_html( get_theme_mod( 'wp_finder_titlebar_path', '~/Writing' ) )
		);

		echo '<span class="text-[13px] font-medium truncate">';

		if ( is_singular() ) {
			echo $root;

			$categories = is_single() ? get_the_category() : [];

			if ( ! empty( $categories ) ) {
				printf(
					' / <a href="%1$s" class="text-blue-600 hover:underline">%2$s</a>',
					esc_url( get_category_link( $categories[0]->term_id ) ),
					esc_html( $categories[0]->name )
				);
			}

			echo ' / ' . esc_html( get_the_title() );
		} elseif ( is_search() ) {
			printf(
				esc_html__( 'Search results for &ldquo;%1$s&rdquo; &mdash; %2$s found', 'wp-finder' ),
				esc_html( get_search_query() ),
				esc_html( number_format_i18n( (int) $GLOBALS['wp_query']->found_posts ) )
			);
		} elseif ( is_category() || is_tag() || is_tax() ) {
			$term  = get_queried_object();
			$label = is_tag() ? __( 'Tag', 'wp-finder' ) : __( 'Category', 'wp-finder' );
			$name  = $term instanceof WP_Term ? $term->name : '';
			$count = $term instanceof WP_Term ? (int) $term->count : 0;

			echo $root;

			printf(
				' / %1$s / %2$s%3$s',
				esc_html( $label ),
				is_tag() ? '#' : '',
				esc_html( $name )
			);

			echo ' &mdash; ';

			printf(
				esc_html( _n( '%s item', '%s items', $count, 'wp-finder' ) ),
				esc_html( number_format_i18n( $count ) )
			);
		} elseif ( is_archive() ) {
			echo $root;
			echo ' / ' . esc_html__( 'Archives', 'wp-finder' );
		} elseif ( is_404() ) {
			printf(
				esc_html__( '%s &mdash; The file can&rsquo;t be found', 'wp-finder' ),
				esc_html( get_bloginfo( 'name' ) )
			);
		} else {
			$count = wp_finder_get_published_count();

			echo $root;
			echo ' &mdash; ';

			printf(
				esc_html( _n( '%s item', '%s items', $count, 'wp-finder' ) ),
				esc_html( number_format_i18n( $count ) )
			);
		}

		echo '</span>';

		if ( is_archive() && ! is_category() && ! is_tag() && ! is_tax() ) {
			printf(
				'<span class="text-[13px] text-zinc-500 hidden sm:inline truncate">&mdash; %s</span>',
				esc_html( get_the_archive_title() )
			);
		}
	}
endif;

if ( ! function_exists( 'wp_finder_sidebar_toggle' ) ) :
	/**
	 * Draw the button that opens the source list on small screens.
	 */
	function wp_finder_sidebar_toggle() {
		?>
		<button
			type="button"
			class="hidden md:hidden w-11 h-11 -ml-2 grid place-items-center rounded-md text-zinc-600 hover:bg-black/5 shrink-0"
			aria-expanded="false"
			aria-controls="wp-finder-sidebar"
			data-wp-finder-sidebar-toggle
		>
			<i class="fa-solid fa-table-columns" aria-hidden="true"></i>
			<span class="sr-only"><?php esc_html_e( 'Show sidebar', 'wp-finder' ); ?></span>
		</button>
		<?php
	}
endif;

if ( ! function_exists( 'wp_finder_file_icon' ) ) :
	/**
	 * Draw the gradient file-icon tile that precedes every row title.
	 */
	function wp_finder_file_icon( $args = [] ) {
		$args = wp_parse_args(
			$args,
			[
				'post_id' => null,
				'size'    => 'md',
			]
		);

		$accent = wp_finder_get_post_accent( $args['post_id'] );

		$sizes = [
			'md' => 'w-9 h-9 rounded-[8px] text-[12px]',
			'sm' => 'w-8 h-8 rounded-[7px] text-[11px]',
			'xs' => 'w-8 h-8 rounded text-[11px]',
		];

		$size = isset( $sizes[ $args['size'] ] ) ? $sizes[ $args['size'] ] : $sizes['md'];

		printf(
			'<div class="%1$s bg-gradient-to-br %2$s grid place-items-center text-white shrink-0" aria-hidden="true">&#10022;</div>',
			esc_attr( $size ),
			esc_attr( $accent['gradient'] )
		);
	}
endif;

if ( ! function_exists( 'wp_finder_category_pill' ) ) :
	/**
	 * Draw the coloured category pill.
	 */
	function wp_finder_category_pill( $args = [] ) {
		$args = wp_parse_args(
			$args,
			[
				'post_id' => null,
				'link'    => false,
			]
		);

		$post_id    = $args['post_id'] ? (int) $args['post_id'] : (int) get_the_ID();
		$categories = get_the_category( $post_id );

		if ( empty( $categories ) ) {
			return;
		}

		$accent = wp_finder_get_post_accent( $post_id );

		if ( $args['link'] ) {
			printf(
				'<a href="%1$s" class="px-2 py-0.5 rounded-full %2$s border border-black/5 text-[11px]">%3$s</a>',
				esc_url( get_category_link( $categories[0]->term_id ) ),
				esc_attr( $accent['pill'] ),
				esc_html( $categories[0]->name )
			);

			return;
		}

		printf(
			'<span class="px-2 py-0.5 rounded-full %1$s text-[11px]">%2$s</span>',
			esc_attr( $accent['pill'] ),
			esc_html( $categories[0]->name )
		);
	}
endif;

if ( ! function_exists( 'wp_finder_posted_on' ) ) :
	/**
	 * Draw the post date as a machine-readable time element.
	 */
	function wp_finder_posted_on( $args = [] ) {
		$args = wp_parse_args(
			$args,
			[
				'post_id' => null,
				'format'  => 'M d',
				'class'   => 'text-[11px] font-mono text-zinc-500',
			]
		);

		$post_id = $args['post_id'] ? (int) $args['post_id'] : (int) get_the_ID();

		printf(
			'<time class="%1$s" datetime="%2$s">%3$s</time>',
			esc_attr( $args['class'] ),
			esc_attr( get_the_date( DATE_W3C, $post_id ) ),
			esc_html( wp_finder_get_relative_date( $post_id, $args['format'] ) )
		);
	}
endif;

if ( ! function_exists( 'wp_finder_reading_time' ) ) :
	/**
	 * Draw the estimated reading time.
	 */
	function wp_finder_reading_time( $post_id = null, $long = false ) {
		$minutes = wp_finder_get_reading_time( $post_id );

		if ( $long ) {
			printf(
				esc_html( _n( '%s min read', '%s min read', $minutes, 'wp-finder' ) ),
				esc_html( number_format_i18n( $minutes ) )
			);

			return;
		}

		printf(
			esc_html( _n( '%s min', '%s min', $minutes, 'wp-finder' ) ),
			esc_html( number_format_i18n( $minutes ) )
		);
	}
endif;

if ( ! function_exists( 'wp_finder_entry_tags' ) ) :
	/**
	 * Draw the hashtag pill row beneath a post.
	 */
	function wp_finder_entry_tags( $post_id = null ) {
		$tags = get_the_tags( $post_id ? (int) $post_id : (int) get_the_ID() );

		if ( empty( $tags ) || is_wp_error( $tags ) ) {
			return;
		}

		echo '<div class="mt-12 pt-6 border-t border-black/5 flex flex-wrap gap-2">';

		$first = true;

		foreach ( $tags as $tag ) {
			printf(
				'<a href="%1$s" class="%2$s">#%3$s</a>',
				esc_url( get_tag_link( $tag->term_id ) ),
				esc_attr(
					$first
						? 'px-3 py-1 rounded-full bg-zinc-900 text-white text-[12px]'
						: 'px-3 py-1 rounded-full bg-white border border-black/10 text-zinc-600 text-[12px]'
				),
				esc_html( $tag->name )
			);

			$first = false;
		}

		echo '</div>';
	}
endif;

if ( ! function_exists( 'wp_finder_preview_hero' ) ) :
	/**
	 * Draw the 4:3 hero tile at the top of the preview pane.
	 */
	function wp_finder_preview_hero( $args = [] ) {
		$args = wp_parse_args(
			$args,
			[
				'post_id' => null,
				'eyebrow' => '',
				'title'   => '',
			]
		);

		$post_id = $args['post_id'] ? (int) $args['post_id'] : (int) get_the_ID();
		$accent  = wp_finder_get_post_accent( $post_id );
		$title   = '' !== $args['title'] ? $args['title'] : get_the_title( $post_id );
		$has_img = has_post_thumbnail( $post_id );

		?>
		<div class="relative w-full aspect-[4/3] rounded-xl overflow-hidden bg-gradient-to-br <?php echo esc_attr( $accent['gradient'] ); ?> p-4 flex flex-col justify-end text-white shadow-inner">
			<?php if ( $has_img ) : ?>
				<?php
				echo get_the_post_thumbnail(
					$post_id,
					'wp-finder-preview',
					[
						'class'         => 'absolute inset-0 w-full h-full object-cover',
						'loading'       => false,
						'fetchpriority' => 'high',
					]
				);
				?>
				<div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent" aria-hidden="true"></div>
			<?php endif; ?>

			<?php if ( '' !== $args['eyebrow'] ) : ?>
				<span class="relative text-[10px] uppercase tracking-widest opacity-80"><?php echo esc_html( $args['eyebrow'] ); ?></span>
			<?php endif; ?>

			<h2 class="relative text-[18px] font-semibold leading-tight mt-1"><?php echo esc_html( $title ); ?></h2>
		</div>
		<?php
	}
endif;

if ( ! function_exists( 'wp_finder_screen_reader_title' ) ) :
	/**
	 * Draw the page's h1.
	 */
	function wp_finder_screen_reader_title() {
		echo '<h1 class="sr-only">';

		if ( is_search() ) {
			printf(
				esc_html__( 'Search results for &ldquo;%s&rdquo;', 'wp-finder' ),
				esc_html( get_search_query() )
			);
		} elseif ( is_404() ) {
			esc_html_e( 'Page not found', 'wp-finder' );
		} elseif ( is_archive() ) {
			echo esc_html( get_the_archive_title() );
		} else {
			echo esc_html( get_bloginfo( 'name' ) );
		}

		echo '</h1>';
	}
endif;

if ( ! function_exists( 'wp_finder_statusbar_left' ) ) :
	/**
	 * Draw the left half of the window status bar.
	 */
	function wp_finder_statusbar_left() {
		echo '<span>';

		if ( is_single() ) {
			$comments = (int) get_comments_number();
			$related  = count( wp_finder_get_related_posts( null, 2 ) );

			printf(
				esc_html__( '1 article &bull; %1$s &bull; %2$s', 'wp-finder' ),
				esc_html(
					sprintf(
						_n( '%s comment', '%s comments', $comments, 'wp-finder' ),
						number_format_i18n( $comments )
					)
				),
				esc_html(
					sprintf(
						_n( '%s related', '%s related', $related, 'wp-finder' ),
						number_format_i18n( $related )
					)
				)
			);
		} elseif ( is_page() ) {
			printf(
				esc_html__( '1 page &bull; %s', 'wp-finder' ),
				esc_html( get_the_title() )
			);
		} elseif ( is_404() ) {
			esc_html_e( '0 items &bull; 404', 'wp-finder' );
		} else {
			$count = is_home() || is_front_page()
				? wp_finder_get_published_count()
				: (int) $GLOBALS['wp_query']->found_posts;

			printf(
				esc_html( _n( '%s item', '%s items', $count, 'wp-finder' ) ),
				esc_html( number_format_i18n( $count ) )
			);

			$caption = get_theme_mod( 'wp_finder_storage_caption', '' );

			if ( '' !== $caption ) {
				echo ', ' . esc_html( $caption );
			}
		}

		echo '</span>';
	}
endif;

if ( ! function_exists( 'wp_finder_statusbar_right' ) ) :
	/**
	 * Draw the right half of the window status bar.
	 */
	function wp_finder_statusbar_right() {
		$text = get_theme_mod( 'wp_finder_statusbar_right', '' );

		if ( '' === $text ) {
			return;
		}

		printf( '<span class="ml-auto font-mono">%s</span>', esc_html( $text ) );
	}
endif;
