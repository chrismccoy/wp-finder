<?php
/**
 * A single post.
 */

$wp_finder_meta        = wp_finder_get_file_meta();
$wp_finder_author_id   = (int) get_the_author_meta( 'ID' );
$wp_finder_author_bio  = get_the_author_meta( 'description' );
$wp_finder_author_post = wp_finder_get_author_post_count( $wp_finder_author_id );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'flex-1 flex flex-col min-w-0' ); ?>>

	<div class="h-7 px-4 flex items-center border-b border-black/5 bg-[#f5f5f7] text-[11px] text-zinc-500 uppercase tracking-wider shrink-0 sticky top-0 z-10">
		<?php
		printf(
			esc_html__( 'Article • %1$s • %2$s', 'wp-finder' ),
			esc_html( $wp_finder_meta['filename'] ),
			esc_html(
				sprintf(
					_n( '%s line', '%s lines', (int) $wp_finder_meta['lines'], 'wp-finder' ),
					number_format_i18n( (int) $wp_finder_meta['lines'] )
				)
			)
		);
		?>
	</div>

	<div class="max-w-[640px] mx-auto w-full p-8 md:p-10">

		<div class="flex items-center gap-2 text-[11px] font-mono text-zinc-500 flex-wrap">
			<?php wp_finder_category_pill( [ 'link' => true ] ); ?>
			<span aria-hidden="true">•</span>
			<?php wp_finder_posted_on( [ 'format' => 'M j, Y', 'class' => 'text-[11px] font-mono text-zinc-500' ] ); ?>
			<span aria-hidden="true">•</span>
			<span><?php wp_finder_reading_time(); ?></span>
		</div>

		<h1 class="serif text-[36px] font-semibold leading-[1.1] tracking-tight mt-4"><?php the_title(); ?></h1>

		<?php if ( has_excerpt() ) : ?>
			<p class="serif text-[18px] leading-[1.5] text-zinc-600 mt-4">
				<?php echo esc_html( get_the_excerpt() ); ?>
			</p>
		<?php endif; ?>

		<div class="flex items-center gap-3 mt-6 pb-8 border-b border-black/5">
			<?php echo get_avatar( $wp_finder_author_id, 32, '', '', [ 'class' => 'w-8 h-8 rounded-full shrink-0' ] ); ?>
			<div class="min-w-0">
				<p class="text-[13px] font-medium">
					<a href="<?php echo esc_url( get_author_posts_url( $wp_finder_author_id ) ); ?>" class="hover:underline">
						<?php echo esc_html( get_the_author() ); ?>
					</a>
				</p>
				<p class="text-[11px] text-zinc-500 truncate">
					<?php
					$wp_finder_bits = [];

					if ( '' !== trim( (string) $wp_finder_author_bio ) ) {
						$wp_finder_bits[] = wp_strip_all_tags( $wp_finder_author_bio );
					}

					$wp_finder_bits[] = sprintf(
						_n( '%s article', '%s articles', $wp_finder_author_post, 'wp-finder' ),
						number_format_i18n( $wp_finder_author_post )
					);

					echo esc_html( implode( ' • ', $wp_finder_bits ) );
					?>
				</p>
			</div>
		</div>

		<div class="prose prose-zinc max-w-none mt-8 leading-[1.7] text-zinc-700">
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

		<?php wp_finder_entry_tags(); ?>

		<?php get_template_part( 'template-parts/post-nav' ); ?>

		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</div>

	<div class="h-20 shrink-0" aria-hidden="true"></div>
</article>
