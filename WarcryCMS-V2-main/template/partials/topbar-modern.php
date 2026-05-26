<?php
if (!defined('init_template'))
{
	header('HTTP/1.0 404 not found');
	exit;
}
$base = rtrim($config['BaseURL'], '/');
?>
<div class="wc-topbar">
	<div class="wc-topbar__inner">
		<form class="wc-search" action="<?php echo $base; ?>/forums/search.php" method="get">
			<input type="search" name="keywords" maxlength="128" placeholder="<?php echo htmlspecialchars(__('search.placeholder'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(__('search.title'), ENT_QUOTES, 'UTF-8'); ?>">
			<button type="submit" class="wc-search__btn" aria-label="<?php echo htmlspecialchars(__('search.title'), ENT_QUOTES, 'UTF-8'); ?>"></button>
		</form>

		<?php if (!$CURUSER->isOnline()): ?>
		<div class="wc-topbar__actions">
			<div class="wc-auth-buttons" role="group" aria-label="<?php echo htmlspecialchars(__('auth.login'), ENT_QUOTES, 'UTF-8'); ?>">
				<a class="wc-auth-btn wc-auth-btn--login" id="login" href="#">
					<span class="wc-auth-btn__title"><?php echo __('auth.login'); ?></span>
					<span class="wc-auth-btn__sub"><?php echo __('auth.login_sub'); ?></span>
				</a>
				<a class="wc-auth-btn wc-auth-btn--register" id="register" href="<?php echo $base; ?>/index.php?page=register">
					<span class="wc-auth-btn__title"><?php echo __('auth.register'); ?></span>
					<span class="wc-auth-btn__sub"><?php echo __('auth.register_sub'); ?></span>
				</a>
			</div>
			<div class="wc-topbar__links">
				<a href="<?php echo $base; ?>/#"><?php echo __('auth.faq'); ?></a>
				<a href="<?php echo $base; ?>/index.php?page=howto&activate=0"><?php echo __('auth.connection_guide'); ?></a>
			</div>
		</div>
		<?php else:
			$RemindVote = true;
			$LastVoted = $CURUSER->getLastVoteTime();
			if ($LastVoted)
			{
				$LastVotedObj = $CORE->getTime(true, $LastVoted);
				$LastVotedObj->add(date_interval_create_from_date_string($config['VOTE']['Cooldown']));
				if ($CORE->getTime() <= $LastVotedObj->format('Y-m-d H:i:s'))
				{
					$RemindVote = false;
				}
			}
			$avatarUrl = ($CURUSER->getAvatar()->type() == AVATAR_TYPE_GALLERY ? './resources/avatars/'.$CURUSER->getAvatar()->string() : $CURUSER->getAvatar()->string());
		?>
		<div class="wc-topbar__user">
			<a class="wc-topbar__avatar" href="<?php echo $base; ?>/index.php?page=avatars" style="background-image:url(<?php echo htmlspecialchars($avatarUrl, ENT_QUOTES, 'UTF-8'); ?>);"></a>
			<div class="wc-topbar__meta">
				<p class="wc-topbar__welcome"><?php echo __('auth.welcome_back', array('name' => '<strong>' . htmlspecialchars($CURUSER->get('displayName'), ENT_QUOTES, 'UTF-8') . '</strong>')); ?></p>
				<p class="wc-topbar__coins">
					<span class="wc-coin wc-coin--gold"><?php echo (int)$CURUSER->get('gold'); ?></span>
					<span class="wc-coin wc-coin--silver"><?php echo (int)$CURUSER->get('silver'); ?></span>
				</p>
			</div>
			<nav class="wc-topbar__menu" aria-label="Account">
				<a href="<?php echo $base; ?>/index.php?page=account"><?php echo __('auth.account'); ?></a>
				<a href="<?php echo $base; ?>/index.php?page=vote"<?php echo ($RemindVote ? ' class="wc-pulse"' : ''); ?>><?php echo __('auth.vote'); ?></a>
				<a href="<?php echo $base; ?>/index.php?page=buycoins"><?php echo __('auth.buy_coins'); ?></a>
				<a href="<?php echo $base; ?>/index.php?page=settings"><?php echo __('auth.settings'); ?></a>
				<a href="<?php echo $base; ?>/logout.php"><?php echo __('auth.logout'); ?></a>
			</nav>
		</div>
		<?php endif; ?>
	</div>
</div>
