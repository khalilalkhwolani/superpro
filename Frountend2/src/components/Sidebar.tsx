import { useState, useEffect } from 'react';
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
  PackageX,
  LogOut,
  ChevronDown,
  ChevronLeft,
  Receipt,
  FileSpreadsheet,
  Calculator,
  Wallet,
  BarChart3,
  Tag,
  RotateCcw,
  ClipboardEdit,
  Shield,
  Building2,
  Menu,
  X,
  UserCheck,
  Target,
  DollarSign,
  AlertCircle,
  TrendingUp,
  Cog,
  BookOpen,
  FileCheck,
  ArrowLeftRight,
  Percent,
} from 'lucide-react';

interface SidebarProps {
  currentScreen: string;
  onScreenChange: (
    screen:
      | 'dashboard'
      | 'pos'
      | 'inventory'
      | 'sales'
      | 'sales-log'
      | 'promotions'
      | 'stocktake'
      | 'stocktake-execution'
      | 'stock-adjustments'
      | 'stock-transfers'
      | 'customers-list'
      | 'marketing-campaigns'
      | 'customer-reports'
      | 'debt-dashboard'
      | 'account-statements'
      | 'collection-automation'
      | 'debt-reports'
      | 'customers'
      | 'purchases'
      | 'purchase-log'
      | 'reports'
      | 'sales-profit-report'
      | 'inventory-report'
      | 'end-of-day-report'
      | 'employees'
      | 'suppliers'
      | 'settings'
      | 'cash-management'
      | 'expenses'
      | 'roles-permissions'
      | 'branches-warehouses'
  ) => void;
  onLogout?: () => void;
  onCollapsedChange?: (collapsed: boolean) => void;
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

export default function Sidebar({ currentScreen, onScreenChange, onLogout, onCollapsedChange }: SidebarProps) {
  const [expandedMenus, setExpandedMenus] = useState<string[]>([]);
  const [isCollapsed, setIsCollapsed] = useState(false);
  const [isMobileMenuOpen, setIsMobileMenuOpen] = useState(false);

  const toggleCollapse = () => {
    const newCollapsed = !isCollapsed;
    setIsCollapsed(newCollapsed);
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
    if (currentScreen === 'journal-vouchers' || currentScreen === 'payment-vouchers' || currentScreen === 'cash-management' || currentScreen === 'expenses') {
      if (!expandedMenus.includes('finance-menu')) {
        setExpandedMenus((prev) => [...prev, 'finance-menu']);
      }
    }
    if (currentScreen === 'sales-log' || currentScreen === 'promotions') {
      if (!expandedMenus.includes('sales-menu')) {
        setExpandedMenus((prev) => [...prev, 'sales-menu']);
      }
    }
    if (currentScreen === 'inventory' || currentScreen === 'stocktake' || currentScreen === 'stocktake-execution' || currentScreen === 'stock-adjustments' || currentScreen === 'stock-transfers') {
      if (!expandedMenus.includes('inventory-menu')) {
        setExpandedMenus((prev) => [...prev, 'inventory-menu']);
      }
    }
    if (currentScreen === 'purchases' || currentScreen === 'purchase-log' || currentScreen === 'suppliers') {
      if (!expandedMenus.includes('purchases-menu')) {
        setExpandedMenus((prev) => [...prev, 'purchases-menu']);
      }
    }
    if (currentScreen === 'customers-list' || currentScreen === 'marketing-campaigns' || currentScreen === 'customer-reports') {
      if (!expandedMenus.includes('crm-menu')) {
        setExpandedMenus((prev) => [...prev, 'crm-menu']);
      }
    }
    if (currentScreen === 'debt-dashboard' || currentScreen === 'account-statements' || currentScreen === 'collection-automation' || currentScreen === 'debt-reports') {
      if (!expandedMenus.includes('debt-menu')) {
        setExpandedMenus((prev) => [...prev, 'debt-menu']);
      }
    }
    if (currentScreen === 'reports' || currentScreen === 'sales-profit-report' || currentScreen === 'inventory-report' || currentScreen === 'end-of-day-report') {
      if (!expandedMenus.includes('reports-menu')) {
        setExpandedMenus((prev) => [...prev, 'reports-menu']);
      }
    }
    if (currentScreen === 'general-ledger' || currentScreen === 'employees' || currentScreen === 'roles-permissions' || currentScreen === 'taxes' || currentScreen === 'branches-warehouses' || currentScreen === 'settings') {
      if (!expandedMenus.includes('settings-menu')) {
        setExpandedMenus((prev) => [...prev, 'settings-menu']);
      }
    }
  }, [currentScreen]);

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
        { id: 'promotions', label: 'العروض والخصومات', icon: Tag },
      ],
    },
    {
      id: 'inventory-menu',
      label: 'المخزون',
      icon: Package,
      children: [
        { id: 'inventory', label: 'إدارة المنتجات', icon: Package },
        { id: 'stocktake', label: 'جرد المخزون', icon: FileText },
        { id: 'stock-adjustments', label: 'تسويات المخزون', icon: ClipboardEdit },
        { id: 'stock-transfers', label: 'التحويلات المخزنية', icon: Truck },
      ],
    },
    {
      id: 'purchases-menu',
      label: 'المشتريات',
      icon: ShoppingBag,
      children: [
        { id: 'purchases', label: 'فاتورة مشتريات جديدة', icon: Receipt },
        { id: 'purchase-log', label: 'سجل المشتريات', icon: FileSpreadsheet },
        { id: 'suppliers', label: 'الموردون', icon: Truck },
      ],
    },
    {
      id: 'crm-menu',
      label: '🫂 إدارة العملاء (CRM)',
      icon: Users,
      children: [
        { id: 'customers-list', label: '👤 قائمة العملاء', icon: UserCheck },
        { id: 'marketing-campaigns', label: '🎯 الحملات التسويقية', icon: Target },
        { id: 'customer-reports', label: '📊 تقارير العملاء', icon: BarChart3 },
      ],
    },
    {
      id: 'debt-menu',
      label: '💰 الذمم والتحصيل',
      icon: DollarSign,
      children: [
        { id: 'debt-dashboard', label: '📊 لوحة تحكم الذمم', icon: BarChart3 },
        { id: 'account-statements', label: '🧾 كشوفات الحساب', icon: FileText },
        { id: 'collection-automation', label: '⚙️ أتمتة التحصيل', icon: Cog },
        { id: 'debt-reports', label: '📈 تقارير الذمم', icon: TrendingUp },
      ],
    },
    {
      id: 'finance-menu',
      label: '💰 المالية',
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
      label: '⚙️ الإعدادات',
      icon: Settings,
      children: [
        { id: 'general-ledger', label: 'دليل الحسابات', icon: BookOpen },
        { id: 'employees', label: 'المستخدمون والموظفين', icon: Users },
        { id: 'roles-permissions', label: 'الصلاحيات والأدوار', icon: Shield },
        { id: 'taxes', label: 'الضرائب', icon: Percent },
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

  const handleLogout = () => {
    if (confirm('هل أنت متأكد من تسجيل الخروج؟')) {
      onLogout?.();
    }
  };

  const isMenuActive = (item: MenuItem) => {
    if (item.children) {
      return item.children.some((child) => child.id === currentScreen);
    }
    return item.id === currentScreen;
  };

  const renderMenuItem = (item: MenuItem) => {
    const Icon = item.icon;
    const hasChildren = item.children && item.children.length > 0;
    const isExpanded = expandedMenus.includes(item.id);
    const isActive = isMenuActive(item);

    const handleItemClick = (itemId: string) => {
      onScreenChange(itemId as any);
      // Close mobile menu after selection on mobile
      if (window.innerWidth < 1024) {
        closeMobileMenu();
      }
    };

    if (!hasChildren) {
      // Simple menu item without children
      return (
        <button
          key={item.id}
          onClick={() => handleItemClick(item.id)}
          className={`w-full flex items-center gap-3 px-4 py-3 mb-1 rounded-lg transition-all ${
            currentScreen === item.id
              ? 'text-white bg-[#5B21B6]'
              : 'text-gray-700 hover:bg-gray-50'
          } ${isCollapsed ? 'justify-center' : ''}`}
          title={isCollapsed ? item.label : ''}
        >
          <Icon className="w-5 h-5 flex-shrink-0" />
          {!isCollapsed && <span className="flex-1 text-right">{item.label}</span>}
        </button>
      );
    }

    // Parent menu item with children
    return (
      <div key={item.id} className="mb-1">
        <button
          onClick={() => !isCollapsed && toggleMenu(item.id)}
          className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg transition-all ${
            isActive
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
              // Check if current screen is child.id OR if it's stocktake-execution and child is stocktake
              const isChildActive = currentScreen === child.id || 
                                   (currentScreen === 'stocktake-execution' && child.id === 'stocktake');

              return (
                <button
                  key={child.id}
                  onClick={() => handleItemClick(child.id)}
                  className={`w-full flex items-center gap-3 px-4 py-2.5 rounded-lg transition-all text-sm ${
                    isChildActive
                      ? 'text-white bg-[#5B21B6]'
                      : 'text-gray-600 hover:bg-gray-50 hover:text-gray-700'
                  }`}
                >
                  <ChildIcon className="w-4 h-4" />
                  <span className="flex-1 text-right">{child.label}</span>
                </button>
              );
            })}
          </div>
        )}
      </div>
    );
  };

  const sidebarContent = (
    <>
      {/* Header with Toggle Button */}
      <div className={`border-b border-gray-200 flex items-center ${isCollapsed ? 'p-4 justify-center' : 'p-6'}`}>
        {!isCollapsed && (
          <h1 className="text-[#5B21B6] flex-1 font-bold text-center text-[20px] font-[Calistoga]">نظام إدارة السوبرماركت</h1>
        )}
        <button
          onClick={isCollapsed ? toggleCollapse : toggleCollapse}
          className="p-2 hover:bg-gray-100 rounded-lg transition-colors text-gray-600 hover:text-[#5B21B6] hidden lg:block"
          title={isCollapsed ? 'فتح القائمة' : 'إغلاق القائمة'}
        >
          {isCollapsed ? <Menu className="w-5 h-5" /> : <X className="w-5 h-5" />}
        </button>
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
          className={`w-full flex items-center gap-3 px-4 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-all ${
            isCollapsed ? 'justify-center' : ''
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
        className={`hidden lg:flex fixed right-0 top-0 h-screen bg-white shadow-lg border-l border-gray-200 z-50 flex-col transition-all duration-300 ${
          isCollapsed ? 'w-20' : 'w-64'
        }`}
      >
        {sidebarContent}
      </aside>

      {/* Mobile Sidebar */}
      <aside 
        className={`lg:hidden fixed right-0 top-0 h-screen bg-white shadow-2xl border-l border-gray-200 z-50 flex flex-col w-64 transition-transform duration-300 ${
          isMobileMenuOpen ? 'translate-x-0' : 'translate-x-full'
        }`}
      >
        {sidebarContent}
      </aside>
    </>
  );
}
