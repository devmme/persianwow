<?php
if (!defined('init_config'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$config['DatabaseHost'] = '127.0.0.1';
$config['DatabasePort'] = '3307';
$config['DatabaseUser'] = 'warcry';
$config['DatabasePass'] = 'your_password_here';
$config['DatabaseName'] = 'warcry';
$config['DatabaseEncoding'] = 'utf8mb4';
