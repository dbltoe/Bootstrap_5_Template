<?php
/**
 * Bootstrap 5 Plugin Template -- admin-side observer (auto-loaded by name: zcObserver + Bootstrap5TemplateAdmin).
 *
 * Forked from lat9's ZCA Bootstrap template (Copyright 2026 lat9, https://vinosdefrutastropicales.com).
 *
 * @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 */
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true) {
    die('Illegal Access');
}

use Zencart\Traits\InteractsWithPlugins;

class zcObserverBootstrap5TemplateAdmin
{
    use InteractsWithPlugins;

    // -----
    // Zen Cart settings the template is designed around. When a store switches to this
    // template and any of these differ, the admin is told and given the SQL to apply them;
    // nothing is changed automatically.
    //
    protected const RECOMMENDED_SETTINGS = [
        'IMAGE_USE_CSS_BUTTONS' => 'Yes',
        'MAX_DISPLAY_PAGE_LINKS' => '3',
        'BREAD_CRUMBS_SEPARATOR' => '&nbsp;/&nbsp;',
        'CATEGORIES_SEPARATOR_SUBS' => '&vdash;&nbsp;',
        'CATEGORIES_COUNT_PREFIX' => '',
        'CATEGORIES_COUNT_SUFFIX' => '',
        'SHOW_SHIPPING_ESTIMATOR_BUTTON' => '2',
        'MAX_DISPLAY_PRODUCTS_LISTING' => '10',
        'MAX_DISPLAY_SEARCH_RESULTS_FEATURED' => '4',
        'MAX_DISPLAY_NEW_PRODUCTS' => '4',
        'MAX_DISPLAY_SPECIAL_PRODUCTS_INDEX' => '4',
        'PRODUCT_LIST_PRICE_BUY_NOW' => '1',
        'PRODUCT_LISTING_MULTIPLE_ADD_TO_CART' => '0',
        'MAX_RANDOM_SELECT_NEW' => '2',
        'MAX_DISPLAY_CATEGORIES_PER_ROW' => '2',
        'SHOW_PRODUCT_INFO_COLUMNS_NEW_PRODUCTS' => '2',
        'SHOW_PRODUCT_INFO_COLUMNS_FEATURED_PRODUCTS' => '2',
        'SHOW_PRODUCT_INFO_COLUMNS_SPECIALS_PRODUCTS' => '2',
    ];

    public function __construct()
    {
        global $current_page, $zca_bootstrap_colors_path;

        // -----
        // For the Bootstrap 5 Colors tool, determine the webspace path to this installation.
        // It's used to load the color-picker CSS/JS files.
        //
        if ($current_page === FILENAME_BS5T_COLORS . '.php') {
            $this->detectZcPluginDetails(__DIR__);
            $zca_bootstrap_colors_path = '../' . $this->zcPluginAdminPath;
        }

        // -----
        // Tools > Template Selection on Zen Cart 3.0.0 posts the chosen template as 'ln' to
        // action=activate (a language's first template) or action=update (a change), then
        // redirects -- so the notice is queued with add_session.
        //
        if ($current_page === FILENAME_TEMPLATE_SELECT . '.php'
            && in_array($_GET['action'] ?? '', ['activate', 'update'], true)
            && is_string($_POST['ln'] ?? null)
        ) {
            $this->checkRecommendedSettings($_POST['ln']);
        }
    }

    // -----
    // When the template being selected is this one (or a child template built on it), compare
    // Zen Cart's settings with the template's recommendations; if any differ, write the SQL
    // that would apply them to a log file and tell the admin where it is.
    //
    protected function checkRecommendedSettings(string $templateKey): void
    {
        global $messageStack;

        $chain = (new \Zencart\ResourceLoaders\TemplateResolver())->getTemplateInheritanceChain($templateKey);
        if (!in_array('bootstrap5_template', $chain, true)) {
            return;
        }

        $configuration_table = preg_replace('/^' . preg_quote(DB_PREFIX, '/') . '/', '', TABLE_CONFIGURATION, 1);
        $sql_update = '';
        foreach (self::RECOMMENDED_SETTINGS as $key => $value) {
            if (defined($key) && constant($key) !== $value) {
                $sql_update .= "UPDATE $configuration_table SET configuration_value = '$value', last_modified = now() WHERE configuration_key = '$key' LIMIT 1;" . PHP_EOL;
            }
        }
        if ($sql_update === '') {
            return;
        }

        $logfile_name = DIR_FS_LOGS . '/bootstrap5_template_settings_' . date('YmdHis') . '.log';
        $logfile_data =
            'The Bootstrap 5 Plugin Template was selected on ' . date('Y-m-d H:i:s') . ' (as ' . $templateKey . ') and some of the store\'s settings '
            . 'differ from those the template is designed around. To apply the recommended values, paste the following SQL into '
            . 'Tools > Install SQL Patches:' . PHP_EOL . PHP_EOL . $sql_update;
        error_log($logfile_data, 3, $logfile_name);
        $messageStack->add_session(sprintf(BS5T_BOOTSTRAP_CONFIG_WARNING, $logfile_name), 'warning');
    }
}
