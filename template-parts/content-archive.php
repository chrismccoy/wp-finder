<?php
/**
 * A file row nested inside a date-archive month.
 */

$args = wp_parse_args(
	$args,
	[ 'is_first' => false ]
);

$wp_finder_data       = wp_finder_get_row_data();
$wp_finder_categories = get_the_category();
?>
<a
	href="<?php the_permalink(); ?>"
	class="post-row<?php echo $args['is_first'] ? ' active' : ''; ?> flex items-center gap-4 px-10 h-[56px] hover:bg-blue-500/[0.08]"
	<?php echo $args['is_first'] ? 'aria-current="true"' : ''; ?>
	<?php foreach ( $wp_finder_data as $wp_finder_key => $wp_finder_value ) : ?>
		data-<?php echo esc_attr( $wp_finder_key ); ?>="<?php echo esc_attr( $wp_finder_value ); ?>"
	<?php endforeach; ?>
>
	<?php wp_finder_file_icon( [ 'size' => 'sm' ] ); ?>

	<div class="flex-1 min-w-0">
		<h3 class="text-[13px] font-medium truncate"><?php the_title(); ?></h3>
		<p class="text-[11px] text-zinc-500 truncate">
			<?php
			echo esc_html( wp_finder_get_relative_date() );

			if ( ! empty( $wp_finder_categories ) ) {
				echo esc_html( ' • ' . $wp_finder_categories[0]->name );
			}
			?>
		</p>
	</div>

	<?php wp_finder_posted_on( [ 'class' => 'text-[11px] font-mono text-zinc-500 shrink-0' ] ); ?>
</a>
