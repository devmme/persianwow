//Boosts page
var CURRENCY_SILVER = 1;
var CURRENCY_GOLD = 2;

var Boosts =
{
	RealmId: 1,
	Pricing: {},

	lang: function(key, fallback)
	{
		if (typeof $LANG !== 'undefined' && $LANG[key])
		{
			return $LANG[key];
		}

		return fallback || key;
	},

	LoadPricing: function()
	{
		var $form = $('#boosts-complete-form');
		if (!$form.length)
		{
			return;
		}

		if ($form.data('realm-id'))
		{
			Boosts.RealmId = parseInt($form.data('realm-id'), 10);
		}

		var raw = $form.attr('data-pricing');
		if (raw)
		{
			try
			{
				Boosts.Pricing = JSON.parse(raw);
			}
			catch (e)
			{
				Boosts.Pricing = {};
			}
		}
	},

	UpdatePrices: function()
	{
		var boostId = $('#selected-boost-id').val();
		var duration = $('input[name="duration"]:checked').val();

		if (!boostId || boostId === '0' || !duration || !Boosts.Pricing[boostId] || !Boosts.Pricing[boostId][duration])
		{
			return;
		}

		var prices = Boosts.Pricing[boostId][duration];

		$('#select-currency').find('label').each(function()
		{
			var input = $(this).find('input');
			var currency = input.val();
			var price = prices[currency];

			if (typeof price === 'undefined')
			{
				return;
			}

			$(this).find('#price').html(price);
			input.attr('data-price-value', price);
		});
	},

	BindHandlers: function()
	{
		$('.select_boost > li > a, .wc-boosts-grid > li > button[data-boost-id]').click(function()
		{
			var $target = $(this);
			var BoostId = parseInt($target.attr('data-boost-id'), 10);
			var parent = $target.closest('li');

			if (parent.hasClass('disabled') || $target.is(':disabled'))
			{
				return false;
			}

			$('#selected-boost-id').val(BoostId);
			$('.select_boost, .wc-boosts-grid').find('li.selected').removeClass('selected');
			parent.addClass('selected');
			Boosts.UpdatePrices();

			return false;
		});

		$('input[name="duration"]').change(function()
		{
			var boostId = parseInt($('#selected-boost-id').val(), 10);
			var duration = $(this).val();

			if (boostId > 0 && Boosts.Pricing[boostId] && Boosts.Pricing[boostId][duration])
			{
				Boosts.UpdatePrices();
				return;
			}

			$.get($BaseURL + "/ajax.php?phase=21",
			{
				id: duration,
				boost: boostId
			},
			function(data)
			{
				if (typeof data.error != 'undefined')
				{
					$.fn.WarcryAlertBox('open', '<p>' + Boosts.lang('boosts.err.unexpected', 'An unexpected error occurred.') + '</p>');
				}
				else
				{
					$('#select-currency').find('label').each(function(index, element)
					{
						var input = $(element).find('input');
						var Currency = input.val();

						$(element).find('#price').html(data[Currency]);
						input.attr('data-price-value', data[Currency]);
					});
				}
			});
		});

		$('#boosts-complete-form').on('submit', function()
		{
			if ($('#selected-boost-id').val() == '0')
			{
				$.fn.WarcryAlertBox('open', '<p>' + Boosts.lang('boosts.err.no_selection', 'You did not select any boost.') + '</p>');
				return false;
			}

			var $Currency = $('input[name="currency"]:checked').val();
			var $Price = $('input[name="currency"]:checked').attr('data-price-value');

			var $Silver = 0;
			var $Gold = 0;

			switch (parseInt($Currency, 10))
			{
				case CURRENCY_SILVER:
					$Silver = $Price;
					break;
				case CURRENCY_GOLD:
					$Gold = $Price;
					break;
			}

			$.get($BaseURL + "/ajax.php?phase=4",
			{
				silver: $Silver,
				gold: $Gold,
				realm: Boosts.RealmId,
			},
			function(data)
			{
				if (data == 'OK')
				{
					$('#boosts-complete-form').off('submit');
					$('#boosts-complete-form').submit();
				}
				else
				{
					$.fn.WarcryAlertBox('open', '<p>' + data + '</p>');
				}
			});

			return false;
		});
	}
};

$(function()
{
	Boosts.LoadPricing();
	Boosts.BindHandlers();
});
