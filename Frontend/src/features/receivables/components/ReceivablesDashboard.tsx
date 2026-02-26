import { useState } from 'react';
import { 
  Plus, 
  Users, 
  Clock, 
  TrendingUp, 
  CalendarDays,
  ArrowUpRight,
  DollarSign,
  CreditCard,
  Wallet,
  Building2,
  BarChart3
} from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent } from '@/shared/components/ui/card';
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
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';
import { BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, ResponsiveContainer, Cell } from 'recharts';

interface RecentCollection {
  id: string;
  customerName: string;
  amount: number;
  date: string;
  paymentMethod: string;
}

interface TopDebtor {
  name: string;
  amount: number;
}

export default function ReceivablesDashboard() {
  const [isPaymentModalOpen, setIsPaymentModalOpen] = useState(false);
  const [selectedCustomer, setSelectedCustomer] = useState('');
  const [paymentAmount, setPaymentAmount] = useState('');
  const [paymentMethod, setPaymentMethod] = useState('');

  // KPI Data
  const totalReceivables = 120500.75;
  const overdueDebts = 38811.00;
  const recentCollections = 85200.00;
  const averageDebtAge = 45;

  // Debt Aging Data for Chart
  const debtAgingData = [
    { period: '0-30 يوم', amount: 45000, color: '#10B981' }, // Green
    { period: '31-60 يوم', amount: 28500, color: '#F59E0B' }, // Orange
    { period: '61-90 يوم', amount: 18200, color: '#EF4444' }, // Red
    { period: '+90 يوم', amount: 28800.75, color: '#DC2626' }, // Dark Red
  ];

  // Top 5 Debtors
  const topDebtors: TopDebtor[] = [
    { name: 'شركة المواد الغذائية الكبرى', amount: 25400 },
    { name: 'محمد علي التجاري', amount: 18150 },
    { name: 'مؤسسة النور للتموين', amount: 15800 },
    { name: 'سوبرماركت الفجر', amount: 12650 },
    { name: 'شركة البركة التجارية', amount: 9420 },
  ];

  // Recent Collections
  const recentCollectionsData: RecentCollection[] = [
    {
      id: '1',
      customerName: 'أحمد السعيد',
      amount: 5420.50,
      date: '01/11/2025',
      paymentMethod: 'تحويل بنكي',
    },
    {
      id: '2',
      customerName: 'شركة النور التجارية',
      amount: 12850.00,
      date: '31/10/2025',
      paymentMethod: 'شيك',
    },
    {
      id: '3',
      customerName: 'مؤسسة الفجر',
      amount: 8975.00,
      date: '30/10/2025',
      paymentMethod: 'نقدي',
    },
    {
      id: '4',
      customerName: 'سارة الأحمد',
      amount: 4560.25,
      date: '29/10/2025',
      paymentMethod: 'تحويل بنكي',
    },
    {
      id: '5',
      customerName: 'شركة البركة للمواد الغذائية',
      amount: 18200.00,
      date: '28/10/2025',
      paymentMethod: 'شيك',
    },
    {
      id: '6',
      customerName: 'محمد الخطيب',
      amount: 3250.00,
      date: '27/10/2025',
      paymentMethod: 'نقدي',
    },
    {
      id: '7',
      customerName: 'مكتبة الهدى',
      amount: 6890.00,
      date: '26/10/2025',
      paymentMethod: 'تحويل بنكي',
    },
  ];

  // Custom Tooltip for Chart
  const CustomTooltip = ({ active, payload }: any) => {
    if (active && payload && payload.length) {
      return (
        <div className="bg-white p-3 rounded-lg shadow-lg border border-gray-200">
          <p className="text-sm font-semibold text-gray-900">{payload[0].payload.period}</p>
          <p className="text-sm text-gray-600">
            المبلغ: <span className="font-bold text-[#5B21B6]">
              {payload[0].value.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
            </span>
          </p>
        </div>
      );
    }
    return null;
  };

  // Handle Payment Submission
  const handlePaymentSubmit = () => {
    if (selectedCustomer && paymentAmount && paymentMethod) {
      alert(`✅ تم تسجيل الدفعة بنجاح!\nالعميل: ${selectedCustomer}\nالمبلغ: ${paymentAmount} ر.س\nطريقة الدفع: ${paymentMethod}`);
      setIsPaymentModalOpen(false);
      setSelectedCustomer('');
      setPaymentAmount('');
      setPaymentMethod('');
    }
  };

  // Get payment method icon
  const getPaymentMethodIcon = (method: string) => {
    switch (method) {
      case 'نقدي':
        return <Wallet className="w-4 h-4" />;
      case 'شيك':
        return <CreditCard className="w-4 h-4" />;
      case 'تحويل بنكي':
        return <Building2 className="w-4 h-4" />;
      default:
        return <DollarSign className="w-4 h-4" />;
    }
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex items-start justify-between mb-8">
        <div>
          <h1 className="text-[#5B21B6] mb-2 text-right">📊 لوحة تحكم الذمم</h1>
          <p className="text-gray-600">نظرة شاملة على صحة الذمم المالية وأعمار الديون</p>
        </div>
        <Button 
          onClick={() => setIsPaymentModalOpen(true)}
          className="bg-[#10B981] hover:bg-[#059669] text-white"
        >
          <Plus className="w-4 h-4 ml-2" />
          تسجيل دفعة جديدة
        </Button>
      </div>

      {/* KPI Cards Row */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {/* Card 1: Total Receivables - Blue */}
        <Card className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي الذمم المدينة</p>
                <h3 className="mb-1">{totalReceivables.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <DollarSign className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2: Overdue Debts - Red */}
        <Card className="bg-gradient-to-br from-red-500 to-red-600 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">ديون متأخرة</p>
                <h3 className="mb-1">{overdueDebts.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Clock className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3: Recent Collections - Green */}
        <Card className="bg-gradient-to-br from-emerald-400 to-emerald-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">التحصيلات (آخر 30 يوم)</p>
                <h3 className="mb-1">{recentCollections.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <TrendingUp className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 4: Average Debt Age - Orange */}
        <Card className="bg-gradient-to-br from-orange-400 to-orange-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">متوسط عمر الدين</p>
                <h3 className="mb-1">{averageDebtAge} يوم</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <CalendarDays className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Main Content: Chart and Top Debtors */}
      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {/* Debt Aging Chart - Takes 2 columns */}
        <div className="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div className="mb-4">
            <h2 className="text-lg font-semibold text-gray-900 flex items-center gap-2">
              <BarChart3 className="w-5 h-5 text-[#5B21B6]" />
              تحليل أعمار الديون
            </h2>
            <p className="text-sm text-gray-600 mt-1">توزيع الذمم حسب فترات العمر</p>
          </div>
          <div className="h-80">
            <ResponsiveContainer width="100%" height="100%">
              <BarChart data={debtAgingData} margin={{ top: 20, right: 30, left: 20, bottom: 5 }}>
                <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
                <XAxis 
                  dataKey="period" 
                  tick={{ fill: '#6b7280', fontSize: 12 }}
                  axisLine={{ stroke: '#e5e7eb' }}
                />
                <YAxis 
                  tick={{ fill: '#6b7280', fontSize: 12 }}
                  axisLine={{ stroke: '#e5e7eb' }}
                  tickFormatter={(value) => `${(value / 1000).toFixed(0)}K`}
                />
                <Tooltip content={<CustomTooltip />} cursor={{ fill: 'rgba(91, 33, 182, 0.05)' }} />
                <Bar dataKey="amount" radius={[8, 8, 0, 0]} barSize={60}>
                  {debtAgingData.map((entry, index) => (
                    <Cell key={`cell-${index}`} fill={entry.color} />
                  ))}
                </Bar>
              </BarChart>
            </ResponsiveContainer>
          </div>
        </div>

        {/* Top Debtors List - Takes 1 column */}
        <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
          <div className="mb-4">
            <h2 className="text-lg font-semibold text-gray-900 flex items-center gap-2">
              <ArrowUpRight className="w-5 h-5 text-[#5B21B6]" />
              قائمة أكبر 5 مدينين
            </h2>
            <p className="text-sm text-gray-600 mt-1">العملاء ذوو الديون الأعلى</p>
          </div>
          <div className="space-y-3">
            {topDebtors.map((debtor, index) => (
              <div 
                key={index}
                className="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-transparent rounded-lg border border-purple-100 hover:shadow-md transition-shadow"
              >
                <div className="flex items-center gap-3">
                  <div className="w-8 h-8 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white text-sm font-bold">
                    {index + 1}
                  </div>
                  <div>
                    <p className="text-sm font-semibold text-gray-900">{debtor.name}</p>
                  </div>
                </div>
                <div className="text-left">
                  <p className="text-sm font-bold text-[#EF4444]">
                    {debtor.amount.toLocaleString('en-US')} ر.س
                  </p>
                </div>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* Recent Collections Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-green-50 to-blue-50">
          <h2 className="text-lg font-semibold text-gray-900">آخر الدفعات المستلمة</h2>
          <p className="text-sm text-gray-600">سجل التحصيلات الأخيرة من العملاء</p>
        </div>
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <TableHead className="text-right text-gray-700">العميل</TableHead>
                <TableHead className="text-right text-gray-700">المبلغ المحصّل</TableHead>
                <TableHead className="text-right text-gray-700">تاريخ التحصيل</TableHead>
                <TableHead className="text-right text-gray-700">طريقة الدفع</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {recentCollectionsData.map((collection) => (
                <TableRow 
                  key={collection.id}
                  className="hover:bg-gradient-to-r hover:from-green-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                >
                  <TableCell className="font-medium text-gray-900">
                    {collection.customerName}
                  </TableCell>
                  <TableCell>
                    <span className="font-semibold text-[#10B981]">
                      {collection.amount.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                    </span>
                  </TableCell>
                  <TableCell className="text-gray-700">
                    <div className="flex items-center gap-2">
                      <CalendarDays className="w-4 h-4 text-gray-400" />
                      {collection.date}
                    </div>
                  </TableCell>
                  <TableCell>
                    <div className="flex items-center gap-2">
                      <div className="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-50 to-blue-50 flex items-center justify-center text-[#5B21B6]">
                        {getPaymentMethodIcon(collection.paymentMethod)}
                      </div>
                      <span className="text-sm text-gray-700">{collection.paymentMethod}</span>
                    </div>
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        </div>
      </div>

      {/* Payment Registration Modal */}
      <Dialog open={isPaymentModalOpen} onOpenChange={setIsPaymentModalOpen}>
        <DialogContent className="max-w-md" dir="rtl">
          <DialogHeader>
            <DialogTitle className="text-xl text-[#5B21B6] flex items-center gap-2">
              <Plus className="w-6 h-6" />
              تسجيل دفعة جديدة
            </DialogTitle>
            <DialogDescription>
              قم بإدخال تفاصيل الدفعة المستلمة من العميل
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-4 mt-4">
            {/* Customer Selection */}
            <div className="space-y-2">
              <Label htmlFor="customer">العميل</Label>
              <Select value={selectedCustomer} onValueChange={setSelectedCustomer}>
                <SelectTrigger id="customer">
                  <SelectValue placeholder="اختر العميل" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="شركة المواد الغذائية الكبرى">شركة المواد الغذائية الكبرى</SelectItem>
                  <SelectItem value="محمد علي التجاري">محمد علي التجاري</SelectItem>
                  <SelectItem value="مؤسسة النور للتموين">مؤسسة النور للتموين</SelectItem>
                  <SelectItem value="سوبرماركت الفجر">سوبرماركت الفجر</SelectItem>
                  <SelectItem value="شركة البركة التجارية">شركة البركة التجارية</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Amount Input */}
            <div className="space-y-2">
              <Label htmlFor="amount">المبلغ المحصّل (ريال سعودي)</Label>
              <Input
                id="amount"
                type="number"
                placeholder="0.00"
                value={paymentAmount}
                onChange={(e) => setPaymentAmount(e.target.value)}
                className="text-left"
              />
            </div>

            {/* Payment Method */}
            <div className="space-y-2">
              <Label htmlFor="payment-method">طريقة الدفع</Label>
              <Select value={paymentMethod} onValueChange={setPaymentMethod}>
                <SelectTrigger id="payment-method">
                  <SelectValue placeholder="اختر طريقة الدفع" />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="نقدي">💵 نقدي</SelectItem>
                  <SelectItem value="تحويل بنكي">🏦 تحويل بنكي</SelectItem>
                  <SelectItem value="شيك">📝 شيك</SelectItem>
                  <SelectItem value="بطاقة ائتمانية">💳 بطاقة ائتمانية</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Action Buttons */}
            <div className="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
              <Button 
                variant="outline"
                onClick={() => setIsPaymentModalOpen(false)}
              >
                إلغاء
              </Button>
              <Button 
                className="bg-[#10B981] hover:bg-[#059669] text-white"
                onClick={handlePaymentSubmit}
                disabled={!selectedCustomer || !paymentAmount || !paymentMethod}
              >
                تسجيل الدفعة
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}

