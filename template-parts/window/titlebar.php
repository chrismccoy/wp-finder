<?php
/**
 * The window title bar.
 */

$wp_finder_btn_ghost = 'h-7 px-3 bg-black/5 rounded-full text-[12px] grid place-items-center hover:bg-black/10 whitespace-nowrap';
$wp_finder_btn_solid = 'h-7 px-3 bg-zinc-900 text-white rounded-full text-[12px] grid place-items-center hover:bg-zinc-800 whitespace-nowrap';
?>
<header class="h-[52px] shrink-0 flex items-center px-4 gap-4 border-b border-black/[0.08] bg-white/70">

	<div class="flex gap-2 shrink-0" aria-hidden="true">
		<span class="w-3 h-3 rounded-full bg-[#ff5f57] border border-black/10"></span>
		<span class="w-3 h-3 rounded-full bg-[#ffbd2e] border border-black/10"></span>
		<span class="w-3 h-3 rounded-full bg-[#28c940] border border-black/10"></span>
	</div>

	<?php wp_finder_sidebar_toggle(); ?>

	<div class="flex items-center gap-2 text-[13px] min-w-0">
		<?php
		wp_finder_site_badge();
		wp_finder_titlebar_path();
		?>
	</div>

	<div class="ml-auto flex items-center gap-2 shrink-0">
		<?php if ( is_single() ) : ?>
			<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="<?php echo esc_attr( $wp_finder_btn_ghost ); ?>">
				<?php esc_html_e( '← All posts', 'wp-finder' ); ?>
			</a>
			<button
				type="button"
				class="<?php echo esc_attr( $wp_finder_btn_solid ); ?>"
				data-wp-finder-share
				data-share-url="<?php echo esc_url( get_permalink() ); ?>"
				data-share-title="<?php echo esc_attr( get_the_title() ); ?>"
			><?php esc_html_e( 'Share ↗', 'wp-finder' ); ?></button>

		<?php elseif ( is_page() ) : ?>
			<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="<?php echo esc_attr( $wp_finder_btn_ghost ); ?>">
				<?php esc_html_e( '← Blog', 'wp-finder' ); ?>
			</a>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo esc_attr( $wp_finder_btn_solid ); ?>">
				<?php esc_html_e( 'Home', 'wp-finder' ); ?>
			</a>

		<?php elseif ( is_404() ) : ?>
			<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="<?php echo esc_attr( $wp_finder_btn_solid ); ?>">
				<?php esc_html_e( 'Go to Blog', 'wp-finder' ); ?>
			</a>

		<?php elseif ( is_search() ) : ?>
			<div class="hidden sm:block">
				<?php get_search_form( [ 'wp_finder_width' => 'w-[220px]' ] ); ?>
			</div>
			<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="<?php echo esc_attr( $wp_finder_btn_ghost ); ?>">
				<?php esc_html_e( 'Clear', 'wp-finder' ); ?>
			</a>

		<?php elseif ( is_category() || is_tag() || is_tax() ) : ?>
			<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="<?php echo esc_attr( $wp_finder_btn_ghost ); ?>">
				<?php esc_html_e( '← All', 'wp-finder' ); ?>
			</a>

		<?php elseif ( is_archive() ) : ?>
			<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="<?php echo esc_attr( $wp_finder_btn_ghost ); ?>">
				<?php esc_html_e( '← Back to List', 'wp-finder' ); ?>
			</a>
			<div class="hidden sm:block">
				<?php
				get_search_form(
					[
						'wp_finder_width'       => 'w-[180px]',
						'wp_finder_placeholder' => __( 'Search archives', 'wp-finder' ),
					]
				);
				?>
			</div>

		<?php else : ?>
			<div class="hidden sm:block">
				<?php get_search_form(); ?>
			</div>
		<?php endif; ?>
	</div>
</header>
