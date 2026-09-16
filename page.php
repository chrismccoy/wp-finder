<?php
/**
 * A static page.
 */

get_header();
get_sidebar();

while ( have_posts() ) :
	the_post();

	$wp_finder_meta    = wp_finder_get_file_meta();
	$wp_finder_minutes = wp_finder_get_reading_time();
	?>

	<main id="primary" class="flex-1 bg-white/90 flex flex-col min-w-0 overflow-auto no-scrollbar" tabindex="-1">

		<div class="h-7 px-4 flex items-center border-b border-black/5 bg-[#f5f5f7] text-[11px] text-zinc-500 uppercase tracking-wider shrink-0">
			<?php
			printf(
				esc_html__( 'Preview — %s', 'wp-finder' ),
				esc_html( $wp_finder_meta['filename'] )
			);
			?>
		</div>

		<?php get_template_part( 'template-parts/content', 'page' ); ?>
	</main>

	<aside
		class="hidden xl:flex w-[310px] shrink-0 border-l border-black/5 bg-[#fafafa] p-4 flex-col overflow-auto no-scrollbar"
		aria-label="<?php esc_attr_e( 'Page details', 'wp-finder' ); ?>"
	>
		<?php
		wp_finder_preview_hero(
			[
				'eyebrow' => sprintf(
					_n( 'Page • %s min', 'Page • %s min', $wp_finder_minutes, 'wp-finder' ),
					number_format_i18n( $wp_finder_minutes )
				),
			]
		);
		?>

		<?php if ( has_excerpt() ) : ?>
			<p class="mt-4 text-[13px] text-zinc-600 leading-[1.5]"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<div class="mt-4 flex flex-col gap-2">
			<a
				href="<?php echo esc_url( wp_finder_blog_url() ); ?>"
				class="h-8 bg-zinc-900 text-white rounded-full text-[12px] grid place-items-center hover:bg-zinc-800"
			><?php esc_html_e( 'Read blog', 'wp-finder' ); ?></a>

			<a
				href="<?php echo esc_url( home_url( '/' ) ); ?>"
				class="h-8 bg-black/5 rounded-full text-[12px] grid place-items-center hover:bg-black/10"
			><?php esc_html_e( 'Home', 'wp-finder' ); ?></a>
		</div>

		<dl class="pt-4 mt-4 border-t border-black/5 text-[11px] font-mono text-zinc-500 space-y-1">
			<div>
				<dt class="inline"><?php esc_html_e( 'Type:', 'wp-finder' ); ?></dt>
				<dd class="inline"><?php esc_html_e( 'Page', 'wp-finder' ); ?></dd>
			</div>
			<div>
				<dt class="inline"><?php esc_html_e( 'Size:', 'wp-finder' ); ?></dt>
				<dd class="inline"><?php echo esc_html( $wp_finder_meta['size'] ); ?></dd>
			</div>
			<div>
				<dt class="inline"><?php esc_html_e( 'Updated:', 'wp-finder' ); ?></dt>
				<dd class="inline"><?php echo esc_html( get_the_modified_date() ); ?></dd>
			</div>
		</dl>
	</aside>

	<?php
endwhile;

get_footer();
