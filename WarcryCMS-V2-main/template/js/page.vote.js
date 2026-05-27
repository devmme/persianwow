(function ($) {
	'use strict';

	function pad(n) {
		return n < 10 ? '0' + n : String(n);
	}

	function formatRemaining(seconds) {
		if (seconds <= 0) {
			return '';
		}
		var days = Math.floor(seconds / 86400);
		seconds -= days * 86400;
		var hours = Math.floor(seconds / 3600);
		seconds -= hours * 3600;
		var minutes = Math.floor(seconds / 60);
		seconds -= minutes * 60;

		if (days > 0) {
			return days + 'd ' + pad(hours) + 'h';
		}
		if (hours > 0) {
			return pad(hours) + 'h ' + pad(minutes) + 'm';
		}
		return pad(minutes) + 'm ' + pad(seconds) + 's';
	}

	function bindVoteLinks() {
		$(document).on('click', 'a[data-vote-url]', function (e) {
			var url = $(this).attr('data-vote-url');
			if (url && url !== '#') {
				window.open(url, '_blank', 'noopener,noreferrer');
			}
		});
	}

	function tickTimers() {
		var now = Math.floor(Date.now() / 1000);
		$('[data-vote-until]').each(function () {
			var $el = $(this);
			var until = parseInt($el.attr('data-vote-until'), 10) || 0;
			if (!until) {
				return;
			}
			var left = until - now;
			var label = $el.attr('data-vote-label') || '{time}';
			if (left <= 0) {
				$el.text(label.replace('{time}', '').replace(/\s+$/, ''));
				return;
			}
			$el.text(label.replace('{time}', formatRemaining(left)));
		});
	}

	$(function () {
		bindVoteLinks();
		tickTimers();
		if ($('[data-vote-until]').length) {
			setInterval(tickTimers, 1000);
		}
	});
})(jQuery);
