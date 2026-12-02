<?php
/**
 * The manifest: keys Plugin Manager reads, the template entry Zen Cart 3.0.0's
 * TemplateResolver reads, and the ReadMe / GitHub / Forum Support Thread buttons every
 * free dbltoe plugin has (GitHub and forum render only once their URLs are set). ReadMe
 * opens README.md through the plugin's admin page, and only superusers get the button.
 */

require __DIR__ . '/_bootstrap.php';

$PLUGIN = bs5t_plugin_dir();
$m = require $PLUGIN . '/manifest.php';
$folder = basename($PLUGIN);
$desc = $m['pluginDescription'];
$src = file_get_contents($PLUGIN . '/manifest.php');

section('keys and values');
foreach (['pluginVersion', 'pluginName', 'pluginDescription', 'pluginAuthor', 'pluginId', 'zcVersions', 'changelog', 'github_repo', 'pluginGroups', 'template'] as $k) {
    check("has $k", array_key_exists($k, $m));
}
check("pluginVersion matches the folder ($folder)", $m['pluginVersion'] === $folder);
check('no version-specific path is hard-coded in the manifest', strpos($src, 'zc_plugins/Bootstrap5Template/v') === false);
check('the description carries no credit or history sentence', preg_match('~fork|thanks|lat9|ZCA~i', strip_tags($desc)) === 0);
check('pluginAuthor is exactly "myZenCartZone.com (dbltoe)"', $m['pluginAuthor'] === 'myZenCartZone.com (dbltoe)');
check('pluginName is "Bootstrap 5 Plugin Template (Version x.y.z)" for this folder and fits plugin_control.name (varchar 64)',
    $m['pluginName'] === 'Bootstrap 5 Plugin Template (Version ' . ltrim($folder, 'v') . ')' && strlen($m['pluginName']) <= 64);
check('pluginId is an int (0 until the Library assigns one)', is_int($m['pluginId']));
check('Zen Cart 3.0.0 only (encapsulated templates are new in 3.0.0)', $m['zcVersions'] === ['v300']);
check('changelog file exists and mentions this version', is_file($PLUGIN . '/' . $m['changelog'])
    && strpos(file_get_contents($PLUGIN . '/' . $m['changelog']), $folder) !== false);

section('the template entry');
check("template key is bootstrap5_template", ($m['template']['key'] ?? null) === 'bootstrap5_template');
check('base template is template_default', ($m['template']['baseTemplate'] ?? null) === 'template_default');
check("marks bootstrapVersion 5", ($m['template']['bootstrapVersion'] ?? null) === 5);
check("does NOT set isBootstrap (other packages read it to switch Bootstrap 4 behavior on)", !array_key_exists('isBootstrap', $m['template']));
check('the template folder exists', is_dir($PLUGIN . '/catalog/includes/templates/bootstrap5_template'));
$info = file_get_contents($PLUGIN . '/catalog/includes/templates/bootstrap5_template/template_info.php');
// template_info.php builds the name and version from its plugin folder, so load it (in its own
// scope) and compare what it produces with this release.
$templateInfo = (static function (string $file): array {
    include $file;
    return [$template_name ?? null, $template_version ?? null];
})($PLUGIN . '/catalog/includes/templates/bootstrap5_template/template_info.php');
check('template_info.php names the template and this version', $templateInfo === [
    'Bootstrap 5 Plugin Template (Version ' . ltrim($folder, 'v') . ')',
    'Version ' . ltrim($folder, 'v'),
]);
preg_match("~\\\$template_screenshot = '([^']+)';~", $info, $shot);
check('the screenshot it names exists', isset($shot[1]) && is_file($PLUGIN . '/catalog/includes/templates/bootstrap5_template/images/' . $shot[1]));
check('no removesUnencapsulatedVersion (nothing outside zc_plugins is touched)',!array_key_exists('removesUnencapsulatedVersion', $m));

section('the buttons');
preg_match_all('~<a [^>]*class="btn btn-primary" role="button"[^>]*>([^<]+)</a>~', $desc, $b);
preg_match("~\\\$bs5tGithubUrl = '([^']*)';~", $src, $gh);
preg_match("~\\\$bs5tForumUrl = '([^']*)';~", $src, $forum);
$want = array_merge(['ReadMe'], ($gh[1] ?? '') !== '' ? ['GitHub'] : [], ($forum[1] ?? '') !== '' ? ['Forum Support Thread'] : []);
check('buttons, in order: ' . implode(' | ', $b[1]), $b[1] === $want);
check('ReadMe opens the admin readme page, not a public file',
    strpos($desc, '<a href="index.php?cmd=bootstrap5_template_readme" target="_blank" rel="noopener noreferrer"') !== false
    && strpos($desc, 'readme.html') === false && strpos($src, 'readme.html') === false);
check('the page and the README.md it shows exist',
    is_file($PLUGIN . '/admin/bootstrap5_template_readme.php') && is_file($PLUGIN . '/README.md'));
check('the page\'s name collides with no other admin page in the plugin',
    count(glob($PLUGIN . '/admin/*readme*.php')) === 1 && !is_file($PLUGIN . '/admin/includes/languages/english/bootstrap5_template_readme.php'));
check('the superuser gate is guarded for the early manifest read',
    strpos($src, "if (function_exists('zen_is_superuser') && defined('SUPERUSER_PROFILE')) {") !== false
    && strpos($src, '$bs5tShowReadme = zen_is_superuser();') !== false);
check('the forum is a button, never a plain link', preg_match('~<a (?![^>]*btn)[^>]*>Forum Support Thread</a>~', $desc) === 0);
check('one row, equal spacing', substr_count($desc, '<div') === 1 && substr_count($desc, 'style="margin:0 6px 0 0"') === count($b[1]));
check('github_repo is the GitHub URL', $m['github_repo'] === ($gh[1] ?? null));
check('every link opens in a new tab with rel=noopener', substr_count($desc, 'target="_blank" rel="noopener noreferrer"') === count($b[1]));

section('who sees the ReadMe button');
// Each case is a child PHP, so zen_is_superuser() can be defined differently; a temp script,
// because escapeshellarg() strips double quotes on Windows.
$child = static function (string $prelude, string $tail) use ($PLUGIN): string {
    $script = tempnam(sys_get_temp_dir(), 'bs5t');
    file_put_contents($script, '<?php ' . $prelude . ' $m = require ' . var_export($PLUGIN . '/manifest.php', true) . '; ' . $tail);
    $out = trim((string)shell_exec(escapeshellarg(PHP_BINARY) . ' -n ' . escapeshellarg($script) . ' 2>&1'));
    unlink($script);
    return $out;
};
$shown = 'echo strpos($m[\'pluginDescription\'], \'>ReadMe</a>\') === false ? \'hidden\' : \'shown\';';
check('a superuser sees the ReadMe button',
    $child('define(\'SUPERUSER_PROFILE\', 1); function zen_is_superuser() { return true; }', $shown) === 'shown');
check('a non-superuser sees no ReadMe button',
    $child('define(\'SUPERUSER_PROFILE\', 1); function zen_is_superuser() { return false; }', $shown) === 'hidden');
check('a non-superuser still gets a well-formed row (one div, no stray link)',
    $child('define(\'SUPERUSER_PROFILE\', 1); function zen_is_superuser() { return false; }',
        'echo (substr_count($m[\'pluginDescription\'], \'<div\') === 1 && substr_count($m[\'pluginDescription\'], \'</div>\') === 1 && strpos($m[\'pluginDescription\'], \'readme\') === false) ? \'ok\' : \'bad\';') === 'ok');
// Zen Cart 3.0.0 reads manifests early on every admin page, before SUPERUSER_PROFILE exists;
// core's zen_is_superuser() then dies on the undefined constant.
check('the manifest loads before admin access exists (3.0.0 reads it on every admin page)',
    $child('function zen_is_superuser() { return 1 === SUPERUSER_PROFILE; }', 'echo \'loaded\';') === 'loaded');

bs5t_done('manifest verified');
