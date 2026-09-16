/**
 * Reading progress meter.
 */
(function () {
	'use strict';

	var bar = document.querySelector('[data-wp-finder-progress-bar]');
	var label = document.querySelector('[data-wp-finder-progress-label]');
	var pane = document.getElementById('primary');

	if (!bar || !pane) {
		return;
	}

	var ticking = false;

	function update() {
		var scrollable = pane.scrollHeight - pane.clientHeight;
		var percent = scrollable > 0 ? Math.round((pane.scrollTop / scrollable) * 100) : 0;

		percent = Math.max(0, Math.min(100, percent));

		bar.style.width = percent + '%';

		if (label) {
			label.textContent = percent + '%';
		}

		ticking = false;
	}

	function onScroll() {
		if (ticking) {
			return;
		}

		ticking = true;
		window.requestAnimationFrame(update);
	}

	pane.addEventListener('scroll', onScroll, { passive: true });
	window.addEventListener('resize', onScroll, { passive: true });

	update();
})();
