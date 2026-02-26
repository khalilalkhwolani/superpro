import { useState } from 'react';
import { Search, X, Package, Calendar, ArrowLeft } from 'lucide-react';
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
import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from '@/shared/components/ui/table';

interface TransferItem {
  id: string;
  productId: string;
  productName: string;
  productImage: string;
  availableQuantity: number;
  transferQuantity: number;
  unit: string;
}

interface Product {
  id: string;
  name: string;
  image: string;
  availableQuantity: number;
  unit: string;
}

interface StockTransferCreateProps {
  onBack: () => void;
}

export default function StockTransferCreate({ onBack }: StockTransferCreateProps) {
  const [fromBranch, setFromBranch] = useState('');
  const [toBranch, setToBranch] = useState('');
  const [transferDate, setTransferDate] = useState('');
  const [searchQuery, setSearchQuery] = useState('');
  const [transferItems, setTransferItems] = useState<TransferItem[]>([]);
  const [showSearchResults, setShowSearchResults] = useState(false);

  // Available branches
  const branches = [
    'الفرع الرئيسي',
    'فرع العليا',
    'فرع النخيل',
    'المستودع المركزي',
  ];

  // Sample products available in source branch
  const [availableProducts] = useState<Product[]>([
    {
      id: '1',
      name: 'حليب نادك كامل الدسم 1 لتر',
      image: 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=100&h=100&fit=crop',
      availableQuantity: 150,
      unit: 'علبة',
    },
    {
      id: '2',
      name: 'أرز أبو كاس 5 كيلو',
      image: 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=100&h=100&fit=crop',
      availableQuantity: 85,
      unit: 'كيس',
    },
    {
      id: '3',
      name: 'زيت العافية 1.8 لتر',
      image: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=100&h=100&fit=crop',
      availableQuantity: 120,
      unit: 'عبوة',
    },
    {
      id: '4',
      name: 'سكر الدرة 2 كيلو',
      image: 'https://images.unsplash.com/photo-1587735243615-c03f25aaff15?w=100&h=100&fit=crop',
      availableQuantity: 200,
      unit: 'كيس',
    },
    {
      id: '5',
      name: 'شاي ربيع 100 كيس',
      image: 'https://images.unsplash.com/photo-1558160074-4d7d8bdf4256?w=100&h=100&fit=crop',
      availableQuantity: 65,
      unit: 'علبة',
    },
    {
      id: '6',
      name: 'معكرونة باستا 500 جرام',
      image: 'https://images.unsplash.com/photo-1621996346565-e3dbc646d9a9?w=100&h=100&fit=crop',
      availableQuantity: 180,
      unit: 'علبة',
    },
  ]);

  // Filter products based on search and already added items
  const filteredProducts = availableProducts.filter((product) => {
    const matchesSearch = product.name.toLowerCase().includes(searchQuery.toLowerCase());
    const notAdded = !transferItems.some((item) => item.productId === product.id);
    return matchesSearch && notAdded;
  });

  // Add product to transfer list
  const addProductToTransfer = (product: Product) => {
    const newItem: TransferItem = {
      id: Date.now().toString(),
      productId: product.id,
      productName: product.name,
      productImage: product.image,
      availableQuantity: product.availableQuantity,
      transferQuantity: 1,
      unit: product.unit,
    };
    setTransferItems([...transferItems, newItem]);
    setSearchQuery('');
    setShowSearchResults(false);
  };

  // Remove item from transfer list
  const removeItem = (id: string) => {
    setTransferItems(transferItems.filter((item) => item.id !== id));
  };

  // Update transfer quantity
  const updateQuantity = (id: string, quantity: number) => {
    setTransferItems(
      transferItems.map((item) =>
        item.id === id ? { ...item, transferQuantity: Math.max(0, quantity) } : item
      )
    );
  };

  // Calculate total items
  const totalItems = transferItems.reduce((sum, item) => sum + item.transferQuantity, 0);

  // Validate form
  const isFormValid = fromBranch && toBranch && transferDate && transferItems.length > 0 && fromBranch !== toBranch;

  return (
    <div className="p-8">
      {/* Header */}
      <div className="mb-8 flex items-center justify-between">
        <div className="flex items-center gap-4">
          <Button
            variant="ghost"
            onClick={onBack}
            className="text-gray-600 hover:text-gray-900"
          >
            <ArrowLeft className="w-5 h-5" />
          </Button>
          <div>
            <h1 className="text-gray-900 mb-2">إنشاء طلب تحويل مخزني جديد</h1>
            <p className="text-gray-600">حدد المنتجات والكميات المطلوب تحويلها بين الفروع</p>
          </div>
        </div>
        <Button
          className="bg-[#10B981] hover:bg-[#059669] text-white gap-2"
          disabled={!isFormValid}
        >
          إرسال طلب التحويل
        </Button>
      </div>

      {/* Panel 1: Transfer Details */}
      <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h2 className="text-gray-900 mb-4">تفاصيل التحويل</h2>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
          {/* From Branch */}
          <div>
            <Label htmlFor="from-branch" className="mb-2 block">
              التحويل من فرع/مخزن
            </Label>
            <Select value={fromBranch} onValueChange={setFromBranch}>
              <SelectTrigger id="from-branch">
                <SelectValue placeholder="اختر الفرع المصدر" />
              </SelectTrigger>
              <SelectContent>
                {branches.map((branch) => (
                  <SelectItem key={branch} value={branch} disabled={branch === toBranch}>
                    {branch}
                  </SelectItem>
                ))}
              </SelectContent>
            </Select>
          </div>

          {/* To Branch */}
          <div>
            <Label htmlFor="to-branch" className="mb-2 block">
              التحويل إلى فرع/مخزن
            </Label>
            <Select value={toBranch} onValueChange={setToBranch}>
              <SelectTrigger id="to-branch">
                <SelectValue placeholder="اختر الفرع المستهدف" />
              </SelectTrigger>
              <SelectContent>
                {branches.map((branch) => (
                  <SelectItem key={branch} value={branch} disabled={branch === fromBranch}>
                    {branch}
                  </SelectItem>
                ))}
              </SelectContent>
            </Select>
          </div>

          {/* Transfer Date */}
          <div>
            <Label htmlFor="transfer-date" className="mb-2 block">
              تاريخ التحويل
            </Label>
            <div className="relative">
              <Input
                id="transfer-date"
                type="date"
                value={transferDate}
                onChange={(e) => setTransferDate(e.target.value)}
                className="pr-10"
              />
              <Calendar className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5 pointer-events-none" />
            </div>
          </div>
        </div>

        {fromBranch && toBranch && fromBranch === toBranch && (
          <div className="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
            <p className="text-red-700 text-sm">تنبيه: لا يمكن التحويل من وإلى نفس الفرع</p>
          </div>
        )}
      </div>

      {/* Panel 2: Item Entry Bar */}
      <div className="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
        <h2 className="text-gray-900 mb-4">إضافة منتجات</h2>
        <div className="relative">
          <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
          <Input
            type="text"
            placeholder="ابحث عن الصنف في المخزن المصدر..."
            value={searchQuery}
            onChange={(e) => {
              setSearchQuery(e.target.value);
              setShowSearchResults(e.target.value.length > 0);
            }}
            onFocus={() => searchQuery && setShowSearchResults(true)}
            className="pr-10"
            disabled={!fromBranch}
          />

          {/* Search Results Dropdown */}
          {showSearchResults && searchQuery && (
            <div className="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto z-10">
              {filteredProducts.length > 0 ? (
                filteredProducts.map((product) => (
                  <div
                    key={product.id}
                    className="p-3 hover:bg-gray-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                    onClick={() => addProductToTransfer(product)}
                  >
                    <div className="flex items-center gap-3">
                      <img
                        src={product.image}
                        alt={product.name}
                        className="w-12 h-12 object-cover rounded-lg"
                      />
                      <div className="flex-1">
                        <p className="text-gray-900">{product.name}</p>
                        <p className="text-sm text-gray-500">
                          متاح: {product.availableQuantity.toLocaleString('en-US')} {product.unit}
                        </p>
                      </div>
                    </div>
                  </div>
                ))
              ) : (
                <div className="p-4 text-center text-gray-500">
                  لا توجد منتجات مطابقة للبحث
                </div>
              )}
            </div>
          )}
        </div>

        {!fromBranch && (
          <p className="text-sm text-gray-500 mt-2">الرجاء اختيار الفرع المصدر أولاً لعرض المنتجات المتاحة</p>
        )}
      </div>

      {/* Panel 3: Transfer Items Table */}
      <div className="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        <div className="p-6 border-b border-gray-200">
          <div className="flex items-center justify-between">
            <h2 className="text-gray-900">المنتجات المطلوب تحويلها</h2>
            {transferItems.length > 0 && (
              <div className="text-sm text-gray-600">
                إجمالي الأصناف: {transferItems.length.toLocaleString('en-US')} | 
                إجمالي الوحدات: {totalItems.toLocaleString('en-US')}
              </div>
            )}
          </div>
        </div>

        {transferItems.length === 0 ? (
          <div className="p-12 text-center">
            <Package className="w-16 h-16 text-gray-300 mx-auto mb-4" />
            <p className="text-gray-500 mb-2">لم يتم إضافة أي منتجات بعد</p>
            <p className="text-sm text-gray-400">استخدم شريط البحث أعلاه لإضافة المنتجات المطلوب تحويلها</p>
          </div>
        ) : (
          <Table>
            <TableHeader>
              <TableRow className="bg-gray-50">
                <TableHead className="text-right">المنتج</TableHead>
                <TableHead className="text-right">الكمية المتاحة (في المصدر)</TableHead>
                <TableHead className="text-right">الكمية المطلوبة للتحويل</TableHead>
                <TableHead className="text-right w-20">إجراءات</TableHead>
              </TableRow>
            </TableHeader>
            <TableBody>
              {transferItems.map((item) => (
                <TableRow key={item.id} className="hover:bg-gray-50">
                  {/* Product */}
                  <TableCell>
                    <div className="flex items-center gap-3">
                      <img
                        src={item.productImage}
                        alt={item.productName}
                        className="w-12 h-12 object-cover rounded-lg"
                      />
                      <span className="text-gray-900">{item.productName}</span>
                    </div>
                  </TableCell>

                  {/* Available Quantity */}
                  <TableCell>
                    <div className="flex items-center gap-2">
                      <div className="px-3 py-2 bg-gray-50 rounded-lg border border-gray-200">
                        <span className="text-gray-900">
                          {item.availableQuantity.toLocaleString('en-US')}
                        </span>
                        <span className="text-gray-500 mr-1">{item.unit}</span>
                      </div>
                    </div>
                  </TableCell>

                  {/* Transfer Quantity */}
                  <TableCell>
                    <div className="flex items-center gap-2 max-w-xs">
                      <Input
                        type="number"
                        min="1"
                        max={item.availableQuantity}
                        value={item.transferQuantity}
                        onChange={(e) => updateQuantity(item.id, parseInt(e.target.value) || 0)}
                        className="w-32"
                      />
                      <span className="text-gray-500 text-sm">{item.unit}</span>
                      {item.transferQuantity > item.availableQuantity && (
                        <span className="text-red-500 text-sm">تجاوز الكمية المتاحة!</span>
                      )}
                    </div>
                  </TableCell>

                  {/* Actions */}
                  <TableCell>
                    <Button
                      variant="ghost"
                      size="sm"
                      onClick={() => removeItem(item.id)}
                      className="text-red-500 hover:text-red-700 hover:bg-red-50"
                    >
                      <X className="w-4 h-4" />
                    </Button>
                  </TableCell>
                </TableRow>
              ))}
            </TableBody>
          </Table>
        )}
      </div>
    </div>
  );
}

