<?php
if (!defined('init_executes'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

$CORE->load_CoreModule('email.reservation');
$CORE->load_CoreModule('accounts.register');
$CORE->load_CoreModule('accounts.finances');
$CORE->load_CoreModule('purchaseLog');
require_once $config['RootPath'].'/engine/helpers/account_modules.php';

$ERRORS->NewInstance('changemail');
$ERRORS->onSuccess(__('changemail.success'), '/index.php?page=changemail');

if (!warcry_account_module_enabled('changemail'))
{
	$ERRORS->Add(__('changemail.err.disabled'));
	$ERRORS->Check('/index.php?page=account');
}

$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
$secretQuestion = isset($_POST['secretQuestion']) ? (int)$_POST['secretQuestion'] : 0;
$secretAnswer = isset($_POST['secretAnswer']) ? trim((string)$_POST['secretAnswer']) : '';
$changeEmailPrice = warcry_account_module_price('changemail', 5);
$currentEmail = strtolower(trim((string)$CURUSER->get('email')));

$finance = new AccountFinances();
$logs = new purchaseLog();

######################################
###### SECRET ANSWER CHECK ###########

$aHash = sha1($secretQuestion . ':' . strtolower($secretAnswer));

if ($secretAnswer === '')
{
	$ERRORS->Add(__('changemail.err.secret_required'));
}
else if ($aHash != $CURUSER->get('secretAnswer'))
{
	$ERRORS->Add(__('changemail.err.secret_wrong'));
}

######################################
######## NEW EMAIL CHECK #############

if ($email === '')
{
	$ERRORS->Add(__('changemail.err.email_required'));
}
else if (!filter_var($email, FILTER_VALIDATE_EMAIL))
{
	$ERRORS->Add(__('changemail.err.email_invalid'));
}
else if (strtolower($email) === $currentEmail)
{
	$ERRORS->Add(__('changemail.err.email_same'));
}
else if (EmailReservations::IsReserved(array('email' => $email)) === true)
{
	$ERRORS->Add(__('changemail.err.email_reserved'));
}
else if ($emailError = AccountsRegister::checkEmail($email))
{
	$ERRORS->Add(__('changemail.err.email_taken'));
}

$ERRORS->Check('/index.php?page=changemail');

######################################
######### CHECK FINANCES #############

$finance->SetCurrency(CURRENCY_GOLD);
$finance->SetAmount($changeEmailPrice);

if ($BalanceError = $finance->CheckBalance())
{
	if (is_array($BalanceError))
	{
		foreach ($BalanceError as $currency)
		{
			$ERRORS->Add(__('changemail.err.insufficient_balance'));
		}
	}
	else
	{
		$ERRORS->Add(__('changemail.err.balance_check'));
	}
}
unset($BalanceError);

$ERRORS->Check('/index.php?page=changemail');

##################################################
######## UPDATE ACCOUNT E-MAIL ADDRESS ###########

$columns = CORE_COLUMNS::get('accounts');

$logs->add('CHANGE_EMAIL', 'Starting log session for the Change E-mail service. Required currency: '.$changeEmailPrice.' Gold.', 'pending');

$update = $AUTH_DB->prepare("UPDATE `".$columns['self']."` SET `".$columns['email']."` = :email WHERE `".$columns['id']."` = :acc LIMIT 1;");
$update->bindParam(':email', $email, PDO::PARAM_STR);
$update->bindParam(':acc', $CURUSER->get('id'), PDO::PARAM_INT);
$update->execute();

if ($update->rowCount() > 0)
{
	$logs->update(false, 'The user\'s e-mail address has been successfully changed.', 'pending');

	$Charge = $finance->Charge('E-mail address change', CA_SOURCE_TYPE_PURCHASE);

	if ($Charge === true)
	{
		$logs->update(false, 'The user has been charged for the e-mail change.', 'ok');
	}
	else
	{
		$logs->update(false, 'The user was not charged for the e-mail change, website failed to update.', 'error');
	}
	unset($Charge);
	unset($finance);

	$ERRORS->triggerSuccess();
}
else
{
	$ERRORS->Add(__('changemail.err.failed'));
	$logs->update(false, 'The website failed to update the user\'s e-mail address.', 'error');
}

$ERRORS->Check('/index.php?page=changemail');

exit;
