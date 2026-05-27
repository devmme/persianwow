<?php
if (!defined('init_executes'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

//setup new instance of multiple errors
$ERRORS->NewInstance('changepass');
//bind the onsuccess message
$ERRORS->onSuccess(__('changepass.success'), '/index.php?page=changepass');

//Define the variables
$password = isset($_POST['password']) ? $_POST['password'] : false;
$newpassword = isset($_POST['newPassword']) ? $_POST['newPassword'] : false;
$newpassword2 = isset($_POST['newPassword2']) ? $_POST['newPassword2'] : false;

######################################
######## PASSWORD CHECK ##############

	//make the hash to check current pass
	$current_shapasshash = server_Account::makeHash($CURUSER->get('username'), $password);

	if (!$password)
	{
		$ERRORS->Add(__('changepass.err.current_required'));
	}
	else if ($current_shapasshash != $CURUSER->get('shapasshash'))
	{
		$ERRORS->Add(__('changepass.err.current_wrong'));
	}

######################################
###### NEW PASSWORD CHECK ############
	if (!$newpassword)
	{
		$ERRORS->Add(__('changepass.err.new_required'));
	}
	else if (!$newpassword2)
	{
		$ERRORS->Add(__('changepass.err.confirm_required'));
	}
	else if ($newpassword == $password)
	{
		$ERRORS->Add(__('changepass.err.same_as_old'));
	}
	else if ($newpassword != $newpassword2)
	{
		$ERRORS->Add(__('changepass.err.mismatch'));
	}
	else if (strlen($newpassword) > 64)
	{
		$ERRORS->Add(__('changepass.err.too_long'));
	}
	else if (strlen($newpassword) < 6)
	{
		$ERRORS->Add(__('changepass.err.too_short'));
	}

$newpassword = trim($newpassword);

//Check for errors
$ERRORS->Check('/index.php?page=changepass');

##################################################
######## REGISTER SERVER ACCOUNT #################

	//get the column names for table accounts
	$columns = CORE_COLUMNS::get('accounts');

	//make our new pass hash
	$shapasshash = server_Account::makeHash($CURUSER->get('username'), $newpassword);

	//Apply the new hash to the account
	$update = $AUTH_DB->prepare("UPDATE `".$columns['self']."` SET `".$columns['shapasshash']."` = :hash, `".$columns['sessionkey']."` = '', `".$columns['v']."` = '', `".$columns['s']."` = '' WHERE `".$columns['id']."` = :acc LIMIT 1;");
	$update->bindParam(':hash', $shapasshash, PDO::PARAM_STR);
	$update->bindParam(':acc', $CURUSER->get('id'), PDO::PARAM_INT);
	$update->execute();

	//check if the account was affected
	if ($update->rowCount() > 0)
	{
		######################################
		############# LOGIN ##################
		$CURUSER->setLoggedIn($CURUSER->get('id'), $shapasshash);

		######################################
		########## Redirect ##################
		$ERRORS->triggerSuccess();
	}
	else
	{
		$ERRORS->Add(__('changepass.err.failed'));
	}

$ERRORS->Check('/index.php?page=changepass');

exit;
