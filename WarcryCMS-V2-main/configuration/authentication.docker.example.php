<?php
if (!defined('init_config'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

// AzerothCore Docker (ac-database on localhost:3306) — copy to authentication.local.php when Docker is running.
$auth_config['DatabaseHost'] = '127.0.0.1';
$auth_config['DatabasePort'] = '3306';
$auth_config['DatabaseUser'] = 'root';
$auth_config['DatabasePass'] = 'password';
$auth_config['DatabaseName'] = 'acore_auth';
$auth_config['DatabaseEncoding'] = 'utf8mb4';
