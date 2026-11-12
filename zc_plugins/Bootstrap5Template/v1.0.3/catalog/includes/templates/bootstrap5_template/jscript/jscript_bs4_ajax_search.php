<?php
// @license  https://www.gnu.org/licenses/gpl-3.0.html GNU General Public License v3.0
// -----
// Part of the AJAX Search (for Bootstrap template) by lat9.
//
// Bootstrap 5 Plugin Template: only the unminified script ships. The fork's ajax_search.min.js
// had fallen behind its source (it predated the debounced search) while the default
// setting served it, so a second copy is a liability; gzipped, the source is ~2.5 KB.
//
if ($tplSetting->BS5T_AJAX_SEARCH_ENABLE === 'true') {
    $script_file = $template->get_template_dir('ajax_search.js', DIR_WS_TEMPLATE, $current_page_base, 'jscript') . '/ajax_search.js';
    $script_file .= '?' . filemtime($script_file);
?>
<script src="<?= $script_file ?>" defer></script>
<?php
}
