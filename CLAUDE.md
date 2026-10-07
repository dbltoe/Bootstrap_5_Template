# Bootstrap 5 Template (zc_plugins/Bootstrap5Template) — project state

Encapsulated storefront template for **Zen Cart 3.0.0** on Bootstrap 5.3.8 / Font Awesome 7.3.1
(jQuery 3.7.1 kept for core + storefront plugins). Free template; a Pro add-on is planned.
Forked from lat9's ZCA Bootstrap, branch `encapsulation`, package `zc_plugins/Bootstrap4/v4.0.0`
(fork point in `UPSTREAM_FORK_POINT`). Started 2026-10-06.

## Decisions (John, 2026-10-06)
- Our own plugin (not a PR to lat9), forked with credit. Free + Pro.
- Test bed is the separate sandbox `F:\zcbs5`, never the zclab rig (rig = clean ZC files only).

## Layout
- `zc_plugins/Bootstrap5Template/v1.0.0/` — the plugin. Template key `bootstrap5_template`.
- `_upstream/` — read-only clone of lat9's repo (gitignored). `_base/` — fork-sync output before
  any hand edit (gitignored), for diffing.
- `tools/fork-sync.php` — regenerates the renamed (still BS4) base from upstream from ONE rename
  table. `tools/bs4to5.php` — the mechanical BS4→BS5 pass (idempotent).
  `tools/hand-edited.txt` — files changed by hand after fork-sync (restore these when regenerating).
- `tests/` — `deploy.ps1` (copy to sandbox, `-Install -Activate`), `sweep.ps1` (27 storefront pages:
  status, body marker, log delta), `checkout-flow.ps1` (login → account pages → cart → checkout →
  order → history), `audit.js` (in-browser contrast/overflow/BS4-class audit; served from the
  sandbox as `/bs5t-audit.js`).

## Isolation rules (why the renames exist)
ZC 3.0.0 runs EVERY installed plugin's auto_loaders/functions/observers whatever template is active.
So nothing may collide with lat9's Bootstrap4 when both are installed:
- functions `bs5t_*`, classes `Bs5t*`/`bs5t_*`, config keys `BS5T_*` (incl. former `BS4_*`,
  `SET_COLUMN_*_LAYOUT`, `PRODUCT_INFO_SHOW_*`), admin pages `configBs5Template`/`toolsBs5tColors`,
  CSS vars `--bs5t_*`.
- Activity check `bs5t_template_active()` walks the template inheritance chain for OUR key.
  Manifest uses `'bootstrapVersion' => 5`, deliberately NOT `'isBootstrap'` (lat9's code and
  PayPal RESTful read that flag and would emit BS4 markup / switch lat9's init on).
- Installer never touches files outside zc_plugins and never edits core settings' descriptions.
  `validateUninstall()` refuses while any language uses the template (or a child of it).
Verified both ways 2026-10-06: ours active + lat9 installed, and lat9 active + ours installed.

## Status (2026-10-06)
Done and verified on the sandbox: sweep 27/27, checkout flow 19/19 (real order placed), admin
settings + colors tool render, install/refused-uninstall/uninstall/reinstall clean, modals,
navbar collapse/dropdowns, mobile no overflow, BS4-compat layer (CSS + data-attr bridge +
bare `.modal()` shim) tested with injected markup.

Open:
1. Theme pass: AAA contrast — BS5 default link `#0d6efd` and `code` pink are 4.5:1 (AA only);
   map the template colors onto BS5 component variables; dark mode (`data-bs-theme`).
2. Rebuild `.card-deck`/`.card-columns` pages on the grid (currently reproduced in
   `css/stylesheet_bs5t_layout.css`).
3. Branding pass: "ZCA"/"Bootstrap 4" prose, template_info.php, screenshot, colors-tool title.
4. Admin colors tool: still BS4-era selectors; rework onto CSS variables (Pro candidate).
5. Browser audit of logged-in/checkout pages; OPC + PayPal RESTful interop on BS5.
6. Release kit: readme.html (plugin + package root), changelog.txt, LICENSE, tests/ upgrade guard
   check, security scan, GitHub repo, forum thread (Library submissions on hold).
7. Upstream reports: in PRIVATE-NOTES.md (gitignored), on hold per John.
