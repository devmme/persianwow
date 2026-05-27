var Levels =
{
	RealmId: 1,

	lang: function(key, fallback)
	{
		if (typeof $LANG !== 'undefined' && $LANG[key])
		{
			return $LANG[key];
		}

		return fallback || key;
	},

	init: function()
	{
		var $form = $('#levels-complete-form');
		if (!$form.length)
		{
			return;
		}

		if ($form.data('realm-id'))
		{
			Levels.RealmId = parseInt($form.data('realm-id'), 10);
		}

		Levels.bindSelection();
		Levels.bindSubmit($form);
		Levels.updateSummary();
	},

	bindSelection: function()
	{
		$(document).on('change', 'input[name="character"], input[name="levels"]', function()
		{
			Levels.updateSummary();
		});
	},

	getSelectedCharacter: function()
	{
		var $input = $('input[name="character"]:checked');
		if (!$input.length)
		{
			return null;
		}

		return {
			name: $input.val(),
			meta: $input.data('meta') || ''
		};
	},

	getSelectedPackage: function()
	{
		var $input = $('input[name="levels"]:checked');
		if (!$input.length)
		{
			return null;
		}

		return {
			id: $input.val(),
			label: $input.data('label') || '',
			rewards: $input.data('rewards') || '',
			price: parseInt($input.data('price'), 10) || 0
		};
	},

	updateSummary: function()
	{
		var character = Levels.getSelectedCharacter();
		var pkg = Levels.getSelectedPackage();
		var $submit = $('#levels-submit-btn');

		$('#levels-summary-character').text(
			character ? character.name : Levels.lang('levels.summary_empty', 'Not selected')
		).toggleClass('is-muted', !character);

		if (character && character.meta)
		{
			$('#levels-summary-character-meta').text(character.meta).show();
		}
		else
		{
			$('#levels-summary-character-meta').hide().text('');
		}

		$('#levels-summary-package').text(
			pkg ? pkg.label : Levels.lang('levels.summary_empty', 'Not selected')
		).toggleClass('is-muted', !pkg);

		if (pkg && pkg.rewards)
		{
			$('#levels-summary-rewards').text(pkg.rewards).show();
		}
		else
		{
			$('#levels-summary-rewards').hide().text('');
		}

		$('#levels-summary-total').text(
			pkg ? pkg.price + ' ' + Levels.lang('levels.gold_coins_short', 'Gold Coins') : '—'
		);

		if ($submit.length)
		{
			$submit.prop('disabled', !(character && pkg));
		}
	},

	bindSubmit: function($form)
	{
		$form.on('submit', function()
		{
			if (!Levels.getSelectedCharacter())
			{
				$.fn.WarcryAlertBox('open', '<p>' + Levels.lang('levels.err.no_character', 'Please select a character first.') + '</p>');
				return false;
			}

			if (!Levels.getSelectedPackage())
			{
				$.fn.WarcryAlertBox('open', '<p>' + Levels.lang('levels.err.no_package', 'Please select a level package first.') + '</p>');
				return false;
			}

			var price = Levels.getSelectedPackage().price;

			$.get($BaseURL + '/ajax.php?phase=4',
			{
				silver: 0,
				gold: price,
				realm: Levels.RealmId
			},
			function(data)
			{
				if (data === 'OK')
				{
					$form.off('submit');
					$form.submit();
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
	Levels.init();
});
