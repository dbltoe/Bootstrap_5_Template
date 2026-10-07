<?php
// -----
// site_map: Update the site-map array, adding classes to the parent/child entries.
//
if (function_exists('bs5t_template_active') && bs5t_template_active()) {
    require DIR_WS_CLASSES . 'bs5t/bs5t_site_map.php';
    $zen_SiteMapTree = new bs5t_SiteMapTree;
    $zen_SiteMapTree->setParentStartEndStrings('<ul class="list-group">');
    $zen_SiteMapTree->setChildStartString('<li class="list-group-item">');
}
