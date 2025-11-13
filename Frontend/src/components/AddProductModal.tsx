import { useState } from 'react';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogDescription, DialogFooter } from './ui/dialog';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from './ui/select';
import { Upload } from 'lucide-react';

interface AddProductModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export default function AddProductModal({ isOpen, onClose }: AddProductModalProps) {
  const [formData, setFormData] = useState({
    name: '',
    category: '',
    barcode: '',
    salePrice: '',
    quantity: '',
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // Handle form submission
    console.log('Product data:', formData);
    onClose();
    setFormData({
      name: '',
      category: '',
      barcode: '',
      salePrice: '',
      quantity: '',
    });
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-[500px]" dir="rtl">
        <DialogHeader>
          <DialogTitle className="text-[#5B21B6]">إضافة منتج جديد</DialogTitle>
          <DialogDescription className="text-gray-600">
            أدخل تفاصيل المنتج الجديد لإضافته إلى المخزون
          </DialogDescription>
        </DialogHeader>
        
        <form onSubmit={handleSubmit} className="space-y-6 py-4">
          {/* Product Name */}
          <div className="space-y-2">
            <Label htmlFor="name" className="text-gray-700">
              اسم المنتج
            </Label>
            <Input
              id="name"
              value={formData.name}
              onChange={(e) => setFormData({ ...formData, name: e.target.value })}
              placeholder="مثال: حليب نادك 1 لتر"
              className="bg-white border-gray-300"
              required
            />
          </div>

          {/* Category */}
          <div className="space-y-2">
            <Label htmlFor="category" className="text-gray-700">
              القسم
            </Label>
            <Select
              value={formData.category}
              onValueChange={(value) => setFormData({ ...formData, category: value })}
            >
              <SelectTrigger className="bg-white border-gray-300">
                <SelectValue placeholder="اختر القسم" />
              </SelectTrigger>
              <SelectContent dir="rtl">
                <SelectItem value="dairy">منتجات الألبان</SelectItem>
                <SelectItem value="grains">حبوب ومعكرونة</SelectItem>
                <SelectItem value="oils">زيوت ودهون</SelectItem>
                <SelectItem value="meat">لحوم ودواجن</SelectItem>
                <SelectItem value="beverages">مشروبات</SelectItem>
                <SelectItem value="bakery">مخبوزات</SelectItem>
                <SelectItem value="canned">معلبات</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Barcode */}
          <div className="space-y-2">
            <Label htmlFor="barcode" className="text-gray-700">
              الباركود
            </Label>
            <Input
              id="barcode"
              value={formData.barcode}
              onChange={(e) => setFormData({ ...formData, barcode: e.target.value })}
              placeholder="6281007001234"
              className="bg-white border-gray-300"
              required
            />
          </div>

          {/* Sale Price */}
          <div className="space-y-2">
            <Label htmlFor="salePrice" className="text-gray-700">
              سعر البيع (ريال)
            </Label>
            <Input
              id="salePrice"
              type="number"
              step="0.01"
              value={formData.salePrice}
              onChange={(e) => setFormData({ ...formData, salePrice: e.target.value })}
              placeholder="12.50"
              className="bg-white border-gray-300"
              required
            />
          </div>

          {/* Initial Quantity */}
          <div className="space-y-2">
            <Label htmlFor="quantity" className="text-gray-700">
              الكمية الأولية
            </Label>
            <Input
              id="quantity"
              type="number"
              value={formData.quantity}
              onChange={(e) => setFormData({ ...formData, quantity: e.target.value })}
              placeholder="100"
              className="bg-white border-gray-300"
              required
            />
          </div>

          {/* Image Upload */}
          <div className="space-y-2">
            <Label className="text-gray-700">
              صورة المنتج
            </Label>
            <div className="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#5B21B6] transition-colors cursor-pointer">
              <Upload className="w-8 h-8 text-gray-400 mx-auto mb-2" />
              <p className="text-gray-600">انقر لرفع الصورة</p>
              <p className="text-gray-400 mt-1">PNG, JPG حتى 5MB</p>
            </div>
          </div>

          <DialogFooter className="gap-2 sm:gap-0">
            <Button
              type="button"
              variant="outline"
              onClick={onClose}
              className="border-gray-300"
            >
              إلغاء
            </Button>
            <Button
              type="submit"
              className="bg-[#10B981] hover:bg-[#059669] text-white"
            >
              حفظ المنتج
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  );
}
