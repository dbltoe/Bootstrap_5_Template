<?php
/**
 * fork-sync.php -- regenerate the Bootstrap5Template base from lat9's Bootstrap4 package.
 *
 * Bootstrap5Template is a fork of lat9's encapsulated ZCA Bootstrap (branch `encapsulation`,
 * zc_plugins/Bootstrap4/v4.0.0). Everything that makes the two packages collide when both
 * are installed -- and on Zen Cart 3.0.0 every installed plugin's auto_loaders, functions
 * and observers run whichever template is active -- is renamed here from one table, so
 * the fork stays reproducible and later upstream fixes can be pulled in as a diff:
 *
 *   php tools/fork-sync.php <upstream Bootstrap4/v4.0.0 dir> <output dir>
 *
 * The output is the RENAMED, still-Bootstrap-4 package. The Bootstrap 5 port is layered
 * on top of it in git; never hand-edit the output and then re-run this over it.
 */

declare(strict_types=1);

if ($argc !== 3) {
    fwrite(STDERR, "usage: php fork-sync.php <src Bootstrap4/v4.0.0> <dest dir>\n");
    exit(2);
}
[$src, $dest] = [rtrim(str_replace('\\', '/', $argv[1]), '/'), rtrim(str_replace('\\', '/', $argv[2]), '/')];
if (!is_file("$src/manifest.php")) {
    fwrite(STDERR, "no manifest.php in $src\n");
    exit(2);
}
if (file_exists($dest) && (new FilesystemIterator($dest))->valid()) {
    fwrite(STDERR, "refusing to write into non-empty $dest\n");
    exit(2);
}

// -----
// Path renames, applied to each relative path in order.
//
$pathMap = [
    '#/bootstrap4/#'                              => '/bootstrap5_template/',
    '#auto\.bootstrap4_admin\.php$#'              => 'auto.bootstrap5_template_admin.php',
    '#admin/includes/classes/BootstrapColors\.php$#' => 'admin/includes/classes/Bs5tColors.php',
    '#zca_bootstrap_colors\.(php|css)$#'          => 'bs5t_colors.$1',
    '#lang\.zca_bootstrap_messages\.php$#'        => 'lang.bs5t_messages.php',
    '#lang\.zca_bootstrap_common\.php$#'          => 'lang.bs5t_common.php',
    '#config\.zca_bootstrap\.php$#'               => 'config.bs5_template.php',
    '#zcAjaxBootstrapSearch\.php$#'               => 'zcAjaxBs5tSearch.php',
    '#ZcaBootstrapObserver\.php$#'                => 'Bs5tObserver.php',
    '#/classes/zca/zca_#'                         => '/classes/bs5t/bs5t_',
    '#dist\.site-specific-bootstrap-settings\.php$#' => 'dist.site-specific-bs5-template-settings.php',
    '#zca_bootstrap_functions\.php$#'             => 'bs5t_functions.php',
    '#init_zca_bootstrap\.php$#'                  => 'init_bs5_template.php',
    '#_zca_bootstrap\.php$#'                      => '_bs5_template.php',
    '#jscript_addr_pulldowns_bootstrap\.php$#'    => 'jscript_addr_pulldowns_bs5_template.php',
    '#stylesheet_zca_colors\.css$#'               => 'stylesheet_bs5t_colors.css',
    '#ZCA_BOOTSTRAP_TEMPLATE\.png$#'              => 'BS5T_BOOTSTRAP_TEMPLATE.png',
];

// -----
// Content renames, applied in order to every text file. Word-bounded regexes so that,
// e.g., zca_js_zone_list does not also rewrite the $zca_js_zone_list_use_zone_code knob.
//
// Deliberately NOT renamed: the $zca_* site-specific setting variables (store owners'
// existing dist.site-specific settings keep working) and CSS class names in markup.
//
$contentMap = [
    // Plugin and template identity.
    // zcObserver + camelized auto.<name> -- no leading \b, the prefix is glued on.
    '/Bootstrap4Admin\b/'                 => 'Bootstrap5TemplateAdmin',
    // PSR-4 namespace Zencart\Plugins\Admin\<PluginKey>.
    '/\\\\Bootstrap4\b/'                => '\\\\Bootstrap5Template',
    "/'Bootstrap4'/"                      => "'Bootstrap5Template'",
    // Not after a slash: leaves documentation URLs such as w3schools.com/bootstrap4/ alone.
    '#(?<!/)\bbootstrap4\b#'               => 'bootstrap5_template',
    "/'Bootstrap Template Settings'/"     => "'Bootstrap 5 Plugin Template Settings'",
    // Config groups are found BY TITLE (installer and the admin colors tool), so a shared
    // title means shared rows: lat9's colors would show in our tool, and its installer
    // would read ours as an upgrade.
    "/'ZCA Bootstrap Colors'/"            => "'Bootstrap 5 Plugin Template Colors'",

    // Functions (a duplicate declaration is a fatal).
    '/\bis_bootstrap_template\b/'         => 'bs5t_template_active',
    '/\bzca_button_link\b/'               => 'bs5t_button_link',
    '/\bzca_back_link\b/'                 => 'bs5t_back_link',
    '/\bzca_get_rating_stars\b/'          => 'bs5t_get_rating_stars',
    '/\bzca_load_language_for_modal\b/'   => 'bs5t_load_language_for_modal',
    '/\bzca_get_translated_month_name\b/' => 'bs5t_get_translated_month_name',
    '/\bzca_js_zone_list\b/'              => 'bs5t_js_zone_list',

    // Classes, globals and the AJAX action that names a class.
    '/\bZcaBootstrapObserver\b/'          => 'Bs5tObserver',
    '/\bzca_messageStack\b/'              => 'bs5t_messageStack',
    '/\bzca_splitPageResults\b/'          => 'bs5t_splitPageResults',
    '/\bzca_SiteMapTree\b/'               => 'bs5t_SiteMapTree',
    '/\bzcAjaxBootstrapSearch\b/'         => 'zcAjaxBs5tSearch',
    '/\bAjaxBootstrapSearch\b/'           => 'AjaxBs5tSearch',
    '/\bBootstrapColors\b/'               => 'Bs5tColors',
    '/\bzcaBootstrap\b/'                  => 'bs5Template',
    '/\bbootstrapPluginDir\b/'            => 'bs5tPluginDir',

    // File and directory names referenced from code.
    '#\bclasses/zca/zca_#'                => 'classes/bs5t/bs5t_',
    '#\bzca/zca_#'                        => 'bs5t/bs5t_',
    '/\bzca_bootstrap_functions\.php\b/'  => 'bs5t_functions.php',
    '/\binit_zca_bootstrap\.php\b/'       => 'init_bs5_template.php',
    '/\bconfig\.zca_bootstrap\b/'         => 'config.bs5_template',
    '/\bzca_bootstrap_messages\b/'        => 'bs5t_messages',
    '/\bzca_bootstrap_common\b/'          => 'bs5t_common',
    '/\bzca_bootstrap_colors\b/'          => 'bs5t_colors',

    // Admin page keys and the constants they name (admin_pages is shared, and the
    // \bZCA_ rule below cannot see a ZCA_ glued to a FILENAME_/BOX_ prefix).
    '/\bFILENAME_ZCA_BOOTSTRAP_COLORS\b/' => 'FILENAME_BS5T_COLORS',
    '/\bBOX_TOOLS_ZCA_BOOTSTRAP_COLORS\b/' => 'BOX_TOOLS_BS5T_COLORS',
    '/\bBOX_ZCA_BOOTSTRAP\b/'             => 'BOX_BS5T_TEMPLATE',
    '/\btoolsZCABootstrapColors\b/'       => 'toolsBs5tColors',
    '/\bconfigBootstrapTemplate\b/'       => 'configBs5Template',

    // Template-owned settings with core-looking names. Core never reads them, but lat9's
    // installer files them under ITS settings group, so sharing them makes the two
    // packages move each other's settings and orphan them on uninstall.
    '/\bSET_COLUMN_(LEFT|CENTER|RIGHT)_LAYOUT\b/' => 'BS5T_COLUMN_$1_LAYOUT',
    '/\bPRODUCT_INFO_SHOW_(BOOTSTRAP_MODAL_POPUPS|BOOTSTRAP_MODAL_SLIDE|MANUFACTURER_BOX|NOTIFICATIONS_BOX)\b/' => 'BS5T_PRODUCT_INFO_SHOW_$1',

    // CSS custom properties are generated from the (renamed) BS5T_ setting keys by
    // css/bootstrap_color_vars.php, so their consumers must follow the same rename.
    '/--zca_/'                            => '--bs5t_',

    // Configuration keys and constants (the configuration table is shared).
    '/\bZCA_([A-Z0-9_]+)/'                => 'BS5T_$1',
    '/\bBS4_([A-Z0-9_]+)/'                => 'BS5T_$1',
];

$stats = ['files' => 0, 'renamedPaths' => 0, 'edits' => []];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
    $rel = substr(str_replace('\\', '/', $file->getPathname()), strlen($src));
    $newRel = $rel;
    foreach ($pathMap as $re => $to) {
        $newRel = preg_replace($re, $to, $newRel);
    }
    if ($newRel !== $rel) {
        $stats['renamedPaths']++;
    }

    $data = file_get_contents($file->getPathname());
    if (preg_match('/\.(php|js|css|txt|html|md)$/i', $rel)) {
        foreach ($contentMap as $re => $to) {
            $data = preg_replace($re, $to, $data, -1, $n);
            if ($n > 0) {
                $stats['edits'][$re] = ($stats['edits'][$re] ?? 0) + $n;
            }
        }
    }

    $out = $dest . $newRel;
    if (!is_dir(dirname($out))) {
        mkdir(dirname($out), 0777, true);
    }
    file_put_contents($out, $data);
    $stats['files']++;
}

printf("%d files written, %d paths renamed\n", $stats['files'], $stats['renamedPaths']);
foreach ($stats['edits'] as $re => $n) {
    printf("  %5d  %s\n", $n, $re);
}
