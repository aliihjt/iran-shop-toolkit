/* Iran Shop Toolkit: size guide pop-up and order buttons. */
(function () {
	'use strict';

	var data = window.istData || {};
	function clean(text) {
		return String(text || '').replace(/\s+/g, ' ').trim();
	}

	/* ---------- Size guide ---------- */

	document.addEventListener('click', function (event) {
		var opener = event.target.closest('[data-ist-open]');
		if (opener) {
			var dialog = document.getElementById(opener.getAttribute('data-ist-open'));
			if (dialog && typeof dialog.showModal === 'function') {
				dialog.showModal();
			} else if (dialog) {
				dialog.setAttribute('open', '');
			}
			return;
		}
		var closer = event.target.closest('[data-ist-close]');
		if (closer) {
			var box = closer.closest('dialog');
			if (box && typeof box.close === 'function') {
				box.close();
			} else if (box) {
				box.removeAttribute('open');
			}
			return;
		}
		// A click on the dark backdrop closes the pop-up.
		if (event.target.classList && event.target.classList.contains('ist-dialog') && typeof event.target.close === 'function') {
			event.target.close();
		}
	});

	/* ---------- Order buttons ---------- */

	var variationPrice = '';

	function chosenOptions(form) {
		var parts = [];
		var missing = false;
		if (!form) {
			return { text: '', missing: false };
		}
		form.querySelectorAll('select[name^="attribute_"]').forEach(function (select) {
			if (!select.value) {
				missing = true;
				return;
			}
			var label = form.querySelector('label[for="' + select.id + '"]');
			var name = label ? clean(label.textContent) : select.name.replace(/^attribute_(pa_)?/, '');
			var option = select.options[select.selectedIndex];
			parts.push(name + ': ' + clean(option ? option.textContent : select.value));
		});
		return { text: parts.join('، '), missing: missing };
	}

	function buildMessage(box) {
		var form = document.querySelector('form.variations_form');
		var options = chosenOptions(form);
		var values = {
			product: box.getAttribute('data-product') || '',
			options: options.text,
			price: variationPrice || box.getAttribute('data-price') || '',
			link: box.getAttribute('data-link') || ''
		};
		// A line whose placeholder is empty (e.g. {options} on a simple product) is left out.
		var lines = [];
		(box.getAttribute('data-message') || '').split('\n').forEach(function (line) {
			var empty = false;
			var filled = line.replace(/\{(product|options|price|link)\}/g, function (all, key) {
				if (!values[key]) {
					empty = true;
				}
				return values[key];
			});
			if (!empty && filled.trim() !== '') {
				lines.push(filled);
			}
		});
		return { text: lines.join('\n'), missing: options.missing && box.getAttribute('data-variable') === '1' };
	}

	function showToast(box, text) {
		var toast = box.querySelector('.ist-toast');
		if (!toast) {
			return;
		}
		toast.textContent = text;
		toast.hidden = false;
		clearTimeout(toast._istTimer);
		toast._istTimer = setTimeout(function () { toast.hidden = true; }, 5000);
	}

	function copyText(text) {
		if (navigator.clipboard && window.isSecureContext) {
			return navigator.clipboard.writeText(text).then(function () { return true; }, function () { return fallbackCopy(text); });
		}
		return Promise.resolve(fallbackCopy(text));
	}

	function fallbackCopy(text) {
		var area = document.createElement('textarea');
		area.value = text;
		area.setAttribute('readonly', '');
		area.style.position = 'fixed';
		area.style.opacity = '0';
		document.body.appendChild(area);
		area.select();
		var ok = false;
		try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
		document.body.removeChild(area);
		return ok;
	}

	document.addEventListener('click', function (event) {
		var button = event.target.closest('.ist-order-button');
		if (!button) {
			return;
		}
		var box = button.closest('.ist-order');
		var message = buildMessage(box);

		if (message.missing) {
			event.preventDefault();
			showToast(box, data.chooseOptions || '');
			var firstEmpty = document.querySelector('form.variations_form select[name^="attribute_"]');
			if (firstEmpty) {
				firstEmpty.focus();
			}
			return;
		}

		var channel = button.getAttribute('data-channel');
		var base = button.getAttribute('href').split('?')[0];

		if (channel === 'whatsapp' || channel === 'telegram') {
			// Both open the chat with the message already typed.
			button.setAttribute('href', base + '?text=' + encodeURIComponent(message.text));
		}
		if (channel !== 'whatsapp') {
			// Telegram on older apps and Instagram cannot fill in the text: copy it too.
			copyText(message.text).then(function (ok) {
				if (ok) {
					showToast(box, data.copied || '');
				}
			});
		}
	});

	// WooCommerce tells us the price of the chosen variation.
	if (window.jQuery) {
		window.jQuery(document.body).on('found_variation', 'form.variations_form', function (e, variation) {
			var holder = document.createElement('div');
			holder.innerHTML = variation && variation.price_html ? variation.price_html : '';
			holder.querySelectorAll('.screen-reader-text, del').forEach(function (el) { el.remove(); });
			variationPrice = clean(holder.textContent);
		});
		window.jQuery(document.body).on('reset_data', 'form.variations_form', function () {
			variationPrice = '';
		});
	}
})();
