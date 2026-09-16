<?php
/**
 * The empty state, shown when a list has no results.
 */

?>
<section class="flex-1 flex flex-col items-center justify-center p-8 text-center">

	<div class="w-[64px] h-[64px] rounded-[16px] bg-zinc-900 grid place-items-center text-white text-[24px] shadow-inner" aria-hidden="true">
		<i class="fa-regular fa-folder-open"></i>
	</div>

	<h2 class="text-[16px] font-medium text-zinc-900 mt-6">
		<?php if ( is_search() ) : ?>
			<?php
			printf(
				esc_html__( 'Nothing matches “%s”', 'wp-finder' ),
				esc_html( get_search_query() )
			);
			?>
		<?php else : ?>
			<?php esc_html_e( 'This folder is empty', 'wp-finder' ); ?>
		<?php endif; ?>
	</h2>

	<p class="text-[13px] text-zinc-500 mt-2 max-w-[380px] leading-[1.5]">
		<?php if ( is_search() ) : ?>
			<?php esc_html_e( 'Check the spelling, try a broader term, or browse the categories in the sidebar.', 'wp-finder' ); ?>
		<?php else : ?>
			<?php esc_html_e( 'Nothing has been filed here yet. Try another category, or search from the title bar.', 'wp-finder' ); ?>
		<?php endif; ?>
	</p>

	<div class="mt-8 w-full max-w-[280px]">
		<?php get_search_form( [ 'wp_finder_width' => 'w-full' ] ); ?>
	</div>

	<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="mt-6 text-[13px] text-blue-600 hover:underline">
		<?php
		$wp_finder_total = wp_finder_get_published_count();

		printf(
			esc_html( _n( '← Back to all %s article', '← Back to all %s articles', $wp_finder_total, 'wp-finder' ) ),
			esc_html( number_format_i18n( $wp_finder_total ) )
		);
		?>
	</a>
</section>
