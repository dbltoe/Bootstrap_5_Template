<?php
/**
 * init_bs5_template.php
 *
 * BOOTSTRAP v4.0.0
 *
 * @package initSystem
 * @copyright Copyright 2003-2016 Zen Cart Development Team
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: rbarbour zcadditions.com Sun Dec 13 16:32:43 2015 -0500 New in v1.5.5
 */
use Zencart\DbRepositories\PluginControlRepository;
use Zencart\DbRepositories\PluginControlVersionRepository;
use Zencart\PluginManager\PluginManager;

// -----
// Updated for Bootstrap-v3.0.0 (zc157), removing the need for a $breadcrumb override.
//
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}

// -----
// This module provides the initialization required for the ZCA Bootstrap template,
// if that template is the currently-active template.
//
// First, load the plugin's function-file; it has a common function that identifies
// whether/not the template is active.  If the template's not active, simply return
// since no further initialization is needed.
//
// Determine this zc_plugin's installed directory for use by other of the
// plugin's modules.
//
global $db;
$plugin_manager = new PluginManager(new PluginControlRepository($db), new PluginControlVersionRepository($db));
$bs5tPluginDir = $plugin_manager->getPluginVersionDirectory('Bootstrap5Template', $plugin_manager->getInstalledPlugins()) . 'catalog/';

require $bs5tPluginDir . DIR_WS_FUNCTIONS . 'bs5t_functions.php';
if (!bs5t_template_active()) {
    return;
}

// -----
// Next, load the modified message_stack class and replace the $messageStack
// instantiation with the bootstrap version.
//
require $bs5tPluginDir . DIR_WS_CLASSES . 'bs5t/bs5t_message_stack.php';
if (!isset($messageStack)) {
    $messageStack = new bs5t_messageStack();
} else {
    $messages = $messageStack->messages;
    unset($messageStack);
    $messageStack = new bs5t_messageStack();
    $messageStack->messages = $messages; 
}

// -----
// Next, load the modified version of the splitPagesResult class adapted for
// use by the bootstrap template, if the associated class doesn't
// already exist.
//
if (!class_exists('bs5t_splitPageResults')) {
    require $bs5tPluginDir . DIR_WS_CLASSES . 'bs5t/bs5t_split_page_results.php';
}
