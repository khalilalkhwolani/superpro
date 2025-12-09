# 🚀 دليل النقل السريع - Quick Migration Guide

## ✅ تم نقلها بالفعل (7 من 48)

### Completed Modules ✅
```
✅ Auth (1/1):      Login.tsx
✅ POS (2/2):       CashierPOS.tsx, NewSale.tsx
✅ Dashboard (2/2): ManagerDashboard.tsx, Reports.tsx  
✅ Settings (2/4):  SystemSettings.tsx, Taxes.tsx
```

---

## ⚡ النقل السريع - 3 خطوات فقط

لكل component متبقي، اتبع هذه الخطوات:

### الخطوة 1: قراءة الملف
```bash
/components/ComponentName.tsx
```

### الخطوة 2: استبدال imports (Find & Replace)
```typescript
// استبدل هذا:
from './ui/
from './

// بهذا:
from '@/shared/components/ui/
from '@/shared/components/
```

### الخطوة 3: نقل إلى المجلد الصحيح
انظر الجدول أدناه ⬇️

---

## 📋 خريطة النقل الكاملة (41 متبقي)

### Settings Module (2 متبقي)
```
UsersRoles.tsx        → /src/features/settings/components/
RolesPermissions.tsx  → /src/features/settings/components/
```

### Inventory Module (8 files)
```
InventoryManagement.tsx → /src/features/inventory/components/
InventoryReport.tsx     → /src/features/inventory/components/
ProductDetails.tsx      → /src/features/inventory/components/
AddProductModal.tsx     → /src/features/inventory/components/
StocktakeManagement.tsx → /src/features/inventory/components/
StocktakeExecution.tsx  → /src/features/inventory/components/
StartStocktakeModal.tsx → /src/features/inventory/components/
StockAdjustments.tsx    → /src/features/inventory/components/
```

### Stock Transfers Module (2 files)
```
StockTransfers.tsx       → /src/features/stock-transfers/components/
StockTransferCreate.tsx  → /src/features/stock-transfers/components/
```

### Sales Module (3 files)
```
SalesLog.tsx          → /src/features/sales/components/
SalesProfitReport.tsx → /src/features/sales/components/
EndOfDayReport.tsx    → /src/features/sales/components/
```

### Purchases Module (2 files)
```
PurchaseInvoice.tsx → /src/features/purchases/components/
PurchaseLog.tsx     → /src/features/purchases/components/
```

### Customers Module (4 files)
```
CustomerManagement.tsx → /src/features/customers/components/
CustomersList.tsx      → /src/features/customers/components/
CustomerReport.tsx     → /src/features/customers/components/
CRMDashboard.tsx       → /src/features/customers/components/
```

### Suppliers Module (2 files)
```
Suppliers.tsx         → /src/features/suppliers/components/
AddSupplierModal.tsx  → /src/features/suppliers/components/
```

### Receivables Module (5 files)
```
ReceivablesDashboard.tsx      → /src/features/receivables/components/
ReceivablesReports.tsx        → /src/features/receivables/components/
AccountStatements.tsx         → /src/features/receivables/components/
DetailedAccountStatement.tsx  → /src/features/receivables/components/
CollectionAutomation.tsx      → /src/features/receivables/components/
```

### Accounting Module (1 file)
```
ChartOfAccounts.tsx → /src/features/accounting/components/
```

### Treasury Module (1 file)
```
TreasuryManagement.tsx → /src/features/treasury/components/
```

### Expenses Module (2 files)
```
ExpensesManagement.tsx → /src/features/expenses/components/
AddExpenseModal.tsx    → /src/features/expenses/components/
```

### Employees Module (2 files)
```
Employees.tsx         → /src/features/employees/components/
AddEmployeeModal.tsx  → /src/features/employees/components/
```

### Marketing Module (3 files)
```
PromotionsManagement.tsx  → /src/features/marketing/components/
CreatePromotionModal.tsx  → /src/features/marketing/components/
MarketingCampaigns.tsx    → /src/features/marketing/components/
```

### Branches Module (2 files)
```
Branches.tsx           → /src/features/branches/components/
BranchesWarehouses.tsx → /src/features/branches/components/
```

### Shared Layout (1 file)
```
Sidebar.tsx → /src/shared/components/layout/
```

**⚠️ حذف:**
```
DELETE: SidebarV2.tsx
DELETE: SidebarV3.tsx
```

---

## 🔄 بعد النقل: تحديث index.ts

لكل module، أضف exports في `index.ts`:

```typescript
// مثال: /src/features/inventory/index.ts
export { default as InventoryManagement } from './components/InventoryManagement';
export { default as InventoryReport } from './components/InventoryReport';
export { default as ProductDetails } from './components/ProductDetails';
// ... الخ
```

---

## 📊 الإحصائيات

```
Done:      7/48 (15%)
Remaining: 41/48 (85%)

By Priority:
  Settings:        2/4  (50%)  ✅
  Inventory:       0/8  (0%)   ⏳ HIGH PRIORITY
  Stock:           0/2  (0%)   ⏳ HIGH PRIORITY  
  Sales:           0/3  (0%)   ⏳ HIGH PRIORITY
  Financial:       0/11 (0%)   ⏳ MEDIUM
  Others:          0/17 (0%)   ⏳ LOW
  Layout:          0/1  (0%)   ⏳ HIGH
```

---

## ⚡ نصائح للسرعة

1. **استخدم VS Code Find & Replace (Ctrl+H)**
   - Find: `from './ui/`
   - Replace: `from '@/shared/components/ui/`

2. **استخدم Multi-cursor (Alt+Click)**
   - لتعديل عدة أسطر معاً

3. **استخدم File Explorer**
   - انسخ الملف → الصق في المجلد الجديد
   - عدّل imports فقط

4. **الترتيب المقترح:**
   - ابدأ بـ Settings (2 متبقية)
   - ثم Inventory (8) - الأهم
   - ثم Sales + Purchases (5)
   - ثم الباقي

---

## ✅ Checklist

بعد النقل الكامل:

- [ ] نقل جميع الـ 41 component
- [ ] تحديث جميع index.ts files
- [ ] حذف SidebarV2.tsx و SidebarV3.tsx
- [ ] اختبار أن كل شيء يعمل
- [ ] حذف مجلد `/components` القديم (إلا `/components/ui`)

---

## 🎯 الهدف النهائي

```
/src/features/
  ├── /auth/           ✅ 100%
  ├── /pos/            ✅ 100%
  ├── /dashboard/      ✅ 100%
  ├── /settings/       🟡 50%
  ├── /inventory/      ⏳ 0%
  ├── /sales/          ⏳ 0%
  ├── /purchases/      ⏳ 0%
  ├── /customers/      ⏳ 0%
  ├── /suppliers/      ⏳ 0%
  ├── /receivables/    ⏳ 0%
  ├── /accounting/     ⏳ 0%
  ├── /treasury/       ⏳ 0%
  ├── /expenses/       ⏳ 0%
  ├── /employees/      ⏳ 0%
  ├── /marketing/      ⏳ 0%
  └── /branches/       ⏳ 0%
```

---

**الوقت المتوقع:** 2-3 ساعات للـ 41 component المتبقية  
**الأسلوب:** نسخ → استبدال imports → نقل

---

**تم:** 15% | **متبقي:** 85%
