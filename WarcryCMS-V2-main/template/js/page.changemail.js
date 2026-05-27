(function () {
	'use strict';

	var form = document.getElementById('wc-changemail-form');
	if (!form) {
		return;
	}

	var price = parseInt(form.getAttribute('data-price') || '0', 10);
	var userGold = parseInt(form.getAttribute('data-user-gold') || '0', 10);
	var submitBtn = document.getElementById('changemail-submit');
	var submitBtnMobile = document.getElementById('changemail-submit-mobile');
	var emailInput = document.getElementById('changemail-email');

	function updateSubmitState() {
		var canSubmit = userGold >= price;
		if (submitBtn) {
			submitBtn.disabled = !canSubmit;
		}
		if (submitBtnMobile) {
			submitBtnMobile.disabled = !canSubmit;
		}
	}

	form.addEventListener('submit', function (event) {
		if (userGold < price) {
			event.preventDefault();
			return;
		}

		if (emailInput && emailInput.value.trim() === '') {
			event.preventDefault();
			emailInput.focus();
		}
	});

	updateSubmitState();
})();
