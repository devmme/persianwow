# Point Warcry CMS at AzerothCore MySQL in Docker (start Docker Desktop first).
$ErrorActionPreference = "Stop"
$cfg = Join-Path (Join-Path $PSScriptRoot "..") "WarcryCMS-V2-main\configuration"

$authSrc = Join-Path $cfg "authentication.docker.example.php"
$realmSrc = Join-Path $cfg "realms.docker.example.php"
$authDst = Join-Path $cfg "authentication.local.php"
$realmDst = Join-Path $cfg "realms.custom.php"

if (-not (Test-Path $authSrc)) { Write-Error "Missing $authSrc" }

Copy-Item -LiteralPath $authSrc -Destination $authDst -Force
Copy-Item -LiteralPath $realmSrc -Destination $realmDst -Force

Write-Host "Updated authentication.local.php and realms.custom.php for Docker AzerothCore." -ForegroundColor Green
Write-Host "Defaults: host 127.0.0.1:3306, user root, password password, DBs acore_auth / acore_characters"
Write-Host "Edit those files if your compose uses different credentials."
