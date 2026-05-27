<?php
if (!defined('init_pages'))
{
	exit;
}
?>
<script>
	$OnCooldown = false;
</script>

<div class="tele-back-btn" style="display:none;">
	<a href="javascript: void(0);" id="tp-back" title="<?php echo htmlspecialchars(__('teleporter.back_map'), ENT_QUOTES, 'UTF-8'); ?>" aria-label="<?php echo htmlspecialchars(__('teleporter.back_map'), ENT_QUOTES, 'UTF-8'); ?>"></a>
</div>

<!-- STEP TWO -->
<div class="step-two" id="tp-mainmap-container">
	<a href="#" class="kalimdor" id="tp-btn-kalimdor" aria-label="Kalimdor"></a>
	<a href="#" class="eastern-kingdoms" id="tp-btn-eastern-kingdoms" aria-label="Eastern Kingdoms"></a>
	<a href="#" class="northrend" id="tp-btn-northrend" aria-label="Northrend"></a>
</div>

<!-- Northrend -->
<div class="open-map-holder" id="tp-northrend-container" mapname="northrend" style="display:none;">
	<div class="map-title" align="left"><p>Northrend</p><span>234 teleport places</span></div>
	<div class="open-northrend">
		<div class="canv-holder">
			<canvas id="crystalsong" width="72" height="41"></canvas>
			<canvas id="stormpeaks" width="140" height="125"></canvas>
			<canvas id="zuldrak" width="117" height="102"></canvas>
			<canvas id="grizzlyhills" width="107" height="84"></canvas>
			<canvas id="howlingfjord" width="103" height="122"></canvas>
			<canvas id="borean-tundra" width="135" height="84"></canvas>
			<canvas id="dragonblight" width="129" height="75"></canvas>
			<canvas id="icecrown" width="135" height="114"></canvas>
			<canvas id="sholazar-basin" width="87" height="70"></canvas>
			<canvas id="wintersgrap" width="87" height="70"></canvas>
		</div>
		<div class="opan-territory-holder" style="width:320px; height:320px; top:45%; left:50%; margin:-145px 0 0 -150px; display:none;">
			<div class="territory-name-info" style="display:none;">
				<h1 class="tp-territory-name"></h1>
				<p class="tp-territory-level"></p>
				<p class="tp-territory-places"></p>
			</div>
		</div>
	</div>
</div>

<!-- Kalimdor -->
<div class="open-map-holder" id="tp-kalimdor-container" mapname="kalimdor" style="display:none;">
	<div class="map-title" align="left"><p>Kalimdor</p><span>234 teleport places</span></div>
	<div class="open-kalimdor">
		<div class="canv-holder">
			<canvas id="ashenvaley" width="121" height="73"></canvas>
			<canvas id="azshara" width="88" height="67"></canvas>
			<canvas id="azuremyst" width="72" height="51"></canvas>
			<canvas id="barrens" width="69" height="161"></canvas>
			<canvas id="bloodmysle" width="45" height="37"></canvas>
			<canvas id="darkshore" width="74" height="99"></canvas>
			<canvas id="desolace" width="62" height="69"></canvas>
			<canvas id="durotar" width="36" height="78"></canvas>
			<canvas id="dustwallow-marsh" width="58" height="68"></canvas>
			<canvas id="felwood" width="46" height="85"></canvas>
			<canvas id="feralas" width="105" height="98"></canvas>
			<canvas id="moonglore" width="33" height="35"></canvas>
			<canvas id="mulgore" width="50" height="81"></canvas>
			<canvas id="silithus" width="86" height="111"></canvas>
			<canvas id="stonetalon" width="91" height="79"></canvas>
			<canvas id="tanaris" width="83" height="95"></canvas>
			<canvas id="teldrassil" width="66" height="52"></canvas>
			<canvas id="thousand-needles" width="95" height="63"></canvas>
			<canvas id="ungoro" width="59" height="90"></canvas>
			<canvas id="winterspring" width="85" height="111"></canvas>
		</div>
		<div class="opan-territory-holder" style="width:320px; height:320px; top:45%; left:50%; margin:-145px 0 0 -145px; display:none;">
			<div class="territory-name-info" style="display:none;">
				<h1 class="tp-territory-name"></h1>
				<p class="tp-territory-level"></p>
				<p class="tp-territory-places"></p>
			</div>
		</div>
	</div>
</div>

<!-- Eastern Kingdoms -->
<div class="open-map-holder" id="tp-eastern-kingdoms-container" mapname="eastern-kingdoms" style="display:none;">
	<div class="map-title" align="left"><p>Eastern Kingdoms </p><span>234 teleport places</span></div>
	<div class="open-eastern-kingdoms">
		<div class="canv-holder">
			<canvas id="queldanas" width="26" height="33"></canvas>
			<canvas id="alterac_mountains" width="56" height="37"></canvas>
			<canvas id="arathi_highlands" width="64" height="43"></canvas>
			<canvas id="badlands" width="65" height="27"></canvas>
			<canvas id="blasted_lands" width="40" height="53"></canvas>
			<canvas id="burning_steps" width="71" height="32"></canvas>
			<canvas id="deadwind_pass" width="20" height="26"></canvas>
			<canvas id="dun_morough" width="108" height="76"></canvas>
			<canvas id="duskwood" width="49" height="33"></canvas>
			<canvas id="eastern_plaguelands" width="92" height="62"></canvas>
			<canvas id="elwynn_forest" width="72" height="47"></canvas>
			<canvas id="eversong_woods" width="64" height="60"></canvas>
			<canvas id="ghostlands" width="76" height="81"></canvas>
			<canvas id="hillsbrad_foothills" width="65" height="42"></canvas>
			<canvas id="loch_modan" width="50" height="39"></canvas>
			<canvas id="redridge_mountains" width="76" height="35"></canvas>
			<canvas id="searing_gourge" width="41" height="30"></canvas>
			<canvas id="silverpine_forest" width="40" height="60"></canvas>
			<canvas id="stranglethorn_valley" width="71" height="78"></canvas>
			<canvas id="swamps_of_sorrow" width="46" height="28"></canvas>
			<canvas id="the_hinterlands" width="99" height="49"></canvas>
			<canvas id="tirisfal_glades" width="95" height="49"></canvas>
			<canvas id="western_plaguelands" width="37" height="56"></canvas>
			<canvas id="westfall" width="40" height="47"></canvas>
			<canvas id="wetlands" width="81" height="48"></canvas>
		</div>
		<div class="opan-territory-holder" style="width:320px; height:320px; top:45%; left:0; margin:-145px 0 0 0; display:none;">
			<div class="territory-name-info" style="display:none;">
				<h1 class="tp-territory-name"></h1>
				<p class="tp-territory-level"></p>
				<p class="tp-territory-places"></p>
			</div>
		</div>
	</div>
</div>

<div class="open-territory" style="display:none;">
	<div class="map-title map-title--zone" align="right">
		<p id="tp-zone-name"></p>
		<span id="tp-zone-level"></span>
	</div>
</div>

<div class="TP_loading_cont" align="center" style="display: none;" aria-hidden="true">
	<div class="tp-map-loader" role="status" aria-live="polite">
		<div class="tp-map-loader__track" aria-hidden="true">
			<div class="tp-map-loader__bar"></div>
		</div>
		<p class="tp-map-loader__label"><?php echo htmlspecialchars(__('teleporter.loading_zone'), ENT_QUOTES, 'UTF-8'); ?></p>
	</div>
</div>
