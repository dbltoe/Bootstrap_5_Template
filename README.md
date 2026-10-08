# Bootstrap 5 Plugin Template for Zen Cart

A responsive storefront template for **Zen Cart 3.0.0**, built on **Bootstrap 5.3** and **Font Awesome 7**. It's an encapsulated template: one folder under `zc_plugins/`, installed, upgraded and removed from Plugin Manager, and it never writes outside that folder.

Runs on Zen Cart 3.0.0 and PHP 8.3 through 8.5. Forked from lat9's encapsulated ZCA Bootstrap template (Bootstrap 4), with thanks.

## What's in it

- Every storefront page, the account pages and the three-page checkout on Bootstrap 5's grid and components.
- The **Harbor** default palette: every text and background pairing meets WCAG AAA contrast (7:1) at rest and on hover. All 129 colors are editable under **Tools > Bootstrap 5 Colors**, and Bootstrap's own components follow them.
- An optional AJAX product search, rewritten without jQuery, usable from the keyboard and with screen readers.
- Templates for **One-Page Checkout** (tested with 2.7.0).
- A compatibility layer that keeps Bootstrap 4 markup from other plugins working.
- Installs beside the ZCA Bootstrap template without either one affecting the other; supports child templates for customizing.

## Documentation

- `readme.html`: the store owner's guide (also linked from Plugin Manager).
- `docs/INSTALL.md`: installing, upgrading, uninstalling.
- `docs/CONFIGURATION.md`: every setting, and the colors tool.
- `docs/CUSTOMIZING.md`: child templates, overriding files, the hooks the template uses.
- `docs/COMPATIBILITY.md`: versions, what was tested where, and what the template relies on.
- `CHANGELOG.md`: changes by version.

## Layout

- `zc_plugins/Bootstrap5Template/v1.0.0/`: the plugin, exactly as it's uploaded.
- `readme.html`: a copy of the plugin's readme at the top of the download.

## Credits and license

Forked from the ZCA Bootstrap template by rbarbour (zcadditions.com), lat9 (vinosdefrutastropicales.com) and drbyte (zen-cart.com). Free software under the GNU General Public License v2; see `LICENSE`.

## Support

Support is available through https://myzencartzone.com. Bugs can also be reported in this repository's issue tracker.
