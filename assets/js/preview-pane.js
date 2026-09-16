/**
 * File preview pane.
 *
 * Selecting a row in the file list shows that file's details beside it instead
 * of navigating away, the way a file browser does. The server has already
 * rendered the first file's preview, so this script only ever replaces an
 * existing card, never fills an empty pane.
 */
(function () {
	'use strict';

	var strings = window.wpFinderPreview || {};
	var list = document.getElementById('wp-finder-list');
	var pane = document.getElementById('wp-finder-preview');

	if (!list || !pane) {
		return;
	}

	var rows = Array.prototype.slice.call(list.querySelectorAll('.post-row'));

	if (!rows.length) {
		return;
	}

	var variant = pane.getAttribute('data-variant') || 'list';

	function el(tag, className, text) {
		var node = document.createElement(tag);

		if (className) {
			node.className = className;
		}

		if (text) {
			node.textContent = text;
		}

		return node;
	}

	function metaRow(label, value, href) {
		var row = el('div');

		row.appendChild(el('dt', 'inline', label));

		var dd = el('dd', 'inline');

		if (href) {
			var link = el('a', 'underline hover:text-zinc-700', value);
			link.href = href;
			dd.appendChild(link);
		} else {
			dd.textContent = value;
		}

		row.appendChild(dd);

		return row;
	}

	function heading() {
		if ('archive' === variant) {
			return strings.archivedHeading || '';
		}

		if ('search' === variant) {
			return strings.resultHeading || '';
		}

		return strings.aboutHeading || '';
	}

	function render(row) {
		var data = row.dataset;
		var href = row.getAttribute('href');
		var fragment = document.createDocumentFragment();

		var hero = el(
			'div',
			'relative w-full aspect-[4/3] rounded-xl overflow-hidden bg-gradient-to-br ' +
				(data.color || '') +
				' p-4 flex flex-col justify-end text-white shadow-inner'
		);

		if (data.thumb) {
			var image = el('img', 'absolute inset-0 w-full h-full object-cover');
			image.src = data.thumb;
			image.alt = '';
			image.setAttribute('fetchpriority', 'high');
			hero.appendChild(image);

			var scrim = el(
				'div',
				'absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent'
			);
			scrim.setAttribute('aria-hidden', 'true');
			hero.appendChild(scrim);
		}

		var eyebrow = [data.cat, data.read].filter(Boolean).join(' • ');

		if (eyebrow) {
			hero.appendChild(
				el('span', 'relative text-[10px] uppercase tracking-widest opacity-80', eyebrow)
			);
		}

		hero.appendChild(
			el('h2', 'relative text-[18px] font-semibold leading-tight mt-1', data.title || '')
		);

		fragment.appendChild(hero);

		var body = el('div', 'mt-4');

		body.appendChild(el('h3', 'font-medium text-[13px]', heading()));

		if (data.desc) {
			body.appendChild(el('p', 'text-[13px] leading-[1.5] text-zinc-600 mt-2', data.desc));
		}

		var actions = el('div', 'flex gap-2 mt-4');

		var open = el(
			'a',
			'flex-1 h-8 bg-zinc-900 text-white rounded-full text-[12px] font-medium grid place-items-center hover:bg-zinc-800',
			strings.openArticle || ''
		);
		open.href = href;
		open.setAttribute('data-wp-finder-preview-open', '');
		actions.appendChild(open);

		var newTab = el(
			'a',
			'h-8 w-8 grid place-items-center bg-black/5 rounded-full text-[12px] hover:bg-black/10'
		);
		newTab.href = href;
		newTab.target = '_blank';
		newTab.rel = 'noopener noreferrer';
		newTab.appendChild(el('span', 'sr-only', strings.openInNewTab || ''));

		var arrow = el('span', null, '↗');
		arrow.setAttribute('aria-hidden', 'true');
		newTab.appendChild(arrow);
		actions.appendChild(newTab);

		body.appendChild(actions);

		var meta = el(
			'dl',
			'pt-4 mt-4 border-t border-black/5 text-[11px] font-mono text-zinc-500 space-y-1'
		);

		if ('archive' === variant && data.date) {
			meta.appendChild(metaRow(strings.dateLabel || '', data.date));
		}

		if (data.cat) {
			meta.appendChild(metaRow(strings.categoryLabel || '', data.cat, data.catLink));
		}

		if (data.tag) {
			meta.appendChild(metaRow(strings.tagLabel || '', data.tag, data.tagLink));
		}

		if ('archive' !== variant) {
			if (data.read) {
				meta.appendChild(metaRow(strings.readLabel || '', data.read));
			}

			if (data.date) {
				meta.appendChild(metaRow(strings.dateLabel || '', data.date));
			}
		}

		body.appendChild(meta);

		if ('archive' === variant && strings.archiveNote) {
			var note = el('div', 'mt-6 p-3 rounded-xl bg-amber-500/10 border border-amber-500/20');
			note.appendChild(el('p', 'text-[11px] text-amber-800', strings.archiveNote));
			body.appendChild(note);
		}

		fragment.appendChild(body);

		pane.textContent = '';
		pane.appendChild(fragment);
	}

	function select(row, moveFocus) {
		rows.forEach(function (other) {
			other.classList.remove('active');
			other.removeAttribute('aria-current');
		});

		row.classList.add('active');
		row.setAttribute('aria-current', 'true');

		render(row);

		if (moveFocus) {
			var open = pane.querySelector('[data-wp-finder-preview-open]');

			if (open) {
				open.focus();
				open.addEventListener(
					'keydown',
					function (event) {
						if ('Escape' === event.key) {
							row.focus();
						}
					},
					{ once: false }
				);
			}
		}
	}

	rows.forEach(function (row, index) {
		row.addEventListener('click', function (event) {
			if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || 0 !== event.button) {
				return;
			}

			event.preventDefault();

			select(row, 0 === event.detail);
		});

		row.addEventListener('keydown', function (event) {
			var next = null;

			if ('ArrowDown' === event.key) {
				next = rows[index + 1];
			} else if ('ArrowUp' === event.key) {
				next = rows[index - 1];
			} else if ('Home' === event.key) {
				next = rows[0];
			} else if ('End' === event.key) {
				next = rows[rows.length - 1];
			}

			if (next) {
				event.preventDefault();
				next.focus();
				select(next, false);
			}
		});
	});
})();
