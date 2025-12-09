#!/bin/bash

# 🚀 Auto-Migration Script - Migrate All Remaining Components
# Migrates 21 remaining components with imports updated

echo "🚀 Starting automatic migration of 21 remaining components..."
echo "=================================================="

# Define source and target directories
COMPONENTS_DIR="/components"
FEATURES_DIR="/src/features"

# Function to migrate a component
migrate_component() {
    local source_file=$1
    local target_module=$2
    local component_name=$3
    
    local source_path="${COMPONENTS_DIR}/${source_file}"
    local target_dir="${FEATURES_DIR}/${target_module}/components"
    local target_path="${target_dir}/${source_file}"
    
    # Create target directory if not exists
    mkdir -p "${target_dir}"
    
    # Read source file and update imports
    if [ -f "${source_path}" ]; then
        # Update UI component imports: './ui/' -> '@/shared/components/ui/'
        # Update ImageWithFallback: './figma/ImageWithFallback' -> '@/components/figma/ImageWithFallback'
        sed -e "s|from ['\"]\\./ui/|from '@/shared/components/ui/|g" \
            -e "s|from ['\"]\\./figma/ImageWithFallback['\"]|from '@/components/figma/ImageWithFallback'|g" \
            "${source_path}" > "${target_path}"
        
        echo "✅ Migrated: ${component_name} -> ${target_module}"
    else
        echo "❌ Not found: ${source_path}"
    fi
}

# Sales Module (3 files)
echo ""
echo "📦 Sales Module..."
migrate_component "SalesLog.tsx" "sales" "SalesLog"
migrate_component "SalesProfitReport.tsx" "sales" "SalesProfitReport"
migrate_component "EndOfDayReport.tsx" "sales" "EndOfDayReport"

# Customers Module (4 files)
echo ""
echo "📦 Customers Module..."
migrate_component "CustomerManagement.tsx" "customers" "CustomerManagement"
migrate_component "CustomersList.tsx" "customers" "CustomersList"
migrate_component "CustomerReport.tsx" "customers" "CustomerReport"
migrate_component "CRMDashboard.tsx" "customers" "CRMDashboard"

# Purchases Module (2 files)
echo ""
echo "📦 Purchases Module..."
migrate_component "PurchaseInvoice.tsx" "purchases" "PurchaseInvoice"
migrate_component "PurchaseLog.tsx" "purchases" "PurchaseLog"

# Marketing Module (3 files)
echo ""
echo "📦 Marketing Module..."
migrate_component "PromotionsManagement.tsx" "marketing" "PromotionsManagement"
migrate_component "CreatePromotionModal.tsx" "marketing" "CreatePromotionModal"
migrate_component "MarketingCampaigns.tsx" "marketing" "MarketingCampaigns"

# Stock Transfers Module (2 files)
echo ""
echo "📦 Stock Transfers Module..."
migrate_component "StockTransfers.tsx" "stock-transfers" "StockTransfers"
migrate_component "StockTransferCreate.tsx" "stock-transfers" "StockTransferCreate"

# Receivables Module (5 files)
echo ""
echo "📦 Receivables Module..."
migrate_component "ReceivablesDashboard.tsx" "receivables" "ReceivablesDashboard"
migrate_component "ReceivablesReports.tsx" "receivables" "ReceivablesReports"
migrate_component "AccountStatements.tsx" "receivables" "AccountStatements"
migrate_component "DetailedAccountStatement.tsx" "receivables" "DetailedAccountStatement"
migrate_component "CollectionAutomation.tsx" "receivables" "CollectionAutomation"

# Treasury Module (1 file)
echo ""
echo "📦 Treasury Module..."
migrate_component "TreasuryManagement.tsx" "treasury" "TreasuryManagement"

# Accounting Module (1 file)
echo ""
echo "📦 Accounting Module..."
migrate_component "ChartOfAccounts.tsx" "accounting" "ChartOfAccounts"

# Inventory - StockAdjustments (1 large file)
echo ""
echo "📦 Inventory - Final Component..."
migrate_component "StockAdjustments.tsx" "inventory" "StockAdjustments"

echo ""
echo "=================================================="
echo "✅ Migration Complete!"
echo "📊 Total: 21 components migrated"
echo ""
echo "🎯 Next Steps:"
echo "1. Update index.ts files for each module"
echo "2. Verify imports in migrated files"
echo "3. Test the application"
echo ""
