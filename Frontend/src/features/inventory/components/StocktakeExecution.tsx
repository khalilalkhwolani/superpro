import { useState } from 'react';
import { Search, Minus, Plus, Check, Pause, CheckCircle2, AlertCircle, Package, ArrowRight } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Progress } from '@/shared/components/ui/progress';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';
import { ImageWithFallback } from '@/shared/components/ui/ImageWithFallback';

interface StocktakeProduct {
  id: string;
  name: string;
  barcode: string;
  image: string;
  systemQuantity: number;
  physicalCount: number | null;
  category: string;
}

interface StocktakeExecutionProps {
  stocktakeName?: string;
  onPause?: () => void;
  onFinish?: () => void;
  onBack?: () => void;
}

export default function StocktakeExecution({
  stocktakeName = 'جرد نهاية العام 2025',
  onPause,
  onFinish,
  onBack
}: StocktakeExecutionProps) {
  const [searchQuery, setSearchQuery] = useState('');
  const [filterStatus, setFilterStatus] = useState('all');

  // Sample data
  const [products, setProducts] = useState<StocktakeProduct[]>([
    {
      id: '1',
      name: 'حليب نادك كامل الدسم 1 لتر',
      barcode: '6281007080014',
      image: 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=100&h=100&fit=crop',
      systemQuantity: 48,
      physicalCount: 45,
      category: 'ألبان ومنتجاتها',
    },
    {
      id: '2',
      name: 'عصير المراعي برتقال 1 لتر',
      barcode: '6281007001410',
      image: 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=100&h=100&fit=crop',
      systemQuantity: 36,
      physicalCount: 40,
      category: 'عصائر ومشروبات',
    },
    {
      id: '3',
      name: 'رز بسمتي هندي 5 كجم',
      barcode: '6281007012345',
      image: 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=100&h=100&fit=crop',
      systemQuantity: 24,
      physicalCount: null,
      category: 'بقوليات وحبوب',
    },
    {
      id: '4',
      name: 'زيت زيتون بكر ممتاز 500 مل',
      barcode: '6281007056789',
      image: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=100&h=100&fit=crop',
      systemQuantity: 18,
      physicalCount: 18,
      category: 'زيوت وتوابل',
    },
    {
      id: '5',
      name: 'شاي ليبتون 100 كيس',
      barcode: '6281007098765',
      image: 'https://images.unsplash.com/photo-1564890369478-c89ca6d9cde9?w=100&h=100&fit=crop',
      systemQuantity: 30,
      physicalCount: 28,
      category: 'مشروبات ساخنة',
    },
    {
      id: '6',
      name: 'معكرونة باستا 500 جم',
      barcode: '6281007054321',
      image: 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=100&h=100&fit=crop',
      systemQuantity: 60,
      physicalCount: null,
      category: 'معكرونة',
    },
    {
      id: '7',
      name: 'تونة قودي بالزيت النباتي 3 علب',
      barcode: '6281007067890',
      image: 'https://images.unsplash.com/photo-1580217593608-61931cefc821?w=100&h=100&fit=crop',
      systemQuantity: 42,
      physicalCount: 45,
      category: 'معلبات',
    },
    {
      id: '8',
      name: 'سكر أبيض ناعم 2 كجم',
      barcode: '6281007023456',
      image: 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=100&h=100&fit=crop',
      systemQuantity: 50,
      physicalCount: null,
      category: 'سكريات',
    },
    {
      id: '9',
      name: 'قهوة عربية 250 جم',
      barcode: '6281007034567',
      image: 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=100&h=100&fit=crop',
      systemQuantity: 25,
      physicalCount: 22,
      category: 'مشروبات ساخنة',
    },
    {
      id: '10',
      name: 'حفاضات بامبرز مقاس 4',
      barcode: '6281007045678',
      image: 'https://images.unsplash.com/photo-1584308972272-9e4e7685e80f?w=100&h=100&fit=crop',
      systemQuantity: 15,
      physicalCount: null,
      category: 'منتجات الأطفال',
    },
  ]);

  // Calculate statistics
  const totalProducts = products.length;
  const countedProducts = products.filter(p => p.physicalCount !== null).length;
  const progressPercentage = Math.round((countedProducts / totalProducts) * 100);

  // Calculate variance
  const calculateVariance = (product: StocktakeProduct) => {
    if (product.physicalCount === null) return null;
    return product.physicalCount - product.systemQuantity;
  };

  // Update physical count
  const updatePhysicalCount = (productId: string, count: number | null) => {
    setProducts(prev =>
      prev.map(p => (p.id === productId ? { ...p, physicalCount: count } : p))
    );
  };

  // Increment/Decrement handlers
  const incrementCount = (product: StocktakeProduct) => {
    const currentCount = product.physicalCount ?? 0;
    updatePhysicalCount(product.id, currentCount + 1);
  };

  const decrementCount = (product: StocktakeProduct) => {
    const currentCount = product.physicalCount ?? 0;
    if (currentCount > 0) {
      updatePhysicalCount(product.id, currentCount - 1);
    }
  };

  // Filter products
  const filteredProducts = products.filter((product) => {
    const matchesSearch = 
      product.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
      product.barcode.includes(searchQuery);
    
    const matchesFilter =
      filterStatus === 'all' ||
      (filterStatus === 'counted' && product.physicalCount !== null) ||
      (filterStatus === 'uncounted' && product.physicalCount === null);

    return matchesSearch && matchesFilter;
  });

  // Handle finish
  const handleFinish = () => {
    const uncountedCount = products.filter(p => p.physicalCount === null).length;
    
    if (uncountedCount > 0) {
      const confirmed = window.confirm(
        `هناك ${uncountedCount} منتج لم يتم عده بعد.\n\nهل تريد إنهاء الجرد على أي حال؟`
      );
      if (!confirmed) return;
    }

    alert('✅ تم إنهاء عملية الجرد بنجاح!\n\nجاري تحليل الفروقات وإعداد التقرير...');
    onFinish?.();
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="mb-6">
        <div className="flex items-center justify-between mb-4">
          <div>
            <h1 className="text-[#5B21B6] mb-2">تنفيذ الجرد: {stocktakeName}</h1>
            <p className="text-gray-600">قم بإدخال الكميات الفعلية للمنتجات في المخزون</p>
          </div>
          <div className="flex items-center gap-3">
            {onBack && (
              <Button
                onClick={onBack}
                variant="outline"
                className="border-gray-300 text-gray-700 hover:bg-gray-50"
              >
                <ArrowRight className="w-4 h-4 ml-2" />
                رجوع
              </Button>
            )}
            <Button
              onClick={() => {
                alert('⏸️ تم إيقاف الجرد مؤقتاً. يمكنك المتابعة لاحقاً.');
                onPause?.();
              }}
              variant="outline"
              className="border-[#F59E0B] text-[#F59E0B] hover:bg-[#F59E0B] hover:text-white"
            >
              <Pause className="w-4 h-4 ml-2" />
              إيقاف مؤقت
            </Button>
            <Button
              onClick={handleFinish}
              className="bg-[#10B981] hover:bg-[#059669] text-white"
            >
              <CheckCircle2 className="w-4 h-4 ml-2" />
              إنهاء وتقديم الجرد
            </Button>
          </div>
        </div>

        {/* Progress Bar */}
        <div className="bg-white rounded-xl p-5 shadow-sm border border-gray-200">
          <div className="flex items-center justify-between mb-3">
            <div className="flex items-center gap-3">
              <div className="w-10 h-10 rounded-lg bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center">
                <Package className="w-5 h-5 text-white" />
              </div>
              <div>
                <h3 className="font-semibold text-gray-900">التقدم في عملية الجرد</h3>
                <p className="text-sm text-gray-600">
                  تم عد {countedProducts} من أصل {totalProducts} منتج
                </p>
              </div>
            </div>
            <div className="text-left">
              <div className="text-3xl font-bold text-[#5B21B6]">{progressPercentage}%</div>
              <div className="text-sm text-gray-600">مكتمل</div>
            </div>
          </div>
          <Progress value={progressPercentage} className="h-3" />
        </div>
      </div>

      {/* Search and Filters */}
      <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        {/* Search */}
        <div className="relative">
          <Search className="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
          <Input
            type="text"
            placeholder="ابحث بالاسم أو الباركود..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="pr-12 bg-white h-12 rounded-xl border-gray-200"
          />
        </div>

        {/* Filter */}
        <Select value={filterStatus} onValueChange={setFilterStatus}>
          <SelectTrigger className="bg-white h-12 rounded-xl border-gray-200">
            <SelectValue placeholder="فلترة المنتجات" />
          </SelectTrigger>
          <SelectContent>
            <SelectItem value="all">جميع المنتجات ({totalProducts})</SelectItem>
            <SelectItem value="counted">المنتجات المعدودة ({countedProducts})</SelectItem>
            <SelectItem value="uncounted">المنتجات غير المعدودة ({totalProducts - countedProducts})</SelectItem>
          </SelectContent>
        </Select>
      </div>

      {/* Products Table */}
      <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <div className="overflow-x-auto">
          <table className="w-full">
            <thead>
              <tr className="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                <th className="text-right p-4 text-gray-700 font-semibold">المنتج</th>
                <th className="text-right p-4 text-gray-700 font-semibold">الباركود</th>
                <th className="text-center p-4 text-gray-700 font-semibold">الكمية بالنظام</th>
                <th className="text-center p-4 text-gray-700 font-semibold w-64">الكمية الفعلية</th>
                <th className="text-center p-4 text-gray-700 font-semibold">الفرق</th>
                <th className="text-center p-4 text-gray-700 font-semibold">الحالة</th>
              </tr>
            </thead>
            <tbody>
              {filteredProducts.length > 0 ? (
                filteredProducts.map((product) => {
                  const variance = calculateVariance(product);
                  const isCounted = product.physicalCount !== null;

                  return (
                    <tr
                      key={product.id}
                      className="border-b border-gray-100 hover:bg-gradient-to-r hover:from-purple-50/30 hover:to-transparent transition-colors"
                    >
                      {/* Product Name & Image */}
                      <td className="p-4">
                        <div className="flex items-center gap-3">
                          <div className="w-12 h-12 rounded-lg overflow-hidden border border-gray-200 flex-shrink-0">
                            <ImageWithFallback
                              src={product.image}
                              alt={product.name}
                              className="w-full h-full object-cover"
                            />
                          </div>
                          <div>
                            <p className="font-semibold text-gray-900">{product.name}</p>
                            <p className="text-sm text-gray-500">{product.category}</p>
                          </div>
                        </div>
                      </td>

                      {/* Barcode */}
                      <td className="p-4 text-gray-600 font-mono text-sm">
                        {product.barcode}
                      </td>

                      {/* System Quantity */}
                      <td className="p-4 text-center">
                        <div className="inline-flex items-center justify-center px-4 py-2 bg-gray-100 rounded-lg">
                          <span className="font-bold text-gray-900">{product.systemQuantity}</span>
                        </div>
                      </td>

                      {/* Physical Count Input */}
                      <td className="p-4">
                        <div className="flex items-center justify-center gap-2">
                          <Button
                            onClick={() => decrementCount(product)}
                            size="sm"
                            variant="outline"
                            className="h-10 w-10 p-0 rounded-lg border-2 border-gray-300 hover:border-red-400 hover:bg-red-50"
                            disabled={!product.physicalCount || product.physicalCount <= 0}
                          >
                            <Minus className="w-4 h-4 text-gray-700" />
                          </Button>

                          <Input
                            type="number"
                            value={product.physicalCount ?? ''}
                            onChange={(e) => {
                              const value = e.target.value === '' ? null : parseInt(e.target.value);
                              if (value === null || value >= 0) {
                                updatePhysicalCount(product.id, value);
                              }
                            }}
                            className="h-12 w-24 text-center text-xl font-bold border-2 border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20"
                            placeholder="0"
                            min="0"
                          />

                          <Button
                            onClick={() => incrementCount(product)}
                            size="sm"
                            variant="outline"
                            className="h-10 w-10 p-0 rounded-lg border-2 border-gray-300 hover:border-green-400 hover:bg-green-50"
                          >
                            <Plus className="w-4 h-4 text-gray-700" />
                          </Button>
                        </div>
                      </td>

                      {/* Variance */}
                      <td className="p-4 text-center">
                        {variance === null ? (
                          <span className="text-gray-400">-</span>
                        ) : variance === 0 ? (
                          <Badge className="bg-gray-100 text-gray-700 hover:bg-gray-100">
                            متوازن
                          </Badge>
                        ) : variance > 0 ? (
                          <div className="flex items-center justify-center gap-1">
                            <Badge className="bg-[#10B981] text-white hover:bg-[#10B981]">
                              فائض +{variance}
                            </Badge>
                          </div>
                        ) : (
                          <div className="flex items-center justify-center gap-1">
                            <Badge className="bg-red-500 text-white hover:bg-red-500">
                              عجز {variance}
                            </Badge>
                          </div>
                        )}
                      </td>

                      {/* Status */}
                      <td className="p-4 text-center">
                        {isCounted ? (
                          <div className="inline-flex items-center gap-2 px-3 py-1.5 bg-green-50 text-green-700 rounded-lg">
                            <Check className="w-4 h-4" />
                            <span className="text-sm font-semibold">تم العد</span>
                          </div>
                        ) : (
                          <div className="inline-flex items-center gap-2 px-3 py-1.5 bg-orange-50 text-orange-700 rounded-lg">
                            <AlertCircle className="w-4 h-4" />
                            <span className="text-sm font-semibold">لم يتم العد</span>
                          </div>
                        )}
                      </td>
                    </tr>
                  );
                })
              ) : (
                <tr>
                  <td colSpan={6} className="text-center py-12">
                    <div className="flex flex-col items-center justify-center text-gray-400">
                      <Search className="w-12 h-12 mb-3 opacity-50" />
                      <p className="text-gray-500">لا توجد منتجات مطابقة للبحث</p>
                      <p className="text-sm text-gray-400 mt-1">جرب تغيير معايير البحث أو الفلتر</p>
                    </div>
                  </td>
                </tr>
              )}
            </tbody>
          </table>
        </div>
      </div>

      {/* Footer Summary */}
      {filteredProducts.length > 0 && (
        <div className="mt-6 bg-gradient-to-r from-purple-50 to-blue-50 rounded-xl p-5 border border-purple-200">
          <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div className="text-center">
              <div className="text-2xl font-bold text-[#5B21B6]">{totalProducts}</div>
              <div className="text-sm text-gray-600">إجمالي المنتجات</div>
            </div>
            <div className="text-center">
              <div className="text-2xl font-bold text-[#10B981]">{countedProducts}</div>
              <div className="text-sm text-gray-600">تم العد</div>
            </div>
            <div className="text-center">
              <div className="text-2xl font-bold text-[#F59E0B]">{totalProducts - countedProducts}</div>
              <div className="text-sm text-gray-600">لم يتم العد</div>
            </div>
            <div className="text-center">
              <div className="text-2xl font-bold text-[#5B21B6]">{progressPercentage}%</div>
              <div className="text-sm text-gray-600">نسبة الإنجاز</div>
            </div>
          </div>
        </div>
      )}
    </div>
  );
}

