<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

require_once $config['RootPath'] . '/engine/helpers/site_settings.php';
$homeWelcomeTitle = warcry_site_setting('home_welcome_title', __('home.welcome_default_title'));
$homeWelcomeText = warcry_site_setting('home_welcome_text', __('home.welcome_default_text'));
$warcryModernHome = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();

$homeSocials = array(
	array('key' => 'facebook', 'label' => warcry_site_setting('social_facebook_label', 'Facebook'), 'url' => warcry_site_setting('social_facebook_url', ''), 'enabled' => warcry_site_setting('social_facebook_enabled', '1')),
	array('key' => 'twitter',  'label' => warcry_site_setting('social_twitter_label', 'Twitter'),  'url' => warcry_site_setting('social_twitter_url', ''),  'enabled' => warcry_site_setting('social_twitter_enabled', '1')),
	array('key' => 'youtube',  'label' => warcry_site_setting('social_youtube_label', 'YouTube'),  'url' => warcry_site_setting('social_youtube_url', 'http://www.youtube.com/user/WarcryWoW1'), 'enabled' => warcry_site_setting('social_youtube_enabled', '1')),
);

$TPL->SetParameters(array(
	'title'   => __('home.title'),
	'slider'  => true,
	'topbar'  => true
));
$TPL->LoadHeader();

if ($warcryModernHome)
{
	if ($config['IMPORTANT_NOTICE']['ENABLE'] == true)
	{
		echo '<div class="wc-page-home"><div class="important_notice wc-card"><p>', $config['IMPORTANT_NOTICE']['MESSAGE'], '</p></div>';
	}
	else
	{
		echo '<div class="wc-page-home">';
	}
	?>
	<div class="wc-layout">
		<main class="wc-main-col">
			<div class="main_side">
				<div class="index_news">
					<div class="wc-card wc-card--welcome">
						<div class="wc-card__body wc-card__body--welcome">
							<h1><?php echo htmlspecialchars($homeWelcomeTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
							<p><?php echo nl2br(htmlspecialchars($homeWelcomeText, ENT_QUOTES, 'UTF-8')); ?></p>
						</div>
					</div>

					<div class="wc-card">
						<div class="wc-card__head">
							<h2><?php echo __('home.latest_news'); ?></h2>
							<div class="wc-news-tabs">
								<a href="<?php echo $config['BaseURL']; ?>/index.php?page=news"><?php echo __('home.archived_news'); ?></a>
								<a href="<?php echo $config['BaseURL']; ?>/index.php?page=changelogs"><?php echo __('nav.changelogs'); ?></a>
							</div>
						</div>
						<div class="wc-card__body">
							<?php
							$res = $DB->prepare("SELECT * FROM `news` ORDER BY `id` DESC LIMIT 1;");
							$res->execute();
							if ($res->rowCount() > 0)
							{
								$row = $res->fetch();
								echo '<article class="wc-news-feature">';
								if ($row['image'] != '')
								{
									echo '<div class="wc-news-feature__thumb"><img src="./uploads/news/thumbs/', htmlspecialchars($row['image'], ENT_QUOTES, 'UTF-8'), '" alt=""></div>';
								}
								echo '<div class="wc-news-feature__content">';
								echo '<h3>', stripslashes($row['title']), '</h3>';
								echo '<p class="wc-news-feature__meta">', __('home.by'), ' ', htmlspecialchars($row['authorStr'], ENT_QUOTES, 'UTF-8'), ' — ', $CORE->convertDataTime($row['added']), '</p>';
								echo '<p class="wc-news-feature__text">', stripslashes($row['shortText']), '</p>';
								echo '<a class="wc-link" href="?page=news&id=', (int)$row['id'], '">', __('home.read_more'), '</a>';
								echo '</div></article>';
							}
							unset($res, $row);

							$res = $DB->prepare("SELECT * FROM `news` ORDER BY `id` DESC LIMIT 1, 3;");
							$res->execute();
							if ($res->rowCount() > 0)
							{
								echo '<ul class="wc-news-list">';
								while ($arr = $res->fetch())
								{
									echo '<li><h4><a href="?page=news&id=', (int)$arr['id'], '">', stripslashes($arr['title']), '</a></h4>';
									echo '<p class="wc-news-feature__meta">', __('home.by'), ' ', htmlspecialchars($arr['authorStr'], ENT_QUOTES, 'UTF-8'), ' — ', $CORE->convertDataTime($arr['added']), '</p>';
									echo '<a class="wc-link" href="?page=news&id=', (int)$arr['id'], '">', __('home.read_more'), '</a></li>';
								}
								echo '</ul>';
							}
							unset($res, $arr);
							?>
						</div>
					</div>

					<div class="social-media container">
						<div class="media-buttons-holder">
							<?php
							$printedSocial = false;
							foreach ($homeSocials as $social)
							{
								$label = trim((string)$social['label']);
								$url = trim((string)$social['url']);
								$enabled = (string)$social['enabled'] === '1';
								if (!$enabled || $label === '' || $url === '') { continue; }
								$key = preg_replace('/[^a-z0-9_-]/i', '', (string)$social['key']);
								$printedSocial = true;
								echo '<div class="media-wrapp"><div class="media-button-holder"><div class="', htmlspecialchars($key, ENT_QUOTES, 'UTF-8'), ' media-new-design">';
								echo '<a href="', htmlspecialchars($url, ENT_QUOTES, 'UTF-8'), '" target="_blank" rel="noopener noreferrer"><div class="new-design-left-part"><p class="icon"></p><span>', htmlspecialchars($label, ENT_QUOTES, 'UTF-8'), '</span></div></a></div></div></div>';
							}
							if (!$printedSocial)
							{
								echo '<div class="media-wrapp"><div class="media-button-holder"><div class="youtube media-new-design"><div class="new-design-left-part"><p class="icon"></p><span>', __('home.no_social'), '</span></div></div></div></div>';
							}
							?>
						</div>
						<div class="gradient"></div>
					</div>

					<div class="wc-home-grid-2">
						<div class="home_media">
							<div class="new_trailer wc-card">
								<div class="sub_header wc-card__head">
									<h1><?php echo __('home.new_video'); ?></h1>
									<a href="<?php echo $config['BaseURL']; ?>/index.php?page=all-videos"><?php echo __('home.all_videos'); ?></a>
								</div>
								<div class="new_video_thumb wc-card__body">
								<?php
								$ChooseMovieId = false;
								if (!$ChooseMovieId)
								{
									$res = $DB->query("SELECT `id` FROM `movies` WHERE `status` = 1 ORDER BY `id` DESC LIMIT 1;");
									if ($res->rowCount() > 0)
									{
										$row = $res->fetch();
										$ChooseMovieId = $row['id'];
										unset($row);
									}
									unset($res);
								}
								$res = $DB->prepare("SELECT `id`, `name`, `short_text`, `youtube`, `image`, `dirname` FROM `movies` WHERE `id` = :id AND `status` = 1 LIMIT 1;");
								$res->bindParam(':id', $ChooseMovieId, PDO::PARAM_INT);
								$res->execute();
								if ($res->rowCount() > 0)
								{
									$row = $res->fetch();
									$youtubeId = '';
									if (preg_match('~(?:v=|youtu\.be/|embed/|shorts/|live/)([A-Za-z0-9_-]{6,})~', (string)$row['youtube'], $m)) { $youtubeId = $m[1]; }
									$thumbUrl = ($youtubeId != '') ? 'https://img.youtube.com/vi/' . $youtubeId . '/mqdefault.jpg' : ($config['BaseURL'] . '/uploads/media/movies/' . $row['dirname'] . '/thumbnails/index_' . $row['image']);
									echo '<a title="', htmlspecialchars(stripslashes($row['name']), ENT_QUOTES, 'UTF-8'), '" href="index.php?page=open-video&id=', (int)$row['id'], '">';
									echo '<div class="image-thumb-preview" style="background-image:url(\'', htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8'), '\');"></div>';
									echo '<div class="play-button-small"></div></a>';
								}
								unset($ChooseMovieId, $res);
								?>
								</div>
							</div>
						</div>

						<div class="top_voters wc-card">
							<div class="sub_header wc-card__head">
								<h1><?php echo __('home.top_voters'); ?></h1>
								<h2><?php echo __('home.top_voters_reset'); ?></h2>
							</div>
							<div class="cont_container wc-card__body">
								<ul class="top_voters_list">
								<?php
								$year = date('Y');
								$month = date('n');
								$res = $DB->prepare("SELECT `account`, `counter` FROM `votecounter` WHERE `year` = :year AND `month` = :month ORDER BY `counter` DESC LIMIT 5;");
								$res->bindParam(':year', $year, PDO::PARAM_INT);
								$res->bindParam(':month', $month, PDO::PARAM_INT);
								$res->execute();
								$x = 1;
								while ($arr = $res->fetch())
								{
									$accid = $arr['account'];
									$res2 = $DB->prepare("SELECT `displayName` FROM `account_data` WHERE `id` = :acc LIMIT 1;");
									$res2->bindParam(':acc', $accid, PDO::PARAM_INT);
									$res2->execute();
									$arr2 = $res2->fetch();
									echo '<li><p>', $x, '</p><a href="', $config['BaseURL'], '/index.php?page=profile&uid=', (int)$accid, '">', htmlspecialchars($arr2['displayName'], ENT_QUOTES, 'UTF-8'), '</a><span>', (int)$arr['counter'], ' <i>', __('home.votes'), '</i></span></li>';
									$x++;
									unset($res2, $arr2, $accid);
								}
								unset($res, $x);
								?>
								</ul>
								<div class="gift_box">
									<div class="gift_image"></div>
									<h2><?php echo __('home.top_voters_reward'); ?></h2>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</main>
		<aside class="wc-sidebar-col">
			<?php include $config['RootPath'] . '/template/sidebar.php'; ?>
		</aside>
	</div>
	</div>
	<?php
	$TPL->AddFooterJs('template/js/page.homepage.js');
	$TPL->AddFooterJs('template/js/shadowbox.js');
	$TPL->AddFooterJs('template/js/init.custom.shadowbox.js');
	$TPL->LoadFooter();
	return;
}

/* Legacy LTR home layout */
?>

<div class="content_holder">

<?php
if ($config['IMPORTANT_NOTICE']['ENABLE'] == true)
{
	echo '<div class="important_notice"><p>'. $config['IMPORTANT_NOTICE']['MESSAGE'] .'</p></div>';
}
?>

<div class="main_side">
<div class="index_news">
	<div class="welcome_to_warcry">
		<h1><?php echo htmlspecialchars($homeWelcomeTitle, ENT_QUOTES, 'UTF-8'); ?></h1>
		<p><?php echo nl2br(htmlspecialchars($homeWelcomeText, ENT_QUOTES, 'UTF-8')); ?></p>
	</div>
	<div class="news_container">
		<ul class="header">
			<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=news"><?php echo __('home.archived_news'); ?></a></li>
			<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=changelogs"><?php echo __('nav.changelogs'); ?></a></li>
		</ul>
		<div class="clear"></div>
		<div class="active_latest_news">
			<?php
			$res = $DB->prepare("SELECT * FROM `news` ORDER BY `id` DESC LIMIT 1;");
			$res->execute();
			if ($res->rowCount() > 0)
			{
				$row = $res->fetch();
				echo '<div class="news_thumb_image"><img src="./uploads/news/thumbs/', $row['image'], '" /></div>';
				echo '<div class="news_content"><h1>', stripslashes($row['title']), '</h1>';
				echo '<h4>', __('home.by'), ' <a href="#">', $row['authorStr'], '</a>, ', $CORE->convertDataTime($row['added']), '</h4>';
				echo '<p>', stripslashes($row['shortText']), '</p>';
				echo '<a class="readn_ln" href="?page=news&id=', $row['id'], '">', __('home.read_more'), '</a></div><div class="clear"></div>';
			}
			unset($res, $row);
			?>
		</div>
		<ul class="older_news">
		<?php
		$res = $DB->prepare("SELECT * FROM `news` ORDER BY `id` DESC LIMIT 1, 3;");
		$res->execute();
		while ($arr = $res->fetch())
		{
			echo '<li><h2><a href="?page=news&id=', $arr['id'], '">', stripslashes($arr['title']), '</a></h2>';
			echo '<h4>', __('home.by'), ' <a href="#">', $arr['authorStr'], '</a>, ', $CORE->convertDataTime($arr['added']), '</h4>';
			echo '<div class="line_sep"></div><a class="rm" href="?page=news&id=', $arr['id'], '">', __('home.read_more'), '</a><div class="hover_effect"></div></li>';
		}
		unset($arr, $row);
		?>
		</ul>
	</div>
</div>

<div class="social-media container">
	<div class="media-buttons-holder">
	<?php
	$printedSocial = false;
	foreach ($homeSocials as $social) {
		$label = trim((string)$social['label']);
		$url = trim((string)$social['url']);
		$enabled = (string)$social['enabled'] === '1';
		if (!$enabled || $label === '' || $url === '') { continue; }
		$key = preg_replace('/[^a-z0-9_-]/i', '', (string)$social['key']);
		$printedSocial = true;
		echo '<div class="media-wrapp"><div class="media-button-holder"><div class="' . htmlspecialchars($key, ENT_QUOTES, 'UTF-8') . ' media-new-design">';
		echo '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '" target="_blank" rel="noopener noreferrer">';
		echo '<div class="new-design-left-part"><p class="icon"></p><span>' . htmlspecialchars($label, ENT_QUOTES, 'UTF-8') . '</span></div></a></div></div></div>';
	}
	if (!$printedSocial) {
		echo '<div class="media-wrapp"><div class="media-button-holder"><div class="youtube media-new-design"><div class="new-design-left-part"><p class="icon"></p><span>', __('home.no_social'), '</span></div></div></div></div>';
	}
	?>
	</div>
	<div class="gradient"></div>
</div>

<div class="home_media">
	<div class="new_trailer">
		<div class="sub_header">
			<h1><?php echo __('home.new_video'); ?></h1>
			<a href="<?php echo $config['BaseURL']; ?>/index.php?page=all-videos"><?php echo __('home.all_videos'); ?></a>
			<div class="clear"></div>
		</div>
		<div class="new_video_thumb">
		<?php
		$ChooseMovieId = false;
		if (!$ChooseMovieId) {
			$res = $DB->query("SELECT `id` FROM `movies` WHERE `status` = 1 ORDER BY `id` DESC LIMIT 1;");
			if ($res->rowCount() > 0) { $row = $res->fetch(); $ChooseMovieId = $row['id']; unset($row); }
			unset($res);
		}
		$res = $DB->prepare("SELECT `id`, `name`, `short_text`, `youtube`, `image`, `dirname` FROM `movies` WHERE `id` = :id AND `status` = 1 LIMIT 1;");
		$res->bindParam(':id', $ChooseMovieId, PDO::PARAM_INT);
		$res->execute();
		if ($res->rowCount() > 0) {
			$row = $res->fetch();
			$youtubeId = '';
			if (preg_match('~(?:v=|youtu\.be/|embed/|shorts/|live/)([A-Za-z0-9_-]{6,})~', (string)$row['youtube'], $m)) { $youtubeId = $m[1]; }
			$thumbUrl = ($youtubeId != '') ? 'https://img.youtube.com/vi/' . $youtubeId . '/mqdefault.jpg' : ($config['BaseURL'] . '/uploads/media/movies/' . $row['dirname'] . '/thumbnails/index_' . $row['image']);
			echo '<a title="' . htmlspecialchars(stripslashes($row['name']), ENT_QUOTES, 'UTF-8') . '" href="index.php?page=open-video&id=' . (int)$row['id'] . '">';
			echo '<div class="image-thumb-preview" style="background-image:url(\'' . htmlspecialchars($thumbUrl, ENT_QUOTES, 'UTF-8') . '\');"></div><div class="play-button-small"></div></a>';
		}
		unset($ChooseMovieId, $res);
		?>
		</div>
	</div>
</div>

<div class="top_voters">
	<div class="sub_header"><h1><?php echo __('home.top_voters'); ?></h1><h2><?php echo __('home.top_voters_reset'); ?></h2></div>
	<div class="cont_container">
		<ul class="top_voters_list">
		<?php
		$year = date('Y'); $month = date('n');
		$res = $DB->prepare("SELECT `account`, `counter` FROM `votecounter` WHERE `year` = :year AND `month` = :month ORDER BY `counter` DESC LIMIT 5;");
		$res->bindParam(':year', $year, PDO::PARAM_INT);
		$res->bindParam(':month', $month, PDO::PARAM_INT);
		$res->execute();
		$x = 1;
		while ($arr = $res->fetch()) {
			$accid = $arr['account'];
			$res2 = $DB->prepare("SELECT `displayName` FROM `account_data` WHERE `id` = :acc LIMIT 1;");
			$res2->bindParam(':acc', $accid, PDO::PARAM_INT);
			$res2->execute();
			$arr2 = $res2->fetch();
			echo '<li><p>', $x ,'</p><a href="', $config['BaseURL'], '/index.php?page=profile&uid=', $accid, '">', $arr2['displayName'] ,'</a><span>', $arr['counter'] ,' <i>', __('home.votes'), '</i></span></li>';
			$x++; unset($res2, $arr2, $accid);
		}
		unset($res, $x);
		?>
		</ul>
		<div class="gift_box"><div class="gift_image"></div><h2><?php echo __('home.top_voters_reward'); ?></h2></div>
	</div>
</div>
<div class="clear"></div>
</div>

<?php include $config['RootPath'] . '/template/sidebar.php'; ?>
<div class="clear"></div>
</div>

<div id="fb-root"></div>
<?php
$TPL->AddFooterJs('template/js/page.homepage.js');
$TPL->AddFooterJs('template/js/shadowbox.js');
$TPL->AddFooterJs('template/js/init.custom.shadowbox.js');
$TPL->LoadFooter();
