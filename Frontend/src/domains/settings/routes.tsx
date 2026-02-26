import { Route } from 'react-router-dom';
import { Settings, Taxes, SystemSettings } from '@/features/users';
import { PaymentMethods } from '@/features/settings';

/**
 * Settings Domain Routes
 * - System Settings (إعدادات النظام)
 * - Taxes (الضرائب)
 * - PaymentMethods (طرق الدفع)
 */

export const settingsRoutes = (
    <>
        <Route path="/settings" element={<Settings />} />
        <Route path="/taxes" element={<Taxes />} />
        <Route path="/system-settings" element={<SystemSettings />} />
        <Route path="/payment-methods" element={<PaymentMethods />} />
    </>
);

export default settingsRoutes;



