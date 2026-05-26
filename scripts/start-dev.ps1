# Start Warcry CMS locally on port 8888 (avoids 8000, 8080, etc.)
$ErrorActionPreference = "Stop"
$Port = if ($env:WARCRY_PORT) { $env:WARCRY_PORT } else { "8888" }
$Root = Join-Path (Join-Path $PSScriptRoot "..") "WarcryCMS-V2-main"
$Router = Join-Path (Join-Path $Root "scripts") "router.php"

if (-not (Test-Path $Root)) {
    Write-Error "CMS folder not found: $Root"
}

Write-Host "Warcry CMS dev server: http://127.0.0.1:$Port" -ForegroundColor Green
Write-Host "Press Ctrl+C to stop." -ForegroundColor DarkGray
Set-Location $Root
php -S "127.0.0.1:$Port" -t . $Router
