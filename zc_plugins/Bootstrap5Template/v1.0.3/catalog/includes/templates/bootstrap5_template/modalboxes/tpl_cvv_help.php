<?php
/**
 * Override Modal for popup_cvv_help
 * 
 * BOOTSTRAP v3.4.0
 *
 * @package templateSystem
 * @copyright Copyright 2003-2016 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */
// -----
// Load the language file for the popup_cvv_help page.
//
bs5t_load_language_for_modal('popup_cvv_help'); 
?>
<!-- Modal -->
<div class="modal fade" id="cvvHelpModal" tabindex="-1" role="dialog" aria-labelledby="cvvHelpModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title h5" id="cvvHelpModalLabel"><?php echo HEADING_CVV; ?></h2>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?php echo TEXT_MODAL_CLOSE; ?>"></button>
      </div>
      <div class="modal-body">
        <div><?php echo TEXT_CVV_HELP1; ?></div>
        <div><?php echo TEXT_CVV_HELP2; ?></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?php echo TEXT_MODAL_CLOSE; ?></button>
      </div>
    </div>
  </div>
</div>
