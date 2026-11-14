<?php
/**
 *  bs5t_colors.php
 *
 * @copyright Copyright 2003-2018 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version Author: rbarbour (ZCAdditions.com)  7/01/2018 06:00 AM Modified ZCA-BS-COLORS
 *
 * BOOTSTRAP v4.0.0
 */
return [
    // The browser tab's title; without it Zen Cart builds one from the file name ("Bs5t Colors").
    'TITLE' => 'Admin Bootstrap 5 Colors',
    'HEADING_TITLE' => 'Bootstrap 5 Colors',
    'HEADING_SUBTITLE' => 'Currently editing colors for the %s template.',

    'TEXT_NOTES' => ' Notes:',
    'TEXT_NOTE_LIST' =>
        '<li>All changes are saved when you click the <em>Save All</em> button.</li>',
    'TEXT_NOTE_NOTSET_LIST' =>
        '<li>Every color starts at the template\'s default palette, which meets WCAG AAA contrast. Check the contrast of any color you change against the colors shown beside it.</li>' .
        '<li>A color set to <code>not-set</code> falls back to the page\'s inherited color and shows a <em>Use Default?</em> checkbox. Click that checkbox to set the color to its default.</li>',

    'TABLE_HEADING_CONFIGURATION_TITLE' => 'Title',
    'TABLE_HEADING_CONFIGURATION_VALUE' => 'Value',
    'TABLE_HEADING_NOT_SET_OK' => '&quot;not-set&quot; OK?',
    'TABLE_HEADING_DATES' => 'Date Added / Last Modified',

    'BUTTON_BACK_TO_TOP' => 'Top',
    'BUTTON_BACK_TO_TOP_TITLE' => 'Back To Top',
    'BUTTON_GO' => 'Go',
    'BUTTON_SAVE_ALL' => 'Save All',
    'MESSAGE_NOTHING_CHANGED' => 'No colors were updated.',
    'SAVED_CONFIGURATION_MESSAGE' => '%1$u color(s) updated; %2$u bypassed due to error.',
    'TEXT_CHANGED' => '(Changed)',
    'TEXT_CURRENT' => 'Current: ',
    'TEXT_DEFAULT' => 'Default: ',
    'TEXT_FILTER_COLOR_VALUE' => 'Color Value',
    'TEXT_FILTER_TITLE_CONTAINS' => 'Title Contains',
    'TEXT_INHERITED' => 'Inherited: ',
    'TEXT_LABEL_FILTER_BY' => 'Filter By:',
    'TEXT_LABEL_NOT_SET_USE_DEFAULT' => 'Use Default?',
    'TEXT_PLACEHOLDER_CHOOSE_COLOR' => 'Display only this color',
    'TEXT_PLACEHOLDER_CHOOSE_TITLE' => 'Display titles that contain ...',

    'TEXT_CHOOSE_LABEL' => 'Choose Template:',

    'BUTTON_DOWNLOAD_CSV' => 'Download CSV',
    'BUTTON_UPLOAD_CSV' => 'Upload CSV',
    'TEXT_QUERY_FILENAME' => 'Upload file:',

    'CSV_HEADER_KEY' => 'Key',
    'CSV_HEADER_VALUE' => 'Value',
    'CSV_HEADER_TITLE' => 'Title',
    'CSV_HEADER_DEFAULT' => 'Default',

    'UPLOAD_FILE_PROCESSED_ALL_OK' => 'File Processed; all %u updates successful.',
    'UPLOAD_FILE_PROCESSED_SOME_OK' => 'File Processed; %1$u out of %2$u updates successful.',

    'TEXT_NOTE_SCHEME_LIST' =>
        '<li>A <em>Color Scheme</em> sets every color at once. Each scheme meets WCAG AAA contrast. Your current colors are saved first, so you can restore them under <em>Saved Colors</em>.</li>',
    'TEXT_SCHEME_LABEL' => 'Color Scheme:',
    'BUTTON_LOAD_SCHEME' => 'Load Scheme',
    'TEXT_SCHEME_BLUE' => 'Blue (Default)',
    'TEXT_SCHEME_RED' => 'Red',
    'TEXT_SCHEME_ORANGE' => 'Orange',
    'TEXT_SCHEME_YELLOW' => 'Yellow',
    'TEXT_SCHEME_GREEN' => 'Green',
    'TEXT_SCHEME_PURPLE' => 'Purple',
    'TEXT_SCHEME_BROWN' => 'Brown',
    'TEXT_SCHEME_WHITE' => 'White',
    'TEXT_SCHEME_BLACK' => 'Black',
    'TEXT_SCHEME_MATCHES' => 'Your colors are the %s scheme.',
    'TEXT_SCHEME_MATCHES_NONE' => 'Your colors are your own; they match no scheme.',
    'TEXT_SCHEME_NOTE' => 'Loading a scheme replaces all of your colors. They are saved first.',
    'TEXT_SCHEME_CONFIRM' => 'Load the %s color scheme? It replaces all of your colors. Your current colors are saved first, so you can restore them.',
    'SCHEME_LOADED' => 'The %1$s color scheme is loaded (%2$u colors). Your previous colors were saved as %3$s; restore them under Saved Colors.',
    'ERROR_SCHEME_UNKNOWN' => 'That color scheme was not found. Nothing was changed.',
    'ERROR_BACKUP_FAILED' => 'Your current colors could not be saved in %s, so nothing was changed. Make sure that folder is writable.',

    'HEADING_SAVED_COLORS' => 'Saved Colors (%u)',
    'TEXT_SAVED_COLORS_NONE' => 'No colors have been saved yet. Your colors are saved each time you load a scheme or restore saved colors.',
    'TEXT_SAVED_COLORS_INTRO' => 'Your colors are saved each time you load a scheme or restore saved colors, newest first. Restoring saved colors saves the colors it replaces, too.',
    'TABLE_HEADING_SAVED' => 'Saved',
    'TABLE_HEADING_SAVED_BEFORE' => 'Saved Before',
    'TABLE_HEADING_ACTIONS' => 'Actions',
    'TEXT_SAVED_BEFORE_SCHEME' => 'Loading the %s scheme',
    'TEXT_SAVED_BEFORE_RESTORE' => 'Restoring saved colors',
    'TEXT_SAVED_BEFORE_EDITOR' => 'Saving in the Color Editor',
    'BUTTON_RESTORE' => 'Restore',
    'BUTTON_DOWNLOAD' => 'Download',
    'BUTTON_DELETE' => 'Delete',
    'TEXT_RESTORE_CONFIRM' => 'Restore these saved colors? Your current colors are saved first.',
    'TEXT_DELETE_CONFIRM' => 'Delete these saved colors? This cannot be undone.',
    'BACKUP_RESTORED' => 'Restored the colors saved as %1$s (%2$u colors). The colors they replaced were saved as %3$s.',
    'BACKUP_DELETED' => 'Deleted the saved colors %s.',
    'ERROR_BACKUP_NOT_FOUND' => 'Those saved colors were not found. Nothing was changed.',

    'MISSING_CONFIGURATION' => 'Bootstrap 5 Colors configuration not found.',
    'ERROR_NO_BOOTSTRAP_TEMPLATES' => 'No bootstrap templates were found. The <em>Bootstrap 5 Colors</em> tool cannot be used.',
    'NO_CSV_FILE' => 'CSV File not specified or empty.',
    'CSV_FILE_MALFORMED' => 'CSV file malformed.',
];
