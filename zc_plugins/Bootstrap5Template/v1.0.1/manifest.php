<?php
/**
 * Bootstrap 5 Plugin Template -- plugin manifest.
 *
 * An encapsulated (Zen Cart 3.0.0) storefront template forked from lat9's ZCA Bootstrap
 * (branch `encapsulation`, zc_plugins/Bootstrap4/v4.0.0) and ported to Bootstrap 5.3.
 *
 * pluginDescription is echoed unescaped into Plugin Manager's info box, so the Read Me
 * link lives here. Read Me, GitHub and Forum Support Thread are three buttons in one row
 * (every free dbltoe plugin has the thread button). The GitHub and forum buttons render
 * nothing while their URL is empty: a link that 404s is worse than none.
 *
 * @package  Bootstrap5Template
 * @license  GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
 */

$bs5tManifestDir = 'zc_plugins/Bootstrap5Template/v1.0.1/';
$bs5tReadmeUrl = (defined('DIR_WS_CATALOG') ? DIR_WS_CATALOG : '/') . $bs5tManifestDir . 'readme.html';
$bs5tGithubUrl = '';
$bs5tForumUrl = '';

$bs5tGap = '6px';
$bs5tButton = static function ($url, $label) use ($bs5tGap) {
    return '<a href="' . $url . '" target="_blank" rel="noopener noreferrer" class="btn btn-primary" role="button"'
        . ' style="margin:0 ' . $bs5tGap . ' 0 0">' . $label . '</a>';
};
$bs5tLinks = '<div style="margin:10px 0 0;padding:0 0 0 ' . $bs5tGap . '">'
    . $bs5tButton($bs5tReadmeUrl, 'Read Me')
    . ($bs5tGithubUrl !== '' ? $bs5tButton($bs5tGithubUrl, 'GitHub') : '')
    . ($bs5tForumUrl !== '' ? $bs5tButton($bs5tForumUrl, 'Forum Support Thread') : '')
    . '</div>';

return [
    'pluginVersion' => 'v1.0.1',
    // The version comes from this folder's name (v1.0.1), so the name stays right on every release.
    'pluginName' => 'Bootstrap 5 Plugin Template (Version ' . ltrim(basename(__DIR__), 'v') . ')',
    'pluginDescription' =>
        'A responsive storefront template for Zen Cart 3.0.0 built on Bootstrap 5.3 and Font Awesome 7, '
        . 'installed and removed entirely from the Plugin Manager. Forked from lat9\'s ZCA Bootstrap template, with thanks.'
        . $bs5tLinks,
    'pluginAuthor' => 'My Zen Cart Host (dbltoe)',
    // Plugins Library id. 0 until the Library assigns one (submissions are on hold).
    'pluginId' => 0,
    // Encapsulated templates exist only from 3.0.0 (TemplateResolver).
    'zcVersions' => ['v300'],
    'changelog' => 'changelog.txt',
    'github_repo' => $bs5tGithubUrl,
    'pluginGroups' => [],
    'template' => [
        'key' => 'bootstrap5_template',
        'baseTemplate' => 'template_default',
        // Our own marker, not 'isBootstrap': other plugins read 'isBootstrap' to decide to
        // emit Bootstrap 4 markup, and lat9's Bootstrap4 package switches itself on for
        // any template carrying it. See bs5t_template_active().
        'bootstrapVersion' => 5,
    ],
];
