# cleanup_backend_simple.ps1
# تنفيذ خطة تنظيف Backend - نسخة مبسطة

$ErrorActionPreference = "Continue"

Write-Host "=== بدء تنظيف Backend (Simple) ===" -ForegroundColor Yellow

# المسار الأساسي
$BackendPath = "C:\laragon\www\project\backend"
Set-Location $BackendPath

# 1. إنشاء نسخة احتياطية
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$BackupFile = "../backend_backup_$timestamp.zip"
Write-Host "1. جاري إنشاء نسخة احتياطية..." -ForegroundColor Green
Compress-Archive -Path "." -DestinationPath $BackupFile -Force

# 2. إنشاء مجلدات _legacy
Write-Host "2. إنشاء مجلدات _legacy..." -ForegroundColor Green
New-Item -ItemType Directory -Force -Path "_legacy/app/Models" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Services" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Repositories" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Http/Controllers/Api" | Out-Null

# 3. نقل الملفات القديمة (بدون شروط معقدة)
Write-Host "3. نقل الملفات القديمة..." -ForegroundColor Green

Write-Host "   - نقل Models..."
Move-Item -Path "app/Models/*" -Destination "_legacy/app/Models/" -Force -ErrorAction SilentlyContinue

Write-Host "   - نقل Services..."
Move-Item -Path "app/Services/*" -Destination "_legacy/app/Services/" -Force -ErrorAction SilentlyContinue

Write-Host "   - نقل Repositories..."
Move-Item -Path "app/Repositories/*" -Destination "_legacy/app/Repositories/" -Force -ErrorAction SilentlyContinue

Write-Host "   - نقل Controllers (Api)..."
Move-Item -Path "app/Http/Controllers/Api/*" -Destination "_legacy/app/Http/Controllers/Api/" -Force -ErrorAction SilentlyContinue

# 4. إرجاع Shared Components
Write-Host "4. إرجاع المكونات المشتركة..." -ForegroundColor Green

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

# 5. تنظيف Cache
Write-Host "5. تنظيف Cache..." -ForegroundColor Green
cmd /c "php artisan config:clear"
cmd /c "php artisan route:clear"
cmd /c "php artisan cache:clear"
cmd /c "composer dump-autoload"

Write-Host "=== اكتمل التنظيف! ===" -ForegroundColor Green
