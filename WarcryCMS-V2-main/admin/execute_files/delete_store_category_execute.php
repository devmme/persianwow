<?PHP
if (!defined('init_executes'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();
$CORE->CheckPermissionsExecute(PERMISSION_STORE);

require_once $config['RootPath'] . '/engine/helpers/store_front.php';
warcry_store_ensure_category_schema();

$ERRORS->NewInstance('store_category_delete');
$ERRORS->onSuccess('The category was successfully deleted.', '/index.php?page=store-categories');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id < 1)
{
	$ERRORS->Add('Invalid category id.');
}

$ERRORS->Check('/index.php?page=store-categories');

$clear = $DB->prepare('UPDATE `store_items` SET `category_id` = 0 WHERE `category_id` = :id');
$clear->bindValue(':id', $id, PDO::PARAM_INT);
$clear->execute();

$delete = $DB->prepare('DELETE FROM `store_categories` WHERE `id` = :id LIMIT 1');
$delete->bindValue(':id', $id, PDO::PARAM_INT);
$delete->execute();

if ($delete->rowCount() < 1)
{
	$ERRORS->Add('The category could not be deleted or does not exist.');
}
else
{
	$ERRORS->triggerSuccess();
}

$ERRORS->Check('/index.php?page=store-categories');
exit;
