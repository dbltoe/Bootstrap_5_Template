<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// Part of the One-Page Checkout plugin, provided under GPL 2.0 license by lat9 (cindy@vinosdefrutastropicales.com).
// Copyright (C) 2013-2022, Vinos de Frutas Tropicales.  All rights reserved.
//
// Last updated: OPC v2.4.2/Bootstrap v3.4.0
//
?>
<div id="checkoutComments" class="card mb-3">
    <h2 class="card-header h4"><?php echo TABLE_HEADING_COMMENTS; ?></h2>
    <div class="card-body">
        <?php echo zen_draw_textarea_field('comments', '45', '3'); ?>
    </div>
</div>
