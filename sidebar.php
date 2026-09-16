<?php
/**
 * The Finder source list.
 */

?>
<aside
	id="wp-finder-sidebar"
	class="wp-finder-drawer absolute md:static inset-y-0 left-0 z-40 w-[250px] shrink-0 bg-[#ececef] md:bg-[#ececef]/90 border-r border-black/5 p-3 flex flex-col gap-6 overflow-auto no-scrollbar -translate-x-full md:translate-x-0"
	aria-label="<?php esc_attr_e( 'Sidebar', 'wp-finder' ); ?>"
>
	<button
		type="button"
		class="md:hidden absolute top-2 right-2 w-11 h-11 grid place-items-center rounded-md text-zinc-600 hover:bg-black/5"
		data-wp-finder-sidebar-close
	>
		<i class="fa-solid fa-xmark" aria-hidden="true"></i>
		<span class="sr-only"><?php esc_html_e( 'Close sidebar', 'wp-finder' ); ?></span>
	</button>

	<?php
	if ( is_search() ) {

		wp_finder_sidebar_search_summary();
		wp_finder_sidebar_search_filters();
		wp_finder_sidebar_categories();
		wp_finder_sidebar_footer_card( 'search' );

	} elseif ( is_category() || is_tag() || is_tax() ) {

		if ( is_tag() ) {
			wp_finder_sidebar_tags();
			wp_finder_sidebar_categories();
		} else {
			wp_finder_sidebar_categories();
			wp_finder_sidebar_tags();
		}

		wp_finder_sidebar_footer_card( 'term' );

	} elseif ( is_archive() ) {

		wp_finder_sidebar_favorites();
		wp_finder_sidebar_date_archives();
		wp_finder_sidebar_categories();
		wp_finder_sidebar_tags();
		wp_finder_sidebar_footer_card( 'archives' );

	} elseif ( is_single() ) {

		wp_finder_sidebar_favorites();
		wp_finder_sidebar_categories();
		wp_finder_sidebar_tags();
		wp_finder_sidebar_toc();
		wp_finder_sidebar_footer_card( 'progress' );

	} elseif ( is_page_template( 'template-pages/template-contact.php' ) ) {

		wp_finder_sidebar_favorites();
		wp_finder_sidebar_categories();
		wp_finder_sidebar_tags();
		wp_finder_sidebar_footer_card( 'contact' );

	} elseif ( is_page() ) {

		wp_finder_sidebar_favorites();
		wp_finder_sidebar_pages();
		wp_finder_sidebar_categories();
		wp_finder_sidebar_footer_card( 'page' );

	} elseif ( is_404() ) {

		wp_finder_sidebar_favorites();
		wp_finder_sidebar_categories();
		wp_finder_sidebar_footer_card( 'error' );

	} else {

		wp_finder_sidebar_favorites();
		wp_finder_sidebar_categories();
		wp_finder_sidebar_tags();
		wp_finder_sidebar_footer_card( 'storage' );

	}
	?>
</aside>

<div class="wp-finder-scrim absolute inset-0 z-30 bg-black/40 md:hidden" data-wp-finder-scrim aria-hidden="true"></div>
