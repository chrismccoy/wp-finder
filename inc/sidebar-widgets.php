<?php
/**
 * Sidebar sections.
 */

/**
 * The shared class strings for a source list row.
 */
function wp_finder_sidebar_row_classes( $state = 'default' ) {
	$base = 'flex justify-between items-center px-2.5 py-1.5 rounded-md text-[13px]';

	$states = [
		'default'  => [
			'row'   => $base . ' text-zinc-600 hover:bg-black/5',
			'count' => 'font-mono text-[11px]',
		],
		'selected' => [
			'row'   => $base . ' bg-zinc-900 text-white',
			'count' => 'font-mono text-[11px] opacity-60',
		],
		'accent'   => [
			'row'   => $base . ' bg-blue-600 text-white',
			'count' => 'font-mono text-[11px] opacity-80',
		],
	];

	return isset( $states[ $state ] ) ? $states[ $state ] : $states['default'];
}

/**
 * Open a sidebar section.
 */
function wp_finder_sidebar_section_open( $title ) {
	echo '<div>';

	if ( '' !== $title ) {
		printf(
			'<p class="text-[11px] font-bold text-zinc-600 tracking-widest uppercase mb-2 px-2">%s</p>',
			esc_html( $title )
		);
	}
}

/**
 * Close a sidebar section.
 */
function wp_finder_sidebar_section_close() {
	echo '</div>';
}

/**
 * Draw the Favorites source list.
 */
function wp_finder_sidebar_favorites() {
	wp_finder_sidebar_section_open( __( 'Favorites', 'wp-finder' ) );

	wp_nav_menu(
		[
			'theme_location'       => 'favorites',
			'container'            => 'nav',
			'container_class'      => 'space-y-0.5',
			'container_aria_label' => __( 'Favorites', 'wp-finder' ),
			'items_wrap'           => '%3$s',
			'depth'                => 1,
			'walker'               => new WP_Finder_Walker_Favorites(),
			'fallback_cb'          => 'wp_finder_sidebar_favorites_fallback',
		]
	);

	wp_finder_sidebar_section_close();
}

/**
 * Draw the Favorites list when no menu has been assigned.
 */
function wp_finder_sidebar_favorites_fallback() {
	$published = wp_finder_get_published_count();
	$featured  = wp_finder_get_featured_count();
	$on_blog   = is_home() || is_front_page();

	$all      = wp_finder_sidebar_row_classes( $on_blog ? 'accent' : 'default' );
	$featured_classes = wp_finder_sidebar_row_classes( 'default' );

	?>
	<nav class="space-y-0.5" aria-label="<?php esc_attr_e( 'Favorites', 'wp-finder' ); ?>">
		<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="<?php echo esc_attr( $all['row'] ); ?>">
			<span><?php echo esc_html( '◎ ' . __( 'All Articles', 'wp-finder' ) ); ?></span>
			<span class="<?php echo esc_attr( $all['count'] ); ?>"><?php echo esc_html( number_format_i18n( $published ) ); ?></span>
		</a>

		<?php if ( $featured > 0 ) : ?>
			<a href="<?php echo esc_url( add_query_arg( 'featured', '1', wp_finder_blog_url() ) ); ?>" class="<?php echo esc_attr( $featured_classes['row'] ); ?>">
				<span><?php echo esc_html( '★ ' . __( 'Featured', 'wp-finder' ) ); ?></span>
				<span class="<?php echo esc_attr( $featured_classes['count'] ); ?>"><?php echo esc_html( number_format_i18n( $featured ) ); ?></span>
			</a>
		<?php endif; ?>
	</nav>
	<?php
}

/**
 * Draw the Categories source list.
 */
function wp_finder_sidebar_categories() {
	$categories = wp_finder_get_category_list();

	if ( empty( $categories ) ) {
		return;
	}

	$all_active = ! is_category();
	$all        = wp_finder_sidebar_row_classes( $all_active ? 'selected' : 'default' );

	wp_finder_sidebar_section_open( __( 'Categories', 'wp-finder' ) );

	?>
	<nav class="space-y-0.5" aria-label="<?php esc_attr_e( 'Categories', 'wp-finder' ); ?>">
		<a
			href="<?php echo esc_url( wp_finder_blog_url() ); ?>"
			class="<?php echo esc_attr( $all['row'] ); ?>"
			<?php echo $all_active ? 'aria-current="page"' : ''; ?>
		>
			<span><?php echo esc_html( ( $all_active ? '• ' : '○ ' ) . __( 'All', 'wp-finder' ) ); ?></span>
			<span class="<?php echo esc_attr( $all['count'] ); ?>"><?php echo esc_html( number_format_i18n( wp_finder_get_published_count() ) ); ?></span>
		</a>

		<?php
		foreach ( $categories as $category ) :
			$active  = is_category( $category['id'] );
			$classes = wp_finder_sidebar_row_classes( $active ? 'selected' : 'default' );
			?>
			<a
				href="<?php echo esc_url( $category['link'] ); ?>"
				class="<?php echo esc_attr( $classes['row'] ); ?>"
				<?php echo $active ? 'aria-current="page"' : ''; ?>
			>
				<span><?php echo esc_html( ( $active ? '• ' : '○ ' ) . $category['name'] ); ?></span>
				<span class="<?php echo esc_attr( $classes['count'] ); ?>"><?php echo esc_html( number_format_i18n( $category['count'] ) ); ?></span>
			</a>
		<?php endforeach; ?>
	</nav>
	<?php

	wp_finder_sidebar_section_close();
}

/**
 * Draw the Tags pill cloud.
 */
function wp_finder_sidebar_tags() {
	$tags = wp_finder_get_tag_list();

	if ( empty( $tags ) ) {
		return;
	}

	$pill_active   = 'px-2.5 py-1 rounded-full text-[11px] font-medium bg-zinc-900 text-white border border-zinc-900';
	$pill_default  = 'px-2.5 py-1 rounded-full text-[11px] font-medium bg-white border border-black/10 text-zinc-600 hover:border-black/20';
	$all_is_active = ! is_tag();

	wp_finder_sidebar_section_open( __( 'Tags', 'wp-finder' ) );

	?>
	<div class="flex flex-wrap gap-1.5 px-2">
		<a
			href="<?php echo esc_url( wp_finder_blog_url() ); ?>"
			class="<?php echo esc_attr( $all_is_active ? $pill_active : $pill_default ); ?>"
			<?php echo $all_is_active ? 'aria-current="page"' : ''; ?>
		><?php esc_html_e( 'All', 'wp-finder' ); ?></a>

		<?php foreach ( $tags as $tag ) : ?>
			<?php $active = is_tag( $tag['id'] ); ?>
			<a
				href="<?php echo esc_url( $tag['link'] ); ?>"
				class="<?php echo esc_attr( $active ? $pill_active : $pill_default ); ?>"
				<?php echo $active ? 'aria-current="page"' : ''; ?>
			><?php echo esc_html( $tag['name'] ); ?></a>
		<?php endforeach; ?>
	</div>
	<?php

	wp_finder_sidebar_section_close();
}

/**
 * Draw the Date Archives tree.
 */
function wp_finder_sidebar_date_archives() {
	$tree = wp_finder_get_date_archive_tree();

	if ( empty( $tree ) ) {
		return;
	}

	$current_year  = (int) get_query_var( 'year' );
	$current_month = (int) get_query_var( 'monthnum' );

	wp_finder_sidebar_section_open( __( 'Date Archives', 'wp-finder' ) );

	?>
	<nav class="space-y-0.5" aria-label="<?php esc_attr_e( 'Date archives', 'wp-finder' ); ?>">
		<?php
		foreach ( $tree as $year_group ) :
			$year_active = ( $year_group['year'] === $current_year );
			$classes     = wp_finder_sidebar_row_classes( $year_active ? 'selected' : 'default' );
			?>
			<a
				href="<?php echo esc_url( $year_group['link'] ); ?>"
				class="<?php echo esc_attr( $classes['row'] ); ?>"
				<?php echo $year_active && ! $current_month ? 'aria-current="page"' : ''; ?>
			>
				<span><?php echo esc_html( ( $year_active ? '• ' : '○ ' ) . number_format_i18n( $year_group['year'] ) ); ?></span>
				<span class="<?php echo esc_attr( $classes['count'] ); ?>"><?php echo esc_html( number_format_i18n( $year_group['total'] ) ); ?></span>
			</a>

			<?php
			foreach ( $year_group['months'] as $month ) :
				$month_active = ( $year_active && $month['month'] === $current_month );
				?>
				<a
					href="<?php echo esc_url( $month['link'] ); ?>"
					class="flex justify-between items-center pl-7 pr-2.5 py-1.5 rounded-md text-[13px] <?php echo esc_attr( $month_active ? 'border border-blue-500/20 bg-blue-500/10 text-blue-700' : 'text-zinc-600 hover:bg-black/5' ); ?>"
					<?php echo $month_active ? 'aria-current="page"' : ''; ?>
				>
					<span><?php echo esc_html( ( $month_active ? '— ' : '' ) . $month['name'] ); ?></span>
					<span class="font-mono text-[11px]"><?php echo esc_html( number_format_i18n( $month['count'] ) ); ?></span>
				</a>
			<?php endforeach; ?>
		<?php endforeach; ?>
	</nav>
	<?php

	wp_finder_sidebar_section_close();
}

/**
 * Draw the Pages source list.
 */
function wp_finder_sidebar_pages() {
	$pages = wp_finder_get_page_list();

	if ( empty( $pages ) ) {
		return;
	}

	wp_finder_sidebar_section_open( __( 'Pages', 'wp-finder' ) );

	?>
	<nav class="space-y-0.5" aria-label="<?php esc_attr_e( 'Pages', 'wp-finder' ); ?>">
		<?php
		foreach ( $pages as $page ) :
			$active  = is_page( $page['id'] );
			$classes = wp_finder_sidebar_row_classes( $active ? 'selected' : 'default' );
			?>
			<a
				href="<?php echo esc_url( $page['link'] ); ?>"
				class="<?php echo esc_attr( $classes['row'] ); ?>"
				<?php echo $active ? 'aria-current="page"' : ''; ?>
			>
				<span><?php echo esc_html( ( $active ? '• ' : '○ ' ) . $page['title'] ); ?></span>
			</a>
		<?php endforeach; ?>
	</nav>
	<?php

	wp_finder_sidebar_section_close();
}

/**
 * Draw the "On this page" table of contents.
 */
function wp_finder_sidebar_toc() {
	$entries = wp_finder_get_toc();

	if ( count( $entries ) < 2 ) {
		return;
	}

	wp_finder_sidebar_section_open( __( 'On this page', 'wp-finder' ) );

	?>
	<nav class="px-2 space-y-1 text-[12px] text-zinc-600" aria-label="<?php esc_attr_e( 'On this page', 'wp-finder' ); ?>">
		<?php foreach ( $entries as $entry ) : ?>
			<a
				href="#<?php echo esc_attr( $entry['id'] ); ?>"
				class="block hover:text-zinc-900 <?php echo 3 === $entry['level'] ? 'pl-3' : ''; ?>"
			><?php echo esc_html( '○ ' . $entry['text'] ); ?></a>
		<?php endforeach; ?>

		<?php if ( comments_open() || get_comments_number() ) : ?>
			<?php $comments = (int) get_comments_number(); ?>
			<a href="#comments" class="block hover:text-zinc-900 font-medium">
				<?php
				echo esc_html( '○ ' );
				printf(
					esc_html( _n( 'Comments (%s)', 'Comments (%s)', $comments, 'wp-finder' ) ),
					esc_html( number_format_i18n( $comments ) )
				);
				?>
			</a>
		<?php endif; ?>
	</nav>
	<?php

	wp_finder_sidebar_section_close();
}

/**
 * Draw the search summary card.
 */
function wp_finder_sidebar_search_summary() {
	$found = (int) $GLOBALS['wp_query']->found_posts;

	wp_finder_sidebar_section_open( __( 'Search', 'wp-finder' ) );

	?>
	<div class="px-2.5 py-2 bg-white border border-black/5 rounded-xl text-[12px] text-zinc-600">
		<span class="font-mono">&ldquo;<?php echo esc_html( get_search_query() ); ?>&rdquo;</span>
		&mdash;
		<?php
		printf(
			esc_html( _n( '%s result', '%s results', $found, 'wp-finder' ) ),
			esc_html( number_format_i18n( $found ) )
		);
		?>
		<div class="mt-2 text-[11px] text-zinc-500"><?php esc_html_e( 'in titles + content', 'wp-finder' ); ?></div>
	</div>
	<?php

	wp_finder_sidebar_section_close();
}

/**
 * Draw the search filter list.
 */
function wp_finder_sidebar_search_filters() {
	$facets = wp_finder_get_search_facets( $GLOBALS['wp_query']->posts );

	if ( count( $facets ) < 2 ) {
		return;
	}

	$query    = get_search_query();
	$selected = (int) get_query_var( 'cat' );

	wp_finder_sidebar_section_open( __( 'Filters', 'wp-finder' ) );

	?>
	<nav class="space-y-0.5" aria-label="<?php esc_attr_e( 'Filter results by category', 'wp-finder' ); ?>">
		<?php
		foreach ( $facets as $facet ) :
			$active  = ( (int) $facet['term']->term_id === $selected );
			$classes = wp_finder_sidebar_row_classes( $active ? 'selected' : 'default' );
			$url     = add_query_arg(
				[
					's'   => $query,
					'cat' => (int) $facet['term']->term_id,
				],
				home_url( '/' )
			);
			?>
			<a
				href="<?php echo esc_url( $url ); ?>"
				class="<?php echo esc_attr( $classes['row'] ); ?>"
				<?php echo $active ? 'aria-current="page"' : ''; ?>
			>
				<span><?php echo esc_html( ( $active ? '• ' : '○ ' ) . $facet['term']->name ); ?></span>
				<span class="<?php echo esc_attr( $classes['count'] ); ?>"><?php echo esc_html( number_format_i18n( $facet['count'] ) ); ?></span>
			</a>
		<?php endforeach; ?>
	</nav>
	<?php

	wp_finder_sidebar_section_close();
}

/**
 * Draw the card pinned to the bottom of the source list.
 */
function wp_finder_sidebar_footer_card( $variant = 'storage' ) {
	$shell = 'mt-auto p-3 rounded-xl bg-white border border-black/5 shadow-sm';

	switch ( $variant ) {
		case 'progress':
			?>
			<div class="<?php echo esc_attr( $shell ); ?>">
				<div class="flex justify-between text-[11px] text-zinc-500">
					<span><?php esc_html_e( 'Progress', 'wp-finder' ); ?></span>
					<span data-wp-finder-progress-label>0%</span>
				</div>
				<div class="mt-2 h-1.5 bg-black/10 rounded-full overflow-hidden">
					<div class="h-full w-0 bg-zinc-900 rounded-full" data-wp-finder-progress-bar aria-hidden="true"></div>
				</div>
				<p class="mt-2 text-[11px] text-zinc-500 font-mono">
					<?php
					wp_finder_reading_time( null, true );
					echo ' &bull; ';
					echo esc_html( wp_finder_get_relative_date() );
					?>
				</p>
			</div>
			<?php
			break;

		case 'archives':
			$span    = wp_finder_get_archive_span();
			$percent = (int) round( ( $span['months_with_posts'] / max( 1, $span['months_total'] ) ) * 100 );
			?>
			<div class="<?php echo esc_attr( $shell ); ?>">
				<div class="flex justify-between text-[11px] text-zinc-500">
					<span><?php esc_html_e( 'Archives', 'wp-finder' ); ?></span>
					<span>
						<?php
						printf(
							esc_html( _n( '%s year', '%s years', (int) $span['years'], 'wp-finder' ) ),
							esc_html( number_format_i18n( (int) $span['years'] ) )
						);
						?>
					</span>
				</div>
				<div class="mt-2 h-1.5 bg-black/10 rounded-full overflow-hidden">
					<div class="h-full bg-gradient-to-r from-violet-500 to-blue-500 rounded-full" style="width: <?php echo esc_attr( $percent ); ?>%"></div>
				</div>
				<?php if ( $span['oldest'] ) : ?>
					<p class="mt-2 text-[11px] text-zinc-500 font-mono">
						<?php
						printf(
							esc_html__( 'Oldest: %s', 'wp-finder' ),
							esc_html( wp_date( 'M Y', (int) $span['oldest'] ) )
						);
						?>
					</p>
				<?php endif; ?>
			</div>
			<?php
			break;

		case 'term':
			$term = get_queried_object();

			if ( ! $term instanceof WP_Term ) {
				break;
			}

			$total   = max( 1, wp_finder_get_published_count() );
			$percent = min( 100, (int) round( ( (int) $term->count / $total ) * 100 ) );
			?>
			<div class="<?php echo esc_attr( $shell ); ?> text-[11px] text-zinc-500">
				<?php
				printf(
					esc_html__( '%1$s: %2$s &bull; %3$s', 'wp-finder' ),
					esc_html( is_tag() ? __( 'Tag', 'wp-finder' ) : __( 'Category', 'wp-finder' ) ),
					esc_html( ( is_tag() ? '#' : '' ) . $term->name ),
					esc_html(
						sprintf(
							_n( '%s post', '%s posts', (int) $term->count, 'wp-finder' ),
							number_format_i18n( (int) $term->count )
						)
					)
				);
				?>
				<div class="mt-2 h-1.5 bg-black/10 rounded-full overflow-hidden">
					<div class="h-full bg-zinc-900 rounded-full" style="width: <?php echo esc_attr( $percent ); ?>%"></div>
				</div>
			</div>
			<?php
			break;

		case 'search':
			?>
			<div class="<?php echo esc_attr( $shell ); ?> text-[11px] text-zinc-500">
				<?php esc_html_e( 'Live route:', 'wp-finder' ); ?>
				<span class="font-mono">?s=<?php echo esc_html( get_search_query() ); ?></span>
			</div>
			<?php
			break;

		case 'page':
			$meta = wp_finder_get_file_meta();
			?>
			<div class="<?php echo esc_attr( $shell ); ?> text-[11px] text-zinc-500">
				<?php
				printf(
					esc_html__( 'Page &bull; Last modified: %s', 'wp-finder' ),
					esc_html( get_the_modified_date() )
				);
				?>
				<br />
				<span class="font-mono text-[10px]"><?php echo esc_html( $meta['filename'] . ' • ' . $meta['size'] ); ?></span>
			</div>
			<?php
			break;

		case 'contact':
			$email  = get_theme_mod( 'wp_finder_contact_email', get_option( 'admin_email' ) );
			$social = get_theme_mod( 'wp_finder_social_url', '' );
			$note   = get_theme_mod( 'wp_finder_contact_note', '' );
			?>
			<div class="<?php echo esc_attr( $shell ); ?>">
				<p class="text-[11px] font-medium text-zinc-700"><?php esc_html_e( 'Get in touch', 'wp-finder' ); ?></p>
				<?php if ( '' !== $note ) : ?>
					<p class="text-[11px] text-zinc-500 mt-1"><?php echo esc_html( $note ); ?></p>
				<?php endif; ?>
				<div class="mt-3 flex gap-1.5">
					<?php if ( '' !== $email ) : ?>
						<a
							href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"
							class="flex-1 h-7 bg-zinc-900 text-white rounded-full text-[11px] grid place-items-center"
						><?php esc_html_e( 'Email', 'wp-finder' ); ?></a>
					<?php endif; ?>
					<?php if ( '' !== $social ) : ?>
						<a
							href="<?php echo esc_url( $social ); ?>"
							class="h-7 px-3 bg-black/5 rounded-full text-[11px] grid place-items-center"
							rel="noopener noreferrer"
						>
							<span class="sr-only"><?php esc_html_e( 'Social profile', 'wp-finder' ); ?></span>
							<span aria-hidden="true">&#120143;</span>
						</a>
					<?php endif; ?>
				</div>
			</div>
			<?php
			break;

		case 'error':
			?>
			<div class="mt-auto p-3 bg-amber-50 border border-amber-200 rounded-xl">
				<p class="text-[12px] font-medium text-amber-900"><?php esc_html_e( '⚠️ 404 Error', 'wp-finder' ); ?></p>
				<p class="text-[11px] text-amber-800 mt-1"><?php esc_html_e( 'This path does not exist.', 'wp-finder' ); ?></p>
			</div>
			<?php
			break;

		case 'storage':
		default:
			$count   = wp_finder_get_published_count();
			$percent = min( 100, max( 0, (int) get_theme_mod( 'wp_finder_storage_percent', 82 ) ) );
			$caption = get_theme_mod( 'wp_finder_storage_caption', '' );
			?>
			<div class="<?php echo esc_attr( $shell ); ?>">
				<div class="flex justify-between text-[11px] text-zinc-500">
					<span><?php esc_html_e( 'Storage', 'wp-finder' ); ?></span>
					<span>
						<?php
						printf(
							esc_html( _n( '%s item', '%s items', $count, 'wp-finder' ) ),
							esc_html( number_format_i18n( $count ) )
						);
						?>
					</span>
				</div>
				<div class="mt-2 h-1.5 bg-black/10 rounded-full overflow-hidden">
					<div class="h-full bg-gradient-to-r from-violet-500 to-blue-500 rounded-full" style="width: <?php echo esc_attr( $percent ); ?>%"></div>
				</div>
				<?php if ( '' !== $caption ) : ?>
					<p class="mt-2 text-[11px] text-zinc-500 font-mono"><?php echo esc_html( $caption ); ?></p>
				<?php endif; ?>
			</div>
			<?php
			break;
	}
}
