<?php
if (!defined('init_engine') && !defined('init_pages') && !defined('init_template'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

function warcry_nav_current_page()
{
	global $pageName;

	return isset($pageName) ? (string)$pageName : '';
}

function warcry_nav_topbar_pages($section)
{
	static $map = null;

	if ($map === null)
	{
		$map = array(
			'account' => array(
				'account', 'store', 'store_complete', 'boosts', 'teleporter', 'unstuck', 'itemsets', 'levels',
				'purchase_gold', 'factionchange', 'recustomization', 'lottery', 'avatars', 'pcode', 'support',
				'items_refund', 'changepass', 'changemail', 'changedname', 'acactivity', 'sactivity', 'cactivity',
				'pm', 'pm-send', 'pm-conversation', 'activity',
			),
			'vote' => array('vote'),
			'buycoins' => array('buycoins', 'buy-gcoins', 'purchase-gcoins', 'buy-zarinpal', 'buy-nextpay', 'buy-idpay'),
			'settings' => array('settings'),
		);
	}

	return isset($map[$section]) ? $map[$section] : array();
}

function warcry_nav_topbar_is_active($section, $page = null)
{
	if ($page === null)
	{
		$page = warcry_nav_current_page();
	}

	return in_array($page, warcry_nav_topbar_pages($section), true);
}

function warcry_nav_link_attrs($extraClasses = array(), $isActive = false)
{
	$classes = array();

	foreach ((array)$extraClasses as $class)
	{
		$class = trim((string)$class);
		if ($class !== '')
		{
			$classes[] = $class;
		}
	}

	if ($isActive)
	{
		$classes[] = 'is-active';
	}

	$attrs = '';

	if ($classes)
	{
		$attrs .= ' class="' . htmlspecialchars(implode(' ', array_unique($classes)), ENT_QUOTES, 'UTF-8') . '"';
	}

	if ($isActive)
	{
		$attrs .= ' aria-current="page"';
	}

	return $attrs;
}

function warcry_nav_topbar_link_attrs($section, $extraClasses = array())
{
	return warcry_nav_link_attrs($extraClasses, warcry_nav_topbar_is_active($section));
}
