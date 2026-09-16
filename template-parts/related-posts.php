<?php
/**
 * Related posts, shown in the single view's preview pane.
 */

$args = wp_parse_args(
	$args,
	[ 'count' => 2 ]
);

$wp_finder_related = wp_finder_get_related_posts( null, (int) $args['count'] );

if ( empty( $wp_finder_related ) ) {
	return;
}
?>
<div class="mt-6">
	<h3 class="font-medium text-[13px]"><?php esc_html_e( 'Related files', 'wp-finder' ); ?></h3>

	<div class="mt-3 space-y-2">
		<?php foreach ( $wp_finder_related as $wp_finder_post ) : ?>
			<?php $wp_finder_accent = wp_finder_get_post_accent( $wp_finder_post->ID ); ?>
			<a
				href="<?php echo esc_url( get_permalink( $wp_finder_post ) ); ?>"
				class="flex gap-3 p-2 rounded-lg hover:bg-black/5 border border-transparent hover:border-black/5"
			>
				<span class="w-8 h-8 rounded <?php echo esc_attr( $wp_finder_accent['solid'] ); ?> grid place-items-center text-white text-[11px] shrink-0" aria-hidden="true">&#10022;</span>
				<span class="min-w-0">
					<span class="block text-[12px] font-medium leading-tight"><?php echo esc_html( get_the_title( $wp_finder_post ) ); ?></span>
					<span class="block text-[11px] text-zinc-500 truncate">
						<?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $wp_finder_post ) ), 6, '' ) ); ?>
					</span>
				</span>
			</a>
		<?php endforeach; ?>
	</div>
</div>
