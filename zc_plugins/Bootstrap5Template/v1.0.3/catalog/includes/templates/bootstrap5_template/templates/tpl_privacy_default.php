<?php
/**
 * Page Template
 * 
 * BOOTSTRAP v3.8.0
 *
 * @package templateSystem
 * @copyright Copyright 2003-2005 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: tpl_privacy_default.php 3464 2006-04-19 00:07:26Z ajeh $
 */
?>
<div id="privacyDefault" class="centerColumn">
    <h1 id="privacyDefault-pageHeading" class="pageHeading"><?= HEADING_TITLE ?></h1>
<?php
if (in_array($tplSetting->DEFINE_PRIVACY_STATUS, ['1', '2'], true)) {
?>
    <div id="privacyDefault-defineContent" class="defineContent">
<?php
/**
 * require the html_define for the privacy page
 */
    require $define_page;
?>
    </div>
<?php
}
?>
    <div id="privacyDefault-btn-toolbar" class="btn-toolbar my-3" role="toolbar">
        <?= bs5t_back_link() ?>
    </div>
</div>
