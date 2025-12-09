# 🚀 Migration Script - دليل النقل السريع

## ✅ ما تم (5/48)

### Auth ✅
- `/src/features/auth/components/Login.tsx`

### POS ✅
- `/src/features/pos/components/CashierPOS.tsx`
- `/src/features/pos/components/NewSale.tsx`

### Dashboard ✅
- `/src/features/dashboard/components/ManagerDashboard.tsx`
- `/src/features/dashboard/components/Reports.tsx`

---

## 📋 قائمة النقل الكاملة (43 متبقي)

### 🔧 Settings Module (4 files)
```typescript
// 1. Settings1.tsx → SystemSettings.tsx
/components/Settings1.tsx 
→ /src/features/settings/components/SystemSettings.tsx

// 2. Taxes.tsx
/components/Taxes.tsx 
→ /src/features/settings/components/Taxes.tsx

// 3. UsersRoles.tsx
/components/UsersRoles.tsx 
→ /src/features/settings/components/UsersRoles.tsx

// 4. RolesPermissions.tsx
/components/RolesPermissions.tsx 
→ /src/features/settings/components/RolesPermissions.tsx
```

### 📦 Inventory Module (8 files)
```typescript
/components/InventoryManagement.tsx 
→ /src/features/inventory/components/InventoryManagement.tsx

/components/InventoryReport.tsx 
→ /src/features/inventory/components/InventoryReport.tsx

/components/ProductDetails.tsx 
→ /src/features/inventory/components/ProductDetails.tsx

/components/AddProductModal.tsx 
→ /src/features/inventory/components/AddProductModal.tsx

/components/StocktakeManagement.tsx 
→ /src/features/inventory/components/StocktakeManagement.tsx

/components/StocktakeExecution.tsx 
→ /src/features/inventory/components/StocktakeExecution.tsx

/components/StartStocktakeModal.tsx 
→ /src/features/inventory/components/StartStocktakeModal.tsx

/components/StockAdjustments.tsx 
→ /src/features/inventory/components/StockAdjustments.tsx
```

### 📊 Stock Transfers Module (2 files)
```typescript
/components/StockTransfers.tsx 
→ /src/features/stock-transfers/components/StockTransfers.tsx

/components/StockTransferCreate.tsx 
→ /src/features/stock-transfers/components/StockTransferCreate.tsx
```

### 💰 Sales Module (3 files)
```typescript
/components/SalesLog.tsx 
→ /src/features/sales/components/SalesLog.tsx

/components/SalesProfitReport.tsx 
→ /src/features/sales/components/SalesProfitReport.tsx

/components/EndOfDayReport.tsx 
→ /src/features/sales/components/EndOfDayReport.tsx
```

### 🛒 Purchases Module (2 files)
```typescript
/components/PurchaseInvoice.tsx 
→ /src/features/purchases/components/PurchaseInvoice.tsx

/components/PurchaseLog.tsx 
→ /src/features/purchases/components/PurchaseLog.tsx
```

### 👥 Customers Module (4 files)
```typescript
/components/CustomerManagement.tsx 
→ /src/features/customers/components/CustomerManagement.tsx

/components/CustomersList.tsx 
→ /src/features/customers/components/CustomersList.tsx

/components/CustomerReport.tsx 
→ /src/features/customers/components/CustomerReport.tsx

/components/CRMDashboard.tsx 
→ /src/features/customers/components/CRMDashboard.tsx
```

### 🏢 Suppliers Module (2 files)
```typescript
/components/Suppliers.tsx 
→ /src/features/suppliers/components/Suppliers.tsx

/components/AddSupplierModal.tsx 
→ /src/features/suppliers/components/AddSupplierModal.tsx
```

### 💵 Receivables Module (5 files)
```typescript
/components/ReceivablesDashboard.tsx 
→ /src/features/receivables/components/ReceivablesDashboard.tsx

/components/ReceivablesReports.tsx 
→ /src/features/receivables/components/ReceivablesReports.tsx

/components/AccountStatements.tsx 
→ /src/features/receivables/components/AccountStatements.tsx

/components/DetailedAccountStatement.tsx 
→ /src/features/receivables/components/DetailedAccountStatement.tsx

/components/CollectionAutomation.tsx 
→ /src/features/receivables/components/CollectionAutomation.tsx
```

### 📒 Accounting Module (1 file)
```typescript
/components/ChartOfAccounts.tsx 
→ /src/features/accounting/components/ChartOfAccounts.tsx
```

### 💰 Treasury Module (1 file)
```typescript
/components/TreasuryManagement.tsx 
→ /src/features/treasury/components/TreasuryManagement.tsx
```

### 💳 Expenses Module (2 files)
```typescript
/components/ExpensesManagement.tsx 
→ /src/features/expenses/components/ExpensesManagement.tsx

/components/AddExpenseModal.tsx 
→ /src/features/expenses/components/AddExpenseModal.tsx
```

### 👔 Employees Module (2 files)
```typescript
/components/Employees.tsx 
→ /src/features/employees/components/Employees.tsx

/components/AddEmployeeModal.tsx 
→ /src/features/employees/components/AddEmployeeModal.tsx
```

### 🎯 Marketing Module (3 files)
```typescript
/components/PromotionsManagement.tsx 
→ /src/features/marketing/components/PromotionsManagement.tsx

/components/CreatePromotionModal.tsx 
→ /src/features/marketing/components/CreatePromotionModal.tsx

/components/MarketingCampaigns.tsx 
→ /src/features/marketing/components/MarketingCampaigns.tsx
```

### 🏪 Branches Module (2 files)
```typescript
/components/Branches.tsx 
→ /src/features/branches/components/Branches.tsx

/components/BranchesWarehouses.tsx 
→ /src/features/branches/components/BranchesWarehouses.tsx
```

### 🎨 Shared Layout (1 file + Delete 2)
```typescript
/components/Sidebar.tsx 
→ /src/shared/components/layout/Sidebar.tsx

DELETE:
/components/SidebarV2.tsx
/components/SidebarV3.tsx
```

---

## 🔄 Import Pattern التغيير القياسي

### قبل (Old):
```typescript
import { Card } from './ui/card';
import { Button } from './ui/button';
import { Input } from './ui/input';
```

### بعد (New):
```typescript
import { Card } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
```

---

## 📊 الإحصائيات

```
Total Components:     48
✅ Migrated:          5 (10%)
⏳ Remaining:        43 (90%)

By Module:
  Auth:              1/1   (100%) ✅
  POS:               2/2   (100%) ✅
  Dashboard:         2/2   (100%) ✅
  Settings:          0/4   (0%)   ⏳
  Inventory:         0/8   (0%)   ⏳
  Stock Transfers:   0/2   (0%)   ⏳
  Sales:             0/3   (0%)   ⏳
  Purchases:         0/2   (0%)   ⏳
  Customers:         0/4   (0%)   ⏳
  Suppliers:         0/2   (0%)   ⏳
  Receivables:       0/5   (0%)   ⏳
  Accounting:        0/1   (0%)   ⏳
  Treasury:          0/1   (0%)   ⏳
  Expenses:          0/2   (0%)   ⏳
  Employees:         0/2   (0%)   ⏳
  Marketing:         0/3   (0%)   ⏳
  Branches:          0/2   (0%)   ⏳
  Shared Layout:     0/1   (0%)   ⏳
```

---

## 🎯 الأولويات

### Priority 1 - Core (11 files) - 2 hours
- Settings (4)
- Shared Layout (1)
- Sidebar cleanup (Delete 2)
- Inventory Management (4 أساسية)

### Priority 2 - Business Logic (15 files) - 3 hours
- Inventory Full (4 متبقية)
- Stock Transfers (2)
- Sales (3)
- Purchases (2)
- Receivables (4)

### Priority 3 - Support Modules (17 files) - 3 hours
- Accounting (1)
- Treasury (1)
- Expenses (2)
- Customers (4)
- Suppliers (2)
- Employees (2)
- Marketing (3)
- Branches (2)

**Total Estimated Time:** ~8 hours

---

**الحالة الحالية:** 5 منقولة، 43 متبقية  
**النسبة:** 10% Complete  
**آخر تحديث:** 5 ديسمبر 2025
