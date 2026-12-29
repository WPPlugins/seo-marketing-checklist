/* SEO PLUGIN — settings page behaviour.
 * The checklist toggles live inside the main settings form, so they save
 * together with everything else on a single Save click. This script updates
 * the visual status labels and shows/hides the inline document editor when
 * a document toggle is flipped.
 *
 * The change listener is delegated on document, so it works no matter when
 * the script loads relative to the DOM.
 */
(function () {
	'use strict';

	function onReady(fn) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', fn);
		} else {
			fn();
		}
	}

	function updateRow(input) {
		var checked = !!input.checked;
		var item = input.closest('.ai-seo-checklist-item');
		if (item) {
			item.classList.remove('ai-seo-item-ok');
			item.classList.remove('ai-seo-item-off');
			item.classList.remove('ai-seo-item-missing');
			item.classList.add(checked ? 'ai-seo-item-ok' : 'ai-seo-item-off');
		}
		var action = input.closest('.ai-seo-checklist-action');
		var status = action ? action.querySelector('.ai-seo-toggle-status') : null;
		if (status) {
			status.textContent = checked ? 'Enabled' : 'Disabled';
		}
	}

	onReady(function () {
		// Sync all rows once at load (covers pre-checked toggles).
		document.querySelectorAll('.ai-seo-toggle').forEach(updateRow);

		// Delegated change handler: survives late script loading and any
		// markup rendered after this file executes.
		document.addEventListener('change', function (event) {
			var input = event.target;
			if (input && input.classList && input.classList.contains('ai-seo-toggle')) {
				updateRow(input);
			}
		});
	});
})();
