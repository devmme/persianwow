<?PHP
if (!defined('init_executes'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'] . '/engine/helpers/support_tickets.php';
support_ticket_ensure_tables($DB);

$ERRORS->NewInstance('support_ticket');
$ERRORS->onSuccess(__('support.success_created'), '/index.php?page=support');

$subject = isset($_POST['subject']) ? trim((string)$_POST['subject']) : '';
$message = isset($_POST['message']) ? trim((string)$_POST['message']) : '';
$category = isset($_POST['category']) ? (int)$_POST['category'] : 0;

if ($subject === '')
{
	$ERRORS->Add(__('support.err_subject'));
}
else if (strlen($subject) > 250)
{
	$ERRORS->Add(__('support.err_subject'));
}
if ($message === '')
{
	$ERRORS->Add(__('support.err_message'));
}
if (!in_array($category, support_ticket_valid_categories(), true))
{
	$ERRORS->Add(__('support.err_category'));
}

$ERRORS->Check('/index.php?page=support&new=1');

$accountId = (int)$CURUSER->get('id');

$insertTicket = $DB->prepare('INSERT INTO `support_tickets` (`account`, `subject`, `category`, `status`) VALUES (:acc, :subject, :category, :status)');
$insertTicket->bindValue(':acc', $accountId, PDO::PARAM_INT);
$insertTicket->bindValue(':subject', $subject, PDO::PARAM_STR);
$insertTicket->bindValue(':category', $category, PDO::PARAM_INT);
$insertTicket->bindValue(':status', ST_STATUS_OPEN, PDO::PARAM_INT);
$insertTicket->execute();

$ticketId = (int)$DB->lastInsertId();

$insertMessage = $DB->prepare('INSERT INTO `support_ticket_messages` (`ticket`, `account`, `message`, `is_staff`) VALUES (:ticket, :acc, :message, 0)');
$insertMessage->bindValue(':ticket', $ticketId, PDO::PARAM_INT);
$insertMessage->bindValue(':acc', $accountId, PDO::PARAM_INT);
$insertMessage->bindValue(':message', $message, PDO::PARAM_STR);
$insertMessage->execute();

$ERRORS->triggerSuccess('support_ticket');
