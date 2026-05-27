(function () {
	'use strict';

	var scratch = document.getElementById('wcLotteryScratch');
	var canvas = document.getElementById('wcLotteryCanvas');
	if (!scratch || !canvas) {
		return;
	}

	var enabled = canvas.getAttribute('data-enabled') === '1';
	var progressFill = document.getElementById('wcLotteryProgressFill');
	var progressLabel = document.getElementById('wcLotteryProgressLabel');
	var revealThreshold = 0.6;
	var revealed = false;
	var scratching = false;
	var ctx = canvas.getContext('2d');
	var dpr = Math.min(window.devicePixelRatio || 1, 2);

	function resizeCanvas() {
		var rect = scratch.getBoundingClientRect();
		var w = Math.max(1, Math.round(rect.width));
		var h = Math.max(1, Math.round(rect.height));
		canvas.width = w * dpr;
		canvas.height = h * dpr;
		ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		drawCover(w, h);
	}

	function drawCover(w, h) {
		var g = ctx.createLinearGradient(0, 0, w, h);
		g.addColorStop(0, '#6a6a72');
		g.addColorStop(0.35, '#e8e8ec');
		g.addColorStop(0.55, '#b8b8c0');
		g.addColorStop(0.78, '#9a9aa4');
		g.addColorStop(1, '#5a5a62');
		ctx.globalCompositeOperation = 'source-over';
		ctx.fillStyle = g;
		ctx.fillRect(0, 0, w, h);

		ctx.fillStyle = 'rgba(255, 255, 255, 0.08)';
		for (var i = 0; i < 80; i++) {
			ctx.fillRect(Math.random() * w, Math.random() * h, 1 + Math.random() * 2, 1);
		}

		ctx.fillStyle = '#2a2218';
		ctx.textAlign = 'center';
		ctx.font = 'bold ' + Math.round(h * 0.11) + 'px Georgia, serif';
		ctx.fillText(
			enabled ? (scratch.getAttribute('data-scratch-title') || 'SCRATCH TO REVEAL') : (scratch.getAttribute('data-locked-title') || 'SCRATCH TICKET'),
			w / 2,
			h * 0.44
		);
		ctx.font = Math.round(h * 0.065) + 'px Georgia, serif';
		ctx.fillText(
			enabled ? (scratch.getAttribute('data-scratch-sub') || '') : (scratch.getAttribute('data-locked-sub') || ''),
			w / 2,
			h * 0.58
		);
	}

	function pointerPos(e) {
		var rect = canvas.getBoundingClientRect();
		var t = e.touches ? e.touches[0] : e;
		return {
			x: (t.clientX - rect.left) * (canvas.width / dpr / rect.width),
			y: (t.clientY - rect.top) * (canvas.height / dpr / rect.height)
		};
	}

	function eraseAt(p) {
		var radius = Math.max(14, canvas.width / dpr / 18);
		ctx.globalCompositeOperation = 'destination-out';
		ctx.beginPath();
		ctx.arc(p.x, p.y, radius, 0, Math.PI * 2);
		ctx.fill();
	}

	function scratchedRatio() {
		var data = ctx.getImageData(0, 0, canvas.width, canvas.height).data;
		var cleared = 0;
		var step = 16;
		var total = 0;
		for (var i = 3; i < data.length; i += 4 * step) {
			total++;
			if (data[i] === 0) {
				cleared++;
			}
		}
		return total ? cleared / total : 0;
	}

	function updateProgress(ratio) {
		var pct = Math.min(100, Math.round(ratio * 100));
		if (progressFill) {
			progressFill.style.width = pct + '%';
		}
		if (progressLabel) {
			var need = Math.round(revealThreshold * 100);
			progressLabel.textContent = pct + '% — ' + (scratch.getAttribute('data-progress-hint') || '').replace(':need', String(need));
		}
	}

	function tryReveal() {
		var ratio = scratchedRatio();
		updateProgress(ratio);
		if (revealed || ratio < revealThreshold) {
			return;
		}
		revealed = true;
		canvas.style.pointerEvents = 'none';
		scratch.classList.add('is-revealing');
		window.setTimeout(function () {
			var form = document.getElementById('wcLotteryRevealForm');
			if (form) {
				form.submit();
			}
		}, 650);
	}

	function onScratch(e) {
		if (!scratching || revealed || !enabled) {
			return;
		}
		e.preventDefault();
		eraseAt(pointerPos(e));
		tryReveal();
	}

	resizeCanvas();
	window.addEventListener('resize', resizeCanvas);

	if (!enabled) {
		return;
	}

	canvas.addEventListener('mousedown', function (e) {
		scratching = true;
		onScratch(e);
	});
	window.addEventListener('mouseup', function () {
		scratching = false;
	});
	canvas.addEventListener('mousemove', onScratch);
	canvas.addEventListener('touchstart', function (e) {
		scratching = true;
		onScratch(e);
	}, { passive: false });
	canvas.addEventListener('touchmove', onScratch, { passive: false });
	window.addEventListener('touchend', function () {
		scratching = false;
	});
})();
