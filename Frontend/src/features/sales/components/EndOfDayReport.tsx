import { useState, useEffect } from 'react';
import { Printer, Calendar, User, DollarSign, TrendingUp, CreditCard, Receipt, Building2 } from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { ActionButton } from '@/shared/components/layout/SubHeaderPresets';

export default function EndOfDayReport() {
  const { setConfig, resetConfig } = useSubHeader();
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

  // ✅ SubHeader Configuration
  useEffect(() => {
    setConfig({
      title: 'ملخص نهاية اليوم',
      icon: '📊',
      description: 'تقرير Z-Report لإغلاق اليوم المحاسبي',
      visible: true,
      actions: (
        <>
          {/* Date Picker */}
          <div className="flex items-center gap-2 bg-white rounded-lg border border-gray-200 px-3 py-1.5">
            <Calendar className="w-4 h-4 text-gray-400" />
            <input
              type="date"
              value={selectedDate}
              onChange={(e) => setSelectedDate(e.target.value)}
              className="border-0 bg-transparent text-sm focus:outline-none"
            />
          </div>

          {/* Branch Selector */}
          <Select value={selectedBranch} onValueChange={setSelectedBranch}>
            <SelectTrigger className="w-40 h-9 bg-white border-gray-200">
              <Building2 className="w-4 h-4 ml-2 text-gray-400" />
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="main">الفرع الرئيسي</SelectItem>
              <SelectItem value="olaya">فرع العليا</SelectItem>
              <SelectItem value="jeddah">فرع جدة</SelectItem>
            </SelectContent>
          </Select>

          {/* Cashier Selector */}
          <Select value={selectedCashier} onValueChange={setSelectedCashier}>
            <SelectTrigger className="w-48 h-9 bg-white border-gray-200">
              <User className="w-4 h-4 ml-2 text-gray-400" />
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="cashier1">محمد عبدالله - صندوق 1</SelectItem>
              <SelectItem value="cashier2">أحمد خالد - صندوق 2</SelectItem>
              <SelectItem value="cashier3">فاطمة علي - صندوق 3</SelectItem>
            </SelectContent>
          </Select>

          <ActionButton
            label="طباعة وإغلاق"
            onClick={handlePrintAndClose}
            icon="print"
            variant="primary"
          />
        </>
      ),
    });

    return () => resetConfig();
  }, [selectedDate, selectedBranch, selectedCashier]);

  const handlePrintAndClose = () => {
    if (window.confirm('هل أنت متأكد من طباعة وإغلاق اليوم؟ لن تتمكن من التعديل بعد ذلك.')) {
      window.print();
    }
  };

  const formatCurrency = (value: number) => {
    return value.toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  };

  return (
    <div dir="rtl">
      {/* ✅ StatsCards - 4 بطاقات رئيسية */}
      <div className="flex flex-wrap gap-4 mb-6">
        <StatsCard
          title="إجمالي المبيعات"
          value={`${formatCurrency(reportData.totalSalesWithTax)} ر.س`}
          icon={TrendingUp}
          color="blue"
        />
        <StatsCard
          title="عدد الفواتير"
          value={reportData.invoiceCount.toString()}
          icon={Receipt}
          color="indigo"
        />
        <StatsCard
          title="صافي المبيعات"
          value={`${formatCurrency(reportData.netSales)} ر.س`}
          icon={DollarSign}
          color="emerald"
        />
        <StatsCard
          title="النقد المتوقع"
          value={`${formatCurrency(reportData.expectedCash)} ر.س`}
          icon={CreditCard}
          color="purple"
        />
      </div>

      {/* Report Content Panel */}
      <div className="max-w-4xl mx-auto">
        <div className="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
          {/* Panel Header */}
          <div className="bg-gradient-to-l from-[#5B21B6] to-[#7C3AED] text-white p-8 text-center">
            <div className="mb-4">
              <h2 className="text-2xl font-bold mb-2">ملخص نهاية اليوم</h2>
              <div className="h-px bg-purple-300/50 w-32 mx-auto"></div>
            </div>
            <div className="flex flex-wrap justify-center gap-6 text-sm">
              <div className="flex items-center gap-2">
                <Calendar className="w-4 h-4" />
                <span>التاريخ: {reportData.date}</span>
              </div>
              <div className="flex items-center gap-2">
                <User className="w-4 h-4" />
                <span>الكاشير: {reportData.cashier}</span>
              </div>
              <div className="flex items-center gap-2">
                <Building2 className="w-4 h-4" />
                <span>الفرع: {reportData.branch}</span>
              </div>
            </div>
          </div>

          {/* Report Body */}
          <div className="p-6 lg:p-8 space-y-6">
            {/* Section 1: Sales Summary */}
            <div className="border-b-2 border-dashed border-gray-200 pb-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <span className="inline-block w-1.5 h-6 bg-[#5B21B6] rounded-full"></span>
                ملخص المبيعات
              </h3>
              <div className="grid gap-3">
                <div className="flex justify-between items-center py-2 px-4 bg-gray-50 rounded-lg">
                  <span className="text-gray-700">إجمالي المبيعات (شامل الضريبة)</span>
                  <span className="font-semibold text-gray-900">{formatCurrency(reportData.totalSalesWithTax)} ر.س</span>
                </div>
                <div className="flex justify-between items-center py-2 px-4 bg-gray-50 rounded-lg">
                  <span className="text-gray-700">إجمالي الضريبة المحصلة (15%)</span>
                  <span className="font-semibold text-gray-900">{formatCurrency(reportData.totalTaxCollected)} ر.س</span>
                </div>
                <div className="flex justify-between items-center py-2 px-4 bg-gray-50 rounded-lg">
                  <span className="text-gray-700">عدد فواتير البيع</span>
                  <span className="font-semibold text-gray-900">{reportData.invoiceCount}</span>
                </div>
                <div className="flex justify-between items-center py-2 px-4 bg-gray-50 rounded-lg">
                  <span className="text-gray-700">متوسط قيمة الفاتورة</span>
                  <span className="font-semibold text-gray-900">{formatCurrency(reportData.averageInvoice)} ر.س</span>
                </div>
              </div>
            </div>

            {/* Section 2: Payment Breakdown */}
            <div className="border-b-2 border-dashed border-gray-200 pb-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <span className="inline-block w-1.5 h-6 bg-[#10B981] rounded-full"></span>
                تفصيل المدفوعات
              </h3>
              <div className="grid gap-3">
                <div className="flex justify-between items-center py-2 px-4 bg-green-50 rounded-lg">
                  <span className="text-gray-700">💵 المبيعات النقدية</span>
                  <span className="font-semibold text-green-700">{formatCurrency(reportData.cashSales)} ر.س</span>
                </div>
                <div className="flex justify-between items-center py-2 px-4 bg-blue-50 rounded-lg">
                  <span className="text-gray-700">💳 مبيعات الشبكة (مدى)</span>
                  <span className="font-semibold text-blue-700">{formatCurrency(reportData.cardSales)} ر.س</span>
                </div>
                <div className="flex justify-between items-center py-2 px-4 bg-orange-50 rounded-lg">
                  <span className="text-gray-700">📋 المبيعات الآجلة</span>
                  <span className="font-semibold text-orange-700">{formatCurrency(reportData.creditSales)} ر.س</span>
                </div>
                <div className="flex justify-between items-center py-3 px-4 bg-gray-100 rounded-lg border border-gray-200">
                  <span className="font-semibold text-gray-900">الإجمالي</span>
                  <span className="font-bold text-gray-900">
                    {formatCurrency(reportData.cashSales + reportData.cardSales + reportData.creditSales)} ر.س
                  </span>
                </div>
              </div>
            </div>

            {/* Section 3: Returns Summary */}
            <div className="border-b-2 border-dashed border-gray-200 pb-6">
              <h3 className="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <span className="inline-block w-1.5 h-6 bg-[#F59E0B] rounded-full"></span>
                ملخص المرتجعات
              </h3>
              <div className="grid gap-3">
                <div className="flex justify-between items-center py-2 px-4 bg-red-50 rounded-lg">
                  <span className="text-gray-700">إجمالي المرتجعات</span>
                  <span className="font-semibold text-red-600">-{formatCurrency(reportData.totalReturns)} ر.س</span>
                </div>
                <div className="flex justify-between items-center py-2 px-4 bg-gray-50 rounded-lg">
                  <span className="text-gray-700">عدد فواتير المرتجعات</span>
                  <span className="font-semibold text-gray-900">{reportData.returnCount}</span>
                </div>
              </div>
            </div>

            {/* Section 4: Net Revenue - Highlighted */}
            <div className="bg-gradient-to-r from-purple-50 via-green-50 to-blue-50 rounded-xl p-6 border border-purple-100">
              <h3 className="text-lg font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <span className="inline-block w-1.5 h-6 bg-gradient-to-b from-[#5B21B6] to-[#10B981] rounded-full"></span>
                صافي الإيرادات
              </h3>
              <div className="grid md:grid-cols-2 gap-6">
                <div className="text-center p-4 bg-white/70 rounded-lg">
                  <p className="text-gray-600 text-sm mb-2">صافي المبيعات</p>
                  <p className="text-3xl font-bold text-[#10B981]">
                    {formatCurrency(reportData.netSales)} ر.س
                  </p>
                </div>
                <div className="text-center p-4 bg-white/70 rounded-lg">
                  <p className="text-gray-600 text-sm mb-2">النقد المتوقع في الصندوق</p>
                  <p className="text-3xl font-bold text-[#5B21B6]">
                    {formatCurrency(reportData.expectedCash)} ر.س
                  </p>
                </div>
              </div>
            </div>
          </div>

          {/* Footer */}
          <div className="bg-gray-50 p-6 text-center text-sm text-gray-600 border-t border-gray-200">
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
        <div className="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-4">
          <p className="text-sm text-blue-900">
            <strong>⚠️ تعليمات مهمة:</strong> بعد الطباعة والإغلاق، لن تتمكن من تعديل أي عمليات في هذا اليوم. تأكد من مراجعة جميع البيانات قبل الإغلاق النهائي.
          </p>
        </div>
      </div>
    </div>
  );
}
