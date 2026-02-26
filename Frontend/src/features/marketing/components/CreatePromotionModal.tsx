import { useState } from 'react';
import { X, Calendar, Tag, Percent, DollarSign, Package } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Label } from '@/shared/components/ui/label';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';

interface CreatePromotionModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export default function CreatePromotionModal({ isOpen, onClose }: CreatePromotionModalProps) {
  const [promotionName, setPromotionName] = useState('');
  const [promotionType, setPromotionType] = useState('fixed-product');
  const [startDate, setStartDate] = useState('');
  const [endDate, setEndDate] = useState('');
  
  // Dynamic fields based on promotion type
  const [discountPercentage, setDiscountPercentage] = useState('');
  const [minBillAmount, setMinBillAmount] = useState('');
  const [selectedProduct, setSelectedProduct] = useState('');
  const [discountAmount, setDiscountAmount] = useState('');
  const [buyQuantity, setBuyQuantity] = useState('');
  const [getFreeQuantity, setGetFreeQuantity] = useState('');

  // Sample products for dropdown
  const products = [
    { id: '1', name: 'حليب نادك 1 لتر' },
    { id: '2', name: 'عصير المراعي برتقال 1 لتر' },
    { id: '3', name: 'أرز الوليمة 5 كيلو' },
    { id: '4', name: 'زيت العافية 1.5 لتر' },
    { id: '5', name: 'شاي ربيع 100 كيس' },
    { id: '6', name: 'سكر الدرة 2 كيلو' },
  ];

  if (!isOpen) return null;

  const handleSubmit = (isDraft: boolean) => {
    // Handle form submission
    console.log('Saving promotion...', { isDraft });
    onClose();
  };

  const renderDynamicFields = () => {
    switch (promotionType) {
      case 'percentage-bill':
        return (
          <>
            <div>
              <Label htmlFor="discount-percentage" className="text-gray-700 mb-2 block">
                نسبة الخصم (%)
              </Label>
              <div className="relative">
                <Percent className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                <Input
                  id="discount-percentage"
                  type="number"
                  placeholder="مثال: 15"
                  value={discountPercentage}
                  onChange={(e) => setDiscountPercentage(e.target.value)}
                  className="pr-10"
                  min="0"
                  max="100"
                />
              </div>
            </div>

            <div>
              <Label htmlFor="min-bill" className="text-gray-700 mb-2 block">
                الحد الأدنى للفاتورة لتطبيق الخصم (اختياري)
              </Label>
              <div className="relative">
                <DollarSign className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                <Input
                  id="min-bill"
                  type="number"
                  placeholder="مثال: 100"
                  value={minBillAmount}
                  onChange={(e) => setMinBillAmount(e.target.value)}
                  className="pr-10"
                  min="0"
                />
              </div>
            </div>
          </>
        );

      case 'fixed-product':
        return (
          <>
            <div>
              <Label htmlFor="product-select" className="text-gray-700 mb-2 block">
                اختر المنتج
              </Label>
              <Select value={selectedProduct} onValueChange={setSelectedProduct}>
                <SelectTrigger id="product-select" className="w-full">
                  <SelectValue placeholder="ابحث عن المنتج واختره..." />
                </SelectTrigger>
                <SelectContent>
                  {products.map((product) => (
                    <SelectItem key={product.id} value={product.id}>
                      {product.name}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            <div>
              <Label htmlFor="discount-amount" className="text-gray-700 mb-2 block">
                مبلغ الخصم (ريال)
              </Label>
              <div className="relative">
                <DollarSign className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                <Input
                  id="discount-amount"
                  type="number"
                  placeholder="مثال: 50"
                  value={discountAmount}
                  onChange={(e) => setDiscountAmount(e.target.value)}
                  className="pr-10"
                  min="0"
                  step="0.01"
                />
              </div>
            </div>
          </>
        );

      case 'bogo':
        return (
          <>
            <div>
              <Label htmlFor="product-select-bogo" className="text-gray-700 mb-2 block">
                اختر المنتج
              </Label>
              <Select value={selectedProduct} onValueChange={setSelectedProduct}>
                <SelectTrigger id="product-select-bogo" className="w-full">
                  <SelectValue placeholder="ابحث عن المنتج واختره..." />
                </SelectTrigger>
                <SelectContent>
                  {products.map((product) => (
                    <SelectItem key={product.id} value={product.id}>
                      {product.name}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            <div className="grid grid-cols-2 gap-4">
              <div>
                <Label htmlFor="buy-quantity" className="text-gray-700 mb-2 block">
                  اشترِ كمية (X)
                </Label>
                <div className="relative">
                  <Package className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <Input
                    id="buy-quantity"
                    type="number"
                    placeholder="مثال: 2"
                    value={buyQuantity}
                    onChange={(e) => setBuyQuantity(e.target.value)}
                    className="pr-10"
                    min="1"
                  />
                </div>
              </div>

              <div>
                <Label htmlFor="get-free-quantity" className="text-gray-700 mb-2 block">
                  واحصل على (Y) مجاناً
                </Label>
                <div className="relative">
                  <Package className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                  <Input
                    id="get-free-quantity"
                    type="number"
                    placeholder="مثال: 1"
                    value={getFreeQuantity}
                    onChange={(e) => setGetFreeQuantity(e.target.value)}
                    className="pr-10"
                    min="1"
                  />
                </div>
              </div>
            </div>
          </>
        );

      default:
        return null;
    }
  };

  return (
    <div className="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4" onClick={onClose}>
      <div 
        className="bg-white rounded-2xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto"
        onClick={(e) => e.stopPropagation()}
      >
        {/* Modal Header */}
        <div className="sticky top-0 bg-white border-b border-gray-200 px-8 py-6 rounded-t-2xl flex items-center justify-between">
          <h2 className="text-gray-900">إنشاء عرض جديد</h2>
          <button
            onClick={onClose}
            className="p-2 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <X className="w-5 h-5 text-gray-500" />
          </button>
        </div>

        {/* Modal Body */}
        <div className="px-8 py-6 space-y-6">
          {/* Promotion Name */}
          <div>
            <Label htmlFor="promotion-name" className="text-gray-700 mb-2 block">
              اسم العرض <span className="text-red-500">*</span>
            </Label>
            <div className="relative">
              <Tag className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
              <Input
                id="promotion-name"
                type="text"
                placeholder="مثال: عرض اليوم الوطني"
                value={promotionName}
                onChange={(e) => setPromotionName(e.target.value)}
                className="pr-10"
              />
            </div>
          </div>

          {/* Date Range */}
          <div className="grid grid-cols-2 gap-4">
            <div>
              <Label htmlFor="start-date" className="text-gray-700 mb-2 block">
                تاريخ البدء <span className="text-red-500">*</span>
              </Label>
              <div className="relative">
                <Calendar className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                <Input
                  id="start-date"
                  type="date"
                  value={startDate}
                  onChange={(e) => setStartDate(e.target.value)}
                  className="pr-10"
                />
              </div>
            </div>

            <div>
              <Label htmlFor="end-date" className="text-gray-700 mb-2 block">
                تاريخ الانتهاء <span className="text-red-500">*</span>
              </Label>
              <div className="relative">
                <Calendar className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                <Input
                  id="end-date"
                  type="date"
                  value={endDate}
                  onChange={(e) => setEndDate(e.target.value)}
                  className="pr-10"
                />
              </div>
            </div>
          </div>

          {/* Promotion Type */}
          <div>
            <Label htmlFor="promotion-type" className="text-gray-700 mb-2 block">
              نوع العرض <span className="text-red-500">*</span>
            </Label>
            <Select value={promotionType} onValueChange={setPromotionType}>
              <SelectTrigger id="promotion-type" className="w-full">
                <SelectValue placeholder="اختر نوع العرض..." />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="percentage-bill">خصم نسبة على الفاتورة</SelectItem>
                <SelectItem value="fixed-product">خصم مبلغ ثابت على منتج معين</SelectItem>
                <SelectItem value="bogo">اشترِ X واحصل على Y مجاناً</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Divider */}
          <div className="border-t border-gray-200 my-6"></div>

          {/* Dynamic Fields Based on Promotion Type */}
          <div className="space-y-6">
            <div className="flex items-center gap-2 mb-4">
              <div className="w-1 h-6 bg-[#5B21B6] rounded-full"></div>
              <h3 className="text-gray-900">تفاصيل العرض</h3>
            </div>
            {renderDynamicFields()}
          </div>

          {/* Additional Notes */}
          <div>
            <Label htmlFor="notes" className="text-gray-700 mb-2 block">
              ملاحظات إضافية (اختياري)
            </Label>
            <textarea
              id="notes"
              rows={3}
              placeholder="أضف أي ملاحظات أو شروط للعرض..."
              className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-[#5B21B6] focus:border-transparent resize-none"
            />
          </div>
        </div>

        {/* Modal Footer */}
        <div className="sticky bottom-0 bg-gray-50 border-t border-gray-200 px-8 py-6 rounded-b-2xl flex items-center justify-between gap-4">
          <div className="flex items-center gap-3">
            <Button
              onClick={() => handleSubmit(false)}
              className="bg-[#10B981] hover:bg-[#059669] text-white px-6"
            >
              حفظ وتفعيل العرض
            </Button>
            <Button
              onClick={() => handleSubmit(true)}
              variant="outline"
              className="border-[#5B21B6] text-[#5B21B6] hover:bg-[#5B21B6]/10"
            >
              حفظ كمسودة
            </Button>
          </div>
          <button
            onClick={onClose}
            className="text-gray-600 hover:text-gray-800 transition-colors"
          >
            إلغاء
          </button>
        </div>
      </div>
    </div>
  );
}

