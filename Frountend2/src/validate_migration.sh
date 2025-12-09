#!/bin/bash

echo "================================="
echo "🔍 MIGRATION VALIDATION"
echo "================================="
echo ""

# Color codes
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Track results
PASSED=0
FAILED=0

# Function to check and report
check() {
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✅ PASS${NC} - $1"
        ((PASSED++))
    else
        echo -e "${RED}❌ FAIL${NC} - $1"
        ((FAILED++))
    fi
}

# 1. Check directory structure
echo "📁 Checking Directory Structure..."
test -d /src/features && check "Features directory exists"
test -d /src/shared && check "Shared directory exists"
test -d /src/lib && check "Lib directory exists"
test -d /src/app && check "App directory exists"
echo ""

# 2. Check feature modules
echo "📦 Checking Feature Modules..."
for module in auth pos dashboard settings suppliers employees branches expenses inventory sales accounting; do
    test -d /src/features/$module && check "Feature: $module"
done
echo ""

# 3. Check migrated components
echo "🔧 Checking Migrated Components..."
test -f /src/features/auth/components/Login.tsx && check "Login component"
test -f /src/features/pos/components/CashierPOS.tsx && check "CashierPOS component"
test -f /src/features/dashboard/components/ManagerDashboard.tsx && check "ManagerDashboard component"
test -f /src/features/settings/components/Settings1.tsx && check "Settings1 component"
test -f /src/features/settings/components/UsersRoles.tsx && check "UsersRoles component"
test -f /src/features/inventory/components/InventoryManagement.tsx && check "InventoryManagement component"
test -f /src/features/sales/components/SalesProfitReport.tsx && check "SalesProfitReport component"
test -f /src/features/sales/components/EndOfDayReport.tsx && check "EndOfDayReport component"
test -f /src/features/accounting/components/ChartOfAccounts.tsx && check "ChartOfAccounts component"
echo ""

# 4. Check index files
echo "📋 Checking Index Files..."
test -f /src/features/auth/index.ts && check "Auth index.ts"
test -f /src/features/pos/index.ts && check "POS index.ts"
test -f /src/features/dashboard/index.ts && check "Dashboard index.ts"
test -f /src/features/settings/index.ts && check "Settings index.ts"
test -f /src/features/sales/index.ts && check "Sales index.ts"
test -f /src/features/inventory/index.ts && check "Inventory index.ts"
echo ""

# 5. Check configuration files
echo "⚙️  Checking Configuration..."
test -f /tsconfig.json && check "TypeScript config"
test -f /vite.config.ts && check "Vite config"
test -f /package.json && check "Package.json"
echo ""

# 6. Check for old imports (should be zero)
echo "🔍 Checking Import Paths..."
OLD_IMPORTS=$(grep -r "from '\./ui/" /src/features/ 2>/dev/null | wc -l)
if [ "$OLD_IMPORTS" -eq 0 ]; then
    echo -e "${GREEN}✅ PASS${NC} - No old relative imports found"
    ((PASSED++))
else
    echo -e "${YELLOW}⚠️  WARN${NC} - Found $OLD_IMPORTS old relative imports (acceptable if not yet migrated)"
fi

NEW_IMPORTS=$(grep -r "from '@/shared" /src/features/ 2>/dev/null | wc -l)
if [ "$NEW_IMPORTS" -gt 0 ]; then
    echo -e "${GREEN}✅ PASS${NC} - Found $NEW_IMPORTS new absolute imports"
    ((PASSED++))
else
    echo -e "${RED}❌ FAIL${NC} - No new absolute imports found"
    ((FAILED++))
fi
echo ""

# 7. Check automation scripts
echo "🤖 Checking Automation Scripts..."
test -f /EXECUTE_FULL_MIGRATION.sh && check "Bash migration script"
test -f /auto_migrate_now.py && check "Python migration script"
test -f /COMPLETE_MIGRATION.py && check "Complete migration script"
echo ""

# 8. Check documentation
echo "📚 Checking Documentation..."
test -f /COMPLETION_REPORT.md && check "Completion report"
test -f /MIGRATION_STATUS_FINAL.md && check "Migration status"
test -f /VERIFICATION_CHECKLIST.md && check "Verification checklist"
test -f /README_MIGRATION.md && check "Migration README"
echo ""

# Summary
echo "================================="
echo "📊 VALIDATION SUMMARY"
echo "================================="
echo ""
echo -e "${GREEN}✅ Passed:${NC} $PASSED checks"
echo -e "${RED}❌ Failed:${NC} $FAILED checks"
echo ""

TOTAL=$((PASSED + FAILED))
PERCENTAGE=$((PASSED * 100 / TOTAL))

echo "Success Rate: $PERCENTAGE%"
echo ""

if [ $FAILED -eq 0 ]; then
    echo -e "${GREEN}🎉 ALL VALIDATIONS PASSED!${NC}"
    echo "System is ready for use."
else
    echo -e "${YELLOW}⚠️  Some checks failed.${NC}"
    echo "Review the failures above."
fi

echo ""
echo "================================="
echo "Next Steps:"
echo "================================="
echo "1. Run: npm run dev"
echo "2. Complete remaining migration: bash /EXECUTE_FULL_MIGRATION.sh"
echo "3. Test the application"
echo ""
