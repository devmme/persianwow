<?php
if (!defined('init_engine') && !defined('init_pages') && !defined('init_executes') && !defined('init_ajax'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

function warcry_boosts_pricing_durations()
{
	return array(
		BOOST_DURATION_10 => 10,
		BOOST_DURATION_15 => 15,
		BOOST_DURATION_30 => 30,
	);
}

function warcry_boosts_pricing_setting_key($boostId, $durationId, $currency)
{
	$boostId = (int)$boostId;
	$durationId = (int)$durationId;
	$currency = ((int)$currency === CURRENCY_GOLD) ? 'gold' : 'silver';

	return 'boost_price_' . $boostId . '_d' . $durationId . '_' . $currency;
}

function warcry_boosts_pricing_default($boostId, $durationId, $currency)
{
	global $config;

	$durationId = (int)$durationId;
	$currency = (int)$currency;

	if (isset($config['BOOSTS']['PRICEING'][$durationId][$currency]))
	{
		return max(0, (int)$config['BOOSTS']['PRICEING'][$durationId][$currency]);
	}

	return 0;
}

function warcry_boosts_pricing_get($boostId, $durationId, $currency)
{
	global $DB;

	$key = warcry_boosts_pricing_setting_key($boostId, $durationId, $currency);
	$default = warcry_boosts_pricing_default($boostId, $durationId, $currency);

	if (!isset($DB) || !$DB)
	{
		return $default;
	}

	require_once dirname(__FILE__) . '/account_modules.php';
	warcry_account_modules_ensure_table();

	$s = $DB->prepare('SELECT `value` FROM `site_settings` WHERE `name` = :name LIMIT 1');
	$s->execute(array(':name' => $key));
	$row = $s->fetch();

	if (!$row || $row['value'] === '')
	{
		return $default;
	}

	return max(0, (int)$row['value']);
}

function warcry_boosts_pricing_set($boostId, $durationId, $currency, $value)
{
	global $DB;

	require_once dirname(__FILE__) . '/account_modules.php';
	warcry_account_modules_ensure_table();

	$key = warcry_boosts_pricing_setting_key($boostId, $durationId, $currency);
	$s = $DB->prepare('REPLACE INTO `site_settings` (`name`, `value`) VALUES (:name, :value)');
	$s->execute(array(
		':name' => $key,
		':value' => (string)max(0, (int)$value),
	));
}

function warcry_boosts_pricing_for_boost($boostId)
{
	$out = array();

	foreach (warcry_boosts_pricing_durations() as $durationId => $days)
	{
		$out[$durationId] = array(
			CURRENCY_SILVER => warcry_boosts_pricing_get($boostId, $durationId, CURRENCY_SILVER),
			CURRENCY_GOLD => warcry_boosts_pricing_get($boostId, $durationId, CURRENCY_GOLD),
		);
	}

	return $out;
}

function warcry_boosts_pricing_all()
{
	$Boosts = new BoostsData();
	$out = array();

	foreach (array_keys($Boosts->data) as $boostId)
	{
		$out[(int)$boostId] = warcry_boosts_pricing_for_boost($boostId);
	}

	unset($Boosts);

	return $out;
}

function warcry_boosts_pricing_amount($boostId, $durationId, $currency)
{
	return warcry_boosts_pricing_get($boostId, $durationId, $currency);
}

?>
