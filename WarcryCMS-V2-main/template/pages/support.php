<?php
if (!defined('init_pages'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$CORE->loggedInOrReturn();

require_once $config['RootPath'] . '/engine/helpers/support_tickets.php';
support_ticket_ensure_tables($DB);

$TPL->SetTitle(__('support.title'));
$TPL->AddCSS('template/style/page-bugtracker-all.css');
$TPL->LoadHeader();

$accountId = (int)$CURUSER->get('id');
$viewId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$isNew = isset($_GET['new']);

function support_h($value)
{
	return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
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
                    <a href="<?php echo $config['BaseURL'], '/index.php?page=account'; ?>"><?php echo __('support.back_to_account'); ?></a>
                </div>
            </div>

            <?php if ($isNew): ?>
            <div class="holder-bugtracker-form container_3 account-wide" align="left" style="padding:36px">
                <form method="post" action="<?php echo $config['BaseURL']; ?>/execute.php?take=submit_support_ticket">
                    <label><?php echo __('support.category'); ?></label><br/>
                    <select styled="true" name="category" style="margin:0 0 15px 0;">
                        <?php foreach (support_ticket_valid_categories() as $catId): ?>
                        <option value="<?php echo (int)$catId; ?>"><?php echo support_ticket_category_name($catId); ?></option>
                        <?php endforeach; ?>
                    </select><br/>
                    <input name="subject" type="text" placeholder="<?php echo support_h(__('support.subject')); ?>" style="margin:0 0 15px 0;" />
                    <textarea name="message" style="display:block; float:none; width:800px; height:220px; margin:0 0 15px 0;" placeholder="<?php echo support_h(__('support.message')); ?>"></textarea>
                    <input type="submit" value="<?php echo support_h(__('support.submit')); ?>" />
                    <a href="<?php echo $config['BaseURL']; ?>/index.php?page=support" style="margin-left:12px;"><?php echo __('account.nav.back'); ?></a>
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
                    <form method="post" action="<?php echo $config['BaseURL']; ?>/execute.php?take=support_ticket_reply" style="margin-top:20px;">
                        <input type="hidden" name="ticket" value="<?php echo (int)$ticket['id']; ?>" />
                        <textarea name="message" style="display:block; width:100%; max-width:800px; height:140px; margin-bottom:12px;" placeholder="<?php echo support_h(__('support.reply')); ?>"></textarea>
                        <input type="submit" value="<?php echo support_h(__('support.send_reply')); ?>" />
                    </form>
                    <?php endif; ?>

                    <form method="post" action="<?php echo $config['BaseURL']; ?>/execute.php?take=support_ticket_close" style="margin-top:16px;">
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
                    <a href="<?php echo $config['BaseURL']; ?>/index.php?page=support&amp;new=1" class="button"><?php echo __('support.new_ticket'); ?></a>
                </p>

                <?php if (!$tickets): ?>
                    <p><?php echo __('support.no_tickets'); ?> <a href="<?php echo $config['BaseURL']; ?>/index.php?page=support&amp;new=1"><?php echo __('support.create_first'); ?></a></p>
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
                            <td><a href="<?php echo $config['BaseURL']; ?>/index.php?page=support&amp;id=<?php echo (int)$row['id']; ?>">#<?php echo (int)$row['id']; ?></a></td>
                            <td><a href="<?php echo $config['BaseURL']; ?>/index.php?page=support&amp;id=<?php echo (int)$row['id']; ?>"><?php echo support_h($row['subject']); ?></a></td>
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
$TPL->LoadFooter();
?>
