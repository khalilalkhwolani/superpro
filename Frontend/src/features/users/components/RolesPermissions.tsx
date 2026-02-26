import { useState } from 'react';
import { Plus, Shield, Check, X } from 'lucide-react';
import { Button } from '@/shared/components/ui/button';
import { Checkbox } from '@/shared/components/ui/checkbox';

interface Permission {
  id: string;
  label: string;
  checked: boolean;
}

interface PermissionModule {
  id: string;
  label: string;
  permissions: Permission[];
}

interface Role {
  id: string;
  name: string;
  description: string;
  userCount: number;
}

export default function RolesPermissions() {
  const [roles] = useState<Role[]>([
    {
      id: '1',
      name: 'مدير عام',
      description: 'صلاحيات كاملة على جميع أقسام النظام',
      userCount: 2,
    },
    {
      id: '2',
      name: 'كاشير',
      description: 'صلاحيات نقطة البيع والعمليات اليومية',
      userCount: 5,
    },
    {
      id: '3',
      name: 'مدير مخزون',
      description: 'إدارة المنتجات والجرد والمشتريات',
      userCount: 3,
    },
    {
      id: '4',
      name: 'محاسب',
      description: 'الوصول إلى التقارير المالية والحسابات',
      userCount: 2,
    },
  ]);

  const [selectedRole, setSelectedRole] = useState<string>('2'); // Default to Cashier

  // Permissions for Cashier role
  const [cashierPermissions, setCashierPermissions] = useState<PermissionModule[]>([
    {
      id: 'sales',
      label: 'المبيعات',
      permissions: [
        { id: 'pos-access', label: 'الوصول إلى نقطة البيع', checked: true },
        { id: 'sales-log', label: 'عرض سجل المبيعات', checked: false },
        { id: 'sales-return', label: 'إنشاء مرتجع مبيعات', checked: false },
        { id: 'sales-discount', label: 'تطبيق خصومات على الفواتير', checked: false },
      ],
    },
    {
      id: 'inventory',
      label: 'المخزون',
      permissions: [
        { id: 'view-products', label: 'عرض قائمة المنتجات', checked: false },
        { id: 'add-products', label: 'إضافة منتجات جديدة', checked: false },
        { id: 'edit-products', label: 'تعديل بيانات المنتجات', checked: false },
        { id: 'stocktake', label: 'إنشاء جرد', checked: false },
      ],
    },
    {
      id: 'reports',
      label: 'التقارير',
      permissions: [
        { id: 'daily-summary', label: 'عرض ملخص نهاية اليوم الخاص به', checked: true },
        { id: 'sales-reports', label: 'عرض تقارير المبيعات الكاملة', checked: false },
        { id: 'inventory-reports', label: 'عرض تقارير المخزون', checked: false },
        { id: 'financial-reports', label: 'عرض التقارير المالية', checked: false },
      ],
    },
    {
      id: 'customers',
      label: 'العملاء',
      permissions: [
        { id: 'view-customers', label: 'عرض بيانات العملاء', checked: false },
        { id: 'add-customers', label: 'إضافة عملاء جدد', checked: false },
        { id: 'edit-customers', label: 'تعديل بيانات العملاء', checked: false },
        { id: 'customer-credit', label: 'البيع الآجل للعملاء', checked: false },
      ],
    },
    {
      id: 'finance',
      label: 'الشؤون المالية',
      permissions: [
        { id: 'cash-management', label: 'إدارة الخزينة', checked: false },
        { id: 'expenses', label: 'إضافة مصروفات', checked: false },
        { id: 'view-balances', label: 'عرض الأرصدة المالية', checked: false },
      ],
    },
    {
      id: 'settings',
      label: 'الإعدادات',
      permissions: [
        { id: 'view-settings', label: 'عرض إعدادات النظام', checked: false },
        { id: 'edit-settings', label: 'تعديل إعدادات النظام', checked: false },
        { id: 'manage-users', label: 'إدارة المستخدمين', checked: false },
        { id: 'manage-roles', label: 'إدارة الصلاحيات والأدوار', checked: false },
      ],
    },
  ]);

  const togglePermission = (moduleId: string, permissionId: string) => {
    setCashierPermissions((prev) =>
      prev.map((module) => {
        if (module.id === moduleId) {
          return {
            ...module,
            permissions: module.permissions.map((perm) =>
              perm.id === permissionId ? { ...perm, checked: !perm.checked } : perm
            ),
          };
        }
        return module;
      })
    );
  };

  const getSelectedRoleData = () => {
    return roles.find((role) => role.id === selectedRole);
  };

  const roleData = getSelectedRoleData();

  return (
    <div className="p-8">
      {/* Header */}
      <div className="mb-8 flex items-center justify-between">
        <div>
          <h1 className="text-gray-900 mb-2">إدارة الصلاحيات والأدوار</h1>
          <p className="text-gray-600">
            إدارة أدوار المستخدمين والصلاحيات الممنوحة لكل دور لضمان أمان النظام
          </p>
        </div>
        <Button className="bg-[#10B981] hover:bg-[#059669] text-white gap-2">
          <Plus className="w-5 h-5" />
          إنشاء دور جديد
        </Button>
      </div>

      {/* Main Content */}
      <div className="grid grid-cols-12 gap-6">
        {/* Roles List - Left Side */}
        <div className="col-span-12 lg:col-span-4">
          <div className="bg-white rounded-lg border border-gray-200 overflow-hidden">
            <div className="bg-gradient-to-l from-[#5B21B6] to-[#7C3AED] p-4">
              <h2 className="text-white flex items-center gap-2">
                <Shield className="w-5 h-5" />
                الأدوار المتاحة
              </h2>
            </div>
            <div className="divide-y divide-gray-200">
              {roles.map((role) => (
                <div
                  key={role.id}
                  onClick={() => setSelectedRole(role.id)}
                  className={`p-4 cursor-pointer transition-colors ${
                    selectedRole === role.id
                      ? 'bg-purple-50 border-r-4 border-[#5B21B6]'
                      : 'hover:bg-gray-50'
                  }`}
                >
                  <div className="flex items-start justify-between mb-2">
                    <h3
                      className={`${
                        selectedRole === role.id ? 'text-[#5B21B6]' : 'text-gray-900'
                      }`}
                    >
                      {role.name}
                    </h3>
                    <span className="text-xs bg-gray-100 px-2 py-1 rounded-full text-gray-600">
                      {role.userCount.toLocaleString('en-US')} مستخدم
                    </span>
                  </div>
                  <p className="text-sm text-gray-600">{role.description}</p>
                </div>
              ))}
            </div>
          </div>
        </div>

        {/* Permissions Panel - Right Side */}
        <div className="col-span-12 lg:col-span-8">
          <div className="bg-white rounded-lg border border-gray-200 overflow-hidden">
            {/* Panel Header */}
            <div className="bg-gradient-to-l from-[#5B21B6] to-[#7C3AED] p-6">
              <div className="flex items-center justify-between">
                <div>
                  <h2 className="text-white mb-1">صلاحيات: {roleData?.name}</h2>
                  <p className="text-purple-100 text-sm">{roleData?.description}</p>
                </div>
                <Button
                  size="sm"
                  className="bg-white text-[#5B21B6] hover:bg-purple-50"
                >
                  حفظ التغييرات
                </Button>
              </div>
            </div>

            {/* Permissions List */}
            <div className="p-6 space-y-6 max-h-[600px] overflow-y-auto">
              {cashierPermissions.map((module) => (
                <div key={module.id} className="space-y-3">
                  {/* Module Header */}
                  <div className="flex items-center gap-2 pb-2 border-b border-gray-200">
                    <div className="w-1 h-5 bg-[#5B21B6] rounded-full"></div>
                    <h3 className="text-gray-900">{module.label}</h3>
                  </div>

                  {/* Permissions */}
                  <div className="space-y-3 pr-6">
                    {module.permissions.map((permission) => (
                      <div
                        key={permission.id}
                        className="flex items-center gap-3 group hover:bg-gray-50 p-2 rounded-md transition-colors"
                      >
                        <Checkbox
                          id={permission.id}
                          checked={permission.checked}
                          onCheckedChange={() =>
                            togglePermission(module.id, permission.id)
                          }
                          className="data-[state=checked]:bg-[#10B981] data-[state=checked]:border-[#10B981]"
                        />
                        <label
                          htmlFor={permission.id}
                          className="text-sm text-gray-700 cursor-pointer flex-1 select-none"
                        >
                          {permission.label}
                        </label>
                        {permission.checked ? (
                          <Check className="w-4 h-4 text-[#10B981]" />
                        ) : (
                          <X className="w-4 h-4 text-gray-300" />
                        )}
                      </div>
                    ))}
                  </div>
                </div>
              ))}
            </div>

            {/* Panel Footer */}
            <div className="px-6 py-4 bg-gray-50 border-t border-gray-200">
              <div className="flex items-center justify-between">
                <p className="text-sm text-gray-600">
                  عدد الصلاحيات الممنوحة:{' '}
                  <span className="text-[#10B981]">
                    {cashierPermissions
                      .reduce(
                        (total, module) =>
                          total + module.permissions.filter((p) => p.checked).length,
                        0
                      )
                      .toLocaleString('en-US')}
                  </span>{' '}
                  من{' '}
                  {cashierPermissions
                    .reduce((total, module) => total + module.permissions.length, 0)
                    .toLocaleString('en-US')}
                </p>
                <div className="flex gap-2">
                  <Button variant="outline" size="sm">
                    إلغاء
                  </Button>
                  <Button
                    size="sm"
                    className="bg-[#10B981] hover:bg-[#059669] text-white"
                  >
                    حفظ التغييرات
                  </Button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}

