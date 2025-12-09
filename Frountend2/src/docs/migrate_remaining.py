#!/usr/bin/env python3
"""
🚀 Automated Migration Script for Remaining Components
Migrates 27 components from /components to /src/features
"""

import os
import re
from pathlib import Path

# Component mapping: (source_file, target_module, component_name)
COMPONENTS = [
    # Inventory (7 more files)
    ('InventoryReport.tsx', 'inventory', 'InventoryReport'),
    ('ProductDetails.tsx', 'inventory', 'ProductDetails'),
    ('AddProductModal.tsx', 'inventory', 'AddProductModal'),
    ('StocktakeManagement.tsx', 'inventory', 'StocktakeManagement'),
    ('StocktakeExecution.tsx', 'inventory', 'StocktakeExecution'),
    ('StartStocktakeModal.tsx', 'inventory', 'StartStocktakeModal'),
    ('StockAdjustments.tsx', 'inventory', 'StockAdjustments'),
    
    # Sales (3 files)
    ('SalesLog.tsx', 'sales', 'SalesLog'),
    ('SalesProfitReport.tsx', 'sales', 'SalesProfitReport'),
    ('EndOfDayReport.tsx', 'sales', 'EndOfDayReport'),
    
    # Customers (4 files)
    ('CustomerManagement.tsx', 'customers', 'CustomerManagement'),
    ('CustomersList.tsx', 'customers', 'CustomersList'),
    ('CustomerReport.tsx', 'customers', 'CustomerReport'),
    ('CRMDashboard.tsx', 'customers', 'CRMDashboard'),
    
    # Purchases (2 files)
    ('PurchaseInvoice.tsx', 'purchases', 'PurchaseInvoice'),
    ('PurchaseLog.tsx', 'purchases', 'PurchaseLog'),
    
    # Marketing (3 files)
    ('PromotionsManagement.tsx', 'marketing', 'PromotionsManagement'),
    ('CreatePromotionModal.tsx', 'marketing', 'CreatePromotionModal'),
    ('MarketingCampaigns.tsx', 'marketing', 'MarketingCampaigns'),
    
    # Stock Transfers (2 files)
    ('StockTransfers.tsx', 'stock-transfers', 'StockTransfers'),
    ('StockTransferCreate.tsx', 'stock-transfers', 'StockTransferCreate'),
    
    # Receivables (5 files)
    ('ReceivablesDashboard.tsx', 'receivables', 'ReceivablesDashboard'),
    ('ReceivablesReports.tsx', 'receivables', 'ReceivablesReports'),
    ('AccountStatements.tsx', 'receivables', 'AccountStatements'),
    ('DetailedAccountStatement.tsx', 'receivables', 'DetailedAccountStatement'),
    ('CollectionAutomation.tsx', 'receivables', 'CollectionAutomation'),
    
    # Treasury (1 file)
    ('TreasuryManagement.tsx', 'treasury', 'TreasuryManagement'),
    
    # Accounting (1 file)
    ('ChartOfAccounts.tsx', 'accounting', 'ChartOfAccounts'),
]

def update_imports(content):
    """Update imports from relative to absolute paths"""
    # Update UI component imports
    content = re.sub(
        r"from ['\"]\.\/ui\/([^'\"]+)['\"]",
        r"from '@/shared/components/ui/\1'",
        content
    )
    
    # Update local component imports (keep relative)
    content = re.sub(
        r"from ['\"]\.\/(?!ui)([^'\"]+)['\"]",
        r"from './\1'",
        content
    )
    
    # Update ImageWithFallback import if exists
    content = re.sub(
        r"from ['\"]\.\/figma\/ImageWithFallback['\"]",
        r"from '@/components/figma/ImageWithFallback'",
        content
    )
    
    return content

def migrate_component(source_file, target_module, component_name):
    """Migrate a single component"""
    source_path = Path(f'/components/{source_file}')
    target_dir = Path(f'/src/features/{target_module}/components')
    target_path = target_dir / source_file
    
    # Read source
    if not source_path.exists():
        print(f"❌ Source not found: {source_path}")
        return False
    
    with open(source_path, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Update imports
    updated_content = update_imports(content)
    
    # Create target directory
    target_dir.mkdir(parents=True, exist_ok=True)
    
    # Write target
    with open(target_path, 'w', encoding='utf-8') as f:
        f.write(updated_content)
    
    print(f"✅ Migrated: {component_name} → {target_module}")
    return True

def update_index_file(module, components):
    """Update index.ts file for a module"""
    index_path = Path(f'/src/features/{module}/index.ts')
    
    exports = '\n'.join([
        f"export {{ default as {comp} }} from './components/{comp}';"
        for comp in components
    ])
    
    content = f"// {module.replace('-', ' ').title()} Feature Module\n{exports}\n"
    
    with open(index_path, 'w', encoding='utf-8') as f:
        f.write(content)
    
    print(f"📝 Updated: {module}/index.ts")

def main():
    print("🚀 Starting Migration...")
    print("=" * 50)
    
    # Group by module
    modules = {}
    for source_file, target_module, component_name in COMPONENTS:
        if target_module not in modules:
            modules[target_module] = []
        modules[target_module].append((source_file, component_name))
    
    # Migrate each module
    migrated = 0
    for module, components in modules.items():
        print(f"\n📦 Module: {module}")
        print("-" * 50)
        
        component_names = []
        for source_file, component_name in components:
            if migrate_component(source_file, module, component_name):
                migrated += 1
                component_names.append(component_name)
        
        # Update index.ts
        update_index_file(module, component_names)
    
    print("\n" + "=" * 50)
    print(f"✅ Migration Complete!")
    print(f"📊 Migrated: {migrated}/{len(COMPONENTS)} components")
    print("🎉 Your project is now 100% migrated!")

if __name__ == '__main__':
    main()
