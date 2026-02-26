import { useState } from 'react';
import { Search, Plus, TrendingDown, TrendingUp, AlertTriangle, Package, Calendar, X, Eye, Printer, Trash2 } from 'lucide-react';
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
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from '@/shared/components/ui/dialog';
import { Textarea } from '@/shared/components/ui/textarea';
import { ImageWithFallback } from '@/shared/components/ui/ImageWithFallback';


interface StockAdjustment {
  id: string;
  reference: string;
  date: string;
  product: {
    name: string;
    image: string;
  };
  quantity: number;
  reason: string;
  reasonType: 'تالف' | 'منتهي الصلاحية' | 'فائض' | 'استخدام داخلي' | 'فقد' | 'أخرى';
  employee: string;
}

export default function StockAdjustments() {
  const [searchQuery, setSearchQuery] = useState('');
  const [reasonFilter, setReasonFilter] = useState('all');
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [selectedAdjustment, setSelectedAdjustment] = useState<StockAdjustment | null>(null);
  const [isViewModalOpen, setIsViewModalOpen] = useState(false);
  
  // Form state
  const [selectedProduct, setSelectedProduct] = useState('');
  const [adjustmentType, setAdjustmentType] = useState<'addition' | 'reduction'>('reduction');
  const [quantity, setQuantity] = useState('');
  const [reason, setReason] = useState('');
  const [notes, setNotes] = useState('');
  const [productSearchQuery, setProductSearchQuery] = useState('');

  // Sample data
  const [adjustments] = useState<StockAdjustment[]>([
    {
      id: '1',
      reference: 'ADJ-001',
      date: '03/11/2025',
      product: {
        name: 'حليب المراعي 1 لتر',
        image: 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=100&h=100&fit=crop',
      },
      quantity: -2,
      reason: 'تالف',
      reasonType: 'تالف',
      employee: 'أحمد المصري',
    },
    {
      id: '2',
      reference: 'ADJ-002',
      date: '02/11/2025',
      product: {
        name: 'أرز بسمتي 5 كجم',
        image: 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=100&h=100&fit=crop',
      },
      quantity: 1,
      reason: 'فائض مكتشف',
      reasonType: 'فائض',
      employee: 'محمد عبدالله',
    },
    {
      id: '3',
      reference: 'ADJ-003',
      date: '01/11/2025',
      product: {
        name: 'جبن كرافت',
        image: 'https://images.unsplash.com/photo-1618164436241-4473940d1f5c?w=100&h=100&fit=crop',
      },
      quantity: -5,
      reason: 'منتهي الصلاحية',
      reasonType: 'منتهي الصلاحية',
      employee: 'أحمد المصري',
    },
    {
      id: '4',
      reference: 'ADJ-004',
      date: '31/10/2025',
      product: {
        name: 'زيت الزيتون 750 مل',
        image: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=100&h=100&fit=crop',
      },
      quantity: -1,
      reason: 'استخدام داخلي',
      reasonType: 'استخدام داخلي',
      employee: 'سارة الأحمد',
    },
    {
      id: '5',
      reference: 'ADJ-005',
      date: '30/10/2025',
      product: {
        name: 'شاي ليبتون 100 كيس',
        image: 'https://images.unsplash.com/photo-1597318112274-6f0d8b4fa8f8?w=100&h=100&fit=crop',
      },
      quantity: -3,
      reason: 'تالف أثناء النقل',
      reasonType: 'تالف',
      employee: 'خالد السعيد',
    },
    {
      id: '6',
      reference: 'ADJ-006',
      date: '29/10/2025',
      product: {
        name: 'قهوة نسكافيه 200 جرام',
        image: 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=100&h=100&fit=crop',
      },
      quantity: 2,
      reason: 'فائض بعد الجرد',
      reasonType: 'فائض',
      employee: 'محمد عبدالله',
    },
    {
      id: '7',
      reference: 'ADJ-007',
      date: '28/10/2025',
      product: {
        name: 'معجون أسنان كولجيت',
        image: 'https://images.unsplash.com/photo-1622597467836-f3c7ca9d2d2e?w=100&h=100&fit=crop',
      },
      quantity: -1,
      reason: 'فقد',
      reasonType: 'فقد',
      employee: 'أحمد المصري',
    },
    {
      id: '8',
      reference: 'ADJ-008',
      date: '27/10/2025',
      product: {
        name: 'كورن فليكس كيلوجز',
        image: 'https://images.unsplash.com/photo-1626200419199-391ae4be7a41?w=100&h=100&fit=crop',
      },
      quantity: -4,
      reason: 'منتهي الصلاحية',
      reasonType: 'منتهي الصلاحية',
      employee: 'سارة الأحمد',
    },
  ]);

  // Available products for selection
  const [availableProducts] = useState([
    { id: '1', name: 'حليب المراعي 1 لتر', image: 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=100&h=100&fit=crop', currentStock: 150 },
    { id: '2', name: 'أرز بسمتي 5 كجم', image: 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=100&h=100&fit=crop', currentStock: 200 },
    { id: '3', name: 'جبن كرافت', image: 'https://images.unsplash.com/photo-1618164436241-4473940d1f5c?w=100&h=100&fit=crop', currentStock: 85 },
    { id: '4', name: 'زيت الزيتون 750 مل', image: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=100&h=100&fit=crop', currentStock: 45 },
    { id: '5', name: 'شاي ليبتون 100 كيس', image: 'https://images.unsplash.com/photo-1597318112274-6f0d8b4fa8f8?w=100&h=100&fit=crop', currentStock: 120 },
    { id: '6', name: 'قهوة نسكافيه 200 جرام', image: 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=100&h=100&fit=crop', currentStock: 95 },
    { id: '7', name: 'معجون أسنان كولجيت', image: 'https://images.unsplash.com/photo-1622597467836-f3c7ca9d2d2e?w=100&h=100&fit=crop', currentStock: 60 },
    { id: '8', name: 'كورن فليكس كيلوجز', image: 'https://images.unsplash.com/photo-1626200419199-391ae4be7a41?w=100&h=100&fit=crop', currentStock: 78 },
  ]);

  // Filter adjustments
  const filteredAdjustments = adjustments.filter((adjustment) => {
    const matchesSearch = 
      adjustment.reference.toLowerCase().includes(searchQuery.toLowerCase()) ||
      adjustment.product.name.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesReason = reasonFilter === 'all' || adjustment.reasonType === reasonFilter;
    return matchesSearch && matchesReason;
  });

  // Calculate statistics
  const totalAdjustments = adjustments.length;
  const totalReductions = adjustments.filter(a => a.quantity < 0).reduce((sum, a) => sum + Math.abs(a.quantity), 0);
  const totalAdditions = adjustments.filter(a => a.quantity > 0).reduce((sum, a) => sum + a.quantity, 0);
  const damagedCount = adjustments.filter(a => a.reasonType === 'تالف').length;
  const expiredCount = adjustments.filter(a => a.reasonType === 'منتهي الصلاحية').length;

  // Get reason badge color
  const getReasonBadgeColor = (reasonType: string) => {
    switch (reasonType) {
      case 'تالف':
        return 'bg-red-100 text-red-700 hover:bg-red-100';
      case 'منتهي الصلاحية':
        return 'bg-orange-100 text-orange-700 hover:bg-orange-100';
      case 'فائض':
        return 'bg-[#10B981]/10 text-[#10B981] hover:bg-[#10B981]/10';
      case 'استخدام داخلي':
        return 'bg-blue-100 text-blue-700 hover:bg-blue-100';
      case 'فقد':
        return 'bg-gray-100 text-gray-700 hover:bg-gray-100';
      default:
        return 'bg-gray-100 text-gray-700 hover:bg-gray-100';
    }
  };

  // Get reasons based on adjustment type
  const getReasonOptions = () => {
    if (adjustmentType === 'reduction') {
      return [
        { value: 'تالف', label: 'تالف' },
        { value: 'منتهي الصلاحية', label: 'منتهي الصلاحية' },
        { value: 'استخدام داخلي', label: 'استخدام داخلي' },
        { value: 'خطأ في الجرد', label: 'خطأ في الجرد' },
      ];
    } else {
      return [
        { value: 'فائض مكتشف', label: 'فائض مكتشف' },
        { value: 'إرجاع من قسم', label: 'إرجاع من قسم' },
        { value: 'خطأ في الجرد', label: 'خطأ في الجرد' },
      ];
    }
  };

  // Filter products for search
  const filteredProducts = availableProducts.filter(product =>
    product.name.toLowerCase().includes(productSearchQuery.toLowerCase())
  );

  // Reset form
  const resetForm = () => {
    setSelectedProduct('');
    setAdjustmentType('reduction');
    setQuantity('');
    setReason('');
    setNotes('');
    setProductSearchQuery('');
  };

  // Handle form submit
  const handleSubmit = () => {
    // Here you would normally send the data to your backend
    console.log({
      selectedProduct,
      adjustmentType,
      quantity,
      reason,
      notes,
    });
    setIsModalOpen(false);
    resetForm();
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h1 className="text-[#5B21B6] mb-2 text-right">تسويات المخزون</h1>
          <p className="text-gray-600 text-right">إدارة وتتبع التعديلات اليدوية على مستويات المخزون</p>
        </div>
        <Button 
          onClick={() => setIsModalOpen(true)}
          className="bg-[#10B981] hover:bg-[#059669] text-white"
        >
          <Plus className="w-4 h-4 ml-2" />
          إنشاء تسوية جديدة
        </Button>
      </div>

      {/* Wide Horizontal KPI Cards - Vertical Stack on Mobile */}
      <div className="flex flex-col md:flex-row items-stretch gap-4 mb-6">
        {/* Card 1: Total Adjustments - Purple Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#5B21B6] via-[#7C3AED] to-[#8B5CF6]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <Package className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي التسويات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalAdjustments}
              </p>
              <p className="text-white/80 text-xs">جميع العمليات</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 2: Total Subtractions - Orange Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#F59E0B] via-[#F97316] to-[#EA580C]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <TrendingDown className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي الخصومات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalReductions}
              </p>
              <p className="text-white/80 text-xs">قطعة</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 3: Damaged & Expired - Red Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#EF4444] via-[#DC2626] to-[#B91C1C]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <AlertTriangle className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">تالف ومنتهي</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {damagedCount + expiredCount}
              </p>
              <p className="text-white/80 text-xs">عملية</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 4: Total Additions - Green Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#10B981] via-[#059669] to-[#047857]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <TrendingUp className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي الإضافات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalAdditions}
              </p>
              <p className="text-white/80 text-xs">قطعة</p>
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
            placeholder="ابحث برقم المرجع أو اسم ا��منتج..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="pr-12 bg-white h-12 rounded-xl border-gray-200"
          />
        </div>

        {/* Reason Filter */}
        <Select value={reasonFilter} onValueChange={setReasonFilter}>
          <SelectTrigger className="bg-white h-12 rounded-xl border-gray-200">
            <SelectValue placeholder="فلترة حسب السبب" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="all">جميع الأسباب</SelectItem>
            <SelectItem value="تالف">تالف</SelectItem>
            <SelectItem value="منتهي الصلاحية">منتهي الصلاحية</SelectItem>
            <SelectItem value="فائض">فائض</SelectItem>
            <SelectItem value="استخدام داخلي">استخدام داخلي</SelectItem>
            <SelectItem value="فقد">فقد</SelectItem>
            <SelectItem value="أخرى">أخرى</SelectItem>
          </SelectContent>
        </Select>
      </div>

      {/* Results Summary Bar */}
      {filteredAdjustments.length > 0 && (
        <div className="bg-white rounded-xl border border-gray-200 px-6 py-3 mb-4 flex items-center justify-between">
          <div className="flex items-center gap-3">
            <div className="w-10 h-10 rounded-lg bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center">
              <Package className="w-5 h-5 text-white" />
            </div>
            <div>
              <p className="text-sm text-gray-600">النتائج</p>
              <p className="font-semibold text-gray-900">
                عرض <span className="text-[#5B21B6]">{filteredAdjustments.length}</span> من أصل{' '}
                <span className="text-[#5B21B6]">{adjustments.length}</span> تسوية
              </p>
            </div>
          </div>
          {reasonFilter !== 'all' && (
            <Badge className="bg-purple-100 text-[#5B21B6] hover:bg-purple-100">
              فلتر نشط: {reasonFilter}
            </Badge>
          )}
        </div>
      )}

      {/* Wide Data Table - Horizontal Scroll on Mobile */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <TableHead className="text-right text-gray-700">رقم المرجع</TableHead>
                <TableHead className="text-right text-gray-700">التاريخ</TableHead>
                <TableHead className="text-right text-gray-700">المنتج</TableHead>
                <TableHead className="text-right text-gray-700">الكمية</TableHead>
                <TableHead className="text-right text-gray-700">السبب</TableHead>
                <TableHead className="text-right text-gray-700">الموظف المسؤول</TableHead>
                <TableHead className="text-center text-gray-700">الإجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {filteredAdjustments.length > 0 ? (
                filteredAdjustments.map((adjustment) => (
                  <TableRow 
                    key={adjustment.id} 
                    className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell>
                      <span className="text-[#5B21B6] font-semibold">
                        {adjustment.reference}
                      </span>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      <div className="flex items-center gap-2">
                        <Calendar className="w-4 h-4 text-gray-400" />
                        {adjustment.date}
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-3">
                        <div className="w-12 h-12 rounded-lg overflow-hidden border border-gray-200 flex-shrink-0">
                          <ImageWithFallback
                            src={adjustment.product.image}
                            alt={adjustment.product.name}
                            className="w-full h-full object-cover"
                          />
                        </div>
                        <span className="text-gray-900">{adjustment.product.name}</span>
                      </div>
                    </TableCell>
                    <TableCell>
                      {adjustment.quantity < 0 ? (
                        <span className="flex items-center gap-1 text-red-600 font-semibold">
                          <TrendingDown className="w-4 h-4" />
                          {adjustment.quantity}
                        </span>
                      ) : (
                        <span className="flex items-center gap-1 text-[#10B981] font-semibold">
                          <TrendingUp className="w-4 h-4" />
                          +{adjustment.quantity}
                        </span>
                      )}
                    </TableCell>
                    <TableCell>
                      <Badge className={getReasonBadgeColor(adjustment.reasonType)}>
                        {adjustment.reason}
                      </Badge>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {adjustment.employee}
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center justify-center gap-2">
                        <button
                          onClick={() => {
                            setSelectedAdjustment(adjustment);
                            setIsViewModalOpen(true);
                          }}
                          className="p-2 hover:bg-[#5B21B6]/10 rounded-lg transition-colors group"
                          title="عرض التفاصيل"
                        >
                          <Eye className="w-4 h-4 text-gray-600 group-hover:text-[#5B21B6]" />
                        </button>
                        <button
                          onClick={() => {
                            alert(`📄 جاري طباعة التسوية: ${adjustment.reference}`);
                            window.print();
                          }}
                          className="p-2 hover:bg-blue-50 rounded-lg transition-colors group"
                          title="طباعة"
                        >
                          <Printer className="w-4 h-4 text-gray-600 group-hover:text-blue-600" />
                        </button>
                        <button
                          onClick={() => {
                            if (confirm(`هل أنت متأكد من حذف التسوية ${adjustment.reference}؟`)) {
                              alert('تم حذف التسوية بنجاح');
                            }
                          }}
                          className="p-2 hover:bg-red-50 rounded-lg transition-colors group"
                          title="حذف"
                        >
                          <Trash2 className="w-4 h-4 text-gray-600 group-hover:text-red-600" />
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
                      <p className="text-gray-500">لا توجد تسويات مطابقة للبحث</p>
                      <p className="text-sm text-gray-400 mt-1">جرب تغيير معايير البحث أو الفلتر</p>
                    </div>
                  </TableCell>
                </TableRow>
              )}
            </TableBody>
          </Table>
        </div>
      </div>



      {/* Pagination */}
      {filteredAdjustments.length > 0 && (
        <div className="mt-6 flex items-center justify-between">
          <div className="text-gray-600 text-sm">
            عرض <span className="font-semibold text-[#5B21B6]">{filteredAdjustments.length}</span> من أصل{' '}
            <span className="font-semibold text-[#5B21B6]">{adjustments.length}</span> تسوية
          </div>
          <div className="flex items-center gap-2">
            <Button variant="outline" size="sm" disabled className="border-gray-300">
              السابق
            </Button>
            <Button variant="outline" size="sm" className="border-gray-300 bg-[#5B21B6] text-white hover:bg-[#5B21B6]">
              1
            </Button>
            <Button variant="outline" size="sm" disabled className="border-gray-300">
              التالي
            </Button>
          </div>
        </div>
      )}

      {/* Statistics Summary Footer */}
      {filteredAdjustments.length > 0 && (
        <div className="mt-6 bg-gradient-to-r from-purple-50 via-blue-50 to-green-50 rounded-xl p-6 border border-purple-200">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">ملخص التسويات</h3>
          <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div className="text-center">
              <div className="text-3xl font-bold text-[#5B21B6] mb-1">{totalAdjustments}</div>
              <div className="text-sm text-gray-600">إجمالي العمليات</div>
            </div>
            <div className="text-center">
              <div className="text-3xl font-bold text-[#10B981] mb-1">+{totalAdditions}</div>
              <div className="text-sm text-gray-600">إجمالي الإضافات</div>
            </div>
            <div className="text-center">
              <div className="text-3xl font-bold text-[#F59E0B] mb-1">-{totalReductions}</div>
              <div className="text-sm text-gray-600">إجمالي الخصومات</div>
            </div>
            <div className="text-center">
              <div className="text-3xl font-bold text-red-600 mb-1">{damagedCount + expiredCount}</div>
              <div className="text-sm text-gray-600">تالف ومنتهي</div>
            </div>
          </div>
          <div className="mt-4 pt-4 border-t border-purple-200 text-center">
            <p className="text-sm text-gray-600">
              آخر تحديث: <span className="font-semibold text-[#5B21B6]">03/11/2025 - 10:30 صباحاً</span>
            </p>
          </div>
        </div>
      )}

      {/* Create Adjustment Modal */}
      <Dialog open={isModalOpen} onOpenChange={setIsModalOpen}>
        <DialogContent className="max-w-2xl" dir="rtl">
          <DialogHeader>
            <div className="flex items-center gap-3">
              <div className="w-12 h-12 rounded-xl bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center">
                <Package className="w-6 h-6 text-white" />
              </div>
              <div>
                <DialogTitle className="text-2xl text-[#5B21B6]">إنشاء تسوية جديدة</DialogTitle>
                <DialogDescription className="text-gray-600">
                  قم بتسجيل تعديل يدوي على كمية منتج معين في المخزون
                </DialogDescription>
              </div>
            </div>
          </DialogHeader>

          <div className="space-y-6 mt-6">
            {/* Product Selection */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">المنتج *</label>
              <div className="relative">
                <div className="relative">
                  <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <Input
                    type="text"
                    placeholder="ابحث واختر المنتج..."
                    value={productSearchQuery}
                    onChange={(e) => setProductSearchQuery(e.target.value)}
                    className="pr-10"
                  />
                </div>
                
                {productSearchQuery && filteredProducts.length > 0 && (
                  <div className="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg z-10 max-h-60 overflow-y-auto">
                    {filteredProducts.map((product) => (
                      <button
                        key={product.id}
                        onClick={() => {
                          setSelectedProduct(product.id);
                          setProductSearchQuery(product.name);
                        }}
                        className="w-full flex items-center gap-3 p-3 hover:bg-gray-50 transition-colors text-right border-b last:border-b-0"
                      >
                        <ImageWithFallback
                          src={product.image}
                          alt={product.name}
                          className="w-12 h-12 object-cover rounded-lg"
                        />
                        <div className="flex-1">
                          <div className="text-gray-900">{product.name}</div>
                          <div className="text-sm text-gray-500">
                            المخزون الحالي: {product.currentStock.toLocaleString('en-US')}
                          </div>
                        </div>
                      </button>
                    ))}
                  </div>
                )}
              </div>
              
              {selectedProduct && !productSearchQuery && (
                <div className="text-sm text-gray-500 mt-1">
                  المخزون الحالي: {availableProducts.find(p => p.id === selectedProduct)?.currentStock.toLocaleString('en-US')}
                </div>
              )}
            </div>

            {/* Adjustment Type */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">نوع التسوية *</label>
              <Select 
                value={adjustmentType} 
                onValueChange={(value: 'addition' | 'reduction') => {
                  setAdjustmentType(value);
                  setReason(''); // Reset reason when type changes
                }}
              >
                <SelectTrigger>
                  <SelectValue placeholder="اختر نوع ال��سوية" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="reduction">خصم من المخزون (عجز)</SelectItem>
                  <SelectItem value="addition">إضافة للمخزون (فائض)</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Quantity */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">الكمية *</label>
              <Input
                type="number"
                placeholder="أدخل الكمية"
                value={quantity}
                onChange={(e) => setQuantity(e.target.value)}
                min="1"
              />
            </div>

            {/* Reason */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">السبب *</label>
              <Select value={reason} onValueChange={setReason}>
                <SelectTrigger>
                  <SelectValue placeholder="اختر السبب" />
                </SelectTrigger>
                <SelectContent>
                  {getReasonOptions().map((option) => (
                    <SelectItem key={option.value} value={option.value}>
                      {option.label}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            {/* Notes */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">ملاحظات (اختياري)</label>
              <Textarea
                placeholder="أضف ملاحظات إضافية..."
                value={notes}
                onChange={(e) => setNotes(e.target.value)}
                rows={3}
                className="resize-none"
              />
            </div>
          </div>

          {/* Modal Footer */}
          <div className="flex items-center gap-3 justify-start mt-8 pt-6 border-t border-gray-200">
            <Button
              onClick={handleSubmit}
              disabled={!selectedProduct || !quantity || !reason}
              className="bg-[#10B981] hover:bg-[#059669] text-white"
            >
              تأكيد التسوية
            </Button>
            <Button
              onClick={() => {
                setIsModalOpen(false);
                resetForm();
              }}
              variant="outline"
              className="text-gray-600"
            >
              إلغاء
            </Button>
          </div>
        </DialogContent>
      </Dialog>

      {/* View Adjustment Details Modal */}
      <Dialog open={isViewModalOpen} onOpenChange={setIsViewModalOpen}>
        <DialogContent className="max-w-2xl" dir="rtl">
          <DialogHeader>
            <DialogTitle className="text-2xl text-[#5B21B6]">تفاصيل التسوية</DialogTitle>
            <DialogDescription className="text-gray-600">
              معلومات كاملة عن عملية التسوية
            </DialogDescription>
          </DialogHeader>

          {selectedAdjustment && (
            <div className="space-y-6 mt-6">
              {/* Reference & Date */}
              <div className="grid grid-cols-2 gap-4">
                <div className="bg-purple-50 rounded-xl p-4 border border-purple-200">
                  <p className="text-sm text-gray-600 mb-1">رقم المرجع</p>
                  <p className="text-xl font-bold text-[#5B21B6]">{selectedAdjustment.reference}</p>
                </div>
                <div className="bg-blue-50 rounded-xl p-4 border border-blue-200">
                  <p className="text-sm text-gray-600 mb-1">التاريخ</p>
                  <p className="text-xl font-bold text-blue-600 flex items-center gap-2">
                    <Calendar className="w-5 h-5" />
                    {selectedAdjustment.date}
                  </p>
                </div>
              </div>

              {/* Product Info */}
              <div className="bg-gray-50 rounded-xl p-4 border border-gray-200">
                <p className="text-sm text-gray-600 mb-3">المنتج المعدّل</p>
                <div className="flex items-center gap-4">
                  <div className="w-20 h-20 rounded-lg overflow-hidden border-2 border-gray-300 flex-shrink-0">
                    <ImageWithFallback
                      src={selectedAdjustment.product.image}
                      alt={selectedAdjustment.product.name}
                      className="w-full h-full object-cover"
                    />
                  </div>
                  <div>
                    <p className="text-lg font-semibold text-gray-900">{selectedAdjustment.product.name}</p>
                    <p className="text-sm text-gray-500 mt-1">منتج غذائي</p>
                  </div>
                </div>
              </div>

              {/* Quantity & Type */}
              <div className="grid grid-cols-2 gap-4">
                <div className={`rounded-xl p-4 border-2 ${
                  selectedAdjustment.quantity < 0 
                    ? 'bg-red-50 border-red-200' 
                    : 'bg-green-50 border-green-200'
                }`}>
                  <p className="text-sm text-gray-600 mb-2">الكمية المعدّلة</p>
                  <p className={`text-3xl font-bold flex items-center gap-2 ${
                    selectedAdjustment.quantity < 0 ? 'text-red-600' : 'text-[#10B981]'
                  }`}>
                    {selectedAdjustment.quantity < 0 ? (
                      <TrendingDown className="w-8 h-8" />
                    ) : (
                      <TrendingUp className="w-8 h-8" />
                    )}
                    {selectedAdjustment.quantity < 0 
                      ? selectedAdjustment.quantity 
                      : `+${selectedAdjustment.quantity}`
                    }
                  </p>
                  <p className="text-sm mt-2 font-semibold">
                    {selectedAdjustment.quantity < 0 ? 'خصم من المخزون' : 'إضافة للمخزون'}
                  </p>
                </div>

                <div className="bg-orange-50 rounded-xl p-4 border-2 border-orange-200">
                  <p className="text-sm text-gray-600 mb-2">سبب التسوية</p>
                  <Badge className={`text-lg py-2 px-4 ${getReasonBadgeColor(selectedAdjustment.reasonType)}`}>
                    {selectedAdjustment.reason}
                  </Badge>
                  <p className="text-sm mt-3 text-gray-600">نوع السبب: {selectedAdjustment.reasonType}</p>
                </div>
              </div>

              {/* Employee */}
              <div className="bg-blue-50 rounded-xl p-4 border border-blue-200">
                <p className="text-sm text-gray-600 mb-2">الموظف المسؤول</p>
                <p className="text-lg font-semibold text-blue-600">{selectedAdjustment.employee}</p>
              </div>

              {/* Summary */}
              <div className="bg-gradient-to-r from-purple-50 to-blue-50 rounded-xl p-5 border border-purple-200">
                <p className="text-sm text-gray-600 mb-2">ملخص العملية</p>
                <p className="text-gray-700 leading-relaxed">
                  تم تسجيل {selectedAdjustment.quantity < 0 ? 'خصم' : 'إضافة'} بمقدار{' '}
                  <span className="font-bold text-[#5B21B6]">{Math.abs(selectedAdjustment.quantity)}</span> وحدة{' '}
                  {selectedAdjustment.quantity < 0 ? 'من' : 'إلى'} المخزون للمنتج{' '}
                  <span className="font-semibold">{selectedAdjustment.product.name}</span> بسبب{' '}
                  <span className="font-semibold">{selectedAdjustment.reason}</span> بواسطة الموظف{' '}
                  <span className="font-semibold">{selectedAdjustment.employee}</span> بتاريخ{' '}
                  {selectedAdjustment.date}.
                </p>
              </div>
            </div>
          )}

          {/* Modal Footer */}
          <div className="flex items-center gap-3 justify-start mt-8 pt-6 border-t border-gray-200">
            <Button
              onClick={() => {
                alert('📄 جاري طباعة تفاصيل التسوية...');
                window.print();
              }}
              className="bg-blue-600 hover:bg-blue-700 text-white"
            >
              <Printer className="w-4 h-4 ml-2" />
              طباعة
            </Button>
            <Button
              onClick={() => setIsViewModalOpen(false)}
              variant="outline"
              className="text-gray-600"
            >
              إغلاق
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}

