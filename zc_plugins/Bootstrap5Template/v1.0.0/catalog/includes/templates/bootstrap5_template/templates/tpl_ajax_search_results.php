<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// Results markup for the Bootstrap 5 Plugin Template's AJAX search, rendered by
// classes/ajax/zcAjaxBs5tSearch.php. In scope: $products_search, $search_results_count,
// $keywords and $tplSetting.
//
// Each result is one link in a list-group, so the arrow keys (jscript/ajax_search.js) and
// Tab move through whole results; the thumbnail's alt is empty because the product name
// is the link text right beside it.
//
$view_all_parameters = 'keyword=' . urlencode($keywords) . (($tplSetting->BS5T_AJAX_SEARCH_INC_DESC === 'true') ? '&search_in_description=1' : '');
?>
<div class="list-group list-group-flush sugg-list">
<?php
foreach ($products_search as $next) {
?>
    <a href="<?= $next['link'] ?>" class="list-group-item list-group-item-action d-flex align-items-center gap-3 sugg-item">
        <span class="flex-shrink-0"><?= $next['image'] ?></span>
        <span class="flex-grow-1 min-w-0">
            <span class="d-block fw-semibold sugg-name"><?= $next['name'] ?></span>
<?php
    if ((string)$next['model'] !== '' || (string)$next['brand'] !== '') {
?>
            <span class="d-block small sugg-meta"><?= implode(' &middot; ', array_filter([zen_output_string_protected((string)$next['model']), zen_output_string_protected((string)$next['brand'])], 'strlen')) ?></span>
<?php
    }
?>
        </span>
        <span class="flex-shrink-0 text-end sugg-price"><?= $next['price'] ?></span>
    </a>
<?php
}
?>
</div>
<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 sugg-footer">
    <span class="small"><?= sprintf(TEXT_AJAX_SEARCH_RESULTS, $search_results_count) ?></span>
    <a class="btn btn-primary sugg-button" href="<?= zen_href_link(FILENAME_SEARCH_RESULT, $view_all_parameters) ?>"><?= TEXT_AJAX_SEARCH_VIEW_ALL ?></a>
</div>
