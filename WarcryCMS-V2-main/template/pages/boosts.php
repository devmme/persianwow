<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

$RealmId = $CURUSER->GetRealm();
$warcryModernBoosts = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];

$TPL->SetTitle(__('boosts.title'));

if ($warcryModernBoosts)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-boosts.css', false, RESOURCE_LOAD_PRIO_LOW);
}

$TPL->LoadHeader();

$Boosts = new BoostsData();
require_once $config['RootPath'] . '/engine/helpers/boosts_pricing.php';
$boostPricingAll = warcry_boosts_pricing_all();
$defaultBoostPricing = warcry_boosts_pricing_for_boost(1);

if (!function_exists('warcry_boost_columns'))
{
	function warcry_boost_columns(PDO $db)
	{
		$db->exec("CREATE TABLE IF NOT EXISTS `player_boosts` (
			`id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
			`account_Id` INT UNSIGNED NOT NULL,
			`boosts` INT UNSIGNED NOT NULL,
			`setdate` INT UNSIGNED NOT NULL DEFAULT 0,
			`unsetdate` INT UNSIGNED NOT NULL DEFAULT 0,
			`active` TINYINT(1) NOT NULL DEFAULT 1,
			PRIMARY KEY (`id`),
			KEY `idx_account_active` (`account_Id`, `active`),
			KEY `idx_boost` (`boosts`)
		) ENGINE=InnoDB DEFAULT CHARSET=utf8;");

		$cols = array();
		foreach ($db->query("SHOW COLUMNS FROM `player_boosts`") as $c)
		{
			$cols[$c['Field']] = true;
		}

		return array(
			'account' => isset($cols['account_Id']) ? 'account_Id' : (isset($cols['account']) ? 'account' : 'account_Id'),
			'boost'   => isset($cols['boosts']) ? 'boosts' : (isset($cols['boost']) ? 'boost' : 'boosts'),
			'set'     => isset($cols['setdate']) ? 'setdate' : null,
			'unset'   => isset($cols['unsetdate']) ? 'unsetdate' : (isset($cols['expire']) ? 'expire' : 'unsetdate'),
			'active'  => isset($cols['active']) ? 'active' : null
		);
	}
}

if (!function_exists('warcry_boost_label'))
{
	function warcry_boost_label($boostId, $field)
	{
		$key = 'boosts.item.' . (int)$boostId . '.' . $field;
		$translated = __($key);

		return ($translated !== $key) ? $translated : '';
	}
}

$ActiveBoosts = array();

if ($RealmDb = $CORE->RealmDatabaseConnection($RealmId))
{
	$bc = warcry_boost_columns($RealmDb);
	$whereActive = $bc['active'] ? " AND `" . $bc['active'] . "` = '1'" : '';
	$orderBy = $bc['unset'] ? " ORDER BY `" . $bc['unset'] . "` ASC" : '';
	$res = $RealmDb->prepare("SELECT * FROM `player_boosts` WHERE `" . $bc['account'] . "` = :acc" . $whereActive . $orderBy);
	$boostAccountId = (int)$CURUSER->get('id');
	$res->bindParam(':acc', $boostAccountId, PDO::PARAM_INT);
	$res->execute();

	while ($arr = $res->fetch())
	{
		$expires = isset($arr[$bc['unset']]) ? (int)$arr[$bc['unset']] : 0;
		$time = $CORE->getTime(true);
		if ($expires > 0 && $time->getTimestamp() > $expires)
		{
			continue;
		}
		$arr['boosts'] = isset($arr[$bc['boost']]) ? $arr[$bc['boost']] : 0;
		$arr['unsetdate'] = $expires;
		$ActiveBoosts[] = $arr;
	}
	unset($res);
}
unset($RealmDb);

$durationOptions = array(
	BOOST_DURATION_10 => 10,
	BOOST_DURATION_15 => 15,
	BOOST_DURATION_30 => 30,
);

if ($warcryModernBoosts)
{
?>
<div class="content_holder">
	<div class="wc-page-boosts">

		<div class="wc-boosts-intro">
			<h1 class="wc-boosts-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-boosts-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('purchase_boost');
		$success = $ERRORS->successPrint('purchase_boost');
		if ($error || $success):
		?>
		<div class="wc-boosts-alerts">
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

		<div class="wc-boosts-layout">
			<div class="wc-boosts-main">

				<section class="wc-boosts-card">
					<header class="wc-boosts-card__head">
						<div>
							<h2><?php echo __('boosts.title'); ?></h2>
							<p><?php echo __('boosts.lead'); ?></p>
						</div>
					</header>

					<div class="wc-boosts-card__body">
						<div class="wc-boosts-notice">
							<?php echo __('boosts.instructions'); ?>
						</div>

						<ul class="wc-boosts-grid">
							<?php
							foreach ($Boosts->data as $BoostId => $BoostData)
							{
								$isActive = false;
								foreach ($ActiveBoosts as $bb)
								{
									if ((int)$bb['boosts'] === (int)$BoostId)
									{
										$isActive = true;
										break;
									}
								}

								$name = warcry_boost_label($BoostId, 'name');
								if ($name === '')
								{
									$name = $BoostData['name'];
								}

								$desc = warcry_boost_label($BoostId, 'desc');
								if ($desc === '')
								{
									$desc = $BoostData['description'];
								}
								?>
							<li class="wc-boosts-item<?php echo $isActive ? ' disabled' : ''; ?>">
								<button type="button" class="wc-boosts-item__btn" data-boost-id="<?php echo (int)$BoostId; ?>"<?php echo $isActive ? ' disabled' : ''; ?>>
									<span class="wc-boosts-item__icon" style="background-image:url(<?php echo htmlspecialchars($BoostData['icon'], ENT_QUOTES, 'UTF-8'); ?>);"></span>
									<span class="wc-boosts-item__text">
										<span class="wc-boosts-item__name"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></span>
										<span class="wc-boosts-item__desc"><?php echo htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'); ?></span>
									</span>
									<span class="wc-boosts-item__badge"><?php echo __('boosts.already_active'); ?></span>
								</button>
							</li>
								<?php
							}
							?>
						</ul>

						<form class="wc-boosts-form" method="post" action="<?php echo $baseUrl; ?>/execute.php?take=purchase_boost" id="boosts-complete-form" data-realm-id="<?php echo (int)$RealmId; ?>" data-pricing="<?php echo htmlspecialchars(json_encode($boostPricingAll), ENT_QUOTES, 'UTF-8'); ?>">
							<div class="wc-boosts-form__section">
								<span class="wc-boosts-form__label"><?php echo __('boosts.select_duration'); ?></span>
								<div class="wc-boosts-options select-period" id="select-duration">
									<?php
									$firstDuration = true;
									foreach ($durationOptions as $durationConst => $dayCount):
									?>
									<label class="wc-boosts-option">
										<input type="radio" name="duration" value="<?php echo (int)$durationConst; ?>"<?php echo $firstDuration ? ' checked="checked"' : ''; ?> />
										<span class="wc-boosts-option__pill">
											<strong><?php echo (int)$dayCount; ?></strong>
											<?php echo __('boosts.days_label'); ?>
										</span>
									</label>
									<?php
									$firstDuration = false;
									endforeach;
									?>
								</div>
							</div>

							<div class="wc-boosts-form__section">
								<span class="wc-boosts-form__label"><?php echo __('boosts.currency'); ?></span>
								<div class="wc-boosts-options" id="select-currency">
									<label class="wc-boosts-option wc-boosts-option--silver">
										<input type="radio" name="currency" value="<?php echo CURRENCY_SILVER; ?>" data-price-value="<?php echo (int)$defaultBoostPricing[BOOST_DURATION_10][CURRENCY_SILVER]; ?>" />
										<span class="wc-boosts-option__pill">
											<strong id="price"><?php echo (int)$defaultBoostPricing[BOOST_DURATION_10][CURRENCY_SILVER]; ?></strong>
											<?php echo __('boosts.silver_coins'); ?>
										</span>
									</label>
									<label class="wc-boosts-option wc-boosts-option--gold">
										<input type="radio" name="currency" value="<?php echo CURRENCY_GOLD; ?>" checked="checked" data-price-value="<?php echo (int)$defaultBoostPricing[BOOST_DURATION_10][CURRENCY_GOLD]; ?>" />
										<span class="wc-boosts-option__pill">
											<strong id="price"><?php echo (int)$defaultBoostPricing[BOOST_DURATION_10][CURRENCY_GOLD]; ?></strong>
											<?php echo __('boosts.gold_coins'); ?>
										</span>
									</label>
								</div>
							</div>

							<div class="wc-boosts-form__actions">
								<button type="submit" class="wc-boosts-btn wc-boosts-btn--primary purchase_btn"><?php echo __('boosts.purchase'); ?></button>
							</div>

							<input type="hidden" name="boost" value="0" id="selected-boost-id" />
						</form>
					</div>
				</section>

			</div>

			<aside class="wc-boosts-sidebar wc-boosts-card">
				<header class="wc-boosts-card__head">
					<h2><?php echo __('boosts.active_title'); ?></h2>
				</header>
				<div class="wc-boosts-card__body">
					<?php if (count($ActiveBoosts) === 0): ?>
					<div class="wc-boosts-empty">
						<span class="wc-boosts-empty__icon" aria-hidden="true">✦</span>
						<p><?php echo __('boosts.no_active'); ?></p>
					</div>
					<?php else: ?>
					<ul class="wc-boosts-active active_boosts">
						<?php
						foreach ($ActiveBoosts as $BoostRecord)
						{
							$BoostDetails = $Boosts->get((int)$BoostRecord['boosts']);
							$timeLeft = $CORE->singleMeasureTimeLeft((int)$BoostRecord['unsetdate']);
							$name = warcry_boost_label((int)$BoostRecord['boosts'], 'name');
							if ($name === '' && $BoostDetails)
							{
								$name = $BoostDetails['name'];
							}
							?>
						<li class="wc-boosts-active__item">
							<span class="wc-boosts-active__icon" style="background-image:url(<?php echo htmlspecialchars($BoostDetails['icon'], ENT_QUOTES, 'UTF-8'); ?>);"></span>
							<span class="wc-boosts-active__info">
								<span class="wc-boosts-active__name"><?php echo htmlspecialchars($name, ENT_QUOTES, 'UTF-8'); ?></span>
								<span class="wc-boosts-active__time"><?php echo __('boosts.time_left', array('time' => $timeLeft)); ?></span>
							</span>
						</li>
							<?php
							unset($timeLeft, $BoostDetails);
						}
						?>
					</ul>
					<?php endif; ?>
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
    </div>

  	<div class="container_2 account" align="center">
     	<div class="cont-image">

            <?php
			if ($error = $ERRORS->DoPrint('purchase_boost'))
			{
				echo $error, '<br><br>';
			}
			if ($error = $ERRORS->successPrint('purchase_boost'))
			{
				echo $error, '<br><br>';
			}
			unset($error);
			?>

            <div class="container_3 account_sub_header">
                <div class="grad">
                    <div class="page-title"><?php echo __('boosts.title'); ?></div>
                    <a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
                </div>
            </div>

            <div class="page-desc-holder">
                <?php echo __('boosts.lead'); ?>
            </div>

            <div class="container_3 account-wide" align="center">
                <div class="boosts_page">

                    <div class="purchase_boost">

                        <div class="top_info">
                            <?php echo __('boosts.instructions'); ?>
                        </div>

                        <ul class="select_boost">

                            <?php
							foreach ($Boosts->data as $BoostId => $BoostData)
							{
								$isActive = false;
								foreach ($ActiveBoosts as $bb)
								{
									if ((int)$bb['boosts'] == $BoostId)
									{
										$isActive = true;
										break;
									}
								}

								$name = warcry_boost_label($BoostId, 'name');
								if ($name === '')
								{
									$name = $BoostData['name'];
								}

								$desc = warcry_boost_label($BoostId, 'desc');
								if ($desc === '')
								{
									$desc = $BoostData['description'];
								}

								echo '
								<li ', ($isActive ? 'class="disabled"' : ''), '>
									<a href="#" data-boost-id="', $BoostId, '">
										<div class="icon" style="background-image:url(', $BoostData['icon'], ');"></div>
										<div class="info">
											<h2>', htmlspecialchars($name, ENT_QUOTES, 'UTF-8'), '</h2>
											<h3>', htmlspecialchars($desc, ENT_QUOTES, 'UTF-8'), '</h3>
										</div>
										<p>', __('boosts.already_active'), '</p>
									</a>
								</li>';
							}
							?>

                            <div class="clear"></div>
                        </ul>

                        <form method="post" action="<?php echo $baseUrl; ?>/execute.php?take=purchase_boost" id="boosts-complete-form" data-realm-id="<?php echo (int)$RealmId; ?>" data-pricing="<?php echo htmlspecialchars(json_encode($boostPricingAll), ENT_QUOTES, 'UTF-8'); ?>">
                            <div class="select-currency select-period" id="select-duration" align="right">
                                <span><?php echo __('boosts.select_duration'); ?></span>
                                <?php
								$firstDuration = true;
								foreach ($durationOptions as $durationConst => $dayCount)
								{
									echo '
                                <label class="label_radio"><div></div><input type="radio" name="duration" value="', $durationConst, '"', ($firstDuration ? ' checked="checked"' : ''), ' /><p class="dr"><b>', $dayCount, '</b> ', __('boosts.days_label'), '</p></label>';
									$firstDuration = false;
								}
								?>
                            </div>

                            <input type="submit" value="<?php echo htmlspecialchars(__('boosts.purchase'), ENT_QUOTES, 'UTF-8'); ?>" class="purchase_btn" />

                            <div class="select-currency" id="select-currency">
                                <span><?php echo __('boosts.currency'); ?>:</span>
                                <label class="label_radio">
                                	<div></div>
                                    <input type="radio" name="currency" value="<?php echo CURRENCY_SILVER; ?>" data-price-value="<?php echo (int)$defaultBoostPricing[BOOST_DURATION_10][CURRENCY_SILVER]; ?>" />
                                    <p id="sc"><b id="price"><?php echo (int)$defaultBoostPricing[BOOST_DURATION_10][CURRENCY_SILVER]; ?></b> <?php echo __('boosts.silver_coins'); ?></p>
                                </label>
                                <label class="label_radio">
                                	<div></div>
                                    <input type="radio" name="currency" value="<?php echo CURRENCY_GOLD; ?>" checked="checked" data-price-value="<?php echo (int)$defaultBoostPricing[BOOST_DURATION_10][CURRENCY_GOLD]; ?>" />
                                    <p id="gc"><b id="price"><?php echo (int)$defaultBoostPricing[BOOST_DURATION_10][CURRENCY_GOLD]; ?></b> <?php echo __('boosts.gold_coins'); ?></p>
                                </label>
                            </div>

                            <input type="hidden" name="boost" value="0" id="selected-boost-id" />
                        </form>

                        <div class="clear"></div>

                    </div>

                    <div class="active_boosts">
                        <h1><?php echo __('boosts.active_title'); ?></h1>
                        <ul class="active_boosts">
                        	<?php
							if (count($ActiveBoosts) === 0)
							{
								echo '<li><p>', __('boosts.no_active'), '</p></li>';
							}
							else
							{
								foreach ($ActiveBoosts as $BoostRecord)
								{
									$BoostDetails = $Boosts->get((int)$BoostRecord['boosts']);
									$timeLeft = $CORE->singleMeasureTimeLeft((int)$BoostRecord['unsetdate']);

									echo '
								<li>
									<div class="icon" style="background-image:url(', $BoostDetails['icon'], ');"></div>
									<p>', __('boosts.time_left', array('time' => $timeLeft)), '</p>
								</li>';

									unset($timeLeft, $BoostDetails);
								}
							}
							unset($BoostRecord);
							?>
                        </ul>
                    </div>
                    <div class="clear"></div>

                </div>
            </div>

        </div>
	</div>

</div>
<?php
}

unset($Boosts, $ActiveBoosts);

$TPL->AddFooterJs('template/js/page.boosts.js');
$TPL->LoadFooter();
?>
