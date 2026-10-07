<?php
/**
 *  bs5t_colors.php
 *
 * @copyright Copyright 2003-2018 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU Public License V2.0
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

    'MISSING_CONFIGURATION' => 'Bootstrap 5 Colors configuration not found.',
    'ERROR_NO_BOOTSTRAP_TEMPLATES' => 'No bootstrap templates were found. The <em>Bootstrap 5 Colors</em> tool cannot be used.',
    'NO_CSV_FILE' => 'CSV File not specified or empty.',
    'CSV_FILE_MALFORMED' => 'CSV file malformed.',
];
