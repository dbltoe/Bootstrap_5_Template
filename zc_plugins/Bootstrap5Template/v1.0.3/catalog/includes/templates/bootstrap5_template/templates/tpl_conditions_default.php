<?php
/**
 * Page Template
 * 
 * BOOTSTRAP v3.8.0
 *
 * Loaded automatically by index.php?main_page=conditions.<br />
 * Displays conditions page.
 *
 * @package templateSystem
 * @copyright Copyright 2003-2005 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: tpl_conditions_default.php 3464 2006-04-19 00:07:26Z ajeh $
 */
?>
<div id="conditionsDefault" class="centerColumn">
    <h1 id="conditionsDefault-pageHeading" class="pageHeading"><?= HEADING_TITLE ?></h1>
<?php
if (in_array($tplSetting->DEFINE_CONDITIONS_STATUS, ['1', '2'], true)) {
?>
    <div id="conditionsDefault-defineContent" class="defineContent">
<?php
    /**
     * require the html_define for the conditions page
     */
    require $define_page;
?>
    </div>
<?php
}
?>
    <div id="conditionsDefault-btn-toolbar" class="btn-toolbar my-3" role="toolbar">
        <?= bs5t_back_link() ?>
    </div>
</div>
