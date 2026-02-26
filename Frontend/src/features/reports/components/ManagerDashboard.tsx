import { Card, CardContent } from '@/shared/components/ui/card';
import { 
  ShoppingCart, 
  TrendingUp, 
  Package, 
  Users, 
  Wallet,
  CreditCard,
  DollarSign,
  ArrowUpRight,
  ArrowDownLeft
} from 'lucide-react';
import { LineChart, Line, BarChart, Bar, XAxis, YAxis, CartesianGrid, Tooltip, Legend, ResponsiveContainer } from 'recharts';

interface ManagerDashboardProps {
  onNavigate?: (screen: string) => void;
}

export default function ManagerDashboard({ onNavigate }: ManagerDashboardProps) {
  // بيانات الرسم البياني - مبيعات ومشتريات هذا الأسبوع
  const weeklyData = [
    { day: 'السبت', sales: 2.5, purchases: 1.8 },
    { day: 'الأحد', sales: 3.2, purchases: 2.1 },
    { day: 'الاثنين', sales: 2.8, purchases: 1.5 },
    { day: 'الثلاثاء', sales: 4.1, purchases: 2.9 },
    { day: 'الأربعاء', sales: 3.5, purchases: 2.3 },
    { day: 'الخميس', sales: 2.9, purchases: 1.9 },
    { day: 'الجمعة', sales: 3.8, purchases: 2.5 },
  ];

  // بيانات المبيعات الأكثر حسبة
  const topCategories = [
    { name: 'منتجات غذائية', value: 200, color: '#5B21B6' },
    { name: 'مشروبات', value: 150, color: '#10B981' },
    { name: 'منتجات تنظيف', value: 120, color: '#F59E0B' },
    { name: 'حلويات ومعجنات', value: 90, color: '#3B82F6' },
    { name: 'منتجات ألبان', value: 80, color: '#EF4444' },
  ];

  const maxValue = Math.max(...topCategories.map(c => c.value));

  return (
    <div className="p-6">
      {/* Header */}
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2 text-right">لوحة التحكم</h1>
        <p className="text-gray-600">نظرة شاملة على أداء السوبرماركت</p>
      </div>

      {/* KPI Cards Grid */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {/* Card 1 - صافي المبيعات - Orange */}
        <Card className="bg-gradient-to-br from-orange-400 to-orange-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">صافي المبيعات</p>
                <h3 className="mb-1">23.6M ر</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <ArrowUpRight className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2 - متوسط المبيعات - Blue */}
        <Card className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">متوسط المبيعات</p>
                <h3 className="mb-1">25.8M ر</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <TrendingUp className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3 - المشتريات - Green */}
        <Card className="bg-gradient-to-br from-emerald-400 to-emerald-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">المشتريات</p>
                <h3 className="mb-1">1.2B ر</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <ShoppingCart className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 4 - جهات (العملاء) - Purple */}
        <Card className="bg-gradient-to-br from-indigo-400 to-indigo-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">جهات</p>
                <h3 className="mb-1">242.2M ر</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Users className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 5 - إجمالي المشتريات اليوم - Red */}
        <Card className="bg-gradient-to-br from-red-500 to-red-600 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي المشتريات اليوم</p>
                <h3 className="mb-1">0.00 ر</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <ArrowDownLeft className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 6 - إجمالي المشتريات اليوم - Cyan */}
        <Card className="bg-gradient-to-br from-cyan-400 to-cyan-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي المشتريات اليوم</p>
                <h3 className="mb-1">0.00 ر</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <CreditCard className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 7 - إجمالي المبيعات (المدخلات) - Pink */}
        <Card className="bg-gradient-to-br from-pink-400 to-pink-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي المبيعات (المدخلات)</p>
                <h3 className="mb-1">0.00 ر</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Wallet className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 8 - إجمالي المبيعات اليوم - Purple Dark */}
        <Card className="bg-gradient-to-br from-purple-600 to-purple-700 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي المبيعات اليوم</p>
                <h3 className="mb-1">0.00 ر</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <DollarSign className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Charts Section */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* المبيعات الأكثر حسبة */}
        <Card>
          <CardContent className="p-6">
            <h3 className="text-gray-900 mb-6">المبيعات الأكثر حسبة (2025)</h3>
            <div className="space-y-4">
              {topCategories.map((category, index) => (
                <div key={index} className="space-y-2">
                  <div className="flex items-center justify-between text-sm">
                    <span className="text-gray-700">{category.name}</span>
                    <span className="text-gray-900">{category.value.toLocaleString('en-US')}</span>
                  </div>
                  <div className="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                    <div
                      className="h-2.5 rounded-full transition-all duration-500"
                      style={{
                        width: `${(category.value / maxValue) * 100}%`,
                        backgroundColor: category.color,
                      }}
                    />
                  </div>
                </div>
              ))}
            </div>
          </CardContent>
        </Card>

        {/* مبيعات ومشتريات هذا الأسبوع */}
        <Card>
          <CardContent className="p-6">
            <h3 className="text-gray-900 mb-6">مبيعات ومشتريات هذا الأسبوع</h3>
            <ResponsiveContainer width="100%" height={300}>
              <BarChart data={weeklyData}>
                <CartesianGrid strokeDasharray="3 3" stroke="#f0f0f0" />
                <XAxis 
                  dataKey="day" 
                  tick={{ fill: '#6B7280', fontSize: 12 }}
                  axisLine={{ stroke: '#E5E7EB' }}
                />
                <YAxis 
                  tick={{ fill: '#6B7280', fontSize: 12 }}
                  axisLine={{ stroke: '#E5E7EB' }}
                  tickFormatter={(value) => `${value}M`}
                />
                <Tooltip 
                  contentStyle={{
                    backgroundColor: '#fff',
                    border: '1px solid #E5E7EB',
                    borderRadius: '8px',
                    direction: 'rtl',
                  }}
                  formatter={(value: any) => [`${value}M ر`, '']}
                  labelStyle={{ color: '#1F2937', fontWeight: 'bold' }}
                />
                <Legend 
                  wrapperStyle={{ direction: 'rtl' }}
                  formatter={(value) => value === 'sales' ? 'المبيعات' : 'المشتريات'}
                />
                <Bar dataKey="sales" fill="#5B21B6" radius={[8, 8, 0, 0]} name="sales" />
                <Bar dataKey="purchases" fill="#10B981" radius={[8, 8, 0, 0]} name="purchases" />
              </BarChart>
            </ResponsiveContainer>
          </CardContent>
        </Card>
      </div>
    </div>
  );
}

