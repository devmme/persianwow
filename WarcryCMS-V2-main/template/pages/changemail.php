<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'].'/engine/helpers/account_modules.php';

if (!warcry_account_module_enabled('changemail'))
{
	$TPL->SetTitle(__('account.quick.change_email'));
	$TPL->LoadHeader();
	echo '<div class="content_holder"><div class="container_2 account"><div class="cont-image"><div class="container_3 account_sub_header"><div class="grad"><div class="page-title">'.htmlspecialchars(__('account.quick.change_email'), ENT_QUOTES, 'UTF-8').'</div><a href="'.$config['BaseURL'].'/index.php?page=account">'.__('account.nav.back').'</a></div></div><p style="padding:30px;text-align:center;">'.__('changemail.disabled_message').'</p></div></div></div>';
	$TPL->LoadFooter();
	exit;
}

$moduleTitle = warcry_account_module_get('changemail_title', 'Change E-mail Address');
$moduleDescription = trim((string)warcry_account_module_get('changemail_description', ''));
$modulePrice = warcry_account_module_price('changemail', 5);
$accountUrl = $config['BaseURL'] . '/index.php?page=account';
$baseUrl = $config['BaseURL'];
$userGold = (int)$CURUSER->get('gold');
$currentEmail = (string)$CURUSER->get('email');
$warcryModernChangemail = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$pageLead = ($moduleDescription !== '') ? $moduleDescription : __('changemail.lead');

$TPL->SetTitle($moduleTitle);

if ($warcryModernChangemail)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-changemail.css', false, RESOURCE_LOAD_PRIO_LOW);
	$TPL->AddJS('template/js/page.changemail.js', false, RESOURCE_LOAD_PRIO_LOW);
}

$TPL->LoadHeader();

$Questions = new SecretQuestionData();

if ($warcryModernChangemail)
{
?>
<div class="content_holder">
	<div class="wc-page-changemail">

		<div class="wc-changemail-intro">
			<h1 class="wc-changemail-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-changemail-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint('changemail');
		$success = $ERRORS->successPrint('changemail');
		if ($error || $success):
		?>
		<div class="wc-changemail-alerts">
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

		<div class="wc-changemail-layout">
			<div class="wc-changemail-main">
				<div class="wc-changemail-card">
					<header class="wc-changemail-card__head">
						<h2><?php echo htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8'); ?></h2>
						<p><?php echo nl2br(htmlspecialchars($pageLead, ENT_QUOTES, 'UTF-8')); ?></p>
					</header>

					<div class="wc-changemail-callouts" role="list">
						<div class="wc-changemail-callout wc-changemail-callout--info" role="listitem">
							<span class="wc-changemail-callout__icon" aria-hidden="true">!</span>
							<div class="wc-changemail-callout__text">
								<strong><?php echo __('changemail.tip_verify_title'); ?></strong>
								<span><?php echo __('changemail.tip_verify_desc'); ?></span>
							</div>
						</div>
						<div class="wc-changemail-callout wc-changemail-callout--cost" role="listitem">
							<span class="wc-changemail-callout__icon" aria-hidden="true">&#9733;</span>
							<div class="wc-changemail-callout__text">
								<strong><?php echo __('changemail.tip_cost_title'); ?></strong>
								<span><?php echo __('changemail.tip_cost_desc'); ?></span>
							</div>
						</div>
					</div>

					<div class="wc-changemail-card__body">
						<form class="wc-changemail-form" id="wc-changemail-form" action="<?php echo $baseUrl; ?>/execute.php?take=changemail" method="post" novalidate data-price="<?php echo (int)$modulePrice; ?>" data-user-gold="<?php echo (int)$userGold; ?>">

							<div class="wc-changemail-current">
								<span class="wc-changemail-current__label"><?php echo __('changemail.current_email'); ?></span>
								<span class="wc-changemail-current__value"><?php echo htmlspecialchars($currentEmail, ENT_QUOTES, 'UTF-8'); ?></span>
							</div>

							<div class="wc-changemail-form__group">
								<label for="changemail-question"><?php echo __('changemail.secret_question'); ?></label>
								<select class="wc-changemail-select" id="changemail-question" name="secretQuestion" required>
									<?php foreach ($Questions->data as $key => $value): ?>
									<option value="<?php echo (int)$key; ?>"><?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?></option>
									<?php endforeach; ?>
								</select>
							</div>

							<div class="wc-changemail-form__group">
								<label for="changemail-answer"><?php echo __('changemail.secret_answer'); ?></label>
								<input class="wc-changemail-input" type="text" id="changemail-answer" name="secretAnswer" autocomplete="off" required />
							</div>

							<div class="wc-changemail-form__group">
								<label for="changemail-email"><?php echo __('changemail.new_email'); ?></label>
								<input class="wc-changemail-input" type="email" id="changemail-email" name="email" autocomplete="email" required />
								<p class="wc-changemail-form__hint"><?php echo __('changemail.new_email_hint'); ?></p>
							</div>

							<div class="wc-changemail-actions wc-changemail-actions--mobile">
								<button type="submit" class="wc-changemail-btn" id="changemail-submit-mobile"<?php echo ($userGold < $modulePrice ? ' disabled="disabled"' : ''); ?>><?php echo __('changemail.submit'); ?></button>
								<p class="wc-changemail-submit-hint"><?php echo __('changemail.submit_hint'); ?></p>
							</div>
						</form>
					</div>
				</div>
			</div>

			<aside class="wc-changemail-aside">
				<div class="wc-changemail-summary wc-changemail-card">
					<header class="wc-changemail-card__head">
						<h2><?php echo __('changemail.summary_title'); ?></h2>
					</header>
					<div class="wc-changemail-card__body">
						<div class="wc-changemail-summary__rows">
							<div class="wc-changemail-summary__row">
								<span class="wc-changemail-summary__row-label"><?php echo __('changemail.summary_service'); ?></span>
								<span class="wc-changemail-summary__row-value"><?php echo htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8'); ?></span>
							</div>
						</div>

						<div class="wc-changemail-summary__total">
							<span class="wc-changemail-summary__total-label"><?php echo __('changemail.summary_total'); ?></span>
							<span class="wc-changemail-summary__total-value"><?php echo (int)$modulePrice; ?> <?php echo __('changemail.gold_coins_short'); ?></span>
						</div>

						<div class="wc-changemail-summary__balance">
							<span><?php echo __('changemail.summary_balance'); ?></span>
							<span class="wc-changemail-summary__balance-value<?php echo ($userGold < $modulePrice ? ' is-low' : ''); ?>"><?php echo (int)$userGold; ?></span>
						</div>

						<div class="wc-changemail-actions">
							<button type="submit" form="wc-changemail-form" class="wc-changemail-btn" id="changemail-submit"<?php echo ($userGold < $modulePrice ? ' disabled="disabled"' : ''); ?>><?php echo __('changemail.submit'); ?></button>
							<p class="wc-changemail-submit-hint"><?php echo __('changemail.submit_hint'); ?></p>
						</div>
					</div>
				</div>

				<div class="wc-changemail-side-card">
					<h3><?php echo __('changemail.sidebar_title'); ?></h3>
					<ol class="wc-changemail-steps">
						<li><?php echo __('changemail.sidebar_step1'); ?></li>
						<li><?php echo __('changemail.sidebar_step2'); ?></li>
						<li><?php echo __('changemail.sidebar_step3'); ?></li>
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
	<div id="title"><h1><?php echo __('account.panel_title'); ?><p></p><span></span></h1></div>
</div>

  	<div class="container_2 account" align="center">
     <div class="cont-image">

    <?php
	if ($error = $ERRORS->DoPrint('changemail'))
	{
		echo $error, '<br><br>';
	}
	if ($error = $ERRORS->successPrint('changemail'))
	{
		echo $error, '<br><br>';
	}
	unset($error);
	?>

      <div class="container_3 account_sub_header">
         <div class="grad">
       		<div class="page-title"><?php echo htmlspecialchars($moduleTitle, ENT_QUOTES, 'UTF-8'); ?></div>
       		<a href="<?php echo $accountUrl; ?>"><?php echo __('account.nav.back'); ?></a>
      	 </div>
      </div>

      	<div class="store-activity">

       		<div class="page-desc-holder">
				<?php echo nl2br(htmlspecialchars($pageLead, ENT_QUOTES, 'UTF-8')); ?>
            </div>

            <div class="container_3 account-wide" align="center">

                <p style="padding: 20px;">
                <form action="<?php echo $baseUrl; ?>/execute.php?take=changemail" method="post">

                    <div class="row row-fix">
					<label><?php echo __('changemail.current_email'); ?>:</label>
                    <span style="display:inline-block;float:right;color:#c8baa0;"><?php echo htmlspecialchars($currentEmail, ENT_QUOTES, 'UTF-8'); ?></span>
                    </div>

                    <div class="row row-fix">
					<label><?php echo __('changemail.secret_question'); ?>:</label>
                    	<span style="display: inline-block; float:right;">
	                        <select name="secretQuestion" styled="true" id="select-style-2">
								<?php foreach ($Questions->data as $key => $value): ?>
				                	<option value="<?php echo (int)$key; ?>"><?php echo htmlspecialchars($value, ENT_QUOTES, 'UTF-8'); ?></option>
								<?php endforeach; ?>
				           </select>
                       </span>
                    </div>

                    <div class="row row-fix">
                    <label for="secretAnswer"><?php echo __('changemail.secret_answer'); ?>:</label>
                    <input type="text" name="secretAnswer" id="secretAnswer" />
                    </div>

 					<div class="row row-fix">
                    <label for="email"><?php echo __('changemail.new_email'); ?>:</label>
                    <input type="text" name="email" id="email" />
  					</div>

                    <div class="row row-fix">
                    <label><?php echo __('changemail.summary_total'); ?>:</label>
                    <span style="display:inline-block;float:right;color:#e9ac35;"><b><?php echo (int)$modulePrice; ?></b> <?php echo __('changemail.gold_coins_short'); ?></span>
                    </div>

                    <div class="row row-fix">
                    <label><?php echo __('changemail.summary_balance'); ?>:</label>
                    <span style="display:inline-block;float:right;color:<?php echo ($userGold < $modulePrice ? '#e08080' : '#c8baa0'); ?>;"><b><?php echo (int)$userGold; ?></b></span>
                    </div>

                    <br />

                    <input style="left:10px;" type="submit" value="<?php echo htmlspecialchars(__('changemail.submit'), ENT_QUOTES, 'UTF-8'); ?>"<?php echo ($userGold < $modulePrice ? ' disabled="disabled"' : ''); ?> />
                    <br />
                    <br /><br />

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

unset($Questions);

$TPL->LoadFooter();

?>
