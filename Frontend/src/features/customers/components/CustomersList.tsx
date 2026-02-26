import { useState, useEffect } from 'react';
import {
  Users,
  TrendingUp,
  DollarSign,
  Phone,
  Calendar,
  ShoppingBag,
  Star
} from 'lucide-react';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/shared/components/ui/table';
import { Card, CardContent } from '@/shared/components/ui/card';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { TableActions, StatusBadge } from '@/shared/components/data';
import { EmptyState } from '@/shared/components/feedback';
import { TableToolbar } from '@/shared/components/layout/SubHeaderPresets';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';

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
  const { setConfig, resetConfig } = useSubHeader();
  const [searchQuery, setSearchQuery] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');

  // ✅ تعيين SubHeader عند تحميل الصفحة
  useEffect(() => {
    setConfig({
      title: 'قائمة العملاء',
      icon: '👥',
      description: 'عرض وإدارة جميع بيانات العملاء، سجل الشراء، ونقاط الولاء',
      visible: true,
      actions: (
        <TableToolbar
          searchValue={searchQuery}
          onSearchChange={setSearchQuery}
          searchPlaceholder="🔍 ابحث باسم أو رقم..."
          filterOptions={[
            { value: 'all', label: 'جميع العملاء' },
            { value: 'active', label: 'نشط' },
            { value: 'inactive', label: 'غير نشط' },
          ]}
          filterValue={statusFilter}
          onFilterChange={setStatusFilter}
          onExport={() => alert('📥 تصدير البيانات')}
          onPrint={() => window.print()}
          onAdd={() => alert('➕ إضافة عميل جديد')}
          addLabel="عميل جديد"
        />
      ),
    });

    return () => resetConfig();
  }, [searchQuery, statusFilter]); // تحديث عند تغيير البحث/الفلتر

  // Sample Customers Data
  const customers: Customer[] = [
    { id: '1', name: 'أحمد محمد العلي', phone: '+966 50 123 4567', lastPurchaseDate: '28/10/2025', totalPurchases: 15800.50, loyaltyPoints: 1580, status: 'active' },
    { id: '2', name: 'فاطمة سعيد الزهراني', phone: '+966 55 234 5678', lastPurchaseDate: '25/10/2025', totalPurchases: 12450.00, loyaltyPoints: 1245, status: 'active' },
    { id: '3', name: 'محمد عبدالله القحطاني', phone: '+966 50 345 6789', lastPurchaseDate: '30/10/2025', totalPurchases: 22100.75, loyaltyPoints: 2210, status: 'active' },
    { id: '4', name: 'نورة إبراهيم السالم', phone: '+966 56 456 7890', lastPurchaseDate: '15/09/2025', totalPurchases: 8750.25, loyaltyPoints: 875, status: 'inactive' },
    { id: '5', name: 'خالد سليمان الدوسري', phone: '+966 50 567 8901', lastPurchaseDate: '01/11/2025', totalPurchases: 18950.00, loyaltyPoints: 1895, status: 'active' },
    { id: '6', name: 'هدى حسن المطيري', phone: '+966 55 678 9012', lastPurchaseDate: '29/10/2025', totalPurchases: 11200.50, loyaltyPoints: 1120, status: 'active' },
    { id: '7', name: 'عبدالرحمن فهد الشمري', phone: '+966 50 789 0123', lastPurchaseDate: '20/08/2025', totalPurchases: 5800.00, loyaltyPoints: 580, status: 'inactive' },
    { id: '8', name: 'سارة عبدالعزيز النمر', phone: '+966 56 890 1234', lastPurchaseDate: '31/10/2025', totalPurchases: 14600.75, loyaltyPoints: 1460, status: 'active' },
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


  // Filter customers
  const filteredCustomers = customers.filter(customer => {
    const matchesSearch = customer.name.toLowerCase().includes(searchQuery.toLowerCase()) || customer.phone.includes(searchQuery);
    const matchesStatus = statusFilter === 'all' || customer.status === statusFilter;
    return matchesSearch && matchesStatus;
  });

  // Action Handlers
  const handleView = (customer: Customer) => alert(`👁️ عرض: ${customer.name}`);
  const handleEdit = (customer: Customer) => alert(`✏️ تعديل: ${customer.name}`);
  const handleDelete = (customer: Customer) => alert(`🗑️ حذف: ${customer.name}`);

  return (
    <div dir="rtl">
      {/* ✅ StatsCards - 3 بطاقات تتقاسم المساحة بالتساوي */}
      <div className="flex flex-wrap gap-4 mb-6">
        <StatsCard
          title="إجمالي العملاء"
          value={totalCustomers.toLocaleString('en-US')}
          icon={Users}
          color="indigo"
        />
        <StatsCard
          title="العملاء النشطون"
          value={activeCustomersLast30Days.toLocaleString('en-US')}
          icon={TrendingUp}
          color="blue"
        />
        <StatsCard
          title="متوسط قيمة الشراء"
          value={`${averagePurchaseValue.toLocaleString('en-US', { minimumFractionDigits: 0 })} ر.س`}
          icon={DollarSign}
          color="orange"
        />
      </div>

      {/* ═══════════ Desktop Table ═══════════ */}
      <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50 border-b border-gray-200">
              <TableHead className="text-right text-gray-700 font-semibold py-4">العميل</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">رقم الجوال</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">آخر شراء</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">إجمالي المشتريات</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">النقاط</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold w-24">الإجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {filteredCustomers.length === 0 ? (
              <TableRow>
                <TableCell colSpan={6}>
                  <EmptyState icon="search" title="لا توجد نتائج" message="جرب تغيير كلمات البحث" />
                </TableCell>
              </TableRow>
            ) : (
              filteredCustomers.map((customer) => (
                <TableRow key={customer.id} className="hover:bg-gray-50 transition-colors">
                  <TableCell className="py-4">
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white font-bold">
                        {customer.name.charAt(0)}
                      </div>
                      <div>
                        <p className="font-medium text-gray-900">{customer.name}</p>
                        <StatusBadge status={customer.status} small />
                      </div>
                    </div>
                  </TableCell>
                  <TableCell>
                    <div className="flex items-center gap-2 text-gray-600">
                      <Phone className="w-4 h-4 text-gray-400" />
                      {customer.phone}
                    </div>
                  </TableCell>
                  <TableCell>
                    <div className="flex items-center gap-2 text-gray-600">
                      <Calendar className="w-4 h-4 text-gray-400" />
                      {customer.lastPurchaseDate}
                    </div>
                  </TableCell>
                  <TableCell>
                    <div className="flex items-center gap-2">
                      <ShoppingBag className="w-4 h-4 text-[#5B21B6]" />
                      <span className="font-semibold text-gray-900">
                        {customer.totalPurchases.toLocaleString('en-US')} ر.س
                      </span>
                    </div>
                  </TableCell>
                  <TableCell>
                    <div className="flex items-center gap-2">
                      <Star className="w-4 h-4 text-yellow-500 fill-yellow-500" />
                      <span className="font-medium">{customer.loyaltyPoints}</span>
                    </div>
                  </TableCell>
                  <TableCell>
                    <TableActions
                      onView={() => handleView(customer)}
                      onEdit={() => handleEdit(customer)}
                      onDelete={() => handleDelete(customer)}
                      deleteConfirmMessage={`حذف ${customer.name}؟`}
                    />
                  </TableCell>
                </TableRow>
              ))
            )}
          </TableBody>
        </Table>
      </div>

      {/* ═══════════ Mobile Cards ═══════════ */}
      <div className="md:hidden space-y-4">
        {filteredCustomers.length === 0 ? (
          <Card>
            <CardContent className="py-8">
              <EmptyState icon="search" title="لا توجد نتائج" message="جرب تغيير كلمات البحث" />
            </CardContent>
          </Card>
        ) : (
          filteredCustomers.map((customer) => (
            <Card key={customer.id} className="overflow-hidden">
              <CardContent className="p-4">
                <div className="flex items-center justify-between mb-3">
                  <div className="flex items-center gap-3">
                    <div className="w-12 h-12 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white font-bold">
                      {customer.name.charAt(0)}
                    </div>
                    <div>
                      <p className="font-semibold text-gray-900">{customer.name}</p>
                      <StatusBadge status={customer.status} small />
                    </div>
                  </div>
                  <TableActions
                    onView={() => handleView(customer)}
                    onEdit={() => handleEdit(customer)}
                    onDelete={() => handleDelete(customer)}
                    asDropdown
                  />
                </div>
                <div className="grid grid-cols-2 gap-3 text-sm">
                  <div className="flex items-center gap-2 text-gray-600">
                    <Phone className="w-4 h-4" />
                    {customer.phone}
                  </div>
                  <div className="flex items-center gap-2 text-gray-600">
                    <Calendar className="w-4 h-4" />
                    {customer.lastPurchaseDate}
                  </div>
                  <div className="flex items-center gap-2 font-semibold text-[#5B21B6]">
                    <ShoppingBag className="w-4 h-4" />
                    {customer.totalPurchases.toLocaleString('en-US')} ر.س
                  </div>
                  <div className="flex items-center gap-2">
                    <Star className="w-4 h-4 text-yellow-500 fill-yellow-500" />
                    {customer.loyaltyPoints} نقطة
                  </div>
                </div>
              </CardContent>
            </Card>
          ))
        )}
      </div>
    </div>
  );
}
