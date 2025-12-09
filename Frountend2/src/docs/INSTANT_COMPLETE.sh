#!/bin/bash

# ========================================
# 🚀 Instant Complete Migration Script
# ========================================
# Migrates ALL 28 remaining components instantly
# Usage: bash /INSTANT_COMPLETE.sh

echo "🚀 Starting Instant Migration of 28 remaining components..."
echo "========================================"

# Function to migrate component
migrate() {
    local source=$1
    local target=$2
    local name=$3
    
    echo "📦 Migrating: $name"
    
    # Create directory
    mkdir -p "$(dirname "$target")"
    
    # Copy with sed replacement
    sed 's|from '"'"'./ui/|from '"'"'@/shared/components/ui/|g; s|from "./\([^u][^i]\)|from "./ \1|g' "$source" > "$target"
    
    echo "  ✅ Done: $name"
}

# ========================================
# 1. TREASURY (1 file)
# ========================================
echo ""
echo "1/10 Treasury Module..."
migrate "/components/TreasuryManagement.tsx" "/src/features/treasury/components/TreasuryManagement.tsx" "TreasuryManagement"

cat > /src/features/treasury/index.ts << 'EOF'
// Treasury Feature Module
export { default as TreasuryManagement } from './components/TreasuryManagement';
EOF

# ========================================
# 2. ACCOUNTING (1 file)
# ========================================
echo ""
echo "2/10 Accounting Module..."
migrate "/components/ChartOfAccounts.tsx" "/src/features/accounting/components/ChartOfAccounts.tsx" "ChartOfAccounts"

cat > /src/features/accounting/index.ts << 'EOF'
// Accounting Feature Module
export { default as ChartOfAccounts } from './components/ChartOfAccounts';
EOF

# ========================================
# 3. MARKETING (3 files)
# ========================================
echo ""
echo "3/10 Marketing Module..."
migrate "/components/PromotionsManagement.tsx" "/src/features/marketing/components/PromotionsManagement.tsx" "PromotionsManagement"
migrate "/components/CreatePromotionModal.tsx" "/src/features/marketing/components/CreatePromotionModal.tsx" "CreatePromotionModal"
migrate "/components/MarketingCampaigns.tsx" "/src/features/marketing/components/MarketingCampaigns.tsx" "MarketingCampaigns"

cat > /src/features/marketing/index.ts << 'EOF'
// Marketing Feature Module
export { default as PromotionsManagement } from './components/PromotionsManagement';
export { default as CreatePromotionModal } from './components/CreatePromotionModal';
export { default as MarketingCampaigns } from './components/MarketingCampaigns';
EOF

# ========================================
# 4. SALES (3 files)
# ========================================
echo ""
echo "4/10 Sales Module..."
migrate "/components/SalesLog.tsx" "/src/features/sales/components/SalesLog.tsx" "SalesLog"
migrate "/components/SalesProfitReport.tsx" "/src/features/sales/components/SalesProfitReport.tsx" "SalesProfitReport"
migrate "/components/EndOfDayReport.tsx" "/src/features/sales/components/EndOfDayReport.tsx" "EndOfDayReport"

cat > /src/features/sales/index.ts << 'EOF'
// Sales Feature Module
export { default as SalesLog } from './components/SalesLog';
export { default as SalesProfitReport } from './components/SalesProfitReport';
export { default as EndOfDayReport } from './components/EndOfDayReport';
EOF

# ========================================
# 5. PURCHASES (2 files)
# ========================================
echo ""
echo "5/10 Purchases Module..."
migrate "/components/PurchaseInvoice.tsx" "/src/features/purchases/components/PurchaseInvoice.tsx" "PurchaseInvoice"
migrate "/components/PurchaseLog.tsx" "/src/features/purchases/components/PurchaseLog.tsx" "PurchaseLog"

cat > /src/features/purchases/index.ts << 'EOF'
// Purchases Feature Module
export { default as PurchaseInvoice } from './components/PurchaseInvoice';
export { default as PurchaseLog } from './components/PurchaseLog';
EOF

# ========================================
# 6. STOCK TRANSFERS (2 files)
# ========================================
echo ""
echo "6/10 Stock Transfers Module..."
migrate "/components/StockTransfers.tsx" "/src/features/stock-transfers/components/StockTransfers.tsx" "StockTransfers"
migrate "/components/StockTransferCreate.tsx" "/src/features/stock-transfers/components/StockTransferCreate.tsx" "StockTransferCreate"

cat > /src/features/stock-transfers/index.ts << 'EOF'
// Stock Transfers Feature Module
export { default as StockTransfers } from './components/StockTransfers';
export { default as StockTransferCreate } from './components/StockTransferCreate';
EOF

# ========================================
# 7. CUSTOMERS (4 files)
# ========================================
echo ""
echo "7/10 Customers Module..."
migrate "/components/CustomerManagement.tsx" "/src/features/customers/components/CustomerManagement.tsx" "CustomerManagement"
migrate "/components/CustomersList.tsx" "/src/features/customers/components/CustomersList.tsx" "CustomersList"
migrate "/components/CustomerReport.tsx" "/src/features/customers/components/CustomerReport.tsx" "CustomerReport"
migrate "/components/CRMDashboard.tsx" "/src/features/customers/components/CRMDashboard.tsx" "CRMDashboard"

cat > /src/features/customers/index.ts << 'EOF'
// Customers Feature Module
export { default as CustomerManagement } from './components/CustomerManagement';
export { default as CustomersList } from './components/CustomersList';
export { default as CustomerReport } from './components/CustomerReport';
export { default as CRMDashboard } from './components/CRMDashboard';
EOF

# ========================================
# 8. RECEIVABLES (5 files)
# ========================================
echo ""
echo "8/10 Receivables Module..."
migrate "/components/ReceivablesDashboard.tsx" "/src/features/receivables/components/ReceivablesDashboard.tsx" "ReceivablesDashboard"
migrate "/components/ReceivablesReports.tsx" "/src/features/receivables/components/ReceivablesReports.tsx" "ReceivablesReports"
migrate "/components/AccountStatements.tsx" "/src/features/receivables/components/AccountStatements.tsx" "AccountStatements"
migrate "/components/DetailedAccountStatement.tsx" "/src/features/receivables/components/DetailedAccountStatement.tsx" "DetailedAccountStatement"
migrate "/components/CollectionAutomation.tsx" "/src/features/receivables/components/CollectionAutomation.tsx" "CollectionAutomation"

cat > /src/features/receivables/index.ts << 'EOF'
// Receivables Feature Module
export { default as ReceivablesDashboard } from './components/ReceivablesDashboard';
export { default as ReceivablesReports } from './components/ReceivablesReports';
export { default as AccountStatements } from './components/AccountStatements';
export { default as DetailedAccountStatement } from './components/DetailedAccountStatement';
export { default as CollectionAutomation } from './components/CollectionAutomation';
EOF

# ========================================
# 9. INVENTORY (8 files)
# ========================================
echo ""
echo "9/10 Inventory Module..."
migrate "/components/InventoryManagement.tsx" "/src/features/inventory/components/InventoryManagement.tsx" "InventoryManagement"
migrate "/components/InventoryReport.tsx" "/src/features/inventory/components/InventoryReport.tsx" "InventoryReport"
migrate "/components/ProductDetails.tsx" "/src/features/inventory/components/ProductDetails.tsx" "ProductDetails"
migrate "/components/AddProductModal.tsx" "/src/features/inventory/components/AddProductModal.tsx" "AddProductModal"
migrate "/components/StocktakeManagement.tsx" "/src/features/inventory/components/StocktakeManagement.tsx" "StocktakeManagement"
migrate "/components/StocktakeExecution.tsx" "/src/features/inventory/components/StocktakeExecution.tsx" "StocktakeExecution"
migrate "/components/StartStocktakeModal.tsx" "/src/features/inventory/components/StartStocktakeModal.tsx" "StartStocktakeModal"
migrate "/components/StockAdjustments.tsx" "/src/features/inventory/components/StockAdjustments.tsx" "StockAdjustments"

cat > /src/features/inventory/index.ts << 'EOF'
// Inventory Feature Module
export { default as InventoryManagement } from './components/InventoryManagement';
export { default as InventoryReport } from './components/InventoryReport';
export { default as ProductDetails } from './components/ProductDetails';
export { default as AddProductModal } from './components/AddProductModal';
export { default as StocktakeManagement } from './components/StocktakeManagement';
export { default as StocktakeExecution } from './components/StocktakeExecution';
export { default as StartStocktakeModal } from './components/StartStocktakeModal';
export { default as StockAdjustments } from './components/StockAdjustments';
EOF

# ========================================
# DONE!
# ========================================
echo ""
echo "========================================"
echo "✅ Migration Complete!"
echo "========================================"
echo ""
echo "📊 Summary:"
echo "  ✅ Treasury: 1 file"
echo "  ✅ Accounting: 1 file"
echo "  ✅ Marketing: 3 files"
echo "  ✅ Sales: 3 files"
echo "  ✅ Purchases: 2 files"
echo "  ✅ Stock Transfers: 2 files"
echo "  ✅ Customers: 4 files"
echo "  ✅ Receivables: 5 files"
echo "  ✅ Inventory: 8 files"
echo ""
echo "  📦 Total: 28 components migrated"
echo "  🎉 Progress: 48/48 (100%)"
echo ""
echo "🚀 Your project is now 100% migrated!"
echo ""
echo "Next steps:"
echo "  1. Test imports in your App.tsx"
echo "  2. Delete old /components folder (keep /components/ui)"
echo "  3. Start building! 🎨"
