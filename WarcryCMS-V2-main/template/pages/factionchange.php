<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'].'/engine/helpers/account_modules.php';

if (!warcry_account_module_enabled('faction')) {
	$TPL->SetTitle('Service Disabled');
	$TPL->LoadHeader();
	echo '<div class="content_holder"><div class="container_2 account"><div class="cont-image"><div class="container_3 account_sub_header"><div class="grad"><div class="page-title">Service Disabled</div><a href="'.$config['BaseURL'].'/index.php?page=account">'.__('account.nav.back').'</a></div></div><p style="padding:30px;text-align:center;">This account module is currently disabled by the staff.</p></div></div></div>';
	$TPL->LoadFooter();
	exit;
}

$moduleTitle = warcry_account_module_get('faction_title', 'Faction Change');
$moduleDescription = trim((string)warcry_account_module_get('faction_description', ''));
$modulePrice = warcry_account_module_price('faction', 5);

$RealmId = $CURUSER->GetRealm();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];
$userGold = (int)$CURUSER->get('gold');
$warcryModernFaction = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();

$TPL->SetTitle($moduleTitle);

if ($warcryModernFaction)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-factionchange.css', false, RESOURCE_LOAD_PRIO_LOW);
}

$TPL->LoadHeader();

if (!function_exists('warcry_character_faction_slug'))
{
	function warcry_character_faction_slug($raceId)
	{
		return in_array((int)$raceId, array(1, 3, 4, 7, 11), true) ? 'alliance' : 'horde';
	}
}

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
			$factionSlug = warcry_character_faction_slug($arr['race']);
			$characterRows[] = array(
				'guid' => (int)$arr['guid'],
				'name' => $arr['name'],
				'level' => (int)$arr['level'],
				'race' => $chars->getRaceString($arr['race']),
				'gender' => ((int)$arr['gender'] === 0 ? __('faction.gender_male') : __('faction.gender_female')),
				'classSimple' => $classSimple,
				'faction' => $factionSlug,
				'newFaction' => ($factionSlug === 'alliance' ? 'horde' : 'alliance'),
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

$factionLead = ($moduleDescription !== '') ? $moduleDescription : __('faction.lead_default');

if ($warcryModernFaction)
{
?>
<div class="content_holder">
	<div class="wc-page-faction">

		<div class="wc-faction-intro">
			<h1 class="wc-faction-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-faction-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('pStore_faction');
		$success = $ERRORS->successPrint('pStore_faction');
		if ($error || $success):
		?>
		<div class="wc-faction-alerts">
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

		<div class="wc-faction-layout">
			<div class="wc-faction-main">
				<section class="wc-faction-card">
					<header class="wc-faction-card__head">
						<div>
							<h2><?php echo htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
							<p><?php echo nl2br(htmlspecialchars($factionLead, ENT_QUOTES, 'UTF-8')); ?></p>
						</div>
					</header>

					<div class="wc-faction-card__body">
						<div class="wc-faction-notice">
							<?php echo __('faction.instructions'); ?>
						</div>

						<div class="wc-faction-notice wc-faction-notice--warning">
							<?php echo __('faction.warning_irreversible'); ?>
						</div>

						<form class="wc-faction-form" method="post" action="<?php echo $baseUrl; ?>/execute.php?take=faction" id="faction-complete-form" data-realm-id="<?php echo (int)$RealmId; ?>" data-price="<?php echo (int)$modulePrice; ?>" data-user-gold="<?php echo (int)$userGold; ?>">

							<div class="wc-faction-section">
								<h3 class="wc-faction-section__label"><?php echo __('faction.select_character'); ?></h3>
								<p class="wc-faction-section__hint"><?php echo __('faction.select_character_hint'); ?></p>

								<?php if ($charactersError === 'load'): ?>
								<div class="wc-faction-error" role="alert">
									<span class="wc-faction-error__icon" aria-hidden="true">!</span>
									<p><?php echo __('faction.load_error'); ?></p>
								</div>
								<?php elseif ($charactersError === 'empty' || count($characterRows) === 0): ?>
								<div class="wc-faction-empty">
									<span class="wc-faction-empty__icon" aria-hidden="true">☹</span>
									<p><?php echo __('faction.no_characters'); ?></p>
								</div>
								<?php else: ?>
								<ul class="wc-faction-char-grid">
									<?php foreach ($characterRows as $index => $character):
										$iconUrl = 'http://wow.zamimg.com/images/wow/icons/medium/class_' . $character['classSimple'] . '.jpg';
										$meta = __('faction.character_meta', array(
											'level' => $character['level'],
											'race' => $character['race'],
											'gender' => $character['gender'],
										));
										$factionLabel = ($character['faction'] === 'alliance' ? __('faction.faction_alliance') : __('faction.faction_horde'));
									?>
									<li class="wc-faction-char-option">
										<input type="radio"
											name="character"
											id="faction-char-<?php echo (int)$character['guid']; ?>"
											value="<?php echo htmlspecialchars($character['name'], ENT_QUOTES, 'UTF-8'); ?>"
											data-meta="<?php echo htmlspecialchars($meta, ENT_QUOTES, 'UTF-8'); ?>"
											data-faction="<?php echo htmlspecialchars($character['faction'], ENT_QUOTES, 'UTF-8'); ?>"
											data-new-faction="<?php echo htmlspecialchars($character['newFaction'], ENT_QUOTES, 'UTF-8'); ?>"
											<?php echo ($index === 0 ? 'checked="checked"' : ''); ?> />
										<label class="wc-faction-char-option__card" for="faction-char-<?php echo (int)$character['guid']; ?>">
											<span class="wc-faction-char-option__icon" style="background-image:url(<?php echo htmlspecialchars($iconUrl, ENT_QUOTES, 'UTF-8'); ?>);"></span>
											<span class="wc-faction-char-option__text">
												<span class="wc-faction-char-option__name"><?php echo htmlspecialchars($character['name'], ENT_QUOTES, 'UTF-8'); ?></span>
												<span class="wc-faction-char-option__meta"><?php echo htmlspecialchars($meta, ENT_QUOTES, 'UTF-8'); ?></span>
											</span>
											<span class="wc-faction-badge wc-faction-badge--<?php echo htmlspecialchars($character['faction'], ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($factionLabel, ENT_QUOTES, 'UTF-8'); ?></span>
										</label>
									</li>
									<?php endforeach; ?>
								</ul>
								<?php endif; ?>
							</div>

						</form>
					</div>
				</section>
			</div>

			<aside class="wc-faction-summary wc-faction-card">
				<header class="wc-faction-card__head">
					<h2><?php echo __('faction.summary_title'); ?></h2>
				</header>
				<div class="wc-faction-card__body">
					<div class="wc-faction-summary__rows">
						<div class="wc-faction-summary__row">
							<span class="wc-faction-summary__row-label"><?php echo __('faction.summary_character'); ?></span>
							<span class="wc-faction-summary__row-value is-muted" id="faction-summary-character"><?php echo __('faction.summary_empty'); ?></span>
							<span class="wc-faction-summary__row-value is-muted" id="faction-summary-character-meta" style="display:none;font-size:12px;font-weight:500;"></span>
						</div>
						<div class="wc-faction-summary__row" id="faction-summary-faction-row" style="display:none;">
							<span class="wc-faction-summary__row-label"><?php echo __('faction.summary_faction'); ?></span>
							<span class="wc-faction-summary__row-value">
								<span class="wc-faction-summary__faction">
									<span class="wc-faction-badge" id="faction-summary-current"></span>
									<span class="wc-faction-summary__arrow" aria-hidden="true">→</span>
									<span class="wc-faction-badge" id="faction-summary-new"></span>
								</span>
							</span>
						</div>
					</div>

					<div class="wc-faction-summary__total">
						<span class="wc-faction-summary__total-label"><?php echo __('faction.summary_total'); ?></span>
						<span class="wc-faction-summary__total-value" id="faction-summary-total"><?php echo (int)$modulePrice; ?> <?php echo __('faction.gold_coins_short'); ?></span>
					</div>

					<div class="wc-faction-summary__balance">
						<span><?php echo __('faction.summary_balance'); ?></span>
						<span class="wc-faction-summary__balance-value<?php echo ($userGold < $modulePrice ? ' is-low' : ''); ?>" id="faction-summary-balance"><?php echo (int)$userGold; ?></span>
					</div>

					<div class="wc-faction-form__actions">
						<button type="submit" form="faction-complete-form" class="wc-faction-btn wc-faction-btn--primary" id="faction-submit-btn"<?php echo (count($characterRows) === 0 || $userGold < $modulePrice ? ' disabled="disabled"' : ''); ?>>
							<?php echo __('faction.purchase'); ?>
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
	  	if ($error = $ERRORS->DoPrint('pStore_faction'))
	  	{
	  		echo $error, '<br><br>';
	  	}
	  	if ($error = $ERRORS->successPrint('pStore_faction'))
	  	{
	  		echo $error, '<br><br>';
	  	}
	  	unset($error);
	  	?>

            <div class="container_3 account_sub_header">
                <div class="grad">
                    <div class="page-title"><?php echo htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8'); ?></div>
                    <a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
                </div>
            </div>

      	<div class="faction-change">

       		<div class="page-desc-holder">
                <?php echo nl2br(htmlspecialchars($factionLead, ENT_QUOTES, 'UTF-8')); ?><br/>
                <?php echo __('faction.service_cost', array('price' => (int)$modulePrice)); ?>
            </div>

            <div class="container_3 account-wide" align="center">
              <div style="padding:30px 0 30px 0;">

                <form action="<?php echo $baseUrl; ?>/execute.php?take=faction" method="post">

                <div style="display:inline-block; padding:0 20px 0 0;">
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
                                    <p>', htmlspecialchars($character['name'], ENT_QUOTES, 'UTF-8'), '</p><span>', __('faction.character_meta', array(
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
                            <p class="select-charcater-selected">', __('faction.select_character'), '</p>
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
                        echo '<p class="there-are-no-chars">', __('faction.no_characters'), '</p>';
                    }
                    else
                    {
                        echo '<p class="there-are-no-chars">', __('faction.load_error'), '</p>';
                    }
                    ?>
               </div>

               <input type="submit" value="<?php echo htmlspecialchars(__('faction.purchase'), ENT_QUOTES, 'UTF-8'); ?>" />

               </form>

              </div>
            </div>

      	</div>

     </div>
	</div>

</div>
<?php
}

unset($characterRows);

if ($warcryModernFaction)
{
	$TPL->AddFooterJs('template/js/page.factionchange.js');
}

$TPL->LoadFooter();

?>
