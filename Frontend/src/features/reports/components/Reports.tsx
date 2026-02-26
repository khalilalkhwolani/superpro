import { Card } from '@/shared/components/ui/card';
import { 
  TrendingUp, 
  Package, 
  Wallet, 
  FileText,
  ShoppingCart,
  Users,
  Receipt,
  Tag,
  DollarSign,
  BarChart3,
  Archive,
  PackageX,
  AlertCircle,
  Boxes,
  CreditCard,
  TrendingDown,
  FileSpreadsheet,
  Percent,
  UserCheck,
  ShoppingBag,
  RefreshCcw
} from 'lucide-react';

interface ReportCard {
  id: string;
  title: string;
  icon: React.ElementType;
  gradient: string;
  route: string;
}

interface ReportsProps {
  onNavigate?: (screen: string) => void;
}

export default function Reports({ onNavigate }: ReportsProps) {
  // تقارير المبيعات
  const salesReports: ReportCard[] = [
    {
      id: 'daily-sales',
      title: 'تقرير مبيعات يومية',
      icon: TrendingUp,
      gradient: 'from-emerald-400 to-emerald-500',
      route: 'sales-profit-report',
    },
    {
      id: 'product-sales',
      title: 'تقرير مبيعات الأصناف',
      icon: Package,
      gradient: 'from-blue-400 to-blue-500',
      route: 'sales-log',
    },
    {
      id: 'customer-sales',
      title: 'تقرير مبيعات العملاء',
      icon: Users,
      gradient: 'from-purple-400 to-purple-500',
      route: 'customers',
    },
    {
      id: 'discounts-report',
      title: 'تقري�� الخصومات',
      icon: Tag,
      gradient: 'from-pink-400 to-pink-500',
      route: 'promotions',
    },
    {
      id: 'profit-loss',
      title: 'تقرير الأرباح والخسائر',
      icon: DollarSign,
      gradient: 'from-teal-400 to-teal-500',
      route: 'sales-profit-report',
    },
  ];

  // تقارير المخزون
  const inventoryReports: ReportCard[] = [
    {
      id: 'product-movement',
      title: 'تقرير حركة صنف',
      icon: BarChart3,
      gradient: 'from-indigo-400 to-indigo-500',
      route: 'inventory-report',
    },
    {
      id: 'stocktake',
      title: 'تقرير جرد المخازن',
      icon: Archive,
      gradient: 'from-cyan-400 to-cyan-500',
      route: 'stocktake',
    },
    {
      id: 'slow-moving',
      title: 'تقرير المنتجات الراكدة',
      icon: PackageX,
      gradient: 'from-orange-400 to-orange-500',
      route: 'inventory',
    },
    {
      id: 'low-stock',
      title: 'تقرير المنتجات تحت حد الطلب',
      icon: AlertCircle,
      gradient: 'from-red-400 to-red-500',
      route: 'inventory',
    },
    {
      id: 'inventory-value',
      title: 'تقرير قيمة المخزون',
      icon: Boxes,
      gradient: 'from-violet-400 to-violet-500',
      route: 'inventory-report',
    },
  ];

  // التقارير المالية
  const financialReports: ReportCard[] = [
    {
      id: 'cash-flow',
      title: 'تقرير حركة الصندوق',
      icon: Wallet,
      gradient: 'from-amber-400 to-amber-500',
      route: 'cash-management',
    },
    {
      id: 'expenses',
      title: 'تقرير المصروفات',
      icon: CreditCard,
      gradient: 'from-rose-400 to-rose-500',
      route: 'expenses',
    },
    {
      id: 'receivables',
      title: 'تقرير الذمم (الديون)',
      icon: FileSpreadsheet,
      gradient: 'from-fuchsia-400 to-fuchsia-500',
      route: 'customers',
    },
    {
      id: 'vat',
      title: 'تقرير ضريبة القيمة المضافة',
      icon: Percent,
      gradient: 'from-lime-400 to-lime-500',
      route: 'end-of-day-report',
    },
  ];

  // تقارير الموظفين والمشتريات
  const otherReports: ReportCard[] = [
    {
      id: 'employee-performance',
      title: 'تقرير أداء الموظفين',
      icon: UserCheck,
      gradient: 'from-sky-400 to-sky-500',
      route: 'employees',
    },
    {
      id: 'purchases',
      title: 'تقرير المشتريات',
      icon: ShoppingBag,
      gradient: 'from-green-400 to-green-500',
      route: 'purchase-log',
    },
    {
      id: 'purchase-returns',
      title: 'تقرير مرتجعات المشتريات',
      icon: RefreshCcw,
      gradient: 'from-yellow-400 to-yellow-500',
      route: 'purchase-log',
    },
  ];

  const handleCardClick = (route: string) => {
    if (onNavigate) {
      onNavigate(route);
    }
  };

  const ReportCardComponent = ({ report }: { report: ReportCard }) => {
    const IconComponent = report.icon;
    return (
      <Card
        onClick={() => handleCardClick(report.route)}
        className={`bg-gradient-to-br ${report.gradient} border-0 shadow-lg hover:shadow-xl transition-all duration-300 cursor-pointer group`}
      >
        <div className="p-5">
          <div className="flex items-center gap-3">
            <div className="bg-white/20 p-3 rounded-lg group-hover:scale-110 transition-transform duration-300">
              <IconComponent className="w-5 h-5 text-white" />
            </div>
            <h4 className="text-white group-hover:translate-x-[-4px] transition-transform duration-300">
              {report.title}
            </h4>
          </div>
        </div>
      </Card>
    );
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen">
      {/* Header */}
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2">مركز التقارير والتحليلات</h1>
        <p className="text-gray-600">اختر التقرير الذي تريد عرضه من الفئات التالية</p>
      </div>

      {/* Main Grid - 4 Columns */}
      <div className="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-4 gap-6">
        
        {/* Column 1: تقارير المبيعات */}
        <div className="space-y-4">
          <div className="flex items-center gap-2 mb-4">
            <div className="w-1 h-6 bg-gradient-to-b from-emerald-400 to-emerald-600 rounded-full" />
            <h2 className="text-gray-800">تقارير المبيعات</h2>
          </div>
          <div className="space-y-3">
            {salesReports.map((report) => (
              <ReportCardComponent key={report.id} report={report} />
            ))}
          </div>
        </div>

        {/* Column 2: تقارير المخزون */}
        <div className="space-y-4">
          <div className="flex items-center gap-2 mb-4">
            <div className="w-1 h-6 bg-gradient-to-b from-indigo-400 to-indigo-600 rounded-full" />
            <h2 className="text-gray-800">تقارير المخزون</h2>
          </div>
          <div className="space-y-3">
            {inventoryReports.map((report) => (
              <ReportCardComponent key={report.id} report={report} />
            ))}
          </div>
        </div>

        {/* Column 3: التقارير المالية */}
        <div className="space-y-4">
          <div className="flex items-center gap-2 mb-4">
            <div className="w-1 h-6 bg-gradient-to-b from-amber-400 to-amber-600 rounded-full" />
            <h2 className="text-gray-800">التقارير المالية</h2>
          </div>
          <div className="space-y-3">
            {financialReports.map((report) => (
              <ReportCardComponent key={report.id} report={report} />
            ))}
          </div>
        </div>

        {/* Column 4: تقارير الموظفين والمشتريات */}
        <div className="space-y-4">
          <div className="flex items-center gap-2 mb-4">
            <div className="w-1 h-6 bg-gradient-to-b from-sky-400 to-sky-600 rounded-full" />
            <h2 className="text-gray-800">تقارير أخرى</h2>
          </div>
          <div className="space-y-3">
            {otherReports.map((report) => (
              <ReportCardComponent key={report.id} report={report} />
            ))}
          </div>
        </div>
      </div>

      {/* Quick Summary Stats */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">
        <Card className="border-none shadow-md bg-gradient-to-br from-purple-500 to-purple-600">
          <div className="p-6 text-white">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-sm opacity-90 mb-1">إجمالي التقارير المتاحة</p>
                <h3 className="text-white">17 تقرير</h3>
              </div>
              <FileText className="w-8 h-8 opacity-80" />
            </div>
          </div>
        </Card>

        <Card className="border-none shadow-md bg-gradient-to-br from-emerald-500 to-emerald-600">
          <div className="p-6 text-white">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-sm opacity-90 mb-1">التقارير الأكثر استخداماً</p>
                <h3 className="text-white">5 تقارير</h3>
              </div>
              <TrendingUp className="w-8 h-8 opacity-80" />
            </div>
          </div>
        </Card>

        <Card className="border-none shadow-md bg-gradient-to-br from-orange-500 to-orange-600">
          <div className="p-6 text-white">
            <div className="flex items-center justify-between">
              <div>
                <p className="text-sm opacity-90 mb-1">آخر تحديث</p>
                <h3 className="text-white">منذ دقائق</h3>
              </div>
              <Receipt className="w-8 h-8 opacity-80" />
            </div>
          </div>
        </Card>
      </div>

      {/* Help Section */}
      <Card className="border-none shadow-md bg-gradient-to-br from-blue-50 to-purple-50 mt-6">
        <div className="p-6">
          <div className="flex items-start gap-4">
            <div className="w-12 h-12 rounded-full bg-[#5B21B6]/10 flex items-center justify-center flex-shrink-0">
              <FileText className="w-6 h-6 text-[#5B21B6]" />
            </div>
            <div>
              <h3 className="text-gray-900 mb-2">💡 نصائح لاستخدام التقارير</h3>
              <p className="text-gray-600 leading-relaxed mb-3">
                للحصول على أفضل النتائج، يُنصح بمراجعة التقارير المالية بشكل يومي، 
                وتقارير المخزون أسبوعياً، وتقارير الأداء شهرياً.
              </p>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
                <div className="flex items-center gap-2 text-sm text-gray-700">
                  <div className="w-2 h-2 rounded-full bg-[#10B981]" />
                  <span>جميع التقارير تُحدّث لحظياً</span>
                </div>
                <div className="flex items-center gap-2 text-sm text-gray-700">
                  <div className="w-2 h-2 rounded-full bg-[#F59E0B]" />
                  <span>يمكن تصدير جميع التقارير PDF</span>
                </div>
                <div className="flex items-center gap-2 text-sm text-gray-700">
                  <div className="w-2 h-2 rounded-full bg-[#5B21B6]" />
                  <span>التقارير متوافقة مع الأنظمة المحاسبية</span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </Card>
    </div>
  );
}

