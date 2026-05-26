<?php
if (!defined('init_config'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

##################################################
## PAYMENT GATEWAYS CONFIG #######################

	// 1 Gold Coin = 1 USD (PayPal / Paymentwall)
	$config['payments']['coin_price_usd'] = 1.00;

	// 1 Gold Coin price in Toman (Iranian gateways — ZarinPal expects Rial = Toman × 10)
	$config['payments']['coin_price_toman'] = 50000;

	$config['payments']['gateways'] = array(
		'paypal' => array(
			'enabled'       => true,
			'label'         => 'PayPal',
			'description'   => 'Pay with PayPal in USD',
			'page'          => 'buy-gcoins',
			'region'        => 'international',
			'currency'      => 'USD',
			'currency_symbol' => '$',
		),
		'paymentwall' => array(
			'enabled'       => true,
			'label'         => 'Paymentwall',
			'description'   => 'Credit card, SMS, bank transfer & more',
			'page'          => 'purchase-gcoins',
			'region'        => 'international',
			'currency'      => 'USD',
			'currency_symbol' => '$',
		),
		'zarinpal' => array(
			'enabled'       => false,
			'label'         => 'ZarinPal',
			'description'   => 'Pay with Iranian bank cards via ZarinPal',
			'page'          => 'buy-zarinpal',
			'region'        => 'iran',
			'currency'      => 'IRT',
			'currency_symbol' => 'T',
		),
		'idpay' => array(
			'enabled'       => false,
			'label'         => 'IDPay',
			'description'   => 'Pay with Iranian bank cards via IDPay',
			'page'          => 'buy-idpay',
			'region'        => 'iran',
			'currency'      => 'IRT',
			'currency_symbol' => 'T',
		),
		'nextpay' => array(
			'enabled'       => false,
			'label'         => 'NextPay',
			'description'   => 'Pay with Iranian bank cards via NextPay',
			'page'          => 'buy-nextpay',
			'region'        => 'iran',
			'currency'      => 'IRT',
			'currency_symbol' => 'T',
		),
	);

##################################################
## PAYPAL ########################################

	$config['payments']['paypal']['notify_url'] = $config['BaseURL'] . '/ipn_paypal.php';
	$config['payments']['paypal']['url'] = 'www.paypal.com'; // use sandbox.paypal.com for testing
	$config['payments']['paypal']['email'] = 'sales@192.168.1.2';
	$config['payments']['paypal']['currecy'] = 'USD';
	$config['payments']['paypal']['currecySymbol'] = '$';

##################################################
## PAYMENTWALL ###################################

	$config['payments']['paymentwall']['project_key'] = '';
	$config['payments']['paymentwall']['secret'] = '';
	$config['payments']['paymentwall']['widget'] = 'p1_2';
	$config['payments']['paymentwall']['api_url'] = 'https://wallapi.com';
	$config['payments']['paymentwall']['pingback_url'] = $config['BaseURL'] . '/ipn_6tm9y3vxegbilkfpm0jf.php';
	$config['payments']['paymentwall']['ips_whitelist'] = array(
		// Paymentwall server IPs — add from your Paymentwall dashboard
	);

##################################################
## ZARINPAL ######################################

	$config['payments']['zarinpal']['merchant_id'] = '';
	$config['payments']['zarinpal']['sandbox'] = true;
	$config['payments']['zarinpal']['callback_url'] = $config['BaseURL'] . '/zarinpal_callback.php';

##################################################
## IDPAY #########################################

	$config['payments']['idpay']['api_key'] = '';
	$config['payments']['idpay']['sandbox'] = true;
	$config['payments']['idpay']['callback_url'] = $config['BaseURL'] . '/idpay_callback.php';

##################################################
## NEXTPAY #######################################

	$config['payments']['nextpay']['api_key'] = '';
	$config['payments']['nextpay']['callback_url'] = $config['BaseURL'] . '/nextpay_callback.php';
