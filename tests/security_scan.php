<?php
/**
 * The checks a Plugins Library reviewer runs, run first (see the security-scan rule in the
 * release workflow). Every pattern that is accepted carries its reason here, so a NEW hit
 * fails the scan and an old one stays explained.
 */

require __DIR__ . '/_bootstrap.php';

$PLUGIN = bs5t_plugin_dir();
$files = bs5t_files();
$php = array_values(array_filter($files, static fn($p) => substr($p, -4) === '.php'));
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
report('every PHP file carries a GPL license line', array_values(array_map('bs5t_rel', array_filter($php, static fn($p) => preg_match('~GNU (General )?Public License~i', file_get_contents($p)) !== 1))));
report('no zen-cart.com license URL (it 404s)', array_values(array_map('bs5t_rel', array_filter($files, static fn($p) => strpos(file_get_contents($p), 'zen-cart.com/license') !== false))));
check('no donation solicitation', preg_match('~donat(e|ion)|paypal\.me|buy me a coffee~i', implode('', array_map('file_get_contents', $files))) === 0);
check('no closing ?> at the end of a PHP file (templates excepted)', array_filter($php, static fn($p) => strpos($p, '/templates/') === false && preg_match('~\?>\s*$~', file_get_contents($p)) === 1) === []);
check('readme.html exists in the plugin', is_file($PLUGIN . '/readme.html'));

bs5t_done('security scan clean');
