<?php

/**
 * product_listing_alpha_sorter module
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: Scott Wilson 2024 Mar 09 Modified in v2.0.0-rc2 $
 *
 * Bootstrap 5 Plugin Template: core's module, with Bootstrap 5's visually-hidden in place of
 * the Bootstrap 4 sr-only class on the label.
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

// build alpha sorter dropdown
if ($tplSetting->PRODUCT_LIST_ALPHA_SORTER === 'true') {
    $letters_list = [];
    if (empty($_GET['alpha_filter_id'])) {
        $letters_list[] = ['id' => '0', 'text' => TEXT_PRODUCTS_LISTING_ALPHA_SORTER_NAMES];
    } else {
        $letters_list[] = ['id' => '0', 'text' => TEXT_PRODUCTS_LISTING_ALPHA_SORTER_NAMES_RESET];
    }
    for ($i = 65; $i < 91; $i++) {
        $letters_list[] = ['id' => sprintf('%02d', $i), 'text' => chr($i)];
    }
    for ($i = 48; $i < 58; $i++) {
        $letters_list[] = ['id' => sprintf('%02d', $i), 'text' => chr($i)];
    }

    $zco_notifier->notify('NOTIFY_PRODUCT_LISTING_ALPHA_SORTER_SELECTLIST', $prefix ?? '', $letters_list);

    if (TEXT_PRODUCTS_LISTING_ALPHA_SORTER !== '') {
        echo '<label class="inputLabel" for="select-alpha_filter_id">' . TEXT_PRODUCTS_LISTING_ALPHA_SORTER . '</label>';
    } else {
        echo '<label class="inputLabel visually-hidden" for="select-alpha_filter_id">' . TEXT_PRODUCTS_LISTING_ALPHA_SORTER_NAMES . '</label>';
    }
    echo zen_draw_pull_down_menu('alpha_filter_id', $letters_list, ($_GET['alpha_filter_id'] ?? ''), 'onchange="this.form.submit()" aria-label="' . TEXT_PRODUCTS_LISTING_ALPHA_SORTER_NAMES . '"');
}
