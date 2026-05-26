(function ($) {
	'use strict';

	function closeAllSubmenus($except) {
		$('.wc-nav__item--open').not($except).removeClass('wc-nav__item--open')
			.find('.wc-nav__trigger').attr('aria-expanded', 'false');
	}

	$(function () {
		var $nav = $('.wc-nav');
		if (!$nav.length) {
			return;
		}

		$nav.on('click', '.wc-nav__trigger', function (e) {
			e.preventDefault();
			e.stopPropagation();
			var $item = $(this).closest('.wc-nav__item--has-sub');
			var isOpen = $item.hasClass('wc-nav__item--open');
			closeAllSubmenus();
			if (!isOpen) {
				$item.addClass('wc-nav__item--open');
				$(this).attr('aria-expanded', 'true');
			}
		});

		$(document).on('click', function () {
			closeAllSubmenus();
		});

		$nav.on('click', '.wc-nav__sub', function (e) {
			e.stopPropagation();
		});
	});
}(jQuery));
