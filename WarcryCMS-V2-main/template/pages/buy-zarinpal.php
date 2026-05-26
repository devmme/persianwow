<?php
if (!defined('init_pages')) { header('HTTP/1.0 404 not found'); exit; }
$CORE->loggedInOrReturn();
$CORE->load_CoreModule('payment.gateways');
$gatewayId = 'zarinpal';
PaymentGateways::requireEnabledOrRedirect($gatewayId);
$gatewayDefinition = PaymentGateways::getDefinition($gatewayId);
$TPL->SetTitle('Purchase Gold Coins - ZarinPal');
$TPL->AddCSS('template/style/page-buy-gcoins.css');
$TPL->LoadHeader();
echo '<script>window.iranianCoinPriceToman = ', (int)PaymentGateways::getCoinPrice($gatewayId), ';</script>';
include $config['RootPath'] . '/template/partials/buy_iranian_checkout.php';
$TPL->AddFooterJs('template/js/page.buy.iranian.js');
$TPL->LoadFooter();
