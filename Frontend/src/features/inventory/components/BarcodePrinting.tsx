import { useState, useEffect, useRef } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Printer, Package, Check, X, Plus, Minus, QrCode } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Input } from '@/shared/components/ui/input';
import { Checkbox } from '@/shared/components/ui/checkbox';
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

interface Product {
    id: number;
    name: string;
    barcode: string;
    category: string;
    price: number;
    selected: boolean;
    quantity: number;
}

export default function BarcodePrinting() {
    const { setConfig, resetConfig } = useSubHeader();
    const [searchQuery, setSearchQuery] = useState('');
    const [showPreview, setShowPreview] = useState(false);
    const printRef = useRef<HTMLDivElement>(null);

    const [products, setProducts] = useState<Product[]>([
        { id: 1, name: 'حليب المراعي كامل الدسم', barcode: '6281007001234', category: 'الألبان', price: 15.50, selected: false, quantity: 1 },
        { id: 2, name: 'أرز بسمتي أبو كاس 5 كجم', barcode: '6281007002345', category: 'الحبوب', price: 45.00, selected: false, quantity: 1 },
        { id: 3, name: 'زيت عافية 1.5 لتر', barcode: '6281007003456', category: 'الزيوت', price: 28.50, selected: false, quantity: 1 },
        { id: 4, name: 'سكر أبيض 1 كجم', barcode: '6281007004567', category: 'الحبوب', price: 8.00, selected: false, quantity: 1 },
        { id: 5, name: 'ماء معدني نوفا 1.5 لتر', barcode: '6281007005678', category: 'المشروبات', price: 2.00, selected: false, quantity: 1 },
        { id: 6, name: 'صابون لوكس', barcode: '6281007006789', category: 'المنظفات', price: 5.50, selected: false, quantity: 1 },
        { id: 7, name: 'معجون طماطم هاينز 400 جم', barcode: '6281007007890', category: 'المعلبات', price: 12.00, selected: false, quantity: 1 },
        { id: 8, name: 'شاي ليبتون 100 كيس', barcode: '6281007008901', category: 'المشروبات', price: 35.00, selected: false, quantity: 1 },
    ]);

    const filteredProducts = products.filter(p => p.name.includes(searchQuery) || p.barcode.includes(searchQuery));
    const selectedProducts = products.filter(p => p.selected);
    const totalLabels = selectedProducts.reduce((sum, p) => sum + p.quantity, 0);

    const handlePrint = () => {
        if (selectedProducts.length === 0) return;
        setShowPreview(true);
        setTimeout(() => window.print(), 500);
    };

    useEffect(() => {
        setConfig({
            title: 'طباعة الباركود',
            icon: '🏷️',
            description: `${selectedProducts.length} منتج محدد - ${totalLabels} ملصق للطباعة`,
            visible: true,
            actions: (
                <>
                    <SearchBar value={searchQuery} onChange={setSearchQuery} placeholder="🔍 ابحث بالاسم أو الباركود..." />
                    <ActionButton label={`معاينة (${totalLabels})`} onClick={() => setShowPreview(true)} icon="download" variant="primary" />
                    <ActionButton label="طباعة" onClick={handlePrint} icon="print" variant="success" />
                </>
            ),
        });
        return () => resetConfig();
    }, [searchQuery, selectedProducts.length, totalLabels]);

    const toggleSelect = (id: number) => setProducts(products.map(p => p.id === id ? { ...p, selected: !p.selected } : p));
    const selectAll = () => {
        const allSelected = filteredProducts.every(p => p.selected);
        setProducts(products.map(p => filteredProducts.find(fp => fp.id === p.id) ? { ...p, selected: !allSelected } : p));
    };
    const updateQuantity = (id: number, delta: number) => setProducts(products.map(p => p.id === id ? { ...p, quantity: Math.max(1, p.quantity + delta) } : p));

    const generateBarcodeLines = (barcode: string) => barcode.split('').map((char, i) => (
        <div key={i} className="bg-black" style={{ width: parseInt(char) % 2 === 0 ? '2px' : '3px', height: '40px', marginRight: '1px' }} />
    ));

    return (
        <div dir="rtl">
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard title="إجمالي المنتجات" value={products.length.toString()} icon={Package} color="indigo" />
                <StatsCard title="منتجات محددة" value={selectedProducts.length.toString()} icon={Check} color="emerald" />
                <StatsCard title="ملصقات للطباعة" value={totalLabels.toString()} icon={QrCode} color="purple" />
                <StatsCard title="تكلفة الطباعة" value={`${(totalLabels * 0.1).toFixed(2)} ر.س`} icon={Printer} color="blue" />
            </div>

            <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden print:hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50 border-b border-gray-200">
                            <TableHead className="w-12"><Checkbox checked={filteredProducts.length > 0 && filteredProducts.every(p => p.selected)} onCheckedChange={selectAll} /></TableHead>
                            <TableHead className="text-right text-gray-700 font-semibold py-4">المنتج</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الباركود</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الفئة</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">السعر</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold w-32">عدد الملصقات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredProducts.length === 0 ? (
                            <TableRow><TableCell colSpan={6}><EmptyState icon="search" title="لا توجد منتجات" message="جرب البحث بكلمة أخرى" /></TableCell></TableRow>
                        ) : (
                            filteredProducts.map((product) => (
                                <TableRow key={product.id} className={`hover:bg-gray-50 transition-colors cursor-pointer ${product.selected ? 'bg-purple-50' : ''}`} onClick={() => toggleSelect(product.id)}>
                                    <TableCell onClick={(e) => e.stopPropagation()}><Checkbox checked={product.selected} onCheckedChange={() => toggleSelect(product.id)} /></TableCell>
                                    <TableCell className="py-3">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center"><Package className="w-5 h-5 text-gray-600" /></div>
                                            <p className="font-medium text-gray-900">{product.name}</p>
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center font-mono text-gray-700">{product.barcode}</TableCell>
                                    <TableCell className="text-center"><Badge variant="outline">{product.category}</Badge></TableCell>
                                    <TableCell className="text-center font-semibold text-[#5B21B6]">{product.price.toFixed(2)} ر.س</TableCell>
                                    <TableCell className="text-center" onClick={(e) => e.stopPropagation()}>
                                        <div className="flex items-center justify-center gap-2">
                                            <Button size="sm" variant="outline" className="h-8 w-8 p-0" onClick={() => updateQuantity(product.id, -1)} disabled={!product.selected}><Minus className="w-4 h-4" /></Button>
                                            <Input type="number" value={product.quantity} onChange={(e) => setProducts(products.map(p => p.id === product.id ? { ...p, quantity: Math.max(1, parseInt(e.target.value) || 1) } : p))} className="w-14 h-8 text-center" disabled={!product.selected} />
                                            <Button size="sm" variant="outline" className="h-8 w-8 p-0" onClick={() => updateQuantity(product.id, 1)} disabled={!product.selected}><Plus className="w-4 h-4" /></Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            ))
                        )}
                    </TableBody>
                </Table>
            </div>

            {showPreview && (
                <div className="fixed inset-0 bg-black/50 z-50 flex items-center justify-center print:bg-white print:relative">
                    <div className="bg-white rounded-lg max-w-4xl max-h-[90vh] overflow-auto p-6 print:max-w-none print:max-h-none print:overflow-visible print:p-0">
                        <div className="flex items-center justify-between mb-4 print:hidden">
                            <h2 className="text-xl font-bold text-[#5B21B6]">معاينة الطباعة ({totalLabels} ملصق)</h2>
                            <div className="flex gap-2">
                                <Button onClick={handlePrint} className="bg-[#10B981] hover:bg-[#059669] text-white"><Printer className="w-4 h-4 ml-2" /> طباعة</Button>
                                <Button variant="outline" onClick={() => setShowPreview(false)}><X className="w-4 h-4" /></Button>
                            </div>
                        </div>
                        <div ref={printRef} className="grid grid-cols-3 gap-4 print:grid-cols-4 print:gap-2">
                            {selectedProducts.flatMap(product => Array(product.quantity).fill(null).map((_, idx) => (
                                <Card key={`${product.id}-${idx}`} className="border-2 border-dashed border-gray-300 print:border-solid print:border-black">
                                    <CardContent className="p-3 text-center">
                                        <p className="font-bold text-sm mb-1 truncate">{product.name}</p>
                                        <div className="flex justify-center items-end gap-[1px] my-2">{generateBarcodeLines(product.barcode)}</div>
                                        <p className="font-mono text-xs text-gray-600">{product.barcode}</p>
                                        <p className="font-bold text-lg text-[#5B21B6] mt-1">{product.price.toFixed(2)} ر.س</p>
                                    </CardContent>
                                </Card>
                            )))}
                        </div>
                    </div>
                </div>
            )}
        </div>
    );
}
