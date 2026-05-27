<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'] . '/engine/helpers/support_tickets.php';
support_ticket_ensure_tables($DB);

$warcryModernSupport = function_exists('warcry_use_modern_theme') && warcry_use_modern_theme();

$TPL->SetTitle(__('support.title'));

if ($warcryModernSupport)
{
	$TPL->SetParameters(array(
		'slider' => true,
		'topbar' => true,
	));
	$TPL->AddCSS('template/style/page-support.css', false, RESOURCE_LOAD_PRIO_LOW);
}

$TPL->LoadHeader();

$accountId = (int)$CURUSER->get('id');
$viewId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isNew = isset($_GET['new']);
$baseUrl = $config['BaseURL'];
$supportUrl = $baseUrl . '/index.php?page=support';
$accountUrl = $baseUrl . '/index.php?page=account';

function support_h($value)
{
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function support_render_badge($type, $class, $label)
{
	return '<span class="wc-support-badge ' . support_h($class) . '" data-type="' . support_h($type) . '">' . support_h($label) . '</span>';
}

function support_render_message($msg, $viewerAccountId)
{
	$isStaff = ((int)$msg['is_staff'] === 1);
	$authorName = support_ticket_message_author_name($msg, $viewerAccountId);
	$authorRole = support_ticket_message_author_role($msg, $viewerAccountId);
	$avatarUrl = support_ticket_avatar_url($msg);
	$rowClass = $isStaff ? 'wc-support-msg-row--staff' : 'wc-support-msg-row--user';
	$msgClass = $isStaff ? 'wc-support-msg--staff' : 'wc-support-msg--user';
	$profileClass = $isStaff ? 'wc-support-msg-profile--staff' : 'wc-support-msg-profile--user';

	ob_start();
	?>
	<div class="wc-support-msg-row <?php echo $rowClass; ?>">
		<aside class="wc-support-msg-profile <?php echo $profileClass; ?>">
			<img class="wc-support-msg-profile__avatar" src="<?php echo support_h($avatarUrl); ?>" alt="<?php echo support_h($authorName); ?>" width="40" height="40" loading="lazy" />
			<span class="wc-support-msg-profile__name"><?php echo support_h($authorName); ?></span>
			<?php if ($authorRole !== ''): ?>
			<span class="wc-support-msg-profile__role"><?php echo support_h($authorRole); ?></span>
			<?php endif; ?>
		</aside>
		<article class="wc-support-msg <?php echo $msgClass; ?>">
			<div class="wc-support-msg__head">
				<time class="wc-support-msg__time" datetime="<?php echo support_h($msg['created']); ?>"><?php echo support_h($msg['created']); ?></time>
			</div>
			<div class="wc-support-msg__body"><?php echo nl2br(support_h($msg['message'])); ?></div>
		</article>
	</div>
	<?php
	return ob_get_clean();
}

if ($warcryModernSupport)
{
?>
<div class="content_holder">
	<div class="wc-page-support">

		<div class="wc-support-intro">
			<h1 class="wc-support-intro__title"><?php echo __('account.panel_title'); ?></h1>
			<a class="wc-support-intro__back" href="<?php echo $accountUrl; ?>"><?php echo __('support.back_to_account'); ?></a>
		</div>

		<?php
		$error = $ERRORS->DoPrint(array('support_ticket', 'support_reply', 'support_close'));
		$success = $ERRORS->successPrint(array('support_ticket', 'support_reply', 'support_close'));
		if ($error || $success):
		?>
		<div class="wc-support-alerts">
			<?php
			if ($error)
			{
				echo $error;
			}
			if ($success)
			{
				echo $success;
			}
			unset($error, $success);
			?>
		</div>
		<?php endif; ?>

		<div class="wc-support-card">
			<?php if ($isNew): ?>
			<div class="wc-support-card__head">
				<div>
					<h2><?php echo __('support.new_ticket'); ?></h2>
					<p><?php echo __('support.new_ticket_desc'); ?></p>
				</div>
				<a class="wc-support-btn wc-support-btn--secondary" href="<?php echo $supportUrl; ?>"><?php echo __('support.back_to_list'); ?></a>
			</div>
			<div class="wc-support-card__body">
				<form class="wc-support-form" method="post" action="<?php echo $baseUrl; ?>/execute.php?take=submit_support_ticket">
					<div class="wc-support-form__group">
						<label for="support-category"><?php echo __('support.category'); ?></label>
						<select styled="true" id="support-category" name="category">
							<?php foreach (support_ticket_valid_categories() as $catId): ?>
							<option value="<?php echo (int)$catId; ?>"><?php echo support_ticket_category_name($catId); ?></option>
							<?php endforeach; ?>
						</select>
					</div>
					<div class="wc-support-form__group">
						<label for="support-subject"><?php echo __('support.subject'); ?></label>
						<input id="support-subject" name="subject" type="text" placeholder="<?php echo support_h(__('support.subject')); ?>" required />
					</div>
					<div class="wc-support-form__group">
						<label for="support-message"><?php echo __('support.message'); ?></label>
						<textarea id="support-message" name="message" placeholder="<?php echo support_h(__('support.message')); ?>" required></textarea>
					</div>
					<div class="wc-support-form__actions">
						<button class="wc-support-btn wc-support-btn--primary" type="submit"><?php echo support_h(__('support.submit')); ?></button>
						<a class="wc-support-btn wc-support-btn--ghost" href="<?php echo $supportUrl; ?>"><?php echo __('account.nav.back'); ?></a>
					</div>
				</form>
			</div>

			<?php elseif ($viewId > 0):
				$ticketStmt = $DB->prepare('SELECT * FROM `support_tickets` WHERE `id` = :id AND `account` = :acc LIMIT 1');
				$ticketStmt->bindValue(':id', $viewId, PDO::PARAM_INT);
				$ticketStmt->bindValue(':acc', $accountId, PDO::PARAM_INT);
				$ticketStmt->execute();
				$ticket = $ticketStmt->fetch(PDO::FETCH_ASSOC);

				if (!$ticket): ?>
			<div class="wc-support-card__head">
				<h2><?php echo __('support.title'); ?></h2>
			</div>
			<div class="wc-support-card__body">
				<div class="wc-support-empty">
					<div class="wc-support-empty__icon" aria-hidden="true">!</div>
					<p class="wc-support-empty__title"><?php echo __('support.err_not_found'); ?></p>
					<a class="wc-support-btn wc-support-btn--secondary" href="<?php echo $supportUrl; ?>"><?php echo __('support.back_to_list'); ?></a>
				</div>
			</div>
				<?php else:
					$msgStmt = $DB->prepare(
						'SELECT m.*, a.`displayName`, a.`avatar`, a.`avatarType`, a.`rank`
						FROM `support_ticket_messages` m
						LEFT JOIN `account_data` a ON a.`id` = m.`account`
						WHERE m.`ticket` = :id
						ORDER BY m.`id` ASC'
					);
					$msgStmt->bindValue(':id', $viewId, PDO::PARAM_INT);
					$msgStmt->execute();
					$messages = $msgStmt->fetchAll(PDO::FETCH_ASSOC);
					$isClosed = ((int)$ticket['status'] === ST_STATUS_CLOSED);
				?>
			<div class="wc-support-card__head">
				<div>
					<h2><?php echo __('support.ticket'); ?> #<?php echo (int)$ticket['id']; ?></h2>
				</div>
				<a class="wc-support-btn wc-support-btn--secondary" href="<?php echo $supportUrl; ?>"><?php echo __('support.back_to_list'); ?></a>
			</div>
			<div class="wc-support-card__body">
				<div class="wc-support-detail-head">
					<h3 class="wc-support-detail-head__title"><?php echo support_h($ticket['subject']); ?></h3>
					<div class="wc-support-detail-head__badges">
						<?php
						echo support_render_badge('category', support_ticket_category_class($ticket['category']), support_ticket_category_name($ticket['category']));
						echo support_render_badge('status', support_ticket_status_class($ticket['status']), support_ticket_status_name($ticket['status']));
						?>
					</div>
					<p class="wc-support-detail-head__meta">
						<span><?php echo __('support.created'); ?>: <?php echo support_h($ticket['created']); ?></span>
						<span><?php echo __('support.updated'); ?>: <?php echo support_h($ticket['updated']); ?></span>
					</p>
				</div>

				<div class="wc-support-thread">
					<?php foreach ($messages as $msg):
						echo support_render_message($msg, $accountId);
					endforeach; ?>
				</div>

				<?php if (!$isClosed): ?>
				<div class="wc-support-reply-box">
					<h3><?php echo __('support.reply'); ?></h3>
					<form class="wc-support-form" method="post" action="<?php echo $baseUrl; ?>/execute.php?take=support_ticket_reply">
						<input type="hidden" name="ticket" value="<?php echo (int)$ticket['id']; ?>" />
						<div class="wc-support-form__group">
							<textarea name="message" placeholder="<?php echo support_h(__('support.reply')); ?>" required></textarea>
						</div>
						<div class="wc-support-form__actions">
							<button class="wc-support-btn wc-support-btn--primary" type="submit"><?php echo support_h(__('support.send_reply')); ?></button>
						</div>
					</form>
					<form class="wc-support-form" method="post" action="<?php echo $baseUrl; ?>/execute.php?take=support_ticket_close" style="margin-top:14px;" onsubmit="return confirm('<?php echo support_h(__('support.close_confirm')); ?>');">
						<input type="hidden" name="ticket" value="<?php echo (int)$ticket['id']; ?>" />
						<div class="wc-support-form__actions">
							<button class="wc-support-btn wc-support-btn--danger" type="submit"><?php echo support_h(__('support.close_ticket')); ?></button>
						</div>
					</form>
				</div>
				<?php else: ?>
				<div class="wc-support-closed-notice">
					<span class="wc-support-closed-notice__icon" aria-hidden="true">&#10003;</span>
					<span><?php echo __('support.success_closed'); ?></span>
				</div>
				<?php endif; ?>
			</div>
				<?php endif; ?>

			<?php else:
				$listStmt = $DB->prepare('SELECT * FROM `support_tickets` WHERE `account` = :acc ORDER BY `updated` DESC LIMIT 50');
				$listStmt->bindValue(':acc', $accountId, PDO::PARAM_INT);
				$listStmt->execute();
				$tickets = $listStmt->fetchAll(PDO::FETCH_ASSOC);
				$ticketCount = count($tickets);
			?>
			<div class="wc-support-card__head">
				<div>
					<h2><?php echo __('support.title'); ?></h2>
					<p><?php echo __('support.list_desc'); ?></p>
				</div>
			</div>
			<div class="wc-support-card__body">
				<div class="wc-support-toolbar">
					<?php if ($ticketCount > 0): ?>
					<p class="wc-support-toolbar__count"><?php echo sprintf(__('support.ticket_count'), $ticketCount); ?></p>
					<?php else: ?>
					<span></span>
					<?php endif; ?>
					<a class="wc-support-btn wc-support-btn--primary" href="<?php echo $supportUrl; ?>&amp;new=1">
						<span class="wc-support-btn__icon" aria-hidden="true">+</span>
						<?php echo __('support.new_ticket'); ?>
					</a>
				</div>

				<?php if (!$tickets): ?>
				<div class="wc-support-empty">
					<div class="wc-support-empty__icon" aria-hidden="true">?</div>
					<p class="wc-support-empty__title"><?php echo __('support.no_tickets'); ?></p>
					<p class="wc-support-empty__desc"><?php echo __('support.empty_desc'); ?></p>
					<a class="wc-support-btn wc-support-btn--primary" href="<?php echo $supportUrl; ?>&amp;new=1"><?php echo __('support.create_first'); ?></a>
				</div>
				<?php else: ?>
				<ul class="wc-support-list">
					<?php foreach ($tickets as $row):
						$rowUrl = $supportUrl . '&amp;id=' . (int)$row['id'];
					?>
					<li class="wc-support-list__item">
						<a class="wc-support-ticket-row" href="<?php echo $rowUrl; ?>">
							<span class="wc-support-ticket-row__id">#<?php echo (int)$row['id']; ?></span>
							<span class="wc-support-ticket-row__main">
								<span class="wc-support-ticket-row__subject"><?php echo support_h($row['subject']); ?></span>
								<span class="wc-support-ticket-row__meta">
									<?php echo support_render_badge('category', support_ticket_category_class($row['category']), support_ticket_category_name($row['category'])); ?>
									<?php echo support_render_badge('status', support_ticket_status_class($row['status']), support_ticket_status_name($row['status'])); ?>
								</span>
							</span>
							<time class="wc-support-ticket-row__date" datetime="<?php echo support_h($row['updated']); ?>"><?php echo support_h($row['updated']); ?></time>
						</a>
					</li>
					<?php endforeach; ?>
				</ul>
				<?php endif; ?>
			</div>
			<?php endif; ?>
		</div>

	</div>
</div>
<?php
}
else
{
?>
<div class="content_holder">
    <div class="sub-page-title">
        <div id="title"><h1><?php echo __('account.panel_title'); ?><p></p><span></span></h1></div>
    </div>

    <div class="container_2 account" align="center">
        <div class="cont-image">
            <?php
            if ($error = $ERRORS->DoPrint(array('support_ticket', 'support_reply', 'support_close')))
            {
                echo $error, '<br><br>';
            }
            if ($success = $ERRORS->successPrint(array('support_ticket', 'support_reply', 'support_close')))
            {
                echo $success, '<br><br>';
            }
            unset($error, $success);
            ?>

            <div class="container_3 account_sub_header">
                <div class="grad">
                    <div class="page-title"><?php echo __('support.title'); ?></div>
                    <a href="<?php echo $accountUrl; ?>"><?php echo __('support.back_to_account'); ?></a>
                </div>
            </div>

            <?php if ($isNew): ?>
            <div class="holder-bugtracker-form container_3 account-wide" align="left" style="padding:36px">
                <form method="post" action="<?php echo $baseUrl; ?>/execute.php?take=submit_support_ticket">
                    <label><?php echo __('support.category'); ?></label><br/>
                    <select styled="true" name="category" style="margin:0 0 15px 0;">
                        <?php foreach (support_ticket_valid_categories() as $catId): ?>
                        <option value="<?php echo (int)$catId; ?>"><?php echo support_ticket_category_name($catId); ?></option>
                        <?php endforeach; ?>
                    </select><br/>
                    <input name="subject" type="text" placeholder="<?php echo support_h(__('support.subject')); ?>" style="margin:0 0 15px 0;" />
                    <textarea name="message" style="display:block; float:none; width:800px; height:220px; margin:0 0 15px 0;" placeholder="<?php echo support_h(__('support.message')); ?>"></textarea>
                    <input type="submit" value="<?php echo support_h(__('support.submit')); ?>" />
                    <a href="<?php echo $supportUrl; ?>" style="margin-left:12px;"><?php echo __('account.nav.back'); ?></a>
                </form>
            </div>

            <?php elseif ($viewId > 0):
                $ticketStmt = $DB->prepare('SELECT * FROM `support_tickets` WHERE `id` = :id AND `account` = :acc LIMIT 1');
                $ticketStmt->bindValue(':id', $viewId, PDO::PARAM_INT);
                $ticketStmt->bindValue(':acc', $accountId, PDO::PARAM_INT);
                $ticketStmt->execute();
                $ticket = $ticketStmt->fetch(PDO::FETCH_ASSOC);

                if (!$ticket): ?>
                    <div class="container_3 account-wide" style="padding:24px;"><?php echo __('support.err_not_found'); ?></div>
                <?php else:
                    $msgStmt = $DB->prepare('SELECT * FROM `support_ticket_messages` WHERE `ticket` = :id ORDER BY `id` ASC');
                    $msgStmt->bindValue(':id', $viewId, PDO::PARAM_INT);
                    $msgStmt->execute();
                    $messages = $msgStmt->fetchAll(PDO::FETCH_ASSOC);
                    $isClosed = ((int)$ticket['status'] === ST_STATUS_CLOSED);
                ?>
                <div class="container_3 account-wide" align="left" style="padding:24px;">
                    <h2 style="margin-bottom:8px;">#<?php echo (int)$ticket['id']; ?> — <?php echo support_h($ticket['subject']); ?></h2>
                    <p style="margin-bottom:16px;">
                        <?php echo __('support.category'); ?>: <?php echo support_h(support_ticket_category_name($ticket['category'])); ?> |
                        <?php echo __('support.status'); ?>: <?php echo support_h(support_ticket_status_name($ticket['status'])); ?> |
                        <?php echo __('support.created'); ?>: <?php echo support_h($ticket['created']); ?>
                    </p>

                    <?php foreach ($messages as $msg): ?>
                    <div class="container_3" style="padding:16px; margin-bottom:12px; background:rgba(0,0,0,0.25);">
                        <strong><?php echo ((int)$msg['is_staff'] === 1) ? __('support.staff') : __('support.you'); ?></strong>
                        <span style="opacity:0.7; margin-left:8px;"><?php echo support_h($msg['created']); ?></span>
                        <div style="margin-top:8px; white-space:pre-wrap;"><?php echo nl2br(support_h($msg['message'])); ?></div>
                    </div>
                    <?php endforeach; ?>

                    <?php if (!$isClosed): ?>
                    <form method="post" action="<?php echo $baseUrl; ?>/execute.php?take=support_ticket_reply" style="margin-top:20px;">
                        <input type="hidden" name="ticket" value="<?php echo (int)$ticket['id']; ?>" />
                        <textarea name="message" style="display:block; width:100%; max-width:800px; height:140px; margin-bottom:12px;" placeholder="<?php echo support_h(__('support.reply')); ?>"></textarea>
                        <input type="submit" value="<?php echo support_h(__('support.send_reply')); ?>" />
                    </form>
                    <?php endif; ?>

                    <form method="post" action="<?php echo $baseUrl; ?>/execute.php?take=support_ticket_close" style="margin-top:16px;">
                        <input type="hidden" name="ticket" value="<?php echo (int)$ticket['id']; ?>" />
                        <input type="submit" value="<?php echo support_h(__('support.close_ticket')); ?>" />
                    </form>
                </div>
                <?php endif; ?>

            <?php else:
                $listStmt = $DB->prepare('SELECT * FROM `support_tickets` WHERE `account` = :acc ORDER BY `updated` DESC LIMIT 50');
                $listStmt->bindValue(':acc', $accountId, PDO::PARAM_INT);
                $listStmt->execute();
                $tickets = $listStmt->fetchAll(PDO::FETCH_ASSOC);
            ?>
            <div class="container_3 account-wide" align="left" style="padding:24px;">
                <p style="margin-bottom:16px;">
                    <a href="<?php echo $supportUrl; ?>&amp;new=1" class="button"><?php echo __('support.new_ticket'); ?></a>
                </p>

                <?php if (!$tickets): ?>
                    <p><?php echo __('support.no_tickets'); ?> <a href="<?php echo $supportUrl; ?>&amp;new=1"><?php echo __('support.create_first'); ?></a></p>
                <?php else: ?>
                <table class="datatable" style="width:100%;">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th><?php echo __('support.subject'); ?></th>
                            <th><?php echo __('support.category'); ?></th>
                            <th><?php echo __('support.status'); ?></th>
                            <th><?php echo __('support.updated'); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($tickets as $row): ?>
                        <tr>
                            <td><a href="<?php echo $supportUrl; ?>&amp;id=<?php echo (int)$row['id']; ?>">#<?php echo (int)$row['id']; ?></a></td>
                            <td><a href="<?php echo $supportUrl; ?>&amp;id=<?php echo (int)$row['id']; ?>"><?php echo support_h($row['subject']); ?></a></td>
                            <td><?php echo support_h(support_ticket_category_name($row['category'])); ?></td>
                            <td><?php echo support_h(support_ticket_status_name($row['status'])); ?></td>
                            <td><?php echo support_h($row['updated']); ?></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <div class="clear"></div>
        </div>
    </div>
</div>
<?php
}

$TPL->LoadFooter();
?>
