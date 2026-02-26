import { Route } from 'react-router-dom';
import { PurchasingDashboard, CreatePurchase } from '@/features/purchasing';

/**
 * Purchasing Domain Routes
 * - Dashboard (Orders, Invoices, Suppliers)
 * - Create Purchase (Unified Form)
 */

export const purchasingRoutes = (
    <>
        <Route path="/purchasing" element={<PurchasingDashboard />} />
        <Route path="/purchasing/create" element={<CreatePurchase />} />

        {/* Legacy Redirects or Direct Access if needed */}
        {/* <Route path="/purchases" element={<Navigate to="/purchasing" replace />} /> */}
    </>
);

export default purchasingRoutes;
