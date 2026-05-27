<?PHP
if (!defined('init_ajax'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

require_once $config['RootPath'] . '/engine/helpers/store_front.php';

$RealmId = $CURUSER->GetRealm();
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = isset($_GET['perPage']) ? max(1, (int)$_GET['perPage']) : 12;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$quality = isset($_GET['quality']) ? $_GET['quality'] : '-1';
$category = isset($_GET['category']) ? $_GET['category'] : '0';
$offset = ($page - 1) * $perPage;
$modern = !isset($_GET['legacy']) || $_GET['legacy'] !== '1';

$rows = warcry_store_fetch_items($RealmId, $search, $quality, $offset, $perPage, $category);

if (!headers_sent())
{
	header('Content-Type: text/xml; charset=UTF-8');
}

echo '<?xml version="1.0" encoding="UTF-8"?><itemlist count="', count($rows), '">';

$i = 1;
foreach ($rows as $arr)
{
	$html = warcry_store_item_li_html($arr, $i, $modern);
	echo '<item id="', (int)$arr['id'], '"><entry>', (int)$arr['entry'], '</entry><realm>', htmlspecialchars($arr['realm'], ENT_XML1), '</realm><gold>', (int)$arr['gold'], '</gold><silver>', (int)$arr['silver'], '</silver><icon>', htmlspecialchars(warcry_get_store_item_icon($arr), ENT_XML1), '</icon><name><![CDATA[', $arr['name'], ']]></name><quality>', (int)$arr['Quality'], '</quality><order>', $i, '</order><html><![CDATA[', $html, ']]></html></item>';
	$i++;
}

echo '</itemlist>';
exit;
