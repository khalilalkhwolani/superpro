import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Pencil, Trash2, Package, Building2, Users, Phone, Mail, MapPin } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';
import AddSupplierModal from './AddSupplierModal';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

// API Hooks
import { useSuppliers, useDeleteSupplier } from '../hooks/useSuppliers';
import { type Supplier } from '../api/suppliers.api';

export default function Suppliers() {
    const { setConfig, resetConfig } = useSubHeader();
    const [isAddModalOpen, setIsAddModalOpen] = useState(false);
    const [searchQuery, setSearchQuery] = useState('');
    const [editingSupplier, setEditingSupplier] = useState<Supplier | null>(null);

    // API Hooks
    const { data: suppliersData, isLoading } = useSuppliers({ per_page: 50 });
    const deleteSupplierMutation = useDeleteSupplier();

    const suppliers = suppliersData?.data || [];

    const filteredSuppliers = suppliers.filter(supplier =>
        supplier.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
        supplier.contact_person?.toLowerCase().includes(searchQuery.toLowerCase()) ||
        supplier.phone?.includes(searchQuery) ||
        supplier.email?.toLowerCase().includes(searchQuery.toLowerCase())
    );

    // Stats
    const activeSuppliers = suppliers.filter(s => s.is_active !== false).length;

    // ✅ SubHeader Configuration
    useEffect(() => {
        setConfig({
            title: 'إدارة الموردين',
            icon: '🏭',
            description: `عرض وإدارة بيانات الموردين - ${suppliers.length} مورد`,
            visible: true,
            actions: (
                <>
                    <SearchBar
                        value={searchQuery}
                        onChange={setSearchQuery}
                        placeholder="🔍 ابحث بالاسم، الهاتف، أو البريد..."
                    />
                    <ActionButton
                        label="مورد جديد"
                        onClick={() => {
                            setEditingSupplier(null);
                            setIsAddModalOpen(true);
                        }}
                        icon="plus"
                        variant="success"
                    />
                </>
            ),
        });

        return () => resetConfig();
    }, [searchQuery, suppliers.length, setConfig, resetConfig]);

    const handleEditSupplier = (supplier: Supplier) => {
        setEditingSupplier(supplier);
        setIsAddModalOpen(true);
    };

    const handleDeleteSupplier = (id: number) => {
        if (confirm('هل أنت متأكد من حذف هذا المورد؟')) {
            deleteSupplierMutation.mutate(id);
        }
    };

    if (isLoading) return <div className="p-8 text-center text-gray-500">جاري تحميل الموردين...</div>;

    return (
        <div dir="rtl" className="space-y-6">
            {/* ✅ StatsCards */}
            <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                <StatsCard
                    title="إجمالي الموردين"
                    value={suppliers.length.toString()}
                    icon={Building2}
                    color="indigo"
                />
                <StatsCard
                    title="الموردين النشطين"
                    value={activeSuppliers.toString()}
                    icon={Users}
                    color="emerald"
                />
                <StatsCard
                    title="الموردين الجدد (هذا الشهر)"
                    value={suppliers.filter(s => new Date(s.created_at) > new Date(new Date().setDate(1))).length.toString()}
                    icon={Package}
                    color="blue"
                />
            </div>

            {/* ═══════════ Desktop Table ═══════════ */}
            <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50/50 border-b border-gray-200">
                            <TableHead className="text-right font-semibold py-4 w-[250px]">اسم المورد</TableHead>
                            <TableHead className="text-right font-semibold">معلومات الاتصال</TableHead>
                            <TableHead className="text-right font-semibold">العنوان</TableHead>
                            <TableHead className="text-center font-semibold w-[100px]">الحالة</TableHead>
                            <TableHead className="text-center font-semibold w-[120px]">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredSuppliers.length === 0 ? (
                            <TableRow>
                                <TableCell colSpan={5} className="h-[300px]">
                                    <EmptyState
                                        icon="search"
                                        title="لا توجد نتائج"
                                        message={searchQuery ? "لم يتم العثور على موردين مطابقين للبحث" : "قم بإضافة موردين جدد للبدء"}
                                    />
                                </TableCell>
                            </TableRow>
                        ) : (
                            filteredSuppliers.map((supplier) => (
                                <TableRow key={supplier.id} className="group hover:bg-gray-50/50 transition-colors">
                                    <TableCell className="py-4">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-sm">
                                                <Building2 className="w-5 h-5 text-white" />
                                            </div>
                                            <div>
                                                <p className="font-semibold text-gray-900">{supplier.name}</p>
                                                <p className="text-xs text-gray-500">{supplier.contact_person}</p>
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <div className="space-y-1">
                                            {supplier.phone && (
                                                <div className="flex items-center gap-2 text-sm text-gray-600">
                                                    <Phone className="w-3 h-3" />
                                                    <span dir="ltr">{supplier.phone}</span>
                                                </div>
                                            )}
                                            {supplier.email && (
                                                <div className="flex items-center gap-2 text-sm text-gray-600">
                                                    <Mail className="w-3 h-3" />
                                                    <span className="truncate max-w-[200px]">{supplier.email}</span>
                                                </div>
                                            )}
                                        </div>
                                    </TableCell>
                                    <TableCell>
                                        <div className="flex items-start gap-2 text-sm text-gray-600 max-w-[250px]">
                                            <MapPin className="w-3 h-3 mt-1 shrink-0" />
                                            <span className="truncate">{supplier.address || '-'}</span>
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center">
                                        <Badge variant={supplier.is_active !== false ? 'default' : 'secondary'} className={supplier.is_active !== false ? 'bg-emerald-100 text-emerald-700 hover:bg-emerald-200' : 'bg-gray-100 text-gray-700'}>
                                            {supplier.is_active !== false ? 'نشط' : 'غير نشط'}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <div className="flex items-center justify-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <Button
                                                size="sm"
                                                variant="ghost"
                                                onClick={() => handleEditSupplier(supplier)}
                                                className="h-8 w-8 p-0 text-indigo-600 hover:bg-indigo-50 hover:text-indigo-700"
                                            >
                                                <Pencil className="w-4 h-4" />
                                            </Button>
                                            <Button
                                                size="sm"
                                                variant="ghost"
                                                onClick={() => handleDeleteSupplier(supplier.id)}
                                                className="h-8 w-8 p-0 text-gray-400 hover:bg-red-50 hover:text-red-600"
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

            {/* ═══════════ Mobile Cards ═══════════ */}
            <div className="md:hidden space-y-4">
                {filteredSuppliers.length === 0 ? (
                    <EmptyState icon="search" title="لا توجد نتائج" message="جرب تغيير كلمات البحث" />
                ) : (
                    filteredSuppliers.map((supplier) => (
                        <Card key={supplier.id} className="overflow-hidden border-gray-200">
                            <CardContent className="p-4">
                                <div className="flex items-start justify-between mb-4">
                                    <div className="flex items-center gap-3">
                                        <div className="w-12 h-12 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shadow-sm">
                                            <Building2 className="w-6 h-6 text-white" />
                                        </div>
                                        <div>
                                            <h3 className="font-bold text-gray-900">{supplier.name}</h3>
                                            <p className="text-sm text-gray-500">{supplier.contact_person}</p>
                                        </div>
                                    </div>
                                    <Badge variant={supplier.is_active !== false ? 'default' : 'secondary'} className={supplier.is_active !== false ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-700'}>
                                        {supplier.is_active !== false ? 'نشط' : 'غير نشط'}
                                    </Badge>
                                </div>

                                <div className="space-y-2 mb-4 bg-gray-50 p-3 rounded-lg">
                                    {supplier.phone && (
                                        <div className="flex items-center gap-2 text-sm text-gray-600">
                                            <Phone className="w-4 h-4 text-indigo-500" />
                                            <span dir="ltr">{supplier.phone}</span>
                                        </div>
                                    )}
                                    {supplier.email && (
                                        <div className="flex items-center gap-2 text-sm text-gray-600">
                                            <Mail className="w-4 h-4 text-indigo-500" />
                                            <span className="truncate">{supplier.email}</span>
                                        </div>
                                    )}
                                    {supplier.address && (
                                        <div className="flex items-center gap-2 text-sm text-gray-600">
                                            <MapPin className="w-4 h-4 text-indigo-500" />
                                            <span className="truncate">{supplier.address}</span>
                                        </div>
                                    )}
                                </div>

                                <div className="flex gap-2 pt-2 border-t border-gray-100">
                                    <Button
                                        variant="outline"
                                        className="flex-1 border-indigo-200 text-indigo-700 hover:bg-indigo-50"
                                        onClick={() => handleEditSupplier(supplier)}
                                    >
                                        <Pencil className="w-4 h-4 ml-2" /> تعديل
                                    </Button>
                                    <Button
                                        variant="outline"
                                        className="flex-1 border-red-200 text-red-700 hover:bg-red-50"
                                        onClick={() => handleDeleteSupplier(supplier.id)}
                                    >
                                        <Trash2 className="w-4 h-4 ml-2" /> حذف
                                    </Button>
                                </div>
                            </CardContent>
                        </Card>
                    ))
                )}
            </div>

            <AddSupplierModal
                isOpen={isAddModalOpen}
                onClose={() => {
                    setIsAddModalOpen(false);
                    setEditingSupplier(null);
                }}
                supplier={editingSupplier}
            />
        </div>
    );
}
