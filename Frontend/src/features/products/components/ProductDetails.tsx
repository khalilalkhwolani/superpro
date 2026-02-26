import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { ArrowRight, Calendar, AlertCircle, Package, DollarSign, ShoppingCart, Trash2 } from 'lucide-react';
import { Badge } from '@/shared/components/ui/badge';
import { Separator } from '@/shared/components/ui/separator';
import { ImageWithFallback } from '@/shared/components/ui/ImageWithFallback';

interface ProductDetailsProps {
  onBack: () => void;
}

export default function ProductDetails({ onBack }: ProductDetailsProps) {
  const [formData, setFormData] = useState({
    name: 'حليب المراعي كامل الدسم',
    category: 'dairy',
    supplier: 'supplier1',
    salePrice: '15.50',
    costPrice: '12.00',
    currentStock: '150',
    expiryDate: '2025-12-31',
    reorderPoint: '50',
    barcode: '6281007001234',
  });

  const handleSave = () => {
    console.log('Saving product:', formData);
    // Handle save logic
  };

  const handleDelete = () => {
    if (confirm('هل أنت متأكد من حذف هذا المنتج؟')) {
      console.log('Deleting product');
      onBack();
    }
  };

  return (
    <div className="px-[10px] py-[32px]">
      {/* Header */}
      <div className="flex items-center gap-4 mb-8">
        <Button
          variant="ghost"
          onClick={onBack}
          className="text-gray-600 hover:text-[#5B21B6] hover:bg-purple-50"
        >
          <ArrowRight className="w-5 h-5" />
        </Button>
        <div>
          <h1 className="text-[#5B21B6]">تفاصيل المنتج</h1>
          <p className="text-gray-600 mt-1">{formData.name}</p>
        </div>
      </div>

      {/* Two Column Layout */}
      <div className="grid grid-cols-1 lg:grid-cols-5 gap-6">
        {/* Left Column - Product Image & Key Info */}
        <div className="lg:col-span-2 space-y-6">
          {/* Product Image */}
          <Card className="border-none shadow-md">
            <CardHeader>
              <CardTitle className="text-[#5B21B6]">صورة المنتج</CardTitle>
            </CardHeader>
            <CardContent>
              <div className="aspect-square w-full bg-gray-100 rounded-lg overflow-hidden mb-4">
                <ImageWithFallback
                  src="https://images.unsplash.com/photo-1576186726115-4d51596775d1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtaWxrJTIwYm90dGxlfGVufDF8fHx8MTc2MTg0NjcxOHww&ixlib=rb-4.1.0&q=80&w=1080"
                  alt={formData.name}
                  className="w-full h-full object-cover"
                />
              </div>
              <Button variant="outline" className="w-full border-gray-300">
                <Package className="w-4 h-4 ml-2" />
                تغيير الصورة
              </Button>
            </CardContent>
          </Card>

          {/* Key Information */}
          <Card className="border-none shadow-md">
            <CardHeader>
              <CardTitle className="text-[#5B21B6]">معلومات أساسية</CardTitle>
            </CardHeader>
            <CardContent className="space-y-4">
              <div className="flex justify-between items-center p-3 bg-[#f4f6f8] rounded-lg">
                <span className="text-gray-600">رمز المنتج (SKU)</span>
                <span className="text-gray-900">ALM-00123</span>
              </div>
              <div className="flex justify-between items-center p-3 bg-[#f4f6f8] rounded-lg">
                <span className="text-gray-600">الباركود</span>
                <span className="text-gray-900">{formData.barcode}</span>
              </div>
              <div className="flex justify-between items-center p-3 bg-[#f4f6f8] rounded-lg">
                <span className="text-gray-600">أُضيف بتاريخ</span>
                <span className="text-gray-900">15/09/2024</span>
              </div>
              <div className="flex justify-between items-center p-3 bg-[#f4f6f8] rounded-lg">
                <span className="text-gray-600">آخر تحديث</span>
                <span className="text-gray-900">28/10/2024</span>
              </div>
              <Separator />
              <div className="flex justify-between items-center">
                <span className="text-gray-600">الحالة</span>
                <Badge className="bg-[#10B981] text-white hover:bg-[#10B981]">
                  متوفر
                </Badge>
              </div>
            </CardContent>
          </Card>
        </div>

        {/* Right Column - Editable Form */}
        <div className="lg:col-span-3 space-y-6">
          {/* Section 1: Basic Information */}
          <Card className="border-none shadow-md">
            <CardHeader className="bg-[#f4f6f8]">
              <CardTitle className="text-[#5B21B6] flex items-center gap-2">
                <Package className="w-5 h-5" />
                المعلومات الأساسية
              </CardTitle>
            </CardHeader>
            <CardContent className="pt-6 space-y-4">
              <div className="space-y-2">
                <Label htmlFor="name" className="text-gray-700">
                  اسم المنتج <span className="text-red-500">*</span>
                </Label>
                <Input
                  id="name"
                  value={formData.name}
                  onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                  className="bg-white border-gray-300"
                />
              </div>

              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <Label htmlFor="category" className="text-gray-700">
                    القسم <span className="text-red-500">*</span>
                  </Label>
                  <Select
                    value={formData.category}
                    onValueChange={(value) => setFormData({ ...formData, category: value })}
                  >
                    <SelectTrigger className="bg-white border-gray-300">
                      <SelectValue />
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

                <div className="space-y-2">
                  <Label htmlFor="supplier" className="text-gray-700">
                    المورد <span className="text-red-500">*</span>
                  </Label>
                  <Select
                    value={formData.supplier}
                    onValueChange={(value) => setFormData({ ...formData, supplier: value })}
                  >
                    <SelectTrigger className="bg-white border-gray-300">
                      <SelectValue />
                    </SelectTrigger>
                    <SelectContent dir="rtl">
                      <SelectItem value="supplier1">شركة المراعي</SelectItem>
                      <SelectItem value="supplier2">شركة نادك</SelectItem>
                      <SelectItem value="supplier3">شركة الصافي</SelectItem>
                      <SelectItem value="supplier4">مؤسسة الجوف الزراعية</SelectItem>
                      <SelectItem value="supplier5">شركة المطاحن الكبرى</SelectItem>
                    </SelectContent>
                  </Select>
                </div>
              </div>
            </CardContent>
          </Card>

          {/* Section 2: Pricing & Stock */}
          <Card className="border-none shadow-md">
            <CardHeader className="bg-[#f4f6f8]">
              <CardTitle className="text-[#5B21B6] flex items-center gap-2">
                <DollarSign className="w-5 h-5" />
                التسعير والمخزون
              </CardTitle>
            </CardHeader>
            <CardContent className="pt-6 space-y-4">
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div className="space-y-2">
                  <Label htmlFor="salePrice" className="text-gray-700">
                    سعر البيع (ريال) <span className="text-red-500">*</span>
                  </Label>
                  <Input
                    id="salePrice"
                    type="number"
                    step="0.01"
                    value={formData.salePrice}
                    onChange={(e) => setFormData({ ...formData, salePrice: e.target.value })}
                    className="bg-white border-gray-300"
                  />
                </div>

                <div className="space-y-2">
                  <Label htmlFor="costPrice" className="text-gray-700">
                    سعر التكلفة (ريال) <span className="text-red-500">*</span>
                  </Label>
                  <Input
                    id="costPrice"
                    type="number"
                    step="0.01"
                    value={formData.costPrice}
                    onChange={(e) => setFormData({ ...formData, costPrice: e.target.value })}
                    className="bg-white border-gray-300"
                  />
                </div>
              </div>

              <div className="space-y-2">
                <Label htmlFor="currentStock" className="text-gray-700">
                  الكمية الحالية في المخزون <span className="text-red-500">*</span>
                </Label>
                <Input
                  id="currentStock"
                  type="number"
                  value={formData.currentStock}
                  onChange={(e) => setFormData({ ...formData, currentStock: e.target.value })}
                  className="bg-white border-gray-300"
                />
              </div>

              <div className="bg-purple-50 border border-purple-200 rounded-lg p-4">
                <div className="flex items-start gap-3">
                  <ShoppingCart className="w-5 h-5 text-[#5B21B6] mt-0.5" />
                  <div className="flex-1">
                    <p className="text-gray-900">هامش الربح</p>
                    <p className="text-[#10B981] mt-1">
                      {((parseFloat(formData.salePrice) - parseFloat(formData.costPrice)) / parseFloat(formData.costPrice) * 100).toFixed(1)}%
                      ({(parseFloat(formData.salePrice) - parseFloat(formData.costPrice)).toFixed(2)} ريال للوحدة)
                    </p>
                  </div>
                </div>
              </div>
            </CardContent>
          </Card>

          {/* Section 3: Advanced Inventory Management */}
          <Card className="border-none shadow-md">
            <CardHeader className="bg-[#f4f6f8]">
              <CardTitle className="text-[#5B21B6] flex items-center gap-2">
                <AlertCircle className="w-5 h-5" />
                إدارة المخزون المتقدمة
              </CardTitle>
            </CardHeader>
            <CardContent className="pt-6 space-y-4">
              <div className="space-y-2">
                <Label htmlFor="expiryDate" className="text-gray-700 flex items-center gap-2">
                  <Calendar className="w-4 h-4" />
                  تاريخ انتهاء الصلاحية
                </Label>
                <Input
                  id="expiryDate"
                  type="date"
                  value={formData.expiryDate}
                  onChange={(e) => setFormData({ ...formData, expiryDate: e.target.value })}
                  className="bg-white border-gray-300"
                />
                <p className="text-gray-500 mt-1">
                  سيتم تنبيهك عندما يقترب المنتج من تاريخ الانتهاء
                </p>
              </div>

              <Separator />

              <div className="space-y-2">
                <Label htmlFor="reorderPoint" className="text-gray-700 flex items-center gap-2">
                  <AlertCircle className="w-4 h-4" />
                  حد إعادة الطلب
                </Label>
                <Input
                  id="reorderPoint"
                  type="number"
                  value={formData.reorderPoint}
                  onChange={(e) => setFormData({ ...formData, reorderPoint: e.target.value })}
                  className="bg-white border-gray-300"
                  placeholder="50"
                />
                <p className="text-gray-500 mt-1">
                  تنبيهي عندما تصل الكمية إلى هذا الحد لإعادة طلب المنتج
                </p>
              </div>

              <div className="bg-orange-50 border border-orange-200 rounded-lg p-4">
                <div className="flex items-start gap-3">
                  <AlertCircle className="w-5 h-5 text-[#F59E0B] mt-0.5" />
                  <div className="flex-1">
                    <p className="text-gray-900">تنبيه مخزون</p>
                    <p className="text-gray-600 mt-1">
                      الكمية الحالية ({formData.currentStock}) أعلى من حد إعادة الطلب ({formData.reorderPoint})
                    </p>
                  </div>
                </div>
              </div>
            </CardContent>
          </Card>

          {/* Action Buttons */}
          <div className="flex items-center justify-between gap-4 pt-4">
            <Button
              variant="outline"
              onClick={handleDelete}
              className="border-red-500 text-red-600 hover:bg-red-50 hover:text-red-700"
            >
              <Trash2 className="w-4 h-4 ml-2" />
              حذف المنتج
            </Button>
            
            <div className="flex gap-3">
              <Button
                variant="outline"
                onClick={onBack}
                className="border-gray-300 text-gray-700"
              >
                إلغاء
              </Button>
              <Button
                onClick={handleSave}
                className="bg-[#10B981] hover:bg-[#059669] text-white px-8"
              >
                حفظ التغييرات
              </Button>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

