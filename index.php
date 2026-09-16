<?php
/**
 * The file list.
 */

get_header();
get_sidebar();
?>

<main id="primary" class="flex-1 bg-white/90 flex flex-col min-w-0" tabindex="-1">

	<?php wp_finder_screen_reader_title(); ?>

	<?php if ( have_posts() ) : ?>

		<?php
		get_template_part(
			'template-parts/list-header',
			null,
			[
				'columns' => [
					[
						'label' => __( 'Icon', 'wp-finder' ),
						'class' => 'w-[44px]',
					],
					[
						'label' => __( 'Name', 'wp-finder' ),
						'class' => 'flex-1',
					],
					[
						'label' => __( 'Category', 'wp-finder' ),
						'class' => 'hidden lg:block w-[110px]',
					],
					[
						'label' => __( 'Date', 'wp-finder' ),
						'class' => 'w-[90px] text-right',
					],
				],
			]
		);
		?>

		<div id="wp-finder-list" class="flex-1 overflow-auto no-scrollbar divide-y divide-black/[0.04]">
			<?php
			while ( have_posts() ) :
				the_post();

				get_template_part( 'template-parts/content' );
			endwhile;
			?>
		</div>

		<?php get_template_part( 'template-parts/pagination' ); ?>

	<?php else : ?>

		<?php get_template_part( 'template-parts/content-none' ); ?>

	<?php endif; ?>
</main>

<?php
get_template_part( 'template-parts/window/preview-pane' );
get_footer();
