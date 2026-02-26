import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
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
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';

interface Category {
    id: number;
    name: string;
    nameEn: string;
    parentId: number | null;
    parentName: string | null;
    productsCount: number;
    isActive: boolean;
    icon: string;
    color: string;
}

interface AddCategoryModalProps {
    isOpen: boolean;
    onClose: () => void;
    category: Category | null;
    categories: Category[];
    onSave: (data: Partial<Category>) => void;
}

const iconOptions = [
    { value: '📦', label: '📦 صندوق' },
    { value: '🥛', label: '🥛 ألبان' },
    { value: '🥬', label: '🥬 خضروات' },
    { value: '🍖', label: '🍖 لحوم' },
    { value: '🥫', label: '🥫 معلبات' },
    { value: '🍞', label: '🍞 مخبوزات' },
    { value: '🧹', label: '🧹 منظفات' },
    { value: '🧴', label: '🧴 عناية' },
    { value: '🧃', label: '🧃 عصائر' },
    { value: '🧀', label: '🧀 أجبان' },
    { value: '🍎', label: '🍎 فواكه' },
    { value: '🥩', label: '🥩 لحوم حمراء' },
    { value: '🐔', label: '🐔 دواجن' },
    { value: '🐟', label: '🐟 أسماك' },
    { value: '🍬', label: '🍬 حلويات' },
    { value: '☕', label: '☕ مشروبات ساخنة' },
];

const colorOptions = [
    { value: '#3B82F6', label: 'أزرق', className: 'bg-blue-500' },
    { value: '#10B981', label: 'أخضر', className: 'bg-emerald-500' },
    { value: '#EF4444', label: 'أحمر', className: 'bg-red-500' },
    { value: '#F59E0B', label: 'برتقالي', className: 'bg-amber-500' },
    { value: '#8B5CF6', label: 'بنفسجي', className: 'bg-violet-500' },
    { value: '#06B6D4', label: 'سماوي', className: 'bg-cyan-500' },
    { value: '#EC4899', label: 'وردي', className: 'bg-pink-500' },
    { value: '#84CC16', label: 'ليموني', className: 'bg-lime-500' },
];

export default function AddCategoryModal({
    isOpen,
    onClose,
    category,
    categories,
    onSave,
}: AddCategoryModalProps) {
    const [formData, setFormData] = useState({
        name: '',
        nameEn: '',
        parentId: null as number | null,
        icon: '📦',
        color: '#3B82F6',
        isActive: true,
    });

    const isEditing = !!category;

    // Reset form when modal opens
    useEffect(() => {
        if (isOpen) {
            if (category) {
                setFormData({
                    name: category.name,
                    nameEn: category.nameEn,
                    parentId: category.parentId,
                    icon: category.icon,
                    color: category.color,
                    isActive: category.isActive,
                });
            } else {
                setFormData({
                    name: '',
                    nameEn: '',
                    parentId: null,
                    icon: '📦',
                    color: '#3B82F6',
                    isActive: true,
                });
            }
        }
    }, [isOpen, category]);

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();

        if (!formData.name.trim()) {
            alert('الرجاء إدخال اسم الفئة');
            return;
        }

        const parentCategory = categories.find(c => c.id === formData.parentId);

        onSave({
            name: formData.name.trim(),
            nameEn: formData.nameEn.trim(),
            parentId: formData.parentId,
            parentName: parentCategory?.name || null,
            icon: formData.icon,
            color: formData.color,
            isActive: formData.isActive,
        });
    };

    return (
        <Dialog open={isOpen} onOpenChange={onClose}>
            <DialogContent className="max-w-md" dir="rtl">
                <DialogHeader>
                    <DialogTitle className="text-xl text-[#5B21B6] flex items-center gap-2">
                        {formData.icon}
                        {isEditing ? 'تعديل الفئة' : 'إضافة فئة جديدة'}
                    </DialogTitle>
                    <DialogDescription>
                        {isEditing ? 'قم بتعديل بيانات الفئة' : 'قم بإدخال بيانات الفئة الجديدة'}
                    </DialogDescription>
                </DialogHeader>

                <form onSubmit={handleSubmit} className="space-y-4 py-4">
                    {/* Name Arabic */}
                    <div className="space-y-2">
                        <Label htmlFor="name">اسم الفئة (عربي) <span className="text-red-500">*</span></Label>
                        <Input
                            id="name"
                            value={formData.name}
                            onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                            placeholder="مثال: الألبان والمشروبات"
                            className="text-right"
                        />
                    </div>

                    {/* Name English */}
                    <div className="space-y-2">
                        <Label htmlFor="nameEn">اسم الفئة (إنجليزي)</Label>
                        <Input
                            id="nameEn"
                            value={formData.nameEn}
                            onChange={(e) => setFormData({ ...formData, nameEn: e.target.value })}
                            placeholder="Example: Dairy & Beverages"
                            dir="ltr"
                            className="text-left"
                        />
                    </div>

                    {/* Parent Category */}
                    <div className="space-y-2">
                        <Label>الفئة الرئيسية (اختياري)</Label>
                        <Select
                            value={formData.parentId?.toString() || 'none'}
                            onValueChange={(value) => setFormData({ ...formData, parentId: value === 'none' ? null : parseInt(value) })}
                        >
                            <SelectTrigger>
                                <SelectValue placeholder="اختر الفئة الرئيسية" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="none">— بدون (فئة رئيسية)</SelectItem>
                                {categories.map((cat) => (
                                    <SelectItem key={cat.id} value={cat.id.toString()}>
                                        {cat.icon} {cat.name}
                                    </SelectItem>
                                ))}
                            </SelectContent>
                        </Select>
                    </div>

                    {/* Icon & Color */}
                    <div className="grid grid-cols-2 gap-4">
                        {/* Icon */}
                        <div className="space-y-2">
                            <Label>الأيقونة</Label>
                            <Select
                                value={formData.icon}
                                onValueChange={(value) => setFormData({ ...formData, icon: value })}
                            >
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    {iconOptions.map((opt) => (
                                        <SelectItem key={opt.value} value={opt.value}>
                                            {opt.label}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>

                        {/* Color */}
                        <div className="space-y-2">
                            <Label>اللون</Label>
                            <Select
                                value={formData.color}
                                onValueChange={(value) => setFormData({ ...formData, color: value })}
                            >
                                <SelectTrigger>
                                    <SelectValue>
                                        <div className="flex items-center gap-2">
                                            <div className="w-4 h-4 rounded-full" style={{ backgroundColor: formData.color }} />
                                            {colorOptions.find(c => c.value === formData.color)?.label}
                                        </div>
                                    </SelectValue>
                                </SelectTrigger>
                                <SelectContent>
                                    {colorOptions.map((opt) => (
                                        <SelectItem key={opt.value} value={opt.value}>
                                            <div className="flex items-center gap-2">
                                                <div className={`w-4 h-4 rounded-full ${opt.className}`} />
                                                {opt.label}
                                            </div>
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    {/* Status */}
                    <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                        <div>
                            <Label htmlFor="isActive" className="font-medium">حالة الفئة</Label>
                            <p className="text-sm text-gray-500">تفعيل أو تعطيل الفئة</p>
                        </div>
                        <Switch
                            id="isActive"
                            checked={formData.isActive}
                            onCheckedChange={(checked) => setFormData({ ...formData, isActive: checked })}
                        />
                    </div>

                    {/* Preview */}
                    <div className="p-4 border border-dashed border-gray-300 rounded-lg bg-gray-50">
                        <p className="text-sm text-gray-500 mb-2">معاينة:</p>
                        <div className="flex items-center gap-3">
                            <div
                                className="w-12 h-12 rounded-lg flex items-center justify-center text-2xl"
                                style={{ backgroundColor: `${formData.color}20` }}
                            >
                                {formData.icon}
                            </div>
                            <div>
                                <p className="font-semibold text-gray-900">{formData.name || 'اسم الفئة'}</p>
                                <p className="text-sm text-gray-500">{formData.nameEn || 'Category Name'}</p>
                            </div>
                        </div>
                    </div>
                </form>

                <DialogFooter className="gap-2">
                    <Button variant="outline" onClick={onClose}>
                        إلغاء
                    </Button>
                    <Button
                        onClick={handleSubmit}
                        className="bg-gradient-to-r from-[#5B21B6] to-[#7C3AED] text-white"
                    >
                        {isEditing ? '💾 حفظ التعديلات' : '✅ إضافة الفئة'}
                    </Button>
                </DialogFooter>
            </DialogContent>
        </Dialog>
    );
}
