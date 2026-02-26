import { Route } from 'react-router-dom';
import { ManagerDashboard } from '@/features/dashboard';
import { Branches } from '@/features/branches';
// Login is imported and used directly in App.tsx

/**
 * Core Domain Routes
 * - Dashboard
 * - Branches
 * - Authentication
 */

// Public routes (no auth required)
export const corePublicRoutes = (
    <>
        {/* Login is handled separately in App.tsx */}
    </>
);

// Protected routes (auth required)
export const coreRoutes = (
    <>
        <Route path="/dashboard" element={<ManagerDashboard />} />
        <Route path="/branches-warehouses" element={<Branches />} />
    </>
);

export default coreRoutes;
