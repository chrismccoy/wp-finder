<?php
/**
 * Date and author archives.
 */

get_header();
get_sidebar();

$wp_finder_groups = [];

foreach ( (array) $GLOBALS['wp_query']->posts as $wp_finder_post ) {
	$wp_finder_year  = (int) get_the_date( 'Y', $wp_finder_post );
	$wp_finder_month = (int) get_the_date( 'n', $wp_finder_post );

	if ( ! isset( $wp_finder_groups[ $wp_finder_year ] ) ) {
		$wp_finder_groups[ $wp_finder_year ] = [];
	}

	if ( ! isset( $wp_finder_groups[ $wp_finder_year ][ $wp_finder_month ] ) ) {
		$wp_finder_groups[ $wp_finder_year ][ $wp_finder_month ] = [];
	}

	$wp_finder_groups[ $wp_finder_year ][ $wp_finder_month ][] = $wp_finder_post;
}

$wp_finder_row_index = 0;
?>

<main id="primary" class="flex-1 bg-white/90 flex flex-col min-w-0" tabindex="-1">

	<?php wp_finder_screen_reader_title(); ?>

	<?php if ( have_posts() ) : ?>

		<?php
		get_template_part(
			'template-parts/list-header',
			null,
			[
				'columns' => [
					[
						'label' => '',
						'class' => 'w-[24px]',
					],
					[
						'label' => __( 'Grouped by year and month', 'wp-finder' ),
						'class' => 'flex-1',
					],
					[
						'label' => __( 'Count', 'wp-finder' ),
						'class' => 'w-[90px] text-right',
					],
				],
			]
		);
		?>

		<div id="wp-finder-list" class="flex-1 overflow-auto no-scrollbar">
			<?php foreach ( $wp_finder_groups as $wp_finder_year => $wp_finder_months ) : ?>
				<?php
				$wp_finder_year_total = 0;

				foreach ( $wp_finder_months as $wp_finder_month_posts ) {
					$wp_finder_year_total += count( $wp_finder_month_posts );
				}
				?>

				<details open class="group">
					<summary class="flex items-center gap-2 px-4 h-[36px] bg-[#f5f5f7] border-b border-black/[0.06] cursor-pointer list-none sticky top-0 z-10">
						<span class="chevron w-4 h-4 grid place-items-center text-zinc-500 transition" aria-hidden="true">&rsaquo;</span>
						<span class="w-6 h-6 rounded bg-zinc-900 text-white grid place-items-center text-[11px] shrink-0" aria-hidden="true">
							<i class="fa-regular fa-calendar"></i>
						</span>
						<a href="<?php echo esc_url( get_year_link( $wp_finder_year ) ); ?>" class="text-[13px] font-semibold text-zinc-900 hover:text-blue-600">
							<?php echo esc_html( number_format_i18n( $wp_finder_year ) ); ?>
						</a>
						<span class="text-[11px] text-zinc-500 font-mono">
							<?php
							printf(
								/* translators: %s: number of articles. */
								esc_html( _n( '— %s article', '— %s articles', $wp_finder_year_total, 'wp-finder' ) ),
								esc_html( number_format_i18n( $wp_finder_year_total ) )
							);
							?>
						</span>
					</summary>

					<div class="divide-y divide-black/[0.04]">
						<?php foreach ( $wp_finder_months as $wp_finder_month => $wp_finder_month_posts ) : ?>
							<details open>
								<summary class="flex items-center gap-2 px-6 h-[32px] bg-white hover:bg-black/[0.02] cursor-pointer list-none border-b border-black/[0.04]">
									<span class="chevron w-4 h-4 grid place-items-center text-zinc-500 transition text-[12px]" aria-hidden="true">&rsaquo;</span>
									<a href="<?php echo esc_url( get_month_link( $wp_finder_year, $wp_finder_month ) ); ?>" class="text-[13px] font-medium text-zinc-700 hover:text-zinc-900">
										<?php echo esc_html( wp_date( 'F Y', mktime( 0, 0, 0, $wp_finder_month, 1, $wp_finder_year ) ) ); ?>
									</a>
									<span class="ml-2 px-1.5 py-0.5 rounded-full bg-black/5 text-[10px] font-mono text-zinc-500">
										<?php echo esc_html( number_format_i18n( count( $wp_finder_month_posts ) ) ); ?>
									</span>
								</summary>

								<div class="bg-[#fcfcfc]">
									<?php
									foreach ( $wp_finder_month_posts as $wp_finder_month_post ) :
										$GLOBALS['post'] = $wp_finder_month_post;
										setup_postdata( $GLOBALS['post'] );

										get_template_part(
											'template-parts/content',
											'archive',
											[ 'is_first' => 0 === $wp_finder_row_index ]
										);

										++$wp_finder_row_index;
									endforeach;

									wp_reset_postdata();
									?>
								</div>
							</details>
						<?php endforeach; ?>
					</div>
				</details>
			<?php endforeach; ?>
		</div>

		<?php get_template_part( 'template-parts/pagination' ); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content-none' ); ?>

	<?php endif; ?>
</main>

<?php
get_template_part( 'template-parts/window/preview-pane' );
get_footer();
