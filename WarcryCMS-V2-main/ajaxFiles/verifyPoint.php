<?PHP
if (!defined('init_ajax'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

//load the characters module
$CORE->load_ServerModule('character');

//Get the user selected realm
$RealmId = $CURUSER->GetRealm();

$pointId = ((isset($_GET['point'])) ? (int)$_GET['point'] : false);
$charName = ((isset($_GET['character'])) ? trim((string)$_GET['character']) : '');

//print the doc type
echo '<?xml version="1.0" encoding="UTF-8"?>';

if (!$CURUSER->isOnline())
{
	echo '<error>You must be logged in.</error>';
	exit;
}

if (!$pointId)
{
	echo '<error>Invalid point id.</error>';
	exit;
}
if ($charName === '')
{
	echo '<error>Invalid character.</error>';
	exit;
}
if (!$RealmId)
{
	echo '<error>No realm is assigned to your account.</error>';
	exit;
}

//setup the maps data class
$MD = new MapsData();
//find the map key by pointId
$mapKey = $MD->ResolveMapByPoint($pointId);
//get the map data
$mapData = $MD->get($mapKey);
//free memory
unset($MD);

if (!$mapData)
{
	echo '<error>Invalid teleport location.</error>';
	exit;
}

//setup the characters class
$chars = new server_Character();
//set the realm
if (!$chars->setRealm($RealmId))
{
	echo '<error>Failed to connect to your realm.</error>';
	exit;
}
//get the character level
$level = $chars->getCharacterData(false, $charName, 'level');
unset($chars);

if (!$level || !isset($level['level']))
{
	echo '<error>Character not found.</error>';
	exit;
}

//return the collected data
echo '
<info>
	<reqLevel>', (int)$mapData['reqLevel'], '</reqLevel>
	<charLevel>', (int)$level['level'], '</charLevel>
</info>';

//set the XML header
if (!headers_sent())
{
	header ("content-type: text/xml");
}
