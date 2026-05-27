<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

$RealmId = $CURUSER->GetRealm();
$warcryModernUnstuck = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];
$cooldownTime = '15 minutes';

$CORE->load_ServerModule('character');
$chars = new server_Character();
$charsRealmOk = $chars->setRealm($RealmId);

$cooldownRaw = $CURUSER->getCooldown('unstuck');
$cooldownActive = false;
$cooldownLeft = 0;
$cooldownTotal = (int)strtotime($cooldownTime, 0);
$cooldownPercent = 0;
$cooldownMinutes = 0;
$cooldownSeconds = 0;

if ($cd = $CORE->convertCooldown($cooldownRaw))
{
	$cooldownActive = true;
	$cooldownLeft = (int)$cd['int'];
	$cooldownPercent = (int)$CORE->percent($cooldownLeft, $cooldownTotal);
	$cooldownMinutes = (int)$cd['minutes'];
	$cooldownSeconds = (int)$cd['seconds'];
}

if (!function_exists('warcry_unstuck_character_fields'))
{
	function warcry_unstuck_character_fields(server_Character $chars)
	{
		$optionsHtml = '';
		$previewHtml = '';
		$hasCharacters = false;

		if ($res = $chars->getAccountCharacters())
		{
			while ($arr = $res->fetch())
			{
				$hasCharacters = true;
				$ClassSimple = str_replace(' ', '', strtolower($chars->getClassString($arr['class'])));
				$iconUrl = 'http://wow.zamimg.com/images/wow/icons/medium/class_' . $ClassSimple . '.jpg';
				$gender = ($arr['gender'] == 0 ? 'Male' : 'Female');

				$previewHtml .= '
				<div id="character-option-' . (int)$arr['guid'] . '" style="display:none;">
					<div class="character-holder">
						<div class="s-class-icon ' . htmlspecialchars($ClassSimple, ENT_QUOTES, 'UTF-8') . '" style="background-image:url(' . htmlspecialchars($iconUrl, ENT_QUOTES, 'UTF-8') . ');"></div>
						<p>' . htmlspecialchars($arr['name'], ENT_QUOTES, 'UTF-8') . '</p>
						<span>Level ' . (int)$arr['level'] . ' ' . htmlspecialchars($chars->getRaceString($arr['race']), ENT_QUOTES, 'UTF-8') . ' ' . $gender . '</span>
					</div>
				</div>';

				$optionsHtml .= '<option value="' . htmlspecialchars($arr['name'], ENT_QUOTES, 'UTF-8') . '" getHtmlFrom="#character-option-' . (int)$arr['guid'] . '"></option>';
			}
			unset($arr, $res);
		}

		return array(
			'has_characters' => $hasCharacters,
			'options_html' => $optionsHtml,
			'preview_html' => $previewHtml,
		);
	}
}

$characterFields = $charsRealmOk
	? warcry_unstuck_character_fields($chars)
	: array('has_characters' => false, 'options_html' => '', 'preview_html' => '');
$characterLoadError = !$charsRealmOk;

$TPL->SetTitle(__('account.menu.unstuck'));

if ($warcryModernUnstuck)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-unstuck.css', false, RESOURCE_LOAD_PRIO_LOW);
}
else
{
	$TPL->AddCSS('template/style/page-unstuck.css');
}

$TPL->LoadHeader();

if ($warcryModernUnstuck)
{
	$cooldownTimeLabel = '';
	if ($cooldownActive)
	{
		if ($cooldownMinutes > 0)
		{
			$cooldownTimeLabel = $cooldownMinutes . 'm ' . $cooldownSeconds . 's';
		}
		else
		{
			$cooldownTimeLabel = $cooldownSeconds . 's';
		}
	}
?>
<div class="content_holder">
	<div class="wc-page-unstuck">

		<div class="wc-unstuck-intro">
			<h1 class="wc-unstuck-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-unstuck-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('unstuck');
		$success = $ERRORS->successPrint('unstuck');
		if ($error || $success):
		?>
		<div class="wc-unstuck-alerts">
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

		<div class="wc-unstuck-layout">
			<div class="wc-unstuck-main">
				<div class="wc-unstuck-card">
					<header class="wc-unstuck-card__head">
						<h2><?php echo __('account.menu.unstuck'); ?></h2>
						<p><?php echo __('unstuck.lead'); ?></p>
					</header>

					<div class="wc-unstuck-callouts" role="list">
						<div class="wc-unstuck-callout wc-unstuck-callout--warn" role="listitem">
							<span class="wc-unstuck-callout__icon" aria-hidden="true">!</span>
							<div class="wc-unstuck-callout__text">
								<strong><?php echo __('unstuck.tip_offline_title'); ?></strong>
								<span><?php echo __('unstuck.tip_offline_desc'); ?></span>
							</div>
						</div>
						<div class="wc-unstuck-callout wc-unstuck-callout--ok" role="listitem">
							<span class="wc-unstuck-callout__icon" aria-hidden="true">✓</span>
							<div class="wc-unstuck-callout__text">
								<strong><?php echo __('unstuck.tip_online_title'); ?></strong>
								<span><?php echo __('unstuck.tip_online_desc'); ?></span>
							</div>
						</div>
					</div>

					<div class="wc-unstuck-card__body">
						<form class="wc-unstuck-form" method="post" action="<?php echo $baseUrl; ?>/execute.php?take=unstuck" id="wc-unstuck-form">
							<div class="wc-unstuck-form__group">
								<label class="wc-unstuck-form__label" for="character-select"><?php echo __('unstuck.select_character'); ?></label>
								<div class="wc-unstuck-form__select-wrap select-charcater-s">
									<?php
									if ($characterFields['has_characters'])
									{
										echo $characterFields['preview_html'];
										echo '
										<div id="select-charcater-selected" style="display:none;">
											<p class="select-charcater-selected">' . htmlspecialchars(__('unstuck.select_character'), ENT_QUOTES, 'UTF-8') . '</p>
										</div>
										<select styled="true" id="character-select" name="character" required>
											<option selected="selected" disabled="disabled" getHtmlFrom="#select-charcater-selected"></option>
											' . $characterFields['options_html'] . '
										</select>';
									}
									elseif ($characterLoadError)
									{
										echo '<p class="wc-unstuck-empty">Failed to load your characters.</p>';
									}
									else
									{
										echo '<p class="wc-unstuck-empty">' . __('unstuck.no_characters') . '</p>';
									}
									?>
								</div>
							</div>

							<div class="wc-unstuck-actions">
								<div class="wc-unstuck-cooldown<?php echo $cooldownActive ? '' : ' wc-unstuck-cooldown--ready'; ?>" id="wc-unstuck-cooldown" aria-live="polite">
									<div class="wc-unstuck-cooldown__ring" id="wc-unstuck-cooldown-ring" style="--wc-unstuck-progress: <?php echo $cooldownActive ? $cooldownPercent : 100; ?>%;"></div>
									<div class="wc-unstuck-cooldown__label">
										<span><?php echo $cooldownActive ? __('unstuck.cooldown_title') : __('unstuck.ready'); ?></span>
										<span class="wc-unstuck-cooldown__time" id="wc-unstuck-cooldown-time"><?php echo $cooldownActive ? htmlspecialchars($cooldownTimeLabel, ENT_QUOTES, 'UTF-8') : ''; ?></span>
									</div>
								</div>

								<div class="wc-unstuck-submit-block">
									<button class="wc-unstuck-btn" type="submit" id="wc-unstuck-submit"<?php echo ($cooldownActive || !$characterFields['has_characters']) ? ' disabled' : ''; ?>>
										<?php echo __('unstuck.submit'); ?>
									</button>
									<p class="wc-unstuck-submit-hint"><?php echo __('unstuck.submit_hint'); ?></p>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>

			<aside class="wc-unstuck-aside">
				<div class="wc-unstuck-side-card">
					<h3><?php echo __('unstuck.sidebar_title'); ?></h3>
					<ol class="wc-unstuck-steps">
						<li><?php echo __('unstuck.sidebar_step1'); ?></li>
						<li><?php echo __('unstuck.sidebar_step2'); ?></li>
						<li><?php echo __('unstuck.sidebar_step3'); ?></li>
					</ol>
					<span class="wc-unstuck-badge"><?php echo __('unstuck.sidebar_free'); ?></span>
				</div>
			</aside>
		</div>
	</div>
</div>

<?php if ($cooldownActive): ?>
<script>
(function()
{
	var left = <?php echo (int)$cooldownLeft; ?>;
	var total = <?php echo (int)$cooldownTotal; ?>;
	var timeEl = document.getElementById('wc-unstuck-cooldown-time');
	var ringEl = document.getElementById('wc-unstuck-cooldown-ring');
	var submitEl = document.getElementById('wc-unstuck-submit');
	var wrapEl = document.getElementById('wc-unstuck-cooldown');

	function formatTime(seconds)
	{
		seconds = Math.max(0, parseInt(seconds, 10) || 0);
		var mins = Math.floor(seconds / 60);
		var secs = seconds % 60;
		return mins > 0 ? (mins + 'm ' + secs + 's') : (secs + 's');
	}

	function setProgress(seconds)
	{
		var percent = total > 0 ? Math.round((seconds / total) * 100) : 0;
		ringEl.style.setProperty('--wc-unstuck-progress', percent + '%');
	}

	var interval = setInterval(function()
	{
		left -= 1;
		if (timeEl)
		{
			timeEl.textContent = formatTime(left);
		}
		setProgress(left);

		if (left <= 0)
		{
			clearInterval(interval);
			if (submitEl)
			{
				submitEl.disabled = false;
			}
			if (wrapEl)
			{
				wrapEl.classList.add('wc-unstuck-cooldown--ready');
			}
			if (timeEl)
			{
				timeEl.textContent = '';
			}
			setProgress(total);
		}
	}, 1000);
})();
</script>
<?php endif; ?>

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
        	<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=store"><?php echo __('account.nav.store'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=teleporter"><?php echo __('account.nav.teleporter'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=buycoins"><?php echo __('account.nav.buy_coins'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=vote"><?php echo __('account.nav.vote'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=pstore"><?php echo __('account.nav.premium_store'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=settings"><?php echo __('account.nav.settings'); ?></a></li>
        </ul>
    </div>
</div>

  	<div class="container_2 account" align="center">
     <div class="cont-image">

    <?php
	if ($error = $ERRORS->DoPrint('unstuck'))
	{
		echo $error, '<br><br>';
		unset($error);
	}
	if ($error = $ERRORS->successPrint('unstuck'))
	{
		echo $error, '<br><br>';
		unset($error);
	}
	?>

      <div class="container_3 account_sub_header">
         <div class="grad">
       		<div class="page-title"><?php echo __('account.menu.unstuck'); ?></div>
       		<a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
      	 </div>
      </div>

      <!-- UNSTUCK -->
      	<div class="unstuck">

       		<div class="page-desc-holder">
				<?php echo __('unstuck.lead'); ?><br/><br/>
				<?php echo __('unstuck.tip_offline_desc'); ?> <?php echo __('unstuck.tip_online_desc'); ?>
            </div>

          <form method="post" action="<?php echo $baseUrl; ?>/execute.php?take=unstuck">

            <div class="container_3 account-wide" align="center">

            	<!-- Charcaters -->
	                <div class="select-charcater-s" align="right">

                        <?php
						if ($characterFields['has_characters'])
						{
							echo $characterFields['preview_html'];
							echo '
		            		<div id="select-charcater-selected" style="display:none;">
								<p class="select-charcater-selected">' . htmlspecialchars(__('unstuck.select_character'), ENT_QUOTES, 'UTF-8') . '</p>
							</div>
		            		<select styled="true" id="character-select" name="character">
								<option selected="selected" disabled="disabled" getHtmlFrom="#select-charcater-selected"></option>
		                		' . $characterFields['options_html'] . '
		               	 	</select>';
						}
						elseif ($characterLoadError)
						{
							echo '<p class="there-are-no-chars">Failed to load your characters.</p>';
						}
						else
						{
							echo '<p class="there-are-no-chars">' . __('unstuck.no_characters') . '</p>';
						}
						?>

	               </div>
               <!-- Charcaters.End -->

 		       <!-- Cooldown Icon -->
			  		<div class="cooldown-ico">
						<div class="ust-cooldown" style="display:block;">

                        <script>
							function startCooldownTimer(element, percentElement, totalCooldown, leftCooldown)
							{
								var cont = $(element);
								var contPercent = $(percentElement);
								var leftCooldown = parseInt(leftCooldown);
								var totalCooldown = parseInt(totalCooldown);

								var calculatePercent = function(num_amount, num_total)
								{
									var num_amount = parseInt(num_amount);
									var num_total = parseInt(num_total);
									var count1 = num_amount / num_total;
									var count2 = count1 * 100;
									return Math.round(count2);
								};

								var $interval = setInterval(function()
								{
									leftCooldown = parseInt(leftCooldown) - 1;
									var seconds = leftCooldown % 60;
									var minutes = Math.floor((leftCooldown / 60) % 60);

									cont.html('(' + minutes + 'm and ' + seconds + 's)');
									contPercent.css('height', calculatePercent(leftCooldown, totalCooldown) + '%');

									if (minutes == 0 && seconds == 0)
									{
										clearInterval($interval);
										cont.html('');
									}
								}, 1000);
							}
						</script>

              			<?php
               	   		if ($cooldownActive)
						{
							echo '<span id="unstuck-timer-percent" style="height:', $cooldownPercent, '%"></span>
				                      <p id="unstuck-timer">(', ($cooldownMinutes > 0 ? $cooldownMinutes . 'm and ' . $cooldownSeconds . 's' : $cooldownSeconds . 's'), ')</p>
									  <script>
									  		startCooldownTimer(\'#unstuck-timer\', \'#unstuck-timer-percent\', ', $cooldownTotal, ', ', $cooldownLeft, ');
									  </script>';
						}
						else
						{
							echo '<span style="height:0px"></span><p></p>';
						}
			   			?>

		       			</div>
			   		</div>
		       <!-- Cooldown Icon.End -->

               <!-- Unstuck submit -->
               		<div class="ust-submit" align="left">
                    	<input type="submit" value="<?php echo htmlspecialchars(__('unstuck.submit'), ENT_QUOTES, 'UTF-8'); ?>"<?php echo $cooldownActive ? ' disabled' : ''; ?> />
                        <p><?php echo __('unstuck.submit_hint'); ?></p>
                    </div>
               <!-- Unstuck submit.End -->

               <div class="clear"></div>

                <div class="description-small">
            		<?php echo __('unstuck.sidebar_free'); ?>
            	</div>

            </div>

          </form>

      	</div>
      <!-- UNSTUCK.End -->

     </div>
	</div>

</div>

</div>
<?php
}

unset($RealmId, $cooldownTime, $cooldownRaw, $chars, $characterFields);

$TPL->LoadFooter();

?>
