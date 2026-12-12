<?php
// @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
/**
 * ZCA Banners Carousel
 * Plugin Template
 * 
 * BOOTSTRAP v3.7.6
 *
 */
// -----
// Filter the banners query if desired
//
$my_banner_filter = '';

// -----
// The $find_banners value is presumed to be set by the invoking script and is the
// output of that script's call to zen_build_banners_group.
//
$sql =
    "SELECT banners_id
       FROM " . TABLE_BANNERS . "
      WHERE status = 1 " .
           $find_banners .
           $my_banner_filter . "
      ORDER BY banners_sort_order";
$banners = $db->Execute($sql);

// if no active banner in the specified banner group then the box will not show
if ($banners->EOF) {
    return;
}

$carousel_group_id = 'carouselGroup' . (int)$banner_group;
?>
<div id="<?= $carousel_group_id ?>" class="carousel banner-carousel slide" data-bs-ride="carousel">
    <div class="carousel-indicators">
<?php
$num_banners = $banners->RecordCount();
$slide_to_class = ' class="active" aria-current="true"';
for ($slide_to = 0; $slide_to < $num_banners; $slide_to++) {
?>
        <button type="button" data-bs-target="#<?= $carousel_group_id ?>" data-bs-slide-to="<?= $slide_to ?>" aria-label="<?= sprintf(BS5T_CAROUSEL_SLIDE_N_OF_M, $slide_to + 1, $num_banners) ?>"<?= $slide_to_class ?>></button>
<?php
    $slide_to_class = '';
}
?>
    </div>
    <div class="carousel-inner rounded">
<?php
// -----
// The first banner in the group is active; all others won't have this class as
// the variable's reset to an empty string at the end of the foreach loop below.
//
$addBannerClass = ' active';
foreach ($banners as $row) {
?>
        <div class="carousel-item<?= $addBannerClass ?>">
            <?= zen_display_banner('static', $row['banners_id']) ?>
        </div>
  
<?php
    $addBannerClass = '';
}
?>
    </div>
    <button type="button" class="carousel-control-prev" data-bs-slide="prev" data-bs-target="#<?= $carousel_group_id ?>">
        <span><i class="fas fa-lg fa-chevron-left" aria-hidden="true"></i></span>
        <span class="visually-hidden"><?= BUTTON_PREVIOUS_ALT ?></span>
    </button>
    <button type="button" class="carousel-control-next" data-bs-slide="next" data-bs-target="#<?= $carousel_group_id ?>">
        <span><i class="fas fa-lg fa-chevron-right" aria-hidden="true"></i></span>
        <span class="visually-hidden"><?= BUTTON_NEXT_ALT ?></span>
    </button>
</div>
