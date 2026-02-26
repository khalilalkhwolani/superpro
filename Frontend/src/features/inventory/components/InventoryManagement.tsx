import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Edit, Trash2, Package, AlertTriangle, XCircle, CheckCircle } from 'lucide-react';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Card, CardContent } from '@/shared/components/ui/card';
import AddProductModal from './AddProductModal';
import { ImageWithFallback } from '@/components/figma/ImageWithFallback';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton, FilterDropdown } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

interface Product {
  id: number;
  name: string;
  sku: string;
  category: string;
  price: number;
  quantity: number;
  status: 'متوفر' | 'مخزون منخفض' | 'نفد';
  image: string;
}

interface InventoryManagementProps {
  onEditProduct?: () => void;
}

export default function InventoryManagement({ onEditProduct }: InventoryManagementProps) {
  const { setConfig, resetConfig } = useSubHeader();
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [categoryFilter, setCategoryFilter] = useState('all');
  const [statusFilter, setStatusFilter] = useState('all');

  const products: Product[] = [
    { id: 1, name: 'حليب المراعي كامل الدسم', sku: 'ALM-00123', category: 'الألبان والمشروبات', price: 15.50, quantity: 150, status: 'متوفر', image: 'https://images.unsplash.com/photo-1576186726115-4d51596775d1?w=200' },
    { id: 2, name: 'أرز بسمتي - 5 كجم', sku: 'RIC-00245', category: 'حبوب ومعكرونة', price: 45.00, quantity: 75, status: 'متوفر', image: 'https://images.unsplash.com/photo-1719532520316-4cc0d8886ab7?w=200' },
    { id: 3, name: 'زيت الزيتون البكر 1 لتر', sku: 'OIL-00387', category: 'زيوت ودهون', price: 38.00, quantity: 45, status: 'متوفر', image: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=200' },
    { id: 4, name: 'دجاج مجمد 1 كجم', sku: 'CHK-00156', category: 'لحوم ودواجن', price: 22.00, quantity: 18, status: 'مخزون منخفض', image: 'https://images.unsplash.com/photo-1604503468506-a8da13d82791?w=200' },
    { id: 5, name: 'عصير برتقال طازج 1 لتر', sku: 'JUI-00298', category: 'الألبان والمشروبات', price: 7.00, quantity: 120, status: 'متوفر', image: 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=200' },
    { id: 6, name: 'بيض طازج - 30 حبة', sku: 'EGG-00421', category: 'الألبان والمشروبات', price: 24.00, quantity: 8, status: 'مخزون منخفض', image: 'https://images.unsplash.com/photo-1585355611444-06154f329e96?w=200' },
    { id: 7, name: 'خبز أبيض طازج', sku: 'BRD-00187', category: 'مخبوزات', price: 2.50, quantity: 0, status: 'نفد', image: 'https://images.unsplash.com/photo-1598373182308-3270495d2f58?w=200' },
    { id: 8, name: 'معجون طماطم 800 جم', sku: 'TOM-00334', category: 'معلبات', price: 8.00, quantity: 95, status: 'متوفر', image: 'https://images.unsplash.com/photo-1648822825892-ee88e97bdd34?w=200' },
    { id: 9, name: 'شاي ليبتون - 100 كيس', sku: 'TEA-00512', category: 'الألبان والمشروبات', price: 18.00, quantity: 5, status: 'مخزون منخفض', image: 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?w=200' },
    { id: 10, name: 'سكر أبيض - 2 كجم', sku: 'SUG-00678', category: 'حبوب ومعكرونة', price: 12.00, quantity: 140, status: 'متوفر', image: 'https://images.unsplash.com/photo-1719532520316-4cc0d8886ab7?w=200' },
  ];

  const filteredProducts = products.filter((product) => {
    const matchesSearch = product.name.includes(searchQuery) || product.sku.includes(searchQuery);
    const matchesCategory = categoryFilter === 'all' || product.category === categoryFilter;
    const matchesStatus = statusFilter === 'all' || product.status === statusFilter;
    return matchesSearch && matchesCategory && matchesStatus;
  });

  // Stats
  const availableCount = products.filter(p => p.status === 'متوفر').length;
  const lowStockCount = products.filter(p => p.status === 'مخزون منخفض').length;
  const outOfStockCount = products.filter(p => p.status === 'نفد').length;

  // ✅ SubHeader Configuration
  useEffect(() => {
    setConfig({
      title: 'إدارة المخزون',
      icon: '📦',
      description: `عرض وإدارة المنتجات - ${products.length} منتج`,
      visible: true,
      actions: (
        <>
          <SearchBar
            value={searchQuery}
            onChange={setSearchQuery}
            placeholder="🔍 ابحث بالاسم أو SKU..."
          />
          <FilterDropdown
            value={categoryFilter}
            onChange={setCategoryFilter}
            options={[
              { value: 'all', label: 'جميع الأقسام' },
              { value: 'الألبان والمشروبات', label: 'الألبان والمشروبات' },
              { value: 'حبوب ومعكرونة', label: 'حبوب ومعكرونة' },
              { value: 'زيوت ودهون', label: 'زيوت ودهون' },
              { value: 'لحوم ودواجن', label: 'لحوم ودواجن' },
              { value: 'مخبوزات', label: 'مخبوزات' },
              { value: 'معلبات', label: 'معلبات' },
            ]}
            placeholder="القسم"
            icon={false}
          />
          <FilterDropdown
            value={statusFilter}
            onChange={setStatusFilter}
            options={[
              { value: 'all', label: 'كل الحالات' },
              { value: 'متوفر', label: 'متوفر' },
              { value: 'مخزون منخفض', label: 'مخزون منخفض' },
              { value: 'نفد', label: 'نفد' },
            ]}
            placeholder="الحالة"
            icon={false}
          />
          <ActionButton
            label="منتج جديد"
            onClick={() => setIsModalOpen(true)}
            icon="plus"
            variant="success"
          />
        </>
      ),
    });

    return () => resetConfig();
  }, [searchQuery, categoryFilter, statusFilter, products.length]);

  const getStatusBadge = (status: Product['status']) => {
    const variants = {
      'متوفر': 'bg-green-100 text-green-700 border-green-200',
      'مخزون منخفض': 'bg-orange-100 text-orange-700 border-orange-200',
      'نفد': 'bg-red-100 text-red-700 border-red-200',
    };
    return <Badge className={variants[status]}>{status}</Badge>;
  };

  return (
    <div dir="rtl">
      {/* ✅ StatsCards - 3 بطاقات */}
      <div className="flex flex-wrap gap-4 mb-6">
        <StatsCard
          title="متوفر"
          value={availableCount.toString()}
          icon={CheckCircle}
          color="emerald"
        />
        <StatsCard
          title="مخزون منخفض"
          value={lowStockCount.toString()}
          icon={AlertTriangle}
          color="orange"
        />
        <StatsCard
          title="نفد المخزون"
          value={outOfStockCount.toString()}
          icon={XCircle}
          color="red"
        />
      </div>

      {/* ═══════════ Desktop Table ═══════════ */}
      <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50 border-b border-gray-200">
              <TableHead className="text-right text-gray-700 font-semibold py-4">المنتج</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">SKU</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">القسم</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold">السعر</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold">الكمية</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold">الحالة</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold w-24">إجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {filteredProducts.length === 0 ? (
              <TableRow>
                <TableCell colSpan={7}>
                  <EmptyState icon="package" title="لا توجد منتجات" message="جرب تغيير الفلاتر" />
                </TableCell>
              </TableRow>
            ) : (
              filteredProducts.map((product) => (
                <TableRow key={product.id} className="hover:bg-gray-50 transition-colors">
                  <TableCell className="py-3">
                    <div className="flex items-center gap-3">
                      <ImageWithFallback src={product.image} alt={product.name} className="w-12 h-12 rounded-lg object-cover shadow-sm" />
                      <span className="font-medium text-gray-900">{product.name}</span>
                    </div>
                  </TableCell>
                  <TableCell className="text-gray-600">{product.sku}</TableCell>
                  <TableCell className="text-gray-600">{product.category}</TableCell>
                  <TableCell className="text-center font-semibold text-gray-900">{product.price.toFixed(2)} ر.س</TableCell>
                  <TableCell className="text-center">
                    <span className={product.quantity <= 10 ? 'text-red-600 font-bold' : 'text-gray-900'}>
                      {product.quantity}
                    </span>
                  </TableCell>
                  <TableCell className="text-center">{getStatusBadge(product.status)}</TableCell>
                  <TableCell>
                    <div className="flex items-center justify-center gap-1">
                      <Button size="sm" variant="ghost" onClick={onEditProduct} className="text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0">
                        <Edit className="w-4 h-4" />
                      </Button>
                      <Button size="sm" variant="ghost" className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0">
                        <Trash2 className="w-4 h-4" />
                      </Button>
                    </div>
                  </TableCell>
                </TableRow>
              ))
            )}
          </TableBody>
        </Table>
      </div>

      {/* ═══════════ Mobile Cards ═══════════ */}
      <div className="md:hidden space-y-4">
        {filteredProducts.length === 0 ? (
          <Card>
            <CardContent className="py-8">
              <EmptyState icon="package" title="لا توجد منتجات" message="جرب تغيير الفلاتر" />
            </CardContent>
          </Card>
        ) : (
          filteredProducts.map((product) => (
            <Card key={product.id} className="overflow-hidden">
              <CardContent className="p-4">
                <div className="flex items-center gap-4">
                  <ImageWithFallback src={product.image} alt={product.name} className="w-16 h-16 rounded-lg object-cover shadow-sm" />
                  <div className="flex-1 min-w-0">
                    <p className="font-semibold text-gray-900 truncate">{product.name}</p>
                    <p className="text-sm text-gray-500">{product.sku}</p>
                    <div className="flex items-center gap-2 mt-2">
                      <span className="font-bold text-[#5B21B6]">{product.price.toFixed(2)} ر.س</span>
                      {getStatusBadge(product.status)}
                    </div>
                  </div>
                  <div className="text-center">
                    <span className={`text-xl font-bold ${product.quantity <= 10 ? 'text-red-600' : 'text-gray-900'}`}>
                      {product.quantity}
                    </span>
                    <p className="text-xs text-gray-500">وحدة</p>
                  </div>
                </div>
              </CardContent>
            </Card>
          ))
        )}
      </div>

      <AddProductModal isOpen={isModalOpen} onClose={() => setIsModalOpen(false)} />
    </div>
  );
}
