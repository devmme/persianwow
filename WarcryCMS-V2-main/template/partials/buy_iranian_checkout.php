<?php
$gatewayLabel = htmlspecialchars($gatewayDefinition['label'], ENT_QUOTES, 'UTF-8');
$currencySymbol = PaymentGateways::getCurrencySymbol($gatewayId);
$coinPrice = PaymentGateways::getCoinPrice($gatewayId);
$requestScript = 'iranian_payment_request.php';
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
            <div class="sub-active-page"><?php echo $gatewayLabel; ?></div>
       		<a href="<?php echo $config['BaseURL'], '/index.php?page=buycoins'; ?>">Back</a>
      	 </div>
      </div>
      <br/><br/>
            <div class="container_3 account-wide" align="center">
            <div class="buy-coins">
                <div class="container-left payment-method" align="left">
                	<span class="gateway-label"><?php echo $gatewayLabel; ?></span>
                </div>
                <form action="<?php echo $config['BaseURL'], '/', $requestScript; ?>" method="post" id="iranian-payment-form">
                    <input type="hidden" name="gateway" value="<?php echo htmlspecialchars($gatewayId, ENT_QUOTES, 'UTF-8'); ?>" />
                    <input type="hidden" name="coins" id="selected-coins-input-hidden" value="10" />
                </form>
                <div class="container-left coins-number" align="center">
                	<ul>
                    	<li id="onemore-a"><a href="javascript: void(0);" id="payment-increase-coins"></a></li>
                        <li><input id="selected-coins-input" type="text" value="10"/></li>
                        <li id="oneless-a"><a href="javascript: void(0);" id="payment-decrease-coins"></a></li>
                    </ul>
                </div>
                <div class="container-left purchase" align="left">
                    <div class="d-cont coin-money-price">
                    	<p>You will be charged <br/>via <?php echo $gatewayLabel; ?></p>
                        <div class="coin-price-display"><?php echo $currencySymbol; ?><span id="payment-infoPane-price"><?php echo number_format(10 * $coinPrice); ?></span></div>
                    </div>
                    <p>Price: <?php echo number_format($coinPrice); ?> Toman per Gold Coin. Payment is processed in Iranian Rial.</p>
                    <input type="submit" value="purchase" onclick="return submitIranianPaymentForm();" />
                </div>
                <div class="clear"></div>
            </div>
            </div>
     </div>
	</div>
</div>
</div>
