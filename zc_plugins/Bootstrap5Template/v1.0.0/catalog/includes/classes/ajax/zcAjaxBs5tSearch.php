<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// AJAX product search for the Bootstrap 5 Plugin Template, called by jscript/ajax_search.js as
// ajax.php?act=ajaxBs5tSearch&method=searchProducts.
//
// Based on lat9's AJAX search for the ZCA Bootstrap template. The two notifiers keep
// their original names, so an observer written for that search works with this one.
//
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
class zcAjaxBs5tSearch
{
    // -----
    // Used by ajax.php to further ensure proper AJAX access.
    //
    public const ALLOWED_METHODS = [
        'searchProducts',
    ];

    // -----
    // Min/max keyword length. The modal (modalboxes/tpl_ajax_search.php) hands the same
    // values to the script as data-min-length / data-max-length.
    //
    public const MIN_KW_LENGTH = 3;
    public const MAX_KW_LENGTH = 64;

    // -----
    // Returns ['searchHtml' => rendered results, 'count' => total matches] for
    // $_POST['keywords']. 'count' is -1 when no search was run (search disabled, keyword
    // missing or outside the length limits), so the script can tell "nothing to show"
    // from "no matches".
    //
    public function searchProducts(): array
    {
        global $db, $template, $zco_notifier, $tplSetting;

        $response = ['searchHtml' => '', 'count' => -1];

        if ($tplSetting->BS5T_AJAX_SEARCH_ENABLE !== 'true' || !isset($_POST['keywords']) || !is_string($_POST['keywords'])) {
            return $response;
        }

        $keywords = trim($_POST['keywords']);
        $kwLength = mb_strlen($keywords);
        if ($kwLength < self::MIN_KW_LENGTH || $kwLength > self::MAX_KW_LENGTH) {
            return $response;
        }
        if (!zen_parse_search_string(stripslashes($keywords), $search_keywords)) {
            return $response;
        }

        $from_clause =
            ' FROM ' . TABLE_PRODUCTS . ' p
                INNER JOIN ' . TABLE_PRODUCTS_DESCRIPTION . ' pd
                    ON pd.products_id = p.products_id
                   AND pd.language_id = ' . (int)$_SESSION['languages_id'];

        $where_clause = ' WHERE p.products_status = 1 ';
        $search_fields = [
            'pd.products_name',
            'p.products_model',
        ];
        if ($tplSetting->BS5T_AJAX_SEARCH_INC_DESC === 'true') {
            $search_fields[] = 'pd.products_description';
        }
        $where_clause .= zen_build_keyword_where_clause($search_fields, $keywords);

        $select_clause = 'SELECT DISTINCT p.products_image, p.products_id, p.products_sort_order, pd.products_name, p.master_categories_id, p.products_model';
        $order_by_clause = ' ORDER BY p.products_sort_order, pd.products_name';
        $limit_clause = ' LIMIT ' . max(1, (int)$tplSetting->BS5T_AJAX_SEARCH_RESULTS_PER_PAGE);

        // -----
        // Give a watching observer the opportunity to modify any of the query's clauses.
        //
        $zco_notifier->notify('NOTIFY_AJAX_BOOTSTRAP_SEARCH_CLAUSES', $search_keywords, $select_clause, $from_clause, $where_clause, $order_by_clause, $limit_clause);

        $count = $db->Execute("SELECT COUNT(DISTINCT p.products_id) AS count $from_clause $where_clause");
        $search_results_count = (int)$count->fields['count'];
        $response['count'] = $search_results_count;
        if ($search_results_count === 0) {
            return $response;
        }

        $products_search = [];
        $results = $db->Execute($select_clause . $from_clause . $where_clause . $order_by_clause . $limit_clause);
        foreach ($results as $next_item) {
            $products_id = (int)$next_item['products_id'];
            $next_search_result = [
                'image' => zen_image(DIR_WS_IMAGES . $next_item['products_image'], '', (int)$tplSetting->BS5T_AJAX_SEARCH_IMAGE_WIDTH, (int)$tplSetting->BS5T_AJAX_SEARCH_IMAGE_HEIGHT, 'loading="lazy" class="sugg-img"'),
                'name' => $next_item['products_name'],
                'model' => $next_item['products_model'],
                'products_id' => $products_id,
                'brand' => zen_get_products_manufacturers_name($products_id),
                'price' => zen_get_products_display_price($products_id),
                'link' => zen_href_link(zen_get_info_page($products_id), 'cPath=' . zen_get_generated_category_path_rev($next_item['master_categories_id']) . '&products_id=' . $products_id),
            ];

            // -----
            // Give a watching observer the opportunity to add fields to the current result.
            //
            $zco_notifier->notify('NOTIFY_AJAX_BOOTSTRAP_SEARCH_NEXT_RESULT', $next_item, $next_search_result);

            $products_search[] = $next_search_result;
        }

        ob_start();
        require $template->get_template_dir('tpl_ajax_search_results.php', DIR_WS_TEMPLATE, FILENAME_DEFAULT, 'templates') . '/tpl_ajax_search_results.php';
        $response['searchHtml'] = ob_get_clean();

        return $response;
    }
}
