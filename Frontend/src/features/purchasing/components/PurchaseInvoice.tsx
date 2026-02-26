import { useState, useEffect } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Plus, Trash2, Search, Package } from 'lucide-react';
import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';

interface Supplier {
  id: number;
  name: string;
  contact_info?: string;
  address?: string;
}

interface Product {
  id: number;
  name: string;
  sku?: string;
  description?: string;
}

interface PurchaseItem {
  id: number;
  product_id: number;
  name: string;
  quantity: number;
  purchasePrice: number;
  total: number;
}

export default function PurchaseInvoice() {
   const [supplier, setSupplier] = useState('');
   const [supplierInvoiceNumber, setSupplierInvoiceNumber] = useState('');
   const [invoiceDate, setInvoiceDate] = useState(new Date().toISOString().split('T')[0]);

   const [itemSearch, setItemSearch] = useState('');
   const [selectedProduct, setSelectedProduct] = useState<Product | null>(null);
   const [quantity, setQuantity] = useState('');
   const [purchasePrice, setPurchasePrice] = useState('');

   const [items, setItems] = useState<PurchaseItem[]>([]);
   const [suppliers, setSuppliers] = useState<Supplier[]>([]);
   const [products, setProducts] = useState<Product[]>([]);
   const [loading, setLoading] = useState(false);

   useEffect(() => {
     console.log('DEBUG: PurchaseInvoice component mounted');
     const token = localStorage.getItem('access_token') || sessionStorage.getItem('access_token');
     console.log('DEBUG: Current token exists:', !!token);
     loadSuppliers();
     loadProducts();
   }, []);

   const loadSuppliers = async () => {
     try {
       const response = await api.get(API_ENDPOINTS.PURCHASES.SUPPLIERS.INDEX);
       setSuppliers(response.data.data || response.data);
     } catch (error) {
       console.error('Error loading suppliers:', error);
       // Fallback to empty array
       setSuppliers([]);
     }
   };

   const loadProducts = async () => {
     try {
       const response = await api.get('/inventory/products');
       setProducts(response.data.data || response.data);
     } catch (error) {
       console.error('Error loading products:', error);
       // Fallback to empty array
       setProducts([]);
     }
   };

   const validateForm = () => {
     if (!supplier) {
       alert('الرجاء اختيار المورد');
       return false;
     }
     if (!invoiceDate) {
       alert('الرجاء إدخال تاريخ الفاتورة');
       return false;
     }
     if (items.length === 0) {
       alert('الرجاء إضافة أصناف للفاتورة');
       return false;
     }
     return true;
   };

  const handleAddItem = () => {
    if (!selectedProduct || !quantity || !purchasePrice) {
      alert('الرجاء إدخال جميع البيانات المطلوبة');
      return;
    }

    const qty = parseFloat(quantity);
    const price = parseFloat(purchasePrice);

    if (qty <= 0 || price <= 0) {
      alert('الكمية والسعر يجب أن يكونا أكبر من صفر');
      return;
    }

    const newItem: PurchaseItem = {
      id: Date.now(),
      product_id: selectedProduct.id,
      name: selectedProduct.name,
      quantity: qty,
      purchasePrice: price,
      total: qty * price,
    };

    setItems([...items, newItem]);
    setSelectedProduct(null);
    setItemSearch('');
    setQuantity('');
    setPurchasePrice('');
  };

  const handleDeleteItem = (id: number) => {
    setItems(items.filter(item => item.id !== id));
  };

  const calculateSubtotal = () => {
    return items.reduce((sum, item) => sum + item.total, 0);
  };

  const calculateTax = () => {
    return calculateSubtotal() * 0.15; // 15% VAT
  };

  const calculateGrandTotal = () => {
    return calculateSubtotal() + calculateTax();
  };

  const handleSaveAndAddToInventory = async () => {
    if (!validateForm()) {
      return;
    }

    setLoading(true);
    try {
      const invoiceData = {
        supplier_id: parseInt(supplier),
        invoice_number: supplierInvoiceNumber || `INV-${Date.now()}`,
        invoice_date: invoiceDate,
        products: items.map(item => ({
          product_id: item.product_id,
          quantity: item.quantity,
          purchase_price: item.purchasePrice,
        })),
      };

      console.log('Sending invoice data:', invoiceData);

      const response = await api.post(API_ENDPOINTS.PURCHASES.INVOICES.CREATE, invoiceData);
      console.log('Invoice created successfully:', response.data);

      alert('تم حفظ الفاتورة وإضافة الأصناف للمخزون بنجاح');

      // Reset form
      setSupplier('');
      setSupplierInvoiceNumber('');
      setInvoiceDate(new Date().toISOString().split('T')[0]);
      setItems([]);
      setSelectedProduct(null);
      setItemSearch('');
      setQuantity('');
      setPurchasePrice('');
    } catch (error: any) {
      console.error('Error creating invoice:', error);
      alert(error.response?.data?.message || 'فشل في حفظ الفاتورة');
    } finally {
      setLoading(false);
    }
  };

  const handleSaveAsDraft = () => {
    console.log('Save as draft');
    alert('تم حفظ الفاتورة كمسودة');
  };

  const handleCancel = () => {
    if (confirm('هل أنت متأكد من إلغاء الفاتورة؟')) {
      setSupplier('');
      setSupplierInvoiceNumber('');
      setInvoiceDate(new Date().toISOString().split('T')[0]);
      setItems([]);
      setSelectedProduct(null);
      setItemSearch('');
      setQuantity('');
      setPurchasePrice('');
    }
  };

  return (
    <div className="px-[10px] py-[32px]">
      {/* Header */}
      <div className="mb-8">
        <h1 className="text-[#5B21B6] mb-2">فاتورة مشتريات جديدة</h1>
        <p className="text-gray-600">تسجيل المشتريات من الموردين وإضافتها للمخزون</p>
      </div>

      {/* Panel 1: Supplier & Invoice Details */}
      <Card className="border-none shadow-md mb-6">
        <CardHeader className="bg-[#f4f6f8]">
          <CardTitle className="text-[#5B21B6]">بيانات المورد والفاتورة</CardTitle>
        </CardHeader>
        <CardContent className="p-6">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {/* Supplier Selection */}
            <div className="space-y-2">
              <Label htmlFor="supplier" className="text-gray-700">
                اختر المورد <span className="text-red-500">*</span>
              </Label>
              <Select value={supplier} onValueChange={setSupplier}>
                <SelectTrigger className="bg-white border-gray-300">
                  <SelectValue placeholder="اختر المورد" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  {suppliers.map((sup) => (
                    <SelectItem key={sup.id} value={sup.id.toString()}>
                      {sup.name}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            {/* Supplier Invoice Number */}
            <div className="space-y-2">
              <Label htmlFor="supplierInvoiceNumber" className="text-gray-700">
                رقم فاتورة المورد
              </Label>
              <Input
                id="supplierInvoiceNumber"
                value={supplierInvoiceNumber}
                onChange={(e) => setSupplierInvoiceNumber(e.target.value)}
                placeholder="INV-2025-001"
                className="bg-white border-gray-300"
                dir="ltr"
              />
            </div>

            {/* Invoice Date */}
            <div className="space-y-2">
              <Label htmlFor="invoiceDate" className="text-gray-700">
                تاريخ الفاتورة <span className="text-red-500">*</span>
              </Label>
              <Input
                id="invoiceDate"
                type="date"
                value={invoiceDate}
                onChange={(e) => setInvoiceDate(e.target.value)}
                className="bg-white border-gray-300"
              />
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Panel 2: Item Entry Row */}
      <Card className="border-none shadow-md mb-6">
        <CardHeader className="bg-[#f4f6f8]">
          <CardTitle className="text-[#5B21B6]">إضافة صنف</CardTitle>
        </CardHeader>
        <CardContent className="p-6">
          <div className="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
            {/* Product Selection */}
            <div className="md:col-span-5 space-y-2">
              <Label htmlFor="productSelect" className="text-gray-700">
                اختر الصنف من المخزون <span className="text-red-500">*</span>
              </Label>
              <Select
                value={selectedProduct?.id.toString() || ''}
                onValueChange={(value) => {
                  const product = products.find(p => p.id.toString() === value);
                  setSelectedProduct(product || null);
                  setItemSearch(product?.name || '');
                }}
              >
                <SelectTrigger className="bg-white border-gray-300">
                  <SelectValue placeholder="اختر الصنف" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  {products.map((product) => (
                    <SelectItem key={product.id} value={product.id.toString()}>
                      {product.name} {product.sku && `(${product.sku})`}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            {/* Quantity */}
            <div className="md:col-span-2 space-y-2">
              <Label htmlFor="quantity" className="text-gray-700">
                الكمية
              </Label>
              <Input
                id="quantity"
                type="number"
                value={quantity}
                onChange={(e) => setQuantity(e.target.value)}
                placeholder="0"
                className="bg-white border-gray-300"
                min="0"
                step="0.01"
              />
            </div>

            {/* Purchase Price */}
            <div className="md:col-span-2 space-y-2">
              <Label htmlFor="purchasePrice" className="text-gray-700">
                سعر الشراء
              </Label>
              <Input
                id="purchasePrice"
                type="number"
                value={purchasePrice}
                onChange={(e) => setPurchasePrice(e.target.value)}
                placeholder="0.00"
                className="bg-white border-gray-300"
                min="0"
                step="0.01"
              />
            </div>

            {/* Add Button */}
            <div className="md:col-span-3">
              <Button
                onClick={handleAddItem}
                className="w-full bg-[#10B981] hover:bg-[#059669] text-white h-[42px]"
              >
                <Plus className="w-5 h-5 ml-2" />
                إضافة للفاتورة
              </Button>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Panel 3: Invoice Items Table */}
      <Card className="border-none shadow-md mb-6">
        <CardHeader className="bg-[#f4f6f8]">
          <CardTitle className="text-[#5B21B6]">
            أصناف الفاتورة ({items.length})
          </CardTitle>
        </CardHeader>
        <CardContent className="p-0">
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-gray-50">
                  <TableHead className="text-right text-gray-700">الصنف</TableHead>
                  <TableHead className="text-center text-gray-700">الكمية</TableHead>
                  <TableHead className="text-center text-gray-700">سعر الشراء</TableHead>
                  <TableHead className="text-center text-gray-700">الإجمالي</TableHead>
                  <TableHead className="text-center text-gray-700">إجراءات</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {items.length === 0 ? (
                  <TableRow>
                    <TableCell colSpan={5} className="text-center text-gray-500 py-12">
                      <div className="flex flex-col items-center gap-3">
                        <Package className="w-12 h-12 text-gray-300" />
                        <p>لم يتم إضافة أي أصناف بعد</p>
                        <p className="text-sm">ابدأ بإضافة الأصناف المشتراة من الأعلى</p>
                      </div>
                    </TableCell>
                  </TableRow>
                ) : (
                  items.map((item) => (
                    <TableRow key={item.id} className="hover:bg-gray-50">
                      <TableCell className="text-right text-gray-900">
                        {item.name}
                      </TableCell>
                      <TableCell className="text-center text-gray-700">
                        {item.quantity.toFixed(2)}
                      </TableCell>
                      <TableCell className="text-center text-gray-700">
                        {item.purchasePrice.toFixed(2)} ر.س
                      </TableCell>
                      <TableCell className="text-center text-gray-900">
                        {item.total.toFixed(2)} ر.س
                      </TableCell>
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

      {/* Panel 4: Totals Summary */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-6">
          <div className="flex flex-col items-end gap-4 max-w-md mr-auto">
            {/* Subtotal */}
            <div className="flex items-center justify-between w-full">
              <span className="text-gray-600">المجموع</span>
              <span className="text-gray-900">{calculateSubtotal().toFixed(2)} ر.س</span>
            </div>

            {/* Tax */}
            <div className="flex items-center justify-between w-full">
              <span className="text-gray-600">الضريبة المضافة (15%)</span>
              <span className="text-gray-900">{calculateTax().toFixed(2)} ر.س</span>
            </div>

            {/* Grand Total */}
            <div className="flex items-center justify-between w-full pt-4 border-t-2 border-gray-300">
              <span className="text-[#5B21B6]">المبلغ الإجمالي للفاتورة</span>
              <span className="text-[#5B21B6] text-3xl">{calculateGrandTotal().toFixed(2)} ر.س</span>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Final Action Buttons */}
      <div className="flex flex-col md:flex-row items-stretch md:items-center gap-4 justify-end">
        <Button
          variant="link"
          onClick={handleCancel}
          className="text-red-600 hover:text-red-700"
        >
          إلغاء
        </Button>
        
        <Button
          variant="outline"
          onClick={handleSaveAsDraft}
          className="border-gray-300 text-gray-700 hover:bg-gray-50"
        >
          حفظ كمسودة
        </Button>
        
        <Button
          onClick={handleSaveAndAddToInventory}
          disabled={loading}
          className="bg-[#10B981] hover:bg-[#059669] text-white px-8 disabled:opacity-50"
        >
          {loading ? 'جاري الحفظ...' : 'حفظ وإدخال للمخزون'}
        </Button>
      </div>
    </div>
    
  );
}

