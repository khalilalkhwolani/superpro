import { useState, useEffect } from 'react';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { AlertTriangle, Calendar, Package, Clock, Bell, Archive } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';

import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, FilterDropdown, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

interface ExpiringProduct {
    id: number;
    name: string;
    barcode: string;
    category: string;
    quantity: number;
    expiryDate: string;
    daysLeft: number;
    batchNumber: string;
    location: string;
}

export default function ExpiryAlerts() {
    const { setConfig, resetConfig } = useSubHeader();
    const [searchQuery, setSearchQuery] = useState('');
    const [filterDays, setFilterDays] = useState('30');

    const [products] = useState<ExpiringProduct[]>([
        { id: 1, name: 'حليب المراعي كامل الدسم', barcode: '6281007001234', category: 'الألبان', quantity: 120, expiryDate: '2026-01-10', daysLeft: 8, batchNumber: 'B2024-001', location: 'الثلاجة A1' },
        { id: 2, name: 'لبن رايب نادك', barcode: '6281007002345', category: 'الألبان', quantity: 45, expiryDate: '2026-01-05', daysLeft: 3, batchNumber: 'B2024-002', location: 'الثلاجة A2' },
        { id: 3, name: 'زبادي السعودية', barcode: '6281007003456', category: 'الألبان', quantity: 80, expiryDate: '2026-01-15', daysLeft: 13, batchNumber: 'B2024-003', location: 'الثلاجة A1' },
        { id: 4, name: 'جبنة كرافت شرائح', barcode: '6281007004567', category: 'الألبان', quantity: 25, expiryDate: '2026-01-25', daysLeft: 23, batchNumber: 'B2024-004', location: 'الثلاجة B1' },
        { id: 5, name: 'خبز توست لوزين', barcode: '6281007005678', category: 'المخبوزات', quantity: 60, expiryDate: '2026-01-04', daysLeft: 2, batchNumber: 'B2024-005', location: 'الرف C3' },
        { id: 6, name: 'عصير المراعي برتقال', barcode: '6281007006789', category: 'المشروبات', quantity: 90, expiryDate: '2026-01-20', daysLeft: 18, batchNumber: 'B2024-006', location: 'الثلاجة D1' },
        { id: 7, name: 'بيض بلدي (30 حبة)', barcode: '6281007007890', category: 'البيض', quantity: 15, expiryDate: '2026-01-08', daysLeft: 6, batchNumber: 'B2024-007', location: 'الثلاجة A3' },
    ]);

    const filteredProducts = products
        .filter(p => p.daysLeft <= parseInt(filterDays))
        .filter(p => p.name.includes(searchQuery) || p.barcode.includes(searchQuery))
        .sort((a, b) => a.daysLeft - b.daysLeft);

    const criticalProducts = products.filter(p => p.daysLeft <= 7).length;
    const warningProducts = products.filter(p => p.daysLeft > 7 && p.daysLeft <= 14).length;
    const upcomingProducts = products.filter(p => p.daysLeft > 14 && p.daysLeft <= 30).length;
    const totalValue = filteredProducts.reduce((sum, p) => sum + (p.quantity * 15), 0);

    useEffect(() => {
        setConfig({
            title: 'تنبيهات انتهاء الصلاحية',
            icon: '⏰',
            description: `${criticalProducts} منتج حرج - ${filteredProducts.length} منتج قريب من الانتهاء`,
            visible: true,
            actions: (
                <>
                    <SearchBar value={searchQuery} onChange={setSearchQuery} placeholder="🔍 ابحث بالاسم أو الباركود..." />
                    <FilterDropdown value={filterDays} onChange={setFilterDays} options={[
                        { value: '7', label: 'خلال 7 أيام' },
                        { value: '14', label: 'خلال 14 يوم' },
                        { value: '30', label: 'خلال 30 يوم' },
                        { value: '60', label: 'خلال 60 يوم' },
                    ]} />
                    <ActionButton label="تصدير التقرير" onClick={() => alert('جاري التصدير...')} icon="download" variant="primary" />
                </>
            ),
        });
        return () => resetConfig();
    }, [searchQuery, filterDays, criticalProducts, filteredProducts.length]);

    const getStatusBadge = (days: number) => {
        if (days <= 3) return <Badge className="bg-red-600 text-white animate-pulse">⚠️ حرج جداً</Badge>;
        if (days <= 7) return <Badge className="bg-red-500 text-white">🔴 حرج</Badge>;
        if (days <= 14) return <Badge className="bg-orange-500 text-white">🟠 تحذير</Badge>;
        if (days <= 30) return <Badge className="bg-yellow-500 text-white">🟡 قريب</Badge>;
        return <Badge className="bg-green-500 text-white">🟢 آمن</Badge>;
    };

    return (
        <div dir="rtl">
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard title="منتجات حرجة (≤7 أيام)" value={criticalProducts.toString()} icon={AlertTriangle} color="red" />
                <StatsCard title="تحذير (8-14 يوم)" value={warningProducts.toString()} icon={Bell} color="orange" />
                <StatsCard title="قريب (15-30 يوم)" value={upcomingProducts.toString()} icon={Clock} color="yellow" />
                <StatsCard title="القيمة المقدرة" value={`${totalValue.toLocaleString()} ر.س`} icon={Archive} color="indigo" />
            </div>

            <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50 border-b border-gray-200">
                            <TableHead className="text-right text-gray-700 font-semibold py-4">المنتج</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الفئة</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الكمية</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">تاريخ الانتهاء</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الأيام المتبقية</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الحالة</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الموقع</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredProducts.length === 0 ? (
                            <TableRow><TableCell colSpan={7}><EmptyState icon="package" title="لا توجد منتجات" message="لا توجد منتجات قريبة من انتهاء الصلاحية" /></TableCell></TableRow>
                        ) : (
                            filteredProducts.map((product) => (
                                <TableRow key={product.id} className={`hover:bg-gray-50 transition-colors ${product.daysLeft <= 7 ? 'bg-red-50' : ''}`}>
                                    <TableCell className="py-3">
                                        <div className="flex items-center gap-3">
                                            <div className={`w-10 h-10 rounded-lg flex items-center justify-center ${product.daysLeft <= 7 ? 'bg-red-100' : 'bg-gray-100'}`}>
                                                <Package className={`w-5 h-5 ${product.daysLeft <= 7 ? 'text-red-600' : 'text-gray-600'}`} />
                                            </div>
                                            <div>
                                                <p className="font-medium text-gray-900">{product.name}</p>
                                                <p className="text-sm text-gray-500">{product.barcode}</p>
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center"><Badge variant="outline">{product.category}</Badge></TableCell>
                                    <TableCell className="text-center font-semibold">{product.quantity}</TableCell>
                                    <TableCell className="text-center">
                                        <div className="flex items-center justify-center gap-1">
                                            <Calendar className="w-4 h-4 text-gray-500" />
                                            {new Date(product.expiryDate).toLocaleDateString('ar-SA')}
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center">
                                        <span className={`font-bold ${product.daysLeft <= 7 ? 'text-red-600' : product.daysLeft <= 14 ? 'text-orange-600' : 'text-gray-700'}`}>
                                            {product.daysLeft} يوم
                                        </span>
                                    </TableCell>
                                    <TableCell className="text-center">{getStatusBadge(product.daysLeft)}</TableCell>
                                    <TableCell className="text-center text-gray-600">{product.location}</TableCell>
                                </TableRow>
                            ))
                        )}
                    </TableBody>
                </Table>
            </div>

            <div className="md:hidden space-y-4">
                {filteredProducts.map((product) => (
                    <Card key={product.id} className={product.daysLeft <= 7 ? 'border-red-300 bg-red-50' : ''}>
                        <CardContent className="p-4">
                            <div className="flex items-center justify-between mb-3">
                                <div className="flex items-center gap-3">
                                    <Package className={`w-8 h-8 ${product.daysLeft <= 7 ? 'text-red-600' : 'text-gray-600'}`} />
                                    <div>
                                        <p className="font-semibold text-gray-900">{product.name}</p>
                                        <p className="text-sm text-gray-500">{product.category}</p>
                                    </div>
                                </div>
                                {getStatusBadge(product.daysLeft)}
                            </div>
                            <div className="grid grid-cols-3 gap-2 text-sm">
                                <div className="text-center p-2 bg-white rounded"><p className="text-gray-500">الكمية</p><p className="font-semibold">{product.quantity}</p></div>
                                <div className="text-center p-2 bg-white rounded"><p className="text-gray-500">الانتهاء</p><p className="font-semibold">{new Date(product.expiryDate).toLocaleDateString('ar-SA')}</p></div>
                                <div className="text-center p-2 bg-white rounded"><p className="text-gray-500">المتبقي</p><p className={`font-bold ${product.daysLeft <= 7 ? 'text-red-600' : 'text-gray-700'}`}>{product.daysLeft} يوم</p></div>
                            </div>
                        </CardContent>
                    </Card>
                ))}
            </div>
        </div>
    );
}
