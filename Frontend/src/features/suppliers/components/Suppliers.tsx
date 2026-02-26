import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Pencil, Trash2, Package, Building2, Users, Boxes } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';
import AddSupplierModal from './AddSupplierModal';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

// API Hooks
import { useSuppliers, useDeleteSupplier } from '../../hooks/useSuppliers';
import { type Supplier } from '../../api/suppliers.api';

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
    supplier.name.includes(searchQuery) ||
    supplier.contact_person?.includes(searchQuery) ||
    supplier.phone?.includes(searchQuery) ||
    supplier.email?.includes(searchQuery)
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
            placeholder="🔍 ابحث بالاسم أو المنتج..."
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

  if (isLoading) return <div>جاري تحميل الموردين...</div>;

  return (
    <div dir="rtl">
      {/* ✅ StatsCards - 3 بطاقات */}
      <div className="flex flex-wrap gap-4 mb-6">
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
      </div>

      {/* ═══════════ Desktop Table ═══════════ */}
      <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
        <Table>
          <TableHeader>
            <TableRow className="bg-gray-50 border-b border-gray-200">
              <TableHead className="text-right text-gray-700 font-semibold py-4">اسم المورد</TableHead>
              <TableHead className="text-right text-gray-700 font-semibold">الشخص المسؤول</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold">رقم الجوال</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold">البريد الإلكتروني</TableHead>
              <TableHead className="text-center text-gray-700 font-semibold w-24">إجراءات</TableHead>
            </TableRow>
          </TableHeader>
          <TableBody>
            {filteredSuppliers.length === 0 ? (
              <TableRow>
                <TableCell colSpan={5}>
                  <EmptyState icon="search" title="لا توجد نتائج" message="جرب تغيير كلمات البحث" />
                </TableCell>
              </TableRow>
            ) : (
              filteredSuppliers.map((supplier) => (
                <TableRow key={supplier.id} className="hover:bg-gray-50 transition-colors">
                  <TableCell className="py-3">
                    <div className="flex items-center gap-3">
                      <div className="w-10 h-10 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center">
                        <Package className="w-5 h-5 text-white" />
                      </div>
                      <span className="font-medium text-gray-900">{supplier.name}</span>
                    </div>
                  </TableCell>
                  <TableCell className="text-gray-700">{supplier.contact_person || '-'}</TableCell>
                  <TableCell className="text-center text-gray-600" dir="ltr">{supplier.phone || '-'}</TableCell>
                  <TableCell className="text-center text-gray-600" dir="ltr">{supplier.email || '-'}</TableCell>
                  <TableCell>
                    <div className="flex items-center justify-center gap-1">
                      <Button
                        size="sm"
                        variant="ghost"
                        onClick={() => handleEditSupplier(supplier)}
                        className="text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0"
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

      {/* ═══════════ Mobile Cards ═══════════ */}
      <div className="md:hidden space-y-4">
        {filteredSuppliers.length === 0 ? (
          <Card>
            <CardContent className="py-8">
              <EmptyState icon="search" title="لا توجد نتائج" message="جرب تغيير كلمات البحث" />
            </CardContent>
          </Card>
        ) : (
          filteredSuppliers.map((supplier) => (
            <Card key={supplier.id} className="overflow-hidden">
              <CardContent className="p-4">
                <div className="flex items-center justify-between mb-3">
                  <div className="flex items-center gap-3">
                    <div className="w-12 h-12 rounded-full bg-gradient-to-br from-[#5B21B6] to-[#7C3AED] flex items-center justify-center">
                      <Package className="w-6 h-6 text-white" />
                    </div>
                    <div>
                      <p className="font-semibold text-gray-900">{supplier.name}</p>
                      <p className="text-sm text-gray-500">{supplier.contact_person}</p>
                    </div>
                  </div>
                  <div className="flex gap-1">
                    <Button size="sm" variant="ghost" onClick={() => handleEditSupplier(supplier)} className="h-8 w-8 p-0">
                      <Pencil className="w-4 h-4 text-[#5B21B6]" />
                    </Button>
                    <Button size="sm" variant="ghost" onClick={() => handleDeleteSupplier(supplier.id)} className="h-8 w-8 p-0">
                      <Trash2 className="w-4 h-4 text-gray-500" />
                    </Button>
                  </div>
                </div>
                <div className="grid grid-cols-2 gap-2 text-sm mb-3">
                  <div className="text-gray-600">📞 {supplier.phone || '-'}</div>
                  <div className="text-gray-600 truncate">📧 {supplier.email || '-'}</div>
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
