#!/usr/bin/env python3
"""
FULL AUTOMATIC MIGRATION - NO STOPS
Migrates ALL remaining components from /components/ to /src/features/
"""
import os
import re
from pathlib import Path

# Complete component mapping
COMPONENT_MAPPING = {
    # Customers (4)
    'customers': [
        'CustomerManagement',
        'CustomersList',
        'CustomerReport',
        'CRMDashboard',
    ],
    # Purchases (2)
    'purchases': [
        'PurchaseInvoice',
        'PurchaseLog',
    ],
    # Marketing (3)
    'marketing': [
        'PromotionsManagement',
        'CreatePromotionModal',
        'MarketingCampaigns',
    ],
    # Stock Transfers (2)
    'stock-transfers': [
        'StockTransfers',
        'StockTransferCreate',
    ],
    # Receivables (5)
    'receivables': [
        'ReceivablesDashboard',
        'ReceivablesReports',
        'AccountStatements',
        'DetailedAccountStatement',
        'CollectionAutomation',
    ],
    # Treasury (1)
    'treasury': ['TreasuryManagement'],
    # Sales (1 remaining - large)
    'sales': ['SalesLog'],
    # Inventory (1 remaining - large)
    'inventory': ['StockAdjustments'],
    # Shared Layout (2)
    'shared/components/layout': ['UsersRoles', 'Sidebar'],
}

def fix_imports(content: str) -> str:
    """Fix all import paths to use absolute @/ aliases"""
    # UI components: './ui/X' → '@/shared/components/ui/X'
    content = re.sub(
        r"from ['\"]\.\/ui\/([^'\"]+)['\"]",
        r"from '@/shared/components/ui/\1'",
        content
    )
    
    # ImageWithFallback
    content = re.sub(
        r"from ['\"]\.\/figma\/ImageWithFallback['\"]",
        r"from '@/components/figma/ImageWithFallback'",
        content
    )
    
    return content

def migrate_component(component_name: str, target_module: str) -> bool:
    """Migrate a single component"""
    try:
        source_path = f'/components/{component_name}.tsx'
        
        # Determine target path
        if target_module.startswith('shared/'):
            target_dir = f'/src/{target_module}'
        else:
            target_dir = f'/src/features/{target_module}/components'
        
        target_path = f'{target_dir}/{component_name}.tsx'
        
        # Read source
        if not os.path.exists(source_path):
            print(f"  ⚠️  {component_name} not found at {source_path}")
            return False
        
        with open(source_path, 'r', encoding='utf-8') as f:
            content = f.read()
        
        # Fix imports
        updated_content = fix_imports(content)
        
        # Create target directory
        os.makedirs(target_dir, exist_ok=True)
        
        # Write to target
        with open(target_path, 'w', encoding='utf-8') as f:
            f.write(updated_content)
        
        print(f"  ✅ {component_name} → {target_module}")
        return True
        
    except Exception as e:
        print(f"  ❌ {component_name} - Error: {e}")
        return False

def update_feature_index(module: str, components: list):
    """Update or create index.ts for a feature module"""
    try:
        if module.startswith('shared/'):
            return  # Skip shared modules for now
        
        index_path = f'/src/features/{module}/index.ts'
        
        # Read existing content if exists
        existing_exports = set()
        if os.path.exists(index_path):
            with open(index_path, 'r') as f:
                existing_content = f.read()
                # Extract existing exports
                for line in existing_content.split('\n'):
                    if 'export' in line and 'from' in line:
                        existing_exports.add(line.strip())
        
        # Create new exports
        new_exports = []
        for comp in components:
            export_line = f"export {{ default as {comp} }} from './components/{comp}';"
            new_exports.append(export_line)
        
        # Combine and write
        all_exports = sorted(set(list(existing_exports) + new_exports))
        content = f"// {module.replace('-', ' ').title()} Feature Module\n"
        content += '\n'.join(all_exports) + '\n'
        
        with open(index_path, 'w') as f:
            f.write(content)
        
        print(f"  📝 Updated {module}/index.ts")
        
    except Exception as e:
        print(f"  ⚠️  Error updating index for {module}: {e}")

def main():
    print("="*60)
    print("🚀 FULL AUTOMATIC MIGRATION STARTED")
    print("="*60)
    print()
    
    total_components = sum(len(comps) for comps in COMPONENT_MAPPING.values())
    migrated = 0
    failed = 0
    
    for module, components in COMPONENT_MAPPING.items():
        print(f"\n📦 {module.upper()}")
        print("-" * 40)
        
        module_success = 0
        for comp in components:
            if migrate_component(comp, module):
                migrated += 1
                module_success += 1
            else:
                failed += 1
        
        # Update index.ts for feature modules
        if module_success > 0 and not module.startswith('shared/'):
            update_feature_index(module, components)
    
    print()
    print("="*60)
    print("📊 MIGRATION SUMMARY")
    print("="*60)
    print(f"Total Components: {total_components}")
    print(f"✅ Successfully Migrated: {migrated}")
    print(f"❌ Failed: {failed}")
    print(f"📈 Success Rate: {(migrated/total_components)*100:.1f}%")
    print()
    
    if migrated == total_components:
        print("🎉 ALL COMPONENTS MIGRATED SUCCESSFULLY!")
    elif migrated > 0:
        print("⚠️  PARTIAL MIGRATION COMPLETE")
    else:
        print("❌ MIGRATION FAILED")
    
    print("="*60)

if __name__ == '__main__':
    main()
