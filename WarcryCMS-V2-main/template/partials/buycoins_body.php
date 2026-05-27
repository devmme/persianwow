<?php
if (!function_exists('warcry_buycoins_h'))
{
	function warcry_buycoins_h($value)
	{
		return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
	}
}

if (!function_exists('warcry_render_gateway_cards'))
{
	function warcry_render_gateway_cards($gateways, $modern = false)
	{
		global $config;

		if (empty($gateways))
		{
			return;
		}

		if ($modern)
		{
			echo '<ul class="wc-buycoins-gateways" role="list">';
			foreach ($gateways as $gatewayId => $gateway)
			{
				$url = PaymentGateways::getCheckoutUrl($gatewayId);
				$label = warcry_buycoins_h($gateway['label']);
				$description = warcry_buycoins_h($gateway['description']);
				$currency = isset($gateway['currency']) ? warcry_buycoins_h($gateway['currency']) : '';
				$gatewayClass = warcry_buycoins_h($gatewayId);
				echo '<li class="wc-buycoins-gateway wc-buycoins-gateway--' . $gatewayClass . '">';
				echo '<a class="wc-buycoins-gateway__link" href="' . warcry_buycoins_h($url) . '">';
				echo '<span class="wc-buycoins-gateway__icon" aria-hidden="true"></span>';
				echo '<span class="wc-buycoins-gateway__content">';
				echo '<span class="wc-buycoins-gateway__label">' . $label . '</span>';
				echo '<span class="wc-buycoins-gateway__desc">' . $description . '</span>';
				if ($currency !== '')
				{
					echo '<span class="wc-buycoins-gateway__currency">' . $currency . '</span>';
				}
				echo '</span>';
				echo '<span class="wc-buycoins-gateway__arrow" aria-hidden="true"></span>';
				echo '</a></li>';
			}
			echo '</ul>';
			return;
		}

		echo '<ul class="payment_methods">';
		foreach ($gateways as $gatewayId => $gateway)
		{
			$url = PaymentGateways::getCheckoutUrl($gatewayId);
			$label = warcry_buycoins_h($gateway['label']);
			$description = warcry_buycoins_h($gateway['description']);
			echo '<li class="gateway-card" id="' . warcry_buycoins_h($gatewayId) . '">';
			echo '<a href="' . warcry_buycoins_h($url) . '">';
			echo '<span class="gateway-label">' . $label . '</span>';
			echo '<span class="gateway-desc">' . $description . '</span>';
			echo '</a></li>';
		}
		echo '</ul>';
	}
}

$warcryModernBuycoins = isset($warcryModernBuycoins) && $warcryModernBuycoins;
$accountUrl = isset($accountUrl) ? $accountUrl : ($config['BaseURL'] . '/index.php?page=account');
$currentGold = isset($currentGold) ? (int)$currentGold : (int)$CURUSER->get('gold');
$coinPriceUsd = isset($coinPriceUsd) ? (float)$coinPriceUsd : 1.0;
$coinPriceToman = isset($coinPriceToman) ? (int)$coinPriceToman : 0;
$termsUrl = $config['BaseURL'] . '/index.php?page=terms-of-use';
$rulesUrl = $config['BaseURL'] . '/index.php?page=rules';

if ($warcryModernBuycoins):
?>
<div class="content_holder">
	<div class="wc-page-buycoins">

		<div class="wc-buycoins-intro">
			<h1 class="wc-buycoins-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-buycoins-intro__back" href="<?php echo warcry_buycoins_h($accountUrl); ?>"><?php echo __('account.nav.back'); ?></a>
		</div>

		<div class="wc-buycoins-card">
			<header class="wc-buycoins-card__head">
				<div class="wc-buycoins-card__head-text">
					<h2><?php echo __('buycoins.heading'); ?></h2>
					<p><?php echo __('buycoins.lead'); ?></p>
				</div>
				<div class="wc-buycoins-balance" aria-label="<?php echo __('buycoins.balance_label'); ?>">
					<span class="wc-buycoins-balance__label"><?php echo __('buycoins.balance_label'); ?></span>
					<strong class="wc-buycoins-balance__value"><?php echo number_format($currentGold); ?></strong>
				</div>
			</header>

			<div class="wc-buycoins-card__body">
				<?php if (empty($enabledGateways)): ?>
				<div class="wc-buycoins-empty" role="status">
					<p><?php echo __('buycoins.no_gateways'); ?></p>
				</div>
				<?php else: ?>

				<?php if (!empty($internationalGateways)): ?>
				<section class="wc-buycoins-section" aria-labelledby="wc-buycoins-intl-title">
					<div class="wc-buycoins-section__head">
						<h3 id="wc-buycoins-intl-title" class="wc-buycoins-section__title"><?php echo __('buycoins.section_international'); ?></h3>
						<?php if ($coinPriceUsd > 0): ?>
						<p class="wc-buycoins-section__rate"><?php echo __('buycoins.rate_usd', array('price' => number_format($coinPriceUsd, 2))); ?></p>
						<?php endif; ?>
					</div>
					<?php warcry_render_gateway_cards($internationalGateways, true); ?>
				</section>
				<?php endif; ?>

				<?php if (!empty($iranianGateways)): ?>
				<section class="wc-buycoins-section" aria-labelledby="wc-buycoins-iran-title">
					<div class="wc-buycoins-section__head">
						<h3 id="wc-buycoins-iran-title" class="wc-buycoins-section__title"><?php echo __('buycoins.section_iran'); ?></h3>
						<?php if ($coinPriceToman > 0): ?>
						<p class="wc-buycoins-section__rate"><?php echo __('buycoins.rate_toman', array('price' => number_format($coinPriceToman))); ?></p>
						<?php endif; ?>
					</div>
					<?php warcry_render_gateway_cards($iranianGateways, true); ?>
				</section>
				<?php endif; ?>

				<?php endif; ?>

				<footer class="wc-buycoins-legal">
					<p><?php echo __('buycoins.legal', array(
						'terms' => '<a href="' . warcry_buycoins_h($termsUrl) . '">' . __('buycoins.terms') . '</a>',
						'rules' => '<a href="' . warcry_buycoins_h($rulesUrl) . '">' . __('buycoins.rules') . '</a>',
					)); ?></p>
				</footer>
			</div>
		</div>

	</div>
</div>
<?php else: ?>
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
       		<div class="page-title"><?php echo __('buycoins.heading'); ?></div>
       		<a href="<?php echo warcry_buycoins_h($accountUrl); ?>"><?php echo __('account.nav.back'); ?></a>
      	 </div>
      </div>
        	<div class="page-desc-holder">
            	<b><?php echo __('buycoins.lead'); ?></b><br/><br/>
            </div>
            <div class="container_3 account-wide" align="center">
            <div class="buy-coins">
            <?php if (empty($enabledGateways)): ?>
                <p class="no-gateways"><?php echo __('buycoins.no_gateways'); ?></p>
            <?php else: ?>
                <?php if (!empty($internationalGateways)): ?>
                    <h3 class="gateway-section-title"><?php echo __('buycoins.section_international'); ?></h3>
                    <?php warcry_render_gateway_cards($internationalGateways); ?>
                <?php endif; ?>
                <?php if (!empty($iranianGateways)): ?>
                    <h3 class="gateway-section-title"><?php echo __('buycoins.section_iran'); ?></h3>
                    <?php warcry_render_gateway_cards($iranianGateways); ?>
                <?php endif; ?>
            <?php endif; ?>
                <p><?php echo __('buycoins.legal', array(
					'terms' => '<a href="' . warcry_buycoins_h($termsUrl) . '">' . __('buycoins.terms') . '</a>',
					'rules' => '<a href="' . warcry_buycoins_h($rulesUrl) . '">' . __('buycoins.rules') . '</a>',
				)); ?></p>
            </div>
            </div>
     </div>
	</div>
</div>
</div>
<?php endif; ?>
