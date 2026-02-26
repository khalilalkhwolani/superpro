import { useState, useEffect } from 'react';
import { Eye, Printer, RotateCcw, DollarSign, TrendingUp, TrendingDown, Receipt } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Textarea } from '@/shared/components/ui/textarea';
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
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/shared/components/ui/dialog';
import { Card, CardContent } from '@/shared/components/ui/card';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, FilterDropdown, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { StatusBadge } from '@/shared/components/data';
import { EmptyState } from '@/shared/components/feedback';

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
  const { setConfig, resetConfig } = useSubHeader();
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
      employee: 'فاطمة السعيد',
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
  ];

  // Filter invoices
  const filteredInvoices = salesInvoices.filter((invoice) => {
    const matchesSearch =
      invoice.invoiceNumber.toLowerCase().includes(searchQuery.toLowerCase()) ||
      invoice.customer.toLowerCase().includes(searchQuery.toLowerCase()) ||
      invoice.employee.toLowerCase().includes(searchQuery.toLowerCase());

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

  // Calculate totals
  const totalSales = filteredInvoices
    .filter((inv) => inv.status === 'paid')
    .reduce((sum, inv) => sum + inv.total, 0);
  const totalReturns = filteredInvoices
    .filter((inv) => inv.status === 'returned')
    .reduce((sum, inv) => sum + inv.total, 0);
  const netSales = totalSales - totalReturns;

  // ✅ SubHeader Configuration
  useEffect(() => {
    setConfig({
      title: 'سجل المبيعات',
      icon: '🧾',
      description: `عرض وإدارة فواتير المبيعات - ${filteredInvoices.length} فاتورة`,
      visible: true,
      actions: (
        <>
          <SearchBar
            value={searchQuery}
            onChange={setSearchQuery}
            placeholder="🔍 ابحث برقم الفاتورة أو العميل..."
          />
          <FilterDropdown
            value={dateRange}
            onChange={setDateRange}
            options={[
              { value: 'all', label: 'جميع الفترات' },
              { value: 'today', label: 'اليوم' },
              { value: 'week', label: 'آخر 7 أيام' },
              { value: 'month', label: 'هذا الشهر' },
            ]}
            placeholder="الفترة"
            icon={false}
          />
          <ActionButton
            label="تصدير Excel"
            onClick={() => alert('📥 تصدير البيانات')}
            icon="download"
          />
          <ActionButton
            label="طباعة"
            onClick={() => window.print()}
            icon="print"
          />
        </>
      ),
    });

    return () => resetConfig();
  }, [searchQuery, dateRange, filteredInvoices.length]);

  // Handlers
  const handleViewInvoice = (invoiceNumber: string) => {
    alert(`👁️ عرض تفاصيل الفاتورة: ${invoiceNumber}`);
  };

  const handlePrintInvoice = (invoiceNumber: string) => {
    alert(`🖨️ طباعة الفاتورة: ${invoiceNumber}`);
  };

  const handleOpenReturnModal = (invoice: SalesInvoice) => {
    setSelectedInvoice(invoice);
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

    const returnTotal = itemsToReturn.reduce(
      (sum, item) => sum + (item.price * item.returnQuantity),
      0
    );

    alert(
      `✅ تم إنشاء فاتورة الإرجاع بنجاح!\n` +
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

  const returnModalTotal = returnItems.reduce(
    (sum, item) => sum + (item.price * item.returnQuantity),
    0
  );

  return (
    <div dir="rtl">
      {/* ✅ StatsCards - 3 بطاقات تتقاسم المساحة بالتساوي */}
      <div className="flex flex-wrap gap-4 mb-6">
        <StatsCard
          title="إجمالي المبيعات"
          value={`${totalSales.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س`}
          icon={TrendingUp}
          color="blue"
        />
        <StatsCard
          title="إجمالي المرتجعات"
          value={`${totalReturns.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س`}
          icon={TrendingDown}
          color="orange"
        />
        <StatsCard
          title="صافي المبيعات"
          value={`${netSales.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س`}
          icon={DollarSign}
          color="emerald"
        />
        <StatsCard
          title="صافي المبيعات"
          value={`${netSales.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س`}
          icon={DollarSign}
          color="red"
        />
      </div>

      {/* ═══════════ Desktop Table ═══════════ */}
      <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50 border-b border-gray-200">
              <TableHead className="text-right text-gray-700 font-semibold py-4">رقم الفاتورة</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">التاريخ والوقت</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">العميل</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">الموظف</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">المبلغ</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">طريقة الدفع</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">الحالة</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold w-28">الإجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {filteredInvoices.length === 0 ? (
              <TableRow>
                <TableCell colSpan={8}>
                  <EmptyState icon="search" title="لا توجد فواتير" message="جرب تغيير كلمات البحث أو الفترة" />
                </TableCell>
              </TableRow>
            ) : (
              filteredInvoices.map((invoice) => (
                <TableRow key={invoice.id} className="hover:bg-gray-50 transition-colors">
                  <TableCell>
                    <span className="text-[#5B21B6] font-semibold">{invoice.invoiceNumber}</span>
                  </TableCell>
                  <TableCell>
                    <div className="font-medium text-gray-900">{invoice.date}</div>
                    <div className="text-sm text-gray-500">{invoice.time}</div>
                  </TableCell>
                  <TableCell className="font-medium text-gray-900">{invoice.customer}</TableCell>
                  <TableCell className="text-gray-600">{invoice.employee}</TableCell>
                  <TableCell>
                    <span className="font-semibold text-[#10B981]">
                      {invoice.total.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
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
                  <TableCell>
                    <StatusBadge status={invoice.status} />
                  </TableCell>
                  <TableCell>
                    <div className="flex items-center gap-1">
                      <button
                        onClick={() => handleViewInvoice(invoice.invoiceNumber)}
                        className="p-2 hover:bg-blue-50 rounded-lg transition-colors"
                        title="عرض"
                      >
                        <Eye className="w-4 h-4 text-gray-500 hover:text-blue-600" />
                      </button>
                      <button
                        onClick={() => handlePrintInvoice(invoice.invoiceNumber)}
                        className="p-2 hover:bg-purple-50 rounded-lg transition-colors"
                        title="طباعة"
                      >
                        <Printer className="w-4 h-4 text-gray-500 hover:text-purple-600" />
                      </button>
                      <button
                        onClick={() => handleOpenReturnModal(invoice)}
                        className="p-2 hover:bg-orange-50 rounded-lg transition-colors disabled:opacity-50"
                        title="إرجاع"
                        disabled={invoice.status === 'returned'}
                      >
                        <RotateCcw className={`w-4 h-4 ${invoice.status === 'returned' ? 'text-gray-300' : 'text-gray-500 hover:text-orange-600'}`} />
                      </button>
                    </div>
                  </TableCell>
                </TableRow>
              ))
            )}
          </TableBody>
        </Table>
      </div>

      {/* ═══════════ Mobile Cards ═══════════ */}
      <div className="md:hidden space-y-4">
        {filteredInvoices.length === 0 ? (
          <Card>
            <CardContent className="py-8">
              <EmptyState icon="search" title="لا توجد فواتير" message="جرب تغيير كلمات البحث" />
            </CardContent>
          </Card>
        ) : (
          filteredInvoices.map((invoice) => (
            <Card key={invoice.id} className="overflow-hidden">
              <CardContent className="p-4">
                <div className="flex items-center justify-between mb-3">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center">
                      <Receipt className="w-5 h-5 text-white" />
                    </div>
                    <div>
                      <p className="font-semibold text-[#5B21B6]">{invoice.invoiceNumber}</p>
                      <StatusBadge status={invoice.status} small />
                    </div>
                  </div>
                  <div className="flex gap-1">
                    <button
                      onClick={() => handleViewInvoice(invoice.invoiceNumber)}
                      className="p-2 hover:bg-blue-50 rounded-lg"
                    >
                      <Eye className="w-4 h-4 text-gray-500" />
                    </button>
                    <button
                      onClick={() => handlePrintInvoice(invoice.invoiceNumber)}
                      className="p-2 hover:bg-purple-50 rounded-lg"
                    >
                      <Printer className="w-4 h-4 text-gray-500" />
                    </button>
                  </div>
                </div>
                <div className="grid grid-cols-2 gap-2 text-sm">
                  <div className="text-gray-600">📅 {invoice.date} - {invoice.time}</div>
                  <div className="text-gray-600">👤 {invoice.customer}</div>
                  <div className="font-semibold text-[#10B981]">💰 {invoice.total.toLocaleString('en-US')} ر.س</div>
                  <div className="text-gray-600">💳 {invoice.paymentMethod}</div>
                </div>
              </CardContent>
            </Card>
          ))
        )}
      </div>

      {/* Pagination */}
      {filteredInvoices.length > 0 && (
        <div className="mt-6 flex items-center justify-between">
          <div className="text-gray-600 text-sm">
            عرض <span className="font-semibold text-[#5B21B6]">{filteredInvoices.length}</span> من أصل{' '}
            <span className="font-semibold text-[#5B21B6]">{salesInvoices.length}</span> فاتورة
          </div>
          <div className="flex items-center gap-2">
            <Button variant="outline" size="sm" disabled>السابق</Button>
            <Button variant="outline" size="sm" className="bg-[#5B21B6] text-white">1</Button>
            <Button variant="outline" size="sm" disabled>التالي</Button>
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
            <DialogDescription>
              للفاتورة الأصلية: <span className="font-semibold text-[#5B21B6]">{selectedInvoice?.invoiceNumber}</span>
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-6 py-4">
            {/* Invoice Details */}
            <div className="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg p-4 border border-purple-100">
              <div className="grid grid-cols-2 gap-4 text-sm">
                <div>
                  <span className="text-gray-600">العميل: </span>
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
                    {selectedInvoice?.total.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                  </span>
                </div>
              </div>
            </div>

            {/* Products List */}
            <div>
              <h3 className="text-gray-900 font-semibold mb-3 flex items-center gap-2">
                <span>المنتجات المباعة</span>
                <Badge variant="outline" className="text-xs">{returnItems.length} صنف</Badge>
              </h3>
              <div className="space-y-2 max-h-60 overflow-y-auto border border-gray-200 rounded-lg">
                {returnItems.map((item) => (
                  <div key={item.id} className="flex items-center gap-4 p-3 hover:bg-gray-50 border-b border-gray-100 last:border-0">
                    <div className="flex-1">
                      <p className="font-medium text-gray-900">{item.name}</p>
                      <div className="flex items-center gap-4 text-sm text-gray-600 mt-1">
                        <span>السعر: {item.price.toFixed(2)} ر.س</span>
                        <span>الكمية: {item.quantity}</span>
                      </div>
                    </div>
                    <div className="flex items-center gap-2">
                      <label className="text-sm text-gray-600">كمية الإرجاع:</label>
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
            </div>

            {/* Return Summary */}
            <div className="bg-gradient-to-r from-orange-50 to-yellow-50 rounded-lg p-4 border border-orange-200">
              <div className="flex items-center justify-between">
                <div>
                  <p className="text-gray-600 text-sm mb-1">إجمالي المبلغ المسترد</p>
                  <p className="text-2xl font-bold text-[#F59E0B]">
                    {returnModalTotal.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                  </p>
                </div>
                <div className="text-right">
                  <p className="text-gray-600 text-sm mb-1">عدد الأصناف</p>
                  <p className="text-2xl font-bold text-[#F59E0B]">
                    {returnItems.filter(item => item.returnQuantity > 0).length}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <DialogFooter className="gap-2">
            <Button variant="outline" onClick={() => setIsReturnModalOpen(false)}>
              إلغاء
            </Button>
            <Button
              onClick={handleConfirmReturn}
              className="bg-gradient-to-r from-[#F59E0B] to-[#F97316] text-white"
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
