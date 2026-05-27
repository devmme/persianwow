<?php
if (!defined('init_engine') && !defined('init_config'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

function support_ticket_category_name($category)
{
	switch ((int)$category)
	{
		case ST_CAT_ACCOUNT: return __('support.cat.account');
		case ST_CAT_BILLING: return __('support.cat.billing');
		case ST_CAT_TECHNICAL: return __('support.cat.technical');
		case ST_CAT_OTHER: return __('support.cat.other');
		default: return __('status.unknown');
	}
}

function support_ticket_status_name($status)
{
	switch ((int)$status)
	{
		case ST_STATUS_OPEN: return __('support.status.open');
		case ST_STATUS_WAITING: return __('support.status.waiting');
		case ST_STATUS_ANSWERED: return __('support.status.answered');
		case ST_STATUS_CLOSED: return __('support.status.closed');
		default: return __('status.unknown');
	}
}

function support_ticket_status_class($status)
{
	switch ((int)$status)
	{
		case ST_STATUS_OPEN: return 'is-open';
		case ST_STATUS_WAITING: return 'is-waiting';
		case ST_STATUS_ANSWERED: return 'is-answered';
		case ST_STATUS_CLOSED: return 'is-closed';
		default: return 'is-unknown';
	}
}

function support_ticket_category_class($category)
{
	switch ((int)$category)
	{
		case ST_CAT_ACCOUNT: return 'cat-account';
		case ST_CAT_BILLING: return 'cat-billing';
		case ST_CAT_TECHNICAL: return 'cat-technical';
		case ST_CAT_OTHER: return 'cat-other';
		default: return 'cat-other';
	}
}

function support_ticket_valid_categories()
{
	return array(ST_CAT_ACCOUNT, ST_CAT_BILLING, ST_CAT_TECHNICAL, ST_CAT_OTHER);
}

function support_ticket_avatar_url($accountRow)
{
	if (!$accountRow || !is_array($accountRow))
	{
		return './resources/avatars/rookie_avatar_1.jpg';
	}

	if (defined('AVATAR_TYPE_UPLOAD') && (int)$accountRow['avatarType'] === AVATAR_TYPE_UPLOAD && !empty($accountRow['avatar']))
	{
		return $accountRow['avatar'];
	}

	try
	{
		$gallery = new AvatarGallery();
		$avatar = $gallery->get((int)$accountRow['avatar']);
		if ($avatar)
		{
			return './resources/avatars/' . $avatar->string();
		}
	}
	catch (Exception $e)
	{
	}

	return './resources/avatars/rookie_avatar_1.jpg';
}

function support_ticket_message_author_name($msg, $viewerAccountId = 0)
{
	$isStaff = ((int)$msg['is_staff'] === 1);
	$name = isset($msg['displayName']) ? trim((string)$msg['displayName']) : '';

	if ($isStaff)
	{
		return $name !== '' ? $name : __('support.staff');
	}

	if ($name !== '')
	{
		return $name;
	}

	if ((int)$msg['account'] === (int)$viewerAccountId)
	{
		return __('support.you');
	}

	return __('support.you');
}

function support_ticket_message_author_role($msg, $viewerAccountId = 0)
{
	if ((int)$msg['is_staff'] === 1)
	{
		if (isset($msg['rank']) && $msg['rank'] !== '' && $msg['rank'] !== null)
		{
			return (new UserRank($msg['rank']))->string();
		}

		return __('support.staff');
	}

	if (isset($msg['rank']) && $msg['rank'] !== '' && $msg['rank'] !== null)
	{
		return (new UserRank($msg['rank']))->string();
	}

	if ((int)$msg['account'] === (int)$viewerAccountId)
	{
		return __('support.you');
	}

	return '';
}

function support_ticket_ensure_tables($DB)
{
	static $checked = false;
	if ($checked)
	{
		return true;
	}

	try
	{
		$DB->exec("CREATE TABLE IF NOT EXISTS `support_tickets` (
			`id` bigint NOT NULL AUTO_INCREMENT,
			`account` int NOT NULL DEFAULT '0',
			`subject` varchar(250) NOT NULL,
			`category` tinyint NOT NULL DEFAULT '4',
			`status` tinyint NOT NULL DEFAULT '0',
			`created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
			`updated` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
			PRIMARY KEY (`id`),
			KEY `account` (`account`),
			KEY `status` (`status`)
		) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4");

		$DB->exec("CREATE TABLE IF NOT EXISTS `support_ticket_messages` (
			`id` bigint NOT NULL AUTO_INCREMENT,
			`ticket` bigint NOT NULL DEFAULT '0',
			`account` int NOT NULL DEFAULT '0',
			`message` text NOT NULL,
			`is_staff` tinyint(1) NOT NULL DEFAULT '0',
			`created` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
			PRIMARY KEY (`id`),
			KEY `ticket` (`ticket`)
		) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4");
	}
	catch (Exception $e)
	{
		return false;
	}

	$checked = true;
	return true;
}
