import { useState, useEffect } from 'react';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import { X } from 'lucide-react';

import { useCreateSupplier, useUpdateSupplier } from '../../hooks/useSuppliers';
import { type Supplier } from '../../api/suppliers.api';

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
      <DialogContent className="sm:max-w-[600px] max-h-[90vh] overflow-y-auto" dir="rtl" aria-describedby={undefined}>
        <DialogHeader className="flex flex-row items-center justify-between border-b pb-4">
          <DialogTitle className="text-[#5B21B6]">{supplier ? 'تعديل بيانات المورد' : 'إضافة مورد جديد'}</DialogTitle>
          <Button
            type="button"
            variant="ghost"
            size="sm"
            onClick={onClose}
            className="h-8 w-8 p-0 hover:bg-gray-100"
          >
            <X className="w-5 h-5 text-gray-500" />
          </Button>
        </DialogHeader>

        <form onSubmit={handleSubmit} className="space-y-8 py-6">
          {/* Section 1: Supplier Information */}
          <div className="space-y-5">
            <h3 className="text-[#5B21B6] pb-2 border-b border-gray-200">
              معلومات المورد
            </h3>

            {/* Company Name */}
            <div className="space-y-2">
              <Label htmlFor="name" className="text-gray-700">
                اسم الشركة الموردة <span className="text-red-500">*</span>
              </Label>
              <Input
                id="name"
                value={formData.name}
                onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                placeholder="شركة الأغذية المتحدة"
                required
                className="bg-white border-gray-300"
              />
            </div>

            {/* Contact Person */}
            <div className="space-y-2">
              <Label htmlFor="contact_person" className="text-gray-700">
                الشخص المسؤول
              </Label>
              <Input
                id="contact_person"
                value={formData.contact_person}
                onChange={(e) => setFormData({ ...formData, contact_person: e.target.value })}
                placeholder="خالد الغامدي"
                className="bg-white border-gray-300"
              />
            </div>
          </div>

          {/* Section 2: Contact Information */}
          <div className="space-y-5">
            <h3 className="text-[#5B21B6] pb-2 border-b border-gray-200">
              معلومات الاتصال
            </h3>

            {/* Phone Number */}
            <div className="space-y-2">
              <Label htmlFor="phone" className="text-gray-700">
                رقم الجوال
              </Label>
              <Input
                id="phone"
                type="tel"
                value={formData.phone}
                onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                placeholder="05XXXXXXXX"
                className="bg-white border-gray-300"
                dir="ltr"
              />
            </div>

            {/* Email */}
            <div className="space-y-2">
              <Label htmlFor="email" className="text-gray-700">
                البريد الإلكتروني
              </Label>
              <Input
                id="email"
                type="email"
                value={formData.email}
                onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                placeholder="contact@company.com"
                className="bg-white border-gray-300"
                dir="ltr"
              />
            </div>
          </div>

          {/* Section 3: Additional Information */}
          <div className="space-y-5">
            <h3 className="text-[#5B21B6] pb-2 border-b border-gray-200">
              معلومات إضافية
            </h3>

            {/* Address */}
            <div className="space-y-2">
              <Label htmlFor="address" className="text-gray-700">
                العنوان
              </Label>
              <Textarea
                id="address"
                value={formData.address}
                onChange={(e) => setFormData({ ...formData, address: e.target.value })}
                placeholder="الرياض، حي النخيل، شارع الملك فهد..."
                className="bg-white border-gray-300 min-h-[80px] resize-none"
                rows={3}
              />
            </div>

            {/* Tax Number */}
            <div className="space-y-2">
              <Label htmlFor="tax_number" className="text-gray-700">
                الرقم الضريبي
              </Label>
              <Input
                id="tax_number"
                value={formData.tax_number}
                onChange={(e) => setFormData({ ...formData, tax_number: e.target.value })}
                placeholder="300..."
                className="bg-white border-gray-300"
              />
            </div>

            {/* Payment Terms */}
            <div className="space-y-2">
              <Label htmlFor="payment_terms" className="text-gray-700">
                شروط الدفع
              </Label>
              <Input
                id="payment_terms"
                value={formData.payment_terms}
                onChange={(e) => setFormData({ ...formData, payment_terms: e.target.value })}
                placeholder="نقداً، آجل 30 يوم..."
                className="bg-white border-gray-300"
              />
            </div>
          </div>

          <DialogFooter className="gap-2 sm:gap-0 pt-4 border-t">
            <Button
              type="button"
              variant="outline"
              onClick={onClose}
              className="border-gray-300 text-gray-700 hover:bg-gray-50"
            >
              إلغاء
            </Button>
            <Button
              type="submit"
              disabled={isPending}
              className="bg-[#10B981] hover:bg-[#059669] text-white"
            >
              {isPending ? 'جاري الحفظ...' : (supplier ? 'تحديث المورد' : 'حفظ المورد')}
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  );
}

