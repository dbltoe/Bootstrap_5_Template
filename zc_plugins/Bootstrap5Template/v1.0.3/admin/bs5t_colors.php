<?php
/**
 * @package admin
 * @copyright Copyright 2003-2016 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: Author: DrByte  Fri Feb 26 00:25:51 2016 -0500 Modified in v1.5.5 $
 *
 * BOOTSTRAP v4.0.0
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
use Zencart\Plugins\Admin\Bootstrap5Template\Bs5tColors;
use Zencart\Plugins\Admin\Bootstrap5Template\Bs5tColorSchemes;

require 'includes/application_top.php';

// -----
// Load the class-helper for the tool's processing.
//
$bc = new Bs5tColors();

// Without a valid config group present, it means the ZCA Bootstrap module isn't installed/configured yet/anymore.
$gID = $bc->getGroupId();
if ($gID === null) {
    $messageStack->add_session(MISSING_CONFIGURATION, 'error');
    zen_redirect(zen_href_link(FILENAME_DEFAULT));
}

$template_info = $bc->getBootstrapTemplates();
if (count($template_info) === 0) {
    $messageStack->add_session(ERROR_NO_BOOTSTRAP_TEMPLATES, 'error');
    zen_redirect(zen_href_link(FILENAME_DEFAULT));
}

$selected_template = $bc->getSelectedTemplate();

// -----
// A scheme's name in the admin's language, e.g. 'red' => 'Red'.
//
function bs5t_scheme_name(string $scheme): string
{
    $constant = 'TEXT_SCHEME_' . strtoupper($scheme);
    return defined($constant) ? constant($constant) : ucfirst($scheme);
}

$action = $_GET['action'] ?? '';
switch ($action) {
    case 'uploadcsv':
        $csv_file = new \upload('csv_file');
        $csv_file->set_extensions(['csv']);
        $csv_file->set_destination(DIR_FS_UPLOADS);
        if ($csv_file->parse() === false) {
            zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        }

        $color_list = [];
        $fail_count = 0;
        if (!empty($_FILES['csv_file']['tmp_name'])) {
            $import_issues_logfile = DIR_FS_LOGS . '/zca_bootstrap_colors_' . $selected_template . '_' . date('Ymd_His') . '.log';
            [$color_list, $fail_count] = $bc->readCsv($_FILES['csv_file']['tmp_name'], $import_issues_logfile);
        }

        if ($fail_count !== 0) {
            $messageStack->add_session(CSV_FILE_MALFORMED, 'error');
        } elseif ($color_list === []) {
            $messageStack->add_session(NO_CSV_FILE, 'error');
        } else {
            [$success_count, $fail_count] = $bc->updateFromCsv($color_list, $import_issues_logfile);

            if ($fail_count === 0) {
                $messageStack->add_session(sprintf(UPLOAD_FILE_PROCESSED_ALL_OK, $success_count), 'success');
            } else {
                $messageStack->add_session(sprintf(UPLOAD_FILE_PROCESSED_SOME_OK, $success_count, $success_count + $fail_count), 'caution');
            }
        }
        zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        break;

    case 'downloadcsv':
        $filename = 'bootstrap5_colors_' . $selected_template . '_' . date('Ymd_His') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $filename);
        $out = fopen('php://output', 'w');
        $bc->writeCsv($out);
        fclose($out);
        die();
        break;

    // -----
    // Loading a scheme or restoring saved colors replaces every color, so the colors in place
    // are saved first; if they can't be, nothing is changed.
    //
    case 'loadscheme':
        $scheme = (string)($_POST['scheme'] ?? '');
        if (!isset(Bs5tColorSchemes::SCHEMES[$scheme])) {
            $messageStack->add_session(ERROR_SCHEME_UNKNOWN, 'error');
            zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        }
        $backup = $bc->backupColors($scheme);
        if ($backup === null) {
            $messageStack->add_session(sprintf(ERROR_BACKUP_FAILED, DIR_FS_BACKUP), 'error');
            zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        }
        [$success_count, $fail_count] = $bc->applyColors(Bs5tColorSchemes::SCHEMES[$scheme]);
        $messageStack->add_session(
            sprintf(SCHEME_LOADED, bs5t_scheme_name($scheme), $success_count, htmlspecialchars($backup, ENT_COMPAT, CHARSET)),
            ($fail_count === 0) ? 'success' : 'warning'
        );
        zen_redirect(zen_href_link(FILENAME_BS5T_COLORS, 'saved=1'));
        break;

    case 'restorebackup':
        $restore_path = $bc->getBackupPath((string)($_POST['file'] ?? ''));
        if ($restore_path === null) {
            $messageStack->add_session(ERROR_BACKUP_NOT_FOUND, 'error');
            zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        }
        $import_issues_logfile = DIR_FS_LOGS . '/zca_bootstrap_colors_' . $selected_template . '_' . date('Ymd_His') . '.log';
        [$color_list, $fail_count] = $bc->readCsv($restore_path, $import_issues_logfile);
        if ($fail_count !== 0 || count($color_list) < 2) {
            $messageStack->add_session(CSV_FILE_MALFORMED, 'error');
            zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        }
        $backup = $bc->backupColors('restore');
        if ($backup === null) {
            $messageStack->add_session(sprintf(ERROR_BACKUP_FAILED, DIR_FS_BACKUP), 'error');
            zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        }
        [$success_count, $fail_count] = $bc->updateFromCsv($color_list, $import_issues_logfile);
        $messageStack->add_session(
            sprintf(BACKUP_RESTORED, htmlspecialchars(basename($restore_path), ENT_COMPAT, CHARSET), $success_count, htmlspecialchars($backup, ENT_COMPAT, CHARSET)),
            ($fail_count === 0) ? 'success' : 'warning'
        );
        zen_redirect(zen_href_link(FILENAME_BS5T_COLORS, 'saved=1'));
        break;

    case 'downloadbackup':
        $download_path = $bc->getBackupPath((string)($_GET['file'] ?? ''));
        if ($download_path === null) {
            $messageStack->add_session(ERROR_BACKUP_NOT_FOUND, 'error');
            zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        }
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . basename($download_path));
        readfile($download_path);
        die();
        break;

    case 'deletebackup':
        $delete_path = $bc->getBackupPath((string)($_POST['file'] ?? ''));
        if ($delete_path === null || !unlink($delete_path)) {
            $messageStack->add_session(ERROR_BACKUP_NOT_FOUND, 'error');
        } else {
            $messageStack->add_session(sprintf(BACKUP_DELETED, htmlspecialchars(basename($delete_path), ENT_COMPAT, CHARSET)), 'success');
        }
        zen_redirect(zen_href_link(FILENAME_BS5T_COLORS, 'saved=1'));
        break;

    case 'saveall':
        $colors = $_POST['colors'] ?? false;
        $original = $_POST['orig'] ?? false;
        if (!is_array($colors) || !is_array($original) || count($colors) === 0) {
            $messageStack->add_session(MESSAGE_NOTHING_CHANGED, 'warning');
            zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        }

        [$update_count, $error_count] = $bc->updateFromForm($colors, $original);

        $messageStack->add_session(sprintf(SAVED_CONFIGURATION_MESSAGE, $update_count, $error_count), ($error_count === 0) ? 'success' : 'warning');
        zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        break;

    case 'choose':
        $bc->setSelectedTemplate($_POST['ln'] ?? '');
        zen_redirect(zen_href_link(FILENAME_BS5T_COLORS));
        break;

    default:
        break;
}
?>
<!doctype html>
<html <?= HTML_PARAMS ?>>
  <head>
    <?php require DIR_WS_INCLUDES . 'admin_html_head.php'; ?>
    <link rel="stylesheet" href="<?= $zca_bootstrap_colors_path ?>includes/css/colorpicker.css">
  </head>
  <body>
    <!-- header //-->
    <?php require DIR_WS_INCLUDES . 'header.php'; ?>
    <!-- header_eof //-->

    <!-- body //-->
    <main id="bs5tColors" class="container-fluid">
        <h1><?= HEADING_TITLE ?> <small><b>(v<?= zen_config('BS5T_BOOTSTRAP_COLORS_VERSION') ?>)</b></small></h1>
        <p class="text-center h4" style="line-height: 1.5"><?= sprintf(HEADING_SUBTITLE, '<em>' . $template_info[$selected_template]['name'] . '</em>') ?></p>

        <div id="csv-row" class="row pt-4 bg-info">
            <div class="col-md-5">
                <?= zen_draw_form('upload_csv', FILENAME_BS5T_COLORS, 'action=uploadcsv', 'post', 'enctype="multipart/form-data" class="form-horizontal"') ?>
                    <div class="form-group bs5t-inline-form">
                        <?= zen_draw_label(TEXT_QUERY_FILENAME, 'csv_file', 'class="control-label"') ?>
                        <div class="bs5t-field">
                            <?= zen_draw_file_field('csv_file', '', 'class="form-control" id="csv_file"') ?>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <?= BUTTON_UPLOAD_CSV ?>
                        </button>
                    </div>
                <?= '</form>' ?>
            </div>

            <div class="col-md-2">
                <a class="btn btn-primary" role="button" href="<?= zen_href_link(FILENAME_BS5T_COLORS, 'action=downloadcsv', 'SSL') ?>">
                    <?= BUTTON_DOWNLOAD_CSV ?>
                </a>
            </div>
<?php
$template_array = [];
foreach ($template_info as $key => $info) {
    $template_array[] = ['id' => $key, 'text' => $info['name']];
}

?>
            <div class="col-md-5">
                <?= zen_draw_form('choose', FILENAME_BS5T_COLORS, 'action=choose', 'post', 'class="form-horizontal"') ?>
                    <div class="form-group bs5t-inline-form">
                        <?= zen_draw_label(TEXT_CHOOSE_LABEL, 'ln', 'class="control-label"') ?>
                        <div class="bs5t-field">
                            <?= zen_draw_pull_down_menu('ln', $template_array, $selected_template, 'class="form-control" id="ln"') ?>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <?= BUTTON_GO ?>
                        </button>
                    </div>
                <?= '</form>' ?>
            </div>
        </div>
<?php
$scheme_array = [];
foreach (array_keys(Bs5tColorSchemes::SCHEMES) as $scheme) {
    $scheme_array[] = ['id' => $scheme, 'text' => bs5t_scheme_name($scheme)];
}
$matching_scheme = $bc->getMatchingScheme();
?>
        <div id="scheme-row" class="row pt-4 mt-3 bg-info">
            <div class="col-md-6">
                <?= zen_draw_form('load_scheme', FILENAME_BS5T_COLORS, 'action=loadscheme', 'post', 'class="form-horizontal" id="load-scheme"') ?>
                    <div class="form-group bs5t-inline-form">
                        <?= zen_draw_label(TEXT_SCHEME_LABEL, 'scheme', 'class="control-label"') ?>
                        <div class="bs5t-field">
                            <?= zen_draw_pull_down_menu('scheme', $scheme_array, $matching_scheme ?? Bs5tColorSchemes::DEFAULT_SCHEME, 'class="form-control" id="scheme"') ?>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <?= BUTTON_LOAD_SCHEME ?>
                        </button>
                    </div>
                <?= '</form>' ?>
            </div>
            <div class="col-md-6">
                <p class="bs5t-scheme-status">
                    <?= ($matching_scheme === null) ? TEXT_SCHEME_MATCHES_NONE : sprintf(TEXT_SCHEME_MATCHES, '<b>' . bs5t_scheme_name($matching_scheme) . '</b>') ?>
                    <?= TEXT_SCHEME_NOTE ?>
                </p>
            </div>
        </div>
<?php
$backups = $bc->getBackups();
?>
        <details id="saved-colors" class="mt-3"<?= (isset($_GET['saved']) && $backups !== []) ? ' open' : '' ?>>
            <summary><?= sprintf(HEADING_SAVED_COLORS, count($backups)) ?></summary>
<?php
if ($backups === []) {
?>
            <p class="mt-2"><?= TEXT_SAVED_COLORS_NONE ?></p>
<?php
} else {
?>
            <p class="mt-2"><?= TEXT_SAVED_COLORS_INTRO ?></p>
            <table class="table table-condensed">
                <thead>
                    <tr>
                        <th scope="col"><?= TABLE_HEADING_SAVED ?></th>
                        <th scope="col"><?= TABLE_HEADING_SAVED_BEFORE ?></th>
                        <th scope="col"><span class="sr-only"><?= TABLE_HEADING_ACTIONS ?></span></th>
                    </tr>
                </thead>
                <tbody>
<?php
    foreach ($backups as $file => $backup) {
        $file_html = htmlspecialchars($file, ENT_COMPAT, CHARSET);
?>
                    <tr>
                        <td><?= ($backup['saved'] === 0) ? $file_html : zen_datetime_short(date('Y-m-d H:i:s', $backup['saved'])) ?></td>
                        <td><?= match ($backup['before']) {
                            'restore' => TEXT_SAVED_BEFORE_RESTORE,
                            'editor' => TEXT_SAVED_BEFORE_EDITOR,      // the Pro add-on's Color Editor
                            default => sprintf(TEXT_SAVED_BEFORE_SCHEME, bs5t_scheme_name($backup['before'])),
                        } ?></td>
                        <td class="bs5t-saved-actions">
                            <?= zen_draw_form('restore_' . md5($file), FILENAME_BS5T_COLORS, 'action=restorebackup', 'post', 'class="bs5t-restore"') . zen_draw_hidden_field('file', $file) ?>
                                <button type="submit" class="btn btn-primary"><?= BUTTON_RESTORE ?></button>
                            <?= '</form>' ?>
                            <a class="btn btn-default" role="button" href="<?= zen_href_link(FILENAME_BS5T_COLORS, 'action=downloadbackup&file=' . rawurlencode($file)) ?>"><?= BUTTON_DOWNLOAD ?></a>
                            <?= zen_draw_form('delete_' . md5($file), FILENAME_BS5T_COLORS, 'action=deletebackup', 'post', 'class="bs5t-delete"') . zen_draw_hidden_field('file', $file) ?>
                                <button type="submit" class="btn btn-default"><?= BUTTON_DELETE ?></button>
                            <?= '</form>' ?>
                        </td>
                    </tr>
<?php
    }
?>
                </tbody>
            </table>
<?php
}
?>
        </details>
<?php
// -----
// Run a quick check of the colors' configuration to see if any of the
// colors are currently 'not-set'. If none are, then the 'column' associated
// with a "Set Default?" checkbox need not be rendered.
//
$not_set_check = $db->Execute(
    "SELECT *
       FROM " . TABLE_CONFIGURATION . "
      WHERE configuration_group_id = " . $gID . "
        AND configuration_value = 'not-set'
      LIMIT 1"
);
$not_set_present = !$not_set_check->EOF;
unset($not_set_check);
?>
        <p class="pt-2"><b><?= TEXT_NOTES ?></b></p>
        <ul>
            <?= TEXT_NOTE_LIST ?>
            <?= TEXT_NOTE_SCHEME_LIST ?>
            <?= ($not_set_present === true) ? TEXT_NOTE_NOTSET_LIST : '' ?>
        </ul>
<?php
$filter_types = [
    ['id' => 'color', 'text' => TEXT_FILTER_COLOR_VALUE],
    ['id' => 'title', 'text' => TEXT_FILTER_TITLE_CONTAINS],
];
?>
        <div id="filter-row" class="row pt-4 bg-info">
            <div class="col-md-6">
                <form class="form-horizontal" action="javascript:void(0);" method="get">
                    <div class="form-group">
                        <label for="filter-type" class="col-sm-2 control-label"><?= TEXT_LABEL_FILTER_BY ?></label>
                        <div class="col-sm-4">
                            <?= zen_draw_pull_down_menu('filter_type', $filter_types, 'color', 'id="filter-type" class="form-control"') ?>
                        </div>
                        <div class="col-sm-6">
                            <div class="input-group">
                                <input id="filter-val" class="form-control" placeholder="<?= TEXT_PLACEHOLDER_CHOOSE_COLOR ?>">
                                <span class="input-group-btn">
                                    <button id="go-cf" type="submit" class="btn btn-primary"><?= BUTTON_GO ?></button>
                                </span>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <?= zen_draw_form('configuration', FILENAME_BS5T_COLORS, 'action=saveall', 'post', 'class="form-horizontal"') ?>
        <div class="row dataTableHeadingRow py-3 d-xs-none">
            <div class="col-sm-4 dataTableHeadingContent"><?= TABLE_HEADING_CONFIGURATION_TITLE ?></div>
            <div class="col-sm-6 dataTableHeadingContent text-center"><?= TABLE_HEADING_CONFIGURATION_VALUE ?></div>
            <div class="col-sm-2 dataTableHeadingContent text-center"><?= TABLE_HEADING_DATES ?></div>
        </div>
<?php
$configuration = $db->Execute(
    "SELECT configuration_id, configuration_title, configuration_value, configuration_key, configuration_description, date_added, last_modified
       FROM " . TABLE_CONFIGURATION . "
      WHERE configuration_group_id = " . $gID . "
      ORDER BY sort_order"
);
foreach ($configuration as $item) {
    $cID = $item['configuration_id'];

    // -----
    // The configured value for any color-setting *added* on an upgrade is set to 'not-set', giving
    // the site to provide coloring that matches their theme.
    //
    $cfgValue = htmlspecialchars((string)$bc->getCurrentColorValue($item['configuration_key']), ENT_COMPAT, CHARSET, true);
    $cfgValueColor = empty($cfgValue) ? '#000000' : $cfgValue;

    // -----
    // Determine whether the associated setting was added during v3.5.2 or later.  If so, its value can be set to "not-set"
    // with no unwanted effect on the storefront; otherwise, not so!
    //
    $not_set_ok = str_contains($item['configuration_description'], 'Added');

    // -----
    // Determine the color's default value from its description.  The admin's color-install script has formatted the
    // description as 'Default: {default_color}.[ Added in v{version}.]', so the default color is found by first
    // stripping 'Default: ' and then grabbing everything left up to the '.' that follows the {default_color}
    // specification.
    //
    $cfg_default_color = strstr(str_replace('Default: ', '', $item['configuration_description']), '.', true);
?>
        <div class="row dataTableRow row-hover align-items-center mt-1 py-2">
            <div class="col-sm-4 bc-title">
                <span id="ctitle-<?= $cID ?>"><?= $item['configuration_title'] ?></span>
<?php
    if (!empty(zen_config('ADMIN_CONFIGURATION_KEY_ON'))) {
?>
                <p class="p-1"><small class="text-muted">Key: <?= $item['configuration_key'] ?></small></p>
<?php
    }
?>
            </div>

            <div class="col-sm-6 color-value">
<?php
    $default_column_width = '6';
    $disabled = '';
    if ($not_set_present === true) {
        $default_column_width = '4';
?>
                <div class="col-sm-3">
<?php
        if ($not_set_ok === true && $cfgValueColor === 'not-set') {
            $disabled = 'disabled';
            $choose_id = "choose-$cID";
?>
                    <div class="form-check bs5t-choose">
                        <?= zen_draw_checkbox_field('choose', '', false, '', 'id="' . $choose_id . '" class="form-check-input color-choose" data-cid="' . $cID . '" data-default="' . $cfg_default_color . '"') ?>
                        <?= zen_draw_label(TEXT_LABEL_NOT_SET_USE_DEFAULT, $choose_id, 'class="form-check-label control-label"') ?>
                    </div>
<?php
        }
?>
                </div>
<?php
    }
?>
                <div class="col-sm-4 text-center">
                    <?= zen_draw_input_field("colors[$cID]", $cfgValueColor, 'class="form-control color-val" data-cid="' . $cID . '" data-color-format="hex" size="8" aria-labelledby="ctitle-' . $cID . '" ' . $disabled) ?>
                </div>
                <div class="col-sm-<?= $default_column_width ?> col-md-4">
                    <div class="row px-2"><small class="text-muted">
                        <div class="col-xs-6 px-1 text-right">
                            <?= TEXT_DEFAULT ?>
                        </div>
                        <div class="col-xs-6 px-1">
                            <i class="fa fa-square fa-border" aria-hidden="true" style="color: <?= $cfg_default_color ?>;"></i>
                            <?= $cfg_default_color ?>
                        </div>
                    </small></div>
                    <div class="row px-2"><small class="text-muted">
                        <div class="col-xs-6 px-1 text-right">
                            <?= TEXT_CURRENT ?>
                        </div>
                        <div class="col-xs-6 px-1">
<?php
    if ($cfgValueColor === 'not-set') {
        echo 'not-set';
    } else {
?>
                            <i class="fa fa-square fa-border" aria-hidden="true" style="color: <?= $cfgValueColor ?>;"></i>
                            <?= $cfgValueColor ?>
                        </div>
<?php
    }
?>
                    </small></div>
                    <?= zen_draw_hidden_field("orig[$cID]", $cfgValueColor) ?>
                </div>
            </div>
            <div class="col-sm-2 text-center">
                <?= zen_date_short($item['date_added']) . ' / ' . (!empty($item['last_modified']) ? zen_date_short($item['last_modified']) : '&mdash;') ?>
            </div>
        </div>
<?php
}
?>
        <div class="save-button d-flex flex-column">
            <button id="back-to-top" class="btn btn-primary d-none d-md-inline-block mb-1" title="<?=  BUTTON_BACK_TO_TOP_TITLE ?>" aria-label="<?=  BUTTON_BACK_TO_TOP_TITLE ?>">
                <i aria-hidden="true" class="fas fa-chevron-circle-up"></i> <?= BUTTON_BACK_TO_TOP ?>
            </button>
            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> <?= BUTTON_SAVE_ALL ?></button>
        </div>
        <?= '</form>' ?>
    </main>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinycolor/1.6.0/tinycolor.min.js" integrity="sha512-AvCfbOQzCVi2ctVWF4m89jLwTn/zVPJuS7rhiKyY3zqyCdbPqtvNa0I628GJqPytbowfFjkAGOpq85E5kQc40Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="<?= $zca_bootstrap_colors_path ?>includes/javascript/colorpicker.js?v380"></script>
    <script>
    $(document).ready(function(){
        $('.color-val').ColorPickerSliders({
            placement: 'bottom',
            hsvpanel: true,
            previewformat: 'hex',
            // Don't paint each field in its own color: black or white text on a mid-tone
            // field can't reach 7:1 (6.04:1 at best on #8a5800). The swatches beside each
            // field show the colors; the field stays dark text on white.
            previewontriggerelement: false,
            // Its default makes each field read-only until a second click (to keep a phone's
            // keyboard closed), which also blocks typing a hex value; keep the fields editable.
            preventtouchkeyboardonshow: false,
            onchange: function(triggerelement, color) {
                let changedColor = $('input[name="colors['+triggerelement.data('cid')+']"]');
                if ($('input[name="orig['+triggerelement.data('cid')+']"]').val() === color.tiny.toHexString()) {
                    changedColor.next('div.changed').remove();

                } else if (changedColor.next('div.changed').length === 0) {
                    changedColor.after('<div class="changed mt-1"><small><?= TEXT_CHANGED ?></small></div>');
                }
            },
        });
        // The picker sets tabindex="-1" on every field it controls, which takes all of them out
        // of the Tab order; text fields are focusable without it.
        $('.color-val').removeAttr('tabindex');

        $('.color-choose').on('change', function(){
            let cID = $(this).data('cid');
            $('input[name="colors['+cID+']"').after('<div class="changed mt-1"><small><?= TEXT_CHANGED ?></small></div>');
            $('input[name="colors['+cID+']"')
                .attr('value', $(this).data('default'))
                .prop('disabled', false)
                .trigger('change');

            $('input[name="colors['+cID+']"').trigger('colorpickersliders.updateColor', $(this).data('default'));
            $(this).closest('.bs5t-choose').remove();
        });

        // Loading a scheme, restoring or deleting saved colors: say what happens first.
        $('#load-scheme').on('submit', function(){
            return confirm(<?= json_encode(TEXT_SCHEME_CONFIRM) ?>.replace('%s', $('#scheme option:selected').text()));
        });
        $('.bs5t-restore').on('submit', function(){
            return confirm(<?= json_encode(TEXT_RESTORE_CONFIRM) ?>);
        });
        $('.bs5t-delete').on('submit', function(){
            return confirm(<?= json_encode(TEXT_DELETE_CONFIRM) ?>);
        });

        $('#filter-type').on('change', function(){
            $('#filter-val').val('');
            $('#go-cf').trigger('click');
        });

        $('#go-cf').on('click', function(e){
            if ($('#filter-val').val().length === 0) {
                if ($('#filter-type').val() === 'color') {
                    $('#filter-val').attr('placeholder', '<?= TEXT_PLACEHOLDER_CHOOSE_COLOR ?>');
                } else {
                    $('#filter-val').attr('placeholder', '<?= TEXT_PLACEHOLDER_CHOOSE_TITLE ?>');
                }
                $('div.row-hover').show();
            } else if ($('#filter-type').val() === 'color') {
                $('input.color-val').each(function(){
                    if ($(this).attr('value') !== $('#filter-val').val()) {
                        $(this).closest('div.row-hover').hide();
                    }
                });
            } else {
                $('div.bc-title').each(function(){
                    if ($(this).text().indexOf($('#filter-val').val()) === -1) {
                        $(this).closest('div.row-hover').hide();
                    }
                });
            }
        });

        if ($('#back-to-top').length) {
            var scrollTrigger = 100, // px
            backToTop = function () {
                var scrollTop = $(window).scrollTop();
                if (scrollTop > scrollTrigger) {
                    $('#back-to-top').addClass('show');
                } else {
                    $('#back-to-top').removeClass('show');
                }
            };
            backToTop();
            $(window).on('scroll', function () {
                backToTop();
            });
            $('#back-to-top').on('click', function (e) {
                e.preventDefault();
                $('html,body').animate({
                    scrollTop: 0
                }, 700);
            });
        }
    });
    </script>
    <!-- footer //-->
    <?php require DIR_WS_INCLUDES . 'footer.php'; ?>
    <!-- footer_eof //-->
    <br>
  </body>
</html>
<?php require DIR_WS_INCLUDES . 'application_bottom.php';
