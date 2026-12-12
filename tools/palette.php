<?php
/**
 * palette.php -- the Bootstrap 5 Plugin Template's color schemes, checked before they ship.
 *
 *   php tools/palette.php                 check every scheme, print failures
 *   php tools/palette.php --scheme=red    check one scheme
 *   php tools/palette.php --apply         check, and only if every scheme passes write the
 *                                         default scheme ("blue") into
 *                                         Installer/ScriptedInstaller.php ($zca_bc_colors),
 *                                         and every scheme into the colors tool's list
 *                                         (admin/includes/classes/Bs5tColorSchemes.php)
 *
 * The schemes, the setting => token assignments and the pairs live in palette-data.php.
 * Every text/background pairing the stylesheet can put on screen must meet its ratio:
 * 7:1 (WCAG AAA, normal text) at rest AND on hover, and 3:1 for non-text indicators.
 */

declare(strict_types=1);

const DEFAULT_SCHEME = 'blue';

['schemes' => $schemes, 'assign' => $assign, 'pairs' => $pairs] = require __DIR__ . '/palette-data.php';

function rgb(string $hex): array
{
    $hex = ltrim($hex, '#');
    return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
}
function luminance(string $hex): float
{
    $c = array_map(static function ($v) {
        $v /= 255;
        return $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
    }, rgb($hex));
    return 0.2126 * $c[0] + 0.7152 * $c[1] + 0.0722 * $c[2];
}
function ratio(string $a, string $b): float
{
    [$la, $lb] = [luminance($a), luminance($b)];
    return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
}

// The newest version folder (the folder is renamed at each release).
$versions = glob(dirname(__DIR__) . '/zc_plugins/Bootstrap5Template/v*', GLOB_ONLYDIR);
usort($versions, static fn($a, $b) => version_compare(ltrim(basename($a), 'v'), ltrim(basename($b), 'v')));
$root = end($versions);
$installer = $root . '/Installer/ScriptedInstaller.php';
$src = file_get_contents($installer);
$start = strpos($src, '$zca_bc_colors = [');
$end = strpos($src, "\n        ];", $start);
preg_match_all("/^\s*'(BS5T_[A-Z0-9_]+)' => \[/m", substr($src, $start, $end - $start), $m);
$installerKeys = $m[1];

$only = null;
foreach ($argv as $arg) {
    if (str_starts_with($arg, '--scheme=')) {
        $only = substr($arg, 9);
        if (!isset($schemes[$only])) {
            fwrite(STDERR, "no scheme '$only'; schemes: " . implode(', ', array_keys($schemes)) . "\n");
            exit(2);
        }
    }
}

$problems = 0;
foreach (array_diff($installerKeys, array_keys($assign)) as $k) {
    echo "UNASSIGNED  $k\n";
    $problems++;
}
foreach (array_diff(array_keys($assign), $installerKeys) as $k) {
    echo "UNKNOWN KEY $k\n";
    $problems++;
}

$tokenNames = array_keys($schemes[DEFAULT_SCHEME]);
foreach ($only === null ? $schemes : [$only => $schemes[$only]] as $name => $tokens) {
    $schemeProblems = 0;
    foreach (array_diff($tokenNames, array_keys($tokens)) as $t) {
        echo "[$name] MISSING TOKEN $t\n";
        $schemeProblems++;
    }
    foreach ($assign as $k => $t) {
        if (!isset($tokens[$t])) {
            echo "[$name] BAD TOKEN $k => $t\n";
            $schemeProblems++;
        }
    }
    if ($schemeProblems === 0) {
        $resolve = static fn(string $ref): string => str_starts_with($ref, 'token:') ? $tokens[substr($ref, 6)] : $tokens[$assign[$ref]];
        $worst = INF;
        foreach ($pairs as [$fg, $bg, $min]) {
            $r = ratio($resolve($fg), $resolve($bg));
            $worst = min($worst, $r / $min);
            if ($r < $min) {
                printf("[%s] FAIL %5.2f < %.1f  %s on %s\n", $name, $r, $min, $fg, $bg);
                $schemeProblems++;
            }
        }
        printf("%-7s %d pairs, %d problem(s); tightest pair at %.0f%% of its minimum\n", $name, count($pairs), $schemeProblems, $worst * 100);
    }
    $problems += $schemeProblems;
}
printf("%d keys, %d schemes, %d problem(s)\n", count($assign), $only === null ? count($schemes) : 1, $problems);

if (in_array('--apply', $argv, true)) {
    if ($problems > 0 || $only !== null) {
        fwrite(STDERR, "not applied: " . ($only !== null ? "--apply checks every scheme; drop --scheme\n" : "fix the problems above first\n"));
        exit(1);
    }
    $tokens = $schemes[DEFAULT_SCHEME];
    $chunk = substr($src, $start, $end - $start);
    $applied = 0;
    foreach ($assign as $k => $t) {
        $chunk = preg_replace(
            "/('$k' => \[[^\]]*?'configuration_value' => ')#[0-9a-fA-F]{6}(')/s",
            '${1}' . $tokens[$t] . '${2}',
            $chunk, 1, $n
        );
        $applied += $n;
    }
    file_put_contents($installer, substr($src, 0, $start) . $chunk . substr($src, $end));
    echo "applied $applied defaults (" . DEFAULT_SCHEME . ") to Installer/ScriptedInstaller.php\n";

    // -----
    // The admin colors tool's Color Scheme list: every scheme as setting key => color, in
    // the installer's key order. Generated, so the tool can never load an unchecked scheme.
    //
    $out = "<?php\n"
        . "// @license  https://www.gnu.org/licenses/old-licenses/gpl-2.0.html GNU General Public License v2.0\n\n"
        . "declare(strict_types=1);\n"
        . "/**\n"
        . " * GENERATED by tools/palette.php --apply from tools/palette-data.php; do not edit by hand.\n"
        . " * Every scheme here passed the palette's WCAG AAA checks when it was generated.\n"
        . " */\n"
        . "namespace Zencart\\Plugins\\Admin\\Bootstrap5Template;\n\n"
        . "if (!defined('IS_ADMIN_FLAG')) {\n    die('Illegal Access');\n}\n\n"
        . "class Bs5tColorSchemes\n{\n"
        . "    public const DEFAULT_SCHEME = '" . DEFAULT_SCHEME . "';\n\n"
        . "    public const SCHEMES = [\n";
    foreach ($schemes as $name => $tokens) {
        $out .= "        '$name' => [\n";
        foreach ($installerKeys as $k) {
            $out .= "            '$k' => '" . $tokens[$assign[$k]] . "',\n";
        }
        $out .= "        ],\n";
    }
    $out .= "    ];\n\n"
        . "    // Each setting's role (token) in tools/palette-data.php, and every scheme's value for\n"
        . "    // each role: the Pro add-on's color builder fills roles from one color, then maps them\n"
        . "    // onto the settings through ROLES.\n"
        . "    public const ROLES = [\n";
    foreach ($installerKeys as $k) {
        $out .= "        '$k' => '" . $assign[$k] . "',\n";
    }
    $out .= "    ];\n\n"
        . "    public const TOKENS = [\n";
    foreach ($schemes as $name => $tokens) {
        $out .= "        '$name' => [";
        foreach ($tokenNames as $t) {
            $out .= "'$t' => '" . $tokens[$t] . "', ";
        }
        $out = rtrim($out, ', ') . "],\n";
    }
    $out .= "    ];\n\n"
        . "    // [text or foreground key, background key, minimum contrast ratio]: 7 for text\n"
        . "    // (WCAG AAA), 3 for icons, borders and the navbar's extra button against the bar.\n"
        . "    public const PAIRS = [\n";
    foreach ($pairs as [$fg, $bg, $min]) {
        if (str_starts_with($fg, 'token:') || str_starts_with($bg, 'token:')) {
            fwrite(STDERR, "not applied: PAIRS are checked against settings, so '$fg' / '$bg' must be setting keys\n");
            exit(1);
        }
        $out .= "        ['$fg', '$bg', " . (int)$min . "],\n";
    }
    $out .= "    ];\n}\n";
    file_put_contents($root . '/admin/includes/classes/Bs5tColorSchemes.php', $out);
    echo "wrote " . count($schemes) . " schemes to admin/includes/classes/Bs5tColorSchemes.php\n";
}
exit($problems > 0 ? 1 : 0);
