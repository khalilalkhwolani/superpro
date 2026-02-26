import React, { useState } from 'react';
import {
  Plus,
  ChevronDown,
  BookOpen,
  Edit,
  TrendingUp,
  TrendingDown,
  DollarSign,
  Building,
  CreditCard,
  Trash2,
  PlusCircle,
} from 'lucide-react';

interface Account {
  id: string;
  code: string;
  name: string;
  type: 'assets' | 'liabilities' | 'equity' | 'revenue' | 'expenses';
  balance: number;
  parent?: string;
  children?: Account[];
}

const ChartOfAccounts: React.FC = () => {
  const [expandedAccounts, setExpandedAccounts] = useState<string[]>(['1', '2', '3', '4', '5']);

  // Mock data - دليل الحسابات
  const accounts: Account[] = [
    {
      id: '1',
      code: '1000',
      name: 'الأصول',
      type: 'assets',
      balance: 850000,
      children: [
        {
          id: '1-1',
          code: '1100',
          name: 'الأصول المتداولة',
          type: 'assets',
          balance: 450000,
          parent: '1',
          children: [
            {
              id: '1-1-1',
              code: '1110',
              name: 'النقدية والبنوك',
              type: 'assets',
              balance: 250000,
              parent: '1-1',
            },
            {
              id: '1-1-2',
              code: '1120',
              name: 'المدينون (��لعملاء)',
              type: 'assets',
              balance: 120000,
              parent: '1-1',
            },
            {
              id: '1-1-3',
              code: '1130',
              name: 'المخزون',
              type: 'assets',
              balance: 80000,
              parent: '1-1',
            },
          ],
        },
        {
          id: '1-2',
          code: '1200',
          name: 'الأصول الثابتة',
          type: 'assets',
          balance: 400000,
          parent: '1',
          children: [
            {
              id: '1-2-1',
              code: '1210',
              name: 'المباني والمنشآت',
              type: 'assets',
              balance: 300000,
              parent: '1-2',
            },
            {
              id: '1-2-2',
              code: '1220',
              name: 'السيارات والمعدات',
              type: 'assets',
              balance: 100000,
              parent: '1-2',
            },
          ],
        },
      ],
    },
    {
      id: '2',
      code: '2000',
      name: 'الخصوم',
      type: 'liabilities',
      balance: 420000,
      children: [
        {
          id: '2-1',
          code: '2100',
          name: 'الخصوم المتداولة',
          type: 'liabilities',
          balance: 220000,
          parent: '2',
          children: [
            {
              id: '2-1-1',
              code: '2110',
              name: 'الدائنون (الموردون)',
              type: 'liabilities',
              balance: 150000,
              parent: '2-1',
            },
            {
              id: '2-1-2',
              code: '2120',
              name: 'مصروفات مستحقة',
              type: 'liabilities',
              balance: 70000,
              parent: '2-1',
            },
          ],
        },
        {
          id: '2-2',
          code: '2200',
          name: 'قروض طويلة الأجل',
          type: 'liabilities',
          balance: 200000,
          parent: '2',
        },
      ],
    },
    {
      id: '3',
      code: '3000',
      name: 'حقوق الملكية',
      type: 'equity',
      balance: 430000,
      children: [
        {
          id: '3-1',
          code: '3100',
          name: 'رأس المال',
          type: 'equity',
          balance: 400000,
          parent: '3',
        },
        {
          id: '3-2',
          code: '3200',
          name: 'الأرباح المحتجزة',
          type: 'equity',
          balance: 30000,
          parent: '3',
        },
      ],
    },
    {
      id: '4',
      code: '4000',
      name: 'الإيرادات',
      type: 'revenue',
      balance: 650000,
      children: [
        {
          id: '4-1',
          code: '4100',
          name: 'إيرادات المبيعات',
          type: 'revenue',
          balance: 600000,
          parent: '4',
        },
        {
          id: '4-2',
          code: '4200',
          name: 'إيرادات أخرى',
          type: 'revenue',
          balance: 50000,
          parent: '4',
        },
      ],
    },
    {
      id: '5',
      code: '5000',
      name: 'المصروفات',
      type: 'expenses',
      balance: 380000,
      children: [
        {
          id: '5-1',
          code: '5100',
          name: 'تكلفة البضاعة المباعة',
          type: 'expenses',
          balance: 220000,
          parent: '5',
        },
        {
          id: '5-2',
          code: '5200',
          name: 'مصروفات تشغيلية',
          type: 'expenses',
          balance: 160000,
          parent: '5',
          children: [
            {
              id: '5-2-1',
              code: '5210',
              name: 'رواتب وأجور',
              type: 'expenses',
              balance: 90000,
              parent: '5-2',
            },
            {
              id: '5-2-2',
              code: '5220',
              name: 'إيجارات',
              type: 'expenses',
              balance: 40000,
              parent: '5-2',
            },
            {
              id: '5-2-3',
              code: '5230',
              name: 'كهرباء ومياه',
              type: 'expenses',
              balance: 30000,
              parent: '5-2',
            },
          ],
        },
      ],
    },
  ];

  const getAccountTypeColor = (type: Account['type']) => {
    switch (type) {
      case 'assets':
        return { bg: 'bg-blue-500', text: 'text-blue-600', light: 'bg-blue-50', border: 'border-blue-200' };
      case 'liabilities':
        return { bg: 'bg-red-500', text: 'text-red-600', light: 'bg-red-50', border: 'border-red-200' };
      case 'equity':
        return { bg: 'bg-[#5B21B6]', text: 'text-[#5B21B6]', light: 'bg-purple-50', border: 'border-purple-200' };
      case 'revenue':
        return { bg: 'bg-[#10B981]', text: 'text-[#10B981]', light: 'bg-green-50', border: 'border-green-200' };
      case 'expenses':
        return { bg: 'bg-[#F59E0B]', text: 'text-[#F59E0B]', light: 'bg-orange-50', border: 'border-orange-200' };
    }
  };

  const getAccountTypeIcon = (type: Account['type']) => {
    switch (type) {
      case 'assets':
        return Building;
      case 'liabilities':
        return CreditCard;
      case 'equity':
        return DollarSign;
      case 'revenue':
        return TrendingUp;
      case 'expenses':
        return TrendingDown;
    }
  };

  const getAccountTypeName = (type: Account['type']) => {
    switch (type) {
      case 'assets':
        return 'أصول';
      case 'liabilities':
        return 'خصوم';
      case 'equity':
        return 'حقوق ملكية';
      case 'revenue':
        return 'إيرادات';
      case 'expenses':
        return 'مصروفات';
    }
  };

  const formatCurrency = (amount: number) => {
    return new Intl.NumberFormat('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    }).format(amount);
  };

  const toggleExpand = (accountId: string) => {
    setExpandedAccounts((prev) =>
      prev.includes(accountId) ? prev.filter((id) => id !== accountId) : [...prev, accountId]
    );
  };

  // Flatten accounts for tree view
  const flattenAccounts = (accountsList: Account[], level = 0): Array<Account & { level: number }> => {
    let result: Array<Account & { level: number }> = [];
    accountsList.forEach((account) => {
      result.push({ ...account, level });
      if (account.children && expandedAccounts.includes(account.id)) {
        result = result.concat(flattenAccounts(account.children, level + 1));
      }
    });
    return result;
  };

  return (
    <div className="min-h-screen bg-[#f4f6f8]" dir="rtl">
      {/* Header */}
      <div className="bg-white border-b border-gray-200 px-4 py-4 lg:px-6">
        <div className="max-w-[1600px] mx-auto">
          <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <div className="flex-1">
              <div className="flex items-center gap-2 mb-2">
                <BookOpen className="w-6 h-6 text-[#5B21B6]" />
                <h1 className="text-[#5B21B6]">دليل الحسابات</h1>
              </div>
              <p className="text-gray-600 text-sm">إدارة الهيكل المحاسبي للنظام بشكل تفصيلي ومنظم</p>
            </div>

            {/* Add Button */}
            <button className="bg-[#10B981] hover:bg-[#059669] text-white px-4 py-2 rounded-lg flex items-center gap-2 transition-colors whitespace-nowrap">
              <Plus className="w-4 h-4" />
              <span>إضافة حساب جديد</span>
            </button>
          </div>
        </div>
      </div>

      {/* Main Content */}
      <div className="max-w-[1600px] mx-auto px-4 py-6 lg:px-6">
        <div className="bg-white rounded-lg shadow-md overflow-hidden">
          {/* Desktop: Table */}
          <div className="hidden lg:block overflow-x-auto">
            <table className="w-full">
              <thead className="bg-gray-50 border-b border-gray-200">
                <tr>
                  <th className="px-6 py-3 text-right text-gray-700">اسم الحساب</th>
                  <th className="px-6 py-3 text-right text-gray-700">رقم الحساب</th>
                  <th className="px-6 py-3 text-right text-gray-700">نوع الحساب</th>
                  <th className="px-6 py-3 text-right text-gray-700">الرصيد</th>
                  <th className="px-6 py-3 text-center text-gray-700">الإجراءات</th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-200">
                {flattenAccounts(accounts).map((account) => {
                  const colors = getAccountTypeColor(account.type);
                  const Icon = getAccountTypeIcon(account.type);
                  const isExpanded = expandedAccounts.includes(account.id);
                  const hasChildren = account.children && account.children.length > 0;

                  return (
                    <tr key={account.id} className="hover:bg-gray-50 transition-colors">
                      <td className="px-6 py-4">
                        <div className="flex items-center gap-2" style={{ paddingRight: `${account.level * 24}px` }}>
                          {hasChildren ? (
                            <button
                              onClick={() => toggleExpand(account.id)}
                              className="text-gray-400 hover:text-gray-600 transition-colors"
                            >
                              <ChevronDown
                                className={`w-4 h-4 transition-transform ${isExpanded ? '' : 'rotate-[-90deg]'}`}
                              />
                            </button>
                          ) : (
                            <div className="w-4" />
                          )}
                          <div className={`${colors.bg} text-white p-1.5 rounded`}>
                            <Icon className="w-4 h-4" />
                          </div>
                          <span className="text-gray-900">{account.name}</span>
                        </div>
                      </td>
                      <td className="px-6 py-4 text-gray-600">{account.code}</td>
                      <td className="px-6 py-4">
                        <span
                          className={`inline-flex items-center gap-1 px-2 py-1 rounded text-sm ${colors.light} ${colors.text}`}
                        >
                          {getAccountTypeName(account.type)}
                        </span>
                      </td>
                      <td className="px-6 py-4">
                        <span className={colors.text}>{formatCurrency(Math.abs(account.balance))} ر.س</span>
                      </td>
                      <td className="px-6 py-4">
                        <div className="flex items-center justify-center gap-2">
                          <button
                            className="text-[#10B981] hover:bg-green-50 p-2 rounded transition-colors"
                            title="إضافة حساب فرعي"
                          >
                            <PlusCircle className="w-4 h-4" />
                          </button>
                          <button
                            className="text-[#5B21B6] hover:bg-purple-50 p-2 rounded transition-colors"
                            title="تعديل"
                          >
                            <Edit className="w-4 h-4" />
                          </button>
                          <button className="text-red-600 hover:bg-red-50 p-2 rounded transition-colors" title="حذف">
                            <Trash2 className="w-4 h-4" />
                          </button>
                        </div>
                      </td>
                    </tr>
                  );
                })}
              </tbody>
            </table>
          </div>

          {/* Mobile: Card List */}
          <div className="lg:hidden p-4 space-y-3">
            {flattenAccounts(accounts).map((account) => {
              const colors = getAccountTypeColor(account.type);
              const Icon = getAccountTypeIcon(account.type);
              const isExpanded = expandedAccounts.includes(account.id);
              const hasChildren = account.children && account.children.length > 0;

              return (
                <div
                  key={account.id}
                  className={`border ${colors.border} rounded-lg p-4 ${colors.light}`}
                  style={{ marginRight: `${account.level * 16}px` }}
                >
                  {/* Header */}
                  <div className="flex items-start justify-between mb-3">
                    <div className="flex items-center gap-2 flex-1">
                      {hasChildren && (
                        <button
                          onClick={() => toggleExpand(account.id)}
                          className="text-gray-400 hover:text-gray-600"
                        >
                          <ChevronDown
                            className={`w-4 h-4 transition-transform ${isExpanded ? '' : 'rotate-[-90deg]'}`}
                          />
                        </button>
                      )}
                      <div className={`${colors.bg} text-white p-2 rounded`}>
                        <Icon className="w-4 h-4" />
                      </div>
                      <div className="flex-1">
                        <div className="text-gray-900">{account.name}</div>
                        <div className="text-xs text-gray-500">{account.code}</div>
                      </div>
                    </div>
                  </div>

                  {/* Info */}
                  <div className="grid grid-cols-2 gap-3 mb-3">
                    <div>
                      <div className="text-xs text-gray-500 mb-1">النوع</div>
                      <div className={`text-sm ${colors.text}`}>{getAccountTypeName(account.type)}</div>
                    </div>
                    <div>
                      <div className="text-xs text-gray-500 mb-1">الرصيد</div>
                      <div className={`${colors.text}`}>{formatCurrency(Math.abs(account.balance))} ر.س</div>
                    </div>
                  </div>

                  {/* Actions */}
                  <div className="flex items-center gap-2 pt-3 border-t border-gray-200">
                    <button className="flex-1 bg-[#10B981] hover:bg-[#059669] text-white px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm">
                      <PlusCircle className="w-4 h-4" />
                      <span>إضافة</span>
                    </button>
                    <button className="flex-1 bg-[#5B21B6] hover:bg-[#4C1D95] text-white px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm">
                      <Edit className="w-4 h-4" />
                      <span>تعديل</span>
                    </button>
                    <button className="flex-1 bg-white hover:bg-gray-50 text-red-600 border border-red-300 px-3 py-2 rounded-lg flex items-center justify-center gap-2 transition-colors text-sm">
                      <Trash2 className="w-4 h-4" />
                      <span>حذف</span>
                    </button>
                  </div>
                </div>
              );
            })}
          </div>
        </div>
      </div>
    </div>
  );
};

export default ChartOfAccounts;

