<?php
/**
 * The dock.
 */

?>
<nav
	class="flex items-end gap-3 glass bg-white/30 border border-white/30 rounded-[18px] px-3 pt-2 pb-1 shadow-[0_12px_40px_rgba(0,0,0,.25)]"
	aria-label="<?php esc_attr_e( 'Dock', 'wp-finder' ); ?>"
>
	<?php if ( has_nav_menu( 'dock' ) ) : ?>
		<?php
		wp_nav_menu(
			[
				'theme_location' => 'dock',
				'container'      => false,
				'items_wrap'     => '%3$s',
				'depth'          => 1,
				'walker'         => new WP_Finder_Walker_Dock(),
			]
		);
		?>
	<?php else : ?>
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="flex flex-col items-center gap-1 group">
			<span class="w-11 h-11 rounded-[11px] bg-gradient-to-br from-blue-400 to-blue-600 text-white grid place-items-center text-[14px] shadow-sm transition group-hover:-translate-y-1">
				<i class="fa-solid fa-folder" aria-hidden="true"></i>
			</span>
			<span class="text-[10px] text-white/90 font-medium drop-shadow"><?php esc_html_e( 'Home', 'wp-finder' ); ?></span>
		</a>

		<a href="<?php echo esc_url( wp_finder_blog_url() ); ?>" class="flex flex-col items-center gap-1 group">
			<span class="w-11 h-11 rounded-[11px] bg-white border border-black/5 text-zinc-900 grid place-items-center text-[14px] shadow-sm transition group-hover:-translate-y-1">
				<i class="fa-regular fa-pen-to-square" aria-hidden="true"></i>
			</span>
			<span class="text-[10px] text-white/90 font-medium drop-shadow"><?php esc_html_e( 'Writing', 'wp-finder' ); ?></span>
		</a>
	<?php endif; ?>
</nav>
