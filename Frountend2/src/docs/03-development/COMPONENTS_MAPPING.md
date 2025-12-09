# 📋 دليل نقل الـ Components - Components Migration Map

## ✅ تم نقلها (5 من 48)

### Auth Module ✅
- [x] Login.tsx → `/src/features/auth/components/Login.tsx`

### POS Module ✅
- [x] CashierPOS.tsx → `/src/features/pos/components/CashierPOS.tsx`
- [x] NewSale.tsx → `/src/features/pos/components/NewSale.tsx`

### Dashboard Module ✅
- [x] ManagerDashboard.tsx → `/src/features/dashboard/components/ManagerDashboard.tsx`
- [x] Reports.tsx → `/src/features/dashboard/components/Reports.tsx`

---

## ⏳ المتبقي (43 components)

### Inventory Module (8 components)
```
/components/ → /src/features/inventory/components/

[ ] InventoryManagement.tsx
[ ] InventoryReport.tsx
[ ] ProductDetails.tsx
[ ] AddProductModal.tsx
[ ] StocktakeManagement.tsx
[ ] StocktakeExecution.tsx
[ ] StartStocktakeModal.tsx
[ ] StockAdjustments.tsx
```

### Stock Transfers Module (2 components)
```
/components/ → /src/features/stock-transfers/components/

[ ] StockTransfers.tsx
[ ] StockTransferCreate.tsx
```

### Sales Module (3 components)
```
/components/ → /src/features/sales/components/

[ ] SalesLog.tsx
[ ] SalesProfitReport.tsx
[ ] EndOfDayReport.tsx
```

### Purchases Module (2 components)
```
/components/ → /src/features/purchases/components/

[ ] PurchaseInvoice.tsx
[ ] PurchaseLog.tsx
```

### Customers Module (4 components)
```
/components/ → /src/features/customers/components/

[ ] CustomerManagement.tsx
[ ] CustomersList.tsx
[ ] CustomerReport.tsx
[ ] CRMDashboard.tsx
```

### Suppliers Module (2 components)
```
/components/ → /src/features/suppliers/components/

[ ] Suppliers.tsx
[ ] AddSupplierModal.tsx
```

### Receivables Module (5 components)
```
/components/ → /src/features/receivables/components/

[ ] ReceivablesDashboard.tsx
[ ] ReceivablesReports.tsx
[ ] AccountStatements.tsx
[ ] DetailedAccountStatement.tsx
[ ] CollectionAutomation.tsx
```

### Accounting Module (1 component)
```
/components/ → /src/features/accounting/components/

[ ] ChartOfAccounts.tsx
```

### Treasury Module (1 component)
```
/components/ → /src/features/treasury/components/

[ ] TreasuryManagement.tsx
```

### Expenses Module (2 components)
```
/components/ → /src/features/expenses/components/

[ ] ExpensesManagement.tsx
[ ] AddExpenseModal.tsx
```

### Employees Module (2 components)
```
/components/ → /src/features/employees/components/

[ ] Employees.tsx
[ ] AddEmployeeModal.tsx
```

### Marketing Module (3 components)
```
/components/ → /src/features/marketing/components/

[ ] PromotionsManagement.tsx
[ ] CreatePromotionModal.tsx
[ ] MarketingCampaigns.tsx
```

### Branches Module (2 components)
```
/components/ → /src/features/branches/components/

[ ] Branches.tsx
[ ] BranchesWarehouses.tsx
```

### Settings Module (4 components)
```
/components/ → /src/features/settings/components/

[ ] SystemSettings.tsx
[ ] Taxes.tsx
[ ] UsersRoles.tsx
[ ] RolesPermissions.tsx
```

### Shared Layout (3 components)
```
/components/ → /src/shared/components/layout/

[ ] Sidebar.tsx (النسخة النهائية)
[x] SidebarV2.tsx (DELETE)
[x] SidebarV3.tsx (DELETE)
```

---

## 📊 التقدم

```
✅ Done:  5/48 (10%)
⏳ Todo: 43/48 (90%)
```

---

## 🔄 خطوات النقل القياسية

لكل component:

1. **قراءة الملف:**
   ```bash
   /components/ComponentName.tsx
   ```

2. **تحديث imports:**
   ```typescript
   // قبل
   import { Card } from './ui/card';
   
   // بعد
   import { Card } from '@/shared/components/ui/card';
   ```

3. **نقل إلى:**
   ```bash
   /src/features/[module]/components/ComponentName.tsx
   ```

4. **تحديث index.ts:**
   ```typescript
   export { default as ComponentName } from './components/ComponentName';
   ```

---

## 🎯 الأولوية التالية

### Priority 1 (Settings - 4 components)
1. SystemSettings.tsx
2. Taxes.tsx
3. UsersRoles.tsx
4. RolesPermissions.tsx

### Priority 2 (Inventory - 10 components)
5-14. All Inventory + Stock Transfers

### Priority 3 (Sales & Financial - 13 components)
15-27. Sales, Purchases, Receivables, Accounting, Treasury, Expenses

### Priority 4 (Others - 13 components)
28-40. Customers, Suppliers, Employees, Marketing, Branches

### Priority 5 (Layout - 1 component)
41. Sidebar.tsx

---

**الحالة:** 5 تم نقلها، 43 متبقية  
**آخر تحديث:** 5 ديسمبر 2025
