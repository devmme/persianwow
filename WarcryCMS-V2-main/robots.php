<?php

include_once __DIR__ . '/engine/initialize.php';

header('Content-Type: text/plain; charset=UTF-8');

$discourage = function_exists('warcry_discourage_search_indexing') && warcry_discourage_search_indexing();

if ($discourage)
{
	echo "User-agent: *\nDisallow: /\n";
	exit;
}

echo "User-agent: *\nAllow: /\n";
