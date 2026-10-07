<?php
/**
 * palette.php -- the Bootstrap 5 Template's default color palette, checked before it ships.
 *
 *   php tools/palette.php            check every pairing, print failures
 *   php tools/palette.php --apply    check, and only if all pass write the defaults into
 *                                    Installer/ScriptedInstaller.php ($zca_bc_colors)
 *
 * The palette is a small set of named tokens; each of the template's color settings is
 * assigned a token, never a raw hex value, so the palette stays coherent. Every text/
 * background pairing that the stylesheet can actually put on screen is listed in $pairs
 * with the ratio it must meet: 7:1 (WCAG AAA, normal text) at rest AND on hover, and 3:1
 * for non-text indicators (icons, the toggler outline).
 */

declare(strict_types=1);

// -----
// "Harbor": deep harbor blue for the brand, crimson for price reductions, a forest green
// for add-to-cart, amber for the checkout calls to action, on a near-white page.
//
$tokens = [
    'white'     => '#ffffff',
    'ink'       => '#14181d',   // body text
    'ink-soft'  => '#3d4752',   // secondary text, placeholders
    'surface-2' => '#f2f5f8',   // breadcrumbs, footer, card hover
    'surface-3' => '#e3e9ef',   // pagination resting fill
    'line'      => '#c3ccd5',   // decorative borders
    'primary'   => '#08425d',   // brand: buttons, links, headers
    'primary-d' => '#06324a',   // brand hover / active
    'primary-t' => '#e2edf3',   // brand tint (link hover backgrounds, info alerts)
    'primary-l' => '#9cc3d6',   // info-alert border (decorative)
    'accent'    => '#a01127',   // special / sale / discount / sold out
    'accent-d'  => '#780b1c',
    'success'   => '#155c37',   // add to cart, free, primary address
    'success-d' => '#0d4428',
    'cta'       => '#f4b400',   // checkout Continue / Confirm (with ink text)
    'cta-d'     => '#dda200',
    'night'     => '#18212c',   // navbar
    'night-2'   => '#253242',   // EZ-Page bars, navbar hover
    'gold'      => '#ffd166',   // hover text on night
    'star'      => '#8a5800',   // rating stars (icon)
];

// -----
// Setting => token. Every key in the installer's $zca_bc_colors must appear here.
//
$assign = [
    'BS5T_BODY_BACKGROUND_COLOR' => 'white',
    'BS5T_BODY_TEXT_COLOR' => 'ink',
    'BS5T_BODY_BREADCRUMBS_BACKGROUND_COLOR' => 'surface-2',
    'BS5T_BODY_BREADCRUMBS_TEXT_COLOR' => 'ink',
    'BS5T_BODY_BREADCRUMBS_LINK_COLOR' => 'primary',
    'BS5T_BODY_BREADCRUMBS_LINK_COLOR_HOVER' => 'primary-d',
    'BS5T_BODY_PRODUCTS_BASE_COLOR' => 'ink',
    'BS5T_BODY_PRODUCTS_NORMAL_COLOR' => 'ink',
    'BS5T_BODY_PRODUCTS_SPECIAL_COLOR' => 'accent',
    'BS5T_BODY_PRODUCTS_DISCOUNT_COLOR' => 'accent',
    'BS5T_BODY_PRODUCTS_SALE_COLOR' => 'accent',
    'BS5T_BODY_PRODUCTS_FREE_COLOR' => 'success',
    'BS5T_BODY_PLACEHOLDER' => 'ink-soft',
    'BS5T_ALERT_INFO_COLOR' => 'primary-d',
    'BS5T_ALERT_INFO_BACKGROUND_COLOR' => 'primary-t',
    'BS5T_ALERT_INFO_BORDER_COLOR' => 'primary-l',
    'BS5T_BODY_RATING_STAR_BACKGROUND_COLOR' => 'white',
    'BS5T_BODY_RATING_STAR_COLOR' => 'star',

    'BS5T_BUTTON_TEXT_COLOR' => 'white',
    'BS5T_BUTTON_TEXT_COLOR_HOVER' => 'white',
    'BS5T_BUTTON_COLOR' => 'primary',
    'BS5T_BUTTON_COLOR_HOVER' => 'primary-d',
    'BS5T_BUTTON_BORDER_COLOR' => 'primary',
    'BS5T_BUTTON_BORDER_COLOR_HOVER' => 'primary-d',
    'BS5T_BUTTON_LINK_COLOR' => 'primary',
    'BS5T_BUTTON_LINK_COLOR_HOVER' => 'primary-d',
    'BS5T_BUTTON_PAGEINATION_TEXT_COLOR' => 'ink',
    'BS5T_BUTTON_PAGEINATION_TEXT_COLOR_HOVER' => 'white',
    'BS5T_BUTTON_PAGEINATION_COLOR' => 'surface-3',
    'BS5T_BUTTON_PAGEINATION_COLOR_HOVER' => 'primary',
    'BS5T_BUTTON_PAGEINATION_BORDER_COLOR' => 'surface-3',
    'BS5T_BUTTON_PAGEINATION_BORDER_COLOR_HOVER' => 'primary',
    'BS5T_BUTTON_PAGEINATION_ACTIVE_TEXT_COLOR' => 'white',
    'BS5T_BUTTON_PAGEINATION_ACTIVE_COLOR' => 'primary-d',

    'BS5T_HEADER_WRAPPER_BACKGROUND_COLOR' => 'white',
    'BS5T_HEADER_TAGLINE_TEXT_COLOR' => 'ink-soft',
    'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR' => 'night',
    'BS5T_HEADER_NAVBAR_LINK_COLOR' => 'white',
    'BS5T_HEADER_NAVBAR_LINK_COLOR_HOVER' => 'gold',
    'BS5T_HEADER_NAVBAR_LINK_BACKGROUND_COLOR_HOVER' => 'night-2',
    'BS5T_HEADER_NAVBAR_BUTTON_TEXT_COLOR' => 'white',
    'BS5T_HEADER_NAVBAR_BUTTON_TEXT_COLOR_HOVER' => 'gold',
    'BS5T_HEADER_NAVBAR_BUTTON_COLOR' => 'night',
    'BS5T_HEADER_NAVBAR_BUTTON_COLOR_HOVER' => 'night-2',
    'BS5T_HEADER_NAVBAR_BUTTON_BORDER_COLOR' => 'white',
    'BS5T_HEADER_NAVBAR_BUTTON_BORDER_COLOR_HOVER' => 'gold',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR' => 'ink',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR_HOVER' => 'ink',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR' => 'cta',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR_HOVER' => 'gold',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BORDER_COLOR' => 'cta',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BORDER_COLOR_HOVER' => 'gold',
    'BS5T_HEADER_TABS_COLOR' => 'primary',
    'BS5T_HEADER_TABS_COLOR_HOVER' => 'primary-d',
    'BS5T_HEADER_TABS_TEXT_COLOR' => 'white',
    'BS5T_HEADER_TABS_TEXT_COLOR_HOVER' => 'white',
    'BS5T_HEADER_TABS_BORDER_COLOR' => 'primary',
    'BS5T_HEADER_TABS_BORDER_COLOR_HOVER' => 'primary-d',
    'BS5T_HEADER_TABS_ACTIVE_BACKGROUND_COLOR' => 'accent',
    'BS5T_HEADER_TABS_ACTIVE_BACKGROUND_COLOR_HOVER' => 'accent-d',
    'BS5T_HEADER_TABS_ACTIVE_COLOR' => 'white',
    'BS5T_HEADER_TABS_ACTIVE_COLOR_HOVER' => 'white',
    'BS5T_HEADER_TABS_ACTIVE_BORDER_COLOR' => 'accent',
    'BS5T_HEADER_TABS_ACTIVE_BORDER_COLOR_HOVER' => 'accent-d',
    'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR' => 'night-2',
    'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR_HOVER' => 'night',
    'BS5T_HEADER_EZPAGE_LINK_COLOR' => 'white',
    'BS5T_HEADER_EZPAGE_LINK_COLOR_HOVER' => 'gold',

    'BS5T_FOOTER_WRAPPER_BACKGROUND_COLOR' => 'surface-2',
    'BS5T_FOOTER_WRAPPER_TEXT_COLOR' => 'ink',
    'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR' => 'night-2',
    'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR_HOVER' => 'night',
    'BS5T_FOOTER_EZPAGE_LINK_COLOR' => 'white',
    'BS5T_FOOTER_EZPAGE_LINK_COLOR_HOVER' => 'gold',

    'BS5T_SIDEBOX_BACKGROUND_COLOR' => 'white',
    'BS5T_SIDEBOX_TEXT_COLOR' => 'ink',
    'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR' => 'white',
    'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR_HOVER' => 'primary-t',
    'BS5T_SIDEBOX_LINK_COLOR' => 'primary',
    'BS5T_SIDEBOX_LINK_COLOR_HOVER' => 'primary-d',
    'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR' => 'white',
    'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR_HOVER' => 'surface-2',
    'BS5T_SIDEBOX_HEADER_BACKGROUND_COLOR' => 'primary',
    'BS5T_SIDEBOX_HEADER_TEXT_COLOR' => 'white',
    'BS5T_SIDEBOX_HEADER_LINK_COLOR' => 'white',
    'BS5T_SIDEBOX_HEADER_LINK_COLOR_HOVER' => 'gold',
    'BS5T_SIDEBOX_COUNTS_BACKGROUND_COLOR' => 'primary',
    'BS5T_SIDEBOX_COUNTS_COLOR' => 'white',

    'BS5T_CENTERBOX_BACKGROUND_COLOR' => 'white',
    'BS5T_CENTERBOX_TEXT_COLOR' => 'ink',
    'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR' => 'white',
    'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR_HOVER' => 'surface-2',
    'BS5T_CENTERBOX_HEADER_BACKGROUND_COLOR' => 'primary',
    'BS5T_CENTERBOX_HEADER_TEXT_COLOR' => 'white',

    'BS5T_ADD_TO_CART_BACKGROUND_COLOR' => 'success',
    'BS5T_ADD_TO_CART_TEXT_COLOR' => 'white',
    'BS5T_ADD_TO_CART_BORDER_COLOR' => 'success',
    'BS5T_BUTTON_IN_CART_BACKGROUND_COLOR' => 'success',
    'BS5T_BUTTON_IN_CART_BACKGROUND_COLOR_HOVER' => 'success-d',
    'BS5T_BUTTON_IN_CART_TEXT_COLOR' => 'white',
    'BS5T_BUTTON_IN_CART_TEXT_COLOR_HOVER' => 'white',
    'BS5T_BUTTON_ADD_SELECTED_BACKGROUND_COLOR' => 'success',
    'BS5T_BUTTON_ADD_SELECTED_BACKGROUND_COLOR_HOVER' => 'success-d',
    'BS5T_BUTTON_ADD_SELECTED_TEXT_COLOR' => 'white',
    'BS5T_BUTTON_ADD_SELECTED_TEXT_COLOR_HOVER' => 'white',
    'BS5T_CHECKOUT_PROGRESS_BAR_BACKGROUND_COLOR' => 'success',
    'BS5T_CHECKOUT_CONTINUE_BACKGROUND_COLOR' => 'cta',
    'BS5T_CHECKOUT_CONTINUE_BACKGROUND_COLOR_HOVER' => 'cta-d',
    'BS5T_CHECKOUT_CONTINUE_COLOR' => 'ink',
    'BS5T_CHECKOUT_CONTINUE_COLOR_HOVER' => 'ink',
    'BS5T_CHECKOUT_CONTINUE_BORDER_COLOR' => 'cta',
    'BS5T_CHECKOUT_CONTINUE_BORDER_COLOR_HOVER' => 'cta-d',
    'BS5T_CHECKOUT_CONFIRM_BACKGROUND_COLOR' => 'cta',
    'BS5T_CHECKOUT_CONFIRM_BACKGROUND_COLOR_HOVER' => 'cta-d',
    'BS5T_CHECKOUT_CONFIRM_COLOR' => 'ink',
    'BS5T_CHECKOUT_CONFIRM_COLOR_HOVER' => 'ink',
    'BS5T_CHECKOUT_CONFIRM_BORDER_COLOR' => 'cta',
    'BS5T_CHECKOUT_CONFIRM_BORDER_COLOR_HOVER' => 'cta-d',
    'BS5T_SOLD_OUT_BACKGROUND_COLOR' => 'accent',
    'BS5T_SOLD_OUT_COLOR' => 'white',
    'BS5T_SOLD_OUT_BORDER_COLOR' => 'accent',

    'BS5T_CAROUSEL_PREV_NEXT_COLOR' => 'ink',
    'BS5T_CAROUSEL_PREV_NEXT_COLOR_HOVER' => 'primary',
    'BS5T_CAROUSEL_BANNER_INDICATORS_BACKGROUND_COLOR' => 'ink',

    'BS5T_PRIMARY_ADDRESS_ADDRESS_BACKGROUND_COLOR' => 'success',
    'BS5T_PRIMARY_ADDRESS_ADDRESS_COLOR' => 'white',
    'BS5T_PRIMARY_ADDRESS_CARD_HEADER_BACKGROUND_COLOR' => 'primary',
    'BS5T_PRIMARY_ADDRESS_CARD_HEADER_COLOR' => 'white',
    'BS5T_PRIMARY_ADDRESS_CARD_BORDER_COLOR' => 'primary',
];

// -----
// [foreground, background, minimum ratio]. Keys or 'token:<name>'.
//
$T = 7.0;   // AAA, normal text
$U = 3.0;   // non-text indicator
$pairs = [
    ['BS5T_BODY_TEXT_COLOR', 'BS5T_BODY_BACKGROUND_COLOR', $T],
    ['BS5T_BUTTON_LINK_COLOR', 'BS5T_BODY_BACKGROUND_COLOR', $T],
    ['BS5T_BUTTON_LINK_COLOR_HOVER', 'BS5T_BODY_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_PLACEHOLDER', 'BS5T_BODY_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_BREADCRUMBS_TEXT_COLOR', 'BS5T_BODY_BREADCRUMBS_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_BREADCRUMBS_LINK_COLOR', 'BS5T_BODY_BREADCRUMBS_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_BREADCRUMBS_LINK_COLOR_HOVER', 'BS5T_BODY_BREADCRUMBS_BACKGROUND_COLOR', $T],
    ['BS5T_ALERT_INFO_COLOR', 'BS5T_ALERT_INFO_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_RATING_STAR_COLOR', 'BS5T_BODY_RATING_STAR_BACKGROUND_COLOR', $U],

    ['BS5T_BUTTON_TEXT_COLOR', 'BS5T_BUTTON_COLOR', $T],
    ['BS5T_BUTTON_TEXT_COLOR_HOVER', 'BS5T_BUTTON_COLOR_HOVER', $T],
    ['BS5T_BUTTON_PAGEINATION_TEXT_COLOR', 'BS5T_BUTTON_PAGEINATION_COLOR', $T],
    ['BS5T_BUTTON_PAGEINATION_TEXT_COLOR_HOVER', 'BS5T_BUTTON_PAGEINATION_COLOR_HOVER', $T],
    ['BS5T_BUTTON_PAGEINATION_ACTIVE_TEXT_COLOR', 'BS5T_BUTTON_PAGEINATION_ACTIVE_COLOR', $T],

    ['BS5T_HEADER_TAGLINE_TEXT_COLOR', 'BS5T_HEADER_WRAPPER_BACKGROUND_COLOR', $T],
    ['BS5T_HEADER_NAVBAR_LINK_COLOR', 'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR', $T],
    ['BS5T_HEADER_NAVBAR_LINK_COLOR_HOVER', 'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR', $T],
    ['BS5T_HEADER_NAVBAR_LINK_COLOR_HOVER', 'BS5T_HEADER_NAVBAR_LINK_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_HEADER_NAVBAR_BUTTON_TEXT_COLOR', 'BS5T_HEADER_NAVBAR_BUTTON_COLOR', $T],
    ['BS5T_HEADER_NAVBAR_BUTTON_TEXT_COLOR_HOVER', 'BS5T_HEADER_NAVBAR_BUTTON_COLOR_HOVER', $T],
    ['BS5T_HEADER_NAVBAR_BUTTON_BORDER_COLOR', 'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR', $U],
    ['BS5T_HEADER_NAVBAR_BUTTON_BORDER_COLOR_HOVER', 'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR', $U],
    ['BS5T_HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR', 'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR', $T],
    ['BS5T_HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR_HOVER', 'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_HEADER_TABS_TEXT_COLOR', 'BS5T_HEADER_TABS_COLOR', $T],
    ['BS5T_HEADER_TABS_TEXT_COLOR_HOVER', 'BS5T_HEADER_TABS_COLOR_HOVER', $T],
    ['BS5T_HEADER_TABS_ACTIVE_COLOR', 'BS5T_HEADER_TABS_ACTIVE_BACKGROUND_COLOR', $T],
    ['BS5T_HEADER_TABS_ACTIVE_COLOR_HOVER', 'BS5T_HEADER_TABS_ACTIVE_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_HEADER_EZPAGE_LINK_COLOR', 'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR', $T],
    ['BS5T_HEADER_EZPAGE_LINK_COLOR_HOVER', 'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_HEADER_EZPAGE_LINK_COLOR_HOVER', 'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR', $T],

    ['BS5T_FOOTER_WRAPPER_TEXT_COLOR', 'BS5T_FOOTER_WRAPPER_BACKGROUND_COLOR', $T],
    ['BS5T_BUTTON_LINK_COLOR', 'BS5T_FOOTER_WRAPPER_BACKGROUND_COLOR', $T],
    ['BS5T_BUTTON_LINK_COLOR_HOVER', 'BS5T_FOOTER_WRAPPER_BACKGROUND_COLOR', $T],
    ['BS5T_FOOTER_EZPAGE_LINK_COLOR', 'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR', $T],
    ['BS5T_FOOTER_EZPAGE_LINK_COLOR_HOVER', 'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_FOOTER_EZPAGE_LINK_COLOR_HOVER', 'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR', $T],

    ['BS5T_SIDEBOX_TEXT_COLOR', 'BS5T_SIDEBOX_BACKGROUND_COLOR', $T],
    ['BS5T_SIDEBOX_LINK_COLOR', 'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR', $T],
    ['BS5T_SIDEBOX_LINK_COLOR_HOVER', 'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_SIDEBOX_LINK_COLOR', 'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR', $T],
    ['BS5T_SIDEBOX_LINK_COLOR', 'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_SIDEBOX_TEXT_COLOR', 'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_SIDEBOX_HEADER_TEXT_COLOR', 'BS5T_SIDEBOX_HEADER_BACKGROUND_COLOR', $T],
    ['BS5T_SIDEBOX_HEADER_LINK_COLOR', 'BS5T_SIDEBOX_HEADER_BACKGROUND_COLOR', $T],
    ['BS5T_SIDEBOX_HEADER_LINK_COLOR_HOVER', 'BS5T_SIDEBOX_HEADER_BACKGROUND_COLOR', $T],
    ['BS5T_SIDEBOX_COUNTS_COLOR', 'BS5T_SIDEBOX_COUNTS_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_PRODUCTS_SPECIAL_COLOR', 'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR_HOVER', $T],

    ['BS5T_CENTERBOX_TEXT_COLOR', 'BS5T_CENTERBOX_BACKGROUND_COLOR', $T],
    ['BS5T_CENTERBOX_TEXT_COLOR', 'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_BUTTON_LINK_COLOR', 'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_BODY_PRODUCTS_SPECIAL_COLOR', 'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_PRODUCTS_SPECIAL_COLOR', 'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_BODY_PRODUCTS_FREE_COLOR', 'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_CENTERBOX_HEADER_TEXT_COLOR', 'BS5T_CENTERBOX_HEADER_BACKGROUND_COLOR', $T],

    ['BS5T_ADD_TO_CART_TEXT_COLOR', 'BS5T_ADD_TO_CART_BACKGROUND_COLOR', $T],
    ['BS5T_BUTTON_IN_CART_TEXT_COLOR', 'BS5T_BUTTON_IN_CART_BACKGROUND_COLOR', $T],
    ['BS5T_BUTTON_IN_CART_TEXT_COLOR_HOVER', 'BS5T_BUTTON_IN_CART_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_BUTTON_ADD_SELECTED_TEXT_COLOR', 'BS5T_BUTTON_ADD_SELECTED_BACKGROUND_COLOR', $T],
    ['BS5T_BUTTON_ADD_SELECTED_TEXT_COLOR_HOVER', 'BS5T_BUTTON_ADD_SELECTED_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_CHECKOUT_CONTINUE_COLOR', 'BS5T_CHECKOUT_CONTINUE_BACKGROUND_COLOR', $T],
    ['BS5T_CHECKOUT_CONTINUE_COLOR_HOVER', 'BS5T_CHECKOUT_CONTINUE_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_CHECKOUT_CONFIRM_COLOR', 'BS5T_CHECKOUT_CONFIRM_BACKGROUND_COLOR', $T],
    ['BS5T_CHECKOUT_CONFIRM_COLOR_HOVER', 'BS5T_CHECKOUT_CONFIRM_BACKGROUND_COLOR_HOVER', $T],
    ['BS5T_SOLD_OUT_COLOR', 'BS5T_SOLD_OUT_BACKGROUND_COLOR', $T],
    ['BS5T_PRIMARY_ADDRESS_ADDRESS_COLOR', 'BS5T_PRIMARY_ADDRESS_ADDRESS_BACKGROUND_COLOR', $T],
    ['BS5T_PRIMARY_ADDRESS_CARD_HEADER_COLOR', 'BS5T_PRIMARY_ADDRESS_CARD_HEADER_BACKGROUND_COLOR', $T],
    ['BS5T_CAROUSEL_PREV_NEXT_COLOR', 'BS5T_BODY_BACKGROUND_COLOR', $U],
    ['BS5T_CAROUSEL_PREV_NEXT_COLOR_HOVER', 'BS5T_BODY_BACKGROUND_COLOR', $U],

    // Bootstrap's own variables, mapped from the palette in stylesheet_bs5t_colors.css.
    ['token:ink-soft', 'token:white', $T],        // --bs-secondary-color (.text-muted, .form-text, .blockquote-footer)
    ['token:ink-soft', 'token:surface-2', $T],
    ['token:accent', 'token:white', $T],          // --bs-code-color, .text-danger
    ['token:success', 'token:white', $T],         // .text-success
    ['token:primary', 'token:primary-t', $T],     // link on tinted hover backgrounds
];

function rgb(string $hex): array
{
    $hex = ltrim($hex, '#');
    return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
}
function luminance(string $hex): float
{
    $c = array_map(static function ($v) {
        $v /= 255;
        return $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
    }, rgb($hex));
    return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}
function ratio(string $a, string $b): float
{
    [$la, $lb] = [luminance($a), luminance($b)];
    return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
}

$root = dirname(__DIR__) . '/zc_plugins/Bootstrap5Template/v1.0.0';
$installer = $root . '/Installer/ScriptedInstaller.php';
$src = file_get_contents($installer);
$start = strpos($src, '$zca_bc_colors = [');
$end = strpos($src, "\n        ];", $start);
preg_match_all("/^\s*'(BS5T_[A-Z0-9_]+)' => \[/m", substr($src, $start, $end - $start), $m);
$installerKeys = $m[1];

$problems = 0;
foreach (array_diff($installerKeys, array_keys($assign)) as $k) {
    echo "UNASSIGNED  $k\n";
    $problems++;
}
foreach (array_diff(array_keys($assign), $installerKeys) as $k) {
    echo "UNKNOWN KEY $k\n";
    $problems++;
}
foreach ($assign as $k => $t) {
    if (!isset($tokens[$t])) {
        echo "BAD TOKEN   $k => $t\n";
        $problems++;
    }
}

$resolve = static fn(string $ref): string => str_starts_with($ref, 'token:') ? $tokens[substr($ref, 6)] : $tokens[$assign[$ref]];
$worst = INF;
foreach ($pairs as [$fg, $bg, $min]) {
    $r = ratio($resolve($fg), $resolve($bg));
    $worst = min($worst, $r / $min);
    if ($r < $min) {
        printf("FAIL %5.2f < %.1f  %s on %s\n", $r, $min, $fg, $bg);
        $problems++;
    }
}
printf("%d keys, %d tokens, %d pairs checked, %d problem(s); tightest pair at %.0f%% of its minimum\n",
    count($assign), count($tokens), count($pairs), $problems, $worst * 100);

if (in_array('--apply', $argv, true)) {
    if ($problems > 0) {
        fwrite(STDERR, "not applied: fix the problems above first\n");
        exit(1);
    }
    $chunk = substr($src, $start, $end - $start);
    $applied = 0;
    foreach ($assign as $k => $t) {
        $chunk = preg_replace(
            "/('$k' => \[[^\]]*?'configuration_value' => ')#[0-9a-fA-F]{6}(')/s",
            '${1}' . $tokens[$t] . '${2}',
            $chunk, 1, $n
        );
        $applied += $n;
    }
    file_put_contents($installer, substr($src, 0, $start) . $chunk . substr($src, $end));
    echo "applied $applied defaults to Installer/ScriptedInstaller.php\n";
}
exit($problems > 0 ? 1 : 0);
