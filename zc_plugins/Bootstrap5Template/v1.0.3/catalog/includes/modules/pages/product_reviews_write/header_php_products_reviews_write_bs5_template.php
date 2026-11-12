<?php
// @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License v3.0
// -----
// product_reviews_write: Slight modification of the formatting of the 'products_model', if the ZCA Bootstrap template
// is installed and active.
//
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (function_exists('bs5t_template_active') && bs5t_template_active()) {
    if ($product_info->fields['products_model'] != '') {
        $products_model = $product_info->fields['products_model'];
    } else {
        $products_model = '';
    }
}
