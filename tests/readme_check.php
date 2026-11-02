<?php
/**
 * readme.html, the docs, and the release package (dist/ and the zip).
 *
 * readme.html is opened from Plugin Manager, served by the web server out of zc_plugins/,
 * so it has to stand alone. It's also the only documentation most store owners read.
 */

require __DIR__ . '/_bootstrap.php';

$PLUGIN = bs5t_plugin_dir();
$ROOT = bs5t_root();
$version = basename($PLUGIN);
$bare = ltrim($version, 'v');
$readme = file_get_contents($PLUGIN . '/readme.html');

section('readme.html stands alone');
check('no external stylesheet', preg_match('~<link[^>]+stylesheet~i', $readme) === 0);
check('no script', preg_match('~<script~i', $readme) === 0);
check('nothing loaded from another host (links are fine)', preg_match('~\ssrc\s*=\s*["\']https?://~i', $readme) === 0);
check('no images, so nothing can 404 in the panel', preg_match('~<img~i', $readme) === 0);
check('charset, viewport, language and title', stripos($readme, 'charset="utf-8"') !== false && stripos($readme, 'name="viewport"') !== false
    && preg_match('~<html[^>]+lang=~i', $readme) === 1 && preg_match('~<title>[^<]+</title>~i', $readme) === 1);
check('dark mode keeps its own background', strpos($readme, 'prefers-color-scheme:dark') !== false && strpos($readme, 'background:var(--bg)') !== false);
check("names this version ($bare)", strpos($readme, "Version $bare for Zen Cart 3.0.0") !== false);

section('the readme is navigable');
preg_match_all('~<h2 id="([^"]+)"~', $readme, $h2);
check('every h2 carries an id (' . count($h2[1]) . ')', count($h2[1]) >= 15 && substr_count($readme, '<h2') === count($h2[1]));
preg_match_all('~ id="([^"]+)"~', $readme, $ids);
check('ids are unique', count($ids[1]) === count(array_unique($ids[1])));
preg_match_all('~href="#([^"]+)"~', $readme, $links);
$broken = array_values(array_diff(array_unique($links[1]), $ids[1]));
check('no in-page link points at a missing anchor' . ($broken ? ': ' . implode(', ', $broken) : ''), $broken === []);
preg_match_all('~<nav[^>]*>.*?</nav>~s', $readme, $nav);
preg_match_all('~href="#([^"]+)"~', $nav[0][0] ?? '', $navLinks);
$notListed = array_values(array_diff(array_diff($h2[1], ['contents']), $navLinks[1]));
check('the contents list names every section' . ($notListed ? ': missing ' . implode(', ', $notListed) : ''), $notListed === []);

section('the subjects a store owner looks for');
foreach ([
    'installing through Plugin Manager' => 'Modules &gt; Plugin Manager',
    'choosing the template' => 'Tools &gt; Template Selection',
    'the Layout Boxes Controller step' => 'Tools &gt; Layout Boxes Controller',
    'the header search box' => 'search_header.php',
    'the recommended-settings notice' => 'Install SQL Patches',
    'the colors tool' => 'Tools &gt; Bootstrap 5 Colors',
    'the AAA palette' => 'WCAG AAA',
    'the CDN hosts' => 'cdn.jsdelivr.net, cdnjs.cloudflare.com and code.jquery.com',
    'a Content-Security-Policy' => 'Content-Security-Policy',
    'One-Page Checkout' => 'One-Page Checkout',
    'Bootstrap 4 markup from plugins' => 'stylesheet_bs5t_bs4compat.css',
    'living beside ZCA Bootstrap' => 'Alongside the ZCA Bootstrap template',
    'child templates' => "'baseTemplate' =&gt; 'bootstrap5_template'",
    'stylesheet order in a child' => 'alphabetical order',
    'uninstall is refused while in use' => 'refuses to uninstall the template while it',
    'upgrading' => 'Upgrade',
    'troubleshooting' => 'Troubleshooting',
    'credit to the original authors' => 'rbarbour (zcadditions.com), lat9 (vinosdefrutastropicales.com) and drbyte (zen-cart.com)',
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
    'BS5T_ACTIVATE_BANNER_ONE_CAROUSEL' => 'Enable Header Position 1&ndash;3 / Footer Position 1&ndash;3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_TWO_CAROUSEL' => 'Enable Header Position 1&ndash;3 / Footer Position 1&ndash;3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_THREE_CAROUSEL' => 'Enable Header Position 1&ndash;3 / Footer Position 1&ndash;3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_FOUR_CAROUSEL' => 'Enable Header Position 1&ndash;3 / Footer Position 1&ndash;3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_FIVE_CAROUSEL' => 'Enable Header Position 1&ndash;3 / Footer Position 1&ndash;3 Carousel Feature',
    'BS5T_ACTIVATE_BANNER_SIX_CAROUSEL' => 'Enable Header Position 1&ndash;3 / Footer Position 1&ndash;3 Carousel Feature',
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
    'BS5T_SLIDER_BANNER_GROUP' => 'Home Slider: &quot;Banner Manager&quot; Group',
    'BS5T_SLIDER_WIDTH' => 'Home Slider: Image Width / Image Height',
    'BS5T_SLIDER_HEIGHT' => 'Home Slider: Image Width / Image Height',
];
$undocumented = [];
foreach ($settings as $s) {
    if (!array_key_exists($s[2], $rows)) {
        $undocumented[] = $s[2] . ' (new setting: add it to the readme and to this map)';
    } elseif ($rows[$s[2]] !== null && strpos($readme, '<td>' . $rows[$s[2]] . '</td>') === false) {
        $undocumented[] = $s[2] . ' (row "' . $rows[$s[2]] . '" not in the readme)';
    }
}
check('the installer\'s settings (' . count($settings) . ') all have a Configuration row' . ($undocumented ? ":\n            " . implode("\n            ", $undocumented) : ''), count($settings) >= 30 && $undocumented === []);
preg_match_all("~^\s*'(BS5T_[A-Z0-9_]+)' => \[~m", $installer, $colorKeys);
check('the color count the readme gives (129) is the installer\'s', strpos($readme, 'all 129 of the template\'s colors') !== false && count(array_unique($colorKeys[1])) === 129);

section('American spelling');
$texts = [
    'readme.html' => $readme,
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
check('LICENSE is the complete GPL v2 text, the canonical gnu.org copy (Zen Cart wants the full license shipped)', md5(str_replace(chr(13), '', $texts['LICENSE'])) === '570a9b3749dd0463a1778803b12a6dce');
check('CHANGELOG.md has this version', strpos($texts['CHANGELOG.md'], "## [$bare]") !== false);

section('the release package');
$name = 'bootstrap5_template_' . $version;
$dist = $ROOT . '/dist/' . $name;
if (!is_dir($dist)) {
    echo "  --    no dist/$name yet (tools/build_package.ps1 builds it); package checks skipped\n";
} else {
    check('dist readme.html at the package root is byte-identical to the plugin\'s', is_file("$dist/readme.html")
        && hash_file('sha256', "$dist/readme.html") === hash_file('sha256', $PLUGIN . '/readme.html'));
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
        static fn($r) => preg_match('~^(README\.md|CHANGELOG\.md|LICENSE|readme\.html|docs/(INSTALL|CONFIGURATION|CUSTOMIZING|COMPATIBILITY)\.md|zc_plugins/Bootstrap5Template/' . preg_quote($version, '~') . '/.+)$~', $r) !== 1));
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
