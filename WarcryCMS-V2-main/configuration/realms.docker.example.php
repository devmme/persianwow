<?php
if (!defined('init_config'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

// Copy to realms.custom.php when using AzerothCore Docker.
$realms_config[1] = array(
    'name'          => 'Doctorwow',
    'descr'         => 'فیکس ترین سرور ورد آف وارکرفت ایرانی',
    'realm_type'    => 'Blizzlike',
    'expansion'     => 'Wrath of the Lich King',
    'rates'         => '1x',
    'website_note'  => '',
    'active'        => 1,
    'Database'      => array(
        'host'      => '127.0.0.1',
        'port'      => '3306',
        'name'      => 'acore_characters',
        'user'      => 'root',
        'pass'      => 'password',
        'encoding'  => 'utf8mb4'
    ),
    'address'       => '127.0.0.1',
    'port'          => '8085',
    'soap_protocol' => 'http',
    'soap_address'  => '127.0.0.1',
    'soap_port'     => '7878',
    'soap_user'     => '',
    'soap_pass'     => '',
    'UPDATE_TIME'   => '10 minutes',
);
