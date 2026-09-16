/**
 * Comment form keyboard shortcut.
 */
(function () {
	'use strict';

	var form = document.getElementById('commentform');

	if (!form) {
		return;
	}

	form.addEventListener('keydown', function (event) {
		if ('Enter' !== event.key || (!event.metaKey && !event.ctrlKey)) {
			return;
		}

		event.preventDefault();

		if (form.requestSubmit) {
			form.requestSubmit();
		} else {
			form.submit();
		}
	});
})();
