import { useState } from 'react';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { X, ShoppingCart, Plus, Trash2, Calendar } from 'lucide-react';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';

import { useCreatePurchaseOrder } from '../hooks/usePurchaseOrders';
import { useSuppliers } from '../hooks/useSuppliers';
import { useProducts } from '@/features/products/hooks/useProducts';

interface AddPurchaseOrderModalProps {
    isOpen: boolean;
    onClose: () => void;
}

interface OrderItem {
    product_id: string;
    quantity: number;
    unit_price: number;
    product_name?: string;
}

export default function AddPurchaseOrderModal({ isOpen, onClose }: AddPurchaseOrderModalProps) {
    const [supplierId, setSupplierId] = useState('');
    const [expectedDate, setExpectedDate] = useState('');
    const [notes, setNotes] = useState('');
    const [items, setItems] = useState<OrderItem[]>([]);

    // New Item State
    const [selectedProduct, setSelectedProduct] = useState('');
    const [quantity, setQuantity] = useState(1);
    const [unitPrice, setUnitPrice] = useState(0);

    const createOrderMutation = useCreatePurchaseOrder();
    const { data: suppliersData } = useSuppliers({ per_page: 100 });
    const { data: productsData } = useProducts({ per_page: 100 });

    const suppliers = suppliersData?.data || [];
    const products = productsData?.data || [];

    const handleAddItem = () => {
        if (!selectedProduct || quantity <= 0 || unitPrice < 0) return;

        const product = products.find(p => p.id.toString() === selectedProduct);
        if (!product) return;

        setItems([...items, {
            product_id: selectedProduct,
            quantity,
            unit_price: unitPrice,
            product_name: product.name
        }]);

        // Reset item fields
        setSelectedProduct('');
        setQuantity(1);
        setUnitPrice(0);
    };

    const handleRemoveItem = (index: number) => {
        setItems(items.filter((_, i) => i !== index));
    };

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();
        if (!supplierId || items.length === 0) return;

        createOrderMutation.mutate({
            supplier_id: parseInt(supplierId),
            expected_date: expectedDate,
            notes,
            items: items.map(item => ({
                product_id: parseInt(item.product_id),
                quantity: item.quantity,
                unit_price: item.unit_price
            }))
        }, {
            onSuccess: () => {
                onClose();
                // Reset form
                setSupplierId('');
                setExpectedDate('');
                setNotes('');
                setItems([]);
            }
        });
    };

    const totalAmount = items.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);

    return (
        <Dialog open={isOpen} onOpenChange={onClose}>
            <DialogContent className="sm:max-w-[800px] max-h-[90vh] overflow-y-auto p-0 gap-0 bg-gray-50/50" dir="rtl" aria-describedby={undefined}>
                <DialogHeader className="flex flex-row items-center justify-between p-6 bg-white border-b border-gray-100 sticky top-0 z-10">
                    <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center">
                            <ShoppingCart className="w-5 h-5 text-indigo-600" />
                        </div>
                        <div>
                            <DialogTitle className="text-xl font-bold text-gray-900">
                                إنشاء طلب شراء جديد
                            </DialogTitle>
                            <p className="text-sm text-gray-500 mt-1">أدخل تفاصيل الطلب والمنتجات المطلوبة</p>
                        </div>
                    </div>
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        onClick={onClose}
                        className="h-8 w-8 p-0 rounded-full hover:bg-gray-100"
                    >
                        <X className="w-5 h-5 text-gray-500" />
                    </Button>
                </DialogHeader>

                <form onSubmit={handleSubmit} className="p-6 space-y-6">
                    {/* Order Details */}
                    <div className="bg-white p-5 rounded-xl border border-gray-100 shadow-sm space-y-4">
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div className="space-y-2">
                                <Label className="text-gray-700">المورد <span className="text-red-500">*</span></Label>
                                <Select value={supplierId} onValueChange={setSupplierId}>
                                    <SelectTrigger className="bg-gray-50 border-gray-200">
                                        <SelectValue placeholder="اختر المورد" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {suppliers.map(s => (
                                            <SelectItem key={s.id} value={s.id.toString()}>{s.name}</SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            </div>
                            <div className="space-y-2">
                                <Label className="text-gray-700">تاريخ التوقع</Label>
                                <div className="relative">
                                    <Input
                                        type="date"
                                        value={expectedDate}
                                        onChange={(e) => setExpectedDate(e.target.value)}
                                        className="bg-gray-50 border-gray-200 pl-10"
                                    />
                                    <Calendar className="w-4 h-4 text-gray-400 absolute left-3 top-3" />
                                </div>
                            </div>
                        </div>
                        <div className="space-y-2">
                            <Label className="text-gray-700">ملاحظات</Label>
                            <Textarea
                                value={notes}
                                onChange={(e) => setNotes(e.target.value)}
                                placeholder="ملاحظات إضافية..."
                                className="bg-gray-50 border-gray-200 resize-none"
                            />
                        </div>
                    </div>

                    {/* Items Section */}
                    <div className="bg-white p-5 rounded-xl border border-gray-100 shadow-sm space-y-4">
                        <h3 className="font-semibold text-gray-900 flex items-center gap-2">
                            <ShoppingCart className="w-4 h-4 text-indigo-600" /> المنتجات
                        </h3>

                        {/* Add Item Form */}
                        <div className="grid grid-cols-12 gap-3 items-end bg-gray-50 p-3 rounded-lg border border-gray-200">
                            <div className="col-span-5 space-y-1">
                                <Label className="text-xs text-gray-500">المنتج</Label>
                                <Select value={selectedProduct} onValueChange={setSelectedProduct}>
                                    <SelectTrigger className="bg-white border-gray-200 h-9">
                                        <SelectValue placeholder="اختر المنتج" />
                                    </SelectTrigger>
                                    <SelectContent>
                                        {products.map(p => (
                                            <SelectItem key={p.id} value={p.id.toString()}>{p.name}</SelectItem>
                                        ))}
                                    </SelectContent>
                                </Select>
                            </div>
                            <div className="col-span-2 space-y-1">
                                <Label className="text-xs text-gray-500">الكمية</Label>
                                <Input
                                    type="number"
                                    min="1"
                                    value={quantity}
                                    onChange={(e) => setQuantity(parseInt(e.target.value) || 0)}
                                    className="bg-white border-gray-200 h-9"
                                />
                            </div>
                            <div className="col-span-3 space-y-1">
                                <Label className="text-xs text-gray-500">سعر الوحدة</Label>
                                <Input
                                    type="number"
                                    min="0"
                                    step="0.01"
                                    value={unitPrice}
                                    onChange={(e) => setUnitPrice(parseFloat(e.target.value) || 0)}
                                    className="bg-white border-gray-200 h-9"
                                />
                            </div>
                            <div className="col-span-2">
                                <Button
                                    type="button"
                                    onClick={handleAddItem}
                                    className="w-full h-9 bg-indigo-600 hover:bg-indigo-700 text-white"
                                >
                                    <Plus className="w-4 h-4" /> إضافة
                                </Button>
                            </div>
                        </div>

                        {/* Items Table */}
                        <div className="border rounded-lg overflow-hidden">
                            <Table>
                                <TableHeader>
                                    <TableRow className="bg-gray-50">
                                        <TableHead className="text-right">المنتج</TableHead>
                                        <TableHead className="text-center">الكمية</TableHead>
                                        <TableHead className="text-center">سعر الوحدة</TableHead>
                                        <TableHead className="text-center">الإجمالي</TableHead>
                                        <TableHead className="w-[50px]"></TableHead>
                                    </TableRow>
                                </TableHeader>
                                <TableBody>
                                    {items.length === 0 ? (
                                        <TableRow>
                                            <TableCell colSpan={5} className="text-center py-8 text-gray-500">
                                                لم يتم إضافة منتجات بعد
                                            </TableCell>
                                        </TableRow>
                                    ) : (
                                        items.map((item, index) => (
                                            <TableRow key={index}>
                                                <TableCell className="font-medium">{item.product_name}</TableCell>
                                                <TableCell className="text-center">{item.quantity}</TableCell>
                                                <TableCell className="text-center">{item.unit_price.toLocaleString()} ر.س</TableCell>
                                                <TableCell className="text-center font-bold">{(item.quantity * item.unit_price).toLocaleString()} ر.س</TableCell>
                                                <TableCell>
                                                    <Button
                                                        type="button"
                                                        variant="ghost"
                                                        size="sm"
                                                        onClick={() => handleRemoveItem(index)}
                                                        className="text-red-500 hover:bg-red-50 h-8 w-8 p-0"
                                                    >
                                                        <Trash2 className="w-4 h-4" />
                                                    </Button>
                                                </TableCell>
                                            </TableRow>
                                        ))
                                    )}
                                </TableBody>
                            </Table>
                        </div>

                        <div className="flex justify-end items-center gap-2 text-lg font-bold text-gray-900 pt-2">
                            <span>الإجمالي الكلي:</span>
                            <span className="text-indigo-600">{totalAmount.toLocaleString()} ر.س</span>
                        </div>
                    </div>

                    <DialogFooter className="gap-3 pt-4 border-t border-gray-100 bg-gray-50/50 -mx-6 -mb-6 p-6 sticky bottom-0 z-10">
                        <Button
                            type="button"
                            variant="outline"
                            onClick={onClose}
                            className="flex-1 border-gray-300 text-gray-700 hover:bg-white hover:text-gray-900"
                        >
                            إلغاء
                        </Button>
                        <Button
                            type="submit"
                            disabled={createOrderMutation.isPending || items.length === 0 || !supplierId}
                            className="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg shadow-indigo-200"
                        >
                            {createOrderMutation.isPending ? 'جاري الإنشاء...' : 'إنشاء الطلب'}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}
