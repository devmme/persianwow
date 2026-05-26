<?php
if (!defined('init_engine'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

define('PAYMENT_ORDER_PENDING', 0);
define('PAYMENT_ORDER_COMPLETED', 1);
define('PAYMENT_ORDER_FAILED', 2);

class PaymentGateways
{
	public static function getDefinitions()
	{
		global $config;

		if (!isset($config['payments']['gateways']) || !is_array($config['payments']['gateways']))
		{
			return array();
		}

		return $config['payments']['gateways'];
	}

	public static function isEnabled($gatewayId)
	{
		global $config;

		$definitions = self::getDefinitions();

		if (!isset($definitions[$gatewayId]))
		{
			return false;
		}

		if (empty($definitions[$gatewayId]['enabled']))
		{
			return false;
		}

		return self::hasCredentials($gatewayId);
	}

	public static function getEnabled()
	{
		$enabled = array();

		foreach (self::getDefinitions() as $gatewayId => $definition)
		{
			if (self::isEnabled($gatewayId))
			{
				$enabled[$gatewayId] = $definition;
			}
		}

		return $enabled;
	}

	public static function getEnabledByRegion($region = null)
	{
		$enabled = self::getEnabled();

		if ($region === null)
		{
			return $enabled;
		}

		return array_filter($enabled, function ($definition) use ($region)
		{
			return isset($definition['region']) && $definition['region'] === $region;
		});
	}

	public static function getDefinition($gatewayId)
	{
		$definitions = self::getDefinitions();

		return isset($definitions[$gatewayId]) ? $definitions[$gatewayId] : null;
	}

	public static function getCheckoutUrl($gatewayId)
	{
		global $config;

		$definition = self::getDefinition($gatewayId);

		if (!$definition || !self::isEnabled($gatewayId))
		{
			return false;
		}

		return $config['BaseURL'] . '/index.php?page=' . $definition['page'];
	}

	public static function getCoinPrice($gatewayId)
	{
		global $config;

		$definition = self::getDefinition($gatewayId);

		if (!$definition)
		{
			return 0;
		}

		if (isset($definition['region']) && $definition['region'] === 'iran')
		{
			return isset($config['payments']['coin_price_toman'])
				? (int)$config['payments']['coin_price_toman']
				: 0;
		}

		return isset($config['payments']['coin_price_usd'])
			? (float)$config['payments']['coin_price_usd']
			: 1.00;
	}

	public static function calculateAmount($gatewayId, $coins)
	{
		$coins = max(1, min(1000, (int)$coins));
		$price = self::getCoinPrice($gatewayId);
		$definition = self::getDefinition($gatewayId);

		if (isset($definition['region']) && $definition['region'] === 'iran')
		{
			return $coins * $price;
		}

		return round($coins * $price, 2);
	}

	public static function getCurrencySymbol($gatewayId)
	{
		$definition = self::getDefinition($gatewayId);

		return ($definition && isset($definition['currency_symbol']))
			? $definition['currency_symbol']
			: '';
	}

	private static function hasCredentials($gatewayId)
	{
		global $config;

		switch ($gatewayId)
		{
			case 'paypal':
				return !empty($config['payments']['paypal']['email']);

			case 'paymentwall':
				return !empty($config['payments']['paymentwall']['project_key']);

			case 'zarinpal':
				return !empty($config['payments']['zarinpal']['merchant_id']);

			case 'idpay':
				return !empty($config['payments']['idpay']['api_key']);

			case 'nextpay':
				return !empty($config['payments']['nextpay']['api_key']);

			default:
				return false;
		}
	}

	public static function requireEnabledOrRedirect($gatewayId)
	{
		global $config;

		if (!self::isEnabled($gatewayId))
		{
			header('Location: ' . $config['BaseURL'] . '/index.php?page=buycoins');
			exit;
		}
	}

	public static function httpPostJson($url, $payload, $headers = array())
	{
		$ch = curl_init($url);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
		curl_setopt($ch, CURLOPT_HTTPHEADER, array_merge(array('Content-Type: application/json'), $headers));
		curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
		curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);

		$response = curl_exec($ch);
		$error = curl_error($ch);
		curl_close($ch);

		if ($response === false)
		{
			return array('error' => $error);
		}

		$decoded = json_decode($response, true);

		return is_array($decoded) ? $decoded : array('error' => 'Invalid JSON response');
	}
}
