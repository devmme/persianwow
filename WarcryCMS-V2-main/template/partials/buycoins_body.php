<?php
function renderGatewayCards($gateways)
{
	if (empty($gateways)) { return; }
	echo '<ul class="payment_methods">';
	foreach ($gateways as $gatewayId => $gateway)
	{
		$url = PaymentGateways::getCheckoutUrl($gatewayId);
		$label = htmlspecialchars($gateway['label'], ENT_QUOTES, 'UTF-8');
		$description = htmlspecialchars($gateway['description'], ENT_QUOTES, 'UTF-8');
		echo '<li class="gateway-card" id="' . htmlspecialchars($gatewayId, ENT_QUOTES, 'UTF-8') . '">';
		echo '<a href="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">';
		echo '<span class="gateway-label">' . $label . '</span>';
		echo '<span class="gateway-desc">' . $description . '</span>';
		echo '</a></li>';
	}
	echo '</ul>';
}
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
       		<div class="page-title">Gold Coins</div>
       		<a href="<?php echo $config['BaseURL'], '/index.php?page=account'; ?>">Back to account</a>
      	 </div>
      </div>
        	<div class="page-desc-holder">
            	<b>You may select a payment method below to purchase Gold Coins.</b><br/><br/>
            </div>
            <div class="container_3 account-wide" align="center">
            <div class="buy-coins">
            <?php if (empty($enabledGateways)): ?>
                <p class="no-gateways">No payment methods are currently available. Please contact support.</p>
            <?php else: ?>
                <?php if (!empty($internationalGateways)): ?>
                    <h3 class="gateway-section-title">International</h3>
                    <?php renderGatewayCards($internationalGateways); ?>
                <?php endif; ?>
                <?php if (!empty($iranianGateways)): ?>
                    <h3 class="gateway-section-title">Iranian Gateways</h3>
                    <?php renderGatewayCards($iranianGateways); ?>
                <?php endif; ?>
            <?php endif; ?>
                <p>Please take a moment before purchasing to view our <a href="<?php echo $config['BaseURL']; ?>/index.php?page=terms-of-use">Terms of Use</a> and <a href="<?php echo $config['BaseURL']; ?>/index.php?page=rules">Rules & Regulations</a></p>
            </div>
            </div>
     </div>
	</div>
</div>
</div>
