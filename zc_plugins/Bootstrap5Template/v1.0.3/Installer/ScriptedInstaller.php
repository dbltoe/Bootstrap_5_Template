<?php
// @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
use Zencart\PluginSupport\ScriptedInstaller as ScriptedInstallBase;
use Zencart\PluginSupport\ScriptedInstallHelpers;
use Zencart\Traits\InteractsWithPlugins;

class ScriptedInstaller extends ScriptedInstallBase
{
    use Zencart\PluginSupport\ScriptedInstallHelpers;
    use Zencart\Traits\InteractsWithPlugins;

    // -----
    // Unlike the package it was forked from, this installer never removes or writes files
    // outside zc_plugins/, and never edits core settings' descriptions: it may sit installed
    // beside other templates (lat9's Bootstrap4 included) without touching them.
    //
    protected function executeInstall()
    {
        // -----
        // Determine (or create) the configuration-group for the
        // template's settings. Passing `null` as the final parameter
        // causes the method to assign the sort-order based on the $cgi
        // value, if created.
        //
        $this->renameLegacyGroups();
        $cgi = $this->getOrCreateConfigGroupId('Bootstrap 5 Plugin Template Settings', 'Bootstrap 5 Plugin Template Settings', null);
        $this->installTemplateSettings($cgi);

        // -----
        // Install (or update) the template's color-related settings.
        //
        $this->installColorSettings();

        return parent::executeInstall();
    }

    // -----
    // The settings INSERT is INSERT IGNORE, so running it again adds only the settings a newer
    // release introduced (v1.0.1: BS5T_REVIEWS_SIDEBOX_HIDE_EMPTY; v1.0.3: BS5T_LIBRARY_SOURCE) and leaves every value the
    // store has changed alone. The read-only version setting is the one row that's rewritten.
    //
    protected function executeUpgrade($oldVersion)
    {
        $this->renameLegacyGroups();
        $cgi = $this->getOrCreateConfigGroupId('Bootstrap 5 Plugin Template Settings', 'Bootstrap 5 Plugin Template Settings', null);
        $this->installTemplateSettings($cgi);
        $template_version = zen_db_input(ltrim($this->zcPluginVersionDir, 'v'));
        $this->executeInstallerSql(
            "UPDATE " . TABLE_CONFIGURATION . "
                SET configuration_value = '$template_version'
              WHERE configuration_key = 'BS5T_BOOTSTRAP_VERSION'
              LIMIT 1"
        );

        return parent::executeUpgrade($oldVersion);
    }

    // -----
    // Refuse to uninstall while any language's storefront uses this template, or a child
    // template built on it: removing it would leave template_select pointing at files that
    // no longer exist. Only real selections count: Zen Cart 3.0.0 also keeps a permanent
    // 'base' row (template_language -1) for every template it has seen, active or not.
    //
    protected function validateUninstall(): bool
    {
        $resolver = new \Zencart\ResourceLoaders\TemplateResolver();
        $in_use = $this->executeInstallerSelectQuery(
            "SELECT DISTINCT template_dir
               FROM " . TABLE_TEMPLATE_SELECT . "
              WHERE template_language != -1"
        ) ?: [];
        foreach ($in_use as $row) {
            if (in_array('bootstrap5_template', $resolver->getTemplateInheritanceChain($row['template_dir']), true)) {
                $message = 'The Bootstrap 5 Plugin Template is still the storefront template (' . $row['template_dir'] . '). '
                    . 'Choose another template under Tools &gt; Template Selection, then uninstall.';
                $this->errorContainer->addError(0, $message, false, $message);
                return false;
            }
        }
        return true;
    }

    // -----
    // Remove everything the install added: the settings group with its keys, every BS5T_
    // key (the colors tool files some under other groups) and both admin menu entries.
    //
    // -----
    // The template was called "Bootstrap 5 Template" until 2026-10-08. Groups are looked up by
    // title, so a store installed under the old name has its groups renamed here instead of
    // getting a second, empty pair (and the colors tool losing its rows).
    //
    protected function renameLegacyGroups(): void
    {
        foreach (['Settings', 'Colors'] as $suffix) {
            $this->executeInstallerSql(
                "UPDATE " . TABLE_CONFIGURATION_GROUP . "
                    SET configuration_group_title = 'Bootstrap 5 Plugin Template $suffix',
                        configuration_group_description = 'Bootstrap 5 Plugin Template $suffix'
                  WHERE configuration_group_title = 'Bootstrap 5 Template $suffix'"
            );
        }
    }

    protected function executeUninstall()
    {
        $this->deleteConfigurationGroup('Bootstrap 5 Plugin Template Settings', true);
        $this->deleteConfigurationGroup('Bootstrap 5 Plugin Template Colors', true);
        $this->executeInstallerSql("DELETE FROM " . TABLE_CONFIGURATION . " WHERE configuration_key LIKE 'BS5T\\_%'");
        zen_deregister_admin_pages(['configBs5Template', 'toolsBs5tColors']);

        return parent::executeUninstall();
    }

    protected function installTemplateSettings(int $cgi): void
    {
        $this->detectZcPluginDetails(__DIR__);
        $template_version = zen_db_input(ltrim($this->zcPluginVersionDir, 'v'));

        $sql =
            "INSERT IGNORE INTO " . TABLE_CONFIGURATION . "
                (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, date_added, sort_order, use_function, set_function)
             VALUES
                ('Bootstrap 5 Plugin Template Version', 'BS5T_BOOTSTRAP_VERSION', '$template_version', 'Displays the template\'s current version.', $cgi, now(), 0, NULL, 'zen_cfg_read_only('),

                ('Load Bootstrap, jQuery and Font Awesome From', 'BS5T_LIBRARY_SOURCE', 'CDN', 'Where shoppers get Bootstrap 5.3.8, jQuery 3.7.1 and Font Awesome 7.3.1.<br><b>CDN</b> (the default): from jsDelivr, code.jquery.com and cdnjs.<br><b>This Store</b>: the same files, shipped with this template, from your own server. The page then needs no connection to those three sites before it can draw, which helps most on phones with slow connections (Lighthouse calls it <em>render-blocking requests</em>). The files are identical either way; their integrity hashes are checked in both cases.', $cgi, now(), 10, NULL, 'zen_cfg_select_option([\'CDN\', \'This Store\'],'),

                ('Header Container Type', 'BS5T_HEADER_CONTAINER', 'container-fluid', 'Choose the type of <samp>container</samp> used to display the site\'s header. Bootstrap\'s <a href=\"https://getbootstrap.com/docs/5.3/layout/containers/\" target=\"_blank\" rel=\"noreferrer noopener\">containers documentation</a> explains the difference between the two types.', $cgi, now(), 100, NULL, 'zen_cfg_select_option([\'container-fluid\', \'container\',],'),

                ('Main Content Container Type', 'BS5T_MAIN_CONTAINER', 'container-fluid', 'Choose the type of <samp>container</samp> used to display the site\'s main content, i.e. the sideboxes and main-page.', $cgi, now(), 102, NULL, 'zen_cfg_select_option([\'container-fluid\', \'container\',],'),

                ('Footer Container Type', 'BS5T_FOOTER_CONTAINER', 'container-fluid', 'Choose the type of <samp>container</samp> used to display the site\'s footer.', $cgi, now(), 104, NULL, 'zen_cfg_select_option([\'container-fluid\', \'container\',],'),

                ('Responsive Left Column Width', 'BS5T_COLUMN_LEFT_LAYOUT', '3', 'Set Width of Left Column<br>Default is <b>3</b>, Total columns <b>12</b>.<br>Responsive Left, Center & Right Column Width must sum to 12', $cgi, now(), 200, NULL, 'zen_cfg_select_option([\'0\', \'1\', \'2\', \'3\', \'4\', \'5\', \'6\', \'7\', \'8\', \'9\', \'10\', \'11\', \'12\'],'),

                ('Responsive Center Column Width', 'BS5T_COLUMN_CENTER_LAYOUT', '6', 'Set Width of Center Column<br>Default is <b>6</b>, Total columns <b>12</b>.<br>Responsive Left, Center & Right Column Width must sum to 12', $cgi, now(), 201, NULL, 'zen_cfg_select_option([\'0\', \'1\', \'2\', \'3\', \'4\', \'5\', \'6\', \'7\', \'8\', \'9\', \'10\', \'11\', \'12\'],'),

                ('Responsive Right Column Width', 'BS5T_COLUMN_RIGHT_LAYOUT', '3', 'Set Width of Right Column<br>Default is <b>3</b>, Total columns <b>12</b>.<br>Responsive Left, Center & Right Column Width must sum to 12', $cgi, now(), 202, NULL, 'zen_cfg_select_option([\'0\', \'1\', \'2\', \'3\', \'4\', \'5\', \'6\', \'7\', \'8\', \'9\', \'10\', \'11\', \'12\'],'),

                ('Float the <em>Add Selected to Cart</em> Button?', 'BS5T_FLOAT_ADD_SELECTED', 'Always', 'Should the positioning of this button override the setting in <em>Product Listing :: Display Product Add to Cart Button</em>, so that the button is always visible?<br><br>Choose <em>Always</em> (the default), <em>Small Devices Only</em> to override only on small devices or <em>Never</em>.', $cgi, now(), 205, NULL, 'zen_cfg_select_option([\'Always\', \'Small Devices Only\', \'Never\'],'),

                ('<i>Bootstrap Banner Display</i> - Enable Header Position 1 Carousel Feature', 'BS5T_ACTIVATE_BANNER_ONE_CAROUSEL', 'false', 'Enable the Header Position 1 Banner Carousel.', $cgi, now(), 213, NULL, 'zen_cfg_select_option([\'true\', \'false\'],'),

                ('<i>Bootstrap Banner Display</i> - Enable Header Position 2 Carousel Feature', 'BS5T_ACTIVATE_BANNER_TWO_CAROUSEL', 'false', 'Enable the Header Position 2 Banner Carousel.', $cgi, now(), 214, NULL, 'zen_cfg_select_option([\'true\', \'false\'],'),

                ('<i>Bootstrap Banner Display</i> - Enable Header Position 3 Carousel Feature', 'BS5T_ACTIVATE_BANNER_THREE_CAROUSEL', 'false', 'Enable the Header Position 3 Banner Carousel.', $cgi, now(), 215, NULL, 'zen_cfg_select_option([\'true\', \'false\'],'),

                ('<i>Bootstrap Banner Display</i> - Enable Footer Position 1 Carousel Feature', 'BS5T_ACTIVATE_BANNER_FOUR_CAROUSEL', 'false', 'Enable the Footer Position 1 Banner Carousel.', $cgi, now(), 216, NULL, 'zen_cfg_select_option([\'true\', \'false\'],'),

                ('<i>Bootstrap Banner Display</i> - Enable Footer Position 2 Carousel Feature', 'BS5T_ACTIVATE_BANNER_FIVE_CAROUSEL', 'false', 'Enable the Footer Position 2 Banner Carousel.', $cgi, now(), 217, NULL, 'zen_cfg_select_option([\'true\', \'false\'],'),

                ('<i>Bootstrap Banner Display</i> - Enable Footer Position 3 Carousel Feature', 'BS5T_ACTIVATE_BANNER_SIX_CAROUSEL', 'false', 'Enable the Footer Position 3 Banner Carousel.', $cgi, now(), 218, NULL, 'zen_cfg_select_option([\'true\', \'false\'],'),

                ('Enable <em>Bootstrap</em> Modal Image Popups', 'BS5T_PRODUCT_INFO_SHOW_BOOTSTRAP_MODAL_POPUPS', 'Yes', 'Should the Bootstrap 5 Plugin Template display pop-up product images using its <em>modal</em> dialog? If your store uses an image-display plugin (like <b>Zen ColorBox</b>), set this value to <em>No</em>. Default: <b>Yes</b>', $cgi, now(), 300, NULL, 'zen_cfg_select_option([\'No\', \'Yes\'],'),

                ('Use Bootstrap Additional Image Carousel', 'BS5T_PRODUCT_INFO_SHOW_BOOTSTRAP_MODAL_SLIDE', '0', 'Default is <b>0</b>, Opens images in an individual modal, <b>1</b> opens images in a single modal with carousel.', $cgi, now(), 301, NULL, 'zen_cfg_select_option([\'0\', \'1\'],'),

                ('Display the Manufacturer Box on Product Pages', 'BS5T_PRODUCT_INFO_SHOW_MANUFACTURER_BOX', '1', 'Used by the Bootstrap 5 Plugin Template. Default is <b>1</b>, Displays on Info Page, <b>0</b> Does not Display.', $cgi, now(), 302, NULL, 'zen_cfg_select_option([\'0\', \'1\'],'),

                ('Display the Notifications Box on Product Pages', 'BS5T_PRODUCT_INFO_SHOW_NOTIFICATIONS_BOX', '1', 'Used by the Bootstrap 5 Plugin Template. Default is <b>1</b>, Displays on Info Page, <b>0</b> Does not Display.', $cgi, now(), 303, NULL, 'zen_cfg_select_option([\'0\', \'1\'],'),

                ('Product Info Pricing Location', 'BS5T_PRICING_LOCATION', 'Both', 'When a product has attributes, where should a product\'s pricing be displayed relative to the attributes\' display? Default: <samp>Both</samp>.', $cgi, now(), 400, NULL, 'zen_cfg_select_option([\'Both\', \'Above Only\', \'Below Only\'],'),

                ('Sideboxes as Carousels', 'BS5T_SIDEBOXES_DISPLAY_CAROUSEL', '', 'Choose which sideboxes to display using a carousel, using a comma-separated list.  Currently supported: <samp>best_sellers</samp>, <samp>featured</samp>, <samp>reviews</samp>, <samp>specials</samp> and <samp>whats_new</samp>.<br>', $cgi, now(), 500, NULL, 'zen_cfg_textarea_small('),

                ('Sideboxes Carousels to Fade', 'BS5T_SIDEBOXES_FADE_CAROUSEL', '', 'Of the sideboxes chosen above, which should <em>fade</em> to the next instead of <em>sliding</em>?  Use a comma-separated list.<br>', $cgi, now(), 502, NULL, 'zen_cfg_textarea_small('),

                ('Reviews Sidebox: Hide Without Reviews?', 'BS5T_REVIEWS_SIDEBOX_HIDE_EMPTY', 'false', 'Hide the <em>Reviews</em> sidebox when there is no approved review to show? On a product page that means none for that product. With <samp>false</samp> (the default) the sidebox shows Zen Cart\'s <em>write a review</em> or <em>no reviews</em> text instead. The product page\'s own <em>Write Review</em> button is not affected.', $cgi, now(), 510, NULL, 'zen_cfg_select_option([\'false\', \'true\'],'),

                ('Featured Centerbox as Carousel?', 'BS5T_FEATURED_CENTERBOX_CAROUSEL', '', 'If the <em>Featured Products</em> centerbox is to be displayed as a carousel, enter the number of products to be displayed in the large and medium viewports as a comma-separated list with <kbd>;fade</kbd> at the end to <em>fade</em> the carousel instead of sliding, e.g. <kbd>3, 2</kbd> or <kbd>3, 2;fade</kbd>.  Leave this setting blank (the default) to display the centerbox based on <em>Index Listing :: Featured Products Columns per Row</em>.<br>', $cgi, now(), 520, NULL, NULL),

                ('New Centerbox as Carousel?', 'BS5T_NEW_CENTERBOX_CAROUSEL', '', 'If the <em>New Products</em> centerbox is to be displayed as a carousel, enter the number of products to be displayed in the large and medium viewports as a comma-separated list with <kbd>;fade</kbd> at the end to <em>fade</em> the carousel instead of sliding, e.g. <kbd>3, 2</kbd> or <kbd>3, 2;fade</kbd>.  Leave this setting blank (the default) to display the centerbox based on <em>Index Listing :: New Products Columns per Row</em>.<br>', $cgi, now(), 522, NULL, NULL),

                ('Specials Centerbox as Carousel?', 'BS5T_SPECIALS_CENTERBOX_CAROUSEL', '', 'If the <em>Specials Products</em> centerbox is to be displayed as a carousel, enter the number of products to be displayed in the large and medium viewports as a comma-separated list with <kbd>;fade</kbd> at the end to <em>fade</em> the carousel instead of sliding, e.g. <kbd>3, 2</kbd> or <kbd>3, 2;fade</kbd>.  Leave this setting blank (the default) to display the centerbox based on <em>Index Listing :: Special Products Columns per Row</em>.<br>', $cgi, now(), 524, NULL, NULL),

                ('Enable AJAX Search?', 'BS5T_AJAX_SEARCH_ENABLE', 'false', 'Enable the template\'s AJAX search feature?', $cgi, now(), 1000, NULL, 'zen_cfg_select_option([\'true\', \'false\'],'),

                ('AJAX Search: Max Results', 'BS5T_AJAX_SEARCH_RESULTS_PER_PAGE', '8', 'Identify the number of matching products to display in the AJAX search modal display.  Default: <b>8</b>.', $cgi, now(), 1005, NULL, NULL),

                ('AJAX Search: Image Width', 'BS5T_AJAX_SEARCH_IMAGE_WIDTH', '50', 'Identify the width of a product\'s image displayed in the AJAX search modal.  Default: <b>50</b>.', $cgi, now(), 1010, NULL, NULL),

                ('AJAX Search: Image Height', 'BS5T_AJAX_SEARCH_IMAGE_HEIGHT', '50', 'Identify the height of a product\'s image displayed in the AJAX search modal.  Default: <b>50</b>.', $cgi, now(), 1011, NULL, NULL),

                ('AJAX Search: Include Descriptions?', 'BS5T_AJAX_SEARCH_INC_DESC', 'false', 'Include product descriptions when using the AJAX search?  Default: <samp>false</samp>.', $cgi, now(), 1022, NULL, 'zen_cfg_select_option([\'false\', \'true\',],'),

                ('Home Slider: &quot;Banner Manager&quot; Group', 'BS5T_SLIDER_BANNER_GROUP', 'HomeSlider', 'Identify the <em>Banner Manager</em> group containing the home-page slider images. The feature is unchanged from the ZCA Bootstrap template it was forked from; <a href=\"https://github.com/lat9/ZCA-Bootstrap-Template/wiki/Using-the-Home%E2%80%90Page-Slider-Feature\" target=\"_blank\" rel=\"noreferrer noopener\">this</a> article in that template\'s GitHub Wiki for additional information about the <em>Home Slider</em> settings.', $cgi, now(), 1100, NULL, NULL),

                ('Home Slider: Image Width', 'BS5T_SLIDER_WIDTH', '1170!', 'What image-width should be applied to the home-page slider images?', $cgi, now(), 1110, NULL, NULL),

                ('Home Slider: Image Height', 'BS5T_SLIDER_HEIGHT', '400!', 'What image-height should be applied to the home-page slider images?', $cgi, now(), 1115, NULL, NULL)";
        $this->executeInstallerSql($sql);

        if (!zen_page_key_exists('configBs5Template')) {
            zen_register_admin_page('configBs5Template', 'BOX_BS5T_TEMPLATE', 'FILENAME_CONFIGURATION', "gID=$cgi", 'configuration', 'Y');
        }

        // -----
        // This might be an upgrade from an older version, need to also fix-up the sort-orders
        // of various template configuration settings.
        //
        $bootstrap_settings = [
            'BS5T_COLUMN_LEFT_LAYOUT' => 200,
            'BS5T_COLUMN_CENTER_LAYOUT' => 201,
            'BS5T_COLUMN_RIGHT_LAYOUT' => 202,
            'BS5T_ACTIVATE_BANNER_ONE_CAROUSEL' => 213,
            'BS5T_ACTIVATE_BANNER_TWO_CAROUSEL' => 214,
            'BS5T_ACTIVATE_BANNER_THREE_CAROUSEL' => 215,
            'BS5T_ACTIVATE_BANNER_FOUR_CAROUSEL' => 216,
            'BS5T_ACTIVATE_BANNER_FIVE_CAROUSEL' => 217,
            'BS5T_ACTIVATE_BANNER_SIX_CAROUSEL' => 218,
            'BS5T_PRODUCT_INFO_SHOW_BOOTSTRAP_MODAL_POPUPS' => 300,
            'BS5T_PRODUCT_INFO_SHOW_BOOTSTRAP_MODAL_SLIDE' => 301,
            'BS5T_PRODUCT_INFO_SHOW_MANUFACTURER_BOX' => 302,
            'BS5T_PRODUCT_INFO_SHOW_NOTIFICATIONS_BOX' => 303,
        ];
        foreach ($bootstrap_settings as $key => $sort_order) {
            $this->executeInstallerSql(
                "UPDATE " . TABLE_CONFIGURATION . "
                    SET configuration_group_id = $cgi,
                        sort_order = $sort_order
                  WHERE configuration_key = '$key'
                  LIMIT 1"
            );
        }
    }

    protected function installColorSettings(): void
    {
        // -----
        // This array identifies the current "Bootstrap Colors" configuration elements.
        // These values are used by the processing below on an initial installation or upgrade
        // of the ZCA Bootstrap template's 'coloring'.
        //
        // Each entry, keyed by the color's 'configuration_key' contains:
        //
        // - 'configuration_title' ... The color's configuration title
        // - 'configuration_value' ... The color's default configuration value; its description indicates this default value.
        // - 'sort_order' ............ The sort-order of the color on the display.  Note that different sections use a different sort-order range!
        // - 'added' ................. This (optional) value indicates the version of Bootstrap (prior to v3.5.2) or the Bootstrap Colors (after that) that the color was added.
        // - 'set_default' ........... This (optional) value indicates whether, on an upgrade, a newly-added color should be initialized to its default; otherwise, the value's set to 'not-set'.
        //
        $zca_bc_colors = [
            // -----
            // Body-related colors sort-orders range from 0-999
            //
            'BS5T_BODY_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Body</b> Background Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 1,
            ],
            'BS5T_BODY_TEXT_COLOR' => [
                'configuration_title' => 'Body Text Color',
                'configuration_value' => '#14181d',
                'sort_order' => 10,
            ],
            'BS5T_BODY_BREADCRUMBS_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Body Breadcrumbs</b> Background Color',
                'configuration_value' => '#f2f5f8',
                'sort_order' => 100,
            ],
            'BS5T_BODY_BREADCRUMBS_TEXT_COLOR' => [
                'configuration_title' => 'Body Breadcrumbs Text Color',
                'configuration_value' => '#14181d',
                'sort_order' => 110,
            ],
            'BS5T_BODY_BREADCRUMBS_LINK_COLOR' => [
                'configuration_title' => 'Body Breadcrumbs Link Color',
                'configuration_value' => '#08425d',
                'sort_order' => 120,
            ],
            'BS5T_BODY_BREADCRUMBS_LINK_COLOR_HOVER' => [
                'configuration_title' => 'Body Breadcrumbs Link Color on Hover',
                'configuration_value' => '#06324a',
                'sort_order' => 130,
            ],
            'BS5T_BODY_PRODUCTS_BASE_COLOR' => [
                'configuration_title' => '<b>Body Products</b> Base Price',
                'configuration_value' => '#14181d',
                'sort_order' => 200,
            ],
            'BS5T_BODY_PRODUCTS_NORMAL_COLOR' => [
                'configuration_title' => 'Body Products Normal Price',
                'configuration_value' => '#14181d',
                'sort_order' => 210,
            ],
            'BS5T_BODY_PRODUCTS_SPECIAL_COLOR' => [
                'configuration_title' => 'Body Products Special Price',
                'configuration_value' => '#a01127',
                'sort_order' => 220,
            ],
            'BS5T_BODY_PRODUCTS_DISCOUNT_COLOR' => [
                'configuration_title' => 'Body Products Price Discount Price',
                'configuration_value' => '#a01127',
                'sort_order' => 230,
            ],
            'BS5T_BODY_PRODUCTS_SALE_COLOR' => [
                'configuration_title' => 'Body Products Sale Price',
                'configuration_value' => '#a01127',
                'sort_order' => 240,
            ],
            'BS5T_BODY_PRODUCTS_FREE_COLOR' => [
                'configuration_title' => 'Body Products Free Price',
                'configuration_value' => '#155c37',
                'sort_order' => 250,
            ],
            'BS5T_BODY_PLACEHOLDER' => [
                'configuration_title' => '<b>Body Form</b> Placeholder',
                'configuration_value' => '#3d4752',
                'sort_order' => 260,
            ],
            'BS5T_ALERT_INFO_COLOR' => [
                'configuration_title' => '<b>Alert Info Color</b>',
                'configuration_value' => '#06324a',
                'sort_order' => 270,
                'added' => '3.6.0',
            ],
            'BS5T_ALERT_INFO_BACKGROUND_COLOR' => [
                'configuration_title' => 'Alert Info Background Color',
                'configuration_value' => '#e2edf3',
                'sort_order' => 280,
                'added' => '3.6.0',
            ],
            'BS5T_ALERT_INFO_BORDER_COLOR' => [
                'configuration_title' => 'Alert Info Border Color',
                'configuration_value' => '#9cc3d6',
                'sort_order' => 290,
                'added' => '3.6.0',
            ],
            'BS5T_BODY_RATING_STAR_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Body Rating Stars</b> Background Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 500,
                'added' => '3.5.2',
            ],
            'BS5T_BODY_RATING_STAR_COLOR' => [
                'configuration_title' => 'Body Rating Stars Color',
                'configuration_value' => '#8a5800',
                'sort_order' => 510,
                'added' => '3.5.2',
                'set_default' => true,
            ],

            // -----
            // Button-related colors sort-orders range from 1000-1999
            //
            'BS5T_BUTTON_TEXT_COLOR' => [
                'configuration_title' => '<b>Button</b> Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 1000,
            ],
            'BS5T_BUTTON_TEXT_COLOR_HOVER' => [
                'configuration_title' => 'Button Text Color on Hover',
                'configuration_value' => '#ffffff',
                'sort_order' => 1010,
            ],
            'BS5T_BUTTON_COLOR' => [         //- Note, mis-named, should "really" be BS5T_BUTTON_BACKGROUND_COLOR; aliased on the storefront
                'configuration_title' => 'Button Background Color',
                'configuration_value' => '#08425d',
                'sort_order' => 1030,
            ],
            'BS5T_BUTTON_COLOR_HOVER' => [   //- Note, mis-named, should "really" be BS5T_BUTTON_BACKGROUND_COLOR_HOVER; aliased on the storefront
                'configuration_title' => 'Button Background Color on Hover',
                'configuration_value' => '#06324a',
                'sort_order' => 1040,
            ],
            'BS5T_BUTTON_BORDER_COLOR' => [
                'configuration_title' => 'Button Border Color',
                'configuration_value' => '#08425d',
                'sort_order' => 1050,
            ],
            'BS5T_BUTTON_BORDER_COLOR_HOVER' => [
                'configuration_title' => 'Button Border Color on Hover',
                'configuration_value' => '#06324a',
                'sort_order' => 1060,
            ],
            'BS5T_BUTTON_LINK_COLOR' => [
                'configuration_title' => '<b>A Link</b> Color',
                'configuration_value' => '#08425d',
                'sort_order' => 1070,
            ],
            'BS5T_BUTTON_LINK_COLOR_HOVER' => [
                'configuration_title' => 'A Link Color on Hover',
                'configuration_value' => '#06324a',
                'sort_order' => 1080,
            ],
            'BS5T_BUTTON_PAGEINATION_TEXT_COLOR' => [
                'configuration_title' => '<b>Pagination Button</b> Text Color',
                'configuration_value' => '#14181d',
                'sort_order' => 1080,
            ],
            'BS5T_BUTTON_PAGEINATION_TEXT_COLOR_HOVER' => [
                'configuration_title' => 'Pagination Button Text Color on Hover',
                'configuration_value' => '#ffffff',
                'sort_order' => 1090,
            ],
            'BS5T_BUTTON_PAGEINATION_COLOR' => [
                'configuration_title' => 'Pagination Button Color',
                'configuration_value' => '#e3e9ef',
                'sort_order' => 1100,
            ],
            'BS5T_BUTTON_PAGEINATION_COLOR_HOVER' => [
                'configuration_title' => 'Pagination Button Color on Hover',
                'configuration_value' => '#08425d',
                'sort_order' => 1110,
            ],
            'BS5T_BUTTON_PAGEINATION_BORDER_COLOR' => [
                'configuration_title' => 'Pagination Button Border Color',
                'configuration_value' => '#e3e9ef',
                'sort_order' => 1120,
            ],
            'BS5T_BUTTON_PAGEINATION_BORDER_COLOR_HOVER' => [
                'configuration_title' => 'Pagination Button Border Color on Hover',
                'configuration_value' => '#08425d',
                'sort_order' => 1130,
            ],
            'BS5T_BUTTON_PAGEINATION_ACTIVE_TEXT_COLOR' => [
                'configuration_title' => 'Pagination Active Button Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 1140,
            ],
            'BS5T_BUTTON_PAGEINATION_ACTIVE_COLOR' => [
                'configuration_title' => 'Pagination Active Button Color',
                'configuration_value' => '#06324a',
                'sort_order' => 1150,
            ],

            // -----
            // Header-related colors sort-orders range from 2000-2999
            //
            'BS5T_HEADER_WRAPPER_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Header Wrapper</b> Background Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 2000,
            ],
            'BS5T_HEADER_TAGLINE_TEXT_COLOR' => [
                'configuration_title' => 'Header Tagline Text Color',
                'configuration_value' => '#3d4752',
                'sort_order' => 2010,
            ],
            'BS5T_HEADER_NAV_BAR_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Header Nav Bar</b> Background Color',
                'configuration_value' => '#18212c',
                'sort_order' => 2100,
            ],
            'BS5T_HEADER_NAVBAR_LINK_COLOR' => [
                'configuration_title' => '<b>Header Nav Bar Link</b> Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 2110,
            ],
            'BS5T_HEADER_NAVBAR_LINK_COLOR_HOVER' => [
                'configuration_title' => 'Header Nav Bar Link Color on Hover',
                'configuration_value' => '#ffd166',
                'sort_order' => 2120,
            ],
            'BS5T_HEADER_NAVBAR_LINK_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Header Nav Bar Link Background Color on Hover',
                'configuration_value' => '#253242',
                'sort_order' => 2130,
                'added' => '3.6.0',
            ],
            'BS5T_HEADER_NAVBAR_BUTTON_TEXT_COLOR' => [          //- Note, mis-named, should "really" be BS5T_HEADER_NAVBAR_TOGGLER_COLOR; aliased on the storefront
                'configuration_title' => '<b>Header Nav Bar Toggler</b> Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 2140,
            ],
            'BS5T_HEADER_NAVBAR_BUTTON_TEXT_COLOR_HOVER' => [    //- Note, mis-named, should "really" be BS5T_HEADER_NAVBAR_TOGGLER_COLOR_HOVER; aliased on the storefront
                'configuration_title' => 'Header Nav Bar Toggler Text Color on Hover',
                'configuration_value' => '#ffd166',
                'sort_order' => 2160,
            ],
            'BS5T_HEADER_NAVBAR_BUTTON_COLOR' => [               //- Note, mis-named, should "really" be BS5T_HEADER_NAVBAR_TOGGLER_BACKGROUND_COLOR; aliased on the storefront
                'configuration_title' => 'Header Nav Bar Toggler Background Color',
                'configuration_value' => '#18212c',
                'sort_order' => 2170,
            ],
            'BS5T_HEADER_NAVBAR_BUTTON_COLOR_HOVER' => [         //- Note, mis-named, should "really" be BS5T_HEADER_NAVBAR_TOGGLER_BACKGROUND_COLOR_HOVER; aliased on the storefront
                'configuration_title' => 'Header Nav Bar Toggler Background Color on Hover',
                'configuration_value' => '#253242',
                'sort_order' => 2180,
            ],
            'BS5T_HEADER_NAVBAR_BUTTON_BORDER_COLOR' => [        //- Note, mis-named, should "really" be BS5T_HEADER_NAVBAR_TOGGLER_BORDER_COLOR; aliased on the storefront
                'configuration_title' => 'Header Nav Bar Toggler Border Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 2190,
            ],
            'BS5T_HEADER_NAVBAR_BUTTON_BORDER_COLOR_HOVER' => [  //- Note, mis-named, should "really" be BS5T_HEADER_NAVBAR_TOGGLER_BORDER_COLOR_HOVER; aliased on the storefront
                'configuration_title' => 'Header Nav Bar Toggler Border Color on Hover',
                'configuration_value' => '#ffd166',
                'sort_order' => 2200,
            ],
            'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR' => [
                'configuration_title' => '<b>Header Nav Bar Extra Button</b> Text Color',
                'configuration_value' => '#14181d',
                'sort_order' => 2300,
                'added' => '3.6.0',
            ],
            'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR_HOVER' => [
                'configuration_title' => 'Header Nav Bar Extra Button Text Color on Hover',
                'configuration_value' => '#14181d',
                'sort_order' => 2310,
                'added' => '3.6.0',
            ],
            'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR' => [
                'configuration_title' => 'Header Nav Bar Extra Button Background Color',
                'configuration_value' => '#f4b400',
                'sort_order' => 2330,
                'added' => '3.6.0',
            ],
            'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Header Nav Bar Extra Button Background Color on Hover',
                'configuration_value' => '#ffd166',
                'sort_order' => 2340,
                'added' => '3.6.0',
            ],
            'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BORDER_COLOR' => [
                'configuration_title' => 'Header Nav Bar Extra Button Border Color',
                'configuration_value' => '#f4b400',
                'sort_order' => 2350,
                'added' => '3.6.0',
            ],
            'BS5T_HEADER_NAVBAR_EXTRA_BUTTON_BORDER_COLOR_HOVER' => [
                'configuration_title' => 'Header Nav Bar Extra Button Border Color on Hover',
                'configuration_value' => '#ffd166',
                'sort_order' => 2360,
                'added' => '3.6.0',
            ],
            'BS5T_HEADER_TABS_COLOR' => [                        //- Note, mis-named, should "really" be BS5T_HEADER_TABS_BACKGROUND_COLOR; aliased on the storefront
                'configuration_title' => '<b>Header Category Tabs</b> Background Color',
                'configuration_value' => '#08425d',
                'sort_order' => 2500,
            ],
            'BS5T_HEADER_TABS_COLOR_HOVER' => [                  //- Note, mis-named, should "really" be BS5T_HEADER_TABS_BACKGROUND_COLOR_HOVER; aliased on the storefront
                'configuration_title' => 'Header Category Tabs Background Color on Hover',
                'configuration_value' => '#06324a',
                'sort_order' => 2510,
            ],
            'BS5T_HEADER_TABS_TEXT_COLOR' => [
                'configuration_title' => 'Header Category Tabs Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 2520,
            ],
            'BS5T_HEADER_TABS_TEXT_COLOR_HOVER' => [
                'configuration_title' => 'Header Category Tabs Text Color on Hover',
                'configuration_value' => '#ffffff',
                'sort_order' => 2540,
            ],
            'BS5T_HEADER_TABS_BORDER_COLOR' => [
                'configuration_title' => 'Header Category Tabs Border Color',
                'configuration_value' => '#08425d',
                'sort_order' => 2560,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_TABS_BORDER_COLOR_HOVER' => [
                'configuration_title' => 'Header Category Tabs Border Color on Hover',
                'configuration_value' => '#06324a',
                'sort_order' => 2580,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_TABS_ACTIVE_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Header Category Tabs Active</b> Background Color',
                'configuration_value' => '#a01127',
                'sort_order' => 2590,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_TABS_ACTIVE_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Header Category Tabs Active Background Color on Hover',
                'configuration_value' => '#780b1c',
                'sort_order' => 2592,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_TABS_ACTIVE_COLOR' => [
                'configuration_title' => 'Header Category Tabs Active Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 2600,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_TABS_ACTIVE_COLOR_HOVER' => [
                'configuration_title' => 'Header Category Tabs Active Color on Hover',
                'configuration_value' => '#ffffff',
                'sort_order' => 2602,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_TABS_ACTIVE_BORDER_COLOR' => [
                'configuration_title' => 'Header Category Tabs Active Border Color',
                'configuration_value' => '#a01127',
                'sort_order' => 2620,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_TABS_ACTIVE_BORDER_COLOR_HOVER' => [
                'configuration_title' => 'Header Category Tabs Active Border Color on Hover',
                'configuration_value' => '#780b1c',
                'sort_order' => 2622,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Header EZ-Page Bar</b> Background Color',
                'configuration_value' => '#253242',
                'sort_order' => 2700,
            ],
            'BS5T_HEADER_EZPAGE_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Header EZ-Page Bar Background Color on Hover',
                'configuration_value' => '#18212c',
                'sort_order' => 2710,
                'added' => '3.5.2',
            ],
            'BS5T_HEADER_EZPAGE_LINK_COLOR' => [
                'configuration_title' => 'Header EZ-Page Bar Link Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 2720,
            ],
            'BS5T_HEADER_EZPAGE_LINK_COLOR_HOVER' => [
                'configuration_title' => 'Header EZ-Page Bar Link Color on Hover',
                'configuration_value' => '#ffd166',
                'sort_order' => 2740,
            ],

            // -----
            // Footer-related colors sort-orders range from 3000-3999
            //
            'BS5T_FOOTER_WRAPPER_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Footer Wrapper</b> Background Color',
                'configuration_value' => '#f2f5f8',
                'sort_order' => 3000,
            ],
            'BS5T_FOOTER_WRAPPER_TEXT_COLOR' => [
                'configuration_title' => 'Footer Wrapper Text Color',
                'configuration_value' => '#14181d',
                'sort_order' => 3010,
            ],
            'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Footer EZ-Page Bar</b> Background Color',
                'configuration_value' => '#253242',
                'sort_order' => 3020,
            ],
            'BS5T_FOOTER_EZPAGE_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Footer EZ-Page Bar Background Color on Hover',
                'configuration_value' => '#18212c',
                'sort_order' => 3022,
                'added' => '3.5.2',
            ],
            'BS5T_FOOTER_EZPAGE_LINK_COLOR' => [
                'configuration_title' => 'Footer EZ-Page Bar Link Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 3030,
            ],
            'BS5T_FOOTER_EZPAGE_LINK_COLOR_HOVER' => [
                'configuration_title' => 'Footer EZ-Page Bar Link Color on Hover',
                'configuration_value' => '#ffd166',
                'sort_order' => 3040,
            ],

            // -----
            // Sidebox-related colors sort-orders range from 4000-4999
            //
            'BS5T_SIDEBOX_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Sidebox</b> Background Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 4000,
            ],
            'BS5T_SIDEBOX_TEXT_COLOR' => [
                'configuration_title' => 'Sidebox Text Color',
                'configuration_value' => '#14181d',
                'sort_order' => 4010,
            ],
            'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR' => [
                'configuration_title' => 'Sidebox Link Background Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 4020,
            ],
            'BS5T_SIDEBOX_LINK_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Sidebox Link Background Color on Hover',
                'configuration_value' => '#e2edf3',
                'sort_order' => 4030,
            ],
            'BS5T_SIDEBOX_LINK_COLOR' => [
                'configuration_title' => 'Sidebox Link Color',
                'configuration_value' => '#08425d',
                'sort_order' => 4040,
            ],
            'BS5T_SIDEBOX_LINK_COLOR_HOVER' => [
                'configuration_title' => 'Sidebox Link Color on Hover',
                'configuration_value' => '#06324a',
                'sort_order' => 4050,
            ],
            'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Sidebox Product Card</b> Background Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 4060,
            ],
            'BS5T_SIDEBOX_CARD_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Sidebox Product Card Background Color on Hover',
                'configuration_value' => '#f2f5f8',
                'sort_order' => 4070,
            ],
            'BS5T_SIDEBOX_HEADER_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Sidebox Header</b> Background Color',
                'configuration_value' => '#08425d',
                'sort_order' => 4080,
            ],
            'BS5T_SIDEBOX_HEADER_TEXT_COLOR' => [
                'configuration_title' => 'Sidebox Header Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 4090,
            ],
            'BS5T_SIDEBOX_HEADER_LINK_COLOR' => [
                'configuration_title' => 'Sidebox Header Link Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 4100,
            ],
            'BS5T_SIDEBOX_HEADER_LINK_COLOR_HOVER' => [
                'configuration_title' => 'Sidebox Header Link Color on Hover',
                'configuration_value' => '#ffd166',
                'sort_order' => 4110,
            ],
            'BS5T_SIDEBOX_COUNTS_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Sidebox Category Counts</b> Background Color',
                'configuration_value' => '#08425d',
                'sort_order' => 4120,
            ],
            'BS5T_SIDEBOX_COUNTS_COLOR' => [
                'configuration_title' => 'Sidebox Category Counts Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 4130,
            ],

            // -----
            // Centerbox-related colors range from 5000-5999
            //
            'BS5T_CENTERBOX_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Centerbox</b> Background Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 5000,
            ],
            'BS5T_CENTERBOX_TEXT_COLOR' => [
                'configuration_title' => 'Centerbox Text Color',
                'configuration_value' => '#14181d',
                'sort_order' => 5010,
            ],
            'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Centerbox Product Card</b> Background Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 5020,
            ],
            'BS5T_CENTERBOX_CARD_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Centerbox Product Card Background Color on Hover',
                'configuration_value' => '#f2f5f8',
                'sort_order' => 5030,
            ],
            'BS5T_CENTERBOX_HEADER_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Centerbox Header</b> Background Color',
                'configuration_value' => '#08425d',
                'sort_order' => 5040,
            ],
            'BS5T_CENTERBOX_HEADER_TEXT_COLOR' => [
                'configuration_title' => 'Centerbox Header Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 5050,
            ],

            // -----
            // Add-to-cart colors sort-orders range from 6000-6999
            //
            'BS5T_ADD_TO_CART_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Add-to-Cart Card</b> Background Color',
                'configuration_value' => '#155c37',
                'sort_order' => 6000,

            ],
            'BS5T_ADD_TO_CART_TEXT_COLOR' => [
                'configuration_title' => 'Add-to-Cart Card Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 6010,
                'added' => '3.1.2',
            ],
            'BS5T_ADD_TO_CART_BORDER_COLOR' => [
                'configuration_title' => 'Add-to-Cart Card Border Color',
                'configuration_value' => '#155c37',
                'sort_order' => 6020,
                'added' => '3.1.2',
            ],
            'BS5T_BUTTON_IN_CART_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Add-to-Cart Button</b> Background Color',
                'configuration_value' => '#155c37',
                'sort_order' => 6030,
                'added' => '3.1.2',
            ],
            'BS5T_BUTTON_IN_CART_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Add-to-Cart Button Background Color on Hover',
                'configuration_value' => '#0d4428',
                'sort_order' => 6040,
                'added' => '3.1.2',
            ],
            'BS5T_BUTTON_IN_CART_TEXT_COLOR' => [
                'configuration_title' => 'Add-to-Cart Button Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 6050,
                'added' => '3.1.2',
            ],
            'BS5T_BUTTON_IN_CART_TEXT_COLOR_HOVER' => [
                'configuration_title' => 'Add-to-Cart Button Text Color on Hover',
                'configuration_value' => '#ffffff',
                'sort_order' => 6060,
                'added' => '3.1.2',
            ],
            'BS5T_BUTTON_ADD_SELECTED_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Add-Selected Button</b> Background Color',
                'configuration_value' => '#155c37',
                'sort_order' => 6070,
                'added' => '3.1.2',
            ],
            'BS5T_BUTTON_ADD_SELECTED_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Add-Selected Button Background Color on Hover',
                'configuration_value' => '#0d4428',
                'sort_order' => 6080,
                'added' => '3.1.2',
            ],
            'BS5T_BUTTON_ADD_SELECTED_TEXT_COLOR' => [
                'configuration_title' => 'Add-Selected Button Text Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 6090,
                'added' => '3.1.2',
            ],
            'BS5T_BUTTON_ADD_SELECTED_TEXT_COLOR_HOVER' => [
                'configuration_title' => 'Add-Selected Button Text Color on Hover',
                'configuration_value' => '#ffffff',
                'sort_order' => 6100,
                'added' => '3.1.2',
            ],

            // -----
            // Checkout-related colors sort-orders range from 7000-7499
            //
            'BS5T_CHECKOUT_PROGRESS_BAR_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Checkout 3-Page</b> Progress Bar Background Color',
                'configuration_value' => '#155c37',
                'sort_order' => 7000,
                'added' => '3.5.2',
                'set_default' => true,
            ],
            'BS5T_CHECKOUT_CONTINUE_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Checkout &quot;Continue&quot; Button</b> Background Color',
                'configuration_value' => '#f4b400',
                'sort_order' => 7100,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONTINUE_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Checkout &quot;Continue&quot; Button Background Color on Hover',
                'configuration_value' => '#dda200',
                'sort_order' => 7120,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONTINUE_COLOR' => [
                'configuration_title' => 'Checkout &quot;Continue&quot; Button Color',
                'configuration_value' => '#14181d',
                'sort_order' => 7140,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONTINUE_COLOR_HOVER' => [
                'configuration_title' => 'Checkout &quot;Continue&quot; Button Color on Hover',
                'configuration_value' => '#14181d',
                'sort_order' => 7160,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONTINUE_BORDER_COLOR' => [
                'configuration_title' => 'Checkout &quot;Continue&quot; Button Border Color',
                'configuration_value' => '#f4b400',
                'sort_order' => 7180,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONTINUE_BORDER_COLOR_HOVER' => [
                'configuration_title' => 'Checkout &quot;Continue&quot; Button Border Color on Hover',
                'configuration_value' => '#dda200',
                'sort_order' => 7200,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONFIRM_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Checkout &quot;Confirm&quot; Button</b> Background Color',
                'configuration_value' => '#f4b400',
                'sort_order' => 7300,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONFIRM_BACKGROUND_COLOR_HOVER' => [
                'configuration_title' => 'Checkout &quot;Confirm&quot; Button Background Color on Hover',
                'configuration_value' => '#dda200',
                'sort_order' => 7320,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONFIRM_COLOR' => [
                'configuration_title' => 'Checkout &quot;Confirm&quot; Button Color',
                'configuration_value' => '#14181d',
                'sort_order' => 7340,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONFIRM_COLOR_HOVER' => [
                'configuration_title' => 'Checkout &quot;Confirm&quot; Button Color on Hover',
                'configuration_value' => '#14181d',
                'sort_order' => 7360,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONFIRM_BORDER_COLOR' => [
                'configuration_title' => 'Checkout &quot;Confirm&quot; Button Border Color',
                'configuration_value' => '#f4b400',
                'sort_order' => 7380,
                'added' => '3.5.2',
            ],
            'BS5T_CHECKOUT_CONFIRM_BORDER_COLOR_HOVER' => [
                'configuration_title' => 'Checkout &quot;Confirm&quot; Button Border Color on Hover',
                'configuration_value' => '#dda200',
                'sort_order' => 7400,
                'added' => '3.5.2',
            ],

            // -----
            // "Sold Out" button coloring sort-orders range from 7500-7519
            //
            'BS5T_SOLD_OUT_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Sold Out Button</b> Background Color',
                'configuration_value' => '#a01127',
                'sort_order' => 7500,
                'added' => '3.6.0',
            ],
            'BS5T_SOLD_OUT_COLOR' => [
                'configuration_title' => 'Sold Out Button Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 7505,
                'added' => '3.6.0',
            ],
            'BS5T_SOLD_OUT_BORDER_COLOR' => [
                'configuration_title' => 'Sold Out Button Border Color',
                'configuration_value' => '#a01127',
                'sort_order' => 7510,
                'added' => '3.6.0',
            ],

            // -----
            // Carousel-related colors sort-orders range from 8000-8499
            //
            'BS5T_CAROUSEL_PREV_NEXT_COLOR' => [
                'configuration_title' => '<b>Carousel</b> Prev/Next Icon Color',
                'configuration_value' => '#14181d',
                'sort_order' => 8000,
                'added' => '3.5.2',
                'set_default' => true,
            ],
            'BS5T_CAROUSEL_PREV_NEXT_COLOR_HOVER' => [
                'configuration_title' => 'Carousel Prev/Next Icon Color on Hover',
                'configuration_value' => '#08425d',
                'sort_order' => 8100,
                'added' => '3.5.2',
                'set_default' => true,
            ],
            'BS5T_CAROUSEL_BANNER_INDICATORS_BACKGROUND_COLOR' => [
                'configuration_title' => 'Carousel Indicators Background Color',
                'configuration_value' => '#14181d',
                'sort_order' => 8120,
                'added' => '3.5.2',
                'set_default' => true,
            ],

            // -----
            // Primary-address-related colors sort-orders range from 8500-8999
            //
            'BS5T_PRIMARY_ADDRESS_ADDRESS_BACKGROUND_COLOR' => [
                'configuration_title' => '<b>Primary Address</b> Address Book Background Color',
                'configuration_value' => '#155c37',
                'sort_order' => 8500,
                'added' => '3.5.2',
                'set_default' => true,
            ],
            'BS5T_PRIMARY_ADDRESS_ADDRESS_COLOR' => [
                'configuration_title' => 'Primary Address Address Book Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 8510,
                'added' => '3.5.2',
                'set_default' => true,
            ],
            'BS5T_PRIMARY_ADDRESS_CARD_HEADER_BACKGROUND_COLOR' => [
                'configuration_title' => 'Primary Address Card Header Background Color',
                'configuration_value' => '#08425d',
                'sort_order' => 8520,
                'added' => '3.5.2',
                'set_default' => true,
            ],
            'BS5T_PRIMARY_ADDRESS_CARD_HEADER_COLOR' => [
                'configuration_title' => 'Primary Address Card Header Color',
                'configuration_value' => '#ffffff',
                'sort_order' => 8530,
                'added' => '3.5.2',
                'set_default' => true,
            ],
            'BS5T_PRIMARY_ADDRESS_CARD_BORDER_COLOR' => [
                'configuration_title' => 'Primary Address Card Border Color',
                'configuration_value' => '#08425d',
                'sort_order' => 8540,
                'added' => '3.5.2',
                'set_default' => true,
            ],
        ];

        // -----
        // The ZCA Bootstrap Colors version doesn't necessarily change on each base
        // Bootstrap template update, only when one or more configuration settings
        // is added, removed or updated.  Initially added for Bootstrap v3.5.2, note that
        // its setting might not be the same as the base template's version!
        //
        define('BS5T_COLORS_CURRENT_VERSION', '1.0.0');

        // -----
        // Determine the configuration-group-id for the template's color settings.
        //
        $cgi = $this->getOrCreateConfigGroupId('Bootstrap 5 Plugin Template Colors', 'Bootstrap 5 Plugin Template Colors', null);
        $this->executeInstallerSql(
            "UPDATE " . TABLE_CONFIGURATION_GROUP . "
                SET visible = 0
              WHERE configuration_group_id = $cgi
              LIMIT 1"
        );

        // -----
        // Further, if this is an _initial_ install of the Bootstrap template and its associated colors, all
        // current colors' default values are set as their color selection.  If that color-setting *is* defined,
        // then any colors added on or after v3.5.2 will be added with a 'not-set' value to enable a
        // site to choose the best color for their store's color-scheme prior to use on the storefront.
        //
        // Bootstrap 5 Plugin Template: every color starts at its palette default (tools/palette.php
        // checks them against WCAG AAA). The forked template's "newly-added colors start as
        // not-set on an upgrade" rule served its own v3.x upgrade history, which this package
        // does not have; its 'added' / 'set_default' entries are inert here.
        //
        foreach ($zca_bc_colors as $key => $values) {
            $default_value = $values['configuration_value'];
            $default_color = $default_value;
            $description = "Default: $default_value.";

            $this->executeInstallerSql(
                "INSERT IGNORE INTO " . TABLE_CONFIGURATION . "
                    (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, sort_order, date_added)
                 VALUES
                    ('" . $values['configuration_title'] . "', '$key', '$default_color', '$description', $cgi, " . $values['sort_order'] . ", now())"
            );

            $this->executeInstallerSql(
                "UPDATE " . TABLE_CONFIGURATION . "
                    SET configuration_title = '" . $values['configuration_title'] . "',
                        configuration_description = '$description',
                        sort_order = " . $values['sort_order'] . "
                  WHERE configuration_key = '$key'
                  LIMIT 1"
            );
        }

        // -----
        // Create the menu item for the ZCA Bootstrap Colors tool, if it's not already there.
        //
        if (!zen_page_key_exists('toolsBs5tColors')) {
            zen_register_admin_page('toolsBs5tColors', 'BOX_TOOLS_BS5T_COLORS', 'FILENAME_BS5T_COLORS', '', 'tools', 'Y');
        }

        // -----
        // If the Bootstrap Colors version setting hasn't yet been recorded, do that now.  In any
        // case, update that setting to reflect the 'Bootstrap Colors' current version.  Note, this
        // setting is recorded in the 'Modules' configuration group, so it's not displayed as a row
        // within the Tools :: ZCA Bootstrap Colors tool.
        //
        $this->executeInstallerSql(
            "INSERT INTO " . TABLE_CONFIGURATION . "
                (configuration_title, configuration_key, configuration_value, configuration_description, configuration_group_id, date_added, sort_order, set_function)
             VALUES
                ('Bootstrap 5 Colors Version', 'BS5T_BOOTSTRAP_COLORS_VERSION', '" . BS5T_COLORS_CURRENT_VERSION . "', 'Displays the current version of the <em>Bootstrap 5 Colors</em> tool.', 6, now(), 0, 'zen_cfg_read_only(')"
        );
        $this->executeInstallerSql(
            "UPDATE " . TABLE_CONFIGURATION . "
                SET configuration_value = '" . BS5T_COLORS_CURRENT_VERSION . "',
                    last_modified = now()
              WHERE configuration_key = 'BS5T_BOOTSTRAP_COLORS_VERSION'
              LIMIT 1"
        );
    }
}
