<?php
/**
 * Pagination.
 */

/**
 * Resolve the current page number for a query.
 */
function wp_finder_current_page( WP_Query $query ) {
	$paged = (int) $query->get( 'paged' );

	if ( ! $paged ) {
		$paged = (int) get_query_var( 'paged' );
	}

	return max( 1, $paged );
}

/**
 * Build the list of controls a pagination bar should display.
 */
function wp_finder_get_pagination_model( $query = null, $mid_size = 2 ) {
	$query = $query instanceof WP_Query ? $query : $GLOBALS['wp_query'];
	$total = (int) $query->max_num_pages;

	if ( $total < 2 ) {
		return [];
	}

	$current  = min( $total, wp_finder_current_page( $query ) );
	$mid_size = max( 0, (int) $mid_size );
	$model    = [];

	$model[] = [
		'type'     => 'prev',
		'url'      => $current > 1 ? get_pagenum_link( $current - 1 ) : '',
		'disabled' => $current <= 1,
	];

	$visible = [ 1, $total ];

	for ( $i = $current - $mid_size; $i <= $current + $mid_size; $i++ ) {
		if ( $i >= 1 && $i <= $total ) {
			$visible[] = $i;
		}
	}

	$visible = array_values( array_unique( $visible ) );
	sort( $visible );

	$previous_page = 0;

	foreach ( $visible as $page ) {
		if ( $previous_page && $page - $previous_page > 1 ) {
			$model[] = [ 'type' => 'ellipsis' ];
		}

		$model[] = [
			'type'    => 'number',
			'page'    => $page,
			'url'     => get_pagenum_link( $page ),
			'current' => $page === $current,
		];

		$previous_page = $page;
	}

	$model[] = [
		'type'     => 'next',
		'url'      => $current < $total ? get_pagenum_link( $current + 1 ) : '',
		'disabled' => $current >= $total,
	];

	return $model;
}

/**
 * The Tailwind classes each pagination control is drawn with.
 */
function wp_finder_pagination_classes( $variant ) {
	$classes = [
		'current'  => 'tap-target w-7 h-7 grid place-items-center rounded-full text-[12px] font-medium bg-zinc-900 text-white border border-zinc-900 shadow',
		'number'   => 'tap-target w-7 h-7 grid place-items-center rounded-full text-[12px] font-medium bg-white border border-black/10 text-zinc-600 hover:border-black/20',
		'arrow'    => 'tap-target w-7 h-7 grid place-items-center rounded-full border border-black/10 text-zinc-600 hover:bg-black/5',
		'disabled' => 'w-7 h-7 grid place-items-center rounded-full border border-black/10 text-zinc-300',
		'ellipsis' => 'w-7 h-7 grid place-items-center text-[12px] text-zinc-500',
	];

	return isset( $classes[ $variant ] ) ? $classes[ $variant ] : $classes['number'];
}

if ( ! function_exists( 'wp_finder_pagination' ) ) :
	/**
	 * Draw the post pagination bar.
	 */
	function wp_finder_pagination( $query = null, $mid_size = 2 ) {
		$model = wp_finder_get_pagination_model( $query, $mid_size );

		if ( empty( $model ) ) {
			return;
		}

		?>
		<nav class="flex items-center gap-1" aria-label="<?php esc_attr_e( 'Posts pagination', 'wp-finder' ); ?>">
			<?php foreach ( $model as $item ) : ?>
				<?php if ( 'ellipsis' === $item['type'] ) : ?>
					<span class="<?php echo esc_attr( wp_finder_pagination_classes( 'ellipsis' ) ); ?>" aria-hidden="true">&hellip;</span>

				<?php elseif ( 'number' === $item['type'] ) : ?>
					<?php if ( $item['current'] ) : ?>
						<a
							href="<?php echo esc_url( $item['url'] ); ?>"
							class="<?php echo esc_attr( wp_finder_pagination_classes( 'current' ) ); ?>"
							aria-current="page"
						><?php echo esc_html( number_format_i18n( $item['page'] ) ); ?></a>
					<?php else : ?>
						<a
							href="<?php echo esc_url( $item['url'] ); ?>"
							class="<?php echo esc_attr( wp_finder_pagination_classes( 'number' ) ); ?>"
							aria-label="
							<?php
							printf(
								esc_attr__( 'Page %s', 'wp-finder' ),
								esc_attr( number_format_i18n( $item['page'] ) )
							);
							?>
							"
						><?php echo esc_html( number_format_i18n( $item['page'] ) ); ?></a>
					<?php endif; ?>

				<?php elseif ( $item['disabled'] ) : ?>
					<span
						class="<?php echo esc_attr( wp_finder_pagination_classes( 'disabled' ) ); ?>"
						aria-disabled="true"
					><span aria-hidden="true"><?php echo 'prev' === $item['type'] ? '&lsaquo;' : '&rsaquo;'; ?></span></span>

				<?php else : ?>
					<a
						href="<?php echo esc_url( $item['url'] ); ?>"
						class="<?php echo esc_attr( wp_finder_pagination_classes( 'arrow' ) ); ?>"
						rel="<?php echo 'prev' === $item['type'] ? 'prev' : 'next'; ?>"
					>
						<span class="sr-only">
							<?php
							echo 'prev' === $item['type']
								? esc_html__( 'Previous page', 'wp-finder' )
								: esc_html__( 'Next page', 'wp-finder' );
							?>
						</span>
						<span aria-hidden="true"><?php echo 'prev' === $item['type'] ? '&lsaquo;' : '&rsaquo;'; ?></span>
					</a>
				<?php endif; ?>
			<?php endforeach; ?>
		</nav>
		<?php
	}
endif;

if ( ! function_exists( 'wp_finder_result_summary' ) ) :
	/**
	 * Draw the "Showing 1-10 of 26, Page 1 of 3" line in the list footer.
	 */
	function wp_finder_result_summary( $query = null ) {
		$query = $query instanceof WP_Query ? $query : $GLOBALS['wp_query'];
		$total = (int) $query->found_posts;

		if ( ! $total ) {
			echo '<span class="text-[12px] text-zinc-500 font-mono">' . esc_html__( 'No items', 'wp-finder' ) . '</span>';
			return;
		}

		$per_page = (int) $query->get( 'posts_per_page' );
		$per_page = $per_page > 0 ? $per_page : (int) get_option( 'posts_per_page' );
		$current  = min( max( 1, (int) $query->max_num_pages ), wp_finder_current_page( $query ) );
		$first    = ( ( $current - 1 ) * $per_page ) + 1;
		$last     = min( $total, $current * $per_page );
		$pages    = max( 1, (int) $query->max_num_pages );

		echo '<span class="text-[12px] text-zinc-500 font-mono">';

		printf(
			esc_html__( 'Showing %1$s-%2$s of %3$s', 'wp-finder' ),
			esc_html( number_format_i18n( $first ) ),
			esc_html( number_format_i18n( $last ) ),
			esc_html( number_format_i18n( $total ) )
		);

		if ( $pages > 1 ) {
			echo ' &bull; ';

			printf(
				esc_html__( 'Page %1$s of %2$s', 'wp-finder' ),
				esc_html( number_format_i18n( $current ) ),
				esc_html( number_format_i18n( $pages ) )
			);
		}

		echo '</span>';
	}
endif;

if ( ! function_exists( 'wp_finder_comment_pagination' ) ) :
	/**
	 * Draw the comment pagination bar.
	 */
	function wp_finder_comment_pagination() {
		if ( ! get_option( 'page_comments' ) ) {
			return;
		}

		$total = (int) get_comment_pages_count();

		if ( $total < 2 ) {
			return;
		}

		$current = max( 1, (int) get_query_var( 'cpage' ) );

		?>
		<nav class="flex items-center justify-center gap-1 mt-8" aria-label="<?php esc_attr_e( 'Comments pagination', 'wp-finder' ); ?>">
			<?php for ( $page = 1; $page <= $total; $page++ ) : ?>
				<?php if ( $page === $current ) : ?>
					<span
						class="<?php echo esc_attr( wp_finder_pagination_classes( 'current' ) ); ?>"
						aria-current="page"
					><?php echo esc_html( number_format_i18n( $page ) ); ?></span>
				<?php else : ?>
					<a
						href="<?php echo esc_url( get_comments_pagenum_link( $page, $total ) ); ?>"
						class="<?php echo esc_attr( wp_finder_pagination_classes( 'number' ) ); ?>"
					><?php echo esc_html( number_format_i18n( $page ) ); ?></a>
				<?php endif; ?>
			<?php endfor; ?>
		</nav>
		<?php
	}
endif;
