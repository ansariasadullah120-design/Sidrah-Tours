(function () {
	'use strict';
	document.addEventListener('submit', function (event) {
		if (!event.target.matches('.ste-booking-form')) {
			return;
		}
		var button = event.target.querySelector('button[type="submit"]');
		if (button) {
			button.disabled = true;
			button.dataset.originalText = button.textContent;
			button.textContent = 'Processing...';
		}
	});
}());
