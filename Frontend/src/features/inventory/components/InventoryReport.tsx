import { useState } from 'react';
import { Printer, Package, AlertTriangle, TrendingDown, Boxes } from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Card, CardContent } from '@/shared/components/ui/card';
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/shared/components/ui/table';
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from '@/shared/components/ui/select';

interface LowStockProduct {
  productName: string;
  currentQuantity: number;
  reorderPoint: number;
}

interface SlowMovingProduct {
  productName: string;
  currentQuantity: number;
  lastSaleDate: string;
}

export default function InventoryReport() {
  const [selectedBranch, setSelectedBranch] = useState('all');
  const [selectedCategory, setSelectedCategory] = useState('all');

  // Low stock products - products at or below reorder point
  const lowStockProducts: LowStockProduct[] = [
    {
      productName: 'زيت العافية - 1.8 لتر',
      currentQuantity: 15,
      reorderPoint: 20,
    },
    {
      productName: 'سكر السنبلة - 2 كجم',
      currentQuantity: 8,
      reorderPoint: 15,
    },
    {
      productName: 'معجون سيجنال - 125 مل',
      currentQuantity: 12,
      reorderPoint: 25,
    },
    {
      productName: 'صابون لوكس - 6 قطع',
      currentQuantity: 5,
      reorderPoint: 10,
    },
    {
      productName: 'مناديل فاين - 200 منديل',
      currentQuantity: 18,
      reorderPoint: 30,
    },
    {
      productName: 'شامبو بانتين - 400 مل',
      currentQuantity: 7,
      reorderPoint: 15,
    },
  ];

  // Slow-moving products - not sold in last 30 days
  const slowMovingProducts: SlowMovingProduct[] = [
    {
      productName: 'معطر جو - رائحة الفانيليا',
      currentQuantity: 45,
      lastSaleDate: '2024-09-28',
    },
    {
      productName: 'فرشاة أسنان - متوسطة',
      currentQuantity: 62,
      lastSaleDate: '2024-09-25',
    },
    {
      productName: 'ورق قصدير - 25 متر',
      currentQuantity: 38,
      lastSaleDate: '2024-09-20',
    },
    {
      productName: 'منظف زجاج - 500 مل',
      currentQuantity: 28,
      lastSaleDate: '2024-09-15',
    },
    {
      productName: 'شموع - عبوة 10 قطع',
      currentQuantity: 51,
      lastSaleDate: '2024-09-12',
    },
    {
      productName: 'معقم يدين - 250 مل',
      currentQuantity: 33,
      lastSaleDate: '2024-09-08',
    },
    {
      productName: 'إسفنج تنظيف - 5 قطع',
      currentQuantity: 44,
      lastSaleDate: '2024-09-05',
    },
  ];

  // KPI calculations
  const totalInventoryValue = 458750.50; // Total value at cost
  const totalSKUs = 347; // Total number of different products
  const lowStockCount = lowStockProducts.length;

  const handlePrint = () => {
    window.print();
  };

  const formatCurrency = (value: number) => {
    return value.toLocaleString('en-US', {
      minimumFractionDigits: 2,
      maximumFractionDigits: 2,
    });
  };

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString('ar-SA', {
      year: 'numeric',
      month: 'long',
      day: 'numeric',
    });
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen">
      {/* Header */}
      <div className="mb-6 flex items-center justify-between">
        <div>
          <h1 className="text-[#5B21B6] mb-2">تقرير تحليل المخزون</h1>
          <p className="text-gray-600">
            تحليل شامل لمستويات المخزون والمنتجات التي تحتاج إلى إعادة طلب
          </p>
        </div>
        <Button
          onClick={handlePrint}
          className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white gap-2"
        >
          <Printer className="w-5 h-5" />
          طباعة التقرير
        </Button>
      </div>

      {/* Filter Bar */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-6">
          <div className="grid grid-cols-1 md:grid-cols-4 gap-4">
            {/* Branch Filter */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">فلترة حسب الفرع</label>
              <Select value={selectedBranch} onValueChange={setSelectedBranch}>
                <SelectTrigger>
                  <SelectValue />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="all">جميع الفروع</SelectItem>
                  <SelectItem value="main">الفرع الرئيسي</SelectItem>
                  <SelectItem value="olaya">فرع العليا</SelectItem>
                  <SelectItem value="jeddah">فرع جدة</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Category Filter */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">فلترة حسب فئة المنتج</label>
              <Select value={selectedCategory} onValueChange={setSelectedCategory}>
                <SelectTrigger>
                  <SelectValue />
                </SelectTrigger>
                <SelectContent>
                  <SelectItem value="all">جميع الفئات</SelectItem>
                  <SelectItem value="food">مواد غذائية</SelectItem>
                  <SelectItem value="beverages">مشروبات</SelectItem>
                  <SelectItem value="cleaning">مواد تنظيف</SelectItem>
                  <SelectItem value="personal-care">عناية شخصية</SelectItem>
                  <SelectItem value="household">أدوات منزلية</SelectItem>
                </SelectContent>
              </Select>
            </div>

            {/* Apply Button */}
            <div className="flex items-end">
              <Button className="bg-[#10B981] hover:bg-[#059669] text-white w-full">
                تطبيق الفلتر
              </Button>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* KPI Cards - Vibrant Style */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        {/* Card 1 - Total Inventory Value - Purple/Indigo */}
        <Card className="bg-gradient-to-br from-indigo-500 to-purple-600 border-0 shadow-lg hover:shadow-xl transition-shadow">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">القيمة الإجمالية للمخزون</p>
                <h3 className="mb-1 text-white">{formatCurrency(totalInventoryValue)} ر.س</h3>
                <p className="text-xs opacity-80">بسعر التكلفة</p>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Boxes className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 2 - Total SKUs - Teal */}
        <Card className="bg-gradient-to-br from-teal-400 to-teal-500 border-0 shadow-lg hover:shadow-xl transition-shadow">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">عدد المنتجات المختلفة</p>
                <h3 className="mb-1 text-white">{totalSKUs.toLocaleString('en-US')} SKU</h3>
                <p className="text-xs opacity-80">في النظام</p>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <Package className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>

        {/* Card 3 - Low Stock Alert - Red */}
        <Card className="bg-gradient-to-br from-red-500 to-red-600 border-0 shadow-lg hover:shadow-xl transition-shadow animate-pulse">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div className="text-white">
                <p className="text-sm opacity-90 mb-2">منتجات تحت حد الطلب</p>
                <h3 className="mb-1 text-white">{lowStockCount} منتج</h3>
                <p className="text-xs opacity-80">⚠️ يحتاج إعادة طلب عاجل</p>
              </div>
              <div className="bg-white/20 p-3 rounded-lg">
                <AlertTriangle className="w-6 h-6 text-white" />
              </div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Low Stock Products Table */}
      <Card className="border-none shadow-md overflow-hidden mb-6">
        <div className="p-6 bg-gradient-to-l from-red-50 to-orange-50 border-b border-red-100">
          <div className="flex items-center gap-3">
            <div className="bg-red-100 p-2 rounded-lg">
              <AlertTriangle className="w-6 h-6 text-red-600" />
            </div>
            <div>
              <h2 className="text-gray-900">⚠️ المنتجات التي وصلت أو تجاوزت حد الطلب</h2>
              <p className="text-sm text-gray-600 mt-1">
                هذه المنتجات تحتاج إلى إعادة طلب فوري لتجنب نفاذ المخزون
              </p>
            </div>
          </div>
        </div>
        <Table>
          <TableHeader>
            <TableRow className="bg-gradient-to-l from-red-500 to-red-600 hover:bg-gradient-to-l hover:from-red-500 hover:to-red-600">
              <TableHead className="text-white text-right">المنتج</TableHead>
              <TableHead className="text-white text-right">الكمية الحالية</TableHead>
              <TableHead className="text-white text-right">حد الطلب</TableHead>
              <TableHead className="text-white text-right">الحالة</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {lowStockProducts.map((product, index) => (
              <TableRow
                key={index}
                className={index % 2 === 0 ? 'bg-white hover:bg-red-50' : 'bg-red-50/30 hover:bg-red-50'}
              >
                <TableCell className="text-gray-900">{product.productName}</TableCell>
                <TableCell>
                  <span className="text-red-600 font-semibold">
                    {product.currentQuantity.toLocaleString('en-US')}
                  </span>
                </TableCell>
                <TableCell className="text-gray-700">
                  {product.reorderPoint.toLocaleString('en-US')}
                </TableCell>
                <TableCell>
                  <span className="inline-flex items-center px-3 py-1 rounded-full text-xs bg-red-100 text-red-700 gap-1 font-medium">
                    <AlertTriangle className="w-3 h-3" />
                    تحت حد الطلب
                  </span>
                </TableCell>
              </TableRow>
            ))}
          </TableBody>
        </Table>
      </Card>

      {/* Slow-Moving Products Table */}
      <Card className="border-none shadow-md overflow-hidden">
        <div className="p-6 bg-gradient-to-l from-purple-50 to-indigo-50 border-b border-purple-100">
          <div className="flex items-center gap-3">
            <div className="bg-purple-100 p-2 rounded-lg">
              <TrendingDown className="w-6 h-6 text-purple-600" />
            </div>
            <div>
              <h2 className="text-gray-900">📉 المنتجات الراكدة (لم يتم بيعها آخر 30 يوماً)</h2>
              <p className="text-sm text-gray-600 mt-1">
                منتجات لم تسجل أي مبيعات خلال الشهر الماضي - قد تحتاج إلى عروض ترويجية
              </p>
            </div>
          </div>
        </div>
        <Table>
          <TableHeader>
            <TableRow className="bg-gradient-to-l from-purple-500 to-purple-600 hover:bg-gradient-to-l hover:from-purple-500 hover:to-purple-600">
              <TableHead className="text-white text-right">المنتج</TableHead>
              <TableHead className="text-white text-right">الكمية الحالية</TableHead>
              <TableHead className="text-white text-right">آخر تاريخ بيع</TableHead>
              <TableHead className="text-white text-right">عدد الأيام</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {slowMovingProducts.map((product, index) => {
              const daysSinceLastSale = Math.floor(
                (new Date().getTime() - new Date(product.lastSaleDate).getTime()) /
                  (1000 * 60 * 60 * 24)
              );
              return (
                <TableRow
                  key={index}
                  className={index % 2 === 0 ? 'bg-white hover:bg-purple-50' : 'bg-gray-50/50 hover:bg-purple-50'}
                >
                  <TableCell className="text-gray-900">{product.productName}</TableCell>
                  <TableCell className="text-gray-700">
                    {product.currentQuantity.toLocaleString('en-US')}
                  </TableCell>
                  <TableCell className="text-gray-700">
                    {formatDate(product.lastSaleDate)}
                  </TableCell>
                  <TableCell>
                    <span className="inline-flex items-center px-3 py-1 rounded-full text-xs bg-purple-100 text-purple-700 font-medium">
                      {daysSinceLastSale.toLocaleString('en-US')} يوم
                    </span>
                  </TableCell>
                </TableRow>
              );
            })}
          </TableBody>
        </Table>
      </Card>

      {/* Action Recommendations */}
      <Card className="border-none shadow-md bg-gradient-to-br from-blue-50 to-cyan-50 mt-6">
        <CardContent className="p-6">
          <div className="flex items-start gap-4">
            <div className="w-12 h-12 rounded-full bg-[#5B21B6]/10 flex items-center justify-center flex-shrink-0">
              <Package className="w-6 h-6 text-[#5B21B6]" />
            </div>
            <div>
              <h3 className="text-gray-900 mb-2">💡 توصيات لتحسين المخزون</h3>
              <p className="text-gray-600 leading-relaxed mb-3">
                لتحسين إدارة المخزون، يُنصح بإعادة طلب المنتجات التي تحت حد الطلب فوراً، 
                وتفعيل عروض ترويجية للمنتجات الراكدة لتسريع دورانها.
              </p>
              <div className="grid grid-cols-1 md:grid-cols-3 gap-3 mt-4">
                <div className="flex items-center gap-2 text-sm text-gray-700">
                  <div className="w-2 h-2 rounded-full bg-red-500" />
                  <span>{lowStockCount} منتجات تحتاج طلب فوري</span>
                </div>
                <div className="flex items-center gap-2 text-sm text-gray-700">
                  <div className="w-2 h-2 rounded-full bg-purple-500" />
                  <span>{slowMovingProducts.length} منتجات راكدة</span>
                </div>
                <div className="flex items-center gap-2 text-sm text-gray-700">
                  <div className="w-2 h-2 rounded-full bg-[#10B981]" />
                  <span>القيمة الإجمالية: {formatCurrency(totalInventoryValue)} ر.س</span>
                </div>
              </div>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Footer Info */}
      <div className="mt-6 text-sm text-gray-600 text-center">
        <p>
          تم إنشاء التقرير في{' '}
          {new Date().toLocaleDateString('ar-SA', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
          })}{' '}
          - الساعة{' '}
          {new Date().toLocaleTimeString('ar-SA', {
            hour: '2-digit',
            minute: '2-digit',
          })}
        </p>
      </div>
    </div>
  );
}

