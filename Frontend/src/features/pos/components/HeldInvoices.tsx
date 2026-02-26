import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Pause, Play, Trash2, Clock, ShoppingCart, User, DollarSign, Package } from 'lucide-react';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/shared/components/ui/dialog';

import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

interface HeldInvoice {
    id: number;
    customerName: string;
    items: { name: string; quantity: number; price: number }[];
    total: number;
    holdTime: string;
    holdReason: string;
    cashierName: string;
}

export default function HeldInvoices() {
    const { setConfig, resetConfig } = useSubHeader();
    const [searchQuery, setSearchQuery] = useState('');
    const [selectedInvoice, setSelectedInvoice] = useState<HeldInvoice | null>(null);
    const [isDetailModal, setIsDetailModal] = useState(false);

    const [heldInvoices, setHeldInvoices] = useState<HeldInvoice[]>([
        { id: 1001, customerName: 'عميل نقدي', items: [{ name: 'حليب المراعي', quantity: 5, price: 15.50 }, { name: 'خبز توست', quantity: 2, price: 8.00 }], total: 93.50, holdTime: '2026-01-02T09:30:00', holdReason: 'العميل سيعود', cashierName: 'أحمد محمد' },
        { id: 1002, customerName: 'محمد عبدالله', items: [{ name: 'أرز بسمتي 5 كجم', quantity: 2, price: 45.00 }, { name: 'زيت عافية', quantity: 3, price: 28.50 }], total: 175.50, holdTime: '2026-01-02T10:15:00', holdReason: 'انتظار الدفع', cashierName: 'أحمد محمد' },
        { id: 1003, customerName: 'سارة أحمد', items: [{ name: 'شاي ليبتون', quantity: 1, price: 35.00 }, { name: 'سكر 1 كجم', quantity: 5, price: 8.00 }, { name: 'نسكافيه', quantity: 2, price: 55.00 }], total: 185.00, holdTime: '2026-01-02T11:00:00', holdReason: 'التحقق من السعر', cashierName: 'محمد علي' },
        { id: 1004, customerName: 'خالد سعيد', items: [{ name: 'ماء معدني', quantity: 24, price: 2.00 }], total: 48.00, holdTime: '2026-01-02T08:45:00', holdReason: 'انتظار التوصيل', cashierName: 'أحمد محمد' },
    ]);

    const filteredInvoices = heldInvoices.filter(inv =>
        inv.customerName.includes(searchQuery) || inv.id.toString().includes(searchQuery)
    );

    const totalHeldAmount = heldInvoices.reduce((sum, inv) => sum + inv.total, 0);
    const totalItems = heldInvoices.reduce((sum, inv) => sum + inv.items.reduce((s, i) => s + i.quantity, 0), 0);

    useEffect(() => {
        setConfig({
            title: 'الفواتير المعلقة',
            icon: '⏸️',
            description: `${heldInvoices.length} فاتورة معلقة - ${totalHeldAmount.toLocaleString()} ر.س`,
            visible: true,
            actions: (
                <>
                    <SearchBar value={searchQuery} onChange={setSearchQuery} placeholder="🔍 ابحث برقم الفاتورة أو اسم العميل..." />
                </>
            ),
        });
        return () => resetConfig();
    }, [searchQuery, heldInvoices.length, totalHeldAmount]);

    const handleResumeInvoice = (invoice: HeldInvoice) => {
        alert(`جاري استئناف الفاتورة #${invoice.id}\nالإجمالي: ${invoice.total} ر.س`);
        setHeldInvoices(heldInvoices.filter(inv => inv.id !== invoice.id));
    };

    const handleDeleteInvoice = (id: number) => {
        if (confirm('هل أنت متأكد من حذف هذه الفاتورة المعلقة؟')) {
            setHeldInvoices(heldInvoices.filter(inv => inv.id !== id));
        }
    };

    const getHoldDuration = (holdTime: string) => {
        const hold = new Date(holdTime);
        const now = new Date();
        const diffMs = now.getTime() - hold.getTime();
        const diffMins = Math.floor(diffMs / 60000);
        if (diffMins < 60) return `${diffMins} دقيقة`;
        return `${Math.floor(diffMins / 60)} ساعة ${diffMins % 60} دقيقة`;
    };

    return (
        <div dir="rtl">
            {/* Stats */}
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard title="فواتير معلقة" value={heldInvoices.length.toString()} icon={Pause} color="orange" />
                <StatsCard title="إجمالي المبلغ" value={`${totalHeldAmount.toLocaleString()} ر.س`} icon={DollarSign} color="indigo" />
                <StatsCard title="إجمالي المنتجات" value={totalItems.toString()} icon={Package} color="blue" />
                <StatsCard title="أقدم فاتورة" value={heldInvoices.length > 0 ? getHoldDuration(heldInvoices[heldInvoices.length - 1].holdTime) : '-'} icon={Clock} color="red" />
            </div>

            {/* Desktop Table */}
            <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50 border-b border-gray-200">
                            <TableHead className="text-right text-gray-700 font-semibold py-4">رقم الفاتورة</TableHead>
                            <TableHead className="text-right text-gray-700 font-semibold">العميل</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">المنتجات</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الإجمالي</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">مدة التعليق</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">السبب</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold w-40">الإجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredInvoices.length === 0 ? (
                            <TableRow><TableCell colSpan={7}><EmptyState icon="receipt" title="لا توجد فواتير معلقة" message="جميع الفواتير مكتملة" /></TableCell></TableRow>
                        ) : (
                            filteredInvoices.map((invoice) => (
                                <TableRow key={invoice.id} className="hover:bg-gray-50 transition-colors">
                                    <TableCell className="py-3">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 rounded-lg bg-orange-100 flex items-center justify-center">
                                                <Pause className="w-5 h-5 text-orange-600" />
                                            </div>
                                            <span className="font-mono font-bold text-[#5B21B6]">#{invoice.id}</span>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <div className="flex items-center gap-2">
                                            <User className="w-4 h-4 text-gray-500" />
                                            <span className="font-medium">{invoice.customerName}</span>
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center">
                                        <Badge variant="outline" className="cursor-pointer" onClick={() => { setSelectedInvoice(invoice); setIsDetailModal(true); }}>
                                            {invoice.items.length} منتج
                                        </Badge>
                                    </TableCell>
                                    <TableCell className="text-center font-bold text-emerald-600">{invoice.total.toLocaleString()} ر.س</TableCell>
                                    <TableCell className="text-center">
                                        <div className="flex items-center justify-center gap-1 text-orange-600">
                                            <Clock className="w-4 h-4" />
                                            {getHoldDuration(invoice.holdTime)}
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center"><Badge className="bg-gray-100 text-gray-700">{invoice.holdReason}</Badge></TableCell>
                                    <TableCell className="text-center">
                                        <div className="flex items-center justify-center gap-2">
                                            <Button size="sm" onClick={() => handleResumeInvoice(invoice)} className="bg-emerald-600 hover:bg-emerald-700 text-white">
                                                <Play className="w-4 h-4 ml-1" /> استئناف
                                            </Button>
                                            <Button size="sm" variant="outline" onClick={() => handleDeleteInvoice(invoice.id)} className="border-red-300 text-red-600 hover:bg-red-50">
                                                <Trash2 className="w-4 h-4" />
                                            </Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            ))
                        )}
                    </TableBody>
                </Table>
            </div>

            {/* Mobile Cards */}
            <div className="md:hidden space-y-4">
                {filteredInvoices.map((invoice) => (
                    <Card key={invoice.id} className="border-r-4 border-r-orange-500">
                        <CardContent className="p-4">
                            <div className="flex items-center justify-between mb-3">
                                <div className="flex items-center gap-2">
                                    <Pause className="w-5 h-5 text-orange-600" />
                                    <span className="font-mono font-bold text-[#5B21B6]">#{invoice.id}</span>
                                </div>
                                <Badge className="bg-orange-100 text-orange-700">{getHoldDuration(invoice.holdTime)}</Badge>
                            </div>
                            <div className="space-y-2 mb-3">
                                <p className="flex items-center gap-2"><User className="w-4 h-4 text-gray-500" /> {invoice.customerName}</p>
                                <p className="flex items-center gap-2"><ShoppingCart className="w-4 h-4 text-gray-500" /> {invoice.items.length} منتج</p>
                                <p className="font-bold text-lg text-emerald-600">{invoice.total.toLocaleString()} ر.س</p>
                            </div>
                            <div className="flex gap-2">
                                <Button size="sm" onClick={() => handleResumeInvoice(invoice)} className="flex-1 bg-emerald-600 hover:bg-emerald-700 text-white">
                                    <Play className="w-4 h-4 ml-1" /> استئناف
                                </Button>
                                <Button size="sm" variant="outline" onClick={() => handleDeleteInvoice(invoice.id)} className="border-red-300 text-red-600">
                                    <Trash2 className="w-4 h-4" />
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                ))}
            </div>

            {/* Invoice Detail Modal */}
            <Dialog open={isDetailModal} onOpenChange={setIsDetailModal}>
                <DialogContent dir="rtl" className="max-w-md">
                    <DialogHeader>
                        <DialogTitle className="text-[#5B21B6]">تفاصيل الفاتورة #{selectedInvoice?.id}</DialogTitle>
                        <DialogDescription>{selectedInvoice?.customerName}</DialogDescription>
                    </DialogHeader>
                    <div className="py-4">
                        <Table>
                            <TableHeader>
                                <TableRow><TableHead className="text-right">المنتج</TableHead><TableHead className="text-center">الكمية</TableHead><TableHead className="text-center">السعر</TableHead></TableRow>
                            </TableHeader>
                            <TableBody>
                                {selectedInvoice?.items.map((item, idx) => (
                                    <TableRow key={idx}>
                                        <TableCell>{item.name}</TableCell>
                                        <TableCell className="text-center">{item.quantity}</TableCell>
                                        <TableCell className="text-center">{(item.quantity * item.price).toFixed(2)} ر.س</TableCell>
                                    </TableRow>
                                ))}
                            </TableBody>
                        </Table>
                        <div className="mt-4 p-4 bg-gray-50 rounded-lg text-center">
                            <p className="text-sm text-gray-500">الإجمالي</p>
                            <p className="text-2xl font-bold text-[#5B21B6]">{selectedInvoice?.total.toLocaleString()} ر.س</p>
                        </div>
                    </div>
                    <DialogFooter>
                        <Button variant="outline" onClick={() => setIsDetailModal(false)}>إغلاق</Button>
                        <Button onClick={() => { if (selectedInvoice) handleResumeInvoice(selectedInvoice); setIsDetailModal(false); }} className="bg-emerald-600 hover:bg-emerald-700 text-white">
                            <Play className="w-4 h-4 ml-1" /> استئناف الفاتورة
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    );
}
