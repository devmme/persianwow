<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

$warcryModernSactivity = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];

$TPL->SetTitle(__('sactivity.title'));

if ($warcryModernSactivity)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-sactivity.css', false, RESOURCE_LOAD_PRIO_LOW);
}
else
{
	$TPL->AddCSS('template/style/page-activity-all.css');
}

if (!$warcryModernSactivity)
{
	$TPL->AddHeaderJs($config['WoWDB_JS'], true);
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

$perPage = $warcryModernSactivity ? 10 : 8;
$where = '';
$accountId = (int)$CURUSER->get('id');

$res = $DB->prepare('SELECT COUNT(*) FROM `store_activity` WHERE `account` = :acc ' . $where . ';');
$res->bindValue(':acc', $accountId, PDO::PARAM_INT);
$res->execute();

$count_row = $res->fetch(PDO::FETCH_NUM);
$count = (int)$count_row[0];

unset($count_row, $res);

$records = array();

if ($count > 0)
{
	$pages = $pagies->calculate_pages($count, $perPage, $p);

	$res = $DB->prepare(
		'SELECT sa.*, si.entry, si.name AS item_name, si.Quality, si.icon
		FROM `store_activity` sa
		LEFT JOIN `store_items` si ON si.id = sa.itemId
		WHERE sa.`account` = :acc
		ORDER BY sa.`id` DESC
		LIMIT ' . $pages['limit'] . ';'
	);
	$res->bindValue(':acc', $accountId, PDO::PARAM_INT);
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

function sactivity_h($value)
{
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function sactivity_format_time($CORE, $timeRaw)
{
	$time = $CORE->getTime(true, $timeRaw);

	return $time->format('d F Y, H:i');
}

function sactivity_page_link($pageNum, $label, $disabled = false)
{
	global $config;

	if ($disabled)
	{
		return '<li><span>' . sactivity_h($label) . '</span></li>';
	}

	return '<li><a href="' . $config['BaseURL'] . '/index.php?page=sactivity&p=' . (int)$pageNum . '">' . sactivity_h($label) . '</a></li>';
}

function sactivity_row_meta($row, $CORE)
{
	$itemName = !empty($row['item_name']) ? (string)$row['item_name'] : __('sactivity.item_unknown');
	$qualityId = isset($row['Quality']) ? (int)$row['Quality'] : 0;
	$qualityClass = 'q' . max(0, min(7, $qualityId));
	$qualitySlug = strtolower($CORE->getItemQualityString($qualityId));
	$entry = isset($row['entry']) ? (int)$row['entry'] : 0;
	$icon = !empty($row['icon']) ? strtolower((string)$row['icon']) : '';
	$money = trim((string)$row['money']);
	$coinType = 'neutral';

	if (stripos($money, 'gold') !== false)
	{
		$coinType = 'gold';
	}
	elseif (stripos($money, 'silver') !== false)
	{
		$coinType = 'silver';
	}

	$actionLabel = !empty($row['text']) ? (string)$row['text'] : (string)$row['source'];

	return array(
		'itemName' => $itemName,
		'qualityClass' => $qualityClass,
		'qualitySlug' => $qualitySlug,
		'entry' => $entry,
		'icon' => $icon,
		'money' => $money,
		'coinType' => $coinType,
		'actionLabel' => $actionLabel,
	);
}

if ($warcryModernSactivity)
{
	$totalPages = ($count > 0 ? (int)ceil($count / $perPage) : 1);
	$p = isset($pages['current']) ? (int)$pages['current'] : $p;
	if ($p > $totalPages)
	{
		$p = $totalPages;
	}
	$offset = ($p - 1) * $perPage;
	$storeUrl = $baseUrl . '/index.php?page=store';
?>
<div class="content_holder">
	<div class="wc-page-sactivity">

		<div class="wc-sactivity-intro">
			<h1 class="wc-sactivity-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-sactivity-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<div class="wc-sactivity-layout">
			<div class="wc-sactivity-main">
				<div class="wc-sactivity-card">
					<header class="wc-sactivity-card__head">
						<h2><?php echo __('sactivity.heading'); ?></h2>
						<p><?php echo __('sactivity.lead'); ?></p>
					</header>

					<?php if ($count > 0): ?>
					<div class="wc-sactivity-meta">
						<span class="wc-sactivity-meta__count"><?php echo sprintf(__('sactivity.entry_count'), $count); ?></span>
					</div>

					<ul class="wc-sactivity-list">
						<?php
						foreach ($records as $row)
						{
							$meta = sactivity_row_meta($row, $CORE);
							$niceTime = sactivity_format_time($CORE, $row['time']);
							$iconStyle = ($meta['icon'] !== '' ? 'background-image:url(https://wow.zamimg.com/images/wow/icons/large/' . sactivity_h($meta['icon']) . '.jpg);' : '');
							$itemHref = ($meta['entry'] > 0 ? $config['WoWDB_URL'] . '/?item=' . $meta['entry'] : '#');
							?>
						<li class="wc-sactivity-row">
							<div class="wc-sactivity-row__icon <?php echo sactivity_h($meta['qualityClass']); ?>"<?php echo ($iconStyle !== '' ? ' style="' . $iconStyle . '"' : ''); ?> aria-hidden="true"></div>
							<div class="wc-sactivity-row__main">
								<div class="wc-sactivity-row__top">
									<span class="wc-sactivity-badge"><?php echo sactivity_h($meta['actionLabel']); ?></span>
									<?php if ($meta['money'] !== ''): ?>
									<span class="wc-sactivity-cost wc-sactivity-cost--<?php echo sactivity_h($meta['coinType']); ?>">
										<span class="wc-sactivity-cost__label"><?php echo __('sactivity.cost_label'); ?></span>
										<?php echo sactivity_h($meta['money']); ?>
									</span>
									<?php endif; ?>
								</div>
								<p class="wc-sactivity-row__item">
									<?php if ($meta['entry'] > 0): ?>
									<a href="<?php echo sactivity_h($itemHref); ?>" target="_blank" rel="noopener" class="<?php echo sactivity_h($meta['qualityClass']); ?>"><?php echo sactivity_h($meta['itemName']); ?></a>
									<?php else: ?>
									<span class="<?php echo sactivity_h($meta['qualityClass']); ?>"><?php echo sactivity_h($meta['itemName']); ?></span>
									<?php endif; ?>
								</p>
							</div>
							<time class="wc-sactivity-row__time" datetime="<?php echo sactivity_h($row['time']); ?>"><?php echo sactivity_h($niceTime); ?></time>
						</li>
							<?php
						}
						?>
					</ul>

					<?php if ($count > $perPage): ?>
					<ul class="wc-sactivity-pagination">
						<?php
						echo sactivity_page_link(1, __('cactivity.pagination_first'), ($p <= 1));
						echo sactivity_page_link($p - 1, __('cactivity.pagination_previous'), ($p <= 1));
						echo '<li id="pages">' . sactivity_h(($offset + 1) . '-' . min($offset + $perPage, $count) . ' / ' . $count) . '</li>';
						echo sactivity_page_link($p + 1, __('cactivity.pagination_next'), ($p >= $totalPages));
						echo sactivity_page_link($totalPages, __('cactivity.pagination_last'), ($p >= $totalPages));
						?>
					</ul>
					<?php endif; ?>

					<?php else: ?>
					<div class="wc-sactivity-empty">
						<div class="wc-sactivity-empty__icon" aria-hidden="true">&#9733;</div>
						<h3 class="wc-sactivity-empty__title"><?php echo __('sactivity.empty_title'); ?></h3>
						<p class="wc-sactivity-empty__desc"><?php echo __('sactivity.empty_desc'); ?></p>
						<a class="wc-sactivity-btn" href="<?php echo $storeUrl; ?>"><?php echo __('sactivity.empty_cta'); ?></a>
					</div>
					<?php endif; ?>
				</div>
			</div>

			<aside class="wc-sactivity-aside">
				<div class="wc-sactivity-side-card">
					<h3><?php echo __('sactivity.sidebar_title'); ?></h3>
					<p><?php echo __('sactivity.sidebar_desc'); ?></p>
				</div>
				<div class="wc-sactivity-side-card">
					<h3><?php echo __('sactivity.sidebar_links_title'); ?></h3>
					<ul class="wc-sactivity-links">
						<li><a href="<?php echo $storeUrl; ?>"><?php echo __('sactivity.link_store'); ?></a></li>
						<li><a href="<?php echo $baseUrl; ?>/index.php?page=cactivity"><?php echo __('account.quick.coins_activity'); ?></a></li>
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
			<div class="page-title"><?php echo __('sactivity.heading'); ?></div>
			<a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		 </div>
	  </div>

		<div class="store-activity">

			<div class="page-desc-holder">
				<?php echo __('sactivity.lead'); ?>
			</div>

			<div class="container_3 account-wide" align="center">

				<ul class="activity-list">

				<?php
				if ($count > 0)
				{
					foreach ($records as $arr)
					{
						$meta = sactivity_row_meta($arr, $CORE);
						$arr['time'] = sactivity_format_time($CORE, $arr['time']);

						echo '
					<li>
						<p id="r-item"><span class="' . sactivity_h($meta['qualitySlug']) . '" title="' . sactivity_h(__('sactivity.heading')) . '">[' . sactivity_h($meta['itemName']) . ']</span></p>
						<p id="r-date">' . sactivity_h($arr['time']) . '</p>
						<p id="r-info">' . sactivity_h($meta['money']) . '</p>
					</li>';
					}
				}
				else
				{
					echo '<p class="there-is-nothing">' . sactivity_h(__('sactivity.empty_title')) . '</p>';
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
