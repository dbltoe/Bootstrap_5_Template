<?php
/**
 * Side Box Template
 *
 * BOOTSTRAP v3.7.3
 *
 * @package templateSystem
 * @copyright Copyright 2003-2005 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: tpl_manufacturer_info.php 3429 2006-04-13 06:11:47Z ajeh $
 *
 * Bootstrap 5 Plugin Template: the title is a real <h2> (same look) and each link is its own
 * list-group row, a full-width 44px target; the homepage link says it opens a new window.
 */
$mi_id = $manufacturer_info_sidebox->fields['manufacturers_id'];
$mi_name = $manufacturer_info_sidebox->fields['manufacturers_name'];
?>
<div id="manufacturerInfo-centerBoxContents" class="card mb-3 text-center">
    <h2 id="manufacturerInfo-centerBoxHeading" class="centerBoxHeading card-header h4">
        <?= BOX_HEADING_MANUFACTURER_INFO ?>
    </h2>
    <div id="manufacturerInfo-card-body" class="card-body p-3 text-center">
        <div class="text-center mb-3">
            <?= zen_image(DIR_WS_IMAGES . $manufacturer_info_sidebox->fields['manufacturers_image'], $mi_name) ?>
        </div>
        <div class="list-group">
<?php
if (!empty($manufacturer_info_sidebox->fields['manufacturers_url'])) {
?>
            <a class="list-group-item list-group-item-action justify-content-center" href="<?= zen_href_link(FILENAME_REDIRECT, 'action=manufacturer&manufacturers_id=' . $mi_id) ?>" target="_blank" rel="noopener noreferrer">
                <?= sprintf(BOX_MANUFACTURER_INFO_HOMEPAGE, $mi_name) ?><span class="visually-hidden"><?= BS5T_TEXT_OPENS_NEW_WINDOW ?></span>
            </a>
<?php
}
?>
            <a class="list-group-item list-group-item-action justify-content-center" href="<?= zen_href_link(FILENAME_DEFAULT, 'manufacturers_id=' . $mi_id) ?>">
                <?= BOX_MANUFACTURER_INFO_OTHER_PRODUCTS ?>
            </a>
        </div>
    </div>
</div>
