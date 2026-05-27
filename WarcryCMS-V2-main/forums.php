<?php

include_once 'engine/initialize.php';

define('init_pages', true);
define('is_forums', true);

require_once $config['RootPath'].'/engine/helpers/account_modules.php';
if (!warcry_forums_enabled())
{
	$TPL->SetTitle(function_exists('__') ? __('forums.disabled_title') : 'Forums disabled');
	$TPL->SetParameter('topbar', true);
	$TPL->LoadHeader();
	$homeUrl = $config['BaseURL'].'/index.php?page=home';
	$msg = function_exists('__') ? __('forums.disabled_message') : 'The forums are currently disabled.';
	echo '<div class="content_holder"><div class="container_2"><div class="cont-image"><div class="container_3"><div class="grad"><p style="padding:30px;text-align:center;">', htmlspecialchars($msg, ENT_QUOTES, 'UTF-8'), '</p><p style="text-align:center;"><a href="', htmlspecialchars($homeUrl, ENT_QUOTES, 'UTF-8'), '">', (function_exists('__') ? __('nav.home') : 'Home'), '</a></p></div></div></div></div></div>';
	$TPL->LoadFooter();
	Shutdown::Execute();
	exit;
}

$pageName = (isset($_GET['page']) && $_GET['page'] !== '') ? preg_replace('/[^a-zA-Z0-9_\-=]/', '', (string)$_GET['page']) : 'home';

//list the allowed pages
$allowed = array(
	'home',
	'forum',
	'topic',
	'post_topic',
	'post_reply',
	'edit_reply',
);

//Check for notifications
if ($pageName != 'notification' and $NOTIFICATIONS->Check())
{
	//append the current page URL to the first notification for return
	if ($NOTIFICATIONS->AppendUrlToFirst())
	{
		//Go to the notifications page
		$NOTIFICATIONS->Launch();
	}
}

//Moving this to the page itself
//$CORE->LoadHeader();

if (in_array($pageName, $allowed))
{
	if (!file_exists($config['RootPath'] . '/template/forums/pages/'.$pageName.'.php'))
	{
		echo 'Error: The page file is missing.';
	}
	else
	{
		//Load my forum base module
		$CORE->load_CoreModule('forums.base');
		
		//load the page
		include_once $config['RootPath'] . '/template/forums/pages/'.$pageName.'.php';
	}
}
else
{
	echo 'Error: Page not allowed.';
}

//Moving this to the page itself
//$CORE->LoadFooter();

//free up some memory
unset($allowed);
unset($pageName);

//Run a complete shutdown
Shutdown::Execute();

exit;