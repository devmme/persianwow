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

$gatewayId = 'zarinpal';
$authority = isset($_GET['Authority']) ? $_GET['Authority'] : (isset($_GET['authority']) ? $_GET['authority'] : null);
$status = isset($_GET['Status']) ? $_GET['Status'] : (isset($_GET['status']) ? $_GET['status'] : null);

if (empty($authority))
{
	paymentNotify('Payment', 'Invalid callback', 'Missing payment reference.', false);
}

$order = PaymentOrders::getByAuthority($authority);

if (!$order || $order['gateway'] !== $gatewayId)
{
	paymentNotify('Payment', 'Order not found', 'We could not find your payment order.', false);
}

if ($status !== 'OK' && $status !== 'ok' && $status !== '10')
{
	PaymentOrders::markFailed($order['id']);
	paymentNotify('Payment', 'Payment cancelled', 'Your payment was not completed.', false);
}

if (PaymentOrders::isCompleted($order['id']))
{
	paymentNotify('Payment', 'Already processed', 'This payment was already credited to your account.', true);
}

$amountRial = (int)$order['amount'] * 10;
$merchantId = $config['payments']['zarinpal']['merchant_id'];
$apiBase = !empty($config['payments']['zarinpal']['sandbox'])
	? 'https://sandbox.zarinpal.com/pg/v4/payment'
	: 'https://api.zarinpal.com/pg/v4/payment';

$response = PaymentGateways::httpPostJson($apiBase . '/verify.json', array(
	'merchant_id' => $merchantId,
	'amount' => $amountRial,
	'authority' => $authority,
));

if (empty($response['data']['code']) || !in_array((int)$response['data']['code'], array(100, 101), true))
{
	PaymentOrders::markFailed($order['id']);
	paymentNotify('Payment', 'Verification failed', 'Payment could not be verified. Contact support if you were charged.', false);
}

$refId = isset($response['data']['ref_id']) ? $response['data']['ref_id'] : null;

if (PaymentOrders::completeAndCredit($order, $refId))
{
	paymentNotify('Payment Successful', 'Gold Coins added', 'Your account has been credited with ' . (int)$order['coins'] . ' Gold Coins.', true);
}

paymentNotify('Payment', 'Credit failed', 'Payment verified but coins could not be added. Please contact support.', false);
