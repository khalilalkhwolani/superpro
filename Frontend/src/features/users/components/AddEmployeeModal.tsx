import { useState } from 'react';
import { useMutation, useQueryClient, useQuery } from '@tanstack/react-query';
import { toast } from 'sonner';
import { Dialog, DialogContent, DialogHeader, DialogTitle, DialogFooter } from '@/shared/components/ui/dialog';
import { Button } from '@/shared/components/ui/button';
import { Input } from '@/shared/components/ui/input';
import { Label } from '@/shared/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/shared/components/ui/select';
import { X, Loader2 } from 'lucide-react';
import { createUser, type CreateUserData } from '../services/users.api';
import { get } from '@/shared/lib/api/client';

interface AddEmployeeModalProps {
  isOpen: boolean;
  onClose: () => void;
}

interface Branch {
  id: number;
  name: string;
  code: string;
}

interface Role {
  id: number;
  name: string;
  display_name: string;
}

export default function AddEmployeeModal({ isOpen, onClose }: AddEmployeeModalProps) {
  const queryClient = useQueryClient();

  const [formData, setFormData] = useState<CreateUserData>({
    username: '',
    email: '',
    password: '',
    full_name: '',
    phone: '',
    branch_id: '',
    roles: [],
    is_active: true,
  });

  const [passwordConfirmation, setPasswordConfirmation] = useState('');

  // Fetch branches
  const { data: branchesData, isLoading: loadingBranches, error: branchesError } = useQuery({
    queryKey: ['branches'],
    queryFn: async () => {
      try {
        const response = await get('/settings/branches');
        // Handle both array and object responses
        const data = response.data?.items || response.data || [];
        return Array.isArray(data) ? data : [];
      } catch (error) {
        console.error('Failed to fetch branches:', error);
        // Return default branch if API fails
        return [{ id: 1, name: 'Main Branch', code: 'MAIN' }];
      }
    },
    enabled: isOpen,
  });

  // Fetch roles
  const { data: rolesData, isLoading: loadingRoles } = useQuery({
    queryKey: ['roles'],
    queryFn: async () => {
      try {
        const response = await get('/humanresources/roles');
        // Handle both formats
        return response.data?.items ? response.data : { items: response.data || [] };
      } catch (error) {
        console.error('Failed to fetch roles:', error);
        return { items: [] };
      }
    },
    enabled: isOpen,
  });

  // Create user mutation
  const createMutation = useMutation({
    mutationFn: createUser,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['users'] });
      toast.success('تم إضافة الموظف بنجاح', {
        description: `تم إنشاء حساب ${formData.username} بنجاح`,
      });
      handleClose();
    },
    onError: (error: any) => {
      const errorMessage = error.apiError?.message || 'حدث خطأ أثناء إضافة الموظف';
      const validationErrors = error.apiError?.errors;

      if (validationErrors) {
        // Show first validation error
        const firstField = Object.keys(validationErrors)[0];
        const firstError = validationErrors[firstField][0];
        toast.error('خطأ في التحقق من البيانات', {
          description: firstError,
        });
      } else {
        toast.error(errorMessage);
      }
    },
  });

  const handleClose = () => {
    setFormData({
      username: '',
      email: '',
      password: '',
      full_name: '',
      phone: '',
      branch_id: '',
      roles: [],
      is_active: true,
    });
    setPasswordConfirmation('');
    onClose();
  };

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();

    // Basic validation
    if (formData.password !== passwordConfirmation) {
      toast.error('كلمة المرور غير متطابقة', {
        description: 'الرجاء التأكد من تطابق كلمة المرور مع تأكيد كلمة المرور',
      });
      return;
    }

    if (!formData.branch_id) {
      toast.error('الرجاء  اختيار الفرع');
      return;
    }

    // Submit to API
    createMutation.mutate(formData);
  };

  const branches = branchesData || [];
  const roles = rolesData?.items || [];

  return (
    <Dialog open={isOpen} onOpenChange={handleClose}>
      <DialogContent className="sm:max-w-[650px] max-h-[90vh] overflow-y-auto" dir="rtl" aria-describedby={undefined}>
        <DialogHeader className="flex flex-row items-center justify-between border-b pb-4">
          <DialogTitle className="text-[#5B21B6] text-xl font-bold">إضافة موظف جديد</DialogTitle>
          <Button
            type="button"
            variant="ghost"
            size="sm"
            onClick={handleClose}
            className="h-8 w-8 p-0 hover:bg-gray-100"
            disabled={createMutation.isPending}
          >
            <X className="w-5 h-5 text-gray-500" />
          </Button>
        </DialogHeader>

        <form onSubmit={handleSubmit} className="space-y-6 py-4">
          {/* Section 1: Personal Information */}
          <div className="space-y-4">
            <h3 className="text-[#5B21B6] font-semibold text-lg pb-2 border-b border-gray-200">
              المعلومات الشخصية
            </h3>

            {/* Full Name */}
            <div className="space-y-2">
              <Label htmlFor="full_name" className="text-gray-700 font-medium">
                الاسم الكامل <span className="text-red-500">*</span>
              </Label>
              <Input
                id="full_name"
                value={formData.full_name}
                onChange={(e) => setFormData({ ...formData, full_name: e.target.value })}
                placeholder="محمد عبدالله الأحمدي"
                required
                disabled={createMutation.isPending}
                className="bg-white border-gray-300"
              />
            </div>

            {/* Email */}
            <div className="space-y-2">
              <Label htmlFor="email" className="text-gray-700 font-medium">
                البريد الإلكتروني <span className="text-red-500">*</span>
              </Label>
              <Input
                id="email"
                type="email"
                value={formData.email}
                onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                placeholder="khalil@gmail.com"
                required
                disabled={createMutation.isPending}
                className="bg-white border-gray-300"
                dir="ltr"
              />
            </div>

            {/* Phone Number */}
            <div className="space-y-2">
              <Label htmlFor="phone" className="text-gray-700 font-medium">
                رقم الجوال
              </Label>
              <Input
                id="phone"
                type="tel"
                value={formData.phone || ''}
                onChange={(e) => setFormData({ ...formData, phone: e.target.value })}
                placeholder="05XXXXXXXX"
                disabled={createMutation.isPending}
                className="bg-white border-gray-300"
                dir="ltr"
              />
            </div>
          </div>

          {/* Section 2: Account Information */}
          <div className="space-y-4">
            <h3 className="text-[#5B21B6] font-semibold text-lg pb-2 border-b border-gray-200">
              معلومات الحساب والوظيفة
            </h3>

            {/* Username */}
            <div className="space-y-2">
              <Label htmlFor="username" className="text-gray-700 font-medium">
                اسم المستخدم <span className="text-red-500">*</span>
              </Label>
              <Input
                id="username"
                value={formData.username}
                onChange={(e) => setFormData({ ...formData, username: e.target.value })}
                placeholder="khalil"
                required
                disabled={createMutation.isPending}
                className="bg-white border-gray-300"
                dir="ltr"
              />
              <p className="text-xs text-gray-500">
                سيستخدم هذا الاسم لتسجيل الدخول إلى النظام
              </p>
            </div>

            {/* Password */}
            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div className="space-y-2">
                <Label htmlFor="password" className="text-gray-700 font-medium">
                  كلمة المرور <span className="text-red-500">*</span>
                </Label>
                <Input
                  id="password"
                  type="password"
                  value={formData.password}
                  onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                  placeholder="••••••••"
                  required
                  disabled={createMutation.isPending}
                  className="bg-white border-gray-300"
                  dir="ltr"
                />
                <p className="text-xs text-gray-500">8 أحرف على الأقل</p>
              </div>

              <div className="space-y-2">
                <Label htmlFor="password_confirmation" className="text-gray-700 font-medium">
                  تأكيد كلمة المرور <span className="text-red-500">*</span>
                </Label>
                <Input
                  id="password_confirmation"
                  type="password"
                  value={passwordConfirmation}
                  onChange={(e) => setPasswordConfirmation(e.target.value)}
                  placeholder="••••••••"
                  required
                  disabled={createMutation.isPending}
                  className="bg-white border-gray-300"
                  dir="ltr"
                />
              </div>
            </div>

            {/* Branch */}
            <div className="space-y-2">
              <Label htmlFor="branch" className="text-gray-700 font-medium">
                الفرع <span className="text-red-500">*</span>
              </Label>
              <Select
                value={formData.branch_id}
                onValueChange={(value) => setFormData({ ...formData, branch_id: value })}
                disabled={createMutation.isPending}
              >
                <SelectTrigger className="bg-white border-gray-300">
                  <SelectValue placeholder="اختر الفرع" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  {branches.map((branch) => (
                    <SelectItem key={branch.id} value={branch.id.toString()}>
                      {branch.name}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>

            {/* Role */}
            <div className="space-y-2">
              <Label htmlFor="role" className="text-gray-700 font-medium">
                الدور الوظيفي
              </Label>
              <Select
                value={formData.roles?.[0] || ''}
                onValueChange={(value) => setFormData({ ...formData, roles: value ? [value] : [] })}
                disabled={createMutation.isPending}
              >
                <SelectTrigger className="bg-white border-gray-300">
                  <SelectValue placeholder="اختر الدور" />
                </SelectTrigger>
                <SelectContent dir="rtl">
                  {roles.map((role: any) => (
                    <SelectItem key={role.id} value={role.name}>
                      {role.display_name}
                    </SelectItem>
                  ))}
                </SelectContent>
              </Select>
            </div>
          </div>

          <DialogFooter className="gap-2 sm:gap-0 pt-4 border-t">
            <Button
              type="button"
              variant="outline"
              onClick={handleClose}
              disabled={createMutation.isPending}
              className="border-gray-300 text-gray-700 hover:bg-gray-50"
            >
              إلغاء
            </Button>
            <Button
              type="submit"
              disabled={createMutation.isPending}
              className="bg-[#10B981] hover:bg-[#059669] text-white"
            >
              {createMutation.isPending ? (
                <>
                  <Loader2 className="w-4 h-4 ml-2 animate-spin" />
                  جاري الحفظ...
                </>
              ) : (
                'حفظ الموظف'
              )}
            </Button>
          </DialogFooter>
        </form>
      </DialogContent>
    </Dialog>
  );
}
