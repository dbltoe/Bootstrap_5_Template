<?php
/**
 * New Modal for popup_image_additional carousel
 * 
 * BOOTSTRAP v3.8.0
 *
 * @package templateSystem
 * @copyright Copyright 2003-2016 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 */
if (!defined('IMAGE_ADDITIONAL_DISPLAY_LINK_EVEN_WHEN_NO_LARGE')) {
    define('IMAGE_ADDITIONAL_DISPLAY_LINK_EVEN_WHEN_NO_LARGE', 'Yes');
}
?>
<!-- Modal -->
<!-- BOOTSTRAP -->
<div class="modal fade bootstrap-slide-modal-lg" tabindex="-1" role="dialog" aria-labelledby="bootStrapImagesModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="bootStrapImagesModalLabel"><?= $products_name ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= TEXT_MODAL_CLOSE ?>"></button>
            </div>
            <div class="modal-body">
                <div class="container">
                    <!-- main slider carousel -->
                    <div class="row">
                        <div class="col-lg-8 offset-lg-2" id="slider">
                            <div id="productImagesCarousel" class="carousel slide">
                                <!-- main slider carousel items -->
                                <div class="carousel-inner text-center">
<?php
require DIR_WS_MODULES . zen_get_module_directory('main_product_image.php');
?>
                                    <div class="active item carousel-item" data-slide-number="0"><?= zen_image($products_image_large, $products_name) ?></div>
<?php
require DIR_WS_MODULES . zen_get_module_directory('bootstrap_slide_additional_images.php');

if ($flag_show_product_info_additional_images !== '0' && $num_images > 0) {
    if (is_array($list_box_contents)) {
        for ($row = 0, $rn = count($list_box_contents); $row < $rn; $row++) {
            $params = '';

            for ($col = 0, $cn = count($list_box_contents[$row]); $col < $cn; $col++) {
                $r_params = '';
                if (isset($list_box_contents[$row][$col]['params'])) {
                    $r_params .= ' ' . (string)$list_box_contents[$row][$col]['params'];
                }
                if (isset($list_box_contents[$row][$col]['text'])) {
                    echo '<div' . $r_params . '>' . $list_box_contents[$row][$col]['text'] . '</div>';
                }
            }
        }
    }
}
?>
                                    <div id="carousel-btn-toolbar" class="btn-toolbar justify-content-between p-3" role="toolbar">
                                        <button type="button" class="carousel-control-prev left pt-3" data-bs-slide="prev" data-bs-target="#productImagesCarousel">
                                            <span><i class="fas fa-chevron-left" aria-hidden="true"></i></span>
                                            <span class="visually-hidden"><?= BUTTON_PREVIOUS_ALT ?></span>
                                        </button>
                                        <button type="button" class="carousel-control-next right pt-3" data-bs-slide="next" data-bs-target="#productImagesCarousel">
                                            <span><i class="fas fa-chevron-right" aria-hidden="true"></i></span>
                                            <span class="visually-hidden"><?= BUTTON_NEXT_ALT ?></span>
                                        </button>
                                    </div>
                                </div>
                                <!-- main slider carousel nav controls -->

                                <ul class="carousel-indicators list-inline mx-auto justify-content-center py-3">
                                    <li class="list-inline-item">
                                        <button type="button" id="carousel-selector-0" class="active" aria-current="true" data-bs-slide-to="0" data-bs-target="#productImagesCarousel" aria-label="<?= sprintf(BS5T_CAROUSEL_PHOTO_N_OF_M, 1, ($flag_show_product_info_additional_images !== '0') ? (int)$num_images + 1 : 1) ?>">
<?php
require DIR_WS_MODULES . zen_get_module_directory('main_product_image.php');
?>
                                            <?= zen_image($products_image_large, $products_name, $tplSetting->SMALL_IMAGE_WIDTH, $tplSetting->SMALL_IMAGE_HEIGHT) ?>
                                        </button>
                                    </li>
<?php
require DIR_WS_MODULES . zen_get_module_directory('bootstrap_additional_images.php');

if ($flag_show_product_info_additional_images !== '0' && $num_images > 0) {
    if (is_array($list_box_contents) > 0 ) {
        for ($row = 0, $rn = count($list_box_contents); $row < $rn; $row++) {
            $params = '';

            for ($col = 0, $cn = count($list_box_contents[$row]); $col < $cn; $col++) {
                $r_params = '';
                if (isset($list_box_contents[$row][$col]['params'])) {
                    $r_params .= ' ' . (string)$list_box_contents[$row][$col]['params'];
                }
                if (isset($list_box_contents[$row][$col]['text'])) {
                    echo '<li' . $r_params . '>' . $list_box_contents[$row][$col]['text'] .  '</li>';
                }
            }
        }
    }
}
?>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <!--/main slider carousel-->
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><?= TEXT_MODAL_CLOSE ?></button></div>
        </div>
    </div>
</div>
