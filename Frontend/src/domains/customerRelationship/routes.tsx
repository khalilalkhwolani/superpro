import { Route } from 'react-router-dom';
import { CustomerManagement, CustomersList } from '@/features/customers';
import { CustomerReport } from '@/features/reports';

/**
 * CustomerRelationship Domain Routes
 * - Customers (العملاء)
 * - Customer Segments (شرائح العملاء)
 */

export const customerRelationshipRoutes = (
    <>
        <Route path="/customers" element={<CustomerManagement />} />
        <Route path="/customers-list" element={<CustomersList />} />
        <Route path="/customer-reports" element={<CustomerReport />} />
    </>
);

export default customerRelationshipRoutes;
