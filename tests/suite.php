<?php

declare(strict_types=1);

define('HV_TESTING', true);
if (!defined('YOURLS_VERSION')) {
    define('YOURLS_VERSION', '1.10.6');
}
if (!defined('YOURLS_SITE')) {
    define('YOURLS_SITE', 'https://links.example');
}

if (!function_exists('yourls_add_filter')) {
    function yourls_add_filter(string $hook, string $callback): void
    {
    }
}
if (!function_exists('yourls_add_action')) {
    function yourls_add_action(string $hook, string $callback): void
    {
    }
}
if (!function_exists('yourls_is_API')) {
    function yourls_is_API(): bool
    {
        return !empty($GLOBALS['hv_api']);
    }
}

$hvRoot = dirname(__DIR__);
require $hvRoot . '/plugin.php';
$lint = shell_exec('php -l ' . escapeshellarg($hvRoot . '/plugin.php') . ' 2>&1');
check(is_string($lint) && str_contains($lint, 'No syntax errors'), 'hide version syntax');

$footer = 'Powered by <a href="http://yourls.org/">YOURLS</a> v ' . YOURLS_VERSION;
check(hv_footer_text($footer) === 'Powered by <a href="http://yourls.org/">YOURLS</a>', 'a visitor footer drops the version');
$page = '<html><head><meta name="generator" content="YOURLS ' . YOURLS_VERSION . '" />'
    . '<link rel="stylesheet" href="/css/style.css?v=' . YOURLS_VERSION . '" />'
    . '</head><body>YOURLS v ' . YOURLS_VERSION . '</body></html>';
$filtered = hv_filter_output($page);
$tag = substr(md5(YOURLS_VERSION . YOURLS_SITE), 0, 8);
check(str_contains($filtered, 'content="YOURLS"') && !str_contains($filtered, YOURLS_VERSION), 'a visitor page source does not name the version');
check(str_contains($filtered, '?v=' . $tag), 'asset query strings keep a cache key without the version');
check(hv_filter_output('not html ' . YOURLS_VERSION) === 'not html ' . YOURLS_VERSION, 'a response that is not a page is left unchanged');
$level = ob_get_level();
$GLOBALS['hv_api'] = true;
hv_start_buffer();
check(ob_get_level() === $level, 'API responses are not buffered');
$GLOBALS['hv_api'] = false;

if (!defined('YOURLS_USER')) {
    define('YOURLS_USER', 'admin');
}
check(hv_footer_text($footer) === $footer, 'a signed-in footer still shows the version');
check(hv_filter_output($page) === $page, 'a signed-in page source is left unchanged');
