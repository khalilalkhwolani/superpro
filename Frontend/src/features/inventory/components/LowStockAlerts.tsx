import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { AlertTriangle, Package, TrendingDown, ShoppingCart, ArrowDown, Bell } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';

import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, FilterDropdown, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

interface LowStockProduct {
    id: number;
    name: string;
    barcode: string;
    category: string;
    currentStock: number;
    minStock: number;
    maxStock: number;
    reorderPoint: number;
    unit: string;
    lastRestocked: string;
    averageSales: number;
    daysUntilStockout: number;
}

export default function LowStockAlerts() {
    const { setConfig, resetConfig } = useSubHeader();
    const [searchQuery, setSearchQuery] = useState('');
    const [filterCategory, setFilterCategory] = useState('all');

    // Mock Data
    const [products] = useState<LowStockProduct[]>([
        { id: 1, name: 'حليب المراعي كامل الدسم', barcode: '6281007001234', category: 'الألبان', currentStock: 15, minStock: 50, maxStock: 200, reorderPoint: 50, unit: 'كرتون', lastRestocked: '2026-01-01', averageSales: 8, daysUntilStockout: 2 },
        { id: 2, name: 'أرز بسمتي أبو كاس', barcode: '6281007002345', category: 'الحبوب', currentStock: 8, minStock: 30, maxStock: 100, reorderPoint: 30, unit: 'كيس', lastRestocked: '2025-12-28', averageSales: 3, daysUntilStockout: 3 },
        { id: 3, name: 'زيت عافية 1.5 لتر', barcode: '6281007003456', category: 'الزيوت', currentStock: 12, minStock: 40, maxStock: 150, reorderPoint: 40, unit: 'علبة', lastRestocked: '2025-12-25', averageSales: 5, daysUntilStockout: 2 },
        { id: 4, name: 'سكر أبيض 1 كجم', barcode: '6281007004567', category: 'الحبوب', currentStock: 25, minStock: 60, maxStock: 200, reorderPoint: 60, unit: 'كيس', lastRestocked: '2025-12-30', averageSales: 10, daysUntilStockout: 3 },
        { id: 5, name: 'ماء معدني نوفا', barcode: '6281007005678', category: 'المشروبات', currentStock: 30, minStock: 100, maxStock: 500, reorderPoint: 100, unit: 'عبوة', lastRestocked: '2025-12-29', averageSales: 25, daysUntilStockout: 1 },
        { id: 6, name: 'صابون لوكس', barcode: '6281007006789', category: 'المنظفات', currentStock: 18, minStock: 50, maxStock: 150, reorderPoint: 50, unit: 'قطعة', lastRestocked: '2025-12-27', averageSales: 6, daysUntilStockout: 3 },
        { id: 7, name: 'معجون طماطم هاينز', barcode: '6281007007890', category: 'المعلبات', currentStock: 5, minStock: 25, maxStock: 80, reorderPoint: 25, unit: 'علبة', lastRestocked: '2025-12-20', averageSales: 4, daysUntilStockout: 1 },
        { id: 8, name: 'بيض بلدي (30 حبة)', barcode: '6281007008901', category: 'البيض', currentStock: 10, minStock: 30, maxStock: 100, reorderPoint: 30, unit: 'صينية', lastRestocked: '2025-12-31', averageSales: 5, daysUntilStockout: 2 },
    ]);

    const categories = [...new Set(products.map(p => p.category))];

    // Filter
    const filteredProducts = products
        .filter(p => p.currentStock <= p.reorderPoint)
        .filter(p => filterCategory === 'all' || p.category === filterCategory)
        .filter(p => p.name.includes(searchQuery) || p.barcode.includes(searchQuery))
        .sort((a, b) => a.daysUntilStockout - b.daysUntilStockout);

    // Stats
    const criticalProducts = products.filter(p => p.currentStock <= p.minStock * 0.3).length;
    const lowProducts = products.filter(p => p.currentStock <= p.reorderPoint && p.currentStock > p.minStock * 0.3).length;
    const totalMissing = products.reduce((sum, p) => sum + Math.max(0, p.reorderPoint - p.currentStock), 0);
    const urgentReorder = products.filter(p => p.daysUntilStockout <= 2).length;

    useEffect(() => {
        setConfig({
            title: 'تنبيهات المخزون المنخفض',
            icon: '📉',
            description: `${criticalProducts} حرج - ${lowProducts} منخفض - ${urgentReorder} يحتاج طلب عاجل`,
            visible: true,
            actions: (
                <>
                    <SearchBar value={searchQuery} onChange={setSearchQuery} placeholder="🔍 ابحث بالاسم أو الباركود..." />
                    <FilterDropdown
                        value={filterCategory}
                        onChange={setFilterCategory}
                        options={[{ value: 'all', label: 'كل الفئات' }, ...categories.map(c => ({ value: c, label: c }))]}
                    />
                    <ActionButton label="إنشاء طلب شراء" onClick={() => alert('جاري إنشاء طلب شراء...')} icon="plus" variant="success" />
                </>
            ),
        });
        return () => resetConfig();
    }, [searchQuery, filterCategory, criticalProducts, lowProducts, urgentReorder]);

    const getStockLevel = (current: number, min: number, reorder: number) => {
        const percentage = (current / reorder) * 100;
        if (current <= min * 0.3) return { color: 'bg-red-500', text: 'حرج', badge: 'bg-red-600 text-white' };
        if (current <= min) return { color: 'bg-orange-500', text: 'منخفض جداً', badge: 'bg-orange-500 text-white' };
        if (current <= reorder) return { color: 'bg-yellow-500', text: 'منخفض', badge: 'bg-yellow-500 text-white' };
        return { color: 'bg-green-500', text: 'جيد', badge: 'bg-green-500 text-white' };
    };

    return (
        <div dir="rtl">
            {/* StatsCards */}
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard title="منتجات حرجة" value={criticalProducts.toString()} icon={AlertTriangle} color="red" />
                <StatsCard title="منتجات منخفضة" value={lowProducts.toString()} icon={TrendingDown} color="orange" />
                <StatsCard title="يحتاج طلب عاجل" value={urgentReorder.toString()} icon={Bell} color="red" />
                <StatsCard title="إجمالي النقص" value={totalMissing.toString()} icon={ArrowDown} color="indigo" />
            </div>

            {/* Desktop Table */}
            <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50 border-b border-gray-200">
                            <TableHead className="text-right text-gray-700 font-semibold py-4">المنتج</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الفئة</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">المخزون الحالي</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">حد الطلب</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">النقص</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">أيام للنفاد</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الحالة</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold w-24">إجراء</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredProducts.length === 0 ? (
                            <TableRow><TableCell colSpan={8}><EmptyState icon="package" title="لا توجد تنبيهات" message="جميع المنتجات فوق حد إعادة الطلب" /></TableCell></TableRow>
                        ) : (
                            filteredProducts.map((product) => {
                                const status = getStockLevel(product.currentStock, product.minStock, product.reorderPoint);
                                const shortage = product.reorderPoint - product.currentStock;
                                return (
                                    <TableRow key={product.id} className={`hover:bg-gray-50 transition-colors ${product.daysUntilStockout <= 2 ? 'bg-red-50' : ''}`}>
                                        <TableCell className="py-3">
                                            <div className="flex items-center gap-3">
                                                <div className={`w-10 h-10 rounded-lg flex items-center justify-center ${product.daysUntilStockout <= 2 ? 'bg-red-100' : 'bg-gray-100'}`}>
                                                    <Package className={`w-5 h-5 ${product.daysUntilStockout <= 2 ? 'text-red-600' : 'text-gray-600'}`} />
                                                </div>
                                                <div>
                                                    <p className="font-medium text-gray-900">{product.name}</p>
                                                    <p className="text-sm text-gray-500">{product.barcode}</p>
                                                </div>
                                            </div>
                                        </TableCell>
                                        <TableCell className="text-center"><Badge variant="outline">{product.category}</Badge></TableCell>
                                        <TableCell className="text-center">
                                            <div className="flex flex-col items-center">
                                                <span className={`font-bold ${product.currentStock <= product.minStock * 0.3 ? 'text-red-600' : 'text-gray-700'}`}>
                                                    {product.currentStock} {product.unit}
                                                </span>
                                                <div className="w-16 h-2 bg-gray-200 rounded-full mt-1">
                                                    <div className={`h-full rounded-full ${status.color}`} style={{ width: `${Math.min(100, (product.currentStock / product.reorderPoint) * 100)}%` }} />
                                                </div>
                                            </div>
                                        </TableCell>
                                        <TableCell className="text-center text-gray-600">{product.reorderPoint} {product.unit}</TableCell>
                                        <TableCell className="text-center"><span className="text-red-600 font-bold">-{shortage}</span></TableCell>
                                        <TableCell className="text-center">
                                            <span className={`font-bold ${product.daysUntilStockout <= 2 ? 'text-red-600' : 'text-orange-600'}`}>
                                                {product.daysUntilStockout} يوم
                                            </span>
                                        </TableCell>
                                        <TableCell className="text-center"><Badge className={status.badge}>{status.text}</Badge></TableCell>
                                        <TableCell className="text-center">
                                            <Button size="sm" className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-xs">
                                                <ShoppingCart className="w-3 h-3 ml-1" /> طلب
                                            </Button>
                                        </TableCell>
                                    </TableRow>
                                );
                            })
                        )}
                    </TableBody>
                </Table>
            </div>

            {/* Mobile Cards */}
            <div className="md:hidden space-y-4">
                {filteredProducts.map((product) => {
                    const status = getStockLevel(product.currentStock, product.minStock, product.reorderPoint);
                    return (
                        <Card key={product.id} className={product.daysUntilStockout <= 2 ? 'border-red-300 bg-red-50' : ''}>
                            <CardContent className="p-4">
                                <div className="flex items-center justify-between mb-3">
                                    <div className="flex items-center gap-3">
                                        <Package className={`w-8 h-8 ${product.daysUntilStockout <= 2 ? 'text-red-600' : 'text-gray-600'}`} />
                                        <div>
                                            <p className="font-semibold text-gray-900">{product.name}</p>
                                            <p className="text-sm text-gray-500">{product.category}</p>
                                        </div>
                                    </div>
                                    <Badge className={status.badge}>{status.text}</Badge>
                                </div>
                                <div className="grid grid-cols-3 gap-2 text-sm mb-3">
                                    <div className="text-center p-2 bg-white rounded"><p className="text-gray-500">الحالي</p><p className="font-bold text-red-600">{product.currentStock}</p></div>
                                    <div className="text-center p-2 bg-white rounded"><p className="text-gray-500">المطلوب</p><p className="font-semibold">{product.reorderPoint}</p></div>
                                    <div className="text-center p-2 bg-white rounded"><p className="text-gray-500">للنفاد</p><p className="font-bold text-orange-600">{product.daysUntilStockout} يوم</p></div>
                                </div>
                                <Button size="sm" className="w-full bg-[#5B21B6] hover:bg-[#4C1D95] text-white">
                                    <ShoppingCart className="w-4 h-4 ml-2" /> إنشاء طلب شراء
                                </Button>
                            </CardContent>
                        </Card>
                    );
                })}
            </div>
        </div>
    );
}
