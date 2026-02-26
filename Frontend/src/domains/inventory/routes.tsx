import { Route } from 'react-router-dom';
import { ProductList, ProductDetails } from '@/features/products';
import {
    StocktakeManagement,
    StocktakeExecution,
    StockAdjustments,
    StockTransfers,
    InventoryReport,
    ExpiryAlerts,
    LowStockAlerts,
    BarcodePrinting
} from '@/features/inventory';

/**
 * Inventory Domain Routes
 * - Products (المنتجات)
 * - Stock Management (إدارة المخزون)
 * - Alerts (التنبيهات)
 */

export const inventoryRoutes = (
    <>
        {/* المنتجات */}
        <Route path="/inventory" element={<ProductList />} />
        <Route path="/inventory/product-details" element={<ProductDetails onBack={() => { }} />} />

        {/* الجرد والمخزون */}
        <Route path="/stocktake" element={<StocktakeManagement onExecuteStocktake={() => { }} />} />
        <Route path="/stocktake-execution" element={<StocktakeExecution />} />
        <Route path="/stock-adjustments" element={<StockAdjustments />} />
        <Route path="/stock-transfers" element={<StockTransfers />} />

        {/* التنبيهات */}
        <Route path="/expiry-alerts" element={<ExpiryAlerts />} />
        <Route path="/low-stock-alerts" element={<LowStockAlerts />} />

        {/* طباعة الباركود */}
        <Route path="/barcode-printing" element={<BarcodePrinting />} />

        {/* تقارير */}
        <Route path="/inventory-report" element={<InventoryReport />} />
    </>
);

export default inventoryRoutes;


