import { useState } from "react";
import { AppProviders } from "./src/app/providers";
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
import Login from "./components/Login";
import Sidebar from "./components/Sidebar";

export default function App() {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [currentScreen, setCurrentScreen] = useState<string>("pos");
  const [isSidebarCollapsed, setIsSidebarCollapsed] =
    useState(false);

  const handleLogin = () => {
    setIsLoggedIn(true);
  };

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
        return <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl"><h1 className="text-[#5B21B6]">📒 القيود اليومية</h1><p className="text-gray-600 mt-2">قريباً...</p></div>;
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

  // Wrap everything with AppProviders
  return (
    <AppProviders>
      {!isLoggedIn ? (
        <Login onLogin={handleLogin} />
      ) : (
        <div className="min-h-screen bg-[#f4f6f8]" dir="rtl">
          <Sidebar
            currentScreen={currentScreen}
            onScreenChange={setCurrentScreen}
            onLogout={handleLogout}
            onCollapsedChange={setIsSidebarCollapsed}
          />
          <main
            className={`transition-all duration-300 ${
              isSidebarCollapsed ? "lg:mr-20" : "lg:mr-64"
            }`}
          >
            {renderScreen()}
          </main>
        </div>
      )}
    </AppProviders>
  );
}