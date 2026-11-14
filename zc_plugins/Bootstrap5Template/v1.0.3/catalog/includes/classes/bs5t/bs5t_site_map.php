<?php
/**
 * site_map.php
 *
 * BOOTSTRAP v3.0.0
 *
 * @copyright Copyright 2003-2018 Zen Cart Development Team
 * @copyright Portions Copyright 2003 osCommerce
 * @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0
 * @version $Id: Drbyte Mon Nov 5 09:42:04 2018 -0500 Modified in v1.5.6 $
 */
if (!defined('IS_ADMIN_FLAG')) {
    die('Illegal Access');
}
/**
 * site_map.php
 *
 * @package general
 */
// -----
// Extend the base Zen Cart class, adding methods to allow the bootstrap styling
// to be added.
//
class bs5t_SiteMapTree extends zen_SiteMapTree 
{
    public function setParentStartEndStrings($start, $end = "</ul>\n")
    {
        $this->parent_group_start_string = $start;
        $this->parent_group_end_string = $end;
    }
    public function setChildStartString($start, $end = "</li>\n")
    {
        $this->child_start_string = $start;
        $this->child_end_string = $end;
    }
}
