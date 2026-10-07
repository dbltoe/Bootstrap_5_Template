<?php
// -----
// product_reviews_info: Slight modification of the formatting of the 'products_model', if the ZCA Bootstrap template
// is installed and active.
//
if (function_exists('bs5t_template_active') && bs5t_template_active()) {
    if ($review_info->fields['products_model'] != '') {
        $products_model = $review_info->fields['products_model'];
    } else {
        $products_model = '';
    }
}
