<?php
/**
 * A static page.
 */

$wp_finder_accent = wp_finder_get_post_accent();

$wp_finder_cta = [
	[
		'label' => get_theme_mod( 'wp_finder_cta_primary_label', '' ),
		'url'   => get_theme_mod( 'wp_finder_cta_primary_url', '' ),
		'class' => 'h-12 rounded-xl bg-zinc-900 text-white grid place-items-center text-[13px] font-medium hover:bg-zinc-800',
	],
	[
		'label' => get_theme_mod( 'wp_finder_cta_secondary_label', '' ),
		'url'   => get_theme_mod( 'wp_finder_cta_secondary_url', '' ),
		'class' => 'h-12 rounded-xl bg-black/5 border border-black/10 grid place-items-center text-[13px] font-medium hover:bg-black/10',
	],
];

$wp_finder_cta = array_values(
	array_filter( $wp_finder_cta, static fn( $button ) => '' !== trim( (string) $button['label'] ) )
);
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'p-8 md:p-12 max-w-[680px]' ); ?>>

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="w-16 h-16 rounded-[16px] overflow-hidden shadow-sm">
			<?php the_post_thumbnail( 'thumbnail', [ 'class' => 'w-full h-full object-cover' ] ); ?>
		</div>
	<?php else : ?>
		<div class="w-16 h-16 rounded-[16px] bg-gradient-to-br <?php echo esc_attr( $wp_finder_accent['gradient'] ); ?> grid place-items-center text-white text-[24px] shadow-sm" aria-hidden="true">&#10022;</div>
	<?php endif; ?>

	<h1 class="text-[32px] font-semibold leading-tight mt-6 tracking-tight"><?php the_title(); ?></h1>

	<?php if ( has_excerpt() ) : ?>
		<p class="text-[16px] leading-[1.6] text-zinc-600 mt-4"><?php echo esc_html( get_the_excerpt() ); ?></p>
	<?php endif; ?>

	<?php if ( ! empty( $wp_finder_cta ) ) : ?>
		<div class="mt-8 grid <?php echo 2 === count( $wp_finder_cta ) ? 'grid-cols-2' : 'grid-cols-1'; ?> gap-3">
			<?php foreach ( $wp_finder_cta as $wp_finder_button ) : ?>
				<a
					href="<?php echo esc_url( '' !== $wp_finder_button['url'] ? $wp_finder_button['url'] : wp_finder_blog_url() ); ?>"
					class="<?php echo esc_attr( $wp_finder_button['class'] ); ?>"
				><?php echo esc_html( $wp_finder_button['label'] ); ?></a>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="mt-12 prose prose-zinc max-w-none">
		<?php the_content(); ?>
	</div>

	<?php
	wp_link_pages(
		[
			'before' => '<div class="mt-8 flex items-center gap-2 text-[12px] text-zinc-500">' . esc_html__( 'Pages:', 'wp-finder' ),
			'after'  => '</div>',
		]
	);
	?>

	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
</article>
