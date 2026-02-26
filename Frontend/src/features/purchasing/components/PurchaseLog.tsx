import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import { Search, Eye, Printer, RotateCcw, Calendar, Download, Plus, ShoppingCart, PackageMinus, TrendingUp, X, Trash2 } from 'lucide-react';
import { Input } from '@/shared/components/ui/input';
import { Button } from '@/shared/components/ui/button';
import { Badge } from '@/shared/components/ui/badge';
import { Textarea } from '@/shared/components/ui/textarea';
import { api } from '@/shared/lib/api/client';
import { API_ENDPOINTS } from '@/shared/lib/api/endpoints';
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
import {
  Dialog,
  DialogContent,
  DialogHeader,
  DialogTitle,
  DialogDescription,
} from '@/shared/components/ui/dialog';
import { ImageWithFallback } from '@/shared/components/ui/ImageWithFallback';

interface PurchaseInvoiceData {
   id: string;
   invoiceNumber: string;
   date: string;
   supplier: string;
   total: number;
   status: 'draft' | 'confirmed' | 'paid' | 'partially_paid' | 'overdue' | 'cancelled';
   products?: ProductInInvoice[];
 }

interface ProductInInvoice {
  id: string;
  name: string;
  image: string;
  quantity: number;
  purchasePrice: number;
  total: number;
}

interface AvailableProduct {
  id: string;
  name: string;
  image: string;
  barcode: string;
  currentStock: number;
  lastPurchasePrice: number;
}

export default function PurchaseLog() {
   const navigate = useNavigate();
   const [searchQuery, setSearchQuery] = useState('');
   const [dateRange, setDateRange] = useState('all');
   const [isNewInvoiceModalOpen, setIsNewInvoiceModalOpen] = useState(false);
   const [isReturnModalOpen, setIsReturnModalOpen] = useState(false);
   const [selectedInvoiceForReturn, setSelectedInvoiceForReturn] = useState<PurchaseInvoiceData | null>(null);
   const [isViewModalOpen, setIsViewModalOpen] = useState(false);
   const [selectedInvoice, setSelectedInvoice] = useState<PurchaseInvoiceData | null>(null);
   const [purchaseInvoices, setPurchaseInvoices] = useState<PurchaseInvoiceData[]>([]);
   const [loading, setLoading] = useState(true);
   const [error, setError] = useState<string | null>(null);

  // New Invoice Form State
  const [selectedSupplier, setSelectedSupplier] = useState('');
  const [invoiceDate, setInvoiceDate] = useState('');
  const [invoiceReference, setInvoiceReference] = useState('');
  const [productSearchQuery, setProductSearchQuery] = useState('');
  const [invoiceProducts, setInvoiceProducts] = useState<ProductInInvoice[]>([]);

  // Return Form State
  const [returnProducts, setReturnProducts] = useState<{[key: string]: number}>({});
  const [returnReason, setReturnReason] = useState('');

  // Fetch purchase invoices function
  const fetchPurchaseInvoices = async () => {
    try {
      console.log('DEBUG: PurchaseLog fetching purchase invoices');
      setLoading(true);
      setError(null);
      const response = await api.get(API_ENDPOINTS.PURCHASES.INVOICES.INDEX);
      console.log('DEBUG: PurchaseLog fetch successful', response.data);

      // Handle paginated response
      const invoicesData = response.data.data?.data || response.data.data || response.data;

      // Map backend data to frontend format
      const mappedInvoices = invoicesData.map((invoice: any) => ({
        id: invoice.id,
        invoiceNumber: invoice.invoice_number,
        date: new Date(invoice.invoice_date).toLocaleDateString('ar-SA', {
          year: 'numeric',
          month: '2-digit',
          day: '2-digit'
        }),
        supplier: invoice.supplier?.name || 'غير محدد',
        total: invoice.grand_total,
        status: invoice.status,
        products: invoice.items?.map((item: any) => ({
          id: item.id,
          name: item.product?.name || 'منتج غير محدد',
          image: '', // Backend doesn't provide image, can be added later
          quantity: item.quantity,
          purchasePrice: item.unit_price,
          total: item.total,
        })) || [],
      }));

      setPurchaseInvoices(mappedInvoices);
    } catch (err: any) {
      console.log('DEBUG: PurchaseLog fetch error:', err);
      setError(err.response?.data?.message || 'Failed to fetch purchase invoices');
    } finally {
      setLoading(false);
    }
  };

  // Fetch purchase invoices on component mount
  useEffect(() => {
    console.log('DEBUG: PurchaseLog component mounted');
    // Check for authentication token
    const token = localStorage.getItem('access_token') || sessionStorage.getItem('access_token');
    console.log('DEBUG: PurchaseLog token exists:', !!token);
    if (!token) {
      navigate('/login');
      return;
    }

    fetchPurchaseInvoices();
  }, [navigate]);

  // Available suppliers
  const suppliers = [
    { id: '1', name: 'شركة الأغذية المتحدة' },
    { id: '2', name: 'مؤسسة التوزيع الوطنية' },
    { id: '3', name: 'شركة المواد الغذائية الكبرى' },
    { id: '4', name: 'مؤسسة الإمدادات التجارية' },
    { id: '5', name: 'شركة التجهيزات الغذائية' },
  ];

  // Available products for purchase
  const availableProducts: AvailableProduct[] = [
    { id: '1', name: 'حليب المراعي 1 لتر', image: 'https://images.unsplash.com/photo-1563636619-e9143da7973b?w=100&h=100&fit=crop', barcode: '6281000001011', currentStock: 150, lastPurchasePrice: 6.50 },
    { id: '2', name: 'أرز بسمتي 5 كجم', image: 'https://images.unsplash.com/photo-1586201375761-83865001e31c?w=100&h=100&fit=crop', barcode: '6281000001028', currentStock: 200, lastPurchasePrice: 28.00 },
    { id: '3', name: 'زيت الزيتون 750 مل', image: 'https://images.unsplash.com/photo-1474979266404-7eaacbcd87c5?w=100&h=100&fit=crop', barcode: '6281000001035', currentStock: 85, lastPurchasePrice: 42.00 },
    { id: '4', name: 'شاي ليبتون 100 كيس', image: 'https://images.unsplash.com/photo-1597318112274-6f0d8b4fa8f8?w=100&h=100&fit=crop', barcode: '6281000001042', currentStock: 120, lastPurchasePrice: 18.50 },
    { id: '5', name: 'قهوة نسكافيه 200 جرام', image: 'https://images.unsplash.com/photo-1447933601403-0c6688de566e?w=100&h=100&fit=crop', barcode: '6281000001059', currentStock: 95, lastPurchasePrice: 35.00 },
    { id: '6', name: 'معجون أسنان كولجيت', image: 'https://images.unsplash.com/photo-1622597467836-f3c7ca9d2d2e?w=100&h=100&fit=crop', barcode: '6281000001066', currentStock: 60, lastPurchasePrice: 12.00 },
  ];


  // Filter invoices based on search query and date range
  const filteredInvoices = purchaseInvoices.filter((invoice) => {
    const matchesSearch =
      invoice.invoiceNumber.toLowerCase().includes(searchQuery.toLowerCase()) ||
      invoice.supplier.toLowerCase().includes(searchQuery.toLowerCase());

    let matchesDate = true;
    const today = new Date().toLocaleDateString('ar-SA', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit'
    });
    const yesterday = new Date(Date.now() - 86400000).toLocaleDateString('ar-SA', {
      year: 'numeric',
      month: '2-digit',
      day: '2-digit'
    });
    const currentMonth = new Date().getMonth() + 1;
    const currentYear = new Date().getFullYear();

    if (dateRange === 'today') {
      matchesDate = invoice.date === today;
    } else if (dateRange === 'week') {
      // Last 7 days
      const weekAgo = new Date(Date.now() - 7 * 86400000);
      const invoiceDate = new Date(invoice.date.split('/').reverse().join('-'));
      matchesDate = invoiceDate >= weekAgo;
    } else if (dateRange === 'month') {
      matchesDate = invoice.date.includes(`/${currentMonth.toString().padStart(2, '0')}/${currentYear}`);
    }

    return matchesSearch && matchesDate;
  });

  // Filter products for search
  const filteredAvailableProducts = availableProducts.filter(product =>
    product.name.toLowerCase().includes(productSearchQuery.toLowerCase()) ||
    product.barcode.includes(productSearchQuery)
  );

  const getStatusBadge = (status: string) => {
    switch (status) {
      case 'draft':
        return (
          <Badge className="bg-gray-500 hover:bg-gray-600 text-white">
            مسودة
          </Badge>
        );
      case 'confirmed':
        return (
          <Badge className="bg-[#10B981] hover:bg-[#059669] text-white">
            مؤكدة
          </Badge>
        );
      case 'paid':
        return (
          <Badge className="bg-[#3B82F6] hover:bg-[#2563EB] text-white">
            مدفوعة
          </Badge>
        );
      case 'partially_paid':
        return (
          <Badge className="bg-[#F59E0B] hover:bg-[#D97706] text-white">
            مدفوعة جزئياً
          </Badge>
        );
      case 'overdue':
        return (
          <Badge className="bg-red-500 hover:bg-red-600 text-white">
            متأخرة
          </Badge>
        );
      case 'cancelled':
        return (
          <Badge className="bg-gray-400 hover:bg-gray-500 text-white">
            ملغية
          </Badge>
        );
      default:
        return (
          <Badge className="bg-gray-400 text-white">
            {status}
          </Badge>
        );
    }
  };

  // Calculate totals
  const totalPurchases = filteredInvoices.reduce((sum, inv) => sum + inv.total, 0);
  const totalReturns = 0; // This would come from a returns array in a real app
  const netPurchases = totalPurchases - totalReturns;

  // Add product to invoice
  const addProductToInvoice = (product: AvailableProduct) => {
    const existingProduct = invoiceProducts.find(p => p.id === product.id);
    if (existingProduct) {
      alert('المنتج موجود بالفعل في الفاتورة');
      return;
    }

    const newProduct: ProductInInvoice = {
      id: product.id,
      name: product.name,
      image: product.image,
      quantity: 1,
      purchasePrice: product.lastPurchasePrice,
      total: product.lastPurchasePrice,
    };

    setInvoiceProducts([...invoiceProducts, newProduct]);
    setProductSearchQuery('');
  };

  // Update product quantity in invoice
  const updateProductQuantity = (productId: string, quantity: number) => {
    setInvoiceProducts(invoiceProducts.map(p => 
      p.id === productId 
        ? { ...p, quantity, total: quantity * p.purchasePrice }
        : p
    ));
  };

  // Update product price in invoice
  const updateProductPrice = (productId: string, price: number) => {
    setInvoiceProducts(invoiceProducts.map(p => 
      p.id === productId 
        ? { ...p, purchasePrice: price, total: p.quantity * price }
        : p
    ));
  };

  // Remove product from invoice
  const removeProductFromInvoice = (productId: string) => {
    setInvoiceProducts(invoiceProducts.filter(p => p.id !== productId));
  };

  // Calculate invoice total
  const invoiceTotal = invoiceProducts.reduce((sum, p) => sum + p.total, 0);

  // Handle save new invoice
  const handleSaveInvoice = async () => {
    if (!selectedSupplier || !invoiceDate || !invoiceReference) {
      alert('الرجاء ملء جميع الحقول المطلوبة');
      return;
    }

    if (invoiceProducts.length === 0) {
      alert('الرجاء إضافة منتج واحد على الأقل');
      return;
    }

    try {
      const invoiceData = {
        supplier_id: selectedSupplier,
        invoice_number: invoiceReference,
        invoice_date: invoiceDate,
        products: invoiceProducts.map(p => ({
          product_id: p.id,
          quantity: p.quantity,
          purchase_price: p.purchasePrice,
        })),
      };

      const response = await api.post(API_ENDPOINTS.PURCHASES.INVOICES.CREATE, invoiceData);

      // Refresh the list
      fetchPurchaseInvoices();

      // Reset form
      setSelectedSupplier('');
      setInvoiceDate('');
      setInvoiceReference('');
      setInvoiceProducts([]);
      setIsNewInvoiceModalOpen(false);

      alert('✅ تم حفظ الفاتورة بنجاح!');
    } catch (err: any) {
      alert(err.response?.data?.message || 'فشل في حفظ الفاتورة');
    }
  };

  // Handle return submission
  const handleSubmitReturn = () => {
    if (!returnReason.trim()) {
      alert('الرجاء إدخال سبب الإرجاع');
      return;
    }

    const returnedProducts = Object.entries(returnProducts).filter(([_, qty]) => qty > 0);
    if (returnedProducts.length === 0) {
      alert('الرجاء تحديد كمية للإرجاع على الأقل');
      return;
    }

    alert(`✅ تم تسجيل مرتجع المشتريات للفاتورة ${selectedInvoiceForReturn?.invoiceNumber} بنجاح!`);
    setIsReturnModalOpen(false);
    setReturnProducts({});
    setReturnReason('');
  };

  const handleExport = () => {
    alert('سيتم تصدير البيانات إلى ملف Excel');
  };

  return (
    <div className="p-6 bg-[#f4f6f8] min-h-screen" dir="rtl">
      {/* Header */}
      <div className="flex items-center justify-between mb-6">
        <div>
          <h1 className="text-[#5B21B6] mb-2">سجل فواتير المشتريات</h1>
          <p className="text-gray-600">
            إجمالي الفواتير: {loading ? '...' : filteredInvoices.length} فاتورة
          </p>
        </div>

        <div className="flex items-center gap-3">
          {/* Date Range Picker */}
          <div className="flex items-center gap-2">
            <Calendar className="w-5 h-5 text-gray-500" />
            <Select value={dateRange} onValueChange={setDateRange}>
              <SelectTrigger className="w-40 bg-white h-12 rounded-xl border-gray-200">
                <SelectValue />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="all">جميع الفترات</SelectItem>
                <SelectItem value="today">اليوم</SelectItem>
                <SelectItem value="week">آخر 7 أيام</SelectItem>
                <SelectItem value="month">هذا الشهر</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Export Button */}
          <Button
            onClick={handleExport}
            variant="outline"
            className="border-gray-300"
          >
            <Download className="ml-2 w-4 h-4" />
            تصدير Excel
          </Button>

          {/* New Invoice Button */}
          <Button
            onClick={() => setIsNewInvoiceModalOpen(true)}
            className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white"
          >
            <Plus className="ml-2 w-4 h-4" />
            فاتورة شراء جديدة
          </Button>
        </div>
      </div>

      {/* Vibrant KPI Cards - Horizontal Row */}
      <div className="flex items-stretch gap-4 mb-6">
        {/* Card 1: Total Purchases - Blue Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#3B82F6] via-[#2563EB] to-[#1E40AF]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <ShoppingCart className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي المشتريات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalPurchases.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال </p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 2: Total Returns - Orange Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#F59E0B] via-[#F97316] to-[#EA580C]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <PackageMinus className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">إجمالي المرتجعات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {totalReturns.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعودي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>

        {/* Card 3: Net Purchases - Green Gradient */}
        <div className="flex-1 relative overflow-hidden rounded-xl p-5 shadow-md bg-gradient-to-br from-[#10B981] via-[#059669] to-[#047857]">
          <div className="relative z-10 flex items-center gap-4">
            <div className="w-12 h-12 rounded-lg bg-white/20 backdrop-blur-sm flex items-center justify-center flex-shrink-0">
              <TrendingUp className="w-6 h-6 text-white" />
            </div>
            <div className="flex-1 min-w-0">
              <p className="text-white/90 text-xs mb-1">صافي المشتريات</p>
              <p className="text-white text-2xl font-bold tracking-tight truncate">
                {netPurchases.toLocaleString('en-US', { minimumFractionDigits: 2 })}
              </p>
              <p className="text-white/80 text-xs">ريال سعودي</p>
            </div>
          </div>
          {/* Decorative Elements */}
          <div className="absolute top-0 left-0 w-24 h-24 bg-white/10 rounded-full -translate-x-12 -translate-y-12"></div>
          <div className="absolute bottom-0 right-0 w-20 h-20 bg-white/10 rounded-full translate-x-10 translate-y-10"></div>
        </div>
      </div>

      {/* Search Bar */}
      <div className="mb-6">
        <div className="relative">
          <Search className="absolute right-4 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
          <Input
            type="text"
            placeholder="ابحث برقم الفاتورة أو اسم المورد..."
            value={searchQuery}
            onChange={(e) => setSearchQuery(e.target.value)}
            className="pr-12 bg-white h-12 rounded-xl border-gray-200"
          />
        </div>
      </div>

      {/* Loading State */}
      {loading && (
        <div className="bg-white rounded-xl shadow-sm border border-gray-200 p-8 text-center">
          <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-[#5B21B6] mx-auto mb-4"></div>
          <p className="text-gray-600">جاري تحميل فواتير المشتريات...</p>
        </div>
      )}

      {/* Error State */}
      {error && (
        <div className="bg-red-50 rounded-xl shadow-sm border border-red-200 p-6">
          <div className="flex items-center gap-3">
            <div className="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
              <X className="w-4 h-4 text-red-600" />
            </div>
            <div>
              <p className="text-red-800 font-semibold">خطأ في تحميل البيانات</p>
              <p className="text-red-600 text-sm">{error}</p>
            </div>
          </div>
          <Button
            onClick={() => window.location.reload()}
            className="mt-4 bg-red-600 hover:bg-red-700 text-white"
          >
            إعادة المحاولة
          </Button>
        </div>
      )}

      {/* Data Table */}
      {!loading && !error && (
        <div className="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
          <div className="overflow-x-auto">
            <Table>
              <TableHeader>
                <TableRow className="bg-gradient-to-r from-gray-50 to-gray-100 border-b border-gray-200">
                  <TableHead className="text-right text-gray-700">رقم الفاتورة</TableHead>
                  <TableHead className="text-right text-gray-700">تاريخ الفاتورة</TableHead>
                  <TableHead className="text-right text-gray-700">المورد</TableHead>
                  <TableHead className="text-right text-gray-700">المبلغ الإجمالي</TableHead>
                  <TableHead className="text-right text-gray-700">الحالة</TableHead>
                  <TableHead className="text-center text-gray-700">الإجراءات</TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredInvoices.length > 0 ? (
                filteredInvoices.map((invoice) => (
                  <TableRow 
                    key={invoice.id} 
                    className="hover:bg-gradient-to-r hover:from-blue-50/50 hover:to-transparent transition-colors border-b border-gray-100"
                  >
                    <TableCell>
                      <span className="text-[#5B21B6] font-semibold">
                        {invoice.invoiceNumber}
                      </span>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      <div className="flex items-center gap-2">
                        <Calendar className="w-4 h-4 text-gray-400" />
                        {invoice.date}
                      </div>
                    </TableCell>
                    <TableCell className="text-gray-700">
                      {invoice.supplier}
                    </TableCell>
                    <TableCell>
                      <span className="text-[#10B981] font-semibold">
                        {invoice.total.toLocaleString('en-US', {
                          minimumFractionDigits: 2,
                          maximumFractionDigits: 2,
                        })}{' '}
                        ريال
                      </span>
                    </TableCell>
                    <TableCell>{getStatusBadge(invoice.status)}</TableCell>
                    <TableCell>
                      <div className="flex items-center justify-center gap-2">
                        <button
                          onClick={() => {
                            setSelectedInvoice(invoice);
                            setIsViewModalOpen(true);
                          }}
                          className="p-2 hover:bg-[#5B21B6]/10 rounded-lg transition-colors group"
                          title="عرض التفاصيل"
                        >
                          <Eye className="w-4 h-4 text-gray-600 group-hover:text-[#5B21B6]" />
                        </button>
                        <button
                          onClick={() => {
                            alert(`📄 جاري طباعة الفاتورة: ${invoice.invoiceNumber}`);
                            window.print();
                          }}
                          className="p-2 hover:bg-blue-50 rounded-lg transition-colors group"
                          title="طباعة"
                        >
                          <Printer className="w-4 h-4 text-gray-600 group-hover:text-blue-600" />
                        </button>
                        <button
                          onClick={() => {
                            setSelectedInvoiceForReturn(invoice);
                            setReturnProducts({});
                            setReturnReason('');
                            setIsReturnModalOpen(true);
                          }}
                          className="p-2 hover:bg-orange-50 rounded-lg transition-colors group"
                          title="إنشاء مرتجع"
                        >
                          <RotateCcw className="w-4 h-4 text-gray-600 group-hover:text-[#F59E0B]" />
                        </button>
                      </div>
                    </TableCell>
                  </TableRow>
                ))
              ) : (
                <TableRow>
                  <TableCell colSpan={6} className="text-center py-12">
                    <div className="flex flex-col items-center justify-center text-gray-400">
                      <Search className="w-12 h-12 mb-3 opacity-50" />
                      <p className="text-gray-500">لا توجد فواتير تطابق البحث</p>
                      <p className="text-sm text-gray-400 mt-1">جرب تغيير معايير البحث أو الفلتر</p>
                    </div>
                  </TableCell>
                </TableRow>
                )}
              </TableBody>
            </Table>
          </div>
        </div>
      )}

      {/* Pagination */}
      {!loading && !error && filteredInvoices.length > 0 && (
        <div className="mt-6 flex items-center justify-between">
          <div className="text-gray-600 text-sm">
            عرض <span className="font-semibold text-[#5B21B6]">{filteredInvoices.length}</span> من أصل{' '}
            <span className="font-semibold text-[#5B21B6]">{purchaseInvoices.length}</span> فاتورة
          </div>
          <div className="flex items-center gap-2">
            <Button variant="outline" size="sm" disabled className="border-gray-300">
              السابق
            </Button>
            <Button variant="outline" size="sm" className="border-gray-300 bg-[#5B21B6] text-white hover:bg-[#5B21B6]">
              1
            </Button>
            <Button variant="outline" size="sm" disabled className="border-gray-300">
              التالي
            </Button>
          </div>
        </div>
      )}

      {/* New Purchase Invoice Modal */}
      <Dialog open={isNewInvoiceModalOpen} onOpenChange={setIsNewInvoiceModalOpen}>
        <DialogContent className="max-w-4xl max-h-[90vh] overflow-y-auto" dir="rtl">
          <DialogHeader>
            <div className="flex items-center gap-3">
              <div className="w-12 h-12 rounded-xl bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center">
                <ShoppingCart className="w-6 h-6 text-white" />
              </div>
              <div>
                <DialogTitle className="text-2xl text-[#5B21B6]">فاتورة شراء جديدة</DialogTitle>
                <DialogDescription className="text-gray-600">
                  قم بإنشاء فاتورة شراء جديدة من المورد
                </DialogDescription>
              </div>
            </div>
          </DialogHeader>

          <div className="space-y-6 mt-6">
            {/* Supplier & Invoice Info */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div className="space-y-2">
                <label className="text-sm text-gray-700">المورد *</label>
                <Select value={selectedSupplier} onValueChange={setSelectedSupplier}>
                  <SelectTrigger>
                    <SelectValue placeholder="اختر المورد" />
                  </SelectTrigger>
                  <SelectContent>
                    {suppliers.map((supplier) => (
                      <SelectItem key={supplier.id} value={supplier.id}>
                        {supplier.name}
                      </SelectItem>
                    ))}
                  </SelectContent>
                </Select>
              </div>

              <div className="space-y-2">
                <label className="text-sm text-gray-700">تاريخ الفاتورة *</label>
                <Input
                  type="date"
                  value={invoiceDate}
                  onChange={(e) => setInvoiceDate(e.target.value)}
                />
              </div>

              <div className="space-y-2">
                <label className="text-sm text-gray-700">رقم المرجع *</label>
                <Input
                  type="text"
                  placeholder="PO-2025-0046"
                  value={invoiceReference}
                  onChange={(e) => setInvoiceReference(e.target.value)}
                />
              </div>
            </div>

            {/* Product Search */}
            <div className="space-y-2">
              <label className="text-sm text-gray-700">إضافة منتجات</label>
              <div className="relative">
                <Search className="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-5 h-5" />
                <Input
                  type="text"
                  placeholder="ابحث عن منتج بالاسم أو الباركود..."
                  value={productSearchQuery}
                  onChange={(e) => setProductSearchQuery(e.target.value)}
                  className="pr-10"
                />
              </div>
              
              {productSearchQuery && filteredAvailableProducts.length > 0 && (
                <div className="absolute z-10 w-full mt-2 bg-white border border-gray-200 rounded-lg shadow-lg max-h-60 overflow-y-auto">
                  {filteredAvailableProducts.map((product) => (
                    <button
                      key={product.id}
                      onClick={() => addProductToInvoice(product)}
                      className="w-full flex items-center gap-3 p-3 hover:bg-gray-50 transition-colors text-right border-b last:border-b-0"
                    >
                      <ImageWithFallback
                        src={product.image}
                        alt={product.name}
                        className="w-12 h-12 object-cover rounded-lg"
                      />
                      <div className="flex-1">
                        <div className="text-gray-900">{product.name}</div>
                        <div className="text-sm text-gray-500">
                          {product.barcode} • آخر سعر: {product.lastPurchasePrice.toFixed(2)} ريال
                        </div>
                      </div>
                    </button>
                  ))}
                </div>
              )}
            </div>

            {/* Products Table */}
            {invoiceProducts.length > 0 && (
              <div className="border border-gray-200 rounded-lg overflow-hidden">
                <div className="bg-gray-50 px-4 py-3 border-b border-gray-200">
                  <h3 className="font-semibold text-gray-900">المنتجات المضافة</h3>
                </div>
                <div className="overflow-x-auto">
                  <Table>
                    <TableHeader>
                      <TableRow className="bg-gray-50">
                        <TableHead className="text-right">المنتج</TableHead>
                        <TableHead className="text-right">الكمية</TableHead>
                        <TableHead className="text-right">سعر الشراء</TableHead>
                        <TableHead className="text-right">الإجمالي</TableHead>
                        <TableHead className="text-center">إجراء</TableHead>
                      </TableRow>
                    </TableHeader>
                    <TableBody>
                      {invoiceProducts.map((product) => (
                        <TableRow key={product.id}>
                          <TableCell>
                            <div className="flex items-center gap-3">
                              <ImageWithFallback
                                src={product.image}
                                alt={product.name}
                                className="w-10 h-10 object-cover rounded-lg"
                              />
                              <span className="text-gray-900">{product.name}</span>
                            </div>
                          </TableCell>
                          <TableCell>
                            <Input
                              type="number"
                              min="1"
                              value={product.quantity}
                              onChange={(e) => updateProductQuantity(product.id, parseInt(e.target.value) || 1)}
                              className="w-20"
                            />
                          </TableCell>
                          <TableCell>
                            <Input
                              type="number"
                              step="0.01"
                              min="0"
                              value={product.purchasePrice}
                              onChange={(e) => updateProductPrice(product.id, parseFloat(e.target.value) || 0)}
                              className="w-24"
                            />
                          </TableCell>
                          <TableCell>
                            <span className="text-[#10B981] font-semibold">
                              {product.total.toFixed(2)} ريال
                            </span>
                          </TableCell>
                          <TableCell>
                            <button
                              onClick={() => removeProductFromInvoice(product.id)}
                              className="p-2 hover:bg-red-50 rounded-lg transition-colors mx-auto block"
                            >
                              <Trash2 className="w-4 h-4 text-red-600" />
                            </button>
                          </TableCell>
                        </TableRow>
                      ))}
                    </TableBody>
                  </Table>
                </div>
              </div>
            )}

            {/* Total */}
            <div className="bg-gradient-to-r from-green-50 to-blue-50 rounded-xl p-6 border border-green-200">
              <div className="flex items-center justify-between">
                <span className="text-lg font-semibold text-gray-900">المبلغ الإجمالي:</span>
                <span className="text-3xl font-bold text-[#10B981]">
                  {invoiceTotal.toLocaleString('en-US', { minimumFractionDigits: 2 })} ريال
                </span>
              </div>
            </div>
          </div>

          {/* Modal Footer */}
          <div className="flex items-center gap-3 justify-start mt-8 pt-6 border-t border-gray-200">
            <Button
              onClick={handleSaveInvoice}
              disabled={!selectedSupplier || !invoiceDate || !invoiceReference || invoiceProducts.length === 0}
              className="bg-[#5B21B6] hover:bg-[#4C1D95] text-white"
            >
              <ShoppingCart className="w-4 h-4 ml-2" />
              حفظ الفاتورة
            </Button>
            <Button
              onClick={() => {
                setIsNewInvoiceModalOpen(false);
                setInvoiceProducts([]);
                setSelectedSupplier('');
                setInvoiceDate('');
                setInvoiceReference('');
              }}
              variant="outline"
              className="text-gray-600"
            >
              إلغاء
            </Button>
          </div>
        </DialogContent>
      </Dialog>

      {/* Purchase Return Modal */}
      <Dialog open={isReturnModalOpen} onOpenChange={setIsReturnModalOpen}>
        <DialogContent className="max-w-3xl max-h-[90vh] overflow-y-auto" dir="rtl">
          <DialogHeader>
            <div className="flex items-center gap-3">
              <div className="w-12 h-12 rounded-xl bg-gradient-to-br from-[#F59E0B] to-[#EA580C] flex items-center justify-center">
                <RotateCcw className="w-6 h-6 text-white" />
              </div>
              <div>
                <DialogTitle className="text-2xl text-[#F59E0B]">
                  إنشاء مرتجع مشتريات
                </DialogTitle>
                <DialogDescription className="text-gray-600">
                  فاتورة: {selectedInvoiceForReturn?.invoiceNumber}
                </DialogDescription>
              </div>
            </div>
          </DialogHeader>

          {selectedInvoiceForReturn && (
            <div className="space-y-6 mt-6">
              {/* Invoice Info */}
              <div className="bg-orange-50 rounded-xl p-4 border border-orange-200">
                <div className="grid grid-cols-2 gap-4">
                  <div>
                    <p className="text-sm text-gray-600">المورد</p>
                    <p className="font-semibold text-gray-900">{selectedInvoiceForReturn.supplier}</p>
                  </div>
                  <div>
                    <p className="text-sm text-gray-600">التاريخ</p>
                    <p className="font-semibold text-gray-900">{selectedInvoiceForReturn.date}</p>
                  </div>
                </div>
              </div>

              {/* Products to Return */}
              {selectedInvoiceForReturn.products && selectedInvoiceForReturn.products.length > 0 ? (
                <div className="border border-gray-200 rounded-lg overflow-hidden">
                  <div className="bg-gray-50 px-4 py-3 border-b border-gray-200">
                    <h3 className="font-semibold text-gray-900">المنتجات المراد إرجاعها</h3>
                  </div>
                  <div className="overflow-x-auto">
                    <Table>
                      <TableHeader>
                        <TableRow className="bg-gray-50">
                          <TableHead className="text-right">المنتج</TableHead>
                          <TableHead className="text-right">الكمية الأصلية</TableHead>
                          <TableHead className="text-right">كمية الإرجاع</TableHead>
                          <TableHead className="text-right">سعر الوحدة</TableHead>
                          <TableHead className="text-right">إجمالي الإرجاع</TableHead>
                        </TableRow>
                      </TableHeader>
                      <TableBody>
                        {selectedInvoiceForReturn.products.map((product) => (
                          <TableRow key={product.id}>
                            <TableCell>
                              <div className="flex items-center gap-3">
                                <ImageWithFallback
                                  src={product.image}
                                  alt={product.name}
                                  className="w-10 h-10 object-cover rounded-lg"
                                />
                                <span className="text-gray-900">{product.name}</span>
                              </div>
                            </TableCell>
                            <TableCell className="text-gray-700">
                              {product.quantity}
                            </TableCell>
                            <TableCell>
                              <Input
                                type="number"
                                min="0"
                                max={product.quantity}
                                value={returnProducts[product.id] || 0}
                                onChange={(e) => setReturnProducts({
                                  ...returnProducts,
                                  [product.id]: Math.min(parseInt(e.target.value) || 0, product.quantity)
                                })}
                                className="w-20"
                              />
                            </TableCell>
                            <TableCell className="text-gray-700">
                              {product.purchasePrice.toFixed(2)} ريال
                            </TableCell>
                            <TableCell>
                              <span className="text-[#F59E0B] font-semibold">
                                {((returnProducts[product.id] || 0) * product.purchasePrice).toFixed(2)} ريال
                              </span>
                            </TableCell>
                          </TableRow>
                        ))}
                      </TableBody>
                    </Table>
                  </div>
                </div>
              ) : (
                <div className="bg-gray-50 rounded-xl p-6 text-center">
                  <p className="text-gray-500">لا توجد منتجات مسجلة في هذه الفاتورة</p>
                </div>
              )}

              {/* Return Reason */}
              <div className="space-y-2">
                <label className="text-sm text-gray-700">سبب الإرجاع *</label>
                <Textarea
                  placeholder="أدخل سبب إرجاع المشتريات..."
                  value={returnReason}
                  onChange={(e) => setReturnReason(e.target.value)}
                  rows={4}
                  className="resize-none"
                />
              </div>

              {/* Total Return Amount */}
              {selectedInvoiceForReturn.products && (
                <div className="bg-gradient-to-r from-orange-50 to-red-50 rounded-xl p-6 border border-orange-200">
                  <div className="flex items-center justify-between">
                    <span className="text-lg font-semibold text-gray-900">إجمالي المرتجع:</span>
                    <span className="text-3xl font-bold text-[#F59E0B]">
                      {selectedInvoiceForReturn.products
                        .reduce((sum, product) => sum + ((returnProducts[product.id] || 0) * product.purchasePrice), 0)
                        .toLocaleString('en-US', { minimumFractionDigits: 2 })} ريال
                    </span>
                  </div>
                </div>
              )}
            </div>
          )}

          {/* Modal Footer */}
          <div className="flex items-center gap-3 justify-start mt-8 pt-6 border-t border-gray-200">
            <Button
              onClick={handleSubmitReturn}
              disabled={!returnReason.trim()}
              className="bg-[#F59E0B] hover:bg-[#D97706] text-white"
            >
              <RotateCcw className="w-4 h-4 ml-2" />
              تأكيد الإرجاع
            </Button>
            <Button
              onClick={() => {
                setIsReturnModalOpen(false);
                setReturnProducts({});
                setReturnReason('');
              }}
              variant="outline"
              className="text-gray-600"
            >
              إلغاء
            </Button>
          </div>
        </DialogContent>
      </Dialog>

      {/* View Invoice Details Modal */}
      <Dialog open={isViewModalOpen} onOpenChange={setIsViewModalOpen}>
        <DialogContent className="max-w-3xl max-h-[90vh] overflow-y-auto" dir="rtl">
          <DialogHeader>
            <DialogTitle className="text-2xl text-[#5B21B6]">تفاصيل فاتورة المشتريات</DialogTitle>
            <DialogDescription className="text-gray-600">
              معلومات كاملة عن الفاتورة
            </DialogDescription>
          </DialogHeader>

          {selectedInvoice && (
            <div className="space-y-6 mt-6">
              {/* Invoice Header Info */}
              <div className="grid grid-cols-2 gap-4">
                <div className="bg-purple-50 rounded-xl p-4 border border-purple-200">
                  <p className="text-sm text-gray-600 mb-1">رقم الفاتورة</p>
                  <p className="text-xl font-bold text-[#5B21B6]">{selectedInvoice.invoiceNumber}</p>
                </div>
                <div className="bg-blue-50 rounded-xl p-4 border border-blue-200">
                  <p className="text-sm text-gray-600 mb-1">التاريخ</p>
                  <p className="text-xl font-bold text-blue-600">{selectedInvoice.date}</p>
                </div>
              </div>

              <div className="bg-gray-50 rounded-xl p-4 border border-gray-200">
                <p className="text-sm text-gray-600 mb-1">المورد</p>
                <p className="text-lg font-semibold text-gray-900">{selectedInvoice.supplier}</p>
              </div>

              {/* Products */}
              {selectedInvoice.products && selectedInvoice.products.length > 0 && (
                <div className="border border-gray-200 rounded-lg overflow-hidden">
                  <div className="bg-gray-50 px-4 py-3 border-b border-gray-200">
                    <h3 className="font-semibold text-gray-900">المنتجات</h3>
                  </div>
                  <div className="overflow-x-auto">
                    <Table>
                      <TableHeader>
                        <TableRow className="bg-gray-50">
                          <TableHead className="text-right">المنتج</TableHead>
                          <TableHead className="text-right">الكمية</TableHead>
                          <TableHead className="text-right">سعر الشراء</TableHead>
                          <TableHead className="text-right">الإجمالي</TableHead>
                        </TableRow>
                      </TableHeader>
                      <TableBody>
                        {selectedInvoice.products.map((product) => (
                          <TableRow key={product.id}>
                            <TableCell>
                              <div className="flex items-center gap-3">
                                <ImageWithFallback
                                  src={product.image}
                                  alt={product.name}
                                  className="w-10 h-10 object-cover rounded-lg"
                                />
                                <span className="text-gray-900">{product.name}</span>
                              </div>
                            </TableCell>
                            <TableCell className="text-gray-700">{product.quantity}</TableCell>
                            <TableCell className="text-gray-700">{product.purchasePrice.toFixed(2)} ريال</TableCell>
                            <TableCell>
                              <span className="text-[#10B981] font-semibold">
                                {product.total.toFixed(2)} ريال
                              </span>
                            </TableCell>
                          </TableRow>
                        ))}
                      </TableBody>
                    </Table>
                  </div>
                </div>
              )}

              {/* Status & Total */}
              <div className="grid grid-cols-2 gap-4">
                <div className="bg-blue-50 rounded-xl p-4 border border-blue-200">
                  <p className="text-sm text-gray-600 mb-2">الحالة</p>
                  {getStatusBadge(selectedInvoice.status)}
                </div>
                <div className="bg-green-50 rounded-xl p-4 border border-green-200">
                  <p className="text-sm text-gray-600 mb-1">المبلغ الإجمالي</p>
                  <p className="text-2xl font-bold text-[#10B981]">
                    {selectedInvoice.total.toLocaleString('en-US', { minimumFractionDigits: 2 })} ريال
                  </p>
                </div>
              </div>
            </div>
          )}

          {/* Modal Footer */}
          <div className="flex items-center gap-3 justify-start mt-8 pt-6 border-t border-gray-200">
            <Button
              onClick={() => {
                alert('📄 جاري طباعة الفاتورة...');
                window.print();
              }}
              className="bg-blue-600 hover:bg-blue-700 text-white"
            >
              <Printer className="w-4 h-4 ml-2" />
              طباعة
            </Button>
            <Button
              onClick={() => setIsViewModalOpen(false)}
              variant="outline"
              className="text-gray-600"
            >
              إغلاق
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </div>
  );
}

