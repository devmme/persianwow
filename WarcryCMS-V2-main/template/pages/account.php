<?php
if (!defined('init_pages'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();


//Set the title
$TPL->SetTitle(__('account.panel_title'));
//Print the header
$TPL->LoadHeader();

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
						<li id="avatar"><span style="background:url(', ($CURUSER->getAvatar()->type() == AVATAR_TYPE_GALLERY ? './resources/avatars/'.$CURUSER->getAvatar()->string() : $CURUSER->getAvatar()->string()), ') no-repeat; background-size: 100%;"></span><p></p></li>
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
        
        		<li id="boost"><a href="<?php echo $config['BaseURL'], '/index.php?page=boosts'; ?>"><p></p></a></li>
        
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=store'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_misc_bag_10_black.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.store'); ?></p>
                      <?php echo __('account.menu.store_desc'); ?>
                     </span>
                    </a>
                </li>
            
                <li>
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=vote'; ?>">
                     <div id="icon" style="background-image:url(http://wow.zamimg.com/images/wow/icons/large/inv_crate_04.jpg);"></div>
                     <span>
                      <p><?php echo __('account.menu.vote'); ?></p>
                      <?php echo __('account.menu.vote_desc'); ?>
                     </span>
                    </a>
                </li>
            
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
            	<li><a href="<?php echo $config['BaseURL'], '/index.php?page=items_refund'; ?>"><?php echo __('account.quick.refund_items'); ?><p></p><span></span></a></li>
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

	$TPL->LoadFooter();
?>