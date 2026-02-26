import { useState, useEffect } from 'react';
import { TrendingUp, DollarSign, Percent, ShoppingCart, Building2 } from 'lucide-react';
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

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { ActionButton, FilterDropdown } from '@/shared/components/layout/SubHeaderPresets';

interface ProductSalesData {
  productName: string;
  quantitySold: number;
  totalSales: number;
  totalCost: number;
  totalProfit: number;
}

export default function SalesProfitReport() {
  const { setConfig, resetConfig } = useSubHeader();
  const [selectedBranch, setSelectedBranch] = useState('all');
  const [dateRange, setDateRange] = useState('last-7-days');

  // Chart data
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
    { productName: 'حليب نادك كامل الدسم - 1 لتر', quantitySold: 245, totalSales: 2940, totalCost: 2205, totalProfit: 735 },
    { productName: 'أرز أبو كاس - 5 كجم', quantitySold: 156, totalSales: 7020, totalCost: 5148, totalProfit: 1872 },
    { productName: 'زيت العافية - 1.8 لتر', quantitySold: 189, totalSales: 7371, totalCost: 5670, totalProfit: 1701 },
    { productName: 'سكر السنبلة - 2 كجم', quantitySold: 312, totalSales: 6240, totalCost: 4680, totalProfit: 1560 },
    { productName: 'شاي ربيع - 100 كيس', quantitySold: 198, totalSales: 5742, totalCost: 4356, totalProfit: 1386 },
    { productName: 'معجون سيجنال - 125 مل', quantitySold: 267, totalSales: 3204, totalCost: 2403, totalProfit: 801 },
    { productName: 'صابون لوكس - 6 قطع', quantitySold: 145, totalSales: 2320, totalCost: 1740, totalProfit: 580 },
    { productName: 'مناديل فاين - 200 منديل', quantitySold: 223, totalSales: 2230, totalCost: 1671, totalProfit: 559 },
  ];

  // Calculate totals
  const totalSales = productSales.reduce((sum, item) => sum + item.totalSales, 0);
  const totalCost = productSales.reduce((sum, item) => sum + item.totalCost, 0);
  const totalProfit = productSales.reduce((sum, item) => sum + item.totalProfit, 0);
  const profitMargin = ((totalProfit / totalSales) * 100).toFixed(2);

  // ✅ SubHeader Configuration
  useEffect(() => {
    setConfig({
      title: 'تقرير المبيعات والأرباح',
      icon: '📈',
      description: 'تحليل شامل لأداء المبيعات والربحية',
      visible: true,
      actions: (
        <>
          <FilterDropdown
            value={dateRange}
            onChange={setDateRange}
            options={[
              { value: 'today', label: 'اليوم' },
              { value: 'last-7-days', label: 'آخر 7 أيام' },
              { value: 'last-30-days', label: 'آخر 30 يوم' },
              { value: 'this-month', label: 'هذا الشهر' },
              { value: 'last-month', label: 'الشهر الماضي' },
            ]}
            placeholder="الفترة"
            icon={false}
          />

          <Select value={selectedBranch} onValueChange={setSelectedBranch}>
            <SelectTrigger className="w-40 h-9 bg-white border-gray-200">
              <Building2 className="w-4 h-4 ml-2 text-gray-400" />
              <SelectValue />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">جميع الفروع</SelectItem>
              <SelectItem value="main">الفرع الرئيسي</SelectItem>
              <SelectItem value="olaya">فرع العليا</SelectItem>
              <SelectItem value="jeddah">فرع جدة</SelectItem>
            </SelectContent>
          </Select>

          <ActionButton
            label="تصدير"
            onClick={() => alert('📥 تصدير التقرير')}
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
  }, [dateRange, selectedBranch]);

  const formatCurrency = (value: number) => {
    return value.toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  };

  return (
    <div dir="rtl">
      {/* ✅ StatsCards - 4 بطاقات */}
      <div className="flex flex-wrap gap-4 mb-6">
        <StatsCard
          title="إجمالي المبيعات"
          value={`${formatCurrency(totalSales)} ر.س`}
          icon={ShoppingCart}
          color="blue"
        />
        <StatsCard
          title="تكلفة البضاعة"
          value={`${formatCurrency(totalCost)} ر.س`}
          icon={DollarSign}
          color="cyan"
        />
        <StatsCard
          title="صافي الربح"
          value={`${formatCurrency(totalProfit)} ر.س`}
          icon={TrendingUp}
          color="emerald"
        />
        <StatsCard
          title="هامش الربح"
          value={`${profitMargin}%`}
          icon={Percent}
          color="orange"
        />
      </div>

      {/* Profit Trend Chart */}
      <Card className="border border-gray-200 shadow-sm mb-6 overflow-hidden">
        <CardContent className="p-6">
          <h2 className="text-lg font-semibold text-gray-900 mb-6">📊 اتجاه الأرباح اليومي</h2>
          <ResponsiveContainer width="100%" height={350}>
            <LineChart data={chartData}>
              <defs>
                <linearGradient id="salesGradient" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#3B82F6" stopOpacity={0.3} />
                  <stop offset="95%" stopColor="#3B82F6" stopOpacity={0} />
                </linearGradient>
                <linearGradient id="profitGradient" x1="0" y1="0" x2="0" y2="1">
                  <stop offset="5%" stopColor="#10B981" stopOpacity={0.3} />
                  <stop offset="95%" stopColor="#10B981" stopOpacity={0} />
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

      {/* Product Sales Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="p-4 bg-gradient-to-r from-purple-50 to-blue-50 border-b border-gray-200">
          <h2 className="text-lg font-semibold text-gray-900">📦 ملخص المبيعات حسب المنتج</h2>
          <p className="text-sm text-gray-600 mt-1">تفاصيل مبيعات وربحية كل منتج</p>
        </div>
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50">
              <TableHead className="text-right text-gray-700 font-semibold">المنتج</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">الكمية</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">المبيعات</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">التكلفة</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">الربح</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">الهامش</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {productSales.map((product, index) => {
              const margin = ((product.totalProfit / product.totalSales) * 100).toFixed(1);
              return (
                <TableRow key={index} className="hover:bg-gray-50">
                  <TableCell className="font-medium text-gray-900">{product.productName}</TableCell>
                  <TableCell className="text-gray-700">{product.quantitySold.toLocaleString('en-US')}</TableCell>
                  <TableCell className="text-gray-700">{formatCurrency(product.totalSales)} ر.س</TableCell>
                  <TableCell className="text-gray-700">{formatCurrency(product.totalCost)} ر.س</TableCell>
                  <TableCell className="text-green-600 font-semibold">{formatCurrency(product.totalProfit)} ر.س</TableCell>
                  <TableCell>
                    <span className="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs bg-purple-100 text-purple-700">
                      {margin}%
                    </span>
                  </TableCell>
                </TableRow>
              );
            })}
            {/* Totals Row */}
            <TableRow className="bg-gradient-to-r from-purple-50 to-blue-50 border-t-2 border-purple-200">
              <TableCell className="font-bold text-gray-900">الإجمالي</TableCell>
              <TableCell className="font-bold text-gray-900">
                {productSales.reduce((sum, p) => sum + p.quantitySold, 0).toLocaleString('en-US')}
              </TableCell>
              <TableCell className="font-bold text-gray-900">{formatCurrency(totalSales)} ر.س</TableCell>
              <TableCell className="font-bold text-gray-900">{formatCurrency(totalCost)} ر.س</TableCell>
              <TableCell className="font-bold text-green-600">{formatCurrency(totalProfit)} ر.س</TableCell>
              <TableCell className="font-bold text-purple-700">{profitMargin}%</TableCell>
            </TableRow>
          </TableBody>
        </Table>
      </div>

      {/* Footer */}
      <div className="mt-6 text-sm text-gray-500 text-center">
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
