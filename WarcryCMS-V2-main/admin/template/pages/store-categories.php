<?PHP
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

require_once $config['RootPath'] . '/engine/helpers/store_front.php';

if (!$CURUSER->getPermissions()->isAllowed(PERMISSION_STORE))
{
	$CORE->ErrorBox('You do not have the required permissions.');
}

warcry_store_ensure_category_schema();
$categories = warcry_store_list_categories();
?>
<nav id="secondary" class="disable-tabbing">
	<ul>
		<li><a href="index.php?page=store">Item Store</a></li>
		<li><a href="index.php?page=store-add">Add new item</a></li>
		<li class="current"><a href="index.php?page=store-categories">Categories</a></li>
	</ul>
</nav>

<section id="content">
	<div class="tab" id="maintab">
		<h2>Store Categories</h2>

		<?php
		if ($error = $ERRORS->DoPrint(array('store_category_add', 'store_category_delete')))
		{
			echo $error;
		}
		if ($success = $ERRORS->successPrint(array('store_category_add', 'store_category_delete')))
		{
			echo $success;
		}
		?>

		<div class="form" style="max-width:520px;margin-bottom:28px;">
			<h3>Add category</h3>
			<form method="post" action="<?php echo $config['BaseURL']; ?>/admin/execute.php?take=add_store_category">
				<section>
					<label for="store-cat-name">Category name*</label>
					<div>
						<input id="store-cat-name" name="name" type="text" class="required" maxlength="120" />
					</div>
				</section>
				<section>
					<label for="store-cat-sort">Sort order</label>
					<div>
						<input id="store-cat-sort" name="sort_order" type="number" value="0" />
					</div>
				</section>
				<p><input type="submit" class="button primary submit" value="Add category" /></p>
			</form>
		</div>

		<h3>Existing categories</h3>
		<table class="datatable">
			<thead>
				<tr>
					<th>Name</th>
					<th>Sort</th>
					<th>Items</th>
					<th>Actions</th>
				</tr>
			</thead>
			<tbody>
			<?php
			if (count($categories) === 0)
			{
				echo '<tr><td colspan="4">No categories yet. Add one above, then assign categories when adding store items.</td></tr>';
			}
			else
			{
				foreach ($categories as $cat)
				{
					$id = (int)$cat['id'];
					$countStmt = $DB->prepare('SELECT COUNT(*) FROM `store_items` WHERE `category_id` = :id');
					$countStmt->bindValue(':id', $id, PDO::PARAM_INT);
					$countStmt->execute();
					$itemCount = (int)$countStmt->fetchColumn();
					echo '<tr>';
					echo '<td>', htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8'), '</td>';
					echo '<td>', (int)$cat['sort_order'], '</td>';
					echo '<td>', $itemCount, '</td>';
					echo '<td><a href="execute.php?take=delete_store_category&amp;id=', $id, '" class="button icon remove danger" onclick="return confirm(\'Delete this category? Items will become uncategorized.\');">Delete</a></td>';
					echo '</tr>';
				}
			}
			?>
			</tbody>
		</table>
	</div>
</section>
