<?php
if (!defined('init_executes'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

require_once $config['RootPath'] . '/engine/helpers/support_tickets.php';
support_ticket_ensure_tables($DB);

$canManage = $CURUSER->getPermissions()->isAllowed(PERMISSION_PREV_BUGTRACKER)
	|| $CURUSER->getPermissions()->isAllowed(PERMISSION_TICKETS);

if (!$canManage)
{
	header('Location: index.php?page=support-tickets&error=1');
	exit;
}

$action = isset($_GET['action']) ? $_GET['action'] : 'reply';
$ticketId = isset($_POST['ticket']) ? (int)$_POST['ticket'] : 0;
$message = isset($_POST['message']) ? trim((string)$_POST['message']) : '';
$staffId = (int)$CURUSER->get('id');

if ($ticketId <= 0)
{
	header('Location: index.php?page=support-tickets&error=1');
	exit;
}

$ticketStmt = $DB->prepare('SELECT * FROM `support_tickets` WHERE `id` = :id LIMIT 1');
$ticketStmt->bindValue(':id', $ticketId, PDO::PARAM_INT);
$ticketStmt->execute();
$ticket = $ticketStmt->fetch(PDO::FETCH_ASSOC);

if (!$ticket)
{
	header('Location: index.php?page=support-tickets&error=1');
	exit;
}

if ($action === 'close')
{
	$updateTicket = $DB->prepare('UPDATE `support_tickets` SET `status` = :status WHERE `id` = :id LIMIT 1');
	$updateTicket->bindValue(':status', ST_STATUS_CLOSED, PDO::PARAM_INT);
	$updateTicket->bindValue(':id', $ticketId, PDO::PARAM_INT);
	$updateTicket->execute();
	header('Location: index.php?page=support-tickets&view=' . $ticketId . '&closed=1');
	exit;
}

if ($message === '')
{
	header('Location: index.php?page=support-tickets&view=' . $ticketId . '&error=1');
	exit;
}

$insertMessage = $DB->prepare('INSERT INTO `support_ticket_messages` (`ticket`, `account`, `message`, `is_staff`) VALUES (:ticket, :acc, :message, 1)');
$insertMessage->bindValue(':ticket', $ticketId, PDO::PARAM_INT);
$insertMessage->bindValue(':acc', $staffId, PDO::PARAM_INT);
$insertMessage->bindValue(':message', $message, PDO::PARAM_STR);
$insertMessage->execute();

$updateTicket = $DB->prepare('UPDATE `support_tickets` SET `status` = :status WHERE `id` = :id LIMIT 1');
$updateTicket->bindValue(':status', ST_STATUS_WAITING, PDO::PARAM_INT);
$updateTicket->bindValue(':id', $ticketId, PDO::PARAM_INT);
$updateTicket->execute();

header('Location: index.php?page=support-tickets&view=' . $ticketId . '&saved=1');
exit;
