<?php
if (!function_exists('warcry_site_setting')) {
    function warcry_site_setting($name, $default = '') {
        if (!isset($GLOBALS['DB']) || !$GLOBALS['DB']) return $default;
        try {
            $GLOBALS['DB']->query("CREATE TABLE IF NOT EXISTS `site_settings` (`name` varchar(64) NOT NULL, `value` text NOT NULL, PRIMARY KEY (`name`)) ENGINE=MyISAM DEFAULT CHARSET=utf8");
            $q = $GLOBALS['DB']->prepare("SELECT `value` FROM `site_settings` WHERE `name`=? LIMIT 1");
            $q->execute(array($name));
            $v = $q->fetchColumn();
            return ($v === false) ? $default : $v;
        } catch (Exception $e) { return $default; }
    }
}

if (!function_exists('warcry_discourage_search_indexing')) {
    function warcry_discourage_search_indexing() {
        return warcry_site_setting('discourage_search_indexing', '0') === '1';
    }
}

if (!function_exists('warcry_site_favicon_path')) {
    function warcry_site_favicon_path() {
        $path = trim((string)warcry_site_setting('favicon_path', ''));
        if ($path === '') {
            $path = trim((string)warcry_site_setting('favicon', 'template/style/images/favicon.ico'));
        }
        if ($path === '') {
            $path = 'template/style/images/favicon.ico';
        }
        if (!preg_match('~^https?://~i', $path)) {
            $path = ltrim($path, '/');
        }
        return $path;
    }
}

if (!function_exists('warcry_site_favicon_type')) {
    function warcry_site_favicon_type($path = null) {
        if ($path === null) {
            $path = warcry_site_favicon_path();
        }
        $ext = strtolower(pathinfo(parse_url($path, PHP_URL_PATH) ?: $path, PATHINFO_EXTENSION));
        $map = array(
            'ico' => 'image/x-icon',
            'png' => 'image/png',
            'gif' => 'image/gif',
            'jpg' => 'image/jpeg',
            'jpeg' => 'image/jpeg',
            'webp' => 'image/webp',
            'svg' => 'image/svg+xml',
        );
        return isset($map[$ext]) ? $map[$ext] : 'image/x-icon';
    }
}

if (!function_exists('warcry_site_logo_path')) {
    function warcry_site_logo_path() {
        $path = trim((string)warcry_site_setting('site_logo_path', ''));
        if ($path !== '' && !preg_match('~^https?://~i', $path)) {
            $path = ltrim($path, '/');
        }
        return $path;
    }
}
?>
