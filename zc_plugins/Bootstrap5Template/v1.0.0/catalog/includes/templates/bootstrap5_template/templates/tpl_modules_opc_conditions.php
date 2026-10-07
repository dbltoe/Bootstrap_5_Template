<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// Part of the One-Page Checkout plugin, provided under GPL 2.0 license by lat9 (cindy@vinosdefrutastropicales.com).
// Copyright (C) 2013-2026, Vinos de Frutas Tropicales.  All rights reserved.
//
// Last updated: OPC v2.4.4/Bootstrap v3.8.0
//
// -----
// Don't display the conditions' block unless there is a shipping method available
// and the payment-related address is validated.
//
if ($shipping_module_available === true && $display_payment_block === true) {
    if ($_SESSION['opc']->isGuestCheckout() && zen_config('DISPLAY_PRIVACY_CONDITIONS') === 'true') {
?>
<div id="privacy-div" class="card mb-3">
    <h2 class="card-header h4"><?= TABLE_HEADING_PRIVACY_CONDITIONS ?></h2>
    <div class="card-body">
        <div class="information mb-2"><?= TEXT_PRIVACY_CONDITIONS_DESCRIPTION ?></div>
        <div class="form-check">
            <?= zen_draw_checkbox_field('privacy_conditions', '1', false, 'id="privacy" required') ?>
            <label class="form-check-label checkboxLabel" for="privacy"><?= TEXT_PRIVACY_CONDITIONS_CONFIRM ?></label>
        </div>
    </div>
</div>
<?php
    }

    if (zen_config('DISPLAY_CONDITIONS_ON_CHECKOUT') === 'true') {
?>
<div id="conditions-div" class="card mb-3">
    <h2 class="card-header h4"><?= TABLE_HEADING_CONDITIONS ?></h2>
    <div class="card-body">
        <div class="mb-2"><?= TEXT_CONDITIONS_DESCRIPTION ?></div>
        <div class="form-check">
            <?= zen_draw_checkbox_field('conditions', '1', false, 'id="conditions" required') ?>
            <label class="form-check-label checkboxLabel" for="conditions"><?= TEXT_CONDITIONS_CONFIRM ?></label>
        </div>
    </div>
</div>
<?php
    }
}
