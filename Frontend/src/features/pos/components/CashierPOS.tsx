import { useState } from 'react';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Sheet, SheetContent, SheetHeader, SheetTitle, SheetDescription, SheetTrigger } from '@/shared/components/ui/sheet';
import { 
  Search, 
  User, 
  CreditCard, 
  FileText,
  Settings,
  Grid3x3,
  Plus,
  Minus,
  Trash2,
  Edit,
  Package,
  ShoppingCart
} from 'lucide-react';
import { Badge } from '@/shared/components/ui/badge';

interface CartItem {
  id: number;
  name: string;
  price: number;
  quantity: number;
  barcode: string;
  image: string;
}

interface Product {
  id: number;
  name: string;
  nameEn: string;
  price: number;
  oldPrice?: string;
  barcode: string;
  category: string;
  brand: string;
  stock: number;
  image: string;
  badge?: string;
  regularPrice?: string;
}

export default function CashierPOS() {
  const [selectedCategory, setSelectedCategory] = useState('الكل');
  const [selectedBrand, setSelectedBrand] = useState('الكل');
  const [searchQuery, setSearchQuery] = useState('');
  const [cartItems, setCartItems] = useState<CartItem[]>([]);
  const [isCartOpen, setIsCartOpen] = useState(false);

  const categories = [
    'الكل',
    'مشروبات غازية',
    'ألبان ومنتجات',
    'معجنات',
    'حلويات',
    'مياه',
    'عصائر',
    'سناكس'
  ];

  const brands = [
    'الكل',
    'نادك',
    'المراعي',
    'كوكاكولا',
    'بيبسي',
    'السعودية',
    'فيمتو',
    'ميرندا'
  ];

  const products: Product[] = [
    {
      id: 1,
      name: 'فايروز BZQ',
      nameEn: 'Fayrouz (BZQFHO3 01)',
      price: 1.750,
      barcode: 'VIP3950XUK',
      category: 'مشروبات غازية',
      brand: 'فيمتو',
      stock: 25,
      image: 'https://images.unsplash.com/photo-1740741705445-3a5dfb5b0ba7?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxvcmFuZ2UlMjBzb2RhJTIwZmFudGF8ZW58MXx8fHwxNzYxOTYxNzk1fDA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'VIP',
      oldPrice: '600.00 ₦',
      regularPrice: 'REGULAR'
    },
    {
      id: 2,
      name: 'فايروز المميز',
      nameEn: 'Fayrouz Special',
      price: 1.750,
      barcode: 'RKCC48NRAD',
      category: 'مشروبات غازية',
      brand: 'فيمتو',
      stock: 18,
      image: 'https://images.unsplash.com/photo-1690988109041-458628590a9e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzcHJpdGUlMjBib3R0bGUlMjBkcmlua3xlbnwxfHx8fDE3NjE5NjE3OTV8MA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'VIP',
      oldPrice: '600.00 ₦',
      regularPrice: 'REGULAR'
    },
    {
      id: 3,
      name: 'فانتا برتقال',
      nameEn: 'Fanta Orange',
      price: 1.750,
      barcode: 'VIPIJX4AN',
      category: 'مشروبات غازية',
      brand: 'كوكاكولا',
      stock: 32,
      image: 'https://images.unsplash.com/photo-1740741705445-3a5dfb5b0ba7?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxvcmFuZ2UlMjBzb2RhJTIwZmFudGF8ZW58MXx8fHwxNzYxOTYxNzk1fDA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'VIP',
      oldPrice: '600.00 ₦',
      regularPrice: 'REGULAR'
    },
    {
      id: 4,
      name: 'فانتا حجم كبير',
      nameEn: 'Fanta Large',
      price: 2.250,
      barcode: 'RDX7NLZAJ',
      category: 'مشروبات غازية',
      brand: 'كوكاكولا',
      stock: 28,
      image: 'https://images.unsplash.com/photo-1740741705445-3a5dfb5b0ba7?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxvcmFuZ2UlMjBzb2RhJTIwZmFudGF8ZW58MXx8fHwxNzYxOTYxNzk1fDA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'HOT',
      regularPrice: 'REGULAR'
    },
    {
      id: 5,
      name: 'سبرايت ليمون',
      nameEn: 'Sprite Lemon',
      price: 1.750,
      barcode: 'VIPIJYYYYY',
      category: 'مشروبات غازية',
      brand: 'كوكاكولا',
      stock: 45,
      image: 'https://images.unsplash.com/photo-1690988109041-458628590a9e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzcHJpdGUlMjBib3R0bGUlMjBkcmlua3xlbnwxfHx8fDE3NjE5NjE3OTV8MA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'VIP',
      oldPrice: '600.00 ₦',
      regularPrice: 'REGULAR'
    },
    {
      id: 6,
      name: 'سبرايت عبوة عائلية',
      nameEn: 'Sprite Family Pack',
      price: 2.500,
      barcode: 'REGKNVRB9',
      category: 'مشروبات غازية',
      brand: 'كوكاكولا',
      stock: 38,
      image: 'https://images.unsplash.com/photo-1690988109041-458628590a9e?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxzcHJpdGUlMjBib3R0bGUlMjBkcmlua3xlbnwxfHx8fDE3NjE5NjE3OTV8MA&ixlib=rb-4.1.0&q=80&w=1080',
      regularPrice: 'REGULAR'
    },
    {
      id: 7,
      name: 'مياه إيفا صغيرة',
      nameEn: 'Eva Water Small',
      price: 0.500,
      barcode: 'VIP00OOCHC',
      category: 'مياه',
      brand: 'السعودية',
      stock: 120,
      image: 'https://images.unsplash.com/photo-1601507793214-77d2a926582a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx3YXRlciUyMGJvdHRsZSUyMHBsYXN0aWN8ZW58MXx8fHwxNzYxOTYxNzk1fDA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'NEW',
      regularPrice: 'REGULAR'
    },
    {
      id: 8,
      name: 'مياه إيفا كبيرة',
      nameEn: 'Eva Water Large',
      price: 1.250,
      barcode: 'REFSDO0TX',
      category: 'مياه',
      brand: 'السعودية',
      stock: 95,
      image: 'https://images.unsplash.com/photo-1601507793214-77d2a926582a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx3YXRlciUyMGJvdHRsZSUyMHBsYXN0aWN8ZW58MXx8fHwxNzYxOTYxNzk1fDA&ixlib=rb-4.1.0&q=80&w=1080',
      regularPrice: 'REGULAR'
    },
    {
      id: 9,
      name: 'مياه معدنية',
      nameEn: 'Mineral Water',
      price: 1.500,
      barcode: 'VIPJCB2UT',
      category: 'مياه',
      brand: 'السعودية',
      stock: 88,
      image: 'https://images.unsplash.com/photo-1601507793214-77d2a926582a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx3YXRlciUyMGJvdHRsZSUyMHBsYXN0aWN8ZW58MXx8fHwxNzYxOTYxNzk1fDA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'VIP',
      oldPrice: '2.00 ₦',
      regularPrice: 'REGULAR'
    },
    {
      id: 10,
      name: 'مياه فوارة',
      nameEn: 'Sparkling Water',
      price: 2.000,
      barcode: 'RFGIA81SD',
      category: 'مياه',
      brand: 'السعودية',
      stock: 72,
      image: 'https://images.unsplash.com/photo-1601507793214-77d2a926582a?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx3YXRlciUyMGJvdHRsZSUyMHBsYXN0aWN8ZW58MXx8fHwxNzYxOTYxNzk1fDA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'VIP',
      regularPrice: 'REGULAR'
    },
    {
      id: 11,
      name: 'يوغرت فراولة',
      nameEn: 'Strawberry Yogurt',
      price: 3.500,
      barcode: 'VIP5GUKB',
      category: 'ألبان ومنتجات',
      brand: 'المراعي',
      stock: 42,
      image: 'https://images.unsplash.com/photo-1709620044505-d7dc01c665d2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx5b2d1cnQlMjBjb250YWluZXJ8ZW58MXx8fHwxNzYxOTI0NjU3fDA&ixlib=rb-4.1.0&q=80&w=1080',
      badge: 'VIP',
      oldPrice: '4.00 ₦',
      regularPrice: 'REGULAR'
    },
    {
      id: 12,
      name: 'يوغرت طبيعي',
      nameEn: 'Natural Yogurt',
      price: 3.000,
      barcode: 'REFXUE1DL',
      category: 'ألبان ومنتجات',
      brand: 'المراعي',
      stock: 35,
      image: 'https://images.unsplash.com/photo-1709620044505-d7dc01c665d2?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx5b2d1cnQlMjBjb250YWluZXJ8ZW58MXx8fHwxNzYxOTI0NjU3fDA&ixlib=rb-4.1.0&q=80&w=1080',
      regularPrice: 'REGULAR'
    },
  ];

  const addToCart = (product: Product) => {
    const existingItem = cartItems.find(item => item.id === product.id);
    if (existingItem) {
      setCartItems(cartItems.map(item =>
        item.id === product.id
          ? { ...item, quantity: item.quantity + 1 }
          : item
      ));
    } else {
      setCartItems([...cartItems, {
        id: product.id,
        name: product.name,
        price: product.price,
        quantity: 1,
        barcode: product.barcode,
        image: product.image
      }]);
    }
  };

  const updateQuantity = (id: number, change: number) => {
    setCartItems(cartItems.map(item =>
      item.id === id
        ? { ...item, quantity: Math.max(1, item.quantity + change) }
        : item
    ).filter(item => item.quantity > 0));
  };

  const removeFromCart = (id: number) => {
    setCartItems(cartItems.filter(item => item.id !== id));
  };

  const clearCart = () => {
    setCartItems([]);
  };

  const itemsCount = cartItems.reduce((sum, item) => sum + item.quantity, 0);
  const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
  const discount = 0;
  const total = subtotal - discount;

  const filteredProducts = products.filter(product => {
    const matchesCategory = selectedCategory === 'الكل' || product.category === selectedCategory;
    const matchesBrand = selectedBrand === 'الكل' || product.brand === selectedBrand;
    const matchesSearch = product.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
                         product.nameEn.toLowerCase().includes(searchQuery.toLowerCase()) ||
                         product.barcode.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesCategory && matchesBrand && matchesSearch;
  });

  // Cart Content Component (used in both desktop sidebar and mobile sheet)
  const CartContent = () => (
    <>
      {/* Cart Header */}
      <div className="p-6 border-b border-gray-200">
        <div className="flex items-center justify-between mb-4">
          <h2 className="text-gray-900">السلة</h2>
          <Badge className="bg-[#5B21B6] text-white">
            {itemsCount} صنف
          </Badge>
        </div>
        <p className="text-sm text-gray-600">إجمالي الأصناف - {itemsCount}</p>
      </div>

      {/* Cart Items */}
      <div className="flex-1 overflow-y-auto p-4">
        {cartItems.length === 0 ? (
          <div className="flex flex-col items-center justify-center h-full text-gray-400 py-12">
            <Package className="w-16 h-16 mb-3" />
            <p>السلة فارغة</p>
            <p className="text-sm mt-1">ابدأ بإضافة المنتجات</p>
          </div>
        ) : (
          <div className="space-y-3">
            {cartItems.map((item) => (
              <Card key={item.id} className="border-gray-200">
                <CardContent className="p-3">
                  <div className="flex items-start gap-3">
                    {/* Item Image */}
                    <div className="w-16 h-16 bg-gray-50 rounded-lg flex-shrink-0 overflow-hidden">
                      <img
                        src={item.image}
                        alt={item.name}
                        className="w-full h-full object-cover"
                      />
                    </div>

                    {/* Item Details */}
                    <div className="flex-1 min-w-0">
                      <h3 className="text-sm text-gray-900 mb-1 line-clamp-2">
                        {item.name}
                      </h3>
                      <p className="text-xs text-gray-500 mb-2">{item.barcode}</p>
                      
                      <div className="flex items-center justify-between">
                        {/* Quantity Controls */}
                        <div className="flex items-center gap-2 bg-gray-100 rounded-lg p-1">
                          <button
                            onClick={() => updateQuantity(item.id, -1)}
                            className="w-7 h-7 flex items-center justify-center bg-white rounded text-gray-700 hover:bg-gray-200 transition-colors"
                          >
                            <Minus className="w-3 h-3" />
                          </button>
                          <span className="text-sm w-8 text-center font-medium">{item.quantity}</span>
                          <button
                            onClick={() => updateQuantity(item.id, 1)}
                            className="w-7 h-7 flex items-center justify-center bg-white rounded text-gray-700 hover:bg-gray-200 transition-colors"
                          >
                            <Plus className="w-3 h-3" />
                          </button>
                        </div>

                        {/* Price */}
                        <div className="text-left">
                          <p className="text-sm text-gray-900 font-semibold">
                            {(item.price * item.quantity).toLocaleString('en-US', { minimumFractionDigits: 3 })} ر
                          </p>
                        </div>
                      </div>
                    </div>

                    {/* Actions */}
                    <div className="flex flex-col gap-1">
                      <button
                        onClick={() => removeFromCart(item.id)}
                        className="w-8 h-8 flex items-center justify-center text-red-500 hover:bg-red-50 rounded transition-colors"
                      >
                        <Trash2 className="w-4 h-4" />
                      </button>
                      <button className="w-8 h-8 flex items-center justify-center text-blue-500 hover:bg-blue-50 rounded transition-colors">
                        <Edit className="w-4 h-4" />
                      </button>
                    </div>
                  </div>
                </CardContent>
              </Card>
            ))}
          </div>
        )}
      </div>

      {/* Cart Summary */}
      <div className="border-t border-gray-200 p-6 space-y-4">
        {/* Totals */}
        <div className="space-y-2">
          <div className="flex justify-between text-gray-600">
            <span>المجموع الفرعي:</span>
            <span>{subtotal.toLocaleString('en-US', { minimumFractionDigits: 3 })} ر</span>
          </div>
          <div className="flex justify-between text-gray-600">
            <span>الخصم على السلة:</span>
            <span>{discount.toLocaleString('en-US', { minimumFractionDigits: 3 })} ر</span>
          </div>
          <div className="flex justify-between text-gray-900 pt-2 border-t border-gray-200">
            <span>المجموع الكلي:</span>
            <span className="font-semibold">{total.toLocaleString('en-US', { minimumFractionDigits: 3 })} ر</span>
          </div>
        </div>

        {/* Action Buttons */}
        <div className="space-y-2">
          <div className="grid grid-cols-2 gap-2">
            <Button
              variant="outline"
              className="border-gray-300 text-gray-700 hover:bg-gray-50"
            >
              خصم
            </Button>
            <Button
              variant="outline"
              className="border-gray-300 text-gray-700 hover:bg-gray-50"
            >
              شحن
            </Button>
          </div>
          
          <Button 
            className="w-full bg-[#EC4899] hover:bg-[#DB2777] text-white h-12"
            disabled={cartItems.length === 0}
          >
            <CreditCard className="w-5 h-5 ml-2" />
            الدفع الآن ({total.toLocaleString('en-US', { minimumFractionDigits: 3 })} ر)
          </Button>

          <div className="grid grid-cols-2 gap-2">
            <Button
              variant="outline"
              className="border-red-300 text-red-600 hover:bg-red-50"
              onClick={clearCart}
              disabled={cartItems.length === 0}
            >
              إلغاء
            </Button>
            <Button 
              className="bg-[#10B981] hover:bg-[#059669] text-white"
              disabled={cartItems.length === 0}
            >
              حفظ
            </Button>
          </div>
        </div>
      </div>
    </>
  );

  return (
    <div className="flex h-screen bg-gray-50" dir="rtl">
      {/* Main Content Area */}
      <div className="flex-1 flex flex-col overflow-hidden">
        {/* Top Bar */}
        <div className="bg-white border-b border-gray-200 px-4 sm:px-6 py-4">
          <div className="flex items-center gap-2 sm:gap-4 overflow-x-auto">
            {/* Quick Action Buttons - Hidden on mobile */}
            <div className="hidden lg:flex items-center gap-3 flex-shrink-0">
              <Button className="bg-[#7C3AED] hover:bg-[#6D28D9] text-white h-12 px-6 rounded-xl whitespace-nowrap">
                <User className="w-5 h-5 ml-2" />
                العملاء
              </Button>
              <Button className="bg-[#EC4899] hover:bg-[#DB2777] text-white h-12 px-6 rounded-xl whitespace-nowrap">
                <CreditCard className="w-5 h-5 ml-2" />
                المبيعات
              </Button>
              <Button className="bg-[#10B981] hover:bg-[#059669] text-white h-12 px-6 rounded-xl whitespace-nowrap">
                <FileText className="w-5 h-5 ml-2" />
                التقارير
              </Button>
              <Button className="bg-[#3B82F6] hover:bg-[#2563EB] text-white h-12 px-6 rounded-xl whitespace-nowrap">
                <Settings className="w-5 h-5 ml-2" />
                الإعدادات
              </Button>
              <Button className="bg-[#8B5CF6] hover:bg-[#7C3AED] text-white h-12 px-6 rounded-xl whitespace-nowrap">
                <Grid3x3 className="w-5 h-5 ml-2" />
                المنتجات
              </Button>
            </div>

            {/* Search Bar */}
            <div className="flex-1 min-w-[200px]">
              <div className="relative">
                <Search className="absolute right-3 sm:right-4 top-1/2 -translate-y-1/2 w-4 h-4 sm:w-5 sm:h-5 text-gray-400" />
                <Input
                  type="text"
                  placeholder="ابحث عن منتج..."
                  value={searchQuery}
                  onChange={(e) => setSearchQuery(e.target.value)}
                  className="pr-10 sm:pr-12 h-10 sm:h-12 rounded-xl bg-gray-50 border-gray-200"
                />
              </div>
            </div>

            {/* User Button */}
            <Button className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white h-10 sm:h-12 px-3 sm:px-6 rounded-xl whitespace-nowrap flex-shrink-0">
              <User className="w-4 h-4 sm:w-5 sm:h-5 sm:ml-2" />
              <span className="hidden sm:inline">المستخدم</span>
            </Button>
          </div>
        </div>

        {/* Categories & Brands Filter */}
        <div className="bg-white border-b border-gray-200 px-4 sm:px-6 py-3 sm:py-4">
          <div className="space-y-2 sm:space-y-3">
            {/* Categories */}
            <div className="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-hide">
              {categories.map((category) => (
                <button
                  key={category}
                  onClick={() => setSelectedCategory(category)}
                  className={`px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg whitespace-nowrap transition-all text-sm ${
                    selectedCategory === category
                      ? 'bg-[#5B21B6] text-white'
                      : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
                  }`}
                >
                  {category}
                </button>
              ))}
            </div>

            {/* Brands */}
            <div className="flex items-center gap-2 overflow-x-auto pb-2 scrollbar-hide">
              {brands.map((brand) => (
                <button
                  key={brand}
                  onClick={() => setSelectedBrand(brand)}
                  className={`px-3 sm:px-4 py-1.5 sm:py-2 rounded-lg whitespace-nowrap transition-all text-sm ${
                    selectedBrand === brand
                      ? 'bg-[#10B981] text-white'
                      : 'bg-blue-50 text-blue-700 hover:bg-blue-100'
                  }`}
                >
                  {brand}
                </button>
              ))}
            </div>
          </div>
        </div>

        {/* Products Grid */}
        <div className="flex-1 overflow-y-auto p-3 sm:p-4 md:p-6">
          <div className="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-3 sm:gap-4">
            {filteredProducts.map((product) => (
              <Card
                key={product.id}
                className="hover:shadow-lg transition-shadow cursor-pointer border-gray-200 overflow-hidden group"
              >
                <CardContent className="p-0">
                  {/* Product Image - Fixed Aspect Ratio */}
                  <div className="relative bg-white aspect-[4/3] overflow-hidden">
                    <img
                      src={product.image}
                      alt={product.name}
                      className="w-full h-full object-cover p-2 sm:p-4 group-hover:scale-105 transition-transform duration-300"
                    />
                    {product.badge && (
                      <Badge className={`absolute top-2 left-2 text-xs ${
                        product.badge === 'VIP' ? 'bg-[#5B21B6]' :
                        product.badge === 'HOT' ? 'bg-red-500' :
                        'bg-[#10B981]'
                      } text-white`}>
                        {product.badge}
                      </Badge>
                    )}
                    {product.oldPrice && (
                      <Badge className="absolute top-2 right-2 bg-[#10B981] text-white text-xs">
                        {product.oldPrice}
                      </Badge>
                    )}
                  </div>

                  {/* Product Info - Standardized */}
                  <div className="p-2.5 sm:p-3 bg-gray-50">
                    {/* Product Name - Fixed Height with Ellipsis */}
                    <h3 className="text-xs sm:text-sm text-gray-900 mb-1 line-clamp-2 min-h-[2.5rem] leading-tight">
                      {product.name}
                    </h3>
                    
                    {/* Barcode */}
                    <p className="text-[10px] sm:text-xs text-gray-500 mb-2 truncate">{product.barcode}</p>
                    
                    {/* Regular Price Badge */}
                    {product.regularPrice && (
                      <Badge variant="outline" className="text-[10px] mb-2">
                        {product.regularPrice}
                      </Badge>
                    )}

                    {/* Price and Add Button - Perfectly Aligned */}
                    <div className="flex items-center justify-between gap-2">
                      <div className="flex-1 min-w-0">
                        <p className="text-sm sm:text-base text-gray-900 font-semibold truncate">
                          {product.price.toLocaleString('en-US', { minimumFractionDigits: 3 })} ر
                        </p>
                      </div>
                      <Button
                        size="sm"
                        onClick={() => addToCart(product)}
                        className="bg-[#10B981] hover:bg-[#059669] text-white h-8 w-8 sm:h-9 sm:w-9 p-0 rounded-lg flex-shrink-0"
                      >
                        <Plus className="w-4 h-4" />
                      </Button>
                    </div>

                    {/* Stock Indicator */}
                    <div className="mt-2 flex items-center gap-1">
                      <div className={`w-2 h-2 rounded-full ${
                        product.stock > 50 ? 'bg-green-500' :
                        product.stock > 20 ? 'bg-yellow-500' :
                        'bg-red-500'
                      }`} />
                      <span className="text-[10px] text-gray-500">
                        {product.stock} متوفر
                      </span>
                    </div>
                  </div>
                </CardContent>
              </Card>
            ))}
          </div>

          {/* No Results Message */}
          {filteredProducts.length === 0 && (
            <div className="flex flex-col items-center justify-center py-12 text-gray-400">
              <Package className="w-16 h-16 mb-3" />
              <p>لا توجد منتجات</p>
              <p className="text-sm mt-1">جرب تغيير الفلتر أو البحث</p>
            </div>
          )}
        </div>
      </div>

      {/* Desktop Cart Sidebar - Hidden on Mobile */}
      <div className="hidden lg:flex w-[420px] bg-white border-r border-gray-200 flex-col">
        <CartContent />
      </div>

      {/* Mobile FAB (Floating Action Button) - Shown only on Mobile */}
      <Sheet open={isCartOpen} onOpenChange={setIsCartOpen}>
        <SheetTrigger asChild>
          <Button 
            className="lg:hidden fixed bottom-6 left-6 w-16 h-16 rounded-full bg-[#5B21B6] hover:bg-[#4C1D95] text-white shadow-lg z-50 p-0"
          >
            <div className="relative">
              <ShoppingCart className="w-6 h-6" />
              {itemsCount > 0 && (
                <Badge className="absolute -top-2 -right-2 bg-[#EC4899] text-white text-xs min-w-[20px] h-5 flex items-center justify-center p-1">
                  {itemsCount}
                </Badge>
              )}
            </div>
          </Button>
        </SheetTrigger>
        <SheetContent side="left" className="w-full sm:w-[420px] p-0 flex flex-col">
          <SheetTitle className="sr-only">سلة التسوق</SheetTitle>
          <SheetDescription className="sr-only">
            عرض وإدارة المنتجات في سلة التسوق الخاصة بك
          </SheetDescription>
          <CartContent />
        </SheetContent>
      </Sheet>
    </div>
  );
}

