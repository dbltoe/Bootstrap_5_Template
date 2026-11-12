<#
    Rebuild dist/ and the release zip from the source tree.

    dist/ is a copy, so it goes stale the moment a source file is edited and the
    package isn't rebuilt. tests/readme_check.php catches that; this script is
    the one command that fixes it, and it checks what it produced.

    Output: dist\bootstrap5_template_v<version>\ and bootstrap5_template_v<version>.zip
    in the repository root (both gitignored).
#>

$ErrorActionPreference = 'Stop'

# The repository root is this script's parent. The version directory is the
# authority on the version number, so nothing here needs editing at a release.
$root = Split-Path $PSScriptRoot -Parent

$pluginDir = @(Get-ChildItem (Join-Path $root 'zc_plugins\Bootstrap5Template\v*') -Directory |
               Where-Object { Test-Path (Join-Path $_.FullName 'manifest.php') })
if ($pluginDir.Count -ne 1) {
    throw "expected one plugin version directory under $root\zc_plugins\Bootstrap5Template, found $($pluginDir.Count)"
}

$version = $pluginDir[0].Name
$name    = "bootstrap5_template_$version"
"building : $name"
"from     : $root"
$dist    = Join-Path $root "dist\$name"
$zip     = Join-Path $root "$name.zip"

# What goes in the package, and nothing else: no tests, tools, .git or dist.
$topLevel = @('CHANGELOG.md', 'LICENSE', 'README.md')
$docs     = @('COMPATIBILITY.md', 'CONFIGURATION.md', 'CUSTOMIZING.md', 'INSTALL.md')

if (Test-Path $dist) { Remove-Item $dist -Recurse -Force }
New-Item -ItemType Directory -Path $dist -Force | Out-Null

foreach ($f in $topLevel) { Copy-Item (Join-Path $root $f) (Join-Path $dist $f) }

New-Item -ItemType Directory -Path (Join-Path $dist 'docs') -Force | Out-Null
foreach ($f in $docs) { Copy-Item (Join-Path $root "docs\$f") (Join-Path $dist "docs\$f") }

# The plugin, in its zc_plugins path, exactly as it's uploaded.
$pluginDest = Join-Path $dist "zc_plugins\Bootstrap5Template"
New-Item -ItemType Directory -Path $pluginDest -Force | Out-Null
Copy-Item $pluginDir[0].FullName (Join-Path $pluginDest $version) -Recurse

# README.md is at the package root (above) and inside the plugin; the two must be the
# same file, which tests/readme_check.php also checks. The manifest's ReadMe button opens
# the plugin's copy through admin/bootstrap5_template_readme.php. No readme.html ships.
if ((Get-FileHash (Join-Path $dist 'README.md')).Hash -ne (Get-FileHash (Join-Path $dist "zc_plugins\Bootstrap5Template\$version\README.md")).Hash) {
    throw 'README.md at the root and in the plugin differ'
}
if (@(Get-ChildItem $dist -Recurse -File -Filter 'readme.html').Count -ne 0) {
    throw 'readme.html is in the package; README.md replaced it'
}

if (Test-Path $zip) { Remove-Item $zip -Force }
Add-Type -AssemblyName System.IO.Compression.FileSystem
Add-Type -AssemblyName System.IO.Compression

# Entry by entry rather than Compress-Archive, which has silently dropped
# files to MAX_PATH before; the count is checked below.
$archive = [System.IO.Compression.ZipFile]::Open($zip, 'Create')
$files = Get-ChildItem $dist -Recurse -File | Sort-Object FullName
foreach ($f in $files) {
    $entryName = "$name/" + $f.FullName.Substring($dist.Length + 1).Replace('\', '/')
    [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile(
        $archive, $f.FullName, $entryName, [System.IO.Compression.CompressionLevel]::Optimal) | Out-Null
}
$archive.Dispose()

# Counted by reopening: an archive open for writing doesn't report its entries.
$verify = [System.IO.Compression.ZipFile]::OpenRead($zip)
$entryCount = $verify.Entries.Count
$verify.Dispose()

"dist files : $($files.Count)"
"zip entries: $entryCount"
if ($entryCount -ne $files.Count) { throw "zip is short $($files.Count - $entryCount) file(s)" }
"zip        : $zip"
"zip bytes  : $((Get-Item $zip).Length)"
"sha256     : $((Get-FileHash $zip -Algorithm SHA256).Hash.ToLower())"
