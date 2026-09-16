<?php
/**
 * Previous and next post links.
 */

$wp_finder_prev = get_previous_post();
$wp_finder_next = get_next_post();

if ( ! $wp_finder_prev && ! $wp_finder_next ) {
	return;
}

$wp_finder_both = ( $wp_finder_prev && $wp_finder_next );
$wp_finder_card = 'p-4 rounded-xl border border-black/5 bg-[#fafafa] hover:bg-white transition';
?>
<nav class="mt-8 grid <?php echo $wp_finder_both ? 'grid-cols-2' : 'grid-cols-1'; ?> gap-3" aria-label="<?php esc_attr_e( 'Previous and next post', 'wp-finder' ); ?>">

	<?php if ( $wp_finder_prev ) : ?>
		<a href="<?php echo esc_url( get_permalink( $wp_finder_prev ) ); ?>" class="<?php echo esc_attr( $wp_finder_card ); ?>" rel="prev">
			<p class="text-[11px] uppercase text-zinc-500"><?php esc_html_e( 'Previous', 'wp-finder' ); ?></p>
			<p class="text-[13px] font-medium mt-1"><?php echo esc_html( get_the_title( $wp_finder_prev ) ); ?> &rarr;</p>
		</a>
	<?php endif; ?>

	<?php if ( $wp_finder_next ) : ?>
		<a href="<?php echo esc_url( get_permalink( $wp_finder_next ) ); ?>" class="<?php echo esc_attr( $wp_finder_card ); ?> <?php echo $wp_finder_both ? 'text-right' : ''; ?>" rel="next">
			<p class="text-[11px] uppercase text-zinc-500"><?php esc_html_e( 'Next', 'wp-finder' ); ?></p>
			<p class="text-[13px] font-medium mt-1"><?php echo esc_html( get_the_title( $wp_finder_next ) ); ?> &rarr;</p>
		</a>
	<?php endif; ?>
</nav>
