<?php

include_once 'engine/initialize.php';

$CORE->load_CoreModule('payment.gateways');
$CORE->load_CoreModule('payment.orders');

function paymentNotify($title, $headline, $text, $success = false)
{
	global $NOTIFICATIONS, $config;

	$NOTIFICATIONS->SetTitle($title);
	$NOTIFICATIONS->SetHeadline($headline);
	$NOTIFICATIONS->SetText($text);
	$NOTIFICATIONS->SetTextAlign('center');
	$NOTIFICATIONS->SetAutoContinue(true);
	$NOTIFICATIONS->SetContinueDelay(4);
	$NOTIFICATIONS->Apply();
	$_SESSION['AvailableNotification'] = true;
	$NOTIFICATIONS->AppendUrlToFirst($config['BaseURL'] . '/index.php?page=' . ($success ? 'account' : 'buycoins'));
	header('Location: ' . $config['BaseURL'] . '/index.php?page=notification');
	exit;
}

$gatewayId = 'nextpay';
$transId = isset($_GET['trans_id']) ? $_GET['trans_id'] : null;
$orderId = isset($_GET['order_id']) ? (int)$_GET['order_id'] : 0;

if (empty($transId) || $orderId < 1)
{
	paymentNotify('Payment', 'Invalid callback', 'Missing payment reference.', false);
}

$order = PaymentOrders::getById($orderId);

if (!$order || $order['gateway'] !== $gatewayId || $order['authority'] !== $transId)
{
	paymentNotify('Payment', 'Order not found', 'We could not find your payment order.', false);
}

if (PaymentOrders::isCompleted($order['id']))
{
	paymentNotify('Payment', 'Already processed', 'This payment was already credited to your account.', true);
}

$apiKey = $config['payments']['nextpay']['api_key'];
$response = PaymentGateways::httpPostJson('https://nextpay.org/nx/gateway/verify/' . urlencode($apiKey), array(
	'trans_id' => $transId,
	'amount' => (int)$order['amount'] * 10,
));

if (empty($response['code']) || (int)$response['code'] !== 0)
{
	PaymentOrders::markFailed($order['id']);
	paymentNotify('Payment', 'Verification failed', 'Payment could not be verified.', false);
}

$refId = isset($response['Shaparak_Ref_Id']) ? $response['Shaparak_Ref_Id'] : $transId;

if (PaymentOrders::completeAndCredit($order, $refId))
{
	paymentNotify('Payment Successful', 'Gold Coins added', 'Your account has been credited with ' . (int)$order['coins'] . ' Gold Coins.', true);
}

paymentNotify('Payment', 'Credit failed', 'Payment verified but coins could not be added. Please contact support.', false);
