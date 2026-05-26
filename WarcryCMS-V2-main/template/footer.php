<?php
if (!defined('init_template'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}
require_once $config['RootPath'] . '/engine/helpers/site_settings.php';
$WARCRY_COPYRIGHT = warcry_site_setting(
	'footer_copyright',
	warcry_site_setting('copyright', 'Copyright &copy; <b>WarcryCMS</b>&trade; 2026. All Rights Reserved.')
);
?>
   <!-- BODY Content end here -->
   </div>
  </div>
 </div>
 <!-- BODY-->

 <!-- Footer -->
    <div class="footer-holder">
        <div id="footer">
        	<a class="back-to-top" href="#header"></a>
             
            <div class="left-side">
                <p>
                	<?php echo $WARCRY_COPYRIGHT; ?>
                </p>
            </div>
            
        </div>
        <div class="bot-foot-border"></div>
        <div class="bot-foot-glow"></div>
    </div>
 <!-- Footer.End -->
 </center>
 
 <div id="temp-login-form" style="display: none;">
	<div class="login-box" align="left">
		<form action="<?php echo $config['BaseURL']; ?>/execute.php?take=login" method="post">
            <input type="hidden" name="url_bl" id="js-login-box_urlbl" />
            <p><?php echo __('auth.account_name'); ?></p>
            <input type="text" name="username" autocomplete="on"> <br>
            <p><?php echo __('auth.password'); ?></p>
            <input type="password" name="password" autocomplete="on"><br>
            <div class="login-box-row">
            	<input type="submit" value="<?php echo htmlspecialchars(__('auth.login'), ENT_QUOTES, 'UTF-8'); ?>">
                <label class="label_check">
                    <div></div>
                    <input type="checkbox" value="1" id="rememberme" name="rememberme">
                    <p><?php echo __('auth.remember_me'); ?></p>
            	</label>
            </div>
    	</form>
    	<div class="login-box-options">
     		<a href="<?php echo $config['BaseURL']; ?>/index.php?page=password_recovery"><?php echo __('auth.forgot_password'); ?></a><br>
     		<span><?php echo __('auth.no_account'); ?> <a href="<?php echo $config['BaseURL']; ?>/index.php?page=register"><?php echo __('auth.register_now'); ?></a></span>
    	</div>
  	</div>
 </div>
 
<?php
	if (function_exists('warcry_use_modern_theme') && warcry_use_modern_theme())
	{
		$TPL->AddFooterJs('template/js/wc-nav.js');
	}
	//Add the default footer js include
	$TPL->AddFooterJs('template/js/footer_include.js');
	//Print the Javascript loader
	$TPL->PrintFooterJavascripts();
	//Print the footer
	$TPL->LoadFooter();
?>
</body>
</html>