<?php
/**
 * A file row in the list.
 */

$args = wp_parse_args(
	$args,
	[
		'variant'  => 'list',
		'is_first' => 0 === (int) $GLOBALS['wp_query']->current_post,
	]
);

$wp_finder_compact = ( 'compact' === $args['variant'] );
$wp_finder_data    = wp_finder_get_row_data();
?>
<a
	href="<?php the_permalink(); ?>"
	class="post-row<?php echo $args['is_first'] ? ' active' : ''; ?> flex items-center gap-4 px-4 h-[64px] hover:bg-blue-500/[0.08]"
	<?php echo $args['is_first'] ? 'aria-current="true"' : ''; ?>
	<?php foreach ( $wp_finder_data as $wp_finder_key => $wp_finder_value ) : ?>
		data-<?php echo esc_attr( $wp_finder_key ); ?>="<?php echo esc_attr( $wp_finder_value ); ?>"
	<?php endforeach; ?>
>
	<?php wp_finder_file_icon(); ?>

	<div class="flex-1 min-w-0">
		<h2 class="text-[13px] font-medium truncate"><?php the_title(); ?></h2>
		<p class="text-[12px] text-zinc-500 truncate">
			<?php echo esc_html( wp_trim_words( get_the_excerpt(), 10, '' ) ); ?>
		</p>
	</div>

	<?php if ( ! $wp_finder_compact ) : ?>
		<span class="hidden lg:block w-[110px]"><?php wp_finder_category_pill(); ?></span>
	<?php endif; ?>

	<span class="<?php echo $wp_finder_compact ? 'shrink-0' : 'w-[90px] text-right'; ?>">
		<?php wp_finder_posted_on(); ?>
	</span>
</a>
