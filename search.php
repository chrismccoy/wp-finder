<?php
/**
 * Search results.
 */

get_header();
get_sidebar();

$wp_finder_found = (int) $GLOBALS['wp_query']->found_posts;
$wp_finder_last  = wp_finder_current_page( $GLOBALS['wp_query'] ) >= (int) $GLOBALS['wp_query']->max_num_pages;
?>

<main id="primary" class="flex-1 bg-white/90 flex flex-col min-w-0" tabindex="-1">

	<?php wp_finder_screen_reader_title(); ?>

	<?php if ( have_posts() ) : ?>

		<div class="px-4 h-8 flex items-center border-b border-black/5 bg-[#fffbe6] text-[12px] text-zinc-700 shrink-0">
			<span>
				<i class="fa-solid fa-magnifying-glass mr-2 text-zinc-500" aria-hidden="true"></i>
				<?php
				printf(
					esc_html( _n( 'Found %1$s result for “%2$s” — sorted by relevance', 'Found %1$s results for “%2$s” — sorted by relevance', $wp_finder_found, 'wp-finder' ) ),
					'<strong>' . esc_html( number_format_i18n( $wp_finder_found ) ) . '</strong>',
					'<strong>' . esc_html( get_search_query() ) . '</strong>'
				);
				?>
			</span>
		</div>

		<div id="wp-finder-list" class="flex-1 overflow-auto no-scrollbar divide-y divide-black/[0.04]">
			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content', 'search' );
			endwhile;
			?>

			<?php if ( $wp_finder_last ) : ?>
				<div class="px-4 py-6 bg-[#fafafa] border-t border-black/5">
					<p class="text-[11px] uppercase font-bold text-zinc-500 mb-3"><?php esc_html_e( 'No more results', 'wp-finder' ); ?></p>
					<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="text-[13px] text-blue-600 hover:underline">
						<?php
						$wp_finder_total = wp_finder_get_published_count();

						printf(
							esc_html( _n( '← Back to all %s article', '← Back to all %s articles', $wp_finder_total, 'wp-finder' ) ),
							esc_html( number_format_i18n( $wp_finder_total ) )
						);
						?>
					</a>
				</div>
			<?php endif; ?>
		</div>

		<?php get_template_part( 'template-parts/pagination' ); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content-none' ); ?>

	<?php endif; ?>
</main>

<?php
get_template_part( 'template-parts/window/preview-pane' );
get_footer();
