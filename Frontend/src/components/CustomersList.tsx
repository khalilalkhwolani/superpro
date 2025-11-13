import { useState } from 'react';
import { 
  Plus,
  Users,
  TrendingUp,
  DollarSign,
  Trophy,
  Search,
  Filter,
  Eye,
  Edit,
  Trash2,
  Phone,
  Calendar,
  ShoppingBag,
  Star
} from 'lucide-react';
import { Button } from './ui/button';
import { Card, CardContent } from './ui/card';
import { Input } from './ui/input';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from './ui/table';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from './ui/select';
import { Badge } from './ui/badge';

interface Customer {
  id: string;
  name: string;
  phone: string;
  lastPurchaseDate: string;
  totalPurchases: number;
  loyaltyPoints: number;
  status: 'active' | 'inactive';
}

export default function CustomersList() {
  const [searchQuery, setSearchQuery] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');

  // Sample Customers Data
  const customers: Customer[] = [
    {
      id: '1',
      name: 'أحمد محمد العلي',
      phone: '+966 50 123 4567',
      lastPurchaseDate: '28/10/2025',
      totalPurchases: 15800.50,
      loyaltyPoints: 1580,
      status: 'active',
    },
    {
      id: '2',
      name: 'فاطمة سعيد الزهراني',
      phone: '+966 55 234 5678',
      lastPurchaseDate: '25/10/2025',
      totalPurchases: 12450.00,
      loyaltyPoints: 1245,
      status: 'active',
    },
    {
      id: '3',
      name: 'محمد عبدالله القحطاني',
      phone: '+966 50 345 6789',
      lastPurchaseDate: '30/10/2025',
      totalPurchases: 22100.75,
      loyaltyPoints: 2210,
      status: 'active',
    },
    {
      id: '4',
      name: 'نورة إبراهيم السالم',
      phone: '+966 56 456 7890',
      lastPurchaseDate: '15/09/2025',
      totalPurchases: 8750.25,
      loyaltyPoints: 875,
      status: 'inactive',
    },
    {
      id: '5',
      name: 'خالد سليمان الدوسري',
      phone: '+966 50 567 8901',
      lastPurchaseDate: '01/11/2025',
      totalPurchases: 18950.00,
      loyaltyPoints: 1895,
      status: 'active',
    },
    {
      id: '6',
      name: 'هدى حسن المطيري',
      phone: '+966 55 678 9012',
      lastPurchaseDate: '29/10/2025',
      totalPurchases: 11200.50,
      loyaltyPoints: 1120,
      status: 'active',
    },
    {
      id: '7',
      name: 'عبدالرحمن فهد الشمري',
      phone: '+966 50 789 0123',
      lastPurchaseDate: '20/08/2025',
      totalPurchases: 5800.00,
      loyaltyPoints: 580,
      status: 'inactive',
    },
    {
      id: '8',
      name: 'سارة عبدالعزيز النمر',
      phone: '+966 56 890 1234',
      lastPurchaseDate: '31/10/2025',
      totalPurchases: 14600.75,
      loyaltyPoints: 1460,
      status: 'active',
    },
    {
      id: '9',
      name: 'يوسف علي الغامدي',
      phone: '+966 50 901 2345',
      lastPurchaseDate: '27/10/2025',
      totalPurchases: 9850.25,
      loyaltyPoints: 985,
      status: 'active',
    },
    {
      id: '10',
      name: 'منى راشد الحربي',
      phone: '+966 55 012 3456',
      lastPurchaseDate: '10/10/2025',
      totalPurchases: 7500.00,
      loyaltyPoints: 750,
      status: 'active',
    },
  ];

  // Calculate KPIs
  const totalCustomers = customers.length;
  
  const activeCustomersLast30Days = customers.filter(c => {
    const purchaseDate = new Date(c.lastPurchaseDate.split('/').reverse().join('-'));
    const thirtyDaysAgo = new Date();
    thirtyDaysAgo.setDate(thirtyDaysAgo.getDate() - 30);
    return purchaseDate >= thirtyDaysAgo;
  }).length;

  const averagePurchaseValue = customers.reduce((sum, c) => sum + c.totalPurchases, 0) / customers.length;

  const topCustomer = customers.sort((a, b) => b.totalPurchases - a.totalPurchases)[0]?.name || 'لا يوجد';

  // Filter customers
  const filteredCustomers = customers.filter(customer => {
    const matchesSearch = 
      customer.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
      customer.phone.includes(searchQuery);
    const matchesStatus = statusFilter === 'all' || customer.status === statusFilter;
    return matchesSearch && matchesStatus;
  });

  return (
    <div className="p-4 md:p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex flex-col lg:flex-row lg:items-start lg:justify-between mb-8 gap-4">
        <div>
          <h1 className="text-[#5B21B6] mb-2 text-right">👥 قائمة العملاء</h1>
          <p className="text-gray-600">
            عرض وإدارة جميع بيانات العملاء، سجل الشراء، ونقاط الولاء
          </p>
        </div>
        <Button 
          className="bg-[#10B981] hover:bg-[#059669] text-white"
          onClick={() => alert('📝 فتح نموذج إضافة عميل جديد')}
        >
          <Plus className="w-4 h-4 ml-2" />
          إضافة عميل جديد
        </Button>
      </div>

      {/* KPI Cards Row */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        {/* Card 1: Total Customers - Purple */}
        <Card className="bg-gradient-to-br from-indigo-400 to-indigo-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي العملاء</p>
                <h3 className="mb-1">{totalCustomers.toLocaleString('en-US')}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Users className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2: Active Customers - Blue */}
        <Card className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">العملاء النشطون (آخر 30 يوم)</p>
                <h3 className="mb-1">{activeCustomersLast30Days.toLocaleString('en-US')}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <TrendingUp className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3: Average Purchase Value - Orange */}
        <Card className="bg-gradient-to-br from-orange-400 to-orange-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">متوسط قيمة الشراء</p>
                <h3 className="mb-1">
                  {averagePurchaseValue.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                </h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <DollarSign className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 4: Top Customer - Green */}
        <Card className="bg-gradient-to-br from-emerald-400 to-emerald-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">أعلى عميل من حيث المشتريات</p>
                <h3 className="mb-1 text-lg">{topCustomer}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Trophy className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Search & Filter Bar */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div className="flex flex-col md:flex-row gap-3">
          {/* Search Input */}
          <div className="flex-1 relative">
            <Search className="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400" />
            <Input
              type="text"
              placeholder="🔍 ابحث باسم العميل أو رقم الجوال..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pr-10"
            />
          </div>

          {/* Status Filter */}
          <div className="w-full md:w-56">
            <Select value={statusFilter} onValueChange={setStatusFilter}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <Filter className="w-4 h-4" />
                  <SelectValue placeholder="حالة العميل" />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع العملاء</SelectItem>
                <SelectItem value="active">نشط</SelectItem>
                <SelectItem value="inactive">غير نشط</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>

      {/* Desktop Table View */}
      <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-purple-50 to-blue-50 border-b border-gray-200">
                <TableHead className="text-right text-gray-700 font-semibold">اسم العميل</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">رقم الجوال</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">آخر تاريخ شراء</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">إجمالي المشتريات</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">نقاط الولاء</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">الإجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {filteredCustomers.length === 0 ? (
                <TableRow>
                  <TableCell colSpan={6} className="text-center py-8 text-gray-500">
                    لا توجد نتائج مطابقة للبحث
                  </TableCell>
                </TableRow>
              ) : (
                filteredCustomers.map((customer) => (
                  <TableRow 
                    key={customer.id}
                    className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell>
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white">
                          <Users className="w-5 h-5" />
                        </div>
                        <div>
                          <p className="font-medium text-gray-900">{customer.name}</p>
                          <Badge 
                            className={`mt-1 text-xs ${
                              customer.status === 'active'
                                ? 'bg-green-100 text-green-800 border-green-300'
                                : 'bg-gray-100 text-gray-800 border-gray-300'
                            } border`}
                          >
                            {customer.status === 'active' ? 'نشط' : 'غير نشط'}
                          </Badge>
                        </div>
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2 text-gray-700">
                        <Phone className="w-4 h-4 text-gray-400" />
                        {customer.phone}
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
                        <span className="font-semibold text-gray-900">
                          {customer.totalPurchases.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                        </span>
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2">
                        <Star className="w-4 h-4 text-yellow-500 fill-yellow-500" />
                        <span className="font-medium text-gray-900">
                          {customer.loyaltyPoints.toLocaleString('en-US')}
                        </span>
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2">
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 hover:bg-blue-50 hover:text-blue-600"
                          onClick={() => alert(`👁️ عرض الملف الشخصي: ${customer.name}`)}
                        >
                          <Eye className="w-4 h-4" />
                        </Button>
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 hover:bg-green-50 hover:text-green-600"
                          onClick={() => alert(`✏️ تعديل بيانات: ${customer.name}`)}
                        >
                          <Edit className="w-4 h-4" />
                        </Button>
                        <Button
                          variant="ghost"
                          size="sm"
                          className="h-8 w-8 p-0 hover:bg-red-50 hover:text-red-600"
                          onClick={() => {
                            if (confirm(`هل أنت متأكد من حذف العميل: ${customer.name}؟`)) {
                              alert(`🗑️ تم حذف العميل: ${customer.name}`);
                            }
                          }}
                        >
                          <Trash2 className="w-4 h-4" />
                        </Button>
                      </div>
                    </TableCell>
                  </TableRow>
                ))
              )}
            </TableBody>
          </Table>
        </div>
      </div>

      {/* Mobile Card View */}
      <div className="md:hidden space-y-4">
        {filteredCustomers.length === 0 ? (
          <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center text-gray-500">
            لا توجد نتائج مطابقة للبحث
          </div>
        ) : (
          filteredCustomers.map((customer) => (
            <div
              key={customer.id}
              className="bg-white rounded-xl shadow-sm border border-gray-200 p-4"
            >
              {/* Customer Header */}
              <div className="flex items-start justify-between mb-3 pb-3 border-b border-gray-100">
                <div className="flex items-center gap-3 flex-1">
                  <div className="w-12 h-12 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center flex-shrink-0">
                    <Users className="w-5 h-5 text-white" />
                  </div>
                  <div className="flex-1 min-w-0">
                    <p className="font-semibold text-gray-900 truncate">{customer.name}</p>
                    <Badge 
                      className={`mt-1 text-xs ${
                        customer.status === 'active'
                          ? 'bg-green-100 text-green-800 border-green-300'
                          : 'bg-gray-100 text-gray-800 border-gray-300'
                      } border`}
                    >
                      {customer.status === 'active' ? 'نشط' : 'غير نشط'}
                    </Badge>
                  </div>
                </div>
              </div>

              {/* Main Info - Total Purchases (Prominent) */}
              <div className="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg p-3 mb-3 border border-purple-200">
                <div className="flex items-center justify-between">
                  <span className="text-sm text-gray-600">إجمالي المشتريات:</span>
                  <div className="flex items-center gap-2">
                    <ShoppingBag className="w-4 h-4 text-[#5B21B6]" />
                    <span className="font-semibold text-[#5B21B6]">
                      {customer.totalPurchases.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                    </span>
                  </div>
                </div>
              </div>

              {/* Additional Details */}
              <div className="space-y-2 mb-3">
                <div className="flex items-center justify-between text-sm">
                  <span className="text-gray-500">رقم الجوال:</span>
                  <div className="flex items-center gap-1 text-gray-700">
                    <Phone className="w-4 h-4 text-gray-400" />
                    <span>{customer.phone}</span>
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
                  <span className="text-gray-500">نقاط الولاء:</span>
                  <div className="flex items-center gap-1">
                    <Star className="w-4 h-4 text-yellow-500 fill-yellow-500" />
                    <span className="font-medium text-gray-900">
                      {customer.loyaltyPoints.toLocaleString('en-US')}
                    </span>
                  </div>
                </div>
              </div>

              {/* Actions */}
              <div className="flex items-center gap-2 pt-3 border-t border-gray-100">
                <Button
                  variant="outline"
                  size="sm"
                  className="flex-1 text-blue-600 border-blue-300 hover:bg-blue-50"
                  onClick={() => alert(`👁️ عرض الملف الشخصي: ${customer.name}`)}
                >
                  <Eye className="w-4 h-4 ml-2" />
                  عرض
                </Button>
                <Button
                  variant="outline"
                  size="sm"
                  className="flex-1 text-green-600 border-green-300 hover:bg-green-50"
                  onClick={() => alert(`✏️ تعديل بيانات: ${customer.name}`)}
                >
                  <Edit className="w-4 h-4 ml-2" />
                  تعديل
                </Button>
                <Button
                  variant="outline"
                  size="sm"
                  className="flex-1 text-red-600 border-red-300 hover:bg-red-50"
                  onClick={() => {
                    if (confirm(`هل أنت متأكد من حذف العميل: ${customer.name}؟`)) {
                      alert(`🗑️ تم حذف العميل: ${customer.name}`);
                    }
                  }}
                >
                  <Trash2 className="w-4 h-4 ml-2" />
                  حذف
                </Button>
              </div>
            </div>
          ))
        )}
      </div>
    </div>
  );
}
