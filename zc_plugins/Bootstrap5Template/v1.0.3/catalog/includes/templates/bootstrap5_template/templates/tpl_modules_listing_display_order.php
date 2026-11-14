<?php
/**
 * Module Template
 *
 * BOOTSTRAP 3.8.0
 *
 * @copyright Copyright 2003-2024 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: Scott Wilson 2024 Mar 09 Modified in v2.0.0-rc2 $
 */
if (isset($show_sort_by_on_product_listing) && $show_sort_by_on_product_listing === false) {
    return;
}

$disp_order = (int)($disp_order ?? 0);
if ($disp_order <= 0 || $disp_order > 8) {
    $disp_order = 8;
}

// NOTE: to remove a sort order option add a PHP comment around the option to be removed
$display_order_options = [
    ['id' => '8', 'text' => TEXT_INFO_SORT_BY_RECOMMENDED],
    ['id' => '1', 'text' => TEXT_INFO_SORT_BY_PRODUCTS_NAME],
    ['id' => '2', 'text' => TEXT_INFO_SORT_BY_PRODUCTS_NAME_DESC],
    ['id' => '3', 'text' => TEXT_INFO_SORT_BY_PRODUCTS_PRICE],
    ['id' => '4', 'text' => TEXT_INFO_SORT_BY_PRODUCTS_PRICE_DESC],
    ['id' => '5', 'text' => TEXT_INFO_SORT_BY_PRODUCTS_MODEL],
    ['id' => '6', 'text' => TEXT_INFO_SORT_BY_PRODUCTS_DATE_DESC],
    ['id' => '7', 'text' => TEXT_INFO_SORT_BY_PRODUCTS_DATE],
];
?>
<div id="listingDisplayOrderSorter">
<?php
$excluded_get_params = [
    'disp_order',
];
if (!isset($_GET['cPath'], $cPath)) {
    $excluded_get_params[] = 'cPath';
}
echo
    zen_draw_form('sorter_form', zen_href_link($_GET['main_page']), 'get', 'class="d-flex flex-wrap align-items-center gap-2"') .
        zen_post_all_get_params($excluded_get_params) .
        zen_hide_session_id();
?>
    <div class="mb-3">
        <label for="disp-order-sorter"><?= TEXT_INFO_SORT_BY ?></label>
        <?= zen_draw_pull_down_menu('disp_order', $display_order_options, $disp_order, 'id="disp-order-sorter" class="mx-2" onchange="this.form.submit();"') ?>
    </div>
    <?= '</form>' ?>
</div>
