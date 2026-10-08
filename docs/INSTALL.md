# Installing, upgrading, uninstalling

## Requirements

- Zen Cart 3.0.0. Encapsulated templates (a template inside `zc_plugins/`) arrived in 3.0.0; earlier versions can't use this package.
- PHP 8.3, 8.4 or 8.5.
- Shoppers' browsers load Bootstrap 5.3.8, Font Awesome 7.3.1 and jQuery 3.7.1 from cdn.jsdelivr.net, cdnjs.cloudflare.com and code.jquery.com, each pinned to its exact version and checked by an integrity hash. A store that sends a Content-Security-Policy header must allow those hosts.

## Installing

1. Upload `zc_plugins/Bootstrap5Template/` from the package into the store's `zc_plugins/` folder.
2. Admin > **Modules > Plugin Manager**: select **Bootstrap 5 Plugin Template**, click **Install**.
3. Admin > **Tools > Template Selection**: edit the language's template and choose **Bootstrap 5 Plugin Template**.
4. Admin > **Tools > Layout Boxes Controller**: open it once so Zen Cart creates the template's sidebox rows, then turn on the sideboxes you want (and `search_header.php` for a header search).

Install adds **Configuration > Bootstrap 5 Plugin Template Settings** and **Tools > Bootstrap 5 Colors**. It writes nothing outside `zc_plugins/Bootstrap5Template/`.

When the template is chosen in Template Selection, any Zen Cart settings that differ from the template's recommendations are listed, with the SQL to apply them, in `logs/bootstrap5_template_settings_<date>.log`, and an admin notice names the file. Nothing is changed automatically.

## Upgrading

Upload the new version's folder beside the old one under `zc_plugins/Bootstrap5Template/`, then click **Upgrade** in Plugin Manager. Settings and colors are kept.

## Uninstalling

Choose another template for every language in Template Selection first: Plugin Manager refuses to uninstall the template while it, or a child template built on it, is in use. Uninstall then removes:

- every `BS5T_*` setting and both settings groups (Bootstrap 5 Plugin Template Settings, Bootstrap 5 Plugin Template Colors);
- the two admin pages.

It doesn't touch the store's other templates, their settings, or another Bootstrap template installed alongside.
