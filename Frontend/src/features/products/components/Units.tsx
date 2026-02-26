import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Pencil, Trash2, Scale } from 'lucide-react';
import { Card, CardContent } from '@/shared/components/ui/card';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Switch } from '@/shared/components/ui/switch';
import {
    Dialog,
    DialogContent,
    DialogDescription,
    DialogFooter,
    DialogHeader,
    DialogTitle,
} from '@/shared/components/ui/dialog';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

// API Hooks
import { useUnits, useCreateUnit, useUpdateUnit, useDeleteUnit } from '../hooks/useUnits';
import { type Unit, type UnitDTO } from '../api/units.api';

export default function Units() {
    const { setConfig, resetConfig } = useSubHeader();
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [editingUnit, setEditingUnit] = useState<Unit | null>(null);
    const [searchQuery, setSearchQuery] = useState('');

    // API Hooks
    const { data: units = [], isLoading } = useUnits();
    const createUnitMutation = useCreateUnit();
    const updateUnitMutation = useUpdateUnit();
    const deleteUnitMutation = useDeleteUnit();

    // Form state for modal
    const [formData, setFormData] = useState<UnitDTO>({
        name: '',
        abbreviation: '',
        is_base_unit: false,
    });

    // Filter
    const filteredUnits = units.filter(unit =>
        unit.name.includes(searchQuery) || unit.abbreviation.toLowerCase().includes(searchQuery.toLowerCase())
    );

    // Stats
    const totalUnits = units.length;
    const baseUnits = units.filter(u => u.is_base_unit).length;

    // ✅ SubHeader Configuration
    useEffect(() => {
        setConfig({
            title: 'وحدات القياس',
            icon: '⚖️',
            description: `إدارة وحدات القياس - ${totalUnits} وحدة`,
            visible: true,
            actions: (
                <>
                    <SearchBar
                        value={searchQuery}
                        onChange={setSearchQuery}
                        placeholder="🔍 ابحث بالاسم..."
                    />
                    <ActionButton
                        label="وحدة جديدة"
                        onClick={() => {
                            setEditingUnit(null);
                            setFormData({
                                name: '',
                                abbreviation: '',
                                is_base_unit: false,
                            });
                            setIsModalOpen(true);
                        }}
                        icon="plus"
                        variant="success"
                    />
                </>
            ),
        });

        return () => resetConfig();
    }, [searchQuery, totalUnits, setConfig, resetConfig]);

    const handleEdit = (unit: Unit) => {
        setEditingUnit(unit);
        setFormData({
            name: unit.name,
            abbreviation: unit.abbreviation,
            is_base_unit: unit.is_base_unit,
        });
        setIsModalOpen(true);
    };

    const handleDelete = (id: number, name: string) => {
        if (confirm(`هل أنت متأكد من حذف وحدة "${name}"؟`)) {
            deleteUnitMutation.mutate(id);
        }
    };

    const handleSave = () => {
        if (!formData.name.trim() || !formData.abbreviation.trim()) {
            alert('الرجاء إدخال اسم الوحدة والاختصار');
            return;
        }

        if (editingUnit) {
            updateUnitMutation.mutate({ id: editingUnit.id, data: formData });
        } else {
            createUnitMutation.mutate(formData);
        }
        setIsModalOpen(false);
    };

    if (isLoading) return <div>جاري تحميل الوحدات...</div>;

    return (
        <div dir="rtl">
            {/* ✅ StatsCards */}
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard
                    title="إجمالي الوحدات"
                    value={totalUnits.toString()}
                    icon={Scale}
                    color="indigo"
                />
                <StatsCard
                    title="الوحدات الأساسية"
                    value={baseUnits.toString()}
                    icon={Scale}
                    color="blue"
                />
            </div>

            {/* ═══════════ Desktop Table ═══════════ */}
            <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50 border-b border-gray-200">
                            <TableHead className="text-right text-gray-700 font-semibold py-4">الوحدة</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الاختصار</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">النوع</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold w-24">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredUnits.length === 0 ? (
                            <TableRow>
                                <TableCell colSpan={4}>
                                    <EmptyState icon="search" title="لا توجد وحدات" message="قم بإضافة وحدة جديدة" />
                                </TableCell>
                            </TableRow>
                        ) : (
                            filteredUnits.map((unit) => (
                                <TableRow key={unit.id} className="hover:bg-gray-50 transition-colors">
                                    <TableCell className="py-3">
                                        <div className="flex items-center gap-3">
                                            <div className="w-10 h-10 rounded-lg bg-indigo-50 flex items-center justify-center text-xl">
                                                ⚖️
                                            </div>
                                            <div>
                                                <p className="font-medium text-gray-900">{unit.name}</p>
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center">
                                        <Badge variant="outline" className="bg-gray-50 text-gray-700">
                                            {unit.abbreviation}
                                        </Badge>
                                    </TableCell>
                                    <TableCell className="text-center">
                                        {unit.is_base_unit ? (
                                            <Badge className="bg-blue-100 text-blue-700">وحدة أساسية</Badge>
                                        ) : (
                                            <Badge className="bg-gray-100 text-gray-700">وحدة فرعية</Badge>
                                        )}
                                    </TableCell>
                                    <TableCell>
                                        <div className="flex items-center justify-center gap-1">
                                            <Button size="sm" variant="ghost" onClick={() => handleEdit(unit)} className="text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0">
                                                <Pencil className="w-4 h-4" />
                                            </Button>
                                            <Button size="sm" variant="ghost" onClick={() => handleDelete(unit.id, unit.name)} className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0">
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
                {filteredUnits.map((unit) => (
                    <Card key={unit.id}>
                        <CardContent className="p-4">
                            <div className="flex items-center justify-between">
                                <div className="flex items-center gap-3">
                                    <div className="w-12 h-12 rounded-lg bg-indigo-50 flex items-center justify-center text-2xl">
                                        ⚖️
                                    </div>
                                    <div>
                                        <p className="font-semibold text-gray-900">{unit.name}</p>
                                        <p className="text-sm text-gray-500">{unit.abbreviation}</p>
                                    </div>
                                </div>
                                <div className="flex items-center gap-2">
                                    <Button size="sm" variant="ghost" onClick={() => handleEdit(unit)} className="h-8 w-8 p-0">
                                        <Pencil className="w-4 h-4 text-[#5B21B6]" />
                                    </Button>
                                    <Button size="sm" variant="ghost" onClick={() => handleDelete(unit.id, unit.name)} className="h-8 w-8 p-0">
                                        <Trash2 className="w-4 h-4 text-red-600" />
                                    </Button>
                                </div>
                            </div>
                        </CardContent>
                    </Card>
                ))}
            </div>

            {/* Modal */}
            <Dialog open={isModalOpen} onOpenChange={setIsModalOpen}>
                <DialogContent className="max-w-md" dir="rtl">
                    <DialogHeader>
                        <DialogTitle className="text-xl text-[#5B21B6]">
                            {editingUnit ? '✏️ تعديل الوحدة' : '➕ إضافة وحدة جديدة'}
                        </DialogTitle>
                        <DialogDescription>
                            إدارة وحدات القياس
                        </DialogDescription>
                    </DialogHeader>

                    <div className="space-y-4 py-4">
                        <div className="space-y-2">
                            <Label>اسم الوحدة *</Label>
                            <Input
                                value={formData.name}
                                onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                                placeholder="كيلوجرام"
                            />
                        </div>

                        <div className="space-y-2">
                            <Label>الاختصار *</Label>
                            <Input
                                value={formData.abbreviation}
                                onChange={(e) => setFormData({ ...formData, abbreviation: e.target.value })}
                                placeholder="كجم"
                            />
                        </div>

                        <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <Label>وحدة أساسية</Label>
                                <p className="text-sm text-gray-500">هل هذه الوحدة أساسية؟</p>
                            </div>
                            <Switch
                                checked={formData.is_base_unit}
                                onCheckedChange={(checked) => setFormData({ ...formData, is_base_unit: checked })}
                            />
                        </div>
                    </div>

                    <DialogFooter className="gap-2">
                        <Button variant="outline" onClick={() => setIsModalOpen(false)}>إلغاء</Button>
                        <Button onClick={handleSave} className="bg-gradient-to-r from-[#5B21B6] to-[#7C3AED] text-white">
                            {editingUnit ? '💾 حفظ التعديلات' : '✅ إضافة الوحدة'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    );
}
