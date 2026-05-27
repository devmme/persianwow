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

$ERRORS->NewInstance('store_category_add');
$ERRORS->onSuccess('The category was successfully added.', '/index.php?page=store-categories');

$name = isset($_POST['name']) ? trim((string)$_POST['name']) : '';
$sortOrder = isset($_POST['sort_order']) ? (int)$_POST['sort_order'] : 0;

if ($name === '')
{
	$ERRORS->Add('Please enter a category name.');
}

if (strlen($name) > 120)
{
	$ERRORS->Add('Category name is too long (max 120 characters).');
}

$ERRORS->Check('/index.php?page=store-categories');

$insert = $DB->prepare('INSERT INTO `store_categories` (`name`, `sort_order`) VALUES (:name, :sort)');
$ok = $insert->execute(array(
	':name' => $name,
	':sort' => $sortOrder,
));

if (!$ok || $insert->rowCount() < 1)
{
	$ERRORS->Add('The website failed to insert the category record.');
}
else
{
	$ERRORS->triggerSuccess();
}

$ERRORS->Check('/index.php?page=store-categories');
exit;
