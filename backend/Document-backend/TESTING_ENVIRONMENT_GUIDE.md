# بيئة الاختبار الشاملة للنظام ERP

## نظرة عامة

تم إنشاء بيئة اختبار شاملة للنظام ERP تتبع مبادئ Domain-Driven Design (DDD) مع دعم لجميع مستويات الاختبار من Unit Tests إلى End-to-End Tests.

## المكونات المُنشأة

### 1. ملفات التكوين
- `.env.testing` - متغيرات البيئة للاختبارات
- `phpunit.xml` - تكوين PHPUnit مع test suites متعددة
- `composer.json` - تم إضافة packages إضافية للاختبار

### 2. قواعد البيانات
- **قاعدة بيانات الاختبار**: `super_testing`
- **TestingSeeder**: بيانات شاملة لجميع domains
- **Database transactions**: لضمان نظافة البيانات بين الاختبارات

### 3. Test Cases الأساسية
- **IntegrationTestCase**: للاختبارات التكاملية
- **E2ETestCase**: للاختبارات الشاملة
- **ExampleIntegrationTest**: أمثلة عملية

### 4. Test Suites
- **Unit**: اختبارات الوحدات
- **Integration**: اختبارات التكامل
- **E2E**: اختبارات شاملة
- **Performance**: اختبارات الأداء
- **Security**: اختبارات الأمان

## إعداد البيئة

### 1. تثبيت المتطلبات
```bash
cd backend
composer install
```

### 2. إعداد قاعدة البيانات للاختبار
```bash
# إنشاء قاعدة البيانات
mysql -u root -p
CREATE DATABASE super_testing;
exit;

# تشغيل الـ migrations
php artisan migrate --env=testing

# تشغيل الـ seeders للاختبار
php artisan db:seed --class=TestingSeeder --env=testing
```

### 3. تشغيل الاختبارات

#### جميع الاختبارات
```bash
php artisan test
```

#### اختبارات محددة
```bash
# Unit tests فقط
php artisan test --testsuite=Unit

# Integration tests فقط
php artisan test --testsuite=Integration

# اختبار ملف محدد
php artisan test tests/Unit/Domains/Sales/ValueObjects/MoneyTest.php

# اختبار مع coverage
php artisan test --coverage
```

#### اختبارات الأداء
```bash
# Performance tests
php artisan test --testsuite=Performance

# Load testing (1000+ requests/second)
php artisan test tests/Performance/LoadTestingTest.php

# Stress testing (extreme scenarios)
php artisan test tests/Performance/StressTestingTest.php

# Endurance testing (long duration)
php artisan test tests/Performance/EnduranceTestingTest.php

# Scalability testing (horizontal growth)
php artisan test tests/Performance/ScalabilityTestingTest.php

# Run all performance tests with reporting
php artisan performance:run --type=all --report --verbose

# مع PHPBench (إذا تم تثبيته)
vendor/bin/phpbench run
```

#### اختبارات الحمل الخارجية (Artillery)
```bash
# Install Artillery
npm install -g artillery

# Load testing with Artillery
artillery run artillery-config.yml

# Stress testing
artillery run artillery-stress-test.yml

# Distributed load testing
artillery run-cluster artillery-config.yml --count 5 --workers 10
```

#### اختبارات الأمان
```bash
php artisan test --testsuite=Security
```

## هيكل الاختبارات

```
tests/
├── Unit/                          # اختبارات الوحدات
│   └── Domains/
│       ├── Sales/
│       │   ├── Aggregates/
│       │   ├── ValueObjects/
│       │   └── Services/
│       └── [Other Domains...]
├── Integration/                   # اختبارات التكامل
├── E2E/                          # اختبارات شاملة
├── Performance/                  # اختبارات الأداء
├── Security/                     # اختبارات الأمان
├── reports/                      # تقارير الاختبار
├── IntegrationTestCase.php       # Base class للتكامل
├── E2ETestCase.php              # Base class للـ E2E
└── DomainTestCase.php           # Base class للـ Domain
```

## البيانات التجريبية

يحتوي `TestingSeeder` على:

- **العملات**: YER و USD
- **الشركة**: Test ERP Company
- **الفروع والمستودعات**: Main Branch و Main Warehouse
- **الوحدات والضرائب**: Piece unit و VAT 5%
- **المستخدمون والأدوار**: Admin, Manager, Cashier, Sales
- **العملاء والموردين**: Test customers و suppliers
- **المنتجات**: Test products مع categories
- **حسابات الدليل**: Asset, Revenue, Expense accounts

## Test Data Access

### في Integration Tests
```php
use Tests\IntegrationTestCase;

class ExampleTest extends IntegrationTestCase
{
    public function test_example()
    {
        // البيانات التجريبية متاحة تلقائياً
        $customer = \App\Models\Customer::where('email', 'customer1@test.com')->first();
        $product = \App\Domains\Inventory\Models\Product::where('sku', 'TEST001')->first();

        // ... test logic
    }
}
```

### في E2E Tests
```php
use Tests\E2ETestCase;

class SalesProcessTest extends E2ETestCase
{
    public function test_complete_sales_process()
    {
        $testData = $this->getE2ETestData();

        // استخدام البيانات المُعدة
        $customer = $testData['customer'];
        $product = $testData['product'];

        // ... E2E test logic
    }
}
```

## CI/CD Integration

### GitHub Actions
تم إعداد workflow في `.github/workflows/testing.yml`:

```yaml
jobs:
  test:
    services:
      mysql:
        image: mysql:8.0
        env:
          MYSQL_DATABASE: super_testing

    steps:
    - name: Run Unit Tests
      run: php artisan test --testsuite=Unit --coverage --min=90

    - name: Run Integration Tests
      run: php artisan test --testsuite=Integration --coverage --min=85

    - name: Run E2E Tests
      run: php artisan test --testsuite=E2E --coverage --min=80
```

## أهداف التغطية

- **Unit Tests**: ≥90% تغطية
- **Integration Tests**: ≥85% تغطية
- **E2E Tests**: ≥80% تغطية
- **إجمالي التغطية**: ≥85%

## Performance Benchmarks

- **API Response Time**: <500ms للـ 95th percentile
- **Test Execution Time**: <30 دقيقة للـ full suite
- **Memory Usage**: <100MB لكل request
- **Concurrent Users**: دعم 100+ مستخدم متزامن
- **Load Testing Target**: 1000+ requests/second
- **Stress Testing**: دعم سيناريوهات قصوى
- **Endurance Testing**: اختبار مستمر لساعات
- **Scalability Testing**: نمو أفقي وتوسع

## أنواع اختبارات الأداء الجديدة

### 1. Load Testing (اختبار الحمل)
- **الهدف**: محاكاة 1000+ طلب/ثانية
- **السيناريوهات**:
  - حمل متزامن عالي
  - تحمل مستمر
  - تجمع اتصالات قاعدة البيانات
  - أداء التخزين المؤقت تحت الحمل
  - تحديد معدل الطلبات

### 2. Stress Testing (اختبار الضغط)
- **الهدف**: اختبار السيناريوهات القصوى
- **السيناريوهات**:
  - مستخدمون متزامنون أقصى
  - عمليات على مجموعات بيانات هائلة
  - ضغط الذاكرة
  - استنزاف اتصالات قاعدة البيانات
  - أداء التخزين المؤقت في الظروف القصوى

### 3. Endurance Testing (اختبار التحمل)
- **الهدف**: اختبار الأداء على المدى الطويل
- **السيناريوهات**:
  - كشف تسريبات الذاكرة
  - استقرار اتصالات قاعدة البيانات
  - تدهور أداء التخزين المؤقت
  - استقرار معالجة قوائم الانتظار

### 4. Scalability Testing (اختبار القابلية للتوسع)
- **الهدف**: اختبار النمو الأفقي
- **السيناريوهات**:
  - قدرات التوسع الأفقي
  - قابلية قراءة قاعدة البيانات للتوسع
  - توسع مجموعة التخزين المؤقت
  - جاهزية تقسيم البيانات
  - محاكاة موازن التحميل
  - توسع اتصال الخدمات الدقيقة
  - توسع الأصول الثابتة لـ CDN

## Security Testing

### Authentication & Authorization
```php
public function test_unauthenticated_access_blocked()
{
    $response = $this->getJson('/api/sales/invoices');
    $response->assertStatus(401);
}
```

### Input Validation
```php
public function test_sql_injection_prevention()
{
    $user = User::factory()->create();
    $maliciousInput = "'; DROP TABLE users; --";

    $response = $this->actingAs($user)
        ->postJson('/api/sales/customers', [
            'name' => $maliciousInput,
            'email' => 'test@example.com'
        ]);

    $response->assertStatus(201);
    // Verify data is properly escaped
}
```

## استكشاف الأخطاء

### مشاكل شائعة

1. **Database connection errors**
   ```bash
   # تأكد من إنشاء قاعدة البيانات
   mysql -u root -p -e "CREATE DATABASE super_testing;"

   # تشغيل migrations
   php artisan migrate --env=testing
   ```

2. **Permission errors**
   ```bash
   # تأكد من صلاحيات المستخدم
   GRANT ALL PRIVILEGES ON super_testing.* TO 'root'@'localhost';
   FLUSH PRIVILEGES;
   ```

3. **Package installation issues**
   ```bash
   composer install --no-dev
   composer update --ignore-platform-req=ext-zip
   ```

## التطوير المستقبلي

### إضافة اختبارات جديدة

1. **Unit Tests**: للـ business logic الجديدة
2. **Integration Tests**: للتفاعلات بين domains
3. **E2E Tests**: للـ business processes الجديدة
4. **Performance Tests**: للـ critical paths
5. **Security Tests**: للـ new endpoints

### Test Data Management

- استخدام Factories لإنشاء بيانات ديناميكية
- RefreshDatabase trait للنظافة
- Database transactions للأداء

### Monitoring & Reporting

- Coverage reports في `tests/reports/`
- Performance metrics tracking
- Automated test failure notifications
- **نظام مراقبة الأداء**: `PerformanceMonitoringService`
- **تقارير الأداء**: تقارير شاملة مع توصيات
- **تنبيهات الأداء**: مراقبة تلقائية للحدود
- **خطوط الأساس للأداء**: مقارنة مع معايير الأداء

#### مراقبة الأداء
```bash
# مراقبة عملية محددة
$monitoring = app(PerformanceMonitoringService::class);
$monitoring->startMonitoring('database_query');
// ... run operation
$metrics = $monitoring->stopMonitoring('database_query');

# عرض التنبيهات
$alerts = $monitoring->getPerformanceAlerts();

# إنشاء تقرير
$report = $monitoring->generatePerformanceReport('1 hour');
```

#### قواعد البيانات للأداء
- `performance_metrics`: مقاييس الأداء
- `performance_alerts`: تنبيهات الأداء
- `performance_reports`: تقارير الأداء
- `performance_baselines`: خطوط الأساس
- `load_test_results`: نتائج اختبارات الحمل

## الدعم والمساعدة

لأي استفسارات حول بيئة الاختبار:

1. راجع هذا الدليل أولاً
2. تحقق من logs في `storage/logs/`
3. راجع test results والـ error messages
4. استخدم `--verbose` flag لتفاصيل إضافية

---

**تم إنشاء بيئة الاختبار الشاملة بنجاح! 🎉**

البيئة جاهزة لدعم التطوير والاختبار المستمر للنظام ERP.