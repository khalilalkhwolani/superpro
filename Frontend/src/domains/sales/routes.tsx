import { Route } from 'react-router-dom';
import { CashierPOS, NewSale, SalesLog, SalesProfitReport, EndOfDayReport, SalesReturns } from '@/features/sales';
import { ShiftManagement, HeldInvoices } from '@/features/pos';
import { PromotionsManagement, MarketingCampaigns } from '@/features/marketing';

/**
 * Sales Domain Routes
 * - POS (نقاط البيع)
 * - Sales Invoices (فواتير المبيعات)
 * - Promotions (العروض)
 */

export const salesRoutes = (
    <>
        {/* نقاط البيع */}
        <Route path="/pos" element={<CashierPOS />} />
        <Route path="/sales" element={<NewSale />} />
        <Route path="/sales-log" element={<SalesLog />} />

        {/* إدارة الورديات والفواتير */}
        <Route path="/shift-management" element={<ShiftManagement />} />
        <Route path="/held-invoices" element={<HeldInvoices />} />
        <Route path="/sales-returns" element={<SalesReturns />} />

        {/* العروض والتسويق */}
        <Route path="/promotions" element={<PromotionsManagement />} />
        <Route path="/marketing-campaigns" element={<MarketingCampaigns />} />

        {/* التقارير */}
        <Route path="/sales-profit-report" element={<SalesProfitReport />} />
        <Route path="/end-of-day-report" element={<EndOfDayReport />} />
    </>
);

export default salesRoutes;

