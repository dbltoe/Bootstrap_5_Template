DRAFT -- Plugins Library submissions are on hold (John, 2026-09-13) until the ID problem is settled. Category: John's choice (suggested: Templates). pluginId arrives on final acceptance: set it in manifest.php, rebuild, re-run the suite, commit, push and re-upload in one pass.

---

**Name:** Bootstrap 5 Plugin Template

**Short description:** A responsive Bootstrap 5.3 storefront template for Zen Cart 3.0.0, installed from Plugin Manager, with an AAA-contrast default palette.

**Zen Cart versions:** 3.0.0

**Description:**

An encapsulated storefront template for Zen Cart 3.0.0 built on Bootstrap 5.3 and Font Awesome 7. Everything lives in one zc_plugins folder; it's installed, upgraded and removed from Plugin Manager and never writes outside that folder.

- All storefront pages, account pages and the three-page checkout on Bootstrap 5.
- The "Harbor" default palette: every text and background pairing meets WCAG AAA contrast. All 129 colors editable under Tools > Bootstrap 5 Colors, with CSV export and import.
- Optional AJAX product search, keyboard and screen-reader friendly, without jQuery.
- One-Page Checkout templates (tested with 2.7.0) and a compatibility layer for plugins that still send Bootstrap 4 markup.
- Installs beside the ZCA Bootstrap template; supports child templates for customizing.

Requires Zen Cart 3.0.0 and PHP 8.3 to 8.5. Forked from the ZCA Bootstrap template by rbarbour, lat9 and drbyte, with thanks.

**What's new in 1.0.0:** First release.
