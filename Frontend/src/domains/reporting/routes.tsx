import { Route } from 'react-router-dom';
import { Reports, AccountStatements, DetailedAccountStatement, ReceivablesReports } from '@/features/reports';

/**
 * Reporting Domain Routes
 * - All Reports (التقارير)
 */

export const reportingRoutes = (
    <>
        <Route path="/reports" element={<Reports />} />
        <Route path="/account-statements" element={<AccountStatements />} />
        <Route path="/detailed-account-statement" element={<DetailedAccountStatement />} />
        <Route path="/debt-reports" element={<ReceivablesReports />} />
    </>
);

export default reportingRoutes;
