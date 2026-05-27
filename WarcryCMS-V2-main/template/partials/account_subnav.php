<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}
if (!function_exists('warcry_vote_enabled'))
{
	require_once $config['RootPath'].'/engine/helpers/account_modules.php';
}
?>
<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=store"><?php echo __('account.nav.store'); ?></a></li>
<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=teleporter"><?php echo __('account.nav.teleporter'); ?></a></li>
<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=buycoins"><?php echo __('account.nav.buy_coins'); ?></a></li>
<?php if (warcry_vote_enabled()): ?>
<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=vote"><?php echo __('account.nav.vote'); ?></a></li>
<?php endif; ?>
<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=pstore"><?php echo __('account.nav.premium_store'); ?></a></li>
<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=unstuck"><?php echo __('account.nav.unstuck'); ?></a></li>
