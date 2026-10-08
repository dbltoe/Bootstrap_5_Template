<?php
/**
 * Shared helpers for the Bootstrap 5 Plugin Template's release harnesses (tests/*.php).
 * No web server, no database: each harness reads the plugin's files and prints
 * "PASS: ..." only when every check held. run_all.ps1 runs them on PHP 8.3-8.5.
 */

declare(strict_types=1);

$GLOBALS['bs5t_failures'] = 0;

/** The repository root (the parent of tests/). */
function bs5t_root(): string
{
    return str_replace('\\', '/', dirname(__DIR__));
}

/** The one plugin version directory, zc_plugins/Bootstrap5Template/vX.Y.Z. */
function bs5t_plugin_dir(): string
{
    static $dir = null;
    if ($dir !== null) {
        return $dir;
    }
    $found = [];
    foreach (glob(bs5t_root() . '/zc_plugins/Bootstrap5Template/v*', GLOB_ONLYDIR) as $candidate) {
        if (is_file($candidate . '/manifest.php')) {
            $found[] = str_replace('\\', '/', $candidate);
        }
    }
    if (count($found) !== 1) {
        fwrite(STDERR, "\n  ABORT expected one plugin version directory, found " . count($found) . "\n");
        exit(2);
    }
    return $dir = $found[0];
}

/** The plugin's version, from its directory name (e.g. "1.0.0"). */
function bs5t_version(): string
{
    return ltrim(basename(bs5t_plugin_dir()), 'v');
}

/** Every file in the plugin, as absolute forward-slash paths. */
function bs5t_files(): array
{
    $files = [];
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(bs5t_plugin_dir(), FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        if ($f->isFile()) {
            $files[] = str_replace('\\', '/', $f->getPathname());
        }
    }
    sort($files);
    return $files;
}

function bs5t_rel(string $path): string
{
    return substr($path, strlen(bs5t_plugin_dir()) + 1);
}

function check(string $label, $cond): void
{
    if (is_string($cond)) {
        fwrite(STDERR, "\n  ABORT check() takes (label, condition) -- arguments look reversed\n");
        exit(2);
    }
    if (!$cond) {
        echo "  FAIL  $label\n";
        $GLOBALS['bs5t_failures']++;
        return;
    }
    echo "  ok    $label\n";
}

function section(string $title): void
{
    echo "\n== $title ==\n";
}

/** check() for a list of offending lines: passes when the list is empty, shows up to 8. */
function report(string $label, array $hits): void
{
    check($label . ($hits ? ":\n            " . implode("\n            ", array_slice($hits, 0, 8)) . (count($hits) > 8 ? "\n            ... and " . (count($hits) - 8) . ' more' : '') : ''), $hits === []);
}

function bs5t_done(string $passMessage): void
{
    $n = $GLOBALS['bs5t_failures'];
    echo "\n" . ($n === 0 ? "PASS: $passMessage\n" : "$n FAILURE(S)\n");
    exit($n === 0 ? 0 : 1);
}

/** PHP source with comments and docblocks removed (so commented-out code can't hide or trip a check). */
function bs5t_code(string $path): string
{
    $out = '';
    foreach (token_get_all(file_get_contents($path)) as $t) {
        if (is_array($t) && in_array($t[0], [T_COMMENT, T_DOC_COMMENT], true)) {
            continue;
        }
        $out .= is_array($t) ? $t[1] : $t;
    }
    return $out;
}

/** Lines of code (comments stripped) matching $re, as "file:line  text". */
function bs5t_hits(array $files, string $re, array $skip = []): array
{
    $out = [];
    foreach ($files as $p) {
        if (in_array(bs5t_rel($p), $skip, true)) {
            continue;
        }
        $src = substr($p, -4) === '.php' ? bs5t_code($p) : file_get_contents($p);
        foreach (explode("\n", $src) as $i => $line) {
            if (preg_match($re, $line) === 1) {
                $out[] = bs5t_rel($p) . ':' . ($i + 1) . '  ' . trim(substr($line, 0, 160));
            }
        }
    }
    return $out;
}
