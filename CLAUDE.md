# Bootstrap 5 Plugin Template (zc_plugins/Bootstrap5Template) — project state

> **LATER 2026-12-12: commit a14d846 (pushed 2026-12-12, no release): empty HEADER_LOGO_IMAGE drops the logo column in tpl_header.php; with no tagline and no SET2 banner either, no #logoWrapper; $navbar_spacer always printed. Tested on zcbs5 in 4 states, all checks green. RRSA was told; putting it on RRSA needs John's go.**
>
> **RESUME HERE (2026-12-12): commits 33ebce9 + 139a5ba in UNRELEASED v1.0.3, pushed 2026-12-12, no release (from the RRSA session, John: "Yes, fix it in the plugin" / "Start on the skip link").** Skip to Main Content link (first focusable, visually-hidden-focusable, fixed top-left 44px, button colors; href = own path+query because of <base href>; main#main-content tabindex=-1; BS5T_SKIP_TO_MAIN_CONTENT). Image pop-up: slides get $products_name alt (was "A generic image"); Previous/Next are now <button>s with visually-hidden names, full opacity, focus ring. audit.js skips an unfocused skip link; palette.php reads the newest version folder. Proved on zcbs5 (product 34, carousel setting turned on then restored to 0): Tab -> link shown 195x44, Enter stays on the page and focuses main, next Tab = breadcrumb; slides alt = product name with quotes escaped; Next reachable and works; audit clean; palette 9 schemes 0 problems; run_all ALL GREEN 3 x 4; sweep 26/27 (not_found = ErrorPages, known). Pro: no storefront override, no change. Follow-up commit (John: "yes, fix the other carousels too"): every carousel's prev/next and slide buttons are now <button>s (centerbox, header banner carousels, home slider, pop-up thumbnails), opacity 1 + focus-visible ring; banner dashes 44x44 named "Slide N of M" (BS5T_CAROUSEL_SLIDE_N_OF_M) and kept inside the banner (old top:95% rule dropped, margin-bottom 0); pop-up thumbnails named "Photo N of M" (BS5T_CAROUSEL_PHOTO_N_OF_M), undimmed, active frame. Proved on zcbs5 with all carousel types switched on, then restored (SET1 '', BANNER_ONE false, slider group HomeSlider, NEW_CENTERBOX '', MODAL_SLIDE 0): keyboard works in each, targets 44x44, audit clean (home h1 directly followed by the greeting h2 = home page layout, not this change), palette 0 problems, run_all ALL GREEN 3 x 4, sweep 26/27.
>
> **(2026-12-06): tpl_modules_media_manager.php stray </div> fix (6ae61e2), also put into the v1.0.2 release files, still 1.0.2.** The card's two closing divs sat outside `if ($zv_product_has_media)`, so a music product with no media printed 2 stray </div>; moved inside the if (as core does). Harness (stubbed media_manager.php): before 0/2 opens/closes without media, after 0/0; with media 6/6 both. run_all ALL GREEN 3 x 4. Not on test3 (its music products both have media). v1.0.2: branch release-1.0.2 (worktree F:/zw/bs5-102) = tag v1.0.2 + this fix + changelog lines ("release files updated 2026-12-06"); tag v1.0.2 moved there, release zip replaced (the old one had 0 downloads), release notes updated. Master's changelogs list the fix under 1.0.2. Repo PUBLIC since 2026-12-06 (see the line under the RESUME notes). Upstream notes about lat9's packages live in PRIVATE-NOTES.md (gitignored, never committed).
>
> **(2026-11-29): new setting BS5T_LIBRARY_SOURCE in UNRELEASED v1.0.3, committed + pushed f24c52a, no release (John: "commit and push, no release"; earlier "option 1, the setting in the free template", after Lighthouse on RRSA showed ~1.4-1.6 s mobile render-blocking from the 3 CDN hosts).** "Load Bootstrap, jQuery and Font Awesome From": CDN (default, no change) / This Store. catalog/vendor/ ships jquery-3.7.1.min.js, bootstrap-5.3.8 css+bundle js, fontawesome-7.3.1 css (fontawesome/solid/brands) + fa-solid-900/fa-brands-400 woff2, each library's LICENSE (11 files, 741 KB; downloaded 2026-11-29 from the same CDNs; css/js match html_header.php's SRI byte for byte, fonts identical on cdnjs and jsDelivr). bs5t_functions.php bs5t_library_link() maps the CDN prefix to the vendor copy (falls back to the CDN if the file is missing); html_header.php runs every $preloads link through it (integrity unchanged). Installer row sort 10, added by INSERT IGNORE on upgrade. Docs: README (twins), docs/CONFIGURATION.md, CHANGELOG.md, changelog.txt. Tests: readme_check (map + 26 rows), security_scan skips catalog/vendor/ for the content checks and instead pins each vendor file's sha256, nothing extra, and each css/js == html_header SRI. run_all ALL GREEN 3 x 4; package rebuilt (885,287 bytes, 260 entries). zcbs5: v1.0.3 mirrored, plugin_control set to v1.0.2 then Upgraded in Plugin Manager (setting added at CDN), switched to This Store via Save All: all 6 libraries local 200, SRI accepted, jQuery 3.7.1 / Bootstrap 5.3.8 / FA font loaded, no CDN requests, no console errors; sweep 26/27 (not_found = the ErrorPages junction's own 404 page, unrelated). LIVE RRSA upgraded v1.0.2 -> v1.0.3 and set to This Store: Lighthouse mobile 80-88 -> 94/94/94 (FCP 2.1-2.3 -> 1.2-1.4 s, LCP 3.5-4.1 -> 2.9-3.0 s), desktop 99 -> 100. myzencartzone.com also runs v1.0.3 (older files, without this).
>
> **(2026-11-08): v1.0.2 RELEASED on GitHub 2026-11-08 (John: "Release on GitHub"): annotated tag v1.0.2 on c7fc8a7 (changelogs dated), release Latest with bootstrap5_template_v1.0.2.zip sha256 fc7ca64c... (downloaded back identical; 249 files, plugin folder == repo == zcbs5) (John: "port them", after lat9 released ZCA Bootstrap v3.8.1 on 2026-11-08).** Folder renamed v1.0.1 -> v1.0.2 (version refs in manifest, readme, template_info, README, docs/CUSTOMIZING, security_scan). Three of lat9's 3.8.1 fixes ported: #567 hidden back-to-top caught clicks (ours: `visibility:hidden` + delayed transition, not lat9's global `.btn{z-index:2}`), #570 split login shows Returning Customers first, #572 carousel no vertical flash (d-flex flex-nowrap + col-12 until built; build on DOM ready). 3.8.1's other five (#557, #558, #561, #563, #566) were already in our code. Proved on zcbs5: Plugin Manager upgrade v1.0.1 -> v1.0.2 clean (no logs); carousel pre-JS height 1820px/9 rows (old) vs 248px/1 row (new) at 1024, same at 375, slides 3x3 / 9x1, no hscroll; split login order + scrollY 0 at 375 (OPC switched off for the test, restored); back-to-top hidden = no hit/no focus, shown = hit + focus; sweep 27/27; run_all ALL GREEN 3 x 4. Sandbox settings restored. Not done: RRSA (runs v1.0.1). Held for lat9: 3.8.1's `mb-2attribsRadioButton fourA` typo (ours too, attributes.php:423).

> **RESUME HERE (2026-11-02): v1.0.1 RELEASED on GitHub 2026-11-02 (John: "release on GH"): annotated tag v1.0.1 on b36530b, release Latest with bootstrap5_template_v1.0.1.zip sha256 216937c8... (downloaded back identical)** (John, from the RRSA session: a switch that hides the Reviews sidebox unless there is an active review, "part of the plugin, not core", put in Bootstrap 5). New setting BS5T_REVIEWS_SIDEBOX_HIDE_EMPTY (default false, sort 510) + `catalog/includes/modules/sideboxes/bootstrap5_template/reviews.php` (core's module + an early return). executeUpgrade() now re-runs the INSERT IGNORE settings and rewrites BS5T_BOOTSTRAP_VERSION (first real upgrade of this plugin). Proved: sandbox Plugin Manager upgrade v1.0.0 -> v1.0.1 clean (no logs), box checked false/true x review/no review on home and product pages, sweep 27/27, run_all ALL GREEN 3 x 4, zip sha256 216937c8.... RRSA live UPGRADED to v1.0.1 2026-11-02 (md5 == repo), switch set true there; v1.0.0 folder still beside it on live. Still private until ZC 3.0.0.

> **RESUME HERE (2026-10-25, packed up):** master clean and pushed (last 48eb924 type scale, 39bd73d + a4a4e80 torvista issues #1-#5, all CLOSED). John 2026-10-25: keep it 1.0.0 with these changes in: changelogs folded into 1.0.0 ("files updated 2026-10-25"), tag v1.0.0 MOVED to the new commit and the release zip replaced (the old zip had 1 download). test3 identical to the repo. Pending repo invites: lat9, torvista (2026-10-25), haredo (2026-10-08). Still private until ZC 3.0.0. RRSA live runs an older copy of the template (its child CSS already has the type scale, not the badge fix). Pro: see F:\Bootstrap5Pro\CLAUDE.md (GPL v2 done 391d502).

**FREE REPO PUBLIC SINCE 2026-12-06 (John: "make it public and draft the post"), for ZC 3.0.0 testers; point them at the v1.0.2 release page, not master.** Still held until 3.0.0 is released: Plugins Library listing, public demo (_test300 stays IP-locked in its .htaccess to John's address; /.well-known/ exempt), sandbox on 127.0.0.1 only. Pro stays PRIVATE. (Earlier rule, John 2026-10-11: both repos private until 3.0.0.)
**RELEASED ON GITHUB 2026-10-22 (still PRIVATE; John: "update the free Bootstrap 5 on GitHub too"):** tag v1.0.0 on 05794fa, GitHub release v1.0.0 (Latest) with bootstrap5_template_v1.0.0.zip sha256 3693e782... (run_all ALL GREEN 3 x 4; CHANGELOG/changelog.txt brought up to date first). RRSA runs exactly these files (live since 2026-10-22). Pro v1.0.0 released the same day. The next change needs a version bump (v1.0.1 folder); no listing, post or Library until ZC 3.0.0.

Encapsulated storefront template for **Zen Cart 3.0.0** on Bootstrap 5.3.8 / Font Awesome 7.3.1
(jQuery 3.7.1 kept for core + storefront plugins). Free template; a Pro add-on is planned.
Forked from lat9's ZCA Bootstrap, branch `encapsulation`, package `zc_plugins/Bootstrap4/v4.0.0`
(fork point in `UPSTREAM_FORK_POINT`). Started 2026-10-06.

## Decisions (John, 2026-10-06)
- Our own plugin (not a PR to lat9), forked with credit. Free + Pro.
- Test bed is the separate sandbox `F:\zcbs5`, never the zclab rig (rig = clean ZC files only).
- Commits OK in this repo. Notes about upstream packages: PRIVATE-NOTES.md (gitignored).
- **License lines after a fork sync (John 2026-11-11; back to GPL v2 2026-11-14):** every file's `@license` line is GPL v2. The 21 One-Page Checkout support files that carry lat9's "provided under GPL 2.0 license by lat9" notice keep their own GPL v2 line; every other file uses the plugin's GPL v2 line below. `tools/fork-sync.php` brings files back with upstream's own `@license` lines: after any sync, change the `@license` line (that line only; never a copyright line) to `@license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0` on every synced file except those 21. `tests/security_scan.php` fails until that is done. Method and history: `F:\Module License_ReadMe\PATTERN.md` and `INVENTORY.md`.
- New default palette (not lat9's): "Harbor", defined and AAA-checked in `tools/palette.php`.
  Change colors there and run `--apply`; never hand-edit hex defaults in the installer.

## Layout
- `zc_plugins/Bootstrap5Template/v1.0.0/` — the plugin. Template key `bootstrap5_template`.
- `_upstream/` — read-only clone of lat9's repo (gitignored). `_base/` — fork-sync output before
  any hand edit (gitignored), for diffing.
- `tools/fork-sync.php` — regenerates the renamed (still BS4) base from upstream from ONE rename
  table. `tools/bs4to5.php` — the mechanical BS4→BS5 pass (idempotent).
  `tools/hand-edited.txt` — files changed by hand after fork-sync (restore these when regenerating;
  incomplete since the AJAX search/palette work — use `git diff 7c9e749` as the true hand-edit record).
  `tools/palette.php` — palette tokens, key assignments, AAA pair checks; `--apply` writes defaults.
- `tests/` — `deploy.ps1` (copy to sandbox, `-Install -Activate`; `-Install` is a FRESH uninstall +
  install and fails unless both config groups are populated, no BS5T_ row is in group 0 and no debug
  log was written. Run it after ANY installer edit and before every build: a bad statement does not
  stop a ZC install, and a \x27 in the settings SQL reached _test300 on 2026-10-07 that way), `sweep.ps1` (27 storefront pages:
  status, body marker, log delta), `checkout-flow.ps1` (login → account pages → cart → checkout →
  order → history; with OPC enabled it detects the checkout_one redirect and orders through OPC),
  `audit.js` (in-browser contrast/overflow/BS4-class/heading/landmark/target audit; served from the
  sandbox as `/bs5t-audit.js` -- a COPY, re-copy it after editing tests/audit.js).
  Headings: page title is the only <h1>; card headers are one level below what contains them, with
  the old size kept as a class (`<h2 class="card-header h4">`). Never pick a heading tag for its size.

## Isolation rules (why the renames exist)
ZC 3.0.0 runs EVERY installed plugin's auto_loaders/functions/observers whatever template is active.
So nothing may collide with lat9's Bootstrap4 when both are installed:
- functions `bs5t_*`, classes `Bs5t*`/`bs5t_*`, config keys `BS5T_*` (incl. former `BS4_*`,
  `SET_COLUMN_*_LAYOUT`, `PRODUCT_INFO_SHOW_*`), admin pages `configBs5Template`/`toolsBs5tColors`,
  CSS vars `--bs5t_*`, config GROUPS "Bootstrap 5 Plugin Template Settings" / "Bootstrap 5 Plugin Template Colors"
  (groups are looked up BY TITLE — sharing lat9's "ZCA Bootstrap Colors" mixed both packages' rows),
  AJAX handler `zcAjaxBs5tSearch` (act=ajaxBs5tSearch). lat9's AJAX notifier names are kept on purpose.
- Activity check `bs5t_template_active()` walks the template inheritance chain for OUR key.
  Manifest uses `'bootstrapVersion' => 5`, deliberately NOT `'isBootstrap'` (lat9's code and
  PayPal RESTful read that flag and would emit BS4 markup / switch lat9's init on).
- Installer never touches files outside zc_plugins and never edits core settings' descriptions.
  `validateUninstall()` refuses while any language uses the template (or a child of it).
Verified both ways 2026-10-06: ours active + lat9 installed, and lat9 active + ours installed.

## Status (2026-10-06, end of day)
Commits: fork base 7c9e749 → BS5 port → AJAX search rebuild → Harbor palette + own colors group.
Verified on the sandbox with sideboxes enabled via the layout controller: sweep 27/27, checkout flow
19/19, browser audit (contrast/overflow) clean desktop + mobile, install/uninstall/reinstall clean,
admin settings + Bootstrap 5 Colors tool (only our 128 rows), AJAX search endpoint + browser behavior.

Open:
1. Dark mode — SKIPPED for now (John 2026-10-07).
2. DONE 2026-10-07: card layouts on the Bootstrap 5 grid (`tools/deck2grid.php`). card-deck/columns CSS
   now lives only in the BS4-compat stylesheet, for other plugins' markup.
3. DONE 2026-10-07: branding pass (template_info, screenshot scr_bootstrap5_template.jpg from the sandbox,
   admin texts, settings descriptions, recommended-settings notice rebuilt for 3.0.0). Credit to lat9/
   rbarbour kept in manifest, template_info, file headers and the slider-setting wiki link.
4. Admin colors tool: rework onto CSS variables / live preview (Pro candidate).
4b. Color schemes (John 2026-10-08): FREE ships 9 schemes -- Red, Orange, Yellow, Green, Blue (= Harbor,
   the default; renamed), Purple, Brown, White, Black. Data in tools/palette-data.php (tokens are ROLES:
   on-primary, link, on-cta, ...); tools/palette.php checks all 9 (76 pairs each, incl. a 3:1 "extra
   button stands out from the navbar" design check) and --apply writes only Blue into the installer
   (proved byte-identical to Harbor). tools/swatches.php -> https://test3.enightlights.com/bs5t-color-schemes.html
   for John's review. DONE 2026-10-08: Color Scheme dropdown in the colors tool. --apply also GENERATES
   admin/includes/classes/Bs5tColorSchemes.php (never hand-edit). Loading a scheme or restoring first writes
   the current colors to DIR_FS_BACKUP as bs5t_colors_{tpl}_{Ymd_His}_before_{scheme|restore}.csv ('x' mode,
   aborts if it can't); Saved Colors = Restore/Download/Delete, names validated against the listing.
   Black checked on _test300 (home, product, cart, login, contact, search, listing, site map; 375 + 1280):
   html_header.php sets data-bs-theme="dark" when the page background's luminance < 0.179, and the
   Bootstrap vars that were fixed Harbor hexes now follow settings (secondary text, code/danger, success,
   secondary/tertiary bg); dark-only border mixes in stylesheet_bs5t_colors.css. Blue's computed values
   unchanged.
4d. Pro work lives in F:\Bootstrap5Pro (plugin Bootstrap5TemplatePro; its own CLAUDE.md). It READS the free
   plugin's admin classes: Bs5tColors (backupColors/applyColors/getCurrentColorValue/getGroupId),
   Bs5tColorSchemes::SCHEMES and ::PAIRS (generated by --apply; palette-data pairs are setting keys only
   now). Keep those public signatures stable, and anything a Pro page calls must not depend on the free
   tool's page-only language file (the CSV_HEADER_* constants did: fatal on the editor's first save).
   Saved Colors labels 'editor' backups "Saving in the Color Editor".
4c. Pro plan (John 2026-10-08): TWO paid tiers. (1) Pro, the cheaper one: the five items proposed 10-07 --
   live color editor (preview + refuse-to-save below AAA), per-visitor dark mode, layout options (sticky/
   compact header, mega-menu, grid/list), product-page extras (tabs, quick view), self-hosted fonts.
   (2) Themes: industry looks complete with images -- Auto, Flowers, Jewelry, Clothing, etc. Each theme = a
   child template plugin (baseTemplate bootstrap5_template; the colors tool already keeps per-child colors).
   DECIDED (John 2026-10-08): themes REQUIRE Pro; sold one by one AND as an all-themes bundle; BUILD PRO
   (tier 1) FIRST, themes after. Images: John's UnlimPhotos account (he logs in himself). Its FAQ
   (unlimphotos.com/frequently-asked-questions.html, read 2026-10-08): the standard license covers images
   inside a template sold in fewer than 100 copies; "website templates made available for bulk resale"
   need the Extended license (29 credits per image, or contact them for a larger plan). Licenses are
   non-transferable. BUT the binding Terms (unlimphotos.com/terms.html §4.1, read 2026-10-08) are stricter:
   Standard license PROHIBITS items for resale even where the image plays a minor role; Extended allows
   them and lists "any other templates"; both are single-seat; no mass/automated downloads (§7). John's
   account: LIFETIME plan, 35 downloads/day, company JEANDRET. So assume every shipped theme image needs an
   Extended license (29 credits each) unless UnlimPhotos confirms otherwise in writing. Keep an image ledger
   per theme (UnlimPhotos ID, license type, date). Download slowly, a few at a time, with John's OK.
4a. DONE 2026-10-07: core's four sidebox templates that used BS4 `sr-only` (manufacturers_select,
   record_company_select, music_genres_select, currencies) overridden with `visually-hidden`, else verbatim.
   Same for core's modules/product_listing_alpha_sorter.php (its "Items starting with ..." label), as
   modules/bootstrap5_template/product_listing_alpha_sorter.php -- found by the _test300 audit 2026-10-07.
5. OPC: DONE 2026-10-07 with OPC v2.7.0 in the sandbox (files listed in F:\zcbs5\opc-2.7.0-files.txt):
   guest checkout end to end in the browser (order #12), AJAX shipping/total update, layouts at 375 and
   1280, audits clean. Added the one missing override, tpl_modules_checkout_one_shipping.php (OPC's
   template_default copy uses BS4 custom-control radios). One OPC finding is in PRIVATE-NOTES.md;
   the sandbox carries a marked patch. PayPal RESTful: still open (needs PayPal sandbox API credentials).
6. Release kit: LOCAL PART DONE 2026-10-07 -- readme.html, README/CHANGELOG/LICENSE, docs/*, build
   (tools/build_package.ps1 -> bootstrap5_template_v1.0.0.zip in the repo root), harness (tests/run_all.ps1:
   lint + manifest/readme/security/upgrade-guard on PHP 8.3-8.5), PHPStan both configs clean, cs-fixer
   substantive rules applied (never new_expression_parentheses: 8.4-only output). Drafts:
   docs/SUPPORT_THREAD.md, docs/PLUGIN_LIBRARY_LISTING.md, v1.0.0-changelog.md (gitignored).
   GitHub: PRIVATE repo https://github.com/dbltoe/Bootstrap_5_Template, branch master, created 2026-10-07
   (John: private; tools/ and tests/ included since nothing is public). manifest $bs5tGithubUrl stays EMPTY
   while private -- a GitHub button to a private repo 404s for store owners.
   WAITING ON JOHN: forum thread (he creates; then manifest/readme/README get the URL and the zip is
   rebuilt); myzencartzone listing (John 2026-10-07: wait); Library (on hold); making the repo public.
7. Upstream reports: in PRIVATE-NOTES.md (gitignored), on hold per John.

Tested on PHP 8.3, 8.4 and 8.5 (F:\zcbs5\set-php.ps1 switches; 8.3 run needs lat9's Bootstrap4
disabled in plugin_control, see held list).

Sandbox notes: the sandbox is plain http, so https-only code paths never run there; _test300
(https://test3.enightlights.com, ZC 3.0.0 on a real host) is the https check -- it caught a fatal
DIR_WS_HTTPS_CATALOG base href on 2026-10-07. Activating a template by DB update creates no layout_boxes rows — open the admin
Layout Boxes Controller once. curl is in spiders.txt (no session → AJAX 418); use a browser UA.
Every checkout-flow run buys product 1, and STOCK_LIMITED switches it off when it sells out: then
the sweep fails with "product 410" and category/search/manufacturer redirect to the one product
left. Not a template bug -- top it up: UPDATE products SET products_quantity=1000, products_status=1
WHERE products_id=1 (sandbox DB, done 2026-10-07 after 24 test orders).

- Security scan re-run 2026-10-11: security_scan.php now traces every SQL value from PHP tokens (56 reviewed, each with its source); hardened tpl_index_slider.php (zen_db_input on the banner group) and tpl_shopping_cart.php ((int) customer_id), both added to tools/hand-edited.txt. ZC PHPStan catalog+admin clean (negative control OK); php-cs-fixer substantive rules: 0 of 219. .gitattributes (eol=lf) added; working copies normalized to LF (git already stored LF); _test300 redeployed, identical.

- Template hooks for add-ons (Pro uses all of them; none is documented elsewhere): NOTIFY_BS5T_NAVBAR_ITEMS (common/tpl_header.php, navbar items), NOTIFY_BS5T_PRODUCT_LISTING_COLUMNS (modules/bootstrap5_template/product_listing.php, by-ref column count), NOTIFY_BS5T_PRODUCT_LISTING_TOOLBAR (templates/tpl_modules_product_listing.php), NOTIFY_BS5T_PRODUCT_INFO_AFTER_MAIN (templates/tpl_product_info_display.php, id prefix), NOTIFY_BS5T_HOME_AFTER_SLIDER (templates/tpl_index_default.php, after the home slider; added 2026-10-12 for Pro's trust strip, category tiles and promo banners).

- Type scale 2026-10-25 (John: "the font sweep ... get all fonts to their lowest compliant size", same as myzencartzone 2026-10-22 and the RRSA child template): css/stylesheet.css h1 min(1.75rem, Bootstrap RFS) / h2 1.5 / h3 1.25 / h4-h5 1.125 / h6 1rem; box + card headings (incl. .card-header.h1/.h2) 1.25rem; .badge --bs-badge-font-size max(.875rem,.75em) (Categories counts were 12px). No !important. test3 scan of 11 pages at 1111: nothing grew, h1 28, headings 18-24, min text 14; 375/320: h1 = Bootstrap RFS 27.6/26.8, no hscroll (13px there is Pro's mobile bar); worst heading contrast 8.02 light / 11.09 dark. CHANGELOG [Unreleased] + changelog.txt "Unreleased"; tag v1.0.0 NOT moved. Pro still has sub-14px text (mobile bar labels .8125rem, badge .75rem) and a 1.75rem home heading: Pro follow-up.
