<?PHP
if (!defined('init_ajax'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

require_once $config['RootPath'] . '/engine/helpers/store_front.php';

$RealmId = $CURUSER->GetRealm();
$perPage = isset($_GET['perPage']) ? max(1, (int)$_GET['perPage']) : 12;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$quality = isset($_GET['quality']) ? $_GET['quality'] : '-1';
$category = isset($_GET['category']) ? $_GET['category'] : '0';

$count = warcry_store_count_items($RealmId, $search, $quality, $category);
$totalPages = $count > 0 ? (int)ceil($count / $perPage) : 0;

if (!headers_sent())
{
	header('Content-Type: text/xml; charset=utf-8');
}

echo '<?xml version="1.0" encoding="UTF-8"?><info><totalPages>', $totalPages, '</totalPages><totalRecords>', $count, '</totalRecords></info>';
exit;
