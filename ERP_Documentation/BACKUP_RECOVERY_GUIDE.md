# نظام النسخ الاحتياطي والاسترداد الشامل

## نظرة عامة

يوفر هذا النظام حلاً شاملاً للنسخ الاحتياطي والاسترداد لنظام إدارة المؤسسات (ERP) مع التشفير والأمان. يدعم النظام قواعد البيانات المختلفة والملفات مع ضمان سلامة البيانات وإمكانية الاسترداد.

## المكونات الرئيسية

### 1. أوامر النسخ الاحتياطي

#### `backup:system`
أمر شامل للنسخ الاحتياطي للنظام بأكمله.

```bash
# نسخ احتياطي شامل مع التشفير والتحقق
php artisan backup:system --encrypt --verify --remote

# نسخ احتياطي تجريبي (للاختبار)
php artisan backup:system --dry-run

# نسخ احتياطي لقاعدة البيانات فقط
php artisan backup:system --type=database --encrypt
```

#### `backup:database`
نسخ احتياطي لقاعدة البيانات فقط.

```bash
# نسخ احتياطي لقاعدة البيانات مع التشفير والتحقق
php artisan backup:database --encrypt --verify

# نسخ احتياطي مضغوط
php artisan backup:database --compress
```

#### `backup:files`
نسخ احتياطي للملفات.

```bash
# نسخ احتياطي للملفات مع تضمين الإعدادات
php artisan backup:files --encrypt --compress --include-config --include-storage

# نسخ احتياطي مع استبعاد أنماط معينة
php artisan backup:files --exclude-patterns="*.log,*.tmp"
```

### 2. أوامر الاسترداد

#### `restore:database`
استرداد قاعدة البيانات من النسخة الاحتياطية.

```bash
# استرداد قاعدة البيانات (يتطلب تأكيد)
php artisan restore:database "database/backup_database_2025-11-22_14-30-00.sql.enc" --confirm

# استرداد مع إنشاء نسخة احتياطية من البيانات الحالية
php artisan restore:database "database/backup.sql" --confirm --create-backup

# استرداد مع حذف الجداول الموجودة
php artisan restore:database "database/backup.sql" --confirm --drop-tables
```

#### `restore:files`
استرداد الملفات من الأرشيف.

```bash
# استرداد الملفات (يتطلب تأكيد)
php artisan restore:files "files/files_backup_2025-11-22_14-30-00.zip.enc" --confirm

# استرداد مع الكتابة فوق الملفات الموجودة
php artisan restore:files "files/backup.zip" --confirm --overwrite

# استرداد إلى مسار مخصص
php artisan restore:files "files/backup.zip" --confirm --target-path="/custom/path"
```

### 3. أوامر الصيانة

#### `backup:verify`
التحقق من سلامة النسخ الاحتياطية.

```bash
# التحقق من جميع النسخ الاحتياطية لآخر 7 أيام
php artisan backup:verify --all --days=7

# التحقق من ملف محدد
php artisan backup:verify --path="database/backup.sql.enc"

# التحقق من نسخ قاعدة البيانات فقط
php artisan backup:verify --type=database
```

#### `backup:cleanup`
تنظيف النسخ الاحتياطية القديمة.

```bash
# حذف النسخ الأقدم من 30 يوم
php artisan backup:cleanup --days=30

# تنظيف تجريبي (إظهار ما سيتم حذفه)
php artisan backup:cleanup --dry-run

# تنظيف نسخ قاعدة البيانات فقط
php artisan backup:cleanup --type=database
```

## الجدولة التلقائية

تم إعداد الجدولة التالية في `bootstrap/app.php`:

```php
->withSchedule(function ($schedule) {
    // نسخ احتياطي شامل يومي الساعة 2 صباحاً
    $schedule->command('backup:system --encrypt --verify --remote')
        ->dailyAt('02:00')
        ->withoutOverlapping()
        ->runInBackground();

    // نسخ احتياطي لقاعدة البيانات كل 6 ساعات
    $schedule->command('backup:database --encrypt --verify')
        ->everySixHours()
        ->withoutOverlapping()
        ->runInBackground();

    // نسخ احتياطي للملفات يومي الساعة 3 صباحاً
    $schedule->command('backup:files --encrypt --compress --verify --include-storage --include-config')
        ->dailyAt('03:00')
        ->withoutOverlapping()
        ->runInBackground();

    // تنظيف النسخ القديمة أسبوعياً يوم الأحد الساعة 4 صباحاً
    $schedule->command('backup:cleanup --days=30')
        ->weeklyOn(0, '04:00')
        ->withoutOverlapping()
        ->runInBackground();

    // التحقق من النسخ الاحتياطية يومي الساعة 6 صباحاً
    $schedule->command('backup:verify')
        ->dailyAt('06:00')
        ->withoutOverlapping()
        ->runInBackground();
})
```

## إعدادات التخزين

### إعدادات الملفات (`config/filesystems.php`)

```php
'backups' => [
    'driver' => 'local',
    'root' => storage_path('backups'),
    'throw' => false,
    'report' => false,
],

'secure_backups' => [
    'driver' => 'local',
    'root' => storage_path('secure_backups'),
    'throw' => false,
    'report' => false,
],

'backup_s3' => [
    'driver' => 's3',
    'key' => env('BACKUP_AWS_ACCESS_KEY_ID'),
    'secret' => env('BACKUP_AWS_SECRET_ACCESS_KEY'),
    'region' => env('BACKUP_AWS_DEFAULT_REGION', 'us-east-1'),
    'bucket' => env('BACKUP_AWS_BUCKET'),
    'url' => env('BACKUP_AWS_URL'),
    'endpoint' => env('BACKUP_AWS_ENDPOINT'),
    'use_path_style_endpoint' => env('BACKUP_AWS_USE_PATH_STYLE_ENDPOINT', false),
    'throw' => false,
    'report' => false,
],

'backup_ftp' => [
    'driver' => 'ftp',
    'host' => env('BACKUP_FTP_HOST'),
    'username' => env('BACKUP_FTP_USERNAME'),
    'password' => env('BACKUP_FTP_PASSWORD'),
    'port' => env('BACKUP_FTP_PORT', 21),
    'root' => env('BACKUP_FTP_ROOT', '/'),
    'passive' => env('BACKUP_FTP_PASSIVE', true),
    'ssl' => env('BACKUP_FTP_SSL', true),
    'timeout' => env('BACKUP_FTP_TIMEOUT', 30),
    'throw' => false,
    'report' => false,
],
```

## متغيرات البيئة

أضف المتغيرات التالية إلى ملف `.env`:

```env
# إعدادات النسخ الاحتياطي AWS S3
BACKUP_AWS_ACCESS_KEY_ID=your_backup_access_key
BACKUP_AWS_SECRET_ACCESS_KEY=your_backup_secret_key
BACKUP_AWS_DEFAULT_REGION=us-east-1
BACKUP_AWS_BUCKET=your-backup-bucket
BACKUP_AWS_URL=https://your-backup-bucket.s3.amazonaws.com

# إعدادات النسخ الاحتياطي FTP
BACKUP_FTP_HOST=ftp.example.com
BACKUP_FTP_USERNAME=backup_user
BACKUP_FTP_PASSWORD=backup_password
BACKUP_FTP_PORT=21
BACKUP_FTP_ROOT=/backups
BACKUP_FTP_PASSIVE=true
BACKUP_FTP_SSL=true
BACKUP_FTP_TIMEOUT=30
```

## إجراءات الاسترداد في حالات الطوارئ

### سيناريو 1: استرداد كامل للنظام

1. **إيقاف التطبيق**
   ```bash
   php artisan down
   ```

2. **استرداد قاعدة البيانات**
   ```bash
   php artisan restore:database "database/latest_backup.sql.enc" --confirm --drop-tables
   ```

3. **استرداد الملفات**
   ```bash
   php artisan restore:files "files/latest_backup.zip.enc" --confirm --overwrite
   ```

4. **مسح ذاكرة التطبيق**
   ```bash
   php artisan cache:clear
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   ```

5. **تشغيل التطبيق**
   ```bash
   php artisan up
   ```

### سيناريو 2: استرداد جزئي

1. **استرداد جداول محددة**
   - استخدم أدوات قاعدة البيانات لاسترداد جداول محددة من النسخة الاحتياطية

2. **استرداد ملفات محددة**
   ```bash
   # استخراج ملفات محددة من الأرشيف
   unzip storage/app/backups/files/backup.zip "config/*" -d /tmp/restore
   ```

## الأمان والتشفير

### مستويات التشفير

1. **تشفير الملفات الحساسة**: `.env`, مفاتيح API
2. **تشفير النسخ الاحتياطية**: باستخدام Laravel Crypt
3. **تشفير النقل**: HTTPS للتحميلات السحابية

### مفاتيح التشفير

- تأكد من أن `APP_KEY` في `.env` آمن ومخزن بشكل منفصل
- استخدم مفاتيح تشفير مختلفة للإنتاج والتطوير
- قم بنسخ احتياطي لمفاتيح التشفير بشكل منفصل

### أمان التخزين

- استخدم تخزين سحابي آمن (AWS S3, Google Cloud Storage)
- فعل التشفير من جانب الخادم
- استخدم سياسات IAM محدودة للوصول
- فعل المراقبة والتسجيل

## المراقبة والتنبيهات

### مراقبة النسخ الاحتياطية

```bash
# فحص حالة النسخ الاحتياطية
php artisan backup:verify --all --days=1

# فحص استخدام المساحة
du -sh storage/backups/
```

### التنبيهات

- إعداد تنبيهات عند فشل النسخ الاحتياطية
- مراقبة استخدام المساحة في التخزين
- فحص سلامة النسخ الاحتياطية بانتظام

## أفضل الممارسات

### 1. اختبار الاسترداد
- اختبر إجراءات الاسترداد بانتظام في بيئة التطوير
- وثق وقت الاسترداد والخطوات المطلوبة
- تأكد من أن البيانات المستردة سليمة

### 2. التخزين المتعدد
- احتفظ بنسخ في مواقع متعددة (محلي + سحابي + خارجي)
- استخدم 3-2-1 rule: 3 نسخ، 2 وسيط مختلف، 1 خارجي

### 3. الامتثال
- احتفظ بالنسخ للمدة المطلوبة قانونياً
- تشفير البيانات الحساسة
- ضمان خصوصية البيانات

### 4. الصيانة
- مراجعة وتحديث إجراءات النسخ الاحتياطي بانتظام
- مراقبة أداء عمليات النسخ الاحتياطي
- تحديث مفاتيح التشفير عند الحاجة

## استكشاف الأخطاء

### مشاكل شائعة

1. **فشل النسخ الاحتياطي**
   - تحقق من صلاحيات قاعدة البيانات
   - تأكد من توفر المساحة الكافية
   - فحص إعدادات الاتصال

2. **فشل الاسترداد**
   - تحقق من تطابق إصدارات قاعدة البيانات
   - تأكد من سلامة ملفات النسخ الاحتياطي
   - فحص صلاحيات الكتابة

3. **مشاكل التشفير**
   - تحقق من صحة `APP_KEY`
   - تأكد من تطابق مفاتيح التشفير
   - فحص سلامة ملفات النسخ الاحتياطي المشفرة

## الدعم والصيانة

- راجع السجلات في `storage/logs/laravel.log`
- استخدم أدوات المراقبة لتتبع حالة النسخ الاحتياطي
- احتفظ بنسخ من هذا الدليل في مواقع آمنة متعددة

---

**ملاحظة**: هذا النظام مصمم ليكون مرنًا وقابلاً للتخصيص حسب احتياجات البيئة المحددة. تأكد من اختبار جميع الإجراءات في بيئة التطوير قبل التطبيق في الإنتاج.