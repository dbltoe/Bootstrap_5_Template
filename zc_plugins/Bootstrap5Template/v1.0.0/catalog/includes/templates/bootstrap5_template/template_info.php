<?php
/**
 * Template Information File -- Bootstrap 5 Plugin Template.
 *
 * Forked from the ZCA Bootstrap template by rbarbour (zcadditions.com), lat9
 * (vinosdefrutastropicales.com) and drbyte (zen-cart.com).
 *
 * @copyright Copyright 2003-2005 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license http://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU Public License V2.0
 */
// -----
// The version comes from the plugin's own folder (zc_plugins/Bootstrap5Template/v1.0.0), so the
// name shown in Template Selection always matches the installed release. "Plugin Template"
// says it's installed from the Plugin Manager rather than copied into includes/templates.
//
$bs5t_template_version = 'Version ' . ltrim(basename(dirname(__DIR__, 4)), 'v');
$template_name = 'Bootstrap 5 Plugin Template (' . $bs5t_template_version . ')';
$template_version = $bs5t_template_version;
unset($bs5t_template_version);
$template_author = 'My Zen Cart Host (dbltoe); forked from ZCA Bootstrap by rbarbour (zcadditions.com), lat9 (vinosdefrutastropicales.com) and drbyte (zen-cart.com)';
$template_description = 'A responsive storefront template for <em>Zen Cart <b>v3.0.0</b></em> on PHP 8.3 through 8.5, built on Bootstrap 5.3 and Font Awesome 7 and installed and removed entirely from the Plugin Manager. Its default colors meet WCAG AAA contrast; change them under Tools &gt; Bootstrap 5 Colors.';
$template_screenshot = 'scr_bootstrap5_template.jpg';

// -----
// Enables the admin's "Layout Controller" to also display the single-column layout settings.
//
$uses_single_column_layout_settings = true;

// -----
// Instructs the "Layout Controller" that this template doesn't use
// the 'Mobile-Menu' boxes.
//
$uses_mobile_sidebox_settings = false;
