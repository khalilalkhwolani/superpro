import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Eye, Trash2, ShoppingCart, Clock, CheckCircle, XCircle, FileText, Calendar, Building2 } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';
import AddPurchaseOrderModal from './AddPurchaseOrderModal';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

// API Hooks
import { usePurchaseOrders, useDeletePurchaseOrder } from '../hooks/usePurchaseOrders';
import { type PurchaseOrder } from '../api/purchase-orders.api';

export default function PurchaseOrders() {
    const { setConfig, resetConfig } = useSubHeader();
    const [isAddModalOpen, setIsAddModalOpen] = useState(false);
    const [searchQuery, setSearchQuery] = useState('');
    const [viewingOrder, setViewingOrder] = useState<PurchaseOrder | null>(null);

    // API Hooks
    const { data: ordersData, isLoading } = usePurchaseOrders({ per_page: 50 });
    const deleteOrderMutation = useDeletePurchaseOrder();

    const orders = ordersData?.data || [];

    const filteredOrders = orders.filter(order =>
        (order.reference_number?.toLowerCase() || '').includes(searchQuery.toLowerCase()) ||
        (order.supplier?.name?.toLowerCase() || '').includes(searchQuery.toLowerCase())
    );

    // Stats
    const pendingOrders = orders.filter(o => o.status === 'pending').length;
    const approvedOrders = orders.filter(o => o.status === 'approved').length;

    // ✅ SubHeader Configuration
    useEffect(() => {
        setConfig({
            title: 'أوامر الشراء',
            icon: '🛒',
            description: `إدارة ومتابعة أوامر الشراء - ${orders.length} طلب`,
            visible: true,
            actions: (
                <>
                    <SearchBar
                        value={searchQuery}
                        onChange={setSearchQuery}
                        placeholder="🔍 ابحث برقم الطلب أو المورد..."
                    />
                    <ActionButton
                        label="طلب شراء جديد"
                        onClick={() => setIsAddModalOpen(true)}
                        icon="plus"
                        variant="success"
                    />
                </>
            ),
        });

        return () => resetConfig();
    }, [searchQuery, orders.length, setConfig, resetConfig]);

    const handleDeleteOrder = (id: number) => {
        if (confirm('هل أنت متأكد من حذف هذا الطلب؟')) {
            deleteOrderMutation.mutate(id);
        }
    };

    const getStatusBadge = (status: string) => {
        switch (status) {
            case 'pending': return <Badge variant="secondary" className="bg-yellow-100 text-yellow-700">معلق</Badge>;
            case 'approved': return <Badge variant="default" className="bg-blue-100 text-blue-700">تمت الموافقة</Badge>;
            case 'ordered': return <Badge variant="default" className="bg-indigo-100 text-indigo-700">تم الطلب</Badge>;
            case 'received': return <Badge variant="default" className="bg-emerald-100 text-emerald-700">تم الاستلام</Badge>;
            case 'cancelled': return <Badge variant="destructive" className="bg-red-100 text-red-700">ملغي</Badge>;
            default: return <Badge variant="outline">{status}</Badge>;
        }
    };

    if (isLoading) return <div className="p-8 text-center text-gray-500">جاري تحميل أوامر الشراء...</div>;

    return (
        <div dir="rtl" className="space-y-6">
            {/* ✅ StatsCards */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                <StatsCard
                    title="إجمالي الطلبات"
                    value={orders.length.toString()}
                    icon={ShoppingCart}
                    color="indigo"
                />
                <StatsCard
                    title="طلبات معلقة"
                    value={pendingOrders.toString()}
                    icon={Clock}
                    color="yellow"
                />
                <StatsCard
                    title="طلبات مستلمة"
                    value={orders.filter(o => o.status === 'received').length.toString()}
                    icon={CheckCircle}
                    color="emerald"
                />
            </div>

            {/* ═══════════ Desktop Table ═══════════ */}
            <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50/50 border-b border-gray-200">
                            <TableHead className="text-right font-semibold py-4">رقم الطلب</TableHead>
                            <TableHead className="text-right font-semibold">المورد</TableHead>
                            <TableHead className="text-center font-semibold">تاريخ الطلب</TableHead>
                            <TableHead className="text-center font-semibold">تاريخ التوقع</TableHead>
                            <TableHead className="text-center font-semibold">المبلغ الإجمالي</TableHead>
                            <TableHead className="text-center font-semibold">الحالة</TableHead>
                            <TableHead className="text-center font-semibold w-[120px]">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredOrders.length === 0 ? (
                            <TableRow>
                                <TableCell colSpan={7} className="h-[300px]">
                                    <EmptyState
                                        icon="search"
                                        title="لا توجد طلبات"
                                        message={searchQuery ? "لم يتم العثور على طلبات مطابقة" : "قم بإنشاء طلب شراء جديد للبدء"}
                                    />
                                </TableCell>
                            </TableRow>
                        ) : (
                            filteredOrders.map((order) => (
                                <TableRow key={order.id} className="group hover:bg-gray-50/50 transition-colors">
                                    <TableCell className="py-4 font-medium text-indigo-600">
                                        {order.reference_number}
                                    </TableCell>
                                    <TableCell>
                                        <div className="flex items-center gap-2">
                                            <Building2 className="w-4 h-4 text-gray-400" />
                                            <span className="font-medium text-gray-900">{order.supplier?.name}</span>
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center text-gray-600">
                                        {new Date(order.created_at).toLocaleDateString('ar-SA')}
                                    </TableCell>
                                    <TableCell className="text-center text-gray-600">
                                        {order.expected_date ? new Date(order.expected_date).toLocaleDateString('ar-SA') : '-'}
                                    </TableCell>
                                    <TableCell className="text-center font-bold text-gray-900">
                                        {order.total_amount?.toLocaleString()} ر.س
                                    </TableCell>
                                    <TableCell className="text-center">
                                        {getStatusBadge(order.status)}
                                    </TableCell>
                                    <TableCell>
                                        <div className="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <Button
                                                size="sm"
                                                variant="ghost"
                                                onClick={() => setViewingOrder(order)}
                                                className="h-8 w-8 p-0 text-blue-600 hover:bg-blue-50 hover:text-blue-700"
                                            >
                                                <Eye className="w-4 h-4" />
                                            </Button>
                                            <Button
                                                size="sm"
                                                variant="ghost"
                                                onClick={() => handleDeleteOrder(order.id)}
                                                className="h-8 w-8 p-0 text-gray-400 hover:bg-red-50 hover:text-red-600"
                                            >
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

            {/* ═══════════ Mobile Cards ═══════════ */}
            <div className="md:hidden space-y-4">
                {filteredOrders.length === 0 ? (
                    <EmptyState icon="search" title="لا توجد طلبات" message="جرب تغيير كلمات البحث" />
                ) : (
                    filteredOrders.map((order) => (
                        <Card key={order.id} className="overflow-hidden border-gray-200">
                            <CardContent className="p-4">
                                <div className="flex items-start justify-between mb-4">
                                    <div>
                                        <h3 className="font-bold text-indigo-600">{order.reference_number}</h3>
                                        <p className="text-sm text-gray-500 flex items-center gap-1 mt-1">
                                            <Building2 className="w-3 h-3" /> {order.supplier?.name}
                                        </p>
                                    </div>
                                    {getStatusBadge(order.status)}
                                </div>

                                <div className="grid grid-cols-2 gap-4 mb-4 bg-gray-50 p-3 rounded-lg text-sm">
                                    <div>
                                        <p className="text-gray-500 mb-1">تاريخ الطلب</p>
                                        <p className="font-medium flex items-center gap-1">
                                            <Calendar className="w-3 h-3 text-gray-400" />
                                            {new Date(order.created_at).toLocaleDateString('ar-SA')}
                                        </p>
                                    </div>
                                    <div>
                                        <p className="text-gray-500 mb-1">المبلغ الإجمالي</p>
                                        <p className="font-bold text-gray-900">{order.total_amount?.toLocaleString()} ر.س</p>
                                    </div>
                                </div>

                                <div className="flex gap-2 pt-2 border-t border-gray-100">
                                    <Button
                                        variant="outline"
                                        className="flex-1 border-blue-200 text-blue-700 hover:bg-blue-50"
                                        onClick={() => setViewingOrder(order)}
                                    >
                                        <Eye className="w-4 h-4 ml-2" /> عرض التفاصيل
                                    </Button>
                                    <Button
                                        variant="outline"
                                        className="flex-1 border-red-200 text-red-700 hover:bg-red-50"
                                        onClick={() => handleDeleteOrder(order.id)}
                                    >
                                        <Trash2 className="w-4 h-4 ml-2" /> حذف
                                    </Button>
                                </div>
                            </CardContent>
                        </Card>
                    ))
                )}
            </div>

            <AddPurchaseOrderModal
                isOpen={isAddModalOpen}
                onClose={() => setIsAddModalOpen(false)}
            />
        </div>
    );
}
