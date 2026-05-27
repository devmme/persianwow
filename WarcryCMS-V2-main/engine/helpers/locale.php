<?php
if (!defined('init_engine') && !defined('init_config'))
{
	header('HTTP/1.0 404 not found');
	exit;
}

$WARCRY_LANG = array();
$WARCRY_LANG_LOADED = false;

function warcry_locale_list()
{
	return array(
		'en' => array(
			'label' => 'English',
			'lang' => 'en',
			'rtl' => false,
		),
		'fa' => array(
			'label' => 'Persian (فارسی)',
			'lang' => 'fa',
			'rtl' => true,
		),
	);
}

function warcry_locale_init($forceReload = false)
{
	global $config, $WARCRY_LANG, $WARCRY_LANG_LOADED;

	if ($WARCRY_LANG_LOADED && !$forceReload)
	{
		return;
	}

	$locale = isset($config['Locale']) ? (string)$config['Locale'] : 'en';
	$langFile = dirname(__DIR__) . '/locale/' . preg_replace('/[^a-z0-9_-]/i', '', $locale) . '.php';

	$WARCRY_LANG = array();
	if (is_file($langFile))
	{
		$loaded = include $langFile;
		if (is_array($loaded))
		{
			$WARCRY_LANG = $loaded;
		}
	}

	$WARCRY_LANG_LOADED = true;
}

function warcry_locale_set($locale)
{
	global $config;

	$list = warcry_locale_list();
	if (!isset($list[$locale]))
	{
		$locale = 'en';
	}

	$meta = $list[$locale];
	$config['Locale'] = $locale;
	$config['LocaleLang'] = $meta['lang'];
	$config['LocaleRTL'] = (bool)$meta['rtl'];
	$config['LocaleDir'] = $meta['rtl'] ? 'rtl' : 'ltr';

	warcry_locale_init(true);
}

function warcry_locale_apply_site_settings()
{
	global $config;

	if (!function_exists('warcry_site_setting'))
	{
		return;
	}

	$fileDefault = isset($config['Locale']) ? (string)$config['Locale'] : 'en';
	$locale = warcry_site_setting('site_locale', $fileDefault);
	warcry_locale_set($locale);
}

function warcry_use_modern_theme()
{
	return warcry_is_rtl() || warcry_html_lang() === 'fa';
}

function warcry_locale_sync_config()
{
	global $config;

	if (!function_exists('__'))
	{
		return;
	}

	if (isset($config['FACEBOOK']) && is_array($config['FACEBOOK']))
	{
		$config['FACEBOOK']['liked_text'] = __('social.facebook_liked');
	}
	if (isset($config['TWITTER']) && is_array($config['TWITTER']))
	{
		$config['TWITTER']['following_text'] = __('social.twitter_following');
	}
}

function warcry_is_rtl()
{
	global $config;

	if (!empty($config['LocaleDir']))
	{
		return strtolower((string)$config['LocaleDir']) === 'rtl';
	}

	return !empty($config['LocaleRTL']);
}

function warcry_html_lang()
{
	global $config;

	if (!empty($config['LocaleLang']))
	{
		return (string)$config['LocaleLang'];
	}

	return isset($config['Locale']) ? (string)$config['Locale'] : 'en';
}

function warcry_html_dir()
{
	global $config;

	if (!empty($config['LocaleDir']))
	{
		return strtolower((string)$config['LocaleDir']) === 'rtl' ? 'rtl' : 'ltr';
	}

	return warcry_is_rtl() ? 'rtl' : 'ltr';
}

function warcry_locale_body_class()
{
	$classes = array('locale-' . preg_replace('/[^a-z0-9_-]/i', '', warcry_html_lang()));

	if (warcry_is_rtl())
	{
		$classes[] = 'locale-rtl';
	}

	return implode(' ', $classes);
}

/**
 * Translate a string key. Optional :name placeholders in $replace.
 */
function __($key, array $replace = array())
{
	global $WARCRY_LANG;

	if (!$GLOBALS['WARCRY_LANG_LOADED'])
	{
		warcry_locale_init();
	}

	$text = isset($WARCRY_LANG[$key]) ? $WARCRY_LANG[$key] : $key;

	foreach ($replace as $name => $value)
	{
		$text = str_replace(':' . $name, (string)$value, $text);
	}

	return $text;
}

/**
 * Sidebar label: use locale map when key exists, else raw config value.
 */
function warcry_sidebar_label($kind, $value)
{
	$value = trim((string)$value);
	if ($value === '')
	{
		return '';
	}

	$slug = preg_replace('/[^a-z0-9]+/i', '_', strtolower($value));
	$slug = trim($slug, '_');
	$key = 'sidebar.realm_' . $kind . '.' . $slug;
	$translated = __($key);

	return ($translated !== $key) ? $translated : $value;
}

function warcry_lang_js()
{
	global $WARCRY_LANG;

	if (!$GLOBALS['WARCRY_LANG_LOADED'])
	{
		warcry_locale_init();
	}

	$keys = array(
		'status.online',
		'status.offline',
		'status.unknown',
		'search.title',
		'search.placeholder',
		'boosts.err.no_selection',
		'boosts.err.unexpected',
		'levels.summary_empty',
		'levels.gold_coins_short',
		'levels.err.no_character',
		'levels.err.no_package',
		'faction.summary_empty',
		'faction.gold_coins_short',
		'faction.faction_alliance',
		'faction.faction_horde',
		'faction.err.no_character',
		'faction.err.insufficient_balance',
	);

	$out = array();
	foreach ($keys as $key)
	{
		$out[$key] = isset($WARCRY_LANG[$key]) ? $WARCRY_LANG[$key] : $key;
	}

	return $out;
}
