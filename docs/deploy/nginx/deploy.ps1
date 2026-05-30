# BookCatalog Deploy Script (Windows/PowerShell)
# Usage: .\deploy.ps1

param(
    [string]$Server = "bb@abxb.ru",
    [string]$RemoteDir = "/var/www/bookcatalog"
)

$ErrorActionPreference = "Stop"

Write-Host "=== BookCatalog Deploy ===" -ForegroundColor Cyan
Write-Host "Server: $Server"
Write-Host "Remote: $RemoteDir"
Write-Host ""

# 1. Check SSH
Write-Host "[1/6] Checking SSH..." -ForegroundColor Yellow
ssh -o ConnectTimeout=10 $Server "echo SSH OK" 2>$null
if ($LASTEXITCODE -ne 0) { Write-Host "SSH failed!" -ForegroundColor Red; exit 1 }

# 2. Create directories
Write-Host "[2/6] Creating directories..." -ForegroundColor Yellow
ssh $Server "sudo mkdir -p $RemoteDir && sudo chown -R www-data:www-data $RemoteDir"

# 3. Sync files
Write-Host "[3/6] Syncing files..." -ForegroundColor Yellow
$localDir = Split-Path -Parent $MyInvocation.MyCommand.Path | Split-Path -Parent
scp -r "$localDir\*" "$Server`:$RemoteDir\"

# 4. Composer install
Write-Host "[4/6] Composer install..." -ForegroundColor Yellow
ssh $Server "cd $RemoteDir && composer install --no-dev --optimize-autoloader --no-interaction"

# 5. Permissions
Write-Host "[5/6] Setting permissions..." -ForegroundColor Yellow
ssh $Server "sudo chown -R www-data:www-data $RemoteDir"
ssh $Server "sudo chmod -R 755 $RemoteDir"
ssh $Server "sudo chmod -R 777 $RemoteDir\runtime $RemoteDir\frontend\web\assets $RemoteDir\backend\web\assets 2>`$null || true"

# 6. Migrations
Write-Host "[6/6] Running migrations..." -ForegroundColor Yellow
ssh $Server "cd $RemoteDir && php yii migrate --interactive=0"

# Reload nginx
Write-Host ""
Write-Host "Reloading nginx..." -ForegroundColor Yellow
ssh $SERVER "sudo systemctl reload nginx"

Write-Host ""
Write-Host "=== Deploy Complete! ===" -ForegroundColor Green
Write-Host "Frontend: http://books.abxb.ru"
Write-Host "Backend:  http://books.abxb.ru/room"