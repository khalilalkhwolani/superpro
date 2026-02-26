import { Route } from 'react-router-dom';
import { Employees } from '@/features/employees';
import { UsersRoles } from '@/features/users';

/**
 * HumanResources Domain Routes
 * - Employees (الموظفين)
 * - Roles (الأدوار)
 */

export const humanResourcesRoutes = (
    <>
        <Route path="/employees" element={<Employees />} />
        <Route path="/roles-permissions" element={<UsersRoles />} />
    </>
);

export default humanResourcesRoutes;
