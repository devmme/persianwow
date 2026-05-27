<?PHP
if (!defined('init_executes'))
{	
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'].'/engine/helpers/account_modules.php';
$CORE->load_CoreModule('accounts.finances');

//prepare multi errors
$ERRORS->NewInstance('teleport');

$RealmId = $CURUSER->GetRealm();

$pointId = (isset($_POST['point']) ? (int)$_POST['point'] : false);
$charName = (isset($_POST['character']) ? $_POST['character'] : false);
$teleportPrice = warcry_account_module_price('teleporter', 2);
$finance = new AccountFinances();

//bind the onsuccess message
$ERRORS->onSuccess($charName . ' has been successfully teleported.', '/index.php?page=teleporter');

if (!$charName)
{
	$ERRORS->Add("Please select a character.");
}
if (!$pointId)
{
	$ERRORS->Add("Please select a teleport location.");
}
if (!$RealmId)
{
	$ERRORS->Add("There is no realm assigned to your account.");
}

if ($teleportPrice > 0)
{
	$finance->SetCurrency(CURRENCY_SILVER);
	$finance->SetAmount($teleportPrice);

	if ($BalanceError = $finance->CheckBalance())
	{
		if (is_array($BalanceError))
		{
			foreach ($BalanceError as $currency)
			{
				$ERRORS->Add("You do not have enough " . ucfirst($currency) . " Coins.");
			}
		}
		else
		{
			$ERRORS->Add('Error, the website failed to verify your account balance.');
		}
	}
	unset($BalanceError);
}
#########################################################################################

$ERRORS->Check('/index.php?page=teleporter');

####################################################################
## The actual unstuck script begins here
	
	//load the character module
	$CORE->load_ServerModule('character');
	$CORE->load_ServerModule('commands');
	$CORE->load_CoreModule('purchaseLog');
	
	//prepare the log
	$logs = new purchaseLog();
	
	//prepare the commands class						
	$command = new server_Commands();
	//prepare the character handler
	$chars = new server_Character();
	
	//setup the maps data class
	$MD = new MapsData();
	//setup the map points data class
	$MP = new MapPoints();
	
	//start logging
	$logs->add('TELEPORTER', 'Starting log session. Teleporting player: '.$charName.', to point: '.$pointId.', selected realm: '.$RealmId.', required silver: '.$teleportPrice.'.', 'pending');
	
	//connect to the database
	if ($chars->setRealm($RealmId))
	{
		################################################
		####   check if the character is valid    ######
		
		//get some character data
		$charData = $chars->getCharacterData(false, $charName, array('guid', 'level'));
		//find the map key by pointId
		$mapKey = $MD->ResolveMapByPoint($pointId);
		//get the map data
		$mapData = $MD->get($mapKey);
		
		if (!$chars->isMyCharacter(false, $charName))
		{
			$ERRORS->Add('The selected character does not belong to this account.');
			//update the log
			$logs->update(false, 'The selected character belongs to another account.', 'error');
		}
		else if (!$mapData)
		{
			$ERRORS->Add('The selected teleport location is invalid.');
			$logs->update(false, 'Failed to resolve map data for point id: '.$pointId.'.', 'error');
		}
		else if ($mapData['reqLevel'] > $charData['level'])
		{
			$ERRORS->Add('The selected character does not meet the level requirement. The location requires a minimum of atleast ' . $mapData['reqLevel'] . ' level.');
			//update the log
			$logs->update(false, 'The selected character does not meet the level requirement. The location requires a minimum of atleast ' . $charData['level'] . ' level.', 'error');
		}
		//The character seems to be valid
		else
		{
			//get the coords	
			if ($coords = $MP->get($pointId))
			{
				$coords2 = array(
					'position_x'	=> $coords['x'],
					'position_y' 	=> $coords['y'],
					'position_z' 	=> $coords['z'],
					'map'			=> $coords['map'],
				);

				// Prefer SOAP for online characters, then fall back to direct SQL.
				if ($chars->isCharacterOnline($charData['guid']))
				{
					$teleport = $command->Teleport($charName, $coords['x'], $coords['y'], $coords['z'], $coords['map'], $RealmId);
					$logs->update(false, 'The character is online; attempted SOAP teleport with SQL fallback.', 'pending');

					if ($teleport !== true && $teleport !== 1 && $teleport !== '1')
					{
						$teleport = $chars->Teleport($charData['guid'], $coords2);
						$logs->update(false, 'SOAP teleport failed; attempted SQL fallback. Return: '.(is_scalar($teleport) ? $teleport : json_encode($teleport)).'.', 'pending');
					}
				}
				else
				{
					$teleport = $chars->Teleport($charData['guid'], $coords2);
					$logs->update(false, 'The character is offline using method SQL.', 'pending');

					if ($teleport !== true && $teleport !== 1 && $teleport !== '1')
					{
						$teleport = $command->Teleport($charName, $coords['x'], $coords['y'], $coords['z'], $coords['map'], $RealmId);
						$logs->update(false, 'SQL teleport failed; attempted SOAP fallback. Return: '.(is_scalar($teleport) ? $teleport : json_encode($teleport)).'.', 'pending');
					}
				}

				unset($coords2);
				
				//confirm the teleport succeeded
				if ($teleport === true || $teleport === 1 || $teleport === '1')
				{
					if ($teleportPrice > 0)
					{
						$Charge = $finance->Charge('Teleporter', CA_SOURCE_TYPE_NONE);

						if ($Charge === true)
						{
							$logs->update(false, 'The character was teleported successfully and the user was charged '.$teleportPrice.' silver.', 'ok');
						}
						else
						{
							$logs->update(false, 'The character was teleported but the user was not charged. Charge error.', 'error');
						}
						unset($Charge);
					}
					else
					{
						$logs->update(false, 'The character was teleported successfully.', 'ok');
					}

					unset($finance);
					$ERRORS->triggerSuccess();
				}
				else
				{
					$ERRORS->Add('The website failed to teleport your character. Please try again later or contact the administration.');
					//update the log
					$logs->update(false, 'Failed to teleport the character. Return: '.(is_scalar($teleport) ? $teleport : json_encode($teleport)).'.', 'error');
				}
			}
			else
			{
				$ERRORS->Add('The website failed to teleport your character. Please try again later or contact the administration.');
				//update the log
				$logs->update(false, 'Failed to get coordinates for point id: '.$pointId.'.', 'error');
			}
			unset($coords);
		}
	}
	else
	{
		$ERRORS->Add('The website failed to teleport your character. Please try again later or contact the administration.');
		//update the log
		$logs->update(false, 'Failed to set Realm Id: '.$RealmId.'.', 'error');
	}
	
	unset($charData);
	unset($MD);
	unset($MP);
	unset($command);
	unset($chars);
	unset($logs);
	unset($finance);
	
####################################################################

$ERRORS->Check('/index.php?page=teleporter');

exit;