<?php
/**
 * The contents of the preview pane for one file.
 */

$args = wp_parse_args(
	$args,
	[
		'post_id' => 0,
		'variant' => wp_finder_preview_variant(),
	]
);

$wp_finder_id = (int) $args['post_id'];

if ( ! $wp_finder_id ) {
	return;
}

$wp_finder_permalink  = get_permalink( $wp_finder_id );
$wp_finder_categories = get_the_category( $wp_finder_id );
$wp_finder_tags       = get_the_tags( $wp_finder_id );
$wp_finder_minutes    = wp_finder_get_reading_time( $wp_finder_id );
$wp_finder_reading    = sprintf(
	_n( '%s min', '%s min', $wp_finder_minutes, 'wp-finder' ),
	number_format_i18n( $wp_finder_minutes )
);

$wp_finder_eyebrow = $wp_finder_categories
	? $wp_finder_categories[0]->name . ' • ' . $wp_finder_reading
	: $wp_finder_reading;

$wp_finder_headings = [
	'archive' => __( 'Archived', 'wp-finder' ),
	'search'  => __( 'Search result', 'wp-finder' ),
];

$wp_finder_heading = $wp_finder_headings[ $args['variant'] ] ?? __( 'About this file', 'wp-finder' );
?>
<?php
wp_finder_preview_hero(
	[
		'post_id' => $wp_finder_id,
		'eyebrow' => $wp_finder_eyebrow,
	]
);
?>

<div class="mt-4">
	<h3 class="font-medium text-[13px]"><?php echo esc_html( $wp_finder_heading ); ?></h3>

	<p class="text-[13px] leading-[1.5] text-zinc-600 mt-2">
		<?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $wp_finder_id ) ), 24 ) ); ?>
	</p>

	<div class="flex gap-2 mt-4">
		<a
			href="<?php echo esc_url( $wp_finder_permalink ); ?>"
			class="flex-1 h-8 bg-zinc-900 text-white rounded-full text-[12px] font-medium grid place-items-center hover:bg-zinc-800"
		><?php esc_html_e( 'Open article', 'wp-finder' ); ?></a>

		<a
			href="<?php echo esc_url( $wp_finder_permalink ); ?>"
			class="h-8 w-8 grid place-items-center bg-black/5 rounded-full text-[12px] hover:bg-black/10"
			target="_blank"
			rel="noopener noreferrer"
		>
			<span class="sr-only"><?php esc_html_e( 'Open in a new tab', 'wp-finder' ); ?></span>
			<span aria-hidden="true">&#8599;</span>
		</a>
	</div>

	<dl class="pt-4 mt-4 border-t border-black/5 text-[11px] font-mono text-zinc-500 space-y-1">
		<?php if ( 'archive' === $args['variant'] ) : ?>
			<div>
				<dt class="inline"><?php esc_html_e( 'Date:', 'wp-finder' ); ?></dt>
				<dd class="inline"><?php echo esc_html( get_the_date( 'M j, Y', $wp_finder_id ) ); ?></dd>
			</div>
			<div>
				<dt class="inline"><?php esc_html_e( 'Year:', 'wp-finder' ); ?></dt>
				<dd class="inline">
					<a href="<?php echo esc_url( get_year_link( (int) get_the_date( 'Y', $wp_finder_id ) ) ); ?>" class="underline hover:text-zinc-700">
						<?php echo esc_html( get_the_date( 'Y', $wp_finder_id ) ); ?>
					</a>
				</dd>
			</div>
		<?php endif; ?>

		<?php if ( $wp_finder_categories ) : ?>
			<div>
				<dt class="inline"><?php esc_html_e( 'Category:', 'wp-finder' ); ?></dt>
				<dd class="inline">
					<a href="<?php echo esc_url( get_category_link( $wp_finder_categories[0]->term_id ) ); ?>" class="underline hover:text-zinc-700">
						<?php echo esc_html( $wp_finder_categories[0]->name ); ?>
					</a>
				</dd>
			</div>
		<?php endif; ?>

		<?php if ( $wp_finder_tags && ! is_wp_error( $wp_finder_tags ) ) : ?>
			<div>
				<dt class="inline"><?php esc_html_e( 'Tag:', 'wp-finder' ); ?></dt>
				<dd class="inline">
					<a href="<?php echo esc_url( get_tag_link( $wp_finder_tags[0]->term_id ) ); ?>" class="underline hover:text-zinc-700">
						<?php echo esc_html( $wp_finder_tags[0]->name ); ?>
					</a>
				</dd>
			</div>
		<?php endif; ?>

		<?php if ( 'archive' !== $args['variant'] ) : ?>
			<div>
				<dt class="inline"><?php esc_html_e( 'Read:', 'wp-finder' ); ?></dt>
				<dd class="inline"><?php echo esc_html( $wp_finder_reading ); ?></dd>
			</div>
			<div>
				<dt class="inline"><?php esc_html_e( 'Date:', 'wp-finder' ); ?></dt>
				<dd class="inline"><?php echo esc_html( wp_finder_get_relative_date( $wp_finder_id ) ); ?></dd>
			</div>
		<?php endif; ?>
	</dl>

	<?php if ( 'archive' === $args['variant'] ) : ?>
		<div class="mt-6 p-3 rounded-xl bg-amber-500/10 border border-amber-500/20">
			<p class="text-[11px] text-amber-800">
				<?php esc_html_e( 'Archive view groups by date. Choose a year or month in the sidebar to filter.', 'wp-finder' ); ?>
			</p>
		</div>
	<?php endif; ?>
</div>
