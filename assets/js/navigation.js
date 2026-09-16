(function () {
	'use strict';

	var strings = window.wpFinderNav || {};
	var toggle = document.querySelector('[data-wp-finder-sidebar-toggle]');
	var drawer = document.getElementById('wp-finder-sidebar');
	var scrim = document.querySelector('[data-wp-finder-scrim]');
	var closeButton = document.querySelector('[data-wp-finder-sidebar-close]');

	if (!toggle || !drawer) {
		return;
	}

	var desktop = window.matchMedia('(min-width: 768px)');
	var isOpen = false;

	toggle.classList.remove('hidden');

	function focusable() {
		return Array.prototype.slice
			.call(
				drawer.querySelectorAll(
					'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])'
				)
			)
			.filter(function (node) {
				return null !== node.offsetParent;
			});
	}

	function open() {
		isOpen = true;
		drawer.classList.add('is-open');
		drawer.classList.remove('-translate-x-full');

		if (scrim) {
			scrim.classList.add('is-open');
		}

		toggle.setAttribute('aria-expanded', 'true');

		if (strings.hideSidebar) {
			var label = toggle.querySelector('.sr-only');

			if (label) {
				label.textContent = strings.hideSidebar;
			}
		}

		var first = focusable()[0];

		if (first) {
			first.focus();
		}
	}

	function close(restoreFocus) {
		isOpen = false;
		drawer.classList.remove('is-open');
		drawer.classList.add('-translate-x-full');

		if (scrim) {
			scrim.classList.remove('is-open');
		}

		toggle.setAttribute('aria-expanded', 'false');

		if (strings.showSidebar) {
			var label = toggle.querySelector('.sr-only');

			if (label) {
				label.textContent = strings.showSidebar;
			}
		}

		if (restoreFocus) {
			toggle.focus();
		}
	}

	toggle.addEventListener('click', function () {
		if (isOpen) {
			close(true);
		} else {
			open();
		}
	});

	if (closeButton) {
		closeButton.addEventListener('click', function () {
			close(true);
		});
	}

	if (scrim) {
		scrim.addEventListener('click', function () {
			close(true);
		});
	}

	document.addEventListener('keydown', function (event) {
		if (!isOpen) {
			return;
		}

		if ('Escape' === event.key) {
			close(true);

			return;
		}

		if ('Tab' !== event.key) {
			return;
		}

		// Keep focus inside the drawer while it covers the page.
		var items = focusable();

		if (!items.length) {
			return;
		}

		var first = items[0];
		var last = items[items.length - 1];

		if (event.shiftKey && document.activeElement === first) {
			event.preventDefault();
			last.focus();
		} else if (!event.shiftKey && document.activeElement === last) {
			event.preventDefault();
			first.focus();
		}
	});

	var onBreakpointChange = function (event) {
		if (event.matches && isOpen) {
			close(false);
		}
	};

	if (desktop.addEventListener) {
		desktop.addEventListener('change', onBreakpointChange);
	} else if (desktop.addListener) {
		desktop.addListener(onBreakpointChange);
	}
})();
