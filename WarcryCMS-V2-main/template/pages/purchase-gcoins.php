<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();
$CORE->load_CoreModule('payment.gateways');
PaymentGateways::requireEnabledOrRedirect('paymentwall');

$pw = $config['payments']['paymentwall'];
$iframeUrl = rtrim($pw['api_url'], '/') . '/api/ps/?key=' . urlencode($pw['project_key'])
	. '&uid=' . urlencode($CURUSER->get('id'))
	. '&widget=' . urlencode($pw['widget']);

$TPL->SetTitle('Purchase Gold Coins - Paymentwall');
$TPL->LoadHeader();

?>
<div class="content_holder">
<div class="sub-page-title">
	<div id="title"><h1>Account Panel<p></p><span></span></h1></div>
    <div class="quick-menu">
    	<a class="arrow" href="#"></a>
        <ul class="dropdown-qmenu">
        	<li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=store">Store</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=teleporter">Teleporter</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=vote">Vote</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=pstore">Premium Store</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=unstuck">Unstuck</a></li>
            <li><a href="<?php echo $config['BaseURL']; ?>/index.php?page=settings">Settings & Options</a></li>
        </ul>
    </div>
</div>
  	<div class="container_2 account" align="center">
     <div class="cont-image">
      <div class="container_3 account_sub_header">
         <div class="grad">
       		<div class="page-title"><p>Gold Coins</p></div>
            <div class="sub-active-page">Paymentwall</div>
       		<a href="<?php echo $config['BaseURL'], '/index.php?page=buycoins'; ?>">Back</a>
      	 </div>
      </div>
      	<div class="faction-change">
       		<div class="page-desc-holder"></div>
            <div class="container_3 account-wide" align="center" style="min-height:377px;">
				<iframe style="min-height:377px;" src="<?php echo htmlspecialchars($iframeUrl, ENT_QUOTES, 'UTF-8'); ?>" width="843" frameborder="0"></iframe>
           </div>
      	</div>
     </div>
	</div>
</div>
</div>
<?php
	$TPL->LoadFooter();
?>