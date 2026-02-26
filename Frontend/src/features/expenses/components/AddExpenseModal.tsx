import { useState } from 'react';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Textarea } from '@/shared/components/ui/textarea';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { Upload, X, Paperclip } from 'lucide-react';

interface AddExpenseModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export default function AddExpenseModal({ isOpen, onClose }: AddExpenseModalProps) {
  const [formData, setFormData] = useState({
    date: '',
    amount: '',
    category: '',
    paymentMethod: '',
    description: '',
  });

  const [attachedFile, setAttachedFile] = useState<File | null>(null);

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // Handle form submission
    console.log('Expense data:', formData);
    console.log('Attached file:', attachedFile);
    onClose();
    // Reset form
    setFormData({
      date: '',
      amount: '',
      category: '',
      paymentMethod: '',
      description: '',
    });
    setAttachedFile(null);
  };

  const handleFileUpload = (e: React.ChangeEvent<HTMLInputElement>) => {
    const file = e.target.files?.[0];
    if (file) {
      setAttachedFile(file);
    }
  };

  const removeFile = () => {
    setAttachedFile(null);
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-[600px] max-h-[90vh] overflow-y-auto" dir="rtl" aria-describedby={undefined}>
        <DialogHeader className="flex flex-row items-center justify-between border-b pb-4">
          <DialogTitle className="text-[#5B21B6]">تسجيل مصروف جديد</DialogTitle>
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

        <form onSubmit={handleSubmit} className="space-y-6 py-6">
          {/* Date and Amount Row */}
          <div className="grid grid-cols-2 gap-4">
            {/* Date Field */}
            <div className="space-y-2">
              <Label htmlFor="date" className="text-gray-700">
                تاريخ المصروف <span className="text-red-500">*</span>
              </Label>
              <Input
                id="date"
                type="date"
                value={formData.date}
                onChange={(e) => setFormData({ ...formData, date: e.target.value })}
                required
                className="text-right"
              />
            </div>

            {/* Amount Field */}
            <div className="space-y-2">
              <Label htmlFor="amount" className="text-gray-700">
                المبلغ (ريال) <span className="text-red-500">*</span>
              </Label>
              <Input
                id="amount"
                type="number"
                step="0.01"
                placeholder="0.00"
                value={formData.amount}
                onChange={(e) => setFormData({ ...formData, amount: e.target.value })}
                required
                className="text-right"
              />
            </div>
          </div>

          {/* Category Field */}
          <div className="space-y-2">
            <Label htmlFor="category" className="text-gray-700">
              بند المصروف <span className="text-red-500">*</span>
            </Label>
            <Select
              value={formData.category}
              onValueChange={(value) => setFormData({ ...formData, category: value })}
              required
            >
              <SelectTrigger id="category">
                <SelectValue placeholder="اختر بند المصروف" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="رواتب وأجور">رواتب وأجور</SelectItem>
                <SelectItem value="إيجار">إيجار</SelectItem>
                <SelectItem value="فواتير خدمات">فواتير خدمات</SelectItem>
                <SelectItem value="صيانة">صيانة</SelectItem>
                <SelectItem value="مستلزمات">مستلزمات</SelectItem>
                <SelectItem value="نثريات">نثريات</SelectItem>
                <SelectItem value="مواصلات">مواصلات</SelectItem>
                <SelectItem value="تسويق وإعلان">تسويق وإعلان</SelectItem>
                <SelectItem value="أخرى">أخرى</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Payment Method Field */}
          <div className="space-y-2">
            <Label htmlFor="paymentMethod" className="text-gray-700">
              طريقة الدفع <span className="text-red-500">*</span>
            </Label>
            <Select
              value={formData.paymentMethod}
              onValueChange={(value) => setFormData({ ...formData, paymentMethod: value })}
              required
            >
              <SelectTrigger id="paymentMethod">
                <SelectValue placeholder="اختر طريقة الدفع" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="نقدي من الخزينة">نقدي من الخزينة</SelectItem>
                <SelectItem value="شبكة (مدى)">شبكة (مدى)</SelectItem>
                <SelectItem value="تحويل بنكي">تحويل بنكي</SelectItem>
                <SelectItem value="بطاقة ائتمان">بطاقة ائتمان</SelectItem>
                <SelectItem value="شيك">شيك</SelectItem>
              </SelectContent>
            </Select>
          </div>

          {/* Description Field */}
          <div className="space-y-2">
            <Label htmlFor="description" className="text-gray-700">
              الوصف / البيان <span className="text-red-500">*</span>
            </Label>
            <Textarea
              id="description"
              placeholder="أدخل تفاصيل المصروف..."
              value={formData.description}
              onChange={(e) => setFormData({ ...formData, description: e.target.value })}
              required
              rows={4}
              className="resize-none"
            />
          </div>

          {/* File Upload Field */}
          <div className="space-y-2">
            <Label htmlFor="attachment" className="text-gray-700">
              إرفاق فاتورة (اختياري)
            </Label>
            
            {!attachedFile ? (
              <div className="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-[#5B21B6] transition-colors">
                <input
                  id="attachment"
                  type="file"
                  accept=".pdf,.jpg,.jpeg,.png"
                  onChange={handleFileUpload}
                  className="hidden"
                />
                <label
                  htmlFor="attachment"
                  className="cursor-pointer flex flex-col items-center gap-2"
                >
                  <div className="w-12 h-12 rounded-full bg-purple-50 flex items-center justify-center">
                    <Upload className="w-6 h-6 text-[#5B21B6]" />
                  </div>
                  <div>
                    <p className="text-gray-700">اضغط لرفع ملف</p>
                    <p className="text-sm text-gray-500 mt-1">PDF, JPG, PNG (حد أقصى 5MB)</p>
                  </div>
                </label>
              </div>
            ) : (
              <div className="border border-gray-300 rounded-lg p-4 bg-gray-50">
                <div className="flex items-center justify-between">
                  <div className="flex items-center gap-3">
                    <div className="w-10 h-10 rounded-lg bg-[#5B21B6] flex items-center justify-center">
                      <Paperclip className="w-5 h-5 text-white" />
                    </div>
                    <div>
                      <p className="text-gray-900">{attachedFile.name}</p>
                      <p className="text-sm text-gray-500">
                        {(attachedFile.size / 1024).toFixed(2)} KB
                      </p>
                    </div>
                  </div>
                  <Button
                    type="button"
                    variant="ghost"
                    size="sm"
                    onClick={removeFile}
                    className="text-red-600 hover:text-red-700 hover:bg-red-50"
                  >
                    <X className="w-5 h-5" />
                  </Button>
                </div>
              </div>
            )}
          </div>

          {/* Form Actions */}
          <DialogFooter className="gap-3 pt-4 border-t">
            <Button
              type="button"
              variant="outline"
              onClick={onClose}
              className="text-gray-700"
            >
              إلغاء
            </Button>
            <Button
              type="submit"
              className="bg-[#10B981] hover:bg-[#059669] text-white"
            >
              حفظ المصروف
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  );
}

