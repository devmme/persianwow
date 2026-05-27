<?php
if (!defined('init_engine') && !defined('init_pages') && !defined('init_ajax'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

require_once dirname(__DIR__) . '/server_modules/trinity/world_item_helper.php';

function warcry_store_ensure_category_schema()
{
	warcry_store_ensure_icon_column();

	global $DB;
	static $done = false;

	if ($done)
	{
		return;
	}

	$done = true;

	try
	{
		$DB->exec(
			'CREATE TABLE IF NOT EXISTS `store_categories` (
				`id` int unsigned NOT NULL AUTO_INCREMENT,
				`name` varchar(120) NOT NULL DEFAULT \'\',
				`sort_order` int NOT NULL DEFAULT 0,
				PRIMARY KEY (`id`),
				KEY `sort_order` (`sort_order`)
			) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3'
		);

		$check = $DB->query("SHOW COLUMNS FROM `store_items` LIKE 'category_id'");
		if (!$check || $check->rowCount() == 0)
		{
			$DB->exec('ALTER TABLE `store_items` ADD COLUMN `category_id` int unsigned NOT NULL DEFAULT 0 AFTER `realm`');
		}
	}
	catch (Throwable $e)
	{
	}
}

function warcry_store_allowed_qualities()
{
	return array('-1', '0', '1', '2', '3', '4', '5', '7');
}

function warcry_store_sanitize_filters($search, $quality, $category = '0')
{
	$search = trim((string)$search);
	if (strlen($search) > 100)
	{
		$search = substr($search, 0, 100);
	}

	$quality = (string)$quality;
	if (!in_array($quality, warcry_store_allowed_qualities(), true))
	{
		$quality = '-1';
	}

	$category = (string)max(0, (int)$category);

	return array($search, $quality, $category);
}

function warcry_store_where_parts($search, $quality, $category = '0')
{
	warcry_store_ensure_category_schema();

	$parts = array(warcry_realm_match_sql('`realm`'));

	if ($search !== '')
	{
		$parts[] = '`name` LIKE :search';
	}

	if ($quality !== '-1' && $quality !== '')
	{
		$parts[] = '`Quality` = :quality';
	}

	if ($category !== '0' && $category !== '')
	{
		$parts[] = '`category_id` = :category';
	}

	return $parts;
}

function warcry_store_bind_filters(PDOStatement $stmt, $realmId, $search, $quality, $category = '0')
{
	warcry_bind_realm_match($stmt, $realmId);

	if ($search !== '')
	{
		$stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
	}

	if ($quality !== '-1' && $quality !== '')
	{
		$stmt->bindValue(':quality', (int)$quality, PDO::PARAM_INT);
	}

	if ($category !== '0' && $category !== '')
	{
		$stmt->bindValue(':category', (int)$category, PDO::PARAM_INT);
	}
}

function warcry_store_count_items($realmId, $search, $quality, $category = '0')
{
	global $DB;

	list($search, $quality, $category) = warcry_store_sanitize_filters($search, $quality, $category);
	$where = 'WHERE ' . implode(' AND ', warcry_store_where_parts($search, $quality, $category));

	$stmt = $DB->prepare('SELECT COUNT(*) FROM `store_items` ' . $where);
	warcry_store_bind_filters($stmt, $realmId, $search, $quality, $category);
	$stmt->execute();

	return (int)$stmt->fetchColumn();
}

function warcry_store_fetch_items($realmId, $search, $quality, $offset, $limit, $category = '0')
{
	global $DB;

	list($search, $quality, $category) = warcry_store_sanitize_filters($search, $quality, $category);
	$offset = max(0, (int)$offset);
	$limit = max(1, (int)$limit);
	$where = 'WHERE ' . implode(' AND ', warcry_store_where_parts($search, $quality, $category));

	$sql = 'SELECT `id`, `entry`, `name`, `realm`, `gold`, `silver`, `displayid`, `icon`, `Quality`, `category_id`
		FROM `store_items` ' . $where . ' ORDER BY `entry` DESC LIMIT ' . $offset . ',' . $limit;
	$stmt = $DB->prepare($sql);
	warcry_store_bind_filters($stmt, $realmId, $search, $quality, $category);
	$stmt->execute();

	$rows = array();
	while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
	{
		$rows[] = $row;
	}

	return $rows;
}

function warcry_store_list_categories()
{
	global $DB;

	warcry_store_ensure_category_schema();

	$rows = array();
	$stmt = $DB->query('SELECT `id`, `name`, `sort_order` FROM `store_categories` ORDER BY `sort_order` ASC, `name` ASC');

	if ($stmt)
	{
		while ($row = $stmt->fetch(PDO::FETCH_ASSOC))
		{
			$rows[] = $row;
		}
	}

	return $rows;
}

function warcry_store_category_name($categoryId)
{
	global $DB;

	$categoryId = (int)$categoryId;
	if ($categoryId < 1)
	{
		return '';
	}

	warcry_store_ensure_category_schema();

	$stmt = $DB->prepare('SELECT `name` FROM `store_categories` WHERE `id` = :id LIMIT 1');
	$stmt->bindValue(':id', $categoryId, PDO::PARAM_INT);
	$stmt->execute();
	$name = $stmt->fetchColumn();

	return $name !== false ? (string)$name : '';
}

function warcry_store_category_options_html($selected = 0, $includeEmpty = true, $emptyLabel = null)
{
	$selected = (int)$selected;
	$html = '';

	if ($includeEmpty)
	{
		if ($emptyLabel === null)
		{
			$emptyLabel = __('store.category.any');
		}
		$html .= '<option value="0"' . ($selected === 0 ? ' selected="selected"' : '') . '>' . htmlspecialchars($emptyLabel, ENT_QUOTES, 'UTF-8') . '</option>';
	}

	foreach (warcry_store_list_categories() as $cat)
	{
		$id = (int)$cat['id'];
		$html .= '<option value="' . $id . '"' . ($selected === $id ? ' selected="selected"' : '') . '>'
			. htmlspecialchars($cat['name'], ENT_QUOTES, 'UTF-8') . '</option>';
	}

	return $html;
}

function warcry_store_quality_label($quality)
{
	$labels = array(
		'0' => __('store.quality.poor'),
		'1' => __('store.quality.common'),
		'2' => __('store.quality.uncommon'),
		'3' => __('store.quality.rare'),
		'4' => __('store.quality.epic'),
		'5' => __('store.quality.legendary'),
		'7' => __('store.quality.account'),
	);

	$key = (string)(int)$quality;

	return isset($labels[$key]) ? $labels[$key] : __('store.quality.common');
}

function warcry_store_item_price_html(array $row)
{
	$gold = (int)$row['gold'];
	$silver = (int)$row['silver'];
	$html = '';

	if ($gold > 0)
	{
		$html .= '<span class="wc-store-price wc-store-price--gold"><span id="store-price-gold">' . $gold . '</span><span class="g-coin" aria-hidden="true"></span></span>';
	}

	if ($silver > 0)
	{
		if ($html !== '')
		{
			$html .= '<span id="separator" class="wc-store-price-sep" aria-hidden="true">|</span>';
		}
		$html .= '<span class="wc-store-price wc-store-price--silver"><span id="store-price-silver">' . $silver . '</span><span class="s-coin" aria-hidden="true"></span></span>';
	}

	if ($html === '')
	{
		$html = '<span class="wc-store-price wc-store-price--free">' . __('store.price.free') . '</span>';
	}

	return $html;
}

function warcry_store_item_li_html(array $row, $order, $modern = false)
{
	global $DB;

	$icon = warcry_get_store_item_icon($row);
	if ((!isset($row['icon']) || $row['icon'] === '' || $row['icon'] === 'inv_misc_questionmark') && $icon !== 'inv_misc_questionmark')
	{
		try
		{
			$u = $DB->prepare('UPDATE `store_items` SET `icon`=:icon WHERE `id`=:id LIMIT 1');
			$u->execute(array(':icon' => $icon, ':id' => (int)$row['id']));
		}
		catch (Throwable $e)
		{
		}
	}

	$qualityNum = (int)$row['Quality'];
	$safeName = htmlspecialchars($row['name'], ENT_QUOTES, 'UTF-8');
	$iconUrl = 'https://wow.zamimg.com/images/wow/icons/large/' . htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') . '.jpg';
	$itemId = (int)$row['id'];
	$entry = (int)$row['entry'];
	$order = (int)$order;
	$qualityClass = 'q' . $qualityNum;
	$priceHtml = warcry_store_item_price_html($row);
	$meta = __('store.item_entry', array('entry' => $entry));
	$cardClass = $modern ? ' wc-store-item' : '';
	$innerClass = $modern ? ' wc-store-item__card' : '';

	return '<li id="store-item-' . $order . '" class="store-clickable-item' . $cardClass . '"'
		. ' data-item-id="' . $itemId . '"'
		. ' data-entry="' . $entry . '"'
		. ' data-name="' . $safeName . '"'
		. ' data-icon="' . htmlspecialchars($icon, ENT_QUOTES, 'UTF-8') . '"'
		. ' data-quality="' . $qualityClass . '"'
		. ' data-order="' . $order . '">'
		. '<div id="item-cont" class="item-cont' . $innerClass . '" title="' . htmlspecialchars(__('store.add_to_cart'), ENT_QUOTES, 'UTF-8') . '">'
		. '<div class="item-ico wc-store-item__icon ' . $qualityClass . '">'
		. '<a href="#" class="store-add-to-cart wc-store-item__icon-link" title="' . htmlspecialchars(__('store.add_to_cart'), ENT_QUOTES, 'UTF-8') . '" style="background-image:url(' . $iconUrl . ')"></a>'
		. '</div>'
		. '<div class="item-info wc-store-item__body">'
		. '<p><a class="' . $qualityClass . ' store-add-to-cart store-add-name wc-store-item__name" href="#" title="' . htmlspecialchars(__('store.add_to_cart'), ENT_QUOTES, 'UTF-8') . '">' . $safeName . '</a></p>'
		. '<span id="info" class="wc-store-item__meta">' . htmlspecialchars($meta, ENT_QUOTES, 'UTF-8') . '</span>'
		. '<div class="item-price-coins wc-store-item__price">' . $priceHtml . '</div>'
		. '</div>'
		. ($modern ? '<button type="button" class="wc-store-item__add store-add-to-cart" aria-label="' . htmlspecialchars(__('store.add_to_cart'), ENT_QUOTES, 'UTF-8') . '">+</button>' : '')
		. '</div></li>';
}

function warcry_store_characters_state($realmId)
{
	global $CORE, $CURUSER;

	$CORE->load_ServerModule('character');
	$chars = new server_Character();
	$state = array(
		'ok' => false,
		'error' => '',
		'characters' => array(),
	);

	if (!$chars->setRealm($realmId))
	{
		$state['error'] = 'realm_db';
		unset($chars);

		return $state;
	}

	$res = $chars->getAccountCharacters();
	if ($res === false)
	{
		$state['error'] = 'no_chars';
		unset($chars);

		return $state;
	}

	while ($arr = $res->fetch())
	{
		$state['characters'][] = array(
			'guid' => (int)$arr['guid'],
			'name' => $arr['name'],
			'level' => (int)$arr['level'],
			'race' => $chars->getRaceString($arr['race']),
			'class' => $chars->getClassString($arr['class']),
			'class_simple' => str_replace(' ', '', strtolower($chars->getClassString($arr['class']))),
			'gender' => ((int)$arr['gender'] === 0) ? __('store.gender.male') : __('store.gender.female'),
		);
	}

	unset($res, $chars);

	if (count($state['characters']) === 0)
	{
		$state['error'] = 'no_chars';

		return $state;
	}

	$state['ok'] = true;

	return $state;
}
