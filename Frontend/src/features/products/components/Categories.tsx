import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Pencil, Trash2, FolderTree, Layers, Package, Tag } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

// Modal
import AddCategoryModal from '@/features/products/components/AddCategoryModal';

import { useCategories, useDeleteCategory, useUpdateCategory, useCreateCategory } from '../hooks/useCategories';
import type { Category } from '../api/categories.api';

export default function Categories() {
    const { setConfig, resetConfig } = useSubHeader();
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [editingCategory, setEditingCategory] = useState<Category | null>(null);
    const [searchQuery, setSearchQuery] = useState('');

    // Real Data
    const { data: categories = [], isLoading } = useCategories();
    const deleteCategoryMutation = useDeleteCategory();
    const updateCategoryMutation = useUpdateCategory();
    const createCategoryMutation = useCreateCategory();

    // Filter categories
    const filteredCategories = categories.filter(cat =>
        cat.name.includes(searchQuery) || (cat.nameEn && cat.nameEn.toLowerCase().includes(searchQuery.toLowerCase()))
    );

    // Stats
    const totalCategories = categories.length;
    const mainCategories = categories.filter(c => c.parentId === null).length;
    const subCategories = categories.filter(c => c.parentId !== null).length;
    const totalProducts = categories.reduce((sum, c) => sum + c.productsCount, 0);

    // ✅ SubHeader Configuration
    useEffect(() => {
        setConfig({
            title: 'فئات المنتجات',
            icon: '📂',
            description: `إدارة تصنيفات المنتجات - ${totalCategories} فئة`,
            visible: true,
            actions: (
                <>
                    <SearchBar
                        value={searchQuery}
                        onChange={setSearchQuery}
                        placeholder="🔍 ابحث بالاسم..."
                    />
                    <ActionButton
                        label="فئة جديدة"
                        onClick={() => {
                            setEditingCategory(null);
                            setIsModalOpen(true);
                        }}
                        icon="plus"
                        variant="success"
                    />
                </>
            ),
        });

        return () => resetConfig();
    }, [searchQuery, totalCategories]);

    const handleEdit = (category: Category) => {
        setEditingCategory(category);
        setIsModalOpen(true);
    };

    const handleDelete = (id: number) => {
        const category = categories.find(c => c.id === id);
        if (!category) return;

        if (confirm(`هل أنت متأكد من حذف فئة "${category.name}"؟`)) {
            deleteCategoryMutation.mutate(id);
        }
    };

    const handleToggleStatus = (category: Category) => {
        updateCategoryMutation.mutate({
            id: category.id,
            data: {
                name: category.name,
                is_active: !category.isActive
            }
        });
    };

    if (isLoading) return <div>جاري التحميل...</div>;
    return (
        <div dir="rtl">
            {/* ✅ StatsCards */}
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard title="إجمالي الفئات" value={totalCategories.toString()} icon={FolderTree} color="indigo" />
                <StatsCard title="الفئات الرئيسية" value={mainCategories.toString()} icon={Layers} color="blue" />
                <StatsCard title="الفئات الفرعية" value={subCategories.toString()} icon={Tag} color="orange" />
                <StatsCard title="إجمالي المنتجات" value={totalProducts.toString()} icon={Package} color="emerald" />
            </div>

            {/* Desktop Table */}
            <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50 border-b border-gray-200">
                            <TableHead className="text-right text-gray-700 font-semibold py-4">الفئة</TableHead>
                            <TableHead className="text-right text-gray-700 font-semibold">الاسم الإنجليزي</TableHead>
                            <TableHead className="text-right text-gray-700 font-semibold">الفئة الرئيسية</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">عدد المنتجات</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الحالة</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold w-24">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredCategories.length === 0 ? (
                            <TableRow><TableCell colSpan={6}><EmptyState icon="search" title="لا توجد فئات" message="قم بإضافة فئة جديدة" /></TableCell></TableRow>
                        ) : (
                            filteredCategories.map((category) => (
                                <TableRow key={category.id} className="hover:bg-gray-50 transition-colors">
                                    <TableCell className="py-3">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 rounded-lg flex items-center justify-center text-xl" style={{ backgroundColor: `${category.color}20` }}>{category.icon}</div>
                                            <span className="font-medium text-gray-900">{category.name}</span>
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-gray-600" dir="ltr">{category.nameEn}</TableCell>
                                    <TableCell>
                                        {category.parentName ? (
                                            <Badge variant="outline" className="bg-purple-50 text-purple-700 border-purple-200">{category.parentName}</Badge>
                                        ) : (<span className="text-gray-400">— رئيسية</span>)}
                                    </TableCell>
                                    <TableCell className="text-center"><span className="font-semibold text-gray-900">{category.productsCount}</span></TableCell>
                                    <TableCell className="text-center">
                                        <Badge className={`cursor-pointer ${category.isActive ? 'bg-green-100 text-green-700 hover:bg-green-200' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'}`}
                                            onClick={() => handleToggleStatus(category.id)}>
                                            {category.isActive ? 'نشط' : 'غير نشط'}
                                        </Badge>
                                    </TableCell>
                                    <TableCell>
                                        <div className="flex items-center justify-center gap-1">
                                            <Button size="sm" variant="ghost" onClick={() => handleEdit(category)} className="text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0"><Pencil className="w-4 h-4" /></Button>
                                            <Button size="sm" variant="ghost" onClick={() => handleDelete(category.id)} className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0"><Trash2 className="w-4 h-4" /></Button>
                                        </div>
                                    </TableCell>
                                </TableRow>
                            ))
                        )}
                    </TableBody>
                </Table>
            </div>

            {/* Mobile Cards */}
            <div className="md:hidden space-y-4">
                {filteredCategories.length === 0 ? (
                    <Card><CardContent className="py-8"><EmptyState icon="search" title="لا توجد فئات" message="قم بإضافة فئة جديدة" /></CardContent></Card>
                ) : (
                    filteredCategories.map((category) => (
                        <Card key={category.id} className="overflow-hidden">
                            <CardContent className="p-4">
                                <div className="flex items-center justify-between">
                                    <div className="flex items-center gap-3">
                                        <div className="w-12 h-12 rounded-lg flex items-center justify-center text-2xl" style={{ backgroundColor: `${category.color}20` }}>{category.icon}</div>
                                        <div>
                                            <p className="font-semibold text-gray-900">{category.name}</p>
                                            <p className="text-sm text-gray-500">{category.productsCount} منتج</p>
                                        </div>
                                    </div>
                                    <div className="flex items-center gap-2">
                                        <Badge className={category.isActive ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'}>{category.isActive ? 'نشط' : 'غير نشط'}</Badge>
                                        <Button size="sm" variant="ghost" onClick={() => handleEdit(category)} className="h-8 w-8 p-0"><Pencil className="w-4 h-4 text-[#5B21B6]" /></Button>
                                    </div>
                                </div>
                            </CardContent>
                        </Card>
                    ))
                )}
            </div>

            <AddCategoryModal
                isOpen={isModalOpen}
                onClose={() => { setIsModalOpen(false); setEditingCategory(null); }}
                category={editingCategory}
                categories={categories.filter(c => c.parentId === null)}
                onSave={(data) => {
                    const categoryData = data as any; // Temporary cast
                    if (editingCategory) {
                        updateCategoryMutation.mutate({ id: editingCategory.id, data: categoryData });
                    } else {
                        createCategoryMutation.mutate(categoryData);
                    }
                    setIsModalOpen(false);
                    setEditingCategory(null);
                }}
            />
        </div>
    );
}
