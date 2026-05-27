<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

$warcryModernAcactivity = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];

$TPL->SetTitle(__('acactivity.title'));

if ($warcryModernAcactivity)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-acactivity.css', false, RESOURCE_LOAD_PRIO_LOW);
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

$perPage = $warcryModernAcactivity ? 10 : 6;
$accountId = (int)$CURUSER->get('id');
$username = (string)$CURUSER->get('username');
$displayName = (string)$CURUSER->get('displayName');
$logs = array();

function wc_activity_table_exists($table)
{
	global $DB;
	static $cache = array();

	$allowedTables = array(
		'coin_activity',
		'store_activity',
		'paypal_logs',
		'paymentwall_logs',
		'article_comments',
		'bugtracker',
		'wcf_topics',
		'wcf_forums',
		'wcf_posts',
		'images'
	);

	if (!in_array($table, $allowedTables, true))
	{
		return false;
	}

	if (isset($cache[$table]))
	{
		return $cache[$table];
	}

	try
	{
		$stmt = $DB->prepare('SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = :table LIMIT 1');
		if (!$stmt)
		{
			$cache[$table] = false;
			return false;
		}
		$stmt->bindValue(':table', $table, PDO::PARAM_STR);
		$stmt->execute();
		$cache[$table] = ((int)$stmt->fetchColumn() > 0);
	}
	catch (Exception $e)
	{
		$cache[$table] = false;
	}

	return $cache[$table];
}

function acactivity_h($value)
{
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function acactivity_add(&$logs, $type, $title, $details, $time, $status = '')
{
	if (empty($time) || $time == '0000-00-00 00:00:00')
	{
		$time = date('Y-m-d H:i:s');
	}

	$logs[] = array(
		'type' => $type,
		'title' => $title,
		'details' => $details,
		'time' => $time,
		'status' => $status,
		'stamp' => strtotime($time) ? strtotime($time) : time()
	);
}

function acactivity_type_meta($type)
{
	$map = array(
		'account' => array('badge' => 'account', 'icon' => 'A', 'label' => __('acactivity.type.account')),
		'coins' => array('badge' => 'coins', 'icon' => 'C', 'label' => __('acactivity.type.coins')),
		'shop' => array('badge' => 'shop', 'icon' => 'S', 'label' => __('acactivity.type.shop')),
		'payment' => array('badge' => 'payment', 'icon' => '$', 'label' => __('acactivity.type.payment')),
		'comment' => array('badge' => 'comment', 'icon' => 'T', 'label' => __('acactivity.type.comment')),
		'bugtracker' => array('badge' => 'bugtracker', 'icon' => '!', 'label' => __('acactivity.type.bugtracker')),
		'forum' => array('badge' => 'forum', 'icon' => 'F', 'label' => __('acactivity.type.forum')),
		'media' => array('badge' => 'media', 'icon' => 'M', 'label' => __('acactivity.type.media')),
	);

	if (isset($map[$type]))
	{
		return $map[$type];
	}

	return array('badge' => 'neutral', 'icon' => '•', 'label' => $type);
}

function acactivity_status_meta($status)
{
	$key = strtolower((string)$status);
	$labels = array(
		'info' => __('acactivity.status.info'),
		'ok' => __('acactivity.status.ok'),
		'pending' => __('acactivity.status.pending'),
		'completed' => __('acactivity.status.completed'),
		'deleted' => __('acactivity.status.deleted'),
		'approved' => __('acactivity.status.approved'),
	);

	$label = isset($labels[$key]) ? $labels[$key] : $status;
	$class = in_array($key, array('ok', 'completed', 'approved', 'pending', 'deleted'), true) ? $key : 'info';

	return array(
		'label' => $label,
		'class' => $class,
	);
}

function acactivity_format_time($CORE, $timeRaw)
{
	$time = $CORE->getTime(true, $timeRaw);
	$formatted = $time->format('d F Y, H:i:s');
	unset($time);
	return $formatted;
}

function acactivity_page_link($pageNum, $label, $disabled = false)
{
	global $config;

	if ($disabled)
	{
		return '<li><span>' . acactivity_h($label) . '</span></li>';
	}

	return '<li><a href="' . $config['BaseURL'] . '/index.php?page=acactivity&p=' . (int)$pageNum . '">' . acactivity_h($label) . '</a></li>';
}

if ($CURUSER->get('joindate'))
{
	acactivity_add(
		$logs,
		'account',
		__('acactivity.log.account_created'),
		__('acactivity.log.account_created_desc'),
		$CURUSER->get('joindate'),
		'info'
	);
}

if (wc_activity_table_exists('coin_activity'))
{
	try
	{
		$stmt = $DB->prepare('SELECT * FROM `coin_activity` WHERE `account` = :account ORDER BY `id` DESC LIMIT 300;');
		$stmt->bindValue(':account', $accountId, PDO::PARAM_INT);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$coinType = __('cactivity.coin_unknown');
			if ((int)$row['coinsType'] === 1)
			{
				$coinType = __('cactivity.coin_silver');
			}
			if ((int)$row['coinsType'] === 2)
			{
				$coinType = __('cactivity.coin_gold');
			}

			$action = __('acactivity.log.coins_activity');
			if ((int)$row['sourceType'] === 1)
			{
				$action = __('acactivity.log.purchased_coins');
			}
			if ((int)$row['sourceType'] === 2)
			{
				$action = __('acactivity.log.reward_received');
			}
			if ((int)$row['sourceType'] === 3)
			{
				$action = __('acactivity.log.coins_deducted');
			}

			$sign = ((int)$row['exchangeType'] === 2 ? '-' : '+');
			$details = strtr(__('acactivity.log.coins_detail'), array(
				':sign' => $sign,
				':amount' => number_format((int)$row['amount']),
				':coinType' => $coinType,
				':source' => (string)$row['source'],
			));

			acactivity_add($logs, 'coins', $action, $details, $row['time'], 'ok');
		}
	}
	catch (Exception $e) {}
}

if (wc_activity_table_exists('store_activity'))
{
	try
	{
		$stmt = $DB->prepare('SELECT sa.*, si.name AS item_name FROM `store_activity` sa LEFT JOIN `store_items` si ON si.id = sa.itemId WHERE sa.`account` = :account ORDER BY sa.`id` DESC LIMIT 300;');
		$stmt->bindValue(':account', $accountId, PDO::PARAM_INT);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$itemName = (!empty($row['item_name']) ? $row['item_name'] : __('acactivity.log.unknown_item'));
			$details = strtr(__('acactivity.log.store_detail'), array(
				':item' => $itemName,
				':money' => (string)$row['money'],
			));

			acactivity_add($logs, 'shop', __('acactivity.log.store_purchase'), $details, $row['time'], 'ok');
		}
	}
	catch (Exception $e) {}
}

if (wc_activity_table_exists('paypal_logs'))
{
	try
	{
		$stmt = $DB->prepare('SELECT * FROM `paypal_logs` WHERE `account` = :accountId OR `account` = :username OR `account` = :displayName ORDER BY `id` DESC LIMIT 200;');
		$stmt->bindValue(':accountId', (string)$accountId, PDO::PARAM_STR);
		$stmt->bindValue(':username', $username, PDO::PARAM_STR);
		$stmt->bindValue(':displayName', $displayName, PDO::PARAM_STR);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$title = strtr(__('acactivity.log.paypal_payment'), array(
				':status' => (string)$row['paypal_status'],
			));
			$details = strtr(__('acactivity.log.paypal_detail'), array(
				':amount' => (string)$row['amount'],
				':txn' => (string)$row['txn_id'],
			));

			acactivity_add($logs, 'payment', $title, $details, $row['time'], $row['paypal_status']);
		}
	}
	catch (Exception $e) {}
}

if (wc_activity_table_exists('paymentwall_logs'))
{
	try
	{
		$stmt = $DB->prepare('SELECT * FROM `paymentwall_logs` WHERE `account` = :account ORDER BY `id` DESC LIMIT 200;');
		$stmt->bindValue(':account', $accountId, PDO::PARAM_INT);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$details = strtr(__('acactivity.log.paymentwall_detail'), array(
				':amount' => (string)$row['TransactionAmount'],
				':ref' => (string)$row['TransactionRefId'],
				':text' => (string)$row['text'],
			));

			acactivity_add($logs, 'payment', __('acactivity.log.paymentwall'), $details, date('Y-m-d H:i:s'), 'info');
		}
	}
	catch (Exception $e) {}
}

if (wc_activity_table_exists('article_comments'))
{
	try
	{
		$stmt = $DB->prepare('SELECT ac.*, a.title AS article_title FROM `article_comments` ac LEFT JOIN `articles` a ON a.id = ac.article WHERE ac.`author` = :account ORDER BY ac.`id` DESC LIMIT 200;');
		$stmt->bindValue(':account', $accountId, PDO::PARAM_INT);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$article = (!empty($row['article_title']) ? $row['article_title'] : __('acactivity.log.unknown_article'));
			$details = strtr(__('acactivity.log.article_detail'), array(
				':title' => $article,
			));

			acactivity_add($logs, 'comment', __('acactivity.log.article_comment'), $details, $row['added'], 'info');
		}
	}
	catch (Exception $e) {}
}

if (wc_activity_table_exists('bugtracker'))
{
	try
	{
		$stmt = $DB->prepare('SELECT * FROM `bugtracker` WHERE `account` = :account ORDER BY `id` DESC LIMIT 200;');
		$stmt->bindValue(':account', $accountId, PDO::PARAM_INT);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$status = ((int)$row['status'] === 1 ? 'completed' : 'pending');
			acactivity_add($logs, 'bugtracker', __('acactivity.log.bug_report'), (string)$row['title'], $row['added'], $status);
		}
	}
	catch (Exception $e) {}
}

if (wc_activity_table_exists('wcf_topics'))
{
	try
	{
		$stmt = $DB->prepare('SELECT wt.*, wf.name AS forum_name FROM `wcf_topics` wt LEFT JOIN `wcf_forums` wf ON wf.id = wt.forum WHERE wt.`author` = :account ORDER BY wt.`id` DESC LIMIT 200;');
		$stmt->bindValue(':account', $accountId, PDO::PARAM_INT);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$forumName = (!empty($row['forum_name']) ? $row['forum_name'] : __('acactivity.log.unknown_forum'));
			$details = strtr(__('acactivity.log.forum_topic_detail'), array(
				':topic' => (string)$row['name'],
				':forum' => $forumName,
			));

			acactivity_add($logs, 'forum', __('acactivity.log.forum_topic'), $details, $row['added'], 'info');
		}
	}
	catch (Exception $e) {}
}

if (wc_activity_table_exists('wcf_posts'))
{
	try
	{
		$stmt = $DB->prepare('SELECT wp.*, wt.name AS topic_name FROM `wcf_posts` wp LEFT JOIN `wcf_topics` wt ON wt.id = wp.topic WHERE wp.`author` = :account ORDER BY wp.`id` DESC LIMIT 200;');
		$stmt->bindValue(':account', $accountId, PDO::PARAM_INT);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$deleted = ((int)$row['deleted_by'] > 0 ? 'deleted' : 'info');
			$topic = (!empty($row['topic_name']) ? $row['topic_name'] : (string)$row['title']);
			acactivity_add($logs, 'forum', __('acactivity.log.forum_reply'), $topic, $row['added'], $deleted);
		}
	}
	catch (Exception $e) {}
}

if (wc_activity_table_exists('images'))
{
	try
	{
		$stmt = $DB->prepare('SELECT * FROM `images` WHERE `account` = :account ORDER BY `id` DESC LIMIT 200;');
		$stmt->bindValue(':account', $accountId, PDO::PARAM_INT);
		$stmt->execute();

		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$status = ((int)$row['status'] === 1 ? 'approved' : 'pending');
			acactivity_add($logs, 'media', __('acactivity.log.media_upload'), (string)$row['name'], $row['added'], $status);
		}
	}
	catch (Exception $e) {}
}

usort($logs, function ($a, $b) {
	if ($a['stamp'] == $b['stamp'])
	{
		return 0;
	}
	return ($a['stamp'] < $b['stamp']) ? 1 : -1;
});

$count = count($logs);
$totalPages = ($count > 0 ? (int)ceil($count / $perPage) : 1);
if ($p > $totalPages)
{
	$p = $totalPages;
}
$offset = ($p - 1) * $perPage;
$pageLogs = array_slice($logs, $offset, $perPage);

if ($warcryModernAcactivity)
{
?>
<div class="content_holder">
	<div class="wc-page-acactivity">

		<div class="wc-acactivity-intro">
			<h1 class="wc-acactivity-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-acactivity-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<div class="wc-acactivity-layout">
			<div class="wc-acactivity-main">
				<div class="wc-acactivity-card">
					<header class="wc-acactivity-card__head">
						<h2><?php echo __('acactivity.heading'); ?></h2>
						<p><?php echo __('acactivity.lead'); ?></p>
						<p><?php echo __('acactivity.lead_sub'); ?></p>
					</header>

					<?php if ($count > 0): ?>
					<div class="wc-acactivity-meta">
						<span class="wc-acactivity-meta__count"><?php echo sprintf(__('acactivity.entry_count'), $count); ?></span>
					</div>

					<ul class="wc-acactivity-list">
						<?php
						foreach ($pageLogs as $log)
						{
							$typeMeta = acactivity_type_meta($log['type']);
							$statusMeta = acactivity_status_meta($log['status']);
							$niceTime = acactivity_format_time($CORE, $log['time']);
							?>
						<li class="wc-acactivity-row">
							<div class="wc-acactivity-row__icon wc-acactivity-row__icon--<?php echo acactivity_h($typeMeta['badge']); ?>" aria-hidden="true"><?php echo acactivity_h($typeMeta['icon']); ?></div>
							<div class="wc-acactivity-row__main">
								<div class="wc-acactivity-row__top">
									<span class="wc-acactivity-badge wc-acactivity-badge--<?php echo acactivity_h($typeMeta['badge']); ?>"><?php echo acactivity_h($typeMeta['label']); ?></span>
									<h3 class="wc-acactivity-row__title"><?php echo acactivity_h($log['title']); ?></h3>
									<?php if (!empty($log['status'])): ?>
									<span class="wc-acactivity-status wc-acactivity-status--<?php echo acactivity_h($statusMeta['class']); ?>"><?php echo acactivity_h($statusMeta['label']); ?></span>
									<?php endif; ?>
								</div>
								<p class="wc-acactivity-row__details"><?php echo acactivity_h($log['details']); ?></p>
							</div>
							<time class="wc-acactivity-row__time" datetime="<?php echo acactivity_h($log['time']); ?>"><?php echo acactivity_h($niceTime); ?></time>
						</li>
							<?php
						}
						?>
					</ul>

					<?php if ($count > $perPage): ?>
					<ul class="wc-acactivity-pagination">
						<?php
						echo acactivity_page_link(1, __('acactivity.pagination_first'), ($p <= 1));
						echo acactivity_page_link($p - 1, __('acactivity.pagination_previous'), ($p <= 1));
						echo '<li id="pages">' . acactivity_h(($offset + 1) . '-' . min($offset + $perPage, $count) . ' / ' . $count) . '</li>';
						echo acactivity_page_link($p + 1, __('acactivity.pagination_next'), ($p >= $totalPages));
						echo acactivity_page_link($totalPages, __('acactivity.pagination_last'), ($p >= $totalPages));
						?>
					</ul>
					<?php endif; ?>

					<?php else: ?>
					<div class="wc-acactivity-empty">
						<div class="wc-acactivity-empty__icon" aria-hidden="true">&#9776;</div>
						<h3 class="wc-acactivity-empty__title"><?php echo __('acactivity.empty_title'); ?></h3>
						<p class="wc-acactivity-empty__desc"><?php echo __('acactivity.empty_desc'); ?></p>
						<a class="wc-acactivity-btn" href="<?php echo $accountUrl; ?>"><?php echo __('acactivity.empty_cta'); ?></a>
					</div>
					<?php endif; ?>
				</div>
			</div>

			<aside class="wc-acactivity-aside">
				<div class="wc-acactivity-side-card">
					<h3><?php echo __('acactivity.sidebar_title'); ?></h3>
					<p><?php echo __('acactivity.sidebar_desc'); ?></p>
				</div>
				<div class="wc-acactivity-side-card">
					<h3><?php echo __('acactivity.sidebar_types_title'); ?></h3>
					<ul class="wc-acactivity-types">
						<li><span class="wc-acactivity-types__dot wc-acactivity-types__dot--account"></span><?php echo __('acactivity.type.account'); ?></li>
						<li><span class="wc-acactivity-types__dot wc-acactivity-types__dot--coins"></span><?php echo __('acactivity.type.coins'); ?></li>
						<li><span class="wc-acactivity-types__dot wc-acactivity-types__dot--shop"></span><?php echo __('acactivity.type.shop'); ?></li>
						<li><span class="wc-acactivity-types__dot wc-acactivity-types__dot--payment"></span><?php echo __('acactivity.type.payment'); ?></li>
						<li><span class="wc-acactivity-types__dot wc-acactivity-types__dot--forum"></span><?php echo __('acactivity.type.forum'); ?></li>
					</ul>
				</div>
				<div class="wc-acactivity-side-card">
					<h3><?php echo __('acactivity.sidebar_links_title'); ?></h3>
					<ul class="wc-acactivity-links">
						<li><a href="<?php echo $baseUrl; ?>/index.php?page=cactivity"><?php echo __('account.quick.coins_activity'); ?></a></li>
						<li><a href="<?php echo $baseUrl; ?>/index.php?page=sactivity"><?php echo __('account.quick.store_activity'); ?></a></li>
						<li><a href="<?php echo $baseUrl; ?>/index.php?page=buycoins"><?php echo __('account.menu.buy_coins'); ?></a></li>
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
			<div class="page-title"><?php echo __('acactivity.heading'); ?></div>
			<a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		 </div>
	  </div>

		<div class="account-activity">

			<div class="page-desc-holder">
				<?php echo __('acactivity.lead'); ?><br/>
				<?php echo __('acactivity.lead_sub'); ?>
			</div>

			<div class="container_3 account-wide" align="center">
				<ul class="activity-list">

				<?php
				if ($count > 0)
				{
					foreach ($pageLogs as $log)
					{
						$typeMeta = acactivity_type_meta($log['type']);
						$niceTime = acactivity_format_time($CORE, $log['time']);
						echo '
					<li>
						<p id="r-title"><i>' . acactivity_h($typeMeta['label']) . '</i> <b>' . acactivity_h($log['title']) . '</b></p>
						<p id="r-info">' . acactivity_h($log['details']) . (!empty($log['status']) ? ' <span style="opacity:.65;">[' . acactivity_h(acactivity_status_meta($log['status'])['label']) . ']</span>' : '') . '</p>
						<p id="ar-date">' . acactivity_h($niceTime) . '</p>
					</li>';
					}
				}
				else
				{
					echo '<p class="there-is-nothing">' . acactivity_h(__('acactivity.empty_title')) . '</p>';
				}
				?>

				</ul>
			</div>

			<?php if ($count > $perPage): ?>
			<div class="d-cont wide pagination-holder">
				<ul class="pagination" id="store-pagination">
					<?php
					echo acactivity_page_link(1, __('acactivity.pagination_first'), ($p <= 1));
					echo acactivity_page_link($p - 1, __('acactivity.pagination_previous'), ($p <= 1));
					echo '<li id="pages"><p>|&nbsp;&nbsp;</p>' . acactivity_h(($offset + 1) . '-' . min($offset + $perPage, $count) . ' of ' . $count) . '<p>&nbsp;&nbsp;|</p></li>';
					echo acactivity_page_link($p + 1, __('acactivity.pagination_next'), ($p >= $totalPages));
					echo acactivity_page_link($totalPages, __('acactivity.pagination_last'), ($p >= $totalPages));
					?>
				</ul>
				<div class="clear"></div>
			</div>
			<?php endif; ?>

		</div>
	 </div>
	</div>
</div>
<?php
}

unset($logs, $pageLogs, $count, $p, $perPage, $offset, $totalPages, $accountId, $username, $displayName);

$TPL->LoadFooter();
?>
