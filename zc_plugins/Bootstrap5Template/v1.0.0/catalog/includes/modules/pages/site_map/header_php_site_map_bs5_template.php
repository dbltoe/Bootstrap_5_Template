<?php
// -----
// site_map: Update the site-map array, adding classes to the parent/child entries.
//
if (function_exists('bs5t_template_active') && bs5t_template_active()) {
    // The class lives in this plugin, not under the store's includes/classes; $bs5tPluginDir
    // is set by init_bs5_template.php.
    if (!class_exists('bs5t_SiteMapTree', false)) {
        require $bs5tPluginDir . DIR_WS_CLASSES . 'bs5t/bs5t_site_map.php';
    }
    $zen_SiteMapTree = new bs5t_SiteMapTree;
    $zen_SiteMapTree->setParentStartEndStrings('<ul class="list-group">');
    $zen_SiteMapTree->setChildStartString('<li class="list-group-item">');
}
