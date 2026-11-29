<?php
// @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
/**
 * @author ZCAdditions.com, ZCA Bootstrap Template
 *
 * BOOTSTRAP v4.0.0
 *
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
 
// -----
// Returns true when the active template is this one, or a child template whose
// inheritance chain reaches it. Deliberately keyed to THIS template rather than to a
// generic "isBootstrap" manifest flag: on Zen Cart 3.0.0 every installed plugin's init
// code runs whichever template is active, so a generic flag would switch on any other
// installed Bootstrap package (and its Bootstrap 4 markup) on our pages, and vice versa.
//
function bs5t_template_active(): bool
{
    global $template_dir;
    static $active = [];

    if (!isset($active[$template_dir])) {
        $chain = (new \Zencart\ResourceLoaders\TemplateResolver())->getTemplateInheritanceChain((string)$template_dir);
        $active[$template_dir] = in_array('bootstrap5_template', $chain, true);
    }
    return $active[$template_dir];
}

// -----
// "Load Bootstrap, jQuery and Font Awesome From" (BS5T_LIBRARY_SOURCE). With "This Store", a
// library's CDN address becomes the copy shipped in this plugin's catalog/vendor/ folder: the
// same bytes, so html_header.php's integrity hashes still apply. The shopper's browser then
// needs no connection to jsDelivr, code.jquery.com or cdnjs before the first paint, which is
// what phones on slow networks wait longest for. Anything not shipped here, or a copy that is
// missing on disk, keeps its CDN address.
//
function bs5t_library_link(string $cdn_link): string
{
    global $tplSetting;

    if (($tplSetting->BS5T_LIBRARY_SOURCE ?? 'CDN') !== 'This Store') {
        return $cdn_link;
    }
    $map = [
        'https://code.jquery.com/' => 'jquery/',
        'https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/' => 'bootstrap-5.3.8/',
        'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/' => 'fontawesome-7.3.1/',
    ];
    $vendor = dirname(__DIR__, 2) . '/vendor/';
    foreach ($map as $prefix => $folder) {
        if (str_starts_with($cdn_link, $prefix)) {
            $file = $folder . substr($cdn_link, strlen($prefix));
            if (!is_file($vendor . $file)) {
                return $cdn_link;
            }
            // zc_plugins/<plugin>/<version>/catalog/vendor/..., from the store's root.
            $version = dirname(__DIR__, 3);
            return DIR_WS_CATALOG . 'zc_plugins/' . basename(dirname($version)) . '/' . basename($version) . '/catalog/vendor/' . $file;
        }
    }
    return $cdn_link;
}

function bs5t_js_zone_list(string $varname = 'c2z'): string
{
    global $db;

    $countries = $db->Execute(
        "SELECT DISTINCT zone_country_id
           FROM " . TABLE_ZONES . "
                INNER JOIN " . TABLE_COUNTRIES . "
                    ON countries_id = zone_country_id
                   AND status = 1
           ORDER BY zone_country_id"
    );

    $c2z = [];
    $use_zone_code = !empty($GLOBALS['zca_js_zone_list_use_zone_code']);
    foreach ($countries as $country) {
        $current_country_id = $country['zone_country_id'];
        $c2z[$current_country_id] = [];

        $states = $db->Execute(
            "SELECT zone_name, zone_id, zone_code
               FROM " . TABLE_ZONES . "
              WHERE zone_country_id = $current_country_id
           ORDER BY zone_name"
        );
        foreach ($states as $state) {
            $zone_key = ($use_zone_code === true) ? $state['zone_code'] : $state['zone_id'];
            $c2z[$current_country_id][$zone_key] = $state['zone_name'];
        }
    }

    if ($c2z === []) {
        $output_string = '';
    } else {
        $output_string = 'var ' . $varname . ' = \'' . addslashes(json_encode($c2z)) . '\';' . PHP_EOL;
    }
    return $output_string;
}

// -----
// Loads a language-file for the requested modal page.  Some of the "core" Zen Cart pop-up pages
// are replaced by modals for the Bootstrap template.
//
function bs5t_load_language_for_modal(string $modal_pagename): void
{
    global $languageLoader;

    $languageLoader->setCurrentPage($modal_pagename);
    $languageLoader->loadLanguageForView();
}

// -----
// Common function to get font-awesome version of the products' rating stars.
//
// $rating ... An integer value between 0 and 5.
// $size ..... A character string to identify the relative 'size' of the generated stars, one of the font-awesome size suffixes:
//             'xs', 'sm', 'lg', '2x', '3x', '5x', '7x' or '10x'.  Note that this value is unchecked!
//
function bs5t_get_rating_stars(int|string $rating, string $size = ''): string
{
    $rating = (int)$rating;
    $rating = ($rating < 0) ? 0 : $rating;
    $rating = ($rating > 5) ? 5 : $rating;
    
    $rating_stars = '<span class="visually-hidden">' . $rating . ' ' . (($rating === 1) ? ARIA_REVIEW_STAR : ARIA_REVIEW_STARS) . '</span>';
    $size = ($size != '') ? " fa-$size" : '';
    for ($i = 1; $i <= $rating; $i++) {
        $fa_class = ($i <= $rating) ? 'fas' : 'far';
        $rating_stars .= '<i class="' . $fa_class . ' fa-star' . $size . '"></i>';
    }
    return $rating_stars;
}

// -----
// A function to return the current month's translated name.
//
function bs5t_get_translated_month_name(): string
{
    global $zcDate;
    return $zcDate->output('%B');
}

// -----
// A function to return a button-styled anchor link, used in the majority of the
// templates.  Added in v3.5.0.
//
function bs5t_button_link(string $link, string $text, string $extra_classes = '', string $parameters = ''): string
{
    $extra_classes = ($extra_classes !== '') ? ' ' . trim($extra_classes) : '';
    $parameters = ($parameters !== '') ? ' ' . trim($parameters) : '';
    return '<a class="p-2 btn' . $extra_classes . '" href="' . $link . '"' . $parameters . '>' . $text . '</a>';
}

// -----
// A function to return a button-styled 'back-link', used in many of the
// templates.  Added in v3.5.0.
//
function bs5t_back_link(string $extra_classes = '', string $parameters = '', string $button_name = ''): string
{
    $extra_classes = ($extra_classes !== '') ? ' ' . trim($extra_classes) : '';
    $parameters = ($parameters !== '') ? ' ' . trim($parameters) : '';
    $button_name = ($button_name === '') ? BUTTON_BACK_ALT : $button_name;
    return '<a class="p-2 btn button_back' . $extra_classes . '" href="' . zen_back_link(true) . '"' . $parameters . '>' . $button_name . '</a>';
}

// -----
// Bootstrap 5 renamed the left/right alignment utilities to start/end. Several modules
// build the class at run time ("text-$lc_align"), out of reach of a markup conversion,
// and Zen Cart's own modules still hand over 'left'/'right'. Only the leading word is
// mapped: product_listing.php appends a '" width="..."' fragment to its alignment value.
//
function bs5t_align(string $align): string
{
    return preg_replace_callback('/^(left|right)\b/', fn($m) => $m[1] === 'left' ? 'start' : 'end', $align);
}
