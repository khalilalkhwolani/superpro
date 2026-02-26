import { useState, useEffect } from 'react';
import { Button } from '@/shared/components/ui/button';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/shared/components/ui/table';
import { Badge } from '@/shared/components/ui/badge';
import { Pencil, Trash2, CreditCard, Banknote, Wallet, Building, Smartphone } from 'lucide-react';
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
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/shared/components/ui/select';

// ✅ Reusable Components
import { StatsCard } from '@/shared/components/cards';
import { useSubHeader } from '@/shared/contexts/SubHeaderContext';
import { SearchBar, ActionButton } from '@/shared/components/layout/SubHeaderPresets';
import { EmptyState } from '@/shared/components/feedback';

interface PaymentMethod {
    id: number;
    name: string;
    nameEn: string;
    type: 'cash' | 'card' | 'transfer' | 'credit' | 'mobile';
    icon: string;
    fee: number;
    feeType: 'fixed' | 'percentage';
    accountNumber?: string;
    isDefault: boolean;
    isActive: boolean;
    color: string;
}

const paymentTypes = [
    { value: 'cash', label: 'نقدي', icon: '💵', color: '#10B981' },
    { value: 'card', label: 'بطاقة', icon: '💳', color: '#3B82F6' },
    { value: 'transfer', label: 'تحويل بنكي', icon: '🏦', color: '#8B5CF6' },
    { value: 'credit', label: 'آجل', icon: '📋', color: '#F59E0B' },
    { value: 'mobile', label: 'محفظة إلكترونية', icon: '📱', color: '#EC4899' },
];

export default function PaymentMethods() {
    const { setConfig, resetConfig } = useSubHeader();
    const [isModalOpen, setIsModalOpen] = useState(false);
    const [editingMethod, setEditingMethod] = useState<PaymentMethod | null>(null);
    const [searchQuery, setSearchQuery] = useState('');

    // Mock Data
    const [methods, setMethods] = useState<PaymentMethod[]>([
        { id: 1, name: 'نقدي', nameEn: 'Cash', type: 'cash', icon: '💵', fee: 0, feeType: 'fixed', isDefault: true, isActive: true, color: '#10B981' },
        { id: 2, name: 'شبكة - مدى', nameEn: 'Mada', type: 'card', icon: '💳', fee: 1.5, feeType: 'percentage', isDefault: false, isActive: true, color: '#3B82F6' },
        { id: 3, name: 'فيزا', nameEn: 'Visa', type: 'card', icon: '💳', fee: 2.5, feeType: 'percentage', isDefault: false, isActive: true, color: '#1E40AF' },
        { id: 4, name: 'ماستركارد', nameEn: 'MasterCard', type: 'card', icon: '💳', fee: 2.5, feeType: 'percentage', isDefault: false, isActive: true, color: '#DC2626' },
        { id: 5, name: 'تحويل بنكي', nameEn: 'Bank Transfer', type: 'transfer', icon: '🏦', fee: 0, feeType: 'fixed', accountNumber: 'SA0380000000608010167519', isDefault: false, isActive: true, color: '#8B5CF6' },
        { id: 6, name: 'آجل (ذمم)', nameEn: 'Credit', type: 'credit', icon: '📋', fee: 0, feeType: 'fixed', isDefault: false, isActive: true, color: '#F59E0B' },
        { id: 7, name: 'Apple Pay', nameEn: 'Apple Pay', type: 'mobile', icon: '📱', fee: 2, feeType: 'percentage', isDefault: false, isActive: true, color: '#000000' },
        { id: 8, name: 'STC Pay', nameEn: 'STC Pay', type: 'mobile', icon: '📱', fee: 1, feeType: 'percentage', isDefault: false, isActive: true, color: '#9333EA' },
    ]);

    // Form state
    const [formData, setFormData] = useState({
        name: '',
        nameEn: '',
        type: 'cash' as PaymentMethod['type'],
        fee: 0,
        feeType: 'fixed' as 'fixed' | 'percentage',
        accountNumber: '',
        isDefault: false,
        isActive: true,
    });

    // Filter
    const filteredMethods = methods.filter(m =>
        m.name.includes(searchQuery) || m.nameEn.toLowerCase().includes(searchQuery.toLowerCase())
    );

    // Stats
    const totalMethods = methods.length;
    const activeMethods = methods.filter(m => m.isActive).length;
    const cardMethods = methods.filter(m => m.type === 'card').length;
    const mobileMethods = methods.filter(m => m.type === 'mobile').length;

    // ✅ SubHeader Configuration
    useEffect(() => {
        setConfig({
            title: 'طرق الدفع',
            icon: '💳',
            description: `إدارة وسائل الدفع المتاحة - ${activeMethods} نشطة`,
            visible: true,
            actions: (
                <>
                    <SearchBar
                        value={searchQuery}
                        onChange={setSearchQuery}
                        placeholder="🔍 ابحث..."
                    />
                    <ActionButton
                        label="طريقة جديدة"
                        onClick={() => {
                            setEditingMethod(null);
                            setFormData({
                                name: '', nameEn: '', type: 'cash',
                                fee: 0, feeType: 'fixed', accountNumber: '',
                                isDefault: false, isActive: true,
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
    }, [searchQuery, activeMethods]);

    const handleEdit = (method: PaymentMethod) => {
        setEditingMethod(method);
        setFormData({
            name: method.name,
            nameEn: method.nameEn,
            type: method.type,
            fee: method.fee,
            feeType: method.feeType,
            accountNumber: method.accountNumber || '',
            isDefault: method.isDefault,
            isActive: method.isActive,
        });
        setIsModalOpen(true);
    };

    const handleDelete = (id: number) => {
        const method = methods.find(m => m.id === id);
        if (!method) return;

        if (method.isDefault) {
            alert('❌ لا يمكن حذف طريقة الدفع الافتراضية');
            return;
        }

        if (confirm(`هل أنت متأكد من حذف "${method.name}"؟`)) {
            setMethods(methods.filter(m => m.id !== id));
        }
    };

    const handleSetDefault = (id: number) => {
        setMethods(methods.map(m => ({ ...m, isDefault: m.id === id })));
    };

    const handleSave = () => {
        if (!formData.name.trim()) {
            alert('الرجاء إدخال اسم طريقة الدفع');
            return;
        }

        const typeInfo = paymentTypes.find(t => t.value === formData.type);

        if (editingMethod) {
            setMethods(methods.map(m =>
                m.id === editingMethod.id ? {
                    ...m,
                    ...formData,
                    icon: typeInfo?.icon || '💰',
                    color: typeInfo?.color || '#5B21B6',
                } : m
            ));
        } else {
            // If setting as default, remove default from others
            let updatedMethods = methods;
            if (formData.isDefault) {
                updatedMethods = methods.map(m => ({ ...m, isDefault: false }));
            }

            setMethods([...updatedMethods, {
                ...formData,
                id: Math.max(...methods.map(m => m.id)) + 1,
                icon: typeInfo?.icon || '💰',
                color: typeInfo?.color || '#5B21B6',
            } as PaymentMethod]);
        }
        setIsModalOpen(false);
    };

    const getTypeIcon = (type: PaymentMethod['type']) => {
        switch (type) {
            case 'cash': return <Banknote className="w-5 h-5" />;
            case 'card': return <CreditCard className="w-5 h-5" />;
            case 'transfer': return <Building className="w-5 h-5" />;
            case 'credit': return <Wallet className="w-5 h-5" />;
            case 'mobile': return <Smartphone className="w-5 h-5" />;
            default: return <CreditCard className="w-5 h-5" />;
        }
    };

    return (
        <div dir="rtl">
            {/* ✅ StatsCards */}
            <div className="flex flex-wrap gap-4 mb-6">
                <StatsCard
                    title="إجمالي الطرق"
                    value={totalMethods.toString()}
                    icon={CreditCard}
                    color="indigo"
                />
                <StatsCard
                    title="الطرق النشطة"
                    value={activeMethods.toString()}
                    icon={Wallet}
                    color="emerald"
                />
                <StatsCard
                    title="البطاقات"
                    value={cardMethods.toString()}
                    icon={CreditCard}
                    color="blue"
                />
                <StatsCard
                    title="المحافظ الإلكترونية"
                    value={mobileMethods.toString()}
                    icon={Smartphone}
                    color="pink"
                />
            </div>

            {/* ═══════════ Desktop Table ═══════════ */}
            <div className="hidden md:block bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
                <Table>
                    <TableHeader>
                        <TableRow className="bg-gray-50 border-b border-gray-200">
                            <TableHead className="text-right text-gray-700 font-semibold py-4">طريقة الدفع</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">النوع</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الرسوم</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">الحالة</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold">افتراضي</TableHead>
                            <TableHead className="text-center text-gray-700 font-semibold w-24">إجراءات</TableHead>
                        </TableRow>
                    </TableHeader>
                    <TableBody>
                        {filteredMethods.length === 0 ? (
                            <TableRow>
                                <TableCell colSpan={6}>
                                    <EmptyState icon="search" title="لا توجد طرق دفع" message="قم بإضافة طريقة جديدة" />
                                </TableCell>
                            </TableRow>
                        ) : (
                            filteredMethods.map((method) => (
                                <TableRow key={method.id} className="hover:bg-gray-50 transition-colors">
                                    <TableCell className="py-3">
                                        <div className="flex items-center gap-3">
                                            <div
                                                className="w-10 h-10 rounded-lg flex items-center justify-center text-white"
                                                style={{ backgroundColor: method.color }}
                                            >
                                                {getTypeIcon(method.type)}
                                            </div>
                                            <div>
                                                <p className="font-medium text-gray-900">{method.name}</p>
                                                <p className="text-sm text-gray-500">{method.nameEn}</p>
                                            </div>
                                        </div>
                                    </TableCell>
                                    <TableCell className="text-center">
                                        <Badge className="bg-purple-100 text-purple-700">
                                            {paymentTypes.find(t => t.value === method.type)?.label}
                                        </Badge>
                                    </TableCell>
                                    <TableCell className="text-center">
                                        {method.fee > 0 ? (
                                            <span className="text-orange-600 font-medium">
                                                {method.fee}{method.feeType === 'percentage' ? '%' : ' ر.س'}
                                            </span>
                                        ) : (
                                            <span className="text-green-600">مجاني</span>
                                        )}
                                    </TableCell>
                                    <TableCell className="text-center">
                                        <Badge className={method.isActive ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'}>
                                            {method.isActive ? 'نشط' : 'غير نشط'}
                                        </Badge>
                                    </TableCell>
                                    <TableCell className="text-center">
                                        {method.isDefault ? (
                                            <Badge className="bg-blue-100 text-blue-700">✓ افتراضي</Badge>
                                        ) : (
                                            <Button
                                                size="sm"
                                                variant="ghost"
                                                onClick={() => handleSetDefault(method.id)}
                                                className="text-gray-500 hover:text-blue-600 text-xs"
                                            >
                                                تعيين
                                            </Button>
                                        )}
                                    </TableCell>
                                    <TableCell>
                                        <div className="flex items-center justify-center gap-1">
                                            <Button size="sm" variant="ghost" onClick={() => handleEdit(method)} className="text-[#5B21B6] hover:bg-purple-50 h-8 w-8 p-0">
                                                <Pencil className="w-4 h-4" />
                                            </Button>
                                            <Button size="sm" variant="ghost" onClick={() => handleDelete(method.id)} className="text-gray-600 hover:text-red-600 hover:bg-red-50 h-8 w-8 p-0">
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
                {filteredMethods.map((method) => (
                    <Card key={method.id}>
                        <CardContent className="p-4">
                            <div className="flex items-center justify-between">
                                <div className="flex items-center gap-3">
                                    <div
                                        className="w-12 h-12 rounded-lg flex items-center justify-center text-white"
                                        style={{ backgroundColor: method.color }}
                                    >
                                        {getTypeIcon(method.type)}
                                    </div>
                                    <div>
                                        <p className="font-semibold text-gray-900">{method.name}</p>
                                        <div className="flex items-center gap-2 mt-1">
                                            {method.fee > 0 && (
                                                <span className="text-xs text-orange-600">
                                                    رسوم: {method.fee}{method.feeType === 'percentage' ? '%' : ' ر.س'}
                                                </span>
                                            )}
                                            {method.isDefault && (
                                                <Badge className="bg-blue-100 text-blue-700 text-xs">افتراضي</Badge>
                                            )}
                                        </div>
                                    </div>
                                </div>
                                <Button size="sm" variant="ghost" onClick={() => handleEdit(method)} className="h-8 w-8 p-0">
                                    <Pencil className="w-4 h-4 text-[#5B21B6]" />
                                </Button>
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
                            {editingMethod ? '✏️ تعديل طريقة الدفع' : '➕ إضافة طريقة دفع'}
                        </DialogTitle>
                        <DialogDescription>
                            إدارة وسائل الدفع المتاحة للعملاء
                        </DialogDescription>
                    </DialogHeader>

                    <div className="space-y-4 py-4">
                        <div className="grid grid-cols-2 gap-4">
                            <div className="space-y-2">
                                <Label>الاسم (عربي) *</Label>
                                <Input
                                    value={formData.name}
                                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                                    placeholder="نقدي"
                                />
                            </div>
                            <div className="space-y-2">
                                <Label>الاسم (إنجليزي)</Label>
                                <Input
                                    value={formData.nameEn}
                                    onChange={(e) => setFormData({ ...formData, nameEn: e.target.value })}
                                    placeholder="Cash"
                                    dir="ltr"
                                />
                            </div>
                        </div>

                        <div className="space-y-2">
                            <Label>النوع</Label>
                            <Select
                                value={formData.type}
                                onValueChange={(value) => setFormData({ ...formData, type: value as PaymentMethod['type'] })}
                            >
                                <SelectTrigger>
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent>
                                    {paymentTypes.map((t) => (
                                        <SelectItem key={t.value} value={t.value}>
                                            {t.icon} {t.label}
                                        </SelectItem>
                                    ))}
                                </SelectContent>
                            </Select>
                        </div>

                        <div className="grid grid-cols-2 gap-4">
                            <div className="space-y-2">
                                <Label>الرسوم</Label>
                                <Input
                                    type="number"
                                    value={formData.fee}
                                    onChange={(e) => setFormData({ ...formData, fee: parseFloat(e.target.value) || 0 })}
                                    min="0"
                                    step="0.1"
                                />
                            </div>
                            <div className="space-y-2">
                                <Label>نوع الرسوم</Label>
                                <Select
                                    value={formData.feeType}
                                    onValueChange={(value) => setFormData({ ...formData, feeType: value as 'fixed' | 'percentage' })}
                                >
                                    <SelectTrigger>
                                        <SelectValue />
                                    </SelectTrigger>
                                    <SelectContent>
                                        <SelectItem value="fixed">مبلغ ثابت (ر.س)</SelectItem>
                                        <SelectItem value="percentage">نسبة مئوية (%)</SelectItem>
                                    </SelectContent>
                                </Select>
                            </div>
                        </div>

                        {formData.type === 'transfer' && (
                            <div className="space-y-2">
                                <Label>رقم الحساب البنكي (IBAN)</Label>
                                <Input
                                    value={formData.accountNumber}
                                    onChange={(e) => setFormData({ ...formData, accountNumber: e.target.value })}
                                    placeholder="SA0380000000608010167519"
                                    dir="ltr"
                                />
                            </div>
                        )}

                        <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <div>
                                <Label>تعيين كافتراضي</Label>
                                <p className="text-sm text-gray-500">يتم اختيارها تلقائياً</p>
                            </div>
                            <Switch
                                checked={formData.isDefault}
                                onCheckedChange={(checked) => setFormData({ ...formData, isDefault: checked })}
                            />
                        </div>

                        <div className="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                            <Label>الحالة</Label>
                            <Switch
                                checked={formData.isActive}
                                onCheckedChange={(checked) => setFormData({ ...formData, isActive: checked })}
                            />
                        </div>
                    </div>

                    <DialogFooter className="gap-2">
                        <Button variant="outline" onClick={() => setIsModalOpen(false)}>إلغاء</Button>
                        <Button onClick={handleSave} className="bg-gradient-to-r from-[#5B21B6] to-[#7C3AED] text-white">
                            {editingMethod ? '💾 حفظ التعديلات' : '✅ إضافة'}
                        </Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </div>
    );
}
