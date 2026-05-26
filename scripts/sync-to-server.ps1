# Upload Warcry CMS to remote server via scp (excludes local secrets and cache)
$ErrorActionPreference = "Stop"

$HostAlias = if ($env:WARCRY_SSH_HOST) { $env:WARCRY_SSH_HOST } else { "Doctorwow" }
$RemotePath = if ($env:WARCRY_REMOTE_PATH) { $env:WARCRY_REMOTE_PATH } else { "/var/www/warcry" }
$Source = Join-Path (Join-Path $PSScriptRoot "..") "WarcryCMS-V2-main"

if (-not (Test-Path $Source)) {
    Write-Error "Source not found: $Source"
}

$staging = Join-Path $env:TEMP ("warcry-deploy-" + [guid]::NewGuid().ToString("n"))
New-Item -ItemType Directory -Path $staging -Force | Out-Null

Write-Host "Staging deploy package (no local secrets)..." -ForegroundColor Cyan
robocopy $Source $staging /E /XD cache .git /XF *.local.php realms.custom.php /NFL /NDL /NJH /NJS /nc /ns /np | Out-Null
if ($LASTEXITCODE -ge 8) {
    Remove-Item -Recurse -Force $staging -ErrorAction SilentlyContinue
    Write-Error "robocopy failed"
}

Write-Host "Uploading to ${HostAlias}:${RemotePath} ..." -ForegroundColor Green
Write-Host "You may be prompted for SSH password or key passphrase." -ForegroundColor DarkGray

ssh $HostAlias "mkdir -p '$RemotePath'"
scp -r "$staging\*" "${HostAlias}:${RemotePath}/"

Remove-Item -Recurse -Force $staging -ErrorAction SilentlyContinue

Write-Host "Done. Next: ssh $HostAlias" -ForegroundColor Green
Write-Host "  See SERVER_DEPLOY.md — create database.local.php, authentication.local.php, realms.custom.php, local.php on the server."
