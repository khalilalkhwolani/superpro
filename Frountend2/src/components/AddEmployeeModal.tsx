import { useState } from 'react';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from './ui/dialog';
import { Button } from './ui/button';
import { Input } from './ui/input';
import { Label } from './ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from './ui/select';
import { Switch } from './ui/switch';
import { Avatar, AvatarFallback, AvatarImage } from './ui/avatar';
import { Upload, X } from 'lucide-react';

interface AddEmployeeModalProps {
  isOpen: boolean;
  onClose: () => void;
}

export default function AddEmployeeModal({ isOpen, onClose }: AddEmployeeModalProps) {
  const [formData, setFormData] = useState({
    name: '',
    phone: '',
    username: '',
    password: '',
    role: '',
    profilePicture: '',
  });

  const [permissions, setPermissions] = useState({
    accessReports: false,
    manageInventory: false,
    manageEmployees: false,
    modifySettings: false,
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // Handle form submission
    console.log('Employee data:', formData);
    console.log('Permissions:', permissions);
    onClose();
    // Reset form
    setFormData({
      name: '',
      phone: '',
      username: '',
      password: '',
      role: '',
      profilePicture: '',
    });
    setPermissions({
      accessReports: false,
      manageInventory: false,
      manageEmployees: false,
      modifySettings: false,
    });
  };

  const handleProfilePictureUpload = () => {
    // Handle file upload
    console.log('Upload profile picture');
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-[650px] max-h-[90vh] overflow-y-auto" dir="rtl" aria-describedby={undefined}>
        <DialogHeader className="flex flex-row items-center justify-between border-b pb-4">
          <DialogTitle className="text-[#5B21B6]">إضافة موظف جديد</DialogTitle>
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
          {/* Section 1: Personal Information */}
          <div className="space-y-5">
            <h3 className="text-[#5B21B6] pb-2 border-b border-gray-200">
              المعلومات الشخصية
            </h3>

            {/* Profile Picture Upload */}
            <div className="flex items-center gap-6">
              <Avatar className="w-24 h-24 border-2 border-gray-200">
                <AvatarImage src={formData.profilePicture} />
                <AvatarFallback className="bg-gradient-to-br from-[#5B21B6] to-[#6D28D9] text-white text-2xl">
                  {formData.name ? formData.name.charAt(0) : '👤'}
                </AvatarFallback>
              </Avatar>
              <div className="flex-1">
                <Label className="text-gray-700 mb-2 block">الصورة الشخصية</Label>
                <Button
                  type="button"
                  variant="outline"
                  onClick={handleProfilePictureUpload}
                  className="border-gray-300 hover:border-[#5B21B6] hover:text-[#5B21B6]"
                >
                  <Upload className="w-4 h-4 ml-2" />
                  رفع صورة
                </Button>
                <p className="text-xs text-gray-500 mt-2">
                  صورة بصيغة JPG أو PNG، الحجم الأقصى 2MB
                </p>
              </div>
            </div>

            {/* Full Name */}
            <div className="space-y-2">
              <Label htmlFor="name" className="text-gray-700">
                الاسم الكامل <span className="text-red-500">*</span>
              </Label>
              <Input
                id="name"
                value={formData.name}
                onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                placeholder="محمد عبدالله الأحمدي"
                required
                className="bg-white border-gray-300"
              />
            </div>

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
          </div>

          {/* Section 2: Account & Job Information */}
          <div className="space-y-5">
            <h3 className="text-[#5B21B6] pb-2 border-b border-gray-200">
              معلومات الحساب والوظيفة
            </h3>

            {/* Username */}
            <div className="space-y-2">
              <Label htmlFor="username" className="text-gray-700">
                اسم المستخدم <span className="text-red-500">*</span>
              </Label>
              <Input
                id="username"
                value={formData.username}
                onChange={(e) => setFormData({ ...formData, username: e.target.value })}
                placeholder="username123"
                required
                className="bg-white border-gray-300"
                dir="ltr"
              />
              <p className="text-xs text-gray-500">
                سيستخدم هذا الاسم لتسجيل الدخول إلى النظام
              </p>
            </div>

            {/* Password */}
            <div className="space-y-2">
              <Label htmlFor="password" className="text-gray-700">
                كلمة المرور <span className="text-red-500">*</span>
              </Label>
              <Input
                id="password"
                type="password"
                value={formData.password}
                onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                placeholder="••••••••"
                required
                className="bg-white border-gray-300"
                dir="ltr"
              />
              <p className="text-xs text-gray-500">
                يجب أن تحتوي على 8 أحرف على الأقل
              </p>
            </div>

            {/* Role */}
            <div className="space-y-2">
              <Label htmlFor="role" className="text-gray-700">
                الوظيفة <span className="text-red-500">*</span>
              </Label>
              <Select value={formData.role} onValueChange={(value) => setFormData({ ...formData, role: value })}>
                <SelectTrigger className="bg-white border-gray-300">
                  <SelectValue placeholder="اختر الوظيفة" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  <SelectItem value="manager">مدير</SelectItem>
                  <SelectItem value="cashier">كاشير</SelectItem>
                  <SelectItem value="accountant">محاسب</SelectItem>
                  <SelectItem value="inventory">مسؤول مخزون</SelectItem>
                  <SelectItem value="supervisor">مشرف</SelectItem>
                </SelectContent>
              </Select>
            </div>
          </div>

          {/* Section 3: System Permissions */}
          <div className="space-y-5">
            <h3 className="text-[#5B21B6] pb-2 border-b border-gray-200">
              صلاحيات النظام
            </h3>

            <div className="space-y-4 bg-gray-50 p-4 rounded-lg">
              {/* Access Reports */}
              <div className="flex items-center justify-between">
                <div className="space-y-0.5">
                  <Label htmlFor="perm-reports" className="text-gray-700 cursor-pointer">
                    الوصول للتقارير
                  </Label>
                  <p className="text-xs text-gray-500">
                    السماح بعرض جميع التقارير والتحليلات المالية
                  </p>
                </div>
                <Switch
                  id="perm-reports"
                  checked={permissions.accessReports}
                  onCheckedChange={(checked) => setPermissions({ ...permissions, accessReports: checked })}
                />
              </div>

              {/* Manage Inventory */}
              <div className="flex items-center justify-between">
                <div className="space-y-0.5">
                  <Label htmlFor="perm-inventory" className="text-gray-700 cursor-pointer">
                    إدارة المخزون
                  </Label>
                  <p className="text-xs text-gray-500">
                    السماح بإضافة وتعديل وحذف المنتجات من المخزون
                  </p>
                </div>
                <Switch
                  id="perm-inventory"
                  checked={permissions.manageInventory}
                  onCheckedChange={(checked) => setPermissions({ ...permissions, manageInventory: checked })}
                />
              </div>

              {/* Manage Employees */}
              <div className="flex items-center justify-between">
                <div className="space-y-0.5">
                  <Label htmlFor="perm-employees" className="text-gray-700 cursor-pointer">
                    إدارة الموظفين
                  </Label>
                  <p className="text-xs text-gray-500">
                    السماح بإضافة وتعديل وحذف حسابات الموظفين
                  </p>
                </div>
                <Switch
                  id="perm-employees"
                  checked={permissions.manageEmployees}
                  onCheckedChange={(checked) => setPermissions({ ...permissions, manageEmployees: checked })}
                />
              </div>

              {/* Modify Settings */}
              <div className="flex items-center justify-between">
                <div className="space-y-0.5">
                  <Label htmlFor="perm-settings" className="text-gray-700 cursor-pointer">
                    تعديل الإعدادات
                  </Label>
                  <p className="text-xs text-gray-500">
                    السماح بتعديل إعدادات النظام العامة والتفضيلات
                  </p>
                </div>
                <Switch
                  id="perm-settings"
                  checked={permissions.modifySettings}
                  onCheckedChange={(checked) => setPermissions({ ...permissions, modifySettings: checked })}
                />
              </div>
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
              حفظ الموظف
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  );
}
