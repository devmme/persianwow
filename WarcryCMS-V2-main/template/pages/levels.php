<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'].'/engine/helpers/account_modules.php';

if (!warcry_account_module_enabled('levels')) {
	$TPL->SetTitle('Service Disabled');
	$TPL->LoadHeader();
	echo '<div class="content_holder"><div class="container_2 account"><div class="cont-image"><div class="container_3 account_sub_header"><div class="grad"><div class="page-title">Service Disabled</div><a href="'.$config['BaseURL'].'/index.php?page=account">'.__('account.nav.back').'</a></div></div><p style="padding:30px;text-align:center;">This account module is currently disabled by the staff.</p></div></div></div>';
	$TPL->LoadFooter();
	exit;
}

$levelsTitle = warcry_account_module_get('levels_title', 'Character Level Up');
$levelsDescription = trim((string)warcry_account_module_get('levels_description', ''));
$levelsDataObject = new LevelsData();
$levelPackages = $levelsDataObject->getAll();

$RealmId = $CURUSER->GetRealm();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];
$warcryModernLevels = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();

$TPL->SetTitle($levelsTitle);

if ($warcryModernLevels)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-levels.css', false, RESOURCE_LOAD_PRIO_LOW);
}

$TPL->LoadHeader();

$characterRows = array();
$charactersError = '';
$charactersLoaded = false;

$CORE->load_ServerModule('character');
$chars = new server_Character();

if ($chars->setRealm($RealmId))
{
	if ($res = $chars->getAccountCharacters())
	{
		$charactersLoaded = true;
		while ($arr = $res->fetch())
		{
			$classSimple = str_replace(' ', '', strtolower($chars->getClassString($arr['class'])));
			$characterRows[] = array(
				'guid' => (int)$arr['guid'],
				'name' => $arr['name'],
				'level' => (int)$arr['level'],
				'race' => $chars->getRaceString($arr['race']),
				'gender' => ((int)$arr['gender'] === 0 ? __('levels.gender_male') : __('levels.gender_female')),
				'classSimple' => $classSimple,
			);
		}
		unset($arr, $res);
	}
	else
	{
		$charactersError = 'empty';
	}
}
else
{
	$charactersError = 'load';
}

unset($chars);

$levelsLead = ($levelsDescription !== '') ? $levelsDescription : __('levels.lead_default');

if ($warcryModernLevels)
{
?>
<div class="content_holder">
	<div class="wc-page-levels">

		<div class="wc-levels-intro">
			<h1 class="wc-levels-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-levels-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('pStore_levels');
		$success = $ERRORS->successPrint('pStore_levels');
		if ($error || $success):
		?>
		<div class="wc-levels-alerts">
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

		<div class="wc-levels-layout">
			<div class="wc-levels-main">
				<section class="wc-levels-card">
					<header class="wc-levels-card__head">
						<div>
							<h2><?php echo htmlspecialchars($levelsTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
							<p><?php echo nl2br(htmlspecialchars($levelsLead, ENT_QUOTES, 'UTF-8')); ?></p>
						</div>
					</header>

					<div class="wc-levels-card__body">
						<div class="wc-levels-notice">
							<?php echo __('levels.instructions'); ?>
						</div>

						<form class="wc-levels-form" method="post" action="<?php echo $baseUrl; ?>/execute.php?take=level" id="levels-complete-form" data-realm-id="<?php echo (int)$RealmId; ?>">

							<div class="wc-levels-section">
								<h3 class="wc-levels-section__label"><?php echo __('levels.select_character'); ?></h3>
								<p class="wc-levels-section__hint"><?php echo __('levels.select_character_hint'); ?></p>

								<?php if ($charactersError === 'load'): ?>
								<div class="wc-levels-error" role="alert">
									<span class="wc-levels-error__icon" aria-hidden="true">!</span>
									<p><?php echo __('levels.load_error'); ?></p>
								</div>
								<?php elseif ($charactersError === 'empty' || count($characterRows) === 0): ?>
								<div class="wc-levels-empty">
									<span class="wc-levels-empty__icon" aria-hidden="true">☹</span>
									<p><?php echo __('levels.no_characters'); ?></p>
								</div>
								<?php else: ?>
								<ul class="wc-levels-char-grid">
									<?php foreach ($characterRows as $index => $character):
										$iconUrl = 'http://wow.zamimg.com/images/wow/icons/medium/class_' . $character['classSimple'] . '.jpg';
										$meta = __('levels.character_meta', array(
											'level' => $character['level'],
											'race' => $character['race'],
											'gender' => $character['gender'],
										));
									?>
									<li class="wc-levels-char-option">
										<input type="radio"
											name="character"
											id="levels-char-<?php echo (int)$character['guid']; ?>"
											value="<?php echo htmlspecialchars($character['name'], ENT_QUOTES, 'UTF-8'); ?>"
											data-meta="<?php echo htmlspecialchars($meta, ENT_QUOTES, 'UTF-8'); ?>"
											<?php echo ($index === 0 ? 'checked="checked"' : ''); ?> />
										<label class="wc-levels-char-option__card" for="levels-char-<?php echo (int)$character['guid']; ?>">
											<span class="wc-levels-char-option__icon" style="background-image:url(<?php echo htmlspecialchars($iconUrl, ENT_QUOTES, 'UTF-8'); ?>);"></span>
											<span class="wc-levels-char-option__text">
												<span class="wc-levels-char-option__name"><?php echo htmlspecialchars($character['name'], ENT_QUOTES, 'UTF-8'); ?></span>
												<span class="wc-levels-char-option__meta"><?php echo htmlspecialchars($meta, ENT_QUOTES, 'UTF-8'); ?></span>
											</span>
										</label>
									</li>
									<?php endforeach; ?>
								</ul>
								<?php endif; ?>
							</div>

							<div class="wc-levels-section">
								<h3 class="wc-levels-section__label"><?php echo __('levels.select_package'); ?></h3>
								<p class="wc-levels-section__hint"><?php echo __('levels.select_package_hint'); ?></p>

								<ul class="wc-levels-package-grid">
									<?php foreach ($levelPackages as $pkgId => $pkg):
										$pkgLabel = __('levels.package_title', array('level' => (int)$pkg['level']));
										$pkgRewards = __('levels.package_rewards', array(
											'level' => (int)$pkg['level'],
											'gold' => number_format((int)$pkg['rewardGold']),
											'bags' => (int)$pkg['bags'],
											'slots' => (int)$pkg['bagSlots'],
										));
									?>
									<li class="wc-levels-package-option">
										<input type="radio"
											name="levels"
											id="levels-pkg-<?php echo (int)$pkgId; ?>"
											value="<?php echo (int)$pkgId; ?>"
											data-label="<?php echo htmlspecialchars($pkgLabel, ENT_QUOTES, 'UTF-8'); ?>"
											data-rewards="<?php echo htmlspecialchars($pkgRewards, ENT_QUOTES, 'UTF-8'); ?>"
											data-price="<?php echo (int)$pkg['price']; ?>" />
										<label class="wc-levels-package-option__card" for="levels-pkg-<?php echo (int)$pkgId; ?>">
											<span class="wc-levels-package-option__icon"><?php echo (int)$pkg['level']; ?></span>
											<span class="wc-levels-package-option__text">
												<span class="wc-levels-package-option__name"><?php echo htmlspecialchars($pkgLabel, ENT_QUOTES, 'UTF-8'); ?></span>
												<span class="wc-levels-package-option__meta"><?php echo htmlspecialchars($pkgRewards, ENT_QUOTES, 'UTF-8'); ?></span>
												<span class="wc-levels-package-option__price">
													<?php echo (int)$pkg['price']; ?> <?php echo __('levels.gold_coins_short'); ?>
												</span>
											</span>
										</label>
									</li>
									<?php endforeach; ?>
								</ul>
							</div>

						</form>
					</div>
				</section>
			</div>

			<aside class="wc-levels-summary wc-levels-card">
				<header class="wc-levels-card__head">
					<h2><?php echo __('levels.summary_title'); ?></h2>
				</header>
				<div class="wc-levels-card__body">
					<div class="wc-levels-summary__rows">
						<div class="wc-levels-summary__row">
							<span class="wc-levels-summary__row-label"><?php echo __('levels.summary_character'); ?></span>
							<span class="wc-levels-summary__row-value is-muted" id="levels-summary-character"><?php echo __('levels.summary_empty'); ?></span>
							<span class="wc-levels-summary__row-value is-muted" id="levels-summary-character-meta" style="display:none;font-size:12px;font-weight:500;"></span>
						</div>
						<div class="wc-levels-summary__row">
							<span class="wc-levels-summary__row-label"><?php echo __('levels.summary_package'); ?></span>
							<span class="wc-levels-summary__row-value is-muted" id="levels-summary-package"><?php echo __('levels.summary_empty'); ?></span>
							<span class="wc-levels-summary__row-value is-muted" id="levels-summary-rewards" style="display:none;font-size:12px;font-weight:500;"></span>
						</div>
					</div>

					<div class="wc-levels-summary__total">
						<span class="wc-levels-summary__total-label"><?php echo __('levels.summary_total'); ?></span>
						<span class="wc-levels-summary__total-value" id="levels-summary-total">—</span>
					</div>

					<div class="wc-levels-form__actions">
						<button type="submit" form="levels-complete-form" class="wc-levels-btn wc-levels-btn--primary" id="levels-submit-btn" disabled="disabled">
							<?php echo __('levels.purchase'); ?>
						</button>
					</div>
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
	if ($error = $ERRORS->DoPrint('pStore_levels'))
	{
		echo $error, '<br><br>';
	}
	if ($error = $ERRORS->successPrint('pStore_levels'))
	{
		echo $error, '<br><br>';
	}
	unset($error);
	?>

            <div class="container_3 account_sub_header">
                <div class="grad">
                    <div class="page-title"><?php echo htmlspecialchars($levelsTitle, ENT_QUOTES, 'UTF-8'); ?></div>
                    <a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
                </div>
            </div>

      <!-- LEVEL UP -->
      	<div class="faction-change">

       		<div class="page-desc-holder">
                <?php echo nl2br(htmlspecialchars($levelsLead, ENT_QUOTES, 'UTF-8')); ?>
            </div>

            <div class="container_3 account-wide" align="center">

  			<form action="<?php echo $baseUrl; ?>/execute.php?take=level" method="post">

                <div style=" padding:20px 0 20px 0">

                <!-- Charcaters Select -->
   			    <div style="display:inline-block; vertical-align:top; margin:0 15px 0 0;">

					<?php
                    if ($charactersLoaded && count($characterRows) > 0)
                    {
                        $selectOptions = '';

                        foreach ($characterRows as $character)
                        {
                            echo '
                            <div id="character-option-', $character['guid'], '" style="display:none;">
                                <div class="character-holder">
                                    <div class="s-class-icon ', $character['classSimple'], '" style="background-image:url(http://wow.zamimg.com/images/wow/icons/medium/class_', $character['classSimple'], '.jpg);"></div>
                                    <p>', htmlspecialchars($character['name'], ENT_QUOTES, 'UTF-8'), '</p><span>', __('levels.character_meta', array(
                                        'level' => $character['level'],
                                        'race' => $character['race'],
                                        'gender' => $character['gender'],
                                    )), '</span>
                                </div>
                            </div>';

                            $selectOptions .= '<option value="'. htmlspecialchars($character['name'], ENT_QUOTES, 'UTF-8') .'" getHtmlFrom="#character-option-'. $character['guid'] .'"></option>';
                        }

                        echo '
                        <div id="select-charcater-selected" style="display:none;">
                            <p class="select-charcater-selected">', __('levels.select_character'), '</p>
                        </div>
                        <div style="display:inline-block;">
                            <select styled="true" id="character-select" name="character">
                                <option selected="selected" disabled="disabled" getHtmlFrom="#select-charcater-selected"></option>
                                ', $selectOptions, '
                            </select>
                        </div>';
                        unset($selectOptions);
                    }
                    elseif ($charactersError === 'empty')
                    {
                        echo '<p class="there-are-no-chars">', __('levels.no_characters'), '</p>';
                    }
                    else
                    {
                        echo '<p class="there-are-no-chars">', __('levels.load_error'), '</p>';
                    }
                    ?>

               </div>

               <!-- SELECT Levels -->
               		<div style="display:inline-block; vertical-align:top;">

               			<div id="choose-level" style="display:none;"><p class="choose-level"><?php echo __('levels.select_package'); ?></p></div>

                        <?php foreach ($levelPackages as $pkgId => $pkg): ?>
                            <div id="levels-option-<?php echo (int)$pkgId; ?>" style="display:none;">
                                <div class="level-option">
                                    <b><?php echo __('levels.package_title', array('level' => (int)$pkg['level'])); ?></b>
                                    <i>(<?php echo (int)$pkg['price']; ?> <?php echo __('levels.gold_coins_short'); ?>)</i>
                                    <span><?php echo __('levels.package_rewards', array(
                                        'level' => (int)$pkg['level'],
                                        'gold' => number_format((int)$pkg['rewardGold']),
                                        'bags' => (int)$pkg['bags'],
                                        'slots' => (int)$pkg['bagSlots'],
                                    )); ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>

	               		<select styled="true" id="levels-select" name="levels">
                        	<option selected="selected" disabled="disabled" value="null" getHtmlFrom="#choose-level"></option>
                            <?php foreach ($levelPackages as $pkgId => $pkg): ?>
                                <option value="<?php echo (int)$pkgId; ?>" getHtmlFrom="#levels-option-<?php echo (int)$pkgId; ?>"></option>
                            <?php endforeach; ?>
	                    </select>
                    </div>

               <input style="top:3px; margin:0 0 0 15px;" type="submit" value="<?php echo htmlspecialchars(__('levels.purchase'), ENT_QUOTES, 'UTF-8'); ?>" />
               </div>

           </form>

           </div>

      	</div>
      <!-- LEVEL UP.End -->

     </div>
	</div>

</div>
<?php
}

unset($levelsDataObject, $levelPackages, $characterRows);

if ($warcryModernLevels)
{
	$TPL->AddFooterJs('template/js/page.levels.js');
}

$TPL->LoadFooter();

?>
