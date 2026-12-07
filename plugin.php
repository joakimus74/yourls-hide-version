<?php
/*
Plugin Name: Hide Version
Plugin URI: https://yourls.org/
Description: Hides the YOURLS version number from visitors who are not signed in. Signed-in users still see it in the footer.
Version: 1.0.0
Author: YOURLS AI Connector contributors
Author URI: https://yourls.org/
License: MIT
*/

if (!defined('YOURLS_ABSPATH') && !defined('HV_TESTING')) {
    http_response_code(403);
    exit;
}

yourls_add_filter('html_footer_text', 'hv_footer_text');
yourls_add_action('plugins_loaded', 'hv_start_buffer');

function hv_footer_text(mixed $footer): string
{
    $footer = is_string($footer) ? $footer : '';
    if (defined('YOURLS_USER')) {
        return $footer;
    }

    return str_replace(' v ' . YOURLS_VERSION, '', $footer);
}

function hv_start_buffer(): void
{
    if (yourls_is_API() || (defined('YOURLS_AJAX') && YOURLS_AJAX)) {
        return;
    }
    ob_start('hv_filter_output');
}

function hv_filter_output(string $html): string
{
    if (defined('YOURLS_USER') || stripos($html, '<html') === false) {
        return $html;
    }
    $version = preg_quote(YOURLS_VERSION, '/');
    $tag = substr(md5(YOURLS_VERSION . YOURLS_SITE), 0, 8);
    $html = preg_replace('/<meta name="generator" content="YOURLS ' . $version . '"\s*\/?>/', '<meta name="generator" content="YOURLS" />', $html) ?? $html;
    $html = preg_replace('/\?v=' . $version . '/', '?v=' . $tag, $html) ?? $html;

    return str_replace(' v ' . YOURLS_VERSION, '', $html);
}
