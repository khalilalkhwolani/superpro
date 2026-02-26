import { useState } from 'react';
import { 
  Search, 
  Plus, 
  Users, 
  AlertCircle, 
  Clock, 
  DollarSign,
  FileText,
  Send,
  Settings,
  Calendar,
  TrendingDown,
  Bell
} from 'lucide-react';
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
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from '@/shared/components/ui/dialog';
import { Switch } from '@/shared/components/ui/switch';
import { Textarea } from '@/shared/components/ui/textarea';
import { Label } from '@/shared/components/ui/label';

interface CustomerDebt {
  id: string;
  customerName: string;
  invoiceNumber: string;
  dueDate: string;
  amount: number;
  status: 'paid' | 'due-today' | 'overdue';
  daysOverdue?: number;
}

interface ReminderRule {
  id: string;
  type: 'before' | 'on-due' | 'after';
  days: number;
  enabled: boolean;
  label: string;
}

export default function CRMDashboard() {
  const [searchQuery, setSearchQuery] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');
  const [isReminderEngineEnabled, setIsReminderEngineEnabled] = useState(true);
  const [isSettingsModalOpen, setIsSettingsModalOpen] = useState(false);

  // Sample debt data
  const [debts] = useState<CustomerDebt[]>([
    {
      id: '1',
      customerName: 'محمد السعيد',
      invoiceNumber: 'INV-2025-1234',
      dueDate: '01/11/2025',
      amount: 5420.50,
      status: 'due-today',
    },
    {
      id: '2',
      customerName: 'شركة النور التجارية',
      invoiceNumber: 'INV-2025-1189',
      dueDate: '25/10/2025',
      amount: 12850.00,
      status: 'overdue',
      daysOverdue: 7,
    },
    {
      id: '3',
      customerName: 'أحمد المصري',
      invoiceNumber: 'INV-2025-1256',
      dueDate: '28/10/2025',
      amount: 3200.75,
      status: 'overdue',
      daysOverdue: 4,
    },
    {
      id: '4',
      customerName: 'مؤسسة الفجر',
      invoiceNumber: 'INV-2025-1278',
      dueDate: '01/11/2025',
      amount: 8975.00,
      status: 'due-today',
    },
    {
      id: '5',
      customerName: 'سارة الأحمد',
      invoiceNumber: 'INV-2025-1201',
      dueDate: '20/10/2025',
      amount: 4560.25,
      status: 'overdue',
      daysOverdue: 12,
    },
    {
      id: '6',
      customerName: 'شركة البركة للمواد الغذائية',
      invoiceNumber: 'INV-2025-1145',
      dueDate: '15/10/2025',
      amount: 18200.00,
      status: 'overdue',
      daysOverdue: 17,
    },
  ]);

  // Reminder rules
  const [reminderRules, setReminderRules] = useState<ReminderRule[]>([
    {
      id: '1',
      type: 'before',
      days: 1,
      enabled: true,
      label: 'تذكير قبل يوم واحد',
    },
    {
      id: '2',
      type: 'on-due',
      days: 0,
      enabled: true,
      label: 'تذكير في نفس يوم الاستحقاق',
    },
    {
      id: '3',
      type: 'after',
      days: 3,
      enabled: true,
      label: 'تصعيد بعد 3 أيام من التأخير',
    },
  ]);

  const [messageTemplate, setMessageTemplate] = useState(
    'عزيزي [CustomerName]،\n\nنذكركم بأن لديكم فاتورة مستحقة بقيمة [Amount] ريال سعودي.\nرقم الفاتورة: [InvoiceNumber]\nتاريخ الاستحقاق: [DueDate]\n\nنرجو منكم التكرم بالسداد في أقرب وقت ممكن.\n\nشكراً لتعاونكم.'
  );

  // Filter debts
  const filteredDebts = debts.filter((debt) => {
    const matchesSearch = 
      debt.customerName.toLowerCase().includes(searchQuery.toLowerCase()) ||
      debt.invoiceNumber.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesStatus = statusFilter === 'all' || debt.status === statusFilter;
    return matchesSearch && matchesStatus;
  });

  // Calculate statistics
  const totalCustomers = 156; // Mock data
  const totalOverdueDebt = debts
    .filter(d => d.status === 'overdue')
    .reduce((sum, d) => sum + d.amount, 0);
  const debtDueToday = debts
    .filter(d => d.status === 'due-today')
    .reduce((sum, d) => sum + d.amount, 0);
  const totalReceivables = debts.reduce((sum, d) => sum + d.amount, 0);

  // Get status badge
  const getStatusBadge = (debt: CustomerDebt) => {
    if (debt.status === 'paid') {
      return (
        <Badge className="bg-[#10B981] text-white hover:bg-[#10B981]">
          تم السداد
        </Badge>
      );
    } else if (debt.status === 'due-today') {
      return (
        <Badge className="bg-[#F59E0B] text-white hover:bg-[#F59E0B]">
          مستحق اليوم
        </Badge>
      );
    } else {
      return (
        <Badge className="bg-red-600 text-white hover:bg-red-600">
          متأخر {debt.daysOverdue} {debt.daysOverdue === 1 ? 'يوم' : 'أيام'}
        </Badge>
      );
    }
  };

  // Handle manual reminder
  const handleSendReminder = (debt: CustomerDebt) => {
    alert(`📨 جاري إرسال تذكير إلى: ${debt.customerName}\nالفاتورة: ${debt.invoiceNumber}\nالمبلغ: ${debt.amount.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س`);
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h1 className="text-[#5B21B6] mb-2">لوحة إدارة علاقات العملاء (CRM)</h1>
          <p className="text-gray-600">إدارة العملاء والديون مع نظام تذكير آلي ذكي</p>
        </div>
        <Button 
          className="bg-[#10B981] hover:bg-[#059669] text-white"
        >
          <Plus className="w-4 h-4 ml-2" />
          إضافة عميل جديد
        </Button>
      </div>

      {/* KPI Cards - Wide Horizontal Cards, Vertical Stack on Mobile */}
      <div className="flex flex-col md:flex-row items-stretch gap-4 mb-6">
        {/* Card 1: Total Customers - Blue Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#3B82F6] via-[#2563EB] to-[#1D4ED8]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <Users className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي العملاء</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalCustomers.toLocaleString('en-US')}
              </p>
              <p className="text-white/80 text-xs">عميل نشط</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 2: Total Overdue Debt - Bright Red Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#EF4444] via-[#DC2626] to-[#B91C1C]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <AlertCircle className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">ديون متأخرة</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalOverdueDebt.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعو��ي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 3: Debt Due Today - Orange Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#F59E0B] via-[#F97316] to-[#EA580C]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <Clock className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">مستحق اليوم</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {debtDueToday.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعودي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 4: Total Receivables - Purple Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#5B21B6] via-[#7C3AED] to-[#8B5CF6]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <DollarSign className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي المستحقات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalReceivables.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعودي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>
      </div>

      {/* Automated Reminder Engine Section */}
      <div className="bg-gradient-to-r from-green-50 via-blue-50 to-purple-50 rounded-xl p-6 mb-6 border border-green-200">
        <div className="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
          {/* Left Side: Title and Description */}
          <div className="flex items-start gap-4">
            <div className="w-12 h-12 rounded-lg bg-gradient-to-br from-[#10B981] to-[#059669] flex items-center justify-center flex-shrink-0">
              <Bell className="w-6 h-6 text-white" />
            </div>
            <div>
              <h3 className="text-lg font-semibold text-gray-900 mb-1">محرك التذكير الآلي بالديون</h3>
              <p className="text-sm text-gray-600">
                نظام ذكي لإرسال تذكيرات تلقائية للعملاء قبل وبعد تاريخ استحقاق الديون
              </p>
            </div>
          </div>

          {/* Right Side: Toggle and Settings Button */}
          <div className="flex items-center gap-4">
            <div className="flex items-center gap-3 bg-white rounded-lg px-4 py-3 shadow-sm border border-gray-200">
              <Switch 
                checked={isReminderEngineEnabled}
                onCheckedChange={setIsReminderEngineEnabled}
                className="data-[state=checked]:bg-[#10B981]"
              />
              <span className={`text-sm font-medium ${isReminderEngineEnabled ? 'text-[#10B981]' : 'text-gray-500'}`}>
                {isReminderEngineEnabled ? '🟢 مفعل' : '⚫ معطل'}
              </span>
            </div>
            <Button 
              onClick={() => setIsSettingsModalOpen(true)}
              className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white"
            >
              <Settings className="w-4 h-4 ml-2" />
              إعدادات المحرك
            </Button>
          </div>
        </div>

        {/* Active Rules Summary */}
        {isReminderEngineEnabled && (
          <div className="mt-4 pt-4 border-t border-green-200">
            <p className="text-sm text-gray-600 mb-2">القواعد النشطة:</p>
            <div className="flex flex-wrap gap-2">
              {reminderRules.filter(r => r.enabled).map(rule => (
                <Badge key={rule.id} className="bg-white text-[#10B981] border border-[#10B981] hover:bg-white">
                  ✓ {rule.label}
                </Badge>
              ))}
            </div>
          </div>
        )}
      </div>

      {/* Search and Filters */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        {/* Search */}
        <div className="relative">
          <Search className="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
          <Input
            type="text"
            placeholder="ابحث باسم العميل أو رقم الفاتورة..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="pr-12 bg-white h-12 rounded-xl border-gray-200"
          />
        </div>

        {/* Status Filter */}
        <Select value={statusFilter} onValueChange={setStatusFilter}>
          <SelectTrigger className="bg-white h-12 rounded-xl border-gray-200">
            <SelectValue placeholder="فلترة حسب الحالة" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="all">جميع الحالات</SelectItem>
            <SelectItem value="overdue">متأخرة</SelectItem>
            <SelectItem value="due-today">مستحقة اليوم</SelectItem>
            <SelectItem value="paid">مسددة</SelectItem>
          </SelectContent>
        </Select>
      </div>

      {/* Customer Debt Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden mb-6">
        <div className="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-purple-50 to-blue-50">
          <h2 className="text-lg font-semibold text-gray-900">سجل ديون العملاء</h2>
          <p className="text-sm text-gray-600">جميع الفواتير المستحقة والمتأخرة</p>
        </div>
        <div className="overflow-x-auto">
          <Table>
            <TableHeader>
              <TableRow className="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <TableHead className="text-right text-gray-700">اسم العميل</TableHead>
                <TableHead className="text-right text-gray-700">رقم الفاتورة</TableHead>
                <TableHead className="text-right text-gray-700">تاريخ الاستحقاق</TableHead>
                <TableHead className="text-right text-gray-700">المبلغ</TableHead>
                <TableHead className="text-right text-gray-700">الحالة</TableHead>
                <TableHead className="text-center text-gray-700">الإجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {filteredDebts.length > 0 ? (
                filteredDebts.map((debt) => (
                  <TableRow 
                    key={debt.id} 
                    className="hover:bg-gradient-to-r hover:from-purple-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell className="font-medium text-gray-900">
                      {debt.customerName}
                    </TableCell>
                    <TableCell>
                      <span className="text-[#5B21B6] font-semibold">
                        {debt.invoiceNumber}
                      </span>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      <div className="flex items-center gap-2">
                        <Calendar className="w-4 h-4 text-gray-400" />
                        {debt.dueDate}
                      </div>
                    </TableCell>
                    <TableCell>
                      <span className="font-semibold text-gray-900">
                        {debt.amount.toLocaleString('en-US', { minimumFractionDigits: 2 })} ر.س
                      </span>
                    </TableCell>
                    <TableCell>
                      {getStatusBadge(debt)}
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center justify-center gap-2">
                        {/* Send Reminder Button */}
                        {debt.status !== 'paid' && (
                          <button
                            onClick={() => handleSendReminder(debt)}
                            className="p-2 hover:bg-green-50 rounded-lg transition-colors group"
                            title="إرسال تذكير يدوي"
                          >
                            <Send className="w-4 h-4 text-gray-600 group-hover:text-[#10B981]" />
                          </button>
                        )}
                        {/* View Invoice Button */}
                        <button
                          className="p-2 hover:bg-[#5B21B6]/10 rounded-lg transition-colors group"
                          title="عرض الفاتورة"
                        >
                          <FileText className="w-4 h-4 text-gray-600 group-hover:text-[#5B21B6]" />
                        </button>
                      </div>
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <TableRow>
                  <TableCell colSpan={6} className="text-center py-12">
                    <div className="flex flex-col items-center justify-center text-gray-400">
                      <Search className="w-12 h-12 mb-3 opacity-50" />
                      <p className="text-gray-500">لا توجد ديون مطابقة للبحث</p>
                      <p className="text-sm text-gray-400 mt-1">جرب تغيير معايير البحث أو الفلتر</p>
                    </div>
                  </TableCell>
                </TableRow>
              )}
            </TableBody>
          </Table>
        </div>
      </div>

      {/* Pagination */}
      {filteredDebts.length > 0 && (
        <div className="flex items-center justify-between">
          <div className="text-gray-600 text-sm">
            عرض <span className="font-semibold text-[#5B21B6]">{filteredDebts.length}</span> من أصل{' '}
            <span className="font-semibold text-[#5B21B6]">{debts.length}</span> فاتورة
          </div>
          <div className="flex items-center gap-2">
            <Button variant="outline" size="sm" disabled className="border-gray-300">
              السابق
            </Button>
            <Button variant="outline" size="sm" className="border-gray-300 bg-[#5B21B6] text-white hover:bg-[#5B21B6]">
              1
            </Button>
            <Button variant="outline" size="sm" disabled className="border-gray-300">
              التالي
            </Button>
          </div>
        </div>
      )}

      {/* Reminder Engine Settings Modal */}
      <Dialog open={isSettingsModalOpen} onOpenChange={setIsSettingsModalOpen}>
        <DialogContent className="max-w-3xl max-h-[90vh] overflow-y-auto" dir="rtl">
          <DialogHeader>
            <DialogTitle className="text-xl text-[#5B21B6] flex items-center gap-2">
              <Settings className="w-6 h-6" />
              إعدادات محرك التذكير الآلي
            </DialogTitle>
            <DialogDescription>
              قم بتخصيص قواعد إرسال التذكيرات والرسائل التلقائية
            </DialogDescription>
          </DialogHeader>

          <div className="space-y-6 mt-4">
            {/* Reminder Rules Section */}
            <div>
              <h3 className="text-lg font-semibold text-gray-900 mb-4">قواعد التذكير</h3>
              <div className="space-y-3">
                {reminderRules.map((rule, index) => (
                  <div 
                    key={rule.id}
                    className="bg-gray-50 rounded-lg p-4 border border-gray-200"
                  >
                    <div className="flex items-center justify-between mb-3">
                      <Label className="text-sm font-semibold text-gray-700">
                        القاعدة {index + 1}
                      </Label>
                      <Switch 
                        checked={rule.enabled}
                        onCheckedChange={(checked) => {
                          const updated = [...reminderRules];
                          updated[index].enabled = checked;
                          setReminderRules(updated);
                        }}
                        className="data-[state=checked]:bg-[#10B981]"
                      />
                    </div>
                    <div className="flex flex-wrap items-center gap-2 text-sm">
                      <span className="text-gray-700">أرسل تذكيراً</span>
                      {rule.type === 'before' && (
                        <>
                          <span className="text-gray-700">قبل</span>
                          <Input 
                            type="number" 
                            value={rule.days}
                            onChange={(e) => {
                              const updated = [...reminderRules];
                              updated[index].days = parseInt(e.target.value) || 0;
                              setReminderRules(updated);
                            }}
                            className="w-16 h-8 text-center"
                          />
                          <span className="text-gray-700">يوم من تاريخ الاستحقاق</span>
                        </>
                      )}
                      {rule.type === 'on-due' && (
                        <span className="text-gray-700 font-medium">في نفس يوم الاستحقاق</span>
                      )}
                      {rule.type === 'after' && (
                        <>
                          <span className="text-gray-700">بعد</span>
                          <Input 
                            type="number" 
                            value={rule.days}
                            onChange={(e) => {
                              const updated = [...reminderRules];
                              updated[index].days = parseInt(e.target.value) || 0;
                              setReminderRules(updated);
                            }}
                            className="w-16 h-8 text-center"
                          />
                          <span className="text-gray-700">يوم من التأخير (رسالة تصعيدية)</span>
                        </>
                      )}
                    </div>
                  </div>
                ))}
              </div>
            </div>

            {/* Message Template Section */}
            <div>
              <h3 className="text-lg font-semibold text-gray-900 mb-2">قالب رسالة التذكير</h3>
              <p className="text-sm text-gray-600 mb-3">
                استخدم المتغيرات التالية: <code className="bg-gray-100 px-2 py-1 rounded text-xs">[CustomerName]</code>{' '}
                <code className="bg-gray-100 px-2 py-1 rounded text-xs">[Amount]</code>{' '}
                <code className="bg-gray-100 px-2 py-1 rounded text-xs">[InvoiceNumber]</code>{' '}
                <code className="bg-gray-100 px-2 py-1 rounded text-xs">[DueDate]</code>
              </p>
              <Textarea
                value={messageTemplate}
                onChange={(e) => setMessageTemplate(e.target.value)}
                rows={8}
                className="font-mono text-sm"
              />
            </div>

            {/* Preview Section */}
            <div className="bg-blue-50 rounded-lg p-4 border border-blue-200">
              <h4 className="text-sm font-semibold text-blue-900 mb-2">معاينة الرسالة:</h4>
              <div className="bg-white rounded p-3 text-sm text-gray-700 whitespace-pre-wrap border border-blue-100">
                {messageTemplate
                  .replace('[CustomerName]', 'محمد السعيد')
                  .replace('[Amount]', '5,420.50')
                  .replace('[InvoiceNumber]', 'INV-2025-1234')
                  .replace('[DueDate]', '01/11/2025')}
              </div>
            </div>

            {/* Action Buttons */}
            <div className="flex items-center justify-end gap-3 pt-4 border-t border-gray-200">
              <Button 
                variant="outline"
                onClick={() => setIsSettingsModalOpen(false)}
              >
                إلغاء
              </Button>
              <Button 
                className="bg-[#10B981] hover:bg-[#059669] text-white"
                onClick={() => {
                  alert('✅ تم حفظ إعدادات محرك التذكير بنجاح!');
                  setIsSettingsModalOpen(false);
                }}
              >
                حفظ الإعدادات
              </Button>
            </div>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}

