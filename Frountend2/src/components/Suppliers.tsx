import { useState } from 'react';
import { Card, CardContent, CardHeader, CardTitle } from './ui/card';
import { Button } from './ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from './ui/table';
import { Badge } from './ui/badge';
import { Plus, Pencil, Trash2, Search, Package } from 'lucide-react';
import { Input } from './ui/input';
import AddSupplierModal from './AddSupplierModal';

interface Supplier {
  id: number;
  name: string;
  contactPerson: string;
  phone: string;
  email: string;
  mainProducts: string[];
}

export default function Suppliers() {
  const [isAddModalOpen, setIsAddModalOpen] = useState(false);
  const [searchQuery, setSearchQuery] = useState('');
  const [suppliers, setSuppliers] = useState<Supplier[]>([
    {
      id: 1,
      name: 'شركة الأغذية المتحدة',
      contactPerson: 'خالد الغامدي',
      phone: '0551234567',
      email: 'contact@unitedfoods.com',
      mainProducts: ['معلبات', 'زيوت', 'أرز'],
    },
    {
      id: 2,
      name: 'مجموعة الألبان الطازجة',
      contactPerson: 'فاطمة أحمد',
      phone: '0559876543',
      email: 'info@freshdairy.sa',
      mainProducts: ['حليب', 'أجبان', 'ألبان'],
    },
    {
      id: 3,
      name: 'شركة المخبوزات الذهبية',
      contactPerson: 'محمد السعيد',
      phone: '0555551234',
      email: 'sales@goldenbakery.sa',
      mainProducts: ['خبز', 'معجنات', 'حلويات'],
    },
    {
      id: 4,
      name: 'مؤسسة اللحوم الطازجة',
      contactPerson: 'أحمد العتيبي',
      phone: '0552223456',
      email: 'orders@freshmeat.com',
      mainProducts: ['لحوم', 'دواجن', 'أسماك'],
    },
    {
      id: 5,
      name: 'شركة الخضروات والفواكه',
      contactPerson: 'سارة القحطاني',
      phone: '0557778899',
      email: 'contact@vegfruits.sa',
      mainProducts: ['خضروات', 'فواكه', 'بقوليات'],
    },
    {
      id: 6,
      name: 'مؤسسة المشروبات الوطنية',
      contactPerson: 'عبدالله الزهراني',
      phone: '0553334455',
      email: 'sales@natbev.com',
      mainProducts: ['مشروبات غازية', 'عصائر', 'مياه'],
    },
  ]);

  const handleAddSupplier = () => {
    setIsAddModalOpen(true);
  };

  const handleEditSupplier = (id: number) => {
    console.log('Edit supplier:', id);
    // Handle edit logic
  };

  const handleDeleteSupplier = (id: number) => {
    if (confirm('هل أنت متأكد من حذف هذا المورد؟')) {
      setSuppliers(suppliers.filter(sup => sup.id !== id));
    }
  };

  const filteredSuppliers = suppliers.filter(supplier =>
    supplier.name.includes(searchQuery) ||
    supplier.contactPerson.includes(searchQuery) ||
    supplier.phone.includes(searchQuery) ||
    supplier.email.includes(searchQuery) ||
    supplier.mainProducts.some(product => product.includes(searchQuery))
  );

  return (
    <div className="px-[10px] py-[32px]">
      {/* Header */}
      <div className="flex flex-col md:flex-row items-start md:items-center justify-between mb-8 gap-4">
        <div>
          <h1 className="text-[#5B21B6] mb-2">إدارة الموردين</h1>
          <p className="text-gray-600">عرض وإدارة بيانات الموردين والشركاء التجاريين</p>
        </div>
        
        <Button
          onClick={handleAddSupplier}
          className="bg-[#10B981] hover:bg-[#059669] text-white"
        >
          <Plus className="w-4 h-4 ml-2" />
          إضافة مورد جديد
        </Button>
      </div>

      {/* Summary Cards */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <Card className="border-none shadow-md">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div>
                <p className="text-gray-600 mb-2">إجمالي الموردين</p>
                <h2 className="text-[#5B21B6]">{suppliers.length}</h2>
              </div>
              <div className="text-3xl">🏢</div>
            </div>
          </CardContent>
        </Card>

        <Card className="border-none shadow-md">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div>
                <p className="text-gray-600 mb-2">الموردين النشطين</p>
                <h2 className="text-[#10B981]">{suppliers.length}</h2>
              </div>
              <div className="text-3xl">✅</div>
            </div>
          </CardContent>
        </Card>

        <Card className="border-none shadow-md">
          <CardContent className="p-6">
            <div className="flex items-start justify-between">
              <div>
                <p className="text-gray-600 mb-2">فئات المنتجات</p>
                <h2 className="text-[#5B21B6]">
                  {new Set(suppliers.flatMap(s => s.mainProducts)).size}
                </h2>
              </div>
              <div className="text-3xl">📦</div>
            </div>
          </CardContent>
        </Card>
      </div>

      {/* Search Bar */}
      <Card className="border-none shadow-md mb-6">
        <CardContent className="p-4">
          <div className="relative">
            <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
            <Input
              placeholder="ابحث عن مورد بالاسم، الشخص المسؤول، رقم الجوال، أو المنتجات..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="pr-10 h-12 bg-white border-gray-300"
            />
          </div>
        </CardContent>
      </Card>

      {/* Suppliers Table */}
      <Card className="border-none shadow-md">
        <CardHeader className="bg-[#f4f6f8]">
          <CardTitle className="text-[#5B21B6]">
            قائمة الموردين ({filteredSuppliers.length})
          </CardTitle>
        </CardHeader>
        <CardContent className="p-0">
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-gray-50">
                  <TableHead className="text-right text-gray-700">اسم المورد</TableHead>
                  <TableHead className="text-right text-gray-700">الشخص المسؤول</TableHead>
                  <TableHead className="text-center text-gray-700">رقم الجوال</TableHead>
                  <TableHead className="text-center text-gray-700">البريد الإلكتروني</TableHead>
                  <TableHead className="text-center text-gray-700">المنتجات الرئيسية</TableHead>
                  <TableHead className="text-center text-gray-700">إجراءات</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredSuppliers.length === 0 ? (
                  <TableRow>
                    <TableCell colSpan={6} className="text-center text-gray-500 py-12">
                      لا توجد نتائج تطابق بحثك
                    </TableCell>
                  </TableRow>
                ) : (
                  filteredSuppliers.map((supplier) => (
                    <TableRow key={supplier.id} className="hover:bg-gray-50">
                      <TableCell className="text-right">
                        <div className="flex items-center gap-3">
                          <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#6D28D9] flex items-center justify-center text-white">
                            <Package className="w-5 h-5" />
                          </div>
                          <span className="text-gray-900">{supplier.name}</span>
                        </div>
                      </TableCell>
                      <TableCell className="text-right text-gray-700">
                        {supplier.contactPerson}
                      </TableCell>
                      <TableCell className="text-center text-gray-700" dir="ltr">
                        {supplier.phone}
                      </TableCell>
                      <TableCell className="text-center text-gray-700" dir="ltr">
                        {supplier.email}
                      </TableCell>
                      <TableCell className="text-center">
                        <div className="flex flex-wrap justify-center gap-1">
                          {supplier.mainProducts.map((product, index) => (
                            <Badge
                              key={index}
                              className="bg-purple-100 text-purple-700 hover:bg-purple-100"
                            >
                              {product}
                            </Badge>
                          ))}
                        </div>
                      </TableCell>
                      <TableCell className="text-center">
                        <div className="flex items-center justify-center gap-2">
                          <Button
                            size="sm"
                            variant="ghost"
                            onClick={() => handleEditSupplier(supplier.id)}
                            className="text-[#5B21B6] hover:text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0"
                          >
                            <Pencil className="w-4 h-4" />
                          </Button>
                          <Button
                            size="sm"
                            variant="ghost"
                            onClick={() => handleDeleteSupplier(supplier.id)}
                            className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0"
                          >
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
        </CardContent>
      </Card>

      {/* Add Supplier Modal */}
      <AddSupplierModal
        isOpen={isAddModalOpen}
        onClose={() => setIsAddModalOpen(false)}
      />
    </div>
  );
}
