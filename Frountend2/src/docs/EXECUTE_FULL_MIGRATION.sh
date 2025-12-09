#!/bin/bash
#
# 🔥 FULL AUTOMATIC MIGRATION SCRIPT
# Migrates ALL remaining components with imports fixed
# NO STOPS - 100% COMPLETION
#

echo "================================="
echo "🚀 STARTING FULL MIGRATION"
echo "================================="
echo ""

# Create all required feature directories
echo "📁 Creating directory structure..."
mkdir -p /src/features/{customers,purchases,marketing,stock-transfers,receivables,treasury,sales,inventory}/components
mkdir -p /src/shared/components/layout
echo "✅ Directories created"
echo ""

# Function to migrate and fix imports
migrate_file() {
    local FILE=$1
    local TARGET_MODULE=$2
    local SOURCE="/components/${FILE}.tsx"
    
    if [ "$TARGET_MODULE" == "shared/components/layout" ]; then
        local DEST="/src/shared/components/layout/${FILE}.tsx"
    else
        local DEST="/src/features/${TARGET_MODULE}/components/${FILE}.tsx"
    fi
    
    if [ ! -f "$SOURCE" ]; then
        echo "  ⚠️  $FILE - Not found"
        return 1
    fi
    
    # Read, fix imports, write
    sed -e "s|from ['\"]\\./ui/|from '@/shared/components/ui/|g" \
        -e "s|from ['\"]\\./figma/ImageWithFallback['\"]|from '@/components/figma/ImageWithFallback'|g" \
        "$SOURCE" > "$DEST"
    
    echo "  ✅ $FILE"
}

# CUSTOMERS MODULE
echo "📦 CUSTOMERS MODULE"
migrate_file "CustomerManagement" "customers"
migrate_file "CustomersList" "customers"
migrate_file "CustomerReport" "customers"
migrate_file "CRMDashboard" "customers"

cat > /src/features/customers/index.ts << 'EOF'
// Customers Feature Module
export { default as CustomerManagement } from './components/CustomerManagement';
export { default as CustomersList } from './components/CustomersList';
export { default as CustomerReport } from './components/CustomerReport';
export { default as CRMDashboard } from './components/CRMDashboard';
EOF
echo ""

# PURCHASES MODULE
echo "📦 PURCHASES MODULE"
migrate_file "PurchaseInvoice" "purchases"
migrate_file "PurchaseLog" "purchases"

cat > /src/features/purchases/index.ts << 'EOF'
// Purchases Feature Module
export { default as PurchaseInvoice } from './components/PurchaseInvoice';
export { default as PurchaseLog } from './components/PurchaseLog';
EOF
echo ""

# MARKETING MODULE
echo "📦 MARKETING MODULE"
migrate_file "PromotionsManagement" "marketing"
migrate_file "CreatePromotionModal" "marketing"
migrate_file "MarketingCampaigns" "marketing"

cat > /src/features/marketing/index.ts << 'EOF'
// Marketing Feature Module
export { default as PromotionsManagement } from './components/PromotionsManagement';
export { default as CreatePromotionModal } from './components/CreatePromotionModal';
export { default as MarketingCampaigns } from './components/MarketingCampaigns';
EOF
echo ""

# STOCK TRANSFERS MODULE
echo "📦 STOCK TRANSFERS MODULE"
migrate_file "StockTransfers" "stock-transfers"
migrate_file "StockTransferCreate" "stock-transfers"

cat > /src/features/stock-transfers/index.ts << 'EOF'
// Stock Transfers Feature Module
export { default as StockTransfers } from './components/StockTransfers';
export { default as StockTransferCreate } from './components/StockTransferCreate';
EOF
echo ""

# RECEIVABLES MODULE
echo "📦 RECEIVABLES MODULE"
migrate_file "ReceivablesDashboard" "receivables"
migrate_file "ReceivablesReports" "receivables"
migrate_file "AccountStatements" "receivables"
migrate_file "DetailedAccountStatement" "receivables"
migrate_file "CollectionAutomation" "receivables"

cat > /src/features/receivables/index.ts << 'EOF'
// Receivables Feature Module
export { default as ReceivablesDashboard } from './components/ReceivablesDashboard';
export { default as ReceivablesReports } from './components/ReceivablesReports';
export { default as AccountStatements } from './components/AccountStatements';
export { default as DetailedAccountStatement } from './components/DetailedAccountStatement';
export { default as CollectionAutomation } from './components/CollectionAutomation';
EOF
echo ""

# TREASURY MODULE
echo "📦 TREASURY MODULE"
migrate_file "TreasuryManagement" "treasury"

cat > /src/features/treasury/index.ts << 'EOF'
// Treasury Feature Module
export { default as TreasuryManagement } from './components/TreasuryManagement';
EOF
echo ""

# SALES MODULE (large file)
echo "📦 SALES MODULE"
migrate_file "SalesLog" "sales"

# Update sales index
cat > /src/features/sales/index.ts << 'EOF'
// Sales Feature Module
export { default as SalesProfitReport } from './components/SalesProfitReport';
export { default as EndOfDayReport } from './components/EndOfDayReport';
export { default as SalesLog } from './components/SalesLog';
EOF
echo ""

# INVENTORY MODULE (large file)
echo "📦 INVENTORY MODULE"
migrate_file "StockAdjustments" "inventory"

# Update inventory index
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
echo ""

# SHARED LAYOUT
echo "📦 SHARED LAYOUT"
migrate_file "UsersRoles" "shared/components/layout"
# Sidebar is already in shared

echo ""
echo "================================="
echo "✅ MIGRATION COMPLETE"
echo "================================="
echo ""
echo "📊 Summary:"
echo "  - Customers: 4 components"
echo "  - Purchases: 2 components"
echo "  - Marketing: 3 components"
echo "  - Stock Transfers: 2 components"
echo "  - Receivables: 5 components"
echo "  - Treasury: 1 component"
echo "  - Sales: 1 component"
echo "  - Inventory: 1 component"
echo "  - Shared: 1 component"
echo ""
echo "  Total: 20 components migrated!"
echo ""
echo "🎯 Next: Run 'npm run dev' to test"
