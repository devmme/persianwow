var $coinPriceToman = window.iranianCoinPriceToman || 50000;
var $startingCoins = 10;
var $selectedCoins = $startingCoins;

function submitIranianPaymentForm()
{
	var coins = parseInt($('#selected-coins-input').val(), 10);
	if (isNaN(coins) || coins < 1) { coins = 1; }
	if (coins > 1000) { coins = 1000; }
	$('#selected-coins-input-hidden').val(coins);
	$('#iranian-payment-form').submit();
	return false;
}

function updateInfoPane(val)
{
	var total = val * $coinPriceToman;
	$('#payment-infoPane-price').html(total.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ','));
	$selectedCoins = val;
}

$(document).ready(function()
{
	$('#selected-coins-input').keydown(function(event)
	{
		if (event.keyCode == 46 || event.keyCode == 8 || event.keyCode == 9 || event.keyCode == 27 ||
			(event.keyCode == 65 && event.ctrlKey === true) ||
			(event.keyCode >= 35 && event.keyCode <= 39))
		{
			return;
		}
		if ((event.keyCode < 48 || event.keyCode > 57) && (event.keyCode < 96 || event.keyCode > 105))
		{
			event.preventDefault();
		}
	});

	$('#selected-coins-input').keyup(function()
	{
		var currentValue = parseInt($('#selected-coins-input').val(), 10);
		if (isNaN(currentValue) || currentValue < 1) { currentValue = 1; $('#selected-coins-input').val(1); }
		else if (currentValue > 1000) { currentValue = 1000; $('#selected-coins-input').val(1000); }
		updateInfoPane(currentValue);
	});

	$('#payment-increase-coins').on('click', function()
	{
		var currentValue = parseInt($('#selected-coins-input').val(), 10) || 1;
		if (currentValue < 1000) { currentValue += 1; }
		$('#selected-coins-input').val(currentValue);
		updateInfoPane(currentValue);
		return false;
	});

	$('#payment-decrease-coins').on('click', function()
	{
		var currentValue = parseInt($('#selected-coins-input').val(), 10) || 1;
		if (currentValue > 1) { currentValue -= 1; }
		$('#selected-coins-input').val(currentValue);
		updateInfoPane(currentValue);
		return false;
	});
});
