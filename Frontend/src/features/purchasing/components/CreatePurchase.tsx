import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Textarea } from '@/shared/components/ui/textarea';
import { Plus, Trash2, ShoppingCart, FileText, ArrowRight, Save, Calculator } from 'lucide-react';
import { RadioGroup, RadioGroupItem } from '@/shared/components/ui/radio-group';
import { Badge } from '@/shared/components/ui/badge';

// Hooks
import { useSuppliers } from '../hooks/useSuppliers';
import { useProducts } from '@/features/products/hooks/useProducts';
import { useCreatePurchaseOrder } from '../hooks/usePurchaseOrders';
import { useCreatePurchaseInvoice } from '../hooks/usePurchaseInvoices';

interface OrderItem {
    product_id: string;
    quantity: number;
    unit_price: number;
    product_name?: string;
    sku?: string;
}

export default function CreatePurchase() {
    const navigate = useNavigate();

    // Form Type: 'order' (PO) or 'invoice' (PI)
    const [formType, setFormType] = useState<'order' | 'invoice'>('order');

    // Form State
    const [supplierId, setSupplierId] = useState('');
    const [referenceNumber, setReferenceNumber] = useState(''); // For Invoice Number or PO Number (Auto)
    const [date, setDate] = useState(new Date().toISOString().split('T')[0]);
    const [expectedDate, setExpectedDate] = useState('');
    const [notes, setNotes] = useState('');
    const [items, setItems] = useState<OrderItem[]>([]);

    // Item Entry State
    const [selectedProduct, setSelectedProduct] = useState('');
    const [quantity, setQuantity] = useState(1);
    const [unitPrice, setUnitPrice] = useState(0);

    // Data Hooks
    const { data: suppliersData } = useSuppliers({ per_page: 100 });
    const { data: productsData } = useProducts({ per_page: 100 });
    const createOrderMutation = useCreatePurchaseOrder();
    const createInvoiceMutation = useCreatePurchaseInvoice();

    const suppliers = suppliersData?.data || [];
    const products = productsData?.data || [];

    // Reset form when type changes
    useEffect(() => {
        setItems([]);
        setSupplierId('');
        setReferenceNumber('');
        setNotes('');
    }, [formType]);

    const handleAddItem = () => {
        if (!selectedProduct || quantity <= 0 || unitPrice < 0) return;

        const product = products.find(p => p.id.toString() === selectedProduct);
        if (!product) return;

        // Check if item already exists
        const existingItemIndex = items.findIndex(item => item.product_id === selectedProduct);
        if (existingItemIndex >= 0) {
            const newItems = [...items];
            newItems[existingItemIndex].quantity += quantity;
            newItems[existingItemIndex].unit_price = unitPrice; // Update price to latest
            setItems(newItems);
        } else {
            setItems([...items, {
                product_id: selectedProduct,
                quantity,
                unit_price: unitPrice,
                product_name: product.name,
                sku: product.sku
            }]);
        }

        // Reset item fields
        setSelectedProduct('');
        setQuantity(1);
        setUnitPrice(0);
    };

    const handleRemoveItem = (index: number) => {
        setItems(items.filter((_, i) => i !== index));
    };

    const calculateTotals = () => {
        const subtotal = items.reduce((sum, item) => sum + (item.quantity * item.unit_price), 0);
        const tax = subtotal * 0.15; // 15% VAT
        const total = subtotal + tax;
        return { subtotal, tax, total };
    };

    const { subtotal, tax, total } = calculateTotals();

    const handleSubmit = () => {
        if (!supplierId || items.length === 0) {
            alert('الرجاء اختيار المورد وإضافة منتجات');
            return;
        }

        const commonData = {
            supplier_id: parseInt(supplierId),
            items: items.map(item => ({
                product_id: parseInt(item.product_id),
                quantity: item.quantity,
                unit_price: item.unit_price // Ensure backend handles this field name mapping if needed
            })),
            notes,
        };

        if (formType === 'order') {
            createOrderMutation.mutate({
                ...commonData,
                expected_date: expectedDate,
            }, {
                onSuccess: () => navigate('/purchasing?tab=orders')
            });
        } else {
            createInvoiceMutation.mutate({
                ...commonData,
                invoice_number: referenceNumber, // Required for invoices
                invoice_date: date,
                products: commonData.items.map(item => ({ // Map to expected format for invoice
                    product_id: item.product_id,
                    quantity: item.quantity,
                    purchase_price: item.unit_price
                }))
            }, {
                onSuccess: () => navigate('/purchasing?tab=invoices')
            });
        }
    };

    const isPending = createOrderMutation.isPending || createInvoiceMutation.isPending;

    return (
        <div className="min-h-screen bg-gray-50/50 p-6" dir="rtl">
            {/* Header */}
            <div className="flex items-center justify-between mb-8">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="icon" onClick={() => navigate(-1)} className="rounded-full hover:bg-white">
                        <ArrowRight className="w-5 h-5 text-gray-600" />
                    </Button>
                    <div>
                        <h1 className="text-2xl font-bold text-gray-900">إنشاء عملية شراء جديدة</h1>
                        <p className="text-gray-500 mt-1">قم بإنشاء طلب شراء أو تسجيل فاتورة مشتريات</p>
                    </div>
                </div>
                <div className="flex gap-3">
                    <Button variant="outline" onClick={() => navigate(-1)}>إلغاء</Button>
                    <Button
                        onClick={handleSubmit}
                        disabled={isPending}
                        className="bg-indigo-600 hover:bg-indigo-700 text-white min-w-[120px]"
                    >
                        {isPending ? 'جاري الحفظ...' : (
                            <>
                                <Save className="w-4 h-4 ml-2" />
                                {formType === 'order' ? 'حفظ الطلب' : 'حفظ الفاتورة'}
                            </>
                        )}
                    </Button>
                </div>
            </div>

            <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {/* Left Column: Form Details */}
                <div className="lg:col-span-2 space-y-6">

                    {/* Type Selection */}
                    <Card className="border-none shadow-sm">
                        <CardContent className="p-6">
                            <RadioGroup
                                defaultValue="order"
                                value={formType}
                                onValueChange={(v) => setFormType(v as 'order' | 'invoice')}
                                className="grid grid-cols-2 gap-4"
                            >
                                <div>
                                    <RadioGroupItem value="order" id="order" className="peer sr-only" />
                                    <Label
                                        htmlFor="order"
                                        className="flex flex-col items-center justify-between rounded-xl border-2 border-muted bg-popover p-4 hover:bg-accent hover:text-accent-foreground peer-data-[state=checked]:border-indigo-600 [&:has([data-state=checked])]:border-indigo-600 cursor-pointer transition-all"
                                    >
                                        <ShoppingCart className="mb-3 h-6 w-6 text-gray-500 peer-data-[state=checked]:text-indigo-600" />
                                        <span className="font-semibold">طلب شراء (PO)</span>
                                        <span className="text-xs text-gray-500 mt-1 text-center">إرسال طلب للمورد، لا يؤثر على المخزون فوراً</span>
                                    </Label>
                                </div>
                                <div>
                                    <RadioGroupItem value="invoice" id="invoice" className="peer sr-only" />
                                    <Label
                                        htmlFor="invoice"
                                        className="flex flex-col items-center justify-between rounded-xl border-2 border-muted bg-popover p-4 hover:bg-accent hover:text-accent-foreground peer-data-[state=checked]:border-indigo-600 [&:has([data-state=checked])]:border-indigo-600 cursor-pointer transition-all"
                                    >
                                        <FileText className="mb-3 h-6 w-6 text-gray-500 peer-data-[state=checked]:text-indigo-600" />
                                        <span className="font-semibold">فاتورة شراء (Invoice)</span>
                                        <span className="text-xs text-gray-500 mt-1 text-center">استلام بضاعة وتسجيل فاتورة، يزيد المخزون</span>
                                    </Label>
                                </div>
                            </RadioGroup>
                        </CardContent>
                    </Card>

                    {/* Main Info */}
                    <Card className="border-none shadow-sm">
                        <CardHeader>
                            <CardTitle className="text-lg text-indigo-900">بيانات {formType === 'order' ? 'الطلب' : 'الفاتورة'}</CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label>المورد <span className="text-red-500">*</span></Label>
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
                                    <Label>تاريخ {formType === 'order' ? 'الطلب' : 'الفاتورة'}</Label>
                                    <Input
                                        type="date"
                                        value={date}
                                        onChange={(e) => setDate(e.target.value)}
                                        className="bg-gray-50 border-gray-200"
                                    />
                                </div>
                            </div>

                            {formType === 'invoice' && (
                                <div className="space-y-2">
                                    <Label>رقم فاتورة المورد <span className="text-red-500">*</span></Label>
                                    <Input
                                        value={referenceNumber}
                                        onChange={(e) => setReferenceNumber(e.target.value)}
                                        placeholder="INV-XXXXX"
                                        className="bg-gray-50 border-gray-200"
                                    />
                                </div>
                            )}

                            {formType === 'order' && (
                                <div className="space-y-2">
                                    <Label>تاريخ التوقع (اختياري)</Label>
                                    <Input
                                        type="date"
                                        value={expectedDate}
                                        onChange={(e) => setExpectedDate(e.target.value)}
                                        className="bg-gray-50 border-gray-200"
                                    />
                                </div>
                            )}

                            <div className="space-y-2">
                                <Label>ملاحظات</Label>
                                <Textarea
                                    value={notes}
                                    onChange={(e) => setNotes(e.target.value)}
                                    placeholder="أي ملاحظات إضافية..."
                                    className="bg-gray-50 border-gray-200 resize-none"
                                />
                            </div>
                        </CardContent>
                    </Card>

                    {/* Items Section */}
                    <Card className="border-none shadow-sm">
                        <CardHeader className="flex flex-row items-center justify-between">
                            <CardTitle className="text-lg text-indigo-900">المنتجات</CardTitle>
                            <Badge variant="secondary" className="bg-indigo-50 text-indigo-700">{items.length} منتجات</Badge>
                        </CardHeader>
                        <CardContent className="space-y-6">
                            {/* Add Item Form */}
                            <div className="grid grid-cols-12 gap-3 items-end bg-gray-50 p-4 rounded-xl border border-gray-100">
                                <div className="col-span-12 md:col-span-5 space-y-1">
                                    <Label className="text-xs text-gray-500">المنتج</Label>
                                    <Select value={selectedProduct} onValueChange={setSelectedProduct}>
                                        <SelectTrigger className="bg-white border-gray-200 h-10">
                                            <SelectValue placeholder="اختر المنتج" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {products.map(p => (
                                                <SelectItem key={p.id} value={p.id.toString()}>{p.name}</SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                </div>
                                <div className="col-span-6 md:col-span-2 space-y-1">
                                    <Label className="text-xs text-gray-500">الكمية</Label>
                                    <Input
                                        type="number"
                                        min="1"
                                        value={quantity}
                                        onChange={(e) => setQuantity(parseInt(e.target.value) || 0)}
                                        className="bg-white border-gray-200 h-10"
                                    />
                                </div>
                                <div className="col-span-6 md:col-span-3 space-y-1">
                                    <Label className="text-xs text-gray-500">سعر الوحدة</Label>
                                    <Input
                                        type="number"
                                        min="0"
                                        step="0.01"
                                        value={unitPrice}
                                        onChange={(e) => setUnitPrice(parseFloat(e.target.value) || 0)}
                                        className="bg-white border-gray-200 h-10"
                                    />
                                </div>
                                <div className="col-span-12 md:col-span-2">
                                    <Button
                                        onClick={handleAddItem}
                                        className="w-full h-10 bg-indigo-600 hover:bg-indigo-700 text-white"
                                    >
                                        <Plus className="w-4 h-4" /> إضافة
                                    </Button>
                                </div>
                            </div>

                            {/* Items Table */}
                            <div className="border rounded-xl overflow-hidden">
                                <Table>
                                    <TableHeader>
                                        <TableRow className="bg-gray-50/50">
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
                                                    <TableCell>
                                                        <div className="font-medium text-gray-900">{item.product_name}</div>
                                                        {item.sku && <div className="text-xs text-gray-500">{item.sku}</div>}
                                                    </TableCell>
                                                    <TableCell className="text-center">{item.quantity}</TableCell>
                                                    <TableCell className="text-center">{item.unit_price.toLocaleString()} ر.س</TableCell>
                                                    <TableCell className="text-center font-bold">{(item.quantity * item.unit_price).toLocaleString()} ر.س</TableCell>
                                                    <TableCell>
                                                        <Button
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
                        </CardContent>
                    </Card>
                </div>

                {/* Right Column: Summary */}
                <div className="lg:col-span-1">
                    <Card className="border-none shadow-sm sticky top-6">
                        <CardHeader>
                            <CardTitle className="text-lg text-indigo-900 flex items-center gap-2">
                                <Calculator className="w-5 h-5" /> ملخص العملية
                            </CardTitle>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="flex justify-between text-sm">
                                <span className="text-gray-600">المجموع الفرعي</span>
                                <span className="font-medium">{subtotal.toLocaleString()} ر.س</span>
                            </div>
                            <div className="flex justify-between text-sm">
                                <span className="text-gray-600">الضريبة (15%)</span>
                                <span className="font-medium">{tax.toLocaleString()} ر.س</span>
                            </div>
                            <div className="h-px bg-gray-100 my-2"></div>
                            <div className="flex justify-between text-lg font-bold">
                                <span className="text-gray-900">الإجمالي الكلي</span>
                                <span className="text-indigo-600">{total.toLocaleString()} ر.س</span>
                            </div>

                            <div className="pt-4">
                                <Button
                                    onClick={handleSubmit}
                                    disabled={isPending || items.length === 0}
                                    className="w-full bg-indigo-600 hover:bg-indigo-700 text-white h-12 text-lg shadow-lg shadow-indigo-200"
                                >
                                    {isPending ? 'جاري المعالجة...' : 'تأكيد وحفظ'}
                                </Button>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </div>
    );
}
