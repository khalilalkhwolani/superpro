import { Link, useLocation } from 'react-router-dom';
import {
    Bell,
    Settings,
    LogOut,
    ChevronLeft,
    Home,
    User,
    Menu
} from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/shared/components/ui/dropdown-menu';
import { useAuth } from '@/shared/lib/auth/AuthContext';

/**
 * TopBar - الشريط العلوي الثابت (Header)
 * ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
 * ✅ Sticky في كل الصفحات
 * ✅ Breadcrumb واضح
 * ✅ إشعارات، إعدادات، المستخدم
 * ✅ زر toggle الـ Sidebar
 */

// تسميات المسارات
const routeLabels: Record<string, string> = {
    dashboard: 'لوحة التحكم',
    pos: 'نقاط البيع',
    sales: 'المبيعات',
    'sales-log': 'سجل المبيعات',
    inventory: 'المنتجات',
    products: 'المنتجات',
    customers: 'العملاء',
    'customers-list': 'قائمة العملاء',
    suppliers: 'الموردين',
    purchases: 'المشتريات',
    'purchase-log': 'سجل المشتريات',
    employees: 'الموظفين',
    settings: 'الإعدادات',
    reports: 'التقارير',
    expenses: 'المصروفات',
    'cash-management': 'إدارة الخزينة',
    'branches-warehouses': 'الفروع والمخازن',
    'roles-permissions': 'الصلاحيات والأدوار',
    'general-ledger': 'دليل الحسابات',
    'journal-vouchers': 'القيود اليومية',
    promotions: 'العروض',
    'marketing-campaigns': 'الحملات التسويقية',
    'stock-transfers': 'التحويلات المخزنية',
    'stock-adjustments': 'تسويات المخزون',
    stocktake: 'الجرد',
    'debt-dashboard': 'لوحة الذمم',
    'account-statements': 'كشوفات الحساب',
    taxes: 'الضرائب',
    'system-settings': 'إعدادات النظام',
};

interface TopBarProps {
    /** Toggle sidebar visibility */
    onSidebarToggle?: () => void;
    /** Is sidebar collapsed */
    isSidebarCollapsed?: boolean;
}

export function TopBar({ onSidebarToggle, isSidebarCollapsed }: TopBarProps) {
    const location = useLocation();
    const { user, logout } = useAuth();

    // استخراج Breadcrumb من المسار
    const pathParts = location.pathname.split('/').filter(Boolean);

    const breadcrumbs = pathParts.map((part, index) => ({
        label: routeLabels[part] || part,
        path: '/' + pathParts.slice(0, index + 1).join('/'),
        isLast: index === pathParts.length - 1,
    }));

    return (
        <header className="bg-white border-b border-gray-200 sticky top-0 z-40 shadow-sm">
            <div className="flex items-center justify-between px-6 lg:px-2 h-16">

                {/* ═══════════ Left Section: Sidebar Toggle + Breadcrumb ═══════════ */}
                <div className="flex items-center gap-4">
                    {/* Sidebar Toggle Button - بدل الشعار */}
                    <button
                        onClick={onSidebarToggle}
                        className="p-2 hover:bg-purple-50 rounded-lg transition-colors group"
                        title={isSidebarCollapsed ? 'فتح القائمة' : 'إغلاق القائمة'}
                    >
                        <Menu className="w-5 h-5 text-gray-500 group-hover:text-[#5B21B6] transition-colors" />
                    </button>

                    {/* Divider */}
                    <div className="hidden sm:block w-px h-6 bg-gray-200" />

                    {/* Breadcrumb */}
                    <nav className="flex items-center gap-1 text-sm">
                        <Link
                            to="/dashboard"
                            className="p-1.5 hover:bg-purple-50 rounded-lg transition-colors text-gray-500 hover:text-[#5B21B6]"
                        >
                            <Home className="w-4 h-4" />
                        </Link>

                        {breadcrumbs.map((crumb) => (
                            <div key={crumb.path} className="flex items-center gap-1">
                                <ChevronLeft className="w-4 h-4 text-gray-300" />
                                {crumb.isLast ? (
                                    <span className="px-2 py-1 text-[#5B21B6] font-semibold bg-purple-50 rounded-md">
                                        {crumb.label}
                                    </span>
                                ) : (
                                    <Link
                                        to={crumb.path}
                                        className="px-2 py-1 text-gray-500 hover:text-[#5B21B6] hover:bg-purple-50 rounded-md transition-colors"
                                    >
                                        {crumb.label}
                                    </Link>
                                )}
                            </div>
                        ))}
                    </nav>
                </div>

                {/* ═══════════ Right Section: Actions ═══════════ */}
                <div className="flex items-center gap-2">

                    {/* Notifications */}
                    <DropdownMenu>
                        <DropdownMenuTrigger asChild>
                            <Button
                                variant="ghost"
                                size="icon"
                                className="h-9 w-9 text-gray-500 hover:text-[#5B21B6] hover:bg-purple-50 relative"
                            >
                                <Bell className="w-5 h-5" />
                                <span className="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full animate-pulse" />
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" className="w-80">
                            <div className="p-3 border-b">
                                <h4 className="font-semibold text-gray-900">الإشعارات</h4>
                            </div>
                            <div className="py-2">
                                <DropdownMenuItem className="py-3">
                                    <div className="flex gap-3">
                                        <div className="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                            <span className="text-green-600 text-sm">✓</span>
                                        </div>
                                        <div>
                                            <p className="text-sm font-medium">طلب جديد #1234</p>
                                            <p className="text-xs text-gray-500">منذ 5 دقائق</p>
                                        </div>
                                    </div>
                                </DropdownMenuItem>
                                <DropdownMenuItem className="py-3">
                                    <div className="flex gap-3">
                                        <div className="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                                            <span className="text-orange-600 text-sm">!</span>
                                        </div>
                                        <div>
                                            <p className="text-sm font-medium">مخزون منخفض - حليب</p>
                                            <p className="text-xs text-gray-500">منذ ساعة</p>
                                        </div>
                                    </div>
                                </DropdownMenuItem>
                            </div>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem className="justify-center text-[#5B21B6]">
                                عرض جميع الإشعارات
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>

                    {/* Settings */}
                    <Link to="/settings">
                        <Button
                            variant="ghost"
                            size="icon"
                            className="h-9 w-9 text-gray-500 hover:text-[#5B21B6] hover:bg-purple-50"
                        >
                            <Settings className="w-5 h-5" />
                        </Button>
                    </Link>

                    {/* User Menu */}
                    <DropdownMenu>
                        <DropdownMenuTrigger asChild>
                            <Button
                                variant="ghost"
                                className="h-10 px-2 lg:px-3 hover:bg-purple-50 gap-2 rounded-xl"
                            >
                                <div className="w-8 h-8 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white text-sm font-bold shadow-sm">
                                    {user?.name?.charAt(0)?.toUpperCase() || 'A'}
                                </div>
                                <div className="hidden lg:block text-right">
                                    <p className="text-sm font-medium text-gray-900">
                                        {user?.name || 'المستخدم'}
                                    </p>
                                    <p className="text-xs text-gray-500">
                                        {user?.email || 'admin@example.com'}
                                    </p>
                                </div>
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end" className="w-56">
                            <div className="p-3 border-b">
                                <div className="flex items-center gap-3">
                                    <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white font-bold">
                                        {user?.name?.charAt(0)?.toUpperCase() || 'A'}
                                    </div>
                                    <div>
                                        <p className="font-medium text-gray-900">{user?.name || 'المستخدم'}</p>
                                        <p className="text-xs text-gray-500">{user?.email || 'admin@example.com'}</p>
                                    </div>
                                </div>
                            </div>
                            <DropdownMenuItem className="py-2.5">
                                <User className="w-4 h-4 ml-2" />
                                الملف الشخصي
                            </DropdownMenuItem>
                            <DropdownMenuItem className="py-2.5">
                                <Settings className="w-4 h-4 ml-2" />
                                الإعدادات
                            </DropdownMenuItem>
                            <DropdownMenuSeparator />
                            <DropdownMenuItem
                                className="py-2.5 text-red-600 focus:text-red-600 focus:bg-red-50"
                                onClick={() => {
                                    if (confirm('هل تريد تسجيل الخروج؟')) {
                                        logout();
                                    }
                                }}
                            >
                                <LogOut className="w-4 h-4 ml-2" />
                                تسجيل الخروج
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </div>
            </div>
        </header>
    );
}

export default TopBar;
