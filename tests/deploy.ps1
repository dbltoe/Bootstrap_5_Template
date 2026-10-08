<#
.SYNOPSIS
    Copies the working plugin tree into the zcbs5 sandbox (a real copy, not a junction,
    so the sandbox behaves like a store) and optionally (re)installs and activates it.

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File F:\Bootstrap5\tests\deploy.ps1
    powershell -ExecutionPolicy Bypass -File F:\Bootstrap5\tests\deploy.ps1 -Install -Activate
#>
[CmdletBinding()]
param(
    [string] $Plugin = 'Bootstrap5Template',
    [switch] $Install,
    [switch] $Activate,
    [string] $TemplateKey = 'bootstrap5_template'
)
$ErrorActionPreference = 'Stop'

$src  = "F:\Bootstrap5\zc_plugins\$Plugin"
$dest = "F:\zcbs5\site\zc_plugins\$Plugin"
if (Test-Path $dest) { Remove-Item -Recurse -Force $dest }
Copy-Item -Recurse $src $dest
"copied $Plugin -> $dest"

$mysql = 'C:\Users\CompoundJET\tools\mariadb\bin\mysql.exe'
function Invoke-Sql([string] $q) {
    $prev = $ErrorActionPreference; $ErrorActionPreference = 'Continue'
    $out = & $mysql -h 127.0.0.1 -P 3399 -u root --skip-ssl-verify-server-cert -N zcbs5 -e $q 2>$null
    $ErrorActionPreference = $prev
    $out
}

if ($Install) {
    $installed = Invoke-Sql "SELECT status FROM plugin_control WHERE unique_key='$Plugin'"
    if ($installed -eq '1') {
        # Switch away first: the installer refuses to uninstall the active template. Only the
        # selection rows, as Template Selection does: the 'base' row (template_language -1)
        # is permanent in 3.0.0, and the uninstall check must cope with it being there.
        Invoke-Sql "UPDATE template_select SET template_dir='responsive_classic' WHERE template_dir='$TemplateKey' AND template_language != -1" | Out-Null
        & F:\zclab\bin\install-plugin.ps1 -Key $Plugin -Uninstall -ConfigFile F:\zcbs5\sandbox.psd1
    }
    $logDir = 'F:\zcbs5\site\logs'
    $logsBefore = @(Get-ChildItem $logDir -Filter 'myDEBUG*' -ErrorAction SilentlyContinue | Select-Object -ExpandProperty Name)
    & F:\zclab\bin\install-plugin.ps1 -Key $Plugin -ConfigFile F:\zcbs5\sandbox.psd1
    Invoke-Sql "SELECT CONCAT('plugin_control: ', unique_key, ' status=', status, ' ', version) FROM plugin_control WHERE unique_key='$Plugin'"
    Invoke-Sql "SELECT CONCAT('BS5T_ keys: ', COUNT(*)) FROM configuration WHERE configuration_key LIKE 'BS5T\_%'"

    # A failed installer statement does not stop the install: queryFactory's error_number
    # is never reset, so every later installer query "fails" too and the colors rows land
    # in group 0 (v1.0.0 shipped that way once, from a \x27 in the settings SQL). Prove the
    # install really worked rather than trusting status=1.
    $failures = @()
    foreach ($title in 'Bootstrap 5 Plugin Template Settings', 'Bootstrap 5 Plugin Template Colors') {
        $n = Invoke-Sql "SELECT COUNT(*) FROM configuration c JOIN configuration_group g USING (configuration_group_id) WHERE g.configuration_group_title='$title' AND c.configuration_key LIKE 'BS5T\_%'"
        "  ${title}: $n rows"
        if ([int]$n -eq 0) { $failures += "no rows in '$title'" }
    }
    $orphans = Invoke-Sql "SELECT COUNT(*) FROM configuration WHERE configuration_key LIKE 'BS5T\_%' AND configuration_group_id=0"
    if ([int]$orphans -ne 0) { $failures += "$orphans BS5T_ rows in configuration group 0" }
    $newLogs = @(Get-ChildItem $logDir -Filter 'myDEBUG*' -ErrorAction SilentlyContinue | Where-Object { $logsBefore -notcontains $_.Name })
    if ($newLogs) { $failures += "install wrote debug log(s): " + ($newLogs.Name -join ', ') }
    if ($failures) {
        "INSTALL FAILED:"
        $failures | ForEach-Object { "  $_" }
        exit 1
    }
    "install verified: both groups populated, no group-0 rows, no debug logs"
}
if ($Activate) {
    Invoke-Sql "UPDATE template_select SET template_dir='$TemplateKey' WHERE template_language=0" | Out-Null
    Invoke-Sql "SELECT CONCAT('active template: ', template_dir) FROM template_select WHERE template_language=0"
}
