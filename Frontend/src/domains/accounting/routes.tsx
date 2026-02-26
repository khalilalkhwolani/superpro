import { Route } from 'react-router-dom';
import { ChartOfAccounts, JournalVouchers } from '@/features/accounting';

/**
 * Accounting Domain Routes
 * - Chart of Accounts (دليل الحسابات)
 * - Journal Entries (القيود اليومية)
 */

export const accountingRoutes = (
    <>
        <Route path="/general-ledger" element={<ChartOfAccounts />} />
        <Route path="/journal-vouchers" element={<JournalVouchers />} />
    </>
);

export default accountingRoutes;
