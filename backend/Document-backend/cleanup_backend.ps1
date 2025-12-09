# cleanup_backend.ps1
# تنفيذ خطة تنظيف Backend

$ErrorActionPreference = "Stop"

Write-Host "=== بدء تنظيف Backend ===" -ForegroundColor Yellow

# المسار الأساسي
$BackendPath = "C:\laragon\www\project\backend"
Set-Location $BackendPath

# 1. إنشاء نسخة احتياطية (Backup)
$timestamp = Get-Date -Format "yyyyMMdd_HHmmss"
$BackupFile = "../backend_backup_$timestamp.zip"
Write-Host "1. جاري إنشاء نسخة احتياطية: $BackupFile ..." -ForegroundColor Green
Compress-Archive -Path "." -DestinationPath $BackupFile -Force

# 2. إنشاء مجلدات _legacy
Write-Host "2. إنشاء مجلدات _legacy..." -ForegroundColor Green
New-Item -ItemType Directory -Force -Path "_legacy/app/Models" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Services" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Repositories" | Out-Null
New-Item -ItemType Directory -Force -Path "_legacy/app/Http/Controllers/Api" | Out-Null

# 3. نقل الملفات القديمة
Write-Host "3. نقل الملفات القديمة..." -ForegroundColor Green

# نقل Models
if (Test-Path "app/Models") {
    Write-Host "   - نقل Models..."
    Move-Item -Path "app/Models/*" -Destination "_legacy/app/Models/" -Force
}

# نقل Services
if (Test-Path "app/Services") {
    Write-Host "   - نقل Services..."
    Move-Item -Path "app/Services/*" -Destination "_legacy/app/Services/" -Force
}

# نقل Repositories
if (Test-Path "app/Repositories") {
    Write-Host "   - نقل Repositories..."
    Move-Item -Path "app/Repositories/*" -Destination "_legacy/app/Repositories/" -Force
}

# نقل Controllers (Api)
if (Test-Path "app/Http/Controllers/Api") {
    Write-Host "   - نقل Controllers (Api)..."
    Move-Item -Path "app/Http/Controllers/Api/*" -Destination "_legacy/app/Http/Controllers/Api/" -Force
}

# 4. إرجاع Shared Components
Write-Host "4. إرجاع المكونات المشتركة..." -ForegroundColor Green

# Shared Models
New-Item -ItemType Directory -Force -Path "app/Models" | Out-Null
$sharedModels = @(
    "User.php", "Branch.php", "Warehouse.php", "Currency.php",
    "Unit.php", "Tax.php", "SystemSetting.php", "AuditLog.php",
    "ErrorLog.php"
)
foreach ($model in $sharedModels) {
    if (Test-Path "_legacy/app/Models/$model") {
        Write-Host "   - استعادة $model"
        Copy-Item "_legacy/app/Models/$model" "app/Models/"
    }
}

# Shared Services
New-Item -ItemType Directory -Force -Path "app/Shared/Services" | Out-Null
$sharedServices = @(
    "AccountMap.php", "AuditService.php", "LoggerService.php",
    "ErrorMonitoringService.php", "EventOutboxService.php",
    "MultiLevelCacheManager.php", "SmartCacheInvalidationService.php",
    "PerformanceMonitoringService.php", "QueueMonitoringService.php"
)
foreach ($service in $sharedServices) {
    if (Test-Path "_legacy/app/Services/$service") {
        Write-Host "   - استعادة $service"
        Copy-Item "_legacy/app/Services/$service" "app/Shared/Services/"
    }
}

# System Controllers
# تأكد من وجود المجلد
New-Item -ItemType Directory -Force -Path "app/Http/Controllers/Api" | Out-Null
$systemControllers = @(
    "QueueMonitoringController.php",
    "PerformanceDashboardController.php"
)
foreach ($controller in $systemControllers) {
    if (Test-Path "_legacy/app/Http/Controllers/Api/$controller") {
        Write-Host "   - استعادة $controller"
        Copy-Item "_legacy/app/Http/Controllers/Api/$controller" "app/Http/Controllers/Api/"
    }
}

# 5. تنظيف Cache
Write-Host "5. تنظيف Cache وإعادة بناء Autoload..." -ForegroundColor Green
# نستخدم cmd لتشغيل أوامر artisan و composer لضمان العمل
cmd /c "php artisan config:clear"
cmd /c "php artisan route:clear"
cmd /c "php artisan cache:clear"
cmd /c "composer dump-autoload"

Write-Host "=== اكتمل التنظيف بنجاح! ===" -ForegroundColor Green
