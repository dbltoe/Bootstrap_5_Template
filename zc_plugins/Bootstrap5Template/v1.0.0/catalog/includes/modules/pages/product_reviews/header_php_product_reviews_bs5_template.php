<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// product_reviews: Slight modification of the formatting of the 'products_model' and use of the template-specific
// splitPageResults formatting, if the ZCA Bootstrap template is installed and active.
//
// BOOTSTRAP v4.0.0
//
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if (function_exists('bs5t_template_active') && bs5t_template_active()) {
    if ($review->fields['products_model'] != '') {
        $products_model = $review->fields['products_model'];
    } else {
        $products_model = '';
    }
    
    unset($reviews_split, $reviews, $reviewsArray);
    $reviews_split = new bs5t_splitPageResults($reviews_query_raw, $tplSetting->MAX_DISPLAY_NEW_REVIEWS);
    $reviews = $db->Execute($reviews_split->sql_query);
    $reviewsArray = [];
    foreach ($reviews as $next_review) {
        $reviewsArray[] = [
            'id' => $next_review['reviews_id'],
            'customersName' => $next_review['customers_name'],
            'dateAdded' => $next_review['date_added'],
            'reviewsText' => $next_review['reviews_text'],
            'reviewsRating' => $next_review['reviews_rating']
        ];
    }
}
