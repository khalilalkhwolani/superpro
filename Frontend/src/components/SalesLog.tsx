import { useState } from 'react';
import { Search, Eye, Printer, RotateCcw, Calendar, Download, DollarSign, TrendingUp, TrendingDown, X } from 'lucide-react';
import { Input } from './ui/input';
import { Button } from './ui/button';
import { Badge } from './ui/badge';
import { Textarea } from './ui/textarea';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from './ui/select';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from './ui/table';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from './ui/dialog';

interface SalesInvoice {
  id: string;
  invoiceNumber: string;
  date: string;
  time: string;
  customer: string;
  employee: string;
  total: number;
  paymentMethod: string;
  status: 'paid' | 'returned' | 'pending';
  items?: InvoiceItem[];
}

interface InvoiceItem {
  id: string;
  name: string;
  quantity: number;
  price: number;
  total: number;
}

interface ReturnItem extends InvoiceItem {
  returnQuantity: number;
}

export default function SalesLog() {
  const [searchQuery, setSearchQuery] = useState('');
  const [dateRange, setDateRange] = useState('all');
  const [isReturnModalOpen, setIsReturnModalOpen] = useState(false);
  const [selectedInvoice, setSelectedInvoice] = useState<SalesInvoice | null>(null);
  const [returnItems, setReturnItems] = useState<ReturnItem[]>([]);
  const [returnReason, setReturnReason] = useState('');

  // Mock data for sales invoices
  const salesInvoices: SalesInvoice[] = [
    {
      id: '1',
      invoiceNumber: 'INV-2025-00123',
      date: '31/10/2025',
      time: '09:30 مساءً',
      customer: 'عميل نقدي',
      employee: 'أحمد المصري',
      total: 175.50,
      paymentMethod: 'شبكة',
      status: 'paid',
      items: [
        { id: '1', name: 'حليب نادك كامل الدسم', quantity: 2, price: 15.50, total: 31.00 },
        { id: '2', name: 'عصير المراعي برتقال 1 لتر', quantity: 3, price: 8.50, total: 25.50 },
        { id: '3', name: 'خبز صامولي طازج', quantity: 5, price: 2.00, total: 10.00 },
        { id: '4', name: 'بيض أبيض 30 حبة', quantity: 1, price: 25.00, total: 25.00 },
        { id: '5', name: 'جبن مثلثات 16 قطعة', quantity: 2, price: 21.50, total: 43.00 },
        { id: '6', name: 'زيت زيتون 500 مل', quantity: 1, price: 41.00, total: 41.00 },
      ],
    },
    {
      id: '2',
      invoiceNumber: 'INV-2025-00122',
      date: '31/10/2025',
      time: '08:15 مساءً',
      customer: 'محمد العلي',
      employee: 'فاطمة ا��سعيد',
      total: 425.75,
      paymentMethod: 'نقدي',
      status: 'paid',
      items: [
        { id: '1', name: 'رز بسمتي هندي 5 كجم', quantity: 2, price: 45.00, total: 90.00 },
        { id: '2', name: 'سكر أبيض 2 كجم', quantity: 3, price: 12.50, total: 37.50 },
        { id: '3', name: 'شاي ليبتون 100 كيس', quantity: 2, price: 18.75, total: 37.50 },
      ],
    },
    {
      id: '3',
      invoiceNumber: 'INV-2025-00121',
      date: '31/10/2025',
      time: '07:45 مساءً',
      customer: 'عميل نقدي',
      employee: 'أحمد المصري',
      total: 89.90,
      paymentMethod: 'شبكة',
      status: 'returned',
      items: [
        { id: '1', name: 'مياه نستله 1.5 لتر', quantity: 6, price: 2.50, total: 15.00 },
        { id: '2', name: 'بسكويت أوريو', quantity: 4, price: 8.50, total: 34.00 },
      ],
    },
    {
      id: '4',
      invoiceNumber: 'INV-2025-00120',
      date: '31/10/2025',
      time: '06:20 مساءً',
      customer: 'سارة أحمد',
      employee: 'خالد محمود',
      total: 567.30,
      paymentMethod: 'نقدي',
      status: 'paid',
      items: [
        { id: '1', name: 'لحم بقري مفروم 1 كجم', quantity: 2, price: 55.00, total: 110.00 },
        { id: '2', name: 'دجاج طازج 1 كجم', quantity: 3, price: 28.50, total: 85.50 },
      ],
    },
    {
      id: '5',
      invoiceNumber: 'INV-2025-00119',
      date: '31/10/2025',
      time: '05:50 مساءً',
      customer: 'عميل نقدي',
      employee: 'فاطمة السعيد',
      total: 234.60,
      paymentMethod: 'شبكة',
      status: 'paid',
      items: [
        { id: '1', name: 'معكرونة باستا 500 جم', quantity: 5, price: 6.50, total: 32.50 },
        { id: '2', name: 'صلصة طماطم 400 جم', quantity: 4, price: 5.75, total: 23.00 },
      ],
    },
    {
      id: '6',
      invoiceNumber: 'INV-2025-00118',
      date: '30/10/2025',
      time: '11:30 مساءً',
      customer: 'عبدالله خالد',
      employee: 'أحمد المصري',
      total: 125.00,
      paymentMethod: 'نقدي',
      status: 'pending',
      items: [
        { id: '1', name: 'قهوة عربية 250 جم', quantity: 2, price: 35.00, total: 70.00 },
      ],
    },
    {
      id: '7',
      invoiceNumber: 'INV-2025-00117',
      date: '30/10/2025',
      time: '10:15 مساءً',
      customer: 'عميل نقدي',
      employee: 'خالد محمود',
      total: 356.80,
      paymentMethod: 'شبكة',
      status: 'paid',
      items: [
        { id: '1', name: 'تونة قودي 3 علب', quantity: 4, price: 18.50, total: 74.00 },
      ],
    },
    {
      id: '8',
      invoiceNumber: 'INV-2025-00116',
      date: '30/10/2025',
      time: '09:05 مساءً',
      customer: 'نورة السالم',
      employee: 'فاطمة السعيد',
      total: 198.45,
      paymentMethod: 'نقدي',
      status: 'paid',
      items: [
        { id: '1', name: 'زبادي نادك 170 جم', quantity: 6, price: 3.50, total: 21.00 },
      ],
    },
    {
      id: '9',
      invoiceNumber: 'INV-2025-00115',
      date: '30/10/2025',
      time: '08:40 مساءً',
      customer: 'عميل نقدي',
      employee: 'أحمد المصري',
      total: 456.20,
      paymentMethod: 'شبكة',
      status: 'returned',
      items: [
        { id: '1', name: 'كورن فليكس كيلوجز 500 جم', quantity: 3, price: 22.50, total: 67.50 },
      ],
    },
    {
      id: '10',
      invoiceNumber: 'INV-2025-00114',
      date: '30/10/2025',
      time: '07:25 مساءً',
      customer: 'يوسف حسن',
      employee: 'خالد محمود',
      total: 789.90,
      paymentMethod: 'نقدي',
      status: 'paid',
      items: [
        { id: '1', name: 'حفاضات بامبرز مقاس 4', quantity: 2, price: 89.95, total: 179.90 },
      ],
    },
    {
      id: '11',
      invoiceNumber: 'INV-2025-00113',
      date: '29/10/2025',
      time: '10:50 مساءً',
      customer: 'عميل نقدي',
      employee: 'فاطمة السعيد',
      total: 145.30,
      paymentMethod: 'شبكة',
      status: 'paid',
      items: [
        { id: '1', name: 'منظف أرضيات فلاش 1 لتر', quantity: 3, price: 15.50, total: 46.50 },
      ],
    },
    {
      id: '12',
      invoiceNumber: 'INV-2025-00112',
      date: '29/10/2025',
      time: '09:10 مساءً',
      customer: 'ريم الغامدي',
      employee: 'أحمد المصري',
      total: 678.55,
      paymentMethod: 'نقدي',
      status: 'paid',
      items: [
        { id: '1', name: 'شامبو بانتين 400 مل', quantity: 2, price: 34.50, total: 69.00 },
      ],
    },
  ];

  // Filter invoices based on search query and date range
  const filteredInvoices = salesInvoices.filter((invoice) => {
    const matchesSearch =
      invoice.invoiceNumber.toLowerCase().includes(searchQuery.toLowerCase()) ||
      invoice.customer.toLowerCase().includes(searchQuery.toLowerCase()) ||
      invoice.employee.toLowerCase().includes(searchQuery.toLowerCase());

    // Simple date filtering logic
    let matchesDate = true;
    if (dateRange === 'today') {
      matchesDate = invoice.date === '31/10/2025';
    } else if (dateRange === 'week') {
      matchesDate = ['30/10/2025', '31/10/2025'].includes(invoice.date);
    } else if (dateRange === 'month') {
      matchesDate = invoice.date.includes('/10/2025');
    }

    return matchesSearch && matchesDate;
  });

  const getStatusBadge = (status: string) => {
    switch (status) {
      case 'paid':
        return (
          <Badge className="bg-[#10B981] hover:bg-[#059669] text-white">
            مدفوعة
          </Badge>
        );
      case 'returned':
        return (
          <Badge className="bg-[#F59E0B] hover:bg-[#D97706] text-white">
            مرتجعة
          </Badge>
        );
      case 'pending':
        return (
          <Badge className="bg-gray-400 hover:bg-gray-500 text-white">
            معلقة
          </Badge>
        );
      default:
        return null;
    }
  };

  const handleViewInvoice = (invoiceNumber: string) => {
    alert(`عرض تفاصيل الفاتورة: ${invoiceNumber}`);
  };

  const handlePrintInvoice = (invoiceNumber: string) => {
    alert(`طباعة الفاتورة: ${invoiceNumber}`);
  };

  const handleOpenReturnModal = (invoice: SalesInvoice) => {
    setSelectedInvoice(invoice);
    // Initialize return items with zero quantity
    const items: ReturnItem[] = (invoice.items || []).map(item => ({
      ...item,
      returnQuantity: 0
    }));
    setReturnItems(items);
    setReturnReason('');
    setIsReturnModalOpen(true);
  };

  const handleReturnQuantityChange = (itemId: string, quantity: number) => {
    setReturnItems(items =>
      items.map(item =>
        item.id === itemId
          ? { ...item, returnQuantity: Math.max(0, Math.min(quantity, item.quantity)) }
          : item
      )
    );
  };

  const handleConfirmReturn = () => {
    const itemsToReturn = returnItems.filter(item => item.returnQuantity > 0);
    
    if (itemsToReturn.length === 0) {
      alert('الرجاء تحديد كمية واحدة على الأقل للإرجاع');
      return;
    }

    if (!returnReason.trim()) {
      alert('الرجاء إدخال سبب الإرجاع');
      return;
    }

    // Calculate return total
    const returnTotal = itemsToReturn.reduce(
      (sum, item) => sum + (item.price * item.returnQuantity),
      0
    );

    alert(
      `تم إنشاء فاتورة الإرجاع بنجاح!\n` +
      `الفاتورة الأصلية: ${selectedInvoice?.invoiceNumber}\n` +
      `عدد الأصناف المرجعة: ${itemsToReturn.length}\n` +
      `إجمالي المبلغ المسترد: ${returnTotal.toFixed(2)} ريال\n` +
      `السبب: ${returnReason}`
    );

    setIsReturnModalOpen(false);
    setSelectedInvoice(null);
    setReturnItems([]);
    setReturnReason('');
  };

  const handleExport = () => {
    alert('سيتم تصدير البيانات إلى ملف Excel');
  };

  // Calculate totals
  const totalSales = filteredInvoices
    .filter((inv) => inv.status === 'paid')
    .reduce((sum, inv) => sum + inv.total, 0);
  const totalReturns = filteredInvoices
    .filter((inv) => inv.status === 'returned')
    .reduce((sum, inv) => sum + inv.total, 0);
  const netSales = totalSales - totalReturns;

  // Calculate return modal totals
  const returnModalTotal = returnItems.reduce(
    (sum, item) => sum + (item.price * item.returnQuantity),
    0
  );

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header - Responsive Vertical Stack */}
      <div className="space-y-4 mb-6">
        {/* Title and Invoice Count */}
        <div className="flex items-center gap-3 flex-wrap">
          <h1 className="text-[#5B21B6]">سجل فواتير المبيعات</h1>
          <span className="text-gray-500 text-sm">
            إجمالي الفواتير: <span className="text-[#5B21B6] font-semibold">{filteredInvoices.length}</span> فاتورة
          </span>
        </div>

        {/* Actions Row */}
        <div className="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
          {/* Date Range Picker */}
          <div className="flex items-center gap-2">
            <Calendar className="w-5 h-5 text-gray-500 flex-shrink-0" />
            <Select value={dateRange} onValueChange={setDateRange}>
              <SelectTrigger className="bg-white h-10 rounded-lg border-gray-200">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع الفترات</SelectItem>
                <SelectItem value="today">اليوم</SelectItem>
                <SelectItem value="week">آخر 7 أيام</SelectItem>
                <SelectItem value="month">هذا الشهر</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Export Button */}
          <Button
            onClick={handleExport}
            className="bg-[#10B981] hover:bg-[#059669] text-white h-10 w-full sm:w-auto"
          >
            <Download className="ml-2 w-4 h-4" />
            تصدير Excel
          </Button>
        </div>
      </div>

      {/* Wide Horizontal KPI Cards - Vertical Stack on Mobile */}
      <div className="flex flex-col md:flex-row items-stretch gap-4 mb-6">
        {/* Card 1: Total Sales - Blue Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#3B82F6] via-[#2563EB] to-[#1D4ED8]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <TrendingUp className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي المبيعات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalSales.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعودي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 2: Total Returns - Orange Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#F59E0B] via-[#F97316] to-[#EA580C]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <TrendingDown className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي المرتجعات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalReturns.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعودي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 3: Net Sales - Green Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#10B981] via-[#059669] to-[#047857]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <DollarSign className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">صافي المبيعات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {netSales.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعودي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>
      </div>

      {/* Search Bar */}
      <div className="mb-6">
        <div className="relative">
          <Search className="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
          <Input
            type="text"
            placeholder="ابحث برقم الفاتورة، اسم العميل، أو الموظف..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="pr-12 bg-white h-12 rounded-xl border-gray-200"
          />
        </div>
      </div>

      {/* Data Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <TableHead className="text-right text-gray-700">رقم الفاتورة</TableHead>
                <TableHead className="text-right text-gray-700">التاريخ والوقت</TableHead>
                <TableHead className="text-right text-gray-700">العميل</TableHead>
                <TableHead className="text-right text-gray-700">الموظف (الكاشير)</TableHead>
                <TableHead className="text-right text-gray-700">المبلغ الإجمالي</TableHead>
                <TableHead className="text-right text-gray-700">طريقة الدفع</TableHead>
                <TableHead className="text-right text-gray-700">الحالة</TableHead>
                <TableHead className="text-right text-gray-700">إجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {filteredInvoices.length > 0 ? (
                filteredInvoices.map((invoice) => (
                  <TableRow 
                    key={invoice.id} 
                    className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell>
                      <span className="text-[#5B21B6] font-semibold">
                        {invoice.invoiceNumber}
                      </span>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      <div className="font-medium">{invoice.date}</div>
                      <div className="text-sm text-gray-500">{invoice.time}</div>
                    </TableCell>
                    <TableCell className="text-gray-700 font-medium">
                      {invoice.customer}
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {invoice.employee}
                    </TableCell>
                    <TableCell>
                      <span className="text-[#10B981] font-semibold">
                        {invoice.total.toLocaleString('en-US', { minimumFractionDigits: 2 })} ريال
                      </span>
                    </TableCell>
                    <TableCell>
                      <Badge
                        variant="outline"
                        className={
                          invoice.paymentMethod === 'نقدي'
                            ? 'bg-green-50 text-green-700 border-green-200'
                            : 'bg-blue-50 text-blue-700 border-blue-200'
                        }
                      >
                        {invoice.paymentMethod}
                      </Badge>
                    </TableCell>
                    <TableCell>{getStatusBadge(invoice.status)}</TableCell>
                    <TableCell>
                      <div className="flex items-center gap-1">
                        <button
                          onClick={() => handleViewInvoice(invoice.invoiceNumber)}
                          className="p-2 hover:bg-blue-50 rounded-lg transition-colors group"
                          title="عرض التفاصيل"
                        >
                          <Eye className="w-4 h-4 text-gray-500 group-hover:text-blue-600" />
                        </button>
                        <button
                          onClick={() => handlePrintInvoice(invoice.invoiceNumber)}
                          className="p-2 hover:bg-purple-50 rounded-lg transition-colors group"
                          title="طباعة"
                        >
                          <Printer className="w-4 h-4 text-gray-500 group-hover:text-purple-600" />
                        </button>
                        <button
                          onClick={() => handleOpenReturnModal(invoice)}
                          className="p-2 hover:bg-orange-50 rounded-lg transition-colors group disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-transparent"
                          title="إرجاع"
                          disabled={invoice.status === 'returned'}
                        >
                          <RotateCcw
                            className={`w-4 h-4 ${
                              invoice.status === 'returned'
                                ? 'text-gray-300'
                                : 'text-gray-500 group-hover:text-orange-600'
                            }`}
                          />
                        </button>
                      </div>
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <TableRow>
                  <TableCell colSpan={8} className="text-center py-12">
                    <div className="flex flex-col items-center justify-center text-gray-400">
                      <Search className="w-12 h-12 mb-3 opacity-50" />
                      <p className="text-gray-500">لا توجد فواتير تطابق البحث</p>
                      <p className="text-sm text-gray-400 mt-1">جرب تغيير معايير البحث أو الفترة الزمنية</p>
                    </div>
                  </TableCell>
                </TableRow>
              )}
            </TableBody>
          </Table>
        </div>
      </div>

      {/* Pagination Info */}
      {filteredInvoices.length > 0 && (
        <div className="mt-6 flex items-center justify-between">
          <div className="text-gray-600 text-sm">
            عرض <span className="font-semibold text-[#5B21B6]">{filteredInvoices.length}</span> من أصل{' '}
            <span className="font-semibold text-[#5B21B6]">{salesInvoices.length}</span> فاتورة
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

      {/* Return Modal */}
      <Dialog open={isReturnModalOpen} onOpenChange={setIsReturnModalOpen}>
        <DialogContent className="max-w-3xl max-h-[85vh] overflow-y-auto" dir="rtl">
          <DialogHeader>
            <DialogTitle className="text-2xl text-[#5B21B6] flex items-center gap-2">
              <RotateCcw className="w-6 h-6 text-[#F59E0B]" />
              إنشاء فاتورة مرتجع
            </DialogTitle>
            <DialogDescription className="text-gray-600">
              للفاتورة الأصلية: <span className="font-semibold text-[#5B21B6]">{selectedInvoice?.invoiceNumber}</span>
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-6 py-4">
            {/* Invoice Details */}
            <div className="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg p-4 border border-purple-100">
              <div className="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <span className="text-gray-600">العم��ل: </span>
                  <span className="font-semibold text-gray-900">{selectedInvoice?.customer}</span>
                </div>
                <div>
                  <span className="text-gray-600">التاريخ: </span>
                  <span className="font-semibold text-gray-900">{selectedInvoice?.date}</span>
                </div>
                <div>
                  <span className="text-gray-600">الموظف: </span>
                  <span className="font-semibold text-gray-900">{selectedInvoice?.employee}</span>
                </div>
                <div>
                  <span className="text-gray-600">المبلغ الأصلي: </span>
                  <span className="font-semibold text-[#10B981]">
                    {selectedInvoice?.total.toLocaleString('en-US', { minimumFractionDigits: 2 })} ريال
                  </span>
                </div>
              </div>
            </div>

            {/* Products List */}
            <div>
              <h3 className="text-gray-900 font-semibold mb-3 flex items-center gap-2">
                <span>المنتجات المباعة</span>
                <Badge variant="outline" className="text-xs">
                  {returnItems.length} صنف
                </Badge>
              </h3>
              <div className="space-y-2 max-h-60 overflow-y-auto border border-gray-200 rounded-lg">
                {returnItems.map((item) => (
                  <div
                    key={item.id}
                    className="flex items-center gap-4 p-3 hover:bg-gray-50 transition-colors border-b border-gray-100 last:border-0"
                  >
                    <div className="flex-1">
                      <p className="font-medium text-gray-900">{item.name}</p>
                      <div className="flex items-center gap-4 text-sm text-gray-600 mt-1">
                        <span>السعر: {item.price.toFixed(2)} ريال</span>
                        <span>الكمية الأصلي��: {item.quantity}</span>
                      </div>
                    </div>
                    <div className="flex items-center gap-2">
                      <label className="text-sm text-gray-600 whitespace-nowrap">كمية الإرجاع:</label>
                      <Input
                        type="number"
                        min="0"
                        max={item.quantity}
                        value={item.returnQuantity}
                        onChange={(e) => handleReturnQuantityChange(item.id, parseInt(e.target.value) || 0)}
                        className="w-20 h-9 text-center"
                      />
                    </div>
                  </div>
                ))}
              </div>
            </div>

            {/* Return Reason */}
            <div>
              <label className="block text-gray-900 font-semibold mb-2">
                سبب الإرجاع <span className="text-red-500">*</span>
              </label>
              <Textarea
                value={returnReason}
                onChange={(e) => setReturnReason(e.target.value)}
                placeholder="الرجاء إدخال سبب الإرجاع بالتفصيل..."
                className="min-h-[100px] resize-none"
                required
              />
              <p className="text-xs text-gray-500 mt-1">
                هذا الحقل إلزامي لتوثيق أسباب المرتجعات
              </p>
            </div>

            {/* Return Summary */}
            <div className="bg-gradient-to-r from-orange-50 to-yellow-50 rounded-lg p-4 border border-orange-200">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-gray-600 text-sm mb-1">إجمالي المبلغ المسترد</p>
                  <p className="text-2xl font-bold text-[#F59E0B]">
                    {returnModalTotal.toLocaleString('en-US', { minimumFractionDigits: 2 })} ريال
                  </p>
                </div>
                <div className="text-right">
                  <p className="text-gray-600 text-sm mb-1">عدد الأصناف المرجعة</p>
                  <p className="text-2xl font-bold text-[#F59E0B]">
                    {returnItems.filter(item => item.returnQuantity > 0).length}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <DialogFooter className="gap-2">
            <Button
              variant="outline"
              onClick={() => setIsReturnModalOpen(false)}
              className="border-gray-300 text-gray-700 hover:bg-gray-50"
            >
              إلغاء
            </Button>
            <Button
              onClick={handleConfirmReturn}
              className="bg-gradient-to-r from-[#F59E0B] to-[#F97316] hover:from-[#D97706] hover:to-[#EA580C] text-white"
            >
              <RotateCcw className="w-4 h-4 ml-2" />
              تأكيد الإرجاع
            </Button>
          </DialogFooter>
        </DialogContent>
      </Dialog>
    </div>
  );
}
