<?php
// @license GNU General Public License v2.0 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html)
// -----
// Header search for the Bootstrap 5 Plugin Template when the AJAX search is enabled: a button
// that opens the search modal through Bootstrap's data API (no script needed to open it).
//
$content = '<ul class="navbar-nav ms-auto">' . PHP_EOL;
$content .= '    <li class="nav-item"><button type="button" id="search-icon" class="nav-link btn btn-link" data-bs-toggle="modal" data-bs-target="#search-wrapper" aria-label="' . BUTTON_SEARCH_ALT . '"><i class="fa-solid fa-2x fa-magnifying-glass" aria-hidden="true"></i></button></li>' . PHP_EOL;
$content .= '</ul>' . PHP_EOL;
