import { useState } from 'react';
import { Search, Plus, Eye, Edit, Trash2, User, X } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Label } from '@/shared/components/ui/label';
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
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from '@/shared/components/ui/dialog';

interface Customer {
  id: string;
  name: string;
  phone: string;
  email: string;
  balance: number;
  type: 'regular' | 'credit' | 'wholesale';
  typeLabel: string;
}

export default function CustomerManagement() {
  const [searchQuery, setSearchQuery] = useState('');
  const [typeFilter, setTypeFilter] = useState('all');
  const [showAddModal, setShowAddModal] = useState(false);
  
  // Form state
  const [formData, setFormData] = useState({
    name: '',
    phone: '',
    email: '',
    customerType: 'regular',
    creditLimit: '',
    openingBalance: '',
    balanceType: 'debit',
    address: '',
    city: '',
    taxNumber: '',
  });

  // Sample customers data
  const [customers] = useState<Customer[]>([
    {
      id: '1',
      name: 'شركة الأغذية المتحدة',
      phone: '0501234567',
      email: 'contact@ufc.com',
      balance: 1500.0,
      type: 'wholesale',
      typeLabel: 'عميل جملة',
    },
    {
      id: '2',
      name: 'أحمد خالد',
      phone: '0557654321',
      email: '-',
      balance: 0,
      type: 'regular',
      typeLabel: 'عميل عادي',
    },
    {
      id: '3',
      name: 'مؤسسة النور التجارية',
      phone: '0533344455',
      email: 'info@noor.sa',
      balance: -250.0,
      type: 'credit',
      typeLabel: 'عميل آجل',
    },
    {
      id: '4',
      name: 'محمد عبدالله',
      phone: '0556677889',
      email: 'mohammed@email.com',
      balance: 0,
      type: 'regular',
      typeLabel: 'عميل عادي',
    },
    {
      id: '5',
      name: 'شركة التوزيع الشاملة',
      phone: '0544332211',
      email: 'sales@distribution.sa',
      balance: 3200.5,
      type: 'wholesale',
      typeLabel: 'عميل جملة',
    },
    {
      id: '6',
      name: 'فاطمة السعيد',
      phone: '0599887766',
      email: '-',
      balance: 0,
      type: 'regular',
      typeLabel: 'عميل عادي',
    },
    {
      id: '7',
      name: 'مؤسسة البركة للمواد الغذائية',
      phone: '0522334455',
      email: 'info@baraka.com',
      balance: 850.75,
      type: 'credit',
      typeLabel: 'عميل آجل',
    },
    {
      id: '8',
      name: 'خالد محمود',
      phone: '0511223344',
      email: 'khalid.m@example.com',
      balance: -120.0,
      type: 'credit',
      typeLabel: 'عميل آجل',
    },
    {
      id: '9',
      name: 'شركة الأسواق الكبرى',
      phone: '0566554433',
      email: 'contact@markets.sa',
      balance: 2100.0,
      type: 'wholesale',
      typeLabel: 'عميل جملة',
    },
    {
      id: '10',
      name: 'سارة أحمد',
      phone: '0588776655',
      email: '-',
      balance: 0,
      type: 'regular',
      typeLabel: 'عميل عادي',
    },
  ]);

  // Reset form
  const resetForm = () => {
    setFormData({
      name: '',
      phone: '',
      email: '',
      customerType: 'regular',
      creditLimit: '',
      openingBalance: '',
      balanceType: 'debit',
      address: '',
      city: '',
      taxNumber: '',
    });
  };

  // Handle save customer
  const handleSaveCustomer = () => {
    // Validation
    if (!formData.name || !formData.phone) {
      alert('الرجاء إدخال الاسم ورقم الجوال');
      return;
    }

    // Here you would typically send the data to your backend
    console.log('Saving customer:', formData);
    
    // Close modal and reset form
    setShowAddModal(false);
    resetForm();
  };

  // Filter customers
  const filteredCustomers = customers.filter((customer) => {
    const matchesSearch =
      customer.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
      customer.phone.includes(searchQuery);
    const matchesType = typeFilter === 'all' || customer.type === typeFilter;
    return matchesSearch && matchesType;
  });

  // Format balance display
  const formatBalance = (balance: number) => {
    if (balance === 0) {
      return {
        text: '0.00 ريال',
        color: 'text-gray-600',
      };
    } else if (balance > 0) {
      return {
        text: `مدين: ${balance.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ريال`,
        color: 'text-red-600',
      };
    } else {
      return {
        text: `دائن: ${balance.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ريال`,
        color: 'text-blue-600',
      };
    }
  };

  // Calculate statistics
  const totalCustomers = customers.length;
  const totalDebt = customers
    .filter((c) => c.balance > 0)
    .reduce((sum, c) => sum + c.balance, 0);
  const totalCredit = customers
    .filter((c) => c.balance < 0)
    .reduce((sum, c) => sum + Math.abs(c.balance), 0);

  return (
    <div className="p-8">
      {/* Header */}
      <div className="mb-8 flex items-center justify-between">
        <div>
          <h1 className="text-gray-900 mb-2">إدارة العملاء</h1>
          <p className="text-gray-600">إدارة قاعدة بيانات العملاء ومتابعة الحسابات والذمم</p>
        </div>
        <Button 
          className="bg-[#10B981] hover:bg-[#059669] text-white gap-2"
          onClick={() => setShowAddModal(true)}
        >
          <Plus className="w-5 h-5" />
          إضافة عميل جديد
        </Button>
      </div>

      {/* Statistics Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-gray-600 text-sm mb-1">إجمالي العملاء</p>
              <p className="text-2xl text-gray-900">{totalCustomers.toLocaleString('en-US')}</p>
            </div>
            <div className="w-12 h-12 bg-[#5B21B6]/10 rounded-lg flex items-center justify-center">
              <User className="w-6 h-6 text-[#5B21B6]" />
            </div>
          </div>
        </div>

        <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-gray-600 text-sm mb-1">إجمالي الذمم (مدين)</p>
              <p className="text-2xl text-red-600">
                {totalDebt.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ريال
              </p>
            </div>
            <div className="w-12 h-12 bg-red-100 rounded-lg flex items-center justify-center">
              <span className="text-2xl">↑</span>
            </div>
          </div>
        </div>

        <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-gray-600 text-sm mb-1">إجمالي الأرصدة (دائن)</p>
              <p className="text-2xl text-blue-600">
                {totalCredit.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} ريال
              </p>
            </div>
            <div className="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
              <span className="text-2xl">↓</span>
            </div>
          </div>
        </div>
      </div>

      {/* Search and Filter */}
      <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
          {/* Search */}
          <div className="relative">
            <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
            <Input
              type="text"
              placeholder="ابحث باسم العميل أو رقم الجوال..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pr-10"
            />
          </div>

          {/* Type Filter */}
          <div>
            <Select value={typeFilter} onValueChange={setTypeFilter}>
              <SelectTrigger>
                <SelectValue placeholder="فلترة حسب الفئة" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع الفئات</SelectItem>
                <SelectItem value="regular">عميل عادي</SelectItem>
                <SelectItem value="credit">عميل آجل</SelectItem>
                <SelectItem value="wholesale">عميل جملة</SelectItem>
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>

      {/* Customers Table */}
      <div className="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50">
              <TableHead className="text-right">اسم العميل</TableHead>
              <TableHead className="text-right">رقم الجوال</TableHead>
              <TableHead className="text-right">البريد الإلكتروني</TableHead>
              <TableHead className="text-right">الفئة</TableHead>
              <TableHead className="text-right">الرصيد الحالي (الذمة)</TableHead>
              <TableHead className="text-right">الإجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {filteredCustomers.length === 0 ? (
              <TableRow>
                <TableCell colSpan={6} className="text-center py-8 text-gray-500">
                  لا توجد نتائج مطابقة
                </TableCell>
              </TableRow>
            ) : (
              filteredCustomers.map((customer) => {
                const balanceInfo = formatBalance(customer.balance);
                return (
                  <TableRow key={customer.id} className="hover:bg-gray-50">
                    <TableCell>
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-[#5B21B6]/10 flex items-center justify-center">
                          <User className="w-5 h-5 text-[#5B21B6]" />
                        </div>
                        <span className="text-gray-900">{customer.name}</span>
                      </div>
                    </TableCell>
                    <TableCell className="text-gray-600" dir="ltr">
                      {customer.phone}
                    </TableCell>
                    <TableCell className="text-gray-600">
                      {customer.email}
                    </TableCell>
                    <TableCell>
                      <span className="text-sm text-gray-600">{customer.typeLabel}</span>
                    </TableCell>
                    <TableCell>
                      <span className={balanceInfo.color}>
                        {balanceInfo.text}
                      </span>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-1">
                        <Button
                          variant="ghost"
                          size="sm"
                          className="text-[#5B21B6] hover:text-[#5B21B6] hover:bg-[#5B21B6]/10"
                        >
                          <Eye className="w-4 h-4" />
                        </Button>
                        <Button
                          variant="ghost"
                          size="sm"
                          className="text-gray-600 hover:text-gray-900 hover:bg-gray-100"
                        >
                          <Edit className="w-4 h-4" />
                        </Button>
                        <Button
                          variant="ghost"
                          size="sm"
                          className="text-red-500 hover:text-red-700 hover:bg-red-50"
                        >
                          <Trash2 className="w-4 h-4" />
                        </Button>
                      </div>
                    </TableCell>
                  </TableRow>
                );
              })
            )}
          </TableBody>
        </Table>

        {/* Footer */}
        {filteredCustomers.length > 0 && (
          <div className="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <p className="text-sm text-gray-600">
              عرض {filteredCustomers.length.toLocaleString('en-US')} من {customers.length.toLocaleString('en-US')} عميل
            </p>
          </div>
        )}
      </div>

      {/* Add Customer Modal */}
      <Dialog open={showAddModal} onOpenChange={setShowAddModal}>
        <DialogContent className="max-w-2xl max-h-[90vh] overflow-y-auto">
          <DialogHeader>
            <DialogTitle className="text-right">إنشاء ملف عميل جديد</DialogTitle>
            <DialogDescription className="text-right text-gray-600">
              قم بإدخال معلومات العميل الأساسية والمالية لإنشاء ملف جديد في النظام
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-6 py-4">
            {/* Section 1: Basic Information */}
            <div className="space-y-4">
              <h3 className="text-gray-900 pb-2 border-b border-gray-200">
                المعلومات الأساسية
              </h3>
              
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                {/* Customer Name */}
                <div>
                  <Label htmlFor="customer-name" className="mb-2 block">
                    اسم العميل <span className="text-red-500">*</span>
                  </Label>
                  <Input
                    id="customer-name"
                    value={formData.name}
                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                    placeholder="أدخل اسم العميل الكامل"
                  />
                </div>

                {/* Phone Number */}
                <div>
                  <Label htmlFor="customer-phone" className="mb-2 block">
                    رقم الجوال <span className="text-red-500">*</span>
                  </Label>
                  <Input
                    id="customer-phone"
                    value={formData.phone}
                    onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                    placeholder="05xxxxxxxx"
                    dir="ltr"
                  />
                </div>

                {/* Email */}
                <div>
                  <Label htmlFor="customer-email" className="mb-2 block">
                    البريد الإلكتروني
                  </Label>
                  <Input
                    id="customer-email"
                    type="email"
                    value={formData.email}
                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                    placeholder="example@email.com"
                    dir="ltr"
                  />
                </div>

                {/* Customer Type */}
                <div>
                  <Label htmlFor="customer-type" className="mb-2 block">
                    فئة العميل
                  </Label>
                  <Select
                    value={formData.customerType}
                    onValueChange={(value) => setFormData({ ...formData, customerType: value })}
                  >
                    <SelectTrigger id="customer-type">
                      <SelectValue />
                    </SelectTrigger>
                    <SelectContent>
                      <SelectItem value="regular">عميل عادي</SelectItem>
                      <SelectItem value="credit">عميل آجل</SelectItem>
                      <SelectItem value="wholesale">عميل جملة</SelectItem>
                    </SelectContent>
                  </Select>
                </div>
              </div>
            </div>

            {/* Section 2: Financial Information (only for credit customers) */}
            {formData.customerType === 'credit' && (
              <div className="space-y-4">
                <h3 className="text-gray-900 pb-2 border-b border-gray-200">
                  المعلومات المالية
                </h3>
                
                <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                  {/* Credit Limit */}
                  <div>
                    <Label htmlFor="credit-limit" className="mb-2 block">
                      الحد الائتماني (ريال)
                    </Label>
                    <Input
                      id="credit-limit"
                      type="number"
                      value={formData.creditLimit}
                      onChange={(e) => setFormData({ ...formData, creditLimit: e.target.value })}
                      placeholder="0.00"
                      dir="ltr"
                    />
                  </div>

                  {/* Opening Balance */}
                  <div>
                    <Label htmlFor="opening-balance" className="mb-2 block">
                      الرصيد الافتتاحي (ريال)
                    </Label>
                    <div className="flex gap-2">
                      <Input
                        id="opening-balance"
                        type="number"
                        value={formData.openingBalance}
                        onChange={(e) => setFormData({ ...formData, openingBalance: e.target.value })}
                        placeholder="0.00"
                        dir="ltr"
                        className="flex-1"
                      />
                      <Select
                        value={formData.balanceType}
                        onValueChange={(value) => setFormData({ ...formData, balanceType: value })}
                      >
                        <SelectTrigger className="w-32">
                          <SelectValue />
                        </SelectTrigger>
                        <SelectContent>
                          <SelectItem value="debit">مدين</SelectItem>
                          <SelectItem value="credit">دائن</SelectItem>
                        </SelectContent>
                      </Select>
                    </div>
                  </div>
                </div>
              </div>
            )}

            {/* Section 3: Address */}
            <div className="space-y-4">
              <h3 className="text-gray-900 pb-2 border-b border-gray-200">
                العنوان
              </h3>
              
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                {/* Address */}
                <div className="md:col-span-2">
                  <Label htmlFor="address" className="mb-2 block">
                    العنوان
                  </Label>
                  <Input
                    id="address"
                    value={formData.address}
                    onChange={(e) => setFormData({ ...formData, address: e.target.value })}
                    placeholder="الشارع، الحي"
                  />
                </div>

                {/* City */}
                <div>
                  <Label htmlFor="city" className="mb-2 block">
                    المدينة
                  </Label>
                  <Input
                    id="city"
                    value={formData.city}
                    onChange={(e) => setFormData({ ...formData, city: e.target.value })}
                    placeholder="الرياض"
                  />
                </div>

                {/* Tax Number */}
                <div>
                  <Label htmlFor="tax-number" className="mb-2 block">
                    الرقم الضريبي
                  </Label>
                  <Input
                    id="tax-number"
                    value={formData.taxNumber}
                    onChange={(e) => setFormData({ ...formData, taxNumber: e.target.value })}
                    placeholder="300000000000003"
                    dir="ltr"
                  />
                </div>
              </div>
            </div>
          </div>

          {/* Modal Footer */}
          <div className="flex items-center justify-start gap-3 pt-4 border-t border-gray-200">
            <Button
              className="bg-[#10B981] hover:bg-[#059669] text-white"
              onClick={handleSaveCustomer}
            >
              حفظ العميل
            </Button>
            <Button
              variant="ghost"
              onClick={() => {
                setShowAddModal(false);
                resetForm();
              }}
              className="text-gray-600 hover:text-gray-900"
            >
              إلغاء
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}

