<?php
/**
 * Override Modal for info_shopping_cart
 * 
 * BOOTSTRAP v3.4.0
 *
 * @package templateSystem
 * @copyright Copyright 2003-2016 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */
bs5t_load_language_for_modal('info_shopping_cart');
?>
<!-- Modal -->
<div class="modal fade" id="cartHelpModal" tabindex="-1" role="dialog" aria-labelledby="cartHelpModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="cartHelpModalLabel"><?php echo HEADING_TITLE_CART_MODAL; ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo TEXT_MODAL_CLOSE; ?>"></button>
            </div>
            <div class="modal-body">
                <h3 class="h2"><?php echo SUB_HEADING_TITLE_1; ?></h3>
                <p><?php echo SUB_HEADING_TEXT_1; ?></p>
                <h3 class="h2"><?php echo SUB_HEADING_TITLE_2; ?></h3>
                <p><?php echo SUB_HEADING_TEXT_2; ?></p>
                <h3 class="h2"><?php echo SUB_HEADING_TITLE_3; ?></h3>
                <p><?php echo SUB_HEADING_TEXT_3; ?></p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo TEXT_MODAL_CLOSE; ?></button>
            </div>
        </div>
    </div>
</div>
