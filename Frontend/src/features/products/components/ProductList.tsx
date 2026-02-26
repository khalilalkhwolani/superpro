import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Plus, Search, Edit, Trash2, ChevronDown } from 'lucide-react';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import AddProductModal from './AddProductModal';
import { ImageWithFallback } from '@/shared/components/ui/ImageWithFallback';

import { useProducts, useDeleteProduct } from '../hooks/useProducts';
import { useCategories } from '../hooks/useCategories';
import { type Product } from '@/shared/types/models.types';

export default function ProductList() {
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [editingProduct, setEditingProduct] = useState<Product | null>(null);
  const [searchQuery, setSearchQuery] = useState('');
  const [categoryFilter, setCategoryFilter] = useState('all');
  const [statusFilter, setStatusFilter] = useState('all');

  // Real Data Hooks
  const { data: productsResponse, isLoading: isLoadingProducts } = useProducts();
  const { data: categories = [] } = useCategories();
  const deleteProductMutation = useDeleteProduct();

  const products = productsResponse?.data || [];

  const filteredProducts = products.filter((product) => {
    const matchesSearch =
      product.name.includes(searchQuery) ||
      product.sku.includes(searchQuery);

    // TODO: Fix category filter once backend returns category object or ID
    const matchesCategory = categoryFilter === 'all' || (product.category_id && product.category_id.toString() === categoryFilter);

    // Determine status based on stock
    let status = 'متوفر';
    if (product.stock <= 0) status = 'نفد';
    else if (product.stock <= (product.min_stock || 10)) status = 'مخزون منخفض';

    const matchesStatus = statusFilter === 'all' || status === statusFilter;

    return matchesSearch && matchesCategory && matchesStatus;
  });

  const getStatusBadge = (stock: number, minStock: number = 10) => {
    let status = 'متوفر';
    let className = 'bg-[#10B981] text-white hover:bg-[#10B981]';

    if (stock <= 0) {
      status = 'نفد';
      className = 'bg-red-500 text-white hover:bg-red-500';
    } else if (stock <= minStock) {
      status = 'مخزون منخفض';
      className = 'bg-[#F59E0B] text-white hover:bg-[#F59E0B]';
    }

    return (
      <Badge className={className}>
        {status}
      </Badge>
    );
  };

  const handleDelete = (id: any, name: string) => {
    if (confirm(`هل أنت متأكد من حذف المنتج "${name}"؟`)) {
      deleteProductMutation.mutate(Number(id));
    }
  };

  if (isLoadingProducts) return <div>جاري تحميل المنتجات...</div>;

  return (
    <div className="px-[10px] py-[32px]">
      {/* Header */}
      <div className="flex items-center justify-between mb-8">
        <Button
          className="bg-[#10B981] hover:bg-[#059669] text-white"
          onClick={() => setIsModalOpen(true)}
        >
          <Plus className="w-4 h-4 ml-2" />
          أضف منتج جديد +
        </Button>

        <div>
          <h1 className="text-[#5B21B6]">إدارة المنتجات</h1>
        </div>
      </div>

      {/* Search and Filter Bar */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-6">
          <div className="grid grid-cols-1 md:grid-cols-12 gap-4">
            <div className="md:col-span-6">
              <div className="relative">
                <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                <Input
                  type="text"
                  placeholder="ابحث بالاسم، الباركود، أو SKU..."
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                  className="pr-10 bg-white border-gray-300"
                />
              </div>
            </div>

            <div className="md:col-span-3">
              <Select value={categoryFilter} onValueChange={setCategoryFilter}>
                <SelectTrigger className="bg-white border-gray-300">
                  <SelectValue placeholder="جميع الأقسام" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  <SelectItem value="all">جميع الأقسام</SelectItem>
                  {categories.map((category) => (
                    <SelectItem key={category.id} value={category.id.toString()}>
                      {category.name}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            <div className="md:col-span-3">
              <Select value={statusFilter} onValueChange={setStatusFilter}>
                <SelectTrigger className="bg-white border-gray-300">
                  <SelectValue placeholder="كل الحالات" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  <SelectItem value="all">كل الحالات</SelectItem>
                  <SelectItem value="متوفر">متوفر</SelectItem>
                  <SelectItem value="مخزون منخفض">مخزون منخفض</SelectItem>
                  <SelectItem value="نفد">نفد</SelectItem>
                </SelectContent>
              </Select>
            </div>
          </div>
        </CardContent>
      </Card>

      {/* Data Table */}
      <Card className="border-none shadow-md">
        <CardHeader>
          <CardTitle className="text-[#5B21B6]">المنتجات ({filteredProducts.length})</CardTitle>
        </CardHeader>
        <CardContent>
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-[#f4f6f8] hover:bg-[#f4f6f8]">
                  <TableHead className="text-right text-gray-700">المنتج</TableHead>
                  <TableHead className="text-right text-gray-700">SKU</TableHead>
                  <TableHead className="text-right text-gray-700">القسم</TableHead>
                  <TableHead className="text-center text-gray-700">السعر</TableHead>
                  <TableHead className="text-center text-gray-700">الكمية</TableHead>
                  <TableHead className="text-center text-gray-700">الحالة</TableHead>
                  <TableHead className="text-center text-gray-700">إجراءات</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredProducts.map((product) => (
                  <TableRow key={product.id} className="hover:bg-gray-50 border-b border-gray-100">
                    <TableCell className="py-4">
                      <div className="flex items-center gap-3">
                        <ImageWithFallback
                          src={product.image || 'placeholder.jpg'}
                          alt={product.name}
                          className="w-12 h-12 rounded-lg object-cover shadow-sm"
                        />
                        <span className="text-gray-900">{product.name}</span>
                      </div>
                    </TableCell>
                    <TableCell className="text-gray-600">{product.sku}</TableCell>
                    <TableCell className="text-gray-600">
                      {categories.find(c => c.id === product.category_id)?.name || '-'}
                    </TableCell>
                    <TableCell className="text-center text-gray-900">{Number(product.selling_price).toFixed(2)} ريال</TableCell>
                    <TableCell className="text-center text-gray-900">{product.stock}</TableCell>
                    <TableCell className="text-center">
                      {getStatusBadge(product.stock, product.min_stock)}
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center justify-center gap-2">
                        <Button
                          size="sm"
                          variant="ghost"
                          onClick={() => {
                            setEditingProduct(product);
                            setIsModalOpen(true);
                          }}
                          className="text-gray-600 hover:text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0"
                          title="تعديل"
                        >
                          <Edit className="w-4 h-4" />
                        </Button>
                        <Button
                          size="sm"
                          variant="ghost"
                          onClick={() => handleDelete(product.id, product.name)}
                          className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0"
                          title="حذف"
                        >
                          <Trash2 className="w-4 h-4" />
                        </Button>
                      </div>
                    </TableCell>
                  </TableRow>
                ))}
              </TableBody>
            </Table>
          </div>
        </CardContent>
      </Card>

      {/* Add Product Modal */}
      <AddProductModal
        isOpen={isModalOpen}
        onClose={() => {
          setIsModalOpen(false);
          setEditingProduct(null);
        }}
        product={editingProduct}
      />
    </div>
  );
}

