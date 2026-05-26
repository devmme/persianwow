<?php
if (!defined('init_pages'))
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
	$CORE->ErrorBox('You do not have the required permissions.');
}

function admin_support_h($value)
{
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$viewId = isset($_GET['view']) ? (int)$_GET['view'] : 0;
$statusFilter = isset($_GET['status']) ? $_GET['status'] : 'open';
if (!in_array($statusFilter, array('open', 'closed', 'all'), true))
{
	$statusFilter = 'open';
}
?>
<nav id="secondary" class="disable-tabbing">
  <ul>
    <li class="<?php echo $viewId ? '' : 'current'; ?>"><a href="index.php?page=support-tickets">Support Tickets</a></li>
    <?php if ($viewId): ?><li class="current"><a href="#maintab">Ticket #<?php echo (int)$viewId; ?></a></li><?php endif; ?>
  </ul>
</nav>
<section id="content">
<div class="tab" id="maintab">
  <h2>Website Support Tickets</h2>
  <p>Player support requests submitted from the account panel.</p>
  <br/>

<?php if ($viewId > 0):
	$ticketStmt = $DB->prepare('SELECT t.*, a.displayName FROM `support_tickets` t LEFT JOIN `account_data` a ON a.id = t.account WHERE t.id = :id LIMIT 1');
	$ticketStmt->bindValue(':id', $viewId, PDO::PARAM_INT);
	$ticketStmt->execute();
	$ticket = $ticketStmt->fetch(PDO::FETCH_ASSOC);

	if (!$ticket): ?>
		<div class="notice">Ticket not found.</div>
	<?php else:
		$msgStmt = $DB->prepare('SELECT m.*, a.displayName FROM `support_ticket_messages` m LEFT JOIN `account_data` a ON a.id = m.account WHERE m.ticket = :id ORDER BY m.id ASC');
		$msgStmt->bindValue(':id', $viewId, PDO::PARAM_INT);
		$msgStmt->execute();
		$messages = $msgStmt->fetchAll(PDO::FETCH_ASSOC);
	?>
	<div class="admin-card" style="margin-bottom:16px;">
		<h3>#<?php echo (int)$ticket['id']; ?> — <?php echo admin_support_h($ticket['subject']); ?></h3>
		<p>
			User: <?php echo admin_support_h($ticket['displayName'] ? $ticket['displayName'] : ('#' . (int)$ticket['account'])); ?> |
			Category: <?php echo admin_support_h(support_ticket_category_name($ticket['category'])); ?> |
			Status: <?php echo admin_support_h(support_ticket_status_name($ticket['status'])); ?> |
			Updated: <?php echo admin_support_h($ticket['updated']); ?>
		</p>
	</div>

	<?php foreach ($messages as $msg): ?>
	<div class="admin-card" style="margin-bottom:12px;">
		<strong><?php echo ((int)$msg['is_staff'] === 1) ? 'Staff' : admin_support_h($msg['displayName']); ?></strong>
		<span style="opacity:0.7; margin-left:8px;"><?php echo admin_support_h($msg['created']); ?></span>
		<div style="margin-top:8px; white-space:pre-wrap;"><?php echo nl2br(admin_support_h($msg['message'])); ?></div>
	</div>
	<?php endforeach; ?>

	<?php if ((int)$ticket['status'] !== ST_STATUS_CLOSED): ?>
	<form class="admin-card wc-form-card" method="post" action="execute.php?take=support_ticket_manage&action=reply">
		<input type="hidden" name="ticket" value="<?php echo (int)$ticket['id']; ?>" />
		<label>Staff reply</label>
		<textarea name="message" rows="6" style="width:100%;"></textarea>
		<div class="form-actions" style="margin-top:12px;">
			<button type="submit">Send Reply</button>
			<button type="submit" formaction="execute.php?take=support_ticket_manage&amp;action=close">Close Ticket</button>
			<a class="button secondary" href="index.php?page=support-tickets">Back to list</a>
		</div>
	</form>
	<?php else: ?>
	<p><a class="button secondary" href="index.php?page=support-tickets">Back to list</a></p>
	<?php endif; ?>
	<?php endif; ?>

<?php else:
	$sql = 'SELECT t.*, a.displayName FROM `support_tickets` t LEFT JOIN `account_data` a ON a.id = t.account';
	$params = array();
	if ($statusFilter === 'open')
	{
		$sql .= ' WHERE t.status != :closed';
		$params[':closed'] = ST_STATUS_CLOSED;
	}
	else if ($statusFilter === 'closed')
	{
		$sql .= ' WHERE t.status = :closed';
		$params[':closed'] = ST_STATUS_CLOSED;
	}
	$sql .= ' ORDER BY t.updated DESC LIMIT 100';
	$listStmt = $DB->prepare($sql);
	$listStmt->execute($params);
	$tickets = $listStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<form method="get" style="margin-bottom:16px;">
	<input type="hidden" name="page" value="support-tickets" />
	<select name="status">
		<option value="open" <?php echo $statusFilter === 'open' ? 'selected' : ''; ?>>Open</option>
		<option value="closed" <?php echo $statusFilter === 'closed' ? 'selected' : ''; ?>>Closed</option>
		<option value="all" <?php echo $statusFilter === 'all' ? 'selected' : ''; ?>>All</option>
	</select>
	<button type="submit">Filter</button>
</form>

<table class="datatable">
	<thead>
		<tr>
			<th>ID</th>
			<th>Subject</th>
			<th>User</th>
			<th>Category</th>
			<th>Status</th>
			<th>Updated</th>
			<th>Actions</th>
		</tr>
	</thead>
	<tbody>
	<?php foreach ($tickets as $row): ?>
		<tr>
			<td>#<?php echo (int)$row['id']; ?></td>
			<td><?php echo admin_support_h($row['subject']); ?></td>
			<td><?php echo admin_support_h($row['displayName'] ? $row['displayName'] : ('#' . (int)$row['account'])); ?></td>
			<td><?php echo admin_support_h(support_ticket_category_name($row['category'])); ?></td>
			<td><?php echo admin_support_h(support_ticket_status_name($row['status'])); ?></td>
			<td><?php echo admin_support_h($row['updated']); ?></td>
			<td><a class="button" href="index.php?page=support-tickets&amp;view=<?php echo (int)$row['id']; ?>">View</a></td>
		</tr>
	<?php endforeach; ?>
	<?php if (!$tickets): ?><tr><td colspan="7">No tickets found.</td></tr><?php endif; ?>
	</tbody>
</table>
<?php endif; ?>
</div>
</section>
