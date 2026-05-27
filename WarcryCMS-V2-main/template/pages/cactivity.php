<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

$warcryModernCactivity = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];

$TPL->SetTitle(__('cactivity.title'));

if ($warcryModernCactivity)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-cactivity.css', false, RESOURCE_LOAD_PRIO_LOW);
}
else
{
	$TPL->AddCSS('template/style/page-activity-all.css');
}

$TPL->LoadHeader();

$p = (isset($_GET['p']) ? (int)$_GET['p'] : 1);
if ($p < 1)
{
	$p = 1;
}

$CORE->load_CoreModule('paginationType2');

$pagies = new Pagination();
$pagies->addToLink('?page=' . $pageName);

$perPage = $warcryModernCactivity ? 10 : 8;
$where = '';

$res = $DB->prepare('SELECT COUNT(*) FROM `coin_activity` WHERE `account` = :acc ' . $where . ';');
$res->bindValue(':acc', (int)$CURUSER->get('id'), PDO::PARAM_INT);
$res->execute();

$count_row = $res->fetch(PDO::FETCH_NUM);
$count = (int)$count_row[0];

unset($count_row, $res);

$records = array();

if ($count > 0)
{
	$pages = $pagies->calculate_pages($count, $perPage, $p);

	$res = $DB->prepare('SELECT * FROM `coin_activity` WHERE `account` = :acc ORDER BY id DESC LIMIT ' . $pages['limit'] . ';');
	$res->bindValue(':acc', (int)$CURUSER->get('id'), PDO::PARAM_INT);
	$res->execute();

	while ($arr = $res->fetch(PDO::FETCH_ASSOC))
	{
		$records[] = $arr;
	}

	unset($arr, $res);
}
else
{
	$pages = array(
		'limit' => '',
		'first' => '',
		'previous' => '',
		'info' => '',
		'next' => '',
		'last' => '',
	);
}

function cactivity_h($value)
{
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function cactivity_row_meta($row)
{
	$sourceType = 'neutral';
	$sourceLabel = '';

	switch ((int)$row['sourceType'])
	{
		case CA_SOURCE_TYPE_PURCHASE:
			$sourceType = 'purchase';
			$sourceLabel = __('cactivity.source_purchased');
			break;
		case CA_SOURCE_TYPE_REWARD:
			$sourceType = 'reward';
			$sourceLabel = __('cactivity.source_reward');
			break;
		case CA_SOURCE_TYPE_DEDUCTION:
			$sourceType = 'deduction';
			$sourceLabel = __('cactivity.source_deduction');
			break;
		default:
			$sourceLabel = __('cactivity.source_other');
			break;
	}

	switch ((int)$row['coinsType'])
	{
		case CA_COIN_TYPE_SILVER:
			$coinType = __('cactivity.coin_silver');
			$coinClass = 'silver';
			break;
		case CA_COIN_TYPE_GOLD:
			$coinType = __('cactivity.coin_gold');
			$coinClass = 'gold';
			break;
		default:
			$coinType = __('cactivity.coin_unknown');
			$coinClass = 'neutral';
			break;
	}

	$isMinus = ((int)$row['exchangeType'] === CA_EXCHANGE_TYPE_MINUS);
	$sign = $isMinus ? '-' : '+';
	$icon = $isMinus ? '−' : '+';

	return array(
		'sourceType' => $sourceType,
		'sourceLabel' => $sourceLabel,
		'coinType' => $coinType,
		'coinClass' => $coinClass,
		'isMinus' => $isMinus,
		'sign' => $sign,
		'icon' => $icon,
		'amount' => (int)$row['amount'],
		'source' => (string)$row['source'],
	);
}

function cactivity_format_time($CORE, $timeRaw)
{
	$time = $CORE->getTime(true, $timeRaw);
	$formatted = $time->format('d F Y, H:i:s');
	unset($time);
	return $formatted;
}

function cactivity_page_link($pageNum, $label, $disabled = false)
{
	global $config;

	if ($disabled)
	{
		return '<li><span>' . cactivity_h($label) . '</span></li>';
	}

	return '<li><a href="' . $config['BaseURL'] . '/index.php?page=cactivity&p=' . (int)$pageNum . '">' . cactivity_h($label) . '</a></li>';
}

if ($warcryModernCactivity)
{
	$goldBalance = (int)$CURUSER->get('gold');
	$silverBalance = (int)$CURUSER->get('silver');
	$totalPages = ($count > 0 ? (int)ceil($count / $perPage) : 1);
	$p = isset($pages['current']) ? (int)$pages['current'] : $p;
	if ($p > $totalPages)
	{
		$p = $totalPages;
	}
	$offset = ($p - 1) * $perPage;
?>
<div class="content_holder">
	<div class="wc-page-cactivity">

		<div class="wc-cactivity-intro">
			<h1 class="wc-cactivity-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-cactivity-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<div class="wc-cactivity-layout">
			<div class="wc-cactivity-main">
				<div class="wc-cactivity-card">
					<header class="wc-cactivity-card__head">
						<h2><?php echo __('cactivity.heading'); ?></h2>
						<p><?php echo __('cactivity.lead'); ?></p>
					</header>

					<div class="wc-cactivity-balance">
						<p class="wc-cactivity-balance__label"><?php echo __('cactivity.balance_label'); ?></p>
						<span class="wc-cactivity-coin wc-cactivity-coin--gold"><?php echo number_format($goldBalance); ?> <?php echo __('cactivity.gold_coins'); ?></span>
						<span class="wc-cactivity-coin wc-cactivity-coin--silver"><?php echo number_format($silverBalance); ?> <?php echo __('cactivity.silver_coins'); ?></span>
					</div>

					<?php if ($count > 0): ?>
					<div class="wc-cactivity-meta">
						<span class="wc-cactivity-meta__count"><?php echo sprintf(__('cactivity.entry_count'), $count); ?></span>
					</div>

					<ul class="wc-cactivity-list">
						<?php
						foreach ($records as $row)
						{
							$meta = cactivity_row_meta($row);
							$niceTime = cactivity_format_time($CORE, $row['time']);
							$rowClass = $meta['isMinus'] ? 'wc-cactivity-row__icon--minus' : 'wc-cactivity-row__icon--plus';
							$amountClass = $meta['isMinus'] ? 'wc-cactivity-amount--minus' : 'wc-cactivity-amount--plus';
							?>
						<li class="wc-cactivity-row">
							<div class="wc-cactivity-row__icon <?php echo $rowClass; ?>" aria-hidden="true"><?php echo cactivity_h($meta['icon']); ?></div>
							<div class="wc-cactivity-row__main">
								<div class="wc-cactivity-row__top">
									<span class="wc-cactivity-badge wc-cactivity-badge--<?php echo cactivity_h($meta['sourceType']); ?>"><?php echo cactivity_h($meta['sourceLabel']); ?></span>
									<span class="wc-cactivity-amount <?php echo $amountClass; ?>">
										<?php echo cactivity_h($meta['sign'] . number_format($meta['amount'])); ?>
										<span class="wc-cactivity-amount__type"><?php echo cactivity_h($meta['coinType']); ?></span>
									</span>
								</div>
								<p class="wc-cactivity-row__source"><?php echo cactivity_h($meta['source']); ?></p>
							</div>
							<time class="wc-cactivity-row__time" datetime="<?php echo cactivity_h($row['time']); ?>"><?php echo cactivity_h($niceTime); ?></time>
						</li>
							<?php
						}
						?>
					</ul>

					<?php if ($count > $perPage): ?>
					<ul class="wc-cactivity-pagination">
						<?php
						echo cactivity_page_link(1, __('cactivity.pagination_first'), ($p <= 1));
						echo cactivity_page_link($p - 1, __('cactivity.pagination_previous'), ($p <= 1));
						echo '<li id="pages">' . cactivity_h(($offset + 1) . '-' . min($offset + $perPage, $count) . ' / ' . $count) . '</li>';
						echo cactivity_page_link($p + 1, __('cactivity.pagination_next'), ($p >= $totalPages));
						echo cactivity_page_link($totalPages, __('cactivity.pagination_last'), ($p >= $totalPages));
						?>
					</ul>
					<?php endif; ?>

					<?php else: ?>
					<div class="wc-cactivity-empty">
						<div class="wc-cactivity-empty__icon" aria-hidden="true">&#9830;</div>
						<h3 class="wc-cactivity-empty__title"><?php echo __('cactivity.empty_title'); ?></h3>
						<p class="wc-cactivity-empty__desc"><?php echo __('cactivity.empty_desc'); ?></p>
						<a class="wc-cactivity-btn" href="<?php echo $baseUrl; ?>/index.php?page=buycoins"><?php echo __('cactivity.empty_cta'); ?></a>
					</div>
					<?php endif; ?>
				</div>
			</div>

			<aside class="wc-cactivity-aside">
				<div class="wc-cactivity-side-card">
					<h3><?php echo __('cactivity.sidebar_title'); ?></h3>
					<p><?php echo __('cactivity.sidebar_desc'); ?></p>
				</div>
				<div class="wc-cactivity-side-card">
					<h3><?php echo __('cactivity.sidebar_links_title'); ?></h3>
					<ul class="wc-cactivity-links">
						<li><a href="<?php echo $baseUrl; ?>/index.php?page=buycoins"><?php echo __('cactivity.link_buy_coins'); ?></a></li>
						<li><a href="<?php echo $baseUrl; ?>/index.php?page=sactivity"><?php echo __('account.quick.store_activity'); ?></a></li>
						<li><a href="<?php echo $baseUrl; ?>/index.php?page=acactivity"><?php echo __('account.quick.account_activity'); ?></a></li>
					</ul>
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
			<?php require $config['RootPath'] . '/template/partials/account_subnav.php'; ?>
		</ul>
	</div>
</div>

	<div class="container_2 account" align="center">
	 <div class="cont-image">

	  <div class="container_3 account_sub_header">
		 <div class="grad">
			<div class="page-title"><?php echo __('cactivity.heading'); ?></div>
			<a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		 </div>
	  </div>

		<div class="coins-activity">

			<div class="page-desc-holder">
				<?php echo __('cactivity.lead'); ?>
			</div>

			<div class="container_3 account-wide" align="center">

				<ul class="activity-list">

				<?php
				if ($count > 0)
				{
					foreach ($records as $arr)
					{
						$meta = cactivity_row_meta($arr);
						$arr['time'] = cactivity_format_time($CORE, $arr['time']);

						echo '
					<li>
						<p id="r-title2"><i>' . cactivity_h($meta['sourceLabel']) . '</i> ' . cactivity_h($meta['sign']) . '<b>' . cactivity_h($meta['amount'] . ' ' . $meta['coinType']) . '</b></p>
						<p id="r-date2">' . cactivity_h($arr['time']) . '</p>
						<p id="r-info2">' . cactivity_h($meta['source']) . '</p>
					</li>';
					}
				}
				else
				{
					echo '<p class="there-is-nothing">' . cactivity_h(__('cactivity.empty_title')) . '</p>';
				}
				?>

				</ul>

			</div>

			<?php
			if ($count > 0 && $count > $perPage)
			{
				echo '
				<div class="d-cont wide pagination-holder">
					<ul class="pagination" id="store-pagination">
						' . $pages['first'] . '
						' . $pages['previous'] . '
						' . $pages['info'] . '
						' . $pages['next'] . '
						' . $pages['last'] . '
					</ul>
					<div class="clear"></div>
				</div>';
			}
			?>

		</div>

	 </div>
	</div>

</div>
<?php
}

unset($pagies, $pages, $perPage, $where, $count, $p, $records);

$TPL->LoadFooter();
?>
