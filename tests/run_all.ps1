<#
    Run every release harness (tests/*.php) on every PHP version the template claims,
    after linting every shipped PHP file on each. Nothing here needs a web server or a
    database; the sandbox tests (deploy.ps1, sweep.ps1, checkout-flow.ps1) are separate.

    The template claims PHP 8.3 through 8.5, the versions Zen Cart 3.0.0 supports.
    PHP builds are looked for in -PhpDir, then $env:BS5T_PHP_DIR, then F:\zclab\php.

    A harness is green only when it prints its own "PASS:" line: a die() exits 0 and would
    otherwise read as a pass. Exits non-zero if anything failed, so it can gate a release.
#>

[CmdletBinding()]
param(
    [string] $PhpDir = $env:BS5T_PHP_DIR,
    # Run one harness rather than all of them, e.g. -Only security
    [string] $Only = ''
)

$here = $PSScriptRoot
$root = Split-Path $here -Parent
$claimed = @('8.3', '8.4', '8.5')

$searchRoots = @($PhpDir, 'F:\zclab\php') | Where-Object { $_ -and (Test-Path $_) }
$versions = [ordered]@{}
foreach ($v in $claimed) {
    foreach ($r in $searchRoots) {
        $exe = Join-Path $r ("php" + $v.Replace('.', '') + "\php.exe")
        if (Test-Path $exe) { $versions[$v] = $exe; break }
    }
}
if ($versions.Count -eq 0) {
    Write-Error "no PHP 8.3-8.5 found. Pass -PhpDir <dir holding php83\, php84\, php85\> or set BS5T_PHP_DIR."
    exit 2
}

$harnesses = @(Get-ChildItem $here -Filter '*.php' |
               Where-Object { $_.BaseName -ne '_bootstrap' } |
               Select-Object -ExpandProperty BaseName | Sort-Object -Unique)
if ($Only) { $harnesses = @($harnesses | Where-Object { $_ -like "*$Only*" }) }
if ($harnesses.Count -eq 0) { Write-Error "no harness matched '$Only'"; exit 2 }

$noise = '(?m)^(PHP )?(Warning|Deprecated|Notice|Fatal error|Parse error|Strict Standards):'
$problems = @()

$shipped = Get-ChildItem (Join-Path $root 'zc_plugins') -Recurse -Filter '*.php'
'lint'
foreach ($v in $versions.Keys) {
    $exe = $versions[$v]
    $bad = @()
    foreach ($f in $shipped) {
        $out = (& $exe -n -l $f.FullName 2>&1) -join "`n"
        if ($LASTEXITCODE -ne 0 -or $out -notmatch 'No syntax errors') { $bad += "$($f.Name): $out" }
    }
    "{0,-5} {1}" -f $v, $(if ($bad) { 'X' } else { "ok ($($shipped.Count) files)" })
    if ($bad) { $problems += "=== PHP $v / lint ===`n" + ($bad -join "`n") }
}

''
'harnesses'
foreach ($v in $versions.Keys) {
    $exe = $versions[$v]
    $line = "{0,-5} " -f $v
    foreach ($h in $harnesses) {
        $out = (& $exe -n -d error_reporting=E_ALL -d display_errors=1 "$here\$h.php" 2>&1) -join "`n"
        $passed = ($LASTEXITCODE -eq 0) -and ($out -match '(?m)^PASS:') -and ($out -notmatch $noise)
        $line += if ($passed) { '.' } else { 'X' }
        if (-not $passed) {
            $detail = ($out -split "`n" | Select-String -Pattern 'FAIL|ABORT|Warning|Deprecated|Fatal|Parse error' | Select-Object -First 4) -join "`n"
            if (-not $detail) { $detail = "no PASS: line -- did it exit early?`n" + ($out -split "`n" | Select-Object -Last 3 | Out-String) }
            $problems += "=== PHP $v / $h ===`n$detail"
        }
    }
    $line
}

''
"order: $($harnesses -join ', ')"
$missing = $claimed | Where-Object { -not $versions.Contains($_) }
if ($missing) { "not checked: PHP $($missing -join ', ') -- no build found" }

if ($problems) {
    ''
    '--- PROBLEMS ---'
    $problems | Select-Object -First 8
    exit 1
}

''
"ALL GREEN ($($versions.Count) x $($harnesses.Count) runs)"
exit 0
