<?php
/**
 * Not found.
 */

get_header();
get_sidebar();

$wp_finder_recent = new WP_Query(
	[
		'post_type'              => 'post',
		'post_status'            => 'publish',
		'posts_per_page'         => 2,
		'ignore_sticky_posts'    => true,
		'no_found_rows'          => true,
		'update_post_meta_cache' => false,
	]
);

$wp_finder_path = isset( $_SERVER['REQUEST_URI'] )
	? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
	: '';

$wp_finder_cta = [
	[
		'label' => get_theme_mod( 'wp_finder_cta_primary_label', '' ),
		'url'   => get_theme_mod( 'wp_finder_cta_primary_url', '' ),
		'class' => 'h-9 px-5 bg-zinc-900 text-white rounded-full text-[13px] font-medium grid place-items-center hover:bg-zinc-800',
	],
	[
		'label' => get_theme_mod( 'wp_finder_cta_secondary_label', '' ),
		'url'   => get_theme_mod( 'wp_finder_cta_secondary_url', '' ),
		'class' => 'h-9 px-5 bg-black/5 rounded-full text-[13px] font-medium grid place-items-center hover:bg-black/10',
	],
];
?>

<main id="primary" class="flex-1 bg-white/90 flex flex-col items-center justify-center p-8 text-center overflow-auto no-scrollbar" tabindex="-1">

	<div class="w-[88px] h-[88px] rounded-[22px] bg-zinc-900 grid place-items-center text-white text-[36px] shadow-inner" aria-hidden="true">?</div>

	<h1 class="text-[48px] font-bold tracking-tight mt-6">404</h1>

	<h2 class="text-[16px] font-medium text-zinc-900 mt-2">
		<?php
		if ( '' !== $wp_finder_path ) {
			printf(
				esc_html__( 'The file “%s” can’t be found.', 'wp-finder' ),
				esc_html( $wp_finder_path )
			);
		} else {
			esc_html_e( 'That file can’t be found.', 'wp-finder' );
		}
		?>
	</h2>

	<p class="text-[13px] text-zinc-500 mt-2 max-w-[380px] leading-[1.5]">
		<?php esc_html_e( 'It may have been moved or deleted. Check the name and try again, or search from here.', 'wp-finder' ); ?>
	</p>

	<div class="mt-8 flex gap-2 flex-wrap justify-center">
		<?php foreach ( $wp_finder_cta as $wp_finder_button ) : ?>
			<?php if ( '' !== trim( (string) $wp_finder_button['label'] ) ) : ?>
				<a
					href="<?php echo esc_url( '' !== $wp_finder_button['url'] ? $wp_finder_button['url'] : wp_finder_blog_url() ); ?>"
					class="<?php echo esc_attr( $wp_finder_button['class'] ); ?>"
				><?php echo esc_html( $wp_finder_button['label'] ); ?></a>
			<?php endif; ?>
		<?php endforeach; ?>
	</div>

	<div class="mt-10 w-full max-w-[280px]">
		<?php get_search_form( [ 'wp_finder_width' => 'w-full' ] ); ?>
	</div>

	<?php if ( $wp_finder_recent->have_posts() ) : ?>
		<div class="mt-12 w-full max-w-[420px] text-left">
			<h2 class="text-[11px] font-bold text-zinc-500 uppercase tracking-widest mb-3"><?php esc_html_e( 'Recent files', 'wp-finder' ); ?></h2>

			<div class="border border-black/5 rounded-xl overflow-hidden divide-y divide-black/5 bg-white">
				<?php
				while ( $wp_finder_recent->have_posts() ) :
					$wp_finder_recent->the_post();

					$wp_finder_categories = get_the_category();
					?>
					<a href="<?php the_permalink(); ?>" class="flex items-center gap-3 px-4 h-[56px] hover:bg-blue-500/5">
						<?php wp_finder_file_icon( [ 'size' => 'sm' ] ); ?>
						<span class="min-w-0">
							<span class="block text-[13px] font-medium truncate"><?php the_title(); ?></span>
							<span class="block text-[11px] text-zinc-500 truncate">
								<?php
								echo esc_html( wp_finder_get_relative_date() );

								if ( ! empty( $wp_finder_categories ) ) {
									echo esc_html( ' • ' . $wp_finder_categories[0]->name );
								}
								?>
							</span>
						</span>
					</a>
					<?php
				endwhile;

				wp_reset_postdata();
				?>
			</div>
		</div>
	<?php endif; ?>
</main>

<aside
	class="hidden xl:flex w-[310px] shrink-0 border-l border-black/5 bg-[#fafafa] p-4 flex-col overflow-auto no-scrollbar"
	aria-label="<?php esc_attr_e( 'Where to go next', 'wp-finder' ); ?>"
>
	<div class="w-full aspect-[4/3] rounded-xl bg-zinc-900 p-4 flex flex-col justify-center items-center text-white text-center">
		<span class="text-[32px]" aria-hidden="true"><i class="fa-regular fa-folder-open"></i></span>
		<p class="text-[16px] font-semibold mt-2"><?php esc_html_e( 'File not found', 'wp-finder' ); ?></p>
		<p class="text-[12px] opacity-60 mt-1"><?php esc_html_e( 'Error code: 404', 'wp-finder' ); ?></p>
	</div>

	<div class="mt-4 space-y-2">
		<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="flex justify-between items-center px-3 py-2 rounded-md bg-blue-600 text-white text-[13px] hover:bg-blue-700">
			<span><?php esc_html_e( 'Browse all articles', 'wp-finder' ); ?></span>
			<span aria-hidden="true">&rarr;</span>
		</a>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex justify-between items-center px-3 py-2 rounded-md bg-white border border-black/10 text-[13px] hover:border-black/20">
			<span><?php esc_html_e( 'Go home', 'wp-finder' ); ?></span>
			<span aria-hidden="true">&rarr;</span>
		</a>
	</div>

	<?php if ( '' !== $wp_finder_path ) : ?>
		<dl class="mt-auto pt-4 border-t border-black/5 text-[11px] font-mono text-zinc-500">
			<div>
				<dt class="inline"><?php esc_html_e( 'Path:', 'wp-finder' ); ?></dt>
				<dd class="inline break-all"><?php echo esc_html( $wp_finder_path ); ?></dd>
			</div>
			<div>
				<dt class="inline"><?php esc_html_e( 'Status:', 'wp-finder' ); ?></dt>
				<dd class="inline">404</dd>
			</div>
		</dl>
	<?php endif; ?>
</aside>

<?php
get_footer();
