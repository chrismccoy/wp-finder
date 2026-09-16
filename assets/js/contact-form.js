/**
 * Contact form.
 */
(function () {
	'use strict';

	var config = window.wpFinderContact || {};
	var form = document.querySelector('[data-wp-finder-contact-form]');
	var status = document.querySelector('[data-wp-finder-contact-status]');
	var submit = document.querySelector('[data-wp-finder-contact-submit]');

	if (!form || !config.endpoint) {
		return;
	}

	var submitLabel = submit ? submit.textContent : '';

	function announce(message, isError) {
		if (!status) {
			return;
		}

		status.textContent = message;
		status.className = isError
			? 'mt-4 p-4 rounded-[12px] bg-amber-500/10 border border-amber-500/20 text-[13px] text-amber-900'
			: 'mt-4 p-4 rounded-[12px] bg-green-500/10 border border-green-500/20 text-[13px] text-green-800';
		status.setAttribute('role', isError ? 'alert' : 'status');
		status.setAttribute('tabindex', '-1');
		status.focus();
	}

	function markField(name, message) {
		var field = form.querySelector('[name="' + name + '"]');

		if (!field) {
			return;
		}

		var id = 'wp-finder-error-' + name;
		var existing = document.getElementById(id);

		if (!existing) {
			existing = document.createElement('p');
			existing.id = id;
			existing.className = 'text-[11px] text-amber-800 mt-1';
			field.insertAdjacentElement('afterend', existing);
		}

		existing.textContent = message;
		field.setAttribute('aria-invalid', 'true');
		field.setAttribute('aria-describedby', id);
	}

	function clearFieldErrors() {
		Array.prototype.forEach.call(
			form.querySelectorAll('[aria-invalid="true"]'),
			function (field) {
				field.removeAttribute('aria-invalid');
				field.removeAttribute('aria-describedby');
			}
		);

		Array.prototype.forEach.call(
			form.querySelectorAll('[id^="wp-finder-error-"]'),
			function (node) {
				node.remove();
			}
		);
	}

	function setBusy(sending) {
		form.setAttribute('aria-busy', sending ? 'true' : 'false');

		if (!submit) {
			return;
		}

		submit.disabled = sending;
		submit.textContent = sending ? config.sending || submitLabel : config.submitLabel || submitLabel;
	}

	form.addEventListener('submit', function (event) {
		event.preventDefault();
		clearFieldErrors();
		setBusy(true);

		var payload = {};

		new FormData(form).forEach(function (value, key) {
			payload[key] = value;
		});

		fetch(config.endpoint, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': config.nonce || ''
			},
			body: JSON.stringify(payload)
		})
			.then(function (response) {
				return response.json().then(function (body) {
					return { ok: response.ok, body: body };
				});
			})
			.then(function (result) {
				setBusy(false);

				if (result.ok) {
					form.reset();
					announce(config.successBody || '', false);

					return;
				}

				var data = result.body || {};
				var fields = (data.data && data.data.fields) || {};

				Object.keys(fields).forEach(function (name) {
					markField(name, fields[name]);
				});

				announce(data.message || config.genericError || '', true);
			})
			.catch(function () {
				setBusy(false);
				announce(config.networkError || '', true);
			});
	});

	form.addEventListener('keydown', function (event) {
		if ('Enter' === event.key && (event.metaKey || event.ctrlKey)) {
			event.preventDefault();

			if (form.requestSubmit) {
				form.requestSubmit();
			} else {
				form.dispatchEvent(new Event('submit', { cancelable: true, bubbles: true }));
			}
		}
	});
})();
