<#
.SYNOPSIS
    Logged-in storefront flow on the zcbs5 sandbox: login, account pages, cart with an
    item, then checkout shipping -> payment -> confirmation -> success (a real order in
    the sandbox database), checking each page's body id, completeness and log delta.

.DESCRIPTION
    Credentials come from F:\zcbs5\test-customer.env (a generated sandbox-only password).
    Every POST carries the session's securityToken, read from the form being submitted.

.EXAMPLE
    powershell -ExecutionPolicy Bypass -File F:\Bootstrap5\tests\checkout-flow.ps1 -SaveHtml F:\Bootstrap5\tests\out\flow
#>
[CmdletBinding()]
param(
    [string] $Base = 'http://127.0.0.1:8350',
    [string] $SiteRoot = 'F:\zcbs5\site',
    [string] $PhpLog = 'F:\zcbs5\logs\php.log',
    [string] $SaveHtml,
    [int]    $ProductId = 1,
    [string] $Shipping = 'flat_flat',
    [string] $Payment = 'moneyorder'
)
$ErrorActionPreference = 'Stop'

# .NET aborts error responses (4xx/5xx) longer than 64 KB by default, which turns a
# full-size page_not_found (a legitimate 404 with sideboxes) into "connection closed".
[System.Net.HttpWebRequest]::DefaultMaximumErrorResponseLength = -1

$envFile = Get-Content 'F:\zcbs5\test-customer.env' | Where-Object { $_ -match '=' }
$creds = @{}; foreach ($l in $envFile) { $k, $v = $l -split '=', 2; $creds[$k] = $v }

if ($SaveHtml) { New-Item -ItemType Directory -Force $SaveHtml | Out-Null }
$session = New-Object Microsoft.PowerShell.Commands.WebRequestSession
$script:fail = 0

function Get-LogState {
    $s = @{}
    if (Test-Path $PhpLog) { $s[$PhpLog] = (Get-Item $PhpLog).Length }
    Get-ChildItem (Join-Path $SiteRoot 'logs') -Filter 'myDEBUG-*.log' -ErrorAction SilentlyContinue | ForEach-Object { $s[$_.FullName] = $_.Length }
    $s
}
function Get-LogDelta($before) {
    $out = @(); $after = Get-LogState
    foreach ($f in $after.Keys) {
        $start = if ($before.ContainsKey($f)) { $before[$f] } else { 0 }
        if ($after[$f] -gt $start) {
            $fs = [IO.File]::Open($f, 'Open', 'Read', 'ReadWrite')
            try { $null = $fs.Seek($start, 'Begin'); $t = (New-Object IO.StreamReader($fs)).ReadToEnd() } finally { $fs.Close() }
            # HABITAT=zencart points mail at localhost:2525 and nothing listens there in the
            # sandbox, so every order email logs an SMTP connect failure. That is the
            # environment, not the template; anything else still fails the step.
            $out += ($t -split "`r?`n" | Where-Object { $_ -match 'PHP (Warning|Fatal|Deprecated|Notice)|Uncaught' -and $_ -notmatch 'Email Error: SMTP connect\(\) failed' } | Select-Object -First 4 |
                     ForEach-Object { '      ' + $_.Substring(0, [Math]::Min(230, $_.Length)) })
        }
    }
    $out
}
function Step([string] $name, [string] $url, [string] $must, [hashtable] $post) {
    $before = Get-LogState
    $params = @{ Uri = $Base + $url; WebSession = $session; UseBasicParsing = $true; TimeoutSec = 120 }
    if ($post) { $params.Method = 'Post'; $params.Body = $post }
    try { $r = Invoke-WebRequest @params; $code = $r.StatusCode; $html = $r.Content }
    catch { $code = if ($_.Exception.Response) { [int]$_.Exception.Response.StatusCode } else { 'ERR' }; $html = '' }
    $body = [regex]::Match($html, '<body id="([^"]+)"').Groups[1].Value
    $ok = ($code -eq 200) -and $html.Contains($must) -and $html.Contains('</html>')
    $delta = Get-LogDelta $before
    if (-not $ok -or $delta) { $script:fail++ }
    '{0} {1,-22} {2} body={3}' -f $(if ($ok -and -not $delta) { 'ok  ' } else { 'FAIL' }), $name, $code, $body
    if (-not $html.Contains($must)) { "      missing marker: $must" }
    $delta
    if ($SaveHtml -and $html) { [IO.File]::WriteAllText((Join-Path $SaveHtml "$name.html"), $html) }
    $html
}
function Token([string] $html) { [regex]::Match($html, 'name="securityToken" value="([0-9a-f]+)"').Groups[1].Value }
function Show($result) { $result | Select-Object -SkipLast 1 }   # all but the trailing $html

# Login.
$h = Step 'login_form' '/index.php?main_page=login' 'id="loginBody"' $null; Show $h; $h = $h[-1]
$h = Step 'login_post' '/index.php?main_page=login&action=process' 'main_page=logoff' @{
    email_address = $creds.CUSTOMER_EMAIL; password = $creds.CUSTOMER_PASSWORD; securityToken = (Token $h) }
Show $h; $h = $h[-1]

# Account pages.
Show (Step 'account' '/index.php?main_page=account' 'id="accountBody"' $null)
foreach ($p in @(
    @('account_edit', 'id="accounteditBody"'), @('address_book', 'id="addressbookBody"'),
    @('address_book_process', 'id="addressbookprocessBody"'), @('account_password', 'id="accountpasswordBody"'),
    @('account_history', 'id="accounthistoryBody"'), @('account_newsletters', 'id="accountnewslettersBody"'),
    @('account_notifications', 'id="accountnotificationsBody"'))) {
    Show (Step $p[0] "/index.php?main_page=$($p[0])" $p[1] $null)
}

# Cart.
$h = (Step 'product' "/index.php?main_page=product_info&products_id=$ProductId" 'id="productinfoBody"' $null)[-1]
$h = Step 'add_to_cart' "/index.php?main_page=product_info&products_id=$ProductId&action=add_product" 'id="shoppingcartBody"' @{
    cart_quantity = '1'; products_id = "$ProductId"; securityToken = (Token $h) }
Show $h; $h = $h[-1]
if ($h -notmatch 'cartQuantity|cart_quantity\[\]') { '      cart appears empty after add'; $script:fail++ }

# Checkout.
$h = Step 'checkout_shipping' '/index.php?main_page=checkout_shipping' 'id="checkoutshippingBody"' $null; Show $h; $h = $h[-1]
Show (Step 'checkout_ship_address' '/index.php?main_page=checkout_shipping_address' 'id="checkoutshippingaddressBody"' $null)
$h = Step 'checkout_payment' '/index.php?main_page=checkout_shipping' 'id="checkoutpaymentBody"' @{
    action = 'process'; shipping = $Shipping; comments = ''; securityToken = (Token $h) }
Show $h; $h = $h[-1]
Show (Step 'checkout_pay_address' '/index.php?main_page=checkout_payment_address' 'id="checkoutpaymentaddressBody"' $null)
$h = (Step 'checkout_payment_get' '/index.php?main_page=checkout_payment' 'id="checkoutpaymentBody"' $null)[-1]
$h = Step 'checkout_confirmation' '/index.php?main_page=checkout_confirmation' 'id="checkoutconfirmationBody"' @{
    payment = $Payment; comments = ''; conditions = '1'; securityToken = (Token $h) }
Show $h; $h = $h[-1]
$action = [regex]::Match($h, 'name="checkout_confirmation" action="([^"]+)"').Groups[1].Value -replace '&amp;', '&'
if ($action) {
    $path = $action -replace '^https?://[^/]+', ''
    Show (Step 'checkout_success' $path 'id="checkoutsuccessBody"' @{ securityToken = (Token $h) })
} else { '      no confirmation form found'; $script:fail++ }

$h = (Step 'account_history2' '/index.php?main_page=account_history' 'id="accounthistoryBody"' $null)[-1]
$oid = [regex]::Match($h, 'order_id=(\d+)').Groups[1].Value
if ($oid) { Show (Step 'account_history_info' "/index.php?main_page=account_history_info&order_id=$oid" 'id="accounthistoryinfoBody"' $null) }

Show (Step 'logoff' '/index.php?main_page=logoff' 'id="logoffBody"' $null)
"`n$script:fail step(s) with problems"
