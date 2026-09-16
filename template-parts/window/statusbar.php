<?php
/**
 * The window status bar.
 */

?>
<footer class="h-6 bg-[#f0f0f0] border-t border-black/5 flex items-center px-3 text-[11px] text-zinc-500 shrink-0">
	<?php
	wp_finder_statusbar_left();
	wp_finder_statusbar_right();
	?>
</footer>
