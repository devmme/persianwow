<?php
if (!defined('init_pages'))
{
    header('HTTP/1.0 404 not found');
    exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'].'/engine/helpers/account_modules.php';

function wc_vote_e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function wc_vote_image_src($value)
{
    $value = trim((string)$value);

    if ($value === '') {
        return '';
    }

    if (preg_match('#^https?://#i', $value)) {
        return $value;
    }

    if (preg_match('#^(?:template|uploads|images|img|assets)/[A-Za-z0-9_./%+\-]+$#', $value)) {
        return $value;
    }

    return '';
}

function wc_vote_seconds_from_cooldown($cooldownTime)
{
    $cooldownTime = strtolower(trim((string)$cooldownTime));

    if ($cooldownTime === '') { return 12 * 60 * 60; }
    if (preg_match('/^\d+$/', $cooldownTime)) { return max(1, (int)$cooldownTime) * 60 * 60; }
    if (preg_match('/^(\d+)\s*h(?:our|ours|rs?)?$/i', $cooldownTime, $m)) { return max(1, (int)$m[1]) * 60 * 60; }
    if (preg_match('/^(\d+)\s*m(?:in|inute|inutes)?$/i', $cooldownTime, $m)) { return max(1, (int)$m[1]) * 60; }
    if (preg_match('/^(\d+)\s*d(?:ay|ays)?$/i', $cooldownTime, $m)) { return max(1, (int)$m[1]) * 24 * 60 * 60; }

    $future = strtotime('+' . $cooldownTime);
    if ($future === false || $future <= time()) { return 12 * 60 * 60; }
    return max(60, $future - time());
}

function wc_vote_data_has_ip_column($DB)
{
    static $has = null;
    if ($has !== null) { return $has; }
    $has = false;
    try
    {
        $check = $DB->query("SHOW COLUMNS FROM `vote_data` LIKE 'ip_address'");
        $has = ($check && $check->rowCount() > 0);
    }
    catch (Exception $e) { $has = false; }
    return $has;
}

function wc_vote_get_ip()
{
    if (isset($_SERVER['HTTP_X_FORWARDED_FOR']) && $_SERVER['HTTP_X_FORWARDED_FOR'] !== '')
    {
        $parts = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        $ip = trim($parts[0]);
        if (filter_var($ip, FILTER_VALIDATE_IP)) { return $ip; }
    }
    if (isset($_SERVER['HTTP_CLIENT_IP']) && filter_var($_SERVER['HTTP_CLIENT_IP'], FILTER_VALIDATE_IP)) { return $_SERVER['HTTP_CLIENT_IP']; }
    return isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '0.0.0.0';
}

function wc_vote_latest_vote_timestamp($DB, $siteid, $accountId, $ip, $useIp)
{
    $latest = 0;
    try
    {
        $st = $DB->prepare("SELECT `timestamp` FROM `vote_data` WHERE `account` = :acc AND `siteid` = :site ORDER BY `id` DESC LIMIT 1");
        $st->execute(array(':acc'=>(int)$accountId, ':site'=>(int)$siteid));
        $row = $st->fetch();
        if ($row && !empty($row['timestamp'])) { $latest = max($latest, (int)strtotime($row['timestamp'])); }
    }
    catch (Exception $e) {}

    if ($useIp && wc_vote_data_has_ip_column($DB))
    {
        try
        {
            $st = $DB->prepare("SELECT `timestamp` FROM `vote_data` WHERE `siteid` = :site AND `ip_address` = :ip ORDER BY `id` DESC LIMIT 1");
            $st->execute(array(':site'=>(int)$siteid, ':ip'=>$ip));
            $row = $st->fetch();
            if ($row && !empty($row['timestamp'])) { $latest = max($latest, (int)strtotime($row['timestamp'])); }
        }
        catch (Exception $e) {}
    }

    return $latest;
}

function wc_vote_format_cooldown_label($cooldownUntil, $CORE)
{
    $cooldownArr = $CORE->convertCooldown($cooldownUntil);

    if ($cooldownArr['days'] > 0)
    {
        return (int)$cooldownArr['days'].' day'.((int)$cooldownArr['days'] > 1 ? 's' : '').' '.(int)$cooldownArr['hours'].'h';
    }
    if ($cooldownArr['hours'] > 0)
    {
        return (int)$cooldownArr['hours'].'h '.(int)$cooldownArr['minutes'].'m';
    }
    if ($cooldownArr['minutes'] > 0)
    {
        return (int)$cooldownArr['minutes'].'m '.(int)$cooldownArr['seconds'].'s';
    }
    if ($cooldownArr['seconds'] > 0)
    {
        return (int)$cooldownArr['seconds'].'s';
    }

    return '';
}

function wc_vote_collect_sites($config, $DB, $CURUSER, $CORE)
{
    $sites = array();
    $VoteSites = new VoteSitesData();
    $defaultCooldown = isset($config['VOTE']['Cooldown']) ? $config['VOTE']['Cooldown'] : '12 hours';
    $defaultReward = isset($config['VOTE']['PPV']) ? (int)$config['VOTE']['PPV'] : 2;
    $ipCheck = isset($config['VOTE']['IP_CHECK']) ? (bool)$config['VOTE']['IP_CHECK'] : true;
    $accountId = (int)$CURUSER->get('id');
    $ip = wc_vote_get_ip();

    foreach ($VoteSites->data as $id => $data)
    {
        $id = (int)$id;
        $reward = isset($data['reward_silver']) && (int)$data['reward_silver'] > 0
            ? (int)$data['reward_silver']
            : $defaultReward;
        $cooldownSeconds = wc_vote_seconds_from_cooldown(
            isset($data['cooldown']) && trim((string)$data['cooldown']) !== ''
                ? $data['cooldown']
                : $defaultCooldown
        );
        $accountCooldown = (int)$CURUSER->getCooldown('votingsite'.$id);
        $latestVote = wc_vote_latest_vote_timestamp($DB, $id, $accountId, $ip, $ipCheck);
        $cooldownUntil = max($accountCooldown, ($latestVote > 0 ? $latestVote + $cooldownSeconds : 0));
        $ready = time() > $cooldownUntil;

        $sites[] = array(
            'id' => $id,
            'name' => isset($data['name']) ? $data['name'] : 'Vote Site',
            'url' => isset($data['url']) ? trim((string)$data['url']) : '#',
            'img' => wc_vote_image_src(isset($data['img']) ? $data['img'] : ''),
            'reward' => $reward,
            'ready' => $ready,
            'cooldown_until' => $ready ? 0 : $cooldownUntil,
            'cooldown_label' => $ready ? '' : wc_vote_format_cooldown_label($cooldownUntil, $CORE),
        );
    }

    unset($VoteSites);
    return $sites;
}

$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$storeUrl = $config['BaseURL'] . '/index.php?page=store';
$warcryModernVote = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();

if (!warcry_vote_enabled())
{
    $TPL->SetTitle(__('vote.disabled_title'));
    if ($warcryModernVote)
    {
        $TPL->SetParameters(array('slider' => true, 'topbar' => true));
        $TPL->AddCSS('template/style/page-vote.css', false, RESOURCE_LOAD_PRIO_LOW);
    }
    $TPL->LoadHeader();
    if ($warcryModernVote)
    {
        echo '<div class="content_holder"><div class="wc-page-vote"><div class="wc-vote-intro"><h1 class="wc-vote-intro__title">'.__('account.panel_title').'</h1><a class="wc-vote-intro__back" href="'.$accountUrl.'">'.__('account.nav.back').'</a></div><p class="wc-vote-disabled">'.__('vote.disabled_message').'</p></div></div>';
    }
    else
    {
        echo '<div class="content_holder"><div class="container_2 account"><div class="cont-image"><div class="container_3 account_sub_header"><div class="grad"><div class="page-title">'.wc_vote_e(__('vote.disabled_title')).'</div><a href="'.$accountUrl.'">'.__('account.nav.back').'</a></div></div><p style="padding:30px;text-align:center;">'.__('vote.disabled_message').'</p></div></div></div>';
    }
    $TPL->LoadFooter();
    exit;
}

$moduleTitle = warcry_account_module_get('vote_title', __('vote.title'));
$moduleDescription = trim((string)warcry_account_module_get('vote_description', ''));
$pageLead = ($moduleDescription !== '') ? $moduleDescription : __('vote.lead_default');
$voteSites = wc_vote_collect_sites($config, $DB, $CURUSER, $CORE);
$readyCount = 0;
foreach ($voteSites as $site) { if ($site['ready']) { $readyCount++; } }
$totalSites = count($voteSites);
$silverBalance = (int)$CURUSER->get('silver');

$TPL->SetTitle($moduleTitle);

if ($warcryModernVote)
{
    $TPL->SetParameters(array('slider' => true, 'topbar' => true));
    $TPL->AddCSS('template/style/page-vote.css', false, RESOURCE_LOAD_PRIO_LOW);
    $TPL->AddJS('template/js/page.vote.js', false, RESOURCE_LOAD_PRIO_LOW);
}
else
{
    $TPL->AddCSS('template/style/page-vote.css');
}

$TPL->LoadHeader();

if ($warcryModernVote):
?>
<div class="content_holder">
	<div class="wc-page-vote">

		<div class="wc-vote-intro">
			<h1 class="wc-vote-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-vote-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('vote');
		$success = $ERRORS->successPrint('vote');
		if ($error || $success):
		?>
		<div class="wc-vote-alerts">
			<?php
			if ($error) { echo $error; }
			if ($success) { echo $success; }
			unset($error, $success);
			?>
		</div>
		<?php endif; ?>

		<div class="wc-vote-layout">

			<div class="wc-vote-main">
				<section class="wc-vote-card">
					<header class="wc-vote-card__head">
						<h2><?php echo wc_vote_e($moduleTitle); ?></h2>
						<p><?php echo wc_vote_e($pageLead); ?></p>
					</header>

					<?php if ($totalSites > 0): ?>
					<div class="wc-vote-summary" role="status">
						<span class="wc-vote-summary__pill<?php echo $readyCount > 0 ? ' is-ready' : ''; ?>">
							<?php echo __('vote.sites_ready', array('ready' => $readyCount, 'total' => $totalSites)); ?>
						</span>
						<span class="wc-vote-summary__hint"><?php echo __('vote.spend_coins'); ?></span>
					</div>

					<ul class="wc-vote-grid">
						<?php foreach ($voteSites as $site):
							$executeUrl = $config['BaseURL'].'/execute.php?take=vote&amp;site='.$site['id'];
							$imageMarkup = $site['img'] !== ''
								? '<span class="wc-vote-card-site__logo"><img src="'.wc_vote_e($site['img']).'" alt="'.wc_vote_e($site['name']).'" loading="lazy" onerror="this.style.display=\'none\';this.parentNode.classList.add(\'is-empty\');"></span>'
								: '<span class="wc-vote-card-site__logo is-empty" aria-hidden="true"></span>';
						?>
						<li class="wc-vote-card-site<?php echo $site['ready'] ? ' is-ready' : ' is-cooldown'; ?>">
							<?php echo $imageMarkup; ?>
							<h3 class="wc-vote-card-site__name"><?php echo wc_vote_e($site['name']); ?></h3>
							<p class="wc-vote-card-site__reward"><?php echo __('vote.reward_per_site', array('count' => (int)$site['reward'])); ?></p>
							<?php if ($site['ready']): ?>
							<span class="wc-vote-card-site__status wc-vote-card-site__status--ready"><?php echo __('vote.ready'); ?></span>
							<a class="wc-vote-card-site__btn" href="<?php echo $executeUrl; ?>" data-vote-url="<?php echo wc_vote_e($site['url']); ?>" rel="noopener">
								<?php echo __('vote.ready'); ?>
							</a>
							<?php else: ?>
							<span class="wc-vote-card-site__status wc-vote-card-site__status--wait"><?php echo __('vote.cooldown'); ?></span>
							<p class="wc-vote-card-site__timer" data-vote-until="<?php echo (int)$site['cooldown_until']; ?>" data-vote-label="<?php echo wc_vote_e(__('vote.cooldown_in', array('time' => '{time}'))); ?>">
								<?php echo __('vote.cooldown_in', array('time' => $site['cooldown_label'])); ?>
							</p>
							<span class="wc-vote-card-site__btn is-disabled" aria-disabled="true"><?php echo __('vote.cooldown'); ?></span>
							<?php endif; ?>
						</li>
						<?php endforeach; ?>
					</ul>
					<?php else: ?>
					<div class="wc-vote-empty">
						<p><?php echo __('vote.no_sites'); ?></p>
					</div>
					<?php endif; ?>
				</section>
			</div>

			<aside class="wc-vote-sidebar">
				<section class="wc-vote-card wc-vote-sidebar-card">
					<header class="wc-vote-card__head">
						<h2><?php echo __('vote.sidebar_balance'); ?></h2>
					</header>
					<div class="wc-vote-sidebar-card__body">
						<p class="wc-vote-balance">
							<span class="wc-coin wc-coin--silver" title="Silver"><?php echo $silverBalance; ?></span>
						</p>
						<a class="wc-vote-store-link" href="<?php echo $storeUrl; ?>"><?php echo __('vote.visit_store'); ?></a>
					</div>
				</section>

				<section class="wc-vote-card wc-vote-sidebar-card">
					<header class="wc-vote-card__head">
						<h2><?php echo __('vote.sidebar_how'); ?></h2>
					</header>
					<ol class="wc-vote-steps">
						<li><?php echo __('vote.sidebar_step1'); ?></li>
						<li><?php echo __('vote.sidebar_step2'); ?></li>
						<li><?php echo __('vote.sidebar_step3'); ?></li>
					</ol>
				</section>
			</aside>

		</div>
	</div>
</div>
<?php
else:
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
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=unstuck"><?php echo __('account.nav.unstuck'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=settings"><?php echo __('account.nav.settings'); ?></a></li>
        </ul>
    </div>
</div>

    <div class="container_2 account" align="center">
     <div class="cont-image">

    <?php
    if ($error = $ERRORS->DoPrint('vote')) { echo $error, '<br><br>'; }
    if ($error = $ERRORS->successPrint('vote')) { echo $error, '<br><br>'; }
    unset($error);
    ?>

      <div class="container_3 account_sub_header">
         <div class="grad">
            <div class="page-title"><?php echo wc_vote_e($moduleTitle); ?></div>
            <a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
         </div>
      </div>

        <div class="vote-page vote-page--legacy">
            <div class="page-desc-holder vote-page__lead">
                <?php echo wc_vote_e($pageLead); ?>
                <?php if ($totalSites > 0): ?>
                <p class="vote-page__status"><?php echo __('vote.sites_ready', array('ready' => $readyCount, 'total' => $totalSites)); ?></p>
                <?php endif; ?>
            </div>

            <div class="container_3 account-wide" align="center">
                <?php if ($totalSites === 0): ?>
                <p class="vote-page__empty"><?php echo __('vote.no_sites'); ?></p>
                <?php else: ?>
                    <ul class="vote-sites-cont">
                        <?php foreach ($voteSites as $site):
                            $executeUrl = $config['BaseURL'].'/execute.php?take=vote&amp;site='.$site['id'];
                            $imageMarkup = $site['img'] !== ''
                                ? '<span class="vote-site-image"><img src="'.wc_vote_e($site['img']).'" alt="'.wc_vote_e($site['name']).'" loading="lazy" onerror="this.style.display=\'none\';this.parentNode.className+=\' vote-site-image-empty\';"></span>'
                                : '<span class="vote-site-image vote-site-image-empty"></span>';
                            if ($site['ready']):
                        ?>
                        <li class="is-ready">
                          <a href="<?php echo $executeUrl; ?>" data-vote-url="<?php echo wc_vote_e($site['url']); ?>" rel="noopener">
                            <?php echo $imageMarkup; ?>
                            <strong class="vote-site-name"><?php echo wc_vote_e($site['name']); ?></strong>
                            <p><?php echo __('vote.ready'); ?></p>
                          </a>
                        </li>
                        <?php else: ?>
                        <li class="not-active">
                          <a href="<?php echo wc_vote_e($site['url']); ?>" rel="noopener" tabindex="-1" aria-disabled="true">
                            <?php echo $imageMarkup; ?>
                            <strong class="vote-site-name"><?php echo wc_vote_e($site['name']); ?></strong>
                            <p data-vote-until="<?php echo (int)$site['cooldown_until']; ?>"><?php echo __('vote.cooldown_in', array('time' => $site['cooldown_label'])); ?></p>
                          </a>
                        </li>
                        <?php
                            endif;
                        endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>

     </div>
    </div>

</div>
<?php
endif;

$TPL->LoadFooter();

?>
