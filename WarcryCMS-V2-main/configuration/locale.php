<?php
if (!defined('init_config'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

// Site language: fa (Persian), en (English)
$config['Locale'] = 'fa';

// Right-to-left layout for Persian/Arabic
$config['LocaleRTL'] = true;

// HTML lang attribute
$config['LocaleLang'] = 'fa';

// Text direction: rtl or ltr (auto-derived from LocaleRTL when empty)
$config['LocaleDir'] = '';
