<?php
if (!defined('init_template'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$base = rtrim($config['BaseURL'], '/');
$navLabel = function_exists('__') ? __('nav.menu_label') : 'Main navigation';
require_once $config['RootPath'].'/engine/helpers/account_modules.php';
$wcForumsEnabled = warcry_forums_enabled();

if (!isset($wcLogoLabel))
{
	$wcLogoLabel = warcry_site_setting('site_name', warcry_site_setting('site_brand_name', 'Warcry'));
}
if (!isset($wcLogoPath))
{
	$wcLogoPath = function_exists('warcry_site_logo_path') ? warcry_site_logo_path() : '';
}
?>
<nav class="wc-nav" aria-label="<?php echo htmlspecialchars($navLabel, ENT_QUOTES, 'UTF-8'); ?>">
	<a href="./" class="logo wc-nav__logo wc-header-bar__logo" aria-label="<?php echo htmlspecialchars($wcLogoLabel, ENT_QUOTES, 'UTF-8'); ?>">
		<?php if ($wcLogoPath !== ''): ?>
			<img class="wc-logo__img" src="<?php echo htmlspecialchars($wcLogoPath, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($wcLogoLabel, ENT_QUOTES, 'UTF-8'); ?>">
		<?php else: ?>
			<?php
			$wcBrand = strtoupper(preg_replace('/[^A-Za-z]/', '', warcry_site_setting('site_name', warcry_site_setting('site_brand_name', 'WARCRY'))));
			if ($wcBrand === '') { $wcBrand = 'WARCRY'; }
			echo '<span class="wc-logo__brand" dir="ltr">';
			$wcLen = strlen($wcBrand);
			for ($wcI = 0; $wcI < $wcLen; $wcI++)
			{
				$wcCh = $wcBrand[$wcI];
				$wcCls = ($wcCh === 'C') ? 'wc-logo__c' : 'wc-logo__part';
				echo '<span class="', $wcCls, '">', htmlspecialchars($wcCh, ENT_QUOTES, 'UTF-8'), '</span>';
			}
			echo '</span>';
			?>
		<?php endif; ?>
	</a>
	<ul class="wc-nav__list">
		<li class="wc-nav__item">
			<a class="wc-nav__link" href="<?php echo $base; ?>/index.php?page=home"><?php echo __('nav.home'); ?></a>
		</li>
		<?php if ($wcForumsEnabled): ?>
		<li class="wc-nav__item">
			<a class="wc-nav__link" href="<?php echo $base; ?>/forums.php"><?php echo __('nav.forums'); ?></a>
		</li>
		<?php endif; ?>
		<li class="wc-nav__item wc-nav__item--has-sub">
			<button type="button" class="wc-nav__link wc-nav__trigger" aria-expanded="false" aria-haspopup="true">
				<?php echo __('nav.support'); ?>
				<span class="wc-nav__chevron" aria-hidden="true"></span>
			</button>
			<ul class="wc-nav__sub">
				<li><a href="<?php echo $base; ?>/index.php?page=howto"><?php echo __('nav.howto'); ?></a></li>
				<?php if ($wcForumsEnabled): ?><li><a href="<?php echo $base; ?>/forums/viewforum.php?f=52"><?php echo __('nav.support'); ?></a></li><?php endif; ?>
				<li><a href="<?php echo $base; ?>/index.php?page=terms-of-use"><?php echo __('nav.terms'); ?></a></li>
				<li><a href="<?php echo $base; ?>/index.php?page=rules"><?php echo __('nav.rules'); ?></a></li>
			</ul>
		</li>
		<li class="wc-nav__item wc-nav__item--has-sub">
			<a class="wc-nav__link" href="<?php echo $base; ?>/index.php?page=features"><?php echo __('nav.features'); ?></a>
			<ul class="wc-nav__sub">
				<li><a href="<?php echo $base; ?>/index.php?page=downloads"><?php echo __('nav.downloads'); ?></a></li>
				<li><a href="<?php echo $base; ?>/index.php?page=bugtracker"><?php echo __('nav.bugtracker'); ?></a></li>
				<li><a href="<?php echo $base; ?>/index.php?page=changelogs"><?php echo __('nav.changelogs'); ?></a></li>
			</ul>
		</li>
		<li class="wc-nav__item wc-nav__item--has-sub">
			<a class="wc-nav__link" href="<?php echo $base; ?>/index.php?page=media"><?php echo __('nav.media'); ?></a>
			<ul class="wc-nav__sub">
				<li><a href="<?php echo $base; ?>/index.php?page=all-wallpapers"><?php echo __('nav.wallpapers'); ?></a></li>
				<li><a href="<?php echo $base; ?>/index.php?page=all-videos"><?php echo __('nav.videos'); ?></a></li>
			</ul>
		</li>
		<li class="wc-nav__item">
			<a class="wc-nav__link" href="<?php echo $base; ?>/index.php?page=armory"><?php echo __('nav.armory'); ?></a>
		</li>
	</ul>
</nav>
