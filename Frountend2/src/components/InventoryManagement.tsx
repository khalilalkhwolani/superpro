import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from './ui/table';
import { Badge } from './ui/badge';
import { Plus, Search, Edit, Trash2, ChevronDown } from 'lucide-react';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from './ui/select';
import AddProductModal from './AddProductModal';
import { ImageWithFallback } from './figma/ImageWithFallback';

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
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [categoryFilter, setCategoryFilter] = useState('all');
  const [statusFilter, setStatusFilter] = useState('all');

  const products: Product[] = [
    {
      id: 1,
      name: 'حليب المراعي كامل الدسم',
      sku: 'ALM-00123',
      category: 'الألبان والمشروبات',
      price: 15.50,
      quantity: 150,
      status: 'متوفر',
      image: 'https://images.unsplash.com/photo-1576186726115-4d51596775d1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxtaWxrJTIwYm90dGxlfGVufDF8fHx8MTc2MTg0NjcxOHww&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 2,
      name: 'أرز بسمتي - 5 كجم',
      sku: 'RIC-00245',
      category: 'حبوب ومعكرونة',
      price: 45.00,
      quantity: 75,
      status: 'متوفر',
      image: 'https://images.unsplash.com/photo-1719532520316-4cc0d8886ab7?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyaWNlJTIwYmFnfGVufDF8fHx8MTc2MTgwOTgyM3ww&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 3,
      name: 'زيت الزيتون البكر 1 لتر',
      sku: 'OIL-00387',
      category: 'زيوت ودهون',
      price: 38.00,
      quantity: 45,
      status: 'متوفر',
      image: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxvbGl2ZSUyMG9pbCUyMGJvdHRsZXxlbnwxfHx8fDE3NjE4MDc1OTl8MA&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 4,
      name: 'دجاج مجمد 1 كجم',
      sku: 'CHK-00156',
      category: 'لحوم ودواجن',
      price: 22.00,
      quantity: 18,
      status: 'مخزون منخفض',
      image: 'https://images.unsplash.com/photo-1604503468506-a8da13d82791?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxmcm96ZW4lMjBjaGlja2VufGVufDF8fHx8MTc2MTc3NTEyNXww&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 5,
      name: 'عصير برتقال طازج 1 لتر',
      sku: 'JUI-00298',
      category: 'الألبان والمشروبات',
      price: 7.00,
      quantity: 120,
      status: 'متوفر',
      image: 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxvcmFuZ2UlMjBqdWljZXxlbnwxfHx8fDE3NjE3NTg3ODd8MA&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 6,
      name: 'بيض طازج - 30 حبة',
      sku: 'EGG-00421',
      category: 'الألبان والمشروبات',
      price: 24.00,
      quantity: 8,
      status: 'مخزون منخفض',
      image: 'https://images.unsplash.com/photo-1585355611444-06154f329e96?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlZ2dzJTIwY2FydG9ufGVufDF8fHx8MTc2MTgwNzc5OHww&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 7,
      name: 'خبز أبيض طازج',
      sku: 'BRD-00187',
      category: 'مخبوزات',
      price: 2.50,
      quantity: 0,
      status: 'نفد',
      image: 'https://images.unsplash.com/photo-1598373182308-3270495d2f58?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxicmVhZCUyMGxvYWZ8ZW58MXx8fHwxNzYxODQ2NzE5fDA&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 8,
      name: 'معجون طماطم 800 جم',
      sku: 'TOM-00334',
      category: 'معلبات',
      price: 8.00,
      quantity: 95,
      status: 'متوفر',
      image: 'https://images.unsplash.com/photo-1648822825892-ee88e97bdd34?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0b21hdG8lMjBwYXN0ZSUyMGNhbnxlbnwxfHx8fDE3NjE4NDk0NTN8MA&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 9,
      name: 'شاي ليبتون - 100 كيس',
      sku: 'TEA-00512',
      category: 'الألبان والمشروبات',
      price: 18.00,
      quantity: 5,
      status: 'مخزون منخفض',
      image: 'https://images.unsplash.com/photo-1600271886742-f049cd451bba?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxvcmFuZ2UlMjBqdWljZXxlbnwxfHx8fDE3NjE3NTg3ODd8MA&ixlib=rb-4.1.0&q=80&w=1080',
    },
    {
      id: 10,
      name: 'سكر أبيض - 2 كجم',
      sku: 'SUG-00678',
      category: 'حبوب ومعكرونة',
      price: 12.00,
      quantity: 140,
      status: 'متوفر',
      image: 'https://images.unsplash.com/photo-1719532520316-4cc0d8886ab7?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxyaWNlJTIwYmFnfGVufDF8fHx8MTc2MTgwOTgyM3ww&ixlib=rb-4.1.0&q=80&w=1080',
    },
  ];

  const filteredProducts = products.filter((product) => {
    const matchesSearch = 
      product.name.includes(searchQuery) || 
      product.sku.includes(searchQuery);
    const matchesCategory = categoryFilter === 'all' || product.category === categoryFilter;
    const matchesStatus = statusFilter === 'all' || product.status === statusFilter;
    return matchesSearch && matchesCategory && matchesStatus;
  });

  const getStatusBadge = (status: Product['status']) => {
    const variants = {
      'متوفر': 'bg-[#10B981] text-white hover:bg-[#10B981]',
      'مخزون منخفض': 'bg-[#F59E0B] text-white hover:bg-[#F59E0B]',
      'نفد': 'bg-red-500 text-white hover:bg-red-500',
    };

    return (
      <Badge className={variants[status]}>
        {status}
      </Badge>
    );
  };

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
          <h1 className="text-[#5B21B6]">إدارة المخزون</h1>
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
                  <SelectItem value="الألبان والمشروبات">الألبان والمشروبات</SelectItem>
                  <SelectItem value="حبوب ومعكرونة">حبوب ومعكرونة</SelectItem>
                  <SelectItem value="زيوت ودهون">زيوت ودهون</SelectItem>
                  <SelectItem value="لحوم ودواجن">لحوم ودواجن</SelectItem>
                  <SelectItem value="مخبوزات">مخبوزات</SelectItem>
                  <SelectItem value="معلبات">معلبات</SelectItem>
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
                          src={product.image}
                          alt={product.name}
                          className="w-12 h-12 rounded-lg object-cover shadow-sm"
                        />
                        <span className="text-gray-900">{product.name}</span>
                      </div>
                    </TableCell>
                    <TableCell className="text-gray-600">{product.sku}</TableCell>
                    <TableCell className="text-gray-600">{product.category}</TableCell>
                    <TableCell className="text-center text-gray-900">{product.price.toFixed(2)} ريال</TableCell>
                    <TableCell className="text-center text-gray-900">{product.quantity}</TableCell>
                    <TableCell className="text-center">
                      {getStatusBadge(product.status)}
                    </TableCell>
                    <TableCell>
                      <div className="flex items-center justify-center gap-2">
                        <Button
                          size="sm"
                          variant="ghost"
                          onClick={onEditProduct}
                          className="text-gray-600 hover:text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0"
                          title="تعديل"
                        >
                          <Edit className="w-4 h-4" />
                        </Button>
                        <Button
                          size="sm"
                          variant="ghost"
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
        onClose={() => setIsModalOpen(false)} 
      />
    </div>
  );
}
