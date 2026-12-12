<?php
// @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
// -----
// Part of the Bootstrap 4 Template Home-Page Carousel by lat9.
// Copyright (C) 2021-2026, Vinos de Frutas Tropicales.
//
// BOOTSTRAP v3.8.0
//
// -----
// Zen Cart's 'base' banner management requires that a 'banners_history' record be present for a 'banner' if that banner is
// to be expired.  Add a dummy record for any slider banners that don't already have such a record.
//
$bs4_slider_banner_group = trim((string)$tplSetting->BS5T_SLIDER_BANNER_GROUP);
if ($bs4_slider_banner_group === '') {
    return;
}
// The group name is an admin setting; escaped (as core's banner functions do) so a quote in it
// can't break the queries below.
$bs4_slider_banner_group = zen_db_input($bs4_slider_banner_group);

$slider_banner_check = $db->Execute(
    "SELECT b.banners_id
       FROM " . TABLE_BANNERS . " b
      WHERE b.banners_group = '" . $bs4_slider_banner_group . "'
        AND b.banners_id NOT IN (SELECT bh.banners_id FROM " . TABLE_BANNERS_HISTORY . " bh)"
);
foreach ($slider_banner_check as $banner_history) {
    $banner_history['banners_history_date'] = 'now()';
    zen_db_perform(TABLE_BANNERS_HISTORY, $banner_history);
}

// -----
// Load any applicable home-page banners
//
$bs4_hp_banners = $db->Execute(
    "SELECT banners_id, banners_title, banners_image, banners_url, banners_open_new_windows
       FROM " . TABLE_BANNERS . "
      WHERE status = 1
        AND banners_group = '" . $bs4_slider_banner_group . "'
      ORDER BY banners_sort_order, banners_id"
);
if ($bs4_hp_banners->EOF) {
    return;
}
?>
<div id="carouselHomeSlider" class="carousel banner-carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
    <div class="carousel-indicators">
<?php
for ($i = 0, $n = count($bs4_hp_banners), $hp_class = ' class="active" aria-current="true"'; $i < $n; $i++) {
?>
        <button type="button" data-bs-target="#carouselHomeSlider" data-bs-slide-to="<?= $i ?>" aria-label="<?= sprintf(BS5T_CAROUSEL_SLIDE_N_OF_M, $i + 1, $n) ?>"<?= $hp_class ?>></button>
<?php
    $hp_class = '';
}
?>
    </div>
    <div class="carousel-inner">
<?php
$hp_class = 'active';
foreach ($bs4_hp_banners as $row) {
    if (empty($row['banners_url'])) {
        $banner_href = 'javascript:void(0);';
        $anchor_target = '';
    } else {
        $banner_href = $row['banners_url'];
        $anchor_target = ($row['banners_open_new_windows'] === '1') ? ' target="_blank"' : '';
    }
?>
        <div class="carousel-item <?= $hp_class ?>">
            <a href="<?= $banner_href ?>" <?= $anchor_target ?>>
                <?= zen_image(DIR_WS_IMAGES . $row['banners_image'], $row['banners_title'], $tplSetting->BS5T_SLIDER_WIDTH, $tplSetting->BS5T_SLIDER_HEIGHT, ' class="mx-auto d-block"') ?>
            </a>
        </div>
<?php
    $hp_class = '';
}
?>
    </div>
<?php
// -----
// Add previous/next links only if there's more than one banner to display.
//
if ($n > 1) {
?>
    <button type="button" class="carousel-control-prev" data-bs-target="#carouselHomeSlider" data-bs-slide="prev">
        <span><i class="fas fa-lg fa-chevron-left" aria-hidden="true"></i></span>
        <span class="visually-hidden"><?= BUTTON_PREVIOUS_ALT ?></span>
    </button>
    <button type="button" class="carousel-control-next" data-bs-target="#carouselHomeSlider" data-bs-slide="next">
        <span><i class="fas fa-lg fa-chevron-right" aria-hidden="true"></i></span>
        <span class="visually-hidden"><?= BUTTON_NEXT_ALT ?></span>
    </button>
<?php
}
?>
</div>
<div class="mb-2"></div>
