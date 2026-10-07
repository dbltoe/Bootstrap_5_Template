# Compatibility

## Versions

| | Supported | Tested |
|---|---|---|
| Zen Cart | 3.0.0 | 3.0.0-dev, master at 7ce63a5 (2026-10-05) |
| PHP | 8.3, 8.4, 8.5 | 8.3.33, 8.4.24, 8.5.9 |
| Bootstrap | 5.3.8 (CDN, SRI) | 5.3.8 |
| Font Awesome | 7.3.1 Free (CDN, SRI) | 7.3.1 |
| jQuery | 3.7.1 (CDN, SRI), the version Zen Cart 3.0.0 bundles | 3.7.1 |

Encapsulated templates (`zc_plugins/<Plugin>/<version>/catalog/includes/templates/<key>/`, chosen through the manifest's `template` entry and resolved by `Zencart\ResourceLoaders\TemplateResolver`) are new in Zen Cart 3.0.0. jQuery 4 isn't used because it removes functions (`$.trim`, `$.isFunction` and others) that storefront plugins still call.

## What was tested

On a Zen Cart 3.0.0 store with demo data, sideboxes and carousels on, for each PHP version above:

- 28 storefront pages: HTTP status, the page's own body id, a complete page, and no new PHP warning or error in the logs.
- Logged-in flow: login, the account pages, cart, checkout shipping, payment and confirmation, order placed, order history, logoff.
- In a browser at 375, 768 and 1280 px: text contrast against WCAG AAA, no horizontal scroll, no Bootstrap 4 classes left in the page, modals, menus, carousels, the AJAX search (typing, arrow keys, Enter), grid layouts measured.
- Admin: install, refused uninstall while in use, uninstall, reinstall; the settings page; the colors tool with and without the ZCA Bootstrap package installed, including a save reaching the storefront.
- A child template built on this one: chosen in Template Selection, the full sweep, and the parent's uninstall refused.
- One-Page Checkout 2.7.0: guest checkout end to end in the browser, shipping changes updating totals.
- Installed alongside lat9's encapsulated ZCA Bootstrap (Bootstrap 4) with either template active.

## Other templates and plugins

- **ZCA Bootstrap (Bootstrap 4)**: can be installed at the same time. Every name either package declares is distinct, each keeps its own settings groups, and neither recognizes the other's template as its own.
- **One-Page Checkout**: the template ships its OPC templates; install OPC per its instructions for a Bootstrap template (skip its `YOUR_TEMPLATE` folders).
- **Plugins sending Bootstrap 4 markup**: kept working by `stylesheet_bs5t_bs4compat.css` and `jscript_bs5t_bs4compat.js`.
- **PayPal (RESTful)**, bundled with Zen Cart 3.0.0: renders with its standard styles, since this template doesn't set the `isBootstrap` flag that would select its Bootstrap 4 styles. Not tested with live PayPal buttons (needs API credentials).

## Browsers

Bootstrap 5.3's supported browsers: current Chrome, Edge, Firefox, Safari (macOS and iOS) and Chrome for Android.
