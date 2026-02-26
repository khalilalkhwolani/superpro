import { useState } from 'react';
import { X, ClipboardList, Users, Package } from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { RadioGroup, RadioGroupItem } from '@/shared/components/ui/radio-group';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';
import {
  Dialog,
  DialogContent,
  DialogDescription,
  DialogFooter,
  DialogHeader,
  DialogTitle,
} from '@/shared/components/ui/dialog';

interface StartStocktakeModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export default function StartStocktakeModal({ isOpen, onClose }: StartStocktakeModalProps) {
  const [stocktakeName, setStocktakeName] = useState('');
  const [scope, setScope] = useState<'full' | 'category' | 'specific'>('full');
  const [selectedCategory, setSelectedCategory] = useState('');
  const [selectedProducts, setSelectedProducts] = useState<string[]>([]);
  const [selectedEmployees, setSelectedEmployees] = useState<string[]>([]);

  // Sample data
  const categories = [
    'مشروبات غازية',
    'عصائر ومشروبات',
    'ألبان ومنتجاتها',
    'معلبات',
    'منتجات المخبز',
    'خضروات وفواكه',
    'لحوم وأسماك',
    'حلويات ومقرمشات',
    'منتجات العناية الشخصية',
    'منظفات ومطهرات',
  ];

  const employees = [
    'أحمد المصري',
    'فاطمة السعيد',
    'محمد عبدالله',
    'سارة الأحمد',
    'خالد السعيد',
    'نورة العتيبي',
  ];

  const products = [
    'حليب نادك كامل الدسم 1 لتر',
    'عصير المراعي برتقال 1 لتر',
    'زيت زيتون 500 مل',
    'رز بسمتي هندي 5 كجم',
    'سكر أبيض 2 كجم',
    'شاي ليبتون 100 كيس',
    'قهوة عربية 250 جم',
    'معكرونة باستا 500 جم',
    'تونة قودي 3 علب',
    'حفاضات بامبرز مقاس 4',
  ];

  const handleStartStocktake = () => {
    // Validation
    if (!stocktakeName.trim()) {
      alert('الرجاء إدخال اسم/مرجع الجرد');
      return;
    }

    if (scope === 'category' && !selectedCategory) {
      alert('الرجاء اختيار القسم');
      return;
    }

    if (scope === 'specific' && selectedProducts.length === 0) {
      alert('الرجاء اختيار منتج واحد على الأقل');
      return;
    }

    if (selectedEmployees.length === 0) {
      alert('الرجاء اختيار موظف واحد على الأقل');
      return;
    }

    // Success
    const scopeText = 
      scope === 'full' ? 'المخزون بالكامل' :
      scope === 'category' ? `قسم: ${selectedCategory}` :
      `${selectedProducts.length} منتج محدد`;

    alert(
      `✅ تم بدء عملية الجرد بنجاح!\n\n` +
      `الاسم/المرجع: ${stocktakeName}\n` +
      `النطاق: ${scopeText}\n` +
      `الموظفون: ${selectedEmployees.join(', ')}`
    );

    // Reset and close
    handleReset();
    onClose();
  };

  const handleReset = () => {
    setStocktakeName('');
    setScope('full');
    setSelectedCategory('');
    setSelectedProducts([]);
    setSelectedEmployees([]);
  };

  const handleClose = () => {
    handleReset();
    onClose();
  };

  const toggleEmployee = (employee: string) => {
    setSelectedEmployees(prev =>
      prev.includes(employee)
        ? prev.filter(e => e !== employee)
        : [...prev, employee]
    );
  };

  const toggleProduct = (product: string) => {
    setSelectedProducts(prev =>
      prev.includes(product)
        ? prev.filter(p => p !== product)
        : [...prev, product]
    );
  };

  return (
    <Dialog open={isOpen} onOpenChange={handleClose}>
      <DialogContent className="max-w-2xl max-h-[90vh] overflow-y-auto" dir="rtl">
        <DialogHeader>
          <DialogTitle className="text-2xl text-[#5B21B6] flex items-center gap-2">
            <ClipboardList className="w-6 h-6" />
            بدء عملية جرد جديدة
          </DialogTitle>
          <DialogDescription className="text-gray-600">
            الرجاء تحديد نطاق عملية الجرد وتعيين الموظفين المسؤولين
          </DialogDescription>
        </DialogHeader>

        <div className="space-y-6 py-4">
          {/* Stocktake Name/Reference */}
          <div className="space-y-2">
            <Label htmlFor="stocktakeName" className="text-gray-900 font-semibold">
              اسم/مرجع الجرد <span className="text-red-500">*</span>
            </Label>
            <Input
              id="stocktakeName"
              type="text"
              placeholder="مثال: جرد نهاية العام 2025"
              value={stocktakeName}
              onChange={(e) => setStocktakeName(e.target.value)}
              className="h-11"
              required
            />
          </div>

          {/* Scope Selection */}
          <div className="space-y-3">
            <Label className="text-gray-900 font-semibold">
              نطاق الجرد <span className="text-red-500">*</span>
            </Label>
            <RadioGroup value={scope} onValueChange={(value: any) => setScope(value)}>
              {/* Full Inventory */}
              <div className="flex items-center space-x-2 space-x-reverse p-4 border border-gray-200 rounded-lg hover:bg-purple-50/50 transition-colors cursor-pointer">
                <RadioGroupItem value="full" id="scope-full" className="text-[#5B21B6]" />
                <Label
                  htmlFor="scope-full"
                  className="flex-1 cursor-pointer flex items-center gap-3"
                >
                  <div className="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center">
                    <Package className="w-5 h-5 text-[#5B21B6]" />
                  </div>
                  <div>
                    <p className="font-semibold text-gray-900">جرد المخزون بالكامل</p>
                    <p className="text-sm text-gray-600">جرد شامل لجميع المنتجات في المخزون</p>
                  </div>
                </Label>
              </div>

              {/* Specific Category */}
              <div className="flex items-center space-x-2 space-x-reverse p-4 border border-gray-200 rounded-lg hover:bg-purple-50/50 transition-colors cursor-pointer">
                <RadioGroupItem value="category" id="scope-category" className="text-[#5B21B6]" />
                <Label
                  htmlFor="scope-category"
                  className="flex-1 cursor-pointer flex items-center gap-3"
                >
                  <div className="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <ClipboardList className="w-5 h-5 text-blue-600" />
                  </div>
                  <div>
                    <p className="font-semibold text-gray-900">جرد قسم معين</p>
                    <p className="text-sm text-gray-600">جرد منتجات قسم أو فئة محددة</p>
                  </div>
                </Label>
              </div>

              {/* Specific Products */}
              <div className="flex items-center space-x-2 space-x-reverse p-4 border border-gray-200 rounded-lg hover:bg-purple-50/50 transition-colors cursor-pointer">
                <RadioGroupItem value="specific" id="scope-specific" className="text-[#5B21B6]" />
                <Label
                  htmlFor="scope-specific"
                  className="flex-1 cursor-pointer flex items-center gap-3"
                >
                  <div className="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center">
                    <Package className="w-5 h-5 text-green-600" />
                  </div>
                  <div>
                    <p className="font-semibold text-gray-900">جرد منتجات محددة</p>
                    <p className="text-sm text-gray-600">اختيار منتجات معينة للجرد</p>
                  </div>
                </Label>
              </div>
            </RadioGroup>
          </div>

          {/* Conditional: Category Selection */}
          {scope === 'category' && (
            <div className="space-y-2 animate-in fade-in slide-in-from-top-2 duration-300">
              <Label htmlFor="category" className="text-gray-900 font-semibold">
                اختر القسم <span className="text-red-500">*</span>
              </Label>
              <Select value={selectedCategory} onValueChange={setSelectedCategory}>
                <SelectTrigger id="category" className="h-11">
                  <SelectValue placeholder="اختر قسم المنتجات..." />
                </SelectTrigger>
                <SelectContent>
                  {categories.map((category) => (
                    <SelectItem key={category} value={category}>
                      {category}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>
          )}

          {/* Conditional: Specific Products Selection */}
          {scope === 'specific' && (
            <div className="space-y-2 animate-in fade-in slide-in-from-top-2 duration-300">
              <Label className="text-gray-900 font-semibold">
                ابحث وأضف المنتجات <span className="text-red-500">*</span>
              </Label>
              <div className="border border-gray-200 rounded-lg p-3 max-h-48 overflow-y-auto space-y-2">
                {products.map((product) => (
                  <div
                    key={product}
                    onClick={() => toggleProduct(product)}
                    className={`p-3 rounded-lg border cursor-pointer transition-all ${
                      selectedProducts.includes(product)
                        ? 'border-[#5B21B6] bg-purple-50'
                        : 'border-gray-200 hover:border-purple-300 hover:bg-purple-50/50'
                    }`}
                  >
                    <div className="flex items-center gap-3">
                      <div
                        className={`w-5 h-5 rounded border-2 flex items-center justify-center ${
                          selectedProducts.includes(product)
                            ? 'border-[#5B21B6] bg-[#5B21B6]'
                            : 'border-gray-300'
                        }`}
                      >
                        {selectedProducts.includes(product) && (
                          <svg
                            className="w-3 h-3 text-white"
                            fill="none"
                            strokeLinecap="round"
                            strokeLinejoin="round"
                            strokeWidth="2"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                          >
                            <path d="M5 13l4 4L19 7"></path>
                          </svg>
                        )}
                      </div>
                      <span className="text-sm text-gray-900">{product}</span>
                    </div>
                  </div>
                ))}
              </div>
              {selectedProducts.length > 0 && (
                <p className="text-sm text-[#5B21B6]">
                  تم اختيار {selectedProducts.length} منتج
                </p>
              )}
            </div>
          )}

          {/* Assigned Employees */}
          <div className="space-y-2">
            <Label className="text-gray-900 font-semibold flex items-center gap-2">
              <Users className="w-4 h-4" />
              الموظفون المسؤولون <span className="text-red-500">*</span>
            </Label>
            <div className="border border-gray-200 rounded-lg p-3 max-h-48 overflow-y-auto space-y-2">
              {employees.map((employee) => (
                <div
                  key={employee}
                  onClick={() => toggleEmployee(employee)}
                  className={`p-3 rounded-lg border cursor-pointer transition-all ${
                    selectedEmployees.includes(employee)
                      ? 'border-[#5B21B6] bg-purple-50'
                      : 'border-gray-200 hover:border-purple-300 hover:bg-purple-50/50'
                  }`}
                >
                  <div className="flex items-center gap-3">
                    <div
                      className={`w-5 h-5 rounded border-2 flex items-center justify-center ${
                        selectedEmployees.includes(employee)
                          ? 'border-[#5B21B6] bg-[#5B21B6]'
                          : 'border-gray-300'
                      }`}
                    >
                      {selectedEmployees.includes(employee) && (
                        <svg
                          className="w-3 h-3 text-white"
                          fill="none"
                          strokeLinecap="round"
                          strokeLinejoin="round"
                          strokeWidth="2"
                          viewBox="0 0 24 24"
                          stroke="currentColor"
                        >
                          <path d="M5 13l4 4L19 7"></path>
                        </svg>
                      )}
                    </div>
                    <span className="text-sm text-gray-900">{employee}</span>
                  </div>
                </div>
              ))}
            </div>
            {selectedEmployees.length > 0 && (
              <p className="text-sm text-[#5B21B6]">
                تم اختيار {selectedEmployees.length} موظف
              </p>
            )}
          </div>

          {/* Summary Box */}
          {stocktakeName && (
            <div className="bg-gradient-to-r from-purple-50 to-blue-50 rounded-lg p-4 border border-purple-200 animate-in fade-in slide-in-from-top-2 duration-300">
              <h4 className="font-semibold text-gray-900 mb-2 flex items-center gap-2">
                <ClipboardList className="w-4 h-4 text-[#5B21B6]" />
                ملخص عملية الجرد:
              </h4>
              <div className="space-y-1 text-sm text-gray-700">
                <p>
                  <span className="font-semibold">الاسم:</span> {stocktakeName}
                </p>
                <p>
                  <span className="font-semibold">النطاق:</span>{' '}
                  {scope === 'full' && 'المخزون بالكامل'}
                  {scope === 'category' && (selectedCategory ? `قسم: ${selectedCategory}` : 'قسم معين (لم يتم الاختيار)')}
                  {scope === 'specific' && (selectedProducts.length > 0 ? `${selectedProducts.length} منتج محدد` : 'منتجات محددة (لم يتم الاختيار)')}
                </p>
                <p>
                  <span className="font-semibold">الموظفون:</span>{' '}
                  {selectedEmployees.length > 0 ? selectedEmployees.join(', ') : 'لم يتم الاختيار'}
                </p>
              </div>
            </div>
          )}
        </div>

        <DialogFooter className="gap-2">
          <Button
            variant="outline"
            onClick={handleClose}
            className="border-gray-300 text-gray-700 hover:bg-gray-50"
          >
            إلغاء
          </Button>
          <Button
            onClick={handleStartStocktake}
            className="bg-gradient-to-r from-[#5B21B6] to-[#7C3AED] hover:from-[#4C1D95] hover:to-[#6D28D9] text-white"
          >
            <ClipboardList className="w-4 h-4 ml-2" />
            بدء الجرد الآن
          </Button>
        </DialogFooter>
      </DialogContent>
    </Dialog>
  );
}

