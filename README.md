# Bootstrap 5 Plugin Template

Version 1.0.3 · Zen Cart 3.0.0 · PHP 8.3 through 8.5 · GPL v2 · by myZenCartZone.com (dbltoe)

A responsive storefront template for Zen Cart 3.0.0 on Bootstrap 5.3 and Font Awesome 7, installed, upgraded and removed from Plugin Manager.

## What it is

A responsive storefront template for Zen Cart 3.0.0, built on **Bootstrap 5.3** and **Font Awesome 7**. It's an *encapsulated* template: everything lives in one folder under `zc_plugins/`, and it's installed, upgraded and removed from Plugin Manager. It never writes a file outside its own folder.

- Every page of the storefront, the account pages and the three-page checkout, rebuilt on Bootstrap 5's grid and components.
- Nine color schemes (Blue, the default, plus Red, Orange, Yellow, Green, Purple, Brown, White and Black), each with every text and background pairing at **WCAG AAA** contrast, at rest and on hover. Load one, or change any color, under **Tools > Bootstrap 5 Colors**.
- An optional as-you-type product search, rewritten without jQuery, that works from the keyboard and with screen readers.
- A **Skip to Main Content** link on every page, the first thing a keyboard user reaches.
- Works with **One-Page Checkout**, and keeps markup from plugins written for the Bootstrap 4 template working.
- Can be installed beside lat9's ZCA Bootstrap template (Bootstrap 4) without either one affecting the other.

## Requirements

- Zen Cart **3.0.0** (encapsulated templates arrived in 3.0.0; earlier versions can't use this package).
- PHP **8.3, 8.4 or 8.5**, the versions Zen Cart 3.0.0 supports.
- By default your shoppers' browsers load Bootstrap 5.3.8, Font Awesome 7.3.1 and jQuery 3.7.1 from public CDNs (cdn.jsdelivr.net, cdnjs.cloudflare.com and code.jquery.com). Each file is pinned to its exact version and checked by its integrity hash, so a changed file is refused rather than run. If your site sends a Content-Security-Policy header, allow those three hosts, or set **Load Bootstrap, jQuery and Font Awesome From** to *This Store* to serve the same files, shipped in the template's `catalog/vendor/` folder, from your own server. (Bootstrap and jQuery are MIT licensed; Font Awesome Free's CSS is MIT and its fonts SIL OFL 1.1. Their license files are beside them.)

## Installing

1. Upload the `zc_plugins/Bootstrap5Template` folder from this package into your store's `zc_plugins/` folder.
2. In your admin, open **Modules > Plugin Manager**, select **Bootstrap 5 Plugin Template** and click **Install**.
3. Open **Tools > Template Selection**, edit the template for your language and choose **Bootstrap 5 Plugin Template (Version 1.0.3)**.
4. Open **Tools > Layout Boxes Controller** once. Zen Cart creates the template's sidebox settings the first time that page is opened for it; until then no sideboxes show.

The install adds two admin pages: **Configuration > Bootstrap 5 Plugin Template Settings** and **Tools > Bootstrap 5 Colors**.

Once it's installed, a superuser can open this guide from the **ReadMe** button in Plugin Manager.

## After installing

- **Sideboxes.** Turn on the sideboxes you want in **Tools > Layout Boxes Controller**. To show a search box (or the AJAX search button) in the header, turn on `search_header.php` there.
- **Recommended settings.** When you choose the template in Template Selection and some of Zen Cart's own settings differ from those the template is designed around (CSS buttons, products per row and the like), a notice names a log file in your `logs/` folder. It holds the SQL that applies the recommended values; paste it into **Tools > Install SQL Patches** if you want them. Nothing is changed automatically.

## Configuration

Everything is under **Configuration > Bootstrap 5 Plugin Template Settings**.

| Setting | Default | What it does |
| --- | --- | --- |
| Load Bootstrap, jQuery and Font Awesome From | CDN | *CDN* loads the three libraries from jsDelivr, code.jquery.com and cdnjs. *This Store* serves the same files, shipped with the template, from your own server, so the page needs no connection to those sites before it can draw; phones on slow connections feel it most (Lighthouse's *render-blocking requests*). |
| Header Container Type | container-fluid | Full-width (`container-fluid`) or fixed-width (`container`) header. |
| Main Content Container Type | container-fluid | The same choice for the sideboxes and page content. |
| Footer Container Type | container-fluid | The same choice for the footer. |
| Responsive Left Column Width | 3 | Grid columns (out of 12) for the left sideboxes on large screens. The three column widths must add up to 12. |
| Responsive Center Column Width | 6 | Grid columns (out of 12) for the page content on large screens. The three column widths must add up to 12. |
| Responsive Right Column Width | 3 | Grid columns (out of 12) for the right sideboxes on large screens. The three column widths must add up to 12. |
| Float the Add Selected to Cart Button? | Always | Keeps the product listing's Add Selected to Cart button in view: Always, Small Devices Only or Never. |
| Enable Header Position 1–3 / Footer Position 1–3 Carousel Feature | false | Shows the banners in that position as a carousel instead of a single banner. |
| Enable Bootstrap Modal Image Popups | Yes | Opens product images in a pop-up on the page. Set to No if you use another image-display plugin. |
| Use Bootstrap Additional Image Carousel | 0 | 1 shows additional images in one pop-up you can page through; 0 opens each in its own. |
| Display the Manufacturer Box on Product Pages | 1 | 1 shows the manufacturer box on product pages; 0 hides it. |
| Display the Notifications Box on Product Pages | 1 | 1 shows the product-notifications box; 0 hides it. |
| Product Info Pricing Location | Both | For products with attributes: show the price above the attributes, below them, or both. |
| Sideboxes as Carousels | (empty) | Comma-separated sideboxes to show as carousels: `best_sellers`, `featured`, `reviews`, `specials`, `whats_new`. |
| Sideboxes Carousels to Fade | (empty) | Which of those fade instead of sliding. |
| Reviews Sidebox: Hide Without Reviews? | false | true hides the Reviews sidebox when there is no approved review to show (on a product page, none for that product) instead of showing the write-a-review or no-reviews text. |
| Featured Centerbox as Carousel? | (empty) | Shows the Featured centerbox as a carousel: products per slide on large and medium screens, for example `3, 2`, with `;fade` at the end to fade. Empty shows a grid. |
| New Centerbox as Carousel? | (empty) | The same for the New Products centerbox. |
| Specials Centerbox as Carousel? | (empty) | The same for the Specials centerbox. |
| Enable AJAX Search? | false | Replaces the header search box with the AJAX search (see AJAX search below). |
| AJAX Search: Max Results | 8 | How many matching products the search shows. |
| AJAX Search: Image Width / Image Height | 50 / 50 | Thumbnail size in the search results. |
| AJAX Search: Include Descriptions? | false | Also search product descriptions (slower on large catalogs). |
| Home Slider: "Banner Manager" Group | HomeSlider | The banner group whose banners form the home-page slider. |
| Home Slider: Image Width / Image Height | 1170! / 400! | The slider image size. |

## Colors

**Tools > Bootstrap 5 Colors** lists all 129 of the template's colors: the page, links, buttons, header, navigation bar, category tabs, sideboxes, centerboxes, add-to-cart and checkout buttons, sale prices, and more. Change a value, click **Save All**, and the storefront uses it on the next page load. You can filter the list by title or by color, and **Download CSV** / **Upload CSV** save and restore a whole set of colors.

**Color Scheme** sets all 129 colors at once. There are nine: **Blue** (the default: deep harbor blue for the brand, crimson for sale prices, forest green for add-to-cart and amber for the checkout buttons, on a white page), **Red**, **Orange**, **Yellow**, **Green**, **Purple**, **Brown**, **White** and **Black** (a dark store). In every scheme each pairing of text and background reaches 7:1 contrast (WCAG AAA), at rest and on hover. The tool says which scheme your colors match, if any. If you change a color, check it against the colors it sits on.

Before a scheme is loaded, your current colors are saved. **Saved Colors** lists every saved set, newest first, with **Restore**, **Download** and **Delete**; restoring saves the colors it replaces, too, so nothing is lost. The files are kept in your admin's `backups` folder, which is closed to the web.

Bootstrap's own components follow your colors too: links, the primary color, form focus rings, muted text and error text all take their values from these settings. When the page background is dark, as in Black, the template switches Bootstrap to its dark mode, so form fields, select arrows, close buttons and alerts are drawn for a dark page.

> A color set to `not-set` falls back to the page's inherited color. The tool shows a *Use Default?* checkbox beside it to restore the palette value.

## AJAX search

With *Enable AJAX Search?* on, the header shows a search button (turn on `search_header.php` in the Layout Boxes Controller). It opens a search window that lists matching products as the customer types.

- Results appear from the third character, by product name and model (and description, if you turn that on).
- The arrow keys move between the search field and the results; a screen reader hears how many products matched.
- **Enter** runs the full search page, and so does the **Search** button, so searching works even if scripts are blocked.
- **View All Results** opens the full results for what was typed.

## Carousels and banners

Sideboxes, the Featured, New and Specials centerboxes, the six banner positions and a home-page slider can each be shown as a carousel; see Configuration above. The home slider shows the banners in the Banner Manager group named in *Home Slider: "Banner Manager" Group*. Carousels pause while the page is in a background tab.

## Checkout and One-Page Checkout

The three-page checkout (shipping, payment, confirmation) lays out in two columns on large screens and one on phones. The template also includes its own templates for **One-Page Checkout**, so OPC's checkout, guest checkout and account pages use Bootstrap 5 styling. It's been tested with One-Page Checkout 2.7.0. Install OPC as its own instructions say for a Bootstrap template: its `YOUR_TEMPLATE` folders aren't needed.

## Other plugins' Bootstrap 4 markup

Some plugins, and a few of Zen Cart's own modules, still produce markup written for Bootstrap 4: class names such as `form-group`, `custom-select` or `text-right`, and `data-toggle` attributes. Bootstrap 5 dropped those. The template includes a small compatibility layer (`stylesheet_bs5t_bs4compat.css` and `jscript_bs5t_bs4compat.js`) that keeps that markup looking and working right, including pop-ups and toggles added to the page later.

## Alongside the ZCA Bootstrap template

This template and the ZCA Bootstrap template (the Bootstrap 4 version for Zen Cart 3.0.0) can be installed at once, so you can switch between them in Template Selection: each keeps its own settings, colors and admin pages, and neither one's code runs on the other's pages. Settings aren't copied from one to the other.

## Customizing: child templates

Edits made inside `zc_plugins/Bootstrap5Template/` are replaced on the next upgrade. To customize, make a **child template**: a small encapsulated template of your own that uses this one as its base and holds only what you change.

```
zc_plugins/MyStoreTemplate/v1.0.0/manifest.php
zc_plugins/MyStoreTemplate/v1.0.0/catalog/includes/templates/my_store/template_info.php
zc_plugins/MyStoreTemplate/v1.0.0/catalog/includes/templates/my_store/css/stylesheet_zz_my_store.css
```

The manifest names the child template and its base:

```
'template' => [
    'key' => 'my_store',
    'baseTemplate' => 'bootstrap5_template',
],
```

Install it in Plugin Manager, choose it in Template Selection and open the Layout Boxes Controller once. Everything you don't override comes from the Bootstrap 5 Plugin Template, and its settings, colors and search still apply. To change a template file, copy it from `bootstrap5_template` to the same place under `my_store` and edit the copy. While a child template is in use, Plugin Manager won't uninstall the Bootstrap 5 Plugin Template.

Stylesheets load in alphabetical order across both templates, so name yours to sort after `stylesheet_bs5t_colors.css`, for example `stylesheet_zz_my_store.css`, and its rules win. A file with the same name as one of the template's replaces it.

## Upgrading

Upload the new version's folder beside the old one in `zc_plugins/Bootstrap5Template/`, then click **Upgrade** in Plugin Manager. Your settings and colors are kept.

## Uninstalling

First choose another template in **Tools > Template Selection** (Plugin Manager refuses to uninstall the template while it, or a child template built on it, is in use). Then click **Uninstall**. Uninstalling removes the template's settings, its colors and its two admin pages. Colors saved by the colors tool stay in your admin's `backups` folder (files named `bs5t_colors_…csv`); delete them there if you no longer want them.

## Troubleshooting

| What you see | What to check |
| --- | --- |
| No sideboxes | Open **Tools > Layout Boxes Controller** once for the template, then turn on the sideboxes you want. |
| No search in the header | Turn on `search_header.php` in the Layout Boxes Controller. |
| The page looks unstyled | The browser couldn't load Bootstrap from the CDN: check a Content-Security-Policy header or a firewall that blocks cdn.jsdelivr.net, cdnjs.cloudflare.com or code.jquery.com. |
| A color doesn't change | Make sure you clicked **Save All**; a color set to `not-set` uses the inherited color. |
| Uninstall is refused | Choose another template in Template Selection first, including for every language. |
| A notice about settings after choosing the template | That's the recommended-settings check; see After installing above. It's safe to ignore. |

## Support

Support is available through https://myzencartzone.com. The download also carries `docs/INSTALL.md`, `docs/CONFIGURATION.md`, `docs/CUSTOMIZING.md` and `docs/COMPATIBILITY.md` for more detail on installing, every setting, child templates and what was tested where.

## Donations

This plugin is free. If it has saved you time or money, a donation is always welcome.

- Donate to JEANDRET, who maintains this plugin: https://myzencartzone.com/index.php?main_page=page&id=215
- Donate to Zen Cart, the free, open-source software this plugin runs on: https://www.zen-cart.com/donate

## Changelog

See `CHANGELOG.md`. Version 1.0.3 replaces readme.html with this guide, opened from the ReadMe button in Plugin Manager.

## License

Bootstrap 5 Plugin Template is free software under the GNU General Public License, version 2 (https://www.gnu.org/licenses/old-licenses/gpl-2.0.html); the full text is in `LICENSE`. Copyright © 2026 myZenCartZone.com (dbltoe).
