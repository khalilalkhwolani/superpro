import { useState } from 'react';
import { Search, Plus, Eye, ArrowRightLeft } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import StockTransferCreate from './StockTransferCreate';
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

interface StockTransfer {
  id: string;
  reference: string;
  date: string;
  fromBranch: string;
  toBranch: string;
  itemsCount: number;
  status: 'received' | 'in-transit' | 'sent' | 'pending';
  statusLabel: string;
}

export default function StockTransfers() {
  const [showCreateForm, setShowCreateForm] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [fromBranchFilter, setFromBranchFilter] = useState('all');
  const [toBranchFilter, setToBranchFilter] = useState('all');

  // Sample data
  const [transfers] = useState<StockTransfer[]>([
    {
      id: '1',
      reference: 'TR-001',
      date: '04/11/2025',
      fromBranch: 'الفرع الرئيسي',
      toBranch: 'فرع العليا',
      itemsCount: 15,
      status: 'received',
      statusLabel: 'تم الاستلام',
    },
    {
      id: '2',
      reference: 'TR-002',
      date: '03/11/2025',
      fromBranch: 'المستودع المركزي',
      toBranch: 'الفرع الرئيسي',
      itemsCount: 8,
      status: 'in-transit',
      statusLabel: 'قيد النقل',
    },
    {
      id: '3',
      reference: 'TR-003',
      date: '01/11/2025',
      fromBranch: 'فرع العليا',
      toBranch: 'الفرع الرئيسي',
      itemsCount: 22,
      status: 'sent',
      statusLabel: 'تم الإرسال',
    },
    {
      id: '4',
      reference: 'TR-004',
      date: '31/10/2025',
      fromBranch: 'الفرع الرئيسي',
      toBranch: 'المستودع المركزي',
      itemsCount: 12,
      status: 'pending',
      statusLabel: 'قيد الانتظار',
    },
    {
      id: '5',
      reference: 'TR-005',
      date: '30/10/2025',
      fromBranch: 'فرع النخيل',
      toBranch: 'فرع العليا',
      itemsCount: 18,
      status: 'received',
      statusLabel: 'تم الاستلام',
    },
    {
      id: '6',
      reference: 'TR-006',
      date: '29/10/2025',
      fromBranch: 'المستودع المركزي',
      toBranch: 'فرع النخيل',
      itemsCount: 25,
      status: 'in-transit',
      statusLabel: 'قيد النقل',
    },
    {
      id: '7',
      reference: 'TR-007',
      date: '28/10/2025',
      fromBranch: 'فرع العليا',
      toBranch: 'المستودع المركزي',
      itemsCount: 9,
      status: 'sent',
      statusLabel: 'تم الإرسال',
    },
    {
      id: '8',
      reference: 'TR-008',
      date: '27/10/2025',
      fromBranch: 'الفرع الرئيسي',
      toBranch: 'فرع النخيل',
      itemsCount: 14,
      status: 'received',
      statusLabel: 'تم الاستلام',
    },
  ]);

  // Available branches
  const branches = [
    'الفرع الرئيسي',
    'فرع العليا',
    'فرع النخيل',
    'المستودع المركزي',
  ];

  // Filter transfers
  const filteredTransfers = transfers.filter((transfer) => {
    const matchesSearch = 
      transfer.reference.toLowerCase().includes(searchQuery.toLowerCase()) ||
      transfer.fromBranch.toLowerCase().includes(searchQuery.toLowerCase()) ||
      transfer.toBranch.toLowerCase().includes(searchQuery.toLowerCase());
    const matchesFromBranch = fromBranchFilter === 'all' || transfer.fromBranch === fromBranchFilter;
    const matchesToBranch = toBranchFilter === 'all' || transfer.toBranch === toBranchFilter;
    return matchesSearch && matchesFromBranch && matchesToBranch;
  });

  // Get status badge color
  const getStatusBadgeColor = (status: string) => {
    switch (status) {
      case 'received':
        return 'bg-[#10B981]/10 text-[#10B981] hover:bg-[#10B981]/10';
      case 'in-transit':
        return 'bg-blue-100 text-blue-700 hover:bg-blue-100';
      case 'sent':
        return 'bg-[#F59E0B]/10 text-[#F59E0B] hover:bg-[#F59E0B]/10';
      case 'pending':
        return 'bg-gray-100 text-gray-700 hover:bg-gray-100';
      default:
        return 'bg-gray-100 text-gray-700 hover:bg-gray-100';
    }
  };

  // If create form is shown, render it instead
  if (showCreateForm) {
    return <StockTransferCreate onBack={() => setShowCreateForm(false)} />;
  }

  return (
    <div className="p-8">
      {/* Header */}
      <div className="mb-8 flex items-center justify-between">
        <div>
          <h1 className="text-gray-900 mb-2">التحويلات المخزنية</h1>
          <p className="text-gray-600">إدارة عمليات نقل المخزون بين الفروع والمخازن</p>
        </div>
        <Button 
          className="bg-[#10B981] hover:bg-[#059669] text-white gap-2"
          onClick={() => setShowCreateForm(true)}
        >
          <Plus className="w-5 h-5" />
          إنشاء طلب تحويل
        </Button>
      </div>

      {/* Search and Filters */}
      <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
          {/* Search */}
          <div className="relative">
            <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
            <Input
              type="text"
              placeholder="ابحث برقم المرجع..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pr-10"
            />
          </div>

          {/* From Branch Filter */}
          <div>
            <Select value={fromBranchFilter} onValueChange={setFromBranchFilter}>
              <SelectTrigger>
                <SelectValue placeholder="من فرع:" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع الفروع (من)</SelectItem>
                {branches.map((branch) => (
                  <SelectItem key={branch} value={branch}>
                    {branch}
                  </SelectItem>
                ))}
              </SelectContent>
            </Select>
          </div>

          {/* To Branch Filter */}
          <div>
            <Select value={toBranchFilter} onValueChange={setToBranchFilter}>
              <SelectTrigger>
                <SelectValue placeholder="إلى فرع:" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع الفروع (إلى)</SelectItem>
                {branches.map((branch) => (
                  <SelectItem key={branch} value={branch}>
                    {branch}
                  </SelectItem>
                ))}
              </SelectContent>
            </Select>
          </div>
        </div>
      </div>

      {/* Transfers Table */}
      <div className="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50">
              <TableHead className="text-right">رقم المرجع</TableHead>
              <TableHead className="text-right">التاريخ</TableHead>
              <TableHead className="text-right">من فرع/مخزن</TableHead>
              <TableHead className="text-right">إلى فرع/مخزن</TableHead>
              <TableHead className="text-right">عدد الأصناف</TableHead>
              <TableHead className="text-right">الحالة</TableHead>
              <TableHead className="text-right">الإجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {filteredTransfers.length === 0 ? (
              <TableRow>
                <TableCell colSpan={7} className="text-center py-8 text-gray-500">
                  لا توجد تحويلات مخزنية
                </TableCell>
              </TableRow>
            ) : (
              filteredTransfers.map((transfer) => (
                <TableRow key={transfer.id} className="hover:bg-gray-50">
                  <TableCell>
                    <div className="flex items-center gap-2">
                      <div className="w-8 h-8 rounded-lg bg-[#5B21B6]/10 flex items-center justify-center">
                        <ArrowRightLeft className="w-4 h-4 text-[#5B21B6]" />
                      </div>
                      <span className="text-gray-900">{transfer.reference}</span>
                    </div>
                  </TableCell>
                  <TableCell className="text-gray-600">{transfer.date}</TableCell>
                  <TableCell className="text-gray-900">{transfer.fromBranch}</TableCell>
                  <TableCell className="text-gray-900">{transfer.toBranch}</TableCell>
                  <TableCell>
                    <span className="text-gray-900">
                      {transfer.itemsCount.toLocaleString('en-US')} صنف
                    </span>
                  </TableCell>
                  <TableCell>
                    <Badge className={getStatusBadgeColor(transfer.status)}>
                      {transfer.statusLabel}
                    </Badge>
                  </TableCell>
                  <TableCell>
                    <Button
                      variant="ghost"
                      size="sm"
                      className="text-[#5B21B6] hover:text-[#5B21B6] hover:bg-[#5B21B6]/10"
                    >
                      <Eye className="w-4 h-4" />
                    </Button>
                  </TableCell>
                </TableRow>
              ))
            )}
          </TableBody>
        </Table>

        {/* Pagination or Summary */}
        {filteredTransfers.length > 0 && (
          <div className="px-6 py-4 border-t border-gray-200 bg-gray-50">
            <p className="text-sm text-gray-600">
              عرض {filteredTransfers.length.toLocaleString('en-US')} من {transfers.length.toLocaleString('en-US')} تحويل
            </p>
          </div>
        )}
      </div>
    </div>
  );
}

