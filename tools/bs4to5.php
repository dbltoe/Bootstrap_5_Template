<?php
/**
 * bs4to5.php -- the mechanical Bootstrap 4 -> 5 pass over the storefront tree.
 *
 *   php tools/bs4to5.php <plugin version dir> [--dry-run]
 *
 * Runs over catalog/ only (the admin side uses Zen Cart's own admin styling). Every rule
 * was written against a survey of what the forked template actually contains, so each
 * one targets real markup; rules are token-bounded so the template's own classes that
 * merely LOOK like Bootstrap utilities (pl-dp, pl-model, pl-weight ... in the product
 * listing) and CSS properties (font-weight:) are left alone.
 *
 * What it deliberately does NOT do -- these are structural and are converted by hand:
 *   - close buttons' inner &times; / icon (btn-close draws its own)
 *   - input-group-append / input-group-prepend wrappers
 *   - card-deck / card-columns (kept, and defined in stylesheet_bs5t_layout.css)
 */

declare(strict_types=1);

$dry = in_array('--dry-run', $argv, true);
$args = array_values(array_filter(array_slice($argv, 1), fn($a) => $a !== '--dry-run'));
if (count($args) !== 1 || !is_dir($args[0] . '/catalog')) {
    fwrite(STDERR, "usage: php bs4to5.php <plugin version dir> [--dry-run]\n");
    exit(2);
}
$root = rtrim(str_replace('\\', '/', $args[0]), '/') . '/catalog';

// A class-like token: not glued to another word character or hyphen on either side.
$L = '(?<![\w-])';
$R = '(?![\w-])';

$rules = [
    // data-* API attributes gained a bs- namespace.
    'data-* -> data-bs-*' => [
        '/\bdata-(toggle|target|dismiss|ride|slide-to|slide|parent|interval|placement|content|backdrop|keyboard|pause|wrap|touch|offset|spy|trigger|delay|container|boundary|reference|display)=/',
        'data-bs-$1=',
    ],

    // Left/right became start/end (RTL-aware).
    'margin/padding l/r -> s/e' => [
        "/{$L}([mp])([lr])-((?:sm|md|lg|xl|xxl)-)?([0-5]|auto){$R}/",
        fn($m) => $m[1] . ($m[2] === 'l' ? 's' : 'e') . '-' . $m[3] . $m[4],
    ],
    'float/text left/right -> start/end' => [
        "/{$L}(float|text)-((?:sm|md|lg|xl|xxl)-)?(left|right){$R}/",
        fn($m) => $m[1] . '-' . $m[2] . ($m[3] === 'left' ? 'start' : 'end'),
    ],
    'dropleft/dropright -> dropstart/dropend' => [
        "/{$L}drop(left|right){$R}/",
        fn($m) => $m[1] === 'left' ? 'dropstart' : 'dropend',
    ],

    // Renamed helpers.
    'sr-only -> visually-hidden' => ["/{$L}sr-only(-focusable)?{$R}/", 'visually-hidden$1'],
    'font-weight-* -> fw-*' => ["/{$L}font-weight-(bold|bolder|normal|light|lighter){$R}/", 'fw-$1'],
    'font-italic -> fst-italic' => ["/{$L}font-italic{$R}/", 'fst-italic'],
    'badge-{color} -> text-bg-{color}' => ["/{$L}badge-(primary|secondary|success|danger|warning|info|light|dark){$R}/", 'text-bg-$1'],
    'badge-pill -> rounded-pill' => ["/{$L}badge-pill{$R}/", 'rounded-pill'],
    'no-gutters -> g-0' => ["/{$L}no-gutters{$R}/", 'g-0'],
    'form-group -> mb-3' => ["/{$L}form-group{$R}/", 'mb-3'],
    'form-control-file -> form-control' => ["/{$L}form-control-file{$R}/", 'form-control'],
    'form-inline -> flex utilities' => ['/class="form-inline"/', 'class="d-flex flex-wrap align-items-center gap-2"'],
    'close -> btn-close' => ['/class="close(?=[ "])/', 'class="btn-close'],

    // Bootstrap 5 declares list-group item padding as variables ON .list-group; an item whose
    // container has only .list-group-flush (enough in Bootstrap 4) renders with no padding.
    'list-group-flush needs list-group' => ['/class="list-group-flush(?=[ "])/', 'class="list-group list-group-flush'],

    // Custom form controls folded into .form-check / .form-select. Combinations first,
    // exactly as the survey found them, then the single tokens.
    'custom radio/checkbox wrappers -> form-check' => [
        "/{$L}custom-control custom-(?:radio|checkbox)( custom-control-inline)?{$R}/",
        fn($m) => 'form-check' . (!empty($m[1]) ? ' form-check-inline' : ''),
    ],
    'custom-control-input -> form-check-input' => ["/{$L}custom-control-input{$R}/", 'form-check-input'],
    'custom-control-label -> form-check-label' => ["/{$L}custom-control-label{$R}/", 'form-check-label'],
    'custom-control-inline -> form-check-inline' => ["/{$L}custom-control-inline{$R}/", 'form-check-inline'],
    'custom-select -> form-select' => ["/{$L}custom-select(-sm|-lg)?{$R}/", 'form-select$1'],
    'lone custom-control -> form-check' => ["/{$L}custom-control{$R}/", 'form-check'],
    'lone custom-radio/checkbox -> (dropped)' => ["/ ?{$L}custom-(?:radio|checkbox){$R}/", ''],
];

$totals = array_fill_keys(array_keys($rules), 0);
$changedFiles = 0;
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS));
foreach ($it as $file) {
    $path = str_replace('\\', '/', $file->getPathname());
    // The BS4 compatibility layer DEFINES the old class names and data-* attributes on
    // purpose; converting it would delete the very rules it exists to provide.
    if (!preg_match('/\.(php|js|css)$/', $path) || preg_match('/\.min\.(js|css)$/', $path) || str_contains($path, 'bs4compat')) {
        continue;
    }
    $orig = $data = file_get_contents($path);
    foreach ($rules as $name => [$re, $to]) {
        $data = is_callable($to)
            ? preg_replace_callback($re, $to, $data, -1, $n)
            : preg_replace($re, $to, $data, -1, $n);
        $totals[$name] += $n;
    }
    if ($data !== $orig) {
        $changedFiles++;
        if (!$dry) {
            file_put_contents($path, $data);
        }
    }
}

printf("%s%d files changed\n", $dry ? '[dry run] ' : '', $changedFiles);
foreach ($totals as $name => $n) {
    printf("  %5d  %s\n", $n, $name);
}
