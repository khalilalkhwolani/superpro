import { useState, useEffect } from 'react';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription, DialogFooter } from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Upload } from 'lucide-react';
import { useCategories } from '../hooks/useCategories';
import { useCreateProduct, useUpdateProduct } from '../hooks/useProducts';
import { type Product } from '@/shared/types/models.types';
import { type ProductDTO } from '../api/products.api';

interface AddProductModalProps {
  isOpen: boolean;
  onClose: () => void;
  product?: Product | null;
}

export default function AddProductModal({ isOpen, onClose, product }: AddProductModalProps) {
  const { data: categories = [] } = useCategories();
  const createProductMutation = useCreateProduct();
  const updateProductMutation = useUpdateProduct();

  const [formData, setFormData] = useState<Partial<ProductDTO>>({
    name: '',
    category_id: undefined,
    barcode: '',
    sku: '',
    selling_price: 0,
    cost_price: 0,
    stock: 0,
    min_stock: 10,
    max_stock: 100,
    unit: 'piece',
    is_active: true,
  });

  useEffect(() => {
    if (product) {
      setFormData({
        name: product.name,
        category_id: product.category_id,
        barcode: product.barcode,
        sku: product.sku,
        selling_price: product.selling_price,
        cost_price: product.cost_price,
        stock: product.stock,
        min_stock: product.min_stock,
        max_stock: product.max_stock,
        unit: product.unit,
        is_active: product.is_active,
      });
    } else {
      setFormData({
        name: '',
        category_id: undefined,
        barcode: '',
        sku: '',
        selling_price: 0,
        cost_price: 0,
        stock: 0,
        min_stock: 10,
        max_stock: 100,
        unit: 'piece',
        is_active: true,
      });
    }
  }, [product, isOpen]);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();

    // Basic validation
    if (!formData.name || !formData.category_id || !formData.sku) {
      alert('يرجى تعبئة الحقول المطلوبة');
      return;
    }

    const data = formData as ProductDTO;

    if (product) {
      updateProductMutation.mutate({ id: product.id, data });
    } else {
      createProductMutation.mutate(data);
    }

    onClose();
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-[600px] max-h-[90vh] overflow-y-auto" dir="rtl">
        <DialogHeader>
          <DialogTitle className="text-[#5B21B6]">{product ? 'تعديل المنتج' : 'إضافة منتج جديد'}</DialogTitle>
          <DialogDescription className="text-gray-600">
            {product ? 'تعديل تفاصيل المنتج الحالي' : 'أدخل تفاصيل المنتج الجديد لإضافته إلى المخزون'}
          </DialogDescription>
        </DialogHeader>

        <form onSubmit={handleSubmit} className="space-y-4 py-4">
          <div className="grid grid-cols-2 gap-4">
            {/* Product Name */}
            <div className="col-span-2 space-y-2">
              <Label htmlFor="name">اسم المنتج *</Label>
              <Input
                id="name"
                value={formData.name}
                onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                placeholder="مثال: حليب نادك 1 لتر"
                required
              />
            </div>

            {/* SKU */}
            <div className="space-y-2">
              <Label htmlFor="sku">SKU *</Label>
              <Input
                id="sku"
                value={formData.sku}
                onChange={(e) => setFormData({ ...formData, sku: e.target.value })}
                placeholder="PROD-001"
                required
              />
            </div>

            {/* Barcode */}
            <div className="space-y-2">
              <Label htmlFor="barcode">الباركود</Label>
              <Input
                id="barcode"
                value={formData.barcode}
                onChange={(e) => setFormData({ ...formData, barcode: e.target.value })}
                placeholder="6281007001234"
              />
            </div>

            {/* Category */}
            <div className="space-y-2">
              <Label htmlFor="category">القسم *</Label>
              <Select
                value={formData.category_id?.toString()}
                onValueChange={(value) => setFormData({ ...formData, category_id: Number(value) })}
              >
                <SelectTrigger>
                  <SelectValue placeholder="اختر القسم" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  {categories.map((category) => (
                    <SelectItem key={category.id} value={category.id.toString()}>
                      {category.name}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            {/* Unit */}
            <div className="space-y-2">
              <Label htmlFor="unit">الوحدة *</Label>
              <Select
                value={formData.unit}
                onValueChange={(value) => setFormData({ ...formData, unit: value })}
              >
                <SelectTrigger>
                  <SelectValue placeholder="اختر الوحدة" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  <SelectItem value="piece">قطعة</SelectItem>
                  <SelectItem value="kg">كيلوجرام</SelectItem>
                  <SelectItem value="liter">لتر</SelectItem>
                  <SelectItem value="box">صندوق</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Cost Price */}
            <div className="space-y-2">
              <Label htmlFor="costPrice">سعر التكلفة</Label>
              <Input
                id="costPrice"
                type="number"
                step="0.01"
                value={formData.cost_price}
                onChange={(e) => setFormData({ ...formData, cost_price: Number(e.target.value) })}
              />
            </div>

            {/* Selling Price */}
            <div className="space-y-2">
              <Label htmlFor="salePrice">سعر البيع *</Label>
              <Input
                id="salePrice"
                type="number"
                step="0.01"
                value={formData.selling_price}
                onChange={(e) => setFormData({ ...formData, selling_price: Number(e.target.value) })}
                required
              />
            </div>

            {/* Stock */}
            <div className="space-y-2">
              <Label htmlFor="quantity">الكمية الحالية</Label>
              <Input
                id="quantity"
                type="number"
                value={formData.stock}
                onChange={(e) => setFormData({ ...formData, stock: Number(e.target.value) })}
              />
            </div>

            {/* Min Stock */}
            <div className="space-y-2">
              <Label htmlFor="minStock">الحد الأدنى</Label>
              <Input
                id="minStock"
                type="number"
                value={formData.min_stock}
                onChange={(e) => setFormData({ ...formData, min_stock: Number(e.target.value) })}
              />
            </div>
          </div>

          {/* Image Upload */}
          <div className="space-y-2">
            <Label>صورة المنتج</Label>
            <div className="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#5B21B6] transition-colors cursor-pointer">
              <Upload className="w-8 h-8 text-gray-400 mx-auto mb-2" />
              <p className="text-gray-600">انقر لرفع الصورة</p>
            </div>
          </div>

          <DialogFooter className="gap-2 sm:gap-0">
            <Button type="button" variant="outline" onClick={onClose}>
              إلغاء
            </Button>
            <Button type="submit" className="bg-[#10B981] hover:bg-[#059669] text-white">
              {product ? 'تحديث المنتج' : 'حفظ المنتج'}
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  );
}

