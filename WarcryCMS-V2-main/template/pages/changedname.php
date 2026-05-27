<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

$warcryModernChangedname = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];
$currentDisplayName = (string)$CURUSER->get('displayName');
$userGold = (int)$CURUSER->get('gold');
$userSilver = (int)$CURUSER->get('silver');
$costGold = 10;
$costSilver = 100;

$TPL->SetTitle(__('account.quick.change_display_name'));

if ($warcryModernChangedname)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-changedname.css', false, RESOURCE_LOAD_PRIO_LOW);
	$TPL->AddJS('template/js/page.changedname.js', false, RESOURCE_LOAD_PRIO_LOW);
}

$TPL->LoadHeader();

if ($warcryModernChangedname)
{
?>
<div class="content_holder">
	<div class="wc-page-changedname">

		<div class="wc-changedname-intro">
			<h1 class="wc-changedname-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-changedname-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('changedname');
		$success = $ERRORS->successPrint('changedname');
		if ($error || $success):
		?>
		<div class="wc-changedname-alerts">
			<?php
			if ($error)
			{
				echo $error;
			}
			if ($success)
			{
				echo $success;
			}
			unset($error, $success);
			?>
		</div>
		<?php endif; ?>

		<div class="wc-changedname-layout">
			<div class="wc-changedname-main">
				<div class="wc-changedname-card">
					<header class="wc-changedname-card__head">
						<h2><?php echo __('account.quick.change_display_name'); ?></h2>
						<p><?php echo __('changedname.lead'); ?></p>
					</header>

					<div class="wc-changedname-callouts" role="list">
						<div class="wc-changedname-callout wc-changedname-callout--info" role="listitem">
							<span class="wc-changedname-callout__icon" aria-hidden="true">!</span>
							<div class="wc-changedname-callout__text">
								<strong><?php echo __('changedname.tip_public_title'); ?></strong>
								<span><?php echo __('changedname.tip_public_desc'); ?></span>
							</div>
						</div>
						<div class="wc-changedname-callout wc-changedname-callout--cost" role="listitem">
							<span class="wc-changedname-callout__icon" aria-hidden="true">&#9733;</span>
							<div class="wc-changedname-callout__text">
								<strong><?php echo __('changedname.tip_secure_title'); ?></strong>
								<span><?php echo __('changedname.tip_secure_desc'); ?></span>
							</div>
						</div>
					</div>

					<div class="wc-changedname-card__body">
						<form class="wc-changedname-form" id="wc-changedname-form" action="<?php echo $baseUrl; ?>/execute.php?take=changedname" method="post" novalidate data-cost-gold="<?php echo (int)$costGold; ?>" data-cost-silver="<?php echo (int)$costSilver; ?>" data-user-gold="<?php echo (int)$userGold; ?>" data-user-silver="<?php echo (int)$userSilver; ?>">

							<div class="wc-changedname-current">
								<span class="wc-changedname-current__label"><?php echo __('changedname.current_label'); ?></span>
								<span class="wc-changedname-current__value"><?php echo htmlspecialchars($currentDisplayName, ENT_QUOTES, 'UTF-8'); ?></span>
							</div>

							<div class="wc-changedname-form__group">
								<label for="changedname-display"><?php echo __('changedname.new_name'); ?></label>
								<input class="wc-changedname-input" type="text" id="changedname-display" name="displayName" maxlength="32" minlength="5" autocomplete="nickname" placeholder="<?php echo htmlspecialchars(__('changedname.placeholder'), ENT_QUOTES, 'UTF-8'); ?>" required />
								<div class="wc-changedname-form__meta">
									<p class="wc-changedname-form__hint"><?php echo __('changedname.name_hint'); ?></p>
									<p class="wc-changedname-form__count" id="changedname-count" aria-live="polite" data-template="<?php echo htmlspecialchars(__('changedname.char_count'), ENT_QUOTES, 'UTF-8'); ?>">0 / 32</p>
								</div>
							</div>

							<div class="wc-changedname-form__group">
								<span class="wc-changedname-form__label"><?php echo __('changedname.currency'); ?></span>
								<div class="wc-changedname-options" id="changedname-currency">
									<label class="wc-changedname-option wc-changedname-option--silver">
										<input type="radio" name="currency" value="<?php echo CURRENCY_SILVER; ?>" data-cost="<?php echo (int)$costSilver; ?>" />
										<span class="wc-changedname-option__pill">
											<strong><?php echo (int)$costSilver; ?></strong>
											<?php echo __('boosts.silver_coins'); ?>
										</span>
									</label>
									<label class="wc-changedname-option wc-changedname-option--gold">
										<input type="radio" name="currency" value="<?php echo CURRENCY_GOLD; ?>" checked="checked" data-cost="<?php echo (int)$costGold; ?>" />
										<span class="wc-changedname-option__pill">
											<strong><?php echo (int)$costGold; ?></strong>
											<?php echo __('boosts.gold_coins'); ?>
											<em class="wc-changedname-option__tag"><?php echo __('changedname.recommended'); ?></em>
										</span>
									</label>
								</div>
								<p class="wc-changedname-form__hint wc-changedname-form__hint--currency"><?php echo __('changedname.currency_hint'); ?></p>
							</div>

							<div class="wc-changedname-actions wc-changedname-actions--mobile">
								<button type="submit" class="wc-changedname-btn" id="changedname-submit-mobile"<?php echo ($userGold < $costGold ? ' disabled="disabled"' : ''); ?>><?php echo __('changedname.submit'); ?></button>
								<p class="wc-changedname-submit-hint"><?php echo __('changedname.submit_hint'); ?></p>
							</div>
						</form>
					</div>
				</div>
			</div>

			<aside class="wc-changedname-aside">
				<div class="wc-changedname-summary wc-changedname-card">
					<header class="wc-changedname-card__head">
						<h2><?php echo __('changedname.pricing_title'); ?></h2>
					</header>
					<div class="wc-changedname-card__body">
						<div class="wc-changedname-summary__total">
							<span class="wc-changedname-summary__total-value" id="changedname-summary-cost"><?php echo (int)$costGold; ?> <?php echo __('boosts.gold_coins'); ?></span>
						</div>

						<div class="wc-changedname-summary__balances">
							<div class="wc-changedname-summary__balance">
								<span><?php echo __('changedname.summary_balance_gold'); ?></span>
								<span class="wc-changedname-summary__balance-value wc-changedname-summary__balance-value--gold<?php echo ($userGold < $costGold ? ' is-low' : ''); ?>" id="changedname-balance-gold"><?php echo (int)$userGold; ?></span>
							</div>
							<div class="wc-changedname-summary__balance">
								<span><?php echo __('changedname.summary_balance_silver'); ?></span>
								<span class="wc-changedname-summary__balance-value wc-changedname-summary__balance-value--silver<?php echo ($userSilver < $costSilver ? ' is-low' : ''); ?>" id="changedname-balance-silver"><?php echo (int)$userSilver; ?></span>
							</div>
						</div>

						<p class="wc-changedname-summary__warning" id="changedname-balance-warning"<?php echo ($userGold >= $costGold ? ' hidden' : ''); ?>><?php echo __('changedname.insufficient_balance'); ?></p>

						<div class="wc-changedname-actions">
							<button type="submit" form="wc-changedname-form" class="wc-changedname-btn" id="changedname-submit"<?php echo ($userGold < $costGold ? ' disabled="disabled"' : ''); ?>><?php echo __('changedname.submit'); ?></button>
							<p class="wc-changedname-submit-hint"><?php echo __('changedname.submit_hint'); ?></p>
						</div>
					</div>
				</div>

				<div class="wc-changedname-side-card">
					<h3><?php echo __('changedname.sidebar_title'); ?></h3>
					<ol class="wc-changedname-steps">
						<li><?php echo __('changedname.sidebar_step1'); ?></li>
						<li><?php echo __('changedname.sidebar_step2'); ?></li>
						<li><?php echo __('changedname.sidebar_step3'); ?></li>
					</ol>
				</div>
			</aside>
		</div>
	</div>
</div>
<?php
}
else
{
?>
<div class="content_holder">

<div class="sub-page-title">
	<div id="title"><h1><?php echo __('account.panel_title'); ?><p></p><span></span></h1></div>

    <div class="quick-menu">
    	<a class="arrow" href="#"></a>
        <ul class="dropdown-qmenu">
        	<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=store">Store</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=teleporter">Teleporter</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=buycoins">Buy Coins</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=vote">Vote</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=pstore">Premium Store</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=unstuck">Unstuck</a></li>
        </ul>
    </div>
</div>

  	<div class="container_2 account" align="center">
     <div class="cont-image">

    <?php
	if ($error = $ERRORS->DoPrint('changedname'))
	{
		echo $error, '<br><br>';
	}
	if ($error = $ERRORS->successPrint('changedname'))
	{
		echo $error, '<br><br>';
	}
	unset($error);
	?>

      <div class="container_3 account_sub_header">
         <div class="grad">
       		<div class="page-title"><?php echo __('account.quick.change_display_name'); ?></div>
       		<a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
      	 </div>
      </div>

      	<div class="store-activity">

       		<div class="page-desc-holder">
				<?php echo __('changedname.lead'); ?>
            </div>

            <div class="container_3 account-wide" align="center">

                <p style="padding: 20px;">
                <form action="<?php echo $baseUrl; ?>/execute.php?take=changedname" method="post">

                    <div class="row row-fix">
                   	<label for="displayName"><?php echo __('changedname.new_name'); ?></label>
                    <input type="text" name="displayName" id="displayName" maxlength="32" />
                    </div>

                    	<div class="select-currency">
                        	<span><?php echo __('changedname.currency'); ?></span>
                        	<label class="label_radio"><div></div><input type="radio" name="currency" value="<?php echo CURRENCY_SILVER; ?>"/><p id="sc"><b><?php echo (int)$costSilver; ?></b> <?php echo __('boosts.silver_coins'); ?></p></label>
                            <label class="label_radio"><div></div><input type="radio" name="currency" value="<?php echo CURRENCY_GOLD; ?>" checked="checked"/><p id="gc"><b><?php echo (int)$costGold; ?></b> <?php echo __('boosts.gold_coins'); ?></p></label>
                        </div>

                    <br/>
                    <input style="left:10px;" type="submit" value="<?php echo __('changedname.submit'); ?>" /><br /><br /><br />

                </form>
                </p>

            </div>

      	</div>

     </div>
	</div>

</div>

</div>
<?php
}

$TPL->LoadFooter();

?>
