<?PHP
if (!defined('init_executes'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'] . '/engine/helpers/support_tickets.php';
support_ticket_ensure_tables($DB);

$ERRORS->NewInstance('support_close');
$ERRORS->onSuccess(__('support.success_closed'), '/index.php?page=support');

$ticketId = isset($_POST['ticket']) ? (int)$_POST['ticket'] : 0;
$accountId = (int)$CURUSER->get('id');

if ($ticketId <= 0)
{
	$ERRORS->Add(__('support.err_not_found'));
}

$ERRORS->Check('/index.php?page=support');

$ticketStmt = $DB->prepare('SELECT * FROM `support_tickets` WHERE `id` = :id AND `account` = :acc LIMIT 1');
$ticketStmt->bindValue(':id', $ticketId, PDO::PARAM_INT);
$ticketStmt->bindValue(':acc', $accountId, PDO::PARAM_INT);
$ticketStmt->execute();
$ticket = $ticketStmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket)
{
	$ERRORS->Add(__('support.err_not_found'));
}

$ERRORS->Check('/index.php?page=support&id=' . $ticketId);

$updateTicket = $DB->prepare('UPDATE `support_tickets` SET `status` = :status WHERE `id` = :id LIMIT 1');
$updateTicket->bindValue(':status', ST_STATUS_CLOSED, PDO::PARAM_INT);
$updateTicket->bindValue(':id', $ticketId, PDO::PARAM_INT);
$updateTicket->execute();

$ERRORS->triggerSuccess('support_close');
