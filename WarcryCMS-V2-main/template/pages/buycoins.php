<?php
if (!defined('init_pages')) { header('HTTP/1.0 404 not found'); exit; }
$CORE->loggedInOrReturn();
$CORE->load_CoreModule('payment.gateways');
$enabledGateways = PaymentGateways::getEnabled();
$internationalGateways = PaymentGateways::getEnabledByRegion('international');
$iranianGateways = PaymentGateways::getEnabledByRegion('iran');

$warcryModernBuycoins = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$coinPriceUsd = isset($config['payments']['coin_price_usd']) ? (float)$config['payments']['coin_price_usd'] : 1.0;
$coinPriceToman = isset($config['payments']['coin_price_toman']) ? (int)$config['payments']['coin_price_toman'] : 0;
$currentGold = (int)$CURUSER->get('gold');

$TPL->SetTitle(__('buycoins.title'));

if ($warcryModernBuycoins)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-buycoins.css', false, RESOURCE_LOAD_PRIO_LOW);
}
else
{
	$TPL->AddCSS('template/style/buy-coins.css');
}

$TPL->LoadHeader();
include $config['RootPath'] . '/template/partials/buycoins_body.php';
$TPL->LoadFooter();
