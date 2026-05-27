<?php
if (!defined('init_template'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

$__warcryDiscourageIndexing = function_exists('warcry_discourage_search_indexing') && warcry_discourage_search_indexing();
if ($__warcryDiscourageIndexing && !headers_sent())
{
	header('X-Robots-Tag: noindex, nofollow', true);
}
?>
<!doctype html>
<html lang="<?php echo htmlspecialchars(warcry_html_lang(), ENT_QUOTES, 'UTF-8'); ?>" dir="<?php echo htmlspecialchars(warcry_html_dir(), ENT_QUOTES, 'UTF-8'); ?>" class="<?php echo htmlspecialchars(warcry_locale_body_class(), ENT_QUOTES, 'UTF-8'); ?>">
<head>
<meta charset="utf-8"/>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;600;700&display=swap" rel="stylesheet">
<?php
// Force all relative template/resources links to resolve from the CMS root.
// This fixes broken forum images/icons when the URL is /forums/search.php,
// /forums/viewforum.php, or any other virtual forum path.
$__warcryBaseHref = rtrim($config['BaseURL'], '/') . '/';
echo '<base href="' . htmlspecialchars($__warcryBaseHref, ENT_QUOTES, 'UTF-8') . '">';
?>
<title><?PHP echo $HeaderTitle; ?></title>
<meta name="google-site-verification" content="rkMFFbCodw-MTlIqBhV6rONSf-0ii1A1VYe21vqUZmg" />
<meta name="author" content="WARCRY WoW">
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="title" content="<?PHP echo $HeaderTitle; ?> page.">
<meta http-equiv="Content-Language" content="<?php echo htmlspecialchars(warcry_html_lang(), ENT_QUOTES, 'UTF-8'); ?>">
<meta name="Description" content="<?php echo htmlspecialchars(__('meta.description'), ENT_QUOTES, 'UTF-8'); ?>">
<meta name="Keywords" content="<?php echo htmlspecialchars(__('meta.keywords'), ENT_QUOTES, 'UTF-8'); ?>">
<meta name="language" content="<?php echo htmlspecialchars(warcry_html_lang(), ENT_QUOTES, 'UTF-8'); ?>">
<meta name="type" content="website">
<meta name="copyright" content="Copyright Warcry CMS 2026">
<meta name="resource-type" content="games">
<meta name="Distribution" content="Global">
<meta name="email" content="webmaster@warcry-wow.com">
<meta name="Charset" content="UTF-8">
<meta name="Rating" content="General">
<meta name="robots" content="<?php echo $__warcryDiscourageIndexing ? 'noindex, nofollow' : 'index, follow'; ?>">
<meta name="Revisit-after" content="7 Days">
<meta name="DC.Creator" content="php">
<meta name="DC.Description" content="<?php echo htmlspecialchars(__('meta.description'), ENT_QUOTES, 'UTF-8'); ?>">
<meta name="DC.Type" content="text"><meta name="DC.Language" content="<?php echo htmlspecialchars(warcry_html_lang(), ENT_QUOTES, 'UTF-8'); ?>">
<meta name="DC.Rights" content="(c) warcry-wow.com all rights reserved.">
<?php
$__warcryFaviconPath = function_exists('warcry_site_favicon_path') ? warcry_site_favicon_path() : 'template/style/images/favicon.ico';
$__warcryFaviconType = function_exists('warcry_site_favicon_type') ? warcry_site_favicon_type($__warcryFaviconPath) : 'image/x-icon';
$__warcryFaviconHref = preg_match('~^https?://~i', $__warcryFaviconPath)
	? $__warcryFaviconPath
	: rtrim($config['BaseURL'], '/') . '/' . $__warcryFaviconPath;
?>
<link href="<?php echo htmlspecialchars($__warcryFaviconHref, ENT_QUOTES, 'UTF-8'); ?>" rel="icon" type="<?php echo htmlspecialchars($__warcryFaviconType, ENT_QUOTES, 'UTF-8'); ?>"/>

<?php
//Load diferrent CSS Groups
if (defined('is_forums'))
{
	//Forum CSS Files
	$TPL->AddCSS('template/forums/style/main.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/forums/style/form.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/forums/style/post_topic.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/bbcode-default.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/loginbox.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/shadowbox.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/technical.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/alert-box.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/IndexSlider.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/radio-checkbox.css', false, RESOURCE_LOAD_PRIO_HIGH);
	if (function_exists('warcry_use_modern_theme') && warcry_use_modern_theme())
	{
		$TPL->AddCSS('template/style/warcry-theme.css?v=29', false, RESOURCE_LOAD_PRIO_LOW);
	}
	elseif (warcry_is_rtl())
	{
		$TPL->AddCSS('template/style/rtl.css', false, RESOURCE_LOAD_PRIO_HIGH);
		if (warcry_html_lang() === 'fa')
		{
			$TPL->AddCSS('template/style/locale-fa.css', false, RESOURCE_LOAD_PRIO_HIGH);
		}
	}
}
else
{
	##########################################
	## Website CSS Files
	#
	# Common Styles
	$TPL->AddCSS('template/style/fonts.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/style.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/technical.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/select.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/forms.css', false, RESOURCE_LOAD_PRIO_HIGH);
	# Misc
	$TPL->AddCSS('template/style/home.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/video-js-new-vision.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/shadowbox.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/pages-background.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/bbcode-default.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/quick-menu.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/IndexSlider.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/account_panel.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/loginbox.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/alert-box.css', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddCSS('template/style/radio-checkbox.css', false, RESOURCE_LOAD_PRIO_HIGH);
	if (function_exists('warcry_use_modern_theme') && warcry_use_modern_theme())
	{
		$TPL->AddCSS('template/style/warcry-theme.css?v=29', false, RESOURCE_LOAD_PRIO_LOW);
	}
	elseif (warcry_is_rtl())
	{
		$TPL->AddCSS('template/style/rtl.css', false, RESOURCE_LOAD_PRIO_HIGH);
		if (warcry_html_lang() === 'fa')
		{
			$TPL->AddCSS('template/style/locale-fa.css', false, RESOURCE_LOAD_PRIO_HIGH);
		}
	}
}

//Load css files requested by the page
$TPL->PrintCSS();

//Global Javascript variables
echo '
<script type="text/javascript" language="javascript">
	var $BaseURL = \'', $config['BaseURL'], '\';
	var $WOWDBURL = \'', $config['WoWDB_URL'], '\';
	var $TIMEZONE = \'', $config['TimeZone'], '\';
	var $TIMEZONEOFFSET = \'', $config['TimeZoneOffset'], '\';
	var $CURUSER = { isOnline: ', ($CURUSER->isOnline() ? 'true' : 'false'), ' };
	var $LoginBox = { isLoaded: false };
	var $LANG = ', json_encode(warcry_lang_js(), JSON_UNESCAPED_UNICODE), ';
	var $SocialButtons = {
		facebook: {
			appId: "', $config['FACEBOOK']['appId'],'",
			pageURL: "', $config['FACEBOOK']['pageURL'], '",
			text: "', $config['FACEBOOK']['liked_text'], '",
			status: ', ($CURUSER->isOnline() ? $CURUSER->getSocial(APP_FACEBOOK) : 'false'), ',
		},
		twitter: {
			page: "', $config['TWITTER']['page'], '",
			text: "', $config['TWITTER']['following_text'], '",
			status: ', ($CURUSER->isOnline() ? $CURUSER->getSocial(APP_TWITTER) : 'false'), ',
		},
	};
	var _gaq = _gaq || [];
	_gaq.push([\'_setAccount\', \'UA-34493960-1\']);
	_gaq.push([\'_trackPageview\']);
	(function()
	{
		var ga = document.createElement(\'script\');
		ga.type = \'text/javascript\';
		ga.async = true;
		ga.src = (\'https:\' == document.location.protocol ? \'https://ssl\' : \'http://www\') + \'.google-analytics.com/ga.js\';
		var s = document.getElementsByTagName(\'script\')[0]; s.parentNode.insertBefore(ga, s);
	})();
</script>';

//Load diferrent JS Groups
if (defined('is_forums'))
{
	//Add default header javascripts for the Forums
	$TPL->AddHeaderJs('template/js/jquery-1.7.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/custom.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/forums/js/base.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/alertbox.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/jquery.cycle.all.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/jquery.easing.1.3.js', false, RESOURCE_LOAD_PRIO_HIGH);
}
else
{
	//Add default header javascripts for the website
	$TPL->AddHeaderJs('template/js/jquery-1.7.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/custom.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/alertbox.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/jquery.cycle.all.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/jquery.easing.1.3.js', false, RESOURCE_LOAD_PRIO_HIGH);
	$TPL->AddHeaderJs('template/js/video.bg.js', false, RESOURCE_LOAD_PRIO_HIGH);
}

//Load js files requested by the page
$TPL->PrintHeaderJavascripts();

?>

<style type="text/css">
	#warcry-slider.slider {
		position: relative;
		width: 100%;
		height: 394px;
		overflow: hidden;
		background: #050505;
	}
	#warcry-slider .warcry-bg-slide {
		position: absolute;
		top: 0;
		left: 0;
		width: 100%;
		height: 394px;
		background-repeat: no-repeat;
		background-position: center top;
		background-size: cover;
		opacity: 0;
		transition: opacity 1000ms ease-in-out;
	}
	#warcry-slider .warcry-bg-slide.active { opacity: 1; }
	#IndexTextFader {
		position: absolute;
		left: 0;
		top: 165px;
		width: 100%;
		height: 152px;
		z-index: 3;
		overflow: hidden;
		pointer-events: none;
	}
	#IndexTextFader img {
		position: absolute;
		top: 0;
		left: 50%;
		transform: translateX(-50%);
		display: block;
		opacity: 0;
		transition: opacity 800ms ease-in-out;
	}
	#IndexTextFader img.active { opacity: 1; }
</style>
</head>
<?php $warcryModernTheme = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme(); ?>
<body class="<?php echo htmlspecialchars(warcry_locale_body_class() . ($warcryModernTheme ? ' warcry-modern' : ''), ENT_QUOTES, 'UTF-8'); ?>">
 <center>

 <!--HEADER-->
 <div id="header" align="center">
   <div class="holder wc-header-bar">
    	<?php
			$wcLogoLabel = warcry_site_setting('site_name', warcry_site_setting('site_brand_name', 'Warcry'));
			$wcLogoPath = function_exists('warcry_site_logo_path') ? warcry_site_logo_path() : '';
			if (!function_exists('warcry_forums_enabled'))
			{
				require_once $config['RootPath'].'/engine/helpers/account_modules.php';
			}
			$wcForumsEnabled = warcry_forums_enabled();
		?>
		<?php if ($warcryModernTheme): ?>
			<?php include $config['RootPath'] . '/template/partials/header-nav-modern.php'; ?>
		<?php else: ?>
    	<a href="./" class="logo wc-header-bar__logo<?php echo ($wcLogoPath !== '' ? ' wc-header-bar__logo--custom' : ''); ?>" aria-label="<?php echo htmlspecialchars($wcLogoLabel, ENT_QUOTES, 'UTF-8'); ?>">
				<?php if ($wcLogoPath !== ''): ?>
					<img class="wc-logo__img" src="<?php echo htmlspecialchars($wcLogoPath, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($wcLogoLabel, ENT_QUOTES, 'UTF-8'); ?>">
				<?php else: ?>
					<p></p>
				<?php endif; ?>
		</a>
        <ul class="top-navigation">
        	<li><a id="home" href="<?php echo $config['BaseURL']; ?>/index.php?page=home"><span class="nav-text"><?php echo __('nav.home'); ?></span><p></p></a></li>
            <?php if ($wcForumsEnabled): ?><li><a id="forums" href="<?php echo $config['BaseURL']; ?>/forums.php"><span class="nav-text"><?php echo __('nav.forums'); ?></span><p></p></a></li><?php endif; ?>
             <li id="support">
                <span class="nav-text"><?php echo __('nav.support'); ?></span><p></p>
                	<div class="nddm-holder" align="center">
		                <div class="navi-dropdown">
	                    	<p id="arrow"></p>
                            <span><a href="<?php echo $config['BaseURL']; ?>/index.php?page=howto"><?php echo __('nav.howto'); ?></a></span>
                            <?php if ($wcForumsEnabled): ?><span><a href="<?php echo $config['BaseURL']; ?>/forums/viewforum.php?f=52"><?php echo __('nav.support'); ?></a></span><?php endif; ?>
                            <span><a href="<?php echo $config['BaseURL']; ?>/index.php?page=terms-of-use"><?php echo __('nav.terms'); ?></a></span>
                            <span><a href="<?php echo $config['BaseURL']; ?>/index.php?page=rules"><?php echo __('nav.rules'); ?></a></span>
		                </div>
                    </div>
             </li>
            <li>
            	<a id="features" href="<?php echo $config['BaseURL']; ?>/index.php?page=features"><span class="nav-text"><?php echo __('nav.features'); ?></span><p></p></a>
                	<div class="nddm-holder features" align="center">
		                <div class="navi-dropdown">
	                    	<p id="arrow"></p>
                            <span><a href="<?php echo $config['BaseURL']; ?>/index.php?page=downloads"><?php echo __('nav.downloads'); ?></a></span>
                            <span><a href="<?php echo $config['BaseURL']; ?>/index.php?page=bugtracker"><?php echo __('nav.bugtracker'); ?></a></span>
                            <span><a href="<?php echo $config['BaseURL']; ?>/index.php?page=changelogs"><?php echo __('nav.changelogs'); ?></a></span>
		                </div>
                    </div>
            </li>
            <li>
            	<a id="media" href="<?php echo $config['BaseURL']; ?>/index.php?page=media"><span class="nav-text"><?php echo __('nav.media'); ?></span><p></p></a>
                	<div class="nddm-holder media" align="center">
		                <div class="navi-dropdown">
	                    	<p id="arrow"></p>
                            <span><a href="<?php echo $config['BaseURL']; ?>/index.php?page=all-wallpapers"><?php echo __('nav.wallpapers'); ?></a></span>
                            <span><a href="<?php echo $config['BaseURL']; ?>/index.php?page=all-videos"><?php echo __('nav.videos'); ?></a></span>
		                </div>
                    </div>
            </li>
            <li><a id="goal" href="<?php echo $config['BaseURL']; ?>/index.php?page=armory"><span class="nav-text"><?php echo __('nav.armory'); ?></span><p></p></a></li>
        </ul>
		<?php endif; ?>
   </div>
 </div>
 <!--HEADER.End-->
 


	<?php
	//We use image slider for the forums
	if (defined('is_forums'))
	{
		echo '
		<div class="sub_head_image" align="center">
		
			<!-- TextSlider -->
			<script type="text/javascript">
				$(function() {
					$("#IndexTextFader img").css({
						opacity: 0
					});
					setTimeout(function() {
						$("#IndexTextFader").cycle({
						random: 1,
						delay: -6000
					});
					$("#IndexTextFader img").css({
						opacity: 0
					});
					}, 1000);
				}); 
			</script>
			<div class="ForumsTextFader" id="IndexTextFader">
				<img src="\' . rtrim($config[\'BaseURL\'], \'/\') . \'/template/style/images/IndexSlider/boosts.png" style="opacity:0;"/>
				<img src="\' . rtrim($config[\'BaseURL\'], \'/\') . \'/template/style/images/IndexSlider/icc.png" style="opacity:0;"/>
				<img src="\' . rtrim($config[\'BaseURL\'], \'/\') . \'/template/style/images/IndexSlider/teleporter.png" style="opacity:0;"/>
				<img src="\' . rtrim($config[\'BaseURL\'], \'/\') . \'/template/style/images/IndexSlider/voters.png" style="opacity:0;"/>
				<img src="\' . rtrim($config[\'BaseURL\'], \'/\') . \'/template/style/images/IndexSlider/xprate.png" style="opacity:0;"/>
			</div>
			<!-- TextSlider.End -->';
			
			//Select random image
			$HeaderImages = array(
				'template/forums/style/header-images/lichking.jpg',
				'template/forums/style/header-images/nedruid.jpg',
				'template/forums/style/header-images/garrosh.jpg',
				'template/forums/style/header-images/sylva.jpg',
				'template/forums/style/header-images/lock.jpg'
			);
			
			echo '
			<div class="random_image" style="background-image:url(', $HeaderImages[rand(0, count($HeaderImages) - 1)], ');"></div>
		</div>';
	}
	else
	{
		if ($TPL->GetParameter('slider'))
		{
			echo '
			<!-- Index Text Fader + Image Slider -->
			<div class="slider" id="warcry-slider" align="center">
				<div class="warcry-bg-slide active" style="background-image:url(' . rtrim($config['BaseURL'], '/') . '/template/style/images/IndexSlider/test.png);"></div>
				<div class="warcry-bg-slide" style="background-image:url(' . rtrim($config['BaseURL'], '/') . '/template/style/images/IndexSlider/test2.png);"></div>

				<div id="IndexTextFader">
					<img class="active" src="' . rtrim($config['BaseURL'], '/') . '/template/style/images/IndexSlider/_BACKUP/boosts.png" alt="Character Boosts"/>
					<img src="' . rtrim($config['BaseURL'], '/') . '/template/style/images/IndexSlider/_BACKUP/icc.png" alt="Icecrown Citadel"/>
					<img src="' . rtrim($config['BaseURL'], '/') . '/template/style/images/IndexSlider/_BACKUP/teleporter.png" alt="Teleporter"/>
					<img src="' . rtrim($config['BaseURL'], '/') . '/template/style/images/IndexSlider/_BACKUP/voters.png" alt="Top Voters"/>
					<img src="' . rtrim($config['BaseURL'], '/') . '/template/style/images/IndexSlider/_BACKUP/xprate.png" alt="XP Rate Changer"/>
				</div>
			</div>

			<script type="text/javascript">
				$(function() {
					function rotateWarcryItems(selector, interval) {
						var $items = $(selector);
						if (!$items.length) { return; }

						var current = 0;
						$items.removeClass("active").eq(0).addClass("active");

						if ($items.length < 2) { return; }

						setInterval(function() {
							$items.eq(current).removeClass("active");
							current = (current + 1) % $items.length;
							$items.eq(current).addClass("active");
						}, interval);
					}

					// Main background slider: 2 images, every 10 seconds
					rotateWarcryItems("#warcry-slider .warcry-bg-slide", 10000);

					// Text fader: 5 text images, every 5 seconds
					rotateWarcryItems("#IndexTextFader img", 5000);
				});
			</script>
			<!-- Index Slider.End -->';
		}
		else
		{
			echo '
			<div class="sub_head_image" align="center">
				<div style="background-image:url(\' . rtrim($config[\'BaseURL\'], \'/\') . \'/template/style/images/header-images/sub_image_1.jpg);"></div><!-- Random image -->
			</div>';
		}
	}
	?>
    
</div>

<!-- BODY-->
<div class="main_b_holder" align="center">

<?php
//if there is to be Top Bar
if ($TPL->GetParameter('topbar'))
{
	if (!empty($warcryModernTheme))
	{
		require $config['RootPath'] . '/template/partials/topbar-modern.php';
	}
	else
	{
	echo '	
	<!-- Membership Sh!t! -->
	<div class="membership-holder">
  		<div class="membership-bar">
         		 
';
	if (!function_exists('warcry_forums_enabled'))
	{
		require_once $config['RootPath'].'/engine/helpers/account_modules.php';
	}
	$wcForumsEnabledTopbar = warcry_forums_enabled();
	echo '
         	<div class="search">';
	if ($wcForumsEnabledTopbar)
	{
		echo '
				<form action="', $config['BaseURL'], '/forums/search.php" method="get" id="search">
			  		<input type="text" name="keywords" maxlength="128" title="', htmlspecialchars(__('search.title'), ENT_QUOTES, 'UTF-8'), '" placeholder="', htmlspecialchars(__('search.placeholder'), ENT_QUOTES, 'UTF-8'), '"><input type="submit" value="">
				</form>';
	}
	echo '
			</div>';
             			
			if (!$CURUSER->isOnline())
			{
				//not logged in
				echo '
            	<!--Not logged-->
            	<div class="member-side-left">
	       			<ul class="not-logged-menu">
             			<li class="login-home"><a id="login" href="#"><span class="btn-text">', __('auth.login'), '</span><span class="btn-sub">', __('auth.login_sub'), '</span><p></p><span></span></a></li>
                    	<li class="register-home"><a id="register" href="', $config['BaseURL'], '/index.php?page=register"><span class="btn-text">', __('auth.register'), '</span><span class="btn-sub">', __('auth.register_sub'), '</span><p></p><span></span></a></li>
    	   			</ul>
             		<div class="bonus-m-links">
           				<a href="', $config['BaseURL'], '/#">', __('auth.faq'), '</a>
                   		<a href="', $config['BaseURL'], '/index.php?page=howto&activate=0">', __('auth.connection_guide'), '</a>
              		</div>
            	</div>
           	 	<!--Not logged.End-->';
			}
            else
			{
				if (!function_exists('warcry_vote_enabled'))
				{
					require_once $config['RootPath'].'/engine/helpers/account_modules.php';
				}
				$wcVoteEnabled = warcry_vote_enabled();
				$RemindVote = false;
				if ($wcVoteEnabled)
				{
					$LastVoted = $CURUSER->getLastVoteTime();
					if ($LastVoted)
					{
						$LastVotedObj = $CORE->getTime(true, $LastVoted);
						$LastVotedObj->add(date_interval_create_from_date_string($config['VOTE']['Cooldown']));
						$CooldownExpires = $LastVotedObj->format('Y-m-d H:i:s');
						$RemindVote = ($CORE->getTime() > $CooldownExpires);
					}
					else
					{
						$RemindVote = true;
					}
				}

				$wcVoteMenuItem = '';
				if ($wcVoteEnabled)
				{
					$wcVoteMenuItem = '<li><a id="vote" href="'.$config['BaseURL'].'/index.php?page=vote"><span class="menu-label">'.htmlspecialchars(__('auth.vote'), ENT_QUOTES, 'UTF-8').'</span><span class="sprite"></span><p></p></a></li>';
				}

				echo '           
            	<!-- Logged In -->
     			<div class="logged_in_bar member-side-left">
       				<div class="avatar"><span></span><a href="', $config['BaseURL'], '/index.php?page=avatars" style="background-image:url(', ($CURUSER->getAvatar()->type() == AVATAR_TYPE_GALLERY ? './resources/avatars/'.$CURUSER->getAvatar()->string() : $CURUSER->getAvatar()->string()), '); background-size: 100%;"></a></div>
       
       				<div class="info">
         				<p>', __('auth.welcome_back', array('name' => '<font color="#e9ac35">' . htmlspecialchars($CURUSER->get('displayName'), ENT_QUOTES, 'UTF-8') . '</font>')), '</p>
         				<div class="coints">
          				<span id="gold_c"><div></div>', $CURUSER->get('gold'), ',</span>
          				<span id="silver_c"><div></div>', $CURUSER->get('silver'), '</span>
         				</div>
       				</div>
       
       				<ul class="acc-menu">
         				<li><a id="acc-panel" href="', $config['BaseURL'], '/index.php?page=account"><span class="menu-label">', htmlspecialchars(__('auth.account'), ENT_QUOTES, 'UTF-8'), '</span><span class="sprite"></span><p></p></a></li>',
						($RemindVote ? '<li class="not-voted-yet-effect"><div></div></li>' : ''),
         				$wcVoteMenuItem,
         				'<li><a id="buy-coins" href="', $config['BaseURL'], '/index.php?page=buycoins"><span class="menu-label">', htmlspecialchars(__('auth.buy_coins'), ENT_QUOTES, 'UTF-8'), '</span><span class="sprite"></span><p></p></a></li>
         				<li><a id="store" href="', $config['BaseURL'], '/index.php?page=settings"><span class="menu-label">', htmlspecialchars(__('auth.settings'), ENT_QUOTES, 'UTF-8'), '</span><span class="sprite"></span><p></p></a></li>
         				<li><a id="logout" href="', $config['BaseURL'], '/logout.php"><span class="menu-label">', htmlspecialchars(__('auth.logout'), ENT_QUOTES, 'UTF-8'), '</span><span class="sprite"></span><p></p></a></li>
       				</ul>
            	</div>
            	<!-- Logged In.End -->';
			}
  		
		echo '
		</div>
	</div>
	<!-- Membership Sh!t.End -->';
	}
}
else
{
 	echo '<div class="space-fix"></div>';
}

?>

 <div class="sec_b_holder" align="center">
  <div id="body" align="left">
   <!-- BODY Content start here -->
   