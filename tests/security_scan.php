<?php
/**
 * The checks a Plugins Library reviewer runs, run first (see the security-scan rule in the
 * release workflow). Every pattern that is accepted carries its reason here, so a NEW hit
 * fails the scan and an old one stays explained.
 */

require __DIR__ . '/_bootstrap.php';

$PLUGIN = bs5t_plugin_dir();
$files = bs5t_files();

// catalog/vendor/ holds Bootstrap 5.3.8, jQuery 3.7.1 and Font Awesome 7.3.1 exactly as their
// authors publish them (served when BS5T_LIBRARY_SOURCE is "This Store"; Zen Cart core ships its
// own jquery.min.js the same way). They are minified by their authors, use innerHTML, and name
// icons like fa-donate, so the content checks below leave them out. Instead, the section at the
// end proves each one is the published file: a pinned SHA-256 per file, nothing else in the
// folder, and every script and stylesheet matching the integrity hash html_header.php sends.
$vendorFiles = array_values(array_filter($files, static fn($p) => strpos(bs5t_rel($p), 'catalog/vendor/') === 0));
$files = array_values(array_diff($files, $vendorFiles));

$php =array_values(array_filter($files, static fn($p) => substr($p, -4) === '.php'));
$js = array_values(array_filter($files, static fn($p) => substr($p, -3) === '.js'));
$css = array_values(array_filter($files, static fn($p) => substr($p, -4) === '.css'));

/** Drop hits whose "file:line  text" contains one of the accepted fragments. */
function accept(array $hits, array $accepted): array
{
    return array_values(array_filter($hits, static function ($h) use ($accepted) {
        foreach ($accepted as $fragment => $reason) {
            if (strpos($h, $fragment) !== false) {
                return false;
            }
        }
        return true;
    }));
}

section('dynamic code, processes, obfuscation, remote calls');
report('no eval / assert / create_function', bs5t_hits($php, '~\b(eval|assert|create_function)\s*\(~'));
// A backtick is PHP's shell-exec operator only inside PHP code; template literals in the
// inline JavaScript of jscript_*.php files are T_INLINE_HTML and don't count.
$backticks = [];
foreach ($php as $p) {
    foreach (token_get_all(file_get_contents($p)) as $t) {
        if ($t === '`') {
            $backticks[] = bs5t_rel($p);
            break;
        }
    }
}
report('no PHP backtick (shell) operator', $backticks);
report('no exec / shell_exec / system / passthru / proc_open / popen', bs5t_hits($php, '~\b(exec|shell_exec|system|passthru|proc_open|popen)\s*\(~'));
report('no base64_decode / gzinflate / str_rot13 / atob', bs5t_hits(array_merge($php, $js), '~\b(base64_decode|gzinflate|gzuncompress|str_rot13|atob)\s*\(~'));
report('no unserialize', bs5t_hits($php, '~\bunserialize\s*\(~'));
report('no call-home: no curl, sockets or remote file reads', bs5t_hits($php, '~\b(curl_init|fsockopen|stream_socket_client)\s*\(|file_get_contents\s*\(\s*[\'"]https?:~'));
report('no minified or packed script or stylesheet', array_map('bs5t_rel', array_values(array_filter(array_merge($js, $css), static fn($p) => preg_match('~\.min\.(js|css)$~', $p) === 1))));

section('HTML written by script');
report('every innerHTML / outerHTML / document.write / .html() is one of the reviewed ones', accept(
    bs5t_hits(array_merge($php, $js), '~\.innerHTML\s*=|outerHTML|document\.write|insertAdjacentHTML|\.html\(~'),
    [
        'tpl_columnar_display_carousel.php' => 'clones the carousel\'s own server-rendered markup to rebuild it on resize',
        'tpl_modules_main_product_image.php' => 'core\'s no-modal image link; products_id is cast to (int), image and name addslashes()d',
        'admin/includes/javascript/colorpicker.js' => 'the admin color picker writes slider numbers and its own labels',
        'jscript/ajax_search.js:' => 'inserts the HTML zcAjaxBs5tSearch renders; model and brand are escaped there, the name is the admin\'s product name',
    ]
));

section('superglobals');
report('no superglobal on a line that builds SQL', bs5t_hits($php, '~\$_(GET|POST|REQUEST|COOKIE)\b.*\b(SELECT|INSERT|UPDATE|DELETE)\b|\b(SELECT|INSERT|UPDATE|DELETE)\b.*\$_(GET|POST|REQUEST|COOKIE)\b~'));
$printed = array_values(array_filter(
    bs5t_hits($php, '~(<\?=|\becho\b).*\$_(GET|POST|REQUEST|COOKIE|SERVER)\[~'),
    static fn($h) => preg_match('~\(int\)\s*\$_|zen_output_string_protected\(\s*(urldecode\()?\$_|zen_href_link\(|zen_draw_(hidden|input|textarea|radio)_field\(|zen_draw_pull_down_menu\(|isset\(\$_~', $h) !== 1
));
report('every printed superglobal is cast, escaped, or one core prints the same way after sanitizing it', accept($printed, [
    'tpl_modules_no_notifications.php' => 'zen_get_products_name() casts the id',
    'tpl_modules_yes_notifications.php' => 'zen_get_products_name() casts the id',
    "TEXT_YOUR_IP_ADDRESS . '  ' . \$_SERVER['REMOTE_ADDR']" => 'the server-supplied client IP, printed by core\'s template the same way',
    'validator.w3.org' => 'developer-only link ($showValidatorLink), urlencode()d',
    'tpl_address_book_process_default.php' => 'zen_address_label() casts the address id; same as core',
    'tpl_gv_redeem_default.php' => 'init_sanitize.php empties a non-alphanumeric gv_no; same as core',
    "MAIN_MESSAGE, \$currencies->format(" => 'amount normalized by $currencies; the email was validated before this confirmation step; same as core',
    "SECONDARY_MESSAGE, \$to_name" => 'amount normalized by $currencies; same as core',
    "stripslashes(\$_POST['message'])" => 'gv_send/header_php.php escapes message with zen_output_string_protected() first; same as core',
]));

section('SQL');
report('no bare table name after FROM / JOIN / INTO / UPDATE', bs5t_hits($php, '~\b(FROM|JOIN|INTO|(?<!KEY )UPDATE)\s+(?!"\s*\.|TABLE_|"\s*$|\$)[a-z_]{3,}\b(?!\s*\()~'));
/**
 * The values inside each ->Execute(...) / executeInstallerSql(...) call, read from PHP's own
 * tokens: every expression joined on with "." and every variable inside a "..." string.
 * Fixed text and TABLE_ constants are left out. (The same reader as Pro's security scan.)
 */
function sql_values(string $code): array
{
    $tokens = token_get_all($code);
    $values = [];
    $n = count($tokens);
    for ($i = 0; $i < $n; $i++) {
        $t = $tokens[$i];
        if (!is_array($t) || $t[0] !== T_STRING || !in_array($t[1], ['Execute', 'executeInstallerSql'], true)
            || ($tokens[$i + 1] ?? null) !== '(') {
            continue;
        }
        $depth = 0;
        $expr = '';
        $inString = false;
        $flush = static function () use (&$expr, &$values) {
            $e = trim(preg_replace('~\s+~', ' ', $expr));
            if ($e !== '' && preg_match('~^TABLE_[A-Z_]+$~', $e) !== 1) {
                $values[] = $e;
            }
            $expr = '';
        };
        for ($j = $i + 1; $j < $n; $j++) {
            $u = $tokens[$j];
            $s = is_array($u) ? $u[1] : $u;
            if ($u === '"') {
                $inString = !$inString;
                continue;
            }
            if ($inString) {
                if (is_array($u) && $u[0] === T_VARIABLE) {
                    $values[] = $s;
                }
                continue;
            }
            if ($s === '(' || $s === '[') {
                $depth++;
                if ($depth === 1) {
                    continue;
                }
            } elseif ($s === ')' || $s === ']') {
                $depth--;
                if ($depth === 0) {
                    $flush();
                    break;
                }
            }
            if ($depth === 1 && ($s === '.' || $s === ',')) {
                $flush();
                continue;
            }
            if (is_array($u) && $u[0] === T_CONSTANT_ENCAPSED_STRING && $depth === 1) {
                continue;
            }
            $expr .= $s;
        }
    }
    return $values;
}
$inSql = [];
foreach ($php as $p) {
    foreach (array_unique(sql_values(bs5t_code($p))) as $v) {
        $inSql[] = bs5t_rel($p) . '  ' . $v;
    }
}
// Each value traced to its source by hand (2026-10-11). A query variable ($sql, $..._query) was
// read where it is built: every visitor value in it is cast, bound as an integer or escaped.
report('every value put into SQL is one of the reviewed ones (' . count($inSql) . ' values)', accept($inSql, [
    'admin/bs5t_colors.php  $gID' => '(int) from Bs5tColors::getGroupId()',
    'Bs5tColors.php  $cID' => 'cast with (int) before use',
    'Bs5tColors.php  $key' => 'zen_db_input()',
    'Bs5tColors.php  $value' => 'zen_db_input()',
    'Bs5tColors.php  $sqlGroup' => 'a fixed query of a literal group title',
    'Bs5tColors.php  $this' => 'the $this->db->Execute($sqlGroup, 1) call itself: 1 is the cache flag',
    'Bs5tColors.php  1' => 'the cache flag',
    'Bs5tColors.php  zen_db_input($color)' => 'escaped',
    'zcAjaxBs5tSearch.php  $select_clause' => 'a fixed column list',
    'zcAjaxBs5tSearch.php  $from_clause' => 'fixed joins, language cast',
    'zcAjaxBs5tSearch.php  $where_clause' => 'keywords through core\'s zen_build_keyword_where_clause(), which escapes them as core\'s search does',
    'zcAjaxBs5tSearch.php  $order_by_clause' => 'a fixed ORDER BY',
    'zcAjaxBs5tSearch.php  $limit_clause' => 'max(1, (int)...)',
    'bs5t_split_page_results.php  $count_query' => 'core\'s split-page class, rewritten from the listing query it was given',
    'bs5t_functions.php  $current_country_id' => 'a zone_country_id read from the database',
    'attributes.php  $sql' => 'products_id and language bound as integers (bindVars)',
    'categories_tabs.php  $categories_tab_query' => 'TOPMOST_CATEGORY_PARENT_ID and language cast',
    'manufacturer_info.php  $manufacturer_info_sidebox_query' => 'products_id and language cast',
    'product_notifications.php  $check_query' => 'products_id and customer_id cast',
    'upcoming_products.php  $expected_query' => 'product ids are array keys from zen_get_categories_products_list(); language and limit cast',
    'product_listing.php  $listing_split->sql_query' => 'core\'s listing query (index_filters), same as core',
    'header_php_product_reviews_bs5_template.php  $reviews_split->sql_query' => 'built with products_id and language cast, as core',
    'tpl_reviews_default.php  $reviews_split->sql_query' => 'built with language cast, as core',
    'search_header.php  $template_dir' => 'core\'s active template name from template_select, used the same way by core',
    'tpl_offcanvas_menu.php  $template_dir' => 'core\'s active template name, as above',
    'tpl_offcanvas_menu.php  $display_limit' => 'core\'s zen_get_new_date_range()',
    'tpl_offcanvas_menu.php  $sql' => 'EZ-Pages query with language cast',
    'tpl_offcanvas_menu.php  $where_clause' => 'fixed status conditions',
    "tpl_offcanvas_menu.php  (int)\$_SESSION['languages_id']" => 'cast',
    'tpl_categories.php  $display_limit' => 'core\'s zen_get_new_date_range()',
    'tpl_zca_banner_carousel.php  $sql' => 'banner groups from core\'s zen_build_banners_group(), which escapes them',
    'tpl_attributes_qty_prices.php  $sql' => 'products_id and language cast; options_id read from the database',
    'tpl_coupon_help.php  $sql' => 'coupon and language bound as integers (bindVars)',
    "tpl_coupon_help.php  \$next_restriction['category_id']" => 'read from the database',
    "tpl_coupon_help.php  (int)\$_SESSION['languages_id']" => 'cast',
    'tpl_shopping_cart.php  $gv_query' => 'customer_id cast (int)',
    'tpl_index_categories.php  SQL_SHOW_PRODUCT_INFO_CATEGORY' => 'core\'s fixed query constant',
    'tpl_index_default.php  SQL_SHOW_PRODUCT_INFO_MAIN' => 'core\'s fixed query constant',
    'tpl_index_product_list.php  $check_for_alpha' => 'core\'s listing query, same as core',
    'tpl_index_product_list.php  $cPath' => 'core rebuilds $cPath from integers (zen_parse_category_path) before templates run; same line as core',
    'tpl_index_product_list.php  SQL_SHOW_PRODUCT_INFO_LISTING_BELOW' => 'core\'s fixed query constant',
    'tpl_index_product_list.php  SQL_SHOW_PRODUCT_INFO_MISSING' => 'core\'s fixed query constant',
    'tpl_index_slider.php  $bs4_slider_banner_group' => 'admin setting, zen_db_input()d before the queries',
    'tpl_product_info_noproduct.php  SQL_SHOW_PRODUCT_INFO_MISSING' => 'core\'s fixed query constant',
    'tpl_shopping_cart_default.php  SQL_SHOW_SHOPPING_CART_EMPTY' => 'core\'s fixed query constant',
    "tpl_site_map_default.php  (int)\$_SESSION['languages_id']" => 'cast',
    'ScriptedInstaller.php  $cgi' => 'the group id from core\'s getOrCreateConfigGroupId() (an int parameter)',
    'ScriptedInstaller.php  $suffix' => 'from the literal list [\'Settings\', \'Colors\']',
    'ScriptedInstaller.php  $sql' => 'the literal settings INSERT; its version is zen_db_input()d',
    'ScriptedInstaller.php  $template_version' => 'the plugin\'s own folder name (v1.0.3) minus the v, zen_db_input()d',
    'ScriptedInstaller.php  $key' => 'keys of the installer\'s own literal arrays',
    'ScriptedInstaller.php  $sort_order' => 'values of the installer\'s own literal array',
    'ScriptedInstaller.php  $default_color' => 'a hex color from the generated scheme constants',
    'ScriptedInstaller.php  $description' => '"Default: " plus that hex color',
    "ScriptedInstaller.php  \$values['configuration_title']" => 'titles from the installer\'s own literal array',
    "ScriptedInstaller.php  \$values['sort_order']" => 'sort orders from the installer\'s own literal array',
    'ScriptedInstaller.php  BS5T_COLORS_CURRENT_VERSION' => 'a constant',
]));
report('DB_PREFIX only where it is stripped for the "Install SQL Patches" text', accept(bs5t_hits($php, '~DB_PREFIX~'), [
    'auto.bootstrap5_template_admin.php' => 'builds SQL for an admin to paste into Install SQL Patches, which adds the prefix itself',
]));

section('off-site assets');
// The storefront loads Bootstrap, Font Awesome and jQuery from public CDNs, as the template
// it was forked from did. Every one must be pinned to an exact version with Subresource
// Integrity, from one of these hosts.
$cdnHosts = ['cdn.jsdelivr.net', 'cdnjs.cloudflare.com', 'code.jquery.com'];
$offsite = bs5t_hits(array_merge($php, $js, $css), '~(src|href)\s*=\s*[\'"]https?://(?!validator\.w3\.org)|[\'"]link[\'"]\s*=>\s*[\'"]https?://|url\(\s*[\'"]?https?://|@import~');
$unpinned = [];
foreach ($offsite as $h) {
    if (preg_match('~https?://([^/\'"]+)~', $h, $m) !== 1 || !in_array($m[1], $cdnHosts, true)) {
        $unpinned[] = 'host not allowed: ' . $h;
    }
}
report('off-site assets come only from ' . implode(', ', $cdnHosts), $unpinned);
$header = file_get_contents($PLUGIN . '/catalog/includes/templates/bootstrap5_template/common/html_header.php');
preg_match_all("~'link' => '(https://[^']+)',\s*'integrity' => '(sha(256|384|512)-[A-Za-z0-9+/=]+)'~", $header, $pairs, PREG_SET_ORDER);
$links = preg_match_all("~'link' => 'https://~", $header);
check("every storefront CDN asset in html_header.php has an integrity hash ($links links, " . count($pairs) . ' hashed)', $links > 0 && $links === count($pairs));
check('every storefront CDN URL names an exact version', array_filter($pairs, static fn($p) => preg_match('~[@/-]\d+\.\d+\.\d+[/.]~', $p[1]) !== 1) === []);
check('the link and script tags carry integrity and crossorigin', substr_count($header, 'integrity="<?= $load[\'integrity\'] ?>" crossorigin="anonymous"') >= 3);
$colors = file_get_contents($PLUGIN . '/admin/bs5t_colors.php');
check('the admin color tool\'s CDN script carries integrity and crossorigin', preg_match('~<script src="https://cdnjs\.cloudflare\.com/[^"]+" integrity="sha512-[^"]+" crossorigin="anonymous"~', $colors) === 1);

section('direct-access guards');
$noGuard = [];
foreach ($php as $p) {
    $r = bs5t_rel($p);
    if (preg_match('~^(manifest\.php|Installer/|.*languages/|.*templates/)~', $r) === 1) {
        continue;
    }
    if (strpos(implode('', array_slice(file($p), 0, 40)), "if (!defined('IS_ADMIN_FLAG')") === false) {
        $noGuard[] = $r;
    }
}
report('every included file outside manifest / Installer / languages / templates is guarded', $noGuard);

section('file integrity');
// An emptied file still lints clean; a scripted edit that fails can leave one behind.
report('no empty or near-empty file', array_values(array_map('bs5t_rel', array_filter($files, static fn($p) => filesize($p) < 40))));

section('Plugins Library rules');
report('no spaces in file or folder names', array_values(array_filter(array_map('bs5t_rel', $files), static fn($r) => strpos($r, ' ') !== false)));
// The One-Page Checkout support files carry lat9's own notice ("provided under GPL 2.0
// license by lat9"). John, 2026-11-11: those files keep a GPL v2 @license line so each file
// states one license; everything else carries the plugin's own GPL v2 line.
$isOpc = static fn($p) => strpos(file_get_contents($p), 'provided under GPL 2.0 license by lat9') !== false;
$opc = array_values(array_filter($php, $isOpc));
check('exactly 21 One-Page Checkout files carry lat9\'s GPL 2.0 notice (' . count($opc) . ')', count($opc) === 21);
report('each of those keeps a single GPL v2 @license line and no v3 one', array_values(array_map('bs5t_rel', array_filter($opc, static fn($p) => preg_match_all('~@license[^\n]*gpl-2\.0~', file_get_contents($p)) !== 1 || strpos(file_get_contents($p), 'gpl-3.0') !== false))));
report('every other PHP file carries the GPL v2 license line', array_values(array_map('bs5t_rel', array_filter($php, static fn($p) => !$isOpc($p) && strpos(file_get_contents($p), '@license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0') === false))));
report('no @license line names GPL v3', array_values(array_map('bs5t_rel', array_filter($files, static fn($p) => preg_match('~@license[^\n]*(gpl-3\.0|v3\.0|V3\.0|License v3)~', file_get_contents($p)) === 1))));
report('no zen-cart.com license URL (it 404s)', array_values(array_map('bs5t_rel', array_filter($files, static fn($p) => strpos(file_get_contents($p), 'zen-cart.com/license') !== false))));
check('no donation solicitation outside the README\'s Donations section', preg_match('~donat(e|ion)|paypal\.me|buy me a coffee~i', preg_replace('~\n## Donations\n.*?(?=\n## )~s', '', implode('', array_map('file_get_contents', $files)))) === 0);
check('no closing ?> at the end of a PHP file (templates excepted)', array_filter($php, static fn($p) => strpos($p, '/templates/') === false && preg_match('~\?>\s*$~', file_get_contents($p)) === 1) === []);
check('README.md exists in the plugin, and no readme.html (it was served publicly from zc_plugins/)',
    is_file($PLUGIN . '/README.md') && !is_file($PLUGIN . '/readme.html'));

section('the admin ReadMe page');
// The one page that reads a file and echoes a variable. What it reads and echoes is pinned
// here, so a change to either fails the scan.
$readmePageSrc = (string)file_get_contents($PLUGIN . '/admin/bootstrap5_template_readme.php');
check('it reads only its own README.md (one fixed local path, nothing from the request)',
    substr_count($readmePageSrc, 'file_get_contents(') === 1
    && strpos($readmePageSrc, '$bs5tReadmeFile = dirname(__DIR__) . \'/README.md\';') !== false
    && strpos($readmePageSrc, 'file_get_contents($bs5tReadmeFile)') !== false
    && preg_match('~\$_(GET|POST|REQUEST|COOKIE|SERVER|FILES)~', $readmePageSrc) === 0);
check('it echoes only the escape-first Markdown render',
    substr_count($readmePageSrc, 'echo ') === 1 && strpos($readmePageSrc, '<?php echo $bs5tReadmeHtml; ?>') !== false
    && strpos($readmePageSrc, '$text = htmlspecialchars((string)$text, ENT_QUOTES, \'UTF-8\');') !== false);
check('it is behind the admin login and superusers only',
    strpos($readmePageSrc, "require 'includes/application_top.php';") !== false
    && strpos($readmePageSrc, "if (!function_exists('zen_is_superuser') || !zen_is_superuser()) {") !== false);

section('catalog/vendor/: the libraries exactly as published');
// Pinned 2026-11-29 from code.jquery.com, cdn.jsdelivr.net and cdnjs (the fonts were the same
// bytes on jsDelivr's @fortawesome/fontawesome-free@7.3.1). A new library version means new
// pins here, new integrity hashes in html_header.php and new prefixes in bs5t_library_link().
$pinned = [
    'bootstrap-5.3.8/LICENSE' => '4620c84ad5ce8602ff65640ed6b7c8b78ebb9e036584f0ebc1ccc88206a4bb51',
    'bootstrap-5.3.8/css/bootstrap.min.css' => 'd85327d99c7a3ee1f9b5d0500d1370acea3ad2db39c163c2f51f232baedbdede',
    'bootstrap-5.3.8/js/bootstrap.bundle.min.js' => 'e4fd49181388c48ec5040bd3fe66f57c29c8e67fcd8502b3354b96ec7ab47cc7',
    'fontawesome-7.3.1/LICENSE.txt' => '20c6f40715a567c97b80f6944beb8bb325835cab47ea7dcab89ee3b8e077eced',
    'fontawesome-7.3.1/css/brands.min.css' => 'a0cb780acb8abde232376e88205124fb6a9992c24f73fcdba8e5cdfc9e98c07f',
    'fontawesome-7.3.1/css/fontawesome.min.css' => '405bfb2a5312e363b88650a68ed90b6c06c41d5cfa3cbf5c68251cafafb3c078',
    'fontawesome-7.3.1/css/solid.min.css' => '01219b97103029774a3e8cb1b22803490beec1df828895dfd9c5fd0d4798da25',
    'fontawesome-7.3.1/webfonts/fa-brands-400.woff2' => 'ff66d1cfb67dbe3da432bbe36572cabfa4eef0e591303c2cba111474ba1d15bc',
    'fontawesome-7.3.1/webfonts/fa-solid-900.woff2' => '24e5fae26b41c08b2df81c91669f5aaae71d81a84a4713fc56b5c621b78dd456',
    'jquery/LICENSE.txt' => 'd4db9ebe6f29f5168eac45ad713f055623ac5d0dcd5ba92da23d650ae012020d',
    'jquery/jquery-3.7.1.min.js' => 'fc9a93dd241f6b045cbff0481cf4e1901becd0e12fb45166a8f17f95823f0b1a',
];
$found = [];
foreach ($vendorFiles as $p) {
    $found[substr(bs5t_rel($p), strlen('catalog/vendor/'))] = hash_file('sha256', $p);
}
ksort($found);
report('every vendor file is a pinned, published file, and nothing else is there',
    array_keys(array_diff_assoc($found, $pinned) + array_diff_key($pinned, $found)));
$header = (string)file_get_contents($PLUGIN . '/catalog/includes/templates/bootstrap5_template/common/html_header.php');
preg_match_all("~'link' => '([^']+)',\s*'integrity' => '(sha(256|384|512))-([^']+)'~", $header, $libs, PREG_SET_ORDER);
$mismatch = [];
$fnSrc = (string)file_get_contents($PLUGIN . '/catalog/includes/functions/bs5t_functions.php');
preg_match_all("~'(https://[^']+)' => '([^']+/)'~", $fnSrc, $prefixes, PREG_SET_ORDER);
foreach ($libs as $lib) {
    $local = null;
    foreach ($prefixes as $pre) {
        if (strpos($lib[1], $pre[1]) === 0) {
            $local = $pre[2] . substr($lib[1], strlen($pre[1]));
        }
    }
    $file = $PLUGIN . '/catalog/vendor/' . $local;
    if ($local === null || !is_file($file) || base64_encode(hash_file($lib[2], $file, true)) !== $lib[4]) {
        $mismatch[] = $lib[1];
    }
}
check('all 6 libraries html_header.php loads have a local copy with the same integrity hash', count($libs) === 6 && $mismatch === []);
report('...and none is missing or different', $mismatch);

bs5t_done('security scan clean');
