# 📋 خطة الترحيل الحقيقية - Real Migration Plan

## 🎯 الهدف
نقل الـ **48 component** من `/components` إلى الهيكلة الجديدة في `/src/features`

---

## 📊 تصنيف الـ Components

### 1️⃣ Auth Module (2 components)
```
/src/features/auth/
  └── components/
      └── Login.tsx
```

### 2️⃣ POS Module (2 components)
```
/src/features/pos/
  └── components/
      ├── CashierPOS.tsx
      └── NewSale.tsx
```

### 3️⃣ Inventory Module (8 components)
```
/src/features/inventory/
  └── components/
      ├── InventoryManagement.tsx
      ├── InventoryReport.tsx
      ├── ProductDetails.tsx
      ├── AddProductModal.tsx
      ├── StocktakeManagement.tsx
      ├── StocktakeExecution.tsx
      ├── StartStocktakeModal.tsx
      └── StockAdjustments.tsx
```

### 4️⃣ Stock Transfers Module (2 components)
```
/src/features/stock-transfers/
  └── components/
      ├── StockTransfers.tsx
      └── StockTransferCreate.tsx
```

### 5️⃣ Sales Module (3 components)
```
/src/features/sales/
  └── components/
      ├── SalesLog.tsx
      ├── SalesProfitReport.tsx
      └── EndOfDayReport.tsx
```

### 6️⃣ Purchases Module (2 components)
```
/src/features/purchases/
  └── components/
      ├── PurchaseInvoice.tsx
      └── PurchaseLog.tsx
```

### 7️⃣ Customers Module (4 components)
```
/src/features/customers/
  └── components/
      ├── CustomerManagement.tsx
      ├── CustomersList.tsx
      ├── CustomerReport.tsx
      └── CRMDashboard.tsx
```

### 8️⃣ Suppliers Module (2 components)
```
/src/features/suppliers/
  └── components/
      ├── Suppliers.tsx
      └── AddSupplierModal.tsx
```

### 9️⃣ Receivables Module (4 components)
```
/src/features/receivables/
  └── components/
      ├── ReceivablesDashboard.tsx
      ├── ReceivablesReports.tsx
      ├── AccountStatements.tsx
      ├── DetailedAccountStatement.tsx
      └── CollectionAutomation.tsx
```

### 🔟 Accounting Module (1 component)
```
/src/features/accounting/
  └── components/
      └── ChartOfAccounts.tsx
```

### 1️⃣1️⃣ Treasury Module (1 component)
```
/src/features/treasury/
  └── components/
      └── TreasuryManagement.tsx
```

### 1️⃣2️⃣ Expenses Module (2 components)
```
/src/features/expenses/
  └── components/
      ├── ExpensesManagement.tsx
      └── AddExpenseModal.tsx
```

### 1️⃣3️⃣ Employees Module (2 components)
```
/src/features/employees/
  └── components/
      ├── Employees.tsx
      └── AddEmployeeModal.tsx
```

### 1️⃣4️⃣ Marketing Module (3 components)
```
/src/features/marketing/
  └── components/
      ├── PromotionsManagement.tsx
      ├── CreatePromotionModal.tsx
      └── MarketingCampaigns.tsx
```

### 1️⃣5️⃣ Branches Module (2 components)
```
/src/features/branches/
  └── components/
      ├── Branches.tsx
      └── BranchesWarehouses.tsx
```

### 1️⃣6️⃣ Settings Module (3 components)
```
/src/features/settings/
  └── components/
      ├── SystemSettings.tsx
      ├── Taxes.tsx
      ├── UsersRoles.tsx
      └── RolesPermissions.tsx
```

### 1️⃣7️⃣ Dashboard Module (2 components)
```
/src/features/dashboard/
  └── components/
      ├── ManagerDashboard.tsx
      └── Reports.tsx
```

### 1️⃣8️⃣ Layout Module (3 components)
```
/src/shared/components/layout/
  ├── Sidebar.tsx          ← النسخة النهائية
  ├── SidebarV2.tsx        ← DELETE
  └── SidebarV3.tsx        ← DELETE
```

---

## 📋 ملخص التصنيف

| Module | Components | الحالة |
|--------|------------|--------|
| Auth | 1 | ⏳ |
| POS | 2 | ⏳ |
| Inventory | 8 | ⏳ |
| Stock Transfers | 2 | ⏳ |
| Sales | 3 | ⏳ |
| Purchases | 2 | ⏳ |
| Customers | 4 | ⏳ |
| Suppliers | 2 | ⏳ |
| Receivables | 5 | ⏳ |
| Accounting | 1 | ⏳ |
| Treasury | 1 | ⏳ |
| Expenses | 2 | ⏳ |
| Employees | 2 | ⏳ |
| Marketing | 3 | ⏳ |
| Branches | 2 | ⏳ |
| Settings | 4 | ⏳ |
| Dashboard | 2 | ⏳ |
| Layout (shared) | 1 | ⏳ |

**المجموع:** 48 component في 18 module

---

## 🚀 خطة التنفيذ

### المرحلة 1: إنشاء البنية (Priority 1)
```bash
# إنشاء جميع مجلدات الـ features
/src/features/auth/components/
/src/features/pos/components/
/src/features/inventory/components/
... (كل الوحدات)
```

### المرحلة 2: نقل الـ Components (Priority 2)
- نقل كل component إلى module الخاص به
- إضافة index.ts لكل module
- تحديث الـ imports

### المرحلة 3: إنشاء البنية الكاملة لكل Module (Priority 3)
```
/src/features/[module]/
  ├── /api              # API calls
  ├── /hooks            # React Query hooks
  ├── /stores           # Zustand stores (if needed)
  ├── /types            # Types
  ├── /components       # Components
  └── index.ts          # Exports
```

### المرحلة 4: حذف المجلد القديم (Priority 4)
- حذف `/components` القديم
- التأكد من عمل كل شيء

---

## ✅ الخطة

سأبدأ الآن بـ:
1. ✅ إنشاء كل مجلدات الـ features
2. ✅ نقل الـ components
3. ✅ إنشاء index.ts لكل module
4. ✅ تحديث App.tsx

---

**جاهز للتنفيذ!**
