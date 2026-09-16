/**
 * Share button.
 */
(function () {
	'use strict';

	var strings = window.wpFinderShare || {};
	var button = document.querySelector('[data-wp-finder-share]');

	if (!button) {
		return;
	}

	var url = button.getAttribute('data-share-url') || window.location.href;
	var title = button.getAttribute('data-share-title') || document.title;
	var original = button.textContent;
	var resetTimer = null;

	function flash(message) {
		if (!message) {
			return;
		}

		button.textContent = message;

		window.clearTimeout(resetTimer);

		resetTimer = window.setTimeout(function () {
			button.textContent = original;
		}, 2000);
	}

	button.addEventListener('click', function () {
		if (navigator.share) {
			navigator.share({ title: title, url: url }).catch(function () {
				// Dismissing the share sheet is not a failure worth reporting.
			});

			return;
		}

		if (navigator.clipboard && navigator.clipboard.writeText) {
			navigator.clipboard
				.writeText(url)
				.then(function () {
					flash(strings.copied);
				})
				.catch(function () {
					flash(strings.failed);
				});

			return;
		}

		window.location.href =
			'mailto:?subject=' + encodeURIComponent(title) + '&body=' + encodeURIComponent(url);
	});
})();
