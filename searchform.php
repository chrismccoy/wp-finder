<?php
/**
 * Search form.
 */

$wp_finder_width       = isset( $args['wp_finder_width'] ) ? $args['wp_finder_width'] : 'w-[220px]';
$wp_finder_placeholder = isset( $args['wp_finder_placeholder'] )
	? $args['wp_finder_placeholder']
	: __( 'Search articles', 'wp-finder' );

$wp_finder_field_id = wp_unique_id( 'wp-finder-search-' );
?>
<form role="search" method="get" class="relative" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $wp_finder_field_id ); ?>" class="sr-only">
		<?php echo esc_html( $wp_finder_placeholder ); ?>
	</label>

	<input
		type="search"
		id="<?php echo esc_attr( $wp_finder_field_id ); ?>"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php echo esc_attr( $wp_finder_placeholder ); ?>"
		class="<?php echo esc_attr( $wp_finder_width ); ?> h-7 bg-black/[0.06] border border-black/5 rounded-full pl-7 pr-3 text-[12px] outline-none focus:bg-white focus-visible:ring-2 focus-visible:ring-blue-600"
	/>

	<i class="fa-solid fa-magnifying-glass absolute left-2.5 top-[7px] text-[11px] text-zinc-500 pointer-events-none" aria-hidden="true"></i>

	<button type="submit" class="sr-only">
		<?php esc_html_e( 'Search', 'wp-finder' ); ?>
	</button>
</form>
