<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// account_history: Use the template-specific splitPageResults formatting, if the ZCA Bootstrap template is installed and active.
//
// Last updated: Bootstrap 4.0.0
//
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
if ($accountHasHistory && function_exists('bs5t_template_active') && bs5t_template_active()) {
    // -----
    // Retrieve the paginated SQL query from the 'base' split-page collection, stripping off the
    // trailing 'LIMIT ' clause and submit that to the Bootstrap template's split-pages class
    // for proper pagination display.
    //
    $history_query = $history_split->getSqlQuery();
    $history_query = substr($history_query, 0, strripos($history_query, ' limit'));
    $history_split = new bs5t_splitPageResults($history_query, $tplSetting->MAX_DISPLAY_ORDER_HISTORY);
}
