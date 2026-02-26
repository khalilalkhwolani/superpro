import { useState } from 'react';
import { Printer, TrendingUp, DollarSign, Percent, ShoppingCart } from 'lucide-react';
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
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';
import { LineChart, Line, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts';

interface ProductSalesData {
  productName: string;
  quantitySold: number;
  totalSales: number;
  totalCost: number;
  totalProfit: number;
}

export default function SalesProfitReport() {
  const [selectedBranch, setSelectedBranch] = useState('all');
  const [dateRange, setDateRange] = useState('last-7-days');

  // Chart data - Daily trend
  const chartData = [
    { date: '1 نوفمبر', sales: 15420, profit: 3855 },
    { date: '2 نوفمبر', sales: 18200, profit: 4550 },
    { date: '3 نوفمبر', sales: 22100, profit: 5525 },
    { date: '4 نوفمبر', sales: 19800, profit: 4950 },
    { date: '5 نوفمبر', sales: 25600, profit: 6400 },
    { date: '6 نوفمبر', sales: 21300, profit: 5325 },
    { date: '7 نوفمبر', sales: 24500, profit: 6125 },
  ];

  // Product sales data
  const productSales: ProductSalesData[] = [
    {
      productName: 'حليب نادك كامل الدسم - 1 لتر',
      quantitySold: 245,
      totalSales: 2940,
      totalCost: 2205,
      totalProfit: 735,
    },
    {
      productName: 'أرز أبو كاس - 5 كجم',
      quantitySold: 156,
      totalSales: 7020,
      totalCost: 5148,
      totalProfit: 1872,
    },
    {
      productName: 'زيت العافية - 1.8 لتر',
      quantitySold: 189,
      totalSales: 7371,
      totalCost: 5670,
      totalProfit: 1701,
    },
    {
      productName: 'سكر السنبلة - 2 كجم',
      quantitySold: 312,
      totalSales: 6240,
      totalCost: 4680,
      totalProfit: 1560,
    },
    {
      productName: 'شاي ربيع - 100 كيس',
      quantitySold: 198,
      totalSales: 5742,
      totalCost: 4356,
      totalProfit: 1386,
    },
    {
      productName: 'معجون سيجنال - 125 مل',
      quantitySold: 267,
      totalSales: 3204,
      totalCost: 2403,
      totalProfit: 801,
    },
    {
      productName: 'صابون لوكس - 6 قطع',
      quantitySold: 145,
      totalSales: 2320,
      totalCost: 1740,
      totalProfit: 580,
    },
    {
      productName: 'مناديل فاين - 200 منديل',
      quantitySold: 223,
      totalSales: 2230,
      totalCost: 1671,
      totalProfit: 559,
    },
  ];

  // Calculate totals
  const totalSales = productSales.reduce((sum, item) => sum + item.totalSales, 0);
  const totalCost = productSales.reduce((sum, item) => sum + item.totalCost, 0);
  const totalProfit = productSales.reduce((sum, item) => sum + item.totalProfit, 0);
  const profitMargin = ((totalProfit / totalSales) * 100).toFixed(2);

  const handlePrint = () => {
    window.print();
  };

  const formatCurrency = (value: number) => {
    return value.toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen">
      {/* Header */}
      <div className="mb-6 flex items-center justify-between">
        <div>
          <h1 className="text-[#5B21B6] mb-2">تقرير المبيعات والأرباح</h1>
          <p className="text-gray-600">
            تحليل شامل لأداء المبيعات والربحية خلال الفترة المحددة
          </p>
        </div>
        <Button
          onClick={handlePrint}
          className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white gap-2"
        >
          <Printer className="w-5 h-5" />
          طباعة التقرير
        </Button>
      </div>

      {/* Filter Bar */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-6">
          <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
            {/* Date Range */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">الفترة الزمنية</label>
              <Select value={dateRange} onValueChange={setDateRange}>
                <SelectTrigger>
                  <SelectValue />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="today">اليوم</SelectItem>
                  <SelectItem value="last-7-days">آخر 7 أيام</SelectItem>
                  <SelectItem value="last-30-days">آخر 30 يوم</SelectItem>
                  <SelectItem value="this-month">هذا الشهر</SelectItem>
                  <SelectItem value="last-month">الشهر الماضي</SelectItem>
                  <SelectItem value="custom">فترة مخصصة</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Branch Filter */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">فلترة حسب الفرع</label>
              <Select value={selectedBranch} onValueChange={setSelectedBranch}>
                <SelectTrigger>
                  <SelectValue />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="all">جميع الفروع</SelectItem>
                  <SelectItem value="main">الفرع الرئيسي</SelectItem>
                  <SelectItem value="olaya">فرع العليا</SelectItem>
                  <SelectItem value="jeddah">فرع جدة</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Apply Button */}
            <div className="flex items-end">
              <Button className="bg-[#10B981] hover:bg-[#059669] text-white w-full">
                تطبيق الفلتر
              </Button>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* KPI Cards - Vibrant Style */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        {/* Card 1 - Total Sales - Blue */}
        <Card className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي المبيعات</p>
                <h3 className="mb-1 text-white">{formatCurrency(totalSales)} ر.س</h3>
                <p className="text-xs opacity-80">خلال الفترة المحددة</p>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <ShoppingCart className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2 - Total COGS - Teal */}
        <Card className="bg-gradient-to-br from-cyan-400 to-cyan-500 border-0 shadow-lg hover:shadow-xl transition-shadow">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">تكلفة البضاعة المباعة</p>
                <h3 className="mb-1 text-white">{formatCurrency(totalCost)} ر.س</h3>
                <p className="text-xs opacity-80">إجمالي التكاليف</p>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <DollarSign className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3 - Total Profit - Green */}
        <Card className="bg-gradient-to-br from-emerald-400 to-emerald-500 border-0 shadow-lg hover:shadow-xl transition-shadow">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">صافي الربح</p>
                <h3 className="mb-1 text-white">{formatCurrency(totalProfit)} ر.س</h3>
                <p className="text-xs opacity-80">صافي الأرباح</p>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <TrendingUp className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 4 - Profit Margin - Orange */}
        <Card className="bg-gradient-to-br from-orange-400 to-orange-500 border-0 shadow-lg hover:shadow-xl transition-shadow">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">هامش الربح</p>
                <h3 className="mb-1 text-white">{profitMargin}%</h3>
                <p className="text-xs opacity-80">نسبة الربحية</p>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Percent className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Profit Trend Chart */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-6">
          <h2 className="text-gray-900 mb-6">اتجاه الأرباح اليومي خلال الفترة</h2>
          <ResponsiveContainer width="100%" height={350}>
            <LineChart data={chartData}>
              <defs>
                <linearGradient id="salesGradient" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#3B82F6" stopOpacity={0.3}/>
                  <stop offset="95%" stopColor="#3B82F6" stopOpacity={0}/>
                </linearGradient>
                <linearGradient id="profitGradient" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#10B981" stopOpacity={0.3}/>
                  <stop offset="95%" stopColor="#10B981" stopOpacity={0}/>
                </linearGradient>
              </defs>
              <CartesianGrid strokeDasharray="3 3" stroke="#E5E7EB" />
              <XAxis
                dataKey="date"
                stroke="#6B7280"
                style={{ fontSize: '12px', fontFamily: 'Cairo, sans-serif' }}
                reversed={true}
              />
              <YAxis
                stroke="#6B7280"
                style={{ fontSize: '12px', fontFamily: 'Cairo, sans-serif' }}
              />
              <Tooltip
                contentStyle={{
                  backgroundColor: '#fff',
                  border: '1px solid #E5E7EB',
                  borderRadius: '8px',
                  fontFamily: 'Cairo, sans-serif',
                }}
                formatter={(value: number) => [`${formatCurrency(value)} ر.س`, '']}
              />
              <Legend
                wrapperStyle={{ fontFamily: 'Cairo, sans-serif', fontSize: '14px' }}
                formatter={(value) => (value === 'sales' ? 'المبيعات' : 'الربح')}
              />
              <Line
                type="monotone"
                dataKey="sales"
                stroke="#3B82F6"
                strokeWidth={3}
                dot={{ fill: '#3B82F6', r: 5 }}
                activeDot={{ r: 7 }}
                fill="url(#salesGradient)"
              />
              <Line
                type="monotone"
                dataKey="profit"
                stroke="#10B981"
                strokeWidth={3}
                dot={{ fill: '#10B981', r: 5 }}
                activeDot={{ r: 7 }}
                fill="url(#profitGradient)"
              />
            </LineChart>
          </ResponsiveContainer>
        </CardContent>
      </Card>

      {/* Detailed Data Table */}
      <Card className="border-none shadow-md overflow-hidden">
        <div className="p-6 bg-gradient-to-l from-[#5B21B6]/5 to-purple-50 border-b border-gray-200">
          <h2 className="text-gray-900">ملخص المبيعات حسب المنتج</h2>
          <p className="text-sm text-gray-600 mt-1">
            تفاصيل مبيعات وربحية كل منتج خلال الفترة المحددة
          </p>
        </div>
        <Table>
          <TableHeader>
            <TableRow className="bg-gradient-to-l from-[#5B21B6] to-[#7C3AED] hover:bg-gradient-to-l hover:from-[#5B21B6] hover:to-[#7C3AED]">
              <TableHead className="text-white text-right">المنتج</TableHead>
              <TableHead className="text-white text-right">الكمية المباعة</TableHead>
              <TableHead className="text-white text-right">إجمالي المبيعات</TableHead>
              <TableHead className="text-white text-right">إجمالي التكلفة</TableHead>
              <TableHead className="text-white text-right">إجمالي الربح</TableHead>
              <TableHead className="text-white text-right">هامش الربح</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {productSales.map((product, index) => {
              const margin = ((product.totalProfit / product.totalSales) * 100).toFixed(1);
              return (
                <TableRow
                  key={index}
                  className={index % 2 === 0 ? 'bg-white hover:bg-gray-50' : 'bg-gray-50/50 hover:bg-gray-100'}
                >
                  <TableCell className="text-gray-900">{product.productName}</TableCell>
                  <TableCell className="text-gray-700">
                    {product.quantitySold.toLocaleString('en-US')}
                  </TableCell>
                  <TableCell className="text-gray-700">
                    {formatCurrency(product.totalSales)} ر.س
                  </TableCell>
                  <TableCell className="text-gray-700">
                    {formatCurrency(product.totalCost)} ر.س
                  </TableCell>
                  <TableCell className="text-green-700">
                    {formatCurrency(product.totalProfit)} ر.س
                  </TableCell>
                  <TableCell>
                    <span className="inline-flex items-center px-3 py-1 rounded-full text-xs bg-purple-100 text-purple-700">
                      {margin}%
                    </span>
                  </TableCell>
                </TableRow>
              );
            })}
            {/* Totals Row */}
            <TableRow className="bg-gradient-to-l from-purple-50 to-purple-100 border-t-2 border-purple-200">
              <TableCell className="text-gray-900">
                <strong>الإجمالي</strong>
              </TableCell>
              <TableCell className="text-gray-900">
                <strong>
                  {productSales
                    .reduce((sum, p) => sum + p.quantitySold, 0)
                    .toLocaleString('en-US')}
                </strong>
              </TableCell>
              <TableCell className="text-gray-900">
                <strong>{formatCurrency(totalSales)} ر.س</strong>
              </TableCell>
              <TableCell className="text-gray-900">
                <strong>{formatCurrency(totalCost)} ر.س</strong>
              </TableCell>
              <TableCell className="text-green-700">
                <strong>{formatCurrency(totalProfit)} ر.س</strong>
              </TableCell>
              <TableCell className="text-purple-700">
                <strong>{profitMargin}%</strong>
              </TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </Card>

      {/* Footer Info */}
      <div className="mt-6 text-sm text-gray-600 text-center">
        <p>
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
      </div>
    </div>
  );
}