import { useState } from 'react';
import { 
  Printer,
  Download,
  Users,
  Repeat,
  Clock,
  TrendingUp,
  Calendar,
  Filter,
  ShoppingBag,
  DollarSign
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
import {
  BarChart,
  Bar,
  PieChart,
  Pie,
  Cell,
  XAxis,
  YAxis,
  CartesianGrid,
  Tooltip,
  Legend,
  ResponsiveContainer,
} from 'recharts';

interface CustomerDetail {
  id: string;
  name: string;
  firstPurchaseDate: string;
  lastPurchaseDate: string;
  invoiceCount: number;
  totalSpending: number;
}

export default function CustomerReport() {
  const [dateRange, setDateRange] = useState('last-30-days');
  const [customerSegment, setCustomerSegment] = useState('all');

  // Top 10 Customers Data (for Bar Chart)
  const topCustomersData = [
    { name: 'أحمد العلي', value: 22100, displayValue: '22,100' },
    { name: 'خالد الدوسري', value: 18950, displayValue: '18,950' },
    { name: 'أحمد محمد', value: 15800, displayValue: '15,800' },
    { name: 'سارة النمر', value: 14600, displayValue: '14,600' },
    { name: 'فاطمة الزهراني', value: 12450, displayValue: '12,450' },
    { name: 'هدى المطيري', value: 11200, displayValue: '11,200' },
    { name: 'يوسف الغامدي', value: 9850, displayValue: '9,850' },
    { name: 'نورة السالم', value: 8750, displayValue: '8,750' },
    { name: 'منى الحربي', value: 7500, displayValue: '7,500' },
    { name: 'عبدالرحمن الشمري', value: 5800, displayValue: '5,800' },
  ];

  // City Distribution Data (for Pie Chart)
  const cityDistributionData = [
    { name: 'الرياض', value: 35, customers: 350 },
    { name: 'جدة', value: 28, customers: 280 },
    { name: 'الدمام', value: 18, customers: 180 },
    { name: 'مكة', value: 12, customers: 120 },
    { name: 'المدينة', value: 7, customers: 70 },
  ];

  // Pie Chart Colors
  const COLORS = ['#5B21B6', '#3B82F6', '#10B981', '#F59E0B', '#EF4444'];

  // Customer Details Table Data
  const customerDetails: CustomerDetail[] = [
    {
      id: '1',
      name: 'أحمد محمد العلي',
      firstPurchaseDate: '15/01/2024',
      lastPurchaseDate: '30/10/2025',
      invoiceCount: 42,
      totalSpending: 22100.50,
    },
    {
      id: '2',
      name: 'فاطمة سعيد الزهراني',
      firstPurchaseDate: '20/02/2024',
      lastPurchaseDate: '25/10/2025',
      invoiceCount: 38,
      totalSpending: 12450.00,
    },
    {
      id: '3',
      name: 'محمد عبدالله القحطاني',
      firstPurchaseDate: '10/03/2024',
      lastPurchaseDate: '01/11/2025',
      invoiceCount: 45,
      totalSpending: 18950.75,
    },
    {
      id: '4',
      name: 'نورة إبراهيم السالم',
      firstPurchaseDate: '05/04/2024',
      lastPurchaseDate: '15/09/2025',
      invoiceCount: 28,
      totalSpending: 8750.25,
    },
    {
      id: '5',
      name: 'خالد سليمان الدوسري',
      firstPurchaseDate: '12/01/2024',
      lastPurchaseDate: '31/10/2025',
      invoiceCount: 52,
      totalSpending: 15800.00,
    },
    {
      id: '6',
      name: 'هدى حسن المطيري',
      firstPurchaseDate: '25/02/2024',
      lastPurchaseDate: '29/10/2025',
      invoiceCount: 35,
      totalSpending: 11200.50,
    },
    {
      id: '7',
      name: 'عبدالرحمن فهد الشمري',
      firstPurchaseDate: '30/05/2024',
      lastPurchaseDate: '20/08/2025',
      invoiceCount: 18,
      totalSpending: 5800.00,
    },
    {
      id: '8',
      name: 'سارة عبدالعزيز النمر',
      firstPurchaseDate: '08/01/2024',
      lastPurchaseDate: '01/11/2025',
      invoiceCount: 48,
      totalSpending: 14600.75,
    },
  ];

  // KPI Calculations
  const newCustomersCount = 156;
  const repeatPurchaseRate = 68.5;
  const averageCustomerLifetime = 245;
  const topCategory = 'منتجات طازجة';

  // Handle Export
  const handleExport = () => {
    alert('📥 سيتم تصدير التقرير إلى Excel...');
  };

  // Handle Print
  const handlePrint = () => {
    alert('🖨️ سيتم طباعة التقرير...');
  };

  // Custom Tooltip for Bar Chart
  const CustomBarTooltip = ({ active, payload }: any) => {
    if (active && payload && payload.length) {
      return (
        <div className="bg-white p-3 border border-gray-200 rounded-lg shadow-lg" dir="rtl">
          <p className="font-semibold text-gray-900">{payload[0].payload.name}</p>
          <p className="text-[#5B21B6] font-medium">
            {payload[0].value.toLocaleString('en-US')} ر.س
          </p>
        </div>
      );
    }
    return null;
  };

  // Custom Tooltip for Pie Chart
  const CustomPieTooltip = ({ active, payload }: any) => {
    if (active && payload && payload.length) {
      return (
        <div className="bg-white p-3 border border-gray-200 rounded-lg shadow-lg" dir="rtl">
          <p className="font-semibold text-gray-900">{payload[0].name}</p>
          <p className="text-[#5B21B6] font-medium">
            {payload[0].payload.customers} عميل ({payload[0].value}%)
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
          <h1 className="text-[#5B21B6] mb-2 text-right">📊 تقرير العملاء</h1>
          <p className="text-gray-600">
            تحليلات شاملة لسلوك العملاء، الولاء، وأنماط الشراء
          </p>
        </div>
        <div className="flex gap-2">
          <Button 
            variant="outline"
            className="border-gray-300 hover:bg-gray-50"
            onClick={handlePrint}
          >
            <Printer className="w-4 h-4 ml-2" />
            🖨️ طباعة التقرير
          </Button>
          <Button 
            className="bg-[#10B981] hover:bg-[#059669] text-white"
            onClick={handleExport}
          >
            <Download className="w-4 h-4 ml-2" />
            📥 تصدير Excel
          </Button>
        </div>
      </div>

      {/* Filter Bar */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div className="flex flex-col md:flex-row gap-3">
          <div className="flex items-center gap-2 text-gray-700 font-medium min-w-fit">
            <Filter className="w-5 h-5" />
            <span>فلترة حسب:</span>
          </div>
          
          {/* Date Range Filter */}
          <div className="flex-1">
            <Select value={dateRange} onValueChange={setDateRange}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <Calendar className="w-4 h-4" />
                  <SelectValue />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="last-7-days">آخر 7 أيام</SelectItem>
                <SelectItem value="last-30-days">آخر 30 يوم</SelectItem>
                <SelectItem value="last-3-months">آخر 3 أشهر</SelectItem>
                <SelectItem value="last-6-months">آخر 6 أشهر</SelectItem>
                <SelectItem value="last-year">آخر سنة</SelectItem>
                <SelectItem value="custom">فترة مخصصة</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Customer Segment Filter */}
          <div className="flex-1">
            <Select value={customerSegment} onValueChange={setCustomerSegment}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <Users className="w-4 h-4" />
                  <SelectValue />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع العملاء</SelectItem>
                <SelectItem value="new">عملاء جدد</SelectItem>
                <SelectItem value="loyal">عملاء مخلصون</SelectItem>
                <SelectItem value="vip">عملاء VIP</SelectItem>
                <SelectItem value="inactive">عملاء غير نشطين</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>

      {/* KPI Cards Row */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {/* Card 1: New Customers - Purple */}
        <Card className="bg-gradient-to-br from-indigo-400 to-indigo-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">عدد العملاء الجدد</p>
                <h3 className="mb-1">{newCustomersCount.toLocaleString('en-US')}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Users className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2: Repeat Purchase Rate - Blue */}
        <Card className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">معدل الشراء المتكرر</p>
                <h3 className="mb-1">{repeatPurchaseRate.toLocaleString('en-US')}%</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Repeat className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3: Average Customer Lifetime - Orange */}
        <Card className="bg-gradient-to-br from-orange-400 to-orange-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">متوسط عمر العميل (يوم)</p>
                <h3 className="mb-1">{averageCustomerLifetime.toLocaleString('en-US')}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Clock className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 4: Top Category - Green */}
        <Card className="bg-gradient-to-br from-emerald-400 to-emerald-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">أكثر فئة شراءً</p>
                <h3 className="mb-1 text-lg">{topCategory}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <TrendingUp className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Charts Section - Side by Side */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        {/* Section 1: Top 10 Customers Bar Chart */}
        <Card className="shadow-sm border border-gray-200">
          <CardHeader>
            <CardTitle className="text-right text-gray-900 flex items-center gap-2">
              <ShoppingBag className="w-5 h-5 text-[#5B21B6]" />
              أفضل 10 عملاء (حسب قيمة المشتريات)
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="h-[400px]">
              <ResponsiveContainer width="100%" height="100%">
                <BarChart
                  data={topCustomersData}
                  layout="vertical"
                  margin={{ top: 5, right: 30, left: 80, bottom: 5 }}
                >
                  <CartesianGrid strokeDasharray="3 3" stroke="#E5E7EB" />
                  <XAxis 
                    type="number" 
                    stroke="#6B7280"
                    style={{ fontSize: '12px', fontFamily: 'Cairo, sans-serif' }}
                  />
                  <YAxis 
                    type="category" 
                    dataKey="name" 
                    stroke="#6B7280"
                    width={75}
                    style={{ fontSize: '11px', fontFamily: 'Cairo, sans-serif' }}
                  />
                  <Tooltip content={<CustomBarTooltip />} />
                  <Bar 
                    dataKey="value" 
                    fill="#5B21B6" 
                    radius={[0, 8, 8, 0]}
                    animationDuration={1000}
                  />
                </BarChart>
              </ResponsiveContainer>
            </div>
          </CardContent>
        </Card>

        {/* Section 2: City Distribution Pie Chart */}
        <Card className="shadow-sm border border-gray-200">
          <CardHeader>
            <CardTitle className="text-right text-gray-900 flex items-center gap-2">
              <Users className="w-5 h-5 text-[#5B21B6]" />
              توزيع العملاء حسب المدينة
            </CardTitle>
          </CardHeader>
          <CardContent>
            <div className="h-[400px]">
              <ResponsiveContainer width="100%" height="100%">
                <PieChart>
                  <Pie
                    data={cityDistributionData}
                    cx="50%"
                    cy="50%"
                    labelLine={false}
                    label={({ name, value }) => `${name}: ${value}%`}
                    outerRadius={120}
                    innerRadius={60}
                    fill="#8884d8"
                    dataKey="value"
                    animationDuration={1000}
                  >
                    {cityDistributionData.map((entry, index) => (
                      <Cell key={`cell-${index}`} fill={COLORS[index % COLORS.length]} />
                    ))}
                  </Pie>
                  <Tooltip content={<CustomPieTooltip />} />
                  <Legend 
                    verticalAlign="bottom" 
                    height={36}
                    wrapperStyle={{ fontFamily: 'Cairo, sans-serif', fontSize: '13px' }}
                  />
                </PieChart>
              </ResponsiveContainer>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Section 3: Customer Details Table */}
      <Card className="shadow-sm border border-gray-200">
        <CardHeader>
          <CardTitle className="text-right text-gray-900 flex items-center gap-2">
            <DollarSign className="w-5 h-5 text-[#5B21B6]" />
            جدول تفاصيل العملاء
          </CardTitle>
        </CardHeader>
        <CardContent>
          {/* Desktop Table View */}
          <div className="hidden md:block overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-gradient-to-r from-purple-50 to-blue-50 border-b border-gray-200">
                  <TableHead className="text-right text-gray-700 font-semibold">اسم العميل</TableHead>
                  <TableHead className="text-right text-gray-700 font-semibold">تاريخ أول شراء</TableHead>
                  <TableHead className="text-right text-gray-700 font-semibold">تاريخ آخر شراء</TableHead>
                  <TableHead className="text-right text-gray-700 font-semibold">عدد الفواتير</TableHead>
                  <TableHead className="text-right text-gray-700 font-semibold">إجمالي الإنفاق</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {customerDetails.map((customer) => (
                  <TableRow 
                    key={customer.id}
                    className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell>
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white">
                          <Users className="w-5 h-5" />
                        </div>
                        <span className="font-medium text-gray-900">{customer.name}</span>
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2 text-gray-700">
                        <Calendar className="w-4 h-4 text-gray-400" />
                        {customer.firstPurchaseDate}
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2 text-gray-700">
                        <Calendar className="w-4 h-4 text-gray-400" />
                        {customer.lastPurchaseDate}
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2">
                        <ShoppingBag className="w-4 h-4 text-[#5B21B6]" />
                        <span className="font-medium text-gray-900">
                          {customer.invoiceCount.toLocaleString('en-US')}
                        </span>
                      </div>
                    </TableCell>
                    <TableCell>
                      <span className="font-semibold text-[#5B21B6]">
                        {customer.totalSpending.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                      </span>
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </div>

          {/* Mobile Card View */}
          <div className="md:hidden space-y-4">
            {customerDetails.map((customer) => (
              <div
                key={customer.id}
                className="bg-gradient-to-r from-purple-50/50 to-blue-50/50 rounded-lg p-4 border border-gray-200"
              >
                {/* Customer Name */}
                <div className="flex items-center gap-3 mb-3 pb-3 border-b border-gray-200">
                  <div className="w-12 h-12 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center flex-shrink-0">
                    <Users className="w-5 h-5 text-white" />
                  </div>
                  <p className="font-semibold text-gray-900">{customer.name}</p>
                </div>

                {/* Details */}
                <div className="space-y-2">
                  <div className="flex items-center justify-between text-sm">
                    <span className="text-gray-500">أول شراء:</span>
                    <div className="flex items-center gap-1 text-gray-700">
                      <Calendar className="w-4 h-4 text-gray-400" />
                      <span>{customer.firstPurchaseDate}</span>
                    </div>
                  </div>
                  <div className="flex items-center justify-between text-sm">
                    <span className="text-gray-500">آخر شراء:</span>
                    <div className="flex items-center gap-1 text-gray-700">
                      <Calendar className="w-4 h-4 text-gray-400" />
                      <span>{customer.lastPurchaseDate}</span>
                    </div>
                  </div>
                  <div className="flex items-center justify-between text-sm">
                    <span className="text-gray-500">عدد ال��واتير:</span>
                    <div className="flex items-center gap-1">
                      <ShoppingBag className="w-4 h-4 text-[#5B21B6]" />
                      <span className="font-medium text-gray-900">
                        {customer.invoiceCount.toLocaleString('en-US')}
                      </span>
                    </div>
                  </div>
                  <div className="flex items-center justify-between text-sm pt-2 border-t border-gray-200">
                    <span className="text-gray-500 font-medium">إجمالي الإنفاق:</span>
                    <span className="font-semibold text-[#5B21B6]">
                      {customer.totalSpending.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                    </span>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </CardContent>
      </Card>
    </div>
  );
}

