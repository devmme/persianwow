<?php

include_once 'engine/initialize.php';

$CORE->load_CoreModule('payment.gateways');
$CORE->load_CoreModule('payment.orders');

if (!$CURUSER->isOnline())
{
	header('Location: ' . $config['BaseURL'] . '/index.php?page=login');
	exit;
}

$gatewayId = isset($_POST['gateway']) ? preg_replace('/[^a-z0-9_\-]/', '', $_POST['gateway']) : 'zarinpal';
$coins = isset($_POST['coins']) ? (int)$_POST['coins'] : 0;

if (!PaymentGateways::isEnabled($gatewayId) || $coins < 1 || $coins > 1000)
{
	header('Location: ' . $config['BaseURL'] . '/index.php?page=buycoins');
	exit;
}

$amountToman = PaymentGateways::calculateAmount($gatewayId, $coins);
$amountRial = $amountToman * 10;
$accountId = (int)$CURUSER->get('id');

$orderId = PaymentOrders::create($accountId, $gatewayId, $coins, $amountToman, 'IRT');
$callbackUrl = $config['payments'][$gatewayId]['callback_url'];
$description = 'Gold Coins x' . $coins . ' (Order #' . $orderId . ')';

switch ($gatewayId)
{
	case 'zarinpal':
		$merchantId = $config['payments']['zarinpal']['merchant_id'];
		$apiBase = !empty($config['payments']['zarinpal']['sandbox'])
			? 'https://sandbox.zarinpal.com/pg/v4/payment'
			: 'https://api.zarinpal.com/pg/v4/payment';
		$response = PaymentGateways::httpPostJson($apiBase . '/request.json', array(
			'merchant_id' => $merchantId,
			'amount' => $amountRial,
			'callback_url' => $callbackUrl,
			'description' => $description,
			'metadata' => array('order_id' => $orderId),
		));
		if (empty($response['data']['authority']) || (int)$response['data']['code'] !== 100)
		{
			PaymentOrders::markFailed($orderId);
			$NOTIFICATIONS->SetTitle('Payment Error');
			$NOTIFICATIONS->SetHeadline('Could not start ZarinPal payment');
			$NOTIFICATIONS->SetText('Please try again or choose another payment method.');
			$NOTIFICATIONS->Apply();
			$NOTIFICATIONS->Launch();
		}
		PaymentOrders::setAuthority($orderId, $response['data']['authority']);
		$startPayBase = !empty($config['payments']['zarinpal']['sandbox'])
			? 'https://sandbox.zarinpal.com/pg/StartPay/'
			: 'https://www.zarinpal.com/pg/StartPay/';
		header('Location: ' . $startPayBase . $response['data']['authority']);
		exit;

	case 'idpay':
		$apiKey = $config['payments']['idpay']['api_key'];
		$headers = array('X-API-KEY: ' . $apiKey);
		if (!empty($config['payments']['idpay']['sandbox']))
		{
			$headers[] = 'X-SANDBOX: 1';
		}
		$response = PaymentGateways::httpPostJson('https://api.idpay.ir/v1.1/payment', array(
			'order_id' => (string)$orderId,
			'amount' => $amountRial,
			'callback' => $callbackUrl,
			'desc' => $description,
			'name' => $CURUSER->get('username'),
		), $headers);
		if (empty($response['link']) && empty($response['id']))
		{
			PaymentOrders::markFailed($orderId);
			$NOTIFICATIONS->SetTitle('Payment Error');
			$NOTIFICATIONS->SetHeadline('Could not start IDPay payment');
			$NOTIFICATIONS->SetText('Please try again or choose another payment method.');
			$NOTIFICATIONS->Apply();
			$NOTIFICATIONS->Launch();
		}
		if (!empty($response['id']))
		{
			PaymentOrders::setAuthority($orderId, $response['id']);
		}
		header('Location: ' . $response['link']);
		exit;

	case 'nextpay':
		$apiKey = $config['payments']['nextpay']['api_key'];
		$response = PaymentGateways::httpPostJson('https://nextpay.org/nx/gateway/token', array(
			'api_key' => $apiKey,
			'amount' => $amountRial,
			'order_id' => (string)$orderId,
			'callback_uri' => $callbackUrl,
		));
		if (empty($response['trans_id']))
		{
			PaymentOrders::markFailed($orderId);
			$NOTIFICATIONS->SetTitle('Payment Error');
			$NOTIFICATIONS->SetHeadline('Could not start NextPay payment');
			$NOTIFICATIONS->SetText('Please try again or choose another payment method.');
			$NOTIFICATIONS->Apply();
			$NOTIFICATIONS->Launch();
		}
		PaymentOrders::setAuthority($orderId, $response['trans_id']);
		header('Location: https://nextpay.org/nx/gateway/payment/' . $response['trans_id']);
		exit;

	default:
		header('Location: ' . $config['BaseURL'] . '/index.php?page=buycoins');
		exit;
}
