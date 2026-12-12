# Changelog

## [1.0.3] - 2026-11-11

- **readme.html is replaced by README.md.** The ReadMe button in Plugin Manager opens it inside the admin, for superusers only, in its own window (`index.php?cmd=bootstrap5_template_readme`); it is no longer a public file under `zc_plugins/`. The same README.md is at the root of the download.
- **New setting: Load Bootstrap, jQuery and Font Awesome From** (*CDN* by default, so nothing changes until you choose). *This Store* serves Bootstrap 5.3.8, jQuery 3.7.1 and Font Awesome 7.3.1 from copies shipped in the template's `catalog/vendor/` folder, byte-for-byte the CDN files (the same integrity hashes are checked). The page then needs no connection to jsDelivr, code.jquery.com or cdnjs before it can draw, which Lighthouse reports as *render-blocking requests* on phones. Upgrading adds the setting.
- **New: a Skip to Main Content link** on every page (WCAG 2.4.1). It's the first thing the Tab key reaches, hidden until then, and it appears over the page's top-left corner without moving anything. It moves focus to the page's main content. The link carries the page's own address, because Zen Cart's `<base href>` would otherwise send a bare `#main-content` to the home page. The text is `BS5T_SKIP_TO_MAIN_CONTENT` in the template's language file.
- **Fix: the product image pop-up's photos had no useful alternative text.** The large photos in the pop-up carousel were drawn without a title, so Zen Cart gave each one its generic "A generic image" text. They now use the product's name, as the thumbnails under them already did.
- **Fix: no carousel could be worked from the keyboard.** Previous, Next and the slide buttons were links with no address, so the Tab key skipped them. In every carousel (the image pop-up, the New, Featured and Specials centerboxes, the header banner carousels and the home page slider) they are now real buttons with a focus ring.
  - Previous and Next have their names for screen readers (in the pop-up they had none), and their arrows are shown at full strength. Bootstrap's 50% left them under 3:1.
  - The banner carousels' slide buttons are named "Slide 2 of 4" and so on, and each is 44 x 44 px. They now sit on the banner's bottom edge, inside it, so they never reach over the content below.
  - The pop-up's thumbnails are named "Photo 2 of 11" and so on, are no longer dimmed, and a frame marks the photo on show. The names are `BS5T_CAROUSEL_SLIDE_N_OF_M` and `BS5T_CAROUSEL_PHOTO_N_OF_M` in the template's language file.
- **Fix: an empty `HEADER_LOGO_IMAGE` printed a broken logo image.** With the logo image set to an empty string, the header now leaves out the logo, and the tagline (or the "Header Position 2" banner) takes the full width. With no tagline and no banner either, the header prints no branding block at all. The space under the navigation bar stays as it was.

Upgrading: put the v1.0.3 folder beside the old one and click **Upgrade** in Admin > Modules > Plugin Manager. Your settings and colors are kept.

## [1.0.2] - 2026-11-08

Three fixes from lat9's ZCA Bootstrap v3.8.1, which this template is forked from. The release files were updated on 2026-12-06, still as version 1.0.2, to add the Media Manager fix at the end of this list.

- The hidden Back to Top button no longer catches clicks. It was invisible but still there, so on the shopping cart page it covered the right edge of the Checkout button until the page was scrolled. It now also stays out of the keyboard tab order while hidden (lat9 GitHub #567).
- Split login (Use Split-Login Mode, or PayPal Express Checkout enabled): Returning Customers now comes before New Customers. The sign-in email field is focused when the page opens, and with create-account above it the browser scrolled the create-account section out of view (lat9 GitHub #570).
- Centerbox carousels (New, Featured, Specials) no longer show their products stacked down the page for a moment before the slides appear. The products stay in one row until the script builds the slides, and the slides are built as soon as the page is ready instead of after every image has loaded (lat9 GitHub #572).
- **Fix: stray `</div>` tags on music products without media.** In `tpl_modules_media_manager.php` the Media Manager card's two closing tags sat outside its `$zv_product_has_media` check, so a music product with no media collections printed two `</div>` tags with no opening ones. They closed the product page's own containers early and broke its layout. The card now opens and closes only when there is media to show, as in Zen Cart's own template.

## [1.0.1] - 2026-11-02

- New setting **Reviews Sidebox: Hide Without Reviews?** (Configuration > Bootstrap 5 Plugin Template Settings, default `false`). Set to `true`, the Reviews sidebox appears only when there's an approved review to show (on a product page, one for that product) instead of Zen Cart's "write a review" or "no reviews" text. Done in the template's own copy of the sidebox module; Zen Cart's file is untouched.
- Plugin Manager's Upgrade now adds settings a newer release introduces, keeps every value the store has set, and updates the version shown in the settings.

## [1.0.0] - 2026-10-22

First release. The release files were updated on 2026-10-25, still as version 1.0.0, to add the type scale and the three layout fixes at the end of this list.

- An encapsulated storefront template for Zen Cart 3.0.0 (PHP 8.3 to 8.5) on Bootstrap 5.3.8 and Font Awesome 7.3.1, with jQuery 3.7.1 kept for Zen Cart and the plugins that still use it. All three load from public CDNs, pinned to exact versions with Subresource Integrity hashes.
- Forked from lat9's encapsulated ZCA Bootstrap template (Bootstrap 4.6.2, branch `encapsulation`). Every function, class, setting, admin page, settings group and CSS variable is renamed (`bs5t_` / `BS5T_`), and the template recognizes itself through Zen Cart 3.0.0's template inheritance chain rather than a shared `isBootstrap` flag, so both packages can be installed at once.
- Bootstrap 5 throughout: `data-bs-*` attributes, start/end utilities, `.form-check` / `.form-select`, `.btn-close`, `.visually-hidden`; `.card-deck` and `.card-columns` replaced by the grid (centerboxes flow 1 / 2 / N per row; checkout in two columns from 992px); native Bootstrap 5 modal calls.
- Nine color schemes for all 129 color settings (Blue, the default, plus Red, Orange, Yellow, Green, Purple, Brown, White and Black), every pairing at 7:1 (WCAG AAA) at rest and on hover; Bootstrap's link, primary, focus, secondary-text and error colors follow the settings; form-field outlines reach 3:1. A dark page background switches Bootstrap to its dark mode.
- Tools > Bootstrap 5 Colors loads a scheme in one step, saving the current colors first; Saved Colors restores, downloads or deletes them.
- AJAX search rebuilt without jQuery: a real search form (Enter and the Search button work without scripts), aborted stale requests, a live status line, arrow-key navigation, a View All Results link carrying the keyword.
- One-Page Checkout 2.7.0: the template's OPC templates, plus the shipping-choices override OPC's own copy needed for Bootstrap 5.
- A Bootstrap 4 compatibility layer (styles plus a `data-toggle` bridge and bare `.modal()` shim) for markup from plugins and core modules.
- Admin: Configuration > Bootstrap 5 Plugin Template Settings and Tools > Bootstrap 5 Colors. Selecting the template in Template Selection reports Zen Cart settings that differ from the template's recommendations and writes the SQL to apply them; nothing is changed automatically.
- Install never writes outside `zc_plugins/`; uninstall removes every setting and both admin pages, and is refused while the template or a child of it is in use.
- Hooks for add-ons: `NOTIFY_BS5T_PRODUCT_LISTING_COLUMNS` and `NOTIFY_BS5T_PRODUCT_LISTING_TOOLBAR` (a listing's layout and a place above its products), `NOTIFY_BS5T_NAVBAR_ITEMS` (extra navbar items), `NOTIFY_BS5T_PRODUCT_INFO_AFTER_MAIN` (product page) and `NOTIFY_BS5T_HOME_AFTER_SLIDER` (home page, below the slider). The color roles and each scheme's role values are published for add-ons that build palettes.
- Accessibility: 44px targets for listing-card links and dialog close buttons (search, image, quantity discounts); the fixed navbar leaves room so keyboard focus never lands under it; the colors tool has a landmark, labels, readable text and keyboard access; the readme meets AAA contrast.
- The main navigation bar gets back Bootstrap 4's 1rem side padding (Bootstrap 5 gives `.navbar` none), so a store name or logo mark and the menu button no longer touch the bar's edges.
- Hardening: the home slider's banner group is escaped and the cart sidebox's gift-voucher query casts the customer id.
- Fixed from the forked code: `site_map` and `page_not_found` fatals; a stale minified AJAX search script served by default; colors never applied (CSS variable names); navbar dropdown text losing contrast; the best-sellers carousel's stray text; the recommended-settings check never running on 3.0.0; the colors tool failing without the original package installed.
- A smaller type scale, each size the smallest that still meets accessibility: page headings h1 28px (Bootstrap's own smaller size on narrow screens), h2 24px, h3 20px, h4 and h5 18px, h6 16px, where Bootstrap 5 uses 40/32/28/24/20/16px. Box and card headings are 20px, including card headers marked up as h1/h2. Body text, links, menus, buttons and prices are unchanged at 1rem, and badges (the Categories box's item counts) go from 12px to 14px, so no text is under 0.875rem. Everything stays in rem for browser text size and zoom, no heading grows at any width, and every heading under 24px keeps 7:1 (WCAG AAA) contrast in light and dark mode.
- A side column with no sideboxes switched on in Layout Boxes Controller is no longer drawn as empty space; the center column takes its width (GitHub #3).
- The product listing's Price heading sets its width (the Price Column Width setting) as CSS; the `width` attribute on `<th>` is obsolete HTML (GitHub #2).
- The product description runs full width below the picture and the price/options/cart column instead of down the left half, so a long description no longer leaves empty space beside it (GitHub #5). The Pro add-on's Product Tabs still gather it as before.
