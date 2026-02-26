import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Plus, Trash2, Search, CreditCard, Wallet, Pause, X } from 'lucide-react';
import { Separator } from '@/shared/components/ui/separator';

interface InvoiceItem {
  id: number;
  name: string;
  quantity: number;
  price: number;
  total: number;
}

export default function NewSale() {
  const [items, setItems] = useState<InvoiceItem[]>([
    { id: 1, name: 'حليب المراعي كامل الدسم', quantity: 2, price: 15.50, total: 31.00 },
    { id: 2, name: 'أرز بسمتي - 5 كجم', quantity: 1, price: 45.00, total: 45.00 },
    { id: 3, name: 'زيت دوار الشمس - 1.8 لتر', quantity: 3, price: 22.00, total: 66.00 },
  ]);

  const [searchQuery, setSearchQuery] = useState('');
  const [quantity, setQuantity] = useState('1');
  const [price, setPrice] = useState('');
  const [paymentMethod, setPaymentMethod] = useState('cash');
  const [discount, setDiscount] = useState('0');

  // Calculations
  const subtotal = items.reduce((sum, item) => sum + item.total, 0);
  const discountAmount = parseFloat(discount) || 0;
  const taxRate = 0.15; // 15% VAT
  const taxAmount = (subtotal - discountAmount) * taxRate;
  const finalTotal = subtotal - discountAmount + taxAmount;

  const handleAddItem = () => {
    if (searchQuery && price) {
      const newItem: InvoiceItem = {
        id: items.length + 1,
        name: searchQuery,
        quantity: parseFloat(quantity) || 1,
        price: parseFloat(price),
        total: (parseFloat(quantity) || 1) * parseFloat(price),
      };
      setItems([...items, newItem]);
      setSearchQuery('');
      setQuantity('1');
      setPrice('');
    }
  };

  const handleDeleteItem = (id: number) => {
    setItems(items.filter(item => item.id !== id));
  };

  const handleSaveAndPrint = () => {
    console.log('Save and print invoice', { items, paymentMethod, finalTotal });
    // Handle save and print logic
  };

  const handleSuspend = () => {
    console.log('Suspend invoice');
    // Handle suspend logic
  };

  const handleCancel = () => {
    if (confirm('هل أنت متأكد من إلغاء الفاتورة؟')) {
      setItems([]);
      setSearchQuery('');
      setQuantity('1');
      setPrice('');
      setDiscount('0');
    }
  };

  return (
    <div className="px-[10px] py-[32px]">
      {/* Header */}
      <div className="mb-6">
        <h1 className="text-[#5B21B6] mb-2">فاتورة مبيعات جديدة</h1>
        <p className="text-gray-600">أضف المنتجات واختر طريقة الدفع لإنهاء العملية</p>
      </div>

      {/* Panel 1: Item Entry Row */}
      <Card className="border-none shadow-md mb-6">
        <CardHeader className="bg-[#f4f6f8] pb-4">
          <CardTitle className="text-[#5B21B6] flex items-center gap-2">
            <Search className="w-5 h-5" />
            إضافة صنف جديد
          </CardTitle>
        </CardHeader>
        <CardContent className="pt-6">
          <div className="grid grid-cols-1 lg:grid-cols-12 gap-4 items-end">
            {/* Search Field */}
            <div className="lg:col-span-5 space-y-2">
              <Label htmlFor="search" className="text-gray-700">
                ابحث بالاسم أو امسح الباركود
              </Label>
              <Input
                id="search"
                value={searchQuery}
                onChange={(e) => setSearchQuery(e.target.value)}
                placeholder="ابحث عن المنتج..."
                className="bg-white border-gray-300 h-12"
                onKeyPress={(e) => e.key === 'Enter' && handleAddItem()}
              />
            </div>

            {/* Quantity Field */}
            <div className="lg:col-span-2 space-y-2">
              <Label htmlFor="quantity" className="text-gray-700">
                الكمية
              </Label>
              <Input
                id="quantity"
                type="number"
                min="1"
                step="1"
                value={quantity}
                onChange={(e) => setQuantity(e.target.value)}
                className="bg-white border-gray-300 h-12"
                onKeyPress={(e) => e.key === 'Enter' && handleAddItem()}
              />
            </div>

            {/* Price Field */}
            <div className="lg:col-span-2 space-y-2">
              <Label htmlFor="price" className="text-gray-700">
                السعر
              </Label>
              <Input
                id="price"
                type="number"
                min="0"
                step="0.01"
                value={price}
                onChange={(e) => setPrice(e.target.value)}
                placeholder="0.00"
                className="bg-white border-gray-300 h-12"
                onKeyPress={(e) => e.key === 'Enter' && handleAddItem()}
              />
            </div>

            {/* Add Button */}
            <div className="lg:col-span-3">
              <Button
                onClick={handleAddItem}
                className="w-full bg-[#10B981] hover:bg-[#059669] text-white h-12"
                disabled={!searchQuery || !price}
              >
                <Plus className="w-5 h-5 ml-2" />
                إضافة
              </Button>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Panel 2: Invoice Items Table */}
      <Card className="border-none shadow-md mb-6">
        <CardHeader className="bg-[#f4f6f8]">
          <CardTitle className="text-[rgb(91,33,182)]">
            عناصر الفاتورة ({items.length} {items.length === 1 ? 'منتج' : 'منتجات'})
          </CardTitle>
        </CardHeader>
        <CardContent className="p-0 rounded-[--1px] rounded-[-7px]">
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-gray-50">
                  <TableHead className="text-right text-gray-700">#</TableHead>
                  <TableHead className="text-right text-gray-700">الصنف</TableHead>
                  <TableHead className="text-center text-gray-700">الكمية</TableHead>
                  <TableHead className="text-center text-gray-700">سعر الوحدة</TableHead>
                  <TableHead className="text-center text-gray-700">الإجمالي</TableHead>
                  <TableHead className="text-center text-gray-700">إجراء</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {items.length === 0 ? (
                  <TableRow>
                    <TableCell colSpan={6} className="text-center text-gray-500 py-12">
                      لا توجد منتجات في الفاتورة. ابدأ بإضافة منتجات جديدة.
                    </TableCell>
                  </TableRow>
                ) : (
                  items.map((item, index) => (
                    <TableRow key={item.id} className="hover:bg-gray-50">
                      <TableCell className="text-right text-gray-600">{index + 1}</TableCell>
                      <TableCell className="text-right text-gray-900">{item.name}</TableCell>
                      <TableCell className="text-center text-gray-900">{item.quantity}</TableCell>
                      <TableCell className="text-center text-gray-900">{item.price.toFixed(2)} ريال</TableCell>
                      <TableCell className="text-center text-gray-900">{item.total.toFixed(2)} ريال</TableCell>
                      <TableCell className="text-center">
                        <Button
                          size="sm"
                          variant="ghost"
                          onClick={() => handleDeleteItem(item.id)}
                          className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0"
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

      {/* Panel 3: Totals & Payment */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-6">
          <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
            {/* Payment Method */}
            <div className="space-y-4">
              <Label htmlFor="paymentMethod" className="text-gray-900">
                طريقة الدفع
              </Label>
              <Select value={paymentMethod} onValueChange={setPaymentMethod}>
                <SelectTrigger className="bg-white border-gray-300 h-12">
                  <SelectValue />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  <SelectItem value="cash">
                    <div className="flex items-center gap-2">
                      <Wallet className="w-4 h-4" />
                      <span>نقدي</span>
                    </div>
                  </SelectItem>
                  <SelectItem value="card">
                    <div className="flex items-center gap-2">
                      <CreditCard className="w-4 h-4" />
                      <span>بطاقة (شبكة)</span>
                    </div>
                  </SelectItem>
                  <SelectItem value="split">
                    <div className="flex items-center gap-2">
                      <CreditCard className="w-4 h-4" />
                      <span>مقسم (نقدي + شبكة)</span>
                    </div>
                  </SelectItem>
                </SelectContent>
              </Select>

              <div className="space-y-2">
                <Label htmlFor="discount" className="text-gray-700">
                  الخصم (ريال)
                </Label>
                <Input
                  id="discount"
                  type="number"
                  min="0"
                  step="0.01"
                  value={discount}
                  onChange={(e) => setDiscount(e.target.value)}
                  className="bg-white border-gray-300 h-12"
                  placeholder="0.00"
                />
              </div>
            </div>

            {/* Totals */}
            <div className="space-y-3">
              <div className="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                <span className="text-gray-700">المجموع</span>
                <span className="text-gray-900">{subtotal.toFixed(2)} ريال</span>
              </div>
              
              <div className="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                <span className="text-gray-700">الخصم</span>
                <span className="text-gray-900">- {discountAmount.toFixed(2)} ريال</span>
              </div>
              
              <div className="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                <span className="text-gray-700">الضريبة ({(taxRate * 100).toFixed(0)}%)</span>
                <span className="text-gray-900">+ {taxAmount.toFixed(2)} ريال</span>
              </div>
              
              <Separator className="my-2" />
              
              <div className="flex justify-between items-center p-4 bg-gradient-to-br from-[#5B21B6] to-[#6D28D9] rounded-lg">
                <span className="text-white">المبلغ الصافي</span>
                <span className="text-white text-2xl">{finalTotal.toFixed(2)} ريال</span>
              </div>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Final Action Buttons */}
      <div className="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4">
        <div className="flex flex-col sm:flex-row gap-3">
          <Button
            onClick={handleSaveAndPrint}
            disabled={items.length === 0}
            className="bg-[#10B981] hover:bg-[#059669] text-white h-12 px-8"
          >
            حفظ وطباعة الفاتورة
          </Button>
          
          <Button
            onClick={handleSuspend}
            disabled={items.length === 0}
            variant="outline"
            className="border-[#5B21B6] text-[#5B21B6] hover:bg-purple-50 h-12 px-6"
          >
            <Pause className="w-4 h-4 ml-2" />
            تعليق الفاتورة
          </Button>
        </div>

        <Button
          onClick={handleCancel}
          variant="ghost"
          className="text-red-600 hover:text-red-700 hover:bg-red-50 h-12"
        >
          <X className="w-4 h-4 ml-2" />
          إلغاء
        </Button>
      </div>
    </div>
  );
}

