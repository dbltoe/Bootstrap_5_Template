<?php
/**
 * Common Template - tpl_columnar_display.php
 *
 * BOOTSTRAP v3.6.4
 *
 * This file is used for generating columnar output where needed, based on the supplied array of table-cell contents.
 *
 * @copyright Copyright 2003-2020 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU Public License V2.0
 * @version $Id: DrByte 2020 Dec 27  For v1.5.7 $
 */
$title = $title ?? '';
$zco_notifier->notify('NOTIFY_TPL_COLUMNAR_DISPLAY_START', $current_page_base, $list_box_contents, $title);

$card_main_id = $card_main_id ?? '';
if ($card_main_id !== '') {
    $card_main_id = ' id="' . trim($card_main_id) . '"';
}
$card_main_class = $card_main_class ?? '';
if ($card_main_class !== '') {
    $card_main_class = ' ' . trim($card_main_class);
}
$card_body_id = $card_body_id ?? '';
if ($card_body_id !== '') {
    $card_body_id = ' id="' . $card_body_id . '"';
}
?>
<div class="card mb-3<?= $card_main_class ?>"<?= $card_main_id ?>>
<?php
echo $title;
?>
    <div class="card-body text-center"<?= $card_body_id ?>>
<?php
// -----
// When no row carries its own 'params' (the centerboxes: New, Featured, Specials, Also
// Purchased, Featured Categories), all of the module's cells flow through ONE Bootstrap 5
// grid row: one per line on phones, two from 576px, and the module's own columns-per-row
// (the longest row it built, at most 6) from 992px. Flowing them together means only the
// last card can be left alone on a line; one grid row per module row would orphan a card
// on every row at tablet widths. This replaces Bootstrap 4's .card-deck, which squeezed
// each row into one line from 576px. Modules that style their own rows (product_listing,
// category_row in fluid mode) keep the row-by-row rendering below.
//
// Rendered from a copy, so observers of the END notifier still see the module's own rows.
$display_rows = is_array($list_box_contents) ? $list_box_contents : [];
$default_grid = $display_rows !== [];
$grid_columns = 1;
if ($default_grid) {
    foreach ($display_rows as $cols) {
        if (isset($cols['params'])) {
            $default_grid = false;
            break;
        }
        $grid_columns = max($grid_columns, count($cols));
    }
    $grid_columns = min(6, $grid_columns);
}
if ($default_grid) {
    $display_rows = [array_merge(...array_values($display_rows))];
    $display_rows[0]['params'] = 'class="row row-cols-1' . ($grid_columns > 1 ? ' row-cols-sm-2' : '') . ' row-cols-lg-' . $grid_columns . ' g-3 mb-3 text-center"';
}

if ($display_rows !== []) {
    foreach ($display_rows as $row => $cols) {
        $r_params = $display_rows[$row]['params'] ?? 'class="row g-3 mb-3 text-center"';
?>
        <div <?= $r_params ?>>
<?php
        foreach ($cols as $col_key => $col) {
            if ($col_key === 'params') {
                continue; // the row's own display-instructions ($r_params above), not a cell
            }
            if ($default_grid && empty($col['wrap_with_classes'])) {
                $col['wrap_with_classes'] = 'col';
            }

            if (!empty($col['wrap_with_classes'])) {
?>
            <div class="<?= $col['wrap_with_classes'] ?>">
<?php
            }

            $c_params = '';
            if (isset($col['params'])) {
                $c_params .= ' ' . (string)$col['params'];
            }
            if (isset($col['text'])) {
?>
                <div<?= $c_params ?>><?= $col['text'] ?></div>
<?php
            }

            if (!empty($col['wrap_with_classes'])) {
?>
            </div>
<?php
            }
        }
?>
        </div>
<?php
    }
}
?>
    </div>
</div>
<?php
$zco_notifier->notify('NOTIFY_TPL_COLUMNAR_DISPLAY_END', $current_page_base, $list_box_contents, $title);
