<?php
/**
 * The column header strip above a file list.
 */

$args = wp_parse_args(
	$args,
	[
		'label'   => '',
		'columns' => [],
	]
);

$wp_finder_strip = 'h-7 flex items-center px-4 gap-4 text-[11px] font-medium text-zinc-500 border-b border-black/5 shrink-0 uppercase tracking-wider';
?>
<div class="<?php echo esc_attr( $wp_finder_strip ); ?>" aria-hidden="true">
	<?php if ( ! empty( $args['columns'] ) ) : ?>
		<?php foreach ( $args['columns'] as $wp_finder_column ) : ?>
			<span class="<?php echo esc_attr( $wp_finder_column['class'] ); ?>"><?php echo esc_html( $wp_finder_column['label'] ); ?></span>
		<?php endforeach; ?>
	<?php else : ?>
		<span><?php echo esc_html( $args['label'] ); ?></span>
	<?php endif; ?>
</div>
