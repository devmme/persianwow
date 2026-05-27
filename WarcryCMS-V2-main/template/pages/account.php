<?php
if (!defined('init_pages'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'].'/engine/helpers/account_modules.php';
$itemsRefundEnabled = warcry_account_module_enabled('items_refund');

$warcryModernAccount = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$avatarUrl = ($CURUSER->getAvatar()->type() == AVATAR_TYPE_GALLERY ? './resources/avatars/'.$CURUSER->getAvatar()->string() : $CURUSER->getAvatar()->string());

//Set the title
$TPL->SetTitle(__('account.panel_title'));

if ($warcryModernAccount)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-account.css', false, RESOURCE_LOAD_PRIO_LOW);
}

//Print the header
$TPL->LoadHeader();

if ($warcryModernAccount)
{
	$accountServices = array(
		array('page' => 'store', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/inv_misc_bag_10_black.jpg', 'title' => __('account.menu.store'), 'desc' => __('account.menu.store_desc')),
		array('page' => 'vote', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/inv_crate_04.jpg', 'title' => __('account.menu.vote'), 'desc' => __('account.menu.vote_desc')),
		array('page' => 'buycoins', 'icon' => './template/style/images/misc/coins_icon.jpg', 'title' => __('account.menu.buy_coins'), 'desc' => __('account.menu.buy_coins_desc')),
		array('page' => 'teleporter', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/inv_misc_rune_05.jpg', 'title' => __('account.menu.teleporter'), 'desc' => __('account.menu.teleporter_desc')),
		array('page' => 'unstuck', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/inv_misc_rune_01.jpg', 'title' => __('account.menu.unstuck'), 'desc' => __('account.menu.unstuck_desc')),
		array('page' => 'itemsets', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/inv_chest_robe_raidpriest_k_01.jpg', 'title' => __('account.menu.armor_sets'), 'desc' => __('account.menu.armor_sets_desc')),
		array('page' => 'levels', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/spell_holy_divineprovidence.jpg', 'title' => __('account.menu.level_up'), 'desc' => __('account.menu.level_up_desc')),
		array('page' => 'purchase_gold', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/inv_misc_coin_02.jpg', 'title' => __('account.menu.ingame_gold'), 'desc' => __('account.menu.ingame_gold_desc')),
		array('page' => 'factionchange', 'icon' => './template/style/images/misc/faction_change_icon.jpg', 'title' => __('account.menu.faction_change'), 'desc' => __('account.menu.faction_change_desc')),
		array('page' => 'recustomization', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/race_human_male.jpg', 'title' => __('account.menu.recustomization'), 'desc' => __('account.menu.recustomization_desc')),
		array('page' => 'lottery', 'icon' => 'http://wow.zamimg.com/images/wow/icons/large/inv_misc_ticket_tarot_furies.jpg', 'title' => __('account.menu.lottery'), 'desc' => __('account.menu.lottery_desc')),
	);

	if (!warcry_vote_enabled())
	{
		$accountServices = array_values(array_filter($accountServices, function ($service) {
			return $service['page'] !== 'vote';
		}));
	}

	$accountQuickLinks = array(
		array('page' => 'pcode', 'label' => __('account.quick.promotion_codes'), 'special' => true),
		array('page' => 'support', 'label' => __('account.quick.support_tickets')),
	);
	if ($itemsRefundEnabled)
	{
		$accountQuickLinks[] = array('page' => 'items_refund', 'label' => __('account.quick.refund_items'));
	}
	$accountQuickLinks = array_merge($accountQuickLinks, array(
		array('page' => 'changepass', 'label' => __('account.quick.change_password')),
		array('page' => 'changemail', 'label' => __('account.quick.change_email')),
		array('page' => 'changedname', 'label' => __('account.quick.change_display_name')),
		array('page' => 'acactivity', 'label' => __('account.quick.account_activity')),
		array('page' => 'sactivity', 'label' => __('account.quick.store_activity')),
		array('page' => 'cactivity', 'label' => __('account.quick.coins_activity')),
	));
?>
<div class="content_holder">
	<div class="wc-page-account">

		<div class="wc-account-intro">
			<h1 class="wc-account-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<?php if (isset($realms_config) && count($realms_config) > 1): ?>
			<div class="wc-account-intro__realm">
				<form action="execute.php?take=set_realm" method="post">
					<select name="realm" styled="true" onchange="this.form.submit()">
						<option value="0"><?php echo __('account.select_realm'); ?></option>
						<?php foreach ($realms_config as $id => $realm): ?>
						<option value="<?php echo $id; ?>"><?php echo $realm['name']; ?></option>
						<?php endforeach; unset($id, $realm); ?>
					</select>
				</form>
			</div>
			<?php endif; ?>
		</div>

		<?php
		$error = $ERRORS->DoPrint('setrealm');
		$success = $ERRORS->successPrint('setrealm');
		if ($error || $success):
		?>
		<div class="wc-account-alerts">
			<?php
			if ($error)
			{
				echo $error;
			}
			if ($success)
			{
				echo $success;
			}
			unset($error, $success);
			?>
		</div>
		<?php endif; ?>

		<div class="wc-account-layout">
			<div class="wc-account-main">

				<section class="wc-account-profile">
					<div class="wc-account-profile__avatar">
						<div class="wc-account-profile__avatar-frame">
							<span style="background:url(<?php echo $avatarUrl; ?>) no-repeat center; background-size:cover;"></span>
						</div>
						<a class="wc-account-profile__change" href="<?php echo $config['BaseURL'], '/index.php?page=avatars'; ?>"><?php echo __('account.change_avatar'); ?></a>
					</div>

					<div class="wc-account-profile__main">
						<h2 class="wc-account-profile__name"><?php echo htmlspecialchars($CURUSER->get('displayName'), ENT_QUOTES, 'UTF-8'); ?></h2>
						<p class="wc-account-profile__rank"><?php echo htmlspecialchars($CURUSER->getRank()->string(), ENT_QUOTES, 'UTF-8'); ?></p>

						<ul class="wc-account-profile__fields">
							<li><span><?php echo __('account.username'); ?></span><p><?php echo htmlspecialchars($CURUSER->get('username'), ENT_QUOTES, 'UTF-8'); ?></p></li>
							<li><span><?php echo __('account.email'); ?></span><p><?php echo htmlspecialchars($CURUSER->get('email'), ENT_QUOTES, 'UTF-8'); ?></p></li>
							<li><span><?php echo __('account.operating_realm'); ?></span><p><?php echo htmlspecialchars($realms_config[$CURUSER->GetRealm()]['name'], ENT_QUOTES, 'UTF-8'); ?></p></li>
						</ul>

						<div class="wc-account-profile__coins">
							<span class="wc-account-coin wc-account-coin--gold"><?php echo (int)$CURUSER->get('gold'); ?></span>
							<span class="wc-account-coin wc-account-coin--silver"><?php echo (int)$CURUSER->get('silver'); ?></span>
						</div>
					</div>

					<div class="wc-account-profile__meta">
						<dl>
							<div>
								<dt><?php echo __('account.last_login'); ?></dt>
								<dd><?php echo htmlspecialchars($CURUSER->get('last_login'), ENT_QUOTES, 'UTF-8'); ?></dd>
							</div>
							<div>
								<dt><?php echo __('account.last_ip'); ?></dt>
								<dd><?php echo htmlspecialchars($CURUSER->get('last_ip'), ENT_QUOTES, 'UTF-8'); ?></dd>
							</div>
							<div>
								<dt><?php echo __('account.registration_date'); ?></dt>
								<dd><?php echo htmlspecialchars($CURUSER->get('joindate'), ENT_QUOTES, 'UTF-8'); ?></dd>
							</div>
						</dl>
					</div>
				</section>

				<a class="wc-account-boost" href="<?php echo $config['BaseURL'], '/index.php?page=boosts'; ?>">
					<span class="wc-account-boost__content">
						<span class="wc-account-boost__title"><?php echo __('account.boost_title'); ?></span>
						<span class="wc-account-boost__sub"><?php echo __('account.boost_sub'); ?></span>
					</span>
					<span class="wc-account-boost__visual" aria-hidden="true">
						<span class="wc-account-boost__glow"></span>
						<span class="wc-account-boost__icon"></span>
					</span>
					<span class="wc-account-boost__arrow" aria-hidden="true"></span>
				</a>

				<div class="wc-account-services">
					<?php foreach ($accountServices as $service): ?>
					<a class="wc-account-service" href="<?php echo $config['BaseURL'], '/index.php?page=', $service['page']; ?>">
						<span class="wc-account-service__icon" style="background-image:url(<?php echo $service['icon']; ?>);"></span>
						<span class="wc-account-service__text">
							<span class="wc-account-service__title"><?php echo $service['title']; ?></span>
							<span class="wc-account-service__desc"><?php echo $service['desc']; ?></span>
						</span>
					</a>
					<?php endforeach; ?>
				</div>

			</div>

			<aside class="wc-account-sidebar wc-card">
				<div class="wc-account-sidebar__head">
					<h2><?php echo __('account.nav.settings'); ?></h2>
				</div>
				<ul class="wc-account-sidebar__nav">
					<?php foreach ($accountQuickLinks as $link): ?>
					<li<?php echo !empty($link['special']) ? ' class="is-special"' : ''; ?>>
						<a href="<?php echo $config['BaseURL'], '/index.php?page=', $link['page']; ?>"><?php echo $link['label']; ?></a>
					</li>
					<?php endforeach; ?>
				</ul>
			</aside>
		</div>

	</div>
</div>
<?php
}
else
{
?>
<div class="content_holder">

    <div class="sub-page-title">
    	<div id="title">
        	<h1><?php echo __('account.panel_title'); ?><p></p><span></span></h1>
        </div>
        <?php
		if (isset($realms_config) && count($realms_config) > 1)
		{
			echo '
			<div style="float: right; margin-top: 22px; margin-right: 10px;">
				<form action="execute.php?take=set_realm" method="post">
					<select name="realm" styled="true" onchange="this.form.submit()">
						<option value="0">', __('account.select_realm'), '</option>';
						
						foreach ($realms_config as $id => $realm)
						{
							echo '<option value="', $id, '">', $realm['name'], '</option>';
						}
						unset($id, $realm);
						
					echo '
					</select>
				</form>
			</div>';
		}
		?>
    </div>
 
  	<div class="container_2 account" align="center">
     	<div class="cont-image">
        	
            <!-- Errors -->
            <?php
			if ($error = $ERRORS->DoPrint('setrealm'))
			{
				echo $error, '<br><br>';
			}			
			if ($success = $ERRORS->successPrint('setrealm'))
			{
				echo $success, '<br><br>';
			}	
			unset($error, $success);	
			?>
            
    		<!-- Main Account info -->
        	<div class="container_3 account_light_cont account_info_cont" align="left">
         		<div class="account_info" align="left">
         	
            		<?php
					echo '
					<ul class="account_avatar">
						<li id="avatar"><span style="background:url(', $avatarUrl, ') no-repeat; background-size: 100%;"></span><p></p></li>
						<li id="change_avatar"><a href="', $config['BaseURL'],'/index.php?page=avatars">', __('account.change_avatar'), '</a></li>
					</ul>
			
					<ul class="account_info_main">
						<li id="displayname"><span>', __('account.display_name'), '</span><p>', $CURUSER->get('displayName'), '</p></li>
						<li id="rank"><span>', __('account.rank'), '</span><p>', $CURUSER->getRank()->string(), '</p></li>
						<li><span>', __('account.username'), '</span><p>', $CURUSER->get('username'), '</p></li>
						<li><span>', __('account.email'), '</span><p>', $CURUSER->get('email'), '</p></li>
						<li id="gcoins"><span>', __('account.gold_coins'), '</span><div></div><p>', $CURUSER->get('gold'), '</p></li>
						<li id="scoins"><span>', __('account.silver_coins'), '</span><div></div><p>', $CURUSER->get('silver'), '</p></li>
					</ul>
					
					<ul class="account_info_second">
						<br/>
						<li><span>', __('account.last_login'), '</span><p>', $CURUSER->get('last_login'), '</p></li>
						<li><span>', __('account.last_ip'), '</span><p>', $CURUSER->get('last_ip'), '</p></li>
						<br/>
						<li><span>', __('account.registration_date'), '</span><p>', $CURUSER->get('joindate'), '</p></li>
						<br/>
						<li><span>', __('account.operating_realm'), '</span><p>', $realms_config[$CURUSER->GetRealm()]['name'], '</p></li>
					</ul>';
					?>
                
            		<div class="clear"></div>
         		</div>
        	</div>
        	<!-- Main Account info.End -->
        
        	<!-- Main Account menu -->
        	<ul id="accoun_panel_menu">
        
        		<li id="boost">
					<a href="<?php echo $config['BaseURL'], '/index.php?page=boosts'; ?>">
						<span class="wc-account-boost__content">
							<span class="wc-account-boost__title"><?php echo __('account.boost_title'); ?></span>
							<span class="wc-account-boost__sub"><?php echo __('account.boost_sub'); ?></span>
						</span>
						<span class="wc-account-boost__visual" aria-hidden="true">
							<span class="wc-account-boost__glow"></span>
							<span class="wc-account-boost__icon"></span>
						</span>
						<span class="wc-account-boost__arrow" aria-hidden="true"></span>
					</a>
				</li>
        
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=store'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_misc_bag_10_black.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.store'); ?></p>
                      <?php echo __('account.menu.store_desc'); ?>
                     </span>
                    </a>
                </li>
            
                <?php if (warcry_vote_enabled()): ?>
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=vote'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_crate_04.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.vote'); ?></p>
                      <?php echo __('account.menu.vote_desc'); ?>
                     </span>
                    </a>
                </li>
                <?php endif; ?>
            
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=buycoins'; ?>">
                     <div id="icon" style="background-image: url(./template/style/images/misc/coins_icon.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.buy_coins'); ?></p>
                      <?php echo __('account.menu.buy_coins_desc'); ?>
                     </span>
                    </a>
                </li>
            
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=teleporter'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_misc_rune_05.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.teleporter'); ?></p>
                      <?php echo __('account.menu.teleporter_desc'); ?>
                     </span>
                    </a>
                </li>
                
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=unstuck'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_misc_rune_01.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.unstuck'); ?></p>
                      <?php echo __('account.menu.unstuck_desc'); ?>
                     </span>
                    </a>
                </li>           
                
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=itemsets'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_chest_robe_raidpriest_k_01.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.armor_sets'); ?></p>
                      <?php echo __('account.menu.armor_sets_desc'); ?>
                     </span>
                    </a>
                </li>
            
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=levels'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/spell_holy_divineprovidence.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.level_up'); ?></p>
                      <?php echo __('account.menu.level_up_desc'); ?>
                     </span>
                    </a>
                </li>
                
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=purchase_gold'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_misc_coin_02.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.ingame_gold'); ?></p>
                      <?php echo __('account.menu.ingame_gold_desc'); ?>
                     </span>
                    </a>
                </li>
                
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=factionchange'; ?>">
                     <div id="icon" style="background-image:url(./template/style/images/misc/faction_change_icon.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.faction_change'); ?></p>
                      <?php echo __('account.menu.faction_change_desc'); ?>
                     </span>
                    </a>
                </li>
            
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=recustomization'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/race_human_male.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.recustomization'); ?></p>
                      <?php echo __('account.menu.recustomization_desc'); ?>
                     </span>
                    </a>
                </li>
            
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=lottery'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_misc_ticket_tarot_furies.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.lottery'); ?></p>
                      <?php echo __('account.menu.lottery_desc'); ?>
                     </span>
                    </a>
                </li>

            </ul>
            <!-- Main Account menu.End -->
        
        	<!-- Quick account menu -->
	        <ul class="quick_acc_menu">
            	<li class="special"><a href="<?php echo $config['BaseURL'], '/index.php?page=pcode';?>"><?php echo __('account.quick.promotion_codes'); ?><p></p><span></span></a></li>
            	<li><a href="<?php echo $config['BaseURL'], '/index.php?page=support'; ?>"><?php echo __('account.quick.support_tickets'); ?><p></p><span></span></a></li>
            	<?php if ($itemsRefundEnabled): ?><li><a href="<?php echo $config['BaseURL'], '/index.php?page=items_refund'; ?>"><?php echo __('account.quick.refund_items'); ?><p></p><span></span></a></li><?php endif; ?>
	        	<li><a href="<?php echo $config['BaseURL'], '/index.php?page=changepass'; ?>"><?php echo __('account.quick.change_password'); ?><p></p><span></span></a></li>
	            <li><a href="<?php echo $config['BaseURL'], '/index.php?page=changemail'; ?>"><?php echo __('account.quick.change_email'); ?><p></p><span></span></a></li>
	            <li><a href="<?php echo $config['BaseURL'], '/index.php?page=changedname'; ?>"><?php echo __('account.quick.change_display_name'); ?><p></p><span></span></a></li>
                <li><a href="<?php echo $config['BaseURL'], '/index.php?page=acactivity'; ?>"><?php echo __('account.quick.account_activity'); ?><p></p><span></span></a></li>
	            <li><a href="<?php echo $config['BaseURL'], '/index.php?page=sactivity'; ?>"><?php echo __('account.quick.store_activity'); ?><p></p><span></span></a></li>
	            <li><a href="<?php echo $config['BaseURL'], '/index.php?page=cactivity'; ?>"><?php echo __('account.quick.coins_activity'); ?><p></p><span></span></a></li>
	        </ul>
	    	<!-- Quick account menu.End -->
        
        	<div class="clear"></div>
        
     	</div>
	</div>
 
</div>
<?php
}

	$TPL->LoadFooter();
?>
