<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

$warcryModernChangepass = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];

$TPL->SetTitle(__('account.quick.change_password'));

if ($warcryModernChangepass)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-changepass.css', false, RESOURCE_LOAD_PRIO_LOW);
	$TPL->AddJS('template/js/page.changepass.js', false, RESOURCE_LOAD_PRIO_LOW);
}

$TPL->LoadHeader();

if ($warcryModernChangepass)
{
?>
<div class="content_holder">
	<div class="wc-page-changepass">

		<div class="wc-changepass-intro">
			<h1 class="wc-changepass-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-changepass-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('changepass');
		$success = $ERRORS->successPrint('changepass');
		if ($error || $success):
		?>
		<div class="wc-changepass-alerts">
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

		<div class="wc-changepass-layout">
			<div class="wc-changepass-main">
				<div class="wc-changepass-card">
					<header class="wc-changepass-card__head">
						<h2><?php echo __('account.quick.change_password'); ?></h2>
						<p><?php echo __('changepass.lead'); ?></p>
					</header>

					<div class="wc-changepass-callouts" role="list">
						<div class="wc-changepass-callout wc-changepass-callout--info" role="listitem">
							<span class="wc-changepass-callout__icon" aria-hidden="true">!</span>
							<div class="wc-changepass-callout__text">
								<strong><?php echo __('changepass.tip_immediate_title'); ?></strong>
								<span><?php echo __('changepass.tip_immediate_desc'); ?></span>
							</div>
						</div>
						<div class="wc-changepass-callout wc-changepass-callout--secure" role="listitem">
							<span class="wc-changepass-callout__icon" aria-hidden="true">&#128274;</span>
							<div class="wc-changepass-callout__text">
								<strong><?php echo __('changepass.tip_security_title'); ?></strong>
								<span><?php echo __('changepass.tip_security_desc'); ?></span>
							</div>
						</div>
					</div>

					<div class="wc-changepass-card__body">
						<form class="wc-changepass-form" id="wc-changepass-form" action="<?php echo $baseUrl; ?>/execute.php?take=changepass" method="post" novalidate>

							<div class="wc-changepass-form__group">
								<label for="changepass-current"><?php echo __('changepass.current_password'); ?></label>
								<div class="wc-changepass-field">
									<input type="password" id="changepass-current" name="password" autocomplete="current-password" required />
									<button type="button" class="wc-changepass-field__toggle" data-target="changepass-current" aria-label="<?php echo __('changepass.show_password'); ?>">
										<span class="wc-changepass-field__toggle-show" aria-hidden="true"></span>
									</button>
								</div>
							</div>

							<div class="wc-changepass-form__group">
								<label for="changepass-new"><?php echo __('changepass.new_password'); ?></label>
								<div class="wc-changepass-field">
									<input type="password" id="changepass-new" name="newPassword" autocomplete="new-password" minlength="6" maxlength="64" required />
									<button type="button" class="wc-changepass-field__toggle" data-target="changepass-new" aria-label="<?php echo __('changepass.show_password'); ?>">
										<span class="wc-changepass-field__toggle-show" aria-hidden="true"></span>
									</button>
								</div>
								<p class="wc-changepass-form__hint"><?php echo __('changepass.requirements'); ?></p>
							</div>

							<div class="wc-changepass-form__group">
								<label for="changepass-confirm"><?php echo __('changepass.confirm_password'); ?></label>
								<div class="wc-changepass-field">
									<input type="password" id="changepass-confirm" name="newPassword2" autocomplete="new-password" minlength="6" maxlength="64" required />
									<button type="button" class="wc-changepass-field__toggle" data-target="changepass-confirm" aria-label="<?php echo __('changepass.show_password'); ?>">
										<span class="wc-changepass-field__toggle-show" aria-hidden="true"></span>
									</button>
								</div>
								<p class="wc-changepass-form__match" id="changepass-match" aria-live="polite" data-match-ok="<?php echo htmlspecialchars(__('changepass.match_ok'), ENT_QUOTES, 'UTF-8'); ?>" data-match-bad="<?php echo htmlspecialchars(__('changepass.match_bad'), ENT_QUOTES, 'UTF-8'); ?>"></p>
							</div>

							<div class="wc-changepass-actions">
								<button type="submit" class="wc-changepass-btn" id="changepass-submit"><?php echo __('changepass.submit'); ?></button>
								<p class="wc-changepass-submit-hint"><?php echo __('changepass.submit_hint'); ?></p>
							</div>
						</form>
					</div>
				</div>
			</div>

			<aside class="wc-changepass-aside">
				<div class="wc-changepass-side-card">
					<h3><?php echo __('changepass.sidebar_title'); ?></h3>
					<ol class="wc-changepass-steps">
						<li><?php echo __('changepass.sidebar_step1'); ?></li>
						<li><?php echo __('changepass.sidebar_step2'); ?></li>
						<li><?php echo __('changepass.sidebar_step3'); ?></li>
					</ol>
				</div>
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
	<div id="title"><h1>Account Panel<p></p><span></span></h1></div>

    <div class="quick-menu">
    	<a class="arrow" href="#"></a>
        <ul class="dropdown-qmenu">
        	<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=store">Store</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=teleporter">Teleporter</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=buycoins">Buy Coins</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=vote">Vote</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=pstore">Premium Store</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=unstuck">Unstuck</a></li>
        </ul>
    </div>
</div>

  	<div class="container_2 account" align="center">
     <div class="cont-image">

    <?php
	if ($error = $ERRORS->DoPrint('changepass'))
	{
		echo $error, '<br><br>';
	}
	if ($error = $ERRORS->successPrint('changepass'))
	{
		echo $error, '<br><br>';
	}
	unset($error);
	?>

      <div class="container_3 account_sub_header">
         <div class="grad">
       		<div class="page-title">Change Password</div>
       		<a href="<?php echo $accountUrl; ?>">Back to account</a>
      	 </div>
      </div>

      	<div class="store-activity">

       		<div class="page-desc-holder">
				Your new password will take place immediately.
            </div>

            <div class="container_3 account-wide" align="center">

                <p style="padding: 20px;">
                <form action="<?php echo $baseUrl; ?>/execute.php?take=changepass" method="post">

                    <div class="row">
                   	<label for="password">Password: </label>
                    <input type="password" name="password" id="password" />
                    </div>

                    <div class="row">
					<label for="newPassword">New password: </label>
                    <input type="password" name="newPassword" id="newPassword" />
                    </div>

                    <div class="row">
                    <label for="newPassword2">Confirm new password: </label>
                    <input type="password" name="newPassword2" id="newPassword2" />
                    </div>

<br/>
                    <input style="left:-18px;" type="submit" value="Change" />

                    <br/>
                    <br/>
                    <br/>

                </form>
                </p>

            </div>

      	</div>

     </div>
	</div>

</div>

</div>
<?php
}

$TPL->LoadFooter();

?>
