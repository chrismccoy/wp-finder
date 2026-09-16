<?php
/**
 * A search result row.
 */

$args = wp_parse_args(
	$args,
	[ 'is_first' => 0 === (int) $GLOBALS['wp_query']->current_post ]
);

$wp_finder_data  = wp_finder_get_row_data();
$wp_finder_query = get_search_query();

$wp_finder_allowed = [ 'mark' => [] ];
?>
<a
	href="<?php the_permalink(); ?>"
	class="post-row<?php echo $args['is_first'] ? ' active' : ''; ?> flex items-center gap-4 px-4 h-[72px] hover:bg-blue-500/[0.08]"
	<?php echo $args['is_first'] ? 'aria-current="true"' : ''; ?>
	<?php foreach ( $wp_finder_data as $wp_finder_key => $wp_finder_value ) : ?>
		data-<?php echo esc_attr( $wp_finder_key ); ?>="<?php echo esc_attr( $wp_finder_value ); ?>"
	<?php endforeach; ?>
>
	<?php wp_finder_file_icon(); ?>

	<div class="flex-1 min-w-0">
		<h2 class="text-[13px] font-medium truncate">
			<?php echo wp_kses( wp_finder_highlight_terms( get_the_title(), $wp_finder_query ), $wp_finder_allowed ); ?>
		</h2>
		<p class="text-[12px] text-zinc-500 truncate">
			<?php
			echo wp_kses(
				wp_finder_highlight_terms(
					wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 14, '' ),
					$wp_finder_query
				),
				$wp_finder_allowed
			);
			?>
		</p>
	</div>

	<?php wp_finder_posted_on( [ 'class' => 'text-[11px] font-mono text-zinc-500 shrink-0' ] ); ?>
</a>
