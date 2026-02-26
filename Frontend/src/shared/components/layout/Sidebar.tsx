import { useState, useEffect } from 'react';
import { Link, useLocation } from 'react-router-dom';
import { useAuth } from '@/shared/lib/auth/AuthContext';
import {
  Home,
  Package,
  ShoppingCart,
  FileText,
  Users,
  CreditCard,
  Truck,
  ShoppingBag,
  Settings,
  LogOut,
  ChevronDown,
  ChevronLeft,
  Receipt,
  LayoutDashboard,
  PlusCircle,
  FileSpreadsheet,
  Wallet,
  BarChart3,
  Tag,
  ClipboardEdit,
  Shield,
  Building2,
  Menu,
  X,
  UserCheck,
  Target,
  DollarSign,
  TrendingUp,
  Cog,
  BookOpen,
  FileCheck,
  ArrowLeftRight,
  Percent,
  FolderTree,
  Scale,
  Banknote,
  Boxes,
  Bell,
  AlertTriangle,
  QrCode,
  Clock,
  Pause,
  RotateCcw,
  ClipboardList,
} from 'lucide-react';

interface SidebarProps {
  onLogout?: () => void;
  onCollapsedChange?: (collapsed: boolean) => void;
  /** Control collapsed state from parent */
  isCollapsed?: boolean;
}

interface MenuItem {
  id: string;
  label: string;
  icon: any;
  children?: {
    id: string;
    label: string;
    icon: any;
  }[];
}

export default function Sidebar({ onCollapsedChange, isCollapsed: controlledCollapsed }: Omit<SidebarProps, 'onLogout'>) {
  const { logout } = useAuth();
  const location = useLocation();
  const currentPath = location.pathname;
  const [expandedMenus, setExpandedMenus] = useState<string[]>([]);
  const [internalCollapsed, setInternalCollapsed] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);

  // Use controlled or internal state
  const isCollapsed = controlledCollapsed !== undefined ? controlledCollapsed : internalCollapsed;

  const toggleCollapse = () => {
    const newCollapsed = !isCollapsed;
    if (controlledCollapsed === undefined) {
      setInternalCollapsed(newCollapsed);
    }
    if (onCollapsedChange) {
      onCollapsedChange(newCollapsed);
    }
  };

  const toggleMobileMenu = () => {
    setIsMobileMenuOpen(!isMobileMenuOpen);
  };

  const closeMobileMenu = () => {
    setIsMobileMenuOpen(false);
  };

  // Auto-expand parent menu when child is active
  useEffect(() => {
    const financeRoutes = ['/journal-vouchers', '/payment-vouchers', '/cash-management', '/expenses'];
    const salesRoutes = ['/sales-log', '/promotions'];
    const inventoryRoutes = ['/inventory', '/stocktake', '/stocktake-execution', '/stock-adjustments', '/stock-transfers'];
    const purchasesRoutes = ['/purchases', '/purchase-log', '/suppliers'];
    const crmRoutes = ['/customers-list', '/marketing-campaigns', '/customer-reports'];
    const debtRoutes = ['/debt-dashboard', '/account-statements', '/collection-automation', '/debt-reports'];
    const reportsRoutes = ['/reports', '/sales-profit-report', '/inventory-report', '/end-of-day-report'];
    const settingsRoutes = ['/general-ledger', '/employees', '/roles-permissions', '/taxes', '/branches-warehouses', '/settings'];

    if (financeRoutes.some(route => currentPath.startsWith(route))) {
      if (!expandedMenus.includes('finance-menu')) {
        setExpandedMenus((prev) => [...prev, 'finance-menu']);
      }
    }
    if (salesRoutes.some(route => currentPath.startsWith(route))) {
      if (!expandedMenus.includes('sales-menu')) {
        setExpandedMenus((prev) => [...prev, 'sales-menu']);
      }
    }
    if (inventoryRoutes.some(route => currentPath.startsWith(route))) {
      if (!expandedMenus.includes('inventory-menu')) {
        setExpandedMenus((prev) => [...prev, 'inventory-menu']);
      }
    }
    if (purchasesRoutes.some(route => currentPath.startsWith(route))) {
      if (!expandedMenus.includes('purchases-menu')) {
        setExpandedMenus((prev) => [...prev, 'purchases-menu']);
      }
    }
    if (crmRoutes.some(route => currentPath.startsWith(route))) {
      if (!expandedMenus.includes('crm-menu')) {
        setExpandedMenus((prev) => [...prev, 'crm-menu']);
      }
    }
    if (debtRoutes.some(route => currentPath.startsWith(route))) {
      if (!expandedMenus.includes('debt-menu')) {
        setExpandedMenus((prev) => [...prev, 'debt-menu']);
      }
    }
    if (reportsRoutes.some(route => currentPath.startsWith(route))) {
      if (!expandedMenus.includes('reports-menu')) {
        setExpandedMenus((prev) => [...prev, 'reports-menu']);
      }
    }
    if (settingsRoutes.some(route => currentPath.startsWith(route))) {
      if (!expandedMenus.includes('settings-menu')) {
        setExpandedMenus((prev) => [...prev, 'settings-menu']);
      }
    }
  }, [currentPath]);

  const menuItems: MenuItem[] = [
    {
      id: 'dashboard',
      label: 'الرئيسية',
      icon: Home,
    },
    {
      id: 'pos',
      label: 'نقطة البيع',
      icon: CreditCard,
    },
    {
      id: 'sales-menu',
      label: 'المبيعات',
      icon: ShoppingCart,
      children: [
        { id: 'sales-log', label: 'سجل المبيعات', icon: FileSpreadsheet },
        { id: 'shift-management', label: 'إدارة الورديات', icon: Clock },
        { id: 'held-invoices', label: 'الفواتير المعلقة', icon: Pause },
        { id: 'sales-returns', label: 'مرتجعات المبيعات', icon: RotateCcw },
        { id: 'promotions', label: 'العروض والخصومات', icon: Tag },
      ],
    },
    {
      id: 'products-menu',
      label: 'المنتجات',
      icon: Package,
      children: [
        { id: 'products', label: 'قائمة المنتجات', icon: Package },
        { id: 'categories', label: 'فئات المنتجات', icon: FolderTree },
        { id: 'units', label: 'وحدات القياس', icon: Scale },
      ],
    },
    {
      id: 'inventory-menu',
      label: 'المخزون',
      icon: Boxes,
      children: [
        { id: 'inventory', label: 'إدارة المخزون', icon: Package },
        { id: 'stocktake', label: 'جرد المخزون', icon: FileText },
        { id: 'stock-adjustments', label: 'تسويات المخزون', icon: ClipboardEdit },
        { id: 'stock-transfers', label: 'التحويلات المخزنية', icon: Truck },
        { id: 'expiry-alerts', label: 'تنبيهات الصلاحية', icon: Bell },
        { id: 'low-stock-alerts', label: 'تنبيهات المخزون', icon: AlertTriangle },
        { id: 'barcode-printing', label: 'طباعة الباركود', icon: QrCode },
      ],
    },
    {
      id: 'purchases-menu',
      label: 'المشتريات',
      icon: ShoppingBag,
      children: [
        { id: 'purchasing', label: 'لوحة المشتريات', icon: LayoutDashboard },
        { id: 'purchasing/create', label: 'عملية شراء جديدة', icon: PlusCircle },
      ],
    },
    {
      id: 'crm-menu',
      label: ' إدارة العملاء ',
      icon: Users,
      children: [
        { id: 'customers-list', label: ' قائمة العملاء', icon: UserCheck },
        { id: 'marketing-campaigns', label: 'الحملات التسويقية', icon: Target },
        { id: 'customer-reports', label: ' تقارير العملاء', icon: BarChart3 },
      ],
    },
    {
      id: 'debt-menu',
      label: ' الذمم والتحصيل',
      icon: DollarSign,
      children: [
        { id: 'debt-dashboard', label: ' لوحة تحكم الذمم', icon: BarChart3 },
        { id: 'account-statements', label: ' كشوفات الحساب', icon: FileText },
        { id: 'collection-automation', label: ' أتمتة التحصيل', icon: Cog },
        { id: 'debt-reports', label: ' تقارير الذمم', icon: TrendingUp },
      ],
    },
    {
      id: 'finance-menu',
      label: ' المالية',
      icon: Wallet,
      children: [
        { id: 'journal-vouchers', label: 'القيود اليومية', icon: BookOpen },
        { id: 'payment-vouchers', label: 'سندات القبض/الصرف', icon: FileCheck },
        { id: 'cash-management', label: 'إدارة الخزينة', icon: Wallet },
        { id: 'expenses', label: 'المصروفات/الإيرادات', icon: ArrowLeftRight },
      ],
    },
    {
      id: 'reports-menu',
      label: 'التقارير',
      icon: BarChart3,
      children: [
        { id: 'reports', label: 'التقارير والتحليلات', icon: FileText },
        { id: 'sales-profit-report', label: 'تقارير المبيعات', icon: ShoppingCart },
        { id: 'inventory-report', label: 'تقارير المخزون', icon: Package },
        { id: 'end-of-day-report', label: 'ملخص نهاية اليوم', icon: FileText },
      ],
    },
    {
      id: 'settings-menu',
      label: ' الإعدادات',
      icon: Settings,
      children: [
        { id: 'categories', label: 'فئات المنتجات', icon: FolderTree },
        { id: 'units', label: 'وحدات القياس', icon: Scale },
        { id: 'payment-methods', label: 'طرق الدفع', icon: Banknote },
        { id: 'taxes', label: 'الضرائب', icon: Percent },
        { id: 'general-ledger', label: 'دليل الحسابات', icon: BookOpen },
        { id: 'employees', label: 'المستخدمون والموظفين', icon: Users },
        { id: 'roles-permissions', label: 'الصلاحيات والأدوار', icon: Shield },
        { id: 'branches-warehouses', label: 'إدارة الفروع والمخازن', icon: Building2 },
        { id: 'settings', label: 'إعدادات النظام', icon: Settings },
      ],
    },
  ];

  const toggleMenu = (menuId: string) => {
    setExpandedMenus((prev) =>
      prev.includes(menuId) ? prev.filter((id) => id !== menuId) : [...prev, menuId]
    );
  };

  const handleLogout = async () => {
    if (confirm('هل أنت متأكد من تسجيل الخروج؟')) {
      try {
        await logout();
      } catch (error) {
        console.error('Logout error:', error);
        // Force logout on frontend even if API fails
        localStorage.removeItem('access_token');
        sessionStorage.removeItem('access_token');
        window.location.href = '/login';
      }
    }
  };

  const isMenuActive = (item: MenuItem) => {
    if (item.children) {
      return item.children.some((child) => currentPath === `/${child.id}`);
    }
    return currentPath === `/${item.id}`;
  };

  const renderMenuItem = (item: MenuItem) => {
    const Icon = item.icon;
    const hasChildren = item.children && item.children.length > 0;
    const isExpanded = expandedMenus.includes(item.id);
    const isActive = isMenuActive(item);

    const handleMobileMenuClose = () => {
      // Close mobile menu after selection on mobile
      if (window.innerWidth < 1024) {
        closeMobileMenu();
      }
    };

    if (!hasChildren) {
      // Simple menu item without children
      return (
        <Link
          key={item.id}
          to={`/${item.id}`}
          onClick={handleMobileMenuClose}
          className={`w-full flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all ${currentPath === `/${item.id}`
            ? 'text-white bg-[#5B21B6]'
            : 'text-gray-700 hover:bg-gray-50'
            } ${isCollapsed ? 'justify-center' : ''}`}
          title={isCollapsed ? item.label : ''}
        >
          <Icon className="w-5 h-5 flex-shrink-0" />
          {!isCollapsed && <span className="flex-1 text-right">{item.label}</span>}
        </Link>
      );
    }

    // Parent menu item with children
    return (
      <div key={item.id} className="mb-1">
        <button
          onClick={() => !isCollapsed && toggleMenu(item.id)}
          className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all ${isActive
            ? 'text-[#5B21B6] bg-purple-50'
            : 'text-gray-700 hover:bg-gray-50'
            } ${isCollapsed ? 'justify-center' : ''}`}
          title={isCollapsed ? item.label : ''}
        >
          <Icon className="w-5 h-5 flex-shrink-0" />
          {!isCollapsed && (
            <>
              <span className="flex-1 text-right font-bold">{item.label}</span>
              {isExpanded ? (
                <ChevronDown className="w-4 h-4" />
              ) : (
                <ChevronLeft className="w-4 h-4" />
              )}
            </>
          )}
        </button>

        {/* Children submenu */}
        {isExpanded && !isCollapsed && (
          <div className="mr-4 mt-1 space-y-1">
            {item.children?.map((child) => {
              const ChildIcon = child.icon;
              // Check if current path matches child route OR if it's stocktake-execution and child is stocktake
              const isChildActive = currentPath === `/${child.id}` ||
                (currentPath === '/stocktake-execution' && child.id === 'stocktake');

              return (
                <Link
                  key={child.id}
                  to={`/${child.id}`}
                  onClick={handleMobileMenuClose}
                  className={`w-full flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all text-sm ${isChildActive
                    ? 'text-white bg-[#5B21B6]'
                    : 'text-gray-600 hover:bg-gray-50 hover:text-gray-700'
                    }`}
                >
                  <ChildIcon className="w-4 h-4" />
                  <span className="flex-1 text-right">{child.label}</span>
                </Link>
              );
            })}
          </div>
        )}
      </div>
    );
  };

  const sidebarContent = (
    <>
      {/* Header */}
      <div className={`border-b border-gray-200 flex items-center ${isCollapsed ? 'p-4 justify-center' : 'p-6'}`}>
        {isCollapsed ? (
          /* أيقونة Home عند الإغلاق */
          <Link
            to="/dashboard"
            className="p-2 hover:bg-purple-50 rounded-lg transition-colors"
            title="لوحة التحكم"
          >
            <Home className="w-6 h-6 text-[#5B21B6]" />
          </Link>
        ) : (
          /* العنوان عند الفتح */
          <h1 className="text-[#5B21B6] flex-1 font-bold text-center text-lg">
            super market
          </h1>
        )}
        {/* Mobile Close Button */}
        <button
          onClick={closeMobileMenu}
          className="p-2 hover:bg-gray-100 rounded-lg transition-colors text-gray-600 hover:text-[#5B21B6] lg:hidden"
          title="إغلاق القائمة"
        >
          <X className="w-5 h-5" />
        </button>
      </div>

      <nav className="p-4 flex-1 overflow-y-auto">
        {menuItems.map((item) => renderMenuItem(item))}
      </nav>

      {/* Logout Button at Bottom */}
      <div className="p-4 border-t border-gray-200">
        <button
          onClick={handleLogout}
          className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-all ${isCollapsed ? 'justify-center' : ''
            }`}
          title={isCollapsed ? 'تسجيل الخروج' : ''}
        >
          <LogOut className="w-5 h-5 flex-shrink-0" />
          {!isCollapsed && <span>تسجيل الخروج</span>}
        </button>
      </div>
    </>
  );

  return (
    <>
      {/* Mobile Hamburger Button */}
      <button
        onClick={toggleMobileMenu}
        className="fixed top-4 right-4 z-50 p-3 bg-[#5B21B6] text-white rounded-lg shadow-lg lg:hidden hover:bg-[#4C1D95] transition-colors"
        aria-label="فتح القائمة"
      >
        <Menu className="w-6 h-6" />
      </button>

      {/* Mobile Overlay */}
      {isMobileMenuOpen && (
        <div
          className="fixed inset-0 bg-black/50 z-40 lg:hidden"
          onClick={closeMobileMenu}
        />
      )}

      {/* Desktop Sidebar */}
      <aside
        className={`hidden lg:flex fixed right-0 top-0 h-screen bg-white shadow-lg border-l border-gray-200 z-50 flex-col transition-all duration-300 ${isCollapsed ? 'w-20' : 'w-64'
          }`}
      >
        {sidebarContent}
      </aside>

      {/* Mobile Sidebar */}
      <aside
        className={`lg:hidden fixed right-0 top-0 h-screen bg-white shadow-2xl border-l border-gray-200 z-50 flex flex-col w-64 transition-transform duration-300 ${isMobileMenuOpen ? 'translate-x-0' : 'translate-x-full'
          }`}
      >
        {sidebarContent}
      </aside>
    </>
  );
}
