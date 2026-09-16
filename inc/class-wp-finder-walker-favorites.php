<?php
/**
 * Navigation walker for the Favorites source list.
 */

/**
 * Draws the sidebar Favorites menu.
 */
class WP_Finder_Walker_Favorites extends Walker_Nav_Menu {

	/**
	 * Open a submenu level.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Close a submenu level.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Draw one Favorites row.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$classes = empty( $item->classes ) ? [] : (array) $item->classes;
		$active  = in_array( 'current-menu-item', $classes, true ) || in_array( 'current_page_item', $classes, true );
		$state   = wp_finder_sidebar_row_classes( $active ? 'accent' : 'default' );

		$glyph = trim( (string) $item->description );
		$glyph = '' !== $glyph ? $glyph : '○';

		$title = apply_filters( 'the_title', $item->title, $item->ID );
		$count = $this->resolve_count( $item );

		$output .= sprintf(
			'<a href="%1$s"%2$s%3$s class="%4$s">',
			esc_url( $item->url ),
			$active ? ' aria-current="page"' : '',
			$item->target ? ' target="' . esc_attr( $item->target ) . '"' : '',
			esc_attr( $state['row'] )
		);

		$output .= sprintf(
			'<span>%1$s %2$s</span>',
			esc_html( $glyph ),
			esc_html( $title )
		);

		if ( null !== $count ) {
			$output .= sprintf(
				'<span class="%1$s">%2$s</span>',
				esc_attr( $state['count'] ),
				esc_html( number_format_i18n( $count ) )
			);
		}

		$output .= '</a>';
	}

	/**
	 * Close a Favorites row.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {}

	/**
	 * Work out the count badge for a menu item, if it has one.
	 */
	protected function resolve_count( $item ) {
		if ( 'taxonomy' === $item->type ) {
			$term = get_term( (int) $item->object_id );

			return $term instanceof WP_Term ? (int) $term->count : null;
		}

		if ( 'post_type_archive' === $item->type && 'post' === $item->object ) {
			return wp_finder_get_published_count();
		}

		if ( 'custom' === $item->type ) {
			$url = untrailingslashit( (string) $item->url );

			if ( $url === untrailingslashit( wp_finder_blog_url() ) ) {
				return wp_finder_get_published_count();
			}

			if ( str_contains( $url, 'featured=1' ) ) {
				return wp_finder_get_featured_count();
			}
		}

		if ( 'post_type' === $item->type && 'page' === $item->object ) {
			$posts_page = (int) get_option( 'page_for_posts' );

			if ( $posts_page && $posts_page === (int) $item->object_id ) {
				return wp_finder_get_published_count();
			}
		}

		return null;
	}
}
