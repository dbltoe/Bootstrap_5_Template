<?php
/**
 * Common Template
 *
 * BOOTSTRAP v3.8.0
 *
 * outputs the html header. i,e, everything that comes before the </head> tag.
 *
 * @copyright Copyright 2003-2020 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: Zen4All 2020 May 12 Modified in v1.5.7 $
 */

if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

$zco_notifier->notify('NOTIFY_HTML_HEAD_START', $current_page_base, $template_dir);

// Prevent clickjacking risks by setting X-Frame-Options:SAMEORIGIN
header('X-Frame-Options:SAMEORIGIN');
header('X-Content-Type-Options: nosniff');

/**
 * load the module for generating page meta-tags
 */
require DIR_WS_MODULES . zen_get_module_directory('meta_tags.php');

// -----
// Define a set of preloaded css/js files.  Done here in array since it's
// important that the preload matches the actual <link>/<script> parameters.
//
// Bootstrap 5 no longer needs jQuery, but Zen Cart core and the plugins that run on the
// storefront (OPC, PayPal and others) still do, so it stays -- loaded before Bootstrap so
// that Bootstrap also registers its $.fn plugins for any third-party script that calls
// them. jQuery stays on 3.7.1, the version Zen Cart 3.0.0 itself bundles: jQuery 4
// removes $.trim, $.isFunction and friends, which storefront plugins still call.
//
// Integrity hashes were computed from the CDN files and checked against jsDelivr's and
// cdnjs's published values (2026-10-06).
//
$preloads = [
    'jquery' => [
        'link' => 'https://code.jquery.com/jquery-3.7.1.min.js',
        'integrity' => 'sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=',
        'type' => 'script',
    ],
    'bscss' => [
        'link' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css',
        'integrity' => 'sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB',
        'type' => 'style',
    ],
    'bsjs' => [
        'link' => 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js',
        'integrity' => 'sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI',
        'type' => 'script',
    ],
    'fa' => [
        'link' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/fontawesome.min.css',
        'integrity' => 'sha512-SMQ1DwSGiIDyNoXdQae7kUBADdtQa8Xsb3LxBxzAXExZNCCH/36yQSpZSYo1c6ckFshd1iMp9eD9+s9+tdhmyg==',
        'type' => 'style',
    ],
    'fa-solid' => [
        'link' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/solid.min.css',
        'integrity' => 'sha512-E5l6RuM1LLr8r+BTSEtKE9mqwPrO+HQNKbBacr303FoExXNvjq2dX7/0A3sV6OwusCkVmMRZ5zcSDwCziA+n8Q==',
        'type' => 'style',
    ],
];
if (!empty($zca_load_fa_brands)) {
    $preloads['fa-brands'] = [
        'link' => 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/brands.min.css',
        'integrity' => 'sha512-m0oLz1v7KqlXtoyxY2LmR11D1iUnjOykxdeLg2FjtwKwPW78NYG5/XETzS+KDekWZqZIRsQNhPwpQuxtOQ4+nw==',
        'type' => 'style',
    ];
}
// "Load Bootstrap, jQuery and Font Awesome From: This Store" swaps each address for the copy
// shipped in the plugin (bs5t_functions.php); the integrity hashes are the same either way.
foreach ($preloads as $bs5t_key => $bs5t_load) {
    $preloads[$bs5t_key]['link'] = bs5t_library_link($bs5t_load['link']);
}
unset($bs5t_key, $bs5t_load);

// -----
// A dark page background (the Black color scheme, or a store's own dark colors) switches
// Bootstrap's own components to their dark set: select arrows, close buttons, alert tints
// and the like, which no color setting reaches. 0.179 is the luminance at which black and
// white text contrast equally with the background.
//
$bs5t_theme = '';
if (preg_match('/^#([0-9a-f]{6})$/i', (string)($tplSetting->BS5T_BODY_BACKGROUND_COLOR ?? ''), $bs5t_bg)) {
    $bs5t_luminance = 0;
    foreach (array_combine([0.2126, 0.7152, 0.0722], str_split($bs5t_bg[1], 2)) as $bs5t_weight => $bs5t_channel) {
        $bs5t_channel = hexdec($bs5t_channel) / 255;
        $bs5t_luminance += $bs5t_weight * (($bs5t_channel <= 0.03928) ? $bs5t_channel / 12.92 : (($bs5t_channel + 0.055) / 1.055) ** 2.4);
    }
    if ($bs5t_luminance < 0.179) {
        $bs5t_theme = ' data-bs-theme="dark"';
    }
    unset($bs5t_bg, $bs5t_luminance, $bs5t_weight, $bs5t_channel);
}
?>
<!DOCTYPE html>
<html <?= HTML_PARAMS . $bs5t_theme ?>>
  <head>
    <meta charset="<?= CHARSET ?>">
<?php
// -----
// Provide a notification that the <head> tag has been rendered for the current page.
//
$zco_notifier->notify('NOTIFY_HTML_HEAD_TAG_START', $current_page_base);
?>
    <title><?= META_TAG_TITLE ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="keywords" content="<?= META_TAG_KEYWORDS ?>">
    <meta name="description" content="<?= META_TAG_DESCRIPTION ?>">
    <meta name="author" content="<?= zen_config('STORE_NAME') ?>">
    <meta name="generator" content="shopping cart program by Zen Cart&reg;, https://www.zen-cart.com eCommerce">
<?php
if (defined('ROBOTS_PAGES_TO_SKIP') && in_array($current_page_base, explode(',', constant('ROBOTS_PAGES_TO_SKIP'))) || $current_page_base === 'down_for_maintenance' || $robotsNoIndex === true) {
?>
    <meta name="robots" content="noindex, nofollow">
<?php
}
?>
    <base href="<?= HTTP_SERVER . DIR_WS_CATALOG ?>">
<?php
if (defined('FAVICON')) {
?>
    <link href="<?= FAVICON ?>" type="image/x-icon" rel="icon">
    <link href="<?= FAVICON ?>" type="image/x-icon" rel="shortcut icon">
<?php
} //endif FAVICON

// -----
// Provide an easy way for a site to disable the preload, if they want to ensure
// that it's working properly.  If  includes/extra_datafiles/site-specific-bootstrap-settings.php does not exist 
// copy dist.site-specific-bootstrap-settings.php to site-specific-bootstrap-settings.php 
// and uncomment "// $zca_no_preloading = false;" and change that variable's value to (bool)true.
//
if (empty($zca_no_preloading)) {
    foreach ($preloads as $load) {
?>
    <link rel="preload" href="<?= $load['link'] ?>" integrity="<?= $load['integrity'] ?>" crossorigin="anonymous" as="<?= $load['type'] ?>">
<?php
    }
}

if (isset($canonicalLink) && $canonicalLink != '') {
?>
    <link href="<?= $canonicalLink ?>" rel="canonical">
<?php
}

// BOF hreflang for multilingual sites
if (!isset($lng) || !is_object($lng)) {
    $lng = new language();
}

if (count($lng->catalog_languages) > 1) {
    foreach ($lng->catalog_languages as $key => $value) {
        if ($this_is_home_page) {
            $hreflang_link = zen_href_link(FILENAME_DEFAULT, 'language=' . $key, $request_type, false);
        } else {
            $hreflang_link = $canonicalLink . (strpos($canonicalLink, '?') !== false ? '&amp;' : '?') . 'language=' . $key;
        }
        echo '<link href="' . $hreflang_link . '" hreflang="' . $key . '" rel="alternate">' . "\n";
    }
}
// EOF hreflang for multilingual sites

// Important to load Bootstrap CSS First...
foreach ($preloads as $load) {
    if ($load['type'] === 'style') {
?>
    <link rel="stylesheet" href="<?= $load['link'] ?>" integrity="<?= $load['integrity'] ?>" crossorigin="anonymous">
<?php
    }
}

$zco_notifier->notify('NOTIFY_HTML_HEAD_CSS_BEGIN', $current_page_base);

/**
 * Load all template-specific stylesheets, via the common CSS loader.
 */
require $template->get_template_dir('html_header_css_loader.php', DIR_WS_TEMPLATE, $current_page_base, 'common') . '/html_header_css_loader.php';

/** CDN for jQuery core * */
foreach ($preloads as $load) {
    if ($load['type'] === 'script') {
?>
    <script src="<?= $load['link'] ?>" integrity="<?= $load['integrity'] ?>" crossorigin="anonymous"></script>
<?php
    }
}

$zco_notifier->notify('NOTIFY_HTML_HEAD_JS_BEGIN', $current_page_base);

/**
 * Load all template-specific jscript files, via the common jscript loader.
 */
require $template->get_template_dir('html_header_js_loader.php', DIR_WS_TEMPLATE, $current_page_base, 'common') . '/html_header_js_loader.php';

$zco_notifier->notify('NOTIFY_HTML_HEAD_END', $current_page_base);
?>
  </head>

<?php // NOTE: Blank line following is intended:   ?>
