<?php
/**
 * A single post.
 */

get_header();
get_sidebar();

while ( have_posts() ) :
	the_post();
	?>

	<main id="primary" class="flex-1 bg-white/90 flex flex-col min-w-0 overflow-auto mac-scroll" tabindex="-1">
		<?php get_template_part( 'template-parts/content', 'single' ); ?>
	</main>

	<aside
		class="hidden xl:flex w-[310px] shrink-0 border-l border-black/5 bg-[#fafafa] p-4 flex-col overflow-auto mac-scroll"
		aria-label="<?php esc_attr_e( 'Article details', 'wp-finder' ); ?>"
	>
		<?php
		$wp_finder_categories = get_the_category();
		$wp_finder_tags       = get_the_tags();
		$wp_finder_comments   = (int) get_comments_number();
		$wp_finder_minutes    = wp_finder_get_reading_time();
		$wp_finder_reading    = sprintf(
			_n( '%s min', '%s min', $wp_finder_minutes, 'wp-finder' ),
			number_format_i18n( $wp_finder_minutes )
		);

		wp_finder_preview_hero(
			[
				'eyebrow' => $wp_finder_categories
					? $wp_finder_categories[0]->name . ' • ' . $wp_finder_reading
					: $wp_finder_reading,
			]
		);
		?>

		<div class="mt-4">
			<h2 class="font-medium text-[13px]"><?php esc_html_e( 'About this file', 'wp-finder' ); ?></h2>

			<p class="text-[13px] leading-[1.5] text-zinc-600 mt-2">
				<?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 24 ) ); ?>
			</p>

			<div class="flex gap-2 mt-4">
				<a
					href="<?php echo esc_url( wp_finder_blog_url() ); ?>"
					class="flex-1 h-8 bg-zinc-900 text-white rounded-full text-[12px] font-medium grid place-items-center hover:bg-zinc-800"
				><?php esc_html_e( 'Back to blog', 'wp-finder' ); ?></a>

				<a
					href="<?php the_permalink(); ?>"
					class="h-8 w-8 grid place-items-center bg-black/5 rounded-full text-[12px] hover:bg-black/10"
					target="_blank"
					rel="noopener noreferrer"
				>
					<span class="sr-only"><?php esc_html_e( 'Open in a new tab', 'wp-finder' ); ?></span>
					<span aria-hidden="true">&#8599;</span>
				</a>
			</div>

			<?php get_template_part( 'template-parts/related-posts' ); ?>

			<dl class="pt-4 mt-4 border-t border-black/5 text-[11px] font-mono text-zinc-500 space-y-1">
				<div>
					<dt class="inline"><?php esc_html_e( 'Comments:', 'wp-finder' ); ?></dt>
					<dd class="inline"><?php echo esc_html( number_format_i18n( $wp_finder_comments ) ); ?></dd>
				</div>

				<?php if ( $wp_finder_categories ) : ?>
					<div>
						<dt class="inline"><?php esc_html_e( 'Category:', 'wp-finder' ); ?></dt>
						<dd class="inline">
							<a href="<?php echo esc_url( get_category_link( $wp_finder_categories[0]->term_id ) ); ?>" class="underline hover:text-zinc-700">
								<?php echo esc_html( $wp_finder_categories[0]->name ); ?>
							</a>
						</dd>
					</div>
				<?php endif; ?>

				<?php if ( $wp_finder_tags && ! is_wp_error( $wp_finder_tags ) ) : ?>
					<div>
						<dt class="inline"><?php esc_html_e( 'Tag:', 'wp-finder' ); ?></dt>
						<dd class="inline">
							<a href="<?php echo esc_url( get_tag_link( $wp_finder_tags[0]->term_id ) ); ?>" class="underline hover:text-zinc-700">
								<?php echo esc_html( $wp_finder_tags[0]->name ); ?>
							</a>
						</dd>
					</div>
				<?php endif; ?>

				<div>
					<dt class="inline"><?php esc_html_e( 'Updated:', 'wp-finder' ); ?></dt>
					<dd class="inline"><?php echo esc_html( get_the_modified_date() ); ?></dd>
				</div>
			</dl>
		</div>

		<?php if ( $wp_finder_comments > 0 ) : ?>
			<div class="mt-auto pt-4">
				<a href="#comments" class="h-8 bg-blue-600 text-white rounded-full text-[12px] grid place-items-center hover:bg-blue-700">
					<?php
					printf(
						esc_html( _n( 'Jump to %s comment ↓', 'Jump to %s comments ↓', $wp_finder_comments, 'wp-finder' ) ),
						esc_html( number_format_i18n( $wp_finder_comments ) )
					);
					?>
				</a>
			</div>
		<?php endif; ?>
	</aside>

	<?php
endwhile;

get_footer();
