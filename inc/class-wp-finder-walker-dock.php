<?php
/**
 * Navigation walker for the dock.
 */

/**
 * Draws the macOS-style dock along the bottom of every page.
 */
class WP_Finder_Walker_Dock extends Walker_Nav_Menu {

	/**
	 * How many tiles have been drawn, used to index the palette.
	 */
	protected $tile_index = 0;

	/**
	 * The dock tile palette.
	 */
	public static function tile_palette() {
		return [
			'bg-gradient-to-br from-blue-400 to-blue-600 text-white',
			'bg-white border border-black/5 text-zinc-900',
			'bg-gradient-to-br from-zinc-800 to-black text-white',
			'bg-gradient-to-br from-orange-300 to-pink-500 text-white',
			'bg-gradient-to-br from-emerald-400 to-teal-500 text-white',
			'bg-[#1a1a1a] text-white',
			'bg-gradient-to-br from-violet-500 to-fuchsia-500 text-white',
			'bg-gradient-to-br from-sky-400 to-blue-600 text-white',
		];
	}

	/**
	 * Open a submenu level.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Close a submenu level.
	 */
	public function end_lvl( &$output, $depth = 0, $args = null ) {}

	/**
	 * Draw one dock entry.
	 */
	public function start_el( &$output, $data_object, $depth = 0, $args = null, $current_object_id = 0 ) {
		$item    = $data_object;
		$classes = empty( $item->classes ) ? [] : (array) $item->classes;

		if ( in_array( 'dock-divider', $classes, true ) ) {
			$output .= '<span class="w-px h-8 bg-white/20 mb-4 mx-1" aria-hidden="true"></span>';

			return;
		}

		$palette = self::tile_palette();
		$tile    = $palette[ $this->tile_index % count( $palette ) ];
		++$this->tile_index;

		$active = in_array( 'current-menu-item', $classes, true )
			|| in_array( 'current_page_item', $classes, true )
			|| in_array( 'current-menu-parent', $classes, true );

		$title = apply_filters( 'the_title', $item->title, $item->ID );

		$output .= sprintf(
			'<a href="%1$s"%2$s%3$s class="flex flex-col items-center gap-1 group">',
			esc_url( $item->url ),
			$active ? ' aria-current="page"' : '',
			$item->target ? ' target="' . esc_attr( $item->target ) . '"' : ''
		);

		$output .= sprintf(
			'<span class="w-11 h-11 rounded-[11px] %1$s grid place-items-center text-[14px] shadow-sm transition %2$s">%3$s</span>',
			esc_attr( $tile ),
			esc_attr( $active ? 'ring-2 ring-white/60' : 'group-hover:-translate-y-1' ),
			$this->render_glyph( $item )
		);

		$output .= sprintf(
			'<span class="text-[10px] %1$s font-medium drop-shadow">%2$s</span>',
			esc_attr( $active ? 'text-white' : 'text-white/90' ),
			esc_html( $title )
		);

		$output .= '</a>';
	}

	/**
	 * Close a dock entry.
	 */
	public function end_el( &$output, $data_object, $depth = 0, $args = null ) {}

	/**
	 * Render the glyph inside a dock tile.
	 */
	protected function render_glyph( $item ) {
		$glyph = trim( (string) $item->description );

		if ( '' === $glyph ) {
			return '<i class="fa-regular fa-file" aria-hidden="true"></i>';
		}

		if ( str_starts_with( $glyph, 'fa-' ) ) {
			return '<i class="' . esc_attr( $glyph ) . '" aria-hidden="true"></i>';
		}

		return '<span aria-hidden="true">' . esc_html( $glyph ) . '</span>';
	}
}
