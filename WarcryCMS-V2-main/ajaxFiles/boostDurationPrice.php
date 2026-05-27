<?PHP
if (!defined('init_ajax'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$DurationId = ((isset($_GET['id'])) ? (int)$_GET['id'] : false);
$BoostId = ((isset($_GET['boost'])) ? (int)$_GET['boost'] : 0);

if (!$DurationId)
{
	echo '{"error": "The duration id is missing."}';
	die;
}

require_once $config['RootPath'] . '/engine/helpers/boosts_pricing.php';

if ($BoostId > 0)
{
	$prices = array(
		CURRENCY_SILVER => warcry_boosts_pricing_get($BoostId, $DurationId, CURRENCY_SILVER),
		CURRENCY_GOLD => warcry_boosts_pricing_get($BoostId, $DurationId, CURRENCY_GOLD),
	);
}
else if (isset($config['BOOSTS']['PRICEING'][$DurationId]))
{
	$prices = $config['BOOSTS']['PRICEING'][$DurationId];
}
else
{
	echo '{"error": "Invalid duration."}';
	die;
}

header('Content-type: text/json');
header('Content-type: application/json');

echo json_encode($prices);
