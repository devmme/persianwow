<?php
if (!defined('init_pages')) { header('HTTP/1.0 404 not found'); exit; }

$CORE->loggedInOrReturn();
require_once $config['RootPath'].'/engine/helpers/account_modules.php';
require_once $config['RootPath'].'/engine/helpers/lottery.php';

warcry_lottery_ensure_tables();

$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];
$warcryModernLottery = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();

if (!warcry_lottery_enabled()) {
	$TPL->SetTitle(__('lottery.disabled_title'));
	$TPL->LoadHeader();
	if ($warcryModernLottery) {
		echo '<div class="content_holder"><div class="wc-page-lottery"><div class="wc-lottery-intro"><h1 class="wc-lottery-intro__title">'.__('account.panel_title').'</h1><a class="wc-lottery-intro__back" href="'.$accountUrl.'">'.__('account.nav.back').'</a></div><p style="text-align:center;color:#9a9080;padding:24px 0;">'.__('lottery.disabled_message').'</p></div></div>';
	} else {
		echo '<div class="content_holder"><div class="container_2 account"><div class="cont-image"><div class="container_3 account_sub_header"><div class="grad"><div class="page-title">'.__('lottery.disabled_title').'</div><a href="'.$accountUrl.'">'.__('account.nav.back').'</a></div></div><p style="padding:30px;text-align:center;">'.__('lottery.disabled_message').'</p></div></div></div>';
	}
	$TPL->LoadFooter();
	exit;
}

$title = warcry_lottery_title();
$desc = trim((string)warcry_account_module_get('lottery_description', ''));
$lotteryLead = ($desc !== '') ? $desc : __('lottery.lead_default');
$cost = warcry_lottery_cost();
$accountId = (int)$CURUSER->get('id');
$goldBalance = (int)$CURUSER->get('gold');
$canAfford = $goldBalance >= $cost;
$activeTicket = warcry_lottery_active_ticket($accountId);
$pending = warcry_lottery_inventory($accountId, 'pending');
$claimed = warcry_lottery_inventory($accountId, 'claimed');

$characterOptions = '';
$CORE->load_ServerModule('character');
$chars = new server_Character();
if ($chars->setRealm($CURUSER->GetRealm()) && ($res = $chars->getAccountCharacters())) {
	while ($c = $res->fetch()) {
		$characterOptions .= '<option value="'.warcry_lottery_h($c['name']).'">'.warcry_lottery_h($c['name']).' — Lv '.(int)$c['level'].'</option>';
	}
}
unset($chars);

$TPL->SetTitle($title);

if ($warcryModernLottery) {
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-lottery.css', false, RESOURCE_LOAD_PRIO_LOW);
}

$TPL->LoadHeader();

if ($warcryModernLottery):
?>
<div class="content_holder">
	<div class="wc-page-lottery">

		<div class="wc-lottery-intro">
			<h1 class="wc-lottery-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-lottery-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('lottery');
		$success = $ERRORS->successPrint('lottery');
		if ($error || $success):
		?>
		<div class="wc-lottery-alerts">
			<?php
			if ($error) { echo $error; }
			if ($success) { echo $success; }
			unset($error, $success);
			?>
		</div>
		<?php endif; ?>

		<div class="wc-lottery-layout">

			<aside class="wc-lottery-sidebar">
				<section class="wc-lottery-card wc-lottery-section">
					<header class="wc-lottery-card__head">
						<h2><?php echo __('lottery.inventory_title'); ?></h2>
						<p><?php echo __('lottery.inventory_hint'); ?></p>
					</header>
					<div class="wc-lottery-card__body">
						<?php if (!$pending): ?>
						<div class="wc-lottery-empty">
							<span class="wc-lottery-empty__icon" aria-hidden="true">🎁</span>
							<p><?php echo __('lottery.no_pending'); ?></p>
						</div>
						<?php else: ?>
						<div class="wc-lottery-inventory-list">
							<?php foreach ($pending as $it): ?>
							<form class="wc-lottery-reward wc-lottery-reward--pending" action="<?php echo $baseUrl; ?>/execute.php?take=lottery_claim" method="post">
								<img src="<?php echo warcry_lottery_icon_url($it['icon']); ?>" alt="">
								<div>
									<span class="wc-lottery-reward__name"><?php echo warcry_lottery_h($it['item_name']); ?> ×<?php echo (int)$it['quantity']; ?></span>
									<span class="wc-lottery-reward__meta"><?php echo __('lottery.won_at', array('date' => date('Y-m-d H:i', (int)$it['created_at']))); ?></span>
								</div>
								<div class="wc-lottery-reward__claim">
									<input type="hidden" name="inventory_id" value="<?php echo (int)$it['id']; ?>">
									<select name="character" required="required">
										<option value=""><?php echo __('lottery.choose_character'); ?></option>
										<?php echo $characterOptions; ?>
									</select>
									<button type="submit" class="wc-lottery-btn wc-lottery-btn--claim"><?php echo __('lottery.claim'); ?></button>
								</div>
							</form>
							<?php endforeach; ?>
						</div>
						<?php endif; ?>
					</div>
				</section>

				<section class="wc-lottery-card wc-lottery-section">
					<header class="wc-lottery-card__head">
						<h2><?php echo __('lottery.claimed_title'); ?></h2>
					</header>
					<div class="wc-lottery-card__body">
						<?php if (!$claimed): ?>
						<div class="wc-lottery-empty">
							<span class="wc-lottery-empty__icon" aria-hidden="true">📜</span>
							<p><?php echo __('lottery.no_claimed'); ?></p>
						</div>
						<?php else: ?>
						<div class="wc-lottery-inventory-list">
							<?php $i = 0; foreach ($claimed as $it): if (++$i > 10) break; ?>
							<div class="wc-lottery-reward">
								<img src="<?php echo warcry_lottery_icon_url($it['icon']); ?>" alt="">
								<div>
									<span class="wc-lottery-reward__name"><?php echo warcry_lottery_h($it['item_name']); ?> ×<?php echo (int)$it['quantity']; ?></span>
									<span class="wc-lottery-reward__meta"><?php echo __('lottery.sent_to', array(
										'character' => $it['character_name'],
										'date' => date('Y-m-d H:i', (int)$it['claimed_at']),
									)); ?></span>
								</div>
							</div>
							<?php endforeach; ?>
						</div>
						<?php endif; ?>
					</div>
				</section>
			</aside>

			<section class="wc-lottery-card wc-lottery-game">
				<header class="wc-lottery-card__head">
					<h2><?php echo warcry_lottery_h($title); ?></h2>
				</header>
				<div class="wc-lottery-card__body">

					<p class="wc-lottery-lead" dir="auto"><?php echo nl2br(warcry_lottery_h($lotteryLead)); ?></p>

					<div class="wc-lottery-stats">
						<div class="wc-lottery-stat">
							<span class="wc-lottery-stat__label"><?php echo __('lottery.ticket_cost'); ?></span>
							<span class="wc-lottery-stat__value"><?php echo (int)$cost; ?> <?php echo __('lottery.gold_coins_short'); ?></span>
						</div>
						<div class="wc-lottery-stat wc-lottery-stat--balance">
							<span class="wc-lottery-stat__label"><?php echo __('lottery.current_balance'); ?></span>
							<span class="wc-lottery-stat__value<?php echo $canAfford ? '' : ' is-low'; ?>"><?php echo $goldBalance; ?> <?php echo __('lottery.gold_coins_short'); ?></span>
						</div>
					</div>

					<ol class="wc-lottery-steps">
						<li class="wc-lottery-step<?php echo $activeTicket ? ' is-done' : ' is-active'; ?>">
							<span class="wc-lottery-step__num">1</span>
							<span><?php echo __('lottery.step_buy'); ?></span>
						</li>
						<li class="wc-lottery-step<?php echo $activeTicket ? ' is-active' : ''; ?>">
							<span class="wc-lottery-step__num">2</span>
							<span><?php echo __('lottery.step_scratch'); ?></span>
						</li>
						<li class="wc-lottery-step">
							<span class="wc-lottery-step__num">3</span>
							<span><?php echo __('lottery.step_claim'); ?></span>
						</li>
					</ol>

					<div class="wc-lottery-scratch-wrap">
						<div class="wc-lottery-scratch<?php echo $activeTicket ? '' : ' is-locked'; ?>"
							id="wcLotteryScratch"
							data-locked-hint="<?php echo warcry_lottery_h(__('lottery.locked_hint')); ?>"
							data-locked-title="<?php echo warcry_lottery_h(__('lottery.locked_title')); ?>"
							data-locked-sub="<?php echo warcry_lottery_h(__('lottery.locked_sub')); ?>"
							data-scratch-title="<?php echo warcry_lottery_h(__('lottery.scratch_title')); ?>"
							data-scratch-sub="<?php echo warcry_lottery_h(__('lottery.scratch_sub')); ?>"
							data-progress-hint="<?php echo warcry_lottery_h(__('lottery.progress_hint')); ?>">
							<div class="wc-lottery-scratch__prize">
								<?php if ($activeTicket): ?>
								<img src="<?php echo warcry_lottery_icon_url($activeTicket['icon']); ?>" alt="">
								<strong><?php echo warcry_lottery_h($activeTicket['item_name']); ?> ×<?php echo (int)$activeTicket['quantity']; ?></strong>
								<small><?php echo __('lottery.revealing'); ?></small>
								<?php else: ?>
								<img src="<?php echo warcry_lottery_icon_url('inv_misc_questionmark'); ?>" alt="">
								<strong><?php echo __('lottery.locked_title'); ?></strong>
								<small><?php echo __('lottery.locked_sub'); ?></small>
								<?php endif; ?>
							</div>
							<canvas id="wcLotteryCanvas" data-enabled="<?php echo $activeTicket ? '1' : '0'; ?>"></canvas>
						</div>

						<?php if ($activeTicket): ?>
						<div class="wc-lottery-progress" aria-live="polite">
							<div class="wc-lottery-progress__bar">
								<span class="wc-lottery-progress__fill" id="wcLotteryProgressFill"></span>
							</div>
							<span class="wc-lottery-progress__label" id="wcLotteryProgressLabel"><?php echo __('lottery.progress_start'); ?></span>
						</div>
						<p class="wc-lottery-note"><?php echo __('lottery.scratch_note'); ?></p>
						<form id="wcLotteryRevealForm" class="wc-lottery-reveal-form" action="<?php echo $baseUrl; ?>/execute.php?take=lottery_scratch" method="post">
							<input type="hidden" name="ticket_id" value="<?php echo (int)$activeTicket['id']; ?>">
						</form>
						<?php else: ?>
						<div class="wc-lottery-actions">
							<form action="<?php echo $baseUrl; ?>/execute.php?take=lottery_buy" method="post">
								<button type="submit" class="wc-lottery-btn wc-lottery-btn--primary"<?php echo $canAfford ? '' : ' disabled="disabled" title="'.warcry_lottery_h(__('lottery.insufficient_balance')).'"'; ?>>
									<?php echo __('lottery.buy_ticket', array('cost' => (int)$cost)); ?>
								</button>
							</form>
							<?php if (!$canAfford): ?>
							<p class="wc-lottery-note"><?php echo __('lottery.insufficient_balance'); ?></p>
							<?php endif; ?>
						</div>
						<?php endif; ?>
					</div>

				</div>
			</section>

		</div>
	</div>
</div>
<?php
else:
?>
<div class="content_holder">
    <div class="sub-page-title"><div id="title"><h1><?php echo __('account.panel_title'); ?><p></p><span></span></h1></div></div>
    <div class="container_2 account" align="center"><div class="cont-image">
        <?php if ($e=$ERRORS->DoPrint('lottery')) echo $e.'<br><br>'; if ($s=$ERRORS->successPrint('lottery')) echo $s.'<br><br>'; ?>
        <div class="container_3 account_sub_header"><div class="grad"><div class="page-title"><?php echo warcry_lottery_h($title); ?></div><a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a></div></div>
        <style>
            .lottery-wrap{padding:22px 25px 35px;text-align:left;color:#9d9077}.lottery-desc{text-align:center;line-height:1.55;margin:0 0 20px;unicode-bidi:plaintext}.lottery-grid{display:grid;grid-template-columns:360px 1fr;gap:22px;align-items:start}.ticket-box,.inventory-box{background:rgba(0,0,0,.25);border:1px solid rgba(170,137,59,.28);box-shadow:0 0 18px rgba(0,0,0,.35), inset 0 1px 0 rgba(255,255,255,.04);padding:18px;border-radius:6px}.scratch-card{position:relative;width:320px;height:185px;margin:0 auto 15px;background:linear-gradient(135deg,#21160e,#5b1a16,#b18837);border:1px solid #7b6128;overflow:hidden;box-shadow:0 0 18px rgba(0,0,0,.55)}.scratch-card .prize-preview{position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center}.scratch-card .prize-preview img{width:58px;height:58px;border:1px solid #c6a354;background:#111;padding:2px}.scratch-card .prize-preview strong{color:#f4d28a;font-size:16px;margin-top:8px;padding:0 12px}.scratch-card .prize-preview small{color:#c8b98e;margin-top:5px}.scratch-card canvas{position:absolute;inset:0;cursor:crosshair}.scratch-card.locked canvas{cursor:not-allowed;pointer-events:none}.scratch-card.locked:after{content:attr(data-locked-hint);position:absolute;left:0;right:0;bottom:12px;text-align:center;color:#2b2118;font-weight:bold}.lottery-actions{text-align:center}.lottery-actions input,.lottery-actions button{margin-top:8px;padding:12px 20px;border:none;border-radius:6px;background:linear-gradient(180deg,#f2bd4b,#c8942a);color:#1a1408;font-weight:bold;cursor:pointer}.lottery-actions button:disabled{opacity:.45;cursor:not-allowed}.coin-cost{color:#f4d28a;font-weight:bold}.lottery-item{display:grid;grid-template-columns:48px 1fr auto;gap:12px;align-items:center;padding:10px;border-bottom:1px solid rgba(255,255,255,.06)}.lottery-item img{width:42px;height:42px;border:1px solid #6f5528}.lottery-item strong{display:block;color:#d6b66a}.lottery-item small{display:block;color:#7f7564;margin-top:2px}.lottery-item select{max-width:190px;background:#16120d;color:#d6b66a;border:1px solid #5d4623;border-radius:3px;padding:6px;outline:none}.lottery-item select option{background:#16120d;color:#d6b66a}.lottery-empty{text-align:center;padding:25px;color:#756d61}.lottery-tabs{margin:18px 0 10px;color:#d6b66a;font-size:16px}.lottery-note{text-align:center;color:#b5a179;font-size:12px;margin-top:8px}.reveal-overlay{position:fixed;left:-9999px;top:-9999px}@media(max-width:900px){.lottery-grid{grid-template-columns:1fr}.scratch-card{width:100%}}
        </style>
        <div class="lottery-wrap">
            <div class="lottery-desc" dir="auto"><?php echo nl2br(warcry_lottery_h($lotteryLead)); ?><br><?php echo __('lottery.ticket_cost'); ?>: <span class="coin-cost"><?php echo (int)$cost; ?> <?php echo __('lottery.gold_coins_short'); ?></span>. <?php echo __('lottery.current_balance'); ?>: <span class="coin-cost"><?php echo $goldBalance; ?> <?php echo __('lottery.gold_coins_short'); ?></span>.</div>
            <div class="lottery-grid">
                <div class="inventory-box">
                    <div class="lottery-tabs"><?php echo __('lottery.inventory_title'); ?></div>
                    <?php if (!$pending): ?><div class="lottery-empty"><?php echo __('lottery.no_pending'); ?></div><?php else: foreach ($pending as $it): ?>
                        <form class="lottery-item" action="<?php echo $baseUrl; ?>/execute.php?take=lottery_claim" method="post">
                            <img src="<?php echo warcry_lottery_icon_url($it['icon']); ?>" alt=""><div><strong><?php echo warcry_lottery_h($it['item_name']); ?> x<?php echo (int)$it['quantity']; ?></strong><small><?php echo __('lottery.won_at', array('date' => date('Y-m-d H:i', (int)$it['created_at']))); ?></small></div>
                            <div><input type="hidden" name="inventory_id" value="<?php echo (int)$it['id']; ?>"><select name="character" required="required"><option value=""><?php echo __('lottery.choose_character'); ?></option><?php echo $characterOptions; ?></select><input type="submit" value="<?php echo __('lottery.claim'); ?>"></div>
                        </form>
                    <?php endforeach; endif; ?>
                    <div class="lottery-tabs"><?php echo __('lottery.claimed_title'); ?></div>
                    <?php if (!$claimed): ?><div class="lottery-empty"><?php echo __('lottery.no_claimed'); ?></div><?php else: $i=0; foreach ($claimed as $it): if (++$i>10) break; ?>
                        <div class="lottery-item"><img src="<?php echo warcry_lottery_icon_url($it['icon']); ?>" alt=""><div><strong><?php echo warcry_lottery_h($it['item_name']); ?> x<?php echo (int)$it['quantity']; ?></strong><small><?php echo __('lottery.sent_to', array('character' => $it['character_name'], 'date' => date('Y-m-d H:i', (int)$it['claimed_at']))); ?></small></div><div></div></div>
                    <?php endforeach; endif; ?>
                </div>
                <div class="ticket-box">
                    <div class="scratch-card<?php echo $activeTicket ? '' : ' locked'; ?>" id="scratchCard" data-locked-hint="<?php echo warcry_lottery_h(__('lottery.locked_hint')); ?>">
                        <div class="prize-preview">
                            <?php if ($activeTicket): ?>
                                <img src="<?php echo warcry_lottery_icon_url($activeTicket['icon']); ?>" alt="">
                                <strong><?php echo warcry_lottery_h($activeTicket['item_name']); ?> x<?php echo (int)$activeTicket['quantity']; ?></strong>
                                <small><?php echo __('lottery.revealing'); ?></small>
                            <?php else: ?>
                                <img src="<?php echo warcry_lottery_icon_url('inv_misc_questionmark'); ?>" alt="">
                                <strong><?php echo __('lottery.locked_title'); ?></strong>
                                <small><?php echo __('lottery.locked_sub'); ?></small>
                            <?php endif; ?>
                        </div>
                        <canvas id="scratchCanvas" width="320" height="185" data-enabled="<?php echo $activeTicket ? '1' : '0'; ?>"></canvas>
                    </div>
                    <?php if ($activeTicket): ?>
                        <div class="lottery-note"><?php echo __('lottery.scratch_note'); ?></div>
                        <form id="revealTicketForm" class="reveal-overlay" action="<?php echo $baseUrl; ?>/execute.php?take=lottery_scratch" method="post"><input type="hidden" name="ticket_id" value="<?php echo (int)$activeTicket['id']; ?>"></form>
                    <?php else: ?>
                        <form class="lottery-actions" action="<?php echo $baseUrl; ?>/execute.php?take=lottery_buy" method="post"><button type="submit"<?php echo $canAfford ? '' : ' disabled="disabled"'; ?>><?php echo __('lottery.buy_ticket', array('cost' => (int)$cost)); ?></button></form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <script>
        (function(){var canvas=document.getElementById('scratchCanvas'); if(!canvas)return; var enabled=canvas.getAttribute('data-enabled')==='1'; var ctx=canvas.getContext('2d'); var revealed=false;
        function cover(){var g=ctx.createLinearGradient(0,0,320,185);g.addColorStop(0,'#4b4b4b');g.addColorStop(.45,'#c9c9c9');g.addColorStop(.7,'#8b8b8b');g.addColorStop(1,'#545454');ctx.globalCompositeOperation='source-over';ctx.fillStyle=g;ctx.fillRect(0,0,320,185);ctx.fillStyle='#2b2118';ctx.font='bold 22px Georgia';ctx.textAlign='center';ctx.fillText(enabled?'SCRATCH TO REVEAL':'SCRATCH TICKET',160,86);ctx.font='13px Georgia';ctx.fillText(enabled?'Reveal the item before it enters inventory':'Buy a ticket before scratching',160,116);} cover(); if(!enabled)return;
        var down=false; function pos(e){var r=canvas.getBoundingClientRect(), t=e.touches?e.touches[0]:e; return {x:(t.clientX-r.left)*(canvas.width/r.width), y:(t.clientY-r.top)*(canvas.height/r.height)};} function scratch(e){if(!down||revealed)return; e.preventDefault(); var p=pos(e); ctx.globalCompositeOperation='destination-out'; ctx.beginPath(); ctx.arc(p.x,p.y,19,0,Math.PI*2); ctx.fill(); checkReveal();}
        function checkReveal(){var img=ctx.getImageData(0,0,canvas.width,canvas.height).data, clear=0; for(var i=3;i<img.length;i+=16){ if(img[i]===0) clear++; } var total=img.length/16; if(clear/total>.60){ revealed=true; canvas.style.pointerEvents='none'; setTimeout(function(){var f=document.getElementById('revealTicketForm'); if(f)f.submit();},650); }}
        canvas.addEventListener('mousedown',function(e){down=true;scratch(e)}); window.addEventListener('mouseup',function(){down=false}); canvas.addEventListener('mousemove',scratch); canvas.addEventListener('touchstart',function(e){down=true;scratch(e)},{passive:false}); canvas.addEventListener('touchmove',scratch,{passive:false}); window.addEventListener('touchend',function(){down=false});})();
        </script>
    </div></div>
</div>
<?php
endif;

if ($warcryModernLottery) {
	$TPL->AddFooterJs('template/js/page.lottery.js');
}

$TPL->LoadFooter();
