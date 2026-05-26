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

$gatewayId = 'idpay';
$orderId = isset($_POST['order_id']) ? (int)$_POST['order_id'] : 0;
$trackId = isset($_POST['id']) ? $_POST['id'] : null;
$status = isset($_POST['status']) ? (int)$_POST['status'] : 0;

if ($orderId < 1 || empty($trackId))
{
	paymentNotify('Payment', 'Invalid callback', 'Missing payment reference.', false);
}

$order = PaymentOrders::getById($orderId);

if (!$order || $order['gateway'] !== $gatewayId)
{
	paymentNotify('Payment', 'Order not found', 'We could not find your payment order.', false);
}

if ($status !== 10)
{
	PaymentOrders::markFailed($order['id']);
	paymentNotify('Payment', 'Payment failed', 'Your payment was not completed.', false);
}

if (PaymentOrders::isCompleted($order['id']))
{
	paymentNotify('Payment', 'Already processed', 'This payment was already credited to your account.', true);
}

$apiKey = $config['payments']['idpay']['api_key'];
$headers = array('X-API-KEY: ' . $apiKey);
if (!empty($config['payments']['idpay']['sandbox']))
{
	$headers[] = 'X-SANDBOX: 1';
}

$response = PaymentGateways::httpPostJson('https://api.idpay.ir/v1.1/payment/verify', array(
	'order_id' => (string)$orderId,
	'id' => $trackId,
), $headers);

if (empty($response['status']) || (int)$response['status'] !== 100)
{
	PaymentOrders::markFailed($order['id']);
	paymentNotify('Payment', 'Verification failed', 'Payment could not be verified.', false);
}

$paidAmount = isset($response['amount']) ? (int)$response['amount'] : 0;
$expectedAmount = (int)$order['amount'] * 10;

if ($paidAmount !== $expectedAmount)
{
	PaymentOrders::markFailed($order['id']);
	paymentNotify('Payment', 'Amount mismatch', 'Paid amount does not match the order.', false);
}

$refId = isset($response['track_id']) ? $response['track_id'] : $trackId;

if (PaymentOrders::completeAndCredit($order, $refId))
{
	paymentNotify('Payment Successful', 'Gold Coins added', 'Your account has been credited with ' . (int)$order['coins'] . ' Gold Coins.', true);
}

paymentNotify('Payment', 'Credit failed', 'Payment verified but coins could not be added. Please contact support.', false);
