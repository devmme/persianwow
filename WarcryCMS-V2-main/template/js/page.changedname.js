(function () {
	'use strict';

	var form = document.getElementById('wc-changedname-form');
	if (!form) {
		return;
	}

	var CURRENCY_GOLD = 2;
	var CURRENCY_SILVER = 1;

	var displayInput = document.getElementById('changedname-display');
	var countEl = document.getElementById('changedname-count');
	var summaryCostEl = document.getElementById('changedname-summary-cost');
	var balanceWarningEl = document.getElementById('changedname-balance-warning');
	var balanceGoldEl = document.getElementById('changedname-balance-gold');
	var balanceSilverEl = document.getElementById('changedname-balance-silver');
	var submitBtn = document.getElementById('changedname-submit');
	var submitMobileBtn = document.getElementById('changedname-submit-mobile');
	var currencyInputs = form.querySelectorAll('input[name="currency"]');

	var costGold = parseInt(form.getAttribute('data-cost-gold'), 10) || 10;
	var costSilver = parseInt(form.getAttribute('data-cost-silver'), 10) || 100;
	var userGold = parseInt(form.getAttribute('data-user-gold'), 10) || 0;
	var userSilver = parseInt(form.getAttribute('data-user-silver'), 10) || 0;

	var goldLabel = '';
	var silverLabel = '';

	function getSelectedCurrency() {
		var selected = form.querySelector('input[name="currency"]:checked');
		return selected ? parseInt(selected.value, 10) : CURRENCY_GOLD;
	}

	function getSelectedCost() {
		return getSelectedCurrency() === CURRENCY_GOLD ? costGold : costSilver;
	}

	function hasEnoughBalance() {
		if (getSelectedCurrency() === CURRENCY_GOLD) {
			return userGold >= costGold;
		}
		return userSilver >= costSilver;
	}

	function updateSubmitButtons() {
		var enabled = hasEnoughBalance() && displayInput && displayInput.value.trim().length >= 5;
		[submitBtn, submitMobileBtn].forEach(function (btn) {
			if (btn) {
				btn.disabled = !enabled;
			}
		});
		if (balanceWarningEl) {
			balanceWarningEl.hidden = hasEnoughBalance();
		}
	}

	function updateSummary() {
		var currency = getSelectedCurrency();
		var cost = getSelectedCost();

		if (summaryCostEl) {
			if (currency === CURRENCY_GOLD) {
				summaryCostEl.textContent = cost + ' ' + goldLabel;
			} else {
				summaryCostEl.textContent = cost + ' ' + silverLabel;
			}
		}

		if (balanceGoldEl) {
			balanceGoldEl.classList.toggle('is-low', userGold < costGold);
		}
		if (balanceSilverEl) {
			balanceSilverEl.classList.toggle('is-low', userSilver < costSilver);
		}

		updateSubmitButtons();
	}

	function updateCharCount() {
		if (!displayInput || !countEl) {
			return;
		}

		var len = displayInput.value.length;
		var template = countEl.getAttribute('data-template') || '{current} / {max}';
		countEl.textContent = template
			.replace('{current}', String(len))
			.replace('{max}', '32');

		countEl.classList.remove('is-warning', 'is-invalid');
		if (len > 0 && len < 5) {
			countEl.classList.add('is-invalid');
		} else if (len > 28) {
			countEl.classList.add('is-warning');
		}

		updateSubmitButtons();
	}

	currencyInputs.forEach(function (input) {
		var pill = input.parentElement;
		if (pill && pill.querySelector('.wc-changedname-option__pill')) {
			var labelText = pill.querySelector('.wc-changedname-option__pill');
			if (input.value === String(CURRENCY_GOLD) && !goldLabel) {
				goldLabel = labelText ? labelText.textContent.replace(/^\d+\s*/, '').trim() : 'Gold Coins';
			}
			if (input.value === String(CURRENCY_SILVER) && !silverLabel) {
				silverLabel = labelText ? labelText.textContent.replace(/^\d+\s*/, '').trim() : 'Silver Coins';
			}
		}

		input.addEventListener('change', updateSummary);
	});

	if (displayInput) {
		displayInput.addEventListener('input', updateCharCount);
		updateCharCount();
	}

	updateSummary();
})();
