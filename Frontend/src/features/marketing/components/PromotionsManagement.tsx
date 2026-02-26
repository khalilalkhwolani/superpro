import { useState } from 'react';
import { Search, Edit, Trash2, EyeOff, Plus, Calendar, Tag, Percent } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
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
import CreatePromotionModal from './CreatePromotionModal';

interface Promotion {
  id: string;
  name: string;
  type: string;
  startDate: string;
  endDate: string;
  status: 'نشط' | 'مجدول' | 'منتهي';
  discount: string;
}

export default function PromotionsManagement() {
  const [searchQuery, setSearchQuery] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');
  const [isCreateModalOpen, setIsCreateModalOpen] = useState(false);

  // Sample data
  const [promotions] = useState<Promotion[]>([
    {
      id: '1',
      name: 'خصم نهاية الأسبوع',
      type: 'خصم نسبة على الفاتورة',
      startDate: '01/11/2025',
      endDate: '03/11/2025',
      status: 'نشط',
      discount: '15%',
    },
    {
      id: '2',
      name: 'عرض اليوم الوطني',
      type: 'اشترِ 1 واحصل على 1 مجاناً',
      startDate: '23/09/2025',
      endDate: '23/09/2025',
      status: 'منتهي',
      discount: 'BOGO',
    },
    {
      id: '3',
      name: 'عرض رمضان',
      type: 'خصم مبلغ ثابت على منتج',
      startDate: '15/03/2026',
      endDate: '14/04/2026',
      status: 'مجدول',
      discount: '50 ر.س',
    },
    {
      id: '4',
      name: 'خصم منتصف الموسم',
      type: 'خصم نسبة على فئة منتجات',
      startDate: '10/01/2026',
      endDate: '20/01/2026',
      status: 'مجدول',
      discount: '20%',
    },
    {
      id: '5',
      name: 'عرض العودة للمدارس',
      type: 'خصم على المشتريات فوق مبلغ معين',
      startDate: '01/08/2025',
      endDate: '31/08/2025',
      status: 'منتهي',
      discount: '10%',
    },
    {
      id: '6',
      name: 'خصم الجمعة البيضاء',
      type: 'خصم نسبة على الفاتورة',
      startDate: '29/11/2025',
      endDate: '29/11/2025',
      status: 'نشط',
      discount: '25%',
    },
  ]);

  // Filter promotions
  const filteredPromotions = promotions.filter((promo) => {
    const matchesSearch = promo.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                         promo.type.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesStatus = statusFilter === 'all' || promo.status === statusFilter;
    return matchesSearch && matchesStatus;
  });

  // Get status badge color
  const getStatusBadgeColor = (status: string) => {
    switch (status) {
      case 'نشط':
        return 'bg-[#10B981] text-white hover:bg-[#10B981]';
      case 'مجدول':
        return 'bg-[#3B82F6] text-white hover:bg-[#3B82F6]';
      case 'منتهي':
        return 'bg-gray-400 text-white hover:bg-gray-400';
      default:
        return 'bg-gray-500 text-white hover:bg-gray-500';
    }
  };

  // Statistics
  const activePromotions = promotions.filter(p => p.status === 'نشط').length;
  const scheduledPromotions = promotions.filter(p => p.status === 'مجدول').length;
  const expiredPromotions = promotions.filter(p => p.status === 'منتهي').length;
  const totalPromotions = promotions.length;

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h1 className="text-[#5B21B6] mb-2 text-right">إدارة العروض والخصومات</h1>
          <p className="text-gray-600 text-right">إنشاء وإدارة العروض الترويجية والخصومات الخاصة</p>
        </div>
        <Button 
          onClick={() => setIsCreateModalOpen(true)}
          className="bg-[#10B981] hover:bg-[#059669] text-white"
        >
          <Plus className="w-4 h-4 ml-2" />
          إنشاء عرض جديد
        </Button>
      </div>

      {/* Wide Horizontal KPI Cards - Vertical Stack on Mobile */}
      <div className="flex flex-col md:flex-row items-stretch gap-4 mb-6">
        {/* Card 1: Total Promotions - Purple Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#5B21B6] via-[#7C3AED] to-[#8B5CF6]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <Tag className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي العروض</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalPromotions}
              </p>
              <p className="text-white/80 text-xs">جميع العروض</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 2: Active Promotions - Green Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#10B981] via-[#059669] to-[#047857]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <Percent className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">العروض النشطة</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {activePromotions}
              </p>
              <p className="text-white/80 text-xs">قيد التنفيذ</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 3: Scheduled Promotions - Blue Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#3B82F6] via-[#2563EB] to-[#1D4ED8]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <Calendar className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">العروض المجدولة</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {scheduledPromotions}
              </p>
              <p className="text-white/80 text-xs">قادمة</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 4: Expired Promotions - Gray Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#6B7280] via-[#9CA3AF] to-[#D1D5DB]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <EyeOff className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">العروض المنتهية</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {expiredPromotions}
              </p>
              <p className="text-white/80 text-xs">انتهت</p>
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
            placeholder="ابحث باسم العرض أو نوعه..."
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
            <SelectItem value="نشط">نشط</SelectItem>
            <SelectItem value="مجدول">مجدول</SelectItem>
            <SelectItem value="منتهي">منتهي</SelectItem>
          </SelectContent>
        </Select>
      </div>

      {/* Promotions Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <TableHead className="text-right text-gray-700">اسم العرض</TableHead>
                <TableHead className="text-right text-gray-700">نوع العرض</TableHead>
                <TableHead className="text-right text-gray-700">قيمة الخصم</TableHead>
                <TableHead className="text-right text-gray-700">تاريخ البدء</TableHead>
                <TableHead className="text-right text-gray-700">تاريخ الانتهاء</TableHead>
                <TableHead className="text-right text-gray-700">الحالة</TableHead>
                <TableHead className="text-right text-gray-700">إجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {filteredPromotions.length > 0 ? (
                filteredPromotions.map((promotion) => (
                  <TableRow 
                    key={promotion.id} 
                    className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell>
                      <span className="text-[#5B21B6] font-semibold">
                        {promotion.name}
                      </span>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {promotion.type}
                    </TableCell>
                    <TableCell>
                      <span className="text-[#10B981] font-semibold">
                        {promotion.discount}
                      </span>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {promotion.startDate}
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {promotion.endDate}
                    </TableCell>
                    <TableCell>
                      <Badge className={getStatusBadgeColor(promotion.status)}>
                        {promotion.status}
                      </Badge>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-1">
                        <button
                          className="p-2 hover:bg-purple-50 rounded-lg transition-colors group"
                          title="تعديل"
                        >
                          <Edit className="w-4 h-4 text-gray-500 group-hover:text-purple-600" />
                        </button>
                        <button
                          className="p-2 hover:bg-blue-50 rounded-lg transition-colors group"
                          title="إلغاء التفعيل"
                        >
                          <EyeOff className="w-4 h-4 text-gray-500 group-hover:text-blue-600" />
                        </button>
                        <button
                          className="p-2 hover:bg-red-50 rounded-lg transition-colors group"
                          title="حذف"
                        >
                          <Trash2 className="w-4 h-4 text-gray-500 group-hover:text-red-600" />
                        </button>
                      </div>
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <TableRow>
                  <TableCell colSpan={7} className="text-center py-12">
                    <div className="flex flex-col items-center justify-center text-gray-400">
                      <Search className="w-12 h-12 mb-3 opacity-50" />
                      <p className="text-gray-500">لا توجد عروض مطابقة للبحث</p>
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
      {filteredPromotions.length > 0 && (
        <div className="mt-6 flex items-center justify-between">
          <div className="text-gray-600 text-sm">
            عرض <span className="font-semibold text-[#5B21B6]">{filteredPromotions.length}</span> من أصل{' '}
            <span className="font-semibold text-[#5B21B6]">{promotions.length}</span> عرض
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

      {/* Create Promotion Modal */}
      <CreatePromotionModal 
        isOpen={isCreateModalOpen}
        onClose={() => setIsCreateModalOpen(false)}
      />
    </div>
  );
}

