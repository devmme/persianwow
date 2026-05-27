(function () {
	'use strict';

	var form = document.getElementById('wc-changepass-form');
	if (!form) {
		return;
	}

	var newInput = document.getElementById('changepass-new');
	var confirmInput = document.getElementById('changepass-confirm');
	var matchEl = document.getElementById('changepass-match');
	var submitBtn = document.getElementById('changepass-submit');

	function togglePassword(button) {
		var targetId = button.getAttribute('data-target');
		var input = document.getElementById(targetId);
		if (!input) {
			return;
		}

		var isVisible = input.type === 'text';
		input.type = isVisible ? 'password' : 'text';
		button.classList.toggle('is-visible', !isVisible);
	}

	function updateMatchState() {
		if (!newInput || !confirmInput || !matchEl) {
			return;
		}

		var confirmValue = confirmInput.value;
		if (confirmValue === '') {
			confirmInput.classList.remove('is-valid', 'is-invalid');
			matchEl.textContent = '';
			matchEl.className = 'wc-changepass-form__match';
			return;
		}

		if (newInput.value === confirmValue) {
			confirmInput.classList.add('is-valid');
			confirmInput.classList.remove('is-invalid');
			matchEl.textContent = matchEl.getAttribute('data-match-ok') || '';
			matchEl.className = 'wc-changepass-form__match is-match';
		} else {
			confirmInput.classList.add('is-invalid');
			confirmInput.classList.remove('is-valid');
			matchEl.textContent = matchEl.getAttribute('data-match-bad') || '';
			matchEl.className = 'wc-changepass-form__match is-mismatch';
		}
	}

	form.querySelectorAll('.wc-changepass-field__toggle').forEach(function (button) {
		button.addEventListener('click', function () {
			togglePassword(button);
		});
	});

	if (newInput && confirmInput) {
		newInput.addEventListener('input', updateMatchState);
		confirmInput.addEventListener('input', updateMatchState);
	}

	form.addEventListener('submit', function (event) {
		updateMatchState();

		if (newInput && confirmInput && newInput.value !== confirmInput.value) {
			event.preventDefault();
			confirmInput.focus();
		}
	});
})();
