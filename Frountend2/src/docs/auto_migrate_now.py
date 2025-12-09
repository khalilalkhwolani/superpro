#!/usr/bin/env python3
import os
import re

def migrate():
    # Mapping: component_name -> feature_module
    migrations = {
        'CustomerManagement': 'customers',
        'CustomersList': 'customers',
        'CustomerReport': 'customers',
        'CRMDashboard': 'customers',
        'PurchaseInvoice': 'purchases',
        'PurchaseLog': 'purchases',
        'PromotionsManagement': 'marketing',
        'CreatePromotionModal': 'marketing',
        'MarketingCampaigns': 'marketing',
        'StockTransfers': 'stock-transfers',
        'StockTransferCreate': 'stock-transfers',
        'ReceivablesDashboard': 'receivables',
        'ReceivablesReports': 'receivables',
        'AccountStatements': 'receivables',
        'DetailedAccountStatement': 'receivables',
        'CollectionAutomation': 'receivables',
        'TreasuryManagement': 'treasury',
        'SalesLog': 'sales',
        'StockAdjustments': 'inventory',
        'UsersRoles': 'settings',  # Or shared
    }
    
    for comp, module in migrations.items():
        src = f'/components/{comp}.tsx'
        dest_dir = f'/src/features/{module}/components'
        dest = f'{dest_dir}/{comp}.tsx'
        
        os.makedirs(dest_dir, exist_ok=True)
        
        try:
            with open(src, 'r') as f:
                content = f.read()
            
            # Fix imports
            content = re.sub(r"from ['\"]\.\/ui\/", "from '@/shared/components/ui/", content)
            content = re.sub(r"from ['\"]\.\/figma\/ImageWithFallback['\"]", "from '@/components/figma/ImageWithFallback'", content)
            
            with open(dest, 'w') as f:
                f.write(content)
            
            print(f"✅ {comp} → {module}")
        except Exception as e:
            print(f"❌ {comp}: {e}")
    
    # Update index files
    index_map = {
        'customers': ['CustomerManagement', 'CustomersList', 'CustomerReport', 'CRMDashboard'],
        'purchases': ['PurchaseInvoice', 'PurchaseLog'],
        'marketing': ['PromotionsManagement', 'CreatePromotionModal', 'MarketingCampaigns'],
        'stock-transfers': ['StockTransfers', 'StockTransferCreate'],
        'receivables': ['ReceivablesDashboard', 'ReceivablesReports', 'AccountStatements', 'DetailedAccountStatement', 'CollectionAutomation'],
        'treasury': ['TreasuryManagement'],
        'sales': ['SalesProfitReport', 'EndOfDayReport', 'SalesLog'],
        'inventory': ['InventoryManagement', 'InventoryReport', 'ProductDetails', 'AddProductModal', 'StocktakeManagement', 'StocktakeExecution', 'StartStocktakeModal', 'StockAdjustments'],
        'settings': ['Settings1', 'SystemSettings', 'Taxes', 'RolesPermissions', 'UsersRoles'],
    }
    
    for module, comps in index_map.items():
        index_file = f'/src/features/{module}/index.ts'
        content = f"// {module.replace('-', ' ').title()} Feature Module\n"
        for comp in comps:
            content += f"export {{ default as {comp} }} from './components/{comp}';\n"
        
        with open(index_file, 'w') as f:
            f.write(content)
        print(f"📝 {module}/index.ts")

if __name__ == '__main__':
    migrate()
    print("\n🎉 MIGRATION COMPLETE!")
