# Configuration

## Configuration > Bootstrap 5 Plugin Template Settings

| Setting | Default | What it does |
|---|---|---|
| Load Bootstrap, jQuery and Font Awesome From | CDN | *CDN*: jsDelivr, code.jquery.com and cdnjs. *This Store*: the same files (same integrity hashes) from the template's own `catalog/vendor/` folder, so no extra connections before the first paint. |
| Header / Main Content / Footer Container Type | container-fluid | Full-width (`container-fluid`) or fixed-width (`container`) for that area. |
| Responsive Left / Center / Right Column Width | 3 / 6 / 3 | Grid columns (of 12) for the left sideboxes, the page and the right sideboxes on large screens; must add up to 12. |
| Float the Add Selected to Cart Button? | Always | Keeps the product listing's Add Selected to Cart button in view: Always, Small Devices Only, Never. |
| Enable Header Position 1-3 / Footer Position 1-3 Carousel Feature | false | That banner position as a carousel. |
| Enable Bootstrap Modal Image Popups | Yes | Product images in an on-page pop-up; No when another image plugin handles them. |
| Use Bootstrap Additional Image Carousel | 0 | 1: one pop-up you page through; 0: one per image. |
| Display the Manufacturer Box on Product Pages | 1 | 1 shows it, 0 hides it. |
| Display the Notifications Box on Product Pages | 1 | 1 shows it, 0 hides it. |
| Product Info Pricing Location | Both | With attributes: price above them, below them, or both. |
| Sideboxes as Carousels | (empty) | Comma-separated: `best_sellers`, `featured`, `reviews`, `specials`, `whats_new`. |
| Sideboxes Carousels to Fade | (empty) | Which of those fade rather than slide. |
| Reviews Sidebox: Hide Without Reviews? | false | true: no Reviews sidebox unless there's an approved review to show (on a product page, for that product). false: Zen Cart's write-a-review / no-reviews text. |
| Featured / New / Specials Centerbox as Carousel? | (empty) | Products per slide on large and medium screens, e.g. `3, 2`; add `;fade` to fade. Empty: a grid. |
| Enable AJAX Search? | false | Header search button opening the as-you-type search. |
| AJAX Search: Max Results | 8 | Products listed. |
| AJAX Search: Image Width / Image Height | 50 / 50 | Thumbnail size. |
| AJAX Search: Include Descriptions? | false | Also search descriptions. |
| Home Slider: "Banner Manager" Group | HomeSlider | The banner group used for the home-page slider. |
| Home Slider: Image Width / Image Height | 1170! / 400! | Slider image size. |

The read-only **Bootstrap 5 Plugin Template Version** shows the installed version.

## Tools > Bootstrap 5 Colors

All 129 color settings, grouped by area (body, buttons, header, navigation bar, category tabs, EZ-Page bars, footer, sideboxes, centerboxes, add-to-cart, checkout, sold-out, carousels, primary address). Edit, then **Save All**. Filter by title or color; **Download CSV** / **Upload CSV** export and import a whole scheme.

Defaults are the "Harbor" palette. Every text/background pairing the stylesheet can produce reaches 7:1 (WCAG AAA) at rest and on hover; the pairings and the check live in the repository's `tools/palette.php`. The template also maps these settings onto Bootstrap's own CSS variables (`--bs-link-color`, `--bs-primary`, `--bs-body-*`, the focus ring), so Bootstrap components follow them; it emits an `r, g, b` triplet for each color for that purpose.

A color set to `not-set` falls back to the inherited color; the tool offers **Use Default?** beside it.
