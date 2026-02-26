import { useState, useEffect } from 'react';
import { Search, Eye, Printer, RotateCcw, Calendar, Download, Plus, ShoppingCart, PackageMinus, TrendingUp, X, Trash2 } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';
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
import { EmptyState } from '@/shared/components/feedback';

interface PurchaseInvoiceData {
    id: string;
    invoiceNumber: string;
    date: string;
    supplier: string;
    total: number;
    status: 'draft' | 'confirmed' | 'paid' | 'partially_paid' | 'overdue' | 'cancelled';
}

export default function PurchaseInvoicesList() {
    const [searchQuery, setSearchQuery] = useState('');
    const [dateRange, setDateRange] = useState('all');
    const [purchaseInvoices, setPurchaseInvoices] = useState<PurchaseInvoiceData[]>([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState<string | null>(null);

    const fetchPurchaseInvoices = async () => {
        try {
            setLoading(true);
            setError(null);
            const response = await api.get(API_ENDPOINTS.PURCHASES.INVOICES.INDEX);
            const invoicesData = response.data.data?.data || response.data.data || response.data;

            const mappedInvoices = invoicesData.map((invoice: any) => ({
                id: invoice.id,
                invoiceNumber: invoice.invoice_number,
                date: new Date(invoice.invoice_date).toLocaleDateString('ar-SA'),
                supplier: invoice.supplier?.name || 'غير محدد',
                total: invoice.grand_total,
                status: invoice.status,
            }));

            setPurchaseInvoices(mappedInvoices);
        } catch (err: any) {
            setError(err.response?.data?.message || 'Failed to fetch purchase invoices');
        } finally {
            setLoading(false);
        }
    };

    useEffect(() => {
        fetchPurchaseInvoices();
    }, []);

    const filteredInvoices = purchaseInvoices.filter((invoice) => {
        const matchesSearch =
            invoice.invoiceNumber.toLowerCase().includes(searchQuery.toLowerCase()) ||
            invoice.supplier.toLowerCase().includes(searchQuery.toLowerCase());
        return matchesSearch;
    });

    const getStatusBadge = (status: string) => {
        const styles = {
            draft: "bg-gray-500",
            confirmed: "bg-emerald-500",
            paid: "bg-blue-500",
            partially_paid: "bg-amber-500",
            overdue: "bg-red-500",
            cancelled: "bg-gray-400"
        };
        const labels = {
            draft: "مسودة",
            confirmed: "مؤكدة",
            paid: "مدفوعة",
            partially_paid: "مدفوعة جزئياً",
            overdue: "متأخرة",
            cancelled: "ملغية"
        };
        return <Badge className={`${styles[status as keyof typeof styles] || 'bg-gray-400'} text-white`}>{labels[status as keyof typeof labels] || status}</Badge>;
    };

    if (loading) return <div className="p-8 text-center text-gray-500">جاري تحميل الفواتير...</div>;
    if (error) return <div className="p-8 text-center text-red-500">{error}</div>;

    return (
        <div className="space-y-4">
            <div className="flex items-center gap-4 mb-4">
                <div className="relative flex-1">
                    <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
                    <Input
                        placeholder="ابحث برقم الفاتورة أو المورد..."
                        value={searchQuery}
                        onChange={(e) => setSearchQuery(e.target.value)}
                        className="pr-10"
                    />
                </div>
                <Select value={dateRange} onValueChange={setDateRange}>
                    <SelectTrigger className="w-[180px]">
                        <SelectValue placeholder="الفترة الزمنية" />
                    </SelectTrigger>
                    <SelectContent>
                        <SelectItem value="all">جميع الفترات</SelectItem>
                        <SelectItem value="today">اليوم</SelectItem>
                        <SelectItem value="week">هذا الأسبوع</SelectItem>
                        <SelectItem value="month">هذا الشهر</SelectItem>
                    </SelectContent>
                </Select>
            </div>

            <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50/50">
                            <TableHead className="text-right">رقم الفاتورة</TableHead>
                            <TableHead className="text-right">التاريخ</TableHead>
                            <TableHead className="text-right">المورد</TableHead>
                            <TableHead className="text-right">الإجمالي</TableHead>
                            <TableHead className="text-center">الحالة</TableHead>
                            <TableHead className="text-center">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredInvoices.length === 0 ? (
                            <TableRow>
                                <TableCell colSpan={6} className="h-[300px]">
                                    <EmptyState icon="search" title="لا توجد فواتير" message="لم يتم العثور على فواتير مطابقة" />
                                </TableCell>
                            </TableRow>
                        ) : (
                            filteredInvoices.map((invoice) => (
                                <TableRow key={invoice.id} className="hover:bg-gray-50/50">
                                    <TableCell className="font-medium text-indigo-600">{invoice.invoiceNumber}</TableCell>
                                    <TableCell>{invoice.date}</TableCell>
                                    <TableCell>{invoice.supplier}</TableCell>
                                    <TableCell className="font-bold">{invoice.total.toLocaleString()} ر.س</TableCell>
                                    <TableCell className="text-center">{getStatusBadge(invoice.status)}</TableCell>
                                    <TableCell>
                                        <div className="flex items-center justify-center gap-2">
                                            <Button size="sm" variant="ghost" className="h-8 w-8 p-0 text-blue-600"><Eye className="w-4 h-4" /></Button>
                                            <Button size="sm" variant="ghost" className="h-8 w-8 p-0 text-gray-600"><Printer className="w-4 h-4" /></Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            ))
                        )}
                    </TableBody>
                </Table>
            </div>
        </div>
    );
}
