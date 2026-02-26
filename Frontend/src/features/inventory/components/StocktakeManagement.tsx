import { useState } from 'react';
import { Search, Eye, Printer, Edit, Plus, FileText, TrendingDown, TrendingUp, ClipboardList } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import StartStocktakeModal from './StartStocktakeModal';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/shared/components/ui/table';

interface Stocktake {
  id: string;
  reference: string;
  startDate: string;
  endDate: string | null;
  status: 'مكتمل' | 'قيد التنفيذ' | 'ملغي';
  employee: string;
  variance: {
    type: 'عجز' | 'فائض' | 'متوازن' | null;
    amount: number | null;
  };
}

interface StocktakeManagementProps {
  onExecuteStocktake: () => void;
}

export default function StocktakeManagement({ onExecuteStocktake }: StocktakeManagementProps) {
  const [searchQuery, setSearchQuery] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');
  const [isStartModalOpen, setIsStartModalOpen] = useState(false);

  // Sample data
  const [stocktakes] = useState<Stocktake[]>([
    {
      id: '1',
      reference: 'ST-2025-010',
      startDate: '01/10/2025',
      endDate: '02/10/2025',
      status: 'مكتمل',
      employee: 'محمد عبدالله',
      variance: { type: 'عجز', amount: -150 },
    },
    {
      id: '2',
      reference: 'ST-2025-011',
      startDate: '01/11/2025',
      endDate: null,
      status: 'قيد التنفيذ',
      employee: 'فريق المخزون',
      variance: { type: null, amount: null },
    },
    {
      id: '3',
      reference: 'ST-2025-009',
      startDate: '01/09/2025',
      endDate: '01/09/2025',
      status: 'مكتمل',
      employee: 'أحمد المصري',
      variance: { type: 'فائض', amount: 50 },
    },
    {
      id: '4',
      reference: 'ST-2025-008',
      startDate: '15/08/2025',
      endDate: '16/08/2025',
      status: 'مكتمل',
      employee: 'سارة الأحمد',
      variance: { type: 'متوازن', amount: 0 },
    },
    {
      id: '5',
      reference: 'ST-2025-007',
      startDate: '01/07/2025',
      endDate: '02/07/2025',
      status: 'مكتمل',
      employee: 'خالد السعيد',
      variance: { type: 'عجز', amount: -75 },
    },
    {
      id: '6',
      reference: 'ST-2025-006',
      startDate: '20/06/2025',
      endDate: null,
      status: 'ملغي',
      employee: 'فريق المخزون',
      variance: { type: null, amount: null },
    },
  ]);

  // Filter stocktakes
  const filteredStocktakes = stocktakes.filter((stocktake) => {
    const matchesSearch = stocktake.reference.toLowerCase().includes(searchQuery.toLowerCase()) ||
                         stocktake.employee.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesStatus = statusFilter === 'all' || stocktake.status === statusFilter;
    return matchesSearch && matchesStatus;
  });

  // Get status badge color
  const getStatusBadgeColor = (status: string) => {
    switch (status) {
      case 'مكتمل':
        return 'bg-[#10B981] text-white hover:bg-[#10B981]';
      case 'قيد التنفيذ':
        return 'bg-[#3B82F6] text-white hover:bg-[#3B82F6]';
      case 'ملغي':
        return 'bg-gray-400 text-white hover:bg-gray-400';
      default:
        return 'bg-gray-500 text-white hover:bg-gray-500';
    }
  };

  // Format variance display
  const formatVariance = (variance: { type: 'عجز' | 'فائض' | 'متوازن' | null; amount: number | null }) => {
    if (variance.type === null || variance.amount === null) {
      return <span className="text-gray-400">-</span>;
    }

    if (variance.type === 'متوازن') {
      return <span className="text-gray-600">متوازن (0 ر.س)</span>;
    }

    const amountStr = Math.abs(variance.amount).toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });

    if (variance.type === 'عجز') {
      return (
        <span className="text-red-600 flex items-center gap-1">
          <TrendingDown className="w-4 h-4" />
          عجز: -{amountStr} ر.س
        </span>
      );
    } else {
      return (
        <span className="text-[#10B981] flex items-center gap-1">
          <TrendingUp className="w-4 h-4" />
          فائض: +{amountStr} ر.س
        </span>
      );
    }
  };

  // Statistics
  const completedStocktakes = stocktakes.filter(s => s.status === 'مكتمل').length;
  const ongoingStocktakes = stocktakes.filter(s => s.status === 'قيد التنفيذ').length;
  const totalVariance = stocktakes
    .filter(s => s.variance.amount !== null)
    .reduce((sum, s) => sum + (s.variance.amount || 0), 0);
  const totalStocktakes = stocktakes.length;

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h1 className="text-[#5B21B6] mb-2 text-right">إدارة جرد المخزون</h1>
          <p className="text-gray-600 text-right">إدارة ومراجعة عمليات الجرد والمطابقة مع المخزون الفعلي</p>
        </div>
        <Button 
          onClick={() => setIsStartModalOpen(true)}
          className="bg-[#10B981] hover:bg-[#059669] text-white"
        >
          <Plus className="w-4 h-4 ml-2" />
          بدء جرد جديد
        </Button>
      </div>

      {/* Wide Horizontal KPI Cards - Vertical Stack on Mobile */}
      <div className="flex flex-col md:flex-row items-stretch gap-4 mb-6">
        {/* Card 1: Total Stocktakes - Purple Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#5B21B6] via-[#7C3AED] to-[#8B5CF6]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <ClipboardList className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي عمليات الجرد</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalStocktakes}
              </p>
              <p className="text-white/80 text-xs">جميع الفترات</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 2: Completed - Green Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#10B981] via-[#059669] to-[#047857]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <FileText className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">مكتملة</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {completedStocktakes}
              </p>
              <p className="text-white/80 text-xs">منتهية</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 3: In Progress - Blue Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#3B82F6] via-[#2563EB] to-[#1D4ED8]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <Edit className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">قيد التنفيذ</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {ongoingStocktakes}
              </p>
              <p className="text-white/80 text-xs">جارية</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 4: Net Variance - Orange Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#F59E0B] via-[#F97316] to-[#EA580C]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              {totalVariance > 0 ? (
                <TrendingUp className="w-6 h-6 text-white" />
              ) : totalVariance < 0 ? (
                <TrendingDown className="w-6 h-6 text-white" />
              ) : (
                <FileText className="w-6 h-6 text-white" />
              )}
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">صافي الفروقات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalVariance > 0 ? '+' : ''}{totalVariance.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعودي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>
      </div>

      {/* Search and Filters */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        {/* Search */}
        <div className="relative">
          <Search className="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
          <Input
            type="text"
            placeholder="ابحث بمرجع الجرد أو اسم الموظف..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="pr-12 bg-white h-12 rounded-xl border-gray-200"
          />
        </div>

        {/* Status Filter */}
        <Select value={statusFilter} onValueChange={setStatusFilter}>
          <SelectTrigger className="bg-white h-12 rounded-xl border-gray-200">
            <SelectValue placeholder="فلترة حسب الحالة" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="all">جميع الحالات</SelectItem>
            <SelectItem value="مكتمل">مكتمل</SelectItem>
            <SelectItem value="قيد التنفيذ">قيد التنفيذ</SelectItem>
            <SelectItem value="ملغي">ملغي</SelectItem>
          </SelectContent>
        </Select>
      </div>

      {/* Wide Data Table - Horizontal Scroll on Mobile */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <TableHead className="text-right text-gray-700">مرجع الجرد</TableHead>
                <TableHead className="text-right text-gray-700">تاريخ البدء</TableHead>
                <TableHead className="text-right text-gray-700">تاريخ الانتهاء</TableHead>
                <TableHead className="text-right text-gray-700">الحالة</TableHead>
                <TableHead className="text-right text-gray-700">الموظف المسؤول</TableHead>
                <TableHead className="text-right text-gray-700">الفروقات</TableHead>
                <TableHead className="text-right text-gray-700">إجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {filteredStocktakes.length > 0 ? (
                filteredStocktakes.map((stocktake) => (
                  <TableRow 
                    key={stocktake.id} 
                    className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell>
                      <span className="text-[#5B21B6] font-semibold">
                        {stocktake.reference}
                      </span>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {stocktake.startDate}
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {stocktake.endDate || <span className="text-gray-400">-</span>}
                    </TableCell>
                    <TableCell>
                      <Badge className={getStatusBadgeColor(stocktake.status)}>
                        {stocktake.status}
                      </Badge>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {stocktake.employee}
                    </TableCell>
                    <TableCell>
                      {formatVariance(stocktake.variance)}
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-1">
                        <button
                          className="p-2 hover:bg-blue-50 rounded-lg transition-colors group"
                          title="عرض التفاصيل"
                        >
                          <Eye className="w-4 h-4 text-gray-500 group-hover:text-blue-600" />
                        </button>
                        {stocktake.status === 'مكتمل' && (
                          <button
                            className="p-2 hover:bg-purple-50 rounded-lg transition-colors group"
                            title="طباعة التقرير"
                          >
                            <Printer className="w-4 h-4 text-gray-500 group-hover:text-purple-600" />
                          </button>
                        )}
                        {stocktake.status === 'قيد التنفيذ' && (
                          <button
                            onClick={onExecuteStocktake}
                            className="p-2 hover:bg-green-50 rounded-lg transition-colors group"
                            title="متابعة الجرد"
                          >
                            <Edit className="w-4 h-4 text-gray-500 group-hover:text-green-600" />
                          </button>
                        )}
                      </div>
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <TableRow>
                  <TableCell colSpan={7} className="text-center py-12">
                    <div className="flex flex-col items-center justify-center text-gray-400">
                      <Search className="w-12 h-12 mb-3 opacity-50" />
                      <p className="text-gray-500">لا توجد عمليات جرد مطابقة للبحث</p>
                      <p className="text-sm text-gray-400 mt-1">جرب تغيير معايير البحث أو الفلتر</p>
                    </div>
                  </TableCell>
                </TableRow>
              )}
            </TableBody>
          </Table>
        </div>
      </div>



      {/* Pagination Info */}
      {filteredStocktakes.length > 0 && (
        <div className="mt-6 flex items-center justify-between">
          <div className="text-gray-600 text-sm">
            عرض <span className="font-semibold text-[#5B21B6]">{filteredStocktakes.length}</span> من أصل{' '}
            <span className="font-semibold text-[#5B21B6]">{stocktakes.length}</span> عملية جرد
          </div>
          <div className="flex items-center gap-2">
            <Button variant="outline" size="sm" disabled className="border-gray-300">
              السابق
            </Button>
            <Button variant="outline" size="sm" className="border-gray-300 bg-[#5B21B6] text-white">
              1
            </Button>
            <Button variant="outline" size="sm" disabled className="border-gray-300">
              التالي
            </Button>
          </div>
        </div>
      )}

      {/* Start Stocktake Modal */}
      <StartStocktakeModal 
        isOpen={isStartModalOpen}
        onClose={() => setIsStartModalOpen(false)}
      />
    </div>
  );
}

