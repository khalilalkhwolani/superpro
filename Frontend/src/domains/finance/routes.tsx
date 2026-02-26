import { Route } from 'react-router-dom';
import { TreasuryManagement } from '@/features/treasury';
import { ExpensesManagement } from '@/features/expenses';
import { ReceivablesDashboard, CollectionAutomation } from '@/features/receivables';

/**
 * Finance Domain Routes
 * - Treasury (الخزينة)
 * - Expenses (المصروفات)
 * - Receivables (المستحقات)
 */

export const financeRoutes = (
    <>
        {/* الخزينة */}
        <Route path="/cash-management" element={<TreasuryManagement />} />

        {/* المصروفات */}
        <Route path="/expenses" element={<ExpensesManagement />} />

        {/* المستحقات */}
        <Route path="/debt-dashboard" element={<ReceivablesDashboard />} />
        <Route path="/collection-automation" element={<CollectionAutomation />} />

        {/* سندات */}
        <Route path="/payment-vouchers" element={
            <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
                <h1 className="text-[#5B21B6]">📄 سندات القبض/الصرف</h1>
                <p className="text-gray-600 mt-2">قريباً...</p>
            </div>
        } />
    </>
);

export default financeRoutes;
