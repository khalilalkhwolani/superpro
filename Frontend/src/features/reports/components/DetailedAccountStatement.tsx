import { useState } from 'react';
import { 
  ArrowRight,
  Printer, 
  Send, 
  Plus,
  Calendar,
  User,
  Phone,
  CreditCard,
  TrendingUp,
  TrendingDown,
  FileText,
  DollarSign
} from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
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
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';

interface Transaction {
  id: string;
  date: string;
  description: string;
  referenceNo: string;
  debit: number;
  credit: number;
  balance: number;
}

interface CustomerInfo {
  name: string;
  phone: string;
  balance: number;
  accountType: string;
}

interface DetailedAccountStatementProps {
  onBack?: () => void;
}

export default function DetailedAccountStatement({ onBack }: DetailedAccountStatementProps) {
  const [dateFrom, setDateFrom] = useState('2025-10-01');
  const [dateTo, setDateTo] = useState('2025-11-01');
  const [isPaymentModalOpen, setIsPaymentModalOpen] = useState(false);
  const [paymentAmount, setPaymentAmount] = useState('');
  const [paymentMethod, setPaymentMethod] = useState('');

  // Customer Information (would come from props in real app)
  const customer: CustomerInfo = {
    name: 'شركة المواد الغذائية الكبرى',
    phone: '0501234567',
    balance: 25400.50,
    accountType: 'عميل آجل',
  };

  // Sample Transactions (would be fetched based on customer ID and date range)
  const transactions: Transaction[] = [
    {
      id: '1',
      date: '01/10/2025',
      description: 'رصيد افتتاحي',
      referenceNo: 'OP-001',
      debit: 0,
      credit: 0,
      balance: 15000.00,
    },
    {
      id: '2',
      date: '03/10/2025',
      description: 'فاتورة مبيعات',
      referenceNo: 'INV-2025-0145',
      debit: 8500.00,
      credit: 0,
      balance: 23500.00,
    },
    {
      id: '3',
      date: '07/10/2025',
      description: 'دفعة نقدية',
      referenceNo: 'PAY-2025-0089',
      debit: 0,
      credit: 5000.00,
      balance: 18500.00,
    },
    {
      id: '4',
      date: '12/10/2025',
      description: 'فاتورة مبيعات',
      referenceNo: 'INV-2025-0178',
      debit: 12350.50,
      credit: 0,
      balance: 30850.50,
    },
    {
      id: '5',
      date: '15/10/2025',
      description: 'مرتجع مبيعات',
      referenceNo: 'RET-2025-0034',
      debit: 0,
      credit: 1450.00,
      balance: 29400.50,
    },
    {
      id: '6',
      date: '20/10/2025',
      description: 'تحويل بنكي',
      referenceNo: 'PAY-2025-0112',
      debit: 0,
      credit: 8000.00,
      balance: 21400.50,
    },
    {
      id: '7',
      date: '25/10/2025',
      description: 'فاتورة مبيعات',
      referenceNo: 'INV-2025-0201',
      debit: 6500.00,
      credit: 0,
      balance: 27900.50,
    },
    {
      id: '8',
      date: '28/10/2025',
      description: 'دفعة شيك',
      referenceNo: 'PAY-2025-0134',
      debit: 0,
      credit: 2500.00,
      balance: 25400.50,
    },
  ];

  // Calculate summary
  const openingBalance = transactions[0]?.balance || 0;
  const totalDebit = transactions.reduce((sum, t) => sum + t.debit, 0);
  const totalCredit = transactions.reduce((sum, t) => sum + t.credit, 0);
  const closingBalance = customer.balance;

  // Format balance with color
  const formatBalance = (balance: number, showSign: boolean = false) => {
    const isDebit = balance > 0;
    const color = isDebit ? 'text-[#EF4444]' : 'text-[#10B981]';
    const sign = showSign ? (isDebit ? '+' : '-') : '';
    
    return (
      <span className={`${color} font-semibold`}>
        {sign} {Math.abs(balance).toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
      </span>
    );
  };

  // Get transaction type icon
  const getTransactionIcon = (description: string) => {
    if (description.includes('فاتورة')) return <FileText className="w-4 h-4 text-blue-500" />;
    if (description.includes('دفعة') || description.includes('تحويل') || description.includes('شيك')) 
      return <DollarSign className="w-4 h-4 text-green-500" />;
    if (description.includes('مرتجع')) return <TrendingDown className="w-4 h-4 text-orange-500" />;
    return <FileText className="w-4 h-4 text-gray-500" />;
  };

  // Handle print
  const handlePrint = () => {
    window.print();
  };

  // Handle WhatsApp
  const handleWhatsApp = () => {
    const message = `مرحباً ${customer.name}،\n\nإليك كشف حسابك التفصيلي:\nالرصيد الحالي: ${customer.balance.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س`;
    alert(`📱 إرسال كشف الحساب عبر واتساب إلى: ${customer.phone}\n\n${message}`);
  };

  // Handle payment submission
  const handlePaymentSubmit = () => {
    if (paymentAmount && paymentMethod) {
      alert(`✅ تم تسجيل الدفعة بنجاح!\nالعميل: ${customer.name}\nالمبلغ: ${paymentAmount} ر.س\nطريقة الدفع: ${paymentMethod}`);
      setIsPaymentModalOpen(false);
      setPaymentAmount('');
      setPaymentMethod('');
    }
  };

  return (
    <div className="p-4 md:p-6 bg-[#f4f6f8] min-h-screen print:bg-white print:p-8" dir="rtl">
      {/* Back Button (Hide on Print) */}
      <div className="mb-4 print:hidden">
        <Button
          variant="ghost"
          onClick={onBack}
          className="text-gray-600 hover:text-[#5B21B6] hover:bg-purple-50"
        >
          <ArrowRight className="w-4 h-4 ml-2" />
          العودة إلى كشوفات الحساب
        </Button>
      </div>

      {/* Header Section */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6 print:shadow-none print:border-2 print:border-gray-300">
        <div className="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
          {/* Title and Customer Info */}
          <div className="flex-1">
            <h1 className="text-[#5B21B6] mb-4 print:text-gray-900">كشف حساب تفصيلي</h1>
            
            {/* Customer Info Card */}
            <div className="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg p-4 border border-purple-100 print:bg-gray-50 print:border-gray-300">
              <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                {/* Customer Name */}
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center text-white flex-shrink-0 print:bg-gray-400">
                    <User className="w-5 h-5" />
                  </div>
                  <div>
                    <p className="text-xs text-gray-600">اسم العميل</p>
                    <p className="font-semibold text-gray-900">{customer.name}</p>
                  </div>
                </div>

                {/* Phone */}
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-full bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center text-white flex-shrink-0 print:bg-gray-400">
                    <Phone className="w-5 h-5" />
                  </div>
                  <div>
                    <p className="text-xs text-gray-600">رقم الجوال</p>
                    <p className="font-semibold text-gray-900">{customer.phone}</p>
                  </div>
                </div>

                {/* Current Balance */}
                <div className="flex items-center gap-3">
                  <div className={`w-10 h-10 rounded-full flex items-center justify-center text-white flex-shrink-0 print:bg-gray-400 ${
                    customer.balance > 0 
                      ? 'bg-gradient-to-br from-[#EF4444] to-[#DC2626]' 
                      : 'bg-gradient-to-br from-[#10B981] to-[#059669]'
                  }`}>
                    {customer.balance > 0 ? <TrendingUp className="w-5 h-5" /> : <TrendingDown className="w-5 h-5" />}
                  </div>
                  <div>
                    <p className="text-xs text-gray-600">الرصيد الحالي</p>
                    <p className="text-xl font-bold print:text-gray-900">
                      {formatBalance(customer.balance)}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          {/* Action Buttons (Hide on Print) */}
          <div className="flex flex-wrap gap-2 print:hidden">
            <Button 
              variant="outline"
              onClick={handlePrint}
              className="flex-1 sm:flex-none hover:bg-purple-50 hover:text-[#5B21B6] hover:border-purple-300"
            >
              <Printer className="w-4 h-4 ml-2" />
              طباعة الكشف
            </Button>
            <Button 
              variant="outline"
              onClick={handleWhatsApp}
              className="flex-1 sm:flex-none hover:bg-green-50 hover:text-green-600 hover:border-green-300"
            >
              <Send className="w-4 h-4 ml-2" />
              إرسال واتساب
            </Button>
            <Button 
              onClick={() => setIsPaymentModalOpen(true)}
              className="flex-1 sm:flex-none bg-[#10B981] hover:bg-[#059669] text-white"
            >
              <Plus className="w-4 h-4 ml-2" />
              تسجيل دفعة
            </Button>
          </div>
        </div>
      </div>

      {/* Date Range Filter (Hide on Print) */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6 print:hidden">
        <div className="flex flex-col sm:flex-row items-start sm:items-end gap-4">
          <div className="flex-1 w-full">
            <Label htmlFor="date-from" className="text-sm mb-2 block">من تاريخ</Label>
            <div className="relative">
              <Calendar className="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
              <Input
                id="date-from"
                type="date"
                value={dateFrom}
                onChange={(e) => setDateFrom(e.target.value)}
                className="pr-10"
              />
            </div>
          </div>
          <div className="flex-1 w-full">
            <Label htmlFor="date-to" className="text-sm mb-2 block">إلى تاريخ</Label>
            <div className="relative">
              <Calendar className="absolute right-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" />
              <Input
                id="date-to"
                type="date"
                value={dateTo}
                onChange={(e) => setDateTo(e.target.value)}
                className="pr-10"
              />
            </div>
          </div>
          <Button className="w-full sm:w-auto bg-[#5B21B6] hover:bg-[#4C1D95] text-white">
            تطبيق الفلتر
          </Button>
        </div>
      </div>

      {/* Desktop Table View */}
      <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden print:shadow-none print:border-2 print:border-gray-300">
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-purple-50 to-blue-50 border-b-2 border-gray-300 print:bg-gray-100">
                <TableHead className="text-right text-gray-900 font-bold">التاريخ</TableHead>
                <TableHead className="text-right text-gray-900 font-bold">البيان</TableHead>
                <TableHead className="text-right text-gray-900 font-bold">رقم المرجع</TableHead>
                <TableHead className="text-right text-gray-900 font-bold">مدين</TableHead>
                <TableHead className="text-right text-gray-900 font-bold">دائن</TableHead>
                <TableHead className="text-right text-gray-900 font-bold">الرصيد</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {transactions.map((transaction) => (
                <TableRow 
                  key={transaction.id}
                  className="border-b border-gray-200 hover:bg-purple-50/30 print:hover:bg-transparent"
                >
                  <TableCell className="text-gray-700 font-medium">
                    {transaction.date}
                  </TableCell>
                  <TableCell>
                    <div className="flex items-center gap-2">
                      {getTransactionIcon(transaction.description)}
                      <span className="text-gray-900">{transaction.description}</span>
                    </div>
                  </TableCell>
                  <TableCell className="text-gray-600 font-mono text-sm">
                    {transaction.referenceNo}
                  </TableCell>
                  <TableCell>
                    {transaction.debit > 0 && (
                      <span className="text-[#EF4444] font-semibold">
                        {transaction.debit.toLocaleString('en-US', { minimumFractionDigits: 2 })}
                      </span>
                    )}
                  </TableCell>
                  <TableCell>
                    {transaction.credit > 0 && (
                      <span className="text-[#10B981] font-semibold">
                        {transaction.credit.toLocaleString('en-US', { minimumFractionDigits: 2 })}
                      </span>
                    )}
                  </TableCell>
                  <TableCell>
                    {formatBalance(transaction.balance)}
                  </TableCell>
                </TableRow>
              ))}

              {/* Summary Row */}
              <TableRow className="bg-gradient-to-r from-gray-100 to-gray-50 border-t-2 border-gray-400 font-bold print:bg-gray-100">
                <TableCell colSpan={3} className="text-right text-gray-900">
                  الإجمالي
                </TableCell>
                <TableCell className="text-[#EF4444]">
                  {totalDebit.toLocaleString('en-US', { minimumFractionDigits: 2 })}
                </TableCell>
                <TableCell className="text-[#10B981]">
                  {totalCredit.toLocaleString('en-US', { minimumFractionDigits: 2 })}
                </TableCell>
                <TableCell>
                  {formatBalance(closingBalance)}
                </TableCell>
              </TableRow>
            </TableBody>
          </Table>
        </div>

        {/* Additional Summary Info */}
        <div className="grid grid-cols-2 md:grid-cols-4 gap-4 p-4 bg-gradient-to-r from-purple-50 to-blue-50 border-t border-gray-200 print:bg-gray-50">
          <div className="text-center p-3 bg-white rounded-lg border border-gray-200 print:border-gray-300">
            <p className="text-xs text-gray-600 mb-1">الرصيد الافتتاحي</p>
            <p className="font-bold text-gray-900">
              {openingBalance.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
            </p>
          </div>
          <div className="text-center p-3 bg-white rounded-lg border border-red-200 print:border-gray-300">
            <p className="text-xs text-gray-600 mb-1">إجمالي المدين</p>
            <p className="font-bold text-[#EF4444] print:text-gray-900">
              {totalDebit.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
            </p>
          </div>
          <div className="text-center p-3 bg-white rounded-lg border border-green-200 print:border-gray-300">
            <p className="text-xs text-gray-600 mb-1">إجمالي الدائن</p>
            <p className="font-bold text-[#10B981] print:text-gray-900">
              {totalCredit.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
            </p>
          </div>
          <div className="text-center p-3 bg-white rounded-lg border border-purple-200 print:border-gray-300">
            <p className="text-xs text-gray-600 mb-1">الرصيد الختامي</p>
            <p className="font-bold text-[#5B21B6] print:text-gray-900">
              {closingBalance.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
            </p>
          </div>
        </div>
      </div>

      {/* Mobile List View */}
      <div className="md:hidden space-y-3 print:hidden">
        {transactions.map((transaction) => (
          <div 
            key={transaction.id}
            className="bg-white rounded-xl shadow-sm border border-gray-200 p-4"
          >
            {/* Transaction Header */}
            <div className="flex items-start justify-between mb-3">
              <div className="flex items-center gap-2 flex-1">
                {getTransactionIcon(transaction.description)}
                <div>
                  <p className="font-semibold text-gray-900 text-sm">
                    {transaction.description}
                  </p>
                  <p className="text-xs text-gray-500">{transaction.date}</p>
                </div>
              </div>
              <div className="text-left">
                {transaction.debit > 0 && (
                  <p className="text-[#EF4444] font-bold text-sm">
                    + {transaction.debit.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                  </p>
                )}
                {transaction.credit > 0 && (
                  <p className="text-[#10B981] font-bold text-sm">
                    - {transaction.credit.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                  </p>
                )}
              </div>
            </div>

            {/* Transaction Details */}
            <div className="flex items-center justify-between pt-3 border-t border-gray-100">
              <div>
                <p className="text-xs text-gray-500">رقم المرجع</p>
                <p className="text-xs font-mono text-gray-700">{transaction.referenceNo}</p>
              </div>
              <div className="text-left">
                <p className="text-xs text-gray-500">الرصيد</p>
                <p className="text-sm font-semibold">
                  {formatBalance(transaction.balance)}
                </p>
              </div>
            </div>
          </div>
        ))}

        {/* Mobile Summary Card */}
        <div className="bg-gradient-to-r from-purple-50 to-blue-50 rounded-xl border border-purple-200 p-4 mt-6">
          <h3 className="font-bold text-gray-900 mb-3">ملخص الحساب</h3>
          <div className="space-y-2">
            <div className="flex justify-between items-center">
              <span className="text-sm text-gray-600">الرصيد الافتتاحي</span>
              <span className="font-semibold text-gray-900">
                {openingBalance.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
              </span>
            </div>
            <div className="flex justify-between items-center">
              <span className="text-sm text-gray-600">إجمالي المدين</span>
              <span className="font-semibold text-[#EF4444]">
                {totalDebit.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
              </span>
            </div>
            <div className="flex justify-between items-center">
              <span className="text-sm text-gray-600">إجمالي الدائن</span>
              <span className="font-semibold text-[#10B981]">
                {totalCredit.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
              </span>
            </div>
            <div className="flex justify-between items-center pt-2 border-t-2 border-purple-300">
              <span className="text-sm font-bold text-gray-900">الرصيد الختامي</span>
              <span className="font-bold text-[#5B21B6]">
                {closingBalance.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
              </span>
            </div>
          </div>
        </div>
      </div>

      {/* Print Footer (Only visible on print) */}
      <div className="hidden print:block mt-8 pt-6 border-t-2 border-gray-300">
        <div className="flex justify-between items-center text-sm text-gray-600">
          <div>
            <p>تاريخ الطباعة: {new Date().toLocaleDateString('ar-SA')}</p>
          </div>
          <div className="text-left">
            <p>نظام إدارة السوبرماركت</p>
          </div>
        </div>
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
              قم بإدخال تفاصيل الدفعة المستلمة من {customer.name}
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-4 mt-4">
            {/* Customer Info Display */}
            <div className="bg-purple-50 p-4 rounded-lg border border-purple-200">
              <div className="flex items-center justify-between mb-2">
                <p className="text-sm text-purple-700">العميل:</p>
                <p className="font-semibold text-purple-900">{customer.name}</p>
              </div>
              <div className="flex items-center justify-between">
                <p className="text-sm text-purple-700">الرصيد الحالي:</p>
                <p className="font-bold text-purple-900">
                  {customer.balance.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                </p>
              </div>
            </div>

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
                  setPaymentAmount('');
                  setPaymentMethod('');
                }}
              >
                إلغاء
              </Button>
              <Button 
                className="bg-[#10B981] hover:bg-[#059669] text-white"
                onClick={handlePaymentSubmit}
                disabled={!paymentAmount || !paymentMethod}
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

