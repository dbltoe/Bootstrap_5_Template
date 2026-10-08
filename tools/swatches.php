<?php
/**
 * swatches.php -- a side-by-side preview of every color scheme in palette-data.php.
 *
 *   php tools/swatches.php > bs5t-color-schemes.html
 *
 * Each scheme is drawn as a small mock storefront from the same setting => token
 * assignments the template uses, so what the page shows is what the scheme sets. Hover
 * works live, and a "Hover States" row shows each hover color without the mouse.
 */

declare(strict_types=1);

['schemes' => $schemes, 'assign' => $assign, 'pairs' => $pairs] = require __DIR__ . '/palette-data.php';

function lum(string $hex): float
{
    $hex = ltrim($hex, '#');
    $c = [];
    foreach ([0, 2, 4] as $i) {
        $v = hexdec(substr($hex, $i, 2)) / 255;
        $c[] = $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
    }
    return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}
function contrast(string $a, string $b): float
{
    [$x, $y] = [lum($a), lum($b)];
    return (max($x, $y) + 0.05) / (min($x, $y) + 0.05);
}
function h(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$labels = [
    'blue' => 'Blue (Default)', 'red' => 'Red', 'orange' => 'Orange', 'yellow' => 'Yellow', 'green' => 'Green',
    'purple' => 'Purple', 'brown' => 'Brown', 'white' => 'White', 'black' => 'Black',
];
$notes = [
    'blue' => 'The template\'s default, formerly "Harbor": harbor blue, crimson sale prices, green Add to Cart, amber checkout.',
    'red' => 'Deep red brand with a dark maroon navbar; sale prices and the active tab in a darker red.',
    'orange' => 'Orange fills carry near-black text (white on orange can\'t reach 7:1); links in a deep burnt orange.',
    'yellow' => 'Black and yellow: yellow fills with near-black text, a black navbar, and a black checkout button.',
    'green' => 'Forest green brand; Add to Cart in teal so it stands apart from the brand color.',
    'purple' => 'Deep purple brand on a lavender-tinted page.',
    'brown' => 'Warm brown brand on a parchment-tinted page.',
    'white' => 'A light store: white navbar, light gray box headers, navy links, black checkout button.',
    'black' => 'A dark store for every visitor: black and gold, with light fills carrying dark text.',
];
$show = ['page', 'ink', 'primary', 'on-primary', 'link', 'accent', 'success', 'cta', 'night', 'gold'];

ob_start();
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Bootstrap 5 Plugin Template Color Schemes</title>
<style>
:root { --ui-bg: #f4f5f7; --ui-ink: #14181d; --ui-soft: #3d4752; --ui-line: #c3ccd5; --ui-card: #ffffff; }
* { box-sizing: border-box; }
body { margin: 0; background: var(--ui-bg); color: var(--ui-ink); font: 16px/1.5 system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
.wrap { max-width: 1120px; margin: 0 auto; padding: 24px 16px 48px; }
h1 { font-size: 1.75rem; line-height: 1.25; margin: 0 0 8px; }
.lead { color: var(--ui-soft); margin: 0 0 16px; max-width: 70ch; }
.jump { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 24px; padding: 0; list-style: none; }
.jump a { display: inline-flex; align-items: center; gap: 8px; min-height: 44px; padding: 0 14px; border: 1px solid var(--ui-line); border-radius: 22px; background: var(--ui-card); color: var(--ui-ink); text-decoration: none; }
.jump a:hover { box-shadow: 0 2px 6px rgba(0,0,0,.18); }
.dot { width: 16px; height: 16px; border-radius: 50%; border: 1px solid rgba(0,0,0,.35); }
section.scheme { background: var(--ui-card); border: 1px solid var(--ui-line); border-radius: 8px; margin: 0 0 32px; padding: 16px; }
.scheme > h2 { margin: 0 0 4px; font-size: 1.5rem; line-height: 1.25; }
.check { margin: 0 0 4px; color: var(--ui-soft); }
.check strong { color: #155c37; }
.note { margin: 0 0 12px; }
.chips { display: flex; flex-wrap: wrap; gap: 6px; margin: 0 0 16px; padding: 0; list-style: none; }
.chips li { display: flex; align-items: center; gap: 6px; padding: 4px 8px; border: 1px solid var(--ui-line); border-radius: 4px; font-size: .875rem; line-height: 1.5; }
.chips code { font-family: ui-monospace, Consolas, monospace; }
.sw { width: 20px; height: 20px; border-radius: 3px; border: 1px solid rgba(0,0,0,.35); }

/* The mock store. Colors come from each scheme's own rules below. */
.store { border: 1px solid var(--ui-line); border-radius: 6px; overflow: hidden; font-size: .9375rem; }
.store a { text-decoration: underline; }
.store .nav { display: flex; flex-wrap: wrap; align-items: center; gap: 4px; padding: 4px 8px; }
.store .nav a { display: inline-flex; align-items: center; min-height: 44px; padding: 0 10px; border-radius: 4px; text-decoration: none; }
.store .nav .spacer { flex: 1; }
.store .xbtn, .store .btn, .store .tab { display: inline-flex; align-items: center; justify-content: center; min-height: 44px; padding: 0 14px; border: 1px solid; border-radius: 4px; text-decoration: none; font: inherit; cursor: pointer; }
.store .brand { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px; padding: 12px 16px; }
.store .logo { font-size: 1.5rem; font-weight: 700; }
.store .tabs { display: flex; flex-wrap: wrap; gap: 6px; padding: 0 16px 8px; }
.store .ez { display: flex; flex-wrap: wrap; padding: 0 8px; }
.store .ez a { display: inline-flex; align-items: center; min-height: 44px; padding: 0 10px; text-decoration: none; }
.store .crumb { padding: 10px 16px; }
.store .crumb a { display: inline-block; padding: 10px 0; }
.store .body { display: grid; grid-template-columns: minmax(0, 1fr) minmax(0, 2.2fr); gap: 16px; padding: 16px; }
@media (max-width: 720px) { .store .body { grid-template-columns: minmax(0, 1fr); } }
.store .box { border: 1px solid; border-radius: 6px; overflow: hidden; }
.store .box-h { margin: 0; padding: 8px 12px; font-size: 1.125rem; line-height: 1.5; font-weight: 600; display: flex; justify-content: space-between; align-items: center; }
.store .box-h a { display: inline-flex; align-items: center; min-height: 44px; margin: -8px 0; }
.store .list a { display: flex; justify-content: space-between; align-items: center; min-height: 44px; padding: 0 12px; border-top: 1px solid; text-decoration: none; }
.store .badge { display: inline-block; min-width: 28px; padding: 0 8px; border-radius: 12px; font-size: .8125rem; line-height: 1.5; text-align: center; font-weight: 600; }
.store .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; padding: 12px; }
.store .card { border: 1px solid; border-radius: 6px; padding: 10px; display: flex; flex-direction: column; gap: 6px; }
.store .img { height: 64px; border-radius: 4px; }
.store .card a.name { display: inline-block; padding: 10px 0; }
.store .price { margin: 0; }
.store .price s { margin-right: 6px; }
.store .row { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; padding: 0 16px 16px; }
.store .alert { margin: 0 16px 16px; padding: 12px 16px; border: 1px solid; border-radius: 6px; }
.store .pages { display: flex; gap: 4px; }
.store .pages a, .store .pages span { display: inline-flex; align-items: center; justify-content: center; min-width: 44px; min-height: 44px; border: 1px solid; border-radius: 4px; text-decoration: none; }
.store .stars { font-size: 1.25rem; letter-spacing: 2px; }
.store .foot { padding: 12px 16px; }
.store .frozen { padding: 12px 16px 16px; border-top: 1px dashed; }
.store .frozen p { margin: 0 0 8px; font-weight: 600; }
.store .frozen .row { padding: 0; }
</style>
<?php foreach ($schemes as $name => $t):
    $c = [];
    foreach ($assign as $k => $tok) {
        $c[substr($k, 5)] = $t[$tok];
    }
    $id = '#s-' . $name;
?>
<style>
<?= $id ?> .store { background: <?= $c['BODY_BACKGROUND_COLOR'] ?>; color: <?= $c['BODY_TEXT_COLOR'] ?>; border-color: <?= $t['line'] ?>; }
<?= $id ?> .store a { color: <?= $c['BUTTON_LINK_COLOR'] ?>; }
<?= $id ?> .store a:hover { color: <?= $c['BUTTON_LINK_COLOR_HOVER'] ?>; }
<?= $id ?> .nav { background: <?= $c['HEADER_NAV_BAR_BACKGROUND_COLOR'] ?>; }
<?= $id ?> .nav a, <?= $id ?> .nav a:hover { color: <?= $c['HEADER_NAVBAR_LINK_COLOR'] ?>; }
<?= $id ?> .nav a:hover, <?= $id ?> .f-navlink { color: <?= $c['HEADER_NAVBAR_LINK_COLOR_HOVER'] ?> !important; background: <?= $c['HEADER_NAVBAR_LINK_BACKGROUND_COLOR_HOVER'] ?>; }
<?= $id ?> .xbtn { background: <?= $c['HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR'] ?>; color: <?= $c['HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR'] ?> !important; border-color: <?= $c['HEADER_NAVBAR_EXTRA_BUTTON_BORDER_COLOR'] ?>; }
<?= $id ?> .xbtn:hover, <?= $id ?> .f-xbtn { background: <?= $c['HEADER_NAVBAR_EXTRA_BUTTON_BACKGROUND_COLOR_HOVER'] ?>; color: <?= $c['HEADER_NAVBAR_EXTRA_BUTTON_TEXT_COLOR_HOVER'] ?> !important; border-color: <?= $c['HEADER_NAVBAR_EXTRA_BUTTON_BORDER_COLOR_HOVER'] ?>; }
<?= $id ?> .brand { background: <?= $c['HEADER_WRAPPER_BACKGROUND_COLOR'] ?>; }
<?= $id ?> .tagline { color: <?= $c['HEADER_TAGLINE_TEXT_COLOR'] ?>; }
<?= $id ?> .tab { background: <?= $c['HEADER_TABS_COLOR'] ?>; color: <?= $c['HEADER_TABS_TEXT_COLOR'] ?> !important; border-color: <?= $c['HEADER_TABS_BORDER_COLOR'] ?>; }
<?= $id ?> .tab:hover, <?= $id ?> .f-tab { background: <?= $c['HEADER_TABS_COLOR_HOVER'] ?>; color: <?= $c['HEADER_TABS_TEXT_COLOR_HOVER'] ?> !important; border-color: <?= $c['HEADER_TABS_BORDER_COLOR_HOVER'] ?>; }
<?= $id ?> .tab.active { background: <?= $c['HEADER_TABS_ACTIVE_BACKGROUND_COLOR'] ?>; color: <?= $c['HEADER_TABS_ACTIVE_COLOR'] ?> !important; border-color: <?= $c['HEADER_TABS_ACTIVE_BORDER_COLOR'] ?>; }
<?= $id ?> .tab.active:hover { background: <?= $c['HEADER_TABS_ACTIVE_BACKGROUND_COLOR_HOVER'] ?>; color: <?= $c['HEADER_TABS_ACTIVE_COLOR_HOVER'] ?> !important; }
<?= $id ?> .ez { background: <?= $c['HEADER_EZPAGE_BACKGROUND_COLOR'] ?>; }
<?= $id ?> .ez a { color: <?= $c['HEADER_EZPAGE_LINK_COLOR'] ?>; }
<?= $id ?> .ez a:hover, <?= $id ?> .f-ez { color: <?= $c['HEADER_EZPAGE_LINK_COLOR_HOVER'] ?> !important; background: <?= $c['HEADER_EZPAGE_BACKGROUND_COLOR_HOVER'] ?>; }
<?= $id ?> .crumb { background: <?= $c['BODY_BREADCRUMBS_BACKGROUND_COLOR'] ?>; color: <?= $c['BODY_BREADCRUMBS_TEXT_COLOR'] ?>; }
<?= $id ?> .crumb a { color: <?= $c['BODY_BREADCRUMBS_LINK_COLOR'] ?>; }
<?= $id ?> .crumb a:hover { color: <?= $c['BODY_BREADCRUMBS_LINK_COLOR_HOVER'] ?>; }
<?= $id ?> .box { background: <?= $c['SIDEBOX_BACKGROUND_COLOR'] ?>; color: <?= $c['SIDEBOX_TEXT_COLOR'] ?>; border-color: <?= $t['line'] ?>; }
<?= $id ?> .box-h { background: <?= $c['SIDEBOX_HEADER_BACKGROUND_COLOR'] ?>; color: <?= $c['SIDEBOX_HEADER_TEXT_COLOR'] ?>; }
<?= $id ?> .box-h a { color: <?= $c['SIDEBOX_HEADER_LINK_COLOR'] ?>; }
<?= $id ?> .box-h a:hover, <?= $id ?> .f-boxh { color: <?= $c['SIDEBOX_HEADER_LINK_COLOR_HOVER'] ?> !important; }
<?= $id ?> .center .box-h { background: <?= $c['CENTERBOX_HEADER_BACKGROUND_COLOR'] ?>; color: <?= $c['CENTERBOX_HEADER_TEXT_COLOR'] ?>; }
<?= $id ?> .list a { background: <?= $c['SIDEBOX_LINK_BACKGROUND_COLOR'] ?>; color: <?= $c['SIDEBOX_LINK_COLOR'] ?>; border-color: <?= $t['line'] ?>; }
<?= $id ?> .list a:hover, <?= $id ?> .f-list { background: <?= $c['SIDEBOX_LINK_BACKGROUND_COLOR_HOVER'] ?> !important; color: <?= $c['SIDEBOX_LINK_COLOR_HOVER'] ?> !important; }
<?= $id ?> .badge { background: <?= $c['SIDEBOX_COUNTS_BACKGROUND_COLOR'] ?>; color: <?= $c['SIDEBOX_COUNTS_COLOR'] ?>; }
<?= $id ?> .card { background: <?= $c['CENTERBOX_CARD_BACKGROUND_COLOR'] ?>; color: <?= $c['CENTERBOX_TEXT_COLOR'] ?>; border-color: <?= $t['line'] ?>; }
<?= $id ?> .card:hover { background: <?= $c['CENTERBOX_CARD_BACKGROUND_COLOR_HOVER'] ?>; }
<?= $id ?> .img { background: <?= $t['surface-3'] ?>; }
<?= $id ?> .special { color: <?= $c['BODY_PRODUCTS_SPECIAL_COLOR'] ?>; font-weight: 600; }
<?= $id ?> .free { color: <?= $c['BODY_PRODUCTS_FREE_COLOR'] ?>; font-weight: 600; }
<?= $id ?> .btn.primary { background: <?= $c['BUTTON_COLOR'] ?>; color: <?= $c['BUTTON_TEXT_COLOR'] ?> !important; border-color: <?= $c['BUTTON_BORDER_COLOR'] ?>; }
<?= $id ?> .btn.primary:hover, <?= $id ?> .f-btn { background: <?= $c['BUTTON_COLOR_HOVER'] ?>; color: <?= $c['BUTTON_TEXT_COLOR_HOVER'] ?> !important; border-color: <?= $c['BUTTON_BORDER_COLOR_HOVER'] ?>; }
<?= $id ?> .btn.cart { background: <?= $c['ADD_TO_CART_BACKGROUND_COLOR'] ?>; color: <?= $c['ADD_TO_CART_TEXT_COLOR'] ?> !important; border-color: <?= $c['ADD_TO_CART_BORDER_COLOR'] ?>; }
<?= $id ?> .btn.cart:hover, <?= $id ?> .f-cart { background: <?= $c['BUTTON_IN_CART_BACKGROUND_COLOR_HOVER'] ?>; color: <?= $c['BUTTON_IN_CART_TEXT_COLOR_HOVER'] ?> !important; border-color: <?= $c['BUTTON_IN_CART_BACKGROUND_COLOR_HOVER'] ?>; }
<?= $id ?> .btn.sold { background: <?= $c['SOLD_OUT_BACKGROUND_COLOR'] ?>; color: <?= $c['SOLD_OUT_COLOR'] ?> !important; border-color: <?= $c['SOLD_OUT_BORDER_COLOR'] ?>; cursor: default; }
<?= $id ?> .btn.checkout { background: <?= $c['CHECKOUT_CONTINUE_BACKGROUND_COLOR'] ?>; color: <?= $c['CHECKOUT_CONTINUE_COLOR'] ?> !important; border-color: <?= $c['CHECKOUT_CONTINUE_BORDER_COLOR'] ?>; }
<?= $id ?> .btn.checkout:hover, <?= $id ?> .f-checkout { background: <?= $c['CHECKOUT_CONTINUE_BACKGROUND_COLOR_HOVER'] ?>; color: <?= $c['CHECKOUT_CONTINUE_COLOR_HOVER'] ?> !important; border-color: <?= $c['CHECKOUT_CONTINUE_BORDER_COLOR_HOVER'] ?>; }
<?= $id ?> .alert { background: <?= $c['ALERT_INFO_BACKGROUND_COLOR'] ?>; color: <?= $c['ALERT_INFO_COLOR'] ?>; border-color: <?= $c['ALERT_INFO_BORDER_COLOR'] ?>; }
<?= $id ?> .pages a { background: <?= $c['BUTTON_PAGEINATION_COLOR'] ?>; color: <?= $c['BUTTON_PAGEINATION_TEXT_COLOR'] ?>; border-color: <?= $c['BUTTON_PAGEINATION_BORDER_COLOR'] ?>; }
<?= $id ?> .pages a:hover, <?= $id ?> .f-page { background: <?= $c['BUTTON_PAGEINATION_COLOR_HOVER'] ?> !important; color: <?= $c['BUTTON_PAGEINATION_TEXT_COLOR_HOVER'] ?> !important; border-color: <?= $c['BUTTON_PAGEINATION_BORDER_COLOR_HOVER'] ?> !important; }
<?= $id ?> .pages span { background: <?= $c['BUTTON_PAGEINATION_ACTIVE_COLOR'] ?>; color: <?= $c['BUTTON_PAGEINATION_ACTIVE_TEXT_COLOR'] ?>; border-color: <?= $c['BUTTON_PAGEINATION_ACTIVE_COLOR'] ?>; }
<?= $id ?> .stars { color: <?= $c['BODY_RATING_STAR_COLOR'] ?>; }
<?= $id ?> .foot { background: <?= $c['FOOTER_WRAPPER_BACKGROUND_COLOR'] ?>; color: <?= $c['FOOTER_WRAPPER_TEXT_COLOR'] ?>; }
<?= $id ?> .ez.footer { background: <?= $c['FOOTER_EZPAGE_BACKGROUND_COLOR'] ?>; }
<?= $id ?> .ez.footer a { color: <?= $c['FOOTER_EZPAGE_LINK_COLOR'] ?>; }
<?= $id ?> .frozen { border-color: <?= $t['line'] ?>; }
</style>
<?php endforeach; ?>
</head>
<body>
<div class="wrap">
<h1>Bootstrap 5 Plugin Template Color Schemes</h1>
<p class="lead">Nine ready-made schemes for the free template. Each one sets all <?= count($assign) ?> color settings, and every text and background pair the template can show (<?= count($pairs) ?> pairs, at rest and on hover) is checked against WCAG AAA: 7:1 for text, 3:1 for icons and outlines. Hover over the mock stores, or compare the Hover States row under each.</p>
<ul class="jump">
<?php foreach ($schemes as $name => $t): ?>
<li><a href="#s-<?= $name ?>"><span class="dot" style="background: <?= $t['primary'] ?>"></span><?= h($labels[$name]) ?></a></li>
<?php endforeach; ?>
</ul>
<?php foreach ($schemes as $name => $t):
    $resolve = static fn(string $ref): string => str_starts_with($ref, 'token:') ? $t[substr($ref, 6)] : $t[$assign[$ref]];
    $pass = 0;
    $worst = INF;
    foreach ($pairs as [$fg, $bg, $min]) {
        $r = contrast($resolve($fg), $resolve($bg));
        $pass += $r >= $min ? 1 : 0;
        $worst = min($worst, $r / $min);
    }
?>
<section class="scheme" id="s-<?= $name ?>" aria-labelledby="h-<?= $name ?>">
<h2 id="h-<?= $name ?>"><?= h($labels[$name]) ?></h2>
<p class="check"><strong><?= $pass ?> of <?= count($pairs) ?></strong> contrast pairs pass AAA; the closest is <?= round($worst * 100) ?>% of its minimum.</p>
<p class="note"><?= h($notes[$name]) ?></p>
<ul class="chips" aria-label="<?= h($labels[$name]) ?> main colors">
<?php foreach ($show as $tok): ?>
<li><span class="sw" style="background: <?= $t[$tok] ?>"></span><span><?= h($tok) ?></span> <code><?= $t[$tok] ?></code></li>
<?php endforeach; ?>
</ul>
<div class="store" role="img" aria-label="Mock storefront in the <?= h($labels[$name]) ?> scheme">
  <div class="nav"><a href="#s-<?= $name ?>">Home</a><a href="#s-<?= $name ?>">Log In</a><a href="#s-<?= $name ?>">My Account</a><span class="spacer"></span><a class="xbtn" href="#s-<?= $name ?>">Sale</a></div>
  <div class="brand"><span class="logo">Your Store</span><span class="tagline">Tagline text in the header</span></div>
  <div class="tabs"><a class="tab active" href="#s-<?= $name ?>">Hardware</a><a class="tab" href="#s-<?= $name ?>">Software</a><a class="tab" href="#s-<?= $name ?>">DVD Movies</a><a class="tab" href="#s-<?= $name ?>">Gift Certificates</a></div>
  <div class="ez"><a href="#s-<?= $name ?>">About Us</a><a href="#s-<?= $name ?>">Privacy Notice</a><a href="#s-<?= $name ?>">Shipping</a></div>
  <div class="crumb"><a href="#s-<?= $name ?>">Home</a> :: <a href="#s-<?= $name ?>">Hardware</a> :: Graphics Cards</div>
  <div class="body">
    <div class="box">
      <p class="box-h"><span>Categories</span></p>
      <div class="list"><a href="#s-<?= $name ?>">Hardware <span class="badge">6</span></a><a href="#s-<?= $name ?>">Software <span class="badge">4</span></a><a href="#s-<?= $name ?>">DVD Movies <span class="badge">17</span></a></div>
      <p class="box-h" style="margin-top: 8px"><span>Specials</span><a href="#s-<?= $name ?>">[more]</a></p>
      <div class="list"><a href="#s-<?= $name ?>">Matrox G200 MMS</a></div>
    </div>
    <div class="box center">
      <p class="box-h"><span>New Products For October</span></p>
      <div class="cards">
        <div class="card"><div class="img"></div><a class="name" href="#s-<?= $name ?>">Matrox G400 32MB</a><p class="price">$499.99</p><span class="btn cart">Add to Cart</span></div>
        <div class="card"><div class="img"></div><a class="name" href="#s-<?= $name ?>">Microsoft IntelliMouse</a><p class="price"><s>$64.95</s><span class="special">$49.99</span></p><span class="stars" aria-hidden="true">&#9733;&#9733;&#9733;&#9733;&#9734;</span></div>
        <div class="card"><div class="img"></div><a class="name" href="#s-<?= $name ?>">Sample Free Product</a><p class="price"><span class="free">Free!</span></p><span class="btn sold">Sold Out</span></div>
      </div>
      <div class="row"><span class="btn primary">Continue Shopping</span><span class="btn checkout">Checkout</span><span class="pages"><a href="#s-<?= $name ?>">1</a><span>2</span><a href="#s-<?= $name ?>">3</a></span></div>
      <p class="alert">Info alert: your cart was saved from your last visit.</p>
    </div>
  </div>
  <div class="ez footer"><a href="#s-<?= $name ?>">My Account</a><a href="#s-<?= $name ?>">Site Map</a><a href="#s-<?= $name ?>">Contact Us</a></div>
  <div class="foot">Copyright &copy; 2026 Your Store. Powered by Zen Cart. <a href="#s-<?= $name ?>">Conditions of Use</a></div>
  <div class="frozen">
    <p>Hover States</p>
    <div class="row">
      <span class="nav" style="padding: 4px; border-radius: 4px"><a class="f-navlink" href="#s-<?= $name ?>">Navbar Link</a><a class="xbtn f-xbtn" href="#s-<?= $name ?>">Sale</a></span>
      <span class="ez" style="padding: 0; border-radius: 4px"><a class="f-ez" href="#s-<?= $name ?>">EZ-Page Link</a></span>
      <a class="tab f-tab" href="#s-<?= $name ?>">Category Tab</a>
      <span class="btn primary f-btn">Button</span>
      <span class="btn cart f-cart">Add to Cart</span>
      <span class="btn checkout f-checkout">Checkout</span>
      <span class="pages"><a class="f-page" href="#s-<?= $name ?>">3</a></span>
      <span class="list" style="min-width: 160px"><a class="f-list" href="#s-<?= $name ?>" style="border-top: 0">Sidebox Link</a></span>
      <span class="box-h" style="border-radius: 4px"><a class="f-boxh" href="#s-<?= $name ?>" style="margin: 0">[more]</a></span>
    </div>
  </div>
</div>
</section>
<?php endforeach; ?>
<p class="lead">Generated from tools/palette-data.php in the Bootstrap 5 Plugin Template repository; the same data the colors tool will load.</p>
</div>
</body>
</html>
<?php
echo ob_get_clean();
