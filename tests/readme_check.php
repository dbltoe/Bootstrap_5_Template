<?php
/**
 * README.md, the admin ReadMe page that shows it, the docs, and the release package
 * (dist/ and the zip).
 *
 * README.md is Markdown, kept in the plugin folder and at the repository root
 * (byte-identical). It isn't a public file: the ReadMe button in Plugin Manager opens it
 * through admin/bootstrap5_template_readme.php, behind the admin login, for superusers
 * only (zencart/zencart#8031). It's also the only documentation most store owners read.
 */

require __DIR__ . '/_bootstrap.php';

$PLUGIN = bs5t_plugin_dir();
$ROOT = bs5t_root();
$version = basename($PLUGIN);
$bare = ltrim($version, 'v');
$readme = (string)file_get_contents($PLUGIN . '/README.md');

section('README.md, in two places');
check('README.md is in the plugin', is_file($PLUGIN . '/README.md'));
check('no readme.html anywhere (it was served publicly from zc_plugins/)',
    !is_file($PLUGIN . '/readme.html') && !is_file($ROOT . '/readme.html'));
check('the repository-root README.md is byte-identical to the plugin\'s',
    is_file($ROOT . '/README.md') && hash_file('sha256', $ROOT . '/README.md') === hash_file('sha256', $PLUGIN . '/README.md'));
$readmeLines = explode("\n", $readme);
check('it opens with the title, then the version line in the agreed shape',
    $readmeLines[0] === '# Bootstrap 5 Plugin Template' && $readmeLines[1] === ''
    && $readmeLines[2] === "Version $bare · Zen Cart 3.0.0 · PHP 8.3 through 8.5 · GPL v3 · by My Zen Cart Host (dbltoe)");
check("Template Selection's name in it is this version's ($bare)", strpos($readme, "**Bootstrap 5 Plugin Template (Version $bare)**") !== false);
preg_match_all('~zc_plugins/Bootstrap5Template/(v[0-9.]+)~', $readme, $quoted);
check('any version folder it quotes is this one', array_diff(array_unique($quoted[1]), [$version]) === []);
check('LF line endings, one trailing newline', strpos($readme, "\r") === false && substr($readme, -1) === "\n" && substr($readme, -2) !== "\n\n");
check('it tells a superuser where the guide opens from',
    strpos($readme, "Once it's installed, a superuser can open this guide from the **ReadMe** button in Plugin Manager.") !== false);
check('it ends with Changelog, then License: GPL version 3, the GNU URL, the copyright sentence',
    preg_match('~\n## Changelog\n\nSee `CHANGELOG\.md`\. [^\n]*' . preg_quote("Version $bare", '~') . '[^\n]*\n\n## License\n\nBootstrap 5 Plugin Template is free software under the GNU General Public License, version 3 \(https://www\.gnu\.org/licenses/gpl-3\.0\.html\); the full text is in `LICENSE`\. Copyright © 2026 My Zen Cart Host \(dbltoe\)\.\n$~', $readme) === 1);
check('no GPL v2 left in it', preg_match('~GPL v2|GPL-2|gpl-2\.0|License v2|version 2\b~i', $readme) === 0);
check('no credit or history sentence in it (ZCA Bootstrap is named only as a template it installs beside)',
    preg_match('~fork|thank|rbarbour|drbyte|zcadditions|vinosdefrutas|credit~i', $readme) === 0);

section('only the Markdown the admin page renders');
// Outside code blocks and `code` spans: no raw HTML, no [text](url) links, no images, no
// nested lists, no heading deeper than ###.
$prose = preg_replace('~`[^`\n]+`~', '', preg_replace('~^```.*?^```~ms', '', $readme));
check('code fences are balanced', preg_match_all('~^```~m', $readme) % 2 === 0);
check('no raw HTML', preg_match('~<[a-z/!][^>\n]*>~i', $prose) === 0);
check('no [text](url) links or images', preg_match('~!?\[[^\]\n]*\]\([^)\n]*\)~', $prose) === 0);
check('no nested lists', preg_match('~^[ \t]+(-|\d+\.)\s~m', $prose) === 0);
check('no heading deeper than ###', preg_match('~^#{4,}\s~m', $prose) === 0);
check('one # title and at least 15 ## sections', preg_match_all('~^# ~m', $prose) === 1 && preg_match_all('~^## ~m', $prose) >= 15);
preg_match_all('~^## (.+)$~m', $prose, $h2);
check('section names are unique', count($h2[1]) === count(array_unique($h2[1])));
$badRows = [];
foreach (preg_split('~\n{2,}~', $prose) as $blockText) {
    if ($blockText === '' || $blockText[0] !== '|') {
        continue;
    }
    $counts = array_map(static fn($row) => count(preg_split('~(?<!\\\\)\|~', trim($row, '|'))), explode("\n", trim($blockText)));
    if (count(array_unique($counts)) !== 1) {
        $badRows[] = substr($blockText, 0, 60);
    }
}
report('every table row has as many cells as its heading (the old readme\'s rowspans are written out)', $badRows);

section('the admin ReadMe page');
$pageFile = $PLUGIN . '/admin/bootstrap5_template_readme.php';
$page = (string)file_get_contents($pageFile);
$made = tempnam(sys_get_temp_dir(), 'bs5t');
$generator = 'F:/Module License_ReadMe/tools/make_readme_page.php';
if (is_file($generator)) {
    shell_exec(escapeshellarg(PHP_BINARY) . ' -n ' . escapeshellarg($generator) . ' ' . escapeshellarg($made)
        . ' ' . escapeshellarg('Bootstrap 5 Plugin Template') . ' Bootstrap5Template bootstrap5_template bs5t');
    check('it is the generator\'s output, unedited', hash_file('sha256', $made) === hash('sha256', $page));
} else {
    echo "  --    generator not on this machine; the page is checked by its content only\n";
}
unlink($made);
$guard = strpos($page, "if (!defined('IS_ADMIN_FLAG'))");
$top = strpos($page, "require 'includes/application_top.php';");
$super = strpos($page, "if (!function_exists('zen_is_superuser') || !zen_is_superuser()) {");
$firstOut = strpos($page, "header('Content-Type");
check('404 guard, then application_top (the login check), then superusers only, all before any output',
    $guard !== false && $top !== false && $super !== false && $firstOut !== false && $guard < $top && $top < $super && $super < $firstOut
    && strpos($page, 'FILENAME_DENIED') !== false);
foreach ([
    'HTML' => "header('Content-Type: text/html; charset=utf-8');",
    'nosniff' => "header('X-Content-Type-Options: nosniff');",
    'no framing' => "header('X-Frame-Options: DENY');",
    'a CSP with no scripts, no framing, sandboxed' => "header(\"Content-Security-Policy: default-src 'none'; style-src 'unsafe-inline'; frame-ancestors 'none'; base-uri 'none'; form-action 'none'; sandbox allow-popups allow-popups-to-escape-sandbox\");",
    'no referrer' => "header('Referrer-Policy: no-referrer');",
    'no caching' => "header('Cache-Control: no-store, private');",
] as $what => $line) {
    check("it sends $what", strpos($page, $line) !== false);
}
check('it reads only the plugin\'s own README.md', strpos($page, "dirname(__DIR__) . '/README.md'") !== false && substr_count($page, 'file_get_contents(') === 1);
check('it outputs only the escaped Markdown render',
    substr_count($page, 'echo ') === 1 && strpos($page, '<?php echo $bs5tReadmeHtml; ?>') !== false);
check('it has no script and loads nothing', stripos($page, '<script') === false && preg_match('~<(link|img|iframe|object|embed|form)\b|\ssrc\s*=|@import|url\(~i', $page) === 0);
check('it takes nothing from the request', preg_match('~\$_(GET|POST|REQUEST|COOKIE|SERVER|FILES)~', $page) === 0);
check('its functions carry the plugin\'s prefix and are declared once, guarded',
    preg_match_all('~^\s*function (\w+)\(~m', $page, $fns) === 2 && $fns[1] === ['bs5t_markdown_html', 'bs5t_markdown_inline']
    && strpos($page, "if (!function_exists('bs5t_markdown_html')) {") !== false);
$elsewhere = [];
foreach (bs5t_files() as $f) {
    if (substr($f, -4) === '.php' && $f !== str_replace('\\', '/', $pageFile) && preg_match('~function bs5t_markdown_(html|inline)\b~', file_get_contents($f)) === 1) {
        $elsewhere[] = bs5t_rel($f);
    }
}
report('no other plugin file declares those functions', $elsewhere);

// The renderer itself: lift the two functions out of the page and run them.
$a = strpos($page, "if (!function_exists('bs5t_markdown_html'))");
$b = strpos($page, '$bs5tReadmeFile');
eval(substr($page, $a, $b - $a));
$html = bs5t_markdown_html($readme);
check('the guide renders with its headings', substr_count($html, '<h2>') === preg_match_all('~^## ~m', $prose) && substr_count($html, '<h1>') === 1);
check('the settings render as a table', strpos($html, '<th>Setting</th>') !== false && strpos($html, '<td>Header Container Type</td>') !== false);
preg_match_all('~^<tr><td>.*</td></tr>$~m', $html, $tableRows);
$cellCounts = array_count_values(array_map(static fn($row) => substr_count($row, '<td>'), $tableRows[0]));
ksort($cellCounts);
check('both tables render, every row complete (25 settings of 3 cells, 6 troubleshooting rows of 2)',
    substr_count($html, '<table>') === 2 && $cellCounts === [2 => 6, 3 => 25]);
check('the code samples render as blocks', substr_count($html, '<pre><code>') === 2 && strpos($html, '&#039;baseTemplate&#039; =&gt; &#039;bootstrap5_template&#039;,') !== false);
check('the lists render', substr_count($html, '<ol>') === 1 && substr_count($html, '<ul>') >= 4);
check('the note renders as a quote', substr_count($html, '<blockquote>') === 1);
check('no Markdown is left unrendered', preg_match('~\*\*|(?<![\w/])`|^\s*[-|#>] ~m', preg_replace('~<pre><code>.*?</code></pre>~s', '', $html)) === 0);
check('nothing in the render but the tags the renderer makes',
    preg_match('~<(?!/?(h[1-3]|p|ul|ol|li|blockquote|pre|code|table|tr|th|td|strong|em|a)[ >])~', $html) === 0);
check('every link opens in a new window with no opener or referrer',
    preg_match_all('~<a ~', $html) >= 2 && preg_match_all('~<a ~', $html) === preg_match_all('~<a href="https?://[^"]+" target="_blank" rel="noopener noreferrer">~', $html));
$evil = bs5t_markdown_html("# <script>alert(1)</script>\n\n<img src=x onerror=alert(1)> [x](javascript:alert(1))\n\n| <b>a</b> | `<i>` |\n| --- | --- |\n| \"onmouseover=\"x | javascript:alert(1) |\n\n```\n</code></pre><script>x</script>\n```\n");
check('markup in the file comes out escaped, never live',
    stripos($evil, '<script') === false && stripos($evil, '<img') === false && stripos($evil, '<b>') === false
    && stripos($evil, '<i>') === false && strpos($evil, 'href="javascript') === false && strpos($evil, '"onmouseover') === false);

section('the subjects a store owner looks for');
foreach ([
    'installing through Plugin Manager' => 'Modules > Plugin Manager',
    'choosing the template' => 'Tools > Template Selection',
    'the Layout Boxes Controller step' => 'Tools > Layout Boxes Controller',
    'the header search box' => 'search_header.php',
    'the recommended-settings notice' => 'Install SQL Patches',
    'the colors tool' => 'Tools > Bootstrap 5 Colors',
    'the AAA palette' => 'WCAG AAA',
    'the CDN hosts' => 'cdn.jsdelivr.net, cdnjs.cloudflare.com and code.jquery.com',
    'a Content-Security-Policy' => 'Content-Security-Policy',
    'One-Page Checkout' => 'One-Page Checkout',
    'Bootstrap 4 markup from plugins' => 'stylesheet_bs5t_bs4compat.css',
    'living beside ZCA Bootstrap' => '## Alongside the ZCA Bootstrap template',
    'child templates' => "'baseTemplate' => 'bootstrap5_template'",
    'stylesheet order in a child' => 'alphabetical order',
    'uninstall is refused while in use' => 'refuses to uninstall the template while it',
    'upgrading' => '## Upgrading',
    'uninstalling' => '## Uninstalling',
    'troubleshooting' => '## Troubleshooting',
    'support' => 'https://myzencartzone.com',
    'the other docs in the download' => '`docs/INSTALL.md`, `docs/CONFIGURATION.md`, `docs/CUSTOMIZING.md` and `docs/COMPATIBILITY.md`',
] as $label => $needle) {
    check("it covers $label", strpos($readme, $needle) !== false);
}

section('the readme agrees with the plugin');
$installer = file_get_contents($PLUGIN . '/Installer/ScriptedInstaller.php');
$a = strpos($installer, 'protected function installTemplateSettings');
$b = strpos($installer, 'protected function installColorSettings');
preg_match_all("/\\('([^']*)', '(BS5T_[A-Z0-9_]+)', '([^']*)'/", substr($installer, $a, $b - $a), $settings, PREG_SET_ORDER);
// Each setting key => the label the readme's Configuration table uses for it (several
// settings share one grouped row).
$rows = [
    'BS5T_BOOTSTRAP_VERSION' => null,   // read-only, not a setting to explain
    'BS5T_HEADER_CONTAINER' => 'Header Container Type',
    'BS5T_MAIN_CONTAINER' => 'Main Content Container Type',
    'BS5T_FOOTER_CONTAINER' => 'Footer Container Type',
    'BS5T_COLUMN_LEFT_LAYOUT' => 'Responsive Left Column Width',
    'BS5T_COLUMN_CENTER_LAYOUT' => 'Responsive Center Column Width',
    'BS5T_COLUMN_RIGHT_LAYOUT' => 'Responsive Right Column Width',
    'BS5T_FLOAT_ADD_SELECTED' => 'Float the Add Selected to Cart Button?',
    'BS5T_ACTIVATE_BANNER_ONE_CAROUSEL' => 'Enable Header Position 1–3 / Footer Position 1–3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_TWO_CAROUSEL' => 'Enable Header Position 1–3 / Footer Position 1–3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_THREE_CAROUSEL' => 'Enable Header Position 1–3 / Footer Position 1–3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_FOUR_CAROUSEL' => 'Enable Header Position 1–3 / Footer Position 1–3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_FIVE_CAROUSEL' => 'Enable Header Position 1–3 / Footer Position 1–3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_SIX_CAROUSEL' => 'Enable Header Position 1–3 / Footer Position 1–3 Carousel Feature',
    'BS5T_PRODUCT_INFO_SHOW_BOOTSTRAP_MODAL_POPUPS' => 'Enable Bootstrap Modal Image Popups',
    'BS5T_PRODUCT_INFO_SHOW_BOOTSTRAP_MODAL_SLIDE' => 'Use Bootstrap Additional Image Carousel',
    'BS5T_PRODUCT_INFO_SHOW_MANUFACTURER_BOX' => 'Display the Manufacturer Box on Product Pages',
    'BS5T_PRODUCT_INFO_SHOW_NOTIFICATIONS_BOX' => 'Display the Notifications Box on Product Pages',
    'BS5T_PRICING_LOCATION' => 'Product Info Pricing Location',
    'BS5T_SIDEBOXES_DISPLAY_CAROUSEL' => 'Sideboxes as Carousels',
    'BS5T_SIDEBOXES_FADE_CAROUSEL' => 'Sideboxes Carousels to Fade',
    'BS5T_REVIEWS_SIDEBOX_HIDE_EMPTY' => 'Reviews Sidebox: Hide Without Reviews?',
    'BS5T_FEATURED_CENTERBOX_CAROUSEL' => 'Featured Centerbox as Carousel?',
    'BS5T_NEW_CENTERBOX_CAROUSEL' => 'New Centerbox as Carousel?',
    'BS5T_SPECIALS_CENTERBOX_CAROUSEL' => 'Specials Centerbox as Carousel?',
    'BS5T_AJAX_SEARCH_ENABLE' => 'Enable AJAX Search?',
    'BS5T_AJAX_SEARCH_RESULTS_PER_PAGE' => 'AJAX Search: Max Results',
    'BS5T_AJAX_SEARCH_IMAGE_WIDTH' => 'AJAX Search: Image Width / Image Height',
    'BS5T_AJAX_SEARCH_IMAGE_HEIGHT' => 'AJAX Search: Image Width / Image Height',
    'BS5T_AJAX_SEARCH_INC_DESC' => 'AJAX Search: Include Descriptions?',
    'BS5T_SLIDER_BANNER_GROUP' => 'Home Slider: "Banner Manager" Group',
    'BS5T_SLIDER_WIDTH' => 'Home Slider: Image Width / Image Height',
    'BS5T_SLIDER_HEIGHT' => 'Home Slider: Image Width / Image Height',
];
$undocumented = [];
foreach ($settings as $s) {
    if (!array_key_exists($s[2], $rows)) {
        $undocumented[] = $s[2] . ' (new setting: add it to the readme and to this map)';
    } elseif ($rows[$s[2]] !== null && strpos($readme, "\n| " . $rows[$s[2]] . ' | ') === false) {
        $undocumented[] = $s[2] . ' (row "' . $rows[$s[2]] . '" not in the readme)';
    }
}
check('the installer\'s settings (' . count($settings) . ') all have a Configuration row' . ($undocumented ? ":\n            " . implode("\n            ", $undocumented) : ''), count($settings) >= 30 && $undocumented === []);
preg_match_all("~^\s*'(BS5T_[A-Z0-9_]+)' => \[~m", $installer, $colorKeys);
check('the color count the readme gives (129) is the installer\'s', strpos($readme, 'all 129 of the template\'s colors') !== false && count(array_unique($colorKeys[1])) === 129);

section('American spelling');
$texts = [
    'the plugin\'s README.md' => $readme,
    'changelog.txt' => file_get_contents($PLUGIN . '/changelog.txt'),
    'manifest' => file_get_contents($PLUGIN . '/manifest.php'),
    'catalog language file' => file_get_contents($PLUGIN . '/catalog/includes/languages/english/extra_definitions/bootstrap5_template/lang.bs5t_common.php'),
    'admin language files' => file_get_contents($PLUGIN . '/admin/includes/languages/english/lang.bs5t_colors.php')
        . file_get_contents($PLUGIN . '/admin/includes/languages/english/extra_definitions/lang.bs5t_messages.php'),
];
foreach (['README.md', 'CHANGELOG.md', 'LICENSE', 'docs/INSTALL.md', 'docs/CONFIGURATION.md', 'docs/CUSTOMIZING.md', 'docs/COMPATIBILITY.md'] as $doc) {
    $texts[$doc] = file_get_contents($ROOT . '/' . $doc);
}
$british = ['colour', 'centre', 'organis', 'customis', 'recognis', 'behaviour', 'licence', 'catalogue', 'grey', 'cancelled', 'acknowledgement', 'favourite'];
foreach ($texts as $label => $body) {
    $hits = [];
    foreach ($british as $word) {
        if (preg_match('~\b' . $word . '~i', $body) === 1) {
            $hits[] = $word;
        }
    }
    check("$label uses American spelling" . ($hits ? ': ' . implode(', ', $hits) : ''), $hits === []);
}
check('LICENSE is the complete GPL v3 text, the canonical gnu.org copy (Zen Cart wants the full license shipped)',
    md5(str_replace(chr(13), '', $texts['LICENSE'])) === '1ebbd3e34237af26da5dc08a4e440464' && strpos($texts['LICENSE'], 'Version 3, 29 June 2007') !== false);
check('CHANGELOG.md leads with this version', preg_match('~^## \[([0-9.]+)\]~m', $texts['CHANGELOG.md'], $lead) === 1 && $lead[1] === $bare);
check('changelog.txt leads with this version', preg_match('~^(v[0-9.]+)$~m', $texts['changelog.txt'], $lead) === 1 && $lead[1] === $version);
check('both changelogs name the license change and the README.md change for this version',
    preg_match('~## \[' . preg_quote($bare, '~') . '\][^\n]*\n\n- \*\*License: GNU General Public License, version 3\*\* \(was version 2\)\.\n- \*\*readme\.html is replaced by README\.md\.\*\*~', $texts['CHANGELOG.md']) === 1
    && preg_match('~^' . preg_quote($version, '~') . '\n-+\n[^\n]*\n\n- License: GNU General Public License, version 3 \(was version 2\)\.\n- readme\.html is replaced by README\.md\.~m', $texts['changelog.txt']) === 1);

section('the docs agree on the version, the license and the readme');
foreach (['docs/INSTALL.md', 'docs/CONFIGURATION.md', 'docs/CUSTOMIZING.md', 'docs/COMPATIBILITY.md', 'docs/PLUGIN_LIBRARY_LISTING.md', 'docs/SUPPORT_THREAD.md'] as $doc) {
    $text = (string)file_get_contents($ROOT . '/' . $doc);
    preg_match_all('~Bootstrap5Template/(v[0-9.]+)~', $text, $m);
    check("$doc quotes only $version, no readme.html, no GPL v2",
        array_diff(array_unique($m[1]), [$version]) === [] && stripos($text, 'readme.html') === false
        && preg_match('~GPL v2|GPL-2|gpl-2\.0|License v2~i', $text) === 0);
}
foreach (['docs/PLUGIN_LIBRARY_LISTING.md', 'docs/SUPPORT_THREAD.md'] as $doc) {
    check("$doc carries no credit or history sentence", preg_match('~fork|thanks|rbarbour|drbyte~i', (string)file_get_contents($ROOT . '/' . $doc)) === 0);
}

section('the release package');
$name = 'bootstrap5_template_' . $version;
$dist = $ROOT . '/dist/' . $name;
if (!is_dir($dist)) {
    echo "  --    no dist/$name yet (tools/build_package.ps1 builds it); package checks skipped\n";
} else {
    check('dist README.md at the package root is byte-identical to the plugin\'s', is_file("$dist/README.md")
        && hash_file('sha256', "$dist/README.md") === hash_file('sha256', $PLUGIN . '/README.md'));
    check('the package has no readme.html', !is_file("$dist/readme.html") && !is_file("$dist/zc_plugins/Bootstrap5Template/$version/readme.html"));
    foreach (['LICENSE', 'CHANGELOG.md', 'docs/INSTALL.md', 'docs/CONFIGURATION.md', 'docs/CUSTOMIZING.md', 'docs/COMPATIBILITY.md'] as $f) {
        check("the package carries the current $f", is_file("$dist/$f") && hash_file('sha256', "$dist/$f") === hash_file('sha256', "$ROOT/$f"));
    }
    $stale = [];
    foreach (bs5t_files() as $f) {
        $copy = $dist . '/zc_plugins/Bootstrap5Template/' . $version . '/' . bs5t_rel($f);
        if (!is_file($copy) || hash_file('sha256', $copy) !== hash_file('sha256', $f)) {
            $stale[] = bs5t_rel($f);
        }
    }
    report('dist/ matches the source (rebuild with tools/build_package.ps1)', $stale);
    $extra = array_values(array_filter(array_map(static fn($p) => substr(str_replace('\\', '/', $p), strlen($dist) + 1),
        iterator_to_array(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dist, FilesystemIterator::SKIP_DOTS)), false)),
        static fn($r) => preg_match('~^(README\.md|CHANGELOG\.md|LICENSE|docs/(INSTALL|CONFIGURATION|CUSTOMIZING|COMPATIBILITY)\.md|zc_plugins/Bootstrap5Template/' . preg_quote($version, '~') . '/.+)$~', $r) !== 1));
    report('nothing else in the package (no tests, tools, .git)', $extra);
    $zip = $ROOT . "/$name.zip";
    if (is_file($zip) && class_exists('ZipArchive')) {
        $za = new ZipArchive();
        $za->open($zip);
        $count = $za->numFiles;
        $prefixOk = true;
        for ($i = 0; $i < $count; $i++) {
            $prefixOk = $prefixOk && strpos($za->getNameIndex($i), "$name/") === 0;
        }
        $za->close();
        $distCount = iterator_count(new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dist, FilesystemIterator::SKIP_DOTS)));
        check("the zip holds every dist file ($count of $distCount), all under $name/", $count === $distCount && $prefixOk);
    } else {
        echo "  --    zip contents not checked here (no zip, or no zip extension under php -n); build_package.ps1 verifies its entry count\n";
    }
}

bs5t_done('readme, docs and package verified');
