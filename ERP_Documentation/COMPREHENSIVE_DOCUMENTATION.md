# الوثائق الشاملة لنظام ERP Laravel

## جدول المحتويات
1. [نظرة عامة على المشروع](#نظرة-عامة-على-المشروع)
2. [البنية المعمارية](#البنية-المعمارية)
3. [النماذج والعلاقات](#النماذج-والعلاقات)
4. [الخدمات والمستودعات](#الخدمات-والمستودعات)
5. [واجهات برمجة التطبيقات](#واجهات-برمجة-التطبيقات)
6. [قاعدة البيانات والهجرات](#قاعدة-البيانات-والهجرات)
7. [الأمان والصلاحيات](#الأمان-والصلاحيات)
8. [أمثلة الكود](#أمثلة-الكود)

---

## نظرة عامة على المشروع

### الوصف
نظام ERP (تخطيط موارد المؤسسة) مبني بـ Laravel 12 مع PHP 8.2، يوفر إدارة شاملة للمبيعات، المخزون، المحاسبة، والعملاء.

### التقنيات المستخدمة
- **Backend**: Laravel 12.0, PHP 8.2
- **Database**: SQLite (قابل للتغيير إلى MySQL/PostgreSQL)
- **Authentication**: Laravel Sanctum
- **Permissions**: Spatie Laravel Permission
- **Activity Logging**: Spatie Laravel Activity Log
- **Frontend**: React + TypeScript + Vite

### الحزم الأساسية
```json
{
    "laravel/framework": "^12.0",
    "laravel/sanctum": "^4.2",
    "spatie/laravel-permission": "^6.23",
    "spatie/laravel-activitylog": "^4.10"
}
```

---

## البنية المعمارية

### نمط Action-Repository
النظام يتبع نمط Action-Repository لفصل منطق الأعمال عن طبقة البيانات:

```
HTTP Request → Controller → Form Request → Action → Repository → Database
                    ↓
              Resource → JSON Response
```

### المكونات الأساسية

#### 1. Controllers (المتحكمات)
- **الدور**: معالجة طلبات HTTP وإرجاع الاستجابات
- **المسؤولية**: التحقق من الصلاحيات، تفويض العمليات للـ Actions
- **المثال**: `SalesInvoiceController`

#### 2. Form Requests (طلبات النماذج)
- **الدور**: التحقق من صحة البيانات المدخلة
- **المسؤولية**: التأكد من صحة البيانات قبل وصولها لمنطق الأعمال
- **المثال**: `StoreSalesInvoiceRequest`

#### 3. Actions (الإجراءات)
- **الدور**: تنسيق العمليات المعقدة
- **المسؤولية**: إدارة المعاملات، تنسيق عدة repositories
- **المثال**: `CreateSalesInvoiceAction`

#### 4. Repositories (المستودعات)
- **الدور**: الوصول لقاعدة البيانات
- **المسؤولية**: عمليات CRUD، الاستعلامات المعقدة
- **المثال**: `SalesInvoiceRepository`

#### 5. Services (الخدمات)
- **الدور**: منطق الأعمال المتخصص
- **المسؤولية**: العمليات المعقدة، التكامل مع أنظمة خارجية
- **المثال**: `AccountMap`, `InventoryService`

#### 6. Resources (الموارد)
- **الدور**: تنسيق استجابات API
- **المسؤولية**: تحويل النماذج إلى JSON منظم
- **المثال**: `SalesInvoiceResource`

---

## النماذج والعلاقات

### النماذج الأساسية

#### 1. SalesInvoice (فاتورة المبيعات)
```php
class SalesInvoice extends Model
{
    protected $fillable = [
        'invoice_number', 'customer_id', 'branch_id', 'user_id',
        'invoice_date', 'due_date', 'subtotal', 'tax_amount',
        'discount_amount', 'grand_total', 'paid_amount', 'status'
    ];

    // العلاقات
    public function customer() { return $this->belongsTo(Customer::class); }
    public function salesInvoiceItems() { return $this->hasMany(SalesInvoiceItem::class); }
    public function journalEntry() { return $this->belongsTo(JournalEntry::class); }
}
```

#### 2. Product (المنتج)
```php
class Product extends Model
{
    protected $fillable = [
        'name', 'sku', 'barcode', 'category_id', 'unit_id',
        'description', 'is_active', 'track_inventory'
    ];

    // العلاقات
    public function category() { return $this->belongsTo(Category::class); }
    public function inventory() { return $this->hasMany(Inventory::class); }
    public function productPrices() { return $this->hasMany(ProductPrice::class); }
}
```

#### 3. Customer (العميل)
```php
class Customer extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'address', 'city', 'country',
        'tax_number', 'credit_limit', 'payment_terms', 'is_active'
    ];

    // العلاقات
    public function salesInvoices() { return $this->hasMany(SalesInvoice::class); }
    public function chartOfAccount() { return $this->belongsTo(ChartOfAccount::class); }
}
```

#### 4. Inventory (المخزون)
```php
class Inventory extends Model
{
    protected $fillable = [
        'product_id', 'warehouse_id', 'quantity_on_hand',
        'quantity_reserved', 'quantity_available', 'reorder_level',
        'max_stock_level', 'average_cost'
    ];

    // العلاقات
    public function product() { return $this->belongsTo(Product::class); }
    public function warehouse() { return $this->belongsTo(Warehouse::class); }
}
```

### خريطة العلاقات
```
Customer (1) ←→ (N) SalesInvoice (1) ←→ (N) SalesInvoiceItem (N) ←→ (1) Product
    ↓                    ↓                                              ↓
ChartOfAccount    JournalEntry                                    Inventory
    ↓                    ↓                                              ↓
AccountBalance    JournalEntryLine                               Warehouse
```

---

## الخدمات والمستودعات

### الخدمات الأساسية

#### 1. SalesInvoiceService
```php
class SalesInvoiceService
{
    public function createInvoice(array $data, int $userId): SalesInvoice
    {
        // التحقق من الصلاحيات
        Gate::authorize('create-sales-invoice');
        
        // التحقق من توفر المخزون
        $this->validateStockAvailability($data['items'], $data['warehouse_id']);
        
        return DB::transaction(function () use ($data, $userId) {
            // إنشاء الفاتورة
            // إضافة العناصر
            // تعديل المخزون
            // إنشاء القيد المحاسبي
        });
    }
}
```

#### 2. InventoryService
```php
class InventoryService
{
    public function adjustInventory(
        int $productId,
        int $warehouseId,
        float $quantity,
        string $type,
        float $cost,
        int $sourceId,
        string $sourceType,
        int $userId,
        string $notes = null
    ): void {
        // تعديل كمية المخزون
        // تسجيل حركة المخزون
        // تحديث التكلفة المتوسطة
    }
}
```

#### 3. AccountMap (خريطة الحسابات)
```php
class AccountMap
{
    public function getAccountId(string $systemName): ?int
    {
        return Cache::remember("account_id_{$systemName}", 3600, function () use ($systemName) {
            return ChartOfAccount::where('system_name', $systemName)->value('id');
        });
    }
    
    public function getMultipleAccountIds(array $systemNames): array
    {
        // جلب عدة حسابات مرة واحدة من الكاش
    }
}
```

### المستودعات

#### 1. SalesInvoiceRepository
```php
class SalesInvoiceRepository
{
    public function create(array $data): SalesInvoice
    {
        return SalesInvoice::create($data);
    }
    
    public function addItems(SalesInvoice $invoice, array $items): void
    {
        $itemsData = [];
        foreach ($items as $item) {
            $itemsData[] = [
                'sales_invoice_id' => $invoice->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                // ... باقي البيانات
            ];
        }
        
        SalesInvoiceItem::insert($itemsData); // إدراج مجمع
    }
}
```

---

## واجهات برمجة التطبيقات

### المسارات الأساسية

#### 1. المصادقة
```php
// تسجيل الدخول
POST /api/login
{
    "email": "user@example.com",
    "password": "password"
}

// تسجيل الخروج
POST /api/logout (مع token)
```

#### 2. المبيعات
```php
// إنشاء فاتورة مبيعات
POST /api/sales-invoices
{
    "customer_id": 1,
    "branch_id": 1,
    "invoice_date": "2024-01-15",
    "items": [
        {
            "product_id": 1,
            "quantity": 2,
            "unit_price": 100.00
        }
    ]
}

// جلب الفواتير
GET /api/sales-invoices

// جلب فاتورة محددة
GET /api/sales-invoices/{id}
```

#### 3. المنتجات
```php
// جلب المنتجات
GET /api/products

// إنشاء منتج
POST /api/products
{
    "name": "منتج جديد",
    "sku": "PRD001",
    "category_id": 1,
    "unit_id": 1
}
```

#### 4. المخزون
```php
// جلب المخزون
GET /api/inventory

// تعديل المخزون
POST /api/inventory-adjustments
{
    "warehouse_id": 1,
    "items": [
        {
            "product_id": 1,
            "adjusted_quantity": 100,
            "reason": "جرد دوري"
        }
    ]
}
```

### استجابات API

#### نجاح العملية
```json
{
    "data": {
        "id": 1,
        "invoice_number": "INV-2024-0001",
        "customer": {
            "id": 1,
            "name": "عميل تجريبي"
        },
        "items": [
            {
                "product": {
                    "id": 1,
                    "name": "منتج تجريبي"
                },
                "quantity": 2,
                "unit_price": "100.00",
                "total": "200.00"
            }
        ],
        "grand_total": "200.00"
    }
}
```

#### خطأ في التحقق
```json
{
    "message": "The given data was invalid.",
    "errors": {
        "customer_id": ["حقل العميل مطلوب."],
        "items": ["يجب أن يحتوي على عنصر واحد على الأقل."]
    }
}
```

---

## قاعدة البيانات والهجرات

### الجداول الأساسية

#### 1. sales_invoices
```sql
CREATE TABLE sales_invoices (
    id BIGINT PRIMARY KEY,
    invoice_number VARCHAR(255) UNIQUE,
    branch_id BIGINT,
    customer_id BIGINT,
    user_id BIGINT,
    invoice_date DATE,
    due_date DATE,
    subtotal DECIMAL(15,2),
    tax_amount DECIMAL(15,2),
    discount_amount DECIMAL(15,2),
    grand_total DECIMAL(15,2),
    paid_amount DECIMAL(15,2),
    status ENUM('draft', 'confirmed', 'paid', 'cancelled'),
    journal_entry_id BIGINT,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### 2. products
```sql
CREATE TABLE products (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    sku VARCHAR(100) UNIQUE,
    barcode VARCHAR(100),
    category_id BIGINT,
    unit_id BIGINT,
    description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    track_inventory BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

#### 3. inventory
```sql
CREATE TABLE inventory (
    id BIGINT PRIMARY KEY,
    product_id BIGINT,
    warehouse_id BIGINT,
    quantity_on_hand DECIMAL(15,4),
    quantity_reserved DECIMAL(15,4),
    quantity_available DECIMAL(15,4),
    reorder_level DECIMAL(15,4),
    average_cost DECIMAL(15,4),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### الفهارس المهمة
```sql
-- فهارس الأداء
CREATE INDEX idx_sales_invoices_customer_date ON sales_invoices(customer_id, invoice_date);
CREATE INDEX idx_inventory_product_warehouse ON inventory(product_id, warehouse_id);
CREATE INDEX idx_journal_entries_source ON journal_entries(source_type, source_id);
```

---

## الأمان والصلاحيات

### نظام الصلاحيات
النظام يستخدم Spatie Laravel Permission لإدارة الأدوار والصلاحيات:

#### الصلاحيات الأساسية
```php
// صلاحيات المبيعات
'create-sales-invoice'
'view-sales-invoices'
'edit-sales-invoice'
'delete-sales-invoice'

// صلاحيات المخزون
'view-inventory'
'manage-inventory-adjustments'
'manage-stock-transfers'

// صلاحيات المحاسبة
'manage-chart-of-accounts'
'manage-journal-entries'
'view-financial-reports'
```

#### الأدوار
```php
// المدير العام
'super-admin' => [
    'create-sales-invoice', 'view-sales-invoices',
    'manage-inventory-adjustments', 'manage-chart-of-accounts'
]

// موظف المبيعات
'sales-staff' => [
    'create-sales-invoice', 'view-sales-invoices'
]

// أمين المخزن
'warehouse-staff' => [
    'view-inventory', 'manage-inventory-adjustments'
]
```

### الحماية في المسارات
```php
Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('sales-invoices', SalesInvoiceController::class)
        ->middleware('permission:create-sales-invoice');
    
    Route::apiResource('inventory-adjustments', InventoryAdjustmentController::class)
        ->middleware('permission:manage-inventory-adjustments');
});
```

---

## أمثلة الكود

### 1. إنشاء فاتورة مبيعات كاملة
```php
// في CreateSalesInvoiceAction
public function execute(array $validatedData): SalesInvoice
{
    return DB::transaction(function () use ($validatedData) {
        // 1. إنشاء الفاتورة
        $invoice = $this->salesInvoiceRepository->create([
            'invoice_number' => $this->generateInvoiceNumber(),
            'customer_id' => $validatedData['customer_id'],
            'branch_id' => $validatedData['branch_id'],
            'invoice_date' => $validatedData['invoice_date'],
            'subtotal' => $this->calculateSubtotal($validatedData['items']),
            'grand_total' => $this->calculateGrandTotal($validatedData['items']),
            'status' => 'confirmed'
        ]);

        // 2. إضافة عناصر الفاتورة
        $this->salesInvoiceRepository->addItems($invoice, $validatedData['items']);

        // 3. تعديل المخزون
        $this->adjustInventoryAction->execute($validatedData['items']);

        // 4. إنشاء القيد المحاسبي
        $journalEntry = $this->createSalesJournalEntryAction->execute(
            $invoice, 
            $validatedData['items']
        );

        // 5. ربط القيد بالفاتورة
        $this->salesInvoiceRepository->setJournalEntry($invoice->id, $journalEntry->id);

        return $this->salesInvoiceRepository->findWithRelations($invoice->id, [
            'customer', 'salesInvoiceItems.product', 'journalEntry'
        ]);
    });
}
```

### 2. إنشاء قيد محاسبي للمبيعات
```php
// في CreateSalesJournalEntryAction
public function execute(SalesInvoice $invoice, array $items): JournalEntry
{
    $accountIds = $this->accountMap->getMultipleAccountIds([
        'Accounts Receivable', 'Sales Revenue', 'Cost of Goods Sold', 'Inventory'
    ]);

    $journalLines = [
        // مدين: حسابات العملاء
        [
            'account_id' => $accountIds['Accounts Receivable'],
            'debit_amount' => $invoice->grand_total,
            'credit_amount' => 0,
            'description' => "مبيعات - فاتورة {$invoice->invoice_number}"
        ],
        // دائن: إيرادات المبيعات
        [
            'account_id' => $accountIds['Sales Revenue'],
            'debit_amount' => 0,
            'credit_amount' => $invoice->subtotal,
            'description' => "إيرادات مبيعات - فاتورة {$invoice->invoice_number}"
        ],
        // مدين: تكلفة البضاعة المباعة
        [
            'account_id' => $accountIds['Cost of Goods Sold'],
            'debit_amount' => $this->calculateTotalCogs($items),
            'credit_amount' => 0,
            'description' => "تكلفة البضاعة المباعة - فاتورة {$invoice->invoice_number}"
        ],
        // دائن: المخزون
        [
            'account_id' => $accountIds['Inventory'],
            'debit_amount' => 0,
            'credit_amount' => $this->calculateTotalCogs($items),
            'description' => "تخفيض المخزون - فاتورة {$invoice->invoice_number}"
        ]
    ];

    return $this->journalEntryRepository->create([
        'entry_number' => 'SALE-' . $invoice->id,
        'entry_date' => $invoice->invoice_date,
        'description' => "فاتورة مبيعات {$invoice->invoice_number}",
        'source_type' => 'sales_invoice',
        'source_id' => $invoice->id,
        'total_debit' => $invoice->grand_total,
        'total_credit' => $invoice->grand_total,
        'lines' => $journalLines
    ]);
}
```

### 3. تعديل المخزون
```php
// في InventoryService
public function adjustInventory(
    int $productId,
    int $warehouseId,
    float $quantity,
    string $type,
    float $cost,
    int $sourceId,
    string $sourceType,
    int $userId,
    string $notes = null
): void {
    DB::transaction(function () use ($productId, $warehouseId, $quantity, $type, $cost, $sourceId, $sourceType, $userId, $notes) {
        // 1. تحديث المخزون
        $inventory = Inventory::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->first();

        if (!$inventory) {
            $inventory = Inventory::create([
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
                'quantity_on_hand' => 0,
                'quantity_available' => 0,
                'average_cost' => $cost
            ]);
        }

        // 2. حساب الكمية الجديدة
        $newQuantity = $inventory->quantity_on_hand + $quantity;
        $newAvailableQuantity = $inventory->quantity_available + $quantity;

        // 3. حساب التكلفة المتوسطة الجديدة
        if ($quantity > 0) { // إضافة للمخزون
            $totalCost = ($inventory->quantity_on_hand * $inventory->average_cost) + ($quantity * $cost);
            $newAverageCost = $newQuantity > 0 ? $totalCost / $newQuantity : $cost;
        } else {
            $newAverageCost = $inventory->average_cost;
        }

        // 4. تحديث المخزون
        $inventory->update([
            'quantity_on_hand' => $newQuantity,
            'quantity_available' => $newAvailableQuantity,
            'average_cost' => $newAverageCost
        ]);

        // 5. تسجيل حركة المخزون
        InventoryMovement::create([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
            'movement_type' => $type,
            'quantity' => $quantity,
            'unit_cost' => $cost,
            'total_cost' => $quantity * $cost,
            'balance_after' => $newQuantity,
            'source_type' => $sourceType,
            'source_id' => $sourceId,
            'user_id' => $userId,
            'notes' => $notes,
            'movement_date' => now()
        ]);
    });
}
```

---

## الخلاصة

هذا النظام مصمم ليكون:
- **قابل للتوسع**: بنية معمارية واضحة تسمح بإضافة ميزات جديدة
- **آمن**: نظام صلاحيات شامل وحماية من الثغرات الأمنية
- **سريع**: استخدام الكاش والعمليات المجمعة لتحسين الأداء
- **موثوق**: معاملات قاعدة البيانات تضمن سلامة البيانات
- **قابل للصيانة**: كود منظم وموثق بوضوح

النظام جاهز للاستخدام في بيئة الإنتاج مع إمكانية التخصيص حسب احتياجات العمل المحددة.