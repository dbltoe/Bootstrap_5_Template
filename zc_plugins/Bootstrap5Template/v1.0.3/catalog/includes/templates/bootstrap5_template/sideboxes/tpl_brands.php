<?php
/**
 * BOOTSTRAP v3.4.0 (added)
 *
 * @copyright Copyright 2003-2022 Zen Cart Development Team
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: DrByte 2020 Aug 11 New in v1.5.8-alpha $
 */
$content = '<div class="list-group list-group-flush sideBoxContent" id="' . str_replace('_', '-', $box_id . 'Content') . '">';
foreach ($brands_array as $brand) {
    $content .= '<a class="list-group-item list-group-item-action" href="' . zen_href_link(FILENAME_DEFAULT, 'manufacturers_id=' . $brand['id']) . '">';
    $content .= $brand['text'];
    $content .= '</a>' . PHP_EOL;
}
$content .= '</div>';
