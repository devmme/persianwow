<?php
if (!defined('init_pages'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}
require_once $config['RootPath'] . '/engine/helpers/site_settings.php';
require_once $config['RootPath'] . '/engine/helpers/account_modules.php';
$wcForumsEnabled = warcry_forums_enabled();

?>

<!-- Sidebar -->
<div class="sidebar">
	
    <!-- Banners -->
    	<div class="banners wc-sidebar-banners">
        	<?php if ($wcForumsEnabled): ?>
        	<a href="<?php echo $config['BaseURL']; ?>/forums.php?page=forum&id=15" id="support" class="wc-sidebar-banner wc-sidebar-banner--help">
				<span class="wc-sidebar-banner__icon" aria-hidden="true"></span>
				<span class="wc-sidebar-banner__content">
					<span class="wc-sidebar-banner__title"><?php echo __('sidebar.help_title'); ?></span>
					<span class="wc-sidebar-banner__sub"><?php echo __('sidebar.help_sub'); ?></span>
				</span>
			</a>
			<?php endif; ?>
            <a href="<?php echo $config['BaseURL']; ?>/index.php?page=downloads#launcher" id="launcher_dw" class="wc-sidebar-banner wc-sidebar-banner--download">
				<span class="wc-sidebar-banner__icon" aria-hidden="true"></span>
				<span class="wc-sidebar-banner__content">
					<span class="wc-sidebar-banner__title"><?php echo __('sidebar.download_title'); ?></span>
					<span class="wc-sidebar-banner__sub"><?php echo __('sidebar.download_sub'); ?></span>
				</span>
			</a>
        </div>
    <!-- Banners . End -->

    <!-- REALMLIST -->
        <div class="realmlist container">
            <div class="light_normal">
            	<?php echo __('sidebar.realmlist'); ?> <font color="#6a5e4f"><?php echo htmlspecialchars(function_exists('warcry_site_setting') ? warcry_site_setting('realmlist', 'logon.project-reborn.com') : 'logon.project-reborn.com'); ?></font>
            </div>
        </div>
    <!-- REALMLIST.End -->

  
  	<div class="index-status-container">

		<?php
        if (isset($realms_config))
        {
            foreach ($realms_config as $id => $data)
            {
                echo '<!-- REALM -->
                    <div class="realm_st">
                        <a href="index.php?page=realm-details&id=', $id, '">
                            <div class="realmst_head">
                                <div class="realm_name">
                                    <span id="realm-status-', $id, '">
                                        <script>
                                            $(function()
                                            {
                                                WarcryQueue(\'onload\').add(function()
                                                {
                                                    updateRealmStatus(', $id, ');
                                                });
                                            });
                                        </script>
                                    </span>
                                    ', htmlspecialchars(function_exists('warcry_sidebar_label') ? warcry_sidebar_label('name', $data['name']) : $data['name'], ENT_QUOTES, 'UTF-8'), '
                                </div>
                                <p class="realm-desc">', htmlspecialchars(function_exists('warcry_sidebar_label') ? warcry_sidebar_label('type', $data['descr']) : $data['descr'], ENT_QUOTES, 'UTF-8'), '</p>
                            </div>
                        </a>
                    </div>
                <!-- REALM.End -->';
                
                unset($count, $stats);
            }
            unset($id, $data);
        }
        ?>
    	
        <script>
			//Update the teamspeak server status
			$(function()
			{
				WarcryQueue('onload').add(function()
				{
					updateTeamspeakStatus();
				});
			});
		</script>
        
    	<div class="ts-status">
        	<?php if ($wcForumsEnabled): ?><a href="<?php echo $config['BaseURL']; ?>/forums.php" target="_blank" id="download-ts"><?php echo __('sidebar.visit_forums'); ?></a><?php endif; ?>
            <a href="https://discord.gg/RcBduqxGG5" target="_blank" id="download-ts"><?php echo __('sidebar.discord'); ?></a>
            <a href="<?php echo $config['BaseURL']; ?>/index.php?page=howto&activate=1" id="download-htc"><?php echo __('sidebar.guides'); ?></a>
        </div>
        
       	<div class="logon-status">
        	<div id="logon-status">
            	<script>
				$(function()
				{
					WarcryQueue('onload').add(function()
					{
						updateLogonStatus();
					});
				});
				</script>
            	<h3><?php echo __('sidebar.logon_status'); ?> <br /><p class="status" id="logon-status2"><?php echo __('status.unknown'); ?></p></h3>
                <!--<p>2 days 2 hours 52 min Uptime</p>-->
            </div>
            <div id="server-time">
            	<script>
					ServerTimeCloack();
				</script>
            	<span><?php echo __('sidebar.server_time'); ?></span>
                <p id="server-time-cloack">00:00:00</p>
            </div>
        </div>
    </div>

    <div class="spotlight">
    	
        <?php
		
		if (!$CORE->isLoaded_CoreModule('articles.base'))
			$CORE->load_CoreModule('articles.base');
		
		$ArticlesLimit = 10;
		
		//Get the articles
		$res = $DB->prepare("SELECT `id`, `title`, `short_text`, `views`, `added`, `image` FROM `articles` ORDER BY `id` DESC LIMIT :limit;");
		$res->bindParam(':limit', $ArticlesLimit, PDO::PARAM_INT);
		$res->execute();
		
		if ($res->rowCount() > 0)
		{
			echo '
			<div class="sub_header">
				<h1>', __('sidebar.spotlight'), '</h1>
			</div>
    
			<div class="blueberry">
				<ul class="slides">';
				
				$First = true;
				while ($arr = $res->fetch())
				{
					echo '
					<li', ($First ? ' style="position: relative"' : ' style="display: none"'), '>
						', ($arr['image'] != '' ? '<img src="./uploads/articles/'.$arr['image'].'" />' : ''), '
						<h1><a href="', $config['BaseURL'], '/index.php?page=article&id=', $arr['id'], '">', $arr['title'], '</a></h1>
						<h4>', date('d M, Y', strtotime($arr['added'])), ' | ', $arr['views'], ' ', __('sidebar.views'), ' | ', Articles::getCommentsCount($arr['id']), ' ', __('sidebar.comments'), '</h4>
						<p>', htmlspecialchars(stripslashes($arr['short_text'])), '</p>
					</li>';
					
					if ($First)
						$First = false;
				}
				unset($arr, $First);
				
				echo '
				</ul>
				
				<!-- Optional, see options below -->
				<ul class="pager">';
					
					//Set the buttons for the slides
					for ($i = 0; $i < $res->rowCount(); $i++)
						echo '<li><a href="#"><span></span></a></li>';
				
				echo '
				</ul>
				<!-- Optional, see options below -->
				
			</div>';
			
			//Initialize Blueberry only if we have more then one article
			if ($res->rowCount() > 1)
			{
				echo '
				<script>
					$(window).load(function()
					{
						$(\'.blueberry\').blueberry();
					});
				</script>';
			}
		}
		unset($res, $ArticlesLimit);
		
		?>
        
	</div>
    
</div>

<?php
$TPL->AddFooterJs('template/js/jquery.blueberry.js');
?>

<!-- Sidebar.End -->