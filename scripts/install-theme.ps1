param(
    [string]$WordPressPath = "C:\xampp\htdocs\hcb-bakery",
    [string]$ProjectRoot = (Split-Path -Parent $PSScriptRoot)
)

$themeSource = Join-Path $ProjectRoot "theme\hcb-bakery"
$pluginSource = Join-Path $ProjectRoot "plugin\hcb-core"
$themeDest = Join-Path $WordPressPath "wp-content\themes\hcb-bakery"
$pluginDest = Join-Path $WordPressPath "wp-content\plugins\hcb-core"

if (!(Test-Path $WordPressPath)) {
    Write-Error "WordPress path not found: $WordPressPath"
    exit 1
}

New-Item -ItemType Directory -Force -Path $themeDest | Out-Null
New-Item -ItemType Directory -Force -Path $pluginDest | Out-Null
Copy-Item "$themeSource\*" $themeDest -Recurse -Force
Copy-Item "$pluginSource\*" $pluginDest -Recurse -Force

Write-Host "Theme copied to: $themeDest"
Write-Host "Plugin copied to: $pluginDest"
Write-Host "Next: log into /wp-admin, activate HCB Bakery Pro and HCB Core, then install WooCommerce + ACF."
