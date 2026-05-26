<?php
if (!defined('init_pages')) { header('HTTP/1.0 404 not found'); exit; }
$CORE->loggedInOrReturn();
$CORE->load_CoreModule('payment.gateways');
$enabledGateways = PaymentGateways::getEnabled();
$internationalGateways = PaymentGateways::getEnabledByRegion('international');
$iranianGateways = PaymentGateways::getEnabledByRegion('iran');
$TPL->SetTitle('Gold Coins');
$TPL->AddCSS('template/style/buy-coins.css');
$TPL->LoadHeader();
include $config['RootPath'] . '/template/partials/buycoins_body.php';
$TPL->LoadFooter();
