import { useState } from "react";
<<<<<<< HEAD
import ManagerDashboard from "./components/ManagerDashboard";
import CashierPOS from "./components/CashierPOS";
import NewSale from "./components/NewSale";
import InventoryManagement from "./components/InventoryManagement";
import ProductDetails from "./components/ProductDetails";
import Reports from "./components/Reports";
import Employees from "./components/Employees";
import Suppliers from "./components/Suppliers";
import PurchaseInvoice from "./components/PurchaseInvoice";
import PurchaseLog from "./components/PurchaseLog";
import Settings from "./components/Settings1";
import SalesLog from "./components/SalesLog";
import TreasuryManagement from "./components/TreasuryManagement";
import ExpensesManagement from "./components/ExpensesManagement";
import PromotionsManagement from "./components/PromotionsManagement";
import StocktakeManagement from "./components/StocktakeManagement";
import StocktakeExecution from "./components/StocktakeExecution";
import StockAdjustments from "./components/StockAdjustments";
import StockTransfers from "./components/StockTransfers";
import CustomerManagement from "./components/CustomerManagement";
import CRMDashboard from "./components/CRMDashboard";
import ReceivablesDashboard from "./components/ReceivablesDashboard";
import AccountStatements from "./components/AccountStatements";
import DetailedAccountStatement from "./components/DetailedAccountStatement";
import CollectionAutomation from "./components/CollectionAutomation";
import MarketingCampaigns from "./components/MarketingCampaigns";
import ReceivablesReports from "./components/ReceivablesReports";
import CustomersList from "./components/CustomersList";
import CustomerReport from "./components/CustomerReport";
import RolesPermissions from "./components/RolesPermissions";
import SalesProfitReport from "./components/SalesProfitReport";
import InventoryReport from "./components/InventoryReport";
import EndOfDayReport from "./components/EndOfDayReport";
import ChartOfAccounts from "./components/ChartOfAccounts";
import UsersRoles from "./components/UsersRoles";
import Taxes from "./components/Taxes";
import Branches from "./components/Branches";
import SystemSettings from "./components/SystemSettings";
import JournalVouchers from "./components/JournalVouchers";
import Login from "./components/Login";
import Sidebar from "./components/Sidebar";
=======
import { Routes, Route, Navigate } from "react-router-dom";
import { QueryClientProvider } from '@tanstack/react-query';
import { Login } from "./features/auth";
import { Sidebar, TopBar, SubHeader } from "@/shared/components/layout";
import ProtectedRoute from "@/shared/components/auth/ProtectedRoute";
import { AuthProvider, useAuth } from "@/shared/lib/auth/AuthContext";
import { SubHeaderProvider } from "@/shared/contexts/SubHeaderContext";
import { queryClient } from "@/shared/lib/query/queryClient";
>>>>>>> 7debfa2 (Backup before frontend restructuring - Safe point)

// Import Domain Routes
import { coreRoutes } from "@/domains/core/routes";
import { salesRoutes } from "@/domains/sales/routes";
import { inventoryRoutes } from "@/domains/inventory/routes";
import { purchasingRoutes } from "@/domains/purchasing/routes";
import { financeRoutes } from "@/domains/finance/routes";
import { accountingRoutes } from "@/domains/accounting/routes";
import { humanResourcesRoutes } from "@/domains/HR/routes";
import { customerRelationshipRoutes } from "@/domains/customerRelationship/routes";
import { reportingRoutes } from "@/domains/reporting/routes";
import { settingsRoutes } from "@/domains/settings/routes";
import { productsRoutes } from "@/domains/products/routes";

function AppContent() {
  const { isAuthenticated } = useAuth();
  const [isSidebarCollapsed, setIsSidebarCollapsed] = useState(false);

<<<<<<< HEAD
  const handleLogout = () => {
    setIsLoggedIn(false);
    setCurrentScreen("pos");
  };

  const renderScreen = () => {
    switch (currentScreen) {
      case "dashboard":
        return (
          <ManagerDashboard onNavigate={setCurrentScreen} />
        );
      case "pos":
        return <CashierPOS />;
      case "inventory":
        return (
          <InventoryManagement
            onEditProduct={() =>
              setCurrentScreen("product-details")
            }
          />
        );
      case "product-details":
        return (
          <ProductDetails
            onBack={() => setCurrentScreen("inventory")}
          />
        );
      case "sales":
        return <NewSale />;
      case "sales-log":
        return <SalesLog />;
      case "promotions":
        return <PromotionsManagement />;
      case "stocktake":
        return (
          <StocktakeManagement
            onExecuteStocktake={() =>
              setCurrentScreen("stocktake-execution")
            }
          />
        );
      case "stocktake-execution":
        return (
          <StocktakeExecution
            onBack={() => setCurrentScreen("stocktake")}
          />
        );
      case "stock-adjustments":
        return <StockAdjustments />;
      case "stock-transfers":
        return <StockTransfers />;
      case "customers-list":
        return <CustomersList />;
      case "marketing-campaigns":
        return <MarketingCampaigns />;
      case "customer-reports":
        return <CustomerReport />;
      case "debt-dashboard":
        return <ReceivablesDashboard />;
      case "account-statements":
        return <AccountStatements onViewStatement={() => setCurrentScreen("detailed-account-statement")} />;
      case "detailed-account-statement":
        return <DetailedAccountStatement onBack={() => setCurrentScreen("account-statements")} />;
      case "collection-automation":
        return <CollectionAutomation />;
      case "debt-reports":
        return <ReceivablesReports />;
      case "customers":
        return <CustomerManagement />;
      case "purchases":
        return <PurchaseInvoice />;
      case "purchase-log":
        return <PurchaseLog />;
      case "reports":
        return <Reports />;
      case "sales-profit-report":
        return <SalesProfitReport />;
      case "inventory-report":
        return <InventoryReport />;
      case "end-of-day-report":
        return <EndOfDayReport />;
      case "employees":
        return <Employees />;
      case "suppliers":
        return <Suppliers />;
      case "settings":
        return <Settings />;
      case "cash-management":
        return <TreasuryManagement />;
      case "expenses":
        return <ExpensesManagement />;
      case "roles-permissions":
        return <UsersRoles />;
      case "branches-warehouses":
        return <Branches />;
      case "journal-vouchers":
        return <JournalVouchers />;
      case "payment-vouchers":
        return <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl"><h1 className="text-[#5B21B6]">📄 سندات القبض/الصرف</h1><p className="text-gray-600 mt-2">قريباً...</p></div>;
      case "general-ledger":
        return <ChartOfAccounts />;
      case "taxes":
        return <Taxes />;
      case "system-settings":
        return <SystemSettings />;
      default:
        return (
          <ManagerDashboard onNavigate={setCurrentScreen} />
        );
    }
  };

  if (!isLoggedIn) {
    return <Login onLogin={handleLogin} />;
  }
=======
  // Toggle sidebar
  const toggleSidebar = () => setIsSidebarCollapsed(!isSidebarCollapsed);
>>>>>>> 7debfa2 (Backup before frontend restructuring - Safe point)

  return (
    <Routes>
      {/* Public routes */}
      <Route
        path="/login"
        element={
          isAuthenticated ? (
            <Navigate to="/dashboard" replace />
          ) : (
            <Login />
          )
        }
      />

      {/* Protected routes */}
      <Route
        path="/*"
        element={
          <ProtectedRoute isAuthenticated={isAuthenticated}>
            <div className="min-h-screen bg-[#f4f6f8]" dir="rtl">
              {/* Sidebar */}
              <Sidebar
                isCollapsed={isSidebarCollapsed}
                onCollapsedChange={setIsSidebarCollapsed}
              />

              {/* Main Content Area */}
              <div
                className={`transition-all duration-300 flex flex-col min-h-screen ${isSidebarCollapsed ? "lg:mr-20" : "lg:mr-64"
                  }`}
              >
                {/* TopBar - الشريط العلوي الثابت */}
                <TopBar
                  onSidebarToggle={toggleSidebar}
                  isSidebarCollapsed={isSidebarCollapsed}
                />

                {/* SubHeader - الشريط الفرعي (ديناميكي) */}
                <SubHeader />

                {/* Page Content - مع مسافة كافية */}
                <main className="flex-1 p-4 lg:p-6">
                  <Routes>
                    {/* Default redirect */}
                    <Route path="/" element={<Navigate to="/dashboard" replace />} />

                    {/* Domain Routes - organized by domain */}
                    {coreRoutes}
                    {salesRoutes}
                    {inventoryRoutes}
                    {purchasingRoutes}
                    {financeRoutes}
                    {accountingRoutes}
                    {humanResourcesRoutes}
                    {customerRelationshipRoutes}
                    {reportingRoutes}
                    {settingsRoutes}
                    {productsRoutes}
                  </Routes>
                </main>
              </div>
            </div>
          </ProtectedRoute>
        }
      />
    </Routes>
  );
}

export default function App() {
  return (
    <QueryClientProvider client={queryClient}>
      <AuthProvider>
        <SubHeaderProvider>
          <AppContent />
        </SubHeaderProvider>
      </AuthProvider>
    </QueryClientProvider>
  );
}