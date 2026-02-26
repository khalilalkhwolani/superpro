import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Plus, Trash2, Save, FileText, Calendar, DollarSign } from 'lucide-react';
import { Separator } from '@/shared/components/ui/separator';

interface JournalEntryLine {
  id: number;
  account_id: number;
  account_name: string;
  description: string;
  debit_amount: number;
  credit_amount: number;
  branch_id?: number;
}

export default function JournalVouchers() {
  const [entryDate, setEntryDate] = useState(new Date().toISOString().split('T')[0]);
  const [description, setDescription] = useState('');
  const [currencyId, setCurrencyId] = useState('1');
  const [exchangeRate, setExchangeRate] = useState('1.0');
  const [status, setStatus] = useState('draft');
  const [lines, setLines] = useState<JournalEntryLine[]>([
    { id: 1, account_id: 0, account_name: '', description: '', debit_amount: 0, credit_amount: 0 }
  ]);

  // Mock chart of accounts data
  const chartOfAccounts = [
    { id: 1, name: 'النقدية' },
    { id: 2, name: 'البنك' },
    { id: 3, name: 'الحسابات المدينة' },
    { id: 4, name: 'المخزون' },
    { id: 5, name: 'الإيرادات' },
    { id: 6, name: 'المصروفات' },
  ];

  const addLine = () => {
    const newLine: JournalEntryLine = {
      id: lines.length + 1,
      account_id: 0,
      account_name: '',
      description: '',
      debit_amount: 0,
      credit_amount: 0
    };
    setLines([...lines, newLine]);
  };

  const removeLine = (id: number) => {
    if (lines.length > 1) {
      setLines(lines.filter(line => line.id !== id));
    }
  };

  const updateLine = (id: number, field: keyof JournalEntryLine, value: any) => {
    setLines(lines.map(line => {
      if (line.id === id) {
        const updatedLine = { ...line, [field]: value };

        // If account_id changed, update account_name
        if (field === 'account_id') {
          const account = chartOfAccounts.find(acc => acc.id === parseInt(value));
          updatedLine.account_name = account ? account.name : '';
        }

        return updatedLine;
      }
      return line;
    }));
  };

  const calculateTotals = () => {
    const totalDebit = lines.reduce((sum, line) => sum + (line.debit_amount || 0), 0);
    const totalCredit = lines.reduce((sum, line) => sum + (line.credit_amount || 0), 0);
    return { totalDebit, totalCredit };
  };

  const { totalDebit, totalCredit } = calculateTotals();
  const isBalanced = Math.abs(totalDebit - totalCredit) < 0.01;

  const handleSave = () => {
    if (!description.trim()) {
      alert('الرجاء إدخال وصف للقيد');
      return;
    }

    if (!isBalanced) {
      alert('القيد غير متوازن. يجب أن يتساوى مجموع المدين مع مجموع الدائن');
      return;
    }

    if (lines.some(line => !line.account_id)) {
      alert('الرجاء اختيار حساب لجميع البنود');
      return;
    }

    const journalEntryData = {
      entry_date: entryDate,
      description,
      currency_id: parseInt(currencyId),
      exchange_rate: parseFloat(exchangeRate),
      status,
      lines: lines.map(line => ({
        account_id: line.account_id,
        description: line.description,
        debit_amount: line.debit_amount || 0,
        credit_amount: line.credit_amount || 0,
        branch_id: line.branch_id
      }))
    };

    console.log('Saving journal entry:', journalEntryData);
    // TODO: Make API call to save journal entry
    alert('تم حفظ القيد بنجاح');
  };

  const handlePost = () => {
    if (!isBalanced) {
      alert('لا يمكن ترحيل قيد غير متوازن');
      return;
    }

    setStatus('posted');
    console.log('Posting journal entry');
    // TODO: Make API call to post journal entry
    alert('تم ترحيل القيد بنجاح');
  };

  return (
    <div className="px-[10px] py-[32px]">
      {/* Header */}
      <div className="mb-6">
        <h1 className="text-[#5B21B6] mb-2">القيود اليومية</h1>
        <p className="text-gray-600">إنشاء وإدارة القيود اليومية للنظام المحاسبي</p>
      </div>

      {/* Journal Entry Header */}
      <Card className="border-none shadow-md mb-6">
        <CardHeader className="bg-[#f4f6f8] pb-4">
          <CardTitle className="text-[#5B21B6] flex items-center gap-2">
            <FileText className="w-5 h-5" />
            بيانات القيد
          </CardTitle>
        </CardHeader>
        <CardContent className="pt-6">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
            {/* Date */}
            <div className="space-y-2">
              <Label htmlFor="entryDate" className="text-gray-700">
                تاريخ القيد
              </Label>
              <div className="relative">
                <Calendar className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                <Input
                  id="entryDate"
                  type="date"
                  value={entryDate}
                  onChange={(e) => setEntryDate(e.target.value)}
                  className="pr-10 bg-white border-gray-300 h-12"
                />
              </div>
            </div>

            {/* Status */}
            <div className="space-y-2">
              <Label htmlFor="status" className="text-gray-700">
                حالة القيد
              </Label>
              <Select value={status} onValueChange={setStatus}>
                <SelectTrigger className="bg-white border-gray-300 h-12">
                  <SelectValue />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  <SelectItem value="draft">مسودة</SelectItem>
                  <SelectItem value="posted">مُرحل</SelectItem>
                  <SelectItem value="cancelled">ملغي</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Description */}
            <div className="lg:col-span-2 space-y-2">
              <Label htmlFor="description" className="text-gray-700">
                وصف القيد
              </Label>
              <Input
                id="description"
                value={description}
                onChange={(e) => setDescription(e.target.value)}
                placeholder="أدخل وصفاً للقيد..."
                className="bg-white border-gray-300 h-12"
              />
            </div>

            {/* Currency and Exchange Rate */}
            <div className="space-y-2">
              <Label htmlFor="currency" className="text-gray-700">
                العملة
              </Label>
              <Select value={currencyId} onValueChange={setCurrencyId}>
                <SelectTrigger className="bg-white border-gray-300 h-12">
                  <SelectValue />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  <SelectItem value="1">ريال سعودي (SAR)</SelectItem>
                  <SelectItem value="2">دولار أمريكي (USD)</SelectItem>
                </SelectContent>
              </Select>
            </div>

            <div className="space-y-2">
              <Label htmlFor="exchangeRate" className="text-gray-700">
                سعر الصرف
              </Label>
              <Input
                id="exchangeRate"
                type="number"
                step="0.01"
                value={exchangeRate}
                onChange={(e) => setExchangeRate(e.target.value)}
                className="bg-white border-gray-300 h-12"
              />
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Journal Entry Lines */}
      <Card className="border-none shadow-md mb-6">
        <CardHeader className="bg-[#f4f6f8]">
          <div className="flex items-center justify-between">
            <CardTitle className="text-[#5B21B6]">
              بنود القيد ({lines.length} بند)
            </CardTitle>
            <Button
              onClick={addLine}
              className="bg-[#10B981] hover:bg-[#059669] text-white"
            >
              <Plus className="w-4 h-4 ml-2" />
              إضافة بند
            </Button>
          </div>
        </CardHeader>
        <CardContent className="p-0 rounded-[--1px] rounded-[-7px] rounded-[-7px]">
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-gray-50">
                  <TableHead className="text-right text-gray-700">#</TableHead>
                  <TableHead className="text-right text-gray-700">الحساب</TableHead>
                  <TableHead className="text-right text-gray-700">الوصف</TableHead>
                  <TableHead className="text-center text-gray-700">مدين</TableHead>
                  <TableHead className="text-center text-gray-700">دائن</TableHead>
                  <TableHead className="text-center text-gray-700">إجراء</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {lines.map((line, index) => (
                  <TableRow key={line.id} className="hover:bg-gray-50">
                    <TableCell className="text-right text-gray-600">{index + 1}</TableCell>
                    <TableCell className="text-right">
                      <Select
                        value={line.account_id.toString()}
                        onValueChange={(value) => updateLine(line.id, 'account_id', parseInt(value))}
                      >
                        <SelectTrigger className="bg-white border-gray-300">
                          <SelectValue placeholder="اختر الحساب" />
                        </SelectTrigger>
                        <SelectContent dir="rtl">
                          {chartOfAccounts.map(account => (
                            <SelectItem key={account.id} value={account.id.toString()}>
                              {account.name}
                            </SelectItem>
                          ))}
                        </SelectContent>
                      </Select>
                    </TableCell>
                    <TableCell className="text-right">
                      <Input
                        value={line.description}
                        onChange={(e) => updateLine(line.id, 'description', e.target.value)}
                        placeholder="وصف البند"
                        className="bg-white border-gray-300"
                      />
                    </TableCell>
                    <TableCell className="text-center">
                      <Input
                        type="number"
                        step="0.01"
                        min="0"
                        value={line.debit_amount || ''}
                        onChange={(e) => updateLine(line.id, 'debit_amount', parseFloat(e.target.value) || 0)}
                        placeholder="0.00"
                        className="bg-white border-gray-300 text-center w-24"
                      />
                    </TableCell>
                    <TableCell className="text-center">
                      <Input
                        type="number"
                        step="0.01"
                        min="0"
                        value={line.credit_amount || ''}
                        onChange={(e) => updateLine(line.id, 'credit_amount', parseFloat(e.target.value) || 0)}
                        placeholder="0.00"
                        className="bg-white border-gray-300 text-center w-24"
                      />
                    </TableCell>
                    <TableCell className="text-center">
                      <Button
                        size="sm"
                        variant="ghost"
                        onClick={() => removeLine(line.id)}
                        disabled={lines.length === 1}
                        className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0"
                      >
                        <Trash2 className="w-4 h-4" />
                      </Button>
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </div>
        </CardContent>
      </Card>

      {/* Totals and Actions */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-6">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {/* Totals */}
            <div className="space-y-4">
              <div className="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                <span className="text-gray-700">إجمالي المدين</span>
                <span className={`text-lg font-bold ${isBalanced ? 'text-green-600' : 'text-red-600'}`}>
                  {totalDebit.toFixed(2)} ريال
                </span>
              </div>

              <div className="flex justify-between items-center p-4 bg-gray-50 rounded-lg">
                <span className="text-gray-700">إجمالي الدائن</span>
                <span className={`text-lg font-bold ${isBalanced ? 'text-green-600' : 'text-red-600'}`}>
                  {totalCredit.toFixed(2)} ريال
                </span>
              </div>

              <Separator className="my-4" />

              <div className={`flex justify-between items-center p-4 rounded-lg ${
                isBalanced ? 'bg-green-50' : 'bg-red-50'
              }`}>
                <span className={`font-bold ${isBalanced ? 'text-green-700' : 'text-red-700'}`}>
                  {isBalanced ? 'القيد متوازن ✓' : 'القيد غير متوازن ✗'}
                </span>
                <span className={`text-lg font-bold ${isBalanced ? 'text-green-600' : 'text-red-600'}`}>
                  الفرق: {(totalDebit - totalCredit).toFixed(2)} ريال
                </span>
              </div>
            </div>

            {/* Actions */}
            <div className="space-y-4">
              <div className="flex flex-col gap-3">
                <Button
                  onClick={handleSave}
                  disabled={!isBalanced || !description.trim()}
                  className="bg-[#10B981] hover:bg-[#059669] text-white h-12"
                >
                  <Save className="w-4 h-4 ml-2" />
                  حفظ القيد
                </Button>

                {status === 'draft' && (
                  <Button
                    onClick={handlePost}
                    disabled={!isBalanced}
                    className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white h-12"
                  >
                    <DollarSign className="w-4 h-4 ml-2" />
                    ترحيل القيد
                  </Button>
                )}
              </div>
            </div>
          </div>
        </CardContent>
      </Card>
    </div>
  );
}
