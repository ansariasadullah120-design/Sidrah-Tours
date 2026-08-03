(function () {
	'use strict';

	document.addEventListener('submit', function (event) {
		if (!event.target.matches('.ste-booking-form, .ste-document-form')) {
			return;
		}

		var button = event.target.querySelector('button[type="submit"]');
		if (button) {
			button.disabled = true;
			button.dataset.originalText = button.textContent;
			button.textContent = 'Processing...';
		}
	});

	document.addEventListener('click', function (event) {
		var button = event.target.closest('.ste-razorpay-button');
		if (!button || typeof window.Razorpay === 'undefined' || typeof window.stePublic === 'undefined') {
			return;
		}

		button.disabled = true;
		fetch(window.stePublic.restUrl + '/payments/razorpay-order', {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/json',
				'X-WP-Nonce': window.stePublic.restNonce
			},
			body: JSON.stringify({ booking_id: button.dataset.bookingId })
		})
			.then(function (response) { return response.json(); })
			.then(function (order) {
				if (!order.id) {
					throw new Error(order.message || 'Unable to create payment order.');
				}

				var checkout = new window.Razorpay({
					key: window.stePublic.razorpayKey,
					amount: order.amount,
					currency: order.currency,
					name: window.stePublic.siteName,
					order_id: order.id,
					description: 'Sidrah Tours booking deposit',
					handler: function () { window.location.reload(); }
				});
				checkout.open();
			})
			.catch(function (error) {
				window.alert(error.message);
			})
			.finally(function () {
				button.disabled = false;
			});
	});
}());
