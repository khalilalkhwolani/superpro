import { useState } from 'react';
import { Card } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import {
  Wallet,
  CreditCard,
  Landmark,
  TrendingUp,
  TrendingDown,
  Calendar,
  Search,
  Filter,
  Download,
  Plus,
  Minus,
} from 'lucide-react';
import { Input } from '@/shared/components/ui/input';

interface Transaction {
  id: string;
  date: string;
  description: string;
  reference: string;
  deposit: number;
  withdrawal: number;
  balance: number;
  type: 'deposit' | 'withdrawal';
}

export default function TreasuryManagement() {
  const [selectedAccount, setSelectedAccount] = useState<'cash' | 'card' | 'bank'>('cash');
  const [searchTerm, setSearchTerm] = useState('');

  const accounts = [
    {
      id: 'cash',
      name: 'الخزينة الرئيسية (نقدي)',
      balance: 17700.5,
      icon: Wallet,
      color: 'from-[#7C3AED] to-[#A78BFA]',
      textColor: 'text-[#5B21B6]',
      bgColor: 'bg-purple-50',
    },
    {
      id: 'card',
      name: 'حساب الشبكة (مدى)',
      balance: 45320.0,
      icon: CreditCard,
      color: 'from-[#3B82F6] to-[#60A5FA]',
      textColor: 'text-blue-600',
      bgColor: 'bg-blue-50',
    },
    {
      id: 'bank',
      name: 'الحساب البنكي',
      balance: 128500.75,
      icon: Landmark,
      color: 'from-[#10B981] to-[#34D399]',
      textColor: 'text-[#10B981]',
      bgColor: 'bg-green-50',
    },
  ];

  const transactions: Transaction[] = [
    {
      id: 'T001',
      date: '2025-11-01',
      description: 'إيداع من مبيعات الكاشير رقم 1',
      reference: 'SL-125',
      deposit: 2500.0,
      withdrawal: 0,
      balance: 17700.5,
      type: 'deposit',
    },
    {
      id: 'T002',
      date: '2025-11-01',
      description: 'دفع فاتورة كهرباء',
      reference: 'EXP-035',
      deposit: 0,
      withdrawal: 1250.0,
      balance: 15200.5,
      type: 'withdrawal',
    },
    {
      id: 'T003',
      date: '2025-10-31',
      description: 'إيداع من مبيعات الكاشير رقم 2',
      reference: 'SL-124',
      deposit: 3200.0,
      withdrawal: 0,
      balance: 16450.5,
      type: 'deposit',
    },
    {
      id: 'T004',
      date: '2025-10-31',
      description: 'دفع مرتبات الموظفين',
      reference: 'SAL-010',
      deposit: 0,
      withdrawal: 8500.0,
      balance: 13250.5,
      type: 'withdrawal',
    },
    {
      id: 'T005',
      date: '2025-10-31',
      description: 'تحويل للحساب البنكي',
      reference: 'TR-018',
      deposit: 0,
      withdrawal: 5000.0,
      balance: 21750.5,
      type: 'withdrawal',
    },
    {
      id: 'T006',
      date: '2025-10-30',
      description: 'إيداع من مبيعات نقدية',
      reference: 'SL-123',
      deposit: 4800.0,
      withdrawal: 0,
      balance: 26750.5,
      type: 'deposit',
    },
    {
      id: 'T007',
      date: '2025-10-30',
      description: 'دفع إيجار المحل',
      reference: 'EXP-034',
      deposit: 0,
      withdrawal: 12000.0,
      balance: 21950.5,
      type: 'withdrawal',
    },
    {
      id: 'T008',
      date: '2025-10-29',
      description: 'استرداد ضريبة القيمة المضافة',
      reference: 'VAT-008',
      deposit: 1500.0,
      withdrawal: 0,
      balance: 33950.5,
      type: 'deposit',
    },
  ];

  const handleDeposit = () => {
    alert('سيتم فتح نموذج الإيداع');
  };

  const handleWithdrawal = () => {
    alert('سيتم فتح نموذج السحب');
  };

  const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    }).format(amount);
  };

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return new Intl.DateTimeFormat('en-GB', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit',
    }).format(date);
  };

  const totalDeposits = transactions
    .filter((t) => t.type === 'deposit')
    .reduce((sum, t) => sum + t.deposit, 0);

  const totalWithdrawals = transactions
    .filter((t) => t.type === 'withdrawal')
    .reduce((sum, t) => sum + t.withdrawal, 0);

  const selectedAccountData = accounts.find((a) => a.id === selectedAccount);

  return (
    <div className="min-h-screen bg-[#f4f6f8] p-6">
      {/* Header */}
      <div className="mb-6 flex items-center justify-between">
        <div>
          <h1 className="text-[#5B21B6] mb-1">إدارة الخزينة والأرصدة</h1>
          <p className="text-gray-600">متابعة وإدارة جميع الحسابات النقدية والبنكية</p>
        </div>
        <div className="flex gap-3">
          <Button
            onClick={handleDeposit}
            className="bg-[#10B981] hover:bg-[#059669] text-white px-6"
          >
            <Plus className="w-5 h-5 ml-2" />
            إيداع
          </Button>
          <Button
            onClick={handleWithdrawal}
            className="bg-[#F59E0B] hover:bg-[#D97706] text-white px-6"
          >
            <Minus className="w-5 h-5 ml-2" />
            سحب
          </Button>
        </div>
      </div>

      {/* Account Balance Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        {accounts.map((account) => {
          const Icon = account.icon;
          const isSelected = selectedAccount === account.id;

          return (
            <Card
              key={account.id}
              onClick={() => setSelectedAccount(account.id as any)}
              className={`p-6 cursor-pointer transition-all hover:shadow-lg border-2 bg-sky-50/70 backdrop-blur-sm ${
                isSelected ? 'border-[#5B21B6] shadow-lg' : 'border-transparent'
              }`}
            >
              <div className="flex items-start justify-between mb-4">
                <div
                  className={`w-12 h-12 rounded-xl bg-gradient-to-br ${account.color} flex items-center justify-center`}
                >
                  <Icon className="w-6 h-6 text-white" />
                </div>
                {isSelected && (
                  <div className="w-3 h-3 bg-[#10B981] rounded-full"></div>
                )}
              </div>
              <h3 className="text-gray-700 mb-3">{account.name}</h3>
              <div className="flex items-baseline gap-2">
                <span className={`${account.textColor}`}>
                  {formatCurrency(account.balance)}
                </span>
                <span className="text-sm text-gray-500">ر.س</span>
              </div>
            </Card>
          );
        })}
      </div>

      {/* Summary Stats */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <Card className="p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-gray-600 mb-2">إجمالي الإيداعات (هذا الشهر)</p>
              <div className="flex items-baseline gap-2">
                <span className="text-[#10B981]">{formatCurrency(totalDeposits)}</span>
                <span className="text-sm text-gray-500">ر.س</span>
              </div>
            </div>
            <div className="w-12 h-12 bg-green-50 rounded-xl flex items-center justify-center">
              <TrendingUp className="w-6 h-6 text-[#10B981]" />
            </div>
          </div>
        </Card>

        <Card className="p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-gray-600 mb-2">إجمالي المسحوبات (هذا الشهر)</p>
              <div className="flex items-baseline gap-2">
                <span className="text-[#F59E0B]">{formatCurrency(totalWithdrawals)}</span>
                <span className="text-sm text-gray-500">ر.س</span>
              </div>
            </div>
            <div className="w-12 h-12 bg-orange-50 rounded-xl flex items-center justify-center">
              <TrendingDown className="w-6 h-6 text-[#F59E0B]" />
            </div>
          </div>
        </Card>
      </div>

      {/* Transactions Table */}
      <Card className="p-6">
        {/* Table Header */}
        <div className="flex items-center justify-between mb-6">
          <div className="flex items-center gap-3">
            {selectedAccountData && (
              <>
                <div
                  className={`w-10 h-10 rounded-lg ${selectedAccountData.bgColor} flex items-center justify-center`}
                >
                  {(() => {
                    const Icon = selectedAccountData.icon;
                    return <Icon className={`w-5 h-5 ${selectedAccountData.textColor}`} />;
                  })()}
                </div>
                <div>
                  <h2 className="text-gray-800">آخر الحركات على {selectedAccountData.name}</h2>
                  <p className="text-sm text-gray-500">
                    الرصيد الحالي: {formatCurrency(selectedAccountData.balance)} ر.س
                  </p>
                </div>
              </>
            )}
          </div>

          <div className="flex items-center gap-3">
            {/* Search */}
            <div className="relative">
              <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" />
              <Input
                type="text"
                placeholder="بحث في الحركات..."
                value={searchTerm}
                onChange={(e) => setSearchTerm(e.target.value)}
                className="pr-10 pl-4 w-64"
              />
            </div>

            {/* Filter Button */}
            <Button variant="outline" className="gap-2">
              <Filter className="w-4 h-4" />
              تصفية
            </Button>

            {/* Export Button */}
            <Button variant="outline" className="gap-2">
              <Download className="w-4 h-4" />
              تصدير
            </Button>
          </div>
        </div>

        {/* Table */}
        <div className="overflow-x-auto">
          <table className="w-full">
            <thead>
              <tr className="border-b border-gray-200">
                <th className="text-right py-3 px-4 text-gray-700">التاريخ</th>
                <th className="text-right py-3 px-4 text-gray-700">البيان</th>
                <th className="text-right py-3 px-4 text-gray-700">المرجع</th>
                <th className="text-right py-3 px-4 text-gray-700">المبلغ الداخل</th>
                <th className="text-right py-3 px-4 text-gray-700">المبلغ الخارج</th>
                <th className="text-right py-3 px-4 text-gray-700">الرصيد</th>
              </tr>
            </thead>
            <tbody>
              {transactions.map((transaction, index) => (
                <tr
                  key={transaction.id}
                  className={`border-b border-gray-100 hover:bg-gray-50 transition-colors ${
                    index % 2 === 0 ? 'bg-white' : 'bg-gray-50/50'
                  }`}
                >
                  <td className="py-4 px-4">
                    <div className="flex items-center gap-2 text-gray-700">
                      <Calendar className="w-4 h-4 text-gray-400" />
                      {formatDate(transaction.date)}
                    </div>
                  </td>
                  <td className="py-4 px-4 text-gray-800">{transaction.description}</td>
                  <td className="py-4 px-4">
                    <span className="px-3 py-1 bg-gray-100 rounded-full text-sm text-gray-700">
                      {transaction.reference}
                    </span>
                  </td>
                  <td className="py-4 px-4">
                    {transaction.deposit > 0 && (
                      <span className="text-[#10B981] flex items-center gap-1">
                        <TrendingUp className="w-4 h-4" />+{' '}
                        {formatCurrency(transaction.deposit)}
                      </span>
                    )}
                  </td>
                  <td className="py-4 px-4">
                    {transaction.withdrawal > 0 && (
                      <span className="text-[#F59E0B] flex items-center gap-1">
                        <TrendingDown className="w-4 h-4" />-{' '}
                        {formatCurrency(transaction.withdrawal)}
                      </span>
                    )}
                  </td>
                  <td className="py-4 px-4 text-gray-800">
                    {formatCurrency(transaction.balance)}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        {/* Pagination */}
        <div className="mt-6 flex items-center justify-between">
          <p className="text-sm text-gray-600">عرض 8 من 8 حركة مالية</p>
          <div className="flex gap-2">
            <Button variant="outline" size="sm" disabled>
              السابق
            </Button>
            <Button variant="outline" size="sm" className="bg-[#5B21B6] text-white">
              1
            </Button>
            <Button variant="outline" size="sm" disabled>
              التالي
            </Button>
          </div>
        </div>
      </Card>
    </div>
  );
}

