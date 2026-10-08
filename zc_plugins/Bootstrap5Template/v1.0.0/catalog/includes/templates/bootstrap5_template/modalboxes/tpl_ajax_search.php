<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// AJAX search modal for the Bootstrap 5 Plugin Template. Included by common/tpl_main_page.php when
// the AJAX search is enabled; opened by the header's search button (Bootstrap's data API).
//
// The form is a real GET form to the search-results page, so Enter -- and search with
// scripting disabled -- work without the script; jscript/ajax_search.js only adds the
// as-you-type results. The length limits come from the AJAX handler so both sides agree.
//
if ($tplSetting->BS5T_AJAX_SEARCH_ENABLE === 'true') {
    if (!class_exists('zcAjaxBs5tSearch', false)) {
        require $bs5tPluginDir . DIR_WS_CLASSES . 'ajax/zcAjaxBs5tSearch.php';
    }

    // -----
    // Status messages for the script, as plain text (the script sets textContent).
    //
    $bs5t_search_text = static fn(string $text): string => htmlspecialchars(html_entity_decode($text, ENT_QUOTES, CHARSET), ENT_QUOTES, CHARSET);
?>
<div id="search-wrapper" class="modal fade" tabindex="-1" aria-labelledby="search-modal-title" aria-hidden="true"
     data-text-min="<?= $bs5t_search_text(sprintf(TEXT_AJAX_SEARCH_MIN_CHARS, zcAjaxBs5tSearch::MIN_KW_LENGTH)) ?>"
     data-text-searching="<?= $bs5t_search_text(TEXT_AJAX_SEARCH_SEARCHING) ?>"
     data-text-results="<?= $bs5t_search_text(TEXT_AJAX_SEARCH_RESULTS) ?>"
     data-text-none="<?= $bs5t_search_text(TEXT_AJAX_SEARCH_NO_RESULTS) ?>"
     data-text-error="<?= $bs5t_search_text(TEXT_AJAX_SEARCH_ERROR) ?>">
    <div class="modal-dialog modal-lg modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="search-modal-title"><?= TEXT_AJAX_SEARCH_TITLE ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= TEXT_MODAL_CLOSE ?>"></button>
            </div>
            <div class="modal-body">
                <?= zen_draw_form('ajax_search', zen_href_link(FILENAME_SEARCH_RESULT, '', $request_type, false), 'get', 'role="search" id="search-form"') ?>
                    <?= zen_draw_hidden_field('main_page', FILENAME_SEARCH_RESULT) ?>
<?php
    if ($tplSetting->BS5T_AJAX_SEARCH_INC_DESC === 'true') {
        echo zen_draw_hidden_field('search_in_description', '1');
    }
    echo zen_hide_session_id();
?>
                    <label for="search-input" class="form-label visually-hidden"><?= BUTTON_SEARCH_ALT ?></label>
                    <div class="input-group">
                        <span class="input-group-text" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
                        <input type="search" id="search-input" name="keyword" class="form-control form-control-lg" autocomplete="off" spellcheck="false"
                               placeholder="<?= TEXT_AJAX_SEARCH_PLACEHOLDER ?>" aria-controls="search-content" aria-describedby="search-status"
                               data-min-length="<?= zcAjaxBs5tSearch::MIN_KW_LENGTH ?>" data-max-length="<?= zcAjaxBs5tSearch::MAX_KW_LENGTH ?>"
                               data-token="<?= zen_output_string_protected($_SESSION['securityToken']) ?>">
                        <button type="submit" class="btn btn-primary"><?= BUTTON_SEARCH_ALT ?></button>
                    </div>
                </form>
                <div class="d-flex align-items-center gap-2 mt-2 small" aria-live="polite">
                    <span id="search-spinner" class="spinner-border spinner-border-sm d-none" aria-hidden="true"></span>
                    <span id="search-status"><?= sprintf(TEXT_AJAX_SEARCH_MIN_CHARS, zcAjaxBs5tSearch::MIN_KW_LENGTH) ?></span>
                </div>
                <div id="search-content" class="mt-3"></div>
            </div>
        </div>
    </div>
</div>
<?php
}
