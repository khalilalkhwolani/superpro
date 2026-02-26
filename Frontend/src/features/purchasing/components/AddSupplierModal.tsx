import { useState, useEffect } from 'react';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import { X, Building2, User, Phone, Mail, MapPin, FileText, CreditCard } from 'lucide-react';

import { useCreateSupplier, useUpdateSupplier } from '../hooks/useSuppliers';
import { type Supplier } from '../api/suppliers.api';

interface AddSupplierModalProps {
    isOpen: boolean;
    onClose: () => void;
    supplier?: Supplier | null;
}

export default function AddSupplierModal({ isOpen, onClose, supplier }: AddSupplierModalProps) {
    const [formData, setFormData] = useState({
        name: '',
        contact_person: '',
        phone: '',
        email: '',
        address: '',
        tax_number: '',
        payment_terms: '',
    });

    const createSupplierMutation = useCreateSupplier();
    const updateSupplierMutation = useUpdateSupplier();

    useEffect(() => {
        if (supplier) {
            setFormData({
                name: supplier.name,
                contact_person: supplier.contact_person || '',
                phone: supplier.phone || '',
                email: supplier.email || '',
                address: supplier.address || '',
                tax_number: supplier.tax_number || '',
                payment_terms: supplier.payment_terms || '',
            });
        } else {
            setFormData({
                name: '',
                contact_person: '',
                phone: '',
                email: '',
                address: '',
                tax_number: '',
                payment_terms: '',
            });
        }
    }, [supplier, isOpen]);

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();

        if (supplier) {
            updateSupplierMutation.mutate({ id: supplier.id, data: formData }, {
                onSuccess: () => onClose()
            });
        } else {
            createSupplierMutation.mutate(formData, {
                onSuccess: () => onClose()
            });
        }
    };

    const isPending = createSupplierMutation.isPending || updateSupplierMutation.isPending;

    return (
        <Dialog open={isOpen} onOpenChange={onClose}>
            <DialogContent className="sm:max-w-[650px] max-h-[90vh] overflow-y-auto p-0 gap-0 bg-gray-50/50" dir="rtl" aria-describedby={undefined}>
                <DialogHeader className="flex flex-row items-center justify-between p-6 bg-white border-b border-gray-100 sticky top-0 z-10">
                    <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-full bg-indigo-50 flex items-center justify-center">
                            <Building2 className="w-5 h-5 text-indigo-600" />
                        </div>
                        <div>
                            <DialogTitle className="text-xl font-bold text-gray-900">
                                {supplier ? 'تعديل بيانات المورد' : 'إضافة مورد جديد'}
                            </DialogTitle>
                            <p className="text-sm text-gray-500 mt-1">أدخل تفاصيل المورد ومعلومات الاتصال</p>
                        </div>
                    </div>
                    <Button
                        type="button"
                        variant="ghost"
                        size="sm"
                        onClick={onClose}
                        className="h-8 w-8 p-0 rounded-full hover:bg-gray-100"
                    >
                        <X className="w-5 h-5 text-gray-500" />
                    </Button>
                </DialogHeader>

                <form onSubmit={handleSubmit} className="p-6 space-y-8">
                    {/* Section 1: Supplier Information */}
                    <div className="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <h3 className="text-sm font-semibold text-indigo-600 mb-4 flex items-center gap-2">
                            <Building2 className="w-4 h-4" /> معلومات الشركة
                        </h3>
                        <div className="grid gap-5">
                            <div className="space-y-2">
                                <Label htmlFor="name" className="text-gray-700 font-medium">
                                    اسم الشركة الموردة <span className="text-red-500">*</span>
                                </Label>
                                <Input
                                    id="name"
                                    value={formData.name}
                                    onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                                    placeholder="مثال: شركة الأغذية المتحدة"
                                    required
                                    className="bg-gray-50 border-gray-200 focus:bg-white transition-colors"
                                />
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="contact_person" className="text-gray-700 font-medium flex items-center gap-2">
                                        <User className="w-3 h-3 text-gray-400" /> الشخص المسؤول
                                    </Label>
                                    <Input
                                        id="contact_person"
                                        value={formData.contact_person}
                                        onChange={(e) => setFormData({ ...formData, contact_person: e.target.value })}
                                        placeholder="اسم المندوب أو المدير"
                                        className="bg-gray-50 border-gray-200 focus:bg-white transition-colors"
                                    />
                                </div>
                                <div className="space-y-2">
                                    <Label htmlFor="tax_number" className="text-gray-700 font-medium flex items-center gap-2">
                                        <FileText className="w-3 h-3 text-gray-400" /> الرقم الضريبي
                                    </Label>
                                    <Input
                                        id="tax_number"
                                        value={formData.tax_number}
                                        onChange={(e) => setFormData({ ...formData, tax_number: e.target.value })}
                                        placeholder="300..."
                                        className="bg-gray-50 border-gray-200 focus:bg-white transition-colors"
                                    />
                                </div>
                            </div>
                        </div>
                    </div>

                    {/* Section 2: Contact Information */}
                    <div className="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <h3 className="text-sm font-semibold text-indigo-600 mb-4 flex items-center gap-2">
                            <Phone className="w-4 h-4" /> معلومات الاتصال
                        </h3>
                        <div className="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div className="space-y-2">
                                <Label htmlFor="phone" className="text-gray-700 font-medium flex items-center gap-2">
                                    <Phone className="w-3 h-3 text-gray-400" /> رقم الجوال
                                </Label>
                                <Input
                                    id="phone"
                                    type="tel"
                                    value={formData.phone}
                                    onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                                    placeholder="05XXXXXXXX"
                                    className="bg-gray-50 border-gray-200 focus:bg-white transition-colors"
                                    dir="ltr"
                                />
                            </div>

                            <div className="space-y-2">
                                <Label htmlFor="email" className="text-gray-700 font-medium flex items-center gap-2">
                                    <Mail className="w-3 h-3 text-gray-400" /> البريد الإلكتروني
                                </Label>
                                <Input
                                    id="email"
                                    type="email"
                                    value={formData.email}
                                    onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                                    placeholder="contact@company.com"
                                    className="bg-gray-50 border-gray-200 focus:bg-white transition-colors"
                                    dir="ltr"
                                />
                            </div>

                            <div className="col-span-1 md:col-span-2 space-y-2">
                                <Label htmlFor="address" className="text-gray-700 font-medium flex items-center gap-2">
                                    <MapPin className="w-3 h-3 text-gray-400" /> العنوان
                                </Label>
                                <Textarea
                                    id="address"
                                    value={formData.address}
                                    onChange={(e) => setFormData({ ...formData, address: e.target.value })}
                                    placeholder="الرياض، حي النخيل، شارع الملك فهد..."
                                    className="bg-gray-50 border-gray-200 focus:bg-white transition-colors min-h-[80px] resize-none"
                                    rows={3}
                                />
                            </div>
                        </div>
                    </div>

                    {/* Section 3: Financial Information */}
                    <div className="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
                        <h3 className="text-sm font-semibold text-indigo-600 mb-4 flex items-center gap-2">
                            <CreditCard className="w-4 h-4" /> المعلومات المالية
                        </h3>
                        <div className="space-y-2">
                            <Label htmlFor="payment_terms" className="text-gray-700 font-medium">
                                شروط الدفع
                            </Label>
                            <Input
                                id="payment_terms"
                                value={formData.payment_terms}
                                onChange={(e) => setFormData({ ...formData, payment_terms: e.target.value })}
                                placeholder="مثال: نقداً، آجل 30 يوم، تحويل بنكي..."
                                className="bg-gray-50 border-gray-200 focus:bg-white transition-colors"
                            />
                        </div>
                    </div>

                    <DialogFooter className="gap-3 pt-4 border-t border-gray-100 bg-gray-50/50 -mx-6 -mb-6 p-6 sticky bottom-0 z-10">
                        <Button
                            type="button"
                            variant="outline"
                            onClick={onClose}
                            className="flex-1 border-gray-300 text-gray-700 hover:bg-white hover:text-gray-900"
                        >
                            إلغاء
                        </Button>
                        <Button
                            type="submit"
                            disabled={isPending}
                            className="flex-1 bg-indigo-600 hover:bg-indigo-700 text-white shadow-lg shadow-indigo-200"
                        >
                            {isPending ? 'جاري الحفظ...' : (supplier ? 'تحديث البيانات' : 'حفظ المورد')}
                        </Button>
                    </DialogFooter>
                </form>
            </DialogContent>
        </Dialog>
    );
}
