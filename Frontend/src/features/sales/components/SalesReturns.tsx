import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Badge } from '@/shared/components/ui/badge';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Textarea } from '@/shared/components/ui/textarea';
import { RotateCcw, Package, DollarSign, Search, CheckCircle, Clock, AlertTriangle } from 'lucide-react';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/shared/components/ui/dialog';
import { Checkbox } from '@/shared/components/ui/checkbox';

import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

interface SaleItem {
    id: number;
    name: string;
    quantity: number;
    price: number;
    returnQuantity: number;
    selected: boolean;
}

interface Sale {
    id: number;
    date: string;
    customerName: string;
    items: SaleItem[];
    total: number;
    paymentMethod: string;
    status: 'completed' | 'partial_return' | 'full_return';
}

export default function SalesReturns() {
    const { setConfig, resetConfig } = useSubHeader();
    const [searchQuery, setSearchQuery] = useState('');
    const [selectedSale, setSelectedSale] = useState<Sale | null>(null);
    const [isReturnModal, setIsReturnModal] = useState(false);
    const [returnReason, setReturnReason] = useState('');
    const [returnItems, setReturnItems] = useState<SaleItem[]>([]);

    const [sales] = useState<Sale[]>([
        { id: 5001, date: '2026-01-02T10:30:00', customerName: 'عميل نقدي', items: [{ id: 1, name: 'حليب المراعي', quantity: 5, price: 15.50, returnQuantity: 0, selected: false }, { id: 2, name: 'خبز توست', quantity: 2, price: 8.00, returnQuantity: 0, selected: false }], total: 93.50, paymentMethod: 'نقدي', status: 'completed' },
        { id: 5002, date: '2026-01-02T09:15:00', customerName: 'محمد عبدالله', items: [{ id: 1, name: 'أرز بسمتي 5 كجم', quantity: 2, price: 45.00, returnQuantity: 0, selected: false }, { id: 2, name: 'زيت عافية', quantity: 3, price: 28.50, returnQuantity: 0, selected: false }], total: 175.50, paymentMethod: 'بطاقة', status: 'completed' },
        { id: 5003, date: '2026-01-01T15:00:00', customerName: 'سارة أحمد', items: [{ id: 1, name: 'شاي ليبتون', quantity: 2, price: 35.00, returnQuantity: 1, selected: false }], total: 70.00, paymentMethod: 'نقدي', status: 'partial_return' },
        { id: 5004, date: '2026-01-01T11:00:00', customerName: 'خالد سعيد', items: [{ id: 1, name: 'بسكويت أوريو', quantity: 10, price: 7.50, returnQuantity: 10, selected: false }], total: 75.00, paymentMethod: 'نقدي', status: 'full_return' },
    ]);

    const [returnHistory] = useState([
        { id: 1, saleId: 5003, date: '2026-01-01T16:00:00', amount: 35.00, items: 1, reason: 'منتج تالف' },
        { id: 2, saleId: 5004, date: '2026-01-01T12:00:00', amount: 75.00, items: 10, reason: 'خطأ في الطلب' },
    ]);

    const filteredSales = sales.filter(s =>
        s.id.toString().includes(searchQuery) || s.customerName.includes(searchQuery)
    );

    const totalReturns = returnHistory.length;
    const totalReturnAmount = returnHistory.reduce((sum, r) => sum + r.amount, 0);

    useEffect(() => {
        setConfig({
            title: 'مرتجعات المبيعات',
            icon: '↩️',
            description: `${totalReturns} مرتجع - ${totalReturnAmount.toLocaleString()} ر.س`,
            visible: true,
            actions: (
                <SearchBar value={searchQuery} onChange={setSearchQuery} placeholder="🔍 ابحث برقم الفاتورة أو اسم العميل..." />
            ),
        });
        return () => resetConfig();
    }, [searchQuery, totalReturns, totalReturnAmount]);

    const handleStartReturn = (sale: Sale) => {
        setSelectedSale(sale);
        setReturnItems(sale.items.map(item => ({ ...item, returnQuantity: 0, selected: false })));
        setIsReturnModal(true);
    };

    const toggleItemSelect = (id: number) => {
        setReturnItems(returnItems.map(item =>
            item.id === id ? { ...item, selected: !item.selected, returnQuantity: !item.selected ? item.quantity : 0 } : item
        ));
    };

    const updateReturnQuantity = (id: number, qty: number) => {
        setReturnItems(returnItems.map(item =>
            item.id === id ? { ...item, returnQuantity: Math.min(Math.max(0, qty), item.quantity) } : item
        ));
    };

    const calculateReturnTotal = () => {
        return returnItems.filter(i => i.selected).reduce((sum, item) => sum + (item.returnQuantity * item.price), 0);
    };

    const handleConfirmReturn = () => {
        const returnTotal = calculateReturnTotal();
        const selectedItems = returnItems.filter(i => i.selected && i.returnQuantity > 0);
        if (selectedItems.length === 0) {
            alert('الرجاء اختيار منتج واحد على الأقل للإرجاع');
            return;
        }
        if (!returnReason.trim()) {
            alert('الرجاء إدخال سبب الإرجاع');
            return;
        }
        alert(`تم تأكيد المرتجع\nالمبلغ المسترد: ${returnTotal.toFixed(2)} ر.س\nعدد المنتجات: ${selectedItems.reduce((s, i) => s + i.returnQuantity, 0)}`);
        setIsReturnModal(false);
        setReturnReason('');
    };

    const getStatusBadge = (status: string) => {
        switch (status) {
            case 'completed': return <Badge className="bg-emerald-100 text-emerald-700">مكتملة</Badge>;
            case 'partial_return': return <Badge className="bg-orange-100 text-orange-700">مرتجع جزئي</Badge>;
            case 'full_return': return <Badge className="bg-red-100 text-red-700">مرتجع كامل</Badge>;
            default: return <Badge>{status}</Badge>;
        }
    };

    return (
        <div dir="rtl">
            {/* Stats */}
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard title="إجمالي المرتجعات" value={totalReturns.toString()} icon={RotateCcw} color="orange" />
                <StatsCard title="قيمة المرتجعات" value={`${totalReturnAmount.toLocaleString()} ر.س`} icon={DollarSign} color="red" />
                <StatsCard title="فواتير اليوم" value={sales.filter(s => s.date.includes('2026-01-02')).length.toString()} icon={Package} color="indigo" />
                <StatsCard title="نسبة المرتجعات" value={`${((totalReturns / sales.length) * 100).toFixed(1)}%`} icon={AlertTriangle} color="yellow" />
            </div>

            {/* Sales Table */}
            <Card className="mb-6">
                <CardHeader><CardTitle className="text-[#5B21B6]">الفواتير - اختر فاتورة للإرجاع</CardTitle></CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow className="bg-gray-50">
                                <TableHead className="text-right">رقم الفاتورة</TableHead>
                                <TableHead className="text-right">العميل</TableHead>
                                <TableHead className="text-center">التاريخ</TableHead>
                                <TableHead className="text-center">الإجمالي</TableHead>
                                <TableHead className="text-center">طريقة الدفع</TableHead>
                                <TableHead className="text-center">الحالة</TableHead>
                                <TableHead className="text-center w-32">إجراء</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {filteredSales.length === 0 ? (
                                <TableRow><TableCell colSpan={7}><EmptyState icon="search" title="لا توجد فواتير" message="جرب البحث بكلمة أخرى" /></TableCell></TableRow>
                            ) : (
                                filteredSales.map((sale) => (
                                    <TableRow key={sale.id} className="hover:bg-gray-50">
                                        <TableCell className="font-mono font-bold text-[#5B21B6]">#{sale.id}</TableCell>
                                        <TableCell>{sale.customerName}</TableCell>
                                        <TableCell className="text-center">{new Date(sale.date).toLocaleString('ar-SA')}</TableCell>
                                        <TableCell className="text-center font-semibold">{sale.total.toLocaleString()} ر.س</TableCell>
                                        <TableCell className="text-center"><Badge variant="outline">{sale.paymentMethod}</Badge></TableCell>
                                        <TableCell className="text-center">{getStatusBadge(sale.status)}</TableCell>
                                        <TableCell className="text-center">
                                            <Button
                                                size="sm"
                                                onClick={() => handleStartReturn(sale)}
                                                disabled={sale.status === 'full_return'}
                                                className="bg-orange-500 hover:bg-orange-600 text-white disabled:opacity-50"
                                            >
                                                <RotateCcw className="w-4 h-4 ml-1" /> إرجاع
                                            </Button>
                                        </TableCell>
                                    </TableRow>
                                ))
                            )}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            {/* Recent Returns */}
            <Card>
                <CardHeader><CardTitle className="text-[#5B21B6]">سجل المرتجعات الأخيرة</CardTitle></CardHeader>
                <CardContent>
                    <Table>
                        <TableHeader>
                            <TableRow className="bg-gray-50">
                                <TableHead className="text-right">رقم الفاتورة</TableHead>
                                <TableHead className="text-center">التاريخ</TableHead>
                                <TableHead className="text-center">المبلغ المسترد</TableHead>
                                <TableHead className="text-center">عدد المنتجات</TableHead>
                                <TableHead className="text-right">السبب</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            {returnHistory.map((ret) => (
                                <TableRow key={ret.id}>
                                    <TableCell className="font-mono">#{ret.saleId}</TableCell>
                                    <TableCell className="text-center">{new Date(ret.date).toLocaleString('ar-SA')}</TableCell>
                                    <TableCell className="text-center font-bold text-red-600">-{ret.amount.toLocaleString()} ر.س</TableCell>
                                    <TableCell className="text-center">{ret.items}</TableCell>
                                    <TableCell>{ret.reason}</TableCell>
                                </TableRow>
                            ))}
                        </TableBody>
                    </Table>
                </CardContent>
            </Card>

            {/* Return Modal */}
            <Dialog open={isReturnModal} onOpenChange={setIsReturnModal}>
                <DialogContent dir="rtl" className="max-w-2xl">
                    <DialogHeader>
                        <DialogTitle className="text-orange-600 flex items-center gap-2"><RotateCcw className="w-5 h-5" /> إرجاع منتجات - فاتورة #{selectedSale?.id}</DialogTitle>
                        <DialogDescription>اختر المنتجات وحدد الكمية المراد إرجاعها</DialogDescription>
                    </DialogHeader>
                    <div className="py-4 space-y-4">
                        <Table>
                            <TableHeader>
                                <TableRow>
                                    <TableHead className="w-12"></TableHead>
                                    <TableHead className="text-right">المنتج</TableHead>
                                    <TableHead className="text-center">الكمية المشتراة</TableHead>
                                    <TableHead className="text-center">السعر</TableHead>
                                    <TableHead className="text-center w-32">كمية الإرجاع</TableHead>
                                    <TableHead className="text-center">المبلغ</TableHead>
                                </TableRow>
                            </TableHeader>
                            <TableBody>
                                {returnItems.map((item) => (
                                    <TableRow key={item.id} className={item.selected ? 'bg-orange-50' : ''}>
                                        <TableCell><Checkbox checked={item.selected} onCheckedChange={() => toggleItemSelect(item.id)} /></TableCell>
                                        <TableCell className="font-medium">{item.name}</TableCell>
                                        <TableCell className="text-center">{item.quantity}</TableCell>
                                        <TableCell className="text-center">{item.price.toFixed(2)} ر.س</TableCell>
                                        <TableCell className="text-center">
                                            <Input
                                                type="number"
                                                value={item.returnQuantity}
                                                onChange={(e) => updateReturnQuantity(item.id, parseInt(e.target.value) || 0)}
                                                disabled={!item.selected}
                                                min={0}
                                                max={item.quantity}
                                                className="w-20 h-8 text-center mx-auto"
                                            />
                                        </TableCell>
                                        <TableCell className="text-center font-semibold text-red-600">
                                            {item.selected ? `-${(item.returnQuantity * item.price).toFixed(2)} ر.س` : '-'}
                                        </TableCell>
                                    </TableRow>
                                ))}
                            </TableBody>
                        </Table>

                        <div className="space-y-2">
                            <Label>سبب الإرجاع *</Label>
                            <Textarea value={returnReason} onChange={(e) => setReturnReason(e.target.value)} placeholder="مثال: المنتج تالف / خطأ في الطلب / غير راضي عن المنتج" rows={2} />
                        </div>

                        <div className="p-4 bg-orange-50 rounded-lg">
                            <div className="flex justify-between items-center">
                                <span className="text-gray-700">إجمالي المبلغ المسترد:</span>
                                <span className="text-2xl font-bold text-red-600">-{calculateReturnTotal().toFixed(2)} ر.س</span>
                            </div>
                        </div>
                    </div>
                    <DialogFooter className="gap-2">
                        <Button variant="outline" onClick={() => setIsReturnModal(false)}>إلغاء</Button>
                        <Button onClick={handleConfirmReturn} className="bg-orange-600 hover:bg-orange-700 text-white">
                            <CheckCircle className="w-4 h-4 ml-2" /> تأكيد الإرجاع
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    );
}
