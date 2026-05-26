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

function support_ticket_valid_categories()
{
	return array(ST_CAT_ACCOUNT, ST_CAT_BILLING, ST_CAT_TECHNICAL, ST_CAT_OTHER);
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
