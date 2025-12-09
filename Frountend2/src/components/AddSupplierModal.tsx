import { useState } from 'react';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from './ui/dialog';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Textarea } from './ui/textarea';
import { X } from 'lucide-react';

interface AddSupplierModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export default function AddSupplierModal({ isOpen, onClose }: AddSupplierModalProps) {
  const [formData, setFormData] = useState({
    companyName: '',
    contactPerson: '',
    phone: '',
    email: '',
    address: '',
    mainProducts: '',
    notes: '',
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // Handle form submission
    console.log('Supplier data:', formData);
    onClose();
    // Reset form
    setFormData({
      companyName: '',
      contactPerson: '',
      phone: '',
      email: '',
      address: '',
      mainProducts: '',
      notes: '',
    });
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-[600px] max-h-[90vh] overflow-y-auto" dir="rtl" aria-describedby={undefined}>
        <DialogHeader className="flex flex-row items-center justify-between border-b pb-4">
          <DialogTitle className="text-[#5B21B6]">إضافة مورد جديد</DialogTitle>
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
              <Label htmlFor="companyName" className="text-gray-700">
                اسم الشركة الموردة <span className="text-red-500">*</span>
              </Label>
              <Input
                id="companyName"
                value={formData.companyName}
                onChange={(e) => setFormData({ ...formData, companyName: e.target.value })}
                placeholder="شركة الأغذية المتحدة"
                required
                className="bg-white border-gray-300"
              />
            </div>

            {/* Contact Person */}
            <div className="space-y-2">
              <Label htmlFor="contactPerson" className="text-gray-700">
                الشخص المسؤول <span className="text-red-500">*</span>
              </Label>
              <Input
                id="contactPerson"
                value={formData.contactPerson}
                onChange={(e) => setFormData({ ...formData, contactPerson: e.target.value })}
                placeholder="خالد الغامدي"
                required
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
                رقم الجوال <span className="text-red-500">*</span>
              </Label>
              <Input
                id="phone"
                type="tel"
                value={formData.phone}
                onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                placeholder="05XXXXXXXX"
                required
                className="bg-white border-gray-300"
                dir="ltr"
              />
            </div>

            {/* Email */}
            <div className="space-y-2">
              <Label htmlFor="email" className="text-gray-700">
                البريد الإلكتروني <span className="text-red-500">*</span>
              </Label>
              <Input
                id="email"
                type="email"
                value={formData.email}
                onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                placeholder="contact@company.com"
                required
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

            {/* Main Products */}
            <div className="space-y-2">
              <Label htmlFor="mainProducts" className="text-gray-700">
                المنتجات الرئيسية التي يوردها <span className="text-red-500">*</span>
              </Label>
              <Input
                id="mainProducts"
                value={formData.mainProducts}
                onChange={(e) => setFormData({ ...formData, mainProducts: e.target.value })}
                placeholder="معلبات، زيوت، أرز"
                required
                className="bg-white border-gray-300"
              />
              <p className="text-xs text-gray-500">
                قم بإدخال المنتجات مفصولة بفواصل
              </p>
            </div>

            {/* Notes */}
            <div className="space-y-2">
              <Label htmlFor="notes" className="text-gray-700">
                ملاحظات
              </Label>
              <Textarea
                id="notes"
                value={formData.notes}
                onChange={(e) => setFormData({ ...formData, notes: e.target.value })}
                placeholder="أي ملاحظات أو معلومات إضافية عن المورد..."
                className="bg-white border-gray-300 min-h-[100px] resize-none"
                rows={4}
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
              className="bg-[#10B981] hover:bg-[#059669] text-white"
            >
              حفظ المورد
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  );
}
