<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'].'/engine/helpers/account_modules.php';

$RealmId = $CURUSER->GetRealm();
$teleportPrice = warcry_account_module_price('teleporter', 2);
$teleportDescription = warcry_account_module_get('teleporter_description', 'The Teleporter can be used while you are in-game. There is no cooldown on this tool.');
$warcryModernTeleporter = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$mapsPartial = $config['RootPath'] . '/template/partials/teleporter_maps.php';
$formPartial = $config['RootPath'] . '/template/partials/teleporter_character_form.php';

$TPL->SetTitle(__('account.menu.teleporter'));

if ($warcryModernTeleporter)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-teleporter.css', false, RESOURCE_LOAD_PRIO_LOW);
}
else
{
	$TPL->AddCSS('template/style/page-teleporter.css');
}

$TPL->LoadHeader();

if ($warcryModernTeleporter)
{
	$sidebarBadge = $teleportPrice > 0
		? sprintf(__('teleporter.sidebar_cost'), (int)$teleportPrice)
		: __('teleporter.sidebar_free');
?>
<div class="content_holder">
	<div class="wc-page-teleporter">

		<div class="wc-teleporter-intro">
			<h1 class="wc-teleporter-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-teleporter-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('teleport');
		$success = $ERRORS->successPrint('teleport');
		if ($error || $success):
		?>
		<div class="wc-teleporter-alerts">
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

		<div class="wc-teleporter-layout">
			<div class="wc-teleporter-main">
				<div class="wc-teleporter-card">
					<header class="wc-teleporter-card__head">
						<h2><?php echo __('account.menu.teleporter'); ?></h2>
						<p><?php echo __('teleporter.lead'); ?></p>
					</header>

					<div class="wc-teleporter-callouts" role="list">
						<div class="wc-teleporter-callout wc-teleporter-callout--ok" role="listitem">
							<span class="wc-teleporter-callout__icon" aria-hidden="true">◎</span>
							<div class="wc-teleporter-callout__text">
								<strong><?php echo __('teleporter.tip_ingame_title'); ?></strong>
								<span><?php echo nl2br(htmlspecialchars($teleportDescription, ENT_QUOTES, 'UTF-8')); ?></span>
							</div>
						</div>
						<div class="wc-teleporter-callout wc-teleporter-callout--cost" role="listitem">
							<span class="wc-teleporter-callout__icon" aria-hidden="true">◆</span>
							<div class="wc-teleporter-callout__text">
								<strong><?php echo __('teleporter.tip_price_title'); ?></strong>
								<span>
									<?php if ($teleportPrice > 0): ?>
										<?php echo sprintf(__('teleporter.tip_price_desc'), (int)$teleportPrice); ?>
									<?php else: ?>
										<?php echo __('teleporter.tip_free'); ?>
									<?php endif; ?>
								</span>
							</div>
						</div>
					</div>

					<div class="wc-teleporter-map-wrap">
						<div class="teleporter">
							<div class="wc-teleporter-map-stage">
								<div class="map-holder" align="center">
									<?php require $mapsPartial; ?>
								</div>
								<?php
								$teleporterFormModern = true;
								$teleporterRealmId = $RealmId;
								require $formPartial;
								unset($teleporterFormModern, $teleporterRealmId);
								?>
							</div>
						</div>
					</div>
				</div>
			</div>

			<aside class="wc-teleporter-aside">
				<div class="wc-teleporter-side-card">
					<h3><?php echo __('teleporter.sidebar_title'); ?></h3>
					<ol class="wc-teleporter-steps">
						<li><?php echo __('teleporter.sidebar_step1'); ?></li>
						<li><?php echo __('teleporter.sidebar_step2'); ?></li>
						<li><?php echo __('teleporter.sidebar_step3'); ?></li>
					</ol>
					<span class="wc-teleporter-badge"><?php echo htmlspecialchars($sidebarBadge, ENT_QUOTES, 'UTF-8'); ?></span>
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
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=buycoins">Buy Coins</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=vote">Vote</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=pstore">Premium Store</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=unstuck">Unstuck</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=settings">Settings & Options</a></li>
        </ul>
    </div>
</div>

  	<div class="container_2 account" align="center">
     <div class="cont-image">

      <div class="container_3 account_sub_header">
         <div class="grad">
       		<div class="page-title"><?php echo __('account.menu.teleporter'); ?></div>
       		<a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
      	 </div>
      </div>

      	<div class="teleporter">

       		<div class="page-desc-holder">
  				<?php echo nl2br(htmlspecialchars($teleportDescription, ENT_QUOTES, 'UTF-8')); ?><br/>
				<?php if ($teleportPrice > 0): ?>
				Each teleport costs <font color="#808080"><b><?php echo (int)$teleportPrice; ?> silver</b></font> coins.
				<?php else: ?>
				Teleportation is currently free.
				<?php endif; ?>
            </div>

            <?php
			if ($error = $ERRORS->DoPrint('teleport'))
			{
				echo '<br>', $error, '<br><br>';
			}
			if ($error = $ERRORS->successPrint('teleport'))
			{
				echo '<br>', $error, '<br><br>';
			}
			unset($error);
			?>

            <div class="container_3 account-wide padding-tele" align="center">

                <div class="map-holder" align="center">
					<?php require $mapsPartial; ?>
                </div>

                <?php
				$teleporterFormModern = false;
				$teleporterRealmId = $RealmId;
				require $formPartial;
				unset($teleporterFormModern, $teleporterRealmId);
				?>
            </div>

      	</div>

     </div>
	</div>

</div>

</div>
<?php
}

$TPL->AddFooterJs('template/js/jquery.easyTooltip.js');
$TPL->AddFooterJs('template/js/teleporter.js');
$TPL->AddFooterJs('template/js/northrend.js');
$TPL->AddFooterJs('template/js/kalimdor.js');
$TPL->AddFooterJs('template/js/eastern-kingdoms.js');
$TPL->LoadFooter();

?>
