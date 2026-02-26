import { useState } from 'react';
import { 
  Printer, 
  Download,
  TrendingUp,
  Clock,
  AlertTriangle,
  Award,
  Filter,
  Calendar,
  User,
  DollarSign,
  ChevronDown
} from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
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
import { Badge } from '@/shared/components/ui/badge';
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, Cell } from 'recharts';

interface DebtDetail {
  id: string;
  customerName: string;
  totalDebt: number;
  overdueAmount: number;
  lastPaymentDate: string;
  oldestInvoiceAge: number;
}

export default function ReceivablesReports() {
  const [dateRange, setDateRange] = useState('last-30');
  const [debtStatus, setDebtStatus] = useState('all');
  const [selectedCustomer, setSelectedCustomer] = useState('all');

  // Aging Analysis Data for Chart
  const agingData = [
    { range: '0-30 يوم', amount: 45200, color: '#10B981' },
    { range: '31-60 يوم', amount: 28500, color: '#3B82F6' },
    { range: '61-90 يوم', amount: 18300, color: '#F59E0B' },
    { range: '90+ يوم', amount: 12800, color: '#EF4444' },
  ];

  // Debt Details Table Data
  const debtDetails: DebtDetail[] = [
    {
      id: '1',
      customerName: 'شركة المواد الغذائية الكبرى',
      totalDebt: 25400.50,
      overdueAmount: 12800.00,
      lastPaymentDate: '15/10/2025',
      oldestInvoiceAge: 95,
    },
    {
      id: '2',
      customerName: 'محمد علي التجاري',
      totalDebt: 18150.00,
      overdueAmount: 0,
      lastPaymentDate: '28/10/2025',
      oldestInvoiceAge: 22,
    },
    {
      id: '3',
      customerName: 'مؤسسة النور للتموين',
      totalDebt: 15800.75,
      overdueAmount: 8400.50,
      lastPaymentDate: '10/10/2025',
      oldestInvoiceAge: 68,
    },
    {
      id: '4',
      customerName: 'سوبرماركت الفجر',
      totalDebt: 12600.00,
      overdueAmount: 0,
      lastPaymentDate: '30/10/2025',
      oldestInvoiceAge: 18,
    },
    {
      id: '5',
      customerName: 'تجارة الخير الدولية',
      totalDebt: 9850.25,
      overdueAmount: 4200.00,
      lastPaymentDate: '20/10/2025',
      oldestInvoiceAge: 55,
    },
    {
      id: '6',
      customerName: 'شركة الإمداد السريع',
      totalDebt: 8950.00,
      overdueAmount: 0,
      lastPaymentDate: '01/11/2025',
      oldestInvoiceAge: 12,
    },
  ];

  // Calculate KPIs
  const totalOutstandingDebt = debtDetails.reduce((sum, d) => sum + d.totalDebt, 0);
  const averageCollectionPeriod = Math.round(
    debtDetails.reduce((sum, d) => sum + d.oldestInvoiceAge, 0) / debtDetails.length
  );
  const totalOverdue = debtDetails.reduce((sum, d) => sum + d.overdueAmount, 0);
  const overduePercentage = ((totalOverdue / totalOutstandingDebt) * 100).toFixed(1);
  const topPayingCustomer = debtDetails
    .filter(d => d.overdueAmount === 0)
    .sort((a, b) => b.totalDebt - a.totalDebt)[0]?.customerName || 'لا يوجد';

  // Filter data
  const filteredDebts = debtDetails.filter(debt => {
    if (debtStatus === 'overdue' && debt.overdueAmount === 0) return false;
    if (debtStatus === 'not-due' && debt.overdueAmount > 0) return false;
    if (selectedCustomer !== 'all' && debt.id !== selectedCustomer) return false;
    return true;
  });

  // Custom Tooltip for Chart
  const CustomTooltip = ({ active, payload }: any) => {
    if (active && payload && payload.length) {
      return (
        <div className="bg-white p-3 rounded-lg shadow-lg border border-gray-200">
          <p className="text-sm font-semibold text-gray-900">{payload[0].payload.range}</p>
          <p className="text-sm text-gray-600">
            {payload[0].value.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
          </p>
        </div>
      );
    }
    return null;
  };

  return (
    <div className="p-4 md:p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex flex-col lg:flex-row lg:items-start lg:justify-between mb-8 gap-4">
        <div>
          <h1 className="text-[#5B21B6] mb-2 text-right">📈 تقارير الذمم</h1>
          <p className="text-gray-600">
            تحليلات مفصلة لأعمار الديون، التحصيلات، وأداء العملاء
          </p>
        </div>
        <div className="flex gap-2">
          <Button 
            variant="outline"
            className="border-[#5B21B6] text-[#5B21B6] hover:bg-[#5B21B6] hover:text-white"
            onClick={() => alert('🖨️ جاري طباعة التقرير...')}
          >
            <Printer className="w-4 h-4 ml-2" />
            طباعة التقرير
          </Button>
          <Button 
            className="bg-[#10B981] hover:bg-[#059669] text-white"
            onClick={() => alert('📥 جاري تصدير Excel...')}
          >
            <Download className="w-4 h-4 ml-2" />
            تصدير Excel
          </Button>
        </div>
      </div>

      {/* Filter Bar */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-8">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
          {/* Date Range Filter */}
          <div className="space-y-2">
            <label className="text-sm font-medium text-gray-700 block">الفترة الزمنية</label>
            <Select value={dateRange} onValueChange={setDateRange}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <Calendar className="w-4 h-4" />
                  <SelectValue />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="last-30">آخر 30 يوم</SelectItem>
                <SelectItem value="this-month">هذا الشهر</SelectItem>
                <SelectItem value="last-month">الشهر الماضي</SelectItem>
                <SelectItem value="this-quarter">هذا الربع</SelectItem>
                <SelectItem value="this-year">هذا العام</SelectItem>
                <SelectItem value="custom">مخصص</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Debt Status Filter */}
          <div className="space-y-2">
            <label className="text-sm font-medium text-gray-700 block">حالة الدين</label>
            <Select value={debtStatus} onValueChange={setDebtStatus}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <Filter className="w-4 h-4" />
                  <SelectValue />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">الكل</SelectItem>
                <SelectItem value="overdue">متأخر</SelectItem>
                <SelectItem value="not-due">غير مستحق</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Customer Filter */}
          <div className="space-y-2">
            <label className="text-sm font-medium text-gray-700 block">العميل</label>
            <Select value={selectedCustomer} onValueChange={setSelectedCustomer}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <User className="w-4 h-4" />
                  <SelectValue />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع العملاء</SelectItem>
                {debtDetails.map(debt => (
                  <SelectItem key={debt.id} value={debt.id}>
                    {debt.customerName}
                  </SelectItem>
                ))}
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>

      {/* KPI Cards Row */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {/* Card 1: Total Outstanding Debt - Purple */}
        <Card className="bg-gradient-to-br from-indigo-400 to-indigo-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي الديون القائمة</p>
                <h3 className="mb-1">
                  {totalOutstandingDebt.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                </h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <DollarSign className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2: Average Collection Period - Blue */}
        <Card className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">متوسط فترة التحصيل (يوم)</p>
                <h3 className="mb-1">{averageCollectionPeriod}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Clock className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3: Overdue Percentage - Orange */}
        <Card className="bg-gradient-to-br from-orange-400 to-orange-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">نسبة الديون المتأخرة</p>
                <h3 className="mb-1">{overduePercentage}%</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <AlertTriangle className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 4: Top Paying Customer - Green */}
        <Card className="bg-gradient-to-br from-emerald-400 to-emerald-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">أفضل عميل سداداً</p>
                <h3 className="mb-1 text-lg">{topPayingCustomer}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Award className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Main Content - Two Sections */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
        {/* Section 1: Aging Analysis Chart */}
        <Card className="bg-white shadow-sm border border-gray-200">
          <CardHeader className="border-b border-gray-100">
            <CardTitle className="text-right text-gray-900 flex items-center gap-2">
              <TrendingUp className="w-5 h-5 text-[#5B21B6]" />
              تحليل أعمار الديون
            </CardTitle>
          </CardHeader>
          <CardContent className="p-6">
            <ResponsiveContainer width="100%" height={300}>
              <BarChart data={agingData} margin={{ top: 10, right: 10, left: 10, bottom: 30 }}>
                <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
                <XAxis 
                  dataKey="range" 
                  tick={{ fill: '#6B7280', fontSize: 12 }}
                  angle={-15}
                  textAnchor="end"
                  height={60}
                />
                <YAxis 
                  tick={{ fill: '#6B7280', fontSize: 12 }}
                  tickFormatter={(value) => `${(value / 1000).toFixed(0)}k`}
                />
                <Tooltip content={<CustomTooltip />} />
                <Bar dataKey="amount" radius={[8, 8, 0, 0]}>
                  {agingData.map((entry, index) => (
                    <Cell key={`cell-${index}`} fill={entry.color} />
                  ))}
                </Bar>
              </BarChart>
            </ResponsiveContainer>

            {/* Legend */}
            <div className="grid grid-cols-2 gap-3 mt-6">
              {agingData.map((item, index) => (
                <div key={index} className="flex items-center gap-2">
                  <div 
                    className="w-4 h-4 rounded" 
                    style={{ backgroundColor: item.color }}
                  />
                  <span className="text-sm text-gray-700">{item.range}</span>
                </div>
              ))}
            </div>
          </CardContent>
        </Card>

        {/* Section 2: Summary Statistics */}
        <Card className="bg-white shadow-sm border border-gray-200">
          <CardHeader className="border-b border-gray-100">
            <CardTitle className="text-right text-gray-900">ملخص التحليل</CardTitle>
          </CardHeader>
          <CardContent className="p-6">
            <div className="space-y-4">
              {/* Stat 1 */}
              <div className="flex items-center justify-between p-4 bg-green-50 rounded-lg border border-green-200">
                <div>
                  <p className="text-sm text-gray-600 mb-1">ديون حديثة (0-30 يوم)</p>
                  <p className="text-xl font-semibold text-green-700">
                    {agingData[0].amount.toLocaleString('en-US')} ر.س
                  </p>
                </div>
                <div className="w-12 h-12 rounded-full bg-green-200 flex items-center justify-center">
                  <TrendingUp className="w-6 h-6 text-green-700" />
                </div>
              </div>

              {/* Stat 2 */}
              <div className="flex items-center justify-between p-4 bg-blue-50 rounded-lg border border-blue-200">
                <div>
                  <p className="text-sm text-gray-600 mb-1">ديون متوسطة (31-60 يوم)</p>
                  <p className="text-xl font-semibold text-blue-700">
                    {agingData[1].amount.toLocaleString('en-US')} ر.س
                  </p>
                </div>
                <div className="w-12 h-12 rounded-full bg-blue-200 flex items-center justify-center">
                  <Clock className="w-6 h-6 text-blue-700" />
                </div>
              </div>

              {/* Stat 3 */}
              <div className="flex items-center justify-between p-4 bg-orange-50 rounded-lg border border-orange-200">
                <div>
                  <p className="text-sm text-gray-600 mb-1">ديون قديمة (61-90 يوم)</p>
                  <p className="text-xl font-semibold text-orange-700">
                    {agingData[2].amount.toLocaleString('en-US')} ر.س
                  </p>
                </div>
                <div className="w-12 h-12 rounded-full bg-orange-200 flex items-center justify-center">
                  <AlertTriangle className="w-6 h-6 text-orange-700" />
                </div>
              </div>

              {/* Stat 4 */}
              <div className="flex items-center justify-between p-4 bg-red-50 rounded-lg border border-red-200">
                <div>
                  <p className="text-sm text-gray-600 mb-1">ديون متأخرة جداً (90+ يوم)</p>
                  <p className="text-xl font-semibold text-red-700">
                    {agingData[3].amount.toLocaleString('en-US')} ر.س
                  </p>
                </div>
                <div className="w-12 h-12 rounded-full bg-red-200 flex items-center justify-center">
                  <AlertTriangle className="w-6 h-6 text-red-700" />
                </div>
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Debt Details Table */}
      <Card className="bg-white shadow-sm border border-gray-200">
        <CardHeader className="border-b border-gray-100">
          <CardTitle className="text-right text-gray-900">جدول تفاصيل الديون</CardTitle>
        </CardHeader>
        <CardContent className="p-0">
          {/* Desktop Table View */}
          <div className="hidden md:block overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-gradient-to-r from-purple-50 to-blue-50 border-b border-gray-200">
                  <TableHead className="text-right text-gray-700 font-semibold">اسم العميل</TableHead>
                  <TableHead className="text-right text-gray-700 font-semibold">إجمالي الدين</TableHead>
                  <TableHead className="text-right text-gray-700 font-semibold">المبلغ المتأخر</TableHead>
                  <TableHead className="text-right text-gray-700 font-semibold">آخر تاريخ سداد</TableHead>
                  <TableHead className="text-right text-gray-700 font-semibold">عمر أقدم فاتورة (يوم)</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredDebts.length === 0 ? (
                  <TableRow>
                    <TableCell colSpan={5} className="text-center py-8 text-gray-500">
                      لا توجد بيانات مطابقة للفلاتر المحددة
                    </TableCell>
                  </TableRow>
                ) : (
                  filteredDebts.map((debt) => (
                    <TableRow 
                      key={debt.id}
                      className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                    >
                      <TableCell>
                        <div className="flex items-center gap-3">
                          <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white">
                            <User className="w-5 h-5" />
                          </div>
                          <span className="font-medium text-gray-900">{debt.customerName}</span>
                        </div>
                      </TableCell>
                      <TableCell>
                        <span className="font-semibold text-gray-900">
                          {debt.totalDebt.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                        </span>
                      </TableCell>
                      <TableCell>
                        {debt.overdueAmount > 0 ? (
                          <Badge className="bg-red-100 text-red-800 border-red-300 border">
                            {debt.overdueAmount.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                          </Badge>
                        ) : (
                          <Badge className="bg-green-100 text-green-800 border-green-300 border">
                            لا يوجد
                          </Badge>
                        )}
                      </TableCell>
                      <TableCell>
                        <div className="flex items-center gap-2 text-gray-700">
                          <Calendar className="w-4 h-4 text-gray-400" />
                          {debt.lastPaymentDate}
                        </div>
                      </TableCell>
                      <TableCell>
                        <Badge 
                          className={`border ${
                            debt.oldestInvoiceAge > 90 
                              ? 'bg-red-100 text-red-800 border-red-300'
                              : debt.oldestInvoiceAge > 60
                              ? 'bg-orange-100 text-orange-800 border-orange-300'
                              : debt.oldestInvoiceAge > 30
                              ? 'bg-blue-100 text-blue-800 border-blue-300'
                              : 'bg-green-100 text-green-800 border-green-300'
                          }`}
                        >
                          {debt.oldestInvoiceAge} يوم
                        </Badge>
                      </TableCell>
                    </TableRow>
                  ))
                )}
              </TableBody>
            </Table>
          </div>

          {/* Mobile Card View */}
          <div className="md:hidden p-4 space-y-4">
            {filteredDebts.length === 0 ? (
              <div className="text-center py-8 text-gray-500">
                لا توجد بيانات مطابقة للفلاتر المحددة
              </div>
            ) : (
              filteredDebts.map((debt) => (
                <div
                  key={debt.id}
                  className="bg-gray-50 rounded-lg p-4 border border-gray-200"
                >
                  {/* Customer Name */}
                  <div className="flex items-center gap-3 mb-3 pb-3 border-b border-gray-200">
                    <div className="w-12 h-12 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center flex-shrink-0">
                      <User className="w-5 h-5 text-white" />
                    </div>
                    <span className="font-semibold text-gray-900">{debt.customerName}</span>
                  </div>

                  {/* Details */}
                  <div className="space-y-2">
                    <div className="flex items-center justify-between text-sm">
                      <span className="text-gray-500">إجمالي الدين:</span>
                      <span className="font-semibold text-gray-900">
                        {debt.totalDebt.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                      </span>
                    </div>
                    <div className="flex items-center justify-between text-sm">
                      <span className="text-gray-500">المبلغ المتأخر:</span>
                      {debt.overdueAmount > 0 ? (
                        <Badge className="bg-red-100 text-red-800 border-red-300 border text-xs">
                          {debt.overdueAmount.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                        </Badge>
                      ) : (
                        <Badge className="bg-green-100 text-green-800 border-green-300 border text-xs">
                          لا يوجد
                        </Badge>
                      )}
                    </div>
                    <div className="flex items-center justify-between text-sm">
                      <span className="text-gray-500">آخر تاريخ سداد:</span>
                      <div className="flex items-center gap-1 text-gray-700">
                        <Calendar className="w-4 h-4 text-gray-400" />
                        <span>{debt.lastPaymentDate}</span>
                      </div>
                    </div>
                    <div className="flex items-center justify-between text-sm">
                      <span className="text-gray-500">عمر أقدم فاتورة:</span>
                      <Badge 
                        className={`border text-xs ${
                          debt.oldestInvoiceAge > 90 
                            ? 'bg-red-100 text-red-800 border-red-300'
                            : debt.oldestInvoiceAge > 60
                            ? 'bg-orange-100 text-orange-800 border-orange-300'
                            : debt.oldestInvoiceAge > 30
                            ? 'bg-blue-100 text-blue-800 border-blue-300'
                            : 'bg-green-100 text-green-800 border-green-300'
                        }`}
                      >
                        {debt.oldestInvoiceAge} يوم
                      </Badge>
                    </div>
                  </div>
                </div>
              ))
            )}
          </div>
        </CardContent>
      </Card>
    </div>
  );
}

