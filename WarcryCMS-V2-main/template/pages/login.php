<?php
if (!defined('init_pages'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

//check if we've got return
if (isset($_GET['return']))
{
	$return = rawurldecode($_GET['return']);
	$_SESSION['url_bl'] = $return;
}

//if the user is already logged in return him to index
if ($CURUSER->isOnline())
{
   header("Refresh: 0; url=".$config['BaseURL']."/index.php");
   exit();
}

$warcryModernLogin = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();
$baseUrl = $config['BaseURL'];

//Set the title
$TPL->SetTitle(__('login.title'));

if ($warcryModernLogin)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-login.css', false, RESOURCE_LOAD_PRIO_LOW);
}

//Print the header
$TPL->LoadHeader();

if ($warcryModernLogin)
{
?>

<div class="content_holder">
	<div class="wc-page-login">
		<div class="wc-login-shell">
			<div class="wc-login-card">
				<header class="wc-login-card__head">
					<h1 class="wc-login-card__title"><?php echo __('login.heading'); ?></h1>
					<p class="wc-login-card__lead"><?php echo __('auth.login_sub'); ?></p>
				</header>

				<?php
				$error = $ERRORS->DoPrint('login');
				if ($error):
				?>
				<div class="wc-login-alerts" role="alert">
					<?php echo $error; ?>
				</div>
				<?php
				unset($error);
				endif;
				?>

				<form class="wc-login-form" action="<?php echo $baseUrl; ?>/execute.php?take=login" method="post" name="loginForm" novalidate>
					<div class="wc-login-form__group">
						<label for="login-username"><?php echo __('auth.account_name'); ?></label>
						<input type="text" id="login-username" name="username" autocomplete="username" required autofocus />
					</div>

					<div class="wc-login-form__group">
						<label for="login-password"><?php echo __('auth.password'); ?></label>
						<input type="password" id="login-password" name="password" autocomplete="current-password" required />
					</div>

					<div class="wc-login-form__options">
						<label class="wc-login-check">
							<input type="checkbox" value="1" id="rememberme" name="rememberme" />
							<span class="wc-login-check__box" aria-hidden="true"></span>
							<span class="wc-login-check__label"><?php echo __('auth.remember_me'); ?></span>
						</label>
					</div>

					<div class="wc-login-actions">
						<button type="submit" class="wc-login-btn"><?php echo htmlspecialchars(__('login.submit'), ENT_QUOTES, 'UTF-8'); ?></button>
					</div>
				</form>

				<footer class="wc-login-card__foot">
					<a class="wc-login-link" href="<?php echo $baseUrl; ?>/index.php?page=password_recovery"><?php echo __('auth.forgot_password'); ?></a>
					<p class="wc-login-register">
						<span><?php echo __('auth.no_account'); ?></span>
						<a href="<?php echo $baseUrl; ?>/index.php?page=register"><?php echo __('auth.register_now'); ?></a>
					</p>
				</footer>
			</div>
		</div>
	</div>
</div>

<?php
}
else
{
?>

 <div class="sub-page-title">
  <div id="title"><h1><?php echo __('login.heading'); ?><p></p><span></span></h1></div>
 </div>
 
 <div class="container_2" align="center">
  <div class="vertical_center" align="center">
  
<div class="error-holder">
	<?php
	if ($error = $ERRORS->DoPrint('login'))
	{
		echo $error, '<br><br>';
				
		unset($error);
	}		
	?>
</div>
   
   <div class="container_3" align="center">
   
     <!-- FORMS -->
      <form action="<?php echo $config['BaseURL']; ?>/execute.php?take=login" method="post" name="loginForm">
      
        <div class="row">
          <label for="login-username-legacy"><?php echo __('auth.account_name'); ?></label>
          <input type="text" id="login-username-legacy" name="username" autocomplete="username">
        </div>
        
        <div class="row">
          <label for="login-password-legacy"><?php echo __('auth.password'); ?></label>
          <input type="password" id="login-password-legacy" name="password" autocomplete="current-password">
        </div>
        	<br/>        
        <div class="row" align="right">
        	<label class="label_check">
            	<div></div>
                <input type="checkbox" value="1" id="rememberme" name="rememberme">
                <p><?php echo __('auth.remember_me'); ?></p>
            </label>
        	<input type="submit" value="<?php echo htmlspecialchars(__('login.submit'), ENT_QUOTES, 'UTF-8'); ?>">
        </div>
     
      </form>
      
     <div class="login-box-options login-page">
     <a href="<?php echo $config['BaseURL']; ?>/index.php?page=password_recovery"><?php echo __('auth.forgot_password'); ?></a><br>
     <span><?php echo __('auth.no_account'); ?> <a href="<?php echo $config['BaseURL']; ?>/index.php?page=register"><?php echo __('auth.register_now'); ?></a></span>
    </div>
    
    <!-- FORMS.End -->
   
   </div>
   
  </div>
 </div>

<?php
}

$TPL->LoadFooter();

?>
