<?php
/**
 * The list footer: a result summary on the left, page controls on the right.
 */

$args = wp_parse_args(
	$args,
	[ 'query' => null ]
);
?>
<div class="h-[52px] border-t border-black/5 flex items-center justify-between gap-4 px-4 bg-[#fafafa] shrink-0">
	<?php
	wp_finder_result_summary( $args['query'] );
	wp_finder_pagination( $args['query'] );
	?>
</div>
