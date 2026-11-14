<?php
/**
 * BOOTSTRAP v3.7.1
 *
 * Displays the FAQ pages for the Gift-Certificate/Voucher system.<br />
 *
 * @copyright Copyright 2003-2020 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: mc12345678 2019 Nov 14 Modified in v1.5.7 $
 */
?>
<div id="gvFaqDefault" class="centerColumn">
<?php
// only show when there is a GV balance.  That box comes first, so the page's <h1> is then
// given to screen readers ahead of it and the FAQ card's header becomes an <h2>.
$bs5t_faq_tag = 'h1';
$bs5t_faq_sub_tag = 'h2';
if (!empty($customer_has_gv_balance)) {
    $bs5t_faq_tag = 'h2';
    $bs5t_faq_sub_tag = 'h3';
?>
    <h1 class="visually-hidden"><?= HEADING_TITLE ?></h1>
<?php
    require $template->get_template_dir('tpl_modules_send_or_spend.php', DIR_WS_TEMPLATE, $current_page_base, 'templates') . '/tpl_modules_send_or_spend.php';
}
?>
    <div id="giftCertificateFaq-card" class="card mb-3">
        <<?= $bs5t_faq_tag ?> id="giftCertificateFaq-card-header" class="card-header h4"><?= HEADING_TITLE ?></<?= $bs5t_faq_tag ?>>
        <div id="giftCertificateFaq-card-body" class="card-body p-3"> 
            <div id="giftCertificateFaq-content" class="content"><?= TEXT_INFORMATION ?></div>
            <<?= $bs5t_faq_sub_tag ?> id="giftCertificateFaq-subHeading" class="pageSubHeading h2"><?= $subHeadingTitle ?></<?= $bs5t_faq_sub_tag ?>>
            <div id="giftCertificateFaq-content-two" class="content"><?= $subHeadingText ?></div>
            <div id="giftCertificateFaq-btn-toolbar" class="btn-toolbar my-3" role="toolbar">
                <?= bs5t_back_link() ?>
            </div>
        </div>
    </div>

    <div id="giftCertificateRedemption-card" class="card">
        <h2 id="giftCertificateRedemption-card-header" class="card-header h4"><?= TEXT_GV_REDEEM_INFO ?></h2>
        <div id="giftCertificateRedemption-card-body" class="card-body">
            <form action="<?= zen_href_link(FILENAME_GV_REDEEM, '', 'NONSSL', false) ?>" method="get">
                <?= zen_draw_hidden_field('main_page', FILENAME_GV_REDEEM) . zen_draw_hidden_field('goback', 'true') . zen_hide_session_id() ?>

                <label class="inputLabel" for="lookup-gv-redeem"><?= TEXT_GV_REDEEM_ID ?></label>
                <?= zen_draw_input_field('gv_no', '', 'size="18" id="lookup-gv-redeem"') ?>

                <div id="giftCertificateRedemption-btn-toolbar" class="btn-toolbar justify-content-end my-3" role="toolbar">
                    <?= zen_image_submit(BUTTON_IMAGE_REDEEM, BUTTON_REDEEM_ALT) ?>
                </div>
            </form>
        </div>
    </div>
</div>
