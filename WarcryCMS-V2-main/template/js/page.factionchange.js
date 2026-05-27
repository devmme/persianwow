var FactionChange =
{
	RealmId: 1,
	Price: 0,
	UserGold: 0,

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
		var $form = $('#faction-complete-form');
		if (!$form.length)
		{
			return;
		}

		if ($form.data('realm-id'))
		{
			FactionChange.RealmId = parseInt($form.data('realm-id'), 10);
		}

		FactionChange.Price = parseInt($form.data('price'), 10) || 0;
		FactionChange.UserGold = parseInt($form.data('user-gold'), 10) || 0;

		FactionChange.bindSelection();
		FactionChange.bindSubmit($form);
		FactionChange.updateSummary();
	},

	bindSelection: function()
	{
		$(document).on('change', 'input[name="character"]', function()
		{
			FactionChange.updateSummary();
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
			meta: $input.data('meta') || '',
			faction: $input.data('faction') || '',
			newFaction: $input.data('new-faction') || ''
		};
	},

	factionLabel: function(slug)
	{
		if (slug === 'alliance')
		{
			return FactionChange.lang('faction.faction_alliance', 'Alliance');
		}

		if (slug === 'horde')
		{
			return FactionChange.lang('faction.faction_horde', 'Horde');
		}

		return '';
	},

	updateSummary: function()
	{
		var character = FactionChange.getSelectedCharacter();
		var $submit = $('#faction-submit-btn');
		var hasCharacters = $('input[name="character"]').length > 0;
		var canAfford = FactionChange.UserGold >= FactionChange.Price;

		$('#faction-summary-character').text(
			character ? character.name : FactionChange.lang('faction.summary_empty', 'Not selected')
		).toggleClass('is-muted', !character);

		if (character && character.meta)
		{
			$('#faction-summary-character-meta').text(character.meta).show();
		}
		else
		{
			$('#faction-summary-character-meta').hide().text('');
		}

		var $factionRow = $('#faction-summary-faction-row');
		if (character && character.faction && character.newFaction)
		{
			$('#faction-summary-current')
				.text(FactionChange.factionLabel(character.faction))
				.removeClass('wc-faction-badge--alliance wc-faction-badge--horde')
				.addClass('wc-faction-badge--' + character.faction);
			$('#faction-summary-new')
				.text(FactionChange.factionLabel(character.newFaction))
				.removeClass('wc-faction-badge--alliance wc-faction-badge--horde')
				.addClass('wc-faction-badge--' + character.newFaction);
			$factionRow.show();
		}
		else
		{
			$factionRow.hide();
		}

		$('#faction-summary-total').text(
			FactionChange.Price + ' ' + FactionChange.lang('faction.gold_coins_short', 'Gold Coins')
		);

		var $balance = $('#faction-summary-balance');
		$balance.text(FactionChange.UserGold);
		$balance.toggleClass('is-low', !canAfford);

		if ($submit.length)
		{
			$submit.prop('disabled', !(hasCharacters && character && canAfford));
		}
	},

	bindSubmit: function($form)
	{
		$form.on('submit', function()
		{
			if (!FactionChange.getSelectedCharacter())
			{
				$.fn.WarcryAlertBox('open', '<p>' + FactionChange.lang('faction.err.no_character', 'Please select a character first.') + '</p>');
				return false;
			}

			if (FactionChange.UserGold < FactionChange.Price)
			{
				$.fn.WarcryAlertBox('open', '<p>' + FactionChange.lang('faction.err.insufficient_balance', 'You do not have enough Gold Coins.') + '</p>');
				return false;
			}

			$.get($BaseURL + '/ajax.php?phase=4',
			{
				silver: 0,
				gold: FactionChange.Price,
				realm: FactionChange.RealmId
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
	FactionChange.init();
});
