<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// Part of the One-Page Checkout plugin, provided under GPL 2.0 license by lat9 (cindy@vinosdefrutastropicales.com).
// Copyright (C) 2013-2017, Vinos de Frutas Tropicales.  All rights reserved.
//
// Last updated: OPC v2.4.2/Bootstrap v3.4.0
//
if (TEXT_CHECKOUT_ONE_INSTRUCTIONS !== '') {
?>
<div id="instructions" class="card mb-3">
<?php
    if (TEXT_CHECKOUT_ONE_INSTRUCTION_LABEL !== '') {
?>
    <h2 class="card-header h4"><?php echo TEXT_CHECKOUT_ONE_INSTRUCTION_LABEL; ?></h2>
<?php
    }
?>
    <div class="card-body">
        <p><?php echo TEXT_CHECKOUT_ONE_INSTRUCTIONS; ?></p>
    </div>
</div>
<?php
}
