import { useState } from 'react';
import { Printer, Calendar, User } from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';

export default function EndOfDayReport() {
  const [selectedDate, setSelectedDate] = useState('2025-11-05');
  const [selectedBranch, setSelectedBranch] = useState('main');
  const [selectedCashier, setSelectedCashier] = useState('cashier1');

  // Report data
  const reportData = {
    date: '05/11/2025',
    cashier: 'محمد عبدالله',
    branch: 'الفرع الرئيسي',

    // Sales summary
    totalSalesWithTax: 45780.50,
    totalTaxCollected: 5973.47,
    invoiceCount: 127,
    averageInvoice: 360.47,

    // Payment breakdown
    cashSales: 28450.00,
    cardSales: 15230.50,
    creditSales: 2100.00,

    // Returns summary
    totalReturns: 1250.00,
    returnCount: 5,

    // Net revenue
    netSales: 44530.50,
    expectedCash: 27200.00,
  };

  const handlePrintAndClose = () => {
    if (window.confirm('هل أنت متأكد من طباعة وإغلاق اليوم؟ لن تتمكن من التعديل بعد ذلك.')) {
      window.print();
      // In a real app, this would also close the day in the backend
    }
  };

  const formatCurrency = (value: number) => {
    return value.toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  };

  return (
    <div className="p-8">
      {/* Header */}
      <div className="mb-8 flex items-center justify-between">
        <div>
          <h1 className="text-gray-900 mb-2">ملخص نهاية اليوم</h1>
          <p className="text-gray-600">
            تقرير Z-Report لإغلاق اليوم المحاسبي ومراجعة كافة العمليات
          </p>
        </div>
        <Button
          onClick={handlePrintAndClose}
          className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white gap-2"
        >
          <Printer className="w-5 h-5" />
          طباعة وإغلاق اليوم
        </Button>
      </div>

      {/* Filter Bar */}
      <div className="bg-white rounded-lg border border-gray-200 p-6 mb-8">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
          {/* Date Picker */}
          <div className="space-y-2">
            <label className="text-sm text-gray-700">اختر التاريخ</label>
            <div className="relative">
              <input
                type="date"
                value={selectedDate}
                onChange={(e) => setSelectedDate(e.target.value)}
                className="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent"
              />
              <Calendar className="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none" />
            </div>
          </div>

          {/* Branch Selector */}
          <div className="space-y-2">
            <label className="text-sm text-gray-700">اختر الفرع</label>
            <Select value={selectedBranch} onValueChange={setSelectedBranch}>
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="main">الفرع الرئيسي</SelectItem>
                <SelectItem value="olaya">فرع العليا</SelectItem>
                <SelectItem value="jeddah">فرع جدة</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Cashier Selector */}
          <div className="space-y-2">
            <label className="text-sm text-gray-700">اختر الكاشير/الصندوق</label>
            <Select value={selectedCashier} onValueChange={setSelectedCashier}>
              <SelectTrigger>
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="cashier1">محمد عبدالله - صندوق 1</SelectItem>
                <SelectItem value="cashier2">أحمد خالد - صندوق 2</SelectItem>
                <SelectItem value="cashier3">فاطمة علي - صندوق 3</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>

      {/* Report Content Panel */}
      <div className="max-w-3xl mx-auto">
        <div className="bg-white rounded-lg border-2 border-gray-300 shadow-lg overflow-hidden">
          {/* Panel Header */}
          <div className="bg-gradient-to-l from-[#5B21B6] to-[#7C3AED] text-white p-8 text-center">
            <div className="mb-4">
              <h2 className="text-2xl mb-2">ملخص نهاية اليوم</h2>
              <div className="h-px bg-purple-300 w-32 mx-auto"></div>
            </div>
            <div className="space-y-2 text-sm">
              <div className="flex items-center justify-center gap-2">
                <Calendar className="w-4 h-4" />
                <span>التاريخ: {reportData.date}</span>
              </div>
              <div className="flex items-center justify-center gap-2">
                <User className="w-4 h-4" />
                <span>الكاشير: {reportData.cashier}</span>
              </div>
              <div>
                <span>الفرع: {reportData.branch}</span>
              </div>
            </div>
          </div>

          {/* Report Body */}
          <div className="p-8 space-y-6">
            {/* Section 1: Sales Summary */}
            <div className="border-b-2 border-dashed border-gray-300 pb-6">
              <h3 className="text-lg text-gray-900 mb-4 flex items-center gap-2">
                <span className="inline-block w-2 h-6 bg-[#5B21B6] rounded"></span>
                ملخص المبيعات
              </h3>
              <div className="space-y-3">
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">إجمالي المبيعات (شامل الضريبة)</span>
                  <span className="text-gray-900">{formatCurrency(reportData.totalSalesWithTax)} ر.س</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">إجمالي الضريبة المحصلة (15%)</span>
                  <span className="text-gray-900">{formatCurrency(reportData.totalTaxCollected)} ر.س</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">عدد فواتير البيع</span>
                  <span className="text-gray-900">{reportData.invoiceCount.toLocaleString('en-US')}</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">متوسط قيمة الفاتورة</span>
                  <span className="text-gray-900">{formatCurrency(reportData.averageInvoice)} ر.س</span>
                </div>
              </div>
            </div>

            {/* Section 2: Payment Breakdown */}
            <div className="border-b-2 border-dashed border-gray-300 pb-6">
              <h3 className="text-lg text-gray-900 mb-4 flex items-center gap-2">
                <span className="inline-block w-2 h-6 bg-[#10B981] rounded"></span>
                تفصيل المدفوعات
              </h3>
              <div className="space-y-3">
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">المبيعات النقدية</span>
                  <span className="text-gray-900">{formatCurrency(reportData.cashSales)} ر.س</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">مبيعات الشبكة (مدى)</span>
                  <span className="text-gray-900">{formatCurrency(reportData.cardSales)} ر.س</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">المبيعات الآجلة</span>
                  <span className="text-gray-900">{formatCurrency(reportData.creditSales)} ر.س</span>
                </div>
                <div className="flex justify-between items-center pt-3 border-t border-gray-200">
                  <span className="text-gray-900">الإجمالي</span>
                  <span className="text-gray-900">
                    {formatCurrency(reportData.cashSales + reportData.cardSales + reportData.creditSales)} ر.س
                  </span>
                </div>
              </div>
            </div>

            {/* Section 3: Returns Summary */}
            <div className="border-b-2 border-dashed border-gray-300 pb-6">
              <h3 className="text-lg text-gray-900 mb-4 flex items-center gap-2">
                <span className="inline-block w-2 h-6 bg-[#F59E0B] rounded"></span>
                ملخص المرتجعات
              </h3>
              <div className="space-y-3">
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">إجمالي المرتجعات</span>
                  <span className="text-red-600">-{formatCurrency(reportData.totalReturns)} ر.س</span>
                </div>
                <div className="flex justify-between items-center">
                  <span className="text-gray-700">عدد فواتير المرتجعات</span>
                  <span className="text-gray-900">{reportData.returnCount.toLocaleString('en-US')}</span>
                </div>
              </div>
            </div>

            {/* Section 4: Net Revenue */}
            <div className="bg-gradient-to-l from-purple-50 to-green-50 rounded-lg p-6">
              <h3 className="text-lg text-gray-900 mb-4 flex items-center gap-2">
                <span className="inline-block w-2 h-6 bg-[#10B981] rounded"></span>
                صافي الإيرادات
              </h3>
              <div className="space-y-4">
                <div className="flex justify-between items-center">
                  <span className="text-gray-900">صافي المبيعات (المبيعات - المرتجعات)</span>
                  <span className="text-2xl text-[#10B981]">
                    {formatCurrency(reportData.netSales)} ر.س
                  </span>
                </div>
                <div className="h-px bg-gray-300"></div>
                <div className="flex justify-between items-center">
                  <span className="text-gray-900">صافي النقد المتوقع في الصندوق</span>
                  <span className="text-2xl text-[#5B21B6]">
                    {formatCurrency(reportData.expectedCash)} ر.س
                  </span>
                </div>
              </div>
            </div>
          </div>

          {/* Footer */}
          <div className="bg-gray-100 p-6 text-center text-sm text-gray-600 border-t-2 border-dashed border-gray-300">
            <p className="mb-2">
              تم إنشاء التقرير في{' '}
              {new Date().toLocaleDateString('ar-SA', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
              })}{' '}
              - الساعة{' '}
              {new Date().toLocaleTimeString('ar-SA', {
                hour: '2-digit',
                minute: '2-digit',
              })}
            </p>
            <p className="text-xs text-gray-500">
              نظام إدارة السوبرماركت - Z-Report
            </p>
          </div>
        </div>

        {/* Instructions */}
        <div className="mt-6 bg-blue-50 border border-blue-200 rounded-lg p-4">
          <p className="text-sm text-blue-900">
            <strong>تعليمات مهمة:</strong> بعد الطباعة والإغلاق، لن تتمكن من تعديل أي عمليات في هذا اليوم. تأكد من مراجعة جميع البيانات قبل الإغلاق النهائي.
          </p>
        </div>
      </div>
    </div>
  );
}