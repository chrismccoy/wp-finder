<?php
/**
 * The preview pane on list templates.
 */

if ( ! have_posts() ) {
	return;
}

?>
<aside
	id="wp-finder-preview"
	class="hidden xl:flex w-[310px] shrink-0 border-l border-black/5 bg-[#fafafa] p-4 flex-col overflow-auto no-scrollbar"
	aria-label="<?php esc_attr_e( 'File preview', 'wp-finder' ); ?>"
	aria-live="polite"
	data-variant="<?php echo esc_attr( wp_finder_preview_variant() ); ?>"
>
	<?php
	$wp_finder_first = $GLOBALS['wp_query']->posts[0] ?? null;

	if ( $wp_finder_first instanceof WP_Post ) {
		get_template_part(
			'template-parts/preview-card',
			null,
			[ 'post_id' => (int) $wp_finder_first->ID ]
		);
	}
	?>
</aside>
