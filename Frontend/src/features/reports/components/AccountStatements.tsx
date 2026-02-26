import { useState } from 'react';
import { 
  Search, 
  Plus, 
  Printer, 
  Eye, 
  Mail, 
  DollarSign,
  User,
  Users,
  Building2,
  TrendingUp,
  TrendingDown,
  Filter,
  Calendar,
  CreditCard
} from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Card, CardContent } from '@/shared/components/ui/card';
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
import { Label } from '@/shared/components/ui/label';
import { Badge } from '@/shared/components/ui/badge';

interface Account {
  id: string;
  name: string;
  type: 'customer-debit' | 'customer-credit' | 'supplier';
  typeLabel: string;
  balance: number;
  lastTransaction: string;
  phone?: string;
}

interface AccountStatementsProps {
  onViewStatement?: (accountId: string, accountName: string) => void;
}

export default function AccountStatements({ onViewStatement }: AccountStatementsProps) {
  const [searchQuery, setSearchQuery] = useState('');
  const [accountTypeFilter, setAccountTypeFilter] = useState('all');
  const [selectedAccount, setSelectedAccount] = useState<string | null>(null);
  const [isPaymentModalOpen, setIsPaymentModalOpen] = useState(false);
  const [paymentAccountName, setPaymentAccountName] = useState('');
  const [paymentAmount, setPaymentAmount] = useState('');
  const [paymentMethod, setPaymentMethod] = useState('');

  // Sample Accounts Data
  const accounts: Account[] = [
    {
      id: '1',
      name: 'شركة المواد الغذائية الكبرى',
      type: 'customer-debit',
      typeLabel: 'عميل آجل',
      balance: 25400.50,
      lastTransaction: '28/10/2025',
      phone: '0501234567',
    },
    {
      id: '2',
      name: 'محمد علي التجاري',
      type: 'customer-debit',
      typeLabel: 'عميل آجل',
      balance: 18150.00,
      lastTransaction: '30/10/2025',
      phone: '0559876543',
    },
    {
      id: '3',
      name: 'مؤسسة النور للتموين',
      type: 'customer-debit',
      typeLabel: 'عميل آجل',
      balance: 15800.75,
      lastTransaction: '29/10/2025',
      phone: '0551112222',
    },
    {
      id: '4',
      name: 'سوبرماركت الفجر',
      type: 'customer-credit',
      typeLabel: 'رصيد دائن',
      balance: -3250.00,
      lastTransaction: '01/11/2025',
      phone: '0503334444',
    },
    {
      id: '5',
      name: 'شركة البركة التجارية',
      type: 'customer-debit',
      typeLabel: 'عميل آجل',
      balance: 9420.00,
      lastTransaction: '27/10/2025',
      phone: '0565556666',
    },
    {
      id: '6',
      name: 'مورد الطازج للخضروات',
      type: 'supplier',
      typeLabel: 'مورد',
      balance: -12500.00,
      lastTransaction: '31/10/2025',
      phone: '0507778888',
    },
    {
      id: '7',
      name: 'أحمد السعيد',
      type: 'customer-debit',
      typeLabel: 'عميل آجل',
      balance: 5420.50,
      lastTransaction: '01/11/2025',
      phone: '0559990000',
    },
    {
      id: '8',
      name: 'مؤسسة الأمل للتجارة',
      type: 'customer-debit',
      typeLabel: 'عميل آجل',
      balance: 8975.25,
      lastTransaction: '30/10/2025',
      phone: '0501112233',
    },
    {
      id: '9',
      name: 'شركة الإمداد الغذائي',
      type: 'supplier',
      typeLabel: 'مورد',
      balance: -8750.00,
      lastTransaction: '29/10/2025',
      phone: '0554445555',
    },
    {
      id: '10',
      name: 'سارة الأحمد',
      type: 'customer-credit',
      typeLabel: 'رصيد دائن',
      balance: -1850.00,
      lastTransaction: '28/10/2025',
      phone: '0567778899',
    },
  ];

  // Filter accounts based on search and type
  const filteredAccounts = accounts.filter((account) => {
    const matchesSearch = account.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                         account.phone?.includes(searchQuery);
    
    const matchesType = accountTypeFilter === 'all' ||
                       (accountTypeFilter === 'customer-debit' && account.type === 'customer-debit') ||
                       (accountTypeFilter === 'customer-credit' && account.type === 'customer-credit') ||
                       (accountTypeFilter === 'supplier' && account.type === 'supplier');
    
    return matchesSearch && matchesType;
  });

  // Get account type icon
  const getAccountTypeIcon = (type: string) => {
    switch (type) {
      case 'customer-debit':
      case 'customer-credit':
        return <User className="w-4 h-4" />;
      case 'supplier':
        return <Building2 className="w-4 h-4" />;
      default:
        return <User className="w-4 h-4" />;
    }
  };

  // Get account type color
  const getAccountTypeColor = (type: string) => {
    switch (type) {
      case 'customer-debit':
        return 'bg-blue-100 text-blue-700 border-blue-200';
      case 'customer-credit':
        return 'bg-green-100 text-green-700 border-green-200';
      case 'supplier':
        return 'bg-purple-100 text-purple-700 border-purple-200';
      default:
        return 'bg-gray-100 text-gray-700 border-gray-200';
    }
  };

  // Format balance with color
  const formatBalance = (balance: number) => {
    const isDebit = balance > 0;
    const color = isDebit ? 'text-[#EF4444]' : 'text-[#10B981]';
    const icon = isDebit ? <TrendingUp className="w-4 h-4" /> : <TrendingDown className="w-4 h-4" />;
    
    return (
      <div className={`flex items-center gap-2 ${color} font-semibold`}>
        {icon}
        <span>{Math.abs(balance).toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س</span>
      </div>
    );
  };

  // Handle view statement
  const handleViewStatement = (accountId: string, accountName: string) => {
    if (onViewStatement) {
      onViewStatement(accountId, accountName);
    } else {
      alert(`🔍 عرض كشف حساب: ${accountName}\n\nسيتم الانتقال إلى صفحة الكشف التفصيلي...`);
    }
  };

  // Handle send reminder
  const handleSendReminder = (accountName: string) => {
    alert(`✉️ إرسال تذكير إلى: ${accountName}\n\nتم إرسال رسالة تذكير بالدين المستحق.`);
  };

  // Handle register payment
  const handleRegisterPayment = (accountName: string) => {
    setPaymentAccountName(accountName);
    setIsPaymentModalOpen(true);
  };

  // Handle payment submission
  const handlePaymentSubmit = () => {
    if (paymentAccountName && paymentAmount && paymentMethod) {
      alert(`✅ تم تسجيل الدفعة بنجاح!\nالحساب: ${paymentAccountName}\nالمبلغ: ${paymentAmount} ر.س\nطريقة الدفع: ${paymentMethod}`);
      setIsPaymentModalOpen(false);
      setPaymentAccountName('');
      setPaymentAmount('');
      setPaymentMethod('');
    }
  };

  return (
    <div className="p-4 md:p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2 text-right">🧾 كشوفات الحساب</h1>
        <p className="text-gray-600">
          عرض وتحليل جميع الحركات المالية للعملاء والموردين
        </p>
      </div>

      {/* Filter & Action Bar */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6">
        <div className="flex flex-col lg:flex-row gap-3">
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

          {/* Account Type Filter */}
          <div className="w-full lg:w-64">
            <Select value={accountTypeFilter} onValueChange={setAccountTypeFilter}>
              <SelectTrigger>
                <div className="flex items-center gap-2">
                  <Filter className="w-4 h-4" />
                  <SelectValue />
                </div>
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع الحسابات</SelectItem>
                <SelectItem value="customer-debit">العملاء المدينون</SelectItem>
                <SelectItem value="customer-credit">العملاء الدائنون</SelectItem>
                <SelectItem value="supplier">الموردون</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Action Buttons */}
          <div className="flex gap-2">
            <Button 
              className="flex-1 lg:flex-none bg-[#10B981] hover:bg-[#059669] text-white"
              onClick={() => {
                setPaymentAccountName('');
                setIsPaymentModalOpen(true);
              }}
            >
              <Plus className="w-4 h-4 ml-2" />
              <span className="hidden sm:inline">تسجيل دفعة</span>
              <span className="sm:hidden">دفعة</span>
            </Button>
            <Button 
              variant="outline"
              className="flex-1 lg:flex-none"
              disabled={!selectedAccount}
              onClick={() => selectedAccount && alert('🖨️ جاري طباعة الكشف...')}
            >
              <Printer className="w-4 h-4 ml-2" />
              <span className="hidden sm:inline">طباعة كشف</span>
              <span className="sm:hidden">طباعة</span>
            </Button>
          </div>
        </div>
      </div>

      {/* KPI Cards Row */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
        {/* Card 1: Total Receivables - Blue */}
        <Card className="bg-gradient-to-br from-blue-400 to-blue-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي الذمم المدينة</p>
                <h3 className="mb-1">
                  {accounts
                    .filter(a => a.balance > 0)
                    .reduce((sum, a) => sum + a.balance, 0)
                    .toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                </h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <TrendingUp className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2: Total Payables - Green */}
        <Card className="bg-gradient-to-br from-emerald-400 to-emerald-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">إجمالي الذمم الدائنة</p>
                <h3 className="mb-1">
                  {Math.abs(accounts
                    .filter(a => a.balance < 0)
                    .reduce((sum, a) => sum + a.balance, 0))
                    .toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                </h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <TrendingDown className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3: Active Accounts - Purple */}
        <Card className="bg-gradient-to-br from-indigo-400 to-indigo-500 border-0 shadow-lg hover:shadow-xl transition-shadow cursor-pointer">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">عدد الحسابات النشطة</p>
                <h3 className="mb-1">{filteredAccounts.length}</h3>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Users className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Desktop Table View */}
      <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-purple-50 to-blue-50 border-b border-gray-200">
                <TableHead className="text-right text-gray-700 font-semibold">اسم الحساب</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">نوع الحساب</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">الرصيد الحالي</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">آخر حركة</TableHead>
                <TableHead className="text-right text-gray-700 font-semibold">الإجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {filteredAccounts.length === 0 ? (
                <TableRow>
                  <TableCell colSpan={5} className="text-center py-8 text-gray-500">
                    لا توجد حسابات مطابقة للبحث
                  </TableCell>
                </TableRow>
              ) : (
                filteredAccounts.map((account) => (
                  <TableRow 
                    key={account.id}
                    className={`hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100 cursor-pointer ${
                      selectedAccount === account.id ? 'bg-purple-50' : ''
                    }`}
                    onClick={() => setSelectedAccount(account.id)}
                  >
                    <TableCell>
                      <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white">
                          {getAccountTypeIcon(account.type)}
                        </div>
                        <div>
                          <p className="font-medium text-gray-900">{account.name}</p>
                          {account.phone && (
                            <p className="text-xs text-gray-500">{account.phone}</p>
                          )}
                        </div>
                      </div>
                    </TableCell>
                    <TableCell>
                      <Badge className={`${getAccountTypeColor(account.type)} border`}>
                        {account.typeLabel}
                      </Badge>
                    </TableCell>
                    <TableCell>
                      {formatBalance(account.balance)}
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2 text-gray-700">
                        <Calendar className="w-4 h-4 text-gray-400" />
                        {account.lastTransaction}
                      </div>
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center gap-2">
                        <Button
                          size="sm"
                          variant="ghost"
                          className="hover:bg-blue-50 hover:text-blue-600"
                          onClick={(e) => {
                            e.stopPropagation();
                            handleViewStatement(account.id, account.name);
                          }}
                          title="عرض الكشف"
                        >
                          <Eye className="w-4 h-4" />
                        </Button>
                        <Button
                          size="sm"
                          variant="ghost"
                          className="hover:bg-orange-50 hover:text-orange-600"
                          onClick={(e) => {
                            e.stopPropagation();
                            handleSendReminder(account.name);
                          }}
                          title="إرسال تذكير"
                        >
                          <Mail className="w-4 h-4" />
                        </Button>
                        <Button
                          size="sm"
                          variant="ghost"
                          className="hover:bg-green-50 hover:text-green-600"
                          onClick={(e) => {
                            e.stopPropagation();
                            handleRegisterPayment(account.name);
                          }}
                          title="تسجيل دفعة"
                        >
                          <DollarSign className="w-4 h-4" />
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
      <div className="md:hidden space-y-3">
        {filteredAccounts.length === 0 ? (
          <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
            <p className="text-gray-500">لا توجد حسابات مطابقة للبحث</p>
          </div>
        ) : (
          filteredAccounts.map((account) => (
            <div 
              key={account.id}
              className={`bg-white rounded-xl shadow-sm border border-gray-200 p-4 transition-all ${
                selectedAccount === account.id ? 'ring-2 ring-[#5B21B6] ring-offset-2' : ''
              }`}
              onClick={() => setSelectedAccount(account.id)}
            >
              {/* Card Header */}
              <div className="flex items-start justify-between mb-3">
                <div className="flex items-center gap-3 flex-1">
                  <div className="w-12 h-12 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white flex-shrink-0">
                    {getAccountTypeIcon(account.type)}
                  </div>
                  <div className="flex-1 min-w-0">
                    <p className="font-semibold text-gray-900 truncate">{account.name}</p>
                    {account.phone && (
                      <p className="text-xs text-gray-500">{account.phone}</p>
                    )}
                  </div>
                </div>
              </div>

              {/* Card Body */}
              <div className="space-y-2 mb-3">
                <div className="flex items-center justify-between">
                  <span className="text-sm text-gray-600">نوع الحساب:</span>
                  <Badge className={`${getAccountTypeColor(account.type)} border text-xs`}>
                    {account.typeLabel}
                  </Badge>
                </div>
                <div className="flex items-center justify-between">
                  <span className="text-sm text-gray-600">الرصيد الحالي:</span>
                  {formatBalance(account.balance)}
                </div>
                <div className="flex items-center justify-between">
                  <span className="text-sm text-gray-600">آخر حركة:</span>
                  <div className="flex items-center gap-1 text-sm text-gray-700">
                    <Calendar className="w-3 h-3 text-gray-400" />
                    {account.lastTransaction}
                  </div>
                </div>
              </div>

              {/* Card Actions */}
              <div className="flex items-center gap-2 pt-3 border-t border-gray-100">
                <Button
                  size="sm"
                  className="flex-1 bg-blue-500 hover:bg-blue-600 text-white"
                  onClick={(e) => {
                    e.stopPropagation();
                    handleViewStatement(account.id, account.name);
                  }}
                >
                  <Eye className="w-4 h-4 ml-1" />
                  عرض الكشف
                </Button>
                <Button
                  size="sm"
                  variant="outline"
                  className="hover:bg-orange-50 hover:text-orange-600 hover:border-orange-300"
                  onClick={(e) => {
                    e.stopPropagation();
                    handleSendReminder(account.name);
                  }}
                  title="إرسال تذكير"
                >
                  <Mail className="w-4 h-4" />
                </Button>
                <Button
                  size="sm"
                  variant="outline"
                  className="hover:bg-green-50 hover:text-green-600 hover:border-green-300"
                  onClick={(e) => {
                    e.stopPropagation();
                    handleRegisterPayment(account.name);
                  }}
                  title="تسجيل دفعة"
                >
                  <DollarSign className="w-4 h-4" />
                </Button>
              </div>
            </div>
          ))
        )}
      </div>

      {/* Payment Registration Modal */}
      <Dialog open={isPaymentModalOpen} onOpenChange={setIsPaymentModalOpen}>
        <DialogContent className="max-w-md" dir="rtl">
          <DialogHeader>
            <DialogTitle className="text-xl text-[#5B21B6] flex items-center gap-2">
              <CreditCard className="w-6 h-6" />
              تسجيل دفعة جديدة
            </DialogTitle>
            <DialogDescription>
              قم بإدخال تفاصيل الدفعة المستلمة
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-4 mt-4">
            {/* Account Name */}
            {paymentAccountName && (
              <div className="bg-purple-50 p-3 rounded-lg border border-purple-200">
                <p className="text-sm text-purple-700 mb-1">الحساب:</p>
                <p className="font-semibold text-purple-900">{paymentAccountName}</p>
              </div>
            )}

            {/* Account Selection (if not pre-selected) */}
            {!paymentAccountName && (
              <div className="space-y-2">
                <Label htmlFor="account-select">اختر الحساب</Label>
                <Select value={paymentAccountName} onValueChange={setPaymentAccountName}>
                  <SelectTrigger id="account-select">
                    <SelectValue placeholder="اختر حساب العميل أو المورد" />
                  </SelectTrigger>
                  <SelectContent>
                    {accounts.map((account) => (
                      <SelectItem key={account.id} value={account.name}>
                        {account.name} - {account.typeLabel}
                      </SelectItem>
                    ))}
                  </SelectContent>
                </Select>
              </div>
            )}

            {/* Amount Input */}
            <div className="space-y-2">
              <Label htmlFor="payment-amount">المبلغ المحصّل (ريال سعودي)</Label>
              <Input
                id="payment-amount"
                type="number"
                placeholder="0.00"
                value={paymentAmount}
                onChange={(e) => setPaymentAmount(e.target.value)}
                className="text-left"
              />
            </div>

            {/* Payment Method */}
            <div className="space-y-2">
              <Label htmlFor="payment-method-select">طريقة الدفع</Label>
              <Select value={paymentMethod} onValueChange={setPaymentMethod}>
                <SelectTrigger id="payment-method-select">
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
                onClick={() => {
                  setIsPaymentModalOpen(false);
                  setPaymentAccountName('');
                  setPaymentAmount('');
                  setPaymentMethod('');
                }}
              >
                إلغاء
              </Button>
              <Button 
                className="bg-[#10B981] hover:bg-[#059669] text-white"
                onClick={handlePaymentSubmit}
                disabled={!paymentAccountName || !paymentAmount || !paymentMethod}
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

