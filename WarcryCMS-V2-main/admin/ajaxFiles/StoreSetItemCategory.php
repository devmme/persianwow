<?PHP
if (!defined('init_ajax'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();
$CORE->CheckPermissionsExecute(PERMISSION_STORE);

require_once $config['RootPath'] . '/engine/helpers/store_front.php';
warcry_store_ensure_category_schema();

$itemId = isset($_POST['item_id']) ? (int)$_POST['item_id'] : 0;
$categoryId = isset($_POST['category_id']) ? (int)$_POST['category_id'] : 0;

if ($itemId < 1)
{
	echo 'Invalid item id.';
	exit;
}

if ($categoryId > 0)
{
	$check = $DB->prepare('SELECT `id` FROM `store_categories` WHERE `id` = :id LIMIT 1');
	$check->bindValue(':id', $categoryId, PDO::PARAM_INT);
	$check->execute();
	if ($check->rowCount() < 1)
	{
		echo 'Invalid category.';
		exit;
	}
}

$update = $DB->prepare('UPDATE `store_items` SET `category_id` = :cat WHERE `id` = :id LIMIT 1');
$update->bindValue(':cat', $categoryId, PDO::PARAM_INT);
$update->bindValue(':id', $itemId, PDO::PARAM_INT);
$update->execute();

echo $update->rowCount() > 0 ? 'OK' : 'OK';
exit;
