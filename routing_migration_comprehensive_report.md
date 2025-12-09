# تقرير شامل لمراجعة وإصلاح نظام التوجيه (Routing System Review and Repair Report)

## تاريخ التقرير
2025-11-22

## هدف الخطة (موجز)
- فصل البنية القديمة (isolate, don't delete).
- نقل/تحديث كل الروتات إلى routes/domains/*.
- تأمين التكامل: Events, Listeners, Journal Entries، وتدفق المخزون.
- اختبارات شاملة: Unit + Integration + E2E.
- نشر آمن عبر استراتيجية تدريجية (Option A).
- مدة تنفيذ مقترحة: 4 أسابيع (قابلة للتعديل حسب فريقك).

## النتيجة النهائية المتوقعة
- routes/api.php نظيف: فقط require __DIR__.'/domains/*.php'.
- كل Route داخل ملف domain خاص به مع prefix و middleware.
- لا وجود لأي use App\Http\Controllers\Api\* في ملفات routes.
- كل Domain يحتوي كامل vertical-slice (Controller → Command → Service → Repo → Event → Listener → Query → Resource).
- CI يمرّق بالاختبارات كاملة قبل أي دمج.

## ملخص الوضع الحالي
تم العثور على نظام توجيه مختلط يحتوي على مراجع للcontrollers القديمة (`App\Http\Controllers\Api\`) جنباً إلى جنب مع controllers النطاقات الجديدة (`App\Domains\<DomainName>\Controllers\<ControllerName>`). هذا ينتهك مبدأ عزل البنية القديمة تماماً.

## 1. مراجع `App\Http\Controllers\Api\` المكتشفة

### في `routes/api.php`:
- **السطر 5**: `use App\Http\Controllers\Api\UserController;` - نوع: import - الصحيح: `App\Domains\HumanResources\Controllers\UserController` - النطاق: HumanResources
- **السطر 6**: `use App\Http\Controllers\Api\UserManagementController;` - نوع: import - الصحيح: `App\Domains\HumanResources\Controllers\UserManagementController` - النطاق: HumanResources
- **السطر 7**: `use App\Http\Controllers\Api\RoleController;` - نوع: import - الصحيح: `App\Domains\HumanResources\Controllers\RoleController` - النطاق: HumanResources
- **السطر 8**: `use App\Http\Controllers\Api\PermissionController;` - نوع: import - الصحيح: `App\Domains\HumanResources\Controllers\PermissionController` - النطاق: HumanResources
- **السطر 9**: `use App\Http\Controllers\Api\ReportController;` - نوع: import - الصحيح: `App\Domains\Accounting\Controllers\ReportController` - النطاق: Accounting
- **السطر 10**: `use App\Http\Controllers\Api\AuthController;` - نوع: import - الصحيح: `App\Domains\HumanResources\Controllers\AuthController` - النطاق: HumanResources
- **السطر 12**: `use App\Http\Controllers\Api\CustomerController;` - نوع: import - الصحيح: `App\Domains\Sales\Controllers\CustomerController` - النطاق: Sales
- **السطر 16**: `use App\Http\Controllers\Api\PurchaseOrderController;` - نوع: import - الصحيح: `App\Domains\Purchasing\Controllers\PurchaseOrderController` - النطاق: Purchasing
- **السطر 17**: `use App\Http\Controllers\Api\PurchaseOrderItemController;` - نوع: import - الصحيح: `App\Domains\Purchasing\Controllers\PurchaseOrderItemController` - النطاق: Purchasing
- **السطر 19**: `use App\Http\Controllers\Api\PurchaseReturnController;` - نوع: import - الصحيح: `App\Domains\Purchasing\Controllers\PurchaseReturnController` - النطاق: Purchasing
- **السطر 20**: `use App\Http\Controllers\Api\SalesReturnController;` - نوع: import - الصحيح: `App\Domains\Sales\Controllers\SalesReturnController` - النطاق: Sales
- **السطر 21**: `use App\Http\Controllers\Api\SalesInvoiceController;` - نوع: import - الصحيح: `App\Domains\Sales\Controllers\SalesInvoiceController` - النطاق: Sales
- **السطر 22**: `use App\Http\Controllers\Api\SalesInvoiceItemController;` - نوع: import - الصحيح: `App\Domains\Sales\Controllers\SalesInvoiceItemController` - النطاق: Sales
- **السطر 30**: `use App\Http\Controllers\Api\CustomerPaymentController;` - نوع: import - الصحيح: `App\Domains\Finance\Controllers\CustomerPaymentController` - النطاق: Finance
- **السطر 32**: `use App\Http\Controllers\Api\CashierSessionController;` - نوع: import - الصحيح: `App\Domains\Sales\Controllers\CashierSessionController` - النطاق: Sales

### Routes المستخدمة للcontrollers القديمة في `routes/api.php`:
- السطر 46: `Route::post('/login', [AuthController::class, 'login']);` - HumanResources
- السطر 47: `Route::post('/register', [AuthController::class, 'register']);` - HumanResources
- السطر 50: `Route::get('/user', [AuthController::class, 'user']);` - HumanResources
- السطر 52: `Route::post('/users', [UserController::class, 'store']);` - HumanResources
- السطر 58: `Route::apiResource('customers', CustomerController::class);` - Sales
- السطر 59-63: Purchase Orders routes - Purchasing
- السطر 65: `Route::apiResource('sales-invoices', SalesInvoiceController::class);` - Sales
- السطر 72: Purchase Order Items - Purchasing
- السطر 75: Goods Receipts - Purchasing
- السطر 76: Purchase Returns - Purchasing
- السطر 79: Sales Returns - Sales
- السطر 82-84: Customer Payments - Finance
- السطر 87: Supplier Payments - Purchasing
- السطر 90-91: Cashier Sessions - Sales
- السطر 94: Sales Invoice Items - Sales
- السطر 97-105: Inventory routes - Inventory
- السطر 108: Suppliers - Purchasing
- السطر 111-112: Chart of Accounts - Accounting
- السطر 115: Journal Entries - Accounting
- السطر 118-125: User Management - HumanResources
- السطر 127-131: Role Management - HumanResources
- السطر 133-136: Permission Management - HumanResources
- السطر 139-165: Reports - Accounting

### في `routes/web.php`:
- السطر 4: `use App\Http\Controllers\Api\UserController;` - import - HumanResources
- السطر 10: `Route::get('/api/users', [UserController::class, 'index']);` - route - HumanResources

## 2. تحليل `routes/api.php`
- **انتهاكات**: يحتوي على routes مباشرة، use statements قديمة، ومراجع مختلطة
- **الإيجابيات**: يحمل ملفات domain routes في النهاية
- **المشاكل**: تعارض مع routes في domain files (مثل suppliers, goods-receipts)

## 3. تحليل ملفات Domain Routes

### HumanResources (`routes/domains/humanresources.php`):
- **Prefix**: `humanresources`
- **Controllers**: AuthController, UserManagementController
- **CRUD Mappings**: apiResource للusers
- **CQRS**: غير موجود
- **Legacy References**: لا
- **ملاحظات**: TODO للroles و permissions

### Accounting (`routes/domains/accounting.php`):
- **Prefix**: `accounting`
- **Controllers**: فارغ
- **CRUD Mappings**: لا
- **CQRS**: غير موجود
- **Legacy References**: لا
- **ملاحظات**: فارغ تماماً

### Finance (`routes/domains/finance.php`):
- **Prefix**: `finance`
- **Controllers**: فارغ
- **CRUD Mappings**: لا
- **CQRS**: غير موجود
- **Legacy References**: لا
- **ملاحظات**: فارغ تماماً

### Inventory (`routes/domains/inventory.php`):
- **Prefix**: `inventory`
- **Controllers**: InventoryController
- **CRUD Mappings**: جزئي
- **CQRS**: موجود (Commands, Events في الكود)
- **Legacy References**: لا
- **ملاحظات**: يحتاج توسيع

### Purchasing (`routes/domains/purchasing.php`):
- **Prefix**: `purchasing`
- **Controllers**: SupplierController, SupplierPaymentController, GoodsReceiptController
- **CRUD Mappings**: apiResource للsuppliers
- **CQRS**: غير موجود
- **Legacy References**: لا
- **ملاحظات**: جيد

### Sales (`routes/domains/sales.php`):
- **Prefix**: `sales`
- **Controllers**: SalesInvoiceController
- **CRUD Mappings**: جزئي
- **CQRS**: غير موجود
- **Legacy References**: لا
- **ملاحظات**: يحتاج توسيع

## 4. مقارنة التغطية المتوقعة vs الفعلية

### النطاقات المتوقعة:
- HumanResources: Auth, Users, Roles, Permissions
- Inventory: Products, Inventory, Adjustments, Transfers, Stocktakes
- Purchasing: Suppliers, Purchase Orders, Goods Receipts, Supplier Payments
- Sales: Customers, Sales Invoices, Sales Returns, Customer Payments, Cashier Sessions
- Accounting: Chart of Accounts, Journal Entries, Reports
- Finance: Financial Reports, Payments, Cashier Sessions

### التغطية الفعلية:
- HumanResources: 50% (Auth, Users فقط)
- Inventory: 30% (Inventory فقط)
- Purchasing: 70% (Suppliers, Payments, Goods Receipts)
- Sales: 20% (Sales Invoices فقط)
- Accounting: 0%
- Finance: 0%

## 5. تعارضات الRoutes
- Suppliers: في `api.php` و `purchasing.php`
- Goods Receipts: في `api.php` و `purchasing.php`
- Supplier Payments: في `api.php` و `purchasing.php`
- User Management: في `api.php` و `humanresources.php`
- Auth routes: في `api.php` و `humanresources.php`

## 6. اتساق CQRS
- Inventory: جيد (Commands, Events موجودة)
- الباقي: غير موجود - يحتاج تنفيذ

## 3. الخريطة المفصلة لكل نطاق (ملفات ومجلدات يجب أن تكون موجودة)

### Sales
```
app/Domains/Sales/
├─ Controllers/
│  ├─ SalesInvoiceController.php
│  ├─ SalesOrderController.php
│  ├─ SalesReturnController.php
│  └─ CashierSessionController.php
├─ Commands/
│  ├─ CreateSalesInvoiceCommand.php
│  └─ Handlers/CreateSalesInvoiceHandler.php
├─ Queries/
│  └─ GetSalesInvoiceQuery.php
├─ DTOs/
│  └─ SalesInvoiceData.php
├─ Models/
│  └─ SalesInvoice.php
├─ Repositories/
│  └─ SalesInvoiceRepository.php
├─ Events/
│  └─ SalesInvoiceCreated.php
├─ Listeners/
│  ├─ UpdateStockOnSalesInvoiceCreation.php
│  └─ CreateJournalEntryOnSalesInvoiceCreation.php
├─ Resources/
└─ Policies/
```

### Inventory
```
app/Domains/Inventory/
├─ Controllers/
│  ├─ ProductController.php
│  ├─ InventoryController.php
│  ├─ StockTransferController.php
│  ├─ StocktakeController.php
│  └─ InventoryAdjustmentController.php
├─ Commands/
├─ Queries/
├─ Services/
│  └─ InventoryService.php (FIFO/Avg/Cogs)
├─ Models/
│  ├─ Product.php
│  ├─ Inventory.php
│  └─ InventoryMovement.php
├─ Events/
│  └─ StockAdjusted.php
├─ Listeners/
└─ Repositories/
```

### Purchasing
```
app/Domains/Purchasing/
├─ Controllers/
│  ├─ PurchaseOrderController.php
│  ├─ PurchaseOrderItemController.php
│  ├─ GoodsReceiptController.php
│  ├─ PurchaseInvoiceController.php
│  └─ SupplierController.php
├─ Commands/
│  └─ CreatePurchaseInvoiceCommand + Handler
├─ Services/
│  └─ PurchasingService.php
├─ Events/
│  └─ PurchaseInvoiceCreated.php
├─ Listeners/
│  └─ CreateJournalEntryOnPurchaseInvoiceCreation.php
└─ Repositories/
```

### Accounting
```
app/Domains/Accounting/
├─ Controllers/
│  ├─ ChartOfAccountController.php
│  └─ JournalEntryController.php
├─ Services/
│  └─ AccountingService.php (AccountBalanceService)
├─ Models/
│  ├─ ChartOfAccount.php
│  └─ JournalEntry.php
├─ Commands/
├─ Queries/
├─ Events/
└─ Repositories/
```

### Finance
```
app/Domains/Finance/
├─ Controllers/
│  ├─ CustomerPaymentController.php
│  └─ SupplierPaymentController.php
├─ Services/
│  └─ PaymentService.php
└─ Repositories/
```

### HumanResources
```
app/Domains/HumanResources/
├─ Controllers/
│  ├─ AuthController.php
│  ├─ UserManagementController.php
│  ├─ RoleController.php
│  └─ PermissionController.php
├─ Policies/
├─ Services/
└─ Repositories/
```

## 4. نموذج ملف Domain route (قابل للنسخ)

ضع كل ملف routes/domains/x.php بهذا النمط (مثال routes/domains/sales.php):

```php
<?php
use Illuminate\Support\Facades\Route;
use App\Domains\Sales\Controllers\SalesInvoiceController;
use App\Domains\Sales\Controllers\SalesOrderController;

Route::prefix('sales')->middleware('auth:sanctum')->group(function () {
    Route::apiResource('orders', SalesOrderController::class);
    Route::apiResource('invoices', SalesInvoiceController::class);
    Route::post('invoices/{invoice}/confirm', [SalesInvoiceController::class, 'confirm']);
    Route::apiResource('returns', \App\Domains\Sales\Controllers\SalesReturnController::class);
});
```

وأزل أي تعريفات مماثلة من routes/api.php.

## 5. خطوات الإصلاح الآمن (Migration Playbook — تنفيذ تدريجي، Option A)

### خطوة 0 — تحضيرات
- Backup DB + create staging DB snapshot.
- Feature branch: `git checkout -b chore/routing-ddd-migration`.
- وضع حماية: لا تغيّر الكود الإنتاجي حتى تجتاز الاختبارات.

### خطوة 1 — تنظيف routes/api.php
- احذف كل use App\Http\Controllers\Api\* وراجع كل Route.
- اجعل routes/api.php كما في تقريرك النظيف (فقط require domain files).
- Commit: `git add routes/api.php && git commit -m "chore: load domain routes only"`

### خطوة 2 — تحديث كل domain route file
- لكل ملف domain: استبدل استخدامات الـ legacy controllers إن وجدت بالمجال الصحيح.
- شغّل: `php artisan route:list` وتأكد عدم وجود duplicates.

### خطوة 3 — الحفاظ على التوافق (compatibility layer)
- حتى لا تكسر المستهلكين الخارجيين فجأة:
- أضف redirect routes (301) أو deprecated routes في ملف منفصل `routes/legacy_redirects.php` الذي يعيد التوجيه إلى الـ domain route مقابل logging.
- مثال:
```php
Route::get('/api/customers', function () {
    return redirect()->away(url('/api/sales/customers'), 301);
});
```
- (تعطيل هذه الredirects بعد نجاح الاختبارات والـ monitoring)

### خطوة 4 — Events & Listeners
- تأكد تسجيل كل event-listener في EventServiceProvider.
- شغّل integration test يطلق SalesInvoiceCreated ويتأكد من تنفيذ both listeners (Inventory update + JournalEntry creation).

### خطوة 5 — Tests + CI
- أضف tests للتحقق من route resolution:
  - `tests/Feature/RoutingTest::test_domain_routes_resolve`
  - `tests/Integration/PurchaseToPayTest::test_full_flow`
- في CI: اجعل gate يتطلب: unit → feature → integration → newman(postman) → e2e smoke.

### خطوة 6 — نشر تدريجي
- Merge إلى staging, شغّل CI.
- نشر على staging، شغّل load test مختصر.
- إذا الأخطاء صفر، شغل production switch: قم بتفعيل legacy_redirects OFF و تحذف الـ legacy references تدريجيًا.

## 6. اختبارات أساسية يجب كتابتها الآن (الأهم أولًا)

### Unit
- Service calculations: `AccountingService::calculateJournalLines()`
- `InventoryService::checkStockAvailability()`

### Integration
- `PurchaseToPayTest`: PO → GRN → PurchaseInvoice → JournalEntry → Inventory increase
- `OrderToCashTest`: Sales Invoice → Inventory decrease → Journal entries (Revenue & COGS)

### Feature/API
- Route existence tests for each domain: `GET /api/sales/invoices → 200`
- Deprecated legacy route redirect test → 301 (temporary)

### E2E (staging)
- Full flow scripts via Newman (Postman collection): Purchase-to-Pay, Order-to-Cash, Cashier end-of-day.

## 7. قواعد الأمان والـ Policies التي يجب ضمانها
- كل Route محمي بـ `auth:sanctum` (API) أو middleware مخصص.
- كل Controller يستخدم `authorizeResource` أو FormRequests + Policies.
- تسجيل audit log لكل عمليات إنشاء/تعديل/حذف على sales/purchasing/accounting.

## 8. CI / CD pipeline موجز (GitHub Actions / GitLab CI)

### On PR:
- `composer install --no-interaction`
- `php artisan migrate --env=testing --force`
- `run phpunit --testsuite=unit`
- `run phpunit --testsuite=feature`

### On merge to staging:
- `run integration tests + newman collection`
- `run smoke E2E`

### On deploy to prod:
- `run preflight db checks, backup, deploy, run smoke tests, monitor.`

## 9. مراقبة ومقاييس بعد النشر
- مراقبة queue listeners (Laravel Horizon) — backlog threshold alert.
- مراقبة event failures (failed jobs).
- تحقق دوري من `php artisan route:list` مقابل golden master (يُخزن ملف `routes-golden.json`) — CI يتفحّص عدم regressions.

## 10. Checklist سريع قبل بدء الاختبار النهائي (تفصيلي)
- `routes/api.php` يحتوي فقط على domain requires.
- لا وجود لأي `use App\Http\Controllers\Api\*` في `routes/` أو في domain route files.
- كل domain route file يحتوي prefix و middleware.
- كل legacy route إما محول أو redirect أو معلق (commented) ولا يعمل.
- جميع Events مسجلة في EventServiceProvider.
- Integration tests لـ Purchase-to-Pay و Order-to-Cash موجودة وتعمل.
- Postman collection محدثة ومسّتخدمة المسارات الجديدة.
- CI green على كل PR.
- Backups قبل أي نشر.

## 7. خطة الإصلاح الشاملة (القديمة - استبدلت بالتفصيل أعلاه)

## 8. نسخة نظيفة من Routes

### `routes/api.php` (النظيف):
```php
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Load domain routes
require __DIR__.'/domains/accounting.php';
require __DIR__.'/domains/finance.php';
require __DIR__.'/domains/humanresources.php';
require __DIR__.'/domains/inventory.php';
require __DIR__.'/domains/purchasing.php';
require __DIR__.'/domains/sales.php';
```

### مثال لـ `routes/domains/accounting.php` (مكتمل):
```php
<?php

use Illuminate\Support\Facades\Route;
use App\Domains\Accounting\Controllers\ChartOfAccountController;
use App\Domains\Accounting\Controllers\JournalEntryController;
use App\Domains\Accounting\Controllers\ReportController;

Route::prefix('accounting')->middleware('auth:sanctum')->group(function () {
    Route::apiResource('chart-of-accounts', ChartOfAccountController::class);
    Route::apiResource('journal-entries', JournalEntryController::class);
    Route::prefix('reports')->group(function () {
        Route::get('financial/profit-and-loss', [ReportController::class, 'profitAndLoss']);
        // ... باقي الreports
    });
});
```

## 11. تحليل المراجع الحالية (بناءً على البحث)
استخدم أدوات مثل grep للعثور على جميع مراجع `App\Http\Controllers\Api\` في المشروع.

مثال:
```bash
grep -R "App\\Http\\Controllers\\Api" -l backend/ | xargs sed -n 's|App\\Http\\Controllers\\Api\\|App\\Domains\\|p'
```

قارن مع الخريطة المتوقعة للتأكد من تغطية كاملة.

## 12. مقارنة التغطية (Domain Coverage Comparison)
قارن الملفات الموجودة في `app/Domains/` مع الخريطة المفصلة.

أضف أي ملفات مفقودة (مثل DTOs, Queries, Events, Listeners) لضمان vertical-slice كامل.

## 13. ملاحظات نهائية ونصائحي الشخصية
- لا تحذف الملفات القديمة حتى تتأكد من الgreen tests والـ monitoring. عزلها يكفي (تعطيل الروتات أو تعليقها).
- اجعل كل تغيير على الروتات في PR صغير مُعزول — هذا يُقلّل المخاطر.
- تسليم تدريجي أفضل من الـ big-bang switch.
- اجعل اختبارات التكامل أولوية قبل أي نشر لأن الأخطار الحقيقية تظهر عند الربط (events/listeners)

استبدال سريع (dry-run):
```bash
# احتياطي: do not run without review
grep -R "App\\Http\\Controllers\\Api" -l backend/ | xargs sed -n 's|App\\Http\\Controllers\\Api\\|App\\Domains\\|p'
```

قوائم الروت بعد التعديل:
```bash
php artisan route:list --path=api
```

## 14. تحديثات إضافية بناءً على السياق
بناءً على التحليل الحالي، تأكد من فحص ملفات `routes/domains/*.php` للتأكد من عدم وجود مراجع قديمة.

قم بتحديث الـ todos في نظام التتبع لتشمل: تحديد المراجع، تحليل `routes/api.php`، فحص ملفات الـ domains، مقارنة التغطية.

إذا كانت هناك تغييرات مطلوبة في الخطة، حددها بوضوح قبل التنفيذ.

## 9. التوصيات (محدثة)
1. اتبع Migration Playbook خطوة بخطوة
2. أنشئ compatibility layer للـ legacy routes
3. ركز على اختبارات التكامل والـ E2E
4. استخدم CI/CD pipeline المقترح
5. راقب المقاييس بعد النشر
6. لا تحذف الكود القديم حتى التأكد من الاستقرار