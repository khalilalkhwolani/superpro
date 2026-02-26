import { useState } from 'react';
import { Search, Eye, Edit, Trash2, Calendar, Download, Paperclip, Plus, DollarSign, Users, FileText, Wrench } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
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
import AddExpenseModal from './AddExpenseModal';

interface Expense {
  id: string;
  date: string;
  description: string;
  category: string;
  amount: number;
  paymentMethod: string;
  hasAttachment: boolean;
}

export default function ExpensesManagement() {
  const [searchQuery, setSearchQuery] = useState('');
  const [categoryFilter, setCategoryFilter] = useState('all');
  const [dateRange, setDateRange] = useState('all');
  const [isAddModalOpen, setIsAddModalOpen] = useState(false);

  // Mock data for expenses
  const expenses: Expense[] = [
    {
      id: '1',
      date: '02/11/2025',
      description: 'راتب الموظف أحمد المصري - شهر أكتوبر',
      category: 'رواتب وأجور',
      amount: 4500.0,
      paymentMethod: 'تحويل بنكي',
      hasAttachment: true,
    },
    {
      id: '2',
      date: '01/11/2025',
      description: 'فاتورة كهرباء - شهر أكتوبر',
      category: 'فواتير خدمات',
      amount: 1250.5,
      paymentMethod: 'نقدي',
      hasAttachment: true,
    },
    {
      id: '3',
      date: '31/10/2025',
      description: 'صيانة أجهزة التبريد',
      category: 'صيانة',
      amount: 850.0,
      paymentMethod: 'نقدي',
      hasAttachment: false,
    },
    {
      id: '4',
      date: '30/10/2025',
      description: 'إيجار المحل - شهر نوفمبر',
      category: 'إيجار',
      amount: 12000.0,
      paymentMethod: 'تحويل بنكي',
      hasAttachment: true,
    },
    {
      id: '5',
      date: '29/10/2025',
      description: 'راتب الموظفة سارة علي - شهر أكتوبر',
      category: 'رواتب وأجور',
      amount: 3800.0,
      paymentMethod: 'تحويل بنكي',
      hasAttachment: true,
    },
    {
      id: '6',
      date: '28/10/2025',
      description: 'فاتورة مياه - شهر أكتوبر',
      category: 'فواتير خدمات',
      amount: 320.0,
      paymentMethod: 'نقدي',
      hasAttachment: true,
    },
    {
      id: '7',
      date: '27/10/2025',
      description: 'مواد تنظيف ومستلزمات',
      category: 'مستلزمات',
      amount: 450.75,
      paymentMethod: 'نقدي',
      hasAttachment: false,
    },
    {
      id: '8',
      date: '26/10/2025',
      description: 'اشتراك الإنترنت - شهر نوفمبر',
      category: 'فواتير خدمات',
      amount: 299.0,
      paymentMethod: 'بطاقة ائتمان',
      hasAttachment: true,
    },
    {
      id: '9',
      date: '25/10/2025',
      description: 'صيانة دورية لنظام التكييف',
      category: 'صيانة',
      amount: 1200.0,
      paymentMethod: 'نقدي',
      hasAttachment: true,
    },
    {
      id: '10',
      date: '24/10/2025',
      description: 'راتب الموظف محمد خالد - شهر أكتوبر',
      category: 'رواتب وأجور',
      amount: 4200.0,
      paymentMethod: 'تحويل بنكي',
      hasAttachment: true,
    },
  ];

  // Filter expenses based on search and filters
  const filteredExpenses = expenses.filter((expense) => {
    const matchesSearch = expense.description.toLowerCase().includes(searchQuery.toLowerCase()) ||
      expense.category.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesCategory = categoryFilter === 'all' || expense.category === categoryFilter;
    return matchesSearch && matchesCategory;
  });

  // Calculate total expenses
  const totalExpenses = filteredExpenses.reduce((sum, expense) => sum + expense.amount, 0);

  const formatCurrency = (value: number) => {
    return value.toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  };

  const getCategoryBadgeColor = (category: string) => {
    switch (category) {
      case 'رواتب وأجور':
        return 'bg-purple-100 text-purple-700';
      case 'فواتير خدمات':
        return 'bg-blue-100 text-blue-700';
      case 'صيانة':
        return 'bg-orange-100 text-orange-700';
      case 'إيجار':
        return 'bg-red-100 text-red-700';
      case 'مستلزمات':
        return 'bg-green-100 text-green-700';
      default:
        return 'bg-gray-100 text-gray-700';
    }
  };

  return (
    <div className="p-8">
      {/* Header */}
      <div className="mb-8 flex items-center justify-between">
        <div>
          <h1 className="text-gray-900 mb-2">إدارة المصروفات</h1>
          <p className="text-gray-600">تتبع وإدارة جميع مصروفات السوبرماركت</p>
        </div>
        <Button 
          onClick={() => setIsAddModalOpen(true)}
          className="bg-[#10B981] hover:bg-[#059669] text-white gap-2"
        >
          <Plus className="w-5 h-5" />
          إضافة مصروف جديد
        </Button>
      </div>

      {/* Stats Cards */}
      <div className="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
        {/* Total Expenses Card */}
        <div className="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] shadow-lg hover:shadow-xl transition-all">
          <div className="flex items-start justify-between">
            <div className="flex-1">
              <div className="text-white text-3xl mb-2">{formatCurrency(totalExpenses)}</div>
              <div className="text-white mb-1">إجمالي المصروفات</div>
              <div className="text-white/70 text-sm">(للفترة المحددة)</div>
            </div>
            <div className="w-16 h-16 rounded-2xl bg-white/25 flex items-center justify-center mr-4">
              <DollarSign className="w-8 h-8 text-white" />
            </div>
          </div>
        </div>

        {/* Salaries Card */}
        <div className="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-[#EC4899] to-[#F472B6] shadow-lg hover:shadow-xl transition-all">
          <div className="flex items-start justify-between">
            <div className="flex-1">
              <div className="text-white text-3xl mb-2">
                {formatCurrency(expenses.filter(e => e.category === 'رواتب وأجور').reduce((sum, e) => sum + e.amount, 0))}
              </div>
              <div className="text-white mb-1">إجمالي الرواتب</div>
              <div className="text-white/70 text-sm">(الموظفين)</div>
            </div>
            <div className="w-16 h-16 rounded-2xl bg-white/25 flex items-center justify-center mr-4">
              <Users className="w-8 h-8 text-white" />
            </div>
          </div>
        </div>

        {/* Bills Card */}
        <div className="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-[#10B981] to-[#34D399] shadow-lg hover:shadow-xl transition-all">
          <div className="flex items-start justify-between">
            <div className="flex-1">
              <div className="text-white text-3xl mb-2">
                {formatCurrency(expenses.filter(e => e.category === 'فواتير خدمات').reduce((sum, e) => sum + e.amount, 0))}
              </div>
              <div className="text-white mb-1">إجمالي الفواتير</div>
              <div className="text-white/70 text-sm">(الخدمات)</div>
            </div>
            <div className="w-16 h-16 rounded-2xl bg-white/25 flex items-center justify-center mr-4">
              <FileText className="w-8 h-8 text-white" />
            </div>
          </div>
        </div>

        {/* Maintenance Card */}
        <div className="relative overflow-hidden rounded-2xl p-6 bg-gradient-to-br from-[#F59E0B] to-[#FBBF24] shadow-lg hover:shadow-xl transition-all">
          <div className="flex items-start justify-between">
            <div className="flex-1">
              <div className="text-white text-3xl mb-2">
                {formatCurrency(expenses.filter(e => e.category === 'صيانة').reduce((sum, e) => sum + e.amount, 0))}
              </div>
              <div className="text-white mb-1">إجمالي الصيانة</div>
              <div className="text-white/70 text-sm">(الإصلاحات)</div>
            </div>
            <div className="w-16 h-16 rounded-2xl bg-white/25 flex items-center justify-center mr-4">
              <Wrench className="w-8 h-8 text-white" />
            </div>
          </div>
        </div>
      </div>

      {/* Search and Filters */}
      <div className="bg-white p-6 rounded-lg shadow-sm mb-6">
        <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
          {/* Search */}
          <div className="relative md:col-span-2">
            <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
            <Input
              type="text"
              placeholder="ابحث في وصف المصروف..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pr-10"
            />
          </div>

          {/* Category Filter */}
          <Select value={categoryFilter} onValueChange={setCategoryFilter}>
            <SelectTrigger>
              <SelectValue placeholder="فلترة حسب البند" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">جميع البنود</SelectItem>
              <SelectItem value="رواتب وأجور">رواتب وأجور</SelectItem>
              <SelectItem value="فواتير خدمات">فواتير خدمات</SelectItem>
              <SelectItem value="صيانة">صيانة</SelectItem>
              <SelectItem value="إيجار">إيجار</SelectItem>
              <SelectItem value="مستلزمات">مستلزمات</SelectItem>
            </SelectContent>
          </Select>

          {/* Date Range Filter */}
          <Select value={dateRange} onValueChange={setDateRange}>
            <SelectTrigger>
              <SelectValue placeholder="الفترة الزمنية" />
            </SelectTrigger>
            <SelectContent>
              <SelectItem value="all">جميع الفترات</SelectItem>
              <SelectItem value="today">اليوم</SelectItem>
              <SelectItem value="week">هذا الأسبوع</SelectItem>
              <SelectItem value="month">هذا الشهر</SelectItem>
              <SelectItem value="year">هذا العام</SelectItem>
            </SelectContent>
          </Select>
        </div>

        <div className="flex items-center gap-3 mt-4">
          <Button variant="outline" className="gap-2">
            <Download className="w-4 h-4" />
            تصدير Excel
          </Button>
          <Button variant="outline" className="gap-2">
            <Download className="w-4 h-4" />
            تصدير PDF
          </Button>
        </div>
      </div>

      {/* Expenses Table */}
      <div className="bg-white rounded-lg shadow-sm overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50">
              <TableHead className="text-right">التاريخ</TableHead>
              <TableHead className="text-right">الوصف / البيان</TableHead>
              <TableHead className="text-right">بند المصروف</TableHead>
              <TableHead className="text-right">المبلغ</TableHead>
              <TableHead className="text-right">طريقة الدفع</TableHead>
              <TableHead className="text-right">المرفقات</TableHead>
              <TableHead className="text-right">إجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {filteredExpenses.map((expense) => (
              <TableRow key={expense.id} className="hover:bg-gray-50">
                <TableCell className="text-gray-900">
                  {expense.date}
                </TableCell>
                <TableCell className="text-gray-900">
                  {expense.description}
                </TableCell>
                <TableCell>
                  <Badge className={getCategoryBadgeColor(expense.category)}>
                    {expense.category}
                  </Badge>
                </TableCell>
                <TableCell className="text-gray-900">
                  {formatCurrency(expense.amount)} ر.س
                </TableCell>
                <TableCell className="text-gray-600">
                  {expense.paymentMethod}
                </TableCell>
                <TableCell>
                  {expense.hasAttachment ? (
                    <div className="flex items-center gap-2">
                      <Paperclip className="w-4 h-4 text-[#5B21B6]" />
                      <button className="text-[#5B21B6] hover:underline text-sm">
                        عرض
                      </button>
                    </div>
                  ) : (
                    <span className="text-gray-400 text-sm">لا يوجد</span>
                  )}
                </TableCell>
                <TableCell>
                  <div className="flex items-center gap-2">
                    <button
                      className="p-2 hover:bg-gray-100 rounded-lg transition-colors"
                      title="تعديل"
                    >
                      <Edit className="w-4 h-4 text-gray-600" />
                    </button>
                    <button
                      className="p-2 hover:bg-red-50 rounded-lg transition-colors"
                      title="حذف"
                    >
                      <Trash2 className="w-4 h-4 text-red-600" />
                    </button>
                  </div>
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>

        {filteredExpenses.length === 0 && (
          <div className="text-center py-12">
            <p className="text-gray-500">لا توجد مصروفات مطابقة للبحث</p>
          </div>
        )}

        {/* Table Footer with Total */}
        {filteredExpenses.length > 0 && (
          <div className="bg-gray-50 border-t border-gray-200 p-4">
            <div className="flex justify-between items-center">
              <span className="text-gray-700">إجمالي المصروفات المعروضة:</span>
              <span className="text-[#5B21B6]">
                {formatCurrency(totalExpenses)} ر.س
              </span>
            </div>
          </div>
        )}
      </div>

      {/* Add Expense Modal */}
      <AddExpenseModal 
        isOpen={isAddModalOpen}
        onClose={() => setIsAddModalOpen(false)}
      />
    </div>
  );
}

