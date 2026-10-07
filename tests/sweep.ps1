<#
.SYNOPSIS
    Sweeps the storefront of the zcbs5 sandbox and reports, per page: HTTP status, the
    <title>, a must-contain check, and any NEW lines in the PHP log or logs/myDEBUG-*.

.DESCRIPTION
    Zen Cart answers many failures with HTTP 200 (a blank column, a half-rendered page),
    so status alone proves nothing. Each page carries a MustContain marker that only the
    real page renders, and the log delta is taken per page so a warning is pinned to the
    URL that caused it.

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File F:\Bootstrap5\tests\sweep.ps1
    powershell -ExecutionPolicy Bypass -File F:\Bootstrap5\tests\sweep.ps1 -Only product,cart
#>
[CmdletBinding()]
param(
    [string]   $Base = 'http://127.0.0.1:8350',
    [string]   $SiteRoot = 'F:\zcbs5\site',
    [string]   $PhpLog = 'F:\zcbs5\logs\php.log',
    [string[]] $Only,
    [string]   $SaveHtml   # folder: write each page's HTML here for markup checks
)

$ErrorActionPreference = 'Stop'

# .NET aborts error responses (4xx/5xx) longer than 64 KB by default, which turns a
# full-size page_not_found (a legitimate 404 with sideboxes) into "connection closed".
[System.Net.HttpWebRequest]::DefaultMaximumErrorResponseLength = -1

$pages = [ordered]@{
    home          = @{ Url = '/';                                                         Must = 'id="indexHomeBody"' }
    category      = @{ Url = '/index.php?main_page=index&cPath=1_4';                      Must = 'id="productsListing"' }
    subcats       = @{ Url = '/index.php?main_page=index&cPath=1';                        Must = 'id="indexCategories"' }
    product       = @{ Url = '/index.php?main_page=product_info&products_id=1';           Must = 'id="productinfoBody"' }
    attributes    = @{ Url = '/index.php?main_page=product_info&products_id=34';          Must = 'id="productinfoBody"' }
    search        = @{ Url = '/index.php?main_page=search_result&keyword=matrox';         Must = 'id="searchresultBody"' }
    adv_search    = @{ Url = '/index.php?main_page=search';                               Must = 'id="searchBody"' }
    specials      = @{ Url = '/index.php?main_page=specials';                             Must = 'id="specialsBody"' }
    products_new  = @{ Url = '/index.php?main_page=products_new';                         Must = 'id="productsnewBody"' }
    featured      = @{ Url = '/index.php?main_page=featured_products';                    Must = 'id="featuredproductsBody"' }
    products_all  = @{ Url = '/index.php?main_page=products_all';                         Must = 'id="productsallBody"' }
    reviews       = @{ Url = '/index.php?main_page=reviews';                              Must = 'id="reviewsBody"' }
    review_info   = @{ Url = '/index.php?main_page=product_reviews&products_id=19';       Must = 'id="productreviewsBody"' }
    manufacturer  = @{ Url = '/index.php?main_page=index&manufacturers_id=1';             Must = 'id="productsListing"' }
    cart_empty    = @{ Url = '/index.php?main_page=shopping_cart';                        Must = 'id="shoppingcartBody"' }
    login         = @{ Url = '/index.php?main_page=login';                                Must = 'id="loginBody"' }
    create_acct   = @{ Url = '/index.php?main_page=create_account';                       Must = 'id="createaccountBody"' }
    password_fgt  = @{ Url = '/index.php?main_page=password_forgotten';                   Must = 'id="passwordforgottenBody"' }
    contact_us    = @{ Url = '/index.php?main_page=contact_us';                           Must = 'id="contactusBody"' }
    site_map      = @{ Url = '/index.php?main_page=site_map';                             Must = 'id="sitemapBody"' }
    conditions    = @{ Url = '/index.php?main_page=conditions';                           Must = 'id="conditionsBody"' }
    privacy       = @{ Url = '/index.php?main_page=privacy';                              Must = 'id="privacyBody"' }
    shippinginfo  = @{ Url = '/index.php?main_page=shippinginfo';                         Must = 'id="shippinginfoBody"' }
    gv_faq        = @{ Url = '/index.php?main_page=gv_faq';                               Must = 'id="gvfaqBody"' }
    ezpage        = @{ Url = '/index.php?main_page=page&id=1';                            Must = 'id="pageBody"' }
    not_found     = @{ Url = '/index.php?main_page=no_such_page_xyz';                     Must = 'id="pagenotfoundBody"'; Code = 404 }
    brands        = @{ Url = '/index.php?main_page=brands';                               Must = '<body' }
    order_status  = @{ Url = '/index.php?main_page=order_status';                         Must = 'id="orderstatusBody"' }
}

function Get-LogState {
    $state = @{}
    if (Test-Path $PhpLog) { $state[$PhpLog] = (Get-Item $PhpLog).Length }
    Get-ChildItem (Join-Path $SiteRoot 'logs') -Filter 'myDEBUG-*.log' -ErrorAction SilentlyContinue |
        ForEach-Object { $state[$_.FullName] = $_.Length }
    return $state
}

function Get-LogDelta($before) {
    $out = @()
    $after = Get-LogState
    foreach ($f in $after.Keys) {
        $start = if ($before.ContainsKey($f)) { $before[$f] } else { 0 }
        if ($after[$f] -gt $start) {
            $fs = [IO.File]::Open($f, 'Open', 'Read', 'ReadWrite')
            try {
                $null = $fs.Seek($start, 'Begin')
                $text = (New-Object IO.StreamReader($fs)).ReadToEnd()
            } finally { $fs.Close() }
            $out += ($text -split "`r?`n" | Where-Object { $_ -match '\S' } | Select-Object -First 6 |
                     ForEach-Object { '      ' + (Split-Path $f -Leaf) + ': ' + $_.Substring(0, [Math]::Min(220, $_.Length)) })
        }
    }
    return $out
}

if ($SaveHtml) { New-Item -ItemType Directory -Force $SaveHtml | Out-Null }
$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
$fail = 0
foreach ($name in $pages.Keys) {
    if ($Only -and $name -notin $Only) { continue }
    $p = $pages[$name]
    $before = Get-LogState
    try {
        $r = Invoke-WebRequest -Uri ($Base + $p.Url) -WebSession $session -UseBasicParsing -TimeoutSec 120
        $code = $r.StatusCode; $html = $r.Content
    } catch {
        # PowerShell 5.1 throws on any non-2xx; page_not_found is a legitimate 404 with a
        # full page body, so read the body off the exception rather than discarding it.
        $resp = $_.Exception.Response
        $code = if ($resp) { [int]$resp.StatusCode } else { 'ERR' }
        $html = ''
        if ($resp) {
            try { $html = (New-Object IO.StreamReader($resp.GetResponseStream())).ReadToEnd() } catch { }
        }
    }
    $title = [regex]::Match($html, '<title>\s*(.*?)\s*</title>', 'Singleline').Groups[1].Value
    $wantCode = if ($p.Code) { $p.Code } else { 200 }
    $ok = ($code -eq $wantCode) -and $html.Contains($p.Must) -and $html.Contains('</html>')
    $delta = Get-LogDelta $before
    if (-not $ok -or $delta) { $fail++ }
    $flag = if ($ok -and -not $delta) { 'ok  ' } else { 'FAIL' }
    '{0} {1,-13} {2} {3,7}b  {4}' -f $flag, $name, $code, $html.Length, $title
    if (-not $html.Contains($p.Must)) { "      missing marker: $($p.Must)" }
    if ($html -and -not $html.Contains('</html>')) { '      page truncated (no </html>)' }
    $delta
    if ($SaveHtml -and $html) { [IO.File]::WriteAllText((Join-Path $SaveHtml "$name.html"), $html) }
}
"`n$fail page(s) with problems"
