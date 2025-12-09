# cleanup_backend_final.ps1
# Final Cleanup Script - English Logs to avoid encoding issues

$ErrorActionPreference = "Continue"

Write-Host "=== Starting Backend Cleanup ===" -ForegroundColor Yellow

# Base Path
$BackendPath = "C:\laragon\www\project\backend"
Set-Location $BackendPath

# 1. Backup
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$BackupFile = "../backend_backup_$timestamp.zip"
Write-Host "1. Creating Backup: $BackupFile ..." -ForegroundColor Green
Compress-Archive -Path "." -DestinationPath $BackupFile -Force

# 2. Create _legacy directories
Write-Host "2. Creating _legacy directories..." -ForegroundColor Green
New-Item -ItemType Directory -Force -Path "_legacy/app/Models" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Services" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Repositories" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Http/Controllers/Api" | Out-Null

# 3. Move Old Files
Write-Host "3. Moving Old Files..." -ForegroundColor Green

Write-Host "   - Moving Models..."
Move-Item -Path "app/Models/*" -Destination "_legacy/app/Models/" -Force -ErrorAction SilentlyContinue

Write-Host "   - Moving Services..."
Move-Item -Path "app/Services/*" -Destination "_legacy/app/Services/" -Force -ErrorAction SilentlyContinue

Write-Host "   - Moving Repositories..."
Move-Item -Path "app/Repositories/*" -Destination "_legacy/app/Repositories/" -Force -ErrorAction SilentlyContinue

Write-Host "   - Moving Controllers (Api)..."
Move-Item -Path "app/Http/Controllers/Api/*" -Destination "_legacy/app/Http/Controllers/Api/" -Force -ErrorAction SilentlyContinue

# 4. Restore Shared Components
Write-Host "4. Restoring Shared Components..." -ForegroundColor Green

# Shared Models
New-Item -ItemType Directory -Force -Path "app/Models" | Out-Null
$sharedModels = @("User.php", "Branch.php", "Warehouse.php", "Currency.php", "Unit.php", "Tax.php", "SystemSetting.php", "AuditLog.php", "ErrorLog.php")

foreach ($model in $sharedModels) {
    Copy-Item "_legacy/app/Models/$model" "app/Models/" -ErrorAction SilentlyContinue
}

# Shared Services
New-Item -ItemType Directory -Force -Path "app/Shared/Services" | Out-Null
$sharedServices = @("AccountMap.php", "AuditService.php", "LoggerService.php", "ErrorMonitoringService.php", "EventOutboxService.php", "MultiLevelCacheManager.php", "SmartCacheInvalidationService.php", "PerformanceMonitoringService.php", "QueueMonitoringService.php")

foreach ($service in $sharedServices) {
    Copy-Item "_legacy/app/Services/$service" "app/Shared/Services/" -ErrorAction SilentlyContinue
}

# System Controllers
New-Item -ItemType Directory -Force -Path "app/Http/Controllers/Api" | Out-Null
$systemControllers = @("QueueMonitoringController.php", "PerformanceDashboardController.php")

foreach ($controller in $systemControllers) {
    Copy-Item "_legacy/app/Http/Controllers/Api/$controller" "app/Http/Controllers/Api/" -ErrorAction SilentlyContinue
}

# 5. Clear Cache
Write-Host "5. Clearing Cache..." -ForegroundColor Green
cmd /c "php artisan config:clear"
cmd /c "php artisan route:clear"
cmd /c "php artisan cache:clear"
cmd /c "composer dump-autoload"

Write-Host "=== Cleanup Completed Successfully! ===" -ForegroundColor Green
