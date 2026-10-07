<?php
/**
 * deck2grid.php -- replace Bootstrap 4's .card-deck / .card-columns in page templates with
 * the Bootstrap 5 grid. Structure-aware: it follows <div> nesting line by line, so each
 * card is wrapped where it really opens and closes, inside whatever PHP conditional holds it.
 *
 *   php tools/deck2grid.php <template file> [--split=<card id>] [--write]
 *
 * .card-deck  -> .row.g-3; each DIRECT child .card is wrapped in .col-12.col-sm (equal
 *                widths side by side from 576px, stacked below -- what .card-deck did) and
 *                gets .h-100 (equal heights) instead of .mb-3 (the gutter spaces them).
 * .card-columns -> .row with two .col-lg-6 columns, split immediately before the card whose
 *                id is given with --split (its line, or the `<?php if` / `<!--bof` lines
 *                directly above it, so a conditional card moves as a whole). Bootstrap 5 has
 *                no masonry; an explicit split keeps reading order and never leaves gaps.
 *
 * Without --write it prints a unified-style listing of changed lines and checks that the
 * file still has as many <div as </div>.
 */

declare(strict_types=1);

$file = $argv[1] ?? '';
$split = null;
$splitAfter = null;
$write = in_array('--write', $argv, true);
foreach ($argv as $a) {
    if (str_starts_with($a, '--split=')) {
        $split = substr($a, 8);
    }
    if (str_starts_with($a, '--split-after=')) {
        $splitAfter = substr($a, 14);
    }
}
if (!is_file($file)) {
    fwrite(STDERR, "usage: php deck2grid.php <file> [--split=<card id>] [--write]\n");
    exit(2);
}

$raw = file_get_contents($file);
$crlf = str_contains($raw, "\r\n");
$lines = explode("\n", str_replace("\r\n", "\n", $raw));

$opens = static fn(string $l): int => preg_match_all('/<div\b/', $l);
$closes = static fn(string $l): int => preg_match_all('#</div>#', $l);

// Depth BEFORE each line.
function depths(array $lines, callable $opens, callable $closes): array
{
    $d = 0;
    $out = [];
    foreach ($lines as $i => $l) {
        $out[$i] = $d;
        $d += $opens($l) - $closes($l);
    }
    return $out;
}

// Index of the line holding the </div> that closes the <div opened on line $start.
function closer(array $lines, int $start, callable $opens, callable $closes): int
{
    $d = 0;
    for ($i = $start; $i < count($lines); $i++) {
        $d += $opens($lines[$i]) - $closes($lines[$i]);
        if ($d <= 0 && $i >= $start) {
            return $i;
        }
    }
    throw new RuntimeException("no closer for line " . ($start + 1));
}

$isCardOpen = static fn(string $l): bool => (bool)preg_match('/<div\b[^>]*\bclass="(?:[^"]*\s)?card(?:\s[^"]*)?"/', $l);
$indentOf = static fn(string $l): string => preg_match('/^(\s*)/', $l, $m) ? $m[1] : '';
$before = $lines;
$changes = 0;

// ---- .card-deck (innermost first, so outer indexes stay valid while we insert) ----
while (true) {
    $deck = null;
    foreach ($lines as $i => $l) {
        if (preg_match('/<div\b[^>]*\bclass="[^"]*\bcard-deck\b/', $l)) {
            $deck = $i;
        }
    }
    if ($deck === null) {
        break;
    }
    $end = closer($lines, $deck, $opens, $closes);
    $lines[$deck] = preg_replace_callback('/class="([^"]*)"/', static function ($m) {
        $cls = preg_split('/\s+/', trim($m[1]));
        $cls = array_values(array_diff($cls, ['card-deck', 'row']));
        return 'class="' . implode(' ', array_merge(['row', 'g-3'], $cls)) . '"';
    }, $lines[$deck], 1);

    $d = depths($lines, $opens, $closes);
    $childDepth = $d[$deck] + 1;
    $wraps = [];
    for ($i = $deck + 1; $i < $end; $i++) {
        if ($d[$i] === $childDepth && $isCardOpen($lines[$i])) {
            $wraps[] = [$i, closer($lines, $i, $opens, $closes)];
        }
    }
    if ($wraps === []) {
        throw new RuntimeException("card-deck on line " . ($deck + 1) . " has no direct child cards");
    }
    foreach (array_reverse($wraps) as [$s, $e]) {
        $ind = $indentOf($lines[$s]);
        $lines[$s] = preg_replace_callback('/class="([^"]*)"/', static function ($m) {
            $cls = array_values(array_diff(preg_split('/\s+/', trim($m[1])), ['mb-3', 'h-100']));
            $cls[] = 'h-100';
            return 'class="' . implode(' ', $cls) . '"';
        }, $lines[$s], 1);
        array_splice($lines, $e + 1, 0, [$ind . '</div>']);
        array_splice($lines, $s, 0, [$ind . '<div class="col-12 col-sm">']);
    }
    $changes++;
}

// ---- .card-columns ----
foreach ($lines as $i => $l) {
    if (!preg_match('/<div\b[^>]*\bclass="[^"]*\bcard-columns\b/', $l)) {
        continue;
    }
    if ($split === null && $splitAfter === null) {
        throw new RuntimeException("card-columns on line " . ($i + 1) . " needs --split=<card id> or --split-after=<card id>");
    }
    $end = closer($lines, $i, $opens, $closes);
    $at = null;
    if ($splitAfter !== null) {
        // Right after the named card closes: for a card that is the last thing before a
        // PHP block, where a split above the NEXT card would land inside PHP code.
        for ($j = $i + 1; $j < $end; $j++) {
            if (str_contains($lines[$j], 'id="' . $splitAfter . '"')) {
                $at = closer($lines, $j, $opens, $closes) + 1;
                break;
            }
        }
        if ($at === null) {
            throw new RuntimeException("split-after card id=\"$splitAfter\" not found inside the card-columns");
        }
        $split = $splitAfter;
    }
    for ($j = $i + 1; $at === null && $j < $end; $j++) {
        if (str_contains($lines[$j], 'id="' . $split . '"')) {
            $at = $j;
        }
    }
    if ($at === null) {
        throw new RuntimeException("split card id=\"$split\" not found inside the card-columns");
    }
    // Move the split above a directly preceding `<?php if (...) {` + `? >` pair or bof comment.
    while ($splitAfter === null && $at - 1 > $i && preg_match('/^\s*(<\?php|\?>|<!--bof|if \(|\}?\s*(else\s*)?if\b)/', $lines[$at - 1])) {
        $at--;
    }
    $ind = $indentOf($lines[$i]);
    $lines[$end] = rtrim($lines[$end]);
    array_splice($lines, $end + 1, 0, [$ind . '</div>']);
    array_splice($lines, $at, 0, [$ind . '    </div>', $ind . '    <div class="col-lg-6">']);
    $lines[$i] = $ind . '<div class="row">';
    array_splice($lines, $i + 1, 0, [$ind . '    <div class="col-lg-6">']);
    $changes++;
    break;
}

$text = implode("\n", $lines);
$o = preg_match_all('/<div\b/', $text);
$c = preg_match_all('#</div>#', $text);
printf("%s: %d structure(s) converted; <div %d, </div> %d%s\n", basename($file), $changes, $o, $c,
    ($o - preg_match_all('/<div\b/', implode("\n", $before))) === ($c - preg_match_all('#</div>#', implode("\n", $before))) ? ' (balanced)' : ' UNBALANCED');

if (!$write) {
    // Show changed regions.
    $a = $before;
    $b = $lines;
    $ai = $bi = 0;
    while ($ai < count($a) || $bi < count($b)) {
        if ($ai < count($a) && $bi < count($b) && $a[$ai] === $b[$bi]) {
            $ai++;
            $bi++;
            continue;
        }
        if ($bi < count($b) && ($ai >= count($a) || !in_array($b[$bi], array_slice($a, $ai, 3), true))) {
            if ($ai < count($a) && $a[$ai] !== $b[$bi] && !in_array($a[$ai], array_slice($b, $bi, 4), true)) {
                printf("%5d - %s\n", $ai + 1, $a[$ai]);
                $ai++;
            }
            printf("%5d + %s\n", $bi + 1, $b[$bi]);
            $bi++;
            continue;
        }
        printf("%5d - %s\n", $ai + 1, $a[$ai]);
        $ai++;
    }
    exit(0);
}
$out = $crlf ? str_replace("\n", "\r\n", $text) : $text;
file_put_contents($file, $out);
echo "written\n";
