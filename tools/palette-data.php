<?php
/**
 * palette-data.php -- the Bootstrap 5 Plugin Template's color schemes, as data.
 *
 * Returned to tools/palette.php (checks every scheme, writes the default into the installer)
 * and tools/swatches.php (the side-by-side preview page). Each scheme fills the same set of
 * named tokens; each of the template's 129 color settings is assigned a token, never a raw
 * hex value, so every scheme stays coherent and goes through the same AAA pair checks.
 *
 * Tokens are roles, not colors:
 *   page / ink / ink-soft     page background, body text, secondary text
 *   surface-2 / surface-3     breadcrumbs, footer and card hover / pagination resting fill
 *   line                      decorative borders
 *   primary(-d)               brand fill and its hover: buttons, box headers, tabs, badges
 *   on-primary(-h)            text on the brand fill, and a link's hover color on it
 *   primary-t / primary-l     brand tint (hover rows, info alerts) / info-alert border
 *   link / link-d             text links on the page and their hover
 *   accent(-d) / on-accent    sale and special prices (as text), active tab and Sold Out (as fill)
 *   success(-d) / on-success  Add to Cart, Free, primary address (fill and text)
 *   cta(-d) / cta-h / on-cta  checkout Continue / Confirm and the navbar's extra button
 *   night / night-2 / on-night / gold   navbar, EZ-Page bars and their hover text
 *   star                      rating stars (icon)
 *
 * "blue" is the default ("Harbor" until 2026-10-08) and is what --apply writes into
 * the installer.
 */

$light = [
    'page'      => '#ffffff',
    'ink'       => '#14181d',
    'ink-soft'  => '#3d4752',
    'star'      => '#8a5800',
];
$crimson = ['accent' => '#a01127', 'accent-d' => '#780b1c', 'on-accent' => '#ffffff'];
$forest  = ['success' => '#155c37', 'success-d' => '#0d4428', 'on-success' => '#ffffff'];
$amber   = ['cta' => '#f4b400', 'cta-d' => '#dda200', 'cta-h' => '#ffd166', 'on-cta' => '#14181d'];

$schemes = [
    // Harbor: deep harbor blue, crimson sale prices, forest-green Add to Cart, amber checkout.
    'blue' => $light + $crimson + $forest + $amber + [
        'surface-2' => '#f2f5f8', 'surface-3' => '#e3e9ef', 'line' => '#c3ccd5',
        'primary' => '#08425d', 'primary-d' => '#06324a', 'on-primary' => '#ffffff', 'on-primary-h' => '#ffd166',
        'primary-t' => '#e2edf3', 'primary-l' => '#9cc3d6',
        'link' => '#08425d', 'link-d' => '#06324a',
        'night' => '#18212c', 'night-2' => '#253242', 'on-night' => '#ffffff', 'gold' => '#ffd166',
    ],
    'red' => $light + $forest + $amber + [
        'surface-2' => '#f8f2f2', 'surface-3' => '#efe3e4', 'line' => '#d9c4c6',
        'primary' => '#7a1720', 'primary-d' => '#5e1119', 'on-primary' => '#ffffff', 'on-primary-h' => '#ffd166',
        'primary-t' => '#f9e8ea', 'primary-l' => '#e3a9b0',
        'link' => '#7a1720', 'link-d' => '#5e1119',
        'accent' => '#5a0f14', 'accent-d' => '#3f0a0e', 'on-accent' => '#ffffff',
        'night' => '#2b0f12', 'night-2' => '#45191e', 'on-night' => '#ffffff', 'gold' => '#ffd166',
    ],
    // Orange and yellow can't carry white text at 7:1, so their fills carry near-black text
    // and links use a deep shade of the color instead of the fill.
    'orange' => $crimson + $forest + [
        'page' => '#ffffff', 'ink' => '#1c1410', 'ink-soft' => '#4a3b30', 'star' => '#8a5800',
        'surface-2' => '#fbf4ee', 'surface-3' => '#f3e4d6', 'line' => '#e2c9b3',
        'primary' => '#f39a3d', 'primary-d' => '#f7b26a', 'on-primary' => '#1c1410', 'on-primary-h' => '#000000',
        'primary-t' => '#fdf0e3', 'primary-l' => '#f2c08f',
        'link' => '#803600', 'link-d' => '#632a00',
        'cta' => '#ffd166', 'cta-d' => '#f5c04a', 'cta-h' => '#ffe08f', 'on-cta' => '#1c1410',
        'night' => '#24160c', 'night-2' => '#3a2414', 'on-night' => '#ffffff', 'gold' => '#ffb066',
    ],
    'yellow' => $crimson + $forest + [
        'page' => '#ffffff', 'ink' => '#1a1a12', 'ink-soft' => '#45443a', 'star' => '#8a5800',
        'surface-2' => '#fbf8ea', 'surface-3' => '#f2ecd0', 'line' => '#e0d6a6',
        'primary' => '#ffd23f', 'primary-d' => '#ffe17a', 'on-primary' => '#1a1a12', 'on-primary-h' => '#000000',
        'primary-t' => '#fff7d6', 'primary-l' => '#f0d77a',
        'link' => '#5e4b00', 'link-d' => '#463800',
        'cta' => '#ff8c42', 'cta-d' => '#ffa463', 'cta-h' => '#ffb684', 'on-cta' => '#1a1a12',
        'night' => '#1a1a12', 'night-2' => '#2f2f20', 'on-night' => '#ffffff', 'gold' => '#ffd23f',
    ],
    'green' => $light + $crimson + $amber + [
        'surface-2' => '#f1f6f2', 'surface-3' => '#e0ebe3', 'line' => '#bcd2c2',
        'primary' => '#154427', 'primary-d' => '#0f331d', 'on-primary' => '#ffffff', 'on-primary-h' => '#ffd166',
        'primary-t' => '#e3f0e7', 'primary-l' => '#9cc7a8',
        'link' => '#154427', 'link-d' => '#0f331d',
        // Add to Cart in teal so it doesn't blend into the green brand.
        'success' => '#0d5160', 'success-d' => '#093b46', 'on-success' => '#ffffff',
        'night' => '#0f2417', 'night-2' => '#1d3a27', 'on-night' => '#ffffff', 'gold' => '#ffd166',
    ],
    'purple' => $light + $crimson + $forest + $amber + [
        'surface-2' => '#f5f2f9', 'surface-3' => '#e8e1f1', 'line' => '#cbbfe0',
        'primary' => '#4a2a7a', 'primary-d' => '#371f5c', 'on-primary' => '#ffffff', 'on-primary-h' => '#ffd166',
        'primary-t' => '#efe8f7', 'primary-l' => '#b9a3d9',
        'link' => '#4a2a7a', 'link-d' => '#371f5c',
        'night' => '#1d1430', 'night-2' => '#2f2249', 'on-night' => '#ffffff', 'gold' => '#ffd166',
    ],
    'brown' => $light + $crimson + $forest + $amber + [
        'surface-2' => '#f7f3ef', 'surface-3' => '#ece3da', 'line' => '#d4c4b4',
        'primary' => '#5a3a22', 'primary-d' => '#432a18', 'on-primary' => '#ffffff', 'on-primary-h' => '#ffd166',
        'primary-t' => '#f3ebe3', 'primary-l' => '#c9ad93',
        'link' => '#5a3a22', 'link-d' => '#432a18',
        'night' => '#24180f', 'night-2' => '#3a2819', 'on-night' => '#ffffff', 'gold' => '#ffd166',
    ],
    // White: a light, mostly white-and-gray store with navy links and a black checkout button.
    'white' => $light + $crimson + $forest + [
        'surface-2' => '#f4f5f7', 'surface-3' => '#e6e8eb', 'line' => '#cfd3d8',
        'primary' => '#eceef1', 'primary-d' => '#dfe2e6', 'on-primary' => '#14181d', 'on-primary-h' => '#000000',
        'primary-t' => '#f4f5f7', 'primary-l' => '#cfd3d8',
        'link' => '#1f3f66', 'link-d' => '#142b47',
        'cta' => '#14181d', 'cta-d' => '#2c333b', 'cta-h' => '#3d4752', 'on-cta' => '#ffffff',
        'night' => '#ffffff', 'night-2' => '#eceef1', 'on-night' => '#14181d', 'gold' => '#1f3f66',
    ],
    // Black: a dark store, black and gold. Fills are light with dark text.
    'black' => [
        'page' => '#111418', 'ink' => '#eef1f4', 'ink-soft' => '#c2c9d1', 'star' => '#f4b400',
        'surface-2' => '#1b1f24', 'surface-3' => '#262b31', 'line' => '#3a4148',
        'primary' => '#ffd166', 'primary-d' => '#ffe08f', 'on-primary' => '#111418', 'on-primary-h' => '#000000',
        'primary-t' => '#2a2618', 'primary-l' => '#6b5a2a',
        'link' => '#ffd166', 'link-d' => '#ffe3a3',
        'accent' => '#ff8f8f', 'accent-d' => '#ffb0b0', 'on-accent' => '#111418',
        'success' => '#7ddc9f', 'success-d' => '#9ae6b4', 'on-success' => '#111418',
        'cta' => '#f4b400', 'cta-d' => '#ffc933', 'cta-h' => '#ffe08f', 'on-cta' => '#111418',
        'night' => '#000000', 'night-2' => '#1b1f24', 'on-night' => '#ffffff', 'gold' => '#ffd166',
    ],
];

// -----
// Setting => token. Every key in the installer's $zca_bc_colors must appear here.
//
$assign = [
    'BS5T_BODY_BACKGROUND_COLOR' => 'page',
    'BS5T_BODY_TEXT_COLOR' => 'ink',
    'BS5T_BODY_BREADCRUMBS_BACKGROUND_COLOR' => 'surface-2',
    'BS5T_BODY_BREADCRUMBS_TEXT_COLOR' => 'ink',
    'BS5T_BODY_BREADCRUMBS_LINK_COLOR' => 'link',
    'BS5T_BODY_BREADCRUMBS_LINK_COLOR_HOVER' => 'link-d',
    'BS5T_BODY_PRODUCTS_BASE_COLOR' => 'ink',
    'BS5T_BODY_PRODUCTS_NORMAL_COLOR' => 'ink',
    'BS5T_BODY_PRODUCTS_SPECIAL_COLOR' => 'accent',
    'BS5T_BODY_PRODUCTS_DISCOUNT_COLOR' => 'accent',
    'BS5T_BODY_PRODUCTS_SALE_COLOR' => 'accent',
    'BS5T_BODY_PRODUCTS_FREE_COLOR' => 'success',
    'BS5T_BODY_PLACEHOLDER' => 'ink-soft',
    'BS5T_ALERT_INFO_COLOR' => 'link-d',
    'BS5T_ALERT_INFO_BACKGROUND_COLOR' => 'primary-t',
    'BS5T_ALERT_INFO_BORDER_COLOR' => 'primary-l',
    'BS5T_BODY_RATING_STAR_BACKGROUND_COLOR' => 'page',
    'BS5T_BODY_RATING_STAR_COLOR' => 'star',

    'BS5T_BUTTON_TEXT_COLOR' => 'on-primary',
    'BS5T_BUTTON_TEXT_COLOR_HOVER' => 'on-primary',
    'BS5T_BUTTON_COLOR' => 'primary',
    'BS5T_BUTTON_COLOR_HOVER' => 'primary-d',
    'BS5T_BUTTON_BORDER_COLOR' => 'primary',
    'BS5T_BUTTON_BORDER_COLOR_HOVER' => 'primary-d',
    'BS5T_BUTTON_LINK_COLOR' => 'link',
    'BS5T_BUTTON_LINK_COLOR_HOVER' => 'link-d',
    'BS5T_BUTTON_PAGEINATION_TEXT_COLOR' => 'ink',
    'BS5T_BUTTON_PAGEINATION_TEXT_COLOR_HOVER' => 'on-primary',
    'BS5T_BUTTON_PAGEINATION_COLOR' => 'surface-3',
    'BS5T_BUTTON_PAGEINATION_COLOR_HOVER' => 'primary',
    'BS5T_BUTTON_PAGEINATION_BORDER_COLOR' => 'surface-3',
    'BS5T_BUTTON_PAGEINATION_BORDER_COLOR_HOVER' => 'primary',
    'BS5T_BUTTON_PAGEINATION_ACTIVE_TEXT_COLOR' => 'on-primary',
    'BS5T_BUTTON_PAGEINATION_ACTIVE_COLOR' => 'primary-d',

    'BS5T_HEADER_WRAPPER_BACKGROUND_COLOR' => 'page',
    'BS5T_HEADER_TAGLINE_TEXT_COLOR' => 'ink-soft',
    'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR' => 'night',
    'BS5T_HEADER_NAVBAR_LINK_COLOR' => 'on-night',
    'BS5T_HEADER_NAVBAR_LINK_COLOR_HOVER' => 'gold',
    'BS5T_HEADER_NAVBAR_LINK_BACKGROUND_COLOR_HOVER' => 'night-2',
    'BS5T_HEADER_NAVBAR_BUTTON_TEXT_COLOR' => 'on-night',
    'BS5T_HEADER_NAVBAR_BUTTON_TEXT_COLOR_HOVER' => 'gold',
    'BS5T_HEADER_NAVBAR_BUTTON_COLOR' => 'night',
    'BS5T_HEADER_NAVBAR_BUTTON_COLOR_HOVER' => 'night-2',
    'BS5T_HEADER_NAVBAR_BUTTON_BORDER_COLOR' => 'on-night',
    'BS5T_HEADER_NAVBAR_BUTTON_BORDER_COLOR_HOVER' => 'gold',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR' => 'on-cta',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR_HOVER' => 'on-cta',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR' => 'cta',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR_HOVER' => 'cta-h',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BORDER_COLOR' => 'cta',
    'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BORDER_COLOR_HOVER' => 'cta-h',
    'BS5T_HEADER_TABS_COLOR' => 'primary',
    'BS5T_HEADER_TABS_COLOR_HOVER' => 'primary-d',
    'BS5T_HEADER_TABS_TEXT_COLOR' => 'on-primary',
    'BS5T_HEADER_TABS_TEXT_COLOR_HOVER' => 'on-primary',
    'BS5T_HEADER_TABS_BORDER_COLOR' => 'primary',
    'BS5T_HEADER_TABS_BORDER_COLOR_HOVER' => 'primary-d',
    'BS5T_HEADER_TABS_ACTIVE_BACKGROUND_COLOR' => 'accent',
    'BS5T_HEADER_TABS_ACTIVE_BACKGROUND_COLOR_HOVER' => 'accent-d',
    'BS5T_HEADER_TABS_ACTIVE_COLOR' => 'on-accent',
    'BS5T_HEADER_TABS_ACTIVE_COLOR_HOVER' => 'on-accent',
    'BS5T_HEADER_TABS_ACTIVE_BORDER_COLOR' => 'accent',
    'BS5T_HEADER_TABS_ACTIVE_BORDER_COLOR_HOVER' => 'accent-d',
    'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR' => 'night-2',
    'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR_HOVER' => 'night',
    'BS5T_HEADER_EZPAGE_LINK_COLOR' => 'on-night',
    'BS5T_HEADER_EZPAGE_LINK_COLOR_HOVER' => 'gold',

    'BS5T_FOOTER_WRAPPER_BACKGROUND_COLOR' => 'surface-2',
    'BS5T_FOOTER_WRAPPER_TEXT_COLOR' => 'ink',
    'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR' => 'night-2',
    'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR_HOVER' => 'night',
    'BS5T_FOOTER_EZPAGE_LINK_COLOR' => 'on-night',
    'BS5T_FOOTER_EZPAGE_LINK_COLOR_HOVER' => 'gold',

    'BS5T_SIDEBOX_BACKGROUND_COLOR' => 'page',
    'BS5T_SIDEBOX_TEXT_COLOR' => 'ink',
    'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR' => 'page',
    'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR_HOVER' => 'primary-t',
    'BS5T_SIDEBOX_LINK_COLOR' => 'link',
    'BS5T_SIDEBOX_LINK_COLOR_HOVER' => 'link-d',
    'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR' => 'page',
    'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR_HOVER' => 'surface-2',
    'BS5T_SIDEBOX_HEADER_BACKGROUND_COLOR' => 'primary',
    'BS5T_SIDEBOX_HEADER_TEXT_COLOR' => 'on-primary',
    'BS5T_SIDEBOX_HEADER_LINK_COLOR' => 'on-primary',
    'BS5T_SIDEBOX_HEADER_LINK_COLOR_HOVER' => 'on-primary-h',
    'BS5T_SIDEBOX_COUNTS_BACKGROUND_COLOR' => 'primary',
    'BS5T_SIDEBOX_COUNTS_COLOR' => 'on-primary',

    'BS5T_CENTERBOX_BACKGROUND_COLOR' => 'page',
    'BS5T_CENTERBOX_TEXT_COLOR' => 'ink',
    'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR' => 'page',
    'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR_HOVER' => 'surface-2',
    'BS5T_CENTERBOX_HEADER_BACKGROUND_COLOR' => 'primary',
    'BS5T_CENTERBOX_HEADER_TEXT_COLOR' => 'on-primary',

    'BS5T_ADD_TO_CART_BACKGROUND_COLOR' => 'success',
    'BS5T_ADD_TO_CART_TEXT_COLOR' => 'on-success',
    'BS5T_ADD_TO_CART_BORDER_COLOR' => 'success',
    'BS5T_BUTTON_IN_CART_BACKGROUND_COLOR' => 'success',
    'BS5T_BUTTON_IN_CART_BACKGROUND_COLOR_HOVER' => 'success-d',
    'BS5T_BUTTON_IN_CART_TEXT_COLOR' => 'on-success',
    'BS5T_BUTTON_IN_CART_TEXT_COLOR_HOVER' => 'on-success',
    'BS5T_BUTTON_ADD_SELECTED_BACKGROUND_COLOR' => 'success',
    'BS5T_BUTTON_ADD_SELECTED_BACKGROUND_COLOR_HOVER' => 'success-d',
    'BS5T_BUTTON_ADD_SELECTED_TEXT_COLOR' => 'on-success',
    'BS5T_BUTTON_ADD_SELECTED_TEXT_COLOR_HOVER' => 'on-success',
    'BS5T_CHECKOUT_PROGRESS_BAR_BACKGROUND_COLOR' => 'success',
    'BS5T_CHECKOUT_CONTINUE_BACKGROUND_COLOR' => 'cta',
    'BS5T_CHECKOUT_CONTINUE_BACKGROUND_COLOR_HOVER' => 'cta-d',
    'BS5T_CHECKOUT_CONTINUE_COLOR' => 'on-cta',
    'BS5T_CHECKOUT_CONTINUE_COLOR_HOVER' => 'on-cta',
    'BS5T_CHECKOUT_CONTINUE_BORDER_COLOR' => 'cta',
    'BS5T_CHECKOUT_CONTINUE_BORDER_COLOR_HOVER' => 'cta-d',
    'BS5T_CHECKOUT_CONFIRM_BACKGROUND_COLOR' => 'cta',
    'BS5T_CHECKOUT_CONFIRM_BACKGROUND_COLOR_HOVER' => 'cta-d',
    'BS5T_CHECKOUT_CONFIRM_COLOR' => 'on-cta',
    'BS5T_CHECKOUT_CONFIRM_COLOR_HOVER' => 'on-cta',
    'BS5T_CHECKOUT_CONFIRM_BORDER_COLOR' => 'cta',
    'BS5T_CHECKOUT_CONFIRM_BORDER_COLOR_HOVER' => 'cta-d',
    'BS5T_SOLD_OUT_BACKGROUND_COLOR' => 'accent',
    'BS5T_SOLD_OUT_COLOR' => 'on-accent',
    'BS5T_SOLD_OUT_BORDER_COLOR' => 'accent',

    'BS5T_CAROUSEL_PREV_NEXT_COLOR' => 'ink',
    'BS5T_CAROUSEL_PREV_NEXT_COLOR_HOVER' => 'link',
    'BS5T_CAROUSEL_BANNER_INDICATORS_BACKGROUND_COLOR' => 'ink',

    'BS5T_PRIMARY_ADDRESS_ADDRESS_BACKGROUND_COLOR' => 'success',
    'BS5T_PRIMARY_ADDRESS_ADDRESS_COLOR' => 'on-success',
    'BS5T_PRIMARY_ADDRESS_CARD_HEADER_BACKGROUND_COLOR' => 'primary',
    'BS5T_PRIMARY_ADDRESS_CARD_HEADER_COLOR' => 'on-primary',
    'BS5T_PRIMARY_ADDRESS_CARD_BORDER_COLOR' => 'primary',
];

// -----
// [foreground, background, minimum ratio], as setting keys (also published to the colors tool as PAIRS).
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
    // Design check, not text: the navbar's extra button has to stand out from the bar
    // (dark-on-dark made it vanish in the first Orange and Yellow drafts).
    ['BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR', 'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR', $U],
    ['BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR_HOVER', 'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR', $U],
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

    // Bootstrap's own variables, which stylesheet_bs5t_colors.css feeds from these settings:
    // --bs-secondary-color (.text-muted, .form-text) = placeholder, --bs-tertiary-bg = the
    // breadcrumb bar, --bs-code-color / .text-danger = special price, .text-success = Free.
    ['BS5T_BODY_PLACEHOLDER', 'BS5T_BODY_BREADCRUMBS_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_PRODUCTS_SPECIAL_COLOR', 'BS5T_BODY_BACKGROUND_COLOR', $T],
    ['BS5T_BODY_PRODUCTS_FREE_COLOR', 'BS5T_BODY_BACKGROUND_COLOR', $T],
    // Links on tinted backgrounds: the info alert and a hovered sidebox link.
    ['BS5T_BUTTON_LINK_COLOR', 'BS5T_ALERT_INFO_BACKGROUND_COLOR', $T],
    ['BS5T_BUTTON_LINK_COLOR', 'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR_HOVER', $T],
];

return ['schemes' => $schemes, 'assign' => $assign, 'pairs' => $pairs];
