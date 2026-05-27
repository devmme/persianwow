<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'] . '/engine/helpers/store_front.php';

$RealmId = $CURUSER->GetRealm();
$RealmSource = 'old';
$warcryModernStore = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];

$search = isset($_GET['search']) ? $_GET['search'] : '';
$quality = isset($_GET['quality']) ? $_GET['quality'] : '-1';
$category = isset($_GET['category']) ? $_GET['category'] : '0';
list($search, $quality, $category) = warcry_store_sanitize_filters($search, $quality, $category);
$storeCategories = warcry_store_list_categories();
$storeFiltersActive = ($search !== '' || $quality !== '-1' || (string)$category !== '0');

$perPage = $warcryModernStore ? 12 : 6;
$storeCount = warcry_store_count_items($RealmId, $search, $quality, $category);
$currentPage = 1;
$totalPages = $storeCount > 0 ? (int)ceil($storeCount / $perPage) : 0;
$charsState = warcry_store_characters_state($RealmId);

$TPL->SetTitle(__('store.title'));

if ($warcryModernStore)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
}

$TPL->AddHeaderJs($config['WoWDB_JS'], true);
$TPL->AddCSS('template/style/page-store.css?v=34', false, $warcryModernStore ? RESOURCE_LOAD_PRIO_LOW : RESOURCE_LOAD_PRIO_HIGH);
$TPL->LoadHeader();

$storeConfig = array(
	'currentPage'  => $currentPage,
	'totalPages'   => $totalPages,
	'perPage'      => $perPage,
	'totalRecords' => $storeCount,
	'realm'        => (int)$RealmId,
	'source'       => $RealmSource,
	'paginationOf' => __('store.pagination.of'),
	'filter'       => array(
		'search'   => $search,
		'quality'  => $quality,
		'category' => $category,
	),
);
$storeConfigJson = json_encode($storeConfig, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
$storeConfigSafe = htmlspecialchars($storeConfigJson, ENT_NOQUOTES, 'UTF-8');
$storeJsVersion = @filemtime($config['RootPath'] . '/template/js/store.js');
if ($storeJsVersion === false)
{
	$storeJsVersion = time();
}

if ($warcryModernStore)
{
	$initialItems = $storeCount > 0
		? warcry_store_fetch_items($RealmId, $search, $quality, 0, $perPage, $category)
		: array();
	?>
<div class="content_holder">
	<div class="wc-page-store">

		<div class="wc-store-intro">
			<h1 class="wc-store-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-store-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		if ($error = $ERRORS->DoPrint('store'))
		{
			echo '<div class="wc-store-alerts">', $error, '</div>';
			unset($error);
		}
		?>

		<div class="wc-store-layout">
			<main class="wc-store-main">

				<section class="wc-store-card">
					<header class="wc-store-card__head">
						<div>
							<h2><?php echo __('store.title'); ?></h2>
							<p><?php echo __('store.lead'); ?></p>
						</div>
					</header>

					<div class="wc-store-card__body">
						<div class="wc-store-notice" role="note">
							<?php echo __('store.level_notice', array('level' => '226')); ?>
						</div>

						<form method="get" class="wc-store-filters" id="store-search-form" action="<?php echo $baseUrl; ?>/index.php">
							<input type="hidden" name="page" value="store" />

							<div class="wc-store-filters__panel">
								<div class="wc-store-filters__layout">
									<div class="wc-store-filters__search-block">
										<div class="wc-store-filters__field">
											<div class="wc-store-filters__search-bar">
												<input id="store-search-input" name="search" type="search" placeholder="<?php echo htmlspecialchars(__('store.search_placeholder'), ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo $search !== '' ? htmlspecialchars($search, ENT_QUOTES, 'UTF-8') : ''; ?>" autocomplete="off" />
												<button type="submit" class="wc-store-filters__search-btn" aria-label="<?php echo htmlspecialchars(__('store.search_btn'), ENT_QUOTES, 'UTF-8'); ?>">
													<span class="wc-store-filters__search-btn-text"><?php echo __('store.search_btn'); ?></span>
													<span class="wc-store-filters__search-btn-icon" aria-hidden="true"></span>
												</button>
											</div>
										</div>
									</div>

									<div class="wc-store-filters__dropdowns">
										<div class="wc-store-filters__field">
											<span class="wc-store-filters__select-wrap">
												<select id="store-quality-select" name="quality" aria-label="<?php echo htmlspecialchars(__('store.quality_filter'), ENT_QUOTES, 'UTF-8'); ?>">
													<option value="-1"<?php echo $quality === '-1' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.any'); ?></option>
													<option value="0"<?php echo $quality === '0' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.poor'); ?></option>
													<option value="1"<?php echo $quality === '1' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.common'); ?></option>
													<option value="2"<?php echo $quality === '2' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.uncommon'); ?></option>
													<option value="3"<?php echo $quality === '3' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.rare'); ?></option>
													<option value="4"<?php echo $quality === '4' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.epic'); ?></option>
													<option value="5"<?php echo $quality === '5' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.legendary'); ?></option>
													<option value="7"<?php echo $quality === '7' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.account'); ?></option>
												</select>
											</span>
										</div>

										<div class="wc-store-filters__field">
											<span class="wc-store-filters__select-wrap">
												<select id="store-category-select" name="category" aria-label="<?php echo htmlspecialchars(__('store.category_filter'), ENT_QUOTES, 'UTF-8'); ?>">
													<?php echo warcry_store_category_options_html((int)$category); ?>
												</select>
											</span>
										</div>
									</div>
								</div>

								<?php
								$storeHasActiveFilters = ($search !== '' || $quality !== '-1' || (string)$category !== '0');
								?>
								<div class="wc-store-filters__footer" id="store-filters-footer"<?php echo $storeHasActiveFilters ? '' : ' hidden'; ?>>
									<p class="wc-store-filters__active-hint"><?php echo __('store.filters_active'); ?></p>
									<button type="button" class="wc-store-filters__clear" id="store-filters-clear"><?php echo __('store.clear_filters'); ?></button>
								</div>
							</div>
						</form>

						<div class="wc-store-results">
							<div class="wc-store-results__head">
								<h3><?php echo __('store.results_title'); ?></h3>
								<ul class="wc-store-pagination pagination" id="store-pagination"<?php echo $storeCount > 0 ? '' : ' style="display:none;"'; ?>>
									<li id="pagination-nav-first"><a href="#"><?php echo __('store.pagination.first'); ?></a></li>
									<li id="pagination-nav-prev"><a href="#"><?php echo __('store.pagination.prev'); ?></a></li>
									<li id="pages"><?php
										if ($storeCount > 0)
										{
											$rangeEnd = min($perPage, $storeCount);
											echo '1-' . $rangeEnd . ' ' . __('store.pagination.of') . ' ' . $storeCount;
										}
										else
										{
											echo '0-0 ' . __('store.pagination.of') . ' 0';
										}
									?></li>
									<li id="pagination-nav-next"><a href="#"><?php echo __('store.pagination.next'); ?></a></li>
									<li id="pagination-nav-last"><a href="#"><?php echo __('store.pagination.last'); ?></a></li>
								</ul>
							</div>

							<div class="wc-store-results__body">
								<div id="store_loading" class="wc-store-loading" aria-hidden="true"></div>
								<ul id="store-item-container" class="wc-store-grid"<?php echo $storeCount > 0 ? '' : ' style="display:none;"'; ?>>
									<?php
									$order = 1;
									foreach ($initialItems as $itemRow)
									{
										echo warcry_store_item_li_html($itemRow, $order, true);
										$order++;
									}
									?>
								</ul>
								<?php if ($storeCount === 0): ?>
								<div class="wc-store-empty" id="store-empty-state">
									<span class="wc-store-empty__icon" aria-hidden="true">◇</span>
									<p><?php echo __('store.no_items'); ?></p>
								</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</section>

			</main>

			<aside class="wc-store-sidebar">
				<section class="wc-store-card wc-store-cart-panel">
					<header class="wc-store-card__head wc-store-cart-panel__head">
						<div>
							<h2><?php echo __('store.cart_title'); ?></h2>
							<p><?php echo __('store.cart_hint'); ?></p>
						</div>
						<a id="store-empty-cart-btn" class="wc-store-cart-clear" href="#" style="display:none;"><?php echo __('store.empty_cart'); ?></a>
					</header>
					<div class="wc-store-card__body wc-store-cart-panel__body">
						<div class="wc-store-cart-legend" id="store-cart-top-menu" aria-hidden="true">
							<span class="wc-store-cart-legend__item"><span class="s-coin"></span><?php echo __('store.silver_coins'); ?></span>
							<span class="wc-store-cart-legend__item"><span class="g-coin"></span><?php echo __('store.gold_coins'); ?></span>
						</div>
						<div id="store-shopping-cart" class="wc-store-cart" data-empty-text="<?php echo htmlspecialchars(__('store.cart_empty'), ENT_QUOTES, 'UTF-8'); ?>">
							<div class="wc-store-cart__empty">
								<span class="wc-store-cart__empty-icon" aria-hidden="true">🛒</span>
								<p><?php echo __('store.cart_empty'); ?></p>
							</div>
						</div>
						<div class="wc-store-cart-total" id="store-total-amount" style="display:none;">
							<span class="wc-store-cart-total__label"><?php echo __('store.total'); ?></span>
							<span class="wc-store-cart-total__prices">
								<span class="wc-store-cart-total__price"><span id="store-total-silver">0</span><span class="s-coin" aria-hidden="true"></span></span>
								<span class="wc-store-cart-total__price"><span id="store-total-gold">0</span><span class="g-coin" aria-hidden="true"></span></span>
							</span>
						</div>
					</div>
				</section>

				<section class="wc-store-card wc-store-checkout">
					<header class="wc-store-card__head">
						<h2><?php echo __('store.select_character'); ?></h2>
					</header>
					<div class="wc-store-card__body">
						<form method="post" action="<?php echo $baseUrl; ?>/execute.php?take=buyItems" id="store-complete-form" class="wc-store-checkout-form">
							<div id="store-complete-form-container" class="wc-store-char-wrap">
								<?php if (!$charsState['ok']): ?>
								<div class="wc-store-alert wc-store-alert--<?php echo $charsState['error'] === 'realm_db' ? 'error' : 'info'; ?>" role="alert">
									<?php
									if ($charsState['error'] === 'realm_db')
									{
										echo __('store.err.characters_realm');
									}
									else
									{
										echo __('store.err.no_characters');
									}
									?>
								</div>
								<?php else: ?>
								<label class="wc-store-char-label" for="character-select"><?php echo __('store.select_character'); ?></label>
								<select id="character-select" name="character" class="wc-store-char-select" required>
									<option value="" disabled="disabled" selected="selected"><?php echo __('store.choose_character'); ?></option>
									<?php foreach ($charsState['characters'] as $ch): ?>
									<option value="<?php echo htmlspecialchars($ch['name'], ENT_QUOTES, 'UTF-8'); ?>">
										<?php
										echo htmlspecialchars(
											$ch['name'] . ' — ' . __('store.character_option', array(
												'level' => $ch['level'],
												'race' => $ch['race'],
												'class' => $ch['class'],
												'gender' => $ch['gender'],
											)),
											ENT_QUOTES,
											'UTF-8'
										);
										?>
									</option>
									<?php endforeach; ?>
								</select>
								<?php endif; ?>
							</div>
							<div class="wc-store-checkout__actions">
								<button type="submit" class="wc-store-btn wc-store-btn--primary"<?php echo $charsState['ok'] ? '' : ' disabled="disabled"'; ?>>
									<?php echo __('store.purchase'); ?>
								</button>
							</div>
						</form>
					</div>
				</section>
			</aside>
		</div>

	</div>
</div>

<script type="text/javascript" src="<?php echo $TPL->AssetUrl('template/js/store.js'); ?>?v=<?php echo (int)$storeJsVersion; ?>"></script>
<script type="application/json" id="warcry-store-config"><?php echo $storeConfigSafe; ?></script>
<script>
$(document).ready(function()
{
	var cfgNode = document.getElementById('warcry-store-config');
	var storeConfig = cfgNode ? JSON.parse(cfgNode.textContent || cfgNode.innerText || '{}') : {};

	$('#store-item-container').WarcryStore(storeConfig);

	if (parseInt(storeConfig.totalRecords, 10) > 0)
	{
		$('#store_loading').hide();
		$('#store-empty-state').hide();
		$('#store-item-container').show();
		var itemCount = $('#store-item-container li.store-clickable-item').length;
		$('#store-item-container').WarcryStore('updatePagination', { page: storeConfig.currentPage || 1, count: itemCount });
		$('#store-pagination').show();
		$('#store-item-container').WarcryStore('hydrateItems');
	}
	else
	{
		$('#store_loading').hide();
	}
});
</script>
<?php
}
else
{
	// Legacy layout
	?>
<div class="content_holder">

<div class="sub-page-title">
	<div id="title"><h1><?php echo __('account.panel_title'); ?><p></p><span></span></h1></div>

    <div class="quick-menu">
    	<a class="arrow" href="#"></a>
        <ul class="dropdown-qmenu">
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=teleporter"><?php echo __('account.nav.teleporter'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=buycoins"><?php echo __('account.nav.buy_coins'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=vote"><?php echo __('account.nav.vote'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=pstore"><?php echo __('account.nav.premium_store'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=unstuck"><?php echo __('account.nav.unstuck'); ?></a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=settings"><?php echo __('account.nav.settings'); ?></a></li>
        </ul>
    </div>
</div>

  	<div class="container_2 account" align="center">
     <div class="cont-image">

  	<?php
	if ($error = $ERRORS->DoPrint('store'))
	{
		echo $error, '<br><br>';
		unset($error);
	}
	?>

      <div class="container_3 account_sub_header">
         <div class="grad">
       		<div class="page-title"><?php echo __('store.title'); ?></div>
       		<a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
      	 </div>
      </div>

      <div class="store_notice">
      		<h1><?php echo __('store.level_notice', array('level' => '226')); ?></h1>
      </div>

      	<div class="container_3 account-wide" id="search-bar">
        	<form method="get" onsubmit="return false;" id="store-search-form">
            	<input id="store-search-input" name="search" type="text" placeholder="<?php echo htmlspecialchars(__('store.search_placeholder'), ENT_QUOTES, 'UTF-8'); ?>" value="<?php echo $search !== '' ? htmlspecialchars($search, ENT_QUOTES, 'UTF-8') : ''; ?>"/>
                <select id="store-quality-select" name="quality" styled="true">
	                <option value="-1"<?php echo $quality === '-1' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.any'); ?></option>
	                <option value="0" style="color: #9D9D9D;"<?php echo $quality === '0' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.poor'); ?></option>
	                <option value="1" style="color: white;"<?php echo $quality === '1' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.common'); ?></option>
	                <option value="2" style="color: #1EFF00;"<?php echo $quality === '2' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.uncommon'); ?></option>
	                <option value="3" style="color: #0070DD;"<?php echo $quality === '3' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.rare'); ?></option>
	                <option value="4" style="color: #A335EE;"<?php echo $quality === '4' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.epic'); ?></option>
	                <option value="5" style="color: #FF8000;"<?php echo $quality === '5' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.legendary'); ?></option>
	                <option value="7" style="color: #E5CC80;"<?php echo $quality === '7' ? ' selected="selected"' : ''; ?>><?php echo __('store.quality.account'); ?></option>
	            </select>
                <input type="submit" value="<?php echo htmlspecialchars(__('store.search_btn'), ENT_QUOTES, 'UTF-8'); ?>" />
            </form>
        </div>

            <div class="search-results">

            	<div class="search-results-head">
                	<div class="title"><?php echo __('store.results_title'); ?></div>
                    <ul class="pagination" id="store-pagination" style="display: none;">
					<li id="pagination-nav-first"><a href="#"><?php echo __('store.pagination.first'); ?></a></li>
                    <li id="pagination-nav-prev"><a href="#"><?php echo __('store.pagination.prev'); ?></a></li>
                    <li id="pages">0-0 of 0<p>&nbsp;&nbsp;|</p></li>
				  	<li id="pagination-nav-next"><a href="#"><?php echo __('store.pagination.next'); ?></a></li>
                   	<li id="pagination-nav-last"><a href="#"><?php echo __('store.pagination.last'); ?></a></li>
                    </ul>
                </div>

                <div class="items_results" align="left">
                    <div id="store_loading" align="center" style="width: 100%;"></div>
 					<script type="text/javascript" src="<?php echo $TPL->AssetUrl('template/js/store.js'); ?>?v=<?php echo (int)$storeJsVersion; ?>"></script>
                    <script>
						$(document).ready(function()
						{
							$('#store_loading').LoadingBar();
							$('#store-item-container').WarcryStore({
								currentPage: 0,
								totalPages: 0,
								perPage: <?php echo $perPage; ?>,
								totalRecords: 0,
								realm: <?php echo (int)$RealmId; ?>,
								source: '<?php echo $RealmSource; ?>',
								legacy: true
							});
						});
					</script>
                	<ul id="store-item-container">
                        <?php
						if ($storeCount > 0)
						{
							echo '<script type="application/json" id="warcry-store-config">', $storeConfigSafe, '</script>';
							echo '<script>
								$(document).ready(function()
								{
									var cfgNode = document.getElementById("warcry-store-config");
									var storeConfig = cfgNode ? JSON.parse(cfgNode.textContent || cfgNode.innerText || "{}") : {};
									$("#store-item-container").WarcryStore("changeConfig", storeConfig);
									$("#store-item-container").WarcryStore("loadPage", "first");
								});
							</script>';
						}
						else
						{
							echo '<p class="noresults">', __('store.no_items'), '</p>
							<script>
								$(function()
								{
									WarcryQueue(\'STORE\').add(function()
									{
										$(\'#store_loading\').LoadingBar(\'state4\', function()
										{
											WarcryQueue(\'STORE\').goNext();
										});
									});
									WarcryQueue(\'STORE\').add(function()
									{
										$(\'#store_loading\').fadeOut(\'slow\', function()
										{
											$(\'#store-item-container\').fadeIn(\'slow\');
										});
									});
									WarcryQueue(\'STORE\').goNext();
								});
							</script>';
						}
						?>
                    </ul>
                </div>

                <div class="items-currency-list">
                	<div class="desc-head" align="left">
                		<div class="title"><?php echo __('store.cart_title'); ?></div>
                		<div class="desc"><?php echo __('store.cart_hint'); ?></div>
                	</div>
                    <div class="list-coins" id="store-cart-top-menu">
                    	<div class="g-coin"></div>
                        <div class="s-coin"></div>
                        <div class="empty-cart"><a id="store-empty-cart-btn" href="#" style="display:none;"><?php echo __('store.empty_cart'); ?></a></div>
                    </div>
                    <div class="container_3 account-wide" id="store-shopping-cart">
                        <p><?php echo __('store.cart_empty'); ?></p>
                    </div>
                    <div class="list-coins" id="store-total-amount" align="right" style="display: none;">
                    	<?php echo __('store.total'); ?>
                        <div class="s-coin"></div>
                        <div id="store-total-silver">0</div>
                        <div class="g-coin"></div>
                        <div id="store-total-gold">0</div>
                    </div>
                </div>
            </div>

            <div class="items-currency-list">
                	<div class="desc-head" align="left">
                		<div class="title"><?php echo __('store.select_character'); ?></div>
                	</div>
                    <div id="store-complete-form-container" class="container_3 account-wide" style="height:71px;">
                    <form method="post" action="<?php echo $baseUrl; ?>/execute.php?take=buyItems" id="store-complete-form">
                        <?php
						if (!$charsState['ok'])
						{
							if ($charsState['error'] === 'realm_db')
							{
								echo '<p class="there-are-no-chars">', __('store.err.characters_realm'), '</p>';
							}
							else
							{
								echo '<p class="there-are-no-chars">', __('store.err.no_characters'), '</p>';
							}
						}
						else
						{
							$CORE->load_ServerModule('character');
							$chars = new server_Character();
							$chars->setRealm($RealmId);
							$res = $chars->getAccountCharacters();
							$selectOptions = '';
							while ($arr = $res->fetch())
							{
								$ClassSimple = str_replace(' ', '', strtolower($chars->getClassString($arr['class'])));
								echo '<div id="character-option-', $arr['guid'], '" style="display:none;"><div class="character-holder"><div class="s-class-icon ', $ClassSimple, '" style="background-image:url(https://wow.zamimg.com/images/wow/icons/medium/class_', $ClassSimple, '.jpg);"></div><p>', htmlspecialchars($arr['name'], ENT_QUOTES, 'UTF-8'), '</p><span>', __('store.character_option', array('level' => (int)$arr['level'], 'race' => $chars->getRaceString($arr['race']), 'class' => $chars->getClassString($arr['class']), 'gender' => ((int)$arr['gender'] === 0 ? __('store.gender.male') : __('store.gender.female')))), '</span></div></div>';
								$selectOptions .= '<option value="'.htmlspecialchars($arr['name'], ENT_QUOTES, 'UTF-8').'" getHtmlFrom="#character-option-'.(int)$arr['guid'].'"></option>';
							}
							echo '<div id="select-charcater-selected" style="display:none;"><p class="select-charcater-selected">', __('store.choose_character'), '</p></div><div style="display:inline-block; float: left; margin: 16px 18px 0 18px;"><select styled="true" id="character-select" name="character"><option selected="selected" disabled="disabled" getHtmlFrom="#select-charcater-selected"></option>', $selectOptions, '</select></div>';
							unset($chars, $res, $selectOptions);
						}
                        ?>
	                    <input type="submit" value="<?php echo htmlspecialchars(__('store.purchase'), ENT_QUOTES, 'UTF-8'); ?>" />
                    </form>
                    </div>
            </div>

     </div>
	</div>
 </div>
</div>
<?php
}

$TPL->LoadFooter();
