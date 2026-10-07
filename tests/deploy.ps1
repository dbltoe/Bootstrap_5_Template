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
        # Switch away first: the installer refuses to uninstall the active template.
        Invoke-Sql "UPDATE template_select SET template_dir='responsive_classic' WHERE template_dir='$TemplateKey'" | Out-Null
        & F:\zclab\bin\install-plugin.ps1 -Key $Plugin -Uninstall -ConfigFile F:\zcbs5\sandbox.psd1
    }
    & F:\zclab\bin\install-plugin.ps1 -Key $Plugin -ConfigFile F:\zcbs5\sandbox.psd1
    Invoke-Sql "SELECT CONCAT('plugin_control: ', unique_key, ' status=', status, ' ', version) FROM plugin_control WHERE unique_key='$Plugin'"
    Invoke-Sql "SELECT CONCAT('BS5T_ keys: ', COUNT(*)) FROM configuration WHERE configuration_key LIKE 'BS5T\_%'"
}
if ($Activate) {
    Invoke-Sql "UPDATE template_select SET template_dir='$TemplateKey' WHERE template_language=0" | Out-Null
    Invoke-Sql "SELECT CONCAT('active template: ', template_dir) FROM template_select WHERE template_language=0"
}
